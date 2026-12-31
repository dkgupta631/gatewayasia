<?php require_once __DIR__ . '/../php_compat.php';
/* What a customer has paid on an invoice and what is still due (2026-12-30).
 * Used by the invoice lists, View Receipt and View Receipts. */

/* Payments on one invoice, oldest first. Deleted receipts do not count (same rule as Generate Receipt). */
function gateway_invoice_payments($invoice_id, $link) {
    $result = mysql_query("SELECT r.receipt_id, SUM(d.amount_paid) AS amount
        FROM receipt_details d JOIN receipt r ON r.receipt_id=d.receipt_id
        WHERE d.invoice_id=".(int)$invoice_id." AND COALESCE(d.is_delete,0)<>1 AND COALESCE(r.is_delete,0)<>1
        GROUP BY r.receipt_id, r.receipt_date ORDER BY r.receipt_date, r.receipt_id", $link);
    $payments = array();
    while ($result && ($row = mysql_fetch_assoc($result))) $payments[(int)$row['receipt_id']] = gw_round((float)$row['amount'], 2);
    return $payments;
}

/* $invoice: invoice_id, invoice_net_total, status, is_delete. can_receive: another receipt can be generated. */
function gateway_invoice_payment_summary($invoice, $link) {
    $payments = gateway_invoice_payments($invoice['invoice_id'], $link);
    $total = gw_round((float)$invoice['invoice_net_total'], 2);
    $paid = gw_round(gw_array_sum($payments), 2);
    $balance = gw_round(gw_num($total) - gw_num($paid), 2);
    if ((int)$invoice['is_delete'] === 1 || (int)$invoice['status'] === 5) $state = array('Void', 'grey');
    elseif ((int)$invoice['status'] === 4) $state = array('Bad Debt', 'red');
    elseif (gw_num($balance) <= 0) $state = array('Paid', 'green');
    elseif (gw_num($paid) > 0) $state = array('Partial', 'amber');
    else $state = array('Unpaid', 'red');
    return array(
        'payments' => $payments, 'count' => gw_count($payments), 'total' => $total, 'paid' => $paid, 'balance' => $balance,
        'percent' => gw_num($total) > 0 ? gw_max(0, gw_min(gw_num($balance) > 0 ? 99 : 100, (int)gw_round(gw_div($paid , $total) * 100))) : (gw_num($balance) <= 0 ? 100 : 0),
        'state' => $state[0], 'tone' => $state[1],
        // Generate Receipt accepts Unpaid and Partial invoices only.
        'can_receive' => gw_num($balance) > 0 && gw_in_array((int)$invoice['status'], array(1, 3), true) && (int)$invoice['is_delete'] !== 1
    );
}

function gateway_invoice_receipts_url($invoice_id) {
    return WEB_URL.'invoice/invoice_receipts.php?inv_id='.(int)$invoice_id;
}

/* $lead_id: the booking or the lead of the invoice (both are accepted by Generate Receipt). */
function gateway_invoice_new_receipt_url($invoice_id, $lead_id) {
    return WEB_URL.'invoice/add_receipt.php?lead_id='.(int)$lead_id.'&inv_id='.(int)$invoice_id;
}

/* Card with the invoice amount, paid, balance and progress. $actions: ready HTML (buttons) for its header. */
function gateway_invoice_payment_card($invoice, $summary, $actions = '') {
    $h = function ($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
    $money = function ($value) { return '$ '.gw_number_format((float)$value, 2); }; ?>
<style>
.gw-pay{max-width:1100px;margin:0 auto 18px;border:1px solid #e3e8f0;border-radius:12px;background:#fff;box-shadow:0 2px 8px rgba(30,41,59,.06);color:#1e293b;overflow:hidden}
.gw-pay *{box-sizing:border-box}
.gw-pay-head{display:flex;align-items:center;flex-wrap:wrap;gap:12px;padding:12px 18px;background:#364978;color:#fff}
.gw-pay-icon{display:flex;align-items:center;justify-content:center;flex:0 0 38px;height:38px;border-radius:9px;background:rgba(255,255,255,.14);font-size:16px}
.gw-pay-title{flex:1 1 200px;min-width:0}
.gw-pay-title small{display:block;color:#cbd5e1;font-size:11px;font-weight:600;letter-spacing:.4px;line-height:1.3;text-transform:uppercase}
.gw-pay-title strong{font-size:17px;font-weight:700;line-height:1.3}
.gw-pay-state{display:inline-block;margin-left:8px;padding:2px 10px;border-radius:999px;font-size:11px;font-weight:700;line-height:1.5;vertical-align:2px}
.gw-pay-green{background:#dcfce7;color:#166534}.gw-pay-amber{background:#fef3c7;color:#92400e}
.gw-pay-red{background:#fee2e2;color:#b91c1c}.gw-pay-grey{background:#f1f5f9;color:#475569}
.gw-pay-actions{display:flex;align-items:center;flex-wrap:wrap;gap:8px}
/* !important: AdminLTE.css forces its own background on every button:hover. */
.gw-pay-btn,.gw-pay-btn:focus{display:inline-flex;align-items:center;gap:7px;height:36px;margin:0;padding:0 14px;border:1px solid rgba(255,255,255,.45);border-radius:8px;background:transparent;color:#fff;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;cursor:pointer}
.gw-pay-btn:hover{border:1px solid #fff!important;background:#fff!important;color:#364978!important}
.gw-pay-btn:focus-visible{outline:0;box-shadow:0 0 0 3px rgba(255,255,255,.35)}
.gw-pay-btn[disabled]{opacity:.6;cursor:wait}
.gw-pay-btn.is-primary{border-color:#16a34a;background:#16a34a}
.gw-pay-btn.is-primary:hover{border-color:#15803d!important;background:#15803d!important;color:#fff!important}
.gw-pay-tiles{display:grid;grid-template-columns:repeat(4,minmax(0,1fr))}
.gw-pay-tile{padding:14px 18px;border-left:1px solid #e3e8f0}
.gw-pay-tile:first-child{border-left:0}
.gw-pay-tile span{display:block;color:#64748b;font-size:11px;font-weight:600;letter-spacing:.4px;text-transform:uppercase}
.gw-pay-tile b{display:block;margin-top:3px;font-size:20px;font-weight:700;line-height:1.3;font-variant-numeric:tabular-nums}
.gw-pay-tile .is-paid{color:#15803d}.gw-pay-tile .is-due{color:#b91c1c}
.gw-pay-progress{display:flex;align-items:center;gap:12px;padding:0 18px 14px;color:#475569;font-size:12px;font-weight:600}
.gw-pay-bar{flex:1;height:8px;border-radius:999px;background:#e2e8f0;overflow:hidden}
.gw-pay-bar i{display:block;height:100%;border-radius:999px;background:#16a34a}
@media(max-width:767px){.gw-pay-tiles{grid-template-columns:repeat(2,minmax(0,1fr))}.gw-pay-tile:nth-child(odd){border-left:0}.gw-pay-tile:nth-child(n+3){border-top:1px solid #e3e8f0}.gw-pay-progress{padding-top:14px;border-top:1px solid #e3e8f0}}
@media print{.gw-pay{display:none!important}}
</style>
<div class="gw-pay no-print">
    <div class="gw-pay-head">
        <span class="gw-pay-icon"><i class="fa fa-file-text-o"></i></span>
        <div class="gw-pay-title">
            <small>Payment of invoice</small>
            <strong><?php echo $h($invoice['invoice_no']); ?></strong><span class="gw-pay-state gw-pay-<?php echo $summary['tone']; ?>"><?php echo $summary['state']; ?></span>
        </div>
        <div class="gw-pay-actions"><?php echo $actions; ?></div>
    </div>
    <div class="gw-pay-tiles">
        <div class="gw-pay-tile"><span>Invoice Amount</span><b><?php echo $money($summary['total']); ?></b></div>
        <div class="gw-pay-tile"><span>Already Paid</span><b class="is-paid"><?php echo $money($summary['paid']); ?></b></div>
        <div class="gw-pay-tile"><span>Balance to Pay</span><b class="<?php echo gw_num($summary['balance']) > 0 ? 'is-due' : 'is-paid'; ?>"><?php echo $money($summary['balance']); ?></b></div>
        <div class="gw-pay-tile"><span>Receipts</span><b><?php echo $summary['count']; ?></b></div>
    </div>
    <div class="gw-pay-progress">
        <div class="gw-pay-bar"><i style="width:<?php echo $summary['percent']; ?>%"></i></div>
        <?php echo $summary['percent']; ?>% paid
    </div>
</div>
<?php }

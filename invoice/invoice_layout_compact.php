<?php require_once __DIR__ . '/../php_compat.php';
/* The five non-tax invoice templates (Debit Notes), 2026-12-16:
 *   profit          Profit                blue bands, Quantity / Unit Price, NOT FOR DECLARATION notes
 *   parking_fee     Parking Fee           as Profit with green bands and "Plate number"
 *   pfm_ot_non_tax  SCSOF                 THE GATEWAY CAMBODIA heading, green bands, bank details block
 *   pfm_scsf_rta    SCSF RTA              identical to SCSOF; only the invoice number prefix differs
 *   tacc_debit_note Apartment Rental Fee  Customer box, DN No. block, Total / Grand Total
 * Bank details come from the invoice's biller profile. */
$is_debit_note = $invoice_layout === 'tacc_debit_note';                       // Apartment Rental Fee
$is_fee_note = gw_in_array($invoice_layout, array('profit', 'parking_fee'), true);  // Profit / Parking Fee
$is_parking = $invoice_layout === 'parking_fee';
$is_profit = $invoice_layout === 'profit';
$is_scsf = !$is_debit_note && !$is_fee_note;                                    // SCSOF / SCSF RTA
$customer_name_value = gw_trim($invoice_customer_company_name) !== '' ? $invoice_customer_company_name : $invoice_customer_name;
$attn_value = gw_trim($invoice_customer_company_name) !== '' && gw_trim($invoice_customer_company_name) !== gw_trim($invoice_customer_name) ? $invoice_customer_name : '';

if ($is_debit_note) {
    $customer_fields = array('Name' => $customer_name_value, 'Address' => $invoice_customer_address, 'Attn' => $attn_value, 'Tel' => $invoice_customer_contact);
    $document_fields = array('DN No' => $invoice_no, 'DN Date' => $invoice_date_en, 'Payment Due' => $invoice_due_date_en,
        'Office No' => $document_unit_label, 'RTA No' => '');
} elseif ($is_fee_note) {
    $customer_fields = array('Customer Name' => $customer_name_value, 'Address' => $invoice_customer_address);
    if ($is_parking) $customer_fields['Plate number'] = '';
    else $customer_fields['Attn'] = $attn_value;
    $customer_fields['Tel'] = $invoice_customer_contact;
    $document_fields = array('Invoice No' => $invoice_no, 'Invoice Date' => $invoice_date_en, 'Payment Due' => $invoice_due_date_en,
        'Block/Unit' => $document_unit_label);
} else {
    // 2026-12-26 (Canva): SCSOF / SCSF RTA show their prefix before the invoice number.
    $scsf_prefix = $invoice_layout === 'pfm_scsf_rta' ? 'SCSFRTA-' : 'SCSOF-';
    if (gw_strpos($invoice_no, $scsf_prefix) !== 0) $invoice_no = $scsf_prefix.$invoice_no;
    $customer_fields = array('Owner /Tenant Name' => $customer_name_value, 'Address' => $invoice_customer_address,
        'Attn' => $attn_value, 'Tel' => $invoice_customer_contact, 'Email' => $invoice_customer_email);
    $document_fields = array('Invoice Number' => $invoice_no, 'Invoice Date' => $invoice_date_en, 'Payment Due' => $invoice_due_date_en,
        'Block/Unit' => $document_unit_label);
}
$has_qty = $is_debit_note || $is_fee_note;
$column_count = $has_qty ? 5 : 3;
$minimum_rows = $is_debit_note ? 9 : ($is_fee_note ? 6 : 8);

$debit_notes = function () use ($bank_fields, $bank_address, $is_parking, $is_profit) {
    ?>
    <div class="gw-sheet-debit-notes">
        <div>***NOT FOR DECLARATION</div>
        <div>*** Note: The above not include Withholding tax.</div>
        <div>If pay in cheque please crossed or payable to:</div>
        <?php
        ?>
        <div class="gw-sheet-bank-title">Bank Details:</div>
        <?php
        // Same bank block as the Tax Invoice (2026-12-21): name, fixed account number, Swift, bank, type, address.
        $bank_labels = array('bank_account_name'=>'Bank Account Name', 'bank_account_number'=>'Account Number',
            'bank_swift'=>'Swift code', 'bank_name'=>'Beneficiary Bank', 'bank_account_type'=>'Account Type');
        $show_bank_address_label = false;
        $show_unlabelled_bank_address = true;
        // Parking Fee / Profit (2026-12-26): no Account Type line and no bank address line.
        $hide_bank_rows = ($is_parking || $is_profit) ? array('bank_account_type') : array();
        $hide_bank_address = $is_parking || $is_profit;
        require __DIR__.'/invoice_bank_details.php';
        ?>
        <div>Thanks you in advance for your prompt and settlement.</div>
    </div>
    <?php
};
$signatures = function () use ($is_debit_note, $is_fee_note) {
    if ($is_debit_note) { $left = "Customer's Signature"; $right = 'Authorized Signature'; }
    elseif ($is_fee_note) { $left = 'Acknowledgement By:'; $right = 'Authorised Signatory'; }
    else { $left = 'Receipt &amp; Acknowledgement'; $right = 'Approved by:'; }
    echo '<div class="gw-sheet-signatures"><div>'.$left.'</div><div>'.$right.'</div></div>';
};
?>
<?php if ($is_scsf) { ?>
    <?php // SCSOF / SCSF RTA (2026-12-26): fixed heading, the same on both templates, whatever the biller profile says. ?>
    <header class="gw-sheet-issuer">
        <strong>The Gateway Cambodia</strong>
        <div>Add: Phum 10, Sangkat Phsar Depor 3, Khan Toul Kork, Phnom Penh, Cambodia</div>
    </header>
<?php } elseif ($is_parking || $is_profit) { ?>
    <?php // Parking Fee / Profit (2026-12-26): fixed address, whatever the biller profile says. ?>
    <header class="gw-sheet-issuer"><div>Add: Phum 10, Sangkat Phsar Depor 3, Khan Toul Kork, Phnom Penh, Cambodia</div></header>
<?php } elseif ($is_fee_note) { ?>
    <header class="gw-sheet-issuer"><div>Add: <?php echo invoice_view_escape($document_address); ?></div></header>
<?php } ?>
<h1 class="gw-sheet-title" id="gw-invoice-title">Debit Note</h1>
<div class="gw-sheet-info">
    <dl class="gw-sheet-document">
        <?php foreach ($document_fields as $label => $value) { ?>
            <div><dt><?php echo $label; ?>:</dt><dd><?php echo invoice_view_escape($value); ?></dd></div>
        <?php } ?>
    </dl>
    <section class="gw-sheet-customer">
        <h2><?php echo $is_debit_note ? 'Customer' : 'Bill To:'; ?></h2>
        <dl>
            <?php foreach ($customer_fields as $label => $value) { ?>
                <div><dt><?php echo $label; ?>:</dt><dd><?php echo nl2br(invoice_view_escape($value)); ?></dd></div>
            <?php } ?>
        </dl>
    </section>
</div>

<div class="gw-sheet-table-wrap">
    <table class="gw-sheet-items">
        <colgroup>
            <col class="gw-sheet-col-no"><col class="gw-sheet-col-description">
            <?php if ($has_qty) { ?><col class="gw-sheet-col-qty"><col class="gw-sheet-col-rate"><?php } ?>
            <col class="gw-sheet-col-total">
        </colgroup>
        <thead>
            <tr>
                <th scope="col"><?php echo $is_debit_note ? 'No' : 'Num.'; ?></th>
                <th scope="col">Description</th>
                <?php if ($has_qty) { ?><th scope="col"><?php echo $is_debit_note ? 'Qty' : 'Quantity'; ?></th><th scope="col">Unit Price</th><?php } ?>
                <th scope="col"><?php echo $is_debit_note ? 'Amount' : 'Amounts (USD)'; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($is_debit_note) { ?><tr><td colspan="5" class="gw-sheet-period">Period: <?php echo invoice_view_escape($billing_period); ?></td></tr><?php } ?>
            <?php $row_number = 0; ?>
            <?php while ($detail_result && ($detail = mysql_fetch_assoc($detail_result))) { ?>
                <tr>
                    <td><?php echo ++$row_number; ?></td>
                    <td class="gw-invoice-description"><?php echo invoice_view_escape(invoice_view_item_name($detail, $invoice_unit, $link)); ?></td>
                    <?php if ($has_qty) { ?>
                        <td class="gw-sheet-qty"><?php echo invoice_view_escape($detail['invoice_item_unit']); ?></td>
                        <td class="gw-invoice-money"><?php echo invoice_view_money($detail['invoice_item_rate']); ?></td>
                    <?php } ?>
                    <td class="gw-invoice-money"><?php echo invoice_view_money($detail['invoice_item_total']); ?></td>
                </tr>
            <?php } ?>
            <?php if (!$is_debit_note && $billing_period !== '') { $row_number++; ?>
                <tr><td></td><td><?php echo invoice_view_escape($billing_period); ?></td><?php echo gw_str_repeat('<td></td>', gw_num($column_count) - 2); ?></tr>
            <?php } ?>
            <?php for ($row = $row_number; gw_rel($row , '<',  $minimum_rows); $row++) { ?>
                <tr aria-hidden="true"><?php for ($column = 0; gw_rel($column , '<',  $column_count); $column++) { ?><td></td><?php } ?></tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <?php if ($is_debit_note) { ?>
                <?php /* 2026-12-26: totals sit in bordered rows right under the item table (Canva layout):
                         Total row across No..Qty, amount in words beside VAT / Grand Total. */ ?>
                <tr class="gw-sheet-subtotal">
                    <th scope="row" colspan="3">Total:</th><td></td>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo invoice_view_money($invoice_sub_total); ?></span></span></td>
                </tr>
                <tr class="gw-sheet-debit-words">
                    <td colspan="3" rowspan="2" class="gw-sheet-words-cell"><span class="gw-sheet-words-label">Amount in words:</span> <span><?php echo invoice_view_escape($invoice_amount_words); ?></span></td>
                    <th scope="row"><?php echo $has_invoice_tax ? 'VAT' : ''; ?></th>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo $has_invoice_tax ? invoice_view_money($invoice_tax_amount) : ''; ?></span></span></td>
                </tr>
                <tr class="gw-sheet-grand">
                    <th scope="row">Grand Total:</th>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo invoice_view_money($invoice_net_total); ?></span></span></td>
                </tr>
            <?php } elseif ($is_fee_note) { ?>
                <?php /* Profit (2026-12-26): no VAT row. */ ?>
                <?php if ($has_invoice_tax && !$is_profit) { ?><tr><th scope="row" colspan="4">VAT (<?php echo invoice_view_escape($tax_percentage); ?>%)</th><td class="gw-invoice-money">$ <?php echo invoice_view_money($invoice_tax_amount); ?></td></tr><?php } ?>
                <tr class="gw-sheet-summary-gap" aria-hidden="true"><td colspan="5"></td></tr>
                <tr class="gw-sheet-words">
                    <td colspan="2" class="gw-sheet-fee-words"><span>Amount in words:</span> <?php echo invoice_view_escape($invoice_amount_words); ?></td>
                    <th scope="row" colspan="2" class="gw-sheet-total-label"><?php echo $is_parking ? '' : 'Total Amount USD :'; ?></th>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo invoice_view_money($invoice_net_total); ?></span></span></td>
                </tr>
            <?php } else { ?>
                <?php /* SCSOF / SCSF RTA are non-tax Debit Notes (2026-12-26): no Sub Total / VAT rows. */ ?>
                <tr class="gw-sheet-summary-gap" aria-hidden="true"><td colspan="3"></td></tr>
                <tr class="gw-sheet-words">
                    <th scope="row">Amount in words:</th><td><?php echo invoice_view_escape($invoice_amount_words); ?></td>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo invoice_view_money($invoice_net_total); ?></span></span></td>
                </tr>
            <?php } ?>
        </tfoot>
    </table>
</div>

<?php
// All five non-tax templates (2026-12-21): bank details first, signatures at the bottom (as Parking Fee).
if ($is_profit) { $signatures(); $debit_notes(); }                           // Profit (2026-12-26): bank details at the bottom
elseif ($is_debit_note || $is_fee_note) { $debit_notes(); $signatures(); }   // Apartment / Parking
else {
    // SCSOF / SCSF RTA (Canva, 2026-12-26): signatures first, bank details at the bottom of the page.
    $signatures(); ?>
    <div class="gw-sheet-bank">
        <?php
        $bank_labels = array('bank_account_name'=>'Account Holder Name', 'bank_account_number'=>'Account Number',
            'bank_name'=>"Bank's Name", 'bank_swift'=>'SWIFT Code');
        $show_bank_address_label = true;
        $bank_region = gw_implode(', ', gw_array_unique(gw_array_filter(array($bank_fields['bank_address_city'], $bank_fields['bank_address_country']), 'strlen')));
        $region_suffix = ', '.$bank_region;
        if ($bank_region !== '' && gw_substr($bank_address, -gw_strlen($region_suffix)) === $region_suffix) {
            $bank_address_display = gw_substr($bank_address, 0, -gw_strlen($region_suffix))."\n".$bank_region;
        }
        require __DIR__.'/invoice_bank_details.php';
        ?>
    </div>
<?php } ?>

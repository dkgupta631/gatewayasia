<?php
$is_debit_note = $invoice_layout === 'tacc_debit_note';
$is_scsf = $invoice_layout === 'pfm_scsf_rta';
$customer_fields = array(
    ($is_debit_note ? 'Name' : 'Customer Name') => trim($invoice_customer_company_name) !== '' ? $invoice_customer_company_name : $invoice_customer_name,
    'Address' => $invoice_customer_address,
    'Attn' => trim($invoice_customer_company_name) !== '' && trim($invoice_customer_company_name) !== trim($invoice_customer_name) ? $invoice_customer_name : '',
    'Tel' => $invoice_customer_contact,
);
if ($is_scsf) $customer_fields['Email'] = $invoice_customer_email;
$document_fields = array(
    ($is_debit_note ? 'DN No' : 'INV No. #') => $invoice_no,
    ($is_debit_note ? 'DN Date' : 'INV Date') => $invoice_date_en,
    'Payment Due' => $invoice_due_date_en,
    ($is_debit_note ? 'Office Tower' : 'Block/Unit') => $document_unit_label,
);
$column_count = $is_debit_note ? 5 : 3;
$minimum_rows = $is_debit_note ? 9 : ($is_scsf ? 5 : 8);
?>
<?php if (!$is_debit_note) { ?>
    <header class="gw-sheet-issuer">
        <?php if ($invoice_company_lines) { ?><strong><?php echo invoice_view_escape(implode(' ', $invoice_company_lines)); ?></strong><?php } ?>
        <div>Add: <?php echo invoice_view_escape($document_address); ?></div>
    </header>
<?php } ?>
<h1 class="gw-sheet-title" id="gw-invoice-title"><?php echo $is_debit_note ? 'Debit Note' : 'INVOICE'; ?></h1>
<div class="gw-sheet-info">
    <dl class="gw-sheet-document">
        <?php foreach ($document_fields as $label => $value) { ?>
            <div><dt><?php echo $label; ?><?php echo $label === 'INV No. #' ? '' : ':'; ?></dt><dd><?php echo invoice_view_escape($value); ?></dd></div>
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
            <?php if ($is_debit_note) { ?><col class="gw-sheet-col-qty"><col class="gw-sheet-col-rate"><?php } ?>
            <col class="gw-sheet-col-total">
        </colgroup>
        <thead>
            <tr>
                <th scope="col"><?php echo $is_debit_note ? 'No' : 'Num.'; ?></th>
                <th scope="col" aria-label="Description"><?php echo $is_debit_note ? '' : 'Description'; ?></th>
                <?php if ($is_debit_note) { ?><th scope="col">Qty</th><th scope="col">Unit Price</th><?php } ?>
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
                    <?php if ($is_debit_note) { ?>
                        <td><?php echo invoice_view_escape($detail['invoice_item_unit']); ?></td>
                        <td class="gw-invoice-money"><?php echo invoice_view_money($detail['invoice_item_rate']); ?></td>
                    <?php } ?>
                    <td class="gw-invoice-money"><?php echo invoice_view_money($detail['invoice_item_total']); ?></td>
                </tr>
            <?php } ?>
            <?php if (!$is_debit_note && $billing_period !== '') { $row_number++; ?>
                <tr><td></td><td><?php echo invoice_view_escape($billing_period); ?></td><td></td></tr>
            <?php } ?>
            <?php for ($row = $row_number; $row < $minimum_rows; $row++) { ?>
                <tr aria-hidden="true"><?php for ($column = 0; $column < $column_count; $column++) { ?><td></td><?php } ?></tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <?php if ($is_debit_note) { ?>
                <tr class="gw-sheet-summary-spacer" aria-hidden="true"><td></td><td></td><td></td><td></td><td></td></tr>
                <tr class="gw-sheet-subtotal">
                    <th scope="row">Total:</th><td></td><td></td><td></td>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo invoice_view_money($invoice_sub_total); ?></span></span></td>
                </tr>
                <tr class="gw-sheet-debit-words">
                    <th scope="row">Amount in</th><td rowspan="2"><?php echo invoice_view_escape($invoice_amount_words); ?></td><td></td>
                    <td><?php echo $has_invoice_tax ? 'VAT' : ''; ?></td>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo $has_invoice_tax ? invoice_view_money($invoice_tax_amount) : ''; ?></span></span></td>
                </tr>
                <tr class="gw-sheet-grand">
                    <td></td><td></td><th scope="row">Grand Total:</th>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo invoice_view_money($invoice_net_total); ?></span></span></td>
                </tr>
            <?php } else { ?>
                <?php if ($has_invoice_tax) { ?><tr><th scope="row" colspan="2">VAT (<?php echo invoice_view_escape($tax_percentage); ?>%)</th><td class="gw-invoice-money">$ <?php echo invoice_view_money($invoice_tax_amount); ?></td></tr><?php } ?>
                <tr class="gw-sheet-summary-gap" aria-hidden="true"><td colspan="3"></td></tr>
                <tr class="gw-sheet-words">
                    <th scope="row">Amount in words:</th><td><?php echo invoice_view_escape($invoice_amount_words); ?></td>
                    <td><span class="gw-sheet-currency"><span>$</span><span><?php echo invoice_view_money($invoice_net_total); ?></span></span></td>
                </tr>
            <?php } ?>
        </tfoot>
    </table>
</div>

<?php if ($is_debit_note) { ?>
    <div class="gw-sheet-debit-notes">
        <div>***NOT FOR DECLARATION</div>
        <div>*** Note: The above not include Withholding tax.</div>
        <div>If pay in cheque please crossed or payable to:</div>
        <?php
        $bank_labels = array('bank_account_name'=>'Account Name', 'bank_account_number'=>'Account Number', 'bank_name'=>'Bank Name');
        $show_bank_address_label = false;
        $show_unlabelled_bank_address = false;
        require __DIR__.'/invoice_bank_details.php';
        ?>
        <div>Thanks you in advance for your prompt and settlement.</div>
    </div>
<?php } ?>
<div class="gw-sheet-signatures">
    <div><?php echo $is_debit_note ? "Customer's Signature" : 'Receipt &amp; Acknowledgement By:'; ?></div>
    <div><?php echo $is_debit_note ? 'Authorized Signature' : 'Approved by:'; ?></div>
</div>
<?php if (!$is_debit_note) { ?>
    <div class="gw-sheet-bank">
        <?php
        $bank_labels = array('bank_account_name'=>'Account Holder Name', 'bank_account_number'=>'Account Number',
            'bank_name'=>"Bank's Name", 'bank_swift'=>'SWIFT Code');
        $show_bank_address_label = true;
        $bank_region = implode(', ', array_unique(array_filter(array($bank_fields['bank_address_city'], $bank_fields['bank_address_country']), 'strlen')));
        $region_suffix = ', '.$bank_region;
        if ($bank_region !== '' && substr($bank_address, -strlen($region_suffix)) === $region_suffix) {
            $bank_address_display = substr($bank_address, 0, -strlen($region_suffix))."\n".$bank_region;
        }
        require __DIR__.'/invoice_bank_details.php';
        ?>
    </div>
<?php } ?>

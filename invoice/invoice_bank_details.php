<?php
$bank_address_display = isset($bank_address_display) ? $bank_address_display : $bank_address;
$show_unlabelled_bank_address = !isset($show_unlabelled_bank_address) || $show_unlabelled_bank_address;
?>
<dl class="gw-invoice-bank">
    <?php foreach ($bank_labels as $key => $label) { ?>
        <div><dt><?php echo invoice_view_escape($label); ?>:</dt><dd><?php echo invoice_view_escape($bank_fields[$key]); ?></dd></div>
    <?php } ?>
    <?php if ($show_bank_address_label) { ?>
        <div><dt>Bank's Address:</dt><dd><?php echo nl2br(invoice_view_escape($bank_address_display)); ?></dd></div>
    <?php } ?>
</dl>
<?php if (!$show_bank_address_label && $show_unlabelled_bank_address && $bank_address !== '') { ?><p><?php echo invoice_view_escape($bank_address); ?></p><?php } ?>
<?php $legacy_payment_text = gateway_biller_legacy_payment_for_invoice($bank_fields, $bank_labels,
    $show_bank_address_label || $show_unlabelled_bank_address ? $bank_address : ''); ?>
<?php if ($legacy_payment_text !== '') { ?><p><?php echo nl2br(invoice_view_escape($legacy_payment_text)); ?></p><?php } ?>

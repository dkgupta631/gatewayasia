<?php
if (empty($readonly_contract['contract_id'])) {
    http_response_code(404);
    exit;
}
require_once __DIR__.'/../contract_template/contract_template_helpers.php';

$escape = function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$contract_id = (int)$readonly_contract['contract_id'];
$template_id = (int)$readonly_contract['contract_template_id'];
$result = $template_id ? readonly_contract_query(
    "SELECT template_name, template_logo, template_header, template_body, template_footer, template_type
     FROM tbl_contract_template WHERE template_id=$template_id LIMIT 1",
    'selected contract template'
) : false;
$template = $result ? mysql_fetch_assoc($result) : false;
$is_sale = in_array(strtolower($readonly_contract['contract_type']), array('deal','sale','scon'), true);
$chinese = (isset($readonly_contract['contract_template_lang']) && (int)$readonly_contract['contract_template_lang'] === 2)
    || ($template && isset($template['template_type']) && $template['template_type'] === 'chinese_rent');
$language = $chinese ? 'zh-Hans' : 'en';
$title = $chinese ? ($is_sale ? '销售合同' : '租赁合同') : ($is_sale ? 'Sales Contract' : 'Leasing Contract');
$reference = preg_replace('/^CON\//i', $is_sale ? 'SCON/' : 'RCON/', $readonly_contract['contreact_ref_no']);
$details_url = 'view_contract.php?readonly=1&contractid='.$contract_id;
$document_html = '';
$notice = $template_id && !$result
    ? 'The contract template could not be loaded. Please try again.'
    : 'Select a populated contract template on the Edit Contract page before exporting this contract.';
if ($template && trim((string)$template['template_body']) !== '') {
    $date_format = $chinese ? 'Y年n月j日' : 'd F Y';
    $parse_date = function ($value) {
        $value = substr((string)$value, 0, 10);
        $parsed = DateTime::createFromFormat('!Y-m-d', $value);
        return $parsed && $parsed->format('Y-m-d') === $value ? $parsed : false;
    };
    $customer = trim($readonly_contract['checklist_salutation'].' '.(
        !empty($readonly_contract['checklist_name']) ? $readonly_contract['checklist_name'] : $readonly_contract['lead_guest_name']
    ));
    $customer_address = implode(', ', array_filter(array($readonly_contract['lead_address'], $readonly_contract['lead_city'],
        $readonly_contract['lead_state'], $readonly_contract['lead_country'])));
    $amount = (float)$readonly_contract['contract_sale_amount_or_rent_per'];
    if (!$is_sale && (float)$readonly_contract['monthly_contract_rent'] > 0) {
        $amount = (float)$readonly_contract['monthly_contract_rent'];
    }
    $logo = trim((string)$template['template_logo']);
    if ($logo === '') $logo = trim((string)$readonly_contract['contract_img']);
    $logo_html = $logo !== '' ? '<img class="gw-contract-logo" alt="" src="../img/upload/'.rawurlencode(basename($logo)).'">' : '';
    $months = 0;
    $start_date = $parse_date($readonly_contract['contract_checkin']);
    $end_date = $parse_date($readonly_contract['contract_check_out']);
    $contract_date = $parse_date($readonly_contract['contract_date']);
    $start = $start_date ? $start_date->format($date_format) : '';
    $end = $end_date ? $end_date->format($date_format) : '';
    if ($start_date && $end_date) {
        $duration = $start_date->diff($end_date);
        $months = max(1, $duration->y * 12 + $duration->m);
    }

    $source = $template['template_header'].$template['template_body'].$template['template_footer'];
    $document_queries = count($readonly_query_errors);
    $utilities = array();
    $deposits = array();
    if (strpos($source, '{allutility}') !== false || strpos($source, '{all_utilitys}') !== false) {
        $utilities = readonly_contract_rows(
            "SELECT um.utility_master_name AS Utility, uc.utility_contract_amount_per_unit AS Rate,
                    bc.tbl_billing_name AS Period
             FROM tbl_utility_contract uc
             LEFT JOIN tbl_utility_master um ON um.utility_master_id=uc.utility_contract_master_id
             LEFT JOIN tbl_billing_cycle bc ON bc.tbl_billing_id=uc.utility_contract_pay_period
             WHERE uc.utility_contract_ids=$contract_id AND uc.utility_contract_amount_per_unit<>0", 'lease utility terms'
        );
    }
    if (strpos($source, '{deposit_history}') !== false) {
        $received = $chinese ? '已收款' : 'Received';
        $returned = $chinese ? '已退还或调整' : 'Returned/Adjusted';
        $deposits = readonly_contract_rows(
            "SELECT deposit_date AS Date, deposit_desc AS Description, deposit_pay_method AS Method,
                    CASE WHEN deposit_action=1 THEN '$received' ELSE '$returned' END AS Action, depodit_amount AS Amount
             FROM deposit_history WHERE contract_id=$contract_id ORDER BY deposit_date, deposit_id", 'lease deposit history'
        );
    }

    $table_html = function ($rows, $labels) use ($chinese) {
        if (!$rows) return '';
        if ($chinese) {
            $rows = array_map(function ($row) use ($labels) { return array_combine($labels, array_values($row)); }, $rows);
        }
        ob_start();
        readonly_contract_table($rows);
        return ob_get_clean();
    };
    $utility_html = $table_html($utilities, array('公用事业', '费率', '周期'));
    $deposit_html = $table_html($deposits, array('日期', '说明', '支付方式', '状态', '金额'));

    $amount_in_words = number_format($amount, 2);
    if (class_exists('NumberFormatter')) {
        $formatter = new NumberFormatter($chinese ? 'zh_CN' : 'en', NumberFormatter::SPELLOUT);
        if ($chinese) {
            $words = $formatter->format(round($amount, 2));
            if ($words !== false) $amount_in_words = $words;
        } else {
            list($dollars, $cents) = explode('.', number_format(abs($amount), 2, '.', ''));
            $amount_in_words = ($amount < 0 ? 'minus ' : '').$formatter->format((float)$dollars);
            if ((int)$cents) $amount_in_words .= ' and '.$formatter->format((int)$cents).' cents';
        }
    }

    $values = array_map($escape, array(
        'contract_no' => $reference, 'contract_number' => $reference,
        'ownername' => $readonly_contract['owner_name'], 'lessor_name' => $readonly_contract['owner_name'],
        'owneraddress' => $readonly_contract['owner_address'], 'roomno' => $readonly_contract['unit_no'],
        'checkin' => $start, 'checkout' => $end, 'contract_checkin' => $start, 'contract_check_out' => $end,
        'monthlyrentinnumber' => number_format($amount, 2), 'monthly_contract_rent' => number_format($amount, 2),
        'monthlyrentinwords' => $amount_in_words, 'place' => $readonly_contract['contract_place'],
        'date' => $contract_date ? $contract_date->format($date_format) : '', 'now_date' => date($date_format),
        'customer_name' => $customer, 'customer_company' => $readonly_contract['lead_company_name'],
        'id_pp_no' => $readonly_contract['document_customer_id'], 'period_month' => $months ?: '',
        'contract_deposit' => number_format((float)$readonly_contract['contract_deposit'], 2),
    ));
    $values['logo'] = $logo_html;
    $values['lessee'] = implode('<br>', array_map($escape, array_filter(array($customer, $readonly_contract['lead_company_name'], $customer_address))));
    $values['allutility'] = $values['all_utilitys'] = $utility_html;
    $values['deposit_history'] = $deposit_html;
    $values['contract_clause'] = gateway_contract_document_html($readonly_contract['contract_clause']);
    if (count($readonly_query_errors) > $document_queries) {
        $notice = $chinese ? '无法加载合同中的公用事业或押金记录。请重试。'
            : 'The utility or deposit records required by this template could not be loaded. Please try again.';
        http_response_code(503);
    } else {
        $document_html = gateway_contract_document_html(gateway_contract_merge_template($source, $values));
        if ($logo_html !== '' && strpos($source, '{logo}') === false) $document_html = $logo_html.$document_html;
    }
}
$file_base = trim(preg_replace('/[^A-Za-z0-9_.-]+/', '-', (string)$reference), '-');
if ($file_base === '') $file_base = 'contract-'.$contract_id;
?>
<!DOCTYPE html>
<html lang="<?php echo $language; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $escape($title.' '.$reference); ?></title>
    <link rel="stylesheet" href="../dist/css/gateway-document-fonts.css?v=20261201" data-gateway-document-fonts>
    <style>
    body { margin: 0; padding: 16px; background: #f4f5f6; color: #222; font: 14px/1.5 Roboto, Battambang, "Microsoft YaHei", "PingFang SC", Arial, sans-serif; }
    .gw-contract-actions { max-width: 794px; margin: 0 auto 12px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .gw-contract-actions a, .gw-contract-actions button { padding: 6px 9px; border: 1px solid #ccc; border-radius: 4px; background: #fff; color: #1e3c63; font: inherit; text-decoration: none; cursor: pointer; }
    .gw-contract-document, .gw-contract-notice { box-sizing: border-box; max-width: 100%; width: 794px; background: #fff; padding: 25px; margin: auto; }
    .gw-contract-document img { max-width: 100%; height: auto; }
    .gw-contract-document .gw-contract-logo { display: block; max-width: 180px; max-height: 100px; object-fit: contain; margin: 0 0 12px auto; }
    .gw-contract-document table { max-width: 100%; }
    .gw-contract-document .table { border-collapse: collapse; width: 100%; }
    .gw-contract-document .table td, .gw-contract-document .table th { border: 1px solid #bbb; padding: 3px 6px; text-align: left; }
    .gw-contract-pdf { max-width: none; margin-left: 0; }
    @page { size: A4 portrait; margin: 10mm; }
    @media print {
        body { padding: 0; background: #fff; }
        .gw-contract-actions { display: none; }
        .gw-contract-document { width: 100%; padding: 0; }
        .gw-contract-document tr, .gw-contract-document img { break-inside: avoid; }
    }
    </style>
</head>
<body>
    <nav class="gw-contract-actions">
        <a href="<?php echo $escape($details_url); ?>">Contract Details</a>
        <?php if ($document_html !== '') { ?>
            <button type="button" onclick="window.print()">Print</button>
            <button type="button" id="gateway-contract-pdf">Download PDF</button>
            <button type="button" id="gateway-contract-doc">Download DOC</button>
            <span role="status" id="gateway-contract-pdf-status"></span>
        <?php } ?>
    </nav>
    <?php if ($document_html === '') { ?>
        <div class="gw-contract-notice" role="alert"><?php echo $escape($notice); ?></div>
    <?php } else { ?>
        <article class="gw-contract-document" id="gateway-contract-document">
            <?php echo $document_html; ?>
        </article>
        <script src="../dist/js/jspdf/jspdf.debug.js"></script>
        <script src="../dist/js/vendor/html-to-image-1.11.13.js"></script>
        <script src="../dist/js/gateway-document-pdf.js?v=20261201-2"></script>
        <script>
        (function () {
            var fileBase = <?php echo json_encode($file_base); ?>;
            gatewayBindDocumentPdf({
                documentId: 'gateway-contract-document',
                buttonId: 'gateway-contract-pdf',
                layoutClass: 'gw-contract-pdf',
                keepTogether: 'img, tr, h1, h2, h3, h4, p, li',
                filename: fileBase + '.pdf',
                printOnRemoteImage: true,
                autoDownload: <?php echo isset($_GET['pdf']) ? 'true' : 'false'; ?>
            });
            function exportDoc() {
                var markup = document.getElementById('gateway-contract-document').innerHTML;
                var blob = new Blob(['<!DOCTYPE html><meta charset="utf-8">', markup], { type: 'application/msword' });
                var link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = fileBase + '.doc';
                link.click();
                setTimeout(function () { URL.revokeObjectURL(link.href); }, 0);
            }
            document.getElementById('gateway-contract-doc').addEventListener('click', exportDoc);
            <?php if (isset($_GET['doc'])) { ?>window.addEventListener('load', exportDoc);<?php } ?>
        }());
        </script>
    <?php } ?>
</body>
</html>

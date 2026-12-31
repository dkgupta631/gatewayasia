<?php require_once __DIR__ . '/../php_compat.php';
if (empty($readonly_contract['contract_id'])) {
    http_response_code(404);
    exit;
}
require_once __DIR__.'/../contract_template/contract_template_helpers.php';

/* Standard contract particulars (parties, property, terms, signatures) built from already
 * escaped merge values. Used when the template body has no merge fields of its own. */
function gateway_contract_particulars_html($v, $is_sale, $chinese, $amount_words) {
    $l = $chinese
        ? array('seller' => $is_sale ? '卖方' : '出租方', 'buyer' => $is_sale ? '买方' : '承租方', 'property' => '物业',
            'unit_type' => '单位类型', 'view' => '景观', 'term' => '期限', 'amount' => $is_sale ? '销售金额' : '月租金',
            'deposit' => '押金', 'place' => '签约地点', 'date' => '签约日期', 'no' => '合同编号', 'reg' => '注册号', 'vat' => '税号',
            'sign' => '签署', 'name' => '姓名', 'signdate' => '日期')
        : array('seller' => $is_sale ? 'Seller' : 'Lessor', 'buyer' => $is_sale ? 'Buyer' : 'Lessee', 'property' => 'Property',
            'unit_type' => 'Unit Type', 'view' => 'Location View', 'term' => 'Term', 'amount' => $is_sale ? 'Sale Amount' : 'Monthly Rent',
            'deposit' => 'Deposit', 'place' => 'Place of Contract', 'date' => 'Contract Date', 'no' => 'Contract No', 'reg' => 'Reg. No',
            'vat' => 'VAT TIN', 'sign' => 'Signature', 'name' => 'Name', 'signdate' => 'Date');
    $join = function ($parts, $glue) { return gw_implode($glue, gw_array_filter($parts, function ($p) { return gw_trim(strip_tags($p)) !== ''; })); };
    $seller = $join(array('<strong>'.$v['biller_name'].'</strong>', $v['biller_address'],
        $v['biller_reg_no'] !== '' ? $l['reg'].': '.$v['biller_reg_no'] : '', $v['biller_vat_no'] !== '' ? $l['vat'].': '.$v['biller_vat_no'] : '',
        $join(array($v['biller_contact'], $v['biller_email']), ' · ')), '<br>');
    if ($v['biller_name'] === '') $seller = $join(array('<strong>'.$v['ownername'].'</strong>', $v['owneraddress']), '<br>');
    $buyer = $join(array('<strong>'.$v['customer_name'].'</strong>', $v['customer_company'], $v['customer_address'],
        $v['id_pp_no'] !== '' ? 'ID/PP: '.$v['id_pp_no'] : '', $join(array($v['customer_contact'], $v['customer_email']), ' · ')), '<br>');
    $property = $join(array($v['complex'], $v['subdivision'], $v['unit_no']), ' / ');
    $term = $join(array($v['checkin'], $v['checkout']), ' – ');
    if ($term !== '' && $v['period_month'] !== '') $term .= ' ('.$v['period_month'].($chinese ? ' 个月' : ' months').')';
    $rows = array(
        $l['seller'] => $seller, $l['buyer'] => $buyer, $l['property'] => $property,
        $l['unit_type'] => $v['unit_type'], $l['view'] => $v['location_view'], $l['term'] => $term,
        $l['amount'] => (float)str_replace(',', '', $v['monthly_contract_rent']) != 0
            ? 'USD '.$v['monthly_contract_rent'].' <span class="gw-cd-words">('.gw_htmlspecialchars($amount_words, ENT_QUOTES, 'UTF-8').')</span>' : '',
        $l['deposit'] => (float)str_replace(',', '', $v['contract_deposit']) != 0 ? 'USD '.$v['contract_deposit'] : '',
        $l['place'] => $v['place'], $l['date'] => $v['date'],
    );
    $html = '<section class="gw-cd-particulars"><h2 class="gw-cd-title">'.$v['contract_title'].'</h2>'
        .'<p class="gw-cd-ref">'.$l['no'].': <strong>'.$v['contract_no'].'</strong></p><table class="gw-cd-table">';
    foreach ($rows as $label => $value) {
        if (gw_trim(strip_tags($value)) === '') continue;
        $html .= '<tr><th>'.$label.'</th><td>'.$value.'</td></tr>';
    }
    $html .= '</table>';
    if (gw_trim(strip_tags($v['contract_clause'])) !== '') $html .= '<div class="gw-cd-clause">'.$v['contract_clause'].'</div>';
    $html .= '<table class="gw-cd-sign"><tr>';
    foreach (array($l['seller'] => $v['biller_name'] !== '' ? $v['biller_name'] : $v['ownername'], $l['buyer'] => $v['customer_name']) as $party => $name) {
        $html .= '<td><div class="gw-cd-sign-line"></div><strong>'.$party.' '.$l['sign'].'</strong><br>'
            .$l['name'].': '.$name.'<br>'.$l['signdate'].': ____________</td>';
    }
    return $html.'</tr></table></section>';
}

$escape = function ($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$contract_id = (int)$readonly_contract['contract_id'];
$is_sale = gw_in_array(strtolower($readonly_contract['contract_type']), array('deal','sale','scon'), true);

/* Template: the one selected on the contract (Edit Contract → Template). If none is selected,
 * or it was removed, use the first active template for the contract's type. */
$template_id = (int)$readonly_contract['contract_template_id'];
$template_columns = 'template_id, template_name, template_logo, template_header, template_body, template_footer, template_type';
$result = $template_id ? readonly_contract_query(
    "SELECT $template_columns FROM tbl_contract_template WHERE template_id=$template_id LIMIT 1",
    'selected contract template'
) : false;
$template = $result ? mysql_fetch_assoc($result) : false;
$template_source = $template ? 'Selected on contract' : '';
if (!$template && (!$template_id || $result)) {
    $template_types = $is_sale ? "'sale','deal','scon'" : "'rent','rental','lease','leasing','chinese_rent'";
    $fallback = readonly_contract_query(
        "SELECT $template_columns FROM tbl_contract_template
         WHERE template_status=1 AND template_type IN ($template_types) ORDER BY template_id LIMIT 1",
        'default contract template'
    );
    $template = $fallback ? mysql_fetch_assoc($fallback) : false;
    if ($template) $template_source = 'Default for '.($is_sale ? 'sales' : 'leasing').' contracts';
}

/* Biller: the biller profile assigned to the contract's unit. Sales contracts use the unit's
 * Owner biller, rental and hotel contracts its Tenant biller (as invoices do). */
require_once __DIR__.'/../invoice/biller_template_resolver.php';
$document_unit_id = isset($readonly_contract['document_unit_id']) ? (int)$readonly_contract['document_unit_id'] : 0;
$biller = $document_unit_id ? gateway_unit_biller_profile($document_unit_id, $is_sale ? 'Sale' : 'Rent', $link) : false;
if (!$biller) $biller = array();
$biller_value = function ($key) use ($biller) { return isset($biller[$key]) ? gw_trim((string)$biller[$key]) : ''; };
$biller_name = $biller_value('company_name') !== '' ? $biller_value('company_name') : $biller_value('full_name');
$unit_type = isset($readonly_contract['document_unit_type']) ? gw_trim((string)$readonly_contract['document_unit_type']) : '';
$location_view = isset($readonly_contract['document_location_view']) ? gw_trim((string)$readonly_contract['document_location_view']) : '';
$chinese = (isset($readonly_contract['contract_template_lang']) && (int)$readonly_contract['contract_template_lang'] === 2)
    || ($template && isset($template['template_type']) && $template['template_type'] === 'chinese_rent');
$language = $chinese ? 'zh-Hans' : 'en';
$title = $chinese ? ($is_sale ? '销售合同' : '租赁合同') : ($is_sale ? 'Sales Contract' : 'Leasing Contract');
$reference = preg_replace('/^CON\//i', $is_sale ? 'SCON/' : 'RCON/', $readonly_contract['contreact_ref_no']);
$details_url = 'view_contract.php?readonly=1&contractid='.$contract_id;
$document_html = '';
$notice = $template_id && !$result
    ? 'The contract template could not be loaded. Please try again.'
    : 'No contract template is selected for this contract, and there is no active '.($is_sale ? 'Sales' : 'Leasing')
      .' template. Choose a template on the Edit Contract page, or add one under Masters → Contract Template.';
if ($template) {
    $date_format = $chinese ? 'Y年n月j日' : 'd F Y';
    $parse_date = function ($value) {
        $value = gw_substr((string)$value, 0, 10);
        $parsed = DateTime::createFromFormat('!Y-m-d', $value);
        return $parsed && $parsed->format('Y-m-d') === $value ? $parsed : false;
    };
    $customer = gw_trim($readonly_contract['checklist_salutation'].' '.(
        !empty($readonly_contract['checklist_name']) ? $readonly_contract['checklist_name'] : $readonly_contract['lead_guest_name']
    ));
    $customer_address = gw_implode(', ', gw_array_filter(array($readonly_contract['lead_address'], $readonly_contract['lead_city'],
        $readonly_contract['lead_state'], $readonly_contract['lead_country'])));
    $amount = (float)$readonly_contract['contract_sale_amount_or_rent_per'];
    if (!$is_sale && (float)$readonly_contract['monthly_contract_rent'] > 0) {
        $amount = (float)$readonly_contract['monthly_contract_rent'];
    }
    // Letterhead logo: the contract biller's logo, else the template logo, else the contract image.
    $logo = '';
    foreach (array($biller_value('logo'), $template['template_logo'], $readonly_contract['contract_img']) as $logo_file) {
        $logo_file = basename(gw_trim((string)$logo_file));
        if ($logo_file !== '' && is_file(__DIR__.'/../img/upload/'.$logo_file)) { $logo = $logo_file; break; }
    }
    $logo_html = $logo !== '' ? '<img class="gw-contract-logo" alt="" src="../img/upload/'.rawurlencode(basename($logo)).'">' : '';
    $months = 0;
    $start_date = $parse_date($readonly_contract['contract_checkin']);
    $end_date = $parse_date($readonly_contract['contract_check_out']);
    $contract_date = $parse_date($readonly_contract['contract_date']);
    $start = $start_date ? $start_date->format($date_format) : '';
    $end = $end_date ? $end_date->format($date_format) : '';
    if ($start_date && $end_date) {
        $duration = $start_date->diff($end_date);
        $months = gw_max(1, gw_num($duration->y) * 12 + gw_num($duration->m));
    }

    $source = $template['template_header'].$template['template_body'].$template['template_footer'];
    $document_queries = gw_count($readonly_query_errors);
    $utilities = array();
    $deposits = array();
    if (gw_strpos($source, '{allutility}') !== false || gw_strpos($source, '{all_utilitys}') !== false) {
        $utilities = readonly_contract_rows(
            "SELECT um.utility_master_name AS Utility, uc.utility_contract_amount_per_unit AS Rate,
                    bc.tbl_billing_name AS Period
             FROM tbl_utility_contract uc
             LEFT JOIN tbl_utility_master um ON um.utility_master_id=uc.utility_contract_master_id
             LEFT JOIN tbl_billing_cycle bc ON bc.tbl_billing_id=uc.utility_contract_pay_period
             WHERE uc.utility_contract_ids=$contract_id AND uc.utility_contract_amount_per_unit<>0", 'lease utility terms'
        );
    }
    if (gw_strpos($source, '{deposit_history}') !== false) {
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
            $rows = gw_array_map(function ($row) use ($labels) { return array_combine($labels, gw_array_values($row)); }, $rows);
        }
        ob_start();
        readonly_contract_table($rows);
        return ob_get_clean();
    };
    $utility_html = $table_html($utilities, array('公用事业', '费率', '周期'));
    $deposit_html = $table_html($deposits, array('日期', '说明', '支付方式', '状态', '金额'));

    $amount_in_words = gw_number_format($amount, 2);
    if (class_exists('NumberFormatter')) {
        $formatter = new NumberFormatter($chinese ? 'zh_CN' : 'en', NumberFormatter::SPELLOUT);
        if ($chinese) {
            $words = $formatter->format(gw_round($amount, 2));
            if ($words !== false) $amount_in_words = $words;
        } else {
            list($dollars, $cents) = gw_explode('.', gw_number_format(gw_abs($amount), 2, '.', ''));
            $amount_in_words = (gw_num($amount) < 0 ? 'minus ' : '').$formatter->format((float)$dollars);
            if ((int)$cents) $amount_in_words .= ' and '.$formatter->format((int)$cents).' cents';
        }
    }

    $values = gw_array_map($escape, array(
        'contract_no' => $reference, 'contract_number' => $reference,
        'ownername' => $readonly_contract['owner_name'], 'lessor_name' => $readonly_contract['owner_name'],
        'owneraddress' => $readonly_contract['owner_address'], 'roomno' => $readonly_contract['unit_no'],
        'checkin' => $start, 'checkout' => $end, 'contract_checkin' => $start, 'contract_check_out' => $end,
        'monthlyrentinnumber' => gw_number_format($amount, 2), 'monthly_contract_rent' => gw_number_format($amount, 2),
        'monthlyrentinwords' => $amount_in_words, 'place' => $readonly_contract['contract_place'],
        'date' => $contract_date ? $contract_date->format($date_format) : '', 'now_date' => gw_date($date_format),
        'customer_name' => $customer, 'customer_company' => $readonly_contract['lead_company_name'],
        'id_pp_no' => $readonly_contract['document_customer_id'], 'period_month' => $months ?: '',
        'contract_deposit' => gw_number_format((float)$readonly_contract['contract_deposit'], 2),
    ));
    $biller_address = gw_implode(', ', gw_array_unique(gw_array_filter(array($biller_value('address'), $biller_value('street'), $biller_value('city')))));
    $biller_contact = gw_trim($biller_value('mob_code').' '.$biller_value('contact_no'));
    if ($biller_contact === '') $biller_contact = $biller_value('phone_no');
    $biller_reg_no = $biller_value('company_reg_no') !== '' ? $biller_value('company_reg_no') : $biller_value('reg_no');
    $owner_name = gw_trim((string)$readonly_contract['owner_name']) !== '' ? $readonly_contract['owner_name'] : $biller_name;
    $owner_address = gw_trim((string)$readonly_contract['owner_address']) !== '' ? $readonly_contract['owner_address'] : $biller_address;
    $values = gw_array_merge($values, gw_array_map($escape, array(
        'ownername' => $owner_name, 'lessor_name' => $owner_name, 'owneraddress' => $owner_address,
        'biller_name' => $biller_name, 'biller_company' => $biller_name, 'biller_representative' => $biller_value('full_name'),
        'biller_address' => $biller_address, 'biller_contact' => $biller_contact, 'biller_email' => $biller_value('email'),
        'biller_reg_no' => $biller_reg_no, 'biller_vat_no' => $biller_value('vat_tin_no'),
        'unit_type' => $unit_type, 'location_view' => $location_view, 'unit_no' => $readonly_contract['unit_no'],
        'complex' => $readonly_contract['complex_name'], 'subdivision' => $readonly_contract['subdivision_name'],
        'customer_address' => $customer_address, 'customer_contact' => $readonly_contract['checklist_contact_no'],
        'customer_email' => $readonly_contract['checklist__email'], 'contract_title' => $title,
    )));
    $values['logo'] = $values['biller_logo'] = $logo_html;
    $values['lessee'] = gw_implode('<br>', gw_array_map($escape, gw_array_filter(array($customer, $readonly_contract['lead_company_name'], $customer_address))));
    $values['allutility'] = $values['all_utilitys'] = $utility_html;
    $values['deposit_history'] = $deposit_html;
    $values['contract_clause'] = gateway_contract_document_html($readonly_contract['contract_clause']);
    if (gw_count($readonly_query_errors) > gw_num($document_queries)) {
        $notice = $chinese ? '无法加载合同中的公用事业或押金记录。请重试。'
            : 'The utility or deposit records required by this template could not be loaded. Please try again.';
        http_response_code(503);
    } else {
        /* A template body without merge fields (for example a placeholder) gets the standard
         * contract particulars, so the document always shows the contract itself. */
        $particulars = preg_match('/\{[a-z_]+\}/', (string)$template['template_body'])
            ? '' : gateway_contract_particulars_html($values, $is_sale, $chinese, $amount_in_words);
        $document_html = gateway_contract_document_html(gateway_contract_merge_template(
            $template['template_header'].$template['template_body'], $values))
            .$particulars
            .gateway_contract_document_html(gateway_contract_merge_template($template['template_footer'], $values));
        if ($logo_html !== '' && gw_strpos($source, '{logo}') === false) $document_html = $logo_html.$document_html;
    }
}
$file_base = gw_trim(preg_replace('/[^A-Za-z0-9_.-]+/', '-', (string)$reference), '-');
if ($file_base === '') $file_base = 'contract-'.$contract_id;
require_once __DIR__.'/generated_contract_helpers.php';
ob_start(); // the document's CSS is also kept with a generated copy
?>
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
    .gw-contract-meta { max-width: 794px; margin: 0 auto 12px; padding: 8px 12px; background: #eef3f9; border: 1px solid #d6e1ee; border-radius: 4px; color: #33475b; font-size: 12.5px; }
    .gw-contract-meta span { margin-right: 18px; display: inline-block; }
    .gw-contract-meta b { color: #1e3c63; }
    .gw-cd-particulars { margin: 14px 0; }
    .gw-cd-title { text-align: center; font-size: 20px; letter-spacing: .5px; text-transform: uppercase; margin: 6px 0 4px; color: #1e3c63; }
    .gw-cd-ref { text-align: center; margin: 0 0 14px; color: #555; }
    .gw-cd-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
    .gw-cd-table th, .gw-cd-table td { border: 1px solid #c9d1da; padding: 7px 10px; vertical-align: top; text-align: left; }
    .gw-cd-table th { width: 30%; background: #f3f6f9; font-weight: 600; color: #1e3c63; }
    .gw-cd-words { color: #555; font-size: 12.5px; }
    .gw-cd-clause { margin: 12px 0; }
    .gw-cd-sign { width: 100%; margin-top: 46px; border-collapse: collapse; }
    .gw-cd-sign td { width: 50%; padding: 0 20px 0 0; vertical-align: top; }
    .gw-cd-sign-line { border-bottom: 1px solid #333; height: 48px; margin-bottom: 6px; width: 85%; }
    @page { size: A4 portrait; margin: 10mm; }
    @media print {
        body { padding: 0; background: #fff; }
        .gw-contract-actions, .gw-contract-meta { display: none; }
        .gw-contract-document { width: 100%; padding: 0; }
        .gw-contract-document tr, .gw-contract-document img { break-inside: avoid; }
    }
<?php
$document_css = ob_get_clean();
if ($document_html !== '') gateway_generated_contract_handle_post($contract_id, 'standard', $title, $file_base.'.pdf', $document_css, $document_html, $link);
?>
<!DOCTYPE html>
<html lang="<?php echo $language; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $escape($title.' '.$reference); ?></title>
    <link rel="stylesheet" href="../dist/css/gateway-document-fonts.css?v=20261201" data-gateway-document-fonts>
    <style>
<?php echo $document_css; ?>
    </style>
</head>
<body>
    <nav class="gw-contract-actions">
        <a href="<?php echo $escape($details_url); ?>">Contract Details</a>
        <?php // The contract's chosen template (Edit Contract → Unit Details → Contract Template), when it has one.
        $gw_tpl_cid = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
        $gw_tpl_res = gw_num($gw_tpl_cid) > 0 ? @mysql_query('SELECT 1 FROM tbl_contract_template_choice WHERE contract_id=' . $gw_tpl_cid . ' LIMIT 1', $link) : false;
        if ($gw_tpl_res && mysql_num_rows($gw_tpl_res) > 0) { ?>
            <a href="<?php echo $escape(WEB_URL . 'contract/contract_template_view.php?contractid=' . $gw_tpl_cid); ?>">Contract Template</a>
        <?php } ?>
        <?php if ($document_html !== '') { ?>
            <button type="button" onclick="window.print()">Print</button>
            <button type="button" id="gateway-contract-pdf">Generate PDF</button>
            <button type="button" id="gateway-contract-doc">Download DOC</button>
            <span role="status" id="gateway-contract-pdf-status"></span>
            <a href="#" id="gateway-contract-generated" hidden>View Generated Contract</a>
        <?php } ?>
    </nav>
    <div class="gw-contract-meta">
        <span><b>Template:</b> <?php echo $template ? $escape($template['template_name']).' <small>('.$escape($template_source).')</small>' : 'None'; ?></span>
        <span><b>Biller:</b> <?php echo $biller_name !== '' ? $escape($biller_name) : 'No biller profile on this unit'; ?></span>
        <span><b>Unit Type:</b> <?php echo $unit_type !== '' ? $escape($unit_type) : '---'; ?></span>
        <span><b>Language:</b> <?php echo $chinese ? 'Chinese' : 'English'; ?></span>
    </div>
    <?php if ($document_html === '') { ?>
        <div class="gw-contract-notice" role="alert"><?php echo $escape($notice); ?></div>
    <?php } else { ?>
        <article class="gw-contract-document" id="gateway-contract-document">
            <?php echo $document_html; ?>
        </article>
        <script src="../dist/js/jspdf/jspdf.debug.js"></script>
        <script src="../dist/js/vendor/html-to-image-1.11.13.js"></script>
        <script src="../dist/js/gateway-document-pdf.js?v=20261228"></script>
        <?php echo gateway_generated_contract_script($contract_id, 'standard', $document_css, $document_html); ?>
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
                onGenerated: function () { // contract_list.php then shows View Generated Contract
                    window.gwContractGenerated().then(function (url) {
                        var view = document.getElementById('gateway-contract-generated');
                        view.href = url; view.hidden = false;
                    }).catch(function (error) { alert(error.message); });
                },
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

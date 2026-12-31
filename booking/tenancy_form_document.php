<?php require_once __DIR__ . '/../php_compat.php';
/* Tenancy Form (租赁意向书) document: the exact template text with the biller's values.
 * Every value is a <span class="tf-v" data-f="key" data-fmt="..."> so the fill-in page can
 * update the live preview in the browser (dist/js/gw-tenancy-form.js uses the same formats).
 * Empty values show the template placeholder (XXXX) highlighted. */

function tf_e($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// PDF file name: <FormName>_<Tenant Name>, e.g. TenancyForm_testing-2 Sreynit (only characters Windows forbids are removed)
function tf_pdf_name($prefix, $tenant, $fallback) {
    $tenant = gw_trim(preg_replace('/\s+/u', ' ', str_replace(array('\\', '/', ':', '*', '?', '"', '<', '>', '|'), '', (string)$tenant)));
    $tenant = rtrim($tenant, '. ');
    return $prefix . '_' . ($tenant !== '' ? $tenant : $fallback);
}

function tf_date_parts($iso) {
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string)$iso, $m)) return false;
    return array((int)$m[1], (int)$m[2], (int)$m[3]);
}

/* Khmer template line -> HTML. {field} / {field|format} / {field|format|placeholder} become live value spans. */
function tf_km_html($text, $data) {
    return preg_replace_callback('/\{([a-z0-9_]+)(?:\|([a-z]+))?(?:\|([^}]*))?\}/u', function ($m) use ($data) {
        return tf_v($data, $m[1], isset($m[2]) && $m[2] !== '' ? $m[2] : 'text',
            isset($m[3]) && $m[3] !== '' ? gw_html_entity_decode($m[3], ENT_QUOTES, 'UTF-8') : 'XXXX');
    }, tf_e($text));
}

function tf_km_digits($s) {
    return strtr((string)$s, array('0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤', '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩'));
}

function tf_format($value, $fmt) {
    $value = gw_trim((string)$value);
    if ($value === '') return '';
    switch ($fmt) {
        case 'cn':   // 2026年7月1日
            $p = tf_date_parts($value);
            return $p ? $p[0] . '年' . $p[1] . '月' . $p[2] . '日' : tf_e($value);
        case 'en':   // 1.7.2026
            $p = tf_date_parts($value);
            return $p ? $p[2] . '.' . $p[1] . '.' . $p[0] : tf_e($value);
        case 'endl':  // 15 / July / 2026
            $p = tf_date_parts($value);
            $mn = array(1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
            return $p ? $p[2] . ' / ' . $mn[$p[1]] . ' / ' . $p[0] : tf_e($value);
        case 'ord':    // 1st July 2026
        case 'agree':  // 1st day of July 2026 (day underlined)
            $p = tf_date_parts($value);
            if (!$p) return tf_e($value);
            $mn = array(1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
            $d = $p[2]; $v = gw_num($d) % 100;
            $suf = (gw_num($v) >= 11 && gw_num($v) <= 13) ? 'th' : ((gw_num($d) % 10 == 1) ? 'st' : ((gw_num($d) % 10 == 2) ? 'nd' : ((gw_num($d) % 10 == 3) ? 'rd' : 'th')));
            return $fmt === 'ord' ? $d . $suf . ' ' . $mn[$p[1]] . ' ' . $p[0] : '<u>' . $d . $suf . '</u> day of ' . $mn[$p[1]] . ' ' . $p[0];
        case 'cnsp':  // 2026 年 7 月 15 日
            $p = tf_date_parts($value);
            return $p ? $p[0] . ' 年 ' . $p[1] . ' 月 ' . $p[2] . ' 日' : tf_e($value);
        case 'km':    // ថ្ងៃទី១៥ ខែកក្កដា ឆ្នាំ២០២៦
            $p = tf_date_parts($value);
            if (!$p) return tf_e($value);
            $kmn = array(1 => 'មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ');
            return 'ថ្ងៃទី' . tf_km_digits($p[2]) . ' ខែ' . $kmn[$p[1]] . ' ឆ្នាំ' . tf_km_digits($p[0]);
        case 'kmnum': // 12 -> ១២
            return tf_km_digits(tf_e($value));
        case 'kmsex': // Male -> ប្រុស
            $s = strtolower($value);
            return $s === 'male' ? 'ប្រុស' : ($s === 'female' ? 'ស្រី' : tf_e($value));
        case 'money':
            if (!gw_is_numeric($value)) return tf_e($value);
            $n = (float)$value;
            return gw_number_format($n, (gw_floor($n) == gw_num($n)) ? 0 : 2);
        case 'multiline':
            return nl2br(tf_e($value));
        default:
            return tf_e($value);
    }
}

// One dynamic value.
function tf_v($data, $key, $fmt = 'text', $placeholder = 'XXXX') {
    $raw = isset($data[$key]) ? $data[$key] : '';
    $out = tf_format($raw, $fmt);
    $empty = $out === '';
    return '<span class="tf-v' . ($empty ? ' tf-empty' : '') . '" data-f="' . $key . '" data-fmt="' . $fmt
        . '" data-ph="' . tf_e($placeholder) . '">' . ($empty ? tf_e($placeholder) : $out) . '</span>';
}

function tf_label($cn, $en, $en_bold = false, $en_class = '') {
    return '<td class="tf-item"><div class="tf-cn">' . $cn . '</div><div class="tf-en' . ($en_bold ? ' tf-b' : '') . ($en_class ? ' ' . $en_class : '') . '">' . $en . '</div></td>';
}

function tf_upload_url($file) {
    return $file !== '' ? WEB_URL . TF_UPLOAD_DIR . '/' . rawurlencode($file) : '';
}

// An attachment block on the last page: image, PDF link or the template placeholder.
function tf_attachment($data, $key, $placeholder, $yellow = false) {
    $file = isset($data[$key]) ? (string)$data[$key] : '';
    $url = tf_upload_url($file);
    $is_img = $url && preg_match('/\.(jpe?g|png|gif)$/i', $file);
    $html = '<div class="tf-attach" data-img="' . $key . '">';
    $html .= '<img class="tf-attach-img" alt="" src="' . ($is_img ? tf_e($url) : '') . '"' . ($is_img ? '' : ' style="display:none"') . '>';
    $html .= '<span class="tf-attach-file"' . ($url && !$is_img ? '' : ' style="display:none"') . '>Attached file: ' . tf_e($file) . '</span>';
    $html .= '<span class="tf-attach-ph' . ($yellow ? ' tf-yellow' : ' tf-ph') . '"' . ($url ? ' style="display:none"' : '') . '>' . tf_e($placeholder) . '</span>';
    return $html . '</div>';
}

function tf_document_css() {
    // Spacing is in em so a crowded page can shrink evenly (gwFitPages in dist/js/gw-contract-pdf.js).
    return <<<CSS
.tfdoc{--tf-blue:#3d7cc9;color:#111;font-family:"Microsoft YaHei","PingFang SC","Noto Sans SC","Segoe UI",Arial,sans-serif;line-height:1.55}
.tfdoc,.tfdoc *{box-sizing:border-box;transition:none!important;animation:none!important}
.tfdoc .tf-page{position:relative;width:794px;height:1123px;overflow:hidden;margin:0 auto 24px;padding:44px 72px 56px;background:#fff;box-shadow:0 6px 24px rgba(15,23,42,.12);font-size:12.5px}
.tfdoc .tf-title{font-weight:700;text-decoration:underline;font-size:1.08em}
.tfdoc .tf-sn{text-align:right;font-weight:700;margin-top:1.1em}
.tfdoc .tf-date{font-weight:700;margin:.65em 0 1em}
.tfdoc .tf-sec{font-weight:700;margin:1.7em 0 .8em}
.tfdoc .tf-sec:first-child{margin-top:0}
.tfdoc table.tf-t{width:100%;border-collapse:collapse;table-layout:fixed;font-size:inherit!important;margin:0}
.tfdoc table.tf-t th,.tfdoc table.tf-t td{border:1px solid #111!important;padding:.48em .64em!important;vertical-align:top;word-wrap:break-word;font-size:1em!important;line-height:1.55!important;color:#111!important;font-family:inherit!important;background:#fff!important}
.tfdoc p,.tfdoc li,.tfdoc div,.tfdoc ol,.tfdoc thead,.tfdoc tbody,.tfdoc tr,.tfdoc span,.tfdoc b{font-size:inherit!important}
.tfdoc table.tf-t th{font-weight:700;text-align:center;padding-bottom:.95em!important}
.tfdoc table.tf-t td.tf-item{width:26%}
.tfdoc table.tf-parties td.tf-c{text-align:center;vertical-align:top;padding-top:.95em!important}
.tfdoc .tf-cn{font-weight:700;margin-bottom:.3em}
.tfdoc .tf-en{margin-bottom:.45em}
.tfdoc .tf-b{font-weight:700}
.tfdoc .tf-blue{color:var(--tf-blue);font-weight:700}
.tfdoc .tf-line{margin-bottom:.95em}
.tfdoc .tf-line:last-child{margin-bottom:0}
.tfdoc td p{margin:0 0 .55em}
.tfdoc td p:last-child{margin:0}
.tfdoc table.tf-t td.tf-mid{vertical-align:middle}
.tfdoc .tf-v{white-space:normal}
.tfdoc .tf-empty{background:#e9dcff;border-bottom:2px solid #8b5cf6;padding:0 2px}
.tfdoc .tf-ol{margin:0;padding-left:2.7em}
.tfdoc .tf-ol li{margin-bottom:.3em;padding-left:.5em}
.tfdoc .tf-ol li b{font-weight:700}
.tfdoc table.tf-sign td{height:8.4em;vertical-align:bottom;width:50%}
.tfdoc table.tf-sign th{width:50%}
.tfdoc .tf-remarks{margin-top:4.5em}
.tfdoc .tf-u{font-weight:700;text-decoration:underline;font-size:1.08em}
.tfdoc .tf-attach{text-align:center;margin:2.4em 0 3.2em}
.tfdoc .tf-attach-img{max-width:100%;max-height:300px;border:1px solid #e2e8f0}
.tfdoc .tf-ph{background:#e9dcff;border-bottom:2px solid #8b5cf6;padding:0 3px}
.tfdoc .tf-yellow{background:#ff0;padding:0 2px;font-family:"Times New Roman",serif}
.tfdoc .tf-foot{position:absolute;left:72px;bottom:24px;font-size:11px;color:#475569}
.tfdoc.tf-final .tf-empty,.tfdoc.tf-final .tf-ph{background:none;border:0}
@media print{
  .tfdoc .tf-page{box-shadow:none;margin:0;page-break-after:always}
  .tfdoc .tf-page:last-child{page-break-after:auto}
  .tfdoc .tf-empty,.tfdoc .tf-ph{background:none;border:0}
  @page{size:A4;margin:0}
}
CSS;
}
function tf_render_document($data, $final = false) {
    $v = function ($k, $fmt = 'text', $ph = 'XXXX') use ($data) { return tf_v($data, $k, $fmt, $ph); };
    $other = isset($data['intended_use']) && $data['intended_use'] === 'Other';
    $months = isset($data['fitting_out_months']) ? (float)$data['fitting_out_months'] : 0;
    $total_pages = 4;
    ob_start();
?>
<div class="tfdoc<?php echo $final ? ' tf-final' : ''; ?>">
  <!-- Page 1 -->
  <section class="tf-page">
    <div class="tf-title">租赁意向书 TENANCY FORM</div>
    <div class="tf-sn">S/N: <?php echo $v('form_number', 'text', 'xxxx'); ?></div>
    <div class="tf-date">日期（Date）：<?php echo $v('form_date', 'cn', '2026年6月17日'); ?></div>

    <div class="tf-sec">一、意向方信息（Parties' Information）</div>
    <table class="tf-t tf-parties">
      <thead><tr><th style="width:26%">项目（Item）</th><th>业主（Landlord）</th><th style="width:37%">租户（Tenant）</th></tr></thead>
      <tbody>
        <tr><?php echo tf_label('姓名 / 名称', '（Name）', true); ?><td class="tf-c">PREMIER FACILITY MANAGEMENT CO., LTD</td>
            <td class="tf-c"><div class="tf-line"><?php echo $v('tenant_name'); ?></div><div><b>Rep</b>: <?php echo $v('tenant_representative'); ?></div></td></tr>
        <tr><?php echo tf_label('国籍', '（Nationality）', true); ?><td class="tf-c">CAMBODIA</td><td class="tf-c"><?php echo $v('tenant_nationality'); ?></td></tr>
        <tr><?php echo tf_label('公司注册编号', '（Company Reg. No.）', true); ?><td class="tf-c">00049157</td><td class="tf-c"><?php echo $v('tenant_company_no'); ?></td></tr>
        <tr><?php echo tf_label('税务注册编号', '（VAT TIN No.）', true); ?><td class="tf-c">K005-902100405</td><td class="tf-c"><?php echo $v('tenant_vat_no'); ?></td></tr>
        <tr><?php echo tf_label('联系地址', '（Contact Address）', true); ?><td class="tf-c">No. 743, Street No. 128, Phum 9, Tuek L'ak Muoy, Tuol Kouk, Phnom Penh, 12156, Cambodia</td>
            <td class="tf-c"><?php echo $v('tenant_address', 'multiline'); ?></td></tr>
        <tr><?php echo tf_label('联系电话', '（Contact Phone）', true); ?><td class="tf-c">(+855) 96-4383838</td><td class="tf-c"><?php echo $v('tenant_phone'); ?></td></tr>
        <tr><?php echo tf_label('电子邮箱', '（Email Address）', true); ?><td class="tf-c">josephchoo@thegateway-cambodia.com</td><td class="tf-c"><?php echo $v('tenant_email'); ?></td></tr>
      </tbody>
    </table>

    <div class="tf-sec">二、意向租赁物业信息（Intended Leased Premises Information）</div>
    <table class="tf-t">
      <thead><tr><th style="width:26%">项目（Item）</th><th>详情（Details）</th></tr></thead>
      <tbody>
        <tr><?php echo tf_label('物业名称', 'Property Name'); ?><td class="tf-mid">The Gateway Office Tower</td></tr>
        <tr><?php echo tf_label('具体楼层及单元', 'Floor &amp; Unit No.', false, 'tf-blue'); ?><td class="tf-mid"><?php echo $v('floor_no', 'text', 'XX'); ?>F #<?php echo $v('unit_no'); ?></td></tr>
        <tr><?php echo tf_label('地址', 'Address'); ?><td><p>The Gateway Office Tower, Russian Federation Boulevard (St.110), Phum 10,</p><p>Sangkat Phsar Depo 3, Khan Toul Kork, Phnom Penh, Cambodia.</p></td></tr>
        <tr><?php echo tf_label('建筑面积', 'Gross Floor Area', true); ?><td><p>约<?php echo $v('gross_floor_area'); ?>平方米</p><p>Approx. <?php echo $v('gross_floor_area'); ?> sqm</p></td></tr>
        <tr><?php echo tf_label('用途', 'Intended Use'); ?><td>
            <p><span class="tf-chk" data-use="Office"><?php echo $other ? '☐' : '☑'; ?></span> <b>办公（Office）</b></p>
            <p><span class="tf-chk" data-use="Other"><?php echo $other ? '☑' : '☐'; ?></span> <b>其他（Other：<span class="tf-other"><?php
                echo $other && gw_trim($data['other_use']) !== '' ? tf_e($data['other_use']) : '______________________________'; ?></span>）（需符合建筑监管要求）</b></p></td></tr>
      </tbody>
    </table>
    <div class="tf-foot">Page 1 of <?php echo $total_pages; ?></div>
  </section>

  <!-- Page 2 -->
  <section class="tf-page">
    <div class="tf-sec">三、租赁核心条款意向（Intended Core Lease Terms）</div>
    <table class="tf-t">
      <thead><tr><th style="width:26%">项目（Item）</th><th>详情（Details）</th></tr></thead>
      <tbody>
        <tr><?php echo tf_label('租赁期限', 'Lease Term'); ?><td>
            <p><b><?php echo $v('lease_term_months', 'text', '36'); ?>个月，自<?php echo $v('lease_start_date', 'cn'); ?>起 至 <?php echo $v('lease_end_date', 'cn'); ?>止</b></p>
            <p><?php echo $v('lease_term_months', 'text', '36'); ?> months, From <?php echo $v('lease_start_date', 'en'); ?> to <?php echo $v('lease_end_date', 'en'); ?></p></td></tr>
        <tr><?php echo tf_label('免租装修期', 'Free Fitting-out Period'); ?><td>
            <p><b><?php echo $v('fitting_out_months', 'text', '1'); ?>个月，自<?php echo $v('fitting_out_start_date', 'cn'); ?> 起 至<?php echo $v('fitting_out_end_date', 'cn'); ?>止</b></p>
            <p><?php echo $v('fitting_out_months', 'text', '1'); ?> <span class="tf-month-word"><?php echo gw_num($months) > 1 ? 'months' : 'month'; ?></span>, From <?php echo $v('fitting_out_start_date', 'en'); ?> to <?php echo $v('fitting_out_end_date', 'en'); ?></p></td></tr>
        <tr><?php echo tf_label('租金标准', 'Rental Standard'); ?><td>
            <p><b>每月<?php echo $v('rent_amount', 'money'); ?>美元</b>（USD<?php echo $v('rent_amount', 'money'); ?>/month）<span class="tf-blue">（$<?php echo $v('rent_per_sqm', 'money', 'XX'); ?>/sqm）</span></p></td></tr>
        <tr><td class="tf-item"><div class="tf-cn">租金支付方式<span style="font-weight:400">Rental Payment Method</span></div></td><td>
            <p><b>每月10日前预付</b>（Paid in advance on the 10th of each month），<b>支付至业主指定银行账户</b>（Payable to the Landlord's designated bank account）</p></td></tr>
        <tr><?php echo tf_label('保证金', 'Security Deposit'); ?><td>
            <p><b>相当于<?php echo $v('deposit_months', 'text', '3'); ?>个月租金，即<?php echo $v('deposit_amount', 'money'); ?>美元</b></p>
            <p>Equivalent to <?php echo $v('deposit_months', 'text', '3'); ?> months' rent, USD <?php echo $v('deposit_amount', 'money'); ?></p></td></tr>
        <tr><td class="tf-item"><div class="tf-cn">银行账户信息<span style="font-weight:400">Bank Account Details</span></div></td><td>
            <p>账户名称（Account Name）：<?php echo $v('bank_account_name'); ?></p>
            <p>账号（Account No.）：<?php echo $v('bank_account_no'); ?></p>
            <p>银行名称（Bank Name）：<?php echo $v('bank_name'); ?></p>
            <p>银行地址（Bank Address）：<?php echo $v('bank_address'); ?></p>
            <p>Swift 代码（Swift Code）：<?php echo $v('swift_code'); ?></p></td></tr>
      </tbody>
    </table>

    <div class="tf-sec">四、物业其他信息（Other Information）</div>
    <table class="tf-t">
      <thead><tr><th style="width:26%">项目（Item）</th><th>详情（Details）</th></tr></thead>
      <tbody>
        <tr><?php echo tf_label('物业费', 'Management Fee', true); ?><td><p>(<?php echo $v('management_fee_basis', 'text', 'Inclusive / Exclusive'); ?>)物业费 3美元/平米 Management Fee $3/sqm</p></td></tr>
        <tr><?php echo tf_label('电费', 'Electricity Fee'); ?><td class="tf-mid">0.24 USD/kwh</td></tr>
        <tr><?php echo tf_label('水费', 'Water Fee'); ?><td class="tf-mid"><b>免费</b>Free of Charge</td></tr>
        <tr><?php echo tf_label('汽车停车位收费标准', 'Car Parking Fee'); ?><td>
            <p><b>来访者 每小时收费：1000 瑞尔</b></p><p>Visitor：1000 Riel/hour</p>
            <p><b>月租（12小时制）：40 美元/月</b></p><p>Pay Monthly (12hrs/day): 40 USD/month</p>
            <p><b>月租（24小时制）：70 美元/月</b></p><p>Pay Monthly (24hrs/day): 70 USD/month</p></td></tr>
        <tr><?php echo tf_label('摩托车停车位收费标准', 'Moto Parking Fee'); ?><td>
            <p><b>来访者 每次收费：1000 瑞尔</b></p><p>Visitor：1000 Riel/entry</p>
            <p><b>月租（24小时制）：8 美元/月</b></p><p>Pay Monthly (24hrs/day): 8 USD/month</p></td></tr>
        <tr><?php echo tf_label('办公室营业时间', 'Business Hours'); ?><td><p><b>无限制</b> No restriction</p></td></tr>
        <tr><?php echo tf_label('办公室空调', 'A/C System'); ?><td><p><b>大金多联机系统，室内风机已备齐</b></p><p>Daikin Multi-split System, Fan coil unit provided in the office unit</p></td></tr>
        <tr><?php echo tf_label('办公室空调使用时间', 'A/C Operating Hours'); ?><td><p><b>无限制，承租方自行控制</b></p><p>No restriction, controlled by tenant</p></td></tr>
        <tr><?php echo tf_label('网络供应', 'Internet Service'); ?><td><p><b>由网络供应商提供</b></p><p>By Internet Service Provider</p></td></tr>
      </tbody>
    </table>
    <div class="tf-foot">Page 2 of <?php echo $total_pages; ?></div>
  </section>

  <!-- Page 3 -->
  <section class="tf-page">
    <div class="tf-sec">五、其他约定意向（Other Intended Agreements）</div>
    <ol class="tf-ol">
      <li><b>租户承诺按约定用途使用物业，遵守相关法律法规及物业管理规定</b>（The Tenant undertakes to use the premises for the intended purpose and comply with relevant laws, regulations and property management rules）。</li>
      <li><b>业主承诺租赁期内保障租户对物业的平静享用权</b>（The Landlord undertakes to ensure the Tenant's quiet enjoyment of the premises during the lease term）。</li>
      <li><b>租户如违约将导致押金被没收，业主如违约将必须将押金退还</b>（If the tenant defaults, the security deposit will be forfeited; if the landlord defaults, the security deposit must be returned）。</li>
      <li><b>双方同意后续正式租赁协议将基于本意向书核心条款及相关法律规定制定</b>（Both parties agree that the subsequent formal tenancy agreement shall be formulated based on the core terms of this intent letter and relevant legal provisions）。</li>
      <li><b>本意向书自双方签字盖章之日起生效，有效期为14天，逾期未支付押金则本意向书自动失效</b>（This intent letter shall take effect upon signature and seal by both parties, with a validity period of 14 days. If no security deposit being placed within the period, this intent letter shall automatically become invalid）。</li>
      <li><b>本意向书为双方初步合意，具体权利义务以正式租赁协议为准</b>（This intent letter is a preliminary agreement between both parties, and the specific rights and obligations shall be subject to the formal tenancy agreement）。</li>
    </ol>

    <div class="tf-sec" style="margin-top:4.5em">六、签署确认（Signature Confirmation）</div>
    <table class="tf-t tf-sign">
      <thead><tr><th>业主（Landlord）</th><th>租户（Tenant）</th></tr></thead>
      <tbody>
        <tr><td>签字（Signature）：__________________</td><td>签字（Signature）：__________________</td></tr>
        <tr><td>日期（Date）：<b>年____月____日（//）</b></td><td>日期（Date）：<b>年____月____日（//）</b></td></tr>
        <tr><td>见证人（Witness）：__________________</td><td>见证人（Witness）：__________________</td></tr>
      </tbody>
    </table>

    <div class="tf-remarks">
      <div class="tf-b" style="margin-bottom:12px">备注（Remarks）</div>
      <ol class="tf-ol">
        <li><b>本意向书一式两份，甲乙双方各执一份，具有同等法律效力</b>（This intent letter is made in duplicate, with each party holding one copy, having the same legal effect）。</li>
        <li><b>未尽事宜，双方可另行协商并签署补充条款</b>（Matters not covered herein may be negotiated separately by both parties and supplemented by signed addendums）。</li>
      </ol>
    </div>
    <div class="tf-foot">Page 3 of <?php echo $total_pages; ?></div>
  </section>

  <!-- Page 4 -->
  <section class="tf-page">
    <div class="tf-u">租赁单位 Leased Units</div>
    <?php echo tf_attachment($data, 'leased_units_layout', 'Insert layout plan'); ?>
    <div class="tf-u" style="font-size:12.5px">Tenant Document</div>
    <?php echo tf_attachment($data, 'tenant_document', 'Insert tenant registration details'); ?>
    <?php echo tf_attachment($data, 'photo_1', 'Pic 1', true); ?>
    <?php echo tf_attachment($data, 'photo_2', 'Pic 2', true); ?>
    <div class="tf-foot">Page 4 of <?php echo $total_pages; ?></div>
  </section>
</div>
<?php
    return ob_get_clean();
}

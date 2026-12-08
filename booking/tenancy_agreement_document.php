<?php
/* Tenancy Agreement (កិច្ចព្រមព្រៀងជួល) – template text with the biller's values. Fixed at 3 A4 pages.
 * Shares styles, value spans and the PDF/fit tools with the Tenancy Form and House Rental Agreement.
 * Khmer lines come from ta_khmer(): a line is printed only when its text is filled in. */
require_once __DIR__ . '/tenancy_form_document.php';
require_once __DIR__ . '/contract_doc_lib.php';

function ta_text_fields() {
    return array('agreement_date', 'tenant_company', 'tenant_reg_no', 'tenant_address', 'unit_no', 'area_sqm',
        'start_date', 'end_date', 'term_months', 'term_words', 'free_months',
        'rent_amount', 'rent_words', 'vat_basis', 'deposit_amount', 'deposit_words');
}
function ta_upload_fields() { return array(); }
function ta_required_fields() {
    return array('agreement_date', 'tenant_company', 'tenant_reg_no', 'tenant_address', 'unit_no', 'area_sqm',
        'start_date', 'end_date', 'term_months', 'term_words', 'free_months', 'rent_amount', 'rent_words', 'deposit_amount', 'deposit_words');
}

function ta_defaults($ctx) {
    $lead = $ctx['lead']; $unit = $ctx['unit'];
    $g = function ($a, $k) { return isset($a[$k]) ? trim($a[$k]) : ''; };
    return array(
        'agreement_date' => date('Y-m-d'),
        'tenant_company' => $g($lead, 'checklist_name'), 'tenant_reg_no' => '', 'tenant_address' => $g($lead, 'lead_address'),
        'unit_no' => $g($unit, 'unit_no'), 'area_sqm' => $g($unit, 'ssq'),
        'start_date' => '', 'end_date' => '', 'term_months' => '', 'term_words' => '', 'free_months' => '1',
        'rent_amount' => '', 'rent_words' => '', 'vat_basis' => 'Exclusive', 'deposit_amount' => '', 'deposit_words' => '',
    );
}

/* Khmer text of the template, by line. Lines left empty are not printed. */
function ta_khmer() {
    return array(
        'kingdom' => 'ព្រះរាជាណាចក្រកម្ពុជា',
        'nation'  => 'ជាតិ សាសនា ព្រះមហាក្សត្រ',
        'title'   => 'កិច្ចព្រមព្រៀងជួល',
        'made_on' => '', 'between' => 'រវាង', 'landlord_1' => '', 'landlord_2' => '', 'landlord_3' => '',
        'and' => 'និង', 'agreed' => '',
        'a1' => '', 'a1_premises' => '', 'a2' => '', 'a3' => '', 'a4' => '', 'a5' => '', 'a6' => '',
        'a7' => '', 'a8' => '', 'a9' => '', 'a10' => '', 'a11' => '',
        'signed_by' => '', 'on_behalf' => '', 'presence' => '',
    );
}

function ta_document_css() {
    return <<<CSS
.tfdoc.tadoc{font-family:"Times New Roman",Times,"Khmer OS Battambang","Khmer UI",serif;line-height:1.5}
.tadoc .hr-km{font-family:"Khmer OS Battambang","Khmer OS","Khmer UI","Leelawadee UI",sans-serif;line-height:1.7}
.tadoc .ta-c{text-align:center}
.tadoc .ta-b{font-weight:700}
.tadoc .ta-head{margin:0 0 .45em}
.tadoc .ta-title-km{font-size:1.9em;margin:.8em 0 .2em}
.tadoc .ta-title-en{font-family:Arial,sans-serif;font-size:1.12em;margin-bottom:2em}
.tadoc .ta-gap{height:1.8em}
.tadoc .ta-blue{color:#7c5cd6;font-weight:700}
.tadoc table.ta-t{width:100%;border-collapse:collapse;table-layout:fixed;font-size:inherit!important;margin-top:1.4em}
.tadoc table.ta-t td{border:1px solid #111!important;padding:.45em .6em!important;vertical-align:top;font-size:1em!important;line-height:1.5!important;background:#fff!important;color:#111!important}
.tadoc table.ta-t td.ta-no{width:15%}
.tadoc table.ta-t td p{margin:0 0 .55em}
.tadoc table.ta-t td p:last-child{margin:0}
.tadoc table.ta-t tr.ta-blank td{height:3.2em}
.tadoc .ta-sign{display:flex;justify-content:space-between;margin-top:1em}
.tadoc .ta-sign>div{width:46%}
.tadoc .ta-sign p{margin:0 0 .9em}
.tadoc table.ta-initial{position:absolute;left:72px;bottom:58px;width:calc(100% - 144px);table-layout:fixed;border-collapse:collapse;font-family:Arial,sans-serif;font-size:.8em!important}
.tadoc table.ta-initial th,.tadoc table.ta-initial td{border:1px solid #111!important;text-align:center;font-weight:700;padding:.35em!important;height:2.6em;width:50%;background:#fff!important;color:#111!important;font-size:1em!important}
.tadoc .tf-foot{left:0;right:0;text-align:center;bottom:30px;font-family:Arial,sans-serif;color:#111}
.tadoc .tf-page{padding-bottom:190px}
CSS;
}

function ta_render_document($data, $final = false) {
    $v = function ($k, $fmt = 'text', $ph = 'XXXX') use ($data) { return tf_v($data, $k, $fmt, $ph); };
    $km = ta_khmer();
    $k = function ($key, $tag = 'p', $cls = '') use ($km) {
        return $km[$key] !== '' ? '<' . $tag . ' class="hr-km' . ($cls ? ' ' . $cls : '') . '">' . tf_e($km[$key]) . '</' . $tag . '>' : '';
    };
    $no = function ($n) { // ប្រការ ១, ...
        $kn = strtr((string)$n, array('0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤', '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩'));
        return '<td class="ta-no"><span class="hr-km">ប្រការ ' . $kn . ',</span></td>';
    };
    $total = 3;
    $initial = '<table class="ta-initial"><tr><th colspan="2">PLEASE INITIAL</th></tr><tr><td>Landlord</td><td>Tenant</td></tr><tr><td></td><td></td></tr></table>';
    $foot = function ($n) use ($total, $initial) { return $initial . '<div class="tf-foot">Page ' . $n . ' of ' . $total . '</div>'; };
    ob_start();
?>
<div class="tfdoc tadoc<?php echo $final ? ' tf-final' : ''; ?>">
  <!-- Page 1 -->
  <section class="tf-page">
    <div class="ta-c ta-head hr-km" style="font-size:1.1em"><?php echo tf_e($km['kingdom']); ?></div>
    <div class="ta-c ta-head">Kingdom of Cambodia</div>
    <div class="ta-c ta-head hr-km" style="font-size:1.1em"><?php echo tf_e($km['nation']); ?></div>
    <div class="ta-c ta-head">Nation Religion King</div>
    <div class="ta-c hr-km ta-title-km"><?php echo tf_e($km['title']); ?></div>
    <div class="ta-c ta-title-en">Tenancy Agreement</div>

    <?php echo $k('made_on', 'div', 'ta-c'); ?>
    <div class="ta-c">AN AGREEMENT is made on <?php echo $v('agreement_date', 'agree', '1st day of July 2026'); ?></div>
    <div class="ta-gap"></div>
    <?php echo $k('between', 'div', 'ta-c'); ?>
    <div class="ta-c ta-head">BETWEEN</div>
    <div class="ta-gap" style="height:1em"></div>
    <?php echo $k('landlord_1', 'div', 'ta-c'); ?><?php echo $k('landlord_2', 'div', 'ta-c'); ?><?php echo $k('landlord_3', 'div', 'ta-c'); ?>
    <div class="ta-c ta-b ta-head">PREMIER FACILITY MANAGEMENT CO., LTD.</div>
    <div class="ta-c ta-b ta-head">Co. Reg No. 00049157</div>
    <div class="ta-c ta-b ta-head">No.743, St 128, Sangkart Toeuk Laork I Khan Toul Kork, Phnom Penh, Cambodia.</div>
    <div class="ta-c">The owner of the property is called Party "A".</div>
    <div class="ta-gap"></div>
    <?php echo $k('and', 'div', 'ta-c'); ?>
    <div class="ta-c ta-head">AND</div>
    <div class="ta-gap" style="height:1em"></div>
    <div class="ta-c ta-b ta-head"><?php echo $v('tenant_company', 'text', 'ABCDE'); ?></div>
    <div class="ta-c ta-b ta-head">Co. Reg No. <?php echo $v('tenant_reg_no', 'text', '1000XXXXXX'); ?></div>
    <div class="ta-c ta-b ta-head"><?php echo $v('tenant_address', 'multiline', '#ADDRESS'); ?></div>
    <div class="ta-gap" style="height:1em"></div>
    <div class="ta-c">The tenant is called Party "B"</div>
    <div class="ta-gap" style="height:1.2em"></div>
    <?php echo $k('agreed', 'div', 'ta-c'); ?>
    <div class="ta-c ta-b">Both parties have agreed and agreed to the following terms and conditions:</div>

    <table class="ta-t">
      <tr><?php echo $no(1); ?><td><?php echo $k('a1'); ?>
        <p>Party "A" agrees to let and the Tenant agrees to take the premises known as</p>
        <?php echo $k('a1_premises'); ?>
        <p style="margin:0">The Gateway Office Tower, <span class="ta-blue">Unit</span> #<?php echo $v('unit_no'); ?></p>
        <p style="margin:0">Russian Federation Blvd, Phum (110) Phum 10, Sangkat Phsar Depo 3,</p>
        <p>Khan Toul Kork, Phnom Penh</p></td></tr>
      <tr><?php echo $no(2); ?><td><?php echo $k('a2'); ?>
        <p class="ta-b">The premises containing an area of approximately <?php echo $v('area_sqm', 'text', 'XXX'); ?> sqm.</p></td></tr>
      <tr class="ta-blank"><td></td><td></td></tr>
    </table>
    <?php echo $foot(1); ?>
  </section>

  <!-- Page 2 -->
  <section class="tf-page">
    <table class="ta-t" style="margin-top:0">
      <tr><?php echo $no(3); ?><td><?php echo $k('a3'); ?>
        <p class="ta-b">The tenancy shall commence from <?php echo $v('start_date', 'ord', '1st July 2026'); ?> to <?php echo $v('end_date', 'ord', '30th June 2029'); ?> for a term of <?php echo $v('term_words', 'text', 'Thirty-Six'); ?> (<?php echo $v('term_months', 'text', '36'); ?>) months, with first <?php echo $v('free_months', 'text', '1'); ?> month as free renovation period.</p></td></tr>
      <tr><?php echo $no(4); ?><td><?php echo $k('a4'); ?>
        <p class="ta-b" style="font-weight:400">The monthly gross rent shall be US <b>Dollar <?php echo $v('rent_words'); ?></b> (<b>$<?php echo $v('rent_amount', 'money'); ?>/-</b>), subject to VAT (<?php echo $v('vat_basis', 'text', 'Exclusive'); ?> of the Service Charge) for the premises payable in advance on the 1st day of each calendar month.</p></td></tr>
      <tr><?php echo $no(5); ?><td><?php echo $k('a5'); ?>
        <p>The Tenant shall pay to the Landlord a security deposit of <b>US Dollars <?php echo $v('deposit_words'); ?></b> (<b>$<?php echo $v('deposit_amount', 'money'); ?>/-</b>).&nbsp; The security deposit without interest shall be refunded to Tenant upon expiration of the lease term.</p></td></tr>
      <tr><?php echo $no(6); ?><td><?php echo $k('a6'); ?>
        <p>The Tenant is to pay all charges for the supply and other utilities, if any in respect of the said premises.</p></td></tr>
      <tr><?php echo $no(7); ?><td><?php echo $k('a7'); ?>
        <p>The Tenant is not allowed to sublet the premises without Landlord's consent.</p></td></tr>
      <tr><?php echo $no(8); ?><td><?php echo $k('a8'); ?>
        <p>The Tenant is to use and occupy the said premises for <b>Office</b> purpose only.</p></td></tr>
      <tr><?php echo $no(9); ?><td><?php echo $k('a9'); ?>
        <p>The Landlord has the right to charge interest at the rate of 12% per annum if rent remains unpaid for <b>seven (7)</b> days after due date.</p></td></tr>
      <tr><?php echo $no(10); ?><td><?php echo $k('a10'); ?>
        <p>The Landlord shall give priority for tenancy renewal of the said premises, which requires The Tenant to raise such request <b>three (3) months</b> before the expiration of the tenancy. The tenancy renewal terms and condition should be renegotiated and mutually agreed upon by both parties.</p></td></tr>
      <tr><?php echo $no(11); ?><td><?php echo $k('a11'); ?>
        <p>This Agreement is governed by and shall be construed in accordance with the laws of Kingdom of Cambodia</p></td></tr>
    </table>
    <?php echo $foot(2); ?>
  </section>

  <!-- Page 3 -->
  <section class="tf-page">
    <div class="ta-gap" style="height:3em"></div>
    <?php echo $k('signed_by'); ?>
    <div class="ta-sign"><div><p>Signed by</p></div><div><p>Signed by</p></div></div>
    <?php echo $k('on_behalf'); ?>
    <div class="ta-sign"><div><p>for and on behalf of the Landlord</p></div><div><p>for and on behalf of the Tenant</p></div></div>
    <div class="ta-gap" style="height:5em"></div>
    <div class="ta-sign">
      <div><p>PREMIER FACILITY MANAGEMENT CO., LTD</p><p style="margin-top:1.6em">Co. Reg No. 00049157</p></div>
      <div><p><?php echo $v('tenant_company'); ?></p><p style="margin-top:1.6em">Co. Reg No.<?php echo $v('tenant_reg_no', 'text', '1000XXXXXX'); ?></p></div>
    </div>
    <div class="ta-gap" style="height:7em"></div>
    <?php echo $k('presence'); ?>
    <div class="ta-sign"><div><p>in the presence of</p></div><div><p>in the presence of</p></div></div>
    <?php echo $foot(3); ?>
  </section>
</div>
<?php
    return ob_get_clean();
}

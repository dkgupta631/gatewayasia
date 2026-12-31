<?php require_once __DIR__ . '/../php_compat.php';
/* House Rental Agreement (កិច្ចសន្យាជួលផ្ទះ / 租赁合同) – template text with the biller's values.
 * Uses the shared document styles and value spans from booking/tenancy_form_document.php
 * (tf_v, tf_document_css) and the PDF/fit tools in dist/js/gw-contract-pdf.js.
 * Fixed at 6 A4 pages. Khmer lines come from hr_khmer(): a line is printed only when its text is
 * filled in, so the exact Khmer wording can be added from the Canva original without guessing. */
require_once __DIR__ . '/tenancy_form_document.php';
require_once __DIR__ . '/contract_doc_lib.php';

function hr_text_fields() {
    return array('lessor_unit', 'unit_no', 'tenant_title', 'tenant_name', 'tenant_name_cn', 'tenant_gender',
        'tenant_nationality', 'tenant_nationality_cn', 'passport_no', 'rent_amount',
        'term_months', 'start_date', 'end_date', 'deposit_amount', 'deposit_words_en', 'deposit_words_cn');
}
function hr_upload_fields() {
    return array('tenant_identity' => false, 'room_photo_1' => true, 'room_photo_2' => true);
}
function hr_required_fields() {
    return array('lessor_unit', 'unit_no', 'tenant_name', 'tenant_name_cn', 'tenant_nationality', 'tenant_nationality_cn',
        'passport_no', 'rent_amount', 'term_months', 'start_date', 'end_date', 'deposit_amount', 'deposit_words_en', 'deposit_words_cn');
}

function hr_defaults($ctx) {
    $lead = $ctx['lead']; $unit = $ctx['unit'];
    $g = function ($a, $k) { return isset($a[$k]) ? gw_trim($a[$k]) : ''; };
    $nat = $g($lead, 'lead_nationality');
    $nat_cn = array('chinese' => '中国', 'china' => '中国', 'cambodian' => '柬埔寨', 'cambodia' => '柬埔寨', 'korean' => '韩国',
        'japanese' => '日本', 'vietnamese' => '越南', 'thai' => '泰国', 'singaporean' => '新加坡', 'singapore' => '新加坡',
        'malaysian' => '马来西亚', 'american' => '美国', 'british' => '英国', 'french' => '法国', 'australian' => '澳大利亚');
    $unit_no = $g($unit, 'unit_no');
    $unit_short = preg_replace('/^[A-Za-z]+-/', '', $unit_no);   // RES-18-04 -> 18-04
    return array(
        'lessor_unit' => $unit_short, 'unit_no' => $unit_short,
        'tenant_title' => 'Mr.', 'tenant_name' => $g($lead, 'checklist_name'), 'tenant_name_cn' => '',
        'tenant_gender' => 'Male', 'tenant_nationality' => $nat,
        'tenant_nationality_cn' => isset($nat_cn[strtolower($nat)]) ? $nat_cn[strtolower($nat)] : '',
        'passport_no' => '', 'rent_amount' => '', 'term_months' => '', 'start_date' => '', 'end_date' => '',
        'deposit_amount' => '', 'deposit_words_en' => '', 'deposit_words_cn' => '',
        'tenant_identity' => '', 'room_photo_1' => '', 'room_photo_2' => '',
    );
}

/* Khmer text of the template, by line. Lines left empty are not printed.
 * {field} / {field|format} insert the biller's value (same live fields as the English text).
 * Headings follow the Canva original; clause wording is translated from the English clauses
 * (replace with the Canva text word for word when available). */
function hr_khmer() {
    return array(
        'kingdom' => 'ព្រះរាជាណាចក្រកម្ពុជា',
        'nation'  => 'ជាតិ សាសនា ព្រះមហាក្សត្រ',
        'title'   => 'កិច្ចសន្យាជួលផ្ទះ',
        'party_a' => 'ឈ្មោះ យីវ យីឆៃ ភេទ ប្រុស មានអាសយដ្ឋានបច្ចុប្បន្ននៅអគារ The Gateway Residential Tower បន្ទប់លេខ {lessor_unit|text|XX-XX} មហាវិថីសហព័ន្ធរុស្ស៊ី (១១០) ភូមិ ១០ សង្កាត់ផ្សារដេប៉ូទី ៣ ខណ្ឌទួលគោក រាជធានីភ្នំពេញ សញ្ជាតិខ្មែរ កាន់អត្តសញ្ញាណប័ណ្ណលេខ ០១០៤៨៩៦៤៧(០១) ហៅកាត់ថាភាគី "ក"។',
        'party_b' => 'ឈ្មោះ {tenant_name} ភេទ {tenant_gender|kmsex|ប្រុស} សញ្ជាតិ {tenant_nationality} កាន់លិខិតឆ្លងដែនលេខ {passport_no} ហៅកាត់ថាភាគី "ខ"។',
        'agreed'  => 'ភាគីទាំងពីរបានព្រមព្រៀងគ្នាដូចខាងក្រោម៖',
        's1'   => 'ប្រការ ១ ៖ លក្ខខណ្ឌ',
        's1_1' => 'ភាគី "ក" យល់ព្រមជួលខុនដូបន្ទប់លេខ {unit_no|text|XX-XX} ស្ថិតនៅអគារ The Gateway Residential Tower មហាវិថីសហព័ន្ធរុស្ស៊ី (១១០) ភូមិ ១០ សង្កាត់ផ្សារដេប៉ូទី ៣ ខណ្ឌទួលគោក រាជធានីភ្នំពេញ ឱ្យភាគី "ខ"។ ភាគី "ខ" គ្មានសិទ្ធិយកខុនដូនេះទៅជួលបន្តឱ្យភាគីទីបីណាមួយឡើយ។',
        's2'   => 'ប្រការ ២ ៖ អំពីថ្លៃឈ្នួលផ្ទះ',
        's2_1' => 'ភាគី "ក" យល់ព្រមជួលខុនដូនេះឱ្យភាគី "ខ" ក្នុងតម្លៃ ${rent_amount|money} ក្នុងមួយខែ (រួមបញ្ចូលទាំងថ្លៃសេវាគ្រប់គ្រង សេវាសម្អាតប្រចាំសប្តាហ៍ និងអ៊ីនធឺណិត)។',
        's2_2' => 'ភាគី "ខ" ត្រូវបង់ថ្លៃចំណតយានយន្ត ថ្លៃអគ្គិសនី និងថ្លៃទឹក ដោយខ្លួនឯង។',
        's2_3' => 'ភាគី "ខ" យល់ព្រមបង់ថ្លៃឈ្នួលខាងលើនៅថ្ងៃទី ១៥ នៃខែនីមួយៗ។ ប្រសិនបើភាគី "ខ" មិនគោរពតាមកាលកំណត់ដែលបានព្រមព្រៀង ហើយមិនបានបង់ថ្លៃឈ្នួលត្រឹមថ្ងៃទី ២២ នៃខែនោះទេ ភាគី "ក" មានសិទ្ធិបញ្ចប់កិច្ចសន្យាជួលនេះដោយឯកតោភាគី។',
        's3'   => 'ប្រការ ៣ ៖ អំពីរយៈពេលជួល',
        's3_1' => 'រយៈពេលនៃកិច្ចសន្យាជួលនេះគឺ {term_months|kmnum|៦} ខែ គិតចាប់ពី{start_date|km|ថ្ងៃទី១៥ ខែកក្កដា ឆ្នាំ២០២៦} ដល់{end_date|km|ថ្ងៃទី១៤ ខែមករា ឆ្នាំ២០២៧}។',
        's4'   => 'ប្រការ ៤ ៖ អំពីប្រាក់កក់',
        's4_1' => 'ភាគី "ខ" ត្រូវបង់ប្រាក់កក់ស្មើនឹងថ្លៃឈ្នួលមួយខែ ចំនួន {deposit_amount|money} ដុល្លារអាមេរិក ឱ្យភាគី "ក"។ ប្រាក់កក់នេះនឹងប្រគល់ជូនភាគី "ខ" វិញនៅពេលបញ្ចប់កិច្ចសន្យា បន្ទាប់ពីបានផ្ទៀងផ្ទាត់ថាភាគី "ខ" បានទូទាត់ថ្លៃទឹក ភ្លើង ថ្លៃសម្អាតម៉ាស៊ីនត្រជាក់ និងថ្លៃផ្សេងៗទៀតរួចរាល់គ្រប់ចំនួន។',
        's4_2' => 'ក្នុងករណីភាគី "ខ" ចង់បញ្ចប់កិច្ចសន្យាជួលមុនកាលកំណត់ ឬយឺតយ៉ាវក្នុងការបង់ថ្លៃឈ្នួលប្រចាំខែ ដូចមានចែងក្នុងប្រការ ២ ប្រាក់កក់នឹងមិនត្រូវប្រគល់ជូនវិញឡើយ។',
        's4_3' => 'ក្នុងករណីភាគី "ក" ចង់បញ្ចប់កិច្ចសន្យាជួលមុនកាលកំណត់ ភាគី "ក" ត្រូវសងសំណងឱ្យភាគី "ខ" ស្មើនឹងចំនួនប្រាក់កក់។',
        's5'   => 'ប្រការ ៥ ៖ ទឹក ភ្លើង និងសេវាកម្មផ្សេងៗ',
        's5_1' => 'ភាគី "ខ" ជាអ្នកទទួលខុសត្រូវបង់ថ្លៃទឹក ភ្លើង ថ្លៃប្រមូលសំរាម ថ្លៃទូរទស្សន៍ខ្សែកាប ថ្លៃសម្អាតម៉ាស៊ីនត្រជាក់ ថ្លៃចំណតយានយន្ត ជាដើម។',
        's6'   => 'ប្រការ ៦ ៖ ការបង់ពន្ធផ្សេងៗ',
        's6_1' => 'ភាគី "ខ" ជាអ្នកទទួលខុសត្រូវបង់ពន្ធ ដូចជាពន្ធកាត់ទុក និងអាករលើតម្លៃបន្ថែម (VAT) ប្រសិនបើមាន។',
        's6_2' => 'ភាគី "ក" ជាអ្នកទទួលខុសត្រូវបង់ពន្ធលើអចលនទ្រព្យប្រចាំឆ្នាំ។',
        's7'   => 'ប្រការ ៧ ៖ អំពីការទទួលខុសត្រូវផ្សេងៗ',
        's7_1' => 'ភាគី "ខ" និងសមាជិកទាំងអស់ដែលមកស្នាក់នៅក្នុងផ្ទះនេះ មិនត្រូវរក្សាទុក ឬជួញដូរអាវុធ គ្រឿងញៀន ឬសារធាតុខុសច្បាប់ណាមួយនៅក្នុងផ្ទះនេះឡើយ។',
        's7_2' => 'ក្នុងករណីភាគី "ខ" និង/ឬសមាជិកដែលមកស្នាក់នៅក្នុងផ្ទះនេះ ចូលរួម ឬពាក់ព័ន្ធនឹងសកម្មភាពខុសច្បាប់ណាមួយ ភាគី "ខ" ត្រូវទទួលខុសត្រូវតែម្នាក់ឯងចំពោះសកម្មភាពនោះ។',
        's7_3' => 'ភាគី "ខ" ត្រូវទទួលខុសត្រូវតែម្នាក់ឯងចំពោះសកម្មភាពរបស់ខ្លួន ក្នុងករណីមានពាក្យបណ្តឹង ឬបណ្តឹងពីភាគីទីបីណាមួយ ទាក់ទងនឹងមុខរបរ ឬឥរិយាបថប្រចាំថ្ងៃរបស់ខ្លួន ក្នុងអំឡុងពេលស្នាក់នៅក្នុងផ្ទះនេះ។',
        's7_4' => 'ក្នុងអំឡុងពេលជួល ភាគី "ក" មានសិទ្ធិចុះត្រួតពិនិត្យផ្ទះ ដោយជូនដំណឹងដល់ភាគី "ខ" ជាមុនមួយថ្ងៃ។',
        's7_5' => 'ភាគី "ខ" ត្រូវទទួលខុសត្រូវចំពោះសកម្មភាពរបស់ខ្លួន ដែលបង្កឱ្យខូចខាតដល់សម្ភារៈ និងគ្រឿងសង្ហារិម នៅខាងក្នុង ឬខាងក្រៅផ្ទះ។',
        's8'   => 'ប្រការ ៨ ៖ អំពីការកែលម្អ',
        's8_1' => 'ភាគី "ក" មិនអនុញ្ញាតឱ្យភាគី "ខ" ធ្វើការកែលម្អលើផ្ទះនេះឡើយ។',
        's9'   => 'ប្រការ ៩ ៖ អំពីវិវាទ',
        's9_1' => 'ភាគីទាំងពីរត្រូវខិតខំដោះស្រាយរាល់វិវាទដោយសន្តិវិធី។ ក្នុងករណីភាគីទាំងពីរមិនអាចឯកភាពគ្នាបាន ភាគីទាំងពីរត្រូវដាក់ពាក្យបណ្តឹងទៅតុលាការនៃព្រះរាជាណាចក្រកម្ពុជា។',
        'copies' => 'កិច្ចសន្យានេះត្រូវបានធ្វើឡើងជាពីរច្បាប់ ដែលមានតម្លៃស្មើគ្នា។',
        'date'   => 'ធ្វើនៅភ្នំពេញ ថ្ងៃទី.......... ខែ.......... ឆ្នាំ..........',
        'party_a_sign' => 'ភាគី "ក"', 'party_b_sign' => 'ភាគី "ខ"',
    );
}

function hr_document_css() {
    return <<<CSS
.tfdoc.hrdoc{font-family:Arial,"Helvetica Neue","Microsoft YaHei","Khmer OS Battambang","Khmer UI","Leelawadee UI",sans-serif;line-height:1.45}
.hrdoc .hr-km{font-family:"Khmer OS Battambang","Khmer OS","Khmer UI","Leelawadee UI",sans-serif;line-height:1.7}
.hrdoc .hr-cn{font-family:"Microsoft YaHei","PingFang SC","Noto Sans SC",sans-serif;font-weight:700}
.hrdoc .hr-c{text-align:center}
.hrdoc .hr-head{font-weight:700;margin-bottom:.35em}
.hrdoc .hr-gap{height:1.6em}
.hrdoc .hr-title{font-weight:700;text-align:center;margin:2.2em 0 1.2em}
.hrdoc p{margin:0 0 .75em}
.hrdoc .hr-sec{margin:2em 0 .4em}
.hrdoc .hr-sec:first-child{margin-top:0}
.hrdoc .hr-sec-en{margin:.2em 0 .5em}
.hrdoc .hr-sec-en u{margin-right:2.2em}
.hrdoc .hr-sec-cn{font-size:1.12em;margin:0 0 .6em}
.hrdoc .hr-sec-cn u{text-decoration:underline}
.hrdoc ul.hr-ul{margin:0 0 .5em;padding-left:2.2em}
.hrdoc ul.hr-ul li{margin:0 0 .3em}
.hrdoc .hr-terms{font-weight:700;text-align:center;text-decoration:underline;margin:.4em 0}
.hrdoc .hr-terms-cn{font-size:1.12em}
.hrdoc .hr-sign{display:flex;justify-content:space-between;margin-top:1.5em}
.hrdoc .hr-sign>div{width:45%}
.hrdoc .hr-date{display:flex;justify-content:space-between;align-items:flex-start;margin-top:3em}
.hrdoc .hr-date-r{text-align:right;width:50%}
.hrdoc .hr-attach-t{text-align:center;color:#3d6fb6;font-weight:700;text-decoration:underline;margin:1.2em 0 0}
.hrdoc .tf-attach{margin:1.2em 0 2em}
.hrdoc .tf-attach-img{max-height:380px}
CSS;
}

function hr_render_document($data, $final = false) {
    $v = function ($k, $fmt = 'text', $ph = 'XXXX') use ($data) { return tf_v($data, $k, $fmt, $ph); };
    $km = hr_khmer();
    $k = function ($key, $tag = 'p', $cls = '') use ($km, $v) {
        if ($km[$key] === '') return '';
        // {field} or {field|format|placeholder} -> live value span
        $html = preg_replace_callback('/\{([a-z0-9_]+)(?:\|([a-z]+))?(?:\|([^}]*))?\}/u', function ($m) use ($v) {
            return $v($m[1], isset($m[2]) && $m[2] !== '' ? $m[2] : 'text', isset($m[3]) && $m[3] !== '' ? gw_html_entity_decode($m[3], ENT_QUOTES, 'UTF-8') : 'XXXX');
        }, tf_e($km[$key]));
        return '<' . $tag . ' class="hr-km' . ($cls ? ' ' . $cls : '') . '">' . $html . '</' . $tag . '>';
    };
    // one clause: Khmer bullet (when known), English, Chinese
    $clause = function ($kmkey, $en, $cn, $cn_bullet = false) use ($k) {
        $out = $k($kmkey, 'li') !== '' ? '<ul class="hr-ul">' . $k($kmkey, 'li') . '</ul>' : '';
        $out .= '<p>' . $en . '</p>';
        $out .= $cn_bullet ? '<ul class="hr-ul"><li class="hr-cn">' . $cn . '</li></ul>' : '<p class="hr-cn">' . $cn . '</p>';
        return $out;
    };
    $section = function ($kmkey, $n, $en, $cn_no, $cn) use ($k) {
        return '<div class="hr-sec">' . $k($kmkey, 'div')
            . '<div class="hr-sec-en"><u>Section ' . $n . '</u>:&nbsp;&nbsp;&nbsp;' . $en . '</div>'
            . '<div class="hr-sec-cn hr-cn"><u>' . $cn_no . '</u>：' . $cn . '</div></div>';
    };
    $total = 6;
    $foot = function ($n) use ($total) { return '<div class="tf-foot">Page ' . $n . ' of ' . $total . '</div>'; };
    // Chinese name, or the English name when no Chinese name is given
    $cn_src = isset($data['tenant_name_cn']) && gw_trim($data['tenant_name_cn']) !== '' ? $data['tenant_name_cn'] : (isset($data['tenant_name']) ? $data['tenant_name'] : '');
    $tenant_cn_html = str_replace('data-f="tenant_name_cn"', 'data-f="tenant_name_cn" data-fallback="tenant_name"', tf_v(array('tenant_name_cn' => $cn_src), 'tenant_name_cn'));
    ob_start();
?>
<div class="tfdoc hrdoc<?php echo $final ? ' tf-final' : ''; ?>">
  <!-- Page 1 -->
  <section class="tf-page">
    <div class="hr-c hr-head hr-km" style="font-size:1.12em"><?php echo tf_e($km['kingdom']); ?></div>
    <div class="hr-c hr-head hr-km" style="font-size:1.12em"><?php echo tf_e($km['nation']); ?></div>
    <div class="hr-c hr-head">Kingdom of Cambodia</div>
    <div class="hr-c hr-head">Nation Religion King</div>
    <div class="hr-title"><span class="hr-km"><?php echo tf_e($km['title']); ?></span> / HOUSE RENTAL AGREEMENT</div>

    <?php echo $k('party_a'); ?>
    <p>The Lessor, Mr. YIV YICHHAI, Male, Current address at The Gateway Residential Tower <b>Unit #<?php echo $v('lessor_unit', 'text', 'XX-XX'); ?></b>, Russian Federation Boulevard (110), Phum 10, Sangkat Phsar Depo 3, Khan Toul Kork, Phnom Penh, Cambodian Nationality, holding ID Card no. 010489647(01), herein after refer to as "Party A"</p>
    <p class="hr-cn">出租人：YIV YICHHAI，男，柬埔寨国籍，现住址：柬埔寨金边市堆谷区沙立波3分区第十村，俄罗斯联邦大道（110 号路）国宾大厦公寓 <?php echo $v('lessor_unit', 'text', 'XX-XX'); ?> 单元；身份证号码：010489647 (01)，以下统称 "甲方"</p>
    <div class="hr-gap"></div>

    <?php echo $k('party_b'); ?>
    <p>The lessee/tenant, <b>Name</b>: <?php echo $v('tenant_title', 'text', 'Mr.'); ?> <?php echo $v('tenant_name'); ?>, <?php echo $v('tenant_gender', 'text', 'Male'); ?>, <b>Nationality</b>: <?php echo $v('tenant_nationality', 'text', 'Chinese'); ?>, Holding <b>Passport No.</b> <?php echo $v('passport_no'); ?>, herein after refer to as "Party B"</p>
    <p class="hr-cn" style="font-size:1.12em">承租人：<?php echo $tenant_cn_html; ?>，姓名: <?php echo $v('tenant_name', 'text', 'XXX'); ?> 国籍:<?php echo $v('tenant_nationality_cn', 'text', 'XXX'); ?>，护照号码：<?php echo $v('passport_no'); ?>，以下简称 “乙方”</p>
    <div class="hr-gap"></div>

    <?php echo $k('agreed', 'div', 'hr-terms'); ?>
    <div class="hr-terms">Both parties have mutually agreed to the following terms:</div>
    <div class="hr-terms hr-cn hr-terms-cn">甲乙双方经协商一致，达成如下条款：</div>

    <?php echo $section('s1', 1, 'Conditions', '第一条', '租赁条件'); ?>
    <?php echo $clause('s1_1',
        'Party A agree to lease Condo Unit ' . $v('unit_no', 'text', 'XX-XX') . ' located on The Gateway Residential Tower, St. Russian Federation Boulevard (110), Phum 10, Sangkat Phsar, Depo 3, Khan Toul Kork, Phnom Penh to Party B. Party B does not have the right to sub-lease this condo to any third party.',
        '甲方同意将坐落于柬埔寨金边市堆谷区沙立波3分区第十村，俄罗斯联邦大道（110 号路）国宾大厦公寓 ' . $v('unit_no') . ' 公寓单元出租给乙方。乙方不得将该公寓转租给任何第三方。'); ?>
    <?php echo $foot(1); ?>
  </section>

  <!-- Page 2 -->
  <section class="tf-page">
    <?php echo $section('s2', 2, 'Rental Fee', '第二条', '租金'); ?>
    <?php echo $clause('s2_1',
        'Party A agrees to lease this condo to Party B at $' . $v('rent_amount', 'money') . ' per month (inclusive of management fees and weekly cleaning service and wifi)',
        '甲方同意将该公寓出租给乙方，月租金 ' . $v('rent_amount', 'money') . ' 美元（含物业管理费,每周一次打扫和网络）。'); ?>
    <?php echo $clause('s2_2', 'Party B shall pay the parking fees, Electric, Water, at its own expense.', '停车费、电费、水费、由乙方自行承担。'); ?>
    <?php echo $clause('s2_3',
        'Party B agrees to pay the above stated rental fee on the 15th of each month. If Party B fails to follow the agreed schedule and doesn\'t pay the rental fee by the 22th of the month, Party A has the right to unitarily terminate this rental agreement.',
        '乙方承诺于每月 15 日支付上述租金。若乙方未按约定时间付款，且当月 22 日前仍未缴清租金的，甲方有权单方解除本租赁协议。', true); ?>

    <?php echo $section('s3', 3, 'Rental Term', '第三条', '租赁期限'); ?>
    <?php echo $clause('s3_1',
        'The rental term for this contract is ' . $v('term_months', 'text', '6') . ' months starting <b>from date to date</b> ' . $v('start_date', 'endl', '15 / July / 2026') . ' To ' . $v('end_date', 'endl', '14 / January / 2027'),
        '本合同租赁期限为 ' . $v('term_months', 'text', '12') . ' 个月，租赁期自 ' . $v('start_date', 'cnsp', '2026 年 7 月 15 日') . '起至 ' . $v('end_date', 'cnsp', '2027 年 1 月 14 日') . '止。'); ?>
    <?php echo $foot(2); ?>
  </section>

  <!-- Page 3 -->
  <section class="tf-page">
    <?php echo $section('s4', 4, 'Rental Deposit', '第四条', '租赁押金'); ?>
    <?php echo $clause('s4_1',
        'Party B shall make One-month rental deposit equivalent to USD' . $v('deposit_amount', 'money') . ' (' . $v('deposit_words_en') . ' dollars) to Party A. The rental deposit shall be returned to Party B at the end of the contract term after confirming that all utility fees, clean aircon and other fees has been fully settled by Party B.',
        '乙方须向甲方支付相当于一个月租金的租赁押金，金额为' . $v('deposit_amount', 'money') . ' 美元（' . $v('deposit_words_cn') . '美元整）。合同期满，经甲方确认乙方已结清全部水电杂费、空调清洁费及其他所有费用后，该押金全额退还乙方。'); ?>
    <?php echo $clause('s4_2',
        'In the case that Party B wishes to pre-maturely end the rental contract or is late in paying the monthly rental fee as stated in Section 2, the rental deposit shall be forfeited.',
        '若乙方提前终止租赁合同，或出现第二条约定的租金逾期支付情形，租赁押金不予退还。'); ?>
    <?php echo $clause('s4_3',
        'In the case that Party A wishes to pre-maturely end the rental contract, Party A shall be liable to compensate Party B equivalent to the rental deposit value.',
        '若甲方需提前终止本租赁合同，甲方应向乙方支付等同于押金金额的赔偿金。'); ?>

    <?php echo $section('s5', 5, 'Utility Fees and Other Services and Fees', '第五条', '公用事业费及其他服务费用'); ?>
    <?php echo $clause('s5_1',
        'Party B is responsible to pay utility fees (electricity, water, waste collection), Cable TV, Clean aircon.&nbsp; Parking Fees etc...',
        '乙方自行承担水电费、垃圾清运费、有线电视费、空调清洁费、停车费等各项费用。'); ?>
    <?php echo $foot(3); ?>
  </section>

  <!-- Page 4 -->
  <section class="tf-page">
    <?php echo $section('s6', 6, 'Taxes', '第六条', '税费'); ?>
    <?php echo $clause('s6_1', 'Party B is responsible to pay taxes such as withholding tax, VAT where applicable', '若产生预扣税、增值税等相关税费，均由乙方承担。'); ?>
    <?php echo $clause('s6_2', 'Party A is responsible to pay annual property tax.', '年度地产税由甲方承担。'); ?>

    <?php echo $section('s7', 7, 'Responsibilities', '第七条', '双方责任'); ?>
    <?php echo $clause('s7_1',
        'Party B and all members that come to reside in this house must not possess or conduct dealings of any weapons, drugs or any illegal substances in this house.',
        '乙方及所有入住该公寓的人员，不得在房屋内私藏、交易各类武器、毒品及任何违禁物品。'); ?>
    <?php echo $clause('s7_2',
        'In the event that Party B and/or all members that come to reside in this house are engage or link to any illegal activity, Party B is solely responsible for its action.',
        '若乙方及 / 或所有入住房屋的人员参与或牵涉任何违法活动，相关法律责任全部由乙方独立承担。'); ?>
    <?php echo $clause('s7_3',
        'Party B is solely responsible for its own actions in the event that there is any complain or lawsuit from any third party concerning its profession or its daily conduct during its residency in this house.',
        '租赁期间，若第三方因乙方职业或日常行为提出投诉、提起诉讼，一切相关责任均由乙方自行承担。'); ?>
    <?php echo $clause('s7_4',
        'During the tenancy period, Party A has the right to do spot check on the property by giving Party B one day advance notice.',
        '租赁期间，甲方有权对该房屋进行突击检查，但需提前一日通知乙方。'); ?>
    <?php echo $clause('s7_5',
        'Party B is responsible for its own action in causing any damage made to equipments, furnitures inside or outside the property.',
        '因乙方自身行为造成房屋内外设备、家具损毁的，相关损失由乙方自行承担。'); ?>
    <?php echo $foot(4); ?>
  </section>

  <!-- Page 5 -->
  <section class="tf-page">
    <?php echo $section('s8', 8, 'Renovation', '第八条', '房屋装修改造'); ?>
    <?php echo $clause('s8_1', 'Party B is not allowed to make any renovation on this property.', '乙方不得对该房屋进行任何装修改造。'); ?>

    <?php echo $section('s9', 9, 'Disputes', '第九条', '争议解决'); ?>
    <?php echo $clause('s9_1',
        'Both parties shall do its best to settle any disputes in an amicable manner. In the event that there is no agreement between the parties, the parties shall file the complaint to the court of Cambodia.',
        '甲乙双方应尽力友好协商解决一切争议；若双方无法达成一致，任何一方均可向柬埔寨王国法院提起诉讼。'); ?>

    <div style="height:1.4em"></div>
    <?php echo $k('copies'); ?>
    <p>This contract is printed with two copies of equivalent value.</p>
    <p class="hr-cn">本合同一式两份，两份具有同等法律效力。</p>

    <div class="hr-date">
      <div><?php echo $k('date', 'div'); ?></div>
      <div class="hr-date-r"><div>Date:</div><div class="hr-cn" style="margin-top:1em;text-align:center">日期:</div></div>
    </div>

    <div class="hr-sign" style="margin-top:4em">
      <div><div class="hr-km"><?php echo tf_e($km['party_a_sign']); ?></div><div>Party A</div><div class="hr-cn">甲方</div></div>
      <div><div class="hr-km"><?php echo tf_e($km['party_b_sign']); ?></div><div>Party B</div><div class="hr-cn">乙方</div></div>
    </div>
    <?php echo $foot(5); ?>
  </section>

  <!-- Page 6 -->
  <section class="tf-page">
    <div class="hr-attach-t">Insert tenant identity details</div>
    <?php echo cd_attachment($data, 'tenant_identity', 'Tenant identity (passport / ID)'); ?>
    <div class="hr-attach-t">Insert room photos</div>
    <?php echo cd_attachment($data, 'room_photo_1', 'Room photo 1'); ?>
    <?php echo cd_attachment($data, 'room_photo_2', 'Room photo 2'); ?>
    <?php echo $foot(6); ?>
  </section>
</div>
<?php
    return ob_get_clean();
}

/* ---------- House Rental (Khmer & English) – doc type house_rental_ke (2026-12-22) ----------
 * The same agreement without any Chinese: Khmer lines from hr_khmer(), English text word for word
 * as in hr_render_document(). Packed into 4 A4 pages (3 of text + the attachments page). */
function hr_ke_text_fields() {
    return gw_array_values(gw_array_diff(hr_text_fields(), array('tenant_name_cn', 'tenant_nationality_cn', 'deposit_words_cn')));
}
function hr_ke_required_fields() {
    return gw_array_values(gw_array_diff(hr_required_fields(), array('tenant_name_cn', 'tenant_nationality_cn', 'deposit_words_cn')));
}

function hr_ke_document_css() {
    return <<<CSS
.hrdoc.hrdoc-ke .tf-page{padding:40px 68px 52px}
.hrdoc-ke p{margin:0 0 .5em}
.hrdoc-ke .hr-head{margin-bottom:.15em}
.hrdoc-ke .hr-title{margin:1.1em 0 .9em}
.hrdoc-ke .hr-gap{height:.5em}
.hrdoc-ke .hr-sec{margin:1.15em 0 .25em}
.hrdoc-ke .hr-sec-en{margin:0 0 .3em}
.hrdoc-ke ul.hr-ul{margin:0 0 .25em}
.hrdoc-ke ul.hr-ul li{margin:0 0 .15em}
.hrdoc-ke .hr-terms{margin:.2em 0}
.hrdoc-ke .hr-terms-gap{margin-bottom:.4em}
.hrdoc-ke .hr-copies{margin-top:1.1em}
.hrdoc-ke .hr-date{margin-top:1.6em}
.hrdoc-ke .hr-sign{margin-top:2.2em}
.hrdoc-ke .hr-sign-line{height:5.5em}
.hrdoc-ke .hr-attach-t{margin:.6em 0 0}
.hrdoc-ke .tf-attach{margin:.7em 0 1.2em}
.hrdoc-ke .tf-attach-img{max-height:285px}
CSS;
}

function hr_ke_render_document($data, $final = false) {
    $v = function ($k, $fmt = 'text', $ph = 'XXXX') use ($data) { return tf_v($data, $k, $fmt, $ph); };
    $km = hr_khmer();
    $k = function ($key, $tag = 'p', $cls = '') use ($km, $data) {
        if ($km[$key] === '') return '';
        return '<' . $tag . ' class="hr-km' . ($cls ? ' ' . $cls : '') . '">' . tf_km_html($km[$key], $data) . '</' . $tag . '>';
    };
    // one clause: Khmer bullet, then the English text
    $clause = function ($kmkey, $en) use ($k) {
        $li = $k($kmkey, 'li');
        return ($li !== '' ? '<ul class="hr-ul">' . $li . '</ul>' : '') . '<p>' . $en . '</p>';
    };
    $section = function ($kmkey, $n, $en) use ($k) {
        return '<div class="hr-sec">' . $k($kmkey, 'div')
            . '<div class="hr-sec-en"><u>Section ' . $n . '</u>:&nbsp;&nbsp;&nbsp;' . $en . '</div></div>';
    };
    $total = 4;
    $foot = function ($n) use ($total) { return '<div class="tf-foot">Page ' . $n . ' of ' . $total . '</div>'; };
    ob_start();
?>
<div class="tfdoc hrdoc hrdoc-ke<?php echo $final ? ' tf-final' : ''; ?>" data-fit-base="14">
  <!-- Page 1: parties, Sections 1–2 -->
  <section class="tf-page">
    <div class="hr-c hr-head hr-km"><?php echo tf_e($km['kingdom']); ?></div>
    <div class="hr-c hr-head hr-km"><?php echo tf_e($km['nation']); ?></div>
    <div class="hr-c hr-head">Kingdom of Cambodia</div>
    <div class="hr-c hr-head">Nation Religion King</div>
    <div class="hr-title"><span class="hr-km"><?php echo tf_e($km['title']); ?></span> / HOUSE RENTAL AGREEMENT</div>

    <?php echo $k('party_a'); ?>
    <p>The Lessor, Mr. YIV YICHHAI, Male, Current address at The Gateway Residential Tower <b>Unit #<?php echo $v('lessor_unit', 'text', 'XX-XX'); ?></b>, Russian Federation Boulevard (110), Phum 10, Sangkat Phsar Depo 3, Khan Toul Kork, Phnom Penh, Cambodian Nationality, holding ID Card no. 010489647(01), herein after refer to as "Party A"</p>
    <div class="hr-gap"></div>

    <?php echo $k('party_b'); ?>
    <p>The lessee/tenant, <b>Name</b>: <?php echo $v('tenant_title', 'text', 'Mr.'); ?> <?php echo $v('tenant_name'); ?>, <?php echo $v('tenant_gender', 'text', 'Male'); ?>, <b>Nationality</b>: <?php echo $v('tenant_nationality', 'text', 'Chinese'); ?>, Holding <b>Passport No.</b> <?php echo $v('passport_no'); ?>, herein after refer to as "Party B"</p>
    <div class="hr-gap"></div>

    <?php echo $k('agreed', 'div', 'hr-terms'); ?>
    <div class="hr-terms hr-terms-gap">Both parties have mutually agreed to the following terms:</div>

    <?php echo $section('s1', 1, 'Conditions'); ?>
    <?php echo $clause('s1_1',
        'Party A agree to lease Condo Unit ' . $v('unit_no', 'text', 'XX-XX') . ' located on The Gateway Residential Tower, St. Russian Federation Boulevard (110), Phum 10, Sangkat Phsar, Depo 3, Khan Toul Kork, Phnom Penh to Party B. Party B does not have the right to sub-lease this condo to any third party.'); ?>

    <?php echo $section('s2', 2, 'Rental Fee'); ?>
    <?php echo $clause('s2_1',
        'Party A agrees to lease this condo to Party B at $' . $v('rent_amount', 'money') . ' per month (inclusive of management fees and weekly cleaning service and wifi)'); ?>
    <?php echo $clause('s2_2', 'Party B shall pay the parking fees, Electric, Water, at its own expense.'); ?>
    <?php echo $clause('s2_3',
        'Party B agrees to pay the above stated rental fee on the 15th of each month. If Party B fails to follow the agreed schedule and doesn\'t pay the rental fee by the 22th of the month, Party A has the right to unitarily terminate this rental agreement.'); ?>

    <?php echo $foot(1); ?>
  </section>

  <!-- Page 2: Sections 3–7 (first clause) -->
  <section class="tf-page">
    <?php echo $section('s3', 3, 'Rental Term'); ?>
    <?php echo $clause('s3_1',
        'The rental term for this contract is ' . $v('term_months', 'text', '6') . ' months starting <b>from date to date</b> ' . $v('start_date', 'endl', '15 / July / 2026') . ' To ' . $v('end_date', 'endl', '14 / January / 2027')); ?>

    <?php echo $section('s4', 4, 'Rental Deposit'); ?>
    <?php echo $clause('s4_1',
        'Party B shall make One-month rental deposit equivalent to USD' . $v('deposit_amount', 'money') . ' (' . $v('deposit_words_en') . ' dollars) to Party A. The rental deposit shall be returned to Party B at the end of the contract term after confirming that all utility fees, clean aircon and other fees has been fully settled by Party B.'); ?>
    <?php echo $clause('s4_2',
        'In the case that Party B wishes to pre-maturely end the rental contract or is late in paying the monthly rental fee as stated in Section 2, the rental deposit shall be forfeited.'); ?>
    <?php echo $clause('s4_3',
        'In the case that Party A wishes to pre-maturely end the rental contract, Party A shall be liable to compensate Party B equivalent to the rental deposit value.'); ?>

    <?php echo $section('s5', 5, 'Utility Fees and Other Services and Fees'); ?>
    <?php echo $clause('s5_1',
        'Party B is responsible to pay utility fees (electricity, water, waste collection), Cable TV, Clean aircon.&nbsp; Parking Fees etc...'); ?>

    <?php echo $section('s6', 6, 'Taxes'); ?>
    <?php echo $clause('s6_1', 'Party B is responsible to pay taxes such as withholding tax, VAT where applicable'); ?>
    <?php echo $clause('s6_2', 'Party A is responsible to pay annual property tax.'); ?>

    <?php echo $section('s7', 7, 'Responsibilities'); ?>
    <?php echo $clause('s7_1',
        'Party B and all members that come to reside in this house must not possess or conduct dealings of any weapons, drugs or any illegal substances in this house.'); ?>
    <?php echo $foot(2); ?>
  </section>

  <!-- Page 3: Section 7 (rest), 8, 9, copies, date and signatures -->
  <section class="tf-page">
    <?php echo $clause('s7_2',
        'In the event that Party B and/or all members that come to reside in this house are engage or link to any illegal activity, Party B is solely responsible for its action.'); ?>
    <?php echo $clause('s7_3',
        'Party B is solely responsible for its own actions in the event that there is any complain or lawsuit from any third party concerning its profession or its daily conduct during its residency in this house.'); ?>
    <?php echo $clause('s7_4',
        'During the tenancy period, Party A has the right to do spot check on the property by giving Party B one day advance notice.'); ?>
    <?php echo $clause('s7_5',
        'Party B is responsible for its own action in causing any damage made to equipments, furnitures inside or outside the property.'); ?>

    <?php echo $section('s8', 8, 'Renovation'); ?>
    <?php echo $clause('s8_1', 'Party B is not allowed to make any renovation on this property.'); ?>

    <?php echo $section('s9', 9, 'Disputes'); ?>
    <?php echo $clause('s9_1',
        'Both parties shall do its best to settle any disputes in an amicable manner. In the event that there is no agreement between the parties, the parties shall file the complaint to the court of Cambodia.'); ?>

    <div class="hr-copies"><?php echo $k('copies'); ?>
    <p>This contract is printed with two copies of equivalent value.</p></div>

    <div class="hr-date">
      <div><?php echo $k('date', 'div'); ?></div>
      <div class="hr-date-r"><div>Date:</div></div>
    </div>

    <div class="hr-sign">
      <div><div class="hr-km"><?php echo tf_e($km['party_a_sign']); ?></div><div>Party A</div><div class="hr-sign-line"></div></div>
      <div><div class="hr-km"><?php echo tf_e($km['party_b_sign']); ?></div><div>Party B</div><div class="hr-sign-line"></div></div>
    </div>
    <?php echo $foot(3); ?>
  </section>

  <!-- Page 4: tenant identity and room photos -->
  <section class="tf-page">
    <div class="hr-attach-t">Insert tenant identity details</div>
    <?php echo cd_attachment($data, 'tenant_identity', 'Tenant identity (passport / ID)'); ?>
    <div class="hr-attach-t">Insert room photos</div>
    <?php echo cd_attachment($data, 'room_photo_1', 'Room photo 1'); ?>
    <?php echo cd_attachment($data, 'room_photo_2', 'Room photo 2'); ?>
    <?php echo $foot(4); ?>
  </section>
</div>
<?php
    return ob_get_clean();
}

// Same markup as tf_attachment(), files from the contract documents folder.
function cd_attachment($data, $key, $placeholder) {
    $file = isset($data[$key]) ? (string)$data[$key] : '';
    $url = cd_upload_url($file);
    $is_img = $url && preg_match('/\.(jpe?g|png|gif)$/i', $file);
    $html = '<div class="tf-attach" data-img="' . $key . '">';
    $html .= '<img class="tf-attach-img" alt="" src="' . ($is_img ? tf_e($url) : '') . '"' . ($is_img ? '' : ' style="display:none"') . '>';
    $html .= '<span class="tf-attach-file"' . ($url && !$is_img ? '' : ' style="display:none"') . '>Attached file: ' . tf_e($file) . '</span>';
    $html .= '<span class="tf-attach-ph tf-ph"' . ($url ? ' style="display:none"' : '') . '>' . tf_e($placeholder) . '</span>';
    return $html . '</div>';
}

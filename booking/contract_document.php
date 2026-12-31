<?php require_once __DIR__ . '/../php_compat.php';
/*
 * House Rental Agreement / Tenancy Agreement, pre-filled from a booking.
 *   booking/contract_document.php?doc=house_rental&checklist_id=123
 *   booking/contract_document.php?doc=tenancy_agreement&checklist_id=123
 * Party, property and term details come from the booking, its contract and the
 * unit's biller profile. Every filled-in value stays editable on screen before
 * Print / Save as PDF (nothing is written to the database).
 */
include('../header.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); die(); }

$docs = array(
    'house_rental' => array('title' => 'House Rental Agreement', 'prefix' => 'HRA', 'kh' => 'កិច្ចសន្យាជួលផ្ទះ'),
    'tenancy_agreement' => array('title' => 'Tenancy Office', 'prefix' => 'TA', 'kh' => 'កិច្ចសន្យាជួល'),
);
$doc_key = isset($_GET['doc']) && isset($docs[$_GET['doc']]) ? $_GET['doc'] : '';
$checklist_id = isset($_GET['checklist_id']) ? (int)$_GET['checklist_id'] : 0;
if ($doc_key === '' || gw_num($checklist_id) <= 0) { header('Location: ' . WEB_URL . 'unit/biller_profiles.php?profile_type=owner'); die(); }
$doc = $docs[$doc_key];

function cd_e($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function cd_money($v) { return ($v === '' || $v === null || (float)$v == 0) ? '' : 'USD ' . gw_number_format((float)$v, 2); }
function cd_date($v) { return (!$v || gw_strpos($v, '0000') === 0) ? '' : gw_date('d F Y', gw_strtotime($v)); }
// An editable value: shows a dotted blank when empty.
function cd_f($v, $hint = '') { return '<span class="gw-doc-field' . ($v === '' ? ' is-empty' : '') . '" contenteditable="true" data-hint="' . cd_e($hint) . '">' . cd_e($v) . '</span>'; }

$user_id = (int)$_SESSION['objLogin']['user_id'];
$scope = ((int)$_SESSION['login_type'] === 5) ? '' : ' AND user_id=' . $user_id;
$deal = mysql_fetch_assoc(mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id=$checklist_id AND direct_lead=1$scope LIMIT 1", $link));
if (!$deal) { die('Booking not found.'); }
$lead = $deal;
if (!empty($deal['lead_id'])) {
    $linked = mysql_fetch_assoc(mysql_query('SELECT * FROM tbl_call_checklist WHERE call_checklist_id=' . (int)$deal['lead_id'] . ' LIMIT 1', $link));
    if ($linked) $lead = $linked;
}
$history = mysql_fetch_assoc(mysql_query("SELECT * FROM tbl_checklist_history WHERE checklist_forin_id=$checklist_id ORDER BY checlist_his_id DESC LIMIT 1", $link));
$unit = $building = $floor = $contract = $biller = array();
if ($history) {
    if (!empty($history['history_unit'])) $unit = mysql_fetch_assoc(mysql_query('SELECT * FROM tbl_add_unit WHERE uid=' . (int)$history['history_unit'], $link)) ?: array();
    if (!empty($history['histor_building'])) $building = mysql_fetch_assoc(mysql_query('SELECT * FROM tbl_add_building_info WHERE bldid=' . (int)$history['histor_building'], $link)) ?: array();
    if (!empty($history['history_floor'])) $floor = mysql_fetch_assoc(mysql_query('SELECT bf.*, f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id WHERE bf.building_floor_id=' . (int)$history['history_floor'], $link)) ?: array();
    $contract = mysql_fetch_assoc(mysql_query('SELECT * FROM tbl_contract WHERE contract_booking_id=' . (int)$history['checlist_his_id'] . ' ORDER BY contract_id DESC LIMIT 1', $link)) ?: array();
}
// Landlord / lessor: the unit's Tenant biller profile (the party that bills tenants), else its Owner biller.
if ($unit) {
    foreach (array('tenant_biller_profile_id', 'owner_biller_profile_id', 'biller_profile_id') as $col) {
        if (!empty($unit[$col])) {
            $biller = mysql_fetch_assoc(mysql_query('SELECT * FROM biller_profiles WHERE biller_profile_id=' . (int)$unit[$col] . ' LIMIT 1', $link)) ?: array();
            if ($biller) break;
        }
    }
}
$g = function ($arr, $key) { return isset($arr[$key]) && $arr[$key] !== null ? gw_trim((string)$arr[$key]) : ''; };

$no = $doc['prefix'] . '-' . gw_date('Y') . '-' . str_pad($checklist_id, 5, '0', STR_PAD_LEFT);
$landlord = array(
    'name' => $g($biller, 'company_name') ?: 'PREMIER FACILITY MANAGEMENT CO., LTD',
    'rep' => $g($biller, 'full_name'),
    'reg' => $g($biller, 'reg_no'),
    'vat' => $g($biller, 'vat_tin_no'),
    'address' => gw_trim(gw_implode(', ', gw_array_unique(gw_array_filter(array($g($biller, 'address'), $g($biller, 'street'), $g($biller, 'city')))))),
    'phone' => gw_trim($g($biller, 'mob_code') . ' ' . $g($biller, 'contact_no')),
    'email' => $g($biller, 'email'),
);
$tenant = array(
    'name' => $g($lead, 'checklist_name'),
    'rep' => $g($lead, 'guest_name'),
    'nationality' => $g($lead, 'lead_nationality'),
    'address' => $g($lead, 'lead_address'),
    'phone' => $g($lead, 'checklist_contact_no'),
    'email' => $g($lead, 'checklist__email'),
);
$rent = $g($contract, 'monthly_contract_rent') ?: ($g($contract, 'monthly_room_rate') ?: $g($contract, 'contract_sale_amount_or_rent_per'));
$term = array(
    'start' => cd_date($g($contract, 'contract_checkin')),
    'end' => cd_date($g($contract, 'contract_check_out')),
    'rent' => cd_money($rent),
    'deposit' => cd_money($g($contract, 'contract_deposit')),
    'cycle' => $g($contract, 'contract_billing_cycle'),
);
$property = array(
    'complex' => $g($building, 'name'),
    'address' => $g($building, 'address'),
    'floor' => $g($floor, 'floor_no'),
    'unit' => $g($unit, 'unit_no'),
    'area' => $g($unit, 'ssq') !== '' ? $g($unit, 'ssq') . ' sqm' : '',
);
$is_house = $doc_key === 'house_rental';
?>
<style>
    .gw-doc-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 14px; }
    .gw-doc-toolbar .gw-doc-hint { color: #64748b; font-size: 13px; margin-right: auto; }
    .gw-doc-toolbar .gw-doc-hint .fa { color: #1e3a8a; margin-right: 4px; }
    .gw-doc-sheet {
        max-width: 860px; margin: 0 auto 30px; padding: 56px 64px; background: #fff; color: #1f2937;
        border-radius: 14px; box-shadow: 0 18px 40px -18px rgba(15, 23, 42, .25), 0 0 0 1px rgba(15, 23, 42, .05);
        font-family: "Times New Roman", Georgia, serif; font-size: 15px; line-height: 1.65;
    }
    .gw-doc-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; border-bottom: 2px solid #0a2540; padding-bottom: 16px; margin-bottom: 22px; }
    .gw-doc-head h2 { margin: 0; font-size: 26px; letter-spacing: .5px; color: #0a2540; text-transform: uppercase; font-weight: 700; }
    .gw-doc-head .gw-doc-kh { font-size: 15px; color: #475569; margin-top: 2px; }
    .gw-doc-meta { text-align: right; font-size: 13px; color: #334155; white-space: nowrap; }
    .gw-doc-meta b { color: #0a2540; }
    .gw-doc-sheet h3 { font-size: 15px; text-transform: uppercase; letter-spacing: .4px; color: #0a2540; margin: 22px 0 8px; font-weight: 700; }
    .gw-doc-parties { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .gw-doc-party { border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px 14px; }
    .gw-doc-party h4 { margin: 0 0 6px; font-size: 13px; text-transform: uppercase; letter-spacing: .4px; color: #1e3a8a; font-family: inherit; font-weight: 700; }
    .gw-doc-party p { margin: 0; font-size: 14px; }
    .gw-doc-party span.lbl { color: #64748b; display: inline-block; min-width: 92px; }
    .gw-doc-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .gw-doc-table th, .gw-doc-table td { border: 1px solid #cbd5e1; padding: 7px 10px; vertical-align: top; text-align: left; }
    .gw-doc-table th { width: 34%; background: #f1f5f9; color: #0a2540; font-weight: 600; }
    .gw-doc-sheet ol.gw-doc-clauses { padding-left: 22px; margin: 0; }
    .gw-doc-sheet ol.gw-doc-clauses > li { margin-bottom: 8px; text-align: justify; }
    .gw-doc-field { display: inline-block; min-width: 40px; padding: 0 3px; border-bottom: 1px dotted #94a3b8; color: #0a2540; font-weight: 600; outline: none; border-radius: 3px; }
    .gw-doc-field.is-empty { min-width: 160px; }
    .gw-doc-field.is-empty:empty::before { content: attr(data-hint); color: #94a3b8; font-weight: 400; font-style: italic; }
    .gw-doc-field:focus { background: #eff6ff; border-bottom-color: #1e3a8a; }
    .gw-doc-sign { display: grid; grid-template-columns: repeat(3, 1fr); gap: 26px; margin-top: 46px; }
    .gw-doc-sign div { border-top: 1px solid #0f172a; padding-top: 6px; font-size: 13px; text-align: center; }
    .gw-doc-sign b { display: block; color: #0a2540; text-transform: uppercase; font-size: 12px; letter-spacing: .4px; }
    @media (max-width: 767px) {
        .gw-doc-sheet { padding: 26px 18px; border-radius: 10px; }
        .gw-doc-head { flex-direction: column; }
        .gw-doc-meta { text-align: left; }
        .gw-doc-parties, .gw-doc-sign { grid-template-columns: 1fr; }
    }
    @media print {
        .main-header, .main-sidebar, .main-footer, .content-header, .gw-doc-toolbar, #gw-bottom-nav, #gw-progress, #gw-busy-toast { display: none !important; }
        .content-wrapper { margin: 0 !important; padding: 0 !important; background: #fff !important; }
        .content { padding: 0 !important; }
        .gw-doc-sheet { box-shadow: none; border-radius: 0; max-width: none; padding: 0; margin: 0; }
        .gw-doc-field { border-bottom-color: #64748b; font-weight: 600; }
        .gw-doc-field.is-empty:empty::before { content: ""; }
        .gw-doc-field:focus { background: none; }
        @page { size: A4; margin: 18mm 16mm; }
    }
</style>

<section class="content-header">
    <h1><?php echo cd_e($doc['title']); ?></h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="<?php echo WEB_URL; ?>unit/biller_profiles.php?profile_type=owner">Biller Profiles</a></li>
        <li class="active"><?php echo cd_e($doc['title']); ?></li>
    </ol>
    <div class="topbackplusadd"><a class="btn btn-primary" title="Back" href="javascript:window.history.go(-1);"><i class="fa fa-reply"></i></a></div>
</section>

<section class="content">
    <div class="gw-doc-toolbar">
        <div class="gw-doc-hint"><i class="fa fa-pencil"></i> Details are filled from booking #<?php echo (int)$checklist_id; ?>. Click any underlined value to edit it before printing.</div>
        <button type="button" class="btn btn-default" onclick="window.location.reload();"><i class="fa fa-refresh"></i> Reset</button>
        <button type="button" class="btn btn-primary" onclick="window.print();"><i class="fa fa-print"></i> Print / Save as PDF</button>
    </div>

    <article class="gw-doc-sheet">
        <div class="gw-doc-head">
            <div>
                <h2><?php echo cd_e($doc['title']); ?></h2>
                <div class="gw-doc-kh"><?php echo cd_e($doc['kh']); ?></div>
            </div>
            <div class="gw-doc-meta">
                <div>Agreement No: <b><?php echo cd_f($no, 'Agreement no.'); ?></b></div>
                <div>Date: <b><?php echo cd_f(gw_date('d F Y'), 'Date'); ?></b></div>
            </div>
        </div>

        <p>This <?php echo cd_e($doc['title']); ?> (the “Agreement”) is made on the date above between the following parties:</p>

        <div class="gw-doc-parties">
            <div class="gw-doc-party">
                <h4><?php echo $is_house ? 'Landlord' : 'Lessor'; ?></h4>
                <p><span class="lbl">Name</span> <?php echo cd_f($landlord['name'], 'Company / name'); ?></p>
                <p><span class="lbl">Represented by</span> <?php echo cd_f($landlord['rep'], 'Representative'); ?></p>
                <p><span class="lbl">Reg. No.</span> <?php echo cd_f($landlord['reg'], 'Registration no.'); ?></p>
                <p><span class="lbl">VAT TIN</span> <?php echo cd_f($landlord['vat'], 'VAT TIN'); ?></p>
                <p><span class="lbl">Address</span> <?php echo cd_f($landlord['address'], 'Address'); ?></p>
                <p><span class="lbl">Phone</span> <?php echo cd_f($landlord['phone'], 'Phone'); ?></p>
                <p><span class="lbl">Email</span> <?php echo cd_f($landlord['email'], 'Email'); ?></p>
            </div>
            <div class="gw-doc-party">
                <h4><?php echo $is_house ? 'Tenant' : 'Lessee'; ?></h4>
                <p><span class="lbl">Name</span> <?php echo cd_f($tenant['name'], 'Tenant name'); ?></p>
                <p><span class="lbl">Represented by</span> <?php echo cd_f($tenant['rep'], 'Representative'); ?></p>
                <p><span class="lbl">Nationality</span> <?php echo cd_f($tenant['nationality'], 'Nationality'); ?></p>
                <p><span class="lbl">ID / Passport</span> <?php echo cd_f('', 'ID or passport no.'); ?></p>
                <p><span class="lbl">Address</span> <?php echo cd_f($tenant['address'], 'Address'); ?></p>
                <p><span class="lbl">Phone</span> <?php echo cd_f($tenant['phone'], 'Phone'); ?></p>
                <p><span class="lbl">Email</span> <?php echo cd_f($tenant['email'], 'Email'); ?></p>
            </div>
        </div>

        <h3>1. The Premises</h3>
        <table class="gw-doc-table">
            <tr><th>Building / Complex</th><td><?php echo cd_f($property['complex'], 'Complex'); ?></td></tr>
            <tr><th>Address</th><td><?php echo cd_f($property['address'], 'Property address'); ?></td></tr>
            <tr><th>Floor / Unit No.</th><td><?php echo cd_f($property['floor'], 'Floor'); ?> / <?php echo cd_f($property['unit'], 'Unit'); ?></td></tr>
            <tr><th>Area</th><td><?php echo cd_f($property['area'], 'Area (sqm)'); ?></td></tr>
            <tr><th>Permitted Use</th><td><?php echo cd_f($is_house ? 'Private residence only' : 'Office', 'Use'); ?></td></tr>
        </table>

        <h3>2. Term, Rent and Deposit</h3>
        <table class="gw-doc-table">
            <tr><th>Commencement Date</th><td><?php echo cd_f($term['start'], 'Start date'); ?></td></tr>
            <tr><th>Expiry Date</th><td><?php echo cd_f($term['end'], 'End date'); ?></td></tr>
            <tr><th>Monthly Rent</th><td><?php echo cd_f($term['rent'], 'Monthly rent'); ?> <?php echo $is_house ? '' : '(exclusive of VAT and service charges)'; ?></td></tr>
            <tr><th>Payment</th><td>In advance, on or before the <?php echo cd_f('5th', 'day'); ?> day of each <?php echo cd_f($term['cycle'] ?: 'month', 'billing period'); ?></td></tr>
            <tr><th>Security Deposit</th><td><?php echo cd_f($term['deposit'], 'Deposit amount'); ?></td></tr>
            <?php if (!$is_house) { ?><tr><th>Management / Service Charge</th><td><?php echo cd_f('', 'Amount per month'); ?></td></tr><?php } ?>
        </table>

        <h3>3. Terms and Conditions</h3>
        <ol class="gw-doc-clauses">
            <?php if ($is_house) { ?>
            <li><b>Use and occupants.</b> The Tenant shall use the Premises as a private residence only, occupied by not more than <?php echo cd_f('', 'number'); ?> persons, and shall not keep pets without the Landlord’s written consent.</li>
            <li><b>Rent.</b> The Tenant shall pay the monthly rent in advance on the due date above by bank transfer or cash against an official receipt. Late payment of more than seven (7) days may incur a late fee of <?php echo cd_f('', 'amount'); ?>.</li>
            <li><b>Deposit.</b> The security deposit is held without interest and will be refunded within thirty (30) days after the end of this Agreement, less any unpaid rent, utility bills or the cost of repairing damage beyond fair wear and tear.</li>
            <li><b>Utilities.</b> Electricity, water, internet, cable TV and other services used at the Premises are paid by the Tenant according to the meters or bills, unless agreed otherwise in writing.</li>
            <li><b>Furniture and condition.</b> The Premises are let with the furniture and appliances listed in the inventory signed by both parties. The Tenant shall keep them clean and in good condition and report any damage promptly.</li>
            <li><b>Repairs.</b> The Landlord is responsible for structural repairs and major installations; the Tenant is responsible for minor repairs and damage caused by the Tenant, occupants or visitors.</li>
            <li><b>Alterations and subletting.</b> The Tenant shall not alter the Premises, sublet, or assign this Agreement without the Landlord’s prior written consent.</li>
            <li><b>Access.</b> The Landlord may enter the Premises at reasonable times, with at least twenty-four (24) hours’ notice, to inspect or carry out repairs, and at any time in an emergency.</li>
            <li><b>Building rules.</b> The Tenant shall follow the building’s house rules and the laws of the Kingdom of Cambodia and shall not use the Premises for any unlawful purpose.</li>
            <li><b>Termination.</b> Either party may end this Agreement by giving <?php echo cd_f('one (1) month', 'notice period'); ?> written notice. If the Tenant leaves before the expiry date without the Landlord’s agreement, the deposit may be forfeited.</li>
            <li><b>Handover.</b> At the end of the term the Tenant shall return the Premises, keys and furniture in the same condition as received, fair wear and tear excepted.</li>
            <?php } else { ?>
            <li><b>Permitted use.</b> The Lessee shall use the Premises only for the permitted use stated above and in accordance with the building’s rules, licences and the laws of the Kingdom of Cambodia.</li>
            <li><b>Rent and charges.</b> The Lessee shall pay the rent, management/service charges and applicable VAT in advance on the due date stated above, without deduction. Overdue amounts bear a late charge of <?php echo cd_f('', 'rate'); ?> per month.</li>
            <li><b>Security deposit.</b> The deposit secures the Lessee’s obligations, bears no interest and is refundable within thirty (30) days after expiry and handover, less any amounts owed to the Lessor.</li>
            <li><b>Utilities and services.</b> Electricity, water, air-conditioning outside building hours, telecommunications and other services are charged to the Lessee at the building’s published rates.</li>
            <li><b>Fit-out and alterations.</b> Any fit-out, alteration or installation requires the Lessor’s prior written approval of the plans and must be carried out by approved contractors at the Lessee’s cost.</li>
            <li><b>Maintenance.</b> The Lessor maintains the structure, common areas and base building services. The Lessee keeps the interior of the Premises and its own installations in good repair.</li>
            <li><b>Insurance.</b> The Lessee shall insure its contents, fit-out and public liability for the term of this Agreement.</li>
            <li><b>Assignment.</b> The Lessee shall not assign, sublet or share possession of the Premises without the Lessor’s prior written consent.</li>
            <li><b>Renewal.</b> The Lessee may request a renewal by written notice at least <?php echo cd_f('three (3) months', 'notice'); ?> before expiry; renewal terms are subject to mutual agreement.</li>
            <li><b>Default and termination.</b> If the Lessee fails to pay any amount within fourteen (14) days of the due date or breaches this Agreement and does not remedy it after written notice, the Lessor may terminate this Agreement and retain the deposit without prejudice to other remedies.</li>
            <li><b>Reinstatement.</b> On expiry or termination the Lessee shall remove its fit-out (unless agreed otherwise), reinstate the Premises and hand them back with all keys and access cards.</li>
            <?php } ?>
            <li><b>Notices.</b> Notices under this Agreement must be in writing and delivered to the addresses or email addresses stated above.</li>
            <li><b>Governing law.</b> This Agreement is governed by the laws of the Kingdom of Cambodia. Disputes shall first be settled amicably; failing that, by the competent courts of Phnom Penh.</li>
            <li><b>Entire agreement.</b> This Agreement, together with any schedules and the inventory, is the whole agreement between the parties. Changes are valid only if made in writing and signed by both parties. It is made in two (2) originals, one for each party.</li>
        </ol>

        <p style="margin-top:18px;">Additional terms: <?php echo cd_f('', 'Add any special conditions here'); ?></p>

        <div class="gw-doc-sign">
            <div><b><?php echo $is_house ? 'Landlord' : 'Lessor'; ?></b><?php echo cd_e($landlord['name']); ?><br>Name / Signature / Date</div>
            <div><b><?php echo $is_house ? 'Tenant' : 'Lessee'; ?></b><?php echo cd_e($tenant['name']); ?><br>Name / Signature / Date</div>
            <div><b>Witness</b>&nbsp;<br>Name / Signature / Date</div>
        </div>
    </article>
</section>

<script>
// keep the dotted-blank style in sync while editing
document.addEventListener('input', function (e) {
    var el = e.target;
    if (el.classList && el.classList.contains('gw-doc-field')) el.classList.toggle('is-empty', el.textContent.trim() === '');
});
// Enter inside a value should not create new blocks
document.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.classList && e.target.classList.contains('gw-doc-field')) { e.preventDefault(); e.target.blur(); }
});
</script>
<?php include('../footer.php'); ?>

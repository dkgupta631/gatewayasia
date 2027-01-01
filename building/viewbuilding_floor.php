<?php require_once __DIR__ . '/../php_compat.php';
/* Subdivision details (building/viewbuilding_floor.php). Same card design as building/viewbuilding.php. */

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    if(gw_num($accs_row['view']) != 1) {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

if (!function_exists('gw_vf_e')) {
  function gw_vf_e($value, $empty = '—') {
    $value = gw_trim((string)$value);
    return $value === '' ? $empty : gw_htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
  }
  // Price text, or '' when no price is set (empty or 0).
  function gw_vf_price($value) {
    $value = str_replace(',', '', gw_trim((string)$value));
    if (!is_numeric($value)) return gw_vf_e($value, '');
    return (float)$value > 0 ? '$' . number_format((float)$value, 2) : '';
  }
}

$ridd = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysql_query("SELECT bf.*, f.floor_no, b.name AS building_name, b.address, b.city, b.country
  FROM tbl_building_floor AS bf
  LEFT JOIN tbl_add_building_info AS b ON b.bldid = bf.building_id
  LEFT JOIN tbl_add_floor AS f ON f.fid = bf.floor_id
  WHERE bf.building_floor_id = $ridd", $link);
$row = $result ? mysql_fetch_assoc($result) : false;
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
<style>
  .gw-vf{padding:6px 20px 30px;color:#1e293b}
  .gw-vf *{box-sizing:border-box}
  .gw-vf h2,.gw-vf h3,.gw-vf h4{background:none!important;border:0!important;box-shadow:none!important;text-shadow:none!important}
  .gw-vf h3,.gw-vf h4{padding:0!important;color:#1e2a4a!important}
  .gw-vf-top{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:6px 0 16px}
  .gw-vf-top h2{flex:1;min-width:0;margin:0;font-size:21px;font-weight:700;color:#1e2a4a;line-height:1.25;word-break:break-word}
  .gw-vf-top h2 small{display:block;margin-top:3px;font-size:12.5px;font-weight:500;color:#64748b}
  .gw-vf-actions{display:flex;gap:8px;flex-wrap:wrap}
  .gw-vf-btn{display:inline-flex;align-items:center;gap:6px;height:34px;padding:0 13px;border-radius:7px;border:1px solid #cfd8e6;background:#fff;color:#364978!important;font-size:13px;font-weight:600;text-decoration:none!important;cursor:pointer;line-height:1}
  .gw-vf-btn:hover{background:#f3f6fb}
  .gw-vf-btn.is-primary{background:#364978;border-color:#364978;color:#fff!important}
  .gw-vf-btn.is-primary:hover{background:#2b3c66}
  .gw-vf-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 1px 3px rgba(15,23,42,.05);margin-bottom:18px;overflow:hidden}
  .gw-vf-card>header{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:14px 18px;border-bottom:1px solid #edf1f6}
  .gw-vf-card>header h3{flex:1;margin:0;font-size:15.5px;font-weight:700}
  .gw-vf-card>header h3 .fa{color:#364978;margin-right:6px}
  .gw-vf-count{font-size:12px;font-weight:700;color:#364978;background:#e6ecf6;border-radius:10px;padding:2px 9px;margin-left:6px}
  .gw-vf-body{padding:18px}
  .gw-vf-hero{display:grid;grid-template-columns:300px minmax(0,1fr);gap:24px;align-items:start}
  .gw-vf-hero>img{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:10px;background:#eef1f6;display:block}
  .gw-vf-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:12px}
  .gw-vf-kpis div{background:#f6f8fb;border-radius:8px;padding:10px 12px}
  .gw-vf-kpis b{display:block;font-size:20px;line-height:1.2;color:#1e2a4a}
  .gw-vf-kpis span{font-size:12px;color:#64748b}
  .gw-vf-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 26px;margin:0}
  .gw-vf-facts>div{display:flex;gap:12px;padding:9px 0;border-bottom:1px dashed #e5ebf3;min-width:0}
  .gw-vf-facts dt{flex:0 0 42%;font-size:12.5px;font-weight:600;color:#64748b}
  .gw-vf-facts dd{flex:1;min-width:0;margin:0;font-size:13.5px;font-weight:600;color:#1e293b;word-break:break-word}
  .gw-vf-facts dd a{color:#364978}
  .gw-vf-facts .is-wide{grid-column:1/-1}
  .gw-vf-facts .is-wide dt{flex-basis:20%}
  .gw-vf-units{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px}
  .gw-vf-unit{display:flex;flex-direction:column;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;background:#fff}
  .gw-vf-unit-img{position:relative;height:140px;background:#eef1f6}
  .gw-vf-unit-img img{width:100%;height:100%;object-fit:cover;display:block}
  .gw-vf-unit-img .gw-vf-status{position:absolute;top:8px;right:8px}
  .gw-vf-status{display:inline-block;font-size:11px;font-weight:700;border-radius:10px;padding:2px 9px;background:#e2e8f0;color:#334155;white-space:nowrap}
  .gw-vf-status.is-green{background:#dcf3e4;color:#1f6b3a}
  .gw-vf-status.is-blue{background:#dfe8fa;color:#2b4a8b}
  .gw-vf-status.is-red{background:#fde2e2;color:#a11d1d}
  .gw-vf-status.is-orange{background:#fdecd2;color:#8a4b06}
  .gw-vf-unit-body{flex:1;padding:12px 13px}
  .gw-vf-unit-body h4{margin:0 0 6px;font-size:14.5px;font-weight:700;word-break:break-word}
  .gw-vf-unit-meta{font-size:12.5px;color:#475569;line-height:1.7}
  .gw-vf-unit-meta .fa{width:14px;color:#64748b}
  .gw-vf-unit-meta a .fa{color:#364978}
  .gw-vf-unit-foot{display:flex;gap:8px;padding:10px 13px;border-top:1px solid #edf1f6}
  .gw-vf-unit-foot .btn{flex:1;height:32px;border-radius:7px!important;font-size:12.5px!important;font-weight:600;display:inline-flex;align-items:center;justify-content:center;padding:0 8px!important;box-shadow:none!important;text-transform:none!important}
  .gw-vf-unit-foot .userinfo{background:#fff!important;border:1px solid #f0b35a!important;color:#9a5b05!important}
  .gw-vf-unit-foot .userinfo:hover{background:#fff7ea!important}
  .gw-vf-unit-foot .btn-primary{background:#364978!important;border:1px solid #364978!important;color:#fff!important}
  .gw-vf-empty{margin:0;color:#64748b}
  .gw-vf-tablewrap{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
  .gw-vf-tablewrap table{width:100%!important;min-width:760px}
  .gw-vf-tablewrap td a{color:#364978;font-weight:600}
  .gw-vf-media{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px}
  .gw-vf-media h4{margin:0 0 8px;font-size:13px;font-weight:700;color:#475569!important}
  .gw-vf-frame{position:relative;height:320px;border-radius:10px;overflow:hidden;background:#eef1f6}
  .gw-vf-frame iframe,.gw-vf-frame img{position:absolute;inset:0;width:100%;height:100%;border:0;object-fit:cover}
  .gw-vf-frame .mySlides{display:none}
  .gw-vf-slide-nav{position:absolute;top:50%;transform:translateY(-50%);width:34px;height:34px;border:0;border-radius:50%;background:rgba(15,23,42,.55);color:#fff;font-size:15px;z-index:2}
  .gw-vf-slide-nav.is-prev{left:10px}.gw-vf-slide-nav.is-next{right:10px}
  @media (max-width:991px){
    .gw-vf-hero{grid-template-columns:1fr}
    .gw-vf-hero>img{max-height:260px}
  }
  @media (max-width:767px){
    .gw-vf{padding:4px 10px 90px}
    .gw-vf-top h2{flex-basis:100%;font-size:18px}
    .gw-vf-actions{width:100%}
    .gw-vf-actions .gw-vf-btn{flex:1;justify-content:center}
    .gw-vf-body{padding:14px}
    .gw-vf-card>header{padding:12px 14px}
    .gw-vf-kpis{grid-template-columns:1fr 1fr}
    .gw-vf-facts{grid-template-columns:1fr}
    .gw-vf-facts dt,.gw-vf-facts .is-wide dt{flex-basis:42%}
    .gw-vf-units{grid-template-columns:1fr}
    .gw-vf-frame{height:240px}
  }
  @media print{
    .gw-vf{padding:0}
    .gw-vf a[href]:after{content:none!important}
    .gw-vf-unit-img{height:auto;background:none;padding:10px 13px 0}
    .gw-vf-unit-img img{display:none}
    .gw-vf-unit-img .gw-vf-status{position:static;padding:0}
    .gw-vf-hero{grid-template-columns:200px minmax(0,1fr)}
    .gw-vf-facts{grid-template-columns:1fr 1fr}
    .gw-vf-kpis{grid-template-columns:repeat(4,1fr)}
    .gw-vf-units{grid-template-columns:repeat(3,1fr)}
    .gw-vf-tablewrap{overflow:visible}
    .gw-vf-tablewrap table{min-width:0;font-size:11px}
    .gw-vf-actions,.gw-vf-unit-foot,.gw-vf-media-card,.gw-vf .dt-buttons,.gw-vf .dataTables_filter,.gw-vf .dataTables_paginate,.gw-vf .dataTables_info{display:none!important}
    .gw-vf-card{box-shadow:none}
    .gw-vf-unit{break-inside:avoid}
  }
</style>
<div id="content" class="gw-vf">
<?php if (!$row) { ?>
  <div class="gw-vf-top">
    <h2>Subdivision not found</h2>
    <div class="gw-vf-actions"><a class="gw-vf-btn" href="javascript:window.history.go(-1);"><i class="fa fa-reply"></i> Back</a></div>
  </div>
<?php } else {
  $status_map = array(
    'available' => array('Available', 'is-green'),
    'available_for_sale' => array('Available for Sale', 'is-green'),
    'available_for_rent' => array('Available for Rent', 'is-green'),
    'available_for_both' => array('Available for Sale or Rent', 'is-green'),
    'available_for_hotel' => array('Available for Hotel', 'is-green'),
    'unavailable' => array('Unavailable', 'is-red'),
    'under_maintanance' => array('Under Maintenance', 'is-orange'),
    'under_construction' => array('Under Construction', 'is-orange'),
    'booked' => array('Tenanted', 'is-blue'),
  );

  // Units with their latest contract; used by both the cards and the table.
  $units = array();
  $available = 0; $tenanted = 0;
  $today = gw_date('Y-m-d');
  $unitfields = mysql_query("SELECT
      a.uid, a.unit_no, a.unit_image, a.unit_availability, a.ssq, a.sales_price, a.unit_sale_price, a.rental_price, a.rra,
      c.contract_id, c.contreact_ref_no, c.contract_checkin, c.contract_check_out, c.c_status,
      unit_owner.o_name AS unit_owner_profile,
      contract_owner.o_name AS contract_owner_profile,
      renter.r_full_name AS tenant_profile,
      owner_biller.company_name AS owner_biller_profile,
      tenant_biller.company_name AS tenant_biller_profile
    FROM tbl_add_unit AS a
    LEFT JOIN tbl_contract AS c ON c.contract_id = (
      SELECT c2.contract_id FROM tbl_contract AS c2
      WHERE c2.contract_entity_id = a.uid
      ORDER BY c2.contract_checkin DESC, c2.contract_id DESC LIMIT 1
    )
    LEFT JOIN tbl_add_owner AS unit_owner ON unit_owner.ownid = a.unit_owner_id
    LEFT JOIN tbl_add_owner AS contract_owner ON c.contract_current_o_or_r_type = '2' AND contract_owner.ownid = c.contract_current_renter_or_owner
    LEFT JOIN tbl_add_rent AS renter ON c.contract_current_o_or_r_type = '4' AND renter.rid = c.contract_current_renter_or_owner
    LEFT JOIN biller_profiles AS owner_biller ON owner_biller.biller_profile_id = a.owner_biller_profile_id
    LEFT JOIN biller_profiles AS tenant_biller ON tenant_biller.biller_profile_id = a.tenant_biller_profile_id
    WHERE a.building_floor_id = $ridd
    ORDER BY a.unit_no, a.uid", $link);
  while ($unitfields && ($u = mysql_fetch_assoc($unitfields))) {
    $is_current_contract = $u['contract_id'] && $u['c_status'] != '3' && gw_rel($u['contract_checkin'], '<=', $today) && gw_rel($u['contract_check_out'], '>=', $today);
    $key = $is_current_contract ? 'booked' : (string)$u['unit_availability'];
    $u['status'] = isset($status_map[$key]) ? $status_map[$key] : array('—', '');
    if ($key === 'booked') $tenanted++;
    elseif (strpos($key, 'available') === 0) $available++;
    // Same price source as unit/unitlist.php.
    $u['sale_text'] = gw_vf_price((string)$u['sales_price'] !== '' ? $u['sales_price'] : $u['unit_sale_price']);
    $u['rent_text'] = gw_vf_price((string)$u['rental_price'] !== '' ? $u['rental_price'] : $u['rra']);
    $u['owner_text'] = $u['owner_biller_profile'] ? $u['owner_biller_profile'] : ($u['contract_owner_profile'] ? $u['contract_owner_profile'] : $u['unit_owner_profile']);
    $u['tenant_text'] = $u['tenant_biller_profile'] ? $u['tenant_biller_profile'] : $u['tenant_profile'];
    $units[] = $u;
  }
  $total = gw_count($units);

  $upload_dir = __DIR__ . '/../img/upload/';
  $floor_image = (string)$row['floor_image'];
  if ($floor_image === '' || !is_file($upload_dir . $floor_image)) $floor_image = 'defaultbakfloor.jpg';
  $can_check = gw_in_array((string)$_SESSION['login_type'], array('1', '3', '4', '5'), true);

  $gallery = array();
  $imgresult = mysql_query("SELECT imgpath FROM tbl_image_uploads WHERE img_type_id = $ridd AND type = 'floor' AND status = 1", $link);
  while ($imgresult && ($img = mysql_fetch_assoc($imgresult))) {
    // Skip photos whose file is missing so no broken image is shown.
    if ((string)$img['imgpath'] !== '' && is_file(__DIR__ . '/../uploads/floor/' . basename($img['imgpath']))) $gallery[] = basename($img['imgpath']);
  }
  $youtube = gw_trim((string)$row['youtubelink']);
  if (preg_match('~(?:youtu\.be/|[?&]v=|/embed/|/shorts/)([\w-]+)~', $youtube, $m)) $youtube = $m[1];
  $address = gw_trim((string)$row['address']);
  $place = gw_trim($row['city'] . ', ' . $row['country'], ', ');
?>
  <div class="gw-vf-top">
    <h2><?php echo gw_vf_e($row['floor_no'], 'Subdivision'); ?>
      <small><?php echo gw_vf_e($row['building_name']); ?><?php echo $address !== '' ? ' · ' . gw_vf_e($address) : ''; ?></small></h2>
    <div class="gw-vf-actions">
      <a class="gw-vf-btn" href="javascript:window.history.go(-1);" title="<?php echo gw_vf_e($_data['back_text'], ''); ?>"><i class="fa fa-reply"></i> Back</a>
      <button type="button" class="gw-vf-btn is-primary" onclick="window.print()" title="To get a PDF, choose Save as PDF in the print window"><i class="fa fa-print"></i> Print / Save PDF</button>
    </div>
  </div>

  <section class="gw-vf-card">
    <header><h3><i class="fa fa-building-o"></i>Subdivision Details</h3></header>
    <div class="gw-vf-body gw-vf-hero">
      <img src="<?php echo WEB_URL . 'img/upload/' . rawurlencode($floor_image); ?>" alt="<?php echo gw_vf_e($row['floor_no'], ''); ?>">
      <div>
        <div class="gw-vf-kpis">
          <div><b><?php echo $total; ?></b><span>Total units</span></div>
          <div><b><?php echo $available; ?></b><span>Available</span></div>
          <div><b><?php echo $tenanted; ?></b><span>Tenanted</span></div>
          <div><b><?php echo $total - $available - $tenanted; ?></b><span>Not available</span></div>
        </div>
        <dl class="gw-vf-facts">
          <div><dt>Building Name</dt><dd><a href="<?php echo WEB_URL . 'building/viewbuilding.php?id=' . (int)$row['building_id']; ?>"><?php echo gw_vf_e($row['building_name']); ?></a></dd></div>
          <div><dt>Subdivision Name</dt><dd><?php echo gw_vf_e($row['floor_no']); ?></dd></div>
          <div><dt>Rent Price</dt><dd><?php echo gw_vf_e(gw_vf_price($row['price'])); ?></dd></div>
          <div><dt>Sale Price</dt><dd><?php echo gw_vf_e(gw_vf_price($row['floor_sale_price'])); ?></dd></div>
          <div><dt>Square Meter</dt><dd><?php echo gw_vf_e($row['sqft']); ?></dd></div>
          <div><dt>Location</dt><dd><?php echo gw_vf_e($place); ?></dd></div>
          <div class="is-wide"><dt>Specification</dt><dd><?php echo nl2br(gw_vf_e($row['specification'])); ?></dd></div>
        </dl>
      </div>
    </div>
  </section>

  <section class="gw-vf-card">
    <header><h3><i class="fa fa-home"></i>Units <span class="gw-vf-count"><?php echo $total; ?></span></h3></header>
    <div class="gw-vf-body">
      <?php if (!$units) { ?>
        <p class="gw-vf-empty">No units added to this subdivision yet.</p>
      <?php } else { ?>
      <div class="gw-vf-units">
        <?php foreach ($units as $u) {
          $img = (string)$u['unit_image'];
          if ($img === '' || !is_file($upload_dir . $img)) $img = 'defaultbakunit.jpg'; ?>
          <article class="gw-vf-unit">
            <div class="gw-vf-unit-img">
              <img src="<?php echo WEB_URL . 'img/upload/' . rawurlencode($img); ?>" alt="" loading="lazy">
              <span class="gw-vf-status <?php echo $u['status'][1]; ?>"><?php echo $u['status'][0]; ?></span>
            </div>
            <div class="gw-vf-unit-body">
              <h4><?php echo gw_vf_e($u['unit_no']); ?></h4>
              <div class="gw-vf-unit-meta">
                <div><span id="<?php echo gw_vf_e($address, ''); ?>" data-toggle="modal" class="mapshow" data-target="#detform"><a href="#" title="Show on map" aria-label="Show on map"><i class="fa fa-map-marker"></i></a></span> <?php echo gw_vf_e($place); ?></div>
                <?php if (gw_trim((string)$u['ssq']) !== '') { ?><div><i class="fa fa-arrows-alt"></i> <?php echo gw_vf_e($u['ssq']); ?> m²</div><?php } ?>
                <?php if ($u['sale_text'] !== '') { ?><div><i class="fa fa-tag"></i> Sale <?php echo $u['sale_text']; ?></div><?php } ?>
                <?php if ($u['rent_text'] !== '') { ?><div><i class="fa fa-tag"></i> Rent <?php echo $u['rent_text']; ?></div><?php } ?>
              </div>
            </div>
            <div class="gw-vf-unit-foot">
              <?php if ($can_check) { ?>
                <a href="#" id="butinfo_<?php echo (int)$u['uid']; ?>_unit" data-toggle="modal" role="button" class="btn btn-warning userinfo" data-target="#detform">Check Now</a>
              <?php } ?>
              <a class="btn btn-primary" href="<?php echo WEB_URL . 'unit/viewunit.php?id=' . (int)$u['uid']; ?>">Details</a>
            </div>
          </article>
        <?php } ?>
      </div>
      <?php } ?>
    </div>
  </section>

  <?php if ($units) { ?>
  <section class="gw-vf-card">
    <header><h3><i class="fa fa-file-text-o"></i>Owners, Tenants &amp; Contracts</h3></header>
    <div class="gw-vf-body">
      <div class="gw-vf-tablewrap">
        <table class="table table-striped" id="gwVfUnitTable">
          <thead>
            <tr>
              <th>SL No</th>
              <th id="sort_unit">Unit No</th>
              <th>Owner Profile</th>
              <th>Tenant Profile</th>
              <th>Contract No</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($units as $i => $u) { ?>
            <tr>
              <td><?php echo $i + 1; ?></td>
              <td><a target="_blank" href="<?php echo WEB_URL . 'unit/viewunit.php?id=' . (int)$u['uid']; ?>"><?php echo gw_vf_e($u['unit_no']); ?></a></td>
              <td><?php echo gw_vf_e($u['owner_text'], '-'); ?></td>
              <td><?php echo gw_vf_e($u['tenant_text'], '-'); ?></td>
              <td><?php if ($u['contract_id']) { ?><a target="_blank" href="<?php echo WEB_URL . 'contract/view_contract.php?eid=' . (int)$u['contract_id']; ?>"><?php echo gw_vf_e($u['contreact_ref_no'], 'View contract'); ?></a><?php } else { echo '-'; } ?></td>
              <td><span class="gw-vf-status <?php echo $u['status'][1]; ?>"><?php echo $u['status'][0]; ?></span></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
  <?php } ?>

  <?php if ($gallery || $youtube !== '' || $address !== '') { ?>
  <section class="gw-vf-card gw-vf-media-card">
    <header><h3><i class="fa fa-picture-o"></i><?php echo $gallery || $youtube !== '' ? 'Photos, Video &amp; Location' : 'Location'; ?></h3></header>
    <div class="gw-vf-body gw-vf-media">
      <?php if ($gallery) { ?>
        <div><h4>Photos (<?php echo gw_count($gallery); ?>)</h4>
          <div class="gw-vf-frame">
            <?php foreach ($gallery as $path) { ?><img class="mySlides" src="../uploads/floor/<?php echo rawurlencode($path); ?>" alt=""><?php } ?>
            <?php if (gw_count($gallery) > 1) { ?>
              <button type="button" class="gw-vf-slide-nav is-prev" onclick="plusDivs(-1)" aria-label="Previous photo">&#10094;</button>
              <button type="button" class="gw-vf-slide-nav is-next" onclick="plusDivs(1)" aria-label="Next photo">&#10095;</button>
            <?php } ?>
          </div>
        </div>
      <?php } ?>
      <?php if ($youtube !== '') { ?>
        <div><h4>Video</h4>
          <div class="gw-vf-frame"><iframe src="https://www.youtube.com/embed/<?php echo rawurlencode($youtube); ?>" loading="lazy" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Subdivision video"></iframe></div>
        </div>
      <?php } ?>
      <?php if ($address !== '') { ?>
        <div><?php if ($gallery || $youtube !== '') { ?><h4>Location</h4><?php } ?>
          <div class="gw-vf-frame"><iframe src="https://maps.google.com/maps?q=<?php echo rawurlencode($address); ?>&amp;output=embed" loading="lazy" title="Subdivision location"></iframe></div>
        </div>
      <?php } ?>
    </div>
  </section>
  <?php } ?>
<?php } ?>
</div>
<div class="clearfix"></div>

<script type="text/javascript">
// Photo slideshow
var slideIndex = 1;
function plusDivs(n) { showDivs(slideIndex += n); }
function showDivs(n) {
  var x = document.getElementsByClassName("mySlides");
  if (!x.length) return;
  if (n > x.length) { slideIndex = 1; }
  if (n < 1) { slideIndex = x.length; }
  for (var i = 0; i < x.length; i++) x[i].style.display = "none";
  x[slideIndex - 1].style.display = "block";
}
showDivs(slideIndex);

var gwVfTable = $('#gwVfUnitTable').DataTable({
  dom: 'Bfrtip',
  buttons: ['csv', 'excel', 'pdf', 'print'],
  order: [[0, 'asc']],
  select: true
});
// Print every unit, not only the current table page.
if ($("#gwVfUnitTable").length) {
  window.addEventListener("beforeprint", function () { gwVfTable.page.len(-1).draw(); });
  window.addEventListener("afterprint", function () { gwVfTable.page.len(10).draw(); });
}
</script>

<?php include('../footer.php'); ?>

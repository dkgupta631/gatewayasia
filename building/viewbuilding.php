<?php require_once __DIR__ . '/../php_compat.php';
/* Complex details (building/viewbuilding.php). Layout rebuilt 2026-12-16 so it reads well on phones:
 * cards for details / owner / subdivisions / media / units; same data, filters and actions as before. */

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complex'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    if(gw_num($accs_row['view']) != 1) {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

if (!function_exists('gw_vb_e')) {
  function gw_vb_e($value, $empty = '—') {
    $value = gw_trim((string)$value);
    return $value === '' ? $empty : gw_htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
  }
}

$ridd = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysql_query("SELECT a.*,b.xyear,c.name,d.branch_name,e.* FROM tbl_add_building_info AS a LEFT JOIN tbl_add_year_setup AS b ON a.building_make_year = b.y_id LEFT JOIN tbl_add_admin AS c ON a.ownername = c.aid LEFT JOIN tblbranch AS d ON a.branch_id = d.branch_id LEFT JOIN tbl_complex_category AS e ON a.buildin_subcat_id = e.complex_cat_id where a.bldid=$ridd", $link);
$row = $result ? mysql_fetch_array($result) : false;
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
<style>
  .gw-vb{padding:6px 0 30px;color:#1e293b}
  .gw-vb *{box-sizing:border-box}
  .gw-vb h2,.gw-vb h3,.gw-vb h4{background:none!important;border:0!important;box-shadow:none!important;text-shadow:none!important}
  .gw-vb h3,.gw-vb h4{padding:0!important;color:#1e2a4a!important}
  .gw-vb-media h4{color:#475569!important}
  .gw-vb-top{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:6px 0 16px}
  .gw-vb-top h2{flex:1;min-width:0;margin:0;font-size:21px;font-weight:700;color:#1e2a4a;line-height:1.25;word-break:break-word}
  .gw-vb-top h2 small{display:block;margin-top:3px;font-size:12.5px;font-weight:500;color:#64748b}
  .gw-vb-actions{display:flex;gap:8px;flex-wrap:wrap}
  .gw-vb-btn{display:inline-flex;align-items:center;gap:6px;height:34px;padding:0 13px;border-radius:7px;border:1px solid #cfd8e6;background:#fff;color:#364978!important;font-size:13px;font-weight:600;text-decoration:none!important;cursor:pointer;line-height:1}
  .gw-vb-btn:hover{background:#f3f6fb}
  .gw-vb-btn.is-primary{background:#364978;border-color:#364978;color:#fff!important}
  .gw-vb-btn.is-primary:hover{background:#2b3c66}
  .gw-vb-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 1px 3px rgba(15,23,42,.05);margin-bottom:18px;overflow:hidden}
  .gw-vb-card>header{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:14px 18px;border-bottom:1px solid #edf1f6}
  .gw-vb-card>header h3{flex:1;margin:0;font-size:15.5px;font-weight:700;color:#1e2a4a}
  .gw-vb-card>header h3 .fa{color:#364978;margin-right:6px}
  .gw-vb-card>header .gw-vb-count{font-size:12px;font-weight:700;color:#364978;background:#e6ecf6;border-radius:10px;padding:2px 9px;margin-left:6px}
  .gw-vb-body{padding:18px}
  .gw-vb-hero{display:grid;grid-template-columns:300px minmax(0,1fr);gap:22px;align-items:start}
  .gw-vb-hero img{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:10px;background:#eef1f6;display:block}
  .gw-vb-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 26px;margin:0}
  .gw-vb-facts>div{display:flex;gap:12px;padding:9px 0;border-bottom:1px dashed #e5ebf3;min-width:0}
  .gw-vb-facts dt{flex:0 0 46%;font-size:12.5px;font-weight:600;color:#64748b}
  .gw-vb-facts dd{flex:1;min-width:0;margin:0;font-size:13.5px;font-weight:600;color:#1e293b;word-break:break-word}
  .gw-vb-facts .is-wide{grid-column:1/-1}
  .gw-vb-facts .is-wide dt{flex-basis:22%}
  .gw-vb-tools{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
  .gw-vb-tools input{flex:1;min-width:180px;height:36px;border:1px solid #cfd8e6;border-radius:7px;padding:0 12px;font-size:13px}
  .gw-vb-subs{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:14px}
  .gw-vb-sub{display:flex;flex-direction:column;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;background:#fff}
  .gw-vb-sub[hidden]{display:none}
  .gw-vb-sub-img{position:relative;height:120px;background:#eef1f6}
  .gw-vb-sub-img img{width:100%;height:100%;object-fit:cover;display:block}
  .gw-vb-sub-img .gw-vb-status{position:absolute;top:8px;right:8px}
  .gw-vb-status{display:inline-block;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.03em;border-radius:10px;padding:2px 8px;background:#e2e8f0;color:#334155}
  .gw-vb-status.is-green{background:#dcf3e4;color:#1f6b3a}
  .gw-vb-status.is-red{background:#fde2e2;color:#a11d1d}
  .gw-vb-status.is-orange{background:#fdecd2;color:#8a4b06}
  .gw-vb-sub-body{flex:1;padding:12px 13px}
  .gw-vb-sub-body h4{margin:0 0 8px;font-size:14.5px;font-weight:700;color:#1e2a4a;word-break:break-word}
  .gw-vb-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:9px}
  .gw-vb-stats div{background:#f6f8fb;border-radius:7px;padding:6px 4px;text-align:center}
  .gw-vb-stats b{display:block;font-size:15px;color:#1e2a4a}
  .gw-vb-stats span{font-size:10.5px;color:#64748b}
  .gw-vb-sub-meta{font-size:12px;color:#475569;line-height:1.6}
  .gw-vb-sub-meta .fa{width:14px;color:#94a3b8}
  .gw-vb-sub-meta a{color:#364978}
  .gw-vb-sub-foot{display:flex;gap:8px;padding:10px 13px;border-top:1px solid #edf1f6}
  .gw-vb-sub-foot>*{flex:1;justify-content:center}
  .gw-vb-sub-foot .btn{height:32px;border-radius:7px!important;font-size:12.5px!important;font-weight:600;display:inline-flex;align-items:center;justify-content:center;padding:0 8px!important;box-shadow:none!important;text-transform:none!important}
  .gw-vb-sub-foot .userinfo{background:#fff!important;border:1px solid #f0b35a!important;color:#9a5b05!important}
  .gw-vb-sub-foot .userinfo:hover{background:#fff7ea!important}
  .gw-vb-sub-foot .btn-primary{background:#364978!important;border:1px solid #364978!important;color:#fff!important}
  .gw-vb-more{display:flex;justify-content:center;margin-top:16px}
  .gw-vb-empty{margin:0;color:#94a3b8;font-style:italic}
  .gw-vb-media{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px}
  .gw-vb-media h4{margin:0 0 8px;font-size:13px;font-weight:700;color:#475569}
  .gw-vb-frame{position:relative;aspect-ratio:16/10;border-radius:10px;overflow:hidden;background:#eef1f6}
  .gw-vb-frame iframe,.gw-vb-frame img{position:absolute;inset:0;width:100%;height:100%;border:0;object-fit:cover}
  .gw-vb-frame .mySlides{display:none}
  .gw-vb-slide-nav{position:absolute;top:50%;transform:translateY(-50%);width:34px;height:34px;border:0;border-radius:50%;background:rgba(15,23,42,.55);color:#fff;font-size:15px;z-index:2}
  .gw-vb-slide-nav.is-prev{left:10px}.gw-vb-slide-nav.is-next{right:10px}
  .gw-vb-filter{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;align-items:center;margin-bottom:14px}
  .gw-vb-filter select{width:100%;height:36px;border:1px solid #cfd8e6;border-radius:7px;padding:0 10px;font-size:13px;background:#fff}
  .gw-vb-filter label{display:flex;align-items:center;gap:7px;margin:0;font-size:13px;font-weight:600;color:#334155;height:36px;padding:0 12px;border:1px solid #e2e8f0;border-radius:7px;cursor:pointer}
  .gw-vb-filter label input{margin:0}
  .gw-vb-tablewrap{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
  .gw-vb-tablewrap table{width:100%!important;min-width:980px}
  .gw-vb-tablewrap .btn{white-space:nowrap}
  @media (max-width:991px){
    .gw-vb-hero{grid-template-columns:1fr}
    .gw-vb-hero img{max-height:260px}
  }
  @media (max-width:767px){
    .gw-vb{padding:4px 10px 90px}
    .gw-vb-sub{display:grid;grid-template-columns:96px minmax(0,1fr);grid-template-rows:auto auto;align-content:start}
    .gw-vb-sub[hidden]{display:none}
    .gw-vb-sub-img{grid-row:1;height:auto;min-height:96px}
    .gw-vb-sub-img .gw-vb-status{top:auto;bottom:6px;left:6px;right:6px;text-align:center;font-size:9.5px;padding:2px 4px}
    .gw-vb-sub-body{padding:10px 11px}
    .gw-vb-sub-body h4{font-size:14px;margin-bottom:6px}
    .gw-vb-stats{margin-bottom:6px}
    .gw-vb-stats div{padding:4px 2px}
    .gw-vb-stats b{font-size:13.5px}
    .gw-vb-sub-foot{grid-column:1/-1;padding:8px 11px}
    .gw-vb-top h2{font-size:18px}
    .gw-vb-actions{width:100%}
    .gw-vb-actions .gw-vb-btn{flex:1;justify-content:center}
    .gw-vb-body{padding:14px}
    .gw-vb-card>header{padding:12px 14px}
    .gw-vb-facts{grid-template-columns:1fr}
    .gw-vb-facts .is-wide dt,.gw-vb-facts dt{flex-basis:44%}
    .gw-vb-filter{grid-template-columns:1fr 1fr}
    .gw-vb-filter select{grid-column:1/-1}
    .gw-vb-subs{grid-template-columns:1fr}
  }
  @media print{
    .gw-vb-actions,.gw-vb-tools,.gw-vb-more,.gw-vb-sub-foot,.gw-vb-filter,.gw-vb-media{display:none!important}
    .gw-vb-sub[hidden]{display:flex!important}
    .gw-vb-card{break-inside:avoid;box-shadow:none}
  }
</style>
<div id="content" class="gw-vb">
<?php if (!$row) { ?>
  <div class="gw-vb-top">
    <h2>Complex not found</h2>
    <div class="gw-vb-actions"><a class="gw-vb-btn" href="javascript:window.history.go(-1);"><i class="fa fa-reply"></i> <?php echo $_data['back_text']; ?></a></div>
  </div>
<?php } else {
  $image_building = WEB_URL . 'img/no_image.jpg';
  if ($row['building_image'] != '') $image_building = WEB_URL . 'img/upload/' . rawurlencode($row['building_image']);

  $money = function ($min, $max) {
    $min = (string)$min === '' ? '0' : $min; $max = (string)$max === '' ? '0' : $max;
    return '$' . gw_vb_e($min) . ' – $' . gw_vb_e($max);
  };
  $facts = array(
    'Main Category' => $row['complex_main_cat'],
    'Sub Category' => $row['complex_cat_name'],
    'Make Year' => $row['xyear'],
    'Total Square Meter' => $row['totalsqft'],
    'Total Subdivision' => $row['totalfloor'],
    'Booking Type' => $row['building_booking_type'],
    'City' => $row['city'],
    'State' => $row['state'],
    'Country' => $row['country'],
    'Pincode' => $row['pincode'],
  );

  // Subdivisions with their unit counts (one query instead of one per subdivision).
  $subdivisions = array();
  $floorarray = mysql_query("SELECT bf.*, f.floor_no, bi.city, bi.country, bi.address, bi.unitsaleprice, bi.unitsale_max, bi.unitrentprice, bi.unitrent_max,
      COUNT(u.uid) AS countunit,
      COUNT(CASE WHEN u.unit_availability IN ('available_for_rent','available_for_both') THEN 1 END) AS availunitrentcount,
      COUNT(CASE WHEN u.unit_availability IN ('available_for_sale','available_for_both') THEN 1 END) AS availsaleunitcount
    FROM tbl_building_floor bf
    LEFT JOIN tbl_add_building_info bi ON bi.bldid = bf.building_id
    LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id
    LEFT JOIN tbl_add_unit u ON u.building_floor_id = bf.building_floor_id
    WHERE bf.building_id = $ridd
    GROUP BY bf.building_floor_id
    ORDER BY bf.building_floor_id", $link);
  while ($floorarray && ($sub = mysql_fetch_assoc($floorarray))) $subdivisions[] = $sub;
  $can_check = gw_in_array((string)$_SESSION['login_type'], array('1', '3', '4', '5'), true);
  $status_map = array(
    'available_for_sale' => array('Available', 'is-green'), 'available_for_rent' => array('Available', 'is-green'),
    'available_for_both' => array('Available', 'is-green'), 'available' => array('Available', 'is-green'),
    'unavailable' => array('Unavailable', 'is-red'), 'under_maintanance' => array('Maintenance', 'is-orange'),
    'under_construction' => array('Under construction', 'is-orange'), 'booked' => array('Tenanted', 'is-orange'),
  );

  $gallery = array();
  $imgresult = mysql_query("SELECT imgpath FROM tbl_image_uploads where img_type_id=$ridd AND type='complex' AND status = 1", $link);
  while ($imgresult && ($img = mysql_fetch_assoc($imgresult))) {
    // Skip photos whose file is missing so no broken image is shown.
    if ($img['imgpath'] !== '' && is_file(__DIR__ . '/../uploads/complex/' . basename($img['imgpath']))) $gallery[] = basename($img['imgpath']);
  }
  $youtube = gw_trim((string)$row['youtubelink']);
  $address = gw_trim((string)$row['address']);
?>
  <div class="gw-vb-top">
    <h2><?php echo gw_vb_e($row['name'] !== '' && isset($row['name']) ? $row['name'] : 'Complex'); ?>
      <small><i class="fa fa-map-marker"></i> <?php echo gw_vb_e($address); ?><?php echo gw_trim((string)$row['landmark']) !== '' ? ' · ' . gw_vb_e($row['landmark']) : ''; ?></small></h2>
    <div class="gw-vb-actions">
      <a class="gw-vb-btn" href="javascript:window.history.go(-1);" title="<?php echo gw_vb_e($_data['back_text']); ?>"><i class="fa fa-reply"></i> Back</a>
      <button type="button" class="gw-vb-btn" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
      <button type="button" class="gw-vb-btn is-primary" id="cmd"><i class="fa fa-file-pdf-o"></i> PDF</button>
      <div id="editor" hidden></div>
    </div>
  </div>

  <section class="gw-vb-card">
    <header><h3><i class="fa fa-building-o"></i>Complex Details</h3></header>
    <div class="gw-vb-body gw-vb-hero">
      <img src="<?php echo gw_vb_e($image_building); ?>" alt="<?php echo gw_vb_e($row['name']); ?>" id="output">
      <dl class="gw-vb-facts">
        <?php foreach ($facts as $label => $value) { ?>
          <div><dt><?php echo $label; ?></dt><dd><?php echo gw_vb_e($value); ?></dd></div>
        <?php } ?>
        <div><dt>Price Range for Sale</dt><dd><?php echo $money($row['unitsaleprice'], $row['unitsale_max']); ?></dd></div>
        <div><dt>Price Range for Rent</dt><dd><?php echo $money($row['unitrentprice'], $row['unitrent_max']); ?></dd></div>
        <div class="is-wide"><dt>Specification</dt><dd><?php echo gw_vb_e($row['specification']); ?></dd></div>
        <div class="is-wide"><dt>Note</dt><dd><?php echo gw_vb_e($row['note']); ?></dd></div>
      </dl>
    </div>
  </section>

  <section class="gw-vb-card">
    <header><h3><i class="fa fa-user"></i>Owner / Developer</h3></header>
    <div class="gw-vb-body">
      <dl class="gw-vb-facts">
        <div><dt>Developer Name</dt><dd><?php echo gw_vb_e($row['name']); ?></dd></div>
        <div><dt>Security Guard</dt><dd><?php echo gw_vb_e($row['security_guard_mobile']); ?></dd></div>
        <div><dt>Secretary Name</dt><dd><?php echo gw_vb_e($row['secretaryname']); ?></dd></div>
        <div><dt>Secretary Contact</dt><dd><?php echo gw_vb_e($row['secrataty_mobile']); ?></dd></div>
        <div><dt>Moderator Name</dt><dd><?php echo gw_vb_e($row['moderatorname']); ?></dd></div>
        <div><dt>Moderator Contact</dt><dd><?php echo gw_vb_e($row['moderator_mobile']); ?></dd></div>
      </dl>
    </div>
  </section>

  <section class="gw-vb-card" id="gwVbSubs">
    <header><h3><i class="fa fa-th-large"></i>Subdivisions <span class="gw-vb-count"><?php echo gw_count($subdivisions); ?></span></h3></header>
    <div class="gw-vb-body">
      <?php if (!$subdivisions) { ?>
        <p class="gw-vb-empty">No subdivisions added yet.</p>
      <?php } else { ?>
        <?php if (gw_count($subdivisions) > 12) { ?>
          <div class="gw-vb-tools"><input type="search" id="gwVbSubSearch" placeholder="Search subdivision…" aria-label="Search subdivision"></div>
        <?php } ?>
        <div class="gw-vb-subs">
          <?php foreach ($subdivisions as $i => $sub) {
            $img = $sub['floor_image'] != null && $sub['floor_image'] !== '' ? $sub['floor_image'] : 'defaultbakfloor.jpg';
            $status = isset($status_map[$sub['floor_availability']]) ? $status_map[$sub['floor_availability']] : null; ?>
            <article class="gw-vb-sub" data-name="<?php echo gw_vb_e(strtolower($sub['floor_no']), ''); ?>"<?php echo gw_num($i) >= 12 ? ' hidden data-more="1"' : ''; ?>>
              <div class="gw-vb-sub-img">
                <img src="<?php echo WEB_URL . 'img/upload/' . rawurlencode($img); ?>" alt="" loading="lazy">
                <?php if ($status) { ?><span class="gw-vb-status <?php echo $status[1]; ?>"><?php echo $status[0]; ?></span><?php } ?>
              </div>
              <div class="gw-vb-sub-body">
                <h4><?php echo gw_vb_e($sub['floor_no']); ?></h4>
                <div class="gw-vb-stats">
                  <div><b><?php echo (int)$sub['countunit']; ?></b><span>Units</span></div>
                  <div><b><?php echo (int)$sub['availsaleunitcount']; ?></b><span>For sale</span></div>
                  <div><b><?php echo (int)$sub['availunitrentcount']; ?></b><span>For rent</span></div>
                </div>
                <div class="gw-vb-sub-meta">
                  <div><i class="fa fa-usd"></i> Sale <?php echo $money($sub['unitsaleprice'], $sub['unitsale_max']); ?></div>
                  <div><i class="fa fa-usd"></i> Rent <?php echo $money($sub['unitrentprice'], $sub['unitrent_max']); ?></div>
                  <div><span id="<?php echo gw_vb_e($sub['address'], ''); ?>" data-toggle="modal" class="mapshow" data-target="#detform"><a href="#"><i class="fa fa-map-marker"></i></a></span> <?php echo gw_vb_e(gw_trim($sub['city'] . ', ' . $sub['country'], ', ')); ?></div>
                </div>
              </div>
              <div class="gw-vb-sub-foot">
                <?php if ($can_check) { ?>
                  <a href="#" id="butinfo_<?php echo (int)$sub['building_floor_id']; ?>_floor" data-toggle="modal" role="button" class="btn btn-warning userinfo" data-target="#detform">Check Now</a>
                <?php } ?>
                <a class="btn btn-primary" href="<?php echo WEB_URL . 'building/viewbuilding_floor.php?id=' . (int)$sub['building_floor_id']; ?>">Details</a>
              </div>
            </article>
          <?php } ?>
        </div>
        <p class="gw-vb-empty" id="gwVbSubNone" hidden>No subdivision matches your search.</p>
        <?php if (gw_count($subdivisions) > 12) { ?>
          <div class="gw-vb-more"><button type="button" class="gw-vb-btn" id="gwVbSubMore">Show all <?php echo gw_count($subdivisions); ?> subdivisions</button></div>
        <?php } ?>
      <?php } ?>
    </div>
  </section>

  <?php if ($gallery || $youtube !== '' || $address !== '') { ?>
  <section class="gw-vb-card">
    <header><h3><i class="fa fa-picture-o"></i>Photos, Video &amp; Location</h3></header>
    <div class="gw-vb-body gw-vb-media">
      <?php if ($gallery) { ?>
        <div><h4>Photos (<?php echo gw_count($gallery); ?>)</h4>
          <div class="gw-vb-frame">
            <?php foreach ($gallery as $path) { ?><img class="mySlides" src="../uploads/complex/<?php echo gw_vb_e($path, ''); ?>" alt="" loading="lazy"><?php } ?>
            <?php if (gw_count($gallery) > 1) { ?>
              <button type="button" class="gw-vb-slide-nav is-prev" onclick="plusDivs(-1)" aria-label="Previous photo">&#10094;</button>
              <button type="button" class="gw-vb-slide-nav is-next" onclick="plusDivs(1)" aria-label="Next photo">&#10095;</button>
            <?php } ?>
          </div>
        </div>
      <?php } ?>
      <?php if ($youtube !== '') { ?>
        <div><h4>Video</h4>
          <div class="gw-vb-frame"><iframe src="https://www.youtube.com/embed/<?php echo rawurlencode($youtube); ?>" loading="lazy" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Complex video"></iframe></div>
        </div>
      <?php } ?>
      <?php if ($address !== '') { ?>
        <div><h4>Location</h4>
          <div class="gw-vb-frame"><iframe src="https://maps.google.com/maps?q=<?php echo rawurlencode($address); ?>&amp;output=embed" loading="lazy" title="Complex location"></iframe></div>
        </div>
      <?php } ?>
    </div>
  </section>
  <?php } ?>

  <?php
  $unit_query = "SELECT
    a.*, b.*, c.*, d.*,
    con.contract_id, con.contreact_ref_no, con.contract_checkin, con.contract_check_out, con.c_status,
    unit_owner.o_name AS unit_owner_profile,
    contract_owner.o_name AS contract_owner_profile,
    renter.r_full_name AS tenant_profile,
    deal.call_checklist_id, deal.added_date AS deal_added_date, deal.direct_lead
    FROM tbl_add_unit AS a
    INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id
    INNER JOIN tbl_add_building_info AS c ON b.building_id = c.bldid
    INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id
    LEFT JOIN tbl_contract AS con ON con.contract_id = (
      SELECT con2.contract_id FROM tbl_contract AS con2
      WHERE con2.contract_entity_id = a.uid
      ORDER BY con2.contract_checkin DESC, con2.contract_id DESC LIMIT 1
    )
    LEFT JOIN tbl_add_owner AS unit_owner ON unit_owner.ownid = a.unit_owner_id
    LEFT JOIN tbl_add_owner AS contract_owner ON con.contract_current_o_or_r_type = '2' AND contract_owner.ownid = con.contract_current_renter_or_owner
    LEFT JOIN tbl_add_rent AS renter ON con.contract_current_o_or_r_type = '4' AND renter.rid = con.contract_current_renter_or_owner
    LEFT JOIN tbl_checklist_history AS history ON history.checlist_his_id = con.contract_booking_id
    LEFT JOIN tbl_call_checklist AS deal ON deal.call_checklist_id = history.checklist_forin_id
    WHERE c.bldid='".(int)$row['bldid']."'";
  $unitfields = mysql_query($unit_query, $link);
  $unit_rows = array(); $unit_codes = array();
  while ($unitfields && ($u = mysql_fetch_assoc($unitfields))) {
    $unit_rows[] = $u;
    if ($u['unitcode'] !== '' && $u['unitcode'] !== null) $unit_codes[$u['unitcode']] = true;
  }
  $unit_status = array(
    'available_for_sale' => 'Available for Sale', 'available_for_rent' => 'Available for Rent',
    'available_for_both' => 'Available for Sale or Rent', 'unavailable' => 'Unavailable',
    'under_maintanance' => 'Under Maintenance', 'under_construction' => 'Under Construction', 'booked' => 'Tenanted',
  );
  ?>
  <section class="gw-vb-card">
    <header><h3><i class="fa fa-home"></i>Units <span class="gw-vb-count"><?php echo gw_count($unit_rows); ?></span></h3></header>
    <div class="gw-vb-body">
      <div class="gw-vb-filter">
        <input type="hidden" name="tbuilding1" id="tbuilding1" value="<?php echo (int)$row['bldid']; ?>">
        <select id="txtunittype1" name="txtunittype1" aria-label="Unit type">
          <option value="0">All unit types</option>
          <option value="rent">Rent</option>
          <option value="sale">Sale</option>
          <option value="both">Both sale or rent</option>
        </select>
        <select id="txtunitcode1" name="txtunitcode1" aria-label="Unit code">
          <option value="0">All unit codes</option>
          <?php foreach (gw_array_keys($unit_codes) as $code) { ?>
            <option value="<?php echo gw_vb_e($code, ''); ?>"><?php echo gw_vb_e($code); ?></option>
          <?php } ?>
        </select>
        <label><input type="radio" name="rdtype" value="owner"> Owner</label>
        <label><input type="radio" name="rdtype" value="renter"> Renter</label>
      </div>
      <div class="gw-vb-tablewrap">
        <div id="loadunitfilter1">
          <table class="checknowunitpop table table-striped">
            <thead>
              <tr>
                <th>Sub Division</th>
                <th id="sort_unit">Units</th>
                <th>Unit Type</th>
                <th>Unit Code</th>
                <th>Owner Profile</th>
                <th>Tenant Profile</th>
                <th>Contract</th>
                <th>Deal Code</th>
                <th>Status</th>
                <th>Check CRM</th>
                <th>Unit History</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($unit_rows as $rowsfds) { ?>
              <tr>
                <td><a target="_blank" href="<?php echo WEB_URL.'building/viewbuilding_floor.php?id='.(int)$rowsfds['building_floor_id']; ?>"><?php echo gw_vb_e($rowsfds['floor_no']); ?></a></td>
                <td><a target="_blank" href="<?php echo WEB_URL.'unit/viewunit.php?id='.(int)$rowsfds['uid']; ?>"><?php echo gw_vb_e($rowsfds['unit_no']); ?></a></td>
                <td><?php echo gw_vb_e($rowsfds['unit_booking_type']); ?></td>
                <td><?php echo gw_vb_e($rowsfds['unitcode']); ?></td>
                <td><?php echo gw_vb_e($rowsfds['contract_owner_profile'] ? $rowsfds['contract_owner_profile'] : $rowsfds['unit_owner_profile'], '-'); ?></td>
                <td><?php echo gw_vb_e($rowsfds['tenant_profile'], '-'); ?></td>
                <td><?php if($rowsfds['contract_id']) { ?><a target="_blank" href="<?php echo WEB_URL.'contract/view_contract.php?eid='.(int)$rowsfds['contract_id']; ?>"><?php echo gw_htmlspecialchars($rowsfds['contreact_ref_no'] ? $rowsfds['contreact_ref_no'] : ('CON/'.gw_date('Y').'/'.str_pad((int)$rowsfds['contract_id'], 3, '0', STR_PAD_LEFT))); ?></a><?php } else { echo '-'; } ?></td>
                <td><?php if($rowsfds['call_checklist_id']) { $deal_year = !empty($rowsfds['deal_added_date']) ? gw_date('Y', gw_strtotime($rowsfds['deal_added_date'])) : gw_date('Y'); $deal_prefix = (int)$rowsfds['direct_lead'] === 1 ? 'DL' : 'LD'; ?><a target="_blank" href="<?php echo WEB_URL.'booking/checklist.php?srh_show_type=Deal&dlid='.(int)$rowsfds['call_checklist_id']; ?>"><?php echo $deal_prefix.$deal_year.'/'.(int)$rowsfds['call_checklist_id']; ?></a><?php } else { echo '-'; } ?></td>
                <td><?php echo isset($unit_status[$rowsfds['unit_availability']]) ? $unit_status[$rowsfds['unit_availability']] : ''; ?></td>
                <td><a class="btn btn-primary btn-sm" href="<?php echo WEB_URL.'booking/unit_crm_details.php?id='.(int)$rowsfds['uid']; ?>">Check CRM</a></td>
                <td><a class="btn btn-primary btn-sm" href="<?php echo WEB_URL.'unit/unit_status_history.php?id='.(int)$rowsfds['uid']; ?>">History</a></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
<?php } ?>
</div>
<div class="clearfix"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/0.9.0rc1/jspdf.min.js"></script>
<script type="text/javascript">
$('#cmd').click(function () {
  if (typeof jsPDF === 'undefined') return;
  var doc = new jsPDF();
  doc.fromHTML($('#content').html(), 15, 15, { 'width': 170, 'elementHandlers': { '#editor': function () { return true; } } });
  doc.save('complex-details.pdf');
});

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

// Subdivisions: first 12 shown, "Show all" and search reveal the rest.
(function () {
  var box = document.getElementById('gwVbSubs');
  if (!box) return;
  var cards = box.querySelectorAll('.gw-vb-sub'), more = document.getElementById('gwVbSubMore'),
      search = document.getElementById('gwVbSubSearch'), none = document.getElementById('gwVbSubNone'), all = false;
  function apply() {
    var q = search ? search.value.trim().toLowerCase() : '', shown = 0;
    Array.prototype.forEach.call(cards, function (c) {
      var hit = q === '' ? (all || !c.hasAttribute('data-more')) : c.getAttribute('data-name').indexOf(q) !== -1;
      c.hidden = !hit; if (hit) shown++;
    });
    if (none) none.hidden = shown > 0;
    if (more) more.parentNode.hidden = all || q !== '';
  }
  if (more) more.addEventListener('click', function () { all = true; apply(); });
  if (search) search.addEventListener('input', apply);
})();

function gwVbLoadUnits(data) {
  $.ajax({
    type: 'POST',
    url: '<?php echo WEB_URL."ajax_checknow.php"; ?>',
    data: data,
    success: function (response) { $("#loadunitfilter1").html(response); },
    error: function () { alert('Error occured'); }
  });
}
$('#txtunittype1').change(function () {
  var unittype = $(this).val(), building = $('#tbuilding1').val();
  gwVbLoadUnits({unittype: unittype, unitcode: "0", build: building, floorid: "0", rdtype: $('input[name="rdtype"]:checked').val() || ''});
  $.ajax({
    type: 'POST',
    url: '<?php echo WEB_URL."ajax_loadunitcode.php"; ?>',
    data: {unittype: unittype, build: building},
    success: function (response) { $("#txtunitcode1").html(response); },
    error: function () { alert('Error occured'); }
  });
});
$('#txtunitcode1').change(function () {
  // Keep the selected unit type so both filters apply together.
  gwVbLoadUnits({unitcode: $(this).val(), unittype: $('#txtunittype1').val() || "0", build: $('#tbuilding1').val(), floorid: "0", rdtype: $('input[name="rdtype"]:checked').val() || ''});
});
$('input[name="rdtype"]').change(function () {
  gwVbLoadUnits({unittype: $('#txtunittype1').val(), unitcode: $('#txtunitcode1').val(), build: $('#tbuilding1').val(), floorid: '0', rdtype: $('input[name="rdtype"]:checked').val() || ''});
});
</script>
<script type="text/javascript">
  var tablelead = $('.checknowunitpop').DataTable({
    dom: 'Bfrtip',
    buttons: ['csv', 'excel', 'pdf', 'print'],
    aaSorting: [[0, 'desc']],
    select: true
  });
</script>

<?php include('../footer.php'); ?>

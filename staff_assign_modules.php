<?php require_once __DIR__ . '/php_compat.php';
include('header.php');

error_reporting(0);

if (gw_num($_SESSION['login_type']) == 15) {
    include('footer.php');
} else {

require_once __DIR__ . '/gw_staff_access.php';

if (!function_exists('gwsam_h')) {
    function gwsam_h($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

$staff_id = isset($_GET['spid']) ? (int)$_GET['spid'] : 0;
$staff = null;
if (gw_num($staff_id) > 0) {
    $staff_res = mysql_query("SELECT s.*, r.role_name FROM staff s LEFT JOIN roles r ON r.role_id = s.role_id WHERE s.staff_id = " . $staff_id . " LIMIT 1", $link);
    $staff = $staff_res ? mysql_fetch_assoc($staff_res) : null;
}

/* Staff belong to the developer that (directly or through another staff
   member) created them.  Only that developer's team, or Super Admin, may
   change their modules. */
$is_super_admin = ((int)$_SESSION['login_type'] === 5);
$session_developer = gw_session_developer_id($link);
$staff_developer = $staff ? gw_staff_owner_developer($link, $staff_id) : 0;
$can_manage = $staff && ($is_super_admin || gw_num($session_developer) <= 0 || gw_num($staff_developer) <= 0 || $session_developer === $staff_developer);

$module_developer = gw_num($staff_developer) > 0 ? $staff_developer : $session_developer;
$available_modules = gw_staff_available_modules($link, $module_developer);
$catalog = gw_staff_module_catalog();

if ($_SERVER["REQUEST_METHOD"] == "POST" && $staff && $can_manage) {
    $assign_modules = isset($_POST['assign_modules']) && is_array($_POST['assign_modules'])
        ? $_POST['assign_modules']
        : array();

    $clean_modules = array();
    foreach ($assign_modules as $assign_module) {
        $assign_module = gw_trim((string)$assign_module);
        if ($assign_module !== '' && gw_strlen($assign_module) <= 100) $clean_modules[$assign_module] = true;
    }
    $assign_modules = gw_array_keys($clean_modules);

    /* Replace the complete selection. */
    mysql_query("DELETE FROM `staff_assign_modules` WHERE user_id = " . $staff_id, $link);
    foreach ($assign_modules as $assign_module) {
        mysql_query("INSERT INTO `staff_assign_modules`(`user_id`,`module_name`) VALUES ('" . $staff_id . "','" . mysql_real_escape_string($assign_module, $link) . "')", $link);
    }

    /*
     * Page guards check privileges by login_type, so every staff member gets a
     * dedicated generated role ("Staff Permission - <staff_id>") whose
     * privileges follow the modules ticked here.
     */
    $permission_role_id = 0;
    $permission_role_name = mysql_real_escape_string('Staff Permission - ' . $staff_id, $link);
    $permission_role_result = mysql_query("SELECT role_id FROM roles WHERE role_name = '" . $permission_role_name . "' LIMIT 1", $link);
    if ($permission_role_result && ($permission_role = mysql_fetch_assoc($permission_role_result))) {
        $permission_role_id = (int)$permission_role['role_id'];
    }
    if (gw_num($permission_role_id) <= 0) {
        mysql_query("INSERT INTO roles (role_name, is_active) VALUES ('" . $permission_role_name . "', 1)", $link);
        $permission_role_id = (int)mysql_insert_id($link);
    }

    if (gw_num($permission_role_id) > 0) {
        mysql_query("DELETE FROM privileges WHERE user_type = " . $permission_role_id, $link);

        $module_groups = array(
            'Complex' => array('Complex'),
            'CRM - Rental' => array('Leads', 'Contract', 'Contract Templates', 'Lead Source', 'Lead Status', 'Lead Type', 'Utility', 'Lead Stage Types', 'Lead Sub Types', 'Lead Objection Types', 'Lead Requirement Types', 'Lead Customer Purpose Types', 'Lead Location Types', 'Invoice', 'Receipt', 'Adjustment Receipt', 'Deposit History', 'Discperancy  Records'),
            'Rental Contracts (RCON)' => array('Contract', 'Invoice', 'Void Invoice', 'Receipt', 'Adjustment Receipt', 'Deposit History'),
            'Sales Contracts (SCON)' => array('Contract', 'Invoice', 'Void Invoice', 'Receipt', 'Adjustment Receipt', 'Deposit History'),
            'PM(Property Management)' => array('PM-Category', 'PM-Sub Category', 'PM-Parking Slot', 'PM-Asset Management', 'Complex', 'Sub Division', 'Sub Division Settings', 'Unit', 'Unit Profiles', 'Unit Directions', 'Unit Types'),
            'Biller Module' => array('Biller', 'Bill', 'Biller Profiles', 'Tax Settings', 'Payment Types', 'Payment Modes', 'Invoice', 'Receipt', 'Void Invoice', 'Adjustment Receipt', 'Deposit History'),
            'User Account Management' => array('Roles', 'Staff Users', 'Employee Management', 'Owner Management', 'Renter Management', 'Member Management', 'Employee Position'),
            'Agency' => array('Agency'),
            'Complaints' => array('Complaints'),
            'Maintenance' => array('Tickets', 'Ticket History', 'Maintenance Staff Users', 'Service Types', 'WO Items', 'Work Orders', 'PM-Asset Management', 'Asset Types', 'Vendor Types', 'Vendors', 'Type of Service'),
            'Concierge Management' => array('Security Types', 'Security Action Types', 'Security Staff Users', 'Security Module', 'Security History', 'Guest Request', 'Parking Types', 'Parking Rates', 'Concierge Parking Slots', 'Parkings'),
            'House Keeping Management' => array('House Keeping Status', 'House Keeping', 'House Keeping Staff Users', 'HKRS Service Types', 'HKRS Staff Assign', 'HKRS Calender View', 'HKRS Timeslot'),
            'Operation' => array('Project Stage', 'Project Task', 'Contractor', 'Project Staff', 'Work Flow', 'Job Card', 'Project Quotations')
        );

        $permission_module_names = array();
        foreach ($assign_modules as $assign_module) {
            if ($assign_module == 'Report') {
                $report_modules = mysql_query("SELECT module_name FROM modules WHERE module_name LIKE '%Report%'", $link);
                while ($report_modules && ($report_module = mysql_fetch_assoc($report_modules))) {
                    $permission_module_names[] = $report_module['module_name'];
                }
            } elseif (isset($module_groups[$assign_module])) {
                $permission_module_names = gw_array_merge($permission_module_names, $module_groups[$assign_module]);
            }
        }

        foreach (gw_array_unique($permission_module_names) as $permission_module_name) {
            $permission_module_name = mysql_real_escape_string($permission_module_name, $link);
            $permission_module_result = mysql_query("SELECT module_id FROM modules WHERE module_name = '" . $permission_module_name . "' LIMIT 1", $link);
            if ($permission_module_result && ($permission_module = mysql_fetch_assoc($permission_module_result))) {
                mysql_query("INSERT INTO privileges (user_type, module, `list`, `add`, `edit`, `view`, `delete`, status) VALUES (" . $permission_role_id . ", " . (int)$permission_module['module_id'] . ", 1, 1, 1, 1, 1, 1)", $link);
            }
        }
    }

    $_SESSION['gw_staff_flash'] = gw_count($assign_modules) . ' module(s) saved for ' . $staff['s_name']
        . '. The new menu shows the next time ' . $staff['s_name'] . ' logs in.';
    $rurl = WEB_URL . "setting/staff_users.php?m=modules";
    header('Location: ' . $rurl);
    exit;
}

$assigned = $staff ? gw_staff_assigned_modules($link, $staff_id) : array();
/* Modules already assigned but not offered by the developer are kept as-is. */
$kept_hidden = array();
foreach ($assigned as $name) {
    if (!isset($available_modules[$name])) $kept_hidden[] = $name;
}
$assigned_visible = 0;
foreach ($available_modules as $key => $meta) {
    if (gw_in_array($key, $assigned, true)) $assigned_visible++;
}

$created_by = '';
if ($staff) {
    $creator_type = (int)$staff['asigned_role_id'];
    if ($creator_type === 1) {
        $cr = mysql_query("SELECT name FROM tbl_add_admin WHERE aid = " . (int)$staff['user_id'] . " LIMIT 1", $link);
        if ($cr && ($c = mysql_fetch_assoc($cr))) $created_by = $c['name'] . ' (Developer)';
    } elseif ($creator_type === 5) {
        $created_by = 'Super Admin';
    } else {
        $cr = mysql_query("SELECT s_name FROM staff WHERE staff_id = " . (int)$staff['user_id'] . " LIMIT 1", $link);
        if ($cr && ($c = mysql_fetch_assoc($cr))) $created_by = $c['s_name'] . ' (Staff)';
    }
}

$avatar = '';
if ($staff && $staff['s_image'] != '' && file_exists(ROOT_PATH . 'img/upload/' . $staff['s_image'])) {
    $avatar = WEB_URL . 'img/upload/' . $staff['s_image'];
}
$initials = '';
if ($staff) {
    foreach (preg_split('/\s+/', gw_trim($staff['s_name'])) as $part) {
        if ($part !== '' && gw_strlen($initials) < 2) $initials .= strtoupper(gw_substr($part, 0, 1));
    }
}
$staff_list_url = WEB_URL . 'setting/staff_users.php';
?>
<style type="text/css">
.gwsam{padding-bottom:20px}
.gwsam *{box-sizing:border-box}
.gwsam-card{background:#fff;border:1px solid #e3e8f0;border-radius:14px;box-shadow:0 2px 10px rgba(16,38,84,.06);margin-bottom:18px}
.gwsam-profile{display:flex;flex-wrap:wrap;align-items:center;gap:20px;padding:20px 22px;background:linear-gradient(135deg,#132a5c 0%,#1f3f86 100%);color:#fff;border:0}
.gwsam-avatar{width:74px;height:74px;border-radius:50%;flex:0 0 74px;background:#fff;color:#1f3f86;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;overflow:hidden;border:3px solid rgba(255,255,255,.35)}
.gwsam-avatar img{width:100%;height:100%;object-fit:cover}
.gwsam-who{flex:1 1 320px;min-width:0}
.gwsam-name{font-size:22px;font-weight:700;margin:0 0 6px;line-height:1.2;word-break:break-word}
.gwsam-badges{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px}
.gwsam-badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;background:rgba(255,255,255,.16);color:#fff}
.gwsam-badge.ok{background:#1fb576}.gwsam-badge.off{background:#e0533d}
.gwsam-meta{display:flex;flex-wrap:wrap;gap:6px 18px;font-size:13px;color:rgba(255,255,255,.85)}
.gwsam-meta span{display:inline-flex;align-items:center;gap:6px;word-break:break-all}
.gwsam-stat{flex:0 0 200px;background:rgba(255,255,255,.1);border-radius:12px;padding:12px 16px}
.gwsam-stat b{font-size:28px;line-height:1}
.gwsam-stat small{display:block;font-size:12px;color:rgba(255,255,255,.8);margin-top:4px}
.gwsam-bar{height:6px;border-radius:6px;background:rgba(255,255,255,.2);margin-top:10px;overflow:hidden}
.gwsam-bar i{display:block;height:100%;background:#4fd1a0;border-radius:6px;transition:width .2s}
.gwsam-alert{display:flex;gap:12px;align-items:flex-start;padding:13px 16px;border-radius:12px;margin-bottom:18px;font-size:13px}
.gwsam-alert.warn{background:#fff6e6;border:1px solid #f5d08a;color:#7a5200}
.gwsam-alert.err{background:#fdecea;border:1px solid #f3b4ab;color:#8a1f11}
.gwsam-alert .fa{font-size:18px;margin-top:1px}
.gwsam-tools{display:flex;flex-wrap:wrap;align-items:center;gap:12px;padding:16px 20px;border-bottom:1px solid #edf1f7}
.gwsam-tools h3{margin:0;font-size:17px;font-weight:700;color:#132a5c}
.gwsam-tools p{margin:3px 0 0;font-size:12.5px;color:#6b7a90}
.gwsam-tools .gwsam-grow{flex:1 1 260px}
.gwsam-search{position:relative;flex:0 1 240px}
.gwsam-search input{width:100%;height:36px;border:1px solid #d6dde8;border-radius:8px;padding:0 10px 0 32px;font-size:13px}
.gwsam-search .fa{position:absolute;left:11px;top:11px;color:#8a97ab}
.gwsam .gwsam-btn{display:inline-flex!important;align-items:center;justify-content:center;gap:7px;height:36px;padding:0 15px!important;margin:0!important;border-radius:8px!important;border:1px solid #d6dde8!important;background:#fff!important;color:#1f3f86!important;font-size:13px!important;font-weight:600!important;line-height:1!important;cursor:pointer;text-decoration:none!important;white-space:nowrap;box-shadow:0 1px 2px rgba(16,38,84,.05)!important;transition:background-color .15s ease,border-color .15s ease,color .15s ease,box-shadow .15s ease,transform .05s ease}
.gwsam .gwsam-btn .fa{font-size:13px;color:inherit!important}
.gwsam .gwsam-btn:hover,.gwsam .gwsam-btn:focus{background:#eef3ff!important;border-color:#8fa8de!important;color:#132a5c!important;box-shadow:0 2px 6px rgba(31,63,134,.12)!important;outline:none}
.gwsam .gwsam-btn:focus-visible{box-shadow:0 0 0 3px rgba(31,63,134,.22)!important}
.gwsam .gwsam-btn:active{transform:translateY(1px)}
.gwsam .gwsam-btn.gwsam-all:hover,.gwsam .gwsam-btn.gwsam-all:focus{background:#e9f8f1!important;border-color:#7fd1ab!important;color:#16794a!important}
.gwsam .gwsam-btn.gwsam-clear:hover,.gwsam .gwsam-btn.gwsam-clear:focus,.gwsam .gwsam-btn.gwsam-cancel:hover,.gwsam .gwsam-btn.gwsam-cancel:focus{background:#fdf0ee!important;border-color:#eeb1a7!important;color:#b23a26!important}
.gwsam .gwsam-btn.primary{background:#1f3f86!important;border-color:#1f3f86!important;color:#fff!important}
.gwsam .gwsam-btn.primary:hover,.gwsam .gwsam-btn.primary:focus{background:#132a5c!important;border-color:#132a5c!important;color:#fff!important;box-shadow:0 4px 12px rgba(19,42,92,.28)!important}
.gwsam-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:14px;padding:18px 20px 20px}
.gwsam-mod{position:relative;display:flex;gap:12px;align-items:flex-start;margin:0;padding:14px 14px 14px 14px;border:1.5px solid #e3e8f0;border-radius:12px;background:#fff;cursor:pointer;transition:border-color .15s,box-shadow .15s,background .15s;font-weight:400}
.gwsam-mod:hover{border-color:#9fb3dc;box-shadow:0 3px 12px rgba(31,63,134,.08)}
.gwsam-mod.on{border-color:#1f3f86;background:#f4f7fd}
.gwsam-mod input{position:absolute;opacity:0;pointer-events:none}
.gwsam-mod input:focus-visible ~ .gwsam-switch{box-shadow:0 0 0 3px rgba(31,63,134,.3)}
.gwsam-ico{flex:0 0 40px;height:40px;border-radius:10px;background:#eef2fa;color:#1f3f86;display:flex;align-items:center;justify-content:center;font-size:17px}
.gwsam-mod.on .gwsam-ico{background:#1f3f86;color:#fff}
.gwsam-txt{flex:1;min-width:0}
.gwsam-txt strong{display:block;font-size:14px;color:#132a5c;margin-bottom:3px}
.gwsam-txt strong em{font-style:normal;font-size:11px;color:#8a97ab;font-weight:600;margin-right:4px}
.gwsam-txt span{display:block;font-size:12px;color:#6b7a90;line-height:1.45}
.gwsam-txt a{display:inline-flex;align-items:center;gap:4px;margin-top:6px;font-size:12px;font-weight:600;color:#e07b00}
.gwsam-switch{flex:0 0 38px;height:22px;border-radius:22px;background:#cfd7e4;position:relative;transition:background .15s;margin-top:2px}
.gwsam-switch:after{content:'';position:absolute;top:3px;left:3px;width:16px;height:16px;border-radius:50%;background:#fff;transition:left .15s;box-shadow:0 1px 3px rgba(0,0,0,.2)}
.gwsam-mod.on .gwsam-switch{background:#1fb576}
.gwsam-mod.on .gwsam-switch:after{left:19px}
.gwsam-empty{display:none;padding:30px;text-align:center;color:#8a97ab;font-size:13px}
.gwsam-kept{padding:0 20px 16px;font-size:12px;color:#6b7a90}
.gwsam-actions{display:flex;align-items:center;gap:10px;justify-content:flex-end;padding:12px 20px;background:#f7f9fd}
.gwsam-actions.top{border-bottom:1px solid #edf1f7}
.gwsam-actions.bottom{border-top:1px solid #edf1f7;border-radius:0 0 14px 14px}
.gwsam-actions .gwsam-count .fa{color:#1fb576;margin-right:4px}
.gwsam-actions .gwsam-count{margin-right:auto;font-size:13px;color:#4a5870}
.gwsam-actions .gwsam-count b{color:#132a5c}
@media (max-width:767px){
  .gwsam-profile{padding:16px;gap:14px}
  .gwsam-avatar{width:58px;height:58px;flex-basis:58px;font-size:20px}
  .gwsam-name{font-size:18px}
  .gwsam-stat{flex:1 1 100%}
  .gwsam-tools{padding:14px}
  .gwsam-search{flex:1 1 100%}
  .gwsam-grid{grid-template-columns:1fr;padding:14px}
  .gwsam{padding-bottom:calc(var(--gw-bnav-h,62px) + 30px)}
  .gwsam-actions{padding:12px 14px;flex-wrap:wrap}
  .gwsam-actions .gwsam-count{flex:1 1 100%}
  .gwsam-actions .gwsam-btn{flex:1 1 0;justify-content:center}
  .gwsam-actions .gwsam-count{font-size:12px}
}
</style>

<section class="content-header">
    <h1>Staff Assign Modules</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="<?php echo $staff_list_url; ?>">Office Staff</a></li>
        <li class="active">Assign Modules</li>
    </ol>
    <div class="topbackplusadd">
        <a class="btn btn-primary" title="Back to staff list" data-toggle="tooltip" href="<?php echo $staff_list_url; ?>"><i class="fa fa-reply"></i></a>
    </div>
</section>

<section class="content gwsam">
<?php if (!$staff) { ?>
    <div class="gwsam-alert err"><i class="fa fa-exclamation-circle"></i>
        <div><b>Staff member not found.</b> Open this page from <a href="<?php echo $staff_list_url; ?>">Office Staff</a> using the <b>Modules</b> button.</div></div>
<?php } elseif (!$can_manage) { ?>
    <div class="gwsam-alert err"><i class="fa fa-lock"></i>
        <div><b>Access denied.</b> <?php echo gwsam_h($staff['s_name']); ?> belongs to another developer account.</div></div>
<?php } else {
    $total_available = gw_count($available_modules);
    $pct = $total_available ? gw_round(gw_div(gw_num($assigned_visible) * 100 , $total_available)) : 0;
?>
    <div class="gwsam-card gwsam-profile">
        <div class="gwsam-avatar"><?php if ($avatar) { ?><img src="<?php echo gwsam_h($avatar); ?>" alt=""><?php } else { echo gwsam_h($initials ? $initials : '?'); } ?></div>
        <div class="gwsam-who">
            <div class="gwsam-name"><?php echo gwsam_h($staff['s_name']); ?></div>
            <div class="gwsam-badges">
                <span class="gwsam-badge"><i class="fa fa-user"></i> <?php echo gwsam_h(gw_trim($staff['role_name']) !== '' ? gw_trim($staff['role_name']) : 'No role'); ?></span>
                <?php if ((int)$staff['s_status'] === 1) { ?>
                    <span class="gwsam-badge ok"><i class="fa fa-check-circle"></i> Active</span>
                <?php } else { ?>
                    <span class="gwsam-badge off"><i class="fa fa-ban"></i> Inactive / Locked</span>
                <?php } ?>
                <span class="gwsam-badge"><i class="fa fa-tag"></i> Staff ID <?php echo (int)$staff['staff_id']; ?></span>
            </div>
            <div class="gwsam-meta">
                <span><i class="fa fa-envelope-o"></i> <?php echo gwsam_h($staff['s_email']); ?></span>
                <?php if (gw_trim($staff['s_contact']) !== '') { ?><span><i class="fa fa-phone"></i> <?php echo gwsam_h($staff['s_contact']); ?></span><?php } ?>
                <?php if ($created_by !== '') { ?><span><i class="fa fa-user"></i> Created by <?php echo gwsam_h($created_by); ?></span><?php } ?>
            </div>
        </div>
        <div class="gwsam-stat">
            <b id="gwsamCount"><?php echo $assigned_visible; ?></b> <span style="font-size:15px">/ <?php echo $total_available; ?></span>
            <small>menus assigned</small>
            <div class="gwsam-bar"><i id="gwsamBar" style="width:<?php echo $pct; ?>%"></i></div>
        </div>
    </div>

    <?php if (!$assigned) { ?>
    <div class="gwsam-alert warn"><i class="fa fa-exclamation-triangle"></i>
        <div><b>No modules assigned yet.</b> <?php echo gwsam_h($staff['s_name']); ?> sees an empty side menu after login. Tick the menus below and press <b>Save Modules</b>.</div></div>
    <?php } ?>
    <?php if ((int)$staff['s_status'] !== 1) { ?>
    <div class="gwsam-alert warn"><i class="fa fa-lock"></i>
        <div>This account is <b>inactive</b>, so it cannot log in until its status is set to Active in Office Staff.</div></div>
    <?php } ?>

    <form id="gwsamForm" action="<?php echo WEB_URL; ?>staff_assign_modules.php?spid=<?php echo (int)$staff_id; ?>" method="post">
        <div class="gwsam-card">
            <div class="gwsam-tools">
                <div class="gwsam-grow">
                    <h3><i class="fa fa-th-list"></i> Menu access</h3>
                    <p>Listed in the same order as the side menu. Each switch shows or hides that menu for this staff member.</p>
                </div>
                <div class="gwsam-search"><i class="fa fa-search"></i><input type="text" id="gwsamSearch" placeholder="Search menus..." aria-label="Search menus"></div>
                <button type="button" class="gwsam-btn gwsam-all" id="gwsamAll"><i class="fa fa-check-square-o"></i> Select all</button>
                <button type="button" class="gwsam-btn gwsam-clear" id="gwsamNone"><i class="fa fa-square-o"></i> Clear all</button>
            </div>
        <div class="gwsam-actions top">
            <div class="gwsam-count"><i class="fa fa-check-circle"></i> <b class="gwsam-selcount"><?php echo $assigned_visible; ?></b> of <?php echo $total_available; ?> menus selected for <b><?php echo gwsam_h($staff['s_name']); ?></b></div>
            <a class="gwsam-btn gwsam-cancel" href="<?php echo $staff_list_url; ?>"><i class="fa fa-times"></i> Cancel</a>
            <button type="submit" class="gwsam-btn primary"><i class="fa fa-save"></i> Save Modules</button>
        </div>

            <div class="gwsam-grid" id="gwsamGrid">
                <?php $n = 0; foreach ($available_modules as $key => $meta) { $n++; $on = gw_in_array($key, $assigned, true); ?>
                <label class="gwsam-mod<?php echo $on ? ' on' : ''; ?>" data-search="<?php echo gwsam_h(strtolower($meta['label'] . ' ' . $key . ' ' . $meta['items'])); ?>">
                    <input type="checkbox" name="assign_modules[]" value="<?php echo gwsam_h($key); ?>"<?php echo $on ? ' checked' : ''; ?>>
                    <span class="gwsam-ico"><i class="fa <?php echo gwsam_h($meta['icon']); ?>"></i></span>
                    <span class="gwsam-txt">
                        <strong><em><?php echo str_pad($n, 2, '0', STR_PAD_LEFT); ?></em><?php echo gwsam_h($meta['label']); ?></strong>
                        <span><?php echo gwsam_h($meta['items']); ?></span>
                        <?php if ($key === 'Report') { ?>
                            <a href="<?php echo WEB_URL; ?>staff_assign_report.php?spid=<?php echo (int)$staff_id; ?>" onclick="event.stopPropagation();"><i class="fa fa-external-link"></i> Assign Reports</a>
                        <?php } ?>
                    </span>
                    <span class="gwsam-switch" aria-hidden="true"></span>
                </label>
                <?php } ?>
            </div>
            <div class="gwsam-empty" id="gwsamEmpty"><i class="fa fa-search"></i> No menu matches your search.</div>

            <?php if ($kept_hidden) { ?>
            <div class="gwsam-kept"><i class="fa fa-info-circle"></i> Also kept (not offered for this developer):
                <?php foreach ($kept_hidden as $name) { ?>
                    <input type="hidden" name="assign_modules[]" value="<?php echo gwsam_h($name); ?>"><b><?php echo gwsam_h($name); ?></b>&nbsp;
                <?php } ?>
            </div>
            <?php } ?>
        <div class="gwsam-actions bottom">
            <div class="gwsam-count"><i class="fa fa-check-circle"></i> <b class="gwsam-selcount"><?php echo $assigned_visible; ?></b> of <?php echo $total_available; ?> menus selected for <b><?php echo gwsam_h($staff['s_name']); ?></b></div>
            <a class="gwsam-btn gwsam-cancel" href="<?php echo $staff_list_url; ?>"><i class="fa fa-times"></i> Cancel</a>
            <button type="submit" class="gwsam-btn primary"><i class="fa fa-save"></i> Save Modules</button>
        </div>
        </div>
    </form>

<script>
(function () {
    var grid = document.getElementById('gwsamGrid');
    if (!grid) return;
    var total = <?php echo (int)$total_available; ?>;
    function boxes() { return grid.querySelectorAll('input[type=checkbox]'); }
    function refresh() {
        var c = 0, list = boxes();
        for (var i = 0; i < list.length; i++) {
            var lab = list[i].parentNode;
            if (list[i].checked) { c++; lab.className = lab.className.replace(/\s*\bon\b/, '') + ' on'; }
            else { lab.className = lab.className.replace(/\s*\bon\b/, ''); }
        }
        document.getElementById('gwsamCount').textContent = c;
        var sc = document.querySelectorAll('.gwsam-selcount'); for (var k = 0; k < sc.length; k++) sc[k].textContent = c;
        document.getElementById('gwsamBar').style.width = (total ? Math.round(c * 100 / total) : 0) + '%';
    }
    grid.addEventListener('change', refresh);
    function setVisible(state) {
        var list = boxes();
        for (var i = 0; i < list.length; i++) if (list[i].parentNode.style.display !== 'none') list[i].checked = state;
        refresh();
    }
    document.getElementById('gwsamAll').onclick = function () { setVisible(true); };
    document.getElementById('gwsamNone').onclick = function () { setVisible(false); };
    document.getElementById('gwsamSearch').oninput = function () {
        var q = this.value.toLowerCase().replace(/^\s+|\s+$/g, ''), shown = 0, list = boxes();
        for (var i = 0; i < list.length; i++) {
            var lab = list[i].parentNode, hit = !q || lab.getAttribute('data-search').indexOf(q) !== -1;
            lab.style.display = hit ? '' : 'none';
            if (hit) shown++;
        }
        document.getElementById('gwsamEmpty').style.display = shown ? 'none' : 'block';
    };
})();
</script>
<?php } ?>
</section>

<!-- /.content -->
<?php include('footer.php'); ?>

<?php } ?>

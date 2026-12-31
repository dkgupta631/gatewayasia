<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
require_once __DIR__.'/../invoice/document_access.php';

if (!isset($_SESSION['objLogin'])) {
	die();
}

$is_super_admin = (int)$_SESSION['login_type'] === 5;
$developer_id = $is_super_admin ? 0 : gateway_biller_profile_developer_id($link);
if (!gateway_document_has_permission(gateway_document_module_privileges('Biller Profiles', $link), 'list')
    || (!$is_super_admin && gw_num($developer_id) <= 0)) {
    http_response_code(403);
    exit('Biller profile access denied.');
}
$profile_scope = $is_super_admin ? '1=1' : 'developer_id=' . $developer_id;
$complex_scope = gateway_document_complex_scope('b.bldid');

$profile_type_options = array('owner' => 'Owner', 'tenant' => 'Tenant');
$profile_type_key = isset($_GET['profile_type']) && is_string($_GET['profile_type']) ? strtolower(gw_trim($_GET['profile_type'])) : 'owner';
if (!isset($profile_type_options[$profile_type_key])) {
	$profile_type_key = 'owner';
}
$profile_type = $profile_type_options[$profile_type_key];
$party_biller_column = $profile_type_key === 'owner' ? 'u.owner_biller_profile_id' : 'u.tenant_biller_profile_id';
$id = isset($_GET['spid']) ? (int) $_GET['spid'] : 0;

$profile_result = mysql_query(
	"SELECT biller_profile_id, company_name
	FROM biller_profiles
	WHERE biller_profile_id = '{$id}'
	AND party_type = '$profile_type' AND ($profile_scope) LIMIT 1",
	$link
);
$profile = $profile_result ? mysql_fetch_assoc($profile_result) : false;

if (!$profile) {
    http_response_code(404);
    exit('Biller profile not found.');
}

/*
 * A unit may have historical contracts. Select its latest one so each
 * biller-profile association is represented by one row.
 */
$units_query = "
	SELECT
		u.uid,
		u.unit_no,
		b.name AS complex_name,
		f.floor_no AS subdivision_no,
		c.contract_id,
		c.contract_booking_id,
		c.contreact_ref_no,
		c.contract_status,
		c.c_status,
		c.contract_checkin,
		c.contract_created_date
	FROM tbl_add_unit u
	LEFT JOIN tbl_building_floor bf ON bf.building_floor_id = u.building_floor_id
	LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id
	LEFT JOIN tbl_add_building_info b ON b.bldid = u.building_id
	LEFT JOIN tbl_contract c ON c.contract_id = (
		SELECT latest_contract.contract_id
		FROM tbl_contract latest_contract
		WHERE latest_contract.contract_entity_id = u.uid
		ORDER BY latest_contract.contract_checkin DESC,
			latest_contract.contract_created_date DESC,
			latest_contract.contract_id DESC
		LIMIT 1
	)
	WHERE CASE WHEN $party_biller_column > 0 THEN $party_biller_column ELSE u.biller_profile_id END = '{$id}' AND ($complex_scope)
	ORDER BY c.contract_checkin DESC,
		c.contract_created_date DESC,
		c.contract_id DESC,
		b.name ASC,
		f.floor_no ASC,
		u.unit_no ASC";
$units = mysql_query($units_query, $link);
?>
<section class="content-header">
	<h1>Associated Units</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo WEB_URL; ?>unit/biller_profiles.php?profile_type=<?php echo $profile_type_key; ?>">Biller Profiles</a></li>
		<li class="active">Units</li>
	</ol>
</section>

<section class="content">
	<div class="box box-primary">
		<div class="box-header">
			<h3 class="box-title"><?php echo gw_htmlspecialchars($profile['company_name'], ENT_QUOTES, 'UTF-8'); ?> &mdash; Associated Units</h3>
		</div>
		<div class="box-body table-responsive">
			<table class="table sakotable table-bordered table-striped">
				<thead>
					<tr>
						<th>SL No</th>
						<th>Complex</th>
						<th>Sub Div</th>
						<th>Unit No</th>
						<th>Contract No</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sl_no = 1;
					while ($unit = mysql_fetch_array($units)) {
						$contract_status = '-';
						if (!empty($unit['contract_id'])) {
							$contract_status = ((string) $unit['contract_status'] === '1')
								? 'Active'
								: ($unit['c_status'] !== '' ? $unit['c_status'] : 'Inactive');
						}
					?>
					<tr>
						<td><?php echo $sl_no++; ?></td>
						<td><?php echo gw_htmlspecialchars($unit['complex_name'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo gw_htmlspecialchars($unit['subdivision_no'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td>
							<a href="<?php echo WEB_URL; ?>unit/viewunit.php?id=<?php echo (int) $unit['uid']; ?>" target="_blank" rel="noopener">
								<?php echo gw_htmlspecialchars($unit['unit_no'], ENT_QUOTES, 'UTF-8'); ?>
							</a>
						</td>
						<td>
							<?php if (!empty($unit['contract_id'])) { ?>
								<a href="<?php echo WEB_URL; ?>contract/edit_contract.php?id=<?php echo (int) $unit['contract_booking_id']; ?>&amp;contractid=<?php echo (int) $unit['contract_id']; ?>" target="_blank" rel="noopener">
									<?php echo gw_htmlspecialchars($unit['contreact_ref_no'], ENT_QUOTES, 'UTF-8'); ?>
								</a>
							<?php } else { echo '-'; } ?>
						</td>
						<td><?php echo $contract_status; ?></td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
<?php include('../footer.php'); ?>

<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
header('Content-Type: application/json');
$contact_id = isset($_POST['contact_id']) ? (int)$_POST['contact_id'] : 0;
$response = array('ok' => false);
if (gw_num($contact_id) > 0) {
    $query = mysql_query("SELECT c.call_checklist_id, c.checklist_name, c.guest_name, c.lead_id, c.deal_type, h.checlist_his_id, h.histor_building, h.history_floor, h.history_unit, b.name AS complex_name, f.floor_no, u.unit_no FROM tbl_call_checklist c LEFT JOIN tbl_checklist_history h ON h.checklist_forin_id=c.call_checklist_id LEFT JOIN tbl_add_building_info b ON b.bldid=h.histor_building LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=h.history_floor LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id LEFT JOIN tbl_add_unit u ON u.uid=h.history_unit WHERE c.call_checklist_id='" . $contact_id . "' AND c.direct_lead=1 AND c.deal_type IN ('rental','deal') ORDER BY h.checlist_his_id DESC LIMIT 1", $link);
    if ($row = mysql_fetch_assoc($query)) {
        $response = array('ok' => true, 'owner_id' => (int)$row['call_checklist_id'], 'complex_id' => (int)$row['histor_building'], 'complex_name' => $row['complex_name'], 'subdivision_id' => (int)$row['history_floor'], 'subdivision_name' => $row['floor_no'], 'unit_id' => (int)$row['history_unit'], 'unit_name' => $row['unit_no'], 'lead_id' => $row['lead_id'], 'lead_name' => $row['guest_name'] ? $row['guest_name'] : $row['checklist_name'], 'deal_id' => (int)$row['checlist_his_id'], 'deal_name' => ucfirst($row['deal_type']) . ' / ' . $row['call_checklist_id']);
    }
}
echo json_encode($response);

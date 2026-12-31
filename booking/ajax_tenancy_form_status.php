<?php require_once __DIR__ . '/../php_compat.php';
session_start();
include('../config.php');
header('Content-Type: application/json; charset=utf-8');

if(!isset($_SESSION['objLogin'])) {
  http_response_code(403);
  echo json_encode(array('closed' => array()));
  exit;
}

$ids = isset($_POST['checklist_ids']) && is_array($_POST['checklist_ids']) ? $_POST['checklist_ids'] : array();
$ids = gw_array_unique(gw_array_filter(gw_array_map('intval', $ids)));
if(empty($ids)) {
  echo json_encode(array('closed' => array()));
  exit;
}

$result = mysql_query("SELECT tenancy_form_id, checklist_id, form_data FROM tbl_tenancy_form WHERE checklist_id IN (".gw_implode(',', $ids).")", $link);
$closed = array();
while($row = mysql_fetch_array($result)) {
  $form = json_decode($row['form_data'], true);
  if(is_array($form) && !empty($form['editing_closed'])) {
    $closed[(int)$row['checklist_id']] = (int)$row['tenancy_form_id'];
  }
}

echo json_encode(array('closed' => $closed));

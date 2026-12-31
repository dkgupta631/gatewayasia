<?php require_once __DIR__ . '/../../php_compat.php';
include('../../config.php');

if (isset($_POST['lead_id'])) {
    $lead_id = $_POST['lead_id'];

    $sql = mysql_query("
        SELECT 
            call_checklist_id as deal_id, added_date,
            guest_name as deal_name 
        FROM 
            tbl_call_checklist 
        WHERE 
            lead_id = '$lead_id'
    ", $link);

    $output = '<option value="">--Select Deal--</option>';
    while ($row = mysql_fetch_array($sql)) {
         $year = gw_date('Y', gw_strtotime($row['added_date']));
            $formatted_deal_id = 'LD'.$year.'/'.$row['deal_id'];
        $output .= '<option value="'.$row['deal_id'].'">'.$row['deal_name'].' ('.$formatted_deal_id.')</option>';
    }

    echo $output;
}
?>

<?php require_once __DIR__ . '/../php_compat.php';
include '../config.php';  

$lead_id = isset($_POST['lead_id']) ? intval($_POST['lead_id']) : 0;

if(gw_num($lead_id) > 0) {
    $query = "SELECT * FROM tbl_call_checklist WHERE call_checklist_id = '$lead_id'";
    $result = mysql_query($query);
    
    if($result && mysql_num_rows($result) > 0) {
        $row = mysql_fetch_assoc($result);
        
        $sales_person_id = $row['employee'];  
        $row['sales_person_selected'] = $sales_person_id;

        $assigned_by_id = $row['lead_assigned_by']; 
        $row['assigned_by_selected'] = $assigned_by_id;

        $hot_cold_warm = $row['checklist_hot_cold_warm'];
        $row['hot_cold_warm_selected'] = $hot_cold_warm;
        
        $socialLinks = [];
        $socialQuery = "SELECT * FROM tbl_lead_social_media WHERE lead_social_lead_id = '$lead_id'";
        $socialResult = mysql_query($socialQuery);
        while ($socialRow = mysql_fetch_assoc($socialResult)) {
            $socialLinks[] = $socialRow;
        }
        
        $row['social_media'] = $socialLinks; 

        echo json_encode($row); 
    } else {
        echo json_encode([
            'sales_person_selected' => '',
            'assigned_by_selected' => '',
            'hot_cold_warm_selected' => ''
        ]);
    }
} else {
    echo json_encode([
        'sales_person_selected' => '',
        'assigned_by_selected' => '',
        'hot_cold_warm_selected' => ''
    ]);
}
?>

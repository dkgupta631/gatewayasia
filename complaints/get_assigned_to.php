<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$response = ['success' => false];

if (isset($_GET['complaint_id']) && !empty($_GET['complaint_id'])) {
    $complaint_id = intval($_GET['complaint_id']);
    

    $query = "SELECT assigned_to, other_assigned, assigned_to_user FROM complaints WHERE complaint_id = '$complaint_id'";
    $result = mysql_query($query, $link);
    
    if ($row = mysql_fetch_assoc($result)) {
        $response['success'] = true;
        $response['assigned_to'] = $row['assigned_to'];
        $response['other_assigned'] = $row['other_assigned'];
        

        if ($row['assigned_to'] !== 'Others') {
            $assigned_to_user_id = intval($row['assigned_to_user']);
            

            if ($row['assigned_to'] === 'Developer') {
                $user_query = "SELECT aid AS uid, name AS uname FROM tbl_add_admin WHERE aid = '$assigned_to_user_id'";
            } else {
                $user_query = "SELECT staff_id AS uid, s_name AS uname FROM staff WHERE staff_id = '$assigned_to_user_id'";
            }
            
            $user_result = mysql_query($user_query, $link);
            if ($user_row = mysql_fetch_assoc($user_result)) {
                $response['assigned_to_user'] = [
                    'uid' => $user_row['uid'],
                    'uname' => $user_row['uname']
                ];
            }
        }
    }
}

echo json_encode($response);
?>

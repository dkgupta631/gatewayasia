<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$response = ['success' => false];

if (isset($_GET['assigned_to']) && !empty($_GET['assigned_to'])) {
    
    $assigned_to = $_GET['assigned_to'];
    $query = "";

    if (gw_in_array($assigned_to, ['House Keeping', 'Security Desk', 'Maintenance','Staff','Laundry'])) {
        $role_map = [
            'House Keeping' => 10,
            'Security Desk' => 13,
            'Staff' => 12,
            'Maintenance' => 12,
            'Laundry' => 14,
        ];
        $user_role = $role_map[$assigned_to];
        $query = "SELECT staff_id AS uid, s_name AS uname FROM staff WHERE role_id = '$user_role'";
        
    } 
    elseif ($assigned_to === 'Developer') {
        $query = "SELECT aid AS uid, name AS uname FROM tbl_add_admin WHERE status = 1";
    } else {
        echo json_encode($response);
        exit;
    }

    if (!empty($query)) {
        $result = mysql_query($query, $link);

        while ($row = mysql_fetch_assoc($result)) {
            $response['success'] = true;
            $response['users'][] = [
                'uid' => $row['uid'],
                'name' => $row['uname']
            ];
        }
    }
}

echo json_encode($response);
?>

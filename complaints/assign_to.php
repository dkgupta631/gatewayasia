<?php require_once __DIR__ . '/../php_compat.php';
include __DIR__ . "/../config.php";
include __DIR__ . "/../api/middleware.php";

error_reporting(E_ALL);
ini_set("display_errors", 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $complaintId = isset($_POST["complaint_id"])
        ? intval($_POST["complaint_id"])
        : null;
    $assignedTo = isset($_POST["assigned_to"])
        ? mysql_real_escape_string($_POST["assigned_to"])
        : null;
    $assignedStaff = isset($_POST["assigned_staff"])
        ? mysql_real_escape_string($_POST["assigned_staff"])
        : null;
    $otherAssigned = isset($_POST["other_assigned"])
        ? mysql_real_escape_string($_POST["other_assigned"])
        : null;

    if (is_null($complaintId)) {
        die("Error: Complaint ID is required.");
    }

    if ($assignedTo === "Others") {
        $updateQuery = "UPDATE complaints SET assigned_to = 'Others', other_assigned = '$otherAssigned' WHERE complaint_id = $complaintId";
    } else {
        $updateQuery = "UPDATE complaints SET assigned_to = '$assignedTo', assigned_to_user = '$assignedStaff', other_assigned = NULL WHERE complaint_id = $complaintId";
    }

    if (!mysql_query($updateQuery, $link)) {
        die("Error updating complaint: " . mysql_error($link));
    }

    $roleMapping = [
        "Security Desk" => 13,
        "House Keeping" => 10,
        "Staff" => 6,
        "Laundry Desk" => 14,
        "Maintenance" => 12,
        "Developer" => 1,
    ];
    $roleId = isset($roleMapping[$assignedTo])
        ? $roleMapping[$assignedTo]
        : null;

    if ($roleId) {
        $tokenQuery = "SELECT device_token FROM user_device_tokens WHERE user_id = '$assignedStaff' AND role_id = '$roleId'";
        $tokenResult = mysql_query($tokenQuery, $link);

        if (!$tokenResult) {
            http_response_code(500);
            die("Error fetching device tokens: " . mysql_error($link));
        }

        if (mysql_num_rows($tokenResult) > 0) {
            $accessToken = getFirebaseAccessToken();
            $notificationPayload = [
                "title" => "Complaint Assigned",
                "body" => "A complaint has been assigned to you.",
                "data" => [
                    "route" => "complaint_view_assign",
                    "complaint_id" => (string) $complaintId,
                ],
            ];

            while ($tokenRow = mysql_fetch_assoc($tokenResult)) {
    $deviceToken = $tokenRow["device_token"];
    
    try {

        sendFirebaseNotification($deviceToken, $accessToken, $notificationPayload);


        $ids = (string) $complaintId;
        
        storeNotification($notificationPayload, $ids, $tokenRow["user_id"], $tokenRow["role_id"], "complaint", $link);
    
    } catch (Exception $e) {

        error_log("Error processing notification for user_id: " . $tokenRow["user_id"] . ". Error: " . $e->getMessage());
    }
}

        } else {
            http_response_code(403);
            echo "No device tokens found for the assigned user.";
        }
    } else {
        http_response_code(403);
        echo "No valid role found for the assigned entity.";
    }
    http_response_code(200);
    echo "success";
} else {
    http_response_code(500);
    echo "Invalid request method.";
}

<?php require_once __DIR__ . '/../php_compat.php';
include "status.php";
include "../config.php";
include "middleware.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


$currentDate = gw_date('Y-m-d');


$dueDateQuery = "
    SELECT i.invoice_id, i.invoice_no, i.invoice_due_date, i.lead_id 
    FROM invoice i
    WHERE 
        DATE(i.invoice_due_date) = DATE_ADD('$currentDate', INTERVAL 2 DAY) 
        OR DATE(i.invoice_due_date) = '$currentDate'
";
$invoiceResult = mysql_query($dueDateQuery, $link);

if (!$invoiceResult) {
    error_log("Database query failed: " . mysql_error($link));
    exit();
}

$invoicesDueSoon = [];
$invoicesDueToday = [];


while ($invoice = mysql_fetch_assoc($invoiceResult)) {
    $dueDate = $invoice['invoice_due_date'];
    $dueInDays = gw_div((gw_strtotime($dueDate) - gw_strtotime($currentDate)) , (60 * 60 * 24));

    if (gw_num($dueInDays) == 2) {
        $invoicesDueSoon[] = $invoice;
    } elseif (gw_num($dueInDays) == 0) {
        $invoicesDueToday[] = $invoice;
    }
}


function sendInvoiceNotifications($invoices, $dueInDaysText, $link) {
    $accessToken = getFirebaseAccessToken();

    foreach ($invoices as $invoice) {
        $invoice_no = $invoice['invoice_no'];
        $invoice_due_date = $invoice['invoice_due_date'];
        

        $notificationTitle = "Invoice Due Reminder";
        $notificationBody = "Invoice $invoice_no is $dueInDaysText on $invoice_due_date. Please complete the payment.";
        $notificationPayload = [
            "title" => $notificationTitle,
            "body" => $notificationBody,
            "data" => [
                "route" => "invoice_due_view",
                "invoice_no" => $invoice_no,
                "due_date" => $invoice_due_date
            ],
        ];


        $deviceTokenQuery = "
            SELECT user_id, device_token 
            FROM user_device_tokens 
            WHERE role_id = 2
        ";
        $deviceTokenResult = mysql_query($deviceTokenQuery, $link);

        if (!$deviceTokenResult) {
            error_log("Device token query failed: " . mysql_error($link));
            continue;
        }


        while ($tokenRow = mysql_fetch_assoc($deviceTokenResult)) {
            $deviceToken = $tokenRow["device_token"];
            $userId = $tokenRow["user_id"];

            try {

    sendFirebaseNotification($deviceToken, $accessToken, $notificationPayload);


    $notificationDataJson = mysql_real_escape_string(json_encode($notificationPayload));
    $duplicateCheckQuery = "
        SELECT id 
        FROM notifications 
        WHERE user_id = '$userId' 
        AND notification_data = '$notificationDataJson' 
        LIMIT 1
    ";
    $duplicateCheckResult = mysql_query($duplicateCheckQuery, $link);

    // Insert notification if no duplicate exists
    if (mysql_num_rows($duplicateCheckResult) === 0) {
        storeNotification($notificationPayload, $userId, 2, "invoice_due", $link);
    }
} catch (Exception $e) {

    $errorResponse = json_decode($e->getMessage(), true);


    if (isset($errorResponse['error']['details'][0]['errorCode']) && 
        $errorResponse['error']['details'][0]['errorCode'] === 'UNREGISTERED') {
        

        error_log("Invalid device token for user_id: $userId, token: $deviceToken. Error: UNREGISTERED");
        

        $removeTokenQuery = "DELETE FROM user_device_tokens WHERE device_token = '$deviceToken'";
        mysql_query($removeTokenQuery, $link);
    } else {

        error_log("Failed to send notification: " . $e->getMessage());
    }
}

        }

        mysql_data_seek($deviceTokenResult, 0);
    }
}

if (!empty($invoicesDueSoon)) {
    sendInvoiceNotifications($invoicesDueSoon, "due in 2 days", $link);
}

if (!empty($invoicesDueToday)) {
    sendInvoiceNotifications($invoicesDueToday, "due today", $link);
}

http_response_code(200);
echo json_encode(["message" => "Notifications processed."]);
?>

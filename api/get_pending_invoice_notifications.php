<?php require_once __DIR__ . '/../php_compat.php';
include "status.php";
include "../config.php";
include "middleware.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header(
    "Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        http_response_code(403);
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    $lead_id = isset($data->lead_id)
        ? mysql_real_escape_string($data->lead_id)
        : null;

    $result = [];
    $unpaidInvoices = [];

    if (empty($lead_id)) {
        http_response_code(403);
        echo api_json([], "Lead ID is required");
        exit();
    }

    $sql = "SELECT * FROM invoice WHERE lead_id = '$lead_id'";
    $invoiceQuery = mysql_query($sql, $link);

    if (!$invoiceQuery) {
        http_response_code(500);
        echo api_json([], "Database query failed: " . mysql_error($link));
        exit();
    }

    while ($invoice = mysql_fetch_assoc($invoiceQuery)) {
        $invoice_id = $invoice["invoice_id"];
        $invoice_no = $invoice["invoice_no"];

        $receiptQuery = mysql_query(
            "SELECT * FROM receipt WHERE invoice_no = '$invoice_no'",
            $link
        );

        if (!$receiptQuery) {
            echo api_json([], "Database query failed: " . mysql_error($link));
            exit();
        }

        if (mysql_num_rows($receiptQuery) === 0) {
            $unpaidInvoices[] = $invoice_no;
            $unpaidInvoiceIds[] = $invoice_id;
        }

        $result[] = $invoice;
    }

    if (!empty($unpaidInvoices)) {
        $deviceTokenQuery = "SELECT user_id,role_id,device_token FROM user_device_tokens WHERE user_id = '$lead_id'";
        $deviceTokenResult = mysql_query($deviceTokenQuery, $link);

        if ($deviceTokenResult && mysql_num_rows($deviceTokenResult) > 0) {
            $accessToken = getFirebaseAccessToken();
            $notificationPayload = [
                "title" => "Unpaid Invoice Notification",
                "body" =>
                    "You have unpaid invoices: " .
                    gw_implode(", ", $unpaidInvoices) .
                    ". Please complete the payment.",
                "data" => [
                    "route" => "pending_invoice_view",
                    "invoices" => gw_implode(", ", $unpaidInvoices)
                ],
            ];

            while ($tokenRow = mysql_fetch_assoc($deviceTokenResult)) {
    $deviceToken = $tokenRow["device_token"];
    
    try {

        sendFirebaseNotification($deviceToken, $accessToken, $notificationPayload);
        
        storeNotification($notificationPayload,$unpaidInvoiceIds, $tokenRow["user_id"], $tokenRow["role_id"], "invoice", $link);

    } catch (Exception $e) {
        $errorResponse = json_decode($e->getMessage(), true);

        if (isset($errorResponse['error']['details'][0]['errorCode']) && 
            $errorResponse['error']['details'][0]['errorCode'] === 'UNREGISTERED') {
            
            error_log("Invalid device token for user_id: " . $tokenRow["user_id"] . ", token: $deviceToken. Error: UNREGISTERED");
            
            $removeTokenQuery = "DELETE FROM user_device_tokens WHERE device_token = '$deviceToken'";
            mysql_query($removeTokenQuery, $link);
        } else {
            error_log("Failed to send notification for user_id: " . $tokenRow["user_id"] . ". Error: " . $e->getMessage());
        }
    }
}

        }
    }
    http_response_code(200);
    echo api_json(
        $result,
        !empty($result) ? "Records fetched successfully" : "No records found"
    );
} else {
    http_response_code(403);
    echo api_json([], "Invalid request method.");
}
?>

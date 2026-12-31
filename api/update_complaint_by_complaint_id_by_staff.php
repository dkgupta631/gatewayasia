<?php require_once __DIR__ . '/../php_compat.php';
include "status.php";
include "../config.php";
include "middleware.php";

error_reporting(E_ALL);
ini_set("display_errors", 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header(
    "Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"
);

function makeSafe($variable)
{
    return strip_tags(mysql_real_escape_string(gw_trim($variable)));
}

function uploadFile($inputName, $directory, $validExtensions)
{
    $uploadDir = "../uploads/complaints/$directory/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!empty($_FILES[$inputName]) && gw_num($_FILES[$inputName]["error"]) == 0) {
        $filename = basename($_FILES[$inputName]["name"]);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (gw_in_array($ext, $validExtensions)) {
            $newFilename = uniqid() . "." . $ext;
            $filePath = $uploadDir . $newFilename;
            if (
                move_uploaded_file($_FILES[$inputName]["tmp_name"], $filePath)
            ) {
                return $newFilename;
            }
        }
    }
    return "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $decodedToken = verify_jwt_token();
    if (!$decodedToken) {
        http_response_code(401);
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $complaintId = makeSafe(
        $_POST["complaint_id"] ? $_POST["complaint_id"] : null
    );
    $closedDate = makeSafe(
        $_POST["closed_date"] ? $_POST["closed_date"] : null
    );
    $resolvedStatus = makeSafe(
        $_POST["resolved_status"] ? $_POST["resolved_status"] : null
    );
    $closedRemarks = makeSafe(
        $_POST["closed_remarks"] ? $_POST["closed_remarks"] : null
    );
    $isClosed = makeSafe($_POST["is_closed"] ? $_POST["is_closed"] : null);

    if (empty($complaintId)) {
        http_response_code(400);
        echo json_encode(["message" => "Please provide a valid complaint ID."]);
        exit();
    }

    $previousStatusResult = mysql_query(
        "SELECT resolved_status FROM complaints WHERE complaint_id = '$complaintId'",
        $link
    );
    $previousStatus = $previousStatusResult
        ? mysql_fetch_assoc($previousStatusResult)["resolved_status"]
        : null;
    $shouldSendNotification =
        $resolvedStatus === "Close" && $previousStatus !== "Close";

    $image1 = uploadFile("upload_image1_by_staff", "", [
        "jpg",
        "jpeg",
        "png",
        "gif",
    ]);
    $image2 = uploadFile("upload_image2_by_staff", "", [
        "jpg",
        "jpeg",
        "png",
        "gif",
    ]);
    $voiceClip = uploadFile("voice_clip_path_by_staff", "audio", [
        "mp3",
        "wav",
        "ogg",
        "m4a",
    ]);

    $updateQuery =
        "UPDATE complaints SET 
                        closed_date = " .
        ($closedDate ? "'$closedDate'" : "NULL") .
        ", 
                        resolved_status = " .
        ($resolvedStatus ? "'$resolvedStatus'" : "NULL") .
        ", 
                        is_closed = " .
        ($isClosed ? "'$isClosed'" : "NULL") .
        ", 
                        closed_remarks = " .
        ($closedRemarks ? "'$closedRemarks'" : "NULL") .
        ", 
                        upload_image1_by_staff = " .
        ($image1 ? "'$image1'" : "NULL") .
        ", 
                        upload_image2_by_staff = " .
        ($image2 ? "'$image2'" : "NULL") .
        ", 
                        voice_clip_path_by_staff = " .
        ($voiceClip ? "'$voiceClip'" : "NULL") .
        " 
                    WHERE complaint_id = '$complaintId'";

    if (mysql_query($updateQuery, $link)) {
        http_response_code(200);
        echo json_encode(["message" => "Complaint updated successfully."]);

        if ($shouldSendNotification) {
            try {
                $tokenQuery = "SELECT user_id,role_id,device_token FROM user_device_tokens WHERE user_id = (SELECT created_for FROM complaints WHERE complaint_id = '$complaintId')";

                $tokenResult = mysql_query($tokenQuery, $link);

                if (mysql_num_rows($tokenResult) > 0) {
                    $accessToken = getFirebaseAccessToken();
                    $notificationPayload = [
                        "title" => "Complaint Closed",
                        "body" =>
                            "A complaint has been marked as resolved and closed.",
                        "data" => [
                            "route" => "complaint_view",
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
                    echo "No device tokens found for the created user.";
                }
            } catch (Exception $e) {
                http_response_code(500);
                echo "Failed to send notification: " . $e->getMessage();
            }
        }
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to update complaint."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Invalid request method."]);
}

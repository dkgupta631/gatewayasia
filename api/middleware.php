<?php require_once __DIR__ . '/../php_compat.php';
include(__DIR__ . "/php-jwt/Authentication/JWT.php");
include(__DIR__ . "/config_secret.php");
use \JWT;

define('FIREBASE_PROJECT_ID', 'gatewayasia-a634f');


function get_authorization_header() {
    if (function_exists('getallheaders')) {
        $headers = getallheaders();
    } else {
        $headers = apache_request_headers();
    }
    error_log("Request Headers: " . print_r($headers, true));

    if (isset($headers['Authorization'])) {
        return gw_trim($headers['Authorization']);
    } elseif (isset($headers['X-Authorization'])) {
        return gw_trim($headers['X-Authorization']);
    }
    return null;
}

function get_bearer_token() {
    $headers = get_authorization_header();
    error_log("Authorization Header: " . print_r($headers, true));
    
    if (!empty($headers)) {
        if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
            error_log("Token found: " . $matches[1]); 
            return $matches[1];
        }
    }
    return null;
}

function verify_jwt_token() {
    global $secret_key; 
    $jwt = get_bearer_token();
    if ($jwt) {
        try {
            $decoded = JWT::decode($jwt, $secret_key, ['HS256']);
            return $decoded;
        } catch (Exception $e) {
            header('HTTP/1.0 401 Unauthorized');
            echo json_encode(["message" => "Access denied: " . $e->getMessage()]);
            exit();
        }
    }
    header('HTTP/1.0 401 Unauthorized');
    echo json_encode(["message" => "Access denied. No token found."]);
    exit();
}

function createFirebaseJWT() {
    
    $serviceAccountPath = __DIR__ . '/../gatewayasia-a634f-firebase-adminsdk-d4fb1-d3fc93205f.json';
    $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);
    if (!$serviceAccount) {
        throw new Exception("Invalid or missing service account JSON file.");
    }

    $issuedAt = time();
    $expirationTime = gw_num($issuedAt) + 3600; 

    $payload = [
        'iss' => $serviceAccount['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => 'https://oauth2.googleapis.com/token',
        'iat' => $issuedAt,
        'exp' => $expirationTime,
    ];

    $jwt = JWT::encode($payload, $serviceAccount['private_key'], 'RS256');
    return $jwt;
    
}
function getFirebaseAccessToken() {
    
    $jwt = createFirebaseJWT();
    
    $url = "https://oauth2.googleapis.com/token";
    $postFields = [
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt,
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded',
    ]);
    
    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        throw new Exception("Curl error: " . curl_error($ch));
    }
    curl_close($ch);

    $response = json_decode($result, true);
    
    if (isset($response['access_token'])) {
        return $response['access_token'];
    } else {
        throw new Exception("Failed to get access token: " . $result);
    }
}

function sendFirebaseNotification($deviceToken, $accessToken, $notificationPayload) {
    $url = "https://fcm.googleapis.com/v1/projects/" . FIREBASE_PROJECT_ID . "/messages:send";

    $notification = [
        'message' => [
            'token' => $deviceToken,
            'notification' => [
                'title' => $notificationPayload['title'],
                'body' => $notificationPayload['body'],
            ],
            'data' => $notificationPayload['data']
        ]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($notification));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $accessToken,
    ]);

    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        $errorMessage = "Curl error: " . curl_error($ch);
        logNotification($deviceToken, $errorMessage); 
        throw new Exception($errorMessage);
    }
    curl_close($ch);

    $response = json_decode($result, true);

    if (isset($response['name'])) {
        logNotification($deviceToken, "Notification sent successfully.");
        return "Notification sent successfully.";
    } else {
        $errorMessage = "Failed to send notification: " . $result;
        logNotification($deviceToken, $errorMessage);
        throw new Exception($errorMessage);
    }
}


function logNotification($deviceToken, $message) {
    $logFilePath = __DIR__ . '/../logs/notification_logs.txt'; 

    $logMessage = "[" . gw_date("Y-m-d H:i:s") . "] Device Token: $deviceToken, Message: $message" . PHP_EOL;

    //file_put_contents($logFilePath, $logMessage, FILE_APPEND);
}

function storeNotification($notificationData, $ids, $userId, $roleId, $type, $link = null) { if (!$link) { error_log("Failed to store notification: missing argument"); return; }
    
    $notificationDataJson = mysql_real_escape_string(json_encode($notificationData));
    $dataIdsJson = mysql_real_escape_string(json_encode($ids)); 

    $query = "INSERT INTO notifications (notification_data, data_ids, user_id, role_id, read_status, type, created_at) 
              VALUES ('$notificationDataJson', '$dataIdsJson', '$userId', '$roleId', 0, '$type', NOW())";
    
    if (!mysql_query($query, $link)) {
        error_log("Failed to store notification: " . mysql_error($link));
    }
}




?>

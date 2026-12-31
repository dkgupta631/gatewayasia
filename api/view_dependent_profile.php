<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
include("middleware.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        http_response_code(400);
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }
    $data = json_decode(file_get_contents("php://input"));
    $dependent_id = isset($data->dependent_id) ? $data->dependent_id : null;

    if (empty($dependent_id)) {
        $msg = "Dependent ID is required";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }

    $sql = mysql_query("
        SELECT contract_dependencies.depen_name, 
               contract_dependencies.depen_dob, 
               contract_dependencies.depen_gender,
               contract_dependencies.depen_nationality as depen_nationality_id,
               country.nicename AS depen_nationality
        FROM contract_dependencies
        LEFT JOIN country ON contract_dependencies.depen_nationality = country.id
        WHERE contract_dependencies.depen_id = '$dependent_id'
    ", $link);

    if ($row = mysql_fetch_assoc($sql)) {
        $msg = "Profile fetched successfully";
        http_response_code(200);
        echo api_json($row, $msg);
        die();
    } else {
        $msg = "Dependent not found";
        http_response_code(404);
        echo api_json([], $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    http_response_code(500);
    echo api_json([], $msg);
    die();
}
?>

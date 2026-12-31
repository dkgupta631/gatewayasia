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
    $contract_id = $data->contract_id;
    $dependant_id = $data->dependant_id;
    
    $result = [];


    if (empty($contract_id)) {
        http_response_code(400);
        $msg = "Contract ID is required";
        echo api_json($result, $msg);
        die();
    }


    $contractDependencies = [];
    $contractDependenciesQuery = mysql_query("
        SELECT depen_id, depen_name, depen_relation, depen_gender, depen_ph_no, depen_dob, depen_nationality, depen_parking, depen_from_date, depen_to_date, occ_type, status 
        FROM contract_dependencies 
        WHERE contract_id = '$contract_id' AND depen_id='$dependant_id'
    ", $link);

    if ($contractDependenciesQuery) {
        while ($dependencyRow = mysql_fetch_assoc($contractDependenciesQuery)) {

            $nationality_name = null;
            if (!empty($dependencyRow['depen_nationality'])) {
                $countryQuery = mysql_query("
                    SELECT nicename FROM country 
                    WHERE id = '" . $dependencyRow['depen_nationality'] . "'
                ", $link);

                if ($countryQuery && $countryRow = mysql_fetch_assoc($countryQuery)) {
                    $nationality_name = $countryRow['nicename'];
                }
            }

            $parkingData = [];
            if (!empty($dependencyRow['depen_parking'])) {
                $parkingData[] = [
                    'parking_code' => $dependencyRow['depen_parking'],
                    'from_date' => $dependencyRow['depen_from_date'],
                    'to_date' => $dependencyRow['depen_to_date']
                ];
            }

            $contractDependencies[] = [
                'depen_id' => $dependencyRow['depen_id'],
                'depen_name' => $dependencyRow['depen_name'],
                'depen_relation' => $dependencyRow['depen_relation'],
                'depen_gender' => $dependencyRow['depen_gender'],
                'depen_ph_no' => $dependencyRow['depen_ph_no'],
                'depen_dob' => $dependencyRow['depen_dob'],
                'depen_nationality' => $nationality_name,
                'depen_status' => $dependencyRow['status'],
                'occ_type' => $dependencyRow['occ_type'],
                'parking_info' => $parkingData
            ];
        }
    } else {
        $msg = "Failed to fetch contract dependencies: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $result['contract_dependencies'] = $contractDependencies;

    if (!empty($result['contract_dependencies'])) {
        $msg = "Records fetched successfully";
        http_response_code(200);
        echo api_json($result, $msg);
        die();
    } else {
        $msg = "No dependents found for this contract";
        http_response_code(200);
        echo api_json([], $msg);
        die();
    }
} else {
    http_response_code(500);
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    die();
}
?>

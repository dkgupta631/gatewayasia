<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
include("middleware.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

function generate_salt($cost = 10) {
    $salt = sprintf('$2y$%02d$', $cost) . gw_substr(strtr(base64_encode(openssl_random_pseudo_bytes(16)), '+', '.'), 0, 22);
    return $salt;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }
    $data = json_decode(file_get_contents("php://input"));
    $dependent_id = isset($data->dependent_id) ? $data->dependent_id : null;
    $depen_name = isset($data->depen_name) ? $data->depen_name : null;
    $depen_dob = isset($data->depen_dob) ? $data->depen_dob : null;
    $depen_gender = isset($data->depen_gender) ? $data->depen_gender : null;
    $depen_nationality = isset($data->depen_nationality) ? $data->depen_nationality : null;
    $password = isset($data->password) ? $data->password : null;

    if (empty($dependent_id)) {
        $msg = "Dependent ID is required";
        http_response_code(400);
        echo api_json([],$msg);
        die();
    }
    if (empty($depen_gender) || !gw_in_array($depen_gender, ['Male', 'Female'])) {
        
        $msg = "Gender should have one of the following values: Male, Female.";
        http_response_code(400);
        echo api_json([],$msg);
        die();
    }
    

    $update_query = "UPDATE contract_dependencies SET depen_name = '$depen_name', depen_dob = '$depen_dob', depen_gender = '$depen_gender', depen_nationality = '$depen_nationality'";

    if (!empty($password)) {
        $hashed_password = crypt($password, generate_salt());
        $update_query .= ", password = '$hashed_password'";
    }

    $update_query .= " WHERE depen_id = '$dependent_id'";

    if (mysql_query($update_query, $link)) {

        $fetch_query = mysql_query("
            SELECT depen_id,depen_name, depen_dob, depen_gender, depen_nationality 
            FROM contract_dependencies 
            WHERE depen_id = '$dependent_id'
        ", $link);

        if ($updated_data = mysql_fetch_assoc($fetch_query)) {
            $msg = "Dependent details updated successfully";

            $nationality_name = null;
            if (!empty($updated_data['depen_nationality'])) {
                $country_query = mysql_query("
                    SELECT nicename FROM country 
                    WHERE id = '" . $updated_data['depen_nationality'] . "'
                ", $link);

                if ($country_query && $country_row = mysql_fetch_assoc($country_query)) {
                    $updated_data['depen_nationality_name'] = $country_row['nicename'];
                }
            }

            http_response_code(200);
            echo api_json($updated_data, $msg);
            die();
        } else {
            $msg = "Failed to fetch updated data: " . mysql_error($link);
            http_response_code(400);
            echo api_json([], $msg);
            die();
        }
    } else {
        $msg = "Failed to update dependent details: " . mysql_error($link);
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    http_response_code(200);
    echo api_json([], $msg);
    die();
}
?>

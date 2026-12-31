<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = mysql_query("SELECT id, nicename FROM country", $link);
    $countries = [];

    while ($row = mysql_fetch_assoc($sql)) {
        $countries[] = $row;
    }

    if (!empty($countries)) {
        $msg = "Countries fetched successfully";
        echo api_json($countries, $msg);
        die();
    } else {
        $msg = "No countries found";
        echo api_json([], $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    die();
}
?>

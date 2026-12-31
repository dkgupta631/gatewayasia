<?php require_once __DIR__ . '/../php_compat.php';
include("../config.php");
header('Content-type: application/json');


$rol_result = mysql_query("SELECT * FROM roles",$link);
              	while($rol_row = mysql_fetch_array($rol_result)){
              	   $data[] = $rol_row;
              	}
                


echo json_encode([
    'error' => false,
     'data' => $data
     ]);











?>
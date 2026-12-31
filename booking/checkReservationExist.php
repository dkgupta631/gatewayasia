<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

if (isset($_POST['reservation_no'])) {
    $reservation_no = mysql_real_escape_string($_POST['reservation_no']);
    $sql = "SELECT * FROM reservation WHERE reservation_no = '$reservation_no'";
    $result = mysql_query($sql, $link);

    if (mysql_num_rows($result) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Reservation number already exists.']);
    } else {
        echo json_encode(['status' => 'success', 'message' => 'Reservation number is available.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'No reservation number provided.']);
}

mysql_close($link);
?>

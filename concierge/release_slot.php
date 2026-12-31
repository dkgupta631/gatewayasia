<?php require_once __DIR__ . '/../php_compat.php';
include("../config.php");

function incrementSlotCode($slot_code) {
   
    preg_match('/^([A-Z]+)(\d+)$/', $slot_code, $matches);
    $prefix = $matches[1];
    $number = (int)$matches[2] + 1;
    return $prefix . $number;
}

function decrementSlotCode($slot_code) {

    preg_match('/^([A-Z]+)(\d+)$/', $slot_code, $matches);
    $prefix = $matches[1];
    $number = (int)$matches[2] - 1;
    return $prefix . $number;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $slot_code = $_POST['slot_code'];
    $contract_id = $_POST['contract_id'];

    $allocation_query = "
        SELECT * FROM parking_allocations 
        WHERE contractid = '$contract_id' 
        AND '$slot_code' BETWEEN from_slot AND to_slot
    ";
    $allocation_result = mysql_query($allocation_query, $link);

    if ($allocation_row = mysql_fetch_array($allocation_result)) {
        $from_slot = $allocation_row['from_slot'];
        $to_slot = $allocation_row['to_slot'];

        if ($from_slot === $to_slot && $slot_code === $from_slot) {
            $delete_query = "
                DELETE FROM parking_allocations 
                WHERE contractid = '$contract_id' 
                AND from_slot = '$from_slot' 
                AND to_slot = '$to_slot'
            ";
            mysql_query($delete_query, $link);
        } elseif ($slot_code === $from_slot) {
            $next_slot = incrementSlotCode($from_slot);
            $update_query = "
                UPDATE parking_allocations 
                SET from_slot = '$next_slot' 
                WHERE contractid = '$contract_id' 
                AND from_slot = '$from_slot' 
                AND to_slot = '$to_slot'
            ";
            mysql_query($update_query, $link);
        } elseif ($slot_code === $to_slot) {
            $prev_slot = decrementSlotCode($to_slot);
            $update_query = "
                UPDATE parking_allocations 
                SET to_slot = '$prev_slot' 
                WHERE contractid = '$contract_id' 
                AND from_slot = '$from_slot' 
                AND to_slot = '$to_slot'
            ";
            mysql_query($update_query, $link);
        } else {
            $next_slot = incrementSlotCode($slot_code);
            $prev_slot = decrementSlotCode($slot_code);

            $update_query = "
                UPDATE parking_allocations 
                SET to_slot = '$prev_slot' 
                WHERE contractid = '$contract_id' 
                AND from_slot = '$from_slot' 
                AND to_slot = '$to_slot'
            ";
            mysql_query($update_query, $link);

            $insert_query = "
                INSERT INTO parking_allocations (contractid, fcid, from_slot, to_slot) 
                VALUES ('$contract_id', '{$allocation_row['fcid']}', '$next_slot', '$to_slot')
            ";
            mysql_query($insert_query, $link);
        }
        echo "Slot released successfully!";
    } else {
        echo "Slot not found or already released.";
    }
}
?>

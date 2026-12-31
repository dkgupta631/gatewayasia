<?php require_once __DIR__ . '/../../php_compat.php';
if (!isset($link)) { require_once __DIR__.'/../../config.php'; }
if (session_id()==='') { session_start(); }

function gateway_reservation_unit_scope($alias) {
    if (function_exists('get_complex_query')) { return get_complex_query($alias); }
    $role=isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
    if($role===1) {
        $ids=gw_array_filter(gw_array_map('intval',isset($_SESSION['building_ids']) ? (array)$_SESSION['building_ids'] : array()));
        return $ids ? $alias.'.bldid IN ('.gw_implode(',',$ids).')' : '1=0';
    }
    if(gw_num($role)>5) { require_once __DIR__.'/../../gw_staff_access.php'; return gw_staff_building_scope($alias.'.bldid'); }
    return gw_num($role)>0 ? '1=1' : '1=0';
}
function gateway_reservation_available_units($subdivision,$from,$to,$reservation,$lead,$link,$unit=0,$lock=false,$reservationType='rental') {
    $reservationType=strtolower(gw_trim((string)$reservationType));
    if(!gw_in_array($reservationType,array('sale','deal','rental','rent'),true)) throw new InvalidArgumentException('Choose a valid reservation type.');
    $isSale=gw_in_array($reservationType,array('sale','deal'),true);
    // Rental and sale availability are independent: a sold unit can still be
    // rented out, so only reservations/contracts of the same kind block it.
    $sameTypes=$isSale ? "'sale','deal'" : "'rental','rent'";
    foreach(array($from,$to) as $value) {
        $date=DateTime::createFromFormat('!Y-m-d',(string)$value);
        if(!$date || $date->format('Y-m-d')!==$value) throw new InvalidArgumentException('Choose valid reservation dates.');
    }
    if(gw_rel($from, '>', $to)) throw new InvalidArgumentException('From Date must not follow To Date.');
    $from=mysql_real_escape_string($from,$link); $to=mysql_real_escape_string($to,$link);
    $ownSelectedUnit=0;
    if($reservation) {
        $own=mysql_query('SELECT reserve_id,ddlUnitNo,status,history_to_date,reservation_type FROM reservation WHERE reserve_id='.(int)$reservation.' AND lead_id='.(int)$lead,$link);
        if(!$own) throw new RuntimeException(mysql_error($link));
        $ownRow=mysql_fetch_assoc($own);
        if(!$ownRow) $reservation=0;
        elseif(strtolower($ownRow['status'])==='active' && gw_rel($ownRow['history_to_date'], '>=', gw_date('Y-m-d')) && gw_in_array(strtolower($ownRow['reservation_type']),$isSale ? array('sale','deal') : array('rental','rent'),true)) $ownSelectedUnit=(int)$ownRow['ddlUnitNo'];
    }
    $scope=gateway_reservation_unit_scope('b');
    $sql="SELECT u.uid AS id,u.unit_no AS name FROM tbl_add_unit u
      JOIN tbl_add_building_info b ON b.bldid=u.building_id
      WHERE CAST(TRIM(u.building_floor_id) AS UNSIGNED)=".(int)$subdivision." AND (".$scope.")";
    if($unit) $sql.=' AND u.uid='.(int)$unit;
    if($lock) {
        $locked=mysql_query($sql.' FOR UPDATE',$link);
        if(!$locked) throw new RuntimeException(mysql_error($link));
        if(!mysql_num_rows($locked)) return array();
    }
    $availableStatus=$isSale ? "LOWER(TRIM(u.sale_status))='available for sale'" : "(CASE WHEN u.rent_status IN (1,2,3) THEN u.rent_status ELSE u.availability_status END)=1";
    $sql.=" AND ((".$availableStatus.") OR u.uid=".$ownSelectedUnit.")
      AND NOT EXISTS (SELECT 1 FROM reservation r WHERE r.ddlUnitNo=u.uid AND r.reserve_id<>".(int)$reservation."
      AND LOWER(r.status)='active' AND LOWER(r.reservation_type) IN (".$sameTypes.") AND r.historydate<='$to' AND r.history_to_date>='$from')
      AND NOT EXISTS (SELECT 1 FROM tbl_contract c
        LEFT JOIN tbl_checklist_history h ON h.checlist_his_id=c.contract_booking_id
        LEFT JOIN contract_unit_history ch ON ch.cuh_id=(SELECT MAX(cx.cuh_id) FROM contract_unit_history cx WHERE cx.contract_id=c.contract_id)
        WHERE COALESCE(NULLIF(ch.unit,0),NULLIF(c.contract_entity_id,0),NULLIF(h.history_unit,0))=u.uid
        AND c.c_status=1 AND LOWER(c.contract_type) IN (".$sameTypes.") AND COALESCE(c.contract_extension,0)<>2
        AND c.contract_checkin<='$to' AND (c.contract_check_out IS NULL OR c.contract_check_out='0000-00-00' OR c.contract_check_out>='$from'))
      ORDER BY u.uid";
    $result=mysql_query($sql,$link);
    if(!$result) throw new RuntimeException(mysql_error($link));
    $units=array(); while($row=mysql_fetch_assoc($result)) $units[]=$row;
    return $units;
}
if(empty($gatewayReservationLookupOnly)) {
    header('Content-Type: application/json; charset=utf-8');
    if(empty($_SESSION['objLogin'])) { http_response_code(401); echo '[]'; exit; }
    try {
        echo json_encode(gateway_reservation_available_units(
            isset($_POST['subdivision_id']) ? (int)$_POST['subdivision_id'] : 0,
            isset($_POST['from_date']) ? $_POST['from_date'] : '', isset($_POST['to_date']) ? $_POST['to_date'] : '',
            isset($_POST['reserve_no']) ? (int)$_POST['reserve_no'] : 0,
            isset($_POST['lead_id']) ? (int)$_POST['lead_id'] : 0,$link,0,false,isset($_POST['reserve_type']) ? $_POST['reserve_type'] : 'sale'));
    } catch(InvalidArgumentException $e) { http_response_code(422); echo '[]'; }
      catch(RuntimeException $e) { error_log('Reservation unit lookup failed: '.$e->getMessage()); http_response_code(500); echo '[]'; }
}

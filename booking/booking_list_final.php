<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
function gateway_legacy_contract_destination($get,$link) {
    $type=isset($get['his_type']) ? strtolower(gw_trim((string)$get['his_type'])) : (isset($get['type']) ? strtolower(gw_trim((string)$get['type'])) : '');
    $status=isset($get['con_sts']) ? strtolower(gw_trim((string)$get['con_sts'])) : 'active';
    $filters=array('type'=>gw_in_array($type,array('rental','deal'),true) ? $type : '','status'=>gw_in_array($status,array('active','expired','terminated','closed','ended','draft'),true) ? $status : '');
    $mutation=false;
    foreach(array('del_id','deal_del_id') as $key) { if(!empty($get[$key])) { $filters['contract_id']=gw_max(0,(int)$get[$key]);$mutation=true; } }
    if(!empty($get['chk_his'])) { $filters['deal_id']=gw_max(0,(int)$get['chk_his']);$mutation=true; }
    if($mutation) { $filters['status']='';$filters['legacy_action']=1;return WEB_URL.'contract/contract_list.php?'.http_build_query($filters); }
    if($type==='hotel') { return false; }
    $booking=isset($get['check_his_id']) ? gw_max(0,(int)$get['check_his_id']) : 0;
    if($booking) {
        $result=mysql_query('SELECT t.contract_type,h.history_type,h.checklist_forin_id FROM tbl_checklist_history h LEFT JOIN tbl_contract t ON t.contract_booking_id=h.checlist_his_id WHERE h.checlist_his_id='.$booking,$link);
        if(!$result) { throw new RuntimeException('Unable to open the selected booking.'); }
        $types=array();$bookingRow=false;
        while($row=mysql_fetch_assoc($result)) { $bookingRow=$row;if(!empty($row['contract_type']))$types[$row['contract_type']]=true; }
        if(isset($types['hotel'])) { return false; }
        if(!$types && $bookingRow) {
            return WEB_URL.'booking/checklist.php?'.http_build_query(array('srh_show_type'=>'Deal','con_sts'=>'Generate','type'=>strtolower($bookingRow['history_type'])==='rental'?'rental':'deal','dlid'=>(int)$bookingRow['checklist_forin_id']));
        }
        $filters['booking_id']=$booking;
        $filters['type']=gw_count($types)===1 ? (string)gw_key($types) : '';
        if(!isset($get['con_sts']))$filters['status']='';
    }
    foreach(array('lead_id'=>'lead_id','checklist_id'=>'lead_id','dlid'=>'deal_id','srh_complex'=>'building_id','srh_floor'=>'sub_division_id','srh_unit'=>'unit_id') as $old=>$new) { if(isset($get[$old]) && ctype_digit((string)$get[$old]) && (int)$get[$old]>0)$filters[$new]=(int)$get[$old]; }
    // "View Contracts" links carry only checklist_id: open that lead's contracts, of its one type when it has one.
    if($filters['type']==='' && !empty($filters['lead_id'])) {
        $leadTypes=mysql_query('SELECT DISTINCT t.contract_type FROM tbl_contract t INNER JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id INNER JOIN tbl_call_checklist l ON l.call_checklist_id=h.checklist_forin_id WHERE (l.call_checklist_id='.(int)$filters['lead_id'].' OR l.lead_id='.(int)$filters['lead_id'].") AND t.contract_type IN ('rental','deal')",$link);
        if($leadTypes && mysql_num_rows($leadTypes)===1) { $leadType=mysql_fetch_assoc($leadTypes);$filters['type']=$leadType['contract_type']; }
    }
    if(gw_in_array($status,array('generate','reserved','adjustment'),true)) {
        $bookingFilters=array('srh_show_type'=>'Deal','con_sts'=>ucfirst($status),'type'=>$filters['type']==='rental'?'rental':'deal');
        foreach(array('lead_id'=>'lead_id','deal_id'=>'dlid','building_id'=>'srh_complex','sub_division_id'=>'srh_floor','unit_id'=>'srh_unit') as $old=>$new) { if(isset($filters[$old]))$bookingFilters[$new]=$filters[$old]; }
        return WEB_URL.'booking/checklist.php?'.http_build_query($bookingFilters);
    }
    return WEB_URL.'contract/contract_list.php?'.http_build_query($filters);
}
if(!empty($_POST)) { http_response_code(405); echo 'Use the contract list action forms.'; exit; }
$gateway_legacy_destination=gateway_legacy_contract_destination($_GET,$link);
if($gateway_legacy_destination!==false) { header('Location: '.$gateway_legacy_destination); exit; }

 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

$gatewayCanCheckIn=(int)$_SESSION['login_type']===5 || (isset($accs_row['edit']) && (int)$accs_row['edit']===1);
if (empty($_SESSION['gateway_check_in_token'])) { $_SESSION['gateway_check_in_token'] = bin2hex(openssl_random_pseudo_bytes(32)); }
$form_url = WEB_URL . "booking/booking_list_final.php";

$switch_url = WEB_URL . "booking/booking_list_final.php";

function contract_relationship_badge($contract_row) {
  if(!empty($contract_row['master_contract_id'])) {
    return '<span class="label label-info">SUB CONTRACT</span>';
  }

  // Contracts are master contracts by default.  Only records linked to a
  // master contract are sub contracts; this also labels existing contracts
  // created before the relationship flags were introduced.
  return '<span class="label label-primary">MASTER CONTRACT</span>';
}

function contract_days_to_expire($contract_row) {
  $contract_end = isset($contract_row['contract_check_out']) ? gw_trim((string)$contract_row['contract_check_out']) : '';
  if($contract_end === '' || gw_strtotime($contract_end) === false) {
    return '---';
  }

  return (string)gw_max(0, (int)((gw_strtotime($contract_end) - gw_strtotime(gw_date('Y-m-d'))) / 86400));
}

function contract_relationship_actions($contract_row) {
  global $gatewayCanCheckIn;
  if(empty($contract_row['contract_id'])) {
    return;
  }

  $contract_id = (int)$contract_row['contract_id'];
  if ((int)$contract_row['inhouse_status'] === 1) {
    echo '<span class="label label-success">Hand Over Complete</span> ';
  } elseif ($gatewayCanCheckIn && (int)$contract_row['c_status'] === 1) {
    echo '<button type="button" class="btn btn-success gateway-check-in" data-contract="'.$contract_id.'"'.(empty($contract_row['contract_generated_status']) ? ' disabled title="Generate the contract first"' : '').'>Add to Check In</button> ';
  }
  if(empty($contract_row['master_contract_id'])) {
    $modal_id = 'sub_contract_modal_' . $contract_id;
    $escape = function($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
    echo '<a class="btn btn-info" data-toggle="modal" href="#' . $modal_id . '">Generate Sub Contract</a>';
    echo '<div class="modal fade" id="' . $modal_id . '" tabindex="-1" role="dialog"><div class="modal-dialog"><div class="modal-content">';
    echo '<form method="post" action="' . WEB_URL . 'contract/generate_sub_contract.php">';
    echo '<div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Generate Sub Contract</h4></div>';
    echo '<div class="modal-body">';
    echo '<h4>Lead Plan Details</h4><p><b>Client:</b> ' . $escape($contract_row['checklist_salutation'] . ' ' . $contract_row['checklist_name']) . '<br><b>Contact:</b> ' . $escape($contract_row['checklist_contact_no']) . '<br><b>Type:</b> ' . $escape($contract_row['history_type']) . '</p>';
    echo '<h4>Unit Details</h4><p>' . $escape($contract_row['complex']) . ' / ' . $escape($contract_row['flr_no']) . ' / ' . $escape($contract_row['unit_no']) . '</p>';
    echo '<h4>Contract History</h4><p><b>From:</b> ' . $escape($contract_row['history_date']) . '<br><b>To:</b> ' . $escape($contract_row['history_to_date']) . '<br><b>Status:</b> ' . $escape($contract_row['history_status']) . '</p>';
    echo '<p>The new contract will retain these details and receive the next sub-contract number.</p></div>';
    echo '<div class="modal-footer"><input type="hidden" name="master_contract_id" value="' . $contract_id . '"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-info">Generate Sub Contract</button></div>';
    echo '</form></div></div></div>';
  }
}

$his_ststs = ['confirmed', 'reserved',''];
$his_ststs = gw_implode("','", $his_ststs);

?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['del_id']) && $_GET['del_id'] != '' && gw_num($_GET['del_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $c_delete_qry = mysql_query("SELECT tbl_checklist_history.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status IN ('".$his_ststs."') AND tbl_contract.contract_id=".$_GET['del_id']);
  if($c_del_qryy = mysql_fetch_array($c_delete_qry)) {
    if(isset($c_del_qryy['contract_deposit']) && gw_num($c_del_qryy['contract_deposit']) == 0) {
      $sqlx= "DELETE FROM `tbl_contract` WHERE contract_id = ".$_GET['del_id'];
      mysql_query($sqlx,$link); 

      $sqlwx= "DELETE FROM `deposit_history` WHERE contract_id = ".$_GET['del_id'];
      mysql_query($sqlwx,$link); 

      $sqly= "DELETE FROM `tbl_checklist_history` WHERE checlist_his_id = ".$c_del_qryy['checlist_his_id'];
      mysql_query($sqly,$link); 

      $sqlz= "DELETE FROM `tbl_call_checklist` WHERE call_checklist_id = ".$c_del_qryy['checklist_forin_id'];
      mysql_query($sqlz,$link);

      $d_i_ids = [];
      $d_inv_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.lead_id=".$c_del_qryy['checklist_forin_id']);
      while ($d_iall_row = mysql_fetch_array($d_inv_all_qry)) {
        gw_array_push($d_i_ids, $d_iall_row['invoice_id']);
      } 

      if(isset($d_i_ids) && gw_count($d_i_ids) != 0) {
        $i_ids = gw_implode("','", $d_i_ids);
        $d_i_sqlx= "DELETE FROM `invoice` WHERE invoice_id IN ('".$i_ids."')";
        mysql_query($d_r_sqlx,$link);

        $d_id_sqlx= "DELETE FROM `invoice_details` WHERE invoice_id IN ('".$i_ids."')";
        mysql_query($d_rd_sqlx,$link); 

        $d_r_ids = [];
        $d_rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id IN ('".$i_ids."')");
        while ($d_rall_row = mysql_fetch_array($d_rec_all_qry)) {
          gw_array_push($d_r_ids, $d_rall_row['receipt_id']);
        }

        if(isset($d_r_ids) && gw_count($d_r_ids) != 0) {
          $ids = gw_implode("','", $d_r_ids);
          $d_r_sqlx= "DELETE FROM `receipt` WHERE receipt_id IN ('".$ids."')";
          mysql_query($d_r_sqlx,$link);

          $d_rd_sqlx= "DELETE FROM `receipt_details` WHERE receipt_id IN ('".$ids."')";
          mysql_query($d_rd_sqlx,$link); 
        }
      }

      $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$c_del_qryy['history_unit']."'";  
      mysql_query($sqllead_unt_up,$link);  

      $delinfo = 'block';
    }
  }

  /*$sqlx= "DELETE FROM `tbl_contract` WHERE contract_id = ".$_GET['del_id'];
  mysql_query($sqlx,$link); */

  /*$sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$_GET['id'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$_GET['id'];
  mysql_query($sqlz,$link); */
  // $delinfo = 'block';
}

if(isset($_GET['deal_del_id']) && $_GET['deal_del_id'] != '' && gw_num($_GET['deal_del_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $delete_qry = mysql_query("SELECT tbl_checklist_history.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status IN ('".$his_ststs."') AND tbl_contract.contract_id=".$_GET['deal_del_id']);
  if($del_qryy = mysql_fetch_array($delete_qry)) {
    if(isset($del_qryy['contract_deposit']) && gw_num($del_qryy['contract_deposit']) == 0) {
      $sqlx= "DELETE FROM `tbl_contract` WHERE contract_id = ".$_GET['deal_del_id'];
      mysql_query($sqlx,$link); 

      $sqlwx= "DELETE FROM `deposit_history` WHERE contract_id = ".$_GET['deal_del_id'];
      mysql_query($sqlwx,$link); 

      $sqly= "DELETE FROM `tbl_checklist_history` WHERE checlist_his_id = ".$del_qryy['checlist_his_id'];
      mysql_query($sqly,$link); 

      $sqlz= "DELETE FROM `tbl_call_checklist` WHERE call_checklist_id = ".$del_qryy['checklist_forin_id'];
      mysql_query($sqlz,$link);

      $d_i_ids = [];
      $d_inv_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.lead_id=".$del_qryy['checklist_forin_id']);
      while ($d_iall_row = mysql_fetch_array($d_inv_all_qry)) {
        gw_array_push($d_i_ids, $d_iall_row['invoice_id']);
      } 

      if(isset($d_i_ids) && gw_count($d_i_ids) != 0) {
        $i_ids = gw_implode("','", $d_i_ids);
        $d_i_sqlx= "DELETE FROM `invoice` WHERE invoice_id IN ('".$i_ids."')";
        mysql_query($d_r_sqlx,$link);

        $d_id_sqlx= "DELETE FROM `invoice_details` WHERE invoice_id IN ('".$i_ids."')";
        mysql_query($d_rd_sqlx,$link); 

        $d_r_ids = [];
        $d_rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id IN ('".$i_ids."')");
        while ($d_rall_row = mysql_fetch_array($d_rec_all_qry)) {
          gw_array_push($d_r_ids, $d_rall_row['receipt_id']);
        }

        if(isset($d_r_ids) && gw_count($d_r_ids) != 0) {
          $ids = gw_implode("','", $d_r_ids);
          $d_r_sqlx= "DELETE FROM `receipt` WHERE receipt_id IN ('".$ids."')";
          mysql_query($d_r_sqlx,$link);

          $d_rd_sqlx= "DELETE FROM `receipt_details` WHERE receipt_id IN ('".$ids."')";
          mysql_query($d_rd_sqlx,$link); 
        }
      }

      $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$del_qryy['history_unit']."'";  
      mysql_query($sqllead_unt_up,$link);  

      $delinfo = 'block';
    }
  }


  /*$sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$_GET['id'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$_GET['id'];
  mysql_query($sqlz,$link); */
  
}

if(isset($_GET['chk_his']) && $_GET['chk_his']) {
  if(isset($_GET['type']) && $_GET['type']) {
    $type_dr = "deal";
    if($_GET['type'] == "deal") {
      $type_dr = "rental";
    }

    $update_deal_type = "UPDATE `tbl_checklist_history` SET `history_type`='".$type_dr."' WHERE checklist_forin_id='".$_GET['chk_his']."'";
    if(mysql_query($update_deal_type,$link)) {
      $addinfo = 'block';
      $msg = 'Switch Successfully';
    } else {
      $addinfo = 'block';
      $msg = "Switch Failed";
    }
  }
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_building_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_building_successfully'];
}
?>

<?php  
        $hs_type_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $cnt_sts_qry='';
        $hs_gun_qry='';
        $history_type_where='';

        if(isset($_GET['con_sts']) && $_GET['con_sts']) {} else {
          /*
           * A View Contract link targets one known history row. Do not
           * silently turn that link into an Active-only search.
           */
          $_GET['con_sts'] = (isset($_GET['check_his_id']) && (int)$_GET['check_his_id'] > 0) ? '' : 'Active';
        }

        if(isset($_GET['srh_history_type']) && $_GET['srh_history_type']){
          $requested_history_type = strtolower(gw_trim($_GET['srh_history_type']));
          /*
           * Keep the Type filter tied to the checklist-history record.  The
           * contract table has had different schemas between installations,
           * so an unqualified history_type from SELECT * is not dependable.
           */
          if($requested_history_type == 'rental') {
            $history_type_where = " AND LOWER(TRIM(tbl_checklist_history.history_type)) IN ('rental','rent')";
          } elseif($requested_history_type == 'deal') {
            $history_type_where = " AND LOWER(TRIM(tbl_checklist_history.history_type)) IN ('deal','sale','scon')";
          }
        }

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }else{
            if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
                if(!empty($_SESSION['building_id'])){
                    $hs_clx_qry = " AND tbl_add_building_info.bldid=".$_SESSION['building_id'];
                }else{
                    $hs_clx_qry = '';
                }
            }
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_contract_status']) && $_GET['srh_contract_status']){
          if(gw_num($_GET['srh_contract_status']) == 2) {
            $_GET['srh_contract_status'] = 0;
          }

          $cnt_sts_qry=" AND tbl_contract.contract_status='".$_GET['srh_contract_status']."'";
        }

        if($_GET['checklist_id']){
          $wherecondition=" AND tbl_checklist_history.checklist_forin_id='".$_GET['checklist_id']."'";
        }else{
          $wherecondition='';
        }

        if(isset($_GET['his_type']) && $_GET['his_type']){
          $switch_url.= '?his_type='.$_GET['his_type'];
          if($_GET['his_type'] == "closed") {
            $his_type_qry=" AND tbl_contract.c_status=3";
          } else {
            $his_type_qry=" AND tbl_checklist_history.history_type='".$_GET['his_type']."'";
          }
        }else{
          $switch_url.= '?his_type=';
          $his_type_qry='';
        }

        if($_GET['owner']){
          $ownerwherecondition = " AND tbl_contract.contract_current_renter_or_owner='".$_GET['owner']."' AND tbl_contract.contract_type='sale'";
        }else{
          $ownerwherecondition ="";
        }

         if($_GET['renter']){
          $renterherecondition = " AND tbl_contract.contract_current_renter_or_owner='".$_GET['renter']."' AND tbl_contract.contract_type='rental'";
        }else{
          $renterherecondition ="";
        }

        if(isset($_GET['srh_guest']) && $_GET['srh_guest']){
          $hs_gun_qry=" AND tbl_call_checklist.guest_name LIKE '%".$_GET['srh_guest']."%'";
        }
        
        $result = mysql_query("SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building WHERE 1=1".$wherecondition.$ownerwherecondition.$renterherecondition.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$his_type_qry.$cnt_sts_qry.$hs_gun_qry." ORDER BY tbl_checklist_history.history_date DESC LIMIT 1");

        $row_final = array();
        if(isset($_GET['checklist_id']) && $_GET['checklist_id']){
          $row_final = mysql_fetch_array($result);
        }
        // print_r($row_final);die();
        
        // echo "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building WHERE tbl_checklist_history.history_status IN ('".$his_ststs."')".$wherecondition.$ownerwherecondition.$renterherecondition.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.checlist_his_id DESC";die();
      ?>
<!-- Content Header (Page header) -->
<style>
      .dt-none button.dt-button{
    background:#cb4d4d ;
}

.dt-none .dataTables_wrapper .dataTables_filter {
    margin:10px 0 !important;
}
.dt-none .dataTables_filter label{
   color:#222 !important;
   margin-bottom:20px;
}
.dt-none .dataTables_info{
   color:#ccc !important;
}
.dt-none .classforfilterserach{
    position:unset ;
    display:flex;
    justify-content:center;
}
.dt-none .dataTables_paginate .paginate_button:hover{
  background:unset !important;
  background-color:unset !important;
  
}
/*.dt-none .dataTables_paginate .paginate_button{*/
/* border:1px solid #ccc !important;*/
/* padding:0 !important;*/
/* margin-right:13px;*/
/*}*/
/*.dt-none .pagination li a{*/
/*background: transparent !important;*/
/* color:#ccc !important;*/
/* border-color: #ccc !important;*/
/*}*/
.dt-none .dataTables_wrapper{
    overflow: unset !important;
    overflow-x: unset !important;
}
.btn-primary{
    background:#5d7fd2 !important;
}
/*td a {*/
/*    color:#ccc;*/
/*}*/

@media screen and (max-width:998px){
    .dt-none .dataTables_wrapper{
    overflow: auto !important;
    overflow-x: auto !important;
}
}
</style>
<section class="content-header ">
  <h1>Contract List</h1>

  <div class="gj_al_con_filt_div">
    <div class="gj_consrh_sts_div">
        <button type="button" data-val="Active" class="btn btn-success gj_act_con_sts <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Active") { echo 'gj_btn_actived'; } ?>">Active</button>
        <button type="button" data-val="Expired" class="btn btn-warning gj_exp_con_sts <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Expired") { echo 'gj_btn_actived'; } ?>">Expired</button>
        <button type="button" data-val="Terminated" class="btn btn-danger gj_ter_con_sts <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Terminated") { echo 'gj_btn_actived'; } ?>">Terminated</button>
        <button type="button" data-val="Closed" class="btn btn-primary gj_clo_con_sts <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Closed") { echo 'gj_btn_actived'; } ?>">Closed</button>
    </div>
  </div>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>

    <?php if(isset($_GET['checklist_id']) && $_GET['checklist_id']){ ?>
      <li><a href="<?php echo WEB_URL?>booking/checklist.php">Leads</a></li>
      
      <li class="active">View Contract</li>
    <?php }else{ ?>
      <li class="active">Contract List</li>
    <?php } ?>

  </ol>
</section>
<!-- Main content -->
<section class="content gj_all_contract_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">

            <?php 
              $build_id = 0; 
              if(isset($row_final['histor_building']) && $row_final['histor_building']){
                $build_id = $row_final['histor_building'];
              } else {
                if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                  $build_id = $_GET['srh_complex'];
                }                
              }

              if($build_id) {
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(gw_eq($build_id,$buildrow_se['bldid'])){
                    echo '<li class="active"><a href="javascript:void(0);">'.$buildrow_se['name'].'</a></li>';
                  }
                }
              }

              $flr_id = 0; 
              if(isset($row_final['history_floor']) && $row_final['history_floor']){
                $flr_id = $row_final['history_floor'];
              } else {
                if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
                  $flr_id = $_GET['srh_floor'];
                }                
              }

              if($flr_id){
                $result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_floor_id = '".$flr_id."'",$link);

                if($flr_res = mysql_fetch_array($result_all_floor_array)){
                  echo '<li class="active"><a href="javascript:void(0);">'.$flr_res['floor_no'].'</a></li>';
                }
              }

              $unt_id = 0; 
              if(isset($row_final['history_unit']) && $row_final['history_unit']){
                $unt_id = $row_final['history_unit'];
              } else {
                if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                  $unt_id = $_GET['srh_unit'];
                }                
              }

              if($unt_id){
                $result_all_unit_array = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.uid = ".$unt_id,$link);

                if($unt_res = mysql_fetch_array($result_all_unit_array)){
                  echo '<li class="active"><a href="javascript:void(0);">'.$unt_res['unit_no'].'</a></li>';
                }
              }
            ?>
          </ol>
        </div>
      </div>


      <!-- /.box-header -->
      <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" >
        <div class="gj_filt_unit gj_filt_lead">
          <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" id="gj_filt_form">
            <select id="gj_srh_history_type" name="srh_history_type" class="srh_history_type" style="width:15%;">
              <option value="">Select Type</option>
              <option <?php if(isset($_GET['srh_history_type']) && $_GET['srh_history_type'] == "rental") { echo "selected"; } ?> value="rental"> Renter </option>
              <option <?php if(isset($_GET['srh_history_type']) && $_GET['srh_history_type'] == "deal") { echo "selected"; } ?> value="deal"> Dealer </option>
            </select>

            <select id="buildingselect" name="srh_complex" class="gj_srh_complex" style="width:15%;">
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option <?php if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'] , $buildrow['bldid'])) { echo "selected"; } ?> value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>

            <select id="floorselect" name="srh_floor" class="gj_srh_floor" style="width:15%;">
              <option value="">Select Sub Division</option>
            </select>

            <input type="hidden" name="floor" value="<?php if(isset($flr_id) && $flr_id) { echo $flr_id; } ?>" class="gj_hdn_floor" style="width:15%;">

            <select id="unitselect" name="srh_unit" class="gj_srh_unit" style="width:15%;">
              <option value="">Select Unit</option>
            </select>

            <select id="gj_srh_contract_status" name="srh_contract_status" class="srh_contract_status" style="width:15%;">
              <option value="">Select Status</option>
              <option <?php if(isset($_GET['srh_contract_status']) && $_GET['srh_contract_status'] == '1') { echo 'selected'; } ?> value="1"> Active </option>
              <option <?php if(isset($_GET['srh_contract_status']) && $_GET['srh_contract_status'] == '2') { echo 'selected'; } ?> value="2"> Expired </option>
            </select>

            <input type="hidden" name="unit" value="<?php if(isset($unt_id) && $unt_id) { echo $unt_id; } ?>" class="gj_hdn_unit" style="width:15%; height:42px;">

            <input type="hidden" name="his_type" value="<?php if(isset($_GET['his_type']) && $_GET['his_type']) { echo $_GET['his_type']; } ?>" class="gj_hdn_his_type" style="width:15%; height:42px;">

            <input type="text" name="srh_guest" value="<?php echo isset($_GET['srh_guest']) ? gw_htmlspecialchars($_GET['srh_guest'], ENT_QUOTES, 'UTF-8') : ''; ?>" class="gj_srh_guest" placeholder="Guest Name" style="width:15%; height:42px;">

            <input type="hidden" name="con_sts" value="<?php if(isset($_GET['con_sts']) && $_GET['con_sts']) { echo $_GET['con_sts']; } ?>" class="gj_srh_con_sts" style="width:15%; height:42px;">

            <input type="hidden" name="checklist_id" value="<?php if(isset($_GET['checklist_id']) && $_GET['checklist_id']) { echo $_GET['checklist_id']; } ?>" class="gj_srh_checklist_id" style="width:15%; height:42px;"> 

            <button type="submit" class="btn btn-primary gj_srh_unit_but" style="height:38px;">Submit</button>
          </form>
        </div>

        <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
              <th>Contract No / Type / Days to Expire</th>
              <th>Master or Sub</th>
              <th>Client Name</th>
              <th>Contact No</th>
              <th>Unit Details</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            
            if(gw_num($role_qu['role_id']) == 15 OR gw_num($role_qu['asigned_role_id']) == 15){
                
            $where_user="";    
            //echo     $user_id;
            $con_qry = "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name,tbl_call_checklist.checklist_contact_no,tbl_add_unit.unit_no,tbl_add_owner.o_name, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE 1=1".$where_user.$wherecondition.$ownerwherecondition.$renterherecondition.$history_type_where.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$his_type_qry.$cnt_sts_qry.$hs_gun_qry." ORDER BY tbl_checklist_history.history_date DESC";
            //   echo $con_qry;
            //   die();
            }else{
              /*
               * check_his_id is supplied only from a single-contract link.
               * Treating an absent value as checlist_his_id='' made every
               * normal status/filter search return an empty table.
               */
              $check_his_where = '';
              if(isset($_GET['check_his_id']) && (int)$_GET['check_his_id'] > 0) {
                $check_his_where = " AND tbl_checklist_history.checlist_his_id='".(int)$_GET['check_his_id']."'";
              }
              /*
               * A contract may already have a NULL/changed checklist-history
               * status after it is generated. Contract list filtering must use
               * the actual contract fields, not an obsolete workflow state.
               */
              $history_status_where = '1=1';
              $con_qry = "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name,tbl_call_checklist.checklist_contact_no,tbl_add_unit.unit_no,tbl_add_owner.o_name, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE ".$history_status_where.
                    $check_his_where.
                    $wherecondition.
                    $ownerwherecondition.
                    $renterherecondition.
                    $history_type_where.
                    $hs_type_qry.
                    ($check_his_where ? '' : $hs_clx_qry).
                    $hs_flr_qry.
                    $hs_unt_qry.
                    $his_type_qry.
                    $cnt_sts_qry.
                    $hs_gun_qry.
                    " ORDER BY tbl_checklist_history.history_date DESC";
               //echo $con_qry; die();
            }
              $result_qry = mysql_query($con_qry);
        
        while($row = mysql_fetch_array($result_qry)){
            //die(json_encode(mysql_fetch_array($result_qry)));
          // $image = WEB_URL . 'img/no_image.jpg'; 
          // if(file_exists(ROOT_PATH . '/img/upload/' . $row['building_image']) && $row['building_image'] != ''){
          //  $image = WEB_URL . 'img/upload/' . $row['building_image'];
          // }
         
          $table = 'tbl_add_unit';
          $idcolumn = 'uid';
          $itemurl='unit/viewunit.php?id=';
          $blokandowner = mysql_query("SELECT tbl_add_unit.*, tbl_add_unit.unit_no AS name, tbl_add_unit.unit_image AS image FROM tbl_add_unit WHERE uid='".$row['history_unit']."'");
          
          //$renter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$row['renter_id']."'");
          //$renterdetail = mysql_fetch_array($renter);
          $blockdetail = mysql_fetch_array($blokandowner);

          $now = gw_date('Y-m-d');
          $now_7 = gw_date('Y-m-d',gw_strtotime('-7 days',gw_strtotime($row['contract_check_out'])));
          
          $swch_url = $switch_url.'&chk_his='.$row['checklist_forin_id'].'&type='.$row['history_type'];

          $contract_row_type = '';
          if (!empty($row['history_type'])) {
            $contract_row_type = strtolower(gw_trim((string)$row['history_type']));
          } else if (!empty($row['contract_type'])) {
            $contract_row_type = strtolower(gw_trim((string)$row['contract_type']));
          } else if (isset($_GET['his_type'])) {
            $contract_row_type = strtolower(gw_trim((string)$_GET['his_type']));
          }

          $contractPrefix = 'CON';
          if ($contract_row_type === 'deal' || $contract_row_type === 'sale' || $contract_row_type === 'scon') {
            $contractPrefix = 'SCON';
          } else if ($contract_row_type === 'rental' || $contract_row_type === 'rent' || $contract_row_type === 'rcon') {
            $contractPrefix = 'RCON';
          } else if ($contract_row_type === 'hotel' || $contract_row_type === 'hcon') {
            $contractPrefix = 'HCON';
          }

          $formatted_contract_ref_no = gw_trim((string)$row['contreact_ref_no']);
          if ($formatted_contract_ref_no === '') {
            $formatted_contract_ref_no = $contractPrefix . '/' . gw_date('Y') . '/' . str_pad((int)$row['contract_id'], 3, '0', STR_PAD_LEFT);
          } else {
            $formatted_contract_ref_no = preg_replace('/^CON\//i', $contractPrefix . '/', $formatted_contract_ref_no);
            $formatted_contract_ref_no = preg_replace('/^((R|S|H)-?)?CON\//i', $contractPrefix . '/', $formatted_contract_ref_no);
          }

          if(isset($_GET['con_sts']) && $_GET['con_sts']=="Active" && !empty($row['contreact_ref_no'])){
            if((gw_num($row['contract_extension']) != 2) && (gw_num($row['c_status']) != 3) && !empty($row['contract_id'])){
              if(isset($row['contract_check_out']) && gw_rel($now , '>',  gw_date('Y-m-d', gw_strtotime($row['contract_check_out'])))) {} else { ?>
                <tr>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                  <td>
                   
                    <?php
                      if(isset($row['contract_check_out']) && $row['contract_check_out'] && gw_rel($now , '>=',  $row['contract_check_out'])) {
                        echo '<span class="gj_exp_date" style="color:red;">'.$formatted_contract_ref_no.'</span>';

                        // echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                      } else {
                        echo '<span class="gj_nexp_date">'.$formatted_contract_ref_no.'</span>';
                      }
                      echo ' ' . contract_relationship_badge($row);
                      echo '<span class="contract-days" style="display:none">' . contract_days_to_expire($row) . '</span>';
                    ?>

                    <?php // if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                  </td>

                  <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                    <td>
                      <?php  
                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        $now_time = time(); // or your date as well
                        $con_exp = gw_strtotime($row['contract_check_out']);
                        $exp_con = gw_num($con_exp) - gw_num($now_time);
                        $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                        echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        /*if($exp_con > 0) {
                        } else {
                          echo "------";
                        }*/
                      } else {
                        echo "------";
                      }
                      ?>

                      <p>
                        <?php  
                        if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                          echo gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])).' / ';
                        }

                        if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                          echo gw_date('d-m-Y', gw_strtotime($row['contract_check_out']));                  
                        }
                        ?>
                      </p>
                    </td>
                  <?php } ?>
                  <!-- <td>
                    <?php echo $row['checklist_lead_id']; ?>
                   </td> -->                  

                  <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

                  <td ><?php echo $row['complex']; ?></td>
                  
                  <td ><?php echo $row['flr_no']; ?></td>

                  <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                  
                  <td data-contact="<?php echo gw_htmlspecialchars($row['checklist_contact_no'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                  <!-- <td ><?php echo $row['o_name']; ?></td> -->


                  
                  
                  <!-- <td ><?php echo $row['e_name']; ?></td> -->
                  <td>
                    <?php if($row['contract_generated_status']=='0'){
                      echo '<span class="label label-danger">Contract Not generated</span>';
                    }elseif($row['contract_generated_status']=='1'){ 

                       echo '<span class="label label-success">Contract gnerated</span>';
                    }

                    ?>
                  </td>

                  <td>
                    <?php echo $row['history_type']; ?>
                   </td>

                  <td>
                    <?php if($row['contract_status']=='0'){
                      echo '<span class="label label-danger">Expired</span>';
                    }elseif($row['contract_status']=='1'){ 

                       echo '<span class="label label-success">Active</span>';
                    }
                    ?>

                    <?php if($row['c_status']=='1'){
                       echo '<span class="label label-success">Open</span>';
                    }elseif($row['c_status']=='2'){ 
                       echo '<span class="label label-warning">Ended</span>';
                    }elseif($row['c_status']=='3'){ 
                      echo '<span class="label label-danger">Closed</span>';
                    }
                    ?>
                  </td>
                  <td>
                    <?php if($row['contract_generated_status']=='0'){  ?>
                        <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                          <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                        <?php } ?>
                   <?php }else if($row['contract_generated_status']=='1'){ ?>
                        <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                          <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                          <a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>
                        <?php } ?>

                     <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                     <?php if(!empty($row['history_unit'])) { ?>
                       <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'complain/complainlist.php?srh_unit='.$row['history_unit']; ?>" data-original-title="Compliants">Compliants</a>
                     <?php } ?>
                     <?php contract_relationship_actions($row); ?>
                     <a class="btn btn-success" target="_blank" href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&contractid=<?php echo (int)$row['contract_id']; ?>">View Details</a>
                  <?php } ?>
                   <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                        <?php if(isset($row['contract_template_lang']) && gw_num($row['contract_template_lang'])==2){  ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } else { ?>
                          <!--<!--<a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>-->

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } ?>

                          <!--<a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">-->
                          <!--  <i class="fa fa-file" aria-hidden="true"></i>-->

                          <!--</a>-->

                          <?php if($row['deposit_avilable']=='1'){  ?>
                              <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                          <?php } ?>


                          <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                              <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Contract Documents</h4>
                                  </div>
                                  <div class="modal-body">
                                    <div class="row">
                                      <div class="col-md-6">
                                    <div class="form-group">
                                          <label for="txtFBuilding">Contract Document</label>
                                          <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                              <label for="txtFBuilding">Witness Document</label>
                                              <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                            </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>

                              </div>
                            </div>


                   <?php } ?>
                      <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                      <?php } ?>
                      <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                      <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                        <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>
                      <?php } ?>

                      <!--<a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>-->

                      <!--<a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>-->
                  </td>  
                  
                </tr>
              <?php }
            }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Expired"&& !empty($row['contreact_ref_no'])){
            if((gw_num($row['contract_extension']) != 2) && (gw_num($row['c_status']) != 3)){
              if(isset($row['contract_check_out']) && gw_rel($now , '>',  gw_date('Y-m-d', gw_strtotime($row['contract_check_out'])))) { ?>
                <tr>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                  <td>
                    <?php  
                      if(isset($row['contract_check_out']) && $row['contract_check_out'] && gw_rel($now , '>=',  $row['contract_check_out'])) {
                        echo '<span class="gj_exp_date" style="color:red;">'.$formatted_contract_ref_no.'</span>';

                        echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                      } else {
                        echo '<span class="gj_nexp_date">'.$formatted_contract_ref_no.'</span>';
                      }
                      echo ' ' . contract_relationship_badge($row);
                      echo '<span class="contract-days" style="display:none">' . contract_days_to_expire($row) . '</span>';
                    ?>

                    <?php //if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                  </td>

                  <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                    <td>
                      <?php  
                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        $now_time = time(); // or your date as well
                        $con_exp = gw_strtotime($row['contract_check_out']);
                        $exp_con = gw_num($con_exp) - gw_num($now_time);
                        $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                        echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        /*if($exp_con > 0) {
                        } else {
                          echo "------";
                        }*/
                      } else {
                        echo "------";
                      }
                      ?>

                      <p>
                        <?php  
                        if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                          echo gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])).' / ';
                        }

                        if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                          echo gw_date('d-m-Y', gw_strtotime($row['contract_check_out']));                  
                        }
                        ?>
                      </p>
                    </td>
                  <?php } ?>
                  <!-- <td>
                    <?php echo $row['checklist_lead_id']; ?>
                   </td> -->                  

                  <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

                  <td ><?php echo $row['complex']; ?></td>
                  
                  <td ><?php echo $row['flr_no']; ?></td>

                  <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                  
                  <td data-contact="<?php echo gw_htmlspecialchars($row['checklist_contact_no'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                  <!-- <td ><?php echo $row['o_name']; ?></td> -->


                  
                  
                  <!-- <td ><?php echo $row['e_name']; ?></td> -->
                  <td>
                    <?php if($row['contract_generated_status']=='0'){
                      echo '<span class="label label-danger">Contract Not generated</span>';
                    }elseif($row['contract_generated_status']=='1'){ 

                       echo '<span class="label label-success">Contract gnerated</span>';
                    }

                    ?>
                  </td>

                  <td>
                    <?php echo $row['history_type']; ?>
                   </td>

                  <td>
                    <?php if($row['contract_status']=='0'){
                      echo '<span class="label label-danger">Expired</span>';
                    }elseif($row['contract_status']=='1'){ 

                       echo '<span class="label label-success">Active</span>';
                    }
                    ?>

                    <?php if($row['c_status']=='1'){
                       echo '<span class="label label-success">Open</span>';
                    }elseif($row['c_status']=='2'){ 
                       echo '<span class="label label-warning">Ended</span>';
                    }elseif($row['c_status']=='3'){ 
                      echo '<span class="label label-danger">Closed</span>';
                    }
                    ?>
                  </td>
                  <td>
                    <?php if($row['contract_generated_status']=='0'){  ?>
                        <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                          <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                        <?php } ?>
                   <?php }else if($row['contract_generated_status']=='1'){ ?>
                        <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                          <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                          <a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                        <?php if(!empty($row['history_unit'])) { ?>
                            <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'complain/complainlist.php?srh_unit='.$row['history_unit']; ?>" data-original-title="Compliants">Compliants</a>
                        <?php } ?>
                     <?php contract_relationship_actions($row); ?>
                     <a class="btn btn-success" target="_blank" href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&contractid=<?php echo (int)$row['contract_id']; ?>">View Details</a>
                  <?php } ?>
                   <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                        <?php if(isset($row['contract_template_lang']) && gw_num($row['contract_template_lang'])==2){  ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } else { ?>
                          <!--<a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>-->

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } ?>

                          <!--<a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php //echo $row['contract_id']; ?>">-->
                          <!--  <i class="fa fa-file" aria-hidden="true"></i>-->

                          <!--</a>-->

                          <?php if($row['deposit_avilable']=='1'){  ?>
                              <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                          <?php } ?>


                          <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                              <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Contract Documents</h4>
                                  </div>
                                  <div class="modal-body">
                                    <div class="row">
                                      <div class="col-md-6">
                                    <div class="form-group">
                                          <label for="txtFBuilding">Contract Document</label>
                                          <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                              <label for="txtFBuilding">Witness Document</label>
                                              <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                            </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>

                              </div>
                            </div>


                   <?php } ?>
                      <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                      <?php } ?>
                      <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                      <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                        <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>
                      <?php } ?>

                      <!--<a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>-->

                      <!--<a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>-->
                  </td>  
                  
                </tr>
              <?php }
            }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Terminated"&& !empty($row['contreact_ref_no'])){
            if(gw_num($row['contract_extension']) == 2){ ?>
              <tr>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                <td>
                  <?php  
                    if(isset($row['contract_check_out']) && $row['contract_check_out'] && gw_rel($now , '>=',  $row['contract_check_out'])) {
                      echo '<span class="gj_exp_date" style="color:red;">'.$formatted_contract_ref_no.'</span>';

                      // echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                    } else {
                      echo '<span class="gj_nexp_date">'.$formatted_contract_ref_no.'</span>';
                    }
                    echo ' ' . contract_relationship_badge($row);
                    echo '<span class="contract-days" style="display:none">' . contract_days_to_expire($row) . '</span>';
                  ?>

                  <?php if(gw_num($row['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                </td>

                <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                  <td>
                    <?php  
                    if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                      $now_time = time(); // or your date as well
                      $con_exp = gw_strtotime($row['contract_check_out']);
                      $exp_con = gw_num($con_exp) - gw_num($now_time);
                      $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                      echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                      /*if($exp_con > 0) {
                      } else {
                        echo "------";
                      }*/
                    } else {
                      echo "------";
                    }
                    ?>

                    <p>
                      <?php  
                      if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                        echo gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])).' / ';
                      }

                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        echo gw_date('d-m-Y', gw_strtotime($row['contract_check_out']));                  
                      }
                      ?>
                    </p>
                  </td>
                <?php } ?>
                <!-- <td>
                  <?php echo $row['checklist_lead_id']; ?>
                 </td> -->                  

                <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

                <td ><?php echo $row['complex']; ?></td>
                
                <td ><?php echo $row['flr_no']; ?></td>

                <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                
                <td data-contact="<?php echo gw_htmlspecialchars($row['checklist_contact_no'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                <!-- <td ><?php echo $row['o_name']; ?></td> -->


                
                
                <!-- <td ><?php echo $row['e_name']; ?></td> -->
                <td>
                  <?php if($row['contract_generated_status']=='0'){
                    echo '<span class="label label-danger">Contract Not generated</span>';
                  }elseif($row['contract_generated_status']=='1'){ 

                     echo '<span class="label label-success">Contract gnerated</span>';
                  }

                  ?>
                </td>

                <td>
                 <?php echo $row['history_type']; ?>
                 </td>

                <td>
                  <?php if($row['contract_status']=='0'){
                    echo '<span class="label label-danger">Expired</span>';
                  }elseif($row['contract_status']=='1'){ 

                     echo '<span class="label label-success">Active</span>';
                  }
                  ?>

                  <?php if($row['c_status']=='1'){
                     echo '<span class="label label-success">Open</span>';
                  }elseif($row['c_status']=='2'){ 
                     echo '<span class="label label-warning">Ended</span>';
                  }elseif($row['c_status']=='3'){ 
                    echo '<span class="label label-danger">Closed</span>';
                  }
                  ?>
                </td>
                <td>
                  <?php if($row['contract_generated_status']=='0'){  ?>
                      <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } ?>
                 <?php }else if($row['contract_generated_status']=='1'){ ?>
                      <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                        <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                        <a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>
                      <?php } ?>

                      <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                      <?php if(!empty($row['history_unit'])) { ?>
                        <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'complain/complainlist.php?srh_unit='.$row['history_unit']; ?>" data-original-title="Compliants">Compliants</a>
                      <?php } ?>
                  <?php contract_relationship_actions($row); ?>
                  <a class="btn btn-success" target="_blank" href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&contractid=<?php echo (int)$row['contract_id']; ?>">View Details</a>
                  <?php } ?>
                 <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                      <?php if(isset($row['contract_template_lang']) && gw_num($row['contract_template_lang'])==2){  ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } else { ?>
                          <!--<a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>-->

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } ?>

                        <!--<a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">-->
                        <!--  <i class="fa fa-file" aria-hidden="true"></i>-->

                        <!--</a>-->

                        <?php if($row['deposit_avilable']=='1'){  ?>
                            <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                        <?php } ?>


                        <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                            <div class="modal-dialog">

                              <!-- Modal content-->
                              <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                  <h4 class="modal-title">Contract Documents</h4>
                                </div>
                                <div class="modal-body">
                                  <div class="row">
                                    <div class="col-md-6">
                                  <div class="form-group">
                                        <label for="txtFBuilding">Contract Document</label>
                                        <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                      </div>
                                    </div>
                                    <div class="col-md-6">
                                      <div class="form-group">
                                            <label for="txtFBuilding">Witness Document</label>
                                            <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                          </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                              </div>

                            </div>
                          </div>


                 <?php } ?>
                    <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                    <?php } ?>
                    <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                    <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>
                    <?php } ?>

                    <!--<a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>-->

                    <!--<a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>-->
                </td>  
                
              </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Closed"&& !empty($row['contreact_ref_no'])){
            if(gw_num($row['c_status']) == 3){ ?>
              <tr>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                <td>
                  <?php  
                    if(isset($row['contract_check_out']) && $row['contract_check_out'] && gw_rel($now , '>=',  $row['contract_check_out'])) {
                      echo '<span class="gj_exp_date" style="color:red;">'.$formatted_contract_ref_no.'</span>';

                      // echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                    } else {
                      echo '<span class="gj_nexp_date">'.$formatted_contract_ref_no.'</span>';
                    }
                    echo ' ' . contract_relationship_badge($row);
                    echo '<span class="contract-days" style="display:none">' . contract_days_to_expire($row) . '</span>';
                  ?>

                  <?php //if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                </td>

                <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                  <td>
                    <?php  
                    if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                      $now_time = time(); // or your date as well
                      $con_exp = gw_strtotime($row['contract_check_out']);
                      $exp_con = gw_num($con_exp) - gw_num($now_time);
                      $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                      echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                      /*if($exp_con > 0) {
                      } else {
                        echo "------";
                      }*/
                    } else {
                      echo "------";
                    }
                    ?>

                    <p>
                      <?php  
                      if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                        echo gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])).' / ';
                      }

                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        echo gw_date('d-m-Y', gw_strtotime($row['contract_check_out']));                  
                      }
                      ?>
                    </p>
                  </td>
                <?php } ?>
                <!-- <td>
                  <?php echo $row['checklist_lead_id']; ?>
                 </td> -->                  

                <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

                <td ><?php echo $row['complex']; ?></td>
                
                <td ><?php echo $row['flr_no']; ?></td>

                <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                
                <td data-contact="<?php echo gw_htmlspecialchars($row['checklist_contact_no'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                <!-- <td ><?php echo $row['o_name']; ?></td> -->


                
                
                <!-- <td ><?php echo $row['e_name']; ?></td> -->
                <td>
                  <?php if($row['contract_generated_status']=='0'){
                    echo '<span class="label label-danger">Contract Not generated</span>';
                  }elseif($row['contract_generated_status']=='1'){ 

                     echo '<span class="label label-success">Contract gnerated</span>';
                  }

                  ?>
                </td>

                <td>
                 <?php echo $row['history_type']; ?>
                 </td>

                <td>
                  <?php if($row['contract_status']=='0'){
                    echo '<span class="label label-danger">Expired</span>';
                  }elseif($row['contract_status']=='1'){ 

                     echo '<span class="label label-success">Active</span>';
                  }
                  ?>

                  <?php if($row['c_status']=='1'){
                     echo '<span class="label label-success">Open</span>';
                  }elseif($row['c_status']=='2'){ 
                     echo '<span class="label label-warning">Ended</span>';
                  }elseif($row['c_status']=='3'){ 
                    echo '<span class="label label-danger">Closed</span>';
                  }
                  ?>
                </td>
                <td>
                  <?php if($row['contract_generated_status']=='0'){  ?>
                      <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } ?>
                 <?php }else if($row['contract_generated_status']=='1'){ ?>
                      <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                        <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                        <a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>
                      <?php } ?>

                      <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                      <?php if(!empty($row['history_unit'])) { ?>
                        <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'complain/complainlist.php?srh_unit='.$row['history_unit']; ?>" data-original-title="Compliants">Compliants</a>
                      <?php } ?>
                  <?php contract_relationship_actions($row); ?>
                  <a class="btn btn-success" target="_blank" href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&contractid=<?php echo (int)$row['contract_id']; ?>">View Details</a>
                  <?php } ?>
                 <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                      <?php if(isset($row['contract_template_lang']) && gw_num($row['contract_template_lang'])==2){  ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } else { ?>
                          <!--<a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>-->

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } ?>

                        <!--<a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">-->
                        <!--  <i class="fa fa-file" aria-hidden="true"></i>-->

                        <!--</a>-->

                        <?php if($row['deposit_avilable']=='1'){  ?>
                            <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                        <?php } ?>


                        <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                            <div class="modal-dialog">

                              <!-- Modal content-->
                              <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                  <h4 class="modal-title">Contract Documents</h4>
                                </div>
                                <div class="modal-body">
                                  <div class="row">
                                    <div class="col-md-6">
                                  <div class="form-group">
                                        <label for="txtFBuilding">Contract Document</label>
                                        <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                      </div>
                                    </div>
                                    <div class="col-md-6">
                                      <div class="form-group">
                                            <label for="txtFBuilding">Witness Document</label>
                                            <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                          </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                              </div>

                            </div>
                          </div>


                 <?php } ?>
                    <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                    <?php } ?>
                    <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                    <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>
                    <?php } ?>

                    <!--<a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>-->

                    <!--<a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>-->
                </td>  
                
              </tr>
            <?php }
          } else if(!empty($row['contreact_ref_no'])) { ?>
            <tr>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
              <td>
                <?php  
                  if(isset($row['contract_check_out']) && $row['contract_check_out'] && gw_rel($now , '>=',  $row['contract_check_out'])) {
                    echo '<span class="gj_exp_date" style="color:red;">'.$formatted_contract_ref_no.'</span>';

                    echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                  } else {
                    echo '<span class="gj_nexp_date">'.$formatted_contract_ref_no.'</span>';
                  }
                  echo ' ' . contract_relationship_badge($row);
                  echo '<span class="contract-days" style="display:none">' . contract_days_to_expire($row) . '</span>';
                ?>

                <?php if(gw_num($row['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
              </td>

              <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                <td>
                  <?php  
                  if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                    $now_time = time(); // or your date as well
                    $con_exp = gw_strtotime($row['contract_check_out']);
                    $exp_con = gw_num($con_exp) - gw_num($now_time);
                    $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                    echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                    /*if($exp_con > 0) {
                    } else {
                      echo "------";
                    }*/
                  } else {
                    echo "------";
                  }
                  ?>

                  <p>
                    <?php  
                    if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                      echo gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])).' / ';
                    }

                    if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                      echo gw_date('d-m-Y', gw_strtotime($row['contract_check_out']));                  
                    }
                    ?>
                  </p>
                </td>
              <?php } ?>
              <!-- <td>
                <?php echo $row['checklist_lead_id']; ?>
               </td> -->                  

              <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

              <td ><?php echo $row['complex']; ?></td>
              
              <td ><?php echo $row['flr_no']; ?></td>

              <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
              
              <td data-contact="<?php echo gw_htmlspecialchars($row['checklist_contact_no'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

              <!-- <td ><?php echo $row['o_name']; ?></td> -->


              
              
              <!-- <td ><?php echo $row['e_name']; ?></td> -->
              <td>
                <?php if($row['contract_generated_status']=='0'){
                  echo '<span class="label label-danger">Contract Not generated</span>';
                }elseif($row['contract_generated_status']=='1'){ 

                   echo '<span class="label label-success">Contract gnerated</span>';
                }

                ?>
              </td>

              <td>
                <?php echo $row['history_type']; ?>
               </td>

              <td>
                <?php if($row['contract_status']=='0'){
                  echo '<span class="label label-danger">Expired</span>';
                }elseif($row['contract_status']=='1'){ 

                   echo '<span class="label label-success">Active</span>';
                }
                ?>

                <?php if($row['c_status']=='1'){
                   echo '<span class="label label-success">Open</span>';
                }elseif($row['c_status']=='2'){ 
                   echo '<span class="label label-warning">Ended</span>';
                }elseif($row['c_status']=='3'){ 
                  echo '<span class="label label-danger">Closed</span>';
                }
                ?>
              </td>
              <td>
                <?php if($row['contract_generated_status']=='0'){  ?>
                    <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                    <?php } ?>
               <?php }else if($row['contract_generated_status']=='1'){ ?>
                    <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                      <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                      <a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>
                    <?php } ?>

                     <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                     <?php if(!empty($row['history_unit'])) { ?>
                       <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'complain/complainlist.php?srh_unit='.$row['history_unit']; ?>" data-original-title="Compliants">Compliants</a>
                     <?php } ?>
                <?php contract_relationship_actions($row); ?>
                <a class="btn btn-success" target="_blank" href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&contractid=<?php echo (int)$row['contract_id']; ?>">View Details</a>
              <?php } ?>
               <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                    <?php if(isset($row['contract_template_lang']) && gw_num($row['contract_template_lang'])==2){  ?>
                        <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                        <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                        <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                      <?php } else { ?>
                        <!--<a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>-->

                        <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                        <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                      <?php } ?>

                      <!--<a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">-->
                      <!--  <i class="fa fa-file" aria-hidden="true"></i>-->

                      <!--</a>-->

                      <?php if($row['deposit_avilable']=='1'){  ?>
                          <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                      <?php } ?>


                      <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                          <div class="modal-dialog">

                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Contract Documents</h4>
                              </div>
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col-md-6">
                                <div class="form-group">
                                      <label for="txtFBuilding">Contract Document</label>
                                      <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                          <label for="txtFBuilding">Witness Document</label>
                                          <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                        </div>
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                            </div>

                          </div>
                        </div>


               <?php } ?>
                  <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                    <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                  <?php } else { ?>
                    <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                  <?php } ?>
                  <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                  <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                    <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>
                  <?php } ?>

                  <!--<a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>-->

                  <!--<!--<a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>-->
              </td>  
              
            </tr>
          <?php } 
        } 

        mysql_close($link); ?>
          </tbody>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<style>
  .formodalcntrct .modal-dialog {

    width: 41%;

}
</style>
<style>
.contract-actions-dropdown{display:inline-block;vertical-align:top;margin:0 6px 5px 0}
.contract-actions-dropdown .dropdown-menu{min-width:180px;z-index:1050;text-align:left}
.contract-actions-dropdown .dropdown-menu>li>a{display:block;padding:9px 18px;border-radius:0;margin:0;white-space:nowrap}
.contract-actions-dropdown .dropdown-menu>li.disabled>a{color:#999;cursor:not-allowed}
</style>
<script type="text/javascript">
/* Consolidate the legacy contract-list columns before DataTables reads them. */
(function () {
  var table = document.querySelector('table.sakotable');
  if (!table) { return; }

  Array.prototype.forEach.call(table.tBodies[0].rows, function (row) {
    var cells = row.cells;
    var clientIndex = -1;
    for (var index = 0; index < cells.length; index++) {
      if (cells[index].getAttribute('data-contact') !== null) {
        clientIndex = index;
        break;
      }
    }
    if (clientIndex < 3) { return; }

    var contractCell = cells[0].innerHTML;
    var typeCell = cells[clientIndex + 2] ? cells[clientIndex + 2] : null;
    var relationshipMarker = cells[0].querySelector('.label');
    var relationship = relationshipMarker ? relationshipMarker.outerHTML : '<span class="label label-default">MASTER CONTRACT</span>';
    var typeText = typeCell ? typeCell.textContent.trim() : '';
    var daysMarker = cells[0].querySelector('.contract-days');
    var daysText = daysMarker ? daysMarker.textContent.replace(/\s+/g, ' ').trim() : '---';
    var unitDetails = [cells[clientIndex - 3].textContent.trim(), cells[clientIndex - 2].textContent.trim(), cells[clientIndex - 1].textContent.trim()].join(' / ');
    var clientCell = cells[clientIndex];
    var contact = clientCell.getAttribute('data-contact') || '---';
    var actionCell = cells[cells.length - 1].innerHTML;

    row.innerHTML = '<td>' + contractCell + '<br><small><b>Type:</b> ' + typeText + '</small><br><small><b>Days to Expire:</b> ' + daysText + '</small></td>' +
      '<td>' + relationship + '</td>' +
      '<td>' + clientCell.innerHTML + '</td>' +
      '<td>' + contact + '</td>' +
      '<td>' + unitDetails + '</td>' +
      '<td>' + actionCell + '</td>';

    var actions = row.cells[row.cells.length - 1];
    var links = actions.querySelectorAll('a[data-original-title="Edit Contract"],a[data-original-title="Delete Contract"],a[data-original-title="User Log"],a[data-original-title="Switch Type"],a[data-original-title="Edit Deal"]');
    if (links.length) {
      var dropdown = document.createElement('div');
      dropdown.className = 'btn-group contract-actions-dropdown';
      var menuId = 'contract_actions_menu_' + row.rowIndex;
      dropdown.innerHTML = '<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-controls="' + menuId + '">Actions <span class="caret"></span></button><ul class="dropdown-menu" id="' + menuId + '"></ul>';
      var menu = dropdown.querySelector('ul');
      Array.prototype.forEach.call(links, function (link) {
        var title = link.getAttribute('data-original-title');
        var disabled = link.hasAttribute('disabled') || link.classList.contains('disabled');
        link.classList.remove('btn','btn-primary','btn-danger','btn-warning');
        link.removeAttribute('data-toggle');
        if (title === 'Edit Deal') { link.appendChild(document.createTextNode(' Edit Deal')); }
        var item = document.createElement('li');
        if (disabled) {
          item.className = 'disabled';
          link.setAttribute('aria-disabled', 'true');
          link.setAttribute('tabindex', '-1');
          link.addEventListener('click', function (event) { event.preventDefault(); event.stopImmediatePropagation(); });
        }
        item.appendChild(link);menu.appendChild(item);
      });
      actions.insertBefore(dropdown, actions.firstChild);
    }
  });
})();
</script>
<script type="text/javascript">
function deleteContract(Id){
    var iAnswer = confirm("Are you sure you want to delete this contract ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>booking/booking_list_final.php?del_id='+ Id +'&his_type=<?php if(isset($_GET['his_type']) && $_GET['his_type']) { echo $_GET['his_type']; } ?>';
  }
}

function deleteDeal(Id){
    var dl_iAnswer = confirm("Do you want to delete the all records including the contract ?");
  if(dl_iAnswer){
    window.location = '<?php echo WEB_URL;?>booking/booking_list_final.php?deal_del_id='+ Id +'&his_type=<?php if(isset($_GET['his_type']) && $_GET['his_type']) { echo $_GET['his_type']; } ?>';
  }
}

function SwitchType(Id){
    var iAnswer_ty = confirm("Do you want to change the Deal type?");
  if(iAnswer_ty){
    window.location = Id;
  }
}

function deleteBuilding(Id){
    var iAnswer = confirm("Are you sure you want to delete this Building ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/addbuildinglist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);

$('body').on('change', '[name=leadstatuschange]', function(){
          $(this).attr('disabled','');
          var leadid = $(this).attr('data-leadid');
          var selectedstatus = $(this).val();
          $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxstatuschangelead.php"; ?>',
          
          data: {leadid : leadid, selectedstatus : selectedstatus},
          success: function(data){
           if(data){
            location.reload(); 
           }
           
          },
         
        });
        
        });



});
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#buildingselect', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });
  });

  if($('.gj_srh_complex').val()) {
    var buildid = $('.gj_srh_complex').val();
    var floor = $('.gj_hdn_floor').val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid,floor : floor},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
  }

  if($('.gj_hdn_floor').val()) {
    var floorid = $('.gj_hdn_floor').val();
    var unit = $('.gj_hdn_unit').val();
    
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : floorid, unit : unit, all : 'all'},
      success: function(data){
        $('#unitselect').html(data);
       
      },
     
    });
  }

  $('body').on('click', '.gj_act_con_sts, .gj_exp_con_sts, .gj_ter_con_sts, .gj_clo_con_sts', function(){
    if($(this).attr('data-val')) {
      $('.gj_srh_con_sts').val($(this).attr('data-val'));
      $('#gj_filt_form').submit();
    }
  });
</script>
<script>
$(document).on('click','.gateway-check-in',function(){
  var button=$(this);button.prop('disabled',true);
  $.ajax({url:<?php echo json_encode(WEB_URL.'booking/check_in.php'); ?>,method:'POST',dataType:'json',data:{contract_id:button.data('contract'),token:<?php echo json_encode($_SESSION['gateway_check_in_token']); ?>}})
    .done(function(response){if(response.success){window.location.reload();}else{alert(response.message);button.prop('disabled',false);}})
    .fail(function(xhr){alert(xhr.responseJSON ? xhr.responseJSON.message : 'Unable to check in. Please try again.');button.prop('disabled',false);});
});
</script>
<?php include('../footer.php'); ?>

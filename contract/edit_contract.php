<?php 
ob_start();
session_start();
include('../header.php');
include('../utility/common.php');
require_once __DIR__ . '/grouped_invoice_helpers.php';
require_once __DIR__.'/../contract_template/contract_template_helpers.php';
require_once __DIR__.'/../laundry/time_slot_helpers.php';
/* Who may replace a unit's assigned biller profile: Super Admin, or a role with Edit permission on
 * Biller Profiles (Masters → Roles & Privileges). Other roles see the assigned biller locked. */
if (!function_exists('gateway_contract_can_change_biller')) {
function gateway_contract_can_change_biller($link) {
    static $allowed = null;
    if ($allowed !== null) return $allowed;
    $type = isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
    if ($type === 5) return $allowed = true;
    $result = mysql_query("SELECT p.edit FROM privileges p INNER JOIN modules m ON m.module_id=p.module
        WHERE p.user_type='".$type."' AND m.module_name='Biller Profiles' LIMIT 1", $link);
    $row = $result ? mysql_fetch_assoc($result) : false;
    return $allowed = ($row && (int)$row['edit'] === 1);
}
}
$gatewayInvoiceGroups = array();
if (isset($_POST['submitcontract']) && !empty($_POST['grouped_invoice_editor'])) {
    try { $gatewayInvoiceGroups = gateway_prepare_invoice_groups($_POST); }
    catch (InvalidArgumentException $e) {
        http_response_code(422);
        echo '<div class="alert alert-danger">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</div>';
        unset($_POST['submitcontract']);
    }
}

include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

if(isset($_POST['submitcontract'], $_POST['contract_place'])) {
    $contract_place_length = is_scalar($_POST['contract_place']) ? preg_match_all('/./us', (string)$_POST['contract_place'], $contract_place_characters) : false;
    if($contract_place_length === false || $contract_place_length > 30) {
        http_response_code(422);
        echo '<div class="alert alert-danger">Contract place must contain no more than 30 characters. Please shorten it and try again.</div>';
        unset($_POST['submitcontract']);
    }
}

// Rule 4 (contract_relationship_rules.php): a master contract can be closed or terminated only after
// all its sub contracts are closed or terminated. Checked before anything is saved.
require_once __DIR__ . '/contract_relationship_rules.php';
if (isset($_POST['submitcontract']) && !empty($_GET['contractid'])) {
    $gwCurrent = mysql_query('SELECT c_status, contract_extension FROM tbl_contract WHERE contract_id=' . (int)$_GET['contractid'], $link);
    $gwCurrent = $gwCurrent ? mysql_fetch_assoc($gwCurrent) : false;
    if ($gwCurrent) {
        $gwClosing = (int)$gwCurrent['c_status'] !== 3 && ((isset($_POST['c_status']) && (int)$_POST['c_status'] === 3)
            || (isset($_POST['close_contract1']) && $_POST['close_contract1'] === 'Yes'));
        $gwTerminating = (int)$gwCurrent['contract_extension'] !== 2 && isset($_POST['contract_extension'], $_POST['con_ext_status'])
            && (int)$_POST['contract_extension'] === 2 && (int)$_POST['con_ext_status'] === 1;
        if ($gwClosing || $gwTerminating) {
            try { gateway_assert_master_can_close((int)$_GET['contractid'], $link, $gwTerminating && !$gwClosing ? 'terminate' : 'close'); }
            catch (InvalidArgumentException $e) {
                http_response_code(422);
                echo '<div class="alert alert-danger" role="alert" style="margin:12px 15px">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' Nothing was saved.</div>';
                unset($_POST['submitcontract']);
            }
        }
    }
}


$image_emp = WEB_URL . 'img/no_image.jpg';

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

// $pay_med = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund');

$pay_med='<option value=""> Select Payment Method</option>';
$con_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
while($con_pm_row = mysql_fetch_array($con_pm_result)){
	$pay_med.='<option value="'.$con_pm_row['mode_name'].'"> '.$con_pm_row['mode_name'].' </option>';
}

$cnty='<option value="0"> Select </option>';
$con_cty_result = mysql_query("SELECT * FROM country",$link);
while($con_cty_row = mysql_fetch_array($con_cty_result)){
	if($con_cty_row['id'] == 36) {
		$cnty.='<option selected value="'.$con_cty_row['id'].'"> '.$con_cty_row['name'].' </option>';
	} else {
		$cnty.='<option value="'.$con_cty_row['id'].'"> '.$con_cty_row['name'].' </option>';
	}
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
if($_SESSION['login_type'] != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['edit'] == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      exit;
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    exit;
  }
}

$gatewayEditorRole = (int)$_SESSION['login_type'];
$gatewayUnitScope = ($gatewayEditorRole === 1 && empty($_SESSION['building_ids'])) ? '1=0'
    : ($gatewayEditorRole > 5 ? gw_staff_building_scope('b.bldid') : get_complex_query('b'));

if (isset($_GET['biller_preview']) && $_GET['biller_preview'] === '1') {
    while (ob_get_level() > 0) { ob_end_clean(); } // all of header.php's nested buffers, so only JSON is sent
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $token = isset($_POST['csrf']) ? $_POST['csrf'] : '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['auto_invoice_notes_csrf'])
        || !is_string($token) || !hash_equals($_SESSION['auto_invoice_notes_csrf'], $token)) {
        http_response_code(403);
        echo json_encode(array('message' => 'Reload this contract to preview the new unit’s biller.'));
        exit;
    }

    try {
        $contract_id = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
        $unit_id = isset($_POST['unit']) && is_scalar($_POST['unit']) ? (int)$_POST['unit'] : 0;
        $result = mysql_query("SELECT contract_type,contract_entity_id FROM tbl_contract WHERE contract_id=$contract_id LIMIT 1", $link);
        $contract = $result ? mysql_fetch_assoc($result) : false;
        if (!$contract) throw new InvalidArgumentException('Contract unavailable.');
        $current_unit = gateway_contract_current_unit_id($contract_id, $contract['contract_entity_id'], $link);
        $unit = gateway_contract_billing_unit($unit_id, $link, $gatewayUnitScope);
        if (!$unit || ($current_unit && !gateway_contract_billing_unit($current_unit, $link, $gatewayUnitScope))
            || ($unit_id !== $current_unit && (int)$unit['availability_status'] !== 1)) {
            throw new InvalidArgumentException('Select an available unit in this contract’s complex scope.');
        }
        require_once __DIR__.'/../invoice/biller_template_resolver.php';
        $state = gateway_contract_unit_biller_state($unit_id, $contract['contract_type'], $link, 0, false, true, gateway_contract_can_change_biller($link));
        $profile = gateway_contract_biller_tax_profile($state['biller'], $link);
        $profile['assigned'] = $state['assigned'];
        $profile['canChange'] = gateway_contract_can_change_biller($link);
        $profile['options'] = $state['options'];
        if ($state['assigned'] && !$state['biller']) $profile['billerName'] = 'Assigned biller unavailable';
        $profile['unitChanged'] = $unit_id !== $current_unit;
        echo json_encode($profile);
    } catch (InvalidArgumentException $error) {
        http_response_code(422);
        echo json_encode(array('message' => $error->getMessage()));
    } catch (RuntimeException $error) {
        http_response_code(503);
        echo json_encode(array('message' => 'The unit’s biller could not be loaded. Please try again.'));
    }
    exit;
}

// Contract template choice (Unit Details): list a biller's contract templates / save one (asks for login).
if (isset($_GET['ct_choice']) && $_GET['ct_choice'] === '1') {
    // header.php opens nested output buffers (its <style> block is in an outer one): drop them all so only JSON is sent.
    while (ob_get_level() > 0) { ob_end_clean(); }
    require_once __DIR__ . '/contract_template_choice.php';
    gateway_ct_choice_ajax($link, $gatewayUnitScope, gateway_contract_can_change_biller($link));
    exit;
}

$down_url = 'javascript:void(0);';
if(isset($_GET['contractid']) && $_GET['contractid'] != null){
	$down_url = WEB_URL . 'contract/con_deposit_receipt.php?c_id='.$_GET['contractid'];
}

if(isset($_POST['submitcontract'])){
    
    
          $contract_data = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
          $querys = mysql_query("SELECT * FROM tbl_contract WHERE contract_id=$contract_data LIMIT 1", $link);
          $row = $querys ? mysql_fetch_assoc($querys) : false;
          if (!$row) {
              http_response_code(404);
              exit('Contract not found.');
          }
          try {
              $selected_template_id = gateway_contract_template_selection(
                  isset($_POST['template']) ? $_POST['template'] : $row['contract_template_id'],
                  $row['contract_type'], $row['contract_template_id'], $link
              );
          } catch (InvalidArgumentException $exception) {
              gw_form_error($exception->getMessage());
          }
          
          $gatewayDestination = null;
          $gatewayBillerChoice = 0;
          $gatewaySelectedBiller = null;
          try {
              $gatewaySourceUnit = gateway_contract_current_unit_id($contract_data, $row['contract_entity_id'], $link);
              $posted_unit = isset($_POST['con_unit']) ? $_POST['con_unit'] : '';
              if (!is_scalar($posted_unit) || ($posted_unit !== '' && !ctype_digit((string)$posted_unit))) {
                  throw new InvalidArgumentException('Select a valid contract unit.');
              }
              $requested_unit = (int)$posted_unit ?: $gatewaySourceUnit;
              if ($requested_unit !== $gatewaySourceUnit) {
                  $gatewayDestination = gateway_contract_billing_unit($requested_unit, $link, $gatewayUnitScope);
                  if (!$gatewayDestination || (int)$gatewayDestination['availability_status'] !== 1
                      || ($gatewaySourceUnit && !gateway_contract_billing_unit($gatewaySourceUnit, $link, $gatewayUnitScope))) {
                      throw new InvalidArgumentException('Select an available unit in this contract’s complex scope.');
                  }
                  $_POST['con_complex'] = (int)$gatewayDestination['building_id'];
                  $_POST['con_sub_division'] = (int)$gatewayDestination['building_floor_id'];
                  $_POST['con_unit'] = (int)$gatewayDestination['uid'];
              }
              if (!empty($_POST['contract_unit_biller'])) {
                  $gatewayBillerChoice = filter_var($_POST['contract_unit_biller'], FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1)));
                  $billing_unit = $gatewayDestination ? (int)$gatewayDestination['uid'] : $gatewaySourceUnit;
                  if (!$gatewayBillerChoice || (int)(isset($_POST['contract_biller_unit']) ? $_POST['contract_biller_unit'] : 0) !== $billing_unit
                      || !gateway_contract_billing_unit($billing_unit, $link, $gatewayUnitScope)) {
                      throw new InvalidArgumentException('Choose a biller profile for the selected unit.');
                  }
                  $state = gateway_contract_unit_biller_state($billing_unit, $row['contract_type'], $link, $gatewayBillerChoice, false, false, gateway_contract_can_change_biller($link));
                  $gatewaySelectedBiller = $state['biller'];
                  // The already-assigned biller re-posted unchanged is not a change.
                  if (!$gatewayDestination && $gatewayBillerChoice === (int)$state['assigned']) { $gatewayBillerChoice = 0; $gatewaySelectedBiller = null; /* null = keep using the unit's assigned biller (false meant "no biller" and blocked Update) */ }
              }
          } catch (Exception $exception) {
              gw_form_error($exception->getMessage());
          }

          $contreact_ref_no = $row['contreact_ref_no'];
          if(!isset($_POST['c_status'])) { $_POST['c_status']=(string)(int)$row['c_status']; }
          if(!is_scalar($_POST['c_status']) || !in_array((string)$_POST['c_status'],array('0','1','2','3'),true)) {
              gw_form_error('Choose a valid contract status.');
          }

        //   echo $contreact_ref_no;
        //   die();
        
            $meter_no = $_POST['meter_no'];
            $meter_type = $_POST['meter_type'];
            $reading_at = $_POST['reading_at'];
            $reading_rate = $_POST['reading_rate'];
            $duedate = $_POST['duedate'];
            $billing_type = $_POST['billing_type'];
            $weeksanddayas = $_POST['types'];
            
            // if($weeksanddayas){
            // $implode =  implode(",",$weeksanddayas);
            // //echo $implode;
            // //die();
            // }
            
            
            // for ($x = 0; $x <= count($meter_no); $x++) {
            foreach((is_array($meter_no) ? $meter_no : array()) as $key => $value){
            //$meter_no = $meter_no[$x];
            //echo $meter_type . ',';
            
            //die();
            $select = mysql_query("SELECT * FROM tbl_contract_meter WHERE no = '".$value."'");
            $rows = mysql_fetch_array($select);
            
            $met = $rows['no'];
            if($met) {
            // $sql = "INSERT INTO tbl_contract_meter (contract_id,meter_no,meter_type,reading_at,meter_rate,due_date,billing_type,billing_option)
            // VALUES ('$contreact_ref_no', '$value','$meter_type[$key]','$reading_at[$key]','$reading_rate[$key]','$duedate[$key]','$billing_type[$key]','$weeksanddayas[$key]')";
            $sql = "UPDATE tbl_contract_meter set  reading_at= '$reading_at[$key]', meter_rate='$reading_rate[$key]', due_date='$duedate[$key]', billing_type ='$billing_type[$key]', billing_option ='$weeksanddayas[$key]' where no = '$value' ";
            $result = mysql_query($sql);
                // echo $meter_type[$key];
            }else{
            
            $sql = "INSERT INTO tbl_contract_meter (contract_id,no,reading_at,meter_rate,due_date,billing_type,billing_option)
            VALUES ('$contreact_ref_no', '$value','$reading_at[$key]','$reading_rate[$key]','$duedate[$key]','$billing_type[$key]','$weeksanddayas[$key]')";
            //$sql = "UPDATE tbl_contract_meter set  reading_at= '$reading_at[$key]', meter_rate='$reading_rate[$key]', due_date='$duedate[$key]', billing_type ='$billing_type[$key]', billing_option ='$weeksanddayas[$key]' where no = '$value' ";
            $result = mysql_query($sql);      
                  
                        
            
            }
            }
         
    
    
    
//      echo 'sdsd';
// 			die();
    
	if(isset($_GET['contractid']) && $_GET['contractid'] != null){
		   
		//upload attachments
		if(isset($_FILES['witness_document']) && $_FILES['witness_document']['name']!='' ){
			
			$file	=	$_FILES['witness_document'];
			$witness_document	=	upload_file($file, '../uploads/contract/');
			$updatewitnesdoc = "UPDATE `tbl_contract` SET `witnes_doc`='".$witness_document."' WHERE contract_id='".$_GET['contractid']."'";
			mysql_query($updatewitnesdoc,$link);
			
		}
		
		if(isset($_FILES['contract_document']) && $_FILES['contract_document']['name']!=''){
			$file2	=	$_FILES['contract_document'];
			$contract_document	=	upload_file($file2, '../uploads/contract/');
			$updatecontractdoc = "UPDATE `tbl_contract` SET `contract_doc`='".$contract_document."' WHERE contract_id='".$_GET['contractid']."'";
			mysql_query($updatecontractdoc,$link);
		}

		$contract_extension = 0;
		$termination_date = '';
		if(isset($_POST['contract_extension']) && $_POST['contract_extension'] == 3) {
			$contract_extension = 3;
		} else if(isset($_POST['contract_extension']) && $_POST['contract_extension'] == 2) {
			if(isset($_POST['con_ext_status']) && $_POST['con_ext_status'] == 1) {
				if($_POST['deposit_amount'] == 0) {
					$contract_extension = 2;
					
					if(isset($_POST['ter_date']) && $_POST['ter_date']) {
						$termination_date = $_POST['ter_date'];
					}
				}
				
			}
		} else if(isset($_POST['contract_extension']) && $_POST['contract_extension'] == 1) {
			if(isset($_POST['con_ext_status']) && $_POST['con_ext_status'] == 1) {
				$contract_extension = 1;

				if(isset($_POST['extension_to']) && $_POST['extension_to']) {
					$_POST['checkout'] = $_POST['extension_to'];
				}
			}
		}


		/*if(isset($_POST['daily_rate']) && $_POST['daily_rate'] == 1) {
			$_POST['rent_value_28'] = 0;
			$_POST['rent_value_29'] = 0;
			$_POST['rent_value_30'] = 0;
			$_POST['rent_value_31'] = 0;
		}*/

		if(isset($_POST['con_unit']) && $_POST['con_unit']) {
			$_POST['entity_id'] = $_POST['con_unit'];
		}

		if(isset($_POST['c_status']) && $_POST['c_status'] == 3) {
			if($_POST['deposit_amount'] == 0) { } else {
				$_POST['c_status'] = 1;
			}
		}

		/* Moving a rental contract must not create a second overlapping rental
		 * contract for the destination unit. */
		$current_contract_id = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
		$destination_unit_id = isset($_POST['entity_id']) ? (int)$_POST['entity_id'] : 0;
		if($current_contract_id > 0 && $destination_unit_id > 0) {
			$current_contract_result = mysql_query("SELECT contract_type, c_status, contract_checkin, contract_check_out FROM tbl_contract WHERE contract_id='" . $current_contract_id . "' LIMIT 1", $link);
			$current_contract = $current_contract_result ? mysql_fetch_array($current_contract_result) : false;
			$requested_contract_status = isset($_POST['c_status']) ? (int)$_POST['c_status'] : ($current_contract ? (int)$current_contract['c_status'] : 0);
			if($current_contract && $requested_contract_status === 1 && in_array(strtolower((string)$current_contract['contract_type']), array('rental', 'rent'), true)) {
				$contract_start = !empty($_POST['checkin']) ? $_POST['checkin'] : $current_contract['contract_checkin'];
				$contract_end = !empty($_POST['checkout']) ? $_POST['checkout'] : $current_contract['contract_check_out'];
				$overlap_result = mysql_query(
					"SELECT contract_id FROM tbl_contract WHERE contract_entity_id='" . $destination_unit_id . "' " .
					"AND contract_id <> '" . $current_contract_id . "' AND contract_type IN ('rental','rent') AND c_status=1 " .
					"AND contract_checkin <= '" . mysql_real_escape_string($contract_end, $link) . "' " .
					"AND contract_check_out >= '" . mysql_real_escape_string($contract_start, $link) . "' LIMIT 1",
					$link
				);
				if($overlap_result && mysql_fetch_array($overlap_result)) {
					header('Location: ' . WEB_URL . 'contract/edit_contract.php?id=' . (int)$_GET['id'] . '&contractid=' . $current_contract_id . '&error=active_rental_contract');
					exit;
				}
			}
		}


		if(isset($_POST['daily_room_rate']) && $_POST['daily_room_rate']) { } else {
			$_POST['daily_room_rate'] = 0;
		}

		if(isset($_POST['weekly_room_rate']) && $_POST['weekly_room_rate']) { } else {
			$_POST['weekly_room_rate'] = 0;
		}

		if(isset($_POST['monthly_room_rate']) && $_POST['monthly_room_rate']) { } else {
			$_POST['monthly_room_rate'] = 0;
		}

		if(isset($_POST['contract_room_rent']) && $_POST['contract_room_rent']) { } else {
			$_POST['contract_room_rent'] = 0;
		}

		if(isset($_POST['contract_rate_type']) && $_POST['contract_rate_type']) { } else {
			$_POST['contract_rate_type'] = 1;
		}

		if(isset($_POST['contract_unit_profile']) && $_POST['contract_unit_profile']) { } else {
			$_POST['contract_unit_profile'] = 0;
		}

		if(isset($_POST['contract_rate_plan_profile']) && $_POST['contract_rate_plan_profile']) { } else {
			$_POST['contract_rate_plan_profile'] = 0;
		}

		if(isset($_POST['no_guest']) && $_POST['no_guest']) { } else {
			$_POST['no_guest'] = 0;
		}

		if(isset($_POST['no_adult']) && $_POST['no_adult']) { } else {
			$_POST['no_adult'] = 0;
		}

		if(isset($_POST['no_child']) && $_POST['no_child']) { } else {
			$_POST['no_child'] = 0;
		}

		if(isset($_POST['no_pets']) && $_POST['no_pets']) { } else {
			$_POST['no_pets'] = 0;
		}

		$_POST['ocrm_code'] = $_POST['no_adult'].'-'.$_POST['no_child'].'-'.$_POST['no_pets'];

		$image_url = '';
      	if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
	        $image_url = uploadImage();
      	} else {
	        if(isset($_POST['img_exist']) && $_POST['img_exist']) {
	          	$image_url = $_POST['img_exist'];
	        }
      	}
		

        $gatewayPeriodUpdate='';
        $periodStart=isset($_POST['checkin']) ? trim((string)$_POST['checkin']) : '';
        $periodEnd=isset($_POST['checkout']) ? trim((string)$_POST['checkout']) : '';
        if($periodStart!=='' || $periodEnd!=='') {
            foreach(array($periodStart,$periodEnd) as $periodDate) {
                $parsedPeriod=DateTime::createFromFormat('!Y-m-d',$periodDate);
                if(!$parsedPeriod || $parsedPeriod->format('Y-m-d')!==$periodDate) { gw_form_error('Choose valid contract start and end dates.'); }
            }
            if($periodStart>$periodEnd) { gw_form_error('Contract end date must not precede the start date.'); }
            $gatewayPeriodUpdate="contract_checkin='".mysql_real_escape_string($periodStart,$link)."',contract_check_out='".mysql_real_escape_string($periodEnd,$link)."',";
        }
        $gatewayRecurringCopies=array();
        try { gateway_prepare_plan_ids($_POST,$_GET['contractid'],$link);gateway_plan_biller_tax($_POST,$contract_data,$link,$gatewayDestination,$row['contract_type'],$gatewaySelectedBiller);gateway_validate_invoice_taxes($_POST,$link);$gatewayLaundrySlots=gateway_laundry_validate($_POST,$link);$gatewayRecurringCopies=gateway_expand_invoice_months($_POST,$gatewayInvoiceGroups,$periodEnd!=='' ? $periodEnd : $row['contract_check_out']); }
        catch(InvalidArgumentException $e) { gw_form_error($e->getMessage()); }
        $gatewayAutoActive=(int)$_POST['c_status']===1;
        $legacy_entity_update = $gatewayDestination || $row['contract_entity_type'] === 'unit'
            ? '' : "contract_entity_id='".(int)$_POST['entity_id']."',";
        $sql = "UPDATE tbl_contract SET ".$gatewayPeriodUpdate.$legacy_entity_update."guest_name='".$_POST['guest_name']."',deposit_avilable='".$_POST['deposit_avilable']."', contract_deposit='".$_POST['deposit_amount']."',contract_date='".$_POST['contract_date']."',contract_place='".$_POST['contract_place']."',contract_template_id='".$selected_template_id."',contract_template_lang='".$_POST['contract_template_lang']."',contract_status='".$_POST['contract_status']."',witnes_name='".$_POST['witnes_name']."',witnes_tel='".$_POST['witnes_tel']."',witnes_doc_detail='".$_POST['witness_doc_detail']."',contract_memo='".$_POST['witness_memo']."',contract_status='".$_POST['contractstatus']."',c_status='".$_POST['c_status']."',contract_clause='".$_POST['contract_clause']."',contract_unit_no='".$_POST['contract_unit_no']."',contract_bill_sts='".$_POST['contract_bill_sts']."',daily_room_rate='".$_POST['daily_room_rate']."',weekly_room_rate='".$_POST['weekly_room_rate']."',monthly_room_rate='".$_POST['monthly_room_rate']."',contract_room_rent='".$_POST['contract_room_rent']."',invoice_desc='".$_POST['invoice_desc']."',contract_rate_type='".$_POST['contract_rate_type']."',contract_unit_profile='".$_POST['contract_unit_profile']."',contract_rate_plan_profile='".$_POST['contract_rate_plan_profile']."',contract_rate_plan_offer_code='".$_POST['contract_rate_plan_offer_code']."',deposit_return='".$_POST['deposit_return']."',remarks='".$_POST['remarks']."',contract_extension='".$contract_extension."',contract_ext_remarks='".$_POST['con_ext_remark']."',inhouse_status='".$_POST['inhouse_status']."',contract_img='".$image_url."',contract_notification_week='".$_POST['contract_notification_week']."',contract_notification_month='".$_POST['contract_notification_month']."',house_keep_status='".$_POST['house_keep_status']."',rrm_sts_id=".$_POST['rrm_sts_id'].",no_guest='".$_POST['no_guest']."',no_adult='".$_POST['no_adult']."',no_child='".$_POST['no_child']."',no_pets='".$_POST['no_pets']."',ocrm_code='".$_POST['ocrm_code']."',contract_message='".$_POST['contract_message']."',contract_remarks='".$_POST['contract_remarks']."',tax_applicable='".$_POST['tax_applicable']."' WHERE contract_id='".$_GET['contractid']."'";
		
		//echo $sql; die;
        
$contract_id = mysql_real_escape_string($_GET['contractid']); 

 


	//mysql_query($sql,$link);
		//query($sql);
 // print_r($sql);die;
 
   
if(mysql_query($sql,$link)){
		$contract_service_days = array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
		$house_keep_days = isset($_POST['house_keep_days']) && is_array($_POST['house_keep_days']) ? implode(',', array_intersect($contract_service_days, $_POST['house_keep_days'])) : '';
		$laundry_days = isset($_POST['laundry_days']) && is_array($_POST['laundry_days']) ? implode(',', array_intersect($contract_service_days, $_POST['laundry_days'])) : '';
		mysql_query("UPDATE tbl_contract SET house_keep_days='" . mysql_real_escape_string($house_keep_days, $link) . "', laundry_status='" . (isset($_POST['laundry_status']) ? (int)$_POST['laundry_status'] : 2) . "', laundry_days='" . mysql_real_escape_string($laundry_days, $link) . "' WHERE contract_id='" . (int)$_GET['contractid'] . "'", $link);
        // Master contract label: saved only for master contracts and only when the column exists.
        $gwLabelColSave=mysql_query("SHOW COLUMNS FROM tbl_contract LIKE 'master_label'",$link);
        if(isset($_POST['master_label']) && $gwLabelColSave && mysql_num_rows($gwLabelColSave)){
            $gwLabelIn=trim(preg_replace('/\s+/u',' ',(string)$_POST['master_label']));
            if(function_exists('mb_substr'))$gwLabelIn=mb_substr($gwLabelIn,0,100,'UTF-8');else $gwLabelIn=substr($gwLabelIn,0,100);
            mysql_query("UPDATE tbl_contract SET master_label=".($gwLabelIn===''?'NULL':"'".mysql_real_escape_string($gwLabelIn,$link)."'")." WHERE contract_id=".(int)$_GET['contractid']." AND COALESCE(master_contract_id,0)=0",$link);
        }
        if($gatewayLaundrySlots!==null && !mysql_query("UPDATE tbl_contract SET laundry_time_slots='".mysql_real_escape_string(json_encode($gatewayLaundrySlots),$link)."' WHERE contract_id=".(int)$_GET['contractid'],$link))gateway_invoice_db_failure($link);
		$us_item_sql = "INSERT INTO `contract_user_stamp`(contract_id,created_user_type,created_user,module) VALUES ('".$_GET['contractid']."','$created_user_type','$created_user','Edit')";
        // echo $us_item_sql;die();
            
        $result_usitm_qry=mysql_query($us_item_sql,$link);

		if($termination_date != '') {
			$sql_cup = "UPDATE tbl_contract SET termination_date='".$termination_date."' WHERE contract_id='".$_GET['contractid']."'";
			mysql_query($sql_cup,$link);
		}

      	if(isset($_POST['close_contract1']) && $_POST['close_contract1'] == "Yes") {
      		$close_ss = 3;
      		$close_ut_ss = 2;

      		if(isset($_POST['close_contract2']) && $_POST['close_contract2'] == "Yes") {
      		} else {
      			$close_ut_ss = 1;
      		}

      		if(isset($_POST['close_contract3']) && $_POST['close_contract3'] == "Yes") {
      		} else {
      			$close_ut_ss = 1;
      		}

      		if(isset($_POST['close_contract4']) && $_POST['close_contract4'] == "Yes") {
      		} else {
      			$close_ut_ss = 1;
      		}

      		if(isset($_POST['close_contract5']) && $_POST['close_contract5'] == "Yes") {
      		} else {
      			$close_ut_ss = 1;
      		}

      		if(isset($_POST['close_contract6']) && $_POST['close_contract6'] == "Yes") {
      		} else {
      			$close_ut_ss = 1;
      		}

      		if($close_ut_ss == 1) {
      			if(isset($_POST['entity_id']) && $_POST['entity_id']) {
			        $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '3' where uid= '".$_POST['entity_id']."'";  
			        mysql_query($sqllead_unt_up,$link);	        
		      	}
      		} else if($close_ut_ss == 2) {
      			if(isset($_POST['entity_id']) && $_POST['entity_id']) {
			        $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$_POST['entity_id']."'";  
			        mysql_query($sqllead_unt_up,$link);	        
		      	}
      		}

      		if($_POST['deposit_amount'] == 0) {
	      		$sqlcont_cnt_up="UPDATE `tbl_contract` set c_status = '3' where contract_id= '".$_GET['contractid']."'";  
		        mysql_query($sqlcont_cnt_up,$link);	 
			}
      	} else {
      		/*if(isset($_POST['c_status']) && $_POST['c_status'] == 3) {
				if(isset($_POST['entity_id']) && $_POST['entity_id']) {
			        $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$_POST['entity_id']."'";  
			        mysql_query($sqllead_unt_up,$link);	        
		      	}
	      	}*/
      	}

		//update unit status
		////////////////////////
		$last_id = $_GET['contractid'];
		//$updatecontref="UPDATE `tbl_contract` SET `contreact_ref_no` ='CT00".$last_id."' WHERE  `contract_id`='".$last_id."'"; 
        try
		{
		    $gatewaySaveLock=mysql_query("SELECT GET_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."',10) AS acquired",$link);
            $gatewaySaveLockRow=$gatewaySaveLock ? mysql_fetch_assoc($gatewaySaveLock) : false;
            if(!$gatewaySaveLockRow || (int)$gatewaySaveLockRow['acquired']!==1)throw new RuntimeException('Invoice processing is busy. Please save again.');
            mysql_query('START TRANSACTION', $link) or gateway_invoice_db_failure($link);
            if ($gatewayDestination) {
                $destination_dates = array(gateway_invoice_business_date($link), $periodEnd !== '' ? $periodEnd : $row['contract_check_out']);
                $gatewayDestination = gateway_move_contract_invoice_unit($contract_data,$gatewaySourceUnit,
                    $gatewayDestination,$gatewayUnitScope,$destination_dates,$link);
            }
            if ($gatewayBillerChoice) {
                if (!$gatewayDestination) {
                    $locked_contract = mysql_query("SELECT contract_entity_id FROM tbl_contract WHERE contract_id=$contract_data FOR UPDATE", $link);
                    $record = $locked_contract ? mysql_fetch_assoc($locked_contract) : false;
                    if (!$record || gateway_contract_current_unit_id($contract_data,$record['contract_entity_id'],$link) !== $gatewaySourceUnit) {
                        throw new InvalidArgumentException('The contract unit changed. Reload the contract.');
                    }
                }
                $billing_unit = $gatewayDestination ? (int)$gatewayDestination['uid'] : $gatewaySourceUnit;
                $state = gateway_contract_unit_biller_state($billing_unit,$row['contract_type'],$link,$gatewayBillerChoice,true,false,gateway_contract_can_change_biller($link));
                $gatewaySelectedBiller = $state['biller'];
            }
            if ($gatewayDestination || $gatewayBillerChoice) {
                gateway_plan_biller_tax($_POST,$contract_data,$link,$gatewayDestination,$row['contract_type'],$gatewaySelectedBiller);
                gateway_validate_invoice_taxes($_POST,$link);
            }
            $last_id = $_GET['contractid'];
		            $total_amount = 0;

		    $delete_query = "DELETE FROM `contract_invoice` WHERE `contract_id` = '$contract_id'" . (!empty($_POST['grouped_invoice_editor']) ? ' AND type=1' : '');
            mysql_query("DELETE items FROM contract_invoice_items items INNER JOIN contract_invoice schedule ON schedule.auto_invoice_id=items.auto_invoice_id WHERE schedule.contract_id='".(int)$contract_id."' AND schedule.type=1", $link) or gateway_invoice_db_failure($link);
            mysql_query($delete_query, $link) or gateway_invoice_db_failure($link);
            $contract_created_user_type = $_SESSION['login_type'];
		    $select_invoice = "SELECT invoice_id FROM cron_invoice WHERE contract_id = '$contract_id' AND invoice_type='auto_invoice'";
$invoice_result = mysql_query($select_invoice, $link) or gateway_invoice_db_failure($link);

if(mysql_num_rows($invoice_result) > 0) {

    while($invoice_row = mysql_fetch_assoc($invoice_result)) {
        $sinvoice_id = $invoice_row['invoice_id'];


        $delete_details = "DELETE FROM cron_invoice_details WHERE invoice_id = '$sinvoice_id'";
        mysql_query($delete_details, $link) or gateway_invoice_db_failure($link);
    }
}


$delete_invoice_query = "DELETE FROM cron_invoice WHERE contract_id = '$contract_id' AND invoice_type='auto_invoice'";
mysql_query($delete_invoice_query, $link) or gateway_invoice_db_failure($link);
        $gatewayIssuedDates=array();
        $issuedResult=mysql_query("SELECT invoice_date,COUNT(*) AS total FROM invoice WHERE lead_id=".(int)$_GET['id']." AND invoice_type='auto_invoice' AND invoice_schedule_uid IS NULL AND is_delete<>1 GROUP BY invoice_date",$link) or gateway_invoice_db_failure($link);
        while($issuedRow=mysql_fetch_assoc($issuedResult)) $gatewayIssuedDates[$issuedRow['invoice_date']]=(int)$issuedRow['total'];
		foreach ($_POST['invoice_date'] as $index => $invoice_date) {
            $data=array('contract_id'=>(int)$contract_id,'tax_id'=>0,'invoice_contact_no'=>'','invoice_vat'=>0);
		    
		    $invoice_date =  $_POST['invoice_date'][$index];
                            
                         
                        if(!gateway_invoice_source_only($_POST,$index) && gateway_plan_enabled($_POST,$index) && $gatewayAutoActive && gateway_invoice_is_future($invoice_date) && (empty($_POST['grouped_invoice_editor']) || !empty($_POST['enable_auto_invoice'])) && gateway_plan_unissued($_POST,$index,$link,$gatewayIssuedDates)) 
                        { 
                           
                    
                            $res_n_code = mysql_query("SELECT * FROM cron_invoice ORDER BY invoice_id DESC LIMIT 1",$link);
                            $n_code = mysql_fetch_array($res_n_code);
                            
                            
                            
                            $year = date('Y');
                            $max_id = "000001";
                            $max_st = "INV/";
                            $max_st = $max_st.$year.'-';
                            
                            if($n_code) {
                            $max = $n_code['invoice_no'];

                            if(($max)) {
                                
                                $max_no = substr($max, 9);
                                $max_y = substr($max, 4);
                                $max_yr = explode('-', $max_y);
                            
                                if(isset($max_yr[0]) && $year == $max_yr[0]) {
                                  $increment = (int)$max_no + 1;
                                  $invoice_no = $max_st.sprintf("%06d", $increment);
                                } else {
                                    $invoice_no = $max_st.$max_id;
                                }
                            } else {
                                $invoice_no = $max_st.$max_id;
                            }
                            } else {
                            $invoice_no = $max_st.$max_id;
                            }
                           
                            
                            $res_ckn_code = mysql_query("SELECT * FROM cron_invoice WHERE invoice_no ='".$invoice_no."'",$link);
                            $ckn_code = mysql_fetch_array($res_ckn_code);
                            
                            if($ckn_code) {
                            if($n_code) {
                                $max_rid = $n_code['invoice_id'];
                                $max = $n_code['invoice_no'];
                            
                                if(($max_rid) && $max) {
                                    $max_no = substr($max, 9);
                                    $max_y = substr($max, 4);
                                    $max_yr = explode('-', $max_y);
                            
                                    if(isset($max_yr[0]) && $year == $max_yr[0]) {
                                      $increment = (int)$max_rid + 1;
                                      $invoice_no = $max_st.sprintf("%06d", $increment);
                                    } else {
                                        $invoice_no = $max_st.$max_id;
                                    }
                                } else {
                                    $invoice_no = $max_st.$max_id;
                                }
                            }
                            }
                          
                            $data['invoice_no']=$invoice_no;
                            $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checlist_his_id='".$_GET['id']."' ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
                            //echo "SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checlist_his_id='".$_GET['id']."' ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1"; 
                            //print_r($result_deal);      die();
                            $row_deal = mysql_fetch_array($result_deal);
                            //print_r($row_deal);
                            $deal_id = 0;
                            $invoice_ref_no = '';
                            if($row_deal) {
                            $data['deal_id'] = $row_deal['checklist_forin_id'];
                            $data['lead_id']= $row_deal['checlist_his_id'];
                            $data['invoice_ref_no']  = $row_deal['checklist_lead_id'];
                            $data['invoice_customer_name'] = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
                            $data['invoice_customer_address'] = $row_deal['lead_address'];
                            $data['invoice_customer_contact'] = $row_deal['checklist_contact_no'];
                            $data['invoice_complex'] = $row_deal['histor_building'];
                            $data['invoice_sub_division'] = $row_deal['history_floor'];
                            $data['invoice_unit'] = $row_deal['history_unit'];
                            $data['invoice_owner'] = $row_deal['dev_name'];
                            
                            $data['complex'] = $row_deal['complex'];
                            $data['sub_division'] = $row_deal['sub_division'];
                            $data['unit_name'] = $row_deal['unit_no'];
                            $data['history_type'] = $row_deal['history_type'];
                            $data['invoice_type'] = "auto_invoice";
                            
                            $data['invoice_developer'] = $row_deal['dev_id'] ? $row_deal['dev_id'] : 0;
                            }
                            
                            //print_r($data);
                            $res_vat_dets = mysql_query("SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1",$link);
                            
                            $vat_dets = mysql_fetch_array($res_vat_dets);
                            $tax_id = 0;
                            $tax_rate = 0;

                            if($vat_dets) {
                            $data['tax_id'] = $vat_dets['tax_id'];
                            $data['tax_rate'] = $vat_dets['vat'];
                            }
                            
                            
                            $data['invoice_date'] = $invoice_date;
                            $data['invoice_due_date'] = isset($_POST['invoice_due_date'][$index]) ? mysql_real_escape_string($_POST['invoice_due_date'][$index], $link) : $invoice_date; 
                            $data['invoice_billing_period_start'] = $invoice_date;
                            $data['invoice_billing_period_end'] = $invoice_date;
                    
                            $total = isset($gatewayInvoiceGroups[$index]) ? $_POST['total'][$index] : $_POST['units'][$index] * $_POST['rate'][$index];
                            $data['invoice_sub_total'] = $total;
                            $data['invoice_net_total'] = $total;
                            $data['balance_amount'] =  $total;
                            
                            $data['contract_id'] = $contract_id;
                            //print_r($data); die;
                            
                            gateway_apply_invoice_tax($data,$_POST,$index,$link,$gatewayDestination);
                            foreach($data as $gatewayField=>$gatewayValue) $data[$gatewayField]=mysql_real_escape_string((string)$gatewayValue,$link);
                            $sqlquery = "INSERT INTO cron_invoice (invoice_no,contract_id,lead_id, deal_id, tax_id, invoice_date, invoice_due_date, invoice_ref_no, invoice_contact_no, invoice_vat, invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total, invoice_tax, invoice_tax_percentage, invoice_net_total, created_user_type, created_user, balance_amount, invoice_type) VALUES ('{$data['invoice_no']}', '{$data['contract_id']}','{$data['lead_id']}', '{$data['deal_id']}', '{$data['tax_id']}', '{$data['invoice_date']}', '{$data['invoice_due_date']}', '{$data['invoice_ref_no']}', '{$data['invoice_contact_no']}', '{$data['invoice_vat']}', '{$data['invoice_developer']}', '{$data['invoice_customer_name']}', '{$data['invoice_customer_address']}', '{$data['invoice_customer_contact']}', '{$data['invoice_complex']}', '{$data['invoice_sub_division']}', '{$data['invoice_unit']}', '{$data['invoice_owner']}', '{$data['invoice_billing_period_start']}', '{$data['invoice_billing_period_end']}', '{$data['invoice_sub_total']}', '{$data['invoice_tax']}', '{$data['invoice_tax_percentage']}', '{$data['invoice_net_total']}', '{$contract_created_user_type}', '{$created_user}', '{$data['balance_amount']}', '{$data['invoice_type']}')";
                            //echo $sqlquery; die;
                            $query= mysql_query($sqlquery,$link) or gateway_invoice_db_failure($link);
                         
                            if($query) {
                            
                                     $last_id = mysql_insert_id();gateway_plan_generated('cron_invoice',$last_id,$_POST,$index,$link);   

                                     $ii_date=$invoice_date;
                                     $ii_type=$_POST['item_type'][$index];
                                     $ii_item=$_POST['invoice_item'][$index];
                                     $ii_unit=$_POST['units'][$index];
                                     $ii_rate=$_POST['rate'][$index];
                                     $ii_total=$total;
                                     
                                    $item_sql = "INSERT INTO `cron_invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date','$ii_type','$ii_item','$ii_unit','$ii_rate','$ii_total')";
                                  
                                    if (isset($gatewayInvoiceGroups[$index])) { gateway_store_generated_items('cron_invoice_details', $last_id, $gatewayInvoiceGroups[$index], $link); } else { $result_itm_qry=mysql_query($item_sql,$link); } 
                            
                         }
                          
                        }else{
                            
                             if(!gateway_invoice_source_only($_POST,$index) && gateway_plan_enabled($_POST,$index) && $gatewayAutoActive && !gateway_invoice_is_future($invoice_date) && (empty($_POST['grouped_invoice_editor']) || !empty($_POST['enable_auto_invoice'])) && gateway_plan_unissued($_POST,$index,$link,$gatewayIssuedDates))
                             {
                                 
                                         $res_n_code = mysql_query("SELECT * FROM  invoice ORDER BY invoice_id DESC LIMIT 1",$link);
                                            $n_code = mysql_fetch_array($res_n_code);
                                            
                                            $year = date('Y');
                                            $max_id = "000001";
                                            $max_st = "INV/";
                                            $max_st = $max_st.$year.'-';
                                            if($n_code) {
                                            $max = $n_code['invoice_no'];

                                            if(($max)) {
                                                $max_no = substr($max, 9);
                                                $max_y = substr($max, 4);
                                                $max_yr = explode('-', $max_y);
                                            
                                                if(isset($max_yr[0]) && $year == $max_yr[0]) {
                                                  $increment = (int)$max_no + 1;
                                                  $invoice_no = $max_st.sprintf("%06d", $increment);
                                                } else {
                                                    $invoice_no = $max_st.$max_id;
                                                }
                                            } else {
                                                $invoice_no = $max_st.$max_id;
                                            }
                                            } else {
                                            $invoice_no = $max_st.$max_id;
                                            }
                                            
                                            $res_ckn_code = mysql_query("SELECT * FROM invoice WHERE invoice_no ='".$invoice_no."'",$link);
                                            $ckn_code = mysql_fetch_array($res_ckn_code);
                                            
                                            if($ckn_code) {
                                            if($n_code) {
                                                $max_rid = $n_code['invoice_id'];
                                                $max = $n_code['invoice_no'];
                                            
                                                if(($max_rid) && $max) {
                                                    $max_no = substr($max, 9);
                                                    $max_y = substr($max, 4);
                                                    $max_yr = explode('-', $max_y);
                                            
                                                    if(isset($max_yr[0]) && $year == $max_yr[0]) {
                                                      $increment = (int)$max_rid + 1;
                                                      $invoice_no = $max_st.sprintf("%06d", $increment);
                                                    } else {
                                                        $invoice_no = $max_st.$max_id;
                                                    }
                                                } else {
                                                    $invoice_no = $max_st.$max_id;
                                                }
                                            }
                                            }
                                            
                                            $data['invoice_no']=$invoice_no;
                                            $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checlist_his_id='".$_GET['id']."'  ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
                                            $row_deal = mysql_fetch_array($result_deal);
                                            
                                            
                                            $deal_id = 0;
                                            $invoice_ref_no = '';
                                            
                                            if($row_deal) {
                                            $data['deal_id'] = $row_deal['checklist_forin_id'];
                                            $data['lead_id']= $row_deal['checlist_his_id'];
                                            $data['invoice_ref_no']  = $row_deal['checklist_lead_id'];
                                            $data['invoice_customer_name'] = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
                                            $data['invoice_customer_address'] = $row_deal['lead_address'];
                                            $data['invoice_customer_contact'] = $row_deal['checklist_contact_no'];
                                            $data['invoice_complex'] = $row_deal['histor_building'];
                                            $data['invoice_sub_division'] = $row_deal['history_floor'];
                                            $data['invoice_unit'] = $row_deal['history_unit'];
                                            $data['invoice_owner'] = $row_deal['dev_name'];
                                            
                                            $data['complex'] = $row_deal['complex'];
                                            $data['sub_division'] = $row_deal['sub_division'];
                                            $data['unit_name'] = $row_deal['unit_no'];
                                            $data['history_type'] = $row_deal['history_type'];
                                            $data['invoice_type'] = "auto_invoice";
                                            
                                           $data['invoice_developer'] = $row_deal['dev_id'] ? $row_deal['dev_id'] : 0;
                                            }
                                            
                                            $res_vat_dets = mysql_query("SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1",$link);
                                            
                                            $vat_dets = mysql_fetch_array($res_vat_dets);
                                            $tax_id = 0;
                                            $tax_rate = 0;
                                            if($vat_dets) {
                                            $data['tax_id'] = $vat_dets['tax_id'];
                                            $data['tax_rate'] = $vat_dets['vat'];
                                            }
                                            
                                            $data['invoice_date'] = $invoice_date;
                                            $data['invoice_due_date'] = isset($_POST['invoice_due_date'][$index]) ? mysql_real_escape_string($_POST['invoice_due_date'][$index], $link) : $invoice_date; 
                                            $data['invoice_billing_period_start'] = $invoice_date;
                                            $data['invoice_billing_period_end'] = $invoice_date;
                                            
                                            $total = isset($gatewayInvoiceGroups[$index]) ? $_POST['total'][$index] : $_POST['units'][$index] * $_POST['rate'][$index];
                                            $data['invoice_sub_total'] = $total;
                                            $data['invoice_net_total'] = $total;
                                            $data['balance_amount'] =  $total;
                                            
                                            $data['contract_id']=$contract_id;
                                            
                            gateway_apply_invoice_tax($data,$_POST,$index,$link,$gatewayDestination);
                            foreach($data as $gatewayField=>$gatewayValue) $data[$gatewayField]=mysql_real_escape_string((string)$gatewayValue,$link);
                                            $sqlquery = "INSERT INTO invoice (invoice_no,lead_id, deal_id, tax_id, invoice_date, invoice_due_date, invoice_ref_no, invoice_contact_no, invoice_vat, invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total, invoice_tax, invoice_tax_percentage, invoice_net_total, created_user_type, created_user, balance_amount, invoice_type) VALUES ('{$data['invoice_no']}','{$data['lead_id']}', '{$data['deal_id']}', '{$data['tax_id']}', '{$data['invoice_date']}', '{$data['invoice_due_date']}', '{$data['invoice_ref_no']}', '{$data['invoice_contact_no']}', '{$data['invoice_vat']}', '{$data['invoice_developer']}', '{$data['invoice_customer_name']}', '{$data['invoice_customer_address']}', '{$data['invoice_customer_contact']}', '{$data['invoice_complex']}', '{$data['invoice_sub_division']}', '{$data['invoice_unit']}', '{$data['invoice_owner']}', '{$data['invoice_billing_period_start']}', '{$data['invoice_billing_period_end']}', '{$data['invoice_sub_total']}', '{$data['invoice_tax']}', '{$data['invoice_tax_percentage']}', '{$data['invoice_net_total']}', '{$contract_created_user_type}', '{$created_user}', '{$data['balance_amount']}', '{$data['invoice_type']}')";
        
                                            $query= mysql_query($sqlquery,$link) or gateway_invoice_db_failure($link);
                                         
                                            if($query) {
                                            
                                                     $last_id = mysql_insert_id();gateway_plan_generated('invoice',$last_id,$_POST,$index,$link);   
                                                     $ii_date=$invoice_date;
                                                     $ii_type=$_POST['item_type'][$index];
                                                     $ii_item=$_POST['invoice_item'][$index];
                                                     $ii_unit=$_POST['units'][$index];
                                                     $ii_rate=$_POST['rate'][$index];
                                                     $ii_total=$total;
                                                     
                                                    $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date','$ii_type','$ii_item','$ii_unit','$ii_rate','$ii_total')";
                                                 
                                                    if (isset($gatewayInvoiceGroups[$index])) { gateway_store_generated_items('invoice_details', $last_id, $gatewayInvoiceGroups[$index], $link); } else { $result_itm_qry=mysql_query($item_sql,$link); } 
                                                    
                                                      $last_det_id = mysql_insert_id();

                                                     $us_item_sql = "INSERT INTO `invoice_user_stamp` (invoice_id, invoice_detail_id, created_user_type, created_user, module) VALUES ('$last_id', '$last_det_id', '{$contract_created_user_type}', '{$created_user}', 'Add')";

                                                     $result_usitm_qry=mysql_query($us_item_sql,$link);
                                                                    
                                            }
                                 
                             }
                        }
		    
        $total_amount += gateway_invoice_total($_POST,$index);
        if(isset($gatewayRecurringCopies[$index])) continue;
        	$recordExist11 = "SELECT count(auto_invoice_id) as TotalInvoiceCount,invoice_no  FROM contract_invoice where contract_id='".$_GET['contractid']."' and type=1 ";
    $result11 = mysql_query($recordExist11,$link);
    $row11 = mysql_fetch_array($result11);
    if($row11['TotalInvoiceCount'] >0 ){
        $zz= ($row11['TotalInvoiceCount'] + 1);
        $invoice_no_st11 = explode("-",$row11['invoice_no']);
        if($invoice_no_st11){
            $rand11 = $invoice_no_st11[1];
            $rand_invoice_no = "INV/".date("Y")."-".$rand11."-".$zz;
        }
    } else { 
        $z=1;
        $rand = rand(100000,999999);
        $rand_invoice_no = "INV/".date("Y")."-".$rand."-".$z;
    }
    $us_contract_invoice = "
        INSERT INTO `contract_invoice` (
            contract_id,
            contract_id_line,
            invoice_no,
            invoice_date,
            invoice_due_date,
            item_date,
            item_type,
            item,
            description,
            units,
            rate,
            total,
            total_of_all_items,
            yes_no,	
            clone_day
        ) VALUES (
            '".$contract_id."', 
            '".mysql_real_escape_string($contreact_ref_no,$link)."',  
            '".$rand_invoice_no."', 
            '".mysql_real_escape_string($invoice_date)."',
            '".mysql_real_escape_string($_POST['invoice_due_date'][$index])."',
            '".mysql_real_escape_string($_POST['item_date'][$index])."',
            '".mysql_real_escape_string($_POST['item_type'][$index])."',
            '".mysql_real_escape_string($_POST['invoice_item'][$index])."',
            '".mysql_real_escape_string($_POST['notesforpayment'][$index])."',
            '".mysql_real_escape_string($_POST['units'][$index])."',
            '".mysql_real_escape_string($_POST['rate'][$index])."',
            '".mysql_real_escape_string($_POST['total'][$index])."',
            '".mysql_real_escape_string($_POST['total'][$index])."', 
            '".mysql_real_escape_string($_POST['yes_no'][$index])."',
            '".mysql_real_escape_string(!empty($_POST['invoice_day'][$index])?$_POST['invoice_day'][$index]:30)."'
        )";
//echo $us_contract_invoice; die;
    mysql_query($us_contract_invoice, $link) or gateway_invoice_db_failure($link);
    $gatewayScheduleId=mysql_insert_id($link);gateway_store_frequency($gatewayScheduleId,$_POST,$index,$link);
    if (isset($gatewayInvoiceGroups[$index])) { gateway_store_schedule_items($gatewayScheduleId, $gatewayInvoiceGroups[$index], $link); }
    
   
}
            $gaActualTotalResult=mysql_query("SELECT COALESCE(SUM(invoice_net_total),0) AS total FROM invoice WHERE lead_id='".(int)$_GET['id']."' AND invoice_type='auto_invoice' AND is_delete<>1",$link) or gateway_invoice_db_failure($link);
            $gaActualTotal=mysql_fetch_assoc($gaActualTotalResult);
            $gaTotalInvoiced=(float)$gaActualTotal['total'];
            $gaOutstanding=$total_amount-$gaTotalInvoiced;
            $delete_cinvoice_query = "DELETE FROM contract_invoice_total WHERE contract_id = '$contract_id' AND type=1";
            mysql_query($delete_cinvoice_query, $link) or gateway_invoice_db_failure($link);
        $ins_query = "INSERT INTO `contract_invoice_total`
        (
            contract_id,
            type,
            total_contract_value,
            total_invoice,
            total_oustanding
        ) 
        VALUES (
            '".$contract_id."',
            '1',
            '".$total_amount."',
            '".$gaTotalInvoiced."',
            '".$gaOutstanding."'
        )";
    
        mysql_query($ins_query,$link) or gateway_invoice_db_failure($link);
        mysql_query('COMMIT', $link) or gateway_invoice_db_failure($link);
        mysql_query("SELECT RELEASE_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."')",$link);
}
    catch(Exception $e) {
                mysql_query('ROLLBACK', $link);
                mysql_query("SELECT RELEASE_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."')",$link);
                http_response_code(422);
                die('<div class="alert alert-danger">Unable to save invoice groups: '.htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8').'</div>');
        }
        $last_id = $contract_data;
        if (!$gatewayDestination && $gatewaySourceUnit > 0) {
            $history_check = mysql_query("SELECT 1 FROM contract_unit_history WHERE contract_id=$last_id LIMIT 1", $link);
            if ($history_check && !mysql_num_rows($history_check)
                && ($existing_unit = gateway_contract_billing_unit($gatewaySourceUnit, $link))) {
                $existing_building = (int)$existing_unit['building_id'];
                $existing_floor = (int)$existing_unit['building_floor_id'];
                $history_start = mysql_real_escape_string($periodStart !== '' ? $periodStart : $row['contract_checkin'], $link);
                $history_end = mysql_real_escape_string($periodEnd !== '' ? $periodEnd : $row['contract_check_out'], $link);
                mysql_query("INSERT INTO contract_unit_history (contract_id,complex,sub_division,unit,date_from,date_to,active_unit)
                    VALUES ($last_id,$existing_building,$existing_floor,$gatewaySourceUnit,'$history_start','$history_end',1)", $link);
            }
        }

		$count_billing_cyc = count($_POST['billing_from']);
		if(sizeof($count_billing_cyc) != 0) {
			$sql_bill_d ="DELETE FROM `contract_billing` WHERE contract_id='".$last_id."'";
			mysql_query($sql_bill_d,$link);


			for($i=0;$i<$count_billing_cyc;$i++){			
				$billing_unit_no = $_POST['billing_unit_no'][$i];
				$billing_daily_rate = $_POST['billing_daily_rate'][$i];
				$billing_from = $_POST['billing_from'][$i];
				$billing_to = $_POST['billing_to'][$i];
				$billing_monthly_contract_rent = $_POST['billing_monthly_contract_rent'][$i];
				$billing_remark = $_POST['billing_remark'][$i];
				$is_active = $_POST['is_active'][$i];
				$bill_sts = $_POST['bill_sts'][$i];
				$billing_id = $_POST['billing_id'][$i];
				
				$sqlnew_bcyc = "INSERT INTO contract_billing(contract_id,billing_unit_no,billing_from,billing_to,billing_daily_rate,billing_monthly_contract_rent,billing_remark,is_active,bill_sts) values ('$last_id','$billing_unit_no','$billing_from','$billing_to','$billing_daily_rate','$billing_monthly_contract_rent','$billing_remark','$is_active','$bill_sts')";
				// echo $sqlnew_bcyc;die();
				mysql_query($sqlnew_bcyc,$link);
			}
		}

		$count_dep_his = count($_POST['deposit_date']);
		$con_iid = $_GET['id'];
		
        $contract_id_qry = mysql_query("SELECT contract_id FROM tbl_contract  where contract_booking_id='".$con_iid."' AND contreact_ref_no IS NOT NULL",$link);

					if(mysql_num_rows($contract_id_qry)>0){
					    $row_con=mysql_fetch_array($contract_id_qry);
					    if($row_con){
					        $contract_id = $row_con['contract_id'];
					    }else{
					        echo "Contract ID doesn't exist"; die;
					    }
						
					}
					
					
		if(sizeof($count_dep_his) != 0) {
			$sql_bill_d ="DELETE FROM `deposit_history` WHERE contract_id='".$contract_id."'";
			mysql_query($sql_bill_d,$link);


			for($i=0;$i<$count_dep_his;$i++){			
				$deposit_date = $_POST['deposit_date'][$i];
				$deposit_desc = $_POST['deposit_desc'][$i];
				$deposit_pay_method = $_POST['deposit_pay_method'][$i];
				$depodit_amount = $_POST['depodit_amount'][$i];
				$deposit_action = $_POST['deposit_action'][$i];
				$depeditid = $_POST['depeditid'][$i];
				
				$sqlnew_bcyc = "INSERT INTO deposit_history(contract_id,deposit_date,deposit_desc,deposit_pay_method,depodit_amount,deposit_action) values ('$contract_id','$deposit_date','$deposit_desc','$deposit_pay_method','$depodit_amount','$deposit_action')";
				// echo $sqlnewbill;die();
				mysql_query($sqlnew_bcyc,$link);
			}
		}

		$countpayment = count($_POST['installmenttype']);
		if($countpayment != 0) {
			for($i=0;$i<$countpayment;$i++){			
				// $payment_issue_date = $_POST['payment_issue_date'][$i];
				// $paymentname = $_POST['payment_name'][$i];
				$paymenttype = $_POST['installmenttype'][$i];
				$amount = $_POST['payment_amount'][$i];
				// $duedate = $_POST['payment_duedate'][$i];
				$paymentstatus =  $_POST['paymentstatus'][$i];
				$paymentnotes =  $_POST['notesforpayment'][$i];
				$editpayid = $_POST['paymenteditid'][$i];
				$editbill_id = $_POST['paymentbill_id'][$i];
				
				if($editpayid==""){
					// $resultbillswithdate = mysql_query("SELECT a.* FROM tbl_bills a where a.conract_id='".$last_id."' AND a.bill_date='".date('Y-m-d',strtotime($paymentname))."'",$link);
					$resultbillswithdate = mysql_query("SELECT a.* FROM tbl_bills a where a.conract_id='".$last_id."'",$link);

					if(mysql_num_rows($resultbillswithdate)>0){
						$billswithdate = mysql_fetch_array($resultbillswithdate);
						$billid = $billswithdate['bill_id'];
					} else {
						// $sqlnewbill = "INSERT INTO tbl_bills(bill_date,bill_type,bill_unit_no,bill_renter_or_owner_id,bill_user_type,total_amount,amount_currency,remarks,bill_status,conract_id,due_date) values ('$paymentname','contract','$_POST[entity_id]','$_POST[owner_id_new]','$_POST[owner_typesnew]','$amount','USD','$paymentnotes','$paymentstatus','$last_id','$duedate')";
						$sqlnewbill = "INSERT INTO tbl_bills(bill_type,bill_unit_no,bill_renter_or_owner_id,bill_user_type,total_amount,amount_currency,remarks,bill_status,conract_id) values ('contract','$_POST[entity_id]','$_POST[owner_id_new]','$_POST[owner_typesnew]','$amount','USD','$paymentnotes','$paymentstatus','$last_id')";
						// echo $sqlnewbill;die();
						mysql_query($sqlnewbill,$link);
						$billid = mysql_insert_id();
						$updatebilling = "UPDATE `tbl_bills` SET `bill_reference_no`='#IN000".$billid."' WHERE bill_id='".$billid."'";


						mysql_query($updatebilling,$link);

					}


					
					// $sqlnewupayment = "INSERT INTO tbl_bill_details(bill_id,issue_date,bill_type_id,bill_detail_type,fare_amount,paid_fare_amount,bill_date,bill_due_date) values ('$billid','$payment_issue_date','$paymenttype','payments','$amount','0','$paymentname','$duedate')";
					$sqlnewupayment = "INSERT INTO tbl_bill_details(bill_id,bill_type_id,bill_detail_type,fare_amount,paid_fare_amount) values ('$billid','$paymenttype','payments','$amount','0')";
					// echo $sqlnewupayment;die();
					mysql_query($sqlnewupayment,$link);

					// $paymentid = mysql_insert_id();
					// $updatecontrefpay = "UPDATE `tbl_payment_installment` SET `invoice_no`='CP00".$paymentid."' WHERE intallment_id='".$paymentid."'";


					//mysql_query($updatecontrefpay,$link);

				}else{
					if($editbill_id) {
						$sqlnewbillupayment_up = "UPDATE `tbl_bills` SET `remarks`='".$paymentnotes."' WHERE bill_id='".$editbill_id."'";
						mysql_query($sqlnewbillupayment_up,$link);
					}

					// $sqlnewupayment_up = "UPDATE `tbl_bill_details` SET `bill_type_id`='".$paymenttype."',fare_amount='".$amount."',bill_date='".$paymentname."',bill_due_date='".$duedate."' WHERE bill_detail_id='".$editpayid."'";
					// mysql_query($sqlnewupayment_up,$link);

					// $sqlnewupayment = "UPDATE `tbl_payment_installment` SET `bill_type`='".$paymenttype."',`issue_date`='".$payment_issue_date."',payment_date='".$paymentname."',payment_amount='".$amount."',payment_status='".$paymentstatus."',payment_duedate='".$duedate."',payment_note='".$paymentnotes."' WHERE intallment_id='".$editpayid."'";
					$sqlnewupayment = "UPDATE `tbl_payment_installment` SET `bill_type`='".$paymenttype."',payment_amount='".$amount."',payment_status='".$paymentstatus."',payment_note='".$paymentnotes."' WHERE intallment_id='".$editpayid."'";
					mysql_query($sqlnewupayment,$link);
				}
			}
		} else {
			$sql_billpay_d ="DELETE FROM `tbl_bills` WHERE conract_id='".$last_id."'";
			mysql_query($sql_billpay_d,$link);
		}


		$count_depends = count($_POST['depen_name']);
         function generate_salt($cost = 10) {
        $salt = sprintf('$2y$%02d$', $cost) . substr(strtr(base64_encode(openssl_random_pseudo_bytes(16)), '+', '.'), 0, 22);
        return $salt;
    }
		if($count_depends != 0) {
	      for($i = 0; $i < $count_depends; $i++) {			
    $depen_name = $_POST['depen_name'][$i];
    $depen_relation = $_POST['depen_relation'][$i];
    $depen_nationality = $_POST['depen_nationality'][$i];
    $depen_gender = $_POST['depen_gender'][$i];
    $occ_type = $_POST['occ_type'][$i];
    $depen_ph_no = $_POST['depen_ph_no'][$i];
    $depen_dob = $_POST['depen_dob'][$i];
    $depen_passport_no = $_POST['depen_passport_no'][$i];
    $depen_passport_expiry_date = isset($_POST['depen_passport_expiry_date'][$i]) ? $_POST['depen_passport_expiry_date'][$i] : '';
    $depen_visitor_type = isset($_POST['depen_visitor_type'][$i]) && $_POST['depen_visitor_type'][$i] === 'foreigner' ? 'foreigner' : 'cambodian_citizen';
    $existing_passport_photo = isset($_POST['existing_depen_passport_photo'][$i]) ? $_POST['existing_depen_passport_photo'][$i] : '';
    $existing_identity_card_photo = isset($_POST['existing_depen_identity_card_photo'][$i]) ? $_POST['existing_depen_identity_card_photo'][$i] : '';
    $depen_passport_photo = uploadDependentDocument('depen_passport_photo', $i, $existing_passport_photo);
    $depen_identity_card_photo = uploadDependentDocument('depen_identity_card_photo', $i, $existing_identity_card_photo);
    $existing_visa_file = isset($_POST['existing_depen_visa_file'][$i]) ? $_POST['existing_depen_visa_file'][$i] : '';
    $depen_visa_file = uploadDependentDocument('depen_visa_file', $i, $existing_visa_file);
    $depen_visa_expiry_date = isset($_POST['depen_visa_expiry_date'][$i]) ? $_POST['depen_visa_expiry_date'][$i] : '';
    $depen_laundry_service = isset($_POST['depen_laundry_service'][$i]) && $_POST['depen_laundry_service'][$i] === 'yes' ? 'yes' : 'no';
    $depen_parking = $_POST['depen_parking'][$i];  
    $depen_from_date = $_POST['depen_from_date'][$i]; 
    $depen_to_date = $_POST['depen_to_date'][$i]; 
    $depen_password = $_POST['depen_password'][$i];  
    $depeneditid = $_POST['depeneditid'][$i];
    $contract_id = $_GET['contractid'];
    
    $cid = $_GET['id'];

   

    if ($depeneditid == "") {

        $hashed_password = !empty($depen_password) ? crypt($depen_password, generate_salt()) : '';


        $sqlnew_depends = "INSERT INTO contract_dependencies(contract_id, contract_booking_id, depen_name, depen_relation, depen_nationality, depen_gender,occ_type, depen_ph_no, depen_dob, depen_passport_no, depen_passport_expiry_date, depen_visitor_type, depen_passport_photo, depen_identity_card_photo, depen_visa_file, depen_visa_expiry_date, depen_laundry_service, depen_parking, depen_from_date, depen_to_date, password) 
        VALUES ('$contract_id', '$cid', '$depen_name', '$depen_relation', '$depen_nationality', '$depen_gender','$occ_type', '$depen_ph_no', '$depen_dob', '$depen_passport_no', '$depen_passport_expiry_date', '$depen_visitor_type', '$depen_passport_photo', '$depen_identity_card_photo', '$depen_visa_file', '$depen_visa_expiry_date', '$depen_laundry_service', '$depen_parking', '$depen_from_date', '$depen_to_date', '$hashed_password')";

        mysql_query($sqlnew_depends, $link);
    } else {

        $sqlnewup_depends = "UPDATE `contract_dependencies` 
        SET `depen_name` = '$depen_name', `depen_relation` = '$depen_relation', `depen_nationality` = '$depen_nationality', `depen_gender` = '$depen_gender',`occ_type`= '$occ_type', `depen_ph_no` = '$depen_ph_no', `depen_dob` = '$depen_dob', `depen_passport_no` = '$depen_passport_no', `depen_passport_expiry_date` = '$depen_passport_expiry_date', `depen_visitor_type` = '$depen_visitor_type', `depen_passport_photo` = '$depen_passport_photo', `depen_identity_card_photo` = '$depen_identity_card_photo', `depen_visa_file` = '$depen_visa_file', `depen_visa_expiry_date` = '$depen_visa_expiry_date', `depen_laundry_service` = '$depen_laundry_service', `depen_parking` = '$depen_parking', `depen_from_date` = '$depen_from_date', `depen_to_date` = '$depen_to_date'";
        

        if (!empty($depen_password)) {
            $hashed_password = crypt($depen_password, generate_salt());
            $sqlnewup_depends .= ", `password` = '$hashed_password'";
        }


        $sqlnewup_depends .= " WHERE depen_id = '$depeneditid'";

        mysql_query($sqlnewup_depends, $link);
    }
}


} else {
	$sql_depen_d = "DELETE FROM `contract_dependencies` WHERE contract_id = '$last_id' and contract_booking_id='$cid'";
	mysql_query($sql_depen_d, $link);
}


		$count_con_itmz = count($_POST['issued_item']);
		$con_iid = $_GET['id'];
		
        $contract_id_qry = mysql_query("SELECT contract_id FROM tbl_contract  where contract_booking_id='".$con_iid."' AND contreact_ref_no IS NOT NULL",$link);

					if(mysql_num_rows($contract_id_qry)>0){
					    $row_con=mysql_fetch_array($contract_id_qry);
					    if($row_con){
					        $contract_id = $row_con['contract_id'];
					    }else{
					        echo "Contract ID doesn't exist"; die;
					    }
						
					}
					
					
		if($count_con_itmz != 0) {
			for($i=0;$i<$count_con_itmz;$i++){			
				$issued_item = $_POST['issued_item'][$i];
				$issued_item_desc = $_POST['issued_item_desc'][$i];
				$item_issued_date = $_POST['item_issued_date'][$i];
				$item_return_date = $_POST['item_return_date'][$i];
				$item_remarks = $_POST['item_remarks'][$i];
				$close_status =  $_POST['close_status'][$i];
				$itemzeditid = $_POST['itemzeditid'][$i];
				
				if($itemzeditid==""){
					$sqlnew_itmz = "INSERT INTO contract_items(contract_id,issued_item,issued_item_desc,issued_date,return_date,item_remarks,close_status) values ('$contract_id','$issued_item','$issued_item_desc','$item_issued_date','$item_return_date','$item_remarks','$close_status')";
			
					mysql_query($sqlnew_itmz,$link);
				}else{
					$sqlnewup_itemz = "UPDATE `contract_items` SET `issued_item`='".$issued_item."',`issued_item_desc`='".$issued_item_desc."',issued_date='".$item_issued_date."',return_date='".$item_return_date."',item_remarks='".$item_remarks."',close_status='".$close_status."' WHERE con_item_id='".$itemzeditid."'";
					mysql_query($sqlnewup_itemz,$link);
				}
			}
		} else {
			$sql_itmz_d ="DELETE FROM `contract_items` WHERE contract_id='".$last_id."'";
			mysql_query($sql_itmz_d,$link);
		}
        
		$countutility = count($_POST['utility_contract_master_id']);
		if($countutility != 0) {
			for($i=0;$i<$countutility;$i++){
				$utilitymasterid = $_POST['utility_contract_master_id'][$i];
				$indexmeterreading = $_POST['utility_contract_index_meter_reading'][$i];
				$amountperunit = $_POST['utility_contract_amount_per_unit'][$i];
				$payperiodid = $_POST['utility_contract_pay_period'][$i];
				$utileditid = $_POST['utilityeditid'][$i];
				if($utileditid==''){
				    $con_iid = $_GET['id'];
		
        $contract_id_qry = mysql_query("SELECT contract_id FROM tbl_contract  where contract_booking_id='".$con_iid."' AND contreact_ref_no IS NOT NULL",$link);

					if(mysql_num_rows($contract_id_qry)>0){
					    $row_con=mysql_fetch_array($contract_id_qry);
					    if($row_con){
					        $contract_id = $row_con['contract_id'];
					    }else{
					        echo "Contract ID doesn't exist"; die;
					    }
						
					}
				    
					$sqlnewutil = "INSERT INTO tbl_utility_contract(utility_contract_master_id,utility_contract_index_meter_reading,utility_contract_amount_per_unit,utility_contract_pay_period,utility_contract_ids) values ('$utilitymasterid','$indexmeterreading','$amountperunit','$payperiodid','$contract_id')";

				}else{
				    
					$sqlnewutil = "UPDATE `tbl_utility_contract` SET `utility_contract_index_meter_reading`='".$utilitymasterid."',utility_contract_index_meter_reading='".$indexmeterreading."',utility_contract_amount_per_unit='".$amountperunit."',utility_contract_pay_period='".$payperiodid."' WHERE utility_cmainprimary_id='".$utileditid."'";
				}
				
				mysql_query($sqlnewutil,$link);
			}
		} else {
			$sql_uty_con_d ="DELETE FROM `tbl_utility_contract` WHERE utility_contract_ids='".$last_id."'";
			mysql_query($sql_uty_con_d,$link);
		}

		//upload attachments
		if(isset($_FILES['file'])){
			$files	=	$_FILES['file'];
			add_attachments($files, 'add_fund', $last_id, '../uploads/add_fund/', $link, 1);
		}
		 
    $fcid = $_GET['id'];
    $contractid = $_GET['contractid'];
    $pst_id = $_POST['pst_id'];

    $delete_query = "DELETE FROM parking_allocations WHERE fcid = '$fcid' AND contractid = '$contractid'";
    mysql_query($delete_query, $link);
    //echo "<pre>"; print_r($_POST); die; 
    foreach ((isset($_POST['from']) && is_array($_POST['from']) ? $_POST['from'] : array()) as $index => $from) {
        $to = $_POST['to'][$index];

        $query = "INSERT INTO parking_allocations (fcid, contractid, pst_id, from_slot, to_slot) 
                         VALUES ('$fcid', '$contractid', '$pst_id', '$from', '$to')";
              //die($query);          
        mysql_query($query, $link);
    }
		// Invoices of this contract follow the unit's biller profile (older paths stored the developer id).
		require_once __DIR__ . '/../invoice/unit_biller_sync.php';
		try { gateway_sync_booking_invoice_billers((int)$fcid, $link); }
		catch (Exception $e) { error_log('Contract biller sync failed: ' . $e->getMessage()); }
		mysql_close($link);
		$url = WEB_URL . 'booking/booking_list_final.php?check_his_id='.(int)$fcid;
		// Stop here: rendering the edit page after the DB link is closed only produced warnings.
		while (ob_get_level() > 0) { ob_end_clean(); }
		if (!headers_sent()) { header('Location: ' . $url, true, 303); }
		echo '<script>window.location.href=' . json_encode($url) . ';</script>';
		exit;

}
		else {
			//print_r($sql);
			die(mysql_error());
		}
	}
}


function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        substr($s,0,8) . '-' . 
        substr($s,8,4) . '-' . 
        substr($s,12,4). '-' . 
        substr($s,16,4). '-' . 
        substr($s,20); 
    return $guidText;
}

function uploadDependentDocument($field_name, $index, $existing_file = '') {
    if (!isset($_FILES[$field_name]['error'][$index]) || $_FILES[$field_name]['error'][$index] === UPLOAD_ERR_NO_FILE) {
        return $existing_file;
    }
    if ($_FILES[$field_name]['error'][$index] !== UPLOAD_ERR_OK || $_FILES[$field_name]['size'][$index] > 5242880) {
        return $existing_file;
    }

    $extension = strtolower(pathinfo($_FILES[$field_name]['name'][$index], PATHINFO_EXTENSION));
    if (!in_array($extension, array('jpg', 'jpeg', 'png', 'pdf'))) {
        return $existing_file;
    }

    $new_filename = NewGuid() . '.' . $extension;
    if (move_uploaded_file($_FILES[$field_name]['tmp_name'][$index], ROOT_PATH . '/img/upload/' . $new_filename)) {
        return $new_filename;
    }
    return $existing_file;
}

//for image upload
function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = substr($filename, strrpos($filename, '.') + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}

//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0) {
	
	$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

	mysql_query($sql_d,$link);
    
	$errors= array();
	foreach($files['tmp_name'] as $key => $tmp_name ){
		$file_name 	= 	$key.$files['name'][$key];
		$file_size 	=	$files['size'][$key];
		$file_tmp 	=	$files['tmp_name'][$key];
		$file_type	=	$files['type'][$key];

		if($file_size > 2097152){
			$errors[]='File size must be less than 2 MB';
		}   
				
		$sql = "INSERT INTO tbl_attachments(attachment_name,related_type,related_id,status) values('$file_name','$related_type', '$related_id', '$status')";

		mysql_query($sql,$link);

		if(empty($errors)==true){
			if(is_dir($desired_dir)==false){
				mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			}
			if(is_dir("$desired_dir/".$file_name)==false){
				move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
			}else{                  //rename the file if another one exist
				$new_dir=$desired_dir.$file_name.time();
				 rename($file_tmp,$new_dir) ;       
			}
			mysql_query($query);      
		}else{
			print_r($errors);
		}  
	}
}


function upload_file($files = null, $desired_dir = null) {
	
		$file_name 	= 	time().$files['name'];
		$file_size 	=	$files['size'];
		$file_tmp 	=	$files['tmp_name'];
		$file_type	=	$files['type'];

		if($file_size > 5097152){
			$errors[]='File size must be less than 5 MB';
		}

		if(empty($errors)==true){
			if(is_dir($desired_dir)==false){
				mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			}
			if(is_dir("$desired_dir/".$file_name)==false){
				move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
			}else{                  //rename the file if another one exist
				$new_dir=$desired_dir.$file_name.time();
				rename($file_tmp,$new_dir);       
			}
			return $file_name;
		}else{
			return '';
		}
}



if(isset($_GET['id']) && $_GET['id'] != '') {
	$result = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_checklist_history a left join tbl_contract e on e.contract_booking_id = a.checlist_his_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id left join tbl_add_employee c on c.eid = b.employee left join tbl_add_agency d on d.fid = b.agency where a.checlist_his_id='".$_GET["id"]."'",$link);

	if($row = mysql_fetch_array($result)){
	  	if($row['contract_img'] != ''){
	        $image_emp = WEB_URL . 'img/upload/' . $row['contract_img'];
	        $img_track = $row['contract_img'];
      	}

      	$unit_profile_id = 0;


?>




           













<!-- Content Header (Page header) -->
<style>
    .box.box-info.leadbox {
    padding: 16px 5px;
}
.qr-btn{
    padding:7px 15px;
    text-decoration:none;
    background:#b23939;
    color:#fff;
    margin-top:25px;
}
.qr-btn:hover{
    color:#fff;
}
.d_Flex{
    display:flex;
    justify-content:center;
    align-items:center;
}
.parking-qr {
    width: 100%;
    height: 300px;
    display: flex;
    justify-content: center;
    align-items: center;
    padding:10px;
}
.parking-qr img{
    width:250px;
    height:250px;
}
.parking-qr-details{
    padding:10px;
}
.parking-qr-details p{
    font-size:16px;
    margin-top:10px;
    color:#000;
    font-weight:600;
    display:flex;
    justify-content:space-between;
}

.btn-hv{
    color:#364978;
}
.btn-hv:hover{
    color:#fff;
}
.insiderows{
    padding-top:10px;
}
select {
-webkit-appearance: listbox !important;

}

.contract-service-days-cs {
    font-family: inherit;
    color: #333333;
    padding: 10px 0;
    display: flex;
}

/* Style the main title label */
.contract-service-days > label:first-of-type {
    font-weight: 600;
    font-size: 14px;
    color: #0a2540;
    margin-right: 16px;
    min-width: 110px;
}

/* Style each checkbox option label */
.contract-service-days label:not(:first-of-type) {
   
    cursor: pointer;
    font-size: 14px;
    font-weight: 400;
    color: #4a5568;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 6px 12px;
    border-radius: 6px;
    margin-right: 8px;
    margin-bottom: 6px;
    transition: all 0.2s ease-in-out;
}

/* Customize the native checkboxes */
.contract-service-days input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    width: 16px;
    height: 16px;
    border: 2px solid #cbd5e1;
    border-radius: 4px;
    outline: none;
    margin-right: 6px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background-color: #ffffff;
    transition: all 0.2s ease;
}

/* Checkbox Checked State */
.contract-service-days input[type="checkbox"]:checked {
    background-color: #0a2540;
    border-color: #0a2540;
}

/* Add a checkmark icon using CSS */
.contract-service-days input[type="checkbox"]:checked::after {
    content: "";
    width: 4px;
    height: 8px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
    margin-bottom: 2px;
}

/* Highlight the wrapper label when its checkbox is checked */
.contract-service-days input[type="checkbox"]:checked + span, /* If wrapped in a span */
.contract-service-days input[type="checkbox"]:checked {
    /* Triggers state change for parent label */
}

/* Parent label highlight when checked (using CSS has() selector) */
.contract-service-days label:not(:first-of-type):has(input[type="checkbox"]:checked) {
    background-color: #f0f4f8;
    border-color: #0a2540;
    color: #0a2540;
    font-weight: 500;
}

/* Hover effects */
.contract-service-days label:not(:first-of-type):hover {
    border-color: #0a2540;
}

.lnd-slots p{
margin:15px 0;}

/* Day Block Card Styling */
.lnd-slots .laundry-slot-day {
   
   background-color: #e0e6f3 !important;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px;
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #0a2540;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    float: none;
    margin: 5px 10px !important;
min-height: 100px;
}

.lnd-slots .laundry-slot-day:hover {
    border-color: #cbd5e1;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}

/* Multi-Select Box Styling */
.lnd-slots .laundry-slot-day select {
       margin-top: 8px;
    width: 190px;
    min-width: unset !important;
    height: 40px !important;
    padding: 6px;
    font-size: 13px;
    font-family: inherit;
    color: #334155;
    background-color: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 6px !important;
    outline: none;
    transition: all 0.2s ease-in-out;
}

/* Multi-Select Focus & Active States */
.lnd-slots .laundry-slot-day select:focus {
    border-color: #0a2540;
    box-shadow: 0 0 0 3px rgba(10, 37, 64, 0.15);
    background-color: #ffffff;
}

/* Styling Options inside Multi-Select */
.lnd-slots .laundry-slot-day select option {
    padding: 6px 10px;
    border-radius: 4px;
    margin-bottom: 2px;
}

.lnd-slots .laundry-slot-day select option:checked {
    background-color: #0a2540 linear-gradient(0deg, #0a2540 0%, #0a2540 100%);
    color: #ffffff;
}

/* Disabled State Styling */
.lnd-slots .laundry-slot-day select:disabled {
    background-color: #f1f5f9;
    border-color: #e2e8f0;
    color: #94a3b8;
    cursor: not-allowed;
}

.cnt-unit-his-mn {
       font-family: inherit;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    /* background-color: #f8fafc; */
    /* border: 1px solid #e2e8f0; */
    border-radius: 12px;
    padding: 0 16px;
}

/* Individual Widget Cards */
.cnt-unit-his-mn > div[class*="gj_cuh_"] {
   flex: 1 1 150px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background-color: #e1f6ca;
    border: 1px solid #0760154d;
    border-radius: 8px;
    padding: 12px 16px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: all 0.2s ease-in-out;
}

/* Widget Card Hover Effect */
.cnt-unit-his-mn > div[class*="gj_cuh_"]:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 10px rgba(10, 37, 64, 0.06);
    transform: translateY(-1px);
}

/* Widget Title / Label */
.cnt-unit-his-mn label {
   font-size: 11px !important;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #64748b;
    margin-bottom: 6px;
    display: block;
}

/* Widget Value Text */
.cnt-unit-his-mn p {
    font-size: 16px !important;
    font-weight: 600;
    color: #1e293b !important;
    margin: 0;
    line-height: 1.3;
}

/* Special Accent Widget: Complex */
.cnt-unit-his-mn .gj_cuh_compl_div {
    border-left: 3px solid #0a2540;
}

.cnt-unit-his-mn .gj_cuh_complex {
    color: #0a2540;
}

/* Date Widgets */
.cnt-unit-his-mn .gj_cuh_fromdate,
.cnt-unit-his-mn .gj_cuh_todate {
    font-size: 13px;
    color: #475569;
    letter-spacing: -0.2px;
}

/* Active Status Badge Widget */
.cnt-unit-his-mn .gj_cuh_active {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: fit-content;
    background-color: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    font-size: 12px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
}

.ga-group-fields {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 14px 16px !important;
    align-items: start !important;
    width: 100% !important;
    box-sizing: border-box !important;
    padding: 16px !important;
}

/* Hide the group checkbox from the layout */
.ga-group-fields > .ga-selected-group {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    opacity: 0 !important;
    pointer-events: none !important;
}

/* All labels */
.ga-group-fields > label {
    display: flex !important;
    flex-direction: column !important;
    justify-content: flex-start !important;
    align-items: stretch !important;
    gap: 6px !important;
    width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    box-sizing: border-box !important;
    font-size: 13px !important;
    line-height: 1.4 !important;
}

/* First row: four fields */
.ga-group-fields > label:nth-of-type(1) {
    grid-column: 1 !important;
    grid-row: 1 !important;
}

.ga-group-fields > label:nth-of-type(2) {
    grid-column: 2 !important;
    grid-row: 1 !important;
}

.ga-group-fields > label:nth-of-type(3) {
    grid-column: 3 !important;
    grid-row: 1 !important;
}

.ga-group-fields > label:nth-of-type(4) {
    grid-column: 4 !important;
    grid-row: 1 !important;
}

/* Second row */
.ga-group-fields > label:nth-of-type(5) {
    grid-column: 1 !important;
    grid-row: 2 !important;
}

.ga-group-fields > label:nth-of-type(6) {
    grid-column: 2 !important;
    grid-row: 2 !important;
}

.ga-group-fields > label:nth-of-type(7) {
    grid-column: 3 !important;
    grid-row: 2 !important;
}

/* Inputs and select */
.ga-group-fields > label input:not([type="checkbox"]),
.ga-group-fields > label select {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    height: 38px !important;
    padding: 8px 10px !important;
    margin: 0 !important;
    box-sizing: border-box !important;
    border-radius: 4px !important;
}

/* Recurring checkbox */
.ga-group-fields > label input[type="checkbox"] {
    width: 17px !important;
    height: 17px !important;
    margin: 3px 0 !important;
}

/* Recurring help text */
.ga-group-fields .ga-recurrence-help {
    display: block !important;
    font-size: 11px !important;
    line-height: 1.4 !important;
    margin-top: 3px !important;
}

.contractnewclass select{
background-image:unset !important;}

/* ---- Contract review popup (Generate Contract): same look as the Auto Invoice card (2026-12-23) ---- */
.modal-backdrop.show{opacity:.5}
#contractviewmodal{padding-right:0!important}
#contractviewmodal .modal-dialog{width:min(1040px,94vw);max-width:none;margin:28px auto}
#contractviewmodal .modal-content{border:0;border-radius:12px;overflow:hidden;box-shadow:0 20px 50px rgba(15,23,42,.28)}
#contractviewmodal .modal-header{display:flex;flex-direction:row-reverse;align-items:center;justify-content:space-between;background:#364978;color:#fff;padding:13px 20px;border:0;min-height:0}
#contractviewmodal .modal-header:before,#contractviewmodal .modal-header:after{display:none}
#contractviewmodal .modal-title{display:flex;align-items:center;gap:10px;margin:0;font-size:16px;font-weight:600;color:#fff;line-height:30px}
#contractviewmodal .modal-title small{color:rgba(255,255,255,.72);font-size:12px;font-weight:400}
#contractviewmodal .gw-cv-ico{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.14);font-size:14px}
#contractviewmodal .modal-header .close{float:none;margin:0;padding:0 4px;color:#fff;opacity:.85;text-shadow:none;font-size:28px;font-weight:300;line-height:1;cursor:pointer}
#contractviewmodal .modal-header .close:hover{opacity:1}
#contractviewmodal .modal-body{background:#f4f6fa;padding:18px;max-height:calc(100vh - 190px);overflow-y:auto}
#contractviewmodal section.contractnewclass{float:none!important;width:100%!important;min-height:0!important;height:auto!important;padding:0!important;margin:0 0 14px!important;background:#fff;border:1px solid #e3e8f0;border-radius:10px;overflow:hidden;box-shadow:0 1px 3px rgba(16,24,40,.05)}
#contractviewmodal section.contractnewclass:last-child{margin-bottom:0!important}
#contractviewmodal section.contractnewclass>.row{margin:0!important}
#contractviewmodal .insidecolstyle{float:none;width:100%;padding:0!important;margin:0!important}
#contractviewmodal section.contractnewclass h4.box-title{background:#364978!important;color:#fff!important;font-size:14px!important;font-weight:600!important;line-height:1.4!important;padding:11px 16px!important;margin:0!important;border:0!important;border-radius:0!important;height:auto!important}
#contractviewmodal .box{border:0!important;border-radius:0!important;box-shadow:none!important;margin:0!important;background:#fff!important;min-height:0!important}
#contractviewmodal section.contractnewclass>.row>.insidecolstyle>.box{padding:12px 16px 8px}
#contractviewmodal .box .box{padding:0}
#contractviewmodal .insiderows{overflow:hidden;padding:0!important}
#contractviewmodal .insiderows>.form-group,#contractviewmodal .insiderows .form-group{margin-bottom:12px;font-size:13px;color:#1e293b;min-height:0!important}
#contractviewmodal label{display:block;margin:0 0 2px;font-size:11px!important;font-weight:600!important;text-transform:uppercase;letter-spacing:.4px;color:#64748b!important}
/* inner cards (Unit Details / Owner / Renter) */
#contractviewmodal .alignmentinside2{padding:0 6px!important}
#contractviewmodal div.contractnewclass{border:1px solid #e3e8f0;border-radius:8px;overflow:hidden;margin:0 0 12px;min-height:0!important;height:auto!important;background:#fff}
#contractviewmodal div.contractnewclass h4.box-title{background:#eef2f9!important;color:#364978!important;font-size:13px!important;font-weight:700!important;padding:9px 14px!important;margin:0!important;border:0!important;border-bottom:1px solid #e3e8f0!important;border-radius:0!important}
#contractviewmodal div.contractnewclass .box{padding:10px 14px 4px}
/* list sections: header row + data rows in the same equal-width columns */
#contractviewmodal .gw-pv-head,#contractviewmodal [class*="classforview"]>div:not(.gw-ai-preview){display:flex;flex-wrap:nowrap;align-items:flex-start;width:100%;margin:0!important;float:none!important}
#contractviewmodal .gw-pv-head{background:#f8fafc;border:1px solid #e3e8f0;border-radius:6px 6px 0 0}
#contractviewmodal .gw-pv-head>*,#contractviewmodal [class*="classforview"]>div:not(.gw-ai-preview)>*{flex:1 1 0;min-width:0;width:auto!important;float:none!important;margin:0!important;padding:8px 10px!important;min-height:0!important;word-break:break-word}
#contractviewmodal .gw-pv-head>*{font-size:11px!important;font-weight:600;text-transform:uppercase;letter-spacing:.4px;color:#475569!important}
#contractviewmodal [class*="classforview"]>div:not(.gw-ai-preview){border:1px solid #eef1f5;border-top:0;font-size:13px;color:#1e293b;background:#fff}
#contractviewmodal [class*="classforview"]>div:not(.gw-ai-preview):last-child{border-radius:0 0 6px 6px}
#contractviewmodal .gw-pv-head+[class*="classforview"]:empty:after,#contractviewmodal .gw-pv-empty:empty:after{content:"No records";display:block;padding:10px;border:1px solid #eef1f5;border-top:0;border-radius:0 0 6px 6px;text-align:center;color:#94a3b8;font-size:12.5px}
#contractviewmodal .classforviewpayments{clear:both}
/* Auto Invoice preview inside the popup */
#contractviewmodal .gw-ai-preview{padding:0}
#contractviewmodal .gw-ai-group{border:1px solid #e3e8f0;border-radius:8px;padding:12px 14px;margin-bottom:10px;background:#fff}
#contractviewmodal .gw-ai-group h5{margin:0 0 8px;font-size:13px;font-weight:700;color:#364978}
#contractviewmodal .gw-ai-summary{gap:6px 10px}
#contractviewmodal .gw-ai-summary span{display:inline-block;padding:4px 10px;border-radius:6px;background:#f1f5f9;color:#1e293b;font-size:12.5px}
#contractviewmodal .gw-ai-summary b{font-weight:600;color:#475569}
#contractviewmodal .gw-ai-cap{margin:12px 0 6px;font-size:11px;font-weight:600;letter-spacing:.4px;color:#64748b}
#contractviewmodal .gw-ai-preview table{margin:0;border:1px solid #e3e8f0;background:#fff}
#contractviewmodal .gw-ai-preview th{background:#f8fafc!important;color:#475569!important;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.4px;border-color:#e3e8f0!important;padding:8px 10px!important}
#contractviewmodal .gw-ai-preview td{font-size:12.5px;color:#1e293b;border-color:#eef1f5!important;padding:8px 10px!important}
#contractviewmodal .gw-ai-off{margin:0 0 8px;padding:8px 12px;border-radius:6px;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;font-size:12.5px}
/* footer */
#contractviewmodal .modal-footer{display:flex;justify-content:flex-end;gap:8px;background:#fff;border-top:1px solid #e3e8f0;padding:12px 20px}
#contractviewmodal .modal-footer:before,#contractviewmodal .modal-footer:after{display:none}
#contractviewmodal .modal-footer .btn{margin:0!important;min-width:104px;height:38px;padding:0 18px;border-radius:7px;font-size:13px;font-weight:600}
#contractviewmodal .modal-footer .btn i{margin-right:6px}
#contractviewmodal .modal-footer .btn-default{background:#fff;border:1px solid #cbd5e1;color:#334155}
#contractviewmodal .modal-footer .btn-default:hover{border-color:#364978;color:#364978;background:#f8fafc}
#contractviewmodal .modal-footer .btn-success{background:#16a34a;border-color:#16a34a;color:#fff}
#contractviewmodal .modal-footer .btn-success:hover{background:#15803d;border-color:#15803d}
@media (max-width:767px){#contractviewmodal .modal-dialog{width:auto;margin:10px}#contractviewmodal .modal-body{padding:10px}}
</style>



	<?php /* Review popup. No "fade": this page loads Bootstrap 3 and 5, and their fade styles conflict.
	         Opened / closed only through gwContractModal() so whichever Bootstrap owns it can also close it. */ ?>
	<div id="contractviewmodal" class="modal gw-cv-modal" role="dialog" tabindex="-1" aria-labelledby="contractviewmodalTitle" aria-hidden="true">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close gw-cv-close" aria-label="Close">&times;</button>
        <h4 class="modal-title" id="contractviewmodalTitle"><span class="gw-cv-ico"><i class="fa fa-file-text-o"></i></span>Contract Details <small>Review before updating</small></h4>
      </div>
      <div class="modal-body">
        







      		<section class="content contractnewclass">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title"><?php echo 'Contract Plan Details';?>

				    		

				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									
					        		<div class="col-xs-4 form-group">
					            		<label>Lead Id :</label>
					           			<?php echo $row['checklist_lead_id'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Employee Name :</label>
					           			<?php echo $row['e_name'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Person Name :</label>
					           			<?php echo $row['checklist_salutation'].' '.$row['checklist_name'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Contact No :</label>
					           			<?php echo $row['checklist_contact_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Email :</label>
					           			<?php echo $row['checklist__email'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Agent :</label>
					           			<?php echo $row['floor_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Contract Type :</label>
					            		

					            		<?php echo $row['history_type'];?>
					        			
							    	</div>

				        		</div>



							</div>
						</div>
					</div>
				</section>



				<section class="content" style="padding:10px 0;">
					<div class="row">

						<?php 
							$row['entity_type'] = 'unit';
							if($row['entity_type']=="complex")
								{
									//echo $row['booking_block_id'];

									  $sqlentity= mysql_query("SELECT a.*,b.*,c.*,d.*,b.name as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
									  	WHERE b.bldid='".$row['history_unit']."'",$link);
								}
								else if($row['entity_type']=="floor")
								{

									$sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_building_info.ownername = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
								else if($row['entity_type']=="unit")
								{

									 $sqlentity = mysql_query("SELECT tbl_add_unit.*,tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_add_unit left join tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_building_info.ownername = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
						?>



				  		<div class="col-md-6 alignmentinside2" style="padding:0;">
				    		<div class="contractnewclass">
				    			<h4 class="box-title"><?php echo 'Unit Details ';?></h4>
								<div class="box box-info">
									<div class="insiderows">
									<?php
										
										if($row['entity_type']=="complex")
											{ 
												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								           			<?php echo $orows['o_name'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
												
										<?php	}else if($row['entity_type']=="floor")
											{ 

												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								           			<?php echo $orows['o_name'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>



										<?php	}else if($row['entity_type']=="unit")
											{ $orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								            		
								            		<?php if($orows['unit_owner_type']=='0'){
								            		
								            		$resultdeveloper = mysql_query("SELECT * FROM tbl_add_admin WHERE aid='".$orows['ownername']."'");
  
                                                    $rowdev = mysql_fetch_array($resultdeveloper);
                                                    echo $rowdev['name']; ?>
                                           
                                            
								            		
								            <?php		}else{
								                
								                ?>
                                           
                                            
								            		
								            <?php
								            		   echo  $orows['o_name'];
								            		}
								            		
								            		
								            		
								            		
								            		?>
								           		
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name :</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secrataty Mobile :</label>
								           			<?php echo $orows['secrataty_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Name :</label>
								           				<?php echo $orows['moderatorname']; ?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Mobile</label>
								           			<?php echo $orows['moderator_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Security Mobile :</label>
								           			<?php echo $orows['security_guard_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Address :</label>
								           				<?php echo $orows['address']; ?>
								        		</div>
								        		
								        		

										<?php	}


									 ?>
									</div>
								</div>
							</div>
						</div>

						<div class="col-md-6 alignmentinside2">
				    		<div class="contractnewclass minhightright">
				    			<h4 class="box-title">
				    				
				    				<?php if($row['history_type']=='rental'){ ?>Renter 
								            		<?php }else if($row['history_type']=='deal'){ ?>
								            		
								            			Owner

								            		<?php } ?>	

				    			</h4>
								<div class="box box-info">
									<div class="insiderows">

										
										

								        <div class="col-xs-6 form-group sale" >
								            		<label>From</label>
								           			<span id="fromdateid"></span>
								        </div>
								        <div class="col-xs-6 form-group sale">
								            		<label>To</label>
								           			<span id="todateid"></span>
								        </div>

								        <div class="col-xs-6 form-group sale" >
								            		<label>Billing Cycle</label>
								           			<span id="bilingcycleid"></span>
								        </div>
								        <div class="col-xs-6 form-group">
								            		<label>

								            			<?php if($row['history_type']=='rental'){ ?>Rent Per Period : 
								            		<?php }else if($row['history_type']=='deal'){ ?>
								            		
								            			Sale Amount :

								            		<?php } ?>	

								            		</label>
								           			<span id="salorrentamountid"></span>
								        </div>

									</div>
								</div>
							</div>
							<?php /* Contract template saved in Unit Details → Contract Template; filled by contract_template_choice.php's script. */ ?>
							<div class="contractnewclass gw-cv-template">
								<h4 class="box-title"><i class="fa fa-file-text-o"></i> Contract Template</h4>
								<div class="box box-info">
									<div class="insiderows" id="gwct-review">
										<div class="col-xs-12 form-group"><span class="gwct-rv-none">Not selected</span></div>
									</div>
								</div>
							</div>
						</div>

					</div>
				</section>







				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Utilities';?>
				    		</h4>
				    	

				    	<div class="box box-info">
								<div class="" id="">


									<div class="">

										<div class="col-xs-3 form-group">
						            		Utility
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Meter No
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Amount per Unit
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Pay Period
						        		</div>

					        		</div>


					        		<div class="classforviewutility">


					        		</div>


					        	</div>
					        </div>

                            </div>

				    </div>
				</section>




				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Auto Invoice';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="" id="">

									<div class="" id="gwInstallmentPreviewHead">

										<div class="gj_col_div form-group">
						            		Payment type
						        		</div>

						        		<!-- <div class="gj_col_div form-group">
						            		Issue Date
						        		</div> -->

						        		<!-- <div class="gj_col_div form-group">
						            		Payment Date
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Due Date
						        		</div> -->

						        		<div class="gj_col_div form-group">
						            		Amount
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Status
						        		</div>
						        		<div class="gj_col_div form-group">
						            		Description
						        		</div>

					        		</div>


					        		<div class="classforviewpayments">
					        		</div>
					        		
					        		
					      		
					        		


					        	</div>
					        </div>
					    </div>
					</div>
				</section>

				<section class="content contractnewclass gj_ocrm_prvw" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">				    		
				    		<h4 class="box-title">
				    			<?php echo 'OCRM';?>
				    		</h4>
							<div class="box box-info">
								<div class="">
									<div class="">
										<div class="col-xs-3 form-group">
					            		Number of Tenants
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Number of Adult
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Number of Children
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Number of Pets
						        		</div>
					        		</div>

					        		<div class="gj_classforview_ocrm">
					        		</div>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_depen_cont_vw" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php // echo 'Dependants';?>
				    			<?php echo 'Room Occupants';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="" id="">

									<div class="">

										<div class="col-xs-2 form-group">
						            		Name
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Relation
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Nationality
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Gender
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Telephone No
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		DOB
						        		</div>

						        		<!-- <div class="col-xs-2 form-group">
						            		Passport No
						        		</div> -->

					        		</div>


					        		<div class="gj_classforview_depends">
					        		</div>


					        	</div>
					        </div>
					    </div>
					</div>
				</section>



				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'General Information';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">

										 <div class="col-xs-4 form-group">
								            		<label>Deposit :</label>
								           			<span id="depositamountid"></span>
								        </div>

					        			<div class="col-xs-4 form-group">
								            		<label>Contract Date :</label>
								           			<span id="contractdateid"></span>
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Contract Place :</label>
								           			<span id="contractplaceid"></span>
								        </div>

								        <div class="col-xs-4 form-group">
								            		<label>Template :</label>
								           			<span id="Templatenameid"></span>
								        </div>
								        <div class="col-xs-4 form-group" id="masterlabelwrap" style="display:none">
								            		<label>Master Contract Label :</label>
								           			<span id="masterlabelid" style="display:inline-block;padding:2px 9px;border-radius:12px;background:#fff4e5;border:1px solid #f6d7a7;color:#9a5b00;font-size:12px;font-weight:700;line-height:1.35"></span>
								        </div>
								        

				        		</div>



							</div>
						</div>
					</div>
				</section>
				
				
				
					<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract - Meter Reading ';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="" id="">

									<div class="box box-info">

										<!--<div class="gj_payment_tits takaoiplilz">-->

										<div class="gj_col_div form-group">
						            		Meter no 
						        		</div>

						        		 <div class="gj_col_div form-group">
						            	   Meter Type
						        		</div>

						        		 <div class="gj_col_div form-group">
						            		Reading at start
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Meter Rate
						        		</div> 


						        		<div class="gj_col_div form-group">
						                 	Due Date
						        		</div>
						        		<div class="gj_col_div form-group">
						            		Billing Type
						        		</div>
						        		
						        		<div class="gj_col_div form-group">
						            			Billing Option
						        		</div>

					     <!--   		</div>-->


					        		
					        		
					        		<div class="classforviewreadings">
					        		</div>
					        		
					        		


					        	</div>
					        </div>
					    </div>
					</div>
				</section>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default gw-cv-close"><i class="fa fa-times"></i> Close</button>
      	<button type="submit" form="gatewayContractEditForm" name="submitcontract" value="submit" class="btn btn-success" id="submitcontractform"><i class="fa fa-check"></i> Update</button>
      </div>
    </div>

  </div>
</div>



			<section class="content-header" style="margin-bottom: 22px;">
			  <h1><?php echo isset($_GET['subcontract']) ? 'Edit Sub Contract' : 'Edit Contract';?></h1>
			  <?php if(isset($_GET['subcontract'])) { ?>
			    <p class="text-info">This independent contract was generated from a master contract. Update the copied details and save as usual.</p>
			  <?php } ?>
			  <?php if(isset($_GET['error']) && $_GET['error'] === 'active_rental_contract') { ?>
			    <p class="text-danger">This unit already has an overlapping active rental contract. Only one rental contract may be active at a time.</p>
			  <?php } ?>
			  <ol class="breadcrumb">
			    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
			    <li class="active"><?php echo 'Contract Information';?></li>
			    <li class="active"><?php echo 'Edit Contract';?></li>
			  </ol>
			  <div class="topbackplusadd"> 
			    	<a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_contract/rent_cont_list.php" data-original-title="<?php echo $_data['back_text'];?>">
			    				<i class="fa fa-reply"></i>
			    			</a> 
			  </div>
			</section>
			<!-- Main content -->

			
			<div class="fullbodycontainer">
				<form id="gatewayContractEditForm" onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data">
				<input type="hidden" name="booking_id" value="<?php echo $row['checlist_his_id'];?>">
				<input type="hidden" name="employee_id" value="<?php echo $row['employee'];?>">
				<input type="hidden" name="agent_id" value="<?php echo $row['agency'];?>">
				<input type="hidden" name="pre_owner_id" value="<?php echo $row['ownid'];?>">
				<input type="hidden" name="entity_type" value="<?php echo 'unit' ?>">
				<input type="hidden" name="entity_id" value="<?php echo $row['history_unit'];?>">
				<section class="content contractnewclass">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title"><?php echo 'Contract Plan Details';?>

				    		

				    		</h4>
							<div class="box box-info leadbox">
								<div class="insiderows">
									
									<div class="col-xs-4 form-group">
					            		<label>Contract Id :</label>
					           			<?php

$current_contract_id = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
$sql_query = "SELECT contreact_ref_no, contract_type FROM tbl_contract WHERE contract_id=" . $current_contract_id;

$result = mysql_query($sql_query, $link);

if ($row_contract = mysql_fetch_assoc($result)) {

    $contreact_ref_no = trim((string)$row_contract['contreact_ref_no']);
    $contract_prefix = strtolower((string)$row_contract['contract_type']) === 'deal' ? 'SCON' : 'RCON';
    if ($contreact_ref_no === '') {
        $contreact_ref_no = $contract_prefix . '/' . date('Y') . '/' . str_pad($current_contract_id, 3, '0', STR_PAD_LEFT);
    } else {
        $contreact_ref_no = preg_replace('/^CON\//i', $contract_prefix . '/', $contreact_ref_no);
    }
    echo $contreact_ref_no;
} 
?>

					           			<input type="hidden" name="contract_id" value="<?php echo $row['contract_id'];?>">
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Lead Id :</label>
					           			<?php echo $row['checklist_lead_id'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Employee Name :</label>
					           			<?php echo $row['e_name'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Person Name :</label>
					           			<?php echo $row['checklist_salutation'].' '.$row['checklist_name'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Contact No :</label>
					           			<?php echo $row['checklist_contact_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Email :</label>
					           			<?php echo $row['checklist__email'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Agent :</label>
					           			<?php echo $row['floor_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Contract Type :</label>
					            		<input type="hidden" name="contract_type" value="<?php echo $row['history_type'];?>">

					            		<?php echo $row['history_type'];?>
					        			
							    	</div>

				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content " style="padding:0;">
					<div class="row">

						<?php 
							$unit_details = '';

							$row['entity_type'] = 'unit';
							if($row['entity_type']=="complex")
								{
									//echo $row['booking_block_id'];

									  $sqlentity= mysql_query("SELECT a.*,b.*,c.*,d.*,b.name as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
									  	WHERE b.bldid='".$row['history_unit']."'",$link);
								}
								else if($row['entity_type']=="floor")
								{

									$sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_building_info.ownername = tbl_add_owner.ownid  WHERE uid='".$row['contract_entity_id']."'");
								}
								else if($row['entity_type']=="unit")
								{

									 $sqlentity = mysql_query("SELECT tbl_add_unit.*,tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_add_unit left join tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['contract_entity_id']."'");
								}
						?>


                         <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>
                         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />
 
 
 
				  		<div class="col-md-12 alignmentinside2 gw-ud">
				    		<div class="contractnewclass">
				    			<h4 class="box-title">
				    				<?php echo 'Unit Details';?>
				    				
				    				<button type="button" class="pull-right gj_edit_ud gw-ud-edit" id="gj_edit_ud"><i class="fa fa-pencil"></i> Change Unit</button>
				    			</h4>
								<div class="box box-info leadbox">
									<div class="insiderows">
									<?php
										
										if($row['entity_type']=="complex")
											{ 
												$orows = mysql_fetch_array($sqlentity);

											?>

												<div class="col-xs-12 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner</label>
								           			<?php echo $orows['o_name'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
												
										<?php	}else if($row['entity_type']=="floor")
											{ 

												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner</label>
								           			<?php echo $orows['o_name'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>



										<?php	}else if($row['entity_type']=="unit")
											{ $orows = mysql_fetch_array($sqlentity);

												if(isset($orows['name']) && $orows['name']) {
													$unit_details.= $orows['name'];
												}

												if(isset($orows['floor_no']) && $orows['floor_no']) {
													$unit_details.= ', '.$orows['floor_no'];
												}

												if(isset($orows['unit_no']) && $orows['unit_no']) {
													$unit_details.= ', '.$orows['unit_no'];
												}

												if(isset($orows['unit_profile_id']) && $orows['unit_profile_id']) {
													$unit_profile_id= $orows['unit_profile_id'];
												}
											?>

												<div class="col-xs-12 gw-ud-group"><i class="fa fa-building-o"></i> Property</div>
												<div class="col-sm-4 form-group">
								            		<label>Complex Name</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>

							           				<input type="hidden" name="con_complex_hdn" value="<?php echo $orows['bldid']; ?>" class="gj_con_complex_hdn">

							           				<div class="gj_con_complex_div" style="display:none;">
					                                  <select name="con_complex" id="con_complex" class="form-control">
					                                    <option value="">--Select--</option>
					                                    <?php 
					                                  $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
					                                	while($row_cpomplex = mysql_fetch_array($result_complex)){?>
					                                    <option <?php if($orows['bldid'] == $row_cpomplex['bldid']){echo 'selected';}?> value="<?php echo $row_cpomplex['bldid'];?>"><?php echo $row_cpomplex['name'];?></option>
					                                    <?php } ?>
					                                  </select>
					                            	</div>
								        		</div>

								        		<div class="col-sm-4 form-group">
								            		<label>Sub Division</label>
							           				<a href="<?php echo WEB_URL.'building/viewbuilding_floor.php?id='.$orows['building_floor_id'] ?>"><?php echo $orows['floor_no']; ?></a>

							           				<input type="hidden" name="con_sub_division_hdn" value="<?php echo $orows['building_floor_id']; ?>" class="gj_con_sub_division_hdn">

						           					<div class="gj_con_sub_division_div" style="display:none;">
					                                  <select class="form-control" name="con_sub_division" id="con_sub_division" class="form-control">
					                                    <option value="">--Select--</option>
					                                  </select>
					                              	</div>
								        		</div>
								        		<div class="col-sm-4 form-group">
								            		<label>Unit</label>
							           				<a href="<?php echo WEB_URL.'unit/viewunit.php?id='.$orows['uid'] ?>"><?php echo $orows['unit_no']; ?></a>

							           				<input type="hidden" name="con_unit_hdn" value="<?php echo $orows['uid']; ?>" class="gj_con_unit_hdn">

							           				<div class="gj_con_unit_div" style="display: none;">
					                                  <select name="con_unit" id="con_unit" class="form-control">
					                                    <option value="">--Select--</option>
					                                  </select>
					                                </div>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner</label>
								            		
								            		<?php if($orows['unit_owner_type']=='0'){
								            		
								            		$resultdeveloper = mysql_query("SELECT * FROM tbl_add_admin WHERE aid='".$orows['ownername']."'");
  
                                                    $rowdev = mysql_fetch_array($resultdeveloper);
                                                    echo $rowdev['name']; ?>
                                            <input type="hidden" name="owner_typesnew" value="1">
                                            <input type="hidden" name="owner_id_new" value="<?php echo $rowdev['aid']; ?>">
                                            
								            		
								            <?php		}else{
								                
								                ?>
                                            <input type="hidden" name="owner_typesnew" value="2">
                                            <input type="hidden" name="owner_id_new" value="<?php echo $orows['unit_owner_id']; ?>">
                                            
								            		
								            <?php
								            		   echo  $orows['o_name'];
								            		}
								            		
								            		
								            		
								            		
								            		?>
								           		
								        		</div>

								        		<?php
                                    $billerUnitId = gateway_contract_current_unit_id((int)$_GET['contractid'], $row['contract_entity_id'], $link);
                                    $gatewayCanChangeBiller = gateway_contract_can_change_biller($link);
                                    $unitBillerState = gateway_contract_unit_biller_state($billerUnitId, $row['contract_type'], $link, 0, false, true, $gatewayCanChangeBiller);
                                    $unitBiller = $unitBillerState['biller'];
                                    if (empty($_SESSION['auto_invoice_notes_csrf'])) {
                                        $_SESSION['auto_invoice_notes_csrf'] = bin2hex(openssl_random_pseudo_bytes(32));
                                    }
                                    ?>
                                    <div class="col-xs-6 form-group">
                                        <label for="contract_unit_biller">Biller Profile</label>
                                        <input type="hidden" name="contract_biller_unit" id="contract_biller_unit" value="<?php echo (int)$billerUnitId; ?>">
                                        <select id="contract_unit_biller" name="contract_unit_biller" class="form-control"<?php echo $unitBillerState['assigned'] && !$gatewayCanChangeBiller ? ' disabled' : ''; ?>>
                                            <?php if ($unitBillerState['assigned'] && !$gatewayCanChangeBiller) { ?>
                                                <option><?php echo htmlspecialchars($unitBiller ? $unitBiller['company_name'] : 'Assigned biller unavailable', ENT_QUOTES, 'UTF-8'); ?></option>
                                            <?php } else {
                                                $gatewayBillerListed = false;
                                                if (!$unitBillerState['assigned']) { ?><option value="">Choose a biller profile</option><?php }
                                                foreach ($unitBillerState['options'] as $billerOption) {
                                                    $gatewayBillerIsAssigned = (int)$billerOption['id'] === (int)$unitBillerState['assigned'];
                                                    if ($gatewayBillerIsAssigned) $gatewayBillerListed = true; ?>
                                                    <option value="<?php echo $billerOption['id']; ?>"<?php echo $gatewayBillerIsAssigned ? ' selected' : ''; ?> data-profile="<?php echo htmlspecialchars(json_encode($billerOption['profile']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($billerOption['profile']['billerName'], ENT_QUOTES, 'UTF-8'); ?></option>
                                                <?php }
                                                if ($unitBillerState['assigned'] && !$gatewayBillerListed) { ?>
                                                    <option value="<?php echo (int)$unitBillerState['assigned']; ?>" selected><?php echo htmlspecialchars($unitBiller ? $unitBiller['company_name'] : 'Assigned biller unavailable', ENT_QUOTES, 'UTF-8'); ?></option>
                                                <?php }
                                            } ?>
                                        </select>
                                        <?php if ($unitBillerState['assigned']) { ?>
                                        <small class="gw-ud-hint"><i class="fa <?php echo $gatewayCanChangeBiller ? 'fa-info-circle' : 'fa-lock'; ?>"></i> <?php echo $gatewayCanChangeBiller
                                            ? 'Changing the biller updates this unit’s biller profile for future invoices.'
                                            : 'Only roles with Biller Profiles edit permission can change the biller.'; ?></small>
                                        <?php } ?>
                                    </div>
                                    <?php
                                    require_once __DIR__ . '/contract_template_choice.php';
                                    gateway_ct_choice_render((int)$_GET['contractid'], $unitBiller, $link);
                                    ?>
                                    <div class="col-xs-12 gw-ud-group"><i class="fa fa-phone"></i> Complex Contacts</div>
                                    <div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Mobile</label>
								           			<?php echo $orows['secrataty_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Name</label>
								           				<?php echo $orows['moderatorname']; ?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Mobile</label>
								           			<?php echo $orows['moderator_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Security Mobile</label>
								           			<?php echo $orows['security_guard_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Address</label>
								           				<?php echo $orows['address']; ?>
								        		</div>

								        		<div class="col-xs-12 gw-ud-group"><i class="fa fa-bell-o"></i> Services</div>
								        		<div class="col-sm-4 form-group">
								            		<label>In House</label>
							           				
							           				<select name="inhouse_status" class="form-control">
								           				<option value="1" <?php if($row['inhouse_status']=='1'){ echo 'selected'; } ?> >
								           					Yes
								           				</option>
								           				<option value="2" <?php if((int)$row['inhouse_status']!==1){ echo 'selected'; } ?>>
								           					No
								           				</option>
								           			</select>
								        		</div>

								        		<div class="col-sm-4 form-group">
								            		<label>House Keeping</label>
							           				
											<select name="house_keep_status" class="form-control contract-service-status">
								           				<option value="1" <?php if($row['house_keep_status']=='1'){ echo 'selected'; } ?> >
								           					Yes
								           				</option>
								           				<option value="2" <?php if($row['house_keep_status']=='2'){ echo 'selected'; } ?>>
								           					No
								           				</option>
											</select>
										</div>
										<?php $saved_house_days = array_filter(explode(',', isset($row['house_keep_days']) ? $row['house_keep_days'] : '')); $saved_laundry_days = array_filter(explode(',', isset($row['laundry_days']) ? $row['laundry_days'] : '')); ?>
										<div class="col-xs-12 form-group contract-service-days " data-service="house_keep_status" <?php echo $row['house_keep_status'] == '1' ? '' : 'style="display:none;"'; ?>><label>House Keeping Days</label><?php foreach (array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') as $service_day) { ?><label style="margin-right:12px;"><input type="checkbox" name="house_keep_days[]" value="<?php echo $service_day; ?>" <?php echo in_array($service_day, $saved_house_days) ? 'checked' : ''; ?>> <?php echo $service_day; ?></label><?php } ?></div>
										<div class="col-sm-4 form-group"><label>Laundry</label><select name="laundry_status" class="form-control contract-service-status"><option value="1" <?php echo isset($row['laundry_status']) && $row['laundry_status'] == '1' ? 'selected' : ''; ?>>Yes</option><option value="2" <?php echo !isset($row['laundry_status']) || $row['laundry_status'] != '1' ? 'selected' : ''; ?>>No</option></select></div>
										<div class="col-xs-12 form-group contract-service-days contract-service-days-cs" data-service="laundry_status" <?php echo isset($row['laundry_status']) && $row['laundry_status'] == '1' ? '' : 'style="display:none;"'; ?>><label>Laundry Days</label><?php foreach (array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') as $service_day) { ?><label style="margin-right:12px;"><input type="checkbox" name="laundry_days[]" value="<?php echo $service_day; ?>" <?php echo in_array($service_day, $saved_laundry_days) ? 'checked' : ''; ?>> <?php echo $service_day; ?></label><?php } ?></div>
                                                                                  <div class="lnd-slots">
                                                                                      <?php gateway_laundry_render(isset($row['laundry_time_slots']) ? $row['laundry_time_slots'] : '',$saved_laundry_days,$link); ?>
                                                                                      </div>
								        		
								        		

										<?php	}


									 ?>
									</div>
								</div>
							</div>
						</div>


					
				</section>

				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'General Information';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									<?php /* 2026-12-15: hidden on the edit screen; values are kept and saved unchanged. */ $gwKeep = function ($v, $allowed, $def) { $v = trim((string)$v); return in_array($v, $allowed, true) ? $v : $def; }; ?>
<input type="hidden" name="deposit_avilable" value="<?php echo $gwKeep($row['deposit_avilable'], array('1','2'), '1'); ?>">
<input type="hidden" name="deposit_amount" class="gj_contract_deposit" value="<?php echo htmlspecialchars(trim((string)$row['contract_deposit']) === '' ? '0.00' : $row['contract_deposit'], ENT_QUOTES, 'UTF-8'); ?>">
<div class="col-xs-4 form-group">
								            		<label>Contract Date :</label>
								           			<input value="<?php echo $row['contract_date']; ?>" type="date" name="contract_date">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Contract Place :</label>
								           			<input value="<?php echo $row['contract_place']; ?>" type="text" name="contract_place" maxlength="30">
								        </div>

								        <div class="col-xs-4 form-group">
						            		<label>Template :</label>
						           			<select name="template">
						           				<option value="">
						           					Select
						           				</option>

					           					<?php $templateids = gateway_contract_templates($row['contract_type'], $row['contract_template_id'], $link);
						           				 						           				
					           					while($templateids && ($templates=mysql_fetch_object($templateids))) { ?>
														<option value="<?php echo $templates->template_id;?>" <?php if($templates->template_id==$row['contract_template_id']){ echo 'selected'; } ?>><?php echo htmlspecialchars($templates->template_name,ENT_QUOTES,'UTF-8');?></option>
												<?php }  ?>
						           			</select>
								        </div>


								        <input type="hidden" name="contract_template_lang" value="<?php echo $gwKeep($row['contract_template_lang'], array('1','2'), '1'); ?>">
<div class="col-xs-4 form-group">
						            		<label>Contract Status :</label>
						           			<select name="contractstatus">
						           				<option value="1" <?php if($row['contract_status']=='1'){ echo 'selected'; } ?> >
						           					Active
						           				</option>
						           				<option value="0" <?php if($row['contract_status']=='0'){ echo 'selected'; } ?>>
						           					Inactive
						           				</option>
						           			</select>
								        </div>

								        <div class="col-xs-4 form-group"><label for="contract-period-start">Contract Start Date :</label><input type="date" id="contract-period-start" class="gj_contract_checkin form-control" name="checkin" required value="<?php echo htmlspecialchars($row['contract_checkin'],ENT_QUOTES,'UTF-8'); ?>"></div>
<div class="col-xs-4 form-group"><label for="contract-period-end">Contract End Date :</label><input type="date" id="contract-period-end" class="gj_contract_check_out form-control" name="checkout" required value="<?php echo htmlspecialchars($row['contract_check_out'],ENT_QUOTES,'UTF-8'); ?>"></div>
<div class="col-xs-4 form-group">
						            		<label>Status :</label>
						           			<select name="c_status" aria-describedby="contract-status-help">
                                    <option value="0" <?php if((int)$row['c_status']===0){ echo 'selected'; } ?>>Draft</option>
						           				<option value="1" <?php if($row['c_status']=='1'){ echo 'selected'; } ?> >
						           					Open
						           				</option>
						           				<option value="2" <?php if($row['c_status']=='2'){ echo 'selected'; } ?>>
						           					Ended
						           				</option>
						           				<option value="3" <?php if($row['c_status']=='3'){ echo 'selected'; } ?>>
						           					Closed
						           				</option>
						           			</select>
                                    <small id="contract-status-help">Draft stays editable. Select Open when the contract is ready to become active. Expiry follows the contract end date.</small>
								        </div>

								        <input type="hidden" name="deposit_return" value="<?php echo $gwKeep($row['deposit_return'], array('2','1'), '2'); ?>">
<div class="col-xs-4 form-group sale" >
						            		<label>Name of the Guest</label>
						           			<input class="gj_guest_name" type="text" value="<?php echo $row['guest_name']; ?>" name="guest_name">
								        </div>
                                        <input type="hidden" name="tax_applicable" value="1">
<input type="hidden" name="rrm_sts_id" class="gj_rrm_sts_id" value="<?php echo (int)$row['rrm_sts_id']; ?>">
<div class="col-xs-4  form-group">
								            <label for="Prsnttxtarea">Upload Image :</label>
								            <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;" id="output"/>
								            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
								            <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
								            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
								            </span> 

								            <p class="gj_note_data">Image must be 200 * 120 dimension</p>
							          	</div>

<?php /* Master contract label (2026-12-16): only master contracts, only once tbl_contract.master_label exists. */
$gwLabelCol = mysql_query("SHOW COLUMNS FROM tbl_contract LIKE 'master_label'", $link);
if ($gwLabelCol && mysql_num_rows($gwLabelCol) && empty($row['master_contract_id'])) {
    $gwLabelValue = isset($row['master_label']) ? (string)$row['master_label'] : '';
    $gwLabelUsed = array();
    $gwLabelQ = mysql_query("SELECT master_label, COUNT(*) n FROM tbl_contract WHERE COALESCE(master_contract_id,0)=0 AND master_label IS NOT NULL AND TRIM(master_label)<>'' GROUP BY master_label ORDER BY n DESC, master_label LIMIT 12", $link);
    while ($gwLabelQ && ($gwL = mysql_fetch_assoc($gwLabelQ))) $gwLabelUsed[] = $gwL['master_label'];
?>
<div class="col-xs-12 form-group gw-ml">
  <div class="gw-ml-card">
    <div class="gw-ml-head">
      <span class="gw-ml-icon"><i class="fa fa-tag"></i></span>
      <div>
        <div class="gw-ml-title">Master Contract Label</div>
        <div class="gw-ml-help">Shown under <b>MASTER CONTRACT</b> in the contract list. Leave empty for no label.</div>
      </div>
    </div>
    <div class="gw-ml-row">
      <div class="gw-ml-inputwrap">
        <i class="fa fa-tag"></i>
        <input type="text" id="gwMasterLabel" name="master_label" maxlength="100" list="gwMasterLabelList" placeholder="Office/Rental/Resident" value="<?php echo htmlspecialchars($gwLabelValue, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
        <button type="button" class="gw-ml-clear" title="Clear label" aria-label="Clear label">&times;</button>
      </div>
      <div class="gw-ml-preview"><span class="gw-ml-badge" id="gwMasterLabelPreview"></span></div>
    </div>
    <datalist id="gwMasterLabelList"><?php foreach ($gwLabelUsed as $gwL) echo '<option value="' . htmlspecialchars($gwL, ENT_QUOTES, 'UTF-8') . '">'; ?></datalist>
    <?php if ($gwLabelUsed) { ?>
    <div class="gw-ml-chips"><span class="gw-ml-chips-t">Recently used:</span><?php foreach ($gwLabelUsed as $gwL) { ?><button type="button" class="gw-ml-chip"><?php echo htmlspecialchars($gwL, ENT_QUOTES, 'UTF-8'); ?></button><?php } ?></div>
    <?php } ?>
  </div>
</div>
<style>
.gw-ml-card{border:1px solid #e3e8f2;border-radius:10px;background:#f8fafd;padding:14px 16px}
.gw-ml-head{display:flex;align-items:center;gap:12px;margin-bottom:12px}
.gw-ml-icon{flex:0 0 36px;width:36px;height:36px;border-radius:50%;background:#1e2a4a;color:#fff;display:flex;align-items:center;justify-content:center;font-size:15px}
.gw-ml-title{font-size:14px;font-weight:700;color:#1e2a4a;text-transform:none}
.gw-ml-help{font-size:12px;color:#6b7280;margin-top:2px}
.gw-ml-row{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.gw-ml-inputwrap{position:relative;flex:1 1 320px;max-width:520px}
.gw-ml-inputwrap>.fa{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9ca3af}
.gw-ml-inputwrap input{width:100%;height:40px!important;padding:0 34px 0 34px!important;border:1px solid #d1d5db!important;border-radius:8px!important;background:#fff!important;font-size:14px}
.gw-ml-inputwrap input:focus{border-color:#1e2a4a!important;box-shadow:0 0 0 3px rgba(30,42,74,.12)!important;outline:none}
.gw-ml-clear{position:absolute;right:6px;top:50%;transform:translateY(-50%);width:26px!important;height:26px!important;padding:0!important;border:0!important;border-radius:50%!important;background:transparent!important;color:#9ca3af!important;font-size:18px!important;line-height:26px!important;cursor:pointer;box-shadow:none!important}
.gw-ml-clear:hover{background:#fdecec!important;color:#d9363e!important}
.gw-ml-preview{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.gw-ml-prevlbl{font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#9ca3af;font-weight:700}
.gw-ml-badge,.gw-cl-mlabel{display:inline-flex;align-items:center;gap:5px;max-width:100%;padding:3px 9px;border-radius:12px;background:#fff4e5;border:1px solid #f6d7a7;color:#9a5b00;font-size:11.5px;font-weight:700;line-height:1.3;word-break:break-word}
.gw-ml-badge:before,.gw-cl-mlabel:before{content:"\f02b";font-family:FontAwesome;font-weight:normal}
.gw-ml-badge:empty{display:none}
.gw-ml-chips{display:flex;align-items:center;flex-wrap:wrap;gap:6px;margin-top:12px}
.gw-ml-chips-t{font-size:12px;color:#6b7280;margin-right:2px}
.gw-ml-chip{height:auto!important;line-height:1.3!important;padding:3px 10px!important;border-radius:14px!important;border:1px solid #d1d5db!important;background:#fff!important;color:#374151!important;font-size:12px!important;cursor:pointer;box-shadow:none!important;width:auto!important}
.gw-ml-chip:hover{border-color:#1e2a4a!important;color:#1e2a4a!important;background:#eef2fa!important}
</style>
<script>
(function(){
  var i=document.getElementById('gwMasterLabel'),p=document.getElementById('gwMasterLabelPreview');if(!i)return;
  function sync(){p.textContent=i.value.replace(/^\s+|\s+$/g,'');}
  i.addEventListener('input',sync);sync();
  document.querySelector('.gw-ml-clear').addEventListener('click',function(){i.value='';sync();i.focus();});
  [].forEach.call(document.querySelectorAll('.gw-ml-chip'),function(c){c.addEventListener('click',function(){i.value=c.textContent;sync();});});
})();
</script>
<?php } ?>
				        		</div>



							</div>
						</div>
					</div>
				</section>

				<?php
				/* Contract Unit History (placed below General Information, 2026-12-15). Shows only recorded
				 * unit moves; when none are recorded the table shows an empty state. */
				$gwUhContract = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
				$gwUhRows = array();
				$gwUhResult = mysql_query("SELECT cuh.date_from, cuh.date_to, cuh.active_unit, b.name AS complex_name, f.floor_no AS sub_division, u.unit_no
					FROM contract_unit_history cuh
					LEFT JOIN tbl_add_unit u ON u.uid=cuh.unit
					LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=u.building_floor_id
					LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id
					LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id, NULLIF(cuh.complex,0))
					WHERE cuh.contract_id='".$gwUhContract."' ORDER BY cuh.date_from ASC, cuh.cuh_id ASC", $link);
				while ($gwUhResult && ($gwUh = mysql_fetch_assoc($gwUhResult))) $gwUhRows[] = $gwUh;
				// Older records may have no row flagged active (active_unit=1); then the latest row is the current unit.
				$gwUhHasActive = false;
				foreach ($gwUhRows as $gwUh) if ((int)$gwUh['active_unit'] === 1) $gwUhHasActive = true;
				$gwUhDate = function ($value) {
					$value = substr((string)$value, 0, 10);
					return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m) && $value !== '0000-00-00' ? $m[3].'-'.$m[2].'-'.$m[1] : '—';
				};
				$gwUhEsc = function ($value) { $value = trim((string)$value); return $value === '' ? '—' : htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
				?>
				<section class="content contractnewclass gj_unit_history_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		<h4 class="box-title">Contract Unit History <span class="gw-uh-count"><?php echo count($gwUhRows); ?> record<?php echo count($gwUhRows) === 1 ? '' : 's'; ?></span></h4>
							<div class="box box-info gw-uh-box">
								<div class="table-responsive">
									<table class="table gw-uh-table">
										<thead><tr><th style="width:48px">#</th><th>Complex</th><th>Sub Division</th><th>Unit</th><th>From Date</th><th>To Date</th><th>Status</th></tr></thead>
										<tbody>
										<?php if (!$gwUhRows) { ?>
											<tr><td colspan="7" class="gw-uh-empty"><i class="fa fa-history"></i>No unit history has been recorded for this contract.</td></tr>
										<?php } foreach ($gwUhRows as $gwUhIndex => $gwUh) { $gwUhActive = $gwUhHasActive ? (int)$gwUh['active_unit'] === 1 : $gwUhIndex === count($gwUhRows) - 1; ?>
											<tr<?php echo $gwUhActive ? ' class="is-active"' : ''; ?>>
												<td><?php echo $gwUhIndex + 1; ?></td>
												<td><?php echo $gwUhEsc($gwUh['complex_name']); ?></td>
												<td><?php echo $gwUhEsc($gwUh['sub_division']); ?></td>
												<td><strong><?php echo $gwUhEsc($gwUh['unit_no']); ?></strong></td>
												<td><?php echo $gwUhDate($gwUh['date_from']); ?></td>
												<td><?php echo $gwUhDate($gwUh['date_to']); ?></td>
												<td><span class="gw-uh-badge <?php echo $gwUhActive ? 'on' : 'off'; ?>"><?php echo $gwUhActive ? 'Current unit' : 'Previous'; ?></span></td>
											</tr>
										<?php } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</section>
				<section class="content contractnewclass gj_msg_rems" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">				    		
				    		<h4 class="box-title">
				    			<?php echo 'Message and Remarks';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									<div class="col-xs-12 form-group">
					            		<label>Message :</label>
					           			<textarea class="gj_contract_message" name="contract_message"><?php echo $row['contract_message']; ?></textarea>
							        </div>

							        <div class="col-xs-12 form-group">
					            		<label>Remarks :</label>
					           			<textarea class="gj_contract_remarks" name="contract_remarks"><?php echo $row['contract_remarks']; ?></textarea>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_dep_div_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Deposit History';?>
				    			<button type="button" class="pull-right" id="gj_createrow_dep_his">ADD</button>
				    			<!-- <button type="button" class="pull-right" id="delete-rowpayment">Delete</button> -->
				    			<a href="<?php echo $down_url; ?>" target="_blank" class="gj_dwn_recp_ahref"><button type="button" class="pull-right" id="gj_dwn_recp">Download Receipt</button></a>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_dep_his_main_div">
					        		<?php	$selectdep=mysql_query("SELECT * FROM deposit_history where contract_id='".$row['contract_id']."'",$link); 

					        		$dh_i = 0;
					        		while($dep_his = mysql_fetch_array($selectdep)){ 
					        			$dh_i = $dh_i + 1; ?>
										<div class="gj_rowsfordep_his">
											<!---<input type="checkbox" name="record[]">-->
											<!-- <div class="col-xs-1 form-group">
												<label>#</label>
												<span class="floatinputcheck">
													<input type="checkbox" name="depcheck[]">
												</span>
							        		</div> -->

							        		<div class="col-xs-2 form-group">
												<label>Sl.No</label>
												<p class="gj_dh_sl_no"><?php echo $dh_i; ?></p>
							        		</div>

							        		<div class="col-xs-2 form-group">
							        			<label>Date</label>
							            		<input type="text" readonly placeholder="Date" name="hdn_deposit_date[]" class="hdn_deposit_date" value="<?php echo $dep_his['deposit_date']; ?>">
							            		<input type="hidden" placeholder="Date" name="deposit_date[]" class="deposit_date" value="<?php echo $dep_his['deposit_date']; ?>">
												
												<input type="hidden" name="depeditid[]" value="<?php echo $dep_his['deposit_id']; ?>" >
							        		</div>

							        		<div class="col-xs-2 form-group">
							        			<label>Description</label>
							            		<input type="text" readonly placeholder="Description" name="deposit_desc[]" class="deposit_desc" value="<?php echo $dep_his['deposit_desc']; ?>">
							        		</div>

							        		<div class="col-xs-2 form-group">
							        			<label>Payment Method</label>
							        			
							        			<input type="text" readonly placeholder="Payment Method" name="deposit_pay_method[]" class="deposit_pay_method" value="<?php echo $dep_his['deposit_pay_method']; ?>">
							        			<!-- <select  name="deposit_pay_method[]" class="deposit_pay_method">
					                                <option value=""> Select Payment Method</option>
					                                <?php $inv_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
					                                while($inv_pm_row = mysql_fetch_array($inv_pm_result)){ ?>
					                                  <option value="<?php echo $inv_pm_row['mode_name'] ?>" <?php if($dep_his['deposit_pay_method']==$inv_pm_row['mode_name']){echo 'selected';}?> > <?php echo $inv_pm_row['mode_name']; ?> </option>
					                                <?php } ?>
					                            </select> -->
							        		</div>

							        		<div class="col-xs-2 form-group">
							        			<label>Amount</label>
							            		<input type="text" readonly name="depodit_amount[]" placeholder="Amount" class="depodit_amount" value="<?php echo $dep_his['depodit_amount']; ?>">
							        		</div>

							        		<div class="col-xs-2 form-group">
							        			<label>Action</label>

							        			<input type="text" readonly placeholder="Action" name="hdn_deposit_action[]" class="hdn_deposit_action" value="<?php if($dep_his['deposit_action'] == 1) { echo 'Add'; } else { echo 'Subtract'; } ?>">
							        			<input type="hidden" readonly placeholder="Action" name="deposit_action[]" class="deposit_action" value="<?php echo $dep_his['deposit_action']; ?>">
							            		
							            		<!-- <select name="deposit_action[]" class="deposit_action">
							            			<option value="1" <?php if($dep_his['deposit_action']=='1'){ echo 'selected'; } ?>>
							            				Add
							            			</option>
							            			<option value="2" <?php if($dep_his['deposit_action']=='2'){ echo 'selected'; } ?>>
							            				Subtract
							            			</option>
							            		</select> -->
							        		</div>
						        		</div>
						        	<?php  } ?>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<?php include __DIR__ . '/grouped_auto_invoice.php'; ?>

<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Other Charges';?>
				    			<button type="button" class="pull-right createrowutil" data-adder="insiderowsinsertdiv" data-typesnew="fixed">ADD</button>
				    			<button type="button" class="pull-right gj_del_fix_uty delete-row"  data-deleter="insiderowsinsertdiv">Delete</button>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="insiderowsinsertdiv">


									<div class="">

										<div class="col-xs-3 form-group">
						            		Utility
						        		</div>

						        		<!-- <div  class="col-xs-3 form-group">
						            		Meter No
						        		</div> -->

						        		<div class="col-xs-3 form-group">
						            		Amount per Unit
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Pay Period 
						        		</div>

					        		</div>



					        	<?php	


					        		$contract_id = $_GET['contractid'];
					        
	
					        	$selectallutility=mysql_query("SELECT a.* FROM tbl_utility_contract a LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=a.utility_contract_master_id where a.utility_contract_ids='".$contract_id."' AND tbl_unit_utility.unit_u_fixed_flag='1'",$link); 

					        		while($utillist = mysql_fetch_array($selectallutility)){
					        	?>

									<div class="rowsforutilitymanagement">
										<!---<input type="checkbox" name="record[]">-->
										<div class="col-xs-3 form-group">
											<span class="floatinputcheck">
												<input type="checkbox" name="record[]">
												<input type="hidden" name="utilityeditid[]" value="<?php echo $utillist['utility_cmainprimary_id']; ?>">
											</span>
						            		<select class="floatinputselect masterchange" name="utility_contract_master_id[]" required="">
								           		<option value="">
								           			Select
								           		</option>
								           		

								           		<?php 
								           					$utility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE  tbl_unit_utility.unit_u_fixed_flag='1'",$link);
								           				 						           				
								           				while($utilitycrow=mysql_fetch_object($utility))
															{ ?>
		  													<option value="<?php echo $utilitycrow->utility_master_id;?>" <?php if($utilitycrow->utility_master_id==$utillist['utility_contract_master_id']){ echo 'selected'; } ?>><?php echo $utilitycrow->utility_master_name;?></option>
														<?php }  ?>


								           	</select>
						        		</div>

						        		<!-- <div class="col-xs-3 form-group"> -->

						            		<input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" value="<?php echo $utillist['utility_contract_index_meter_reading']; ?>">
						        		<!-- </div> -->

						        		<div class="col-xs-3 form-group">
						            		<input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" value="<?php echo $utillist['utility_contract_amount_per_unit']; ?>">
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		<select class="utilityperiod" name="utility_contract_pay_period[]">
								           		<option value="">
								           			Select
								           		</option>

								           		<?php 
								           					$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
								           				 						           				
								           				while($billingcrow=mysql_fetch_object($billingcycle))
															{ ?>
		  													<option value="<?php echo $billingcrow->tbl_billing_id;?>" <?php if($billingcrow->tbl_billing_id==$utillist['utility_contract_pay_period']){ echo 'selected'; } ?>><?php echo $billingcrow->tbl_billing_name;?></option>
														<?php }  ?>
								           				
								           	</select>
						        		</div>

					        		</div>

					        	<?php } ?>


					        		


				        		</div>


				        		<div class="gj_not_fix_uty_sec">
					        		<h4 class="box-title newclassforutilheadr">
					    			<?php echo 'Variable Utility Service';?>
					    			<!-- <button type="button" class="pull-right createrowutil"  data-adder="insiderowsinsertdivnotfixed" data-typesnew="notfixed">ADD</button> -->
					    			<button type="button" class="pull-right gj_del_notfix_uty delete-row" data-deleter="insiderowsinsertdivnotfixed">Delete</button>
					    			</h4>
					    			<div class="col-xs-1 form-group">
					    			    #
					    			</div>
					    			<div class="col-xs-2 form-group">
					            		Utility
					        		</div>

					        		 <div class="col-xs-2 form-group">
					            		Meter No
					        		</div> 

					        		

					        		<div class="col-xs-2 form-group">
					            		Amount
					        		</div>
				    			


				    				




					        		<?php 
					        	
					        	    $result1 = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$orows['uid']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
							        $i=1;	

			    				
									while($rownews = mysql_fetch_array($result1)){ //print_r($rownews);  ?>
										<div class="insiderowsnotfixed" id="insiderowsinsertdivnotfixed">

					                        <div class="col-xs-1 form-group">
					                        	<input type="checkbox" name="record_nf[]">
					                            <?php //echo $i; ?>
					                        </div>
											<div class="col-xs-2 form-group">
													<!--<input type="checkbox" name="record[]">-->
							            		<?= $rownews['utility_master_name'] ?>
							        		</div>

							        		 <div class="col-xs-2 form-group">
							            		<?= $rownews['unit_u_meter_no'] ?>
							        		</div> 

							        		

							        		<div class="col-xs-2 form-group">
							            		<?= $rownews['unit_u_amount_per_unit'] ?>
							        		</div>

							        		<!-- <input type="hidden" name="utility_contract_master_id[]" value="<?= $rownews['v_unit_utility_id'] ?>" >
							        		<input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" value="0">
							        		<input type="hidden" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" value="<?= $rownews['v_amount'] ?>" >
							        		<input type="hidden" name="utility_contract_pay_period[]" value="1"> -->
					        		
                    					</div>


									<?php $i++; } ?>

	                                <div class="noteclassf">
	                                            Note : Variable utility service management is under Accounts module/Variable utility Service
	                                </div>
                                </div>
				    		



							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_ocrm" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">				    		
				    		<h4 class="box-title">
				    			<?php echo 'OCRM';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									<div class="col-xs-3 form-group">
					            		<label>Number of Tenants :</label>
					           			<input type="number" value="<?php echo $row['no_guest']; ?>" class="gj_no_guest" name="no_guest">
							        </div>

							        <div class="col-xs-3 form-group">
					            		<label>Number of Adult :</label>
					           			<input type="number" value="<?php echo $row['no_adult']; ?>" class="gj_no_adult" name="no_adult">
							        </div>

							        <div class="col-xs-3 form-group">
					            		<label>Number of Children :</label>
					           			<input type="number" value="<?php echo $row['no_child']; ?>" class="gj_no_child" name="no_child">
							        </div>

							        <div class="col-xs-3 form-group">
					            		<label>Number of Pets :</label>
					           			<input type="number" value="<?php echo $row['no_pets']; ?>" class="gj_no_pets" name="no_pets">
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>
		<?php
$fcid = $_GET['id'];
$contractid = $row['contract_id'];

$existing_allocations = [];
$booked_slots = [];
$current_date = date('Y-m-d');

$query = "
    SELECT from_slot, to_slot 
    FROM parking_allocations pa
    INNER JOIN tbl_contract tc ON pa.contractid = tc.contract_id 
    WHERE tc.contract_checkin <= '$current_date'
    AND tc.contract_check_out >= '$current_date'
    AND pa.fcid != '$fcid'"; 
$result = mysql_query($query, $link);
while ($parkingRow = mysql_fetch_assoc($result)) {
    $from_slot = $parkingRow['from_slot'];
    $to_slot = $parkingRow['to_slot'];

    preg_match('/\d+/', $from_slot, $from_number);
    preg_match('/\d+/', $to_slot, $to_number);

    if (!empty($from_number) && !empty($to_number)) {
        $from_number = (int)$from_number[0];
        $to_number = (int)$to_number[0];

        for ($i = $from_number; $i <= $to_number; $i++) {
            $slot_prefix = preg_replace('/\d+/', '', $from_slot);
            $booked_slots[] = $slot_prefix . $i;
        }
    }
}

$parking_types_query = "SELECT pt_id, pt_type FROM parking_types WHERE is_allocatable = 1";
$parking_types_result = mysql_query($parking_types_query, $link);
$slot_series_list = [];

while ($parkingRow = mysql_fetch_array($parking_types_result)) {
    $parking_type_id = $parkingRow['pt_id'];
    $slot_series_query = "SELECT slot_series_list FROM parking_spots_typevise WHERE parking_type = $parking_type_id";
    $result = mysql_query($slot_series_query, $link);
    
    while ($parkingRow = mysql_fetch_array($result)) {
        if (!empty($parkingRow['slot_series_list']) && $parkingRow['slot_series_list'] !== '[]') {
            $decoded_list = json_decode($parkingRow['slot_series_list'], true);
            if (!empty($decoded_list)) {
                if (!isset($slot_series_list[$parking_type_id])) {
                    $slot_series_list[$parking_type_id] = [];
                }
                $slot_series_list[$parking_type_id] = array_merge($slot_series_list[$parking_type_id], $decoded_list);
            }
        }
    }
}

$filtered_slot_series_list = [];
foreach ($slot_series_list as $parking_type_id => $series_list) {
    $filtered_series = array_filter($series_list, function($slot) use ($booked_slots) {
        return !in_array($slot, $booked_slots);
    });
    if (!empty($filtered_series)) {
        $filtered_slot_series_list[$parking_type_id] = $filtered_series;
    }
}
$contractid1 = $_GET['contractid'];
$query = "SELECT from_slot, to_slot FROM parking_allocations WHERE fcid = '$fcid' AND contractid = '$contractid1'";

$result = mysql_query($query, $link);
while ($parkingRow = mysql_fetch_array($result)) {
    $existing_allocations[] = $parkingRow;
}

// Keep saved selections visible even when another contract now occupies a slot.
$visibleParkingSlots=array();
foreach($filtered_slot_series_list as $series) $visibleParkingSlots=array_merge($visibleParkingSlots,$series);
foreach($existing_allocations as $allocation) foreach(array('from_slot','to_slot') as $field) {
    if(!in_array($allocation[$field],$visibleParkingSlots,true)) { $filtered_slot_series_list['saved'][]=$allocation[$field];$visibleParkingSlots[]=$allocation[$field]; }
}
?>

<section class="content contractnewclass gj_cont_clause_cont" style="float:none;">
    <div class="row">
        <div class="col-md-12 insidecolstyle">
            <h4 class="box-title">Manage Parking</h4>
            <input type="hidden" name="pst_id" value="<?php echo $parking_type_id; ?>">
            <div class="box box-info">
                <div class="insiderows" style="flex-direction:column; display:flex; justify-content:center; align-items:center;">
                    <div class="col-xs-7 form-group" >
                        <label>Total Reserved Parking :<span style="color:red;">*</span></label>
                        <input type="number" id="total_reserved_parking" name="total_reserved_parking" value="<?php echo count($existing_allocations) > 0 ? count($existing_allocations) : 1; ?>" min="1">
                    </div>
                    <div class="col-xs-7 form-group">
                         <div id="parking-container" style="display:flex; flex-direction:column;">
                        <?php if (!empty($existing_allocations)) { ?>
                            <?php foreach ($existing_allocations as $index => $allocation) { ?>
                                <div class="parking-row" data-index="<?php echo $index; ?>">
                                    <div class="col-xs-4 form-group" style="padding-left:0">
                                        <label>From :</label>
                                        <select name="from[]" class="from-select">
                                            <?php foreach ($filtered_slot_series_list as $type_id => $series) { ?>
                                                <?php foreach ($series as $slot) { ?>
                                                    <option value="<?php echo $slot; ?>" <?php echo $slot === $allocation['from_slot'] ? 'selected' : ''; ?>><?php echo $slot; ?></option>
                                                <?php } ?>
                                            <?php } ?>
                                        </select>
                                        
                                    </div>
                                   
                                    <div class="col-xs-4 form-group">
                                        <label>To :</label>
                                        <select name="to[]" class="to-select">
                                            <?php foreach ($filtered_slot_series_list as $type_id => $series) { ?>
                                                <?php foreach ($series as $slot) { ?>
                                                    <option value="<?php echo $slot; ?>" <?php echo $slot === $allocation['to_slot'] ? 'selected' : ''; ?>><?php echo $slot; ?></option>
                                                <?php } ?>
                                            <?php } ?>
                                        </select>
                                    </div>
                                     <div class="col-xs-4" style="display:flex; align-items:center; justify-content:flex-end; gap:8px; padding-right:0">
                                        <button type="button" class="add-row" style="margin-top:18px;border:0; width:50%;">Add</button>
                                        <button type="button" class="delete-row" style="margin-top:32px; background:#b23939;color:#fff !important;border:0; width:50%;">Delete</button>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="parking-row" data-index="0">
                                <div class="col-xs-4 form-group">
                                    <label>From :</label>
                                    <select name="from[]" class="from-select">
                                        <?php foreach ($filtered_slot_series_list as $type_id => $series) { ?>
                                            <?php foreach ($series as $slot) { ?>
                                                <option value="<?php echo $slot; ?>"><?php echo $slot; ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                   
                                </div>
                                <div class="col-xs-4 form-group">
                                    <label>To :</label>
                                    <select name="to[]" class="to-select">
                                        <?php foreach ($filtered_slot_series_list as $type_id => $series) { ?>
                                            <?php foreach ($series as $slot) { ?>
                                                <option value="<?php echo $slot; ?>"><?php echo $slot; ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-xs-4" style="display:flex; align-items:center; justify-content:flex-end; gap:8px; padding-right:0">
                                     <button type="button" class="add-row" style="margin-top:18px;border:0; width:50%;">Add</button>
                                    <button type="button" class="delete-row" style="margin-top:32px; background:#b23939;color:#fff !important;border:0; width:50%;">Delete</button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    </div>
                   
                </div>
                <div class="col-xs-12">
                    <p style="color:red" id="error-message"></p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="content contractnewclass gj_depen_cont" style="float:none;">
    <div class="row">
        <div class="col-md-12 insidecolstyle">
            <h4 class="box-title">
                Room Occupants
                <button type="button" class="pull-right btn-hv" style="background:#fff; color:#" id="gj_createrow_depends">ADD</button>
                <button type="button" class="pull-right btn-hv" style="background:#fff; color:#" id="gj_dele_row_depends">Delete</button>
            </h4>
            <div class="box box-info">
                <div class="insiderows" id="gj_insiderows_depen_insertdiv" style="padding-top:10px;">
                    <?php 
                    $select_depen = mysql_query("SELECT * FROM contract_dependencies a WHERE a.contract_id=".$contractid1."", $link); 
                    while($depens = mysql_fetch_array($select_depen)) {
                    ?>
                    <div class="gj_depen_cont_row" style="display:flex; flex-wrap:wrap; border-bottom: 1px solid #ccc; padding-top:20px; padding-bottom:30px;">
                        <div class="col-xs-2 form-group">
                            <label>Name</label>
                            <div style="display:flex; align-items:center;gap:10px;">
                                <input type="checkbox" name="depencheck[]" style="width:20px; height:20px;">
                                <input type="hidden" name="depeneditid[]" value="<?php echo $depens['depen_id']; ?>">
                                <input type="text" name="depen_name[]" placeholder="Name" class="depen_name" value="<?php echo $depens['depen_name']; ?>">
                            </div>
                        </div>

                        

                        <div class="col-xs-2 form-group">
                            <label>Relation</label>
                            <input type="text" name="depen_relation[]" placeholder="Relation" class="depen_relation" value="<?php echo $depens['depen_relation']; ?>">
                        </div>

                        <div class="col-xs-2 form-group">
                            <label>Nationality</label>
                            <select name="depen_nationality[]" class="depen_nationality">
                                <option value="0">Select</option>
                                <?php 
                                $con_cty_rest = mysql_query("SELECT * FROM country", $link);
                                while($con_cty_rows = mysql_fetch_array($con_cty_rest)) {
                                    if($con_cty_rows['id'] == $depens['depen_nationality']) {
                                        echo '<option selected value="'.$con_cty_rows['id'].'"> '.$con_cty_rows['name'].' </option>';
                                    } else {
                                        echo '<option value="'.$con_cty_rows['id'].'"> '.$con_cty_rows['name'].' </option>';
                                    }
                                } 
                                ?>
                            </select>
                        </div>

                        <div class="col-xs-2 form-group">
                            <label>Gender</label>
                            <select name="depen_gender[]" class="depen_gender">
                                <option value="">Select Gender</option>
                                <option <?php if($depens['depen_gender'] == "Male") { echo "selected"; } ?> value="Male">Male</option>
                                <option <?php if($depens['depen_gender'] == "Female") { echo "selected"; } ?> value="Female">Female</option>
                                <option <?php if($depens['depen_gender'] == "Others") { echo "selected"; } ?> value="Others">Others</option>
                            </select>
                        </div>
                        
                        <div class="col-xs-2 form-group">
                            <label>Occupment Type</label>
                            <select name="occ_type[]" class="occ_type">
                                <option value="">Select Gender</option>
                                <option <?php if($depens['occ_type'] == "owner") { echo "selected"; } ?> value="owner">Owner</option>
                                <option <?php if($depens['occ_type'] == "occupant") { echo "selected"; } ?> value="occupant">Occupant</option>
                               
                            </select>
                        </div>

                        <div class="col-xs-2 form-group">
                            <label>Telephone.No</label>
                            <input type="text" placeholder="Telephone No" name="depen_ph_no[]" class="depen_ph_no" value="<?php echo $depens['depen_ph_no']; ?>">
                        </div>

                        <div class="col-xs-2 form-group">
                            <label>DOB</label>
                            <input type="date" name="depen_dob[]" placeholder="DOB" class="depen_dob" value="<?php echo $depens['depen_dob']; ?>">
                            <input type="hidden" name="depen_passport_no[]" placeholder="Passport No" class="depen_passport_no" value="<?php echo $depens['depen_passport_no']; ?>">
                        </div>

                        <div class="col-xs-2 form-group">
                            <label>Visitor Type</label>
                            <select name="depen_visitor_type[]" class="depen_visitor_type">
                                <option value="cambodian_citizen" <?php echo $depens['depen_visitor_type'] !== 'foreigner' ? 'selected' : ''; ?>>Cambodian Citizen</option>
                                <option value="foreigner" <?php echo $depens['depen_visitor_type'] === 'foreigner' ? 'selected' : ''; ?>>Foreigner</option>
                            </select>
                        </div>

                        <div class="col-xs-2 form-group depen-foreigner-document" <?php echo $depens['depen_visitor_type'] === 'foreigner' ? '' : 'style="display:none;"'; ?>>
                            <label>Passport Photo</label>
                            <input type="hidden" name="existing_depen_passport_photo[]" value="<?php echo htmlspecialchars($depens['depen_passport_photo'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="file" name="depen_passport_photo[]" accept="image/jpeg,image/png,application/pdf">
                            <?php if (!empty($depens['depen_passport_photo'])) { ?><a target="_blank" href="<?php echo WEB_URL . 'img/upload/' . rawurlencode($depens['depen_passport_photo']); ?>">Current file</a><?php } ?>
                        </div>

                        <div class="col-xs-2 form-group depen-foreigner-document" <?php echo $depens['depen_visitor_type'] === 'foreigner' ? '' : 'style="display:none;"'; ?>>
                            <label>Passport Expiry Date</label>
                            <input type="date" name="depen_passport_expiry_date[]" value="<?php echo htmlspecialchars($depens['depen_passport_expiry_date'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="col-xs-2 form-group depen-foreigner-document" <?php echo $depens['depen_visitor_type'] === 'foreigner' ? '' : 'style="display:none;"'; ?>>
                            <label>Identity Card</label>
                            <input type="hidden" name="existing_depen_identity_card_photo[]" value="<?php echo htmlspecialchars($depens['depen_identity_card_photo'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="file" name="depen_identity_card_photo[]" accept="image/jpeg,image/png,application/pdf">
                            <?php if (!empty($depens['depen_identity_card_photo'])) { ?><a target="_blank" href="<?php echo WEB_URL . 'img/upload/' . rawurlencode($depens['depen_identity_card_photo']); ?>">Current file</a><?php } ?>
                        </div>

                        <div class="col-xs-2 form-group depen-foreigner-document" <?php echo $depens['depen_visitor_type'] === 'foreigner' ? '' : 'style="display:none;"'; ?>>
                            <label>Upload Visa</label>
                            <input type="hidden" name="existing_depen_visa_file[]" value="<?php echo htmlspecialchars($depens['depen_visa_file'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="file" name="depen_visa_file[]" accept="image/jpeg,image/png,application/pdf">
                            <?php if (!empty($depens['depen_visa_file'])) { ?><a target="_blank" href="<?php echo WEB_URL . 'img/upload/' . rawurlencode($depens['depen_visa_file']); ?>">Current file</a><?php } ?>
                        </div>

                        <div class="col-xs-2 form-group depen-foreigner-document" <?php echo $depens['depen_visitor_type'] === 'foreigner' ? '' : 'style="display:none;"'; ?>>
                            <label>Visa Expiry Date</label>
                            <input type="date" name="depen_visa_expiry_date[]" value="<?php echo htmlspecialchars($depens['depen_visa_expiry_date'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="col-xs-2 form-group">
                            <label>Laundry Service</label>
                            <select name="depen_laundry_service[]">
                                <option value="no" <?php echo $depens['depen_laundry_service'] !== 'yes' ? 'selected' : ''; ?>>No</option>
                                <option value="yes" <?php echo $depens['depen_laundry_service'] === 'yes' ? 'selected' : ''; ?>>Yes</option>
                            </select>
                        </div>
                        
                        <div class="col-xs-2 form-group">
                            <label>Choose Parking</label>
                            <select name="depen_parking[]" class="choose-parking-select">
                                <option value="0">Select Parking</option>
                                <?php
                                $depen_parking = $depens['depen_parking'];  
                                foreach ($slot_series_list as $series) {
                                    foreach ($series as $slot) {
                                        $selected = ($slot == $depen_parking) ? 'selected' : '';
                                        echo '<option value="'.$slot.'" '.$selected.'>'.$slot.'</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-xs-2 form-group">
                            <label>From Date</label>
                            <input type="date" name="depen_from_date[]" placeholder="From Date" class="depen_from_date" value="<?php echo $depens['depen_from_date']; ?>">
                        </div>
                        
                        <div class="col-xs-2 form-group">
                            <label>To Date</label>
                            <input type="date" name="depen_to_date[]" placeholder="To Date" class="depen_to_date" value="<?php echo $depens['depen_to_date']; ?>">
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Password <small>(Leave blank to keep current)</small></label>
                            <input type="password" name="depen_password[]" placeholder="Password" class="depen_password" value="">
                        </div>
                        
                        <div class="col-xs-2 form-group d_Flex">
                            <a href="#!" class="qr-btn">Access QR code</a>
                        </div>
                        
                        <div class="col-xs-2 form-group d_Flex">
                            <a href="#!" class="qr-btn" data-bs-toggle="modal" data-bs-target="#parking-qr-<?php echo $depens['depen_id']; ?>">Parking QR code</a>
                            
                            <div class="modal fade" id="parking-qr-<?php echo $depens['depen_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="opacity:1; padding-top:120px;">
                                <div class="modal-dialog " style="width:25%;">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="parking-qr">
                                                <img src="https://epenhasia.com/img/qrcode.png" />
                                            </div>
                                            <div class="parking-qr-details">
                                                <p>Parking Code: <span><?php echo $depens['depen_parking']; ?></span></p>
                                                <p>From Date: <span><?php echo $depens['depen_from_date']; ?></span></p>
                                                <p>To Date: <span><?php echo $depens['depen_to_date']; ?></span></p>
                                            </div>
                                        </div>
                                        <div class="modal-footer d_Flex">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background:#b23939; color:#fff !important;">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>



			

				<section class="content contractnewclass gj_items_cont" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract Items (Extras)';?>
				    			<button type="button" class="pull-right createrowutil" id="gj_createrow_items">ADD</button>
				    			<button type="button" class="pull-right delete-row" id="gj_dele_row_items">Delete</button>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_itmz_insertdiv">

									<div class="">

										<div class="col-xs-2 form-group">
						            		Issued Item
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Item Description
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Issue Date
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Return Date
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Remark
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Close
						        		</div>

					        		</div>
								
					        		<?php
					        		$contract_id = $_GET['contractid'];
					        		$select_itemz=mysql_query("SELECT * FROM contract_items a where a.contract_id='".$contract_id."'",$link); 

					        		while($itemzs = mysql_fetch_array($select_itemz)){
					        	?>

									<div class="rowsfor_itemz_management gj_itemz_cont_row">
										<div class="col-xs-2 form-group anflinpztz">
											<span class="floatinputcheck">
												<input type="checkbox" name="itemzcheck[]">
												<input type="hidden" name="itemzeditid[]" value="<?php echo $itemzs['con_item_id']; ?>" >
											</span>
						            		
											<input class="ahjmkcljckxjc" type="text" name="issued_item[]" placeholder="Item" class="issued_item" value="<?php echo $itemzs['issued_item']; ?>">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="text" placeholder="Item Description" name="issued_item_desc[]" class="issued_item_desc" value="<?php echo $itemzs['issued_item_desc']; ?>">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="date" placeholder="Issued Date" name="item_issued_date[]" class="item_issued_date" value="<?php echo $itemzs['issued_date']; ?>">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="date" placeholder="Return Date" name="item_return_date[]" class="item_return_date" value="<?php echo $itemzs['return_date']; ?>">
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		<input type="text" placeholder="Remarks" name="item_remarks[]" class="item_remarks" value="<?php echo $itemzs['item_remarks']; ?>">
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		<select class="close_status" name="close_status[]">
						            			<option <?php if($itemzs['close_status'] == 2) { echo 'selected'; } ?> value="2"> No</option>
						            			<option <?php if($itemzs['close_status'] == 1) { echo 'selected'; } ?> value="1"> Yes</option>
						            		</select>
						        		</div>
					        		</div>


					        	<?php } ?>
					        		


				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_cont_clause_cont" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract Clause';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_clause_insertdiv">
			        				<div class="col-xs-12 form-group">
					            		<label>Contract Clause :</label>

					            		<textarea name="contract_clause" class="gj_summer"><?php echo $row['contract_clause']; ?></textarea>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>
			
				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Witness';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">

                                        <?php
                                          $cdetails = "SELECT witnes_name,witnes_tel,witnes_doc_detail,contract_memo,witnes_doc,contract_doc from tbl_contract  WHERE contract_id='$contract_id'";
                                          
                                          $cdetails_qry = mysql_query($cdetails, $link);
                                          $cdataa = mysql_fetch_array($cdetails_qry);
                                        ?>
					        			<div class="col-xs-4 form-group">
								            		<label>Witness Name :</label>
								           			<input type="text" name="witnes_name"  value="<?php echo $cdataa['witnes_name']; ?>">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Witness Tel No :</label>
								           			<input value="<?php echo $cdataa['witnes_tel']; ?>" type="text" name="witnes_tel" >
								        </div>
								        

								        <div class="col-xs-4 form-group">
								            		<label>Witness Document Details :</label>
								           			<textarea class="textonz" name="witness_doc_detail">
								           				<?php echo $cdataa['witnes_doc_detail']; ?>
								           			</textarea>
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Memo :</label>
								           			<input  type="text" name="witness_memo" value="<?php echo $cdataa['contract_memo']; ?>">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Attach Witness Document :</label>
								           			<input name="witness_document" type="file" name="" >
								           			<div class="filecont">
								           			<?php

								           				if($cdataa['witnes_doc']!=''){ ?>
								           					<a href="<?php echo WEB_URL.'/uploads/contract/'.$cdataa['witnes_doc']; ?>" target="_blank"><i class="fa fa-file-pdf-o"></i> Download</a>
								           			<?php	}

								           			 ?>
								           			</div>
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Attach Contract Document :</label>
								           			<input name="contract_document" type="file" name="" >
								           			<div class="filecont">
								           			<?php

								           				if($cdataa['contract_doc']!=''){ ?>
								           					<a href="<?php echo WEB_URL.'/uploads/contract/'.$cdataa['contract_doc']; ?>" target="_blank"><i class="fa fa-file-pdf-o"></i> Download</a>
								           			<?php	}

								           			 ?>
								           			</div>
								        </div>






				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_cont_close_section" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Close Contract';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_close_cont_insertdiv">
			        				<div class="col-xs-12 form-group">
					            		<div class="gj_cse_cont_div">
					            			<?php $gwOpenSubs = !empty($_GET['contractid']) ? gateway_open_sub_contracts((int)$_GET['contractid'], $link) : array(); if ($gwOpenSubs) { ?><div class="alert alert-warning" role="note" style="margin-bottom:10px"><i class="fa fa-info-circle"></i> This is a master contract with <?php echo count($gwOpenSubs); ?> open sub contract(s). It can be closed or terminated only after all of them are closed or terminated: <strong><?php echo htmlspecialchars(implode(', ', array_slice($gwOpenSubs, 0, 10)) . (count($gwOpenSubs) > 10 ? ', …' : ''), ENT_QUOTES, 'UTF-8'); ?></strong></div><?php } ?><h5 class="gj_want_close">Do you want to close this Contract : <span class="gj_want_close_radio"><input type="radio" name="close_contract1" class="gj_clse_cont1_radio" value="Yes">Yes</span>/<span class="gj_want_close_radio"><input type="radio" name="close_contract1" class="gj_clse_cont1_radio" checked value="No">No</span></h5>

					            			<ul class="gj_conf_close_cont" style="display: none;">
					            				<li>Checkout from Apartment Completed : <span class="gj_want_close_radio"><input type="radio" name="close_contract2" class="gj_clse_cont2_radio" value="Yes">Yes</span>/<span class="gj_want_close_radio"><input type="radio" name="close_contract2" class="gj_clse_cont2_radio" value="No">No</span></li>

					            				<li>Deposit Adjust and Receipt are all issued  : <span class="gj_want_close_radio"><input type="radio" name="close_contract3" class="gj_clse_cont3_radio" value="Yes">Yes</span>/<span class="gj_want_close_radio"><input type="radio" name="close_contract3" class="gj_clse_cont3_radio" value="No">No</span></li>

					            				<li>All Asset or Inventory Checklist has been completed and adjusted  : <span class="gj_want_close_radio"><input type="radio" name="close_contract4" class="gj_clse_cont4_radio" value="Yes">Yes</span>/<span class="gj_want_close_radio"><input type="radio" name="close_contract4" class="gj_clse_cont4_radio" value="No">No</span></li>

					            				<li>House Keeping and Maintenance Activity is completed  : <span class="gj_want_close_radio"><input type="radio" name="close_contract5" class="gj_clse_cont5_radio" value="Yes">Yes</span>/<span class="gj_want_close_radio"><input type="radio" name="close_contract5" class="gj_clse_cont5_radio" value="No">No</span></li>

					            				<li>All Key/ Remotes / Other Accessories Returned …  : <span class="gj_want_close_radio"><input type="radio" name="close_contract6" class="gj_clse_cont6_radio" value="Yes">Yes</span>/<span class="gj_want_close_radio"><input type="radio" name="close_contract6" class="gj_clse_cont6_radio" value="No">No</span></li>
					            			</ul>
					            		</div>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_cont_exten_section" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract Extension';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_exten_cont_insertdiv">
			        				<div class="col-xs-12 form-group">
					            		<div class="gj_exten_cont_div">
					            			<p class="gj_con_ext_isdue">Contract : <?php echo implode('-', array_reverse(explode('-', substr((string)$row['contract_checkin'], 0, 10)))); ?> to <?php echo implode('-', array_reverse(explode('-', substr((string)$row['contract_check_out'], 0, 10)))); ?></p>

					            			<div class="gj_con_exten_div">
					            				<span class="gj_con_exten_span">
					            					<input type="radio" name="contract_extension" value="1" class="gj_contract_extension"> Extension Needed
					            				</span>

					            				<span class="gj_con_exten_span">
					            					<input type="radio" name="contract_extension" value="2" class="gj_contract_extension"> Terminate the Contract
					            				</span>

					            				<span class="gj_con_exten_span">
					            					<input type="radio" name="contract_extension" value="3" class="gj_contract_extension"> Others
					            				</span>
					            			</div>

					            			<div class="row">
					            				<div class="col-xs-6 gj_ext_need_div" style="display:none;">
					            					<label>Extension To </label>
							           				<input class="gj_extension_to"  type="date" name="extension_to" value="">
					            				</div>

					            				<div class="col-xs-6 gj_ter_div " style="display:none;">
					            					<label>Termination Date </label>
							           				<input class="gj_ter_date"   type="date" name="ter_date" value="<?php echo date('Y-m-d'); ?>">
					            				</div>

					            				<div class="col-xs-6 gj_ext_ter_div " style="display:none;">
					            					<label>Status </label>
							           				<select class="gj_con_ext_sts" name="con_ext_status">
							           					<option value="">Select Status</option>
							           					<option value="1">Approve</option>
							           					<option value="2">Pending</option>
							           				</select>
					            				</div>

					            				<div class="col-xs-6 gj_ext_both_div" style="display:none;">
					            					<label>Remarks </label>
					            					<textarea rows="4" class="gj_con_ext_remark form-control" name="con_ext_remark"></textarea>
					            				</div>
					            			</div>
					            		</div>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_notif_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Notification';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_notifs_insertdiv">
			        				<div class="col-xs-12 form-group">
					            		<div class="gj_notf_cont_div gj_exten_cont_div">
					            			<div class="gj_con_exten_div">
					            				<span class="gj_con_exten_span">
					            					<input type="radio" <?php if($row['contract_notification'] == 1) { echo "checked"; } ?> name="contract_notification" value="1" class="gj_contract_notification"> Daily
					            				</span>

					            				<span class="gj_con_exten_span">
					            					<input type="radio" <?php if($row['contract_notification'] == 2) { echo "checked"; } ?> name="contract_notification" value="2" class="gj_contract_notification"> Weekly
					            				</span>

					            				<span class="gj_con_exten_span">
					            					<input type="radio" <?php if($row['contract_notification'] == 3) { echo "checked"; } ?> name="contract_notification" value="3" class="gj_contract_notification"> Monthly
					            				</span>

					            				<!-- <span class="gj_con_exten_span">
					            					<input type="radio" <?php if($row['contract_notification'] == 4) { echo "checked"; } ?> name="contract_notification" value="4" class="gj_contract_notification"> Manual
					            				</span> -->
					            			</div>

					            			<div class="row">
					            				<div class="col-xs-4 gj_con_notf_nman_div ">
					            					<label>Choose Rate Type </label>

					            					<select class="form-control" name="contract_rate_type" id="contract_rate_type">
							                          <option value="0">---Select Rate Type---</option>

							                          <option <?php if($row['contract_rate_type'] == 1) { echo "selected"; } ?> value="1">Fixed Rate</option>
							                          <option <?php if($row['contract_rate_type'] == 2) { echo "selected"; } ?> value="2">Variable Rate</option>
							                        </select>
					            				</div>

					            				<div class="col-xs-4 gj_con_notf_daily_div " style="display:none;">
					            					<label>Daily Room Rate </label>
					            					<input type="text" name="daily_room_rate" value="<?php echo $row['daily_room_rate']; ?>" class="gj_daily_room_rate">
					            				</div>

					            				<div class="col-xs-4 gj_con_notf_week_asgn_div " style="display:none;">
					            					<label>Weeks </label>
							           				<select class="gj_contract_notification_week" name="contract_notification_week">
							           					<option value="">Select Week</option>
							           					<option <?php if($row['contract_notification_week'] == "Sunday") { echo "selected"; } ?> value="Sunday">Sunday</option>
							           					<option <?php if($row['contract_notification_week'] == "Monday") { echo "selected"; } ?> value="Monday">Monday</option>
							           					<option <?php if($row['contract_notification_week'] == "Tuesday") { echo "selected"; } ?> value="Tuesday">Tuesday</option>
							           					<option <?php if($row['contract_notification_week'] == "Wednesday") { echo "selected"; } ?> value="Wednesday">Wednesday</option>
							           					<option <?php if($row['contract_notification_week'] == "Thursday") { echo "selected"; } ?> value="Thursday">Thursday</option>
							           					<option <?php if($row['contract_notification_week'] == "Friday") { echo "selected"; } ?> value="Friday">Friday</option>
							           					<option <?php if($row['contract_notification_week'] == "Saturday") { echo "selected"; } ?> value="Saturday">Saturday</option>
							           				</select>
					            				</div>

					            				<div class="col-xs-4 gj_con_notf_week_div " style="display:none;">
					            					<label>Weekly Room Rate </label>
					            					<input type="text" name="weekly_room_rate" value="<?php echo $row['weekly_room_rate']; ?>" class="gj_weekly_room_rate">
					            				</div>

					            				<div class="col-xs-4 gj_con_notf_assign_month_div " style="display:none;">
					            					<label>Days </label>
							           				<select class="gj_contract_notification_month" name="contract_notification_month">
							           					<option value="0">Select Day</option>

							           					<?php  
							           						for ($m_d=1; $m_d < 29; $m_d++) {
							           							if($row['contract_notification_month'] == $m_d) {
							           								echo '<option selected value="'.$m_d.'">'.$m_d.'</option>';
							           							} else {
							           								echo '<option value="'.$m_d.'">'.$m_d.'</option>';
							           							}
							           						}
							           					?>
							           				</select>
					            				</div>

					            				<div class="col-xs-4 gj_con_notf_month_div" style="display:none;">
					            					<label>Monthly Room Rate </label>
					            					<input type="text" name="monthly_room_rate" value="<?php echo $row['monthly_room_rate']; ?>" class="gj_monthly_room_rate ggindloz">
					            				</div>

					            				<div class="row gj_con_notf_rpn_div" style="display:none;">
					            					<?php 
						                                if($row['contract_unit_profile']) {
						                                	$unit_profile_id = $row['contract_unit_profile'];
						                                }
					                                ?>

					                                <input type="hidden" value="<?php echo $unit_profile_id; ?>" class="gj_contract_unit_profile" name="contract_unit_profile">

						            				<!-- <div class="col-xs-6 gj_con_notf_untprof_div">
						            					<label>Unit Profile</label>
								           				<select class="gj_contract_unit_profile" name="contract_unit_profile">
								           					<option value="0"> Select Profile</option>

							                                <?php 
							                                if($row['contract_unit_profile']) {
							                                	$unit_profile_id = $row['contract_unit_profile'];
							                                }

							                                $res_pfs = mysql_query("SELECT * FROM unit_profiles ORDER BY unit_profile_id DESC",$link);

							                                if($unit_profile_id) {
							                                	$res_pfs = mysql_query("SELECT * FROM unit_profiles WHERE unit_profile_id = ".$unit_profile_id,$link);
							                                }

							                                while($pfs = mysql_fetch_array($res_pfs)) { 
							                                	if($unit_profile_id == $pfs['unit_profile_id']){ ?> 
							                                		<option selected value="<?php echo $pfs['unit_profile_id'] ?>" > <?php echo $pfs['profile_name']; ?> </option>
							                                	<?php } else { ?>
							                                		<option value="<?php echo $pfs['unit_profile_id'] ?>" > <?php echo $pfs['profile_name']; ?> </option>
							                                	<?php } ?>
							                                <?php } ?>
								           				</select>
						            				</div> -->

						            				<div class="col-xs-6 gj_con_notf_rateplan_div">
						            					<label>Rate Plan Profile </label>
								           				<select class="gj_contract_rate_plan_profile" name="contract_rate_plan_profile">
								           					<option value="0"> Select Rate Plan</option>

							                                <?php if($unit_profile_id) {
							                                	$result_rpn = mysql_query("SELECT * from rate_plan where unit_profile_id = '" . (int) $unit_profile_id. "' AND status = 1",$link);
																while($rows_rpn = mysql_fetch_array($result_rpn)){
																	if(isset($row['contract_rate_plan_profile']) && $row['contract_rate_plan_profile'] == $rows_rpn['rate_plan_id']) {
																		echo '<option selected data-offer="'.$rows_rpn['offer_code'].'" value="'.$rows_rpn['rate_plan_id'].'"> '.$rows_rpn['rate_plan_name'].'-'.$rows_rpn['offer_code'].'-'.$rows_rpn['rate_plan_type'].'</option>';
																	} else {
																		echo '<option data-offer="'.$rows_rpn['offer_code'].'" value="'.$rows_rpn['rate_plan_id'].'"> '.$rows_rpn['rate_plan_name'].'-'.$rows_rpn['offer_code'].'-'.$rows_rpn['rate_plan_type'].'</option>';
																	}
							                                	}
															} ?>
								           				</select>
						            				</div>

						            				<input type="hidden" readonly name="contract_rate_plan_offer_code" value="<?php echo $row['contract_rate_plan_offer_code']; ?>" class="gj_contract_rate_plan_offer_code">

						            				<!-- <div class="col-xs-6 gj_con_notf_rateplan_off_div">
						            					<label>Rate Plan Offer Code </label>
						            					<input type="text" readonly name="contract_rate_plan_offer_code" value="<?php echo $row['contract_rate_plan_offer_code']; ?>" class="gj_contract_rate_plan_offer_code">
						            				</div> -->

						            				<div class="col-xs-12 gj_rpn_dets"></div>

						            				<div class="col-xs-12 gj_rpn_cal_dets"></div>
					            				</div>

					            				<input type="hidden" name="contract_room_rent" value="<?php echo $row['contract_room_rent']; ?>" class="gj_contract_room_rent">

					            				<div class="col-xs-12 gj_con_notf_descp_div ">
					            					<label>Description </label>
					            					<textarea name="invoice_desc" rows="5" class="gj_invoice_desc"><?php echo $row['invoice_desc']; ?></textarea>
					            				</div>
					            			</div>
					            		</div>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>
				
				 <?php 
            
            
        //   $contract_data = $_GET['contractid'];
        //   $querys = mysql_query("SELECT * FROM tbl_contract WHERE contract_id = '$contract_data'");
        //   $row = mysql_fetch_array($querys);
          
        //   $contreact_ref_no = $row['contreact_ref_no'];
        //   //echo $contreact_ref_no;
        //   //die();
        //   //print_r($row);
        // //   while($row = mysql_fetch_array($querys)){
        // //       
           
        // //   }
          



        //     $meter_no = $_POST['meter_no'];
        //     $meter_type = $_POST['meter_type'];
        //     $reading_at = $_POST['reading_at'];
        //     $reading_rate = $_POST['reading_rate'];
        //     $duedate = $_POST['duedate'];
        //     $billing_type = $_POST['billing_type'];
        //     $weeksanddayas = $_POST['weeksanddayas'];
            
        //     // print_r($meter_no) ;
        //     // print_r($weeksanddayas);
        //     // die();
            
            
        //     foreach($meter_no as $key => $value){
            
        //     $meter_no = $meter_no[$key];
        //     $meter_type = $meter_type[$key];
        //     $reading_at =$reading_at[$key];
        //     $reading_rate =$reading_rate[$key];
        //     $duedate =$duedate[$key];
        //     $billing_type =$billing_type[$key];
        //     $weeksanddayas = $weeksanddayas[$key];
            
        //     if($weeksanddayas){
        //     $implode =  implode(",",$weeksanddayas);
        //     echo $implode;
        //     die();
        //     }
                
        //     $sql = "INSERT INTO tbl_contract_meter (contract_id,meter_no,meter_type,reading_at,meter_rate,due_date,billing_type,billing_option)
        //     VALUES ('$meter_no_get', '$meter_from','$meter_to','$remarks','$meter_rate','$billing','$implode')";
        //     $result = mysql_query($sql) or die(mysql_error());
        //         // echo $meter_type[$key];
        //         //  die();
        //     }








            ?>
			
					
			<section class="content contractnewclass gj_pay_div_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract - Meter Reading';?>
				    			<!--<button class="pull-right">Save</button>-->
	
				    		</h4>
							<div class="box box-info">
								<div class="insiderows puzlankz" id="insiderowspaymentinsertdiv">

									<div class="gj_payment_tits takaoiplilz">

										<div class="gj_col_div form-group">
						            		Meter no 
						        		</div>

						        		 <div class="gj_col_div form-group">
						            	   Meter Type
						        		</div>

						        		 <div class="gj_col_div form-group">
						            		Reading start unit
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Meter Rate in $
						        		</div> 


						        		<div class="gj_col_div form-group">
						                 	Due Date
						        		</div>
						        		<div class="gj_col_div form-group">
						            		Billing Type
						        		</div>
						        		
						        		<div class="gj_col_div form-group">
						            			Billing Option
						        		</div>

					        		</div>
									
					        		 <?php
                                
                                    
                                    $complex = $orows['name'];  
                                    $devison = $orows['floor_no'];  
                                    $unit = $orows['unit_no'];
                                    
                                    
                                    
                                   // $tbl_contract_meter = mysql_query("SELECT * tbl_contract_meter where")
                                    
                                    //$query = mysql_query("SELECT * FROM meter_setting LEFT JOIN tbl_contract_meter ON meter_setting.meter_no = tbl_contract_meter.no WHERE complex = '$complex' and sub_divsion = '$devison' and unit_number = '$unit'");
                                    $query = mysql_query("SELECT * FROM meter_setting LEFT JOIN tbl_contract_meter ON meter_setting.meter_no = tbl_contract_meter.no WHERE complex = '$complex' and sub_divsion = '$devison' and unit_number = '$unit'");
                                   //die(json_encode(mysqli_fetch_all($query)));
                                                  //$row = [];
                                                  while($row = mysql_fetch_array($query)){
                                                     // die(json_encode($row));
                                                  //unset($row['id']);
                                                
                                                 
                                                 
                                                  
                                                  
                                                  //$array = array_keys($row);
                                                  
                                            
                                                  
                                                  $meter_no =  $row['meter_no'];
                                                  $id =  $row['id'];
                                                  $meter_type = $row['meter_type'];
                                                  
                                                  
                                                //   $query = mysql_query("SELECT meter_no FROM tbl_contract_meter WHERE meter_no = '$meter_no'"); 
                                                //   $value = mysql_fetch_object($result);
                                                //   print_r($value);
                                                  //die();
                                                  
                                                  
						        		
        						        	
						        	
                                                  
                                                  
                                    
                                                
                                    
                                    
                                    ?>

									<div id="devondzqkl<?php echo $meter_no; ?>" class="rowsformeter devondzqkl">
									
										<div class="gj_col_div form-group">
											<!--<span class="floatinputcheck">-->
											<input  id="meters_no" type="hidden" value="<?php echo $meter_no; ?>">
											 <input type="text" placeholder="Enter Meter no" name="meter_no[]" class="meter_no" value="<?php echo $meter_no; ?>">	
												
											<!--</span>-->
						            		
										


						        		</div>

						        		  <div class="gj_col_div form-group">
						            		<input type="text" placeholder="Meter Type" name="meter_type[]" class="meter_type" value="<?php echo $meter_type; ?>">
						        		</div>
						        		
						        	


						        		 <div class="gj_col_div form-group">
						            		<input type="text" placeholder="Reading Starting at" name="reading_at[]" class="reading_at" value="<?php echo $row['reading_at'] ?>">
						        		</div>

						        		<div class="gj_col_div form-group">
						            		<input type="text" name="reading_rate[]" placeholder="$ Reading rate" class="reading_rate" value="<?php echo $row['meter_rate'] ?>">
						        		</div>

						        		<div class="gj_col_div form-group">
						            		<input type="date" name="duedate[]" placeholder="" class="duedate" value="<?php  echo date("Y-m-d"); ?>">
						        		</div>

						        		<div class="gj_col_div form-group">
						            		<select onchange="billcxy(this.value,<?php echo $row['meter_no'] ?>)" id="billing_type2" name="billing_type[]" class="billing_type">
						            			<option value="">
						            			 Billing Types
						            			</option>
						            			<option value="daily" <?php  if($row['billing_type'] == 'daily') echo 'selected'   ?> >
						            				Daily
						            			</option>
						            			<option value="weekly" <?php  if($row['billing_type'] == 'weekly') echo 'selected'   ?>>
						            		    	Weekly
						            			</option>

						            			<option value="monthly" <?php  if($row['billing_type'] == 'monthly') echo 'selected'   ?>>
						            				Monthly
						            			</option>

						            		</select>

						        		</div>
                                       
                                       
						        		<div id="billings_<?php echo $row['meter_no'] ?>" class="gj_col_div form-group">
                                             <select name="types[]" class="form-control">
                                                 
                                                <option value="">Select </option>
                                                
                                                <optgroup id="weeks_<?php echo $row['meter_no'] ?>" label="Weeks">  
                                            
                                                <option value="monday" <?php  if($row['billing_option'] == 'monday') echo 'selected'   ?>>Monday </option>
                                                <option value="tueday" <?php  if($row['billing_option'] == 'tueday') echo 'selected'   ?>>Tuesday </option>
                                                <option value="wednesday" <?php  if($row['billing_option'] == 'wednesday') echo 'selected'   ?> >Wednesday </option>
                                                <option value="thursday" <?php  if($row['billing_option'] == 'thursday') echo 'selected'   ?>>Thursday </option>
                                                <option value="friday" <?php  if($row['billing_option'] == 'friday') echo 'selected'   ?>>Firday </option>
                                                <option value="saturday" <?php  if($row['billing_option'] == 'saturday') echo 'selected'   ?>>Saturday </option>
                                                <option value="sunday" <?php  if($row['billing_option'] == 'sunday') echo 'selected'   ?>>Sunday </option>
                                                </optgroup>
                                                
                                                <optgroup id="month_<?php echo $row['meter_no'] ?>" label="Days">
                                                <?php for ($x = 1; $x <= 30; $x++) { ?>
                                                <option value="<?php echo $x;  ?>"  <?php  if($row['billing_option'] == $x) echo 'selected'   ?>><?php echo $x;  ?></option>
                                                <?php } ?>
                                                </optgroup>  
                                             </select>
                                             
						        		</div>
						        		
						        			<!--<div class="gj_col_div form-group">-->
						        			<!--     <input  type="text" placeholder="Enter Types" name="types[]" value="">	-->
						        			<!--     </div>-->
						        		
						        		
						        		
						        		<div class="gj_col_div form-group">
						            		<!--<a onclick="meters_data('<?php echo $meter_no; ?>')" class="btn btn-danger">Delete </a>-->
						            		<a onclick="meters_data(<?php echo $meter_no; ?>)" class="btn btn-danger">Delete </a>
						        		</div>
						        		
						        		
					        		</div>


					        	<?php 
					        	
					        	
					        
					        	
					        	
					        	} ?>
					        		


				        		</div>




							</div>
						</div>
						
					</div>
				
				</section>
				
					
				
				
				
				
				
				

				
				<style>
				.gj_unit_history_sec .gw-uh-count{display:inline-block;margin-left:8px;padding:2px 10px;border-radius:12px;background:rgba(255,255,255,.18);font-size:11.5px;font-weight:600;vertical-align:middle}
				.gw-uh-box{padding:0!important;overflow:hidden;margin-bottom:0!important}
				.gw-uh-table{margin:0!important;font-size:13px}
				.gj_unit_history_sec .box .gw-uh-table thead tr th,.gw-uh-table thead th{background:#f1f5f9!important;color:#334155!important;font-size:11.5px!important;font-weight:600;text-transform:uppercase;letter-spacing:.4px;padding:10px 14px!important;border-bottom:1px solid #e2e8f0!important;white-space:nowrap}
				.gw-uh-table td{padding:10px 14px!important;border-top:1px solid #eef1f5!important;vertical-align:middle!important;color:#334155}
				.gw-uh-table tbody tr:hover td{background:#f8fafc}
				.gw-uh-table tr.is-active td{background:#f0fdf4}
				.gw-uh-badge{display:inline-block;padding:3px 10px;border-radius:12px;font-size:11.5px;font-weight:600}
				.gw-uh-badge.on{background:#dcfce7;color:#166534}.gw-uh-badge.off{background:#f1f5f9;color:#475569}
				.gw-uh-empty{text-align:center;color:#64748b;padding:28px 14px!important;background:#fff!important}
				.gw-uh-empty i{display:block;font-size:24px;color:#94a3b8;margin-bottom:8px}
				/* Unit Details (2026-12-14) */
				.gw-ud .insiderows{display:flex;flex-wrap:wrap;padding:6px 10px 10px!important}
				.gw-ud .insiderows>.form-group{border:0!important;margin-bottom:16px!important;padding-top:0!important;padding-bottom:0!important;font-size:13.5px;color:#1e293b;font-weight:500;min-height:0!important}
				.gw-ud .insiderows>.form-group>label:first-child{display:block!important;width:auto!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.5px;color:#64748b!important;font-weight:600!important;margin:0 0 5px!important}
				.gw-ud .insiderows>.form-group a{color:#1e3c63;font-weight:600}
				.gw-ud .insiderows>.form-group a:hover{text-decoration:underline}
				.gw-ud .insiderows>.form-group .form-control{height:38px;border:1px solid #cbd5e1;border-radius:6px;box-shadow:none;font-size:13px}
				.gw-ud .insiderows>.form-group .form-control:focus{border-color:#1e3c63;box-shadow:0 0 0 3px rgba(30,60,99,.12)}
				.gw-ud .insiderows>.form-group .form-control[disabled]{background:#f1f5f9;color:#334155}
				.gw-ud .contract-service-days label:not(:first-child){font-weight:500;color:#334155;text-transform:none;font-size:13px;margin-right:14px!important}
				.gw-ud .gw-ud-group{flex:0 0 100%;margin:6px 0 14px;padding:0 0 8px;border-bottom:1px solid #e2e8f0;color:#1e3c63;font-size:12.5px;font-weight:700;text-transform:uppercase;letter-spacing:.6px}
				.gw-ud .gw-ud-group i{margin-right:6px;color:#64748b}
				.gw-ud .gw-ud-group:first-child{margin-top:4px}
				.gw-ud .gw-ud-hint{display:block;margin-top:6px;color:#64748b;font-size:11.5px;font-weight:400}
				.gw-ud .gw-ud-hint i{margin-right:4px}
				.gw-ud .gw-ud-edit{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.55)!important;color:#fff!important;border-radius:6px!important;padding:5px 12px!important;font-size:12.5px!important;font-weight:600;line-height:1.4}
				.gw-ud .gw-ud-edit:hover,.gw-ud .gw-ud-edit:focus{background:#fff!important;color:#1e3c63!important}
				/* Same field design as Unit Details for every section of the form (2026-12-14) */
				#gatewayContractEditForm .insiderows.gw-grid{display:flex;flex-wrap:wrap;padding:6px 10px 10px!important}
				#gatewayContractEditForm .insiderows>.form-group{border:0!important;margin-bottom:16px!important;padding-top:0!important;padding-bottom:0!important;font-size:13.5px;color:#1e293b;font-weight:500;min-height:0!important}
				#gatewayContractEditForm .insiderows>.form-group>label:first-child{display:block!important;width:auto!important;float:none!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.5px;color:#64748b!important;font-weight:600!important;margin:0 0 5px!important;padding:0!important}
				#gatewayContractEditForm .insiderows>.form-group a{color:#1e3c63;font-weight:600}
				#gatewayContractEditForm .insiderows>.form-group>select,
				#gatewayContractEditForm .insiderows>.form-group>textarea,
				#gatewayContractEditForm .insiderows>.form-group>input[type=text],
				#gatewayContractEditForm .insiderows>.form-group>input[type=number],
				#gatewayContractEditForm .insiderows>.form-group>input[type=date],
				#gatewayContractEditForm .insiderows>.form-group>input[type=email],
				#gatewayContractEditForm .insiderows>.form-group>input[type=tel],
				#gatewayContractEditForm .insiderows>.form-group .form-control{display:block;width:100%;min-height:38px;border:1px solid #cbd5e1!important;border-radius:6px!important;box-shadow:none!important;font-size:13px;padding:6px 10px;background-color:#fff;color:#1e293b}
				#gatewayContractEditForm .insiderows>.form-group>textarea{min-height:76px}
				#gatewayContractEditForm .insiderows>.form-group select:focus,
				#gatewayContractEditForm .insiderows>.form-group textarea:focus,
				#gatewayContractEditForm .insiderows>.form-group input:focus{border-color:#1e3c63!important;box-shadow:0 0 0 3px rgba(30,60,99,.12)!important;outline:none}
				#gatewayContractEditForm .insiderows>.form-group [disabled],#gatewayContractEditForm .insiderows>.form-group [readonly]{background-color:#f1f5f9!important;color:#334155}
				#gatewayContractEditForm .insiderows>.form-group input[type=radio],#gatewayContractEditForm .insiderows>.form-group input[type=checkbox]{accent-color:#1e3c63}
				/* Notification fields */
				#gatewayContractEditForm .gj_notif_sec .row>[class*=col-]>label:first-child,
				#gatewayContractEditForm .gj_notif_sec .form-group>label:first-child{display:block!important;float:none!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.5px;color:#64748b!important;font-weight:600!important;margin:0 0 5px!important}
				#gatewayContractEditForm .gj_notif_sec .row>[class*=col-]>select,
				#gatewayContractEditForm .gj_notif_sec .row>[class*=col-]>input[type=text],
				#gatewayContractEditForm .gj_notif_sec textarea{display:block;width:100%!important;min-height:38px;border:1px solid #cbd5e1!important;border-radius:6px!important;box-shadow:none!important;font-size:13px;padding:6px 10px;background-color:#fff}
				#gatewayContractEditForm .gj_notif_sec .row>[class*=col-]{margin-bottom:14px}
				/* Section header buttons (ADD / Delete / Download Receipt) */
				#gatewayContractEditForm .box-title button,#gatewayContractEditForm .box-title a>button{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.55)!important;color:#fff!important;border-radius:6px!important;padding:5px 12px!important;margin-left:6px!important;font-size:12.5px!important;font-weight:600!important;line-height:1.4!important;text-transform:none;box-shadow:none!important}
				#gatewayContractEditForm .box-title button:hover,#gatewayContractEditForm .box-title button:focus{background:#fff!important;color:#1e3c63!important}
				#gatewayContractEditForm .box-title button.delete-row:hover,#gatewayContractEditForm .box-title button[id*=dele]:hover{background:#fee2e2!important;color:#b91c1c!important;border-color:#fecaca!important}
				/* Generate bar */
				.gw-form-actions{padding:0 0 24px!important}
				.gw-form-actions-inner{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:14px 18px;box-shadow:0 2px 8px rgba(15,23,42,.05)}
				.gw-form-actions-note{color:#64748b;font-size:13px}
				.gw-form-actions-note i{color:#1e3c63;margin-right:5px}
				.gw-form-actions .gw-generate-btn,#contractgenview.gw-generate-btn{display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:8px;height:42px!important;min-height:0!important;padding:0 22px!important;margin:0!important;line-height:1!important;vertical-align:middle!important;float:none!important;background:#16a34a!important;border:0!important;color:#fff!important;border-radius:8px!important;font-size:14px!important;font-weight:600!important;letter-spacing:.2px;box-shadow:0 4px 12px rgba(22,163,74,.28)!important;transition:background .15s,transform .15s}
				.gw-form-actions .gw-generate-btn i{margin:0!important;font-size:15px;line-height:1}
				.gw-form-actions .gw-generate-btn:hover,.gw-form-actions .gw-generate-btn:focus{background:#15803d!important;color:#fff;outline:none;transform:translateY(-1px)}
				</style>
				<script>
				(function () {
					var form = document.getElementById('gatewayContractEditForm');
					if (!form) return;
					[].forEach.call(form.querySelectorAll('.insiderows'), function (rows) {
						var simple = true;
						[].forEach.call(rows.children, function (child) {
							var tag = child.tagName;
							if (tag === 'SCRIPT' || tag === 'STYLE' || (tag === 'INPUT' && child.type === 'hidden')) return;
							if (!/\bform-group\b|\bgw-ud-group\b/.test(child.className) || child.querySelector('table')) simple = false;
						});
						if (simple) rows.classList.add('gw-grid');
					});
					// Field labels: drop the trailing " :" (kept before a required-field star).
					[].forEach.call(form.querySelectorAll('.insiderows > .form-group > label:first-child, .gj_notif_sec .row > [class*=col-] > label:first-child'), function (label) {
						[].forEach.call(label.childNodes, function (node) {
							if (node.nodeType === 3) node.nodeValue = node.nodeValue.replace(/\s*:\s*$/, '');
						});
					});
				}());
				</script>
				<style>
/* Edit Contract - PMS layout (2026-12-15). Same colours; layout and spacing only. */
#gatewayContractEditForm section.contractnewclass,#gatewayContractEditForm .gw-ud>.contractnewclass,#gatewayContractEditForm #gaAutoInvoice{border:1px solid #e3e8f0!important;border-radius:10px!important;box-shadow:0 1px 2px rgba(16,24,40,.04),0 2px 6px rgba(16,24,40,.05)!important;margin-bottom:16px!important;scroll-margin-top:140px}
#gatewayContractEditForm .gw-ud>.contractnewclass h4.box-title,#gatewayContractEditForm section.contractnewclass h4.box-title{padding:11px 16px!important;font-size:15px!important;line-height:30px!important;letter-spacing:.2px;margin:0!important}
#gatewayContractEditForm section.contractnewclass h4.box-title button{margin-top:1px!important}
.gw-sec-ico{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.14);margin-right:10px;font-size:14px;vertical-align:top}
.gw-sec-ico i{line-height:1!important;margin:0!important;display:block}
#gatewayContractEditForm section.contractnewclass .box.box-info{margin-bottom:0!important;padding:14px 6px 2px!important}
#gatewayContractEditForm section.contractnewclass .box.box-info.gw-uh-box{padding:0!important}
/* list headers (Other Charges, Extras, Meter Reading ...) */
#gatewayContractEditForm .gw-list-head{display:flex;flex-wrap:wrap;width:100%;margin:-14px -6px 8px!important;padding:0 6px;background:#f1f5f9;border-bottom:1px solid #e2e8f0;width:calc(100% + 12px)}
#gatewayContractEditForm .gw-list-head>*{padding-top:10px!important;padding-bottom:10px!important;margin:0!important;font-size:11px!important;font-weight:600!important;text-transform:uppercase;letter-spacing:.5px;color:#475569!important;border:0!important;min-height:0!important}
#gatewayContractEditForm .gw-empty-note{display:none;clear:both;margin:4px 10px 14px;padding:16px;border:1px dashed #cbd5e1;border-radius:8px;text-align:center;color:#64748b;font-size:13px;background:#fafbfc}
#gatewayContractEditForm .gw-empty-note i{margin-right:6px;color:#94a3b8}
#gatewayContractEditForm .gw-empty-note.on{display:block}
/* radios */
#gatewayContractEditForm input[type=radio]{accent-color:#364978;width:16px!important;height:16px!important;margin:0!important;position:static!important;cursor:pointer;flex:0 0 auto}
#gatewayContractEditForm .gj_want_close_radio,#gatewayContractEditForm .gj_con_exten_span{display:inline-flex!important;align-items:center;gap:8px;margin:0 8px 6px 0!important;padding:7px 14px 7px 11px!important;border:1px solid #cbd5e1;border-radius:8px;background:#fff;font-size:13px;font-weight:600;color:#334155;cursor:pointer;line-height:1.2;float:none!important;width:auto!important;transition:border-color .15s,background .15s}
#gatewayContractEditForm .gj_want_close_radio:hover,#gatewayContractEditForm .gj_con_exten_span:hover{border-color:#364978}
#gatewayContractEditForm .gj_want_close_radio.is-on,#gatewayContractEditForm .gj_con_exten_span.is-on{border-color:#364978;background:#eef2f9;color:#364978}
#gatewayContractEditForm .gj_want_close_radio:first-child{margin-left:10px!important}
#gatewayContractEditForm .gj_con_exten_div{display:flex;flex-wrap:wrap;margin:6px 0 12px!important;padding:0!important}
#gatewayContractEditForm .gj_con_ext_isdue{display:inline-block;margin:0 0 10px;padding:5px 12px;border-radius:6px;background:#f1f5f9;color:#334155;font-weight:600;font-size:12.5px}
#gatewayContractEditForm .gj_want_close{font-size:13.5px;color:#334155;margin:4px 0 10px}
/* nested sub-section header (Variable Utility Service) */
#gatewayContractEditForm h4.newclassforutilheadr{background:#eef2f9!important;color:#364978!important;font-size:13.5px!important;padding:9px 16px!important;margin:12px -6px 0!important;border-radius:0!important;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;line-height:28px}
#gatewayContractEditForm h4.newclassforutilheadr button{background:#fff!important;color:#364978!important;border:1px solid #cbd5e1!important}
#gatewayContractEditForm .gw-ud>.contractnewclass{margin-right:15px}
/* AdminLTE .wrapper is overflow:hidden, which disables sticky; clip keeps the same clipping without that side effect. */
.wrapper{overflow:clip!important}
/* section navigation */
.gw-sec-nav{position:sticky;z-index:30;display:flex;gap:6px;overflow-x:auto;scrollbar-width:thin;margin:0 0 16px;padding:8px 10px;background:#fff;border:1px solid #e3e8f0;border-radius:10px;box-shadow:0 2px 8px rgba(16,24,40,.06)}
.gw-sec-nav a{flex:0 0 auto;display:inline-flex;align-items:center;gap:6px;padding:6px 11px;border-radius:7px;font-size:12.5px;font-weight:600;color:#475569;text-decoration:none!important;white-space:nowrap;border:1px solid transparent}
.gw-sec-nav a i{color:#94a3b8}
.gw-sec-nav a:hover{background:#f1f5f9;color:#364978}
.gw-sec-nav a.on{background:#364978;color:#fff}.gw-sec-nav a.on i{color:#fff}
/* Auto Invoice: same card language as the other sections */
#gatewayContractEditForm #gaAutoInvoice{font-family:inherit;padding:0!important;margin-top:0!important;background:#fff;overflow:hidden}
#gaAutoInvoice .ga-auto-header{background:#364978;border-radius:0;margin:0;padding:11px 16px;gap:18px;min-height:52px}
#gaAutoInvoice .ga-auto-header h3{font-size:15px;line-height:30px;padding-right:18px;font-family:inherit}
#gaAutoInvoice .ga-auto-header h3 i{display:inline-block;width:30px;height:30px;line-height:30px;text-align:center;border-radius:8px;background:rgba(255,255,255,.14);margin-right:10px;font-size:14px;vertical-align:top}
#gaAutoInvoice .ga-enable{font-size:13px;font-weight:600!important}
#gaAutoInvoice .ga-header-actions{gap:6px}
#gaAutoInvoice .ga-header-actions .ga-button{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.55)!important;padding:5px 12px!important;font-size:12.5px!important;font-weight:600;border-radius:6px!important}
#gaAutoInvoice .ga-header-actions .ga-button:hover{background:#fff!important;color:#364978!important}
#gaAutoInvoice .ga-header-actions .ga-danger:hover{background:#fee2e2!important;color:#b91c1c!important;border-color:#fecaca!important}
#gaAutoInvoice #gaInvoiceGroups{padding:14px 14px 2px}
#gaAutoInvoice .ga-invoice-group{border-color:#e3e8f0;box-shadow:none}
#gaAutoInvoice .ga-group-fields>label,#gaAutoInvoice .ga-summary>label{font-size:11px!important;text-transform:uppercase;letter-spacing:.5px;color:#64748b!important;font-weight:600!important;line-height:1.4}
#gaAutoInvoice input:not([type=checkbox]),#gaAutoInvoice select,#gaAutoInvoice textarea{text-transform:none;letter-spacing:0;font-size:13px!important;color:#1e293b;border-color:#cbd5e1!important}
#gaAutoInvoice .ga-items-heading{background:#f1f5f9}
#gaAutoInvoice .ga-items-heading h4{font-size:13.5px;color:#1e293b}
#gaAutoInvoice .ga-items-table th{background:#f8fafc;font-size:11px;text-transform:uppercase;letter-spacing:.4px;color:#475569}
#gaAutoInvoice .ga-summary{margin:0 14px 14px;background:#f8fafc;border-color:#e3e8f0;padding:16px;gap:18px}
#gaAutoInvoice .ga-summary input{font-weight:700!important;font-size:14px!important}
#gaAutoInvoice>.box{margin:0!important;border:0!important;border-top:1px solid #e3e8f0!important;border-radius:0!important;box-shadow:none!important}
#gaAutoInvoice>.box .box-header{padding:12px 16px 4px}
#gaAutoInvoice>.box .box-title{font-size:13.5px;font-weight:700;color:#1e293b}
#gaAutoInvoice>.box .box-body{padding:4px 16px 16px}
#gaAutoInvoice>.box table{margin:0;border:1px solid #e3e8f0}
#gaAutoInvoice>.box th{background:#f8fafc!important;color:#475569!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.4px;font-weight:600!important;border-color:#e3e8f0!important;padding:9px 12px!important}
#gaAutoInvoice>.box td{font-size:13px;color:#1e293b;border-color:#eef1f5!important;padding:9px 12px!important;vertical-align:middle!important}
/* Generate Contract review popup: Auto Invoice preview */
.gw-ai-preview{clear:both;padding:8px 12px}
.gw-ai-group{margin-bottom:14px}
.gw-ai-group h5{font-weight:700;margin:4px 0 8px;color:#1e2d5a}
.gw-ai-summary{display:flex;flex-wrap:wrap;gap:6px 18px;margin-bottom:8px;font-size:13px}
.gw-ai-cap{font-weight:600;margin:8px 0 4px;font-size:12px;text-transform:uppercase;color:#475569}
.gw-ai-preview table{width:100%;margin-bottom:6px;font-size:12px}
.gw-ai-preview th{background:#f1f5f9}
.gw-ai-off{color:#b45309;font-size:13px}
/* sticky action bar */
#gatewayContractEditForm ~ .gw-form-actions,.gw-form-actions{position:sticky;bottom:0;z-index:25;padding:8px 0 14px!important;background:linear-gradient(rgba(247,247,247,0),#f7f7f7 35%)}
</style>
<script>
(function () {
	var form = document.getElementById('gatewayContractEditForm');
	if (!form) return;
	var icons = {'contract plan details':'file-text-o','unit details':'building-o','general information':'info-circle','contract unit history':'history','message and remarks':'comments-o','deposit history':'money','other charges':'list','variable utility service':'bolt','ocrm':'users','manage parking':'car','room occupants':'user','contract items (extras)':'cubes','contract clause':'gavel','witness':'pencil-square-o','close contract':'lock','contract extension':'refresh','notification':'bell-o','contract - meter reading':'tachometer','auto invoice':'file-text-o'};
	function titleOf(h) { var t = ''; [].forEach.call(h.childNodes, function (n) { if (n.nodeType === 3) t += n.nodeValue; }); return t.replace(/\s+/g, ' ').trim(); }
	var sections = [];
	[].forEach.call(form.querySelectorAll('section'), function (sec, i) {
		if (sec.id !== 'gaAutoInvoice' && !sec.querySelector(':scope > .row > .insidecolstyle > h4.box-title, :scope h4.box-title')) return;
		if (sec.parentNode.closest && sec.parentNode.closest('section')) return;
		var h = sec.id === 'gaAutoInvoice' ? sec.querySelector('.ga-auto-header h3') : sec.querySelector('h4.box-title');
		if (!h) return;
		var title = sec.id === 'gaAutoInvoice' ? 'Auto Invoice' : titleOf(h);
		if (!title) return;
		var icon = icons[title.toLowerCase()] || 'file-o';
		if (sec.id !== 'gaAutoInvoice' && !h.querySelector('.gw-sec-ico')) { var s = document.createElement('span'); s.className = 'gw-sec-ico'; s.innerHTML = '<i class="fa fa-' + icon + '"></i>'; h.insertBefore(s, h.firstChild); }
		if (!sec.id) sec.id = 'gw-sec-' + i;
		sections.push({el: sec, title: title, icon: icon});
		var box = sec.querySelector('.box.box-info');
		if (!box || sec.id === 'gaAutoInvoice') return;
		// List header rows: plain text columns, no fields.
		var head = null;
		[].forEach.call(box.querySelectorAll('.insiderows > div, .insiderows > .row'), function (d) {
			if (d.querySelector('input,select,textarea,button,table,img,label,h4') ) return;
			var cols = [].filter.call(d.children, function (c) { return /\bform-group\b|\bcol-/.test(c.className); });
			if (cols.length >= 2 && d.textContent.replace(/\s+/g, ' ').trim().length < 200) { d.classList.add('gw-list-head'); head = head || d; }
		});
		// Drop the stray "/" text between Yes / No choices.
		[].forEach.call(sec.querySelectorAll('.gj_want_close_radio'), function (p) { var n = p.nextSibling; if (n && n.nodeType === 3 && n.nodeValue.trim() === '/') n.nodeValue = ' '; });
		// Empty-state for list sections (header buttons or list header).
		if ((head || h.querySelector('button')) && !box.querySelector('h4')) {
			var note = document.createElement('div'); note.className = 'gw-empty-note'; note.innerHTML = '<i class="fa fa-inbox"></i>No records yet.';
			box.appendChild(note);
			var check = function () { note.classList.toggle('on', !box.querySelector('input:not([type=hidden]),select,textarea,table,img')); };
			check();
			if (window.MutationObserver) new MutationObserver(check).observe(box, {childList: true, subtree: true});
		}
	});
	// Choice pills: click anywhere on the pill selects its radio; highlight the checked one.
	var pills = form.querySelectorAll('.gj_want_close_radio, .gj_con_exten_span');
	function paint() { [].forEach.call(pills, function (p) { var r = p.querySelector('input[type=radio]'); p.classList.toggle('is-on', !!(r && r.checked)); }); }
	[].forEach.call(pills, function (p) { p.addEventListener('click', function (e) { var r = p.querySelector('input[type=radio]'); if (r && e.target !== r && !r.checked) r.click(); setTimeout(paint, 0); }); });
	form.addEventListener('change', function (e) { if (e.target && e.target.type === 'radio') paint(); });
	paint();
	if (sections.length < 3) return;
	var nav = document.createElement('nav'); nav.className = 'gw-sec-nav'; nav.setAttribute('aria-label', 'Contract sections');
	sections.forEach(function (s) { var a = document.createElement('a'); a.href = '#' + s.el.id; a.innerHTML = '<i class="fa fa-' + s.icon + '"></i>' + s.title; s.link = a; nav.appendChild(a); });
	form.insertBefore(nav, form.querySelector('section') || form.firstChild);
	var hdr = document.querySelector('.main-header'), top = 0;
	if (hdr && /fixed|sticky/.test(getComputedStyle(hdr).position)) top = hdr.offsetHeight;
	nav.style.top = (top + 6) + 'px';
	nav.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('a') : null; if (!a) return;
		var el = document.getElementById(a.getAttribute('href').slice(1)); if (!el) return;
		e.preventDefault();
		window.scrollTo({top: el.getBoundingClientRect().top + window.pageYOffset - top - nav.offsetHeight - 20, behavior: 'smooth'});
	});
	var current = null;
	function spy() {
		var y = top + nav.offsetHeight + 40, on = sections[0];
		sections.forEach(function (s) { if (s.el.getBoundingClientRect().top <= y) on = s; });
		if (on !== current) { if (current) current.link.classList.remove('on'); on.link.classList.add('on'); current = on; var l = on.link; if (l.offsetLeft < nav.scrollLeft || l.offsetLeft + l.offsetWidth > nav.scrollLeft + nav.clientWidth) nav.scrollLeft = l.offsetLeft - 20; }
	}
	window.addEventListener('scroll', spy, {passive: true}); spy();
}());
</script>

				<section class="gw-form-actions" style="float:none;">
					<input style="display:none" type="submit" value="submit"  name="submitcontract" id="generatecntrct" class="pull-right">
					<div class="gw-form-actions-inner">
						<span class="gw-form-actions-note"><i class="fa fa-info-circle"></i> Check the contract details above, then click Generate to review and save the contract.</span>
						<button type="button" id="contractgenview" class="gw-generate-btn"><i class="fa fa-check-circle"></i> Generate Contract</button>
					</div>
				</section>

				</form>

			</div>









		













<style type="text/css">

	.floatinputselectmargin {
    float: left;
    margin-left: -23px;
    width: 80% !important;
}
	
	.textforsameline label{
	
	position: relative;
	top: 9px;
}
.textforsameline input{
	width: 18px;
	text-align: center;
	float: left;
	padding-right: 10px;
	margin: -6px 5px 10px 0px;
}
.rowsforpaymentmanagement{
	float:left;
}
.rowsformeter{
    float:left;
}

.classforviewreadings{
    float:left;
}

.filecont {

    margin-top: 13px;

}
.filecont a i {

    font-size: 33px;
    margin-right: 11px;

}
.box-title.newclassforutilheadr {
    clear: both;
}
.insiderowsnotfixed {

    width: 100%;
    float: left;

}
.noteclassf{
    width: 100%;
    float: left;
    text-align: right;
    padding: 3px 15px;
    color: #8e8e8e;
}
</style>



<script> 

function billcxy(id,cla){
    var data = id;
    //alert(data)
    if(data == 'daily'){
     $(document).ready(function(){  
       $('#billings_'+cla).hide();  
     });
    }
    
    if(data == 'weekly'){
        //alert(data)
        $(document).ready(function(){  
        $('#billings_'+cla).show();  
        $('#month_'+cla).hide();  
        $('#weeks_'+cla).show();  
     });
    }
    
    if(data == 'monthly'){
        $(document).ready(function(){  
        $('#billings_'+cla).show(); 
        $('#weeks_'+cla).hide();  
        $('#month_'+cla).show();  
        
     });
    }
   // alert(cla)
}


// document.getElementById('billing_type2').onchange = function() {
//     alert(this.value);
//     var type = this.value;
//     //document.getElementById("sdsdsd").innerHTML = "<option>sdsdsdsdd</option><option>sdsdsdsdd</option><option>sdsdsdsdd</option><option>sdsdsdsdd</option>";

// }
//   $(document).ready(function(){
//      // $('#weeksd').hide();
//       $('#billing_type2').change(function(){
          
//       });
      
//   });

</script>

<script>


  function meters_data(id){
     // alert(id)
      $(document).ready(function(e){
          
    if (confirm('Are you sure ?')) {
       // alert('sdsdsd')
        $("#devondzqkl" + id ).remove();
        
    //  $.ajax({  
    //      type:"GET",  
    //      url:"delete.php?id="+id,  
    //      //url: '<?php echo WEB_URL."contract/delete.php"; ?>';
    //      //data:"fname="+fname+'&lname='+lname,  
    //      success: function(data){  
    //         //alert(data);  
    //         window.location.reload();
    //      }  
    //   });     
    console.log('ok');
    }else
    {
    console.log('cancel')
    }
          
          
      });   
  }





//   $("#remove_contract").click(function(){
      
//       var meters_no = $('#meters_no').val();
//       alert(meters_no)
//       $.ajax({  
//          type:"GET",  
//          url:"delete.php?id=",  
//          //url: '<?php echo WEB_URL."contract/delete.php"; ?>';
//          //data:"fname="+fname+'&lname='+lname,  
//          success: function(data){  
//             alert(data);  
//          }  
//       });   
      
      
      
//     //$("#devondzqkl").remove();
//   // alert('sdjs')
//   });
// });  
   
    
</script>


<script>
	function create_billing() {
    	$('.gj_billing_from').attr('type', 'text');
    	$('.gj_billing_to').attr('type', 'text');
    	$('.gj_b_active').val(2);
    	$('.gj_bill_sts').val('Close');

    	$('.gj_hdn_daily_rate').attr('disabled', true);
    	$('.gj_billing_remark').attr('readonly', true);
    	$('.gj_billing_active').prop('checked', false);
    	$('.gj_billing_active').attr('disabled', true);
    	$('.gj_billing_from').attr('readonly', true);
    	$('.gj_billing_to').attr('readonly', true);
    	$('.gj_billing_mcr').attr('readonly', true);

    	var html  = "";
       	html+='<div class="gj_mul_bill_cyc_div row"><div class="gj_mul_bill_del_chk col-md-1"><label>#</label><input type="checkbox" name="billcyclecheck[]" class="gj_billcyclecheck"><input type="hidden" name="billing_id[]" value="" ></div><div class="gj_mul_bill_daily_rate_chk col-md-1"><label>Daily Rate</label><input type="checkbox" name="hdn_daily_rate[]" class="gj_hdn_daily_rate"><input type="hidden" name="billing_daily_rate[]" value="2" class="gj_billing_daily_rate"></div><div class="gj_mul_billing_unit_no_div col-md-2"><label>Unit No</label><input class="gj_billing_unit_no"  type="text" name="billing_unit_no[]" readonly value="<?php echo $unit_details; ?>"></div><div class="gj_mul_billing_from_div col-md-2"><label>From</label><input class="gj_billing_from"  type="date" name="billing_from[]" min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>"></div><div class="gj_mul_billing_to_div col-md-2"><label>To</label><input class="gj_billing_to"  type="date" name="billing_to[]" value=""></div><div class="gj_mul_billing_mcr_div col-md-2"><label class="gj_rent_dm_label">Rent Per Month</label><input class="gj_billing_mcr"  type="text" name="billing_monthly_contract_rent[]" value=""></div><div class="gj_mul_billing_remark_div col-md-2"><label>Remarks</label><input class="gj_billing_remark"  type="text" name="billing_remark[]" value=""></div><div class="gj_mul_billing_active_div col-md-2"><label>Set as Active</label><input type="checkbox" checked name="billing_active[]" class="gj_billing_active"><input type="hidden" name="is_active[]" class="gj_b_active" value="1"></div><div class="gj_mul_billing_status_div col-md-2"><label>Status</label><input type="text" readonly name="bill_sts[]" class="gj_bill_sts" value="Open"></div></div>';
       
        $(".gj_mul_bill_cyc_sec").prepend(html);
    }

    $("#gj_createrow_billingcyc").click(function() { 
    	$.confirm({
            title: '',
            content: 'Do You Want Close the Existing Billing Cycle?',
            icon: 'fa fa-exclamation',
            theme: 'modern',
            closeIcon: true,
            animation: 'scale',
            type: 'purple',
            buttons: {
                Yes: function(){
                    create_billing();
                },No: function(){
                    
                }
            }
        });
    });


	$("#gj_deleterow_billingcyc").click(function() {
		var bl_row_count         = $(".gj_mul_bill_cyc_sec").find('input[name="billcyclecheck[]"]').length;
        var checked_bl_row_count = $('[name="billcyclecheck[]"]:checked').length;
 
        if(bl_row_count != checked_bl_row_count) {
            $(".gj_mul_bill_cyc_sec").find('input[name="billcyclecheck[]"]').each(function() {
                if($(this).is(":checked")) {
                	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_b_active').val() == 2) {
                    	$(this).closest(".gj_mul_bill_cyc_div").remove();
                	} 
                }
            });
        } else {
            alert("All rows can't be deleted");
        }
    });
</script>



<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->


<script>


	// The form's onSubmit calls validateMe(); field checks run in the Generate handler below.
	function validateMe() { return true; }

	/* Required-field check for the whole contract form, run before the preview opens and
	 * again on Update. Without it the browser silently blocks the save and shows its
	 * "Please select an item in the list" bubble behind the popup, naming no field. */
	var gwContractCheck = (function ($) {
		function text(s) { return $.trim(String(s || '').replace(/[*:]+\s*$/, '').replace(/\s+/g, ' ')); }
		function fieldName(el) {
			var $el = $(el), label = '';
			if (el.id) label = $('label[for="' + el.id + '"]').first().text();
			if (!label) label = $el.attr('aria-label') || '';
			if (!label && $el.closest('label').length) label = $el.closest('label').clone().children().remove().end().text();
			var $td = $el.closest('td');
			if (!label && $td.length) label = $td.closest('table').find('thead th').eq($td.prevAll('td').length).text();
			if (!label) label = $el.closest('.form-group, [class*="col-"]').find('label').first().text();
			if (!label) label = $el.attr('placeholder') || String(el.name || 'This field').replace(/[\[\]_]+/g, ' ');
			label = text(label);
			var $row = $el.closest('.ga-item-row');
			if ($row.length) label += ' (Auto Invoice, line item ' + ($row.index() + 1) + ')';
			else if ($el.closest('#gaAutoInvoice').length) label += ' (Auto Invoice)';
			else {
				var section = text($el.closest('section, .box').find('h3, h4, .box-title').first().text());
				if (section) label += ' (' + section + ')';
			}
			return label;
		}
		function firstInvalid() {
			var form = document.getElementById('gatewayContractEditForm');
			if (!form) return null;
			for (var i = 0; i < form.elements.length; i++) {
				var el = form.elements[i];
				if (el.willValidate && !el.checkValidity()) return el;
			}
			return null;
		}
		function notify(message) {
			var $box = $('#gwFormNotice');
			if (!$box.length) {
				$box = $('<div id="gwFormNotice" role="alert"><i class="fa fa-exclamation-circle"></i><span></span><button type="button" aria-label="Dismiss">&times;</button></div>').appendTo('body');
				$box.on('click', 'button', function () { $box.removeClass('show'); });
			}
			$box.find('span').text(message);
			$box.addClass('show');
			clearTimeout($box.data('timer'));
			$box.data('timer', setTimeout(function () { $box.removeClass('show'); }, 20000));
		}
		function show(el) {
			var $el = $(el), name = fieldName(el), message;
			if (el.validity.valueMissing) message = (el.tagName === 'SELECT' ? 'Please select ' : 'Please fill in ') + name + ' before saving.';
			else message = name + ': ' + el.validationMessage;
			$el.addClass('gw-field-error');
			$el.one('input change', function () { $el.removeClass('gw-field-error'); $('#gwFormNotice').removeClass('show'); });
			var target = $el.is(':visible') ? $el : $el.closest(':visible');
			$('html, body').animate({scrollTop: Math.max(0, target.offset().top - 140)}, 250, function () { if ($el.is(':visible')) el.focus({preventScroll: true}); });
			notify(message);
		}
		// Returns true when the form can be saved; otherwise closes the preview and points at the field.
		return function () {
			var el = firstInvalid();
			if (!el) return true;
			var $modal = $('#contractviewmodal');
			if ($modal.is(':visible')) { gwContractModal('hide', function () { show(el); }); }
			else show(el);
			return false;
		};
	})(jQuery);

	$(document).on('click', '#submitcontractform', function (event) {
		if (!gwContractCheck()) event.preventDefault();
	});

	/* Contract review popup open / close (2026-12-23). This page loads Bootstrap 3 (footer) and Bootstrap 5
	 * (parking QR popups); $.fn.modal ends up as either one, and Bootstrap 5 ignores data-dismiss, so the
	 * Close / x buttons sometimes did nothing. Always go through the same Bootstrap, with a forced fallback. */
	function gwContractModal(action, afterHide) {
		var el = document.getElementById('contractviewmodal');
		if (!el) return;
		var bs5 = window.bootstrap && window.bootstrap.Modal;
		if (action === 'show') {
			if (bs5) window.bootstrap.Modal.getOrCreateInstance(el, {backdrop: true, keyboard: true}).show();
			else $(el).modal('show');
			return;
		}
		var done = false, finish = function () {
			if (done) return; done = true;
			$(el).off('hidden.bs.modal', finish);
			// Clean up anything a half-finished hide left behind.
			if ($(el).is(':visible')) $(el).removeClass('in show').hide().attr('aria-hidden', 'true');
			if (!$('.modal:visible').length) { $('.modal-backdrop').remove(); $('body').removeClass('modal-open').css({overflow: '', paddingRight: ''}); }
			if (afterHide) afterHide();
		};
		$(el).one('hidden.bs.modal', finish);
		try {
			var inst = bs5 ? window.bootstrap.Modal.getInstance(el) : null;
			if (inst) inst.hide(); else $(el).modal('hide');
		} catch (e) {}
		setTimeout(finish, 450);
	}
	$(document).on('click', '#contractviewmodal .gw-cv-close', function (event) {
		event.preventDefault();
		gwContractModal('hide');
	});
	// Mark the static column-title rows of the popup's list sections (Utilities, OCRM, Room Occupants,
	// Meter Reading, Auto Invoice) so they line up with the rows filled in by the Generate Contract click.
	$(function () {
		var groups = [];
		$('#contractviewmodal').find('.col-xs-2,.col-xs-3,.col-xs-4,.gj_col_div').each(function () {
			var $c = $(this);
			if ($c.closest('[class*="classforview"]').length || $c.find('label,span,input,select,textarea,img,table').length) return;
			if (!$.trim($c.text())) return;
			var p = this.parentNode, g = null;
			for (var i = 0; i < groups.length; i++) if (groups[i].p === p) g = groups[i];
			if (!g) { g = {p: p, cols: []}; groups.push(g); }
			g.cols.push(this);
		});
		$.each(groups, function (_, g) {
			if (g.cols.length < 2) return;
			var $head, others = $(g.p).children().not(g.cols);
			if (!others.length) $head = $(g.p).addClass('gw-pv-head');
			else { $(g.cols).wrapAll('<div class="gw-pv-head"></div>'); $head = $(g.cols[0]).parent(); }
			$head.nextAll('[class*="classforview"]').first().addClass('gw-pv-empty');
		});
	});

	// For Adding and Deleting New Row start -----------------------------------------------------------
$(document).ready(function()
{




	$(document).off('click.gatewayContractEditPreview', '#contractgenview').on('click.gatewayContractEditPreview', '#contractgenview', function(event){
		room_rent_cal();

		event.preventDefault();
		var bco = 0;

		var bcun = 0;
		var bcfr = 0;
		var bcto = 0;
		var bcrt = 0;

		$("input:checkbox[class=gj_billing_active]:checked").each(function () {
			if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').val()) {
				bcun = 1;
			} else {
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').css('border','1px solid red');
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').focus();
			}

			if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val()) {
				bcfr = 1;
			} else {
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').css('border','1px solid red');
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').focus();
			}

			if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').val()) {
				bcto = 1;
			} else {
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').css('border','1px solid red');
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').focus();
			}

			if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').val()) {
				bcrt = 1;
			} else {
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').css('border','1px solid red');
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').focus();
			}
		});	

		// alert(bcun +'---'+ bcfr +'---'+ bcto +'---'+ bcrt);

		/*if(bcun == 0 || bcfr == 0 || bcto == 0 || bcrt == 0) {
			alert("Please fill the fields of Active Billing Cycle");
		} else */if($('[name=checkin]').val()==""){
			$('[name=checkin]').css('border','1px solid red');
			$('[name=checkin]').focus();
		}else if($('[name=checkout]').val()==""){
			$('[name=checkout]').css('border','1px solid red');
			$('[name=checkout]').focus();
		}else if(/^(rental|rent)$/i.test($('[name=contract_type]').val() || '') && $('[name=billing_cycle]').val()==""){
			$('[name=billing_cycle]').css('border','1px solid red');
			$('[name=billing_cycle]').focus();
		}else if($('[name=sale_or_rent_amount]').val()==""){
			$('[name=sale_or_rent_amount]').css('border','1px solid red');
			$('[name=sale_or_rent_amount]').focus();
		}/*else if($('[name=witnes_name]').val()==""){
			$('[name=witnes_name]').css('border','1px solid red');
			$('[name=witnes_name]').focus();
		}else if($('[name=witnes_tel]').val()==""){
			$('[name=witnes_tel]').css('border','1px solid red');
			$('[name=witnes_tel]').focus();
		}else if($('[name=witness_doc_detail]').val()==""){
			$('[name=witness_doc_detail]').css('border','1px solid red');
			$('[name=witness_doc_detail]').focus();
		}else if($('[name=witness_memo]').val()==""){
			$('[name=witness_memo]').css('border','1px solid red');
			$('[name=witness_memo]').focus();
		}*/else if($('[name=deposit_amount]').val()==""){
			$('[name=deposit_amount]').css('border','1px solid red');
			$('[name=deposit_amount]').focus();
		}else if($('[name=contract_date]').val()==""){
			$('[name=contract_date]').css('border','1px solid red');
			$('[name=contract_date]').focus();
		}else if($('[name=contract_place]').val()==""){
			$('[name=contract_place]').css('border','1px solid red');
			$('[name=contract_place]').focus();
		}else if($('[name=template]').val()==""){
			$('[name=template]').css('border','1px solid red');
			$('[name=template]').focus();
		}else if(!gwContractCheck()){
			return;
		}else{


			$("#fromdateid").html($('[name=checkin]').val());
			$("#todateid").html($('[name=checkout]').val());
			$("#bilingcycleid").html($('[name=billing_cycle] option:selected').text());
			$("#salorrentamountid").html($('[name=sale_or_rent_amount]').val());
			$("#depositamountid").html($('[name=deposit_amount]').val());
			$("#contractdateid").html($('[name=contract_date]').val());
			$("#contractplaceid").html($('[name=contract_place]').val());
			
			$("#Templatenameid").html($('[name=template] option:selected').text());
			var gwMl=$.trim($('[name=master_label]').val()||'');$('#masterlabelid').text(gwMl);$('#masterlabelwrap').toggle(gwMl!=='');
			

			var utilitytype='';
			var indexmeterr='';
			var amountperunit='';
			var payperiod='';
			var utilitycontent = '';

			$( ".rowsforutilitymanagement" ).each(function( index ) {

			  utilitytype=$(this).find('.floatinputselect option:selected').text();
			  indexmeterr =$(this).find('.indexmeterreadings').val();
			  amountperunit =$(this).find('.utilityamntperunit').val();
			  payperiod =$(this).find('.utilityperiod option:selected').text();
			  utilitycontent+='<div><div class="col-xs-3 form-group">'+utilitytype+'</div>';
			  utilitycontent+='<div class="col-xs-3 form-group">'+indexmeterr+'</div>';
			  utilitycontent+='<div class="col-xs-3 form-group">'+amountperunit+'</div>';
			  utilitycontent+='<div class="col-xs-3 form-group">'+payperiod+'</div></div>';
			});

			$('.classforviewutility').html(utilitycontent);

			var payment_issue_date='';
			var payname='';
			var payamount='';
			var payduedate='';
			var paystatus='';
			var paynote = '';
			var paymentcontent = '';
			$( ".rowsforpaymentmanagement" ).each(function( index ) {

			  payname=$(this).find('.payment_name').val();
			  payment_issue_date=$(this).find('.payment_issue_date').val();
			  payamount =$(this).find('.payment_amount').val();
			  payduedate =$(this).find('.payment_duedate').val();
			  paystatus =$(this).find('.paymentstatus option:selected').text();
			  paynote = $(this).find('.notesforpayment').val();
			  paymentcontent+='<div class=""><div class="gj_col_div form-group">installment</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payment_issue_date+'</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payname+'</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payduedate+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+payamount+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+paystatus+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+paynote+'</div></div>';
			});
            if ($('#gaAutoInvoice').length) {
                // Auto Invoice review (2026-12-23): plan summary, every invoice the plan creates with its
                // invoice date + due date (invoice date + Due Days), and the line items.
                $('#gwInstallmentPreviewHead').hide();
                var preview=$('<div class="gw-ai-preview">');
                var enabled=$('#gaAutoInvoice [name="enable_auto_invoice"]').prop('checked');
                function gwIsoPlus(iso,days){var m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(iso||'');if(!m)return '';var d=new Date(Date.UTC(+m[1],+m[2]-1,+m[3]+days));return d.toISOString().slice(0,10);}
                function gwDmy(iso){var m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(iso||'');return m ? m[3]+'-'+m[2]+'-'+m[1] : (iso||'-');}
                function gwTable(head,rows){var t=$('<table class="table table-bordered table-condensed">'),tr=$('<tr>');head.forEach(function(h){tr.append($('<th>').text(h));});t.append($('<thead>').append(tr));var tb=$('<tbody>');rows.forEach(function(r){var row=$('<tr>');r.forEach(function(c){row.append($('<td>').text(c));});tb.append(row);});return t.append(tb);}
                if(!enabled)preview.append($('<p class="gw-ai-off">').text('Auto Invoice is turned off: no invoices will be created from this plan.'));
                $('#gaAutoInvoice .ga-invoice-group').each(function(n){
                    var group=$(this), mode=group.find('.ga-period').val(), legacy=mode==='legacy';
                    var dueDays=parseInt(group.find('.ga-due-days').val(),10), total=group.find('.ga-group-total').val();
                    var dates=(!legacy && window.gatewayAutoInvoicePlanDates) ? window.gatewayAutoInvoicePlanDates(group) : [group.find('.ga-invoice-date').val()];
                    var summary=[['Auto Invoice ID',group.find('input[name^="schedule_uid"]').val()||'Assigned when saved'],['Invoice Type',group.find('.ga-plan-type option:selected').text()||'-'],
                        ['Period',legacy?'Existing schedule':group.find('.ga-period option:selected').text()],['Invoice Template',group.find('.ga-template option:selected').text()||'-'],['Due Days',isNaN(dueDays)?'-':dueDays+' days after the invoice date']];
                    if(/^(monthly|two_months|quarterly|trimester|semester|yearly)$/.test(mode))summary.push(['Start Month / Invoice Day',group.find('.ga-start-month').val()+' / '+group.find('.ga-invoice-day').val()]);
                    summary.push(['Amount per invoice',total]);
                    var box=$('<div class="gw-ai-group">').append($('<h5>').text('Plan '+(n+1)));
                    var dl=$('<div class="gw-ai-summary">');summary.forEach(function(s){dl.append($('<span>').append($('<b>').text(s[0]+': ')).append(document.createTextNode(s[1])));});box.append(dl);
                    var schedule=[];
                    dates.forEach(function(d,i){if(!d)return;schedule.push([String(i+1),gwDmy(d),gwDmy(legacy||isNaN(dueDays) ? group.find('.ga-invoice-due').val() : gwIsoPlus(d,dueDays)),total]);});
                    if(schedule.length)box.append($('<p class="gw-ai-cap">').text('Invoices ('+schedule.length+')')).append(gwTable(['#','Invoice Date','Due Date','Amount'],schedule));
                    else box.append($('<p class="gw-ai-off">').text('Fill in Invoice Date, Period, Start Month, Invoice Day and Recurring Frequency to see the invoice dates.'));
                    var items=[];
                    group.find('.ga-item-row').each(function(){var row=$(this),st=row.find('.ga-status-select').val()||'Active';items.push([row.find('.ga-unit-select').val()?row.find('.ga-unit-select option:selected').text():'-',row.find('.ga-type-select option:selected').text()||'-',row.find('.ga-item-select option:selected').text()||'-',row.find('input[name$="[description]"]').val()||'',row.find('.ga-units').val()+' × '+row.find('.ga-rate').val(),row.find('.ga-total').val(),st==='Active'?st:st+' (not billed)']);});
                    if(items.length)box.append($('<p class="gw-ai-cap">').text('Line Items')).append(gwTable(['Unit','Type','Item','Description','Units × Rate','Total','Status'],items));
                    preview.append(box);
                });
                $('.classforviewpayments').empty().append(preview);
            } else { $('#gwInstallmentPreviewHead').show(); $('.classforviewpayments').html(paymentcontent); }
			
			
			
			var readingcontent = '';
			var meter_no = '';
			var meter_type = '';
			var reading_at = '';
			var reading_rate = '';
			var duedate = '';
			var billing_type = '';
			//var weeksanddayas = '';
			
			
			$('.rowsformeter').each(function( index ) {
			    meter_no = $(this).find('.meter_no').val();
			    meter_type = $(this).find('.meter_type').val();
			    reading_at = $(this).find('.reading_at').val();
			    reading_rate = $(this).find('.reading_rate').val();
			    duedate = $(this).find('.duedate').val();
			    billing_type = $(this).find('.billing_type').val();
			    
			    
			    // One row per meter, same 7 columns as the header (Billing Option included).
			    var billing_option = $(this).find('select[name*="billing_option"],input[name*="billing_option"]').first().val() || '';
			    readingcontent+='<div><div class="gj_col_div form-group">'+meter_no+'</div><div class="gj_col_div form-group">'+meter_type+'</div><div class="gj_col_div form-group">'+reading_at+'</div><div class="gj_col_div form-group">'+reading_rate+'</div><div class="gj_col_div form-group">'+duedate+'</div><div class="gj_col_div form-group">'+billing_type+'</div><div class="gj_col_div form-group">'+$('<span>').text(billing_option).html()+'</div></div>';
			});
			
			$('.classforviewreadings').html(readingcontent);




			var no_guest=$('.gj_no_guest').val();
			var no_adult=$('.gj_no_adult').val();
			var no_child=$('.gj_no_child').val();
			var no_pets=$('.gj_no_pets').val();
			var ocrm_content = '';
			  ocrm_content+='<div class=""><div class="col-xs-3 form-group">'+no_guest+'</div><div class="col-xs-3 form-group">'+no_adult+'</div><div class="col-xs-3 form-group">'+no_child+'</div>';
			  ocrm_content+='<div class="col-xs-3 form-group">'+no_pets+'</div>';

			$('.gj_classforview_ocrm').html(ocrm_content);

			var depen_name='';
			var payname='';
			var payamount='';
			var payduedate='';
			var paystatus='';
			var paynote = '';
			var depend_content = '';
			$( ".gj_depen_cont_row" ).each(function( index ) {

			  depen_name=$(this).find('.depen_name').val();
			  depen_relation=$(this).find('.depen_relation').val();
			  depen_nationality=$(this).find('.depen_nationality option:selected').text();
			  depen_gender=$(this).find('.depen_gender').val();
			  depen_ph_no =$(this).find('.depen_ph_no').val();
			  depen_dob =$(this).find('.depen_dob').val();
			  depen_passport_no =$(this).find('.depen_passport_no').val();

			  depend_content+='<div class=""><div class="col-xs-2 form-group">'+depen_name+'</div><div class="col-xs-2 form-group">'+depen_relation+'</div><div class="col-xs-2 form-group">'+depen_nationality+'</div><div class="col-xs-2 form-group">'+depen_gender+'</div>';
			  depend_content+='<div class="col-xs-2 form-group">'+depen_ph_no+'</div>';
			  depend_content+='<div class="col-xs-2 form-group">'+depen_dob+'</div>';
			  // depend_content+='<div class="col-xs-2 form-group">'+depen_passport_no+'</div>';
			});
			$('.gj_classforview_depends').html(depend_content);



			gwContractModal('show');
		}



	});

    $(".createrowutil").click(function()
    {  
    	var classforadd=$(this).attr('data-adder');
    	var utiltype= $(this).attr('data-typesnew');
        var html  = "";
       html+='<div class="rowsforutilitymanagement"><div class="col-xs-3 form-group"><span class="floatinputcheck"><input type="checkbox" name="record[]"><input type="hidden" name="utilityeditid[]"></span><select class="floatinputselect masterchange" name="utility_contract_master_id[]" required=""><option value="">     			Select</option>';						           		
       if(utiltype=='fixed'){					           		
       		var disablevalue='';
		<?php 
		$utility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.unit_u_fixed_flag='1'",$link);
								           				 						           				
		while($utilitycrow=mysql_fetch_object($utility))
															{ ?>
		html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
		<?php }  ?>
		}else{
		var disablevalue='disabled';

			<?php 
		$utility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['contract_entity_id']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
								           				 						           				
		while($utilitycrow=mysql_fetch_object($utility))
															{ ?>
		html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
		<?php }  ?>

	}

		html+='</select>	</div><input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" value="0" ><div class="col-xs-3 form-group"><input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" '+disablevalue+'></div><div class="col-xs-3 form-group"><select class="utilityperiod" name="utility_contract_pay_period[]"><option value="">Select</option>';

		<?php 
			$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
								           				 						           				
		while($billingcrow=mysql_fetch_object($billingcycle))
		{ ?>
		html+='	<option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>';
	<?php }  ?>
		html+='</select></div></div>';
       
       $("#"+classforadd).append(html);
    });
 
    // Find and remove selected table rows
    /*$(".delete-row").click(function()
    {

    	var classfordelete = $(this).attr('data-deleter');
    	
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
            $("#"+classfordelete).find('input[name="record[]"]').each(function()
            {
                if($(this).is(":checked"))
                {
                    $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
                }
            });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }
    }); */

    $(".gj_del_fix_uty").click(function()
    {	
    	$("#insiderowsinsertdiv").find('input[name="record[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents("#insiderowsinsertdiv .rowsforutilitymanagement").remove();
            }
        });

    	/*var classfordelete = $(this).attr('data-deleter');
    	
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
	        $("#"+classfordelete).find('input[name="record[]"]').each(function()
	        {
	            if($(this).is(":checked"))
	            {
	                $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
	            }
	        });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }*/
    }); 

    $(".gj_del_notfix_uty").click(function()
    {	
    	$(".gj_not_fix_uty_sec").find('input[name="record_nf[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents(".gj_not_fix_uty_sec .insiderowsnotfixed").remove();
            }
        });

    	/*var classfordelete = $(this).attr('data-deleter');
    	
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
	        $("#"+classfordelete).find('input[name="record[]"]').each(function()
	        {
	            if($(this).is(":checked"))
	            {
	                $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
	            }
	        });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }*/
    }); 
}); 
// For Adding and Deleting New Row close ----------------------------------------------------------->
	var sl_no_dh = <?php echo $dh_i; ?>;
	$("#gj_createrow_dep_his").click(function() {  
		sl_no_dh = parseInt(sl_no_dh) + 1;
    	var html  = "";
       html+='<div class="gj_rowsfordep_his"><div class="col-xs-2 form-group"><label>Sl.No</label><p class="gj_dh_sl_no">'+sl_no_dh+'</p></div><div class="col-xs-2 form-group"><label>Date</label><input type="date" placeholder="Date" name="deposit_date[]" class="deposit_date" value="<?php echo date('Y-m-d'); ?>"><input type="hidden" name="depeditid[]" value="" ></div><div class="col-xs-2 form-group"><label>Description</label><input type="text" placeholder="Description" name="deposit_desc[]" class="deposit_desc" value=""></div><div class="col-xs-2 form-group"><label>Payment Method</label><select  name="deposit_pay_method[]" class="deposit_pay_method"><?php echo $pay_med; ?></select></div><div class="col-xs-2 form-group"><label>Amount</label><input type="text" name="depodit_amount[]" placeholder="Amount" class="depodit_amount" value=""></div><div class="col-xs-2 form-group"><label>Action</label><select name="deposit_action[]" class="deposit_action"><option value="1"> Add </option><option value="2"> Subtract </option></select></div></div>';
       
        $("#gj_dep_his_main_div").append(html);
    });

    $('body').on('change', '.deposit_action', function(){
    	var sub_total = 0;
    	$(".depodit_amount").each(function () {
    		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
            	sub_total = sub_total + parseFloat($(this).val());
    		} else {
            	sub_total = sub_total - parseFloat($(this).val());
    		}
        });

        sub_total = sub_total.toFixed(2);
        $('.gj_contract_deposit').val(sub_total);
    });

    $('body').on('change', '.depodit_amount', function(){
    	var sub_total = 0;
    	$(".depodit_amount").each(function () {
    		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
            	sub_total = sub_total + parseFloat($(this).val());
    		} else {
            	sub_total = sub_total - parseFloat($(this).val());
    		}
        });

        sub_total = sub_total.toFixed(2);
        $('.gj_contract_deposit').val(sub_total);
    });

    $('body').on('keyup', '.depodit_amount', function(){
    	var sub_total = 0;
    	$(".depodit_amount").each(function () {
    		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
            	sub_total = sub_total + parseFloat($(this).val());
    		} else {
            	sub_total = sub_total - parseFloat($(this).val());
    		}
        });

        sub_total = sub_total.toFixed(2);
        $('.gj_contract_deposit').val(sub_total);
    });

    $('body').on('change', '.gj_billing_active', function(){
    	$('.gj_b_active').val(2);
    	$(this).closest('.gj_mul_bill_cyc_div').find('.gj_b_active').val(1);

    	$('.gj_billing_active').prop('checked', false);
    	$(this).prop('checked', true);

    	$('.gj_contract_unit_no').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').val());
    	$('.gj_contract_checkin').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val());
    	$('.gj_contract_check_out').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').val());
    	$('.gj_monthly_contract_rent').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').val());
    	$('.gj_con_remark').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_remark').val());

    	$('.gj_monthly_contract_rent').trigger('change');

    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_hdn_daily_rate').is(":checked")) {
    		$('.gj_billing_cycle_select').val(3);
    		$('.gj_billcycle_div_sec').slideUp();
			$('.gj_billcycle_div_sec input').val(0);	
			$('.gj_daily_rate').val(1);
    	} else {
    		$('.gj_billing_cycle_select').val(1);	
    		$('.gj_billcycle_div_sec').slideDown();
			$('.gj_monthly_contract_rent').trigger('change');
			$('.gj_daily_rate').val(2);
    	}
    });

    $('body').on('change', '.gj_hdn_daily_rate', function(){
    	if($(this).is(":checked")) {
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_daily_rate').val(1);
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_rent_dm_label').text('Rent Per Days');
					
			$('.gj_daily_rate').val(1);

			if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
				$('.gj_billing_cycle_select').val(3);	
				$('.gj_billcycle_div_sec input').val(0);
	    		$('.gj_billcycle_div_sec').slideUp();
	    	} else {
				$('.gj_billing_cycle_select').val(1);	
				$('.gj_monthly_contract_rent').trigger('change');			
	    		$('.gj_billcycle_div_sec').slideDown();
	    	}			
    	} else {
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_daily_rate').val(2);
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_rent_dm_label').text('Rent Per Month');
			
			$('.gj_daily_rate').val(2);
			$('.gj_billing_cycle_select').val(1);	
    		$('.gj_billcycle_div_sec').slideDown();
			$('.gj_monthly_contract_rent').trigger('change');			
    	}
    });

    $('body').on('keyup', '.gj_billing_unit_no', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_unit_no').val($(this).val());
    	}
    });

    $('body').on('change', '.gj_billing_from', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_checkin').val($(this).val());
    	}
    });

    $('body').on('change', '.gj_billing_to', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_check_out').val($(this).val());
    	}
    });

    $('body').on('change', '.gj_billing_mcr', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_monthly_contract_rent').val($(this).val());
    		$('.gj_monthly_contract_rent').trigger('change');
    	}
    });

    $('body').on('change', '.gj_billing_remark', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_con_remark').val($(this).val());
    	}
    });


	$("#gj_createrow_depends").click(function() {  
    var html  = "";

    html += '<div class="rowsfor_depend_management gj_depen_cont_row anflinpztz" style="display:flex; flex-wrap:wrap; border-bottom: 1px solid #ccc; padding-top:20px; padding-bottom:30px;">';
    
    html += '<div class="col-xs-2 form-group anjhpujjik">';
    html += '<label>Name</label>';
    html += '<div style="display:flex; align-items:center;gap:10px;">';
    html += '<input type="checkbox" name="depencheck[]" style="width:18px; height:18px;">';
    html += '<input type="hidden" name="depeneditid[]" value="">';
    html += '<input type="text" name="depen_name[]" placeholder="Name" class="depen_name ahjmkcljckxjc" value="" required style="margin-left:unset;">';
    html += '</div></div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Relation</label>';
    html += '<input type="text" placeholder="Relation" name="depen_relation[]" class="depen_relation" value="" required>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Nationality</label>';
    html += '<select name="depen_nationality[]" class="depen_nationality"><?php echo $cnty; ?></select>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Gender</label>';
    html += '<select name="depen_gender[]" class="depen_gender">';
    html += '<option value="">Select Gender</option>';
    html += '<option value="Male">Male</option>';
    html += '<option value="Female">Female</option>';
    html += '<option value="Others">Others</option>';
    html += '</select></div>';
    
    html += '<div class="col-xs-2 form-group">';
    html += '<label>Occupant Type</label>';
    html += '<select name="occ_type[]" class="occ_type">';
    html += '<option value="owner">Owner</option>';
    html += '<option value="occupant">Occupant</option>';
    html += '</select></div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Telephone.No</label>';
    html += '<input type="text" placeholder="Telephone No" name="depen_ph_no[]" class="depen_ph_no" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>DOB</label>';
    html += '<input type="date" name="depen_dob[]" placeholder="DOB" class="depen_dob" value="" required>';
    html += '<input type="hidden" name="depen_passport_no[]" placeholder="Passport No" class="depen_passport_no" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Visitor Type</label>';
    html += '<select name="depen_visitor_type[]" class="depen_visitor_type"><option value="cambodian_citizen">Cambodian Citizen</option><option value="foreigner">Foreigner</option></select>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Passport Photo</label><input type="hidden" name="existing_depen_passport_photo[]" value=""><input type="file" name="depen_passport_photo[]" accept="image/jpeg,image/png,application/pdf">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Passport Expiry Date</label><input type="date" name="depen_passport_expiry_date[]" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Identity Card</label><input type="hidden" name="existing_depen_identity_card_photo[]" value=""><input type="file" name="depen_identity_card_photo[]" accept="image/jpeg,image/png,application/pdf">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Upload Visa</label><input type="hidden" name="existing_depen_visa_file[]" value=""><input type="file" name="depen_visa_file[]" accept="image/jpeg,image/png,application/pdf">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Visa Expiry Date</label><input type="date" name="depen_visa_expiry_date[]" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Laundry Service</label><select name="depen_laundry_service[]"><option value="no">No</option><option value="yes">Yes</option></select>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Choose Parking</label>';
    html += '<select name="depen_parking[]" class="choose-parking-select">';
    html += '<option value="0">Select Parking</option>';
    html += '</select></div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>From Date</label>';
    html += '<input type="date" name="depen_from_date[]" placeholder="From Date" class="depen_from_date" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>To Date</label>';
    html += '<input type="date" name="depen_to_date[]" placeholder="To Date" class="depen_to_date" value="">';
    html += '</div>';
    
    html += '<div class="col-xs-2 form-group">';
    html += '<label>Password</label>';
    html += '<input type="password" name="depen_password[]" placeholder="Password" class="depen_password" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group d_Flex">';
    html += '<a href="#!" class="qr-btn">Access QR code</a>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group d_Flex">';
    html += '<a href="#!" class="qr-btn" data-bs-toggle="modal" data-bs-target="#parking-qr">Parking QR code</a>';
    html += '</div>';

    html += '</div>';

    $("#gj_insiderows_depen_insertdiv").append(html);
    $('select[name="to[]"]').trigger('change');
    
    updateChooseParkingDropdowns();  
});

$('body').on('change', '.depen_visitor_type', function() {
    $(this).closest('.gj_depen_cont_row').find('.depen-foreigner-document').toggle($(this).val() === 'foreigner');
});



	$("#gj_dele_row_depends").click(function() {
        $("#gj_insiderows_depen_insertdiv").find('input[name="depencheck[]"]').each(function() {
            if($(this).is(":checked"))
            {
                $(this).parents("#gj_insiderows_depen_insertdiv .gj_depen_cont_row").remove();
            }
        });
        /*var row_count         = $("#gj_insiderows_depen_insertdiv").find('input[name="depencheck[]"]').length;
        var checked_row_count = $('[name="depencheck[]"]:checked').length;
 
        if(row_count != checked_row_count) {
        } else {
            alert("All rows can't be deleted");
            return false;
        }*/
    });

    $("#gj_createrow_items").click(function() {  
        var html  = "";
       html+='<div class="rowsfor_itemz_management gj_itemz_cont_row"><div class="col-xs-2 form-group anflinpztz"><span class="floatinputcheck"><input type="checkbox" name="itemzcheck[]"><input type="hidden" name="itemzeditid[]"></span><input class="ahjmkcljckxjc" type="text" name="issued_item[]" placeholder="Item" class="issued_item"></div><div class="col-xs-2 form-group"><input type="text" placeholder="Item Description" name="issued_item_desc[]" class="issued_item_desc"></div><div class="col-xs-2 form-group"><input type="date" placeholder="Issued Date" name="item_issued_date[]" class="item_issued_date"></div><div class="col-xs-2 form-group"><input type="date" placeholder="Return Date" name="item_return_date[]" class="item_return_date"></div><div class="col-xs-2 form-group"><input type="text" placeholder="Remarks" name="item_remarks[]" class="item_remarks"></div><div class="col-xs-2 form-group"><select class="close_status" name="close_status[]"><option value="2"> No</option><option value="1"> Yes</option></select></div></div>';
       
        $("#gj_insiderows_itmz_insertdiv").append(html);
    });


	$("#gj_dele_row_items").click(function() {
        $("#gj_insiderows_itmz_insertdiv").find('input[name="itemzcheck[]"]').each(function() {
            if($(this).is(":checked"))
            {
                $(this).parents("#gj_insiderows_itmz_insertdiv .gj_itemz_cont_row").remove();
            }
        });

        /*var row_count         = $("#gj_insiderows_itmz_insertdiv").find('input[name="itemzcheck[]"]').length;
        var checked_row_count = $('[name="itemzcheck[]"]:checked').length;
 
        if(row_count != checked_row_count) {
        } else {
            alert("All rows can't be deleted");
            return false;
        }*/
    });
    
     
    
    
    $("#create_meter").click(function() {   
        var html  = "";
        // html+='<div class="rowsformeter"><div class="col-xs-2 gj_col_div form-group"><span class="floatinputcheck"><input type="checkbox" name="[]"></span>';


       html+='<div class="col-xs-2 form-group"><input id="one_tap" type="text" placeholder="Enter Meter no" name="meter_no[]" class="meter_no"></div><div class="gj_col_div form-group"><a class="btn btn-primary" id="one_tap" > + </a></div>';
								           
	   html+=' <div class="gj_col_div form-group"><input type="text" placeholder="Meter Type" name="meter_type[]" class="meter_type" value=""></div><div class="gj_col_div form-group"><input type="text" placeholder="Reading Starting at " name="reading_at[]" class="reading_at" value=""></div><div class="gj_col_div form-group"><input type="text" name="reading_rate[]" placeholder="$ Reading rate" class="reading_rate" value=""></div><div class="gj_col_div form-group"><select name="billing_type[]" class="billing_type"><option value="">Billing Types</option><option value="daily">Daily</option><option value="weekly">Weekly</option><option value="monthly">Monthly</option></select></div>';
	   
	   html+='<div class="gj_col_div form-group"><select name="framework[]" multiple class="form-control"><optgroup label="Weeks"><option value="monday">Monday </option><option value="tueday">Tuesday </option><option value="wednesday">Wednesday </option><option value="thursday">Thursday </option><option value="friday">Firday </option><option value="saturday">Saturday </option><option value="sunday">Sunday </option></optgroup><optgroup label="Days">';
		 
	
	
                                                <?php for ($x = 1; $x <= 30; $x++) { ?>
                                                html+='<option value="<?php echo $x;  ?>"><?php echo $x;  ?></option>';
                                                <?php } ?>
                                                html+='</optgroup></select></div>';
	
	
		 
		  //html+='</div><div class="gj_col_div form-group"><input type="date" placeholder="Name" name="payment_issue_date[]" class="payment_issue_date" ></div><div class="gj_col_div form-group"><input type="date" placeholder="Name" name="payment_name[]" class="payment_name" ></div><div class="gj_col_div form-group"><input type="date" name="payment_duedate[]" placeholder="Due Date" class="payment_duedate"></div><div class="gj_col_div form-group"><input type="text" name="payment_amount[]" class="payment_amount" placeholder="Amount"></div><div class="gj_col_div form-group"><select name="paymentstatus[]" class="paymentstatus"><option value="">Payment Status</option><option value="paid">Paid</option><option value="unpaid">Unpaid</option><option value="partial">Partial</option></select></div><div class="gj_col_div form-group"><input type="text" class="notesforpayment" name="notesforpayment[]" placeholder="Description"></div></div>';
       
        $("#insiderowspaymentinsertdivs").append(html);
    });
    
    
function getMonthName(str){
        var res = "";
        if(str == '1' || str == '01'){
            res = "January";
        } 
        else if(str == '2' || str == '02'){
            res = "February";
        }
        else if(str == '3' || str == '03'){
            res = "March";
        }
        else if(str == '4' || str == '04'){
            res = "April";
        }
        else if(str == '5' || str == '05'){
            res = "May";
        }
        else if(str == '6' || str == '06'){
            res = "June";
        }
        else if(str == '7' || str == '07'){
            res = "July";
        }
        else if(str == '8' || str == '08'){
            res = "August";
        }
        else if(str == '9' || str == '09'){
            res = "September";
        }
        else if(str == '10'){
            res = "October";
        }
        else if(str == '11'){
            res = "November";
        }
        else if(str == '12'){
            res = "December";
        }
        return res;
    }
	$("#createrowpayment").click(function() {
    var html = "";

    html += '<div class="rowsforpaymentmanagement">';

    html += '<div class="col-xs-2 gj_col_div form-group" style="width: 3.667%;">';
    html += '<span class="floatinputcheck"><input type="checkbox" name="paymentcheck[]"></span>';
    html += '</div>';
    
    <?php
     $get_cno = mysql_query("SELECT `contreact_ref_no` FROM tbl_contract WHERE contract_id='" . $_GET['contractid'] . "'", $link);
       if ($get_cno) {
        $row = mysql_fetch_assoc($get_cno);
            $contreact_ref_no = $row['contreact_ref_no'];
               } else {
                echo "Error: " . mysql_error($link);
               }

               ?>
    
    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" name="contract_id[]" class="contract_id" value="<?php echo $contreact_ref_no;?>">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="date" name="invoice_date[]" class="invoice_date" placeholder="Invoice Date">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="date" name="invoice_due_date[]" class="invoice_due_date" placeholder="Invoice Due Date">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="date" name="item_date[]" class="item_date" placeholder="Item Date">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<select name="item_type[]" class="item_type gj_inv_itm_type">';
    html += '<option value="">Select Item Type</option>';
    html += '<option value="Utility">Utility</option>';
    html += '<option value="Payment">Payment</option>';
    html += '</select>';
    html += '</div>';
    
    

    html += '<div class="gj_col_div form-group">';
    html += '<select class="gj_inv_itm" name="invoice_item[]">';
    html += '<option value="">Select Invoice Item</option>';
    
    <?php
    $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types", $link);
                                    while($rows = mysql_fetch_array($payment)) { ?>
    html +=  '<option value="<?php echo $rows['payment_type_id'] ?>"><?php echo $rows['type_name'] ?> </option>';
    <?php  } ?>
    
    html += '</select>';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" class="notesforpayment" name="notesforpayment[]" placeholder="Description">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" name="units[]" class="units" placeholder="Units">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" name="rate[]" class="rate" placeholder="Rate">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" name="total[]" class="total" placeholder="Total">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<select class="yes_no" name="yes_no[]">';
    html += '<option value="Yes">Yes</option>';
    html += '<option value="No">No</option>';
    html += '</select>';
    html += '</div>';
    
    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" name="invoice_day[]" class="invoice_day" placeholder="Invoice day">';
    html += '</div>';


    $("#insiderowspaymentinsertdiv").append(html);
});

 	$("#delete-rowpayment").click(function() {
        var row_count         = $("#insiderowspaymentinsertdiv").find('input[name="paymentcheck[]"]').length;
        var checked_row_count = $('[name="paymentcheck[]"]:checked').length;

        $("#insiderowspaymentinsertdiv").find('input[name="paymentcheck[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents("#insiderowspaymentinsertdiv .rowsforpaymentmanagement").remove();
            }
        });

    });

    $("#gj_clone_rowpayment").click(function() {
    	$("#insiderowspaymentinsertdiv .rowsforpaymentmanagement").each(function () {
    		var clone = $(this).clone();
    	    $("#insiderowspaymentinsertdiv").append(clone);
        });
    });


	$('body').on('change', '[name=customer_type]', function(){
          var customertype = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/changeownerrenterdev.php"; ?>',
          
          data: {customertype : customertype},
          success: function(data){
            $('[name=owner_or_renter]').html(data);
           
          },
         
        });
        });

	$('body').on('change', '[name=contract_type]', function(){
          var contracttype = $(this).val();
          if(contracttype==''){

          }else if(contracttype=='rent'){
          	$('.sale').show();
          	$('.inputrequired').attr('required','');
          }else if(contracttype=='sale'){
          	$('.sale').hide();
          	$('.inputrequired').removeAttr('required');
          }
        });

	$('body').on('change', '.masterchange', function(){
			var utiltyid = $(this).val();
			var units = '<?= $row['contract_entity_id'] ?>';
			var selectors= $(this);
           $.ajax({
          type: 'POST',
          dataType: "json",
          url: '<?php echo WEB_URL."ajax/getallunitutilityvalues.php"; ?>',
          
          data: {utiltyid : utiltyid,units:units},
          success: function(data){
            selectors.parent().parent().find('.indexmeterreadings').val(data.unit_u_meter_no);
            selectors.parent().parent().find('.utilityamntperunit').val(data.unit_u_amount_per_unit);
            selectors.parent().parent().find('.utilityperiod').val(data.unit_u_cycle);
            //console.log(data.unit_u_meter_no);
            // if(data.unit_u_fixed_flag=='1'){
            // 	selectors.parent().find('.fixedornot').remove();
            // 	selectors.parent().append('<span class="fixedornot">(Fixed)</span>');
            // }else if(data.unit_u_fixed_flag=='0'){
            // 	selectors.parent().find('.fixedornot').remove();
            // 	selectors.parent().append('<span class="fixedornot">(Variable)</span>');
            // }else{
            // 	selectors.parent().find('.fixedornot').remove();
            // }

            
          },
         
        });
	});

</script>




<script type="text/javascript">
$(document).ready(function(){
    $('#txtbuilding').on('change',function(){
        var buildID = $(this).val();
        if(buildID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'buildingid='+buildID,
                success:function(html){
                    $('#txtfloor').html(html);
                    $('#txtunit').html('<option value="">Select Floor first</option>'); 
                }
            }); 
        }else{
            $('#txtfloor').html('<option value="">Select Building first</option>');
            $('#txtunit').html('<option value="">Select Floor first</option>'); 
        }
    });
    
    $('#txtfloor').on('change',function(){
        var floorID = $(this).val();
        if(floorID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'floor_id='+floorID,
                success:function(html){
                    $('#txtunit').html(html);
                }
            }); 
        }else{
            $('#txtunit').html('<option value="">Select state Floor</option>'); 
        }
    });
    
    
    
    
    
   
    
    
    
    $('.billing_type').change(function(){
        var valuea = $('.billing_type').val();
        //alert(valuea);
        
        // var html  = "";
        // html+= '<option value="">Billing Types</option><option value="daily">Daily</option><option value="weekly">Weekly</option><option value="monthly">Monthly</option>';
        // $("#optionsss").append(html);
    });
    
    
    
    
    $('#one_tap').change(function(){
        var meter_no = $('.meter_no').val();
        
    $.ajax({
    url: "<?php echo WEB_URL; ?>contract/getmeterData.php?id=" + meter_no,
    type: 'GET',
    success: function(res) {
       // console.log(res);
        //alert(res);
        if(res == 'fail'){
            alert('Meter number no found.. please try again..');
        }else{
            $('.meter_type').val(res);
        }
    }
    });
        //$('.meter_type').val(meter_no);
        //alert(meter_no)
    });
    
    
});
</script>
<script>
 
function getbuilding(owner)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                      url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetbuilding.php?ownerid='+owner,
                    success: function(data){
                        //alert(data);
                        $('#txtbuilding').html(data);

                },
});
            }	
			function getfloor(building)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
					 url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetfloor.php?buildid='+building,
                   //  url: 'ajaxgetfloor.php?buildid='+building,
                    success: function(data){
                        //alert(data);
                        $('#txtfloor').html(data);

                },
});
            }	
			function getunits(floorno)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                     url: 'ajaxgetunits.php?floorid='+floorno,
                    success: function(data){
                        //alert(data);
                        $('#txtunit').html(data);

                },
});
            }	
			
$('.add_new2').click(function(){
   var row = $(this).closest('tr').clone();
   row.find('input').val('');
   if ($('.add_new2').length<10){
   $(this).closest('tr').after(row);
   $('input[type="button"]', row).removeClass('add_new').addClass('RemoveRow').val('Remove item');
}
else {
  alert('maximum limit is 10');
}
});

$('table').on('click', '.RemoveRow', function(){
  $(this).closest('tr').remove();
});
  </script>



<?php } } ?>

<script>
	$('body').on('keyup', '.gj_monthly_contract_rent', function(){
	  	var mrc = 0;
	  	if($(this).val()) {
	  		mrc = $(this).val();

	  		var mrc_28 = mrc / 28;
	  		var mrc_29 = mrc / 29;
	  		var mrc_30 = mrc / 30;
	  		var mrc_31 = mrc / 31;

	  		mrc_28 = mrc_28.toFixed(2);
	  		mrc_29 = mrc_29.toFixed(2);
	  		mrc_30 = mrc_30.toFixed(2);
	  		mrc_31 = mrc_31.toFixed(2);

	  		$('.gj_rent_value_28').val(mrc_28);
	  		$('.gj_rent_value_29').val(mrc_29);
	  		$('.gj_rent_value_30').val(mrc_30);
	  		$('.gj_rent_value_31').val(mrc_31);
	  	}
	});

	$('body').on('change', '.gj_monthly_contract_rent', function(){
	  	var mrc = 0;
	  	if($(this).val()) {
	  		mrc = $(this).val();

	  		var mrc_28 = mrc / 28;
	  		var mrc_29 = mrc / 29;
	  		var mrc_30 = mrc / 30;
	  		var mrc_31 = mrc / 31;

	  		mrc_28 = mrc_28.toFixed(2);
	  		mrc_29 = mrc_29.toFixed(2);
	  		mrc_30 = mrc_30.toFixed(2);
	  		mrc_31 = mrc_31.toFixed(2);

	  		$('.gj_rent_value_28').val(mrc_28);
	  		$('.gj_rent_value_29').val(mrc_29);
	  		$('.gj_rent_value_30').val(mrc_30);
	  		$('.gj_rent_value_31').val(mrc_31);
	  	}
	});

	$('body').on('change', '.gj_clse_cont1_radio', function(){
	  	if($('input[name="close_contract1"]:checked').val() == "Yes") {
	  		$('.gj_conf_close_cont').slideDown();
	  	} else {
	  		$('.gj_conf_close_cont').slideUp();
	  	}
	});

	$('body').on('change', '.gj_contract_extension', function(){
	  	if($('input[name="contract_extension"]:checked').val() == 1) {
	  		$('.gj_ter_div').slideUp();
	  		$('.gj_ext_need_div').slideDown();
	  		$('.gj_ext_both_div').slideDown();
	  		$('.gj_ext_ter_div').slideDown();
	  	} else if($('input[name="contract_extension"]:checked').val() == 2) {
	  		$('.gj_ext_need_div').slideUp();
	  		$('.gj_ext_both_div').slideDown();
	  		$('.gj_ter_div').slideDown();
	  		$('.gj_ext_ter_div').slideDown();
	  	} else if($('input[name="contract_extension"]:checked').val() == 3) {
	  		$('.gj_ext_need_div').slideUp();
	  		$('.gj_ter_div').slideUp();
	  		$('.gj_ext_ter_div').slideUp();
	  		$('.gj_ext_both_div').slideDown();
	  	}
	});

	/*$('body').on('change', '.gj_contract_notification', function(){
	  	if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_week_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_month_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  	}
	});*/

	$('body').on('change', '.gj_contract_notification', function(){
	  	if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideDown();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_week_asgn_div').slideDown();
	  		$('.gj_con_notf_week_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_month_div').slideDown();
	  		$('.gj_con_notf_assign_month_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	}

	  	if($('#contract_rate_type').val() == 1) {
	    	$('.gj_con_notf_rpn_div').slideUp();

	    	if($('input[name="contract_notification"]:checked').val() == 1) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideDown();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_week_asgn_div').slideDown();
		  		$('.gj_con_notf_week_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_month_div').slideDown();
		  		$('.gj_con_notf_assign_month_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	}
	    } else if($('#contract_rate_type').val() == 2) {
	    	// $('.gj_con_notf_rpn_div').slideUp();

	    	if($('input[name="contract_notification"]:checked').val() == 1) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_week_asgn_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_assign_month_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	}
	    }/* else {
	    	$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	    	$('.gj_con_notf_rpn_div').slideUp();
	    	$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	    }*/

	    room_rent_cal();
	});

	if($('input[name="contract_notification"]:checked').val() == 1) {
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_week_asgn_div').slideUp();
  		$('.gj_con_notf_daily_div').slideUp();
  		$('.gj_con_notf_assign_month_div').slideUp();
  		$('.gj_con_notf_nman_div').slideDown();
  		$('.gj_con_notf_rpn_div').slideDown();
  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_daily_div').slideUp();
  		$('.gj_con_notf_assign_month_div').slideUp();
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_nman_div').slideDown();
  		$('.gj_con_notf_week_asgn_div').slideDown();
  		$('.gj_con_notf_rpn_div').slideDown();
  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
  		$('.gj_con_notf_daily_div').slideUp();
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_week_asgn_div').slideUp();
  		$('.gj_con_notf_month_div').slideDown();
  		$('.gj_con_notf_assign_month_div').slideDown();
  		$('.gj_con_notf_nman_div').slideDown();
  		$('.gj_con_notf_rpn_div').slideDown();
  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_assign_month_div').slideUp();
  		$('.gj_con_notf_week_asgn_div').slideUp();
  		$('.gj_con_notf_daily_div').slideUp();
  		$('.gj_con_notf_rpn_div').slideUp();
  		$('.gj_con_notf_nman_div').slideDown();
  	}

  	$('body').on('change', '#contract_rate_type', function(event){
        if($(this).val() == 1) {
        	$('.gj_con_notf_rpn_div').slideUp();

        	if($('input[name="contract_notification"]:checked').val() == 1) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideDown();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_week_asgn_div').slideDown();
		  		$('.gj_con_notf_week_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_month_div').slideDown();
		  		$('.gj_con_notf_assign_month_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	}
        } else if($(this).val() == 2) {
    		if($('input[name="contract_notification"]:checked').val() == 1) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_week_asgn_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_assign_month_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	}
        }/* else {
        	$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
        	$('.gj_con_notf_rpn_div').slideUp();
        	$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
        }*/

        room_rent_cal();
    });	

    if($('#contract_rate_type').val() == 1) {
    	$('.gj_con_notf_rpn_div').slideUp();

    	if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideDown();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_week_asgn_div').slideDown();
	  		$('.gj_con_notf_week_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_assign_month_div').slideDown();
	  		$('.gj_con_notf_month_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	}
    } else if($('#contract_rate_type').val() == 2) {
		if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_rpn_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_week_asgn_div').slideDown();
	  		$('.gj_con_notf_rpn_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_assign_month_div').slideDown();
	  		$('.gj_con_notf_rpn_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	}
    }/* else {
    	$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_daily_div').slideUp();
    	$('.gj_con_notf_rpn_div').slideUp();
    	$('.gj_con_notf_week_asgn_div').slideUp();
  		$('.gj_con_notf_nman_div').slideDown();
    }*/
</script>

<script>
	$('body').on('click', '.gj_edit_ud', function(){
      	$('.gj_con_complex_div').slideDown();
      	$('.gj_con_sub_division_div').slideDown();
      	$('.gj_con_unit_div').slideDown();
  	});

  	$('body').on('change', '#con_complex', function(){
      	var buildid = $(this).val();
       	$.ajax({
      		type: 'POST',
      		url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
  			data: {buildid : buildid},
      		success: function(data){
        		$('#con_sub_division').html(data);	       
  			},	     
    	});
  	});

  	$('body').on('change', '#con_sub_division', function(){
      	var floorid = $(this).val();
       	$.ajax({
	      	type: 'POST',
	      	url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
	      
	      	data: {floorid : floorid},
	      	success: function(data){
	        	$('#con_unit').html(data);	       
	      	},	     
	    });
  	});

    var $contractBiller = $('#contract_unit_biller');
    var currentBillerOptions = $contractBiller.html();
    var currentBillerDisabled = $contractBiller.prop('disabled');
    var currentBillerUnit = $('#contract_biller_unit').val();
    $contractBiller.on('change', function () {
        var profile = $contractBiller.find(':selected').data('profile');
        $(this).closest('form').trigger('contract:biller-choice', [profile || null]);
    });
    var contractBillerRequest;
    $('body').on('change', '#con_unit', function () {
        if (!$contractBiller.length) return;
        if (contractBillerRequest) contractBillerRequest.abort();
        var unit = this.value;
        if (!unit || unit === $('.gj_con_unit_hdn').val()) {
            $contractBiller.html(currentBillerOptions).prop('disabled', currentBillerDisabled);
            $('#contract_biller_unit').val(currentBillerUnit);
            return;
        }
        $contractBiller.empty().append($('<option>').text('Loading biller profile…')).prop('disabled', true);
        contractBillerRequest = $.ajax({
            url: <?php echo json_encode(WEB_URL.'contract/edit_contract.php?biller_preview=1&contractid='.(int)$_GET['contractid'], JSON_HEX_TAG); ?>,
            type: 'POST',
            dataType: 'json',
            data: {unit: unit, csrf: <?php echo json_encode(isset($_SESSION['auto_invoice_notes_csrf']) ? $_SESSION['auto_invoice_notes_csrf'] : ''); ?>}
        }).done(function (profile) {
            $('#contract_biller_unit').val(unit);
            var locked = !!profile.assigned && !profile.canChange, listed = false;
            $contractBiller.empty().prop('disabled', locked);
            if (locked) {
                $contractBiller.append($('<option>').text(profile.billerName));
            } else {
                if (!profile.assigned) $contractBiller.append($('<option>').val('').text('Choose a biller profile'));
                $.each(profile.options, function (_, entry) {
                    var isAssigned = profile.assigned && String(entry.id) === String(profile.assigned);
                    if (isAssigned) listed = true;
                    $contractBiller.append($('<option>').val(entry.id).text(entry.profile.billerName).data('profile', entry.profile).prop('selected', isAssigned));
                });
                if (profile.assigned && !listed) $contractBiller.append($('<option>').val(profile.assigned).text(profile.billerName).prop('selected', true));
            }
        }).fail(function (response, status) {
            if (status !== 'abort') $contractBiller.find('option').text('Biller profile unavailable');
        });
    });

  	$('body').on('change', '#con_unit', function(){
      	var unit_details = '';
      	var unit_da = $( "#con_unit option:selected" ).text();
      	var sd_da = $( "#con_sub_division option:selected" ).text();
      	var cx_da = $( "#con_complex option:selected" ).text();

      	unit_details = cx_da;
      	
      	if(sd_da) {
      		unit_details+=', '+sd_da;
      	}

      	if(unit_da) {
      		unit_details+=', '+unit_da;
      	} 

      	$("input:checkbox[class=gj_billing_active]:checked").each(function () {
      		if($(this).is(":checked")) {
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').val(unit_details);
	    	}
      	});

      	$('.gj_contract_unit_no').val(unit_details);
  	});

  	if($('.gj_con_complex_hdn').val()) {
  		var buildid = $('.gj_con_complex_hdn').val();
  		var floor = '';
  		var unit = '';

  		if($('.gj_con_sub_division_hdn').val()) {
  			floor = $('.gj_con_sub_division_hdn').val();
  		}

  		if($('.gj_con_unit_hdn').val()) {
  			unit = $('.gj_con_unit_hdn').val();
  		}

       	$.ajax({
      		type: 'POST',
      		url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
  			data: {buildid : buildid, floor : floor},
      		success: function(data){
        		$('#con_sub_division').html(data);	    

        		$.ajax({
			      	type: 'POST',
			      	url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
			      
			      	data: {floorid : floor, unit : unit},
			      	success: function(data){
			        	$('#con_unit').html(data);	       
			      	},	     
			    });   
  			},	     
    	});
  	}
</script>

<script>
	$('body').on('change', '.gj_billing_to', function(event){
		var today = gwNow();
		var to_date = new Date($(this).val());

        if($(this).val() && $(this).val() <= $(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val()) {
            alert('Billing To Date Greater than of From Date');
            $(this).val('');
        } else if (to_date.getTime() <= today.getTime()) {
        	alert('Billing To Date Greater than of Today');
            $(this).val('');
        }
    });
</script>

<script>
	/*$('body').on('change', '.gj_contract_unit_profile', function(event){
        var profile_id = $('.gj_contract_unit_profile').val();
           
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
          
            data: {profile_id:profile_id, type:'get_contract_rate_plans'},
            success: function(data){
                $('.gj_contract_rate_plan_profile').html(data);
            }        
        });
    });	*/

    $('body').on('change', '.gj_contract_rate_plan_profile', function(event){
        if($( ".gj_contract_rate_plan_profile option:selected" ).attr('data-offer')) {
        	$('.gj_contract_rate_plan_offer_code').val($( ".gj_contract_rate_plan_profile option:selected" ).attr('data-offer'));
        }

        if($(this).val()) {
        	var rate_plan_id = $(this).val();
        	$.ajax({
		      	type: 'POST',
		      	url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
		      
		      	data: {rate_plan_id : rate_plan_id, type : 'get_rate_plan_details'},
		      	success: function(data){
		        	$('.gj_rpn_dets').html(data);	 

		        	// room_rent_cal();      
		      	},	     
		    });
        }

        room_rent_cal();
    });

    if($('.gj_contract_rate_plan_profile').val()) {
    	var rate_plan_id = $('.gj_contract_rate_plan_profile').val();
    	$.ajax({
	      	type: 'POST',
	      	url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
	      
	      	data: {rate_plan_id : rate_plan_id, type : 'get_rate_plan_details'},
	      	success: function(data){
	        	$('.gj_rpn_dets').html(data);	       
	      	},	     
	    });
    }	
</script>

<script>
	function room_rent_cal() {
		var contract_notification = 0;
		var contract_rate_type = 0;
		var contract_rate_plan_profile = 0;
		var daily_room_rate = 0;
		var weekly_room_rate = 0;
		var monthly_room_rate = 0;
		var contract_notification_week = [];
		var contract_notification_month = [];
		var no_adult = 0;
		var no_child = 0;
		var no_pets = 0;

		if($('input[name="contract_notification"]:checked').val()) {
			contract_notification = $('input[name="contract_notification"]:checked').val();
		}

		if($('#contract_rate_type').val()) {
			contract_rate_type = $('#contract_rate_type').val();
		}

		if($('.gj_contract_rate_plan_profile').val()) {
			contract_rate_plan_profile = $('.gj_contract_rate_plan_profile').val();
		}

		if($('.gj_daily_room_rate').val()) {
			daily_room_rate = $('.gj_daily_room_rate').val();
		}

		if($('.gj_weekly_room_rate').val()) {
			weekly_room_rate = $('.gj_weekly_room_rate').val();
		}

		if($('.gj_monthly_room_rate').val()) {
			monthly_room_rate = $('.gj_monthly_room_rate').val();
		}

		if($('.gj_contract_notification_week').val()) {
			contract_notification_week = $('.gj_contract_notification_week').val();
		}

		if($('.gj_contract_notification_month').val()) {
			contract_notification_month = $('.gj_contract_notification_month').val();
		}

		if($('.gj_no_adult').val()) {
			no_adult = $('.gj_no_adult').val();
		}

		if($('.gj_no_child').val()) {
			no_child = $('.gj_no_child').val();
		}

		if($('.gj_no_pets').val()) {
			no_pets = $('.gj_no_pets').val();
		}

		$.ajax({
	      	type: 'POST',
	      	url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
	      
	      	data: {contract_notification : contract_notification, contract_rate_type : contract_rate_type, contract_rate_plan_profile : contract_rate_plan_profile, daily_room_rate : daily_room_rate, weekly_room_rate : weekly_room_rate, monthly_room_rate : monthly_room_rate, contract_notification_week : contract_notification_week, contract_notification_month : contract_notification_month, no_adult : no_adult, no_child : no_child, no_pets : no_pets, type : 'rate_plan_calculation'},
	      	dataType:"json",  
	      	success: function(data){
	      		if(data['data']) {
	        		$('.gj_rpn_cal_dets').html(data['data']);	       
	      		}

	      		if(data['total']) {
	        		$('.gj_contract_room_rent').val(data['total']);	       
	      		}
	      	},	     
	    });
	}

	room_rent_cal();
</script>
 
 <script>
     
      $('#framework').multiselect({
  nonSelectedText: 'Select Data',
 // enableFiltering: true,
  //enableCaseInsensitiveFiltering: true,
  buttonWidth:'200px'
 });
 
 $('#framework_form').on('submit', function(event){
  event.preventDefault();
  var form_data = $(this).serialize();
  $.ajax({
   url:"insert.php",
   method:"POST",
   data:form_data,
   success:function(data)
   {
    $('#framework option:selected').each(function(){
     $(this).prop('selected', false);
    });
    $('#framework').multiselect('refresh');
    alert(data);
   }
  });
 });
     
     
     
     
 </script> 
  
  
  
  
<script>
$(document).on('change', '.contract-service-status', function () {
  var enabled=$(this).val()==='1';
  $('.contract-service-days[data-service="' + this.name + '"]').each(function(){this.style.setProperty('display',enabled ? ($(this).find('input[type="checkbox"]').length ? 'flex' : 'block') : 'none','important');});
});
$(function () { $('.contract-service-status').trigger('change'); });
</script>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
    	$('.gj_summer').summernote({
	        placeholder: 'Enter Contract Clause',
	        tabsize: 2,
	        height: 200
      	});

      	$('.gj_contract_message').summernote({
	        placeholder: 'Enter Message',
	        tabsize: 2,
	        height: 200
      	});

      	$('.gj_contract_remarks').summernote({
	        placeholder: 'Enter Remarks',
	        tabsize: 2,
	        height: 200
      	});
    });
</script>
<script>
$(document).ready(function() {
    let parkingSlots = new Set();
    let existingRowsCount = $('#parking-container .parking-row').length;

    function generateSlots(from, to) {
        let slots = [];
        let start = parseInt(from.match(/\d+/)[0]);
        let end = parseInt(to.match(/\d+/)[0]);
        let prefix = from.match(/[a-zA-Z]+/)[0];

        for (let i = start; i <= end; i++) {
            slots.push(prefix + i);
        }
        return slots;
    }

    function updateAvailableSlots() {
        let selectedRanges = [];
        $('.parking-row').each(function() {
            let from = $(this).find('.from-select').val();
            let to = $(this).find('.to-select').val();
            if (from && to) {
                selectedRanges.push({ from, to });
            }
        });

        parkingSlots.clear();

        selectedRanges.forEach(range => {
            let slots = generateSlots(range.from, range.to);
            slots.forEach(slot => parkingSlots.add(slot));
        });

        updateChooseParkingDropdowns();
    }

    function updateChooseParkingDropdowns() {
        $('.choose-parking-select').each(function() {
            let $select = $(this);
            let selectedValue = $select.val();
            $select.empty();
            $select.append('<option value="">Select Parking</option>');
            parkingSlots.forEach(slot => {
                let isAssigned = false;
                $('.choose-parking-select').not($select).each(function() {
                    if ($(this).val() === slot) {
                        isAssigned = true;
                    }
                });
                if (!isAssigned || slot === selectedValue) {
                    $select.append(`<option value="${slot}" ${slot === selectedValue ? 'selected' : ''}>${slot}</option>`);
                }
            });
        });
    }

    function validateToSelect($row) {
        let $fromSelect = $row.find('.from-select');
        let $toSelect = $row.find('.to-select');
        let fromVal = $fromSelect.val();
        
        if (fromVal) {
            let prefix = (fromVal.match(/[a-zA-Z]+/) || [''])[0];
            let start = parseInt(fromVal.match(/\d+/)[0]);

            $toSelect.find('option').each(function() {
                let toVal = $(this).val();
                if (toVal) {
                    let toPrefix = (toVal.match(/[a-zA-Z]+/) || [''])[0];
                    let toStart = parseInt(toVal.match(/\d+/)[0]);

                    if (toPrefix !== prefix || toStart < start) {
                        $(this).prop('disabled', true);
                    } else {
                        $(this).prop('disabled', false);
                    }
                }
            });
        } else {
            $toSelect.find('option').prop('disabled', true);
        }
    }

    function addParkingRow() {
        let $container = $('#parking-container');
        let $lastRow = $container.find('.parking-row:last-child');
        let $newRow = $lastRow.clone();

        $newRow.find('.from-select').val('');
        $newRow.find('.to-select').val('').find('option').prop('disabled', false);
        $container.append($newRow);
        validateToSelect($newRow); 
        updateAvailableSlots();
        
        let count = $('#parking-container .parking-row').length;
        $('#total_reserved_parking').val(count);
    }

    function deleteParkingRow($row) {
        let $container = $('#parking-container');
        if ($container.find('.parking-row').length > 1) {  
            $row.remove();
            updateAvailableSlots();
            
            let count = $('#parking-container .parking-row').length;
            $('#total_reserved_parking').val(count);
        }
    }

    function generateParkingRows(count) {
        let $container = $('#parking-container');
        let currentRows = $container.find('.parking-row').length;

        if (count > currentRows) {
            let rowsToAdd = count - currentRows;
            while (rowsToAdd > 0) {
                addParkingRow();
                rowsToAdd--;
            }
        } else if (count < currentRows && count > existingRowsCount) {
            let rowsToDelete = currentRows - count;
            while (rowsToDelete > 0) {
                $container.find('.parking-row:last-child').remove();
                rowsToDelete--;
            }
            updateAvailableSlots();
        }
    }

    function validateRowBeforeClone($row) {
        let fromVal = $row.find('.from-select').val();
        let toVal = $row.find('.to-select').val();

        if (!fromVal || !toVal) {
            alert("Please select both 'From' and 'To' options before adding a new row.");
            return false;
        }
        return true;
    }

    $('#total_reserved_parking').on('input', function() {
        let count = parseInt($(this).val());
        if (count && count > 0) {
            generateParkingRows(count);
        }
    });

    $('#parking-container').on('change', '.from-select', function() {
        let $row = $(this).closest('.parking-row');
        validateToSelect($row);
        updateAvailableSlots();
    });

    $('#parking-container').on('change', '.from-select, .to-select', function() {
        updateAvailableSlots();
    });

    $('#parking-container').on('click', '.add-row', function() {
        let $lastRow = $('#parking-container .parking-row:last-child');
        if (validateRowBeforeClone($lastRow)) {
            addParkingRow();
        }
    });

    $('#parking-container').on('click', '.delete-row', function() {
        let $row = $(this).closest('.parking-row');
        deleteParkingRow($row);
    });

    $('.insiderows').on('change', '.choose-parking-select', function() {
        updateChooseParkingDropdowns();
    });

    $('#parking-container .parking-row').each(function() {
        validateToSelect($(this)); 
    });
    updateAvailableSlots(); 
});
$(document).ready(function() {
    function calculateTotal($row) {
        var units = parseFloat($row.find('.units').val()) || 0;
        var rate = parseFloat($row.find('.rate').val()) || 0;
        var total = units * rate;
        $row.find('.total').val(total.toFixed(2)); 
    }


    $(document).on('input', '.units, .rate', function() {
        var $row = $(this).closest('.rowsforpaymentmanagement'); 
        calculateTotal($row); 
    });

    $(document).on('click', '.cloneinvoice', function() {

        var $currentRow = $(this).closest('.rowsforpaymentmanagement');
        

        var $clonedRow = $currentRow.clone();


        $currentRow.after($clonedRow);
    });
});


</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

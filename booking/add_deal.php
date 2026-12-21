<?php 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
$form_url = WEB_URL . "booking/add_deal.php";
$direct_deal='';
$salutationss='';
$names='';
$guest_name='';
$positionss='';
$contactno='';
$altercontact='';
$email='';
$getid='';
$agency ='';
$employee='';
$address='';
$msg='';
$checkstate ='';
$dob='';
$companyname='';
$nationality='';
$idtype='';
$idno='';
$address='';
$city='';
$state='';
$country='';
$pincode='';
$bankname='';
$accountno='';
$leadassignedby ='';
$leadremark='';
$leadhotflag='';
$representid ='';

$leadhisid ='';
$last_chk_list ='';
$new_checklist_lead_id ='';
$txtchecklistname = '';
$txtchecklisthistory_company = '';
$historytypes = '';
$historydate = date('Y-m-d');
$history_to_date = '';
$complex = '';
$ddlFloorNo = '';
$ddlUnitNo = '';
$historystatus = '';
$remarkhistory = '';


$session = $_SESSION['objLogin'];
require_once dirname(__DIR__) . '/gw_staff_access.php'; 
$user_id = gw_crm_user_id($link); // staff work on their developer's deals



$last_resv_no ='';
$last_resv_no_res = mysql_query("SELECT * FROM tbl_checklist_history Order By checlist_his_id DESC LIMIT 1",$link);
  if($last_resv_no_row = mysql_fetch_array($last_resv_no_res)) {
    $last_resv_no = $last_resv_no_row['reservation_no'];
  }

  $year = date('Y');
  $max_id = "000001";
  $max_st = "RES/";
  $max_st = $max_st.$year.'-';
  $reservation_no = $max_st.$max_id;
  if($last_resv_no) {
    $max = $last_resv_no;
    // echo $max;
    if(($max)) {
        $max_no = substr($max, 9);
        $max_y = substr($max, 4);
        $max_yr = explode('-', $max_y);

        if(isset($max_yr[0]) && $year == $max_yr[0]) {
          $increment = (int)$max_no + 1;
          $reservation_no = $max_st.sprintf("%06d", $increment);
        }
    }
  }

function gateway_deal_query($sql,$link) {
  $result=mysql_query($sql,$link);
  if($result===false)throw new RuntimeException(mysql_error($link));
  return $result;
}

  if(isset($_POST['submitchecklist'])){
    $gatewayDealTransaction = false;
    try {
      foreach($_POST as $post_key=>$post_value) {
        if(is_array($post_value)) {
          foreach($post_value as $post_index=>$post_item) {
            if(!is_scalar($post_item))throw new InvalidArgumentException('Invalid submitted field.');
            $_POST[$post_key][$post_index]=mysql_real_escape_string((string)$post_item,$link);
          }
        } else {
          if(!is_scalar($post_value))throw new InvalidArgumentException('Invalid submitted field.');
          $_POST[$post_key]=mysql_real_escape_string((string)$post_value,$link);
        }
      }
      // These writes must share rollback semantics. Deploy the accompanying
      // engine migration before enabling this version on a legacy database.
      $transaction_tables=array('tbl_call_checklist','tbl_checklist_history','tbl_lead_social_media','tbl_add_unit');
      if(!empty($_POST['reserve_no']))$transaction_tables[]='reservation';
      foreach($transaction_tables as $transaction_table) {
        $definition=mysql_fetch_row(gateway_deal_query('SHOW CREATE TABLE `'.$transaction_table.'`',$link));
        if(!preg_match('/ENGINE=InnoDB\b/i',$definition[1]))throw new RuntimeException('Transactional table upgrade required: '.$transaction_table);
      }
      gateway_deal_query('START TRANSACTION',$link);
      $gatewayDealTransaction = true;
    // Lock the reservation before checking conversion so concurrent submits
    // cannot both turn the same hold into a deal.
    if (!empty($_POST['reserve_no']) && empty($_POST['checklistid'])) {
      $reservation_id=(int)$_POST['reserve_no'];
      $reservation_guard=gateway_deal_query("SELECT r.* FROM reservation r JOIN tbl_add_unit u ON u.uid=r.ddlUnitNo JOIN tbl_add_building_info b ON b.bldid=u.building_id WHERE r.reserve_id=".$reservation_id." AND r.lead_id=".(int)$_POST['txtpersonname']." AND r.status='active' AND r.history_to_date>=CURDATE() AND ".get_complex_query('b').' FOR UPDATE',$link);
      $reservation_row=mysql_fetch_assoc($reservation_guard);
      $converted=gateway_deal_query('SELECT call_checklist_id FROM tbl_call_checklist WHERE reservation_id='.$reservation_id.' AND direct_lead=1 LIMIT 1 FOR UPDATE',$link);
      if(!$reservation_row || mysql_num_rows($converted)) {
        gateway_deal_query('ROLLBACK',$link);$gatewayDealTransaction=false;
        redirectTo(WEB_URL.'booking/reservation_list.php?m=locked');die();
      }
      foreach(array('txtchecklistname'=>'txtchecklistname','txtchecklisthistory_company'=>'txtchecklisthistory_company','remarkhistory'=>'remarkhistory','hdn_compl'=>'complex','hdn_sub_div'=>'ddlFloorNo','hdn_unit'=>'ddlUnitNo','ddlUnitNo'=>'ddlUnitNo','historystatus'=>'historystatus') as $post_field=>$saved_field) {
        $_POST[$post_field]=mysql_real_escape_string((string)$reservation_row[$saved_field],$link);
      }
      $saved_type=strtolower((string)$reservation_row['reservation_type']);
      $conversion_type=in_array($saved_type,array('sale','sales','deal'),true) ? 'deal' : (in_array($saved_type,array('rent','rental'),true) ? 'rental' : $saved_type);
      $_POST['deal_rental']=$conversion_type;$_POST['dealType']=$conversion_type;
      foreach(array('historydate','history_to_date') as $date_field) {
        if(empty($_POST[$date_field]))$_POST[$date_field]=mysql_real_escape_string((string)$reservation_row[$date_field],$link);
        $parsed=DateTime::createFromFormat('!Y-m-d',$_POST[$date_field]);
        if(!$parsed || $parsed->format('Y-m-d')!==$_POST[$date_field])throw new InvalidArgumentException('Enter valid reservation dates.');
      }
      if($_POST['historydate']>$_POST['history_to_date'])throw new InvalidArgumentException('From Date must be earlier than or the same as To Date.');
    }
    $deal_referral_type='';$deal_referral_id=0;
    if(empty($_POST['checklistid'])) {
      $parent_result=gateway_deal_query('SELECT referred_by_type,referred_by_id FROM tbl_call_checklist WHERE call_checklist_id='.(int)$_POST['txtpersonname'].' AND COALESCE(is_delete,0)<>1',$link);
      $parent=mysql_fetch_assoc($parent_result);
      if(!$parent)throw new InvalidArgumentException('Choose an existing lead.');
      $deal_referral_type=mysql_real_escape_string((string)$parent['referred_by_type'],$link);
      $deal_referral_id=(int)$parent['referred_by_id'];
    }
    $reservation_redirect_url = WEB_URL . 'booking/reservation_list.php?m='.(empty($_POST['checklistid']) ? 'add' : 'up');

    if(isset($_POST['txtsalesperson']) && $_POST['txtsalesperson']) {
    } else {
      $_POST['txtsalesperson'] = 0;
    }

    if(isset($_POST['txtagent']) && $_POST['txtagent']) {
    } else {
      $_POST['txtagent'] = 0;
    }

    if(isset($_POST['txtidtypes']) && $_POST['txtidtypes']) {
    } else {
      $_POST['txtidtypes'] = 0;
    }

    if(isset($_POST['txtBPincode']) && $_POST['txtBPincode']) {
    } else {
      $_POST['txtBPincode'] = 0;
    }

    if(isset($_POST['txtassignedby']) && $_POST['txtassignedby']) {
    } else {
      $_POST['txtassignedby'] = 0;
    }

    if(isset($_POST['direct_deal']) && $_POST['direct_deal']) {
    } else {
      $_POST['direct_deal'] = 1;
    }

    if(isset($_POST['deal_rental']) && $_POST['deal_rental']) {
      $_POST['historytypes'] = $_POST['deal_rental'];
    }

    // A reservation already has a type.  The form used to leave dealType empty
    // when converting a reservation, which violates tbl_call_checklist.deal_type
    // and was then misleadingly reported as a generic mandatory-field error.
    if (empty($_POST['dealType']) && !empty($_POST['deal_rental'])) {
      $_POST['dealType'] = $_POST['deal_rental'];
    }

    $valid_deal_types = array('rental', 'deal', 'hotel');
    $dateofbirth = date("Y-m-d", strtotime($_POST['txtdob']));
    $missing_fields = array();
    if (empty($_POST['txtpersonname'])) {
      $missing_fields[] = 'Name';
    }
    if (empty($_POST['txtmobile'])) {
      $missing_fields[] = 'Contact Number';
    }
    if (empty($_POST['dealType']) || !in_array($_POST['dealType'], $valid_deal_types, true)) {
      $missing_fields[] = 'Deal Type';
    }

    if (!empty($missing_fields)) {
      $msg = 'Please complete: ' . implode(', ', $missing_fields) . '.';
    } else if ($_POST['checklistid'] == '') {

    $last_chk_list_res = gateway_deal_query("SELECT * FROM tbl_checklist_history Order By checlist_his_id DESC LIMIT 1",$link);
    if($last_chk_list_row = mysql_fetch_array($last_chk_list_res)) {
      $last_chk_list = $last_chk_list_row['checklist_lead_id'];
    }
    
    
    $query = gateway_deal_query("SELECT * from prefix_settings a where a.menu_name= 'leads' AND a.uid= '".$user_id."'",$link); 
    $p_data = mysql_fetch_array($query);
    //die(print_r($p_data));
    
    //die();
                
    $year = date('Y');
    $max_id = $p_data ? $p_data['scode'] : "000001";
    $max_st = $p_data ? $p_data['prefix'] .'/' : "LEAD/";
    $max_st = $max_st.$year.'-';
    $new_checklist_lead_id = $max_st.$max_id;
    if($last_chk_list) {
      $max = $last_chk_list;
      // echo $max;
      if(($max)) {
          $max_no = substr($max, 10);
          $max_y = substr($max, 5);
          $max_yr = explode('-', $max_y);

          if(isset($max_yr[0]) && $year == $max_yr[0]) {
            $increment = (int)$max_no + 1;
            $new_checklist_lead_id = $max_st.sprintf("%06d", $increment);
          }
      }
    }

        $accs_qry = gateway_deal_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
        if($_SESSION['login_type'] != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if($accs_row['add'] == 1) {      
            } else {
              throw new InvalidArgumentException('You do not have permission to change deals.');
            }
          } else {
            throw new InvalidArgumentException('You do not have permission to change deals.');
          }
        }
             
        $sqlquery= "INSERT INTO tbl_call_checklist(user_id,checklist_salutation,checklist_name,guest_name,agency,employee,checklist_contact_no,checklist_alter_mobile,checklist__email,checklist_password,added_date,checklist_status,lead_dob, lead_company_name, lead_nationality, lead_id_type, lead_id_no, lead_address, lead_city, lead_state, lead_country, lead_pincode, lead_bank, lead_account_no,lead_assigned_by,status_remark,checklist_hot_cold_warm,checklist_source,checklist_contact_type,agency_representative_id,direct_deal,direct_lead,deal_type,lead_id,reservation_id,referred_by_type,referred_by_id) values('$user_id','$_POST[txtsalutation]','$_POST[selectedOptionText]','$_POST[guest_name]','$_POST[txtagent]','$_POST[txtsalesperson]','$_POST[txtmobile]','$_POST[txtaltermobile]','$_POST[txtemail]','','".date('Y-m-d')."','$_POST[txtcheckstatus]','$dateofbirth','$_POST[txtcompany]','$_POST[txtnationality]','$_POST[txtidtypes]','$_POST[txtidno]','$_POST[txtaddress]','$_POST[txtBCity]','$_POST[txtBState]','$_POST[txtBCountry]','$_POST[txtBPincode]','$_POST[txtbankname]','$_POST[txtaccountno]','$_POST[txtassignedby]','$_POST[checklistnote]','$_POST[hotflag]','$_POST[txtsource]','$_POST[txtleadcontacttype]',0,'$_POST[direct_deal]',1,'$_POST[dealType]','$_POST[txtpersonname]','$_POST[reserve_no]','$deal_referral_type','$deal_referral_id')";
        //echo $sqlquery;die;
        if($_POST['reserve_no']){
            // echo "<pre>";
            // print_r($_POST); die;
            $ddlUnitNo = empty($_POST['ddlUnitNo']) ? "NULL" : "'" . mysql_real_escape_string($_POST['ddlUnitNo']) . "'";

            $sql = "UPDATE reservation SET  historydate = '" . mysql_real_escape_string($_POST['historydate']) . "', history_to_date = '" . mysql_real_escape_string($_POST['history_to_date']) . "' WHERE reserve_id = " . mysql_real_escape_string($_POST['reserve_no']) . "";
            //die($sql);
            gateway_deal_query($sql, $link);
        }
       $query= gateway_deal_query($sqlquery,$link);
       //die($sqlquery);
        if($query)
        {
           $last_id = mysql_insert_id();
          
            if(isset($_POST['historydate']) && $_POST['historydate']) {
              $_POST['historydate'] = date('Y-m-d', strtotime($_POST['historydate']));
            } else {
              $_POST['historydate'] = date('Y-m-d');
            }

            if(isset($_POST['history_to_date']) && $_POST['history_to_date']) {
              $_POST['history_to_date'] = date('Y-m-d', strtotime($_POST['history_to_date']));
            } else {
              $_POST['history_to_date'] = date('Y-m-d');
            }

            if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {} else {
              $_POST['ddlUnitNo'] = 0;
            }

            if(isset($_POST['txtstage']) && $_POST['txtstage']) {} else {
              $_POST['txtstage'] = 0;
            }
//  echo "<pre>";
//               print_r($_POST); die;
            $sql_callp = "INSERT INTO tbl_checklist_history(checklist_forin_id,history_type,history_date,history_to_date,reservation_no,histor_building,history_floor,history_unit,history_stage,history_remark,history_status,checklisthistory_name,checklisthistory_company) values('$last_id','$_POST[historytypes]','$_POST[historydate]','$_POST[history_to_date]','$_POST[reservation_no]','$_POST[hdn_compl]','$_POST[hdn_sub_div]','$_POST[hdn_unit]','$_POST[txtstage]','$_POST[remarkhistory]','$_POST[historystatus]','$_POST[txtchecklistname]','$_POST[txtchecklisthistory_company]')";
           //echo $sql_callp;die;

           if(gateway_deal_query($sql_callp,$link)){
               
            //update unit status
            ////////////////////////
            //mysql_close($link);
            $sql_callp_last_id = mysql_insert_id();
            $sqllead_cp="UPDATE `tbl_checklist_history` set checklist_lead_id = '".$new_checklist_lead_id."' where checlist_his_id= '".$sql_callp_last_id."'";  
            gateway_deal_query($sqllead_cp,$link);

              if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                if($_POST['historystatus'] == "confirmed") {
                  $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['ddlUnitNo']."'";  
                  gateway_deal_query($sqllead_unt_up,$link);
                } else if($_POST['historystatus'] == "reserved") {
                  $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '4' where uid= '".$_POST['ddlUnitNo']."'";  
                  gateway_deal_query($sqllead_unt_up,$link);
                }
              }
          } else {
            $msg="Error in Lead plan Adding";
          }
          
          
             $socialcount=count($_POST['txtsocialname']);
             $socialname=$_POST['txtsocialname'];
             $sociallink=$_POST['txtsociallink'];
             $socialstatus = 'active';
                  
            for($i=0;$i<$socialcount;$i++)
            {
              if($socialname[$i]!='')
              {
                
               $socialsql = "INSERT INTO `tbl_lead_social_media`(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES ('".$last_id."','$socialname[$i]','$sociallink[$i]','$socialstatus')";
            
              $result=gateway_deal_query($socialsql,$link); 


              }
              

            }
          $msg="Added Successfully";
            gateway_deal_query('COMMIT',$link);$gatewayDealTransaction=false;
        redirectTo($reservation_redirect_url);
            die();
        }
        else
        {
          error_log('Could not create deal: ' . mysql_error($link));
          $msg="Could not create the deal. Please verify the submitted details and try again.";
        }
    }else{
      $accs_qry = gateway_deal_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
      if($_SESSION['login_type'] != 5) {
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if($accs_row['edit'] == 1) {      
          } else {
            throw new InvalidArgumentException('You do not have permission to change deals.');
          }
        } else {
          throw new InvalidArgumentException('You do not have permission to change deals.');
        }
      }

        $sqlupdate="UPDATE tbl_call_checklist SET checklist_salutation = '$_POST[txtsalutation]', checklist_name = '$_POST[selectedOptionText]', guest_name = '$_POST[guest_name]',checklist_contact_no='$_POST[txtmobile]',checklist_alter_mobile='$_POST[txtaltermobile]',checklist__email='$_POST[txtemail]',agency='$_POST[txtagent]',employee='$_POST[txtsalesperson]',checklist_status='$_POST[txtcheckstatus]',lead_dob='$dateofbirth',lead_company_name='$_POST[txtcompany]',lead_nationality='$_POST[txtnationality]',lead_id_type='$_POST[txtidtypes]',lead_id_no='$_POST[txtidno]',lead_address='$_POST[txtaddress]',lead_city='$_POST[txtBCity]',lead_state='$_POST[txtBState]',lead_country='$_POST[txtBCountry]',lead_pincode ='$_POST[txtBPincode]',lead_bank='$_POST[txtbankname]',lead_account_no='$_POST[txtaccountno]',lead_assigned_by='$_POST[txtassignedby]',status_remark='$_POST[checklistnote]',checklist_hot_cold_warm='$_POST[hotflag]',checklist_source='$_POST[txtsource]',checklist_contact_type='$_POST[txtleadcontacttype]',deal_type='$_POST[dealType]',direct_deal='$_POST[direct_deal]' WHERE call_checklist_id='$_POST[checklistid]'";
        // echo $sqlupdate;die();

      if($query= gateway_deal_query($sqlupdate,$link)) {
        if(isset($_GET['edit'])){
        } else {
          if(isset($_POST['historydate']) && $_POST['historydate']) {
            $_POST['historydate'] = date('Y-m-d', strtotime($_POST['historydate']));
          } else {
            $_POST['historydate'] = date('Y-m-d');
          }

          if(isset($_POST['history_to_date']) && $_POST['history_to_date']) {
            $_POST['history_to_date'] = date('Y-m-d', strtotime($_POST['history_to_date']));
          } else {
            $_POST['history_to_date'] = date('Y-m-d');
          }

          if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {} else {
            $_POST['ddlUnitNo'] = 0;
          }

          if(isset($_POST['txtstage']) && $_POST['txtstage']) {} else {
            $_POST['txtstage'] = 0;
          }

          if($_POST['leadhisid']=='') {
             
            $sql_callp = "INSERT INTO tbl_checklist_history(checklist_forin_id,history_type,history_date,history_to_date,reservation_no,histor_building,history_floor,history_unit,history_stage,history_remark,history_status,checklisthistory_name,checklisthistory_company) values('$_POST[checklistid]','$_POST[historytypes]','$_POST[historydate]','$_POST[history_to_date]','$_POST[reservation_no]','$_POST[complex]','$_POST[ddlFloorNo]','$_POST[ddlUnitNo]','$_POST[txtstage]','$_POST[remarkhistory]','$_POST[historystatus]','$_POST[txtchecklistname]','$_POST[txtchecklisthistory_company]')";
            // echo $sql_callp;die;

            if(gateway_deal_query($sql_callp,$link)){
              //update unit status
              ////////////////////////
              //mysql_close($link);
              $sql_callp_last_id = mysql_insert_id();
              $sqllead_cp="UPDATE `tbl_checklist_history` set checklist_lead_id = '".$new_checklist_lead_id."' where checlist_his_id= '".$sql_callp_last_id."'";  
              gateway_deal_query($sqllead_cp,$link);

                if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                  if($_POST['historystatus'] == "confirmed") {
                    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['ddlUnitNo']."'";  
                    gateway_deal_query($sqllead_unt_up,$link);
                  } else if($_POST['historystatus'] == "reserved") {
                    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '4' where uid= '".$_POST['ddlUnitNo']."'";  
                    gateway_deal_query($sqllead_unt_up,$link);
                  }
                }
            }
          } else {
            if(isset($_GET['renew'])){
              $sql_callp_up="UPDATE tbl_checklist_history SET history_date = '$_POST[historydate]', history_to_date = '$_POST[history_to_date]' WHERE checlist_his_id='$_POST[leadhisid]'";
            } else {
              $sql_callp_up="UPDATE tbl_checklist_history SET history_date = '$_POST[historydate]', history_to_date = '$_POST[history_to_date]', reservation_no = '$_POST[reservation_no]', histor_building = '$_POST[complex]', history_floor = '$_POST[ddlFloorNo]',history_unit='$_POST[ddlUnitNo]',history_type='$_POST[historytypes]',history_remark='$_POST[remarkhistory]',history_status='$_POST[historystatus]',checklisthistory_name='$_POST[txtchecklistname]',checklisthistory_company='$_POST[txtchecklisthistory_company]' WHERE checlist_his_id='$_POST[leadhisid]'";
            }
            // echo $sql_callp_up;die;

            if(gateway_deal_query($sql_callp_up,$link)){
                if(isset($_POST['hdn_unit']) && $_POST['hdn_unit']) {
                  if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                    if($_POST['hdn_unit'] != $_POST['ddlUnitNo']) {
                      $sqllead_unt_up11="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$_POST['hdn_unit']."'";  
                      gateway_deal_query($sqllead_unt_up11,$link);
                    }
                  }
                }

                if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                  if($_POST['historystatus'] == "confirmed") {
                    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['ddlUnitNo']."'";  
                    gateway_deal_query($sqllead_unt_up,$link);
                  } else if($_POST['historystatus'] == "reserved") {
                    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '4' where uid= '".$_POST['ddlUnitNo']."'";  
                    gateway_deal_query($sqllead_unt_up,$link);
                  }
                }
            }
          }
        }
      
        $socialcount=count($_POST['txtsocialname']);
        $socialname=$_POST['txtsocialname'];
        $sociallink=$_POST['txtsociallink'];
        $socialstatus = 'active';
        $record = $_POST['primaryidsocial'];
            
        for($i=0;$i<$socialcount;$i++) {     
          if($record[$i]==''){
              $socialsql = "INSERT INTO `tbl_lead_social_media`(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES ('".$_POST[checklistid]."','$socialname[$i]','$sociallink[$i]','$socialstatus')";
          }else{
              $socialsql="UPDATE tbl_lead_social_media SET lead_social_social_name = '$socialname[$i]', lead_social_link='$sociallink[$i]' WHERE lead_social_id='$record[$i]'";
          }
      
          $result=gateway_deal_query($socialsql,$link);
        }
        $msg="Updated Successfully";
        gateway_deal_query('COMMIT',$link);$gatewayDealTransaction=false;
        redirectTo($reservation_redirect_url);
        die();
      } else {
        $msg="Error in Update";
      }
    }
    if($gatewayDealTransaction) { gateway_deal_query('ROLLBACK',$link);$gatewayDealTransaction=false; }
    } catch(Exception $e) {
      if($gatewayDealTransaction)mysql_query('ROLLBACK',$link);
      error_log('Gateway deal save failed: user='.(int)$user_id.' reservation='.(isset($_POST['reserve_no']) ? (int)$_POST['reserve_no'] : 0).' error='.$e->getMessage());
      $msg=$e instanceof InvalidArgumentException ? $e->getMessage() : 'Unable to save the deal. Please try again or contact support.';
    }
  }

$renew_stss = '';

if(isset($_GET['cc_id'])){
  $form_url = WEB_URL . "booking/add_deal.php?cc_id=".$_GET['cc_id'];
  $resulting = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='$_GET[cc_id]'",$link);;
 
  $rowcheck = mysql_fetch_array($resulting);
  $direct_deal=$rowcheck['direct_deal'];
  $salutationss=$rowcheck['checklist_salutation'];
  $names=$rowcheck['checklist_name'];
  $guest_name=$rowcheck['guest_name'];
  $positionss=$rowcheck['checklist_position'];
  $contactno=$rowcheck['checklist_contact_no'];
  $altercontact=$rowcheck['checklist_alter_mobile'];
  $email=$rowcheck['checklist__email'];
  $getid=$rowcheck['call_checklist_id'];
  $agency =$rowcheck['agency'];
  $employee=$rowcheck['employee'];
   $address=$rowcheck['address'];
   $checkstate = $rowcheck['checklist_status'];
    $dob=date("d-m-Y", strtotime($rowcheck['lead_dob']));
    $companyname=$rowcheck['lead_company_name'];
    $nationality=$rowcheck['lead_nationality'];
    $idtype=$rowcheck['lead_id_type'];
    $idno=$rowcheck['lead_id_no'];
    $address=$rowcheck['lead_address'];
    $city=$rowcheck['lead_city'];
    $state=$rowcheck['lead_state'];
    $country=$rowcheck['lead_country'];
    $pincode=$rowcheck['lead_pincode'];
    $bankname=$rowcheck['lead_bank'];
    $accountno=$rowcheck['lead_account_no'];
    $leadassignedby = $rowcheck['lead_assigned_by'];
    $leadremark=$rowcheck['status_remark'];
    $leadhotflag=$rowcheck['checklist_hot_cold_warm'];
    $representid=$rowcheck['agency_representative_id'];
    $dealType = $rowcheck['deal_type'];

    $resulting_his = mysql_query("SELECT * FROM tbl_checklist_history WHERE checklist_forin_id='$_GET[cc_id]'",$link);
    $rowcheck_his = mysql_fetch_array($resulting_his);
    if($rowcheck_his) {
      $leadhisid = $rowcheck_his['checlist_his_id'];
      $txtchecklistname = $rowcheck_his['checklisthistory_name'];
      $txtchecklisthistory_company = $rowcheck_his['checklisthistory_company'];
      $historytypes = $rowcheck_his['history_type'];
      $historydate = $rowcheck_his['history_date'];
      $history_to_date = $rowcheck_his['history_to_date'];
      $complex = $rowcheck_his['histor_building'];
      $ddlFloorNo = $rowcheck_his['history_floor'];
      $ddlUnitNo = $rowcheck_his['history_unit'];
      $historystatus = $rowcheck_his['history_status'];
      $remarkhistory = $rowcheck_his['history_remark'];
      $reservation_no = $rowcheck_his['reservation_no'];

      if(isset($_GET['renew'])){
        $historydate = $rowcheck_his['history_to_date'];
        $history_to_date = '';
        $renew_stss = 'style="display:none;"';
      }
    }
}

if(isset($_GET['unit']) && $_GET['unit']){
  $un_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.uid=".$_GET['unit']); 
  if($un_row_qry = mysql_fetch_array($un_result_qry)){
    $complex = $un_row_qry['building_id'];
    $ddlFloorNo = $un_row_qry['building_floor_id'];
    $ddlUnitNo = $un_row_qry['uid'];
  }
}

 ?>
<section class="content-header">
  <?php if(isset($_GET['cc_id'])){ ?>
    <h1>Edit Deal</h1>
  <?php } else { ?>
    <h1>Add Deal</h1>
  <?php } ?>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>

    <?php if(isset($_GET['cc_id'])){ ?>
      <li class="active">Edit Deal</li>
    <?php } else { ?>
      <li class="active">Add Deal</li>
    <?php } ?>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info input-main">
      <div class="box-header">
      </div>
      <form onSubmit="return validateMe();" id="checklistform" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
      <input type="hidden" name="checklistid" value="<?php echo $getid; ?>">
    
        <div class="box-body">
          <span style="color: red;">
            <?php echo $msg; ?>
          </span>
          <div id="errobookingmessage">
          </div>

          <!-- <div class="form-group">
              <label for="customer">Customer :</label>
              
              <select  name="customer" id="customer">
                <option value="">Select Customer</option>
                <?php $cust_qry = mysql_query("SELECT * FROM customer",$link);
                while ($row_cust = mysql_fetch_array($cust_qry)) { ?>
                  <option value="<?php echo $row_cust['cust_id'] ?>"><?php echo $row_cust['cust_name']; ?></option>
                <?php  } ?>
                <option value="add">Enter New Customer</option>
              </select>
          </div> -->              
        
        <input type="hidden" name="direct_deal" value="1">

        <div class="form-group">
              <label for="txtsalutation">Salutation :</label>
              <?php $salutaion = array('Mr','Ms','Dr') ?>
              <select  name="txtsalutation" id="txtsalutation">
                <?php foreach($salutaion as $salut) { ?>
                <option value="<?php echo $salut ?>" <?php if($salutationss==$salut){echo 'selected';}?> >
                  <?php echo $salut; ?>
                </option>
              <?php } ?>
              </select>

              <input type="hidden" name="direct_deal" value="1">
              
        </div>
         <div class="form-group">
    <label for="txtpersonname"><span style="color:red;">*</span>Name :</label>
    <select name="txtpersonname" id="txtpersonname" class="select2-example" required>
        <option value="">--Choose Name--</option>
        <?php

        $result = mysql_query("SELECT call_checklist_id , checklist_salutation, checklist_name FROM tbl_call_checklist WHERE direct_lead = 2 AND is_delete = 0", $link);

        $currentName = isset($_GET['name']) ? $_GET['name'] : '';
        
        while ($row = mysql_fetch_assoc($result)) {
            $optionText = htmlspecialchars($row['checklist_name']);
            $selected = ($currentName == $row['lead_id']) ? 'selected' : '';
            echo '<option value="' . htmlspecialchars($row['call_checklist_id']) . '"' . $selected . '>' . $optionText . '</option>';
        }
        ?>
    </select>
    <input type="hidden" id="selectedOptionText" name="selectedOptionText" value="">

</div>



        <div class="form-group">
              <label for="guest_name"><span style="color:red;"></span>Name of the Guest :</label>
              <input type="text" name="guest_name" value="<?php echo $guest_name; ?>" id="guest_name"/>
        </div>

<!--     <div class="form-group">
          <label for="txtposition">Position :</label>
          <?php //$positions = array('Chairman','Internal Manager','Finance Manager','Accounting Manager','HR & Administration','IT Manager','Marketing Manager','Sales Manager','Sales','Construction Manager','Govt Officer','Sales Agent') ?>
          <select  name="txtposition" id="txtposition">
            <?php //foreach($positions as $position) { ?>
            <option value="<?php //echo $position ?>" <?php //if($positionss==$position){echo 'selected';}?>>
              <?php //echo $position; ?>
            </option>
          <?php //} ?>
          </select>
          
    </div> -->
        
    <div class="form-group">
          <label for="txtagent"> Agent :</label>
          <select name="txtagent" id="txtagent" class="form-control">
            <option value="">--Choose Agent--</option>
            <?php 
            $rs = mysql_query("SELECT * FROM tbl_add_agency order by fid ASC",$link);
          while($rows = mysql_fetch_array($rs)){?>
            <option <?php if($agency == $rows['fid']){echo 'selected';}?> value="<?php echo $rows['fid'];?>"><?php echo $rows['floor_no'];?></option>
            <?php } ?>
          </select>
        </div>



    <div class="form-group">
        <label for="dealType"><span style="color:red;">*</span> Select Deal Type :</label>
                        <select name="dealType" id="dealType" class="form-control" required>
                          <option value="">Select Deal Type</option>

                          <option value="rental" <?php if($dealType=='rental'){echo 'selected';} ?>> Rental </option>
                          <option value="deal" <?php if($dealType=='deal'){echo 'selected';} ?>>Deal</option>
                        </select>

                        <span class="gj_chk_deal_rental_error" style="color: red;"></span>
                    </div>
      <div class="form-group">
          <label for="txtFname"><span style="color:red;">*</span>Contact Number</label>
          <input type="number" name="txtmobile" value="<?php echo $contactno; ?>" id="txtmobile" required="" />
        </div>
        <div class="form-group">
          <label for="txtFname">Alternate Mobile</label>
          <input type="number" name="txtaltermobile" value="<?php echo $altercontact; ?>" id="txtaltermobile"  />
        </div>
    
        <div class="form-group">
          <label for="txtFPrice">Email</label>
          <input type="email" name="txtemail" value="<?php echo $email; ?>" id="txtemail" />
        </div>
        
        
        
        
        <div class="form-group">
          <label for="txtFPrice">Date of Birth</label>
          <input type="text" name="txtdob" value="<?php echo $dob; ?>" id="dobnew" />
        </div>
        
        <div class="form-group">
          <label for="txtFPrice">Company Name</label>
          <input type="text" value="<?php echo $companyname; ?>" name="txtcompany" value="" id="txtcompany" />
        </div>
        
        
          <div class="form-group">
          <label for="txtnationality">Nationality</label>
          <select name="txtnationality">
            <?php 
              $rs_cnty = mysql_query("SELECT * FROM country order by id ASC",$link);

              while($rows_cnty = mysql_fetch_array($rs_cnty)){?>
                <option <?php if($nationality == $rows_cnty['nicename']){echo 'selected';}else if($rows_cnty['nicename'] == 'Cambodia'){echo 'selected';}   ?> value="<?php echo $rows_cnty['nicename'];?>"><?php echo $rows_cnty['nicename'];?></option>
            <?php } ?>              
          </select>
         
        </div>
        
         <div class="form-group">
          <label for="txtFPrice">Id Type</label>
          <select name="txtidtypes">
              <option value="">
                  Select
              </option>
              <option value="1" <?php if($idtype=='1'){echo 'selected';} ?>>
                  National Id
              </option>
              <option value="2" <?php if($idtype=='2'){echo 'selected';} ?>>
                  Passport
              </option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="txtidno">Id No 
        
       </label>
          <input type="text" value="<?php echo $idno; ?>" name="txtidno" value="" id="txtidno" />
        </div>
        
        
        <div class="form-group">
          <label for="txtidno">Address</label>
          <textarea id="txtaddress" name="txtaddress">
              <?php echo $address; ?>
          </textarea>
        </div>
        
        <div class="form-group">
          <label for="txtBCity">City :</label>
          <input type="text" name="txtBCity" id="txtBCity" class="form-control" value="<?php echo $city; ?>">
        </div>
        
        <div class="form-group">
          <label for="txtBState">State/province :</label>
          <!-- <select name="txtBState" id="txtBState" class="form-control" required="required">
            <option value="">--Select State--</option>
       <option value="Phnom Penh" <?php if($state=='Phnom Penh'){echo 'selected';} ?>> Phnom Penh</option>
       <option value="Banteay Meanchey" <?php if($state=='Banteay Meanchey'){echo 'selected';} ?>> Banteay Meanchey Province</option>
       <option value="Battambang Province" <?php if($state=='Battambang Province'){echo 'selected';} ?>>Battambang Province</option>
       <option value="Kampong Cham Province" <?php if($state=='Kampong Cham Province'){echo 'selected';} ?>> Kampong Cham Province</option>
           
          </select> -->

          <input type="text" name="txtBState" id="txtBState" class="form-control" value="<?php echo $state; ?>">
        </div>
        
        <div class="form-group">
          <label for="txtBCountry">Country :</label>
          <!-- <select name="txtBCountry">
              
              <option value="Cambodia" <?php if($country=='Cambodia'){echo 'selected';} ?> >
                  Cambodia
              </option>
              
          </select> -->

          <input type="text" name="txtBCountry" id="txtBCountry" class="form-control" value="<?php echo $country; ?>">
             
        </div>
        
        <div class="form-group">
          <label for="txtBPincode">Pincode :</label>
          <input type="text" name="txtBPincode" id="txtBPincode" class="form-control"  value="<?php echo $pincode; ?>">
        </div>
        
        
        <div class="form-group">
          <label for="txtbankname">Bank Name :</label>
          <input type="text" name="txtbankname" id="txtbankname" class="form-control" value="<?php echo $bankname; ?>">
        </div>
        
        
        <div class="form-group">
          <label for="txtaccountno">Bank Account No :</label>
          <input type="text" name="txtaccountno" id="txtaccountno" class="form-control" value="<?php echo $accountno; ?>">
        </div>
        
        
       
    
        
        
 <div class="form-group">
    <label for="txtsalesperson">Assigned Sales Person:</label>
    <select name="txtsalesperson" id="txtsalesperson" class="form-control">
        <option value="">--Choose Sales Person--</option>
        <?php 
        $rs = mysql_query("SELECT * FROM tbl_add_employee ORDER BY e_name ASC", $link);
        while($rows = mysql_fetch_array($rs)) {
            echo '<option value="' . htmlspecialchars($rows['eid']) . '">' . htmlspecialchars($rows['e_name']) . '</option>';
        }
        ?>
    </select>
</div>

        
        
         <?php if($_SESSION['login_type']=='3'){ 
              
                    $loggedemployee =  $_SESSION['objLogin']['user_id'];
              }else{
                  $loggedemployee='';
              } ?>
              
                        
                        <div class="form-group">
    <label for="txtassignedby">Assigned By :</label>
    <select name="txtassignedby" id="txtassignedby">
        <?php 
        $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC");
        while($emp = mysql_fetch_array($employees)) {
            $selected = (isset($_GET['id']) && $emp['eid'] == $leadassignedby) || (!isset($_GET['id']) && $emp['eid'] == $loggedemployee) ? 'selected' : '';
            echo '<option value="' . htmlspecialchars($emp['eid']) . '" ' . $selected . '>' . htmlspecialchars($emp['e_name']) . '</option>';
        }
        ?>
    </select>
</div>


                      <div class="form-group textlozrz">
                          <label class="jibnix"> Choose Plan :</label>
                      <div class="bordollz">    
                        <label for="txthotflag"><input <?php if($leadhotflag=='hot'){echo 'checked'; } ?> value="hot" name="hotflag" type="radio"> Hot</label>
                        <label for="txthotflag"><input <?php if($leadhotflag=='warm'){echo 'checked'; } ?>  value="warm" name="hotflag" type="radio"> Warm</label>
                        <label for="txthotflag"><input <?php if($leadhotflag=='cold'){echo 'checked'; } ?>  value="cold" name="hotflag" type="radio"> Cold</label>
                        </div>
                      </div>




        
                     <div class="form-group">
                      <label for="checklistnote"> Remark :</label>
                      <input type="text" name="checklistnote" id="checklistnote" value="<?php echo $leadremark; ?>">
                    </div>
         
        <div class="form-group">
          <label for="txtcheckstatus"><span style="color:red;">*</span> Status :</label>
          <select name="txtcheckstatus" id="txtcheckstatus" class="form-control" required='' >
            <option <?php if('active' == $checkstate){echo 'selected';}?> value="active">Active</option>
            <option <?php if('suspended' == $checkstate){echo 'selected';}?> value="suspended">Suspended</option>
            
          </select>
        </div> 


        <div class="form-group">
                        <label for="txtFSqft">Source</label>
                         <select name="txtsource" id="txtsource" >
                             <?php 

                                      $sourcestatus = mysql_query("SELECT tbl_lead_source.* FROM tbl_lead_source ORDER BY tbl_lead_source.lead_source_id ASC"); 

                                     while($source = mysql_fetch_array($sourcestatus)){ ?>
                                        <option value="<?php echo $source['lead_source_id']; ?>">
                                          <?php echo $source['lead_source_name']; ?>
                                        </option>
                                      <?php } ?>
                      </select>
                      </div>


                       <div class="form-group">
                          <label for="txtleadcontacttype">Contact Type</label>
                          <select name="txtleadcontacttype">
                            <?php 

                            $contacttypes = mysql_query("SELECT tbl_lead_contact_type.* FROM tbl_lead_contact_type ORDER BY tbl_lead_contact_type.contact_type_id ASC"); 

                           while($contacttype = mysql_fetch_array($contacttypes)){ ?>
                              <option value="<?php echo $contacttype['contact_type_id']; ?>">
                                <?php echo $contacttype['contact_type_name']; ?>
                              </option>
                            <?php } ?>

                            
                          </select>

                  </div>
                  
        
         <div class="col-sm-12 box box-info box-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="text-align: left;">Manage social Links</th>
                        <th style="text-align: right;"><input type="button" class="add-row btn btn-primary" style="width: 27%;" value="Add Row">  
                        <th>
                            <button type="button" class="delete-row btn btn-danger">Delete Row</button></th>
                        </th>
                    </tr>         
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <table class="table table-bordered table-striped">
                                <tbody id="slot_details">
                                    <tr>
                                        <th>Sl. No.</th>
                                        <th>Social Name</th>
                                        <th>Social Link</th> 

                                    </tr> 
                                      
  <?php
//$pslotno=explode(',',$row['parking_slotno']);
 // $pslottype=explode(',',$row['parking_type']); 

                                    

   



   ?>
   
   
                         <?php  
                         
                         if(isset($_GET['id'])){
                         
                         $socialmedia = mysql_query("SELECT * FROM tbl_lead_social_media WHERE tbl_lead_social_media.lead_social_lead_id ='".$_GET['id']."'");


      while($socials = mysql_fetch_array($socialmedia)){  ?>
     <tr>                          
                                        <td>
                                            
                                            
                                            <input class="vipaxx" type='checkbox' name='record[]' value="<?php echo $socials['lead_social_id']; ?>"></td>
                                        <td><input type='hidden' name='primaryidsocial[]' value="<?php echo $socials['lead_social_id']; ?>">
                                            <input type="text" name="txtsocialname[]" value="<?php echo $socials['lead_social_social_name']; ?>"  class='form-control'  />
                                        </td>    
                                        <td>
                                            <input type="text" name="txtsociallink[]" class='form-control' value="<?php echo $socials['lead_social_link']; ?>" />    
                                        </td>
                                     
                     
                     
                                    </tr>

                                    <?php } }else{ ?>   
   
   
   
   
     <tr>                          
                                        <td>
                                            
                                            
                                            <input class="vipaxx" type='checkbox' name='record[]'><input class="vipaxx" type='hidden' name='primaryidsocial[]' value=''></td>
                                        <td>
                                            <input type="text" name="txtsocialname[]" class='form-control' value="" />
                                        </td>    
                                        <td>
                                            <input type="text" name="txtsociallink[]" class='form-control' value="" />    
                                        </td>
                                     
                     
                     
                                    </tr>

                                   <?php } ?>      
                             
                                </tbody>
                            </table>
                        </td>
                    </tr>         
                </tbody>
            </table></div>
                            


<div class="col-sm-12 box box-info box-body gj_lead_plansec_div">
    <?php
$lead_id = isset($_GET['lead_id']) ? $_GET['lead_id'] : '';
$reservation_no = isset($_GET['reserve_no']) ? $_GET['reserve_no'] : '';

$reservation_details = array(
    'reservation_no' => '',
    'txtchecklistname' => '',
    'txtchecklisthistory_company' => '',
    'historytypes' => '',
    'historydate' => '',
    'history_to_date' => '',
    'complex' => '',
    'ddlFloorNo' => '',
    'ddlUnitNo' => '',
    'historystatus' => '',
    'remarkhistory' => '',
    'leadhisid' => '',
);

if ($lead_id && $reservation_no) {
    $query = "SELECT * FROM reservation WHERE lead_id = $lead_id AND reserve_id = $reservation_no";
    $result = mysql_query($query);
    if ($row = mysql_fetch_array($result)) {
        if (strtolower((string)$row['status']) !== 'active' || $row['history_to_date'] < date('Y-m-d')) {
            redirectTo(WEB_URL . 'booking/reservation_list.php?m=locked');
            die();
        }
        $reservation_details = $row;
    }
} 
else if (isset($_GET['cc_id'])) {

    $cc_id = $_GET['cc_id'];
    $query = "SELECT reservation_id, lead_id FROM tbl_call_checklist WHERE call_checklist_id = $cc_id";
    $result = mysql_query($query);

    if ($row = mysql_fetch_array($result)) {
        $reservation_no = $row['reservation_id'];
        $lead_id = $row['lead_id'];

        $query = "SELECT * FROM reservation WHERE lead_id = $lead_id AND reserve_id = $reservation_no";
        $result = mysql_query($query);

        if ($row = mysql_fetch_array($result)) {
            $reservation_details = $row;
        }
    }
}
?>

<input class="form-control"  type="hidden" name="reserve_no" value="<?php echo $reservation_no ?>">
    <div class="toggleaddleadplandiv">
        <div class="box-body">
            <div class="divforleaddethead">
                <?php if(isset($_GET['cc_id'])){ ?>
                    Edit Reserved
                <?php } else { ?>
                    Reserved
                <?php } ?>
            </div>
            <div class="form-group">
                <label for="reservation_no"><span style="color:red;"></span>Reservation No :</label>
                <input class="form-control" readonly type="text" name="reservation_no" value="<?php echo $reservation_details['reservation_no']; ?>">
            </div> 
            <div class="form-group">
                <label for="txtchecklistname"><span style="color:red;">*</span>Name :</label>
                <input class="form-control" <?php if(isset($_GET['edit'])){ echo 'readonly'; } ?> type="text" name="txtchecklistname" value="<?php echo $reservation_details['txtchecklistname']; ?>" disabled>
            </div> 
            <div class="form-group">
                <label for="txtchecklisthistory_company"><span style="color:red;"></span>Company :</label>
                <input class="form-control" <?php if(isset($_GET['edit'])){ echo 'readonly'; } ?> type="text" name="txtchecklisthistory_company" disabled value="<?php echo $reservation_details['txtchecklisthistory_company']; ?>">
            </div>
            <div class="form-group">
                <label for="txtFBuilding"><span style="color:red;">*</span>Type :</label>
                <select class="form-control gj_historytypes" name="historytypes" disabled="">
                    <option value="">-- Choose Type --</option>
                    <option value="rental" <?php if($reservation_details['historytypes']=='rental'){echo 'selected';} ?>>Rental</option>
                    <option value="deal" <?php if($reservation_details['historytypes']=='deal'){echo 'selected';} ?>>Deal</option>
                </select>
            </div>
            <div class="form-group">
                <label for="historydate"><span style="color:red;">*</span>From Date :</label>
                <input id="historydate" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control" type="date" name="historydate" value="<?php echo $reservation_details['historydate']; ?>">
            </div>
            <div class="form-group">
                <label for="history_to_date"><span style="color:red;">*</span>To Date :</label>
                <input id="history_to_date" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control" type="date" name="history_to_date" value="<?php echo $reservation_details['history_to_date']; ?>">
            </div>
            <div class="form-group">
                <input type="hidden" name="hdn_compl" value="<?php echo $reservation_details['complex']; ?>" class="gj_hdn_compl">
                <label for="ddlbuilding">Complex :</label>
                <select name="complex" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> id="complex" class="form-control" disabled>
                    <option value="">--Select--</option>
                    <?php 
                    $result_complex = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC", $link);
                    while($row_complex = mysql_fetch_array($result_complex)) { ?>
                        <option <?php if($reservation_details['complex'] == $row_complex['bldid']){echo 'selected';}?> value="<?php echo $row_complex['bldid']; ?>"><?php echo $row_complex['name']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <input type="hidden" name="hdn_sub_div" value="<?php echo $reservation_details['ddlFloorNo']; ?>" class="gj_hdn_sub_div">
                <label for="ddlFloorNo"><span style="color:red;">*</span>Subdivision :</label>
                <select class="form-control" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> name="ddlFloorNo" id="ddlFloorNo" class="form-control" disabled>
                    <option value="">--Select--</option>
                    <?php 
                    if ($reservation_details['complex']) {
                        $result_floor = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$reservation_details['complex']."' order by tbl_building_floor.building_floor_id ASC", $link);
                        while ($row_floor = mysql_fetch_array($result_floor)) { ?>
                            <option <?php if($reservation_details['ddlFloorNo'] == $row_floor['building_floor_id']){echo 'selected';}?> value="<?php echo $row_floor['building_floor_id']; ?>"><?php echo $row_floor['floor_no']; ?></option>
                        <?php } 
                    } ?>
                </select>
            </div>
            <div class="form-group">
                <input type="hidden" name="hdn_unit" value="<?php echo $reservation_details['ddlUnitNo']; ?>" class="gj_hdn_unit">
                <label for="ddlUnitNo"><span style="color:red;">*</span>Unit :</label>
                <select name="ddlUnitNo" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> id="ddlUnitNo" class="form-control" disabled>
                    <option value="">--Select--</option>
                    <?php 
                    if ($reservation_details['ddlUnitNo']) {
                        $result_unit = mysql_query("SELECT * FROM tbl_add_unit WHERE uid='".$reservation_details['ddlUnitNo']."' order by uid ASC", $link);
                        while ($row_unit = mysql_fetch_array($result_unit)) { ?>
                            <option <?php if($reservation_details['ddlUnitNo'] == $row_unit['uid']){echo 'selected';}?> value="<?php echo $row_unit['uid']; ?>"><?php echo $row_unit['unit_no']; ?></option>
                        <?php } 
                    } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="txtFBuilding"><span style="color:red;">*</span>Status :</label>
                <select name="historystatus" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control" disabled>
                    <?php
                    $fromDate = DateTime::createFromFormat('d-m-Y', $reservation_details['historydate']);
                    $toDate = DateTime::createFromFormat('d-m-Y', $reservation_details['history_to_date']);
                    $today = new DateTime();
                    $status = 'Available';
                    if ($today >= $fromDate && $today <= $toDate) {
                        $status = 'Tenanted';
                    }
                    ?>
                    <option value="reserved"><?php echo $status; ?></option>
                </select>
            </div>
            <div class="form-group">
                <label for="txtFBuilding">Remarks :</label>
                <input class="leadtrhet form-control" <?php if(isset($_GET['edit'])){ echo 'readonly'; } ?> type="text" disabled name="remarkhistory" value="<?php echo $reservation_details['remarkhistory']; ?>">
            </div>
            <input type="hidden" name="leadhisid" id="leadhisid" value="<?php echo $reservation_details['leadhisid']; ?>">
            <input type="hidden" name="deal_rental" id="deal_rental_adrd" value="<?php echo $reservation_details['historytypes']; ?>">
        </div>
    </div>
</div>
        <div class="form-group buttonrightclass">
          <?php if(isset($_GET['cc_id'])){ ?>
            <input type="submit" name="submitchecklist" class=" btn-primary ouis ppp" value="Update"/>
          <?php } else { ?>
            <input type="submit" name="submitchecklist" class=" btn-primary ouis ppp" value="Add"/>
          <?php } ?>
        </div>
    
       </div>
       <!-- Modal -->
    <!--<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">-->
    <!--  <div class="modal-dialog   qwgfsgfafbn" role="document">-->
    <!--    <div class="modal-content anhsgrfsfss">-->
          <!-- <div class="modal-header">
    <!--        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>-->
    <!--        <button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
    <!--          <span aria-hidden="true">&times;</span>-->
    <!--        </button>-->
    <!--      </div> -->-->
    <!--        <div class="modal-body anhtfewfgxgzsza">-->
    <!--            <form id="gj_chk_deal_rental">-->
    <!--                <div class="form-group gj_chk_dr_div">-->
    <!--                    <select name="deal_rental_hdn" class="form-control gj_deal_rental">-->
    <!--                      <option value="">Select Deal Type</option>-->

    <!--                      <option value="rental" <?php if($historytypes=='rental'){echo 'selected';} ?>> Rental </option>-->
    <!--                      <option value="deal" <?php if($historytypes=='deal'){echo 'selected';} ?>>Deal</option>-->
    <!--                      <option value="hotel" <?php if($historytypes=='hotel'){echo 'selected';} ?>>Hotel</option>-->
    <!--                    </select>-->

    <!--                    <span class="gj_chk_deal_rental_error" style="color: red;"></span>-->
    <!--                </div>-->
    <!--            </form>-->
    <!--        </div>-->
          <!-- <div class="modal-footer">
    <!--        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
    <!--      </div> -->-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->

        
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>

<div id="gj_add_customer_model" class="anhlopquiop modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header orange_header">
        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
        <h3 class="modal-title">Add Customer</h3>
      </div>
      <!-- <div class="modal-body model_view" align="center">
         <div class="model_title"></div> 
      </div> -->
      <div class="modal-body">
        <div class="row">
          <div class="col-xs-12">
              <form id="gj_add_cust_form">
                  
             <div class="col-md-6 col-lg-6 col-xl-12">    
                <div class="form-group">
                    <label for="cust_salutation">Salutation :</label>
                    <?php $salutaion = array('Mr','Ms','Dr') ?>
                    <select  name="cust_salutation" id="cust_salutation">
                      <?php foreach($salutaion as $salut) { ?>
                      <option value="<?php echo $salut ?>">
                        <?php echo $salut; ?>
                      </option>
                    <?php } ?>
                    </select>                    
                </div>
             </div> 

             <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="cust_name">Name : <span style="color:red;">*</span> </label>
                      <input type="text" name="cust_name" value="" id="cust_name" required="" />
                </div>
                </div>
                
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                 
                <div class="form-group">
                      <label for="contact_no">Contact No : <span style="color:red;">*</span></label>
                      <input type="text" name="contact_no" value="" id="contact_no" required="" />
                </div>
                </div>
                
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 

                <div class="form-group">
                      <label for="alter_contact_no"> Alternate Contact No : <span style="color:red;">*</span></label>
                      <input type="text" name="alter_contact_no" value="" id="alter_contact_no" />
                </div>
                </div>

                  <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="address"> Address : <span style="color:red;">*</span></label>
                      <input type="text" name="address" value="" id="address" required="" />
                </div>
                </div>
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="cust_email"> Email : <span style="color:red;">*</span></label>
                      <input type="text" name="cust_email" value="" id="cust_email" required="" />
                </div>
                </div>
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="cust_dob"> DOB : <span style="color:red;">*</span></label>
                      <input type="date" name="cust_dob" value="" id="cust_dob" />
                </div>
                </div>
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="company_name"> Company Name : <span style="color:red;">*</span></label>
                      <input type="text" name="company_name" value="" id="company_name" />
                </div>
                </div>
                
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="city"> City : <span style="color:red;">*</span> </label>
                      <input type="text" name="city" value="" id="city" />
                </div>
                </div>
                
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                    <label for="state"> State/province : <span style="color:red;">*</span></label>
                    <input type="text" name="state" value="" id="state" />
                  </div>
                  </div>
                  
                  
                   <div class="col-md-6 col-lg-6 col-xl-12"> 
                   
                  <div class="form-group">
                    <label for="country">Country :</label>
                    <input type="text" name="country" value="Cambodia" id="country" />
                       
                  </div>
                  </div>
                  
                  
                   <div class="col-md-6 col-lg-6 col-xl-12"> 
                  <div class="form-group">
                    <label for="pincode">Pincode :</label>
                    <input type="text" name="pincode" id="pincode" class="form-control"  value="">
                  </div>
                  </div>
                  
                  
                   <div class="col-md-6 col-lg-6 col-xl-12"> 
                   
                  <div class="form-group">
                    <label for="bank">Bank Name :</label>
                    <input type="text" name="bank" id="bank" class="form-control" value="">
                  </div>
                  </div>
                  
                   <div class="col-md-6 col-lg-6 col-xl-12"> 
                   
                  <div class="form-group">
                    <label for="bank_acc_no">Bank Account No :</label>
                    <input type="text" name="bank_acc_no" id="bank_acc_no" class="form-control" value="">
                  </div>
                  </div>
                  
                 <div class="col-md-6 col-lg-6 col-xl-12">    

                <div class="form-group">
                    <button type="button" class="btn btn-primary gj_add_cust_but anadzbyuwqnz">Save</button>
                </div>
                </div>
                
                
              </form>              
          </div>
        </div>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
</div>

</section>
<style>
  input,select,textarea{
    width: 100%;
  }

</style>
<script>
  $(document).ready(function(){
        $('body').on('click', '.gj_add_cust_but', function(){
          var dataform = $('#gj_add_cust_form').serialize();

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/ajax_add_customer.php"; ?>',
            
            data: dataform,
            success: function(data){
              if(data == 1){
                alert('Add Successfully');
                location.reload();
              } else if(data == 3){
                alert('Email Already Exists');
              }else{
                alert('Added Failed');
              }
            },
           
          });
        });
    
        

        $('body').on('change', '#txtsource', function(){
          var sourceid = $(this).val();
          if(sourceid=='9'){
            $('.extemp').show();
            $('.extref').hide();
            //$('#txtreferalemployee').attr('required','');
           // $('#externalreferal').removeAttr('required');
          }else if(sourceid=='10'){
            $('.extemp').hide();
            $('.extref').show();
            //$('#externalreferal').attr('required','');
            //$('#txtreferalemployee').removeAttr('required');
          }
          else{
            $('.extemp').hide();
            $('.extref').hide();
            //$('#externalreferal').removeAttr('required');
            //$('#txtreferalemployee').removeAttr('required');
          }
         
        });
        });
</script>

<script type="text/javascript">
// For Adding and Deleting New Row start -----------------------------------------------------------
$(document).ready(function()
{  
    $(".add-row").click(function()
    {  
        var html  = "";
        html     += "<tr> <td><input class='vipaxx' type='checkbox' name='record[]' value=''><input type='hidden' name='primaryidsocial[]' value=''></td>";   
    html     += "<td><input type='text' name='txtsocialname[]' class='form-control' value=''/></td>"; 
        html     += "<td><input type='text' name='txtsociallink[]' class='form-control' value=''/></td>";
   
        html     += "</tr>";      
 
        $("table tbody#slot_details").append(html);
    });
 
    // Find and remove selected table rows
    $(".delete-row").click(function()
    {
        var row_count         = $("#slot_details").find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
            $("#slot_details").find('input[name="record[]"]').each(function()
            {
                if($(this).is(":checked"))
                {
                    $(this).parents("#slot_details tr").remove();
                }
            });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }
    }); 





}); 
// For Adding and Deleting New Row close ----------------------------------------------------------->

  $(function() {
    $('.historytime').timepicker();
  });
  $('#historydate5').val('<?= date('Y-m-d') ?>');

  $('body').on('change', '#complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#ddlFloorNo').html(data);
       
      },
     
    });
  });

  $('body').on('change', '#ddlFloorNo', function(){
      var floorid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : floorid},
      success: function(data){
        $('#ddlUnitNo').html(data);
       
      },
     
    });
  });

  $('body').on('change', '#customer', function(){
      var cust = $(this).val();
      if(cust == "add") {
        $('#gj_add_customer_model').modal('show');
      } else {
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/ajax_select_customer.php"; ?>',
          
          data: {cust : cust},
          dataType:"json",
          success: function(data){
            if(data) {
              $('#txtsalutation').val(data.salutation);
              $('#txtpersonname').val(data.cust_name);
              $('#txtmobile').val(data.contact_no);
              $('#txtaltermobile').val(data.alter_contact_no);
              $('#txtemail').val(data.cust_email);
              $('#dobnew').val(data.cust_dob);
              $('#txtcompany').val(data.company_name);
              $('#txtaddress').val(data.address);
              $('#txtBCity').val(data.city);
              $('#txtBState').val(data.state);
              $('#txtBCountry').val(data.country);
              $('#txtBPincode').val(data.pincode);
              $('#txtbankname').val(data.bank);
              $('#txtaccountno').val(data.bank_acc_no);
            }
           
          },     
        });
      }
  });
</script>

<script>
  if($('.gj_hdn_compl').val() && $('.gj_hdn_sub_div').val()) {
    var complex = $('.gj_hdn_compl').val();
    var floor = $('.gj_hdn_sub_div').val();

    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : complex, floor : floor},
      success: function(data){
        $('#ddlFloorNo').html(data); 

        if($('.gj_hdn_unit').val()) {
          var unit = $('.gj_hdn_unit').val();
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            
            data: {floorid : floor, unit : unit},
            success: function(data){
              $('#ddlUnitNo').html(data);           
            },
           
          });
        }        
      },             
    });
  }
</script>

<?php include('../footer.php'); ?>

<script>
 // $('#exampleModal').modal('show');

  $('body').on('change', '.gj_deal_rental', function(){
    if($(this).val()) {
      $('#deal_rental_adrd').val($(this).val());
      $('.gj_historytypes').val($(this).val());
      $('#exampleModal').modal('hide');
    }
  });

  <?php if(isset($historytypes) && $historytypes) {
    echo "$('#exampleModal').modal('hide');";
  } ?>

$(document).ready(function() {
    
    $('#txtpersonname').select2();
});

$(document).ready(function() {
    $('#txtpersonname').trigger('change');
    $('#txtpersonname').select2();

    // A conversion inherits its deal type from the reservation. Keep the
    // required, visible field in sync before the user submits the form.
    var reservationDealType = $('#deal_rental_adrd').val();
    if (reservationDealType && !$('#dealType').val()) {
        $('#dealType').val(reservationDealType);
    }

    function getLeadID(name) {
        name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
        var regex = new RegExp("[\\?&]" + name + "=([^&#]*)"),
            results = regex.exec(location.search);
        return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
    }

    function fetchLeadDetails(leadId) {
        console.log("Fetching details for leadId: ", leadId); 
        $.ajax({
            url: 'fetchLeadDetails.php',
            type: 'POST',
            data: { lead_id: leadId },
            dataType: 'json',
            success: function(data) {
                console.log("AJAX success data: ", data); 
                $('#selectedOptionText').val(data.checklist_name);
                $('#guest_name').val(data.guest_name || '');
                $('#txtmobile').val(data.checklist_contact_no || '');
                $('#txtaltermobile').val(data.checklist_contact_no || '');
                $('#txtemail').val(data.checklist__email || '');
                $('#dobnew').val(data.lead_dob || '');
                $('#txtcompany').val(data.lead_company_name || '');
                $('#txtidno').val(data.lead_id_no || '');
                $('#txtaddress').text(data.lead_address || '');
                $('#txtBCity').val(data.lead_city || '');
                $('#txtBState').val(data.lead_city || '');
                $('#txtBCountry').val(data.lead_country || '');
                $('#txtBPincode').val(data.lead_pincode || '');
                $('#txtbankname').val(data.lead_bank || '');
                $('#txtaccountno').val(data.lead_account_no || '');
                $('#txtagent').val(data.agent || '');
                $('#txtnationality').val(data.nationality || '');
                $('select[name="txtidtypes"]').val(data.lead_id_type || '').trigger('change');
                $('#txtsource').val(data.checklist_source || '');
                $('#txtleadcontacttype').val(data.checklist_contact_type || '');
                $('#txtcheckstatus').val(data.checklist_status || '');
                $('#txtsalesperson').val(data.sales_person_selected || '').trigger('change');
                $('#txtassignedby').val(data.assigned_by_selected || '').trigger('change');
                $("input[name='hotflag'][value='" + data.hot_cold_warm_selected + "']").prop('checked', true).trigger('change');
                $('#checklistnote').val(data.status_remark || '');
                var socialLinksHtml = '';
                data.social_media.forEach(function(link, index) {
                    socialLinksHtml += `<tr>
                                            <td><input class="vipaxx" type='checkbox' name='record[]' value="${link.lead_social_id}"></td>
                                            <td><input type='hidden' name='primaryidsocial[]' value="${link.lead_social_id}">
                                                <input type="text" name="txtsocialname[]" value="${link.lead_social_social_name}" class='form-control' />
                                            </td>
                                            <td>
                                                <input type="text" name="txtsociallink[]" value="${link.lead_social_link}" class='form-control' />
                                            </td>
                                        </tr>`;
                });
                $('#slot_details').html(socialLinksHtml);
            },
            error: function(xhr, status, error) {
                console.error("AJAX error: " + status + ' - ' + error);
            }
        });
    }

    var leadId = getLeadID('lead_id');

    if (leadId) {
        $('#txtpersonname').val(leadId).trigger('change.select2');
        fetchLeadDetails(leadId);
    }

    $('#txtpersonname').on('change.select2', function(e) {
        var leadId = $(this).val();
        var selectedText = $(this).find('option:selected').text();
        $('#selectedOptionText').val(selectedText);

        fetchLeadDetails(leadId);
    });
});


</script>

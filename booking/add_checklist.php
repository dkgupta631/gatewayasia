<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
require_once __DIR__.'/lead_referral.php';
require_once __DIR__.'/lead_contact_helpers.php';
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?> 
<?php
$referral_type='';
$referral_id=0;
$salutationss='';
$names='';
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
$checkgroup='';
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
$is_edit_checklist = isset($_GET['id']) && (int)$_GET['id'] > 0;
  if(isset($_POST['submitchecklist'])){
    // Escape all submitted scalar values before they are used by the legacy
    // mysql queries below. This prevents apostrophes in names/remarks/links
    // from breaking the update statement.
    foreach($_POST as $post_key => $post_value) {
      if(is_array($post_value)) {
        foreach($post_value as $post_index => $post_item) {
          $_POST[$post_key][$post_index] = mysql_real_escape_string($post_item, $link);
        }
      } else {
        $_POST[$post_key] = mysql_real_escape_string($post_value, $link);
      }
    }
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

    // Keep the existing legacy fallback for an empty DOB so strict MySQL
    // modes do not receive an empty date value.
    $dateofbirth = gw_date("Y-m-d", gw_strtotime(isset($_POST['txtdob']) ? $_POST['txtdob'] : ''));
    try { list($referral_type,$referral_id)=gateway_referral_input($_POST,$link); }
    catch (InvalidArgumentException $e) { die('<div class="alert alert-danger">'.gateway_referral_escape($e->getMessage()).'</div>'); }
    if($_POST['checklistid']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if(gw_num($accs_row['add']) == 1) {      
            } else {
              header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        }
        
        $session = $_SESSION['objLogin'];
        require_once dirname(__DIR__) . '/gw_staff_access.php'; $user_id = gw_crm_user_id($link); // staff save leads under their developer
        
        $sqlquery= "INSERT INTO tbl_call_checklist(user_id,checklist_salutation,checklist_name,guest_name,agency,employee,checklist_contact_no,checklist_alter_mobile,checklist__email,checklist_password,added_date,checklist_status,lead_dob, lead_company_name, lead_nationality, lead_id_type, lead_id_no, lead_address, lead_city, lead_state, lead_country, lead_pincode, lead_bank, lead_account_no,lead_assigned_by,status_remark,checklist_hot_cold_warm,checklist_source,checklist_contact_type,agency_representative_id, group_name,building_id,referred_by_type,referred_by_id) values('$user_id','$_POST[txtsalutation]','$_POST[txtpersonname]','','$_POST[txtagent]','$_POST[txtsalesperson]','$_POST[txtmobile]','$_POST[txtaltermobile]','$_POST[txtemail]','','".gw_date('Y-m-d')."','$_POST[txtcheckstatus]','$dateofbirth','$_POST[txtcompany]','$_POST[txtnationality]','$_POST[txtidtypes]','$_POST[txtidno]','$_POST[txtaddress]','$_POST[txtBCity]','$_POST[txtBState]','$_POST[txtBCountry]','$_POST[txtBPincode]','$_POST[txtbankname]','$_POST[txtaccountno]','$_POST[txtassignedby]','$_POST[checklistnote]','$_POST[hotflag]','$_POST[txtsource]','$_POST[txtleadcontacttype]',0, '$_POST[txtgroupname]', '$_POST[building_id]','$referral_type','$referral_id')";
        // echo $sqlquery;die();
         
       $query= mysql_query($sqlquery,$link);
        if($query)
        {
           $last_id = mysql_insert_id();
          
          
          
          
             $socialcount=gw_count($_POST['txtsocialname']);
             $socialname=$_POST['txtsocialname'];
             $sociallink=$_POST['txtsociallink'];
             $socialstatus = 'active';
                  
            for($i=0;gw_rel($i, '<', $socialcount);$i++)
            {
              if($socialname[$i]!='')
              {
                
               $socialsql = "INSERT INTO `tbl_lead_social_media`(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES ('".$last_id."','$socialname[$i]','$sociallink[$i]','$socialstatus')";
            
              $result=mysql_query($socialsql,$link); 


              }
              

            }
          gateway_lead_messaging_save($last_id, $_POST, $link);
          gateway_lead_emergency_save($last_id, $_POST, $link);
          $msg="Added Successfully";
            $a_url = WEB_URL . 'booking/checklist.php?m=add';
            header("Location: $a_url");
        }
        else
        {
          error_log('Gateway lead save failed: operation=add user='.(int)$user_id.' errno='.mysql_errno($link).' error='.mysql_error($link));
          $msg="Unable to save the lead. Please try again or contact support.";
        }
    }else{
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
      if(gw_num($_SESSION['login_type']) != 5) {
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }

        $sqlupdate="UPDATE tbl_call_checklist SET checklist_salutation = '$_POST[txtsalutation]', checklist_name = '$_POST[txtpersonname]', checklist_contact_no='$_POST[txtmobile]',checklist_alter_mobile='$_POST[txtaltermobile]',checklist__email='$_POST[txtemail]',agency='$_POST[txtagent]',employee='$_POST[txtsalesperson]',checklist_status='$_POST[txtcheckstatus]',lead_dob='$dateofbirth',lead_company_name='$_POST[txtcompany]',lead_nationality='$_POST[txtnationality]',lead_id_type='$_POST[txtidtypes]',lead_id_no='$_POST[txtidno]',lead_address='$_POST[txtaddress]',lead_city='$_POST[txtBCity]',lead_state='$_POST[txtBState]',lead_country='$_POST[txtBCountry]',lead_pincode ='$_POST[txtBPincode]',lead_bank='$_POST[txtbankname]',lead_account_no='$_POST[txtaccountno]',lead_assigned_by='$_POST[txtassignedby]',status_remark='$_POST[checklistnote]',checklist_hot_cold_warm='$_POST[hotflag]',checklist_source='$_POST[txtsource]',checklist_contact_type='$_POST[txtleadcontacttype]',group_name='$_POST[txtgroupname]',referred_by_type='$referral_type',referred_by_id='$referral_id' WHERE call_checklist_id=$_POST[checklistid]";
         //echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        //var_dump($query); die; 
         if($query)
    {
        
        
        $socialcount=gw_count($_POST['txtsocialname']);
         $socialname=$_POST['txtsocialname'];
         $sociallink=$_POST['txtsociallink'];
         $socialstatus = 'active';
         $record = $_POST['primaryidsocial'];
              
        for($i=0;gw_rel($i, '<', $socialcount);$i++)
        {
          
              
            if($record[$i]==''){
                $socialsql = "INSERT INTO `tbl_lead_social_media`(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES ('".$_POST['checklistid']."','$socialname[$i]','$sociallink[$i]','$socialstatus')";
            }else{
                $socialsql="UPDATE tbl_lead_social_media SET lead_social_social_name = '$socialname[$i]', lead_social_link='$sociallink[$i]' WHERE lead_social_id='$record[$i]'";
            }
          $result=mysql_query($socialsql,$link); 


  
  

}
      gateway_lead_messaging_save((int)$_POST['checklistid'], $_POST, $link);
      gateway_lead_emergency_save((int)$_POST['checklistid'], $_POST, $link);
      $msg="Updated Successfully";
      $a_url = WEB_URL . 'booking/checklist.php?m=up';
      header("Location: $a_url");
    }
    else
    {
      error_log('Gateway lead save failed: operation=edit user='.(int)$_SESSION['objLogin']['user_id'].' lead='.(int)$_POST['checklistid'].' errno='.mysql_errno($link).' error='.mysql_error($link));
      $msg="Unable to update the lead. Please try again or contact support.";
    }
    }
  }



if(isset($_GET['id'])){
  $resulting = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);
  $referral_type=isset($rowcheck['referred_by_type']) ? $rowcheck['referred_by_type'] : '';
    $referral_id=isset($rowcheck['referred_by_id']) ? (int)$rowcheck['referred_by_id'] : 0;
    $salutationss=$rowcheck['checklist_salutation'];
  $names=$rowcheck['checklist_name'];
  $positionss=$rowcheck['checklist_position'];
  $contactno=$rowcheck['checklist_contact_no'];
  $altercontact=$rowcheck['checklist_alter_mobile'];
  $email=$rowcheck['checklist__email'];
  $getid=$rowcheck['call_checklist_id'];
  $agency =$rowcheck['agency'];
  $employee=$rowcheck['employee'];
   $address=$rowcheck['address'];
   $checkstate = $rowcheck['checklist_status'];
   $checkgroup = $rowcheck['group_title'];
    $dob=gw_date("d-m-Y", gw_strtotime($rowcheck['lead_dob']));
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
}


 ?>
<?php
$lf = function ($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
// An empty date of birth is stored as 1970-01-01 (see the save code above): show it as blank.
if ($dob === '01-01-1970' || gw_strpos($dob, '-0001') !== false) $dob = '';
?>
<section class="content-header">
  <h1><?php echo $is_edit_checklist ? 'Edit Lead' : 'Add Lead'; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li><a href="<?php echo WEB_URL?>booking/checklist.php">Leads</a></li>
    <li class="active"><?php echo $is_edit_checklist ? 'Edit Lead' : 'Add Lead'; ?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content">
<style>
  .gw-lf{background:#fff;border:1px solid #e3e8f0;border-radius:12px;overflow:hidden;box-shadow:0 1px 4px rgba(15,23,42,.06);margin-bottom:24px}
  .gw-lf-top{display:flex;align-items:center;gap:12px;padding:14px 20px;background:#364978;color:#fff}
  .gw-lf-top-ico{display:flex;align-items:center;justify-content:center;flex:0 0 38px;height:38px;border-radius:8px;background:rgba(255,255,255,.14);font-size:17px}
  .gw-lf-top-title{font-size:16px;font-weight:700;line-height:1.3;overflow-wrap:anywhere}
  .gw-lf-top-sub{font-size:12.5px;color:#d5ddee}
  .gw-lf-body{padding:20px;background:#f8fafc}
  .gw-lf-msg{margin-bottom:16px;padding:10px 14px;border:1px solid #fecaca;border-radius:8px;background:#fef2f2;color:#b91c1c;font-size:13px}
  .gw-lf .gw-lead-card{float:none;width:auto;margin:0 0 16px;background:#fff;border:1px solid #e3e8f0;border-radius:10px;overflow:hidden;box-shadow:none}
  .gw-lf .gw-lead-card-head{display:flex;align-items:center;gap:8px;min-height:46px;padding:8px 16px;background:#f1f5f9;border-bottom:1px solid #e3e8f0;color:#364978;font-weight:700;font-size:14px}
  .gw-lf .gw-lead-card-head>i{width:18px;text-align:center;color:#364978}
  .gw-lf .gw-lead-card-body{padding:16px}
  .gw-lf-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px 20px}
  .gw-lf-wide{grid-column:1/-1}
  .gw-lf-field>label,.gw-lf .gw-lead-field label,.gw-lf-label{display:block;margin:0 0 6px;font-size:13px!important;font-weight:600!important;color:#475569!important}
  .gw-lf-req{color:#dc2626}
  .gw-lf .form-control{width:100%;height:42px;padding:8px 12px;background-color:#fff;border:1px solid #cbd5e1;border-radius:8px!important;box-shadow:none;color:#1e293b;font-size:14px;transition:border-color .15s,box-shadow .15s}
  .gw-lf .form-control:focus{border-color:#364978;box-shadow:0 0 0 3px rgba(54,73,120,.14);outline:0}
  .gw-lf .form-control::placeholder{color:#94a3b8}
  .gw-lf select.form-control{padding-right:34px;text-overflow:ellipsis;background-size:12px 8px!important;background-position:right 12px center!important;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5l5 5 5-5' fill='none' stroke='%2364748b' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E")}
  .gw-lf textarea.form-control{height:auto;min-height:84px;resize:vertical}
  .gw-lf-pills{display:flex;gap:8px}
  .gw-lf-pills label{position:relative;flex:1;margin:0;cursor:pointer;font-weight:600}
  .gw-lf-pills input{position:absolute;opacity:0;width:100%;height:100%;margin:0;cursor:pointer}
  .gw-lf-pills span{display:flex;align-items:center;justify-content:center;gap:7px;height:38px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#475569;font-size:13.5px}
  .gw-lf-pills input:focus+span{box-shadow:0 0 0 3px rgba(54,73,120,.14)}
  .gw-lf-pills input[value=hot]:checked+span{border-color:#dc2626;background:#fef2f2;color:#b91c1c}
  .gw-lf-pills input[value=warm]:checked+span{border-color:#d97706;background:#fffbeb;color:#b45309}
  .gw-lf-pills input[value=cold]:checked+span{border-color:#2563eb;background:#eff6ff;color:#1d4ed8}
  .gw-lf .gw-lead-add{background:#364978}
  .gw-lf .gw-lead-add:hover{background:#2b3a61}
  .gw-lf-del{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border:1px solid #fecaca;border-radius:6px;background:#fff;color:#dc2626;font-size:12.5px;font-weight:600;line-height:1}
  .gw-lf-del:hover{background:#fee2e2}
  .gw-lf .vipaxx[type=checkbox]{width:17px;height:17px;margin:0;vertical-align:middle}
  .gw-lf-actions{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px;border-top:1px solid #e3e8f0;background:#fff}
  .gw-lf-btn,.gw-lf-btn:focus{display:inline-flex;align-items:center;justify-content:center;gap:8px;width:auto;min-width:120px;height:42px;padding:0 20px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#475569;font-size:14px;font-weight:600}
  .gw-lf-btn:hover{background:#f1f5f9;color:#1e293b}
  .gw-lf-btn-save,.gw-lf-btn-save:focus{border-color:#16a34a;background:#16a34a;color:#fff}
  .gw-lf-btn-save:hover{border-color:#15803d;background:#15803d;color:#fff}
  @media (max-width:1100px){.gw-lf-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
  @media (max-width:767px){
    .gw-lf-grid{grid-template-columns:minmax(0,1fr)}
    .gw-lf-body{padding:12px}
    .gw-lf-btn{flex:1;min-width:0}
    .gw-lf .gw-lead-table{min-width:640px}
  }
</style>
<form class="gw-lf" id="checklistform" action="" method="post" enctype="multipart/form-data">
  <input type="hidden" name="checklistid" value="<?php echo $lf($getid); ?>">
  <input type="hidden" name="txtagent" id="txtagent" value="<?php echo $lf($agency); ?>">

  <div class="gw-lf-top">
    <span class="gw-lf-top-ico"><i class="fa fa-user"></i></span>
    <div>
      <div class="gw-lf-top-title"><?php echo $is_edit_checklist && $names !== '' ? $lf(gw_trim($salutationss.' '.$names)) : 'New Lead'; ?></div>
      <div class="gw-lf-top-sub">Fields marked * are required</div>
    </div>
  </div>

  <div class="gw-lf-body">
    <?php if ($msg !== '') { ?><div class="gw-lf-msg"><?php echo $lf($msg); ?></div><?php } ?>
    <div id="errobookingmessage"></div>

    <div class="gw-lead-card">
      <div class="gw-lead-card-head"><i class="fa fa-user"></i> Customer Details</div>
      <div class="gw-lead-card-body gw-lf-grid">
        <div class="gw-lf-field">
          <label for="txtsalutation">Salutation</label>
          <select name="txtsalutation" id="txtsalutation" class="form-control">
            <?php foreach(array('Mr','Ms','Dr') as $salut) { ?>
            <option value="<?php echo $salut ?>" <?php if(gw_eq($salutationss,$salut)){echo 'selected';}?>><?php echo $salut; ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="gw-lf-field">
          <label for="txtpersonname">Full Name <span class="gw-lf-req">*</span></label>
          <input type="text" name="txtpersonname" id="txtpersonname" class="form-control" value="<?php echo $lf($names); ?>" required>
        </div>
        <div class="gw-lf-field">
          <label for="dobnew">Date of Birth</label>
          <input type="text" name="txtdob" id="dobnew" class="form-control" placeholder="Select date" autocomplete="off" value="<?php echo $lf($dob); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtmobile">Contact Number <span class="gw-lf-req">*</span></label>
          <input type="number" name="txtmobile" id="txtmobile" class="form-control" value="<?php echo $lf($contactno); ?>" required>
        </div>
        <div class="gw-lf-field">
          <label for="txtaltermobile">Alternate Mobile</label>
          <input type="number" name="txtaltermobile" id="txtaltermobile" class="form-control" value="<?php echo $lf($altercontact); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtemail">Email</label>
          <input type="email" name="txtemail" id="txtemail" class="form-control" placeholder="name@example.com" value="<?php echo $lf($email); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtnationality">Nationality</label>
          <select name="txtnationality" id="txtnationality" class="form-control">
            <?php
            $rs_cnty = mysql_query("SELECT * FROM country order by id ASC",$link);
            while($rows_cnty = mysql_fetch_array($rs_cnty)){?>
            <option <?php if(gw_eq($nationality , $rows_cnty['nicename'])){echo 'selected';}else if($rows_cnty['nicename'] == 'Cambodia'){echo 'selected';}?> value="<?php echo $lf($rows_cnty['nicename']);?>"><?php echo $lf($rows_cnty['nicename']);?></option>
            <?php } ?>
          </select>
        </div>
        <div class="gw-lf-field">
          <label for="txtidtypes">ID Type</label>
          <select name="txtidtypes" id="txtidtypes" class="form-control">
            <option value="">Select</option>
            <option value="1" <?php if($idtype=='1'){echo 'selected';} ?>>National Id</option>
            <option value="2" <?php if($idtype=='2'){echo 'selected';} ?>>Passport</option>
          </select>
        </div>
        <div class="gw-lf-field">
          <label for="txtidno">ID No</label>
          <input type="text" name="txtidno" id="txtidno" class="form-control" value="<?php echo $lf($idno); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtcompany">Company Name</label>
          <input type="text" name="txtcompany" id="txtcompany" class="form-control" value="<?php echo $lf($companyname); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtbankname">Bank Name</label>
          <input type="text" name="txtbankname" id="txtbankname" class="form-control" value="<?php echo $lf($bankname); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtaccountno">Bank Account No</label>
          <input type="text" name="txtaccountno" id="txtaccountno" class="form-control" value="<?php echo $lf($accountno); ?>">
        </div>
      </div>
    </div>

    <div class="gw-lead-card">
      <div class="gw-lead-card-head"><i class="fa fa-map-marker"></i> Address</div>
      <div class="gw-lead-card-body gw-lf-grid">
        <div class="gw-lf-field gw-lf-wide">
          <label for="txtaddress">Permanent Address</label>
          <textarea name="txtaddress" id="txtaddress" class="form-control" rows="2"><?php echo $lf(gw_trim($address)); ?></textarea>
        </div>
        <div class="gw-lf-field">
          <label for="txtBCity">City</label>
          <input type="text" name="txtBCity" id="txtBCity" class="form-control" value="<?php echo $lf($city); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtBState">State / Province</label>
          <input type="text" name="txtBState" id="txtBState" class="form-control" value="<?php echo $lf($state); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtBCountry">Country</label>
          <input type="text" name="txtBCountry" id="txtBCountry" class="form-control" value="<?php echo $lf($country); ?>">
        </div>
        <div class="gw-lf-field">
          <label for="txtBPincode">Pincode</label>
          <input type="text" name="txtBPincode" id="txtBPincode" class="form-control" value="<?php echo $pincode ? $lf($pincode) : ''; ?>">
        </div>
      </div>
    </div>

    <div class="gw-lead-card">
      <div class="gw-lead-card-head"><i class="fa fa-briefcase"></i> Lead Details</div>
      <div class="gw-lead-card-body gw-lf-grid">
        <div class="gw-lf-field">
          <label for="referred_by_type">Referred By</label>
          <select name="referred_by_type" id="referred_by_type" class="form-control">
            <option value="">--No referral--</option>
            <?php foreach(gateway_referral_sources() as $type=>$source) { ?>
            <option value="<?php echo $type; ?>" <?php if($referral_type===$type)echo 'selected'; ?>><?php echo $source[3]; ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="gw-lf-field" id="referred_by_person_group">
          <label for="referred_by_id" id="referred_by_label">Select Referrer</label>
          <select name="referred_by_id" id="referred_by_id" class="form-control">
            <option value="">--Choose Referrer--</option>
            <?php foreach(gateway_referral_sources() as $type=>$source) {
              $referrers=mysql_query('SELECT '.$source[1].' AS id,'.$source[2].' AS name FROM '.$source[0].' ORDER BY '.$source[2],$link);
              while($referrers && ($referrer=mysql_fetch_assoc($referrers))) { ?>
            <option data-referral-type="<?php echo $type; ?>" value="<?php echo (int)$referrer['id']; ?>" <?php if($referral_type===$type && gw_num($referral_id)==(int)$referrer['id'])echo 'selected'; ?>><?php echo gateway_referral_escape($referrer['name']); ?></option>
            <?php } } ?>
          </select>
          <script>
          $(function(){
            var type=$('#referred_by_type'), person=$('#referred_by_id');
            var labels={agent:'Agent',developer:'Developer',sales_person:'Sales Person'};
            var options=person.children('option[data-referral-type]').detach();
            function refreshReferral(reset){
              var selected=reset ? '' : person.val();
              // Selection may be detached on initial load.
              if(!reset) selected=options.filter(':selected').val() || selected;
              person.children('option[data-referral-type]').detach();
              person.append(options.filter(function(){return $(this).attr('data-referral-type')===type.val();}));
              person.val(selected || '');
              var label=labels[type.val()] || 'Referrer';
              $('#referred_by_label').text('Select '+label);
              person.children('option').first().text('--Select '+label+'--');
              person.prop('required',!!type.val());
              $('#referred_by_person_group').toggle(!!type.val());
            }
            type.on('change',function(){refreshReferral(true);});refreshReferral(false);
          });
          </script>
        </div>
        <div class="gw-lf-field">
          <label for="txtsalesperson">Assigned Sales Person</label>
          <select name="txtsalesperson" id="txtsalesperson" class="form-control">
            <option value="">--Choose Sales Person--</option>
            <?php
            $rs = mysql_query("SELECT * FROM tbl_add_employee order by e_name ASC",$link);
            while($rows = mysql_fetch_array($rs)){?>
            <option <?php if(gw_eq($employee , $rows['eid'])){echo 'selected';}?> value="<?php echo $rows['eid'];?>"><?php echo $lf($rows['e_name']);?></option>
            <?php } ?>
          </select>
        </div>
        <?php $loggedemployee = $_SESSION['login_type']=='3' ? $_SESSION['objLogin']['user_id'] : ''; ?>
        <div class="gw-lf-field">
          <label for="txtassignedby">Assigned By</label>
          <select name="txtassignedby" id="txtassignedby" class="form-control">
            <?php
            $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC");
            while($emp = mysql_fetch_array($employees)){ ?>
            <option value="<?php echo $emp['eid']; ?>" <?php if(isset($_GET['id'])){if(gw_eq($emp['eid'],$leadassignedby)){echo 'selected';}}else{ if(gw_eq($emp['eid'],$loggedemployee)){echo 'selected';}} ?>><?php echo $lf($emp['e_name']); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="gw-lf-field">
          <label for="txtcheckstatus">Status <span class="gw-lf-req">*</span></label>
          <select name="txtcheckstatus" id="txtcheckstatus" class="form-control" required>
            <option <?php if('active' == $checkstate){echo 'selected';}?> value="active">Active</option>
            <option <?php if('suspended' == $checkstate){echo 'selected';}?> value="suspended">Suspended</option>
          </select>
        </div>
        <div class="gw-lf-field">
          <label for="txtgroupname">Group</label>
          <select name="txtgroupname" id="txtgroupname" class="form-control">
            <option value="">Select a group</option>
            <?php
            $group_names=mysql_query("SELECT * FROM manage_groups   WHERE status='active'", $link);
            while($group=mysql_fetch_array($group_names)){ ?>
            <option value="<?php echo $lf($group['group_title']); ?>" <?php if (gw_eq($checkgroup,$group['group_title'])){echo 'selected'; }?>><?php echo $lf($group['group_title']); ?></option>
            <?php }?>
          </select>
        </div>
        <div class="gw-lf-field">
          <label for="txtsource">Source</label>
          <select name="txtsource" id="txtsource" class="form-control">
            <?php
            $sourcestatus = mysql_query("SELECT tbl_lead_source.* FROM tbl_lead_source ORDER BY tbl_lead_source.lead_source_id ASC");
            while($source = mysql_fetch_array($sourcestatus)){ ?>
            <option value="<?php echo $source['lead_source_id']; ?>"><?php echo $lf($source['lead_source_name']); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="gw-lf-field">
          <label for="txtleadcontacttype">Contact Type</label>
          <select name="txtleadcontacttype" id="txtleadcontacttype" class="form-control">
            <?php
            $contacttypes = mysql_query("SELECT tbl_lead_contact_type.* FROM tbl_lead_contact_type ORDER BY tbl_lead_contact_type.contact_type_id ASC");
            while($contacttype = mysql_fetch_array($contacttypes)){ ?>
            <option value="<?php echo $contacttype['contact_type_id']; ?>"><?php echo $lf($contacttype['contact_type_name']); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="gw-lf-field">
          <label for="building_id">Select Building</label>
          <select name="building_id" id="building_id" class="form-control">
            <?php
            $assign_complex = mysql_query("SELECT assign_complex FROM tbl_add_admin where aid= '".$_SESSION['objLogin']['user_id']."' ", $link);
            $assign_row = mysql_fetch_array($assign_complex);
            if ($assign_row) {
              $building_ids = $assign_row['assign_complex'];
              $buildings = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b
                                        WHERE b.bldid IN ($building_ids)
                                        ORDER BY b.bldid ASC");
              while ($building = mysql_fetch_array($buildings)) { ?>
            <option value="<?php echo $building['bldid']; ?>"><?php echo $lf($building['name']); ?></option>
            <?php }
            } else {
              echo '<option value="">No buildings available</option>';
            }
            ?>
          </select>
        </div>
        <div class="gw-lf-field">
          <span class="gw-lf-label">Choose Plan</span>
          <div class="gw-lf-pills" role="radiogroup" aria-label="Choose Plan">
            <label><input type="radio" name="hotflag" value="hot" <?php if($leadhotflag=='hot'){echo 'checked'; } ?>><span><i class="fa fa-fire"></i> Hot</span></label>
            <label><input type="radio" name="hotflag" value="warm" <?php if($leadhotflag=='warm'){echo 'checked'; } ?>><span><i class="fa fa-sun-o"></i> Warm</span></label>
            <label><input type="radio" name="hotflag" value="cold" <?php if($leadhotflag=='cold'){echo 'checked'; } ?>><span><i class="fa fa-asterisk"></i> Cold</span></label>
          </div>
        </div>
        <div class="gw-lf-field gw-lf-wide">
          <label for="checklistnote">Remark</label>
          <textarea name="checklistnote" id="checklistnote" class="form-control" rows="3"><?php echo $lf(gw_trim($leadremark)); ?></textarea>
        </div>
      </div>
    </div>

        <?php
        /* Messaging + Emergency Contacts (2026-12-14) */
        $gwLeadId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $gwMessaging = gateway_lead_messaging_load($gwLeadId, $link);
        $gwEmergency = gateway_lead_emergency_load($gwLeadId, $link);
        if (!$gwEmergency) $gwEmergency = array(array('contact_name' => '', 'relationship' => '', 'telephone' => '', 'remarks' => ''));
        $gwE = function ($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
        ?>
        <div class="gw-lead-card">
          <div class="gw-lead-card-head"><i class="fa fa-comments-o"></i> Messaging Apps</div>
          <div class="gw-lead-card-body gw-lead-grid">
            <div class="gw-lead-field">
              <label for="lead_whatsapp"><svg class="gw-app-ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#25D366"/><path fill="#fff" d="M12 5.2a6.7 6.7 0 0 0-5.8 10.1L5.3 18.8l3.6-.9A6.7 6.7 0 1 0 12 5.2zm3.9 9.4c-.2.5-1 .9-1.4 1-.4 0-.8.2-2.6-.5-2.2-.9-3.6-3.1-3.7-3.3-.1-.1-.9-1.2-.9-2.3s.6-1.6.8-1.8c.2-.2.4-.3.6-.3h.4c.1 0 .3 0 .5.4l.7 1.6c.1.1.1.3 0 .4l-.2.4-.3.4c-.1.1-.2.3-.1.5.1.2.6 1 1.3 1.6.9.8 1.6 1 1.8 1.1.2.1.4.1.5-.1l.7-.8c.2-.2.3-.2.5-.1l1.5.7c.2.1.4.2.4.3.1.1.1.6-.1 1.1z"/></svg> WhatsApp</label>
              <input type="text" id="lead_whatsapp" name="lead_whatsapp" class="form-control" maxlength="50" placeholder="e.g. +855 12 345 678" value="<?php echo $gwE($gwMessaging['whatsapp']); ?>">
            </div>
            <div class="gw-lead-field">
              <label for="lead_telegram"><svg class="gw-app-ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#229ED9"/><path fill="#fff" d="M5.4 11.6l10.9-4.2c.5-.2.9.1.8.8l-1.9 8.8c-.1.6-.5.8-1 .5l-2.9-2.1-1.4 1.3c-.2.2-.3.3-.6.3l.2-2.9 5.4-4.9c.2-.2 0-.3-.3-.1l-6.6 4.2-2.9-.9c-.6-.2-.6-.6.3-.8z"/></svg> Telegram</label>
              <input type="text" id="lead_telegram" name="lead_telegram" class="form-control" maxlength="50" placeholder="@username or phone number" value="<?php echo $gwE($gwMessaging['telegram']); ?>">
            </div>
          </div>
        </div>

        <div class="gw-lead-card">
          <div class="gw-lead-card-head"><i class="fa fa-life-ring"></i> Emergency Contacts
            <?php if (gateway_lead_emergency_ready($link)) { ?><button type="button" class="gw-lead-add" id="gwAddEmergency"><i class="fa fa-plus"></i> Add Contact</button><?php } ?>
          </div>
          <div class="gw-lead-card-body">
          <?php if (!gateway_lead_emergency_ready($link)) { ?>
            <div class="gw-lead-note"><i class="fa fa-info-circle"></i> Emergency contacts cannot be saved yet: their database table has not been created on this server.</div>
          <?php } else { ?>
            <div class="table-responsive">
              <table class="table gw-lead-table">
                <thead><tr><th style="width:44px">#</th><th>Name</th><th>Relationship</th><th>Telephone</th><th>Remarks</th><th style="width:52px"></th></tr></thead>
                <tbody id="gwEmergencyRows">
                <?php foreach ($gwEmergency as $gwIndex => $gwContact) { ?>
                  <tr>
                    <td class="gw-lead-no"><?php echo gw_num($gwIndex) + 1; ?></td>
                    <td><input type="text" name="emergency_name[]" class="form-control" maxlength="150" placeholder="Full name" value="<?php echo $gwE($gwContact['contact_name']); ?>"></td>
                    <td><input type="text" name="emergency_relationship[]" class="form-control" maxlength="100" placeholder="e.g. Spouse, Parent" list="gwRelationships" value="<?php echo $gwE($gwContact['relationship']); ?>"></td>
                    <td><input type="tel" name="emergency_phone[]" class="form-control" maxlength="50" placeholder="Telephone" value="<?php echo $gwE($gwContact['telephone']); ?>"></td>
                    <td><input type="text" name="emergency_remarks[]" class="form-control" maxlength="255" placeholder="Remarks" value="<?php echo $gwE($gwContact['remarks']); ?>"></td>
                    <td><button type="button" class="gw-lead-remove" title="Remove this contact" aria-label="Remove this contact"><i class="fa fa-trash-o"></i></button></td>
                  </tr>
                <?php } ?>
                </tbody>
              </table>
            </div>
            <datalist id="gwRelationships"><option value="Spouse"><option value="Parent"><option value="Child"><option value="Sibling"><option value="Relative"><option value="Friend"><option value="Colleague"><option value="Guardian"></datalist>
          <?php } ?>
          </div>
        </div>
        <style>
          .gw-lead-card{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:0!important;margin:6px 0 18px;overflow:hidden;box-shadow:0 1px 4px rgba(15,23,42,.04)}
          .gw-lead-card-head{display:flex;align-items:center;gap:8px;padding:11px 16px;background:#f8fafc;border-bottom:1px solid #e2e8f0;color:#1e3c63;font-weight:700;font-size:13.5px}
          .gw-lead-card-head>i{color:#64748b}
          .gw-lead-card-body{padding:14px 16px}
          .gw-lead-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 20px}
          @media (max-width:767px){.gw-lead-grid{grid-template-columns:1fr}}
          .gw-lead-field label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:5px}
          .gw-lead-field label{display:flex!important;align-items:center;gap:6px}
          .gw-app-ico{width:16px;height:16px;flex:0 0 16px}
          .gw-lead-card .form-control{height:38px;border:1px solid #cbd5e1;border-radius:6px;box-shadow:none;font-size:13px}
          .gw-lead-card .form-control:focus{border-color:#1e3c63;box-shadow:0 0 0 3px rgba(30,60,99,.12)}
          .gw-lead-add{margin-left:auto;display:inline-flex;align-items:center;gap:6px;background:#1e3c63;border:0;color:#fff;border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;line-height:1}
          .gw-lead-add:hover{background:#16304f}
          .gw-lead-table{margin:0!important}
          .gw-lead-card .gw-lead-table thead tr th,.gw-lead-table thead th{background:#f1f5f9!important;color:#475569!important;font-size:11.5px!important;text-transform:uppercase;letter-spacing:.4px;font-weight:600;border-bottom:1px solid #e2e8f0!important;padding:9px 8px!important}
          .gw-lead-table td{padding:7px 8px!important;vertical-align:middle!important;border-top:1px solid #eef1f5!important}
          .gw-lead-no{color:#64748b;font-weight:600;text-align:center}
          .gw-lead-remove{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid #fecaca;background:#fff;color:#dc2626;border-radius:6px}
          .gw-lead-remove:hover{background:#fee2e2}
          .gw-lead-note{color:#7a5a00;background:#fff8e6;border:1px solid #f5d48a;border-radius:6px;padding:9px 12px;font-size:12.5px}
        </style>
        <script>
        (function () {
          var body = document.getElementById('gwEmergencyRows');
          if (!body) return;
          function renumber() { [].forEach.call(body.rows, function (row, i) { row.cells[0].textContent = i + 1; }); }
          document.getElementById('gwAddEmergency').addEventListener('click', function () {
            var row = body.rows[0].cloneNode(true);
            [].forEach.call(row.querySelectorAll('input'), function (input) { input.value = ''; });
            body.appendChild(row); renumber(); row.querySelector('input').focus();
          });
          body.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('.gw-lead-remove') : null;
            if (!btn) return;
            var row = btn.closest('tr');
            if (body.rows.length > 1) row.parentNode.removeChild(row);
            else [].forEach.call(row.querySelectorAll('input'), function (input) { input.value = ''; });
            renumber();
          });
        }());
        </script>
    <div class="gw-lead-card">
      <div class="gw-lead-card-head"><i class="fa fa-share-alt"></i> Social Links
        <button type="button" class="add-row gw-lead-add"><i class="fa fa-plus"></i> Add Row</button>
        <button type="button" class="delete-row gw-lf-del"><i class="fa fa-trash-o"></i> Delete Selected</button>
      </div>
      <div class="gw-lead-card-body">
        <div class="table-responsive">
          <table class="table gw-lead-table">
            <thead><tr><th style="width:60px">Select</th><th>Social Name</th><th>Social Link</th></tr></thead>
            <tbody id="slot_details">
            <?php
            if(isset($_GET['id'])){
              $socialmedia = mysql_query("SELECT * FROM tbl_lead_social_media WHERE tbl_lead_social_media.lead_social_lead_id ='".(int)$_GET['id']."' AND lead_social_social_name NOT IN ('WhatsApp','Telegram')");
              while($socials = mysql_fetch_array($socialmedia)){ ?>
              <tr>
                <td><input class="vipaxx" type="checkbox" name="record[]" value="<?php echo $socials['lead_social_id']; ?>"><input type="hidden" name="primaryidsocial[]" value="<?php echo $socials['lead_social_id']; ?>"></td>
                <td><input type="text" name="txtsocialname[]" class="form-control" value="<?php echo $lf($socials['lead_social_social_name']); ?>"></td>
                <td><input type="text" name="txtsociallink[]" class="form-control" value="<?php echo $lf($socials['lead_social_link']); ?>"></td>
              </tr>
            <?php } }else{ ?>
              <tr>
                <td><input class="vipaxx" type="checkbox" name="record[]"><input type="hidden" name="primaryidsocial[]" value=""></td>
                <td><input type="text" name="txtsocialname[]" class="form-control" value=""></td>
                <td><input type="text" name="txtsociallink[]" class="form-control" value=""></td>
              </tr>
            <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="gw-lf-actions">
    <a class="gw-lf-btn" href="<?php echo WEB_URL; ?>booking/checklist.php">Cancel</a>
    <button type="submit" name="submitchecklist" value="1" class="gw-lf-btn gw-lf-btn-save"><i class="fa fa-check"></i> <?php echo $is_edit_checklist ? 'Update Lead' : 'Add Lead'; ?></button>
  </div>
</form>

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
 <input type="hidden" name="owner" value="<?php echo $_SESSION['objLogin']['user_id'] ?>">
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
</script>


<?php include('../footer.php'); ?>

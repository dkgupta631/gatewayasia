<?php 

include('../header.php');
require_once __DIR__.'/lead_referral.php';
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
    $dateofbirth = date("Y-m-d", strtotime(isset($_POST['txtdob']) ? $_POST['txtdob'] : ''));
    try { list($referral_type,$referral_id)=gateway_referral_input($_POST,$link); }
    catch (InvalidArgumentException $e) { die('<div class="alert alert-danger">'.gateway_referral_escape($e->getMessage()).'</div>'); }
    if($_POST['checklistid']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
        if($_SESSION['login_type'] != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if($accs_row['add'] == 1) {      
            } else {
              header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        }
        
        $session = $_SESSION['objLogin'];
        $user_id = $session['user_id'];
        
        $sqlquery= "INSERT INTO tbl_call_checklist(user_id,checklist_salutation,checklist_name,guest_name,agency,employee,checklist_contact_no,checklist_alter_mobile,checklist__email,checklist_password,added_date,checklist_status,lead_dob, lead_company_name, lead_nationality, lead_id_type, lead_id_no, lead_address, lead_city, lead_state, lead_country, lead_pincode, lead_bank, lead_account_no,lead_assigned_by,status_remark,checklist_hot_cold_warm,checklist_source,checklist_contact_type,agency_representative_id, group_name,building_id,referred_by_type,referred_by_id) values('$user_id','$_POST[txtsalutation]','$_POST[txtpersonname]','$_POST[guest_name]','$_POST[txtagent]','$_POST[txtsalesperson]','$_POST[txtmobile]','$_POST[txtaltermobile]','$_POST[txtemail]','','".date('Y-m-d')."','$_POST[txtcheckstatus]','$dateofbirth','$_POST[txtcompany]','$_POST[txtnationality]','$_POST[txtidtypes]','$_POST[txtidno]','$_POST[txtaddress]','$_POST[txtBCity]','$_POST[txtBState]','$_POST[txtBCountry]','$_POST[txtBPincode]','$_POST[txtbankname]','$_POST[txtaccountno]','$_POST[txtassignedby]','$_POST[checklistnote]','$_POST[hotflag]','$_POST[txtsource]','$_POST[txtleadcontacttype]',0, '$_POST[txtgroupname]', '$_POST[building_id]','$referral_type','$referral_id')";
        // echo $sqlquery;die();
         
       $query= mysql_query($sqlquery,$link);
        if($query)
        {
           $last_id = mysql_insert_id();
          
          
          
          
             $socialcount=count($_POST['txtsocialname']);
             $socialname=$_POST['txtsocialname'];
             $sociallink=$_POST['txtsociallink'];
             $socialstatus = 'active';
                  
            for($i=0;$i<$socialcount;$i++)
            {
              if($socialname[$i]!='')
              {
                
               $socialsql = "INSERT INTO `tbl_lead_social_media`(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES ('".$last_id."','$socialname[$i]','$sociallink[$i]','$socialstatus')";
            
              $result=mysql_query($socialsql,$link); 


              }
              

            }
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
      if($_SESSION['login_type'] != 5) {
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if($accs_row['edit'] == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }

        $sqlupdate="UPDATE tbl_call_checklist SET checklist_salutation = '$_POST[txtsalutation]', checklist_name = '$_POST[txtpersonname]', guest_name = '$_POST[guest_name]',checklist_contact_no='$_POST[txtmobile]',checklist_alter_mobile='$_POST[txtaltermobile]',checklist__email='$_POST[txtemail]',agency='$_POST[txtagent]',employee='$_POST[txtsalesperson]',checklist_status='$_POST[txtcheckstatus]',lead_dob='$dateofbirth',lead_company_name='$_POST[txtcompany]',lead_nationality='$_POST[txtnationality]',lead_id_type='$_POST[txtidtypes]',lead_id_no='$_POST[txtidno]',lead_address='$_POST[txtaddress]',lead_city='$_POST[txtBCity]',lead_state='$_POST[txtBState]',lead_country='$_POST[txtBCountry]',lead_pincode ='$_POST[txtBPincode]',lead_bank='$_POST[txtbankname]',lead_account_no='$_POST[txtaccountno]',lead_assigned_by='$_POST[txtassignedby]',status_remark='$_POST[checklistnote]',checklist_hot_cold_warm='$_POST[hotflag]',checklist_source='$_POST[txtsource]',checklist_contact_type='$_POST[txtleadcontacttype]',group_name='$_POST[txtgroupname]',referred_by_type='$referral_type',referred_by_id='$referral_id' WHERE call_checklist_id=$_POST[checklistid]";
         //echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        //var_dump($query); die; 
         if($query)
    {
        
        
        $socialcount=count($_POST['txtsocialname']);
         $socialname=$_POST['txtsocialname'];
         $sociallink=$_POST['txtsociallink'];
         $socialstatus = 'active';
         $record = $_POST['primaryidsocial'];
              
        for($i=0;$i<$socialcount;$i++)
        {
          
              
            if($record[$i]==''){
                $socialsql = "INSERT INTO `tbl_lead_social_media`(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES ('".$_POST[checklistid]."','$socialname[$i]','$sociallink[$i]','$socialstatus')";
            }else{
                $socialsql="UPDATE tbl_lead_social_media SET lead_social_social_name = '$socialname[$i]', lead_social_link='$sociallink[$i]' WHERE lead_social_id='$record[$i]'";
            }
          $result=mysql_query($socialsql,$link); 


  
  

}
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
   $checkgroup = $rowcheck['group_title'];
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
}


 ?>
<section class="content-header">
  <h1>Leads</h1>

  <?php if(isset($_GET['id'])){ ?>
    <!-- <a class="btn btn-success gj_lh_but" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$_GET['id']; ?>" data-original-title="Lead History">Lead History</a> -->

    <!-- <a class="btn btn-danger gj_call_plan_but" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$_GET['id']; ?>" data-original-title="Call Plan">Call Plan</a> -->
  <?php } ?>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Checklist</li>
    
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
      <form onSubmit="return validateMe();" id="checklistform" action="" method="post" enctype="multipart/form-data">
      <input type="hidden" name="checklistid" value="<?php echo $getid; ?>">
    
        <div class="box-body">
          <span style="color: red;">
            <?php echo $msg; ?>
          </span>
          <div id="errobookingmessage">
          </div>

          <div class="col-sm-12 box box-default" style="margin:0 0 20px 0;padding:0;background:#f7f9ff;border:1px solid #d2d6de;border-radius:4px;">
            <div class="box-header" style="padding:10px 15px;margin:0;border-bottom:1px solid #d2d6de;background:#eef2ff;">
              <h4 class="box-title" style="margin:0;font-weight:600;">Customer Details</h4>
            </div>
            <div class="box-body" style="padding-top:12px;">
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
              </div>
              <div class="form-group">
                    <label for="txtFBuilding"><span style="color:red;">*</span>Full Name :</label>
                    <input type="text" name="txtpersonname" value="<?php echo $names; ?>" id="txtpersonname" required="" />
              </div>

              <div class="form-group">
                    <label for="guest_name"><span style="color:red;"></span>Name of the Guest in Contract :</label>
                    <input type="text" name="guest_name" value="<?php echo $guest_name; ?>" id="guest_name"/>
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
                          <option <?php if($nationality == $rows_cnty['nicename']){echo 'selected';}else if($rows_cnty['nicename'] == 'Cambodia'){echo 'selected';}?> value="<?php echo $rows_cnty['nicename'];?>"><?php echo $rows_cnty['nicename'];?></option>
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
                    <label for="txtidno">Id No</label>
                    <input type="text" value="<?php echo $idno; ?>" name="txtidno" value="" id="txtidno" />
                  </div>
                  
                  
                  <div class="form-group">
                    <label for="txtidno">Permanent Address</label>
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
                    <input type="text" name="txtBState" id="txtBState" class="form-control" value="<?php echo $state; ?>">
                  </div>
                  
                  <div class="form-group">
                    <label for="txtBCountry">Country :</label>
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
            </div>
          </div>
        
        
        
        
        
        
        
        <div class="form-group">
          <label for="referred_by_type">Referred By</label>
          <select name="referred_by_type" id="referred_by_type" class="form-control">
            <option value="">--No referral--</option>
            <?php foreach(gateway_referral_sources() as $type=>$source) { ?>
            <option value="<?php echo $type; ?>" <?php if($referral_type===$type)echo 'selected'; ?>><?php echo $source[3]; ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group" id="referred_by_person_group">
          <label for="referred_by_id" id="referred_by_label">Select Referrer</label>
          <select name="referred_by_id" id="referred_by_id" class="form-control">
            <option value="">--Choose Referrer--</option>
            <?php foreach(gateway_referral_sources() as $type=>$source) {
              $referrers=mysql_query('SELECT '.$source[1].' AS id,'.$source[2].' AS name FROM '.$source[0].' ORDER BY '.$source[2],$link);
              while($referrers && ($referrer=mysql_fetch_assoc($referrers))) { ?>
            <option data-referral-type="<?php echo $type; ?>" value="<?php echo (int)$referrer['id']; ?>" <?php if($referral_type===$type && $referral_id==(int)$referrer['id'])echo 'selected'; ?>><?php echo gateway_referral_escape($referrer['name']); ?></option>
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
        <input type="hidden" name="txtagent" id="txtagent" value="<?php echo gateway_referral_escape($agency); ?>">
        
 <div class="form-group">
          <label for="txtsalesperson"> Assigned Sales Person :</label>
          <select name="txtsalesperson" id="txtsalesperson" class="form-control">
            <option value="">--Choose Sales Person--</option>
            <?php 
            $rs = mysql_query("SELECT * FROM tbl_add_employee order by e_name ASC",$link);
          while($rows = mysql_fetch_array($rs)){?>
            <option <?php if($employee == $rows['eid']){echo 'selected';}?> value="<?php echo $rows['eid'];?>"><?php echo $rows['e_name'];?></option>
            <?php } ?>
          </select>
        </div>
        
        
         <?php if($_SESSION['login_type']=='3'){ 
              
                    $loggedemployee =  $_SESSION['objLogin']['user_id'];
              }else{
                  $loggedemployee='';
              } ?>
             
                        
                        <div class="form-group">
                      <label for="txtassignedby">Assigned By :</label>
                        <select name="txtassignedby" >
                       <?php 
                       
                       $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC");
                       while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>" <?php if(isset($_GET['id'])){if($emp['eid']==$leadassignedby){echo 'selected';}}else{ if($emp['eid']==$loggedemployee){echo 'selected';}} ?>>
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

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




        
                     <div class="form-group anwth">
                      <label for="checklistnote"> Remark :</label>
                      <textarea name="checklistnote">
                        <?php echo $leadremark; ?>
                      </textarea>
                    </div>
         
        <div class="form-group">
          <label for="txtcheckstatus"><span style="color:red;">*</span> Status :</label>
          <select name="txtcheckstatus" id="txtcheckstatus" class="form-control" required='' >
            <option <?php if('active' == $checkstate){echo 'selected';}?> value="active">Active</option>
            <option <?php if('suspended' == $checkstate){echo 'selected';}?> value="suspended">Suspended</option>
            
          </select>
        </div> 

        <div class="form-group">
          <label for="group name"> Group :</label>
          <select name="txtgroupname" id="txtgroupname" class="form-control" >
              <option value="">Select a group</option>
              <?php 
                $group_names=mysql_query("SELECT * FROM manage_groups   WHERE status='active'", $link);
                while($group=mysql_fetch_array($group_names)){
              ?>
            <option value="<?php echo $group['group_title']; ?>" <?php if ($checkgroup==$group['group_title']){echo 'selected'; }?>><?php echo $group['group_title']; ?></option> 
            <?php }?>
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
                  <div class="form-group">
    <label for="building_id">Select Building</label>
   
    <select name="building_id" id="building_id">
        <?php 
        
        $assign_complex =  mysql_query("
    SELECT assign_complex
    FROM tbl_add_admin where  aid= '".$_SESSION['objLogin']['user_id']."' ",
    $link
);
        $assign_row = mysql_fetch_array($assign_complex);
        if ($assign_row) {
            $building_ids = $assign_row['assign_complex'];

             $buildings = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                       WHERE b.bldid IN ($building_ids) 
                                       ORDER BY b.bldid ASC");
            
            

            while ($building = mysql_fetch_array($buildings)) { ?>
                <option value="<?php echo $building['bldid']; ?>">
                    <?php echo $building['name']; ?>
                </option>
            <?php } 
        } else {
            echo '<option value="">No buildings available</option>';
        }
        ?>
    </select>
</div>

        
        
         <div class="col-sm-12 box box-info box-body">
   <table class="table table-striped table-bordered">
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

        <div class="form-group buttonrightclass">
          <input type="submit" name="submitchecklist" class="btn btn-primary ouis ppp" style="background-color:#f36f21 !important;color:#fff !important;border-color:#f36f21 !important;" value="<?php echo $is_edit_checklist ? 'Update' : 'Add'; ?>"/>
        </div>
    
       </div>
        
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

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
  if(isset($_POST['submitchecklist'])){
    if(isset($_POST['txtsalesperson']) && $_POST['txtsalesperson']) {
    } else {
      $_POST['txtsalesperson'] = 0;
    }

    if(isset($_POST['txtagentrep']) && $_POST['txtagentrep']) {
    } else {
      $_POST['txtagentrep'] = 0;
    }

    if(isset($_POST['txtidtypes']) && $_POST['txtidtypes']) {
    } else {
      $_POST['txtidtypes'] = 0;
    }

    if(isset($_POST['txtBPincode']) && $_POST['txtBPincode']) {
    } else {
      $_POST['txtBPincode'] = 0;
    }

    if(isset($_POST['direct_deal']) && $_POST['direct_deal']) {
    } else {
      $_POST['direct_deal'] = 1;
    }

    $dateofbirth = date("Y-m-d", strtotime($_POST[txtdob]) );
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

        $sqlquery= "INSERT INTO tbl_call_checklist(checklist_salutation,checklist_name,agency,employee,checklist_contact_no,checklist_alter_mobile,checklist__email,added_date,checklist_status,lead_dob, lead_company_name, lead_nationality, lead_id_type, lead_id_no, lead_address, lead_city, lead_state, lead_country, lead_pincode, lead_bank, lead_account_no,lead_assigned_by,status_remark,checklist_hot_cold_warm,checklist_source,checklist_contact_type,agency_representative_id,direct_deal) values('$_POST[txtsalutation]','$_POST[txtpersonname]','$_POST[txtagent]','$_POST[txtsalesperson]','$_POST[txtmobile]','$_POST[txtaltermobile]','$_POST[txtemail]','".date('Y-m-d')."','$_POST[txtcheckstatus]','$dateofbirth','$_POST[txtcompany]','$_POST[txtnationality]','$_POST[txtidtypes]','$_POST[txtidno]','$_POST[txtaddress]','$_POST[txtBCity]','$_POST[txtBState]','$_POST[txtBCountry]','$_POST[txtBPincode]','$_POST[txtbankname]','$_POST[txtaccountno]','$_POST[txtassignedby]','$_POST[checklistnote]','$_POST[hotflag]','$_POST[txtsource]','$_POST[txtleadcontacttype]','$_POST[txtagentrep]','$_POST[direct_deal]')";
        // echo $sqlquery;die();
         
       $query= mysql_query($sqlquery,$link);
        if($query)
        {
           $last_id = mysql_insert_id();
          
            if(isset($_POST['historydate']) && $_POST['historydate']) {
              $_POST['historydate'] = date('Y-m-d', strtotime($_POST['historydate']));
            } else {
              $_POST['historydate'] = date('Y-m-d');
            }

            if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {} else {
              $_POST['ddlUnitNo'] = 0;
            }

            if(isset($_POST['txtstage']) && $_POST['txtstage']) {} else {
              $_POST['txtstage'] = 0;
            }

            $sql_callp = "INSERT INTO tbl_checklist_history(checklist_forin_id,history_date,history_type,histor_building,history_floor,history_unit,history_stage,history_remark,history_status,checklisthistory_name,checklisthistory_company) values('$last_id','$_POST[historydate]','$_POST[historytypes]','$_POST[complex]','$_POST[ddlFloorNo]','$_POST[ddlUnitNo]','$_POST[txtstage]','$_POST[remarkhistory]','$_POST[historystatus]','$_POST[txtchecklistname]','$_POST[txtchecklisthistory_company]')";
          // echo $sql_callp;die;

           if(mysql_query($sql_callp,$link)){
            //update unit status
            ////////////////////////
            //mysql_close($link);
            $sql_callp_last_id = mysql_insert_id();
            $sqllead_cp="UPDATE `tbl_checklist_history` set checklist_lead_id = 'LD00".$sql_callp_last_id."' where checlist_his_id= '".$sql_callp_last_id."'";  
              mysql_query($sqllead_cp,$link);

              if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                if($_POST['historystatus'] == "confirmed") {
                  $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['ddlUnitNo']."'";  
                  mysql_query($sqllead_unt_up,$link);
                }
              }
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
            
              $result=mysql_query($socialsql,$link); 


              }
              

            }
          $msg="Added Successfully";
            $a_url = WEB_URL . 'booking/checklist.php?m=add';
            header("Location: $a_url");
        }
        else
        {
          $msg="Error in Adding";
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

        $sqlupdate="UPDATE tbl_call_checklist SET checklist_salutation = '$_POST[txtsalutation]', checklist_name = '$_POST[txtpersonname]',checklist_contact_no='$_POST[txtmobile]',checklist_alter_mobile='$_POST[txtaltermobile]',checklist__email='$_POST[txtemail]',agency='$_POST[txtagent]',employee='$_POST[txtsalesperson]',checklist_status='$_POST[txtcheckstatus]',lead_dob='$dateofbirth',lead_company_name='$_POST[txtcompany]',lead_nationality='$_POST[txtnationality]',lead_id_type='$_POST[txtidtypes]',lead_id_no='$_POST[txtidno]',lead_address='$_POST[txtaddress]',lead_city='$_POST[txtBCity]',lead_state='$_POST[txtBState]',lead_country='$_POST[txtBCountry]',lead_pincode ='$_POST[txtBPincode]',lead_bank='$_POST[txtbankname]',lead_account_no='$_POST[txtaccountno]',lead_assigned_by='$_POST[txtassignedby]',status_remark='$_POST[checklistnote]',checklist_hot_cold_warm='$_POST[hotflag]',checklist_source='$_POST[txtsource]',checklist_contact_type='$_POST[txtleadcontacttype]',agency_representative_id='$_POST[txtagentrep]',direct_deal='$_POST[direct_deal]' WHERE call_checklist_id='$_POST[checklistid]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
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
      $msg="Error in Adding";
    }
    }
  }



if(isset($_GET['id'])){
  $resulting = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);
  $direct_deal=$rowcheck['direct_deal'];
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
  <h1>Add Deal</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Add Deal</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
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
          <label for="txtFBuilding"><span style="color:red;">*</span>Name :</label>
          <input type="text" name="txtpersonname" value="<?php echo $names; ?>" id="txtpersonname" required="" />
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
          <label for="txtagent"> Agent Representative :</label>
          <select name="txtagentrep" id="txtagentrep" class="form-control">
            <option value="">--Choose Agent Rep--</option>
            <?php 
            $rsrep = mysql_query("SELECT * FROM tbl_add_agency_reps WHERE rid='".$agency."' order by sno ASC",$link);

          while($rowsreps = mysql_fetch_array($rsrep)){?>
            <option <?php if($representid == $rowsreps['sno']){echo 'selected';}?> value="<?php echo $rowsreps['sno'];?>"><?php echo $rowsreps['d_name'];?></option>
            <?php } ?>
          </select>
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
              
              <option value="Cambodia" <?php if($nationality=='Cambodia'){echo 'selected';} ?>>
                  Cambodia
              </option>
              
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
          <label for="txtidno">Address</label>
          <textarea id="txtaddress" name="txtaddress">
              <?php echo $address; ?>
          </textarea>
        </div>
        
        <div class="form-group">
          <label for="txtBCity">City :</label>
          <input type="text" name="txtBCity" value="phnom penh" id="txtBCity" class="form-control" value="<?php echo $city; ?>">
        </div>
        
        <div class="form-group">
          <label for="txtBState">State/province :</label>
          <select name="txtBState" id="txtBState" class="form-control" required="required">
            <option value="">--Select State--</option>
       <option value="Phnom Penh" <?php if($state=='Phnom Penh'){echo 'selected';} ?>> Phnom Penh</option>
       <option value="Banteay Meanchey" <?php if($state=='Banteay Meanchey'){echo 'selected';} ?>> Banteay Meanchey Province</option>
       <option value="Battambang Province" <?php if($state=='Battambang Province'){echo 'selected';} ?>>Battambang Province</option>
       <option value="Kampong Cham Province" <?php if($state=='Kampong Cham Province'){echo 'selected';} ?>> Kampong Cham Province</option>
           
          </select>
        </div>
        
        <div class="form-group">
          <label for="txtBCountry">Country :</label>
          <select name="txtBCountry">
              
              <option value="Cambodia" <?php if($country=='Cambodia'){echo 'selected';} ?> >
                  Cambodia
              </option>
              
          </select>
             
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
          <label for="txtagent"> Assigned Sales Person :</label>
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




        
                     <div class="form-group">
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

            <div class="col-sm-12 box box-info box-body">
              <div class="toggleaddleadplandiv">


                         <div class="box-body">  
                          <div class="divforleaddethead">Add Lead Plan</div>
                            <div class="form-group">
                                <label for="txtchecklistname"><span style="color:red;">*</span>Name :</label>
                                  <input class="form-control" type="text" name="txtchecklistname" value="">
                              
                             </div> 

                             <div class="form-group">
                                <label for="txtchecklisthistory_company"><span style="color:red;"></span>Company :</label>
                                  <input class="form-control" type="text" name="txtchecklisthistory_company" value="">
                              
                             </div> 
                          
                            <div class="form-group"> 
                                <label for="txtFBuilding"><span style="color:red;">*</span>Type :</label>
                                  <select class="form-control" name="historytypes">
                                    
                                      <option value="">
                                                 -- Choose Type --
                                                </option>
                                      <option value="rental" <?php if($row['history_type']=='rental'){echo 'selected';} ?>>
                                          Rental
                                      </option>
                                      <option value="deal" <?php if($row['history_type']=='deal'){echo 'selected';} ?>>
                                          Deal
                                      </option>
                                  </select>
                              </div>
                               
                           <div class="form-group">
                                <label for="txtFBuilding"><span style="color:red;">*</span>Date :</label>
                                  <input id="historydate5" class="form-control" type="text" name="historydate" value=<?php echo $row['history_date'];  ?>>
                              
                             </div> 
                         
                          
                           
                        
                             
                            <div class="form-group">
                                  <label for="ddlbuilding">Complex :</label>
                                  <select name="complex" id="complex" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php 
                                  $result_complex = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC",$link);
                                while($row_cpomplex = mysql_fetch_array($result_complex)){?>
                                    <option <?php if($row['histor_building'] == $row_cpomplex['bldid']){echo 'selected';}?> value="<?php echo $row_cpomplex['bldid'];?>"><?php echo $row_cpomplex['name'];?></option>
                                    <?php } ?>
                                  </select>
                                </div>
                             
                             
                             <div class="form-group">
                                  <label for="ddlFloorNo">Subdivision :</label>
                                  <select class="form-control" name="ddlFloorNo" id="ddlFloorNo" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php 
                                    if($row['histor_building']!=''){
                                  $result_floor = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$row['histor_building']."'  order by tbl_building_floor.building_floor_id ASC",$link);
                                while($row_floor = mysql_fetch_array($result_floor)){?>
                                    <option <?php if($floor_id == $row_floor['building_floor_id']){echo 'selected';}?> value="<?php echo $row_floor['building_floor_id'];?>"><?php echo $row_floor['floor_no'];?></option>
                                    <?php } } ?>
                                  </select>
                                </div>
                                
                                
                                
                                <div class="form-group">
                                  <label for="ddlUnitNo">Unit :</label>
                                  <select name="ddlUnitNo" id="ddlUnitNo" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php 
                                    if($row['history_unit']!=''){
                                  $result_unit = mysql_query("SELECT * FROM tbl_add_unit WHERE uid='".$unit_id."' order by uid ASC",$link);
                                while($row_unit = mysql_fetch_array($result_unit)){?>
                                    <option <?php if($row['history_unit'] == $row_unit['uid']){echo 'selected';}?> value="<?php echo $row_unit['uid'];?>"><?php echo $row_unit['unit_no'];?></option>
                                    <?php } } ?>
                                  </select>
                                </div>
                                
                                <div class="form-group"> 
                                <label for="txtFBuilding"><span style="color:red;">*</span>Status :</label>
                                  <select name="historystatus" class="form-control">                                   
                                     
                                      <!-- <option value="active" <?php if($row['history_status']=='active'){echo 'selected';} ?>>
                                          Active
                                      </option> -->
                                      
                                      <option value="confirmed" <?php if($row['history_status']=='confirmed'){echo 'selected';} ?>>
                                          Confirmed
                                      </option>
                                  </select>
                              </div>
                                
                             
                             

                              <div class="form-group">
                                <label for="txtFBuilding">Remarks :</label>
                                  <input class="leadtrhet form-control" type="text" name="remarkhistory" value=<?php echo $row['history_remark'];  ?>>
                              </div>

                       
                               <!----Stage starts-->
                      
                               <input type="hidden" name="leadhisid" id="leadhisid" value="">

                    </div>


                        </div>
              </div>

        <div class="form-group buttonrightclass">
          <input type="submit" name="submitchecklist" class="btn btn-primary ouis ppp" value="Add"/>
        </div>
    
       </div>
        
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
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



     $('body').on('change', '#txtagent', function(event){

              var agentid=$(this).val();
            
            //$(this).find('[name=submitaddhistory]').attr('disabled','');
           
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/getagencyrepresent.php"; ?>',
          
          data: {agentid:agentid},
          success: function(data){
            $('#txtagentrep').html(data);
          },
         
        });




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
</script>




<?php include('../footer.php'); ?>

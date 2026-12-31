<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$ridd = $_GET['lid'];
$booking = mysql_query("SELECT tbl_leads.*, tbl_add_employee.* FROM tbl_leads LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_leads.lead_employee WHERE tbl_leads.lead_id ='".$ridd."'");
 while($rows = mysql_fetch_array($booking)){ 
  
  
            
  
?>

<section class="content-header">
  <h1>Edit Deals</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Edit Deals</li>
    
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
      <form onSubmit="return validateMe();" id="leadformupdatesubmit" action="" method="post" enctype="multipart/form-data">
   
      <input type="hidden" name="txtleadids" value="<?php echo $rows['lead_id']; ?>">
        <div class="box-body">
          
          <div id="errobookingleadupmessage">
          </div>

          <div class="form-group">
          <label for="txtsalutation">Salutation :</label>
          <?php $salutaion = array('Mr','Ms','Dr') ?>
          <select  name="txtsalutation" id="txtsalutation">
            <?php foreach($salutaion as $salut) { ?>
            <option value="<?php echo $salut ?>" <?php if(gw_eq($salut,$rows['lead_salutation'])){echo 'selected';}  ?>>
              <?php echo $salut; ?>
            </option>
          <?php } ?>
          </select>
          
    </div>


     <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Name :</label>
          <input value="<?php echo $rows['lead_name']; ?>" type="text" name="txtpersonname" value="" id="txtpersonname" required="" />
        </div>

        <div class="form-group">
          <label for="txtposition">Position :</label>
          <?php $positions = array('Chairman','Internal Manager','Finance Manager','Accounting Manager','HR & Administration','IT Manager','Marketing Manager','Sales Manager','Sales','Construction Manager','Govt Officer','Sales Agent') ?>
          <select  name="txtposition" id="txtposition">
            <?php foreach($positions as $position) { ?>
            <option value="<?php echo $position ?>" <?php if(gw_eq($position,$rows['lead_position'])){echo 'selected';}  ?>>
              <?php echo $position; ?>
            </option>
          <?php } ?>
          </select>
          
    </div>
    
      <div class="form-group">
          <label for="txtFname"><span style="color:red;">*</span>Contact Number</label>
          <input value="<?php echo $rows['lead_mobile']; ?>" type="number" name="txtmobile" value="" id="txtmobile" required="" />
        </div>
        <div class="form-group">
          <label for="txtFname">Alternate Mobile</label>
          <input value="<?php echo $rows['lead_alter_mobile']; ?>"  type="number" name="txtaltermobile" value="" id="txtaltermobile"  />
        </div>
    
        <div class="form-group">
          <label for="txtFPrice">Email</label>
          <input value="<?php echo $rows['lead_alter_email']; ?>" type="email" name="txtemail"  id="txtemail"  />
        </div>
        
        <div class="form-group">
          <label for="txtFPrice">Date of Birth</label>
          <input type="date" name="txtdob" value="<?php echo $rows['lead_dob']; ?>" id="txtdob" />
        </div>
        
        <div class="form-group">
          <label for="txtFPrice">Company Name</label>
          <input type="text" value="<?php echo $rows['lead_company_name']; ?>" name="txtcompany" value="" id="txtcompany" />
        </div>
        
        
         <div class="form-group">
          <label for="txtnationality">Nationality</label>
          <select name="txtnationality">
              
              <option value="Cambodia" <?php if($rows['lead_nationality']=='Cambodia'){echo 'selected';} ?>>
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
              <option value="1" <?php if($rows['lead_id_type']=='1'){echo 'selected';} ?>>
                  National Id
              </option>
              <option value="2" <?php if($rows['lead_id_type']=='2'){echo 'selected';} ?> >
                  Passport
              </option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="txtidno">Id No</label>
          <input type="text" value="<?php echo $rows['lead_id_no']; ?>" name="txtidno"  id="txtidno" />
        </div>
        
        
        <div class="form-group">
          <label for="txtidno">Address</label>
          <textarea id="txtaddress" name="txtaddress">
              <?php echo $rows['lead_address']; ?>
          </textarea>
        </div>
        
        <div class="form-group">
          <label for="txtBCity">City :</label>
          <input type="text" name="txtBCity" value="<?php echo $rows['lead_city']; ?>" id="txtBCity" class="form-control">
        </div>
        
        <div class="form-group">
          <label for="txtBState">State/province :</label>
          <select name="txtBState" id="txtBState" class="form-control" required="required">
            <option value="">--Select State--</option>
			 <option value="Phnom Penh" <?php if($rows['lead_state']=='Phnom Penh'){echo 'selected';} ?>> Phnom Penh</option>
			 <option value="Banteay Meanchey" <?php if($rows['lead_state']=='Banteay Meanchey'){echo 'selected';} ?>> Banteay Meanchey Province</option>
			 <option value="Battambang Province" <?php if($rows['lead_state']=='Battambang Province'){echo 'selected';} ?>>Battambang Province</option>
			 <option value="Kampong Cham Province" <?php if($rows['lead_state']=='Kampong Cham Province'){echo 'selected';} ?>> Kampong Cham Province</option>
           
          </select>
        </div>
        
        <div class="form-group">
          <label for="txtBCountry">Country :</label>
            <select name="txtBCountry">
              
              <option value="Cambodia" <?php if($rows['lead_country']=='Cambodia'){echo 'selected';} ?>>
                  Cambodia
              </option>
              
          </select>
             
        </div>
        
        <div class="form-group">
          <label for="txtBPincode">Zip code :</label>
          <input type="text" name="txtBPincode" id="txtBPincode" class="form-control" value="<?php echo $rows['lead_pincode']; ?>">
        </div>
        
        
        <div class="form-group">
          <label for="txtbankname">Bank Name :</label>
          <input type="text" name="txtbankname" id="txtbankname" class="form-control" value="<?php echo $rows['lead_bank']; ?>">
        </div>
        
        
        <div class="form-group">
          <label for="txtaccountno">Bank Account No :</label>
          <input type="text" name="txtaccountno" id="txtaccountno" class="form-control" value="<?php echo $rows['lead_account_no']; ?>">
        </div>
        
        
         
        
        
        <div class="form-group">
          <label for="txtFSqft">Lead Source</label>
           <select name="txtsource" id="txtsource" >

            <?php 

                        $sourcestatus = mysql_query("SELECT tbl_lead_source.* FROM tbl_lead_source ORDER BY tbl_lead_source.lead_source_id ASC"); 

                       while($source = mysql_fetch_array($sourcestatus)){ ?>
                          <option value="<?php echo $source['lead_source_id']; ?>" <?php if(gw_eq($rows['lead_source'],$source['lead_source_id'])){echo 'selected';} ?>>
                            <?php echo $source['lead_source_name']; ?>
                          </option>
                        <?php } ?>

          </select>
        </div>

        <div class="form-group extemp">
          <label for="txtFSqft">Referal Employee</label>
           <select name="txtreferalemployee" id="txtreferalemployee" >
               
                           <option value="">
                           -- Select Employee --
                          </option>
                       <?php 
                      $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC");
                       while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>" <?php if(gw_eq($rows['leademployee_referal'],$emp['eid'])){echo 'selected';} ?>>
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>
        </select>
        </div>

        <div class="form-group extref">
          <label for="txtFPrice">External Referal</label>
          <input type="text" name="externalreferal" value="<?php echo $rows['lead_external_referal']; ?>" id="externalreferal" />
        </div>

        <div class="form-group">
          <label for="txtFPrice">Notes</label>
          <textarea class="minheighttextarea" name="txt_booking_notes"><?php echo $rows['lead_remark']; ?></textarea>
        </div>
    
        
          <?php //if($_SESSION['login_type']!='3'){ 

                  $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC"); ?>
        
                    
                    <div class="form-group">
                      <label for="txtFPrice">Assigned to :</label>
                        <select name="txtempid" >
                       <?php while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>" <?php if(gw_eq($emp['eid'],$rows['lead_employee'])){echo 'selected';} ?>>
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

                        </select>
                      </div>
                   
                 
                
              <?php //} ?>
              
              <?php  //} ?>
              
             
              
                        
                        <div class="form-group">
                      <label for="txtassignedby">Assigned By :</label>
                        <select name="txtassignedby" >
                            <option value="">Select</option>
                       <?php 
                       $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC");
                       while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>" <?php if(gw_eq($emp['eid'],$rows['lead_assigned_by'])){echo 'selected';} ?>>
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

                        </select>
                      </div>
              
              

              <div class="form-group">
                      <label for="agent"> Agent </label>
                      <select name="agenidtxt"  >
                       <?php 

                        $agents = mysql_query("SELECT tbl_add_agency.* FROM tbl_add_agency ORDER BY tbl_add_agency.fid DESC"); 

                       while($agnt = mysql_fetch_array($agents)){ ?>
                          <option value="<?php echo $agnt['fid']; ?>" <?php if(gw_eq($agnt['fid'],$rows['lead_agent'])){echo 'selected';} ?>>
                            <?php echo $agnt['floor_no']; ?>
                          </option>
                        <?php } ?>

                        </select>
                </div>

                <div class="form-group">
                      <label for="remark"> Remark </label>
                      <textarea class="minheighttextarea" name="remark2"><?php echo $rows['lead_remark2']; ?></textarea>
                </div>


                <div class="form-group">
                      <label for="txtleadtype">Lead Type</label>
                      <select name="txtleadtype">
                        <?php 

                        $leadtypes = mysql_query("SELECT tbl_leadmain_type.* FROM tbl_leadmain_type ORDER BY tbl_leadmain_type.leads_type_id ASC"); 

                       while($leadtype = mysql_fetch_array($leadtypes)){ ?>
                          <option value="<?php echo $leadtype['leads_type_id']; ?>" <?php if(gw_eq($rows['lead_type'],$leadtype['leads_type_id'])){echo 'selected';} ?>>
                            <?php echo $leadtype['leads_type_name']; ?>
                          </option>
                        <?php } ?>

                        
                      </select>

              </div>

               <div class="form-group">
                      <label for="txtleadcontacttype">contact Type</label>
                      <select name="txtleadcontacttype">
                        <?php 

                        $contacttypes = mysql_query("SELECT tbl_lead_contact_type.* FROM tbl_lead_contact_type ORDER BY tbl_lead_contact_type.contact_type_id ASC"); 

                       while($contacttype = mysql_fetch_array($contacttypes)){ ?>
                          <option value="<?php echo $contacttype['contact_type_id']; ?>" <?php if(gw_eq($rows['lead_contact_type'],$leadtype['contact_type_id'])){echo 'selected';} ?>>
                            <?php echo $contacttype['contact_type_name']; ?>
                          </option>
                        <?php } ?>

                        
                      </select>

              </div>

              
              <div class="form-group">
                      <label for="txtstatus">Status</label>
                      <select name="statustxtnew">
<?php 

                        $status = mysql_query("SELECT tbl_lead_status.* FROM tbl_lead_status ORDER BY tbl_lead_status.lead_status_id ASC"); 

                       while($leadstatus = mysql_fetch_array($status)){ ?>
                          <option value="<?php echo $leadstatus['lead_status_id']; ?>" <?php if(gw_eq($rows['lead_status'],$leadstatus['lead_status_id'])){echo 'selected';} ?>>
                            <?php echo $leadstatus['lead_status_name']; ?>
                          </option>
                        <?php } ?>

                      </select>

              </div>

              <div class="form-group">
                      <label for="txtFPrice"><input value="1" name="hotflag" type="radio" <?php if($rows['lead_hot_flag']=='1'){echo 'checked';} ?> > Hot</label>
                      <label for="txtFPrice"><input value="2" name="hotflag" type="radio" <?php if($rows['lead_hot_flag']=='2'){echo 'checked';} ?> > Warm</label>
                      <label for="txtFPrice"><input value="3" name="hotflag" type="radio" <?php if($rows['lead_hot_flag']=='3'){echo 'checked';} ?> > Cold</label>

              </div>
              
              <div class="form-group cold">
                <label >Cold Remark</label>
                <textarea value="" name="cold_remark">
                  
                </textarea>
              </div>

              <div class="form-group">
                <label for="uploaded_file">Lead Photo</label>
                <input type="file" name="uploaded_file" value="" id="uploaded_file"  />
              </div>

              <div>
                <img style="height:100px;width:100px;" id="output" src="<?php echo WEB_URL.'uploads/leads/'.$rows['lead_photo']; ?>"/>
                <input type="hidden" value="<?php echo $rows['lead_photo']; ?>" name="txtimgurl">
              </div>

        
    
       </div>
       
       
       <div class="col-sm-12">
   <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th style="text-align: left;">Manage social Links</th>
                        <th style="text-align: right;"><input type="button" class="add-row btn btn-primary" value="Add Row">  
                        <th>
                            <button type="button" class="delete-row btn btn-danger">Delete Row</button></th>
                        </th>
                    </tr>         
                </thead>
                <tbody >
                    <tr>
                       
                           
                                        <th>Sr. No.</th>
                                        <th>Social Name</th>
                                        <th>Social Link</th> 

                                    </tr> 
                                    <tbody id="slot_details">
                                      
  <?php
//$pslotno=explode(',',$row['parking_slotno']);
 // $pslottype=explode(',',$row['parking_type']); 

    

   



   ?>
   
  <?php  $socialmedia = mysql_query("SELECT * FROM tbl_lead_social_media WHERE tbl_lead_social_media.lead_social_lead_id ='".$_GET['lid']."'");


      while($socials = mysql_fetch_array($socialmedia)){  ?>
     <tr>                          
                                        <td>
                                            
                                            
                                            <input type='checkbox' name='record[]' value="<?php echo $socials['lead_social_id']; ?>"></td>
                                        <td><input type='hidden' name='primaryidsocial[]' value="<?php echo $socials['lead_social_id']; ?>">
                                            <input type="text" name="txtsocialname[]" value="<?php echo $socials['lead_social_social_name']; ?>"  class='form-control'  />
                                        </td>    
                                        <td>
                                            <input type="text" name="txtsociallink[]" class='form-control' value="<?php echo $socials['lead_social_link']; ?>" />    
                                        </td>
                                     
                     
                     
                                    </tr>

                                    <?php } ?>     
                             
                                </tbody>
                            </table>
                        
                           
                </div>
       
        <div class="col-sm-10">
      </div>
  <div class="col-sm-2" style="margin-bottom: 42px;">
   
            <div class="form-group buttonrightclass">
          <input type="submit" name="submitupdatelead" class="btn btn-primary ouis ppp" value="Update"/>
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
    .minheighttextarea{
        height: 98px;
    }
</style>
<script>
          var hotflagval= '<?php echo $rows['lead_hot_flag'] ?>';
          if(hotflagval=='3') { 

                  $('.cold').show();


               }else{
                $('.cold').hide();
           }
         
          var sourceid = '<?php echo $rows['lead_source'];?>';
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


          $(document).ready(function(){
    
        $('body').on('click', '[name=hotflag]', function(){

            
              if($(this).is(':checked') && $(this).val()=='3') { 

                  $('.cold').show();


               }else{
                $('.cold').hide();
               }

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

<?php } ?>
<script type="text/javascript">
// For Adding and Deleting New Row start -----------------------------------------------------------
$(document).ready(function()
{  
    $(".add-row").click(function()
    {  
        var html  = "";
        html     += "<tr> <td><input type='checkbox' name='record[]' value=''><input type='hidden' name='primaryidsocial[]' value=''></td>";   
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

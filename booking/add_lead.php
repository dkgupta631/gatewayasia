<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
?>

<section class="content-header">
  <h1>Add Leads</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Add new lead</li>
    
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
      <form onSubmit="return validateMe();" id="leadformsubmit" action="" method="post" enctype="multipart/form-data">
   
    
        <div class="box-body">
          
          <div id="errobookingmessage">
          </div>

          <div class="form-group">
          <label for="txtsalutation">Customer :</label>
          <select name="customerselect">
            <option value="">
              Select Customer
            </option>
       <?php   $result1 = mysql_query("SELECT tbl_call_checklist.* FROM tbl_call_checklist");
        
        while($row1 = mysql_fetch_array($result1)){ ?>
            <option value="<?php echo $row1['call_checklist_id']; ?>"><?php echo $row1['checklist_salutation'].' '.$row1['checklist_name']; ?></option>
        <?php } ?>
      </select>
        </div>
      <div class="form-group">
          <label for="txtsalutation">Salutation :</label>
          <?php $salutaion = array('Mr','Ms','Dr') ?>
          <select  name="txtsalutation" id="txtsalutation">
            <?php foreach($salutaion as $salut) { ?>
            <option value="<?php echo $salut ?>">
              <?php echo $salut; ?>
            </option>
          <?php } ?>
          </select>
          
    </div>
     <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Name :</label>
          <input type="text" name="txtpersonname" value="" id="txtpersonname" required="" />
    </div>

    <!--<div class="form-group">
          <label for="txtposition">Position :</label>
          <?php $positions = array('Chairman','Internal Manager','Finance Manager','Accounting Manager','HR & Administration','IT Manager','Marketing Manager','Sales Manager','Sales','Construction Manager','Govt Officer','Sales Agent') ?>
          <select  name="txtposition" id="txtposition">
            <?php foreach($positions as $position) { ?>
            <option value="<?php echo $position ?>">
              <?php echo $position; ?>
            </option>
          <?php } ?>
          </select>
          
    </div>-->
    
      <div class="form-group">
          <label for="txtFname"><span style="color:red;">*</span>Contact Number</label>
          <input type="number" name="txtmobile" value="" id="txtmobile" required="" />
        </div>
        <div class="form-group">
          <label for="txtFname">Alternate Mobile</label>
          <input type="number" name="txtaltermobile" value="" id="txtaltermobile"  />
        </div>
    
        <div class="form-group">
          <label for="txtFPrice">Email</label>
          <input type="email" name="txtemail" value="" id="txtemail" />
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

        <div class="form-group extemp">
          <label for="txtFSqft">Referal Employee</label>
           <select name="txtreferalemployee" id="txtreferalemployee" >
               
                           <option value="">
                           -- Select Employee --
                          </option>
                       <?php
                       $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC");
                        while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>">
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>
        </select>
        </div>

        <div class="form-group extref">
          <label for="txtFPrice">External Referal</label>
          <input type="text" name="externalreferal" value="" id="externalreferal" />
        </div>

        <div class="form-group">
          <label for="txtFPrice">Notes</label>
          <textarea class="minheighttextarea" name="txt_booking_notes"></textarea>
        </div>
    
        
          <?php //if($_SESSION['login_type']!='3'){ 

                  $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC"); ?>
        
                    
                    <div class="form-group">
                      <label for="txtFPrice">Employee</label>
                     
                        <select name="txtempid" >
                           <option value="">
                           -- Assign Employee --
                          </option>
                       <?php while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>">
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

                        </select>
                      </div>
                   
                 
                
              <?php //} ?>

              <div class="form-group">
                      <label for="agent"> Agent </label>
                      <select name="agenidtxt"  >
                       <?php 

                        $agents = mysql_query("SELECT tbl_add_agency.* FROM tbl_add_agency ORDER BY tbl_add_agency.fid DESC"); 

                       while($agnt = mysql_fetch_array($agents)){ ?>
                          <option value="<?php echo $agnt['fid']; ?>">
                            <?php echo $agnt['floor_no']; ?>
                          </option>
                        <?php } ?>

                        </select>
                </div>

                <div class="form-group">
                      <label for="remark" > Remark </label>
                      <textarea class="minheighttextarea" name="remark2"></textarea>
                </div>



                 <div class="form-group">
                      <label for="txtleadtype">Lead Type</label>
                      <select name="txtleadtype">
                        <?php 

                        $leadtypes = mysql_query("SELECT tbl_leadmain_type.* FROM tbl_leadmain_type ORDER BY tbl_leadmain_type.leads_type_id ASC"); 

                       while($leadtype = mysql_fetch_array($leadtypes)){ ?>
                          <option value="<?php echo $leadtype['leads_type_id']; ?>">
                            <?php echo $leadtype['leads_type_name']; ?>
                          </option>
                        <?php } ?>

                        
                      </select>

              </div>

               <div class="form-group">
                      <label for="txtleadcontacttype">Call Plan</label>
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
                      <label for="txtstatus">Status</label>
                      <select name="statustxtnew">
                        <?php 

                        $status = mysql_query("SELECT tbl_lead_status.* FROM tbl_lead_status ORDER BY tbl_lead_status.lead_status_id ASC"); 

                       while($leadstatus = mysql_fetch_array($status)){ ?>
                          <option value="<?php echo $leadstatus['lead_status_id']; ?>">
                            <?php echo $leadstatus['lead_status_name']; ?>
                          </option>
                        <?php } ?>

                        
                      </select>

              </div>
              <div class="form-group textadforz">
                      <label for="txtFPrice"><input value="1" name="hotflag" type="radio" > Hot</label>
                      <label for="txtFPrice"><input value="2" name="hotflag" type="radio" > Warm</label>
                      <label for="txtFPrice"><input value="3" name="hotflag" type="radio" > Cold</label>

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

        <div class="form-group buttonrightclass">
          <input type="submit" name="submitschedule" class="btn btn-primary ouis ppp" value="Add"/>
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


$(document).ready(function(){
          $('.cold').hide();
         $('body').on('click', '[name=hotflag]', function(){

            
              if($(this).is(':checked') && $(this).val()=='3') { 

                  $('.cold').show();


               }else{
                $('.cold').hide();
               }

         });  
        $('body').on('change', '[name=customerselect]', function(){
          var checkval = $(this).val();
           $.ajax({
          type: 'POST',
          dataType: "json",
          url: '<?php echo WEB_URL."ajax/customerselectnews.php"; ?>',
          
          data: {checkval : checkval},
          success: function(data){
           console.log(data.checklist_name);
           $('[name=txtsalutation] option[value="'+data.checklist_salutation+'"]').attr('selected','');
           $('[name=txtpersonname]').val(data.checklist_name);
          // $('[name=txtposition] option[value="'+data.checklist_position+'"]').attr('selected','');
           $('[name=txtmobile]').val(data.checklist_contact_no);

           $('[name=txtaltermobile]').val(data.checklist_alter_mobile);

           $('[name=txtemail]').val(data.checklist__email);
          
          },
         
        });
        });
      });


</script>


<?php include('../footer.php'); ?>

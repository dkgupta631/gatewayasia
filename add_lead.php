<?php require_once __DIR__ . '/php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . gw_const('WEB_URL') . "logout.php");
	die();
}
?>

<section class="content-header">
  <h1>Add Leads</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo gw_const('WEB_URL')?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Add new lead</li>
    
  </ol>
</section>

<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
      </div>
      <form onSubmit="return validateMe();" id="leadformsubmit" action="" method="post" enctype="multipart/form-data">
   
    
        <div class="box-body">
          
          <div id="errobookingmessage">
          </div>
     <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Name :</label>
          <input type="text" name="txtpersonname" value="" id="txtpersonname" required="" />
        </div>
    
      <div class="form-group">
          <label for="txtFname"><span style="color:red;">*</span>Contact Number</label>
          <input type="number" name="txtmobile" value="" id="txtmobile" required="" />
        </div>
        <div class="form-group">
          <label for="txtFname"><span style="color:red;">*</span>Alternate Mobile</label>
          <input type="number" name="txtaltermobile" value="" id="txtaltermobile" required="" />
        </div>
    
        <div class="form-group">
          <label for="txtFPrice"><span style="color:red;">*</span>Email</label>
          <input type="email" name="txtemail" value="" id="txtemail" required="" />
        </div>
        <div class="form-group">
          <label for="txtFSqft"><span style="color:red;">*</span>Source</label>
           <select name="txtsource" id="txtsource" required=""><option value="Website">Website</option><option value="Tele Calling">Tele Calling</option><option value="Email">Email</option><option value="Social">Social</option><option value="Others">Others</option></select>
        </div>

        <div class="form-group">
          <label for="txtFPrice"><span style="color:red;">*</span>Notes</label>
          <textarea name="txt_booking_notes"></textarea>
        </div>
    
        
          <?php if($_SESSION['login_type']!='3'){ 

                  $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC"); ?>
        
                    
                    <div class="form-group">
                      <label for="txtFPrice">Employee</label>
                        <select name="txtempid" >
                       <?php while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>">
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

                        </select>
                      </div>
                   
                 
                
              <?php } ?>


        <div class="form-group">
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




<?php include('../footer.php'); ?>

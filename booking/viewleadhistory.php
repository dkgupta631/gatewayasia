<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$ridd = $_GET['id'];



$booking = mysql_query("SELECT tbl_leads.*, tbl_add_employee.* FROM tbl_leads INNER JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_leads.lead_employee WHERE tbl_leads.lead_id ='".$ridd."' ORDER BY tbl_leads.lead_id DESC");


?>

<section class="content-header">
  <h1>Lead History</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Lead History</li>
    
  </ol>
</section>
<?php while($rows = mysql_fetch_array($booking)){ 
  
  
            
  ?>
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
      </div>
      
   
    
        <div class="box-body">
          <div class="form-group">
            <label>
              Lead Id :
            </label>
            <label>
              <?php echo $rows['lead_ref_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Lead Name :
            </label>
            <label>
              <?php echo $rows['lead_name']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Contact No :
            </label>
            <label>
              <?php echo $rows['lead_mobile']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Alternate contact No :
            </label>
            <label>
              <?php echo $rows['lead_alter_mobile']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Alternate Email :
            </label>
            <label>
              <?php echo $rows['lead_alter_email']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Lead Source :
            </label>
            <label>
              <?php echo $rows['lead_source']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Lead Remark :
            </label>
            <label>
              <?php echo $rows['lead_remark']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Assigned To :
            </label>
            <label>
              <?php echo $rows['e_name']; ?>
            </label>
          </div>

          </div>
                  
                
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
          </div>
          </section>





<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
          
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php //echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              
              <th>Date</th>
              <th>Lead Type</th>
              <th>Remarks</th>
              <th>Assignes Entities</th>
              <th>Action</th>
              
            </tr>
          </thead>
          <tbody>
    <?php


      $resulthis = mysql_query("SELECT tbl_lead_history.* FROM tbl_lead_history WHERE tbl_lead_history.history_lead_id='".$ridd."'");

       while($rowhis = mysql_fetch_array($resulthis)){
          
        
        ?>
            <tr>
              <td><?php echo $rowhis['history_date']; ?></td>
              <td><?php echo $rowhis['history_type']; ?></td>
              <td><?php echo $rowhis['history_remark']; ?></td>
              <td></td>
              <td>
                <a class="btn btn-danger" data-toggle="tooltip" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
              </td>
            </tr>
            <?php } mysql_close($link); ?>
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



<?php } ?>



<?php include('../footer.php'); ?>

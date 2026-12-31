<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
?>
<?php
error_reporting(0);
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_rented_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
	$sqlx= "DELETE FROM `tbl_add_contract` WHERE rid = ".$_GET['id'];
	mysql_query($sqlx,$link); 
	$delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
	$addinfo = 'block';
	$msg = $_data['added_renter_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
	$addinfo = 'block';
	$msg = $_data['update_renter_successfully'];
}
if($_GET['send']=="mail")
{
echo "send";
$result = mysql_query("SELECT * FROM tbl_add_contract where rid='".$_GET['sid']."'");;
      $row = mysql_fetch_array($result);
      $to = $row["r_ee"];//$this->session->printorder['customer']['email'];
$subject = "Contract Details";

$message = "
<html>
<head>
<title>HTML email</title>
</head>
<body>
    Contract Confirmation<br>
Thank you for contract withus. 
  
   

</body>
</html>
";
/* Your order number is :'". $this->session->printorder['orderid']."'
Name : '". $this->session->printorder['customer']['firstname'].' '.$this->session->printorder['customer']['lastname']"' <br>
    Phone No  : '". $this->session->printorder['customer']['phone']"' <br>
   Appoinment Date  : '". $this->session->printorder['scheduled']['date']"' <br>
     Appoinment Time  : '". $this->session->printorder['scheduled']['time']"' <br>
     Technician for you:  : '". $this->session->locationorder['userlocationdistrict']['technicianname']"' <br>
     
Total Order Amount:  : '".number_format($this->session->printorder['total'], 2)"' <br>
<table>
<tr>
<th>Firstname</th>
<th>Lastname</th>
</tr>
<tr>
<td>John</td>
<td>Doe</td>
</tr>
</table>*/
// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <call4aijimohan@gmail.com>' . "\r\n";
//$headers .= 'Cc: myboss@example.com' . "\r\n";

mail($to,$subject,$message,$headers);
				
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo 'Contract List';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_renter_information_breadcam'];?></li>
	<li class="active"><?php echo $_data['renter_list'];?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_renter_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_contract/rent_cont_add.php" data-original-title="<?php echo $_data['add_new_rent_breadcam'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Contract List';?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th><?php echo 'Renter';?></th>
              <th><?php echo 'From';?></th>
              <th><?php echo 'To';?></th>
              <th><?php echo 'Unit';;?></th>
             
              <th><?php echo 'Action'?></th>
            </tr>
          </thead>
          <tbody>
            <?php

            $result = mysql_query("SELECT *,a.rid as contractid FROM tbl_add_contract AS a INNER JOIN tbl_booking AS b ON a.booking_id   = b.booking_id INNER JOIN tbl_add_rent AS c ON b.renter_id   = c.rid   where a.r_status=1");
  
while($row = mysql_fetch_array($result)){

				//$result = mysql_query("SELECT *,a.rid as contractid FROM tbl_add_contract a INNER JOIN tbl_add_rent AS b ON a.renter_id   = b.rid INNER JOIN tbl_add_unit AS c ON a.unit_id   = c.uid   where a.r_status=1");;
			//while($row = mysql_fetch_array($result)){
					
				
				?>
            <tr>
              <td><?php echo $row['r_full_name']; ?></td>
              <td><?php echo $row['r_contract_from'] ?></td>
              <td><?php echo $row['r_contract_to']; ?></td>
             <td><?php //echo $row['unit_no']; ?></td>
              
              <td><!--<a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onClick="$('#nurse_view_<?php echo $row['contractid']; ?>').modal('show');" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> -->
			  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>rent_contract/rent_cont_add.php?eid=<?php echo $row['contractid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
			  <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteRent(<?php echo $row['contractid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
			 
               <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>rent_contract/rent_contract.php?id=<?php echo $row['contractid']; ?>" data-original-title="Generate">Generate</a> 
			   <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL;?>rent_contract/rent_cont_list.php?sid=<?php echo $row['contractid']; ?>&send=mail" data-original-title="Send Mail">Send</a> 
			    <div id="nurse_view_<?php echo $row['contractid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title"><?php echo 'Contract Details';?></h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div><img style="width:100px;height:100px;border-radius:100px;" src="<?php echo $image;  ?>" /></div>
                        <div class="model_title"><?php echo $row['r_name']; ?></div>
                      </div>
                      

                      <div class="modal-body">
                        <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3><button onclick="myFunction()"  style="float: right;">Print this page</button>
                        <div class="row">
                          <div class="col-xs-12 "> 
                          
                           <table class="table tablcss">
                
                                     <tbody>
                                         <tr>
                                             <td><b><?php echo $_data['add_new_form_field_text_1'];?> :</b></td>
                                             <td><?php echo $row['r_name']; ?></td>
                                         </tr>
                                         
                                          <tr>
                                             <td><b><?php echo 'Contract From';?>:</b></td>
                                             <td><?php echo $row['r_email']; ?></td>
                                         </tr>
                                         
                                         
                                         
                                          <tr>
                                             <td><b><?php echo 'Contract To';?> :</b></td>
                                             <td><?php echo $row['r_contact']; ?></td>
                                         </tr>
                                         
                                         
                                          <tr>
                                             <td><b><?php echo 'Contract Description';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_address']); ?></td>
                                         </tr>
                                         
                                          <tr>
                                             <td><b><?php echo 'Billing Cycle';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_emp']); ?></td>
                                         </tr>

                                          <tr>
                                             <td><b><?php echo 'Rent ($ per month)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_ee']); ?></td>
                                         </tr>


                                          <tr>
                                             <td><b><?php echo 'Electricity ($ per Kilowatt hours/Fixed)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_ecn']); ?></td>
                                         </tr>

                                                                                   <tr>
                                             <td><b><?php echo 'Water ($ per Cubic meter/ Fixed)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_nid']); ?></td>
                                         </tr>

                                                                                 <tr>
                                             <td><b><?php echo 'Internet ($ per rental period)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_visa']); ?></td>
                                         </tr>

                                                                             <tr>
                                             <td><b><?php echo 'Service Charge ($ per rental period)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_notes']); ?></td>
                                         </tr>

                                                                          <tr>
                                             <td><b><?php echo 'Laundry ($ per rental period)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_dependence']); ?></td>
                                         </tr>

                                                                 <tr>
                                             <td><b><?php echo 'Deposit ($)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_file_name']); ?></td>
                                         </tr>

                     <tr>
                                             <td><b><?php echo 'Other 1 ($ per rental period)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_rent_pm']); ?></td>
                                         </tr>

                                           <tr>
                                             <td><b><?php echo 'Description 1 ($ per rental period)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_date']); ?></td>
                                         </tr>

                                           <tr>
                                             <td><b><?php echo 'Other 2 ($ per rental period)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_password']); ?></td>
                                         </tr>

                                          <tr>
                                             <td><b><?php echo 'Description 2 ($ per rental period)';?> :</b></td>
                                             <td><?php echo strip_tags($row['r_reference']); ?></td>
                                         </tr>

    </tbody>
  </table>
  
  
           
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- /.modal-content -->
                  </div>
                </div></td>
            </tr>
            <?php } mysql_close($link); ?>
            
            
            
          </tbody>
        </table>
        
    
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  
   </div>
   
  <!-- /.col -->
</div>
<!-- /.row -->


<script type="text/javascript">
function deleteRent(Id){
  	var iAnswer = confirm("Are you sure you want to delete this Contract ?");
	if(iAnswer){
		window.location = '<?php echo WEB_URL; ?>rent_contract/rent_cont_list.php?id=' + Id;
	}
  }
  
  $( document ).ready(function() {
	setTimeout(function() {
		  $("#me").hide(300);
		  $("#you").hide(300);
	}, 3000);
});
</script>


<script>
function myFunction() {
    window.print();
}
</script>
<?php include('../footer.php'); ?>

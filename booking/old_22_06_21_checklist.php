<?php 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
if($_SESSION['login_type'] != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['list'] == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && $_GET['id'] > 0){
  if($_SESSION['login_type'] != 5) {
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if($accs_row['delete'] == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `tbl_call_checklist` WHERE call_checklist_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    
  
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Leads</h1>

  <a class="btn btn-primary gj_add_deal_but" align="right" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php'; ?>" data-original-title="Add Deal">Add Deal</a>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Leads</li>
  </ol>
  <div class="topbackplusaddzzqq">
          <a class="btn btn-primary" align="right" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php'; ?>" data-original-title="Add Checklist"><i class="fa fa-plus"></i></a>

          
    </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Leads</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">
          <div class="row classforfilterserach">
            <div class="col-xs-2" style="margin-bottom:1%;">
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
              <input placeholder="Name" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
               <select name="txtagent" id="txtagent" class="form-control">
            <option value="">--Choose Agent--</option>
            <?php 
            $rs = mysql_query("SELECT * FROM tbl_add_agency order by fid ASC",$link);
          while($rows = mysql_fetch_array($rs)){?>
            <option value="<?php echo $rows['floor_no'];?>"><?php echo $rows['floor_no'];?></option>
            <?php } ?>
             </select>
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
              <input placeholder="Contact No" class="form-control" type="text" name="txtcontactno" id="txtcontactno">
            </div>
            <!--  <div class="col-xs-2" style="margin-bottom:1%;">
                <button id="searchleed">Search</button>
              </div> -->
        </div>
       
        <table class="table checklists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
              <th></th>
              <th>Name</th>
              <!--<th>Book Id</th>-->
           <!--    <th>Position</th> -->
              <th>Agent</th>
              <th>Contact NO</th>
              <th>Email</th>
              <th>Status</th>
                  <!--<th >Date</th> --->        
              <th>Action</th>
              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
            
        $result = mysql_query("SELECT a.*,b.floor_no,b.fid FROM tbl_call_checklist as a left join   tbl_add_agency as b on b.fid=a.agency ");
        
        while($row = mysql_fetch_array($result)){
          $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a WHERE a.checklist_forin_id = ".$row['call_checklist_id']." order by a.checlist_his_id Desc");
          $row_history = mysql_fetch_array($result_history);

          $row_contract= array();
          if($row_history) {
            $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
            $row_contract = mysql_fetch_array($result_contract);
          }
          // print_r($row_history['history_status']);
        ?>
            <tr>
              <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
              <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
              <td>
                <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                <?php if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>
              </td>
                
              </td>
              <td>
                <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>
              </td>
             <td>
                <?php echo $row['floor_no']; ?>
               </td>
             <!--  <td>
                <?php echo $row['checklist_position']; ?>
               </td> -->
        
        <td><?php echo $row['checklist_contact_no']; ?></td>
              
         <td><?php echo $row['checklist__email']; ?></td> 

         <td>
          <?php 
          if($row['checklist_status'] == "active") {
            echo "Active";
          } else {
            echo "Inactive";
          }
          ?>
            
          </td>     

              

               <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
              
             
              <td>

                      <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                      <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>



                    <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                     

                      <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                      
               
                      

                      
                      
                      <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                      
                      


                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>

                      <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                      <?php } ?>

                      <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                      <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>
                       
                      <?php } ?>
               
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
<script type="text/javascript">
function deleteMemberType(Id){
    var iAnswer = confirm("Are you sure you want to delete this checklist ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>booking/checklist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);

var tablecheck=$('.checklists').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#datefilterforchecklist').on( 'keyup', function () {
    tablecheck
        .columns( 1 )
        .search( this.value )
        .draw();
} );

 $('#txtcontactno').on( 'keyup', function () {
    tablecheck
        .columns( 3 )
        .search( this.value )
        .draw();
} );

 $('#txtagent').on( 'change', function () {
    tablecheck
        .columns( 2 )
        .search( this.value )
        .draw();
} );

});
 
 /*$('#searchleed').on('click', function () {

          var agentid = $('#txtagent').val();
          var checklistdate =$('#datefilterforchecklist').val();
        var contact = $('#txtcontactno').val();
         // alert(agentid);
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."booking/ajax_agent_search.php"; ?>',
          
          data: {agentid : agentid,checklistdate : checklistdate,contact : contact},
          success: function(data){
            $('#searchchecklist').html(data);
           
          },
         
        });
        });*/


</script>
<?php include('../footer.php'); ?>
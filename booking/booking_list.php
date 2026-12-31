<?php require_once __DIR__ . '/../php_compat.php'; 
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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Booking'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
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
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$_GET['id'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$_GET['id'];
  mysql_query($sqlz,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_building_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_building_successfully'];
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Deal List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Deal List</li>
  </ol>
   <div class="topbackplusadd">
      <a class="btn btn-primary" align="right" data-toggle="tooltip" href="<?php echo WEB_URL; ?>booking/add_lead.php" data-original-title="Add Lead"><i class="fa fa-plus"></i></a>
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
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">

        <div class="row classforfilterserach">
          <div class="col-md-2">
            <select id="column3_search1">
              <?php 
              $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC"); 
               ?>
              <option value="">All Employee</option>
              <?php while($emp = mysql_fetch_array($employees)){ ?>
                              <option value="<?php echo $emp['e_name']; ?>">
                                <?php echo $emp['e_name']; ?>
                              </option>
            <?php } ?>
            </select>
          </div>
          <div class="col-md-2">
            <input type="text" id="datefilternew" placeholder="Date">
          </div>
          <div class="col-md-2">
            <select id="statusfilyerlead">
              <option value="">
                All Status
              </option>
              <option valie="open">
                Open
              </option>
              <option valie="booked">
                Tenanted
              </option>
              <option value="Cancelled">
                Expired
              </option>
            </select>
          </div>
        </div>
        <table class="table laedlisttable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
              <th>#</th>
              <th>Deal Id</th>
              <th>Name</th>
              <th>Contact No</th>
             <!--<th style="display:none">Date</th>-->
              <!--<th>Email</th>-->
              
              <th><?php echo 'source';?></th>
              
              <th>Employee</th>
              <th>Status</th>
               <th>Deal Hist.</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            
        $result = mysql_query("SELECT tbl_leads.*,tbl_add_employee.*,tbl_lead_status.*,tbl_lead_source.* FROM tbl_leads LEFT JOIN tbl_add_employee
ON tbl_add_employee.eid = tbl_leads.lead_employee LEFT JOIN tbl_lead_status
ON tbl_lead_status.lead_status_id = tbl_leads.lead_status LEFT JOIN tbl_lead_source
ON tbl_lead_source.lead_source_id = tbl_leads.lead_source ORDER BY tbl_leads.lead_id DESC");
        
        while($row = mysql_fetch_array($result)){
          // $image = WEB_URL . 'img/no_image.jpg'; 
          // if(file_exists(ROOT_PATH . '/img/upload/' . $row['building_image']) && $row['building_image'] != ''){
          //  $image = WEB_URL . 'img/upload/' . $row['building_image'];
          // }
          if($row['lead_block_status']=='complex'){
            $table = 'tbl_add_building_info';
            $itemnamecolumn = 'name';
            $idcolumn = 'bldid';
            $itemurl='building/viewbuilding.php?id=';
            $blokandowner = mysql_query("SELECT tbl_add_building_info.*,tbl_add_building_info.name AS name, tbl_add_building_info.building_image AS image FROM tbl_add_building_info WHERE bldid='".$row['lead_block_id']."'");
          }elseif($row['lead_block_status']=='floor'){
            $table = 'tbl_building_floor';
             $idcolumn = 'building_floor_id';
             $itemurl='building/viewbuilding_floor.php?id=';
             $blokandowner = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.floor_no AS name, tbl_building_floor.floor_image AS image FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE building_floor_id='".$row['lead_block_id']."'");
          }elseif($row['lead_block_status']=='unit'){
            $table = 'tbl_add_unit';
            $idcolumn = 'uid';
            $itemurl='unit/viewunit.php?id=';
            $blokandowner = mysql_query("SELECT tbl_add_unit.*, tbl_add_unit.unit_no AS name, tbl_add_unit.unit_image AS image FROM tbl_add_unit WHERE uid='".$row['lead_block_id']."'");
          }
          //$renter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$row['renter_id']."'");
          //$renterdetail = mysql_fetch_array($renter);
          //$blockdetail = mysql_fetch_array($blokandowner);
          
        ?>
            <tr>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
              <td><?php if($row['lead_hot_flag']=='1'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['lead_hot_flag']=='2'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['lead_hot_flag']=='3'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?></td>
              <td>
                <?php echo $row['lead_ref_no']; ?>
               </td>
        
        <td class="pointernew" data-toggle="modal" data-target="#<?php echo $row['booking_id']; ?>"><?php echo $row['lead_name']; ?></td>
              <td>
                <?php echo $row['lead_mobile']; ?>
               </td>
             <!--<td style="display:none"  ><?php $newdateec=gw_explode("-",$row['lead_created_date']);  $newdate=$newdateec[2].'/'.$newdateec[1].'/'.$newdateec[0];echo $newdate; ?></td>-->

              <!--<td><?php echo $row['lead_alter_email']; ?></td>--->

              
              <td><?php echo $row['lead_source_name']; ?></td>
              
              <td onclick="$('#nurse_view_10').modal('show');"><?php echo $row['e_name']; ?></td>
              <td><?php //if($row['lead_status']=='open'){ ?>
                  <!--<select name="leadstatuschange" data-leadid="<?php echo $row['lead_id']; ?>">
                    <option value="">
                      Open
                    </option>
                    <option value="book">
                      Book
                    </option>
                    <option value="cancel">
                      Cancel
                    </option>
                  </select>-->
              <?php //}else

              if($row['lead_status']=='5'){
                echo '<span class="label label-danger">'.$row['lead_status_name'].'</span>';
              }elseif($row['lead_status']=='4'){
                echo '<span class="label label-success">'.$row['lead_status_name'].'</span>';
              }elseif($row['lead_status']=='3'){
                echo '<span class="label label-primary">'.$row['lead_status_name'].'</span>';
              }


                ?>
              </td>
                 <td>
                   <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>booking/lead_history.php?id=<?php echo $row['lead_id']; ?>" data-original-title="Deal History">Deal History</a>
                </td>
              <td>
                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>booking/edit_lead.php?lid=<?php echo $row['lead_id']; ?>" data-original-title="Edit Lead"><i class="fa fa-pencil"></i></a>
                <?php if($row['lead_status']!='4'){ ?>
                  
                  

                  <?php }else{ 

                          if($row['lead_booking_generated_status']=='0'){

                    ?>



                        <button class="btn btn-success"  data-toggle="modal" data-target="#confirmbookingmodal<?php echo $row['lead_id'] ?>">Create Booking</button>

                        <!-- Modal -->
                        <div id="confirmbookingmodal<?php echo $row['lead_id'] ?>" class="modal fade classforcustompop" role="dialog<?php echo $row['lead_id'] ?>">
                          <div class="modal-dialog">

                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Please Confirm</h4>
                              </div>
                              <div class="modal-body">
                                <p>Are sure for creating Booking For the Lead <?php echo $row['lead_ref_no']; ?> </p>
                                
                              </div>
                              <div class="modal-footer">
                                <p class="pull-right">
                                  <button class="btn btn-success btnwidthbook bookgenerate" id="<?php echo $row['lead_id'] ?>"  ><i class="fa fa-spinner fa-spin hidedisplaybuttonload"></i>Yes</button>
                                  <button type="button" class="btn btn-danger btnwidthbook" data-dismiss="modal">Cancel</button>
                                </p>
                              </div>
                            </div>

                          </div>
                        </div>

                <?php }   } ?>
              </td>  
              
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
          <tfoot>

        </tfoot>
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
function deleteBuilding(Id){
    var iAnswer = confirm("Are you sure you want to delete this Building ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/addbuildinglist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);

$('body').on('change', '[name=leadstatuschange]', function(){
          var leadid = $(this).attr('data-leadid');
          var selectedstatus = $(this).val();
          $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxstatuschangelead.php"; ?>',
          
          data: {leadid : leadid, selectedstatus : selectedstatus},
          success: function(data){
           if(data){
            location.reload(); 
           }
           
          },
         
        });
        
        });


$('body').on('click', '.bookgenerate', function(){
          $(this).attr('disabled','');
          $('.bookgenerate i').removeClass('hidedisplaybuttonload');
          var leadid = $(this).attr('id');
          
          $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxgeneratebookingrow.php"; ?>',
          
          data: {leadid : leadid},
          success: function(data){
            $('.bookgenerate i').hide();
           if(data){

            location.reload(); 
           }
           
          },
         
        });
        
        });




});
</script>
<?php include('../footer.php'); ?>

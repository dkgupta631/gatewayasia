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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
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

$form_url = WEB_URL . "booking/booking_list_final.php";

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
  <h1>Generate Contract</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>

    <?php if(isset($_GET['checklist_id']) && $_GET['checklist_id']){ ?>
      <li><a href="<?php echo WEB_URL?>booking/checklist.php">Leads</a></li>
      
      <li class="active">View Contract</li>
    <?php }else{ ?>
      <li class="active">Generate Contract</li>
    <?php } ?>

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
      <?php echo $_data['delete_building_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>
      </div>

      <?php  
        $hs_type_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';

        if(isset($_GET['srh_history_type']) && $_GET['srh_history_type']){
          $hs_type_qry=" AND tbl_checklist_history.history_type='".$_GET['srh_history_type']."'";
        }

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }else{
            if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
                if(!empty($_SESSION['building_id'])){
                    $hs_clx_qry = " AND tbl_add_building_info.bldid=".$_SESSION['building_id'];
                }else{
                    $hs_clx_qry = " AND tbl_add_building_info.bldid=0";
                }
            }
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if($_GET['checklist_id']){
          $wherecondition=" AND tbl_checklist_history.checklist_forin_id='".$_GET['checklist_id']."'";
        }else{
          $wherecondition='';
        }

        if($_GET['owner']){
          $ownerwherecondition = " AND tbl_contract.contract_current_renter_or_owner='".$_GET['owner']."' AND tbl_contract.contract_type='sale'";
        }else{
          $ownerwherecondition ="";
        }

         if($_GET['renter']){
          $renterherecondition = " AND tbl_contract.contract_current_renter_or_owner='".$_GET['renter']."' AND tbl_contract.contract_type='rental'";
        }else{
          $renterherecondition ="";
        }
        
        $result = mysql_query("SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building WHERE tbl_checklist_history.history_status='confirmed'".$wherecondition.$ownerwherecondition.$renterherecondition.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.checlist_his_id DESC");

        $row_final = array();
        if(isset($_GET['checklist_id']) && $_GET['checklist_id']){
          $row_final = mysql_fetch_array($result);
        }
        // print_r($row_final);die();
        
        // echo "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building WHERE tbl_checklist_history.history_status='confirmed'".$wherecondition.$ownerwherecondition.$renterherecondition.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.checlist_his_id DESC";die();
      ?>

      <!-- /.box-header -->
      <div class="box-body">
        <div class="gj_filt_unit gj_filt_lead">
          <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
            <select id="gj_srh_history_type" name="srh_history_type" class="srh_history_type">
              <option value="">Select Type</option>
              <option <?php if(isset($row_final['history_type']) && $row_final['history_type'] == "rental") { echo "selected"; } ?> value="rental"> Renter </option>
              <option <?php if(isset($row_final['history_type']) && $row_final['history_type'] == "deal") { echo "selected"; } ?> value="deal"> Dealer </option>
            </select>

            <select id="buildingselect" name="srh_complex" class="gj_srh_complex">
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option <?php if(isset($row_final['histor_building']) && $row_final['histor_building'] == $buildrow['bldid']) { echo "selected"; } ?> value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>

            <select id="floorselect" name="srh_floor" class="gj_srh_floor">
              <option value="">Select Sub Division</option>
            </select>

            <input type="hidden" name="floor" value="<?php if(isset($row_final['history_floor']) && $row_final['history_floor']) { echo $row_final['history_floor']; } ?>" class="gj_hdn_floor">

            <select id="unitselect" name="srh_unit" class="gj_srh_unit">
              <option value="">Select Unit</option>
            </select>

            <input type="hidden" name="unit" value="<?php if(isset($row_final['history_unit']) && $row_final['history_unit']) { echo $row_final['history_unit']; } ?>" class="gj_hdn_unit">

            <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
          </form>
        </div>

        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
              <th>Contract Id</th>
              <!--<th>Book Id</th>-->
              <th>Lead His. Id</th>
              <!--<th>Renter</th>-->
              
              <th><?php echo 'Unit';?></th>
                           
              <th>Employee</th>
              <th>Status</th>
              <th>Type</th>
              <th>Active/Inactive</th>
              <th>Generate Contract</th>
            </tr>
          </thead>
          <tbody>
            <?php

              $result_qry = mysql_query("SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building WHERE tbl_checklist_history.history_status='confirmed'".$wherecondition.$ownerwherecondition.$renterherecondition.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.checlist_his_id DESC");
        
        while($row = mysql_fetch_array($result_qry)){
          // $image = WEB_URL . 'img/no_image.jpg'; 
          // if(file_exists(ROOT_PATH . '/img/upload/' . $row['building_image']) && $row['building_image'] != ''){
          //  $image = WEB_URL . 'img/upload/' . $row['building_image'];
          // }
         
            $table = 'tbl_add_unit';
            $idcolumn = 'uid';
            $itemurl='unit/viewunit.php?id=';
            $blokandowner = mysql_query("SELECT tbl_add_unit.*, tbl_add_unit.unit_no AS name, tbl_add_unit.unit_image AS image FROM tbl_add_unit WHERE uid='".$row['history_unit']."'");
          
          //$renter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$row['renter_id']."'");
          //$renterdetail = mysql_fetch_array($renter);
          $blockdetail = mysql_fetch_array($blokandowner);
          
        ?>
            <tr>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
              <td>
                <?php echo $row['contreact_ref_no']; ?>
              </td>
              <!--<td>
                <?php echo $row['checklist_lead_id']; ?>
               </td>-->
              <td>
                <?php echo $row['checklist_lead_id']; ?>
               </td>
        
        
              
              

              <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>

              
              
              <td ><?php echo $row['e_name']; ?></td>
              <td>
                <?php if($row['contract_generated_status']=='0'){
                  echo '<span class="label label-danger">Contract Not generated</span>';
                }elseif($row['contract_generated_status']=='1'){ 

                   echo '<span class="label label-success">Contract gnerated</span>';
                }

                ?>
              </td>

              <td>
                <?php echo $row['history_type']; ?>
               </td>

              <td>
                <?php if($row['contract_status']=='0'){
                  echo '<span class="label label-danger">Inactive</span>';
                }elseif($row['contract_status']=='1'){ 

                   echo '<span class="label label-success">Active</span>';
                }

                ?>
              </td>
              <td>
                <?php if($row['contract_generated_status']=='0'){  ?>

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>

               <?php }else if($row['contract_generated_status']=='1'){ ?>

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>


              <?php } ?>
               <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>

                      <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">Print</a>

                      <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate Contract">Generate pdf</a>

                      <a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">
                        <i class="fa fa-file" aria-hidden="true"></i>

                      </a>


                      <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                          <div class="modal-dialog">

                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Contract Documents</h4>
                              </div>
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col-md-6">
                                <div class="form-group">
                                      <label for="txtFBuilding">Contract Document</label>
                                      <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                          <label for="txtFBuilding">Witness Document</label>
                                          <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                        </div>
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                            </div>

                          </div>
                        </div>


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
<style>
  .formodalcntrct .modal-dialog {

    width: 41%;

}
</style>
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
          $(this).attr('disabled','');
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



});
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#buildingselect', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });
  });

  if($('.gj_srh_complex').val()) {
    var buildid = $('.gj_srh_complex').val();
    var floor = $('.gj_hdn_floor').val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid,floor : floor},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
  }

  if($('.gj_hdn_floor').val()) {
    var floorid = $('.gj_hdn_floor').val();
    var unit = $('.gj_hdn_unit').val();
    
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : floorid, unit : unit},
      success: function(data){
        $('#unitselect').html(data);
       
      },
     
    });
  }
</script>
<?php include('../footer.php'); ?>

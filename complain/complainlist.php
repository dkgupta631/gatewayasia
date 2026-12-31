<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
$role_qu = mysql_fetch_array($role_query);


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);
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
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_complain_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);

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

  $sqlx= "DELETE FROM `tbl_add_complain` WHERE complain_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Complaint Added Successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Complaint Updated Successfully';
}

$form_url = WEB_URL . "complain/complainlist.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $_data['text_1'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_1'];?></li>
  </ol>
  
   <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>complain/addcomplain.php" data-original-title="<?php echo $_data['text_3'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
   
   
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['text_10'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_1'];?></h3>
      </div>
       <div class="gj_filt_unit gj_comp_filt" style="position:unset;">
            <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" class="table-form input-main margin-top-50" >
              <!-- <label>Complex</label> -->
              <select id="buildingselect" name="srh_complex" class="gj_srh_complex" required="required" style="width:27%;">
                  <option value="">Select Complex</option>
                    <?php
                    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){
                        if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow['bldid'])){ ?>
                            <option selected value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                        <?php } else { ?>
                            <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                        <?php } ?>
                        <?php
                    }
                    ?>
              </select>

              <!-- <label>Subdivision</label> -->
              <select id="floorselectnew" name="srh_sub_divis" class="gj_srh_sub_divis" style="width:27%;">
                <option value="">Select Subdivision</option>
                  <?php
                  if(!empty($_GET["srh_complex"])&&!empty($_GET["srh_sub_divis"])){
                      $floors_all = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$_GET["srh_complex"]."'",$link);
                      while($row = mysql_fetch_array($floors_all)){
                          $selected = false;
                          if(!empty($_GET["srh_sub_divis"])&&gw_eq($_GET["srh_sub_divis"],$row['building_floor_id'])){
                              $selected=true;
                          }
                          ?>
                          <option value="<?= $row['building_floor_id'] ?>" <?php if($selected==true){echo "selected";}?>><?= $row['floor_no'] ?></option>
                          <?php
                      }
                  }
                  ?>
              </select>

              <!-- <label>Unit</label> -->
              <select id="unitselectnew" name="srh_unit" class="gj_srh_unit" style="width:27%;">
                <option value="">Select Unit</option>
                  <?php
                  if(!empty($_GET["srh_sub_divis"])&&!empty($_GET["srh_unit"])){
                      $units_all =  mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.building_floor_id = ".$_GET["srh_sub_divis"],$link);;
                      while($row = mysql_fetch_array($units_all)){
                          $selected = false;
                          if(!empty($_GET["srh_unit"])&&gw_eq($_GET["srh_unit"],$row['uid'])){
                              $selected=true;
                          }
                          ?>
                          <option value="<?= $row['uid'] ?>" <?php if($selected==true){echo "selected";}?>><?= $row['unit_no'] ?></option>
                          <?php
                      }
                  }
                  ?>
              </select>

              <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
            </form>
          </div>
      <!-- /.box-header -->
      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="margin-top:15px !important;">
       

        <table class="table complaintlist table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>SL No</th>
              <th>Complex</th>
              <th>Sub Div</th>
              <th>Unit</th>
              <th>Contract Number</th>
              <th>Complaint Code</th>
              <th>Status</th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php
              $comp_qry='';
              $sd_qry='';
              $unit_qry='';
              $contract_qry='';

              if(isset($_GET['contract_id']) && (int)$_GET['contract_id'] > 0){
                $contract_qry = " AND c.contract_id='".(int)$_GET['contract_id']."'";
              }

              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $comp_qry = " AND complex_id='".$_GET['srh_complex']."'";
              }else{
                  if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
                      $assigned_building_ids = array();
                      if(!empty($_SESSION['building_ids']) && is_array($_SESSION['building_ids'])){
                          foreach($_SESSION['building_ids'] as $assigned_building_id){
                              if((int)$assigned_building_id > 0) $assigned_building_ids[] = (int)$assigned_building_id;
                          }
                      }
                      if(!empty($_SESSION['building_id']) && (int)$_SESSION['building_id'] > 0){
                          $assigned_building_ids[] = (int)$_SESSION['building_id'];
                      }
                      $assigned_building_ids = gw_array_values(gw_array_unique($assigned_building_ids));
                      if(!empty($assigned_building_ids)){
                          $comp_qry = " AND complex_id IN (".gw_implode(',', $assigned_building_ids).")";
                      }else{
                          $comp_qry = " AND complex_id=0";
                      }
                  }
              }

              if(isset($_GET['srh_sub_divis']) && $_GET['srh_sub_divis']){
                $sd_qry = " AND c_floor_id='".$_GET['srh_sub_divis']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                $unit_qry = " AND c_un='".$_GET['srh_unit']."'";
              }

        if(gw_num($role_qu['role_id']) == 15){   
         $uquery = " AND user_id='".$user_id."'";    
        $result = mysql_query("SELECT c.*, ct.contreact_ref_no, ct.contract_id AS linked_contract_id FROM tbl_add_complain c LEFT JOIN tbl_contract ct ON ct.contract_id=c.contract_id where c.complain_id IS NOT NULL".$uquery.$comp_qry.$sd_qry.$unit_qry.$contract_qry." order by c.complain_id",$link);
        }else{
         $result = mysql_query("SELECT c.*, ct.contreact_ref_no, ct.contract_id AS linked_contract_id FROM tbl_add_complain c LEFT JOIN tbl_contract ct ON ct.contract_id=c.contract_id where c.complain_id IS NOT NULL".$comp_qry.$sd_qry.$unit_qry.$contract_qry." order by c.complain_id",$link);    
        }
        $complaint_sl = 0;
        while($row = mysql_fetch_array($result)){ $complaint_sl++; ?>
            <tr>
              <td><?php echo $complaint_sl; ?></td>
              <td><?php
                $result_complex = mysql_query("SELECT name FROM tbl_add_building_info WHERE bldid='".(int)$row['complex_id']."'", $link);
                $row_complex = $result_complex ? mysql_fetch_array($result_complex) : false;
                echo $row_complex ? gw_htmlspecialchars($row_complex['name'], ENT_QUOTES, 'UTF-8') : '';
              ?></td>
              <td><?php
                $result_sub = mysql_query("SELECT af.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor af ON af.fid=bf.floor_id WHERE bf.building_floor_id='".(int)$row['c_floor_id']."'", $link);
                $row_sub = $result_sub ? mysql_fetch_array($result_sub) : false;
                echo $row_sub ? gw_htmlspecialchars($row_sub['floor_no'], ENT_QUOTES, 'UTF-8') : '';
              ?></td>
              <td><?php
                $result_unit = mysql_query("SELECT unit_no FROM tbl_add_unit WHERE uid='".(int)$row['c_un']."'", $link);
                $row_unit = $result_unit ? mysql_fetch_array($result_unit) : false;
                echo $row_unit ? gw_htmlspecialchars($row_unit['unit_no'], ENT_QUOTES, 'UTF-8') : '';
              ?></td>
              <td><?php
                $complaint_contract_ref = gw_trim((string)$row['contreact_ref_no']);
                if($complaint_contract_ref === '' && !empty($row['linked_contract_id'])) $complaint_contract_ref = 'CON/' . gw_date('Y') . '/' . str_pad((int)$row['linked_contract_id'], 3, '0', STR_PAD_LEFT);
                echo gw_htmlspecialchars($complaint_contract_ref, ENT_QUOTES, 'UTF-8');
              ?></td>
              <td><?php echo gw_htmlspecialchars($row['complaint_code'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo ucwords($row['status']); ?></td>
              <td><a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onClick="$('#nurse_view_<?php echo $row['complain_id']; ?>').modal('show');" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> 

                <?php if($row['status'] == 'open') { ?>
                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>complain/addcomplain.php?id=<?php echo $row['complain_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>

                  <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteComplain(<?php echo $row['complain_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                <?php } else { ?>
                  <a class="btn btn-primary" data-toggle="tooltip" disabled href="javascript:void(0);" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>

                  <a class="btn btn-danger" data-toggle="tooltip" disabled href="javascript:void(0);" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                <?php } ?>

                <div id="nurse_view_<?php echo $row['complain_id']; ?>" style="z-index: 999999" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title"><?php echo $_data['text_1_1'];?></h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div><!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $image;  ?>" />--></div>
                        <div class="model_title"><?php echo $row['c_title']; ?></div>
                      </div>
                      <div class="modal-body">
                        <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                        <div class="row">
                          <div class="col-xs-12 jaz">
                              
                              <table class="table tablcss">
    <tbody>
        
                             <tr><td>  <b><?php echo $_data['text_7'];?> :</b> </td>
                            <td> <?php echo $row['c_date']; ?></td></tr>
                           <tr><td> <b><?php echo $_data['text_5'];?> :</b> </td>
                          <td> <?php echo $row['c_title']; ?> </td></tr>
                           <tr><td> <b><?php echo $_data['text_6'];?> :</b> </td>
                          <td> <?php echo $row['c_description']; ?> </td></tr>
                          <tr><td>  <b><?php echo 'Resolved';?> :</b> </td>
                         <td> <?php echo $row['c_re']; ?> </td></tr>
                          <tr><td>  <b><?php echo 'Department';?> :</b> </td>
                         <td> <?php echo $row['c_dp']; ?> </td></tr>
                          <tr><td><b>Complaint Code :</b></td><td><?php echo gw_htmlspecialchars($row['complaint_code']); ?></td></tr>
                          <tr><td><b>Owner / Tenant ID :</b></td><td><?php echo gw_htmlspecialchars($row['owner_id']); ?></td></tr>
                          <tr><td><b>Complex / Subdivision / Unit :</b></td><td><?php echo gw_htmlspecialchars($row['complex_id'].' / '.$row['c_floor_id'].' / '.$row['c_un']); ?></td></tr>
                          <tr><td><b>Lead / Deal :</b></td><td><?php echo gw_htmlspecialchars($row['lead_id'].' / '.$row['deal_id']); ?></td></tr>
                          <tr><td><b>Action Taken :</b></td><td><?php echo gw_htmlspecialchars($row['c_at']); ?></td></tr>
                          <tr><td><b>Complaint Details :</b></td><td><?php echo nl2br(gw_htmlspecialchars($row['complain_details'])); ?></td></tr>
                          <tr><td><b>Assigned To :</b></td><td><?php echo gw_htmlspecialchars($row['assigned_to']); ?></td></tr>
                          <tr><td><b>Solution Remark :</b></td><td><?php echo nl2br(gw_htmlspecialchars($row['solution_remark'])); ?></td></tr>
                          <tr><td><b>Billing Remark :</b></td><td><?php echo nl2br(gw_htmlspecialchars($row['billing_remark'])); ?></td></tr>
                          <tr><td><b>Status / Date Closed :</b></td><td><?php echo gw_htmlspecialchars($row['status'].' / '.$row['date_closed']); ?></td></tr>
                          <tr><td><b>Asset Type / Asset :</b></td><td><?php echo gw_htmlspecialchars($row['asset_type_id'].' / '.$row['asset_id']); ?></td></tr>
                            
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
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deleteComplain(Id){
    var iAnswer = confirm("Are you sure you want to delete this Complain ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>complain/complainlist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);


var tablecomplain=$('.complaintlist').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   /*$('#buildingselect').on( 'change', function () {
    tablecomplain
        .columns( 0 )
        .search( this.value )
        .draw();
} );
   $('#floorselectnew').on( 'change', function () {
    tablecomplain
        .columns( 0 )
        .search( this.value )
        .draw();
} );
     $('#unitselectnew').on( 'change', function () {
    tablecomplain
        .columns( 0 )
        .search( this.value )
        .draw();
} );*/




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
        $('#floorselectnew').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#floorselectnew', function(){
      var subdiv = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : subdiv, all : 'all'}, // filter lists every unit, not only available ones (2026-12-25)
      success: function(data){
        $('#unitselectnew').html(data);
       
      },
     
    });
    });
  });
</script>
<?php include('../footer.php'); ?>

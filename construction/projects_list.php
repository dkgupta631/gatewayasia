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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Projects'",$link);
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
$voidinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Projects'",$link);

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

  $sqlx= "DELETE FROM `projects_table` WHERE project_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  
  $sqlxx= "DELETE FROM `work_flow_table` WHERE project_id = ".$_GET['id'];
  mysql_query($sqlxx,$link);
  
  $sqlxxx= "DELETE FROM `job_card_table` WHERE project_id = ".$_GET['id'];
  mysql_query($sqlxxx,$link); 

  $sqlxxx= "DELETE FROM `project_quotations_table` WHERE project_id = ".$_GET['id'];
  mysql_query($sqlxxx,$link); 
    
  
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

if(isset($_GET['srh_projs_date']) && $_GET['srh_projs_date']){ } else {
  // $_GET['srh_projs_date'] = date('Y-m-d');
}
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Projects List</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">Projects List</li>
  </ol>

  <div class="topbackplusaddzzq gj_gen_invs">
    <a class="btn btn-primary gj_add_projs_but" data-toggle="tooltip" href="<?php echo WEB_URL.'construction/add_project.php'; ?>" data-original-title="Add Project">Add Project</a>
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

      <div id="me_void" class="alert alert-danger alert-dismissable" style="display:<?php echo $voidinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo 'Void';?> !</h4>
      Void Projects successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info input-main dt-none">
      <div class="box-header">
        <h3 class="box-title">Projects</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">    
        <div class="gj_projs_filter">
          <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
            <div class="box-body">
              <div class="form-group">
                <label for="srh_projs_name">Project Name :</label>

                <input type="text" id="srh_projs_name" name="srh_projs_name" value="<?php if(isset($_GET['srh_projs_name']) && $_GET['srh_projs_name']){ echo $_GET['srh_projs_name']; } ?>" class="gj_srh_projs_name form-control">
              </div>

              <div class="form-group">
                <label for="srh_projs_date">Start Date :</label>

                <input type="date" id="srh_projs_date" name="srh_projs_date" value="<?php if(isset($_GET['srh_projs_date']) && $_GET['srh_projs_date']){ echo $_GET['srh_projs_date']; } ?>" class="gj_srh_projs_date form-control">
              </div>

              <div class="form-group">
                <label for="srh_projs_end_date">End Date :</label>

                <input type="date" id="srh_projs_end_date" name="srh_projs_end_date" value="<?php if(isset($_GET['srh_projs_end_date']) && $_GET['srh_projs_end_date']){ echo $_GET['srh_projs_end_date']; } ?>" class="gj_srh_projs_end_date form-control">
              </div>

              <!-- <div class="form-group">
                <label for="srh_complex">Complex :</label>
                <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                    <option value="">All</option>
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
              </div>
              
              <div class="form-group">
                <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

                <label for="floorselect">Sub Division :</label>
                <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
                  <option value="">All</option>
                </select>
              </div>

              <div class="form-group">
                <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

                <label for="unitselect">Unit :</label>
                <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
                  <option value="">All</option>
                </select>
              </div>

              <div class="form-group">
                <label for="srh_projs_status">Status :</label>
                <select id="srh_projs_status" name="srh_projs_status" class="gj_srh_projs_status form-control">
                  <option value="">All</option>
                  <option <?php if(isset($_GET['srh_projs_status']) && gw_num($_GET['srh_projs_status']) == 1) { echo "selected"; } ?> value="1">Open</option>
                  <option <?php if(isset($_GET['srh_projs_status']) && gw_num($_GET['srh_projs_status']) == 2) { echo "selected"; } ?> value="2">Closed</option>
                </select>
              </div> -->

              <div class="form-group fars gj_projs_filter_button" style="margin-top:0;">
                <input type="submit" value="Submit" class=" btn-success"/>
              </div> 
            </div>
          </form>  
        </div>

        <table class="table checklists projs_lists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Project Name</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Task</th>
              <th>Stage</th>
              <th>Cost</th>
              <th>Complete Date</th>
              <th>Complete %</th>
              <th>Action</th>              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
              $hs_name_qry='';
              $hs_date_qry='';
              $hs_clx_qry='';
              $hs_flr_qry='';
              $hs_unt_qry='';
              $hs_sts_qry='';

              if(isset($_GET['srh_projs_name']) && $_GET['srh_projs_name']){
                $name=urldecode($_GET['srh_projs_name']);
                $hs_name_qry=" AND a.project_name LIKE '%".$name."%'";
              }

              if(isset($_GET['srh_projs_date']) && $_GET['srh_projs_date'] && (isset($_GET['srh_projs_end_date']) && $_GET['srh_projs_end_date'])){
                $s_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_projs_date']));
                $e_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_projs_end_date']));

                $hs_date_qry=" AND a.project_start_date >='".$s_date."' AND a.project_end_date <='".$e_date."'";
              } else if(isset($_GET['srh_projs_date']) && $_GET['srh_projs_date']){
                $s_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_projs_date']));

                $hs_date_qry=" AND a.project_start_date >='".$s_date."' AND a.project_start_date <='".$s_date."'";
              } else if(isset($_GET['srh_projs_end_date']) && $_GET['srh_projs_end_date']){
                $e_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_projs_end_date']));

                $hs_date_qry=" AND a.project_end_date >='".$e_date."' AND a.project_end_date <='".$e_date."'";
              }

              /*if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
                $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_projs_status']) && $_GET['srh_projs_status']){
                $hs_sts_qry=" AND a.projs_module_status='".$_GET['srh_projs_status']."'";
              }*/

              /*if(isset($_GET['srh_projs_date']) && $_GET['srh_projs_date']){
                $s_date = date('Y-m-d', strtotime($_GET['srh_projs_date']));
                $hs_date_qry=" AND a.projs_module_date <='".$s_date."' AND a.projs_module_date >='".$s_date."'";
              }*/
              
              if(gw_num($role_qu['role_id']) == 15){  
              $au = " AND a.user_id = '$user_id'";
              $result = mysql_query("SELECT a.*,tbl_add_building_info.name as complex, tbl_add_floor.floor_no as sub_division, tbl_add_unit.unit_no as unit, project_task_table.pro_task_code, project_stage_table.pro_stg_code FROM projects_table as a LEFT JOIN tbl_add_unit ON a.project_unit=tbl_add_unit.uid LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=a.project_complex LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=a.project_sub_divis LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN project_task_table ON project_task_table.pro_task_id=a.pro_task_id LEFT JOIN project_stage_table ON project_stage_table.pro_stg_id=a.pro_stg_id WHERE a.project_id IS NOT NULL".$au.$hs_name_qry.$hs_date_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sts_qry);
              }else{
              $result = mysql_query("SELECT a.*,tbl_add_building_info.name as complex, tbl_add_floor.floor_no as sub_division, tbl_add_unit.unit_no as unit, project_task_table.pro_task_code, project_stage_table.pro_stg_code FROM projects_table as a LEFT JOIN tbl_add_unit ON a.project_unit=tbl_add_unit.uid LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=a.project_complex LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=a.project_sub_divis LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN project_task_table ON project_task_table.pro_task_id=a.pro_task_id LEFT JOIN project_stage_table ON project_stage_table.pro_stg_id=a.pro_stg_id WHERE a.project_id IS NOT NULL".$hs_name_qry.$hs_date_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sts_qry);
              }
              while($row = mysql_fetch_array($result)){
                
              ?>
                <tr>
                  <td>
                    <?php echo $row['project_name']; ?>
                  </td>

                  <td>
                    <?php echo gw_date('d-m-Y', gw_strtotime($row['project_start_date'])); ?>
                  </td>

                  <td>
                    <?php echo $row['project_end_date'] ? gw_date('d-m-Y', gw_strtotime($row['project_end_date'])) : '-----'; ?>
                  </td>

                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['sub_division']; ?>
                  </td>

                  <td>
                    <?php echo $row['pro_task_code']; ?>
                  </td>

                  <td>
                    <?php echo $row['pro_stg_code']; ?>
                  </td>

                  <td>
                    $ <?php echo gw_number_format($row['project_cost'], 2, '.', ','); ?>
                  </td>

                  <td>
                    <?php echo $row['project_date_complete'] ? gw_date('d-m-Y', gw_strtotime($row['project_date_complete'])) : '-----'; ?>
                  </td>

                  <td>
                    <?php echo $row['project_complete_percentage'];
                   /* if($row['project_complete_percentage'] == 1) {
                     echo "To Start";
                    } else if($row['project_complete_percentage'] == 2) {
                      echo "On Hold";
                    } else if($row['project_complete_percentage'] == 3) {
                      echo "Ongoing";
                    } else if($row['project_complete_percentage'] == 4) {
                      echo "Finished";
                    }*/
                    ?>
                  </td>
                 
                    <td>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'construction/add_project.php?id='.$row['project_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                        <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteProject(<?php echo $row['project_id']; ?>);" href="javascript:void(0);" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>

                        <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'construction/work_flow_list.php?proj_id='.$row['project_id']; ?>" data-original-title="Work Flow" target="_blank">Work Flow</a>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'construction/project_quotations_list.php?proj_id='.$row['project_id']; ?>" data-original-title="Quotations" target="_blank">Quotations</a>

                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'construction/project_preview.php?id='.$row['project_id']; ?>" data-original-title="Print" target="_blank">Print</a>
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
  function deleteProject(Id){
    var iAnswer = confirm("Are you sure you want to delete this assignment ?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL; ?>construction/projects_list.php?id=' + Id;
    }
  }
    
  $( document ).ready(function() {
    setTimeout(function() {
        $("#me").hide(700);
        $("#you").hide(700);
        $("#me_void").hide(700);
    }, 7000);

    var tablecheck=$('.projs_lists').DataTable( {
          dom: 'Bfrtip',
          buttons: [
            'csv', 'excel', 'pdf', 'print'
          ],
          aaSorting: [[0, 'desc']],
          select: true,
          
    } );

    $('#inv_no_filter').on( 'keyup', function () {
      tablecheck
          .columns( 0 )
          .search( this.value )
          .draw();
    } );

    $('#inv_date_filter').on( 'change', function () {
      var d = new Date(this.value),
      month = '' + (d.getMonth() + 1),
      day = '' + d.getDate(),
      year = d.getFullYear();

      if (month.length < 2) 
          month = '0' + month;
      if (day.length < 2) 
          day = '0' + day;

      var fd = [day, month, year].join('-');

      // alert(fd);

      tablecheck
          .columns( 1 )
          .search( fd )
          .draw();
    } );    
  });

  $('body').on('click', '.gj_inv_sndml', function(){
    
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#srh_complex', function(){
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
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });

    if($('#srh_complex').val()) {
      var buildid = $('#srh_complex').val();
      var floor = $('.gj_srh_floor_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#floorselect').html(data);
          
          if($('.gj_srh_floor_hdn').val()) {
            var floorid = $('.gj_srh_floor_hdn').val();
            var unit = $('.gj_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#unitselect').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>
<?php include('../footer.php'); ?>
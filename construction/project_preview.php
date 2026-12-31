<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "construction/add_project.php";

$p_com_per = array('1' => 'To Start', '2' => 'On Hold', '3' => 'Ongoing', '4' => 'Finished');

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$project_id='';
$project_name='';
$project_complex='';
$project_sub_divis='';
$project_unit='';
$pro_task_id=0;
$pro_stg_id=0;
$project_desc='';
$project_cost='';
$actual_cost='';
$project_start_date=gw_date('d-m-Y');
$project_end_date='';
$project_date_complete='';
$project_complete_percentage='';
$project_assign_staff='';
$project_managed_staff='';
$project_internal='';
$project_remark='';
$project_status=1;
$progress_status='';
$updated_at=gw_date("Y-m-d H:i:s");

if(isset($_POST['project_name'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();

    if(isset($_POST['project_complex']) && $_POST['project_complex']) { } else {
      $_POST['project_complex'] = 0;
    }

    if(isset($_POST['project_sub_divis']) && $_POST['project_sub_divis']) { } else {
      $_POST['project_sub_divis'] = 0;
    }

    if(isset($_POST['project_unit']) && $_POST['project_unit']) { } else {
      $_POST['project_unit'] = 0;
    }

    if(isset($_POST['pro_task_id']) && $_POST['pro_task_id']) { } else {
      $_POST['pro_task_id'] = 0;
    }

    if(isset($_POST['pro_stg_id']) && $_POST['pro_stg_id']) { } else {
      $_POST['pro_stg_id'] = 0;
    }

    if(isset($_POST['project_cost']) && $_POST['project_cost']) { } else {
      $_POST['project_cost'] = 0.00;
    }

    if(isset($_POST['actual_cost']) && $_POST['actual_cost']) { } else {
        $_POST['actual_cost'] = 0.00;
    }

    if(isset($_POST['project_start_date']) && $_POST['project_start_date']) { } else {
      $_POST['project_start_date'] = gw_date('d-m-Y');
    }

    if(isset($_POST['project_end_date']) && $_POST['project_end_date']) { } else {
      $_POST['project_end_date'] = NULL;
    }

    if(isset($_POST['project_date_complete']) && $_POST['project_date_complete']) { } else {
      $_POST['project_date_complete'] = NULL;
    }

    if(isset($_POST['project_complete_percentage']) && $_POST['project_complete_percentage']) { } else {
      $_POST['project_complete_percentage'] = 0;
    }

    if(isset($_POST['progress_status']) && $_POST['progress_status']) { } else {
        $_POST['progress_status'] = 0;
    }

    if(isset($_POST['project_assign_staff']) && $_POST['project_assign_staff']) { } else {
      $_POST['project_assign_staff'] = 0;
    }

    if(isset($_POST['project_managed_staff']) && $_POST['project_managed_staff']) { } else {
      $_POST['project_managed_staff'] = 0;
    }

    if(isset($_POST['project_status']) && $_POST['project_status']) { } else {
      $_POST['project_status'] = 1;
    }

    // print_r($ckn_code);
    // echo "<br>";
    // echo $projs_module_code;
    // print_r($n_code);
    // die();


    if($_POST['project_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Projects'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if(gw_num($accs_row['add']) == 1) {      
            } else {
              header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        }

        $sqlquery= "INSERT INTO projects_table(project_name,project_complex,project_sub_divis,project_unit,pro_task_id,pro_stg_id,project_desc,project_cost,actual_cost, project_start_date,project_end_date,project_date_complete,project_complete_percentage,project_assign_staff,project_managed_staff,project_internal,project_remark,project_status, created_user_type,created_user,updated_at) values('$_POST[project_name]','$_POST[project_complex]','$_POST[project_sub_divis]','$_POST[project_unit]','$_POST[pro_task_id]','$_POST[pro_stg_id]','$_POST[project_desc]','$_POST[project_cost]', '$_POST[actual_cost]', '$_POST[project_start_date]','$_POST[project_end_date]','$_POST[project_date_complete]', '$_POST[project_complete_percentage]','$_POST[progress_status]','$_POST[project_assign_staff]','$_POST[project_managed_staff]','$_POST[project_internal]','$_POST[project_remark]','$_POST[project_status]','$created_user_type','$created_user','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id();  

            $msg="Added Successfully";
            $a_url = WEB_URL . 'construction/projects_list.php?m=add';
            header("Location: $a_url");
            echo "<script>window.location.href='".$a_url."';</script>";
            exit;
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Projects'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE projects_table SET project_name = '$_POST[project_name]',project_complex = '$_POST[project_complex]',project_sub_divis = '$_POST[project_sub_divis]',project_unit = '$_POST[project_unit]',pro_task_id = '$_POST[pro_task_id]',pro_stg_id = '$_POST[pro_stg_id]',project_desc = '$_POST[project_desc]',project_cost = '$_POST[project_cost]',actual_cost = '$_POST[actual_cost]',project_start_date = '$_POST[project_start_date]',project_end_date = '$_POST[project_end_date]',project_date_complete = '$_POST[project_date_complete]',project_complete_percentage = '$_POST[project_complete_percentage]',progress_status = '$_POST[progress_status]',project_assign_staff = '$_POST[project_assign_staff]',project_managed_staff = '$_POST[project_managed_staff]',project_internal = '$_POST[project_internal]',project_remark = '$_POST[project_remark]',project_status = '$_POST[project_status]',updated_at='$updated_at' WHERE project_id='$_POST[project_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'construction/projects_list.php?m=up';
            header("Location: $a_url");
            echo "<script>window.location.href='".$a_url."';</script>";
            exit;
        } else {
            $msg="Error in Update";
        }
    }
}

function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}


if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM projects_table WHERE project_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $project_id=$rowcheck['project_id'];
  $project_name=$rowcheck['project_name'];
  $project_complex=$rowcheck['project_complex'];
  $project_sub_divis=$rowcheck['project_sub_divis'];
  $project_unit=$rowcheck['project_unit'];
  $pro_task_id=$rowcheck['pro_task_id'];
  $pro_stg_id=$rowcheck['pro_stg_id'];
  $project_desc=$rowcheck['project_desc'];
  $project_cost=$rowcheck['project_cost'];
  $actual_cost=$rowcheck['actual_cost'];
  $project_start_date=$rowcheck['project_start_date'];
  $project_end_date=$rowcheck['project_end_date'];
  $project_date_complete=$rowcheck['project_date_complete'];
  $project_complete_percentage=$rowcheck['project_complete_percentage'];
  $progress_status=$rowcheck['progress_status'];
  $project_assign_staff=$rowcheck['project_assign_staff'];
  $project_managed_staff=$rowcheck['project_managed_staff'];
  $project_internal=$rowcheck['project_internal'];
  $project_remark=$rowcheck['project_remark'];
  $project_status=$rowcheck['project_status'];

    $form_url = WEB_URL . "construction/add_project.php?id=".$_GET['id'];
}

$quotations = mysql_query("SELECT project_quotations_table.*,projects_table.project_name,work_flow_table.wrk_fw_code,contractor_table.contractor_name,project_staff_table.pro_stf_name,job_card_table.job_cd_code FROM project_quotations_table LEFT JOIN work_flow_table ON project_quotations_table.wrk_fw_id=work_flow_table.wrk_fw_id LEFT JOIN projects_table ON project_quotations_table.project_id=projects_table.project_id LEFT JOIN job_card_table ON project_quotations_table.job_cd_id=job_card_table.job_cd_id LEFT JOIN contractor_table ON project_quotations_table.contractor_id=contractor_table.contractor_id LEFT JOIN project_staff_table ON project_quotations_table.pro_quot_approved_staff=project_staff_table.pro_stf_id WHERE project_quotations_table.quotation_status =1 "." order by project_quotations_table.pro_quot_id ASC",$link);
$data = mysql_query("SELECT work_flow_table.*,projects_table.project_name,project_task_table.pro_task_code FROM work_flow_table LEFT JOIN project_task_table ON work_flow_table.pro_task_id=project_task_table.pro_task_id LEFT JOIN projects_table ON work_flow_table.project_id=projects_table.project_id WHERE work_flow_table.project_id = ".$_GET['id']." order by work_flow_table.wrk_fw_id ASC",$link);
?>
<section class="content-header">
  <h1>Project Preview</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Project Preview </li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "construction/projects_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_projs_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <div class="box-body">
            <span style="color: red;">
                <?php echo $msg; ?>
            </span>

            <div id="errobookingmessage">
            </div>

           <!-- Project section started -->
            <section>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box box-info">
                            <div class="box-header">
                                <h3 class="text-center sr_print_heading">Project Details</h3>
                            </div>
                            <div class="box-body">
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

                                        

                                        $result = mysql_query("SELECT a.*,tbl_add_building_info.name as complex, tbl_add_floor.floor_no as sub_division, tbl_add_unit.unit_no as unit, project_task_table.pro_task_code, project_stage_table.pro_stg_code FROM projects_table as a LEFT JOIN tbl_add_unit ON a.project_unit=tbl_add_unit.uid LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=a.project_complex LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=a.project_sub_divis LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN project_task_table ON project_task_table.pro_task_id=a.pro_task_id LEFT JOIN project_stage_table ON project_stage_table.pro_stg_id=a.pro_stg_id WHERE a.project_id IS NOT NULL and $_g_cmplx_qry ".$hs_name_qry.$hs_date_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sts_qry);
                                        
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
                                            
                                            </tr>
                                        <?php } mysql_close($link); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
            </section>
             <!-- Project section ended -->
            <!-- Quotation section started -->
            <section>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box box-info">
                                <!-- /.box-header -->
                            <div class="box-header">
                                <h3 class="text-center sr_print_heading">Quotation Selected</h3>
                            </div>
                            <div class="box-body">
                                <table class="table table-bordered table-striped dt-responsive">
                                    <thead>
                                        <tr>
                                            <th>Project</th>
                                            <th>Quotations No</th>
                                            <th>Work Flow</th>
                                            <th>Job Card </th>
                                            <th>Contractor </th>
                                            <th>Approved Staff </th>
                                            <th>Approved Date</th>
                                            <th>Selected</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            while($row = mysql_fetch_array($quotations)){?>
                                        <tr id="data_row">
                                            <td><?php echo $row['project_name']; ?></td>
                                            <td><?php echo $row['pro_quot_code']; ?></td>
                                            <td><?php echo $row['wrk_fw_code']; ?></td>
                                            <td><?php echo $row['job_cd_code']; ?></td>
                                            <td><?php echo $row['contractor_name']; ?></td>
                                            <td><?php echo $row['pro_stf_name']; ?></td>

                                            <td>
                                                <?php echo gw_date('d-m-Y', gw_strtotime($row['pro_quot_approved_date'])); ?>
                                            </td>

                                            <td>
                                                <?php  
                                                if(gw_num($row['pro_quot_selected']) == 1) {
                                                    echo "Yes";
                                                } else {
                                                    echo "No";
                                                }
                                                ?>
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
            </section>
            <!-- Quotation section ended -->
            <!-- Task section started -->
            <section>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box box-info">
                            <div class="box-header">
                                <h3 class="text-center sr_print_heading">Task Schedule</h3>
                            </div>
                                                                <!-- /.box-header -->
                            <div class="box-body">
                                <table class="table table-bordered table-striped dt-responsive">
                                    <thead>
                                        <tr>
                                            <th>Project</th>
                                            <th>Work Flow No</th>
                                            <th>Task</th>
                                            <th>Start Date </th>
                                            <th>End Date</th>
                                            <th>Complete %</th>
                                            <th>Complete Date</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                           
                                            while($row = mysql_fetch_array($data)){?>
                                            <tr>
                                                <td><?php echo $row['project_name']; ?></td>
                                                <td><?php echo $row['wrk_fw_code']; ?></td>
                                                <td><?php echo $row['pro_task_code']; ?></td>

                                                <td>
                                                    <?php echo gw_date('d-m-Y', gw_strtotime($row['wrk_fw_start_date'])); ?>
                                                </td>

                                                <td>
                                                    <?php echo $row['wrk_fw_end_date'] ? gw_date('d-m-Y', gw_strtotime($row['wrk_fw_end_date'])) : '-----'; ?>
                                                </td>

                                                <td>
                                                    <?php 
                                                    if(gw_num($row['wrk_fw_complete_percentage']) == 1) {
                                                        echo "To Start";
                                                    } else if(gw_num($row['wrk_fw_complete_percentage']) == 2) {
                                                        echo "On Hold";
                                                    } else if(gw_num($row['wrk_fw_complete_percentage']) == 3) {
                                                        echo "Ongoing";
                                                    } else if(gw_num($row['wrk_fw_complete_percentage']) == 4) {
                                                        echo "Finished";
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php echo $row['wrk_fw_date_complete'] ? gw_date('d-m-Y', gw_strtotime($row['wrk_fw_date_complete'])) : '-----'; ?>
                                                </td>

                                                        
                                            </tr>
                                                <?php } mysql_close($link); ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.box-body -->
                        </div>
                    </div>
                </div>
            </section>
            <!-- Task section ended -->

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button  class=" btn btn-primary" onclick="window.print();">Print</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->        
        </form>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>

<style>
  input,select,textarea{
    width: 100%;
  }

</style>

<script type="text/javascript">
    $('body').on('change', '#pro_task_id', function(event){
        if($("#pro_task_id option:selected").data('stgi')) {
            $('#pro_stg_id').val($("#pro_task_id option:selected").data('stgi'));
        }

        if($("#pro_task_id option:selected").data('stgc')) {
            $('#pro_stg_id_hdn').val($("#pro_task_id option:selected").data('stgc'));
        }
    });

    if($("#pro_task_id option:selected").data('stgi')) {
        $('#pro_stg_id').val($("#pro_task_id option:selected").data('stgi'));
    }

    if($("#pro_task_id option:selected").data('stgc')) {
        $('#pro_stg_id_hdn').val($("#pro_task_id option:selected").data('stgc'));
    }

    $('body').on('change', '#project_end_date', function(event){
        if($(this).val() && $(this).val() < $('#project_start_date').val()) {
            alert('End Date Greater than of Start Date');
            $(this).val($('#project_start_date').val());
        }
    });

    $('body').on('change', '.projs_module_complex', function(){
        var buildid = $(this).val();
        var ths = $(this);
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              ths.closest('tr').find('.projs_module_subdivis').html(data);         
          },       
        });
    });

    $('body').on('change', '.projs_module_subdivis', function(){
        var floorid = $(this).val();
        var ths = $(this);
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            ths.closest('tr').find('.projs_module_unit').html(data);         
          },       
      });
    });
</script>

<script>
  $('body').on('change', '#project_complex', function(){
    var buildid = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#project_sub_divis').html(data);         
      },
     
    });
  });

  $('body').on('change', '#project_sub_divis', function(){
    var floorid = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : floorid},
      success: function(data){
        $('#project_unit').html(data);           
      },
     
    });
  });

  if($('#project_complex').val()) {
    var complex = $('#project_complex').val();
    var floor = $('.gj_hdn_project_sub_divis').val();

    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : complex, floor : floor},
      success: function(data){
        $('#project_sub_divis').html(data); 

        if($('.gj_hdn_project_sub_divis').val()) {
          var unit = $('.gj_hdn_project_unit').val();
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            
            data: {floorid : floor, unit : unit},
            success: function(data){
              $('#project_unit').html(data);           
            },
           
          });
        }        
      },             
    });
  }  
</script>


<?php include('../footer.php'); ?>

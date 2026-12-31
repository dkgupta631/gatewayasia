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

 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 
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
              redirectTo( WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
              redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        }

        $sqlquery= "INSERT INTO 
    projects_table(user_id,project_name,project_complex,project_sub_divis,project_unit,pro_task_id,pro_stg_id,project_desc,project_cost,actual_cost, project_start_date,project_end_date,project_date_complete,project_complete_percentage,progress_status,project_assign_staff,project_managed_staff,project_internal,project_remark,project_status, created_user_type,created_user,updated_at) 
values('$user_id','$_POST[project_name]','$_POST[project_complex]','$_POST[project_sub_divis]','$_POST[project_unit]','$_POST[pro_task_id]','$_POST[pro_stg_id]','$_POST[project_desc]','$_POST[project_cost]', '$_POST[actual_cost]', '$_POST[project_start_date]','$_POST[project_end_date]','$_POST[project_date_complete]', '$_POST[project_complete_percentage]','$_POST[progress_status]','$_POST[project_assign_staff]','$_POST[project_managed_staff]','$_POST[project_internal]','$_POST[project_remark]','$_POST[project_status]','$created_user_type','$created_user','$updated_at')";
        //echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id();  

            $msg="Added Successfully";
            redirectTo(WEB_URL . 'construction/projects_list.php?m=add');
        } else {
          $msg= mysql_error();
          die($sqlquery);
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Projects'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    redirectTo(WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE projects_table SET project_name = '$_POST[project_name]',project_complex = '$_POST[project_complex]',project_sub_divis = '$_POST[project_sub_divis]',project_unit = '$_POST[project_unit]',pro_task_id = '$_POST[pro_task_id]',pro_stg_id = '$_POST[pro_stg_id]',project_desc = '$_POST[project_desc]',project_cost = '$_POST[project_cost]',actual_cost = '$_POST[actual_cost]',project_start_date = '$_POST[project_start_date]',project_end_date = '$_POST[project_end_date]',project_date_complete = '$_POST[project_date_complete]',project_complete_percentage = '$_POST[project_complete_percentage]',progress_status = '$_POST[progress_status]',project_assign_staff = '$_POST[project_assign_staff]',project_managed_staff = '$_POST[project_managed_staff]',project_internal = '$_POST[project_internal]',project_remark = '$_POST[project_remark]',project_status = '$_POST[project_status]',updated_at='$updated_at' WHERE project_id='$_POST[project_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $msg="Updated Successfully";
            redirectTo(WEB_URL . 'construction/projects_list.php?m=up');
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
?>
<section class="content-header">
  <h1>Projects</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Add Project </li>
    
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
        
        <form id="projs_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_projs_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Projects Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_projs_sec1" id="gj_projs_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_name">Project Name</label>
                                <input type="text" name="project_name" value="<?php echo $project_name; ?>" id="project_name" required/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_complex"><span style="color: red;"></span> Choose Complex :</label>
                                <select class="form-control" name="project_complex" id="project_complex" required>
                                    <option value='0'>---Select Complex---</option>
                                    <?php $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                                      <option value="<?= $buildrow['bldid'] ?>" <?= (gw_eq($project_complex , $buildrow['bldid'])) ? 'selected' : '' ?>><?= $buildrow['name'] ?></option>
                                    <?php } ?>
                                </select>  

                                <input type="hidden" name="hdn_project_complex" value="<?php echo $project_complex; ?>" class="gj_hdn_project_complex">          
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_sub_divis"><span style="color: red;"></span> Choose Sub Division :</label>
                                <select class="form-control" name="project_sub_divis" id="project_sub_divis" required="">
                                    <option value='0'>---Select Sub Division---</option>
                                </select>            

                                <input type="hidden" name="hdn_project_sub_divis" value="<?php echo $project_sub_divis; ?>" class="gj_hdn_project_sub_divis">          
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_unit"><span style="color: red;"></span> Choose Unit :</label>
                                <select class="form-control" name="project_unit" id="project_unit">
                                    <option value=''>---Select Unit---</option>
                                </select>            

                                <input type="hidden" name="hdn_project_unit" value="<?php echo $project_unit; ?>" class="gj_hdn_project_unit">          
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="pro_task_id">Task :</label>

                                <select name="pro_task_id" id="pro_task_id" required>
                                    <option value="0"> Select Task</option>
                                    <?php $res_stype = mysql_query("SELECT project_task_table.*,project_stage_table.pro_stg_code FROM project_task_table LEFT JOIN project_stage_table ON project_task_table.pro_stg_id=project_stage_table.pro_stg_id Where pro_task_status=1 ORDER BY pro_task_id DESC",$link);
                                    while($stype = mysql_fetch_array($res_stype)) { ?>
                                        <option data-stgc="<?php echo $stype['pro_stg_code']; ?>" data-stgi="<?php echo $stype['pro_stg_id']; ?>" value="<?php echo $stype['pro_task_id'] ?>" <?php if(gw_eq($pro_task_id , $stype['pro_task_id'])){echo 'selected';}?> > <?php echo $stype['pro_task_code']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="pro_stg_id">Project Stage</label>
                                <input type="text" readonly name="pro_stg_id_hdn" value="<?php echo $pro_stg_id; ?>" id="pro_stg_id_hdn" />
                                <input type="hidden" readonly name="pro_stg_id" value="<?php echo $pro_stg_id; ?>" id="pro_stg_id" />
                              </div>
                            </div>

                            <div class="col-md-2">
                              <div class="form-group">
                                <label for="project_cost">Budget Cost</label>
                                <input type="text" name="project_cost" value="<?php echo $project_cost; ?>" id="project_cost" required/>
                              </div>
                            </div>
                            
                            <div class="col-md-2">
                              <div class="form-group">
                                <label for="project_cost">Actual Cost</label>
                                <input type="text" name="actual_cost" value="<?php echo $actual_cost; ?>" id="actual_cost" required/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_start_date">Start Date</label>
                                <input type="date" name="project_start_date" value="<?php echo $project_start_date; ?>" id="project_start_date" required/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_end_date">End Date</label>
                                <input type="date" name="project_end_date" value="<?php echo $project_end_date; ?>" id="project_end_date" required/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_date_complete">Complete Date</label>
                                <input type="date" name="project_date_complete" value="<?php echo $project_date_complete; ?>" id="project_date_complete"/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_complete_percentage">Complete %</label>
                                <input type="text" name="project_complete_percentage" value="<?php echo $project_complete_percentage; ?>" id="project_complete_percentage"/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_assign_staff">Assigned By :</label>

                                <select name="project_assign_staff" id="project_assign_staff" required="">
                                    <option value="0"> Select Staff</option>
                                    <?php $res_stype = mysql_query("SELECT * FROM project_staff_table ORDER BY pro_stf_id DESC",$link);
                                    while($stype = mysql_fetch_array($res_stype)) { ?>
                                        <option value="<?php echo $stype['pro_stf_id'] ?>" <?php if(gw_eq($project_assign_staff , $stype['pro_stf_id'])){echo 'selected';}?> > <?php echo $stype['pro_stf_name']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_managed_staff">Managed By :</label>

                                <select name="project_managed_staff" id="project_managed_staff" required="">
                                    <option value="0"> Select Staff</option>
                                    <?php $res_stype = mysql_query("SELECT * FROM project_staff_table ORDER BY pro_stf_id DESC",$link);
                                    while($stype = mysql_fetch_array($res_stype)) { ?>
                                        <option value="<?php echo $stype['pro_stf_id'] ?>" <?php if(gw_eq($project_managed_staff , $stype['pro_stf_id'])){echo 'selected';}?> > <?php echo $stype['pro_stf_name']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="status">Status :</label>
                                <select class="" name="progress_status" id="progress_status" required="">
                                  <option value="0">Select Status</option>

                                  <?php if(isset($p_com_per) && gw_count($p_com_per) != 0) {
                                    foreach ($p_com_per as $cpkey => $cpvalue) {
                                      if(gw_eq($cpkey , $progress_status)) {
                                        echo '<option selected value="'.$cpkey.'">'.$cpvalue.'</option>';
                                      } else {
                                        echo '<option value="'.$cpkey.'">'.$cpvalue.'</option>';
                                      }
                                    }
                                  } ?>
                                </select>          
                              </div>
                            </div>

                            <!-- <div class="col-md-4">
                              <div class="form-group">
                                <label for="project_status">Status :</label>
                                <select class="form-control"name="project_status" id="project_status">
                                  <option <?php if(gw_num($project_status) == 1) { echo "selected"; } ?> value='1'>Active</option>
                                  <option <?php if(gw_num($project_status) == 2) { echo "selected"; } ?> value='2'>Deactive</option>              
                                </select>          
                              </div>
                            </div> -->

                            <input type="hidden" value="1" name="project_status">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_projs_unt_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Project Descriptions';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_projs_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Description :</label>

                            <textarea name="project_desc" class="gj_project_desc"><?php echo $project_desc; ?></textarea>
                          </div>

                          <div class="col-xs-12 form-group">
                            <label>Internal :</label>

                            <textarea name="project_internal" class="gj_project_internal"><?php echo $project_internal; ?></textarea>
                          </div>

                          <div class="col-xs-12 form-group">
                            <label>Remarks :</label>

                            <textarea name="project_remark" class="gj_project_remark"><?php echo $project_remark; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_projs_submit_but btn btn-success">Save</button>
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

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_project_desc').summernote({
        placeholder: 'Enter Description',
        tabsize: 2,
        height: 200
      });

      $('.gj_project_internal').summernote({
        placeholder: 'Enter Internal Description',
        tabsize: 2,
        height: 200
      });

      $('.gj_project_remark').summernote({
        placeholder: 'Enter Remarks',
        tabsize: 2,
        height: 200
      });

      $('.gj_summer').summernote({
        placeholder: '',
        tabsize: 2,
        height: 200
      });
    });
</script>
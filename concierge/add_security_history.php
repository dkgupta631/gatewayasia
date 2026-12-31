<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$seq_module_id='';
if(isset($_GET['seq_id']) && $_GET['seq_id']) {
  $seq_module_id = $_GET['seq_id'];
} else {
  if(isset($_GET['id']) && $_GET['id']) {
  } else {
    $b_url = WEB_URL . 'concierge/security_histories_list.php';
    header("Location: $b_url");
  }
}

$form_url = WEB_URL . "concierge/add_security_history.php?seq_id=".$seq_module_id;

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

// $t_action = array('1' => 'Fixed','2' => 'Not Fixed','3' => 'Pending');

$t_sts = array('1' => 'Open','2' => 'Closed');

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$seq_his_id='';

$seq_his_date=gw_date("Y-m-d");
$seq_his_time=gw_date("Y-m-d H:i:s");
$seq_his_staff='';
$seq_his_action_type='';
$seq_his_action_desc='';
$seq_his_doc='';
$seq_his_video='';
$seq_his_status=3;
$updated_at=gw_date("Y-m-d H:i:s");

if(isset($_POST['seq_his_action_type'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();
    if(isset($_POST['seq_his_date']) && $_POST['seq_his_date']) {
      $_POST['seq_his_date'] = gw_date('Y-m-d', gw_strtotime($_POST['seq_his_date']));
    } else {
      $_POST['seq_his_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['seq_his_time']) && $_POST['seq_his_time']) {
      $_POST['seq_his_time'] = $_POST['seq_his_date'] .' '.$_POST['seq_his_time'];

      $_POST['seq_his_time'] = gw_date('Y-m-d H:i:s', gw_strtotime($_POST['seq_his_time']));
    } else {
      $_POST['seq_his_time'] = gw_date('Y-m-d H:i:s');
    }

    if(isset($_POST['seq_his_action_type']) && $_POST['seq_his_action_type']) { } else {
      $_POST['seq_his_action_type'] = 0;
    }

    if(isset($_POST['seq_module_id']) && $_POST['seq_module_id']) { } else {
      $_POST['seq_module_id'] = 0;
    }

    if(isset($_POST['seq_his_staff']) && $_POST['seq_his_staff']) { } else {
      $_POST['seq_his_staff'] = 0;
    }

    if(isset($_POST['seq_his_status']) && $_POST['seq_his_status']) {
    } else {
      $_POST['seq_his_status'] = 1;
    }

    $add_seq_his_doc = '';
    if($_FILES['seq_his_doc']['name']!='') {  
      if((!empty($_FILES["seq_his_doc"])) && (gw_num($_FILES['seq_his_doc']['error']) == 0)) {
        // print_r($_FILES['seq_his_doc']['name']);die();
        $filename = basename($_FILES['seq_his_doc']['name']);
        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        $temp = gw_explode(".",$_FILES["seq_his_doc"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["seq_his_doc"]["tmp_name"], ROOT_PATH . '/img/upload/seq_his_img/' . $newfilename);
        $add_seq_his_doc = $newfilename;
      }
    } 

    $add_seq_his_video = '';
    if($_FILES['seq_his_video']['name']!='') {  
      if((!empty($_FILES["seq_his_video"])) && (gw_num($_FILES['seq_his_video']['error']) == 0)) {
        // print_r($_FILES['seq_his_video']['name']);die();
        $filename = basename($_FILES['seq_his_video']['name']);
        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        $temp = gw_explode(".",$_FILES["seq_his_video"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["seq_his_video"]["tmp_name"], ROOT_PATH . '/img/upload/seq_his_vid/' . $newfilename);
        $add_seq_his_video = $newfilename;
      }
    } 

    if($_POST['seq_his_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Security History'",$link);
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

        $sqlquery= "INSERT INTO security_history_table(seq_module_id,seq_his_date,seq_his_time,seq_his_staff,seq_his_action_type,seq_his_action_desc,seq_his_doc,seq_his_video,seq_his_status,created_user_type,created_user,updated_at) values('$_POST[seq_module_id]','$_POST[seq_his_date]','$_POST[seq_his_time]','$_POST[seq_his_staff]','$_POST[seq_his_action_type]','$_POST[seq_his_action_desc]','$add_seq_his_doc','$add_seq_his_video','$_POST[seq_his_status]','$created_user_type','$created_user','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id(); 

            $msg="Added Successfully";
            $a_url = WEB_URL . 'concierge/security_histories_list.php?m=add&seq_id='.$seq_module_id;
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tickets'",$link);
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

        $sqlupdate="UPDATE security_history_table SET seq_his_date = '$_POST[seq_his_date]',seq_his_time = '$_POST[seq_his_time]', seq_his_staff = '$_POST[seq_his_staff]',seq_his_action_type='$_POST[seq_his_action_type]',seq_his_action_desc='$_POST[seq_his_action_desc]',seq_his_status='$_POST[seq_his_status]',updated_at='$updated_at' WHERE seq_his_id='$_POST[seq_his_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
          if($add_seq_his_doc) {
            $sqlupdate_1="UPDATE security_history_table SET seq_his_doc='$add_seq_his_doc' WHERE seq_his_id='$_POST[seq_his_id]'";
            // echo $sqlupdate_1;die();
            $query1= mysql_query($sqlupdate_1,$link);
          }

          if($add_seq_his_video) {
            $sqlupdate2="UPDATE security_history_table SET seq_his_video='$add_seq_his_video' WHERE seq_his_id='$_POST[seq_his_id]'";
            // echo $sqlupdate2;die();
            $query2= mysql_query($sqlupdate2,$link);
          }

          $msg="Updated Successfully";
          $a_url = WEB_URL . 'concierge/security_histories_list.php?m=up&seq_id='.$seq_module_id;
          header("Location: $a_url");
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
  $resulting = mysql_query("SELECT * FROM security_history_table WHERE seq_his_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $seq_his_id=$rowcheck['seq_his_id'];
  $seq_module_id=$rowcheck['seq_module_id'];
  $seq_his_date=$rowcheck['seq_his_date'];
  $seq_his_time=$rowcheck['seq_his_time'];
  $seq_his_staff=$rowcheck['seq_his_staff'];
  $seq_his_action_type=$rowcheck['seq_his_action_type'];
  $seq_his_action_desc=$rowcheck['seq_his_action_desc'];
  $seq_his_doc=$rowcheck['seq_his_doc'];
  $seq_his_video=$rowcheck['seq_his_video'];
  $seq_his_status=$rowcheck['seq_his_status'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = WEB_URL . "concierge/add_security_history.php?id=".$_GET['id']."&seq_id=".$seq_module_id;
}
?>
<section class="content-header">
  <h1>Security History</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate History</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL.'concierge/security_histories_list.php?seq_id='.$seq_module_id; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="seq_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <?php  
              $staff_name = '';
              $seq_his_staff = '';
              $seq_no = '';
              $result_stf = mysql_query("SELECT seq_module_table.seq_module_code, staff.s_name, staff.staff_id FROM seq_module_table LEFT JOIN staff ON staff.staff_id = seq_module_table.seq_report_by WHERE seq_module_table.seq_module_id=".$seq_module_id);

              if($row_stf = mysql_fetch_array($result_stf)){
                $staff_name = $row_stf['s_name'];
                $seq_his_staff = $row_stf['staff_id'];
                $seq_no = $row_stf['seq_module_code'];
              }
            ?>

            <input type="hidden" name="seq_his_id" value="<?php echo $seq_his_id; ?>">
            <input type="hidden" name="seq_module_id" value="<?php echo $seq_module_id; ?>">
            <input type="hidden" name="seq_his_staff" value="<?php echo $seq_his_staff; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_seq_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Security History Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_seq_sec1" id="gj_seq_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_his_date">History Date :</label>

                                <input type="date" name="seq_his_date" id="seq_his_date" value="<?php echo $seq_his_date; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_his_time">History Time :</label>

                                <input type="time" name="seq_his_time" id="seq_his_time" value="<?php echo gw_date('H:i:s', gw_strtotime($seq_his_time)); ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_his_staff_name">User Name :</label>

                                <input type="text" name="seq_his_staff_name" id="seq_his_staff_name" value="<?php echo $staff_name; ?>" readonly>                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_his_action_type">Action Type :</label>

                                <select name="seq_his_action_type" id="seq_his_action_type">
                                    <option value="0"> Select Type</option>
                                    <?php $res_stype = mysql_query("SELECT * FROM security_action_types ORDER BY seq_act_type_id DESC",$link);
                                    while($stype = mysql_fetch_array($res_stype)) { ?>
                                        <option value="<?php echo $stype['seq_act_type_id'] ?>" <?php if(gw_eq($seq_his_action_type , $stype['seq_act_type_id'])){echo 'selected';}?> > <?php echo $stype['action_type']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_his_status">Status :</label>

                                <select name="seq_his_status" id="seq_his_status">
                                    <option value="0"> Select Status</option>

                                    <?php foreach ($t_sts as $tsts_key => $tsts_value) {
                                      if(gw_eq($tsts_key , $seq_his_status)) {
                                        echo '<option selected value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_his_doc">Attach Document/Photo :</label>

                                <?php 
                                  $ach_th_image = '';

                                  if($seq_his_doc){
                                    $ach_th_image = WEB_URL . 'img/upload/seq_his_img/' . $seq_his_doc;
                                    ?>
                                    <embed class="gj_seq_embed_doc" src="<?php echo $ach_th_image; ?>" style="width: 100px;height: 100px;"></embed>
                                    <?php
                                  } ?>

                                <input type="file" name="seq_his_doc">         

                                <input type="hidden" name="seq_his_doc_hdn" value="<?php echo $seq_his_doc; ?>" class="gj_seq_his_doc_hdn">            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_his_video">Attach Video :</label>

                                <?php 
                                  $ach_th_video = '';

                                  if($seq_his_video){
                                    $ach_th_video = WEB_URL . 'img/upload/seq_his_vid/' . $seq_his_video;
                                    ?>
                                    <embed class="gj_seq_embed_vid" src="<?php echo $ach_th_video; ?>" style="width: 100px;height: 100px;"></embed>
                                    <?php
                                  } ?>

                                <input type="file" name="seq_his_video" accept="video/*">         

                                <input type="hidden" name="seq_his_video_hdn" value="<?php echo $seq_his_video; ?>" class="gj_seq_his_video_hdn">            
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_seq_desc_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Action Description';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_seq_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Action :</label>

                            <textarea name="seq_his_action_desc" class="gj_seq_his_action_desc"><?php echo $seq_his_action_desc; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_seq_submit_but btn btn-success">Save</button>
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
    
</script>


<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_seq_his_action_desc').summernote({
          placeholder: 'Enter Description',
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
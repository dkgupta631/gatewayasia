<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();
    $session = $_SESSION['objLogin'];
    $user_id = $session['user_id'];
    
    
    
$form_url = WEB_URL . "concierge/add_quest_request.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$t_sts = array('1' => 'Active','2' => 'Inactive');

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$quest_req_id='';
$quest_req_code='';
$quest_req_date=gw_date("Y-m-d");
$quest_req_time=gw_date("Y-m-d H:i:s");
$quest_req_type='';
$quest_req_complex='';
$quest_req_subdivision='';
$quest_req_unit='';
$quest_req_desc='';
$quest_req_valid_from=gw_date("Y-m-d");
$quest_req_valid_to='';
$quest_req_notification=1;
$quest_req_notes='';
$quest_req_information='';
$quest_req_status=1;
$updated_at=gw_date("Y-m-d H:i:s");

if(isset($_POST['quest_req_type'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();

    if(isset($_POST['quest_req_date']) && $_POST['quest_req_date']) {
      $_POST['quest_req_date'] = gw_date('Y-m-d', gw_strtotime($_POST['quest_req_date']));
    } else {
      $_POST['quest_req_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['quest_req_valid_to']) && $_POST['quest_req_valid_to']) {
      $_POST['quest_req_valid_to'] = gw_date('Y-m-d', gw_strtotime($_POST['quest_req_valid_to']));
    } else {
      $_POST['quest_req_valid_to'] = gw_date('Y-m-d');
    }

    if(isset($_POST['quest_req_valid_from']) && $_POST['quest_req_valid_from']) {
      $_POST['quest_req_valid_from'] = gw_date('Y-m-d', gw_strtotime($_POST['quest_req_valid_from']));
    } else {
      $_POST['quest_req_valid_from'] = gw_date('Y-m-d');
    }

    if(isset($_POST['quest_req_time']) && $_POST['quest_req_time']) {
      $_POST['quest_req_time'] = $_POST['quest_req_date'] .' '.$_POST['quest_req_time'];

      $_POST['quest_req_time'] = gw_date('Y-m-d H:i:s', gw_strtotime($_POST['quest_req_time']));
    } else {
      $_POST['quest_req_time'] = gw_date('Y-m-d H:i:s');
    }

    if(isset($_POST['quest_req_type']) && $_POST['quest_req_type']) { } else {
      $_POST['quest_req_type'] = 0;
    }

    if(isset($_POST['quest_req_complex']) && $_POST['quest_req_complex']) { } else {
      $_POST['quest_req_complex'] = 0;
    }

    if(isset($_POST['quest_req_subdivision']) && $_POST['quest_req_subdivision']) { } else {
      $_POST['quest_req_subdivision'] = 0;
    }

    if(isset($_POST['quest_req_unit']) && $_POST['quest_req_unit']) { } else {
      $_POST['quest_req_unit'] = 0;
    }

    if(isset($_POST['quest_req_notification']) && $_POST['quest_req_notification']) {
      $_POST['quest_req_notification'] = 1;
    } else {
      $_POST['quest_req_notification'] = 2;
    }

    if(isset($_POST['quest_req_status']) && $_POST['quest_req_status']) {
    } else {
      $_POST['quest_req_status'] = 1;
    }

    $res_n_code = mysql_query("SELECT * FROM quest_request_table ORDER BY quest_req_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);

    $copx = 'Complex';
    $res_n_coplx = mysql_query("SELECT * FROM tbl_add_building_info WHERE bldid=".$_POST['quest_req_complex'],$link);
    if($n_coplx = mysql_fetch_array($res_n_coplx)) {
      // $copx = str_replace(" ","",$n_coplx['name']);
      $copx = gw_trim(str_replace(' ','',$n_coplx['name']));
    }
    
    $year = gw_date('Y');
    $max_id = "000001";
    $m_no = 1;
    $max_st = "GR_".$copx.'/';
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['quest_req_code'];
        // echo $max;
        // $max_no = substr($max, 9);
        $max_no = gw_explode('-', $max);
        if(isset($max_no[1]) && $max_no[1]) {
          $m_no = $max_no[1];
        } else {
          $m_no = $n_code['quest_req_id'];
        }

        if(isset($max_no['0']) && $max_no['0']) {
          $max_yr = gw_explode('/', $max_no['0']);

          if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
            $increment = (int)$m_no + 1;
            $quest_req_code = $max_st.sprintf("%06d", $increment);
          } else {
            $quest_req_code = $max_st.$max_id;
          }
        } else {
          $quest_req_code = $max_st.$max_id;
        }

        // $max_y = substr($max, 4);
        // $max_yr = explode('-', $max_y);
    } else {
        $quest_req_code = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM quest_request_table WHERE quest_req_code ='".$quest_req_code."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['quest_req_id'];
            $max = $n_code['quest_req_code'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = gw_explode('-', $max);
                if(isset($max_no[1]) && $max_no[1]) {
                  $m_no = $max_no[1];
                } else {
                  $m_no = 1;
                }

                if(isset($max_no['0']) && $max_no['0']) {
                  $max_yr = gw_explode('/', $max_no['0']);

                  if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
                    $increment = (int)$max_rid + 1;
                    $quest_req_code = $max_st.sprintf("%06d", $increment);
                  } else {
                    $quest_req_code = $max_st.$max_id;
                  }
                } else {
                  $quest_req_code = $max_st.$max_id;
                }
            } else {
                $quest_req_code = $max_st.$max_id;
            }
        }
    }

    // print_r($ckn_code);
    // echo "<br>";
    // echo $quest_req_code;
    // print_r($n_code);
    // die();


    if($_POST['quest_req_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Guest Request'",$link);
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

        $sqlquery= "INSERT INTO quest_request_table(user_id,quest_req_code,quest_req_date,quest_req_time,quest_req_type,quest_req_complex,quest_req_subdivision,quest_req_unit,quest_req_desc,quest_req_valid_from,quest_req_valid_to,quest_req_notification,quest_req_notes,quest_req_information, quest_req_status,created_user_type,created_user,updated_at) values('$user_id','$quest_req_code','$_POST[quest_req_date]','$_POST[quest_req_time]','$_POST[quest_req_type]','$_POST[quest_req_complex]','$_POST[quest_req_subdivision]','$_POST[quest_req_unit]','$_POST[quest_req_desc]','$_POST[quest_req_valid_from]','$_POST[quest_req_valid_to]','$_POST[quest_req_notification]','$_POST[quest_req_notes]','$_POST[quest_req_information]','$_POST[quest_req_status]','$created_user_type','$created_user','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id();

            $msg="Added Successfully";
            $a_url = WEB_URL . 'concierge/quest_request_list.php?m=add';
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Guest Request'",$link);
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

        $sqlupdate="UPDATE quest_request_table SET quest_req_date = '$_POST[quest_req_date]', quest_req_time = '$_POST[quest_req_time]', quest_req_type = '$_POST[quest_req_type]',quest_req_complex='$_POST[quest_req_complex]',quest_req_subdivision='$_POST[quest_req_subdivision]',quest_req_unit='$_POST[quest_req_unit]',quest_req_desc='$_POST[quest_req_desc]',quest_req_valid_from='$_POST[quest_req_valid_from]',quest_req_valid_to='$_POST[quest_req_valid_to]',quest_req_notification='$_POST[quest_req_notification]',quest_req_notes='$_POST[quest_req_notes]',quest_req_information='$_POST[quest_req_information]',quest_req_status='$_POST[quest_req_status]',updated_at='$updated_at' WHERE quest_req_id='$_POST[quest_req_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'concierge/quest_request_list.php?m=up';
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
  $resulting = mysql_query("SELECT * FROM quest_request_table WHERE quest_req_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $quest_req_id=$rowcheck['quest_req_id'];
  $quest_req_code=$rowcheck['quest_req_code'];
  $quest_req_date=$rowcheck['quest_req_date'];
  $quest_req_time=$rowcheck['quest_req_time'];
  $quest_req_type=$rowcheck['quest_req_type'];
  $quest_req_complex=$rowcheck['quest_req_complex'];
  $quest_req_subdivision=$rowcheck['quest_req_subdivision'];
  $quest_req_unit=$rowcheck['quest_req_unit'];
  $quest_req_desc=$rowcheck['quest_req_desc'];
  $quest_req_valid_from=$rowcheck['quest_req_valid_from'];
  $quest_req_valid_to=$rowcheck['quest_req_valid_to'];
  $quest_req_notification=$rowcheck['quest_req_notification'];
  $quest_req_notes=$rowcheck['quest_req_notes'];
  $quest_req_information=$rowcheck['quest_req_information'];
  $quest_req_status=$rowcheck['quest_req_status'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = WEB_URL . "concierge/add_quest_request.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Guest Request</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Guest Request</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "concierge/quest_request_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_seq_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="seq_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="quest_req_id" value="<?php echo $quest_req_id; ?>">
        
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
                        <?php echo 'Guest Request Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_seq_sec1" id="gj_seq_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_date">Guest Request Date :</label>

                                <input type="date" name="quest_req_date" id="quest_req_date" value="<?php echo $quest_req_date; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_time">Guest Request Time :</label>

                                <input type="time" name="quest_req_time" id="quest_req_time" value="<?php echo gw_date('H:i:s', gw_strtotime($quest_req_time)); ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_type">Request Type :</label>

                                <select name="quest_req_type" id="quest_req_type">
                                    <option value="0"> Select Type</option>
                                    <?php $res_stype = mysql_query("SELECT * FROM request_types ORDER BY req_type_id DESC",$link);
                                    while($stype = mysql_fetch_array($res_stype)) { ?>
                                        <option value="<?php echo $stype['req_type_id'] ?>" <?php if(gw_eq($quest_req_type , $stype['req_type_id'])){echo 'selected';}?> > <?php echo $stype['req_type']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_complex">Complex :</label>

                                <select name="quest_req_complex" id="quest_req_complex">
                                    <option value="0"> Select Complex</option>
                                    <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                                    while($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                        <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if(gw_eq($quest_req_complex , $row_cpomplex['bldid'])){echo 'selected';}?> > <?php echo $row_cpomplex['name']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_subdivision">Sub Division :</label>

                                <select name="quest_req_subdivision" id="quest_req_subdivision">
                                    <option value="0"> Select Sub Division</option>
                                </select>     

                                <input type="hidden" name="quest_req_subdivision_hdn" value="<?php echo $quest_req_subdivision; ?>" class="gj_quest_req_subdivision_hdn">             
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_unit">Unit :</label>

                                <select name="quest_req_unit" id="quest_req_unit">
                                    <option value="0"> Select Unit</option>
                                </select>          

                                <input type="hidden" name="quest_req_unit_hdn" value="<?php echo $quest_req_unit; ?>" class="gj_quest_req_unit_hdn">            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_valid_from">Request Valid From :</label>

                                <input type="date" name="quest_req_valid_from" id="quest_req_valid_from" value="<?php echo $quest_req_valid_from; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_valid_to">Request Valid To :</label>

                                <input type="date" name="quest_req_valid_to" id="quest_req_valid_to" value="<?php echo $quest_req_valid_to; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_notification"> Notification :</label>

                                <div class="gj_swt_notf">
                                  <span class="gj_off_span">Off</span>
                                  <label class="switch">
                                    <input type="checkbox" <?php if(gw_num($quest_req_notification) == 1) { echo "checked";} ?> name="quest_req_notification" id="quest_req_notification">
                                    <span class="slider round"></span>
                                  </label>
                                  <span class="gj_on_span">On</span>
                                </div>          
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="quest_req_status">Status :</label>

                                <select name="quest_req_status" id="quest_req_status">
                                    <option value="0"> Select Status</option>

                                    <?php foreach ($t_sts as $tsts_key => $tsts_value) {
                                      if(gw_eq($tsts_key , $quest_req_status)) {
                                        echo '<option selected value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      }
                                    } ?>
                                </select>            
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
                        <?php echo 'Description';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_seq_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Description :</label>

                            <textarea name="quest_req_desc" class="gj_quest_req_desc"><?php echo $quest_req_desc; ?></textarea>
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
                        <?php echo 'Request Notes & Action';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_seq_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Notes & Action :</label>

                            <textarea name="quest_req_notes" class="gj_quest_req_notes gj_summer"><?php echo $quest_req_notes; ?></textarea>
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
                        <?php echo 'Request Other Information';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_seq_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Other Information :</label>

                            <textarea name="quest_req_information" class="gj_quest_req_information gj_summer"><?php echo $quest_req_information; ?></textarea>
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
    $('body').on('change', '#quest_req_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#quest_req_subdivision').html(data);         
          },       
        });
    });

    $('body').on('change', '#quest_req_subdivision', function(){
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#quest_req_unit').html(data);         
          },       
      });
    });

    if($('#quest_req_complex').val()) {
      var buildid = $('#quest_req_complex').val();
      var floor = '';
      var unit = '';
      var rep_staff = '';

      if($('.gj_quest_req_subdivision_hdn').val()) {
        floor = $('.gj_quest_req_subdivision_hdn').val();
      }

      if($('.gj_quest_req_unit_hdn').val()) {
        unit = $('.gj_quest_req_unit_hdn').val();
      }

      if($('.gj_ticket_report_by_hdn').val()) {
        rep_staff = $('.gj_ticket_report_by_hdn').val();
      }

      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#quest_req_subdivision').html(data);      

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit, all : 'all'},
            success: function(data){
              $('#quest_req_unit').html(data);         
            },       
          });   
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
      $('.gj_quest_req_desc').summernote({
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

<style type="text/css">
    span.gj_off_span {
        vertical-align: super;
        margin-right: 3px;
    }

    span.gj_on_span {
        vertical-align: super;
        margin-left: 3px;
    }
    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 19px;
      margin-top: 5px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }
</style>
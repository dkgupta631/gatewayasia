<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "membership_settings/add_membership.php";

$created_user_type = 0;
$created_user = 0;

$all_menus = array('Dashboard', 'Property-Management', 'CRM-Rental', 'CRM-Hotel', 'Operation', 'Account-Module', 'Biller-Module', 'Rate-Plan-Module', 'User-Access-Settings', 'User-Account-Management', 'Management-Committee', 'Complaints', 'Maintenance', 'Concierge-Management', 'House-Keeping-Management', 'Laundry-Management', 'Construction-Module', 'Agency', 'Settings', 'Report', 'Control-Module', 'CMS-Module', 'Loan-Calculator', 'Advertisements', 'Events', 'Announcements');


if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}
$member_id='';
$mem_set_id='';
$mem_set_user_id='';
$mem_set_role_id=15;
$mem_set_tot_no_complex='';
$mem_set_tot_no_subdivis='';
$mem_set_tot_no_unit='';
$mem_set_menus='';
$updated_at=gw_date("Y-m-d");

$role_id =15;
$m_title ='';
$m_duration='';
$m_price = '';
$m_image = '';
$m_description='';
$m_status = 'active';

if(isset($_POST['m_title'])){
    if(isset($_POST['mem_set_tot_no_complex']) && $_POST['mem_set_tot_no_complex']) { } else {
      $_POST['mem_set_tot_no_complex'] = 0;
    }

    if(isset($_POST['mem_set_tot_no_subdivis']) && $_POST['mem_set_tot_no_subdivis']) { } else {
      $_POST['mem_set_tot_no_subdivis'] = 0;
    }

    if(isset($_POST['mem_set_tot_no_unit']) && $_POST['mem_set_tot_no_unit']) { } else {
      $_POST['sys_set_tot_no_unit'] = 0;
    }

    if(isset($_POST['mem_set_menus']) && $_POST['mem_set_menus']) {
      $_POST['mem_set_menus'] = json_encode($_POST['mem_set_menus']);
    } else {
      $_POST['mem_set_menus'] = NULL;
    }

    if($_POST['member_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'System Settings'",$link);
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

        $image_url = uploadImage();  
         // echo $_POST['m_price'];
           // $sql="INSERT INTO `membership_settings`(`member_title`,`member_duration`,'member_price','member_description','member_image', `member_unit_allowed`,`member_sub_allowed`,`member_total_allowed`,`member_privilege`) VALUES ('$_POST[m_title]', '$_POST[m_duration]','$_POST[m_price]','$_POST[m_description]', '$_POST[mem_set_tot_no_complex]','$_POST[mem_set_tot_no_subdivis]','$_POST[mem_set_tot_no_unit]','$_POST[mem_set_menus]')";
           $sql="INSERT INTO `membership_settings`(`member_title`,`member_duration`,`member_price`,`member_description`,`member_image`, `member_unit_allowed`,`member_sub_allowed`,`member_total_allowed`,`member_privilege`) VALUES ('$_POST[m_title]', '$_POST[m_duration]','$_POST[m_price]','$_POST[m_description]','$image_url', '$_POST[mem_set_tot_no_complex]','$_POST[mem_set_tot_no_subdivis]','$_POST[mem_set_tot_no_unit]','$_POST[mem_set_menus]')";
            // echo $sql;die();
            //or die(mysql_error($link))
            if(mysql_query($sql, $link)){
                $a_url = WEB_URL . 'membership_settings/membership_setting_list.php';
                $msg="Added Successfully";
                header("Location: $a_url");
            }else{
                 // mysqli_error($sql);
                 $a_url = WEB_URL . 'membership_settings/add_membership.php?';
                 $msg="Cannot add";
                 header("Location: $a_url");
            };       
         
    } else{
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Membership Settings'",$link);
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

        $image_url = uploadImage();

        if($image_url) {
            $sqlupdate="UPDATE membership_settings SET member_title='$_POST[m_title]', member_duration='$_POST[m_duration]', member_price='$_POST[m_price]', member_description='$_POST[m_description]', member_image='$image_url', member_unit_allowed ='$_POST[mem_set_tot_no_complex]',member_sub_allowed='$_POST[mem_set_tot_no_subdivis]',member_total_allowed='$_POST[mem_set_tot_no_unit]',member_privilege='$_POST[mem_set_menus]',updated_at='$updated_at' WHERE member_id='$_POST[member_id]'";
            $query= mysql_query($sqlupdate,$link);     
            if($query){
                $msg="Updated Successfully";

                $a_url = WEB_URL . 'membership_settings/add_membership.php?member_id='.$_POST['member_id'];
                header("Location: $a_url");
            }  else{
                $msg="Cannot update.";

                $a_url = WEB_URL . 'membership_settings/add_membership.php?member_id='.$_POST['member_id'];
                header("Location: $a_url");
            }
        }else{

            $sqlupdate="UPDATE membership_settings SET member_title='$_POST[m_title]', member_duration='$_POST[m_duration]', member_price='$_POST[m_price]', member_description='$_POST[m_description]', member_unit_allowed ='$_POST[mem_set_tot_no_complex]',member_sub_allowed='$_POST[mem_set_tot_no_subdivis]',member_total_allowed='$_POST[mem_set_tot_no_unit]',member_privilege='$_POST[mem_set_menus]',updated_at='$updated_at' WHERE member_id='$_POST[member_id]'";
            // echo $sqlupdate;die();
            
            $query= mysql_query($sqlupdate,$link) or die(mysql_error($link)) ;

            if($query){
                $msg="Updated Successfully";

                $a_url = WEB_URL . 'membership_settings/membership_settings_list.php?m=up';
                header("Location: $a_url");
            }  else{
                $msg="Cannot update ee.";

                $a_url = WEB_URL . 'membership_settings/add_membership.php?member_id='.$_POST['member_id'];
                header("Location: $a_url");
            }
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

//for image upload
function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}


if(isset($_GET['member_id']) && $_GET['member_id']){
  
    $result = mysql_query("SELECT * FROM membership_settings WHERE member_id='$_GET[member_id]'",$link);
      
    if($row = mysql_fetch_array($result)){
        $member_id=$row['member_id'];
        $m_title=$row['member_title'];
        $m_duration=$row['member_duration'];
        $m_price=$row['member_price'];
        $m_description=$row['member_description'];

        $mem_set_tot_no_complex=$row['member_unit_allowed'];
        $mem_set_tot_no_subdivis=$row['member_sub_allowed'];
        $mem_set_tot_no_unit=$row['member_total_allowed'];
        $mem_set_menus=$row['member_privilege'];
      
      if($row['member_image'] != ''){
        $image_emp = WEB_URL . 'img/upload/' . $row['member_image'];
        $img_track = $row['member_image'];
      }
    }
  

  $form_url = WEB_URL . "membership_settings/add_membership.php?member_id=".$_GET['member_id'];
}
?>
<section class="content-header">
  <h1>Membership Settings</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Membership Settings</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "membership_settings/membership_settings_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_sys_set_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="sys_set_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="member_id" value="<?php echo $member_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_sys_set_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'System Customer Admin';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_sys_set_sec1" id="gj_sys_set_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="m_title"><span style="color: red;">*</span>Membership Title :</label>
                                <input type="text" name="m_title" id="s_name" value="<?php echo $m_title; ?>" class="form-control" required/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="m_duration"><span style="color: red;">*</span>Duration In Months :</label>
                                <input type="number" name="m_duration" id="s_email" value="<?php echo $m_duration; ?>" class="form-control" required/>           
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="m_price"><span style="color: red;">*</span>Membership Charges In USD :</label>
                                <input type="number" name="m_price" value="<?php echo $m_price; ?>" id="s_password" class="form-control" required/>                
                              </div>
                            </div>

                            <div class="col-md-9">
                              <div class="form-group">
                                <label for="m_description"><span style="color: red;">*</span>Short Description :</label>
                                <textarea name="m_description" id="s_pre_address" class="form-control gj_summer" required><?php echo $m_description; ?></textarea>      
                              </div>
                            </div>

                            <div class="col-md-3">
                              <div class="form-group">
                                <label for="Prsnttxtarea">Upload Image :</label>
                                <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;" id="output"/>
                                <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
                                <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
                                <input type="file" name="uploaded_file" onchange="loadFile(event)" />
                                </span> 
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_sys_set_up_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Unit Privileges';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_sys_set_sec2" id="gj_sys_set_sec2">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="mem_set_tot_no_complex"><span style="color: red;">*</span>Total Complex Allowed :</label>

                                <input type="number" name="mem_set_tot_no_complex" id="sys_set_tot_no_complex" value="<?php echo $mem_set_tot_no_complex; ?>" class="form-control" required/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="mem_set_tot_no_subdivis"><span style="color: red;">*</span>Total Sub Divisions Allowed :</label>

                                <input type="number" name="mem_set_tot_no_subdivis" id="sys_set_tot_no_subdivis" value="<?php echo $mem_set_tot_no_subdivis; ?>" class="form-control" required/>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="mem_set_tot_no_unit"><span style="color: red;">*</span>Total Units Allowed :</label>

                                <input type="number" name="mem_set_tot_no_unit" id="sys_set_tot_no_unit" value="<?php echo $mem_set_tot_no_unit; ?>" class="form-control" required/>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_sys_set_mnu_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Privileges';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_sys_set_sec3 an_nmwcodeevg" id="gj_sys_set_sec3">
                          <div class="gj_tst_row">
                            <div class="col-md-12">
                              <div class="form-group  widh100">
                                <label for="sys_set_menus"><span style="color: red;">*</span>Menus :</label>
                                
                                <div class="anemayanz"> 
                                <?php  
                                  if(isset($all_menus) && gw_count($all_menus) != 0) {
                                    foreach ($all_menus as $key => $value) { 
                                      if ($mem_set_menus) { 
                                        $reps = json_decode($mem_set_menus, true);
                                        if(gw_in_array($value, $reps)) { ?>
                                          <span class="gj_sel_reps_span">
                                            <input type="checkbox" checked name="mem_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                        <?php } else { ?>
                                          <span class="gj_sel_reps_span">
                                            <input type="checkbox" name="mem_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                        <?php }
                                      } else { ?>
                                        <span class="gj_sel_reps_span">
                                          <input type="checkbox" name="mem_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                        </span>
                                      <?php }
                                    }
                                  }
                                ?> 
                                </div>                                
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_sys_set_submit_but btn btn-success">Save</button>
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
    $('body').on('keyup', '.gj_sys_set_itm_qty', function(){
    });
</script>


<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_sys_set_remarks').summernote({
          placeholder: 'Enter Description',
          tabsize: 2,
          height: 200
        });

        $('.gj_summer').summernote({
          placeholder: '',
          tabsize: 2,
          height: 100
        });
    });
</script>
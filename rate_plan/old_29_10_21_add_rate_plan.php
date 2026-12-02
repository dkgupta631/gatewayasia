<?php 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "rate_plan/add_rate_plan.php";

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$rate_plan_id='';
$unit_profile_id='';
$rate_type_name='';
$rate_plan_name='';
$base_rate='';
$extra_adult_rate='';
$extra_child_rate='';
$public_holiday='';
$pub_holid_rate='';
$sunday_rate='';
$monday_rate='';
$tuesday_rate='';
$wednesday_rate='';
$thursday_rate='';
$friday_rate='';
$saturday_rate='';
$status=1;

if(isset($_POST['unit_profile_id'])){
    if(isset($_POST['status']) && $_POST['status']) {
    } else {
      $_POST['status'] = $status;
    }

    if(isset($_POST['public_holiday']) && $_POST['public_holiday']) {
      $_POST['public_holiday'] = json_encode($_POST['public_holiday']);
    } else {
      $_POST['public_holiday'] = '';
    }

    if($_POST['rate_plan_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rate Plan'",$link);
        if($_SESSION['login_type'] != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if($accs_row['add'] == 1) {      
            } else {
              header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        }

        $sqlquery= "INSERT INTO rate_plan(unit_profile_id,rate_type_name,rate_plan_name,base_rate,extra_adult_rate,extra_child_rate,public_holiday,pub_holid_rate,sunday_rate,monday_rate,tuesday_rate,wednesday_rate,thursday_rate,friday_rate,saturday_rate,status) values('$_POST[unit_profile_id]','$_POST[rate_type_name]','$_POST[rate_plan_name]','$_POST[base_rate]','$_POST[extra_adult_rate]','$_POST[extra_child_rate]','$_POST[public_holiday]','$_POST[pub_holid_rate]','$_POST[sunday_rate]','$_POST[monday_rate]','$_POST[tuesday_rate]','$_POST[wednesday_rate]','$_POST[thursday_rate]','$_POST[friday_rate]','$_POST[saturday_rate]','$_POST[status]')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();    
          
            $msg="Added Successfully";
            $a_url = WEB_URL . 'rate_plan/rate_plan_list.php?m=add';
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rate Plan'",$link);
        if($_SESSION['login_type'] != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if($accs_row['edit'] == 1) {      
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE rate_plan SET unit_profile_id='$_POST[unit_profile_id]',rate_type_name='$_POST[rate_type_name]',rate_plan_name='$_POST[rate_plan_name]',base_rate='$_POST[base_rate]',extra_adult_rate='$_POST[extra_adult_rate]',extra_child_rate='$_POST[extra_child_rate]',public_holiday='$_POST[public_holiday]',pub_holid_rate='$_POST[pub_holid_rate]',sunday_rate='$_POST[sunday_rate]',monday_rate='$_POST[monday_rate]',tuesday_rate='$_POST[tuesday_rate]',wednesday_rate='$_POST[wednesday_rate]',thursday_rate='$_POST[thursday_rate]',friday_rate='$_POST[friday_rate]',saturday_rate='$_POST[saturday_rate]',status='$_POST[status]' WHERE rate_plan_id='$_POST[rate_plan_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'rate_plan/rate_plan_list.php?m=up';
            header("Location: $a_url");
        } else {
            $msg="Error in Update";
        }
    }
}


$row_ids = array();

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM rate_plan WHERE rate_plan_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $rate_plan_id=$rowcheck['rate_plan_id'];
  $unit_profile_id=$rowcheck['unit_profile_id'];
  $rate_type_name=$rowcheck['rate_type_name'];
  $rate_plan_name=$rowcheck['rate_plan_name'];
  $base_rate=$rowcheck['base_rate'];
  $extra_adult_rate=$rowcheck['extra_adult_rate'];
  $extra_child_rate=$rowcheck['extra_child_rate'];
  $public_holiday=$rowcheck['public_holiday'];
  $pub_holid_rate=$rowcheck['pub_holid_rate'];
  $sunday_rate=$rowcheck['sunday_rate'];
  $monday_rate=$rowcheck['monday_rate'];
  $tuesday_rate=$rowcheck['tuesday_rate'];
  $wednesday_rate=$rowcheck['wednesday_rate'];
  $thursday_rate=$rowcheck['thursday_rate'];
  $friday_rate=$rowcheck['friday_rate'];
  $saturday_rate=$rowcheck['saturday_rate'];
  $status=$rowcheck['status'];

  $form_url = WEB_URL . "rate_plan/add_rate_plan.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Rate Plan</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Rate Plan</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="rt_plan_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="rate_plan_id" value="<?php echo $rate_plan_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="unit_profile_id">Choose Profile :</label>

                            <select name="unit_profile_id" id="unit_profile_id">
                                <option value="0"> Select Profile</option>
                                <?php $res_pfs = mysql_query("SELECT * FROM unit_profiles ORDER BY unit_profile_id DESC",$link);
                                while($pfs = mysql_fetch_array($res_pfs)) { ?>
                                    <option value="<?php echo $pfs['unit_profile_id'] ?>" <?php if($unit_profile_id == $pfs['unit_profile_id']){echo 'selected';}?> > <?php echo $pfs['profile_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="rate_type_name">Rate Type Name :</label>

                            <input type="text" name="rate_type_name" id="rate_type_name" value="<?php echo $rate_type_name; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="rate_plan_name">Rate Plan Name :</label>

                            <input type="text" name="rate_plan_name" id="rate_plan_name" value="<?php echo $rate_plan_name; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="base_rate">Base Rate :</label>

                            <input type="text" name="base_rate" id="base_rate" value="<?php echo $base_rate; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="extra_adult_rate">Extra Adult Rate :</label>

                            <input type="text" name="extra_adult_rate" id="extra_adult_rate" value="<?php echo $extra_adult_rate; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="extra_child_rate">Extra Child Rate :</label>

                            <input type="text" name="extra_child_rate" id="extra_child_rate" value="<?php echo $extra_child_rate; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="status"><span style="color: red;">*</span>Status :</label>
                        <select class="form-control" name="status" id="status" required>
                          <option value="">---Select Status---</option>

                          <option <?php if($status == 1) { echo "selected"; } ?> value="1">Active</option>
                          <option <?php if($status == 2) { echo "selected"; } ?> value="2">Deactive</option>
                        </select>         
                      </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="pub_holid_rate">Public Holiday Rate :</label>

                            <input type="text" name="pub_holid_rate" id="pub_holid_rate" value="<?php echo $pub_holid_rate; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="public_holiday">Choose Public Holiday :</label>

                            <select name="public_holiday[]" id="public_holiday" multiple>
                                <option value=""> Select Public Holiday</option>
                                <?php $res_phol = mysql_query("SELECT * FROM public_holidays ORDER BY pub_holid_id DESC",$link);
                                while($phol = mysql_fetch_array($res_phol)) { ?>
                                  <?php if($public_holiday){
                                    $phds = json_decode($public_holiday, true);
                                    if(in_array($phol['pub_holid_id'], $phds)) {
                                      echo '<option selected value="'.$phol['pub_holid_id'].'"> '.$phol['pub_title'].' </option>';
                                    } else {
                                      echo '<option value="'.$phol['pub_holid_id'].'"> '.$phol['pub_title'].' </option>';
                                    }
                                  } else {
                                    echo '<option value="'.$phol['pub_holid_id'].'"> '.$phol['pub_title'].' </option>';
                                  } ?>
                                <?php } ?>
                            </select> 

                            <p class="gj_note">Ctrl + select to Multiple Holidays Selected.</p>                   
                        </div>
                    </div>
                </div>

                <div class="box-body">
                    <div class="box-header">
                        <h3 class="box-title">Weekly Rates</h3>
                    </div>

                    <table class="table checklists rt_pln_lists table-bordered table-striped dt-responsive">
                      <thead>
                        <tr>
                          <th>Sunday</th>
                          <th>Monday</th>
                          <th>Tuesday</th>
                          <th>Wednesday</th>
                          <th>Thursday</th>
                          <th>Friday</th>
                          <th>Saturday</th>
                        </tr>
                      </thead>
                      <tbody id="gj_rt_pn_bdy">
                        <td>
                          <input type="text" name="sunday_rate" id="sunday_rate" value="<?php echo $sunday_rate; ?>">
                        </td>

                        <td>
                          <input type="text" name="monday_rate" id="monday_rate" value="<?php echo $monday_rate; ?>">
                        </td>

                        <td>
                          <input type="text" name="tuesday_rate" id="tuesday_rate" value="<?php echo $tuesday_rate; ?>">
                        </td>

                        <td>
                          <input type="text" name="wednesday_rate" id="wednesday_rate" value="<?php echo $wednesday_rate; ?>">
                        </td>

                        <td>
                          <input type="text" name="thursday_rate" id="thursday_rate" value="<?php echo $thursday_rate; ?>">
                        </td>

                        <td>
                          <input type="text" name="friday_rate" id="friday_rate" value="<?php echo $friday_rate; ?>">
                        </td>

                        <td>
                          <input type="text" name="saturday_rate" id="saturday_rate" value="<?php echo $saturday_rate; ?>">
                        </td>
                      </tbody>
                    </table>


                    <!-- <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="sunday_rate">Sunday Rate :</label>

                                <input type="text" name="sunday_rate" id="sunday_rate" value="<?php echo $sunday_rate; ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="monday_rate">Monday Rate :</label>

                                <input type="text" name="monday_rate" id="monday_rate" value="<?php echo $monday_rate; ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tuesday_rate">Tuesday Rate :</label>

                                <input type="text" name="tuesday_rate" id="tuesday_rate" value="<?php echo $tuesday_rate; ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="wednesday_rate">Wednesday Rate :</label>

                                <input type="text" name="wednesday_rate" id="wednesday_rate" value="<?php echo $wednesday_rate; ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="thursday_rate">Thursday Rate :</label>

                                <input type="text" name="thursday_rate" id="thursday_rate" value="<?php echo $thursday_rate; ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="friday_rate">Friday Rate :</label>

                                <input type="text" name="friday_rate" id="friday_rate" value="<?php echo $friday_rate; ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="saturday_rate">Saturday Rate :</label>

                                <input type="text" name="saturday_rate" id="saturday_rate" value="<?php echo $saturday_rate; ?>">
                            </div>
                        </div>
                    </div> -->
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_rt_pln_submit_but btn btn-success">Save</button>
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
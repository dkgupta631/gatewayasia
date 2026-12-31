<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "rate_plan/add_special_rate_plan.php";

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$special_rate_id='';
$unit_profile_id='';
$rate_plan_id='';
$from_date=gw_date('Y-m-d');
$to_date='';
$base_rate=0.00;
$extra_adult_rate=0.00;
$extra_child_rate=0.00;
$extra_pet_rate=0.00;
$status=1;

if(isset($_POST['unit_profile_id'])){
    if(isset($_POST['status']) && $_POST['status']) {
    } else {
      $_POST['status'] = $status;
    }

    if($_POST['special_rate_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Special Rate Plan'",$link);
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

        $sqlquery= "INSERT INTO special_rate_plan(unit_profile_id,rate_plan_id,from_date,to_date,base_rate,extra_adult_rate,extra_child_rate,extra_pet_rate,status) values('$_POST[unit_profile_id]','$_POST[rate_plan_id]','$_POST[from_date]','$_POST[to_date]','$_POST[base_rate]','$_POST[extra_adult_rate]','$_POST[extra_child_rate]','$_POST[extra_pet_rate]','$_POST[status]')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();    
          
            $msg="Added Successfully";
            redirectTo(WEB_URL . 'rate_plan/special_rate_plan_list.php?m=add');
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Special Rate Plan'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    redirectTo( WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo( WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE special_rate_plan SET unit_profile_id='$_POST[unit_profile_id]',rate_plan_id='$_POST[rate_plan_id]',from_date='$_POST[from_date]',to_date='$_POST[to_date]',base_rate='$_POST[base_rate]',extra_adult_rate='$_POST[extra_adult_rate]',extra_child_rate='$_POST[extra_child_rate]',extra_pet_rate='$_POST[extra_pet_rate]',status='$_POST[status]' WHERE special_rate_id='$_POST[special_rate_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $msg="Updated Successfully";
            redirectTo(WEB_URL . 'rate_plan/special_rate_plan_list.php?m=up');
        } else {
            $msg="Error in Update";
        }
    }
}


$row_ids = array();

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM special_rate_plan WHERE special_rate_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $special_rate_id=$rowcheck['special_rate_id'];
  $unit_profile_id=$rowcheck['unit_profile_id'];
  $rate_plan_id=$rowcheck['rate_plan_id'];
  $from_date=$rowcheck['from_date'];
  $to_date=$rowcheck['to_date'];
  $base_rate=$rowcheck['base_rate'];
  $extra_adult_rate=$rowcheck['extra_adult_rate'];
  $extra_child_rate=$rowcheck['extra_child_rate'];
  $extra_pet_rate=$rowcheck['extra_pet_rate'];
  $status=$rowcheck['status'];

  $form_url = WEB_URL . "rate_plan/add_special_rate_plan.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Special Rate Plan</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Special Rate Plan</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info input-main">
        <div class="box-header">
        </div>
        
        <form id="srt_plan_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="special_rate_id" value="<?php echo $special_rate_id; ?>">
        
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
                                    <option value="<?php echo $pfs['unit_profile_id'] ?>" <?php if(gw_eq($unit_profile_id , $pfs['unit_profile_id'])){echo 'selected';}?> > <?php echo $pfs['profile_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="rate_plan_id">Choose Rate Plan :</label>

                            <input type="hidden" value="<?php echo $rate_plan_id; ?>" name="hdn_rate_plan_id" class="gj_hdn_rate_plan_id">

                            <select name="rate_plan_id" id="rate_plan_id">
                                <option value="0"> Select Rate Plan</option>
                                
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="from_date">From Date :</label>

                            <input type="date" name="from_date" id="from_date" value="<?php echo $from_date; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="to_date">To Date :</label>

                            <input type="date" name="to_date" id="to_date" value="<?php echo $to_date; ?>">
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
                            <label for="extra_pet_rate">Extra Pets Rate :</label>

                            <input type="text" name="extra_pet_rate" id="extra_pet_rate" value="<?php echo $extra_pet_rate; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="status"><span style="color: red;">*</span>Status :</label>
                        <select class="form-control" name="status" id="status" required>
                          <option value="">---Select Status---</option>

                          <option <?php if(gw_num($status) == 1) { echo "selected"; } ?> value="1">Active</option>
                          <option <?php if(gw_num($status) == 2) { echo "selected"; } ?> value="2">Deactive</option>
                        </select>         
                      </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_srt_pln_submit_but btn btn-success">Save</button>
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
    $('body').on('change', '#to_date', function(event){
        if($(this).val() && $(this).val() < $('#from_date').val()) {
            alert('To Date Greater than of From Date');
            $(this).val($('#from_date').val());
        }
    });

    $('body').on('change', '#unit_profile_id', function(event){
        var profile_id = $('#unit_profile_id').val();
           
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
          
            data: {profile_id:profile_id, type:'get_rate_plans'},
            success: function(data){
                $('#rate_plan_id').html(data);
            }        
        });
    });

    if($('#unit_profile_id').val()) {
        var profile_id = $('#unit_profile_id').val();
        var rate_plan = $('.gj_hdn_rate_plan_id').val();
           
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
          
            data: {profile_id:profile_id, rate_plan:rate_plan, type:'get_rate_plans'},
            success: function(data){
                $('#rate_plan_id').html(data);
            }        
        }); 
    }
</script>


<?php include('../footer.php'); ?>
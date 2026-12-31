<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit'",$link);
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
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_unit_list.php');
$delinfo = 'none';
$addinfo = 'none';
$srh_complex = '';
$srh_section = '';
$msg = "";

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['add_unit_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_unit_successfully'];
}

if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
  $srh_complex = $_GET['srh_complex'];
}else{
    if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
        if(!empty($_SESSION['building_id'])){
            $srh_complex = $_SESSION['building_id'];
        }else{
            $srh_complex = $_SESSION['building_id'];
        }
    }
}

if(isset($_GET['srh_section']) && $_GET['srh_section']){
  $srh_section = $_GET['srh_section'];
}

$form_url = WEB_URL . "unit/unit_status_history.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Unit Status History</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_unit_information_breadcam'];?></li>
    <li class="active">Unit Status History</li>
  </ol>
  <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip" href="

        javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>unit/addunit.php" data-original-title="<?php echo $_data['add_unit'];?>"><i class="fa fa-plus"></i></a> --> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> 
      </div>
</section>
<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-xs-12">
      <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?>!</h4>
          <?php echo $_data['delete_unit_information'];?>
      </div>
      <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i><?php echo $_data['success'];?> !</h4>
        <?php echo $msg; ?> 
      </div>
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title">Unit Status History</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <!-- <div class="gj_filt_unit">
            <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
              <select id="buildingselect" name="srh_complex" class="gj_srh_complex" required="required">
                  <option value="">Select Complex</option>
                    <?php
                    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                      while($buildrow = mysql_fetch_array($buildings)){ ?>
                      <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                    <?php
                      }
                      ?>
              </select>

              <select id="floorselect" name="srh_section" class="srh_section">
                <option value="">Select Section</option>
              </select>

              <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
            </form>
          </div> -->

          <table class="table sakotable table-bordered table-striped dt-responsive">
            <thead>
              <tr>
                <th>SL No</th>
                <th>Contract No</th>
                <th>Renter Profile</th>
                <th>Owner Profile</th>
                <th>From Date</th>
                <th>To Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $unit_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
              $result = mysql_query("
                SELECT
                  c.contract_id, c.contreact_ref_no, c.contract_current_o_or_r_type,
                  c.contract_current_renter_or_owner, c.contract_checkin, c.contract_check_out,
                  c.contract_status, c.c_status, c.contract_created_date,
                  renter.r_full_name AS renter_profile,
                  contract_owner.o_name AS contract_owner_profile,
                  unit_owner.o_name AS unit_owner_profile
                FROM tbl_contract c
                LEFT JOIN tbl_add_rent renter
                  ON c.contract_current_o_or_r_type = '4'
                  AND renter.rid = c.contract_current_renter_or_owner
                LEFT JOIN tbl_add_owner contract_owner
                  ON c.contract_current_o_or_r_type = '2'
                  AND contract_owner.ownid = c.contract_current_renter_or_owner
                LEFT JOIN tbl_add_unit u
                  ON u.uid = c.contract_entity_id
                LEFT JOIN tbl_add_owner unit_owner
                  ON unit_owner.ownid = u.unit_owner_id
                WHERE c.contract_entity_id = " . $unit_id . "
                ORDER BY c.contract_checkin DESC, c.contract_created_date DESC, c.contract_id DESC
              ", $link);

              $serial_no = 1;
              while($row = mysql_fetch_array($result)){
                $status = $row['contract_status'] == '1' ? 'Active' : ($row['c_status'] !== '' ? $row['c_status'] : 'Inactive');
                $owner_profile = $row['contract_owner_profile'] !== '' ? $row['contract_owner_profile'] : $row['unit_owner_profile'];
              ?>
                <tr>
                  <td><?php echo $serial_no++; ?></td>
                  <td><?php echo $row['contreact_ref_no']; ?></td>
                  <td><?php echo $row['renter_profile'] !== '' ? $row['renter_profile'] : '-'; ?></td>
                  <td><?php echo $owner_profile !== '' ? $owner_profile : '-'; ?></td>
                  <td><?php echo $row['contract_checkin'] ? gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])) : '-'; ?></td>
                  <td><?php echo $row['contract_check_out'] ? gw_date('d-m-Y', gw_strtotime($row['contract_check_out'])) : '-'; ?></td>
                  <td><?php echo $status; ?></td>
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
  
  $( document ).ready(function() {
    setTimeout(function() {
      $("#me").hide(700);
      $("#you").hide(700);
    }, 7000);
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
  });
</script>
<?php include('../footer.php'); ?>

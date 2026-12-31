<?php require_once __DIR__ . '/../../php_compat.php'; include('../header.php');
include_once get_lang_path('lang_unit_list.php');

$srh_complex = '';
$srh_section = '';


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

$form_url = EPMS_URL . "unit/unit_status_history.php";
?>
<!-- Content Header (Page header) -->

<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-xs-12">

      
      <div class="box box-info">
          <h3 class="box-title">Unit Status History</h3>
        <!-- /.box-header -->
        <div class="box-body">
          <!-- <div class="gj_filt_unit">
            <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
              <select id="buildingselect" name="srh_complex" class="gj_srh_complex" required="required">
                  <option value="">Select Complex</option>
                    <?php
                    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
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
                <th>From Date</th>
                <th>To Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $branchids=$_SESSION['objLogin']['branch_id'];
              $usercondition ='';
              if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){

                $usercondition = " AND tbl_building_floor.branch_id IN ( ".$branchids." )";
              } 
              
               $srh_qry = '';
               if($srh_complex) {
                $srh_qry = " AND u.building_id='".$srh_complex."'";
               } 

               if($srh_section) {
                $idgetcondition = " AND u.building_floor_id=".$srh_section."";
               } else {
                if(isset($_GET['id'])) {
                  $idgetcondition = " AND u.building_floor_id=".$_GET['id']."";
                 }else{
                    $idgetcondition = "";

                 }
               }

              
                $result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.ush_id IS NOT NULL AND unit_status_history.unit_id=".$_GET['id'],$link);
                // echo "Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL".$idgetcondition.$srh_qry. " order by u.uid ASC";die();

              while($row = mysql_fetch_array($result)){?>
                <tr>
                  <td><?php echo gw_date('d-m-Y', gw_strtotime($row['from_date'])); ?></td>
                  <td><?php echo gw_date('d-m-Y', gw_strtotime($row['to_date'])); ?></td>
                  <td><?php if($row['unit_status']=="1"){echo "Active";} else if($row['unit_status']=="2"){echo "OOO";}else{echo "Deactive";} ?></td>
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
      url: '<?php echo EPMS_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
    });
  });
</script>
<?php include('../footer.php'); ?>
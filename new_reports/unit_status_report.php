<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

      $session = $_SESSION['objLogin'];
      $user_id = $session['user_id'];
      $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
      $role_qu = mysql_fetch_array($role_query);


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Status Report'",$link);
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

$v_date =  "";
$month_id = "";
$xyear = "";
$button_text=$_data['submit'];

if(isset($_GET['issue_date'])){
  $v_date = $_GET['issue_date'];
}
if(isset($_GET['mid'])){
  $month_id = $_GET['mid'];
}
if(isset($_GET['xyear'])){
  $xyear = $_GET['xyear'];
}

$form_url = WEB_URL . "new_reports/unit_status_report.php";
?>
<style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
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

    .sr_head_item{
      margin-top: 50px;
    }
    </style>
<section class="content-header">
  <h1 style="margin-left:40px;">Unit Status Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/unit_status_report.php">Report</a></li>
    <li class="active">Unit Status Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>reports.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Unit Status Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/unit_status_report.php">Unit Status Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['srh_date']) && $_GET['srh_date']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['srh_date'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
              }

              if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==1){
                echo '<li class="active">Available</li>';                
              } else if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==2){
                echo '<li class="active">Tenanted</li>';                
              } else if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==3){
                echo '<li class="active">OOO-</li>';                
              } else if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==4){
                echo '<li class="active">Reserved</li>';                
              } else if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==5){
                echo '<li class="active">In House</li>';                
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" >
        <div  class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            
            <div class="row bripdwn"> 
            
            
            <div class="col-lg-4">
                
                 <div class="table-form-inp">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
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
                
            </div>
            
            
            
            <div class="col-lg-4">
                
                <div class="table-form-inp">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>
                
            </div>
            
            
            
            

            <div class="col-lg-4">
              <div class="table-form-inp">
                <label for="unitselect">Unit Profile :</label>
                <select id="srh_unit_profile" name="srh_unit_profile" class="gj_srh_unit_profile form-control">
                    <option value="">All</option>
                    <option value="">Select Unit Profile</option>
                      <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                      while($u_p_row = mysql_fetch_array($un_pf)){ 
                        if(isset($_GET['srh_unit_profile']) && gw_eq($_GET['srh_unit_profile'],$u_p_row['unit_profile_id'])){ ?>
                          <option selected value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                        <?php } else { ?>
                          <option value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                        <?php } ?>
                      <?php } ?>
                </select>
              </div>
            </div>
            <div class="col-lg-12" style="margin-top:10px;">
                
                 <div class="table-form-inp">
            <label for="unit_status">Status :</label>
            <div class="unit_status form-control" style=" display:flex; justify-content:center; align-items:center; gap:15px; flex-wrap:wrap;">
              <span ><input type="radio" <?php if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==1){ echo "checked"; } ?> name="unit_status" class="gj_unit_status" value="1"> Available</span>
              <span ><input type="radio" <?php if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==2){ echo "checked"; } ?> name="unit_status" class="gj_unit_status" value="2"> Tenanted</span>
              <span ><input type="radio" <?php if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==3){ echo "checked"; } ?> name="unit_status" class="gj_unit_status" value="3"> OOO-</span>
              <span ><input type="radio" <?php if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==4){ echo "checked"; } ?> name="unit_status" class="gj_unit_status" value="4"> Reserved</span>
              <span ><input type="radio" <?php if(isset($_GET['unit_status']) && gw_num($_GET['unit_status'])==5){ echo "checked"; } ?> name="unit_status" class="gj_unit_status" value="5"> In House</span>
            </div>
          </div>
                
            </div>
            
            
            </div>
            
         
          
          

         

          <!-- <div class="form-group">
            <label for="unit_status">Status :</label>
            <div class="unit_res_status form-control">
              <span><input type="checkbox" <?php if(isset($_GET['unit_res_status']) && gw_num($_GET['unit_res_status'])==1){ echo "checked"; } ?> name="unit_res_status" class="gj_unit_res_status" value="1"> Reserved</span>
            </div>
          </div> -->


          <?php include __DIR__ . '/type_filter_field.php'; ?>
          <div class="dash-inp-bx fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

  </div>
  <div class="col-md-12">
      
    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $hs_unt_resr_qry='';
        $hs_unt_pfl_qry='';
        $hs_type_qry='';

        if(isset($_GET['srh_type']) && $_GET['srh_type'] === 'sales'){
          $hs_type_qry = " AND EXISTS (SELECT 1 FROM tbl_booking_types report_booking_type WHERE report_booking_type.unit_id = tbl_add_unit.uid AND report_booking_type.booking_type IN ('sale','deal'))";
        } elseif(isset($_GET['srh_type']) && $_GET['srh_type'] === 'rental'){
          $hs_type_qry = " AND EXISTS (SELECT 1 FROM tbl_booking_types report_booking_type WHERE report_booking_type.unit_id = tbl_add_unit.uid AND report_booking_type.booking_type IN ('rental','rent','rent_hotel'))";
        } elseif(isset($_GET['srh_type']) && $_GET['srh_type'] === 'hotel'){ // Hotel had no condition and showed everything (2026-12-25)
          $hs_type_qry = " AND EXISTS (SELECT 1 FROM tbl_booking_types report_booking_type WHERE report_booking_type.unit_id = tbl_add_unit.uid AND report_booking_type.booking_type IN ('hotel','rent_hotel'))";
        }

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".(int)$_GET['srh_complex']."'";
        }else{
            if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
                if(!empty($_SESSION['building_id'])){
                    $hs_clx_qry = " AND tbl_add_building_info.bldid=".$_SESSION['building_id'];
                }else{
                    $hs_clx_qry = (int)$_SESSION['login_type'] == 1 ? " AND (" . get_complex_query('tbl_add_building_info') . ")" : " AND tbl_add_building_info.bldid=0"; // developers see all their complexes when none is chosen (2026-12-25)
                }
            }
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['unit_status']) && $_GET['unit_status']){
          $hs_unt_qry=" AND tbl_add_unit.availability_status='".$_GET['unit_status']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        /*if(isset($_GET['unit_res_status']) && $_GET['unit_res_status']){
          $hs_unt_resr_qry=" AND tbl_checklist_history.history_status='reserved'";
        }*/
        
        $user = '';
        if(gw_num($role_qu['asigned_role_id']) == 15){
        $user = " AND tbl_add_unit.user_id= '".$role_qu['user_id']."'";    
        } 
        
        if(gw_num($role_qu['role_id']) == 15){
         $user = " AND tbl_add_unit.user_id= '".$user_id."'";
         }
        
        
        $result = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.history_unit = tbl_add_unit.uid WHERE tbl_add_unit.uid IS NOT NULL".$user.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_unt_pfl_qry.$hs_type_qry);
      ?>

      <div  class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Status</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; ?>
              <?php while($row = mysql_fetch_array($result)){ ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td>

                      <td>
                        <?php 
                          if($row['availability_status'] == "1") {
                            echo "Available"; 
                          } else if($row['availability_status'] == "2") {
                            echo "Tenanted"; 
                          } else if($row['availability_status'] == "3") {
                            echo "OOO-"; 
                          } else if($row['availability_status'] == "4") {
                            echo "Reserved"; 
                          } else if($row['availability_status'] == "5") {
                            echo "In House"; 
                          }
                        ?>                              
                      </td>
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
              <?php } ?>
          </tbody>
      </table>
      </div>
      <?php if($hs_date_qry || $hs_clx_qry || $hs_flr_qry || $hs_unt_qry || $hs_unt_resr_qry) { ?>
      <?php } ?>
      
  </div>
</div>  
<!-- /.row -->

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

    /*$('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });*/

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

  var ttttt = "";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  var d = gwNow(),
    month = '' + (d.getMonth() + 1),
    day = '' + d.getDate(),
    year = d.getFullYear();

  if (month.length < 2) {
      month = '0' + month;
  }

  if (day.length < 2) { 
      day = '0' + day;
  }

  var n_date = day+month+year;
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_unit_status_report";

  $('.sakotable_x_gj').DataTable( {
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'csv',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'print',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'pdf',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        }
      ],
      aaSorting: [[0, 'asc']],
      select: true
  } );
</script>

<?php include('../footer.php'); ?>

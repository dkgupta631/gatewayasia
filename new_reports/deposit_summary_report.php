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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Deposit Summary Report'",$link);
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

$inv_pm = [];
$pay_med='<option value=""> Select Payment Method</option>';
$con_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
while($con_pm_row = mysql_fetch_array($con_pm_result)){
  $pay_med.='<option value="'.$con_pm_row['mode_name'].'"> '.$con_pm_row['mode_name'].' </option>';
  $inv_pm[] = $con_pm_row['mode_name'];
}

$form_url = WEB_URL . "new_reports/deposit_summary_report.php";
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
  <h1 style="margin-left:40px;">Deposit Summary Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>report/deposit_summary_report.php">Report</a></li>
    <li class="active">Deposit Summary Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>reports.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info" style="margin-bottom:0;">
      <div class="box-header">
        <h3 class="box-title">Deposit Summary Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>report/deposit_summary_report.php">Deposit Summary Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }
              
              if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry'] && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_sdate_qry'])).' - '.gw_date('d-m-Y', gw_strtotime($_GET['hs_edate_qry'])).'</li>';
              } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_sdate_qry'])).'</li>';                
              } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_edate_qry'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
                // $_GET['hs_sdate_qry'] = date('Y-m-d');
              }

              if(isset($_GET) && $_GET) {} else {
                $_GET['hs_sdate_qry'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" >
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            
            <div class="row">
                <div class='col-lg-4'>
                    <div class="table-form-inp">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control" style=" box-shadow:none;">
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
                <div class='col-lg-4'>
                    <div class="table-form-inp">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control" style="box-shadow:none;">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>
                </div>
                <div class='col-lg-4'>
                    <div class="table-form-inp">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control" style=" box-shadow:none;">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>
                </div>
            </div>
            <div class="row  " style="margin-top:15px;">
                <div class='col-lg-4'>
                    <div class="table-form-inp">
            <label for="unitselect">Unit Profile :</label>
            <select id="srh_unit_profile" name="srh_unit_profile" class="gj_srh_unit_profile form-control" style=" box-shadow:none;">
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
                <div class='col-lg-4'>
                     <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
          <div class="table-form-inp">
            <label for="gj_srh_pm">Payment Method :</label>
            <select id="gj_srh_pm" name="srh_pm" class="gj_srh_pm form-control" style=" box-shadow:none;">
              <option value="">Select Payment Method</option>
              <option value="">All</option>
              <?php 
                foreach ($inv_pm as $pkey => $pvalue) {
                  if(isset($_GET['srh_pm']) && gw_eq($_GET['srh_pm'],$pvalue)){
                    echo '<option selected value="'.$pvalue.'">'.$pvalue.'</option>';
                  } else {
                    echo '<option value="'.$pvalue.'">'.$pvalue.'</option>';
                  }
                }
              ?>
            </select>
          </div>
                </div>
                <div class='col-lg-4'>
                    <div class="table-form-inp">
            <label for="hs_sdate_qry">Date :</label>
            <input type="date" name="hs_sdate_qry" id="hs_sdate_qry" value="<?php if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){ echo $_GET['hs_sdate_qry']; } ?>" class="gj_srh_sdate form-control" style=" box-shadow:none;">
          </div>
                </div>
            </div>
            
          
          

          <div class="dash-inp-bx fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_sts_qry='';
        $hs_unt_qry='';
        $hs_phn_qry='';
        $hs_sdate_qry='';
        $hs_edate_qry='';
        $hs_pm_qry='';
        $hs_unt_pfl_qry='';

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

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        if(isset($_GET['srh_pm']) && $_GET['srh_pm']){
          $hs_pm_qry=" AND a.deposit_pay_method='".$_GET['srh_pm']."'";
        }

        if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
          $s_date = gw_date("Y-m-d", gw_strtotime($_GET['hs_sdate_qry']));
          $hs_sdate_qry=" AND a.deposit_date <='".$s_date."' AND a.deposit_date >='".$s_date."'";
        }

        $tot_val = 0;
        $res_arr = [];

        $user = '';
        
        if(gw_num($role_qu['role_id']) == 15){
        $user = " AND a.user_id= '".$user_id."'";
        }
        
        if(gw_num($role_qu['asigned_role_id']) == 15){
        $user = " AND a.user_id= '".$role_qu['user_id']."'";    
        } 
        $result = mysql_query("SELECT a.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM deposit_history as a LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.contract_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.deposit_id IS NOT NULL".$user.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_pm_qry.$hs_unt_pfl_qry);

        while($row_qry = mysql_fetch_array($result)){ 
          if(gw_num($row['deposit_action']) == 1) {
            $tot_val = gw_num($tot_val) + gw_num($row_qry['depodit_amount']);
          } else {
            $tot_val = gw_num($tot_val) - gw_num($row_qry['depodit_amount']);
          }

          // echo $row_qry['invoice_date'].'---'.$row_qry['invoice_due_date'];
          $keyy = $row_qry['deposit_pay_method'];
          $res_arr[$keyy][] = $row_qry; 
          if(isset($res_arr[$keyy]['amount_val'])) {
              if(gw_num($row['deposit_action']) == 1) {
                $res_arr[$keyy]['amount_val'] = gw_num($res_arr[$keyy]['amount_val']) + gw_num($row_qry['depodit_amount']);
              } else {
                $res_arr[$keyy]['amount_val'] = gw_num($res_arr[$keyy]['amount_val']) - gw_num($row_qry['depodit_amount']);
              }
          } else {
              if(gw_num($row['deposit_action']) == 1) {
                $res_arr[$keyy]['amount_val'] = $row_qry['depodit_amount'];
              } else {
                $res_arr[$keyy]['amount_val'] = -gw_num($row_qry['depodit_amount']);
              }
          }
        }
      ?>

      <div class="gj_rep_tot_div text-center">
        <span class="gj_tot_col_amt label label-primary " style="font-size:16px; padding:5px;">Net Total : <b>$ <?php echo gw_round($tot_val, 2); ?></b></span>
      </div>

    <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; margin-top:10px;  ">
          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Payment Method</th>
                <th>Date</th>
                <th align="right">Amount</th>
                <th>No.of Receipts</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; 
              if(isset($res_arr) && gw_count($res_arr) != 0) {
                foreach($res_arr as $rsk => $rsv){  ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $rsk; ?></td>
                      <td>
                        <?php 
                          if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']) {
                            echo gw_date('d-m-Y', gw_strtotime($_GET['hs_sdate_qry'])); 
                          } else {
                            echo gw_date('d-m-Y'); 
                          }
                        ?>                            
                      </td>
                      <td align="right"> <?php echo gw_number_format((float)$rsv['amount_val'], 2, '.', ''); ?></td>

                      <td><?php echo gw_count($rsv) - 1; ?></td>
                  </tr>
                  <?php $i = gw_num($i)+1; ?>
                <?php } 
              } ?>
          </tbody>
      </table>
    </div>
      <?php if($hs_clx_qry || $hs_flr_qry || $hs_sts_qry || $hs_date_qry || $hs_unt_qry || $hs_phn_qry || $hs_edate_qry || $hs_sdate_qry || $hs_pm_qry) { ?>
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

    $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });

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

  var ttttt = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";
  var bot_msg = "";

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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_deposit_summary_report";

  if($('.gj_tot_col_amt').text()) {
    // ttttt+='</br>'+$('.gj_tot_col_amt').text();
    bot_msg=$('.gj_tot_col_amt').text();
  }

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

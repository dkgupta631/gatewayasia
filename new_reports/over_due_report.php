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


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Over Due Report'",$link);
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

$form_url = WEB_URL . "new_reports/over_due_report.php";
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
  <h1 style="margin-left:40px;">Over Due Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/over_due_report.php">Report</a></li>
    <li class="active">Over Due Report</li>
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
        <h3 class="box-title">Over Due Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/over_due_report.php">Over Due Report</a></li>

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
                // $_GET['srh_date'] = date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            <div class="row">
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
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>
                </div>
            </div>
            <div class="row" style="margin-top:10px;">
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
                <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="gj_srh_status">Status :</label>
            <select id="gj_srh_status" name="srh_status" class="gj_srh_status form-control">
              <option value="">Select Status</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==1){ echo "selected"; } ?> value="1">Unpaid</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==3){ echo "selected"; } ?> value="3">Partial</option>
            </select>
          </div>
                </div>
                <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="gj_srh_date">Customer Phone Number :</label>
            <input type="text" id="gj_srh_ph_no" name="srh_ph_no" value="<?php if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){ echo $_GET['srh_ph_no']; } ?>" class="gj_srh_ph_no form-control">
          </div>
                </div>
                
            </div>
          
          
         

          

          

          

          <!-- <div class="form-group">
            <label for="gj_srh_date">Date :</label>
            <input type="date" id="gj_srh_date" name="srh_date" value="<?php if(isset($_GET['srh_date']) && $_GET['srh_date']){ echo $_GET['srh_date']; } ?>" class="gj_srh_date form-control">
          </div> -->

          

          <div class="dash-inp-bx fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn ouis ppp"/>
          </div> 
        </div>
        <!-- <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/> -->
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

        if(isset($_GET['srh_status']) && $_GET['srh_status']){
          $hs_sts_qry=" AND invoice.status='".$_GET['srh_status']."'";
        }

        /*if(isset($_GET['srh_date']) && $_GET['srh_date']){
          $hs_date_qry=" AND invoice.invoice_date<='".$_GET['srh_date']."'";
        }*/

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){
          $hs_phn_qry=" AND tbl_call_checklist.checklist_contact_no LIKE '%".$_GET['srh_ph_no']."%'";
        }
        $result_qry = mysql_query("SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', [1,3]) . ")".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_unt_pfl_qry);

        $tot_val = 0;
        while($row_qry = mysql_fetch_array($result_qry)){ 
          $tot_val = gw_num($tot_val) + gw_num($row_qry['invoice_net_total']);
        }
      ?>


      <h4 class="gj_tot_detal text-right" style="margin-right:25px;">Net Total : <b>$ <?php echo gw_round($tot_val, 2); ?></b></h4>

      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Invoice No</th>
                <th>Invoice Date</th>
                <th>Due Date</th>
                <th>Over Due Duration</th>
                <th>Duration Gap</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Customer Name</th>
                <th>Customer No</th>
                <th>Status</th>
                <th align="right">Over Due Amount</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; 
                $tot = 0;
                
                $user = '';
                if(gw_num($role_qu['asigned_role_id']) == 15){
                $user = " AND invoice.user_id= '".$role_qu['user_id']."'";    
                } 
                
                if(gw_num($role_qu['role_id']) == 15){
                $user = " AND invoice.user_id= '".$user_id."'";
                }
                
                $result = mysql_query("SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', [1,3]) . ")".$user.$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_unt_pfl_qry);
              ?>
              <?php while($row = mysql_fetch_array($result)){ 
                $tot = gw_num($tot) + gw_num($row['invoice_net_total']);
                ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['invoice_no']; ?></td>
                      <td><?php echo gw_date('d-m-Y', gw_strtotime($row['invoice_date'])); ?></td>
                      <td><?php echo gw_date('d-m-Y', gw_strtotime($row['invoice_due_date'])); ?></td>

                      <td>
                        <?php  
                          $now = time();
                          $dde = 0;
                          if(isset($row['invoice_due_date']) && $row['invoice_due_date']) {
                            $exp = gw_strtotime($row['invoice_due_date']);
                            $datediff = gw_num($now) - gw_num($exp);
                            $dde = gw_round(gw_div($datediff , (60 * 60 * 24)));
                            if(gw_num($dde) > 0) {
                              echo $dde."Day(s)";
                            } else {
                              echo "-----";
                            }
                          }  else {
                            echo "-----";
                          } 
                        ?>
                      </td>

                      <td>
                        <?php  
                          if(gw_num($dde) <= 30) {
                            echo "<span class='gj_exp_gap  label label-success'>< = 30</span>";
                          } else if(gw_num($dde) <= 60) {
                            echo "<span class='gj_exp_gap  label label-warning'>< = 60</span>";
                          } else if(gw_num($dde) <= 120) {
                            echo "<span class='gj_exp_gap  label label-danger'>< = 120</span>";
                          } else {
                            echo "<span class='gj_exp_gap  label label-primary'>> 120</span>";
                          }
                        ?>
                      </td>

                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td>
                      <td><?php echo $row['invoice_customer_name']; ?></td>
                      <td><?php echo $row['invoice_customer_contact']; ?></td>

                      <td>
                        <?php 
                          if($row['status'] == "1") {
                            echo '<span class="gj_usr_as_label label label-danger">Unpaid</span>'; 
                          } else if($row['status'] == "2") {
                            echo '<span class="gj_usr_as_label label label-success">Paid</span>';
                          } else if($row['status'] == "3") {
                            echo '<span class="gj_usr_as_label label label-primary">Partial</span>'; 
                          } else if($row['status'] == "4") {
                            echo '<span class="gj_usr_as_label label label-warning">Bad Dept</span>'; 
                          } else if($row['status'] == "5") {
                            echo '<span class="gj_usr_as_label label label-danger">Void</span>'; 
                          }
                        ?>                              
                      </td>

                      <td align="right"><?php echo gw_number_format((float)$row['invoice_net_total'], 2, '.', ''); ?></td>
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
              <?php } ?>
          </tbody>
      </table>
      </div>
      <?php if($hs_clx_qry || $hs_flr_qry || $hs_sts_qry || $hs_date_qry || $hs_unt_qry || $hs_phn_qry) { ?>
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

  var ttttt = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> \n\n";
  var bot_msg = "";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });

  if($('.gj_tot_detal').text()) {
    // ttttt+='</br>'+$('.gj_tot_detal').text();
    bot_msg=$('.gj_tot_detal').text();
  }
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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_over_due_report";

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

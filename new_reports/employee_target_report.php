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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Target Report'",$link);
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

$form_url = WEB_URL . "new_reports/employee_target_report.php";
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
      .dataTables_wrapper .dataTables_paginate .paginate_button.current{
      background:transparent;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5em 0.7em;
}
  button.dt-button{
      background:#b23939;
  }
  div.dataTables_filter label{
      margin-bottom:20px;
  }
   
    </style>
<section class="content-header">
  <h1 style="margin-left:40px;">Employee Target Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/employee_target_report.php">Report</a></li>
    <li class="active">Employee Target Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>reports.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content  dt-none">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info" style="float:unset;">
      <div class="box-header">
        <h3 class="box-title">Employee Target Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/employee_target_report.php">Employee Target Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['srh_employee']) && $_GET['srh_employee']){
                $emp_rs = mysql_query("SELECT * FROM tbl_add_employee WHERE eid=".$_GET['srh_employee'],$link);
                if($emp_rows = mysql_fetch_array($emp_rs)){
                  echo '<li class="active">'.$emp_rows['e_name'].'</li>';
                }
              }

              if(isset($_GET['srh_agent']) && $_GET['srh_agent']){
                $ant_rs = mysql_query("SELECT * FROM tbl_add_agency WHERE fid=".$_GET['srh_agent'],$link);
                if($agt = mysql_fetch_array($ant_rs)){
                  echo '<li class="active">'.$agt['floor_no'].'</li>';
                }
              }

              if(isset($_GET['srh_status']) && $_GET['srh_status']){
                echo '<li class="active">'.$_GET['srh_status'].'</li>';                
              }

              if(isset($_GET['srh_date']) && $_GET['srh_date']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['srh_date'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" >
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            <div class="row">
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="gj_srh_employee">Sales Person :</label>
            <select name="srh_employee" id="gj_srh_employee" class="gj_srh_employee form-control">
              <option value="">--Choose Sales Person--</option>
              <?php 
              $e_rs = mysql_query("SELECT * FROM tbl_add_employee order by e_name ASC",$link);
              while($e_rows = mysql_fetch_array($e_rs)){?>
                <option <?php if(isset($_GET['srh_employee']) && gw_eq($_GET['srh_employee'],$e_rows['eid'])){ echo "selected"; } ?> value="<?php echo $e_rows['eid'];?>"><?php echo $e_rows['e_name'];?></option>
              <?php } ?>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="gj_srh_agent">Agent :</label>
            <select name="srh_agent" id="gj_srh_agent" class="gj_srh_agent form-control">
              <option value="">--Choose Agent--</option>
              <?php 
              $rs = mysql_query("SELECT * FROM tbl_add_agency order by fid ASC",$link);
              while($rows = mysql_fetch_array($rs)){?>
                <option <?php if(isset($_GET['srh_agent']) && gw_eq($_GET['srh_agent'],$rows['fid'])){ echo "selected"; } ?> value="<?php echo $rows['fid'];?>"><?php echo $rows['floor_no'];?></option>
              <?php } ?>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="gj_srh_status">Status :</label>
            <select id="gj_srh_status" name="srh_status" class="gj_srh_status form-control">
              <option value=""> Select Status </option>
              <option <?php if(isset($_GET['srh_status']) && $_GET['srh_status']=='active'){ echo "selected"; } ?> value="active"> Active </option>
              <option <?php if(isset($_GET['srh_status']) && $_GET['srh_status']=='close'){ echo "selected"; } ?> value="close"> Close </option>              
              <option <?php if(isset($_GET['srh_status']) && $_GET['srh_status']=='suspended'){ echo "selected"; } ?> value="suspended"> Suspended </option>
              <option <?php if(isset($_GET['srh_status']) && $_GET['srh_status']=='confirmed'){ echo "selected"; } ?> value="confirmed"> Confirmed </option>
              <option <?php if(isset($_GET['srh_status']) && $_GET['srh_status']=='dropped'){ echo "selected"; } ?> value="dropped"> Dropped </option>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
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
        $hs_emp_qry='';
        $hs_agn_qry='';
        $hs_sts_qry='';
        $hs_unt_pfl_qry='';

        if(isset($_GET['srh_employee']) && $_GET['srh_employee']){
          $hs_emp_qry=" AND tbl_add_employee.eid='".$_GET['srh_employee']."'";
        }

        if(isset($_GET['srh_agent']) && $_GET['srh_agent']){
          $hs_agn_qry=" AND tbl_add_agency.fid='".$_GET['srh_agent']."'";
        }

        if(isset($_GET['srh_status']) && $_GET['srh_status']){
          $hs_sts_qry=" AND tbl_checklist_history.history_status='".$_GET['srh_status']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }
        
        $user = '';
        
        if(gw_num($role_qu['role_id']) == 15){
        $user = " AND tbl_checklist_history.user_id= '".$user_id."'";
        }
        
        if(gw_num($role_qu['asigned_role_id']) == 15){
        $user = " AND tbl_checklist_history.user_id= '".$role_qu['user_id']."'";    
        } 
        $result = mysql_query("SELECT tbl_call_checklist.*,tbl_checklist_history.checlist_his_id, tbl_checklist_history.checklist_lead_id as checklist_lead_id, tbl_checklist_history.history_date as history_date, tbl_checklist_history.history_status as history_status, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_agency ON tbl_add_agency.fid=tbl_call_checklist.agency LEFT JOIN tbl_add_employee ON tbl_add_employee.eid=tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_checklist_history.checlist_his_id IS NOT NULL".$user.$hs_emp_qry.$hs_agn_qry.$hs_sts_qry.$hs_unt_pfl_qry);
        
        ?>

    <div class="box-body bdr-0 input-main bdr-table  " style="border-radius:10px !important;  margin-top:15px; ">
          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive " style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Lead ID</th>
                <th>Date</th>
                <th>Customer Name</th>
                <th>Customer Contact No</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Status</th>
                <th>Contract ID</th>
                <th align="right">Amount</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; ?>
              <?php while($row = mysql_fetch_array($result)){ 
                $contract_id = "-----";
                $amount = "-----";
                if($row['history_status'] == "confirmed") {
                  $selectcon=mysql_query("SELECT * FROM tbl_contract where contract_booking_id='".$row['checlist_his_id']."'",$link); 
                  $row_con = mysql_fetch_array($selectcon);
                  if($row_con) {
                    $contract_id = $row_con['contreact_ref_no'];

                    $amount = 0;
                    $selectpayment=mysql_query("SELECT a.*,b.* FROM tbl_bill_details a LEFT JOIN tbl_bills b ON b.bill_id=a.bill_id where b.conract_id='".$row_con['contract_id']."' AND a.bill_detail_type='payments'",$link); 

                    while($paymentlist = mysql_fetch_array($selectpayment)){
                      $amount = gw_num($amount) + gw_num($paymentlist['total_amount']);
                    }

                    $amount = gw_number_format((float)$amount, 2, '.', '');
                  }
                }
                ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['checklist_lead_id']; ?></td>
                      <td><?php echo gw_date('d-m-Y', gw_strtotime($row['history_date'])); ?></td>
                      <td><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>
                      <td><?php echo $row['checklist_contact_no']; ?></td>
                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td>
                      <td><?php echo $row['history_status']; ?></td>
                      <td><?php echo $contract_id; ?></td>
                      <td align="right"><?php echo $amount; ?></td>
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
              <?php } ?>
          </tbody>
      </table>
    </div>
      <?php if($hs_emp_qry || $hs_agn_qry || $hs_sts_qry) { ?>
      <?php } ?>
  </div>
</div>  
<!-- /.row -->

<script type="text/javascript">
  $(document).ready(function(){
    /*$('body').on('change', '#srh_complex', function(){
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
    }*/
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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_employee_target_report";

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

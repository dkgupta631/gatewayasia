<?php require_once __DIR__ . '/php_compat.php';
include('header.php');
//include('customfunctions.php');
/*echo "<pre>";
print_r($_SESSION);
die();*/
error_reporting(0);

if(gw_num($_SESSION['login_type']) == 15){
   include('footer.php');
   //die(); 
}else{

/*if($_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '2' ){
  header("Location: " . WEB_URL . "o_dashboard.php");
  die();
}elseif($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '5'|| $_SESSION['login_type'] == '6'|| $_SESSION['login_type'] == '7'|| $_SESSION['login_type'] == '8'|| $_SESSION['login_type'] == '10'|| $_SESSION['login_type'] == '9'){*/


/*if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}*/
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_admin_dashboard.php');
/*count all sector for dashboard*/


$addinfo_accs = 'none';

if(isset($_GET['ad']) && $_GET['ad'] == 'acd'){
  $addinfo_accs = 'block';
  $msg = "Access Denied";
}

$form_url='';
?>
<!-- Content Header (Page header) -->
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
 





<?php

  $complexes = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info WHERE tbl_add_building_info.bldid IS NOT NULL and $_g_cmplx_qry");
  $maxprices=0;
  $minprices=1;
  while($buildings=mysql_fetch_object($complexes)){
      //$minprices=$buildings->unitsaleprice;

      $saleminamount=$buildings->unitsaleprice;
      $salemaxamount=$buildings->unitrentprice;
      $rentminamount=$buildings->unitsale_max;
      $rentmaxamount=$buildings->unitrent_max;
      if(gw_rel($saleminamount, '<', $minprices)){
          $minprices = $saleminamount;
      }
      if(gw_rel($rentminamount, '<', $minprices)){
        $minprices = $rentminamount;
      }
      if(gw_rel($salemaxamount, '>', $maxprices)){
          $maxprices = $salemaxamount;
      }
      if(gw_rel($rentmaxamount, '>', $maxprices)){
        $maxprices = $rentmaxamount;
      }

 }

 
?>
<section class="top-buffer">
<ul class="nav nav-tabs customclsassfornav">
    <li class="active"><a data-toggle="tab" href="#complex">Complex</a></li>
    <!-- <li><a data-toggle="tab" href="#employee">Employee</a></li> -->
    <!-- <li><a data-toggle="tab" href="#Status">Status</a></li> -->
    <li id="Status_View_id"><a data-toggle="tab" href="#Status_View">Status View</a></li>
    <li id="Stay_View_id"><a data-toggle="tab" href="#Stay_View">Stay View</a></li>
    <li id="Occupancy_View_id"><a data-toggle="tab" href="#Occupancy_View">Occupancy View</a></li>
   <!-- <li id="advertisements"><a href="<?php echo WEB_URL?>cms/advertisements.php">Advertisements</a></li>-->
</ul>


<div class="tab-content"> 

  <!--- Complex ---- tab--->
  <div id="complex" class="tab-pane fade in active">
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i><?php echo $_data['bookingsucess'];?>!</h4>
          <?php //echo $msg; ?> </div>

        <div class="alert alert-danger alert-dismissable" style="display:<?php echo $addinfo_accs; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i> <?php echo $msg; ?> !</h4> 
      </div>
      
      <section class="content witoutheight headcom sr_head_item">
        <form  method="post" id="searchfilterform" accept-charset="utf-8">
          
    
        <div class="row">
           <div class="col-lg-3 col-xs-12">
            
            <label>
              Select Entity
            </label>

            <select name="booktype" id="booktype" class="customclassforinput" onchange="searchresults();">
              
              <option value="">
                All Type
              </option>
                <option value="rent" >
                 Rent
                </option>
                <option value="sale" >
                 Sale
                </option>
               <option value="both">
                   Both
               </option>
            </select>
           </div>
           <div class="col-lg-3 col-xs-12">
            
            <label>
              Complex
            </label>

            <select name="buildingid" id="buildingselect" class="customclassforinput" onchange="searchresults();">
              <option value="">
                All Complex
              </option>
              <?php foreach($allBuildings as $buildinga){ ?>
                <option value="<?php echo $buildinga->bldid ?>" >
                  <?php echo $buildinga->name ?>
                </option>
            <?php } ?>
            </select>
           </div>
          <!-- <div class="col-lg-2 col-xs-12">
            <label>
              Subdivision
            </label >
            <span id="">
            <select id="floorselect" name="floorid" class="customclassforinput" onchange="searchresults();">
              <option value="">
                All Subdivision
              </option>
              <?php //echo $html; ?>
            </select>
          </span>
           </div>-->
           
         <!--   <div class="col-lg-2 col-xs-12">
            <label>
              Price
            </label>
              
              <span type="text" id="amount" readonly class="amountdisplayrange"></span>
                    <div id="slider-range"></div>
              </div>-->
                     
           
          <!-- <div class="col-lg-2 col-xs-7">
            <label>
              Availability
            </label>
            <input placeholder="Availability" class="customclassforinput cladj" id="availdate" type="text" name="availdate" onchange="searchresults();">
           </div>-->


           <div class="col-lg-6 col-xs-12"> 
           <a href="<?php echo WEB_URL.'booking/checklist.php'; ?>" class="btn btn-info" role="button">Go to Lead</a>
           <a href="<?php echo WEB_URL.'booking/add_checklist.php'; ?>" class="btn btn-info" role="button">Add Lead</a>
          
           </div>
           
           

        </div>
         </form>
      </section>
      <section class="content">


      <?php $session = $_SESSION['objLogin'];
            $user_id = $session['user_id'];
            $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
            $role_qu = mysql_fetch_array($role_query); ?>

      <!-- /.row start -->
      <?php if(gw_num($role_qu['role_id']) == 15){   ?>
      <?php }else{ ?>
      <div class="row home_dash_box" id="printtest">
          <?php } ?>

        </div>
      </section>


    <?php //} ?>
  </div>
  <!---complex tab ends-->

  <!-- <div id="employee" class="tab-pane fade">
        <form id="empfilterformhome">
          <section class="sectionforemp">
             <div class="col-lg-1 col-xs-7">
              
              <label>
                Employee
              </label>
            </div>
             <div class="col-lg-2 col-xs-7">
                    

              <select class="form-control" name="employeefilter" id="employeefilter" onchange="searchemployeeresult();">
                
                <option value="">
                  All Employee
                </option>

                  <?php
                   $employeenew = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee WHERE tbl_add_employee.eid IS NOT NULL");
                  while($employeearr=mysql_fetch_object($employeenew)){ ?>
                  <option value="<?php echo $employeearr->eid ?>" >
                    <?php echo $employeearr->e_name ?>
                  </option>
                  <?php } ?>

              </select>
             </div>


             <div class="col-lg-2 col-xs-7">
                    

              <select class="form-control" name="designationfilter" id="designationfilter" onchange="searchemployeeresult();">
                
                <option value="">
                  All Type
                </option>

                  
                   
                    <option value="6">Property Manager</option>
                    <option value="7">Sales</option>
                    <option value="8">Marketing</option>
                    <option value="9">Accounting</option>
                    <option value="10">Security</option>
                    
                    
                

              </select>
             </div>

             <div class="col-lg-1 col-xs-7">
              
              <label>
                Date
              </label>
            </div>

            <div class="col-lg-2 col-xs-7">
              
               <input type="text" id="dtaeemployeefilter" class="formcontrol" name="dtaeemployeefilter">
            </div>


           

         </section>
       </form>
      <section class="employeelistingpage">
        <div class="row" id="employeeresult">

        </div>
      </section>
  </div> -->

  <!-- <div id="Status" class="tab-pane fade">
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Unit Status Report</h3>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option value="<?= $buildrow['name'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>
          </div>
        </div>
      </form>
    </div>

    <?php $result_usr = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_contract.contract_check_out FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_entity_id = tbl_add_unit.uid WHERE tbl_add_unit.uid IS NOT NULL and $_g_cmplx_qry"); ?>
    <table class="table usr_table table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th>Sl.No</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
              <th>Type</th>
              <th>Status</th>
              <th>Expiry Date</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php while($row_usr = mysql_fetch_array($result_usr)){ ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row_usr['complex']; ?></td>
                    <td><?php echo $row_usr['flr_no']; ?></td>
                    <td><?php echo $row_usr['unit_no']; ?></td>
                    <td><?php echo $row_usr['unit_booking_type']; ?></td>

                    <td>
                      <?php 
                        if($row_usr['availability_status'] == "1") {
                          echo '<span class="gj_usr_as_label label label-success">Available</span>';
                        } else if($row_usr['availability_status'] == "2") {
                          echo '<span class="gj_usr_as_label label label-primary">Tenanted</span>';
                        } else if($row_usr['availability_status'] == "3") {
                          echo '<span class="gj_usr_as_label label label-danger">Under Maintenance - OOO</span>';
                        } else if($row_usr['availability_status'] == "3") {
                          echo '<span class="gj_usr_as_label label label-warning">Reserved</span>';
                        } else if($row_usr['availability_status'] == "3") {
                          echo '<span class="gj_usr_as_label label label-primary">In House</span>';
                        }
                      ?>                              
                    </td>

                    <td>
                      <?php
                        if(isset($row_usr['contract_check_out']) && $row_usr['contract_check_out']) {
                          echo gw_date('d F Y', gw_strtotime($row_usr['contract_check_out']));
                        }  else {
                          echo "-----";
                        } 
                      ?>
                    </td>
                </tr>

                <?php $i = gw_num($i)+1; ?>
            <?php } ?>
        </tbody>
    </table>
  </div> -->

  <div id="Status_View" class="tab-pane fade">
    <?php 
      $sv_form_url = WEB_URL . "dashboard.php#Status_View";
      $sv_date = gw_date('Y-m-d'); 
      $sv_srh_complex = 1;
      $sv_srh_sub_divis = '';
      $sv_srh_unit = '';
      $sv_srh_type = '';
      $sv_srh_unit_profie = '';
      $sv_srh_unit_status = '';
      $week_array = [];
      $week_units = [];

      if(isset($_GET['sv_date']) && $_GET['sv_date']) {
        $sv_date = gw_date('Y-m-d', gw_strtotime($_GET['sv_date']));
      }

      if(isset($_GET['sv_srh_complex']) && $_GET['sv_srh_complex']) {
        $sv_srh_complex = $_GET['sv_srh_complex'];
      } else {
        $sv_srh_complex = '';
      }

      if(isset($_GET['sv_srh_sub_divis']) && $_GET['sv_srh_sub_divis']) {
        $sv_srh_sub_divis = $_GET['sv_srh_sub_divis'];
      } else {
        $sv_srh_sub_divis = '';
      }

      if(isset($_GET['sv_srh_unit']) && $_GET['sv_srh_unit']) {
        $sv_srh_unit = $_GET['sv_srh_unit'];
      } else {
        $sv_srh_unit = '';
      }

      if(isset($_GET['sv_srh_type']) && $_GET['sv_srh_type']) {
        $sv_srh_type = $_GET['sv_srh_type'];
      }

      if(isset($_GET['sv_srh_unit_profie']) && $_GET['sv_srh_unit_profie']) {
        $sv_srh_unit_profie = $_GET['sv_srh_unit_profie'];
      }

      if(isset($_GET['sv_srh_unit_status']) && $_GET['sv_srh_unit_status']) {
        $sv_srh_unit_status = $_GET['sv_srh_unit_status'];
      }

      $his_ststs = ['confirmed', 'reserved'];
      $his_ststs = gw_implode("','", $his_ststs);

      $ts = gw_strtotime($sv_date);
      $start = (gw_num(gw_date('w', $ts)) == 0) ? $ts : gw_strtotime('next sunday', $ts);
      // $start = $ts;
      $sv_srt_date = gw_date('Y-m-d', $start);
      $sv_end_date = gw_date('Y-m-d', gw_strtotime('next saturday', $start));
      // $week_array = array('Sun' => date('Y-m-d', $start), 'Mon' => date('Y-m-d', strtotime('next monday', $start)), 'Tue' => date('Y-m-d', strtotime('next tuesday', $start)), 'Wed' => date('Y-m-d', strtotime('next wednesday', $start)), 'Thu' => date('Y-m-d', strtotime('next thursday', $start)), 'Fri' => date('Y-m-d', strtotime('next friday', $start)), 'Sat' => date('Y-m-d', strtotime('next saturday', $start)));
      $sv_last_date = gw_date('Y-m-d');

      $period = new DatePeriod(
          new DateTime($sv_date),
          new DateInterval('P1D'),
          6
      );

      foreach ($period as $day)
      {
          $week_array[$day->format('D')] = $day->format('Y-m-d');
          $sv_last_date = $day->format('Y-m-d');
      }

      // print_r($week_array);
    ?>

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Status View</h3>
      </div>
      <form action="<?php echo $sv_form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="sv_srh_complex">Complex :</label>
            <select id="sv_srh_complex" name="sv_srh_complex" class="gj_sv_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option <?php if(gw_eq($buildrow['bldid'] , $sv_srh_complex)) { echo "selected"; } ?> value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="sv_srh_sub_divis_hdn" value="<?php echo $sv_srh_sub_divis; ?>" class="gj_sv_srh_sub_divis_hdn">

            <label for="sv_srh_sub_divis">Sub Division :</label>
            <select id="sv_srh_sub_divis" name="sv_srh_sub_divis" class="gj_sv_srh_sub_divis form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="sv_srh_unit_hdn" value="<?php echo $sv_srh_unit; ?>" class="gj_sv_srh_unit_hdn">

            <label for="sv_srh_unit">Unit :</label>
            <select id="sv_srh_unit" name="sv_srh_unit" class="gj_sv_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>

          <!-- <div class="form-group">
            <label for="sv_srh_complex">Date :</label>
            <input type="date" name="sv_date" value="<?php echo $sv_date; ?>" class="gj_sv_date form-control" min="<?php echo gw_date('Y-m-d'); ?>">

          </div> -->
          
          <input type="hidden" name="act_tab" value="Status_View">

          <div class="form-group">
            <label for="sv_srh_unit_profie">Unit Profile :</label>
            <select id="sv_srh_unit_profie" name="sv_srh_unit_profie" class="gj_sv_srh_unit_profie form-control">
                <option value="">Select Profile</option>
                  <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                  while($u_p_row = mysql_fetch_array($un_pf)){ ?>
                    <option <?php if(gw_eq($u_p_row['unit_profile_id'] , $sv_srh_unit_profie)) { echo "selected"; } ?> value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                  <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label for="sv_srh_unit_status">Status :</label>
            <select id="sv_srh_unit_status" name="sv_srh_unit_status" class="gj_sv_srh_unit_status form-control">
                <option value="">Select Status</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 1) { echo "selected"; } ?> value="1">AVAILABLE</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 2) { echo "selected"; } ?> value="2">Tenanted</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 3) { echo "selected"; } ?> value="3">OOO-</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 4) { echo "selected"; } ?> value="4">Reserved</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 5) { echo "selected"; } ?> value="5">In House Guest</option>
                
            </select>
          </div>

          <div class="form-group">
            <label for="sv_srh_type">Type :</label>
            <select id="sv_srh_type" name="sv_srh_type" class="gj_sv_srh_type form-control">
                <option value="">Select Type</option>
                <option <?php if($sv_srh_type == "rent") { echo "selected"; } ?> value="rent">Rent</option>
                <option <?php if($sv_srh_type == "sale") { echo "selected"; } ?> value="sale">Sale</option>
                <option <?php if($sv_srh_type == "both") { echo "selected"; } ?> value="both">Both Sale or Rent</option>                
            </select>
          </div>

          <div class="form-group fars buttonrightclass">
            <input type="submit" value="Submit" class="btn btn-success ouis ppp"/>
          </div>

          <div class="gj_det_sv_color text-center gjadjzz">
            <h4> Status Flag </h4>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_avl">AVL</span> AVAILABLE</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ten">TEN</span> Tenanted</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_res">RES</span> Reserved</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ooo">OOO</span> OOO-</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_inh">INH</span> In House Guest</label>
            <!-- <label class="gj_sv_detcolor"><span class="gj_sv_detcol_hkn">HKN</span> House Keeping Status Now</label> -->

            <div class="gj_sv_srt_end_da"><?php echo gw_date('d M Y', gw_strtotime($sv_date)); ?></div>
            <!-- <div class="gj_sv_srt_end_da"><?php echo gw_date('d M Y', gw_strtotime($sv_date)).' - '.gw_date('d M Y', gw_strtotime($sv_last_date)); ?></div> -->
          </div> 
        </div>
      </form>

      <div class="gj_sty_vw_sec table-responsive anztablez">
        <table class="table table-striped dt-responsive">
          <thead>
            <tr>
              <th class="anzreofirromz angkorolrlm"> Rooms </th>
              <th class="anzreofirromz gj_type_th"> Type </th>

              <th class="gj_sv_hdng gj_sv_curdate_th">
                <span><?php echo gw_date('D', gw_strtotime($sv_date)); ?></span>
                <p><?php echo gw_date('d', gw_strtotime($sv_date)); ?></p>
              </th>

              <th class="anzreofirromz gj_fo_th"> FO </th>
              <th class="anzreofirromz gj_hk_th"> HK </th>

              <th class="anzreofirromz gj_rrm_th"> RRM </th>
              <th class="anzreofirromz gj_remk_th"> Remarks </th>
              <th class="anzreofirromz gj_ocrm_th"> OCRM </th>
              <th class="anzreofirromz gj_msg_th"> Message </th>

              <?php /*if(isset($week_array) && sizeof($week_array) != 0) { 
                foreach ($week_array as $wakey => $wavalue) { 
                  // $hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$wavalue."'";
              
                  // $resultset = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_date_qry,$link);
                  // while( $rows = mysqli_fetch_assoc($resultset) ) {
                  //   $week_units[$wavalue][] = $rows;
                  // }
                  ?>

                  <?php if($sv_date == $wavalue) { ?>
                    <th class="gj_sv_hdng gj_sv_curdate_th">
                      <span><?php echo $wakey; ?></span>
                      <p><?php echo date('d', strtotime($wavalue)); ?></p>
                    </th>
                  <?php } else { ?>
                    <th class="gj_sv_hdng">
                      <span><?php echo $wakey; ?></span>
                      <p><?php echo date('d', strtotime($wavalue)); ?></p>
                    </th>
                  <?php } ?>
                <?php } 
              }*/ ?>
            </tr>
          </thead>

          <tbody>
            <?php  
              $sv_com_qry = '';
              $sv_sud_qry = '';
              $sv_unt_qry = '';
              $sv_prf_qry = '';
              $sv_sts_qry = '';
              $sv_type_qry = '';

              if(isset($_GET['sv_srh_complex']) && $_GET['sv_srh_complex']) {
                $sv_com_qry=" AND tbl_add_building_info.bldid='".$_GET['sv_srh_complex']."'";
              }

              if(isset($sv_srh_sub_divis) && $sv_srh_sub_divis) {
                $sv_sud_qry=" AND tbl_building_floor.building_floor_id='".$sv_srh_sub_divis."'";
              }

              if(isset($sv_srh_unit) && $sv_srh_unit) {
                $sv_unt_qry=" AND tbl_add_unit.uid='".$sv_srh_unit."'";
              }

              if(isset($sv_srh_type) && $sv_srh_type) {
                $sv_type_qry=" AND tbl_add_unit.unit_booking_type='".$sv_srh_type."'";
              }

              if(isset($_GET['sv_srh_unit_profie']) && $_GET['sv_srh_unit_profie']) {
                $sv_prf_qry=" AND unit_profiles.unit_profile_id='".$_GET['sv_srh_unit_profie']."'";
              }

              if(isset($_GET['sv_srh_unit_status']) && $_GET['sv_srh_unit_status']) {
                $sv_sts_qry=" AND tbl_add_unit.availability_status='".$_GET['sv_srh_unit_status']."'";
              }

              $u_result_qry = mysql_query("SELECT unit_profiles.* FROM unit_profiles WHERE unit_profiles.unit_profile_id IS NOT NULL".$sv_prf_qry);
              // $result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL");
              while($u_row_qry = mysql_fetch_array($u_result_qry)){ ?>
                <tr>
                  <td class="gj_unit_prof_td" colspan="9"><?php echo $u_row_qry['profile_name']; ?></td>
                </tr>

                <?php  $un_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_add_unit.uid IS NOT NULL and $_g_cmplx_qry AND tbl_add_unit.unit_profile_id=".$u_row_qry['unit_profile_id'].$sv_com_qry.$sv_sts_qry.$sv_sud_qry.$sv_unt_qry.$sv_type_qry);
                while($un_row_qry = mysql_fetch_array($un_result_qry)){ ?>
                  <tr>
                    <td class="gj_sv_unt_clr">
                      <?php echo $un_row_qry['unit_no']; ?>

                      <?php if($un_row_qry['room_code']) { ?>
                        <div class="gj_sv_room_code"><?php echo $un_row_qry['room_code']; ?></div>
                      <?php } ?>
                    </td>

                    <td class="gj_sv_typea_clr">
                      <?php echo $un_row_qry['unit_booking_type']; ?>
                    </td>

                    <?php $sv_chk_date=gw_date('Y-m-d', gw_strtotime($sv_date)); ?>

                    <?php
                      $status_contract_query = mysql_query("SELECT contract_id, contract_checkin, contract_check_out FROM tbl_contract WHERE contract_entity_id=".(int)$un_row_qry['uid']." AND c_status != 3 AND contract_checkin <= '".$sv_chk_date."' AND contract_check_out >= '".$sv_chk_date."' ORDER BY contract_checkin DESC LIMIT 1", $link);
                      $status_contract = mysql_fetch_array($status_contract_query);
                      $effective_status = $status_contract ? '2' : $un_row_qry['availability_status'];
                    ?>

                    <?php if($effective_status == "1") {
                      $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];
                      echo '<td class="gj_td_avl"><a href="'.$add_deal_url.'" target="_blank">Place Deal</a></td>';
                    } else if($effective_status == "2") { ?>
                      <td class="gj_td_ten">
                        <?php  
                        $ten_val = '';
                        $exp_val = '';
                        $ngen_val = '';
                        $con_result_qry = mysql_query("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."') AND tbl_contract.c_status != 3 AND tbl_contract.contract_checkin <= '".$sv_chk_date."' AND tbl_contract.contract_check_out >= '".$sv_chk_date."'"); 
                        while($con_row_qry = mysql_fetch_array($con_result_qry)) {
                          $con_url = WEB_URL . "contract/view_contract.php?eid=".$con_row_qry['contract_id'];
                          $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                          $exp = 0;
                          $avl = 0;
                          $nge = 0;

                          if(isset($con_row_qry['contract_generated_status']) && gw_num($con_row_qry['contract_generated_status']) == 1) {
                            $contractDateBegin = gw_date('Y-m-d', gw_strtotime($con_row_qry['contract_checkin']));
                            $contractDateEnd = gw_date('Y-m-d', gw_strtotime($con_row_qry['contract_check_out']));
                            // echo $sv_chk_date.'----'.$contractDateEnd;
                            if(gw_rel($sv_chk_date , '>',  $contractDateEnd)) {
                              $exp = 1;
                              $exp_val= '<a href="'.$add_deal_url.'" target="_blank" class="gj_sv_pce_dl">Place Deal</a>
                                <p class="gj_not_cont">Contract Expired</p>';
                            } else {
                              if ((gw_rel($sv_chk_date , '>=',  $contractDateBegin)) && (gw_rel($sv_chk_date , '<=',  $contractDateEnd))){
                                $avl = 1;
                                if($con_row_qry['contreact_ref_no']) {
                                  $ten_val.= '<a href="'.$con_url.'" target="_blank">'.$con_row_qry['contreact_ref_no'].'</a>';

                                  if($con_row_qry['checklist_name']) {
                                    $ten_val.= '<p class="gj_cus_name fa fa-user"><span>'.$con_row_qry['checklist_salutation'].' '.$con_row_qry['checklist_name'].'</span></p>';
                                  } else if($con_row_qry['guest_name']) {
                                    $ten_val.= '<p class="gj_cus_name fa fa-user"><span>'.$con_row_qry['checklist_salutation'].' '.$con_row_qry['guest_name'].'</span></p>';
                                  }

                                  if($con_row_qry['checklist_contact_no']) {
                                    $ten_val.= '<p class="gj_cus_no fa fa-phone"><span>'.$con_row_qry['checklist_contact_no'].'</span></p>';
                                  }

                                  /*if($con_row_qry['house_keep_status'] == 1) {
                                    $ten_val.= '<p class="gj_hk_now">HK Now</p>';
                                  }*/

                                  /*if($con_row_qry['house_keep_status'] == 1) {
                                    $ten_val.= '<label class="switch">
                                      <input type="checkbox" checked>
                                      <span class="slider round"></span>
                                    </label>';
                                  } else {
                                    $ten_val.= '<label class="switch">
                                      <input type="checkbox">
                                      <span class="slider round"></span>
                                    </label>';
                                  }*/
                                } else {
                                  $ten_val= '<a href="'.$con_url.'" target="_blank">Tenanted</a>';
                                }
                              } else {
                                $exp = 1;
                                // $ten_val = '<a href="'.$add_deal_url.'" target="_blank">Place Deal</a>';
                                $exp_val= '<a href="'.$con_url.'" target="_blank">Tenanted</a>
                                <p class="gj_not_cont">Contract Expired</p>';
                              }
                            }                                  
                          } else {
                            $nge = 1;
                            $ngen_val= '<a href="javascript:void(0);" target="_blank">Tenanted</a>
                            <p class="gj_not_cont">Contract Not generated</p>';
                          }
                        }

                        if($ten_val) {
                          echo $ten_val;
                        } else if($exp_val) {
                          echo $exp_val;
                        } else {
                          if($ngen_val) {
                            echo $ngen_val;
                          } else {
                            echo '<a href="javascript:void(0);" target="_blank">Tenanted</a>
                            <p class="gj_not_cont">Contract Not generated</p>';
                          }
                        }
                        ?>
                      </td>
                    <?php } else if($effective_status == "3") {
                      echo '<td class="gj_td_ooo">OOO-</td>';
                    } else if($effective_status == "4") { ?>
                      <td class="gj_td_rerv">
                        <?php  
                        $rerv_result_qry = mysql_query("SELECT tbl_checklist_history.*, tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_checklist_history.checklist_forin_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status = 'reserved'");
                        while($rev_row_qry = mysql_fetch_array($rerv_result_qry)) {
                          $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                          if(isset($rev_row_qry['history_to_date']) && $rev_row_qry['history_to_date'] ) {
                            $resv_exp = gw_date('Y-m-d',gw_strtotime($rev_row_qry['history_to_date']));
                            if(gw_rel($sv_chk_date , '>',  $resv_exp)) {
                              echo '<a href="'.$add_deal_url.'" target="_blank" class="gj_sv_pce_dl">Place Deal</a>
                                <p class="gj_not_rerv">Reserved Expired</p>';
                            } else {
                              $rerv_url = WEB_URL . "booking/viewdetailedchecklistlead.php?id=".$rev_row_qry['checklist_forin_id'];
                              echo '<a href="'.$rerv_url.'" target="_blank">'.$rev_row_qry['checklist_lead_id'].'</a>';

                              if($rev_row_qry['checklist_name']) {
                                echo '<p class="gj_cus_name fa fa-user"><span>'.$rev_row_qry['checklist_salutation'].' '.$rev_row_qry['checklist_name'].'</span></p>';
                              } else if($rev_row_qry['guest_name']) {
                                echo '<p class="gj_cus_name fa fa-user"><span>'.$rev_row_qry['checklist_salutation'].' '.$rev_row_qry['guest_name'].'</span></p>';
                              }

                              if($rev_row_qry['checklist_contact_no']) {
                                echo '<p class="gj_cus_no fa fa-phone"><span>'.$rev_row_qry['checklist_contact_no'].'</span></p>';
                              }
                            }
                          } else {
                            echo "Reserved";
                          }
                        }
                        ?>
                      </td>
                    <?php } else if($effective_status == "5") {
                      echo '<td class="gj_td_inh">In House Guest</td>';
                    } else {
                      echo '<td></td>';
                    } ?>

                    <td class="gj_sv_fo_clr">
                      <?php if(gw_num($un_row_qry['fo_avilable']) == 1) { 
                        $fo_stz = mysql_query("SELECT * FROM front_office_status WHERE fo_sts_id =". $un_row_qry['fo_sts_id']);
                        if($fo_stz_row = mysql_fetch_array($fo_stz)){
                        ?>
                          <div class="gj_sv_fo_code"><?php echo $fo_stz_row['fo_status_code']; ?></div>
                        <?php }
                      } ?>
                    </td>

                    <td class="gj_sv_hk_clr">
                      <?php if(gw_num($un_row_qry['hk_avilable']) == 1) { 
                        $hk_stz = mysql_query("SELECT * FROM house_keeping_status WHERE hk_sts_id =". $un_row_qry['hk_sts_id']);
                        if($hk_stz_row = mysql_fetch_array($hk_stz)){
                        ?>
                          <div class="gj_sv_hk_code"><?php echo $hk_stz_row['status_code']; ?></div>
                        <?php }
                      } ?>
                    </td>

                    <td class="gj_sv_rrm_clr">
                      <?php $con_result_qry = mysql_query("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')"); 
                      if($con_row_qry = mysql_fetch_array($con_result_qry)) {
                        $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                        $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                        if(isset($con_row_qry['rrm_sts_id']) && $con_row_qry['rrm_sts_id']) {
                          $rrm_ids = mysql_query("SELECT room_remak_status.* FROM room_remak_status WHERE room_remak_status.rrm_sts_id=".$con_row_qry['rrm_sts_id'],$link);
                                                        
                          if($rrms=mysql_fetch_array($rrm_ids)) {
                            echo $rrms['rrm_status_code'];
                          }                              
                        }
                      } ?>
                    </td>

                    <td class="gj_sv_remk_clr">
                      <?php $con_result_qry = mysql_query("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')"); 
                      if($con_row_qry = mysql_fetch_array($con_result_qry)) {
                        $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                        $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                        if(isset($con_row_qry['contract_remarks']) && $con_row_qry['contract_remarks']) {
                          echo $con_row_qry['contract_remarks'];                            
                        }
                      } ?>
                    </td>

                    <td class="gj_sv_ocrm_clr">
                      <?php $con_result_qry = mysql_query("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')"); 
                      if($con_row_qry = mysql_fetch_array($con_result_qry)) {
                        $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                        $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                        if(isset($con_row_qry['ocrm_code']) && $con_row_qry['ocrm_code']) {
                          echo $con_row_qry['ocrm_code'];                            
                        }
                      } ?>
                    </td>

                    <td class="gj_sv_ocrm_clr">
                      <?php $con_result_qry = mysql_query("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')"); 
                      if($con_row_qry = mysql_fetch_array($con_result_qry)) {
                        $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                        $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                        if(isset($con_row_qry['contract_message']) && $con_row_qry['contract_message']) {
                          echo $con_row_qry['contract_message'];                            
                        }
                      } ?>
                    </td>
                  </tr>
                <?php } 
              }
            ?>
          </tbody>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
  </div>

  <div id="Stay_View" class="tab-pane fade">
    <?php 
    
     $session = $_SESSION['objLogin'];
     $user_id = $session['user_id'];
     $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
     $role_qu = mysql_fetch_array($role_query);
 
      $stv_form_url = WEB_URL . "dashboard.php#Stay_View";
      $stv_date = gw_date('Y-m-d'); 
      $stv_srh_complex = 1;
      $stv_srh_sub_divis = '';
      $stv_srh_unit = '';
      $stv_srh_unit_profie = '';
      $stv_srh_unit_status = '';
      $stv_week_array = [];
      $stv_week_units = [];

      if(isset($_GET['stv_date']) && $_GET['stv_date']) {
        $stv_date = gw_date('Y-m-d', gw_strtotime($_GET['stv_date']));
      }

      if(isset($_GET['stv_srh_complex']) && $_GET['stv_srh_complex']) {
        $stv_srh_complex = $_GET['stv_srh_complex'];
      } else {
        $stv_srh_complex = '';
      }

      if(isset($_GET['stv_srh_sub_divis']) && $_GET['stv_srh_sub_divis']) {
        $stv_srh_sub_divis = $_GET['stv_srh_sub_divis'];
      } else {
        $stv_srh_sub_divis = '';
      }

      if(isset($_GET['stv_srh_unit']) && $_GET['stv_srh_unit']) {
        $stv_srh_unit = $_GET['stv_srh_unit'];
      } else {
        $stv_srh_unit = '';
      }

      if(isset($_GET['stv_srh_unit_profie']) && $_GET['stv_srh_unit_profie']) {
        $stv_srh_unit_profie = $_GET['stv_srh_unit_profie'];
      }

      if(isset($_GET['stv_srh_unit_status']) && $_GET['stv_srh_unit_status']) {
        $stv_srh_unit_status = $_GET['stv_srh_unit_status'];
      }

      $his_ststs = ['confirmed', 'reserved'];
      $his_ststs = gw_implode("','", $his_ststs);

      $ts = gw_strtotime($stv_date);
      $start = (gw_num(gw_date('w', $ts)) == 0) ? $ts : gw_strtotime('next sunday', $ts);
      // $start = $ts;
      $stv_srt_date = gw_date('Y-m-d', $start);
      $stv_end_date = gw_date('Y-m-d', gw_strtotime('next saturday', $start));
      // $stv_week_array = array('Sun' => date('Y-m-d', $start), 'Mon' => date('Y-m-d', strtotime('next monday', $start)), 'Tue' => date('Y-m-d', strtotime('next tuesday', $start)), 'Wed' => date('Y-m-d', strtotime('next wednesday', $start)), 'Thu' => date('Y-m-d', strtotime('next thursday', $start)), 'Fri' => date('Y-m-d', strtotime('next friday', $start)), 'Sat' => date('Y-m-d', strtotime('next saturday', $start)));
      $stv_last_date = gw_date('Y-m-d');

      $period = new DatePeriod(
          new DateTime($stv_date),
          new DateInterval('P1D'),
          6
      );

      foreach ($period as $day)
      {
          $stv_week_array[$day->format('D')] = $day->format('Y-m-d');
          $stv_last_date = $day->format('Y-m-d');
      }

      // print_r($stv_week_array);
    ?>

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Stay View</h3>
      </div>
      <form action="<?php echo $stv_form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="stv_srh_complex">Complex :</label>
            <select id="stv_srh_complex" name="stv_srh_complex" class="gj_stv_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
                  <?php
                 
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                 
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option <?php if(gw_eq($buildrow['bldid'] , $stv_srh_complex)) { echo "selected"; } ?> value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="stv_srh_sub_divis_hdn" value="<?php echo $stv_srh_sub_divis; ?>" class="gj_stv_srh_sub_divis_hdn">

            <label for="stv_srh_sub_divis">Sub Division :</label>
            <select id="stv_srh_sub_divis" name="stv_srh_sub_divis" class="gj_stv_srh_sub_divis form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="stv_srh_unit_hdn" value="<?php echo $stv_srh_unit; ?>" class="gj_stv_srh_unit_hdn">

            <label for="stv_srh_unit">Unit :</label>
            <select id="stv_srh_unit" name="stv_srh_unit" class="gj_stv_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>

          <div class="form-group">
            <label for="stv_srh_complex">Date :</label>
            <input type="date" name="stv_date" value="<?php echo $stv_date; ?>" class="gj_stv_date form-control" min="<?php echo gw_date('Y-m-d'); ?>">

            <input type="hidden" name="act_tab" value="Stay_View">
          </div>

          <div class="form-group">
            <label for="stv_srh_unit_profie">Unit Profile :</label>
            <select id="stv_srh_unit_profie" name="stv_srh_unit_profie" class="gj_stv_srh_unit_profie form-control">
                <option value="">Select Profile</option>
                  <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                  while($u_p_row = mysql_fetch_array($un_pf)){ ?>
                    <option <?php if(gw_eq($u_p_row['unit_profile_id'] , $stv_srh_unit_profie)) { echo "selected"; } ?> value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                  <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label for="stv_srh_unit_status">Status :</label>
            <select id="stv_srh_unit_status" name="stv_srh_unit_status" class="gj_stv_srh_unit_status form-control">
                <option value="">Select Status</option>
                <option <?php if(gw_num($stv_srh_unit_status) == 1) { echo "selected"; } ?> value="1">AVAILABLE</option>
                <option <?php if(gw_num($stv_srh_unit_status) == 2) { echo "selected"; } ?> value="2">Tenanted</option>
                <option <?php if(gw_num($stv_srh_unit_status) == 3) { echo "selected"; } ?> value="3">OOO-</option>
                <option <?php if(gw_num($stv_srh_unit_status) == 4) { echo "selected"; } ?> value="4">Reserved</option>
                <option <?php if(gw_num($stv_srh_unit_status) == 5) { echo "selected"; } ?> value="5">In House Guest</option>
                
            </select>
          </div>

          <div class="form-group fars buttonrightclass">
            <input type="submit" value="Submit" class="btn btn-success ouis ppp"/>
          </div> 

          <div class="gj_det_sv_color text-center gjadjzz">
            <h4> Status Flag </h4>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_avl">AVL</span> AVAILABLE</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ten">TEN</span> Tenanted</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_res">RES</span> Reserved</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ooo">OOO</span> OOO-</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_inh">INH</span> In House Guest</label>
            <!-- <label class="gj_stv_detcolor"><span class="gj_stv_detcol_hkn">HKN</span> House Keeping Status Now</label> -->

            <div class="gj_sv_srt_end_da"><?php echo gw_date('d M Y', gw_strtotime($stv_date)).' - '.gw_date('d M Y', gw_strtotime($stv_last_date)); ?></div>
          </div>
        </div>
      </form>

      <div class="gj_sty_vw_sec table-responsive anztablez">
        <table class="table table-striped dt-responsive">
          <thead>
            <tr>
              <th class="anzreofirromz angkorolrlm"> Rooms </th>
              <th class="anzreofirromz gj_fo_th"> FO </th>
              <th class="anzreofirromz gj_hk_th"> HK </th>
              <?php if(isset($stv_week_array) && gw_count($stv_week_array) != 0) { 
                foreach ($stv_week_array as $wakey => $wavalue) { 
                  /*$hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$wavalue."'";
              
                  $resultset = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_date_qry,$link);
                  while( $rows = mysqli_fetch_assoc($resultset) ) {
                    $stv_week_units[$wavalue][] = $rows;
                  }*/
                  ?>

                  <?php if(gw_eq($stv_date , $wavalue)) { ?>
                    <th class="gj_sv_hdng gj_sv_curdate_th">
                      <span><?php echo $wakey; ?></span>
                      <p><?php echo gw_date('d', gw_strtotime($wavalue)); ?></p>
                    </th>
                  <?php } else { ?>
                    <th class="gj_sv_hdng">
                      <span><?php echo $wakey; ?></span>
                      <p><?php echo gw_date('d', gw_strtotime($wavalue)); ?></p>
                    </th>
                  <?php } ?>
                <?php } 
              } ?>
            </tr>
          </thead>

          <tbody>
            <?php  
              $stv_com_qry = '';
              $stv_sud_qry = '';
              $stv_unt_qry = '';
              $stv_prf_qry = '';
              $stv_sts_qry = '';

              if(isset($_GET['stv_srh_complex']) && $_GET['stv_srh_complex']) {
                $stv_com_qry=" AND tbl_add_building_info.bldid='".$_GET['stv_srh_complex']."'";
              }

              if(isset($stv_srh_sub_divis) && $stv_srh_sub_divis) {
                $stv_sud_qry=" AND tbl_building_floor.building_floor_id='".$stv_srh_sub_divis."'";
              }

              if(isset($stv_srh_unit) && $stv_srh_unit) {
                $stv_unt_qry=" AND tbl_add_unit.uid='".$stv_srh_unit."'";
              }

              if(isset($_GET['stv_srh_unit_profie']) && $_GET['stv_srh_unit_profie']) {
                $stv_prf_qry=" AND unit_profiles.unit_profile_id='".$_GET['stv_srh_unit_profie']."'";
              }

              if(isset($_GET['stv_srh_unit_status']) && $_GET['stv_srh_unit_status']) {
                $stv_sts_qry=" AND tbl_add_unit.availability_status='".$_GET['stv_srh_unit_status']."'";
              }

              $u_result_qry = mysql_query("SELECT unit_profiles.* FROM unit_profiles WHERE unit_profiles.unit_profile_id IS NOT NULL".$stv_prf_qry);
              // $result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL");
              while($u_row_qry = mysql_fetch_array($u_result_qry)){ ?>
                <tr>
                  <td class="gj_unit_prof_td" colspan="8"><?php echo $u_row_qry['profile_name']; ?></td>
                </tr>

                <?php  $un_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_add_unit.uid IS NOT NULL and $_g_cmplx_qry AND tbl_add_unit.unit_profile_id=".$u_row_qry['unit_profile_id'].$stv_com_qry.$stv_sts_qry.$stv_sud_qry.$stv_unt_qry);
                while($un_row_qry = mysql_fetch_array($un_result_qry)){ ?>
                  <tr>
                    <td class="gj_sv_unt_clr">
                      <?php echo $un_row_qry['unit_no']; ?>

                      <?php if($un_row_qry['room_code']) { ?>
                        <div class="gj_sv_room_code"><?php echo $un_row_qry['room_code']; ?></div>
                      <?php } ?>
                    </td>

                    <td class="gj_sv_fo_clr">
                      <?php if(gw_num($un_row_qry['fo_avilable']) == 1) { 
                        $fo_stz = mysql_query("SELECT * FROM front_office_status WHERE fo_sts_id =". $un_row_qry['fo_sts_id']);
                        if($fo_stz_row = mysql_fetch_array($fo_stz)){
                        ?>
                          <div class="gj_sv_fo_code"><?php echo $fo_stz_row['fo_status_code']; ?></div>
                        <?php }
                      } ?>
                    </td>

                    <td class="gj_sv_hk_clr">
                      <?php if(gw_num($un_row_qry['hk_avilable']) == 1) { 
                        $hk_stz = mysql_query("SELECT * FROM house_keeping_status WHERE hk_sts_id =". $un_row_qry['hk_sts_id']);
                        if($hk_stz_row = mysql_fetch_array($hk_stz)){
                        ?>
                          <div class="gj_sv_hk_code"><?php echo $hk_stz_row['status_code']; ?></div>
                        <?php }
                      } ?>
                    </td>

                    <?php if(isset($stv_week_array) && gw_count($stv_week_array) != 0) { 
                      foreach ($stv_week_array as $wakey => $wavalue) { 
                        $stv_chk_date=gw_date('Y-m-d', gw_strtotime($wavalue)); ?>

                        <?php if($un_row_qry['availability_status'] == "1") {
                          $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];
                          echo '<td class="gj_td_avl"><a href="'.$add_deal_url.'" target="_blank">Place Deal</a></td>';
                        } else if($un_row_qry['availability_status'] == "2") { ?>
                          <td class="gj_td_ten">
                            <?php  
                            $ten_val = '';
                            $exp_val = '';
                            $ngen_val = '';
                            $con_result_qry = mysql_query("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')"); 
                            while($con_row_qry = mysql_fetch_array($con_result_qry)) {
                              $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                              $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                              $exp = 0;
                              $avl = 0;
                              $nge = 0;

                              if(isset($con_row_qry['contract_generated_status']) && gw_num($con_row_qry['contract_generated_status']) == 1) {
                                $contractDateBegin = gw_date('Y-m-d', gw_strtotime($con_row_qry['contract_checkin']));
                                $contractDateEnd = gw_date('Y-m-d', gw_strtotime($con_row_qry['contract_check_out']));
                                // echo $stv_chk_date.'----'.$contractDateEnd;
                                if(gw_rel($stv_chk_date , '>',  $contractDateEnd)) {
                                  $exp = 1;
                                  $exp_val= '<a href="'.$add_deal_url.'" target="_blank" class="gj_sv_pce_dl">Place Deal</a>
                                    <p class="gj_not_cont">Contract Expired</p>';
                                } else {
                                  if ((gw_rel($stv_chk_date , '>=',  $contractDateBegin)) && (gw_rel($stv_chk_date , '<=',  $contractDateEnd))){
                                    $avl = 1;
                                    if($con_row_qry['contreact_ref_no']) {
                                      $ten_val.= '<a href="'.$con_url.'" target="_blank">'.$con_row_qry['contreact_ref_no'].'</a>';

                                      if($con_row_qry['checklist_name']) {
                                        $ten_val.= '<p class="gj_cus_name fa fa-user"><span>'.$con_row_qry['checklist_salutation'].' '.$con_row_qry['checklist_name'].'</span></p>';
                                      } else if($con_row_qry['guest_name']) {
                                        $ten_val.= '<p class="gj_cus_name fa fa-user"><span>'.$con_row_qry['checklist_salutation'].' '.$con_row_qry['guest_name'].'</span></p>';
                                      }

                                      if($con_row_qry['checklist_contact_no']) {
                                        $ten_val.= '<p class="gj_cus_no fa fa-phone"><span>'.$con_row_qry['checklist_contact_no'].'</span></p>';
                                      }

                                      /*if($con_row_qry['house_keep_status'] == 1) {
                                        $ten_val.= '<p class="gj_hk_now">HK Now</p>';
                                      }*/

                                      /*if($con_row_qry['house_keep_status'] == 1) {
                                        $ten_val.= '<label class="switch">
                                          <input type="checkbox" checked>
                                          <span class="slider round"></span>
                                        </label>';
                                      } else {
                                        $ten_val.= '<label class="switch">
                                          <input type="checkbox">
                                          <span class="slider round"></span>
                                        </label>';
                                      }*/
                                    } else {
                                      $ten_val= '<a href="'.$con_url.'" target="_blank">Tenanted</a>';
                                    }
                                  } else {
                                    $exp = 1;
                                    // $ten_val = '<a href="'.$add_deal_url.'" target="_blank">Place Deal</a>';
                                    $exp_val= '<a href="'.$con_url.'" target="_blank">Tenanted</a>
                                    <p class="gj_not_cont">Contract Expired</p>';
                                  }
                                }                                  
                              } else {
                                $nge = 1;
                                $ngen_val= '<a href="javascript:void(0);" target="_blank">Tenanted</a>
                                <p class="gj_not_cont">Contract Not generated</p>';
                              }
                            }

                            if($ten_val) {
                              echo $ten_val;
                            } else if($exp_val) {
                              echo $exp_val;
                            } else {
                              if($ngen_val) {
                                echo $ngen_val;
                              } else {
                                echo '<a href="javascript:void(0);" target="_blank">Tenanted</a>
                                <p class="gj_not_cont">Contract Not generated</p>';
                              }
                            }
                            ?>
                          </td>
                        <?php } else if($un_row_qry['availability_status'] == "3") {
                          echo '<td class="gj_td_ooo">OOO-</td>';
                        } else if($un_row_qry['availability_status'] == "4") { ?>
                          <td class="gj_td_rerv">
                            <?php  
                            $rerv_result_qry = mysql_query("SELECT tbl_checklist_history.*, tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_checklist_history.checklist_forin_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status = 'reserved'");
                            while($rev_row_qry = mysql_fetch_array($rerv_result_qry)) {
                              $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                              if(isset($rev_row_qry['history_to_date']) && $rev_row_qry['history_to_date'] ) {
                                $resv_exp = gw_date('Y-m-d',gw_strtotime($rev_row_qry['history_to_date']));
                                if(gw_rel($stv_chk_date , '>',  $resv_exp)) {
                                  echo '<a href="'.$add_deal_url.'" target="_blank" class="gj_sv_pce_dl">Place Deal</a>
                                    <p class="gj_not_rerv">Reserved Expired</p>';
                                } else {
                                  $rerv_url = WEB_URL . "booking/viewdetailedchecklistlead.php?id=".$rev_row_qry['checklist_forin_id'];
                                  echo '<a href="'.$rerv_url.'" target="_blank">'.$rev_row_qry['checklist_lead_id'].'</a>';

                                  if($rev_row_qry['checklist_name']) {
                                    echo '<p class="gj_cus_name fa fa-user"><span>'.$rev_row_qry['checklist_salutation'].' '.$rev_row_qry['checklist_name'].'</span></p>';
                                  } else if($rev_row_qry['guest_name']) {
                                    echo '<p class="gj_cus_name fa fa-user"><span>'.$rev_row_qry['checklist_salutation'].' '.$rev_row_qry['guest_name'].'</span></p>';
                                  }

                                  if($rev_row_qry['checklist_contact_no']) {
                                    echo '<p class="gj_cus_no fa fa-phone"><span>'.$rev_row_qry['checklist_contact_no'].'</span></p>';
                                  }
                                }
                              } else {
                                echo "Reserved";
                              }
                            }
                            ?>
                          </td>
                        <?php } else if($un_row_qry['availability_status'] == "5") {
                          echo '<td class="gj_td_inh">In House Guest</td>';
                        } else {
                          echo '<td></td>';
                        } ?>
                      <?php } 
                    } ?>
                  </tr>
                <?php } 
              }
            ?>
          </tbody>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
  </div>

  <div id="Occupancy_View" class="tab-pane fade">
    <?php 
      $ov_form_url = WEB_URL . "dashboard.php#Occupancy_View";
      $ov_date = gw_date('Y-m-d'); 
      $ov_srh_complex = '';
      $ov_srh_sub_divis = '';
      $ov_srh_unit = '';
      $ov_srh_unit_profie = '';
      $ov_srh_unit_status = '';
      $ov_week_array = [];
      $week_units = [];

      $ov_cpx_val = "All";
      $ov_sud_val = "All";
      $ov_upl_val = "All";

      if(isset($_GET['ov_date']) && $_GET['ov_date']) {
        $ov_date = gw_date('Y-m-d', gw_strtotime($_GET['ov_date']));
      }

      if(isset($_GET['ov_srh_complex']) && $_GET['ov_srh_complex']) {
        $ov_srh_complex = $_GET['ov_srh_complex'];

        $fil_buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info WHERE tbl_add_building_info.bldid=".$_GET['ov_srh_complex']);
        if($fil_buildrow = mysql_fetch_array($fil_buildings)){
          $ov_cpx_val = $fil_buildrow['name'];
        }
      }

      if(isset($_GET['ov_srh_sub_divis']) && $_GET['ov_srh_sub_divis']) {
        $ov_srh_sub_divis = $_GET['ov_srh_sub_divis'];

        $fil_sd_qry = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_floor_id = '".$_GET['ov_srh_sub_divis']."'");
        if($fil_sd_row = mysql_fetch_array($fil_sd_qry)){
          $ov_sud_val = $fil_sd_row['floor_no'];
        }
      }

      if(isset($_GET['ov_srh_unit']) && $_GET['ov_srh_unit']) {
        $ov_srh_unit = $_GET['ov_srh_unit'];
      }

      if(isset($_GET['ov_srh_unit_profie']) && $_GET['ov_srh_unit_profie']) {
        $ov_srh_unit_profie = $_GET['ov_srh_unit_profie'];

        $fil_un_pfl = mysql_query("SELECT * FROM unit_profiles WHERE unit_profiles.unit_profile_id=".$_GET['ov_srh_unit_profie']);
        if($fil_pfl_row = mysql_fetch_array($fil_un_pfl)){
          $ov_upl_val = $fil_pfl_row['profile_name'];
        }
      }

      if(isset($_GET['ov_srh_unit_status']) && $_GET['ov_srh_unit_status']) {
        $ov_srh_unit_status = $_GET['ov_srh_unit_status'];
      }

      $his_ststs = ['confirmed', 'reserved'];
      $his_ststs = gw_implode("','", $his_ststs);

      $avls_ststs = [0,2];
      $avls_ststs = gw_implode("','", $avls_ststs);

      $ts = gw_strtotime($ov_date);
      $start = (gw_num(gw_date('w', $ts)) == 0) ? $ts : gw_strtotime('next sunday', $ts);
      // $start = $ts;
      $ov_srt_date = gw_date('Y-m-d', $start);
      $ov_end_date = gw_date('Y-m-d', gw_strtotime('next saturday', $start));
      // $ov_week_array = array('Sun' => date('Y-m-d', $start), 'Mon' => date('Y-m-d', strtotime('next monday', $start)), 'Tue' => date('Y-m-d', strtotime('next tuesday', $start)), 'Wed' => date('Y-m-d', strtotime('next wednesday', $start)), 'Thu' => date('Y-m-d', strtotime('next thursday', $start)), 'Fri' => date('Y-m-d', strtotime('next friday', $start)), 'Sat' => date('Y-m-d', strtotime('next saturday', $start)));

      $period = new DatePeriod(
          new DateTime($ov_date),
          new DateInterval('P1D'),
          6
      );

      foreach ($period as $day)
      {
          $ov_week_array[$day->format('D')] = $day->format('Y-m-d');
      }
    ?>

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Occupancy View</h3>
      </div>
      <form action="<?php echo $ov_form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="ov_srh_complex">Complex :</label>
            <select id="ov_srh_complex" name="ov_srh_complex" class="gj_ov_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option <?php if(gw_eq($buildrow['bldid'] , $ov_srh_complex)) { echo "selected"; } ?> value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="ov_srh_sub_divis_hdn" value="<?php echo $ov_srh_sub_divis; ?>" class="gj_ov_srh_sub_divis_hdn">

            <label for="ov_srh_sub_divis">Sub Division :</label>
            <select id="ov_srh_sub_divis" name="ov_srh_sub_divis" class="gj_ov_srh_sub_divis form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <!-- <div class="form-group">
            <input type="hidden" name="ov_srh_unit_hdn" value="<?php echo $ov_srh_unit; ?>" class="gj_ov_srh_unit_hdn">

            <label for="ov_srh_unit">Unit :</label>
            <select id="ov_srh_unit" name="ov_srh_unit" class="gj_ov_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div> -->

          <div class="form-group">
            <label for="ov_srh_unit_profie">Unit Profile :</label>
            <select id="ov_srh_unit_profie" name="ov_srh_unit_profie" class="gj_ov_srh_unit_profie form-control">
                <option value="">Select Profile</option>
                  <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                  while($u_p_row = mysql_fetch_array($un_pf)){ ?>
                    <option <?php if(gw_eq($u_p_row['unit_profile_id'] , $ov_srh_unit_profie)) { echo "selected"; } ?> value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                  <?php } ?>
            </select>
          </div>

          <!-- <div class="form-group">
            <label for="ov_srh_unit_status">Status :</label>
            <select id="ov_srh_unit_status" name="ov_srh_unit_status" class="gj_ov_srh_unit_status form-control">
                <option value="">Select Status</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 1) { echo "selected"; } ?> value="1">AVAILABLE</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 2) { echo "selected"; } ?> value="2">Tenanted</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 3) { echo "selected"; } ?> value="3">OOO-</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 4) { echo "selected"; } ?> value="4">Reserved</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 5) { echo "selected"; } ?> value="5">In House Guest</option>
                
            </select>
          </div> -->

          <div class="form-group">
            <label for="ov_srh_complex">Date :</label>
            <input type="date" name="ov_date" value="<?php echo $ov_date; ?>" class="gj_ov_date form-control">
          </div>
          
          <input type="hidden" name="act_tab" value="Occupancy_View">

          <div class="form-group fars buttonrightclass">
            <input type="submit" value="Submit" class="btn btn-success ouis ppp"/>
          </div>

          <!-- <div class="form-group">
            <label for="ov_srh_unit_profie">Unit Profile :</label>
            <select id="ov_srh_unit_profie" name="ov_srh_unit_profie" class="gj_ov_srh_unit_profie form-control">
                <option value="">Select Profile</option>
                  <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                  while($u_p_row = mysql_fetch_array($un_pf)){ ?>
                    <option <?php if(gw_eq($u_p_row['unit_profile_id'] , $ov_srh_unit_profie)) { echo "selected"; } ?> value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                  <?php } ?>
            </select>
          </div> -->

          <!-- <div class="form-group">
            <label for="ov_srh_unit_status">Status :</label>
            <select id="ov_srh_unit_status" name="ov_srh_unit_status" class="gj_ov_srh_unit_status form-control">
                <option value="">Select Status</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 1) { echo "selected"; } ?> value="1">AVAILABLE</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 2) { echo "selected"; } ?> value="2">Tenanted</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 3) { echo "selected"; } ?> value="3">OOO-</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 4) { echo "selected"; } ?> value="4">Reserved</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 5) { echo "selected"; } ?> value="5">In House Guest</option>
                
            </select>
          </div> -->
        </div>
      </form>

      <div class="gj_occ_vw_div text-right">
        <button type="button" class="btn btn-info gj_ovw_mail" data-toggle="modal" data-target="#gj_ov_mail_pop">Email</button>
        <button type="button" class="btn btn-primary gj_ovw_prnt">Print</button>

        <div id="gj_ov_mail_pop" class="modal fade" role="dialog">
          <div class="modal-dialog">
              <!-- Modal content-->
              <div class="modal-content an_reson">
                  <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">Ã—</button>
                      <h4 class="modal-title">Send Mail on Occupancy View</h4>
                  </div>

                  <div class="modal-body gj_oosrbdy">
                      <form id="form_validation_ovm" action="" method="POST" class="form_validation_ovm" enctype="multipart/form-data">
                          <input type="email" name="ov_mail" class="gj_ov_mail" placeholder="Enter your Email">

                          <button type="button" class="btn btn-success gj_ovm_send">Send</button>
                      </form>
                  </div>

                  <div class="modal-footer">
                      <div class="row">
                          <div class="col-md-12">
                              <div class="gj_ce_but_div text-right">
                                  <button data-dismiss="modal" type="button" class="btn btn-primary">Close</button>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </div>

      <!-- <div class="gj_det_sv_color text-right">
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_avl">AVL</span> AVAILABLE</label>
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ten">TEN</span> Tenanted</label>
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_res">RES</span> Reserved</label>
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ooo">OOO</span> OOO-</label>
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_inh">INH</span> In House Guest</label>
      </div> -->

      <?php  
        $ov_com_qry = '';
        $ov_sud_qry = '';
        $ov_unt_qry = '';
        $ov_prf_qry = '';
        $ov_sts_qry = '';

        $Occupancy_perc = [];

        if(isset($ov_srh_complex) && $ov_srh_complex) {
          $ov_com_qry=" AND tbl_add_unit.building_id='".$ov_srh_complex."'";
        }

        if(isset($ov_srh_sub_divis) && $ov_srh_sub_divis) {
          $ov_sud_qry=" AND tbl_building_floor.building_floor_id='".$ov_srh_sub_divis."'";
        }

        /*if(isset($ov_srh_unit) && $ov_srh_unit) {
          $ov_unt_qry=" AND tbl_add_unit.uid='".$ov_srh_unit."'";
        }*/

        if(isset($_GET['ov_srh_unit_profie']) && $_GET['ov_srh_unit_profie']) {
          $ov_prf_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['ov_srh_unit_profie']."'";
        }

        /*if(isset($_GET['ov_srh_unit_status']) && $_GET['ov_srh_unit_status']) {
          $ov_sts_qry=" AND tbl_add_unit.availability_status='".$_GET['ov_srh_unit_status']."'";
        }*/
      ?>

      <div class="gj_occp_vw_sec" id="gj_occp_vw_sec">
        <div class="gj_filt_val text-center">
          <span class="gj_comx_f_val">Complex : <?php echo $ov_cpx_val; ?></span>
          <span class="gj_sudn_f_val">Sub Division : <?php echo $ov_sud_val; ?></span>
          <span class="gj_unpl_f_val">Unit Profile : <?php echo $ov_upl_val; ?></span>
        </div>

        <div class="gj_net_val_div1 text-center">
          <?php  
            $net_tt_avl_room = 0;
            $net_act_room = 0;
            $net_act_room_zz = [];

            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
            while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
              $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
              if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
                if(isset($net_act_room_zz[$ov_tot_rm_row['unit_id']]) && $net_act_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
                  $net_act_room_zz[$ov_tot_rm_row['unit_id']] = 1;
                  $net_act_room = gw_num($net_act_room) + 1;
                }
              }
            }

          ?>
          <div class="gj_net_act_rooms gj_net_cmn">Net Active Rooms : <?php echo $net_act_room; ?></div>

          <?php  
            $net_in_act_room = 0;
            $net_in_act_room_zz = [];

            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
            while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
              if(isset($net_in_act_room_zz[$ov_tot_rm_row['unit_id']]) && $net_in_act_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
                $net_in_act_room_zz[$ov_tot_rm_row['unit_id']] = 1;
                $net_in_act_room = gw_num($net_in_act_room) + 1;
              }
            }

          ?>
          <div class="gj_net_in_act_rooms gj_net_cmn">Net Inactive Rooms : <?php echo $net_in_act_room; ?></div>

          <?php  
            $net_ooo_room = 0;
            $net_ooo_room_zz = [];

            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
            while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
              if(isset($net_ooo_room_zz[$ov_tot_rm_row['unit_id']]) && $net_ooo_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
                $net_ooo_room_zz[$ov_tot_rm_row['unit_id']] = 1;
                $net_ooo_room = gw_num($net_ooo_room) + 1;
              }
            }

            $net_tt_avl_room = gw_num($net_act_room) - gw_num($net_in_act_room) - gw_num($net_ooo_room);
          ?>
          <div class="gj_net_ooo_rooms gj_net_cmn">Net OOO : <?php echo $net_ooo_room; ?></div>
        </div>

        <div class="gj_net_val_div2 text-center">
          <?php  
            $net_ten_room = 0;
            $net_ten_room_zz = [];
            $now=gw_date('Y-m-d', gw_strtotime($ov_date));

            $tenan_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
              $tenan_result = mysql_query($tenan_res_qry);
              while($tenan_row = mysql_fetch_array($tenan_result)){
                $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$tenan_row['call_checklist_id']);
                $row_history = mysql_fetch_array($result_history);

                $row_contract= array();
                if($row_history) {
                  $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                  $row_contract = mysql_fetch_array($result_contract);
                }

                if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                  if(isset($row_contract['contract_check_out']) && gw_rel($now , '<=',  gw_date('Y-m-d', gw_strtotime($row_contract['contract_check_out'])))) {
                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'");
                    if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                        $net_ten_room = gw_num($net_ten_room) + 1;
                      }
                    }
                  }
                }
              }

            /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2"); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $net_ten_room = $net_ten_room + 1;
                }
              }
            }*/

          ?>
          <div class="gj_net_ten_rooms gj_net_cmn">Tenanted : <?php echo $net_ten_room; ?></div>

          <?php  
            $net_rerv_room = 0;
            $net_rerv_room_zz = [];

            if(gw_rel(gw_date('Y-m-d') , '<=',  $ov_chk_date)) {
              $resv_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
              $rerv_result = mysql_query($resv_res_qry);
              while($resv_row = mysql_fetch_array($rerv_result)){
                $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$resv_row['call_checklist_id']);
                $row_history = mysql_fetch_array($result_history);

                if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") {
                  $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'");
                  if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                    if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                      $net_rerv_room = gw_num($net_rerv_room) + 1;
                    }
                  }
                }
              }
            }

            /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=4"); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $net_rerv_room = $net_rerv_room + 1;
                }
              }
            }*/

          ?>
          <div class="gj_net_rerv_rooms gj_net_cmn">Reserved : <?php echo $net_rerv_room; ?></div>

          <?php  
            $net_ooo_room = 0;
            $net_ooo_room_zz = [];

            $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3"); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $net_ooo_room = gw_num($net_ooo_room) + 1;
                }
              }
            }

          ?>
          <!-- <div class="gj_net_ooo_rooms gj_net_cmn">OOO- : <?php echo $net_ooo_room; ?></div> -->

          <?php  
            $net_inh_room = 0;
            $net_inh_room_zz = [];

            $inh_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
            $inh_result = mysql_query($inh_res_qry);
            while($inh_row = mysql_fetch_array($inh_result)){
              $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$inh_row['call_checklist_id']);
              $row_history = mysql_fetch_array($result_history);

              $row_contract= array();
              if($row_history) {
                $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                $row_contract = mysql_fetch_array($result_contract);
              }

              if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                if(isset($row_contract['inhouse_status']) && gw_num($row_contract['inhouse_status']) == 1) {
                  $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'");
                  if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                    if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                      $net_inh_room = gw_num($net_inh_room) + 1;
                    }
                  }
                }
              }
            }

            /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=5"); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $net_inh_room = $net_inh_room + 1;
                }
              }
            }*/

          ?>
          <div class="gj_net_inh_rooms gj_net_cmn">Inhouse : <?php echo $net_inh_room; ?></div>

          <?php  
            $net_avl_room = 0;
            $net_avl_room_zz = [];

            /*$avl_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
            $avl_result = mysql_query($avl_res_qry);
            while($avl_row = mysql_fetch_array($avl_result)){
              $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$avl_row['call_checklist_id']);
              $row_history = mysql_fetch_array($result_history);

              $row_contract= array();
              if($row_history) {
                $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                $row_contract = mysql_fetch_array($result_contract);
              }

              if(($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
                if(isset($row_contract['contract_check_out']) && $now > date('Y-m-d', strtotime($row_contract['contract_check_out']))) {
                  $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'");
                  if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                    if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                      $net_avl_room = $net_avl_room + 1;
                    }
                  }
                }
              } else if($row_contract['contract_extension'] == 2){
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                  $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                  if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                    $net_avl_room = $net_avl_room + 1;
                  }
                }
              }
            }*/

            /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=1"); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $net_avl_room = $net_avl_room + 1;
                }
              }
            }*/

            $net_avl_room = gw_num($net_tt_avl_room) - (gw_num($net_ten_room) + gw_num($net_rerv_room) + gw_num($net_inh_room));
          ?>
          <div class="gj_net_avl_rooms gj_net_cmn">Available : <?php echo $net_avl_room; ?></div>
        </div>

        <div class="gj_sty_vw_sec table-responsive anztablez ankadziepidz">
          <table class="table table-striped dt-responsive">
            <thead>
              <tr>
                <th class="gj_sv_hdng gj_ov_mon_yr">
                  <span><?php echo gw_date('M', gw_strtotime($ov_date)); ?></span>
                  <p><?php echo gw_date('Y', gw_strtotime($ov_date)); ?></p>
                </th>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $wakey => $wavalue) { 
                    /*$hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$wavalue."'";
                
                    $resultset = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_date_qry,$link);
                    while( $rows = mysqli_fetch_assoc($resultset) ) {
                      $week_units[$wavalue][] = $rows;
                    }*/
                    ?>

                    <?php if(gw_eq($ov_date , $wavalue)) { ?>
                      <th class="gj_sv_hdng gj_sv_curdate_th">
                        <span><?php echo $wakey; ?></span>
                        <p><?php echo gw_date('d', gw_strtotime($wavalue)); ?></p>
                      </th>
                    <?php } else { ?>
                      <th class="gj_sv_hdng">
                        <span><?php echo $wakey; ?></span>
                        <p><?php echo gw_date('d', gw_strtotime($wavalue)); ?></p>
                      </th>
                    <?php } ?>
                  <?php } 
                } ?>
              </tr>
            </thead>

            <tbody>
              <?php  
                $total_rooms = 0; 
                $tot_rm_result = mysql_query("SELECT COUNT(*) FROM tbl_add_unit");
                if($tot_rm_row = mysql_fetch_array($tot_rm_result)) {
                  $total_rooms = $tot_rm_row[0];
                }
              ?>              

              <!-- <tr>
                <td class="gj_sv_unt_clr">
                  <span>Total Rooms</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_total_rooms = 0;
                    $tot_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      if(isset($tot_rms[$ov_tot_rm_row['unit_id']]) && $tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_total_rooms = gw_num($ov_total_rooms) + 1;
                      }
                    }

                    if(isset($Occupancy_perc[$ov_chk_date]['tots']) && $Occupancy_perc[$ov_chk_date]['tots']) {
                      $Occupancy_perc[$ov_chk_date]['tots'] = gw_num($Occupancy_perc[$ov_chk_date]['tots']) + gw_num($ov_total_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['tots'] = $ov_total_rooms; 
                    }
                    ?>
                    <td><?php echo $ov_total_rooms; ?></td>
                  <?php } 
                } ?>
              </tr> -->

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Active Rooms</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_tt_act_rooms = 0;
                    $tt_tot_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                      if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
                        if(isset($tt_tot_rms[$ov_tot_rm_row['unit_id']]) && $tt_tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          $tt_tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                          $ov_tt_act_rooms = gw_num($ov_tt_act_rooms) + 1;
                        }
                      }
                    }

                    if(isset($Occupancy_perc[$ov_chk_date]['tt_avl']) && $Occupancy_perc[$ov_chk_date]['tt_avl']) {
                      $Occupancy_perc[$ov_chk_date]['tt_avl'] = gw_num($Occupancy_perc[$ov_chk_date]['tt_avl']) + gw_num($ov_tt_act_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['tt_avl'] = $ov_tt_act_rooms; 
                    }
                    ?>
                    <td><?php echo $ov_tt_act_rooms; ?></td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Inactive Rooms</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_ina_tt_rooms = 0;
                    $ina_tlt_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      if(isset($ina_tlt_rms[$ov_tot_rm_row['unit_id']]) && $ina_tlt_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $ina_tlt_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_ina_tt_rooms = gw_num($ov_ina_tt_rooms) + 1;
                      }
                    }
                    ?>
                    <td><?php echo $ov_ina_tt_rooms; ?></td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>OOO</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_tol_ooo_rooms = 0;
                    $tt_ooo_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      if(isset($tt_ooo_rms[$ov_tot_rm_row['unit_id']]) && $tt_ooo_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $tt_ooo_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_tol_ooo_rooms = gw_num($ov_tol_ooo_rooms) + 1;
                      }
                    }
                    ?>
                    <td><?php echo $ov_tol_ooo_rooms; ?></td>
                  <?php } 
                } ?>
              </tr> 

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Net Rooms</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_net_rooms = 0;
                    $ov_ntt_act_rooms = 0;
                    $ntt_tot_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                      if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
                        if(isset($ntt_tot_rms[$ov_tot_rm_row['unit_id']]) && $ntt_tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          $ntt_tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                          $ov_ntt_act_rooms = gw_num($ov_ntt_act_rooms) + 1;
                        }
                      }
                    }

                    $ov_ina_ntt_rooms = 0;
                    $ina_ntlt_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      if(isset($ina_ntlt_rms[$ov_tot_rm_row['unit_id']]) && $ina_ntlt_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $ina_ntlt_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_ina_ntt_rooms = gw_num($ov_ina_ntt_rooms) + 1;
                      }
                    }

                    $ov_ntol_ooo_rooms = 0;
                    $ntt_ooo_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      if(isset($ntt_ooo_rms[$ov_tot_rm_row['unit_id']]) && $ntt_ooo_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $ntt_ooo_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_ntol_ooo_rooms = gw_num($ov_ntol_ooo_rooms) + 1;
                      }
                    }

                    $ov_net_rooms = gw_num($ov_ntt_act_rooms) - gw_num($ov_ina_ntt_rooms) - gw_num($ov_ntol_ooo_rooms);

                    if(isset($Occupancy_perc[$ov_chk_date]['net_rms']) && $Occupancy_perc[$ov_chk_date]['net_rms']) {
                      $Occupancy_perc[$ov_chk_date]['net_rms'] = gw_num($Occupancy_perc[$ov_chk_date]['net_rms']) + gw_num($ov_net_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['net_rms'] = $ov_net_rooms; 
                    }
                    ?>
                    <td><?php echo $ov_net_rooms; ?></td>
                  <?php } 
                } ?>
              </tr>              

              <tr>
                <td colspan="8"></td>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Reserved</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_resv_rooms = 0;

                    if(gw_rel(gw_date('Y-m-d') , '<=',  $ov_chk_date)) {
                      $resv_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
                      $rerv_result = mysql_query($resv_res_qry);
                      while($resv_row = mysql_fetch_array($rerv_result)){
                        $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$resv_row['call_checklist_id']);
                        $row_history = mysql_fetch_array($result_history);

                        if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                              $ov_resv_rooms = gw_num($ov_resv_rooms) + 1;
                            }
                          }
                        }
                      }
                    }

                    /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=4".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
                    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                          $ov_resv_rooms = $ov_resv_rooms + 1;
                        }
                      }
                    }*/

                    if(isset($Occupancy_perc[$ov_chk_date]['resv']) && $Occupancy_perc[$ov_chk_date]['resv']) {
                      $Occupancy_perc[$ov_chk_date]['resv'] = gw_num($Occupancy_perc[$ov_chk_date]['resv']) + gw_num($ov_resv_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['resv'] = $ov_resv_rooms; 
                    }
                    ?>
                    <td>
                      <span class="gj_res_sts"><?php echo $ov_resv_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Tenanted</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $now=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_tenan_rooms = 0;

                    $tenan_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
                    $tenan_result = mysql_query($tenan_res_qry);
                    while($tenan_row = mysql_fetch_array($tenan_result)){
                      $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$tenan_row['call_checklist_id']);
                      $row_history = mysql_fetch_array($result_history);

                      $row_contract= array();
                      if($row_history) {
                        $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                        $row_contract = mysql_fetch_array($result_contract);
                      }

                      if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                        if(isset($row_contract['contract_check_out']) && gw_rel($now , '<=',  gw_date('Y-m-d', gw_strtotime($row_contract['contract_check_out'])))) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                              $ov_tenan_rooms = gw_num($ov_tenan_rooms) + 1;
                            }
                          }
                        }
                      }
                    }

                    /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
                    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                          $ov_tenan_rooms = $ov_tenan_rooms + 1;
                        }
                      }
                    }*/

                    if(isset($Occupancy_perc[$ov_chk_date]['tenan']) && $Occupancy_perc[$ov_chk_date]['tenan']) {
                      $Occupancy_perc[$ov_chk_date]['tenan'] = gw_num($Occupancy_perc[$ov_chk_date]['tenan']) + gw_num($ov_tenan_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['tenan'] = $ov_tenan_rooms; 
                    }
                    ?>
                    <td class="gj_td_tenx">
                      <span class="gj_ten_sts"><?php echo $ov_tenan_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Inhouse</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_inh_rooms = 0;

                    $inh_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
                    $inh_result = mysql_query($inh_res_qry);
                    while($inh_row = mysql_fetch_array($inh_result)){
                      $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$inh_row['call_checklist_id']);
                      $row_history = mysql_fetch_array($result_history);

                      $row_contract= array();
                      if($row_history) {
                        $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                        $row_contract = mysql_fetch_array($result_contract);
                      }

                      if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                        if(isset($row_contract['inhouse_status']) && gw_num($row_contract['inhouse_status']) == 1) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                              $ov_inh_rooms = gw_num($ov_inh_rooms) + 1;
                            }
                          }
                        }
                      }
                    }

                    /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=5".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
                    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                          $ov_inh_rooms = $ov_inh_rooms + 1;
                        }
                      }
                    }*/

                    if(isset($Occupancy_perc[$ov_chk_date]['inh']) && $Occupancy_perc[$ov_chk_date]['inh']) {
                      $Occupancy_perc[$ov_chk_date]['inh'] = gw_num($Occupancy_perc[$ov_chk_date]['inh']) + gw_num($ov_inh_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['inh'] = $ov_inh_rooms; 
                    }
                    ?>
                    <td class="gj_td_tenx">
                      <span class="gj_inh_sts"><?php echo $ov_inh_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr>

              <!-- <tr>
                <td class="gj_sv_unt_clr">
                  <span>OOO-</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_ooo_rooms = 0;
                    $tot_rms = []; 

                    $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
                    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                          $ov_ooo_rooms = gw_num($ov_ooo_rooms) + 1;
                        }
                      }
                    }

                    if(isset($Occupancy_perc[$ov_chk_date]['ooo']) && $Occupancy_perc[$ov_chk_date]['ooo']) {
                      $Occupancy_perc[$ov_chk_date]['ooo'] = gw_num($Occupancy_perc[$ov_chk_date]['ooo']) + gw_num($ov_ooo_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['ooo'] = $ov_ooo_rooms; 
                    }
                    ?>
                    <td class="gj_td_tenx">
                      <span class="gj_ooo_sts"><?php echo $ov_ooo_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr> -->

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Available Rooms</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $now=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_avl_rooms = 0;

                    /*$avl_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                    $avl_result = mysql_query($avl_res_qry);
                    while($avl_row = mysql_fetch_array($avl_result)){
                      $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$avl_row['call_checklist_id']);
                      $row_history = mysql_fetch_array($result_history);

                      $row_contract= array();
                      if($row_history) {
                        $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                        $row_contract = mysql_fetch_array($result_contract);
                      }

                      if(($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
                        if(isset($row_contract['contract_check_out']) && $now > date('Y-m-d', strtotime($row_contract['contract_check_out']))) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                              $ov_avl_rooms = $ov_avl_rooms + 1;
                            }
                          }
                        }
                      } else if($row_contract['contract_extension'] == 2){
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                            $ov_avl_rooms = $ov_avl_rooms + 1;
                          }
                        }
                      }
                    }*/

                    /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=1".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
                    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                          // if(isset($tot_rms[$ov_tot_rm_row['unit_id']]) && $tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          //   $tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                          //   $ov_avl_rooms = $ov_avl_rooms + 1;
                          // }
                        } else {
                          $ov_avl_rooms = $ov_avl_rooms + 1;
                        }

                        // if(isset($tot_rms[$ov_tot_rm_row['unit_id']]) && $tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        //   $tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                        //   $ov_avl_rooms = $ov_avl_rooms + 1;
                        // }
                      }
                    }*/

                    $ov_avl_rooms = 0;
                    $ov_avl_rooms = gw_num($Occupancy_perc[$ov_chk_date]['net_rms']) - (gw_num($Occupancy_perc[$ov_chk_date]['resv']) + gw_num($Occupancy_perc[$ov_chk_date]['tenan']) + gw_num($Occupancy_perc[$ov_chk_date]['inh']));

                    if(isset($Occupancy_perc[$ov_chk_date]['avl']) && $Occupancy_perc[$ov_chk_date]['avl']) {
                      $Occupancy_perc[$ov_chk_date]['avl'] = gw_num($Occupancy_perc[$ov_chk_date]['avl']) + gw_num($ov_avl_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['avl'] = $ov_avl_rooms; 
                    }
                    ?>
                    <td class="gj_td_tenx">
                      <span class="gj_avl_sts"><?php echo $ov_avl_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span></span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_ob_avl_rooms = 0;

                    /*$avl_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                    $avl_result = mysql_query($avl_res_qry);
                    while($avl_row = mysql_fetch_array($avl_result)){
                      $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$avl_row['call_checklist_id']);
                      $row_history = mysql_fetch_array($result_history);

                      $row_contract= array();
                      if($row_history) {
                        $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                        $row_contract = mysql_fetch_array($result_contract);
                      }

                      if(($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
                        if(isset($row_contract['contract_check_out']) && $now > date('Y-m-d', strtotime($row_contract['contract_check_out']))) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                              $ov_ob_avl_rooms = $ov_ob_avl_rooms + 1;
                            }
                          }
                        }
                      } else if($row_contract['contract_extension'] == 2){
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                            $ov_ob_avl_rooms = $ov_ob_avl_rooms + 1;
                          }
                        }
                      }
                    }

                    $ov_ob_resv_rooms = 0;

                    $resv_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                    $rerv_result = mysql_query($resv_res_qry);
                    while($resv_row = mysql_fetch_array($rerv_result)){
                      $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$resv_row['call_checklist_id']);
                      $row_history = mysql_fetch_array($result_history);

                      if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                            $ov_ob_resv_rooms = $ov_ob_resv_rooms + 1;
                          }
                        }
                      }
                    }*/

                    /*$ov_ctt_act_rooms = 0;
                    $tt_act_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                      if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
                        if(isset($tt_act_rms[$ov_tot_rm_row['unit_id']]) && $tt_act_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          $tt_act_rms[$ov_tot_rm_row['unit_id']] = 1;
                          $ov_ctt_act_rooms = $ov_ctt_act_rooms + 1;
                        }
                      }
                    } 

                    $ov_ctenan_rooms = 0;

                    $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
                    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                          $ov_ctenan_rooms = $ov_ctenan_rooms + 1;
                        }
                      }
                    }*/ ?>

                    <?php 
                      $ob_sts = 0;
                      $ob_sts = gw_num($Occupancy_perc[$ov_chk_date]['net_rms']) - (gw_num($Occupancy_perc[$ov_chk_date]['resv']) + gw_num($Occupancy_perc[$ov_chk_date]['tenan']) + gw_num($Occupancy_perc[$ov_chk_date]['inh']));
                      // $ob_sts = $ov_ob_avl_rooms - $ov_ob_resv_rooms;
                      if(gw_num($ob_sts) > 0) {
                        echo '<td class="gj_not_over_book"> </td>';
                      } else {
                        echo '<td class="gj_over_book">Over Booked ('.$ob_sts.')</td>';
                      }
                    ?>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Occupancy %</span>
                </td>

                <?php 
                $chk_weeks = [];

                if(gw_count($ov_week_array) != 0) {
                  foreach ($ov_week_array as $ovc_wakey => $ovc_wavalue) { 
                    $ovc_chk_date=gw_date('Y-m-d', gw_strtotime($ovc_wavalue));
                    gw_array_push($chk_weeks, $ovc_chk_date);
                  }
                  // print_r($Occupancy_perc);
                  if(isset($Occupancy_perc) && gw_count($Occupancy_perc) != 0) {
                    foreach ($Occupancy_perc as $opkey => $opvalue) {
                      if(gw_in_array($opkey, $chk_weeks)) {
                        $resv_val = 0;
                        $tena_val = 0;
                        $inho_val = 0;
                        $oooo_val = 0;
                        $avla_val = 0;
                        $tota_val = 0;
                        $tact_val = 0;
                        $netr_val = 0;

                        if(isset($opvalue['tots']) && $opvalue['tots']) {
                          $tota_val = $opvalue['tots'];
                        }

                        if(isset($opvalue['net_rms']) && $opvalue['net_rms']) {
                          $netr_val = $opvalue['net_rms'];
                        }

                        if(isset($opvalue['tt_avl']) && $opvalue['tt_avl']) {
                          $tact_val = $opvalue['tt_avl'];
                        }

                        if(isset($opvalue['resv']) && $opvalue['resv']) {
                          $resv_val = $opvalue['resv'];
                        }

                        if(isset($opvalue['tenan']) && $opvalue['tenan']) {
                          $tena_val = $opvalue['tenan'];
                        }

                        if(isset($opvalue['inh']) && $opvalue['inh']) {
                          $inho_val = $opvalue['inh'];
                        }

                        if(isset($opvalue['ooo']) && $opvalue['ooo']) {
                          $oooo_val = $opvalue['ooo'];
                        }

                        if(isset($opvalue['avl']) && $opvalue['avl']) {
                          $avla_val = $opvalue['avl'];
                        }

                        // $tot_occ = (($tena_val + $inho_val) / ($tota_val - $oooo_val)) * 100;
                        // $tot_occ = (($tena_val) / ($tact_val - $inho_val)) * 100;
                        $tot_occ = (gw_div((gw_num($tena_val) + gw_num($inho_val)) , ($netr_val))) * 100;
                        $tot_occ = gw_number_format((float)$tot_occ, 2, '.', '') .'%'; 

                        echo '<td><span class="gj_occpan">'.$tot_occ.'</span></td>';
                      }
                    }
                  }
                } else { ?>
                  <td><span class="gj_occpan_1">0.00%</span></td>
                  <td><span class="gj_occpan_2">0.00%</span></td>
                  <td><span class="gj_occpan_3">0.00%</span></td>
                  <td><span class="gj_occpan_4">0.00%</span></td>
                  <td><span class="gj_occpan_5">0.00%</span></td>
                  <td><span class="gj_occpan_6">0.00%</span></td>
                  <td><span class="gj_occpan_7">0.00%</span></td>
                <?php } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Net Occupancy %</span>
                </td>

                <?php 
                $chk_weeks = [];

                if(gw_count($ov_week_array) != 0) {
                  foreach ($ov_week_array as $ovc_wakey => $ovc_wavalue) { 
                    $ovc_chk_date=gw_date('Y-m-d', gw_strtotime($ovc_wavalue));
                    gw_array_push($chk_weeks, $ovc_chk_date);
                  }
                  // print_r($Occupancy_perc);
                  if(isset($Occupancy_perc) && gw_count($Occupancy_perc) != 0) {
                    foreach ($Occupancy_perc as $opkey => $opvalue) {
                      if(gw_in_array($opkey, $chk_weeks)) {
                        $resv_val = 0;
                        $tena_val = 0;
                        $inho_val = 0;
                        $oooo_val = 0;
                        $avla_val = 0;
                        $tota_val = 0;
                        $tact_val = 0;
                        $netr_val = 0;

                        if(isset($opvalue['tots']) && $opvalue['tots']) {
                          $tota_val = $opvalue['tots'];
                        }

                        if(isset($opvalue['net_rms']) && $opvalue['net_rms']) {
                          $netr_val = $opvalue['net_rms'];
                        }

                        if(isset($opvalue['tt_avl']) && $opvalue['tt_avl']) {
                          $tact_val = $opvalue['tt_avl'];
                        }

                        if(isset($opvalue['resv']) && $opvalue['resv']) {
                          $resv_val = $opvalue['resv'];
                        }

                        if(isset($opvalue['tenan']) && $opvalue['tenan']) {
                          $tena_val = $opvalue['tenan'];
                        }

                        if(isset($opvalue['inh']) && $opvalue['inh']) {
                          $inho_val = $opvalue['inh'];
                        }

                        if(isset($opvalue['ooo']) && $opvalue['ooo']) {
                          $oooo_val = $opvalue['ooo'];
                        }

                        if(isset($opvalue['avl']) && $opvalue['avl']) {
                          $avla_val = $opvalue['avl'];
                        }

                        // $tot_occ = (($tena_val + $inho_val) / ($tota_val - $oooo_val)) * 100;
                        // $tot_occ = (($tena_val) / ($tact_val - $inho_val)) * 100;
                        // $net_occ = (($tena_val) / ($netr_val - $inho_val)) * 100;
                        $net_occ = (gw_div(($tena_val) , ($netr_val))) * 100;
                        $net_occ = gw_number_format((float)$net_occ, 2, '.', '') .'%'; 

                        echo '<td><span class="gj_occpan">'.$net_occ.'</span></td>';
                      }
                    }
                  }
                } else { ?>
                  <td><span class="gj_occpan_1">0.00%</span></td>
                  <td><span class="gj_occpan_2">0.00%</span></td>
                  <td><span class="gj_occpan_3">0.00%</span></td>
                  <td><span class="gj_occpan_4">0.00%</span></td>
                  <td><span class="gj_occpan_5">0.00%</span></td>
                  <td><span class="gj_occpan_6">0.00%</span></td>
                  <td><span class="gj_occpan_7">0.00%</span></td>
                <?php } ?>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <!-- /.box-body -->
    </div>
  </div>
</div>
</section>

<script>
  $( "#dropdown" ).select2();
  $( function() {
    
    $( "#slider-range" ).slider({
      range: true,
      min: <?php echo $minprices ?>,
      max: <?php echo $maxprices ?>,
      values: [<?php echo $minprices ?>, <?php echo $maxprices ?> ],
      slide: function( event, ui ) {
        $( "#amount" ).html( "$" + ui.values[ 0 ] + " - $" + ui.values[ 1 ] );
        searchresults();
      }
    });
    $( "#amount" ).html( "$" + $( "#slider-range" ).slider( "values", 0 ) +
      " - $" + $( "#slider-range" ).slider( "values", 1 ) );

  } );


</script>

<script type="text/javascript">
    var usr_table=$('.usr_table').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

    $('#srh_complex').on( 'change', function () {
      // alert(this.value);
        usr_table
            .columns( 1 )
            .search( this.value )
            .draw();
    } );

    /*$('.gj_sv_srh_complex').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_srh_unit_profie').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_srh_unit_status').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_date').on( 'change', function () {
      $(this).closest('form').submit();
    } );*/


    /*$('.gj_ov_srh_complex').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_ov_date').on( 'change', function () {
      $(this).closest('form').submit();
    } );*/
</script>

<?php if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Stay_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Stay_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Stay_View_id").addClass("active");
  </script>
<?php } else if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Status_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Status_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Status_View_id").addClass("active");
  </script>
<?php } else if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Occupancy_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Occupancy_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Occupancy_View_id").addClass("active");
  </script>
<?php } ?>

<script>
  $('body').on('click', '.gj_ovw_prnt', function(){
    var printContents = document.getElementById('gj_occp_vw_sec').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#stv_srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#stv_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#stv_srh_sub_divis', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#stv_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#stv_srh_complex').val()) {
      var buildid = $('#stv_srh_complex').val();
      var floor = $('.gj_stv_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#stv_srh_sub_divis').html(data);
          
          if($('.gj_stv_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_stv_srh_sub_divis_hdn').val();
            var unit = $('.gj_stv_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#stv_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#sv_srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#sv_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#sv_srh_sub_divis', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#sv_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#sv_srh_complex').val()) {
      var buildid = $('#sv_srh_complex').val();
      var floor = $('.gj_sv_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#sv_srh_sub_divis').html(data);
          
          if($('.gj_sv_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_sv_srh_sub_divis_hdn').val();
            var unit = $('.gj_sv_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#sv_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#ov_srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#ov_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#ov_srh_sub_divis', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#ov_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#ov_srh_complex').val()) {
      var buildid = $('#ov_srh_complex').val();
      var floor = $('.gj_ov_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#ov_srh_sub_divis').html(data);
          
          if($('.gj_ov_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_ov_srh_sub_divis_hdn').val();
            var unit = $('.gj_ov_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#ov_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $('body').on('click', '.gj_ovm_send', function(){
      if($('.gj_ov_mail').val()) {
        var mail = $('.gj_ov_mail').val();

        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/mail_send_occupancy_view.php"; ?>',
          
          data: {mail : mail, type : 'mail_send_occupancy_view'},
          dataType:"json",
          success: function(data){
            if(data == 1) {
              alert('Mail Send successfully!');
              $('.gj_ov_mail').val('');
            } else {
              alert('Mail Send failed!');
            }    

            $('#gj_ov_mail_pop').modal('hide');
          },     
        });
      }
  });
</script>


<!-- /.content -->
<?php include('footer.php'); ?>

<?php } ?>
<!-- <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>calen_asset/css/calendar.css"> -->


<!-- <script src="<?php echo WEB_URL; ?>calen_asset/js/calendar.js"></script> -->
<!-- <script src="<?php echo WEB_URL; ?>calen_asset/js/events.js"></script> -->

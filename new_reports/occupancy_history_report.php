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


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Occupancy History Report'",$link);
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

$form_url = WEB_URL . "new_reports/occupancy_history_report.php";
$occp_name="<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_".gw_date('dmY')."_occupancy_history_report.doc";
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
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
    </style>
<section class="content-header">
  <h1 style="margin-left:40px;">Occupancy History Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/occupancy_history_report.php">Report</a></li>
    <li class="active">Occupancy History Report</li>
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
        <h3 class="box-title">Occupancy History Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/occupancy_history_report.php">Occupancy History Report</a></li>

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
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" style="padding:5px 25px; display:flex; justify-content:center;">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; width:50%;  " >
          <!-- <div class="form-group">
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
          </div> -->
          
          <!-- <div class="form-group">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div> -->

          <div class="table-form-inp">
            <label for="gj_srh_date">Date :</label>
            <input type="date" id="gj_srh_date" name="srh_date" value="<?php if(isset($_GET['srh_date']) && $_GET['srh_date']){ echo $_GET['srh_date']; } ?>" class="gj_srh_date form-control">
          </div>


          <div class="dash-inp-bx fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn  ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <div class="row" style="padding:5px 25px;">
        <div class="col-md-12">
          <div class="gj_rev_rep_dwn_btns">
            <!-- <a class="btn btn-primary gj_recrep_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a>  -->

            <!-- <a class="btn btn-primary gj_recrep_pdf" title="PDF" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="PDF">PDF</a> -->

            <a class="btn btn-primary gj_recrep_doc pull-right" title="Download Word" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Download Word">Download</a> 
          </div>
        </div>
      </div>

    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';

        /*if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }*/

        if(isset($_GET['srh_date']) && $_GET['srh_date']){
          // $hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$_GET['srh_date']."'";
          $hs_date_qry=" AND occupancy_history.his_date='".$_GET['srh_date']."'";
        }
        
        $tot_occs = 0;
        $tot_tent = 0;
        $res_arr = [];

        // print_r($res_arr);die();
      ?>

      <div class="gj_tot_occpan_div" id="gj_tot_occpan_div">
        <!--<p class="gj_recrep_title"></p>-->

        <?php  
          $avl = 0; 
          $ten = 0; 
          $ooo = 0; 
          $rerv = 0; 
          $inh = 0; 
          
          
        $user = '';
        if(gw_num($role_qu['asigned_role_id']) == 15){
        $user = " AND occupancy_history.user_id= '".$role_qu['user_id']."'";    
        } 
        if(gw_num($role_qu['role_id']) == 15){
                $user = " AND occupancy_history.user_id= '".$user_id."'";
                }
                
          $result_qry = mysql_query("SELECT occupancy_history.* FROM occupancy_history WHERE occupancy_history.occ_his_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry.$user); ?>

         <div style=" border-top:1px solid #ccc;">
              <table class="table sakotable_x_gj table-bordered table-striped dt-responsive" style="">
            <thead>
                
            </thead>
            <tbody>
                <?php while($row_qry = mysql_fetch_array($result_qry)){ ?>
                  <tr>
                    <td>
                      <p class="gj_occp_complex">
                      <?php echo $row_qry['complex']; ?>
                      
                      <span class="gj_occp_time pull-right">
                        <?php  
                        if(isset($row_qry['his_date']) && $row_qry['his_date']){
                          echo gw_date('d F Y', gw_strtotime($row_qry['his_date']));
                        } else {
                          echo '------';
                        }
                        ?>
                      </span>
                    </p>

                    <ul class="gj_occp_ul">
                      <li>
                        <p>
                          <span>Total Units (Active)</span>
                          <span><?php if(isset($row_qry['total_units']) && $row_qry['total_units']){ echo $row_qry['total_units']; } else { echo $row_qry['total_units'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Available)</span>
                          <span><?php if(isset($row_qry['unit_avil']) && $row_qry['unit_avil']){ echo $row_qry['unit_avil']; } else { echo $row_qry['unit_avil'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Tenanted)</span>
                          <span><?php if(isset($row_qry['unit_tenan']) && $row_qry['unit_tenan']){ echo $row_qry['unit_tenan']; } else { echo $row_qry['unit_tenan'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Maintenance OOO)</span>
                          <span><?php if(isset($row_qry['unit_ooo']) && $row_qry['unit_ooo']){ echo $row_qry['unit_ooo']; } else { echo $row_qry['unit_ooo'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Reserved)</span>
                          <span><?php if(isset($row_qry['unit_reserve']) && $row_qry['unit_reserve']){ echo $row_qry['unit_reserve']; } else { echo $row_qry['unit_reserve'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Inhouse)</span>
                          <span><?php if(isset($row_qry['unit_inh']) && $row_qry['unit_inh']){ echo $row_qry['unit_inh']; } else { echo $row_qry['unit_inh'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Occupancy </span>
                          <span>
                            <?php 
                              echo gw_number_format((float)$row_qry['total_occupan'], 2, '.', '') .'% Occupancy'; 
                            ?>                        
                          </span>
                        </p>
                      </li>
                    </ul>
                    </td>
                  </tr>
              <?php } ?>
            </tbody>
          </table>  
         </div>        
      </div>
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

  var ttttt = "";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  if($('.gj_tot_occpan_div').text()) {
    // ttttt+='</br>'+$('.gj_tot_occpan_div').text();
    // bot_msg=$('.gj_tot_occpan_div').text();
  }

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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_occupancy_history_report";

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

  $('body').on('click', '.gj_recrep_doc', function(event){
    exportHTML();
  });

  function exportHTML(){
    $('.gj_recrep_title').text(ttttt);
     var header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' "+
          "xmlns:w='urn:schemas-microsoft-com:office:word' "+
          "xmlns='http://www.w3.org/TR/REC-html40'>"+
          "<head><meta charset='utf-8'><title>Contract</title></head><body>";
     var footer = "</body></html>";
     var sourceHTML = header+document.getElementById("gj_tot_occpan_div").innerHTML+footer;
     
     var source = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(sourceHTML);
     var fileDownload = document.createElement("a");
     document.body.appendChild(fileDownload);
     fileDownload.href = source;
     fileDownload.download = '<?php echo $occp_name; ?>';
     fileDownload.click();
     document.body.removeChild(fileDownload);
     $('.gj_recrep_title').text('');
  }
</script>

<?php include('../footer.php'); ?>

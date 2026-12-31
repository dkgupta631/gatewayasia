<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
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
<style>
    @media print {
  body * {
    visibility: hidden;
  }
  #section-to-print, #section-to-print * {
    visibility: visible;
  }
  #section-to-print {
    position: absolute;
    left: 0;
    top: 0;
  }
}
</style>
<section class="content sr_lo_sec">
    <div class="box-body sr_lo_body">
            <div class="row">
                <div class="col-md-12">
                    <div class="total_loan_calculators">
                        
                        
                         <div class="sr_lo_img">
            <span class="logo-lg"><img src="<?php echo WEB_URL; ?>img/286-x-98.png" style="max-width: 150px;"></span> </a>
        </div>
        <div class="sr_lo_con table-responsive">
            <button class="btn btn-primary winpribtnz" onclick="window.print()">Print</button>
            <table class="table table-striped ">
                <?php
                $id=$_GET["id"];
                $res_qry = "SELECT a.*,b.floor_no,b.fid,u.unit_no, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit as u on u.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id=$id".$hs_sts_qry.$hs_type_qry.$show_type_qry.$hs_uno_qry.$hs_cno_qry.$hs_del_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_gun_qry.$con_notification_sts." and $_g_cmplx_qry order by a.call_checklist_id DESC";
                $result = mysql_query($res_qry);
                while($row = mysql_fetch_array($result)){
                    $is_adj = 0;
                    $result_adj = mysql_query("SELECT * FROM receipt_adjustment WHERE lead_id = ".$row['call_checklist_id']);
                    if($row_adj = mysql_fetch_array($result_adj)) {
                      $is_adj = 1;
                    }
          
                    $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit as u on u.uid=a.history_unit WHERE a.checklist_forin_id = ".$row['call_checklist_id']);
                    $row_history = mysql_fetch_array($result_history);
          
                    $row_contract= array();
                    if($row_history) {
                      $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                      $row_contract = mysql_fetch_array($result_contract);
                    
                        // print_r($row_history['history_status']);
                    }?>
               
                            <tr>
                                <th>Deal Name</th>
                                 <th>Contract Id:</th>
                                <th>Customer Id:</th>
                            </tr>
                            <tr>
                               
                                <td> <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>
                                <td> <?php  
                                    if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                                    }

                                    if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                                        $now_time = time(); // or your date as well
                                        $con_exp = gw_strtotime($row_contract['contract_check_out']);
                                        $exp_con = gw_num($con_exp) - gw_num($now_time);
                                        $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                                        echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                                    }
                                    ?>
                                </td>
                                
                                 <td><?php echo $row['call_checklist_id']; ?></td>
                                 
                            </tr> 
                <?php }?>
            </table>
        </div>
        <div class="sr_lo_calc">
        <h4 class="calloanhaltor">Loan Calculator</h5>
                <!-- Calling Calculate function defined in app.js -->
                <divc class="row">
                    <div class="col-md-3">
                        <div class="diplong">
                              <p>Amount ($)       :
                                 <input id="sr_amount" type="number" required>
                             </p>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="diplong">
                             <p>Interest Rate   :
                    <input id="sr_rate" type="number" required>
                </p>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="diplong">
                            
                <p>Months to Pay :
                    <input id="sr_months" type="number" required>
                </p>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="diplong">
                              <button class="btn btn-primary dipgenzate"  onclick="loan_reducer()">GENERATE</button>
                        </div>
                    </div>
                    
                </divc>
               
            
               
            
              
        </div>
        <div class="sr_calc_table table-responsive">
            <table class="table table-striped table-bordered" id="section-to-print">
                <thead>
                    <tr>
                        <th>Periods</th>
                        <th>Principal</th>
                        <th>Payment</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody id="sr_loan_body">

                </tbody>
            </table>
        </div>
        
                        
                    </div>
                </div>
            </div>
       
    </div>
</section>
<script>
    function loan_reducer() {
  
  // Extracting value in the amount 
  // section in the variable
  const amount = document.querySelector("#sr_amount").value;

  // Extracting value in the interest
  // rate section in the variable
  const rate = document.querySelector("#sr_rate").value;

  // Extracting value in the months 
  // section in the variable
  const months = document.querySelector("#sr_months").value;
  
  var r=rate/12/100;
    // Calculating interest per month
    var duration=Math.pow((1+r),months);
   const interest = (amount*r)/months;
        
    // Calculating total payment
    const total = ((amount/months)+interest).toFixed(2);

  j=amount;
  
  $("#sr_loan_body").html("");
  for(let i=1; i<=months; i++){
    
    $("#sr_loan_body").append('<tr>\
      <td>'+i+'</td>\
      <td>'+j+'</td>\
      <td>'+total+'</td>\
      <td>'+(j=Math.max(0, (j-total).toFixed(2)))+'</td>\
      </tr>');
  }
  
} 
</script>
<?php include('../footer.php'); ?>
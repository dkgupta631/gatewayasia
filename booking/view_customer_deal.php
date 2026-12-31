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
<?php

$srh_show_type = "";
if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") {
  $srh_show_type = "Deal";
}else{
    $srh_show_type = "Lead";
}

$show_type_qry=" AND a.direct_deal=1";

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$voidinfo = 'none';
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }
}

?>
<?php 

$cname=$_GET['cname'];

?>
<div style="text-align:right;position: relative;left: -19px;">
 <a href='<?php echo WEB_URL. 'booking/add_deal.php?name='. $_GET['cname'] ?> ' class="btn btn-primary">ADD DEAL</a>   
</div>

<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
    <p>Name : <?php echo $cname ?></p>
    <table class="table checklists table-bordered table-striped dt-responsive">
        <thead>
            <tr>
                <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
                <!--<th></th>-->
                <th>Name</th>
                <th>Contact No </th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit No</th>
                <th>Reservation No</th>
                <th>Reserve From</th>
                <th>Reserve To</th>
                <th>Agent</th>
                <th>Contact NO</th>
                <!--<th>Available Credits</th>       -->
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="searchchecklist">
            <?php
                $res_qry = "SELECT a.*,b.floor_no,b.fid,u.unit_no, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit as u on u.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.checklist_name='$cname'".$hs_sts_qry.$hs_type_qry.$show_type_qry.$hs_uno_qry.$hs_cno_qry.$hs_del_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_gun_qry.$con_notification_sts." and $_g_cmplx_qry order by a.call_checklist_id DESC";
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
                }

                $now = gw_date('Y-m-d');
                $now_7 = gw_date('Y-m-d',gw_strtotime('-7 days',gw_strtotime($row_contract['contract_check_out']))); ?>
                <tr>
                    <!--<td class="gj_deal_active">-->
                    <!--  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>-->

                      <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                    <!--  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>-->

                    <!--  <?php if(gw_num($row_history['reserve_status']) == 2){echo '<span class="badge badge-pill badge-danger gj_reservecan_badge">Reserved Cancel</span>';} ?>-->
                    <!--</td>-->
                      
                    <td>
                      <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                      
                    </td>
                    <td>
                        <p>
                        <?php  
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
                      </p>
                    </td>

                    <td>
                        <?php echo $row['complex']; ?>
                    </td>

                    <td>
                        <?php echo $row['flr_no']; ?>
                    </td>

                    <td>
                        <?php echo $row['unit_no']; ?>
                    </td>

                    <td>
                      <?php echo $row_history['reservation_no']; ?>
                     </td>
                        
                     <td>
                        <?php echo gw_date('d-m-Y', gw_strtotime($row_history['history_date'])); ?>

                        <p>
                            <?php  
                            if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                                $now_time = time(); // or your date as well
                                $rev_exp = gw_strtotime($row_history['history_to_date']);
                                $exp_rev = gw_num($rev_exp) - gw_num($now_time);
                                $exp_rev = gw_round(gw_div($exp_rev , (60 * 60 * 24)));
                                echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_rev.' Days(s)</span>';
                            }
                            ?>
                        </p>
                     </td>

                     <td>
                        <?php echo gw_date('d-m-Y', gw_strtotime($row_history['history_to_date'])); ?>
                        <p>
                            <?php  
                            if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                                $rev_now = gw_date('Y-m-d');
                                $resv_exp = gw_date('Y-m-d',gw_strtotime($row_history['history_to_date']));
                                if(gw_rel($resv_exp , '<',  $rev_now)) {
                                echo '<span class="badge badge-pill badge-danger label-danger">Expired</span>';
                                echo '<button type="button" data-uid="'.$row_history['history_unit'].'" data-his_id="'.$row_history['checlist_his_id'].'" class="btn btn-warning gj_btn_archive">Archive</button>';
                                }
                            }
                            ?>
                        </p>
                     </td>

                    <td><?php if($agent==null){echo "Not selected";}else{echo $agent;} ?></td>

                    <td><?php echo $row['checklist_contact_no']; ?></td>

                    <!--<td>-->
                      <?php  
                        // if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                        //   echo "$ ".$row_contract['available_credit_limit'];
                        // } else {
                        //   echo "-----";
                        // }
                      ?>
                    <!--</td> -->

                    <td> 
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                            
                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents" target="_blank">Documents</a>
 
                        <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                            <?php if(isset($row_history['history_unit']) && $row_history['history_unit']) { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?reserved=1&id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contracts" target="_blank">Generate Contract</a>
                            <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);" data-original-title="Please set Unit, then Generate Contract" target="_blank">Generate Contract</a>
                            <?php } ?>
                            <?php } else { ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract" target="_blank">View Contracts</a>
                            <?php } ?>

                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices" target="_blank">Invoices</a>

                            <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts" target="_blank">Receipts</a>

                            <?php if(gw_num($is_adj) == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts" target="_blank">Adjustment Receipts</a>
                            <?php } ?>

                            <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/folio_summary.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Folio Summary" target="_blank">Folio Summary</a>

                            <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/item_summary.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Item Summary" target="_blank">Item Summary</a>

                            <?php if($row_history['history_status'] != "reserved") { ?>
                                
                            <?php } else { ?>
                                <?php if(gw_num($row_history['reserve_status']) == 1) { ?>
                                    <a class="btn btn-primary gj_reserv_cancel" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Cancel">Cancel</a>

                                    <a class="btn btn-warning gj_deal_confirm" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Check In">Check In</a>
                                  <?php } else { ?>
                                    <a class="btn btn-primary gj_reserv_react" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Reactivate">Reactivate</a>
                                  <?php } ?>

                                  <?php  
                                    if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                                      $rev_now = gw_date('Y-m-d');
                                      $resv_exp = gw_date('Y-m-d',gw_strtotime($row_history['history_to_date']));
                                      if(gw_rel($resv_exp , '<',  $rev_now)) { ?>
                                        <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?renew=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Renew">Renew</a>
                                      <?php }
                                    }
                                  ?>
                                <?php } ?>
                              
                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History" target="_blank">Lead History</a>

                                <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan" target="_blank">Call Plan</a>
                    </td>  

                </tr>
              
            <?php } ?>
        </tbody>
    </table>
     
</section>
<script>
    var tablecheck=$('.checklists').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
</script>

<?php include('../footer.php'); ?>
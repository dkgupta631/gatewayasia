<?php require_once __DIR__ . '/php_compat.php'; 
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
include('header.php');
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

$data=$_GET['data'];
    ?>
<section class="content sr_cl_sec">
    <div class="box-body sr_cl_body">
        <div class="sr_cl_tab table-responsive">
            <table class="table table-bordered table-striped sr_user_table">
                <thead>
                    <tr>
                        <th>Sl.No</th>
                       <!-- <th>Plan</th>-->
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact No</th>
                        <th>Agent</th>
                        <th>Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="filter_body">
                    <?php
                    $res_qry = "SELECT a.*,b.floor_no,b.fid,u.unit_no, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit as u on u.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.group_name='$data'".$hs_sts_qry.$hs_type_qry.$show_type_qry.$hs_uno_qry.$hs_cno_qry.$hs_del_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_gun_qry.$con_notification_sts." and $_g_cmplx_qry order by a.call_checklist_id DESC";
                    $result = mysql_query($res_qry);
                    $i=1;
                    while($row = mysql_fetch_array($result)){
                       
                        $agency= mysql_query("SELECT floor_no FROM tbl_add_agency WHERE fid =".$row['agency']);
                        while($row1 = mysql_fetch_array($agency)){
                            $agent=($row1["floor_no"]);
                        }
                       ?>
                        <tr>
                            <td><?php echo $i++?></td>
                          <!--  <td>plan</td>-->
                            <td><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>
                            <td><?php echo $row['checklist__email']; ?></td>
                            <td><?php echo $row['checklist_contact_no'];?></td>
                            <td><?php if($agent==null){echo "Not selected";}else{echo $agent;} ?></td>
                            <td <?php if(gw_num($row["direct_deal"])==2){echo "style='background-color:orange; color:white'";}else{ echo "style='background-color:green; color:white'";} ?>><?php if(gw_num($row["direct_deal"])==2){echo "Lead"; }else{echo "Deal";} ?></td>
                            <td><?php echo $row["checklist_status"]; ?> </td>
                        </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>

       
    </div>
</section>
<script>
    $('.sr_user_table').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
</script>

<?php include('../footer.php'); ?>
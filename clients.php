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
    ?>
    
    <style>
        .dt-none .dataTables_wrapper{
            overflow-x:scroll !important;
        }
        
       .dt-none .dataTables_wrapper::-webkit-scrollbar {
  width: 10px;
  /*height:3px;*/
}

/* Track */
.dt-none .dataTables_wrapper::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px grey; 
  border-radius: 10px;
}
 
/* Handle */
.dt-none .dataTables_wrapper::-webkit-scrollbar-thumb {
  background: #3e618c; 
  border-radius: 10px;
}
/*table tr td:last-child{*/
/*    display:flex !important;*/
/*}*/

    </style>
<section class="content sr_cl_sec">
    <div class="sr_cl_body margin-top-50">
        <div class="sr_cl_filt row" style="margin:20px 0">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3" style="padding-left:0;">
                        <div class="row">
                            <div class="col-md-12">
                                <label for="filter">Filter By Type</label>
                                <select name="" class="form-control" id="type_selector">
                                    <option value="1">All</option>
                                    <option value="2">Lead</option>
                                    <option value="1">Deal</option>
                                </select>
                            </div>
                            
                        </div>
                    </div>
                                  <div class="col-md-3">
    <label for="filter">Filter By Building</label>
    <select name="buildingDropdown" id="buildingDropdown" class="form-control" onchange="filterByBuilding()">
        <option value="">-- All Buildings --</option>
        <?php
        if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids'])) {
            $building_ids = $_SESSION['building_ids'];
            $buildings = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                      WHERE b.bldid IN (" . gw_implode(',', gw_array_unique($building_ids)) . ") 
                                      ORDER BY b.bldid ASC", $link);
            while ($building = mysql_fetch_array($buildings)) { ?>
                <option value="<?php echo $building['bldid']; ?>" 
                        <?php echo (isset($_GET['building_id']) && gw_eq($_GET['building_id'] , $building['bldid'])) ? 'selected' : ''; ?>>
                    <?php echo $building['name']; ?>
                </option>
            <?php }
        } else {
            echo '<option value="">No buildings available</option>';
        }
        ?>
    </select>
</div>
                    <div class="col-md-5">
                        <div class="row">
                            <div class="col-md-7">
                                <label for="search">Search By Name/Email/Phone:</label>
                                <input type="text" class="form-control" id="sr_name_box" placeholder="Search by name/email/phone">
                            </div>
                            
                            <div class="col-md-3">
                                <button class="btn btn-primary" id="sr_na_ema_search" style="margin-top:25px;">Search</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" style="display:none">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="search">Search By Contract Id:</label>
                            </div>
                            <div class="col-md-5">
                                <input type="text" class="form-control" id="sr_search_phone_box" placeholder="Search by contract id">
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-primary" id="sr_search_phone" > Search</button>
                            </div>
                        </div>
                    </div>
      

                </div>
            </div>
        </div>
        <div class="box-body bdr-0 input-main bdr-table dt-none   sr_cont_tab"  style="padding-bottom:10px !important; ">
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center bdr-table tble-cstm" style="margin-bottom:0;">
                    <thead>
                        <tr>
                            <th>Total Active Leads</th>
                            <th>Total Active Deals</th>
                           <!-- <th>Rental Deals</th>
                            <th>Hotel Deals </th>-->
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <?php 
                                    $tlead= mysql_query("SELECT COUNT('call_checklist_id') FROM tbl_call_checklist WHERE direct_deal=2 AND checklist_status='active'",$link);
                                    $row = mysql_fetch_array($tlead);
                                    echo ($row[0]);
                                ?>
                            </td>
                            <td >
                                <?php 
                                    $tlead= mysql_query("SELECT COUNT('call_checklist_id') FROM tbl_call_checklist WHERE direct_deal=1 ",$link);
                                    $row = mysql_fetch_array($tlead);
                                    echo ($row[0]);
                                ?>
                            </td>
                            <!--<td>
                                <?php /*
                                    $tlead= mysql_query("SELECT COUNT('contract_id') FROM tbl_contract WHERE contract_type='rental' AND c_status=1",$link);
                                    $row = mysql_fetch_array($tlead);
                                    echo ($row[0]);
                                ?>
                            </td>
                            <td>
                                <?php 
                                    $tlead= mysql_query("SELECT COUNT('call_checklist_id') FROM tbl_call_checklist WHERE direct_deal=1 ",$link);
                                    $row1 = mysql_fetch_array($tlead);
                                    
                                    $tlead1= mysql_query("SELECT COUNT('contract_id') FROM tbl_contract WHERE contract_type='rental' AND c_status=1",$link);
                                    $row2= mysql_fetch_array($tlead1);
                                    echo ($row1[0]-$row2[0]);*/
                                ?>
                            </td>-->
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="sr_cl_tab table-responsive">
            <div class="sr_head_button "style="margin:25px 0;">
                    <button class="btn btn-primary" id="active_client_btn">Active Clients</button>
                    <button class="btn btn-primary" id="inactive_client_btn">Inactive Clients</button>
            </div>
            
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="overflow-x:scroll; ">
                <table class="table checklists table-bordered table-striped" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Plan</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact No</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Contract Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="filter_body">
                    <?php
$res_qry = "
    SELECT DISTINCT a.*, b.floor_no, b.fid
    FROM tbl_call_checklist as a 
    LEFT JOIN tbl_add_agency as b ON b.fid = a.agency 
    LEFT JOIN tbl_checklist_history as c ON c.checklist_forin_id = a.call_checklist_id 
    LEFT JOIN tbl_add_unit as u ON u.uid = c.history_unit 
    LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor 
    LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id 
    LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building 
    LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id 
    WHERE a.call_checklist_id IS NOT NULL AND a.direct_deal=2";

$res_qry .= $hs_sts_qry . $hs_type_qry . $show_type_qry . $hs_uno_qry . $hs_cno_qry . $hs_del_qry . $hs_clx_qry . $hs_flr_qry . $hs_unt_qry . $hs_gun_qry . $con_notification_sts;
if (isset($_GET['building_id']) && gw_is_numeric($_GET['building_id'])) {
    $building_id = intval($_GET['building_id']);
    $res_qry .= " AND c.histor_building = " . $building_id;
}
if (gw_num($_SESSION['login_type']) != 5) {
    $user_id = $_SESSION['objLogin']['user_id'];
    $res_qry .= " AND a.user_id = " . intval($user_id); 
}

$res_qry .= " ORDER BY a.call_checklist_id ASC";

$result = mysql_query($res_qry);


                    $i=1;
                    while($row = mysql_fetch_array($result)){
                       
                        $agency= mysql_query("SELECT floor_no FROM tbl_add_agency WHERE fid =".$row['agency']);
                        while($row1 = mysql_fetch_array($agency)){
                            $agent=($row1["floor_no"]);
                        }
                        $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit as u on u.uid=a.history_unit WHERE a.checklist_forin_id = ".$row['call_checklist_id']);
                        $row_history = mysql_fetch_array($result_history);

                        $row_contract= array();
                        if($row_history) {
                            $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                           
                            while( $row_contract = mysql_fetch_array($result_contract)){
                                $con_type = $row_contract["contract_type"];
                            }
                            
                        }
                       ?>
                        <tr>
                            <td><?php echo $i++?></td>
                            <td>
                                <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';}else{echo '----'; } ?>
                            </td>
                            <td><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>
                            <td><?php echo $row['checklist__email']; ?></td>
                            <td><?php echo $row['checklist_contact_no'];?></td>
                            <td>
                                <?php 
                                    if($row["checklist_status"]=='active'){
                                        echo "Active";
                                    }else{
                                        echo "Inactive";
                                    };
                            ?>
                            </td>
                            <td><?php if(gw_num($row["direct_deal"])==2){echo "<a class='btn btn-warning'>Lead</a>"; }else{echo "<a class='btn btn-success' >Deal</a>";} ?></td>
                            <td>
                                <?php 
                                    if($con_type=="rental"){
                                        echo "<a class='btn btn-success'>Rental</a>";
                                    }else  if($con_type=="deal"){
                                        echo "<a class='btn btn-primary'>Sale</a>";
                                    }else if($con_type=="hotel"){
                                        echo "<a class='btn btn-warning'>Hotel</a>";
                                    }else{
                                        echo "<a class='btn btn-danger'>----</a>";
                                    }
                                    
                                ?>
                            </td>
                            <td >
                                <div style="display:flex;">
                                    
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents" target="_blank">Documents</a>
 
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract" target="_blank">View Contracts</a>

                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices" target="_blank">Invoices</a>

                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts" target="_blank">Receipts</a>

                                <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/folio_summary.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Folio Summary" target="_blank">Folio Summary</a>

                                <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/item_summary.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Item Summary" target="_blank">Item Summary</a>

                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'setting/manage_message.php?con_id='.$row_contract['contract_id']; ?>" data-original-title="Messages" target="_blank">Messages</a>

                          
                                </div>
                                 </td>  
                        </tr>
                    <?php } ?>
                   
                </tbody>
            </table>
            </div>
        </div>

       
    </div>
</section>

<script type="text/javascript">
    $(document).on("change", "#type_selector", function () {
        var val=$(this).val();
       $.ajax({
           type: "POST",
           url: '<?php echo WEB_URL."ajax_client_data.php"; ?>',
           data: {val : val},
           success: function (data) {
               $("#filter_body").html("");
               $("#filter_body").html(data);
           }
       });
    });
</script>
<script>
    $(document).on("click", "#sr_na_ema_search", function () {
        var val=$("#sr_name_box").val();
        
        $.ajax({
           type: "POST",
           url: '<?php echo WEB_URL."ajax_client_name.php"; ?>',
           data: {val : val},
           success: function (data) {
               $("#filter_body").html("");
               $("#filter_body").html(data);
           }
       });
       
    });
</script>
<script>
    $(document).on("click", "#sr_search_phone", function () {
        var val=$("#sr_search_phone_box").val();
        $.ajax({
           type: "POST",
           url: '<?php echo WEB_URL."ajax_client_phone.php"; ?>',
           data: {val : val},
           success: function (data) {
               $("#filter_body").html("");
               $("#filter_body").html(data);
           }
       });
    });
</script>
<script>
    var tablecheck=$('.checklists').DataTable( {
      
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

    // AdminLTE 2.1's tree handler is not binding on this page.  Handle only
    // expandable sidebar parents here so their href="#" never changes the URL.
    $(function () {
        // Run after AdminLTE has completed its document-ready setup, then
        // replace only its sidebar-anchor click listeners on this page.
        window.setTimeout(function () {
        $('.sidebar-menu li.treeview > a').off('click').on('click.gatewayClientsTree', function (event) {
            var $link = $(this);
            var $submenu = $link.next('.treeview-menu');

            if (!$submenu.length) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();

            var $parent = $link.parent('li');
            var isOpen = $parent.hasClass('active');
            var $siblings = $parent.siblings('li.treeview');

            $siblings.removeClass('active').children('.treeview-menu').stop(true, true).slideUp('normal');

            if (isOpen) {
                $parent.removeClass('active');
                $submenu.stop(true, true).slideUp('normal');
            } else {
                $parent.addClass('active');
                $submenu.stop(true, true).slideDown('normal');
            }
        });
        }, 0);
    });
</script>

<script>
    $(document).on("click", "#active_client_btn", function () {
        $.ajax({
            type: "get",
            url: "<?php echo WEB_URL."ajax_client_active.php"; ?>",
            success: function (data) {
                $("#filter_body").html("");
                $("#filter_body").html(data);
            }
        });
    });
</script>

<script>
    $(document).on("click", "#inactive_client_btn", function () {
        $.ajax({
            type: "get",
            url: "<?php echo WEB_URL."ajax_client_inactive.php"; ?>",
            success: function (data) {
                $("#filter_body").html("");
                $("#filter_body").html(data);
            }
        });
    });
</script>
<script type="text/javascript">
    function filterByBuilding() {
        var buildingId = document.getElementById('buildingDropdown').value;
        window.location.href = "<?php echo WEB_URL; ?>clients.php?building_id=" + buildingId;
    }
</script>

<?php include('../footer.php'); ?>

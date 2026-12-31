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
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Payments'", $link);
if (gw_num($_SESSION['login_type']) != 5) {
    if ($accs_row = mysql_fetch_array($accs_qry)) {
        // print_r($accs_row);die();
        if (gw_num($accs_row['edit']) == 1) {
        } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
    } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
}
?>
<?php

include(ROOT_PATH . 'language/' . $lang_code_global . '/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";

if (isset($_POST['updatebillinfo'])) {

    $count = gw_count($_POST['bill_detail_id']);
    $billingdetailid = $_POST['bill_detail_id'];
    $billtypeid = $_POST['txtbilltypeid'];
    $readingstart = $_POST['txtreadingstart'];
    $readingend = $_POST['txtreadingend'];
    $amount = $_POST['txtamount'];
    $outstanding = $_POST['txtoutstanding'];
    $billdate = $_POST['txtinvoicedate'];
    $billduedate = $_POST['txtbillduedate'];
    $billrefno = $_POST['txtbillreferno'];
    $billunitno = $_POST['txtbillunitno'];
    $billuserid = $_POST['txtbilluserid'];
    $billusertype = $_POST['txtbillusertype'];
    $billingid = $_POST['billingidnew'];
    $additionalcharge = $_POST['txtadditionalcharge'];

    $billtotalamt = $_POST['txtsubtotalbilltotalamt'];
    //$billtotaloustandingamt=$_POST['txttotaloutstanding'];
    $remarks = $_POST['remarks'];
    $billstatus = $_POST['statusforpayment'];
    $billpaidamount = $_POST['inputforpaidamount'];
//$insertbillsql = "INSERT INTO `tbl_bills`(`bill_reference_no`, `bill_date`, `bill_type`, `bill_unit_no`, `bill_renter_or_owner_id`, `bill_user_type`, `total_amount`, `bill_month`, `bill_year`, `bill_amount_paid`, `balance_to_pay`, `bill_status`,`remarks`) VALUES ('$billrefno','$billdate','','$billunitno','$billuserid','$billusertype','$billtotalamt','','','','','0','$remarks')";

    //$insertbillsql = "UPDATE `tbl_bills` SET `bill_date`='".$billdate."',`total_amount`='".$billtotalamt."',`remarks`='".$remarks."',`bill_status`='".$billstatus."',`bill_amount_paid`='".$billpaidamount."',`bill_additional_charge`='".$additionalcharge."' WHERE `bill_id`='".$billingid."'";
    $insertbillsql = "UPDATE `tbl_bills` SET `bill_date`='" . $billdate . "',`total_amount`='" . $billtotalamt . "',`bill_additional_charge`='" . $additionalcharge . "' WHERE `bill_id`='" . $billingid . "'";
//print_r($insertbillsql);

    $result = mysql_query($insertbillsql, $link);

    for ($i = 0; gw_rel($i , '<',  $count); $i++) {

        //$insertbilldetailsql = "INSERT INTO `tbl_bill_details`(`bill_id`,`bill_type_id`, `bill_detail_type`, `bill_detail_start_reading`, `billdetail_end_reading`, `fare_amount`, `paid_fare_amount`, `balance_fare_amout`, `outstanding_fare_amount`, `bill_date`, `bill_due_date`) VALUES ('".$lastid."','$billtypeid[$i]','','$readingstart[$i]','$readingend[$i]','$amount[$i]','0','$amount[$i]','$outstanding[$i]','$billdate','$billduedate[$i]')";
        if ($billingdetailid[$i] != "") {
            $insertbilldetailsql = "UPDATE `tbl_bill_details` SET `bill_detail_start_reading`='" . $readingstart[$i] . "',`fare_amount`='" . $amount[$i] . "',`bill_due_date`='" . $billduedate[$i] . "' WHERE `bill_detail_id`='" . $billingdetailid[$i] . "'";
        } else {

            $insertbilldetailsql = "INSERT INTO `tbl_bill_details`(`bill_id`,`bill_type_id`, `bill_detail_type`, `bill_detail_start_reading`, `billdetail_end_reading`, `fare_amount`, `paid_fare_amount`, `balance_fare_amout`, `outstanding_fare_amount`, `bill_date`, `bill_due_date`) VALUES ('" . $billingid . "','$billtypeid[$i]','utility','$readingstart[$i]','$readingend[$i]','$amount[$i]','0','0','0','$billdate','$billduedate[$i]')";
        }

        $detailresult = mysql_query($insertbilldetailsql, $link);
    }
    redirectTo(WEB_URL . 'contractpayments/contract_payment_list.php?m=up');
}


?>
<!-- Content Header (Page header) -->

<section class="content-header">
    <h1>Edit Bills</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL ?>dashboard.php"><i
                        class="fa fa-dashboard"></i><?php echo $_data['home_breadcam']; ?></a></li>

        <li class="active">Edit Bill</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-xs-12">
            <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i>
                </button>
                <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text']; ?> !</h4>
                <?php echo $_data['delete_building_information']; ?> </div>
            <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i>
                </button>
                <h4><i class="icon fa fa-check"></i> <?php echo $_data['success']; ?> !</h4>
                <?php echo $msg; ?> </div>

            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title"><?php echo $_data['renter_list']; ?></h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">


                    <br>
                    <div id="billutilitylist">


                        <?php


                        $billid = $_GET['id'];

                        $lastrowtoincrement = mysql_query("SELECT * FROM tbl_bills WHERE bill_id='" . $billid . "' LIMIT 1");

                        $rowsnew = mysql_fetch_array($lastrowtoincrement);

                        $invoiceno = $rowsnew['bill_reference_no'];

                        $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id  WHERE tbl_add_unit.uid='" . $rowsnew['bill_unit_no'] . "' and $_g_cmplx_qry", $link);


                        $rows = mysql_fetch_array($result_all_unit_array);

                        $ownername = $rows['unit_owner_id'];
                        $ownertype = $rows['unit_owner_type'];
                        if ($ownertype == "2") {

                            $activeowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid='" . $ownername . "'");
                            $ownerdetails = mysql_fetch_array($activeowner);
                        } else {
                            $activedeveloper = mysql_query("SELECT tbl_add_admin.* FROM tbl_add_admin WHERE tbl_add_admin.aid='" . $ownername . "'");
                            $developerdetails = mysql_fetch_array($activedeveloper);
                        }

                        $activecontid = mysql_query("SELECT tbl_contract.* FROM tbl_contract WHERE tbl_contract.contract_entity_id='" . $rowsnew['bill_unit_no'] . "' and tbl_contract.contract_status='1'");
                        $activerowcont = mysql_fetch_array($activecontid);

                        $contractrentername = $activerowcont['contract_current_renter_or_owner'];
                        $contractownertype = $activerowcont['contract_current_o_or_r_type'];

                        if ($contractownertype == "4") {

                            $activerenter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='" . $contractrentername . "'");
                            $renterdetails = mysql_fetch_array($activerenter);
                        }

                        ?>

                        <!-- Content Header (Page header) -->
                        <style>


                            /* Style the tab */
                            .tab {
                                overflow: hidden;
                                border: 1px solid #ccc;
                                background-color: #0f1742;
                            }

                            /* Style the buttons inside the tab */
                            .tab button {
                                background-color: inherit;
                                float: left;
                                border: none;
                                outline: none;
                                cursor: pointer;
                                padding: 14px 16px;
                                transition: 0.3s;
                                font-size: 17px;
                            }

                            /* Change background color of buttons on hover */
                            .tab button:hover {
                                background-color: #ddd;
                            }

                            /* Create an active/current tablink class */
                            .tab button.active {
                                background-color: #ccc;
                            }

                            /* Style the tab content */
                            .tabcontent {
                                display: none;
                                padding: 6px 12px;
                                border: 1px solid #ccc;
                                border-top: none;
                            }
                        </style>


                        <form action="" name="myform" id="myform" method="post">
                            <input type="hidden" name="billingidnew" value="<?php echo $rowsnew['bill_id']; ?>">
                            <div class="box-body contractnewclass" style="background: white;">
                                <h4 style="font-weight:600;">Invoice Details:</h4>
                                <div class="box box-info contractnewclass  ">
                                    <div class="box-body">

                                        <table class=" dt-responsive" width="87%">

                                            <tr>

                                                <td width="10%">Invoice No :</td>
                                                <!-- <th>Pay type</th> -->
                                                <td width="25%" style="color: red;font-size: 24px;font-weight: bold; ">
                                                    <input type="hidden" name="txtbillreferno" id="txtbillreferno"
                                                           value="<?php echo $invoiceno; ?>"><?php echo $invoiceno; ?>
                                                </td>

                                                <td width="10%">Payment Date :</td>
                                                <td width="25%">

                                                    <?php echo $rowsnew['bill_date']; ?>
                                                    <input type="hidden" name="txtinvoicedate" id="txtinvoicedate"
                                                           required="" value="<?php echo $rowsnew['bill_date']; ?>">
                                                </td>
                                                <td width="10%">Bill due Date :</td>
                                                <td width="20%"
                                                    style="color:red"><?php echo $rowsnew['due_date']; ?></td>

                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <h4 style="font-weight:600;">Unit Details:</h4>
                                <div class="box box-info contractnewclass  ">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label>
                                                Complex :
                                            </label>
                                            <label>
                                                <?php echo $rows['name']; ?>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <label>
                                                Sub Division :
                                            </label>
                                            <label>
                                                <?php echo $rows['floor_no']; ?>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <label>
                                                Unit :
                                            </label>
                                            <label>
                                                <?php echo $rows['unit_no']; ?>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <label>
                                                Unit Type :
                                            </label>
                                            <label>
                                                <?php echo $rows['unit_booking_type']; ?>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <label>
                                                Unit code :
                                            </label>
                                            <label>
                                                <?php echo $rows['unitcode']; ?>
                                            </label>
                                        </div>
                                        <?php if ($activerowcont['contract_id'] != null) {
                                            ?>
                                            <div class="form-group">
                                                <label>
                                                    Contract Ref.No :
                                                </label>
                                                <label>
                                                    <?php echo $activerowcont['contreact_ref_no']; ?>
                                                </label>
                                            </div>

                                            <?php


                                        } ?>


                                    </div>

                                </div>


                                <h4 style="font-weight:600;">Customer Details:</h4>
                                <div class="box box-info contractnewclass  ">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label>
                                                Name :
                                            </label>
                                            <label>
                                                <?php
                                                $customerid = $activerowcont['contract_current_renter_or_owner'];
                                                $customertype = $activerowcont['contract_current_o_or_r_type'];
                                                if ($customertype == '4') {
                                                    $customerdetails = mysql_query("SELECT tbl_add_rent.r_full_name as name,tbl_add_rent.r_email as email, tbl_add_rent.r_contact as phone, tbl_add_rent.r_address as address FROM tbl_add_rent WHERE tbl_add_rent.rid='" . $customerid . "'");

                                                } else if ($customertype == '2') {
                                                    $customerdetails = mysql_query("SELECT tbl_add_owner.o_name as name,tbl_add_owner.o_email as email, tbl_add_owner.o_contact as phone, tbl_add_owner.o_pre_address as address FROM tbl_add_owner WHERE tbl_add_owner.ownid='" . $customerid . "'");
                                                }
                                                $customerdetail = mysql_fetch_array($customerdetails);


                                                ?>
                                                <?php echo $customerdetail['name']; ?>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Email :
                                            </label>
                                            <label>
                                                <?php echo $customerdetail['email']; ?>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Contact :
                                            </label>
                                            <label>
                                                <?php echo $customerdetail['phone']; ?>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Address :
                                            </label>
                                            <label>
                                                <?php echo $customerdetail['address']; ?>
                                            </label>
                                        </div>


                                    </div>
                                </div>


                                <!-- /.box-body -->
                            </div>
                            <br>
                            <?php if ($activerowcont['contract_id'] != null) { ?>

                                <input type="hidden" name="txtbillusertype" id="txtbillusertype"
                                       value="<?php echo $activerowcont['contract_current_o_or_r_type']; ?>">
                                <input type="hidden" name="txtbilluserid" id="txtbilluserid"
                                       value="<?php echo $activerowcont['contract_current_renter_or_owner']; ?>">

                                <input type="hidden" name="txtbillunitno" id="txtbillunitno"
                                       value="<?php echo $_POST['unitid']; ?>">
                                <input type="hidden" name="txtbillcontractid" id="txtbillcontractid"
                                       value="<?php echo $activerowcont['contract_id']; ?>">


                                <div class="box-body contractnewclass" style="background: white;">
                                    <h4 style="font-weight:600;">Payments:</h4>


                                    <div class="box box-info">

                                        <div class="box-body">


                                            <table class="table table-bordered table-striped dt-responsive">
                                                <thead>
                                                <tr>
                                                    <th>Entity</th>
                                                    <th>Bill Date</th>
                                                    <th>Due Date</th>
                                                    <th>Amount</th>


                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php


                                                $resultutility = mysql_query("SELECT tbl_bill_details.*,tbl_payment_types.* FROM tbl_bill_details LEFT JOIN tbl_payment_types ON tbl_bill_details.bill_type_id=tbl_payment_types.payment_type_id WHERE tbl_bill_details.bill_id='" . $billid . "' AND bill_detail_type='payments'");

                                                $sum = 0;
                                                $sumforpayment = 0;
                                                while ($rowut = mysql_fetch_array($resultutility)) {

                                                    //$outstanding_query = mysql_query("SELECT * FROM tbl_bill_details where    bill_type_id='".$rowut['utility_master_id']."' ORDER BY bill_id DESC LIMIT 1");


                                                    //echo  $no= $outrow['outstanding_fare_amount'];


                                                    ?>

                                                    <tr>

                                                        <td>

                                                            <input type="hidden" name="txtbilltypeid[]"
                                                                   id="txtbilltypeid"
                                                                   value="<?php echo $rowut['payment_type_id']; ?>">
                                                            <?php echo $rowut['type_name']; ?>
                                                        </td>
                                                        <td><?php echo $rowut['bill_date']; ?></td>
                                                        <td style="color:red">
                                                            <input type="hidden" name="bill_detail_id[]"
                                                                   value="<?php echo $rowut['bill_detail_id']; ?>">
                                                            <input type="hidden" name="txtbillduedate[]"
                                                                   id="txtbillduedate"
                                                                   value="<?php echo $rowut['bill_due_date']; ?>"
                                                                   required="">

                                                            <?php echo $rowut['bill_due_date']; ?>
                                                        </td>


                                                        <!--<td><?php //echo $rowut['lead_ref_no'];
                                                        ?></td>-->


                                                        <input type="hidden" name="txtreadingstart[]" value="0">
                                                        <input type="hidden" name="txtreadingend[]" value="0">

                                                        <td><input type="text" name="txtamount[]" id="txtamountpayment"
                                                                   class="txtamountpayment" required=""
                                                                   value="<?php echo $rowut['fare_amount']; ?>"
                                                                   raedonly></td>
                                                        <input type="hidden" name="txtoutstanding[]" id="txtoutstanding"
                                                               value="<?php echo $outrow['outstanding_fare_amount']; ?>"><?php //echo $outrow['outstanding_fare_amount'];
                                                        ?>

                                                    </tr>
                                                    <?php

                                                    $sumforpayment = gw_num($sumforpayment) + gw_num( $rowut['fare_amount']);
                                                }
                                                ?>


                                                <tr>

                                                    <td></td>
                                                    <td></td>
                                                    <td>Total</td>
                                                    <td><input type="text" name="txtbilltotalamtpayment"
                                                               id="txtbilltotalamtpayment" readonly=""
                                                               value="<?php echo $sumforpayment; ?>"></td>
                                                    <td>
                                                    </td>

                                                </tr>

                                                <!-- <tr>
                
               
                <td></td>
                <td>Current Bill Total</td>
                <td><input type="text" name="txtbilltotalamt" id="txtbilltotalamtpayment" readonly=""></td>
                <td >
                  </td>
               
            </tr>
            <?php
                                                $outstanding_query = mysql_query("SELECT * FROM tbl_bills where bill_unit_no='" . $rowsnew['bill_unit_no'] . "' AND bill_status='1' ORDER BY bill_id DESC LIMIT 1");
                                                $prebalancetopay = 0;
                                                $preadvanceamount = 0;
                                                while ($outrow = mysql_fetch_array($outstanding_query)) {
                                                    $prebalancetopay = $outrow['balance_to_pay'];
                                                    $preadvanceamount = $outrow['amount_advance'];
                                                    ?>
            <tr>
             
             <td>
             </td>
            <td>
                Pending amount(Previous bills)
            </td>
            <td style="color:red">
              <?php echo $outrow['balance_to_pay'] ?>
            </td>
            </tr>

            <tr>
             
             <td>
             </td>
            <td>
               Advance amount(Previous bills)
            </td>
            <td style="color:green">
              <?php echo $outrow['amount_advance'] ?>
            </td>
            </tr>
          <?php } ?>
            <tr>
                  
                  <td></td>
                  <td>Sub Total Amount</td>
                  <td><input type="text" name="txtsubtotalbilltotalamt" id="txtsubtotalbilltotalamt" readonly=""></td>
                  <td>
                    </td>
               
            </tr> -->

                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>


                                <div class="box-body contractnewclass varlaq" style="background: white;">
                                    <h4 style="font-weight:600;">Variable Utilities:
                                        <!--<button type="button" class="pull-right createrowutil" data-adder="beforeclassselector" data-typesnew="notfixed" id="">ADD</button>-->
                                        <!--<button type="button" data-deleter="utilitycontains" class="pull-right delete-row" id="">Delete</button>-->
                                    </h4>


                                    <div class="box box-info">

                                        <div class="box-body">


                                            <table class="table table-bordered table-striped dt-responsive diploex">
                                                <thead>
                                                <tr>
                                                    <th>Entity</th>

                                                    <!-- <th>Pay type</th> -->

                                                    <th>Reading Start</th>
                                                    <th>Reading End</th>
                                                    <th>Due Date</th>
                                                    <th>Amount</th>


                                                </tr>
                                                </thead>
                                                <tbody id="utilitycontains">
                                                <?php


                                                $resultutility = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.*,tbl_unit_utility.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='" . $billid . "' AND bill_detail_type='utility' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.utility_unit_primary_id='" . $rowsnew['bill_unit_no'] . "'");

                                                $variablesum = 0;

                                                if (mysql_num_rows($resultutility) > 0) {
                                                    while ($rowut = mysql_fetch_array($resultutility)) {


                                                        //$outstanding_query = mysql_query("SELECT * FROM tbl_bill_details where    bill_type_id='".$rowut['utility_master_id']."' ORDER BY bill_id DESC LIMIT 1");


                                                        //echo  $no= $outrow['outstanding_fare_amount'];


                                                        ?>

                                                        <tr class="findingrowsforutil zioloz">


                                                            <td>
                                                                <!--<input class="recordclassfordesc" type="checkbox" name="record[]">-->
                                                                <input type="hidden" name="txtbilltypeid[]"
                                                                       id="txtbilltypeid"
                                                                       value="<?php echo $rowut['utility_master_id']; ?>">
                                                                <?php if ($rowut['bill_detail_type'] == 'utility') {
                                                                    echo $rowut['utility_master_name'];
                                                                } else {
                                                                    echo $rowut['bill_detail_type'];
                                                                } ?></td>


                                                            <!--<td><?php //echo $rowut['lead_ref_no'];
                                                            ?></td>-->

                                                            <td><input type="text" name="txtreadingstart[]"
                                                                       id="txtreadingstart"
                                                                       value="<?php echo $rowut['bill_detail_start_reading']; ?>"
                                                                       readonly></td>
                                                            <td><input type="text" name="txtreadingend[]"
                                                                       id="txtreadingend"
                                                                       value="<?php echo $rowut['billdetail_end_reading']; ?>"
                                                                       readonly></td>

                                                            <td>
                                                                <?php
                                                                echo $outrow['fare_amount']; ?>
                                                                <input type="hidden" name="bill_detail_id[]"
                                                                       value="<?php echo $rowut['bill_detail_id']; ?>">
                                                                <input type="date" name="txtbillduedate[]"
                                                                       id="txtbillduedate"
                                                                       value="<?php echo $rowut['bill_due_date']; ?>"
                                                                       required="" readonly></td>


                                                            <td><input type="text" name="txtamount[]" id="txtamount"
                                                                       class="txtamount" required=""
                                                                       value="<?php echo $rowut['fare_amount']; ?>">
                                                            </td>
                                                            <input type="hidden" name="txtoutstanding[]"
                                                                   id="txtoutstanding"
                                                                   value="<?php echo $outrow['outstanding_fare_amount']; ?>"><?php //echo $outrow['outstanding_fare_amount'];
                                                            ?>
                                                            <input type="hidden"
                                                                   value="<?php echo $outrow['bill_detail_type']; ?>"
                                                                   name="billdetailtype[]">
                                                        </tr>
                                                        <?php

                                                        $variablesum = gw_num($variablesum) + gw_num( $rowut['fare_amount']);

                                                    }

                                                } else {

                                                    $availutility = mysql_query("SELECT tbl_variable_utility_data.*,tbl_utility_master.*,tbl_unit_utility.* FROM tbl_variable_utility_data INNER JOIN tbl_utility_master ON tbl_utility_master.utility_master_id=tbl_variable_utility_data.v_utility_id INNER JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=tbl_utility_master.utility_master_id WHERE tbl_variable_utility_data.invoice_id='" . $billid . "' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_variable_utility_data.v_unit_id='" . $rowsnew['bill_unit_no'] . "' AND tbl_unit_utility.utility_unit_primary_id='" . $rowsnew['bill_unit_no'] . "'", $link);
                                                    $variablesum = 0;
                                                    while ($availutilitynew = mysql_fetch_array($availutility)) {


                                                        ?>


                                                        <tr class="findingrowsforutil zioloz">


                                                            <td>
                                                                <!--<input class="recordclassfordesc" type="checkbox" name="record[]">-->
                                                                <input type="hidden" name="txtbilltypeid[]"
                                                                       id="txtbilltypeid"
                                                                       value="<?php echo $availutilitynew['utility_master_id'] ?>">
                                                                <?php echo $availutilitynew['utility_master_name'] ?>
                                                            </td>


                                                            <!--<td><?php //echo $rowut['lead_ref_no'];
                                                            ?></td>-->

                                                            <td><input type="text" name="txtreadingstart[]"
                                                                       id="txtreadingstart"
                                                                       value="<?php echo $availutilitynew['v_start_reading'] ?>"
                                                                       readonly>
                                                            </td>
                                                            <td><input type="text" name="txtreadingend[]"
                                                                       id="txtreadingend"
                                                                       value="<?php echo $availutilitynew['v_end_reading'] ?>"
                                                                       readonly></td>

                                                            <td>

                                                                <input type="hidden" name="bill_detail_id[]">
                                                                <input type="date" name="txtbillduedate[]"
                                                                       id="txtbillduedate" required=""
                                                                       value="<?php echo $availutilitynew['v_to_date'] ?>">
                                                            </td>


                                                            <td><input type="text" name="txtamount[]" id="txtamount"
                                                                       class="txtamount" required=""
                                                                       value="<?php echo $availutilitynew['v_amount'] ?>"
                                                                       readonly></td>
                                                            <input type="hidden" name="txtoutstanding[]"
                                                                   id="txtoutstanding"
                                                                   value="0"><?php //echo $outrow['outstanding_fare_amount'];
                                                            ?>
                                                            <input type="hidden" value="utility"
                                                                   name="billdetailtype[]">
                                                        </tr>


                                                        <?php $variablesum = gw_num($variablesum) + gw_num( $availutilitynew['v_amount']);
                                                    }

                                                }
                                                ?>


                                                <tr class="beforeclassselector" id="beforeclassselector">


                                                    <td colspan="4" class="text-right">Total</td>
                                                    <td><input type="text" name="txtbilltotalamtutility"
                                                               id="txtbilltotalamtutility" readonly=""
                                                               value="<?php echo $variablesum ?>"></td>
                                                    <td>
                                                    </td>

                                                </tr>


                                                <!--  <tr class="beforeclassselector" id="beforeclassselector">





                <td></td>
                <td></td>
                <td></td>
                <td>Current Bill Total</td>
                <td><input type="text" name="txtbilltotalamt" id="txtbilltotalamt" readonly=""></td>
                <td >
                  </td>
               
            </tr>
            <?php
                                                $outstanding_query = mysql_query("SELECT * FROM tbl_bills where bill_unit_no='" . $rowsnew['bill_unit_no'] . "' AND bill_status='1' ORDER BY bill_id DESC LIMIT 1");
                                                $prebalancetopay = 0;
                                                $preadvanceamount = 0;
                                                while ($outrow = mysql_fetch_array($outstanding_query)) {
                                                    $prebalancetopay = $outrow['balance_to_pay'];
                                                    $preadvanceamount = $outrow['amount_advance'];
                                                    ?>
            <tr>
             <td>
             </td>
             <td>
             </td>
             <td>
             </td>
            <td>
                Pending amount(Previous bills)
            </td>
            <td style="color:red">
              <?php echo $outrow['balance_to_pay'] ?>
            </td>
            </tr>

            <tr>
             <td>
             </td>
             <td>
             </td>
             <td>
             </td>
            <td>
               Advance amount(Previous bills)
            </td>
            <td style="color:green">
              <?php echo $outrow['amount_advance'] ?>
            </td>
            </tr>
          <?php } ?> -->


                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>


                                <div class="box-body contractnewclass varlaq" style="background: white;">
                                    <h4 style="font-weight:600;">Fixed Utilities:
                                        <!--<button type="button" class="pull-right createrowutil" data-adder="beforeclassselectorfixed" data-typesnew="fixed" id="">ADD</button>-->
                                        <!--<button type="button" data-deleter="utilitycontainsfixed" class="pull-right delete-row" id="">Delete</button>-->
                                    </h4>


                                    <div class="box box-info">

                                        <div class="box-body">


                                            <table class="table table-bordered table-striped dt-responsive diploex">
                                                <thead>
                                                <tr>
                                                    <th>Entity</th>

                                                    <!-- <th>Pay type</th> -->

                                                    <!--<th>Reading Start</th>-->
                                                    <!--<th>Reading End</th>-->
                                                    <th>Due Date</th>
                                                    <th>Amount</th>


                                                </tr>
                                                </thead>
                                                <tbody id="utilitycontainsfixed">
                                                <?php


                                                $resultutility = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.*,tbl_unit_utility.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='" . $billid . "' AND bill_detail_type='utility' AND tbl_unit_utility.unit_u_fixed_flag='1' AND tbl_unit_utility.utility_unit_primary_id='" . $rowsnew['bill_unit_no'] . "'");

                                                $sumfixedutil = 0;

                                                if (mysql_num_rows($resultutility) > 0) {
                                                    while ($rowut = mysql_fetch_array($resultutility)) {


                                                        //$outstanding_query = mysql_query("SELECT * FROM tbl_bill_details where    bill_type_id='".$rowut['utility_master_id']."' ORDER BY bill_id DESC LIMIT 1");


                                                        //echo  $no= $outrow['outstanding_fare_amount'];


                                                        ?>

                                                        <tr class="findingrowsforutil zioloz">


                                                            <td>
                                                                <!--<input class="recordclassfordesc" type="checkbox" name="record[]">-->
                                                                <input type="hidden"
                                                                       value="<?= $rowut['unit_u_amount_per_unit'] ?>"
                                                                       class="amountperunit">
                                                                <input type="hidden" name="txtbilltypeid[]"
                                                                       id="txtbilltypeid"
                                                                       value="<?php echo $rowut['utility_master_id']; ?>">
                                                                <?php if ($rowut['bill_detail_type'] == 'utility') {
                                                                    echo $rowut['utility_master_name'];
                                                                } else {
                                                                    echo $rowut['bill_detail_type'];
                                                                } ?></td>


                                                            <!--<td><?php //echo $rowut['lead_ref_no'];
                                                            ?></td>-->

                                                            <input type="hidden" name="txtreadingstart[]"
                                                                   id="txtreadingstart" class="txtreadingstart"
                                                                   value="<?php echo $rowut['bill_detail_start_reading']; ?>">
                                                            <input type="hidden" name="txtreadingend[]"
                                                                   class="txtreadingend" id="txtreadingend"
                                                                   value="<?php echo $rowut['billdetail_end_reading']; ?>">

                                                            <td>

                                                                <input type="hidden" name="bill_detail_id[]"
                                                                       value="<?php echo $rowut['bill_detail_id']; ?>">
                                                                <input type="date" name="txtbillduedate[]"
                                                                       id="txtbillduedate"
                                                                       value="<?php echo $rowut['bill_due_date']; ?>"
                                                                       required=""></td>


                                                            <td><input type="text" name="txtamount[]"
                                                                       id="txtamountfixedutil"
                                                                       class="txtamountfixedutil" required=""
                                                                       value="<?php echo $rowut['fare_amount']; ?>">
                                                            </td>
                                                            <input type="hidden" name="txtoutstanding[]"
                                                                   id="txtoutstanding"
                                                                   value="<?php echo $outrow['outstanding_fare_amount']; ?>"><?php //echo $outrow['outstanding_fare_amount'];
                                                            ?>
                                                            <input type="hidden"
                                                                   value="<?php echo $outrow['bill_detail_type']; ?>"
                                                                   name="billdetailtype[]">
                                                        </tr>
                                                        <?php

                                                        $sumfixedutil = gw_num($sumfixedutil) + gw_num( $rowut['fare_amount']);

                                                    }

                                                } else {
                                                    $sumfixedutil = 0;
                                                    $availutility = mysql_query("SELECT tbl_utility_contract.*,tbl_utility_master.*,tbl_unit_utility.* FROM tbl_utility_contract LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id=tbl_utility_contract.utility_contract_master_id LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=tbl_utility_master.utility_master_id WHERE tbl_utility_contract.utility_contract_ids='" . $rowsnew['conract_id'] . "' AND tbl_unit_utility.unit_u_fixed_flag='1' AND tbl_unit_utility.utility_unit_primary_id='" . $rowsnew['bill_unit_no'] . "'", $link);

                                                    while ($availutilitynew = mysql_fetch_array($availutility)) { ?>


                                                        <tr class="findingrowsforutil zioloz">


                                                            <td>
                                                                <!--<input class="recordclassfordesc" type="checkbox" name="record[]">-->
                                                                <input type="hidden"
                                                                       value="<?= $availutilitynew['utility_contract_amount_per_unit'] ?>"
                                                                       class="amountperunit">
                                                                <input type="hidden" name="txtbilltypeid[]"
                                                                       id="txtbilltypeid"
                                                                       value="<?php echo $availutilitynew['utility_master_id'] ?>">
                                                                <?php echo $availutilitynew['utility_master_name'] ?>
                                                            </td>


                                                            <!--<td><?php //echo $rowut['lead_ref_no'];
                                                            ?></td>-->

                                                            <input type="hidden" name="txtreadingstart[]"
                                                                   id="txtreadingstart" value="0"
                                                                   class="txtreadingstart">

                                                            <input type="hidden" name="txtreadingend[]"
                                                                   id="txtreadingend" class="txtreadingend" value="0">

                                                            <td>

                                                                <input type="hidden" name="bill_detail_id[]">
                                                                <input type="date" name="txtbillduedate[]"
                                                                       id="txtbillduedate" required=""></td>


                                                            <td><input type="text" name="txtamount[]"
                                                                       id="txtamountfixedutil"
                                                                       class="txtamountfixedutil" required=""
                                                                       value="<?php echo $availutilitynew['unit_u_amount_per_unit'] ?>"
                                                                       readonly></td>
                                                            <input type="hidden" name="txtoutstanding[]"
                                                                   id="txtoutstanding"
                                                                   value="0"><?php //echo $outrow['outstanding_fare_amount'];
                                                            ?>
                                                            <input type="hidden" value="utility"
                                                                   name="billdetailtype[]">
                                                        </tr>


                                                        <?php $sumfixedutil = gw_num($sumfixedutil) + gw_num( $availutilitynew['unit_u_amount_per_unit']);
                                                    }

                                                }
                                                ?>


                                                <tr class="beforeclassselectorfixed" id="beforeclassselectorfixed">


                                                    <td colspan="2" class="text-right">Total</td>
                                                    <td><input type="text" name="txtbilltotalamtutilityfixed"
                                                               id="txtbilltotalamtutilityfixed" readonly=""
                                                               value="<?php echo $sumfixedutil ?>"></td>
                                                    <td>
                                                    </td>

                                                </tr>


                                                <!--  <tr class="beforeclassselector" id="beforeclassselector">





                <td></td>
                <td></td>
                <td></td>
                <td>Current Bill Total</td>
                <td><input type="text" name="txtbilltotalamt" id="txtbilltotalamt" readonly=""></td>
                <td >
                  </td>
               
            </tr>
            <?php
                                                $outstanding_query = mysql_query("SELECT * FROM tbl_bills where bill_unit_no='" . $rowsnew['bill_unit_no'] . "' AND bill_status='1' ORDER BY bill_id DESC LIMIT 1");
                                                $prebalancetopay = 0;
                                                $preadvanceamount = 0;
                                                while ($outrow = mysql_fetch_array($outstanding_query)) {
                                                    $prebalancetopay = $outrow['balance_to_pay'];
                                                    $preadvanceamount = $outrow['amount_advance'];
                                                    ?>
            <tr>
             <td>
             </td>
             <td>
             </td>
             <td>
             </td>
            <td>
                Pending amount(Previous bills)
            </td>
            <td style="color:red">
              <?php echo $outrow['balance_to_pay'] ?>
            </td>
            </tr>

            <tr>
             <td>
             </td>
             <td>
             </td>
             <td>
             </td>
            <td>
               Advance amount(Previous bills)
            </td>
            <td style="color:green">
              <?php echo $outrow['amount_advance'] ?>
            </td>
            </tr>
          <?php } ?> -->
                                                <tr>

                                                    <td colspan="2" class="text-right">Additional Charge</td>
                                                    <td><input type="text" name="txtadditionalcharge"
                                                               id="txtadditionalcharge"
                                                               value="<?php echo $rowsnew['bill_additional_charge']; ?>">
                                                    </td>
                                                    <td>
                                                    </td>

                                                </tr>


                                                <?php
                                                $advanceamount = 0;
                                                $balancetopay = 0;
                                                $previousbills = mysql_query("SELECT tbl_bills.* FROM tbl_bills WHERE tbl_bills.bill_id='" . $invoicerow['bill_previous_linking'] . "'");

                                                while ($prevbill = mysql_fetch_array($previousbills)) {
                                                    $balancetopay = $prevbill['balance_to_pay'];
                                                    $advanceamount = $prevbill['amount_advance'];
                                                }
                                                ?>

                                                <tr>

                                                    <td colspan="2" class="text-right">Previous Outstanding Amount</td>
                                                    <td style="color:red" id="outstanding"
                                                        data-outstanding="<?php echo $balancetopay; ?>"><?php echo $balancetopay; ?></td>
                                                    <td>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td colspan="2" class="text-right">Previous Advance Amount</td>
                                                    <td id="advance"
                                                        data-advance="<?php echo $advanceamount; ?>"><?php echo $advanceamount; ?></td>
                                                    <td>
                                                    </td>

                                                </tr>


                                                <tr>

                                                    <td colspan="2" class="text-right">Sub Total Amount</td>
                                                    <td><input type="text" name="txtsubtotalbilltotalamt"
                                                               id="txtsubtotalbilltotalamt" readonly=""
                                                               value="<?php echo gw_num($sumforpayment) + gw_num($sumfixedutil) + gw_num($variablesum) ?>">
                                                    </td>
                                                    <td>
                                                    </td>

                                                </tr>

                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>


                                <!--<div class="form-group">-->
                                <!--          <label>-->
                                <!--            Remarks :-->
                                <!--          </label>-->

                                <!--            <textarea class="form-control" name="remarks" id="remarks"><?php echo $rowsnew['remarks']; ?></textarea>-->

                                <!--        </div>-->

                                <!--        <div class="form-group">-->
                                <!--          <label>-->
                                <!--            Amount Paid:-->
                                <!--          </label>-->

                                <!--           <input type="text" class="form-control" name="inputforpaidamount" value="<?php echo $rowsnew['bill_amount_paid'] ?>">-->

                                <!--        </div>-->

                                <!--<div class="form-group">-->
                                <!--  <label>-->
                                <!--   Status :-->
                                <!--  </label>-->

                                <!--    <select name="statusforpayment" class="form-control">-->
                                <!--      <option value="paid" <?php if ($rowsnew['bill_status'] == 'paid') {
                                    echo 'selected';
                                } ?>>-->
                                <!--        Paid-->
                                <!--      </option>-->
                                <!--      <option value="unpaid" <?php if ($rowsnew['bill_status'] == 'unpaid') {
                                    echo 'selected';
                                } ?>>-->
                                <!--        Unpaid-->
                                <!--      </option>-->
                                <!--      <option value="partial" <?php if ($rowsnew['bill_status'] == 'partial') {
                                    echo 'selected';
                                } ?>>-->
                                <!--        Partial-->
                                <!--      </option>-->
                                <!--    </select>-->

                                <!--</div>-->

                                <input type="submit" name="updatebillinfo" class="btn btn-primary ouis ppp"
                                       value="Save Information"/>
                            <?php } else {
                                ?>
                                <div class="box-body" style="background: white;">
                                    <h4 style="font-weight:600;">Billing Details:</h4>
                                    <div class="box box-info">
                                        <div class="box-header">
                                        </div>
                                        <span style="color: red;">No Current Active Contract</span>
                                    </div>

                                </div>
                                <?php
                            } ?>


                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<style>
    .recordclassfordesc {

        float: left;
        margin-right: 10px !important;

    }
</style>

<script>


    var sum = 0;

    // we use jQuery each() to loop through all the textbox with 'price' class
    // and compute the sum for each loop
    // $('.txtamount').each(function() {
    //     sum += Number($(this).val());
    // });

    // // set the computed value to 'totalPrice' textbox
    // $('#txtbilltotalamt').val(sum);
    // var balancetopay='<?php echo $prebalancetopay;?>';
    // var advnceamnt='<?php echo $preadvanceamount;?>';
    // var subtotal = sum+Number(balancetopay)-Number(advnceamnt);
    // $('#txtsubtotalbilltotalamt').val(subtotal);


    $('#txtadditionalcharge').keyup(function () {

        // initialize the sum (total price) to zero
        // alert("1");
        var sum = 0;

        // we use jQuery each() to loop through all the textbox with 'price' class
        // and compute the sum for each loop


        // set the computed value to 'totalPrice' textbox

        // var balancetopay='<?php echo $prebalancetopay;?>';
        // var advnceamnt='<?php echo $preadvanceamount;?>';
        // var subtotal = sum+Number(balancetopay)-Number(advnceamnt);
        // $('#txtsubtotalbilltotalamt').val(subtotal);
        var additionalcharge = $(this).val();
        $('#txtsubtotalbilltotalamt').val(Number($('#txtbilltotalamtpayment').val()) + Number($('#txtbilltotalamtutility').val()) + Number(additionalcharge));

    });


    $('.txtamountpayment').keyup(function () {

        totalupdate();


    });


    // we used jQuery 'keyup' to trigger the computation as the user type
    $('body').on('keyup', '.txtamount,.txtamountfixedutil', function (event) {

        totalupdate();

    });


    $('body').on('change', '.selectmasterutility', function (event) {
        var amount = $('option:selected', this).attr('data-amountper');
        $(this).parent().parent().find('.amountperunit').val(amount);

        var startreading = $(this).parent().parent().find('.txtreadingstart').val();
        var endreading = $(this).parent().parent().find('.txtreadingend').val();
        var valueperunit = $(this).parent().parent().find('.amountperunit').val();

        if (parseInt(startreading) > parseInt(endreading) || endreading == '' || startreading == '') {
            $(this).parent().parent().find('.txtamountfixedutil').val('0');
        } else {
            var difference = parseInt(endreading) - parseInt(startreading);
            var total = parseInt(difference) * parseInt(valueperunit);
            $(this).parent().parent().find('.txtamountfixedutil').val(total);
        }


        totalupdate();


    });
    $('body').on('keyup', '.txtreadingstart,.txtreadingend', function (event) {

        // initialize the sum (total price) to zero
        //alert("1");

        var startreading = $(this).parent().parent().find('.txtreadingstart').val();
        var endreading = $(this).parent().parent().find('.txtreadingend').val();
        var valueperunit = $(this).parent().parent().find('.amountperunit').val();

        if (parseInt(startreading) > parseInt(endreading) || endreading == '' || startreading == '') {
            $(this).parent().parent().find('.txtamountfixedutil').val('0');
        } else {
            var difference = parseInt(endreading) - parseInt(startreading);
            var total = parseInt(difference) * parseInt(valueperunit);
            $(this).parent().parent().find('.txtamountfixedutil').val(total);
        }


        totalupdate();


    });

    function totalupdate() {
        var sumut = 0;
        $('.txtamount').each(function () {
            sumut += Number($(this).val());
        });

        $('#txtbilltotalamtutility').val(sumut);

        var sumutfixed = 0;
        $('.txtamountfixedutil').each(function () {
            sumutfixed += Number($(this).val());
        });
        $('#txtbilltotalamtutilityfixed').val(sumutfixed);

        var payment = 0;
        $('.txtamountpayment').each(function () {
            payment += Number($(this).val());
        });
        $('#txtbilltotalamtpayment').val(payment);

        var subtotal = 0;

        var additionalcharge = $('#txtadditionalcharge').val();


        subtotal = Number(additionalcharge) + Number(payment) + Number(sumutfixed) + Number(sumut);

        $('#txtsubtotalbilltotalamt').val(subtotal);


    }


</script>
<script type="text/javascript">


    var tablelead = $('.laedlisttable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,

    });
</script>
<script>
    $('#myform').submit(function () {
        var c = confirm("Please Confirm the invoice details ?");
        return c; //you can just return c because it will be true or false
    });


    $(".createrowutil").click(function () {
        var classforadd = $(this).attr('data-adder');
        var utiltype = $(this).attr('data-typesnew');
        var html = "";
        html += '<tr class="findingrowsforutil">';
        html += '<td><input class="recordclassfordesc" type="checkbox" name="record[]"><select name="txtbilltypeid[]" class="selectmasterutility"><option value="">Select</opton>';

        if (utiltype == 'fixed') {
            var disablevalue = '';
            var totalamountclass = 'txtamountfixedutil';

            <?php
            $utilitytype = mysql_query("SELECT tbl_utility_contract.*,tbl_utility_master.* FROM tbl_utility_contract LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id=tbl_utility_contract.utility_contract_master_id LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=tbl_utility_master.utility_master_id WHERE tbl_utility_contract.utility_contract_ids='" . $rowsnew['conract_id'] . "' AND tbl_unit_utility.unit_u_fixed_flag='1' AND tbl_unit_utility.utility_unit_primary_id='" . $rowsnew['bill_unit_no'] . "'", $link);

            while($utilitytypes = mysql_fetch_object($utilitytype))
            { ?>
            html += '<option data-amountper="<?= $utilitytypes->utility_contract_amount_per_unit ?>" value="<?php echo $utilitytypes->utility_master_id;?>"><?php echo $utilitytypes->utility_master_name;?></option>';
            <?php }  ?>



        } else {
            var disablevalue = 'disabled';
            var totalamountclass = 'txtamount';

            <?php
            $utilitytype = mysql_query("SELECT tbl_utility_contract.*,tbl_utility_master.* FROM tbl_utility_contract LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id=tbl_utility_contract.utility_contract_master_id LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=tbl_utility_master.utility_master_id WHERE tbl_utility_contract.utility_contract_ids='" . $rowsnew['conract_id'] . "' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.utility_unit_primary_id='" . $rowsnew['bill_unit_no'] . "'", $link);

            while($utilitytypes = mysql_fetch_object($utilitytype))
            { ?>
            html += '<option value="<?php echo $utilitytypes->utility_master_id;?>"><?php echo $utilitytypes->utility_master_name;?></option>';
            <?php }  ?>

        }

        html += '</select></td>';

        html += '<input type="hidden" value="0" class="amountperunit">';
        html += '<td><input type="text" name="txtreadingstart[]" class="txtreadingstart" value="" ' + disablevalue + '></td>';
        html += '<td><input type="text" name="txtreadingend[]" class="txtreadingend" value="" ' + disablevalue + '></td>';
        html += '<td><input type="hidden" name="bill_detail_id[]" value=""><input type="date" name="txtbillduedate[]" id="txtbillduedate" value="" required=""></td>';
        html += '<td><input type="text" name="txtamount[]" id="txtamount" class="' + totalamountclass + '" required="" value=""></td>';
        html += '<input type="hidden" name="txtoutstanding[]" id="txtoutstanding" value=""><input type="hidden" value="" name="billdetailtype[]"></tr>';

        $("#" + classforadd).before(html);
    });


    $(".delete-row").click(function () {
        var classfordelete = '#' + $(this).attr('data-deleter');
        var row_count = $(classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;

        if (row_count != checked_row_count) {
            $(classfordelete).find('input[name="record[]"]').each(function () {
                if ($(this).is(":checked")) {
                    $(this).parents(classfordelete + " .findingrowsforutil").remove();
                }
            });
        } else {
            alert("All rows can't be deleted");
            return false;
        }
    });


</script>


<?php include('../footer.php'); ?>

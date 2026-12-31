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
        if (gw_num($accs_row['add']) == 1) {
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

    $billingid = $_POST['billingidnew'];
    $amount = $_POST['amountpaid'];
    $recieptdate = $_POST['paymentdate'];
    $paymentmode = $_POST['paymentmethod'];

    $paymentcheckno = $_POST['checkno'];
    $paymentcheckdate = $_POST['checkdate'];
    $paymentdonebyname = $_POST['recievedname'];
    $paymentdonebyaddress = $_POST['recievedaddress'];
    $paymentstatus = $_POST['statusforpayment'];
    $paymentremark = $_POST['remarks'];


    $insertbilldetailsql = "INSERT INTO `payment_transactions`(`payment_bill_type`,`payment_bill_id`, `payment_amount_paid`, `payment_reciept_date`, `payment_mode`, `payment_check_no`, `payment_check_date`, `payment_done_by_name`, `payment_done_by_address`, `payment_status`, `payment_remark`) VALUES ('contract_payment','" . $billingid . "','$amount','$recieptdate','$paymentmode','$paymentcheckno','$paymentcheckdate','$paymentdonebyname','$paymentdonebyaddress','success','$paymentremark')";

    mysql_query($insertbilldetailsql, $link);
    $detailresult = mysql_insert_id();

    $insertbillsql = "UPDATE `tbl_bills` SET `bill_status`='" . $paymentstatus . "'  WHERE `bill_id`='" . $billingid . "'";
    //print_r($insertbillsql);

    $result = mysql_query($insertbillsql, $link);

    $insertbillsql1 = "UPDATE `payment_transactions` SET `payment_reference_no`='#RC000" . $detailresult . "'  WHERE `payment_id`='" . $detailresult . "'";
    $result1 = mysql_query($insertbillsql1, $link);

    redirectTo(WEB_URL . 'contractpayments/contract_payment_list.php?m=add');
}

?>
<!-- Content Header (Page header) -->

<section class="content-header">
    <h1>Make Payments</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL ?>dashboard.php"><i
                        class="fa fa-dashboard"></i><?php echo $_data['home_breadcam']; ?></a></li>

        <li class="active">Make Payments</li>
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

                                        <div class="gj_tst_row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="txtbillreferno">Invoice no :</label>

                                                    <input type="text" disabled readonly name="txtbillreferno" id="txtbillreferno"
                                                           value="<?php echo $invoiceno; ?>">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="txtinvoicedate">Payment Date :</label>

                                                    <input type="text" disabled readonly name="txtinvoicedate" id="txtinvoicedate"
                                                           value="<?php echo $rowsnew['bill_date']; ?>">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="due_date">Bill due Date:</label>

                                                    <input type="text" disabled readonly name="due_date" id="due_date"
                                                           value="<?php echo $rowsnew['due_date']; ?>">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="total_amount">Bill Total amount:</label>

                                                    <input type="number" disabled readonly name="total_amount" id="total_amount"
                                                           value="<?php echo $rowsnew['total_amount']; ?>">
                                                </div>
                                            </div>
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


                                <div class="box-body contractnewclass varlaq" style="background: white;">
                                    <h4 style="font-weight:600;">Payment Details:
                                        <!--<button type="button" class="pull-right createrowutil" data-adder="beforeclassselectorfixed" data-typesnew="fixed" id="">ADD</button>-->
                                        <!--<button type="button" data-deleter="utilitycontainsfixed" class="pull-right delete-row" id="">Delete</button>-->
                                    </h4>


                                    <div class="box box-info">

                                        <div class="box-body">

                                            <div class="form-group">
                                                <label>Payment Date</label>
                                                <input type="date" name="paymentdate" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Amount Paid</label>
                                                <input type="text" name="amountpaid" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Payment Method</label>
                                                <select name="paymentmethod" class="paymentmethods" required>
                                                    <option value="">Select</option>
                                                    <option value="cash">Cash</option>
                                                    <option value="cheque">Cheque</option>
                                                </select>
                                            </div>

                                            <div class="form-group chequefields">
                                                <label>Cheque No</label>
                                                <input type="text" name="checkno">
                                            </div>

                                            <div class="form-group chequefields">
                                                <label>Cheque Date</label>
                                                <input type="date" name="checkdate">
                                            </div>

                                            <div class="form-group">
                                                <label>Recieved by</label>
                                                <input type="text" name="recievedname" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Recieved by address</label>
                                                <input type="text" name="recievedaddress" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Remark</label>
                                                <input type="text" name="remarks" required>
                                            </div>

                                            <div class="form-group">
                                                <label>
                                                    Invoice Status :
                                                </label>

                                                <select name="statusforpayment" class="form-control" required>
                                                    <option value="paid" <?php if ($rowsnew['bill_status'] == 'paid') {
                                                        echo 'selected';
                                                    } ?>>
                                                        Paid
                                                    </option>
                                                    <option value="unpaid" <?php if ($rowsnew['bill_status'] == 'unpaid') {
                                                        echo 'selected';
                                                    } ?>>
                                                        Unpaid
                                                    </option>
                                                    <option value="partial" <?php if ($rowsnew['bill_status'] == 'partial') {
                                                        echo 'selected';
                                                    } ?>>
                                                        Partial
                                                    </option>
                                                </select>

                                            </div>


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

    .chequefields {
        display: none;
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


    $('.paymentmethods').change(function () {
        var paymethod = $(this).val();
        if (paymethod == 'cash') {
            $('.chequefields').hide();
        } else if (paymethod == 'cheque') {
            $('.chequefields').show();
        } else {
            $('.chequefields').hide();
        }

    });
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

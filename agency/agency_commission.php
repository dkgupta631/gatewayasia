<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Agency'", $link);
$agency_permissions = $accs_qry ? mysql_fetch_array($accs_qry) : false;
if (gw_num($_SESSION['login_type']) != 5) {
    if ($accs_row = $agency_permissions) {
        // print_r($accs_row);die();
        if (gw_num($accs_row['list']) == 1) {
        } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
    } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
}

?>
<?php
include(ROOT_PATH . 'language/' . $lang_code_global . '/lang_rented_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if (isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0) {
    if (gw_num($_SESSION['login_type']) != 5) {
        if ($accs_row = $agency_permissions) {
            // print_r($accs_row);die();
            if (gw_num($accs_row['delete']) == 1) {
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
    }

    $sqlx = "DELETE FROM `agent_commission` WHERE commission_id = " . $_GET['id'];

    mysql_query($sqlx, $link);

//$sqlag= "DELETE FROM `tbl_add_agency_reps` WHERE rid = ".$_GET['id'];

    //mysql_query($sqlag,$link);

    $delinfo = 'block';
}
if (isset($_GET['m']) && $_GET['m'] == 'add') {
    $addinfo = 'block';
    $msg = $_data['added_renter_successfully'];
}
if (isset($_GET['m']) && $_GET['m'] == 'up') {
    $addinfo = 'block';
    $msg = $_data['update_renter_successfully'];
} ?>


<?php

function agency_commission_date_sql($value) {
    $value = gw_trim($value);
    if ($value === '') return 'NULL';
    $date = DateTime::createFromFormat('d/m/Y', $value);
    if (!$date) $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date ? "'" . $date->format('Y-m-d') . "'" : 'NULL';
}

if (isset($_POST['submitformnew'])) {
    $paid_date_sql = agency_commission_date_sql(isset($_POST['paiddate']) ? $_POST['paiddate'] : '');
    if ($_POST['commissionidn'] == '') {
        if (gw_num($_SESSION['login_type']) != 5) {
            if ($accs_row = $agency_permissions) {
                // print_r($accs_row);die();
                if (gw_num($accs_row['add']) == 1) {
                } else {
                    redirectTo(WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sql11 = "INSERT INTO agent_commission(commission_contract_id,commission_amount,commission_paid_status,commission_agent_id, paid_date) values('$_POST[contactid]','$_POST[amountcommission]','$_POST[paidstatus]','$_GET[cid]',".$paid_date_sql.")";
        $res=mysql_query($sql11, $link);
        if(!$res){
            die(mysql_error());
        }
        redirectTo(WEB_URL . 'agency/agency_commission.php?cid='.(int)$_GET['cid'].'&m=add');
    } else {
        if (gw_num($_SESSION['login_type']) != 5) {
            if ($accs_row = $agency_permissions) {
                // print_r($accs_row);die();
                if (gw_num($accs_row['edit']) == 1) {
                } else {
                    redirectTo(WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sql22 = "UPDATE agent_commission SET commission_contract_id = '$_POST[contactid]', commission_amount = '$_POST[amountcommission]',commission_paid_status= '$_POST[paidstatus]',paid_date=".$paid_date_sql." WHERE commission_id='$_POST[commissionidn]'";

        $res=mysql_query($sql22, $link);
        if(!$res){
            die(mysql_error());
        }
        redirectTo(WEB_URL . 'agency/agency_commission.php?cid='.(int)$_GET['cid'].'&m=up');
    }

}


$contractid = '';
$commisionamnt = '';
$commissionpaidstatus = '';
$paiddate = '';
$commisionid = '';


if (isset($_GET['aid'])) {
    $sqlfored = mysql_query("SELECT agent_commission.* FROM agent_commission WHERE agent_commission.commission_id='" . $_GET['aid'] . "'");
    $roweditsql = mysql_fetch_array($sqlfored);

    $contractid = $roweditsql['commission_contract_id'];
    $commisionamnt = $roweditsql['commission_amount'];
    $commissionpaidstatus = $roweditsql['commission_paid_status'];
    $paiddate = $roweditsql['paid_date'];
    $commisionid = $roweditsql['commission_id'];
}


?>


<!-- Content Header (Page header) -->

<section class="content-header">
    <h1><?php echo 'Agency Commission'; ?></h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL ?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo 'Dashboard'; ?></a>
        </li>
        <li class="active"><?php echo 'Agency'; ?></li>
        <li class="active"><?php echo 'Agency Commission'; ?></li>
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
                <?php echo $_data['delete_renter_information']; ?> </div>
            <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i>
                </button>
                <h4><i class="icon fa fa-check"></i> <?php echo $_data['success']; ?> !</h4>
                <?php echo $msg; ?> </div>

            <div class="box box-info input-main dt-none">
                <div class="box-header">
                    <!--<h3 class="box-title"><?php echo 'Agency Commissions'; ?></h3>-->
                </div>


                <div class="box-body" style="background: white;">
                    <?php
                    $result1 = mysql_query("SELECT tbl_add_agency.* FROM tbl_add_agency WHERE tbl_add_agency.fid='" . $_GET['cid'] . "'");
                    $agentrow = mysql_fetch_array($result1); ?>
                    <div class="form-group">
                        <label>
                            Agency Name :
                        </label>
                        <label>
                            <?php echo $agentrow['floor_no']; ?>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            Email :
                        </label>
                        <label>
                            <?php echo $agentrow['email']; ?>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            Contact :
                        </label>
                        <label>
                            <?php echo $agentrow['contact']; ?>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            Address :
                        </label>
                        <label>
                            <?php echo $agentrow['address']; ?>
                        </label>
                    </div>


                </div>


                <div class="box-body" style="background: white;">
                    <?php
                    $result2 = mysql_query("SELECT tbl_add_agency_reps.* FROM tbl_add_agency_reps WHERE tbl_add_agency_reps.rid='" . $_GET['cid'] . "'");
                    while ($reprow = mysql_fetch_array($result2)) { ?>
                        <div>Representative</div>
                        <div class="form-group">
                            <label>
                                Rep Name :
                            </label>
                            <label>
                                <?php echo $reprow['d_name']; ?>
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                Rep Email :
                            </label>
                            <label>
                                <?php echo $reprow['d_email']; ?>
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                Rep Contact :
                            </label>
                            <label>
                                <?php echo $reprow['d_tel']; ?>
                            </label>
                        </div>
                    <?php } ?>


                </div>


                <div class="box-body" style="background: white;">

                    <div>Add Commission</div>
                    <form method="post">
                        <input type="hidden" name="commissionidn" value="<?php echo $commisionid; ?>">
                        <div class="form-group">
                            <label>
                                Contract
                            </label>

                            <select name="contactid" class="form-control" required="">
                                <option value="">Select</option>
                                <?php
                                $result5 = mysql_query("SELECT tbl_contract.* FROM tbl_contract WHERE tbl_contract.contract_agency='" . $_GET['cid'] . "'");
                                while ($contractrow = mysql_fetch_array($result5)) { ?>
                                    <?php
                                    $commission_contract_ref = gw_trim((string)$contractrow['contreact_ref_no']);
                                    if ($commission_contract_ref === '') {
                                        $commission_contract_ref = 'CON/' . gw_date('Y') . '/' . str_pad((int)$contractrow['contract_id'], 3, '0', STR_PAD_LEFT);
                                    }
                                    ?>
                                    <option value="<?php echo $contractrow['contract_id']; ?>" <?php if (gw_eq($contractrow['contract_id'] , $contractid)) {
                                        echo 'selected';
                                    } ?> >
                                        <?php echo gw_htmlspecialchars($commission_contract_ref, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php } ?>
                            </select>

                        </div>
                        <div class="form-group">
                            <label>
                                Amount :
                            </label>

                            <input class="form-control" value="<?php echo $commisionamnt; ?>" type="number"
                                   name="amountcommission" required="">

                        </div>
                        <div class="form-group">
                            <label>
                                Paid Status
                            </label>

                            <select name="paidstatus" class="form-control" required="">
                                <option value="0" <?php if ($commissionpaidstatus == '0') {
                                    echo 'selected';
                                } ?>>
                                    Unpaid
                                </option>
                                <option value="1" <?php if ($commissionpaidstatus == '1') {
                                    echo 'selected';
                                } ?>>
                                    Paid
                                </option>
                            </select>

                        </div>
                        <div class="form-group">
                            <label>
                                Paid Date
                            </label>

                            <input value="<?php echo $paiddate; ?>" class="form-control" type="text" name="paiddate"
                                   id="dtaeemployeefilter">

                        </div>

                        <div class="form-group">
                            <button type="submit" style="margin-top: 25px; border-radius:7px; background-color:#4a8f2e !important;" class="bg-success"  name="submitformnew">Submit</button>
                        </div>

                    </form>


                </div>


                <!-- /.box-header -->
                <div class="box-body">

                    <table class="table sakotable table-bordered table-striped dt-responsive">
                        <thead>
                        <tr>
                            <th><?php echo 'Contract Id'; ?></th>
                            <th><?php echo 'Unit'; ?></th>
                            <th><?php echo 'Commission Amount'; ?></th>
                            <th><?php echo 'Paid Status'; ?></th>
                            <th>
                                Action
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $result = mysql_query("SELECT agent_commission.*,tbl_contract.*,tbl_add_unit.*FROM agent_commission LEFT JOIN tbl_contract ON tbl_contract.contract_id=agent_commission.commission_contract_id LEFT JOIN tbl_add_unit ON tbl_contract.contract_entity_id=tbl_add_unit.uid WHERE agent_commission.commission_agent_id='" . $_GET['cid'] . "'");
                        while ($row = mysql_fetch_array($result)) {


                            ?>
                            <tr>
                                <td><?php
                                    $commission_row_ref = gw_trim((string)$row['contreact_ref_no']);
                                    if ($commission_row_ref === '') {
                                        $commission_row_ref = 'CON/' . gw_date('Y') . '/' . str_pad((int)$row['contract_id'], 3, '0', STR_PAD_LEFT);
                                    }
                                    echo gw_htmlspecialchars($commission_row_ref, ENT_QUOTES, 'UTF-8');
                                ?></td>
                                <td><?php echo $row['unit_no']; ?></td>
                                <td><?php echo $row['commission_amount']; ?></td>
                                <td>
                                    <?php if ((string)$row['commission_paid_status'] === '1') { ?>
                                        <span class="label label-success">Paid</span>
                                    <?php } else { ?>
                                        <span class="label label-warning">Unpaid</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <a class="btn btn-primary" data-toggle="tooltip"
                                       href="<?php echo WEB_URL; ?>agency/agency_commission.php?cid=<?php echo $_GET['cid']; ?>&aid=<?php echo $row['commission_id']; ?>"
                                       data-original-title="<?php echo $_data['edit_text']; ?>"><i
                                                class="fa fa-pencil"></i></a>
                                    <a class="btn btn-danger" data-toggle="tooltip"
                                       onClick="deleteRent(<?php echo $row['commission_id']; ?>);" href="javascript:;"
                                       data-original-title="<?php echo $_data['delete_text']; ?>"><i
                                                class="fa fa-trash-o"></i></a>


                                </td>
                            </tr>
                        <?php }
                        mysql_close($link); ?>
                        </tbody>
                    </table>
                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
    <script type="text/javascript">
        function deleteRent(Id) {
            var iAnswer = confirm("Are you sure you want to delete this Rent ?");
            if (iAnswer) {
                window.location = '<?php echo WEB_URL; ?>agency/aglist.php?id=' + Id;
            }
        }

        $(document).ready(function () {
            setTimeout(function () {
                $("#me").hide(300);
                $("#you").hide(300);
            }, 3000);
        });
    </script>
    <?php include('../footer.php'); ?>

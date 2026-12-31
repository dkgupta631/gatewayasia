<?php require_once __DIR__ . '/../php_compat.php';
include('../header_saas.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}


$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ", $link);
$role_qu = mysql_fetch_array($role_query);

$all_menus = array('Dashboard', 'Property-Management', 'CRM-Rental', 'CRM-Hotel', 'Operation', 'Account-Module', 'Biller-Module', 'Rate-Plan-Module', 'User-Access-Settings', 'User-Account-Management', 'Management-Committee', 'Complaints', 'Maintenance', 'Concierge-Management', 'House-Keeping-Management', 'Laundry-Management', 'Construction-Module', 'Agency', 'Settings', 'Control-Module', 'CMS-Module', 'Report');
$report_menus = ['Asset Report', 'Collection Report', 'Collection Summary Report', 'Contract Report', 'Contract Expiry Report', 'Employee Target Report', 'Deposit Report', 'Deposit Collection Report', 'Deposit Summary Report', 'Invoice Report', 'Invoice Detail Report', 'Invoice Summary Report', 'Occupancy Report', 'Occupancy History Report', 'Over Due Report', 'Monthly Revenue Report', 'Revenue Report', 'Revenue Contract Report', 'Revenue Contract Report History', 'Unit History Report', 'Unit Maintenance Report', 'Unit Status Report', 'Visitors Report'];


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Staff Users'", $link);

?>
    <!-- Content Header (Page header) -->

    <section class="content-header">
        <h1> Staff Users </h1>
        <div class="topbackplusaddzzq gj_gen_invs an_syuizteming">
            <a class="btn btn-primary loginBtn" data-toggle="tooltip"
               href="<?php echo WEB_URL . 'setting/staff_users_add_saas.php'; ?>"
               style="float: right"
               data-original-title="Add Sub Admin">Add Sub Admin</a>
        </div>
    </section>
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <!-- /.box-body -->
                <?php
                $delinfo = 'none';
                $addinfo = 'none';
                $msg = "";
                if (isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0) {
                    if (gw_num($_SESSION['login_type']) != 5) {
                        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Staff Users'", $link);
                        if ($accs_row = mysql_fetch_array($accs_qry)) {
                            // print_r($accs_row);die();
                            if (gw_num($accs_row['delete']) == 1) {
                            } else {
                                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                            }
                        } else {
                            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                        }
                    }


                    $sqlx = "DELETE FROM staff WHERE staff_id=" . $_GET['delid'];
                    mysql_query($sqlx, $link);

                    $delinfo = 'block';
                }

                if (isset($_GET['m']) && $_GET['m'] == 'add') {
                    $addinfo = 'block';
                    $msg = "Added Admin Information Successfully";
                }
                if (isset($_GET['m']) && $_GET['m'] == 'up') {
                    $addinfo = 'block';
                    $msg = "Updated Admin Information Successfully";
                }
                ?>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i
                                        class="fa fa-close"></i></button>
                            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
                            Deleted Staff Information Successfully.
                        </div>
                        <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i
                                        class="fa fa-close"></i></button>
                            <h4><i class="icon fa fa-check"></i> Success!</h4>
                            <?php echo $msg; ?> </div>
                        <div class="box box-info">
                            <div class="box-header">
                                <h3 class="box-title">Staff Users List</h3>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                                <table class="table sakotable table-bordered table-striped dt-responsive">
                                    <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $result = mysql_query("SELECT * from staff a  order by a.staff_id DESC", $link);
                                    if (gw_num($role_qu['role_id']) == 15) {
                                        $result = mysql_query("SELECT * from staff a where a.user_id='$user_id' order by a.staff_id DESC", $link);
                                    }

                                    while ($row = mysql_fetch_array($result)) {
                                        $phpdate = gw_strtotime($row['created_at']);
                                        $date = gw_date('d/m/Y H:i:s', $phpdate);

                                        $role_name = '------';

                                        $rl_result = mysql_query("SELECT * FROM roles WHERE role_id =" . $row['role_id'], $link);
                                        if ($rl_row = mysql_fetch_array($rl_result)) {
                                            $role_name = $rl_row['role_name'];
                                        }
                                        ?>
                                        <tr>
                                            <td><?php echo $row['s_name']; ?></td>
                                            <td><?php echo $row['s_email']; ?></td>
                                            <td><?php echo $row['s_contact']; ?></td>
                                            <td><?php echo $role_name; ?></td>
                                            <td>
                                                <a class="btn btn-primary" data-toggle="tooltip"
                                                   href="<?php echo WEB_URL; ?>setting/staff_users_add_saas.php?spid=<?php echo $row['staff_id']; ?>"
                                                   data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                                                <a class="btn btn-danger" data-toggle="tooltip"
                                                   onclick="deleteAdmin(<?php echo $row['staff_id']; ?>);"
                                                   href="javascript:;" data-original-title="Delete"><i
                                                            class="fa fa-trash-o"></i></a>
                                            </td>
                                        </tr>
                                    <?php }
                                    mysql_close($link); ?>
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /.box -->
                    </div>
                    <!-- /.col -->
                </div>
            </div>
            <!-- /.box -->
        </div>
    </div>
    </section>
    <!-- /.row -->
    <script type="text/javascript">
        function deleteAdmin(Id) {
            var iAnswer = confirm("Are you sure you want to delete this Developer it will affect all related entities ?");
            if (iAnswer) {
                window.location = '<?php echo WEB_URL;?>setting/staff_users_saas.php?delid=' + Id;
            }
        }

        if ($('#role_id').val() == 12) {
            $('.gj_mainten_staff_only').slideDown();
        } else {
            $('.gj_mainten_staff_only').slideUp();
        }

        $(document).on('change', '#role_id', function (e) {
            if ($('#role_id').val() == 12) {
                $('.gj_mainten_staff_only').slideDown();
            } else {
                $('.gj_mainten_staff_only').slideUp();
            }
        });
    </script>
<?php include('../footer.php'); ?>
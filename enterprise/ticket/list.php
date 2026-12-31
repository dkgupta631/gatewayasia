<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');
include_once get_lang_path('lang_complain_list.php');

$common = Common::getInstance();
$user_id = $_SESSION['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ", $link);
$role_qu = mysql_fetch_array($role_query);

if (!empty($_GET['id'])) {
    $sqlx = "DELETE FROM `tbl_ticket` WHERE complain_id = " . (int)$_GET['id'];
    mysql_query($sqlx, $link);
}
$buildings = $common->getQuery("select * from tbl_add_building_info");
$form_url = EPMS_URL . "ticket/list.php";
?>


<!-- Main content -->
<section class="content">
    <style>
        .form-group{
            width: auto!important;
        }
    </style>
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-info">
                <h3 class="box-title"><?php echo "Ticket List"; ?></h3>

                <div class="topbackplusadd">
                    <a class="btn btn-primary" data-toggle="tooltip" href="add_ticket.php"
                       data-original-title="Add Ticket"><i class="fa fa-plus"></i></a>
                </div>

                <div class="box-body">
                    <div class="gj_filt_unit gj_comp_filt">
                        <form class="form-inline" action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">


                            <div class="form-group">
                                <label for="filter_date"> Filter From date:</label>
                                <input class="form-control" type="date" name="filter_date" max="<?php echo gw_date('Y-m-d')?>"
                                       value="<?php echo (!empty($_GET['filter_date'])?$_GET['filter_date']:gw_date('Y-m-d'))?>">
                            </div>
                            <div class="form-group">
                                <label for="filter_date_to"> Filter To date:</label>
                                <input class="form-control" type="date" name="filter_date_to" min="<?php echo (!empty($_GET['filter_date_to'])?$_GET['filter_date_to']:gw_date('Y-m-d'))?>"
                                       value="<?php echo (!empty($_GET['filter_date_to'])?$_GET['filter_date_to']:gw_date('Y-m-d'))?>">
                            </div>
                            <div class="form-group">
                                <label for="assigned_to"> Filter by Developer:</label>
                                <select name="filter_dev_id" class="form-control">
                                    <option value="">
                                        Select
                                    </option>
                                    <?php
                                    $result_all_members_array = mysql_query("SELECT *  FROM tbl_add_admin", $link);
                                    while ($allmember = mysql_fetch_object($result_all_members_array)) { ?>
                                        <option value="<?php echo $allmember->aid; ?>" <?php if (!empty($_GET['filter_dev_id']) && gw_eq($_GET['filter_dev_id'] , $allmember->aid)) {
                                            echo 'selected';
                                        } ?>><?php echo $allmember->name; ?></option>
                                    <?php }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="assigned_to"> Filter by Property:</label>
                                <select name="filter_bldid" class="form-control">
                                    <option value="">
                                        Select
                                    </option>
                                    <?php
                                    foreach ($buildings as $build) { ?>
                                        <option value="<?php echo $build["bldid"]; ?>" <?php if (!empty($_GET['filter_bldid']) && gw_eq($_GET['filter_bldid'] , $build["bldid"])) {
                                            echo 'selected';
                                        } ?>><?php echo "BR_".$build["bldid"].'('.$build["name"].')'; ?></option>
                                    <?php }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
                        </form>
                    </div>

                    <table class="table complaintlist table-bordered table-striped dt-responsive">
                        <thead>
                        <tr>
                            <th>Ticket NO</th>
                            <th>Developer</th>
                            <th><?php echo $_data['text_7']; ?></th>
                            <th><?php echo $_data['text_5']; ?></th>
                            <th><?php echo $_data['text_6']; ?></th>
                            <th>Status</th>
                            <th><?php echo $_data['action_text']; ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $comp_qry = '';
                        $sd_qry = '';
                        $unit_qry = '';

                        if (isset($_GET['filter_dev_id']) && $_GET['filter_dev_id']) {
                            $comp_qry = " AND assigned_to='" . $_GET['filter_dev_id'] . "'";
                        }

                        if(!empty($_GET['filter_date'])&&!empty($_GET['filter_date_to'])){
                            $sd_qry = " AND c_date>='" . $_GET['filter_date'] . "' and c_date<='" . $_GET['filter_date_to'] . "'";
                        }else if(!empty($_GET['filter_date'])){
                            $sd_qry = " AND c_date='" . $_GET['filter_date'] . "'";
                        }else if(!empty($_GET['filter_date_to'])){
                            $sd_qry = " AND c_date='" . $_GET['filter_date_to'] . "'";
                        }

                        if (isset($_GET['filter_bldid']) && $_GET['filter_bldid']) {
                            $sd_qry = " AND complex_id='" . $_GET['filter_bldid'] . "'";
                        }

                        if (gw_num($role_qu['role_id']) == 15) {
                            $uquery = " AND user_id='" . $user_id . "'";
                            $result = mysql_query("SELECT * FROM tbl_ticket  where complain_id IS NOT NULL" . $uquery . $comp_qry . $sd_qry . $unit_qry . " order by complain_id", $link);
                        } else {
                            $result = mysql_query("SELECT * FROM tbl_ticket  where complain_id IS NOT NULL" . $comp_qry . $sd_qry . $unit_qry . " order by complain_id", $link);
                        }
                        while ($row = mysql_fetch_array($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row['complaint_code']; ?></td>
                                <td>
                                    <?php
                                    $dev = $common->getSingeRow("select name from tbl_add_admin where aid='" . $row['assigned_to'] . "' limit 1");
                                    if ($dev) {
                                        echo $dev['name'];
                                    } else {
                                        echo "Not available";
                                    }
                                    ?>
                                </td>
                                <td><?php echo gw_date('d-m-Y', gw_strtotime($row['c_date'])); ?></td>
                                <td><?php echo $row['c_title']; ?></td>
                                <td><?php echo $row['c_description']; ?></td>
                                <td><?php echo ucwords($row['status']); ?></td>
                                <td>
                                    <?php if ($row['status'] == 'open') { ?>
                                        <a class="btn btn-primary" data-toggle="tooltip"
                                           href="<?php echo EPMS_URL; ?>ticket/add_ticket.php?id=<?php echo $row['complain_id']; ?>"
                                           data-original-title="<?php echo $_data['edit_text']; ?>"><i
                                                    class="fa fa-pencil"></i></a>

                                        <a class="btn btn-danger" data-toggle="tooltip"
                                           onClick="deleteComplain(<?php echo $row['complain_id']; ?>);"
                                           href="javascript:;"
                                           data-original-title="<?php echo $_data['delete_text']; ?>"><i
                                                    class="fa fa-trash-o"></i></a>
                                    <?php } else { ?>
                                        <a class="btn btn-primary" data-toggle="tooltip" disabled
                                           href="javascript:void(0);"
                                           data-original-title="<?php echo $_data['edit_text']; ?>"><i
                                                    class="fa fa-pencil"></i></a>

                                        <a class="btn btn-danger" data-toggle="tooltip" disabled
                                           href="javascript:void(0);"
                                           data-original-title="<?php echo $_data['delete_text']; ?>"><i
                                                    class="fa fa-trash-o"></i></a>
                                    <?php } ?>

                                    <div id="nurse_view_<?php echo $row['complain_id']; ?>" style="z-index: 999999"
                                         class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                                         aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header orange_header">
                                                    <button aria-label="Close" data-dismiss="modal" class="close"
                                                            type="button"><span aria-hidden="true"><i
                                                                    class="fa fa-times-circle"></i></span></button>
                                                    <h3 class="modal-title"><?php echo $_data['text_1_1']; ?></h3>
                                                </div>
                                                <div class="modal-body model_view" align="center">&nbsp;
                                                    <div>
                                                        <!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $image;
                                                        ?>" />--></div>
                                                    <div class="model_title"><?php echo $row['c_title']; ?></div>
                                                </div>
                                                <div class="modal-body">
                                                    <h3 style="text-decoration:underline;"><?php echo 'Details Information'; ?></h3>
                                                    <div class="row">
                                                        <div class="col-xs-12 jaz">

                                                            <table class="table tablcss">
                                                                <tbody>

                                                                <tr>
                                                                    <td><b><?php echo $_data['text_7']; ?> :</b></td>
                                                                    <td> <?php echo $row['c_date']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><b><?php echo $_data['text_5']; ?> :</b></td>
                                                                    <td> <?php echo $row['c_title']; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><b><?php echo $_data['text_6']; ?> :</b></td>
                                                                    <td> <?php echo $row['c_description']; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><b><?php echo 'Resolved'; ?> :</b></td>
                                                                    <td> <?php echo $row['c_re']; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><b><?php echo 'Department'; ?> :</b></td>
                                                                    <td> <?php echo $row['c_dp']; ?> </td>
                                                                </tr>

                                                                </tbody>
                                                            </table>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                    </div>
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
        function deleteComplain(Id) {
            var iAnswer = confirm("Are you sure you want to delete this Complain ?");
            if (iAnswer) {
                window.location = '<?php echo EPMS_URL; ?>ticket/list.php?id=' + Id;
            }
        }

        $(document).ready(function () {
            setTimeout(function () {
                $("#me").hide(300);
                $("#you").hide(300);
            }, 3000);


            var tablecomplain = $('.complaintlist').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'csv', 'excel', 'pdf', 'print'
                ],
                aaSorting: [[0, 'desc']],
                select: true,

            });

            /*$('#buildingselect').on( 'change', function () {
             tablecomplain
                 .columns( 0 )
                 .search( this.value )
                 .draw();
         } );
            $('#floorselectnew').on( 'change', function () {
             tablecomplain
                 .columns( 0 )
                 .search( this.value )
                 .draw();
         } );
              $('#unitselectnew').on( 'change', function () {
             tablecomplain
                 .columns( 0 )
                 .search( this.value )
                 .draw();
         } );*/


        });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('body').on('change', '#buildingselect', function () {
                var buildid = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "unit/ajaxselectbuild.php"; ?>',

                    data: {buildid: buildid},
                    success: function (data) {
                        $('#floorselectnew').html(data);

                    },

                });
            });

            $('body').on('change', '#floorselectnew', function () {
                var subdiv = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "unit/ajaxselectunit.php"; ?>',

                    data: {floorid: subdiv},
                    success: function (data) {
                        $('#unitselectnew').html(data);

                    },

                });
            });
        });
    </script>
    <?php include('../footer.php'); ?>

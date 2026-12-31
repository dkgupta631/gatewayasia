<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'HKRS Calender View'", $link);
// if ($_SESSION['login_type'] != 5) {
//     if ($accs_row = mysql_fetch_array($accs_qry)) {
//         // print_r($accs_row);die();
//         if ($accs_row['list'] == 1) {
//         } else {
//             header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//         }
//     } else {
//         header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//     }
// }

?>
<?php

include(ROOT_PATH . 'language/' . $lang_code_global . '/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$voidinfo = 'none';
$msg = "";

if (isset($_GET['m']) && $_GET['m'] == 'add') {
    $addinfo = 'block';
    $msg = 'Added successfully';
}

if (isset($_GET['m']) && $_GET['m'] == 'up') {
    $addinfo = 'block';
    $msg = 'Updated successfully';
}

if (isset($_GET['s']) && $_GET['s'] == 'ok') {
    $addinfo = 'block';
    $msg = 'Status Updated successfully';
}

if (isset($_GET['a']) && $_GET['a'] == 'ok') {
    $addinfo = 'block';
    $msg = 'Alloted successfully';
}

$form_url = WEB_URL . "house_keeping/hkrs_calender_view.php";

$srt_date = gw_date('Y-m-d');
$end_date = gw_date('Y-m-d');

if (isset($_GET['srh_hkrs_calender_date']) && $_GET['srh_hkrs_calender_date']) {
    $srt_date = gw_date('Y-m-d', gw_strtotime($_GET['srh_hkrs_calender_date']));
}

$week_array = array();
$period = new DatePeriod(
    new DateTime($srt_date),
    new DateInterval('P1D'),
    6
);

foreach ($period as $day) {
    $week_array[$day->format('l')] = $day->format('Y-m-d');
    $end_date = $day->format('Y-m-d');
}

$prv_date = gw_date('Y-m-d', gw_strtotime('-1 day', gw_strtotime($srt_date)));
$nxt_date = gw_date('Y-m-d', gw_strtotime('+1 day', gw_strtotime($end_date)));

$time_array = array(
    '12:00 am' => '12: 00 AM',
    '01:00 am' => '01: 00 AM',
    '02:00 am' => '02: 00 AM',
    '03:00 am' => '03: 00 AM',
    '04:00 am' => '04: 00 AM',
    '05:00 am' => '05: 00 AM',
    '06:00 am' => '06: 00 AM',
    '12:00 pm' => '12: 00 PM',
    '06:00 pm' => '06: 00 PM',
    '07:00 pm' => '07: 00 PM',
    '08:00 pm' => '08: 00 PM',
    '09:00 pm' => '09: 00 PM',
    '10:00 pm' => '10: 00 PM',
    '11:00 pm' => '11: 00 PM',
);

$filter_status = (int)$_GET["filter_status"];

if (isset($_POST['hkrs_sasgn_time_id'])) {
    if (isset($_POST['hkrs_sasgn_complete_status']) && $_POST['hkrs_sasgn_complete_status']) {

    } else {
        $_POST['hkrs_sasgn_complete_status'] = 2;
    }

    $sql_update = "UPDATE `hkrs_sassign_time_table` set hkrs_sasgn_complete_status = '$_POST[hkrs_sasgn_complete_status]', hkrs_sasgn_remarks = '$_POST[hkrs_sasgn_remarks]' where hkrs_sasgn_time_id= '" . (int)$_POST['hkrs_sasgn_time_id'] . "'";

    if (mysql_query($sql_update, $link)) {
        $succ_msg = "Status update successfully";
        $url = WEB_URL . 'house_keeping/hkrs_calender_view.php?s=ok';
    } else {
        $succ_msg = "Status update failed";
        $url = WEB_URL . 'house_keeping/hkrs_calender_view.php?s=nok';
    }

    header("Location: $url");
}

if (isset($_POST['hkrs_sasgn_id'])) {
    if (isset($_POST['hkrs_sasgn_complex']) && $_POST['hkrs_sasgn_complex']) {
    } else {
        $_POST['hkrs_sasgn_complex'] = 0;
    }

    if (isset($_POST['hkrs_sasgn_subdivision']) && $_POST['hkrs_sasgn_subdivision']) {
    } else {
        $_POST['hkrs_sasgn_subdivision'] = 0;
    }

    if (isset($_POST['hkrs_sasgn_unit']) && $_POST['hkrs_sasgn_unit']) {
    } else {
        $_POST['hkrs_sasgn_unit'] = 0;
    }

    $last_id = $_POST['hkrs_sasgn_id'];

    $item_sql = "INSERT INTO `hkrs_sassign_dets_table`(hkrs_sasgn_id,hkrs_sasgn_complex,hkrs_sasgn_subdivision,hkrs_sasgn_unit) VALUES ('" . $last_id . "','" . $_POST['hkrs_sasgn_complex'] . "','" . $_POST['hkrs_sasgn_subdivision'] . "','" . $_POST['hkrs_sasgn_unit'] . "')";
    // echo $item_sql;
    // die();
    if ($result_itm_qry = mysql_query($item_sql, $link)) {
        $hkrs_sasgn_det_id = mysql_insert_id();

        $itm_sql_x = "INSERT INTO `hkrs_sassign_time_table`(hkrs_sasgn_det_id,hkrs_sasgn_id,hkrs_sasgn_day,hkrs_sasgn_from_to) VALUES ('" . $hkrs_sasgn_det_id . "','" . $last_id . "','" . $_POST['hkrs_sasgn_day'] . "','" . $_POST['hkrs_sasgn_from_to'] . "')";
        // echo $itm_sql_x;
        // die();
        if (mysql_query($itm_sql_x, $link)) {
            $succ_msg = "Allot successfully";
            $url = WEB_URL . 'house_keeping/hkrs_calender_view.php?a=ok';
        } else {
            $succ_msg = "Allot failed";
            $url = WEB_URL . 'house_keeping/hkrs_calender_view.php?a=nok';
        }
    } else {
        $url = WEB_URL . 'house_keeping/hkrs_calender_view.php?a=nok';
    }


    header("Location: $url");
}
?>
    <!-- Content Header (Page header) -->

    <section class="content-header gj_lead_sec">
        <h1>HKRS Calender View</h1>

        <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL ?>dashboard.php"><i
                            class="fa fa-dashboard"></i><?php echo $_data['home_breadcam']; ?></a></li>

            <li class="active">HKRS Calender View</li>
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

            <div id="me_void" class="alert alert-danger alert-dismissable" style="display:<?php echo $voidinfo; ?>">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i>
                </button>
                <h4><i class="icon fa fa-ban"></i><?php echo 'Void'; ?> !</h4>
                Void HKRS Calender View successfully
            </div>

            <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i>
                </button>
                <h4><i class="icon fa fa-check"></i> <?php echo $_data['success']; ?> !</h4>
                <?php echo $msg; ?> </div>

            <div class="box box-info input-main">
                <div class="box-header">
                    <h3 class="box-title">HKRS Calender View</h3>
                </div>
                <!-- /.box-header -->


                <div class="box-body">
                    <div class="gj_cal_brcmb text-right">
                        <a href="<?php echo $form_url; ?>" class="btn-link btn-success gj_cal_home"><i
                                    class="fa fa-home"></i> </a>

                        <a href="<?php echo $form_url . '?srh_hkrs_calender_date=' . $prv_date; ?>" class="gj_cal_prev"><img
                                    src="<?php echo WEB_URL . 'img/arrow_large_left.png'; ?>" title="Back"
                                    alt="Back"></a> <?php echo $srt_date; ?> - <?php echo $end_date; ?>

                        <a href="<?php echo $form_url . '?srh_hkrs_calender_date=' . $nxt_date; ?>" class="gj_cal_next"><img
                                    src="<?php echo WEB_URL . 'img/arrow_large_right.png'; ?>" title="Forward"
                                    alt="Forward"></a>
                    </div>

                    <div class="gj_hkrs_calender_filter">
                        <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">

                        </form>
                        <div class="box-body">
                            <a href="/house_keeping/hkrs_calender_view.php?filter_status=3"
                               class="btn btn-primary gj_aval_clr">Available</a>
                            <a href="/house_keeping/hkrs_calender_view.php?filter_status=2"
                               class="btn btn-success gj_allot_clr">Alloted</a>
                            <a href="/house_keeping/hkrs_calender_view.php?filter_status=1"
                               class="btn btn-warning gj_comp_clr">Complete</a>
                            <!-- <button type="button" class="btn btn-danger gj_break_clr">Break</button>-->
                        </div>
                    </div>

                    <div class="gj_cal_tble_div table-responsive">
                        <table class="table hkrs_calender_lists table-bordered table-striped dt-responsive">
                            <?php foreach ($week_array as $wakey => $wavalue) { ?>
                                <tr>
                                    <?php if (gw_eq($srt_date , $value)) { ?>
                                        <th class="gj_hkrs_cal_hdng gj_hkrs_cal_curdate_th">
                                            <span><?php echo $wakey; ?>, <?php echo gw_date('d-m-Y', gw_strtotime($wavalue)); ?></span>
                                        </th>
                                    <?php } else { ?>
                                        <th class="gj_hkrs_cal_hdng">
                                            <span><?php echo $wakey; ?>, <?php echo gw_date('d-m-Y', gw_strtotime($wavalue)); ?></span>
                                        </th>
                                    <?php } ?>

                                    <?php $resl_ts = mysql_query("SELECT a.* FROM hkrs_timeslot_table as a WHERE a.hkrs_ts_day ='" . $wakey . "'");
                                    while ($row_ts = mysql_fetch_array($resl_ts)) { ?>
                                        <th class="gj_hkrs_time_th"><?php echo strtoupper($row_ts['hkrs_ts_from']) . ' - ' . strtoupper($row_ts['hkrs_ts_to']); ?></th>
                                    <?php } ?>

                                    <!-- <?php foreach ($time_array as $timekey => $timevalue) { ?>
                  <th class="gj_hkrs_time_th"><?php echo $timevalue; ?></th>
                <?php } ?> -->

                                    <!-- <th>12:00 AM</th>
                                    <th>01:00 AM</th>
                                    <th>02:00 AM</th>
                                    <th>03:00 AM</th>
                                    <th>04:00 AM</th>
                                    <th>05:00 AM</th>
                                    <th>06:00 AM</th>
                                    <th>12:00 PM</th>
                                    <th>06:00 PM</th>
                                    <th>07:00 PM</th>
                                    <th>08:00 PM</th>
                                    <th>09:00 PM</th>
                                    <th>10:00 PM</th>
                                    <th>11:00 PM</th> -->
                                </tr>

                                <?php $result = mysql_query("SELECT a.*, staff.s_name, staff.s_contact FROM hkrs_staff_assign_table as a LEFT JOIN staff ON staff.staff_id = a.hkrs_staff WHERE a.hkrs_sasgn_id IS NOT NULL" . $hs_date_qry . $hs_clx_qry . $hs_flr_qry . $hs_unt_qry . $hs_sts_qry);
                                while ($row = mysql_fetch_array($result)) { ?>
                                    <tr>
                                        <td class="gj_hkrs_cal_staff_td"><?php echo $row['s_name']; ?></td>

                                        <?php $resl_ts = mysql_query("SELECT a.* FROM hkrs_timeslot_table as a WHERE a.hkrs_ts_day ='" . $wakey . "'");
                                        while ($row_ts = mysql_fetch_array($resl_ts)) {
                                            $rts_val = $row_ts['hkrs_ts_from'] . ' - ' . $row_ts['hkrs_ts_to']; ?>

                                                <?php
                                            $cal_sts = '<p data-id="' . $row['hkrs_sasgn_id'] . '" 
                      data-day="' . $wakey . '" data-time="' . $rts_val . '" class="gj_aval_clr gj_aval_sec btn btn-primary">Available</p>';
                                            if(gw_num($filter_status)>0 &&gw_num($filter_status)!=3){
                                                $cal_sts="";
                                            }
                                                $res_time_hkrs = mysql_query("SELECT * FROM hkrs_sassign_time_table WHERE hkrs_sasgn_id =" . $row['hkrs_sasgn_id'] . " AND hkrs_sasgn_from_to='" . $rts_val . "' AND hkrs_sasgn_day='" . $wakey . "'");
                                                while ($row_time_hkrs = mysql_fetch_array($res_time_hkrs)) {
                                                    if (gw_num($row_time_hkrs['hkrs_sasgn_complete_status']) == 1) {
                                                        if(gw_num($filter_status)==1||gw_num($filter_status)==0)
                                                        $cal_sts = '<p data-id="' . $row_time_hkrs['hkrs_sasgn_time_id'] . '" class="gj_comp_clr gj_comp_sec btn btn-warning">Complete</p>';
                                                    }else if(gw_num($row_time_hkrs['hkrs_sasgn_complete_status']) == 2){
                                                        if(gw_num($filter_status)==2||gw_num($filter_status)==0)
                                                        $cal_sts = '<p data-id="' . $row_time_hkrs['hkrs_sasgn_time_id'] . '" class="gj_allot_clr gj_allot_sec btn btn-success">Alloted</p>';
                                                    }

                                                    /*$current_time = $wavalue.' '.$timekey;
                                                    $srt_time = date('Y-m-d h:i a', strtotime($row_time_hkrs['hkrs_sasgn_from']));
                                                    $end_time = date('Y-m-d h:i a', strtotime($row_time_hkrs['hkrs_sasgn_to']));
                                                    $date1 = DateTime::createFromFormat('Y-m-d h:i a', $current_time);
                                                    $date2 = DateTime::createFromFormat('Y-m-d h:i a', $srt_time);
                                                    $date3 = DateTime::createFromFormat('Y-m-d h:i a', $end_time);
                                                    if ($date1 >= $date2 && $date1 <= $date3) {
                                                      $cal_sts =  '<p class="gj_allow_clr gj_allow_sec btn btn-success">Allowed</p>';
                                                    }*/ ?>
                                                <?php } ?>
                                                <?php
                                            if (!empty($cal_sts)||gw_num($filter_status)==0){
                                                echo '<td class="gj_hkrs_cal_nor_td">'.$cal_sts.'</td>';
                                            }
                                                ?>

                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            <?php } ?>
                        </table>
                    </div>

                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>

    <!-- Complete Modal start -->
    <div id="gj_CompleteModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close gj_trm_cse">&times;</button>

                    <h4 class="modal-title">Alloted Details</h4>
                </div>

                <div class="modal-body">
                    <div class="gj_compdet_div"></div>

                    <div class="gj_compdet_form_div">
                        <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="hkrs_sasgn_time_id" class="gj_hkrs_sasgn_time_id">
                            <select class="form-control gj_com_sts" name="hkrs_sasgn_complete_status">
                                <option value="0">Is Complete</option>
                                <option value="1">Yes</option>
                                <option value="2">No</option>
                            </select>

                            <textarea class="form-control gj_com_remrk" name="hkrs_sasgn_remarks"
                                      placeholder="Enter your Remarks"></textarea>

                            <button type="submit" class="gj_com_submit btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default gj_trm_cse">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Complete Modal end -->

    <!-- Allot Modal start -->
    <div id="gj_AllotModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close gj_alltrm_cse">&times;</button>

                    <h4 class="modal-title">Allot Staff</h4>
                </div>

                <div class="modal-body">
                    <div class="gj_alldet_div"></div>

                    <div class="gj_alldet_form_div">
                        <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="hkrs_sasgn_id" class="gj_hkrs_sasgn_id">

                            <select name="hkrs_sasgn_complex" id="hkrs_sasgn_complex">
                                <option value="0"> Select Complex</option>
                                <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC", $link);
                                while ($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                    <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if (gw_eq($hkrs_sasgn_complex , $row_cpomplex['bldid'])) {
                                        echo 'selected';
                                    } ?> > <?php echo $row_cpomplex['name']; ?> </option>
                                <?php } ?>
                            </select>

                            <select name="hkrs_sasgn_subdivision" id="hkrs_sasgn_subdivision">
                                <option value="0"> Select Sub Division</option>
                            </select>

                            <select name="hkrs_sasgn_unit" id="hkrs_sasgn_unit">
                                <option value="0"> Select Unit</option>
                            </select>

                            <input type="hidden" value="" name="hkrs_sasgn_day" class="gj_hkrs_sasgn_day">

                            <input type="hidden" value="" name="hkrs_sasgn_from_to" class="gj_hkrs_sasgn_from_to">

                            <button type="submit" class="gj_allot_submit btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default gj_alltrm_cse">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Allot Modal end -->

    <!-- /.row -->
    <script type="text/javascript">
        $(document).ready(function () {
            setTimeout(function () {
                $("#me").hide(700);
                $("#you").hide(700);
                $("#me_void").hide(700);
            }, 7000);

            /*var tablecheck=$('.hkrs_calender_lists').DataTable( {
                  dom: 'Bfrtip',
                  buttons: [
                    'csv', 'excel', 'pdf', 'print'
                  ],
                  aaSorting: [[0, 'desc']],
                  select: true,

            } );

            $('#inv_no_filter').on( 'keyup', function () {
              tablecheck
                  .columns( 0 )
                  .search( this.value )
                  .draw();
            } );*/
        });

        $('body').on('click', '.gj_aval_sec', function () {
            var hkrs_sasgn_id = $(this).data('id');
            var hkrs_sasgn_day = $(this).data('day');
            var hkrs_sasgn_from_to = $(this).data('time');

            $('.gj_hkrs_sasgn_id').val(hkrs_sasgn_id);
            $('.gj_hkrs_sasgn_day').val(hkrs_sasgn_day);
            $('.gj_hkrs_sasgn_from_to').val(hkrs_sasgn_from_to);
            $('#gj_AllotModal').modal('show');
        });

        $('body').on('click', '.gj_alltrm_cse', function () {
            $('.gj_hkrs_sasgn_id').val('');
            $('.gj_hkrs_sasgn_day').val('');
            $('.gj_hkrs_sasgn_from_to').val('');
            $('#gj_AllotModal').modal('hide');
        });

        $('body').on('click', '.gj_allot_sec', function () {
            var hkrs_sasgn_time_id = $(this).data('id');
            $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL . "house_keeping/ajax_hk.php"; ?>',

                data: {hkrs_sasgn_time_id: hkrs_sasgn_time_id, type: 'get_alloted_details'},
                success: function (data) {
                    if (data) {
                        $('.gj_compdet_div').html(data);
                        $('.gj_hkrs_sasgn_time_id').val(hkrs_sasgn_time_id);
                        $('#gj_CompleteModal').modal('show');
                    } else {
                        $('.gj_compdet_div').html('');
                        $('.gj_hkrs_sasgn_time_id').val('');
                        $('#gj_CompleteModal').modal('hide');
                    }
                },
            });
        });

        $('body').on('click', '.gj_trm_cse', function () {
            $('.gj_compdet_div').html('');
            $('.gj_hkrs_sasgn_time_id').val('');
            $('.gj_com_sts').val('0');
            $('.gj_com_remrk').val('');
            $('#gj_CompleteModal').modal('hide');
        });

        $('body').on('change', '#hkrs_sasgn_complex', function () {
            var buildid = $(this).val();
            $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL . "unit/ajaxselectbuild.php"; ?>',

                data: {buildid: buildid},
                success: function (data) {
                    $('#hkrs_sasgn_subdivision').html(data);
                },
            });
        });

        $('body').on('change', '#hkrs_sasgn_subdivision', function () {
            var floorid = $(this).val();
            $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL . "unit/ajaxselectunit.php"; ?>',

                data: {floorid: floorid},
                success: function (data) {
                    $('#hkrs_sasgn_unit').html(data);
                },
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('body').on('change', '#srh_complex', function () {
                var buildid = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "unit/ajaxselectbuild.php"; ?>',

                    data: {buildid: buildid},
                    success: function (data) {
                        $('#floorselect').html(data);

                    },

                });
            });

            $('body').on('change', '#floorselect', function () {
                var floorid = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "unit/ajaxselectunit.php"; ?>',

                    data: {floorid: floorid, all: 'all'},
                    success: function (data) {
                        $('#unitselect').html(data);

                    },

                });
            });

            if ($('#srh_complex').val()) {
                var buildid = $('#srh_complex').val();
                var floor = $('.gj_srh_floor_hdn').val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "unit/ajaxselectbuild.php"; ?>',

                    data: {buildid: buildid, floor: floor},
                    success: function (data) {
                        $('#floorselect').html(data);

                        if ($('.gj_srh_floor_hdn').val()) {
                            var floorid = $('.gj_srh_floor_hdn').val();
                            var unit = $('.gj_srh_unit_hdn').val();
                            $.ajax({
                                type: 'POST',
                                url: '<?php echo WEB_URL . "unit/ajaxselectunit.php"; ?>',

                                data: {floorid: floorid, unit: unit, all: 'all'},
                                success: function (data) {
                                    $('#unitselect').html(data);

                                },

                            });
                        }
                    },

                });
            }
        });
    </script>
<?php include('../footer.php'); ?>
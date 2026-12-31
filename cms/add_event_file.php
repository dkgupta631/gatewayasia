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
include(ROOT_PATH . 'language/' . $lang_code_global . '/lang_member_type_setup.php');
include('config.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'", $link);
if (gw_num($_SESSION['login_type']) != 5) {
    if ($accs_row = mysql_fetch_array($accs_qry)) {
        // print_r($accs_row);die();
        if (gw_num($accs_row['list']) == 1) {
        } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
    } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
}
$page_name = "ads_category";
$msg = '';

if (isset($_POST['add_ads'])) {
    $cat = $_POST['ad_category'];
    $title = $_POST['ad_title'];

    //for image upload
    if ((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {

        //print_r($_FILES['uploaded_file']);
        $img_name = $_FILES['uploaded_file']['name'];
        $tmp_name = $_FILES['uploaded_file']['tmp_name'];
        $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
        $img_ex_lc = strtolower($img_ex);
        $new_img_name = uniqid("img-", true) . '.' . $img_ex_lc;
        $img_upload_path = ROOT_PATH . '/img/upload/' . $new_img_name;
        move_uploaded_file($tmp_name, $img_upload_path);

    }

    if (isset($_GET['cc_id'])) {
        $sql_query = "UPDATE ads_category SET ads_category='$cat' WHERE id=" . $_GET['cc_id'];
        $query = mysql_query($sql_query, $link);
        if ($query) {

            $msg = "Updated Successfully";
            redirectTo(WEB_URL . 'cms/add_ads.php?m=up');

        } else {
            die(mysql_error());

        }
    } else {
        $sql_query = "INSERT INTO ads(title, image, category) values('$title', '$new_img_name', '$cat')";
        $query = mysql_query($sql_query, $link);
        if ($query) {

            $msg = "Added Successfully";
            redirectTo(WEB_URL . 'cms/add_ads.php?m=add');

        } else {

            die(mysql_error());

        }
    }

}
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if (isset($_GET['m']) && $_GET['m'] == 'add') {
    $addinfo = 'block';
    $msg = "Added Successfully";
}
if (isset($_GET['m']) && $_GET['m'] == 'up') {
    $addinfo = 'block';
    $msg = "Updated Successfully";
}
if (isset($_GET['m']) && $_GET['m'] == 'del') {
    $delinfo = 'block';
    $msg = "Deleted Successfully";
}
if (isset($_GET["img_id"])) {
    $id = $_GET['img_id'];
    $sql_query = "UPDATE events SET status='inactive' WHERE id='$id'";
    $query = mysql_query($sql_query, $link);
    if ($query) {
        redirectTo(WEB_URL . 'cms/add_ads.php?m=del');
    } else {
        die(mysql_error());
    }
}

?>
<style>
    .section-newclass{
        background:transparent;
        
    }
    .section-newclass label, .section-newclass input {
    color: #222 !important;
}
.select2-container--default .select2-search--inline .select2-search__field{
    margin:0 !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__rendered{
    background:unset !important;
}
    .content-wrapper{
    min-height:100vh !important;
}
select,input{
    width:100% !important;
    height:40px !important;
    border-radius:7px !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__rendered{
     height:40px !important;
    border-radius:7px !important;
}
input[type=submit]{
    width:150px !important;
}
</style>

<section class="content">
    <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
        <?php echo "Deleted information Sucessfully" ?> </div>
    <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i> <?php echo $_data['success']; ?> !</h4>
        <?php echo $msg; ?> </div>
    <section class="content  input-main" style="float:none;">
              <span style="color: red;">
                        <?php echo $msg; ?>
                    </span>
        <div class="row">
            <div class="col-md-12 insidecolstyle">
                <h4 class="box-title" style="font-size:25px;"> Events </h4>

                <div class="box box-info">

                    <form action="<?php echo WEB_URL . 'add_event.php'; ?>" method="post" enctype="multipart/form-data">
                        <div class="row" style="padding:0 15px;">
                             <div class="col-lg-4 form-group">
                            <label for="subject">Event Code : <span style="color:red;">*</span></label>
                            <input type="text" name="code" id="" value="<?php
                            $maxid = 0;
                            $row = mysql_query('SELECT MAX(id) AS `maxid` FROM `events`', $link);
                            while ($result = mysql_fetch_array($row)) {
                                $code = $result['maxid'];
                            }
                            echo sprintf('%04d', (gw_num($code) + 1));
                            ?>" required readonly/>
                        </div>

                        <div class="col-lg-4 form-group">
                            <label for="title">Title : <span style="color:red;">*</span></label>
                            <input type="text" name="title" id="" required/>
                        </div>

                        <div class="col-lg-4 form-group">
                            <label for="title">Type : <span style="color:red;">*</span></label>
                            <select name="type" id="type_selector">
                                <option value="">Select an option</option>
                                <option value="private">Private</option>
                                <option value="public">Public</option>
                            </select>
                        </div>

                        <div class="col-lg-12 form-group">
                            <label for="description"></span>Description : <span style="color:red;">*</label>
                            <textarea name="description" class="gj_summer" required></textarea>
                        </div>

                        <div class="col-lg-3 form-group">
                            <label for="subject">Start Date : <span style="color:red;">*</span></label>
                            <input type="date" name="start_date" id="" required/>
                        </div>

                        <div class="col-lg-3 form-group">
                            <label for="subject">Start Time : <span style="color:red;">*</span></label>
                            <input type="time" name="start_time" id="" required/>
                        </div>

                        <div class="col-lg-3 form-group">
                            <label for="subject">End Date: <span style="color:red;">*</span></label>
                            <input type="date" name="end_date" id="" required/>
                        </div>

                        <div class="col-lg-3 form-group">
                            <label for="subject">End Time : <span style="color:red;">*</span></label>
                            <input type="time" name="end_time" id="" required/>
                        </div>

                        <div class="col-lg-3 form-group">
                            <label for="title">Venue : <span style="color:red;">*</span></label>
                            <input type="text" name="venue" id="" required/>
                        </div>
                        <div class="col-lg-3 form-group">
                       
                    <label for="complex">Select Buildings/Complexes:</label>
                    <select name="complex[]" id="complex" class="form-control select2" multiple="multiple">
                        <?php
                        if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids'])) {

                            $building_ids = $_SESSION['building_ids'];

                            $result_complex = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                                           WHERE b.bldid IN (" . gw_implode(',', gw_array_unique($building_ids)) . ") 
                                                           ORDER BY b.bldid ASC", $link);

                            while ($row_complex = mysql_fetch_array($result_complex)) { ?>
                                <option value="<?php echo $row_complex['bldid']; ?>" <?php if (gw_in_array($row_complex['bldid'], $selected_buildings)) { echo 'selected'; } ?>>
                                    <?php echo $row_complex['name']; ?>
                                </option>
                            <?php } 
                        } else {
                            echo "<option value=''>No buildings available</option>";
                        }
                        ?>
                    </select>
            </div>

                        <div class="col-lg-3 form-group">
                            <label for="title">Featured Image : <span style="color:red;">*</span></label>
                            <input type="file" name="image" id="" class="upload-file-input" required/>
                        </div>

                        <div class="col-lg-3 form-group">
                            <label for="subject">Select Users :</label>
                            <select name="user" id="user_selection">
                                <option value="">Select a user</option>
                                <option value="all">Select all</option>
                                <option value="staff">Staff</option>
                                <option value="group">Rental groups</option>
                            </select>
                        </div>

                        <div class="col-lg-12 form-group buttonrightclass d_flex_wd " >
                            <input type="submit" class="table-form-reset-btn  ouis ppp" value="Submit" style="color:#fff !important; margin-top:20px;"/>
                        </div>
                        </div>

                       

                </div>
                </form>
            </div>
        </div>
    </section>
</section>

<script>
    $(".msg_class").
</script>
<script>
    function deleteevent(Id) {
        var iAnswer = confirm("Are you sure you want to delete this event ?");
        if (iAnswer) {
            window.location = '<?php echo WEB_URL; ?>cms/events.php?img_id=' + Id;
        }
    }
</script>

<script>
    $('.sr_grp_table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,

    });
</script>

<script>
    $(document).ready(function () {
        $(document).on("change", "#group_selector", function () {
            var val = $(this).val();
            //alert(val);
            $.ajax({
                type: "post",
                url: '<?php echo WEB_URL . "ajax_group_data.php"; ?>',
                data: {val: val},
                success: function (data) {
                    //console.log(data);
                    $("#group_body").html(" ");
                    $("#group_body").html(data);
                }
            });
        });

    });
</script>

<script>
    $(document).ready(function () {
        $(document).on("change", "#type_selector", function () {
            var val = $(this).val();
            if (val == 'public') {
                $("#user_selection").attr('disabled', 'disabled');
            } else {
                $("#user_selection").removeAttr('disabled');
            }

        });
    });
</script>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function () {
        $('.gj_summer').summernote({
            placeholder: 'Enter Content',
            tabsize: 2,
            height: 200
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('#complex').select2({
            placeholder: "Select Buildings/Complexes",
            allowClear: true
        });
    });
</script>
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
    $url = $_POST['url'];
    $expire = $_POST['expire'];
    $groups = $_POST['groups'];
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
        $sql_query = "INSERT INTO ads(title, image, category, url, expire_date ,groups) values('$title', '$new_img_name', '$cat', '$url','$expire','$groups')";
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
    $sql_query = "DELETE FROM ads WHERE id='$id'";
    $query = mysql_query($sql_query, $link);
    if ($query) {
        redirectTo(WEB_URL . 'cms/add_ads.php?m=del');
    } else {
        die(mysql_error());
    }
}
?>


    <section class="content">
        <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i>
            </button>
            <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
            <?php echo "Deleted information Sucessfully" ?> </div>
        <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i>
            </button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success']; ?> !</h4>
            <?php echo $msg; ?> </div>
        <div class="row">
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header">
                        <h5 class="sr_gr_head">Manage Advertisements</h5>
                    </div>
                    <div class="box-body">
                    <span style="color: red;">
                        <?php echo $msg; ?>
                    </span>
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" value="$_GET['cc_id']">
                            <div class="form-group">
                                <label for="group_title"><span style="color:red;">*</span>Title:</label>
                                <input type="text" class="form-control" name="ad_title" required value=""/>
                            </div>

                            <div class="form-group">
                                <label for="group_title"><span style="color:red;">*</span>Url:</label>
                                <input type="text" class="form-control" name="url" required value=""/>
                            </div>

                            <div class="form-group">
                                <label for="group_title"><span style="color:red;">*</span>Image :</label>
                                <input type="file" class="form-control" name="uploaded_file" required value=""/>
                            </div>

                            <div class="form-group">
                                <label for="group_title"><span style="color:red;">*</span>Category :</label>
                                <select name="ad_category" id="" class="form-control" required>
                                    <option value="">Select a category</option>
                                    <?php
                                    $data = mysql_query("SELECT * FROM ads_category WHERE status='active'");
                                    while ($value = mysql_fetch_array($data)) {
                                        ?>
                                        <option value="<?php echo $value['ads_category']; ?>"><?php echo $value['ads_category']; ?> </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="group_title"><span style="color:red;">*</span>Expire date :</label>
                                <input type="date" class="form-control" name="expire" required
                                       min="<?php echo gw_date("Y-m-d") ?>" value=""/>
                            </div>

                            <div class="form-group">
                                <label for="group name"> Group :</label>
                                <select name="groups" id="txtgroupname" class="form-control">
                                    <option value="">Select a group</option>
                                    <?php
                                    $group_names = mysql_query("SELECT * FROM manage_groups   WHERE status='active'", $link);
                                    while ($group = mysql_fetch_array($group_names)) {
                                        ?>
                                        <option value="<?php echo $group['group_title']; ?>"><?php echo $group['group_title']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>


                            <div class="form-group">
                                <button type="submit" name='add_ads' class="btn btn-success">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="sr_cl_tab table-responsive">
            <table class="table table-bordered table-striped sr_grp_table">
                <thead>
                <tr>
                    <th>Sl.No</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Url</th>
                    <th>Group</th>
                    <th>Expire Date</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $data = mysql_query('SELECT * FROM ads WHERE  status="active" order by "id" DESC', $link);
                $i = 1;
                while ($result = mysql_fetch_array($data)) {
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $result['title'] ?></td>
                        <td>
                            <img class="img-responsive gj_banner_image"
                                 src="<?php echo WEB_URL . 'img/upload/' . $result['image']; ?>" style="width:100px;"/>
                        </td>
                        <td><?php echo $result['category']; ?></td>
                        <td><?php echo $result['url']; ?></td>
                        <td><?php echo $result['groups']; ?></td>
                        <td><?php echo $result['expire_date']; ?></td>
                        <td><a class="btn btn-danger" data-toggle="tooltip"
                               onclick="deletead(<?php echo $result['id']; ?>);" href="javascript:;"
                               data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                            <a class="btn btn-success" href="edit_ads.php?id=<?php echo $result['id']; ?>"
                               data-original-title="Edit"><i class="fa fa-edit"></i></a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

    <script>
        $(".msg_class").
    </script>
    <script>
        function deletead(Id) {
            var iAnswer = confirm("Are you sure you want to delete this advertisement ?");
            if (iAnswer) {
                window.location = '<?php echo WEB_URL; ?>cms/add_ads.php?img_id=' + Id;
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
<?php include('../footer.php'); ?>
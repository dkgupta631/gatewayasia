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
include('config.php');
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
$page_name = "manage_event";
$msg='';

if(isset($_POST['add_ads'])){
    $cat=$_POST['ad_category'];
    $title=$_POST['ad_title'];

    //for image upload
    if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {

        //print_r($_FILES['uploaded_file']);
        $img_name=$_FILES['uploaded_file']['name'];
        $tmp_name=$_FILES['uploaded_file']['tmp_name'];
        $img_ex=pathinfo($img_name, PATHINFO_EXTENSION);
        $img_ex_lc=strtolower($img_ex);
        $new_img_name= uniqid("img-", true).'.'.$img_ex_lc;
        $img_upload_path=ROOT_PATH.'/img/upload/'.$new_img_name;
        move_uploaded_file($tmp_name, $img_upload_path);
       
    }

    if(isset($_GET['cc_id'])){
        $sql_query = "UPDATE ads_category SET ads_category='$cat' WHERE id=".$_GET['cc_id'];
        $query= mysql_query($sql_query,$link);
        if($query) {

            $msg="Updated Successfully";
            redirectTo(WEB_URL . 'cms/add_ads.php?m=up');
            
        } else {
            die(mysql_error());
            
        }
    }else{
        $uid = $_SESSION['objLogin']['user_id'];
        $sql_query = "INSERT INTO ads(title, image, category,owner) values('$title', '$new_img_name', '$cat','$uid')";
        $query= mysql_query($sql_query,$link);
        if($query) {

            $msg="Added Successfully";
            redirectTo(WEB_URL . 'cms/add_ads.php?m=add');
            
        } else {

            die(mysql_error());
            
        }
    }
    
}
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['m']) && $_GET['m'] == 'add'){
    $addinfo = 'block';
    $msg = "Added Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
    $addinfo = 'block';
    $msg = "Updated Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'del'){
    $addinfo = 'block';
    $msg = "Deleted Successfully";
}
if(isset($_GET["img_id"])){
    $id=$_GET['img_id'];
    $sql_query = "UPDATE events SET status='inactive' WHERE id='$id'";
    $query= mysql_query($sql_query,$link);
    if($query) {

        redirectTo(WEB_URL . 'cms/events.php?m=del');
            
        } else {
           die(mysql_error());
            
        }
}
?>



<section class="content">
    <div class="section-top">
        <h1 style="font-size:25px; margin:0;">Manage Event</h1>
     <a href="<?php echo WEB_URL.'cms/add_event_file.php' ?>" ><button class="table-form-reset-btn" style="height:30px;">Add</button></a>
    </div>
    <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
        <?php echo "Deleted information Sucessfully"?> </div>
    <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
        <?php echo $msg; ?> </div>
        <div class="sr_cl_tab table-responsive">
         
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
                <table class="table table-bordered table-striped sr_grp_table "  style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Title</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Venue</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                  <?php 
                    $uid = $_SESSION['objLogin']['user_id'];
                    $data=mysql_query('SELECT * FROM events WHERE status!="inactive" AND owner='.$uid, $link);
                    $i=1;
                    while($result=mysql_fetch_array($data)){
                  ?>
                  <tr>
                      <td><?php echo $i++; ?></td>
                      <td><?php echo $result['title']; ?></td>
                      <td><?php echo $result['s_date']; ?></td>
                      <td><?php echo $result['e_date']; ?></td>
                      <td><?php echo $result['venue']; ?></td>
                      <td>  <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteevent(<?php echo $result['id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                      <a href="<?php echo WEB_URL.'cms/view_events.php?id='.$result['id']?>" class='btn btn-primary' target="_blank">View</a>
                        </td>
                  </tr>
                  <?php }?>
                   
                </tbody>
            </table>
            </div>
        </div>
</section>

<script>
   $(".msg_class").
</script>
<script>
    function deleteevent(Id){
            var iAnswer = confirm("Are you sure you want to delete this event ?");
            if(iAnswer){
                window.location = '<?php echo WEB_URL; ?>cms/events.php?img_id=' + Id;
            }
        }
</script>

<script>
    $('.sr_grp_table').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
</script>

<script>
    $(document).ready(function () {
        $(document).on("change", "#group_selector", function () {
            var val=$(this).val();
            //alert(val);
            $.ajax({
                type: "post",
                url: '<?php echo WEB_URL."ajax_group_data.php"; ?>',
                data: {val : val},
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
         var val=$(this).val();
         if(val=='public'){
           $("#user_selection").attr('disabled', 'disabled');
         }else {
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
    $(document).ready(function() {
      $('.gj_summer').summernote({
          placeholder: 'Enter Content',
          tabsize: 2,
          height: 200
        });
    });
</script>
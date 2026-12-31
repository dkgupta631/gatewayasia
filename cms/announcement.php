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
$page_name = "manage_announcement";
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
            $a_url = WEB_URL . 'cms/add_ads.php';
            header("Location: $a_url");
            
        } else {
            $msg="Error in Updating";
            $a_url = WEB_URL . 'cms/add_ads.php';
            header("Location: $a_url");
            
        }
    }else{
        $sql_query = "INSERT INTO ads(title, image, category) values('$title', '$new_img_name', '$cat')";
        $query= mysql_query($sql_query,$link);
        if($query) {

            $msg="Added Successfully";
            $a_url = WEB_URL . 'cms/add_ads.php';
            header("Location: $a_url");
            
        } else {
            
            $msg="Error in Adding";
            $a_url = WEB_URL . 'cms/add_ads.php';
            header("Location: $a_url");
            
        }
    }
    
}

if(isset($_GET["img_id"])){
    $id=$_GET['img_id'];
    $sql_query = "UPDATE announcements SET status='inactive' WHERE id='$id'";
    $query= mysql_query($sql_query,$link);
    if($query) {

            $msg="Deleted Successfully";
            $a_url = WEB_URL . 'cms/announcement.php';
            header("Location: $a_url");
            
        } else {
            
            $msg="Error in Deleting";
            $a_url = WEB_URL . 'cms/announcement.php';
            header("Location: $a_url");
            
        }
}
?>


<style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
    </style>
<section class="content">
<div class="section-top">
    <h1 style="font-size:25px; ">Manage Announcement</h1>
 <a href="<?php echo WEB_URL.'cms/add_announcement_file.php'; ?>"><button class="table-form-reset-btn" style="height:30px;">Add</button></a>
</div>
        <div class="sr_cl_tab table-responsive">
         
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  margin-top:10px;">
                <table class="table table-bordered table-striped sr_grp_table" style="border:0 !important;border:1px solid #cccccc2e !important; ">
                <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Date</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                  <?php 
                  $uid = $_SESSION['objLogin']['user_id'];
                    $data=mysql_query('SELECT * FROM announcements WHERE status="active" AND owner='.$uid, $link);
                    $i=1;
                    while($result=mysql_fetch_array($data)){
                  ?>
                  <tr>
                      <td><?php echo $i++; ?></td>
                      <td><?php echo $result['date']; ?></td>
                      <td><?php echo $result['subject']; ?></td>
                      <td><?php echo $result['status']; ?></td>
                      <td>  <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteanoun(<?php echo $result['id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                            <a href="<?php echo WEB_URL.'cms/view_announcement.php?id='.$result['id']?>" class='btn btn-primary' target="_blank">View</a>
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
    function deleteanoun(Id){
            var iAnswer = confirm("Are you sure you want to delete this announcement ?");
            if(iAnswer){
                window.location = '<?php echo WEB_URL; ?>cms/announcement.php?img_id=' + Id;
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
        $("#all_check").click(function () {
        $(".group_checkbox").prop('checked', $(this).prop('checked'));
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

<script>
    $(document).ready(function () {
       $(document).on("change", "#select_renter", function () {
         var val=$(this).val();
         if(val=='group'){
            $("#group_selector").removeAttr('disabled');
           
         }else {
          $("#group_selector").attr('disabled', 'disabled');
         }

       });
    });
</script>
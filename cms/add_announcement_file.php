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
$page_name = "ads_category";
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



<section class="content">
<section class="content contractnewclass " style="float:none; border:none; ">
              <span style="color: red;">
                        <?php echo $msg; ?>
                    </span>
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title" style="background:transparent; color:#364978;"> Announcements </h4>

                <div class="box box-info">

                <form action="<?php echo WEB_URL.'add_announcement.php' ; ?>"
                method="post" enctype="multipart/form-data">
                    <input type="hidden" name="uid" value="<?php echo $_SESSION['objLogin']['user_id']; ?>">
                    <div class="section-newclass" style="padding:14px;">
                        <div class="row">
                            <div class="col-lg-4 form-group">
                    <label for="subject">Subject : <span style="color:red;">*</span></label>
                    <input type="text" name="subject" id="" required/>
                  </div>

                  <div class="col-lg-4 form-group">
                    <label for="subject">Date Of Announcements : <span style="color:red;">*</span></label>
                    <input type="date" name="date" id="" value="<?php echo gw_date('Y-m-d'); ?>" required/>
                  </div>

                  <div class="col-lg-4 form-group">
                    <label for="subject">Priority : <span style="color:red;">*</span></label>
                   <select name="priority" id="" required>
                       <option value="">Select A Priority</option>
                       <option value="low">Low</option>
                       <option value="medium">Medium</option>
                       <option value="high">High</option>
                   </select>
                  </div>

                  <div class="col-lg-12 form-group">
                    <label for="message">Message : <span style="color:red;">*</span></label>
                    <textarea name="message" class="gj_summer" required></textarea>
                  </div>

                  <div class="col-lg-6 form-group">
                    <label for="subject">Select Users : <span style="color:red;">*</span></label>
                    <select name="user" id="select_renter" required>
                        <option value="all">Select All</option>
                        <option value="staff">Staff</option>
                        <option value="group">Renter</option>
                    </select>
                  </div>

                  <div class="col-lg-6 form-group">
                  <label for="subject">Search a group :</label>
                        <select name="group_name" id="group_selector" disabled>
                            <option value="all">All Group</option>
                            <?php
                                $data = mysql_query('SELECT * FROM manage_groups WHERE status="active"', $link);
                                $i=1;
                                while($result = mysql_fetch_array($data)){?>
                                <option value="<?php echo $result['group_title']; ?>"><?php echo ucwords($result['group_title']); ?></option>
                                <?php } ?>
                        </select>
                    </div>
                        </div>
                    </div>
                  

                  <div class="col-lg-12 form-group" style="padding:0; margin-top:15px;">
                    <div class="sr_cl_tab table-responsive box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
                        <table class="table table-bordered table-striped sr_grp_table" style="border:0 !important;border:1px solid #cccccc2e !important;">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" style="width:15px; height:15px;" id="all_check"></th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Group Name</th>
                                </tr>
                            </thead>
                            <tbody id="group_body">
                            <?php
                            $uid = $_SESSION['objLogin']['user_id'];
                                $data = mysql_query('SELECT * FROM tbl_call_checklist WHERE group_name IS NOT NULL AND user_id='.$uid, $link);
                                $i=1;
                                while($result = mysql_fetch_array($data)){?>
                                <tr>
                                    <td><input type="checkbox" style="width:15px; height:15px;" class="group_checkbox" name='checked_items[]' value="<?php echo $result['call_checklist_id'];?>"></td>
                                    <td><?php echo $result['checklist_name']?></td>
                                    <td><?php echo $result['checklist__email']?></td>
                                    <td><?php echo $result['group_name']?></td>
                                </tr>
                                <?php } ?>
                            
                            </tbody>
                        </table>
                    </div>
                  </div>

                  <div class="col-lg-12 form-group buttonrightclass d_flex_wd ">
                    <input type="submit" class="table-form-reset-btn   ouis ppp" value="Submit"/>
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
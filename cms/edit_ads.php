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




if($_GET['id']){
    $id = $_GET['id'];
    //mysql_query("SELECT * FROM receipt_adjustment WHERE lead_id = ".$row['call_checklist_id']);
    $res_qry = "SELECT * FROM ads WHERE id=".$id;
    $result = mysql_query($res_qry);
    $row = mysql_fetch_array($result);
    //die(json_encode($row));
    
}





if(isset($_POST['add_ads'])){
    $cat=$_POST['ad_category'];
    $title=$_POST['ad_title'];
    $url=$_POST['url'];
    $expire = $_POST['expire'];
    $groups = $_POST['groups'];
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
        //UPDATE MyGuests SET lastname='Doe' WHERE id=2
       // $sql_query = "INSERT INTO ads(title, image, category, url, expire_date ,groups) values('$title', '$new_img_name', '$cat', '$url','$expire','$groups')";
        $sql_query = "UPDATE ads SET title='$title', image='$new_img_name', category='$cat', url='$url', expire_date='$expire', groups='$groups' WHERE id='$id' ";
        $query= mysql_query($sql_query,$link);
        if($query) {

            $msg="Updated Successfully";
            $a_url = WEB_URL . 'cms/add_ads.php';
            header("Location: $a_url");
            
        } else {
            
            $msg="Error in Update";
            $a_url = WEB_URL . 'cms/add_ads.php';
            header("Location: $a_url");
            
        }
    }
    
}

if(isset($_GET["img_id"])){
    $id=$_GET['img_id'];
    $sql_query = "DELETE FROM ads WHERE id='$id'";
    $query= mysql_query($sql_query,$link);
    if($query) {

            $msg="Deleted Successfully";
            $a_url = WEB_URL . 'cms/add_ads.php';
            header("Location: $a_url");
            
        } else {
            
            $msg="Error in Deleting";
            $a_url = WEB_URL . 'cms/add_ads.php';
            header("Location: $a_url");
            
        }
}
?>



<section class="content">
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
                            <input type="text" class="form-control" name="ad_title" required value="<?php echo $row['title'] ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="group_title"><span style="color:red;">*</span>Url:</label>
                            <input type="text" class="form-control" name="url" required value="<?php echo $row['url'] ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="group_title"><span style="color:red;">*</span>Image :</label>
                            <input type="file" class="form-control" name="uploaded_file" required value="<?php echo $row['image'] ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="group_title"><span style="color:red;">*</span>Category :</label>
                            <select name="ad_category" id="" class="form-control" required>
                                <option value="">Select a category</option>
                                <?php 
                                    $data=mysql_query("SELECT * FROM ads_category WHERE status='active'");
                                    while($value=mysql_fetch_array($data)){?>
                                    <option value="<?php echo $value['ads_category'];?>" <?php  if(gw_eq($row['category'] , $value['ads_category'])) echo 'selected';   ?> ><?php echo $value['ads_category']; ?> </option>
                                    <?php }?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="group_title"><span style="color:red;">*</span>Expire date :</label>
                            <input type="date" class="form-control" name="expire" required min="<?php echo gw_date("Y-m-d") ?>"  value="<?php echo $row['expire_date'] ?>"/>
                        </div>
                        
                        <div class="form-group">
                          <label for="group name"> Group :</label>
                          <select name="groups" id="txtgroupname" class="form-control" >
                              <option value="">Select a group</option>
                              <?php 
                                $group_names=mysql_query("SELECT * FROM manage_groups   WHERE status='active'", $link);
                                while($group=mysql_fetch_array($group_names)){
                              ?>
                            <option value="<?php echo $group['group_title']; ?>" <?php if(gw_eq($row['groups'] , $group['group_title']) ) echo 'selected'; ?>><?php echo $group['group_title']; ?></option> 
                            <?php }?>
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

   
</section>

<script>
   $(".msg_class").
</script>
<script>
    function deletead(Id){
            var iAnswer = confirm("Are you sure you want to delete this advertisement ?");
            if(iAnswer){
                window.location = '<?php echo WEB_URL; ?>cms/add_ads.php?img_id=' + Id;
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
<?php include('../footer.php'); ?>
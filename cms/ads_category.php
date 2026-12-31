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
if(isset($_POST['ads_category'])){
    $cat=$_POST['ad_category'];
    if(isset($_GET['cc_id'])){
        $sql_query = "UPDATE ads_category SET ads_category='$cat' WHERE id=".$_GET['cc_id'];
        $query= mysql_query($sql_query,$link);
        if($query) {

            $msg="Updated Successfully";
            $a_url = WEB_URL . 'cms/ads_category.php';
            header("Location: $a_url");
            
        } else {
            $msg="Error in Updating";
            
        }
    }else{
        $sql_query = "INSERT INTO ads_category(ads_category) values('$cat')";
        $query= mysql_query($sql_query,$link);
        if($query) {

            $msg="Added Successfully";
            $a_url = WEB_URL . 'cms/ads_category.php';
            header("Location: $a_url");
            
        } else {
            $msg="Error in Adding";
            
        }
    }
    
}
?>



<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header">
                    <h5 class="sr_gr_head">Manage ADS Category</h5>
                </div>
                <div class="box-body">
                    <span style="color: red;">
                        <?php echo $msg; ?>
                    </span>
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" value="$_GET['cc_id']">
                        <div class="form-group">
                            <label for="group_title"><span style="color:red;">*</span>Advertisement Category :</label>
                            <input type="text" class="form-control" name="ad_category" required value="<?php 
                                if(isset($_GET['cc_id'])){
                                $data=mysql_query('SELECT * FROM ads_category WHERE id='.$_GET['cc_id'], $link);
                                    while($value=mysql_fetch_array($data)){
                                        echo $value['ads_category'];
                                    }
                                }
                            ?>"/>
                        </div>

                        <div class="form-group">
                            <button type="submit" style="margin-top: 25px" name='ads_category' class="btn btn-success">Save</button>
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
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $data = mysql_query('SELECT * FROM ads_category WHERE  status="active" order by "id" DESC', $link);
                    $i=1;
                    while($result = mysql_fetch_array($data)){?>
                    <tr>
                        <td><?php echo $i++;?></td>
                        <td><?php echo $result['ads_category']; ?></td>
                        <td> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'cms/ads_category.php?cc_id='.$result['id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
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
    function deletegroup(Id){
            var iAnswer = confirm("Are you sure you want to delete this checklist ?");
            if(iAnswer){
                window.location = '<?php echo WEB_URL; ?>delete_group.php?id=' + Id;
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
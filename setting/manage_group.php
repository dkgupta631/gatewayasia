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
$page_name = "manage_group";
?>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header">
                    <h5 class="sr_gr_head">Manage Groups</h5>
                </div>
                <div class="box-body">
                    <span style="color: red;">
                        <?php echo $msg; ?>
                    </span>
                    <form action="<?php echo WEB_URL.'add_group.php'; ?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="group_code"><span style="color:red;">*</span>Group Code :</label>    
                            <input type="text" class="form-control" name="group_code" value="<?php 
                                $maxid = 0;
                                $row = mysql_query('SELECT MAX(group_id) AS `maxid` FROM `manage_groups`', $link);
                                while($result = mysql_fetch_array($row)){
                                    $code= $result['maxid'];
                                }
                                echo sprintf('%04d', (gw_num($code)+1)); 
                            ?>" readonly required>       
                        </div>
                                        
                        <div class="form-group">
                            <label for="group_title"><span style="color:red;">*</span>Group title :</label>
                            <input type="text" class="form-control" name="group_title" required />
                        </div>

                        <div class="form-group">
                            <label for="group_icon"><span style="color:red;"></span>Group Icon :</label>
                            <select class="form-control" name="group_icon">
                                <option value="">Select an icon</option>
                                <option value="fa-solid fa-house-user">home</option>
                                <option value="fa-solid fa-user-group">user</option>
                                <option value="fa-solid fa-buildings">building</option>
                            </select>
              
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">Save</button>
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
                        <th>Group code</th>
                        <th>Group Title</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                   <?php 
                    $data = mysql_query('SELECT * FROM manage_groups WHERE  status="active" order by "group_id" DESC', $link);
                    $i=1;
                    while($result = mysql_fetch_array($data)){?>
                    <tr>
                        <td><?php echo $i++;?></td>
                        <td><?php echo $result['group_code']; ?></td>
                        <td><?php echo $result['group_title']; ?></td>
                        <td><?php echo $result['status']; ?></td>
                        <td><a class="btn btn-danger" data-toggle="tooltip" onclick="deletegroup(<?php echo $result['group_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                            <a href="<?php echo WEB_URL.'users.php?data='.$result['group_title']; ?>" class="btn btn-warning" target="_blank">Users</a>
                            <a href="<?php echo WEB_URL.'mails/create_notification.php?data='.$result['group_id']; ?>" class="btn btn-primary" >Sent Notification</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
</section>

<script>
    $(document).ready(function () {
        $("#icon_selector").fontIconPicker({
            source: ['icon-heart', 'icon-lemon', 'icon-user', 'icon-tag', 'icon-help'],
    emptyIcon: false,
    hasSearch: true
        });
    });
   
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
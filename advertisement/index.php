<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if(!isset($_SESSION['objLogin'])){
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$delinfo = 'none';
$addinfo = 'none';
$msg = "";

if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
    $sqlx= "DELETE FROM `advertisements` WHERE ad_id = ".$_GET['id'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
    $addinfo = 'block';
    $msg = "Advertisement added successfully!";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
    $addinfo = 'block';
    $msg = "Advertisement updated successfully!";
}

$login_type = $_SESSION['login_type'];
$user_id = $_SESSION['objLogin']['user_id'];

$developer_filter = '';

if (isset($_GET['developer_id']) && $_GET['developer_id'] != '') {
    $developer_filter = intval($_GET['developer_id']);
    $filter_sql = " AND a.developer_id = $developer_filter";
} else {
    $filter_sql = '';
}

$developer_options = '';
if (gw_num($login_type) == 5) {
    $result = mysql_query("SELECT aid, name, email FROM tbl_add_admin", $link);
    while($row = mysql_fetch_assoc($result)){
        $selected = (gw_eq($developer_filter , $row['aid'])) ? 'selected' : '';
        $developer_options .= '<option value="'.$row['aid'].'" '.$selected.'>'.$row['name'].' ('.$row['email'].')</option>';
    }
}
?>

<!-- Content Header (Page header) -->
<section class="content-header">
  <h1> Advertisement List </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>/dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    <li class="active">Advertisement List</li>
  </ol>
</section>

<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> Delete!</h4>
      Advertisement deleted successfully. </div>
    <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> Success!</h4>
      <?php echo $msg; ?> </div>
    <div align="right" class="topbackplusadd" style="margin-bottom:1%; position:static; margin-top:-42px"> 
      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>advertisement/create.php" data-original-title="Add Advertisement"><i class="fa fa-plus"></i></a> 
      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="Dashboard"><i class="fa fa-dashboard"></i></a> 
    </div>
    <div class="box box-info input-main dt-none">
      <div class="box-header">
        <h3 class="box-title">Advertisement List</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <?php if (gw_num($login_type) == 5): ?>
        <form method="GET" action="">
          <div class="form-group">
            <label for="developer_id">Filter by Developer:</label>
            <select name="developer_id" id="developer_id" class="form-control" onchange="this.form.submit()">
              <option value="">All Developers</option>
              <?php echo $developer_options; ?>
            </select>
          </div>
        </form>
        <?php endif; ?>
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Developer</th>
              <th>Title</th>
              <th>Start Date</th>
              <th>End Date</th>
             
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = mysql_query("SELECT a.*, ad.name AS developer_name FROM advertisements a LEFT JOIN tbl_add_admin ad ON a.developer_id = ad.aid WHERE 1=1 $filter_sql ORDER BY a.ad_id DESC", $link);
            while($row = mysql_fetch_array($result)){ ?>
            <tr>
              <td><?php echo $row['developer_name']; ?></td>
              <td><?php echo $row['advertisement_title']; ?></td>
              <td><?php echo $row['start_date']; ?></td>
              <td><?php echo $row['end_date']; ?></td>
            
              <td><?php echo gw_num($row['status']) == 1 ? 'Active' : 'Expired'; ?></td>
              <td>
                <a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onclick="$('#ad_view_<?php echo $row['ad_id']; ?>').modal('show');" data-original-title="View"><i class="fa fa-eye"></i></a> 
                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>advertisement/create.php?id=<?php echo $row['ad_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a> 
                <a class="btn btn-warning" data-toggle="tooltip" onclick="toggleStatus(<?php echo $row['ad_id']; ?>, <?php echo $row['status']; ?>);" href="javascript:;" data-original-title="Toggle Status">
        <i class="fa fa-exchange"></i>
    </a>
                <div id="ad_view_<?php echo $row['ad_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title">Advertisement Details</h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div class="model_title"><?php echo $row['advertisement_title']; ?></div>
                      </div>
                      <div class="modal-body">
                       <h3 style="text-decoration:underline;">Details Information</h3>
                        <div class="row">
                          <div class="col-xs-12">
                            <table class="table tablcss">
                              <tbody>
                                <tr>
                                  <td><b>Developer: </b></td>
                                  <td><?php echo $row['developer_name']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Title: </b></td>
                                  <td><?php echo $row['advertisement_title']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Start Date: </b></td>
                                  <td><?php echo $row['start_date']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>End Date: </b></td>
                                  <td><?php echo $row['end_date']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Status: </b></td>
                                  <td><?php echo gw_num($row['status']) == 1 ? 'Active' : 'Expired'; ?></td>
                                </tr>
                                <tr>
                  <td><b>Image: </b></td>
                  <td>
                    <?php if($row['image_path']): ?>
                        <img src="../uploads/advertisements/<?php echo $row['image_path']; ?>" alt="Advertisement Image" style="width:150px;">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                  </td>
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
            <?php } mysql_close($link); ?>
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
function deleteAd(Id){
    var iAnswer = confirm("Are you sure you want to delete this advertisement?");
    if(iAnswer){
        window.location = 'index.php?id=' + Id;
    }
}
</script>
<script type="text/javascript">
function toggleStatus(adId, currentStatus) {
    var newStatus = currentStatus == 1 ? 0 : 1;
    var confirmMessage = newStatus == 1 ? "Are you sure you want to activate this advertisement?" : "Are you sure you want to deactivate this advertisement?";
    
    if(confirm(confirmMessage)) {
        window.location = 'update_status.php?id=' + adId + '&status=' + newStatus;
    }
}
</script>

<?php include('../footer.php'); ?>

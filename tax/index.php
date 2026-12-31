<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$delinfo = 'none';
$addinfo = 'none';
$msg = "";

if (isset($_GET['id']) && $_GET['id'] != '') {
    mysql_query("DELETE FROM taxes WHERE id = '" . (int)$_GET['id'] . "'", $link);
    $delinfo = 'block';
    $msg = $_data['delete_success'];
}

$result = mysql_query("SELECT * FROM taxes ORDER BY id DESC", $link);
?>
<section class="content-header">
  <h1><?php echo $_data['tax_list_title']; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam']; ?></a></li>
    <li class="active">Tax List</li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" href="tax.php" data-toggle="tooltip" title="<?php echo $_data['add_tax']; ?>"><i class="fa fa-plus"></i></a> 
  </div>
</section>
<style>
    .custom-tb tr th, .custom-tb tr td{
        text-align:center;
    }
    .custom-tb tr td{
        border:1px solid #22222217 !important;
    }
</style>

<section class="content" style="margin-top:50px;">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title"><?php echo $_data['tax_list_title']; ?></h3>
        </div>
        <div class="box-body input-main">
          <table class="table table-bordered table-striped dataTable custom-tb">
            <thead>
              <tr>
                <th>Tax Name</th>
                <th>Tax Rate (%)</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysql_fetch_assoc($result)) { ?>
              <tr>
                <td><?php echo $row['tax_name']; ?></td>
                <td><?php echo $row['tax_rate']; ?>%</td>
                <td>
                  <a class="btn btn-primary btn-xs" href="tax.php?id=<?php echo $row['id']; ?>"><i class="fa fa-edit"></i></a>
                  <a class="btn btn-danger btn-xs" onclick="return confirm('<?php echo $_data['confirm_delete']; ?>');" href="index.php?id=<?php echo $row['id']; ?>"><i class="fa-solid fa-trash"></i></a>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
    <script src="https://kit.fontawesome.com/111740f521.js" crossorigin="anonymous"></script>
<?php include('../footer.php'); ?>

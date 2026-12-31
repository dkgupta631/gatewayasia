<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');

if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$tax_name = '';
$tax_rate = '';
$button_text = $_data['save_button_text'];
$success = 'none';
$form_url = WEB_URL . "tax/tax.php";
$id = '';
$hdnid = '0';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $result = mysql_query("SELECT * FROM taxes WHERE id = '" . (int)$_GET['id'] . "'", $link);
    if ($row = mysql_fetch_assoc($result)) {
        $tax_name = $row['tax_name'];
        $tax_rate = $row['tax_rate'];
        $hdnid = $_GET['id'];
        $button_text = $_data['update_button_text'];
        $form_url = WEB_URL . "tax/tax.php?id=" . $_GET['id'];
    }
}

if (isset($_POST['txtTaxName'])) {
    if ($_POST['hdn'] == '0') {
        mysql_query("INSERT INTO taxes (tax_name, tax_rate) VALUES ('" . $_POST['txtTaxName'] . "', '" . $_POST['txtTaxRate'] . "')", $link);
        $success = 'block';
        $msg = $_data['add_success'];
    } else {
        mysql_query("UPDATE taxes SET tax_name = '" . $_POST['txtTaxName'] . "', tax_rate = '" . $_POST['txtTaxRate'] . "' WHERE id = '" . (int)$_POST['hdn'] . "'", $link);
        $success = 'block';
        $msg = $_data['update_success'];
    }
    header("Location: /tax/index.php");
    exit();
}

?>
<section class="content-header">
  <h1><?php echo $_data['add_new_tax']; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam']; ?></a></li>
    <li class="active">Add Tax</li>
  </ol>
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
          <h3 class="box-title"><?php echo $_data['add_new_tax']; ?></h3>
        </div>
        <form action="<?php echo $form_url; ?>" method="post" onsubmit="return validateMe();">
          <div class="box-body input-main">
            <div class="form-group">
              <label for="txtTaxName"><span class="errorStar">*</span> Tax Name :</label>
              <input type="text" name="txtTaxName" value="<?php echo $tax_name; ?>" id="txtTaxName" class="form-control" required />
            </div>
            <div class="form-group">
              <label for="txtTaxRate"><span class="errorStar">*</span> Tax Rate (%) :</label>
              <input type="number" name="txtTaxRate" value="<?php echo $tax_rate; ?>" id="txtTaxRate" class="form-control" required />
            </div>
            <div class="box-footer " style="border-top:0;">
              <input type="submit" style="margin:15px 0 0 15px;" class="table-form-save-btn" value="<?php echo $button_text; ?>"/>
            </div>
            <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<script type="text/javascript">
function validateMe() {
    if ($("#txtTaxName").val() == '') {
        alert("Tax Name Required !!!");
        $("#txtTaxName").focus();
        return false;
    } else if ($("#txtTaxRate").val() == '') {
        alert("Tax Rate Required !!!");
        $("#txtTaxRate").focus();
        return false;
    } else {
        return true;
    }
}
</script>

<?php include('../footer.php'); ?>

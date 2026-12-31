<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

$user_id = (int)$_SESSION['objLogin']['user_id'];
$template_list_url = WEB_URL . 'contract_template/contract_temp_list.php';
$form_url = WEB_URL . 'contract_template/contract_temp_add.php';
$template_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = gw_num($template_id) > 0;
if ($is_edit) $form_url .= '?id='.$template_id;

if ((int)$_SESSION['login_type'] !== 5) {
    $permission = $is_edit ? 'edit' : 'add';
    $permissions = mysql_query(
        "SELECT p.".$permission." FROM privileges p JOIN modules m ON m.module_id=p.module
         WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Contract Templates' LIMIT 1", $link
    );
    $access = $permissions ? mysql_fetch_assoc($permissions) : false;
    if (!$access || (int)$access[$permission] !== 1) {
        header('Location: '.WEB_URL.'dashboard.php?ad=acd');
        exit;
    }
}

$template_types = array('sale' => 'Sales', 'rent' => 'Leasing', 'chinese_rent' => 'Leasing (Chinese)');
$template_type = 'sale';
$tempname = $r_name = $rm_name = $rl_name = $r_email = '';
$error = '';
if ($is_edit) {
    $role_result = mysql_query("SELECT staff.role_id, roles.asigned_role_id FROM staff
                                 LEFT JOIN roles ON staff.role_id=roles.role_id WHERE staff_id=$user_id LIMIT 1", $link);
    $role = $role_result ? mysql_fetch_assoc($role_result) : false;
    $scope = $role && ((int)$role['role_id'] === 15 || (int)$role['asigned_role_id'] === 15)
        ? " AND user_id=$user_id" : '';
    $result = mysql_query("SELECT * FROM tbl_contract_template WHERE template_id=$template_id$scope LIMIT 1", $link);
    $row = $result ? mysql_fetch_assoc($result) : false;
    if (!$row) {
        header('Location: '.$template_list_url);
        exit;
    }
    $tempname = $row['template_name'];
    $r_name = $row['template_logo'];
    $rm_name = $row['template_header'];
    $rl_name = $row['template_body'];
    $r_email = $row['template_footer'];
    $template_type = $row['template_type'];
    if (gw_in_array($template_type, array('rental','lease','leasing'), true)) $template_type = 'rent';
    if (gw_in_array($template_type, array('deal','scon'), true)) $template_type = 'sale';
    if (!isset($template_types[$template_type])) $template_types[$template_type] = $template_type;
}
$button_text = $is_edit ? $_data['update_button_text'] : $_data['save_button_text'];

if (isset($_POST['submit'])) {
    $tempname = isset($_POST['txttemplatename']) ? gw_trim((string)$_POST['txttemplatename']) : '';
    $rm_name = isset($_POST['txtRMName']) ? (string)$_POST['txtRMName'] : '';
    $rl_name = isset($_POST['txtRLName']) ? (string)$_POST['txtRLName'] : '';
    $r_email = isset($_POST['txtREmail']) ? (string)$_POST['txtREmail'] : '';
    $template_type = isset($_POST['template_type']) ? (string)$_POST['template_type'] : $template_type;

    if ($tempname === '' || gw_trim($rl_name) === '' || !isset($template_types[$template_type])) {
        $error = 'Enter a template name and body, then select its template type.';
    } else {
        $image_url = '';
        try {
            $image_url = gateway_upload_template_logo();
            $fields = array('template_name' => $tempname, 'template_header' => $rm_name,
                'template_body' => $rl_name, 'template_footer' => $r_email, 'template_type' => $template_type);
            if ($image_url !== '') $fields['template_logo'] = $image_url;
            if (!$is_edit) {
                $fields['user_id'] = $user_id;
                $fields['template_status'] = 1;
                $fields['template_logo'] = $image_url;
            }
            $assignments = array();
            foreach ($fields as $column => $value) {
                $assignments[] = $column."='".mysql_real_escape_string((string)$value, $link)."'";
            }
            $sql = ($is_edit ? 'UPDATE tbl_contract_template SET ' : 'INSERT INTO tbl_contract_template SET ')
                .gw_implode(',', $assignments).($is_edit ? " WHERE template_id=$template_id$scope" : '');
            if (!mysql_query($sql, $link)) {
                error_log('Contract template save failed: '.mysql_error($link));
                throw new RuntimeException('The contract template could not be saved.');
            }
            header('Location: '.$template_list_url.($is_edit ? '?m=up' : '?m=add'));
            exit;
        } catch (RuntimeException $exception) {
            if ($image_url !== '') unlink(__DIR__.'/../img/upload/'.$image_url);
            $error = $exception->getMessage();
        }
    }
}

function gateway_upload_template_logo() {
    if (!isset($_FILES['uploaded_file']) || $_FILES['uploaded_file']['error'] === UPLOAD_ERR_NO_FILE) return '';
    $file = $_FILES['uploaded_file'];
    $image = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
    $allowed_types = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif');
    if (!$image || !isset($allowed_types[$image[2]])) {
        throw new RuntimeException('Upload a JPG, PNG or GIF logo.');
    }
    $filename = uniqid('contract-', true).'.'.$allowed_types[$image[2]];
    if (!move_uploaded_file($file['tmp_name'], __DIR__.'/../img/upload/'.$filename)) {
        throw new RuntimeException('The template logo could not be uploaded.');
    }
    return $filename;
}

function gateway_template_field($value) {
    return gw_htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $is_edit ? 'Edit Contract Template' : 'Add Contract Template'; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Templates</li>
    <li class="active">ADD</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo gateway_template_field($template_list_url); ?>" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo gateway_template_field($template_list_url); ?>" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info input-main">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Template Entry Form';?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo gateway_template_field($form_url); ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <?php if ($error !== '') { ?><div class="alert alert-danger"><?php echo gateway_template_field($error); ?></div><?php } ?>
            
            <div class="col-md-6">
            
        	 <div class="form-group fullw">
            <label for="txttemplatename"><span class="errorStar">*</span>Template Name :</label>
            <input type="text" name="txttemplatename" value="<?php echo gateway_template_field($tempname); ?>" id="txttemplatename" required >
          </div>
          </div>
          
          
           <div class="col-md-6">
               
          <div class="form-group fullw">
            
            <label for="template_type"><span class="errorStar">*</span>Template Type</label>
            <select name="template_type" id="template_type" class="form-control" required>
              <?php foreach ($template_types as $value => $label) { ?>
                <option value="<?php echo gateway_template_field($value); ?>"<?php echo $template_type === $value ? ' selected' : ''; ?>><?php echo gateway_template_field($label); ?></option>
              <?php } ?>
            </select>
          </div>
          </div>

          <div class="col-md-6">
            <div class="form-group fullw">
              <label for="uploaded_file">Logo</label>
              <input type="file" name="uploaded_file" id="uploaded_file" accept="image/jpeg,image/png,image/gif" />
              <?php if ($r_name !== '') { ?>
                <img style="max-width:250px;" alt="" src="<?php echo WEB_URL; ?>img/upload/<?php echo rawurlencode(basename($r_name)); ?>">
              <?php } ?>
            </div>
          </div>

            <div class="col-md-12 ">
          
          <div class="form-group fullw">
            <label for="txtRMName">Header</label>
            <textarea class="ckeditor" name="txtRMName" id="txtRMName"><?php echo gateway_template_field($rm_name);?></textarea> 
          </div>
          
          </div>
          
            <div class="col-md-12 ">

           <div class="form-group fullw">
           		<h3>Note:</h3>
           		<div>Please enter the names given below with curly brackets to show the values dynamic</div>

           		<table class="notefordynamictemp">
           			<tbody>
           				<tr>
           					<td>
           						Logo image : {logo}
           					</td> 
           					<td>
           						Owner Name : {ownername}
           					</td> 
           					<td>
           						Owner Address : {owneraddress}
           					</td> 
           					        					
           				</tr>
           				<tr>
           					<td>
           						Room No : {roomno}
           					</td>   
           					<td>
           						Check In Date : {checkin}
           					</td> 
           					<td>
           						Check Out Date : {checkout}
           					</td> 
           					       					
           				</tr>
           				<tr>
           					<td>
           						Monthly Rent/Sale Price (In Numbers) : {monthlyrentinnumber}
           					</td> 
           					<td>
           						Monthly Rent/Sale Price (In Words) : {monthlyrentinwords}
           					</td>    
           				</tr>
           				<tr>
           					<td>
           						To display all Utilities : {allutility}
           					</td>   
           					<td>
           						Lessee Block content : {lessee}
           					</td> 
           					<td>
           						Contract Place : {place}
           					</td> 
           					       					
           				</tr>
           				<tr>
           					<td>
           						Contract Date : {date}
           					</td>   
           				
           					       					
           				</tr>
           			</tbody>
           		</table>

           </div>
           
           </div>
           
             <div class="col-md-12 ">

            <div class="form-group fullw">
                
            <label for="txtRLName"><span class="errorStar">*</span>Body :</label>
             <textarea class="ckeditor"  name="txtRLName" id="txtRLName" ><?php echo gateway_template_field($rl_name);?></textarea> 
          </div>
          
          </div>
          

          <div class="col-md-12 ">

            <div class="form-group fullw">
                
            <label for="txtREmail">Footer</label>
            <textarea class="ckeditor" name="txtREmail" id="txtREmail" ><?php echo gateway_template_field($r_email);?></textarea> 
          </div>
          
           </div> 

          
          
          <div class="form-group pull-right">
            <input type="submit" name="submit" class=" btn-primary ouis vvc" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->

<script type="text/javascript">
function validateMe() {
  var editor = window.CKEDITOR && CKEDITOR.instances.txtRLName;
  var body = editor ? editor.getData() : document.getElementById('txtRLName').value;
  if (body.trim() !== '') return true;
  alert('Enter the contract template body.');
  if (editor) editor.focus();
  return false;
}
</script> 
<?php include('../footer.php'); ?>

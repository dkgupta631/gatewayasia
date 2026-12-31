<?php require_once __DIR__ . '/../../php_compat.php';
// File: bmms/master/vendors.php
include('../../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
$role_qu = mysql_fetch_array($role_query);

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Vendors'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    if(gw_num($accs_row['list']) == 1) {
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

$picture = '';
$name = '';
$phone = '';
$email = '';
$website = '';
$address = '';
$state_province = '';
$postal_code = '';
$note = '';
$country = 36; // Default to Cambodia (ID 36 from country table)
$vendor_type_id = '';
$button_text = $_data['save_button_text'];
$form_url = WEB_URL . "bmms/master/vendors.php";
$hval = 0;

$station_logo = WEB_URL . 'img/no_image.jpg';
$img_track = '';

$addinfo = 'none';
$delinfo = 'none';
$msg = '';

if(isset($_POST['submit'])) {
  $picture_input = !empty($_FILES['txtpicture']['name']) ? $_FILES['txtpicture']['name'] : NULL;
  $name_input = mysql_real_escape_string($_POST['txtname'], $link);
  $phone_input = mysql_real_escape_string($_POST['txtphone'], $link);
  $email_input = mysql_real_escape_string($_POST['txtemail'], $link);
  $website_input = !empty($_POST['txtwebsite']) ? mysql_real_escape_string($_POST['txtwebsite'], $link) : NULL;
  $address_input = !empty($_POST['txtaddress']) ? mysql_real_escape_string($_POST['txtaddress'], $link) : NULL;
  $state_province_input = !empty($_POST['txtstate']) ? mysql_real_escape_string($_POST['txtstate'], $link) : NULL;
  $postal_code_input = !empty($_POST['txtpostal']) ? mysql_real_escape_string($_POST['txtpostal'], $link) : NULL;
  $note_input = !empty($_POST['txtnote']) ? mysql_real_escape_string($_POST['txtnote'], $link) : NULL;
  $country_input = !empty($_POST['ddlcountry']) ? (int)$_POST['ddlcountry'] : 36;
  $vendor_type_id_input = !empty($_POST['ddlVendorType']) ? (int)$_POST['ddlVendorType'] : NULL;

  if($_POST['hdnSpid'] == '0') {
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Vendors'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        if(gw_num($accs_row['add']) == 1) {
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }
    // Handle file upload
    if($picture_input) {
      $target_dir = "uploads/"; // Adjust this path as per your server
      $target_file = $target_dir . basename($_FILES['txtpicture']['name']);
      if(move_uploaded_file($_FILES['txtpicture']['tmp_name'], $target_file)) {
        $picture_input = $target_file;
      } else {
        $addinfo = 'block';
        $msg = 'Error: Failed to upload picture.';
        $picture_input = NULL;
      }
    }
    $sql = "INSERT INTO `bmms_vendors` (`picture`, `name`, `phone`, `email`, `website`, `address`, `state_province`, `postal_code`, `note`, `country`, `vendor_type_id`) VALUES (" . ($picture_input ? "'$picture_input'" : "NULL") . ", '$name_input', '$phone_input', '$email_input', " . ($website_input ? "'$website_input'" : "NULL") . ", " . ($address_input ? "'$address_input'" : "NULL") . ", " . ($state_province_input ? "'$state_province_input'" : "NULL") . ", " . ($postal_code_input ? "'$postal_code_input'" : "NULL") . ", " . ($note_input ? "'$note_input'" : "NULL") . ", '$country_input', " . ($vendor_type_id_input ? "$vendor_type_id_input" : "NULL") . ")";
    if(mysql_query($sql, $link)) {
      $last_id = mysql_insert_id($link);
      if(!empty($_POST['udf_names']) && is_array($_POST['udf_names'])) {
        foreach($_POST['udf_names'] as $index => $field_name) {
          $field_value = !empty($_POST['udf_values'][$index]) ? mysql_real_escape_string($_POST['udf_values'][$index], $link) : NULL;
          $udf_sql = "INSERT INTO `bmms_vendor_user_defined_fields` (`vendor_id`, `field_name`, `field_value`) VALUES ('$last_id', '$field_name', " . ($field_value ? "'$field_value'" : "NULL") . ")";
          mysql_query($udf_sql, $link);
        }
      }
      $addinfo = 'block';
      $msg = "Added Successfully";
      $picture = '';
      $name = '';
      $phone = '';
      $email = '';
      $website = '';
      $address = '';
      $state_province = '';
      $postal_code = '';
      $note = '';
      $country = 36; // Reset to Cambodia default
      $vendor_type_id = '';
    } else {
      $addinfo = 'block';
      $msg = 'Error: Failed to add vendor. ' . mysql_error($link);
    }
  } else {
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Vendors'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        if(gw_num($accs_row['edit']) == 1) {
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }
    // Handle file upload or retain existing picture
    $picture_input = $picture; // Default to existing picture
    if(!empty($_FILES['txtpicture']['name'])) {
      $target_dir = "uploads/"; // Adjust this path as per your server
      $target_file = $target_dir . basename($_FILES['txtpicture']['name']);
      if(move_uploaded_file($_FILES['txtpicture']['tmp_name'], $target_file)) {
        $picture_input = $target_file;
      } else {
        $addinfo = 'block';
        $msg = 'Error: Failed to upload new picture.';
      }
    }
    $sql_update = "UPDATE `bmms_vendors` SET `picture` = " . ($picture_input ? "'$picture_input'" : "NULL") . ", `name` = '$name_input', `phone` = '$phone_input', `email` = '$email_input', `website` = " . ($website_input ? "'$website_input'" : "NULL") . ", `address` = " . ($address_input ? "'$address_input'" : "NULL") . ", `state_province` = " . ($state_province_input ? "'$state_province_input'" : "NULL") . ", `postal_code` = " . ($postal_code_input ? "'$postal_code_input'" : "NULL") . ", `note` = " . ($note_input ? "'$note_input'" : "NULL") . ", `country` = '$country_input', `vendor_type_id` = " . ($vendor_type_id_input ? "$vendor_type_id_input" : "NULL") . " WHERE `vendor_id` = '" . (int)$_POST['hdnSpid'] . "'";
    if(mysql_query($sql_update, $link)) {
      $vendor_id = (int)$_POST['hdnSpid'];
      mysql_query("DELETE FROM `bmms_vendor_user_defined_fields` WHERE `vendor_id` = '$vendor_id'", $link);
      if(!empty($_POST['udf_names']) && is_array($_POST['udf_names'])) {
        foreach($_POST['udf_names'] as $index => $field_name) {
          $field_value = !empty($_POST['udf_values'][$index]) ? mysql_real_escape_string($_POST['udf_values'][$index], $link) : NULL;
          $udf_sql = "INSERT INTO `bmms_vendor_user_defined_fields` (`vendor_id`, `field_name`, `field_value`) VALUES ('$vendor_id', '$field_name', " . ($field_value ? "'$field_value'" : "NULL") . ")";
          mysql_query($udf_sql, $link);
        }
      }
      $addinfo = 'block';
      $msg = "Updated Successfully";
      $picture = '';
      $name = '';
      $phone = '';
      $email = '';
      $website = '';
      $address = '';
      $state_province = '';
      $postal_code = '';
      $note = '';
      $country = 36; // Reset to Cambodia default
      $vendor_type_id = '';
    } else {
      $addinfo = 'block';
      $msg = 'Error: Failed to update vendor. ' . mysql_error($link);
    }
  }
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
  $result_vendor = mysql_query("SELECT * FROM bmms_vendors WHERE vendor_id = '" . (int)$_GET['spid'] . "'",$link);
  if($row = mysql_fetch_array($result_vendor)){
    $picture = $row['picture'];
    $name = $row['name'];
    $phone = $row['phone'];
    $email = $row['email'];
    $website = $row['website'];
    $address = $row['address'];
    $state_province = $row['state_province'];
    $postal_code = $row['postal_code'];
    $note = $row['note'];
    $country = $row['country'];
    $vendor_type_id = $row['vendor_type_id'];
    $button_text = $_data['update_button_text'];
    $form_url = WEB_URL . "bmms/master/vendors.php?id=" . $_GET['spid'];
    $hval = $row['vendor_id'];
  }
}

if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Vendors'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['delete']) == 1) {
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }
  $sqlx = "DELETE FROM `bmms_vendors` WHERE vendor_id = " . (int)$_GET['delid'];
  if(mysql_query($sqlx, $link)) {
    $delinfo = 'block';
    $msg = "Deleted Successfully";
  } else {
    $delinfo = 'block';
    $msg = 'Error: Failed to delete vendor. ' . mysql_error($link);
  }
}
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>Vendors</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Vendors</li>
  </ol>
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;">
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bmms/master/vendors.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a>
  </div>
</section>
<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
        </div>
        <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" class="custom-form-section">
          <div class="box-body bdr-0 input-main dt-none outercontainercustomise row vendor-form" style="border-radius:10px !important;">
           
            <div class="table-form-inp col-lg-4">
              <label for="txtname">Name: <span style="color:red;">*</span></label>
              <input type="text" name="txtname" value="<?php echo gw_htmlspecialchars($name);?>" id="txtname" class="form-control" required />
            </div>
            <div class="table-form-inp col-lg-4">
              <label for="txtphone">Phone: <span style="color:red;">*</span></label>
              <input type="text" name="txtphone" value="<?php echo gw_htmlspecialchars($phone);?>" id="txtphone" class="form-control" required />
            </div>
            <div class="table-form-inp col-lg-4">
              <label for="txtemail">Email: <span style="color:red;">*</span></label>
              <input type="email" name="txtemail" value="<?php echo gw_htmlspecialchars($email);?>" id="txtemail" class="form-control" required />
            </div>
          
            <div class="table-form-inp col-lg-4">
              <label for="txtaddress">Address:</label>
              <textarea name="txtaddress" id="txtaddress" class="form-control"><?php echo gw_htmlspecialchars($address);?></textarea>
            </div>
             <div class="table-form-inp col-lg-4">
              <label for="ddlcountry">Country:</label>
              <select name="ddlcountry" id="ddlcountry" class="form-control">
                <?php
                $result_countries = mysql_query("SELECT id, nicename FROM country ORDER BY nicename ASC", $link);
                if($result_countries) {
                  while($row_country = mysql_fetch_array($result_countries)) {
                    $selected = (gw_eq($row_country['id'] , $country)) ? 'selected' : '';
                    echo '<option value="' . $row_country['id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_country['nicename']) . '</option>';
                  }
                  mysql_free_result($result_countries);
                }
                ?>
              </select>
            </div>
            <div class="table-form-inp col-lg-4">
              <label for="txtstate">State/Province:</label>
              <input type="text" name="txtstate" value="<?php echo gw_htmlspecialchars($state_province);?>" id="txtstate" class="form-control" />
            </div>
            <div class="table-form-inp col-lg-4">
              <label for="txtpostal">Postal Code:</label>
              <input type="text" name="txtpostal" value="<?php echo gw_htmlspecialchars($postal_code);?>" id="txtpostal" class="form-control" />
            </div>
              <div class="table-form-inp col-lg-4">
              <label for="txtwebsite">Website:</label>
              <input type="url" name="txtwebsite" value="<?php echo gw_htmlspecialchars($website);?>" id="txtwebsite" class="form-control" />
            </div>
            <div class="table-form-inp col-lg-4">
              <label for="txtnote">Note:</label>
              <textarea name="txtnote" id="txtnote" class="form-control"><?php echo gw_htmlspecialchars($note);?></textarea>
            </div>
           
            
            <div class="table-form-inp col-lg-4">
              <label for="ddlVendorType">Type:</label>
              <select name="ddlVendorType" id="ddlVendorType" class="form-control">
                <option value="">-- Select Vendor Type --</option>
                <?php
                $result_types = mysql_query("SELECT vendor_type_id, type_name FROM bmms_vendor_types WHERE status = 1 ORDER BY type_name ASC", $link);
                if($result_types) {
                  while($row_type = mysql_fetch_array($result_types)) {
                    $selected = (gw_eq($row_type['vendor_type_id'] , $vendor_type_id)) ? 'selected' : '';
                    echo '<option value="' . $row_type['vendor_type_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_type['type_name']) . '</option>';
                  }
                  mysql_free_result($result_types);
                }
                ?>
              </select>
            </div>
             <div class="table-form-inp col-lg-4">
              <label for="txtpicture">Picture:</label>
              <input type="file" name="txtpicture" id="txtpicture" class="form-control" />
              <?php if($picture && file_exists($picture)) { echo '<img src="' . gw_htmlspecialchars($picture) . '" alt="Vendor Picture" style="max-width:100px; max-height:100px;" />'; } ?>
            </div>
            <div class="table-form-inp col-lg-12">
              <label>User Defined Fields:</label>
              <div id="udfContainer">
                <?php
                if(isset($_GET['spid']) && $_GET['spid'] != '') {
                  $result_udf = mysql_query("SELECT * FROM bmms_vendor_user_defined_fields WHERE vendor_id = '" . (int)$_GET['spid'] . "'",$link);
                  if($result_udf) {
                    while($row_udf = mysql_fetch_array($result_udf)) {
                      echo '<div class="udf-row"><input type="text" name="udf_names[]" value="' . gw_htmlspecialchars($row_udf['field_name']) . '" class="form-control udf-name" placeholder="Field Name" required /><input type="text" name="udf_values[]" value="' . gw_htmlspecialchars($row_udf['field_value']) . '" class="form-control udf-value" placeholder="Field Value" /><button type="button" class="btn btn-danger remove-udf">Remove</button></div>';
                    }
                    mysql_free_result($result_udf);
                  }
                }
                if(!isset($_GET['spid']) || mysql_num_rows($result_udf) == 0) {
                  echo '<div class="udf-row"><input type="text" name="udf_names[]" class="form-control udf-name" placeholder="Field Name" required /><input type="text" name="udf_values[]" class="form-control udf-value" placeholder="Field Value" /><button type="button" class="btn btn-danger remove-udf">Remove</button></div>';
                }
                ?>
              </div>
              <button type="button" id="addUdf" class="btn btn-primary">Add Field</button>
            </div>
            <div class="flex-end fars buttonrightclass">
              <?php if(gw_num($role_qu['role_id']) == 15){ ?>
                <input disabled type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              <?php } else { ?>
                <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              <?php } ?>
              &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>bmms/master/vendors.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
            </div>
          </div>
          <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
        </form>
        <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
          <?php echo gw_htmlspecialchars($msg); ?> </div>
        <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
          <?php echo gw_htmlspecialchars($msg); ?> </div>
        <div class="box box-info">
          <div class="box-header">
            <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
          </div>
          <div class="box-body bdr-0 input-main bdr-table dt-none" style="border-radius:10px !important;">
            <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Phone</th>
                  <th>Email</th>
                  <th>Website</th>
                  <th>Address</th>
                  <th>State/Province</th>
                  <th>Country</th>
                  <th>Type</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = mysql_query("SELECT v.*, vt.type_name, c.nicename as country_name FROM bmms_vendors v LEFT JOIN bmms_vendor_types vt ON v.vendor_type_id = vt.vendor_type_id LEFT JOIN country c ON v.country = c.id ORDER BY v.vendor_id ASC ",$link);
                if(!$result) {
                  echo "<tr><td colspan='9'>Error: Failed to fetch vendors. " . mysql_error($link) . "</td></tr>";
                } else {
                  while($row = mysql_fetch_array($result)){?>
                    <tr>
                      <td><?php echo gw_htmlspecialchars($row['name']); ?></td>
                      <td><?php echo gw_htmlspecialchars($row['phone']) ? gw_htmlspecialchars($row['phone']) : '-'; ?></td>
                      <td><?php echo gw_htmlspecialchars($row['email']) ? gw_htmlspecialchars($row['email']) : '-'; ?></td>
                      <td><?php echo gw_htmlspecialchars($row['website']) ? gw_htmlspecialchars($row['website']) : '-'; ?></td>
                      <td><?php echo gw_htmlspecialchars($row['address']) ? gw_htmlspecialchars($row['address']) : '-'; ?></td>
                      <td><?php echo gw_htmlspecialchars($row['state_province']) ? gw_htmlspecialchars($row['state_province']) : '-'; ?></td>
                      <td><?php echo gw_htmlspecialchars($row['country_name']) ? gw_htmlspecialchars($row['country_name']) : '-'; ?></td>
                      <td><?php echo gw_htmlspecialchars($row['type_name']) ? gw_htmlspecialchars($row['type_name']) : '-'; ?></td>
                      <?php if(gw_num($role_qu['role_id']) == 15){ ?>
                        <td>
                          <a disabled class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/vendors.php?spid=<?php echo $row['vendor_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                          <a disabled class="btn btn-danger" data-toggle="tooltip" onclick="deleteVendor(<?php echo $row['vendor_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                        </td>
                      <?php } else { ?>
                        <td>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/vendors.php?spid=<?php echo $row['vendor_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                          <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteVendor(<?php echo $row['vendor_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                        </td>
                      <?php } ?>
                    </tr>
                  <?php } 
                  mysql_free_result($result);
                }
                mysql_close($link); ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script type="text/javascript">
  $(document).ready(function() {
    $('#addUdf').click(function() {
      var newRow = '<div class="udf-row"><input type="text" name="udf_names[]" class="form-control udf-name" placeholder="Field Name" required /><input type="text" name="udf_values[]" class="form-control udf-value" placeholder="Field Value" /><button type="button" class="btn btn-danger remove-udf">Remove</button></div>';
      $('#udfContainer').append(newRow);
    });

    $(document).on('click', '.remove-udf', function() {
      $(this).parent().remove();
    });
  });

  function deleteVendor(Id){
    var iAnswer = confirm("Are you sure you want to delete this Vendor?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>bmms/master/vendors.php?delid=' + Id;
    }
  }
</script>
<?php include('../../footer.php'); ?>
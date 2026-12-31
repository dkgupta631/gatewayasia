<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
$role_qu = mysql_fetch_array($role_query);


// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Biller'",$link);
// if($_SESSION['login_type'] != 5) {
//   if($accs_row = mysql_fetch_array($accs_qry)){
//     // print_r($accs_row);die();
//     if($accs_row['list'] == 1) {      
//     } else {
//       header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//     }
//   } else {
//     header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//   }
// }




  $developer_id ='';
  $complex ='';
  $sub_division ='';
  $unit ='';
  $company_name = '';
  $address = '';
  $street = '';
  $city = '';
  $mob_code = '';
  $contact_no='';
  $email='';
  $web='';
  $logo='';
  $button_text = "Save Information";
  $form_url = WEB_URL . "setting/biller.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['developer_id'])){
    if(isset($_POST['complex']) && $_POST['complex']){ } else {
      $_POST['complex'] = 0;
    }

    if(isset($_POST['sub_division']) && $_POST['sub_division']){ } else {
      $_POST['sub_division'] = 0;
    }

    if(isset($_POST['unit']) && $_POST['unit']){ } else {
      $_POST['unit'] = 0;
    }

    if($_POST['hdnSpid'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Biller'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            header(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $image_url = uploadImage();

    //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
      $sql="INSERT INTO `biller`(`user_id`,`developer_id`,`complex`,`sub_division`,`unit`,`company_name`,`address`,`street`,`city`,`mob_code`,`contact_no`,`email`,`web`,`logo`) VALUES ('$user_id','$_POST[developer_id]','$_POST[complex]','$_POST[sub_division]','$_POST[unit]','$_POST[company_name]','$_POST[address]','$_POST[street]','$_POST[city]','$_POST[mob_code]','$_POST[contact_no]','$_POST[email]','$_POST[web]','$image_url')"; 
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/biller.php?m=add');
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Biller'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
              redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      } 
      
      $image_url = '';
      if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
        $image_url = uploadImage();
      } else {
        if(isset($_POST['img_exist']) && $_POST['img_exist']) {
          $image_url = $_POST['img_exist'];
        }
      }
  //  $branch = implode(',',$_POST['ddlBranch']);
       // '".$image_url."'
      $sql_update="UPDATE `biller` set developer_id = '".$_POST['developer_id']."',complex = '".$_POST['complex']."',sub_division = '".$_POST['sub_division']."',unit = '".$_POST['unit']."',company_name = '".$_POST['company_name']."',address = '".$_POST['address']."',street = '".$_POST['street']."',city = '".$_POST['city']."',mob_code = '".$_POST['mob_code']."',contact_no = '".$_POST['contact_no']."',email = '".$_POST['email']."',web = '".$_POST['web']."',logo = '".$image_url."' where biller_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/biller.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from biller a where a.biller_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
       
      $developer_id = $row['developer_id'];
      $complex = $row['complex'];
   
      $sub_division = $row['sub_division'];
      $unit = $row['unit'];
      $company_name = $row['company_name'];
      $address = $row['address'];
      $street = $row['street'];
      $city=$row['city'];
      $mob_code=$row['mob_code'];
      $contact_no=$row['contact_no'];
      $email=$row['email'];
      $web=$row['web'];
      $logo=$row['logo'];
      
      if($row['logo'] != ''){
        $image_emp = WEB_URL . 'img/upload/' . $row['logo'];
        $img_track = $row['logo'];
      }
      //$exbranch = explode(',',$row['bid']);
      
      
      
      //$bname = $row['branch_name'];
      $button_text = "Update Information";
      $form_url = WEB_URL . "setting/biller.php?id=".$_GET['spid'];
      $hval = $row['biller_id'];
    }
      
  }
  function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}
//for image upload
function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1> Biller Setup </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Biller Setup</li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="Back"><i class="fa fa-reply"></i></a> 
  </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Biller Setup Form</h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50 " >
            
            <div class="row">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="developer_id"><span style="color: red;">*</span> Choose Developer :</label>
            <select class="form-control" name="developer_id" id="developer_id" required>
                <option value=''>---Select Developer---</option>
                <?php 
                   $dev_result_page = mysql_query("SELECT * FROM tbl_add_admin order by aid ASC" );
                    while($row_dev = mysql_fetch_array($dev_result_page)){
                      if(gw_num($_SESSION['login_type'])==1)
                      {
                         
                        
                       if(gw_eq($_SESSION['objLogin']['user_id'],$row_dev['aid']))
                       {
                           echo '<option selected value="'.$row_dev['aid'].'">'.$row_dev['name'].'</option>';
                       }
                     }else{
               
                          if(gw_eq($row_dev['aid'] , $developer_id)) {
                            echo '<option selected value="'.$row_dev['aid'].'">'.$row_dev['name'].'</option>';
                          } else {
                            echo '<option value="'.$row_dev['aid'].'">'.$row_dev['name'].'</option>';
                          }
                         }
                    } 
                ?>
            </select>            
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="complex"><span style="color: red;"></span> Choose Complex :</label>
            <select class="form-control" name="complex" id="complex">
                <option value=''>---Select Complex---</option>
                  <?php $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where bldid=".$_SESSION['building_id']." order by name asc");
                while($buildrow = mysql_fetch_array($buildings)){ ?>
                  <option value="<?= $buildrow['bldid'] ?>" ><?= $buildrow['name'] ?></option>
                <?php } ?>
            </select>  

            <input type="hidden" name="hdn_complex" value="<?php echo $complex; ?>" class="gj_hdn_complex">          
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="sub_division"><span style="color: red;"></span> Choose Sub Division :</label>
            <select class="form-control" name="sub_division" id="sub_division">
                <option value=''>---Select Sub Division---</option>
            </select>            

            <input type="hidden" name="hdn_sub_division" value="<?php echo $sub_division; ?>" class="gj_hdn_sub_division">          
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="unit"><span style="color: red;"></span> Choose Unit :</label>
            <select class="form-control" name="unit" id="unit">
                <option value=''>---Select Unit---</option>
            </select>            

            <input type="hidden" name="hdn_unit" value="<?php echo $unit; ?>" class="gj_hdn_unit">          
          </div>
                </div>
                
            </div>
            
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="company_name"><span style="color: red;">*</span>Company Name :</label>
            <input type="text" name="company_name" id="company_name" value="<?php echo $company_name; ?>" class="form-control" required/>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="address"><span style="color: red;">*</span>Address :</label>
            <textarea id="address" name="address" class="form-control" required><?php echo $address; ?></textarea>
          </div>

                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="street">Street :</label>
            <input type="text" name="street" value="<?php echo $street; ?>" id="street" class="form-control" />
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="city">City :</label>
            <input type="text" name="city" value="<?php echo $city; ?>" id="city" class="form-control"/>
          </div>
                </div>
                
            </div>
            
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-3">
                    
          <div class="table-form-inp">
            <label for="mob_code"><span style="color: red;">*</span>Mobile Code :</label>
            <input type="text" name="mob_code" value="<?php if(isset($mob_code) && $mob_code) { echo $mob_code; } else { echo '+855'; } ?>" id="mob_code" class="form-control" />
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="contact_no"><span style="color: red;">*</span>Contact No :</label>
            <input type="number" name="contact_no" value="<?php echo $contact_no; ?>" id="contact_no" class="form-control" />
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="email"><span style="color: red;">*</span>Email :</label>
            <input type="email" name="email" value="<?php echo $email; ?>" id="email" class="form-control" required/>           
          </div>

                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="web">Web URL :</label>
            <input type="text" name="web" value="<?php echo $web; ?>" id="web" class="form-control"/>           
          </div>
                </div>
            </div>
            <div class="row " style="margin-top:15px;">
                <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="Prsnttxtarea">Upload Logo Image :</label>
            <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;" id="output"/>
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
            <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> 

            <p class="gj_note_data" style="color:#ccc;">Image must be 200 * 120 dimension</p>
          </div>
                </div>
                
            </div>
            
            
          
          
         

          

          <div class="form-group buttonrightclass" style="margin:0;">
            <input type="submit" name="submit" class="table-form-save-btn  ouis ppp" value="<?php echo $button_text; ?>"/>
            &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/biller.php';" name="btnReset" id="btnReset" value="Reset" class="table-form-reset-btn ggis ouis ppp"/>
          </div>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
      
      <!-- /.box-body -->
      <?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
     
    $sqlcheckModuleReport = "SELECT * FROM developer_assign_modules WHERE user_id = " . $_SESSION['objLogin']['user_id'] . " ORDER BY id DESC";
    $sqlcheckDevModuleR = mysql_query($sqlcheckModuleReport, $link);
    
    if (!$sqlcheckDevModuleR) {
        die('Invalid query: ' . mysql_error());
    }

    $resultDevArray = array();
    
    while ($row = mysql_fetch_assoc($sqlcheckDevModuleR)) {
        $resultDevArray[] = $row['module_name'];
    }
    
  if (!gw_in_array("Biller", $resultDevArray)) {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
//   if($_SESSION['login_type'] != 5) {
//     $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Biller'",$link);
//     if($accs_row = mysql_fetch_array($accs_qry)){
//       // print_r($accs_row);die();
//       if($accs_row['delete'] == 1) {      
//       } else {
//         header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//       }
//     } else {
//       header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//     }
//   }
      //  $sqlx= "DELETE FROM `tbl_add_admin` WHERE biller_id = ".$_GET['delid'];
      //  mysql_query($sqlx,$link); 
      //  $delinfo = 'block';

    //   $sqlx= "DELETE t1,t2,t3,t4
    // FROM tbl_add_admin t1
    // INNER JOIN tbl_add_building_info t2 ON t1.biller_id = t2.ownername
    // INNER JOIN tbl_building_floor t3 ON t2.bldid = t3.building_id
    // INNER JOIN tbl_add_unit t4 ON t3.building_floor_id = t4.building_floor_id
    // WHERE t1.biller_id=".$_GET['delid'];

    $sqlx= "DELETE FROM biller WHERE biller_id=".$_GET['delid'];

    mysql_query($sqlx,$link); 
    $delinfo = 'block';

  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Biller Information Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Biller Information Successfully";
}
?>
      <!-- Main content -->
      <section class="content" style="padding:0;">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted Biller Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Biller List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Developer</th>
                    <th>Company Name</th>
                    <th>Mobile</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if(gw_num($role_qu['role_id']) == 15 || gw_num($_SESSION['login_type'])==1){   
                    $result = mysql_query("SELECT *,a.created_at as p_addted_date from biller a where a.user_id='$user_id'  order by a.biller_id DESC",$link);
                    }else{
                    $result = mysql_query("SELECT *,a.created_at as p_addted_date from biller a  order by a.biller_id DESC",$link);    
                    }
                    
                    
                    while($row = mysql_fetch_array($result)){
                        $developer = mysql_query("SELECT * from tbl_add_admin a WHERE a.aid=".$row['developer_id'],$link);
                        $developer =  mysql_fetch_array($developer);

                          $phpdate = gw_strtotime( $row['p_addted_date'] );
                          $date = gw_date( 'd/m/Y H:i:s', $phpdate ); 
                        ?>
                  <tr>
                    <td><?php echo $developer['name']; ?></td>
                    <td><?php echo $row['company_name']; ?></td>
                    <td><?php echo $row['mob_code']; ?></td>
                    <td><?php echo $row['contact_no']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                      <a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onclick="$('#employee_view_<?php echo $row['biller_id']; ?>').modal('show');" data-original-title="View"><i class="fa fa-eye"></i></a> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/biller.php?spid=<?php echo $row['biller_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                       <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteAdmin(<?php echo $row['biller_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>

                      <div id="employee_view_<?php echo $row['biller_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header orange_header">
                            <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                            <h3 class="modal-title">Biller Details</h3>
                          </div>
                          <div class="modal-body model_view" align="center">&nbsp;
                            <div>
                              <!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $image;  ?>" />-->
                            </div>
                            <div class="model_title"><?php echo $row['company_name']; ?></div>
                          </div>
                          <div class="modal-body">
                            <h3 style="text-decoration:underline;">Details Information</h3>
                            <div class="row">
                              <div class="col-xs-12 jaz"> 
                           
                            <table class="table tablcss">
    <tbody>
          
                              
                           <tr><td>    <b>Company Name:</b> </td>
                          <td>  <?php echo $row['company_name']; ?> </td></tr>
      </tr>
                            <tr><td>     <b>Email:</b>  </td>
                         <td>    <?php echo $row['email']; ?> </td></tr>
      </tr>
                              
      </tr>
                                
                                
                                </tbody>
  </table> 
                                
                              </div>
                            </div>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                      </div></td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>Developer</th>
                    <th>Company Name</th>
                    <th>Mobile</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Action</th>
                  </tr>
                </tfoot>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
  function deleteAdmin(Id){
    var iAnswer = confirm("Are you sure you want to delete this Biller it will affect all related entities ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/biller.php?delid=' + Id;
  }
  }
  </script>

  <script type="text/javascript">
  $(document).ready(function(){
    if($('#developer_id').val() && $('.gj_hdn_complex').val()) {
       
      var developer_id = $('#developer_id').val();
      var complex = $('.gj_hdn_complex').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."setting/ajax_select_dev_details.php"; ?>',
        
        data: {developer_id : developer_id, complex : complex},
        dataType:"json",  
        success: function(data){
          $('#complex').html(data['complex']);

          if($('.gj_hdn_complex').val() && $('.gj_hdn_sub_division').val()) {
            var complex = $('.gj_hdn_complex').val();
            var floor = $('.gj_hdn_sub_division').val();

            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
              
              data: {buildid : complex, floor : floor},
              success: function(data){
                $('#sub_division').html(data); 

                if($('.gj_hdn_unit').val()) {
                  var unit = $('.gj_hdn_unit').val();
                  $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
                    
                    data: {floorid : floor, unit : unit},
                    success: function(data){
                      $('#unit').html(data);           
                    },
                   
                  });
                }        
              },             
            });
          }       
        },       
      });
    }

    $('body').on('change', '#developer_id', function(){
        alert("od");
        return false;
      var developer_id = $(this).val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."setting/ajax_select_dev_details.php"; ?>',
        
        data: {developer_id : developer_id},
        dataType:"json",  
        success: function(data){
          $('#company_name').val(data['name']);       
          $('#address').val(data['address']);       
          $('#email').val(data['email']);       
          $('#contact_no').val(data['contactno']);
          $('#complex').html(data['complex']);       
        },       
      });
    });

    $('body').on('change', '#complex', function(){
      var buildid = $(this).val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid},
        success: function(data){
          $('#sub_division').html(data);         
        },
       
      });
    });

    $('body').on('change', '#sub_division', function(){
          var floorid = $(this).val();
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            
            data: {floorid : floorid},
            success: function(data){
              $('#unit').html(data);           
            },
           
          });
    });
  });
</script>
<?php include('../footer.php'); ?>
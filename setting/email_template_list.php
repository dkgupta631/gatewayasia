<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

/*echo $_SESSION['login_type'];
echo '<br>';
echo $_SESSION['objLogin']['user_id'];
die();*/

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Email Template'",$link);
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

$etmp_types = array(
  1 => 'New User', 
  2 => 'New Contract', 
  3 => 'New Invoice', 
  4 => 'Payment Receipt'
);


  $e_tmp_id ='';
  $e_tmp_type = 1;
  $e_tmp_sub ='';
  $e_tmp_msg ='';
  $e_tmp_hl ='';
  $e_tmp_status = 1;
  $button_text = "Save Information";
  $form_url = WEB_URL . "setting/email_template_list.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $sap_image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['e_tmp_sub'])){
    if(isset($_POST['e_tmp_status']) && $_POST['e_tmp_status']) { } else {
      $_POST['e_tmp_status'] = 1;
    }

    if(isset($_POST['e_tmp_type']) && $_POST['e_tmp_type']) { } else {
      $_POST['e_tmp_type'] = 1;
    }

    if($_POST['hdnSpid'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Email Template'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql="INSERT INTO `email_template`(`e_tmp_type`,`e_tmp_sub`,`e_tmp_msg`,`e_tmp_hl`,`e_tmp_status`) VALUES ('$_POST[e_tmp_type]','$_POST[e_tmp_sub]','$_POST[e_tmp_msg]','$_POST[e_tmp_hl]','$_POST[e_tmp_status]')";
      // echo $sql;die();
      mysql_query($sql, $link);
      mysql_close($link);
      $url = WEB_URL . 'setting/email_template_list.php?m=add';
      header("Location: $url");
      echo "<script>window.location.href='".$url."';</script>";
      exit;
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Email Template'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } 

      $sql_update="UPDATE `email_template` set e_tmp_type = '".$_POST['e_tmp_type']."',e_tmp_sub = '".$_POST['e_tmp_sub']."',e_tmp_msg = '".$_POST['e_tmp_msg']."',e_tmp_hl = '".$_POST['e_tmp_hl']."',e_tmp_status = '".$_POST['e_tmp_status']."' where e_tmp_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);
        
      mysql_close($link);
      $url = WEB_URL . 'setting/email_template_list.php?m=up';
      header("Location: $url");
      echo "<script>window.location.href='".$url."';</script>";
      exit;
      // echo "<script>alert('Update Successfully');</script>";
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from email_template a where a.e_tmp_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $e_tmp_id = $row['e_tmp_id'];
      $e_tmp_type = $row['e_tmp_type'];
      $e_tmp_sub = $row['e_tmp_sub'];
      $e_tmp_msg = $row['e_tmp_msg'];
      $e_tmp_hl = $row['e_tmp_hl'];
      $e_tmp_status = $row['e_tmp_status'];

      $button_text = "Update Information";
      $form_url = WEB_URL . "setting/email_template_list.php?id=".$_GET['spid'];
      $hval = $row['e_tmp_id'];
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
<style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
.dashboard-back-btn-bx a{
    width: 55%;
    height: 100% !important;
    border-radius: 50%;
    background-color: #cb4d4d;
    color: #fff;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;

}

.dash-inp-bx input{
    border-radius: unset !important;
}

.dash-inp-bx span{
    background:#ff !important;
}
.dash-upload-img-bx{
    height: 210px;
    width: 170px;
    background: #fff;
    padding: 5px;
}
.dash-upload-img-bx img{
    width: 100%;
    height: 80%;
    object-fit: cover;
}
#file-input {
    display: none;
  }

  #file-input-label {
    background:#375d6e;
  border-radius: 6px;
  border: none;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  font-size: 100%;
  height: 37px;
  line-height: 1.15;
  margin: 8px 0 0;
  outline: none;
  overflow: hidden;
  padding: 0 25px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  }
  .dash-upload-btn-bx{
    /* width: 200px; */
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
  }
  .dash-upload-btn-bx-btn{
    border: none !important;
    outline: none !important;
    padding:8px 15px !important;
    background: rgb(62 97 140) !important;
    color: #fff !important;
    border-radius: 2px !important;
    font-weight: 600 !important;
  } 
 .anemayanz span.gj_sel_reps_span  {
    width: 32%;
    display: inline-block;
    padding: 12px 20px 0px 0px;
    background: #fff !important;
    margin: 0px 10px 15px 0px;
    border: 1px solid #d2d6de;
    font-size:13px ;
    color:#222;
    font-weight:500;
    border-radius:5px;
}
  /*.bdr-0{*/
  /*    border:none !important;*/
  /*}*/
  .rw-dsh-upld{
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap:wrap;
      gap:10px;
      padding:20px;
  }
  .sub-btn{
       border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #cb4d4d !important;
    color: #fff !important;
    font-weight: 600;
    border-radius: 5px !important;
  }
  .tble-cstm tr th{
    background-color: rgb(62 97 140) ;
    color: #fff;
  }
  .table-header{
    width: 100%;
    height: 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid rgb(62 97 140);
    background-color: rgb(62 97 140));
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 10px;
  }
  .table-btn-grp button{
    border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #fff;
    color: rgb(50, 85, 128);
    font-weight: 600;
    border-radius: 5px;
    margin-left: 10px;
  }
  .table-search{
    display: flex;
    justify-content: center;
    align-items: center;
    
  }
  .table-search input{
    border-radius: 20px;
  }
  .table-search label{
    font-size: 13px ;
    font-weight: 700;
    margin-right:10px;
    color: #fff;
  }
  .gj_str_ins_para{
      color:#ccc !important;
      
  }
  .dwnld-btn{
      padding:7px 20px;
      border-radius:10px;
      color:blue;
      background:#fff;
      text-decoration:none;
  }
  div.dt-buttons {
    position: relative;
    float: left;
    margin: 10px 0 30px 0 ;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
     margin: 10px 0 30px 0 ;
}
.gj_filt_unit{
    left:10px;
}
div.dt-buttons {
       margin: 19px 0 0px 0;
}
    </style>


<section class="content-header">
  <h1 style="margin-left:40px"> Email Template </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Email Template</li>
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
          <h3 class="box-title">Email Template Form</h3>
        </div>
        <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" >
            
          <div class="box-body bdr-0 input-main margin-top-50">
              <div class="row" style="padding:0 13px;">
                  <div class="col-lg-3">
                                  <div class=" dash-inp-bx">
              <label for="e_tmp_type">Type :</label>
              <select class="form-control"name="e_tmp_type" id="e_tmp_type" style="border-radius:2px;">
                <option value="0">Select Type</option>
                <?php if(isset($etmp_types) && gw_count($etmp_types) != 0) {
                  foreach ($etmp_types as $key => $value) {
                    if(gw_eq($key , $e_tmp_type)) {
                      echo '<option selected value="'.$key.'">'.$value.'</option>';
                    } else {
                      echo '<option value="'.$key.'">'.$value.'</option>';
                    }
                  }
                } ?>             
              </select>          
            </div>
                  </div>
                  <div class="col-lg-3">
                        <div class=" dash-inp-bx">
              <label for="e_tmp_sub"><span style="color: red;">*</span>Subject :</label>
              <textarea name="e_tmp_sub" id="e_tmp_sub" class="form-control" required style="border-radius:2px;"><?php echo $e_tmp_sub; ?></textarea>           
            </div>
                  </div>
                  <div class="col-lg-3">
                         <div class=" dash-inp-bx">
              <label for="e_tmp_hl">Head Line :</label>
              <textarea name="e_tmp_hl" id="e_tmp_hl" class="form-control" required style="border-radius:2px;"><?php echo $e_tmp_hl; ?></textarea>           
            </div>
                  </div>
                  <div class="col-lg-3">
                         <div class=" dash-inp-bx">
              <label for="e_tmp_status">Status :</label>
              <select class="form-control"name="e_tmp_status" id="e_tmp_status " style="border-radius:2px;">
                <option <?php if(gw_num($e_tmp_status) == 1) { echo "selected"; } ?> value='1'>Active</option>
                <option <?php if(gw_num($e_tmp_status) == 2) { echo "selected"; } ?> value='2'>Deactive</option>              
              </select>          
            </div>
                  </div>
                  
              </div>


          

         

         

            <div class="col-md-12 dash-inp-bx" style="margin-top:10px;">
              <label for="e_tmp_msg">Message :</label>
              <textarea name="e_tmp_msg" id="e_tmp_msg" class="gj_summer"><?php echo $e_tmp_msg; ?></textarea>           
            </div>

            <div class=" buttonrightclass" style="padding:0 13px;">
              <input type="submit" name="submit" class="table-form-save-btn  ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/email_template_list.php';" name="btnReset" id="btnReset" value="Reset" class="table-form-reset-btn ggis ouis ppp"/>
            </div>
          </div>
          <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
        </form>
        
        <!-- /.box-body -->
        

        <!-- /.row -->
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>
<!-- /.row -->

    <!-- Main content -->
      <section class="content" style="margin-top: -20px;">
        <?php
          $delinfo = 'none';
          $addinfo = 'none';
          $msg = "";
          if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
            if(gw_num($_SESSION['login_type']) != 5) {
              $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Email Template'",$link);
              if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['delete']) == 1) {      
                } else {
                  header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
              } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
              }
            }


            $sqlx= "DELETE FROM email_template WHERE e_tmp_id=".$_GET['delid'];
            mysql_query($sqlx,$link); 

            $delinfo = 'block';
          }

          if(isset($_GET['m']) && $_GET['m'] == 'add'){
            $addinfo = 'block';
            $msg = "Added Payment Information Successfully";
          }
          if(isset($_GET['m']) && $_GET['m'] == 'up'){
            $addinfo = 'block';
            $msg = "Updated Payment Information Successfully";
          }
        ?>
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted Payment Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Email Template List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0 input-main dt-none" >
              <table class="table sakotable table-bordered table-striped dt-responsive tble-cstm bdr-table">
                <thead>
                  <tr>
                    <th>Type</th>
                    <th>Subject</th>
                    <th>Head Line</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $msf_qry = '';

                  $result = mysql_query("SELECT * from email_template a order by a.e_tmp_id DESC",$link);
                  while($row = mysql_fetch_array($result)){
                    $phpdate = gw_strtotime( $row['created_at'] );
                    $date = gw_date( 'd/m/Y H:i:s', $phpdate );

                  ?>
                  <tr>
                    <td>
                      <?php if(isset($etmp_types[$row['e_tmp_type']]) && $etmp_types[$row['e_tmp_type']]) {
                        echo $etmp_types[$row['e_tmp_type']];
                      } else {
                        echo "-----";
                      } ?>
                        
                    </td>

                    <td><?php echo $row['e_tmp_sub']; ?></td>
                    <td><?php echo nl2br($row['e_tmp_hl']); ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/email_template_list.php?spid=<?php echo $row['e_tmp_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteSettings(<?php echo $row['e_tmp_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                    </td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
                <!--<tfoot>-->
                <!--  <tr>-->
                <!--    <th>Payment Type</th>-->
                <!--    <th>Payment Details</th>-->
                <!--    <th>Action</th>-->
                <!--  </tr>-->
                <!--</tfoot>-->
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>

<script type="text/javascript">
  function deleteSettings(Id){
    var iAnswer = confirm("Are you sure you want to delete this item ?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>setting/email_template_list.php?delid=' + Id;
    }
  }

  var loadFile_sap = function(event) {
    var output = document.getElementById('output_sap');
    output.src = URL.createObjectURL(event.target.files[0]);
  };

  $(document).on('change', '#role_id', function(e){

  });
  </script>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_summer').summernote({
          placeholder: 'Enter Message',
          tabsize: 2,
          height: 200
        });
    });
</script>
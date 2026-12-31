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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Strings'",$link);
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

// Get status message
if(!empty($_GET['status'])){
    switch($_GET['status']){
        case 'succ':
            $statusType = 'alert-success';
            $statusMsg = 'Strings data has been imported successfully.';
            break;
        case 'err':
            $statusType = 'alert-danger';
            $statusMsg = 'Some problem occurred, please try again.';
            break;
        case 'invalid_file':
            $statusType = 'alert-danger';
            $statusMsg = 'Please upload a valid CSV file.';
            break;
        default:
            $statusType = '';
            $statusMsg = '';
    }
}


  $str_key ='';
  $lang_code ='';
  $lang_flag = '';
  $str_id ='';
  $button_text = "Save Information";
  $form_url = WEB_URL . "lang_trans/string_list.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $img_track ='';
  $hval = 0;

  if(isset($_POST['importSubmit'])){    
      // Allowed mime types
      $csvMimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
      
      // Validate whether selected file is a CSV file
      if(!empty($_FILES['file']['name']) && gw_in_array($_FILES['file']['type'], $csvMimes)){
          
          // If the file is uploaded
          if(is_uploaded_file($_FILES['file']['tmp_name'])){
              
              // Open uploaded CSV file with read-only mode
              $csvFile = fopen($_FILES['file']['tmp_name'], 'r');
              
              // Skip the first line
              // fgetcsv($csvFile);
              
              // Parse data from CSV file line by line
              while(($line = fgetcsv($csvFile)) !== FALSE){
                  // Get row data
                  $str_key   = $line[0];
                  $str_val_en  = $line[1];
                  $str_val_km  = $line[2];
                  $str_val_zh = $line[3];
                  $str_val_ar = $line[4];
                  $str_val_th = $line[5];
                  $str_val_vi = $line[6];

                  if($str_key != "Key") {
                    //En DB Save
                    $sql_en="INSERT INTO `strings_table`(`str_key`,`str_val`,`str_code`) VALUES ('$str_key','$str_val_en','en')";
                    // echo $sql_en;die();
                    mysql_query($sql_en, $link);

                    //Km DB Save
                    $sql_km="INSERT INTO `strings_table`(`str_key`,`str_val`,`str_code`) VALUES ('$str_key','$str_val_km','km')";
                    // echo $sql_km;die();
                    mysql_query($sql_km, $link);

                    //Zh DB Save
                    $sql_zh="INSERT INTO `strings_table`(`str_key`,`str_val`,`str_code`) VALUES ('$str_key','$str_val_zh','zh-CN')";
                    // echo $sql_zh;die();
                    mysql_query($sql_zh, $link);

                    //Ar DB Save
                    $sql_ar="INSERT INTO `strings_table`(`str_key`,`str_val`,`str_code`) VALUES ('$str_key','$str_val_ar','ar')";
                    // echo $sql_ar;die();
                    mysql_query($sql_ar, $link);

                    //Th DB Save
                    $sql_th="INSERT INTO `strings_table`(`str_key`,`str_val`,`str_code`) VALUES ('$str_key','$str_val_th','th')";
                    // echo $sql_th;die();
                    mysql_query($sql_th, $link);

                    //Vi DB Save
                    $sql_vi="INSERT INTO `strings_table`(`str_key`,`str_val`,`str_code`) VALUES ('$str_key','$str_val_vi','vi')";
                    // echo $sql_vi;die();
                    mysql_query($sql_vi, $link);
                  }

              }
              
              // Close opened CSV file
              fclose($csvFile);
              
              $qstring = '?status=succ';
          } else {
              $qstring = '?status=err';
          }
      } else {
          $qstring = '?status=invalid_file';
      }

      redirectTo(WEB_URL . 'lang_trans/string_list.php'.$qstring);
  }

  if(isset($_POST['str_key'])){
    /*if(isset($_POST['lang_default']) && $_POST['lang_default']) { } else {
      $_POST['lang_default'] = 2;
    }*/

    if($_POST['hdnSpid'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Strings'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
              redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      if(isset($_POST['str_val']) && gw_count($_POST['str_val']) != 0) {
        foreach ($_POST['str_val'] as $key => $value) {
          $sql="INSERT INTO `strings_table`(`str_key`,`str_val`,`str_code`) VALUES ('$_POST[str_key]','$value','$key')";
          // echo $sql;die();
          mysql_query($sql, $link);
        }
      }

      mysql_close($link);
        redirectTo(WEB_URL . 'lang_trans/string_list.php?m=add');
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Strings'",$link);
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

      if(isset($_POST['str_val']) && gw_count($_POST['str_val']) != 0) {
        $delstr_result = mysql_query("SELECT * from strings_table WHERE str_id='".$_POST['hdnSpid']."'",$link);
        if($delstr_row = mysql_fetch_array($delstr_result)) {
          $del_result = mysql_query("SELECT * from strings_table WHERE str_key='".$delstr_row['str_key']."'",$link);
          while($del_row = mysql_fetch_array($del_result)) {
            $sqlx= "DELETE FROM strings_table WHERE str_id=".$del_row['str_id'];
            mysql_query($sqlx,$link); 
          }
        }

        foreach ($_POST['str_val'] as $key => $value) {
          $sql="INSERT INTO `strings_table`(`str_key`,`str_val`,`str_code`) VALUES ('$_POST[str_key]','$value','$key')";
          // echo $sql;die();
          mysql_query($sql, $link);
        }
      }
        
      mysql_close($link);
        redirectTo(WEB_URL . 'lang_trans/string_list.php?m=up');
      // echo "<script>alert('Update Successfully');</script>";
    }
  }

  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from strings_table a where a.str_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $str_key = $row['str_key'];
      $str_val = $row['str_val'];
      $str_code = $row['str_code'];
      $str_id = $row['str_id'];     
      
      $button_text = "Update Information";
      $form_url = WEB_URL . "lang_trans/string_list.php?id=".$_GET['spid'];
      $hval = $row['str_id'];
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
.input-main{
padding: 20px;
border-radius: 5px;
background-color: rgb(50, 85, 128);
border: 2px solid #fff;


}
.dash-inp-bx input{
    border-radius: unset !important;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #fff;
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
  .bdr-0{
      border:none !important;
  }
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
    </style>





<section class="content-header">
  <h1 style="margin-left:40px;"> Manage Strings </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Manage Strings</li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-md-12">
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title">Manage Strings Form</h3>
        </div>
        <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" style="padding:5px 25px;">
          <div class="box-body bdr-0 input-main">
            <div class="form-group dash-inp-bx">
              <label for="str_key"><span style="color: red;">*</span>Key :</label>
              <input type="text" name="str_key" id="str_key" value="<?php echo $str_key; ?>" class="form-control" required style="box-shadow:none !important; border-radius:2px !important ;"/>
            </div>

            <?php $lang_result = mysql_query("SELECT * from language_table",$link);
    
            while($lang_row = mysql_fetch_array($lang_result)){
              $str_result = mysql_query("SELECT * from strings_table WHERE str_code='".$lang_row['lang_code']."' AND str_key='".$str_key."'",$link);
              if($str_row = mysql_fetch_array($str_result)) { ?>
                <div class="form-group dash-inp-bx">
                  <label for="str_val"><span style="color: red;">*</span> <?php echo $lang_row['language']; ?> Value :</label>
                  <input type="text" name="str_val[<?php echo $lang_row['lang_code']; ?>]" value="<?php echo $str_row['str_val']; ?>" class="gj_str_val form-control" required style="box-shadow:none !important; border-radius:2px !important ;"/>
                </div>
              <?php } else { ?>
                <div class="form-group dash-inp-bx">
                  <label for="str_val"><span style="color: red;">*</span> <?php echo $lang_row['language']; ?> Value :</label>
                  <input type="text" name="str_val[<?php echo $lang_row['lang_code']; ?>]" value="" class="gj_str_val form-control" required style="box-shadow:none !important; border-radius:2px !important ;"/>
                </div>
              <?php } ?>
            <?php } ?>

            <div class="dash-inp-bx buttonrightclass">
              <input type="submit" name="submit" class="sub-btn  ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>lang_trans/string_list.php';" name="btnReset" id="btnReset" value="Reset" class="sub-btn ggis ouis ppp"/>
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

<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-md-12">
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="gj_upl_strs" style="margin-left:40px;">Upload Strings</h3>
        </div>

        <!-- Display status message -->
        <?php if(!empty($statusMsg)){ ?>
        <div class="col-md-12">
            <div class="alert <?php echo $statusType; ?>"><?php echo $statusMsg; ?></div>
        </div>
        <?php } ?>

        <!-- CSV file upload form -->
        <div class="col-md-12" id="importFrm">
            <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" style="padding:5px 15px;">
                <div class="box-body bdr-0 input-main">
                  <div class="gj_str_file_uplod_cmt">
                    <h6 class="gj_str_ins" style="color:#fff;">Instructions:</h6>
                    <p class="gj_str_ins_para">File Must be CSV(comma delimitted) format. </p>
                    <p class="gj_str_ins_para">Please Download Sample CSV file. </p>
                    <p class="gj_str_ins_para">Then change key and Corresponding Values. </p>
                    <p class="gj_str_ins_para">Then Save and Import Here. </p>
                    <p class="gj_str_ins_para">Note : Values Must be UTF-8 encoded. </p>
                  </div>

                  <div class="gj_str_sam_csv" style="margin-top:20px;">
                    <a href="<?php echo WEB_URL . 'uploads/strings/sample-strings.csv'; ?>" class="dwnld-btn"  style="margin-top:20px;"><i class="fa fa-file-excel-o"></i> Download</a>
                  </div>

                  <div class="form-group dash-inp-bx" style="margin-top:20px;">
                    <label for="str_file"><span style="color: red;">*</span>Upload your CSV file :</label>
                    <input type="file" name="file" id="str_file" class="form-control" required/>
                  </div>
                </div>

                <div class="form-group buttonrightclass">
                  <input type="submit" class="sub-btn ouis ppp" name="importSubmit" value="IMPORT">
                </div>
            </form>
        </div>
        <!-- /.box-body -->
        

        <!-- /.row -->
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>
<!-- /.row -->

    <!-- Main content -->
      <section class="content">
        <?php
          $delinfo = 'none';
          $addinfo = 'none';
          $msg = "";
          if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
            if(gw_num($_SESSION['login_type']) != 5) {
              $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Strings'",$link);
              if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['delete']) == 1) {      
                } else {
                  redirectTo(WEB_URL . "dashboard.php?ad=acd");
                }
              } else {
                  redirectTo(WEB_URL . "dashboard.php?ad=acd");
              }
            }

            $delstr_result = mysql_query("SELECT * from strings_table WHERE str_id='".$_GET['delid']."'",$link);
            if($delstr_row = mysql_fetch_array($delstr_result)) {
              $del_result = mysql_query("SELECT * from strings_table WHERE str_key='".$delstr_row['str_key']."'",$link);
              while($del_row = mysql_fetch_array($del_result)) {
                $sqlx= "DELETE FROM strings_table WHERE str_id=".$del_row['str_id'];
                mysql_query($sqlx,$link); 
              }
            }

            $delinfo = 'block';
          }

          if(isset($_GET['m']) && $_GET['m'] == 'add'){
            $addinfo = 'block';
            $msg = "Added Language Information Successfully";
          }
          if(isset($_GET['m']) && $_GET['m'] == 'up'){
            $addinfo = 'block';
            $msg = "Updated Language Information Successfully";
          }
        ?>
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted String Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Manage Strings List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0 " style="padding:5px 25px;">
              <table class="table sakotable table-bordered table-striped dt-responsive tble-cstm">
                <thead>
                  <tr>
                    <th>Key</th>
                    <?php $lang_result = mysql_query("SELECT * from language_table",$link);
    
                    while($lang_row = mysql_fetch_array($lang_result)){ 
                      echo '<th>'.$lang_row['language'].' Value</th>';
                    } ?>
                    
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $msf_qry = '';
                  $l_code = 'en';

                  $lang_result = mysql_query("SELECT * from language_table WHERE lang_default=1",$link);
                  if($lang_row = mysql_fetch_array($lang_result)){
                    $l_code = $lang_row['lang_code'];
                  }

                  $result = mysql_query("SELECT * from strings_table WHERE str_code='".$l_code."'",$link);
                  while($row = mysql_fetch_array($result)){
                    $phpdate = gw_strtotime( $row['created_at'] );
                    $date = gw_date( 'd/m/Y H:i:s', $phpdate );

                  ?>

                  <tr>
                    <td><?php echo $row['str_key']; ?></td>

                    <?php $lang_result = mysql_query("SELECT * from language_table",$link);
    
                    while($lang_row = mysql_fetch_array($lang_result)){ 
                      $result_n_str = mysql_query("SELECT * from strings_table WHERE str_code='".$lang_row['lang_code']."' AND str_key='".$row['str_key']."'",$link);
                      while($row_res = mysql_fetch_array($result_n_str)){
                        echo '<td>'.$row_res['str_val'].'</td>';
                      }
                    } ?>

                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>lang_trans/string_list.php?spid=<?php echo $row['str_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteLang(<?php echo $row['str_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                    </td>
                  </tr>

                  <?php } ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>Key</th>
                    <th>Value</th>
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

<script type="text/javascript">
  function deleteLang(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>lang_trans/string_list.php?delid=' + Id;
    }
  }

  var loadFile_sap = function(event) {
    var output = document.getElementById('output_sap');
    output.src = URL.createObjectURL(event.target.files[0]);
  };

</script>
<?php include('../footer.php'); ?>
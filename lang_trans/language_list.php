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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Language'",$link);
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


  $lang_set_id =0;
  $lang_show =2;
  $lang_set_form ='';

  $lang_default =2;
  $language ='';
  $lang_code ='';
  $lang_flag = '';
  $lang_id ='';
  $button_text = "Save Information";
  $form_url = WEB_URL . "lang_trans/language_list.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $img_track ='';
  $hval = 0;
  if(isset($_POST['lang_set_form'])){
    if(isset($_POST['lang_show']) && $_POST['lang_show']) { } else {
      $_POST['lang_show'] = 2;
    }

    if($_POST['lang_set_id'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Language'",$link);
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

      $sql="INSERT INTO `language_settings_table`(`lang_show`) VALUES ('$_POST[lang_show]')";
      // echo $sql;die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'lang_trans/language_list.php?m=add');
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Language'",$link);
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

      $sql_update="UPDATE `language_settings_table` set lang_show = '".$_POST['lang_show']."' where lang_set_id= '" . (int)$_POST['lang_set_id'] . "'"; 
      mysql_query($sql_update, $link);
        
      mysql_close($link);
        redirectTo(WEB_URL . 'lang_trans/language_list.php?m=up');
        // echo "<script>alert('Update Successfully');</script>";
    }
  }

  if(isset($_POST['language'])){
    if(isset($_POST['lang_default']) && $_POST['lang_default']) { } else {
      $_POST['lang_default'] = 2;
    }

    if($_POST['hdnSpid'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Language'",$link);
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

      $image_url = uploadImage();

      $sql="INSERT INTO `language_table`(`lang_default`,`language`,`lang_code`,`lang_flag`) VALUES ('$_POST[lang_default]','$_POST[language]','$_POST[lang_code]','$image_url')";
      // echo $sql;die();
      mysql_query($sql, $link);

      $last_id = mysql_insert_id();

      if(isset($_POST['lang_default']) && gw_num($_POST['lang_default']) == 1) {
        $def_result = mysql_query("SELECT * from language_table",$link);
    
        while($def_row = mysql_fetch_array($def_result)){
          if(gw_eq($last_id , $def_row['lang_id'])) { } else {
            $sql_updatex="UPDATE `language_table` set lang_default = 2 where lang_id= '" . (int)$def_row['lang_id'] . "'"; 
            mysql_query($sql_updatex, $link);
          }
        }
      }

      mysql_close($link);
      redirectTo(WEB_URL . 'lang_trans/language_list.php?m=add');
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Language'",$link);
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

      $image_url = uploadImage();
        //  $branch = implode(',',$_POST['ddlBranch']);
       // '".$image_url."'

      $last_id = $_POST['hdnSpid'];

      $sql_update="UPDATE `language_table` set lang_default = '".$_POST['lang_default']."',language = '".$_POST['language']."',lang_code = '".$_POST['lang_code']."' where lang_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);

      if($image_url) {
        $sql_update_x="UPDATE `language_table` set lang_flag = '".$image_url."' where lang_id= '" . (int)$_POST['hdnSpid'] . "'"; 
        mysql_query($sql_update_x, $link);
      }

      if(isset($_POST['lang_default']) && gw_num($_POST['lang_default']) == 1) {
        $def_result = mysql_query("SELECT * from language_table",$link);
    
        while($def_row = mysql_fetch_array($def_result)){
          if(gw_eq($last_id , $def_row['lang_id'])) { } else {
            $sql_updatex="UPDATE `language_table` set lang_default = 2 where lang_id= '" . (int)$def_row['lang_id'] . "'"; 
            mysql_query($sql_updatex, $link);
          }
        }
      }
        
      mysql_close($link);
        redirectTo(WEB_URL . 'lang_trans/language_list.php?m=up');
        // echo "<script>alert('Update Successfully');</script>";
    }
  }

  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from language_table a where a.lang_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $lang_default = $row['lang_default'];
      $language = $row['language'];
      $lang_code = $row['lang_code'];
      $lang_id = $row['lang_id'];
      
      if($row['lang_flag'] != ''){
        $image_emp = WEB_URL . 'img/upload/' . $row['lang_flag'];
        $img_track = $row['lang_flag'];
      }
      //$exbranch = explode(',',$row['bid']);
      
      
      
      //$bname = $row['branch_name'];
      $button_text = "Update Information";
      $form_url = WEB_URL . "lang_trans/language_list.php?id=".$_GET['spid'];
      $hval = $row['lang_id'];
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
        div.dt-buttons {
    position: relative;
    float: left;
    margin: 30px 0;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    margin: 30px 0;
}
    </style>

<section class="content-header">
  <h1 style="margin-left:40px;"> Manage Language </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Manage Language</li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-md-12">
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title"> Language Settings</h3>
        </div>

        <?php  
          $lang_res = mysql_query("SELECT * from language_settings_table",$link);
    
          if($row_lang = mysql_fetch_array($lang_res)){
            $lang_show = $row_lang['lang_show'];
            $lang_set_id = $row_lang['lang_set_id'];
          }
    
        ?>
        <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" style="padding:5px 25px;">
          <div class="box-body  bdr-0 input-main">
            <input type="hidden" value="lang_set_form" name="lang_set_form" class="gj_lang_set_form">

            <div class="dash-inp-bx">
              <label for="lang_show">Language Management :</label>
              <select class="form-control"name="lang_show" id="lang_show">
                <option <?php if(gw_num($lang_show) == 1) { echo "selected"; } ?> value='1'>Custom</option>
                <option <?php if(gw_num($lang_show) == 2) { echo "selected"; } ?> value='2'>Auto</option>              
              </select>          
            </div>

            <div class="dash-inp-bx buttonrightclass" style="margin-top:20px;">
              <input type="submit" name="submit" class="sub-btn  ouis ppp" value="Save"/>
              &nbsp;
              <!-- <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>lang_trans/language_list.php';" name="btnReset" id="btnReset" value="Reset" class="btn btn-primary ggis ouis ppp"/> -->
            </div>
          </div>
          <input type="hidden" name="lang_set_id" value="<?php echo $lang_set_id; ?>"/>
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
          <h3 class="box-title">Manage Language Form</h3>
        </div>
        <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" style="padding:5px 25px;">
          <div class="box-body bdr-0 input-main">
            <div class="form-group dash-inp-bx">
              <label for="language"><span style="color: red;">*</span>Language :</label>
              <input type="text" name="language" id="language" value="<?php echo $language; ?>" class="form-control" required style="box-shadow:none !important; border-radius:2px !important ;"/>
            </div>

            <div class="form-group dash-inp-bx">
              <label for="lang_code"><span style="color: red;">*</span>Code :</label>
              <input type="text" name="lang_code" id="lang_code" value="<?php echo $lang_code; ?>" class="form-control" required style="box-shadow:none !important; border-radius:2px !important ;"/>
            </div>

            <div class="form-group dash-inp-bx">
              <label for="lang_default">Default :</label>
              <select class="form-control"name="lang_default" id="lang_default" style="box-shadow:none !important; border-radius:2px !important ;">
                <option <?php if(gw_num($lang_default) == 1) { echo "selected"; } ?> value='1'>Yes</option>
                <option <?php if(gw_num($lang_default) == 2) { echo "selected"; } ?> value='2'>No</option>              
              </select>          
            </div>

          </div>
          
           <div class="row rw-dsh-upld">
                <div class="dash-upload-img-bx">
              <label for="Prsnttxtarea">Upload Image :</label>
              <img class="form-control" src="<?php echo $image_emp; ?>"  id="output"/>
              <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
              <span class="btn btn-file btn btn-primary" id="file-input-label"><?php echo $_data['upload_image'];?>
              <input type="file" name="uploaded_file" onchange="loadFile(event)" />
              </span> 

              <p class="gj_note" style="font-size:12px !important; margin-top:7px;">Note : Image must be 64 X 64 dimension</p>
            </div>

            <div class="form-group buttonrightclass">
              <input type="submit" name="submit" class="btn btn-primary  ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>lang_trans/language_list.php';" name="btnReset" id="btnReset" value="Reset" class="btn btn-primary ggis ouis ppp"/>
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
      <section class="content">
        <?php
          $delinfo = 'none';
          $addinfo = 'none';
          $msg = "";
          if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
            if(gw_num($_SESSION['login_type']) != 5) {
              $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Language'",$link);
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


            $sqlx= "DELETE FROM language_table WHERE lang_id=".$_GET['delid'];
            mysql_query($sqlx,$link); 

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
      <div class="row" style="padding:5px 25px;">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted Language Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Manage Language List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>Language</th>
                    <th>Code</th>
                    <th>Default</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $msf_qry = '';

                  $result = mysql_query("SELECT * from language_table",$link);
                  while($row = mysql_fetch_array($result)){
                    $phpdate = gw_strtotime( $row['created_at'] );
                    $date = gw_date( 'd/m/Y H:i:s', $phpdate );

                    $def_lang = 'No';

                    if(gw_num($row['lang_default']) == 1){ 
                      $def_lang = "Yes";
                    }
                  ?>
                  <tr>
                    <td><?php echo $row['language']; ?></td>
                    <td><?php echo $row['lang_code']; ?></td>
                    <td><?php echo $def_lang; ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>lang_trans/language_list.php?spid=<?php echo $row['lang_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteLang(<?php echo $row['lang_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                    </td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>Language</th>
                    <th>Code</th>
                    <th>Default</th>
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
      window.location = '<?php echo WEB_URL;?>lang_trans/language_list.php?delid=' + Id;
    }
  }

  var loadFile_sap = function(event) {
    var output = document.getElementById('output_sap');
    output.src = URL.createObjectURL(event.target.files[0]);
  };

</script>
<?php include('../footer.php'); ?>
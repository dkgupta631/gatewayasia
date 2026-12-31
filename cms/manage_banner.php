<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Banners'",$link);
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


  $banner_caption ='';
  $banner_image = '';
  $banner_url = '';
  $is_active = 1;
  $button_text = "Save Information";
  $form_url = WEB_URL . "cms/manage_banner.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['banner_caption'])){
    if($_POST['hdnSpid'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Banners'",$link);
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

    //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
      $sql="INSERT INTO `banners`(`banner_image`,`banner_caption`,`is_active`) VALUES ('$image_url', '$_POST[banner_caption]','$_POST[is_active]')";
    //   echo $sql;die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'cms/manage_banner.php?m=add');
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Banners'",$link);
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

      if($image_url) {
        $sql_update="UPDATE `banners` set banner_image = '".$image_url."',banner_caption = '".$_POST['banner_caption']."',is_active = '".$_POST['is_active']."' where ban_id= '" . (int)$_POST['hdnSpid'] . "'"; 
        mysql_query($sql_update, $link);
      } else {
        $sql_update="UPDATE `banners` set banner_caption = '".$_POST['banner_caption']."',is_active = '".$_POST['is_active']."' where ban_id= '" . (int)$_POST['hdnSpid'] . "'"; 
        mysql_query($sql_update, $link);
      }

      mysql_close($link);
        redirectTo(WEB_URL . 'cms/manage_banner.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from banners a where a.ban_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $banner_caption = $row['banner_caption'];
      $is_active=$row['is_active'];
      if($row['banner_image'] != ''){
        $image_emp = WEB_URL . 'img/upload/' . $row['banner_image'];
        $img_track = $row['banner_image'];
      }

      $button_text = "Update Information";
      $form_url = WEB_URL . "cms/manage_banner.php?id=".$_GET['spid'];
      $hval = $row['ban_id'];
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
  div.dt-buttons {
    position: relative;
    float: left;
    /*margin: 30px 0;*/
    margin-top:20px;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    /*margin: 30px 0;*/
    margin-bottom:10px;
}
.gj_filt_unit{
    left:10px;
}
    </style>

<section class="content-header">
  <h1 style="margin-left:30px;"> Banner Setup </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Banner Setup</li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Banner Setup Form</h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" >
        <div class="box-body bdr-0 input-main dash-inp-bx margin-top-50" style="padding-bottom:20px;">
          <div class="row">
              <div class="col-lg-6">
                  <div class="dash-inp-bx">
            <label for="banner_caption">Banner Caption :</label>
            <input type="text" name="banner_caption" id="banner_caption" value="<?php echo $banner_caption; ?>" class="form-control" />
          </div>
              </div>
              <div class="col-lg-6">
                  <div class="dash-inp-bx">
            <label for="is_active">Status :</label>
            <select class="form-control" name="is_active" id="is_active">
              <option value="0">Select Status</option>
              <option <?php if(gw_num($is_active) == 1) { echo "selected"; } ?> value="1">Active</option>
              <option <?php if(gw_num($is_active) == 2) { echo "selected"; } ?> value="2">In Active</option>
            </select>
          </div> 
              </div>
          </div>
          

            <div class="rw-dsh-upld" style="padding:0 0 80px 0;">
             <div class="dash-inp-bx" style="margin-top:15px; width:140px !important; height:180px !important;" >
            <label for="Prsnttxtarea">Upload Banner Image :</label>
            <img class="form-control" src="<?php echo $image_emp; ?>"  id="output" style="height:80%;"/>
            
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
            <span class="btn btn-file btn btn-primary" id="file-input-label"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> 

            <p class="gj_note" style="color:#222; font-size:12px;"><i class="fa fa-info-circle" ></i> Note : image size must be 1330 x 589 pixels</p>
          </div>


          <div class=" dash-inp-bx buttonrightclass" style="margin-top:30px;">
            <input  type="submit" name="submit" class="table-form-save-btn  ouis ppp" value="<?php echo $button_text; ?>"/>
            &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>cms/manage_banner.php';" name="btnReset" id="btnReset" value="Reset" class="table-form-reset-btn ggis ouis ppp" />
          </div>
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
          if(gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Banners'",$link);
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

          $sqlx= "DELETE FROM banners WHERE ban_id=".$_GET['delid'];

          mysql_query($sqlx,$link); 
          $delinfo = 'block';
        }
        
        if(isset($_GET['m']) && $_GET['m'] == 'add'){
          $addinfo = 'block';
          $msg = "Added Banner Information Successfully";
        }
        
        if(isset($_GET['m']) && $_GET['m'] == 'up'){
          $addinfo = 'block';
          $msg = "Updated Banner Information Successfully";
        }
?>
      <!-- Main content -->
      <section class="content" style="padding:15px 0">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted Banner Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Banner List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body input-main dt-none">
              <table class="table sakotable table-bordered table-striped dt-responsive tble-cstm bdr-table">
                <thead>
                  <tr>
                    <th>Caption</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $result = mysql_query("SELECT * from banners a  order by a.ban_id DESC",$link);
                    while($row = mysql_fetch_array($result)){
                      $image_banns = WEB_URL . 'img/upload/' . $row['banner_image'];
                  ?>

                  <tr>
                    <td><?php echo $row['banner_caption']; ?></td>
                    <td>
                      <img class="img-responsive gj_banner_image" src="<?php echo $image_banns; ?>" style="width:130px; height:70px; object-fit:cover; border-radius:7px;"/>
                    </td>
                    <td>
                      <?php if(gw_num($row['is_active']) == 1) {
                        echo "Active";
                      } else {
                        echo "In Active";
                      } ?>
                    </td>

                    <td>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>cms/manage_banner.php?spid=<?php echo $row['ban_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteBanner(<?php echo $row['ban_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                    </td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
                <!--<tfoot>-->
                <!--  <tr>-->
                <!--    <th>Caption</th>-->
                <!--    <th>Image</th>-->
                <!--    <th>Status</th>-->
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
      <!-- /.row -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
  function deleteBanner(Id){
    var iAnswer = confirm("Are you sure you want to delete this Banner?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>cms/manage_banner.php?delid=' + Id;
    }
  }
  </script>
<?php include('../footer.php'); ?>
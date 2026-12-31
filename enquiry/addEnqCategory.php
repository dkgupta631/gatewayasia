<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_floor.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$code = '';
$title = '';
$status = true;
$form_title = 'Add New Enquiry Category';
$button_text = 'Save';
$successful_msg = "Enquiry Category Added Successfully";
$form_url = WEB_URL . "enquiry/addEnqCategory.php";
$id="";
$hdnid="0";

if(isset($_POST['txtCode'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
// 	    	$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division Settings'",$link);
// 		if($_SESSION['login_type'] != 5) {
// 		  if($accs_row = mysql_fetch_array($accs_qry)){
// 		    // print_r($accs_row);die();
// 		    if($accs_row['add'] == 1) {      
// 		    } else {
// 		      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
// 		    }
// 		  } else {
// 		    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
// 		  }
// 		}
		$sql = "INSERT INTO `enquiry_category`(`code`, `title`, `status`) values('$_POST[txtCode]', '$_POST[txtTitle]', '$_POST[chkStatus]')";
		mysql_query($sql,$link);
		mysql_close($link);
		$url = WEB_URL . 'enquiry/enqCategoryList.php?m=add';
		header("Location: $url");
	} else {
		$sql = "UPDATE `enquiry_category` SET `code`='".$_POST['txtCode']."', `title`='".$_POST['txtTitle']."', `status`='".$_POST['chkStatus']."' WHERE ecid='".$_GET['id']."'";
		mysql_query($sql,$link);
		$url = WEB_URL . 'enquiry/enqCategoryList.php?m=up';
		header("Location: $url");
	}

	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM enquiry_category where ecid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$code = $row['code'];
		$title = $row['title'];
		$status = $row['status'];
		$hdnid = $_GET['id'];
		$form_title = 'Update Enquiry Category';
		$button_text = 'Update';
		$successful_msg = "Enquiry Category Updated Successfully";
		$form_url = WEB_URL . "enquiry/addEnqCategory.php?id=".$_GET['id'];
	}
}

if(isset($_GET['mode']) && $_GET['mode'] == 'view'){
	$form_title = 'View Enquiry Category Details';
}	
?>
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

.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #000;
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
    margin: 30px 0;
    margin-top:50px;
}
.outercontainercustomise {
    width:70% !important;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    margin: 30px 0;
    margin-top:50px;
}
/*.content-wrapper{*/
/*    min-height:580px !important;*/
/*}*/
    </style>

<!-- Content Header (Page header) -->
<section class="content-header">
  <h1 style="margin-left:40px;"><?php echo $form_title; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Enquiry Categories</li>
    <li class="active"><?php echo $form_title; ?></li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>enquiry/addEnqCategory.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> 
  </div>
</section>

<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row" style="height:70%; display:flex; justify-content:center; align-items:center;">
  <div class="col-md-12">
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $form_title; ?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main outercontainercustomise">
          <div class="form-group dash-inp-bx">
            <label for="txtCode"><span class="errorStar">*</span> Code :</label>
            <input type="text" name="txtCode" value="<?php echo $code; ?>" id="txtCode" class="form-control" />
          </div>
          <div class="form-group dash-inp-bx">
            <label for="txtTitle"><span class="errorStar">*</span> Title :</label>
            <input type="text" name="txtTitle" value="<?php echo $title; ?>" id="txtTitle" class="form-control" />
          </div>
          <div class="form-group dash-inp-bx">
            <label for="chkStatus"><span class="errorStar">*</span> Status :</label>
            <input type="checkbox" style="width: 25px;" name="chkStatus" id="chkStatus" value="1" <?php echo $status ? 'checked' : ''; ?> />
          </div>
          <div class="dash-inp-bx buttonrightclass" style="display:flex; align-items:center; justify-content:flex-end;">
            <input type="submit" name="submit" class="sub-btn ouis ppp" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->

<script type="text/javascript">
function validateMe(){
	if($("#txtCode").val() == ''){
		alert("Code Required !!!");
		$("#txtCode").focus();
		return false;
	}
	else if($("#txtTitle").val() == ''){
		alert("Title Required !!!");
		$("#txtTitle").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>
<?php include('../footer.php'); ?>

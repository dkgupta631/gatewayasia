<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_complain_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints Report'",$link);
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

$v_date =  "";
$month_id = "";
$xyear = "";
$button_text = $_data['submit'];

if(isset($_GET['c_date'])){
  $v_date = $_GET['c_date'];
}
if(isset($_GET['mid'])){
  $month_id = $_GET['mid'];
}
if(isset($_GET['xyear'])){
  $xyear = $_GET['xyear'];
}
?>

<section class="content-header">
  <h1><?php echo $_data['text_1'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>report/report.php"><?php echo $_data['text_2'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>report/complain_report.php"><?php echo $_data['text_1'];?></a></li>
  </ol>
  
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>report/report.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_3'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
      <div class="form-group">
            <label for="ddlVDate"><?php echo $_data['text_4'];?> :</label>
            <select name="ddlVDate" id="ddlVDate" class="form-control">
              <option value="">--<?php echo $_data['text_4'];?>--</option>
              <?php 
        $result_floor = mysql_query("SELECT * FROM tbl_add_complain order by complain_id ASC",$link);
          while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if(gw_eq($v_date , $row_floor['c_date'])){echo 'selected';}?> value="<?php echo $row_floor['c_date'];?>"><?php echo $row_floor['c_date'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="ddlMonth"><?php echo $_data['text_5'];?> :</label>
            <select name="ddlMonth" id="ddlMonth" class="form-control">
              <option value="">--<?php echo $_data['text_5'];?>--</option>
              <?php 
            $result_month = mysql_query("SELECT * FROM tbl_add_month_setup order by m_id ASC",$link);
          while($row_month = mysql_fetch_array($result_month)){?>
              <option <?php if(gw_eq($month_id , $row_month['m_id'])){echo 'selected';}?> value="<?php echo $row_month['m_id'];?>"><?php echo $row_month['month_name'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="ddlYear"><?php echo $_data['text_6'];?> :</label>
            <select name="ddlYear" id="ddlYear" class="form-control">
              <option value="">--<?php echo $_data['text_6'];?>--</option>
              <?php 
            $result_month = mysql_query("SELECT * FROM tbl_add_year_setup order by y_id ASC",$link);
          while($row_month = mysql_fetch_array($result_month)){?>
              <option <?php if(gw_eq($xyear , $row_month['xyear'])){echo 'selected';}?> value="<?php echo $row_month['y_id'];?>"><?php echo $row_month['xyear'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group fars buttonrightclass">
            <input type="button" onclick="getVisitorsInfo()" value="<?php echo $button_text;?>" class="btn btn-success ouis ppp"/>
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
  function getVisitorsInfo(){
    var v_date = $("#ddlVDate").val();
    var month_id = $("#ddlMonth").val();
    var xyear = $("#ddlYear").val();
    
    if(v_date != '' && month_id != '' && xyear != ''){
      //window.location = "<?php //echo WEB_URL;?>report/mark_info.php?cid=" + class_id + '&eid=' + exam_id + '&sbid=' + subject_id;
      window.open('<?php echo WEB_URL;?>report/complain_info.php?vid=' + v_date + '&mid=' + month_id + '&yid=' + xyear,'_blank');
    }
    else if(v_date != '' && month_id != ''){
      window.open('<?php echo WEB_URL;?>report/complain_info_date_month.php?vid=' + v_date + '&mid=' + month_id,'_blank');
      //alert('Please select all 3 fields');
    }
    else if(v_date != ''){
      window.open('<?php echo WEB_URL;?>report/complain_info_date.php?vid=' + v_date,'_blank');
      //alert('Please select all 3 fields');
    }
    else if(month_id != ''){
      window.open('<?php echo WEB_URL;?>report/complain_info_month.php?mid=' + month_id,'_blank');
      //alert('Please select all 3 fields');
    }
    else if(xyear != ''){
      window.open('<?php echo WEB_URL;?>report/complain_info_year.php?yid=' + xyear,'_blank');
      //alert('Please select all 3 fields');
    }
    else{
      alert('Please select at least one or more fields');
    }
  }
</script>

<?php include('../footer.php'); ?>

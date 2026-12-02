<?php include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);
if($_SESSION['login_type'] != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['list'] == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
?>
<?php

include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_buildingfloor_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['did']) && $_GET['did'] != '' && $_GET['did'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);

    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if($accs_row['delete'] == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  //$sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['did'];
  //mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_floor_id  = ".$_GET['did'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_floor_id = ".$_GET['did'];
  mysql_query($sqlz,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'na'){
  $addinfo = 'block';
  $msg = "You have reached for maximum sub division creation, If need more sub division create please contact us support team!";
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_successfully'];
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
    /*margin: 20px 0;*/
    margin-top:20px;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    /*margin: 30px 0;*/
    margin-bottom:10px;
}
.dt-none button.dt-button{
    background:#cb4d4d ;
}

.dt-none .dataTables_wrapper .dataTables_filter {
    margin:10px 0 !important;
}

.dt-none .dataTables_info{
   color:#222 !important;
}
.dt-none .dataTables_paginate .paginate_button:hover{
  background:unset !important;
  background-color:unset !important;
  
}
.dt-none .dataTables_paginate .paginate_button{
 border:1px solid #ccc !important;
 padding:0 !important;
 margin-right:13px;
}
.dt-none .pagination li a{
background: transparent !important;
 color:#222 !important;
 border-color: #2222226b !important;
}
.bdr-table{
    width:100%;
}
@media screen and (max-width:998px){
    .dt-none .dataTables_wrapper{
    overflow: auto !important;
    overflow-x: auto !important;
}
}
    </style>


<section class="content-header">
  <h1 style="margin-left:30px">Sub Division List<?php //echo $_data['title'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Sub Division Information<?php //echo $_data['add_new_building_information_breadcam'];?></li>
  <li class="active">Sub Division List <?php //echo $_data['title'];?></li>
  </ol>
   <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a>  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>building/add_building_floor.php" data-original-title="Add Sub Division <?php //echo $_data['add_new_building_breadcam'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php //echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50 " >
        <table class="table sakotable table-bordered table-striped dt-responsive " style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th><?php echo $_data['add_new_form_field_text_0'];?></th>
              <th><?php echo $_data['add_new_form_field_text_2'];?></th>
              <th><?php //echo $_data['add_new_form_field_text_1'];?> Sub Division Name</th>
              <th><?php echo $_data['add_new_form_field_text_3'];?></th>
              <th><?php  //echo $_data['add_new_form_field_text_4'];?>Square Meter</th>
              <th><?php echo $_data['add_new_form_field_text_14'];?></th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php
$branchids = $_SESSION['objLogin']['branch_id'];

$usercondition = '';
if ($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3') {
    //$usercondition = " AND tbl_building_floor.branch_id IN (" . $branchids . ")";
}
if ($branchids == 0) {
    $usercondition = '';
}

$idgetcondition = '';
if (isset($_GET['id'])) {
    $idgetcondition = " AND a.building_id='" . $_GET['id'] . "'";
} else {
    $idgetcondition = "";
}

if (isset($_SESSION['developerProperty_code']) && $_SESSION['login_type'] != '5') {
    $stringCode = $_SESSION['developerProperty_code'];
    $parts = explode("_", $stringCode);
    if (count($parts) >= 3) { 
        $idgetcondition = " AND a.building_id='" . $parts[2] . "'";
    }
}

if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids']) && $_SESSION['login_type'] != '5') {
    $building_ids = $_SESSION['building_ids'];
    $idgetcondition = " AND a.building_id IN (" . implode(',', array_unique($building_ids)) . ")";
}

$query = "SELECT a.*, b.name, c.floor_no 
          FROM tbl_building_floor AS a 
          INNER JOIN tbl_add_building_info AS b ON a.building_id = b.bldid 
          INNER JOIN tbl_add_floor AS c ON a.floor_id = c.fid 
          WHERE a.building_floor_id IS NOT NULL" . $usercondition . $idgetcondition;
          //echo $query; die;

$result = mysql_query($query);

if ($role_qu['role_id'] == 15) {
    $userc = " AND a.user_id='$user_id'";
    $result = mysql_query("SELECT a.*, b.name, c.floor_no 
                           FROM tbl_building_floor AS a 
                           INNER JOIN tbl_add_building_info AS b ON a.building_id = b.bldid 
                           INNER JOIN tbl_add_floor AS c ON a.floor_id = c.fid 
                           WHERE a.building_floor_id IS NOT NULL" . $userc . $usercondition . $idgetcondition);
}

while ($row = mysql_fetch_array($result)) {
    $image = WEB_URL . 'img/no_image.jpg';  
    if (file_exists(ROOT_PATH . '/img/upload/' . $row['floor_image']) && $row['floor_image'] != '') {
        $image = WEB_URL . 'img/upload/' . $row['floor_image'];
    }



?>

            <tr>
              <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
              <td>
        <?php echo $row['name']; ?>
        </td>
              <td><?php echo $row['floor_no']; ?></td>
              <td><?php echo $row['price']; ?></td>
              <td><?php echo $row['sqft']; ?></h3>
              <td><a class="" href="<?php echo WEB_URL;?>unit/unitlist.php?id=<?php echo $row['building_floor_id']; ?>"  >View Units</a></td>
              <td><a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>building/viewbuilding_floor.php?id=<?php echo $row['building_floor_id']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> 
        <a class="btn btn-primary" style="background :#5d7fd2 !important;" data-toggle="tooltip" href="<?php echo WEB_URL;?>building/edit_building_floor.php?id=<?php echo $row['building_floor_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
         <a class="btn btn-danger" data-toggle="tooltip" onClick="deletefloor(<?php echo $row['building_floor_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
      </td>
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deletefloor(Id){
    var iAnswer = confirm("Make sure your units also deleted?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/managefloorlist.php?did=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(1500);
      $("#you").hide(1500);
  }, 3000);
});
</script>
<?php include('../footer.php'); ?>
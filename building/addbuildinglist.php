<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
 $session = $_SESSION['objLogin']; 
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complex'",$link);
$can_delete_building = ((int)$_SESSION['login_type'] === 5);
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

  $can_delete_building = isset($accs_row['delete']) && (int)$accs_row['delete'] === 1;
}

 //die( print_r($session));
?>
<?php

include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_building_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && ctype_digit((string)$_GET['id']) && (int)$_GET['id'] > 0){
  if(!$can_delete_building) {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    exit;
  }

  $building_id = (int)$_GET['id'];
  $sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$building_id;
  mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$building_id;
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$building_id;
  mysql_query($sqlz,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'na'){
  $addinfo = 'block';
  $msg = "You have reached for maximum complex creation, If need more complex create please contact us support team!";
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_building_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_building_successfully'];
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
@media screen and (max-width:998px){
    .dt-none .dataTables_wrapper{
    overflow: auto !important;
    overflow-x: auto !important;
}
}
    </style>



<section class="content-header">
  <h1 style="margin-left:20px;"><?php echo $_data['building_list'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_building_information_breadcam'];?></li>
  <li class="active"><?php echo $_data['building_list'];?></li>
  </ol>
  <div class="topbackplusadd"> <?php if(gw_num($_SESSION['login_type'])!=1 && gw_num($_SESSION['objLogin']['subadmin'])==0){ ?>
  
  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>building/addbuilding.php" data-original-title="<?php echo $_data['add_new_building_breadcam'];?>">
      <i class="fa fa-plus"></i></a> 
      <?php }?> 
      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>">
          <i class="fa fa-dashboard"></i></a> 
          </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body  input-main bdr-table dt-none  margin-top-50" >
        <table class="table sakotable table-bordered table-striped " style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th><?php echo $_data['add_new_form_field_text_0'];?></th>
              <th><?php echo $_data['add_new_form_field_text_1'];?></th>
              <th><?php echo "Developer";?></th>
              <th>Property Code</th>
              <th style="min-width:150px;">Secretary Contact</th>
              <th><?php  echo $_data['add_new_form_field_text_5'];?></th>
              <th><?php echo $_data['add_new_form_field_text_14'];?></th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php
$result = '';
if (empty($user_id)) {
    $user_id = 0;
}
$clx_ids = gw_array_map('intval', (array)(isset($_SESSION['building_ids']) ? $_SESSION['building_ids'] : array()));
if (empty($clx_ids)) {
    $clx_ids = extract_building_ids_from_property_codes(extract_property_codes_from_session());
}
$clx_ids = gw_array_values(gw_array_unique(gw_array_filter($clx_ids)));
$developer_property_codes = extract_property_codes_from_session();
$developer_property_code_map = array();
foreach ($developer_property_codes as $developer_property_code) {
    if (preg_match('/^PMS_DEV[0-9]+_([0-9]+)$/', $developer_property_code, $developer_property_match)) {
        $mapped_building_id = (int)$developer_property_match[1];
        if (gw_num($mapped_building_id) > 0 && !isset($developer_property_code_map[$mapped_building_id])) {
            $developer_property_code_map[$mapped_building_id] = $developer_property_code;
        }
    }
}
$developer_filter = '';
if ((int)$_SESSION['login_type'] === 1 && gw_num($user_id) > 0) {
    $developer_filter = " AND dp.developer_id = " . (int)$user_id;
}
$building_select_sql = "SELECT b.*, b.name AS complexname, b.address AS b_address, o.name AS develpername, o.*,
    CONCAT('PMS_DEV', b.ownername, '_', b.bldid) AS fallback_property_code
    FROM tbl_add_building_info AS b 
    LEFT JOIN tbl_add_admin AS o ON o.aid = b.ownername";

if (gw_num($_SESSION['login_type']) != 5 && !empty($clx_ids)) {
    $result = mysql_query($building_select_sql . " WHERE b.bldid IN (" . gw_implode(',', $clx_ids) . ")");
} else {
    $result = mysql_query($building_select_sql);
}

if (gw_num($_SESSION['login_type']) != 1 && gw_num($role_qu['role_id']) == 15 && $user_id) {
    $result = mysql_query($building_select_sql . " WHERE user_id = '$user_id'");
}

while ($row = mysql_fetch_array($result)) {
    $image = WEB_URL . 'img/no_image.jpg';  
    if (file_exists(ROOT_PATH . '/img/upload/' . $row['building_image']) && $row['building_image'] != '') {
        $image = WEB_URL . 'img/upload/' . $row['building_image'];
    }


?>

            <tr>
              <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
              <td>
        <?php echo $row['complexname']; ?>
        </td>
              <td><?php echo $row['develpername']; ?></td>
              <?php $row_building_property_code = isset($developer_property_code_map[(int)$row['bldid']]) ? $developer_property_code_map[(int)$row['bldid']] : $row['fallback_property_code']; ?>
              <td><?php echo gw_htmlspecialchars($row_building_property_code); ?></td>
              <td><?php echo $row['secrataty_mobile']; ?></td>
              <td><?php echo $row['b_address']; ?></h3>
              <td><a class="" href="<?php echo WEB_URL;?>building/managefloorlist.php?id=<?php echo $row['bldid']; ?>" >View Floor</a></td>
              <td>
                  <div style="display:flex;">
                      
                  <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>building/viewbuilding.php?id=<?php echo $row['bldid']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> 
        <a class="btn btn-primary" style="background :#5d7fd2 !important;" data-toggle="tooltip" href="<?php echo WEB_URL;?>building/edit_building.php?id=<?php echo $row['bldid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
         <?php if ($can_delete_building) { ?>
         <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteBuilding(<?php echo $row['bldid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a> <?php }?>
         
               
                      
                  </div>
                   <div id="nurse_view_<?php echo $row['rid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-close"></i></span></button>
                        <h3 class="modal-title"><?php echo $_data['rented_details'];?></h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div><img style="width:200px;height:200px;border-radius:200px;" src="<?php echo $image;  ?>" /></div>
                        <div class="model_title"><?php echo $row['r_name']; ?></div>
                      </div>
                      <div class="modal-body">
                        <h3 style="text-decoration:underline;"><?php echo $_data['details_information'];?></h3>
                        <div class="row">
                          <div class="col-xs-12 jaz"> 

                          <span><b><?php echo $_data['add_new_form_field_text_1'];?> :</b> <?php echo $row['r_name']; ?> <?php echo $row['rm_name']; ?> <?php echo $row['rl_name']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_2'];?> :</b> <?php echo $row['r_email']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_3'];?> :</b> <?php echo $row['r_password']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_4'];?> :</b> <?php echo $row['r_contact']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_5'];?> :</b> <?php echo $row['r_address']; ?></span><br/>
                         
                           <span> <b><?php echo 'Passport No/ ID Number';?> :</b> <?php echo $row['r_nid']; ?></span><br/>
                           <span> <b>Birth Date :</b> <?php echo $row['r_date']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_14'];?> :</b>
                            <?php if($row['r_status'] == '1'){echo $_data['add_new_form_field_text_16'];} else{echo $_data['add_new_form_field_text_17'];}?></span>
                          </div>

<div class="col-xs-12">
 <b>Dependencies Detail:</b></br>
<?php 

$ridd = $row['rid'];
$result3 = mysql_query("SELECT * FROM tbl_add_rent_dependencies where rid=$ridd");
while($row3 = mysql_fetch_array($result3)){
    $name = $row3['d_name']; 
    $email = $row3['d_email'];     
    $contact = $row3['d_contact']; 
    $gender = $row3['d_gender']; 
    $pass = $row3['d_pass']; 
    $visa = $row3['d_visa']; 
    $blood = $row3['d_blood']; 
    $img = $row3['d_img']; 

echo '<b>Name : </b>'.$name.'</br>';
echo '<b>Email : </b>'.$email.'</br>';
echo '<b>Contact : </b>'.$contact.'</br>';
echo '<b>Gender : </b>'.$gender.'</br>';
echo '<b>Passport : </b>'.$pass.'</br>';
echo '<b>Visa : </b>'.$visa.'</br>';
echo '<b>Blood Group : </b>'.$blood.'</br>';
echo '<b>Image : </b>'.$img.'</br></br>';
}
    ?>
                   </div>  

 <div class="col-xs-12">
 <b>Images:</b></br>
<?php 

$ridd = $row['rid'];
$result2 = mysql_query("SELECT * FROM tbl_add_rent_img where rid=$ridd");
while($row2 = mysql_fetch_array($result2)){
         
echo '<img src="../uploads/'.$row2['img_up'].'" style="max-width:100px;">'.'&nbsp;';
}
    ?>
                   </div>  
                         
                        </div>
                      </div>
                    </div>
                    <!-- /.modal-content -->
                  </div>
                </div></td>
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
function deleteBuilding(Id){
    var iAnswer = confirm("Make sure your floor and units also deleted?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/addbuildinglist.php?id=' + Id;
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

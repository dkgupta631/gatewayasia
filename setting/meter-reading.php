<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'",$link);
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

  $lead_source ='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "setting/leadsource.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['txtleadsource'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'",$link);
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
  $sql="INSERT INTO `tbl_lead_source`(`lead_source_name`) VALUES ('$_POST[txtleadsource]')";  
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        $url = WEB_URL . 'setting/leadsource.php?m=add';
        header("Location: $url");
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'",$link);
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
  $sql_update="UPDATE `tbl_lead_source` set lead_source_name = '$_POST[txtleadsource]' where  lead_source_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        $url = WEB_URL . 'setting/leadsource.php?m=up';
        header("Location: $url");
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM tbl_lead_source where lead_source_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $lead_source = $row['lead_source_name'];
      $button_text = "Update";
      $form_url = WEB_URL . "setting/leadsource.php?id=".$_GET['spid'];
      $hval = $row['lead_source_id'];
    }
      
  }
  
?>

<?php 

// if($_GET['edit']){
if(isset($_POST['update'])) { 
$id = $_GET['is_editable'];

$meter_no = $_POST['meter_no'];
// $meter_type = $_POST['meter_type'];
$meter_rate = $_POST['meter_rate'];
$meter_from = $_POST['meter_from'];
$meter_to = $_POST['meter_to'];
$remarks = $_POST['remarks'];
//$contract_no = $_POST['contract_no'];
$billing = $_POST['billing'];
$framework = $_POST['framework'];
if($framework){
    $implode =  gw_implode(",",$framework);
    //echo $implode;
}
$sql = "UPDATE meter_reading SET meter_no='$meter_no', reading_from='$meter_from', reading_to='$meter_to', remarks='$remarks', rate_per_meter='$meter_rate', billing_type='$billing', billing_option='$implode' WHERE id= $id";

$result = mysql_query($sql) or die(mysql_error());

}


if(isset($_POST['submit'])) { 
   // die();
  
          $id = $_GET['edit'];
          //echo $id;
          $query = mysql_query("SELECT * FROM meter_setting WHERE id = '$id'");
          while($row = mysql_fetch_array($query)){
              
              //echo $row['id'];
                $meter_no_get =  $row['meter_no'];
                $meter_type_get = $row['meter_type'];
                
          }

 $meter_type = $_POST['meter_type'];
 // $meter_type;
 //die();
 //$meter_nos = $_POST['meter_number'];
// $complex = $_POST['complex'];
// $division = $_POST['division'];
// $unit = $_POST['unit'];
$meter_from = $_POST['meter_from'];
$meter_rate = $_POST['meter_rate'];
$meter_to = $_POST['meter_to'];
$remarks = $_POST['remarks'];
//$contract_no = $_POST['contract_no'];
$billing = $_POST['billing'];
$framework = $_POST['framework'];

if($framework){
    $implode =  gw_implode(",",$framework);
    //echo $implode;
}



//$status = $_POST['status'];

$sql = "INSERT INTO meter_reading (meter_no,reading_from,reading_to,remarks,rate_per_meter,billing_type,billing_option)
VALUES ('$meter_no_get', '$meter_from','$meter_to','$remarks','$meter_rate','$billing','$implode')";

$result = mysql_query($sql) or die(mysql_error());
//die(json_encode($result));

}


?>
<!-- Content Header (Page header) -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />
  
<section class="content-header">
  <h1>Meter Reading</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Meter Reading</li>
  </ol>
  
  <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
      </div>
      <!--<form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">-->
      <?php if($_GET['edit']){
          $id = $_GET['edit'];
          //echo $id;
          $query = mysql_query("SELECT * FROM meter_setting WHERE id = '$id'");
          while($row = mysql_fetch_array($query)){
              
              //echo $row['id'];
                $meter_no_get =  $row['meter_no'];
                $meter_type_get = $row['meter_type'];
                
                $complex_get = $row['complex'];
                $division_get = $row['sub_divsion'];
                // echo base64_encode($division_get);
                // die();
                $unit_get = $row['unit_number'];
                $status_get = $row['status'];
                
                
              //  $result = mysql_query("Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus,u.availability_status as availability_status from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL".$idgetcondition.$srh_qry.$unit_status_qry. " order by u.uid ASC",$link);
// echo "Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus,u.availability_status as availability_status from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL".$idgetcondition.$srh_qry.$unit_status_qry. " order by u.uid ASC";die();
            //   while($row = mysql_fetch_array($result)){
            //       die(json_encode($row));
            //   }
                
            
          }
     
      }
      
      if($_GET['is_editable']){
           $id = $_GET['is_editable'];
           
           $query = mysql_query("SELECT * FROM meter_reading WHERE id = '$id'");
          while($row = mysql_fetch_array($query)){
              
              //echo $row['id'];
                $meter_no_get =  $row['meter_no'];
                $complex_get = $row['complex'];
                $division_get = $row['sub_divsion'];
                $rate_per_meter = $row['rate_per_meter'];
                $billing_type = $row['billing_type'];
                $billing_option = $row['billing_option'];
                $reading_from = $row['reading_from'];
               // die(json_encode($reading_from));
                $reading_to = $row['reading_to'];
                $remarks = $row['remarks'];
                $contract_no = $row['contract_no'];
            
          }
           
      }
      
      
     
      if($_POST['get']){
        $meter = $_POST['meter_no'];
        
        $query = mysql_query("SELECT * FROM meter_setting WHERE meter_no = '$meter'");
          while($row = mysql_fetch_array($query)){
              
              //echo $row['id'];
                $meter_no =  $row['meter_no'];
                $id =  $row['id'];
                // $meter_type_get = $row['meter_type'];
                // $complex_get = $row['complex'];
                // $division_get = $row['sub_divsion'];
                // // echo base64_encode($division_get);
                // // die();
                // $unit_get = $row['unit_number'];
                // $status_get = $row['status'];
                
            
          }
        
        
        if(empty($meter_no)){
           echo "<script> alert('Meter number not found please enter correctlt..!! '); window.location='meter-reading.php'; </script>" ;
        }else{
        
        echo "<script>   
        window.location='meter-reading.php?edit=$id'
        </script>";
        //exit;
        }
      }
      
      ?>
      
      <div class="box-body outercontainercustomise">
       <?php
        
        if(!$_GET['is_editable']){
        if($_GET['edit']){
          
         echo '<div class="form-group">
            <label for="txtleadsource">  Meter no:</label>
            <input readonly type="text" name="meter_no" value="'.$meter_no_get.'"  class="form-control" />
            </div
         ';
          
        }else{
            echo'
            
             <form method="post" action="">
             
            <div class="form-group">
            <label for="txtleadsource"> Enter Meter no:</label>
            <input type="text" name="meter_no"  class="form-control" required/>
          </div><input type="submit" name="get" class="btn btn-primary ouis ppp" value="Search"/>
          </form>
          ';
        }
        }
        
        
       
        
         
      
        
        ?>
      
      
      
      
      
      <?php if($_GET['edit']) {
          echo '<div class="box-body outercontainercustomise">';
      } 
      ?>
      
      <form method="post" action="">
        
   
             
          <!--<div class="form-group">-->
          <!--  <label for="txtleadsource">Select Meter Number:</label>-->
          <!-- <select class="form-control" name="meterno" required>-->
          <!--      <option value="">Select </option>-->
          <!--      php-->
               
          <!--     $query = "SELECT id, meter_no FROM meter_setting";-->
          <!--     $eun = mysql_query($query);-->
          <!--     while($row = mysql_fetch_array($eun)){-->
          <!--         ?>-->
               
          <!--    <option onclick="getData(<?php echo $row['id']; ?>  )" value="<?php echo $row['meter_no']; ?>" <?php if($_GET['is_editable']){  if(gw_eq($meter_no_get , $row['meter_no'])) echo 'selected';   } ?>   <?php if($_GET['edit']){  if(gw_eq($meter_no_get , $row['meter_no'])) echo 'selected';   } ?>><?php echo $row['meter_no']; ?></option>-->
          <!--     php } ?>-->
          <!--  </select>-->
          <!--</div>-->
          
          <!--<div class="form-group">-->
          <!--  <label for="txtleadsource">Unit Type:</label>-->
          <!-- <select class="form-control" name="unit_type">-->
          <!--    <option value="auto">Auto</option>-->
          <!--     <option value="manual">Manual</option>-->
          <!--  </select>-->
          <!--</div>-->
       
       
       <?php if($_GET['is_editable']){
       
       echo '<div class="form-group">
            <label for="txtleadsource"> Meter no :</label>
            <input type="text" name="meter_no"  value="'.$meter_no_get.'" class="form-control" />
          </div>';
       
       if($_GET['data']){
       $id = $_GET['data'];
       $query = mysql_query("SELECT * FROM meter_setting WHERE id = '$id'");
          while($row = mysql_fetch_array($query)){
              
              //echo $row['id'];
                $meter_no_get =  $row['meter_no'];
                $meter_type_get = $row['meter_type'];
                
                $complex_get = $row['complex'];
                $division_get = $row['sub_divsion'];
                // echo base64_encode($division_get);
                // die();
                $unit_get = $row['unit_number'];
                $status_get = $row['status'];
          }
       
         echo'<div class="form-group">
            <label for="txtleadsource"> Meter Type :</label>
            <input readonly type="text" name="meter_type"  value="'.$meter_type_get.'" class="form-control" />
          </div>
          
          <div class="form-group">
            <label for="txtleadsource"> Complex :</label>
            <input readonly type="text" name="meter_type"  value="'.$complex_get.'" class="form-control" />
          </div>
          
          <div class="form-group">
            <label for="txtleadsource"> Sub divison :</label>
            <input readonly type="text" name="meter_type"  value="'.$division_get.'" class="form-control" />
          </div>
          
          <div class="form-group">
            <label for="txtleadsource"> Unit no :</label>
            <input readonly type="text" name="meter_type"  value="'.$unit_get.'" class="form-control" />
          </div>
          
          
          ';
       }
       }?>
    
    <?php if($_GET['edit']){
        
        
        echo'<div class="form-group">
            <label for="txtleadsource"> Meter Type :</label>
            <input readonly type="text" name="meter_type"  value="'.$meter_type_get.'" class="form-control" />
          </div>
          
          <div class="form-group">
            <label for="txtleadsource"> Complex :</label>
            <input readonly type="text" name="meter_type"  value="'.$complex_get.'" class="form-control" />
          </div>
          
          <div class="form-group">
            <label for="txtleadsource"> Sub divison :</label>
            <input readonly type="text" name="meter_type"  value="'.$division_get.'" class="form-control" />
          </div>
          
          <div class="form-group">
            <label for="txtleadsource"> Unit no :</label>
            <input readonly type="text" name="meter_type"  value="'.$unit_get.'" class="form-control" />
          </div>
          
          
          ';
        }
          ?>
         
          
          <div class="form-group">
            <label for="txtleadsource">Billing Type:</label>
           <select id="billing" class="form-control" name="billing" required>
               
      <option value="">Select Billing</option>    
      
      <option  <?php if($_GET['type']) if($_GET['type'] == 'daily') echo 'selected'; ?> <?php if($_GET['is_editable'])  if($billing_type == 'daily')  echo 'selected'; ?>value="daily">Daily</option>
      <option  <?php if($_GET['type']) if($_GET['type'] == 'weekly') echo 'selected'; ?> <?php if($_GET['is_editable'])  if($billing_type == 'weekly')  echo 'selected'; ?> value="weekly">Weekly</option>
      <option  <?php if($_GET['type']) if($_GET['type'] == 'monthly') echo 'selected'; ?> <?php if($_GET['is_editable'])  if($billing_type == 'monthly')  echo 'selected'; ?>  value="monthly">Monthly</option>
      
      
      <!--<option onclick="types('daily')" <?php if($_GET['type']) if($_GET['type'] == 'daily') echo 'selected'; ?> value="daily">Daily</option>-->
      <!--<option onclick="types('weekly')" <?php if($_GET['type']) if($_GET['type'] == 'weekly') echo 'selected'; ?> value="weekly">Weekly</option>-->
      <!--<option onclick="types('monthly')"  <?php if($_GET['type']) if($_GET['type'] == 'monthly') echo 'selected'; ?> value="monthly">Monthly</option>-->
      </select>
          </div>
    
    
    <?php if($_GET['type'] == 'weekly' OR $_GET['type'] == 'monthly'){ ?>
     <div class="form-group">
     <label> Billing Option</label>
     <select id="framework" name="framework[]" multiple class="form-control" >
      
    <?php    
    
    if($_GET['type'] == 'weekly'){
    
    ?>
    <option value="monday" <?php if($_GET['is_editable']) $str = ",$billing_option"; if (preg_match("/\,monday\b/i", $str, $match)) echo 'selected';    ?> > Monday </option>
    <option value="tueday" <?php if($_GET['is_editable']) $str = ",$billing_option"; if (preg_match("/\,tueday\b/i", $str, $match)) echo 'selected';    ?>>Tuesday </option>
    <option value="wednesday" <?php if($_GET['is_editable']) $str = ",$billing_option"; if (preg_match("/\,wednesday\b/i", $str, $match)) echo 'selected';    ?> >Wednesday </option>
    <option value="thursday" <?php if($_GET['is_editable']) $str = ",$billing_option"; if (preg_match("/\,thursday\b/i", $str, $match)) echo 'selected';    ?>>Thursday </option>
    <option value="friday" <?php if($_GET['is_editable']) $str = ",$billing_option"; if (preg_match("/\,friday\b/i", $str, $match)) echo 'selected';    ?>>Firday </option>
    <option value="saturday" <?php if($_GET['is_editable']) $str = ",$billing_option"; if (preg_match("/\,saturday\b/i", $str, $match)) echo 'selected';    ?>>Saturday </option>
    <option value="sunday" <?php if($_GET['is_editable']) $str = ",$billing_option"; if (preg_match("/\,sunday\b/i", $str, $match)) echo 'selected';    ?>>Sunday </option>
    <?php
        
    }else if($_GET['type'] == 'monthly'){
    
   for ($x = 1; gw_num($x) <= 30; $x++) {
       ?>
   <option value="<?php echo $x ; ?>"  <?php if($_GET['is_editable']) $str = ",$billing_option"; if (preg_match("/\,$x\b/i", $str, $match)) echo 'selected';    ?>  ><?php echo $x ; ?></option>
   <?php
   } 
        
    }
    
    
    
    
    ?>
      
    </select>
    </div>
          <?php
          
    }
    
    ?>
          
          <div class="form-group">
            <label for="txtleadsource"> Meter Start Reading Value :</label>
            <input type="text" name="meter_from"  value="<?php if($_GET['is_editable']){  echo $reading_from;   } ?>" class="form-control" required/>
          </div>
          
          
          
          
          <div class="form-group">
            <label for="txtleadsource"> Rate Per Meter in $ :</label>
            <input type="number" name="meter_rate"  value="<?php if($_GET['is_editable']){  echo $rate_per_meter;   } ?>" class="form-control" required/>
          </div>
          
          
          
          
          
          
         
          
           <div class="form-group">
            <label for="txtleadsource"> Meter End Reading:</label>
            <input type="text" name="meter_to"  value="<?php if($_GET['is_editable']){  echo $reading_to;   } ?>" class="form-control" required/>
          </div>
          
          <div class="form-group">
            <label for="txtleadsource"> Remarks : </label>
            <input type="text" name="remarks"  value="<?php if($_GET['is_editable']){  echo $remarks;   } ?>" class="form-control" required/>
          </div>
          
          
          
          
          
          <div class="form-group fars buttonrightclass">
              
              <?php  if($_GET['is_editable']){
                  echo ' <input type="submit" name="update" class="btn btn-primary ouis ppp" value="Update"/>
                 <a onclick="back()" class="btn btn-primary" style="height: 33; margin-top: 15;;"> Back </a> '; 
              }
               ?>
             <?php if($_GET['edit']){
                 echo ' <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="Create"/>
                 <a onclick="back()" class="btn btn-primary" style="height: 33; margin-top: 15;;"> Back </a> ';
                 
                  //<a onclick="back()" class="btn btn-primary" style="height: 33; margin-top: 15;;"> Back </a> 
             }
             ?>
            
      &nbsp;
            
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'",$link);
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
    $sqlx= "DELETE FROM `meter_reading` WHERE id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Successfully";
}
?>      
       <!--Main content -->
      <section class="content">
       <!--Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
            <?php echo "Deleted information Sucessfully"?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
            </div>
             
             
             
             
             
            <div class="box-body ">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>Sl no</th>
                    <th>Meter No</th>
                    <th>Meter Reading From</th>
                    <th>Meter Reading To</th>
                    
                     <th>Remarks</th>
                      <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        //$sql = "SELECT id, firstname, lastname FROM MyGuests";
        $result = mysql_query("SELECT * FROM meter_reading");
        //die(json_encode($result));
        while($row = mysql_fetch_array($result)){
        
        $meter = $row['meter_no'];
        $query = mysql_query("SELECT * FROM meter_setting WHERE meter_no = '$meter'");
        while($rows = mysql_fetch_array($query)){
             $id = $rows['id'];
        }
        
        
        
        ?>
                  <tr>
                     <td><?php echo $row['id'] ?></td>
                     <td><?php echo $row['meter_no'] ?></td>
                     <td><?php echo $row['reading_from'] ?></td>
                     <td><?php echo $row['reading_to'] ?></td>
                     <td><?php echo $row['remarks'] ?></td>
                     <!--<td><?php echo $row['billing_type'] ?></td>-->
                     <td> 
                     <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/meter-reading.php?data=<?php echo $id; ?>&is_editable=<?php echo $row['id']; ?>&type=<?php echo $row['billing_type'] ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                     <a class="btn btn-danger" data-toggle="tooltip" onclick="deteleMeter(<?php echo $row['id']; ?>);" href="javascript:void(0);" data-original-title="Delete"><i class="fa fa-trash-o"></i></a></td>
                     </tr>
                                     
                              
  <?php } mysql_close($link); ?>
                </tbody>
              </table>
                                     
                                     
                              </div>
                              
                              
                              
                              
                              
                              
                              
                              
                            </div>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                      </div></td>
                  </tr>
                 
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



<script>
$(document).ready(function(){
  
$('#daily').click(function() {
   alert( "Handler for .click() called." );
   $("#options").show();
   //document.getElementById('daily').innerHTML += '<option value="sds">sdasd</option><option value="sds">sdasd</option><option value="sds">sdasd</option>';
   //$("#options").prepend('<option value="sds">sdasd</option>');
  //$("#options").show();
});
 
  $('#weekly').click(function() {
   //alert( "Handler for .click() called." );
   $("#options").hide();
  $("#options1").show();
});
   

$('#billing').change(function(){
    //alert(this.value)
    
    var type = this.value;
    //alert(type,'id')
  
    if(type == 'daily'){
          window.location = '<?php echo WEB_URL;?>setting/meter-reading.php?edit=<?php echo $_GET['edit'] ?>&is_editable=<?php echo $_GET['is_editable'] ?>&type=' + type;
    }
    
    if(type == 'weekly'){
       window.location = '<?php echo WEB_URL;?>setting/meter-reading.php?edit=<?php echo $_GET['edit'] ?>&is_editable=<?php echo $_GET['is_editable'] ?>&type=' + type;
    }
    
    if(type == 'monthly'){
       window.location = '<?php echo WEB_URL;?>setting/meter-reading.php?edit=<?php echo $_GET['edit'] ?>&is_editable=<?php echo $_GET['is_editable'] ?>&type=' + type;
    }
    
});
    
    
 $('#framework').multiselect({
  nonSelectedText: 'Select Data',
  enableFiltering: true,
  enableCaseInsensitiveFiltering: true,
  buttonWidth:'483px'
 });
 
 $('#framework_form').on('submit', function(event){
  event.preventDefault();
  var form_data = $(this).serialize();
  $.ajax({
   url:"insert.php",
   method:"POST",
   data:form_data,
   success:function(data)
   {
    $('#framework option:selected').each(function(){
     $(this).prop('selected', false);
    });
    $('#framework').multiselect('refresh');
    alert(data);
   }
  });
 });
 
 
 
 
});
</script>



<script type="text/javascript">


function types(id){
    var type = id;
    //alert(type,'id')
  
    if(type == 'daily'){
          window.location = '<?php echo WEB_URL;?>setting/meter-reading.php?edit=<?php echo $_GET['edit'] ?>&is_editable=<?php echo $_GET['is_editable'] ?>&type=' + type;
    }
    
    if(type == 'weekly'){
       window.location = '<?php echo WEB_URL;?>setting/meter-reading.php?edit=<?php echo $_GET['edit'] ?>&is_editable=<?php echo $_GET['is_editable'] ?>&type=' + type;
    }
    
    if(type == 'monthly'){
       window.location = '<?php echo WEB_URL;?>setting/meter-reading.php?edit=<?php echo $_GET['edit'] ?>&is_editable=<?php echo $_GET['is_editable'] ?>&type=' + type;
    }
    
    
    
}


function getData(id){
    //alert(id);
    window.location = '<?php echo WEB_URL;?>setting/meter-reading.php?edit=' + id;
}

function back(){
    //alert('spotedf');
    window.location = '<?php echo WEB_URL;?>setting/meter-reading.php'; 
}

  function deteleMeter(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/meter-reading.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>

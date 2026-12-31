<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

  $lead_type ='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "setting/lead_type_setup.php";

  $hval = 0;
  $leadtypeid='';
  $target='';
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['emptarget'])){
    if($_POST['hdnSpid'] == '0'){
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Management'",$link);
      if(gw_num($_SESSION['login_type']) != 5) {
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
     
  $sql="INSERT INTO `tbl_employee_target`(`employee_id`,`target`,`fromdate`,`todate`,`empleadtype`) VALUES ('$_POST[txtempid]','$_POST[emptarget]','$_POST[fdate]','$_POST[tdate]','$_POST[empl_lead_types]')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'employee/add_employee_target.php?m=add&id='.$_POST['txtempid']);
    }else{
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Management'",$link);
      if(gw_num($_SESSION['login_type']) != 5) {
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

  $empid=$_POST['txtempid'];
  $sql_update="UPDATE `tbl_employee_target` set employee_id = '$_POST[txtempid]',target = '$_POST[emptarget]',fromdate = '$_POST[fdate]',todate = '$_POST[tdate]',empleadtype = '$_POST[empl_lead_types]' where emp_target_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'employee/add_employee_target.php?m=up&id='.$empid);
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM tbl_employee_target where emp_target_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $target = $row['target'];
      $from = $row['fromdate'];
      $to = $row['todate'];
        $leadtypeid=$row['empleadtype'];
      $button_text = "Update";
      $form_url = WEB_URL . "employee/add_employee_target.php?id=".$_GET['spid'];
      $hval = $row['emp_target_id'];
    }
      
  }
  
  $empresult = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e left join tbl_add_member_type mt on mt.member_id = e.e_designation where e.eid= '" . (int)$_GET['id'] . "'",$link);
  $emprow = mysql_fetch_array($empresult);
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Employee Target</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Employee Target</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>employee/employeelist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a>
    <a class="btn btn-primary" onclick="generatepdfnow();">
        Export
      </a>
  </div>
</section>
<!-- Main content -->
<section class="content">
 
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12" id="downloaddivpdf">

      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
      </div>
  <div class="box box-info">
      <div class="box-header">
      </div>
      
   
    
        <div class="box-body">
          <div class="form-group">
            <label>
              Employee Name :
            </label>
            <label>
              <?php echo $emprow['e_name']; ?>
            </label>
          </div>
          <!-- <div class="form-group">
            <label>
              Employee Designation :
            </label>
            <label>
               <?php //echo $emprow['member_type']; ?>
            </label>
          </div> -->
          <div class="form-group">
            <label>
              Employee Contact No :
            </label> 
            <label>
              <?php echo $emprow['e_contact']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Date of Joining :
            </label>
            <label>
              <?php echo $emprow['e_date']; ?>
            </label>
          </div>
          
          <div class="form-group">
            <label>
               Email :
            </label>
            <label>
              <?php echo $emprow['e_email']; ?>
            </label>
          </div>
          
          
         

          </div>
                  
                
                <!-- /.box-body -->
              </div>
      <form action="" method="post" >
          
           <div class="box-header">
        <h3 class="box-title"> Employee new Target </h3>
      </div>
      
      
        
        <div class="box box-info">
      <div class="box-body">
         <div class="">

      
         
         <div class="form-group">
          <label>
            From Date
          </label >
          <span id="">
        <input class="form-control" type="date" name="fdate" id="fdate" value="<?php echo $from;   ?>">
        </span>
         </div>
         <div class="form-group">
          <label>
            To Date
          </label >
          <span id="">
          <input class="form-control" type="date" name="tdate" id="tdate" value="<?php echo $to;   ?>">
        </span>
        
         </div>
         <div class="form-group">
          <label>
           Target
          </label >
          <span id="">
          <input class="form-control" type="text" name="emptarget" id="emptarget" value="<?php echo $target;   ?>">
        </span>
        
         </div>
         &nbsp;
         <div class="form-group">
          <label>
           Lead Type
          </label >
          <span id="">
            <?php //if($_SESSION['login_type']!='3'){ 
             // $leadtypeid=$row['history_type'];
  $leadtype = mysql_query("SELECT tbl_lead_type.* FROM tbl_lead_type ORDER BY tbl_lead_type.lead_type_id DESC"); 
  ?>
         <select name="empl_lead_types" id="empl_lead_types" class="form-control">
              
                <option value="">
                           -- Select Lead type --
                          </option>
                       <?php while($lead = mysql_fetch_array($leadtype)){ ?>
    <option value="<?php echo $lead['lead_type_id']; ?>"<?php if(gw_eq($lead['lead_type_id'],$leadtypeid)){echo "selected=selected";} ?>>
                            <?php echo $lead['lead_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </span>
        
         </div>
         <div class="form-group buttonrightclass">
          <label>
           
          </label >
          <span id="">
            <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="Save"/>
         
        </span>
        
         </div>
        
         </div>

        
        <br>
    
    </div>
     <input type="hidden" name="txtempid" id="txtempid" value="<?php echo $_GET['id'];  ?>">
      <input type="hidden" name="hdnSpid" id="hdnSpid" value="<?php echo $hval;  ?>">
  </form>
      <!-- /.box-body -->
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
    $sqlx= "DELETE FROM `tbl_employee_target` WHERE emp_target_id = ".$_GET['delid'];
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
      <!-- Main content -->
      <section class="content">
      <!-- Full Width boxes (Stat box) -->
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
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>Lead Type</th>
                    <th>Employee Target</th>
                    <th>Date from</th>
                    <th>Date to</th>
                     <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        $result = mysql_query("SELECT * FROM tbl_employee_target et inner join tbl_lead_type lt on lt.lead_type_id=et.empleadtype where et.employee_id= '" . (int)$_GET['id'] . "' order by et.emp_target_id Desc ",$link);
        while($row = mysql_fetch_array($result)){?>
                  <tr>
          <td><?php echo $row['lead_name']; ?></td>
          <td><?php echo $row['target']; ?></td>
           <td><?php echo $row['fromdate']; ?></td>
            <td><?php echo $row['todate']; ?></td>
                    <td> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>employee/add_employee_target.php?spid=<?php echo $row['emp_target_id']; ?>&id=<?php echo $_GET['id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onclick="deletetargetType(<?php echo $row['emp_target_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                      <div id="employee_view_<?php echo $row['emp_target_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header orange_header">
                              <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle
"></i></span></button>
                              <h3 class="modal-title"><?php echo $_data['text_8'];?></h3>
                            </div>
                            <div class="modal-body model_view" align="center">&nbsp;
                              <div><!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $station_logo;  ?>" />--></div>
                              <div class="model_title"><?php //echo $row['station_name']; ?></div>
                            </div>
                            <div class="modal-body">
                              <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                              <div class="row">
                                <div class="col-xs-12 jaz">
                                    
                                    <table class="table tablcss">
    <tbody>
       
     <tr><td>
         
                                     <b>Lead Type :</b></td>
                                     <td><?php echo $row['lead_name']; ?> </td> </tr>
                                     
                              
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
</section>
<!-- /.row -->
<script type="text/javascript">
  function deletetargetType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>employee/add_employee_target.php?delid=' + Id;
  }
  }


  function generatepdfnow() {
  
const doc = new jsPDF();
doc.addHTML( document.getElementById("downloaddivpdf"),function() {
    doc.save('html.pdf');
});
}
  </script>

<?php include('../footer.php'); ?>

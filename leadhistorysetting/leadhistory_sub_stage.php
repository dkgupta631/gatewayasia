<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
$role_qu = mysql_fetch_array($role_query);

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Sub Types'",$link);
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


  $cods ='';
  $names='';
  $orders  ='';
  $maincatid='';
  $objtype  ='';
  $types ='';
  $selecttype ='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "leadhistorysetting/leadhistory_sub_stage.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['submitmainstage'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Sub Types'",$link);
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

  $sql="INSERT INTO `tbl_sub_category_lead_history`(`his_main_cat_id`,`his_sub_name`,`his_sub_code`,`order`,input_select_flag,select_type) VALUES ('$_POST[txtrmainstageid]','$_POST[txtnames]','$_POST[txtcode]','$_POST[txtorders]','$_POST[txtrfieldtype]','$_POST[txtobjection]')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo( WEB_URL . 'leadhistorysetting/leadhistory_sub_stage.php?m=add');
    }
else{
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Sub Types'",$link);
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

  $sql_update="UPDATE `tbl_sub_category_lead_history` set his_main_cat_id = '$_POST[txtrmainstageid]',his_sub_name = '$_POST[txtnames]',his_sub_code = '$_POST[txtcode]',`order` = '$_POST[txtorders]',input_select_flag = '$_POST[txtrfieldtype]',select_type = '$_POST[txtobjection]' where his_sub_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      //mysql_close($link);

    redirectTo( WEB_URL . 'leadhistorysetting/leadhistory_sub_stage.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
      //echo $sql_update;
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT tbl_sub_category_lead_history.*,tbl_main_category_lead_history.* FROM tbl_sub_category_lead_history LEFT JOIN tbl_main_category_lead_history ON tbl_main_category_lead_history.his_cat_id=tbl_sub_category_lead_history.his_main_cat_id where his_sub_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $maincatid=$row['his_main_cat_id'];
      $objtype =$row['select_type'];
      $cods =$row['his_sub_name'];
      $names=$row['his_sub_code'];
      $button_text = $_data['update_button_text'];
      $orders  =  $row['order'];
      $types=$row['type'];
      $selecttype  =  $row['input_select_flag'];
      $form_url = WEB_URL . "leadhistorysetting/leadhistory_sub_stage.php?id=".$_GET['spid'];
      $hval = $row['his_sub_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Sub Stage Settings</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">Sub Stage Setting</li>
  </ol>
  
  <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_sub_stage.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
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
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50 " >
            
            <div class="row">
                <div class="col-lg-4">
                    <div class="table-form-inp">
          <label for="txtFSqft">Type</label>
            <select class="form-control" name="txtstagetype" id="txtstagetype" required="" >
              <option value="">
                --SELECT--
              </option>
              <option value="rental" <?php if($types=='rental'){ echo 'selected'; } ?> >
                Rental
              </option>
              <option value="deal" <?php if($types=='deal'){ echo 'selected'; } ?>>
                Deal
              </option>
            </select>
          </div>
                </div>
                <div class="col-lg-4">
                     <div class="table-form-inp">
          <label for="txtFSqft">Main Stage</label>
           <select class="form-control" name="txtrmainstageid" id="txtrmainstageid" required="" >
               
                           <option value="">
                           -- Select Main Stage --
                          </option>
                       <?php

                       if($maincatid!=""){
                       $employees = mysql_query("SELECT tbl_main_category_lead_history.* FROM tbl_main_category_lead_history WHERE type='".$types."' ORDER BY tbl_main_category_lead_history.his_cat_id ASC");
                        while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['his_cat_id']; ?>" <?php if(gw_eq($emp['his_cat_id'],$maincatid)){echo 'selected';} ?>>
                            <?php echo $emp['his_cat_code'].'-'.$emp['his_cat_name'].'('.$emp['type'].')'; ?>
                          </option>
                        <?php } } ?>
        </select>
        </div>
                </div>
                <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="txtcode">Code :</label>
            <input type="text" name="txtcode" value="<?php echo $cods;?>" id="txtcode" class="form-control" />
          </div>
                </div>
            </div>
            <div class="row" style="margin-top:15px">
                <div class="col-lg-4">
                      
          <div class="table-form-inp">
            <label for="txtnames">Name :</label>
            <input type="text" name="txtnames" value="<?php echo $names;?>" id="txtnames" class="form-control" />
          </div>
                </div>
                <div class="col-lg-4">
                    
          <div class="table-form-inp">
            <label for="txtnames">Order :</label>
            <input type="text" name="txtorders" value="<?php echo $orders;?>" id="txtorders" class="form-control" required />
          </div>

                </div>
                <div class="col-lg-4">
                    
           <div class="table-form-inp" >
          <label for="txtFSqft">Field Type</label>
           <select class="form-control" name="txtrfieldtype" id="txtrfieldtype" required="" >


               
                           <option value="">
                           -- Select field Type --
                          </option>
                          <option value="2" <?php if($selecttype =='2'){ echo 'selected'; } ?>>
                            No Text Field
                          </option>
                          <option value="0" <?php if($selecttype =='0'){ echo 'selected'; } ?>>
                            Text Field
                          </option>
                          
                          <option value="1" <?php if($selecttype =='1'){ echo 'selected'; } ?>>
                            Select Field
                          </option>
                      
        </select>
        </div>

        <?php  if($maincatid==""){ $stylecl ='style="display:none"'; }
        else if($selecttype=='1'){
            $stylecl="";
        } else{
            $stylecl ='style="display:none"';
        }
        ?>
         <div class="table-form-inp showparamhide" <?= $stylecl  ?>>
          <label for="txtFSqft">Select parameter</label>
           <select class="form-control" name="txtobjection" id="txtobjection"  >
               
                           <option value="">
                           -- Select Parameter --
                          </option>
                          <option value="objection" <?php if($objtype =='objection'){ echo 'selected'; } ?>>
                            Objection
                          </option>
                          <option value="requirement" <?php if($objtype =='requirement'){ echo 'selected'; } ?>>
                            Requirement
                          </option>
                          
                          <option value="customerpurpose" <?php if($objtype =='customerpurpose'){ echo 'selected'; } ?>>
                            Customer Purpose
                          </option>
                          <option value="locations" <?php if($objtype =='locations'){ echo 'selected'; } ?>>
                            Locations
                          </option>
                      
        </select>
        </div>
                </div>
            </div>



         
      

           
          
      
        




          <div class="flex-end fars buttonrightclass">
              <?php if(gw_num($role_qu['role_id']) == 15){
              ?>
            <input disabled type="submit" name="submitmainstage" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
            <?php }else{ ?>
             <input type="submit" name="submitmainstage" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
             <?php } ?>
      &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_sub_stage.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Sub Types'",$link);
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


    $sqlx= "DELETE FROM `tbl_sub_category_lead_history` WHERE his_sub_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['text_5'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['text_6'];
}
?>      
      <!-- Main content -->
      <section class="content" style="padding:0;">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
            <?php echo $_data['text_7'];?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">

              <div class="row classforfilterserach" style="display:flex; justify-content:flex-start;">
            
             <div class="col-xs-2" style="margin-bottom:1%;">
               <select name="txttypinge" id="txttypinge" class="form-control">
                          
                          <option value="">
                            --SELECT TYPE--
                          </option>
                          <option value="rental">
                            Rental
                          </option>
                          <option value="deal">
                            Deal
                          </option>
                         </select>
            </div>
           
            <!--  <div class="col-xs-2" style="margin-bottom:1%;">
                <button id="searchleed">Search</button>
              </div> -->
        </div>

              <table class="table classfortablesubstage table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Type</th>
                    <th>Main Stage</th>
                    <th>Stage code</th>
                    <th>Stage Name</th>
                     <th>Order</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        $result = mysql_query("SELECT tbl_sub_category_lead_history.*,tbl_main_category_lead_history.* FROM tbl_sub_category_lead_history LEFT JOIN  tbl_main_category_lead_history ON tbl_main_category_lead_history.his_cat_id =tbl_sub_category_lead_history.his_main_cat_id order by tbl_sub_category_lead_history.order ASC",$link);
        while($row = mysql_fetch_array($result)){?>
                  <tr>
          <td><?php echo $row['type']; ?></td>
          <td><?php echo $row['his_cat_code'].'-'.$row['his_cat_name']; ?></td>
          <td><?php echo $row['his_sub_code']; ?></td>
          <td><?php echo $row['his_sub_name']; ?></td>
          <td><?php echo $row['order']; ?></td>
          
             <?php if(gw_num($role_qu['role_id']) == 15){
              ?>
                    <td> <a disabled class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>leadhistorysetting/leadhistory_sub_stage.php?spid=<?php echo $row['his_sub_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                    <!--<a disabled class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['his_sub_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>-->
                      </td>
                      <?php }else{ ?>
                      <td> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>leadhistorysetting/leadhistory_sub_stage.php?spid=<?php echo $row['his_sub_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['his_sub_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>-->
                      </td>
                      <?php } ?>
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
</div>
<!-- /.row -->
<script type="text/javascript">
  function deleteMemberType(Id){
    var iAnswer = confirm("Are you sure you want to delete this Member Type ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>leadhistorysetting/leadhistory_sub_stage.php?delid=' + Id;
  }
  }


   $('body').on('change', '#txtstagetype', function(event){


            
            
           var valuemaintype = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/getmainstageswithtype.php"; ?>',
          
          data: {valuemaintype:valuemaintype},
          success: function(data){
            
           $('#txtrmainstageid').html(data);
           
           
          },
         
        });




        });

   $('body').on('change', '#txtrfieldtype', function(event){

    if($(this).val()=='1'){
      $('.showparamhide').show();

    }else{
      $('.showparamhide').hide();
    }

   });


  </script>

<?php include('../footer.php'); ?>

<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
	$name ='';
	$email = '';
	$password = '';
	$branch_id = '';
	$bname = '';
  
	$button_text = "Save Information";
	$form_url = WEB_URL . "users/users.php";
  
	$hval = 0;
	if(isset($_POST['submit'])){
		if($_POST['hdnSpid'] == '0'){		
		  

		//$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
			$sql="INSERT INTO `tbl_other_users`(`other_user_name`,`other_user_email`,`other_user_password`,`other_user_type`,`other_user_added_date`,`other_user_status`) VALUES ('$_POST[txtAdminName]','$_POST[txtAdminEmail]','$_POST[txtAdminPassword]','$_POST[txtusertype]','".gw_date('Y-m-d')."','$_POST[txtuserstatus]')";	
      
			mysql_query($sql, $link);
			mysql_close($link);
		    $url = WEB_URL . 'users/users.php?m=add';
		    header("Location: $url");
		}
		else{		
        
	//	$branch = implode(',',$_POST['ddlBranch']);
       // '".$image_url."'
			$sql_update="UPDATE `tbl_other_users` set other_user_name = '".$_POST['txtAdminName']."',other_user_email = '".$_POST['txtAdminEmail']."',other_user_password = '".$_POST['txtAdminPassword']."',other_user_type = '".$_POST['txtusertype']."',other_user_status = '".$_POST['txtuserstatus']."' where other_user_id= '" . (int)$_POST['hdnSpid'] . "'";	
			mysql_query($sql_update, $link);
			mysql_close($link);
		    $url = WEB_URL . 'users/users.php?m=up';
		    header("Location: $url");
			/*echo "<script>alert('Update Successfully');</script>";*/
		}
	}
	
	if(isset($_GET['spid']) && $_GET['spid'] != ''){
		$result = mysql_query("SELECT * from tbl_other_users a where a.other_user_id= '" . (int)$_GET['spid'] . "'",$link);
		
		if($row = mysql_fetch_array($result)){
		 	$name = $row['other_user_name'];
			$email = $row['other_user_email'];
			$password = $row['other_user_password'];
      $usertype=$row['other_user_type'];
      $userstatus=$row['other_user_status'];

			//$exbranch = explode(',',$row['bid']);
			
			
			
			//$bname = $row['branch_name'];
			$button_text = "Update Information";
			$form_url = WEB_URL . "users/users.php?id=".$_GET['spid'];
			$hval = $row['other_user_id'];
		}
			
	}
  
//for image upload

?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1> User Setup </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>users/users.php">Users</a></li>
    <li class="active">Users Setup</li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>users/users.php" data-original-title="Back"><i class="fa fa-reply"></i></a> 
  </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Users Setup Form</h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="txtAdminName">Name :</label>
            <input type="text" name="txtAdminName" id="txtAdminName" value="<?php echo $name; ?>" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtAdminEmail">Email :</label>
            <input type="text" name="txtAdminEmail" id="txtAdminEmail" value="<?php echo $email; ?>" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtAdminPassword">Password :</label>
            <input type="password" name="txtAdminPassword" value="<?php echo $password; ?>" id="txtAdminPassword" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtcontact">User Type</label>
            <select class="form-control" name="txtusertype" required="">
                <option value="">Select</option>
                <option value="6" <?php if($usertype=='6'){ echo 'selected'; } ?>>Property Manager</option>
                <option value="7" <?php if($usertype=='7'){ echo 'selected'; } ?>>Sales</option>
                <option value="8" <?php if($usertype=='8'){ echo 'selected'; } ?>>Marketing</option>
                <option value="9" <?php if($usertype=='9'){ echo 'selected'; } ?>>Accounting</option>
                <option value="10" <?php if($usertype=='10'){ echo 'selected'; } ?>>Security</option>
            </select>
          </div>
           <div class="form-group">
            <label for="txtcontact">Status :</label>
            <select class="form-control" name="txtuserstatus" required="">
              <option value="active" <?php if($userstatus=='active'){ echo 'selected'; } ?>>
                Active
              </option>
              <option value="inactive" <?php if($userstatus=='inactive'){ echo 'selected'; } ?>>
                Inactive
              </option>
            </select>
           
          </div>
		
        <!--  <div class="form-group">
            <label for="ddlBranch">Branch :</label>
			<select class="form-control" multiple="multiple" data-placeholder="Select Branch" name="ddlBranch[]" id="ddlBranch">
            				<option value='' >---Select a Branch---</option>
							<?php 
							//$selected = array('one', 'two');

							//$result_page = mysql_query("SELECT * FROM tblbranch order by branch_name ASC" );
					//	while($row1 = mysql_fetch_array($result_page)){
						
							///  $isSelected = in_array($row1['branch_id'],$exbranch) ? "selected='selected'" : "";
   // echo "<option {$isSelected} ///value='{$row1['branch_id']}'>{$row1['branch_name']}</option>";
						//	 } ?>
        				</select>
          
          </div>-->
         
          <div class="form-group buttonrightclass">
            <input type="submit" name="submit" class="btn btn-primary  ouis ppp" value="<?php echo $button_text; ?>"/>
            &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>users/users.php';" name="btnReset" id="btnReset" value="Reset" class="btn btn-primary ggis ouis ppp"/>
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
	//	$sqlx= "DELETE FROM `tbl_add_admin` WHERE aid = ".$_GET['delid'];
	//	mysql_query($sqlx,$link); 
	//	$delinfo = 'block';

//   $sqlx= "DELETE t1,t2,t3,t4
// FROM tbl_add_admin t1
// INNER JOIN tbl_add_building_info t2 ON t1.aid = t2.ownername
// INNER JOIN tbl_building_floor t3 ON t2.bldid = t3.building_id
// INNER JOIN tbl_add_unit t4 ON t3.building_floor_id = t4.building_floor_id
// WHERE t1.aid=".$_GET['delid'];

    $sqlx= "DELETE 
FROM tbl_other_users 
WHERE other_user_id=".$_GET['delid'];

    mysql_query($sqlx,$link); 
    $delinfo = 'block';

	}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
	$addinfo = 'block';
	$msg = "Added User Information Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
	$addinfo = 'block';
	$msg = "Updated User Information Successfully";
}
?>
      <!-- Main content -->
      <section class="content">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted User Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">User List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
				$result = mysql_query("SELECT * from tbl_other_users a  order by a.other_user_id DESC",$link);
				while($row = mysql_fetch_array($result)){
					$phpdate = gw_strtotime( $row['other_user_added_date'] );
                 	$date = gw_date( 'd/m/Y H:i:s', $phpdate ); 
					$vbranch = gw_explode(',',$row['branch_id']);
					// $row['branch_name'];
					?>
                  <tr>
                    <td><?php echo $row['other_user_name']; ?></td>
                    <td><?php echo $row['other_user_email']; ?></td>
                    <td> 
                      <?php if($row['other_user_type']=='6'){
                                echo 'Property Manager';
                      }else if($row['other_user_type']=='7'){
                                echo 'Sales';
                      }else if($row['other_user_type']=='8'){
                                echo 'Marketing';
                      }else if($row['other_user_type']=='9'){
                                echo 'Accounting';
                      }else if($row['other_user_type']=='10'){
                                echo 'Security';
                      }


                       ?>


                        </td>
                    <td><?php echo $row['other_user_status']; ?></td>
                    <td> 
					<a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>users/users.php?spid=<?php echo $row['other_user_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
					 <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteAdmin(<?php echo $row['other_user_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>

            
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
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
  function deleteAdmin(Id){
  	var iAnswer = confirm("Are you sure you want to delete this Developer it will affect all related entities ?");
	if(iAnswer){
		window.location = '<?php echo WEB_URL;?>users/users.php?delid=' + Id;
	}
  }
  </script>
<?php include('../footer.php'); ?>

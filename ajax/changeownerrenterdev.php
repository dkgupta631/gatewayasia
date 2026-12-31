<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
if($_POST['customertype']!=NULL){
		if($_POST['customertype']=='5'){
			$users = mysql_query("SELECT tbl_add_admin.aid AS customerid,tbl_add_admin.name AS customername FROM tbl_add_admin",$link);

		}elseif($_POST['customertype']=='4'){
			$users = mysql_query("SELECT tbl_add_rent.rid AS customerid,tbl_add_rent.r_full_name AS customername FROM tbl_add_rent",$link);
		}elseif($_POST['customertype']=='2'){
			$users = mysql_query("SELECT tbl_add_owner.ownid AS customerid,tbl_add_owner.o_name AS customername FROM tbl_add_owner",$link);
		} ?>

		<option value="">Select</option>
		<?php while($row=mysql_fetch_object($users))
		{ ?>
		  <option value="<?php echo $row->customerid;?>"><?php echo $row->customername;?></option>
		<?php }

}else{ ?>
		<option value="">Select</option>
<?php }

?>

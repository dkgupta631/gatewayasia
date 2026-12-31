<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
if($_POST['buildid']!=null){
			$allbuild = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info WHERE tbl_add_building_info.bldid = '".$_POST['buildid']."'",$link);

			$row=mysql_fetch_object($allbuild);
			if($row->ownername!='0'){
				$developer = mysql_query("SELECT tbl_add_admin.* FROM tbl_add_admin WHERE tbl_add_admin.aid = '".$row->ownername."'",$link);
				$rowdev=mysql_fetch_object($developer);
				?>
				 <div class="col-lg-4 col-xs-7">
				 	<div class="headdev">
				 		<input type="radio" data-usertype="1" value="<?php echo $rowdev->aid; ?>" name="m_bill_user_id">
				 		Developer
				 	</div>
				 	<div class="detaildev">
				 		<?php echo $rowdev->name; ?>
				 	</div>
				 	<div class="detaildev">
				 		<?php echo $rowdev->email; ?>
				 	</div>
				 	<div class="detaildev">
				 		<?php echo $rowdev->contactno; ?>
				 	</div>
				 </div>
			<?php
				}else{

				}

			if($row->current_owner_id!='0'){
				$owner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid = '".$row->current_owner_id."'",$link);
					
				$rowow=mysql_fetch_object($owner); ?>
					<div class="col-lg-4 col-xs-7">
				 	<div class="headdev">
				 		<input type="radio" data-usertype="2" name="m_bill_user_id" value="<?php echo $rowow->ownid; ?>">
				 		Owner
				 	</div>
				 	<div class="detaildev">
				 		<?php echo $rowow->o_name; ?>
				 	</div>
				 	<div class="detaildev">
				 		<?php echo $rowow->o_email; ?>
				 	</div>
				 	<div class="detaildev">
				 		<?php echo $rowow->o_contact; ?>
				 	</div>
				 </div>
			<?php

			}else{

			}



}



?>

<?php require_once __DIR__ . '/../php_compat.php'; 


include("../config.php");

?>
  <select  name="txtbuilding" id="txtbuilding"  class="form-control" required="required">
     <option value="">--<?php echo 'Building Name';?>--</option>
					 <?php 
					 
				  	$ors = mysql_query("SELECT * FROM tbl_add_building_info where ownername='".$_GET['ownerid']."'",$link);
					while($orows = mysql_fetch_array($ors)){?>
            <option value="<?php echo $orows['bldid'];?>"><?php echo $orows['name'];?></option>
            <?php }//mysql_close($link); ?>
					
					</select >
							

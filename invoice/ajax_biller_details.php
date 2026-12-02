<?php
	session_start();
	include("../config.php");

	$data = '';
	if(isset($_POST['biller']) && $_POST['biller']) {
		$result = mysql_query("SELECT * from biller_profiles where biller_profile_id = '" . (int) $_POST['biller']. "'",$link);
		$rows = mysql_fetch_array($result);
		if($rows){
			$data = '<div class="col-md-6">
                <div class="gj_inv_dev_infs">
                    <p class="gj_inv_dev_data">Name : '.$rows['company_name'].'</p>
                    <p class="gj_inv_dev_data">Address : '.$rows['address'].'</p>
                    <p class="gj_inv_dev_data">Street : '.$rows['street'].'</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="gj_inv_dev_infs gj_inv_dev_logo">
                    <img src="'.WEB_URL.'img/upload/'.$rows['logo'].'" class="gj_inv_dev_logo_img" height="100" width="100">
                </div>
            </div>';
		}
	}

	echo $data;
?>

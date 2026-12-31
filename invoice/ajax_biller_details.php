<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	require_once(__DIR__ . '/biller_document_fields.php');

	$data = '';
	if(isset($_POST['biller']) && $_POST['biller']) {
		$result = mysql_query("SELECT * from biller_profiles where biller_profile_id = '" . (int) $_POST['biller']. "'",$link);
		$rows = mysql_fetch_array($result);
		if($rows){
			$logo_url = gateway_biller_document_logo($rows['logo']);
			$logo_html = $logo_url !== '' ? '<img src="'.gw_htmlspecialchars($logo_url, ENT_QUOTES, 'UTF-8').'" class="gj_inv_dev_logo_img" height="100" width="100">' : '';
			$data = '<div class="col-md-6">
                <div class="gj_inv_dev_infs">
                    <p class="gj_inv_dev_data">Name : '.$rows['company_name'].'</p>
                    <p class="gj_inv_dev_data">Address : '.$rows['address'].'</p>
                    <p class="gj_inv_dev_data">Street : '.$rows['street'].'</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="gj_inv_dev_infs gj_inv_dev_logo">
                    '.$logo_html.'
                </div>
            </div>';
		}
	}

	echo $data;
?>

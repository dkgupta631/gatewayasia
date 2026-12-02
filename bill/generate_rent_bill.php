<?php

include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_bill.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
} ?>


<section class="content witoutheight">
	<h5>
		Bill Details
	</h5>
	<div class="col-lg-6 col-xs-6">
		<div class="col-lg-3 col-xs-6">
			Complex:
		</div>
		<div class="col-lg-3 col-xs-6">
		</div>
	</div>
	<div class="col-lg-6 col-xs-6">
		<div class="col-lg-3 col-xs-6">
			Contract No
		</div>
		<div class="col-lg-3 col-xs-6">
		</div>
	</div>
</section>





  
<?php include('../footer.php'); ?>

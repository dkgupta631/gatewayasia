<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$r_name = '';
$rm_name = '';
$rl_name = '';
$r_email = '';
$r_contact = '';
$r_address = '';
$r_nid = '';
$r_emp ='';
$r_ecn ='';
$r_ee ='';
$r_visa = '';
$r_notes = '';
$r_dependence = '';
$r_file_name = '';
$r_reference = '';
$r_floor_no = 0;
$r_unit_no = 0;
$r_advance = '';
$r_rent_pm = '';
$r_date = '';
$r_password = '';
$r_status = '0';
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "agency/agency.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$agent_desc = '';
$doc_type = '';
$att_doc = '';

if(isset($_POST['txtcmp'])){
	// $image_url = uploadImage();

	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Agency'",$link);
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

		$sql = "INSERT INTO tbl_add_agency(floor_no,email,contact,address,branch_id,agent_desc,complex_id) values('$_POST[txtcmp]','$_POST[txtemail]','$_POST[txtcontact]','$_POST[txtaddress]','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[agent_desc]','$_POST[complex]')";

		//		print_r($sql);
		//mysql_query($sql,$link);
		//update unit status
		

		if(mysql_query($sql,$link)){
			$last_id = mysql_insert_id();  

			$doc_all_item=gw_count($_POST['doc_type']);
			$dcs_type=$_POST['doc_type'];
			$dcs_att=$_FILES["att_doc"];
			$dcs_att_e=$_POST['att_doc_exist'];

			for($i=0;gw_rel($i, '<', $doc_all_item);$i++) {
				if($_POST['doc_type'][$i]!='') { 
					$newfilename='';    
					if((!empty($_FILES["att_doc"])) && (gw_num($_FILES['att_doc']['error'][$i]) == 0)) {
				      $filename = basename($_FILES['att_doc']['name'][$i]);
				      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
				        $temp = gw_explode(".",$_FILES["att_doc"]["name"][$i]);
				        $newfilename = NewGuid() . '.' .gw_end($temp);
				        move_uploaded_file($_FILES["att_doc"]["tmp_name"][$i], ROOT_PATH . '/img/upload/' . $newfilename);
				    }

                    $item_sql = "INSERT INTO `agent_docs`(agent_id,doc_type,att_doc) VALUES ('".$last_id."','$dcs_type[$i]','$newfilename')";
                    // echo $item_sql;die();
            
                    $result_itm_qry=mysql_query($item_sql,$link); 
                }  
			}
			
			//update unit status
			////////////////////////

	 			/*foreach($_POST['rep_name'] as $key => $tmp_name ){
		         $repname = $_POST['rep_name'];
		         $reptel = $_POST['rep_quantity'];
		         $repadd = $_POST['rep_amount'];
		         $repemail = $_POST['rep_email'];
		         $query_highlights = "INSERT INTO tbl_add_agency_reps (email,d_name,d_tel,d_rep,d_email) VALUES ('$_POST[txtemail]','$repname[$key]','$reptel[$key]','$repadd[$key]','$repemail[$key]')";
		         	mysql_query($query_highlights,$link);

	   				$sql_u= "UPDATE tbl_add_agency_reps INNER JOIN tbl_add_agency
					    ON tbl_add_agency_reps.email = tbl_add_agency.email
					SET tbl_add_agency_reps.rid = tbl_add_agency.fid";
					 
			        mysql_query($sql_u,$link);
						//  print_r($query_highlights);exit;
	       		}*/

			mysql_close($link);
            redirectTo(WEB_URL . 'agency/aglist.php?m=add');
			//	$url = WEB_URL . 'agency/aglist.php?m=add';
			//	header("Location: $url");

		} else {
			//print_r($sql);
			die(mysql_error());
		}
		////////////////////////
		
	} else{
		// print_r($_FILES["att_doc"]);die();
	    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Agency'",$link);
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

		if($image_url == ''){
            $image_url = $_POST['att_doc_exist'];
        }

		$sqlag= "DELETE FROM `tbl_add_agency_reps` WHERE rid = ".$_GET['id'];

		mysql_query($sqlag,$link); 
  
  		/*if(mysql_query($sql,$link)){
			//update unit status
			////////////////////////

 			foreach($_POST['rep_name'] as $key => $tmp_name ){
		         $repname = $_POST['rep_name'];
		         $reptel = $_POST['rep_quantity'];
		         $repadd = $_POST['rep_amount'];
		         $repemail = $_POST['rep_email'];
		         $query_highlights = "INSERT INTO tbl_add_agency_reps (email,d_name,d_tel,d_rep,d_email) VALUES ('$_POST[txtemail]','$repname[$key]','$reptel[$key]','$repadd[$key]','$repemail[$key]')";
		         mysql_query($query_highlights,$link);

				   $sql_u= "UPDATE tbl_add_agency_reps INNER JOIN tbl_add_agency
				    ON tbl_add_agency_reps.email = tbl_add_agency.email
				SET tbl_add_agency_reps.rid = tbl_add_agency.fid";
		 
		        mysql_query($sql_u,$link);
		       //  print_r($query_highlights);exit;
       		}


		}*/
		
		$sql = "UPDATE `tbl_add_agency` SET `floor_no`='".$_POST['txtcmp']."',`email`='".$_POST['txtemail']."',`complex_id`='".$_POST['complex']."',`contact`='".$_POST['txtcontact']."',`address`='".$_POST['txtaddress']."',`agent_desc`='".$_POST['agent_desc']."' WHERE fid='".$_GET['id']."'";

	

		if(mysql_query($sql,$link)){
			$last_id = $_GET['id'];  

			$doc_all_item=gw_count($_POST['doc_type']);
			$dcs_type=$_POST['doc_type'];
			$dcs_att=$_FILES["att_doc"];
			$dcs_att_e=$_POST['att_doc_exist'];

			if(gw_num($doc_all_item) != 0) {
				$sqlag_dc= "DELETE FROM `agent_docs` WHERE agent_id = ".$_GET['id'];

				mysql_query($sqlag_dc,$link);
			}

			for($i=0;gw_rel($i, '<', $doc_all_item);$i++) {
				if($_POST['doc_type'][$i]!='') { 
					$newfilename='';    
					if((!empty($_FILES["att_doc"])) && (gw_num($_FILES['att_doc']['error'][$i]) == 0)) {
				      $filename = basename($_FILES['att_doc']['name'][$i]);
				      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
				        $temp = gw_explode(".",$_FILES["att_doc"]["name"][$i]);
				        $newfilename = NewGuid() . '.' .gw_end($temp);
				        move_uploaded_file($_FILES["att_doc"]["tmp_name"][$i], ROOT_PATH . '/img/upload/' . $newfilename);
				    } else {
				    	$newfilename = $dcs_att_e[$i];
				    }

                    $item_sql = "INSERT INTO `agent_docs`(agent_id,doc_type,att_doc) VALUES ('".$last_id."','$dcs_type[$i]','$newfilename')";
                    // echo $item_sql;die();
            
                    $result_itm_qry=mysql_query($item_sql,$link); 
                }  
			}

			//update unit status
            redirectTo(WEB_URL . 'agency/aglist.php?m=up');

		} else {
			//print_r($sql);
			die(mysql_error());
		}
		
	}

	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_agency where fid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$r_name = $row['floor_no'];
		$r_email = $row['email'];
		$r_contact = $row['contact'];
		$r_address = $row['address'];
		$hdnid = $_GET['id'];
		$title = $_data['update_rent'];
		$r_emp1 = $row['ar_nm1'];
		$r_emp2 = $row['ar_t1'];
		$r_emp3 = $row['ar_e1'];
		$r_emp4 = $row['ar_nm2'];
		$r_emp5 = $row['ar_t2'];
		$r_emp6 = $row['ar_e2'];
		$r_emp7 = $row['ar_nm3'];
		$r_emp8 = $row['ar_t3'];
		$r_emp9 = $row['ar_e3'];
		$complex = $row['complex_id'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_renter_successfully'];
		$form_url = WEB_URL . "agency/agency.php?id=".$_GET['id'];
		$agent_desc = $row['agent_desc'];
		$doc_type = $row['doc_type'];
		$att_doc = $row['att_doc'];
	}
	
	//mysql_close($link);

}

//for image upload
function uploadImage(){
    if((!empty($_FILES["att_doc"])) && (gw_num($_FILES['att_doc']['error']) == 0)) {
      $filename = basename($_FILES['att_doc']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        $temp = gw_explode(".",$_FILES["att_doc"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["att_doc"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        return $newfilename;
      /*if(($ext == "jpg" && $_FILES["att_doc"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["att_doc"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["att_doc"]["type"] == 'image/gif')){   
      } else{
        return '';
      }*/
    }
    return '';
}

function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}	
?>
<!-- Content Header (Page header) -->
<style>
      .tble-cstm tr th{
    background-color: rgb(62 97 140)  !important;
    color: #fff !important;
    border: 1px solid #a5a5a5;
    font-size:16px !important;
    /*min-width:200px;*/
    
  }
  .td-inp{
      height:40px !important;
  }
  .td-inp::file-selector-button {
 
  padding: 0.5em !important;
  border-radius: 1px !important;
  border:0 !important;
  height: 40px !important;
  background-color: #3e618c !important;
  color: #fff !important;
}
.action-btns{
    gap:8px
}
.action-btns  input[type="button"]{
    height: 34px !important;
    padding: 2px 10px;
}
</style>
<section class="content-header">
  <h1><?php echo 'Agent';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo 'Agent';?></li>
    <li class="active"><?php echo 'Add New Agent';?></li>
  </ol>
    <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>agency/aglist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
  
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Agent Entry Form';?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" >
            
            <div class="row">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtcmp">Company Name <span class="errorStar">*</span></label>
            <input type="text" name="txtcmp" value="<?php echo $r_name;?>" id="txtcmp" class="form-control" required="required" />
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="txtREmail"><?php echo $_data['add_new_form_field_text_2'];?> <span class="errorStar">*</span></label>
            <input type="text" name="txtemail" value="<?php echo $r_email;?>" id="txtREmail" class="form-control" required="required" />
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="txtRContact"><?php echo $_data['add_new_form_field_text_4'];?> <span class="errorStar">*</span></label>
            <input type="text" name="txtcontact" value="<?php echo $r_contact;?>" id="txtRContact" class="form-control" required="required" />
          </div>
                </div>
                <div class="col-lg-3">
                <div class="table-form-inp">
                    <label for="complex">Select Building/Complex:</label>
                    <select name="complex" id="complex" class="form-control">
                        <option value="">--Select--</option>
                        <?php
                        if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids'])) {
                            $building_ids = $_SESSION['building_ids'];

                            $result_complex = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                                           WHERE b.bldid IN (" . gw_implode(',', gw_array_unique($building_ids)) . ") 
                                                           ORDER BY b.bldid ASC", $link);

                            while ($row_complex = mysql_fetch_array($result_complex)) { ?>
                                <option value="<?php echo $row_complex['bldid']; ?>" <?php if (gw_eq($complex , $row_complex['bldid'])) { echo 'selected'; } ?>>
                                    <?php echo $row_complex['name']; ?>
                                </option>
                            <?php } 
                        } else {
                            echo "<option value=''>No buildings available</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
                
            </div>
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtRAddress"><?php echo $_data['add_new_form_field_text_5'];?> <span class="errorStar">*</span></label>
            <textarea name="txtaddress" id="txtRAddress" class="form-control"><?php echo $r_address;?></textarea>
		</div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
                <label for="agent_desc">Description <span class="errorStar">*</span></label>
                <textarea name="agent_desc" id="agent_desc" class="form-control"><?php echo $agent_desc;?></textarea>
            </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="chkRStaus"><?php echo 'Status';?> :</label>
            &nbsp;&nbsp;
            <br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <label style="margin:0; color:#ccc;"><?php if($r_status == '1'){echo 'Active';} else{echo 'Click to Inactive';}?></label>
      	</div>
                </div>
                
            </div>
            
            <div class="row">
                
                <div class="col-lg-12">
                    	<?php $d_types = array('Passport','Visa','ID','Others','Overseas Address Proof','Photo'); ?>

		<!-- <div class="form-group">
            <label for="doc_type"><span class="errorStar">*</span>Document Type :</label>
            
            <select name="doc_type" id="doc_type" class="form-control">
                <option value=""> Select Type</option>
                <?php foreach($d_types as $dc_type) { ?>
                    <option value="<?php echo $dc_type ?>" <?php if(gw_eq($doc_type,$dc_type)){echo 'selected';}?> > <?php echo $dc_type; ?> </option>
                <?php } ?>
            </select> 
		</div> -->

		<!-- <div class="form-group">
            <label for="agent_desc"><span class="errorStar">*</span>Attach Document :</label>

            <?php if($att_doc) { 
                // $image = WEB_URL . 'img/no_image.jpg';  
                $image = '';  
                if(file_exists(ROOT_PATH . '/img/upload/' . $att_doc) && $att_doc != ''){
                    $image = WEB_URL . 'img/upload/' . $att_doc;
                }
                ?>
                <a href="<?php echo $image; ?>" target="_blank">View Document</a>

                <embed src="<?php echo $image; ?>"></embed>

                <input type="hidden" name="att_doc_exist" value="<?php echo $att_doc; ?>" id="att_doc_exist">
            <?php } ?>

            <input type="file" name="att_doc" id="att_doc" value="" class="form-control">
		</div> -->

		<div class="form-group gj_agy_docs table-form-inp" style="margin-top:15px;">
			<label for="txtEMP">Agent Documents :</label>                      
			<table id="dataTable" class="table  table-bordered tble-cstm dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
			<tbody>
			    <tr>
			    	<th>Document Type :</th>
			    	<th>Attach Document :</th>
					<th>Action</th>
				</tr>

				<?php 
				if($hdnid && gw_num($hdnid) != 0) {  
					$resulting = mysql_query("SELECT * FROM agent_docs WHERE agent_id='$hdnid'",$link);
                    $count =0;
	  				while ($rowcheck = mysql_fetch_array($resulting)) {
                        $count++;
                        ?>
					  	<tr>
						    <td>
						    	<select name="doc_type[]" id="doc_type" class="form-control td-inp">
					                <option value=""> Select Type</option>
					                <?php foreach($d_types as $dc_type) { ?>
					                    <option value="<?php echo $dc_type ?>" <?php if(gw_eq($rowcheck['doc_type'],$dc_type)){echo 'selected';}?> > <?php echo $dc_type; ?> </option>
					                <?php } ?>
					            </select>
						    </td>

						    <td class="img-wdht">
						    	<?php if($rowcheck['att_doc']) { 
					                // $image = WEB_URL . 'img/no_image.jpg';  
					                $image = '';  
					                if(file_exists(ROOT_PATH . '/img/upload/' . $rowcheck['att_doc']) && $rowcheck['att_doc'] != ''){
					                    $image = WEB_URL . 'img/upload/' . $rowcheck['att_doc'];
					                }
					                ?>
					                <a href="<?php echo $image; ?>" target="_blank">View Document</a>

					                <embed src="<?php echo $image; ?>"></embed>

					                <input type="hidden" name="att_doc_exist[]" value="<?php echo $rowcheck['att_doc']; ?>" class="att_doc_exist">
					            <?php } ?>

				            	<input type="file" name="att_doc[]" class="att_doc form-control  td-inp" value="" style="padding:0 !important;">
						    </td>
						    <td>
						      <div class="action-btns">
						          	<input type='button' class='gj_add_new_doc  btn-primary' value='Add new item'>
					    		<input type='button' class='gj_del_doc  btn-danger' value='Delete item'>
						      </div>
						    </td>
					  	</tr>
				  	<?php
                      }
                    if(gw_num($count)==0){
                        { ?>
                            <tr>
                                <td>
                                    <select name="doc_type[]" id="doc_type" class="form-control td-inp">
                                        <option value=""> Select Type</option>
                                        <?php foreach($d_types as $dc_type) { ?>
                                            <option value="<?php echo $dc_type ?>"> <?php echo $dc_type; ?> </option>
                                        <?php } ?>
                                    </select>
                                </td>

                                <td><input type="file" name="att_doc[]" class="att_doc form-control td-inp" value="" style="padding:0 !important;"></td>
                                <td>
                                    <button type='button' class='gj_add_new_doc btn btn-primary'>Add new item</button>
                                    <button type='button' class='gj_del_doc btn btn-danger'>Delete item</button>
                                </td>
                            </tr>
                        <?php }
                    }
                      ?>
			  	<?php } else { ?>
			  		<tr>
					    <td>
					    	<select name="doc_type[]" id="doc_type" class="form-control td-inp" >
				                <option value=""> Select Type</option>
				                <?php foreach($d_types as $dc_type) { ?>
				                    <option value="<?php echo $dc_type ?>"> <?php echo $dc_type; ?> </option>
				                <?php } ?>
				            </select>
					    </td>

					    <td><input type="file" name="att_doc[]" class="att_doc form-control td-inp" value="" style="padding:0 !important;"></td>
					    <td>
					    	<div style="width:100%; display:flex; gap:10px;">
					    	    <button type='button' class='gj_add_new_doc  btn-primary'>Add new item</button>
					    	<button type='button' class='gj_del_doc  btn-danger'>Delete item</button>
					    	</div>
					    </td>
				  	</tr>
			  	<?php } ?>
			  </tbody>
			</table>
		</div>
                </div>
            </div>
            
          

         
         
      	
      	

            
         
   		



	

 
           	<!-- <div class="form-group yyy">
            	<label for="txtEMP"><?php echo 'Add Reps +/-';?> :</label>                      
				<table id="dataTable" class="table lls">
				<tbody>
				    <tr><td>Rep 1: Name :</td><td> 
				Tel :</td><td>Add Rep :</td><td>Email :</td></tr>
				  <tr>
				    <td><input type='text' id="quantity" name="rep_name[]" multiple="" required=""></td>
				    <td><input type='text' id="quantity" name="rep_quantity[]" multiple="" required=""></td>
				    <td><input type='text' id="re_amount" name="rep_amount[]" multiple="" required=""></td>
				    <td><input type='text' id="re_amount" name="rep_email[]" multiple="" required=""></td>
				    <td><input type='button' class='add_new2' value='Add new item'></td>
				  </tr>
				  </tbody>
				</table>
			</div> -->


          <div class="form-group buttonrightclass">
            <input type="submit" name="submit" class="table-form-save-btn  ouis" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
        <input type="hidden" value="<?php echo $r_floor_no; ?>" name="hdnFloor"/>
        <input type="hidden" value="<?php echo $r_unit_no; ?>" name="hdnUnit"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<?php 

if(isset($_POST['rep_name'])){
  
        

}


?>

<script>
$('body').on('click', '.gj_add_new_doc', function(event){
   var row = $(this).closest('tr').clone();
   row.find('input').val('');
   row.find('select').val('');
   $(this).closest('tr').after(row);
});

$('body').on('click', '.gj_del_doc', function(event){
   if ($('.gj_del_doc').length > 1){
   		var row = $(this).closest('tr').remove();
	} else {
  		// alert('maximum limit is 10');
	}
});

$('.add_new2').click(function(){
   var row = $(this).closest('tr').clone();
   row.find('input').val('');
   if ($('.add_new2').length<10){
	   $(this).closest('tr').after(row);
	   $('input[type="button"]', row).removeClass('add_new').addClass('RemoveRow').val('Remove item');
	} else {
  		alert('maximum limit is 10');
	}
});

$('table').on('click', '.RemoveRow', function(){
  $(this).closest('tr').remove();
});
  </script>

<!-- /.row -->
<!--

<script type="text/javascript">
function validateMe(){
	if($("#txtcmp").val() == ''){
		alert("Company Name Required !!!");
		$("#txtcmp").focus();
		return false;
	}
	else if($("#txtREmail").val() == ''){
		alert("Email Required !!!");
		$("#txtREmail").focus();
		return false;
	}
	else if($("#txtPassword").val() == ''){
		alert("Password Required !!!");
		$("#txtPassword").focus();
		return false;
	}
	else if($("#txtRContact").val() == ''){
		alert("Contact Number Required !!!");
		$("#txtRContact").focus();
		return false;
	}
	else if($("#txtRAddress").val() == ''){
		alert("Address Required !!!");
		$("#txtRAddress").focus();
		return false;
	}
	else if($("#txtRentedNID").val() == ''){
		alert("Passport No/ ID Number !!!");
		$("#txtRentedNID").focus();
		return false;
	}
	else if($("#ddlFloorNo").val() == ''){
		alert("Agency Required !!!");
		$("#ddlFloorNo").focus();
		return false;
	}
	else if($("#txtRentPerMonth").val() == ''){
		alert("Rent Per Month Required !!!");
		$("#txtRentPerMonth").focus();
		return false;
	}
	else if($("#txtRDate").val() == ''){
		alert("Birth Date Required !!!");
		$("#txtRDate").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>

-->
<?php include('../footer.php'); ?>

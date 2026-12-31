<?php require_once __DIR__ . '/../../php_compat.php'; require_once __DIR__ . '/../../utility/gateway_site_keys.php'; ?><?php
require "../header.php";
include_once get_lang_path('lang_add_building_info.php');

$user_id = $_SESSION['user_id'];
$created_user_type = $_SESSION['login_type'];
$created_user = $user_id;


$success = "none";
$name = '';
$address = '';
$security_guard_mobile = '';
$secrataty_mobile = '';
$moderator_mobile = '';
$building_make_year = '';
$building_image = '';
$b_name = '';
$b_address = '';
$b_phone = '';
$branch_id = '';
$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$id = "";
$hdnid = "0";
$image_building = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$rowx_unit = array();


if (isset($_POST['txtBName'])) {
    $t_comp = 0;
    $ssca = 0;

    $tot_clx_qry = mysql_query("SELECT count(*) as total FROM tbl_add_building_info WHERE created_user=" . $created_user . " AND created_user_type=" . $created_user_type, $link);
    $row_tot_clx = mysql_fetch_assoc($tot_clx_qry);
    $t_comp = $row_tot_clx['total'];

    //$sqlx = "DELETE FROM `tbl_add_building_info`";
    //mysql_query($sqlx,$link);
    $image_url = uploadImage();
    $bookstatus = "";
    $booktype = $_POST['txtbookingtype'];
    if ($booktype == "rent") {
        $bookstatus = "available_for_rent";
    } else if ($booktype == "sale") {
        $bookstatus = "available_for_sale";
    } else if ($booktype == "both") {
        $bookstatus = "available_for_both";
    }

    if (isset($_POST['txtlandtype']) && $_POST['txtlandtype']) {
    } else {
        $_POST['txtlandtype'] = 0;
    }

    if (isset($_POST['txtdeveloper']) && $_POST['txtdeveloper']) {
    } else {
        $_POST['txtdeveloper'] = 0;
    }

    if (isset($_POST['txtusaleprice']) && $_POST['txtusaleprice']) {
    } else {
        $_POST['txtusaleprice'] = 0;
    }

    if (isset($_POST['txturentprice']) && $_POST['txturentprice']) {
    } else {
        $_POST['txturentprice'] = 0;
    }

    if (isset($_POST['txtmaxsaleprice']) && $_POST['txtmaxsaleprice']) {
    } else {
        $_POST['txtmaxsaleprice'] = 0;
    }

    if (isset($_POST['txtmaxrentprice']) && $_POST['txtmaxrentprice']) {
    } else {
        $_POST['txtmaxrentprice'] = 0;
    }

    $sql = "INSERT INTO tbl_add_building_info(user_id,name,address,landmark, security_guard_mobile, secrataty_mobile,moderator_mobile,building_make_year,building_image,branch_id,added_date,city,state,country,pincode,secretaryname,moderatorname,specification,totalsqft,totalfloor,totalunits,ownername,building_price,building_sale_price,building_availability,buildin_subcat_id,plot_land_type_id,plot_direction,building_booking_type,youtubelink,unitsaleprice,unitrentprice,unitsale_max,unitrent_max,location_latitude,location_longitude,created_user_type,created_user) values('$user_id','$_POST[txtBName]','$_POST[txtBAddress]','$_POST[txtBlandmark]','$_POST[txtBSecurityGuardMobile]','$_POST[txtBSecrataryMobile]','$_POST[txtBModeratorMobile]','$_POST[txtBMakeYear]','$image_url','0','" . gw_date("Y-m-d") . "','$_POST[txtBCity]','$_POST[txtBState]','$_POST[txtBCountry]','$_POST[txtBPincode]','$_POST[txtBSecretaryName]','$_POST[txtBModeratorName]','$_POST[txtBSpecification]','$_POST[txtBTotalsqft]','$_POST[txtBTotalfloor]','$_POST[txtBTotalunits]','$_POST[txtdeveloper]','$_POST[txtBprice]','$_POST[txtsellprice]','$bookstatus','$_POST[txtSubcategory]','$_POST[txtlandtype]','$_POST[txtplotdir]','$_POST[txtbookingtype]','$_POST[txtyoutube]','$_POST[txtusaleprice]','$_POST[txturentprice]','$_POST[txtmaxsaleprice]','$_POST[txtmaxrentprice]','$_POST[latitude]','$_POST[longitude]','$created_user_type','$created_user')";
    mysql_query($sql, $link);
    // echo $sql;die();
    $last_id = mysql_insert_id();
    //mysql_close($link);
    $files = $_FILES['file'];
    add_attachments($files, 'complex', $last_id, '../uploads/complex/', $link, 1);

    setFlashMessage("add");
    header("Location: list.php");
}


/*$result = mysql_query("SELECT *,y.y_id,y.xyear FROM tbl_add_building_info bi inner join tbl_add_year_setup y on y.y_id = bi.building_make_year where bi.branch_id = " . (int)$_SESSION['objLogin']['branch_id'] . " order by bi.name",$link);
while($row = mysql_fetch_array($result)){

  $name = $row['name'];
  $address = $row['address'];
  $security_guard_mobile = $row['security_guard_mobile'];
  $secrataty_mobile = $row['secrataty_mobile'];
  $moderator_mobile = $row['moderator_mobile'];
  $building_make_year = $row['building_make_year'];
  $b_name = $row['b_name'];
  $b_address = $row['b_address'];
  $b_phone = $row['b_phone'];
  if($row['building_image'] != ''){
    $image_building = WEB_URL . 'img/upload/' . $row['building_image'];
    $img_track = $row['building_image'];
  }
}*/
//mysql_close($link);

//for image upload
function uploadImage()
{
    if ((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
        $filename = basename($_FILES['uploaded_file']['name']);
        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        if (($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')) {
            $temp = gw_explode(".", $_FILES["uploaded_file"]["name"]);
            $newfilename = NewGuid() . '.' . gw_end($temp);
            move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
            return $newfilename;
        } else {
            return '';
        }
    }
    return '';
}

function NewGuid()
{
    $s = strtoupper(md5(uniqid(rand(), true)));
    $guidText =
        gw_substr($s, 0, 8) . '-' .
        gw_substr($s, 8, 4) . '-' .
        gw_substr($s, 12, 4) . '-' .
        gw_substr($s, 16, 4) . '-' .
        gw_substr($s, 20);
    return $guidText;
}

//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0)
{

    //$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

    //mysql_query($sql_d,$link);

    $errors = array();
    foreach ($files['tmp_name'] as $key => $tmp_name) {
        if ($files['name'][$key] != "") {
            $file_name = $related_id . $key . $files['name'][$key];
            $file_size = $files['size'][$key];
            $file_tmp = $files['tmp_name'][$key];
            $file_type = $files['type'][$key];

            if (gw_num($file_size) > 2097152) {
                $errors[] = 'File size must be less than 2 MB';
            }

            $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','complex','$file_name','$status')";

            mysql_query($sql, $link);

            if (empty($errors) == true) {
                if (is_dir($desired_dir) == false) {
                    mkdir("$desired_dir", 0700);    // Create directory if it does not exist
                }
                if (is_dir("$desired_dir/" . $file_name) == false) {
                    move_uploaded_file($file_tmp, "../uploads/$desired_dir/" . $file_name);
                } else {                  //rename the file if another one exist
                    $new_dir = $desired_dir . $file_name . time();
                    rename($file_tmp, $new_dir);
                }
            } else {
                print_r($errors);
            }
        }
    }
}

?>
    <!-- Content Header (Page header) -->
    <div class="box box-info">
        <h3 style="color:red;font-weight:bold;" class="box-title"><?php echo $_data['text_4']; ?></h3>
        <form onSubmit="return validateMe();" action="" method="post"
              enctype="multipart/form-data">
            <div class="box-body">
                <div class="form-group">
                    <label for="txtMaincategory"><span style="color:red;">*</span>Main Category :</label>
                    <select name="txtmaincategory" id="maincat" class="form-control" required="required">
                        <option value="">
                            Select
                        </option>
                        <option value="commercial">
                            commercial
                        </option>
                        <option value="non-commercial">
                            non-commercial
                        </option>

                    </select>
                </div>
                <div class="form-group">
                    <label for="txtSubcategory"><span style="color:red;">*</span>Sub Category :</label>
                    <select id="subcat" name="txtSubcategory" class="form-control" required="required">


                    </select>
                </div>
                <div class="form-group hiddenfieldclass">
                    <label for="txtlandtype"><span style="color:red;">*</span>Land Type :</label>
                    <select name="txtlandtype" id="txtlandtype" class="form-control">
                        <option value="">Select</option>
                        <?php
                        $ors = mysql_query("SELECT * FROM tbl_land_type WHERE land_type_status='active'", $link);
                        while ($orows = mysql_fetch_array($ors)) {
                            ?>
                            <option value="<?php echo $orows['land_type_id']; ?>"><?php echo $orows['land_type_name']; ?></option>
                        <?php } ?>
                    </select>

                </div>

                <div class="form-group">
                    <label for="txtBookingtype"><span style="color:red;">*</span>Booking Type :</label>
                    <select name="txtbookingtype" id="" class="form-control" required="required">
                        <option value="">
                            Select
                        </option>
                        <option value="rent">
                            Rent
                        </option>
                        <option value="sale">
                            Sale
                        </option>
                        <option value="both">
                            Both sale or rent
                        </option>

                    </select>
                </div>
                <!--<div class="form-group">
            <label for="txtBranchtype"><span style="color:red;">*</span>Branch :</label>
             <select class="form-control" name="ddlBranch" id="ddlBranch">
              <option value="">--Select Branch--</option>
              <?php
                $result_branch = mysql_query("SELECT * FROM tblbranch order by branch_name ASC", $link);
                while ($row_branch = mysql_fetch_array($result_branch)) {
                    ?>
              <option value="<?php echo $row_branch['branch_id']; ?>"><?php echo $row_branch['branch_name']; ?></option>
              <?php } ?>
            </select>
          </div>--->
                <div class="form-group">
                    <label for="txtBName"><span style="color:red;">*</span><?php echo $_data['text_5']; ?>
                        :</label>
                    <input type="text" name="txtBName" value="" id="txtBName" class="form-control"
                           required="required"/>
                </div>


                <div class="form-group">
                    <label for="txtBCity"><span style="color:red;">*</span><?php echo $_data['text_15']; ?>
                        :</label>
                    <input type="text" name="txtBCity" value="" id="txtBCity" class="form-control"
                           required="required"/>
                </div>
                <div class="form-group">
                    <label for="txtBState"><span style="color:red;">*</span><?php echo $_data['text_16']; ?>
                        :</label>
                    <select name="txtBState" id="txtBState" class="form-control" required="required">
                        <option value="">--<?php echo $_data['text_26']; ?>--</option>
                        <option value="Phnom Penh"> Phnom Penh</option>
                        <option value="Banteay Meanchey Province"> Banteay Meanchey Province</option>
                        <option value="Battambang Province">Battambang Province</option>
                        <option value="Kampong Cham Province"> Kampong Cham Province</option>

                    </select>
                </div>
                <div class="form-group">
                    <label for="txtBCountry"><span style="color:red;">*</span><?php echo $_data['text_17']; ?> :</label>
                    <input type="text" name="txtBCountry" value="Cambodia" id="txtBCountry" class="form-control"
                           required="required"/>

                </div>
                <div class="form-group">
                    <label for="txtBPincode"><span style="color:red;"></span><?php echo $_data['text_18']; ?> :</label>
                    <input type="text" name="txtBPincode" value="" id="txtBPincode" class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtBSecurityGuardMobile"><span
                                style="color:red;"></span><?php echo $_data['text_7']; ?>:</label>
                    <input type="number" name="txtBSecurityGuardMobile" value="" id="txtBSecurityGuardMobile"
                           class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtBSecretaryName"><span
                                style="color:red;"></span><?php echo $_data['text_23']; ?>:</label>
                    <input type="text" name="txtBSecretaryName" value="" id="txtBSecretaryName"
                           class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtBSecrataryMobile"><span
                                style="color:red;"></span><?php echo $_data['text_8']; ?>:</label>
                    <input type="number" name="txtBSecrataryMobile" value="" id="txtBSecrataryMobile"
                           class="form-control"/>
                </div>
                <div class="form-group clear">
                    <label for="txtBModeratorName"><span
                                style="color:red;"></span><?php echo $_data['text_24']; ?> :</label>
                    <input type="text" name="txtBModeratorName" value="" id="txtBModeratorName"
                           class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtBModeratorMobile"><span
                                style="color:red;"></span><?php echo $_data['text_9']; ?> :</label>
                    <input type="number" name="txtBModeratorMobile" value="" id="txtBModeratorMobile"
                           class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtBMakeYear"><span style="color:red;"></span><?php echo $_data['text_10']; ?> :</label>
                    <select name="txtBMakeYear" id="txtBMakeYear" class="form-control">
                        <option value="">--<?php echo $_data['text_14']; ?>--</option>
                        <?php
                        $rs = mysql_query("SELECT * FROM tbl_add_year_setup order by y_id ASC", $link);
                        while ($rows = mysql_fetch_array($rs)) {
                            ?>
                            <option <?php if (gw_eq($building_make_year , $rows['y_id'])) {
                                echo 'selected';
                            } ?> value="<?php echo $rows['y_id']; ?>"><?php echo $rows['xyear']; ?></option>
                        <?php }//mysql_close($link); ?>
                    </select>
                </div>
            </div>
            <div class="box-body">
                <div class="form-group">
                    <label for="txtBSpecification"><span
                                style="color:red;"></span><?php echo $_data['text_22']; ?> :</label>
                    <textarea name="txtBSpecification" id="txtBSpecification" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label for="txtBTotalfloor"><span
                                style="color:red;">*</span><?php echo $_data['text_19']; ?> :</label>
                    <input type="text" name="txtBTotalfloor" value="" id="txtBTotalfloor" class="form-control"
                           required="required"/>
                </div>
                <div class="form-group">
                    <label for="txtBTotalsqft"><span style="color:red;"></span><?php //echo $_data['text_20'];?>
                        Total Square Meter :</label>
                    <input type="text" name="txtBTotalsqft" value="" id="txtBTotalsqft" class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtBTotalunits"><span
                                style="color:red;">*</span><?php echo $_data['text_27']; ?> :</label>
                    <input type="text" name="txtBTotalunits" value="" id="txtBTotalunits" class="form-control"
                           required="required"/>
                </div>
                <div class="form-group">
                    <label for="txtBprice"><span style="color:red;"></span>Rent Price Range :</label>
                    <input type="text" name="txtBprice" value="" id="txtBprice" class="form-control"/>
                </div>


                <div class="form-group hideplotdirect">
                    <label for="txtplotdir"><span style="color:red;">*</span>Plot Direction :</label>
                    <input type="text" name="txtplotdir" value="" id="txtplotdir" class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtSprice"><span style="color:red;"></span>Sale Price Range :</label>
                    <input type="text" name="txtsellprice" value="" id="txtsellprice" class="form-control"/>
                </div>

                <div class="form-group">
                    <label for="txtusaleprice"><span style="color:red;"></span>Unit Minimum Price for Sale
                        :</label>
                    <input type="text" name="txtusaleprice" value="" id="txtusaleprice" class="form-control"/>
                </div>

                <div class="form-group">
                    <label for="txtmaxsaleprice"><span style="color:red;"></span>Unit Maximum Price for Sale
                        :</label>
                    <input type="text" name="txtmaxsaleprice" value="" id="txtmaxsaleprice"
                           class="form-control"/>
                </div>

                <div class="form-group">
                    <label for="txturentprice"><span style="color:red;"></span>Unit Minimum Price for Rent
                        :</label>
                    <input type="text" name="txturentprice" value="" id="txturentprice" class="form-control"/>
                </div>

                <div class="form-group">
                    <label for="txtmaxrentprice"><span style="color:red;"></span>Unit maximum Price for Rent
                        :</label>
                    <input type="text" name="txtmaxrentprice" value="" id="txtmaxrentprice"
                           class="form-control"/>
                </div>

                <div class="form-group">
                    <label for="txtBnote"><span style="color:red;">*</span>Note :</label>
                    <textarea name="txtnote" id="txtnote" class="form-control" required="required"></textarea>
                </div>

                <div class="form-group">
                    <label for="txtdeveloper"><span style="color:red;"></span><?php echo $_data['text_21']; ?> :</label>
                    <select name="txtdeveloper" id="txtdeveloper" class="form-control">
                        <option value="">--<?php echo $_data['text_21']; ?>--</option>
                        <?php
                        $ors = mysql_query("SELECT * FROM tbl_add_admin", $link);
                        while ($orows = mysql_fetch_array($ors)) {
                            ?>
                            <option value="<?php echo $orows['aid']; ?>"><?php echo $orows['name']; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group">
                    <label for="txtyoutube">Youtube :(Add video code only)</label>
                    <input type="text" name="txtyoutube" value="" id="txtyoutube" class="form-control"/>
                </div>
                <div class="form-group jowz">
                    <label for="Prsnttxtarea"><?php echo $_data['text_13']; ?> :</label>

                    <input type="file" name="uploaded_file" onchange="loadFile(event)"/>
                </div>
                <div class="form-group">
                    <div id="filediv" class="arra"><input name="file[]" type="file" id="file"/></div>
                    <input type="button" id="add_more" class="upload" value="Add More Images"/>
                </div>

                <div class="form-group">
                    <label for="txtBAddress"><span style="color:red;"></span><?php echo $_data['text_6']; ?>
                        :</label>
                    <textarea name="txtBAddress" id="txtBAddress" class="form-control"></textarea>

                </div>

                <div class="form-group">
                    <label for="txtBAddress"><span style="color:red;"></span>Landmark :</label>
                    <textarea name="txtBlandmark" id="txtBlandmark" class="form-control"></textarea>
                </div>


                <div class="form-group jowz">
                    <label for="latitude">Latitude :</label>
                    <input type="text" name="latitude" value="" id="latitude">
                </div>

                <div class="form-group jowz">
                    <label for="longitude">Longitude :</label>
                    <input type="text" name="longitude" value="" id="longitude">
                </div>


                <div style="padding:10px">
                    <div id="map"></div>
                </div>

                <div class="form-group fars pull-right">
                    <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                           value="<?php echo $button_text; ?>"/>
                </div>

            </div>
        </form>
    </div>

    <!-- /.row -->
    <script type="text/javascript">
        function validateMe() {
            if ($("#txtBName").val() == '') {
                alert("Name is Required !!!");
                $("#txtBName").focus();
                return false;
            }
                /*else if($("#txtBAddress").val() == ''){
                  alert("Address is Required !!!");
                  $("#txtBAddress").focus();
                  return false;
                }*/
                /*else if($("#txtBSecurityGuardMobile").val() == ''){
                  alert("Security Guard Number is Required !!!");
                  $("#txtBSecurityGuardMobile").focus();
                  return false;
                }
                else if($("#txtBSecrataryMobile").val() == ''){
                  alert("Secratary Number is Required !!!");
                  $("#txtBSecrataryMobile").focus();
                  return false;
                }
                else if($("#txtBModeratorMobile").val() == ''){
                  alert("Moderator Number is Required !!!");
                  $("#txtBModeratorMobile").focus();
                  return false;
                }
                else if($("#txtBMakeYear").val() == ''){
                  alert("Year is Required !!!");
                  $("#txtBMakeYear").focus();
                  return false;
                }*/
                /*else if($("#txtBlName").val() == ''){
                  alert("Builder Name is Required !!!");
                  $("#txtBlName").focus();
                  return false;
                }*/
                /*else if($("#txtBlAddress").val() == ''){
                  alert("Builder Address is Required !!!");
                  $("#txtBlAddress").focus();
                  return false;
                }*/
            /*else if($("#txtBlPhone").val() == ''){
              alert("Builder Phone is Required !!!");
              $("#txtBlPhone").focus();
              return false;
            }*/
            else {
                return true;
            }
        }

        $(document).ready(function () {
            $('body').on('change', '#maincat', function () {
                var maincat = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "building/ajaxselectsubcat.php"; ?>',

                    data: {maincat: maincat},
                    success: function (data) {
                        $('#subcat').html(data);

                    },

                });
            });

            $('body').on('change', '[name=txtSubcategory]', function () {
                var maincat = $('#maincat').val();
                var subcat = $(this).val();
                if (subcat == '19' || subcat == '13') {
                    $('.hideplotdirect').show();
                    $('[name=txtplotdir]').attr("required", "");
                } else {
                    $('.hideplotdirect').hide();
                    $('[name=txtplotdir]').removeAttr("required");
                }
                if (maincat == 'non-commercial' && subcat == '19') {
                    $('.hiddenfieldclass').show();
                    $('[name=txtlandtype]').attr("required", "");

                } else {
                    $('.hiddenfieldclass').hide();
                    $('[name=txtlandtype]').removeAttr("required");
                }
            });

        });
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo rawurlencode(gatewayAsiaSiteKey('maps')); ?>&callback=initMap"
            async defer></script>

    <script type="text/javascript">
        var map;

        function initMap() {

            var latitude = 11.608244590284505; // YOUR LATITUDE VALUE
            var longitude = 104.95132112436158; // YOUR LONGITUDE VALUE

            var myLatLng = {lat: latitude, lng: longitude};

            map = new google.maps.Map(document.getElementById('map'), {
                center: myLatLng,
                zoom: 8,
                disableDoubleClickZoom: true, // disable the default map zoom on double click
            });

            // Update lat/long value of div when anywhere in the map is clicked    
            google.maps.event.addListener(map, 'click', function (event) {
                //document.getElementById('latclicked').innerHTML = event.latLng.lat();

                //document.getElementById('longclicked').innerHTML =  event.latLng.lng();
                var aaa = event.latLng.lat() + ',' + event.latLng.lng();
                //alert(aaa);
                //alert('https://maps.googleapis.com/maps/api/geocode/json?latlng='+aaa+'&key=<?php echo rawurlencode(gatewayAsiaSiteKey('maps')); ?>');
                $.ajax({
                    url: 'https://maps.googleapis.com/maps/api/geocode/json?latlng=' + aaa + '&key=<?php echo rawurlencode(gatewayAsiaSiteKey('maps')); ?>',
                    type: 'post',
                    success: function (response) {
                        //$('#target').html(response);
                        //var json = $.parseJSON(data); // create an object with the key of the array
                        //var obj = jQuery.parseJSON(response);
                        //alert(response.results[0].formatted_address);
                        console.log(response);

                        $('#latitude').val(event.latLng.lat());
                        $('#longitude').val(event.latLng.lng());

                        var fulltext = '';
                        var innertext = '';
                        fulltext += $('#map .title.full-width').text() + ' ';
                        $(".address-line").each(function () {
                            fulltext += $(this).text() + ' ,';

                        });

                        if (fulltext != ' ') {
                            $('#txtBAddress').val(fulltext);

                        } else {
                            $('#txtBAddress').val(response.results[1].formatted_address);

                        }
                        //alert($('#map .title.full-width').text());
                        // alert(response);
                    }
                    //data: JSON.stringify(person)
                });

            });

            // Update lat/long value of div when you move the mouse over the map
            google.maps.event.addListener(map, 'mousemove', function (event) {
                //document.getElementById('latmoved').innerHTML = event.latLng.lat();
                //document.getElementById('longmoved').innerHTML = event.latLng.lng();
            });

            var marker = new google.maps.Marker({
                position: myLatLng,
                map: map,
                //title: 'Hello World'

                // setting latitude & longitude as title of the marker
                // title is shown when you hover over the marker
                title: latitude + ', ' + longitude
            });

            // Update lat/long value of div when the marker is clicked
            marker.addListener('click', function (event) {
                //document.getElementById('latclicked').innerHTML = event.latLng.lat();
                //document.getElementById('longclicked').innerHTML =  event.latLng.lng();
            });

            // Create new marker on double click event on the map
            google.maps.event.addListener(map, 'dblclick', function (event) {
                var marker = new google.maps.Marker({
                    position: event.latLng,
                    map: map,
                    title: event.latLng.lat() + ', ' + event.latLng.lng()
                });

                // Update lat/long value of div when the marker is clicked
                marker.addListener('click', function () {
                    //document.getElementById('latclicked').innerHTML = event.latLng.lat();
                    //document.getElementById('longclicked').innerHTML =  event.latLng.lng();
                });
            });

            // Create new marker on single click event on the map
            /*google.maps.event.addListener(map,'click',function(event) {
                var marker = new google.maps.Marker({
                  position: event.latLng, 
                  map: map, 
                  title: event.latLng.lat()+', '+event.latLng.lng()
                });                
            });*/
        }
    </script>


    <script type="text/javascript">
        $('body').on('change', '#txtdeveloper', function () {
            var dev = '';
            var unit = 0;

            if ($('#txtdeveloper').val()) {
                dev = $('#txtdeveloper').val();
            }

            if ($('#txtBTotalunits').val()) {
                unit = $('#txtBTotalunits').val();
            }

            if (dev && unit) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "building/ajax_check_unit.php"; ?>',

                    data: {dev: dev, unit: unit, type: 'check_unit'},
                    dataType: "json",
                    success: function (data) {
                        if (data['error'] == 1) {

                        } else if (data['error'] == 2) {
                            $('#txtBTotalunits').val(data['applicable_unit']);

                            alert('Active Unit Applicable Per Complex : ' + data['applicable_unit']);
                        } else {
                            $('#txtBTotalunits').val(1);

                            alert("please Select Developer and enter total units");
                        }
                    },
                });
            } else {
                alert("please Select Developer and enter total units");
            }
        });

        $('body').on('change', '#txtBTotalunits', function () {
            var dev = '';
            var unit = 0;

            if ($('#txtdeveloper').val()) {
                dev = $('#txtdeveloper').val();
            }

            if ($('#txtBTotalunits').val()) {
                unit = $('#txtBTotalunits').val();
            }

            if (dev && unit) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "building/ajax_check_unit.php"; ?>',

                    data: {dev: dev, unit: unit, type: 'check_unit'},
                    dataType: "json",
                    success: function (data) {
                        if (data['error'] == 1) {

                        } else if (data['error'] == 2) {
                            $('#txtBTotalunits').val(data['applicable_unit']);

                            alert('Active Unit Applicable Per Complex : ' + data['applicable_unit']);
                        } else {
                            $('#txtBTotalunits').val(1);

                            alert("please Select Developer and enter total units");
                        }
                    },
                });
            }/* else {
                alert("please Select Developer and enter total units");
            }*/
        });
    </script>

<?php include('../footer.php'); ?>
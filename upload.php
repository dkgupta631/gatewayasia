<?php require_once __DIR__ . '/php_compat.php';
if (isset($_POST['submit'])) {
    $j = 0; //Variable for indexing uploaded image 
    
	$target_path = "../uploads/"; //Declaring Path for uploaded images
    for ($i = 0; gw_num($i) < gw_count($_FILES['file']['name']); $i++) {//loop to get individual element from the array

        $validextensions = array("jpeg", "jpg", "png");  //Extensions which are allowed
        $ext = gw_explode('.', basename($_FILES['file']['name'][$i]));//explode file name from dot(.) 
        $file_extension = gw_end($ext); //store extensions in the variable
        
		$target_path = $target_path . md5(uniqid()) . "." . $ext[gw_count($ext) - 1];//set the target path with a new name of image
        $j = gw_num($j) + 1;//increment the number of uploaded images according to the files in array       
      
	  if ((gw_num($_FILES["file"]["size"][$i]) < 100000) //Approx. 100kb files can be uploaded.
                && gw_in_array($file_extension, $validextensions)) {
            if (move_uploaded_file($_FILES['file']['tmp_name'][$i], $target_path)) {

                //if file moved to uploads folder
                echo $j. ').<span id="noerror">Image uploaded successfully!.</span><br/><br/>';
               // $Mfile = $_POST['Mfile[]'];
               
            } else {//if file was not moved.
                echo $j. ').<span id="error">please try again!.</span><br/><br/>';
            }
        } else {//if file size and file type was incorrect.
            echo $j. ').<span id="error">***Invalid file Size or Type***</span><br/><br/>';
        }

$sql = "INSERT INTO tbl_add_rent_img(img_up,r_email) values('$target_path','$_POST[txtREmail]')";

        
//print($sql);die;
 mysql_query($sql,$link);

 $sql_u= "UPDATE tbl_add_rent_img INNER JOIN tbl_add_rent
    ON tbl_add_rent_img.r_email = tbl_add_rent.r_email
SET tbl_add_rent_img.rid = tbl_add_rent.rid";
 
        //query($sql);
        mysql_query($sql_u,$link);
/*
if(mysql_query($sql,$link)){
        //update unit status
        ////////////////////////
        mysql_close($link);
        $url = WEB_URL . 'rent/rentlist.php?m=add';
        header("Location: $url");

}
        else {
            //print_r($sql);
            die(mysql_error());
        }
*/
    }
    


}
?>
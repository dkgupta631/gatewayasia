<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
include('header.php');
$code = $_POST["code"];
$title= $_POST['title'];
$type= $_POST['type'];
$desc= $_POST['description'];
$s_date  =   $_POST["start_date"];
$s_time  =  gw_date("G:i", gw_strtotime($_POST["start_time"]));
$e_date  =   $_POST["end_date"];
$e_time  =   gw_date("G:i", gw_strtotime($_POST["end_time"]));
$venue   =   $_POST['venue'];
$user= $_POST['user'];
$complex_ids = isset($_POST['complex']) ? json_encode($_POST['complex']) : json_encode([]); 


if((!empty($_FILES["image"])) && (gw_num($_FILES['image']['error']) == 0)) {
   
    //print_r($_FILES['uploaded_file']);
    $img_name=$_FILES['image']['name'];
    $tmp_name=$_FILES['image']['tmp_name'];
    $img_ex=pathinfo($img_name, PATHINFO_EXTENSION);
    $img_ex_lc=strtolower($img_ex);
    $new_img_name= uniqid("img-", true).'.'.$img_ex_lc;
    $img_upload_path=ROOT_PATH.'/img/upload/'.$new_img_name;
    move_uploaded_file($tmp_name, $img_upload_path);
   
}

$logo=WEB_URL."img/update/logo.png";
$uid = $_SESSION['objLogin']['user_id'];
$sql_query = "
    INSERT INTO events (
        code, title, type, description, owner, s_date, s_time, e_date, e_time, venue, image, user, complex_ids
    ) 
    VALUES (
        '$code', '$title', '$type', '$desc', '$uid', '$s_date', '$s_time', '$e_date', '$e_time', '$venue', '$new_img_name', '$user', '$complex_ids'
    )";$query= mysql_query($sql_query,$link);

if(!$query){
    die(mysql_error());
}
//echo $logo;

//echo $code;
//echo $title;
//echo $icon;

if($type=='public' || $user=='all'){

    $data1= mysql_query("SELECT * FROM tbl_call_checklist WHERE checklist__email IS NOT NULL ", $link);
    while($result = mysql_fetch_array($data1)){
        $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
        $headers.= "MIME-Version: 1.0\r\n";
        // $headers.= "From: $admin_email" . "\r\n";
        $headers.= "From: info@esmartpms.com" . "\r\n";
        $to = $result['checklist__email'];
        $subject = "Announcements";
        $txt = ' <div style="margin: 30px auto 20px;border: 1px solid #ff5c00;width: 602px;">
        <div class="container">
            <img src="'.$logo.'" alt="logo">
        </div>

        <table width="600px" align="center" cellpadding="0" cellspacing="0">
            <tbody>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Name</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['checklist_name'].'</b> </td>
                </tr>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Contact No</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['checklist_contact_no'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Email</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['checklist__email'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Start Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$s_date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>End Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$e_date.'</b> </td>
                </tr>


            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 style="font-size: 24px">'.$title.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <div style="font-size: 24px">'.$desc.'</div>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }

    $data2= mysql_query("SELECT * FROM customer WHERE cust_email IS NOT NULL ", $link);
    while($result = mysql_fetch_array($data2)){
        $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
        $headers.= "MIME-Version: 1.0\r\n";
        // $headers.= "From: $admin_email" . "\r\n";
        $headers.= "From: info@esmartpms.com" . "\r\n";
        $to = $result['cust_email'];
        $subject = "Announcements";
        $txt = ' <div style="margin: 30px auto 20px;border: 1px solid #ff5c00;width: 602px;">
        <div class="container">
            <img src="'.$logo.'" alt="logo">
        </div>

        <table width="600px" align="center" cellpadding="0" cellspacing="0">
            <tbody>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Name</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['cust_name'].'</b> </td>
                </tr>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Contact No</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['contact_no'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Email</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['cust__email'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Start Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$s_date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>End Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$e_date.'</b> </td>
                </tr>

            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 style="font-size: 24px">'.$title.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <div style="font-size: 24px" >'.$desc.'</div>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }

    $data3= mysql_query("SELECT * FROM staff WHERE s_email IS NOT NULL ", $link);
    while($result = mysql_fetch_array($data3)){
        $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
        $headers.= "MIME-Version: 1.0\r\n";
        // $headers.= "From: $admin_email" . "\r\n";
        $headers.= "From: info@esmartpms.com" . "\r\n";
        $to = $request['s_email'];
        $subject = "Announcements";
        $txt = ' <div style="margin: 30px auto 20px;border: 1px solid #ff5c00;width: 602px;">
        <div class="container">
            <img src="'.$logo.'" alt="logo">
        </div>

        <table width="600px" align="center" cellpadding="0" cellspacing="0">
            <tbody>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Name</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['s_name'].'</b> </td>
                </tr>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Contact No</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['s_contact'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Email</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['s_email'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Start Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$s_date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>End Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$e_date.'</b> </td>
                </tr>

            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 style="font-size: 24px">'.$title.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <div style="font-size: 24px">'.$desc.'</div>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }
}else if($type=='private' && $user=='staff'){
    $data3= mysql_query("SELECT * FROM staff WHERE s_email IS NOT NULL ", $link);
    while($result = mysql_fetch_array($data3)){
        $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
        $headers.= "MIME-Version: 1.0\r\n";
        // $headers.= "From: $admin_email" . "\r\n";
        $headers.= "From: info@esmartpms.com" . "\r\n";
        $to = $result['s_email'];
        $subject = "Announcements";
        $txt = ' <div style="margin: 30px auto 20px;border: 1px solid #ff5c00;width: 602px;">
        <div class="container">
            <img src="'.$logo.'" alt="logo">
        </div>

        <table width="600px" align="center" cellpadding="0" cellspacing="0">
            <tbody>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Name</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['s_name'].'</b> </td>
                </tr>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Contact No</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['s_contact'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Email</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['s_email'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Start Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$s_date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>End Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$e_date.'</b> </td>
                </tr>

            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 style="font-size: 24px">'.$title.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <div style="font-size: 24px" >'.$desc.'</div>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }
}else if($type=='private' && $user=='group'){
    $data1= mysql_query("SELECT * FROM tbl_call_checklist WHERE checklist__email IS NOT NULL ", $link);
    while($result = mysql_fetch_array($data1)){
        $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
        $headers.= "MIME-Version: 1.0\r\n";
        // $headers.= "From: $admin_email" . "\r\n";
        $headers.= "From: info@esmartpms.com" . "\r\n";
        $to = $result['checklist__email'];
        $subject = "Announcements";
        $txt = ' <div style="margin: 30px auto 20px;border: 1px solid #ff5c00;width: 602px;">
        <div class="container">
            <img src="'.$logo.'" alt="logo">
        </div>

        <table width="600px" align="center" cellpadding="0" cellspacing="0">
            <tbody>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Name</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['checklist_name'].'</b> </td>
                </tr>
                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Contact No</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['checklist_contact_no'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Email</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$result['checklist__email'].'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Start Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$s_date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>End Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$e_date.'</b> </td>
                </tr>

            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 style="font-size: 24px">'.$title.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <div style="font-size: 24px">'.$desc.'</div>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }
    }
redirectTo(WEB_URL . 'cms/events.php?m=add');
?>

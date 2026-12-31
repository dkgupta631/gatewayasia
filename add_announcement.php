<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
$sub = $_POST["subject"];
$date  =   $_POST["date"];
$priority   =   $_POST['priority'];
$msg = $_POST['message'];
$user= $_POST['user'];
$group = $_POST['group_name'];
$check= $_POST['checked_items'];
$logo=WEB_URL."img/update/logo.png";
$uid = $_POST['uid'];
$sql_query = "INSERT INTO announcements(subject, date, message, priority, user,owner, group_name) values('$sub', '$date', '$msg', '$priority', '$user','$uid', '$group')";
// echo $sql_query;die;
$query= mysql_query($sql_query,$link);
//echo $logo;

//echo $code;
//echo $title;
//echo $icon;

if($user=='all'){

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
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Priority</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$priority.'</b> </td>
                </tr>
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6>'.$sub.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 >'.$msg.'</h6>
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
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Priority</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$priority.'</b> </td>
                </tr>
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6>'.$sub.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 >'.$msg.'</h6>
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
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Priority</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$priority.'</b> </td>
                </tr>
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6>'.$sub.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 >'.$msg.'</h6>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }
}else if($user=='staff'){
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
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Priority</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$priority.'</b> </td>
                </tr>
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6>'.$sub.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 >'.$msg.'</h6>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }
}else if($user=='group'){
    if($group=='all'){
        $data1= mysql_query("SELECT * FROM tbl_call_checklist WHERE group_name IS NOT NULL ", $link);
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
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Priority</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$priority.'</b> </td>
                </tr>
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6>'.$sub.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 >'.$msg.'</h6>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }
    }else{
        $data1= mysql_query("SELECT * FROM tbl_call_checklist WHERE group_name='$group' ", $link);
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
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Date</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$date.'</b> </td>
                </tr>

                <tr>
                    <td style="background-color:#e4e2e2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>Priority</b> </td>
                    <td style="background-color:#e4e2e2;border-top:dotted #ababab 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px"> <b>'.$priority.'</b> </td>
                </tr>
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-12"  style="background-color:#c0c4c2;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6>'.$sub.'</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="background-color:#a7b3ac;border-top:dotted #e5f1e7 1px;font-family:Segoe UI,Arial,Helvetica,sans-serif;font-size:12px;color:#414042;padding-left:15px;padding-top:10px;padding-bottom:5px">
                <h6 >'.$msg.'</h6>
            </div>
        </div>
        <p>Any enquiries contact <a href="mailto: info@esmartpms.com">info@esmartpms.com</a></p>
        <p style="float:right">Thank you</p>
        </div>';
        mail($to,$subject,$txt,$headers);
    }
    }
    
    
}

$a_url = WEB_URL . 'cms/announcement.php';
header("Location: $a_url");

?>

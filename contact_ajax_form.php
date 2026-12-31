<?php require_once __DIR__ . '/php_compat.php';
include('config.php');

$error = 0;
$name_err = 0;
$capcha_err = 0;
$msg = '';

if(isset($_POST['name']) && $_POST['name']) {
    $name_err = 1;

    $name = $_POST['name'];

    if(isset($_POST['g-recaptcha-response']) && $_POST['g-recaptcha-response']) {
        $capcha_err = 1;

       // $to = 'teamadsdev15@gmail.com';
       $to = 'info@epenh.com';
        $subject="Enquiry Form";
        $email = '';
        $message = '';

        if(isset($_POST['subject']) && $_POST['subject']) {
            $subject = $_POST['subject'];
        }

        if(isset($_POST['email']) && $_POST['email']) {
            $email = $_POST['email'];
        }

        if(isset($_POST['message']) && $_POST['message']) {
            $message = $_POST['message'];
        }

        $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
        $headers.= "MIME-Version: 1.0\r\n";
        $logo = WEB_URL."img/286-x-98.png";

        $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 100%;margin: auto;position: relative;background-color: white;">
            <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
            <div style="padding: 20px;background-color: white;color: black;">
                <h2 style="color: black;margin-top: 0px;">Enquiry Form</h2>

                <p>Name : '.$name.'</p>
                <p>Email : '.$email.'</p>
                <p>Subject : '.$subject.'</p>
                <p>Message : '.$message.'</p>
                
                <p></p>

                <p>Thanks & Regards,</p>
                <p><a href="'.WEB_URL.'" style="color: black;">Tkpay Support Team</a></p>
            </div>
        </div>';
        // die();
        $date=gw_date('Y-m-d');
        
        $sql="INSERT INTO `emails`(`email`, `type`, `subject`, `message`, `priority`, `status`, `enquiry`, `created_at`) VALUES ('$email', 'individual', '$subject', '$message', 'low', 'web','$_POST[type]', '$date')"; 

        $result_1=mysql_query($sql, $link) or die(mysql_error($link));
       
        if(mail($to,$subject,$txt,$headers)) { 
            $msg = 'Enquiry Details Send Successfully';
        } else {
            $msg = 'Enquiry Details Send Failed, Please Try again Later';
        }
    } else {
        $msg = 'Capcha Field is required';
    }
}
echo $msg;die();
?>
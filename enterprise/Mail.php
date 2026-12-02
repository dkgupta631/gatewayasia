<?php

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mail
{
    function sendMail($subject, $message, $to_email_array, $from_mail = null, $from_name = null)
    {
        $output = ["success" => false, "message" => "Mail couldn't be sent"];
        if (empty($to_email_array))
            return $output;

        $mail = new PHPMailer(true);
        //Server settings
        /*
         * $mail->SMTPDebug  = 2; // enables SMTP debug information (for testing)
                           // 1 = errors and messages
                           // 2 = messages only*/
        $mail->SMTPDebug = 0; // Enable verbose debug output
        $mail->isSMTP(); // Set mailer to use SMTP

        $mail->Host = 'mail.pay143.com'; // Specify main and backup SMTP servers
        $mail->SMTPAuth = true; // Enable SMTP authentication
        $localSettings = is_file(__DIR__ . '/mail.local.php') ? require __DIR__ . '/mail.local.php' : array();
        $mail->Username = isset($localSettings['username']) ? $localSettings['username'] : (string) getenv('GATEWAYASIA_SMTP_USERNAME'); // SMTP username
        $mail->Password = isset($localSettings['password']) ? $localSettings['password'] : (string) getenv('GATEWAYASIA_SMTP_PASSWORD'); // SMTP password
        $mail->SMTPSecure = 'ssl'; // Enable TLS encryption, [ICODE]ssl[/ICODE] also accepted
        $mail->Port = 465; // TCP port to connect to
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        //Recipients
        $from_mail = $from_mail ?: 'test_bridgeone@pay143.com';
        $from_name = $from_name ?: 'EPMS';
        $mail->setFrom($from_mail, $from_name);
        $mail->addAddress('shivan123x123@gmail.com'); // Add a recipient
        foreach ($to_email_array as $email) {
            $mail->addAddress($email); // Add a recipient
        }
        $mail->addReplyTo($from_mail, $from_name);

        // Content
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body = $message ?: "Nil";
        // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        $mail->send();
        $output["success"] = true;
        $output["message"] = "Message has been sent";
        return $output;
    }
}

?>
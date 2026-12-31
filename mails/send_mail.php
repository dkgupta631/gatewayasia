<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
include('../config.php');
if(isset($_POST['email'])){
    if($_POST['type'] == 'individual'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'",$link);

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
      
      $sql="INSERT INTO `emails`(`email`, `type`, `subject`, `message`, `priority`, `status`) VALUES ('$_POST[email]', '$_POST[type]', '$_POST[subject]', '$_POST[message]', '$_POST[priority]', 'active')"; 
      //echo $sql;
      //die();
      $result=mysql_query($sql, $link) or die(mysql_error($link));

      if($result){
          $subject= $_POST['subject']." Message";
          $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
          $headers.= "MIME-Version: 1.0\r\n";
          // $headers.= "From: $admin_email" . "\r\n";
          $headers.= "From: info@epenh.com" . "\r\n";
          $to = $email;
          
          $logo = WEB_URL."img/286-x-98.png";

          $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
              <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
              <div style="padding: 20px;background-color: #000;color: white;">
                  <h2 style="color: white;margin-top: 0px;">'.$subject.'</h2>

                 

                  <div>'.$_POST['message'].' </div>
                  <p></p>
                  <p>Thanks & Regards,</p>
                  <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
              </div>
          </div>';

          /*if(mail('teamadsdev5@gmail.com',$subject,$txt,$headers)) { 
            $sr = 1;
            echo $txt;
          }*/

          if(isset($_POST['email']) && $_POST['email']) {
            if(mail($_POST['email'],$subject,$txt,$headers)) { 

              $url = WEB_URL . 'mails/manage_mail.php';
              header("Location: $url");
              // echo $txt;
            }
          }
        }
      }

      mysql_close($link);

      // die();

      $url = WEB_URL . 'mails/manage_mail.php';
      header("Location: $url");
    } else{
      /*if($_SESSION['login_type'] != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if($accs_row['edit'] == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql_update="UPDATE `messages` set manage_message_name = '$_POST[manage_message_name]', manage_message_code = '$_POST[manage_message_code]', fo_rem_flow = '$_POST[fo_rem_flow]' where msg_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        $url = WEB_URL . 'setting/manage_message.php?m=up';
        header("Location: $url");*/
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
    $url = WEB_URL . 'mails/manage_mail.php';
      header("Location: $url");
    ?>
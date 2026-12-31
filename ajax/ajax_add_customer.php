<?php require_once __DIR__ . '/../php_compat.php';


include('../config.php');

session_start();

    $date = '';
    $checkin_date = '';
    
    $date1 = '';
    $checkout_date = '';
    
  if(isset($_POST['cust_dob']) && $_POST['cust_dob']) {
    $_POST['cust_dob'] = gw_date('Y-m-d', gw_strtotime($_POST['cust_dob']));
  } else {
    $_POST['cust_dob'] = gw_date('Y-m-d');
  }

  if(isset($_POST['cust_email']) && $_POST['cust_email']) {
    $result_all_cust = mysql_query("SELECT * FROM customer WHERE cust_email = '".$_POST['cust_email']."'",$link);
    $row=mysql_fetch_array($result_all_cust);
    // print_r($row);
    if($row) {
      echo 3;die();
    }
  } else {
    $_POST['cust_email'] = NULL;
  }


  $sql = "INSERT INTO customer(salutation,cust_name,address,contact_no,alter_contact_no,cust_email,cust_dob,company_name,city,state,country,pincode,bank,bank_acc_no,owner) values('$_POST[cust_salutation]','$_POST[cust_name]','$_POST[address]','$_POST[contact_no]','$_POST[alter_contact_no]','$_POST[cust_email]','$_POST[cust_dob]','$_POST[company_name]','$_POST[city]','$_POST[state]','$_POST[country]','$_POST[pincode]','$_POST[bank]','$_POST[bank_acc_no]','$_POST[owner]')";
//   echo $sql;die();

    if(mysql_query($sql,$link)){
       // echo mysql_info();
      $last_id = mysql_insert_id();
        // echo $sql;
     

      echo 1;die();
    }else{
      echo 2;die();
    }

   




?>
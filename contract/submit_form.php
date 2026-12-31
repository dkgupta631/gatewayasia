   <?php require_once __DIR__ . '/../php_compat.php'; 
            
            
          $contract_data = $_GET['contractid'];
          $querys = mysql_query("SELECT * FROM tbl_contract WHERE contract_id = '$contract_data'");
          $row = mysql_fetch_array($querys);
          
          $contreact_ref_no = $row['contreact_ref_no'];
         
          echo $contreact_ref_no;
          



            // $meter_no = $_POST['meter_no'];
            // $meter_type = $_POST['meter_type'];
            // $reading_at = $_POST['reading_at'];
            // $reading_rate = $_POST['reading_rate'];
            // $duedate = $_POST['duedate'];
            // $billing_type = $_POST['billing_type'];
            // $weeksanddayas = $_POST['weeksanddayas'];
            
            // if($weeksanddayas){
            // $implode =  implode(",",$weeksanddayas);
            // }
            
            
            // foreach($meter_no as $key => $value){
                
            // // $sql = "INSERT INTO tbl_contract_meter (meter_no,reading_from,reading_to,remarks,rate_per_meter,billing_type,billing_option)
            // // VALUES ('$meter_no_get', '$meter_from','$meter_to','$remarks','$meter_rate','$billing','$implode')";
            // // $result = mysql_query($sql) or die(mysql_error());
            //     //echo $meter_type[$key];
            //   // die();
            // }







            ?>
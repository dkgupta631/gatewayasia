<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');

if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Renter Management'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['view']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
?>
<style>
    @media print {
        body {
            visibility: hidden;
        }
        #content {
            visibility: visible;
            position: absolute;
            left: 0;
            top: 0;
        }
    }
</style>
<div id="content" style="margin-top: 45px">
<div class="col-md-12" style="background: white;">
 <h4 style="font-weight:600;">Renter Details:</h4></br>
 
<?php 
   

$ridd = $_GET['id'];



$result = mysql_query("SELECT * FROM tbl_add_rent where rid=$ridd");
  //print_r($result);  
  
while($row = mysql_fetch_array($result)){
  
   // $fname = $row['r_name'];
   // $mname = $row['rm_name'];
   // $lname = $row['rl_name']; 
     $name = $row['r_full_name'];
    $r_email = $row['r_email']; 
    $r_contact = $row['r_contact']; 
    $r_address = $row['r_address']; 
    $r_pass = $row['r_nid']; 
    $r_visa = $row['r_visa']; 
    $r_notes = $row['r_notes']; 
    $r_reference = $row['r_reference']; 
    $r_dob = $row['r_date'];
    $r_emp = $row['r_emp'];
     $r_emp_con = $row['r_ecn'];
     $r_emp_ee = $row['r_ee'];
     
   echo  '<table class="table table-striped tablcss ross">
    <thead>
      <tr>
        <td><b>Renter Name : </b></td>
        <td>'.$name.'</td>
      </tr>
       <tr>
        <td><b> Renter Email : </b></td>
        <td>'.$r_email.'</td>
      </tr>
        <tr>
        <td><b>Renter Address : </b></td>
        <td>'.$r_address.'</td>
      </tr>
        <tr>
        <td><b>Renter Passport : </b></td>
        <td>'.$r_pass.'</td>
      </tr>
        <tr>
        <td><b>Renter Visa : </b></td>
        <td>'.$r_visa.'</td>
      </tr>
      </tr>
        <tr>
        <td><b>Renter Notes : </b></td>
        <td>'.$r_notes.'</td>
      </tr>
      </tr>
        <tr>
        <td><b>Renter Reference :</b></td>
        <td>'.$r_reference.'</td>
      </tr>
        <tr>
        <td><b>Renter Date Of Birth :</b></td>
        <td>'.$r_dob.'</td>
      </tr>
        <tr>
        <td><b>Renter Reference :</b></td>
        <td>'.$r_reference.'</td>
      </tr>
       <tr>
        <td><b>Renter Reference :</b></td>
        <td>'.$r_reference.'</td>
      </tr>
      
    </thead></table>';


echo ' <h4 style="font-weight:600;">Renter Employee Details:</h4></br>';

 echo  '<table class="table table-striped  tablcss ross">
    <thead>
      <tr>
        <td><b>Renter Employee : </b></td>
        <td>'.$r_emp.'</td>
      </tr>
       <tr>
        <td><b>Renter Employee Contact : </b></td>
        <td>'.$r_emp_ee.'</td>
      </tr>
     <tr>
        <td><b>  Renter Employee Email : </b></td>
        <td>'.$r_emp_con.'</td>
      </tr>
    </thead></table>';

}
    ?>
                   </div>  

<div class="col-xs-12" style="background: white;">
 <h4 style="font-weight:600;">Renter Dependencies Details:</h4></br>
<?php 

$ridd = $_GET['id'];
$result3 = mysql_query("SELECT * FROM tbl_add_rent_dependencies where rid=$ridd");
while($row3 = mysql_fetch_array($result3)){
    $name = $row3['d_name']; 
    $email = $row3['d_email'];     
    $contact = $row3['d_contact']; 
    $gender = $row3['d_gender']; 
    $pass = $row3['d_pass']; 
    $visa = $row3['d_visa']; 
    $blood = $row3['d_blood']; 
    $img = $row3['d_img']; 
 echo  '<table class="table tablcss ross">
    <thead>
      <tr>
        <td><b>Name : </b></td>
        <td>'.$name.'</td>
      </tr>
       <tr>
        <td><b>Email : </b></td>
        <td>'.$email.'</td>
      </tr>
     <tr>
        <td><b> Contact : </b></td>
        <td>'.$contact.'</td>
      </tr>
         <tr>
        <td><b>Gender : </b></td>
        <td>'.$gender.'</td>
      </tr>
       <tr>
        <td><b>Passport : </b></td>
        <td>'.$pass.'</td>
      </tr>
     <tr>
        <td><b> Visa : </b></td>
        <td>'.$visa.'</td>
      </tr>
        <tr class="lawin">
        <td ><b>Blood Group : </b></td>
        <td>'.$blood.'</td>
      </tr>
     <tr>
        <td><b> Dependencies Image : </b></td>
        <td>'.'<img src="../uploads/'.$img.'" style="max-width:50px;height:20px;">'.'</td>
      </tr>
    </thead></table>';
}
    ?>
                   </div>  

 <div class="col-xs-12 thew" style="background: white;">
 <h4 style="font-weight:600;">Download Documents:</h4></br>
<?php 

$result2 = mysql_query("SELECT * FROM tbl_add_rent_img where rid=$ridd");
while($row2 = mysql_fetch_array($result2)){
         
echo '<a href="../uploads/'.$row2['img_up'].'" download><img src="../uploads/doc.jpg" style="max-width:100px;"></a>'.'&nbsp;';
echo '<input type="text" value="'.WEB_URL.'uploads/'.$row2['img_up'].'" style="min-width: 250px;float:left;" readonly>';
}
    ?>
                   </div>  
                   
</div>

                   <div class="col-sm-10 uss" style="background: white;">
   <div class="col-sm-6" style="background: white;margin-bottom:15px;margin-top:10px"> <button onclick="myFunction()">Print this page</button></div>
    <div class="col-sm-6" style="background: white;margin-bottom:15px;margin-top:10px">
<div id="editor"></div>
<button id="cmd">Generate PDF</button>
</div>
                       <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent/rentlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
                   </div>

<div class="clearfix"></div>
<script>
function myFunction() {
    window.print();
}
</script>
   

<script src="https://code.jquery.com/jquery-1.12.3.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/0.9.0rc1/jspdf.min.js"></script>
    <script type="text/javascript">
     var doc = new jsPDF();
var specialElementHandlers = {
    '#editor': function (element, renderer) {
        return true;
    }
};

$('#cmd').click(function () {
    window.print();
    /*doc.fromHTML($('#content').html(), 15, 15, {
        'width': 170,
            'elementHandlers': specialElementHandlers
    });
    doc.save('sample-file.pdf');*/
});

// This code is collected but useful, click below to jsfiddle link.

    </script>



<?php include('../footer.php'); ?>

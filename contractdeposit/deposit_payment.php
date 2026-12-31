<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";


if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  $sqlx= "DELETE FROM `contract_deposit` WHERE deposit_bill_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}


if(isset($_POST['paybill']))
{
     
     if(isset($_FILES['uploaded_file']) ){
       $docupload = uploadpdf();
       
     }else{
      $docupload=$_POST['filename'];
     }

     if( $_POST['paidbytype']=='0' ){
        $_POST['paidbyid'] ='0';
     }

      $date3 = daytodbformat($_POST['paymentdate']);
      if($_POST['chequedate']!=''){
         $date4 = daytodbformat($_POST['chequedate']);
      }else{
        $date4='';
      }

       $sqlnew="INSERT INTO contract_deposit (deposit_bill_paid_date, deposit_bill_amount_currency, deposit_bill_amount_paid,deposit_bill_paid_by_type,deposit_bill_paid_by_id,deposit_bill_paid_by_name,deposit_bill_paid_by_phone,deposit_bill_paid_by_email,deposit_bill_paymant_method,deposit_bill_cheque_no,deposit_bill_cheque_date,deposit_bill_bank_name,deposit_bill_payment_doc,deposit_bill_paid_status,deposit_bill_paid_description,deposit_bill_contract_id,issued_to_type,issued_to_id) VALUES ('$date3','$_POST[amountcurrency]','$_POST[amountpaid]','$_POST[paidbytype]','$_POST[paidbyid]','$_POST[paidname]','$_POST[paidphone]','$_POST[paidemail]','$_POST[paidmethod]','$_POST[chequeno]','$date4','$_POST[bankname]','$docupload','1','$_POST[payremark]','$_POST[contractid]','$_POST[issuedtype]','$_POST[issuedid]')";

       
      
      

      if(mysql_query($sqlnew,$link)){
        $last_id = mysql_insert_id();
        $sqlnewup = "UPDATE `contract_deposit` SET `deposit_bill_reciept_no`='#DP000". $last_id."' WHERE deposit_bill_id='".$last_id."'";
        mysql_query($sqlnewup,$link);
        echo '<span class="label label-success">Payment Details Added....... </span>';
      }
  
}
function daytodbformat($var){
 
      $date1 = str_replace('/', '-', $var);
      $date2 = gw_date('Y-m-d', gw_strtotime($date1));
      return $date2;
}
function uploadpdf(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
    if(($ext == "pdf" && $_FILES["uploaded_file"]["type"] == 'application/pdf') ){   
      $temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/uploads/paymentdoc/' . $newfilename);
    return $newfilename;
    }
    else{
      return $_POST['filename'];
    }
  }
  return '';
}

function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
} 

?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Deposit Payment</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Contract Deposit</li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
     
    <div class="box box-info">
      
      <!-- /.box-header -->
      <div class="box-body">
        <div class="col-md-6" >
         <select name="contractids" class="form-control" >
          <option value="">
            Select Contract
          </option>
          <?php 
          $billinfo = mysql_query("SELECT tbl_contract.* FROM tbl_contract ORDER BY tbl_contract.contract_id DESC",$link); 
      while($rowsnew = mysql_fetch_array($billinfo)){ 
      ?>
          <option value="<?php echo $rowsnew['contract_id']; ?>">
            <?php echo $rowsnew['contreact_ref_no']; ?>
          </option>
<?php } ?>
        </select>
      </div>

        
        <br>
        <div id="billdepositbodynew">
         
      


 
          
      </div>
      <div class="col-md-12" >
        <br>
      </div>

       
</div>
    </div>
      <!-- /.box-body -->




    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->

<!-- /.row -->
<script type="text/javascript">
  
function deleteBuilding(Id){
    var iAnswer = confirm("Are you sure you want to delete this Building ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/addbuildinglist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);


});
</script>


<script>

     

       $(document).ready(function() {




         $('body').on('change', '[name=paidbytype]', function(event){
            var paytype=$(this).val();
            if(paytype=='0'){
              $('.ownerrenter').hide();
              $('.ownerrenterinput').removeAttr('required');
              $('.others').show();
              $('.othersinput').attrttr('required','');

            }else if(paytype=='2'){
              $('.ownerrenter').show();
              $('.ownerrenterinput').attr('required','');
              $('.others').hide();
              $('.othersinput').removeAttr('required');
            }else if(paytype=='4'){
              $('.ownerrenter').show();
              $('.ownerrenterinput').attr('required','');
              $('.others').hide();
              $('.othersinput').removeAttr('required');
            }
         });


         $('body').on('click', '[name=paidmethod]', function(event){

            if ($(this).prop("checked")) {
              var paymethod = $(this).val();
            }
            if(paymethod=='cash'){
                $('.chequediv').hide();
                $('.checknoinput').removeAttr('required');
            }else if(paymethod=='cheque'){
                $('.chequediv').show();
                $('.checknoinput').attr('required','');
            }

         });

         $('body').on('change', '[name=paidbytype]', function(){
          var customertype = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/changeownerrenterdev.php"; ?>',
          
          data: {customertype : customertype},
          success: function(data){
            $('[name=paidbyid]').html(data);
           
          },
         
        });
        });


         $('body').on('change', '[name=contractids]', function(){
          
          var billid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/selectcontractidajax.php"; ?>',
          
          data: {billid : billid},
          success: function(data){
            $('#billdepositbodynew').html(data);
           
          },
         
        });
        });


         var pickerdateforpik = new Pikaday(
    {
        numberOfMonths: 2,
        field: document.getElementById('paydate'),
        format: 'DD/MM/YYYY',
        toString(date, format) {
            // you should do formatting based on the passed format,
            // but we will just return 'D/M/YYYY' for simplicity
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            formattedDate = [
            day < 10 ? '0' + day : day
            ,month < 10 ? '0' + month : month,
            year
           
          ].join('/');
            return formattedDate;
        },
        
    }
        //yearRange: [2000,2020]
    );

      var pickerdateforpiks = new Pikaday(
    {
        numberOfMonths: 2,
        field: document.getElementById('chequedate'),
        format: 'DD/MM/YYYY',
        toString(date, format) {
            // you should do formatting based on the passed format,
            // but we will just return 'D/M/YYYY' for simplicity
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            formattedDate = [
            day < 10 ? '0' + day : day
            ,month < 10 ? '0' + month : month,
            year
           
          ].join('/');
            return formattedDate;
        },
        
    }
        //yearRange: [2000,2020]
    );



       });






</script>

<?php include('../footer.php'); ?>

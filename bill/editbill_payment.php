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

if(isset($_POST['paybill']))
{
     
     if(isset($_FILES['uploaded_file']) && $_FILES['uploaded_file']['name']!=''){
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
      
      $sqlnew = "UPDATE `tbl_bills` SET `payment_date`='".$date3."',`amount_currency`='".$_POST['amountcurrency']."',`bill_amount_paid`='".$_POST['amountpaid']."',`balance_to_pay`='".$_POST['balancetopay']."',`amount_advance`='".$_POST['advanceamount']."',`Paid_by_type`='".$_POST['paidbytype']."',`paid_by_id`='".$_POST['paidbyid']."',`paid_by_name`='".$_POST['paidname']."',`paid_by_phone`='".$_POST['paidphone']."',`paid_by_email`='".$_POST['paidemail']."',`payment_method`='".$_POST['paidmethod']."',`check_no`='".$_POST['chequeno']."',`cheque_date`='".$date4."',`bank_name`='".$_POST['bankname']."',`payment_doc`='".$docupload."', `reciept_no`='".$_POST['recieptid']."', `bill_status`='1', `payment_remark`='".$_POST['payremark']."' WHERE bill_id='".$_GET['id']."'";

if(mysql_query($sqlnew,$link)){
  echo '<span class="label label-success">You have successfully Paid... Please <a href="'.WEB_URL.'bill/bill_payment_list.php">click here</a> to view Reciept</span>';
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
  <h1>Edit Payment</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Edit Payment</li>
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
         

        
        <br>
        <div id="billbodynew">
         
      


            <?php

if($_GET['id']!=NULL){
    $billid=$_GET['id'];
      $billinfo = mysql_query("SELECT tbl_bills.*,tbl_add_unit.* FROM tbl_bills LEFT JOIN tbl_add_unit ON tbl_bills.bill_unit_no = tbl_add_unit.uid WHERE tbl_bills.bill_id='".$billid."' ORDER BY reciept_no DESC",$link); 
      $rows = mysql_fetch_array($billinfo);
      $totalamount =$rows['total_amount'];
      $ownername= $rows['unit_owner_id'];
      $ownertype= $rows['unit_owner_type'];
      if($ownertype=="2")
          {

           $activeowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid='".$ownername."'");
                   $ownerdetails = mysql_fetch_array($activeowner);
          }
          else
          {
           $activedeveloper = mysql_query("SELECT tbl_add_admin.* FROM tbl_add_admin WHERE tbl_add_admin.aid='".$ownername."'");
                   $developerdetails = mysql_fetch_array($activedeveloper);
          }


      $activecontid = mysql_query("SELECT tbl_contract.* FROM tbl_contract WHERE tbl_contract.contract_entity_id='".$rows['uid']."' and tbl_contract.contract_status='1'");
      $activerowcont = mysql_fetch_array($activecontid);

      $contractrentername= $activerowcont['contract_current_renter_or_owner'];
      $contractownertype= $activerowcont['contract_current_o_or_r_type'];

      if($contractownertype=="4")
      {

       $activerenter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$contractrentername."'");
               $renterdetails = mysql_fetch_array($activerenter);
      }






      ?>

      <div class="box-body" style="background: white;">
               <h4 style="font-weight:600;">General Details</h4>
               
                  <div class="box box-info">
        <div class="box-body">
         
          
          <div class="form-group">
            <label>
              Unit :
            </label>
            <label>
              <?php echo $rows['unit_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Unit Type  :
            </label>
            <label>
              <?php echo $rows['unit_booking_type']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Unit code :
            </label>
            <label>
              <?php echo $rows['unitcode']; ?>
            </label>
          </div>
          <?php if($activerowcont['contract_id']!=null){  
            ?>
            <div class="form-group">
            <label>
              Contract Ref.No :
            </label>
            <label>
              <?php echo $activerowcont['contreact_ref_no']; ?>
            </label>
          </div>
            <?php
            if($activerowcont['contract_type']=="rent"){
            if($ownertype=="2")
            {
              ?>
            
          <div class="form-group">
            <label>
              Owner Name :
            </label>
            <label>
              <?php echo $ownerdetails['o_name']; ?>
            </label>
          </div>
        <?php } 
        else{
          ?>
 <div class="form-group">
            <label>
              Owner Name :
            </label>
            <label>
              <?php echo $developerdetails['name']; ?>
            </label>
          </div>

          <?php

        }

         if($contractownertype=="4")
            {
              ?>
            
          <div class="form-group">
            <label>
              Renter Name :
            </label>
            <label>
              <?php echo $renterdetails['r_full_name']; ?>
            </label>
          </div>
           
        <?php } ?>
                
          <?php 
        }
        else
          {
                ?>
<div class="form-group">

            <label>
              Owner Name :
            </label>
            <label>
              <?php echo $ownerdetails['o_name']; ?>
            </label>
          </div>
                <?php

               }
              }?>
          </div>

              </div>


            </div>





            <div class="box-body" style="background: white;">
                <h4 style="font-weight:600;">Reciept Details:</h4>
          
           
                  
          <div class="box box-info">

              <div class="box-body">


               <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    
                    
                    <!-- <th>Pay type</th> -->
                    <th>Bill Type</th>
                    <th>Amount</th>
                    
                  
                    
                  </tr>
                </thead>
                <tbody>
                  <?php
                  

        $resultallamounts = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='".$billid."'");

      $sum=0;
             while($rowut = mysql_fetch_array($resultallamounts)){

              
       //echo  $no= $outrow['outstanding_fare_amount'];
              
              $sum= gw_num($sum) + gw_num($rowut['fare_amount']);

                   ?>
                  
                  <tr>
      
       <!--<td><?php //echo $rowut['lead_ref_no']; ?></td>-->
       <tr>
       <td><?php if($rowut['bill_type_id']=='0'){echo 'Rent';}else{ echo $rowut['utility_master_name']; }?></td>
       <td><?php echo $rowut['fare_amount']; ?></td>
        
                     
                  </tr>
                <?php   
            }  ?>
      
          <tr>
            <td>
              Total Amount
            </td>
            <td>
              <?php echo $sum; ?>
            </td>
          </tr>       
                  
                </tbody>
              </table>
               
            </div>
          </div> 
        </div>
        
        
        
        
        
      <div class="box-body" style="background: white;">
          <h4 style="font-weight:600;">Payment details</h4>
          
            <div class="box box-info">

              <div class="box-body">
                  <form method="post" name="submitpaydetails" enctype="multipart/form-data">
                       <input name="billids" type="hidden" value="<?php echo $rows['bill_id']; ?>" >
                       <input name="filename" type="hidden" value="<?php echo $rows['payment_doc']; ?>" >

                        <div class="col-lg-12 col-xs-7">
                              <label>
                                Reciept No
                              </label>
                                <input type="hidden" name="recieptid" value="<?php echo '#RC000'.$rows['bill_id']; ?>" >
                                <?php echo $rows['reciept_no']; ?>
                             </div>


                      <div class="col-lg-3 col-xs-7">
                              <label>
                                Date
                              </label>
                    
                              <input value="<?php echo $rows['payment_date']; ?>" type="text" name="paymentdate" id="paydate" required="">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Currency
                              </label>
                    
                              <select name="amountcurrency" class="form-control" required="">
                                <option value="USD" <?php if( $rows['payment_date']=='USD'){echo 'selected';} ?>>
                                  USD
                                </option>
                              </select>
                             </div>


                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Amount Paid
                              </label>
                    
                              <input class="billamounttxppaid" value="<?php echo $rows['bill_amount_paid']; ?>" type="text" name="amountpaid" required="">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Balance to Pay
                              </label>
                    
                              <input value="<?php echo $rows['balance_to_pay']; ?>" type="text" name="balancetopay" required="">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Advance Amount
                              </label>
                    
                              <input value="<?php echo $rows['amount_advance']; ?>" type="text" name="advanceamount" required="">
                             </div>
                             
                            
                             
                              <div class="col-lg-3 col-xs-7" >
                              <label>
                               Paid By
                              </label>
                    
                              <select name="paidbytype" class="form-control" required="">
                                <option value=""> Select </option>
                                  <option value="2" <?php if($rows['Paid_by_type']=='2'){echo 'selected'; } ?>>
                                      Owner
                                  </option>
                                 
                                 
                                    <option value="4" <?php if($rows['Paid_by_type']=='4'){echo 'selected'; } ?>>
                                      Renter
                                  </option>
                                  
                                 
                                  <option value="0" <?php if($rows['Paid_by_type']=='0'){echo 'selected'; } ?> >
                                      Others
                                  </option>
                              </select>
                              
                              
                             </div>
                             
                             
                             <div  class="col-lg-3 col-xs-7 ownerrenter">
                              <label>
                               Select
                              </label>
                    
                              <select  name="paidbyid" class="form-control ownerrenterinput">

                                <?php 
                                if($rows['Paid_by_type']=='2'){

                                  $activeowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner");
                                   while($ownern= mysql_fetch_array($activeowner)){
                                      if(gw_eq($ownern["ownid"],$rows['paid_by_id']))
                                      {
                                        $select1='selected';
                                      }else{
                                        $select1='';
                                      }
                                      echo '<option value="'.$ownern["ownid"].'" '.$select1.'>'.$ownern["o_name"].'</option>';
                                    }

                                }elseif($rows['Paid_by_type']=='4') {
                                     $activedeveloper = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent");
                                    while($rentern= mysql_fetch_array($activedeveloper)){
                                      if(gw_eq($ownern["ownid"],$rows['paid_by_id']))
                                      {
                                        $select2='selected';
                                      }else{
                                        $select2='';
                                      }
                                      echo '<option value="'.$rentern['rid'].'" '.$select2.'>'.$rentern['rl_name'].'</option>';
                                    }
                  
                                }
                                  ?>
                                    
                              </select>
                              
                              
                             </div>
                             
                              <div  class="col-lg-3 col-xs-7 others">
                              <label>
                                Name
                              </label>
                    
                              <input value="<?php echo $rows['paid_by_name']; ?>" class="othersinput"  type="text" name="paidname">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7 others">
                              <label>
                                Phone
                              </label>
                    
                              <input value="<?php echo $rows['paid_by_phone']; ?>" class="othersinput" type="text" name="paidphone">
                             </div>
                             
                             <div  class="col-lg-3 col-xs-7 others">
                              <label>
                                Email
                              </label>
                    
                              <input value="<?php echo $rows['paid_by_email']; ?>" class="othersinput" type="text" name="paidemail">
                             </div>
                             
                             <div class="col-lg-12 col-xs-7">
                              <label >
                                Payment Method
                              </label>
                              <div class="radio">
                                <label style="line-height: 3;">
                                  <input value="cash" <?php if($rows['payment_method']=='cash'){echo 'checked'; } ?> type="radio" name="paidmethod" required="">
                                cash</label>
                              </div>
                              <div class="radio">
                                <label style="line-height: 3;">
                                <input <?php if($rows['payment_method']=='cheque'){echo 'checked'; } ?> value="cheque" type="radio" name="paidmethod" required="">Cheque
                                </label>
                              </div>
                             </div>
                             <div class="chequediv">
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Cheque No
                              </label>
                    
                              <input value="<?php echo $rows['check_no']; ?>" type="text" name="chequeno" class="checknoinput">
                             </div>

                              <div class="col-lg-3 col-xs-7">
                              <label>
                                Cheque Date
                              </label>
                    
                              <input value="<?php echo $rows['cheque_date']; ?>" type="text" class="checknoinput" id="chequedate" name="chequedate" id="checkdates">
                             </div>

                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Bank Name
                              </label>
                    
                              <input value="<?php echo $rows['bank_name']; ?>" type="text" class="checknoinput" name="bankname" id="bankname">
                             </div>

                           </div>



                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Document
                              </label>
                    
                              <input id="filewidthnn" type="file" name="uploaded_file">
                              <?php if($rows['payment_doc']!=''){ ?>
                                  <a target="_blank" href="<?php echo WEB_URL.'uploads/paymentdoc/'.$rows['payment_doc']; ?>"> View File </a>
                              <?php  }else{
                                  echo 'No files uploaded..';
                              }
                               ?>
                            
                             </div>

                             
                                

                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Remark
                              </label>
                    
                              <textarea name="payremark">
                                 <?php echo $rows['payment_remark']; ?>
                              </textarea>
                             </div>
                             
                              <div class="col-lg-3 col-xs-7">
                             <label></label>
                    
                              <input class="paybtncust" type="submit" name="paybill" value="Pay">
                             </div>
                             
                   </form>          
                             
              </div>
          </div>
      </div>
        
        

    
<?php }else{ ?>

   <div class="col-md-12" style="background: white;">
      Please Select a Bill...
   </div>

<?php }

?>





 
          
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

     var paytype1='<?php echo $rows['Paid_by_type']; ?>';
            if(paytype1=='0'){
              $('.ownerrenter').hide();
              $('.ownerrenterinput').removeAttr('required');
              $('.others').show();
              $('.othersinput').attr('required','');

            }else if(paytype1=='2'){
              $('.ownerrenter').show();
              $('.ownerrenterinput').attr('required','');
              $('.others').hide();
              $('.othersinput').removeAttr('required');
            }else if(paytype1=='4'){
              $('.ownerrenter').show();
              $('.ownerrenterinput').attr('required','');
              $('.others').hide();
              $('.othersinput').removeAttr('required');
            }

            var paymethod1='<?php echo $rows['payment_method']; ?>';
            if(paymethod1=='cash'){
                $('.chequediv').hide();
                $('.checknoinput').removeAttr('required');
            }else if(paymethod1=='cheque'){
                $('.chequediv').show();
                $('.checknoinput').attr('required','');
            }
 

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



          $('.billamounttxppaid').keyup(function () {
 
    // initialize the sum (total price) to zero
   // alert("1");
    var paidamnt = Number($(this).val());
    var billamounts=Number('<?php echo $totalamount; ?>');
    // we use jQuery each() to loop through all the textbox with 'price' class
    // and compute the sum for each loop
    
    var balancetopay = '0';
    var advnceamnt = '0';
    if(paidamnt<billamounts) {
      
      balancetopay = Number(billamounts)-Number(paidamnt);
      advnceamnt='0';
      $('[name=balancetopay]').val(balancetopay);
      $('[name=advanceamount]').val('0');
    }else{
      advnceamnt = Number(paidamnt)-Number(billamounts);
      balancetopay='0';
      $('[name=advanceamount]').val(advnceamnt);
      $('[name=balancetopay]').val('0');

    }
    // set the computed value to 'totalPrice' textbox
    
   // $('[name=balancetopay]').val(balancetopay);
    // $('[name=advanceamount]').val(advnceamnt);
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

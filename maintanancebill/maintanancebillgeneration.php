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
      
      $sqlnew = "UPDATE `maintanance_bill` SET `m_bill_paid_date`='".$date3."',`m_bill_amount_currency`='".$_POST['amountcurrency']."',`m_bill_amount_paid`='".$_POST['amountpaid']."',`m_bill_balance_to_pay`='".$_POST['balancetopay']."',`m_bill_amount_advance`='".$_POST['advanceamount']."',`m_bill_paid_by_type`='".$_POST['paidbytype']."',`m_bill_paid_by_id`='".$_POST['paidbyid']."',`m_bill_paid_by_name`='".$_POST['paidname']."',`m_bill_paid_by_phone`='".$_POST['paidphone']."',`m_bill_paid_by_email`='".$_POST['paidemail']."',`m_bill_paymant_method`='".$_POST['paidmethod']."',`m_bill_cheque_no`='".$_POST['chequeno']."',`m_bill_cheque_date`='".$date4."',`m_bill_bank_name`='".$_POST['bankname']."',`m_bill_payment_doc`='".$docupload."', `m_bill_reciept_no`='".$_POST['recieptid']."', `m_bill_paid_status`='1', `m_bill_paid_description`='".$_POST['payremark']."',`m_bill_late_fee`='".$_POST['latepaidamnt']."' WHERE m_bill_id='".$_POST['billids']."'";

if(mysql_query($sqlnew,$link)){
  echo '<span class="label label-success">You have successfully Paid... Please <a href="'.WEB_URL.'maintanancebill/maintanance_bill_list.php">click here</a> to view Reciept</span>';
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

$billyear='';
       
       $billcomplex='';
       $billusrtype='';
       $billuserid='';
       $billdescription='';
       $billamount='';
       $billmaintanancestatus='';
       $bildate='';
       $billtitle='';
       $mbillid='';


       $mpaiddate='';
       $mpaidcurrency='';
       $mpaidamountpaid='0';
       $mlatecharge='0';
       $mbalancetopay='0';
       $madvanceamount='0';
       $mpaidbytype='';
       $mpaiduser_id='';
       $mpaymethod='';
       $mcheqno='';
       $mcheqdate='';
       $mbankname='';
       $mdoc='';
       $mremark='';
       $mpaidname='';
       $mpaidphone='';
       $mpaidemail='';
       $docnamepay = '';

if(isset($_POST['submitmainbill']))
{


      $date1 = str_replace('/', '-', $_POST['billdate']);
      $billdate= gw_date('Y-m-d', gw_strtotime($date1));
      $billtitle= $_POST['title'];
     
     $billyear=$_POST['yearm'];
     $billtype='maintenance';
     $billcomplex=$_POST['building_id'];
     $billusrtype=$_POST['m_bill_user_type'];
     $billuserid=$_POST['m_bill_user_id'];
     $billdescription=$_POST['billdescription'];
     $billamount=$_POST['amount'];
     $billmaintanancestatus=$_POST['billmaintanancestatus'];

      if($_POST['m_bill_id']==''){

      

  $insertbillsql = "INSERT INTO `maintanance_bill`(`m_bill_date`, `m_bill_year`, `m_bill_type`, `m_bill_complex`, `m_bill_user_type`, `m_bill_user_id`, `m_bill_description`, `m_bill_amount`, `m_bill_maintanance_status`,`m_bill_title`) VALUES ('$billdate','$billyear','$billtype','$billcomplex','$billusrtype','$billuserid','$billdescription','$billamount','$billmaintanancestatus','$billtitle')";
  echo $insertbillsql;
    if(mysql_query($insertbillsql,$link)){
      $lastid = mysql_insert_id();
      $upmbill="UPDATE maintanance_bill SET m_bill_reference_no = 'MB000".$lastid."' WHERE m_bill_id='$lastid'";
      mysql_query($upmbill,$link);
    }

  }else{
      $updatembill="UPDATE maintanance_bill SET m_bill_date = '$billdate',m_bill_year='$billyear',m_bill_complex='$billcomplex',m_bill_user_type='$billusrtype',m_bill_user_id='$billuserid',m_bill_description='$billdescription',m_bill_amount='$billamount',m_bill_maintanance_status='$billmaintanancestatus',m_bill_title='$billtitle' WHERE m_bill_id='".$_POST['m_bill_id']."'";
      mysql_query($updatembill,$link);
  }
    
    $url = WEB_URL . 'maintanancebill/maintanance_bill_list.php?m=add';
    header("Location: $url");

}
?>



<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Bill Generation</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Bill Generation</li>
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
      
    
      
      <div class="">
         <div class="row">
        
       <?php 
       if(isset($_GET['id'])){
       $resultm = mysql_query("SELECT maintanance_bill.* FROM maintanance_bill  WHERE m_bill_id='".$_GET['id']."'",$link);
        $rowm = mysql_fetch_array($resultm); 
        $billyear=$rowm['m_bill_year'];
       $bildate = $rowm['m_bill_date'];
       $billcomplex=$rowm['m_bill_complex'];
       $billusrtype=$rowm['m_bill_user_type'];
       $billuserid=$rowm['m_bill_user_id'];
       $billdescription=$rowm['m_bill_description'];
       $billamount=$rowm['m_bill_amount'];
       $billmaintanancestatus=$rowm['m_bill_maintanance_status'];
       $billtitle =$rowm['m_bill_title'];
       $mbillid =$rowm['m_bill_id'];
        
      }
          ?>

          <form action="" name="myform" id="myform" method="post">
            <input type="hidden" name="m_bill_user_type" value="<?php echo $billusrtype; ?>" id="m_bill_user_type">
            <input type="hidden" name="m_bill_id" value="<?php echo $mbillid; ?>" id="m_bill_user_type">
            <div class="box-body" style="background: white;">
               <h4 style="font-weight:600;">Bill Details</h4>
 
               <div class="form-group">
                <label>
                  Complex
                </label>

                 <select id="buildingselect" name="building_id" class="form-control" required="required">
                          <option value="">-- Select Complex--</option>
                            <?php
                            $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                              while($buildrow = mysql_fetch_array($buildings)){ ?>
                              <option value="<?= $buildrow['bldid'] ?>" <?php if(gw_eq($buildrow['bldid'],$billcomplex)){echo 'selected';} ?> ><?= $buildrow['name'] ?></option>
                            <?php
                              }
                              ?>
                  </select>
                </div>
                <div class="col-lg-12 col-xs-7" id="ownerordeveloperdiv">

                    <?php
                    if($billcomplex!=''){
                      $allbuild = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info WHERE tbl_add_building_info.bldid = '".$billcomplex."'",$link);

                      $rowbld=mysql_fetch_object($allbuild);
                      if($rowbld->ownername!='0'){
                        $developer = mysql_query("SELECT tbl_add_admin.* FROM tbl_add_admin WHERE tbl_add_admin.aid = '".$rowbld->ownername."'",$link);
                        $rowdev=mysql_fetch_object($developer);
                        ?>
                         <div class="col-lg-4 col-xs-7">
                          <div class="headdev">
                            <input type="radio" data-usertype="1" value="<?php echo $rowdev->aid; ?>" name="m_bill_user_id" <?php if(gw_eq($rowdev->aid,$billuserid) && $billusrtype=='1'){echo 'checked';} ?>>

                            Developer
                          </div>
                          <div class="detaildev">
                            <?php echo $rowdev->name; ?>
                          </div>
                          <div class="detaildev">
                            <?php echo $rowdev->email; ?>
                          </div>
                          <div class="detaildev">
                            <?php echo $rowdev->contactno; ?>
                          </div>
                         </div>
                      <?php
                        }else{

                        }

                      if($rowbld->current_owner_id!='0'){
                        $owner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid = '".$rowbld->current_owner_id."'",$link);
                          
                        $rowow=mysql_fetch_object($owner); ?>
                          <div class="col-lg-4 col-xs-7">
                          <div class="headdev">
                            <input type="radio" data-usertype="2" name="m_bill_user_id" value="<?php echo $rowow->ownid; ?>" <?php if(gw_eq($rowow->ownid,$billuserid) && $billusrtype=='2'){echo 'checked';} ?>>
                            Owner
                          </div>
                          <div class="detaildev">
                            <?php echo $rowow->o_name; ?>
                          </div>
                          <div class="detaildev">
                            <?php echo $rowow->o_email; ?>
                          </div>
                          <div class="detaildev">
                            <?php echo $rowow->o_contact; ?>
                          </div>
                         </div>
                      <?php

                      } }?>


                </div>
                <div class="form-group">
                <label>
                  Year
                </label>

                 <select id="yearm" name="yearm" class="form-control" required="required">
                          <option value="">-- Select Year--</option>
                            <?php
                              $years =gw_date('Y');
                              for($i=gw_num($years)-20; gw_num($i)<gw_num($years)+20; $i++){ ?>
                                  <option value="<?php echo $i; ?>" <?php if(gw_eq($i,$billyear)){echo 'selected';} ?>>
                                    <?php echo $i; ?>
                                  </option>
                           <?php   }
                              ?>
                  </select>
                </div>

                

                <div class="form-group">
                  <label>
                    Date
                  </label>
                  <input value="<?php echo $bildate; ?>" class="form-control" type="text" name="billdate" id="datebill">
                </div>

                <div class="form-group">
                  <label>
                    Title
                  </label>
                  <input value="<?php echo $billtitle; ?>" class="form-control" type="text" name="title" required="">
                </div>

              <div class="form-group">
                  <label>
                    Total Maintenance Charge
                  </label>
                  <input value="<?php echo $billamount; ?>" class="form-control" type="text" name="amount" required="">
              </div> 

              <div class="form-group">
                  <label>
                    Description
                  </label>
                  <textarea class="form-control" name="billdescription">
                    <?php echo $billdescription; ?>
                  </textarea>
              </div>  

              <div class="form-group">
                  <label>
                    Maintenance Status
                  </label>
                  <select name="billmaintanancestatus" class="form-control">
                    <option value="0" <?php if('0'==$billmaintanancestatus){echo 'selected';} ?>>
                      Open
                    </option>
                    <option value="1" <?php if('1'==$billmaintanancestatus){echo 'selected';} ?>>
                      Closed
                    </option>
                  </select>
              </div> 

               <div class="form-group clear pull-right">
                  
                  <input type="submit" class="btn btn-primary" name="submitmainbill" value="Submit">

              </div> 
              
              
          </form>
        
        

        
        <br>
        
 
 
      
      <div class="col-md-12" >
        <br>
      </div>

       

    </div>
      <!-- /.box-body -->




    
    <!-- /.box -->
  
  <!-- /.col -->
</div>
<!--Second form starts ---->

<?php if($billmaintanancestatus=='1') { 
      if($rowm['m_bill_paid_status']=='1'){
       $mpaiddate=$rowm['m_bill_paid_date'];
       $mpaidcurrency=$rowm['m_bill_amount_currency'];
       $mpaidamountpaid=$rowm['m_bill_amount_paid'];
       $mlatecharge=$rowm['m_bill_late_fee'];
       $mbalancetopay=$rowm['m_bill_balance_to_pay'];
       $madvanceamount=$rowm['m_bill_amount_advance'];
       $mpaidbytype=$rowm['m_bill_paid_by_type'];
       $mpaiduser_id=$rowm['m_bill_paid_by_id'];
       $mpaymethod=$rowm['m_bill_paymant_method'];
       $mcheqno=$rowm['m_bill_cheque_no'];
       $mcheqdate=$rowm['m_bill_cheque_date'];
       $mbankname=$rowm['m_bill_bank_name'];
       $mdoc=$rowm['m_bill_payment_doc'];
       $mremark=$rowm['m_bill_paid_description'];
       $mpaidname=$rowm['m_bill_paid_by_name'];
       $mpaidphone=$rowm['m_bill_paid_by_phone'];
       $mpaidemail=$rowm['m_bill_paid_by_email'];
       $docnamepay=$rowm['m_bill_payment_doc']; ?>

       <script>
        $(document).ready(function(){
          var paytype1='<?php echo $mpaidbytype; ?>';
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

            var paymethod1='<?php echo $mpaymethod; ?>';
            if(paymethod1=='cash'){
                $('.chequediv').hide();
                $('.checknoinput').removeAttr('required');
            }else if(paymethod1=='cheque'){
                $('.chequediv').show();
                $('.checknoinput').attr('required','');
            }
          });
       </script>

   <?php  }

 


?>



      <div class="">
         <div class="row">

            <div class="box-body" style="background: white;">
          <h4 style="font-weight:600;">Payment details</h4>
          
            <div class="box box-info">

              <div class="box-body">
                  <form method="post" name="submitpaydetails" enctype="multipart/form-data">
                       <input name="billids" type="hidden" value="<?php echo $mbillid; ?>" >
                        <input name="filename" type="hidden" value="<?php echo $docnamepay; ?>" >
                       

                        <div class="col-lg-12 col-xs-7">
                              <label>
                                Reciept No
                              </label>
                                <input type="hidden" name="recieptid" value="<?php echo '#MR000'.$mbillid; ?>" >
                                <?php echo '#MR000'.$mbillid; ?>
                             </div>


                      <div class="col-lg-3 col-xs-7">
                              <label>
                                Date
                              </label>
                    
                              <input type="text" name="paymentdate" id="paydate" required="" value="<?php echo $mpaiddate ;?>">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Currency
                              </label>
                    
                              <select name="amountcurrency" class="form-control" required="">
                                <option value="USD" <?php if($mpaidcurrency=='USD'){ echo 'selected'; } ?>>
                                  USD
                                </option>
                              </select>
                             </div>


                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Amount Paid
                              </label>
                    
                              <input type="text" id="billamounttxppaid" class="billamounttxppaid" name="amountpaid" required="" value="<?php echo $mpaidamountpaid ;?>">
                             </div>

                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Late Pay Charge
                              </label>
                    
                              <input type="text" class="billamounttxppaid" id="latepaidamnt" value="<?php echo $mlatecharge; ?>" name="latepaidamnt" required="" value="<?php echo $mlatecharge ;?>">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Balance to Pay
                              </label>
                    
                              <input type="text" name="balancetopay" required="" value="<?php echo $mbalancetopay ;?>">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Advance Amount
                              </label>
                    
                              <input type="text" name="advanceamount" required="" value="<?php echo $madvanceamount ;?>">
                             </div>
                             
                            
                             
                              <div class="col-lg-3 col-xs-7" >
                              <label>
                               Paid By
                              </label>
                    
                              <select name="paidbytype" class="form-control" required="">
                                <option value=""> Select </option>
                                  <option value="2" <?php if($mpaidbytype=='2'){echo 'selected'; } ?>>
                                      Owner
                                  </option>
                                 
                                 
                                    <option value="4" <?php if($mpaidbytype=='4'){echo 'selected'; } ?>>
                                      Renter
                                  </option>
                                  
                                 
                                  <option value="0" <?php if($mpaidbytype=='0'){echo 'selected'; } ?>>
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
                                if($mpaidbytype=='2'){

                                  $activeowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner");
                                   while($ownern= mysql_fetch_array($activeowner)){
                                      if(gw_eq($ownern["ownid"],$mpaiduser_id))
                                      {
                                        $select1='selected';
                                      }else{
                                        $select1='';
                                      }
                                      echo '<option value="'.$ownern["ownid"].'" '.$select1.'>'.$ownern["o_name"].'</option>';
                                    }

                                }elseif($mpaidbytype=='4') {
                                     $activedeveloper = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent");
                                    while($rentern= mysql_fetch_array($activedeveloper)){
                                      if(gw_eq($ownern["ownid"],$mpaiduser_id))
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
                    
                              <input class="othersinput"  type="text" name="paidname" value="<?php echo $mpaidname ;?>">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7 others">
                              <label>
                                Phone
                              </label>
                    
                              <input class="othersinput" type="text" name="paidphone" value="<?php echo $mpaidphone ;?>">
                             </div>
                             
                             <div  class="col-lg-3 col-xs-7 others">
                              <label>
                                Email
                              </label>
                    
                              <input class="othersinput" type="text" name="paidemail" value="<?php echo $mpaidemail ;?>">
                             </div>
                             
                             <div class="col-lg-12 col-xs-7">
                              <label >
                                Payment Method
                              </label>
                              <div class="radio">
                                <label style="line-height: 3;">
                                  <input value="cash" type="radio" name="paidmethod" required="" <?php if($mpaymethod=='cash'){echo 'checked'; } ?>>
                                cash</label>
                              </div>
                              <div class="radio">
                                <label style="line-height: 3;">
                                <input value="cheque" type="radio" name="paidmethod" required="" <?php if($mpaymethod=='cheque'){echo 'checked'; } ?>>Cheque
                                </label>
                              </div>
                             </div>
                             <div class="chequediv">
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Cheque No
                              </label>
                    
                              <input type="text" name="chequeno" class="checknoinput" value="<?php echo $mcheqno ;?>">
                             </div>

                              <div class="col-lg-3 col-xs-7">
                              <label>
                                Cheque Date
                              </label>
                    
                              <input type="text" class="checknoinput" id="chequedate" name="chequedate" id="checkdates" value="<?php echo $mcheqdate ;?>">
                             </div>

                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Bank Name
                              </label>
                    
                              <input type="text" class="checknoinput" name="bankname" id="bankname" value="<?php echo $mbankname ;?>">
                             </div>

                           </div>



                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Document
                              </label>
                    
                              <input id="filewidthnn" type="file" name="uploaded_file">
                              <?php if($docnamepay!=''){ ?>
                                  <a target="_blank" href="<?php echo WEB_URL.'uploads/paymentdoc/'.$docnamepay; ?>"> View File </a>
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
                                <?php echo $mremark; ?>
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

         </div>
       </div>

<?php } ?>











</div>





</div>
</div>
<!-- /.row -->
<script type="text/javascript">
  

$(document).ready(function(){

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

  var pickerdateforpiks = new Pikaday(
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

        var pickermdate = new Pikaday(
    {
        numberOfMonths: 2,
        field: document.getElementById('datebill'),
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

        $('body').on('change', '#buildingselect', function(){
          var buildid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/ajaxsownerdevformfield.php"; ?>',
          
          data: {buildid : buildid},
          success: function(data){
            $('#ownerordeveloperdiv').html(data);
           
          },
         
        });
        });
      
      });

   $('#searchunit').on('click', function () {
    var unitid = $('#unitselect').val();
   // var fdate = $('#fdate').val();
   // var tdate = $('#tdate').val();
 //  alert(fdate);
    $.ajax({
        type:'POST',
        url : '<?php echo WEB_URL."ajax_utilitybill.php"; ?>',
        data: {unitid : unitid},
        success : function(response) {

          $("#billutilitylist").html(response);
           // data = response;
           // return response;
        },
        error: function() {
            alert('Error occured');
        }
    });
    });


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

  $('body').on('click', '[name=m_bill_user_id]', function(){
  
          if($(this).is(':checked')){
            var usertype = $(this).attr('data-usertype');
            
            $('[name=m_bill_user_type]').val(usertype);
          }
          
          
        
        });






   

   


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
    var paidamnt = Number($('#billamounttxppaid').val());
    var totalamnt=Number('<?php echo $billamount; ?>');
    // we use jQuery each() to loop through all the textbox with 'price' class
    // and compute the sum for each loop
    
    var balancetopay = '0';
    var advnceamnt = '0';
    var latepaidamnt = $('#latepaidamnt').val();
    billamounts = Number(totalamnt)+Number(latepaidamnt);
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



       });


</script>



<?php include('../footer.php'); ?>

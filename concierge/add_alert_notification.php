<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "concierge/add_alert_notification.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$an_mtps = array('1' => 'Alerts','2' => 'Notification');
$an_pty = array('1' => 'Low','2' => 'Medium','3' => 'High');

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$an_id='';
$an_complex='';
$an_subdivision='';
$an_unit='';
$an_owner='';
$an_msg_type=1;
$an_subject='';
$an_message='';
$an_priority=1;
$updated_at=gw_date("Y-m-d H:i:s");
$owner_email='';
$unit_owner_type='';

$headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
$headers.= "MIME-Version: 1.0\r\n";
$logo = WEB_URL."img/286-x-98.png";

if(isset($_POST['an_complex'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();

    if(isset($_POST['an_msg_type']) && $_POST['an_msg_type']) { } else {
      $_POST['an_msg_type'] = 1;
    }

    if(isset($_POST['an_owner']) && $_POST['an_owner']) { } else {
      $_POST['an_owner'] = 0;
    }

    if(isset($_POST['an_complex']) && $_POST['an_complex']) { } else {
      $_POST['an_complex'] = 0;
    }

    if(isset($_POST['an_subdivision']) && $_POST['an_subdivision']) { } else {
      $_POST['an_subdivision'] = 0;
    }

    if(isset($_POST['an_unit']) && $_POST['an_unit']) { } else {
      $_POST['an_unit'] = 0;
    }

    if(isset($_POST['an_priority']) && $_POST['an_priority']) { } else {
      $_POST['an_priority'] = 0;
    }

    // print_r($ckn_code);
    // echo "<br>";
    // echo $an_code;
    // print_r($n_code);
    // die();


    if($_POST['an_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Alerts and Notification'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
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

        $sqlquery= "INSERT INTO concierge_alerts_notification(an_complex,an_subdivision,an_unit,an_owner,an_msg_type,an_subject,an_message,an_priority,created_user_type,created_user,updated_at) values('$_POST[an_complex]','$_POST[an_subdivision]','$_POST[an_unit]','$_POST[an_owner]','$_POST[an_msg_type]','$_POST[an_subject]','$_POST[an_message]','$_POST[an_priority]','$created_user_type','$created_user','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();  

            $to1 = $_POST['owner_email'];
            $to_x = "teamadsdev5@gmail.com";

            $subject = $_POST['an_subject'];
            $msaggg = $_POST['an_message'];

            $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                <div style="padding: 20px;background-color: #000;color: white;">
                    <h2 style="color: white;margin-top: 0px;">'.$subject.'</h2>
                    '.$msaggg.'

                    <p></p>
                    <p>Thanks & Regards,</p>
                    <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
                </div>
            </div>';            

            if(mail($to_x,$subject,$txt,$headers)) { }
            
            if(mail($to1,$subject,$txt,$headers)) { 
                $msg="Mail Send Successfully";
            } else {
                $msg="Added Successfully";
            }

            // $msg="Added Successfully";
            $a_url = WEB_URL . 'concierge/alert_notification_list.php?m=add';
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Alerts and Notification'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE concierge_alerts_notification SET an_complex = '$_POST[an_complex]', an_subdivision = '$_POST[an_subdivision]', an_unit = '$_POST[an_unit]',an_owner='$_POST[an_owner]',an_msg_type='$_POST[an_msg_type]',an_subject='$_POST[an_subject]',an_message='$_POST[an_message]',an_priority='$_POST[an_priority]',updated_at='$updated_at' WHERE an_id='$_POST[an_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $to1 = $_POST['owner_email'];

            $subject = $_POST['an_subject'];
            $msaggg = $_POST['an_message'];

            $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                <div style="padding: 20px;background-color: #000;color: white;">
                    <h2 style="color: white;margin-top: 0px;">'.$subject.'</h2>
                    '.$msaggg.'

                    <p></p>
                    <p>Thanks & Regards,</p>
                    <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
                </div>
            </div>';            

            if(mail($to1,$subject,$txt,$headers)) { 
                $msg="Mail Send Successfully";
            } else {
                $msg="Updated Successfully";
            }

            // $msg="Updated Successfully";
            $a_url = WEB_URL . 'concierge/alert_notification_list.php?m=up';
            header("Location: $a_url");
        } else {
            $msg="Error in Update";
        }
    }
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


if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM concierge_alerts_notification WHERE an_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $an_id=$rowcheck['an_id'];
  $an_complex=$rowcheck['an_complex'];
  $an_subdivision=$rowcheck['an_subdivision'];
  $an_unit=$rowcheck['an_unit'];
  $an_owner=$rowcheck['an_owner'];
  $an_msg_type=$rowcheck['an_msg_type'];
  $an_subject=$rowcheck['an_subject'];
  $an_message=$rowcheck['an_message'];
  $an_priority=$rowcheck['an_priority'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = WEB_URL . "concierge/add_alert_notification.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Alerts and Notification</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Send Alerts or Notification</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "concierge/alert_notification_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_seq_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="an_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" id="an_id" name="an_id" value="<?php echo $an_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_seq_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Alerts and Notification Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_seq_sec1" id="gj_seq_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-12">
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="an_complex">Complex :</label>

                                  <select name="an_complex" id="an_complex">
                                      <option value="0"> Select Complex</option>
                                      <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                                      while($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                          <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if(gw_eq($an_complex , $row_cpomplex['bldid'])){echo 'selected';}?> > <?php echo $row_cpomplex['name']; ?> </option>
                                      <?php } ?>
                                  </select>                  
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="an_subdivision">Sub Division :</label>

                                  <select name="an_subdivision" id="an_subdivision">
                                      <option value="0"> Select Sub Division</option>
                                  </select>     

                                  <input type="hidden" name="an_subdivision_hdn" value="<?php echo $an_subdivision; ?>" class="gj_an_subdivision_hdn">             
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="an_unit">Unit :</label>

                                  <select name="an_unit" id="an_unit">
                                      <option value="0"> Select Unit</option>
                                  </select>          

                                  <input type="hidden" name="an_unit_hdn" value="<?php echo $an_unit; ?>" class="gj_an_unit_hdn">            
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="an_owner">Owner :</label>

                                  <input type="text" readoany name="an_owner_hdn" id="an_owner_hdn" value="">      

                                  <input type="hidden" name="an_owner" value="<?php echo $an_owner; ?>" class="gj_an_owner"> 

                                  <input type="hidden" name="owner_email" value="<?php echo $owner_email; ?>" class="gj_an_owner_email">  
                                                 
                                  <input type="hidden" name="unit_owner_type" value="<?php echo $unit_owner_type; ?>" class="gj_unit_owner_type">                 
                                  <input type="hidden" readoany name="an_contract_hdn" id="an_contract_hdn" value="">      

                                  <input type="hidden" name="an_contract" value="<?php echo $an_contract; ?>" class="gj_an_contract">
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="an_msg_type">Message Type :</label>

                                  <select name="an_msg_type" id="an_msg_type">
                                      <option value="0"> Select Type</option>

                                      <?php foreach ($an_mtps as $pmt_key => $pmt_value) {
                                        if(gw_eq($pmt_key , $an_msg_type)) {
                                          echo '<option selected value="'.$pmt_key.'">'.$pmt_value.'</option>';
                                        } else {
                                          echo '<option value="'.$pmt_key.'">'.$pmt_value.'</option>';
                                        }
                                      } ?>
                                  </select>            
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="an_subject">Subject :</label>

                                  <input type="text" name="an_subject" id="an_subject" value="<?php echo $an_subject; ?>">    
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="an_priority">Priority :</label>

                                  <?php foreach ($an_pty as $pty_key => $pty_value) {
                                    if(gw_eq($pty_key , $an_priority)) {
                                      echo '<span class="gj_prio_spn gj_prio_'.$pty_key.'">
                                        <input type="radio" checked name="an_priority" value="'.$pty_key.'" id="gj_prio_'.$pty_key.'" class="gj_an_priority">
                                        <span class="gj_prio_val_spn" for="gj_prio_'.$pty_key.'">'.$pty_value.'</span>
                                      </span>';
                                    } else {
                                      echo '<span class="gj_prio_spn gj_prio_'.$pty_key.'">
                                        <input type="radio" name="an_priority" value="'.$pty_key.'" id="gj_prio_'.$pty_key.'" class="gj_an_priority">
                                        <span class="gj_prio_val_spn" for="gj_prio_'.$pty_key.'">'.$pty_value.'</span>
                                      </span>';
                                    }
                                  } ?>        
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_an_message_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Message';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_an_message_sec">
                          <div class="col-xs-12 form-group">
                            <label>Message :</label>

                            <textarea name="an_message" class="gj_an_message"><?php echo $an_message; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>  

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_an_submit_but btn btn-success">Send Message</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->        
        </form>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>
<style>
  input,select,textarea{
    width: 100%;
  }

</style>

<script type="text/javascript">
    $('body').on('change', '#an_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#an_subdivision').html(data);         
          },       
        });
    });

    $('body').on('change', '#an_subdivision', function(){
        var complex = $('#an_complex').val();
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#an_unit').html(data);         
          },       
        });
    });

    $('body').on('change', '#an_unit', function(){
        var complex = $('#an_complex').val();
        var subdivis = $('#an_subdivision').val();
        var unit = $(this).val();
        
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."concierge/ajax_concierge.php"; ?>',
          dataType:"json",
          data: {complex : complex, subdivis : subdivis, unit : unit, type : 'get_pm_con_own'},
          success: function(data){
            if(data['error'] == 1) {
              $('#an_contract_hdn').val(data['contract_ID']);
              $('.gj_an_contract').val(data['contract_id']);
              $('#an_owner_hdn').val(data['owner_name']);
              $('.gj_an_owner').val(data['owner_id']);
              $('.gj_an_owner_email').val(data['owner_email']);
              $('.gj_unit_owner_type').val(data['unit_owner_type']);
            }         
          },       
        });
    });

    if($('#an_complex').val()) {
      var buildid = $('#an_complex').val();
      var floor = '';
      var unit = '';

      if($('.gj_an_subdivision_hdn').val()) {
        floor = $('.gj_an_subdivision_hdn').val();
      }

      if($('.gj_an_unit_hdn').val()) {
        unit = $('.gj_an_unit_hdn').val();
      }


      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#an_subdivision').html(data);      

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit, all : 'all'},
            success: function(data){
              $('#an_unit').html(data);  

              $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL."concierge/ajax_concierge.php"; ?>',
                dataType:"json",
                data: {complex : buildid, subdivis : floor, unit : unit, type : 'get_pm_con_own'},
                success: function(data){
                  if(data['error'] == 1) {
                    $('#an_contract_hdn').val(data['contract_ID']);
                    $('.gj_an_contract').val(data['contract_id']);
                    $('#an_owner_hdn').val(data['owner_name']);
                    $('.gj_an_owner').val(data['owner_id']);
                    $('.gj_an_owner_email').val(data['owner_email']);
                    $('.gj_unit_owner_type').val(data['unit_owner_type']);
                  }         
                },       
              });       
            },       
          });
        },       
      });
    }
</script>


<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_an_message').summernote({
        placeholder: 'Enter Message',
        tabsize: 2,
        height: 200
      });

      $('.gj_summer').summernote({
        placeholder: '',
        tabsize: 2,
        height: 200
      });
    });
</script>
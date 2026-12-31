<?php require_once __DIR__ . '/../../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . gw_const('WEB_URL') . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$ticket_id='';
if(isset($_GET['tck_id']) && $_GET['tck_id']) {
  $ticket_id = $_GET['tck_id'];
} else {
  if(isset($_GET['id']) && $_GET['id']) {
  } else {
    $b_url = gw_const('WEB_URL') . 'ticket/ticket_list.php';
    header("Location: $b_url");
  }
}

$form_url = gw_const('WEB_URL') . "ticket/add_ticket_history.php?tck_id=".$ticket_id;

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$t_action = array('1' => 'Fixed','2' => 'Not Fixed','3' => 'Pending');

$t_sts = array('1' => 'Open','2' => 'Closed');

$created_user_type = 0;
$created_user = 0;
$ticket_charge = 0.00;


if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$tck_his_id='';

$tck_his_date=gw_date("Y-m-d");
$tck_his_staff='';
$tck_his_action_type='';
$tck_his_action_desc='';
$tck_his_doc='';
$tck_his_video='';
$tck_his_status=3;
$updated_at=gw_date("Y-m-d");

if(isset($_POST['tck_his_action_type'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();
    if(isset($_POST['tck_his_date']) && $_POST['tck_his_date']) {
      $_POST['tck_his_date'] = gw_date('Y-m-d', gw_strtotime($_POST['tck_his_date']));
    } else {
      $_POST['tck_his_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['tck_his_action_type']) && $_POST['tck_his_action_type']) { } else {
      $_POST['tck_his_action_type'] = 0;
    }

    if(isset($_POST['ticket_id']) && $_POST['ticket_id']) { } else {
      $_POST['ticket_id'] = 0;
    }

    if(isset($_POST['tck_his_staff']) && $_POST['tck_his_staff']) { } else {
      $_POST['tck_his_staff'] = 0;
    }

    if(isset($_POST['tck_his_status']) && $_POST['tck_his_status']) {
    } else {
      $_POST['tck_his_status'] = 3;
    }

    $add_tck_his_doc = '';
    if($_FILES['tck_his_doc']['name']!='') {  
      if((!empty($_FILES["tck_his_doc"])) && (gw_num($_FILES['tck_his_doc']['error']) == 0)) {
        // print_r($_FILES['tck_his_doc']['name']);die();
        $filename = basename($_FILES['tck_his_doc']['name']);
        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        $temp = gw_explode(".",$_FILES["tck_his_doc"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["tck_his_doc"]["tmp_name"], gw_const('ROOT_PATH') . '/img/upload/tck_his_img/' . $newfilename);
        $add_tck_his_doc = $newfilename;
      }
    } 

    $add_tck_his_video = '';
    if($_FILES['tck_his_video']['name']!='') {  
      if((!empty($_FILES["tck_his_video"])) && (gw_num($_FILES['tck_his_video']['error']) == 0)) {
        // print_r($_FILES['tck_his_video']['name']);die();
        $filename = basename($_FILES['tck_his_video']['name']);
        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        $temp = gw_explode(".",$_FILES["tck_his_video"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["tck_his_video"]["tmp_name"], gw_const('ROOT_PATH') . '/img/upload/tck_his_vid/' . $newfilename);
        $add_tck_his_video = $newfilename;
      }
    } 

    if($_POST['tck_his_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Ticket History'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if(gw_num($accs_row['add']) == 1) {      
            } else {
              redirectTo(gw_const('WEB_URL') . "dashboard.php?ad=acd");
            }
          } else {
              redirectTo(gw_const('WEB_URL') . "dashboard.php?ad=acd");
          }
        }

        $sqlquery= "INSERT INTO ticket_history(ticket_id,tck_his_date,tck_his_staff,tck_his_action_type,tck_his_action_desc,tck_his_doc,tck_his_video,tck_his_status,created_user_type,created_user,updated_at) values('$_POST[ticket_id]','$_POST[tck_his_date]','$_POST[tck_his_staff]','$_POST[tck_his_action_type]','$_POST[tck_his_action_desc]','$add_tck_his_doc','$add_tck_his_video','$_POST[tck_his_status]','$created_user_type','$created_user','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id(); 

            $msg="Added Successfully";
            redirectTo(gw_const('WEB_URL') . 'ticket/ticket_histories.php?m=add&tck_id='.$ticket_id);
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tickets'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    redirectTo(gw_const('WEB_URL') . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(gw_const('WEB_URL') . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE ticket_history SET tck_his_date = '$_POST[tck_his_date]', tck_his_staff = '$_POST[tck_his_staff]',tck_his_action_type='$_POST[tck_his_action_type]',tck_his_action_desc='$_POST[tck_his_action_desc]',tck_his_status='$_POST[tck_his_status]',updated_at='$updated_at' WHERE tck_his_id='$_POST[tck_his_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
          if($add_tck_his_doc) {
            $sqlupdate_1="UPDATE ticket_history SET tck_his_doc='$add_tck_his_doc' WHERE tck_his_id='$_POST[tck_his_id]'";
            // echo $sqlupdate_1;die();
            $query1= mysql_query($sqlupdate_1,$link);
          }

          if($add_tck_his_video) {
            $sqlupdate2="UPDATE ticket_history SET tck_his_video='$add_tck_his_video' WHERE tck_his_id='$_POST[tck_his_id]'";
            // echo $sqlupdate2;die();
            $query2= mysql_query($sqlupdate2,$link);
          }

          $msg="Updated Successfully";
            redirectTo(gw_const('WEB_URL') . 'ticket/ticket_histories.php?m=up&tck_id='.$ticket_id);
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
  $resulting = mysql_query("SELECT * FROM ticket_history WHERE tck_his_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $tck_his_id=$rowcheck['tck_his_id'];
  $ticket_id=$rowcheck['ticket_id'];
  $tck_his_date=$rowcheck['tck_his_date'];
  $tck_his_staff=$rowcheck['tck_his_staff'];
  $tck_his_action_type=$rowcheck['tck_his_action_type'];
  $tck_his_action_desc=$rowcheck['tck_his_action_desc'];
  $tck_his_doc=$rowcheck['tck_his_doc'];
  $tck_his_video=$rowcheck['tck_his_video'];
  $tck_his_status=$rowcheck['tck_his_status'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = gw_const('WEB_URL') . "ticket/add_ticket_history.php?id=".$_GET['id']."&tck_id=".$ticket_id;
}
?>
<section class="content-header">
  <h1>Ticket History</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo gw_const('WEB_URL')?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate History</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo gw_const('WEB_URL').'ticket/ticket_histories.php?tck_id='.$ticket_id; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="tck_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <?php  
              $staff_name = '';
              $tck_his_staff = '';
              $tck_no = '';
              $result_stf = mysql_query("SELECT tickets_table.ticket_no, staff.s_name, staff.staff_id FROM tickets_table LEFT JOIN staff ON staff.staff_id = tickets_table.ticket_report_by WHERE tickets_table.ticket_id=".$ticket_id);

              if($row_stf = mysql_fetch_array($result_stf)){
                $staff_name = $row_stf['s_name'];
                $tck_his_staff = $row_stf['staff_id'];
                $tck_no = $row_stf['ticket_no'];
              }
            ?>

            <input type="hidden" name="tck_his_id" value="<?php echo $tck_his_id; ?>">
            <input type="hidden" name="ticket_id" value="<?php echo $ticket_id; ?>">
            <input type="hidden" name="tck_his_staff" value="<?php echo $tck_his_staff; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_tck_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Ticket History Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_tck_sec1" id="gj_tck_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="tck_his_date">History Date :</label>

                                <input type="date" name="tck_his_date" id="tck_his_date" value="<?php echo $tck_his_date; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="tck_his_staff_name">User Name :</label>

                                <input type="text" name="tck_his_staff_name"
                                       id="tck_his_staff_name" value="<?php echo $staff_name; ?>">
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="tck_his_action_type">Action Type :</label>

                                <select name="tck_his_action_type" id="tck_his_action_type">
                                    <option value="0"> Select Action Type</option>

                                    <?php foreach ($t_action as $tact_key => $tact_value) {
                                      if(gw_eq($tact_key , $tck_his_action_type)) {
                                        echo '<option selected value="'.$tact_key.'">'.$tact_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tact_key.'">'.$tact_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="tck_his_status">Status :</label>

                                <select name="tck_his_status" id="tck_his_status">
                                    <option value="0"> Select Status</option>

                                    <?php foreach ($t_sts as $tsts_key => $tsts_value) {
                                      if(gw_eq($tsts_key , $tck_his_status)) {
                                        echo '<option selected value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="tck_his_doc">Attach Document/Photo :</label>

                                <?php 
                                  $ach_th_image = '';

                                  if($tck_his_doc){
                                    $ach_th_image = gw_const('WEB_URL') . 'img/upload/tck_his_img/' . $tck_his_doc;
                                    ?>
                                    <embed class="gj_tck_embed_doc" src="<?php echo $ach_th_image; ?>" style="width: 100px;height: 100px;"></embed>
                                    <?php
                                  } ?>

                                <input type="file" name="tck_his_doc">         

                                <input type="hidden" name="tck_his_doc_hdn" value="<?php echo $tck_his_doc; ?>" class="gj_tck_his_doc_hdn">            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="tck_his_video">Attach Video :</label>

                                <?php 
                                  $ach_th_video = '';

                                  if($tck_his_video){
                                    $ach_th_video = gw_const('WEB_URL') . 'img/upload/tck_his_vid/' . $tck_his_video;
                                    ?>
                                    <embed class="gj_tck_embed_vid" src="<?php echo $ach_th_video; ?>" style="width: 100px;height: 100px;"></embed>
                                    <?php
                                  } ?>

                                <input type="file" name="tck_his_video" accept="video/*">         

                                <input type="hidden" name="tck_his_video_hdn" value="<?php echo $tck_his_video; ?>" class="gj_tck_his_video_hdn">            
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_tck_desc_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Action Description';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_tck_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Action :</label>

                            <textarea name="tck_his_action_desc" class="gj_tck_his_action_desc"><?php echo $tck_his_action_desc; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_tck_submit_but btn btn-success">Save</button>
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
    $('body').on('click', '.gj_ach_img_add_but', function(event){
        $(".gj_ach_img_tbdy").append('<tr><td></td><td><input type="file" name="ticket_image[]" accept="image/*"></td><td class="gj_ach_img_del_td"><i class="fa fa-trash-o gj_ach_img_del"></i> </td></tr>');
    });

    $('body').on('click', '.gj_ach_img_del', function(event){
        $(this).closest('tr').remove();
    });

    $('body').on('click', '.gj_ach_vid_add_but', function(event){
        $(".gj_ach_vid_tbdy").append('<tr><td></td><td><input type="file" name="ticket_video[]" accept="video/*"></td><td class="gj_ach_vid_del_td"><i class="fa fa-trash-o gj_ach_vid_del"></i></td></tr>');
    });

    $('body').on('click', '.gj_ach_vid_del', function(event){
        $(this).closest('tr').remove();
    });

    /*$('body').on('change', '#invoice_vat', function(event){
        if($(this).val() == "No") {
            $('.gj_inv_tax_perc').val('0'); 
            $('.gj_inv_itm_tax').slideUp();
            $('.gj_ii_tax').text('0');
        } else {
            var gj_tax_rate = $('.gj_tax_rate').val();
            $('.gj_inv_tax_perc').val(gj_tax_rate); 
            $('.gj_ii_tax').text(gj_tax_rate);
            $('.gj_inv_itm_tax').slideDown();
        }
        
    });

    if($('#invoice_vat').val() == "No") {
        $('.gj_inv_tax_perc').val('0'); 
        $('.gj_inv_itm_tax').slideUp();
        $('.gj_ii_tax').text('0');
    } else {
        var gj_tax_rate = $('.gj_tax_rate').val();
        $('.gj_inv_tax_perc').val(gj_tax_rate); 
        $('.gj_ii_tax').text(gj_tax_rate);
        $('.gj_inv_itm_tax').slideDown();
    }*/

    $('body').on('change', '#ticket_bill', function(){
      if($('#ticket_bill').val() == 1) {
        $('.gj_tck_bcharge_div').slideDown(); 
      } else {
        $('.gj_tck_bcharge_div').slideUp();
        $('#ticket_charge').val(0.00); 
      }
    });

    if($('#ticket_bill').val() == 1) {
      $('.gj_tck_bcharge_div').slideDown(); 
    } else {
      $('.gj_tck_bcharge_div').slideUp();
      $('#ticket_charge').val(0.00); 
    }

    $('body').on('change', '#ticket_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo gw_const('WEB_URL')."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#ticket_subdivision').html(data);         
          },       
        });

        $.ajax({
          type: 'POST',
          url: '<?php echo gw_const('WEB_URL')."ticket/ajax_ticket.php"; ?>',
      
          data: {buildid : buildid, type : 'get_complex_assign_staffs'},
          success: function(data){
            $('#ticket_report_by').html(data);
          },       
        });
    });

    $('body').on('change', '#ticket_subdivision', function(){
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo gw_const('WEB_URL')."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid},
          success: function(data){
            $('#ticket_unit').html(data);         
          },       
      });
    });

    if($('#ticket_complex').val()) {
      var buildid = $('#ticket_complex').val();
      var floor = '';
      var unit = '';
      var rep_staff = '';

      if($('.gj_ticket_subdivision_hdn').val()) {
        floor = $('.gj_ticket_subdivision_hdn').val();
      }

      if($('.gj_ticket_unit_hdn').val()) {
        unit = $('.gj_ticket_unit_hdn').val();
      }

      if($('.gj_ticket_report_by_hdn').val()) {
        rep_staff = $('.gj_ticket_report_by_hdn').val();
      }

      $.ajax({
        type: 'POST',
        url: '<?php echo gw_const('WEB_URL')."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#ticket_subdivision').html(data);      

          $.ajax({
            type: 'POST',
            url: '<?php echo gw_const('WEB_URL')."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit},
            success: function(data){
              $('#ticket_unit').html(data);         
            },       
          });   
        },       
      });

      $.ajax({
        type: 'POST',
        url: '<?php echo gw_const('WEB_URL')."ticket/ajax_ticket.php"; ?>',
    
        data: {buildid : buildid, rep_staff : rep_staff, type : 'get_complex_assign_staffs'},
        success: function(data){
          $('#ticket_report_by').html(data);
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
      $('.gj_tck_his_action_desc').summernote({
          placeholder: 'Enter Description',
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
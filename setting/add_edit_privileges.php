<?php require_once __DIR__ . '/../php_compat.php'; 
// echo phpinfo();
// die();
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Privileges'",$link);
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

  $module_name ='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "setting/add_edit_privileges.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

  if(isset($_POST['txtuser_type'])){
    // print_r($_POST);die();

    //   echo "<pre/>";
    //   print_r($_POST['mid']);
    //   die();
    if(gw_count($_POST['mid']) != 0) {
    
       $sqlx= "DELETE FROM `privileges`";
      $sqlx= "DELETE FROM `privileges` WHERE user_type = ".$_POST['txtuser_type'];
      mysql_query($sqlx,$link); 
    //   echo "<pre/>";
    //   print_r($_POST['mid']);
    //   die();
    $sql = "INSERT INTO `privileges` (`user_type`, `module`, `list`, `add`, `edit`, `view`, `delete`, `status`) VALUES ";
      foreach ($_POST['mid'] as $key => $value) {
          
         
        $u_id = $_POST['txtuser_type'];
        $m_id = $value;
        $l_val = 2;
        $a_val = 2;
        $e_val = 2;
        $v_val = 2;
        $d_val = 2;
        $s_val = 2;
      

        if(isset($_POST['h_listcheck'][$key]) && $_POST['h_listcheck'][$key]) {
          $l_val = $_POST['h_listcheck'][$key];
        }

        if(isset($_POST['h_addcheck'][$key]) && $_POST['h_addcheck'][$key]) {
          $a_val = $_POST['h_addcheck'][$key];
        }

        if(isset($_POST['h_editcheck'][$key]) && $_POST['h_editcheck'][$key]) {
          $e_val = $_POST['h_editcheck'][$key];
        }

        if(isset($_POST['h_viewcheck'][$key]) && $_POST['h_viewcheck'][$key]) {
          $v_val = $_POST['h_viewcheck'][$key];
        }

        if(isset($_POST['h_deletecheck'][$key]) && $_POST['h_deletecheck'][$key]) {
          $d_val = $_POST['h_deletecheck'][$key];
        }

        if(isset($_POST['h_statuscheck'][$key]) && $_POST['h_statuscheck'][$key]) {
          $s_val = $_POST['h_statuscheck'][$key];
        }

        $sql .= " ('$u_id', '$m_id', '$l_val', '$a_val', '$e_val', '$v_val', '$d_val', '$s_val'), ";
      
       
     
      }
      
     
     $sql = gw_substr(gw_trim($sql), 0, -1).";";
     // die($sql);
       mysql_query($sql, $link);

      mysql_close($link);
      redirectTo(WEB_URL . 'setting/privileges.php?m=add');
    }

    $success = "block";
  }

  $result_location = mysql_query("SELECT * FROM privileges",$link);
  $row_dets = mysql_fetch_array($result_location);
  if($row_dets){
    $button_text = "Update";
    // $form_url = WEB_URL . "setting/modules.php?id=".$_GET['spid'];
    $hval = $row['privilege_id'];
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Privileges</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Set Privileges</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/privileges.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-md-12">
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box box-info">
          <div class="box-header">
            <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
            <div class="pull-right gj_but_save_div"> <button type="submit" class="btn btn-primary gj_but_save">Save</button> </div>
          </div>
          <!-- /.box-body -->
        
          <!-- Main content -->
          <section class="content">
            <!-- Full Width boxes (Stat box) -->
            <div class="row">
              <div class="col-xs-12">
                <div class="box box-info">
                  <div class="box-header">
                    <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
                  </div>
                  <!-- /.box-header -->
                  
                  <div class="box-body">                  
                    <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>

                    <div class="form-group">
                      <label for="txtuser_type"><span style="color:red;">*</span>User Role :</label>

                      <select class="form-control gj_pre_ust" name="txtuser_type" required="">
                        <option value="">Select User</option>

                        <?php 
                          $ust = mysql_query("SELECT * FROM roles Where role_id != '5' order by role_id ASC ",$link);
                          if($ust) {
                            while($roles = mysql_fetch_array($ust)) {
                              echo '<option value="'.$roles['role_id'].'">'.$roles['role_name'].'</option>';
                            } 
                          } ?>
                      </select>
                    </div>
                  
                    <table class="table table-bordered table-striped dt-responsive">
                      <thead>
                        <tr>
                          <th>S.No</th>
                          <th>#</th>
                          <th>Module</th>
                          <th class="list_all">List <span><input type="checkbox" id="list_all" name="list_all" autocomplete="off"/></span></th>
                          <th class="add_all">Add <span><input type="checkbox" id="add_all" name="add_all" autocomplete="off"/></span></th>
                          <th class="edit_all">Edit <span><input type="checkbox" id="edit_all" name="edit_all" autocomplete="off"/></span></th>
                          <th class="view_all">View <span><input type="checkbox" id="view_all" name="view_all" autocomplete="off"/></span></th>
                          <th class="delete_all">Delete <span><input type="checkbox" id="delete_all" name="delete_all" autocomplete="off"/></span></th>
                          <th class="status_all">Status <span><input type="checkbox" id="status_all" name="status_all" autocomplete="off"/></span></th>
                        </tr>
                      </thead>

                      <tbody id="gj_pre_tbody">
                        <?php 
                          $mods = mysql_query("SELECT * FROM modules order by module_id ASC ",$link);
                          if($mods) {
                          $i = 1;

                          while($modules = mysql_fetch_array($mods)) { 

                          ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td>
                                    <input type="hidden" name="mid[]" value="<?php echo $modules['module_id'] ?>"  autocomplete="off">
                                    <input type="checkbox" name="rowcheck[]" class="rowcheck" id="rowcheck_<?php echo $i; ?>" autocomplete="off"/>
                                </td>
                                <td><?php echo $modules['module_name']; ?></td>
                                <td>
                                    <input type="checkbox" name="listcheck[]" class="listcheck" id="listcheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                    <input type="hidden" name="h_listcheck[]" class="h_listcheck" id="hlistcheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                </td>
                                <td>
                                    <input type="checkbox" name="addcheck[]" class="addcheck" id="addcheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                    <input type="hidden" name="h_addcheck[]" class="h_addcheck" id="addcheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                </td>
                                <td>
                                    <input type="checkbox" name="editcheck[]" class="editcheck" id="editcheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                    <input type="hidden" name="h_editcheck[]" class="h_editcheck" id="h_editcheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                 </td>
                                <td>
                                    <input type="checkbox" name="viewcheck[]" class="viewcheck" id="viewcheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                    <input type="hidden" name="h_viewcheck[]" class="h_viewcheck" id="h_viewcheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                </td>
                                <td>
                                    <input type="checkbox" name="deletecheck[]" class="deletecheck" id="deletecheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                    <input type="hidden" name="h_deletecheck[]" class="h_deletecheck" id="h_deletecheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                </td>
                                <td>
                                    <input type="checkbox" name="statuscheck[]" class="statuscheck" id="statuscheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                    <input type="hidden" name="h_statuscheck[]" class="h_statuscheck" id="h_statuscheck_<?php echo $modules['module_id'] ?>" value="2" autocomplete="off"/>
                                </td>
                            </tr>
                            <?php $i = gw_num($i)+1;
                          }
                        } ?>
                      </tbody>
                    </table>
                  </div>
                  <!-- /.box-body -->
                </div>
                <!-- /.box -->
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->
          </section>
        </div>
        <!-- /.box -->
      </form>
    </div>
  </div>
  <!-- /.row -->
</section>
<script type="text/javascript">
  function deletestatusType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/privileges.php?delid=' + Id;
  }
  }
  </script>

  <script type="text/javascript">
    $('body').on('click', '.gj_pre_ust', function(){
      var ust = $(this).val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."ajax/ajax_getprevilages.php"; ?>',
        

        data: {ust:ust,type:'getprevilages'},
        success: function(data){
          if(data){
              $('#gj_pre_tbody').html(data);
          }else{
            
          }
        },
       
      });
    });

    $('body').on('click', '.listcheck, .addcheck, .editcheck, .viewcheck, .deletecheck, .statuscheck', function(){
      if (!$(this).prop("checked")){
        $(this).closest('td').find('input[type="hidden"]').val('2');
      } else {
        $(this).closest('td').find('input[type="hidden"]').val('1');
      }
    });

    $('body').on('click', '#list_all', function(){
      if (!$(this).prop("checked")){
        $('.h_listcheck').val('2');
        $(".listcheck").prop("checked",false);
      } else {
        $('.h_listcheck').val('1');
        $(".listcheck").prop("checked",true);
      }
    });

    $('body').on('click', '#add_all', function(){
      if (!$(this).prop("checked")){
        $('.h_addcheck').val('2');
        $(".addcheck").prop("checked",false);
      } else {
        $('.h_addcheck').val('1');
        $(".addcheck").prop("checked",true);
      }
    });

    $('body').on('click', '#edit_all', function(){
      if (!$(this).prop("checked")){
        $('.h_editcheck').val('2');
        $(".editcheck").prop("checked",false);
      } else {
        $('.h_editcheck').val('1');
        $(".editcheck").prop("checked",true);
      }
    });

    $('body').on('click', '#view_all', function(){
      if (!$(this).prop("checked")){
        $('.h_viewcheck').val('2');
        $(".viewcheck").prop("checked",false);
      } else {
        $('.h_viewcheck').val('1');
        $(".viewcheck").prop("checked",true);
      }
    });

    $('body').on('click', '#delete_all', function(){
      if (!$(this).prop("checked")){
        $('.h_deletecheck').val('2');
        $(".deletecheck").prop("checked",false);
      } else {
        $('.h_deletecheck').val('1');
        $(".deletecheck").prop("checked",true);
      }
    });

    $('body').on('click', '#status_all', function(){
      if (!$(this).prop("checked")){
        $('.h_statuscheck').val('2');
        $(".statuscheck").prop("checked",false);
      } else {
        $('.h_statuscheck').val('1');
        $(".statuscheck").prop("checked",true);
      }
    });

    $('body').on('click', '.rowcheck', function(){
      if (!$(this).prop("checked")){
        $(this).closest('tr').find('.h_listcheck').val('2');
        $(this).closest('tr').find('.h_addcheck').val('2');
        $(this).closest('tr').find('.h_editcheck').val('2');
        $(this).closest('tr').find('.h_viewcheck').val('2');
        $(this).closest('tr').find('.h_deletecheck').val('2');
        $(this).closest('tr').find('.h_statuscheck').val('2');

        $(this).closest('tr').find(".listcheck").prop("checked",false);
        $(this).closest('tr').find(".addcheck").prop("checked",false);
        $(this).closest('tr').find(".editcheck").prop("checked",false);
        $(this).closest('tr').find(".viewcheck").prop("checked",false);
        $(this).closest('tr').find(".deletecheck").prop("checked",false);
        $(this).closest('tr').find(".statuscheck").prop("checked",false);
      } else {
        $(this).closest('tr').find('.h_listcheck').val('1');
        $(this).closest('tr').find('.h_addcheck').val('1');
        $(this).closest('tr').find('.h_editcheck').val('1');
        $(this).closest('tr').find('.h_viewcheck').val('1');
        $(this).closest('tr').find('.h_deletecheck').val('1');
        $(this).closest('tr').find('.h_statuscheck').val('1');

        $(this).closest('tr').find(".listcheck").prop("checked",true);
        $(this).closest('tr').find(".addcheck").prop("checked",true);
        $(this).closest('tr').find(".editcheck").prop("checked",true);
        $(this).closest('tr').find(".viewcheck").prop("checked",true);
        $(this).closest('tr').find(".deletecheck").prop("checked",true);
        $(this).closest('tr').find(".statuscheck").prop("checked",true);
      }
    });
  </script>

<?php include('../footer.php'); ?>
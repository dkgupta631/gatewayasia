<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Member Management'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_m_committee_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Member Management'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `tbl_add_management_committee` WHERE mc_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_m_committee_successfully'] ;
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_m_committee_successfully'];
}
?>
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>Management List</h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['m_committee'];?></li>
        <li class="active"><?php echo $_data['add_new_m_committee'];?></li>
      </ol>
      
        <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>management/add_m_committee.php" data-original-title="<?php echo $_data['add_new_m_committee_breadcam'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
        
        
    </section>
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
      <div class="col-xs-12">
        <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
          <?php echo $_data['delete_m_committee_information'];?> </div>
        <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
          <?php echo $msg; ?> </div>
      
        <div class="box box-info">
          <div class="box-header">
            <h3 class="box-title"><?php echo $_data['add_new_m_committee'];?></h3>
          </div>
          <!-- /.box-header -->
          <div class="d_flex " style="flex-direction:column;">
            <div class="box-body bdr-0 input-main bdr-table dt-none   margin-top-50" style="width:50%;" >
              <div class="form-group table-form-inp w_100">
                <label>
                  Complex
                </label>
              <select class="form-control" id="selectorforcmp">
                <option value="">
                  Select 
                </option>
                <?php 
              $sqlnew = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry");
              while($builddet= mysql_fetch_array($sqlnew)){ ?>
              <option value="<?php echo $builddet['name']; ?>" >
                <?php echo $builddet['name']; ?>
              </option>
            <?php } ?>
              </select>
            </div>
            <div class="form-group table-form-inp w_100">
              <label>
                  Status
                </label>
              <select class="form-control" id="statusacin">
                <option value="">
                  Select
                </option>
                <option value="active">
                  Active
                </option>
                <option value="inactive">
                  Inactive
                </option>
              </select>
            </div>
            </div>
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  margin-top:15px;">
                <table class="table committymanagement table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
              <thead>
                <tr>
                  <th><?php echo $_data['image'];?></th>
                  <th><?php echo $_data['add_new_form_field_text_1'];?></th>
                  <th><?php echo $_data['add_new_form_field_text_2'];?></th>
                  <th><?php echo $_data['add_new_form_field_text_4'];?></th>
                  <th>Complex</th>
                  <th><?php echo $_data['add_new_form_field_text_8'];?></th>
                  <th><?php echo $_data['add_new_form_field_text_11'];?></th>
                  <th><?php echo $_data['action_text'];?></th>
                </tr>
              </thead>
              <tbody>
                <?php
        
        
        $session = $_SESSION['objLogin'];
        $user_id = $session['user_id'];
        
        
        
         $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
         $role_qu = mysql_fetch_array($role_query);
        
        if(gw_num($role_qu['role_id']) == 15){
            $result = mysql_query("Select *,mt.member_type as mt_member_type from tbl_add_management_committee mc inner join tbl_add_member_type mt on mc.member_type = mt.member_id join tbl_add_building_info bt on bt.bldid = mc.complex_id where mc.user_id='$user_id' and ".get_complex_query('bt')." order by mc.mc_id desc",$link);
        
        }else{
          $result = mysql_query("Select *,mt.member_type as mt_member_type from tbl_add_management_committee mc inner join tbl_add_member_type mt on mc.member_type = mt.member_id join tbl_add_building_info bt on bt.bldid = mc.complex_id  and ".get_complex_query('bt')." order by mc.mc_id desc",$link);
        }
        //echo "Select *,mt.member_type as mt_member_type from tbl_add_management_committee mc inner join tbl_add_member_type mt on mc.member_type = mt.member_id join tbl_add_building_info bt on bt.bldid = mc.complex_id  and ".get_complex_query('bt')." order by mc.mc_id desc"; die;
        while($row = mysql_fetch_array($result)){
          $image = WEB_URL . 'img/nmc_image.jpg'; 
          if(file_exists(ROOT_PATH . '/img/upload/' . $row['image']) && $row['image'] != ''){
            $image = WEB_URL . 'img/upload/' . $row['image'];
          }
        
        ?>
                <tr>
                  <td><img class="photmc_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
                  <td><?php echo $row['mc_name']; ?></td>
                  <td><?php echo $row['mc_email']; ?></td>
                  <td><?php echo $row['mc_contact']; ?></td>
                  <td><?php echo $row['name']; ?></td>
                  <td><?php echo $row['mt_member_type']; ?>
                  <td><?php if($row['mc_status'] == '1'){echo $_data['add_new_form_field_text_12'];} else{echo $_data['add_new_form_field_text_13'];}?>
                  </td>
                  <td><a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onClick="$('#nurse_view_<?php echo $row['mc_id']; ?>').modal('show');" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>management/add_m_committee.php?id=<?php echo $row['mc_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteManagementMember(<?php echo $row['mc_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                    <div id="nurse_view_<?php echo $row['mc_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header orange_header">
                            <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle
"></i></span></button>
                            <h3 class="modal-title"><?php echo $_data['m_committee_details'];?></h3>
                          </div>
                          <div class="modal-body model_view" align="center">&nbsp;
                            <div>
                              <img class="photmc_img_round" style="width:100px;height:100px;border-radius:50px;" src="<?php echo $image;;  ?>" />
                            </div>
                            <div class="model_title"><?php echo $row['mc_name']; ?></div>
                          </div>
                          <div class="modal-body">
                           <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                            <div class="row">
                              <div class="col-xs-12 jaz">
                                
                                
                                <table class="table tablcss">
    <tbody>  
                                  
                                <tr><td>   <b><?php echo $_data['add_new_form_field_text_1'];?> :</b> </td>
                              <td>  <?php echo $row['mc_name']; ?>  </td></tr>
                             <tr><td>   <b><?php echo $_data['add_new_form_field_text_2'];?> :</b> </td>
                           <td>  <?php echo $row['mc_email']; ?>  </td></tr>
                          <tr><td>      <b><?php echo $_data['add_new_form_field_text_4'];?> :</b> </td>
                         <td> <?php echo $row['mc_contact']; ?>  </td></tr>
                           <tr><td>     <b><?php echo $_data['add_new_form_field_text_5'];?> :</b> </td>
                          <td> <?php echo $row['mc_pre_address']; ?>  </td></tr>
                           <tr><td>     <b><?php echo $_data['add_new_form_field_text_6'];?> :</b> </td>
                          <td> <?php echo $row['mc_per_address']; ?>  </td></tr>
                           <tr><td>     <b><?php echo $_data['add_new_form_field_text_7'];?> :</b> </td>
                         <td>  <?php echo $row['mc_nid']; ?>  </td></tr>
                            <tr><td>    <b><?php echo $_data['add_new_form_field_text_8'];?> :</b> </td>
                         <td>   <?php echo $row['mt_member_type']; ?>  </td></tr>
                           <tr><td>     <b><?php echo $_data['add_new_form_field_text_9'];?> :</b> </td>
                          <td> <?php echo $row['mc_joining_date']; ?>  </td></tr>
                            <tr><td>    <b><?php echo $_data['add_new_form_field_text_10'];?> :</b> </td>
                          <td>  <?php echo $row['mc_ending_date']; ?>  </td></tr>
                            <tr><td>    <b><?php echo $_data['add_new_form_field_text_11'];?> :</b> </td>
                          <td>  <?php if($row['mc_status'] == '1'){echo $_data['add_new_form_field_text_12'];} else{echo $_data['add_new_form_field_text_13'];}?>
                                 </td></tr>
                                
                                
                                  </tbody>
  </table> 
                                
                                
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- /.modal-content -->
                      </div>
                    </div></td>
                </tr>
                <?php } mysql_close($link); ?>
              </tbody>
            </table>
            </div>
            
          </div>
          <!-- /.box-body -->
        </div>
        <!-- /.box -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
    <script type="text/javascript">
function deleteManagementMember(Id){
    var iAnswer = confirm("Are you sure you want to delete this Management Member ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>management/m_committee_list.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);
});

  $(document).ready(function() {
           var tablecommity=$('.committymanagement').DataTable( {
            dom: 'Bfrtip',
            buttons: [
              'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true,
            
        } );

       $('#selectorforcmp').on( 'change', function () {
        tablecommity
            .columns( 4 )
            .search( this.value )
            .draw();
    } );
        $('#statusacin').on( 'change', function () {
        tablecommity
            .columns( 6 )
            .search("^" + this.value + "$", true, false, true)
            .draw();
    } );

  });
</script>
    <?php include('../footer.php'); ?>

<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Agency'",$link);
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
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_rented_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Agency'",$link);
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

  $sqlx= "DELETE FROM `tbl_add_agency` WHERE fid = ".$_GET['id'];

  mysql_query($sqlx,$link); 

$sqlag= "DELETE FROM `tbl_add_agency_reps` WHERE rid = ".$_GET['id'];

  mysql_query($sqlag,$link); 

  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_renter_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_renter_successfully'];
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo 'Agent List';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo 'Agent List';?></a></li>
    <li class="active"><?php echo 'Agent Information';?></li>
  <li class="active"><?php echo 'Agent List';?></li>
  </ol>
  
     <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>agency/agency.php" data-original-title="<?php echo 'Add New Agent';?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_renter_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
 
    <div class="box box-info">
      <div class="box-header">
        <!--<h3 class="box-title"><?php echo 'Agent List';?></h3>-->
      </div>
      <!-- /.box-header -->
      <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50 " >
        <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th><?php echo 'Agent ID';?></th>
              <th><?php echo 'Agent Name';?></th>
              <th><?php echo 'Added Date';?></th>
              <th>Action</th>
             
            </tr>
          </thead>
          <tbody>
            <?php
        $result = mysql_query("SELECT * FROM tbl_add_agency");
        while($row = mysql_fetch_array($result)){
          
        
        ?>
            <tr>
              <td><?php echo $row['fid']; ?></td>
              <td><?php echo $row['floor_no']; ?></td>
              <td><?php echo $row['added_date']; ?></td>
              <td>
                  <div style="display:flex;">
                      <a class="btn btn-success" style="padding-top:8px;" data-toggle="tooltip" href="javascript:;" onClick="$('#nurse_view_<?php echo $row['fid']; ?>').modal('show');" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> <a class="btn btn-primary" style="padding-top:8px;" data-toggle="tooltip" href="<?php echo WEB_URL;?>agency/agency.php?id=<?php echo $row['fid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" style="padding-top:8px;" data-toggle="tooltip" onClick="deleteRent(<?php echo $row['fid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>

                <a class="btn btn-danger" style="padding-top:8px;" data-toggle="tooltip" href="<?php echo WEB_URL;?>agency/agency_commission.php?cid=<?php echo $row['fid']; ?>" data-original-title="<?php echo 'Commission';?>"><i class="fa fa-money"></i> Commission</a>

                  </div>
                <div id="nurse_view_<?php echo $row['fid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title"><?php echo 'Agent Details';?></h3>
                      </div>
                      <div class="modal-body model_view" align="center">
                        <div class="model_title"><?php echo $row['floor_no']; ?></div>
                      </div>
                      <div class="modal-body">
                        <h3 style="text-decoration:underline;"><?php echo 'Agent Details';?></h3>
                        <div class="row">
                          <div class="col-xs-12 jaz">
                              
                              <table class="table tablcss">
    <tbody>
       
     <tr>
         
          
                            <td><b><?php echo 'Agent ID';?> :</b></td>
                            <td><?php echo $row['fid']; ?></td></tr>
                            <tr><td> <b><?php echo 'Agent Name';?> :</b> </td>
                            <td><?php echo $row['floor_no']; ?></td></tr>
                        <tr><td> <b><?php echo 'Telephone';?> :</b></td>
                        <td><?php echo $row['contact']; ?></td></tr>
                          <tr> <td> <b><?php echo 'Address';?> :</b></td>
                           <td><?php echo $row['address']; ?></td></tr>
                          <tr><td>  <b><?php echo 'Email';?> :</b></td>
                          <td><?php echo $row['email']; ?></td></tr>

                          <tr><td>  <b><?php echo 'Description';?> :</b></td>
                          <td><?php echo $row['agent_desc']; ?></td></tr>

                          <!-- <tr><td>  <b><?php echo 'Doc.Type';?> :</b></td>
                          <td><?php echo $row['doc_type']; ?></td></tr>

                          <tr><td>  <b><?php echo 'Doc.Attach';?> :</b></td>
                          <td class="gj_vw_agnt_doc">
                            <?php  
                              $image = '';  
                              if(file_exists(ROOT_PATH . '/img/upload/' . $row['att_doc']) && $row['att_doc'] != ''){
                                  $image = WEB_URL . 'img/upload/' . $row['att_doc'];
                              }
                            ?>

                            <a href="<?php echo $image; ?>" target="_blank">View Document</a>

                            <embed src="<?php echo $image; ?>"></embed>
                          </td></tr> -->

                          <tr>
                            <td><h3>Doument Details</h3></td>
                          </tr>

                          <?php $resulting = mysql_query("SELECT * FROM agent_docs WHERE agent_id=".$row['fid'],$link);
                          while ($rowcheck = mysql_fetch_array($resulting)) { ?>
                            <tr>
                              <td>  <b><?php echo 'Doc.Type';?> :</b> <span><?php echo $rowcheck['doc_type']; ?></span></td>
                              <td>  
                                <b><?php echo 'Doc.Attach';?> :</b> 
                                <div class="gj_vw_agnt_doc">
                                  <?php  
                                    $image = '';  
                                    if(file_exists(ROOT_PATH . '/img/upload/' . $rowcheck['att_doc']) && $rowcheck['att_doc'] != ''){
                                        $image = WEB_URL . 'img/upload/' . $rowcheck['att_doc'];
                                    }
                                  ?>

                                  <a href="<?php echo $image; ?>" target="_blank">View Document</a>

                                  <embed src="<?php echo $image; ?>"></embed>
                                </div>
                              </td>
                            </tr>
                          <?php } ?>

                          <!-- <tr><td><h3>Reps Details</h3></td></tr> -->

<?php 

$ridd = $row['fid'];
$result3 = mysql_query("SELECT * FROM tbl_add_agency_reps where rid=$ridd");
while($row3 = mysql_fetch_array($result3)){
    $name = $row3['d_name']; 
    $email = $row3['d_email'];     
    $contact = $row3['d_tel']; 
    $drep = $row3['d_rep']; 
    $agent_desc = $row3['agent_desc'];
    $doc_type = $row3['doc_type'];
    $att_doc = $row3['att_doc'];

    $image = '';  
    if(file_exists(ROOT_PATH . '/img/upload/' . $att_doc) && $att_doc != ''){
        $image = WEB_URL . 'img/upload/' . $att_doc;
    }

// echo '<tr><td><b>Name : </b>'.$name.'</td></tr>';
// echo '<tr><td><b>Email : </b>'.$email.'</td></tr>';
// echo '<tr><td><b>Contact : </b>'.$contact.'</td></tr>';
// echo '<tr><td><b>Address : </b>'.$drep.'</td></tr></br></br>';
}
    ?>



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
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deleteRent(Id){
    var iAnswer = confirm("Are you sure you want to delete this Rent ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>agency/aglist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);
});
</script>
<?php include('../footer.php'); ?>

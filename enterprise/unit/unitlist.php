<?php require_once __DIR__ . '/../../php_compat.php'; include('../header.php');

include_once get_lang_path('lang_unit_list.php');
$user_id = $_SESSION['user_id'];

 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);

$srh_complex = '';
$srh_section = '';
$srh_unit_status = '';


if(isset($_GET['duid']) && $_GET['duid'] != '' && gw_num($_GET['duid']) > 0){
  $unit_del_qry = mysql_query("SELECT * FROM tbl_checklist_history where history_unit= '" . (int)$_GET['duid'] . "'",$link);
  if($unit_del_row = mysql_fetch_array($unit_del_qry)){
    $_data['delete_text'] = "This Unit Assign to another Deal, so Can't delete";
    $_data['delete_unit_information'] = "";
      setFlashMessage($_data['delete_text'],true);
      header("Location: " . EPMS_URL . 'unit/unitlist.php');
  } else {
    $sqlx= "DELETE FROM `tbl_add_unit` WHERE uid = ".$_GET['duid'];
    mysql_query($sqlx,$link);
      setFlashMessage("del");
      header("Location: " . EPMS_URL . 'unit/unitlist.php');
  }
}


if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
  $srh_complex = $_GET['srh_complex'];
}else{
    if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
        if(!empty($_SESSION['building_id'])){
            $srh_complex = $_SESSION['building_id'];
        }else{
            $srh_complex = $_SESSION['building_id'];
        }
    }
}

if(isset($_GET['srh_section']) && $_GET['srh_section']){
  $srh_section = $_GET['srh_section'];
}

if(isset($_GET['srh_unit_status']) && $_GET['srh_unit_status']){
  $srh_unit_status = $_GET['srh_unit_status'];
}

$form_url = EPMS_URL . "unit/unitlist.php";
?>
<!-- Content Header (Page header) -->

<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-xs-12">

      <div class="box box-info">
          <h3 class="box-title"><?php echo $_data['unit_list_title'];?></h3>

          <div class="topbackplusadd">
              <a class="btn btn-primary" data-toggle="tooltip" href="addunit.php"
                 data-original-title="Add Ticket"><i class="fa fa-plus"></i></a>
          </div>

        <!-- /.box-header -->
        <div class="box-body">
          <div class="gj_filt_unit">
            <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
              <select id="buildingselect" name="srh_complex" class="gj_srh_complex">
                  <option value="">Select Complex</option>
                    <?php
                    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                      while($buildrow = mysql_fetch_array($buildings)){ ?>
                      <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                    <?php
                      }
                      ?>
              </select>

              <select id="floorselect" name="srh_section" class="srh_section">
                <option value="">Select Section</option>
              </select>

              <select id="unit_status" name="srh_unit_status" class="srh_unit_status">
                <option value="">Select Unit Status</option>
                <option value="1">Active</option>
                <option value="Ina">Inactive</option>
                <option value="2">OOO</option>
              </select>

              <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
            </form>
          </div>

          <table class="table sakotable table-bordered table-striped dt-responsive">
            <thead>
              <tr>
                <th><?php echo $_data['building_name'];?></th>
                <th>Sub Division No <?php //echo $_data['floor_no'];?></th>
                <th><?php echo $_data['unit_no'];?></th>
                <th>Status</th>
                <th>Sales Status</th>
                <th><?php echo $_data['action_text'];?></th>
              </tr>
            </thead>
            <tbody>
              <?php

              $usercondition ='';
               $unit_status_qry = '';
               if($srh_unit_status == "Ina") {
                $unit_status_qry = " AND u.status=0";
               } else if($srh_unit_status) {
                $unit_status_qry = " AND u.status=".$srh_unit_status;
               }

               $srh_qry = '';
               if($srh_complex) {
                $srh_qry = " AND u.building_id='".$srh_complex."'";
               } 

               if($srh_section) {
                $idgetcondition = " AND u.building_floor_id=".$srh_section."";
               } else {
                if(isset($_GET['id'])) {
                  $idgetcondition = " AND u.building_floor_id=".$_GET['id']."";
                 }else{
                    $idgetcondition = "";

                 }
               }

              
$result = mysql_query("Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus,u.availability_status as availability_status from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL".$idgetcondition.$srh_qry.$unit_status_qry. " order by u.uid ASC",$link);
// echo "Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus,u.availability_status as availability_status from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL".$idgetcondition.$srh_qry.$unit_status_qry. " order by u.uid ASC";die();
                if(gw_num($role_qu['role_id']) == 15){
                    $us = " AND u.user_id='$user_id'";
                    $result = mysql_query("Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus,u.availability_status as availability_status from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL".$us.$idgetcondition.$srh_qry.$unit_status_qry. " order by u.uid ASC",$link);

                }
                
              while($row = mysql_fetch_array($result)){?>
                <tr>
                  <td><?php echo $row['name']; ?></td>
                  <td><?php echo $row['floor_no']; ?></td>
                  <td><?php echo $row['unit_no']; ?></td>
                    <td><?php if($row['unitstatus']=="1"){echo "Active";} else if($row['unitstatus']=="2"){echo "OOO";}else{echo "Inactive";} ?></td>

                    <td>
                      <?php 
                      if($row['availability_status']=="1"){
                        echo "Available";
                      } else if($row['availability_status']=="2"){
                        echo "Tenanted";
                      } else if($row['availability_status']=="3"){
                        echo "Under Maintenance - OOO";
                      } else if($row['availability_status']=="4"){
                        echo "Reserved";
                      } else if($row['availability_status']=="5"){
                        echo "In House";
                      }else{
                        echo "------";
                      }
                      ?>                        
                    </td>

                  <td>
                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo EPMS_URL;?>unit/viewunit.php?id=<?php echo $row['uid']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a>

                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo EPMS_URL;?>unit/addunit.php?id=<?php echo $row['uid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                    <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteUnit('<?php echo $row['uid']; ?>','<?php echo $_GET['id']; ?>');" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>

                    <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo EPMS_URL;?>unit/unit_status_history.php?id=<?php echo $row['uid']; ?>" data-original-title="Unit Status History"><i class="fa fa-cog"></i></a>

                    <div id="nurse_view_<?php echo $row['uid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header orange_header">
                            <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                            <h3 class="modal-title"><?php echo $_data['unit_details'];?></h3>
                          </div>
                          <div class="modal-body model_view" align="center">&nbsp;
                            <div>&nbsp;</div>
                            <div class="model_title"><?php echo $row['unit_no']; ?></div>
                          </div>
                          <div class="modal-body">
                            <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                            <div class="row">
                              <div class="col-xs-12 jaz">
                                <table class="table tablcss">
                                  <tbody>  
                                    <tr>
                                      <td>    <b><?php echo $_data['floor_no'];?> :</b> </td>
                                      <td>  <?php echo $row['floor_no']; ?>  </td>
                                    </tr>
                                    <tr>
                                      <td>    <b><?php echo $_data['unit_no'];?>:</b>  </td>
                                     <td> <?php echo $row['unit_no']; ?> </td>
                                    </tr>
                                    <tr>
                                      <td>       <b><?php echo 'General Description';?>:</b>  </td>
                                      <td>  <?php echo $row['gd']; ?> </td>
                                    </tr>
                                    <tr>
                                      <td>   <b><?php echo 'Specific Details ';?>:</b>  </td>
                                        <td>  <?php echo $row['sd']; ?> </td>
                                    </tr>
                                    <tr><td>     <b><?php echo 'Apartment Type';?>:</b>  </td>
                                      <td>  <?php echo $row['at']; ?> </td>
                                    </tr>
                                    <tr><td>   <b><?php echo 'Listing Type';?>:</b>  </td>
                                      <td> <?php echo $row['lt']; ?> </td>
                                    </tr>
                                  </tbody>
                                </table>
                                <div class="box-body">
                                  <div class="form-group">
                                    <label for="ddlFloor"><span class="errorStar">*</span><?php echo $_data['floor_no'];?> :</label>
                                    <select name="ddlFloor" id="ddlFloor" class="form-control">

                                    </select>
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><span class="errorStar">*</span><?php echo $_data['unit_no'];?> :</label>
                                    <input type="text" name="txtUnit" value="<?php //echo $unit_no;?>" id="txtUnit" class="form-control" />
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><?php echo 'General Description';?> :</label>
                                    <input type="text" name="txtgd" value="<?php //echo $unit_gd;?>" id="txtUnit" class="form-control" />
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><?php echo 'Specific Details';?> :</label>
                                    <input type="text" name="txtsd" value="<?php //echo $unit_sd;?>" id="txtUnit" class="form-control" />
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><?php echo 'Apartment Type (Serviced/Normal)';?> :</label>
                                    <input type="text" name="txtat" value="<?php //echo $unit_at;?>" id="txtUnit" class="form-control" />
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><?php echo 'Listing Type';?> :</label>
                                    <input type="text" name="txtlt" value="<?php //echo $unit_lt;?>" id="txtUnit" class="form-control" />
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Bedrooms No';?> :</label>
                                      <input type="text" name="txtbedn" value="<?php //echo $unit_bedn;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Bathrooms No';?> :</label>
                                      <input type="text" name="txtbatn" value="<?php //echo $unit_batn;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Balcony No';?> :</label>
                                      <input type="text" name="txtbaln" value="<?php //echo $unit_baln;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Store No';?> :</label>
                                      <input type="text" name="txtstn" value="<?php //echo $unit_stn;?>" id="txtUnit" class="form-control" />
                                    </div>
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Size in sq ft';?> :</label>
                                      <input type="text" name="txtssq" value="<?php //echo $unit_ssq;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Garden (Yes/No)';?> :</label>
                                      <select name="txtbgyn" id="txtUnit" class="form-control" >

                                      </select>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Terrace (Yes/No)';?> :</label>
                                      <select name="txtbtyn" id="txtUnit" class="form-control" >

                                      </select>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Car Park (Yes/No)';?> :</label>
                                      <select name="txtcpn" id="txtUnit" class="form-control" >

                                      </select>
                                    </div>
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Washing Machine (Yes/No)';?> :</label>
                                      <select name="txtwmc" id="txtUnit" class="form-control" >

                                      </select>
                                    </div>
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Furnished (furnished/semi-furnished/non-furnished)';?> :</label>
                                      <input type="text" name="txtfrn" value="<?php echo $unit_frn;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Oven (Yes/No)';?> :</label>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Air Conditioning (Yes/No)';?> :</label>
                                    </div>
                                  </div>


                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Have Pets (Yes/No)';?> :</label>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Cleaning Provided (Yes/No)';?> :</label>

                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Wifi/Intenet (Yes/No)';?> :</label>

                                    </div>

                                    <div class="form-group">
                                    </div>
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Cable (Yes/No)';?> :</label>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Washing Service (Yes/No)';?> :</label>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Maintenance (Yes/No)';?> :</label>

                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Pictures';?> :</label>
                                      <input type="file" name="txt_pic" value="<?php //echo $unit_pic;?>" id="txt_pic" class="form-control" style="position: inherit;opacity: 1;font-size: 12px;"/>
                                    </div>
                                  </div>


                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Rental Assets';?> :</label>
                                      <input type="text" name="txtras" value="<?php //echo $unit_ras;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Rental Range';?> :</label>
                                      <input type="text" name="txtrra" value="<?php //echo $unit_rra;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Status (Active/Inactive)';?> :</label>
                                      <input type="text" name="txtsta" value="<?php //echo $unit_sta;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Rented Till';?> :</label>
                                      <input type="text" name="txtrti" value="<?php //echo $unit_rti;?>" id="txtrti" class="form-control"/>
                                    </div>
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="car_parking_no"><?php echo 'Car Parking No';?> :</label>
                                      <input type="text" name="car_parking_no" value="<?php //echo $car_parking_no;?>" id="car_parking_no" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Car Parking Description';?> :</label>
                                      <textarea name="car_parking_desc" class="form-control"><?php //echo $car_parking_desc;?></textarea>
                                    </div>

                                    <div class="form-group">
                                      <label for="car_parking_no"><?php echo 'Building';?> :</label>
                                      <select name="building_id" class="form-control">

                                      </select>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- /.modal-content -->
                      </div>
                    </div>
                  </td>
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
  function deleteUnit(Id,lid){
    var iAnswer = confirm("Are you sure you want to delete this Unit ?");
    if(iAnswer){
      window.location = '<?php echo EPMS_URL; ?>unit/unitlist.php?duid=' + Id+'&id='+lid;
    }
  }
  
  $( document ).ready(function() {
    setTimeout(function() {
      $("#me").hide(1500);
      $("#you").hide(1500);
    }, 7000);
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#buildingselect', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo EPMS_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
    });
  });
</script>
<?php include('../footer.php'); ?>
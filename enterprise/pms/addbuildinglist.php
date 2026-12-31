<?php require_once __DIR__ . '/../../php_compat.php';
require('../header.php');
include_once get_lang_path('lang_add_building_list.php');
$user_id = $_SESSION['user_id'];


if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){

    $sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['id'];
    mysql_query($sqlx,$link);
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$_GET['id'];
    mysql_query($sqly,$link);
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$_GET['id'];
    mysql_query($sqlz,$link);
    setFlashMessage("del");
    header("Location: " . EPMS_URL . 'pms/addbuildinglist.php');
}
?>
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-info">
                <h3 class="box-title"><?php echo $_data['building_list'];?></h3>
                <div class="topbackplusadd">
                    <a class="btn btn-primary" data-toggle="tooltip" href="addbuilding.php"
                       data-original-title="Add Building"><i class="fa fa-plus"></i></a>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table class="table sakotable table-bordered table-striped dt-responsive">
                        <thead>
                        <tr>
                            <th><?php echo $_data['add_new_form_field_text_0'];?></th>
                            <th><?php echo $_data['add_new_form_field_text_1'];?></th>
                            <th><?php echo "Developer";?></th>
                            <th><?php echo $_data['add_new_form_field_text_4'];?></th>
                            <th><?php  echo $_data['add_new_form_field_text_5'];?></th>
                            <th><?php echo $_data['add_new_form_field_text_14'];?></th>
                            <th><?php echo $_data['action_text'];?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $result = '';
                        if(gw_num($_SESSION['login_type']) != 5) {
                            $clx_ids = [];
                            if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
                                $result_ppc = mysql_query("SELECT * FROM user_property_privileges WHERE role=".$_SESSION['login_type']." AND user_id=".$_SESSION['objLogin']['user_id']);
                                while($row_ppc = mysql_fetch_array($result_ppc)){
                                    gw_array_push($clx_ids, $row_ppc['complex_id']);
                                }
                            }

                            if(gw_count($clx_ids) != 0) {
                                $result = mysql_query("SELECT b.*,b.name as complexname,b.address as b_address,o.name as develpername,o.* FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid WHERE b.bldid IN (" . gw_implode(',', $clx_ids) . ")");
                            }

                        } else {
                            $result = mysql_query("SELECT b.*,b.name as complexname,b.address as b_address,o.name as develpername,o.* FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid");
                        }

                        while($row = mysql_fetch_array($result)){
                            $image = WEB_URL . 'img/no_image.jpg';
                            if(file_exists(ROOT_PATH . '/img/upload/' . $row['building_image']) && $row['building_image'] != ''){
                                $image = WEB_URL . 'img/upload/' . $row['building_image'];
                            }

                            ?>
                            <tr>
                                <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
                                <td>
                                    <?php echo $row['complexname']; ?>
                                </td>
                                <td><?php echo $row['develpername']; ?></td>
                                <td><?php echo $row['secrataty_mobile']; ?></td>
                                <td><?php echo $row['b_address']; ?></td>
                                <td><a class="" href="<?php echo EPMS_URL;?>pms/managefloorlist.php?id=<?php echo $row['bldid']; ?>" >View Floor</a></td>
                                <td><a class="btn btn-success" data-toggle="tooltip" href="<?php echo EPMS_URL;?>pms/viewbuilding.php?id=<?php echo $row['bldid']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo EPMS_URL;?>pms/edit_building.php?id=<?php echo $row['bldid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                                    <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteBuilding(<?php echo $row['bldid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>

                                    <div id="nurse_view_<?php echo $row['rid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header orange_header">
                                                    <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-close"></i></span></button>
                                                    <h3 class="modal-title"><?php echo $_data['rented_details'];?></h3>
                                                </div>
                                                <div class="modal-body model_view" align="center">&nbsp;
                                                    <div><img style="width:200px;height:200px;border-radius:200px;" src="<?php echo $image;  ?>" /></div>
                                                    <div class="model_title"><?php echo $row['r_name']; ?></div>
                                                </div>
                                                <div class="modal-body">
                                                    <h3 style="text-decoration:underline;"><?php echo $_data['details_information'];?></h3>
                                                    <div class="row">
                                                        <div class="col-xs-12 jaz">

                                                            <span><b><?php echo $_data['add_new_form_field_text_1'];?> :</b> <?php echo $row['r_name']; ?> <?php echo $row['rm_name']; ?> <?php echo $row['rl_name']; ?></span><br/>
                                                            <span> <b><?php echo $_data['add_new_form_field_text_2'];?> :</b> <?php echo $row['r_email']; ?></span><br/>
                                                            <span> <b><?php echo $_data['add_new_form_field_text_3'];?> :</b> <?php echo $row['r_password']; ?></span><br/>
                                                            <span> <b><?php echo $_data['add_new_form_field_text_4'];?> :</b> <?php echo $row['r_contact']; ?></span><br/>
                                                            <span> <b><?php echo $_data['add_new_form_field_text_5'];?> :</b> <?php echo $row['r_address']; ?></span><br/>

                                                            <span> <b><?php echo 'Passport No/ ID Number';?> :</b> <?php echo $row['r_nid']; ?></span><br/>
                                                            <span> <b>Birth Date :</b> <?php echo $row['r_date']; ?></span><br/>
                                                            <span> <b><?php echo $_data['add_new_form_field_text_14'];?> :</b>
                            <?php if($row['r_status'] == '1'){echo $_data['add_new_form_field_text_16'];} else{echo $_data['add_new_form_field_text_17'];}?></span>
                                                        </div>

                                                        <div class="col-xs-12">
                                                            <b>Dependencies Detail:</b></br>
                                                            <?php

                                                            $ridd = $row['rid'];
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

                                                                echo '<b>Name : </b>'.$name.'</br>';
                                                                echo '<b>Email : </b>'.$email.'</br>';
                                                                echo '<b>Contact : </b>'.$contact.'</br>';
                                                                echo '<b>Gender : </b>'.$gender.'</br>';
                                                                echo '<b>Passport : </b>'.$pass.'</br>';
                                                                echo '<b>Visa : </b>'.$visa.'</br>';
                                                                echo '<b>Blood Group : </b>'.$blood.'</br>';
                                                                echo '<b>Image : </b>'.$img.'</br></br>';
                                                            }
                                                            ?>
                                                        </div>

                                                        <div class="col-xs-12">
                                                            <b>Images:</b></br>
                                                            <?php

                                                            $ridd = $row['rid'];
                                                            $result2 = mysql_query("SELECT * FROM tbl_add_rent_img where rid=$ridd");
                                                            while($row2 = mysql_fetch_array($result2)){

                                                                echo '<img src="../uploads/'.$row2['img_up'].'" style="max-width:100px;">'.'&nbsp;';
                                                            }
                                                            ?>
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
        function deleteBuilding(Id){
            var iAnswer = confirm("Make sure your floor and units also deleted?");
            if(iAnswer){
                window.location = '<?php echo EPMS_URL; ?>pms/addbuildinglist.php?id=' + Id;
            }
        }

        $( document ).ready(function() {
            setTimeout(function() {
                $("#me").hide(1500);
                $("#you").hide(1500);
            }, 3000);
        });
    </script>
<?php include('../footer.php'); ?>
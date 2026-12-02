<?php
require "../header.php";
include_once get_lang_path('lang_add_building_list.php');
$page = 0;
$common = Common::getInstance();

if (!empty($_GET['page'])) {
    $page = (int)$_GET['page'];
}
if (!empty($_GET['d_id'])) {
    $d_id = (int)$_GET['d_id'];
    $common->delete('tbl_add_building_info', $d_id, 'bldid');
    $common->delete('tbl_building_floor', $d_id, 'building_id');
    $common->delete('tbl_add_unit', $d_id, 'building_id');
    setFlashMessage("del");
    header("Location: list.php");
}
$paginator = new Paginator($page);

$count_data = $common->getSingeRow("select count(bldid) as total_count from tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid");
if (!empty($count_data)) {
    $paginator->setTotalCount((int)$count_data['total_count']);
}

$list = $common
    ->getQuery("SELECT b.*,b.name as complexname,b.address as b_address,o.name as develpername,o.*
FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid
 limit " . $paginator->limit . " offset " . $paginator->offset);

?>
    <div style="margin: auto;text-align: -webkit-center;">

        <div class="box box-info">
            <h3 class="box-title"><?php echo $_data['building_list']; ?></h3>

            <div class="topbackplusadd">
                <a class="btn btn-primary" data-toggle="tooltip" href="addbuilding.php"
                   data-original-title="<?php echo $_data['add_new_building_breadcam'];?>"><i class="fa fa-plus"></i></a>
            </div>

            <!-- /.box-header -->
            <div class="box-body">
                <table id="dt_table" class="table sakotable table-bordered table-striped dt-responsive">
                    <thead>
                    <tr>
                        <th><?php echo $_data['add_new_form_field_text_0']; ?></th>
                        <th><?php echo $_data['add_new_form_field_text_1']; ?></th>
                        <th><?php echo "Developer"; ?></th>
                        <th><?php echo $_data['add_new_form_field_text_4']; ?></th>
                        <th><?php echo $_data['add_new_form_field_text_5']; ?></th>
                        <th><?php echo $_data['add_new_form_field_text_14']; ?></th>
                        <th><?php echo $_data['action_text']; ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    foreach ($list as $row) {
                        $image = WEB_URL . 'img/no_image.jpg';
                        if (file_exists(ROOT_PATH . '/img/upload/' . $row['building_image']) && $row['building_image'] != '') {
                            $image = WEB_URL . 'img/upload/' . $row['building_image'];
                        }
                        ?>
                        <tr>
                            <td><img class="photo_img_round" style="width:50px;height:50px;"
                                     src="<?php echo $image; ?>"/></td>
                            <td>
                                <?php echo $row['complexname']; ?>
                            </td>
                            <td><?php echo $row['develpername']; ?></td>
                            <td><?php echo $row['secrataty_mobile']; ?></td>
                            <td><?php echo $row['b_address']; ?></h3></td>
                            <td><a class=""
                                   href="<?php echo WEB_URL; ?>building/managefloorlist.php?id=<?php echo $row['bldid']; ?>">View
                                    Floor</a></td>
                            <td><a class="btn btn-success" data-toggle="tooltip"
                                   href="viewbuilding.php?id=<?php echo $row['bldid']; ?>"
                                   data-original-title="<?php echo $_data['view_text']; ?>"><i
                                            class="fa fa-eye"></i></a>
                                <a class="btn btn-primary" data-toggle="tooltip"
                                   href="edit_building.php?id=<?php echo $row['bldid']; ?>"
                                   data-original-title="<?php echo $_data['edit_text']; ?>"><i class="fa fa-pencil"></i></a>
                                <a class="btn btn-danger" data-toggle="tooltip"
                                   onClick="deleteBuilding(<?php echo $row['bldid']; ?>);" href="#"
                                   data-original-title="<?php echo $_data['delete_text']; ?>"><i
                                            class="fa fa-trash-o"></i></a>

                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
                <div class="float-right">
                    <?php
                    if ($paginator->hasNext()) {
                        ?>
                        <a href="<?php echo $paginator->getNextUrl(); ?>" class="btn btn-info">Next</a>
                        <?php
                    }
                    ?>
                    <?php
                    if ($paginator->hasPrevious()) {
                        ?>
                        <a href="<?php echo $paginator->getPrevUrl(); ?>" class="btn btn-info">Prev</a>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
    </div>
    <script>
        $('#dt_table').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true,
            paging: false,
            bInfo: false
        });

        function deleteBuilding(id) {
            if (confirm("Make sure your floor and units also deleted?")) {
                window.location = 'list.php?d_id=' + id;
            }
        }
    </script>
<?php
include_once '../footer.php'
?>
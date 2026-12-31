<?php require_once __DIR__ . '/../../php_compat.php';
require('../header.php');

$common = Common::getInstance();

$id = 0;
$assign_modules = [];
$report_modules = [];
$buildings = [];
$developers = [];
if (!empty($_GET['dev_id'])) {
    $id = (int)$_GET['dev_id'];
}
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (empty($id)) {
        $id = (int)$_POST['dev_id'];
    }
    $assign_modules = gw_implode(',', $_POST['module_id']);
    $common->update('tbl_add_admin', ['assign_modules' => $assign_modules], "where aid='$id'");
    setFlashMessage("add");
    header("Location: " . EPMS_URL . 'developer/manage_reports.php');
} else {
    if (!empty($id)) {
        $record = $common->getSingeRow("SELECT * from tbl_add_admin  where aid= '" . $id . "'");
        $assign_modules = gw_explode(',', $record['assign_modules']);
        $assign_complex = $record['assign_complex'];
        if(!empty($assign_complex)){
            $buildings = $common->getQuery("select * from tbl_add_building_info where bldid in ($assign_complex)");
        }
    }
    $report_modules = $common->getQuery("select * from modules where  module_name!='' and module_name like '%Report%'");
    $developers = $common->getQuery("select * from tbl_add_admin");

}

?>
    <div class="box box-info">
    <h3 class="box-title">Developer Reports Management</h3>
    <form action="" method="post">

        <div class="box-body">
            <div class="form-group">
                <label for="role_id">Select Developer :</label>
                <select class="form-control" name="dev_id" id="dev_id">
                    <option value="0">Select Developer</option>
                    <?php
                    foreach ($developers as $dev) {
                        ?>
                        <option value="<?php echo($dev['aid']); ?>" <?php if (gw_eq($dev['aid'] , $id)) {
                            echo "selected";
                        } ?>><?php echo($dev['name']); ?></option>
                        <?php
                    } ?>
                </select>
            </div>

            <?php
            if (!empty($record)) {
                ?>
                <div class="form-group">
                    <p>Name : <?php echo $record['name']; ?></p>
                    <p>Phone : <?php echo $record['contactno']; ?></p>
                    <p>Phone : <?php echo $record['email']; ?></p>
                </div>

                <div class="form-group">
                    <h4><strong>Assigned Properties</strong></h4>
                    <?php
                    if(!empty($buildings)){
                        foreach ($buildings as $prop){
                            ?>
                            <p> <?php echo $prop['name']; ?></p>
                            <?php
                        }
                    }else{
                        echo "No Properties Assigned";
                    }
                    ?>
                </div>
                <?php

            }
            ?>

            <div class="clearfix"></div>
            <br>
            <div>
                <label for="dev_code">Reports Modules :</label>
                <div class="card float-left">
                    <?php
                    foreach ($report_modules as $prop) {
                        ?>
                        <div class="form-group" style="text-align: -webkit-center;margin-left: 10px">
                            <label style="display: flex;align-items: center;text-align: center"> <input type="checkbox" name="module_id[]"
                                    <?php
                                    if (gw_in_array($prop['module_id'], $assign_modules)) {
                                        echo "checked";
                                    } ?>  value="<?php echo $prop['module_id']; ?>"> <?php echo $prop['module_name']; ?>
                            </label>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>


            <div class="form-group buttonrightclass">
                <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                       value="Save and Proceed"/>
                &nbsp;
            </div>
        </div>
    </form>
    <div>
        <script>
            $('#dev_id').change(function () {
                if (parseInt($(this).val()) > 0) {
                    location.href = "?dev_id=" + $(this).val();
                }
            });
        </script>
<?php include('../footer.php'); ?>
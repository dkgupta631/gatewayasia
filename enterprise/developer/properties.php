<?php require_once __DIR__ . '/../../php_compat.php';
require('../header.php');

$common = Common::getInstance();

$id = 0;
$assign_complex = [];
$buildings = [];

if (!empty($_REQUEST['dev_id'])) {
    $id = (int)$_REQUEST['dev_id'];
}else{
    die("No data found");
}
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (empty($id)) {
        $id = (int)$_POST['dev_id'];
    }
    $assign_complex = gw_implode(',', $_POST['bldid']);
    $common->update('tbl_add_admin', ['assign_complex' => $assign_complex], "where aid='$id'");
    setFlashMessage("add");
    header("Location: " . EPMS_URL . 'developer/index.php');
} else {
    $record = $common->getSingeRow("SELECT * from tbl_add_admin  where aid= '" . $id . "'");
    $assign_complex = gw_explode(',', $record['assign_complex']);
    $buildings = $common->getQuery("select * from tbl_add_building_info");
}

?>
    <div class="box box-info">
    <h3 class="box-title">Developer Properties</h3>
    <form action="" method="post">

        <div class="box-body">
            <?php
            if (!empty($record)) {
                ?>
                <div class="form-group">
                    <p>Name : <?php echo $record['name']; ?></p>
                    <p>Phone : <?php echo $record['contactno']; ?></p>
                    <p>Units Available Per Complex : <?php echo $record['applicable_unit']; ?></p>
                </div>
                <?php
            }
            ?>

            <div class="clearfix"></div>
            <br>
            <div>
                <label for="dev_code">Assign Properties :</label>
                <div>
                    <?php
                    foreach ($buildings as $prop) {
                        ?>
                        <div class="form-group" style="text-align: -webkit-center;margin-left: 10px">
                            <label style="display: flex;align-items: center;text-align: center"> <input type="checkbox" name="bldid[]"
                                    <?php
                                    if (gw_in_array($prop['bldid'], $assign_complex)) {
                                        echo "checked";
                                    } ?>  value="<?php echo $prop['bldid']; ?>">
                                <?php echo $prop["name"]; ?><br>
                                <?php echo "Property code : BR_".$prop["bldid"]; ?>
                            </label>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>


            <div class="form-group buttonrightclass">
                <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                       value="Save"/>
                &nbsp;
            </div>
        </div>
    </form>
    <div>
<?php include('../footer.php'); ?>
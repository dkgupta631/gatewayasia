<?php require_once __DIR__ . '/../../php_compat.php';
require('../header.php');

$common = Common::getInstance();

$id = 0;
$assign_modules = [];
$general_modules = [
    "Dashboard",
    "Property-Management",
    "CRM-Rental",
    "CRM-Hotel",
    "Operation",
    "Account-Module",
    "Biller-Module",
    "Rate-Plan-Module",
    "User-Access-Settings",
    "User-Account-Management",
    "Management-Committee",
    "Complaints",
    "Maintenance",
    "Concierge-Management",
    "House-Keeping-Management",
    "Laundry-Management",
    "Construction-Module",
    "Agency",
    "Settings",
    "Report",
    "Control-Module",
    "CMS-Module",
    "Staff Management"
];

$report_modules = [];
$developers = [];
if (!empty($_GET['dev_id'])) {
    $id = (int)$_GET['dev_id'];
}
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (empty($id)) {
        $id = (int)$_POST['dev_id'];
    }
    $assign_modules = $_POST['module_id'];
    //delete all old
    $common->delete('dev_access', $id,"aid");
    //insert one by one
    foreach ($assign_modules as $module){
        $common->insert('dev_access',['dev_id'=>$id,'item'=>$module]);
    }
    setFlashMessage("add");
    header("Location: " . EPMS_URL . 'developer/developer_access.php');
} else {
    if (!empty($id)) {
        $record = $common->getSingeRow("SELECT * from tbl_add_admin  where aid= '" . $id . "'");
        $selected_modules = $common->getQuery("SELECT * from dev_access  where dev_id= '" . $record['aid'] . "'");
        foreach ($selected_modules as $item){
            $assign_modules[]=$item['item'];
        }
    }
    //$general_modules = $common->getQuery("select * from modules where module_name!='' and module_name not like '%Report%'");
   // $report_modules = $common->getQuery("select * from modules where  module_name!='' and module_name like '%Report%'");
    $developers = $common->getQuery("select * from tbl_add_admin");
}

?>
    <div class="box box-info">
    <h3 class="box-title">Roles & Privileges</h3>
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
                    <p>Units Available Per Complex : <?php echo $record['applicable_unit']; ?></p>
                </div>
                <?php
            }
            ?>

            <div class="clearfix"></div>
            <br>
            <div>
                <label for="dev_code">Assign Modules :</label>
                <div class="card float-left">
                    <?php
                    foreach ($general_modules as $name) {
                        ?>
                        <div class="form-group" style="text-align: -webkit-center;margin-left: 10px">
                            <label style="display: flex;align-items: center;text-align: center"> <input type="checkbox" name="module_id[]"
                                    <?php
                                    if (gw_in_array($name, $assign_modules)) {
                                        echo "checked";
                                    } ?>  value="<?php echo $name; ?>"> <?php echo $name; ?>
                            </label>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <br>
            </div>


            <div class="form-group buttonrightclass">
                <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                       value="Set Privileges"/>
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
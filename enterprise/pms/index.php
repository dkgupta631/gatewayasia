<?php
require('../header.php');
?>
    <div style="margin: auto;text-align: -webkit-center;margin-top: 100px;">

        <div style="display: flex;flex-direction: column;width: 400px;">
             <a href="addbuildinglist.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">Complex List</a>
             <a href="managefloorlist.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">Sub-Division</a>
             <a href="<?php echo EPMS_URL?>floor/index.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">Sub-Division Settings</a>
             <a href="<?php echo EPMS_URL?>unit/unitlist.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">Unit</a>
        </div>
    </div>
<?php include('../footer.php'); ?>
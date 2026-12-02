<?php
require "header.php";
?>
    <div style="margin: auto;text-align: -webkit-center;margin-top: 100px;">

        <div style="display: flex;flex-direction: column;width: 400px;">
<!--            <a href="property/list.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">PROPERTY</a>-->
            <a href="developer/index.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">DEVELOPER SETUP</a>
<!--            <a href="developer/developer_access.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">ROLES & PRIVILEGES</a>-->
<!--            <a href="developer/manage_reports.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">MANAGE REPORTS</a>-->
<!--            <a href="setting/roles.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">SETTINGS</a>-->
            <a href="setting/staff_users.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">MANAGE SUB-ADMIN</a>
            <a href="ticket/list.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">TICKET SYSTEM</a>
            <a href="#" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">SETUP DATABASE</a>
            <a href="pms/index.php" class="btn btn-primary btn-lg" style="margin-bottom: 10px" type="submit">PMS</a>
        </div>
    </div>
<?php
include_once 'footer.php'
?>
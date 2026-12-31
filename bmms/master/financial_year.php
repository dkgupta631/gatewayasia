<?php require_once __DIR__ . '/../../php_compat.php';
include('../../header.php');

if (!isset($_SESSION['objLogin'])) {
    header('Location: ' . WEB_URL . 'logout.php');
    die();
}

if ((int)$_SESSION['login_type'] !== 1) {
    redirectTo(WEB_URL . 'dashboard.php?ad=acd');
    die();
}

$developer_id = (int)$_SESSION['objLogin']['user_id'];
$message = '';
$message_type = 'success';

if (isset($_POST['save_financial_year'])) {
    $year_label = mysql_real_escape_string(gw_trim($_POST['year_label']), $link);
    $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
    $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';

    if ($year_label === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date) || gw_rel($start_date , '>',  $end_date)) {
        $message = 'Enter a financial year label and a valid start and end date.';
        $message_type = 'danger';
    } else {
        mysql_query("UPDATE financial_year_settings SET is_active = 0, updated_at = NOW() WHERE developer_id = $developer_id", $link);
        $save_query = "INSERT INTO financial_year_settings (developer_id, year_label, start_date, end_date, is_active, created_at, updated_at) VALUES ($developer_id, '$year_label', '$start_date', '$end_date', 1, NOW(), NOW())";
        if (mysql_query($save_query, $link)) {
            redirectTo(WEB_URL . 'bmms/master/financial_year.php?m=up');
            die();
        }
        $message = 'Unable to save the financial year. Please confirm the financial_year_settings database migration has been applied.';
        $message_type = 'danger';
    }
}

if (isset($_GET['m']) && $_GET['m'] === 'up') {
    $message = 'Financial year saved successfully.';
}

$active_financial_year = array('year_label' => '', 'start_date' => '', 'end_date' => '');
$financial_year_query = mysql_query("SELECT * FROM financial_year_settings WHERE developer_id = $developer_id AND is_active = 1 ORDER BY financial_year_id DESC LIMIT 1", $link);
if ($financial_year_query && ($financial_year = mysql_fetch_array($financial_year_query))) {
    $active_financial_year = $financial_year;
}
?>

<section class="content-header">
    <h1>Financial Year Settings</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Financial Year Settings</li>
    </ol>
</section>

<section class="content">
    <div class="row"><div class="col-md-8 col-md-offset-2">
        <?php if ($message !== '') { ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissable">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
                <?php echo gw_htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>
        <div class="box box-info">
            <div class="box-header"><h3 class="box-title">Active Financial Year</h3></div>
            <form method="post" action="<?php echo WEB_URL; ?>bmms/master/financial_year.php">
                <div class="box-body">
                    <div class="form-group">
                        <label for="year_label">Financial Year</label>
                        <input type="text" id="year_label" name="year_label" class="form-control" placeholder="Example: 2026-2027" required value="<?php echo gw_htmlspecialchars($active_financial_year['year_label'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" id="start_date" name="start_date" class="form-control" required value="<?php echo gw_htmlspecialchars($active_financial_year['start_date'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" id="end_date" name="end_date" class="form-control" required value="<?php echo gw_htmlspecialchars($active_financial_year['end_date'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <p class="text-muted">Saving a new year automatically makes it the active financial year for your developer account.</p>
                </div>
                <div class="box-footer"><button type="submit" name="save_financial_year" value="1" class="btn btn-primary"><i class="fa fa-save"></i> Save Financial Year</button></div>
            </form>
        </div>
    </div></div>
</section>

<?php include('../../footer.php'); ?>

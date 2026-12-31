<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if(!isset($_SESSION['objLogin']) || !gw_in_array((int)$_SESSION['login_type'], array(1,5), true) || !empty($_SESSION['objLogin']['subadmin'])) {
  header('Location: '.WEB_URL.'dashboard.php'); die();
}

if (empty($_SESSION['exchange_rate_csrf'])) $_SESSION['exchange_rate_csrf'] = bin2hex(openssl_random_pseudo_bytes(32));
$message = ''; $error = '';
$clockQuery=mysql_query('SELECT CURDATE() AS today',$link);
$clockRow=$clockQuery ? mysql_fetch_assoc($clockQuery) : false;
if(!$clockRow)throw new RuntimeException('Unable to read the business date.');
$businessToday=$clockRow['today'];
$effective_date=$businessToday;
if(isset($_POST['save_exchange_rate'])) {
  $rate = str_replace(',', '', gw_trim($_POST['usd_to_khr_rate']));
  $effective_date=isset($_POST['effective_date']) ? (string)$_POST['effective_date'] : '';
  $validDate=DateTime::createFromFormat('!Y-m-d',$effective_date);
  if (empty($_POST['exchange_rate_csrf']) || !hash_equals($_SESSION['exchange_rate_csrf'], (string)$_POST['exchange_rate_csrf'])) {
    $error = 'Your session has expired. Reload this page and try again.';
  } elseif(!$validDate || $validDate->format('Y-m-d')!==$effective_date || gw_rel($effective_date, '>', $businessToday)) {
    $error='Enter an effective date on or before today.';
  } elseif(!preg_match('/^\d{1,14}(?:\.\d{1,4})?$/D', $rate) || (float)$rate < 0.0001) {
    $error = 'Enter a valid positive USD to KHR exchange rate.';
  } else {
    $rate = gw_number_format((float)$rate, 4, '.', '');
    $user_id = (int)$_SESSION['objLogin']['user_id'];
    mysql_query('START TRANSACTION',$link);
    $saved=mysql_query("INSERT INTO currency_exchange_rate_history (from_currency,to_currency,effective_date,exchange_rate,updated_by) VALUES ('USD','KHR','".mysql_real_escape_string($effective_date,$link)."','$rate',$user_id)",$link);
    $latest=mysql_query("SELECT exchange_rate,updated_by FROM currency_exchange_rate_history WHERE from_currency='USD' AND to_currency='KHR' AND effective_date<=CURDATE() ORDER BY effective_date DESC,rate_history_id DESC LIMIT 1",$link);
    $latest=$latest ? mysql_fetch_assoc($latest) : false;
    if($saved && $latest){$latestRate=mysql_real_escape_string($latest['exchange_rate'],$link);$latestUser=(int)$latest['updated_by'];$saved=mysql_query("INSERT INTO currency_exchange_rates (from_currency,to_currency,exchange_rate,updated_by,updated_at) VALUES ('USD','KHR','$latestRate',$latestUser,NOW()) ON DUPLICATE KEY UPDATE exchange_rate=VALUES(exchange_rate),updated_by=VALUES(updated_by),updated_at=VALUES(updated_at)",$link);}else $saved=false;
    if($saved && mysql_query('COMMIT',$link))$message='USD to KHR exchange rate saved. Existing invoice rates remain unchanged.';else {mysql_query('ROLLBACK',$link);$error='Unable to save the exchange rate.';}

  }
}

$rate = '';
$current = mysql_query("SELECT exchange_rate, updated_at FROM currency_exchange_rates WHERE from_currency='USD' AND to_currency='KHR' LIMIT 1", $link);
if($row = mysql_fetch_array($current)) { $rate = $row['exchange_rate']; $updated_at = $row['updated_at']; }
?>
<section class="content-header"><h1>Exchange Rate</h1><ol class="breadcrumb"><li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li><li class="active">Exchange Rate</li></ol></section>
<section class="content"><div class="row"><div class="col-md-6"><div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">USD to Cambodian Riel</h3></div><form method="post"><input type="hidden" name="exchange_rate_csrf" value="<?php echo gw_htmlspecialchars($_SESSION['exchange_rate_csrf'],ENT_QUOTES,'UTF-8'); ?>"><div class="box-body">
<?php if($message) { ?><div class="alert alert-success"><?php echo gw_htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
<?php if($error) { ?><div class="alert alert-danger"><?php echo gw_htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
<div class="form-group"><label for="effective_date">Effective Date</label><input required type="date" class="form-control" id="effective_date" name="effective_date" max="<?php echo gw_htmlspecialchars($businessToday,ENT_QUOTES,'UTF-8'); ?>" value="<?php echo gw_htmlspecialchars($effective_date,ENT_QUOTES,'UTF-8'); ?>"></div>
<div class="form-group"><label for="usd_to_khr_rate">1 USD equals (KHR)</label><input id="usd_to_khr_rate" name="usd_to_khr_rate" type="number" min="0.0001" step="0.0001" required class="form-control" value="<?php echo gw_htmlspecialchars($rate, ENT_QUOTES, 'UTF-8'); ?>" placeholder="e.g. 4027"></div>
<?php if(!empty($updated_at)) { ?><p class="text-muted">Last updated: <?php echo gw_htmlspecialchars($updated_at, ENT_QUOTES, 'UTF-8'); ?></p><?php } ?>
</div><div class="box-footer"><button type="submit" name="save_exchange_rate" class="btn btn-primary">Save Exchange Rate</button></div></form></div></div></div></section>
<section class="content"><div class="box"><div class="box-header"><h3 class="box-title">Exchange Rate History</h3></div><div class="box-body"><table class="table table-bordered"><thead><tr><th>Effective Date</th><th>1 USD in KHR</th><th>Recorded At</th></tr></thead><tbody><?php $history=mysql_query("SELECT * FROM currency_exchange_rate_history WHERE from_currency='USD' AND to_currency='KHR' ORDER BY effective_date DESC,rate_history_id DESC LIMIT 100",$link);while($history && ($h=mysql_fetch_assoc($history))){ ?><tr><td><?php echo gw_htmlspecialchars($h['effective_date']==='1900-01-01' ? 'Existing rate (baseline)' : $h['effective_date'],ENT_QUOTES,'UTF-8'); ?></td><td><?php echo gw_number_format($h['exchange_rate'],4); ?></td><td><?php echo gw_htmlspecialchars($h['created_at'],ENT_QUOTES,'UTF-8'); ?></td></tr><?php } ?></tbody></table></div></div></section>
<?php include('../footer.php'); ?>

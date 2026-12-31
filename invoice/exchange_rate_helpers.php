<?php require_once __DIR__ . '/../php_compat.php';
function gateway_invoice_business_date($connection=null) {
    global $link;
    if($connection===null)$connection=$link;
    $q=mysql_query('SELECT CURDATE() AS today',$connection);
    if(!$q || !($row=mysql_fetch_assoc($q)))throw new RuntimeException('Unable to read the invoice business date.');
    return $row['today'];
}

function gateway_exchange_rate_for_date($date, $link) {
    $parsed=DateTime::createFromFormat('!Y-m-d',(string)$date);
    if(!$parsed || $parsed->format('Y-m-d')!==$date)throw new InvalidArgumentException('Invalid invoice date.');
    $q = mysql_query("SELECT exchange_rate,effective_date FROM currency_exchange_rate_history WHERE from_currency='USD' AND to_currency='KHR' AND effective_date<='".mysql_real_escape_string($date,$link)."' ORDER BY effective_date DESC,rate_history_id DESC LIMIT 1", $link);
    if (!$q) throw new RuntimeException('Unable to read invoice exchange rate.');
    $row = mysql_fetch_assoc($q);
    if (!$row || (float)$row['exchange_rate'] <= 0) throw new RuntimeException('Set a USD to KHR exchange rate for this invoice date first.');
    return $row;
}
function gateway_capture_invoice_rate($id, $link) {
    $q = mysql_query('SELECT invoice_date,invoice_exchange_rate FROM invoice WHERE invoice_id='.(int)$id,$link);
    if (!$q || !($row=mysql_fetch_assoc($q))) throw new RuntimeException('Invoice not found for exchange rate capture.');
    if ($row['invoice_exchange_rate'] !== null && (float)$row['invoice_exchange_rate']>0) return;
    $rate = gateway_exchange_rate_for_date($row['invoice_date'],$link);
    if (!mysql_query("UPDATE invoice SET invoice_exchange_rate='".mysql_real_escape_string($rate['exchange_rate'],$link)."',invoice_exchange_rate_date='".$rate['effective_date']."' WHERE invoice_id=".(int)$id.' AND invoice_exchange_rate IS NULL',$link)) throw new RuntimeException('Unable to capture invoice exchange rate.');
}
function gateway_auto_invoice_log($id,$event,$notes,$link) {
    $actor=isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
    $role=isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
    $origin=PHP_SAPI==='cli' ? 'Scheduled task' : 'Application';
    if(PHP_SAPI==='cli' && $event==='Updated')$origin='Maintenance';
    $event=mysql_real_escape_string($event,$link);$notes=mysql_real_escape_string($notes,$link);$origin=mysql_real_escape_string($origin,$link);
    $sql="INSERT INTO auto_invoice_log (invoice_id,invoice_no,invoice_complex,event,actor_id,actor_type,origin,notes) SELECT invoice_id,invoice_no,invoice_complex,'$event',$actor,$role,'$origin','$notes' FROM invoice WHERE invoice_id=".(int)$id." AND invoice_type IN ('auto_invoice','auto_bill_invoice')";
    if(!mysql_query($sql,$link))throw new RuntimeException('Unable to record auto invoice log.');
}

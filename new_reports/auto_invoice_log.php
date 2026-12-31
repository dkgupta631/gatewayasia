<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if(!isset($_SESSION['objLogin'])){header('Location: '.WEB_URL.'logout.php');exit;}
if((int)$_SESSION['login_type']!==5){
    $permission=mysql_query("SELECT p.`list` FROM privileges p JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Invoice Report'",$link);
    $allowed=$permission ? mysql_fetch_assoc($permission) : false;
    if(!$allowed || (int)$allowed['list']!==1){header('Location: '.WEB_URL.'dashboard.php?ad=acd');exit;}
}
function auto_log_escape($v){return gw_htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$scope=get_complex_query();
$query=mysql_query("SELECT l.*,i.invoice_customer_name,a.name AS actor_name FROM auto_invoice_log l JOIN tbl_add_building_info ON tbl_add_building_info.bldid=l.invoice_complex LEFT JOIN invoice i ON i.invoice_id=l.invoice_id LEFT JOIN tbl_add_admin a ON a.aid=l.actor_id AND l.actor_type=1 WHERE (".$scope.") ORDER BY l.log_id DESC",$link);
?>
<section class="content-header"><h1>Auto Invoice Log</h1></section>
<section class="content"><div class="box"><div class="box-body">
<table id="autoInvoiceLog" class="table table-bordered table-striped"><thead><tr><th>Invoice No</th><th>Customer</th><th>Action</th><th>User</th><th>Timestamp</th><th>Details</th></tr></thead><tbody>
<?php if($query)while($r=mysql_fetch_assoc($query)){ ?>
<tr><td><?php if(!empty($r['invoice_customer_name'])){ ?><a target="_blank" href="<?php echo WEB_URL.'invoice/view_invoice.php?id='.(int)$r['invoice_id']; ?>"><?php echo auto_log_escape($r['invoice_no']); ?></a><?php }else echo auto_log_escape($r['invoice_no']); ?></td><td><?php echo auto_log_escape($r['invoice_customer_name']); ?></td><td><?php echo auto_log_escape($r['event']); ?></td><td><?php echo auto_log_escape($r['origin']==='Scheduled task' ? 'Scheduled task' : ($r['actor_name'] ?: $r['origin'].' (user '.$r['actor_id'].', type '.$r['actor_type'].')')); ?></td><td><?php echo auto_log_escape($r['created_at']); ?></td><td><?php echo nl2br(auto_log_escape($r['notes'])); ?></td></tr>
<?php } ?>
</tbody></table></div></div></section>
<script>$(function(){$('#autoInvoiceLog').DataTable({order:[],scrollX:true,responsive:false,pageLength:25});});</script>
<?php include('../footer.php'); ?>

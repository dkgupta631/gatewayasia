<?php require_once __DIR__ . '/../php_compat.php';
$gaEscape = function ($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
if(empty($_SESSION['auto_invoice_notes_csrf']))$_SESSION['auto_invoice_notes_csrf']=bin2hex(openssl_random_pseudo_bytes(32));
// Generate Contract includes this before a contract exists: it passes the unit's biller in $gaNewContract.
$gaIsNew = isset($gaNewContract);
$gaContractId = $gaIsNew ? 0 : (int)$_GET['contractid'];
$gaGroups = array();
$gaResult = $gaIsNew ? false : mysql_query('SELECT * FROM contract_invoice WHERE type=1 AND contract_id=' . $gaContractId . ' ORDER BY invoice_date,auto_invoice_id', $link);
while ($gaResult && ($gaRow = mysql_fetch_assoc($gaResult))) {
    $gaRow['items'] = gateway_invoice_group_items($gaRow, $link);
    $gaRow['invoiced_total']=0;
    if(!empty($gaRow['schedule_uid'])){
        $gaIssued=mysql_query("SELECT COALESCE(SUM(invoice_net_total),0) total FROM invoice WHERE lead_id=".(int)$_GET['id']." AND invoice_schedule_uid='".mysql_real_escape_string($gaRow['schedule_uid'],$link)."' AND invoice_type='auto_invoice' AND COALESCE(is_delete,0)<>1",$link);
        if($gaIssued && ($gaSum=mysql_fetch_assoc($gaIssued)))$gaRow['invoiced_total']=$gaSum['total'];
    }
    $gaGroups[] = $gaRow;
}
$gaOptions = array();
$gaResult = mysql_query('SELECT payment_type_id,type_name FROM tbl_payment_types ORDER BY type_name', $link);
while ($gaResult && ($gaItem = mysql_fetch_assoc($gaResult))) { $gaOptions[] = $gaItem; }
$gaTotalsResult = $gaIsNew ? false : mysql_query('SELECT * FROM contract_invoice_total WHERE type=1 AND contract_id=' . $gaContractId . ' LIMIT 1', $link);
$gaTotals = $gaTotalsResult ? mysql_fetch_assoc($gaTotalsResult) : array();
$gaActualInvoices=$gaIsNew ? false : mysql_query("SELECT COALESCE(SUM(invoice_net_total),0) AS total FROM invoice WHERE lead_id=".(int)$_GET['id']." AND invoice_type='auto_invoice' AND is_delete<>1",$link);
if($gaActualInvoices && ($gaActualInvoiceRow=mysql_fetch_assoc($gaActualInvoices))){$gaTotals['total_invoice']=$gaActualInvoiceRow['total'];}
$gaTaxOptions=array();$gaTaxResult=mysql_query('SELECT id,tax_name,tax_rate FROM taxes ORDER BY tax_name,id',$link);while($gaTaxResult && ($gaTax=mysql_fetch_assoc($gaTaxResult)))$gaTaxOptions[]=$gaTax;
$gaBiller=$gaIsNew ? $gaNewContract['biller'] : gateway_contract_biller($gaContractId,$link);
// 2026-12-15: units shown beside "Line Items" - this contract's unit plus the units of its master / sub contracts.
$gaUnits = array();
$gaUnitSql = function ($where) use ($link) {
    $rows = array();
    $r = mysql_query("SELECT c.contract_id, c.contreact_ref_no, c.master_contract_id, u.uid, u.unit_no FROM tbl_contract c LEFT JOIN tbl_add_unit u ON c.contract_entity_type='unit' AND u.uid=c.contract_entity_id WHERE ".$where." ORDER BY c.contract_id", $link);
    while ($r && ($x = mysql_fetch_assoc($r))) $rows[] = $x;
    return $rows;
};
if ($gaIsNew) $gaUnits[] = array('uid'=>(int)$gaNewContract['unit_id'], 'unit'=>(string)$gaNewContract['unit_no'], 'ref'=>'', 'role'=>'', 'self'=>1);
$gaSelf = $gaIsNew ? array() : $gaUnitSql('c.contract_id='.$gaContractId);
if ($gaSelf) {
    $gaSelf = $gaSelf[0];
    $gaOpen = function_exists('gateway_contract_finished_sql') ? ' AND NOT '.gateway_contract_finished_sql('c') : '';
    $gaSubs = $gaUnitSql('c.master_contract_id='.(int)$gaSelf['contract_id'].$gaOpen);
    $gaIsSub = (int)$gaSelf['master_contract_id'] > 0;
    $gaUnits[] = array('uid'=>(int)$gaSelf['uid'], 'unit'=>(string)$gaSelf['unit_no'], 'ref'=>(string)$gaSelf['contreact_ref_no'], 'role'=>$gaIsSub ? 'Sub' : ($gaSubs ? 'Master' : ''), 'self'=>1);
    if ($gaIsSub) foreach ($gaUnitSql('c.contract_id='.(int)$gaSelf['master_contract_id']) as $x) $gaUnits[] = array('uid'=>(int)$x['uid'], 'unit'=>(string)$x['unit_no'], 'ref'=>(string)$x['contreact_ref_no'], 'role'=>'Master', 'self'=>0);
    foreach ($gaSubs as $x) $gaUnits[] = array('uid'=>(int)$x['uid'], 'unit'=>(string)$x['unit_no'], 'ref'=>(string)$x['contreact_ref_no'], 'role'=>'Sub', 'self'=>0);
}
$gaBillerTaxProfile = gateway_contract_biller_tax_profile($gaBiller, $link);
$gaEnabled = false;
foreach ($gaGroups as $gaGroup) { if (isset($gaGroup['auto_enabled']) ? (int)$gaGroup['auto_enabled']===1 : $gaGroup['yes_no'] === 'Yes') { $gaEnabled = true; } }
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/grouped-auto-invoice.css?v=<?php echo (int)filemtime(__DIR__.'/../assets/css/grouped-auto-invoice.css'); ?>">
<section class="content ga-auto-invoice" id="gaAutoInvoice">
  <input type="hidden" name="grouped_invoice_editor" value="1">
  <div class="ga-auto-header">
    <h3><i class="fa fa-file-text-o"></i> Auto Invoice</h3>
    <label class="ga-enable">Enable Auto Invoice <input type="checkbox" name="enable_auto_invoice" value="1" <?php echo $gaEnabled ? 'checked' : ''; ?>><span class="ga-switch"></span></label>
    <div class="ga-header-actions"><button type="button" class="ga-delete-groups ga-button ga-danger"><i class="fa fa-trash"></i> Delete</button><button type="button" class="ga-add-group ga-button"><i class="fa fa-plus"></i> Add</button></div>
  </div>
  <div id="gaInvoiceGroups"></div>
<div class="ga-summary">
    <label>Total Contract Value<input type="number" step="0.01" readonly name="total_contract_value" id="total_contract_value" value="0"></label>
    <label>Total Invoice<input type="number" step="0.01" readonly name="total_invoice" id="total_invoice" value="<?php echo $gaEscape(isset($gaTotals['total_invoice']) ? $gaTotals['total_invoice'] : 0); ?>"></label>
    <label>Total Outstanding<input type="number" step="0.01" readonly name="total_oustanding" id="total_oustanding" value="0"></label>
  </div>
  
  <?php if (!$gaIsNew) { ?>
  <div class="box" style="margin-top:20px"><div class="box-header"><h3 class="box-title">Issued Auto Invoices</h3></div><div class="box-body table-responsive"><table class="table table-bordered"><thead><tr><th>Invoice No</th><th>Invoice Date</th><th>Total</th><th>Paid</th><th>Balance</th><th>Action</th></tr></thead><tbody>
<?php
$gaBooking=(int)$_GET['id'];
$gaIssued=mysql_query("SELECT i.* FROM invoice i JOIN tbl_checklist_history h ON h.checlist_his_id=".$gaBooking." WHERE i.invoice_type='auto_invoice' AND COALESCE(i.is_delete,0)<>1 AND ((i.lead_id=h.checlist_his_id AND (i.deal_id=h.checklist_forin_id OR i.deal_id=h.checlist_his_id OR COALESCE(i.deal_id,0)=0)) OR (i.deal_id=h.checlist_his_id AND i.lead_id=h.checklist_forin_id)) ORDER BY i.invoice_date DESC,i.invoice_id DESC",$link);
if(!$gaIssued || !mysql_num_rows($gaIssued)){echo '<tr><td colspan="6">No auto invoices have been issued for this contract.</td></tr>';}
while($gaIssued && ($gi=mysql_fetch_assoc($gaIssued))){ ?>
<tr><td><?php echo $gaEscape($gi['invoice_no']); ?></td><td><?php echo $gaEscape(gateway_invoice_format_date($gi['invoice_date'])); ?></td><td><?php echo gw_number_format($gi['invoice_net_total'],2); ?></td><td><?php echo gw_number_format($gi['receipt_amount'],2); ?></td><td><?php echo gw_number_format($gi['balance_amount'],2); ?></td><td><a target="_blank" class="btn btn-success btn-sm" href="<?php echo WEB_URL.'invoice/view_invoice.php?id='.(int)$gi['invoice_id']; ?>">View</a></td></tr>
<?php } ?></tbody></table></div></div>
  <?php } ?>
</section>
<script>
window.gatewayInvoiceEditorData = <?php echo json_encode(gw_array_merge($gaBillerTaxProfile, array('templatesReady'=>gateway_invoice_template_supported($link,'contract_invoice') && gateway_invoice_template_supported($link,'cron_invoice') && gateway_invoice_template_supported($link),'units'=>$gaUnits,'itemStatuses'=>gateway_invoice_item_statuses(),'notesUrl'=>WEB_URL.'ajax/save_auto_invoice_notes.php','notesCsrf'=>$_SESSION['auto_invoice_notes_csrf'],'groups' => $gaGroups, 'billerPreviewUrl' => WEB_URL.'contract/edit_contract.php?biller_preview=1&contractid='.$gaContractId, 'options' => $gaOptions, 'taxes'=>$gaTaxOptions, 'contractRef' => isset($contreact_ref_no) ? $contreact_ref_no : '', 'isNew' => $gaIsNew, 'today' => gateway_invoice_business_date($link), 'contractEnd' => isset($row['contract_check_out']) ? $row['contract_check_out'] : '')), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="<?php echo WEB_URL; ?>assets/js/grouped-auto-invoice.js?v=<?php echo (int)filemtime(__DIR__.'/../assets/js/grouped-auto-invoice.js'); ?>"></script>

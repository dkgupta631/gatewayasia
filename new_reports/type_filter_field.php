<?php
$report_type_selection = isset($_GET['srh_type']) ? $_GET['srh_type'] : '';
if ($report_type_selection !== 'sales' && $report_type_selection !== 'rental' && $report_type_selection !== 'hotel') {
    $report_type_selection = '';
}
?>
<div class="table-form-inp" style="max-width:240px; margin-bottom:10px;">
  <label for="srh_type">Filter by Contract Type :</label>
  <select id="srh_type" name="srh_type" class="form-control">
    <option value="">All Types</option>
    <option value="sales"<?php echo $report_type_selection === 'sales' ? ' selected' : ''; ?>>Sales</option>
    <option value="rental"<?php echo $report_type_selection === 'rental' ? ' selected' : ''; ?>>Rental</option>
    <option value="hotel"<?php echo $report_type_selection === 'hotel' ? ' selected' : ''; ?>>Hotel</option>
  </select>
</div>

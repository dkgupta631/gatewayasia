<?php require_once __DIR__ . '/../../php_compat.php';
include('../../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];

// Developers use the report/module assignments maintained from
// developer_assign_modules.php; staff roles use the Work Orders list privilege.
$can_access_work_order_bom = gw_num($_SESSION['login_type']) == 5;
if(gw_num($_SESSION['login_type']) == 1) {
  $developer_module_qry = mysql_query("SELECT id FROM developer_assign_modules WHERE user_id = '" . (int)$user_id . "' AND module_name IN ('Work Orders', 'Maintenance') LIMIT 1", $link);
  $can_access_work_order_bom = $developer_module_qry && mysql_num_rows($developer_module_qry) > 0;
} elseif(gw_num($_SESSION['login_type']) != 5) {
  $accs_qry = mysql_query("SELECT p.`list` FROM privileges p JOIN modules m ON m.module_id = p.module WHERE p.user_type = '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Orders'", $link);
  $accs_row = $accs_qry ? mysql_fetch_array($accs_qry) : false;
  $can_access_work_order_bom = $accs_row && (int)$accs_row['list'] === 1;
}
if(!$can_access_work_order_bom) {
  header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  exit;
}

$work_order_id = isset($_GET['work_order_id']) ? (int)$_GET['work_order_id'] : 0;
if(!$work_order_id && isset($_POST['work_order_id'])) {
  $work_order_id = (int)$_POST['work_order_id'];
}

if(!$work_order_id){
  header("Location: " . WEB_URL . "bmms/work_order/work_order_list.php");
  die();
}

$result_wo = mysql_query("SELECT work_order_no FROM bmms_work_orders WHERE work_order_id = '" . $work_order_id . "'",$link);
$wo_row = mysql_fetch_array($result_wo);
if(!$wo_row){
  header("Location: " . WEB_URL . "bmms/work_order/work_order_list.php");
  die();
}
$work_order_no = $wo_row['work_order_no'];

$addinfo = 'none';
$msg = '';

if(isset($_POST['submitbom'])) {
  if(gw_num($_SESSION['login_type']) != 5 && gw_num($_SESSION['login_type']) != 1) {
    $accs_qry_post = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Orders'",$link);
    if($accs_row = mysql_fetch_array($accs_qry_post)){
      if(gw_num($accs_row['edit']) == 1) {
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $wo_items = isset($_POST['wo_item_id']) ? $_POST['wo_item_id'] : array();
  $item_types = isset($_POST['item_type']) ? $_POST['item_type'] : array();
  $item_desc = isset($_POST['item_description']) ? $_POST['item_description'] : array();
  $cost_prices = isset($_POST['cost_price']) ? $_POST['cost_price'] : array();
  $selling_prices = isset($_POST['selling_price']) ? $_POST['selling_price'] : array();

  mysql_query("DELETE FROM bmms_work_order_bom_items WHERE work_order_id = '" . (int)$work_order_id . "'", $link);

  $insert_count = 0;
  $total_rows = gw_count($wo_items);
  for($i = 0; gw_rel($i , '<',  $total_rows); $i++) {
    $wo_item_id = (int)$wo_items[$i];
    $line_type = isset($item_types[$i]) ? mysql_real_escape_string($item_types[$i]) : '';
    $description = isset($item_desc[$i]) ? mysql_real_escape_string(gw_trim($item_desc[$i])) : '';
    $line_no = gw_num($i) + 1;

    if(gw_num($wo_item_id) > 0 && ($line_type === 'Labour' || $line_type === 'Material')) {
      $item_result = mysql_query("SELECT wo_item_id FROM bmms_wo_items WHERE wo_item_id = '" . (int)$wo_item_id . "' AND status = 1", $link);
      if(!mysql_fetch_array($item_result)) {
        continue;
      }
      $cost_price = isset($cost_prices[$i]) && gw_is_numeric($cost_prices[$i]) ? gw_max(0, (float)$cost_prices[$i]) : 0;
      $selling_price = isset($selling_prices[$i]) && gw_is_numeric($selling_prices[$i]) ? gw_max(0, (float)$selling_prices[$i]) : 0;
      $sql = "INSERT INTO bmms_work_order_bom_items (work_order_id, line_no, wo_item_id, cost_price, selling_price, item_type, description, created_at, created_by) VALUES ('" . (int)$work_order_id . "', '" . (int)$line_no . "', '" . (int)$wo_item_id . "', '" . $cost_price . "', '" . $selling_price . "', '" . $line_type . "', '" . $description . "', NOW(), '" . (int)$user_id . "')";
      if(mysql_query($sql, $link)) {
        $insert_count++;
      }
    }
  }

  $addinfo = 'block';
  $msg = gw_num($insert_count) > 0 ? "BOM Saved Successfully" : "No valid BOM item was added.";
}

$result_items = mysql_query("SELECT wo_item_id, item_name, item_price, selling_price FROM bmms_wo_items WHERE status = 1 ORDER BY item_name ASC",$link);
$wo_items_list = array();
if($result_items) {
  while($item = mysql_fetch_array($result_items)) {
    $wo_items_list[] = $item;
  }
}

$result_bom = mysql_query("SELECT bom.*, master.item_price AS master_cost_price, master.selling_price AS master_selling_price FROM bmms_work_order_bom_items bom LEFT JOIN bmms_wo_items master ON master.wo_item_id = bom.wo_item_id WHERE bom.work_order_id = '" . (int)$work_order_id . "' ORDER BY bom.line_no ASC, bom.bom_id ASC",$link);
$bom_rows = array();
if($result_bom) {
  while($row = mysql_fetch_array($result_bom)) {
    $bom_rows[] = $row;
  }
}

if(gw_count($bom_rows) == 0) {
  $bom_rows[] = array(
    'wo_item_id' => '',
    'cost_price' => 0,
    'selling_price' => 0,
    'item_type' => 'Labour',
    'description' => ''
  );
}
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>BOM for Work Order <?php echo gw_htmlspecialchars($work_order_no); ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="<?php echo WEB_URL?>bmms/work_order/work_order_list.php">Work Orders</a></li>
    <li class="active">Work Order BOM</li>
  </ol>
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;">
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bmms/work_order/work_order_list.php" data-original-title="Back"><i class="fa fa-reply"></i></a>
  </div>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i> Success!</h4>
        <?php echo $msg; ?>
      </div>

      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title">Bill of Materials</h3>
        </div>

        <form onSubmit="return validateBomForm();" action="<?php echo WEB_URL; ?>bmms/work_order/work_order_bom.php?work_order_id=<?php echo $work_order_id; ?>" method="post">
          <div class="box-body bdr-0 input-main bdr-table dt-none" style="border-radius:10px !important;">
            <div class="table-responsive">
              <table class="table table-bordered table-striped dt-responsive" id="bomTable">
                <thead>
                  <tr>
                    <th style="width:70px;">Serial No</th>
                    <th>Item Name</th>
                    <th style="width:130px;">Cost</th>
                    <th style="width:130px;">Selling Price</th>
                    <th style="width:160px;">Type</th>
                    <th>Description</th>
                    <th style="width:120px;">Action</th>
                  </tr>
                </thead>
                <tbody id="bomRows">
                  <tr id="bomTemplateRow" style="display:none;">
                    <td class="bom-serial">0</td>
                    <td>
                      <select class="form-control wo-item-select">
                        <option value="">-- Select Item --</option>
                        <?php foreach($wo_items_list as $item) { ?>
                          <option value="<?php echo (int)$item['wo_item_id']; ?>" data-cost="<?php echo gw_number_format((float)$item['item_price'], 2, '.', ''); ?>" data-selling-price="<?php echo gw_number_format((float)$item['selling_price'], 2, '.', ''); ?>"><?php echo gw_htmlspecialchars($item['item_name']); ?></option>
                        <?php } ?>
                      </select>
                    </td>
                    <td><input type="number" class="form-control bom-cost" min="0" step="0.01" value="0.00"></td>
                    <td><input type="number" class="form-control bom-selling-price" min="0" step="0.01" value="0.00"></td>
                    <td>
                      <select class="form-control item-type-select">
                        <option value="Labour">Labour</option>
                        <option value="Material">Material</option>
                      </select>
                    </td>
                    <td>
                      <textarea class="form-control" rows="2" placeholder="Description"></textarea>
                    </td>
                    <td>
                      <button type="button" class="btn btn-success btn-sm add-bom-row">+</button>
                      <button type="button" class="btn btn-danger btn-sm remove-bom-row" style="display:none;">-</button>
                    </td>
                  </tr>

                  <?php foreach($bom_rows as $index => $row): ?>
                    <tr class="bom-row">
                      <td class="bom-serial"><?php echo gw_num($index) + 1; ?></td>
                      <td>
                        <select name="wo_item_id[]" class="form-control wo-item-select">
                          <option value="">-- Select Item --</option>
                          <?php foreach($wo_items_list as $item) { ?>
                            <option value="<?php echo (int)$item['wo_item_id']; ?>" data-cost="<?php echo gw_number_format((float)$item['item_price'], 2, '.', ''); ?>" data-selling-price="<?php echo gw_number_format((float)$item['selling_price'], 2, '.', ''); ?>" <?php echo ((int)$item['wo_item_id'] == (int)$row['wo_item_id']) ? 'selected' : ''; ?>>
                              <?php echo gw_htmlspecialchars($item['item_name']); ?>
                            </option>
                          <?php } ?>
                        </select>
                      </td>
                      <td><input type="number" name="cost_price[]" class="form-control bom-cost" min="0" step="0.01" value="<?php echo gw_number_format((float)(isset($row['cost_price']) && $row['cost_price'] !== null ? $row['cost_price'] : $row['master_cost_price']), 2, '.', ''); ?>"></td>
                      <td><input type="number" name="selling_price[]" class="form-control bom-selling-price" min="0" step="0.01" value="<?php echo gw_number_format((float)(isset($row['selling_price']) && $row['selling_price'] !== null ? $row['selling_price'] : $row['master_selling_price']), 2, '.', ''); ?>"></td>
                      <td>
                        <select name="item_type[]" class="form-control item-type-select">
                          <option value="Labour" <?php echo (($row['item_type'] == 'Labour' || $row['item_type'] == '') ? 'selected' : ''); ?>>Labour</option>
                          <option value="Material" <?php echo ($row['item_type'] == 'Material' ? 'selected' : ''); ?>>Material</option>
                        </select>
                      </td>
                      <td>
                        <textarea name="item_description[]" class="form-control" rows="2" placeholder="Description"><?php echo gw_htmlspecialchars(isset($row['description']) ? $row['description'] : ''); ?></textarea>
                      </td>
                      <td>
                        <button type="button" class="btn btn-success btn-sm add-bom-row">+</button>
                        <button type="button" class="btn btn-danger btn-sm remove-bom-row" style="display:none;">-</button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="row" style="margin:15px 0 0;">
              <div class="col-sm-3 col-sm-offset-6"><strong>Total Cost:</strong> <span id="bomTotalCost">0.00</span></div>
              <div class="col-sm-3"><strong>Total Selling Price:</strong> <span id="bomTotalSellingPrice">0.00</span></div>
            </div>

            <div class="buttonrightclass" style="margin-top:15px;">
              <input type="submit" name="submitbom" class="table-form-save-btn ouis ppp" value="Save"/>
              &nbsp;
              <a href="<?php echo WEB_URL; ?>bmms/work_order/work_order_list.php" class="table-form-reset-btn ouis ppp">Cancel</a>
            </div>
          </div>
          <input type="hidden" name="work_order_id" value="<?php echo $work_order_id; ?>">
        </form>
      </div>
    </div>
  </div>
</section>

<script>
  function reIndexBomRows() {
    var rows = document.querySelectorAll('#bomRows .bom-row');
    var total = rows.length;

    rows.forEach(function(row, index){
      var serialCell = row.querySelector('.bom-serial');
      if(serialCell) {
        serialCell.textContent = (index + 1);
      }

      var addBtn = row.querySelector('.add-bom-row');
      var removeBtn = row.querySelector('.remove-bom-row');

      if(index === total - 1) {
        addBtn.style.display = 'inline-block';
      } else {
        addBtn.style.display = 'none';
      }

      if(total > 1) {
        removeBtn.style.display = 'inline-block';
      } else {
        removeBtn.style.display = 'none';
      }
    });
    updateBomTotals();
  }

  function updateBomRowPrices(row) {
    var selectedOption = row.querySelector('.wo-item-select option:checked');
    var cost = selectedOption && selectedOption.value ? parseFloat(selectedOption.getAttribute('data-cost')) || 0 : 0;
    var sellingPrice = selectedOption && selectedOption.value ? parseFloat(selectedOption.getAttribute('data-selling-price')) || 0 : 0;
    row.querySelector('.bom-cost').value = cost.toFixed(2);
    row.querySelector('.bom-selling-price').value = sellingPrice.toFixed(2);
    updateBomTotals();
  }

  function updateBomTotals() {
    var totalCost = 0;
    var totalSellingPrice = 0;
    document.querySelectorAll('#bomRows .bom-row').forEach(function(row) {
      totalCost += parseFloat(row.querySelector('.bom-cost').value) || 0;
      totalSellingPrice += parseFloat(row.querySelector('.bom-selling-price').value) || 0;
    });
    document.getElementById('bomTotalCost').textContent = totalCost.toFixed(2);
    document.getElementById('bomTotalSellingPrice').textContent = totalSellingPrice.toFixed(2);
  }

  function addBomRow() {
    var template = document.getElementById('bomTemplateRow');
    var row = template.cloneNode(true);
    row.removeAttribute('id');
    row.classList.add('bom-row');
    row.style.display = '';

    row.querySelector('.bom-serial').textContent = '0';
    row.querySelector('.add-bom-row').addEventListener('click', addBomRow);
    row.querySelector('.remove-bom-row').addEventListener('click', function(){
      removeBomRow(this);
    });

    var itemSel = row.querySelector('.wo-item-select');
    itemSel.setAttribute('name', 'wo_item_id[]');
    row.querySelector('.item-type-select').setAttribute('name', 'item_type[]');
    row.querySelector('textarea').setAttribute('name', 'item_description[]');
    row.querySelector('.bom-cost').setAttribute('name', 'cost_price[]');
    row.querySelector('.bom-selling-price').setAttribute('name', 'selling_price[]');
    itemSel.addEventListener('change', function(){
      updateBomRowPrices(row);
    });
    row.querySelectorAll('.bom-cost, .bom-selling-price').forEach(function(input){
      input.addEventListener('input', updateBomTotals);
    });

    document.getElementById('bomRows').appendChild(row);
    reIndexBomRows();
  }

  function removeBomRow(button) {
    var row = button.closest('.bom-row');
    var rows = document.querySelectorAll('#bomRows .bom-row');

    if(rows.length > 1) {
      row.remove();
      reIndexBomRows();
    }
  }

  function validateBomForm() {
    var rows = document.querySelectorAll('#bomRows .bom-row');
    if(rows.length === 0) {
      alert('Please add at least one BOM line.');
      return false;
    }

    for(var i = 0; i < rows.length; i++) {
      var item = rows[i].querySelector('select[name="wo_item_id[]"]').value;
      if(!item) {
        alert('Please select item in row ' + (i + 1));
        return false;
      }
      var type = rows[i].querySelector('select[name="item_type[]"]').value;
      if(type !== 'Labour' && type !== 'Material') {
        alert('Please select valid type in row ' + (i + 1));
        return false;
      }
    }

    return true;
  }

  document.addEventListener('DOMContentLoaded', function(){
    var addButtons = document.querySelectorAll('.add-bom-row');
    var removeButtons = document.querySelectorAll('.remove-bom-row');

    addButtons.forEach(function(button){
      button.addEventListener('click', addBomRow);
    });

    removeButtons.forEach(function(button){
      button.addEventListener('click', function(){
        removeBomRow(this);
      });
    });

    document.querySelectorAll('.wo-item-select').forEach(function(select){
      select.addEventListener('change', function(){
        updateBomRowPrices(select.closest('.bom-row'));
      });
    });
    document.querySelectorAll('.bom-cost, .bom-selling-price').forEach(function(input){
      input.addEventListener('input', updateBomTotals);
    });

    reIndexBomRows();
  });
</script>

<?php include('../../footer.php'); ?>

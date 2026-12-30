<style>
#gatewayInvoiceSplitModal .modal-dialog { width: 95%; max-width: 1250px; }
#gatewayInvoiceSplitModal .modal-body { max-height: 68vh; overflow: auto; }
#gatewayInvoiceSplitTable th, #gatewayInvoiceSplitTable td { vertical-align: middle; }
#gatewayInvoiceSplitTable .gateway-split-quantity,
#gatewayInvoiceSplitTable .gateway-split-rate,
#gatewayInvoiceSplitTable .gateway-split-total { text-align: right; min-width: 105px; }
#gatewayInvoiceSplitTable .gateway-split-unit { min-width: 150px; }
#gatewayInvoiceSplitTable .gateway-split-item { min-width: 220px; }
#gatewayInvoiceSplitTable .gateway-split-action { width: 55px; text-align: center; }
#gatewayInvoiceSplitTable tfoot td { text-align: right; }
#gatewayInvoiceSplitSaveStatus { margin-right: 10px; }
#gatewayInvoiceSplitContent > .clearfix { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
#gatewayInvoiceSplitContent > .clearfix::before, #gatewayInvoiceSplitContent > .clearfix::after { display: none; }
#gatewayInvoiceSplitContent > .clearfix p { margin: 0; color: #475569; }
#gatewayInvoiceSplitContent > .clearfix strong { color: #1e293b; }
#gatewayInvoiceSplitAddLine { background: #364978 !important; border-color: #364978 !important; border-radius: 8px; font-weight: 600; }
#gatewayInvoiceSplitTable > thead > tr > th { background: #f1f5f9; color: #475569 !important; font-size: 12px !important; font-weight: 600; padding: 10px; border-color: #e3e8f0; }
#gatewayInvoiceSplitTable > tbody > tr > td, #gatewayInvoiceSplitTable > tfoot > tr > td, #gatewayInvoiceSplitTable > tfoot > tr > th { padding: 10px; border-color: #e3e8f0; }
#gatewayInvoiceSplitTable > tfoot > tr > td, #gatewayInvoiceSplitTable > tfoot > tr > th { background: #f8fafc; font-weight: 700; color: #1e293b; }
#gatewayInvoiceSplitTable .gateway-split-empty td { padding: 28px 10px; text-align: center; color: #64748b; background: #fff; }
#gatewayInvoiceSplitModal .modal-footer .btn-warning { background: #16a34a !important; border-color: #16a34a !important; color: #fff !important; }
#gatewayInvoiceSplitModal .modal-footer .btn-success, #gatewayInvoiceSplitModal .modal-footer .btn-primary { background: #fff !important; border: 1px solid #d6dbe6 !important; color: #364978 !important; box-shadow: none !important; }
#gatewayInvoiceSplitTable .gateway-split-delete { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; padding: 0 !important; background: #fef2f2 !important; border: 1px solid #f6caca !important; border-radius: 8px; color: #dc2626 !important; font-size: 14px; }
#gatewayInvoiceSplitTable .gateway-split-delete .fa { margin: 0 !important; padding: 0 !important; }
#gatewayInvoiceSplitTable .gateway-split-delete:hover { background: #dc2626 !important; color: #fff !important; }
.gateway-split-print-value { display: none; }
@media print {
  @page gateway-invoice-split { size: A4 landscape; margin: 10mm; }
  body.gateway-print-invoice-split { page: gateway-invoice-split; width: 277mm !important; margin: 0 !important; padding: 0 !important; }
  body.gateway-print-invoice-split * { visibility: hidden !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal,
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal * { visibility: visible !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal { display: block !important; position: absolute !important; left: 0; top: 0; width: 277mm !important; margin: 0 !important; padding: 0 !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal .modal-dialog { width: 100% !important; margin: 0 !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal .modal-content { border: 0 !important; box-shadow: none !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal .modal-header { padding: 5mm 3mm !important; border: 0 !important; background: #3c5688 !important; color: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal .modal-title { font-size: 16pt !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal .modal-body { max-height: none !important; overflow: visible !important; padding: 5mm 3mm 0 !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal .modal-footer,
  body.gateway-print-invoice-split #gatewayInvoiceSplitModal .close,
  body.gateway-print-invoice-split #gatewayInvoiceSplitAddLine,
  body.gateway-print-invoice-split #gatewayInvoiceSplitLoading,
  body.gateway-print-invoice-split #gatewayInvoiceSplitError,
  body.gateway-print-invoice-split #gatewayInvoiceSplitSuccess,
  body.gateway-print-invoice-split .gateway-split-action { display: none !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitContent { display: block !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitContent > .clearfix { margin-bottom: 3mm !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitContent p { margin: 0 0 3mm !important; font-size: 10pt !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable { width: 100% !important; max-width: 100% !important; table-layout: fixed !important; border-collapse: collapse !important; font-size: 9pt !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable th,
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable td { padding: 2mm !important; white-space: normal !important; overflow-wrap: anywhere !important; word-break: break-word !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable th:nth-child(1),
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable td:nth-child(1) { width: 19% !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable th:nth-child(2),
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable td:nth-child(2) { width: 43% !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable th:nth-child(3),
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable td:nth-child(3) { width: 11% !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable th:nth-child(4),
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable td:nth-child(4) { width: 14% !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable th:nth-child(5),
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable td:nth-child(5) { width: 13% !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable thead { display: table-header-group; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable tfoot { display: table-row-group; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable tr { page-break-inside: avoid; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable select,
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable input { width: 100% !important; height: auto !important; border: 0 !important; box-shadow: none !important; padding: 0 !important; background: transparent !important; font: inherit !important; color: #000 !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable select { display: none !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitTable .gateway-split-print-value { display: block !important; white-space: normal !important; overflow-wrap: anywhere !important; word-break: break-word !important; }
  body.gateway-print-invoice-split #gatewayInvoiceSplitCount { margin-top: 3mm !important; }
}
</style>

<div class="modal fade" id="gatewayInvoiceSplitModal" tabindex="-1" role="dialog" aria-labelledby="gatewayInvoiceSplitTitle">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="gatewayInvoiceSplitTitle">Invoice Split</h4>
      </div>
      <div class="modal-body">
        <div id="gatewayInvoiceSplitLoading" class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading invoice split...</div>
        <div id="gatewayInvoiceSplitError" class="alert alert-danger" style="display:none"></div>
        <div id="gatewayInvoiceSplitSuccess" class="alert alert-success" style="display:none"></div>
        <div id="gatewayInvoiceSplitContent" style="display:none">
          <div class="clearfix">
            <p class="pull-left"><strong id="gatewayInvoiceSplitNumber"></strong> &middot; Issued total: <strong id="gatewayInvoiceSplitIssuedTotal"></strong></p>
            <button type="button" class="btn btn-primary pull-right" id="gatewayInvoiceSplitAddLine"><i class="fa fa-plus"></i> Add Split Line</button>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="gatewayInvoiceSplitTable">
              <thead><tr><th>Unit No.</th><th>Item</th><th>Quantity</th><th>Unit Rate (USD)</th><th>Total (USD)</th><th class="gateway-split-action">Action</th></tr></thead>
              <tbody></tbody>
              <tfoot><tr><th colspan="4" class="text-right">Breakdown total</th><td id="gatewayInvoiceSplitBreakdownTotal"></td><td class="gateway-split-action"></td></tr></tfoot>
            </table>
          </div>
          <p id="gatewayInvoiceSplitCount" class="text-muted"></p>
        </div>
      </div>
      <div class="modal-footer">
        <span id="gatewayInvoiceSplitSaveStatus" class="text-muted"></span>
        <button type="button" class="btn btn-warning" id="gatewayInvoiceSplitSave" disabled><i class="fa fa-save"></i> Save Invoice Split</button>
        <button type="button" class="btn btn-success" id="gatewayInvoiceSplitPrint" disabled><i class="fa fa-print"></i> Print</button>
        <button type="button" class="btn btn-primary" id="gatewayInvoiceSplitExport" disabled><i class="fa fa-file-excel-o"></i> Export Excel</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
(function ($) {
  var currentInvoiceId = 0;
  var currentInvoiceNumber = '';
  var unitOptions = [];
  var itemOptions = [];

  function money(value) {
    return Number(value || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function numericValue(value) {
    var number = Number(value);
    return isFinite(number) ? number : 0;
  }

  function safeExportValue(value) {
    value = String(value == null ? '' : value).trim();
    return /^[=+\-@]/.test(value) ? "'" + value : value;
  }

  function addOption(select, value, label, selected) {
    $('<option>').val(value).text(label).prop('selected', !!selected).appendTo(select);
  }

  function buildSelect(options, currentValue, cssClass, placeholder) {
    var select = $('<select class="form-control">').addClass(cssClass);
    addOption(select, '', placeholder, !currentValue);
    var found = false;
    $.each(options || [], function (_, option) {
      var value = typeof option === 'object' ? option.name : option;
      if (String(value) === String(currentValue)) { found = true; }
      addOption(select, value, value, String(value) === String(currentValue));
    });
    if (currentValue && !found) {
      addOption(select, currentValue, currentValue, true);
    }
    return select;
  }

  function updateSummary() {
    var total = 0;
    var count = 0;
    $('#gatewayInvoiceSplitTable tbody tr.gateway-split-row').each(function () {
      var quantity = numericValue($(this).find('.gateway-split-quantity').val());
      var rate = numericValue($(this).find('.gateway-split-rate').val());
      var lineTotal = Math.round(quantity * rate * 100) / 100;
      $(this).find('.gateway-split-total').val(lineTotal.toFixed(2));
      total += lineTotal;
      count++;
    });
    $('#gatewayInvoiceSplitBreakdownTotal').text(money(total));
    $('#gatewayInvoiceSplitTable .gateway-split-empty').remove();
    if (count === 0) {
      $('#gatewayInvoiceSplitTable tbody').append('<tr class="gateway-split-empty"><td colspan="6">No split lines yet. Click "Add Split Line" to start.</td></tr>');
    }
    $('#gatewayInvoiceSplitCount').text(count + ' line item(s)');
    $('#gatewayInvoiceSplitSave,#gatewayInvoiceSplitPrint,#gatewayInvoiceSplitExport').prop('disabled', count === 0);
  }

  function addLine(item) {
    item = item || {};
    var row = $('<tr class="gateway-split-row">');
    $('<td>').append(buildSelect(unitOptions, item.unit_no || '', 'gateway-split-unit', 'Select unit')).appendTo(row);
    $('<td>').append(buildSelect(itemOptions, item.item_name || '', 'gateway-split-item', 'Select item')).appendTo(row);
    $('<td>').append($('<input type="number" class="form-control gateway-split-quantity" min="0.01" step="0.01">').val(numericValue(item.quantity || 1).toFixed(2))).appendTo(row);
    $('<td>').append($('<input type="number" class="form-control gateway-split-rate" min="0" step="0.01">').val(numericValue(item.unit_rate).toFixed(2))).appendTo(row);
    $('<td>').append($('<input type="text" class="form-control gateway-split-total" readonly>').val(numericValue(item.total_amount).toFixed(2))).appendTo(row);
    $('<td class="gateway-split-action">').append('<button type="button" class="btn btn-danger btn-sm gateway-split-delete" title="Delete line"><i class="fa fa-trash-o"></i></button>').appendTo(row);
    $('#gatewayInvoiceSplitTable tbody').append(row);
    updateSummary();
  }

  function renderData(data) {
    currentInvoiceNumber = data.invoice_no || ('invoice-' + currentInvoiceId);
    unitOptions = data.unit_options || unitOptions || [];
    itemOptions = data.item_options || itemOptions || [];
    $('#gatewayInvoiceSplitNumber').text(currentInvoiceNumber);
    $('#gatewayInvoiceSplitIssuedTotal').text('$' + money(data.issued_total));
    $('#gatewayInvoiceSplitTable tbody').empty();
    $.each(data.items || [], function (_, item) { addLine(item); });
    if (!data.items || !data.items.length) { updateSummary(); }
    $('#gatewayInvoiceSplitLoading').hide();
    $('#gatewayInvoiceSplitContent').show();
  }

  function resetModal() {
    $('#gatewayInvoiceSplitLoading').show();
    $('#gatewayInvoiceSplitError,#gatewayInvoiceSplitSuccess').hide().empty();
    $('#gatewayInvoiceSplitContent').hide();
    $('#gatewayInvoiceSplitTable tbody').empty();
    $('#gatewayInvoiceSplitSave,#gatewayInvoiceSplitPrint,#gatewayInvoiceSplitExport').prop('disabled', true);
    $('#gatewayInvoiceSplitSaveStatus').empty();
    currentInvoiceId = 0;
    currentInvoiceNumber = '';
    unitOptions = [];
    itemOptions = [];
  }

  function showError(message) {
    $('#gatewayInvoiceSplitError').text(message).show();
    $('#gatewayInvoiceSplitSuccess').hide();
  }

  function preparePrintValues() {
    $('#gatewayInvoiceSplitTable .gateway-split-print-value').remove();
    $('#gatewayInvoiceSplitTable select').each(function () {
      $('<span class="gateway-split-print-value">').text($(this).val() || '').insertAfter(this);
    });
  }

  $('body').on('click', '.gateway-invoice-split-button', function () {
    var invoiceId = parseInt($(this).attr('data-invoice-id'), 10) || 0;
    resetModal();
    currentInvoiceId = invoiceId;
    // The page content's entrance animation creates its own stacking layer, so a modal left
    // inside it opens underneath the backdrop and cannot be clicked. Open it from <body>.
    $('#gatewayInvoiceSplitModal').appendTo(document.body).modal('show');
    $.ajax({
      url: '<?php echo WEB_URL; ?>invoice/invoice_split_data.php',
      type: 'GET',
      dataType: 'json',
      cache: false,
      data: { id: invoiceId }
    }).done(function (response) {
      if (!response || !response.success || !response.data) {
        $('#gatewayInvoiceSplitLoading').hide();
        showError(response && response.message ? response.message : 'Unable to load invoice split.');
        return;
      }
      renderData(response.data);
    }).fail(function (xhr) {
      $('#gatewayInvoiceSplitLoading').hide();
      showError(xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unable to load invoice split.');
    });
  });

  $('#gatewayInvoiceSplitAddLine').on('click', function () { addLine({}); });

  $('#gatewayInvoiceSplitTable').on('input change', '.gateway-split-quantity,.gateway-split-rate', updateSummary);
  $('#gatewayInvoiceSplitTable').on('click', '.gateway-split-delete', function () {
    $(this).closest('tr').remove();
    updateSummary();
  });

  $('#gatewayInvoiceSplitSave').on('click', function () {
    var items = [];
    var invalidLine = 0;
    $('#gatewayInvoiceSplitTable tbody tr.gateway-split-row').each(function (index) {
      var item = {
        unit_no: $(this).find('.gateway-split-unit').val() || '',
        item_name: $(this).find('.gateway-split-item').val() || '',
        quantity: numericValue($(this).find('.gateway-split-quantity').val()),
        unit_rate: numericValue($(this).find('.gateway-split-rate').val())
      };
      if (!item.unit_no || !item.item_name || item.quantity <= 0 || item.unit_rate < 0) {
        invalidLine = index + 1;
        return false;
      }
      items.push(item);
    });
    if (invalidLine) {
      showError('Complete the unit, item, quantity and unit rate on line ' + invalidLine + '.');
      return;
    }
    if (!items.length) {
      showError('Add at least one split line item.');
      return;
    }

    var button = $(this).prop('disabled', true);
    $('#gatewayInvoiceSplitError,#gatewayInvoiceSplitSuccess').hide();
    $('#gatewayInvoiceSplitSaveStatus').html('<i class="fa fa-spinner fa-spin"></i> Saving...');
    $.ajax({
      url: '<?php echo WEB_URL; ?>invoice/invoice_split_save.php',
      type: 'POST',
      dataType: 'json',
      data: { invoice_id: currentInvoiceId, items: JSON.stringify(items) }
    }).done(function (response) {
      if (!response || !response.success || !response.data) {
        showError(response && response.message ? response.message : 'Unable to save invoice split.');
        return;
      }
      renderData(response.data);
      $('#gatewayInvoiceSplitSuccess').text(response.message || 'Invoice split saved.').show();
    }).fail(function (xhr) {
      showError(xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unable to save invoice split.');
    }).always(function () {
      $('#gatewayInvoiceSplitSaveStatus').empty();
      button.prop('disabled', $('#gatewayInvoiceSplitTable tbody tr.gateway-split-row').length === 0);
    });
  });

  $('#gatewayInvoiceSplitPrint').on('click', function () {
    preparePrintValues();
    document.body.classList.add('gateway-print-invoice-split');
    try { window.print(); } finally { document.body.classList.remove('gateway-print-invoice-split'); }
  });

  $('#gatewayInvoiceSplitExport').on('click', function () {
    var rows = [['Unit No.', 'Item', 'Quantity', 'Unit Rate (USD)', 'Total (USD)']];
    $('#gatewayInvoiceSplitTable tbody tr.gateway-split-row').each(function () {
      rows.push([
        safeExportValue($(this).find('.gateway-split-unit').val()),
        safeExportValue($(this).find('.gateway-split-item').val()),
        safeExportValue($(this).find('.gateway-split-quantity').val()),
        safeExportValue($(this).find('.gateway-split-rate').val()),
        safeExportValue($(this).find('.gateway-split-total').val())
      ]);
    });
    rows.push(['', '', '', 'Breakdown total', safeExportValue($('#gatewayInvoiceSplitBreakdownTotal').text())]);
    var html = '<html><head><meta charset="utf-8"></head><body><table border="1">';
    $.each(rows, function (_, cells) {
      html += '<tr>';
      $.each(cells, function (_, value) { html += '<td>' + $('<div>').text(value).html() + '</td>'; });
      html += '</tr>';
    });
    html += '</table></body></html>';
    var url = URL.createObjectURL(new Blob(['\uFEFF' + html], { type: 'application/vnd.ms-excel;charset=utf-8' }));
    var link = document.createElement('a');
    link.href = url;
    link.download = currentInvoiceNumber.replace(/[^A-Za-z0-9_.-]/g, '-') + '-split.xls';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
  });
}(jQuery));
</script>

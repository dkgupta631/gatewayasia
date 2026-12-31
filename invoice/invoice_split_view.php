<?php require_once __DIR__ . '/../php_compat.php';
if (empty($rowcheck['invoice_split_items'])) {
    return;
}
$splitItems = json_decode($rowcheck['invoice_split_items'], true);
if (!is_array($splitItems) || !$splitItems) {
    return;
}
$splitTotalCents = 0;
?>
<style>
@media print {
    body.gateway-print-split #gateway-invoice-print { display: none !important; }
    body.gateway-print-split #gateway-invoice-split { display: block !important; padding: 0; }
    #gateway-invoice-split thead { display: table-header-group; }
    #gateway-invoice-split tr { break-inside: avoid; page-break-inside: avoid; }
}
</style>
<section class="content no-print" id="gateway-invoice-split">
    <h2>Invoice Split</h2>
    <p>Invoice <?php echo invoice_view_escape($invoice_no); ?> &middot;
        Issued total: $<?php echo invoice_view_money($invoice_net_total); ?></p>
    <div class="no-print">
        <button class="btn btn-success" type="button" id="gateway-print-split">Print Invoice Split</button>
        <button class="btn btn-primary" type="button" id="gateway-export-split">Export CSV</button>
    </div>
    <table class="table table-bordered" id="gateway-invoice-split-table">
        <thead><tr><th>Unit No.</th><th>Item</th><th>Quantity</th><th>Monthly Rate (USD)</th><th>Total (USD)</th></tr></thead>
        <tbody>
        <?php foreach ($splitItems as $splitItem) {
            $splitTotalCents = gw_num($splitTotalCents) + gw_num( (int)$splitItem['total_cents']);
        ?>
        <tr>
            <td><?php echo invoice_view_escape($splitItem['unit']); ?></td>
            <td><?php echo invoice_view_escape($splitItem['item']); ?></td>
            <td><?php echo (int)$splitItem['quantity']; ?></td>
            <td><?php echo invoice_view_money(gw_num($splitItem['rate_cents']) / 100); ?></td>
            <td><?php echo invoice_view_money(gw_num($splitItem['total_cents']) / 100); ?></td>
        </tr>
        <?php } ?>
        </tbody>
        <tfoot><tr><th colspan="4">Breakdown total</th><td><?php echo invoice_view_money(gw_num($splitTotalCents) / 100); ?></td></tr></tfoot>
    </table>
</section>
<script>
(function () {
    document.getElementById('gateway-print-split').onclick = function () {
        document.body.classList.add('gateway-print-split');
        try { window.print(); } finally { document.body.classList.remove('gateway-print-split'); }
    };
    document.getElementById('gateway-export-split').onclick = function () {
        var table = document.getElementById('gateway-invoice-split-table');
        var rows = Array.prototype.map.call(table.rows, function (row) {
            var fields = Array.prototype.map.call(row.cells, function (cell) {
                var value = cell.textContent.trim();
                if (/^[=+\-@]/.test(value)) { value = "'" + value; }
                return '"' + value.replace(/"/g, '""') + '"';
            });
            if (row.parentNode === table.tFoot) { fields.splice(1, 0, '', '', ''); }
            return fields.join(',');
        });
        var url = URL.createObjectURL(new Blob(['\uFEFF' + rows.join('\r\n')], { type: 'text/csv;charset=utf-8' }));
        var link = document.createElement('a');
        link.href = url;
        link.download = <?php echo json_encode(preg_replace('/[^A-Za-z0-9_.-]/', '-', $invoice_no).'-split.csv', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
    };
}());
</script>

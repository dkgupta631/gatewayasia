<?php
/* Invoice Template picker of the manual invoice forms (add_invoice.php, generate_invoice.php), 2026-12-28.
 * Same templates and Tax / Non Tax groups as the contract's Auto Invoice editor. The choice is saved in
 * invoice.invoice_template; empty = the biller's default template. */
require_once __DIR__.'/biller_template_resolver.php';
require_once __DIR__.'/../templates/template_helpers.php';

/* $billers: the biller rows offered by the form. $invoice: the stored invoice row when editing, else null. */
function gateway_invoice_template_picker($billers, $selected_biller, $invoice, $link) {
    $ready = gateway_invoice_template_supported($link);
    $saved = $invoice && isset($invoice['invoice_template']) ? (string)$invoice['invoice_template'] : '';
    $lists = array();
    foreach ($billers as $biller) {
        $default = gateway_biller_invoice_layout($biller);
        $current = gateway_biller_invoice_layout(gateway_biller_with_invoice_template($biller, $saved));
        $list = array();
        foreach (gateway_biller_invoice_template_options($biller, $link) as $key => $name) {
            $list[] = array('value' => $key === $default ? '' : $key, 'key' => $key,
                'name' => $name.($key === $default ? ' (Default)' : ''),
                'group' => gateway_invoice_template_group($key, $biller),
                'selected' => $key === $current,
                'locked' => $invoice ? !gateway_invoice_template_change_allowed($invoice, $current, $key) : false);
        }
        $lists[(int)$biller['biller_profile_id']] = $list;
    }
    // Preview: the invoice itself when editing, else a sample invoice (as on the All Templates page).
    $preview = '';
    if ($invoice) $preview = WEB_URL.'invoice/view_invoice.php?id='.(int)$invoice['invoice_id'];
    elseif (gateway_all_templates_allowed($link)) {
        $samples = gateway_template_samples((int)$selected_biller, $link);
        if ($samples['invoice']) $preview = WEB_URL.'invoice/view_invoice.php?id='.(int)$samples['invoice'];
    }
    $data = array('lists' => (object)$lists, 'preview' => $preview, 'editing' => (bool)$invoice);
    ?>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group gw-inv-template">
                <label for="invoice_template">Invoice Template :</label>
                <div class="gw-inv-template-row">
                    <select name="invoice_template" id="invoice_template"<?php echo $ready ? '' : ' disabled'; ?>></select>
                    <a href="#" id="invoice_template_preview" target="_blank" rel="noopener" style="display:none"><i class="fa fa-eye"></i> Preview</a>
                </div>
                <small class="text-muted" id="invoice_template_note"></small>
                <?php if (!$ready) { ?><small class="text-danger">Run install/20261228_auto_invoice_template.sql on this database to choose templates.</small><?php } ?>
            </div>
        </div>
    </div>
    <style>
        .gw-inv-template-row{display:flex;gap:8px;align-items:center}
        .gw-inv-template-row select{flex:1 1 auto;min-width:0}
        #invoice_template_preview{flex:0 0 auto;padding:10px 14px;border:1px solid #364978;border-radius:10px;color:#364978;font-weight:600;white-space:nowrap;text-decoration:none}
        #invoice_template_preview:hover{background:#364978;color:#fff}
    </style>
    <script>
    // calculate() on the page asks gwInvoiceTemplate.includesVat(), which also keeps the list on the chosen biller.
    window.gwInvoiceTemplate = (function () {
        var data = <?php echo json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var select = document.getElementById('invoice_template'), link = document.getElementById('invoice_template_preview');
        var note = document.getElementById('invoice_template_note'), shown = null;
        function biller() { var b = document.getElementById('invoice_developer'); return b ? b.value : ''; }
        function current() {
            return (data.lists[biller()] || []).filter(function (t) { return t.value === select.value; })[0] || null;
        }
        function sync() {
            var id = biller(), list = data.lists[id] || [];
            if (shown !== id) {
                shown = id;
                select.innerHTML = '';
                ['Tax', 'Non Tax'].forEach(function (group) {
                    var part = document.createElement('optgroup'); part.label = group;
                    list.forEach(function (t) {
                        if (t.group !== group) return;
                        var o = document.createElement('option');
                        o.value = t.value; o.textContent = t.name; o.disabled = t.locked; o.selected = t.selected;
                        part.appendChild(o);
                    });
                    if (part.children.length) select.appendChild(part);
                });
                if (!list.length) { var none = document.createElement('option'); none.value = ''; none.textContent = 'Select Developer first'; select.appendChild(none); }
            }
            var t = current();
            link.style.display = t && data.preview ? '' : 'none';
            if (t && data.preview) link.href = data.preview + (data.editing ? '' : '&preview_biller=' + encodeURIComponent(id)) + '&preview_layout=' + encodeURIComponent(t.key);
            note.textContent = !t ? '' : data.editing ? 'Tax and Non Tax cannot be switched on an issued invoice.'
                : t.key === 'pfm_ot_tax' ? '10% VAT is included in the item amounts.' : '';
        }
        select.addEventListener('change', function () {
            var t = current(), vat = document.getElementById('invoice_vat');
            if (!data.editing && t && t.group === 'Non Tax' && vat) vat.value = 'No';
            window.calculate();
        });
        return {includesVat: function () { sync(); var t = current(); return !!t && t.key === 'pfm_ot_tax'; }, sync: sync};
    })();
    </script>
    <?php
}

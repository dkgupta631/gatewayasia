<?php
/* Invoice Template picker of the manual invoice forms (add_invoice.php, generate_invoice.php), 2026-12-28.
 * Same templates and Tax / Non Tax groups as the contract's Auto Invoice editor. The choice is saved in
 * invoice.invoice_template; empty = the biller's default template. */
require_once __DIR__.'/biller_template_resolver.php';
require_once __DIR__.'/invoice_layouts.php';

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
    $data = array('lists' => (object)$lists, 'editing' => (bool)$invoice);
    ?>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group gw-inv-template">
                <label for="invoice_template">Invoice Template :</label>
                <select name="invoice_template" id="invoice_template"<?php echo $ready ? '' : ' disabled'; ?>></select>
                <small class="text-muted" id="invoice_template_note"></small>
                <?php if (!$ready) { ?><small class="text-danger">Run install/20261228_auto_invoice_template.sql on this database to choose templates.</small><?php } ?>
            </div>
        </div>
    </div>
    <script>
    // calculate() on the page asks gwInvoiceTemplate.includesVat(), which also keeps the list on the chosen biller.
    window.gwInvoiceTemplate = (function () {
        var data = <?php echo json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var select = document.getElementById('invoice_template');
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

/* Bottom of the form: Preview (this form's values in the chosen template, new tab, nothing saved) + Generate Invoice. */
function gateway_invoice_form_buttons() {
    ?>
    <button type="button" class="btn" id="gw_invoice_form_preview"><i class="fa fa-eye"></i> Preview</button>
    <button type="button" class="gj_inv_submit_but btn btn-success">Generate Invoice</button>
    <style>
        .gj_submit_but_div{display:flex;flex-wrap:wrap;gap:12px;align-items:stretch}
        .gj_submit_but_div button.gj_inv_submit_but{width:auto;min-width:200px}
        #gw_invoice_form_preview{min-width:140px;height:45px;border:1px solid #364978;border-radius:10px;background:#fff;color:#364978;font-size:18px;font-weight:600}
        #gw_invoice_form_preview:hover,#gw_invoice_form_preview:focus{background:#364978;color:#fff}
    </style>
    <script>
    document.getElementById('gw_invoice_form_preview').addEventListener('click', function () {
        var form = document.getElementById('inv_form'), action = form.getAttribute('action');
        window.calculate();
        form.setAttribute('action', <?php echo json_encode(WEB_URL.'invoice/view_invoice.php?form_preview=1', JSON_HEX_TAG | JSON_HEX_AMP); ?>);
        form.setAttribute('target', '_blank');
        HTMLFormElement.prototype.submit.call(form);
        form.setAttribute('action', action);
        form.removeAttribute('target');
    });
    </script>
    <?php
}

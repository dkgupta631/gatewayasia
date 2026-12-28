<?php
/* Invoice Template picker of the manual invoice forms (add_invoice.php, generate_invoice.php), 2026-12-28.
 * Same templates and Tax / Non Tax groups as the contract's Auto Invoice editor. The choice is saved in
 * invoice.invoice_template; empty = the biller's default template. */
require_once __DIR__.'/biller_template_resolver.php';
require_once __DIR__.'/invoice_layouts.php';

/* $billers: the biller rows offered by the form. $invoice: the stored invoice row when editing, else null. */
function gateway_invoice_template_picker($billers, $selected_biller, $invoice, $link, $label = 'Invoice Template :') {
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
                <label for="invoice_template"><?php echo $label; ?></label>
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

/* Bottom of the form: Preview (this form's values in the chosen template, in a popup, nothing saved) + Generate Invoice. */
function gateway_invoice_form_buttons($save_label = 'Generate Invoice') {
    ?>
    <button type="button" class="btn" id="gw_invoice_form_preview"><i class="fa fa-eye"></i> Preview</button>
    <button type="button" class="gj_inv_submit_but btn btn-success"><?php echo $save_label; ?></button>
    <dialog class="gw-ip" id="gw_invoice_preview_popup" aria-labelledby="gw_invoice_preview_title">
        <div class="gw-ip-head">
            <span class="gw-ip-icon"><i class="fa fa-file-text-o"></i></span>
            <div><h3 id="gw_invoice_preview_title">Invoice Preview</h3><p id="gw_invoice_preview_template"></p></div>
            <button type="button" class="gw-ip-x" data-close-preview aria-label="Close">&times;</button>
        </div>
        <dl class="gw-ip-values" id="gw_invoice_preview_values"></dl>
        <div class="gw-ip-body"><p class="gw-ip-loading"><i class="fa fa-spinner fa-spin"></i> Loading preview...</p></div>
        <div class="gw-ip-foot">
            <span><i class="fa fa-info-circle"></i> Preview only. Nothing is saved yet.</span>
            <button type="button" class="gw-ip-btn" data-close-preview>Close</button>
            <button type="button" class="gw-ip-btn is-primary" id="gw_invoice_preview_generate"><i class="fa fa-check"></i> <?php echo $save_label; ?></button>
        </div>
    </dialog>
    <style>
        .gj_submit_but_div{display:flex;flex-wrap:wrap;gap:12px;align-items:stretch}
        .gj_submit_but_div button.gj_inv_submit_but{width:auto;min-width:200px}
        #gw_invoice_form_preview{min-width:140px;height:45px;line-height:1;border:1px solid #1e3a8a;border-radius:10px;background:#fff;color:#1e3a8a;font-size:16px;font-weight:600}
        #gw_invoice_form_preview:hover,#gw_invoice_form_preview:focus{background:#1e3a8a;color:#fff}
        /* Same look as the Receipt Preview popup (add_receipt.php). */
        .gw-ip{width:min(940px,calc(100vw - 24px));max-width:none;height:calc(100vh - 40px);max-height:none;margin:auto;padding:0;border:0;border-radius:12px;background:#fff;box-shadow:0 20px 60px rgba(15,23,42,.35);overflow:hidden}
        .gw-ip[open]{display:flex;flex-direction:column}
        .gw-ip::backdrop{background:rgba(15,23,42,.55)}
        .gw-ip-head{display:flex;align-items:center;gap:12px;padding:10px 18px;background:linear-gradient(135deg,#0a2540,#1e3a8a)}
        .gw-ip-values{display:flex;flex-wrap:wrap;gap:6px 26px;max-height:120px;margin:0;padding:10px 18px;border-bottom:1px solid #e3e8f0;background:#fff;overflow:auto}
        .gw-ip-values dt{color:#64748b;font-size:12px;font-weight:500}
        .gw-ip-values dd{margin:0;color:#1e293b;font-size:13px;font-weight:600;white-space:pre-line;overflow-wrap:anywhere}
        .gw-ip-values .is-wide{flex:1 1 100%}
        .gw-ip-icon{display:flex;flex:0 0 36px;align-items:center;justify-content:center;height:36px;border-radius:8px;background:rgba(255,255,255,.14);color:#fff;font-size:16px}
        .gw-ip-head h3{margin:0;color:#fff;font-size:17px;font-weight:700;line-height:1.3}
        .gw-ip-head p{margin:0;color:#dbe3f3;font-size:12px;line-height:1.3}
        .gw-ip .gw-ip-x{width:34px;height:34px;margin:0 0 0 auto;padding:0;border:0;border-radius:8px;background:rgba(255,255,255,.14);color:#fff;font-size:24px;line-height:1;cursor:pointer}
        .gw-ip .gw-ip-x:hover{background:rgba(255,255,255,.3)!important;color:#fff}
        .gw-ip-body{position:relative;flex:1;min-height:0;overflow:hidden;background:#f1f5f9}
        .gw-ip-body iframe{position:relative;display:block;width:100%;height:100%;border:0;opacity:0;transform-origin:0 0}
        .gw-ip-body.is-ready iframe{opacity:1}
        .gw-ip-loading{position:absolute;top:40%;width:100%;margin:0;color:#64748b;text-align:center}
        .gw-ip-body.is-ready .gw-ip-loading{display:none}
        .gw-ip-foot{display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:10px;padding:12px 18px;border-top:1px solid #e3e8f0;background:#fff}
        .gw-ip-foot span{flex:1 1 180px;color:#64748b;font-size:13px}
        .gw-ip .gw-ip-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;width:auto;height:42px;margin:0;padding:0 22px;border:1px solid #1e3a8a;border-radius:8px;background:#fff;color:#1e3a8a;font-size:14px;font-weight:600;white-space:nowrap;cursor:pointer;box-shadow:none}
        .gw-ip .gw-ip-btn:hover{border-color:#1e3a8a!important;background:#1e3a8a!important;color:#fff!important}
        .gw-ip .gw-ip-btn.is-primary{border:0;background:linear-gradient(135deg,#0a2540,#1e3a8a);color:#fff}
        .gw-ip .gw-ip-btn.is-primary:hover{background:#0a2540!important}
        .gw-ip button:focus{outline:0}
        .gw-ip button:focus-visible{box-shadow:0 0 0 3px rgba(30,58,138,.35)}
        body.gw-ip-open{overflow:hidden}
    </style>
    <script>
    (function () {
        var popup = document.getElementById('gw_invoice_preview_popup'), body = popup.querySelector('.gw-ip-body');
        // Form values that not every template prints, so all changes can be checked here.
        function values() {
            var list = document.getElementById('gw_invoice_preview_values');
            function text(id) { var f = document.getElementById(id); return !f ? '' : (f.tagName === 'SELECT' ? (f.value ? f.options[f.selectedIndex].text : '') : f.value).trim(); }
            function amount(name) { var f = document.querySelector('#inv_form [name="' + name + '"]'); return f && f.value !== '' ? f.value : '0.00'; }
            var done = document.querySelector('#inv_form [name="invoice_complete"]:checked');
            list.innerHTML = '';
            [['Contact No', text('invoice_contact_no')], ['Payment Mode', text('invoice_payment_method')], ['Net Total', amount('invoice_net_total')],
                ['Received', Number(amount('receipt_amount')).toFixed(2)], ['Balance to Pay', amount('balance_amount')],
                ['Editing Complete', done ? (done.value === '1' ? 'Yes' : 'No') : ''], ['Notes', text('invoice_notes')]].forEach(function (pair) {
                var row = document.createElement('div'), dt = document.createElement('dt'), dd = document.createElement('dd');
                if (pair[0] === 'Notes') row.className = 'is-wide';
                dt.textContent = pair[0]; dd.textContent = pair[1] || '-';
                row.appendChild(dt); row.appendChild(dd); list.appendChild(row);
            });
        }
        // Narrow screens: show the whole A4 sheet scaled down instead of squeezing it.
        function fit() {
            var frame = body.querySelector('iframe'), scale = Math.min(1, body.clientWidth / 860);
            if (!frame) return;
            frame.style.width = 100 / scale + '%';
            frame.style.height = 100 / scale + '%';
            frame.style.transform = scale < 1 ? 'scale(' + scale + ')' : '';
        }
        window.addEventListener('resize', fit);
        function clear() {
            var frame = body.querySelector('iframe');
            if (frame) body.removeChild(frame);
            body.classList.remove('is-ready');
        }
        document.getElementById('gw_invoice_form_preview').addEventListener('click', function () {
            var form = document.getElementById('inv_form'), action = form.getAttribute('action'), target = form.getAttribute('target');
            var template = document.getElementById('invoice_template'), chosen = template && template.options[template.selectedIndex];
            window.calculate();
            values();
            document.getElementById('gw_invoice_preview_template').textContent = chosen && !template.disabled ? 'Template: ' + chosen.text : '';
            clear();
            // A new frame each time, so previews do not pile up behind the browser's Back button.
            var frame = document.createElement('iframe');
            frame.name = 'gw_invoice_preview_frame';
            frame.title = 'Invoice preview';
            body.appendChild(frame);
            popup.showModal();
            fit();
            document.body.classList.add('gw-ip-open');
            form.setAttribute('action', <?php echo json_encode(WEB_URL.'invoice/view_invoice.php?form_preview=1', JSON_HEX_TAG | JSON_HEX_AMP); ?>);
            form.setAttribute('target', frame.name);
            frame.addEventListener('load', function () { body.classList.add('is-ready'); });
            HTMLFormElement.prototype.submit.call(form);
            form.setAttribute('action', action);
            if (target === null) form.removeAttribute('target'); else form.setAttribute('target', target);
        });
        popup.addEventListener('close', function () {
            if (popup.open) return; // already opened again: this event arrives late
            clear();
            document.body.classList.remove('gw-ip-open');
        });
        popup.addEventListener('click', function (e) {
            if (e.target === popup || e.target.closest('[data-close-preview]')) popup.close();
        });
        // Close first: the confirmation box belongs to the page behind the popup.
        document.getElementById('gw_invoice_preview_generate').addEventListener('click', function () {
            popup.close();
            document.querySelector('.gj_inv_submit_but').click();
        });
    })();
    </script>
    <?php
}

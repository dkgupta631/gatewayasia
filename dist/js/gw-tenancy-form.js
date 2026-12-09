/* Contract fill-in pages: Tenancy Form (booking/tenancy_form.php) and House Rental Agreement
 * (booking/house_rental_form.php). Per-page settings come from window.TF_CONFIG:
 *   required: keys counted for the progress bar, calc(name, api): own auto-calculations,
 *   filePrefix + fileKey: PDF file name <filePrefix>_<value of fileKey>.
 * - Keeps the hidden document (booking/tenancy_form_document.php) in step with the inputs.
 * - Works out months, rate per sqm and deposit.
 * - Preview overlay, Save Draft (AJAX) and Generate PDF (save, then gwContractPdf). */
(function () {
    var cfg = window.TF_CONFIG || {};
    var form = document.getElementById('tfForm');
    var wrap = document.getElementById('tfDocWrap');
    if (!form || !wrap) return;
    var doc = wrap.querySelector('.tfdoc');

    var REQUIRED = cfg.required || ['form_date', 'form_number', 'tenant_name', 'tenant_representative', 'tenant_nationality',
        'tenant_company_no', 'tenant_vat_no', 'tenant_address', 'tenant_phone', 'tenant_email',
        'floor_no', 'unit_no', 'gross_floor_area', 'lease_start_date', 'lease_end_date', 'lease_term_months',
        'fitting_out_start_date', 'fitting_out_end_date', 'fitting_out_months', 'rent_amount', 'rent_per_sqm',
        'deposit_months', 'deposit_amount', 'bank_account_name', 'bank_account_no', 'bank_name', 'bank_address', 'swift_code'];

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function parts(iso) {
        var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || '');
        return m ? [+m[1], +m[2], +m[3]] : null;
    }
    var MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    var KM_MONTHS = ['មករា','កុម្ភៈ','មីនា','មេសា','ឧសភា','មិថុនា','កក្កដា','សីហា','កញ្ញា','តុលា','វិច្ឆិកា','ធ្នូ'];
    function kmDigits(s) { return String(s).replace(/[0-9]/g, function (d) { return '០១២៣៤៥៦៧៨៩'.charAt(+d); }); }
    function ordinal(d) { var s = ['th','st','nd','rd'], v = d % 100; return d + (s[(v - 20) % 10] || s[v] || s[0]); }
    function format(v, fmt) {
        v = String(v == null ? '' : v).trim();
        if (v === '') return '';
        var p;
        switch (fmt) {
            case 'cn': p = parts(v); return p ? p[0] + '年' + p[1] + '月' + p[2] + '日' : esc(v);
            case 'en': p = parts(v); return p ? p[2] + '.' + p[1] + '.' + p[0] : esc(v);
            case 'endl': p = parts(v); return p ? p[2] + ' / ' + ['January','February','March','April','May','June','July','August','September','October','November','December'][p[1] - 1] + ' / ' + p[0] : esc(v);
            case 'ord': p = parts(v); return p ? ordinal(p[2]) + ' ' + MONTHS[p[1] - 1] + ' ' + p[0] : esc(v);
            case 'agree': p = parts(v); return p ? '<u>' + ordinal(p[2]) + '</u> day of ' + MONTHS[p[1] - 1] + ' ' + p[0] : esc(v);
            case 'cnsp': p = parts(v); return p ? p[0] + ' 年 ' + p[1] + ' 月 ' + p[2] + ' 日' : esc(v);
            case 'km': p = parts(v); return p ? 'ថ្ងៃទី' + kmDigits(p[2]) + ' ខែ' + KM_MONTHS[p[1] - 1] + ' ឆ្នាំ' + kmDigits(p[0]) : esc(v);
            case 'kmnum': return kmDigits(esc(v));
            case 'kmsex': return /^male$/i.test(v) ? 'ប្រុស' : (/^female$/i.test(v) ? 'ស្រី' : esc(v));
            case 'money':
                if (isNaN(v)) return esc(v);
                var n = parseFloat(v);
                return n.toLocaleString('en-US', { minimumFractionDigits: n % 1 ? 2 : 0, maximumFractionDigits: 2 });
            case 'multiline': return esc(v).replace(/\r?\n/g, '<br>');
            default: return esc(v);
        }
    }

    function field(name) { return form.elements[name]; }
    function val(name) {
        var el = field(name);
        if (!el) return '';
        if (el.length && !el.tagName) { // radio group
            for (var i = 0; i < el.length; i++) if (el[i].checked) return el[i].value;
            return '';
        }
        return el.value;
    }
    function setVal(name, v) {
        var el = field(name);
        if (!el || el.value === String(v)) return;
        el.value = v;
        render(name);
    }

    function render(name) {
        var v = val(name);
        var spans = doc.querySelectorAll('.tf-v[data-f="' + name + '"],.tf-v[data-fallback="' + name + '"]');
        for (var i = 0; i < spans.length; i++) {
            var sv = val(spans[i].getAttribute('data-f'));
            var fb = spans[i].getAttribute('data-fallback');
            if (String(sv).trim() === '' && fb) sv = val(fb);
            var out = format(sv, spans[i].getAttribute('data-fmt'));
            spans[i].classList.toggle('tf-empty', out === '');
            spans[i].innerHTML = out === '' ? esc(spans[i].getAttribute('data-ph') || 'XXXX') : out;
        }
        if (name === 'intended_use' || name === 'other_use') {
            var other = val('intended_use') === 'Other';
            var chks = doc.querySelectorAll('.tf-chk');
            for (var j = 0; j < chks.length; j++) chks[j].textContent = (chks[j].getAttribute('data-use') === 'Other') === other ? '☑' : '☐';
            var o = doc.querySelector('.tf-other');
            var t = val('other_use').trim();
            if (o) o.textContent = other && t ? t : '______________________________';
            var oi = document.getElementById('tf_other_use');
            if (oi) oi.style.display = other ? '' : 'none';
        }
        if (name === 'fitting_out_months') {
            var w = doc.querySelector('.tf-month-word');
            if (w) w.textContent = parseFloat(v) > 1 ? 'months' : 'month';
        }
        if (name === (cfg.fileKey || 'tenant_name')) {   // <FormName>_<Tenant Name>
            var clean = String(v).replace(/[\\\/:*?"<>|]+/g, '').replace(/\s+/g, ' ').trim().replace(/[.\s]+$/, '');
            cfg.fileName = (cfg.filePrefix || 'Contract') + '_' + (clean || 'draft');
        }
        var el = field(name);
        if (el && el.classList) el.classList.toggle('tfb-filled', String(v).trim() !== '');
    }

    // whole months from start to end (end date counts as a full day: 1.7.2026–30.6.2029 = 36)
    function monthsBetween(a, b) {
        var s = parts(a), e = parts(b);
        if (!s || !e) return '';
        var end = new Date(e[0], e[1] - 1, e[2] + 1);
        var m = (end.getFullYear() - s[0]) * 12 + (end.getMonth() - (s[1] - 1));
        if (end.getDate() < s[2]) m--;
        return m < 0 ? '' : m;
    }
    function round2(n) { return Math.round(n * 100) / 100; }

    // Amounts in words: 3600 -> "Three Thousand Six Hundred" / "叁仟陆佰"
    var ONES = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve',
        'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    var TENS = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    function below1000(n) {
        var s = [];
        if (n >= 100) { s.push(ONES[Math.floor(n / 100)] + ' Hundred'); n %= 100; }
        if (n >= 20) s.push(TENS[Math.floor(n / 10)] + (n % 10 ? '-' + ONES[n % 10] : ''));
        else if (n > 0) s.push(ONES[n]);
        return s.join(' ');
    }
    function enWords(amount) {
        var n = Math.floor(amount), cents = Math.round((amount - n) * 100), out = [];
        if (n === 0) out.push('Zero');
        [[1e9, 'Billion'], [1e6, 'Million'], [1e3, 'Thousand'], [1, '']].forEach(function (u) {
            var c = Math.floor(n / u[0]);
            if (c) { out.push(below1000(c) + (u[1] ? ' ' + u[1] : '')); n %= u[0]; }
        });
        return out.join(' ') + (cents ? ' and ' + cents + '/100' : '');
    }
    var CND = '零壹贰叁肆伍陆柒捌玖', CNU = ['', '拾', '佰', '仟'];
    function cnFour(g) {
        var s = '', zero = false;
        for (var p = 3; p >= 0; p--) {
            var d = Math.floor(g / Math.pow(10, p)) % 10;
            if (d === 0) { if (s) zero = true; }
            else { if (zero) { s += '零'; zero = false; } s += CND[d] + CNU[p]; }
        }
        return s;
    }
    function cnWords(amount) {
        var n = Math.floor(amount);
        if (n === 0) return '零';
        var groups = [], big = ['', '万', '亿'], s = '';
        while (n > 0) { groups.push(n % 10000); n = Math.floor(n / 10000); }
        for (var i = groups.length - 1; i >= 0; i--) {
            var g = groups[i];
            if (g === 0) { if (s && s.slice(-1) !== '零') s += '零'; continue; }
            if (s && g < 1000 && s.slice(-1) !== '零') s += '零';
            s += cnFour(g) + big[i];
        }
        return s.replace(/零+$/, '');
    }
    function calc(name) {
        if (cfg.calc) { cfg.calc(name, { val: val, setVal: setVal, monthsBetween: monthsBetween, round2: round2, enWords: enWords, cnWords: cnWords }); return; }
        if (name === 'lease_start_date' || name === 'lease_end_date') {
            var m = monthsBetween(val('lease_start_date'), val('lease_end_date'));
            if (m !== '') setVal('lease_term_months', m);
        }
        if (name === 'fitting_out_start_date' || name === 'fitting_out_end_date') {
            var f = monthsBetween(val('fitting_out_start_date'), val('fitting_out_end_date'));
            if (f !== '') setVal('fitting_out_months', f);
        }
        if (name === 'rent_amount' || name === 'gross_floor_area') {
            var rent = parseFloat(val('rent_amount')), area = parseFloat(val('gross_floor_area'));
            if (rent > 0 && area > 0) setVal('rent_per_sqm', round2(rent / area));
        }
        if (name === 'rent_amount' || name === 'deposit_months') {
            var r = parseFloat(val('rent_amount')), dm = parseFloat(val('deposit_months'));
            if (r > 0 && dm >= 0) setVal('deposit_amount', round2(r * dm));
        }
    }

    function progress() {
        var done = 0;
        REQUIRED.forEach(function (k) { if (String(val(k)).trim() !== '') done++; });
        var t = document.getElementById('tfProgressTxt'), b = document.getElementById('tfProgressBar');
        if (t) t.textContent = done + ' / ' + REQUIRED.length;
        if (b) b.style.width = Math.round(done * 100 / REQUIRED.length) + '%';
        return REQUIRED.length - done;
    }

    function segs() {
        var labels = form.querySelectorAll('.tfb-seg label');
        for (var i = 0; i < labels.length; i++) {
            var r = labels[i].querySelector('input');
            labels[i].classList.toggle('is-on', !!(r && r.checked));
        }
    }

    var statusEl = document.getElementById('tfStatus');
    function status(html, dirty) {
        if (!statusEl) return;
        statusEl.innerHTML = html;
        statusEl.classList.toggle('is-dirty', !!dirty);
    }

    // --- attachments: show the chosen image in the document straight away
    function attach(key, file, url) {
        var box = doc.querySelector('.tf-attach[data-img="' + key + '"]');
        if (!box) return;
        var img = box.querySelector('.tf-attach-img'), fileTxt = box.querySelector('.tf-attach-file'), ph = box.querySelector('.tf-attach-ph');
        var isImg = file ? /^image\//.test(file.type) || /\.(jpe?g|png|gif)$/i.test(file.name || '') : false;
        img.style.display = 'none'; fileTxt.style.display = 'none'; ph.style.display = 'none';
        if (file && isImg && url) { img.src = url; img.style.display = ''; }
        else if (file) { fileTxt.textContent = 'Attached file: ' + file.name; fileTxt.style.display = ''; }
        else ph.style.display = '';
    }
    var original = {};
    Array.prototype.forEach.call(doc.querySelectorAll('.tf-attach'), function (box) {
        var img = box.querySelector('.tf-attach-img'), f = box.querySelector('.tf-attach-file');
        var name = f.textContent.replace(/^Attached file:\s*/, '');
        original[box.getAttribute('data-img')] = img.getAttribute('src') ? { name: name, url: img.getAttribute('src'), type: 'image/' } :
            (f.style.display !== 'none' ? { name: name, url: '', type: 'application/pdf' } : null);
    });
    function restoreAttach(key) {
        var o = original[key];
        attach(key, o ? { name: o.name, type: o.type } : null, o ? o.url : '');
    }

    form.addEventListener('change', function (e) {
        var t = e.target;
        if (t.type === 'file') {
            var key = t.name, file = t.files && t.files[0];
            if (file) {
                if (file.size > 5242880) { alert('The file is larger than 5 MB.'); t.value = ''; restoreAttach(key); return; }
                attach(key, file, /^image\//.test(file.type) ? URL.createObjectURL(file) : '');
                var rm = form.querySelector('[name="remove_' + key + '"]'); if (rm) rm.checked = false;
            } else restoreAttach(key);
        } else if (/^remove_/.test(t.name)) {
            var k = t.name.replace(/^remove_/, '');
            if (t.checked) attach(k, null, ''); else restoreAttach(k);
        }
    });
    function onEdit(e) {
        var t = e.target;
        if (!t.name || t.type === 'file' || /^remove_/.test(t.name) || t.name === 'checklist_id') return;
        render(t.name);
        if (e.type === 'input' || t.type === 'radio' || t.type === 'date') calc(t.name);
        if (t.type === 'radio') segs();
        progress();
        if (!cfg.closed) status('<i class="fa fa-pencil"></i> Unsaved changes', true);
    }
    form.addEventListener('input', onEdit);
    form.addEventListener('change', onEdit);

    // initial state
    ['intended_use', 'fitting_out_months'].forEach(render);
    Array.prototype.forEach.call(form.querySelectorAll('input[name],textarea[name]'), function (el) {
        if (el.type !== 'file' && el.type !== 'radio' && el.type !== 'hidden' && el.classList) el.classList.toggle('tfb-filled', el.value.trim() !== '');
    });
    segs();
    progress();

    // --- save
    function save() {
        if (cfg.closed) return Promise.resolve(null);
        var fd = new FormData(form);
        fd.append('tf_ajax', '1');
        return fetch(cfg.saveUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.no_table) { status('<i class="fa fa-info-circle"></i> Not saved: storage not set up yet', true); return res; }
                if (!res || !res.ok) throw new Error(res && res.error ? res.error : 'Could not save the form.');
                status('<i class="fa fa-check-circle"></i> Saved at ' + new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }), false);
                Object.keys(res.files || {}).forEach(function (k) {
                    var holder = form.querySelector('.tfb-file[data-key="' + k + '"] .tfb-current');
                    var input = field(k);
                    var url = res.files[k];
                    if (input) input.value = '';
                    var rm = form.querySelector('[name="remove_' + k + '"]'); if (rm) rm.checked = false;
                    if (holder) {
                        holder.style.display = url ? '' : 'none';
                        var a = holder.querySelector('a');
                        if (a && url) { a.href = url; a.textContent = decodeURIComponent(url.split('/').pop()); }
                    }
                    var name = url ? decodeURIComponent(url.split('/').pop()) : '';
                    original[k] = url ? { name: name, url: /\.(jpe?g|png|gif)$/i.test(name) ? url : '', type: /\.(jpe?g|png|gif)$/i.test(name) ? 'image/' : 'application/pdf' } : null;
                    restoreAttach(k);
                });
                return res;
            });
    }
    function busy(btn, on, label) {
        if (!btn) return;
        if (on) { btn.setAttribute('data-html', btn.innerHTML); btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> ' + label; btn.disabled = true; }
        else { btn.innerHTML = btn.getAttribute('data-html') || btn.innerHTML; btn.disabled = false; }
    }

    var saveBtn = document.getElementById('tfSaveBtn');
    if (saveBtn) saveBtn.addEventListener('click', function () {
        busy(saveBtn, true, 'Saving…');
        save().then(function (res) { if (res && res.no_table) alert(res.error); }).catch(function (err) { alert(err.message); })
            .then(function () { busy(saveBtn, false); });
    });

    // --- preview
    var overlay = document.getElementById('tfPreview');
    var lastFocus = null;
    function fit() {
        var body = overlay.querySelector('.tfp-body');
        var z = Math.min(1, (body.clientWidth - 24) / 794);
        wrap.style.zoom = z > 0 ? z : 1;
    }
    function emptyNote() {
        var n = progress();
        var note = document.getElementById('tfEmptyNote');
        if (note) note.textContent = n ? '· ' + n + ' field' + (n > 1 ? 's' : '') + ' still empty (highlighted)' : '';
        return n;
    }
    function openPreview() {
        lastFocus = document.activeElement;
        emptyNote();
        overlay.hidden = false;
        document.body.classList.add('tfp-open');
        wrap.style.zoom = 1;
        if (window.gwFitPages) window.gwFitPages(doc);
        fit();
        overlay.querySelector('.tfp-body').scrollTop = 0;
        document.getElementById('tfPreviewClose').focus();
    }
    function closePreview() {
        overlay.hidden = true;
        document.body.classList.remove('tfp-open');
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }
    document.getElementById('tfPreviewBtn').addEventListener('click', openPreview);
    document.getElementById('tfPreviewClose').addEventListener('click', closePreview);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !overlay.hidden) closePreview(); });
    window.addEventListener('resize', function () { if (!overlay.hidden) fit(); });

    // --- PDF
    function makePdf(btn) {
        var missing = emptyNote();
        if (missing && !confirm(missing + ' field' + (missing > 1 ? 's are' : ' is') + ' still empty and will print as XXXX. Generate the PDF anyway?')) return;
        busy(btn, true, cfg.closed ? 'Generating…' : 'Saving…');
        save().then(function () {
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generating PDF…';
            return window.gwContractPdf(doc, (cfg.fileName || 'Contract') + '.pdf');
        }).catch(function (err) {
            alert(err && err.message ? err.message : 'Could not generate the PDF.');
        }).then(function () { busy(btn, false); });
    }
    ['tfPdfBtn', 'tfPdfBtn2'].forEach(function (id) {
        var b = document.getElementById(id);
        if (b) b.addEventListener('click', function () { makePdf(b); });
    });
})();

<?php /* Shared by edit_contract.php and generate_contract.php (form #gatewayContractEditForm):
         field design, section navigation and the Generate Contract bar. Include it last inside the form. */ ?>
				<style>
				.gj_unit_history_sec .gw-uh-count{display:inline-block;margin-left:8px;padding:2px 10px;border-radius:12px;background:rgba(255,255,255,.18);font-size:11.5px;font-weight:600;vertical-align:middle}
				.gw-uh-box{padding:0!important;overflow:hidden;margin-bottom:0!important}
				.gw-uh-table{margin:0!important;font-size:13px}
				.gj_unit_history_sec .box .gw-uh-table thead tr th,.gw-uh-table thead th{background:#f1f5f9!important;color:#334155!important;font-size:11.5px!important;font-weight:600;text-transform:uppercase;letter-spacing:.4px;padding:10px 14px!important;border-bottom:1px solid #e2e8f0!important;white-space:nowrap}
				.gw-uh-table td{padding:10px 14px!important;border-top:1px solid #eef1f5!important;vertical-align:middle!important;color:#334155}
				.gw-uh-table tbody tr:hover td{background:#f8fafc}
				.gw-uh-table tr.is-active td{background:#f0fdf4}
				.gw-uh-badge{display:inline-block;padding:3px 10px;border-radius:12px;font-size:11.5px;font-weight:600}
				.gw-uh-badge.on{background:#dcfce7;color:#166534}.gw-uh-badge.off{background:#f1f5f9;color:#475569}
				.gw-uh-empty{text-align:center;color:#64748b;padding:28px 14px!important;background:#fff!important}
				.gw-uh-empty i{display:block;font-size:24px;color:#94a3b8;margin-bottom:8px}
				/* Unit Details (2026-12-14) */
				.gw-ud .insiderows{display:flex;flex-wrap:wrap;padding:6px 10px 10px!important}
				.gw-ud .insiderows>.form-group{border:0!important;margin-bottom:16px!important;padding-top:0!important;padding-bottom:0!important;font-size:13.5px;color:#1e293b;font-weight:500;min-height:0!important}
				.gw-ud .insiderows>.form-group>label:first-child{display:block!important;width:auto!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.5px;color:#64748b!important;font-weight:600!important;margin:0 0 5px!important}
				.gw-ud .insiderows>.form-group a{color:#1e3c63;font-weight:600}
				.gw-ud .insiderows>.form-group a:hover{text-decoration:underline}
				.gw-ud .insiderows>.form-group .form-control{height:38px;border:1px solid #cbd5e1;border-radius:6px;box-shadow:none;font-size:13px}
				.gw-ud .insiderows>.form-group .form-control:focus{border-color:#1e3c63;box-shadow:0 0 0 3px rgba(30,60,99,.12)}
				.gw-ud .insiderows>.form-group .form-control[disabled]{background:#f1f5f9;color:#334155}
				.gw-ud .contract-service-days label:not(:first-child){font-weight:500;color:#334155;text-transform:none;font-size:13px;margin-right:14px!important}
				.gw-ud .gw-ud-group{flex:0 0 100%;margin:6px 0 14px;padding:0 0 8px;border-bottom:1px solid #e2e8f0;color:#1e3c63;font-size:12.5px;font-weight:700;text-transform:uppercase;letter-spacing:.6px}
				.gw-ud .gw-ud-group i{margin-right:6px;color:#64748b}
				.gw-ud .gw-ud-group:first-child{margin-top:4px}
				.gw-ud .gw-ud-hint{display:block;margin-top:6px;color:#64748b;font-size:11.5px;font-weight:400}
				.gw-ud .gw-ud-hint i{margin-right:4px}
				.gw-ud .gw-ud-edit{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.55)!important;color:#fff!important;border-radius:6px!important;padding:5px 12px!important;font-size:12.5px!important;font-weight:600;line-height:1.4}
				.gw-ud .gw-ud-edit:hover,.gw-ud .gw-ud-edit:focus{background:#fff!important;color:#1e3c63!important}
				/* Same field design as Unit Details for every section of the form (2026-12-14) */
				#gatewayContractEditForm .insiderows.gw-grid{display:flex;flex-wrap:wrap;padding:6px 10px 10px!important}
				#gatewayContractEditForm .insiderows>.form-group{border:0!important;margin-bottom:16px!important;padding-top:0!important;padding-bottom:0!important;font-size:13.5px;color:#1e293b;font-weight:500;min-height:0!important}
				#gatewayContractEditForm .insiderows>.form-group>label:first-child{display:block!important;width:auto!important;float:none!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.5px;color:#64748b!important;font-weight:600!important;margin:0 0 5px!important;padding:0!important}
				#gatewayContractEditForm .insiderows>.form-group a{color:#1e3c63;font-weight:600}
				#gatewayContractEditForm .insiderows>.form-group>select,
				#gatewayContractEditForm .insiderows>.form-group>textarea,
				#gatewayContractEditForm .insiderows>.form-group>input[type=text],
				#gatewayContractEditForm .insiderows>.form-group>input[type=number],
				#gatewayContractEditForm .insiderows>.form-group>input[type=date],
				#gatewayContractEditForm .insiderows>.form-group>input[type=email],
				#gatewayContractEditForm .insiderows>.form-group>input[type=tel],
				#gatewayContractEditForm .insiderows>.form-group .form-control{display:block;width:100%;min-height:38px;border:1px solid #cbd5e1!important;border-radius:6px!important;box-shadow:none!important;font-size:13px;padding:6px 10px;background-color:#fff;color:#1e293b}
				#gatewayContractEditForm .insiderows>.form-group>textarea{min-height:76px}
				#gatewayContractEditForm .insiderows>.form-group select:focus,
				#gatewayContractEditForm .insiderows>.form-group textarea:focus,
				#gatewayContractEditForm .insiderows>.form-group input:focus{border-color:#1e3c63!important;box-shadow:0 0 0 3px rgba(30,60,99,.12)!important;outline:none}
				#gatewayContractEditForm .insiderows>.form-group [disabled],#gatewayContractEditForm .insiderows>.form-group [readonly]{background-color:#f1f5f9!important;color:#334155}
				#gatewayContractEditForm .insiderows>.form-group input[type=radio],#gatewayContractEditForm .insiderows>.form-group input[type=checkbox]{accent-color:#1e3c63}
				/* Notification fields */
				#gatewayContractEditForm .gj_notif_sec .row>[class*=col-]>label:first-child,
				#gatewayContractEditForm .gj_notif_sec .form-group>label:first-child{display:block!important;float:none!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.5px;color:#64748b!important;font-weight:600!important;margin:0 0 5px!important}
				#gatewayContractEditForm .gj_notif_sec .row>[class*=col-]>select,
				#gatewayContractEditForm .gj_notif_sec .row>[class*=col-]>input[type=text],
				#gatewayContractEditForm .gj_notif_sec textarea{display:block;width:100%!important;min-height:38px;border:1px solid #cbd5e1!important;border-radius:6px!important;box-shadow:none!important;font-size:13px;padding:6px 10px;background-color:#fff}
				#gatewayContractEditForm .gj_notif_sec .row>[class*=col-]{margin-bottom:14px}
				/* Section header buttons (ADD / Delete / Download Receipt) */
				#gatewayContractEditForm .box-title button,#gatewayContractEditForm .box-title a>button{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.55)!important;color:#fff!important;border-radius:6px!important;padding:5px 12px!important;margin-left:6px!important;font-size:12.5px!important;font-weight:600!important;line-height:1.4!important;text-transform:none;box-shadow:none!important}
				#gatewayContractEditForm .box-title button:hover,#gatewayContractEditForm .box-title button:focus{background:#fff!important;color:#1e3c63!important}
				#gatewayContractEditForm .box-title button.delete-row:hover,#gatewayContractEditForm .box-title button[id*=dele]:hover{background:#fee2e2!important;color:#b91c1c!important;border-color:#fecaca!important}
				/* Generate bar */
				.gw-form-actions{padding:0 0 24px!important}
				.gw-form-actions-inner{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:14px 18px;box-shadow:0 2px 8px rgba(15,23,42,.05)}
				.gw-form-actions-note{color:#64748b;font-size:13px}
				.gw-form-actions-note i{color:#1e3c63;margin-right:5px}
				.gw-form-actions .gw-generate-btn,#contractgenview.gw-generate-btn{display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:8px;height:42px!important;min-height:0!important;padding:0 22px!important;margin:0!important;line-height:1!important;vertical-align:middle!important;float:none!important;background:#16a34a!important;border:0!important;color:#fff!important;border-radius:8px!important;font-size:14px!important;font-weight:600!important;letter-spacing:.2px;box-shadow:0 4px 12px rgba(22,163,74,.28)!important;transition:background .15s,transform .15s}
				.gw-form-actions .gw-generate-btn i{margin:0!important;font-size:15px;line-height:1}
				.gw-form-actions .gw-generate-btn:hover,.gw-form-actions .gw-generate-btn:focus{background:#15803d!important;color:#fff;outline:none;transform:translateY(-1px)}
				</style>
				<script>
				(function () {
					var form = document.getElementById('gatewayContractEditForm');
					if (!form) return;
					[].forEach.call(form.querySelectorAll('.insiderows'), function (rows) {
						var simple = true;
						[].forEach.call(rows.children, function (child) {
							var tag = child.tagName;
							if (tag === 'SCRIPT' || tag === 'STYLE' || (tag === 'INPUT' && child.type === 'hidden')) return;
							if (!/\bform-group\b|\bgw-ud-group\b/.test(child.className) || child.querySelector('table')) simple = false;
						});
						if (simple) rows.classList.add('gw-grid');
					});
					// Field labels: drop the trailing " :" (kept before a required-field star).
					[].forEach.call(form.querySelectorAll('.insiderows > .form-group > label:first-child, .gj_notif_sec .row > [class*=col-] > label:first-child'), function (label) {
						[].forEach.call(label.childNodes, function (node) {
							if (node.nodeType === 3) node.nodeValue = node.nodeValue.replace(/\s*:\s*$/, '');
						});
					});
				}());
				</script>
				<style>
/* Edit Contract - PMS layout (2026-12-15). Same colours; layout and spacing only. */
#gatewayContractEditForm section.contractnewclass,#gatewayContractEditForm .gw-ud>.contractnewclass,#gatewayContractEditForm #gaAutoInvoice{border:1px solid #e3e8f0!important;border-radius:10px!important;box-shadow:0 1px 2px rgba(16,24,40,.04),0 2px 6px rgba(16,24,40,.05)!important;margin-bottom:16px!important;scroll-margin-top:140px}
#gatewayContractEditForm .gw-ud>.contractnewclass h4.box-title,#gatewayContractEditForm section.contractnewclass h4.box-title{padding:11px 16px!important;font-size:15px!important;line-height:30px!important;letter-spacing:.2px;margin:0!important}
#gatewayContractEditForm section.contractnewclass h4.box-title button{margin-top:1px!important}
.gw-sec-ico{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.14);margin-right:10px;font-size:14px;vertical-align:top}
.gw-sec-ico i{line-height:1!important;margin:0!important;display:block}
#gatewayContractEditForm section.contractnewclass .box.box-info{margin-bottom:0!important;padding:14px 6px 2px!important}
#gatewayContractEditForm section.contractnewclass .box.box-info.gw-uh-box{padding:0!important}
/* list headers (Other Charges, Extras, Meter Reading ...) */
#gatewayContractEditForm .gw-list-head{display:flex;flex-wrap:wrap;width:100%;margin:-14px -6px 8px!important;padding:0 6px;background:#f1f5f9;border-bottom:1px solid #e2e8f0;width:calc(100% + 12px)}
#gatewayContractEditForm .gw-list-head>*{padding-top:10px!important;padding-bottom:10px!important;margin:0!important;font-size:11px!important;font-weight:600!important;text-transform:uppercase;letter-spacing:.5px;color:#475569!important;border:0!important;min-height:0!important}
#gatewayContractEditForm .gw-empty-note{display:none;clear:both;margin:4px 10px 14px;padding:16px;border:1px dashed #cbd5e1;border-radius:8px;text-align:center;color:#64748b;font-size:13px;background:#fafbfc}
#gatewayContractEditForm .gw-empty-note i{margin-right:6px;color:#94a3b8}
#gatewayContractEditForm .gw-empty-note.on{display:block}
/* radios */
#gatewayContractEditForm input[type=radio]{accent-color:#364978;width:16px!important;height:16px!important;margin:0!important;position:static!important;cursor:pointer;flex:0 0 auto}
#gatewayContractEditForm .gj_want_close_radio,#gatewayContractEditForm .gj_con_exten_span{display:inline-flex!important;align-items:center;gap:8px;margin:0 8px 6px 0!important;padding:7px 14px 7px 11px!important;border:1px solid #cbd5e1;border-radius:8px;background:#fff;font-size:13px;font-weight:600;color:#334155;cursor:pointer;line-height:1.2;float:none!important;width:auto!important;transition:border-color .15s,background .15s}
#gatewayContractEditForm .gj_want_close_radio:hover,#gatewayContractEditForm .gj_con_exten_span:hover{border-color:#364978}
#gatewayContractEditForm .gj_want_close_radio.is-on,#gatewayContractEditForm .gj_con_exten_span.is-on{border-color:#364978;background:#eef2f9;color:#364978}
#gatewayContractEditForm .gj_want_close_radio:first-child{margin-left:10px!important}
#gatewayContractEditForm .gj_con_exten_div{display:flex;flex-wrap:wrap;margin:6px 0 12px!important;padding:0!important}
#gatewayContractEditForm .gj_con_ext_isdue{display:inline-block;margin:0 0 10px;padding:5px 12px;border-radius:6px;background:#f1f5f9;color:#334155;font-weight:600;font-size:12.5px}
#gatewayContractEditForm .gj_want_close{font-size:13.5px;color:#334155;margin:4px 0 10px}
/* nested sub-section header (Variable Utility Service) */
#gatewayContractEditForm h4.newclassforutilheadr{background:#eef2f9!important;color:#364978!important;font-size:13.5px!important;padding:9px 16px!important;margin:12px -6px 0!important;border-radius:0!important;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;line-height:28px}
#gatewayContractEditForm h4.newclassforutilheadr button{background:#fff!important;color:#364978!important;border:1px solid #cbd5e1!important}
#gatewayContractEditForm .gw-ud>.contractnewclass{margin-right:15px}
/* AdminLTE .wrapper is overflow:hidden, which disables sticky; clip keeps the same clipping without that side effect. */
.wrapper{overflow:clip!important}
/* section navigation */
.gw-sec-nav{position:sticky;z-index:30;display:flex;gap:6px;overflow-x:auto;scrollbar-width:thin;margin:0 0 16px;padding:8px 10px;background:#fff;border:1px solid #e3e8f0;border-radius:10px;box-shadow:0 2px 8px rgba(16,24,40,.06)}
.gw-sec-nav a{flex:0 0 auto;display:inline-flex;align-items:center;gap:6px;padding:6px 11px;border-radius:7px;font-size:12.5px;font-weight:600;color:#475569;text-decoration:none!important;white-space:nowrap;border:1px solid transparent}
.gw-sec-nav a i{color:#94a3b8}
.gw-sec-nav a:hover{background:#f1f5f9;color:#364978}
.gw-sec-nav a.on{background:#364978;color:#fff}.gw-sec-nav a.on i{color:#fff}
/* Auto Invoice: same card language as the other sections */
#gatewayContractEditForm #gaAutoInvoice{font-family:inherit;padding:0!important;margin-top:0!important;background:#fff;overflow:hidden}
#gaAutoInvoice .ga-auto-header{background:#364978;border-radius:0;margin:0;padding:11px 16px;gap:18px;min-height:52px}
#gaAutoInvoice .ga-auto-header h3{font-size:15px;line-height:30px;padding-right:18px;font-family:inherit}
#gaAutoInvoice .ga-auto-header h3 i{display:inline-block;width:30px;height:30px;line-height:30px;text-align:center;border-radius:8px;background:rgba(255,255,255,.14);margin-right:10px;font-size:14px;vertical-align:top}
#gaAutoInvoice .ga-enable{font-size:13px;font-weight:600!important}
#gaAutoInvoice .ga-header-actions{gap:6px}
#gaAutoInvoice .ga-header-actions .ga-button{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.55)!important;padding:5px 12px!important;font-size:12.5px!important;font-weight:600;border-radius:6px!important}
#gaAutoInvoice .ga-header-actions .ga-button:hover{background:#fff!important;color:#364978!important}
#gaAutoInvoice .ga-header-actions .ga-danger:hover{background:#fee2e2!important;color:#b91c1c!important;border-color:#fecaca!important}
#gaAutoInvoice #gaInvoiceGroups{padding:14px 14px 2px}
#gaAutoInvoice .ga-invoice-group{border-color:#e3e8f0;box-shadow:none}
#gaAutoInvoice .ga-group-fields>label,#gaAutoInvoice .ga-summary>label{font-size:11px!important;text-transform:uppercase;letter-spacing:.5px;color:#64748b!important;font-weight:600!important;line-height:1.4}
#gaAutoInvoice input:not([type=checkbox]),#gaAutoInvoice select,#gaAutoInvoice textarea{text-transform:none;letter-spacing:0;font-size:13px!important;color:#1e293b;border-color:#cbd5e1!important}
#gaAutoInvoice .ga-items-heading{background:#f1f5f9}
#gaAutoInvoice .ga-items-heading h4{font-size:13.5px;color:#1e293b}
#gaAutoInvoice .ga-items-table th{background:#f8fafc;font-size:11px;text-transform:uppercase;letter-spacing:.4px;color:#475569}
#gaAutoInvoice .ga-summary{margin:0 14px 14px;background:#f8fafc;border-color:#e3e8f0;padding:16px;gap:18px}
#gaAutoInvoice .ga-summary input{font-weight:700!important;font-size:14px!important}
#gaAutoInvoice>.box{margin:0!important;border:0!important;border-top:1px solid #e3e8f0!important;border-radius:0!important;box-shadow:none!important}
#gaAutoInvoice>.box .box-header{padding:12px 16px 4px}
#gaAutoInvoice>.box .box-title{font-size:13.5px;font-weight:700;color:#1e293b}
#gaAutoInvoice>.box .box-body{padding:4px 16px 16px}
#gaAutoInvoice>.box table{margin:0;border:1px solid #e3e8f0}
#gaAutoInvoice>.box th{background:#f8fafc!important;color:#475569!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.4px;font-weight:600!important;border-color:#e3e8f0!important;padding:9px 12px!important}
#gaAutoInvoice>.box td{font-size:13px;color:#1e293b;border-color:#eef1f5!important;padding:9px 12px!important;vertical-align:middle!important}
/* Generate Contract review popup: Auto Invoice preview */
.gw-ai-preview{clear:both;padding:8px 12px}
.gw-ai-group{margin-bottom:14px}
.gw-ai-group h5{font-weight:700;margin:4px 0 8px;color:#1e2d5a}
.gw-ai-summary{display:flex;flex-wrap:wrap;gap:6px 18px;margin-bottom:8px;font-size:13px}
.gw-ai-cap{font-weight:600;margin:8px 0 4px;font-size:12px;text-transform:uppercase;color:#475569}
.gw-ai-preview table{width:100%;margin-bottom:6px;font-size:12px}
.gw-ai-preview th{background:#f1f5f9}
.gw-ai-off{color:#b45309;font-size:13px}
/* sticky action bar */
#gatewayContractEditForm ~ .gw-form-actions,.gw-form-actions{position:sticky;bottom:0;z-index:25;padding:8px 0 14px!important;background:linear-gradient(rgba(247,247,247,0),#f7f7f7 35%)}
</style>
<script>
(function () {
	var form = document.getElementById('gatewayContractEditForm');
	if (!form) return;
	var icons = {'contract plan details':'file-text-o','billing cycle':'calendar','unit details':'building-o','general information':'info-circle','contract unit history':'history','message and remarks':'comments-o','deposit history':'money','other charges':'list','variable utility service':'bolt','ocrm':'users','manage parking':'car','room occupants':'user','contract items (extras)':'cubes','contract clause':'gavel','witness':'pencil-square-o','close contract':'lock','contract extension':'refresh','notification':'bell-o','contract - meter reading':'tachometer','auto invoice':'file-text-o'};
	function titleOf(h) { var t = ''; [].forEach.call(h.childNodes, function (n) { if (n.nodeType === 3) t += n.nodeValue; }); return t.replace(/\s+/g, ' ').trim(); }
	var sections = [];
	[].forEach.call(form.querySelectorAll('section'), function (sec, i) {
		if (sec.id !== 'gaAutoInvoice' && !sec.querySelector(':scope > .row > .insidecolstyle > h4.box-title, :scope h4.box-title')) return;
		if (sec.hasAttribute('data-gw-skip')) return;
		if (sec.parentNode.closest && sec.parentNode.closest('section')) return;
		var h = sec.id === 'gaAutoInvoice' ? sec.querySelector('.ga-auto-header h3') : sec.querySelector('h4.box-title');
		if (!h) return;
		var title = sec.id === 'gaAutoInvoice' ? 'Auto Invoice' : titleOf(h);
		if (!title) return;
		var icon = icons[title.toLowerCase()] || 'file-o';
		if (sec.id !== 'gaAutoInvoice' && !h.querySelector('.gw-sec-ico')) { var s = document.createElement('span'); s.className = 'gw-sec-ico'; s.innerHTML = '<i class="fa fa-' + icon + '"></i>'; h.insertBefore(s, h.firstChild); }
		if (!sec.id) sec.id = 'gw-sec-' + i;
		sections.push({el: sec, title: title, icon: icon});
		var box = sec.querySelector('.box.box-info');
		if (!box || sec.id === 'gaAutoInvoice') return;
		// List header rows: plain text columns, no fields.
		var head = null;
		[].forEach.call(box.querySelectorAll('.insiderows > div, .insiderows > .row'), function (d) {
			if (d.querySelector('input,select,textarea,button,table,img,label,h4') ) return;
			var cols = [].filter.call(d.children, function (c) { return /\bform-group\b|\bcol-/.test(c.className); });
			if (cols.length >= 2 && d.textContent.replace(/\s+/g, ' ').trim().length < 200) { d.classList.add('gw-list-head'); head = head || d; }
		});
		// Drop the stray "/" text between Yes / No choices.
		[].forEach.call(sec.querySelectorAll('.gj_want_close_radio'), function (p) { var n = p.nextSibling; if (n && n.nodeType === 3 && n.nodeValue.trim() === '/') n.nodeValue = ' '; });
		// Empty-state for list sections (header buttons or list header).
		if ((head || h.querySelector('button')) && !box.querySelector('h4')) {
			var note = document.createElement('div'); note.className = 'gw-empty-note'; note.innerHTML = '<i class="fa fa-inbox"></i>No records yet.';
			box.appendChild(note);
			var check = function () { note.classList.toggle('on', !box.querySelector('input:not([type=hidden]),select,textarea,table,img')); };
			check();
			if (window.MutationObserver) new MutationObserver(check).observe(box, {childList: true, subtree: true});
		}
	});
	// Choice pills: click anywhere on the pill selects its radio; highlight the checked one.
	var pills = form.querySelectorAll('.gj_want_close_radio, .gj_con_exten_span');
	function paint() { [].forEach.call(pills, function (p) { var r = p.querySelector('input[type=radio]'); p.classList.toggle('is-on', !!(r && r.checked)); }); }
	[].forEach.call(pills, function (p) { p.addEventListener('click', function (e) { var r = p.querySelector('input[type=radio]'); if (r && e.target !== r && !r.checked) r.click(); setTimeout(paint, 0); }); });
	form.addEventListener('change', function (e) { if (e.target && e.target.type === 'radio') paint(); });
	paint();
	if (sections.length < 3) return;
	var nav = document.createElement('nav'); nav.className = 'gw-sec-nav'; nav.setAttribute('aria-label', 'Contract sections');
	sections.forEach(function (s) { var a = document.createElement('a'); a.href = '#' + s.el.id; a.innerHTML = '<i class="fa fa-' + s.icon + '"></i>' + s.title; s.link = a; nav.appendChild(a); });
	form.insertBefore(nav, form.querySelector('section') || form.firstChild);
	var hdr = document.querySelector('.main-header'), top = 0;
	if (hdr && /fixed|sticky/.test(getComputedStyle(hdr).position)) top = hdr.offsetHeight;
	nav.style.top = (top + 6) + 'px';
	nav.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('a') : null; if (!a) return;
		var el = document.getElementById(a.getAttribute('href').slice(1)); if (!el) return;
		e.preventDefault();
		window.scrollTo({top: el.getBoundingClientRect().top + window.pageYOffset - top - nav.offsetHeight - 20, behavior: 'smooth'});
	});
	var current = null;
	function spy() {
		var y = top + nav.offsetHeight + 40, on = sections[0];
		sections.forEach(function (s) { if (s.el.getBoundingClientRect().top <= y) on = s; });
		if (on !== current) { if (current) current.link.classList.remove('on'); on.link.classList.add('on'); current = on; var l = on.link; if (l.offsetLeft < nav.scrollLeft || l.offsetLeft + l.offsetWidth > nav.scrollLeft + nav.clientWidth) nav.scrollLeft = l.offsetLeft - 20; }
	}
	window.addEventListener('scroll', spy, {passive: true}); spy();
}());
</script>

				<section class="gw-form-actions" style="float:none;">
					<input style="display:none" type="submit" value="submit"  name="submitcontract" id="generatecntrct" class="pull-right">
					<div class="gw-form-actions-inner">
						<span class="gw-form-actions-note"><i class="fa fa-info-circle"></i> Check the contract details above, then click Generate to review and save the contract.</span>
						<button type="button" id="contractgenview" class="gw-generate-btn"><i class="fa fa-check-circle"></i> Generate Contract</button>
					</div>
				</section>

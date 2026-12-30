<?php /* Shared by edit_contract.php and generate_contract.php: required-field check and review popup. */ ?>
<script>

	// The form's onSubmit calls validateMe(); field checks run in the Generate handler below.
	function validateMe() { return true; }

	/* Required-field check for the whole contract form, run before the preview opens and
	 * again on Update. Without it the browser silently blocks the save and shows its
	 * "Please select an item in the list" bubble behind the popup, naming no field. */
	var gwContractCheck = (function ($) {
		function text(s) { return $.trim(String(s || '').replace(/[*:]+\s*$/, '').replace(/\s+/g, ' ')); }
		function fieldName(el) {
			var $el = $(el), label = '';
			if (el.id) label = $('label[for="' + el.id + '"]').first().text();
			if (!label) label = $el.attr('aria-label') || '';
			if (!label && $el.closest('label').length) label = $el.closest('label').clone().children().remove().end().text();
			var $td = $el.closest('td');
			if (!label && $td.length) label = $td.closest('table').find('thead th').eq($td.prevAll('td').length).text();
			if (!label) label = $el.closest('.form-group, [class*="col-"]').find('label').first().text();
			if (!label) label = $el.attr('placeholder') || String(el.name || 'This field').replace(/[\[\]_]+/g, ' ');
			label = text(label);
			var $row = $el.closest('.ga-item-row');
			if ($row.length) label += ' (Auto Invoice, line item ' + ($row.index() + 1) + ')';
			else if ($el.closest('#gaAutoInvoice').length) label += ' (Auto Invoice)';
			else {
				var section = text($el.closest('section, .box').find('h3, h4, .box-title').first().text());
				if (section) label += ' (' + section + ')';
			}
			return label;
		}
		function firstInvalid() {
			var form = document.getElementById('gatewayContractEditForm');
			if (!form) return null;
			for (var i = 0; i < form.elements.length; i++) {
				var el = form.elements[i];
				if (el.willValidate && !el.checkValidity()) return el;
			}
			return null;
		}
		function notify(message) {
			var $box = $('#gwFormNotice');
			if (!$box.length) {
				$box = $('<div id="gwFormNotice" role="alert"><i class="fa fa-exclamation-circle"></i><span></span><button type="button" aria-label="Dismiss">&times;</button></div>').appendTo('body');
				$box.on('click', 'button', function () { $box.removeClass('show'); });
			}
			$box.find('span').text(message);
			$box.addClass('show');
			clearTimeout($box.data('timer'));
			$box.data('timer', setTimeout(function () { $box.removeClass('show'); }, 20000));
		}
		function show(el) {
			var $el = $(el), name = fieldName(el), message;
			if (el.validity.valueMissing) message = (el.tagName === 'SELECT' ? 'Please select ' : 'Please fill in ') + name + ' before saving.';
			else message = name + ': ' + el.validationMessage;
			$el.addClass('gw-field-error');
			$el.one('input change', function () { $el.removeClass('gw-field-error'); $('#gwFormNotice').removeClass('show'); });
			var target = $el.is(':visible') ? $el : $el.closest(':visible');
			$('html, body').animate({scrollTop: Math.max(0, target.offset().top - 140)}, 250, function () { if ($el.is(':visible')) el.focus({preventScroll: true}); });
			notify(message);
		}
		// Returns true when the form can be saved; otherwise closes the preview and points at the field.
		var check = function () {
			var el = firstInvalid();
			if (!el) return true;
			var $modal = $('#contractviewmodal');
			if ($modal.is(':visible')) { gwContractModal('hide', function () { show(el); }); }
			else show(el);
			return false;
		};
		check.notify = notify;
		return check;
	})(jQuery);

	$(document).on('click', '#submitcontractform', function (event) {
		if (!gwContractCheck()) event.preventDefault();
	});

	/* Contract review popup open / close (2026-12-23). This page loads Bootstrap 3 (footer) and Bootstrap 5
	 * (parking QR popups); $.fn.modal ends up as either one, and Bootstrap 5 ignores data-dismiss, so the
	 * Close / x buttons sometimes did nothing. Always go through the same Bootstrap, with a forced fallback. */
	function gwContractModal(action, afterHide) {
		var el = document.getElementById('contractviewmodal');
		if (!el) return;
		var bs5 = window.bootstrap && window.bootstrap.Modal;
		if (action === 'show') {
			$('#gwFormNotice').removeClass('show');
			if (bs5) window.bootstrap.Modal.getOrCreateInstance(el, {backdrop: true, keyboard: true}).show();
			else $(el).modal('show');
			return;
		}
		var done = false, finish = function () {
			if (done) return; done = true;
			$(el).off('hidden.bs.modal', finish);
			// Clean up anything a half-finished hide left behind.
			if ($(el).is(':visible')) $(el).removeClass('in show').hide().attr('aria-hidden', 'true');
			if (!$('.modal:visible').length) { $('.modal-backdrop').remove(); $('body').removeClass('modal-open').css({overflow: '', paddingRight: ''}); }
			if (afterHide) afterHide();
		};
		$(el).one('hidden.bs.modal', finish);
		try {
			var inst = bs5 ? window.bootstrap.Modal.getInstance(el) : null;
			if (inst) inst.hide(); else $(el).modal('hide');
		} catch (e) {}
		setTimeout(finish, 450);
	}
	$(document).on('click', '#contractviewmodal .gw-cv-close', function (event) {
		event.preventDefault();
		gwContractModal('hide');
	});
	// Mark the static column-title rows of the popup's list sections (Utilities, OCRM, Room Occupants,
	// Meter Reading, Auto Invoice) so they line up with the rows filled in by the Generate Contract click.
	$(function () {
		var groups = [];
		$('#contractviewmodal').find('.col-xs-2,.col-xs-3,.col-xs-4,.gj_col_div').each(function () {
			var $c = $(this);
			if ($c.closest('[class*="classforview"]').length || $c.find('label,span,input,select,textarea,img,table').length) return;
			if (!$.trim($c.text())) return;
			var p = this.parentNode, g = null;
			for (var i = 0; i < groups.length; i++) if (groups[i].p === p) g = groups[i];
			if (!g) { g = {p: p, cols: []}; groups.push(g); }
			g.cols.push(this);
		});
		$.each(groups, function (_, g) {
			if (g.cols.length < 2) return;
			var $head, others = $(g.p).children().not(g.cols);
			if (!others.length) $head = $(g.p).addClass('gw-pv-head');
			else { $(g.cols).wrapAll('<div class="gw-pv-head"></div>'); $head = $(g.cols[0]).parent(); }
			$head.nextAll('[class*="classforview"]').first().addClass('gw-pv-empty');
		});
	});


	/* Fills the popup's Auto Invoice section from the editor (grouped_auto_invoice.php). */
	function gwAutoInvoicePreview() {
                // Auto Invoice review (2026-12-23): plan summary, every invoice the plan creates with its
                // invoice date + due date (invoice date + Due Days), and the line items.
                $('#gwInstallmentPreviewHead').hide();
                var preview=$('<div class="gw-ai-preview">');
                var enabled=$('#gaAutoInvoice [name="enable_auto_invoice"]').prop('checked');
                function gwIsoPlus(iso,days){var m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(iso||'');if(!m)return '';var d=new Date(Date.UTC(+m[1],+m[2]-1,+m[3]+days));return d.toISOString().slice(0,10);}
                function gwDmy(iso){var m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(iso||'');return m ? m[3]+'-'+m[2]+'-'+m[1] : (iso||'-');}
                function gwTable(head,rows){var t=$('<table class="table table-bordered table-condensed">'),tr=$('<tr>');head.forEach(function(h){tr.append($('<th>').text(h));});t.append($('<thead>').append(tr));var tb=$('<tbody>');rows.forEach(function(r){var row=$('<tr>');r.forEach(function(c){row.append($('<td>').text(c));});tb.append(row);});return t.append(tb);}
                if(!enabled)preview.append($('<p class="gw-ai-off">').text('Auto Invoice is turned off: no invoices will be created from this plan.'));
                $('#gaAutoInvoice .ga-invoice-group').each(function(n){
                    var group=$(this), mode=group.find('.ga-period').val(), legacy=mode==='legacy';
                    var dueDays=parseInt(group.find('.ga-due-days').val(),10), total=group.find('.ga-group-total').val();
                    var dates=(!legacy && window.gatewayAutoInvoicePlanDates) ? window.gatewayAutoInvoicePlanDates(group) : [group.find('.ga-invoice-date').val()];
                    var summary=[['Auto Invoice ID',group.find('input[name^="schedule_uid"]').val()||'Assigned when saved'],['Invoice Type',group.find('.ga-plan-type option:selected').text()||'-'],
                        ['Period',legacy?'Existing schedule':group.find('.ga-period option:selected').text()],['Invoice Template',group.find('.ga-template option:selected').text()||'-'],['Due Days',isNaN(dueDays)?'-':dueDays+' days after the invoice date']];
                    if(/^(monthly|two_months|quarterly|trimester|semester|yearly)$/.test(mode))summary.push(['Start Month / Invoice Day',group.find('.ga-start-month').val()+' / '+group.find('.ga-invoice-day').val()]);
                    summary.push(['Amount per invoice',total]);
                    var box=$('<div class="gw-ai-group">').append($('<h5>').text('Plan '+(n+1)));
                    var dl=$('<div class="gw-ai-summary">');summary.forEach(function(s){dl.append($('<span>').append($('<b>').text(s[0]+': ')).append(document.createTextNode(s[1])));});box.append(dl);
                    var schedule=[];
                    dates.forEach(function(d,i){if(!d)return;schedule.push([String(i+1),gwDmy(d),gwDmy(legacy||isNaN(dueDays) ? group.find('.ga-invoice-due').val() : gwIsoPlus(d,dueDays)),total]);});
                    if(schedule.length)box.append($('<p class="gw-ai-cap">').text('Invoices ('+schedule.length+')')).append(gwTable(['#','Invoice Date','Due Date','Amount'],schedule));
                    else box.append($('<p class="gw-ai-off">').text('Fill in Invoice Date, Period, Start Month, Invoice Day and Recurring Frequency to see the invoice dates.'));
                    var items=[];
                    group.find('.ga-item-row').each(function(){var row=$(this),st=row.find('.ga-status-select').val()||'Active';items.push([row.find('.ga-unit-select').val()?row.find('.ga-unit-select option:selected').text():'-',row.find('.ga-type-select option:selected').text()||'-',row.find('.ga-item-select option:selected').text()||'-',row.find('input[name$="[description]"]').val()||'',row.find('.ga-units').val()+' × '+row.find('.ga-rate').val(),row.find('.ga-total').val(),st==='Active'?st:st+' (not billed)']);});
                    if(items.length)box.append($('<p class="gw-ai-cap">').text('Line Items')).append(gwTable(['Unit','Type','Item','Description','Units × Rate','Total','Status'],items));
                    preview.append(box);
                });
                $('.classforviewpayments').empty().append(preview);
	}
</script>

(function ($) {
    'use strict';
    var data = window.gatewayInvoiceEditorData, nextGroup = 0, nextItem = 0;
    // Units of this contract and of its master / sub contracts, shown beside "Line Items".
    function unitChips() {
        var units = (data && data.units) || [], esc = function (v) { return $('<div>').text(v == null ? '' : String(v)).html(); };
        if (!units.length) return '';
        var limit = 6, more = units.length - limit;
        return '<div class="ga-unitbar' + (more > 1 ? ' is-collapsed' : '') + '"><span class="ga-unitbar-label">' + (units.length > 1 ? 'Units (' + units.length + ')' : 'Unit') + '</span>' + units.map(function (u, i) {
            var tip = (u.self ? 'This contract' : (u.role + ' contract')) + (u.ref ? ' ' + u.ref : '');
            return '<span class="ga-unit' + (u.self ? ' is-self' : '') + (i >= limit ? ' ga-unit-extra' : '') + '" title="' + esc(tip) + '"><b>' + esc(u.unit || '—') + '</b>' + (u.role ? '<em>' + esc(u.role) + (u.self ? '' : ' · ' + esc(u.ref)) + '</em>' : '') + '</span>';
        }).join('') + (more > 1 ? '<button type="button" class="ga-unitbar-toggle" data-more="' + more + '">+' + more + ' more</button>' : '') + '</div>';
    }
    $(document).on('click', '.ga-unitbar-toggle', function () {
        var box = $(this).closest('.ga-unitbar').toggleClass('is-collapsed');
        $(this).text(box.hasClass('is-collapsed') ? '+' + $(this).data('more') + ' more' : 'Show less');
    });
    if (!data) return;
    var $editor = $('#gaAutoInvoice'), $groups = $('#gaInvoiceGroups');
    var savedBiller = {billerName: data.billerName, billerTax: data.billerTax, vatInclusive: data.vatInclusive, taxReady: data.taxReady, invoiceTemplates: data.invoiceTemplates};
    var billerRequest;
    var unitBiller = savedBiller;
    $editor.closest('form').on('contract:biller-choice', function (_, profile) {
        $.extend(data, profile || unitBiller);
        data.billerChoice = !!profile;
        recalculate();
    });
    // Invoice Template: grouped Tax / Non Tax. '' = the biller's default template.
    // Each template has its own tax rule, so tax is read per auto invoice, not per contract.
    function groupTax($group) {
        var value = $group.find('.ga-template').val() || '';
        return (data.invoiceTemplates || []).filter(function (t) { return t.value === value; })[0] || data;
    }
    function updateTemplates($group) {
        var $select = $group.find('.ga-template'), list = data.invoiceTemplates || [], wanted = $group.data('template') || '';
        var match = list.filter(function (t) { return t.value === wanted || t.key === wanted; })[0];
        if ($select.data('list') !== list) {
            $select.empty().data('list', list);
            ['Tax', 'Non Tax'].forEach(function (part) {
                var $part = $('<optgroup>').attr('label', part);
                list.forEach(function (t) { if (t.group === part) $part.append($('<option>').val(t.value).text(t.name + (t.value === '' ? ' (Default)' : ''))); });
                if ($part.children().length) $select.append($part);
            });
            if (!list.length) $select.append($('<option>').val('').text('No biller assigned'));
        }
        $select.val(match ? match.value : '');
        $group.find('.ga-template-note').text(data.templatesReady === false
            ? 'Run install/20261228_auto_invoice_template.sql on this database to choose templates.'
            : (wanted && !match && list.length ? 'The saved template is not available, so the biller’s default is used.' : ''));
    }
    function billerLabel(tax) {
        if (data.billerStatus) return data.billerStatus;
        if (tax.taxReady === false) return 'Configure the 10% VAT master tax to preview these amounts.';
        return 'Biller: ' + data.billerName + (tax.vatInclusive ? ' — 10% VAT is included in invoice amounts.' : tax.group === 'Non Tax' && !tax.billerTax ? ' — non-tax template, no VAT.' : ' — tax follows the biller profile.');
    }

    function input(name, value, type, readonly) {
        return $('<input>').attr({name:name,type:type || 'text'}).val(value == null ? '' : value).prop('readonly', !!readonly);
    }
    function field($target, label, $control) { $target.append($('<label>').text(label).append($control)); }
    // Auto invoice Due Days: 7 to 15 (2026-12-23). Older plans outside that range open at the nearest limit.
    var DUE_DAYS_MIN=7, DUE_DAYS_MAX=15;
    function initialDueDays(group) {
        var legacy=!!group.auto_invoice_id && (!group.invoice_period || group.invoice_period==='legacy');
        var days;
        if(!legacy && group.due_days != null && group.due_days !== '')days=Number(group.due_days);
        else {
            var start=new Date(group.invoice_date+'T00:00:00Z'), due=new Date(group.invoice_due_date+'T00:00:00Z');
            days=(due.getTime()-start.getTime())/86400000;
        }
        if(!isFinite(days))days=DUE_DAYS_MIN;
        return Math.min(DUE_DAYS_MAX,Math.max(DUE_DAYS_MIN,Math.round(days)));
    }
    function refreshRequired() {
        var enabled=$editor.find('[name="enable_auto_invoice"]').prop('checked');
        $groups.find('.ga-invoice-group').each(function(){
            var group=$(this), blank=true;
            group.find('.ga-item-row').each(function(){var row=$(this);if(row.find('.ga-type-select').val() || row.find('.ga-item-select').val() || row.find('input[name$="[description]"]').val() || Number(row.find('.ga-rate').val())){blank=false;}});
            group.find('input[type="date"],input[type="number"]:not([readonly]),select[name^="invoice_items"]:not(.ga-unit-select)').prop('required',enabled || !blank);
            var mode=group.find('.ga-period').val();
            if(mode!=='legacy'){
                group.find('.ga-frequency').prop('required',enabled && mode!=='standalone');
                group.find('.ga-invoice-day').prop('required',enabled && /^(monthly|two_months|quarterly|trimester|semester|yearly)$/.test(mode));
                group.find('.ga-due-days').prop('required',enabled && mode!=='standalone');
                group.find('.ga-custom-days').prop('required',enabled && mode==='custom');
            } else {group.find('.ga-frequency').prop('required',enabled && group.find('.ga-recurrence').prop('checked') && !group.data('legacy'));}
            group.find('input[type=hidden]').prop('required',false);
        });
    }
    function planDates($group) {
        var period=$group.find('.ga-period').val(), anchor=$group.find('.ga-invoice-date').val(), count=Number($group.find('.ga-frequency').val());
        if(!/^\d{4}-\d{2}-\d{2}$/.test(anchor || ''))return [];
        if(period==='standalone')return [anchor];
        if(count<1 || count>1200 || count%1)return [];
        var base=new Date(anchor+'T00:00:00Z'), dates=[], months={monthly:1,two_months:2,quarterly:3,trimester:4,semester:6,yearly:12}, days={daily:1,weekly:7,fortnightly:14,semimonthly:15,custom:Number($group.find('.ga-custom-days').val())};
        function iso(d){return d.toISOString().slice(0,10);}
        if(months[period]){
            var month=$group.find('.ga-start-month').val(), day=Number($group.find('.ga-invoice-day').val());
            if(!/^\d{4}-\d{2}$/.test(month || '') || day<1 || day>28 || day%1)return [];
            base=new Date(month+'-'+String(day).padStart(2,'0')+'T00:00:00Z');
            if(iso(base)<anchor)base.setUTCMonth(base.getUTCMonth()+months[period]);
            if(iso(base)<anchor)return [];
        } else {
            if(!days[period] || days[period]<1 || days[period]>3650 || days[period]%1)return [];
            if(period==='weekly' || period==='fortnightly')base.setUTCDate(base.getUTCDate()+(Number($group.find('.ga-weekday').val())-base.getUTCDay()+7)%7);
        }
        for(var n=0;n<count;n++){dates.push(iso(base));if(months[period])base.setUTCMonth(base.getUTCMonth()+months[period]);else base.setUTCDate(base.getUTCDate()+days[period]);}
        return dates;
    }
    // Used by the Generate Contract review popup (edit_contract.php) to list each invoice the plan will create.
    window.gatewayAutoInvoicePlanDates=planDates;
    window.gatewayAutoInvoiceDueDays={min:DUE_DAYS_MIN,max:DUE_DAYS_MAX};
    function showPlanField($field,visible) {$field.each(function(){if(visible)this.style.removeProperty('display');else this.style.setProperty('display','none','important');});}
    function updatePlan($group) {
        updateTemplates($group);
        var tax = groupTax($group);
        var mode=$group.find('.ga-period').val(), legacy=mode==='legacy', standalone=mode==='standalone', monthly=/^(monthly|two_months|quarterly|trimester|semester|yearly)$/.test(mode), date=$group.find('.ga-invoice-date').val();
        showPlanField($group.find('.ga-period').parent(),!legacy && !standalone);
        showPlanField($group.find('.ga-recurrence').parent(),legacy);
        showPlanField($group.find('.ga-frequency').parent(),!standalone);
        showPlanField($group.find('.ga-invoice-day').parent(),legacy || monthly);
        showPlanField($group.find('.ga-weekday').parent(),mode==='weekly' || mode==='fortnightly');
        showPlanField($group.find('.ga-start-month').parent(),monthly);
        showPlanField($group.find('.ga-custom-days').parent(),mode==='custom');
        showPlanField($group.find('.ga-due-days').parent(),true);
        $group.find('.ga-frequency-label').text(legacy ? 'Recurring Frequency (months)' : 'Recurring Frequency (invoice count)');
        $group.find('.ga-invoice-day').attr('max',legacy || !monthly ? 365 : 28);
        var useBillerTax = !legacy || tax.vatInclusive || data.unitChanged || data.billerChoice;
        showPlanField($group.find('.ga-tax').parent(), !useBillerTax);
        showPlanField($group.find('.ga-biller-tax').text(billerLabel(tax)), useBillerTax || !!data.billerStatus);
        $group.find('.ga-invoice-due').prop('readonly',true);
        var $tax = $group.find('.ga-tax');
        if (useBillerTax) {
            if ($tax.data('manualTax') === undefined) $tax.data('manualTax', $tax.val());
            $tax.val(tax.billerTax || 0);
        } else if ($tax.data('manualTax') !== undefined) {
            $tax.val($tax.data('manualTax')).removeData('manualTax');
        }
        var d=new Date(date+'T00:00:00Z'), offset=Number($group.find('.ga-due-days').val());
        if(!isNaN(d.getTime()) && offset>=DUE_DAYS_MIN && offset<=DUE_DAYS_MAX && Math.floor(offset)===offset){d.setUTCDate(d.getUTCDate()+offset);$group.find('.ga-invoice-due').val(d.toISOString().slice(0,10));}
        var previousDate=$group.data('date-anchor') || date;
        var delta=(new Date(date+'T00:00:00Z').getTime()-new Date(previousDate+'T00:00:00Z').getTime())/86400000;
        $group.find('.ga-item-row').each(function(){
            var row=$(this);
            if(!legacy){
                row.find('input[name$="[date]"]').val(date);row.find('input[name$="[due_date]"]').val($group.find('.ga-invoice-due').val());
            } else if(isFinite(delta) && delta){
                ['date','due_date'].forEach(function(key){
                    var control=row.find('input[name$="['+key+']"]'), value=new Date(control.val()+'T00:00:00Z');
                    if(!isNaN(value.getTime())){value.setUTCDate(value.getUTCDate()+delta);control.val(value.toISOString().slice(0,10));}
                });
            }
        });
        if(/^\d{4}-\d{2}-\d{2}$/.test(date || ''))$group.data('date-anchor',date);
    }
    function updateRecurrence($group) {
        if($group.find('.ga-period').val()!=='legacy'){
            var dates=planDates($group), $help=$group.find('.ga-plan-help'), anchor=$group.find('.ga-invoice-date').val();
            function dmy(v){var p=v.split('-');return p[2]+'-'+p[1]+'-'+p[0];}
            if(!dates.length){$help.removeClass('ga-plan-warn').text('Complete the schedule fields to preview the dates.');return 0;}
            // The first invoice falls on the schedule's invoice day, not on the Invoice Date itself.
            var msg=dates.length+' invoice(s): first on '+dmy(dates[0])+(dates.length>1 ? ', last on '+dmy(dates[dates.length-1]) : '')+'.';
            var monthly=/^(monthly|two_months|quarterly|trimester|semester|yearly)$/.test($group.find('.ga-period').val());
            var requested=$group.find('.ga-start-month').val()+'-'+String(Number($group.find('.ga-invoice-day').val())).padStart(2,'0');
            var warn=monthly && anchor<=data.today && dates[0]>data.today && requested<anchor;
            if(dates[0]<=data.today)msg+=' Invoices dated today or earlier are created as soon as the contract is saved; later ones are created automatically on their date.';
            else msg+=' Each invoice is created automatically on its date.';
            if(warn){
                var day=Math.min(Number(data.today.slice(8,10)),28);
                msg+=' No invoice will be created today, because invoice day '+$group.find('.ga-invoice-day').val()+' of the start month is earlier than the Invoice Date.'+(Number(data.today.slice(8,10))<=28 ? ' To bill today, set Invoice day to '+day+' and Start month to '+data.today.slice(0,7)+'.' : '');
            }
            $help.toggleClass('ga-plan-warn',warn).text(msg);
            return dates.length;
        }
        var enabled=$editor.find('[name="enable_auto_invoice"]').prop('checked');
        var date=$group.find('.ga-invoice-date').val();
        var $select=$group.find('.ga-recurrence');
        var frequency=Number($group.find('.ga-frequency').val()), day=Number($group.find('.ga-invoice-day').val());
        $group.find('.ga-frequency').prop('required',enabled && $select.prop('checked') && !$group.data('legacy'));
        $group.find('.ga-invoice-day').attr('max',frequency ? 31 : ($group.data('legacy') ? 365 : 31));
        if(frequency>0 && frequency<=1200 && Math.floor(frequency)===frequency && day>=1 && day<=31 && /^\d{4}-\d{2}-\d{2}$/.test(date || '')) {
            var anchor=date.split('-').map(Number), startTime=Date.UTC(anchor[0],anchor[1]-1,anchor[2]);
            var endMonth=new Date(Date.UTC(anchor[0],anchor[1]-1+frequency,1));
            var last=new Date(Date.UTC(endMonth.getUTCFullYear(),endMonth.getUTCMonth()+1,0)).getUTCDate();
            var endTime=Date.UTC(endMonth.getUTCFullYear(),endMonth.getUTCMonth(),Math.min(anchor[2],last)), planned=0, remaining=0;
            var today=data.today.split('-').map(Number), todayTime=Date.UTC(today[0],today[1]-1,today[2]);
            for(var m=0;m<=frequency;m++) {
                var first=new Date(Date.UTC(anchor[0],anchor[1]-1+m,1));
                var monthLast=new Date(Date.UTC(first.getUTCFullYear(),first.getUTCMonth()+1,0)).getUTCDate();
                var occurrence=Date.UTC(first.getUTCFullYear(),first.getUTCMonth(),Math.min(day,monthLast));
                if(occurrence>=startTime && occurrence<=endTime) { planned++; if(occurrence>=todayTime) remaining++; }
            }

            $group.find('.ga-recurrence-help').text(enabled && $select.prop('checked') ? remaining+' upcoming invoice(s) over '+frequency+' months. Short months use their last day; past dates are skipped.' : 'No monthly repeats.');
            return enabled && $select.prop('checked') ? planned : 1;
        }
        var end=$('[name="checkout"]').val() || data.contractEnd;
        var count=0;
        if(/^\d{4}-\d{2}-\d{2}$/.test(date || '') && /^\d{4}-\d{2}-\d{2}$/.test(end || '')) {
            var parts=date.split('-').map(Number), limit=end.split('-').map(Number);
            var endTime=Date.UTC(limit[0],limit[1]-1,limit[2]);
            for(var month=1;month<=1200;month++) {
                var first=new Date(Date.UTC(parts[0],parts[1]-1+month,1));
                var last=new Date(Date.UTC(first.getUTCFullYear(),first.getUTCMonth()+1,0)).getUTCDate();
                var next=Date.UTC(first.getUTCFullYear(),first.getUTCMonth(),Math.min(parts[2],last));
                if(next>=endTime) break;
                count++;
            }
            $group.find('.ga-recurrence-help').text(enabled && $select.prop('checked') ? 'First invoice plus '+count+' monthly repeats within the contract period.' : 'No monthly repeats.');
        } else {
            $group.find('.ga-recurrence-help').text('Set the invoice date and contract end date to see the remaining monthly periods.');
        }
        return enabled && $select.prop('checked') ? count+1 : 1;
    }
    function sinkingFund($group,$row) {
        if(Number($row.find('.ga-item-select').val())!==34 || $row.find('.ga-type-select').val()!=='Payment')return;
        var period=$group.find('.ga-period').val(), date=$group.find('.ga-invoice-date').val();
        if(period==='quarterly' && Number($row.find('.ga-units').val())!==3){var amount=Math.round(Number($row.find('.ga-units').val())*Number($row.find('.ga-rate').val())*100)/100;$row.find('.ga-units').val(3);$row.find('.ga-rate').val((amount/3).toFixed(6));$row.find('.ga-rate-display').val((amount/3).toFixed(2));}
        if(!/^\d{4}-\d{2}-\d{2}$/.test(date))return;
        var d=new Date(date+'T00:00:00Z'), months={monthly:1,two_months:2,quarterly:3,trimester:4,semester:6,yearly:12}, count=months[period] || 1, names=['January','February','March','April','May','June','July','August','September','October','November','December'];
        var e=new Date(Date.UTC(d.getUTCFullYear(),d.getUTCMonth()+count-1,1)), range=names[d.getUTCMonth()];
        if(count===1)range+=' '+d.getUTCFullYear();else range+=(d.getUTCFullYear()===e.getUTCFullYear()?'':' '+d.getUTCFullYear())+' to '+names[e.getUTCMonth()]+' '+e.getUTCFullYear();
        $row.find('input[name$="[description]"]').val('Sinking Fund & Service Charge ('+range+')');
    }
    function recalculate() {
        var contractTotal = 0;
        var showContractTotal = !data.billerStatus;
        $groups.find('.ga-invoice-group').each(function () {
            var $group = $(this), total = 0; updatePlan($group);
            $group.find('.ga-item-row').each(function () {
                var $row = $(this); sinkingFund($group,$row); var amount = Math.round((Number($row.find('.ga-units').val()) || 0) * (Number($row.find('.ga-rate').val()) || 0) * 100) / 100;
                $row.find('.ga-total').val(amount.toFixed(2)); var active=($row.find('.ga-status-select').val() || 'Active')==='Active'; $row.toggleClass('ga-item-inactive',!active); if(active) total += amount;
            });
            var taxRate = Number($group.find('.ga-tax option:selected').attr('data-rate')) || 0;
            var template = groupTax($group), includesVat = template.vatInclusive;
            var showTotals = !data.billerStatus && template.taxReady !== false;
            if (!showTotals) showContractTotal = false;
            var tax = includesVat
                ? Math.round((total - Math.round(total / (1 + taxRate / 100) * 100) / 100) * 100) / 100
                : Math.round(total * taxRate) / 100;
            var net = includesVat ? total : Math.round((total + tax) * 100) / 100;
            $group.find('.ga-group-total').val(showTotals ? net.toFixed(2) : '');
            $group.find('.ga-subtotal').text(total.toFixed(2));
            $group.find('.ga-tax-amount').text(showTotals ? tax.toFixed(2) : '—');
            contractTotal += net * updateRecurrence($group);
            $group.find('.ga-item-number').each(function (i) { $(this).text(i + 1); });
        });
        $('#total_contract_value').val(showContractTotal ? contractTotal.toFixed(2) : '');
        $('#total_oustanding').val(showContractTotal ? (contractTotal - (Number($('#total_invoice').val()) || 0)).toFixed(2) : '');
        refreshRequired();
    }
    function addItem($group, item) {
        item = item || {}; var groupId = $group.data('group'), key = nextItem++, prefix = 'invoice_items[' + groupId + '][' + key + ']';
        var $row = $('<tr class="ga-item-row">').append('<td class="ga-item-number"></td>');
        function cell($control) { $row.append($('<td>').append($control)); }
        $row.append(input(prefix+'[date]',item.item_date || $group.find('.ga-invoice-date').val() || data.today,'hidden'));
        $row.append(input(prefix+'[due_date]',item.item_due_date || $group.find('.ga-invoice-due').val() || data.today,'hidden'));
        var $type = $('<select class="ga-type-select">').attr('name',prefix+'[type]').prop('required',true).append('<option value="">Select Item Type</option><option>Utility</option><option>Payment</option>').val(item.item_type || ''); cell($type);
        // Unit List: this contract's unit and its master / sub contract units (from window.gatewayInvoiceEditorData.units).
        var $unit = $('<select class="ga-unit-select">').attr({name:prefix+'[unit_id]','aria-label':'Unit'}).append('<option value="">Select Unit</option>');
        (data.units || []).forEach(function (u) { if (!u.uid) return; $unit.append($('<option>').val(u.uid).text(u.unit + (u.role ? ' (' + u.role + ')' : ''))); });
        var wantUnit = item.unit_id ? String(item.unit_id) : ''; // new lines start empty ("Select Unit"), like the other columns
        if (wantUnit && !$unit.find('option[value="' + wantUnit + '"]').length) $unit.append($('<option>').val(wantUnit).text('Unit #' + wantUnit));
        $unit.val(wantUnit); cell($unit);
        var $item = $('<select class="ga-item-select">').attr('name',prefix+'[item]').prop('required',true).append('<option value="">Select Invoice Item</option>');
        data.options.forEach(function (option) { $item.append($('<option>').val(option.payment_type_id).text(option.type_name)); });
        $item.val(item.item || ''); cell($item);
        cell(input(prefix+'[description]',item.description));
        cell(input(prefix+'[units]',item.units == null ? 1 : item.units,'number').addClass('ga-units').attr({min:'0.01',step:'0.01',required:true}));
        $row.append(input(prefix+'[rate]',item.rate == null ? 0 : item.rate,'hidden').addClass('ga-rate'));
        cell(input('',Number(item.rate || 0).toFixed(2),'number').removeAttr('name').addClass('ga-rate-display').attr({min:0,step:'0.01',required:true,'aria-label':'Rate'}));
        cell(input('',item.total || 0,'number',true).removeAttr('name').addClass('ga-total'));
        // Status: options come from the server list (gateway_invoice_item_statuses), default Active. Only Active lines are billed.
        var $status = $('<select class="ga-status-select">').attr({name:prefix+'[status]','aria-label':'Status'});
        (data.itemStatuses && data.itemStatuses.length ? data.itemStatuses : ['Active','Inactive']).forEach(function (st) { $status.append($('<option>').val(st).text(st)); });
        var wantStatus = item.status || item.item_status || 'Active';
        if (!$status.find('option').filter(function(){return this.value===wantStatus;}).length) $status.append($('<option>').val(wantStatus).text(wantStatus));
        $status.val(wantStatus); cell($status);
        cell($('<div class="ga-item-actions"><button type="button" class="ga-item-edit" title="Edit line item" aria-label="Edit line item"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4"/></svg></button><button type="button" class="ga-item-remove" title="Delete line item" aria-label="Delete line item"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/></svg></button></div>'));
        $group.find('.ga-items-table > tbody').append($row); recalculate();
    }
    function addGroup(group) {
        group = group || {}; var id = nextGroup++, $group = $('<div class="ga-invoice-group">').attr('data-group',id), $fields = $('<div class="ga-group-fields">');
        $fields.append('<input type="checkbox" class="ga-selected-group" aria-label="Select invoice group">');
        field($fields,'Contract ID',input('contract_id['+id+']',data.contractRef || group.contract_id_line,'text',true));
        field($fields,'Auto Invoice ID',input('schedule_uid['+id+']',group.schedule_uid || '','text',true).attr('placeholder','Assigned when saved'));
        field($fields,'Invoice Date',input('invoice_date['+id+']',group.invoice_date || data.today,'date').addClass('ga-invoice-date').prop('required',true));
        $fields.append(input('invoice_due_date['+id+']',group.invoice_due_date || group.invoice_date || data.today,'hidden').addClass('ga-invoice-due'));
        var mode=group.auto_invoice_id ? (group.invoice_period || 'legacy') : 'monthly';
        var $type=$('<select class="ga-plan-type">');
        if(group.auto_invoice_id && !group.invoice_period)$type.append($('<option>').val('legacy').text('Existing monthly schedule (unchanged)'));
        $type.append($('<option>').val('periodic').text('Periodic')).append($('<option>').val('standalone').text('Standalone')).val(mode==='legacy' ? 'legacy' : mode==='standalone' ? 'standalone' : 'periodic');
        field($fields,'Invoice Type',$type);
        var periods={legacy:'Existing monthly schedule',standalone:'Standalone',daily:'Daily',weekly:'Weekly (7 days)',fortnightly:'Biweekly (14 days)',semimonthly:'Every 15 days',monthly:'Monthly',two_months:'Every 2 months',quarterly:'Quarterly (3 months)',trimester:'Every 4 months',semester:'Semester (6 months)',yearly:'Yearly',custom:'Custom Days'};
        var $period=$('<select class="ga-period">').attr('name','invoice_period['+id+']');
        Object.keys(periods).forEach(function(k){$period.append($('<option>').val(k).text(periods[k]).prop('hidden',k==='legacy' || k==='standalone'));});$period.val(mode);field($fields,'Period',$period);
        field($fields,'Due days',input('due_days['+id+']',initialDueDays(group),'number').addClass('ga-due-days').attr({min:DUE_DAYS_MIN,max:DUE_DAYS_MAX,step:1,title:'Due Days: 7 to 15 days after the invoice date'}));
        $fields.append(input('plan_active['+id+']',1,'hidden'));
        var $weekday=$('<select class="ga-weekday">').attr('name','start_weekday['+id+']');
        ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'].forEach(function(d,i){$weekday.append($('<option>').val(i).text(d));});$weekday.val(group.start_weekday == null ? 0 : group.start_weekday);field($fields,'Start weekday',$weekday);
        field($fields,'Start month',input('start_month['+id+']',group.start_month || (group.invoice_date || data.today).slice(0,7),'month').addClass('ga-start-month'));
        field($fields,'Custom Days',input('custom_days['+id+']',group.custom_days || 30,'number').addClass('ga-custom-days').attr({min:1,max:3650,step:1}));
        var $template=$('<select class="ga-template">').attr('name','invoice_template['+id+']').prop('disabled',data.templatesReady===false);
        $group.data('template',group.invoice_template || '');
        $template.on('input change',function(){$group.data('template',$(this).val());}); // 'input' fires first and recalculates: store the choice before that
        field($fields,'Invoice Template',$template);
        $fields.children('label').last().append('<small class="ga-template-note" aria-live="polite">').append('<small class="ga-biller-tax" aria-live="polite">');
        var $tax=$('<select class="ga-tax">').attr('name','invoice_tax_id['+id+']').append($('<option>').val(0).attr('data-rate',0).text('Non-Tax'));
        (data.taxes || []).forEach(function(t){$tax.append($('<option>').val(t.id).attr('data-rate',t.tax_rate).text('Tax — '+t.tax_name+' ('+t.tax_rate+'%)'));});
        $tax.val(group.invoice_tax_id || 0);field($fields,'Tax / Non-Tax',$tax);
        field($fields,'Recurring monthly',input('yes_no['+id+']','Yes','checkbox').addClass('ga-recurrence').prop('checked',(group.yes_no || 'Yes')==='Yes'));
        $fields.children('label').last().append($('<small class="ga-recurrence-help" aria-live="polite">'));
        field($fields,'',input('recurring_frequency['+id+']',group.auto_invoice_id ? group.recurring_frequency : 12,'number').addClass('ga-frequency').attr({min:1,max:1200,step:1,placeholder:'Existing schedule'}));
        $fields.children('label').last().prepend($('<span class="ga-frequency-label">'));
        $group.data('legacy',!!group.auto_invoice_id && !group.recurring_frequency);
        field($fields,'Invoice day',input('invoice_day['+id+']',group.clone_day || 1,'number').addClass('ga-invoice-day').attr({min:1,max:group.auto_invoice_id && !group.recurring_frequency ? 365 : 31,step:1,required:true}));
        $fields.append(input('invoice_no['+id+']',group.invoice_no || '').addClass('ga-hidden-ref'));
        $group.data('invoiced',group.invoiced_total || 0);
        field($fields,'Auto Invoice Notes',$('<textarea rows="3">').attr('name','auto_invoice_notes['+id+']').val(group.invoice_notes || ''));
        $fields.children('label').last().addClass('ga-notes-field');
        $group.append($fields).append('<div class="ga-items-heading"><h4><i class="fa fa-list"></i> Line Items</h4><button type="button" class="ga-add-item ga-button"><i class="fa fa-plus"></i> Add Line Item</button></div>');
        $group.append('<div class="ga-items-wrap"><table class="ga-items-table"><thead><tr><th>#</th><th>Type</th><th>Unit List</th><th>Item</th><th>Description</th><th>Units</th><th>Rate</th><th>Total</th><th>Status</th><th>Action</th></tr></thead><tbody></tbody></table></div>');
        $group.append($('<div class="ga-invoice-totals">').append('Subtotal: ', $('<span class="ga-subtotal">'),' | Tax: ', $('<span class="ga-tax-amount">'),' | Invoice Total: ',input('',0,'number',true).removeAttr('name').addClass('ga-group-total')));
        $group.append($('<p class="ga-plan-help" aria-live="polite">'));
        $group.append($('<div class="ga-group-foot">').append('<span class="ga-group-foot-note">Review the invoice dates and amounts before saving. Other contract changes on this page are saved too.</span>')
            .append($('<button type="button" class="ga-update-invoice"><i class="fa fa-check-circle" aria-hidden="true"></i> <span></span></button>').find('span').text(group.schedule_uid ? 'Update Auto Invoice' : 'Save Auto Invoice').end()));
        $groups.append($group); (group.items && group.items.length ? group.items : [{}]).forEach(function (item) { addItem($group,item); });
    }
    // Saving goes through the contract review popup (same as Generate Contract), because it can issue invoices that are already due.
    $editor.on('click','.ga-update-invoice',function(){
        $('#contractgenview').trigger('click');
        setTimeout(function(){var preview=$('#contractviewmodal .classforviewpayments:visible')[0];if(preview)preview.scrollIntoView({block:'start',behavior:'smooth'});},450);
    });
    // Edit one line item in a popup. It sits outside the contract form: Apply copies the values back into the row,
    // and they are stored with the rest of the contract.
    var $editRow = null, $dialog = $('<dialog class="ga-edit-dialog" aria-labelledby="gaEditTitle"><form novalidate>'
        + '<div class="ga-edit-head"><h4 id="gaEditTitle"></h4><button type="button" class="ga-edit-cancel" aria-label="Close">&times;</button></div>'
        + '<div class="ga-edit-body">'
        + '<label>Type<select data-edit="type"></select></label><label>Unit List<select data-edit="unit"></select></label>'
        + '<label class="ga-edit-wide">Item<select data-edit="item"></select></label>'
        + '<label class="ga-edit-wide">Description<input type="text" data-edit="description"></label>'
        + '<label>Units<input type="number" min="0.01" step="0.01" data-edit="units"></label><label>Rate<input type="number" min="0" step="0.01" data-edit="rate"></label>'
        + '<label>Total<input type="text" class="ga-edit-total" readonly></label><label>Status<select data-edit="status"></select></label>'
        + '<p class="ga-edit-error" role="alert"></p><p class="ga-edit-note">Click Generate Contract afterwards to save. Invoices already issued are not changed.</p></div>'
        + '<div class="ga-edit-foot"><button type="button" class="ga-edit-cancel">Cancel</button><button type="submit" class="ga-edit-apply">Apply</button></div>'
        + '</form></dialog>').appendTo('body');
    var editFields = {type:'.ga-type-select',unit:'.ga-unit-select',item:'.ga-item-select',description:'input[name$="[description]"]',units:'.ga-units',rate:'.ga-rate-display',status:'.ga-status-select'};
    function editControl(key) { return $dialog.find('[data-edit="' + key + '"]'); }
    function editTotal() {
        if (!$editRow) return;
        // An untouched rate keeps its stored precision (up to 6 decimals), as in the table.
        var shown = editControl('rate').val(), rate = shown === $editRow.find('.ga-rate-display').val() ? $editRow.find('.ga-rate').val() : shown;
        $dialog.find('.ga-edit-total').val((Math.round((Number(editControl('units').val()) || 0) * (Number(rate) || 0) * 100) / 100).toFixed(2));
    }
    $editor.on('click','.ga-item-edit',function () {
        $editRow = $(this).closest('.ga-item-row');
        $.each(editFields,function (key,selector) {
            var $source = $editRow.find(selector), $target = editControl(key);
            if ($source.is('select')) $target.empty().append($source.find('option').clone());
            $target.val($source.val());
        });
        $dialog.find('#gaEditTitle').text('Edit Line Item ' + ($editRow.index() + 1));
        $dialog.find('.ga-edit-error').text('');
        editTotal();
        $dialog[0].showModal();
    });
    $dialog.on('input change','[data-edit]',editTotal);
    $dialog.on('click','.ga-edit-cancel',function () { $dialog[0].close(); });
    $dialog.on('submit','form',function (event) {
        event.preventDefault(); event.stopPropagation();
        var units = Number(editControl('units').val()), rate = editControl('rate').val(), error = '';
        if (!editControl('type').val() || !editControl('item').val()) error = 'Select a type and an item.';
        else if (!(units >= 0.01)) error = 'Units must be at least 0.01.';
        else if (rate === '' || !(Number(rate) >= 0)) error = 'Enter a rate of 0 or more.';
        $dialog.find('.ga-edit-error').text(error);
        if (error) return;
        $.each(editFields,function (key,selector) {
            var $field = $editRow.find(selector), value = editControl(key).val();
            if ($field.val() !== value) $field.val(value).trigger('change');
        });
        $editRow.find('.ga-rate-display').trigger('blur');
        $dialog[0].close();
    });
    $editor.on('click','.ga-add-group',function () { addGroup(); });
    $editor.on('click','.ga-add-item',function () { addItem($(this).closest('.ga-invoice-group')); });
    $editor.on('click','.ga-item-remove',function () { $(this).closest('tr').remove(); recalculate(); });
    $editor.on('click','.ga-delete-groups',function () { $groups.find('.ga-selected-group:checked').closest('.ga-invoice-group').remove(); recalculate(); });
    $editor.on('change','.ga-plan-type',function(){var g=$(this).closest('.ga-invoice-group'),v=$(this).val();g.find('.ga-period').val(v==='periodic' ? 'monthly' : v);recalculate();});
    $editor.on('input change','.ga-rate-display',function(){var value=$(this).val();$(this).closest('.ga-item-row').find('.ga-rate').val(value==='' ? '' : Math.round(Number(value)*100)/100);});
    $editor.on('blur','.ga-rate-display',function(){if($(this).val()!=='')$(this).val(Number($(this).val()).toFixed(2));});
    $editor.on('input change','input,select',recalculate);
    $editor.closest('form').on('input change','[name=checkout]',recalculate);
    $editor.closest('form').on('change', '#con_unit', function () {
        var selected = this.value;
        var oldUnit = $(this).closest('form').find('[name=con_unit_hdn]').val();
        if (billerRequest) billerRequest.abort();
        data.billerChoice = false;
        data.unitChanged = !!selected && selected !== oldUnit;
        if (!data.unitChanged) {
            unitBiller = savedBiller;
            $.extend(data, savedBiller, {billerStatus: ''});
            recalculate();
            return;
        }
        data.billerStatus = 'Checking the destination unit’s biller…';
        recalculate();
        billerRequest = $.ajax({
            url: data.billerPreviewUrl, type: 'POST', dataType: 'json',
            data: {unit: selected, csrf: data.notesCsrf}
        }).done(function (profile) {
            unitBiller = profile;
            $.extend(data, profile, {billerStatus: ''});
            recalculate();
        }).fail(function (response, state) {
            if (state === 'abort') return;
            data.billerStatus = response.responseJSON && response.responseJSON.message
                ? response.responseJSON.message : 'Unable to preview the destination unit’s biller.';
            recalculate();
        });
    });
    $editor.closest('form').on('submit',function (event) {
        var invalid = false;
        $groups.find('.ga-invoice-group').each(function () { if (!$(this).find('.ga-item-row').length && $editor.find('[name=enable_auto_invoice]').prop('checked')) invalid = true; });
        if (invalid) { event.preventDefault(); alert('Each invoice must contain at least one line item.'); }
        recalculate();
    });
    (data.groups.length ? data.groups : [{}]).forEach(addGroup); recalculate();
})(jQuery);

<?php
require_once __DIR__.'/../invoice/exchange_rate_helpers.php';
require_once __DIR__.'/../invoice/invoice_vat_helpers.php';
require_once __DIR__.'/../invoice/biller_template_resolver.php';
// Keep legacy schedule headers readable; each header can now own several items.
function gateway_invoice_date($value, $label) {
    $value = trim((string)$value);
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        throw new InvalidArgumentException($label . ' must be a valid date.');
    }
    return $value;
}

// Calendar operations must not depend on the platform's Unix timestamp range.
function gateway_invoice_format_date($value,$format='d-m-Y') {
    $value=trim((string)$value);
    $date=DateTime::createFromFormat('!Y-m-d',$value);
    return $date && $date->format('Y-m-d')===$value ? $date->format($format) : '-----';
}
function gateway_invoice_is_future($value,$today=null) {
    $value=gateway_invoice_date($value,'Invoice date');
    $today=$today===null ? gateway_invoice_business_date() : gateway_invoice_date($today,'Today');
    return strcmp($value,$today)>0;
}

function gateway_sinking_fund_description($date,$period='quarterly') {
    $start=DateTime::createFromFormat('!Y-m-d',gateway_invoice_date($date,'Invoice date'));
    $months=array('monthly'=>1,'two_months'=>2,'quarterly'=>3,'trimester'=>4,'semester'=>6,'yearly'=>12);
    $count=isset($months[$period]) ? $months[$period] : 1;
    $end=clone $start;$end->modify('first day of this month')->modify('+'.($count-1).' months');
    $range=$count===1 ? $start->format('F Y') : ($start->format('Y')===$end->format('Y') ? $start->format('F').' to '.$end->format('F Y') : $start->format('F Y').' to '.$end->format('F Y'));
    return 'Sinking Fund & Service Charge ('.$range.')';
}
function gateway_sinking_fund_line($item,$date,$period) {
    if((int)$item['item']!==34 || $item['type']!=='Payment')return $item;
    if($period==='quarterly' && (float)$item['units']!==3.0){$total=round((float)$item['units']*(float)$item['rate'],2);$item['units']=3;$item['rate']=round($total/3,6);}
    $item['description']=gateway_sinking_fund_description($date,$period);
    return $item;
}

/* Line item statuses (2026-12-16). Add a value here to offer it in the editor; only 'Active' lines are billed. */
function gateway_invoice_item_statuses() { return array('Active', 'Inactive'); }
function gateway_invoice_item_is_active($item) { return !isset($item['status']) || $item['status'] === '' || $item['status'] === 'Active'; }
/* contract_invoice_items gained unit_id / item_status; keep working on databases that do not have them yet. */
function gateway_invoice_item_columns($link) {
    static $cols = null;
    if ($cols === null) {
        $cols = array();
        $r = mysql_query("SHOW COLUMNS FROM contract_invoice_items WHERE Field IN ('unit_id','item_status')", $link);
        while ($r && ($c = mysql_fetch_assoc($r))) $cols[$c['Field']] = true;
    }
    return $cols;
}

function gateway_prepare_invoice_groups(&$post) {
    if (empty($post['grouped_invoice_editor'])) { return array(); }
    $groups = array();
    $dates = isset($post['invoice_date']) && is_array($post['invoice_date']) ? $post['invoice_date'] : array();
    $post['invoice_date'] = $dates;
    foreach ($dates as $index => $date) {
        $candidateItems=isset($post['invoice_items'][$index]) && is_array($post['invoice_items'][$index]) ? $post['invoice_items'][$index] : array();
        $blank=true;
        foreach($candidateItems as $candidate){if(!empty($candidate['type']) || !empty($candidate['item']) || !empty($candidate['description']) || !empty($candidate['rate'])){$blank=false;break;}}
        if(empty($post['enable_auto_invoice']) && $blank){unset($post['invoice_date'][$index]);continue;}
        $period=isset($post['invoice_period'][$index]) ? (string)$post['invoice_period'][$index] : 'legacy';
        if($period!=='legacy' || isset($post['due_days'][$index])) {
            // Auto invoice Due Days: 7 to 15 days after the invoice date (2026-12-23).
            $dueDays=isset($post['due_days'][$index]) ? trim((string)$post['due_days'][$index]) : '7';
            if(!ctype_digit($dueDays) || $dueDays<7 || $dueDays>15)throw new InvalidArgumentException('Due Days must be between 7 and 15.');
            $post['invoice_due_date'][$index]=DateTime::createFromFormat('!Y-m-d',gateway_invoice_date($date,'Invoice date'))->modify('+'.(int)$dueDays.' days')->format('Y-m-d');
            if($period!=='legacy')foreach($candidateItems as $key=>$candidate) {$post['invoice_items'][$index][$key]['date']=$date;$post['invoice_items'][$index][$key]['due_date']=$post['invoice_due_date'][$index];}
        }
        $date = gateway_invoice_date($date, 'Invoice date');
        $due = gateway_invoice_date($post['invoice_due_date'][$index], 'Invoice due date');
        if ($due < $date) { throw new InvalidArgumentException('Invoice due date cannot precede invoice date.'); }
        $items = isset($post['invoice_items'][$index]) && is_array($post['invoice_items'][$index]) ? $post['invoice_items'][$index] : array();
        if (!$items) { throw new InvalidArgumentException('Each invoice must contain at least one item.'); }
        $total = 0; $firstActive = null;
        foreach ($items as $key => &$item) {
            $item['unit_id'] = isset($item['unit_id']) && ctype_digit((string)$item['unit_id']) ? (int)$item['unit_id'] : 0;
            $item['status'] = isset($item['status']) ? trim((string)$item['status']) : 'Active';
            if ($item['status'] === '') $item['status'] = 'Active';
            if (!in_array($item['status'], gateway_invoice_item_statuses(), true)) { throw new InvalidArgumentException('Choose a valid status for every line item.'); }
            if (!isset($item['type']) || !in_array($item['type'], array('Utility', 'Payment')) || empty($item['item']) || !ctype_digit((string)$item['item'])) {
                throw new InvalidArgumentException('Select a type and invoice item for every line.');
            }
            $item['date'] = gateway_invoice_date($item['date'], 'Item date');
            $item['due_date'] = gateway_invoice_date($item['due_date'], 'Item due date');
            if ($item['due_date'] < $item['date']) { throw new InvalidArgumentException('Item due date cannot precede item date.'); }
            if (!is_numeric($item['units']) || !is_numeric($item['rate']) || $item['units'] <= 0 || $item['rate'] < 0) {
                throw new InvalidArgumentException('Item units must be positive and rates cannot be negative.');
            }
            $item['units'] = round((float)$item['units'], 2);
            $item['rate'] = round((float)$item['rate'], 6);
            $item=gateway_sinking_fund_line($item,$date,$period);
            if($item['units']<=0){throw new InvalidArgumentException('Item units must be at least 0.01.');}
            $item['total'] = round($item['units'] * $item['rate'], 2);
            $item['description'] = isset($item['description']) ? (string)$item['description'] : '';
            if (gateway_invoice_item_is_active($item)) { $total += $item['total']; if ($firstActive === null) $firstActive = $item; }
        }
        unset($item);
        $items = array_values($items);
        if ($firstActive === null && !empty($post['enable_auto_invoice'])) { throw new InvalidArgumentException('Each invoice needs at least one Active line item.'); }
        $groups[$index] = $items;
        $first = $firstActive !== null ? $firstActive : $items[0];
        $post['item_date'][$index] = $first['date'];
        $post['item_type'][$index] = $first['type'];
        $post['invoice_item'][$index] = $first['item'];
        $post['notesforpayment'][$index] = $first['description'];
        $post['units'][$index] = $first['units'];
        $post['rate'][$index] = $first['rate'];
        $post['total'][$index] = round($total, 2);
        $post['yes_no'][$index] = !empty($post['enable_auto_invoice']) && isset($post['yes_no'][$index]) && $post['yes_no'][$index] === 'Yes' ? 'Yes' : 'No';
        $day = isset($post['invoice_day'][$index]) ? $post['invoice_day'][$index] : 30;
        if (!ctype_digit((string)$day) || $day < 1 || $day > (empty($post['recurring_frequency'][$index]) ? 365 : 31)) { throw new InvalidArgumentException('Invoice day must be between 1 and 31 for a recurring frequency.'); }
        $post['invoice_day'][$index] = (int)$day;
    }
    return $groups;
}

function gateway_invoice_group_items($row, $link) {
    $result = mysql_query('SELECT * FROM contract_invoice_items WHERE auto_invoice_id=' . (int)$row['auto_invoice_id'] . ' ORDER BY item_id', $link);
    $items = array();
    if ($result) { while ($item = mysql_fetch_assoc($result)) { $items[] = $item; } }
    foreach ($items as &$loaded) {
        $loaded['unit_id'] = isset($loaded['unit_id']) ? (int)$loaded['unit_id'] : 0;
        $loaded['status'] = isset($loaded['item_status']) && $loaded['item_status'] !== '' ? $loaded['item_status'] : 'Active';
    }
    unset($loaded);
    if (!$items) {
        $items[] = array('unit_id' => 0, 'status' => 'Active','item_date' => $row['item_date'] ? $row['item_date'] : $row['invoice_date'],
            'item_due_date' => $row['invoice_due_date'], 'item_type' => $row['item_type'],
            'item' => $row['item'], 'description' => $row['description'],
            'units' => $row['units'], 'rate' => $row['rate'], 'total' => $row['total']);
    }
    return $items;
}

function gateway_store_schedule_items($scheduleId, $items, $link) {
    $cols = gateway_invoice_item_columns($link);
    foreach ($items as $item) {
        $values = array((int)$scheduleId, $item['date'], $item['due_date'], $item['type'], $item['item'], $item['description'], $item['units'], $item['rate'], $item['total']);
        $names = 'auto_invoice_id,item_date,item_due_date,item_type,item,description,units,rate,total';
        if (isset($cols['unit_id'])) { $names .= ',unit_id'; $values[] = !empty($item['unit_id']) ? (int)$item['unit_id'] : 0; }
        if (isset($cols['item_status'])) { $names .= ',item_status'; $values[] = isset($item['status']) && $item['status'] !== '' ? $item['status'] : 'Active'; }
        $values = array_map(function ($value) use ($link) { return "'" . mysql_real_escape_string((string)$value, $link) . "'"; }, $values);
        if (!mysql_query('INSERT INTO contract_invoice_items (' . $names . ') VALUES (' . implode(',', $values) . ')', $link)) {
            throw new RuntimeException(mysql_error($link));
        }
    }
}

function gateway_store_generated_items($table, $invoiceId, $items, $link) {
    if (!in_array($table, array('invoice_details', 'cron_invoice_details'))) { throw new InvalidArgumentException('Invalid invoice table.'); }
    foreach ($items as $item) {
        if (!gateway_invoice_item_is_active($item)) continue; // Inactive line items stay on the schedule but are not billed
        $values = array((int)$invoiceId, $item['date'], $item['due_date'], $item['type'], $item['item'], $item['description'], $item['units'], $item['rate'], $item['total']);
        $values = array_map(function ($value) use ($link) { return "'" . mysql_real_escape_string((string)$value, $link) . "'"; }, $values);
        if (!mysql_query('INSERT INTO ' . $table . ' (invoice_id,invoice_item_date,invoice_item_due_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES (' . implode(',', $values) . ')', $link)) {
            throw new RuntimeException(mysql_error($link));
        }
    }
}

function gateway_invoice_db_failure($link) { throw new RuntimeException(mysql_error($link)); }

function gateway_consume_unissued_slot(&$issuedCount) { if($issuedCount>0){$issuedCount--;return false;} return true; }

// Anchor each occurrence to its original calendar day, including month ends.
function gateway_invoice_month_date($value, $months) {
    $value=gateway_invoice_date($value, 'Recurring invoice date');
    $base=DateTime::createFromFormat('!Y-m-d',$value);
    $day=(int)$base->format('d');
    $base->modify('first day of this month');
    $base->modify('+'.(int)$months.' months');
    $base->setDate((int)$base->format('Y'),(int)$base->format('m'),min($day,(int)$base->format('t')));
    return $base->format('Y-m-d');
}
function gateway_invoice_offset_date($value, $anchor, $occurrence) {
    $offset=DateTime::createFromFormat('!Y-m-d',$anchor)->diff(DateTime::createFromFormat('!Y-m-d',gateway_invoice_date($value,'Invoice item date')))->format('%r%a');
    $date=DateTime::createFromFormat('!Y-m-d',$occurrence);
    $date->modify(((int)$offset>=0 ? '+' : '').(int)$offset.' days');
    return $date->format('Y-m-d');
}
function gateway_invoice_source_only($post,$index) { return !empty($post['gateway_source_only'][$index]); }
function gateway_invoice_total($post,$index) {
    if(!empty($post['gateway_frequency_copy'][$index]))return 0;
    $subtotal=(float)$post['total'][$index];$percent=isset($post['gateway_tax_percent'][$index]) ? (float)$post['gateway_tax_percent'][$index] : 0;
    $totals=gateway_invoice_tax_totals($subtotal,$percent,!empty($post['gateway_vat_inclusive'][$index]));
    $count=isset($post['gateway_plan_total'][$index]) && $subtotal>0 ? $post['gateway_plan_total'][$index]/$subtotal : 1;
    return round($totals['invoice_net_total']*$count,2);
}
function gateway_store_frequency($id,$post,$index,$link) {
    gateway_store_plan($id,$post,$index,$link);
    $value=isset($post['recurring_frequency'][$index]) && $post['recurring_frequency'][$index]!=='' ? (int)$post['recurring_frequency'][$index] : 'NULL';
    if(!mysql_query('UPDATE contract_invoice SET recurring_frequency='.$value.',invoice_tax_id='.(isset($post['invoice_tax_id'][$index]) ? (int)$post['invoice_tax_id'][$index] : 'NULL').',auto_enabled='.(isset($post['grouped_invoice_editor']) ? (empty($post['enable_auto_invoice']) ? 0 : 1) : 'NULL').' WHERE auto_invoice_id='.(int)$id,$link)) gateway_invoice_db_failure($link);
}
function gateway_expand_invoice_months(&$post, &$groups, $end, $today=null) {
    unset($post['gateway_source_only'],$post['gateway_plan_total'],$post['gateway_frequency_copy']);
    $copies=array();
    $original=isset($post['invoice_date']) && is_array($post['invoice_date']) ? $post['invoice_date'] : array();
    if(!$original) return $copies;
    $end=gateway_invoice_date($end,'Contract end date');
    $today=$today===null ? gateway_invoice_business_date() : gateway_invoice_date($today,'Today');
    $next=max(array_map('intval',array_keys($original)))+1;
    $fields=array('invoice_date','invoice_due_date','item_date','item_type','invoice_item','notesforpayment','units','rate','total','yes_no','invoice_day','invoice_no','contract_id','invoice_tax_id','gateway_tax_percent','schedule_uid','invoice_period','due_days','start_weekday','start_month','custom_days','plan_active','gateway_existing_plan','gateway_biller_id','gateway_vat_inclusive','auto_invoice_notes','invoice_template');
    foreach($original as $index=>$date) {
        $frequency=isset($post['recurring_frequency'][$index]) ? trim((string)$post['recurring_frequency'][$index]) : '';
        if($frequency!=='' && (!ctype_digit($frequency) || $frequency<1 || $frequency>1200)) throw new InvalidArgumentException('Recurring Frequency must be between 1 and 1200 months.');
        if(isset($post['invoice_period'][$index]) && $post['invoice_period'][$index]!=='legacy') {
            $dates=gateway_plan_dates($post,$index);
            $post['gateway_source_only'][$index]=true;
            $post['gateway_plan_total'][$index]=count($dates)*(float)$post['total'][$index];
            if(!gateway_plan_enabled($post,$index))continue;
            foreach($dates as $occurrence) {
                foreach($fields as $field)if(isset($post[$field]) && is_array($post[$field]) && array_key_exists($index,$post[$field]))$post[$field][$next]=$post[$field][$index];
                $post['invoice_date'][$next]=$occurrence;
                foreach(array('invoice_due_date','item_date') as $field)if(isset($post[$field][$next]))$post[$field][$next]=gateway_invoice_offset_date($post[$field][$index],$date,$occurrence);
                $groups[$next]=$groups[$index];
                foreach($groups[$next] as &$item){$item['date']=gateway_invoice_offset_date($item['date'],$date,$occurrence);$item['due_date']=gateway_invoice_offset_date($item['due_date'],$date,$occurrence);if((int)$item['item']===34 && $item['type']==='Payment')$item['description']=gateway_sinking_fund_description($occurrence,$post['invoice_period'][$index]);}unset($item);
                $copies[$next]=true;$post['gateway_frequency_copy'][$next]=true;$next++;
            }
            continue;
        }
        if(!isset($post['yes_no'][$index]) || $post['yes_no'][$index]!=='Yes') continue;
        if($frequency!=='') {
            $day=isset($post['invoice_day'][$index]) ? $post['invoice_day'][$index] : '';
            if(!ctype_digit((string)$day) || $day<1 || $day>31) throw new InvalidArgumentException('Invoice Day must be between 1 and 31.');
            $limit=gateway_invoice_month_date($date,(int)$frequency);
            $post['gateway_source_only'][$index]=true;
            $post['gateway_plan_total'][$index]=0;
            for($month=0;$month<=(int)$frequency;$month++) {
                $base=DateTime::createFromFormat('!Y-m-d',gateway_invoice_month_date($date,$month));
                $base->setDate((int)$base->format('Y'),(int)$base->format('m'),min((int)$day,(int)$base->format('t')));
                $occurrence=$base->format('Y-m-d');
                if($occurrence<$date || $occurrence>$limit) continue;
                $post['gateway_plan_total'][$index]+=$post['total'][$index];
                if($occurrence<$today) continue;
                foreach($fields as $field) if(isset($post[$field]) && is_array($post[$field]) && array_key_exists($index,$post[$field])) $post[$field][$next]=$post[$field][$index];
                $post['invoice_date'][$next]=$occurrence;
                foreach(array('invoice_due_date','item_date') as $field) if(isset($post[$field][$next])) $post[$field][$next]=gateway_invoice_offset_date($post[$field][$index],$date,$occurrence);
                if(isset($groups[$index])) {
                    $groups[$next]=$groups[$index];
                    foreach($groups[$next] as &$item) { $item['date']=gateway_invoice_offset_date($item['date'],$date,$occurrence);$item['due_date']=gateway_invoice_offset_date($item['due_date'],$date,$occurrence);if((int)$item['item']===34 && $item['type']==='Payment')$item['description']=gateway_sinking_fund_description($occurrence,$post['invoice_period'][$index]); }
                    unset($item);
                }
                $copies[$next]=true;$post['gateway_frequency_copy'][$next]=true;$next++;
            }
            continue;
        }
        for($month=1;$month<=1200;$month++) {
            $occurrence=gateway_invoice_month_date($date,$month);
            if($occurrence >= $end) break;
            if($month===1200) throw new InvalidArgumentException('Monthly invoice period must be shorter than 100 years.');
            foreach($fields as $field) if(isset($post[$field]) && is_array($post[$field]) && array_key_exists($index,$post[$field])) $post[$field][$next]=$post[$field][$index];
            foreach(array('invoice_date','invoice_due_date','item_date') as $field) if(isset($post[$field][$next])) $post[$field][$next]=gateway_invoice_month_date($post[$field][$index],$month);
            if(isset($groups[$index])) {
                $groups[$next]=$groups[$index];
                foreach($groups[$next] as &$item) { $item['date']=gateway_invoice_month_date($item['date'],$month);$item['due_date']=gateway_invoice_month_date($item['due_date'],$month); }
                unset($item);
            }
            $copies[$next]=true;$next++;
        }
    }
    return $copies;
}
function gateway_consume_invoice_date(&$counts,$date) {
    if(!empty($counts[$date])) { $counts[$date]--;return false; }
    return true;
}

function gateway_validate_invoice_taxes(&$post,$link) {
    unset($post['gateway_tax_percent']);
    if(!isset($post['invoice_tax_id']))return;
    foreach($post['invoice_tax_id'] as $index=>$value){
        if(!is_scalar($value) || !ctype_digit((string)$value))throw new InvalidArgumentException('Choose Tax or Non-Tax for each invoice.');
        $post['gateway_tax_percent'][$index]=0;
        if((int)$value){$q=mysql_query('SELECT tax_rate FROM taxes WHERE id='.(int)$value,$link);$t=$q ? mysql_fetch_assoc($q) : false;if(!$t || $t['tax_rate']<0 || $t['tax_rate']>100)throw new InvalidArgumentException('Choose a valid master tax rate.');$post['gateway_tax_percent'][$index]=(float)$t['tax_rate'];}
    }
}
function gateway_apply_invoice_tax(&$data,$post,$index,$link,$unit = null) {
    if ($unit) {
        $data['invoice_complex'] = (int)$unit['building_id'];
        $data['invoice_sub_division'] = (int)$unit['building_floor_id'];
        $data['invoice_unit'] = (int)$unit['uid'];
        $data['invoice_owner'] = $unit['invoice_owner'];
    }
    if (isset($post['gateway_biller_id'][$index])) $data['invoice_developer'] = (int)$post['gateway_biller_id'][$index];
    $data['invoice_tax'] = 0;
    $data['invoice_tax_percentage'] = 0;
    if (!isset($post['invoice_tax_id'][$index])) return;
    $data['tax_id'] = (int)$post['invoice_tax_id'][$index];
    $data['invoice_vat'] = 'No';
    if ($data['tax_id']) {
        $query = mysql_query('SELECT tax_name,tax_rate FROM taxes WHERE id='.$data['tax_id'], $link);
        $tax = $query ? mysql_fetch_assoc($query) : false;
        if (!$tax) throw new InvalidArgumentException('The selected tax is no longer available.');
        $data['invoice_vat'] = $tax['tax_name'];
        $data['invoice_tax_percentage'] = (float)$tax['tax_rate'];
    }
    $totals = gateway_invoice_tax_totals($data['invoice_sub_total'], $data['invoice_tax_percentage'], !empty($post['gateway_vat_inclusive'][$index]));
    $data = array_replace($data, $totals);
    $data['balance_amount'] = $data['invoice_net_total'];
    // A non-tax biller template (PFM SCSF RTA) never carries VAT, even if a tax was picked by hand.
    if (!empty($data['invoice_developer'])
        && gateway_invoice_layout_is_non_tax(gateway_biller_with_invoice_template(
            gateway_saved_invoice_biller($data['invoice_developer'], 0, '', $link), gateway_plan_template($post, $index)))) {
        gateway_invoice_remove_vat($data);
    }
}

/* Invoice template chosen for one auto invoice; '' = the biller's default template. */
function gateway_plan_template($post, $index) {
    return isset($post['invoice_template'][$index]) && is_string($post['invoice_template'][$index]) ? $post['invoice_template'][$index] : '';
}
function gateway_plan_template_sql($post, $index, $link) {
    $template = gateway_plan_template($post, $index);
    return "invoice_template=".($template === '' ? 'NULL' : "'".mysql_real_escape_string($template, $link)."'");
}

function gateway_plan_enabled($post,$index) {
    return true;
}
function gateway_plan_dates($post,$index) {
    $period=$post['invoice_period'][$index];
    $start=gateway_invoice_date($post['invoice_date'][$index],'Start date');
    if($period==='standalone')return array($start);
    $intervals=array('daily'=>1,'weekly'=>7,'fortnightly'=>14,'semimonthly'=>15,'custom'=>0);
    $months=array('monthly'=>1,'two_months'=>2,'quarterly'=>3,'trimester'=>4,'semester'=>6,'yearly'=>12);
    if(!isset($intervals[$period]) && !isset($months[$period]))throw new InvalidArgumentException('Select a valid invoice period.');
    $count=isset($post['recurring_frequency'][$index]) ? (string)$post['recurring_frequency'][$index] : '';
    if(!ctype_digit($count) || $count<1 || $count>1200)throw new InvalidArgumentException('Recurring Frequency must be between 1 and 1200 invoices.');
    $base=DateTime::createFromFormat('!Y-m-d',$start);$dates=array();
    if(isset($months[$period])) {
        $day=isset($post['invoice_day'][$index]) ? (string)$post['invoice_day'][$index] : '';
        $month=isset($post['start_month'][$index]) ? (string)$post['start_month'][$index] : substr($start,0,7);
        if(!ctype_digit($day) || $day<1 || $day>28)throw new InvalidArgumentException('Monthly Invoice Day must be between 1 and 28.');
        gateway_invoice_date($month.'-01','Start month');
        $base=DateTime::createFromFormat('!Y-m-d',$month.'-'.sprintf('%02d',$day));
        if($base->format('Y-m-d')<$start)$base->modify('+'.$months[$period].' months');
        if($base->format('Y-m-d')<$start)throw new InvalidArgumentException('Start month must not precede the start date.');
        for($n=0;$n<(int)$count;$n++){$dates[]=$base->format('Y-m-d');$base->modify('+'.$months[$period].' months');}
    } else {
        $days=$intervals[$period];
        if($period==='custom'){$days=isset($post['custom_days'][$index]) ? (string)$post['custom_days'][$index] : '';if(!ctype_digit($days) || $days<1 || $days>3650)throw new InvalidArgumentException('Custom Days must be between 1 and 3650.');}
        if(in_array($period,array('weekly','fortnightly'),true)){
            $weekday=isset($post['start_weekday'][$index]) ? (string)$post['start_weekday'][$index] : '';
            if(!ctype_digit($weekday) || $weekday>6)throw new InvalidArgumentException('Select a start weekday.');
            $offset=((int)$weekday-(int)$base->format('w')+7)%7;$base->modify('+'.$offset.' days');
        }
        for($n=0;$n<(int)$count;$n++){$dates[]=$base->format('Y-m-d');$base->modify('+'.(int)$days.' days');}
    }
    return $dates;
}
function gateway_prepare_plan_ids(&$post,$contractId,$link) {
    unset($post['gateway_existing_plan']);$seen=array();
    foreach($post['invoice_date'] as $index=>$date) {
        $uid=isset($post['schedule_uid'][$index]) ? (string)$post['schedule_uid'][$index] : '';
        if($uid!=='') {
            if(!preg_match('/^[a-f0-9]{32}$/D',$uid) || isset($seen[$uid]))throw new InvalidArgumentException('Invalid or repeated Auto Invoice ID.');
            $q=mysql_query("SELECT auto_invoice_id FROM contract_invoice WHERE contract_id=".(int)$contractId." AND type=1 AND schedule_uid='".$uid."'",$link);
            if(!$q || !mysql_num_rows($q))throw new InvalidArgumentException('This Auto Invoice ID does not belong to the contract. Reload before saving.');
            $post['gateway_existing_plan'][$index]=true;
        } else {$uid=bin2hex(openssl_random_pseudo_bytes(16));}
        $post['schedule_uid'][$index]=$uid;$seen[$uid]=true;
        $period=isset($post['invoice_period'][$index]) ? (string)$post['invoice_period'][$index] : 'legacy';
        if($period!=='legacy'){
            gateway_plan_dates($post,$index);
            $post['yes_no'][$index]=$period==='standalone' ? 'No' : 'Yes';
        }
    }
}
function gateway_store_plan($id,$post,$index,$link) {
    if(empty($post['schedule_uid'][$index]))return;
    $fields=array('schedule_uid','invoice_period','due_days','start_weekday','start_month','custom_days','plan_active');$set=array();
    $set[]="invoice_notes='".mysql_real_escape_string(isset($post['auto_invoice_notes'][$index]) ? (string)$post['auto_invoice_notes'][$index] : '',$link)."'";
    foreach($fields as $field){$value=isset($post[$field][$index]) ? $post[$field][$index] : null;if($field==='plan_active')$value=gateway_plan_enabled($post,$index) ? 1 : 0;if($field==='invoice_period' && $value==='legacy')$value=null;$set[]='`'.$field.'`='.($value===null || $value==='' ? 'NULL' : "'".mysql_real_escape_string((string)$value,$link)."'");}
    if(gateway_invoice_template_supported($link,'contract_invoice'))$set[]=gateway_plan_template_sql($post,$index,$link);
    if(!mysql_query('UPDATE contract_invoice SET '.implode(',',$set).' WHERE auto_invoice_id='.(int)$id,$link))gateway_invoice_db_failure($link);
}
function gateway_plan_generated($table,$id,$post,$index,$link) {
    if(!in_array($table,array('invoice','cron_invoice'),true))return;
    $set=array("invoice_notes='".mysql_real_escape_string(isset($post['auto_invoice_notes'][$index]) ? (string)$post['auto_invoice_notes'][$index] : '',$link)."'");
    if(!empty($post['schedule_uid'][$index])){
        $set[]="invoice_schedule_uid='".mysql_real_escape_string($post['schedule_uid'][$index],$link)."'";
        // Auto invoice plans: due date = invoice date + the plan's Due Days (worked out in gateway_prepare_invoice_groups).
        // The DB due-date triggers keep this value for rows linked to a plan; other invoices stay at invoice date + 7.
        if(!empty($post['invoice_due_date'][$index]) && preg_match('/^\d{4}-\d{2}-\d{2}$/D',(string)$post['invoice_due_date'][$index]))
            $set[]="invoice_due_date='".mysql_real_escape_string($post['invoice_due_date'][$index],$link)."'";
    }
    if(gateway_invoice_template_supported($link,$table))$set[]=gateway_plan_template_sql($post,$index,$link);
    if(!mysql_query('UPDATE '.$table.' SET '.implode(',',$set).' WHERE invoice_id='.(int)$id,$link))gateway_invoice_db_failure($link);
    if($table==='invoice'){gateway_capture_invoice_rate($id,$link);gateway_auto_invoice_log($id,'Generated','Generated from contract auto invoice setup',$link);}
}
function gateway_plan_unissued($post,$index,$link,&$legacyCounts) {
    if(!empty($post['schedule_uid'][$index])){
        $q=mysql_query("SELECT invoice_id FROM invoice WHERE invoice_schedule_uid='".mysql_real_escape_string($post['schedule_uid'][$index],$link)."' AND invoice_date='".mysql_real_escape_string($post['invoice_date'][$index],$link)."' LIMIT 1",$link);
        if(!$q)gateway_invoice_db_failure($link);
        if(mysql_num_rows($q))return false;
        if(empty($post['gateway_existing_plan'][$index]))return true;
    }
    return gateway_consume_invoice_date($legacyCounts,$post['invoice_date'][$index]);
}
function gateway_contract_current_unit_id($contract_id, $entity_id, $link) {
    $result = mysql_query('SELECT unit FROM contract_unit_history WHERE contract_id='.(int)$contract_id
        .' AND unit>0 ORDER BY cuh_id DESC LIMIT 1', $link);
    if (!$result) gateway_invoice_db_failure($link);
    $latest = mysql_fetch_assoc($result);
    return $latest ? (int)$latest['unit'] : (int)$entity_id;
}

function gateway_contract_billing_unit($unit_id, $link, $scope = '1=1', $lock = false) {
    $result = mysql_query(
        'SELECT u.uid,u.unit_no,u.building_id,u.building_floor_id,u.availability_status,a.name AS invoice_owner
         FROM tbl_add_unit u
         JOIN tbl_add_building_info b ON b.bldid=u.building_id
         LEFT JOIN tbl_add_admin a ON a.aid=b.ownername
         WHERE u.uid='.(int)$unit_id.' AND ('.$scope.') LIMIT 1'.($lock ? ' FOR UPDATE' : ''), $link
    );
    if (!$result) gateway_invoice_db_failure($link);
    return mysql_fetch_assoc($result);
}

/* $allow_change: the user's role may replace a unit's assigned biller profile (Super Admin, or a role with
 * Edit permission on Biller Profiles). Otherwise an assigned biller stays locked, as before. */
function gateway_contract_unit_biller_state($unit_id, $type, $link, $choice = 0, $lock = false, $include_options = false, $allow_change = false) {
    $unit_id = (int)$unit_id;
    $sale = in_array(strtolower(trim($type)), array('sale','sales','deal','scon','owner'), true);
    $field = $sale ? 'owner_biller_profile_id' : 'tenant_biller_profile_id';
    $party = $sale ? 'Owner' : 'Tenant';
    $result = mysql_query("SELECT COALESCE(u.$field,0) AS assigned, b.ownername AS developer
        FROM tbl_add_unit u JOIN tbl_add_building_info b ON b.bldid=u.building_id
        WHERE u.uid=$unit_id".($lock ? ' FOR UPDATE' : ''), $link);
    if (!$result) gateway_invoice_db_failure($link);
    $unit = mysql_fetch_assoc($result);
    if (!$unit && $choice) throw new InvalidArgumentException('Choose a unit before assigning its biller profile.');
    $assigned = $unit ? (int)$unit['assigned'] : 0;
    $state = array('assigned'=>$assigned, 'biller'=>false, 'options'=>array());
    if (!$unit) return $state;
    $changing = $assigned && $choice && $choice !== $assigned;
    if ($changing && !$allow_change) {
        throw new InvalidArgumentException('The unit already has a biller profile. Reload the contract.');
    }
    $profile_id = $changing ? (int)$choice : ($assigned ?: (int)$choice);
    if ($profile_id) {
        $scope = $assigned && !$changing ? '' : ' AND developer_id='.(int)$unit['developer'];
        $result = mysql_query("SELECT * FROM biller_profiles WHERE biller_profile_id=$profile_id AND party_type='$party'$scope", $link);
        if (!$result) gateway_invoice_db_failure($link);
        $state['biller'] = mysql_fetch_assoc($result);
        if ((!$assigned || $changing) && !$state['biller']) throw new InvalidArgumentException('Choose a biller profile for this unit’s developer.');
        if ($lock && !$assigned) {
            mysql_query("UPDATE tbl_add_unit SET $field=$profile_id WHERE uid=$unit_id AND COALESCE($field,0)=0", $link)
                or gateway_invoice_db_failure($link);
        } elseif ($lock && $changing) {
            mysql_query("UPDATE tbl_add_unit SET $field=$profile_id WHERE uid=$unit_id AND $field=$assigned", $link)
                or gateway_invoice_db_failure($link);
            if (mysql_affected_rows($link) !== 1) throw new InvalidArgumentException('The unit biller profile changed. Reload the contract.');
        }
    }
    if ($include_options && (!$profile_id || $allow_change)) {
        $result = mysql_query("SELECT * FROM biller_profiles WHERE party_type='$party' AND developer_id="
            .(int)$unit['developer'].' ORDER BY company_name, biller_profile_id', $link);
        if (!$result) gateway_invoice_db_failure($link);
        while ($profile = mysql_fetch_assoc($result)) {
            $state['options'][] = array('id'=>(int)$profile['biller_profile_id'],
                'profile'=>gateway_contract_biller_tax_profile($profile, $link));
        }
    }
    return $state;
}

function gateway_contract_biller($contract_id, $link) {
    require_once __DIR__.'/../invoice/biller_template_resolver.php';
    $result = mysql_query('SELECT contract_type,contract_entity_id FROM tbl_contract WHERE contract_id='.(int)$contract_id.' LIMIT 1', $link);
    $contract = $result ? mysql_fetch_assoc($result) : false;
    if (!$contract) return false;
    $unit_id = gateway_contract_current_unit_id($contract_id, $contract['contract_entity_id'], $link);
    return gateway_contract_unit_biller_state($unit_id, $contract['contract_type'], $link)['biller'];
}

/* Name and tax of a biller for the Auto Invoice editor, plus the same for each invoice template it offers.
 * A template's value is '' for the biller's default, so those plans keep following the biller profile. */
function gateway_contract_biller_tax_profile($biller, $link) {
    $profile = gateway_contract_biller_tax($biller, $link);
    $default = gateway_biller_invoice_layout($biller);
    $profile['invoiceTemplates'] = array();
    foreach (gateway_biller_invoice_template_options($biller, $link) as $key => $name) {
        $tax = gateway_contract_biller_tax(gateway_biller_with_invoice_template($biller, $key), $link);
        $profile['invoiceTemplates'][] = array('value' => $key === $default ? '' : $key, 'key' => $key, 'name' => $name,
                'group' => gateway_invoice_template_group($key, $biller)) + $tax;
    }
    return $profile;
}

function gateway_contract_biller_tax($biller, $link) {
    $inclusive = gateway_biller_invoice_layout($biller) === 'pfm_ot_tax';
    $vat = $inclusive ? gateway_invoice_pfm_vat($biller, $link) : false;
    return array(
        'billerName' => $biller ? $biller['company_name'] : 'No unit biller assigned',
        'billerTax' => $inclusive ? ($vat ? (int)$vat['id'] : 0)
            : ($biller && !gateway_invoice_layout_is_non_tax($biller) ? (int)$biller['tax_id'] : 0),
        'vatInclusive' => $inclusive,
        'taxReady' => !$inclusive || (bool)$vat
    );
}

function gateway_plan_biller_tax(&$post,$contractId,$link,$destination = null,$contract_type = '',$selected_biller = null) {
    require_once __DIR__.'/../invoice/biller_template_resolver.php';
    unset($post['gateway_biller_id'], $post['gateway_vat_inclusive']);
    if (!isset($post['invoice_date']) || !is_array($post['invoice_date'])) return;
    $biller = $selected_biller !== null ? $selected_biller : ($destination
        ? gateway_contract_unit_biller_state($destination['uid'], $contract_type, $link)['biller']
        : gateway_contract_biller($contractId,$link));
    $template_ready = gateway_invoice_template_supported($link, 'contract_invoice')
        && gateway_invoice_template_supported($link, 'cron_invoice') && gateway_invoice_template_supported($link);
    foreach ($post['invoice_date'] as $index => $date) {
        $template = $template_ready ? gateway_plan_template($post, $index) : '';
        if ($template !== '' && gateway_biller_offered_invoice_template($biller, $template, $link) === '') {
            throw new InvalidArgumentException('Choose a valid invoice template for each auto invoice.');
        }
        if ($template !== '' && $template === gateway_biller_invoice_layout($biller)) $template = '';
        $post['invoice_template'][$index] = $template;
        $profile = gateway_contract_biller_tax(gateway_biller_with_invoice_template($biller, $template), $link);
        $inclusive = $profile['vatInclusive'];
        $is_legacy = !isset($post['invoice_period'][$index]) || $post['invoice_period'][$index] === 'legacy';
        if ($is_legacy && !$inclusive && !$destination && $selected_biller === null && $biller) {
            $post['gateway_biller_id'][$index] = (int)$biller['biller_profile_id'];
            continue;
        }
        $enabled = !isset($post['grouped_invoice_editor'])
            ? (isset($post['yes_no'][$index]) && $post['yes_no'][$index] === 'Yes')
            : !empty($post['enable_auto_invoice']) && gateway_plan_enabled($post,$index);
        if (!$biller && $enabled) {
            throw new InvalidArgumentException('Assign the unit Owner or Tenant Biller Profile before enabling this invoice.');
        }
        if (!$profile['taxReady']) throw new InvalidArgumentException('Configure the 10% VAT master tax for the unit biller.');
        $post['gateway_biller_id'][$index] = $biller ? (int)$biller['biller_profile_id'] : 0;
        $post['invoice_tax_id'][$index] = $profile['billerTax'];
        $post['gateway_vat_inclusive'][$index] = $inclusive;
    }
}

function gateway_move_contract_invoice_unit($contract_id, $source_unit, $destination, $scope, $dates, $link) {
    $contract_id = (int)$contract_id;
    $result = mysql_query('SELECT contract_booking_id,contract_entity_id FROM tbl_contract WHERE contract_id='
        .$contract_id.' FOR UPDATE', $link);
    $contract = $result ? mysql_fetch_assoc($result) : false;
    if (!$contract || gateway_contract_current_unit_id($contract_id,$contract['contract_entity_id'],$link) !== $source_unit) {
        throw new InvalidArgumentException('The contract unit changed. Reload the contract and try again.');
    }

    $new_unit = gateway_contract_billing_unit($destination['uid'], $link, $scope, true);
    if (!$new_unit || (int)$new_unit['availability_status'] !== 1) {
        throw new InvalidArgumentException('Select an available unit in this contract’s complex scope.');
    }
    $unit_id = (int)$new_unit['uid'];
    $building = (int)$new_unit['building_id'];
    $floor = (int)$new_unit['building_floor_id'];
    $booking = (int)$contract['contract_booking_id'];
    $from = mysql_real_escape_string($dates[0], $link);
    $to = mysql_real_escape_string($dates[1], $link);

    mysql_query("UPDATE tbl_contract SET contract_entity_id=$unit_id WHERE contract_id=$contract_id", $link) or gateway_invoice_db_failure($link);
    mysql_query("UPDATE contract_unit_history SET active_unit=2 WHERE contract_id=$contract_id AND active_unit=1", $link) or gateway_invoice_db_failure($link);
    mysql_query("INSERT INTO contract_unit_history (contract_id,complex,sub_division,unit,date_from,date_to,active_unit)
        VALUES ($contract_id,$building,$floor,$unit_id,'$from','$to',1)", $link) or gateway_invoice_db_failure($link);
    mysql_query("UPDATE tbl_checklist_history SET histor_building=$building,history_floor=$floor,history_unit=$unit_id
        WHERE checlist_his_id=$booking", $link) or gateway_invoice_db_failure($link);
    mysql_query("UPDATE tbl_add_unit SET availability_status=CASE WHEN uid=$unit_id THEN 2 ELSE 1 END
        WHERE uid IN ($unit_id,$source_unit)", $link) or gateway_invoice_db_failure($link);
    return $new_unit;
}

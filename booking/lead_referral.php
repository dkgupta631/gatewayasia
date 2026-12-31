<?php require_once __DIR__ . '/../php_compat.php';
// Referral identity is independent of the agent/employee assigned to a lead.
function gateway_referral_sources() {
    return array('agent' => array('tbl_add_agency', 'fid', 'floor_no', 'Agent'),
        'developer' => array('tbl_add_admin', 'aid', 'name', 'Developer'),
        'sales_person' => array('tbl_add_employee', 'eid', 'e_name', 'Sales Person'));
}
function gateway_referral_escape($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function gateway_referral_input($post, $link) {
    $type = isset($post['referred_by_type']) ? $post['referred_by_type'] : '';
    $rawId=isset($post['referred_by_id']) ? (string)$post['referred_by_id'] : '';
    if($rawId!=='' && !ctype_digit($rawId)) throw new InvalidArgumentException('Choose a valid referrer.');
    $id = (int)$rawId;
    if ($type === '' && !$id) { return array('', 0); }
    $sources = gateway_referral_sources();
    if (!isset($sources[$type]) || gw_num($id) < 1) { throw new InvalidArgumentException('Choose a referral type and a referrer.'); }
    $source = $sources[$type];
    $result = mysql_query('SELECT '.$source[1].' FROM '.$source[0].' WHERE '.$source[1].'='.$id, $link);
    if (!$result || !mysql_num_rows($result)) { throw new InvalidArgumentException('The selected referrer does not exist.'); }
    return array($type, $id);
}
function gateway_referral_label($row, $link) {
    $sources = gateway_referral_sources();
    $type = isset($row['referred_by_type']) ? $row['referred_by_type'] : '';
    $id = isset($row['referred_by_id']) ? (int)$row['referred_by_id'] : 0;
    if (!$id || !isset($sources[$type])) { return '—'; }
    $source = $sources[$type];
    $result = mysql_query('SELECT '.$source[2].' AS name FROM '.$source[0].' WHERE '.$source[1].'='.$id, $link);
    $referrer = $result ? mysql_fetch_assoc($result) : false;
    return $source[3].': '.($referrer ? $referrer['name'] : 'Unavailable (#'.$id.')');
}
function gateway_lead_contract_counts($leadId, $ownerId, $link) {
    static $cache=array();
    // Totals per type (rental/deal/hotel) plus active counts per type; 'active' is the sum of all types.
    $empty=array('rental'=>0,'deal'=>0,'hotel'=>0,'active'=>0,'active_rental'=>0,'active_deal'=>0,'active_hotel'=>0);
    $scope=function_exists('get_complex_query') ? get_complex_query('b') : '1=1';
    $cacheKey=(int)$ownerId.'|'.$scope;
    if(isset($cache[$cacheKey])) return isset($cache[$cacheKey][(int)$leadId]) ? $cache[$cacheKey][(int)$leadId] : $empty;
    $rootId="CASE WHEN lead.direct_lead=1 AND lead.lead_id>0 THEN lead.lead_id ELSE lead.call_checklist_id END";
    // One aggregate per page, rather than one expensive count for every lead.
    // Use the same effective unit/building as the contract listing, including moves.
    // "Active" matches contract_list.php?status=active, so each count equals the list it links to.
    $result=mysql_query("SELECT (".$rootId.") AS root_lead_id,t.contract_type,COUNT(DISTINCT t.contract_id) AS total,
        COUNT(DISTINCT CASE WHEN t.c_status=1 AND COALESCE(t.contract_extension,0)<>2
          AND (t.contract_check_out IS NULL OR t.contract_check_out='0000-00-00' OR t.contract_check_out>=CURDATE()) THEN t.contract_id END) AS active
        FROM tbl_contract t
        INNER JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id
        INNER JOIN tbl_call_checklist lead ON lead.call_checklist_id=h.checklist_forin_id
        LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=t.contract_id)
        LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(t.contract_entity_id,0),NULLIF(h.history_unit,0))
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id,NULLIF(cuh.complex,0),h.histor_building)
        WHERE lead.user_id=".(int)$ownerId." AND COALESCE(lead.is_delete,0)<>1
          AND t.contract_type IN ('rental','deal','hotel') AND (".$scope.") GROUP BY root_lead_id,t.contract_type",$link);
    if(!$result) throw new RuntimeException('Unable to count linked contracts: '.mysql_error($link));
    $cache[$cacheKey]=array();
    while($row=mysql_fetch_assoc($result)) {
        $root=(int)$row['root_lead_id'];$type=$row['contract_type'];
        if(!isset($cache[$cacheKey][$root])) $cache[$cacheKey][$root]=$empty;
        $cache[$cacheKey][$root][$type]=(int)$row['total'];
        $cache[$cacheKey][$root]['active_'.$type]=(int)$row['active'];
        $cache[$cacheKey][$root]['active']= gw_num($cache[$cacheKey][$root]['active']) + gw_num((int)$row['active']);
    }
    return isset($cache[$cacheKey][(int)$leadId]) ? $cache[$cacheKey][(int)$leadId] : $empty;
}
// A count cell that opens the matching filtered contract list (0 stays plain text).
function gateway_lead_count_link($count, $leadId, $type) {
    $count=(int)$count;
    if(gw_num($count)<1) return '<span class="gw-count gw-count-zero">0</span>';
    $url=WEB_URL.'contract/contract_list.php?type='.urlencode($type).'&lead_id='.(int)$leadId.'&status=active';
    return '<a class="gw-count" href="'.gateway_referral_escape($url).'" title="View active '.gateway_referral_escape($type==='deal' ? 'deals' : ($type==='rental' ? 'rentals' : 'hotel stays')).'">'.$count.'</a>';
}
// "Referred By" links to the lead list filtered to everyone with the same referrer.
function gateway_referral_link($row, $link) {
    $label=gateway_referral_label($row,$link);
    $sources=gateway_referral_sources();
    $type=isset($row['referred_by_type']) ? $row['referred_by_type'] : '';
    $id=isset($row['referred_by_id']) ? (int)$row['referred_by_id'] : 0;
    if(!$id || !isset($sources[$type])) return gateway_referral_escape($label);
    $url=WEB_URL.'booking/checklist.php?ref_type='.urlencode($type).'&ref_id='.$id;
    return '<a class="gw-ref-link" href="'.gateway_referral_escape($url).'" title="Show all leads referred by this '.gateway_referral_escape(strtolower($sources[$type][3])).'">'.gateway_referral_escape($label).'</a>';
}

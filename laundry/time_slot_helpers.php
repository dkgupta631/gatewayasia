<?php require_once __DIR__ . '/../php_compat.php';
function gateway_laundry_catalog($link) {
    $slots=array();$q=mysql_query('SELECT slot_id,slot_name,start_time,end_time,is_active FROM laundry_time_slots ORDER BY start_time,end_time,slot_id',$link);
    if(!$q)throw new RuntimeException('Laundry time slots are not installed.');
    while($s=mysql_fetch_assoc($q))$slots[(int)$s['slot_id']]=$s;
    return $slots;
}
function gateway_laundry_validate($post,$link) {
    if(empty($post['laundry_schedule_editor']))return null;
    if(!isset($post['laundry_status']) || (int)$post['laundry_status']!==1)return array();
    $catalog=gateway_laundry_catalog($link);$allowed=array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
    $days=isset($post['laundry_days']) && is_array($post['laundry_days']) ? gw_array_intersect($allowed,$post['laundry_days']) : array();
    $raw=isset($post['laundry_slots']) && is_array($post['laundry_slots']) ? $post['laundry_slots'] : array();$out=array();
    foreach($raw as $day=>$ids){
        if(!gw_in_array($day,$days,true))continue;
        if(!is_array($ids))throw new InvalidArgumentException('Choose valid laundry time slots.');
        foreach(gw_array_unique($ids) as $id){if(!ctype_digit((string)$id) || !isset($catalog[(int)$id]) || !(int)$catalog[(int)$id]['is_active'])throw new InvalidArgumentException('A selected laundry time slot is inactive or unavailable.');$out[$day][]=(int)$id;}
    }
    return $out;
}
function gateway_laundry_summary($saved,$link) {
    $saved=json_decode((string)$saved,true);if(!is_array($saved) || !$saved)return 'No time slots selected';
    $catalog=gateway_laundry_catalog($link);$parts=array();
    foreach($saved as $day=>$ids){$labels=array();foreach((array)$ids as $id){if(isset($catalog[(int)$id])){$s=$catalog[(int)$id];$labels[]=$s['slot_name'].' ('.gw_substr($s['start_time'],0,5).'–'.gw_substr($s['end_time'],0,5).')';}}if($labels)$parts[]=$day.': '.gw_implode(', ',$labels);}
    return gw_implode('; ',$parts);
}
function gateway_laundry_render($saved,$days,$link) {
    $saved=json_decode((string)$saved,true);if(!is_array($saved))$saved=array();$catalog=gateway_laundry_catalog($link);
    $esc=function($s){return gw_htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');};
    echo '<input type="hidden" name="laundry_schedule_editor" value="1"><div class="col-xs-12 contract-service-days" data-service="laundry_status"><h4>Laundry Time Slots</h4><p>Choose one or more time slots for each selected laundry day. <a href="'.WEB_URL.'laundry/laundry_service_type_list.php#laundry-time-slots" target="_blank" rel="noopener">Manage time slots</a></p>';
    foreach(array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') as $day){
        echo '<label class="laundry-slot-day" data-day="'.$day.'" style="display:'.(gw_in_array($day,$days,true) ? 'inline-block' : 'none').';margin:8px;vertical-align:top;">'.$day.'<select multiple name="laundry_slots['.$day.'][]" aria-label="'.$day.' laundry time slots" style="display:block;min-width:220px;height:100px;"'.(gw_in_array($day,$days,true) ? '' : ' disabled').'>';
        foreach($catalog as $id=>$s){if(!(int)$s['is_active'])continue;echo '<option value="'.$id.'"'.(!empty($saved[$day]) && gw_in_array($id,$saved[$day]) ? ' selected' : '').'>'.$esc($s['slot_name'].' '.gw_substr($s['start_time'],0,5).'–'.gw_substr($s['end_time'],0,5)).'</option>';}
        echo '</select></label>';
    }
    if(!$catalog)echo '<p>No time slots configured. Use Manage time slots to add them.</p>';
    echo '</div>'; ?>
    <script>
    jQuery(function($){
        function refreshLaundrySlots(){var on=$('[name="laundry_status"]').val()==='1';$('.laundry-slot-day').each(function(){var box=$(this),day=box.attr('data-day'),selected=on && $('[name="laundry_days[]"][value="'+day+'"]').prop('checked');box.toggle(!!selected).find('select').prop('disabled',!selected);});}
        $(document).on('change','[name="laundry_status"],[name="laundry_days[]"]',refreshLaundrySlots);refreshLaundrySlots();
    });
    </script>
    <?php
}

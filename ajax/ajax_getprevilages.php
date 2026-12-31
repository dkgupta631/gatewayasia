<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	
	$html='';
	if(isset($_POST['type']) && $_POST['type']=='getprevilages'){
        if(isset($_POST['ust']) && $_POST['ust']){
    		$mods = mysql_query("SELECT * FROM modules order by module_id ASC ",$link);
            
            $i = 1;
          	while($modules = mysql_fetch_array($mods)) {
				$checked_list = '';
                $checked_add = '';
                $checked_edit = '';
                $checked_view = '';
                $checked_delete = '';
                $checked_status = '';

                $val_list = 2;
                $val_add = 2;
                $val_edit = 2;
                $val_view = 2;
                $val_delete = 2;
                $val_status = 2;

                $result_prevs = mysql_query("SELECT * from privileges where user_type='".(int)$_POST['ust']."' AND module =".$modules['module_id'],$link);
    			if($row_prevs = mysql_fetch_array($result_prevs)){ 
                    if(gw_num($row_prevs['list']) == 1) {
                        $checked_list = 'Checked';
                        $val_list = 1;
                    }

                    if(gw_num($row_prevs['add']) == 1) {
                        $checked_add = 'Checked';
                        $val_add = 1;
                    }

                    if(gw_num($row_prevs['edit']) == 1) {
                        $checked_edit = 'Checked';
                        $val_edit = 1;
                    }

                    if(gw_num($row_prevs['view']) == 1) {
                        $checked_view = 'Checked';
                        $val_view = 1;
                    }

                    if(gw_num($row_prevs['delete']) == 1) {
                        $checked_delete = 'Checked';
                        $val_delete = 1;
                    }

                    if(gw_num($row_prevs['status']) == 1) {
                        $checked_status = 'Checked';
                        $val_status = 1;
                    }
    			}

                $html.='<tr>
                    <td>'.$i.'</td>
                    <td>
                        <input type="hidden" name="mid[]" value="'.$modules['module_id'].'"  autocomplete="off">
                        <input type="checkbox" name="rowcheck[]" class="rowcheck" id="rowcheck_'.$modules['module_id'].'" autocomplete="off"/>
                    </td>
                    <td>'.$modules['module_name'].'</td>
                    <td>
                        <input type="checkbox"  class="listcheck" id="listcheck_'.$modules['module_id'].'" '.$checked_list.' value="'.$val_list.'" autocomplete="off"/>
                        <input type="hidden" name="h_listcheck[]" class="h_listcheck" id="hlistcheck_'.$modules['module_id'].'" value="'.$val_list.'" autocomplete="off"/>
                    </td>
                    <td>
                        <input type="checkbox"  class="addcheck" id="addcheck_'.$modules['module_id'].'" '.$checked_add.' value="'.$val_add.'" autocomplete="off"/>
                        <input type="hidden" name="h_addcheck[]" class="h_addcheck" id="addcheck_'.$modules['module_id'].'" value="'.$val_add.'" autocomplete="off"/>
                    </td>
                    <td>
                        <input type="checkbox"  class="editcheck" id="editcheck_'.$modules['module_id'].'" '.$checked_edit.' value="'.$val_edit.'" autocomplete="off"/>
                        <input type="hidden" name="h_editcheck[]" class="h_editcheck" id="h_editcheck_'.$modules['module_id'].'" value="'.$val_edit.'" autocomplete="off"/>
                     </td>
                    <td>
                        <input type="checkbox"  class="viewcheck" id="viewcheck_'.$modules['module_id'].'" '.$checked_view.' value="'.$val_view.'" autocomplete="off"/>
                        <input type="hidden" name="h_viewcheck[]" class="h_viewcheck" id="h_viewcheck_'.$modules['module_id'].'" value="'.$val_view.'" autocomplete="off"/>
                    </td>
                    <td>
                        <input type="checkbox"  class="deletecheck" id="deletecheck_'.$modules['module_id'].'" '.$checked_delete.' value="'.$val_delete.'" autocomplete="off"/>
                        <input type="hidden" name="h_deletecheck[]" class="h_deletecheck" id="h_deletecheck_'.$modules['module_id'].'" value="'.$val_delete.'" autocomplete="off"/>
                    </td>
                    <td>
                        <input type="checkbox"  class="statuscheck" id="statuscheck_'.$modules['module_id'].'" '.$checked_status.' value="'.$val_status.'" autocomplete="off"/>
                        <input type="hidden" name="h_statuscheck[]" class="h_statuscheck" id="h_statuscheck_'.$modules['module_id'].'" value="'.$val_status.'" autocomplete="off"/>
                    </td>
                </tr>';

                $i = gw_num($i)+1;
    		}
    	}
    }

	echo $html;die();			
?>

<?php require_once __DIR__ . '/../php_compat.php';
  session_start();
  include("../config.php");
  
  $html='<option value="">Select User</option>';
  if($_POST['type']=='getuser' && $_POST['ust']){
        if(gw_num($_POST['ust']) == 1) {
          $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name FROM tbl_add_admin",$link);
        } else if(gw_num($_POST['ust']) == 2) {
          $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name FROM tbl_add_owner",$link);
        } else if(gw_num($_POST['ust']) == 3) {
          $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name FROM tbl_add_employee",$link);
        } else if(gw_num($_POST['ust']) == 4) {
          $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name FROM tbl_add_rent",$link);
        } else {
          $qry = mysql_query("SELECT *,staff.staff_id as u_id,staff.s_name as u_name FROM staff WHERE staff.role_id=".$_POST['ust'],$link);
        }
    
        
        while($res = mysql_fetch_array($qry)) {
      if(isset($_POST['role']) && gw_eq($_POST['role'] , $res['u_id'])) {
                $html.= '<option selected value="'.$res['u_id'].'">'.$res['u_name'].'</option>';
            } else {
                $html.= '<option value="'.$res['u_id'].'">'.$res['u_name'].'</option>';
            }
    }
  }

  echo $html;     
?>

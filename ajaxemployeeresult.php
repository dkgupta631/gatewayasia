<?php require_once __DIR__ . '/php_compat.php'; 
include('config.php');
session_start();

//$price = $_POST['priceid'];
$employee = $_POST['employeefilter'];

$availdate=$_POST['dtaeemployeefilter'];
$employeetype=$_POST['designationfilter'];
$wherecond ='';
$htmltosend='';
 if($availdate!=null){
  $datearray=gw_explode('/',$availdate);
  $availnewdate = $datearray[2].'/'.$datearray[1].'/'.$datearray[0];
 }

if($employee!=''){
  $wherecond= " AND tbl_add_employee.eid='".$employee."'";
}

if($employeetype!=''){
  $wherefordesignation = " AND tbl_add_member_type.position_type='".$employeetype."'";
}else{
  $wherefordesignation='';
}

    $getemployee = mysql_query("SELECT tbl_add_employee.*,tbl_add_member_type.* FROM tbl_add_employee LEFT JOIN tbl_add_member_type ON tbl_add_member_type.member_id=tbl_add_employee.e_designation WHERE tbl_add_employee.eid IS NOT NULL".$wherecond.$wherefordesignation);
while($employeearr=mysql_fetch_object($getemployee)){ ?>

         <div class="col-lg-4 col-xs-6 empeachcontainclass">
              <div class="leftrightblkcontnremp">
                <div class=leftempblk>
                  <div class="empimgcls">
                    <img src="<?php echo WEB_URL.'img/upload/'.$employeearr->image; ?>">
                  </div>
                  <div class="btnempreviewbtn">
                    <a class="revietargetlinkemp" href="<?php echo WEB_URL.'employee/add_employee_target.php?id='.$employeearr->eid ?>">Over view</a>
                  </div>
                </div>

                <div class="rightempblk">
                    <div class="textrightempblk">
                      <?php echo $employeearr->e_name; ?>
                    </div>
                    <div class="textrightempblk">
                      <?php echo $employeearr->member_type; ?>
                    </div>
                    <div class="textrightempblk">
                      <?php echo $employeearr->e_email; ?>
                    </div>
                    <div class="textrightempblk">
                      <?php echo $employeearr->e_contact; ?>
                    </div>
                </div>
              </div>
              <div class="bottomcontainerblkemp">

                <table class="newclassforemptarget">
                  <tbody>
                    <tr>
                    <th>
                      Lead Type
                    </th>
                    <th>
                      Target
                    </th>
                    <th>
                      Achieved
                    </th>
                  </tr>
                 <?php  

                  $employeetarget = mysql_query("SELECT sum(tbl_employee_target.target) AS sumss,tbl_employee_target.*,tbl_lead_type.* FROM tbl_employee_target LEFT JOIN tbl_lead_type ON tbl_lead_type.lead_type_id=tbl_employee_target.empleadtype WHERE tbl_employee_target.employee_id = '$employeearr->eid' GROUP BY tbl_employee_target.empleadtype");
while($employeetargetarr=mysql_fetch_object($employeetarget)){ 
  
    $countachieved =  mysql_query("SELECT COUNT(tbl_lead_history.history_lead_id) AS achived FROM tbl_lead_history WHERE tbl_lead_history.history_type = '$employeetargetarr->empleadtype' AND tbl_lead_history.employee_id IN('$employeearr->eid')");
    
    $employeeachived=mysql_fetch_object($countachieved);
  ?>
                    <tr>
                      <td>
                        <?php echo $employeetargetarr->lead_name; ?>
                      </td>
                      <td>
                        <?php echo $employeetargetarr->sumss; ?>
                      </td>
                      <td>
                        <?php echo $employeeachived->achived; ?>
                      </td>
                    </tr>
                  <?php } ?>
                  </tbody>
                </table>
            </div>
      </div>
    
<?php

}
     // $sendhtml= $htmltosend;
      
      //echo $sendhtml;

  


//Unit Ends


?>
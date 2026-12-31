<?php require_once __DIR__ . '/php_compat.php'; 
include('config.php');
session_start();

$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "tbl_add_building_info.bldid=0";
    }
}

$empresult = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e inner join tbl_add_member_type mt on mt.member_id = e.e_designation where e.eid= '" . $_POST['employeeid'] . "'",$link);
  $emprow = mysql_fetch_array($empresult);
?>

<!-- Content Header (Page header) -->
<style>


/* Style the tab */
.tab {
    overflow: hidden;
    border: 1px solid #ccc;
    background-color: #5d6170;
}

/* Style the buttons inside the tab */
.tab button { 
    float: left;
    border: none;
    background: #ccc;
    outline: none;
    cursor: pointer;
    padding: 1px 16px;
    transition: 0.3s;
    font-size: 16px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
    background-color: #1c1f22;
}

/* Style the tab content */
.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-top: none;
}
</style>
 <div class="box box-info">
      <div class="box-header">
      </div>
      
   
    
        <div class="box-body" style="background: white;">
          <div class="form-group">
            <label>
              Employee Name :
            </label>
            <label>
              <?php echo $emprow['e_name']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Employee Designation :
            </label>
            <label>
               <?php echo $emprow['member_type']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Employee Contact No :
            </label> 
            <label>
              <?php echo $emprow['e_contact']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Date of Joining :
            </label>
            <label>
              <?php echo $emprow['e_date']; ?>
            </label>
          </div>
          
          <div class="form-group">
            <label>
               Email :
            </label>
            <label>
              <?php echo $emprow['e_email']; ?>
            </label>
          </div>
          
          
         

          </div>
                  
                
                <!-- /.box-body -->
              </div>
              <div class="box box-info">
      <div class="box-header">
      </div>
      
   
    
        <div class="box-body" style="background: white;">
         Employee Target Overview
 <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              
              <th>Lead Type</th>
              <th>Target</th>
              <th>Achieved</th>
              <th>Status</th>
              <th>Remarks</th>
              <th>Notification</th>
              
            </tr>
          </thead>
          <tbody>
 <?php
if($_POST['fromdate']=="" && $_POST['todate']=="" && $_POST['employeeid']!="0")
            {
              
              $search="where et.employee_id='".$_POST['employeeid']."'  group by et.empleadtype";
            }
        else if($_POST['fromdate']!="" && $_POST['todate']!="" && $_POST['employeeid']!="0")
            {

              $search="WHERE NOT (et.fromdate < '".$_POST['fromdate']."' OR et.todate > '".$_POST['todate']."') and et.employee_id='".$_POST['employeeid']."' group by et.empleadtype";
            }
      
      else if($_POST['fromdate']!="" || $_POST['todate']!="")
            {

               if($_POST['fromdate']!="")
              {
                $date=$_POST['fromdate'];
              }
              else
              {
                 $date=$_POST['todate'];
              }
              $search="WHERE NOT (et.fromdate > '".$_POST['fromdate']."') and et.employee_id='".$_POST['employeeid']."' group by et.empleadtype";
            }
            else
            {
 $search="where et.employee_id='".$_POST['employeeid']."'  group by et.empleadtype";
            } 
 // $result = mysql_query("SELECT a.*,b.* FROM tbl_leads a INNER JOIN tbl_add_employee b ON b.eid = a.lead_employee $search");
           // $sel="SELECT *,sum(et.target) as leadtarget FROM tbl_employee_target et inner join tbl_lead_type lt on lt.lead_type_id=et.empleadtype $search";
 //print_r($sel);
        $result = mysql_query("SELECT *,sum(et.target) as leadtarget FROM tbl_employee_target et inner join tbl_lead_type lt on lt.lead_type_id=et.empleadtype $search",$link);
       
        while($row = mysql_fetch_array($result)){

     

 $emplid=$_POST['employeeid'];
 $empleadtype=$row['empleadtype'];

 $sqlx = mysql_query("SELECT count(history_id) as achieved,employee_id FROM tbl_lead_history WHERE FIND_IN_SET('".$emplid."',employee_id) and history_type='".$empleadtype."'",$link);

//print_r($sqlx);
$leadachived = mysql_fetch_array($sqlx);
 $achived=$leadachived['achieved'];

          ?>
            <tr>
              <td><?php echo $row['lead_name']; ?></td>
              <td><?php echo $row['leadtarget']; ?></td>
               <?php if(gw_rel($achived, '>=', $row['leadtarget'])){
                      $salecolor="greenlargenew";
                    }else{
                      $salecolor="redlargenew";
                    }
              ?>
              <td class="<?php echo $salecolor; ?>" ><?php echo $achived; ?></td>
              
              
              <td> 
                <select id="targetstatus" name="targetstatus">
          <option value="0">-- Select --</option>
          <option value="bad">Bad</option>
          <option value="good">Good</option>
          <option value="very_good">Very Good</option>
          <option value="excellent">Excellent</option>
        </select>
        </td>
              <td>
               <textarea name="targetoverview"></textarea>
              </td>
              <td>
                 <a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="Lead History">Send Notification</a>
           
              </td>
            </tr>
            <?php  }//mysql_close($link); ?>
          </tbody>
        </table>
          </div>
                  
                
                <!-- /.box-body -->
              </div>
              <!-- <div class="box box-info">
<div class="col-md-12" style="background: white;">

 <h4 style="font-weight:600;">Target Overview:</h4></br>
 
 
 

        //if($_POST['employeeid']=="0" && $_POST['fromdate']=="" && $_POST['todate']=="")
            {
            //  $searchleed="ORDER BY a.lead_id DESC";
            }
           // else if($_POST['fromdate']=="" && $_POST['todate']=="" && $_POST['employeeid']!="0")
            {
              
            ///  $searchleed="where a.lead_employee='".$_POST['employeeid']."'  ORDER BY a.lead_id DESC";
            }
        //else if($_POST['fromdate']!="" && $_POST['todate']!="" && $_POST['employeeid']!="0")
            {

            //  $searchleed="where a.lead_employee='".$_POST['employeeid']."' and a.lead_created_date between '".$_POST['fromdate']."' and '".$_POST['todate']."' ORDER BY a.lead_id DESC";
            }
       // else if($_POST['fromdate']!="" && $_POST['todate']!="" && $_POST['employeeid']=="0")
            {
           //   $searchleed="where a.lead_created_date between '".$_POST['fromdate']."' and '".$_POST['todate']."'   ORDER BY a.lead_id DESC";
            }
    //  else if($_POST['fromdate']!="" || $_POST['todate']!="")
            {
         //     if($_POST['fromdate']!="")
              {
            //    $date=$_POST['fromdate'];
            //  }
            //  else
              {
            //     $date=$_POST['todate'];
              }
           //  $searchleed="where a.lead_employee='".$_POST['employeeid']."' and a.lead_created_date='".$date."' ORDER BY a.lead_id DESC";
            }
         //   else
            {
//$searchleed="where a.lead_employee='".$_POST['employeeid']."'  ORDER BY a.lead_id DESC";
            } 

       //$allemployeeleedcount = mysql_query("SELECT COUNT(a.lead_id) AS countleed, COUNT(CASE WHEN a.lead_status = 'open' THEN 1 ELSE NULL END) AS countopen, COUNT(CASE WHEN a.lead_status = 'booked'  THEN 1 ELSE NULL END) AS countbooked, COUNT(CASE WHEN a.lead_status = 'expired' THEN 1 ELSE NULL END) AS countcancel  FROM tbl_leads a $searchleed");
     // $allleedcount=mysql_fetch_object($allemployeeleedcount);

     // if($_POST['employeeid']!="0")
      {
//$searchleedhis="where a.lead_employee='".$_POST['employeeid']."'  ORDER BY a.lead_id DESC";
//$overallcond = "where a.employee_id='".$_POST['employeeid']."'  ORDER BY a.history_id DESC";
      }
    //  else
      {
 // $overallcond="";

 // $searchleedhis="where ORDER BY a.lead_id DESC";
      }
    //  $leadhis = mysql_query("SELECT COUNT(a.history_id) AS countleedhistory FROM tbl_lead_history a $overallcond");
      //echo "SELECT COUNT(a.history_id) AS countleedhistory FROM tbl_lead_history a $overallcond";
     // $emplead=mysql_fetch_array($leadhis);

   // print_r(json_decode("[{29,30},{},{}]"));
       // $empid=$_GET['id'];
        //$result = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e inner join tbl_add_member_type mt where mt.member_id = e.e_designation and e.eid=$empid",$link);
        //while($row = mysql_fetch_array($result)){
         
        // echo  '<table width="593" class="table table-striped tablcss ">
   
  
    <thead>
      <tr>
        <td width="152"><b>Total Lead  </b></td>
        <td width="141">'.$allleedcount->countleed.'</td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Open Lead </b></td>
        <td width="148">'.$allleedcount->countopen.'</td>
      </tr>
      <tr>
        <td><b>Booked Lead  </b></td>
        <td>'.$allleedcount->countbooked.'</td>
        <td>&nbsp;</td>
        <td><b>Cancelled  </b></td>
        <td>'.$allleedcount->countcancel.'</td>
      </tr>
       <tr>
        <td><b>Overall Lead Processed </b></td>
        <td>'.$emplead['countleedhistory'].'</td>
        <td>&nbsp;</td>
        <td><b>Employee Target</b></td>
        <td></td>
      </tr>
      
    </thead></table>';


//}


                
      </div>
    </div>-->
      <div class="col-md-12" >
        <br>
      </div>


<div class="col-md-12" style="background: white;">
  <br>
<div class="tab">
  <button class="tablinks" onclick="openCity(event, 'Lead')" id="defaultOpen">Lead</button>
  <button class="tablinks" onclick="openCity(event, 'Processlead')">Lead Activity</button>
  
</div>
<div id="Lead" class="tabcontent">
  <table class="table laedlisttable table-bordered ">
          <thead>
            <tr>
              <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
           
              <th>Lead Id</th>
              <th>Name</th>
              <th>Contact No</th>
             <!-- <th>Date</th>-->
              <th>Email</th>
              
              <th><?php echo 'source';?></th>
              
              <th>Employee</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
    if($_POST['fromdate']=="" && $_POST['todate']=="" && $_POST['employeeid']!="0")
            {
              
              $search="where a.lead_employee='".$_POST['employeeid']."'  ORDER BY a.lead_id DESC";
            }
        else if($_POST['fromdate']!="" && $_POST['todate']!="" && $_POST['employeeid']!="0")
            {

              $search="where a.lead_employee='".$_POST['employeeid']."' and a.lead_created_date between '".$_POST['fromdate']."' and '".$_POST['todate']."' ORDER BY a.lead_id DESC";
            }
        else if($_POST['fromdate']!="" && $_POST['todate']!="" && $_POST['employeeid']=="0")
            {
              $search="where a.lead_created_date between '".$_POST['fromdate']."' and '".$_POST['todate']."'   ORDER BY a.lead_id DESC";
            }
      else if($_POST['fromdate']!="" || $_POST['todate']!="")
            {

               if($_POST['fromdate']!="")
              {
                $date=$_POST['fromdate'];
              }
              else
              {
                 $date=$_POST['todate'];
              }
              $search="where a.lead_employee='".$_POST['employeeid']."' and a.lead_created_date='".$date."' ORDER BY a.lead_id DESC";
            }
            else
            {
$search="where a.lead_employee='".$_POST['employeeid']."'  ORDER BY a.lead_id DESC";
            } 
           
        $result = mysql_query("SELECT a.*,b.*,c.* FROM tbl_leads a INNER JOIN tbl_add_employee b
ON b.eid = a.lead_employee INNER JOIN tbl_lead_source c on c.lead_source_id=a.lead_source $search");
        
        while($row = mysql_fetch_array($result)){
          // $image = WEB_URL . 'img/no_image.jpg'; 
          // if(file_exists(ROOT_PATH . '/img/upload/' . $row['building_image']) && $row['building_image'] != ''){
          //  $image = WEB_URL . 'img/upload/' . $row['building_image'];
          // }
          if($row['lead_block_status']=='complex'){
            $table = 'tbl_add_building_info';
            $itemnamecolumn = 'name';
            $idcolumn = 'bldid';
            $itemurl='building/viewbuilding.php?id=';
            $blokandowner = mysql_query("SELECT tbl_add_building_info.*,tbl_add_building_info.name AS name, tbl_add_building_info.building_image AS image FROM tbl_add_building_info WHERE bldid='".$row['lead_block_id']."' and $_g_cmplx_qry");
          }elseif($row['lead_block_status']=='floor'){
            $table = 'tbl_building_floor';
             $idcolumn = 'building_floor_id';
             $itemurl='building/viewbuilding_floor.php?id=';
             $blokandowner = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.floor_no AS name, tbl_building_floor.floor_image AS image FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE building_floor_id='".$row['lead_block_id']."'");
          }elseif($row['lead_block_status']=='unit'){
            $table = 'tbl_add_unit';
            $idcolumn = 'uid';
            $itemurl='unit/viewunit.php?id=';
            $blokandowner = mysql_query("SELECT tbl_add_unit.*, tbl_add_unit.unit_no AS name, tbl_add_unit.unit_image AS image FROM tbl_add_unit WHERE uid='".$row['lead_block_id']."'");
          }
          //$renter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$row['renter_id']."'");
          //$renterdetail = mysql_fetch_array($renter);
          //$blockdetail = mysql_fetch_array($blokandowner);
          
        ?>
            <tr>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>
              <td><?php //if($row['lead_hot_flag']=='1'){echo '<span class="badge badge-pill badge-danger">Hot</span>';} ?></td>
              --><td>
                <?php echo $row['lead_ref_no']; ?>
               </td>
        
        <td class="pointernew" data-toggle="modal" data-target="#<?php echo $row['booking_id']; ?>"><?php echo $row['lead_name']; ?></td>
              <td>
                <?php echo $row['lead_mobile']; ?>
               </td>
             <!-- <td  ><?php $newdateec=gw_explode("-",$row['lead_created_date']);  $newdate=$newdateec[2].'/'.$newdateec[1].'/'.$newdateec[0];echo $newdate; ?></td>-->

              <td><?php echo $row['lead_alter_email']; ?></td>

              
              <td><?php echo $row['lead_source_name']; ?></td>
              
              <td onclick="$('#nurse_view_10').modal('show');"><?php echo $row['e_name']; ?></td>
              <td><?php if($row['lead_status']=='open'){ ?>
                  <select name="leadstatuschange" data-leadid="<?php echo $row['lead_id']; ?>">
                    <option value="">
                      Open
                    </option>
                    <option value="book">
                      Book
                    </option>
                    <option value="cancel">
                      Cancel
                    </option>
                  </select>
              <?php }elseif($row['lead_status']=='expired'){
                echo '<span class="label label-danger">Cancelled</span>';
              }elseif($row['lead_status']=='booked'){
                echo '<span class="label label-success">Tenanted</span>';
              }  ?>
              </td>
              <td>

                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>booking/viewleadhistory.php?id=<?php echo $row['lead_id']; ?>" data-original-title="Lead History">Leed History</a>
                
              </td>  
              
            </tr>
            <?php } //mysql_close($link); ?>
          </tbody>
          <tfoot>

        </tfoot>
        </table>
</div>

<div id="Processlead" class="tabcontent">
   <table class="table laedlisttable table-bordered ">
          <thead>
            <tr>
              
              <th>Date</th>
              <th>Lead Type</th>
              <th>Remarks</th>
              <!--<th>Employee</th>-->
              <th>Assignes Entities</th>
             
              
            </tr>
          </thead>
          <tbody>
    <?php
 //$emplid=$_POST['employeeid'];
 //$empleadtype=$row['empleadtype'];

 //$sqlx = mysql_query("SELECT count(history_id) as achieved,employee_id FROM tbl_lead_history WHERE FIND_IN_SET('".$emplid."',employee_id) and history_type='".$empleadtype."'",$link);

 $resulthis = mysql_query("SELECT a.*,lt.* FROM tbl_lead_history a inner join tbl_lead_type lt on lt.lead_type_id=a.history_type  WHERE FIND_IN_SET('".$_POST['employeeid']."',a.employee_id)");

       while($rowhis = mysql_fetch_array($resulthis)){
          
        
        ?>
            <tr>
              <td><?php echo $rowhis['history_date']; ?></td>
              <td><?php echo $rowhis['lead_name']; ?></td>
              <td><?php echo $rowhis['history_remark']; ?></td>
             <!-- <td><?php //echo $rowhis['e_name']; ?></td>-->
              <td></td>
             
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
        </table>
</div>





        </div>
        <script type="text/javascript">
              var tablelead=$('.laedlisttable').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
        </script>
        <script>
function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();
</script>
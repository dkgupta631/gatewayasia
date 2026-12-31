<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['view']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

$ridd = $_GET['id'];
error_reporting(0); ?>








<?php
        $booking = mysql_query("SELECT tbl_call_checklist.*,tbl_add_agency.*,tbl_add_employee.* FROM tbl_call_checklist LEFT JOIN tbl_add_agency ON tbl_add_agency.fid=tbl_call_checklist.agency LEFT JOIN tbl_add_employee ON tbl_add_employee.eid=tbl_call_checklist.employee WHERE tbl_call_checklist.call_checklist_id ='".$_GET['id']."' ORDER BY tbl_call_checklist.call_checklist_id DESC");

        $rowmainlead = mysql_fetch_array($booking); 
        $bokookingstatustype= $rowmainlead['lead_status'];  
        $exemployee= $rowmainlead['lead_employee'];   
  ?>

 <section class="content-header">
  <h1> Lead Details
                                <span class="onclickgotourl" data-url="<?php echo WEB_URL.'booking/add_checklist.php?id='.$rowmainlead['call_checklist_id']; ?>">
                              <i class="fa fa-pencil" aria-hidden="true"></i>
                            </span></h1>
                            
    <div class="buttoncontainerforviewleeddet">
                                              
                                              
                                                      <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL; ?>booking/viewsingleleadhtml.php?id=<?php echo $_GET['id']; ?>" data-original-title="Call Plan">View All Details</a>
                                               
                                              
                                                      <button type="button" class="toggleaddcallplanbutton">
                                                          Add Call Plan
                                                      </button>
                                                
                                                
                                                      <button class="toggleaddleadplanbutton" type="button">
                                                        Add Lead Plan
                                                    </button>
                                                    <?php if($rowmainlead['checklist_status']=='suspended'){ ?>
                                                      <button id="leadsuspendbutton" class="btn btn-success" type="button" data-statusval="active">
                                                        Activate
                                                    </button>
                                                   <?php }elseif($rowmainlead['checklist_status']=='active'){ ?>

                                                    <button id="leadsuspendbutton" class="btn btn-danger" type="button" data-statusval="suspended">
                                                        Suspend
                                                    </button>

                                               <?php     }


                                                    ?>
                                                    
                                                

    </div> 
                            
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Lead Details</li>
  </ol>
  
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i>
    </a> 
</div>
</section>




<section class="content">


    
        <div style="row">
            <div class="">


              <div class="box box-info">
                    
                    
                       
                   
                    
                        <div class="">

                                    <div class="box-body leadbox">






                        


                                  <div class="form-group">
                                        <label>
                                          Name :
                                        </label>
                                        <label style="font-size: 16px;font-weight: bold;color: #000;">
                                          <?php echo $rowmainlead['checklist_salutation'].' '.$rowmainlead['checklist_name']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Status :
                                        </label>
                                        <label>
                                          <?php 
                                            if($rowmainlead['checklist_status']=='active'){
                                              echo '<span class="label label-success">Active</span>';
                                            }elseif($rowmainlead['checklist_status']=='suspended'){
                                              echo '<span class="label label-danger">suspended</span>';
                                            }else{
                                              echo '<span class="label label-danger">'.$rowmainlead['checklist_status'].'</span>';
                                            }

                                           ?>
                                        </label>
                                      </div>
                                      <div class="form-group" >
                                        <label>
                                          Address :
                                        </label>
                                        <label >
                                          <?php echo $rowmainlead['address']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Contact Number :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklist_contact_no']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Alternate contact No :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklist_alter_mobile']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Email :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklist__email']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Agent :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['floor_no']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                         Assigned employee :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['e_name']; ?>
                                        </label>
                                      </div>


                                    
                                  

                                      </div>
                                              
                                            
                                      



                                        

                                            <!--- Add call plan for main lead start--->

                                              <div class="toggleaddcallplandiv" style="display: none;">
                                                  




                                                   
                                                    <div class="box-body">
                                                      <div class="divforleaddethead">Add Call Plan</div>
                                                    <form class="submitcallplancommon" onSubmit="return validateMe();" id="callplanformaillead<?php echo $rowmainlead['call_checklist_id']; ?>" action="" method="post" enctype="multipart/form-data"> 
                                                      <input type="hidden" name="flag_for_identifycallplan" value="mainlead">
                                                        <input type="hidden" name="txtcallplanid" value="<?php echo $rowmainlead['call_checklist_id']; ?>">
                                                          <input type="hidden" name="leadhisid" id="leadhisid" value="">
                                                        <div class="form-group"> 
                                                            <label for="txtFBuilding"><span style="color:red;">*</span>Call Plan Type :</label>
                                                              <select name="historytypes" class="form-control">
                                                                
                                                                  <option value="">
                                                                             -- Choose Lead type --
                                                                            </option>
                                                                         <?php
                                                   $leadtype = mysql_query("SELECT tbl_call_plan_type.* FROM tbl_call_plan_type ORDER BY tbl_call_plan_type.type_id DESC"); 

                                                                          while($lead = mysql_fetch_array($leadtype)){ ?>
                                                      <option value="<?php echo $lead['type_id']; ?>" <?php if(gw_eq($lead['type_id'],$row['call_plan_type'])){echo "selected=selected";} ?>>
                                                                              <?php echo $lead['type_name']; ?>
                                                                            </option>
                                                                          <?php } ?>


                                                              </select>
                                                          </div>
                                                           
                                                       <div class="form-group">
                                                            <label for="txtFBuilding"><span style="color:red;">*</span>Date :</label>
                                                              <input class="form-control" type="text" id= "historydatecallpln" name="historydate" value=<?php echo $row['call_plan_date'];  ?>>
                                                          
                                                         </div> 
                                                     
                                                      
                                                       
                                                      
                                                         <div class="form-group">
                                                            <label for="txtFBuilding"><span style="color:red;">*</span>Time :</label>
                                                             <input class="historytime" value="<?php echo $row['call_plan_time'];  ?>" name="historytime" type="text" class="time form-control" />
                                                             
                                                          
                                                         </div> 
                                                        
                                                         
                                                          <div class="form-group">
                                                            <label for="txtFBuilding"><span style="color:red;">*</span>Remarks :</label>
                                                              <input class="form-control leadtrhet" type="text" name="remarkhistory" value=<?php echo $row['call_plan_description'];  ?>>
                                                          </div>

                                                           <div class="form-group">
                                                            <label for="txtFBuilding"><span style="color:red;">*</span>Status:</label>
                                                              <select name="historystatus" class="form-control">
                                                                  <option <?php if('active'==$row['call_plan_status']){echo "selected=selected";} ?> value="active">
                                                                      Active
                                                                  </option>
                                                                  <option <?php if('inactive'==$row['call_plan_status']){echo "selected=selected";} ?> value="inactive">
                                                                      Inactive
                                                                  </option>
                                                              </select>
                                                          </div>
                                                          <div class="form-group buttonrightclass">
                                                            <input type="submit" name="submitaddhistory" class="btn btn-primary ouis ppp" value="Add"/>
                                                          </div>

                                                        </form>


                                                      </div>






                                                       <div class="callplancontainer">
                                                            <div class="callplanhed">
                                                              Call Plans
                                                               
                                                            </div>
                                                              
                                                        <?php 

                                                            $callplan = mysql_query("SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id='".$rowmainlead['call_checklist_id']."' AND tbl_call_plan.call_plan_flag_choose='mainlead'"); 
                                                              print_r($_rows);
                                                               while($callplans = mysql_fetch_array($callplan)){


                                                           ?>
                                                           <div class="eachdivcontcoll">
                                                            <div class="columnsforcalllpalan">
                                                              <span class="onclickgotourl" data-url="<?php echo WEB_URL; ?>callplan/callplan.php?id=<?php echo $callplans['call_plan_id']; ?>">
                                                                <i class="fa fa-pencil" aria-hidden="true"></i>
                                                              </span>
                                                                <?php echo $callplans['call_plan_date']; ?>
                                                            </div>

                                                            <div class="columnsforcalllpalan">
                                                                <?php echo $callplans['type_name']; ?>
                                                            </div>

                                                            <div class="columnsforcalllpalan">
                                                                <?php echo $callplans['call_plan_time']; ?>
                                                            </div>

                                                            <div class="columnsforcalllpalan">
                                                                <?php echo $callplans['call_plan_description']; ?>
                                                            </div>

                                                            <div class="columnsforcalllpalan">
                                                                <?php echo $callplans['call_plan_status']; ?>

                                                            </div>
                                                          </div>

                                                          <?php } ?>
                                                          
                                                        </div>




                                                  </div>
                                                
                                              



                                      <!---Add call plan for main lead ends--->     




                                      <!---start Deal Plan add--->


                    
                    
                        
                            
                        
                    
                    
                        <div class="toggleaddleadplandiv" style="display: none;">


                         <div class="box-body">  
                          <div class="divforleaddethead">Add Lead Plan</div>
                          <form onSubmit="return validateMe();" id="checklisthistoryformsubmit" action="" method="post" enctype="multipart/form-data"> 
                            <input type="hidden" name="txtleadid" value="<?php echo $_GET['id']; ?>">

                            <div class="form-group">
                                <label for="txtchecklistname"><span style="color:red;">*</span>Name :</label>
                                  <input class="form-control" type="text" name="txtchecklistname" value="">
                              
                             </div> 

                             <div class="form-group">
                                <label for="txtchecklisthistory_company"><span style="color:red;"></span>Company :</label>
                                  <input class="form-control" type="text" name="txtchecklisthistory_company" value="">
                              
                             </div> 
                          
                            <div class="form-group"> 
                                <label for="txtFBuilding"><span style="color:red;">*</span>Type :</label>
                                  <select class="form-control" name="historytypes">
                                    
                                      <option value="">
                                                 -- Choose Type --
                                                </option>
                                      <option value="rental" <?php if($row['history_type']=='rental'){echo 'selected';} ?>>
                                          Rental
                                      </option>
                                      <option value="deal" <?php if($row['history_type']=='deal'){echo 'selected';} ?>>
                                          Deal
                                      </option>
                                  </select>
                              </div>
                               
                           <div class="form-group">
                                <label for="txtFBuilding"><span style="color:red;">*</span>Date :</label>
                                  <input id="historydate5" class="form-control" type="text" name="historydate" value=<?php echo $row['history_date'];  ?>>
                              
                             </div> 
                         
                          
                           
                        
                             
                            <div class="form-group">
                                  <label for="ddlbuilding">Complex :</label>
                                  <select name="complex" id="complex" class="form-control">
                                  <!-- <select onchange="getUnitReport(this.value)" name="complex" id="complex" class="form-control"> -->
                                    <option value="">--Select--</option>
                                    <?php 
                                  $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                                while($row_cpomplex = mysql_fetch_array($result_complex)){?>
                                    <option <?php if(gw_eq($row['histor_building'] , $row_cpomplex['bldid'])){echo 'selected';}?> value="<?php echo $row_cpomplex['bldid'];?>"><?php echo $row_cpomplex['name'];?></option>
                                    <?php } ?>
                                  </select>
                                </div>
                             
                             
                             <div class="form-group">
                                  <label for="ddlFloorNo">Subdivision :</label>
                                  <select class="form-control" name="ddlFloorNo" id="ddlFloorNo" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php 
                                    if($row['histor_building']!=''){
                                  $result_floor = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$row['histor_building']."'  order by tbl_building_floor.building_floor_id ASC",$link);
                                while($row_floor = mysql_fetch_array($result_floor)){?>
                                    <option <?php if(gw_eq($floor_id , $row_floor['building_floor_id'])){echo 'selected';}?> value="<?php echo $row_floor['building_floor_id'];?>"><?php echo $row_floor['floor_no'];?></option>
                                    <?php } } ?>
                                  </select>
                                </div>
                                
                                
                                
                                <div class="form-group">
                                  <label for="ddlUnitNo">Unit :</label>
                                  <select name="ddlUnitNo" id="ddlUnitNo" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php 
                                    if($row['history_unit']!=''){
                                  $result_unit = mysql_query("SELECT * FROM tbl_add_unit WHERE uid='".$unit_id."' order by uid ASC",$link);
                                while($row_unit = mysql_fetch_array($result_unit)){?>
                                    <option <?php if(gw_eq($row['history_unit'] , $row_unit['uid'])){echo 'selected';}?> value="<?php echo $row_unit['uid'];?>"><?php echo $row_unit['unit_no'];?></option>
                                    <?php } } ?>
                                  </select>
                                </div>
                                
                                <div class="form-group"> 
                                <label for="txtFBuilding"><span style="color:red;">*</span>Status :</label>
                                  <select name="historystatus" class="form-control">
                                    
                                     
                                      <option value="active" <?php if($row['history_status']=='active'){echo 'selected';} ?>>
                                          Active
                                      </option>
                                      <option value="close" <?php if($row['history_status']=='close'){echo 'selected';} ?>>
                                          Close
                                      </option>
                                      
                                      <option value="suspended" <?php if($row['history_status']=='suspended'){echo 'selected';} ?>>
                                          Suspended
                                      </option>

                                      <option value="confirmed" <?php if($row['history_status']=='confirmed'){echo 'selected';} ?>>
                                          Confirmed
                                      </option>

                                       <option value="dropped" <?php if($row['history_status']=='dropped'){echo 'selected';} ?>>
                                          Dropped
                                      </option>
                                  </select>
                              </div>
                                
                             
                             

                              <div class="form-group">
                                <label for="txtFBuilding">Remarks :</label>
                                  <input class="leadtrhet form-control" type="text" name="remarkhistory" value=<?php echo $row['history_remark'];  ?>>
                              </div>

                       
                               <!----Stage starts-->
                      
                                   <input type="hidden" name="leadhisid" id="leadhisid" value="">
                                   <input type="submit" name="submitaddhistory" class="btn btn-primary ouis ppp" value="Add"/>

                        
                      </form>

                    </div>


                        </div>
                        
                         

<!---End deal plan add -------->  








                                      



                        </div>
                      
                    </div>

<!---ENd Deal Detail-->








                


            </div>
        </div>
   


</section>



<section class="content">
<!-- Full Width boxes (Stat box) -->
<h3 class="box-title">Lead Plan History</h3>
<div class="row">
  <div class="col-xs-12">
    
    
    
    <div class="box box-info">

      <div class="box-header">
        
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table leadhistorystable table-bordered table-striped dt-responsive">
          <thead>
            <tr>

              <th>Lead Id</th>

              <th>Lead Plan Name</th>
              <th>Type</th>
              <th>Date</th>
               <th>Unit</th>
              <th>Remark</th>
             
              <th>Status</th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php

      

        $result = mysql_query("SELECT tbl_checklist_history.*,tbl_add_unit.unit_no FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid WHERE tbl_checklist_history.checklist_forin_id='".$_GET['id']."'",$link);

       
        while($row = mysql_fetch_array($result)){
           
        
        ?>
            <tr>
              <td><?php echo $row['checklist_lead_id']; ?></td>
              <td><?php echo $row['checklisthistory_name']; ?></td>
              <td><?php echo $row['history_type']; ?></td>
              <td><?php echo $row['history_date']; ?></td>
              <td><?php echo $row['unit_no']; ?></td>
              <td><?php echo $row['history_remark']; ?></td>
               <td><?php echo $row['history_status']; ?></td>
              <td>

                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>callplan/callplan_seperated.php?id=<?php echo $row['checlist_his_id']; ?>&type=lead_history" data-original-title="Call Plan">Call Plan</a>

                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>booking/editstage.php?historyid=<?php echo $row['checlist_his_id']; ?>" data-original-title="Stage History">Stage History</a>

               <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>booking/checklisthistory.php?id=<?php echo $_GET['id']; ?>&leadid=<?php echo $row['checlist_his_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteEmployee(<?php echo $row['call_plan_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
              
                
                </td>
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->


      

  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
</section>









<style>
#modalforstatuschange .modal-dialog {
    width: 50%;
}
  #accordion .panel{
    border: none;
    border-radius: 5px;
    box-shadow: none;
    margin-bottom: 5px;
}
#accordion .panel-heading{
    padding: 0;
    border: none;
    border-radius: 5px 5px 0 0;
}
#accordion .panel-title a{
    display: block;
    padding: 20px 30px;
    background: #fff;
    font-size: 17px;
    font-weight: bold;
    color: #000;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: 1px solid #817777;
    border-radius: 5px 5px 0 0;
    position: relative;
}
#accordion .panel-title a.collapsed{
    border-color: #e0e0e0;
    border-radius: 5px;
}
#accordion .panel-title a:before,
#accordion .panel-title a.collapsed:before,
#accordion .panel-title a:after,
#accordion .panel-title a.collapsed:after{
    content: "\f103";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    width: 30px;
    height: 30px;
    line-height: 30px;
    border-radius: 5px;
    background: #ea526f;
    font-size: 20px;
    color: #fff;
    text-align: center;
    position: absolute;
    top: 15px;
    right: 30px;
    opacity: 1;
    transform: scale(1);
    transition: all 0.3s ease 0s;
}
#accordion .panel-title a:after,
#accordion .panel-title a.collapsed:after{
    content: "\f101";
    background: transparent;
    color: #000;
    opacity: 0;
    transform: scale(0);
}
#accordion .panel-title a.collapsed:before{
    opacity: 0;
    transform: scale(0);
}
#accordion .panel-title a.collapsed:after{
    opacity: 1;
    transform: scale(1);
}
#accordion .panel-body {
    padding: 8px 30px;
    background: #fff;
    border-top: none;
    font-size: 15px;
    color: #4d4d4d;
    line-height: 25px;
    letter-spacing: 0px;
    border-radius: 0 0 5px 5px;
    border-left: 1px solid #817777;

border-bottom: 1px solid #817777;

border-right: 1px solid #817777;
}

.columnsforcalllpalan {
    display: inline-block;
    width: 19%;
    
}

.callplanhed {
    background-color: #d77d26;
    color: #fff;
    font-weight: bold;
    padding: 1px 15px;
    height: 34px;
}
.eachdivcontcoll {
 background-color: #f6f7f9;
margin: 4px 0px;
padding: 5px 15px;
}
.content {
    min-height: 100px;
    /*padding: 0px 16px;*/
    }
.divforleaddethead {

    background-color: #d77d26;
    margin-top: 41px;
    color: #fff;
    padding: 6px 15px;
    margin-bottom: 18px;
    font-weight: bold;

}

</style>

<script>
      $(function() {
        $('.historytime').timepicker();
      });
      </script>
      <script>

  $(document).ready(function(){

        $('#historydate5').val('<?= gw_date('Y-m-d') ?>');
        $('body').on('change', '.changeselectforstage', function(){

             var stagevalue=$(this).val();
             var objectforform=$(this).parent().parent();
             $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
                    
                    data: {stagevalue : stagevalue},
                    success: function(data){
                      
                      
                      objectforform.find('.stagefieldappear').html(data);
                     
                    },
                   
                      });

        });

        $('body').on('change', '#complex', function(){
          var buildid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
          
          data: {buildid : buildid},
          success: function(data){
            $('#ddlFloorNo').html(data);
           
          },
         
        });
        });


        $('body').on('click', '#leadsuspendbutton', function(){
          $(this).attr('disabled','');
          var statustochange=$(this).attr('data-statusval');
          
          //exit();
          var leadid = '<?php echo $_GET['id']; ?>';
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/suspendlead.php"; ?>',
          
          data: {leadid : leadid, statustochange:statustochange},
          success: function(data){
            location.reload();
           
          },
         
        });
        });


         $('body').on('change', '#ddlFloorNo', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid},
          success: function(data){
            $('#ddlUnitNo').html(data);
           
          },
         
        });
        });




         var tablelead=$('.leadhistorystable').DataTable( {
            dom: 'Bfrtip',
            buttons: [
              'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true,
            
        } );
      $('body').on('click', '.toggleaddleadplanbutton', function(){
      
          
          $('.toggleaddleadplandiv').toggle('slow');
          $('.toggleaddcallplandiv').hide();
      });

      $('body').on('click', '.toggleaddcallplanbutton', function(){
      
          
          $('.toggleaddcallplandiv').toggle('slow');
          $('.toggleaddleadplandiv').hide();
        });



      });

</script>

<?php include('../footer.php'); ?>










<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_employee_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  $sqlx= "DELETE FROM `tbl_call_plan` WHERE call_plan_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_employee_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_employee_successfully'];
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Call Plan</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Call Plan</li>
    
  </ol>
  <div class="topbackplusadd"> <!--<a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>employee/addemployee.php" data-original-title="<?php echo $_data['add_new_employee_breadcam'];?>"><i class="fa fa-plus"></i></a>--> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_employee_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i><?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['employee_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table leadcallplantable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Type</th>
              <th>Date</th>
              <th>Time</th>
              <th>Remark</th>
              <th>Status</th>
              <th style="display: none;">Call Plan Category</th>
              <th style="display: none;">Lead id</th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php


        $getalldealplanid = mysql_query("SELECT tbl_checklist_history.* FROM tbl_checklist_history WHERE tbl_checklist_history.checklist_forin_id='".$_GET['lid']."'",$link);
        $dealplanids=array();
        $dealstageids=array();
        $dealplannames=array();
        $stagenames=array();

        while($rowdealplan = mysql_fetch_array($getalldealplanid)){
          $dealplanids[]=$rowdealplan['checlist_his_id'];
          $dealplannames[]=$rowdealplan['checklisthistory_name'];
          $getallstagehistory = mysql_query("SELECT checklist_history_stage_details.*,tbl_main_category_lead_history.* FROM checklist_history_stage_details LEFT JOIN tbl_main_category_lead_history ON tbl_main_category_lead_history.his_cat_id=checklist_history_stage_details.main_stage_id WHERE checklist_history_stage_details.lead_history_ids='".$rowdealplan['checlist_his_id']."'",$link);
             while($rowdealplan1 = mysql_fetch_array($getallstagehistory)){
                $dealstageids[]=$rowdealplan1['stage_detail_id'];
                $stagenames[]=$rowdealplan1['his_cat_code'].'-'.$rowdealplan1['his_cat_name'];


        }
      }
          $callplanidswithcomma=gw_implode(',', $dealplanids); 
          $stageidswithcomma = gw_implode(',', $dealstageids);
          if(gw_count($dealplanids)>0){
            $leadhistoryquery=" UNION SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id IN (".$callplanidswithcomma.") AND tbl_call_plan.call_plan_flag_choose='lead_history'";
          }else{
            $leadhistoryquery='';
          }

          if(gw_count($dealstageids)>0){
            $leadstagehistoryquery=" UNION SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id IN (".$stageidswithcomma.") AND tbl_call_plan.call_plan_flag_choose='stage'";
          }else{
              $leadstagehistoryquery='';
            }

        $result = mysql_query("SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id='".$_GET['lid']."' AND tbl_call_plan.call_plan_flag_choose='mainlead'".$leadhistoryquery.$leadstagehistoryquery,$link);
        
        while($row = mysql_fetch_array($result)){
           
        
        ?>
            <tr>
              
              <td><?php echo $row['type_name']; ?></td>
              <td><?php echo $row['call_plan_date']; ?></td>
              <td><?php echo $row['call_plan_time']; ?></td>
              <td><?php echo $row['call_plan_description']; ?></td>
              <td><?php echo $row['call_plan_status']; ?></td>
               <td style="display: none;"><?php echo $row['call_plan_flag_choose']; ?></td>
               <td style="display: none;"><?php if($row['call_plan_flag_choose']=='lead_history') { echo 'leadplan'.$row['call_plan_checklist_id']; }else if($row['call_plan_flag_choose']=='stage'){ echo 'stage'.$row['call_plan_checklist_id']; } ?></td>
              <td>
               <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>callplan/callplan.php?id=<?php echo $row['call_plan_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteEmployee(<?php echo $row['call_plan_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
              
                
                </td>
            </tr>
            <?php }  ?>
          </tbody>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->


      <div class="row classforfilterserach">
            <div class="col-xs-2" style="margin-bottom:1%;">
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
              <select class="form-control" name="callplantypeselector" id="callplantypeselector">
                <option value="">
                  Select 
                </option>
                <option value="mainlead">
                  Lead Call Plans
                </option>
                <option value="lead_history">
                  Lead History Call Plans
                </option>
                <option value="stage">
                  Stage Call plan
                </option>
              </select>
            </div>

            <div class="col-xs-2" style="margin-bottom:1%;">
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
              <select class="form-control" name="callplanlistselector" id="callplanlistselector">
                <option value="">
                  Select Lead Plan
                </option>
                <?php for($i=0;gw_num($i)<gw_count($dealplannames);$i++){ ?>
                <option value="<?php echo 'leadplan'.$dealplanids[$i] ?>">
                 <?php echo $dealplannames[$i]; ?>
                </option>
                <?php } ?>
              </select>
            </div>

            <div class="col-xs-2" style="margin-bottom:1%;">
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
              <select class="form-control" name="callplanstageselector" id="callplanstageselector">
                <option value="">
                  Select Stage
                </option>
                <?php for($i=0;gw_num($i)<gw_count($stagenames);$i++){ ?>
                <option value="<?php echo 'stage'.$dealstageids[$i] ?>">
                 <?php echo $stagenames[$i]; ?>
                </option>
                <?php } ?>
              </select>
            </div>

          </div>



  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
</section>

<section class="content">

   <!--- Add call plan for main lead start--->
                                              <div class="col-lg-10">
                                              </div>
                                               <div class="col-lg-2">
                                                      <button type="button" class="toggleaddcallplanbutton">
                                                          Add Call Plan
                                                      </button>
                                                </div>

                                              <div class="toggleaddcallplandiv" style="display: none;">
                                                  




                                                   
                                                    <div class="box-body">
                                                      <div class="box box-info">
                                                      <div class="divforleaddethead">Add Call Plan</div>
                                                    <form class="submitcallplancommon" onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data"> 
                                                      <input type="hidden" name="flag_for_identifycallplan" value="mainlead">
                                                        <input type="hidden" name="txtcallplanid" value="<?php echo $_GET['lid']; ?>">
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
                                                              <input class="form-control" type="date" name="historydate" value=<?php echo $row['call_plan_date'];  ?>>
                                                          
                                                         </div> 
                                                     
                                                      
                                                       
                                                      
                                                         <div class="form-group">
                                                            <label for="txtFBuilding"><span style="color:red;">*</span>Time :</label>
                                                             <input id="historytime" value="<?php echo $row['call_plan_time'];  ?>" name="historytime" type="text" class="time form-control" />
                                                             
                                                          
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


                                                      </div>


                                               




                                                  </div>
                                                
                                              



                                      <!---Add call plan for main lead ends--->  

                                  </section>



<style type="text/css">
  .divforleaddethead {
    background-color: #f36f21;
    font-size: 18px;
    font-weight: bold;
    color: #fff;
    padding: 2px 17px;
    margin-bottom: 14px;
}
</style>
<script type="text/javascript">
function deleteEmployee(Id){
    var iAnswer = confirm("Are you sure you want to delete this Call plan ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>callplan/leadcallplanview.php?id=' + Id+'&lid='+'<?php echo $_GET['lid']; ?>';
  }
  }
  
  $( document ).ready(function() {



     $('body').on('click', '.toggleaddcallplanbutton', function(){
      
          
          $('.toggleaddcallplandiv').toggle('slow');
          
        });


  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);


  var tablelead=$('.leadcallplantable').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#callplantypeselector').on( 'change', function () {
    tablelead
        .columns( 5 )
        .search( this.value )
        .draw();
} );
$('#callplanlistselector').on( 'change', function () {
    tablelead
        .columns( 6 )
        .search( this.value )
        .draw();
} );

$('#callplanstageselector').on( 'change', function () {
    tablelead
        .columns( 6 )
        .search( this.value )
        .draw();
} );


});
</script>
<?php include('../footer.php'); ?>

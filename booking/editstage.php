<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_visitor.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
} ?>


<?php 

if(isset($_POST['poststage'])){

  $countutility = gw_count($_POST['maincategoryid']);

    
    for($i=0;gw_rel($i, '<', $countutility);$i++){
      $primary = $_POST['customstagedetailprimary'][$i];
      $historyid = $_POST['histortids'][$i];
      $maincat = $_POST['maincategoryid'][$i];
      $subcat = $_POST['subcategoryid'][$i];
      $value1 = $_POST['value1'][$i];
      $value2 = $_POST['value2'][$i];
      $remark = $_POST['stage_remark'][$i];
      $status = $_POST['statusforstages'][$i];
      if($primary==''){
      $sqlnewutil = "INSERT INTO tb_stage_detail_custom(history_id,main_stage_id,substage_id,value_1,value_2,remark,status) values
    ('$historyid','$maincat','$subcat','$value1','$value2','$remark','$status')";

    


  }else{
    $sqlnewutil = "UPDATE `tb_stage_detail_custom` SET `value_1`='".$value1."',value_2='".$value2."',remark='".$remark."',status='".$status."' WHERE detail_table_id='".$primary."'";
   
  }
    mysql_query($sqlnewutil,$link);
    header('Location: '.$_SERVER['REQUEST_URI']);
    }


}

?>

<!-- Content Header (Page header) -->

<section class="content-header">
  <h1> Stages </h1>
  <div class="buttoncontainerforviewleeddet">
                                              
                                              
                                        <a class="btn-success" type="button" href="<?php echo WEB_URL?>booking/viewstage.php?historyid=<?= $_GET['historyid'] ?>&type=pdf" target="_blank">Download</a>
                                        <a class="btn-danger" type="button" href="<?php echo WEB_URL?>booking/viewstage.php?historyid=<?= $_GET['historyid'] ?>&type=print" target="_blank">Print</a>
                                        <!-- <a class="btn-success" href="<?php echo WEB_URL?>booking/viewstagedetails.php?historyid=<?= $_GET['historyid'] ?>" >View</a>   -->               
                                                

    </div> 
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Dashboard</li>
    <li class="active">Stages</li>
  </ol>
  
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i>
    </a> 
</div>
  
</section>


<?php
        $booking = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_agency.*,tbl_add_employee.*, tbl_add_unit.unit_no FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id  LEFT JOIN tbl_add_agency ON tbl_add_agency.fid=tbl_call_checklist.agency LEFT JOIN tbl_add_employee ON tbl_add_employee.eid=tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid WHERE tbl_checklist_history.checlist_his_id ='".$_GET['historyid']."' ORDER BY tbl_call_checklist.call_checklist_id DESC");

        $rowmainlead = mysql_fetch_array($booking); 
        $bokookingstatustype= $rowmainlead['lead_status'];  
        $exemployee= $rowmainlead['lead_employee'];   
  ?>

<div id="divforprint">
<section class="content">


    
        <div style="row">
            <div class="">


              <div class="box box-info">
                    
                    
                       
                        </h4>
                   
                    
                        <div class="" >

                                    <div class="box-body leadbox">



                                      <div class="panel-group" id="accordion">
                          <div class="panel panel-default">
                            <div class="panel-heading">
                              <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse1" aria-expanded="false">
                                <?php echo $rowmainlead['checklist_salutation'].' '.$rowmainlead['checklist_name']; ?></a>
                              </h4>
                            </div>
                            <div id="collapse1" class="panel-collapse collapse">
                              <div class="panel-body">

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

                                      <div class="form-group">
                                        <label>
                                         Lead Plan id :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklist_lead_id']; ?>
                                        </label>
                                      </div>


                                      <div class="form-group">
                                        <label>
                                         Lead Plan type :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['history_type']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                         Lead Plan Name :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklisthistory_name']; ?>
                                        </label>
                                      </div>

                                      <div class="form-group">
                                        <label>
                                         Unit No :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['unit_no']; ?>
                                        </label>
                                      </div>


                                      </div>
                                </div>
                              </div>
                              
                             </div> 




                                      
                                      

                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </section>

                            <section class="content">
                             <div class="box box-info">
                    
                            <div class="box-body leadbox">


                               

                            <table class="table table-striped table-bordered table-responsive">
                              
                               
                              
                                <tr >
                                  <td colspan="9">
                                    Note: Please add call plans when the stage is open...
                                  </td>
                               
                             </tr>



                              <tr>
                                <th>
                                  ID
                                </th>
                                <th>
                                  Sequence
                                </th>
                                <th>
                                  Plan Type
                                </th>
                                <th>
                                  Header
                                </th>
                                <th>
                                  No
                                </th>
                                <th>
                                  
                                </th>
                                <th>
                                  Remark
                                </th>
                                <th>
                                  Status
                                </th>
                                <th>
                                  Action
                                </th>
                              </tr>

                              <tbody>
                                
                                 <?php   $alreadyaddedstage = mysql_query("SELECT tbl_main_category_lead_history.* FROM tbl_main_category_lead_history  WHERE tbl_main_category_lead_history.type ='".$rowmainlead['history_type']."' ORDER BY tbl_main_category_lead_history.mainstage_order ASC"); 
                             $i=1;$j=1;$k=1;$l=1;$m=1;$n=1;$x=1;$g=1;
                            while($stageadded = mysql_fetch_array($alreadyaddedstage)){ 


                              $alreadyaddedstage1 = mysql_query("SELECT tbl_sub_category_lead_history.*,tbl_main_category_lead_history.* FROM tbl_sub_category_lead_history LEFT JOIN tbl_main_category_lead_history ON tbl_main_category_lead_history.his_cat_id=tbl_sub_category_lead_history.his_main_cat_id WHERE tbl_sub_category_lead_history.his_main_cat_id='".$stageadded['his_cat_id']."' ORDER BY tbl_sub_category_lead_history.order ASC"); 
                                $j=1;
                            while($stageadded1 = mysql_fetch_array($alreadyaddedstage1)){



                                 $existing = mysql_query("SELECT tb_stage_detail_custom.* FROM tb_stage_detail_custom WHERE tb_stage_detail_custom.history_id='".$_GET['historyid']."' AND tb_stage_detail_custom.main_stage_id='".$stageadded1['his_main_cat_id']."' AND tb_stage_detail_custom.substage_id='".$stageadded1['his_sub_id']."'"); 

                                  $stageexist = mysql_fetch_array($existing);

                                  

                                    if(!empty($stageexist)){
                                      $stageadded1['detail_table_id']=$stageexist['detail_table_id'];
                                      $stageadded1['history_id']=$stageexist['history_id'];
                                      $stageadded1['main_stage_id']=$stageexist['main_stage_id'];
                                      $stageadded1['substage_id']=$stageexist['substage_id'];
                                      $stageadded1['value_1']=$stageexist['value_1'];
                                      $stageadded1['value_2']=$stageexist['value_2'];
                                      $stageadded1['remark']=$stageexist['remark'];
                                      $stageadded1['status']=$stageexist['status'];
                                    }else{
                                      $stageadded1['detail_table_id']="";
                                      $stageadded1['history_id']=="";
                                      $stageadded1['main_stage_id']=="";
                                      $stageadded1['substage_id']=="";
                                      $stageadded1['value_1']=="";
                                      $stageadded1['value_2']=="";
                                      $stageadded1['remark']=="";
                                      $stageadded1['status']=="";
                                    }



                                    if(gw_num($x)==1){
                                     $previousstagestatus="closed";
                                   }

                                  $checkstatus=$previousstagestatus;
                                  
                                  $previousstagestatus = $stageadded1['status'];
                                  // if($previousstagestatus=="" && $g==1){
                                  //   $previousstagestatus='open';
                                  //   $g++;
                                  // }
                                  // echo $checkstatus.'-'.
                                  // if($checkstatus=='closed'){
                                  //   $disabled='';
                                  // }else{
                                  //   $disabled="disabled";
                                  // }


                                  // if($stageadded1['status']=='open'){
                                  //   $disabled='disabled';
                                  // }else{
                                  //   $disabled="";
                                  // }
                                  
                                 
                                  
                                  if($checkstatus=='closed' && ($stageadded1['status']=="")){ 
                                    // if($x==1){
                                    //   $disabled='';
                                    // }else{
                                    //   $disabled='disabled';
                                    // }
                                    $disabled='';
                                  }else if($checkstatus=='closed' && $stageadded1['status']=="closed"){

                                    $disabled='disabled';
                                  }else if($checkstatus=='open' &&  $stageadded1['status']=='open'){
                                    $disabled='';
                                    
                                  }else if($checkstatus=='' &&  $stageadded1['status']==''){
                                    $disabled='disabled';
                                    
                                  }else if($checkstatus=='open' &&  $stageadded1['status']==''){
                                    $disabled='disabled';
                                    
                                  }else if($checkstatus=='closed' &&  $stageadded1['status']=='open'){
                                    $disabled='';
                                    
                                  }

                                  //echo $checkstatus.' - '.$stageadded1['status'];
                                   $x++;


                                   if($stageadded1['detail_table_id']!="" || $checkstatus=='closed'){


                              ?>

                              <tr>

                                <form action="" name="formforcreatestage" method="POST">
                                <td>
                                </td>
                                <td>
                                  <?= $i.'.'.$j ?>
                                </td>
                                <td>
                                  <?php echo $rowmainlead['history_type']; ?>
                                </td>
                                <td>
                                  <?= $stageadded1['his_cat_code'].'-'.$stageadded1['his_cat_name'] ?>
                                  <input type="hidden" name="maincategoryid[]" value="<?= $stageadded1['his_main_cat_id'] ?>" <?= $disabled ?>>
                                </td>
                                <td>
                                  <?= $stageadded1['his_sub_code'] ?>
                                  
                                  
                                  <input type="hidden" name="customstagedetailprimary[]" value="<?= $stageadded1['detail_table_id'] ?>" <?= $disabled ?>>
                                  <input type="hidden" name="histortids[]" value="<?= $_GET['historyid'] ?>" <?= $disabled ?>>
                                  
                                </td>
                                <td>
                                  <?= $stageadded1['his_sub_name'] ?>
                                  <input type="hidden" name="subcategoryid[]" value="<?= $stageadded1['his_sub_id'] ?>" <?= $disabled ?>  >
                                  <?php 

                                        if($stageadded1['input_select_flag']=='2' ){ ?>
                                          <input type="hidden" name="value1[]" value="<?= $stageadded1['value_1'] ?>" <?= $disabled ?>>
                                  <input type="hidden" name="value2[]" value="<?= $stageadded1['value_2'] ?>" <?= $disabled ?> >
                                       <?php  }elseif($stageadded1['input_select_flag']=='0' ){ ?>
                                          <input type="text" name="value1[]" value="<?= $stageadded1['value_1'] ?>" <?= $disabled ?>>
                                  <input type="hidden" name="value2[]" value="<?= $stageadded1['value_2'] ?>" <?= $disabled ?> >
                                <?php }elseif($stageadded1['input_select_flag']=='1' ){ ?>
                                          <select name="value1[]" <?= $disabled ?> >
              
                                            <option value="">
                                                       -- Select <?= $stageadded1['select_type'] ?> --
                                                      </option>
                                                   <?php 
                                                   $objection = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='".$stageadded1['select_type']."'"); 

                                                   while($obj11 = mysql_fetch_array($objection)){ ?>
                                            <option value="<?php echo $obj11['l_cat_id']; ?>" <?php if(gw_eq($obj11['l_cat_id'],$stageadded1['value_1'])){echo "selected";} ?>>
                                                        <?php echo $obj11['l_cat_code'].'-'.$obj11['l_cat_name']; ?>
                                                      </option>
                                                    <?php } ?>


                                        </select>
                                  <input type="hidden" name="value2[]" value="<?= $stageadded1['value_2'] ?>" <?= $disabled ?> >
                                <?php } ?>
                                   
                                </td>
                                
                                
                                <td>
                                  <input type="text" class="form-control" name="stage_remark[]" value=" <?= $stageadded1['remark'] ?>" <?= $disabled ?> >
                                   
                
             
                                </td>
                                <td>
                                  <select class="form-control" name="statusforstages[]" <?= $disabled ?>>
                <option value="open" <?php if($stageadded1['status']=='open'){ echo 'selected'; } ?>  >
                  Open
                </option>
                <?php $callpalncount = mysql_query("SELECT COUNT(call_plan_id) AS cntcallplan FROM tbl_call_plan WHERE call_plan_flag_choose='stage' AND call_plan_checklist_id='".$stageadded1['detail_table_id']."' AND (call_plan_status='active' OR call_plan_status='inactive')");  
                                $stagecalplancnt = mysql_fetch_array($callpalncount); ?>
                <?php if(gw_num($stagecalplancnt['cntcallplan'])<=0){  ?>
                <option value="closed" <?php if($stageadded1['status']=='closed'){ echo 'selected'; } ?>>
                  Closed
                </option>
              <?php } ?>


              </select>
                                </td>


                                <td>
                                  <?php if($stageadded1['status']!=''){ ?>
                                      <button class="btn btn-success" data-toggle="modal" data-target="#viewstage<?php echo $stageadded1['detail_table_id']; ?>" type="button">Call Plan</button>




                                <?php }else{ ?>

                                    <button class="btn btn-success" data-toggle="tooltip" title="Please initiate a stage to activate call plan."  type="button" >Call Plan</button>

                               <?php } ?>

                               


                               <?php if($stageadded1['status']!='closed' ){ ?>
                                 <input class="pull-right" type="submit" value="Update" name="poststage">

                                <?php } ?>

                               

                                </td>


                                 </form>
                              </tr>



                            <?php $j++;


                          }


                             }
                            $i++;
                             } ?>

                              </tbody>



                            
                            </table>
                           
                          </div>
                        </div>
                      </section>






<?php 

$stageadded11 = mysql_query("SELECT tb_stage_detail_custom.* FROM tb_stage_detail_custom WHERE tb_stage_detail_custom.history_id='".$_GET['historyid']."'");  
while($stageadded1 = mysql_fetch_array($stageadded11)){ 


?>

 <div id="viewstage<?php echo $stageadded1['detail_table_id']; ?>" class="modal fade" role="dialog">
                                          <div class="modal-dialog widthpopforviewstagedetails">

                                        <div class="modal-content">
                                        <div class="modal-header">
                                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                                          <h4 class="modal-title">Call Plan Details (<?php echo $rowmainlead['checklist_lead_id']; ?>)</h4>
                                        </div>
                                        <div class="modal-body">

                                            <div class="addcallplanforstages" style="display:none" >
                                    <div class="headclanplanstyle">Add New Call Plan</div>
                                      <form onSubmit="return validateMe();" class="callplanhistoryformsubmit1" action="" method="post" enctype="multipart/form-data"> 
                                        <div class="errohistoryleadmessage"></div>
                                        <input type="hidden" name="txtcallplanid" value="<?php echo $stageadded1['detail_table_id']; ?>">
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
                                              <input class="form-control" type="date" name="historydate" value="">
                                          
                                         </div> 
                                     
                                      
                                       
                                     
                                         <div class="form-group">
                                            <label for="txtFBuilding"><span style="color:red;">*</span>Time :</label>
                                             <input id="historytime"  name="historytime" type="text" class="time form-control historytime" />
                                             
                                          
                                         </div> 
                                        
                                         
                                          <div class="form-group">
                                            <label for="txtFBuilding"><span style="color:red;">*</span>Remarks :</label>
                                              <input class="form-control leadtrhet" type="text" name="remarkhistory" >
                                          </div>

                                           <div class="form-group">
                                            <label for="txtFBuilding"><span style="color:red;">*</span>Status:</label>
                                              <select name="historystatus" class="form-control">
                                                  <option value="active">
                                                      Active
                                                  </option>
                                                  <option value="inactive">
                                                      Inactive
                                                  </option>
                                                  <option value="closed">
                                                      Closed
                                                  </option>
                                              </select>
                                          </div>
                                        
                                            <input type="hidden" name="flag_for_identifycallplan" value="stage">
                                           <div class="form-group buttonrightclass">
                                            

                                     <label> </label>        
                                    <input type="submit" name="submitaddhistory" class="btn btn-primary ouis ppp" value="Add"/>
                                             
                                           
                                          </div>



                                  
                                   



                                     

                                    
                                      
                                         
                                      
                                        </form>

                                  </div>


<!---Bodycalllist starts-->

                                                              <div class="callplancontainer" style="">
                                                                              <div class="callplanhed">
                                                                                Call Plans
                                                                                <?php if($stageadded1['status']=='open'){ ?>
                                                                                <span   class="pull-right alssforaddcallplanstages" >
                                                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                                                              </span>

                                                                            <?php } ?>
                                                                                 
                                                                              </div>



              

                                                                                
                                                                          <?php 

                                                                              $callplan = mysql_query("SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id='".$stageadded1['detail_table_id']."' AND tbl_call_plan.call_plan_flag_choose='stage'"); 
                                                                                
                                                                                 while($callplans = mysql_fetch_array($callplan)){


                                                                             ?>
                                                                             <div class="eachdivcontcoll">
                                                                              <div class="columnsforcalllpalan">
                                                                                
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
                                                                              <div class="columnsforcalllpalan">
                                                                                


                                                                                  <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $callplans['call_plan_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>">
                                                                                    <i class="fa fa-trash-o"></i>
                                                                                  </a>
              
                                                                                  <a class="btn btn-primary editstagehistorynew" data-stageid="<?php echo $callplans['call_plan_id']; ?>" data-toggle="tooltip" href="javascript:;" data-original-title="<?php echo $_data['edit_text'];?>">
                                                                                    <i class="fa fa-pencil"></i>
                                                                                  </a>



                                                                                  
                                                                              </div>
                                                                            </div>

                                                                            <div class="editstageclass<?php echo $callplans['call_plan_id']; ?>" style="display: none;">




                                                                              <div class="addcallplanforstages"  >
                                                                                <div class="headclanplanstyle">Edit Call Plan</div>
                                                                                  <form onSubmit="return validateMe();" class="callplanhistoryformsubmit1" action="" method="post" enctype="multipart/form-data"> 
                                                                                    <div class="errohistoryleadmessage"></div>
                                                                                    <input type="hidden" name="txtcallplanid" value="<?php echo $callplans['call_plan_checklist_id']; ?>">
                                                                                      <input type="hidden" name="leadhisid" id="leadhisid" value="<?php echo $callplans['call_plan_id']; ?>">
                                                                                    <div class="form-group"> 
                                                                                        <label for="txtFBuilding"><span style="color:red;">*</span>Call Plan Type :</label>
                                                                                          <select name="historytypes" class="form-control">
                                                                                            
                                                                                              <option value="">
                                                                                                         -- Choose Lead type --
                                                                                                        </option>
                                                                                                     <?php
                                                                               $leadtype = mysql_query("SELECT tbl_call_plan_type.* FROM tbl_call_plan_type ORDER BY tbl_call_plan_type.type_id DESC"); 

                                                                                                      while($lead = mysql_fetch_array($leadtype)){ ?>
                                                                                  <option value="<?php echo $lead['type_id']; ?>" <?php if(gw_eq($lead['type_id'],$callplans['call_plan_type'])){echo "selected=selected";} ?>>
                                                                                                          <?php echo $lead['type_name']; ?>
                                                                                                        </option>
                                                                                                      <?php } ?>


                                                                                          </select>
                                                                                      </div>
                                                                                       
                                                                                   <div class="form-group">
                                                                                        <label for="txtFBuilding"><span style="color:red;">*</span>Date :</label>
                                                                                          <input class="form-control" type="date" name="historydate" value="<?php echo $callplans['call_plan_date']; ?>">
                                                                                      
                                                                                     </div> 
                                                                                 
                                                                                  
                                                                                   
                                                                                 
                                                                                     <div class="form-group">
                                                                                        <label for="txtFBuilding"><span style="color:red;">*</span>Time :</label>
                                                                                         <input id="historytime"  name="historytime" type="text" class="time form-control historytime" value="<?php echo $callplans['call_plan_time']; ?>"> 
                                                                                         
                                                                                      
                                                                                     </div> 
                                                                                    
                                                                                     
                                                                                      <div class="form-group">
                                                                                        <label for="txtFBuilding">Remarks :</label>
                                                                                          <input class="form-control leadtrhet" type="text" name="remarkhistory" value="<?php echo $callplans['call_plan_description']; ?>"> 
                                                                                      </div>

                                                                                       <div class="form-group">
                                                                                        <label for="txtFBuilding"><span style="color:red;">*</span>Status:</label>
                                                                                          <select name="historystatus" class="form-control">
                                                                                              <option value="active" <?php  if($callplans['call_plan_status']=='active'){ echo 'selected'; } ?>>
                                                                                                  Active
                                                                                              </option>
                                                                                              <option value="inactive" <?php  if($callplans['call_plan_status']=='inactive'){ echo 'selected'; } ?>>
                                                                                                  Inactive
                                                                                              </option>
                                                                                              <option value="closed" <?php  if($callplans['call_plan_status']=='closed'){ echo 'selected'; } ?>>
                                                                                                  Closed
                                                                                              </option>
                                                                                          </select>
                                                                                      </div>
                                                                                    
                                                                                        <input type="hidden" name="flag_for_identifycallplan" value="stage">
                                                                                       <div class="form-group buttonrightclass">
                                                                                        

                                                                                 <label> </label>        
                                                                                <input type="submit" name="submitaddhistory" class="btn btn-primary ouis ppp" value="Update"/>
                                                                                         
                                                                                       
                                                                                      </div>



                                                                              
                                                                               



                                                                                 

                                                                                
                                                                                  
                                                                                     
                                                                                  
                                                                                    </form>

                                                                              </div>
                                                                                


                                                                            </div>

                                                                            <?php } ?>
                                                                            
                                                                          </div>



<!---Bodycalllist Ends-->

                                        </div>

                                      </div>
                                    </div>
                                  </div>



<?php } ?>









</div>










<style>
.callplanhed {
    background-color: #f6f7f9;
    color: #d77d26;
    font-weight: bold;
    border-top: 3px solid #f36f21;
    padding: 6px 15px;
    box-shadow: 3px 2px 11px 0px #595959;
    height: 34px;
    margin-bottom: 14px;
}

.eachdivcontcoll {
    background-color: #f6f7f9;
    margin: 4px 0px;
    padding: 5px 15px;
}
.columnsforcalllpalan {
    display: inline-block;
    width: 15%;
}
.statusclassforstage {

    float: right;
    font-size: 15px;

}

.dateclassforstage {

    float: right;
    font-size: 14px;
    margin-right: 12px;

}
    .widthadjuststageview {

        width: 50%;

    }
  .content {
    min-height: 0px;
    /*padding: 0px 16px;*/
    }
   .headtabnew {

    background-color: #f36f21;
    color: #fff;
    font-weight: bold;
    padding: 6px 15px;
    height: 34px;
    margin-top: 2px;
    border: 1px solid #7e7070;

}
.stagenamehighlate {
    border-bottom: 1px solid #f36f21;
    font-size: 19px;
    font-weight: bold;
    margin-bottom: 12px
}
.contentdivforstage {

    float: left;
    width: 100%;
    padding: 0px 0px;
    border-bottom: 1px solid #a59e9e;
    font-size: 15px;

}

.insertedstages {

    border: 1px solid #7e7070;
    min-height: 75px;
    padding: 4px 11px;
    vertical-align: baseline;

}
.eachstagedetailcont .form-group {

    /*background-color: #f6f7f9;
    color: #514d48;
    font-weight: bold;
    padding: 6px 15px;
    box-shadow: 3px 2px 11px 0px #595959;
    height: 34px;
    margin-bottom: 14px;
    border: 1px solid #f36f21;
*/
width: 49%;
display: inline-block;
}
.eachstagedetailcont label {
    width: 100%;
}
.checklisthistorystagesubmit .form-group {
    display: inline-block;
    width: 49%;
}

.checklisthistorystagesubmit .form-group input,.checklisthistorystagesubmit .form-group select {
    width: 100%;
}
.cutomiseformbuttons {

    width: 100% !important;

}

.cutomiseformbuttons input {

    width: 144px !important;

}
.roecontentstage {
    margin: 19px 0px;
}
.widthpopforviewstagedetails{
  width:77%;
}
.addcallplanforstages {

    border: 1px solid #f36f21;
    margin-bottom: 14px;

}
.headclanplanstyle {

    background-color: #f36f21;
    color: #fff;
    font-size: 20px;
    padding: 3px 14px;

}
.callplanhistoryformsubmit1 {

    padding: 16px;

}
.addcallplanforstages .form-group {

    width: 48%;
    display: inline-block;
    vertical-align: top;
    float:none;

}
.alssforaddcallplanstages{
  cursor: pointer;
}


</style>



<script>

	$(document).ready(function(){
    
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

         var tablelead=$('.leadstagehistorystable').DataTable( {
            dom: 'Bfrtip',
            buttons: [
              'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true,
            
        } );


      });

     $('body').on('click', '.alssforaddcallplanstages', function(){
          $(this).parent().parent().parent().find('.addcallplanforstages').toggle();
     });
  



    function stagebuild(){
  var stagevalue=$('[name=txtstage]').val();
   $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
          
          data: {stagevalue : stagevalue},
          success: function(data){
            $('#firstcontents').html(data);
           
          },
         
            });
}

function getstageinputfields(idforhtml,id){
  var stagevalue=id;
  
   $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
          
          data: {stagevalue : stagevalue},
          success: function(data){
            $(idforhtml).html(data);
           
          },
         
            });
}


function getstageinputforadd(id){
  var stagevalue=id;
  var planhisid='<?= $_GET['historyid']; ?>';
  
   $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
          
          data: {stagevalue : stagevalue,planhisid:planhisid},
          success: function(data){
            $('#contentforaddstagemodal').html(data);
           
          },
         
            });
}


 function deletestage(id){
    var iAnswer = confirm("Are you sure you want to delete this Stage ?");
    if(iAnswer){
      $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/deletestage.php"; ?>',
          
          data: {id : id},
          success: function(data){
            location. reload(true);
           
          },
         
            });
      
    }
  }
  function nextstageonlickevent(){
    $('[name=txtstage]').val('').change();
  }

  $(function() {
        $('.historytime').timepicker();
      });


   $('body').on('submit', '.callplanhistoryformsubmit1', function(event){


            event.preventDefault();
            $('[name=submitaddhistory]').attr('disabled','');
           var dataform = $(this).serialize();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."callplan/ajaxcallplanhistoryubmit.php"; ?>',
          
          data: dataform,
          success: function(data){
            if(data){
              message = '<div class="alert alert-success">Successfully added your Callplan History</div>';
            }else{
              message = '<div class="alert alert-danger">Call plan cannot be added.</div>';
            }
           $('.errohistoryleadmessage').html(message);
           
           setTimeout(function() {location.reload(true);}, 2000);
          },
         
        });




        });
   $('body').on('click', '.editstagehistorynew', function(event){
    var stageid = $(this).attr('data-stageid');
    $('.editstageclass'+stageid).toggle();


   });

   function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
      if(iAnswer){

        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."callplan/ajaxdeletecallplan.php"; ?>',
          
          data: {callid:Id},
          success: function(data){
            
           setTimeout(function() {location.reload();}, 2000);
          },
         
        });
      }
    }

    
  
    function demoFromHTML() {




         
const doc = new jsPDF();
doc.addHTML( document.getElementById("divforprint"),function() {
    doc.save('Leaddetails.pdf');
});
            
                

}


</script>

<?php include('../footer.php'); ?>

<?php require_once __DIR__ . '/../php_compat.php'; 
include('../config.php');

// include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_visitor.php');
// if(!isset($_SESSION['objLogin'])){
// 	header("Location: " . WEB_URL . "logout.php");
// 	die();
//} ?>
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/html2canvas.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.debug.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.plugin.autotable.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/from_html.js"></script>

<link href="<?php echo WEB_URL; ?>dist/css/AdminLTE.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<!-- AdminLTE Skins. Choose a skin from the css/skins 
 folder instead of downloading all of them to reduce the load. -->
<link href="<?php echo WEB_URL; ?>dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
<!-- iCheck for checkboxes and radio inputs -->
<link href="<?php echo WEB_URL; ?>plugins/iCheck/all.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/dataTables.responsive.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/dataTables.tableTools.min.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>plugins/datepicker/datepicker3.css" rel="stylesheet" type="text/css" />

<link href="<?php echo WEB_URL; ?>dist/css/table-sorter.css" rel="stylesheet" type="text/css" />

<!-- Content Header (Page header) -->

<!-- <section class="content-header">
  <h1> Stages </h1>
  <div class="buttoncontainerforviewleeddet">
                                              
                                              
                                        <button type="button" onclick="demoFromHTML();">Download</button>
                                        <button type="button" onclick="window.print();">Print</button> 
                                         <a class="btn-success" href="<?php echo WEB_URL?>booking/viewstagedetails.php?historyid=<?= $_GET['historyid'] ?>" >View</a>                  
                                                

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
  
</section> -->


<?php
        $booking = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_agency.*,tbl_add_employee.*, tbl_add_unit.unit_no FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id  LEFT JOIN tbl_add_agency ON tbl_add_agency.fid=tbl_call_checklist.agency LEFT JOIN tbl_add_employee ON tbl_add_employee.eid=tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid WHERE tbl_checklist_history.checlist_his_id ='".$_GET['historyid']."' ORDER BY tbl_call_checklist.call_checklist_id DESC");

        $rowmainlead = mysql_fetch_array($booking); 
        $bokookingstatustype= $rowmainlead['lead_status'];  
        $exemployee= $rowmainlead['lead_employee'];   
  ?>

<div id="divforprint" style="float: left;">
<section class="content">


    
        <div style="row">
            <div class="">


              <div class="box box-info">
                    
                    
                       
                        </h4>
                   
                    
                        <div class="" >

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
                            </section>

                            <section class="content">
                             <div class="box box-info">
                    
                            <div class="box-body leadbox">


                               

                            <table class="table table-striped table-bordered table-responsive">
                              
                               
                              


                              <tr>
                                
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
                                  Field value
                                </th>
                                <th>
                                  Remark
                                </th>
                                <th>
                                  Status
                                </th>
                                
                              </tr>

                              <tbody>
                                
                                 <?php    


                              $alreadyaddedstage1 = mysql_query("SELECT tb_stage_detail_custom.*,tbl_main_category_lead_history.*,tbl_sub_category_lead_history.* FROM tb_stage_detail_custom LEFT JOIN tbl_main_category_lead_history ON tbl_main_category_lead_history.his_cat_id=tb_stage_detail_custom.main_stage_id LEFT JOIN tbl_sub_category_lead_history ON tbl_sub_category_lead_history.his_sub_id=tb_stage_detail_custom.substage_id WHERE tb_stage_detail_custom.history_id='".$_GET['historyid']."'"); 
                                $j=1;$i=1;
                            while($stageadded1 = mysql_fetch_array($alreadyaddedstage1)){


                              
                                 
                                  
                                 




                              ?>
                              <tr>
                                <td colspan="8" class="headforstgae">
                                Stage <?= $i ?>
                              </td>
                                <tr>

                              <tr>

                                
                                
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
                                  
                                  
                                 
                                  
                                  
                                </td>
                                <td>
                                  <?= $stageadded1['his_sub_name'] ?>
                                  
                                  <?php 

                                        if($stageadded1['input_select_flag']=='2' ){ ?>
                                          
                                  
                                       <?php  }elseif($stageadded1['input_select_flag']=='0' ){ ?>
                                          <?= $stageadded1['value_1'] ?>
                                  
                                <?php }elseif($stageadded1['input_select_flag']=='1' ){ ?>
                                          
                                                   <?php 
                                                   $objection = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='".$stageadded1['select_type']."' AND tbl_lowerlevel_lead_category.l_cat_id='".$stageadded1['value_1']."'"); 

                                                  $obj11 = mysql_fetch_array($objection); ?>
                                            
                                                        <?php echo $obj11['l_cat_code'].'-'.$obj11['l_cat_name']; ?>
                                                      
                                                   

                                 
                                <?php } ?>
                                   
                                </td>
                                
                                
                                <td>
                                  <?= $stageadded1['remark'] ?>
                                   
                
             
                                </td>
                                <td>
                                 <?= $stageadded1['status'] ?>  
                 
                                </td>


                              </tr>


                              <tr >
                                <th colspan="8" class="headforcallplannew">
                                  Call Plans
                                </th>
                              </tr>







                              <?php 

                                                                              $callplan = mysql_query("SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id='".$stageadded1['detail_table_id']."' AND tbl_call_plan.call_plan_flag_choose='stage'"); 
                                                                                
                                                                                 while($callplans = mysql_fetch_array($callplan)){


                                                                             ?>
                                                                             <tr>
                                                                              <td class="">
                                                                                
                                                                                  <?php echo $callplans['call_plan_date']; ?>
                                                                              </td>

                                                                              <td class="">
                                                                                  <?php echo $callplans['type_name']; ?>
                                                                              </td>

                                                                              <td class="">
                                                                                  <?php echo $callplans['call_plan_time']; ?>
                                                                              </td>

                                                                              <td class="">
                                                                                  <?php echo $callplans['call_plan_description']; ?>
                                                                              </td>

                                                                              <td class="">
                                                                                  <?php echo $callplans['call_plan_status']; ?>

                                                                              </td>
                                                                              
                                                                            </tr>

                                                                           

                                                                            <?php } ?>



















                            <?php $j++;


                          

                            
                            $i++;







                             } ?>

                              </tbody>



                            
                            </table>
                           
                          </div>
                        </div>
                      </section>
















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
.headforcallplannew {
    background-color: #ede4e4;
}
.headforstgae {
    background-color: #f36f21;
    color: #fff;
    font-weight: bold;
    font-size: 14px;
}
table{
  width:100%;
}


</style>



<script>
//alert();
	$(document).ready(function(){
    
        

    
  
    


<?php if($_GET['type']=='pdf'){       ?>  
    

          
const doc = new jsPDF();
doc.addHTML( document.getElementById("divforprint"),function() {
    doc.save('stagedetails.pdf');
});


 <?php }elseif($_GET['type']=='print'){ ?>   

          window.print();

 <?php } ?> 

});
        



                




</script>

<?php //include('../footer.php'); ?>

<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$ridd = $_GET['id'];
error_reporting(0);





$booking = mysql_query("SELECT tbl_checklist_history.*,tbl_main_category_lead_history.* FROM tbl_checklist_history LEFT JOIN tbl_main_category_lead_history ON tbl_main_category_lead_history.his_cat_id=tbl_checklist_history.history_stage WHERE tbl_checklist_history.checlist_his_id='".$ridd."'"); ?>

<section class="content-header">
  <h1>Lead History Details</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Lead History Details</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> 
  </div>
  
</section>


<?php while($rows = mysql_fetch_array($booking)){  ?>


    <section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
     
      <div class="box box-info">
      <div class="box-header">
      </div>
      
   
    
        <div class="box-body leadbox">
          <div class="form-group">
            <label>
              Type :
            </label>
            <label>
              <?php echo $rows['history_type']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Status :
            </label>
            <label>
              <?php 
                if($rows['history_status']=='active'){
                  echo '<span class="label label-success">Active</span>';
                }elseif($rows['history_status']=='close'){
                  echo '<span class="label label-danger">Close</span>';
                }elseif($rows['history_status']=='suspended'){
                  echo '<span class="label label-danger">Suspended</span>';
                }

               ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Date :
            </label>
            <label>
              <?php echo $rows['history_date']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Unit :
            </label>
            <label>
              <?php echo $rows['history_unit']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Remark :
            </label>
            <label>
              <?php echo $rows['history_remark']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Stage :
            </label>
            <label>
              <?php echo $rows['his_cat_code'].' '.$rows['his_cat_name']; ?>
            </label>
          </div>
          
         <?php  
          $stagesdetail =   mysql_query("SELECT checklist_history_stage_details.* FROM checklist_history_stage_details WHERE checklist_history_stage_details.lead_history_ids='".$_GET['id']."'");
              $stagerow=mysql_fetch_object($stagesdetail);
              $stageid=$stagerow->main_stage_id;
              
          ?>
          
          
           <?php    if($stageid=='2'){ ?>
      <div class="form-group">
          <label for="txtstagelevel1">Promotion :</label>
            
                       <?php 
                       $Stagelevel1 = mysql_query("SELECT tbl_sub_category_lead_history.* FROM tbl_sub_category_lead_history WHERE tbl_sub_category_lead_history.his_main_cat_id='2' AND tbl_sub_category_lead_history.his_sub_id='".$stagerow->s1_txtstagelevel1."'"); 
                       $stagetl1=mysql_fetch_array($Stagelevel1);
                       echo $stagetl1['his_sub_code'].'-'.$stagetl1['his_sub_name'];  ?>        
                       


            </select>
        </div>
  <?php }else if($stageid=='3'){ ?>

      <div class="form-group">
              <label for="showshophousesalechat">Showing Shop House Sales Chat :</label>
              <label><?php echo $stagerow->s2_showshophousesalechat; ?></label>
          </div>
      <div class="form-group">
        <label>Showing Floor plan plot :</label>
            <label><?php echo $stagerow->s2_showfloorplanplot; ?></label>
          </div>
      

          <div class="form-group">
              <label for="txtFBuilding">Showing Payment Option :</label>
              <label><?php echo $stagerow->s2_showpaymentoption; ?></label>
          </div>
      
          <div class="form-group">
          <label for="txtobjection">Objection :</label>
           <label>
                       <?php 
                       $objection = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='objection' AND tbl_lowerlevel_lead_category.l_cat_id='.$stagerow->s2_txtobjection.'"); 

                       $obj11 = mysql_fetch_array($objection);
    
                            echo $obj11['l_cat_code'].'-'.$obj11['l_cat_name']; ?>
          </label>
                        


           
        </div>


    <?php }else if($stageid=='4'){ ?>

      <div class="form-group">
              <label for="findbudget4">Find out Budget?</label>
              <label><?php echo $stagerow->s3_findbudget4; ?></label>
          </div>
      <div class="form-group">
        <label>Required loan? And how many years?</label>

              <label><?php echo $stagerow->s3_loan4; ?></label>
          </div>
      

          <div class="form-group">
              <label for="addfavrt4">Add favorites</label>
              <label><?php echo $stagerow->s3_addfavrt4; ?></label>
          </div>

          <div class="form-group">
              <label for="budgetamnt4">Budget</label>
              <label><?php echo $stagerow->s3_budgetamnt4; ?></label>
          </div>

          <div class="form-group">
              <label for="asset4">Asset</label>
              <label><?php echo $stagerow->s3_asset4; ?></label>
          </div>
      
          <div class="form-group">
          <label for="txtrequiremnt">Requirement :</label>
            <label>
                       <?php 
                       $requirement = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='requirement' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagerow->s3_txtrequiremnt."'"); 

                       $rqnt11 = mysql_fetch_array($requirement);
    
                             echo $rqnt11['l_cat_code'].'-'.$rqnt11['l_cat_name']; ?>
                          
              </label>
<!---Value supply done till here-->
            
        </div>

        <div class="form-group">
          <label for="txtcpurpose">Customer Purpose :</label>
           <label>
                       <?php 
                       $purpose = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='customerpurpose' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagerow->s3_txtcpurpose."'"); 

                      $cpurpose11 = mysql_fetch_array($purpose);
   
                            echo $cpurpose11['l_cat_code'].'-'.$cpurpose11['l_cat_name']; ?>
                          
            </label>

            
        </div>


        <div class="form-group">
          <label for="txtplocation">Preffered Location :</label>
           <label>
                       <?php 
                       $loaction = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='locations' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagerow->s3_txtplocation."'"); 

                       $location11 = mysql_fetch_array($loaction);
    
                             echo $location11['l_cat_code'].'-'.$location11['l_cat_name']; ?>
                         
            </label>

            </select>
        </div>


    <?php }else if($stageid=='5'){ ?>

      <div class="form-group">
              <label for="interestreserveproperty">Interest and Reserve property? </label>
              <label><?php $stagerow->s4_interestreserveproperty ?></label>
          </div>
      <div class="form-group">
        <label>Followup Confirmation</label>
             <label><?php $stagerow->s4_followupconfirmyesorno.', '; ?>
              <?php $stagerow->followupconfirm.', '; ?>
              </label>
          </div>
      
      <div class="form-group">
        <label>Release Reserved Property</label>
              
             <label><?php $stagerow->s4_releasereservedyesno.', '; ?>
              <?php $stagerow->s4_releasereserved.', '; ?>
              </label>
          </div>

          
          
          <?php }   ?>
          
          
          
          
          
          
          
          
          
          
          
          

          </div>
                  
                
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
          </div>
          </section>
          
          
          


<?php } ?>


<?php include('../footer.php'); ?>










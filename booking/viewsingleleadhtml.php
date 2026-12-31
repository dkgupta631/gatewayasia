<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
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
  <h1> Lead Details</h1>
                            
    <div class="buttoncontainerforviewleeddet">
                                              
                                              
                                        <button type="button" onclick="demoFromHTML();">Download</button>
                                        <button type="button" onclick="window.print();">Print</button>                  
                                                

    </div> 
                            
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Lead Details</li>
  </ol>
  
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL?>booking/viewdetailedchecklistlead.php?id=<?= $_GET['id'] ?>" data-original-title="Back"><i class="fa fa-reply"></i>
    </a> 
</div>
</section>




<section class="content" style="margin: 1px 20px;">

        <div id="divforprint">
    
       
            <div class="row">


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
                                            }elseif($rowmainlead['lead_status']=='inactive'){
                                              echo '<span class="label label-danger">Inactive</span>';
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

                                              <div  >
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
                                                
                                              



                                      <!---Deal plan Details starts --->  



                                        <div class="divforleadsplandetails">

                                          <div class="divforleaddethead">
                                              Deal Plans
                                          </div>

                                          <div class="col-lg-12">
                                              <div class="form-group">
                                                <label for="leadplanselection">Lead Plan :</label>
                                                          <select name="txtleadplannew" id="txtleadplannew" class="form-control">
                                                              <option value="">
                                                                Select Lead Plan           
                                                              </option>
                                                            <?php
                                                              $result = mysql_query("SELECT tbl_checklist_history.*,tbl_add_unit.unit_no FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid WHERE tbl_checklist_history.checklist_forin_id='".$_GET['id']."'",$link);

       
                                                                while($row = mysql_fetch_array($result)){
                                                                   
                                                                
                                                                ?>

                                                                <option value="<?php echo $row['checlist_his_id']; ?>">
                                                                      <?php echo $row['checklisthistory_name'].' ('.$row['checklist_lead_id'].')'; ?>
                                                                </option>


                                                              <?php } ?>
                                                            
                                                          </select>
                                                
                                              </div>
                                          </div>


                                          <div id="divforshowingleadhistories">


                                          </div>


                                        </div>   




                             

                                      <!---Deal plan Details Ends ---> 






                                      



                        </div>
                      </div>
                    </div>

<!---ENd Deal Detail-->








                


            </div>
        
   </div>


</section>
















<style>
.divforleadsplandetails {

    margin-top: 22px;
    margin-bottom: 20px;

}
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
.content {
    /*min-height: 60px;*/
    /*padding: 0px 16px;*/
    }
.divforleaddethead {

    background-color: #d77d26;
    color: #fff;
    padding: 6px 15px;
    
    font-weight: bold;

}
.leadhisnamehighlate {
    float: none;
    margin-top: 70px;
    font-size: 18px;
    border-bottom: 4px solid #f36f21;
    color: #575757;
    font-weight: bold;
    color: #d77d26;
    margin-bottom: 20px;
    padding: 7px 18px;
}

.stagenamehighlate {

    background-color: #595959;
    color: #fff;
    font-weight: bold;
    padding: 2px 18px;
    width: 100%;
    float: left;
    margin-bottom: 8px;

}
.eachstagedetailcont{
  float:left;
  width:100%;
}
.stagecxontaineach {

    float: left;
    width: 100%;
    border: 1px solid #777;
    margin-bottom: 10px;

}
</style>

<script>
      $(function() {
        $('.historytime').timepicker();
      });
      </script>
      <script>

  $(document).ready(function(){


        $('body').on('change', '#txtleadplannew', function(){

             var leadhistoriid=$(this).val();
             
             $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."ajax/getleadhistorydetails.php"; ?>',
                    
                    data: {leadhistoriid : leadhistoriid},
                    success: function(data){
                      
                      
                      $('#divforshowingleadhistories').html(data);
                     
                    },
                   
                      });

        });

        


      });

</script>

<script>
  
    function demoFromHTML() {




    			
const doc = new jsPDF();
doc.addHTML( document.getElementById("divforprint"),function() {
    doc.save('Leaddetails.pdf');
});
            
                

}
</script>

<?php include('../footer.php'); ?>










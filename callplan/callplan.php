<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

error_reporting(0);


     
         $callplanid=$_GET['id'];
      

        $result = mysql_query("SELECT * FROM tbl_call_plan where call_plan_id='".$callplanid."'",$link);
        $row = mysql_fetch_array($result);

     // $exemployee=explode(',',$row['employee_id']);
     // $exemployee=$row['employee_id'];

?>
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";


?> 


      <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"></h3>
      </div>
      <!-- /.box-header -->
      
     <div class="box-body"> 
     
    
         
     <form onSubmit="return validateMe();" id="callplanhistoryformsubmit" action="" method="post" enctype="multipart/form-data"> 
      
       <input type="hidden" name="leadhisid" id="leadhisid" value="<?php echo $callplanid; ?>"> 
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
      








<!---Stage Ends----->



         <div class="form-group buttonrightclass">
          <?php if($_GET['id'])
          {
            ?>
            <input type="submit" name="submitaddhistory" class="btn btn-primary ouis ppp" value="Update"/>

            <?php

          }else{

            ?>
  <input type="submit" name="submitaddhistory" class="btn btn-primary ouis ppp" value="Add"/>
            <?php
          } ?>
         
        </div>

 </form>

</div>
 



   

  
    
       
    
     







</div>
</div>
</div>
</section>

<?php //} ?>







<script type="text/javascript">
  function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>callplan/callplan.php?id=<?=$_GET['id'] ?>&delid=' + Id;
  }
  }
  $(document).ready(function() {
    $('.js-example-basic-multiple').select2();
});
  
  </script>
  <style>
      .select2-container {

    background: -webkit-gradient(linear, left top, left 25, from(#ecf0f5), color-stop(4%, #dbddde), to(#f6f7f9));
    

}
  </style>
  <script>
      $(function() {
        $('#historytime').timepicker();
      });
      </script>
<?php include('../footer.php'); ?>

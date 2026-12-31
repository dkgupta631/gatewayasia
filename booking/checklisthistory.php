<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$ridd = $_GET['id'];
error_reporting(0);





$booking = mysql_query("SELECT tbl_call_checklist.*,tbl_add_agency.*,tbl_add_employee.* FROM tbl_call_checklist LEFT JOIN tbl_add_agency ON tbl_add_agency.fid=tbl_call_checklist.agency LEFT JOIN tbl_add_employee ON tbl_add_employee.eid=tbl_call_checklist.employee WHERE tbl_call_checklist.call_checklist_id ='".$ridd."' ORDER BY tbl_call_checklist.call_checklist_id DESC");


$getallBuilding = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info where $_g_cmplx_qry");

$allBuildings=array();
while($build=mysql_fetch_object($getallBuilding))
{
  
  $allBuildings[]=$build;
}

$checkcomplex='0';
     $checksubdivision='0';
     $checkunit='0';
     
         $leadhisid=$_GET['leadid'];
      

        $result = mysql_query("SELECT * FROM tbl_checklist_history where checlist_his_id='".$_GET['leadid']."'",$link);
        $row = mysql_fetch_array($result);
        
         
     // $exemployee=explode(',',$row['employee_id']);
     // $exemployee=$row['employee_id'];

?>
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
    $sqlx= "DELETE FROM `tbl_checklist_history` WHERE checlist_his_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }

?> 
<section class="content-header">
  <h1>Manage Lead History</h1>
<?php while($rows = mysql_fetch_array($booking)){ 
        $bokookingstatustype= $rows['lead_status'];  
         $exemployee= $rows['lead_employee'];   
  ?>
                      <div class="buttoncontainerforviewleeddet">
                                              
                                              
                                                      
                                                    <?php if($row['history_status']=='suspended'){ ?>
                                                      <button id="leadhistoriessuspendbutton" class="btn btn-success" type="button" data-statusval="active">
                                                        Activate Lead History
                                                    </button>
                                                   <?php }elseif($row['history_status']=='active'){ ?>

                                                    <button id="leadhistoriessuspendbutton" class="btn btn-danger" type="button" data-statusval="suspended">
                                                        Suspend Lead History
                                                    </button>

                                               <?php     }


                                                    ?>
                                                    
                                          

    </div> 


  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Manage Lead History</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> 
  </div>
  
</section>

  <link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">


    <!-- <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script> -->
  <script type="text/javascript" src="<?php echo WEB_URL; ?>assets/js/jquery.timepicker.js"></script>
  <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>assets/css/jquery.timepicker.css" />
  <script type="text/javascript" src="<?php echo WEB_URL; ?>assets/lib/bootstrap-datepicker.js"></script>
  <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>assets/lib/bootstrap-datepicker.css" />
  <script type="text/javascript" src="<?php echo WEB_URL; ?>assets/lib/site.js"></script>
  
<!--   <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>assets/lib/site.css" /> -->


<style>

</style>
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
     <div id="errohistoryleadmessage">
          </div>  
    <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>

            <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
            <?php echo "Deleted information Sucessfully"?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
      </div>
      
   
    
        <div class="box-body leadbox">


          



          <div class="form-group">
            <label>
              Name :
            </label>
            <label>
              <?php echo $rows['checklist_salutation'].' '.$rows['checklist_name']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Status :
            </label>
            <label>
              <?php 
                if($rows['checklist_status']=='active'){
                  echo '<span class="label label-success">Active</span>';
                }elseif($rows['lead_status']=='suspended'){
                  echo '<span class="label label-danger">Suspended</span>';
                }else{
                   echo '<span class="label label-danger">'.$rows['lead_status'].'</span>';
                }

               ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Address :
            </label>
            <label>
              <?php echo $rows['address']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Contact Number :
            </label>
            <label>
              <?php echo $rows['checklist_contact_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Alternate contact No :
            </label>
            <label>
              <?php echo $rows['checklist_alter_mobile']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Email :
            </label>
            <label>
              <?php echo $rows['checklist__email']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Agent :
            </label>
            <label>
              <?php echo $rows['floor_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
             Assigned employee :
            </label>
            <label>
              <?php echo $rows['e_name']; ?>
            </label>
          </div>
          

          </div>
                  
                
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
          </div>
          </section>

      

<?php //if($rows['lead_status']!='4'){ ?>
      <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"></h3>
      </div>
      <!-- /.box-header -->
      
     <div class="box-body"> 
     
    
         
     <form onSubmit="return validateMe();" id="checklisthistoryformsubmit" action="" method="post" enctype="multipart/form-data"> 
      <input type="hidden" name="txtleadid" value="<?php echo $ridd; ?>">


      <div class="form-group">
                                <label for="txtchecklistname" ><span style="color:red;">*</span>Name :</label>
                                  <input class="form-control" type="text" name="txtchecklistname" value="<?php echo $row['checklisthistory_name']; ?>">
                              
             </div> 

       <div class="form-group">
          <label for="txtchecklisthistory_company" ><span style="color:red;"></span>Company :</label>
            <input class="form-control" type="text" name="txtchecklisthistory_company" value="<?php echo $row['checklisthistory_company']; ?>">
                              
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
            <input class="form-control" type="date" name="historydate" value=<?php echo $row['history_date'];  ?>>
        
       </div> 
   
    
     
    </article>
       
      <div class="form-group">
            <label for="ddlbuilding">Complex :</label>
            <select onchange="getUnitReport(this.value)" name="complex" id="complex" class="form-control">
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
            <select class="form-control" onchange="getUnitReport(this.value)" name="ddlFloorNo" id="ddlFloorNo" class="form-control">
              <option value="">--Select--</option>
              <?php 
              if($row['histor_building']!=''){
            $result_floor = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$row['histor_building']."'  order by tbl_building_floor.building_floor_id ASC",$link);
          while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if(gw_eq($row['history_floor'] , $row_floor['building_floor_id'])){echo 'selected';}?> value="<?php echo $row_floor['building_floor_id'];?>"><?php echo $row_floor['floor_no'];?></option>
              <?php } } ?>
            </select>
          </div>
          
          
          
          <div class="form-group">
            <label for="ddlUnitNo">Unit :</label>
            <select name="ddlUnitNo" id="ddlUnitNo" class="form-control">
              <option value="">--Select--</option>
              <?php 
              if($row['history_unit']!=''){
            $result_unit = mysql_query("SELECT * FROM tbl_add_unit WHERE building_floor_id='".$row['history_floor']."' order by uid ASC",$link);
          while($row_unit = mysql_fetch_array($result_unit)){?>
              <option <?php if(gw_eq($row['history_unit'] , $row_unit['uid'])){echo 'selected';}?> value="<?php echo $row_unit['uid'];?>"><?php echo $row_unit['unit_no'];?></option>
              <?php } } ?>
            </select>
          </div>
          
          
          <div class="statuschangeupdate">
          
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

        <p >Note : Once Lead plan is confirmed, then please Check contract moduule to generate the contract.</p>
 
     </div>


         

          </div>
        </div>








<!---Stage Ends----->


       <input type="hidden" name="leadhisid" id="leadhisid" value="<?php echo $_GET['leadid'] ?>">

      

         <div class="form-group buttonrightclass">
          <?php if($_GET['leadid'])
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



</div>
 



   

  
    
       
    
      </form>






<div>
       
        
      
      <!-- /.box-body -->
    <!-- /.box -->
</div>
</div>
</div>
</div>
</section>

<?php //} ?>





<?php } ?>
<script type="text/javascript">
  //apply active-classes to submenu-ebene1


// function stagebuild(){
//   var stagevalue=$('[name=txtstage]').val();
//    $.ajax({
//           type: 'POST',
//           url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
          
//           data: {stagevalue : stagevalue},
//           success: function(data){
//             $('#firstcontents').html(data);
           
//           },
         
//             });
// }



$(".link").click(function() {
  $(".active").toggleClass("inactive active");
  $(this).addClass("active").removeClass("inactive");
});

//apply active-classes to submenu-ebene2
$(".submenu-ebene2 > li.inactive-ebene2").click(function (e) {
  $(".active-ebene2").toggleClass("inactive-ebene2 active-ebene2");
  $(this).addClass("active-ebene2").removeClass("inactive-ebene2");
});

// submenu-ebene1 toggle
$(".submenu li").click(function (e) {
  $(this).next("li").children(".submenu-ebene2").slideToggle();
});

// submenu-ebene2 toggle
$(".submenu-ebene2 li").click(function () {
  $(this).next("li").children(".submenu-ebene3").slideToggle();
});




//toggle submenu-ebene1
$("submenu-ebene1").on("click", function() {
    $(this).siblings(".active").slideToggle();
});

//toggle submenu-ebene2
$("submenu-ebene2 li").on("click", function() {
    $(this).siblings(".active-ebene2").slideToggle();
});

$('.entity').click(function() {
    var checked = $(this).is(':checked');

 var complex = [];
            $.each($("input[name='complex']:checked"), function(){            
                complex.push($(this).val());
            });
var subdivision = [];
            $.each($("input[name='subdivision']:checked"), function(){            
                subdivision.push($(this).val());
            }); 
 var unit = [];
            $.each($("input[name='unit']:checked"), function(){            
                unit.push($(this).val());
            });  


            var joincomplex = complex.join(", ");
            var joinfloor = subdivision.join(", ");
             var joinunit = unit.join(", ");


$("#entitycomplex").val(joincomplex);
$("#entitydivision").val(joinfloor);
$("#entityunit").val(joinunit);
        //   var entitydata=joincomplex+"|"+joinfloor+"|"+joinunit;
  /// alert(entitydata);
            //var myJsonString = JSON.stringify(complex);
           // alert(myJsonString)
           /* var leadhisid=$("#leadhisid").val();
        $.ajax({
                type:'POST',
                url:'ajax_employeelead_entity.php?id='+leadhisid,
                data:{'entitycomplex': joincomplex,
                      'entitydivision': joinfloor,
                      'entityunit': joinunit},
                      success: function(data){
                          //location.reload();
                          }

                })*/

           //alert(myJsonString);    
           // alert("My favourite sports are: " + complex.join(", "));
           //  alert("My sub sports are: " + subdivision.join(", "));
            //  alert("unit " + unit.join(", "));

  /*  $.ajax({
        type: "POST",
        url: myUrl,
        data: { checked : checked },
        success: function(data) {
            alert('it worked');
        },
        error: function() {
            alert('it broke');
        },
        complete: function() {
            alert('it completed');
        }
    });*/
});
</script>
<script type="text/javascript">
  function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>booking/checklisthistory.php?id=<?=$_GET['id'] ?>&delid=' + Id;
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

.statuschangeupdate {
    float: left;
    width: 100%;
    border: 1px solid #b1b1b1;
}
.statuschangeupdate p {
    float: left;
    padding-left: 10px;
}
  </style>
  <script>
      $(function() {
        $('#historytime').timepicker();
      });
      </script>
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



         $('body').on('click', '#leadhistoriessuspendbutton', function(){
          $(this).attr('disabled','');
          var statustochange=$(this).attr('data-statusval');
          
          //exit();
          var leadhisid = '<?php echo $_GET['leadid']; ?>';
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/suspendleadhistory.php"; ?>',
          
          data: {leadhisid : leadhisid, statustochange:statustochange},
          success: function(data){
            location.reload();
           
          },
         
        });
        });




      });

</script>
<?php include('../footer.php'); ?>

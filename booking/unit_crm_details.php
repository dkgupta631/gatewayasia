<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

error_reporting(0);




//$booking = mysql_query("SELECT tbl_leads.*, tbl_add_employee.* FROM tbl_leads INNER JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_leads.lead_employee WHERE tbl_leads.lead_id ='".$ridd."' ORDER BY tbl_leads.lead_id DESC");

   $unitid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
      $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid='".$unitid."' and $_g_cmplx_qry",$link);
      //$unitsingle=mysql_fetch_object($result_all_unit_array);




?>

<section class="content-header">
  <h1>CRM Details</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">CRM Details</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<?php while($rows = mysql_fetch_array($result_all_unit_array)){ 
    
  ?>
  <link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
<style>

</style>
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
     

           
  
    
    <h4 style="font-weight:600;">Unit Details:</h4>
    <div class="box box-info">
        <div class="box-body">
          <div class="form-group">
            <label>
              Building :
            </label>
            <label>
              <?php echo $rows['name']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Sub Division :
            </label>
            <label>
              <?php echo $rows['floor_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Unit :
            </label>
            <label>
              <?php echo $rows['unit_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Unit Type  :
            </label>
            <label>
              <?php echo $rows['unit_booking_type']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Unit code :
            </label>
            <label>
              <?php echo $rows['unitcode']; ?>
            </label>
          </div>
          </div>

              </div>
<?php
 $activecontid = mysql_query("SELECT tbl_contract.* FROM tbl_contract WHERE tbl_contract.contract_entity_id='".$unitid."' AND tbl_contract.c_status != '3' AND tbl_contract.contract_checkin <= CURDATE() AND tbl_contract.contract_check_out >= CURDATE() ORDER BY tbl_contract.contract_checkin DESC, tbl_contract.contract_id DESC LIMIT 1");
         $activerowcont = mysql_fetch_array($activecontid);
 ?>

               <?php if($activerowcont['contract_id']!=null){  ?>

                    <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $activerowcont['contract_id']; ?>" data-original-title="View Contract">View Contract</a>
               <?php }
               else {
               ?>
<a class="btn btn-danger" data-toggle="tooltip"  href="" data-original-title="No Contract">No Contract</a>
               <?php
               } ?>
 
  <a class="btn btn-primary" data-toggle="tooltip" target="_blank" href="#" data-original-title="View Bills">View Bills</a>
            </div>
          </div>
          </section>
<?php } ?>


<section class="content">
<!-- Full Width boxes (Stat box) -->
<h4 style="font-weight:600;">Unit Lead History:</h4>
<div class="row">
  <div class="col-xs-12">
           
    <div class="box box-info">

      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              
              <th>Date</th>
              <th>Lead Ref.no</th>
              <th>Lead Name</th>
              <th>Lead Type</th>
              <th>View Contract</th>
              <th>View Bills</th>
            
              
            </tr>
          </thead>
          <tbody>
    <?php


      $resulthis = mysql_query("SELECT history_date, lead_ref_no, lead_name, lead_type, lead_id FROM (
        SELECT h.history_date, l.lead_ref_no, l.lead_name, l.lead_type, l.lead_id
        FROM tbl_lead_history h
        LEFT JOIN tbl_leads l ON l.lead_id = h.history_lead_id
        WHERE FIND_IN_SET('".$unitid."', h.floor_details)
        UNION ALL
        SELECT c.contract_created_date AS history_date, cl.checklist_lead_id AS lead_ref_no,
          COALESCE(NULLIF(cl.checklist_name, ''), cl.guest_name) AS lead_name,
          cl.deal_type AS lead_type, cl.call_checklist_id AS lead_id
        FROM tbl_contract c
        LEFT JOIN tbl_checklist_history ch ON ch.checlist_his_id = c.contract_booking_id
        LEFT JOIN tbl_call_checklist cl ON cl.call_checklist_id = ch.checklist_forin_id
        WHERE c.contract_entity_id = '".$unitid."'
      ) AS unit_lead_history ORDER BY history_date DESC, lead_id DESC");

       while($rowhis = mysql_fetch_array($resulthis)){
        
          $contid = mysql_query("SELECT c.* FROM tbl_contract c LEFT JOIN tbl_checklist_history ch ON ch.checlist_his_id = c.contract_booking_id WHERE c.contract_entity_id='".$unitid."' AND ch.checklist_forin_id='".(int)$rowhis['lead_id']."' ORDER BY c.contract_checkin DESC, c.contract_id DESC LIMIT 1");
         $rowcont = mysql_fetch_array($contid);

        ?>
            <tr>
              <td><?php echo $rowhis['history_date']; ?></td>
              <td><?php echo $rowhis['lead_ref_no']; ?></td>
              <td><?php echo $rowhis['lead_name']; ?></td>
               <td><?php echo $rowhis['lead_type']; ?></td>
                <td>
                  <?php if(!$rowcont || $rowcont['contract_id']==null){ echo "Not Generated"; ?>

                      

               <?php } ?>
               <?php if($rowcont['contract_id']!=null){  ?>

                    <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $rowcont['contract_id']; ?>" data-original-title="View Contract">View Contract</a>
               <?php } ?>
                  
                </td>
                 <td><a class="btn btn-primary" data-toggle="tooltip" target="_blank" href="#" data-original-title="View Bills">View Bills</a></td>
              
             
             
            </tr>
            <?php } ?>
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




<script type="text/javascript">
  //apply active-classes to submenu-ebene1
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
    window.location = '<?php echo WEB_URL;?>booking/lead_history.php?id=<?=$_GET['id'] ?>&delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>

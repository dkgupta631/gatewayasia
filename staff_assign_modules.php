<?php
include('header.php');

error_reporting(0);

if($_SESSION['login_type'] == 15){
   include('footer.php');
   
}else{

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_admin_dashboard.php');
/*count all sector for dashboard*/


$addinfo_accs = 'none';



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_GET['spid'])) {
    $staff_id = (int)$_GET['spid'];
    $assign_modules = isset($_POST['assign_modules']) && is_array($_POST['assign_modules'])
        ? $_POST['assign_modules']
        : array();

    /* Replace the complete selection.  Redirecting inside the old loop meant
       only the first checkbox (usually Report) was ever saved. */
    mysql_query("DELETE FROM `staff_assign_modules` WHERE user_id = " . $staff_id, $link);

    foreach (array_unique($assign_modules) as $assign_module) {
        $assign_module = mysql_real_escape_string(trim($assign_module), $link);
        if ($assign_module !== '') {
            mysql_query("INSERT INTO `staff_assign_modules`(`user_id`,`module_name`) VALUES ('" . $staff_id . "','" . $assign_module . "')", $link);
        }
    }

    /*
     * The legacy application checks page permissions by login_type, whereas
     * this screen stores selections per staff member.  Give every staff
     * member a dedicated generated role and refresh only that role's
     * privileges.  This keeps Joseph's access independent from any other
     * staff member who happens to have the Administrator role.
     */
    $permission_role_id = 0;
    $permission_role_name = mysql_real_escape_string('Staff Permission - ' . $staff_id, $link);
    $permission_role_result = mysql_query("SELECT role_id FROM roles WHERE role_name = '" . $permission_role_name . "' LIMIT 1", $link);
    if ($permission_role_result && ($permission_role = mysql_fetch_assoc($permission_role_result))) {
        $permission_role_id = (int)$permission_role['role_id'];
    }

    if ($permission_role_id <= 0) {
        mysql_query("INSERT INTO roles (role_name, is_active) VALUES ('" . $permission_role_name . "', 1)", $link);
        $permission_role_id = (int)mysql_insert_id($link);
    }

    if ($permission_role_id > 0) {
        mysql_query("DELETE FROM privileges WHERE user_type = " . $permission_role_id, $link);

        $module_groups = array(
            'Complex' => array('Complex'),
            'CRM - Rental' => array('Leads', 'Contract', 'Contract Templates', 'Lead Source', 'Lead Status', 'Lead Type', 'Utility', 'Lead Stage Types', 'Lead Sub Types', 'Lead Objection Types', 'Lead Requirement Types', 'Lead Customer Purpose Types', 'Lead Location Types', 'Invoice', 'Receipt', 'Adjustment Receipt', 'Deposit History', 'Discperancy  Records'),
            'PM(Property Management)' => array('PM-Category', 'PM-Sub Category', 'PM-Parking Slot', 'PM-Asset Management', 'Complex', 'Sub Division', 'Sub Division Settings', 'Unit', 'Unit Profiles', 'Unit Directions', 'Unit Types'),
            'Biller Module' => array('Biller', 'Bill', 'Biller Profiles', 'Tax Settings', 'Payment Types', 'Payment Modes', 'Invoice', 'Receipt', 'Void Invoice', 'Adjustment Receipt', 'Deposit History'),
            'User Account Management' => array('Roles', 'Staff Users', 'Employee Management', 'Owner Management', 'Renter Management', 'Member Management', 'Employee Position'),
            'Agency' => array('Agency'),
            'Complaints' => array('Complaints'),
            'Maintenance' => array('Tickets', 'Ticket History', 'Maintenance Staff Users', 'Service Types', 'WO Items', 'Work Orders', 'PM-Asset Management', 'Asset Types', 'Vendor Types', 'Vendors', 'Type of Service'),
            'Concierge Management' => array('Security Types', 'Security Action Types', 'Security Staff Users', 'Security Module', 'Security History', 'Guest Request', 'Parking Types', 'Parking Rates', 'Concierge Parking Slots', 'Parkings'),
            'House Keeping Management' => array('House Keeping Status', 'House Keeping', 'House Keeping Staff Users', 'HKRS Service Types', 'HKRS Staff Assign', 'HKRS Calender View', 'HKRS Timeslot'),
            'Operation' => array('Project Stage', 'Project Task', 'Contractor', 'Project Staff', 'Work Flow', 'Job Card', 'Project Quotations')
        );

        $permission_module_names = array();
        foreach ($assign_modules as $assign_module) {
            if ($assign_module == 'Report') {
                $report_modules = mysql_query("SELECT module_name FROM modules WHERE module_name LIKE '%Report%'", $link);
                while ($report_module = mysql_fetch_assoc($report_modules)) {
                    $permission_module_names[] = $report_module['module_name'];
                }
            } elseif (isset($module_groups[$assign_module])) {
                $permission_module_names = array_merge($permission_module_names, $module_groups[$assign_module]);
            }
        }

        foreach (array_unique($permission_module_names) as $permission_module_name) {
            $permission_module_name = mysql_real_escape_string($permission_module_name, $link);
            $permission_module_result = mysql_query("SELECT module_id FROM modules WHERE module_name = '" . $permission_module_name . "' LIMIT 1", $link);
            if ($permission_module_result && ($permission_module = mysql_fetch_assoc($permission_module_result))) {
                mysql_query("INSERT INTO privileges (user_type, module, `list`, `add`, `edit`, `view`, `delete`, status) VALUES (" . $permission_role_id . ", " . (int)$permission_module['module_id'] . ", 1, 1, 1, 1, 1, 1)", $link);
            }
        }
    }

    $rurl = WEB_URL . "setting/staff_users.php?m=add";
    header('Location: ' . $rurl);
    exit;
}

if(isset($_GET['spid']))
{
        
        $sqlcheckreport = "SELECT * FROM staff_assign_modules WHERE user_id = " . intval($_GET['spid']) . " ORDER BY id DESC";
        $sqlcheckreportResult = mysql_query($sqlcheckreport, $link);
        
        if (!$sqlcheckreportResult) {
            die('Invalid query: ' . mysql_error());
        }

        $resultReportArray = array();
        
        while ($row = mysql_fetch_assoc($sqlcheckreportResult)) {
            $resultReportArray[] = $row['module_name'];
        }
        
        // echo "<pre/>";
        // print_r($resultReportArray);
        // die();
      
}

if(isset($_SESSION['objLogin']['user_id']))
{
        
        $sqlcheckreport = "SELECT * FROM developer_assign_modules WHERE user_id = " . intval($_SESSION['objLogin']['user_id']) . " ORDER BY id DESC";
        $sqlcheckreportResult = mysql_query($sqlcheckreport, $link);
        
        if (!$sqlcheckreportResult) {
            die('Invalid query: ' . mysql_error());
        }

        $reports = array();
        
        while ($row = mysql_fetch_assoc($sqlcheckreportResult)) {
            $reports[] = $row['module_name'];
        }
        
        // echo "<pre/>";
        // print_r($reports);
        // die();
      
}

// "All Templates" sidebar menu (templates/all_templates.php): offered for every staff member.
if (!isset($reports)) $reports = array();
if (!in_array('All Templates', $reports, true)) $reports[] = 'All Templates';

?>
<!-- Content Header (Page header) -->
      <style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
.dashboard-back-btn-bx a{
    width: 55%;
    height: 100% !important;
    border-radius: 50%;
    background-color: #cb4d4d;
    color: #fff;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;

}
.input-main{
padding: 20px;
border-radius: 5px;
background-color: rgb(62 97 140);
border: 2px solid #fff;


}
.dash-inp-bx input{
    border-radius: unset;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #fff;
}
.dash-upload-img-bx{
    height: 180px;
    width: 140px;
    background: #fff;
    padding: 5px;
}
.dash-upload-img-bx img{
    width: 100%;
    height: 80%;
    object-fit: cover;
}
#file-input {
    display: none;
  }

  #file-input-label {
    background:#375d6e;
  border-radius: 6px;
  border: none;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  font-size: 100%;
  height: 37px;
  line-height: 1.15;
  margin: 8px 0 0;
  outline: none;
  overflow: hidden;
  padding: 0 25px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  }
  .dash-upload-btn-bx{
    /* width: 200px; */
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
  }
  .dash-upload-btn-bx-btn{
    border: none !important;
    outline: none !important;
    padding:8px 15px !important;
    background: rgb(62 97 140) !important;
    color: #fff !important;
    border-radius: 2px !important;
    font-weight: 600 !important;
  } 
  .tble-cstm tr th{
    background-color: rgb(62 97 140) ;
    color: #fff;
  }
  .table-header{
    width: 100%;
    height: 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid rgb(62 97 140);
    background-color: rgb(62 97 140));
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 10px;
  }
  .table-btn-grp button{
    border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #fff;
    color: rgb(50, 85, 128);
    font-weight: 600;
    border-radius: 5px;
    margin-left: 10px;
  }
  .table-search{
    display: flex;
    justify-content: center;
    align-items: center;
    
  }
  .table-search input{
    border-radius: 20px;
  }
  .table-search label{
    font-size: 13px ;
    font-weight: 700;
    margin-right:10px;
    color: #fff;
  }
  .bdr-0{
      border:none !important;
  }
  .rw-dsh-upld{
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap:wrap;
      gap:10px;
      padding:20px;
  }
  .model-detail-title{
      font-weight:600;
      color:#222;
      position:relative;
      
  }
  .model-detail-title::before{
      content:'';
      width:50px;
      height:3px;
      background:#364978 ;
      position:absolute;
      left:46%;
      bottom:-13px;
      
      
  }
        div.dt-buttons {
    position: relative;
    float: left;
    margin: 30px 0;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    margin: 30px 0;
}
.row-model-cstm{
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    align-items:flex-start;
}
.row-model-cstm input , .row-model-cstm select{
    height:38px;
}
.sub-btn-2{
    border:none;
    outline:none;
    padding:7px 25px ;
    border-radius:30px;
    background:#364978 ;
    color:#fff;
    margin-top:150px !important;
}
 .sub-btn{
       border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #cb4d4d !important;
    color: #fff !important;
    font-weight: 600;
    border-radius: 5px !important;
  }

.complex-inp{
    padding:15px;
    margin-top:25px;
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    align-items:flex-start; 
    background: rgb(62 97 140) !important;
    border-radius:4px;
}
.complex-inp input[type="checkbox"] {
  width:14px;
  height:14px;
  background-color:transparent !important;
  border:1px solid #fff;
  
  
}
.complex-inp-bx{
    display:flex;
    justify-content:center;
    align-items:center;
    flex-wrap:wrap;
    gap:7px;
    color:#fff;
    font-size:13px;
    font-weight:600;
    text-transform:capitalize;
    letter-spacing:0.5px;
}
.content-wrapper{
    min-height:100vh !important;
}


    </style>
 
<section>
    
        <section class="content-header">
        <h1 style="margin-left:40px;">Staff Assign Modules</h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active"><a href="<?php echo WEB_URL ?>setting/setting.php">Settings</a></li>
            <li class="active">Satf Assign Modules</li>
        </ol>
        <div class="topbackplusadd">
            <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php"
               data-original-title="Back"><i class="fa fa-reply"></i></a>
        </div>
    </section>
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title">Staff Assign Reports</h3>
                </div>
                <?php
                
                  
                  
                
                    //  $reports = [
                    //         "Dashboard",
                    //         "PM(Property Management)",
                    //         "Complex",
                    //         "CRM - Rental",
                    //         "CRM - Hotel",
                    //         "Operation",
                    //         "House Keeping Management",
                    //         "Laundry Management",
                    //         "Complaints",
                    //         "Maintenance",
                    //         "Concierge Management",
                    //         "Accounts Module",
                    //         "Biller Module",
                    //         "Rate Plan Module",
                    //         "User Account Management",
                    //         "Management Committee",
                    //         "Agency",
                    //         "Report"
                            
                    //     ];
                        
                        
               
                ?>
                <form action="staff_assign_modules.php?spid=<?php echo $_GET['spid']?>"  method="post" enctype="multipart/form-data" style='padding:5px 25px;'>
                    <div class="box-body bdr-0" style="display:flex; justify-content:flex-start; flex-wrap:wrap; margin-top:30px;">
                        <?php
                           foreach($reports as $report)
                           {
                         
                        ?>
                        <label style="display:flex; align-items:center; gap:5px; width:25%;font-size:16px !important;"><input style="color: #fff !important; font-size: 14px !important; margin:0;" type="checkbox" name="assign_modules[]" value="<?php echo $report;?>" <?php if (in_array($report, $resultReportArray)) { echo 'checked';  }  ?>><?php echo $report?></label> &nbsp; &nbsp;<br><br>
                        <?php }?>
                    </div>

                    <button type="submit" style="margin-top:20px;">  Submit</button>
                </form>
          </div>
        </div>
</section>

<script>
  $( "#dropdown" ).select2();
  $( function() {
    
    $( "#slider-range" ).slider({
      range: true,
      min: <?php echo $minprices ?>,
      max: <?php echo $maxprices ?>,
      values: [<?php echo $minprices ?>, <?php echo $maxprices ?> ],
      slide: function( event, ui ) {
        $( "#amount" ).html( "$" + ui.values[ 0 ] + " - $" + ui.values[ 1 ] );
        searchresults();
      }
    });
    $( "#amount" ).html( "$" + $( "#slider-range" ).slider( "values", 0 ) +
      " - $" + $( "#slider-range" ).slider( "values", 1 ) );

  } );


</script>

<script type="text/javascript">
    var usr_table=$('.usr_table').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

    $('#srh_complex').on( 'change', function () {
      // alert(this.value);
        usr_table
            .columns( 1 )
            .search( this.value )
            .draw();
    } );

    /*$('.gj_sv_srh_complex').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_srh_unit_profie').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_srh_unit_status').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_date').on( 'change', function () {
      $(this).closest('form').submit();
    } );*/


    /*$('.gj_ov_srh_complex').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_ov_date').on( 'change', function () {
      $(this).closest('form').submit();
    } );*/
</script>

<?php if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Stay_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Stay_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Stay_View_id").addClass("active");
  </script>
<?php } else if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Status_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Status_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Status_View_id").addClass("active");
  </script>
<?php } else if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Occupancy_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Occupancy_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Occupancy_View_id").addClass("active");
  </script>
<?php } ?>

<script>
  $('body').on('click', '.gj_ovw_prnt', function(){
    var printContents = document.getElementById('gj_occp_vw_sec').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#stv_srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#stv_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#stv_srh_sub_divis', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#stv_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#stv_srh_complex').val()) {
      var buildid = $('#stv_srh_complex').val();
      var floor = $('.gj_stv_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#stv_srh_sub_divis').html(data);
          
          if($('.gj_stv_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_stv_srh_sub_divis_hdn').val();
            var unit = $('.gj_stv_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#stv_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#sv_srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#sv_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#sv_srh_sub_divis', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#sv_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#sv_srh_complex').val()) {
      var buildid = $('#sv_srh_complex').val();
      var floor = $('.gj_sv_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#sv_srh_sub_divis').html(data);
          
          if($('.gj_sv_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_sv_srh_sub_divis_hdn').val();
            var unit = $('.gj_sv_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#sv_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#ov_srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#ov_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#ov_srh_sub_divis', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#ov_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#ov_srh_complex').val()) {
      var buildid = $('#ov_srh_complex').val();
      var floor = $('.gj_ov_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#ov_srh_sub_divis').html(data);
          
          if($('.gj_ov_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_ov_srh_sub_divis_hdn').val();
            var unit = $('.gj_ov_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#ov_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $('body').on('click', '.gj_ovm_send', function(){
      if($('.gj_ov_mail').val()) {
        var mail = $('.gj_ov_mail').val();

        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/mail_send_occupancy_view.php"; ?>',
          
          data: {mail : mail, type : 'mail_send_occupancy_view'},
          dataType:"json",
          success: function(data){
            if(data == 1) {
              alert('Mail Send successfully!');
              $('.gj_ov_mail').val('');
            } else {
              alert('Mail Send failed!');
            }    

            $('#gj_ov_mail_pop').modal('hide');
          },     
        });
      }
  });
</script>


<!-- /.content -->
<?php include('footer.php'); ?>

<?php } ?>


<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
include('config.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
$page_name = "ads_category";
$msg='';
$id=$_GET['id'];

?>

<section class="content">

        <div class="sr_cl_tab table-responsive box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            <table class="table table-bordered table-striped sr_grp_table" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Event Code</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Venue</th>
                        <th>User</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                  <?php 
                    $data=mysql_query("SELECT * FROM events WHERE id='$id'", $link);
                    $i=1;
                    while($result=mysql_fetch_array($data)){
                      $group=$result['group_name'];
                  ?>
                  <tr>
                      <td><?php echo $i++; ?></td>
                      <td><?php echo $result['code']; ?></td>
                      <td><?php echo $result['title']; ?></td>
                      <td><?php echo $result['type']; ?></td>
                      <td><?php echo $result['s_date']; ?></td>
                      <td><?php echo $result['e_date']; ?></td>
                      <td><?php echo $result['venue']; ?></td>
                      <td><?php echo $user= $result['user']; ?></td>
                      <td><?php echo $result['status']; ?></td>
                  </tr>
                  <?php }?>
                   
                </tbody>
            </table>
        </div>
        <div class="sr_cl_tab table-responsive box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; margin-top:15px; ">
            <table class="table table-bordered table-striped sr_view_table" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact No</th>
                    </tr>
                </thead>
                <tbody>
                  <?php 
                  if($user=='all'){
                    $row= mysql_query("SELECT * FROM tbl_call_checklist WHERE checklist__email IS NOT NULL ", $link);
                    $i=1;
                    while($result=mysql_fetch_array($row)){?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $result['checklist_salutation']." ".$result['checklist_name']; ?></td>
                        <td><?php echo $result['checklist__email']; ?></td>
                        <td><?php echo $result['checklist_contact_no']; ?></td>
                    </tr>
                  <?php }
                  } else if($user=='staff'){
                   $row= mysql_query("SELECT * FROM staff WHERE s_email IS NOT NULL ", $link);
                   $i=1;
                   while($result=mysql_fetch_array($row)){?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $result['s_name']; ?></td>
                        <td><?php echo $result['s_email']; ?></td>
                        <td><?php echo $result['s_contact']; ?></td>
                    </tr>
                   <?php  }
                   }else if($user=='group'){ 
                    $row= mysql_query("SELECT * FROM tbl_call_checklist WHERE group_name='$group' ", $link);
                    $i=1;
                    while($result=mysql_fetch_array($row)){?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $result['checklist_salutation']." ".$result['checklist_name']; ?></td>
                        <td><?php echo $result['checklist__email']; ?></td>
                        <td><?php echo $result['checklist_contact_no']; ?></td>
                    </tr>
                  <?php }
                    } ?>
                   
                </tbody>
            </table>
        </div>
</section>

<script>
   $(".msg_class").
</script>
<script>
    function deleteanoun(Id){
            var iAnswer = confirm("Are you sure you want to delete this advertisement ?");
            if(iAnswer){
                window.location = '<?php echo WEB_URL; ?>cms/announcement.php?img_id=' + Id;
            }
        }
</script>

<script>
    $('.sr_grp_table').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
</script>

<script>
    $('.sr_view_table').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
</script>

<script>
    $(document).ready(function () {
        $(document).on("change", "#group_selector", function () {
            var val=$(this).val();
            $.ajax({
                type: "post",
                url: '<?php echo WEB_URL."ajax_group_data.php"; ?>',
                data: {val : val},
                success: function (data) {
                    
                }
            });
        });

    });
</script>

<script>
    $(document).ready(function () {
        $("#all_check").click(function () {
        $(".group_checkbox").prop('checked', $(this).prop('checked'));
    });
    });
</script>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_summer').summernote({
          placeholder: 'Enter Content',
          tabsize: 2,
          height: 200
        });
    });
</script>
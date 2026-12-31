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
$page_name = "manage_mails";
$msg='';

?>



<section class="content">
    
          <div class="sr_cl_tab table-responsive">
              <table class="table table-bordered table-striped sr_grp_table">
                  <thead>
                      <tr>
                          <th>Sl.No</th>
                          <th>Date</th>
                          <th>Receiver Email</th>
                          <th>Subject</th>
                          <th>Message</th>
                          <th>Type</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php 
                      $data=mysql_query('SELECT * FROM emails WHERE status="web" AND id='.$_GET['id'], $link);
                      $i=1;
                      while($result=mysql_fetch_array($data)){
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $result['created_at']; ?></td>
                        <td><?php echo $result['email']; ?></td>
                        <td><?php echo $result['subject']; ?></td>
                        <td><?php echo $result['message']; ?></td>
                        <td><?php echo $result['enquiry']; ?></td>
                        
                    </tr>
                    <?php }?>
                    
                  </tbody>
              </table>
    </div>
</section>

<script>
   $(".msg_class").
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
    $(document).ready(function () {
        $(document).on("change", "#group_selector", function () {
            var val=$(this).val();
            //alert(val);
            $.ajax({
                type: "post",
                url: '<?php echo WEB_URL."ajax_group_data.php"; ?>',
                data: {val : val},
                success: function (data) {
                  //console.log(data);
                    $("#group_body").html(" ");
                    $("#group_body").html(data);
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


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
            
if(isset($_GET['del_id'])){
    $sql="UPDATE `emails` SET `status`='inactive' WHERE id=".$_GET['del_id']; 
    //echo $sql;
    //die();
    $result=mysql_query($sql, $link) or die(mysql_error($link));
    if($result){
      $msg="Mail deleted successfully";
      $url = WEB_URL . 'mails/manage_mail.php';
      header("Location: $url");
    }else{
      $msg="Cannot delete";
      $url = WEB_URL . 'mails/manage_mail.php';
      header("Location: $url");
    }
  
  }
?>



<section class="content">
    <div class="row">
        <div class="col-lg-2 col-md-2 sr_ul_div">
          <ul class="sr_ul_list">
            <li><a href="<?php echo WEB_URL.'mails/create_mail.php'; ?>"><button class="btn btn-primary ">Create Mail</button></a></li>
            <li><a href="<?php echo WEB_URL.'mails/manage_mail.php'; ?>"><button class="btn btn-primary ">Inbox</button></a>
            <span class="badge badge-secondary"><?php 
              $sent_count=mysql_query('SELECT COUNT(id) FROM emails WHERE status="web"');
              while($result=mysql_fetch_array($sent_count)){
                echo $result[0];
              }

            ?></span>
            </li>
            <li><a href="<?php echo WEB_URL.'mails/sent_items.php'; ?>"><button class="btn btn-primary ">Sent Items</button></a>
            <span class="badge badge-secondary"><?php 
              $sent_count=mysql_query('SELECT COUNT(id) FROM emails WHERE status="active"');
              while($result=mysql_fetch_array($sent_count)){
                echo $result[0];
              }

            ?></span>
            </li>
            
            <li><a href="<?php echo WEB_URL.'mails/sent_group.php'; ?>"><button class="btn btn-primary srj_active">Group Inbox</button></a>
            <span class="badge badge-secondary"><?php 
              $sent_count=mysql_query('SELECT COUNT(id) FROM emails WHERE type="group" AND status="web"');
              while($result=mysql_fetch_array($sent_count)){
                echo $result[0];
              }

            ?></span>
            </li>
          </ul>
        </div>
        <div class="col-lg-10 col-md-10">
          <div class="sr_cl_tab table-responsive">
              <table class="table table-bordered table-striped sr_grp_table">
              <label>Search By Date : </label> <input type="date" value="<?php echo gw_date('Y-m-d')?>" id="date_picker"/>
                  <thead>
                      <tr>
                          <th>Sl.No</th>
                          <th>Date</th>
                          <th>Receiver Email</th>
                          <th>Subject</th>
                          <th>Action</th>
                      </tr>
                  </thead >
                  <tbody id="email_body">
                    <?php 
                      $data=mysql_query('SELECT * FROM emails WHERE type="group" AND status="web"', $link);
                      $i=1;
                      while($result=mysql_fetch_array($data)){
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo gw_date('d-m-Y', gw_strtotime($result['created_at'])); ?></td>
                        <td><?php echo $result['email']; ?></td>
                        <td><?php echo $result['subject']; ?></td>
                        <td>  <a class="btn btn-danger" data-toggle="tooltip" onclick="deletegroup(<?php echo $result['id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <a href="<?php echo WEB_URL.'mails/view_mail.php?id='.$result['id']?>" class='btn btn-primary' target="_blank">View</a>
                          </td>
                    </tr>
                    <?php }?>
                    
                  </tbody>
              </table>
          </div>
        </div>
    </div>
                    
</section>

<script>
   $(".msg_class").
</script>
<script>
    function deletegroup(Id){
            var iAnswer = confirm("Are you sure you want to delete this mail ?");
            if(iAnswer){
                window.location = '<?php echo WEB_URL; ?>mails/manage_mail.php?del_id=' + Id;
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
  $(document).ready(function () {
    
    $(document).on("change","#date_picker", function () {
          var val=$(this).val();
           // alert(val);
            $.ajax({
                type: "post",
                url: '<?php echo WEB_URL."ajax_date_filter.php"; ?>',
                data: {val : val},
                success: function (data) {
                  //console.log(data);
                    $("#email_body").html(" ");
                    $("#email_body").html(data);
                }
            });
        });
  });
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
<style>
  .srj_active{
    background-color: green;
    color: white;
  }
</style>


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

<script>
    $(document).ready(function () {
       $(document).on("change", "#select_renter", function () {
         var val=$(this).val();
         if(val=='group'){
            $("#group_selector").removeAttr('disabled');
           
         }else {
          $("#group_selector").attr('disabled', 'disabled');
         }

       });
    });
</script>


<?php 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');

$form_url = WEB_URL . "rate_plan/view_rate_plan.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = implode("','", $his_ststs);

$rate_plan_id='';
$unit_profile_id='';
$rate_type_name='';
$rate_plan_name='';
$base_rate='';
$extra_adult_rate='';
$extra_child_rate='';
$public_holiday='';
$status=1;
$delinfo = 'none';

if(isset($_GET['r_id']) && $_GET['r_id'] != '' && $_GET['r_id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rate Plan'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if($accs_row['delete'] == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `rate_plan` WHERE rate_plan_id = ".$_GET['r_id'];
  mysql_query($sqlx,$link); 

  $delinfo = 'block';
}

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM rate_plan WHERE unit_profile_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $rate_plan_id=$rowcheck['rate_plan_id'];
  $unit_profile_id=$rowcheck['unit_profile_id'];
  $rate_type_name=$rowcheck['rate_type_name'];
  $rate_plan_name=$rowcheck['rate_plan_name'];
  $base_rate=$rowcheck['base_rate'];
  $extra_adult_rate=$rowcheck['extra_adult_rate'];
  $extra_child_rate=$rowcheck['extra_child_rate'];
  $public_holiday=$rowcheck['public_holiday'];
  $status=$rowcheck['status'];
}
?>
<section class="content-header">
  <h1>View Rate Plan</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">View Rate Plan</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> 

    <!-- <a class="btn btn-success gj_vwinv_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a>  -->

</div>
</section>

<section class="content gj_inv_add_edit_sec">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <div class="box-body gj_vwrt_pln_sec" id="gj_vwrt_pln_sec">
            <div class="row text-center">
                <div class="col-md-12">
                    <?php  
                        $profile_name = '------';
                        $up_all_qry = mysql_query("SELECT a.* FROM unit_profiles as a WHERE a.unit_profile_id='$unit_profile_id'");
                        if ($up_all_row = mysql_fetch_array($up_all_qry)) {
                            $profile_name = $up_all_row['profile_name'];
                        }
                    ?>
                    <label class="gj_vw_rt_pln_lbl">Profile Name : <?php echo $profile_name; ?></label>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="box box-info">
                      <div class="box-header">
                        <h3 class="box-title"><?php echo $profile_name; ?></h3>
                      </div>
                      <!-- /.box-header -->
                      

                      <div class="box-body">       
                        <table class="table checklists rt_pln_lists table-bordered table-striped dt-responsive">
                          <thead>
                            <tr>
                              <th>Basic Details</th>
                              <th>Weekly Rates</th>
                              <th>#</th>              
                            </tr>
                          </thead>
                          <tbody id="searchchecklist">
                            <?php
                              $hs_del_qry = '';
                              

                            $result = mysql_query("SELECT a.* FROM rate_plan as a WHERE a.unit_profile_id=".$_GET['id'].$hs_del_qry);
                            
                            while($row = mysql_fetch_array($result)){
                                $holiday_tits = '';
                                if($row['public_holiday']) {
                                    $phds = json_decode($row['public_holiday'], true);
                                    if($phds) {
                                        foreach ($phds as $key => $value) {
                                            $res_phol = mysql_query("SELECT * FROM public_holidays WHERE pub_holid_id =".$value,$link);
                                            if($phol = mysql_fetch_array($res_phol)) {
                                                if($phol['pub_title']) {
                                                    $holiday_tits.=$phol['pub_title'].', ';
                                                }
                                            }
                                        }
                                    }
                                }
                            ?>
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Rate Type Name : <?php echo $row['rate_type_name']; ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Rate Plan Name : <?php echo $row['rate_plan_name']; ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Base Rate : $ <?php echo number_format((float)$row['base_rate'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Extra Adult Rate : $ <?php echo number_format((float)$row['extra_adult_rate'], 2, '.', ','); ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Extra Child Rate : $ <?php echo number_format((float)$row['extra_child_rate'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Public Holiday Rate : $ <?php echo number_format((float)$row['pub_holid_rate'], 2, '.', ','); ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Public Holiday : <?php echo $holiday_tits; ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Status : 
                                                <?php  
                                                  if($row['status'] == 1) {
                                                    echo 'Active';
                                                  } else {
                                                    echo 'Deactive';                    
                                                  }
                                                ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Sunday : $ <?php echo number_format((float)$row['sunday_rate'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Monday : $ <?php echo number_format((float)$row['monday_rate'], 2, '.', ','); ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Tuesday : $ <?php echo number_format((float)$row['tuesday_rate'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Wednesday : $ <?php echo number_format((float)$row['wednesday_rate'], 2, '.', ','); ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Thursday : $ <?php echo number_format((float)$row['thursday_rate'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Friday : $ <?php echo number_format((float)$row['friday_rate'], 2, '.', ','); ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Saturday : $ <?php echo number_format((float)$row['saturday_rate'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                        </div>
                                    </div>
                                </td> 

                                <td>
                                    <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteRatePlan(<?php echo $row['rate_plan_id']; ?>, <?php echo $row['unit_profile_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                                </td> 
                            </tr>
                            <?php } mysql_close($link); ?>
                          </tbody>
                        </table>
                     
                      </div>
                      <!-- /.box-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>


<style>
  input,select,textarea{
    width: 100%;
  }

</style>


<script type="text/javascript">
    function deleteRatePlan(Id, up){
        var iAnswer = confirm("Are you sure you want to delete this rate plan ?");
      if(iAnswer){
        window.location = '<?php echo WEB_URL; ?>rate_plan/view_rate_plan.php?r_id=' + Id +'&id=' + up;
      }
    }
</script>



<script type="text/javascript">
    $('body').on('click', '.gj_vwinv_print', function(event){
        var printContents = document.getElementById('gj_vwrt_pln_sec').innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;

        /*w=window.open();
        w.document.write($('.gj_vwrt_pln_sec').html());
        w.print();
        w.close();*/
    });
</script>

<?php if(isset($_GET['pdf'])){ ?>
    <script>
        $( document ).ready(function() {
            pdfgenerates();
        });
    </script>
<?php } ?>

<script>
    function pdfgenerates() {          
        const doc = new jsPDF('p', 'mm', [297, 210]);

        doc.addHTML( document.querySelector('.gj_vwrt_pln_sec'),function() {
            doc.save('invoice.pdf');
        });  
    }

    $( document ).ready(function() {
      setTimeout(function() {
          $("#me").hide(700);
          $("#you").hide(700);
          $("#me_void").hide(700);
      }, 7000);

        var tablecheck=$('.rt_pln_lists').DataTable( {
            dom: 'Bfrtip',
            buttons: [
              'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true,
            
        } );

        $('#inv_no_filter').on( 'keyup', function () {
            tablecheck
                .columns( 0 )
                .search( this.value )
                .draw();
        } );

        $('#inv_date_filter').on( 'change', function () {
            var d = new Date(this.value),
            month = '' + (d.getMonth() + 1),
            day = '' + d.getDate(),
            year = d.getFullYear();

            if (month.length < 2) 
                month = '0' + month;
            if (day.length < 2) 
                day = '0' + day;

            var fd = [day, month, year].join('-');

            // alert(fd);

            tablecheck
                .columns( 1 )
                .search( fd )
                .draw();
        } );

    });
</script>

<?php include('../footer.php'); ?>

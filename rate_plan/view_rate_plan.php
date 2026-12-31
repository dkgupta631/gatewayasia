<?php require_once __DIR__ . '/../php_compat.php'; 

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
$his_ststs = gw_implode("','", $his_ststs);

$rate_plan_id='';
$unit_profile_id='';
$rate_plan_name='';
$offer_code='';
$status=1;
$rate_period=0;
$rate_plan_type='';
$start_date=gw_date("Y-m-d");
$end_date='';
$priority=2;
$base_rate=0.00;
$add_adult=0.00;
$add_child=0.00;
$add_pets=0.00;
$add_extra=0.00;
$remarks='';
$created_user_type=0;
$created_user=0;
$rate_type_name='';
$extra_adult_rate='';
$extra_child_rate='';
$public_holiday='';
$delinfo = 'none';

if(isset($_GET['r_id']) && $_GET['r_id'] != '' && gw_num($_GET['r_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rate Plan'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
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
  $rate_plan_name=$rowcheck['rate_plan_name'];
  $offer_code=$rowcheck['offer_code'];
  $status=$rowcheck['status'];
  $rate_period=$rowcheck['rate_period'];
  $rate_plan_type=$rowcheck['rate_plan_type'];
  $start_date=$rowcheck['start_date'];
  $end_date=$rowcheck['end_date'];
  $priority=$rowcheck['priority'];
  $base_rate=$rowcheck['base_rate'];
  $add_adult=$rowcheck['add_adult'];
  $add_child=$rowcheck['add_child'];
  $add_pets=$rowcheck['add_pets'];
  $add_extra=$rowcheck['add_extra'];
  $remarks=$rowcheck['remarks'];
  $rate_type_name=$rowcheck['rate_type_name'];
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
  
    
    <div class="box box-info input-main dt-none">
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
                              <th>Rate Details</th>
                              <th>#</th>              
                            </tr>
                          </thead>
                          <tbody id="searchchecklist">
                            <?php
                              $hs_del_qry = '';
                              

                            $result = mysql_query("SELECT a.* FROM rate_plan as a WHERE a.unit_profile_id=".$_GET['id'].$hs_del_qry);
                            
                            while($row = mysql_fetch_array($result)){
                                $profile_name = '------';
                                $up_all_qry = mysql_query("SELECT a.* FROM unit_profiles as a WHERE a.unit_profile_id='$row[unit_profile_id]'");
                                if ($up_all_row = mysql_fetch_array($up_all_qry)) {
                                  $profile_name = $up_all_row['profile_name'];
                                }

                                $role_id=$row['created_user_type'];
                                $role_user=$row['created_user'];

                                $user_role='-----';
                                $role_user_name='-----';
                                if(gw_num($role_id) == 1) {
                                  $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
                                  $user_role = "Developer";
                                } else if(gw_num($role_id) == 2) {
                                  $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
                                  $user_role = "Owner";
                                } else if(gw_num($role_id) == 3) {
                                  $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
                                  $user_role = "Employee";
                                } else if(gw_num($role_id) == 4) {
                                  $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
                                  $user_role = "Renter";
                                } else if(gw_num($role_id) == 5) {
                                  $qry = mysql_query("SELECT *,tblsuper_admin.user_id as u_id,tblsuper_admin.name as u_name,tblsuper_admin.email as u_email FROM tblsuper_admin WHERE user_id=".$role_user,$link);
                                  $user_role = "Super Admin";
                                } else {
                                  $qry = mysql_query("SELECT *,staff.staff_id as u_id,staff.s_name as u_name,staff.s_email as u_email FROM staff WHERE staff_id=".$role_user,$link);
                                  $user_role = "Staff";
                                }

                                if($role_res = mysql_fetch_array($qry)) {
                                  $role_user_name = $role_res['u_name'];
                                }

                                $holiday_tits = '';
                                /*if($row['public_holiday']) {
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
                                }*/
                            ?>
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Rate Plan Profile : <?php echo $row['rate_plan_name']; ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Offer Code : <?php echo $row['offer_code']; ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Rate Period :
                                              <?php if(gw_num($row['rate_period']) == 1) {
                                                echo "Default";
                                              } else if(gw_num($row['rate_period']) == 2) {
                                                echo "Daily";
                                              } else if(gw_num($row['rate_period']) == 3) {
                                                echo "Weekly";
                                              } else if(gw_num($row['rate_period']) == 4) {
                                                echo "Monthly";
                                              } else { 
                                                echo "-----";
                                              } ?>
                                            </p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Rate Plan Type :  <?php echo $row['rate_plan_type']; ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Start Date :  <?php echo gw_date('d-m-Y', gw_strtotime($row['start_date'])); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">End Date :  <?php echo gw_date('d-m-Y', gw_strtotime($row['end_date'])); ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Priority : 
                                              <?php if(gw_num($row['priority']) == 1) {
                                                echo "Yes";
                                              } else if(gw_num($row['priority']) == 2) {
                                                echo "No";
                                              } else { 
                                                echo "-----";
                                              } ?>
                                            </p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Status : 
                                                <?php  
                                                  if(gw_num($row['status']) == 1) {
                                                    echo 'Active';
                                                  } else {
                                                    echo 'Inactive';                    
                                                  }
                                                ?>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Created User Role :  <?php echo $user_role; ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Created User :  <?php echo $role_user_name; ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Created Timestamp :  <?php echo gw_date('d-m-Y h:i:s a', gw_strtotime($row['created_at'])); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="gj_vw_rt_p_para">Remarks : <?php echo $row['remarks']; ?></p>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Base Rate : $ <?php echo gw_number_format((float)$row['base_rate'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Adult Rate : $ <?php echo gw_number_format((float)$row['add_adult'], 2, '.', ','); ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Child Rate : $ <?php echo gw_number_format((float)$row['add_child'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Pets Rate : $ <?php echo gw_number_format((float)$row['add_pets'], 2, '.', ','); ?></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="gj_vw_rt_p_para">Extra Rate : $ <?php echo gw_number_format((float)$row['add_extra'], 2, '.', ','); ?></p>
                                        </div>

                                        <div class="col-md-6">
                                        </div>
                                    </div>

                                    <?php if(gw_num($row['rate_period']) == 3) { ?>
                                      <div class="row">
                                        <div class="col-md-12">
                                          <table class="table table-bordered table-striped dt-responsive gj_wk_rt_tbl">
                                            <thead>
                                              <tr>
                                                <th>Day</th>
                                                <th>Base Rate</th>
                                                <th>Adult Rate</th>
                                                <th>Child Rate</th>
                                                <th>Pet Rate</th>
                                                <th>Extra Rate</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                              <?php
                                              $wk_rt_res = mysql_query("SELECT a.* FROM weekly_rates as a WHERE a.rate_plan_id =".$row['rate_plan_id']);
                                              
                                              while($wk_rt_row = mysql_fetch_array($wk_rt_res)){ ?>
                                                <tr>
                                                  <td><?php echo $wk_rt_row['week_day']; ?></td>
                                                  <td>$ <?php echo $wk_rt_row['week_base_rate']; ?></td>
                                                  <td>$ <?php echo $wk_rt_row['week_adult_rate']; ?></td>
                                                  <td>$ <?php echo $wk_rt_row['week_child_rate']; ?></td>
                                                  <td>$ <?php echo $wk_rt_row['week_pet_rate']; ?></td>
                                                  <td>$ <?php echo $wk_rt_row['week_extra_rate']; ?></td>
                                                </tr>
                                              <?php } ?>
                                            </tbody>
                                          </table>
                                        </div>
                                      </div>
                                    <?php } ?>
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

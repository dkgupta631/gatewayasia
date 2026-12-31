<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit'",$link);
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
?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_unit_list.php');

$lead_type = isset($_GET['lead_type']) ? strtolower(gw_trim($_GET['lead_type'])) : '';
switch($lead_type){
  case 'rental':
  case 'rent':
    $lead_type = 'rental';
    break;
  case 'tenant':
    $lead_type = 'rental';
    break;
  case 'deal':
  case 'sale':
  default:
    $lead_type = 'deal';
    break;
}

$unit_id=isset($_GET['id']) ? (int)$_GET['id'] : 0;
if(gw_num($unit_id)<=0){http_response_code(400);exit('Choose a unit.');}
redirectTo(WEB_URL.'contract/contract_list.php?type='.($lead_type==='rental' ? 'rental' : 'deal').'&unit_id='.$unit_id);
exit;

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

.dash-inp-bx input{
    border-radius: unset !important;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #fff;
}
.dash-inp-bx span{
    background:#ff !important;
}
.dash-upload-img-bx{
    height: 210px;
    width: 170px;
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
 .anemayanz span.gj_sel_reps_span  {
    width: 32%;
    display: inline-block;
    padding: 12px 20px 0px 0px;
    background: #fff !important;
    margin: 0px 10px 15px 0px;
    border: 1px solid #d2d6de;
    font-size:13px ;
    color:#222;
    font-weight:500;
    border-radius:5px;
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
  .sub-btn{
       border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #cb4d4d !important;
    color: #fff !important;
    font-weight: 600;
    border-radius: 5px !important;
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
  .gj_str_ins_para{
      color:#ccc !important;
      
  }
  .dwnld-btn{
      padding:7px 20px;
      border-radius:10px;
      color:blue;
      background:#fff;
      text-decoration:none;
  }
  div.dt-buttons {
    position: relative;
    float: left;
    /*margin: 20px 0;*/
    margin-top:20px;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    /*margin: 30px 0;*/
    /*margin-top:50px;*/
    
}
.dt-none button.dt-button{
    background:#cb4d4d ;
}

.dt-none .dataTables_wrapper .dataTables_filter {
    margin:10px 0 !important;
}
.dt-none .dataTables_filter label{
   color:#222 !important;
   margin-bottom:5px;
}

.dt-none .dataTables_paginate .paginate_button:hover{
  background:unset !important;
  background-color:unset !important;
  
}


@media screen and (max-width:998px){
    .dt-none .dataTables_wrapper{
    overflow: auto !important;
    overflow-x: auto !important;
}
}
    </style>

<section class="content-header" style="margin:0;">
  <h1 style="margin-left:30px;">Owner List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Owner List</li>
  </ol>
  <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip" href="

        javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a>  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> 
      </div>
</section>
<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-xs-12">
      
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title">Owner List</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body bdr-0">

         <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" >
              <table class="table sakotable table-bordered table-striped " style="border:0 !important;border:1px solid #cccccc2e !important;">
                            <thead>
                                <tr>
                                    <th>SL No</th>
                                    <th>LEAD No</th>
                                    <th>DEAL No</th>
                                    <th>Reservation No</th>
                                    <th>Profile</th>
                                    <th>Profile ID</th>
                                    <th>Status</th>
                                    <th>Contract No</th>
                                   
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $unit_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                                    $result = mysql_query("
                                      SELECT
                                        c.contract_id, c.contract_booking_id, c.contreact_ref_no,
                                        c.contract_current_o_or_r_type, c.contract_current_renter_or_owner,
                                        c.contract_status, c.c_status,
                                        h.checklist_lead_id, h.checklist_forin_id, h.reservation_no,
                                        renter.r_full_name AS renter_profile,
                                        contract_owner.o_name AS owner_profile,
                                        reservation.reserve_id, reservation.lead_id AS reservation_lead_id
                                      FROM tbl_contract c
                                      LEFT JOIN tbl_checklist_history h
                                        ON h.checlist_his_id = c.contract_booking_id
                                      LEFT JOIN reservation
                                        ON reservation.reservation_no = h.reservation_no
                                      LEFT JOIN tbl_add_rent renter
                                        ON c.contract_current_o_or_r_type = '4'
                                        AND renter.rid = c.contract_current_renter_or_owner
                                      LEFT JOIN tbl_add_owner contract_owner
                                        ON c.contract_current_o_or_r_type = '2'
                                        AND contract_owner.ownid = c.contract_current_renter_or_owner
                                      WHERE c.contract_entity_id = " . $unit_id . "
                                      AND c.contract_type " . ($lead_type === 'rental' ? "IN ('rental','rent')" : "= 'deal'") . "
                                      AND h.history_type = '" . $lead_type . "'
                                      ORDER BY c.contract_checkin DESC, c.contract_created_date DESC, c.contract_id DESC
                                    ", $link);
                                    $serial_no = 1;
                                    while($row = mysql_fetch_array($result)){
                                      $profile_name = '-';
                                      $profile_url = '';
                                      if ($row['contract_current_o_or_r_type'] == '4') {
                                        $profile_name = $row['renter_profile'];
                                        $profile_url = WEB_URL . 'rent/viewrent.php?id=' . (int)$row['contract_current_renter_or_owner'];
                                      } elseif ($row['contract_current_o_or_r_type'] == '2') {
                                        $profile_name = $row['owner_profile'];
                                        $profile_url = WEB_URL . 'owner/addowner.php?id=' . (int)$row['contract_current_renter_or_owner'];
                                      }
                                      $status = $row['contract_status'] == '1' ? 'Active' : ($row['c_status'] !== '' ? $row['c_status'] : 'Inactive');
                                ?>
                                <tr>
                                    <td>
                                        <?php echo $serial_no++; ?>
                                    </td>
                                    <td>
                                        <?php echo $row['checklist_lead_id'] !== '' ? $row['checklist_lead_id'] : '-'; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['checklist_forin_id']) { ?>
                                          <a href="<?php echo WEB_URL; ?>booking/add_deal.php?edit=1&amp;cc_id=<?php echo (int)$row['checklist_forin_id']; ?>">
                                            <?php echo $row['checklist_forin_id']; ?>
                                          </a>
                                        <?php } else { echo '-'; } ?>
                                    </td>
                                    <td>
                                        <?php if ($row['reserve_id']) { ?>
                                          <a href="<?php echo WEB_URL; ?>booking/add_reservation.php?reserve_no=<?php echo (int)$row['reserve_id']; ?>&amp;lead_id=<?php echo (int)$row['reservation_lead_id']; ?>">
                                            <?php echo $row['reservation_no']; ?>
                                          </a>
                                        <?php } else { echo $row['reservation_no'] !== '' ? $row['reservation_no'] : '-'; } ?>
                                    </td>
                                    <td>
                                        <?php if ($profile_url !== '' && $profile_name !== '') { ?>
                                          <a href="<?php echo $profile_url; ?>"><?php echo $profile_name; ?></a>
                                        <?php } else { echo '-'; } ?>
                                    </td>
                                    <td><?php echo $row['contract_current_renter_or_owner'] ? $row['contract_current_renter_or_owner'] : '-'; ?></td>
                                    <td><?php echo $status; ?></td>
                                    <td>
                                        <a href="<?php echo WEB_URL; ?>contract/edit_contract.php?id=<?php echo (int)$row['contract_booking_id']; ?>&amp;contractid=<?php echo (int)$row['contract_id']; ?>">
                                          <?php echo $row['contreact_ref_no']; ?>
                                        </a>
                                    </td>



                                </tr>
            <?php } mysql_close($link); ?>
                                
                                

                            </tbody>
                        </table>
         </div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>

<?php include('../footer.php'); ?>

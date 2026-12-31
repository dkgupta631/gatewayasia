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
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'", $link);
if (gw_num($_SESSION['login_type']) != 5) {
    if ($accs_row = mysql_fetch_array($accs_qry)) {
        // print_r($accs_row);die();
        if (gw_num($accs_row['list']) == 1) {
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
    } else {
        redirectTo(WEB_URL . "dashboard.php?ad=acd");
    }
}
$page_name = "manage_mails";
$msg = '';

if (isset($_GET['del_id'])) {
    $sql = "UPDATE `emails` SET `status`='inactive' WHERE id=" . $_GET['del_id'];
    //echo $sql;
    //die();
    $result = mysql_query($sql, $link) or die(mysql_error($link));
    if ($result) {
        redirectTo(WEB_URL . 'mails/manage_mail.php?m=mail');
    } else {
        die(mysql_error());
    }
}
$msg = "";
$addinfo = "none";
if (isset($_GET['m']) && $_GET['m'] == 'add') {
    $addinfo = 'block';
    $msg = "Added Successfully";
}
if (isset($_GET['m']) && $_GET['m'] == 'up') {
    $addinfo = 'block';
    $msg = "Updated Successfully";
}

if (isset($_GET['m']) && $_GET['m'] == 'del') {
    $addinfo = 'block';
    $msg = "Deleted Successfully";
}
if (isset($_GET['m']) && $_GET['m'] == 'mail') {
    $addinfo = 'block';
    $msg = "Mail Sent Successfully";
}
?>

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
background-color: rgb(50, 85, 128);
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
.sr_ul_list{
    padding-left:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}
.sr_ul_list li{
    list-style:none;
    display:flex;
    justify-content:center;
    align-items:center;
    position:relative;
    
   
}
.badge{
    position:absolute;
    top:-7px;
    right:-5px;
    background:red !important;
}
.sr_ul_list li a button{
    width:100px;
    margin:5px 0;
    font-size:13px;
    font-weight:600;
    border-radius:1px !important;
}
    </style>
<section class="content">
    <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i> Success !</h4>
        <?php echo $msg; ?> </div>
    <div class="row">
        <div class="col-12  sr_ul_div " style="display:flex; justify-content:center; align-items:center;">
            <ul class="sr_ul_list">
                <li><a href="<?php echo WEB_URL . 'mails/create_mail.php'; ?>">
                        <button class="btn btn-primary ">Create Mail</button>
                    </a></li>
                <li><a href="<?php echo WEB_URL . 'mails/manage_mail.php'; ?>">
                        <button class="btn btn-primary srj_active">Inbox</button>
                    </a>
                    <span class="badge badge-warning"><?php
                        $sent_count = mysql_query('SELECT COUNT(id) FROM emails WHERE status="web"');
                        while ($result = mysql_fetch_array($sent_count)) {
                            echo $result[0];
                        }

                        ?></span>
                </li>
                <li><a href="<?php echo WEB_URL . 'mails/sent_items.php'; ?>">
                        <button class="btn btn-primary ">Sent Items</button>
                    </a>
                    <span class="badge badge-warning"><?php
                        $sent_count = mysql_query('SELECT COUNT(id) FROM emails WHERE status="active"');
                        while ($result = mysql_fetch_array($sent_count)) {
                            echo $result[0];
                        }

                        ?></span>
                </li>

                <li><a href="<?php echo WEB_URL . 'mails/sent_group.php'; ?>">
                        <button class="btn btn-primary ">Group Inbox</button>
                    </a>
                    <span class="badge badge-warning"><?php
                        $sent_count = mysql_query('SELECT COUNT(id) FROM emails WHERE type="group" AND status="web"');
                        while ($result = mysql_fetch_array($sent_count)) {
                            echo $result[0];
                        }

                        ?></span>
                </li>
            </ul>
        </div>
        <div class="col-lg-12 col-md-10" style="margin-top:10px;">
            <div class="sr_cl_tab table-responsive" style="padding:5px 25px;">
                <table class="table table-bordered table-striped sr_grp_table">
                    <label>Search By Date : </label> <input type="date" value="<?php echo gw_date('Y-m-d') ?>"
                                                            id="date_picker">
                    <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Date</th>
                        <th>Receiver Email</th>
                        <th>Subject</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody id='email_body'>
                    <?php
                    $data = mysql_query('SELECT * FROM emails WHERE status="web"', $link);
                    $i = 1;
                    while ($result = mysql_fetch_array($data)) {
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo gw_date('d-m-Y', gw_strtotime($result['created_at'])); ?></td>
                            <td><?php echo $result['email']; ?></td>
                            <td><?php echo $result['subject']; ?></td>
                            <td><a class="btn btn-danger" data-toggle="tooltip"
                                   onclick="deletemail(<?php echo $result['id']; ?>);" href="javascript:;"
                                   data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                                <a href="<?php echo WEB_URL . 'mails/view_mail.php?id=' . $result['id'] ?>"
                                   class='btn btn-primary' target="_blank">View</a>
                            </td>
                        </tr>
                    <?php } ?>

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
    function deletemail(Id) {
        var iAnswer = confirm("Are you sure you want to delete this mail ?");
        if (iAnswer) {
            window.location = '<?php echo WEB_URL; ?>mails/manage_mail.php?del_id=' + Id;
        }
    }
</script>

<script>
    $('.sr_grp_table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,

    });
</script>

<script>
    $(document).ready(function () {

        $(document).on("change", "#date_picker", function () {
            var val = $(this).val();
            // alert(val);
            $.ajax({
                type: "post",
                url: '<?php echo WEB_URL . "ajax_date_filter.php"; ?>',
                data: {val: val},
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
    $(document).ready(function () {
        $('.gj_summer').summernote({
            placeholder: 'Enter Content',
            tabsize: 2,
            height: 200
        });
    });
</script>

<style>
    .srj_active {
        background-color: green;
        color: white;
    }
</style>
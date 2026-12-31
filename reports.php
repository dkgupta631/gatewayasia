<?php require_once __DIR__ . '/php_compat.php'; 

include('header.php');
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
    ?>
    <script src="https://kit.fontawesome.com/111740f521.js" crossorigin="anonymous"></script>
<style>
.m-left-0{
    margin-left:0 !important;
}
.content-wrapper{
    min-height:90vh !important;
}
            
  .reports-btn-list-section{
    padding: 50px 0;
  }
  .reports-btn-list ul{
    display: flex;
    flex-wrap: wrap;
    list-style: none;
    padding: 0;
  }
  .reports-btn-list ul li{
    /* width: 250px; */
    margin-top: 10px;
    min-height: 60px;
    margin: 0 10px;
    width: 23%;
    margin-top: 10px;
  }



    .reports-btn-list ul li a {
        display: inline-block;
        padding: 0.75rem 1.25rem;
        border-radius: 10px;
        color: #fff;
        text-transform: uppercase;
        font-size: 15px;
        /* letter-spacing: 0.15rem; */
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        z-index: 1;
        text-decoration: none;
        background-color: #2c4072a9;
        width: 100%;
        display: flex;
        justify-content: flex-start;
        gap: 10px;
        align-items: center;
        font-weight: 500;
        height: 100%;
}
 
  .reports-btn-list ul li a:after   .reports-btn-list ul li a:hover {
    color: #fff;
    
}
  .reports-btn-list ul li a:after   .reports-btn-list ul li a:hover:before {
    width: 100%;
    
}
  .reports-btn-list ul li a:before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0%;
    height: 100%;
    background-color:#364978;
    transition: all 0.3s;
    border-radius: 10rem;
    z-index: -1;
}
  .reports-btn-list ul li a:hover {
    color: #fff;
    border-radius: 10rem;
}
  .reports-btn-list ul li a:hover:before {
    width: 100%;
}

.reports-btn-list ul li a span{
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #fff;
    border-radius: 10px;
    color: #364978;

}
.reports-btn-list ul li a span i{
    font-size: 25px;
}
.reports-btn-list ul li a:hover.reports-btn-list ul li a span{
border-radius: 50%;
}
        </style>
        <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>    
    
<section class="reports-btn-list-section">

        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="reports-btn-list">
                        <ul>
                            <li><a href="/new_reports/asset_report.php"><span><i class="fa-solid fa-chart-pie"></i></span>Asset Report</a></li>
                            <li><a href="/new_reports/collection_report.php"><span><i class="fa-solid fa-file-pen"></i></span>Collection Report</a></li>
                            <li><a href="/new_reports/collection_summary_report.php"><span><i class="fa-solid fa-chart-bar"></i></span>Collection Summary</a></li>
                            <li><a href="/new_reports/employee_target_report.php"><span><i class="fa-solid fa-users-rays"></i></span>Employee Target Report</a></li>
                            <li><a href="/new_reports/deposit_report.php"><span><i class="fa-solid fa-hand-holding-dollar"></i></span>Deposit Report</a></li>
                            <li><a href="/new_reports/deposit_collection_report.php"><span><i class="fa-solid fa-sheet-plastic"></i></span>Deposit Collection Report</a></li>
                            <li><a href="/new_reports/deposit_summary_report.php"><span><i class="fa-solid fa-chart-line"></i></span>Deposit Summary Report</a></li>
                            <li><a href="/new_reports/auto_invoice_log.php"><span><i class="fa-solid fa-file-lines"></i></span>Auto Invoice Log</a></li>
                            <li><a href="/new_reports/invoice_report.php"><span><i class="fa-solid fa-money-bill-trend-up"></i></span>Invoice Report</a></li>
                            <li><a href="/new_reports/invoice_detail_report.php"><span><i class="fa-solid fa-file-invoice"></i></span>Invoice Detail Report</a></li>
                            <li><a href="/new_reports/invoice_summary_report.php"><span><i class="fa-solid fa-file-invoice-dollar"></i></span>Invoice Summary Report</a></li>
                            <li><a href="/new_reports/occupancy_report.php"><span><i class="fa-solid fa-receipt"></i></span>Occupancy Report</a></li>
                            <li><a href="/new_reports/occupancy_history_report.php"><span><i class="fa-solid fa-square-poll-vertical"></i></span>Occupancy History Report</a></li>
                            <li><a href="/new_reports/over_due_report.php"><span><i class="fa-solid fa-book"></i></span>Over Due Report</a></li>
                            <li><a href="/new_reports/monthly_revenue_report.php"><span><i class="fa-solid fa-dollar-sign"></i></span>Monthly Revenue Report</a></li>
                            <li><a href="/new_reports/revenue_report.php"><span><i class="fa-solid fa-hand-holding-dollar"></i></span>Revenue Report</a></li>
                            <li><a href="/new_reports/revenue_contract_report.php"><span><i class="fa-regular fa-handshake"></i></span>Revenue Contract Report</a></li>
                            <li><a href="/new_reports/revenue_contract_report_history.php"><span><i class="fa-solid fa-hands-holding-circle"></i></span>Revenue Contract Report History</a></li>
                            <li><a href="/new_reports/unit_history_report.php"><span><i class="fa-brands fa-superpowers"></i></span>Unit History Report</a></li>
                            <li><a href="/new_reports/unit_maintenance_report.php"><span><i class="fa-solid fa-chart-simple"></i></span>Unit Maintenance Report</a></li>
                            <li><a href="/new_reports/unit_status_report.php"><span><i class="fa-solid fa-square-poll-horizontal"></i></span>Unit Status Report</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include('../footer.php'); ?>
<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_floor.php');

if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}
?>

<link rel="stylesheet" href="/stay-view/stayview.css">
<link rel="stylesheet" href="/stay-view/first.css">
<link rel="stylesheet" type="text/css" media="all" href="/stay-view/daterangepicker.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.1/moment.min.js"></script>
<script type="text/javascript" src="/stay-view/daterangepicker.js"></script>

<style>
    ul.nav.navbar-nav {
        display:block;
}
.form-select{
    font-size:17px;
}
.table-date{
    font-size:15px;
}
a.header-btn ,button.header-btn{
    font-size: 14px !important;
        /*margin-top: 10px;*/
}
a.dropdown-toggle {
      font-size: 12px !important;
}
.skin-blue .sidebar a {
    font-size: 15px;
    text-decoration: none;
}
.option-color option{
    color:#222 ;
    font-size:13px;
}
.stay-type-toggle { display:flex; gap:24px; align-items:center; height:37px; }
.stay-type-toggle label { margin:0; font-size:15px; cursor:pointer; }
.stay-type-toggle input { margin-right:6px; }
.stay-view-week-arrow { min-width:42px; color:#fff !important; background:#7483bf !important; border:0; font-size:24px !important; font-weight:bold; line-height:37px; text-align:center; }
.stay-view-week-arrow:hover { background:#40548e !important; }
</style>

<section class="content-header" style="background:#f2f2f2;">
    <h1 style="margin-left:40px;">Stay View</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Stay View</li>
    </ol>
</section>





<section class="section-padding pt-4" style="background:#f2f2f2;">
    <div class="container-fluid" >
        <div class="row mt-3 justify-content-start mx-3" style="padding: 15px; border-radius: 5px; background-color: #fff; box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;">
            <div class="col-lg-7 status-flag">
                <!--<h3 class="text-center">Status Flag</h3>-->
                <div class="table-header-stay-view">
                    <div class="status-bx"><span class="bg-green"></span><h4>Available</h4></div>
                    <div class="status-bx"><span class="bg-orange"></span><h4>Tenanted</h4></div>
                    <div class="status-bx"><span class="bg-sk-blue"></span><h4>Reserved</h4></div>
                    <div class="status-bx"><span class="bg-red"></span><h4>Out of Order</h4></div>
                    <div class="status-bx"><span class="bg-brown"></span><h4>In-House Guest</h4></div>
                </div>
               
            </div>
            <div class="col-lg-2">
                <div class="status-flag-bx d-none" >
                    <input type="text" class="daterange" name="fetchdaterange" style="text-align: center; width: 100%;" />
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <div class="top-bx  px-1 mt-0" style="height:37px;">
                    <!--<h3>Type :</h3>-->
                    <div class="stay-type-toggle" role="group" aria-label="Unit type">
                        <label><input type="checkbox" id="rentalsType" checked> Rentals</label>
                        <label><input type="checkbox" id="salesType"> Sales</label>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="top-dtls-bx-2">
                    <ul>
                        <?php
                        $stay_view_complex_ids = isset($_SESSION['building_ids']) && is_array($_SESSION['building_ids']) ? gw_array_filter(gw_array_map('intval', $_SESSION['building_ids'])) : array();
                        $stay_view_complex_filter = ((int)$_SESSION['login_type'] === 1) ? (empty($stay_view_complex_ids) ? ' WHERE 1=0' : ' WHERE bldid IN ('.gw_implode(',', $stay_view_complex_ids).')') : '';
                        $query = "SELECT bldid, name FROM tbl_add_building_info".$stay_view_complex_filter." ORDER BY name ASC";
                        $result = mysql_query($query, $link);
                        ?>
                        <select name="complex" id="complex" class="form-select">
                            <?php
                            $firstComplexId = "";
                            while($row = mysql_fetch_array($result)) {
                                if ($firstComplexId == "") {
                                    $firstComplexId = $row['bldid'];
                                }
                                echo "<option value='" . $row['bldid'] . "'>" . gw_htmlspecialchars($row['name']) . "</option>";
                            }
                            ?>
                        </select>
                    </ul>
                </div>
                 
            </div>
        </div>

        <div class="row mx-3 my-4 table-bg">
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-5 top-pd-right-0 p-0">
                                        <div class="stayview-right-top-calendar">
                                            <button type="button"><i class="fa-solid fa-angles-left" aria-hidden="true"></i></button>
                                            <button type="button" id="stayViewPreviousWeek" class="stay-view-week-arrow" title="Previous 7 days" aria-label="Previous 7 days">&#9664;</button>
                                            <div class="date-box">
                                                <input type="text" name="fetchdaterange" id="fetchdaterange" class="form-control shadow-none table-date bg_trans">
                                            </div>
                                            <button type="button" id="stayViewNextWeek" class="stay-view-week-arrow border-left-btn" title="Next 7 days" aria-label="Next 7 days">&#9654;</button>
                                            <button type="button" class="border-right-0"><i class="fa-solid fa-angles-right" aria-hidden="true"></i></button>
                                        </div>

                                    </div>
                                    <div class="col-lg-7 top-pd-lft-0 p-0">
                                        <div class="stayview-right-top-2-calendar">
                                            <ul class="day-list">
                                                <li class="t-bg view-today">Today</li>
                                                <li class="view-7-days">View : <span>7 Days</span></li>
                                                <li class="t-bg-active view-15-days">15 Days</li>
                                                <li class="view-30-days">30 Days</li>
                                            </ul>

                                            <ul class="day-list-2">
                                                <li><span>Show : </span>
                                                    <select class="form-select shadow-none bg_trans option-color">
                                                        <option>All Room Type</option>
                                                        <option>TYPE A - STUDIO</option>
                                                        <option>Double Bed Room</option>
                                                        <option>TYPE B - 2BEDROOM</option>
                                                        <option>Double Bed Room</option>
                                                        <option>TYPE B - 2BEDROOM</option>
                                                    </select>
                                                </li>
                                               
                                            </ul>

                                        </div>

                                    </div>
                                    <div class="col-lg-3 p-0" >
                                         <div class="stayview-left">
                                             <div class="stayview-left-main">
                                                  <div class="stayview-left-main-middle">
                               


                            </div>
                                             </div>
                       
                           



                        </div>



                    </div>
                                    <!--</div>-->
                                     <div class="col-lg-9" style="padding:0;">
                <div id="tableContainer" class="table-bx2 "></div>
            </div>
                                        </div>
                                    </div>

                                
           
        </div>
    </div>
</section>

<script>
$(function() {
    function updateTableAndReservations(complexId, startDate, endDate, bookingType) {

    const requestData = { 
        complexId: complexId, 
        startDate: startDate, 
        endDate: endDate, 
        bookingType: bookingType 
    };

    $.ajax({
        url: 'generate_table.php',
        type: 'POST',
        data: requestData,
        success: function(response) {
            $('#tableContainer').html(response);
        },
        error: function() {
            alert('Failed to fetch table data. Please try again.');
        }
    });

    $.ajax({
        url: 'fetch_reservations_bookings.php',
        type: 'POST',
        data: requestData, 
        success: function(response) {
            $('.stayview-left-main-middle').html(response);
        },
        error: function() {
            alert('Failed to fetch reservation and contract data. Please try again.');
        }
    });
    }


    function handleDateRange(startDate, endDate) {
        var complexId = $('#complex').val();
        var bookingType = $('#salesType').is(':checked') ? 'sale' : 'rent';
        updateTableAndReservations(complexId, startDate, endDate, bookingType);
    }

    function shiftStayViewByWeek(direction) {
        var range = $('#fetchdaterange').data('daterangepicker');
        if (!range) return;

        var startDate = range.startDate.clone().add(direction * 7, 'days');
        var endDate = range.endDate.clone().add(direction * 7, 'days');
        range.setStartDate(startDate);
        range.setEndDate(endDate);
        handleDateRange(startDate.format('YYYY-MM-DD'), endDate.format('YYYY-MM-DD'));
    }

    function bindDateRangeShortcuts() {
        $('.view-today').on('click', function() {
            var today = moment();
            var startDate = today.format('YYYY-MM-DD');
            var endDate = today.format('YYYY-MM-DD');
            handleDateRange(startDate, endDate);  
        });

        $('.view-7-days').on('click', function() {
            var today = moment();
            var startDate = today.format('YYYY-MM-DD');
            var endDate = today.add(6, 'days').format('YYYY-MM-DD');
            handleDateRange(startDate, endDate);  
        });

        $('.view-15-days').on('click', function() {
            var today = moment();
            var startDate = today.format('YYYY-MM-DD');
            var endDate = today.add(14, 'days').format('YYYY-MM-DD');
            handleDateRange(startDate, endDate);  
        });

        $('.view-30-days').on('click', function() {
            var today = moment();
            var startDate = today.format('YYYY-MM-DD');
            var endDate = today.add(29, 'days').format('YYYY-MM-DD');
            handleDateRange(startDate, endDate);  
        });
    }

    function loadInitialData() {
        var today = moment();
        var last14Days = moment().subtract(13, 'days');
        var startDate = last14Days.format('YYYY-MM-DD');
        var endDate = today.format('YYYY-MM-DD');

        $('#complex').val('<?php echo $firstComplexId; ?>');
        $('#rentalsType').prop('checked', true);
        $('#salesType').prop('checked', false);

        handleDateRange(startDate, endDate); 

        $('input[name="fetchdaterange"]').daterangepicker({
            startDate: last14Days,
            endDate: today,
            opens: 'center',
            locale: {
                format: 'D MMMM YYYY'
            }
        }, function(start, end) {
            var startDate = start.format('YYYY-MM-DD');
            var endDate = end.format('YYYY-MM-DD');
            handleDateRange(startDate, endDate); 
        });
    }

    loadInitialData();
    bindDateRangeShortcuts();

    $('#stayViewPreviousWeek').on('click', function() { shiftStayViewByWeek(-1); });
    $('#stayViewNextWeek').on('click', function() { shiftStayViewByWeek(1); });

    $('#complex').change(function() {
        var complexId = $('#complex').val();
        var bookingType = $('#salesType').is(':checked') ? 'sale' : 'rent';
        var startDate = $('input[name="fetchdaterange"]').data('daterangepicker').startDate.format('YYYY-MM-DD');
        var endDate = $('input[name="fetchdaterange"]').data('daterangepicker').endDate.format('YYYY-MM-DD');
        handleDateRange(startDate, endDate); 
    });

    $('#rentalsType, #salesType').change(function() {
        if (this.id === 'rentalsType' && this.checked) $('#salesType').prop('checked', false);
        if (this.id === 'salesType' && this.checked) $('#rentalsType').prop('checked', false);
        if (!$('#rentalsType').is(':checked') && !$('#salesType').is(':checked')) $('#rentalsType').prop('checked', true);
        var range = $('input[name="fetchdaterange"]').data('daterangepicker');
        handleDateRange(range.startDate.format('YYYY-MM-DD'), range.endDate.format('YYYY-MM-DD'));
    });
});


</script>

<script src="https://kit.fontawesome.com/111740f521.js" crossorigin="anonymous"></script>
<?php include('../footer.php'); ?>

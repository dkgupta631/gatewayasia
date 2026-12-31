<?php require_once __DIR__ . '/../php_compat.php';
 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_floor.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>

<link rel="stylesheet" href="Style.css">
<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">-->
<link rel="stylesheet" type="text/css" media="all" href="daterangepicker.css" />

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.1/moment.min.js"></script>
<script type="text/javascript" src="daterangepicker.js"></script>

<section class="content-header">
  <h1 style="margin-left:40px;"><?php echo $title; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Enquiries</li>
    <li class="active"><?php echo $title; ?></li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>enquiry/enquiryList.php" data-original-title="Back"><i class="fa fa-reply"></i></a> 
  </div>
</section>
<section class="section-padding">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12 d-flex justify-content-center align-items-center tle">
                <h3>Stay view</h3>
            </div>
        </div>
        <div class="row mt-3 justify-content-center" style="padding: 15px; border-radius: 5px; background-color: #3649788d;">
            <div class="col-lg-4 status-flag">
                <h3 class="text-center">Status Flag</h3>
                <div class="table-header-stay-view justify-content-start">
                    <div class="status-bx">
                        <span class="bg-green"></span>
                        <h4 class="text-white"> Available</h4>
                    </div>
                    <div class="status-bx">
                        <span class="bg-orange"></span>
                        <h4 class="text-white">Tenanted</h4>
                    </div>
                    <div class="status-bx">
                        <span class="bg-sk-blue"></span>
                        <h4 class="text-white"> Reserved</h4>
                    </div>
                    <div class="status-bx">
                        <span class="bg-red"></span>
                        <h4 class="text-white">ooo</h4>
                    </div>
                    <div class="status-bx">
                        <span class="bg-brown"></span>
                        <h4 class="text-white">In House Guest</h4>
                    </div>
                </div>
                <div class="status-flag-bx">
                    <input type="text" class="daterange" name="daterange" value="" style="text-align: center; width: 100%;" />
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <div class="top-bx w-75 mt-3 px-4">
                    <h3>Type :</h3>
                    <select id="bookingType" class="form-select shadow-none mt-2" aria-label="Default select example">
                        <option value="rental">Rentals [R con]</option>
                        <option value="hotel">Hotels [H con]</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="top-dtls-bx-2 ">
                    <ul>
                        <?php
                        $query = "SELECT bldid, name FROM tbl_add_building_info";
                        $result = mysql_query($query, $link);
                        ?>
                        <select name="complex" id="complex" class="table-top-box-select">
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
            <div class="col-lg-3">
                <div class="top-dtls-bx d-flex " style="display:flex; justify-content:flex-end; align-items:center;">
                    <ul>
                        <li class="bg-green">Total Available: <span id="available">0</span></li>
                        <li class="bg-orange">Total Tenanted: <span id="tenanted">0</span></li>
                        <li class="bg-sk-blue">Total Reserved: <span id="reserved">0</span></li>
                        <li class="bg-red">Total OOO: <span id="ooo">0</span></li>
                        <li class="bg-brown">In House Guests: <span id="inHouse">0</span></li>
                        
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mt-3" style="margin-top:20px;">
            <div class="col-lg-12 " style="padding:0;">
                <div id="tableContainer" class="table-bx2 mt-3"></div>
            </div>
        </div>
    </div>
</section>

<script src="./calender.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
$(function() {
    function updateTable(complexId, startDate, endDate, bookingType) {
        $.ajax({
            url: 'generate_table.php',
            type: 'POST',
            data: {complexId: complexId, startDate: startDate, endDate: endDate, bookingType: bookingType},
            success: function(response) {
                $('#tableContainer').html(response);
            },
            error: function() {
                alert('Failed to fetch data. Please try again.');
            }
        });
    }

    function loadInitialData() {
        var today = moment();
        var last14Days = moment().subtract(13, 'days');
        var startDate = last14Days.format('YYYY-MM-DD');
        var endDate = today.format('YYYY-MM-DD');

        $('#complex').val('<?php echo $firstComplexId; ?>');
        $('#bookingType').val('rental');

        updateTable('<?php echo $firstComplexId; ?>', startDate, endDate, 'rental');

        $('input[name="daterange"]').daterangepicker({
            startDate: last14Days,
            endDate: today,
            opens: 'center',
            ranges: {
                 'Today': [moment(), moment()],
                 'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                 'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                 'Last 14 Days': [moment().subtract(13, 'days'), moment()],
                 'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                 'This Month': [moment().startOf('month'), moment().endOf('month')],
                 'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                 'This Year': [moment().startOf('year'), moment().endOf('year')],
                 'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
                 'This Quarter': [moment().startOf('quarter'), moment().endOf('quarter')],
                 'Last Quarter': [moment().subtract(1, 'quarter').startOf('quarter'), moment().subtract(1, 'quarter').endOf('quarter')],
                 'Last 6 Months': [moment().subtract(6, 'months').startOf('month'), moment()],
                 'Last Year This Month': [moment().subtract(1, 'year').startOf('month'), moment().subtract(1, 'year').endOf('month')],
                 'Last Year This Quarter': [moment().subtract(1, 'year').startOf('quarter'), moment().subtract(1, 'year').endOf('quarter')]
            },

            locale: {
                format: 'D MMMM YYYY'
            }
        }, function(start, end, label) {
            updateTable($('#complex').val(), start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'), $('#bookingType').val());
        });
    }

    loadInitialData();

    $('#complex, #bookingType').change(function() {
        var bldid = $('#complex').val();
        var bookingType = $('#bookingType').val();
        if (bldid == "" || bookingType == "") {
            $('#subdivisions').text("0");
            $('#units').text("0");
            $('#available').text("0");
            $('#tenanted').text("0");
            $('#reserved').text("0");
            $('#ooo').text("0");
            $('#inHouse').text("0");
            return;
        }
        $.ajax({
            url: 'get_data.php',
            type: 'POST',
            data: {bldid: bldid, bookingType: bookingType},
            dataType: 'json',
            success: function(data) {
                $('#subdivisions').text(data.subdivisions);
                $('#units').text(data.units);
                $('#available').text(data.available);
                $('#tenanted').text(data.tenanted);
                $('#reserved').text(data.reserved);
                $('#ooo').text(data.ooo);
                $('#inHouse').text(data.inHouse);
            },
            error: function(xhr, status, error) {
                alert("An error occurred: " + xhr.status + " " + error);
            }
        });
        var startDate = $('input[name="daterange"]').data('daterangepicker').startDate.format('YYYY-MM-DD');
        var endDate = $('input[name="daterange"]').data('daterangepicker').endDate.format('YYYY-MM-DD');
        updateTable(bldid, startDate, endDate, bookingType);
    });
});
</script>
<script src="https://kit.fontawesome.com/111740f521.js" crossorigin="anonymous"></script>

<?php include('../footer.php'); ?>

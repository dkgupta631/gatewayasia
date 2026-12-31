<?php require_once __DIR__ . '/../php_compat.php';
/*session_start();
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
}
else
{
  
}*/

include('../header.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$getallBuilding = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info where $_g_cmplx_qry");

$allBuildings = array();
while ($build = mysql_fetch_object($getallBuilding)) {

    $allBuildings[] = $build;
}
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">

<div id="content">
    <br>
    <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip"
                                   href="javascript:window.history.go(-1);"
                                   data-original-title="<?php echo $_data['back_text']; ?>"><i class="fa fa-reply"></i></a>
    </div>


    <div class="col-md-12" style="background: white;">

        <h4 style="font-weight:600;">Developer Details:</h4></br>

        <input type="hidden" name="aid" id="aid" value="<?php echo $_GET["id"]; ?>"/>

        <?php

        // print_r(json_decode("[{29,30},{},{}]"));
        $adid = $_GET['id'];
        $result = mysql_query("SELECT * FROM tbl_add_admin where aid=$adid", $link);
        while ($row = mysql_fetch_array($result)){


        echo '<table width="593" class="table table-striped tablcss ">
    <thead>
      <tr>
        <td width="152"><b>Developer Name : </b></td>
        <td width="141">' . $row['name'] . '</td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Email : </b></td>
        <td width="148">' . $row['email'] . '</td>
      </tr>
      <tr>
        <td><b>Address : </b></td>
        <td>' . $row['address'] . '</td>
        <td>&nbsp;</td>
        <td><b>Contact : </b></td>
        <td>' . $row['contactno'] . '</td>
      </tr>
      
    </thead></table>';


        ?>

        <h4 style="font-weight:600;">Add Entity</h4></br>

        <div class="box-body">

            <div class="form-group checkallclasssame" style="display: flex">
                <label>Check All</label>
                <input type="checkbox" id="checkAll" style="margin-left:8px;margin-top: -8px;">
            </div>
            <div class="form-group">
                <ul id="sidebar-left" class="ulclassforcostomize">
                    <li>
                        <?php
                        $checkcomplex = gw_explode(',', gw_trim($row['complex_details']));
                        $checksubdivision = gw_explode(',', gw_trim($row['subdivision_details']));
                        $checkunit = gw_explode(',', gw_trim($row['floor_details']));
                        // print_r($checkcomplex);

                        $i = 1;
                        foreach ($allBuildings

                        as $buildinga){

                        ?>


                        <ul class="submenu">
                            <li class="submenu-ebene1 link inactive" style="display: flex">
                                <h6><?php echo $buildinga->name ?></h6>
                                <input id="complex_c<?= $i ?>" class="entity" name="complex" type="checkbox"
                                       style="margin-left: 10px;"
                                       value="<?php echo $buildinga->bldid ?>" onchange="CopyAdd();"
                                    <?php if (gw_in_array($buildinga->bldid, $checkcomplex)) {
                                        echo "checked='checked'";
                                    } ?> /></li>
                            <li>
                                <?php

                                $result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '" . $buildinga->bldid . "' GROUP BY tbl_building_floor.floor_id", $link);
                                $j = 1;
                                while ($build = mysql_fetch_object($result_all_floor_array)) { ?>
                                    <ul class="submenu-ebene2">
                                        <li class="inactive-ebene2"><?php echo $build->floor_no ?><input
                                                    id="subdivision_f<?= $j ?>" name="subdivision" type="checkbox"
                                                    class="entity" value="<?php echo $build->building_floor_id ?>"
                                                    onchange="CopyAdd();"
                                                    style="margin-top: -25px;margin-left: 80px;" <?php if (gw_in_array($build->building_floor_id, $checksubdivision)) {
                                                echo "checked='checked'";
                                            } ?>/></li>
                                        <li>
                                            <?php

                                            $result_unit = mysql_query("SELECT * FROM tbl_add_unit  WHERE building_floor_id = '" . $build->building_floor_id . "'", $link);


                                            $k = 1;
                                            while ($unit = mysql_fetch_object($result_unit)) { ?>
                                                <ul class="submenu-ebene3">
                                                    <li class="link inactive"><?php echo $unit->unit_no ?><input
                                                                id="unit_u<?= $i ?>" name="unit" class="entity"
                                                                type="checkbox" value="<?php echo $unit->uid ?>"
                                                                onchange="CopyAdd();"
                                                                style="margin-top: -25px;margin-left: 70px;" <?php if (gw_in_array($unit->uid, $checkunit)) {
                                                            echo "checked='checked'";
                                                        } ?>/></li>

                                                </ul>
                                            <?php } ?>
                                        </li>

                                    </ul>
                                <?php } ?>
                            </li>
                            <?php } ?>

                        </ul>
            </div>

            <div class="form-group">
                <a class="btn btn-primary" onclick="saveEntity()"
                   href="#">Save</a>
            </div>
        </div>


    </div>

    <?php } ?>


</div>

<div class="col-sm-12 " style="background: white;">

</div>
<div class="clearfix"></div>
<script>
    function myFunction() {
        window.print();
    }
</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/0.9.0rc1/jspdf.min.js"></script>
<script type="text/javascript">
    var doc = new jsPDF();
    var specialElementHandlers = {
        '#editor': function (element, renderer) {
            return true;
        }
    };
    //apply active-classes to submenu-ebene1
    $(".link").click(function () {
        $(".active").toggleClass("inactive active");
        $(this).addClass("active").removeClass("inactive");
    });

    //apply active-classes to submenu-ebene2
    $(".submenu-ebene2 > li.inactive-ebene2").click(function (e) {
        $(".active-ebene2").toggleClass("inactive-ebene2 active-ebene2");
        $(this).addClass("active-ebene2").removeClass("inactive-ebene2");
    });

    // submenu-ebene1 toggle
    $(".submenu li").click(function (e) {
        $(this).next("li").children(".submenu-ebene2").slideToggle();
    });

    // submenu-ebene2 toggle
    $(".submenu-ebene2 li").click(function () {
        $(this).next("li").children(".submenu-ebene3").slideToggle();
    });


    //toggle submenu-ebene1
    $("submenu-ebene1").on("click", function () {
        $(this).siblings(".active").slideToggle();
    });

    //toggle submenu-ebene2
    $("submenu-ebene2 li").on("click", function () {
        $(this).siblings(".active-ebene2").slideToggle();
    });

    $("#checkAll").click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    function saveEntity(){
        var complex = [];
        $.each($("input[name='complex']:checked"), function () {
            complex.push($(this).val());
        });
        var subdivision = [];
        $.each($("input[name='subdivision']:checked"), function () {
            subdivision.push($(this).val());
        });
        var unit = [];
        $.each($("input[name='unit']:checked"), function () {
            unit.push($(this).val());
        });


        var joincomplex = complex.join(", ");
        var joinfloor = subdivision.join(", ");
        var joinunit = unit.join(", ");
        //   var entitydata=joincomplex+"|"+joinfloor+"|"+joinunit;
        /// alert(entitydata);
        //var myJsonString = JSON.stringify(complex);
        // alert(myJsonString)
        var aid = $("#aid").val();
        $.ajax({
            type: 'POST',
            url: 'admin_entity.php?id=' + aid,
            data: {
                'entitycomplex': joincomplex,
                'entitydivision': joinfloor,
                'entityunit': joinunit
            },
            success: function (data) {
                alert("Updated successfully");
                location.reload();
            }

        })
    }
    $('.entity').click(function () {
     //   var checked = $(this).is(':checked');

        saveEntity();

        //alert(myJsonString);
        // alert("My favourite sports are: " + complex.join(", "));
        //  alert("My sub sports are: " + subdivision.join(", "));
        //  alert("unit " + unit.join(", "));

        /*  $.ajax({
              type: "POST",
              url: myUrl,
              data: { checked : checked },
              success: function(data) {
                  alert('it worked');
              },
              error: function() {
                  alert('it broke');
              },
              complete: function() {
                  alert('it completed');
              }
          });*/
    });

    $('#cmd').click(function () {
        doc.fromHTML($('#content').html(), 15, 15, {
            'width': 170,
            'elementHandlers': specialElementHandlers
        });
        doc.save('sample-file.pdf');
    });

    $(document).ready(function () {
        $('body').on('change', '#buildingselect', function () {
            var buildid = $(this).val();
            // alert(buildid);
            // var buildid=
            $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL . "unit/ajaxselectbuild.php"; ?>',

                data: {buildid: buildid},
                success: function (data) {
                    $('#floorselect').html(data);

                },

            });
        });
    });

    $(function () {
        var x = document.getElementById("imgdiv");
        x.style.display = "none";
    })

    function showimages() {
        var x = document.getElementById("imgdiv");
        if (x.style.display === "none") {
            x.style.display = "block";
        } else {
            x.style.display = "none";
        }
    }

    // This code is collected but useful, click below to jsfiddle link.

</script>
<script>
    var slideIndex = 1;
    showDivs(slideIndex);

    function plusDivs(n) {
        showDivs(slideIndex += n);
    }

    function showDivs(n) {
        var i;
        var x = document.getElementsByClassName("mySlides");
        if (n > x.length) {
            slideIndex = 1
        }
        if (n < 1) {
            slideIndex = x.length
        }
        for (i = 0; i < x.length; i++) {
            x[i].style.display = "none";
        }
        x[slideIndex - 1].style.display = "block";
    }
</script>


<?php include('../footer.php'); ?>

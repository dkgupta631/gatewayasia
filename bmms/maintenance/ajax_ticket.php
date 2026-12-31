<?php require_once __DIR__ . '/../../php_compat.php';
include('../config.php');

$html = '<option value="">All</option>';

if (isset($_POST['type']) && $_POST['type'] == "get_complex_assign_staffs") {
    if (isset($_POST['buildid']) && $_POST['buildid']) {
        $html = "";
        $result_all_unit_array = mysql_query("SELECT staff.* FROM staff WHERE role_id=12", $link);
        while ($row = mysql_fetch_object($result_all_unit_array)) {
            if ($row->assign_complex) {
                $ac = json_decode($row->assign_complex, true);
                if (gw_in_array($_POST['buildid'], $ac)) {
                    if (isset($_POST['rep_staff']) && gw_eq($_POST['rep_staff'] , $row->staff_id)) {
                        $html .= '<option selected value="' . $row->staff_id . '">' . $row->s_name . '</option>';
                    } else {
                        $html .= '<option value="' . $row->staff_id . '">' . $row->s_name . '</option>';
                    }
                }
            }
        }
    }
} else if (isset($_POST['type']) && $_POST['type'] == "get_complain_details") {
    $error = array('error' => '0', 'msg' => 'Data not found');

    if (isset($_POST['com_id']) && $_POST['com_id']) {
        $result_com_array = mysql_query("SELECT tbl_add_complain.* FROM tbl_add_complain WHERE complain_id=" . $_POST['com_id'], $link);
        if ($row = mysql_fetch_object($result_com_array)) {
            $com_img = '';
            if ($row->c_image) {
                $com_img = '<div class="col-md-3 gj_com_img_div">
          <img class="form-control" src="' . WEB_URL . 'img/upload/' . $row->c_image . '" style="height:100px;width:100px;"/>
        </div>';
            }

            $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$row->complain_id AND type='complaints' AND status = 1");
            while ($row2 = mysql_fetch_array($imgresult)) {
                $com_img .= '<div class="col-md-3 gj_com_img_div">
          <img class="form-control" src="' . WEB_URL . 'uploads/complaints/' . $row2['imgpath'] . '" style="height:100px;width:100px;"/>
        </div>';
            }

            $dets = '<div class="col-md-4">
        <label>Title :</label>

        <p>' . $row->c_title . '</p>
      </div>

      <div class="col-md-4">
        <label>Complaint Date :</label>

        <p>' . gw_date('d-m-Y', gw_strtotime($row->c_date)) . '</p>
      </div>

      <div class="col-md-4">
        <label>Status :</label>

        <p>' . $row->status . '</p>
      </div>

      <div class="col-xs-12 form-group">
        <label>Description :</label>

        <p>' . $row->c_description . '</p>
      </div>

      <div class="col-xs-12 form-group">
        <label>Photos :</label>

        <div class="row">' . $com_img . '</div>
      </div>';

            $error = array('error' => '1', 'dets' => $dets, 'data' => $row, 'msg' => 'Data found');
        }
    }

    echo json_encode($error);
    die();
}

echo $html;
?>
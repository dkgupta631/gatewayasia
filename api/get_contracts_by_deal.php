<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
include("middleware.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        echo json_encode(["status" => "fail", "message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    $deal_id = $data->deal_id;

    if (empty($deal_id)) {
        echo json_encode(["status" => "fail", "message" => "Deal ID is required", "data" => [], "code" => 400]);
        exit();
    }

    $deal_id_unformatted = preg_replace('/[^0-9]/', '', $deal_id);
    $deal_id_unformatted = mysql_real_escape_string($deal_id_unformatted);

    $sql = "
        SELECT 
            tbl_call_checklist.checklist_salutation, 
            tbl_call_checklist.checklist_name, 
            tbl_call_checklist.guest_name, 
            tbl_call_checklist.agency,
            tbl_call_checklist.deal_type, 
            tbl_call_checklist.address, 
            tbl_call_checklist.checklist_position, 
            tbl_call_checklist.checklist_contact_no, 
            tbl_call_checklist.checklist_alter_mobile, 
            tbl_call_checklist.checklist__email, 
            tbl_call_checklist.added_date, 
            tbl_call_checklist.lead_dob, 
            tbl_call_checklist.lead_id_no, 
            tbl_call_checklist.lead_address, 
            tbl_call_checklist.lead_city, 
            tbl_call_checklist.lead_state, 
            tbl_call_checklist.lead_country as country, 
            tbl_call_checklist.lead_pincode, 
            tbl_call_checklist.lead_bank, 
            tbl_call_checklist.lead_account_no,
            tbl_checklist_history.history_to_date as end_date,
            tbl_add_building_info.name as complex,
            tbl_add_floor.floor_no as sub_division,
            tbl_add_unit.unit_no as unit_number,
            tbl_contract.contract_id,
            tbl_contract.contract_type,
            tbl_contract.contract_checkin,
            tbl_contract.contract_check_out,
            tbl_contract.contract_billing_cycle,
            tbl_contract.contract_sale_amount_or_rent_per,
            tbl_contract.contract_deposit,
            tbl_contract.contract_date,
            tbl_contract.contract_status,
            tbl_contract.contreact_ref_no,
            (
                SELECT JSON_ARRAYAGG(
                    JSON_OBJECT(
                        'deposit_bill_id', contract_deposit.deposit_bill_id,
                        'deposit_bill_contract_id', contract_deposit.deposit_bill_contract_id,
                        'deposit_bill_amount_currency', contract_deposit.deposit_bill_amount_currency,
                        'deposit_bill_reciept_no', contract_deposit.deposit_bill_reciept_no,
                        'deposit_bill_amount_paid', contract_deposit.deposit_bill_amount_paid,
                        'deposit_bill_paid_date', contract_deposit.deposit_bill_paid_date,
                        'deposit_bill_balance_to_pay', contract_deposit.deposit_bill_balance_to_pay,
                        'deposit_bill_paid_status', contract_deposit.deposit_bill_paid_status,
                        'deposit_bill_paid_description', contract_deposit.deposit_bill_paid_description,
                        'deposit_bill_paid_by_type', contract_deposit.deposit_bill_paid_by_type,
                        'deposit_bill_paid_by_id', contract_deposit.deposit_bill_paid_by_id,
                        'deposit_bill_paid_by_name', contract_deposit.deposit_bill_paid_by_name,
                        'deposit_bill_paid_by_phone', contract_deposit.deposit_bill_paid_by_phone,
                        'deposit_bill_paid_by_email', contract_deposit.deposit_bill_paid_by_email,
                        'deposit_bill_paymant_method', contract_deposit.deposit_bill_paymant_method,
                        'deposit_bill_cheque_no', contract_deposit.deposit_bill_cheque_no,
                        'deposit_bill_cheque_date', contract_deposit.deposit_bill_cheque_date,
                        'deposit_bill_bank_name', contract_deposit.deposit_bill_bank_name,
                        'deposit_bill_payment_doc', contract_deposit.deposit_bill_payment_doc,
                        'deposit_bill_late_fee', contract_deposit.deposit_bill_late_fee,
                        'issued_to_type', contract_deposit.issued_to_type,
                        'issued_to_id', contract_deposit.issued_to_id
                    )
                )
                FROM contract_deposit
                WHERE contract_deposit.deposit_bill_contract_id = tbl_contract.contract_id
            ) AS deposit_details,
            (
                SELECT JSON_ARRAYAGG(
    JSON_OBJECT(
        'depen_id', contract_dependencies.depen_id,
        'contract_id', contract_dependencies.contract_id,
        'depen_name', contract_dependencies.depen_name,
        'depen_relation', contract_dependencies.depen_relation,
        'depen_gender', contract_dependencies.depen_gender,
        'depen_ph_no', contract_dependencies.depen_ph_no,
        'depen_dob', contract_dependencies.depen_dob,
        'depen_nationality', contract_dependencies.depen_nationality,
        'depen_passport_no', contract_dependencies.depen_passport_no,
        'status', contract_dependencies.status,
        'created_at', contract_dependencies.created_at,
        'updated_at', contract_dependencies.updated_at
    )
)

                FROM contract_dependencies
                WHERE contract_dependencies.contract_id = tbl_contract.contract_id
            ) AS dependency_details,
            (
                SELECT JSON_ARRAYAGG(
                    JSON_OBJECT(
                        'con_item_id', contract_items.con_item_id,
                        'contract_id', contract_items.contract_id,
                        'issued_item', contract_items.issued_item,
                        'issued_item_desc', contract_items.issued_item_desc,
                        'issued_date', contract_items.issued_date,
                        'return_date', contract_items.return_date,
                        'item_remarks', contract_items.item_remarks,
                        'close_status', contract_items.close_status,
                        'created_at', contract_items.created_at,
                        'updated_at', contract_items.updated_at
                    )
                )
                FROM contract_items
                WHERE contract_items.contract_id = tbl_contract.contract_id
            ) AS item_details
        FROM 
            tbl_call_checklist
        LEFT JOIN 
            tbl_checklist_history 
            ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id
        LEFT JOIN 
            tbl_add_building_info 
            ON tbl_checklist_history.histor_building = tbl_add_building_info.bldid
        LEFT JOIN 
            tbl_building_floor 
            ON tbl_checklist_history.history_floor = tbl_building_floor.building_floor_id
        LEFT JOIN 
            tbl_add_floor 
            ON tbl_building_floor.floor_id = tbl_add_floor.fid
        LEFT JOIN 
            tbl_add_unit 
            ON tbl_checklist_history.history_unit = tbl_add_unit.uid
        LEFT JOIN
            tbl_contract
            ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id
        WHERE 
            tbl_call_checklist.call_checklist_id = '$deal_id_unformatted'
            AND tbl_contract.contreact_ref_no IS NOT NULL
    ";

    $query = mysql_query($sql);

    if (!$query) {
        $msg = "Database query failed: " . mysql_error();
        echo json_encode(["status" => "fail", "message" => $msg, "data" => [], "code" => 500]);
        exit();
    }

    $result = [];
    while ($row = mysql_fetch_assoc($query)) {
        // Decode the JSON strings into PHP associative arrays
        if (isset($row['deposit_details'])) {
            $row['deposit_details'] = json_decode($row['deposit_details'], true);
        }
        if (isset($row['dependency_details'])) {
            $row['dependency_details'] = json_decode($row['dependency_details'], true);
        }
        if (isset($row['item_details'])) {
            $row['item_details'] = json_decode($row['item_details'], true);
        }
        $result[] = $row;
    }

    if (!empty($result)) {
        echo json_encode(["status" => "success", "message" => "Records fetched successfully", "data" => $result, "code" => 200]);
    } else {
        echo json_encode(["status" => "fail", "message" => "No records found", "data" => $result, "code" => 404]);
    }
} else {
    echo json_encode(["status" => "fail", "message" => "Invalid request method.", "data" => [], "code" => 405]);
}
?>

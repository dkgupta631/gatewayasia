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
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    $contract_id = $data->contract_id;
    
    $result = [];

    if (empty($contract_id)) {
        $msg = "Contract ID is required";
        echo api_json($result, $msg);
        die();
    }

    $sql = mysql_query("
    SELECT 
        tbl_call_checklist.*,
        tbl_checklist_history.*,
        tbl_add_building_info.*,
        tbl_building_floor.*,
        tbl_add_floor.*,
        tbl_add_unit.*,
        tbl_contract.*,
        tbl_add_agency.*    
    FROM 
        tbl_call_checklist
    LEFT JOIN 
        tbl_checklist_history 
    ON 
        tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id
    LEFT JOIN 
        tbl_add_building_info 
    ON 
        tbl_checklist_history.histor_building = tbl_add_building_info.bldid
    LEFT JOIN 
        tbl_building_floor 
    ON 
        tbl_checklist_history.history_floor = tbl_building_floor.building_floor_id
    LEFT JOIN 
        tbl_add_floor 
    ON 
        tbl_building_floor.floor_id = tbl_add_floor.fid
    LEFT JOIN 
        tbl_add_unit 
    ON 
        tbl_checklist_history.history_unit = tbl_add_unit.uid
    LEFT JOIN 
        tbl_contract 
    ON 
        tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id
    LEFT JOIN 
        tbl_add_agency 
    ON 
        tbl_add_agency.fid = tbl_call_checklist.agency     
    WHERE 
        tbl_contract.contract_id = '$contract_id'
    AND 
        tbl_contract.contreact_ref_no IS NOT NULL
", $link);

    if (!$sql) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $contractData = mysql_fetch_assoc($sql);
    if ($contractData) {

        $floor_id = $contractData['floor_id'];
        $floor_query = mysql_query("SELECT floor_no FROM tbl_add_floor WHERE fid = '$floor_id'", $link);
        $floor_data = mysql_fetch_assoc($floor_query);


        $unit_details = [
            'complex_name' => $contractData['name'],
            'sub_division' => $floor_data['floor_no'] ? $floor_data['floor_no']:null,
            'unit_no' => $contractData['unit_no']
        ];


        unset($contractData['complex_name'], $contractData['unit_no'], $contract_data['floor_id']);


        $unit_info = [ 
            $unit_details
        ];
        
    } 

    $employeeDetails = [];
    $employee_id = $contractData['employee'];
    $employeeDetailsQuery = mysql_query("
        SELECT * FROM tbl_add_employee 
        WHERE eid = '$employee_id'
    ", $link);

    if ($employeeDetailsQuery) {
        $employeeDetails = mysql_fetch_assoc($employeeDetailsQuery);
    } else {
        $msg = "Failed to fetch employee details: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $contractItems = [];
    $contractItemsQuery = mysql_query("
        SELECT * FROM contract_items 
        WHERE contract_id = '$contract_id'
    ", $link);

    if ($contractItemsQuery) {
        while ($itemRow = mysql_fetch_assoc($contractItemsQuery)) {
            $contractItems[] = $itemRow;
        }
    } else {
        $msg = "Failed to fetch contract items: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $utilityItems = [];
    $utilityItemsQuery = mysql_query("
        SELECT * FROM tbl_utility_contract 
        LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_utility_contract.utility_contract_master_id
        
        WHERE tbl_utility_contract.utility_contract_ids = '$contract_id'
    ", $link);

    if ($utilityItemsQuery) {
        while ($utilityRow = mysql_fetch_assoc($utilityItemsQuery)) {
            $utilityItems[] = $utilityRow;
        }
    } else {
        $msg = "Failed to fetch utility items: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $ownerDetails = [];
    $ownername = $contractData['unit_owner_id'];
    $ownerDetailsQuery = mysql_query("
        SELECT * FROM tbl_add_owner 
        WHERE ownid = '$ownername'
    ", $link);

    if ($ownerDetailsQuery) {
        $ownerDetails = mysql_fetch_assoc($ownerDetailsQuery);
    } else {
        $msg = "Failed to fetch owner details: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $invoiceDetails = [];
    $invoiceDetailsQuery = mysql_query("
        SELECT * FROM contract_invoice 
        WHERE contract_id = '$contract_id'
        AND type = 1
    ", $link);

    if ($invoiceDetailsQuery) {
        while ($invoiceRow = mysql_fetch_assoc($invoiceDetailsQuery)) {
            $item_id = $invoiceRow['item'];

            $itemQuery = mysql_query("
                SELECT type_name FROM tbl_payment_types 
                WHERE payment_type_id = '$item_id'
            ", $link);

            if ($itemQuery && $itemRow = mysql_fetch_assoc($itemQuery)) {
                $invoiceRow['item_name'] = $itemRow['type_name'];
            } else {
                $invoiceRow['item_name'] = null; 
            }

            $invoiceDetails[] = $invoiceRow;
        }
    } else {
        $msg = "Failed to fetch invoice details: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $roomRemarkStatus = [];
    $rrm_sts_id = $contractData['rrm_sts_id'];
    $roomRemarkStatusQuery = mysql_query("
        SELECT * FROM room_remak_status 
        WHERE rrm_sts_id = '$rrm_sts_id'
    ", $link);

    if ($roomRemarkStatusQuery) {
        $roomRemarkStatus = mysql_fetch_assoc($roomRemarkStatusQuery);
    } else {
        $msg = "Failed to fetch room remark status: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $contractDependencies = [];
    $contractDependenciesQuery = mysql_query("
    SELECT 
        cd.*, 
        c.nicename AS country_name 
    FROM 
        contract_dependencies cd
    LEFT JOIN 
        country c ON cd.depen_nationality = c.id
    WHERE 
        cd.contract_id = '$contract_id'
", $link);


    if ($contractDependenciesQuery) {
        while ($dependencyRow = mysql_fetch_assoc($contractDependenciesQuery)) {
            unset($dependencyRow['password']);

            $parkingData = [];
            
              
                    $parkingData[] = [
                        'parking_code' => $dependencyRow['depen_parking'],
                        'from_date' => $dependencyRow['depen_from_date'],
                        'to_date' => $dependencyRow['depen_to_date']
                    ];
                
            

            $dependencyRow['parking_info'] = $parkingData;
            $contractDependencies[] = $dependencyRow;
        }
    } else {
        $msg = "Failed to fetch contract dependencies: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $depositHistory = [];
    $depositHistoryQuery = mysql_query("
        SELECT * FROM deposit_history 
        WHERE contract_id = '$contract_id'
    ", $link);

    if ($depositHistoryQuery) {
        while ($depositRow = mysql_fetch_assoc($depositHistoryQuery)) {
            $depositHistory[] = $depositRow;
        }
    } else {
        $msg = "Failed to fetch deposit history: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $result['contract'] = $contractData;
    $result['employee_details'] = $employeeDetails;
    $result['contract_items'] = $contractItems;
    $result['utility_items'] = $utilityItems;
    $result['owner_details'] = $ownerDetails;
    $result['invoice_details'] = $invoiceDetails;
    $result['room_remark_status'] = $roomRemarkStatus;
    $result['contract_dependencies'] = $contractDependencies;
    $result['deposit_history'] = $depositHistory;
    $result['unit_detils'] = $unit_info;
    
    

    if (!empty($result['contract'])) {
        $msg = "Records fetched successfully";
        echo api_json($result, $msg);
        die();
    } else {
        $msg = "No records found";
        echo api_json([], $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    die();
}
?>

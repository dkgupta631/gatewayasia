<?php require_once __DIR__ . '/../../php_compat.php';
/**
 * Asset Status Integration Logic
 * Handles automatic status updates when asset transfers occur
 * Date: 2025-09-15
 */

/**
 * Update asset assignment status when transfer occurs
 * @param int $asset_id - The asset being transferred
 * @param int $from_unit_id - Source unit ID (optional)
 * @param int $to_unit_id - Destination unit ID
 * @param string $transfer_date - Date of transfer
 * @param mysqli $link - Database connection
 * @return bool - Success status
 */
function updateAssetAssignmentStatus($asset_id, $from_unit_id, $to_unit_id, $transfer_date, $link) {
    try {
        // Start transaction
        mysql_query("START TRANSACTION", $link);
        
        // 1. Complete existing assignment if from_unit_id is provided
        if($from_unit_id && $from_unit_id != '') {
            $complete_sql = "UPDATE bmms_unit_asset_assignment
                           SET status = 'Complete',
                               to_date = '$transfer_date',
                               updated_at = NOW()
                           WHERE asset_name_id = '$asset_id'
                           AND unit_id = '$from_unit_id'
                           AND status = 'Assigned'
                           AND (to_date IS NULL OR to_date = '0000-00-00')";
            
            $complete_result = mysql_query($complete_sql, $link);
            if(!$complete_result) {
                mysql_query("ROLLBACK", $link);
                return false;
            }
        }
        
        // 2. Create new assignment for destination unit
        if($to_unit_id && $to_unit_id != '') {
            // Get asset type for the new assignment
            $asset_info_sql = "SELECT asset_type_code, asset_code FROM bmms_asset_type WHERE asset_type_id = '$asset_id'";
            $asset_info_result = mysql_query($asset_info_sql, $link);

            if($asset_info_result && mysql_num_rows($asset_info_result) > 0) {
                $asset_info = mysql_fetch_array($asset_info_result);
                $asset_type_code = $asset_info['asset_type_code'];
                $asset_code = $asset_info['asset_code'];

                $assign_sql = "INSERT INTO bmms_unit_asset_assignment
                             (unit_id, asset_type_id, asset_name_id, asset_code, from_date, status, history_type, created_at)
                             VALUES
                             ('$to_unit_id', '$asset_type_code', '$asset_id', '$asset_code', '$transfer_date', 'Assigned', 'Transfer', NOW())";
                
                $assign_result = mysql_query($assign_sql, $link);
                if(!$assign_result) {
                    mysql_query("ROLLBACK", $link);
                    return false;
                }
            } else {
                mysql_query("ROLLBACK", $link);
                return false;
            }
        }
        
        // Commit transaction
        mysql_query("COMMIT", $link);
        return true;
        
    } catch (Exception $e) {
        mysql_query("ROLLBACK", $link);
        return false;
    }
}

/**
 * Check if asset is currently assigned to a unit
 * @param int $asset_id - The asset ID to check
 * @param mysqli $link - Database connection
 * @return array|false - Current assignment info or false if not assigned
 */
function getCurrentAssetAssignment($asset_id, $link) {
    $sql = "SELECT uaa.*, u.unit_no, bf.building_floor_id, b.name as building_name, f.floor_no
            FROM bmms_unit_asset_assignment uaa
            LEFT JOIN tbl_add_unit u ON uaa.unit_id = u.uid
            LEFT JOIN tbl_building_floor bf ON u.building_floor_id = bf.building_floor_id
            LEFT JOIN tbl_add_building_info b ON bf.building_id = b.bldid
            LEFT JOIN tbl_add_floor f ON bf.floor_id = f.fid
            WHERE uaa.asset_name_id = '$asset_id'
            AND uaa.status = 'Assigned'
            AND (uaa.to_date IS NULL OR uaa.to_date = '0000-00-00')
            ORDER BY uaa.from_date DESC
            LIMIT 1";

    $result = mysql_query($sql, $link);

    if($result && mysql_num_rows($result) > 0) {
        return mysql_fetch_array($result);
    }

    return false;
}

/**
 * Get asset transfer history for a specific asset
 * @param int $asset_id - The asset ID
 * @param mysqli $link - Database connection
 * @return array - Transfer history
 */
function getAssetTransferHistory($asset_id, $link) {
    $sql = "SELECT at.*,
                   fb.name as from_building, tb.name as to_building,
                   ff.floor_no as from_floor, tf.floor_no as to_floor,
                   fu.unit_no as from_unit, tu.unit_no as to_unit,
                   s.name as created_by_name
            FROM bmms_asset_transfer at
            LEFT JOIN tbl_add_building_info fb ON at.from_complex_id = fb.bldid
            LEFT JOIN tbl_add_building_info tb ON at.to_complex_id = tb.bldid
            LEFT JOIN tbl_building_floor fbf ON at.from_subdivision_id = fbf.building_floor_id
            LEFT JOIN tbl_add_floor ff ON fbf.floor_id = ff.fid
            LEFT JOIN tbl_building_floor tbf ON at.to_subdivision_id = tbf.building_floor_id
            LEFT JOIN tbl_add_floor tf ON tbf.floor_id = tf.fid
            LEFT JOIN tbl_add_unit fu ON at.from_unit_id = fu.uid
            LEFT JOIN tbl_add_unit tu ON at.to_unit_id = tu.uid
            LEFT JOIN staff s ON at.created_by = s.staff_id
            WHERE at.asset_id = '$asset_id'
            ORDER BY at.transfer_date DESC, at.created_at DESC";

    $result = mysql_query($sql, $link);
    $history = array();

    if($result) {
        while($row = mysql_fetch_array($result)) {
            $history[] = $row;
        }
    }

    return $history;
}

/**
 * Validate transfer location compatibility
 * @param int $from_unit_id - Source unit ID
 * @param int $to_unit_id - Destination unit ID
 * @param mysqli $link - Database connection
 * @return array - Validation result with status and message
 */
function validateTransferLocation($from_unit_id, $to_unit_id, $link) {
    $result = array('valid' => true, 'message' => '');

    
    // Validate unit existence
    if($to_unit_id) {
        $unit_check = mysql_query("SELECT uid FROM tbl_add_unit WHERE uid = '$to_unit_id'", $link);
        if(!$unit_check || mysql_num_rows($unit_check) == 0) {
            $result['valid'] = false;
            $result['message'] = 'Destination unit does not exist.';
            return $result;
        }
    }
    
    if($from_unit_id) {
        $unit_check = mysql_query("SELECT uid FROM tbl_add_unit WHERE uid = '$from_unit_id'", $link);
        if(!$unit_check || mysql_num_rows($unit_check) == 0) {
            $result['valid'] = false;
            $result['message'] = 'Source unit does not exist.';
            return $result;
        }
    }
    
    return $result;
}

/**
 * Log asset status change for audit trail
 * @param int $asset_id - The asset ID
 * @param string $action - Action performed (transfer, assign, complete)
 * @param string $details - Additional details
 * @param int $user_id - User performing the action
 * @param mysqli $link - Database connection
 * @return bool - Success status
 */
function logAssetStatusChange($asset_id, $action, $details, $user_id, $link) {
    $log_sql = "INSERT INTO tbl_asset_status_log 
                (asset_id, action, details, user_id, created_at)
                VALUES 
                ('$asset_id', '$action', '$details', '$user_id', NOW())";
    
    $result = mysql_query($log_sql, $link);
    return $result ? true : false;
}

/**
 * Get asset status summary for dashboard/reporting
 * @param mysqli $link - Database connection
 * @return array - Status summary
 */
function getAssetStatusSummary($link) {
    $summary = array(
        'total_assets' => 0,
        'assigned_assets' => 0,
        'available_assets' => 0,
        'recent_transfers' => 0
    );
    
    // Total assets
    $total_result = mysql_query("SELECT COUNT(*) as total FROM bmms_asset_type", $link);
    if($total_result) {
        $total_row = mysql_fetch_array($total_result);
        $summary['total_assets'] = $total_row['total'];
    }

    // Assigned assets
    $assigned_result = mysql_query("SELECT COUNT(DISTINCT asset_name_id) as assigned FROM bmms_unit_asset_assignment WHERE status = 'Assigned' AND (to_date IS NULL OR to_date = '0000-00-00')", $link);
    if($assigned_result) {
        $assigned_row = mysql_fetch_array($assigned_result);
        $summary['assigned_assets'] = $assigned_row['assigned'];
    }
    
    // Available assets
    $summary['available_assets'] = gw_num($summary['total_assets']) - gw_num($summary['assigned_assets']);
    
    // Recent transfers (last 30 days)
    $recent_result = mysql_query("SELECT COUNT(*) as recent FROM tbl_asset_transfer WHERE transfer_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)", $link);
    if($recent_result) {
        $recent_row = mysql_fetch_array($recent_result);
        $summary['recent_transfers'] = $recent_row['recent'];
    }
    
    return $summary;
}
?>

<?php require_once __DIR__ . '/../../php_compat.php';
/**
 * Auto Work Order Creation Cron Job
 * 
 * This script should be run daily to create automatic work orders 
 * 2 days before the scheduled date.
 * 
 * To set up the cron job, add this line to your crontab:
 * 0 6 * * * /usr/bin/php /path/to/your/bmms/cron/auto_work_order_cron.php
 * 
 * This will run the script daily at 6:00 AM
 */

// Include the database connection
include('../../header.php');

// Log file for debugging
$log_file = dirname(__FILE__) . '/auto_work_order_cron.log';

function writeLog($message) {
    global $log_file;
    $timestamp = gw_date('Y-m-d H:i:s');
    file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND | LOCK_EX);
}

/**
 * Get current asset assignment details
 */
function getCurrentAssetAssignment($asset_id, $link) {
    $sql = "SELECT uaa.*, u.unit_no, u.uid as unit_id, bf.building_floor_id, bf.building_id, b.name as building_name, f.floor_no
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

writeLog("Auto Work Order Cron Job Started");

try {
    // Calculate the target date (2 days from now)
    $target_date = gw_date('Y-m-d', gw_strtotime('+2 days'));
    writeLog("Looking for schedules for date: $target_date");
    
    // Get all active auto work order schedules for the target date
    $schedules_query = "SELECT aws.*, at.asset_type, at.asset_type_code 
                       FROM bmms_auto_work_order_schedules aws
                       LEFT JOIN bmms_asset_type at ON aws.asset_type_id = at.asset_type_id
                       WHERE aws.schedule_date = '$target_date' 
                       AND aws.is_active = 1";
    
    $schedules_result = mysql_query($schedules_query, $link);
    
    if (!$schedules_result) {
        writeLog("Error fetching schedules: " . mysql_error($link));
        exit;
    }
    
    $schedules_count = mysql_num_rows($schedules_result);
    writeLog("Found $schedules_count schedules for $target_date");
    
    $created_count = 0;
    $skipped_count = 0;
    
    while ($schedule = mysql_fetch_array($schedules_result)) {
        $schedule_id = $schedule['schedule_id'];
        $asset_type_id = $schedule['asset_type_id'];
        
        writeLog("Processing schedule ID: $schedule_id for asset type: {$schedule['asset_type']}");

        // Check if work order already exists for this schedule and date
        $existing_check = "SELECT log_id FROM bmms_auto_work_order_log
                          WHERE schedule_id = '$schedule_id'
                          AND scheduled_date = '$target_date'";

        $existing_result = mysql_query($existing_check, $link);

        if (mysql_num_rows($existing_result) > 0) {
            writeLog("Work order already exists for schedule ID: $schedule_id, skipping");
            $skipped_count++;
            continue;
        }

        // Get current asset assignment to determine location
        $current_assignment = getCurrentAssetAssignment($asset_type_id, $link);
        if (!$current_assignment) {
            writeLog("Asset ID $asset_type_id is not currently assigned to any unit, skipping");
            $skipped_count++;
            continue;
        }

        $complex_id = $current_assignment['building_id'];
        $subdivision_id = $current_assignment['building_floor_id'];
        $unit_id = $current_assignment['unit_id'];

        writeLog("Asset assigned to Complex: $complex_id, Subdivision: $subdivision_id, Unit: $unit_id");
        
        // Generate work order number
        $wo_count_query = mysql_query("SELECT COUNT(*) as total FROM bmms_work_orders", $link);
        $wo_count_row = mysql_fetch_array($wo_count_query);
        $next_number = gw_num($wo_count_row['total']) + 1;
        $work_order_no = 'WO_' . str_pad($next_number, 4, '0', STR_PAD_LEFT);
        
        // Ensure unique work order number
        while(true) {
            $check_wo = mysql_query("SELECT work_order_id FROM bmms_work_orders WHERE work_order_no = '$work_order_no'", $link);
            if(mysql_num_rows($check_wo) == 0) {
                break;
            }
            $next_number++;
            $work_order_no = 'WO_' . str_pad($next_number, 4, '0', STR_PAD_LEFT);
        }
        
        // Get a default technician and supervisor (you may want to customize this logic)
        $default_tech_query = mysql_query("SELECT staff_id FROM staff WHERE role_id = 12 AND s_status = 1 LIMIT 1", $link);
        $default_tech = mysql_fetch_array($default_tech_query);
        $technician_id = $default_tech ? $default_tech['staff_id'] : 1;

        $default_super_query = mysql_query("SELECT staff_id FROM staff WHERE role_id IN (6,7,8,9) AND s_status = 1 LIMIT 1", $link);
        $default_super = mysql_fetch_array($default_super_query);
        $supervisor_id = $default_super ? $default_super['staff_id'] : 1;
        
        // Create the work order - matching exact structure from add_work_order.php
        $insert_wo_sql = "INSERT INTO bmms_work_orders (
            work_order_no, work_order_type, date_of_issue, scheduled_date, priority, status, asset_type_id, asset_name_id,
            complex_id, subdivision_id, unit_id, manufacturer_model, maintenance_type,
            checklist_sop_reference, estimated_duration, task_description, technician_engineer_id,
            team_vendor, supervisor_approver_id, spare_parts_materials, tools_required,
            start_datetime, completion_datetime, attachments_photos, readings_temperature,
            readings_pressure, readings_hours_run, work_performed_notes, labor_hours,
            material_cost, total_cost, inspected_by_id, approval_status,
            signature_digital_approval, remarks_comments, created_by, created_at
        ) VALUES (
            '" . mysql_real_escape_string($work_order_no) . "',
            'Auto',
            '" . gw_date('Y-m-d') . "',
            '" . mysql_real_escape_string($target_date) . "',
            '" . mysql_real_escape_string($schedule['priority']) . "',
            '" . mysql_real_escape_string($schedule['status']) . "',
            '" . intval($asset_type_id) . "',
            '" . intval($asset_type_id) . "',
            '" . intval($complex_id) . "',
            '" . intval($subdivision_id) . "',
            '" . intval($unit_id) . "',
            '',
            '" . mysql_real_escape_string($schedule['maintenance_type']) . "',
            '',
            '" . intval($schedule['duration_intervals']) . "',
            'Auto-generated work order for " . mysql_real_escape_string($schedule['asset_type']) . " - " . mysql_real_escape_string($schedule['maintenance_type']) . " maintenance',
            '" . intval($technician_id) . "',
            '',
            '" . intval($supervisor_id) . "',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            0,
            0,
            0,
            '" . intval($supervisor_id) . "',
            'Pending',
            '',
            'Auto-generated work order',
            1,
            NOW()
        )";
        
        if (mysql_query($insert_wo_sql, $link)) {
            $work_order_id = mysql_insert_id($link);
            writeLog("Created work order ID: $work_order_id with number: $work_order_no");
            
            // Log the creation to prevent duplicates
            $log_sql = "INSERT INTO bmms_auto_work_order_log (
                schedule_id, work_order_id, scheduled_date, generated_date, created_at
            ) VALUES (
                '$schedule_id',
                '$work_order_id',
                '$target_date',
                '" . gw_date('Y-m-d') . "',
                NOW()
            )";
            
            if (mysql_query($log_sql, $link)) {
                writeLog("Logged work order creation for schedule ID: $schedule_id");
                $created_count++;
            } else {
                writeLog("Error logging work order creation: " . mysql_error($link));
            }
        } else {
            writeLog("Error creating work order: " . mysql_error($link));
        }
    }
    
    writeLog("Cron job completed. Created: $created_count, Skipped: $skipped_count work orders");
    
} catch (Exception $e) {
    writeLog("Error in cron job: " . $e->getMessage());
}

mysql_close($link);
writeLog("Auto Work Order Cron Job Ended");
?>

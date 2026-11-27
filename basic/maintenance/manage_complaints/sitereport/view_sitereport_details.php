<?php
require_once('../../../auth.php');
require_once('../../../config.php');

/*
 * ══════════════════════════════════════════════════════════════
 *  SITEREPORT APPROVAL HELPER FUNCTIONS
 *
 *  Main table    : main_sitereports
 *    status col  : apprv_status
 *    stage col   : apprv_stage
 *    approver col: approved_by
 *
 *  History table : main_sitereports_history
 *    FK          : sitereport_id
 *    approver    : approve_by
 *    message     : dtlmsg
 *    date        : approve_date
 *    stage       : apvl_stage
 *    status      : status
 *    group       : group_id
 * ══════════════════════════════════════════════════════════════
 */


// ─────────────────────────────────────────────────────────────────────────────
// hold_details()
// Puts a site report on Hold (status = 4).
// ─────────────────────────────────────────────────────────────────────────────
function hold_details(
    $con,
    $parent_id,
    $approve,           // 'apprv_status'
    $main_table,        // 'main_sitereports'
    $details_table,     // 'main_sitereports_history'
    $status,            // 4
    $updatestage_no,
    $sessionid,
    $msg,
    $remark,
    $hold_days,
    $hold_end_date,
    $ip_address,
    $group_id = '',
    $main_approved_by = 'approved_by'  // 'approved_by' on main_sitereports
) {
    $created_at = date('Y-m-d H:i:s');

    if ($main_table != "" && $approve != "" && $status == 4) {
        $upd = "UPDATE `$main_table`
                SET `$approve` = '$status',
                    `$main_approved_by` = '$sessionid'
                WHERE `id` = '$parent_id'";
        mysqli_query($con, $upd);
    }

    $hold_end_date = ($hold_days > 0)
        ? date('Y-m-d', strtotime("+$hold_days days"))
        : date('Y-m-d');

    $group_sql = ($group_id != '') ? ", `group_id`" : "";
    $group_val = ($group_id != '') ? ", '$group_id'" : "";

    // History table columns: sitereport_id, approve_by, dtlmsg, approve_date, status, remark, apvl_stage, ip_address, hold_days, hold_end_date [, group_id]
    $sql = "INSERT INTO `$details_table`
                (`sitereport_id`, `approve_by`, `dtlmsg`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`, `hold_days`, `hold_end_date` $group_sql)
            VALUES
                ('$parent_id', '$sessionid', '$msg', '$created_at', '$status', '$remark', '$updatestage_no', '$ip_address', '$hold_days', '$hold_end_date' $group_val)";

    $sql_query = mysqli_query($con, $sql);

    return $sql_query ? 1 : 2;
}


// ─────────────────────────────────────────────────────────────────────────────
// release_details()
// Releases a held site report back into the approval flow.
//
// BUG FIXED: The UPDATE that closes the old Hold row in the history table
// must use `approve_by` (the history table's approver column), NOT
// `approved_by` (which only exists on the main table). Using the wrong column
// caused the UPDATE to fail silently and left Hold rows with status=4 open.
// ─────────────────────────────────────────────────────────────────────────────
function release_details(
    $con,
    $parent_id,
    $approve,           // 'apprv_status'
    $main_table,        // 'main_sitereports'
    $details_table,     // 'main_sitereports_history'
    $status,            // 2
    $updatestage_no,
    $sessionid,
    $msg,
    $remark,
    $ip_address,
    $is_parallel = 0,
    $group_id = '',
    $main_approved_by = 'approved_by'  // 'approved_by' on main_sitereports
) {
    $created_at = date('Y-m-d H:i:s');

    // Reset main table: status=0 (pending) if stage resets, else status=2 (in-progress)
    if ($updatestage_no == 0) {
        $upd = "UPDATE `$main_table`
                SET `$approve` = '0',
                    `apprv_stage` = '$updatestage_no',
                    `$main_approved_by` = '$sessionid'
                WHERE `id` = '$parent_id'";
    } else {
        $upd = "UPDATE `$main_table`
                SET `$approve` = '2',
                    `$main_approved_by` = '$sessionid'
                WHERE `id` = '$parent_id'";
    }

    $sqldt = mysqli_query($con, $upd);

    if (!$sqldt) {
        return 2;
    }

    $group_sql = ($group_id != '') ? ", `group_id`" : "";
    $group_val = ($group_id != '') ? ", '$group_id'" : "";

    // Insert Released history row (status = 95)
    $sql = "INSERT INTO `$details_table`
                (`sitereport_id`, `approve_by`, `dtlmsg`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address` $group_sql)
            VALUES
                ('$parent_id', '$sessionid', '$msg', '$created_at', '95', '$remark', '$updatestage_no', '$ip_address' $group_val)";

    $sql_query = mysqli_query($con, $sql);

    if (!$sql_query) {
        return 2;
    }

    // Close the old Hold row → status = 96
    // IMPORTANT: use `approve_by` here — this is the history table column.
    // `approved_by` is a main-table column and does NOT exist in main_sitereports_history.
    $close_hold = "UPDATE `$details_table`
                   SET `status` = '96', `approve_by` = '$sessionid'
                   WHERE `sitereport_id` = '$parent_id'
                     AND `status` = '4'";
    $sql_query5 = mysqli_query($con, $close_hold);

    return $sql_query5 ? 1 : 2;
}


// ─────────────────────────────────────────────────────────────────────────────
// recheck_details()
// Sends a site report back to the creator for correction (status = 3).
// ─────────────────────────────────────────────────────────────────────────────
function recheck_details(
    $con,
    $parent_id,
    $approve,           // 'apprv_status'
    $main_table,        // 'main_sitereports'
    $details_table,     // 'main_sitereports_history'
    $status,            // 3
    $updatestage_no,    // 0 — reset to start of workflow
    $sessionid,
    $msg,
    $remark,
    $ip_address,
    $group_id = '',
    $main_approved_by = 'approved_by'  // 'approved_by' on main_sitereports
) {
    $created_at = date('Y-m-d H:i:s');

    $upd = "UPDATE `$main_table`
            SET `$approve` = '$status',
                `apprv_stage` = '$updatestage_no',
                `$main_approved_by` = '$sessionid'
            WHERE `id` = '$parent_id'";

    $sqldt = mysqli_query($con, $upd);

    if (!$sqldt) {
        return 2;
    }

    $group_sql = ($group_id != '') ? ", `group_id`" : "";
    $group_val = ($group_id != '') ? ", '$group_id'" : "";

    $sql = "INSERT INTO `$details_table`
                (`sitereport_id`, `approve_by`, `dtlmsg`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address` $group_sql)
            VALUES
                ('$parent_id', '$sessionid', '$msg', '$created_at', '$status', '$remark', '$updatestage_no', '$ip_address' $group_val)";

    $sql_query = mysqli_query($con, $sql);

    return $sql_query ? 1 : 2;
}


// ─────────────────────────────────────────────────────────────────────────────
// getStatusForActionValue()
// Maps approval action name → numeric status code.
// ─────────────────────────────────────────────────────────────────────────────
function getStatusForActionValue($con, $actionValue, $stage_no = '') {
    switch ($actionValue) {
        case 'Reject':
        case 'Rejected':
            return 6;
        case 'Release':
            return 2;
        case 'Recheck':
            return 3;
        case 'Hold':
            return 4;
        default:
            return 0;
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// getUserIpAddr()
// Returns the real client IP, accounting for proxies/load balancers.
// ─────────────────────────────────────────────────────────────────────────────
function getUserIpAddr() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // X-Forwarded-For can contain a comma-separated list; take the first IP
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}
?>
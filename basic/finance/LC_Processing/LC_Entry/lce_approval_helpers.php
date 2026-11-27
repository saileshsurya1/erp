<?php
require_once('../../../config.php');

/**
 * Approve — writes main status + stage, inserts one history row.
 * $apvl_attch is optional (empty string when no attachment uploaded).
 */
function lce_approval_details(
    $con,
    $id,
    $approve,
    $main_table,
    $details_table,
    $nstatus,
    $custage,
    $sessionid,
    $msg,
    $remark,
    $ip_address,
    $apstatus,
    $apprvstageno,
    $apprvgroupid,
    $apvl_attch = ''
) {
    $upd = mysqli_query($con, "
        UPDATE `$main_table`
        SET `$approve` = '$nstatus', `stage_no` = '$custage'
        WHERE `id` = '$id'
    ");
    if (!$upd) {
        error_log("lce_approval_details UPDATE failed: " . mysqli_error($con));
        return 0;
    }

    $msg_esc    = mysqli_real_escape_string($con, $msg);
    $attch_esc  = mysqli_real_escape_string($con, $apvl_attch);
    $remark_esc = mysqli_real_escape_string($con, $remark);

    $ins = mysqli_query($con, "
        INSERT INTO `$details_table`
            (`lce_id`, `aprvr_stg`, `aprvr_id`, `check_status`, `msg`,
             `ip_address`, `group_id`, `hold_days`, `hold_end_date`,
             `dt`, `updated_on`, `remark`)
        VALUES
            ('$id', '$apprvstageno', '$sessionid', '$apstatus', '$msg_esc',
             '$ip_address', '$apprvgroupid', '0', NULL,
             NOW(), NOW(), '$remark_esc')
    ");
    if (!$ins) {
        error_log("lce_approval_details INSERT failed: " . mysqli_error($con));
        return 0;
    }

    return 1;
}

/**
 * Reject — main status = 6, main stage = 0
 * History status = 6, history stage = current stage
 */
function lce_reject_details(
    $con, $id, $approve, $main_table, $details_table,
    $sessionid, $msg, $remark, $ip_address,
    $current_stage, $group_id
) {
    return lce_approval_details(
        $con, $id, $approve, $main_table, $details_table,
        6, 0,
        $sessionid, $msg, $remark, $ip_address,
        6, $current_stage, $group_id
    );
}

/**
 * Hold — main status = 4, main stage unchanged
 * History status = 4, history stage = current stage
 */
function lce_hold_details(
    $con, $id, $approve, $main_table, $details_table,
    $sessionid, $msg, $remark, $hold_days, $ip_address,
    $current_stage, $group_id
) {
    $upd = mysqli_query($con, "
        UPDATE `$main_table`
        SET `$approve` = '4', `stage_no` = '$current_stage'
        WHERE `id` = '$id'
    ");
    if (!$upd) {
        error_log("lce_hold_details UPDATE failed: " . mysqli_error($con));
        return 0;
    }

    $msg_esc       = mysqli_real_escape_string($con, $msg);
    $remark_esc    = mysqli_real_escape_string($con, $remark);
    $hold_days     = (int) $hold_days;
    $hold_end_date = date('Y-m-d', strtotime("+$hold_days days"));

    $ins = mysqli_query($con, "
        INSERT INTO `$details_table`
            (`lce_id`, `aprvr_stg`, `aprvr_id`, `check_status`, `msg`,
             `ip_address`, `group_id`, `hold_days`, `hold_end_date`,
             `dt`, `updated_on`, `remark`)
        VALUES
            ('$id', '$current_stage', '$sessionid', '4', '$msg_esc',
             '$ip_address', '$group_id', '$hold_days', '$hold_end_date',
             NOW(), NOW(), '$remark_esc')
    ");
    if (!$ins) {
        error_log("lce_hold_details INSERT failed: " . mysqli_error($con));
        return 0;
    }

    /* Mark any open Hold row as released (96) — matches beneficiary pattern */
    mysqli_query($con, "
        UPDATE `$details_table`
        SET `check_status` = '96'
        WHERE `lce_id` = '$id' AND `check_status` = '4'
    ");

    return 1;
}

/**
 * Release — main status = 2, main stage unchanged
 * History status = 95, history stage = current stage
 */
function lce_release_details(
    $con, $id, $approve, $main_table, $details_table,
    $sessionid, $msg, $remark, $ip_address,
    $current_stage, $group_id
) {
    return lce_approval_details(
        $con, $id, $approve, $main_table, $details_table,
        2, $current_stage,
        $sessionid, $msg, $remark, $ip_address,
        95, $current_stage, $group_id
    );
}

/**
 * Recheck — main status = 3, main stage = 0
 * History status = 3, history stage = 0
 */
function lce_recheck_details(
    $con, $id, $approve, $main_table, $details_table,
    $sessionid, $msg, $remark, $ip_address,
    $current_stage, $group_id
) {
    return lce_approval_details(
        $con, $id, $approve, $main_table, $details_table,
        3, 0,
        $sessionid, $msg, $remark, $ip_address,
        3, 0, $group_id
    );
}
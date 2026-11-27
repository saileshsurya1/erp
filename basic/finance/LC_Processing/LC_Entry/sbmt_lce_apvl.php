<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../erp_reports/all_activity/function.php');

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');

date_default_timezone_set("Asia/Calcutta");

$sessionid  = $_SESSION['ERP_SESS_ID'] ?? 0;
$ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
$action     = $_POST['action'] ?? '';

/* ==========================================================
   Common metadata
   ========================================================== */
$main_table        = "fin_lce";
$details_table     = "fin_lce_aprv";
$approve           = "aprv_status";
$refidcol          = "lce_id";
$approvercol       = "aprvr_id";
$history_statuscol = "check_status";
$stagenocol        = "aprvr_stg";
$group_id_nm       = "group_id";

/* Resolve menuid server-side */
$url    = "finance/LC_Processing/LC_Entry/pending_lcentrylist.php";
$menuid = getMenuById($con, $url);
if ($menuid <= 0) {
    error_log('sbmt_lce_apvl: getMenuById returned 0 for URL [' . $url . ']');
    echo 2;
    exit;
}

/* ==========================================================
   APPROVE
   ========================================================== */
if ($action == 'Approve') {

    $msg          = $_POST['Approve'] ?? '';
    $apval_status = $_POST['apval_status'] ?? '';
    $parent_id    = (int) ($_POST['parent_id']  ?? 0);
    $stage_no     = (int) ($_POST['stage_no']   ?? 0);
    $request_amt  = (float) ($_POST['total_amt'] ?? 0);

    $rqt_dtls = mysqli_query(
        $con,
        "SELECT `stage_no`,`aprv_status`,`created_by`,`orgid`,`prj_id`,`subprj_id`,`lcnum`
         FROM `$main_table` WHERE id = '$parent_id'"
    );
    $rqt_red = $rqt_dtls ? mysqli_fetch_object($rqt_dtls) : null;
    if (!$rqt_red) { echo 2; exit; }

    $created_by = (int) $rqt_red->created_by;
    $project_id = $rqt_red->prj_id    ?? '';
    $subproj_id = $rqt_red->subprj_id ?? '';
    $orgn_id    = $rqt_red->orgid     ?? '';
    $lcnum      = $rqt_red->lcnum     ?? '';
    $deptid     = getdeptid($con, $created_by);

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    $apvl_attch      = '';
    $apvl_attch_path = '';

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {

        /* ---- 0. Attachment (inside transaction → cleanup on rollback) ---- */
        if (!empty($_FILES['apvl_attch']['name'])) {
            $uploadDir = __DIR__ . '/LC_entry_attach/';
            if (!is_dir($uploadDir)) @mkdir($uploadDir, 0775, true);

            $base = preg_replace('/[^A-Za-z0-9_\-]/', '_', pathinfo($_FILES['apvl_attch']['name'], PATHINFO_FILENAME));
            $ext  = strtolower(pathinfo($_FILES['apvl_attch']['name'], PATHINFO_EXTENSION));
            $apvl_attch      = $base . '-' . time() . '.' . $ext;
            $apvl_attch_path = $uploadDir . $apvl_attch;

            if (!move_uploaded_file($_FILES['apvl_attch']['tmp_name'], $apvl_attch_path)) {
                throw new Exception('Attachment upload failed');
            }
        }

        /* ---- 1. Ask workflow for destination values ---- */
        $resultdatas = getapprovaldetails(
            $con,
            $menuid,
            $stage_no,
            $request_amt,
            $parent_id,
            $apval_status,
            $details_table,
            $refidcol,
            $approvercol,
            $history_statuscol,
            $project_id,
            $subproj_id,
            $deptid,
            $created_by,
            $orgn_id,
            $stagenocol,
            $group_id_nm,
            $group_id_val
        );

        if (!is_array($resultdatas) || count($resultdatas) < 6) {
            throw new Exception('getapprovaldetails returned incomplete data');
        }

        $nstatus      = $resultdatas[0];
        $custage      = $resultdatas[1];
        $apstatus     = $resultdatas[2];
        $remark       = $resultdatas[3];
        $apprvstageno = $resultdatas[4];
        $next_group   = $resultdatas[5];

        /* ---- 2. Update main + insert history ---- */
        $ok = lce_approval_details(
            $con, $parent_id, $approve, $main_table, $details_table,
            $nstatus, $custage, $sessionid, $msg, $remark, $ip_address,
            $apstatus, $apprvstageno, $next_group, $apvl_attch
        );
        if (!$ok) throw new Exception('lce_approval_details returned 0');

        /* ---- 3. Post-update state + notifications ---- */
        $q = mysqli_query(
            $con,
            "SELECT `id`,`lcnum`,`created_by`,`aprv_status`,`stage_no`,
                    `orgid`,`prj_id`,`subprj_id`
             FROM `$main_table` WHERE id = '$parent_id'"
        );
        $after   = mysqli_fetch_object($q);
        $deptid2 = getdeptid($con, $after->created_by);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        if ($after->aprv_status == 1) {
            $notif = "LC Entry " . $after->lcnum . " Approved By " . $emp_nm;
            saveNotice($con, $parent_id, "LC_Entry", '', $url, '', $notif,
                       $after->created_by, $sessionid, date('Y-m-d H:i:s'));
            $sts_dtls = "Final Approved";
        } else if ($after->aprv_status == 2) {
            $approver_str = getapprover(
                $con, $menuid, $after->stage_no, $after->aprv_status,
                $after->prj_id ?? '', $after->subprj_id ?? '',
                $deptid2, '', $after->created_by,
                $details_table, $refidcol, $parent_id,
                $history_statuscol, $stagenocol, $approvercol,
                $after->orgid ?? '', $group_id_nm, $next_group
            );
            $approver_ids = array_filter(array_map('trim', explode(',', (string)$approver_str)));
            $notif = "LC Entry " . $after->lcnum . " Approved By " . $emp_nm . " — waiting for next approval";
            foreach ($approver_ids as $aid) {
                if (trim($aid) === '') continue;
                saveNotice($con, $parent_id, "LC_Entry", '', $url, '', $notif,
                           $aid, $sessionid, date('Y-m-d H:i:s'));
            }
            $sts_dtls = "Approved";
        } else {
            $sts_dtls = "Approved";
        }

        /* ---- 4. Activity ---- */
        $module_dtls = "finance/LC_Processing/LC_Entry/lcentryview.php?id=" . $parent_id;
        storeAllActivity($con, "Finance", "LC Processing", $module_dtls, $sts_dtls,
                         $ip_address, $sessionid, "LC Entry", "LC Entry Details");

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        if (!empty($apvl_attch_path) && file_exists($apvl_attch_path)) @unlink($apvl_attch_path);
        error_log("LC Approve failed: " . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        echo 2;
    }
    exit;
}

/* ==========================================================
   REJECT
   ========================================================== */
if ($action == 'Reject') {

    $msg       = $_POST['Reject'] ?? '';
    $parent_id = (int) ($_POST['parent_id'] ?? 0);
    $stage_no  = (int) ($_POST['stage_no']  ?? 0);

    $rqt_dtls = mysqli_query($con, "SELECT `lcnum` FROM `$main_table` WHERE id = '$parent_id'");
    $rqt_red  = $rqt_dtls ? mysqli_fetch_object($rqt_dtls) : null;
    if (!$rqt_red) { echo 2; exit; }

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {
        $ok = lce_reject_details(
            $con, $parent_id, $approve, $main_table, $details_table,
            $sessionid, $msg, 'Reject', $ip_address, $stage_no, $group_id_val
        );
        if (!$ok) throw new Exception('lce_reject_details returned 0');

        $q = mysqli_query($con, "SELECT `lcnum`,`created_by` FROM `$main_table` WHERE id = '$parent_id'");
        $after = mysqli_fetch_object($q);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        saveNotice($con, $parent_id, "LC_Entry", '', $url, '',
                   "LC Entry " . $after->lcnum . " Rejected By " . $emp_nm,
                   $after->created_by, $sessionid, date('Y-m-d H:i:s'));

        $module_dtls = "finance/LC_Processing/LC_Entry/lcentryview.php?id=" . $parent_id;
        storeAllActivity($con, "Finance", "LC Processing", $module_dtls, "Rejected",
                         $ip_address, $sessionid, "LC Entry", "LC Entry Details");

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        error_log("LC Reject failed: " . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        echo 2;
    }
    exit;
}

/* ==========================================================
   HOLD
   ========================================================== */
if ($action == 'Hold') {

    $msg       = $_POST['Hold'] ?? '';
    $hold_days = (int) ($_POST['hold_days'] ?? 0);
    $parent_id = (int) ($_POST['parent_id'] ?? 0);
    $stage_no  = (int) ($_POST['stage_no']  ?? 0);

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {
        $ok = lce_hold_details(
            $con, $parent_id, $approve, $main_table, $details_table,
            $sessionid, $msg, 'Hold', $hold_days, $ip_address, $stage_no, $group_id_val
        );
        if (!$ok) throw new Exception('lce_hold_details returned 0');

        $q = mysqli_query($con, "SELECT `lcnum`,`created_by` FROM `$main_table` WHERE id = '$parent_id'");
        $after = mysqli_fetch_object($q);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        saveNotice($con, $parent_id, "LC_Entry", '', $url, '',
                   "LC Entry " . $after->lcnum . " put on Hold By " . $emp_nm,
                   $after->created_by, $sessionid, date('Y-m-d H:i:s'));

        $module_dtls = "finance/LC_Processing/LC_Entry/lcentryview.php?id=" . $parent_id;
        storeAllActivity($con, "Finance", "LC Processing", $module_dtls, "Hold",
                         $ip_address, $sessionid, "LC Entry", "LC Entry Details");

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        error_log("LC Hold failed: " . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        echo 2;
    }
    exit;
}

/* ==========================================================
   RELEASE
   ========================================================== */
if ($action == 'Release') {

    $msg       = $_POST['Release'] ?? '';
    $parent_id = (int) ($_POST['parent_id'] ?? 0);
    $stage_no  = (int) ($_POST['stage_no']  ?? 0);

    $rqt_dtls = mysqli_query(
        $con,
        "SELECT `created_by`,`orgid`,`prj_id`,`subprj_id`,`lcnum`
         FROM `$main_table` WHERE id = '$parent_id'"
    );
    $rqt_red = $rqt_dtls ? mysqli_fetch_object($rqt_dtls) : null;
    if (!$rqt_red) { echo 2; exit; }

    $created_by = (int) $rqt_red->created_by;
    $deptid     = getdeptid($con, $created_by);

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {
        $ok = lce_release_details(
            $con, $parent_id, $approve, $main_table, $details_table,
            $sessionid, $msg, 'Release', $ip_address, $stage_no, $group_id_val
        );
        if (!$ok) throw new Exception('lce_release_details returned 0');

        $q = mysqli_query(
            $con,
            "SELECT `id`,`lcnum`,`created_by`,`aprv_status`,`stage_no`,
                    `orgid`,`prj_id`,`subprj_id`
             FROM `$main_table` WHERE id = '$parent_id'"
        );
        $after   = mysqli_fetch_object($q);
        $deptid2 = getdeptid($con, $after->created_by);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        $where2       = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
        $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where2);
        if (empty($group_id_val)) $group_id_val = 1;

        $approver_str = getapprover(
            $con, $menuid, $after->stage_no, $after->aprv_status,
            $after->prj_id ?? '', $after->subprj_id ?? '',
            $deptid2, '', $after->created_by,
            $details_table, $refidcol, $parent_id,
            $history_statuscol, $stagenocol, $approvercol,
            $after->orgid ?? '', $group_id_nm, $group_id_val
        );
        $approver_ids = array_filter(array_map('trim', explode(',', (string)$approver_str)));
        $notif = "LC Entry " . $after->lcnum . " Released By " . $emp_nm . " — pending for approval";
        foreach ($approver_ids as $aid) {
            if (trim($aid) === '') continue;
            saveNotice($con, $parent_id, "LC_Entry", '', $url, '', $notif,
                       $aid, $sessionid, date('Y-m-d H:i:s'));
        }

        $module_dtls = "finance/LC_Processing/LC_Entry/lcentryview.php?id=" . $parent_id;
        storeAllActivity($con, "Finance", "LC Processing", $module_dtls, "Released",
                         $ip_address, $sessionid, "LC Entry", "LC Entry Details");

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        error_log("LC Release failed: " . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        echo 2;
    }
    exit;
}

/* ==========================================================
   RECHECK
   ========================================================== */
if ($action == 'Recheck') {

    $msg       = $_POST['Recheck'] ?? '';
    $parent_id = (int) ($_POST['parent_id'] ?? 0);
    $stage_no  = (int) ($_POST['stage_no']  ?? 0);

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {
        $ok = lce_recheck_details(
            $con, $parent_id, $approve, $main_table, $details_table,
            $sessionid, $msg, 'Recheck', $ip_address, $stage_no, $group_id_val
        );
        if (!$ok) throw new Exception('lce_recheck_details returned 0');

        $q = mysqli_query($con, "SELECT `lcnum`,`created_by` FROM `$main_table` WHERE id = '$parent_id'");
        $after = mysqli_fetch_object($q);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        saveNotice($con, $parent_id, "LC_Entry", '', $url, '',
                   "LC Entry " . $after->lcnum . " Rechecked By " . $emp_nm,
                   $after->created_by, $sessionid, date('Y-m-d H:i:s'));

        $module_dtls = "finance/LC_Processing/LC_Entry/lcentryview.php?id=" . $parent_id;
        storeAllActivity($con, "Finance", "LC Processing", $module_dtls, "Rechecked",
                         $ip_address, $sessionid, "LC Entry", "LC Entry Details");

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        error_log("LC Recheck failed: " . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        echo 2;
    }
    exit;
}

echo 2;
exit;

/* ==========================================================
   HELPERS — inlined (no separate file)
   ========================================================== */

/**
 * Approve writer — updates main + inserts history row.
 */
function lce_approval_details(
    $con, $id, $approve, $main_table, $details_table,
    $nstatus, $custage, $sessionid, $msg, $remark, $ip_address,
    $apstatus, $apprvstageno, $apprvgroupid, $apvl_attch = ''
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
    $sessionid, $msg, $remark, $ip_address, $current_stage, $group_id
) {
    return lce_approval_details(
        $con, $id, $approve, $main_table, $details_table,
        6, 0, $sessionid, $msg, $remark, $ip_address,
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

    /* Mark any open Hold row as released (96) */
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
    $sessionid, $msg, $remark, $ip_address, $current_stage, $group_id
) {
    return lce_approval_details(
        $con, $id, $approve, $main_table, $details_table,
        2, $current_stage, $sessionid, $msg, $remark, $ip_address,
        95, $current_stage, $group_id
    );
}

/**
 * Recheck — main status = 3, main stage = 0
 * History status = 3, history stage = 0
 */
function lce_recheck_details(
    $con, $id, $approve, $main_table, $details_table,
    $sessionid, $msg, $remark, $ip_address, $current_stage, $group_id
) {
    return lce_approval_details(
        $con, $id, $approve, $main_table, $details_table,
        3, 0, $sessionid, $msg, $remark, $ip_address,
        3, 0, $group_id
    );
}
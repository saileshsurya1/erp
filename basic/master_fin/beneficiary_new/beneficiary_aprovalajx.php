<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
include_once "../../erp_reports/all_activity/function.php";

date_default_timezone_set("Asia/Calcutta");

$sessionid  = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];
$action     = $_POST['action'] ?? '';

/* ==========================================================
   Common metadata
   ========================================================== */
$main_table        = "fin_beneficiary_accuntdtls";
$details_table     = "fin_beneficiary_accunt_apvl";
$approve           = "apvl_status";
$refidcol          = "benficary_acunt_id";
$approvercol       = "aprvl_id";
$history_statuscol = "act_status";       // STATUS column
$stagenocol        = "aprvl_stage";      // STAGE column
$group_id_nm       = "group_id";

/* ==========================================================
   APPROVE
   ========================================================== */
if ($action == 'approval_btn') {

    $msg          = $_POST['apvl_msg'] ?? '';
    $apval_status = $_POST['apvl_status'] ?? '';
    $parent_id    = (int)($_POST['main_id']  ?? 0);
    $stage_no     = (int)($_POST['stage_no'] ?? 0);

    $url    = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
    $menuid = getMenuById($con, $url);

    /* ---- Current row state ---- */
    $rqt_dtls = mysqli_query(
        $con,
        "SELECT `stage_no`,`apvl_status`,`created_by`,`org_id`,`prj_id`,`subprj_id`
         FROM `$main_table` WHERE id = '$parent_id'"
    );
    $rqt_red = mysqli_fetch_object($rqt_dtls);
    if (!$rqt_red) {
        echo 2;
        exit;
    }

    $created_by = $rqt_red->created_by;
    $project_id = $rqt_red->prj_id    ?? '';
    $subproj_id = $rqt_red->subprj_id ?? '';
    $orgn_id    = $rqt_red->org_id    ?? '';
    $deptid     = getdeptid($con, $created_by);

    /* Current group from latest history */
    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) {
        $group_id_val = 1;
    }

    $apvl_attch     = '';   // will be filled inside transaction
    $apvl_attch_path = '';  // full path, for cleanup on rollback

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {

        /* ---- 0. Attachment (inside transaction → cleanup on rollback) ---- */
        if (!empty($_FILES['apvl_attch']['name'])) {
            $bnkfile = pathinfo($_FILES['apvl_attch']['name'], PATHINFO_FILENAME);
            $bnkext  = pathinfo($_FILES['apvl_attch']['name'], PATHINFO_EXTENSION);
            $apvl_attch      = $bnkfile . '-' . time() . '.' . $bnkext;
            $apvl_attch_path = 'images/approval_attch/' . $apvl_attch;

            if (!move_uploaded_file($_FILES['apvl_attch']['tmp_name'], $apvl_attch_path)) {
                throw new Exception('Attachment upload failed');
            }
        }

        /* ---- 1. Ask workflow for destination values ---- */
        $resultdatas = getapprovaldetails(
            $con,
            $menuid,
            $stage_no,
            '',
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
        // print_r($resultdatas); exit;
        if (!is_array($resultdatas) || count($resultdatas) < 6) {
            throw new Exception('getapprovaldetails returned incomplete data');
        }

        $nstatus      = $resultdatas[0];
        $custage      = $resultdatas[1];
        $apstatus     = $resultdatas[2];
        $remark       = $resultdatas[3];
        $apprvstageno = $resultdatas[4];
        $next_group   = $resultdatas[5];   // ✅ NEXT group for getapprover()

        /* ---- 2. Update main + insert history (with CURRENT group) ---- */
        $ok = bene_approval_details(
            $con,
            $parent_id,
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
            $next_group,          // ✅ CURRENT group
            $apvl_attch
        );
        if (!$ok) throw new Exception('bene_approval_details returned 0');

        /* ---- 3. Post-update state + notifications ---- */
        $q = mysqli_query(
            $con,
            "SELECT `id`,`account_no`,`created_by`,`apvl_status`,`stage_no`,
                    `org_id`,`prj_id`,`subprj_id`
             FROM `$main_table` WHERE id = '$parent_id'"
        );
        $after   = mysqli_fetch_object($q);
        $deptid2 = getdeptid($con, $after->created_by);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        if ($after->apvl_status == 1) {
            /* Final approval */
            $notif = "Beneficiary Account-" . $after->account_no .
                " Approved By " . $emp_nm;
            saveNotice(
                $con,
                $parent_id,
                "Beneficiary",
                '',
                $url,
                '',
                $notif,
                $after->created_by,
                $sessionid,
                date('Y-m-d H:i:s')
            );
            $sts_dtls = "Final Approved";
        } else if ($after->apvl_status == 2) {
            /* Next stage/group approver — use NEXT group from workflow */
            $approver_str = getapprover(
                $con,
                $menuid,
                $after->stage_no,
                $after->apvl_status,
                $after->prj_id    ?? '',
                $after->subprj_id ?? '',
                $deptid2,
                '',
                $after->created_by,
                $details_table,
                $refidcol,
                $parent_id,
                $history_statuscol,
                $stagenocol,
                $approvercol,
                $after->org_id ?? '',
                $group_id_nm,
                $next_group            // ✅ NEXT group
            );
            $approver_ids = array_filter(array_map('trim', explode(',', (string)$approver_str)));

            $notif = "Beneficiary Account-" . $after->account_no .
                " Approved By " . $emp_nm . " — waiting for next approval";
            foreach ($approver_ids as $aid) {
                if (trim($aid) === '') continue;
                saveNotice(
                    $con,
                    $parent_id,
                    "Beneficiary",
                    '',
                    $url,
                    '',
                    $notif,
                    $aid,
                    $sessionid,
                    date('Y-m-d H:i:s')
                );
            }
            $sts_dtls = "Approved";
        } else {
            $sts_dtls = "Approved";
        }

        /* ---- 4. Activity ---- */
        $module_dtls = "master_fin/beneficiary_new/view_beneficiary_accunt.php?id=" . $parent_id;
        storeAllActivity(
            $con,
            "Master Data",
            "Finance",
            $module_dtls,
            $sts_dtls,
            $ip_address,
            $sessionid,
            "Beneficiary Addition",
            "View Beneficiary Account Details"
        );

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        /* Remove orphaned file on rollback */
        if (!empty($apvl_attch_path) && file_exists($apvl_attch_path)) {
            @unlink($apvl_attch_path);
        }
        error_log("Beneficiary approve failed: " . $e->getMessage());
        echo 2;
    }
    exit;
}

/* ==========================================================
   REJECT
   ========================================================== */
if ($action == 'reject_btn') {

    $msg          = $_POST['cancel_msg'] ?? '';
    $apval_status = $_POST['apvl_status'] ?? '';
    $parent_id    = (int)($_POST['main_id']  ?? 0);
    $stage_no     = (int)($_POST['stage_no'] ?? 0);

    $url    = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
    $menuid = getMenuById($con, $url);

    $rqt_dtls = mysqli_query(
        $con,
        "SELECT `stage_no`,`apvl_status`,`created_by`,`org_id`,`prj_id`,`subprj_id`
         FROM `$main_table` WHERE id = '$parent_id'"
    );
    $rqt_red = mysqli_fetch_object($rqt_dtls);
    if (!$rqt_red) {
        echo 2;
        exit;
    }

    $created_by = $rqt_red->created_by;
    $deptid     = getdeptid($con, $created_by);

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {

        $ok = bene_reject_details(
            $con,
            $parent_id,
            $approve,
            $main_table,
            $details_table,
            $sessionid,
            $msg,
            'Reject',
            $ip_address,
            $stage_no,
            $group_id_val
        );
        if (!$ok) throw new Exception('bene_reject_details returned 0');

        $q = mysqli_query($con, "SELECT `id`,`account_no`,`created_by` FROM `$main_table` WHERE id = '$parent_id'");
        $after = mysqli_fetch_object($q);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        $notif = "Beneficiary Account-" . $after->account_no .
            " Rejected By " . $emp_nm;
        saveNotice(
            $con,
            $parent_id,
            "Beneficiary",
            '',
            $url,
            '',
            $notif,
            $after->created_by,
            $sessionid,
            date('Y-m-d H:i:s')
        );

        $module_dtls = "master_fin/beneficiary_new/view_beneficiary_accunt.php?id=" . $parent_id;
        storeAllActivity(
            $con,
            "Master Data",
            "Finance",
            $module_dtls,
            "Rejected",
            $ip_address,
            $sessionid,
            "Beneficiary Addition",
            "View Beneficiary Account Details"
        );

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        error_log("Beneficiary reject failed: " . $e->getMessage());
        echo 2;
    }
    exit;
}

/* ==========================================================
   HOLD
   ========================================================== */
if ($action == 'hold_btn') {

    $msg          = $_POST['hold_msg'] ?? '';
    $hold_days    = (int)($_POST['hold_days'] ?? 0);
    $apval_status = $_POST['apvl_status'] ?? '';
    $parent_id    = (int)($_POST['main_id']  ?? 0);
    $stage_no     = (int)($_POST['stage_no'] ?? 0);

    $url    = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
    $menuid = getMenuById($con, $url);

    $rqt_dtls = mysqli_query(
        $con,
        "SELECT `stage_no`,`apvl_status`,`created_by` FROM `$main_table` WHERE id = '$parent_id'"
    );
    $rqt_red = mysqli_fetch_object($rqt_dtls);
    if (!$rqt_red) {
        echo 2;
        exit;
    }

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {

        $ok = bene_hold_details(
            $con,
            $parent_id,
            $approve,
            $main_table,
            $details_table,
            $sessionid,
            $msg,
            'Hold',
            $hold_days,
            $ip_address,
            $stage_no,
            $group_id_val
        );
        if (!$ok) throw new Exception('bene_hold_details returned 0');

        $q = mysqli_query($con, "SELECT `id`,`account_no`,`created_by` FROM `$main_table` WHERE id = '$parent_id'");
        $after = mysqli_fetch_object($q);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        $notif = "Beneficiary Account-" . $after->account_no .
            " put on Hold By " . $emp_nm;
        saveNotice(
            $con,
            $parent_id,
            "Beneficiary",
            '',
            $url,
            '',
            $notif,
            $after->created_by,
            $sessionid,
            date('Y-m-d H:i:s')
        );

        $module_dtls = "master_fin/beneficiary_new/view_beneficiary_accunt.php?id=" . $parent_id;
        storeAllActivity(
            $con,
            "Master Data",
            "Finance",
            $module_dtls,
            "Hold",
            $ip_address,
            $sessionid,
            "Beneficiary Addition",
            "View Beneficiary Account Details"
        );

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        error_log("Beneficiary hold failed: " . $e->getMessage());
        echo 2;
    }
    exit;
}

/* ==========================================================
   RELEASE (from hold)
   ========================================================== */
if ($action == 'release_btn') {

    $msg          = $_POST['release_msg'] ?? '';
    $apval_status = $_POST['apvl_status'] ?? '';
    $parent_id    = (int)($_POST['main_id']  ?? 0);
    $stage_no     = (int)($_POST['stage_no'] ?? 0);

    $url    = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
    $menuid = getMenuById($con, $url);

    $rqt_dtls = mysqli_query(
        $con,
        "SELECT `stage_no`,`apvl_status`,`created_by`,`org_id`,`prj_id`,`subprj_id`
         FROM `$main_table` WHERE id = '$parent_id'"
    );
    $rqt_red = mysqli_fetch_object($rqt_dtls);
    if (!$rqt_red) {
        echo 2;
        exit;
    }

    $created_by = $rqt_red->created_by;
    $deptid     = getdeptid($con, $created_by);

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {

        $ok = bene_release_details(
            $con,
            $parent_id,
            $approve,
            $main_table,
            $details_table,
            $sessionid,
            $msg,
            'Released',
            $ip_address,
            $stage_no,
            $group_id_val
        );
        if (!$ok) throw new Exception('bene_release_details returned 0');

        /* Re-fetch state */
        $q = mysqli_query(
            $con,
            "SELECT `id`,`account_no`,`created_by`,`apvl_status`,`stage_no`,
                    `org_id`,`prj_id`,`subprj_id`
             FROM `$main_table` WHERE id = '$parent_id'"
        );
        $after   = mysqli_fetch_object($q);
        $deptid2 = getdeptid($con, $after->created_by);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        /* Re-fetch current group after release insert */
        $where2       = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
        $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where2);
        if (empty($group_id_val)) $group_id_val = 1;

        /* Approvers for the current (pending) stage/group */
        $approver_str = getapprover(
            $con,
            $menuid,
            $after->stage_no,
            $after->apvl_status,
            $after->prj_id    ?? '',
            $after->subprj_id ?? '',
            $deptid2,
            '',
            $after->created_by,
            $details_table,
            $refidcol,
            $parent_id,
            $history_statuscol,
            $stagenocol,
            $approvercol,
            $after->org_id ?? '',
            $group_id_nm,
            $group_id_val
        );
        $approver_ids = array_filter(array_map('trim', explode(',', (string)$approver_str)));

        $notif = "Beneficiary Account-" . $after->account_no .
            " Released By " . $emp_nm . " — pending for approval";
        foreach ($approver_ids as $aid) {
            if (trim($aid) === '') continue;
            saveNotice(
                $con,
                $parent_id,
                "Beneficiary",
                '',
                $url,
                '',
                $notif,
                $aid,
                $sessionid,
                date('Y-m-d H:i:s')
            );
        }

        $module_dtls = "master_fin/beneficiary_new/view_beneficiary_accunt.php?id=" . $parent_id;
        storeAllActivity(
            $con,
            "Master Data",
            "Finance",
            $module_dtls,
            "Released",
            $ip_address,
            $sessionid,
            "Beneficiary Addition",
            "View Beneficiary Account Details"
        );

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        error_log("Beneficiary release failed: " . $e->getMessage());
        echo 2;
    }
    exit;
}

/* ==========================================================
   RECHECK
   ========================================================== */
if ($action == 'recheck_btn') {

    $msg          = $_POST['rechek_msg'] ?? '';
    $apval_status = $_POST['apvl_status'] ?? '';
    $parent_id    = (int)($_POST['main_id']  ?? 0);
    $stage_no     = (int)($_POST['stage_no'] ?? 0);

    $url    = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
    $menuid = getMenuById($con, $url);

    $rqt_dtls = mysqli_query(
        $con,
        "SELECT `stage_no`,`apvl_status`,`created_by` FROM `$main_table` WHERE id = '$parent_id'"
    );
    $rqt_red = mysqli_fetch_object($rqt_dtls);
    if (!$rqt_red) {
        echo 2;
        exit;
    }

    $where        = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id_val = getDbResult($con, $group_id_nm, $details_table, $where);
    if (empty($group_id_val)) $group_id_val = 1;

    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
    try {

        $ok = bene_recheck_details(
            $con,
            $parent_id,
            $approve,
            $main_table,
            $details_table,
            $sessionid,
            $msg,
            'Recheck',
            $ip_address,
            $stage_no,
            $group_id_val
        );
        if (!$ok) throw new Exception('bene_recheck_details returned 0');

        $q = mysqli_query($con, "SELECT `id`,`account_no`,`created_by` FROM `$main_table` WHERE id = '$parent_id'");
        $after = mysqli_fetch_object($q);

        $emp_nm = '';
        $empq   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
        if ($empq && $e = mysqli_fetch_object($empq)) $emp_nm = $e->fullname;

        $notif = "Beneficiary Account-" . $after->account_no .
            " Rechecked By " . $emp_nm;
        saveNotice(
            $con,
            $parent_id,
            "Beneficiary",
            '',
            $url,
            '',
            $notif,
            $after->created_by,
            $sessionid,
            date('Y-m-d H:i:s')
        );

        $module_dtls = "master_fin/beneficiary_new/view_beneficiary_accunt.php?id=" . $parent_id;
        storeAllActivity(
            $con,
            "Master Data",
            "Finance",
            $module_dtls,
            "Rechecked",
            $ip_address,
            $sessionid,
            "Beneficiary Addition",
            "View Beneficiary Account Details"
        );

        mysqli_commit($con);
        echo 1;
    } catch (Throwable $e) {
        mysqli_rollback($con);
        error_log("Beneficiary recheck failed: " . $e->getMessage());
        echo 2;
    }
    exit;
}

echo 2;

/* ==========================================================
   HELPERS
   ========================================================== */
function bene_approval_details(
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
    /* 1. Update main */
    $upd = mysqli_query($con, "
        UPDATE `$main_table`
        SET `$approve` = '$nstatus', `stage_no` = '$custage'
        WHERE `id` = '$id'
    ");
    if (!$upd) {
        error_log("bene_approval_details UPDATE failed: " . mysqli_error($con));
        return 0;
    }

    /* 1a. Final approval → primary-account rule */
    if ($nstatus == 1) {
        $bq = mysqli_query(
            $con,
            "SELECT `beneficiary_nm`, `subtype` FROM `$main_table` WHERE `id` = '$id'"
        );
        if (!$bq) {
            error_log("bene_approval_details SELECT (primary check) failed: " . mysqli_error($con));
            return 0;
        }
        if ($b = mysqli_fetch_object($bq)) {
            $same = mysqli_query($con, "
                SELECT `id` FROM `$main_table`
                WHERE `beneficiary_nm` = '$b->beneficiary_nm'
                  AND `subtype`        = '$b->subtype'
                  AND `apvl_status`    = '1'
                  AND `id`            != '$id'
            ");
            if (!$same) {
                error_log("bene_approval_details SELECT (same primary) failed: " . mysqli_error($con));
                return 0;
            }
            if (mysqli_num_rows($same) == 0) {
                $u1 = mysqli_query($con, "UPDATE `$main_table`
                                          SET `primry_ac_stus` = '1', `status` = '1'
                                          WHERE `id` = '$id'");
                if (!$u1) {
                    error_log("bene_approval_details UPDATE (primary) failed: " . mysqli_error($con));
                    return 0;
                }
            } else {
                $u2 = mysqli_query($con, "UPDATE `$main_table`
                                          SET `status` = '1'
                                          WHERE `id` = '$id'");
                if (!$u2) {
                    error_log("bene_approval_details UPDATE (status) failed: " . mysqli_error($con));
                    return 0;
                }
            }
        }
    }

    /* 2. Insert history */
    $msg_esc    = mysqli_real_escape_string($con, $msg);
    $attch_esc  = mysqli_real_escape_string($con, $apvl_attch);
    $remark_esc = mysqli_real_escape_string($con, $remark);

    $ins = mysqli_query($con, "
        INSERT INTO `$details_table`
            (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,
             `ip_address`, `created_at`, `created_time`, `created_by`,
             `remarks`, `act_status`, `updated_on`, `group_id`)
        VALUES
            ('$id', '$apprvstageno', '$sessionid', '$attch_esc', '$msg_esc',
             '$ip_address', NOW(), CURTIME(), '$sessionid',
             '$remark_esc', '$apstatus', NOW(), '$apprvgroupid')
    ");
    if (!$ins) {
        error_log("bene_approval_details INSERT failed: " . mysqli_error($con));
        return 0;
    }

    return 1;
}

/**
 * Reject — main status = 6, main stage = 0
 * History status = 6, history stage = current stage
 */
function bene_reject_details(
    $con,
    $id,
    $approve,
    $main_table,
    $details_table,
    $sessionid,
    $msg,
    $remark,
    $ip_address,
    $current_stage,
    $group_id
) {
    return bene_approval_details(
        $con,
        $id,
        $approve,
        $main_table,
        $details_table,
        6,
        0,
        $sessionid,
        $msg,
        $remark,
        $ip_address,
        6,
        $current_stage,
        $group_id
    );
}

/**
 * Hold — main status = 4, main stage unchanged
 * History status = 4, history stage = current stage
 */
function bene_hold_details(
    $con,
    $id,
    $approve,
    $main_table,
    $details_table,
    $sessionid,
    $msg,
    $remark,
    $hold_days,
    $ip_address,
    $current_stage,
    $group_id
) {
    $upd = mysqli_query($con, "
        UPDATE `$main_table`
        SET `$approve` = '4', `stage_no` = '$current_stage'
        WHERE `id` = '$id'
    ");
    if (!$upd) {
        error_log("bene_hold_details UPDATE failed: " . mysqli_error($con));
        return 0;
    }

    $msg_esc       = mysqli_real_escape_string($con, $msg);
    $remark_esc    = mysqli_real_escape_string($con, $remark);
    $hold_days     = (int) $hold_days;
    $hold_end_date = date('Y-m-d', strtotime("+$hold_days days"));

    $ins = mysqli_query($con, "
        INSERT INTO `$details_table`
            (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,
             `ip_address`, `created_at`, `created_time`, `created_by`,
             `remarks`, `act_status`, `updated_on`, `hold_days`, `hold_end_date`, `group_id`)
        VALUES
            ('$id', '$current_stage', '$sessionid', '', '$msg_esc',
             '$ip_address', NOW(), CURTIME(), '$sessionid',
             '$remark_esc', '4', NOW(), '$hold_days', '$hold_end_date', '$group_id')
    ");
    if (!$ins) {
        error_log("bene_hold_details INSERT failed: " . mysqli_error($con));
        return 0;
    }

    return 1;
}

/**
 * Release — main status = 2, main stage unchanged
 * History status = 95, history stage = current stage
 */
function bene_release_details(
    $con,
    $id,
    $approve,
    $main_table,
    $details_table,
    $sessionid,
    $msg,
    $remark,
    $ip_address,
    $current_stage,
    $group_id
) {
    return bene_approval_details(
        $con,
        $id,
        $approve,
        $main_table,
        $details_table,
        2,
        $current_stage,
        $sessionid,
        $msg,
        $remark,
        $ip_address,
        95,
        $current_stage,
        $group_id
    );
}

/**
 * Recheck — main status = 3, main stage = 0
 * History status = 3, history stage = 0
 */
function bene_recheck_details(
    $con,
    $id,
    $approve,
    $main_table,
    $details_table,
    $sessionid,
    $msg,
    $remark,
    $ip_address,
    $current_stage,
    $group_id
) {
    return bene_approval_details(
        $con,
        $id,
        $approve,
        $main_table,
        $details_table,
        3,
        0,
        $sessionid,
        $msg,
        $remark,
        $ip_address,
        3,
        0,
        $group_id
    );
}

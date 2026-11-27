<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');

date_default_timezone_set("Asia/Calcutta");

// Load the corrected helper functions (hold, release, recheck, etc.)
include_once('view_sitereport_details.php');

/*
 * ══════════════════════════════════════════════════════════════
 *  TABLE / COLUMN REFERENCE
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

$page_url  = 'maintenance/manage_complaints/sitereport/approval_sitereport.php';
$page_url1 = 'maintenance/manage_complaints/sitereport/user_sitereport.php';

$ip_address   = getUserIpAddr();
$sessionid    = $_SESSION['ERP_SESS_ID'];
$approve_date = date('Y-m-d H:i:s');

// Guard: nothing to do without an action
if (empty($_POST['action'])) {
    echo 2;
    exit;
}

$action       = $_POST['action'];
$apval_status = isset($_POST['apval_status']) ? (int)$_POST['apval_status'] : 0;
$appr_code    = ($apval_status == 1) ? "post" : "during";

// Fetch the first layout row — used to identify the Approve textarea name
$query2 = mysqli_query($con,
    "SELECT name, apprv_type, apprv_code, color
     FROM   approval_layout
     WHERE  apprv_code = '$appr_code'
     ORDER  BY name LIMIT 1"
);
$fetch1 = mysqli_fetch_array($query2);

// ═════════════════════════════════════════════════════════════════════════════
//  APPROVE
// ═════════════════════════════════════════════════════════════════════════════
if ($action == "Approve") {

    $msg           = $_POST[$fetch1['name']];
    $main_id       = $_POST['main_id'];
    $menuid        = $_POST['menuid'];
    $stage_no      = $_POST['stage_no'];
    $apval_status  = $_POST['apval_status'];
    $creator       = $_POST['creator'];
    $group_id_val  = $_POST['group_id'];
    $prj_name      = $_POST['prj_name'];      // project name string (for notifications)
    $subprj_name   = $_POST['subprj_name'];   // sub-project name string (for notifications)
    $ticket_number = $_POST['ticket_number'];
    $project_id    = $_POST['prj_id'];        // project numeric ID (for matrix lookups)
    $subproj_id    = $_POST['subprj_id'];     // sub-project numeric ID
    $approve_date  = date('Y-m-d H:i:s');
    $approve_datess = date('d-m-Y');
    $deptid        = getdeptid($con, $creator);

    // Table/column config
    $histrytable       = "main_sitereports_history";
    $history_fornid    = "sitereport_id";
    $histry_apvlid     = "approve_by";
    $histry_act_status = "status";
    $stagenocol        = "apvl_stage";
    $main_table        = "main_sitereports";
    $main_apvlstatus   = "apprv_status";
    $main_stg_col      = "apprv_stage";
    $main_approved_by  = "approved_by";
    $rate              = '';
    $orgn_id           = 0;
    $group_id_nm       = "group_id";

    // Always re-fetch group_id from the DB — don't trust POST alone
    $where_grp = "$history_fornid = '$main_id' ORDER BY id DESC LIMIT 1";
    $group_id  = getDbResult($con, $group_id_nm, $histrytable, $where_grp);

    // Get approval matrix result
    $resultdatas = getapprovaldetails(
        $con, $menuid, $stage_no, $rate, $main_id,
        $apval_status,
        $histrytable, $history_fornid, $histry_apvlid, $histry_act_status,
        $project_id, $subproj_id, $deptid, $creator,
        $orgn_id, $stagenocol, $group_id_nm, $group_id
    );

    $nstatus      = $resultdatas[0]; // new status for main table
    $custage      = $resultdatas[1]; // new stage for main table
    $apstatus     = $resultdatas[2]; // status to write in history row
    $remark       = $resultdatas[3]; // remark for history row
    $apprvstageno = $resultdatas[4]; // stage for history row
    $apprvgroupid = $resultdatas[5]; // group_id for history row

    // Update main table
    $appupd = mysqli_query($con,
        "UPDATE `main_sitereports`
         SET `apprv_status` = '$nstatus',
             `apprv_stage`  = '$custage',
             `approved_by`  = '$sessionid'
         WHERE `id` = '$main_id'"
    );

    // Build optional group_id clause
    $group_sql = ($apprvgroupid != '') ? ", `group_id`" : "";
    $group_val = ($apprvgroupid != '') ? ", '$apprvgroupid'" : "";

    // Insert history row
    $squeryl = mysqli_query($con,
        "INSERT INTO `main_sitereports_history`
             (`sitereport_id`, `approve_by`, `dtlmsg`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address` $group_sql)
         VALUES
             ('$main_id', '$sessionid', '$msg', '$approve_date', '$apstatus', '$remark', '$apprvstageno', '$ip_address' $group_val)"
    );

    if ($appupd && $squeryl) {

        if ($nstatus == 1) {
            // ── Final approval: notify the original creator ──────────────
            $notificationmsg = "Your Site Report (Ticket: $ticket_number) for Project: $prj_name,"
                             . " Sub Project: $subprj_name on $approve_datess has been Approved by "
                             . $_SESSION['ERP_SESS_FULLNAME'];

            saveNotice($con, $main_id, "Site Report", "", $page_url1, "", $notificationmsg, $creator, $sessionid, $approve_date);

        } else {
            // ── Intermediate approval: notify the next approver(s) ───────
            $status_apvl = $nstatus;
            $stage_no1   = $custage;

            $employeeid = getapprover(
                $con, $menuid, $stage_no1, $status_apvl,
                $project_id, $subproj_id, $deptid, $rate, $creator,
                $histrytable, $history_fornid, $main_id,
                $histry_act_status, $stagenocol, $histry_apvlid,
                $orgn_id, $group_id_nm, $apprvgroupid
            );

            // ── Removed-approver safety net ───────────────────────────────
            // If getapprover() returns empty (approver removed mid-flow),
            // fall back to notifying the creator so the record is not silently stuck.
            if (empty(trim($employeeid))) {
                $notificationmsg = "Site Report (Ticket: $ticket_number) for Project: $prj_name,"
                                 . " Sub Project: $subprj_name has been partially approved but"
                                 . " no next approver was found. Please reassign and continue.";
                saveNotice($con, $main_id, "Site Report", "", $page_url, "", $notificationmsg, $creator, $sessionid, $approve_date);
            } else {
                $approver_ids = explode(',', $employeeid);
                $empName      = getEmpByName($con, $creator);

                $notificationmsg = "Site Report (Ticket: $ticket_number) for Project: $prj_name,"
                                 . " Sub Project: $subprj_name raised by $empName on $approve_datess"
                                 . " is Pending for your Approval";

                foreach ($approver_ids as $approver_id) {
                    $approver_id = trim($approver_id);
                    if ($approver_id == '') continue;
                    saveNotice($con, $main_id, "Site Report", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
                }
            }
        }

        echo 1;

    } else {
        echo 2;
    }

    exit;
}


// ═════════════════════════════════════════════════════════════════════════════
//  OTHER ACTIONS: Hold, Reject, Recheck, Release
// ═════════════════════════════════════════════════════════════════════════════
$qry3 = mysqli_query($con,
    "SELECT name, apprv_type, apprv_code, color
     FROM   approval_layout
     WHERE  apprv_code = '$appr_code'
     ORDER  BY name LIMIT 10 OFFSET 1"
);

while ($fetch = mysqli_fetch_array($qry3)) {

    $actionValue = $fetch['name'];

    if ($action != $actionValue) {
        continue;
    }

    // ── Read POST ────────────────────────────────────────────────────────────
    $msg           = $_POST[$actionValue];
    $main_id       = $_POST['main_id'];
    $menuid        = $_POST['menuid'];
    $stage_no      = $_POST['stage_no'];
    $apval_status  = $_POST['apval_status'];
    $creator       = $_POST['creator'];
    $group_id_val  = $_POST['group_id'];
    $prj_name      = $_POST['prj_name'];
    $subprj_name   = $_POST['subprj_name'];
    $ticket_number = $_POST['ticket_number'];
    $hold_days     = isset($_POST['hold_days']) ? (int)$_POST['hold_days'] : 0;
    $approve_date  = date('Y-m-d H:i:s');
    $approve_datess = date('d-m-Y');

    // Table/column config
    $main_table       = "main_sitereports";
    $histrytable      = "main_sitereports_history";
    $history_fornid   = "sitereport_id";
    $main_apvlstatus  = "apprv_status";
    $main_approved_by = "approved_by";
    $group_id_nm      = "group_id";
    $stagenocol       = "apvl_stage";
    $hold_end_date    = '';
    $remarks          = $actionValue;

    // Always re-fetch group_id from DB
    $where_grp = "$history_fornid = '$main_id' ORDER BY id DESC LIMIT 1";
    $group_id  = getDbResult($con, $group_id_nm, $histrytable, $where_grp);

    // ── is_parallel flag (used by Release) ──────────────────────────────────
    $is_parallel = 0;
    $recordetails = mysqli_query($con,
        "SELECT id FROM module_approval_matrix WHERE menu_id = '$menuid' LIMIT 1"
    );
    if ($recordetails && $recordetails->num_rows > 0) {
        $getrecid         = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        $parallel_dtls = mysqli_query($con,
            "SELECT id, is_parallel
             FROM   module_approval_matrix_details
             WHERE  parent_id = '$approveparent_id'
               AND  stage_no  = '$stage_no'
             ORDER  BY stage_no ASC LIMIT 1"
        );
        if ($parallel_dtls && $parallel_dtls->num_rows > 0) {
            $get_parallel_details = mysqli_fetch_object($parallel_dtls);
            $is_parallel = (int)$get_parallel_details->is_parallel;
        }
    }

    $status = getStatusForActionValue($con, $actionValue, $stage_no);
    $sql    = 2; // default: failure

    // ── Group_id clause helpers ──────────────────────────────────────────────
    $group_sql = ($group_id != '') ? ", `group_id`" : "";
    $group_val = ($group_id != '') ? ", '$group_id'" : "";

    if ($status == 6) {
        // ── REJECT ───────────────────────────────────────────────────────────
        $updatestage_no = $stage_no;

        $upd = mysqli_query($con,
            "UPDATE `main_sitereports`
             SET `apprv_status` = '$status',
                 `apprv_stage`  = '$updatestage_no',
                 `approved_by`  = '$sessionid'
             WHERE `id` = '$main_id'"
        );

        $ins = mysqli_query($con,
            "INSERT INTO `main_sitereports_history`
                 (`sitereport_id`, `approve_by`, `dtlmsg`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address` $group_sql)
             VALUES
                 ('$main_id', '$sessionid', '$msg', '$approve_date', '$status', '$remarks', '$updatestage_no', '$ip_address' $group_val)"
        );

        $sql = ($upd && $ins) ? 1 : 2;

    } elseif ($status == 2) {
        // ── RELEASE ──────────────────────────────────────────────────────────
        $updatestage_no = $stage_no;

        $sql = release_details(
            $con, $main_id,
            $main_apvlstatus, $main_table, $histrytable,
            $status, $updatestage_no,
            $sessionid, $msg, $remarks, $ip_address,
            $is_parallel, $group_id, $main_approved_by
        );

    } elseif ($status == 3) {
        // ── RECHECK ──────────────────────────────────────────────────────────
        $updatestage_no = 0;

        $sql = recheck_details(
            $con, $main_id,
            $main_apvlstatus, $main_table, $histrytable,
            $status, $updatestage_no,
            $sessionid, $msg, $remarks, $ip_address,
            $group_id, $main_approved_by
        );

    } elseif ($status == 4) {
        // ── HOLD ─────────────────────────────────────────────────────────────
        $updatestage_no = 0;

        $sql = hold_details(
            $con, $main_id,
            $main_apvlstatus, $main_table, $histrytable,
            $status, $updatestage_no,
            $sessionid, $msg, $remarks,
            $hold_days, $hold_end_date, $ip_address,
            $group_id, $main_approved_by
        );
    }

    if ($sql == 1) {

        // ── Notification to creator ──────────────────────────────────────────
        // Set the correct redirect URL for the creator based on action taken
        $creator_url = $page_url1;
        if ($actionValue == 'Hold') {
            $creator_url = 'maintenance/manage_complaints/sitereport/user_sitereport.php?tab_list=hold_tab';
        } elseif ($actionValue == 'Recheck') {
            $creator_url = 'maintenance/manage_complaints/sitereport/user_sitereport.php?tab_list=recheck_tab';
        } elseif ($actionValue == 'Reject') {
            $creator_url = 'maintenance/manage_complaints/sitereport/user_sitereport.php?tab_list=reject_tab';
        } elseif ($actionValue == 'Release') {
            // On Release, notify the NEXT approver (the record goes back into the approval queue).
            // We also notify the creator for awareness.
            // BUG FIXED: previously only the creator was notified on Release, but the next
            // approver in the matrix also needs to know the record is live again.
            $creator_url = 'maintenance/manage_complaints/sitereport/user_sitereport.php?tab_list=pending_tab';

            // Re-fetch current state after release_details() updated the main table
            $rel_fetch = mysqli_query($con,
                "SELECT apprv_status, apprv_stage FROM `main_sitereports` WHERE id = '$main_id' LIMIT 1"
            );
            if ($rel_fetch && $rel_fetch->num_rows > 0) {
                $rel_row     = mysqli_fetch_object($rel_fetch);
                $rel_status  = $rel_row->apprv_status;
                $rel_stage   = $rel_row->apprv_stage;

                $deptid_rel  = getdeptid($con, $creator);
                $project_id  = isset($_POST['prj_id'])    ? $_POST['prj_id']    : 0;
                $subproj_id  = isset($_POST['subprj_id']) ? $_POST['subprj_id'] : 0;
                $rate        = '';
                $orgn_id     = 0;
                $group_id_nm = "group_id";
                $histry_apvlid     = "approve_by";
                $histry_act_status = "status";
                $stagenocol        = "apvl_stage";

                $next_approver_ids_str = getapprover(
                    $con, $menuid, $rel_stage, $rel_status,
                    $project_id, $subproj_id, $deptid_rel, $rate, $creator,
                    $histrytable, $history_fornid, $main_id,
                    $histry_act_status, $stagenocol, $histry_apvlid,
                    $orgn_id, $group_id_nm, $group_id
                );

                if (!empty(trim($next_approver_ids_str))) {
                    $next_approver_ids = explode(',', $next_approver_ids_str);
                    $empName = getEmpByName($con, $creator);

                    $next_msg = "Site Report (Ticket: $ticket_number) for Project: $prj_name,"
                              . " Sub Project: $subprj_name raised by $empName on $approve_datess"
                              . " has been Released from Hold and is Pending for your Approval";

                    foreach ($next_approver_ids as $nxt_id) {
                        $nxt_id = trim($nxt_id);
                        if ($nxt_id == '') continue;
                        saveNotice($con, $main_id, "Site Report", "", $page_url, "", $next_msg, $nxt_id, $sessionid, $approve_date);
                    }
                }
            }
        }

        // Notify original creator about the action taken
        $notificationmsg = "Your Site Report (Ticket: $ticket_number) for Project: $prj_name,"
                         . " Sub Project: $subprj_name on $approve_datess has been $actionValue by "
                         . $_SESSION['ERP_SESS_FULLNAME'];

        saveNotice($con, $main_id, "Site Report", "", $creator_url, "", $notificationmsg, $creator, $sessionid, $approve_date);

        echo 1;

    } else {
        echo 2;
    }

    exit;
}

// If we reach here, the action didn't match anything
echo 2;
?>
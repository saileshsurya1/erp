<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('set_status_updt.php');   // approval_details, hold/release/recheck, getUserIpAddr, getStatusForActionValue
include_once "../../erp_reports/all_activity/function.php";

/* role type (DH, VH, RA, ...) -> approver id array (uses existing getEmpIdAprv, not getapprover) */
function rentRoleApproverIds($con, $type, $project_id, $subproj_id, $dept_id, $created_by, $orgn_id, $menuid)
{
    if ($orgn_id != '') {
        $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $created_by, $orgn_id, $menuid);
    } else {
        $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $created_by);
    }
    if (!is_array($ids)) {
        $ids = explode(',', (string) $ids);
    }
    return array_values(array_filter(array_map('trim', $ids)));
}

/* employees who already approved the CURRENT stage (history table of rent) */
function rentApprovedIds($con, $parent_id, $stage_no, $statuses)
{
    $ids = array();
    $res = mysqli_query($con, "SELECT `approved_by` FROM `rent_apprvl_stgs` WHERE `rent_req_id` = '" . (int) $parent_id . "' AND `check_status` IN ($statuses) AND `stage_no` = '" . (int) $stage_no . "'");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $ids[] = trim($row['approved_by']);
        }
    }
    return $ids;
}

/* Approvers who are pending NOW. $stage_no / $status must be the values AFTER the approval (re-read from main table). */
function getNextStageApprovers($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $amount, $created_by, $parent_id, $orgn_id)
{
    if ($status != '0' && $status != '2') {
        return '';
    }
    $m = mysqli_fetch_object(mysqli_query($con, "SELECT id, financial_status, cash_range_req FROM module_approval_matrix WHERE menu_id = '" . mysqli_real_escape_string($con, $menuid) . "'"));
    if (!$m) {
        return '';
    }
    $mid = (int) $m->id;
    $amtCond = ($m->financial_status == '1' && $m->cash_range_req == '1')
        ? "AND '" . mysqli_real_escape_string($con, $amount) . "' BETWEEN min_amt AND max_amt"
        : "";

    // next stage, else final stage (stage_no = 0)
    $next = mysqli_fetch_object(mysqli_query($con, "SELECT id, emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = '$mid' $amtCond AND stage_no > '" . (int) $stage_no . "' ORDER BY stage_no ASC LIMIT 1"));
    if (!$next) {
        $next = mysqli_fetch_object(mysqli_query($con, "SELECT id, emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = '$mid' $amtCond AND stage_no = 0 LIMIT 1"));
    }
    if (!$next) {
        return '';
    }

    $sid    = (int) $next->id;
    $result = array();

    if ($next->emp_type == 'IN') {
        $res = mysqli_query($con, "SELECT emp_id FROM module_approval_employee_details WHERE parent_id = '$sid'");
        while ($res && $row = mysqli_fetch_assoc($res)) {
            $result[] = trim($row['emp_id']);
        }
        if ($next->is_parallel == '1') {
            $result = array_diff($result, rentApprovedIds($con, $parent_id, $stage_no, "'99','1','2'"));
        }

    } elseif ($next->emp_type == 'JP') {
        $res = mysqli_query($con, "SELECT abbr_type, emp_id FROM module_approval_matrix_jp_details WHERE parent_id = '$sid'");
        while ($res && $row = mysqli_fetch_assoc($res)) {
            if ($row['abbr_type'] == 'IN') {
                $result[] = trim($row['emp_id']);
            } else {
                $result = array_merge($result, rentRoleApproverIds($con, $row['abbr_type'], $project_id, $subproj_id, $dept_id, $created_by, $orgn_id, $menuid));
            }
        }
        $result = array_diff($result, rentApprovedIds($con, $parent_id, $stage_no, "'92','1','2'"));

    } elseif ($next->emp_type == 'SP') {
        $res = mysqli_query($con, "SELECT abbr_type, emp_id FROM module_approval_matrix_sp_details WHERE parent_id = '$sid'");
        while ($res && $row = mysqli_fetch_assoc($res)) {
            if ($row['abbr_type'] == 'IN') {
                $result[] = trim($row['emp_id']);
            } else {
                $result = array_merge($result, rentRoleApproverIds($con, $row['abbr_type'], $project_id, $subproj_id, $dept_id, $created_by, $orgn_id, $menuid));
            }
        }

    } else { // DH, VH, RA, PM, ...
        $result = rentRoleApproverIds($con, $next->emp_type, $project_id, $subproj_id, $dept_id, $created_by, $orgn_id, $menuid);
    }

    return implode(',', array_unique(array_filter($result)));
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$datetime  = date('Y-m-d H:i:s');
$action    = $_POST['action'] ?? '';

$apval_status = $_POST['apval_status'] ?? 0;
$appr_code    = ($apval_status == 1) ? "post" : "during";

$url    = "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending";
$menuid = getMenuById($con, $url);
if (empty($menuid)) {
    $menuid = getMenuById($con, "basic/" . $url);
}

$qry2   = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 1");
$fetch1 = mysqli_fetch_array($qry2);

/* ---------------- APPROVE ---------------- */
if ($action == 'Approve') {

    $msg        = $_POST[$fetch1['name']];
    $parent_id  = (int) $_POST['parent_id'];
    $stage_no   = $_POST['stage_no'];
    $rate       = $_POST['rent_amt'];
    $ip_address = getUserIpAddr();

    $main_table    = "rent_approval";
    $details_table = "rent_apprvl_stgs";
    $approve       = "check_status";
    $refidcol      = "rent_req_id";
    $approvercol   = "approved_by";
    $stageNoCol    = "stage_no";

    $rqt_dtls   = mysqli_query($con, "SELECT `check_status`,`req_no_rt_by`,`rate`,`req_no_rt`,`stage_no`,`prj_id`,`sub_prj_id`,`orgnist` FROM `rent_approval` WHERE `id` ='" . $parent_id . "'");
    $rqt_red    = mysqli_fetch_object($rqt_dtls);
    $created_by = $rqt_red->req_no_rt_by;
    $amount     = $rqt_red->rate;
    $rent_no    = $rqt_red->req_no_rt;
    $project_id = $rqt_red->prj_id;
    $subproj_id = $rqt_red->sub_prj_id;
    $orgn_id    = $rqt_red->orgnist;
    $deptid     = getdeptid($con, $created_by);

    $group_id_nm = "group_id";
    $where       = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id    = getDbResult($con, $group_id_nm, $details_table, $where);

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $rate, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve, $project_id, $subproj_id, $deptid, $created_by, $orgn_id, $stageNoCol, $group_id_nm, $group_id);

    $nstatus      = $resultdatas[0];
    $custage      = $resultdatas[1];
    $apstatus     = $resultdatas[2];
    $remark       = $resultdatas[3];
    $apprvstageno = $resultdatas[4];
    $apprvgroupid = $resultdatas[5];

    $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $apprvgroupid);

    if ($sql == 1) {
        $emp_dtls    = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . (int) $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm  = $emp_created->fullname;

        // approval PARE main table ra nua stage / status
        $now = mysqli_fetch_object(mysqli_query($con, "SELECT `check_status`, `stage_no` FROM `rent_approval` WHERE `id` = '" . $parent_id . "'"));

        $emp_id_dtls = '';
        if ($now && $now->check_status != '1') {
            $emp_id_dtls = getNextStageApprovers($con, $menuid, $now->stage_no, $now->check_status, $project_id, $subproj_id, $deptid, $amount, $created_by, $parent_id, $orgn_id);
        }

        error_log("RENT NOTIF parent=$parent_id new_stage=" . ($now->stage_no ?? '') . " new_status=" . ($now->check_status ?? '') . " approvers=[$emp_id_dtls]");

        $notificationmsg = "Rent No: " . $rent_no . "  Approved By:  " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it.";
        if ($emp_id_dtls != '') {
            saveNotice($con, $parent_id, "RENT", '0', $url, $amount, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);
        }

        $module_dtls = 'rent/rent_approval/approve_rent_apprvl.php?rent_type=pending&id=' . $parent_id;
        storeAllActivity($con, "Rent", "Rent Approval", $module_dtls, "Approved", $_SERVER['REMOTE_ADDR'], $sessionid, "", " ");
        echo 1;
    } else {
        echo 2;
    }
}

/* ------- REJECT / RELEASE / RECHECK / HOLD (unchanged) ------- */
$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];

    if ($action == $actionValue) {

        $msg        = $_POST[$actionValue];
        $parent_id  = (int) $_POST['parent_id'];
        $stage_no   = $_POST['stage_no'];
        $remark     = $actionValue;
        $hold_days  = $_POST['hold_days'] ?? 0;
        $hold_end_date = '';
        $rate       = $_POST['rent_amt'];
        $group_id   = $_POST['group_id'] ?? '';
        $ip_address = getUserIpAddr();
        $status     = getStatusForActionValue($con, $actionValue, $stage_no);

        $main_table    = "rent_approval";
        $details_table = "rent_apprvl_stgs";
        $approve       = "check_status";

        $cashstatus   = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid     = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        if ($cashstatus == '0') {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        } else {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$rate' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        }
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage ?? '';

        $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $get_parallel_details = mysqli_fetch_object($parallel_dtls);
        $is_parallel = $get_parallel_details->is_parallel ?? 0;

        $sql = 0;
        if ($status == 6) {          // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $status, $updatestage_no, $group_id);
        } elseif ($status == 2) {    // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id);
        } elseif ($status == 3) {    // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id);
        } elseif ($status == 4) {    // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id);
        }

        if ($sql == 1) {
            $rqt_dtls   = mysqli_query($con, "SELECT `req_no_rt_by`,`rate`,`req_no_rt` FROM `rent_approval` WHERE `id` ='" . $parent_id . "'");
            $rqt_red    = mysqli_fetch_object($rqt_dtls);
            $amount     = $rqt_red->rate;
            $created_by = $rqt_red->req_no_rt_by;
            $rent_no    = $rqt_red->req_no_rt;

            $emp_dtls    = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . (int) $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm  = $emp_created->fullname;

            $notificationmsg = "Rent No: " . $rent_no . " " . $actionValue . " By Approver: " . $created_nm . " In " . $stage_name . " Stage";
            saveNotice($con, $parent_id, "RENT", '0', $url, $amount, $notificationmsg, $created_by, $sessionid, $datetime);

            $module_dtls = 'rent/rent_approval/approve_rent_apprvl.php?rent_type=pending&id=' . $parent_id;
            storeAllActivity($con, "Rent", "Rent Approval", $module_dtls, $msg, $_SERVER['REMOTE_ADDR'], $sessionid, "", " ");
            echo 1;
        } else {
            echo 2;
        }
    }
}
?>
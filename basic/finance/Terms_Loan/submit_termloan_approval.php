<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('function.php');           
$sessionid = $_SESSION['ERP_SESS_ID'];
class TlStop extends Exception
{
}
function tl_reply($code, $reason = '')
{
    echo ($reason !== '') ? ($code . '|' . $reason) : $code;
    exit;
}

$datetime = date('Y-m-d H:i:s');
$action   = strtolower(trim($_POST['action'] ?? ''));
if (!in_array($action, ['approve', 'recheck', 'hold', 'reject', 'release'], true)) {
    tl_reply(2, 'Invalid request.');
}

/* ---------- only these come from the browser ---------- */
$msg          = mysqli_real_escape_string($con, trim($_POST['message'] ?? ''));
$parent_id    = (int) ($_POST['parent_id'] ?? 0);
$apval_status = mysqli_real_escape_string($con, $_POST['status'] ?? '');
$stage_no     = (int) ($_POST['stage'] ?? 0);
$hold_days    = (int) ($_POST['hold_days'] ?? 0);
if ($msg === '' || $parent_id <= 0) {
    tl_reply(2, 'Please enter a message.');
}
if ($action === 'hold' && ($hold_days < 1 || $hold_days > 365)) {
    tl_reply(2, 'Hold days must be between 1 and 365.');
}

/* ---------- tables / columns ---------- */
$main_table     = "fin_loan_master";
$details_table  = "fin_loan_history";
$approve        = "approvalstatus"; //maintable 
$approve_status = "status";   //history table
$refidcol       = "parent_id";      // parent id column name in the history table
$approvercol    = "approved_by";    // approved-by column name in the history table
$stage_no_name  = "stage_no";       // stage column name in the history table
$group_id_name  = 'group_id';
$menurl         = "finance/Terms_Loan/pending_term_loan.php";   // same url the view page uses for getMenuById()

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$txStarted = false;

try {
    mysqli_begin_transaction($con);
    $txStarted = true;

    /* ---------- loan row (locked) - org / project / creator / amount come from here ---------- */
    $rs   = mysqli_query($con, "SELECT id, reffno, orgid, prj_id, subprj_id, loan_accntno, loanamnt, userid, approvalstatus, stage_no
                                FROM `$main_table` WHERE id='$parent_id' LIMIT 1 FOR UPDATE");
    $loan = $rs ? mysqli_fetch_assoc($rs) : null;
    if (!$loan) {
        throw new TlStop('Loan not found.');
    }
    // somebody else already acted on this request
    if ((string) $loan['approvalstatus'] !== (string) $apval_status || (int) $loan['stage_no'] !== $stage_no) {
        throw new TlStop('Already actioned.', 3);
    }
    if ($action === 'release' && (string) $loan['approvalstatus'] !== '4') {
        throw new TlStop('Only a request on Hold can be released.');
    }
    if ($action !== 'release' && !in_array((string) $loan['approvalstatus'], ['0', '2'], true)) {
        throw new TlStop('This request is not pending for approval.');
    }

    $created_by = (int) $loan['userid'];
    $org_id     = (int) $loan['orgid'];
    $prj_id     = (int) $loan['prj_id'];
    $subprj_id  = (int) $loan['subprj_id'];
    $req_amt    = $loan['loanamnt'];
    $request_amount = $req_amt;
    $req_no     = $loan['loan_accntno'];
    $menuid     = getMenuById($con, $menurl);
    $dept_id    = getdeptid($con, $created_by);
    $ip_address = getUserIpAddr();

    $where   = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $groupid = getDbResult($con, $group_id_name, $details_table, $where);
    if (empty($groupid)) {
        $groupid = 1;
    }


    // $apprList = checkbutton($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $req_amt,
    //     $details_table, $refidcol, $parent_id, $approvercol, $approve_status, $created_by, $stage_no_name, $org_id, $group_id_name, $groupid);
    
    // if (!in_array((string) $sessionid, array_map('trim', explode(',', (string) $apprList)), true)) {
    //     throw new TlStop('You are not an approver for this request.');
    // }

    $emp_dtls    = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . (int) $sessionid);
    $emp_created = mysqli_fetch_object($emp_dtls);
    $created_nm  = $emp_created->fullname;
    $loan_txt    = "Term Loan A/C No: " . $req_no . " of Rs." . $loan['loanamnt'];
    $notices     = [];
    $sql         = false;

    if ($action === 'approve') {
        /* ================= APPROVE (same as submit_ledger_linking.php) ================= */
        $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $req_amt, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve, $prj_id, $subprj_id, $dept_id, $created_by, $org_id, $stage_no_name, $group_id_name, $groupid);

        $nstatus      = $resultdatas[0]; // status for main table
        $custage      = $resultdatas[1]; // stage no for main table
        $apstatus     = $resultdatas[2]; // status for history table
        $remark       = $resultdatas[3]; // remark for history table
        $apprvstageno = $resultdatas[4]; // stage no for history table
        $apprvgroupid = $resultdatas[5]; // group id for history table

        if ($nstatus == '1') {
            $url             = "finance/Terms_Loan/manage_allloan.php";
            $notificationmsg = $loan_txt . " has been approved successfully.";
            $emp_id_dtls     = $created_by;
        } else {
            $url             = $menurl;
            $notificationmsg = $loan_txt . "  Approved By:  " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it.";
            $table           = $details_table;
            $fieldname       = $refidcol;
            $refid           = $parent_id;
            $statuscol       = $approve_status;
            $stage_nm        = $stage_no_name;
            $getfield_id     = $approvercol;
            $emp_id_dtls     = getapprover($con, $menuid, $custage, $nstatus, $prj_id, $subprj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
        }
        $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $apprvgroupid);
        $notices[] = [$emp_id_dtls, $url, $notificationmsg];
    } else {
        /* ================= RECHECK / HOLD / REJECT / RELEASE ================= */
        $cashstatus       = Checkcashstatus($con, $menuid);
        $recordetails     = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid         = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        $remark        = ucfirst($action);
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $status        = getStatusForActionValue($con, $remark);
        $apprvgroupid  = $groupid;

        // next stage (only needed for the is_parallel flag of Release)
        $parallel_dtls        = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $get_parallel_details = mysqli_fetch_object($parallel_dtls);
        $is_parallel          = $get_parallel_details ? $get_parallel_details->is_parallel : 0;

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $status, $updatestage_no, $apprvgroupid);
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
        } elseif ($status == 4) { // Hold
            $updatestage_no = $stage_no;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address);
        }
        $url             = "finance/Terms_Loan/manage_allloan.php";
        $notificationmsg = $loan_txt . " " . $remark . " By Approver: " . $created_nm;
        $notices[]       = [$created_by, $url, $notificationmsg];
    }

    if (!$sql) {
        throw new Exception('Approval helper returned failure.');
    }
    if (!mysqli_commit($con)) {
        throw new Exception('Commit failed: ' . mysqli_error($con));
    }
    $txStarted = false;
} catch (TlStop $e) {
    if ($txStarted) {
        @mysqli_rollback($con);
    }
    tl_reply($e->getCode() === 3 ? 3 : 2, $e->getCode() === 3 ? '' : $e->getMessage());
} catch (Throwable $e) {
    if ($txStarted) {
        @mysqli_rollback($con);
    }
    error_log('Term loan approval failed: ' . $e->getMessage());
    tl_reply(2, 'Server error. Please try again.');
}

/* ---------- notifications after the commit ---------- */
try {
    foreach ($notices as $n) {
        if (!empty($n[0])) {
            saveNotice($con, $parent_id, "Term Loan processing", $loan['reffno'], $n[1], '', $n[2], $n[0], $sessionid, $datetime);
        }
    }
} catch (Throwable $e) {
    error_log('Term loan approval notice failed: ' . $e->getMessage());
}
mysqli_report(MYSQLI_REPORT_OFF);
tl_reply(1);

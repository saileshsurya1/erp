<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");
include_once('sbmt_optr_dtls.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$datetime = date('Y-m-d H:i:s');
$action = !empty($_POST['action']) ? trim($_POST['action']) : '';

if ($action === '') {
    echo 2;
    exit;
}

$url = "finance/Pending_apvl_payReq/Operator_payRequest.php";
$parent_id = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;
$menuid = !empty($_POST['menu_id']) ? intval($_POST['menu_id']) : getMenuById($con, $url);
$ip_address = getUserIpAddr();

$main_table = "fin_all_pay_request";
$details_table = "fin_payreq_aprvl_msg";
$approve = "payreq_status";
$refidcol = "payreqid";
$approvercol = "stat_msg_by";
$stage_no_name = "reqaprvstg";
$group_id_name = "group_id";

// Fetch authoritative request data from DB
$rqt_dtls = mysqli_query($con, "SELECT `id`, `current_aprvl_stage`, `payreq_status`, `payreq_by_id`, `payreq_amt`, `project_id`, `sub_prj`, `organisation_id`, `pr_num` FROM `fin_all_pay_request` WHERE `pay_request_id` = '$parent_id' LIMIT 1");
if (!$rqt_dtls || mysqli_num_rows($rqt_dtls) === 0) {
    echo 2;
    exit;
}
$rqt_red = mysqli_fetch_object($rqt_dtls);

$all_pay_req_id = $rqt_red->id;
$stage_no = isset($_POST['stage_no']) && $_POST['stage_no'] !== '' ? $_POST['stage_no'] : $rqt_red->current_aprvl_stage;
$apval_status = isset($_POST['apval_status']) && $_POST['apval_status'] !== '' ? $_POST['apval_status'] : $rqt_red->payreq_status;
$created_by = $rqt_red->payreq_by_id;
$request_amount = $rqt_red->payreq_amt;
$project_id = !empty($rqt_red->project_id) ? $rqt_red->project_id : ($_POST['project_id'] ?? '');
$subproj_id = !empty($rqt_red->sub_prj) ? $rqt_red->sub_prj : ($_POST['subproj_id'] ?? '');
$orgn_id = !empty($rqt_red->organisation_id) ? $rqt_red->organisation_id : ($_POST['orgn_id'] ?? '');
$optr_no = $rqt_red->pr_num;
$dept_id = getdeptid($con, $created_by);

$where = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
$group_id = getDbResult($con, $group_id_name, $details_table, $where);
if (empty($group_id) && !empty($_POST['group_id'])) {
    $group_id = intval($_POST['group_id']);
}
$group_id = !empty($group_id) ? $group_id : 1;

$emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = '" . intval($sessionid) . "'");
$emp_created = $emp_dtls ? mysqli_fetch_object($emp_dtls) : null;
$created_nm = $emp_created ? $emp_created->fullname : ($_SESSION['ERP_SESS_FULLNAME'] ?? '');

$msg = isset($_POST[$action]) ? $_POST[$action] : (isset($_POST['msg']) ? $_POST['msg'] : '');

if (strcasecmp($action, 'Approve') === 0) {
    $resultdatas = getapprovaldetails(
        $con,
        $menuid,
        $stage_no,
        $request_amount,
        $parent_id,
        $apval_status,
        $details_table,
        $refidcol,
        $approvercol,
        $approve,
        $project_id,
        $subproj_id,
        $dept_id,
        $created_by,
        $orgn_id,
        $stage_no_name,
        $group_id_name,
        $group_id
    );

    if (!is_array($resultdatas) || count($resultdatas) < 6) {
        echo 2;
        exit;
    }

    $nstatus      = $resultdatas[0]; // status for main table
    $custage      = $resultdatas[1]; // stage no for main table
    $apstatus     = $resultdatas[2]; // status for history table
    $remark       = $resultdatas[3]; // remark for history table
    $apprvstageno = $resultdatas[4]; // stage no for history table
    $apprvgroupid = !empty($resultdatas[5]) ? $resultdatas[5] : $group_id; // group id for history table

    $sql = approval_details(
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
        $all_pay_req_id,
        $apprvgroupid,
        $apstatus,
        $apprvstageno
    );

    if ($sql == 1) {
        if ($nstatus == '1') {
            $notificationmsg = "Operator No: " . $optr_no . " Final Approved by approver : " . $created_nm;
            $notify_emp = $created_by;
        } else {
            $notify_emp = getapprover(
                $con,
                $menuid,
                $apprvstageno,
                $nstatus,
                $project_id,
                $subproj_id,
                $dept_id,
                $request_amount,
                $created_by,
                $details_table,
                $refidcol,
                $parent_id,
                $approve,
                $stage_no_name,
                $approvercol,
                $orgn_id,
                $group_id_name,
                $apprvgroupid
            );
            $notificationmsg = "Operator No: " . $optr_no . " approved by approver : " . $created_nm . " Now Waiting For Approval Your Side";
        }
        saveNotice($con, $parent_id, "Operator", '0', 'finance/payment/mngpayrequest.php', $request_amount, $notificationmsg, $notify_emp, $sessionid, $datetime);
        echo 1;
    } else {
        echo 2;
    }
    exit;
}

$actionStatus = getStatusForActionValue($con, $action);
if ($actionStatus == 0) {
    echo 2;
    exit;
}

$remark = $action;
$hold_days = isset($_POST['hold_days']) ? intval($_POST['hold_days']) : 0;
$hold_end_date = ($hold_days > 0) ? date('Y-m-d', strtotime("+" . $hold_days . " days")) : '0000-00-00';
$sql = 2;

if ($actionStatus == 6) { // Reject
    $updatestage_no = $stage_no;
    $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $actionStatus, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $all_pay_req_id, $group_id);
} elseif ($actionStatus == 2) { // Release
    $updatestage_no = $stage_no;
    $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $actionStatus, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $all_pay_req_id, $group_id);
} elseif ($actionStatus == 3) { // Recheck
    $updatestage_no = $stage_no;
    $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $actionStatus, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $all_pay_req_id, $group_id);
} elseif ($actionStatus == 4) { // Hold
    $updatestage_no = $stage_no;
    $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $actionStatus, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $all_pay_req_id, $group_id);
}

if ($sql == 1) {
    if ($actionStatus == 2) { // Release: notify active approvers + creator
        $rel_status = ($stage_no == 0) ? 0 : 2;
        $emp_id_dtls = getapprover(
            $con,
            $menuid,
            $stage_no,
            $rel_status,
            $project_id,
            $subproj_id,
            $dept_id,
            $request_amount,
            $created_by,
            $details_table,
            $refidcol,
            $parent_id,
            $approve,
            $stage_no_name,
            $approvercol,
            $orgn_id,
            $group_id_name,
            $group_id
        );
        $notificationmsg = "Operator No: " . $optr_no . " Released by approver: " . $created_nm;
        saveNotice($con, $parent_id, "Operator", '0', 'finance/payment/mngpayrequest.php', $request_amount, $notificationmsg, !empty($emp_id_dtls) ? $emp_id_dtls : $created_by, $sessionid, $datetime);
    } else {
        $notificationmsg = "Operator No: " . $optr_no . " " . $action . " by approver: " . $created_nm;
        saveNotice($con, $parent_id, "Operator", '0', 'finance/payment/mngpayrequest.php', $request_amount, $notificationmsg, $created_by, $sessionid, $datetime);
    }
    echo 1;
} else {
    echo 2;
}
?>

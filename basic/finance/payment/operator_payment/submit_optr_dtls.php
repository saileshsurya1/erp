<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('sbmt_optr_dtls.php');
?>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
date_default_timezone_set('Asia/Kolkata');
$datetime = date('Y-m-d H:i:s');
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
$appr_code = "";
if ($apval_status == 1) {
    $appr_code = "post";
} else {
    $appr_code = "during";
}

$qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");

$fetch1 = mysqli_fetch_array($qry2);

if ($action == 'Approve') {

    $msg = $_POST[$fetch1['name']];
    $menuid = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by = $_POST['created_by'];
    $parent_id = $_POST['parent_id'];
    $all_pay_req_id = $_POST['all_pay_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $ip_address = getUserIpAddr();






    
    $approveparent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark = getdynamicRemarks($con, $approveparent_id, $approve_stage_no);
    }

    if ($approve_stage_no == 0) {
        $status = 1;
        $updatestage_no = 11;
    } else {
        $status = 2;
        $updatestage_no = $approve_stage_no;
    }
    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";

    $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $all_pay_req_id);

    if ($sql) {
        $url = "finance/Pending_apvl_payReq/Operator_payRequest.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT `payreq_status`,`payreq_by_id`,`payreq_amt`,`pr_num` FROM `fin_all_pay_request` WHERE `pay_request_id` ='" . $parent_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->payreq_status;
        $created_by = $rqt_red->payreq_by_id;
        $amount = $rqt_red->payreq_amt;
        $optr_no = $rqt_red->pr_num;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $last_id = $parent_id;
        $project_id = '';
        $subproj_id = '';
        $emp_id_dtls = getapprover($con, $menuid, $updatestage_no, $status, $project_id, $subproj_id, $deptid, $amount, $created_by);
        $notificationmsg = "Operator No: " . $optr_no . "  approved by approver :  " . $created_nm . "Now Waiting For Approval Your Side"; //notification msg
        saveNotice($con, $last_id, "Operator", '0', 'finance/payment/mngpayrequest.php', $amount, $notificationmsg, $emp_id_dtls, $_SESSION['ERP_SESS_ID'], $datetime);
        echo 1;
    } else {
        echo 2;
    }
}

$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];

    if ($action == $actionValue) {

        $msg = $_POST[$actionValue];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $all_pay_req_id = $_POST['all_pay_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        $remark = $actionValue;
        $hold_days = $_POST['hold_days'];
        $ip_address = getUserIpAddr();
        $status = getStatusForActionValue($con, $actionValue);
        $main_table = "fin_all_pay_request";
        $details_table = "fin_payreq_aprvl_msg";
        $approve = "payreq_status";

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $all_pay_req_id);
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $all_pay_req_id);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $all_pay_req_id);
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $all_pay_req_id);
        }

        if ($sql == 1) {
            $url = "finance/Pending_apvl_payReq/Operator_payRequest.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con, "SELECT `payreq_status`,`payreq_by_id`,`payreq_amt`,`pr_num` FROM `fin_all_pay_request` WHERE `pay_request_id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->payreq_status;
            $created_by = $rqt_red->payreq_by_id;
            $amount = $rqt_red->payreq_amt;
            $optr_no = $rqt_red->pr_num;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $project_id = '';
            $subproj_id = '';
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $amount, $created_by);
            $notificationmsg = "Operator No: " . $optr_no . " " . $actionValue . " by approver: " . $created_nm . ""; //notification msg

            saveNotice($con, $parent_id, "Operator", '0', 'finance/payment/mngpayrequest.php', $amount, $notificationmsg, $created_by, $_SESSION['ERP_SESS_ID'], $datetime);
            echo 1;
        } else {
            echo 2;
        }
    }
}
?>

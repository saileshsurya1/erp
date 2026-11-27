<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once "../../erp_reports/all_activity/function.php";
date_default_timezone_set("Asia/Calcutta");
include_once('status_submit.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>

<?php
// used for all activity report
$module = "Master Data";
$sub_module = "Finance";
$sub_sub_module = "Manage Opening Balance";
$sub_sub_module2 = "Opening Balance Details";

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
    $msg = mysqli_real_escape_string($con, $_POST[$fetch1['name']]);
    $menuid = mysqli_real_escape_string($con, $_POST['menu_id']);
    $apval_status = mysqli_real_escape_string($con, $_POST['apval_status']);
    $created_by = mysqli_real_escape_string($con, $_POST['created_by']);
    $parent_id = mysqli_real_escape_string($con, $_POST['parent_id']);
    $dept_id = getdeptid($con, $created_by);
    $stage_no = mysqli_real_escape_string($con, $_POST['stage_no']);
    $openbal = mysqli_real_escape_string($con, $_POST['open_bal']);
    $orgn_id = mysqli_real_escape_string($con, $_POST['orgn_id']);
    $project_id = mysqli_real_escape_string($con, $_POST['project_id']);
    $subproj_id = mysqli_real_escape_string($con, $_POST['subproj_id']);
    $req_no = mysqli_real_escape_string($con, $_POST['req_no']);
    $url = mysqli_real_escape_string($con, $_POST['url']);
    $created_at = date('Y-m-d H:i:s');
    $ip_address = getUserIpAddr();


    $main_table = "fin_opening_balance";
    $details_table = "fin_opening_balance_history";
    $approve = "status";
    $refidcol = "parent_id"; // parent id coulmn name in approval details table
    $approvercol = "approved_by"; // approved by column name in approval details table
    $aprv_stge = "aprv_position";
    $approve_status = "apv_status";
    $stage_no_name  = "stage_no"; // history table stage column name

    $group_id_nm = "group_id";
    $where = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $details_table, $where);
    // echo $menuid."    ".$stage_no."    ".$openbal."    ".$parent_id."    ".$apval_status."    ".$details_table."    ".$refidcol."    ".$approvercol."    ".$approve."    ".$project_id."    ".$subproj_id."    ".$dept_id."    ".$created_by."    ".$orgn_id."    ".$group_id_nm."    ".$group_id;exit;

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $openbal, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve, $project_id, $subproj_id, $dept_id, $created_by, $orgn_id, $stage_no_name, $group_id_nm, $group_id);
    // print_r($resultdatas);exit;
    $nstatus = $resultdatas[0]; //status  for main table 
    $custage = $resultdatas[1]; // stage no for main table 
    $apstatus = $resultdatas[2]; //status for history table
    $remark = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table
    $apprvgroupid = $resultdatas[5]; //group id for history table

    if ($nstatus == 1) {
        $active_status = 1;
        // For All Activity Report
        $sts_dtls = "Final Approval"; // put action status details
        $module_dtls = "master_fin/manage_opening_balance/view_mngopenbal.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    } else {
        $active_status = 0;
        // For All Activity Report
        $sts_dtls = "Approved"; // put action status details
        $module_dtls = "master_fin/manage_opening_balance/view_mngopenbal.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    }

    $sql = approval_details($con, $parent_id, $approve_status, $main_table, $details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $apprvgroupid, $active_status);

    if ($sql) {
        $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $last_id = $parent_id;
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $openbal, $created_by);
        $notificationmsg = "Opening Balance No: " . $req_no . "  Approved By:  " . $created_nm . "Now Pending For Approval In Your Side, Kindly Check it."; //notification msg

        saveNotice($con, $last_id, "Opening Balance", '0', $url, $openbal, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);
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
        $msg = mysqli_real_escape_string($con, $_POST[$actionValue]);
        $menuid = mysqli_real_escape_string($con, $_POST['menu_id']);
        $apval_status = mysqli_real_escape_string($con, $_POST['apval_status']);
        $created_by = mysqli_real_escape_string($con, $_POST['created_by']);
        $parent_id = mysqli_real_escape_string($con, $_POST['parent_id']);
        $project_id = mysqli_real_escape_string($con, $_POST['project_id']);
        $subproj_id = mysqli_real_escape_string($con, $_POST['subproj_id']);
        $url = mysqli_real_escape_string($con, $_POST['url']);
        $req_no = mysqli_real_escape_string($con, $_POST['req_no']);
        $dept_id = getdeptid($con, $created_by);
        $stage_no = mysqli_real_escape_string($con, $_POST['stage_no']);
        $created_at = date('Y-m-d H:i:s');

        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        $remark = $actionValue;
        $hold_days = mysqli_real_escape_string($con, $_POST['hold_days']);
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $openbal = mysqli_real_escape_string($con, $_POST['open_bal']);
        $group_id = mysqli_real_escape_string($con, $_POST['group_id']);
        $ip_address = getUserIpAddr();
        $status = getStatusForActionValue($con, $actionValue, $stage_no);
        $main_table = "fin_opening_balance";
        $details_table = "fin_opening_balance_history";
        $approve = "apv_status";

        // $cashstatus = Checkcashstatus($con, $menuid);
        // $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        // $getrecid = mysqli_fetch_object($recordetails);
        // $approveparent_id = $getrecid->id;
        if ($cashstatus == '0') {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage;
        } else {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$rate' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage;
        }

        $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $get_parallel_details = mysqli_fetch_object($parallel_dtls);
        $is_parallel = $get_parallel_details->is_parallel;

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $status, $updatestage_no, $group_id);

            $sts_dtls = "Rejected"; // put action status details
            $module_dtls = "master_fin/manage_opening_balance/view_mngopenbal.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id);

            $sts_dtls = "Released"; // put action status details            
            $module_dtls = "master_fin/manage_opening_balance/view_mngopenbal.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id);

            $sts_dtls = "Rechecked"; // put action status details
            $module_dtls = "master_fin/manage_opening_balance/view_mngopenbal.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } elseif ($status == 4) { // Hold
            $updatestage_no = $stage_no;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id);

            $sts_dtls = "Hold"; // put action status details
            $module_dtls = "master_fin/manage_opening_balance/view_mngopenbal.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        }

        if ($sql == 1) {
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $openbal, $created_by);
            $notificationmsg = "Opening Balance No: " . $req_no . " " . $actionValue . " By Approver: " . $created_nm . " In " . $stage_name . " Stage";
            saveNotice($con, $parent_id, "Opening Balance", '0', $url, $openbal, $notificationmsg, $created_by, $sessionid, $datetime);
            echo 1;
        } else {
            echo 2;
        }
    }
}
?>

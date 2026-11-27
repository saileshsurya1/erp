<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
$datetime = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
if (ucfirst($action) == 'Approve') {
    $msg          = mysqli_real_escape_string($con, $_POST['message']);
    $menuid       = mysqli_real_escape_string($con, $_POST['menu_id']);
    $apval_status = mysqli_real_escape_string($con, $_POST['status']);
    $created_by   = mysqli_real_escape_string($con, $_POST['created_by']);
    $parent_id    = mysqli_real_escape_string($con, $_POST['parent_id']);
    $org_id       = mysqli_real_escape_string($con, $_POST['org_id']);
    $prj_id       = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_id    = mysqli_real_escape_string($con, $_POST['subprj_id']);
    $dept_id      = getdeptid($con, $created_by);
    $stage_no     = mysqli_real_escape_string($con, $_POST['stage']);
    $req_amt      = '';
    $req_no       = mysqli_real_escape_string($con, $_POST['req_no']);
    $created_at   = date('Y-m-d H:i:s');
    $ip_address   = getUserIpAddr();

    $main_table    = "fin_ledger_linking";
    $details_table = "fin_ledger_linking_history";
    $approve       = "status";
    $refidcol      = "parent_id"; // parent id coulmn name in approval details table
    $approvercol   = "approve_by"; // approved by column name in approval details table
    $approve_status = "status";
    $stage_no_name  = "stage";
    $group_id_name  = 'group_id';
    $where          = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, $group_id_name, $details_table, $where);

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $req_amt, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve, $prj_id, $subprj_id, $dept_id, $created_by, $org_id, $stage_no_name, $group_id_name, $groupid);

    $nstatus      = $resultdatas[0]; //status  for main table 
    $custage      = $resultdatas[1]; // stage no for main table 
    $apstatus     = $resultdatas[2]; //status for history table
    $remark       = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table
    $apprvgroupid = $resultdatas[5]; //group id for history table

    $emp_dtls     = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
    $emp_created  = mysqli_fetch_object($emp_dtls);
    $created_nm   = $emp_created->fullname;
    $last_id      = $parent_id;

    if ($nstatus == '1') {
        $url             = "finance/Ledger_Linking/my_ledger_linking.php";
        $notificationmsg = "Ledger Linking Request No: " . $req_no . " has been approved successfully.";
        $emp_id_dtls     = $created_by;
    } else {
        $url             = "finance/Ledger_Linking/ledger_linking_approval.php";
        $notificationmsg = "Ledger Linking Request No: " . $req_no . "  Approved By:  " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it."; //notification msg
        $table           = $details_table;
        $fieldname       = $refidcol;
        $refid           = $parent_id;
        $statuscol       = $approve_status;
        $stage_nm        = $stage_no_name;
        $getfield_id     = $approvercol;
        $org_id          = $org_id;
        $emp_id_dtls     = getapprover($con, $menuid, $custage, $nstatus, $prj_id, $subprj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
    }
    $sql = approval_details($con, $parent_id, $approve_status, $main_table, $details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $apprvgroupid);
    if ($sql) {
        saveNotice($con, $last_id, "Ledger Linking", '0', $url, $req_amt, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);
        echo 1;
    } else {
        echo 2;
    }
} else {
    $msg          = mysqli_real_escape_string($con, $_POST['message']);
    $menuid       = mysqli_real_escape_string($con, $_POST['menu_id']);
    $apval_status = mysqli_real_escape_string($con, $_POST['status']);
    $created_by   = mysqli_real_escape_string($con, $_POST['created_by']);
    $parent_id    = mysqli_real_escape_string($con, $_POST['parent_id']);
    $req_no       = mysqli_real_escape_string($con, $_POST['req_no']);
    $org_id       = mysqli_real_escape_string($con, $_POST['org_id']);
    $prj_id       = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_id    = mysqli_real_escape_string($con, $_POST['subprj_id']);
    $dept_id      = getdeptid($con, $created_by);
    $stage_no     = mysqli_real_escape_string($con, $_POST['stage']);
    $created_at   = date('Y-m-d H:i:s');
    $cashstatus   = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid     = mysqli_fetch_object($recordetails);
    $approveparent_id = $getrecid->id;

    $remark        = ucfirst($action);
    $hold_days     = mysqli_real_escape_string($con, $_POST['hold_days']);
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $req_amt       = '';
    $ip_address    = getUserIpAddr();
    $status        = getStatusForActionValue($con, $remark);
    $main_table    = "fin_ledger_linking";
    $details_table = "fin_ledger_linking_history";
    $approve       = "status";

    $group_id_name  = 'group_id';
    $where          = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, $group_id_name, $details_table, $where);

    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    } else {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$req_amt' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    }
    $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
    $get_parallel_details = mysqli_fetch_object($parallel_dtls);
    $is_parallel = $get_parallel_details->is_parallel;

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

    if ($sql == 1) {
        $url             = "finance/Ledger_Linking/my_ledger_linking.php";;
        $emp_dtls        = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created     = mysqli_fetch_object($emp_dtls);
        $created_nm      = $emp_created->fullname;
        $notificationmsg = "Ledger Linking Request No: " . $req_no . " " . $remark . " By Approver: " . $created_nm;
        saveNotice($con, $parent_id, "Ledger Linking", '0', $url, $req_amt, $notificationmsg, $created_by, $sessionid, $datetime);
        echo 1;
    } else {
        echo 2;
    }
}
?>

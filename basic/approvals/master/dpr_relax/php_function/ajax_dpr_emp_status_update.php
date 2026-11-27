<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
include_once('set_dpr_status_updt.php');
include_once('dpr_emp_function.php');
date_default_timezone_set("Asia/Calcutta");
?>
<?php
// $sessionid = $_SESSION['ERP_SESS_ID'];
// $ip_addr = $_SERVER['REMOTE_ADDR'];
if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];
    // $viewid = $_REQUEST['viewid'];
    // $empIds = $_REQUEST['empIds'];
}


// for approve
if ($action == 'approveformdataUpdate') {
    $aprvlBtnChk = $_REQUEST['aprvlBtnChk'];
    $msg = $_REQUEST['appr_reason'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $approver = $_REQUEST['approver'];
    $dpr_id = $_REQUEST['dpr_id'];
    $dept_id = getdeptid($con, $approver);
    $stage_no = $_REQUEST['stage_no'];
    // ---------------
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
        $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
    }
    if ($appro_stage_no == 0) {
        $dpr_status = 1;
        $updatestage_no = $stage_no + 1;
    } else {
        $dpr_status = 2;
        $updatestage_no = $appro_stage_no;
    }
    $approve_culumn = "status";
    if($aprvlBtnChk=='1'){
        $main_table = "hr_dpr_emp_main";
        $history_table = "hr_dpr_emp_main_history";
    }else{
        $main_table = "hr_dpr_emp_cancel";
        $history_table = "hr_dpr_emp_cancel_history";
    }
    $sql_query = set_dpr_status_details($con, $dpr_id, $approve_culumn, $main_table, $history_table, $dpr_status, $updatestage_no, $sessionid, $msg, $remarks);
    if (isset($sql_query)=='1') {
        echo 1;
    }else{
        echo 0;
    }
}
if ($action == 'recheckformdataUpdate') {
    $aprvlBtnChk = $_REQUEST['aprvlBtnChk'];
    $msg = $_REQUEST['recheck_reason'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $approver = $_REQUEST['approver'];
    $dpr_id = $_REQUEST['dpr_id'];
    $dept_id = getdeptid($con, $approver);
    $stage_no = $_REQUEST['stage_no'];
    
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
        $remarks = 'Recheck'; // Get Dynamic Remark
    }
    $status = 3;
    $updatestage_no = 0;
    $approve_culumn = "status";
    if($aprvlBtnChk=='1'){
        $main_table = "hr_dpr_emp_main";
        $history_table = "hr_dpr_emp_main_history";
    }else{
        $main_table = "hr_dpr_emp_cancel";
        $history_table = "hr_dpr_emp_cancel_history";
    }
    $sql_query = set_dpr_status_recheck_details($con, $dpr_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks);
    if ($sql_query) {
        echo 1;
    }else{
        echo 0;
    }
}
if ($action == 'holdformdataUpdate') {
    $aprvlBtnChk = $_REQUEST['aprvlBtnChk'];
    $msg = $_REQUEST['hold_reason'];
    $hold_days = $_REQUEST['hold_days'];
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $approver = $_REQUEST['approver'];
    $dpr_id = $_REQUEST['dpr_id'];
    $dept_id = getdeptid($con, $approver);
    $stage_no = $_REQUEST['stage_no'];
    
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
        $remarks = 'Hold'; // Get Dynamic Remark
    }
    $status = 4;
    $updatestage_no = $stage_no;
    $approve_culumn = "status";
    if($aprvlBtnChk=='1'){
        $main_table = "hr_dpr_emp_main";
        $history_table = "hr_dpr_emp_main_history";
    }else{
        $main_table = "hr_dpr_emp_cancel";
        $history_table = "hr_dpr_emp_cancel_history";
    }
    $sql_query = set_dpr_status_hold_details($con, $dpr_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $hold_days, $msg, $remarks);
    if ($sql_query) {
        echo 1;
    }else{
        echo 0;
    }
}
if ($action == 'rejectformdataUpdate') {
    $aprvlBtnChk = $_REQUEST['aprvlBtnChk'];
    $msg = $_REQUEST['reject_reason'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $approver = $_REQUEST['approver'];
    $dpr_id = $_REQUEST['dpr_id'];
    $dept_id = getdeptid($con, $approver);
    $stage_no = $_REQUEST['stage_no'];

    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
        $remarks = 'Reject'; // Get Dynamic Remark
    }
    $status = 6;
    $approve_culumn = "status";
    if($aprvlBtnChk=='1'){
        $main_table = "hr_dpr_emp_main";
        $history_table = "hr_dpr_emp_main_history";
    }else{
        $main_table = "hr_dpr_emp_cancel";
        $history_table = "hr_dpr_emp_cancel_history";
    }
    $sql_query = set_dpr_status_details($con, $dpr_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks);
    if ($sql_query) {
        echo 1;
    }else{
        echo 0;
    }
}
if ($action == 'releaseformdataUpdate') {
    $aprvlBtnChk = $_REQUEST['aprvlBtnChk'];
    $msg = $_REQUEST['release_reason'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $approver = $_REQUEST['approver'];
    $dpr_id = $_REQUEST['dpr_id'];
    $dept_id = getdeptid($con, $approver);
    $stage_no = $_REQUEST['stage_no'];

    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
        $remarks = 'Released'; // Get Dynamic Remark
    }
    $status = 2;
    $updatestage_no = $stage_no;
    $approve_culumn = "status";
    if($aprvlBtnChk=='1'){
        $main_table = "hr_dpr_emp_main";
        $history_table = "hr_dpr_emp_main_history";
    }else{
        $main_table = "hr_dpr_emp_cancel";
        $history_table = "hr_dpr_emp_cancel_history";
    }
    $sql_query = set_dpr_status_release_details($con, $dpr_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks);
    if ($sql_query) {
        echo 1;
    }else{
        echo 0;
    }
}



?>
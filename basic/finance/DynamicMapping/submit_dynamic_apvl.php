<?php
require_once('../../auth.php');
require_once('../../config.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('dynamic_apvl_function.php'); // FIX: yahi file me approval_details_dm(), release_details_dm(), recheck_details_dm(), hold_details_dm(), getStatusForActionValueDM(), getUserIpAddrDM() functions hain
include_once "../../erp_reports/all_activity/function.php";
?>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$datetime = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

$apval_status = isset($_POST['apval_status']) ? $_POST['apval_status'] : '0';

$appr_code = ($apval_status == 1) ? "post" : "during";

$qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");
$fetch1 = mysqli_fetch_array($qry2);

if ($action == 'Approve') {

    $msg          = $_POST[$fetch1['name']];
    $menuid       = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by   = $_POST['created_by'];
    $parent_id    = $_POST['parent_id'];
    $dept_id      = getdeptid($con, $created_by);
    $stage_no     = $_POST['stage_no'];
    $rate         = 0; // fin_dyanamic_maping me amount column nahi hai
    $created_at   = date('Y-m-d H:i:s');
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $ip_address   = getUserIpAddrDM();  // FIX

    $main_table    = "fin_dyanamic_maping";
    $details_table = "fin_dyanamic_maping_his";
    $approve       = "check_status";
    $refidcol      = "parent_id";
    $approvercol   = "approved_by";
    $stageNoCol    = "stage_no";

    $url    = "finance/DynamicMapping/DynamicMapping.php";
    $menuid = getMenuById($con, $url);

    $rqt_dtls = mysqli_query($con, "SELECT `check_status`,`crateor`,`ac_no`,`stage_no`,`type_name` FROM `fin_dyanamic_maping` WHERE `id` ='" . $parent_id . "'");
    $rqt_red  = mysqli_fetch_object($rqt_dtls);

    $status      = $rqt_red->check_status;
    $created_by  = $rqt_red->crateor;
    $amount      = 0;
    $map_ref_no  = $rqt_red->ac_no;
    $stage_num   = $rqt_red->stage_no;
    $project_id  = 0;
    $subproj_id  = 0;
    $orgn_id     = $rqt_red->type_name;
    $deptid      = getdeptid($con, $created_by);

    $group_id_nm = "group_id";
    $where = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $details_table, $where);

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $rate, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve, $project_id, $subproj_id, $deptid, $created_by, $orgn_id, $stageNoCol, $group_id_nm, $group_id);

    $nstatus      = $resultdatas[0];
    $custage      = $resultdatas[1];
    $apstatus     = $resultdatas[2];
    $remark       = $resultdatas[3];
    $apprvstageno = $resultdatas[4];
    $apprvgroupid = $resultdatas[5];

    $sql = approval_details_dm($con, $parent_id, $approve, $main_table, $details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $apprvgroupid);

    if ($sql) {

        $emp_dtls    = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm  = $emp_created->fullname;
        $last_id     = $parent_id;

        $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status, $project_id, $subproj_id, $deptid, $amount, $created_by);
        $notificationmsg = "Dynamic Mapping (Ref: " . $map_ref_no . ") Approved By: " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it.";

        saveNotice($con, $last_id, "Dynamic Mapping", '0', $url, $amount, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);

        $module          = "Finance";
        $sub_module      = "Dynamic Mapping Approval";
        $sub_sub_module  = "";
        $sub_sub_module2 = " ";
        $sts_dtls        = "Approved";
        $module_dtls     = 'finance/DynamicMapping/view_form.php?id=' . $parent_id;
        $ip_address      = $_SERVER['REMOTE_ADDR'];
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        echo 1;
    } else {
        echo 2;
    }
}

$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];

    if ($action == $actionValue) {

        $msg          = $_POST[$actionValue];
        $menuid       = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by   = $_POST['created_by'];
        $parent_id    = $_POST['parent_id'];
        $dept_id      = getdeptid($con, $created_by);
        $stage_no     = $_POST['stage_no'];
        $created_at   = date('Y-m-d H:i:s');
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $hold_days    = isset($_POST['hold_days']) ? $_POST['hold_days'] : null;
        $rate         = 0;
        $group_id     = $_POST['group_id'];
        $ip_address   = getUserIpAddrDM();  // FIX

        $status = getStatusForActionValueDM($con, $actionValue, $stage_no);  // FIX

        $main_table    = "fin_dyanamic_maping";
        $details_table = "fin_dyanamic_maping_his";
        $approve       = "check_status";

        $cashstatus   = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid     = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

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

        // FIX: $remark yahan set nahi tha reject ke case me — actionValue use karein
        $remark = $actionValue;

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details_dm($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $status, $updatestage_no, $group_id);
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details_dm($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details_dm($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id);
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details_dm($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $ip_address, $group_id); // FIX: hold_end_date param hataya
        }

        if ($sql == 1) {
            $url    = "finance/DynamicMapping/DynamicMapping.php";
            $menuid = getMenuById($con, $url);

            $rqt_dtls = mysqli_query($con, "SELECT `check_status`,`crateor`,`ac_no`,`stage_no` FROM `fin_dyanamic_maping` WHERE `id` ='" . $parent_id . "'");
            $rqt_red  = mysqli_fetch_object($rqt_dtls);

            $status      = $rqt_red->check_status;
            $amount      = 0;
            $created_by  = $rqt_red->crateor;
            $map_ref_no  = $rqt_red->ac_no;
            $stage_num   = $rqt_red->stage_no;
            $project_id  = 0;
            $subproj_id  = 0;
            $deptid      = getdeptid($con, $created_by);

            $emp_dtls    = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm  = $emp_created->fullname;

            $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status, $project_id, $subproj_id, $deptid, $amount, $created_by);
            $notificationmsg = "Dynamic Mapping (Ref: " . $map_ref_no . ") " . $actionValue . " By Approver: " . $created_nm . " In " . $stage_name . " Stage";

            saveNotice($con, $parent_id, "Dynamic Mapping", '0', $url, $amount, $notificationmsg, $created_by, $sessionid, $datetime);

            $module          = "Finance";
            $sub_module      = "Dynamic Mapping Approval";
            $sub_sub_module  = "";
            $sub_sub_module2 = " ";
            $module_dtls     = 'finance/DynamicMapping/view_form.php?id=' . $parent_id;
            $ip_address      = $_SERVER['REMOTE_ADDR'];
            storeAllActivity($con, $module, $sub_module, $module_dtls, $msg, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            echo 1;
        } else {
            echo 2;
        }
    }
}
?>
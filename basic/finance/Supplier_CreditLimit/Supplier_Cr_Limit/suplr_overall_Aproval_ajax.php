<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php'); /// dynamic approval 
include_once('../../../workflownotif.php');
include_once "../../../erp_reports/all_activity/function.php";

date_default_timezone_set("Asia/Calcutta");
include_once('suplr_overall_Aproval_dtls.php');
//print_r($_POST);exit();
?>
<?php
$page_url = 'finance/Supplier_CreditLimit/Supplier_Cr_Limit/suplr_overall_apvrlist.php'; //- for notification for approval
$page_url1 = 'finance/Supplier_CreditLimit/Supplier_Cr_Limit/suplr_overall_reqlist.php'; //- for notification for user
//$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

$ip_address = getUserIpAddr(); //-ip address

$sessionid = $_SESSION['ERP_SESS_ID'];
$approve_date = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
$appr_code = "";
if ($apval_status == 1) {
    $appr_code = "post";
} else {
    $appr_code = "during";
}
$query2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");

$fetch1 = mysqli_fetch_array($query2);
//---
$project_id = '';
$subprj_id = '';
//---- for PROJECT Valuation approval-----
// used for all activity report Santosh
$module = "Finance";
$sub_module = "Credit Limit";
$sub_sub_module = "Supplier Credit Limit";
$sub_sub_module2 = "Supplier Overall Credit Limit Details";
// End
if ($action == "Approve") {
    //print_r($_POST); exit;
    $msg = $_POST[$fetch1['name']];
    $main_id = $_POST['main_id'];
    $menuid = $_POST['menuid'];
    $stage_no = $_POST['stage_no'];
    $apval_status = $_POST['apval_status'];
    $creator = $_POST['creator'];

    $deptid = getdeptid($con, $creator); //=department id

    //- status with
    $histrytable = "prj_credit_lmt_suplr_approve"; //- history table 
    $history_fornid = "prjm_id";
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table approval by id
    $histry_act_status = 'status'; //= history table where approval status store
    $histry_remrk = "remark"; //history table 
    $stagenocol = "apvl_stage"; //- history table stage no

    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
        $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
    }

    if ($appro_stage_no == 0) {
        $cust_status = 1;
        $updatestage_no = 11;
    } else {
        $cust_status = 2;
        $updatestage_no = $appro_stage_no;
    }

    // Santosh
    // All Activity Details
    if ($cust_status == 1) {
        $sts_dtls = "Final Approval"; // put action status details
        $module_dtls = "finance/Supplier_CreditLimit/Supplier_Cr_Limit/view_suplr_overallApvrl.php?id=" . $main_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    } else {
        $sts_dtls = "Approved"; // put action status details
        $module_dtls = "finance/Supplier_CreditLimit/Supplier_Cr_Limit/view_suplr_overallApvrl.php?id=" . $main_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    }
    // End

    $appupd = mysqli_query($con, "UPDATE `prj_credit_lmt_suplr` SET `approve_status` = '$cust_status', `approved_by` = '$sessionid', `stage_no`='$updatestage_no' WHERE `id` ='$main_id'");
    if ($appupd) {
        $squeryl = mysqli_query($con, "INSERT INTO `prj_credit_lmt_suplr_approve`(`prjm_id`, `dtlmsg`, `approve_by`, `status`, `approve_date`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$cust_status','$approve_date','$remarks','$updatestage_no','$ip_address')");

        //$appupd = 1;

        if ($squeryl) {
            //-Notification --
            if ($appro_stage_no == 0) {
                $sql_fetch = mysqli_query($con, "SELECT x.approve_status,x.stage_no,y.supplier_name FROM `prj_credit_lmt_suplr` x LEFT JOIN `prj_supplier` y ON x.`suplr_id`=y.`id` WHERE x.`id` = '$main_id'");
                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->approve_status;
                $stage_no1 = $fetch->stage_no;
                $supplier_name = $fetch->supplier_name;
                $approver_id = $creator;
                $notificationmsg = "Credit Limit For Supplier" . $supplier_name . " is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

                saveNotice($con, $main_id, "Supplier Credit Limit", "", $page_url1, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            } else {
                $sql_fetch = mysqli_query($con, "SELECT x.approve_status,x.stage_no,y.supplier_name FROM `prj_credit_lmt_suplr` x LEFT JOIN `prj_supplier` y ON x.`suplr_id`=y.`id` WHERE x.`id` = '$main_id'");
                $fetch = mysqli_fetch_object($sql_fetch);
                $status_apvl = $fetch->approve_status;
                $stage_no1 = $fetch->stage_no;
                $supplier_name = $fetch->supplier_name;
                $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl, $project_id, $subprj_id, $deptid, '', $creator);

                $approver_ids = explode(',', $employeeid);
                $notificationmsg = "Credit Limit For Supplier" . $supplier_name . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Approval from your Side";

                //print_r($approver_ids);exit;
                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $main_id, "Supplier Credit Limit", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
                }
            }

            echo 1;
        } else {
            echo 2;
        }
    }
}
//----for hold, relaese, reject,recheck
$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];

    if ($action == $actionValue) {

        $msg = $_POST[$actionValue];
        $main_id = $_POST['main_id'];
        $menuid = $_POST['menuid'];
        $stage_no = $_POST['stage_no'];
        $apval_status = $_POST['apval_status'];
        $creator = $_POST['creator'];

        $hold_days = $_POST['hold_days']; //- for hold day
        //$hold_end_date = '0000-00-00 00:00:00'; 
        $remarks = $actionValue;

        //- for get status satrt ---
        $status = getStatusForActionValue($con, $actionValue);

        $main_table = "prj_credit_lmt_suplr";
        $histrytable = "prj_credit_lmt_suplr_approve"; //- history table 
        $main_apvlstatus = "approve_status"; //main table status 
        $main_approved_by = "approved_by"; //main table approved by 

        if ($status == 6) { //-- Reject
            $updatestage_no = $stage_no;
            $sql = reject_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by);
            // Santosh
            // All Activity Details
            $sts_dtls = "Rejected"; // put action status details
            $module_dtls = "finance/Supplier_CreditLimit/Supplier_Cr_Limit/view_suplr_overallApvrl.php?id=" . $main_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
        } elseif ($status == 2) {  //-- Release for static status= 2
            $updatestage_no = $stage_no;

            $sql = release_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by);

            // Santosh
            // All Activity Details
            $sts_dtls = "Released"; // put action status details
            $module_dtls = "finance/Supplier_CreditLimit/Supplier_Cr_Limit/view_suplr_overallApvrl.php?id=" . $main_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;

            $sql = recheck_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by);

            // Santosh
            // All Activity Details
            $sts_dtls = "Rechecked"; // put action status details
            $module_dtls = "finance/Supplier_CreditLimit/Supplier_Cr_Limit/view_suplr_overallApvrl.php?id=" . $main_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid , $sub_sub_module, $sub_sub_module2);
            // End
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $hold_days, $hold_end_date, $ip_address, $main_approved_by);
            // Santosh
            // All Activity Details
            $sts_dtls = "Hold"; // put action status details
            $module_dtls = "finance/Supplier_CreditLimit/Supplier_Cr_Limit/view_suplr_overallApvrl.php?id=" . $main_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid , $sub_sub_module, $sub_sub_module2);
            // End
        }
        if ($sql == 1) {
            //-Notification --
            $sql_fetch = mysqli_query($con, "SELECT x.approve_status,x.stage_no,y.supplier_name FROM `prj_credit_lmt_suplr` x LEFT JOIN `prj_supplier` y ON x.`suplr_id`=y.`id` WHERE x.`id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve_status;
            $stage_no1 = $fetch->stage_no;
            $supplier_name = $fetch->supplier_name;
            $approver_id = $creator;
            $notificationmsg = "Credit Limit For Supplier " . $supplier_name . " " . $actionValue . " BY " . $_SESSION['ERP_SESS_FULLNAME'];

            saveNotice($con, $main_id, "Supplier Credit Limit", "", $page_url1, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            echo 1;
        } else {
            echo 2;
        }
    }
}


?>
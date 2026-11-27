<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";  
include('../../../workflownotif.php');
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
$module          = "Finance";
$sub_module      = "Credit Limit";
$sub_sub_module  = "Transport Credit Limit Request";
$sub_sub_module2 = " ";
$sessionid       = $_SESSION['ERP_SESS_ID'];

/* === DEFAULT RESPONSE === */
$responseStatus  = 'success';
$responseMessage = 'Transport Credit Limit Request submitted successfully';
$main_id         = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ================= INPUT ================= */
    $trns_crdt_lmt_reqfor = isset($_POST['trns_crdt_lmt_reqfor']) ? (int)$_POST['trns_crdt_lmt_reqfor'] : '';
    $fromdt = $_POST['from_date'];
    $end_date =$_POST['exp_date'];
    $org_id           = isset($_POST['org_id']) ? (int)$_POST['org_id'] : 0;
    $prj_id           = isset($_POST['prj_id']) ? (int)$_POST['prj_id'] : 0;
    $subprj_id           = isset($_POST['subprj_id']) ? (int)$_POST['subprj_id'] : 0;
    $req_amount       = isset($_POST['reqAmnt']) ? (float)$_POST['reqAmnt'] : 0;
    $message           = isset($_POST['message']) ? mysqli_real_escape_string($con, $_POST['message']) : '';
    $created_by       = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $unique_id = date("Ymdhis");
    $rand_numb = rand(10, 99);
    $unique_id = $unique_id.$rand_numb;
    $status = 1;
    $approve_status = 0;
    $stage_no = 0;
    $approved_by = 0;
    $remark = "Request Raised";
    $histry_msg= "Transport Credit Limit Added Successfully";


    /* ================= TRANSACTION START ================= */
    mysqli_begin_transaction($con);

    try {
        $testExit = mysqli_query($con, "SELECT id FROM `fin_transport_credit_lmt` 
        WHERE `transport_id`='$trns_crdt_lmt_reqfor' 
        AND `approve_status` IN ('0','2')");

        if (mysqli_num_rows($testExit) > 0) {
            throw new Exception("Transport Credit Limit Already in Pending Stage! You Can't add More Credit Limit");
        }
        /* ================= MAIN INSERT ================= */
        $sql = "INSERT INTO fin_transport_credit_lmt (`unique_id`,`transport_id`,`fromdt`,`exp_dt`,`trnsprt_crdt_lmt_amnt`, `org_id`, `prj_id`, `sub_prj_id`,`created_on`,`created_by`,`status`,`approve_status`,`stage_no`,`msg`) 
        VALUES ('$unique_id','$trns_crdt_lmt_reqfor','$fromdt','$end_date', '$req_amount', '$org_id', '$prj_id', '$subprj_id','$created_on','$created_by', '$status', '$approve_status', '$stage_no','$message')";

        $result = mysqli_query($con, $sql);

        if (!$result) {
            throw new Exception('Insert failed: ' . mysqli_error($con));
        }

        $main_id = mysqli_insert_id($con);

        if ($main_id <= 0) {
            throw new Exception('Insert succeeded but ID not generated');
        }

        /* ================= UNIQUE ID ================= */
        //$unique_id = '$unique_id'.$main_id;
        //mysqli_query($con, "UPDATE fin_patty_cash_request SET unique_id='$unique_id' WHERE id='$main_id'");

        /* ================= WORKFLOW ================= */
        $created_on      = date('Y-m-d H:i:s');
        $page_url        = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
        $menuid          = getMenuById($con, $page_url);
        $stat            = 0;
        $stage_no        = 0;
        $table           = "fin_transport_credit_lmt_histry";
        $fieldname       = "trnsprt_crdt_lmt_id";
        $refid           = $main_id;
        $refcolmn        = "aprv_status";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);
        $project_id      = $prj_id;
        $subproj_id      = $subprj_id;
        $organization_id = $org_id;
        $request_amount  = $req_amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "approve_by";
        $group_id     = 1;
        $group_id_nm  = "group_id";

        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);

        $message         = $remark;                 
        $notificationmsg = "Transport Credit Limit Created By ".$_SESSION['ERP_SESS_FULLNAME']." is Waiting for 1st Stage Approval on your side.";
        $ip_address      = $_SERVER['REMOTE_ADDR'];

        $histry = mysqli_query($con, "INSERT INTO fin_transport_credit_lmt_histry (`trnsprt_crdt_lmt_id`,`message`,`remark`,`stage_no`,`aprv_status`,`group_id`,`ip_address`,`approve_by`,`created_on`)VALUES ('$main_id', '$histry_msg', '$remark', '$stage_no', '$stat', '1', '$ip_address','$empid','$created_on')");
        if(!$histry){
            throw new Exception("Approval table insert failed: " . mysqli_error($con));
        }

        saveNotice($con, $main_id, "Transport Credit Limit", '',"finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls = "Raised";
        $module_dtls = "finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=" . $main_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);


        /* ================= COMMIT ================= */
        mysqli_commit($con);

        $responseStatus  = 'success';
        $responseMessage = 'Transport Credit Limit request submitted successfully';

    } catch (Exception $e) {

        /* ================= ROLLBACK ================= */
        mysqli_rollback($con);

        $responseStatus  = 'error';
        $responseMessage = 'Transaction failed: '.$e->getMessage();
    }

} else {
    $responseStatus  = 'error';
    $responseMessage = 'Invalid Request Method';
}

/* ================= FINAL RESPONSE ================= */
echo json_encode([
    'status'  => $responseStatus,
    'message' => $responseMessage,
    'main_id' => ($responseStatus === 'success') ? $main_id : null
]);
exit;
?>

<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include('../../../workflownotif.php');

include_once("../../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "Vendor Payment Request";

// error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');

$reqbyid = $_SESSION['ERP_SESS_ID'];
$reqby = $_SESSION['ERP_SESS_FULLNAME'];

$eqr = mysqli_query($con, "SELECT `emp_cre_id` FROM `hr_assign_department` WHERE `empname_id`='$_SESSION[ERP_SESS_ID]'");
$empcode = (mysqli_num_rows($eqr) > 0) ? mysqli_fetch_object($eqr)->emp_cre_id : 'NA';

$payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
$emergency = isset($_POST['emergency']) ? mysqli_real_escape_string($con, $_POST['emergency']) : '';
$payreqdt = date('Y-m-d H:i:s');
$ipAddress = $_SERVER['REMOTE_ADDR'];

mysqli_autocommit($con, FALSE);
mysqli_begin_transaction($con);

$response = [];

function formatBalance($balance)
{
    $balance = trim($balance);
    $balance = str_replace(['Dr', 'Cr'], '', $balance);
    return (float)trim($balance);
}

try {
    // Sanitize inputs
    $vendornm =  $_POST['vendornm'];
    if ($vendornm == 0 || $vendornm == '') throw new Exception("Vendor Name  can't be Blank  or Zero ");
    $jobodrnum =  $_POST['jobodrnum'];
    if ($jobodrnum == 0 || $jobodrnum == '') throw new Exception("Job Order Number  can't be Blank  or Zero ");
    $subprjid =  $_POST['subprjid'];
    if ($subprjid == 0 || $subprjid == '') throw new Exception("Subproject Name  can't be Blank  or Zero ");
    $prjnm =  $_POST['prjnm'];
    if ($prjnm == 0 || $prjnm == '') throw new Exception("Project Name  can't be Blank  or Zero ");
    $org_name_id =  $_POST['org_name_id'];
    if ($org_name_id == 0 || $org_name_id == '') throw new Exception("Organisation Name  can't be Blank  or Zero ");
    $bmsid = $_POST['bmsid'];
    if ($bmsid == 0 || $bmsid == '') throw new Exception("BMS Name  can't be Blank  or Zero ");
    if ($emergency == '') throw new Exception("Payment Type can't be Blank");


    $VndCrlimit = formatBalance($_POST['vndCrlimitValue']);
    $VendImpsBal = formatBalance($_POST['totIn-processVend']);
    $VendClosingBal = formatBalance($_POST['balance_vend']);
    $SprjCrL = formatBalance($_POST['SprjCrL']);
    $subprj_Incvalue = formatBalance($_POST['subprj_Incvalue']);
    $sprjDRCRbalance = formatBalance($_POST['sprjDRCRbalance']);
    $totInprcesAmntSubprjwise = formatBalance($_POST['totInprcesAmntSubprjwise']);

    $PendingChequeEntry = formatBalance($_POST['H_PendingChequeEntry']);  // Newelyadded 16-04-2026
    $ApvChqEntryNotIssued = formatBalance($_POST['I_ApprovedChequeEntryNotIssued']);  // Newelyadded 16-04-2026

    $VndDrCrbal = formatBalance($_POST['dtcrbal']);
    $jobodrval = formatBalance($_POST['jobodrval']);
    $JoCrLimit = formatBalance($_POST['jobCrlimit']);
    $JoImpsBal = formatBalance($_POST['prosAmnt']);
    $JoClosingBal = formatBalance($_POST['amtpend']);
    $workval = formatBalance($_POST['workval']);
    $joCashValue = formatBalance($_POST['joCashValue']);
    $invcval = formatBalance($_POST['invcval']);
    $paidamt = formatBalance($_POST['paidamt']);
    $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
    $work_desc = mysqli_real_escape_string($con, $_POST['work_desc']);
    $bmsValue = formatBalance($_POST['bmsValue']);
    $amt_paid = formatBalance($_POST['amt_paid'] ?? 0);
    $remain_bal = formatBalance($_POST['remain_bal']);
    $final_req_amt = formatBalance($_POST['req_amt']);

    if ($final_req_amt == 0) throw new Exception("Request Amount can't be Zero or Blank");

    $rate_contract_qty = formatBalance($_POST['rate_contract_qty'] ?? 0);
    $payable_amt = $tds_val = $tds_cent = 0;

    $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
    $menuid = getMenuById($con, $url);
    $currency = '';
    $amt_range_id = 0;

    $bankdetails_arr = [
        "acc_type" => $_POST['acc_type'],
        "acc_number" => $_POST['acc_number'],
        "bnk_name" => $_POST['bnk_name'],
        "bnk_ifsc" => $_POST['bnk_ifsc'],
        "bnk_brnc" => $_POST['bnk_brnc']
    ];
    $bank_str = serialize($bankdetails_arr);

    $checkQuery = mysqli_query($con, "SELECT 1 FROM fin_payment_request WHERE reqbyid = '$reqbyid' AND payreqfor = '$payreqfor' AND emergency_pay='$emergency' AND created_on >= DATE_SUB(NOW(), INTERVAL 2 MINUTE) LIMIT 1 ");
    if (mysqli_num_rows($checkQuery) > 0) throw new Exception("Duplicate submission blocked within 2 minutes");

    $insqry = mysqli_query($con, "INSERT INTO `fin_payment_request` (`payreqdt`, `reqbyid`, `reqby`, `empcode`, `payreqfor`, `created_on`, `status`,`emergency_pay`) VALUES ('$payreqdt', '$reqbyid', '$reqby', '$empcode', '$payreqfor', '$payreqdt', '1','$emergency')");
    if (!$insqry) throw new Exception("Insert error: fin_payment_request");

    $last_payreq_id = mysqli_insert_id($con);

    $vndrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_vendor` (`payreq_id`, `prjnm`,`vendornm`, `VndCrlimit`, `VndDrCrbal`, `VendImpsBal`, `VendClosingBal`, `jobodrnum`, `jobodrval`, `joCashValue`, `JoCrLimit`, `JoImpsBal`, `JoClosingBal`, `workval`, `invcval`, `paidamt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id','$prjnm', '$vendornm', '$VndCrlimit', '$VndDrCrbal', '$VendImpsBal', '$VendClosingBal', '$jobodrnum', '$jobodrval', '$joCashValue', '$JoCrLimit','$JoImpsBal','$JoClosingBal', '$workval', '$invcval', '$paidamt',  '$reqmsg', '1','$bank_str')");
    if (!$vndrinqr) throw new Exception("Insert error: fin_payment_request_vendor");

    $last_vndr_req_id = mysqli_insert_id($con);

    function generateShortUniqueID($prefix, $iteration)
    {
        $shortTimestamp = substr(round(microtime(true) * 102), -1);
        $randomString = substr(str_shuffle("0123456789"), 0, 1);
        return $prefix . $iteration . $shortTimestamp . $randomString;
    }

    $vreqnum = generateShortUniqueID("V/PR", $last_vndr_req_id);
    $subprjQuery = mysqli_query($con, "SELECT vreqnum FROM `fin_payment_request_vendor_subprj` WHERE `vreqnum` = '$vreqnum'");
    if ($subprjQuery && mysqli_num_rows($subprjQuery) > 0) $vreqnum .= $last_vndr_req_id;

    $spinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_vendor_subprj` (`payreqid`, `vndr_req_id`, `vreqnum`, `subprjid`,`sprjDrCrBlnc`,`sprjCrLimit`,`sprjImpBlnc`, `PendingChequeEntry`,`ApvChqEntryNotIssued`,`sprjClosingBlnc`, `bmsid`, `work_desc`, `subprj_val`, `amt_paid`, `remain_bal`, `req_amt`, `tds_cent`, `tds_val`, `payable_amt`,`rate_contract_qty`, `status`) VALUES ('$last_payreq_id', '$last_vndr_req_id', '$vreqnum', '$subprjid','$sprjDRCRbalance','$SprjCrL','$totInprcesAmntSubprjwise', '$PendingChequeEntry', '$ApvChqEntryNotIssued', '$subprj_Incvalue', '$bmsid', '$work_desc', '$bmsValue', '$amt_paid', '$remain_bal', '$final_req_amt','$tds_cent','$tds_val', '$payable_amt',  '$rate_contract_qty', '1')");
    if (!$spinqr) throw new Exception("Insert error: fin_payment_request_vendor_subprj");

    $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`,`emergency_pay`) VALUES ('$last_payreq_id','$org_name_id','$reqbyid', '0', '$vreqnum', '$payreqdt', '$payreqfor', '$last_vndr_req_id', '$vendornm', '$jobodrnum','$prjnm', '$subprjid', '$bmsid', '$final_req_amt', '$amt_range_id', 'Credit', '0', '0','0','1','$currency','$emergency')");
    if (!$aprvlqr) throw new Exception("Insert error: fin_all_pay_request");

    $lastInsertAllpayId = mysqli_insert_id($con);

    $sqlinsert = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` ( `payreqid`, `allpayreqid`, `reqaprvlmsg`,  `stage_remark`, `payreq_status`, `stat_msg_by`,  `created_on`, `ipaddress`) VALUES ('$last_payreq_id','$lastInsertAllpayId','$reqmsg','Raised','0','$reqbyid','$payreqdt','$ipAddress')");
    if (!$sqlinsert) throw new Exception("Insert error: fin_payreq_aprvl_msg");

    $InvCreatordeptid = getdeptid($con, $reqbyid);
    $stageNo = 0;
    $status = 0;


    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $refidcol = "allpayreqid";
    $approvercol = "stat_msg_by";
    $approve_field = "payreq_status";

    $group_idFrmHis = getDbResult($con, 'group_id', 'fin_payreq_aprvl_msg', "allpayreqid = '$lastInsertAllpayId' ORDER BY id DESC LIMIT 1");

    $approvers_array = [];
    $approver = checkbutton($con, $menuid, $stageNo, $status, $prjnm, $subprjid, $InvCreatordeptid, $final_req_amt, 'fin_payreq_aprvl_msg', 'allpayreqid', $lastInsertAllpayId, 'stat_msg_by', 'payreq_status', $reqbyid, 'reqaprvstg', $org_name_id, 'group_id', $group_idFrmHis);
    if (!empty($approver)) {
        $approvers_array = array_filter(array_map('trim', explode(',', $approver)));
    }
    $notificationmsg = "Payment Request for Vendor having Request Amount : RS " . $final_req_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
    if (!empty($approvers_array)) {
        foreach ($approvers_array as $approverValue) {
            saveNotice($con, $last_payreq_id, 'Vendor Payment', '', "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$last_payreq_id&pvr=noti", $final_req_amt, $notificationmsg, $approverValue, $reqbyid, $payreqdt);
        }
    } else {
        saveNotice($con, $last_payreq_id, 'Vendor Payment', '', "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$last_payreq_id&pvr=noti", $final_req_amt, $notificationmsg, $reqbyid, $reqbyid, $payreqdt);
    }

    $module_dtls = "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$last_payreq_id&pvr=noti";
    storeAllActivity($con, $module, $sub_module, $module_dtls, 'Created', $ipAddress, $reqbyid, $sub_sub_module, "Vendor Payment Request");
    mysqli_commit($con); // Commit transaction
    mysqli_autocommit($con, TRUE); // Enable autocommit
    $response['status'] = 'success';
    $response['RequestNo'] = $vreqnum;
    $response['message'] = 'Payment Request for Vendor Added Successfully';
} catch (Exception $e) {
    mysqli_rollback($con); // Rollback transaction if an error occurs
    mysqli_autocommit($con, TRUE); // Enable autocommit again
    $response['status'] = 'error';
    $response['message'] = "Please try again later, Please referesh the Payment Request page.";
    $response['errLog'] = $e->getMessage();
}

echo json_encode($response);

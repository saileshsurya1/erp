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
// ini_set('display_errors', 1);

$reqbyid = $_SESSION['ERP_SESS_ID'];
$reqby = $_SESSION['ERP_SESS_FULLNAME'];
// $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
$eqr = mysqli_query($con, "SELECT `emp_cre_id` FROM `hr_assign_department` WHERE `empname_id`='$_SESSION[ERP_SESS_ID]'");
if (mysqli_num_rows($eqr) > 0) {
    $fthecd = mysqli_fetch_object($eqr);
    $empcode = $fthecd->emp_cre_id;
} else {
    $empcode = 'NA';
}
$payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
$payreqdt = date('Y-m-d H:i:s');
$ipAddress = $_SERVER['REMOTE_ADDR'];
$emergency = mysqli_real_escape_string($con, $_POST['emergency']);
$main = '';

mysqli_autocommit($con, FALSE); // Disable autocommit
mysqli_begin_transaction($con); // Start transaction

$response = [];


try {
    $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
    $VndCrlimit = mysqli_real_escape_string($con, $_POST['vndCrlimitValue']); //15-07-2024 Sreedhar
    $VendImpsBal = mysqli_real_escape_string($con, $_POST['totIn-processVend']); //24-08-2024 Sreedhar
    $VendClosingBal = mysqli_real_escape_string($con, $_POST['balance_vend']); //24-08-2024 Sreedhar
    $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);  // 09-08-2024 Sreedhar 
    $subprj_Incvalue = mysqli_real_escape_string($con, $_POST['subprj_Incvalue']); // 09-08-2024 Sreedhar 
    $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']); // 24-08-2024 Sreedhar 
    $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']); // 24-08-2024 Sreedhar

    $PendingChequeEntry = $_POST['H_PendingChequeEntry'];  // Newelyadded 16-04-2026
    $ApvChqEntryNotIssued = $_POST['I_ApprovedChequeEntryNotIssued'];  // Newelyadded 16-04-2026

    $VndDrCrbal = mysqli_real_escape_string($con, $_POST['dtcrbal']);
    $prjnm = mysqli_real_escape_string($con, $_POST['prjnm']);
    $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);
    $jobodrval = mysqli_real_escape_string($con, $_POST['jobodrval']);
    $JoCrLimit = mysqli_real_escape_string($con, $_POST['jobCrlimit']); // 24-08-2024 Sreedhar 
    $JoImpsBal = mysqli_real_escape_string($con, $_POST['prosAmnt']); // 24-08-2024 Sreedhar 
    $JoClosingBal = mysqli_real_escape_string($con, $_POST['amtpend']); // 24-08-2024 Sreedhar 
    $workval = mysqli_real_escape_string($con, $_POST['workval']);
    $joCashValue = mysqli_real_escape_string($con, $_POST['joCashValue']);
    $invcval = mysqli_real_escape_string($con, $_POST['invcval']);
    $paidamt = mysqli_real_escape_string($con, $_POST['paidamt']);
    $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
    $org_name_id =  $_POST['org_name_id'];
    if ($org_name_id == 0 || $org_name_id == '') throw new Exception("Organisation Name  can't be Blank  or Zero ");
    $subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
    $bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
    $work_desc = mysqli_real_escape_string($con, $_POST['work_desc']);
    $bmsValue = mysqli_real_escape_string($con, $_POST['bmsValue']);
    $amt_paid = mysqli_real_escape_string($con, $_POST['amt_paid']);
    if ($amt_paid == '') $amt_paid = 0;
    $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal']);

    $final_req_amt = $_POST['req_amt'];
    if ($final_req_amt == 0 || $final_req_amt == '') {
        throw new Exception("Request Amount Can't be Zeor or Blank");
    }

    if (isset($_POST['rate_contract_qty'])) {
        $rate_contract_qty = mysqli_real_escape_string($con, $_POST['rate_contract_qty']); //rate contract only
    } else {
        $rate_contract_qty = '0';
    }
    $payable_amt = 0;  //15-07-2024 Sreedhar
    $tds_val = 0; //15-07-2024 Sreedhar
    $tds_cent = 0; //15-07-2024 Sreedhar

    function formatBalance($balance)
    {
        $balance = trim($balance);
        if (strpos($balance, 'Dr') !== false) {
            $numericValue = str_replace('Dr', '', $balance);
        } elseif (strpos($balance, 'Cr') !== false) {
            $numericValue = str_replace('Cr', '', $balance);
        } else {
            $numericValue = $balance;
        }
        $numericValue = trim($numericValue);
        $finalValue = (float)$numericValue;
        return $finalValue;
    }

    $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
    $menuid = getMenuById($con, $url); // provide menu id
    $currency = '';
    $amt_range_id = 0;  //15-07-2024 Sreedhar

    $sprjDRCRbalance = formatBalance($sprjDRCRbalance);
    $SprjCrL = formatBalance($SprjCrL);
    $subprj_Incvalue = formatBalance($subprj_Incvalue);
    $totInprcesAmntSubprjwise = formatBalance($totInprcesAmntSubprjwise);

    $PendingChequeEntry = formatBalance($PendingChequeEntry);
    $ApvChqEntryNotIssued = formatBalance($ApvChqEntryNotIssued);

    $bmsValue = formatBalance($bmsValue);
    $amt_paid = formatBalance($amt_paid);
    $remain_bal = formatBalance($remain_bal);
    $final_req_amt = formatBalance($final_req_amt);


    $VndCrlimit = formatBalance($VndCrlimit);
    $VndDrCrbal = formatBalance($VndDrCrbal);
    $VendImpsBal = formatBalance($VendImpsBal);
    $VendClosingBal = formatBalance($VendClosingBal);
    $jobodrval = formatBalance($jobodrval);
    $JoCrLimit = formatBalance($JoCrLimit);
    $JoImpsBal = formatBalance($JoImpsBal);
    $JoClosingBal = formatBalance($JoClosingBal);
    $workval = formatBalance($workval);
    $invcval = formatBalance($invcval);
    $paidamt = formatBalance($paidamt);

    $bankdetails_arr = array(
        "acc_type"  => isset($_POST['acc_type']) ? $_POST['acc_type'] : '',
        "acc_number" => isset($_POST['acc_number']) ? $_POST['acc_number'] : '',
        "bnk_name"  => isset($_POST['bnk_name']) ? $_POST['bnk_name'] : '',
        "bnk_ifsc"  => isset($_POST['bnk_ifsc']) ? $_POST['bnk_ifsc'] : '',
        "bnk_brnc"  => isset($_POST['bnk_brnc']) ? $_POST['bnk_brnc'] : ''
    );

    $bank_str = serialize($bankdetails_arr);


    $payreq_id = mysqli_real_escape_string($con, $_POST['EditpageId']); // Assuming this is the primary key for update
    $AllpayreTblId = mysqli_real_escape_string($con, $_POST['AllpayreTblId']); // Assuming this is the primary key for update
    $vndr_req_id = mysqli_real_escape_string($con, $_POST['vndr_req_id']); // Assuming this is the primary key for update
    $vreqnum = mysqli_real_escape_string($con, $_POST['vreqnum']); // Assuming this is the primary key for update


    // Update `fin_payment_request`
    $updqry = mysqli_query($con, "UPDATE `fin_payment_request` 
        SET `payreqdt` = '$payreqdt', 
            `reqbyid` = '$reqbyid', 
            `reqby` = '$reqby', 
            `empcode` = '$empcode', 
            `payreqfor` = '$payreqfor', 
            `created_on` = '$payreqdt', 
            `status` = '1',
            `emergency_pay` = '$emergency' 
        WHERE `id` = '$payreq_id'");

    if (!$updqry) {
        throw new Exception("Error updating `fin_payment_request`: " . mysqli_error($con));
    }

    // Update `fin_payment_request_vendor`
    $vndrUpqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor` 
        SET `prjnm` = '$prjnm', 
            `vendornm` = '$vendornm', 
            `VndCrlimit` = '$VndCrlimit', 
            `VndDrCrbal` = '$VndDrCrbal', 
            `VendImpsBal` = '$VendImpsBal', 
            `VendClosingBal` = '$VendClosingBal', 
            `jobodrnum` = '$jobodrnum', 
            `jobodrval` = '$jobodrval', 
            `joCashValue` = '$joCashValue', 
            `JoCrLimit` = '$JoCrLimit', 
            `JoImpsBal` = '$JoImpsBal', 
            `JoClosingBal` = '$JoClosingBal', 
            `workval` = '$workval', 
            `invcval` = '$invcval', 
            `paidamt` = '$paidamt', 
            `reqmsg` = '$reqmsg', 
            `beneficiary_details` = '$bank_str' 
        WHERE `payreq_id` = '$payreq_id'");

    if (!$vndrUpqr) {
        throw new Exception("Error updating `fin_payment_request_vendor`: " . mysqli_error($con));
    }

    // Update `fin_payment_request_vendor_subprj`
    $spUpdqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` 
        SET `subprjid` = '$subprjid', 
            `sprjDrCrBlnc` = '$sprjDRCRbalance', 
            `sprjCrLimit` = '$SprjCrL', 
            `sprjImpBlnc` = '$totInprcesAmntSubprjwise', 
            `sprjClosingBlnc` = '$subprj_Incvalue',
            `PendingChequeEntry` = '$PendingChequeEntry',
            `ApvChqEntryNotIssued` = '$ApvChqEntryNotIssued',
            `bmsid` = '$bmsid', 
            `work_desc` = '$work_desc', 
            `subprj_val` = '$bmsValue', 
            `amt_paid` = '$amt_paid', 
            `remain_bal` = '$remain_bal', 
            `req_amt` = '$final_req_amt', 
            `tds_cent` = '$tds_cent', 
            `tds_val` = '$tds_val', 
            `payable_amt` = '$payable_amt', 
            `rate_contract_qty` = '$rate_contract_qty' 
        WHERE `vndr_req_id` = '$vndr_req_id'");

    if (!$spUpdqr) {
        throw new Exception("Error updating `fin_payment_request_vendor_subprj`: " . mysqli_error($con));
    }

    // Update `fin_all_pay_request`
    $aprvlUpqr = mysqli_query($con, "UPDATE `fin_all_pay_request` 
        SET `organisation_id` = '$org_name_id', 
            `payreq_by_id` = '$reqbyid', 
            `payreq_dt` = '$payreqdt', 
            `request_for` = '$payreqfor', 
            `rqst_for_form_id` = '$vndr_req_id', 
            `party_name` = '$vendornm', 
            `order_num` = '$jobodrnum', 
            `project_id` = '$prjnm', 
            `sub_prj` = '$subprjid', 
            `bms` = '$bmsid', 
            `payreq_amt` = '$final_req_amt', 
            `payreq_status` = '0', 
            `current_aprvl_stage` = '0',
            `emergency_pay` = '$emergency'
        WHERE `id` = '$AllpayreTblId'");

    if (!$aprvlUpqr) {
        throw new Exception("Error updating `fin_all_pay_request`: " . mysqli_error($con));
    }

    // Update `fin_payreq_aprvl_msg`
    $sqlinsert = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg`( `payreqid`, `allpayreqid`, `reqaprvlmsg`,  `stage_remark`, `payreq_status`, `stat_msg_by`,  `created_on`, `ipaddress`) VALUES ('$payreq_id','$AllpayreTblId','$reqmsg','Updated','0','$reqbyid','$payreqdt','$ipAddress')");
    if (!$sqlinsert) {
        throw new Exception("Error in fin_payreq_aprvl_msg: " . mysqli_error($con));
    }

    $InvCreatordeptid = getdeptid($con, $reqbyid);
    $stageNo = 0;
    $status = 0;


    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $refidcol = "allpayreqid";
    $approvercol = "stat_msg_by";
    $approve_field = "payreq_status";

    $group_idFrmHis = getDbResult($con, 'group_id', 'fin_payreq_aprvl_msg', "allpayreqid = '$AllpayreTblId' ORDER BY id DESC LIMIT 1");

    // Authorize User
    $approver = checkbutton($con, $menuid, $stageNo, $status, $prjnm, $subprjid, $InvCreatordeptid, $final_req_amt, 'fin_payreq_aprvl_msg', 'allpayreqid', $AllpayreTblId, 'stat_msg_by', 'payreq_status', $reqbyid, 'reqaprvstg', $org_name_id, 'group_id', $group_idFrmHis);
    $approvers_array = array_filter(explode(",", $approver));

    foreach ($approverarray as $approverValue) {
        $notificationmsg = "Payment Request for Vendor having Request Amount : RS " . $final_req_amt . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
        saveNotice($con, $last_HISiD, 'Vendor Payment', $reqNo, "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$payreq_id&pvr=noti", $final_req_amt, $notificationmsg, $approverValue, $employeeid, $payreqdt);
    }


    $module_dtls = "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$payreq_id&pvr=noti";
    storeAllActivity($con, $module, $sub_module, $module_dtls, 'Updated', $ipAddress, $reqbyid, $sub_sub_module, "Vendor Payment Request");

    mysqli_commit($con); // Commit transaction
    mysqli_autocommit($con, TRUE); // Enable autocommit
    $response['status'] = 'success';
    $response['RequestNo'] = $vreqnum;
    $response['message'] = 'Payment Request for Vendor Updated Successfully';
} catch (Exception $e) {
    mysqli_rollback($con); // Rollback transaction if an error occurs
    mysqli_autocommit($con, TRUE); // Enable autocommit again
    $response['status'] = 'error';
    $response['message'] = "Please try again later, Please referesh the Payment Request page.";
    $response['errLog'] = $e->getMessage();
}
echo json_encode($response);

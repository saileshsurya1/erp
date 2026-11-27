<?php
require_once('../../../auth.php');
require_once('../../../config.php');
// include('payfunction.php');
global $con;
header('Content-Type: application/json');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
if (isset($_POST['orgnist']) && $_POST['mode'] == 'online') {
    // 1. Sanitize all inputs to prevent SQL Injection
    $orgnist       = mysqli_real_escape_string($con, $_POST['orgnist'] ?? '');
    $bankname      = mysqli_real_escape_string($con, $_POST['bankname'] ?? '');
    $debitaccount  = mysqli_real_escape_string($con, $_POST['debitaccount'] ?? '');
    $tobeneficiary = mysqli_real_escape_string($con, $_POST['tobeneficiary'] ?? '');
    $toamount      = mysqli_real_escape_string($con, $_POST['toamount'] ?? '');
    $transfer_type = mysqli_real_escape_string($con, $_POST['transfer_type'] ?? '');
    $toaccnumber   = mysqli_real_escape_string($con, $_POST['toaccnumber'] ?? '');
    $toifsc        = mysqli_real_escape_string($con, $_POST['toifsc'] ?? '');
    $parameter     = mysqli_real_escape_string($con, $_POST['parameter'] ?? '');
    $paymentid     = mysqli_real_escape_string($con, $_POST['paymentid'] ?? '');
    $tablename     = mysqli_real_escape_string($con, $_POST['tablename'] ?? '');
    $modulename    = mysqli_real_escape_string($con, $_POST['modulename'] ?? '');
    $benecode      = mysqli_real_escape_string($con, $_POST['benecode'] ?? '');
    $remark        = mysqli_real_escape_string($con, $_POST['remark'] ?? '');
    $empid         = mysqli_real_escape_string($con, $_SESSION['ERP_SESS_ID'] ?? '');
    $created_on    = date('Y-m-d H:i:s');
    // Added in 12-11-2026 For TDS Calculation Logic
    $tdsApplied    = mysqli_real_escape_string($con, $_POST['tdsApplied'] ?? '');
    $tdsTypeId     = mysqli_real_escape_string($con, $_POST['tdsTypeId'] ?? '');
    $tdsPercentage = mysqli_real_escape_string($con, $_POST['tdsPercentage'] ?? '');
    $deductedTdsAmt = mysqli_real_escape_string($con, $_POST['deductedTdsAmt'] ?? '');
    $finalAmount   = mysqli_real_escape_string($con, $_POST['finalAmount'] ?? '');

    // Customer ID Logic
    if ($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098') {
        //$customerid = $_POST['customerid'];
        $customerid = '53036446';
    } else {
        $customerid = '0';
    }

    // Default variable initialization (prevents undefined variable errors)
    $reqfor         = '';
    $request_date   = '';
    $request_amount = '';
    $request_by     = '';
    $req_no         = '';
    $req_type       = '';
    $expectedCount = 1;

    // Start Transaction
    mysqli_begin_transaction($con);

    try {
        if ($modulename == 'petty_cash') {
            $recorddetails = mysqli_query($con, "SELECT * FROM `$tablename` WHERE `id`='$paymentid'");
            $recorddata    = $recorddetails ? mysqli_fetch_object($recorddetails) : null;

            if (!$recorddata) {
                throw new Exception("Expense record not found: $paymentid");
            }

            $req_no         = $recorddata->unique_id;
            $request_date   = explode(' ', $recorddata->created_on)[0];
            $request_by     = $recorddata->created_by;
            $reqfor         = 'Petty_Cash';
            $req_type       = "1";
            $request_amount = ($tdsApplied == 1) ? $finalAmount : $toamount; // Updatde in 12-11-2026 for TDS Calculation
        }

        // 1. Insert Online Payment Details
        $splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details` 
            (`request_num`, `request_number`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`, `bene_ficiary_IFSC_code`, `debit_account`, `customer_id`, `customer_refnum`, `organisation_id`, `pending_status`, `pending_code`, `IBLRefNo`, `last_updated`, `payment_mode`, `benecode`, `payment_by`, `remark`) 
            VALUES 
            ('$paymentid', '$req_no', '$reqfor', '$request_date', '$request_amount', '$request_by', '$tobeneficiary', '$toaccnumber', '$toifsc', '$debitaccount', '$customerid', '', '$orgnist', '', '', '', '', '$transfer_type', '$benecode', '$empid', '$remark')");

        if (!$splrinqr) {
            throw new Exception("Failed to insert payment details: " . mysqli_error($con));
        }

        $lastinsertid = mysqli_insert_id($con);

        // 1.1 Insert Data in online_tds_deduction if TDS is applied 
        if ($lastinsertid && $tdsApplied == 1) {
            $tdsInsert = mysqli_query($con, "INSERT INTO `online_tds_deduction` (`tds_type_id`, `details_id`, `req_id`, `req_number`, `percentage`, `tds_amount`, `req_amount`, `paid_amount`) VALUES ('$tdsTypeId','$lastinsertid','$paymentid','$req_no','$tdsPercentage','$deductedTdsAmt','$toamount','$finalAmount')");

            if (!$tdsInsert) {
                throw new Exception("Failed to inset in online_tds_deduction table: " . mysqli_error($con));
            }
        }
        // 2. Update Main Table Status
        $allpayupqr = mysqli_query($con, "UPDATE `$tablename` SET `patty_pay_appr_status`='2' WHERE `id`='$paymentid'");

        if (!$allpayupqr) {
            throw new Exception("Failed to update status: " . mysqli_error($con));
        }
        // row update or not 
        if (mysqli_affected_rows($con) != $expectedCount) {
            throw new Exception('Record not updated. e.g: ' . mysqli_error($con) . 'Expected: ' . $expectedCount . ', Affected: ' . mysqli_affected_rows($con) . ' for IDs: ' . $paymentid);
        }

        // 3. Insert Approval Trail (Fixed $req_no to$paymentid for payreq_id)
        $trail_entry = mysqli_query($con, "INSERT INTO `fin_petty_cash_payment_approval` 
            (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`, `reqstfor`, `created_on`) 
            VALUES 
            ('$req_type', '$paymentid', '', '$bankname', '$empid', 'Online payment for Demant Account ($debitaccount)', '$reqfor', '$created_on')");

        if (!$trail_entry) {
            throw new Exception("Failed to insert trail: " . mysqli_error($con));
        }

        // If we reach this point, all 3 queries succeeded. Commit them.
        mysqli_commit($con);

        echo json_encode(['result' => '1', 'insertid' => $lastinsertid]);
    } catch (Exception $e) {
        // If anything fails, rollback the database so no partial data is saved
        mysqli_rollback($con);
        echo json_encode(['result' => '2', 'msg' => $e->getMessage()]);
    }
} else {
    echo json_encode(['result' => '2', 'msg' => 'Invalid Request']);
}

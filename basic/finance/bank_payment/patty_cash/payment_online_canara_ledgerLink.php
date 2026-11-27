<?php
require_once('../../../auth.php');
require_once('../../../config.php');
// include('payfunction.php');
global $con;
function getDtls($conn, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($conn, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($conn));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}

$conn = $con;
$empid      = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');
$action     = $_REQUEST['action'];
header('Content-Type: application/json');

if ($action == 'ledger_link_Data') {
    $rowId          = !empty($_POST['rowid']) ? (int)$_POST['rowid'] : 0;
    $batchReqstMain_Id = mysqli_real_escape_string($conn, $_POST['batchReqstMain_Id'] ?? '');
    $batchRequestId = mysqli_real_escape_string($conn, $_POST['batchRequestId'] ?? '');
    $IBLRefNo       = mysqli_real_escape_string($conn, $_POST['IBLRefNo'] ?? '');
    $batchStatus    = mysqli_real_escape_string($conn, $_POST['batchStatus'] ?? '');
    $TotAmt         = mysqli_real_escape_string($conn, $_POST['TotAmt'] ?? '');
    $TxnCnt         = mysqli_real_escape_string($conn, $_POST['TxnCnt'] ?? '');
    $Initiated_By   = mysqli_real_escape_string($conn, $_POST['Initiated_By'] ?? '');
    $Initiated_Date = mysqli_real_escape_string($conn, $_POST['Initiated_Date'] ?? '');
    $Approved_By    = mysqli_real_escape_string($conn, $_POST['Approved_By'] ?? '');
    $Approved_Date  = mysqli_real_escape_string($conn, $_POST['Approved_Date'] ?? '');
    //--Get all raw bank response 
    $rawResponse = isset($_POST['rawResponse']) ? $_POST['rawResponse'] : '';
    $transactionsRaw = $_POST['transactions'] ?? '';

    // Transactions JSON Decode
    $transactions = !empty($transactionsRaw) ? json_decode($transactionsRaw, true) : [];

    if (empty($transactions) || !is_array($transactions)) {
        echo json_encode(['status' => 'error', 'message' => 'No transaction records found to process.']);
        exit;
    }

    //---Only For fin_payment_entry table
    $reassign_status     = '0';
    $confirmation_stage  = '11';
    $confirmation_status = '1';
    $isApprover = ['42', '43'];

    if (in_array($empid, $isApprover) && $empid == '43') {
        $frst_apprv      = $empid;
        $frst_apprv_date = $created_on;
        $sec_apprv       = '0';
        $sec_apprv_date  = '';
    } else {
        $frst_apprv      = '0';
        $frst_apprv_date = '';
        $sec_apprv       = $empid;
        $sec_apprv_date  = $created_on;
    }

    mysqli_begin_transaction($conn);

    try {

        $responseApiEscaped = mysqli_real_escape_string($conn, $rawResponse);

        foreach ($transactions as $txn) {
            $api_amount          = mysqli_real_escape_string($conn, $txn['amount']);
            $creditAccountId     = mysqli_real_escape_string($conn, $txn['creditAccountId']);
            $debitAccountId      = mysqli_real_escape_string($conn, $txn['debitAccountId']);
            $externalReferenceId = mysqli_real_escape_string($conn, $txn['externalReferenceId'] ?? '');
            $ifscCode            = mysqli_real_escape_string($conn, $txn['ifscCode'] ?? '');
            $recRefId            = mysqli_real_escape_string($conn, $txn['recRefId'] ?? '');
            $bankStatus          = mysqli_real_escape_string($conn, $txn['status'] ?? '');
            $systemReferenceId   = mysqli_real_escape_string($conn, $txn['systemReferenceId'] ?? '');
            $txnRefNo            = mysqli_real_escape_string($conn, $txn['txnRefNo']);
            $TxnType             = mysqli_real_escape_string($conn, $txn['TxnType']); //-- it gives like (NEFT)
            $txnType_code        = mysqli_real_escape_string($conn, $txn['txnType']);  //-- it gives like (N06) in code formate

            $api_Benename = mysqli_real_escape_string($conn, $txn['Benename']);
            $Nrtv       = mysqli_real_escape_string($conn, $txn['Nrtv']);
            $trnsStatus = mysqli_real_escape_string($conn, $txn['trnsStatus'] ?? '');
            $reason     = mysqli_real_escape_string($conn, $txn['reason'] ?? '');

            //--AND id = '$rowId' this is for single wise 
            if ($bankStatus === 'COMPLETED') {

                $allpayupqr = mysqli_query($conn, "UPDATE `fin_online_payment_details` SET `status_code`='" . $bankStatus . "', `status_description`='" . $systemReferenceId . "',`last_updated`='" . $Approved_Date . "',`mode_of_payment`='Online' WHERE `batch_num`='$batchRequestId' AND `debit_account`='$debitAccountId' AND `customer_refnum`='$txnRefNo' AND id = '$rowId'");
                if (!$allpayupqr) {
                    throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($conn));
                }

                //--- History table 
                $insertQuery = mysqli_query($conn, "INSERT INTO `fin_online_payment_details_canara`(`onlinepay_id`, `BatchRequestID`, `ExternalReferenceNo`, `batchReferenceNo`, `referenceNumber`, `TRANSACTION_REF_NO`, `amount` , `TotAmt`, `TxnCnt`, `Initiated_By`, `Initiated_Date`, `Approved_By`, `Approved_Date`, `creditAccountId`, `debitAccountId`, `externalReferenceId`, `ifscCode`, `recRefId`, `TxnType`, `txnType_code`, `Benename`, `Nrtv`, `rdesc`, `Status`, `status_code`, `all_api_response`, `created_by`, `created_at`, `type`) VALUES ('$rowId','$batchRequestId','$externalReferenceId','','$recRefId','$systemReferenceId','$api_amount','$TotAmt','$TxnCnt','$Initiated_By','$Initiated_Date','$Approved_By','$Approved_Date','$creditAccountId','$debitAccountId','$externalReferenceId','$ifscCode','$recRefId','$TxnType','$txnType_code','$api_Benename','$Nrtv','$reason','$trnsStatus','$bankStatus','$responseApiEscaped','$empid','$created_on','2')");

                if (!$insertQuery) {
                    throw new Exception('fin_online_payment_details_canara table Insert Data failed: ' . mysqli_error($conn));
                }

                //--- Fetch transaction details of fin_online_payment_details table
                $ledgerdetaisl = mysqli_query($conn, "SELECT `id`,`request_num`,`request_number`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account`,`IBLRefNo`,`status_code`,`status_description` FROM `fin_online_payment_details` WHERE `batch_num`='$batchReqstMain_Id' AND `debit_account`='$debitAccountId' AND `customer_refnum`='$txnRefNo' AND id = '$rowId' ");
                if (!$ledgerdetaisl || mysqli_num_rows($ledgerdetaisl) == 0) {
                    throw new Exception('Transaction record not found for customer_refnum: ' . $txnRefNo);
                }
                $leddett = mysqli_fetch_object($ledgerdetaisl);

                $primary_onlineId  = $leddett->id; //--primary id of fin_online_payment_details table 
                $request_num       = $leddett->request_num; // fin_patty_cash_request (id)
                $request_for       = $leddett->request_for;
                $bene_ficiary_name = $leddett->bene_ficiary_name;
                $organisation_id   = $leddett->organisation_id;
                $transaction_date  = $leddett->transaction_date;
                $request_amount    = $leddett->request_amount;
                $debit_account     = $leddett->debit_account;
                $request_number    = $leddett->request_number;

                $bankid = getDtls($conn, 'typeto_name', 'fin_dyanamic_maping', 'ac_no', $debitAccountId);

                //--- Only proceed if Success 
                if ($bankStatus === 'COMPLETED' && !empty($batchRequestId)) {
                    $detaisl = mysqli_query($conn, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $request_number . "'");
                    $detais2 = mysqli_query($conn, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $request_number . "'");

                    if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {

                        // ===== Petty Cash =====
                        if ($request_for == 'petty_cash' || $request_for == 'Petty_Cash') {
                            $expdetaisl = mysqli_query($conn, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '" . $request_num . "'");
                            if (!$expdetaisl || mysqli_num_rows($expdetaisl) == 0) throw new Exception('Petty_Cash request not found');

                            $exdett  = mysqli_fetch_object($expdetaisl);
                            $req_num = $exdett->unique_id;
                            $req_for = $exdett->payment_creditor;
                            $sub_project_id = $exdett->subprj_id;

                            $finbankingimport = mysqli_query($conn, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debitAccountId','online','$api_amount','$api_Benename','online payment','','1','1')");
                            if (!$finbankingimport) throw new Exception('Banking import failed (Petty_Cash): ' . mysqli_error($conn));

                            $lstid = mysqli_insert_id($conn);

                            $finpaymententry = mysqli_query($conn, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`confirmation_stage`, `confirmation_status`,`status`,`remarks`,`reassign_status`) VALUES ('$systemReferenceId','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$api_Benename','1','2', '$frst_apprv', '$sec_apprv','$frst_apprv_date','$sec_apprv_date','$confirmation_stage','$confirmation_status','1','online payment','$reassign_status')");

                            if (!$finpaymententry) throw new Exception('Payment entry failed canara (Petty_Cash): ' . mysqli_error($conn));

                            $lastid    = mysqli_insert_id($conn);
                            $othrhead  = $exdett->head;
                            $prjid     = $exdett->prj_id;
                            $subprj_id = $exdett->subprj_id;
                            $particlr  = $exdett->payment_creditor;

                            $finpaymentdetails = mysqli_query($conn, "INSERT INTO `fin_payment_patty_cash_entry` (`payment_id`, `pay_rqst_id`, `othrhd`,`prj_name`,`sprj_name`,`particlr`,`other_charges_id`,`other_charge_amt`, `transctn_for_othr`, `proj_id`,`subproj_id`,`unitnm_id`, `othr_req_amt`, `paid_othr_amt`, `status`, `created_at`) VALUES ('$lastid','$request_num','$othrhead','$prjid','$subprj_id','$particlr','','','','','','','$api_amount','$api_amount','1','$created_on')");

                            if (!$finpaymentdetails) throw new Exception('Payment details failed, fin_payment_patty_cash_entry Table (Petty_Cash): ' . mysqli_error($conn));

                            $trail_entry = mysqli_query($conn, "INSERT INTO `fin_all_payment_petty_cash_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`status_code`,`status_desc`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($systemReferenceId)','$request_for','$bankStatus','Online payment($systemReferenceId)','$created_on')");

                            if (!$trail_entry) throw new Exception('Trail entry failed (Petty_Cash): ' . mysqli_error($conn));
                        } else {
                            throw new Exception('Unknown request type: ' . $request_for);
                        }
                    }
                }
            } else {
                //Fail Part
                $allpayupqr = mysqli_query($conn, "UPDATE `fin_online_payment_details` SET `status_code`='" . $bankStatus . "', `status_description`='" . $systemReferenceId . "',`last_updated`='" . $Approved_Date . "',`mode_of_payment`='Online' WHERE `batch_num`='$batchRequestId' AND `debit_account`='$debitAccountId' AND `customer_refnum`='$txnRefNo' ");
                if (!$allpayupqr) {
                    throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($conn));
                }

                //--- History table 
                $insertQuery = mysqli_query($conn, "INSERT INTO `fin_online_payment_details_canara`(`onlinepay_id`, `BatchRequestID`, `ExternalReferenceNo`, `batchReferenceNo`, `referenceNumber`, `TRANSACTION_REF_NO`, `amount` , `TotAmt`, `TxnCnt`, `Initiated_By`, `Initiated_Date`, `Approved_By`, `Approved_Date`, `creditAccountId`, `debitAccountId`, `externalReferenceId`, `ifscCode`, `recRefId`, `TxnType`, `txnType_code`, `Benename`, `Nrtv`, `rdesc`, `Status`, `status_code`, `all_api_response`, `created_by`, `created_at`, `type`) VALUES ('$rowId','$batchRequestId','$externalReferenceId','','$recRefId','$systemReferenceId','$api_amount','$TotAmt','$TxnCnt','$Initiated_By','$Initiated_Date','$Approved_By','$Approved_Date','$creditAccountId','$debitAccountId','$externalReferenceId','$ifscCode','$recRefId','$TxnType','$txnType_code','$api_Benename','$Nrtv','$reason','$trnsStatus','$bankStatus','$responseApiEscaped','$empid','$created_on','2')");

                if (!$insertQuery) {
                    throw new Exception('fin_online_payment_details_canara table Insert Data failed: ' . mysqli_error($conn));
                }
            }
        }
        // Commit only once after all transactions succeed
        mysqli_commit($conn);
        echo json_encode(['status' => 'success', 'message' => 'Ledger updated successfully.']);
    } catch (Exception $e) {
        //---Rollback if any query fails
        mysqli_rollback($conn);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

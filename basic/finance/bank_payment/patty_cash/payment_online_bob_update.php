<?php
require_once('../../../config.php');
global $con;
$conn = $con; // DB Connection used $conn to prevent error line due to $con

$empid      = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');

date_default_timezone_set("Asia/Calcutta"); //- for time zone

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}


if (isset($_POST['action']) && $_POST['action'] == 'bob_action' && isset($_POST['clientCode'])) {
    $statusDesc = $_POST['statusDesc'];
    $errorDesc = $_POST['errorDesc'];
    $clientCode = $_POST['clientCode'];
    $errorCode = $_POST['errorCode'];
    $custRef = $_POST['custRef'];
    $status = $_POST['status'];
    $transaction_date = $_POST['dateTime'];
    $cmsRef = $_POST['cmsRef'];
    $lastid = $_POST['lastid'];
    $recordid = $_POST['recordid'];
    $date = date('Y-m-d');

    // Update In Payment Approval Table
    $allpayupqr = mysqli_query($conn, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '" . $cmsRef . "', `pending_code` = '', `pending_status` = '" . $statusDesc . "', `last_updated` = '" . $date . "', `transaction_date` = '" . $transaction_date . "' WHERE `customer_refnum` = '" . $custRef . "' AND `request_num` = '" . $recordid . "'");
    //---UPDATE history in Bank of baroda
    $get_dtls = mysqli_query($conn, "SELECT `id`,`request_date` FROM `fin_online_payment_details` WHERE `request_num`='$recordid' AND `customer_refnum`='$custRef' ");
    if (mysqli_num_rows($get_dtls) > 0) {
        $ftch = mysqli_fetch_object($get_dtls);
        $rowid = $ftch->id;
    } else {
        $rowid = '';
    }

    $debitAccount      = '';
    $beneId            = '';
    $otherEnrichment5  = '';
    $otherEnrichment3  = '';
    $otherEnrichment4  = '';
    $beneAddress       = '';
    $beneBankDetails   = '';
    $paymentType       = '';
    $ddNo              = '';
    $beneName          = '';
    $benebankIFSC      = '';
    $valDate           = $date;
    $additionalInfo5   = '';
    $additionalInfo4   = '';
    $additionalInfo3   = '';
    $additionalInfo2   = '';
    $additionalInfo1   = '';
    $accName           = '';
    $drAmt             = '';
    $crditAccount      = '';
    $debitNarratation  = '';
    $otherEnrichment1  = '';
    $otherEnrichment2  = '';
    $clientCode        = '';
    $bankRef           = '';

    $insertQuery = mysqli_query($conn, "INSERT INTO `fin_online_payment_details_bob` (`onlinepay_id`,`dateTime`,`debitAccount`,`beneId`,`otherEnrichment5`,`errorCode`,`otherEnrichment3`,`otherEnrichment4`,`beneAddress`,`beneBankDetails`,`paymentType`,`ddNo`,`beneName`,`benebankIFSC`,`valDate`,`bankRef`,`additionalInfo5`,`additionalInfo4`,`additionalInfo3`,`additionalInfo2`,`statusDesc`,`additionalInfo1`,`errorDesc`,`accName`,`drAmt`,`crditAccount`,`cmsRef`,`debitNarratation`,`otherEnrichment1`,`otherEnrichment2`,`clientCode`,`customer_refnum`,`status_code`,`created_at`,`created_by`,`type`) VALUES ('$rowid','$transaction_date','$debitAccount','$beneId','$otherEnrichment5','$errorCode','$otherEnrichment3','$otherEnrichment4','$beneAddress','$beneBankDetails','$paymentType','$ddNo','$beneName','$benebankIFSC','$valDate','$bankRef','$additionalInfo5','$additionalInfo4','$additionalInfo3','$additionalInfo2','$statusDesc','$additionalInfo1','$errorDesc','$accName','$drAmt','$crditAccount','$cmsRef','$debitNarratation','$otherEnrichment1','$otherEnrichment2','$clientCode','$custRef','$status','$created_on','$empid','1')");
    //end
    if ($allpayupqr && $insertQuery) {
        echo 1;
    } else {
        echo 2;
    }
}

//================ Update Status ==============
if ($_POST['parameter'] == 'updatestatus_Bob') {

    $rowid            = $_POST['rowid'];
    $dateTime         = $_POST['dateTime'];
    $debitAccount     = $_POST['debitAccount'];
    $beneId           = $_POST['beneId'];
    $otherEnrichment5 = $_POST['otherEnrichment5'];
    $errorCode        = $_POST['errorCode'];
    $otherEnrichment3 = $_POST['otherEnrichment3'];
    $otherEnrichment4 = $_POST['otherEnrichment4'];
    $beneAddress      = $_POST['beneAddress'];
    $beneBankDetails  = $_POST['beneBankDetails'];
    $paymentType      = $_POST['paymentType'];
    $ddNo             = $_POST['ddNo'];
    $beneName         = $_POST['beneName'];
    $benebankIFSC     = $_POST['benebankIFSC'];
    $valDate          = $_POST['valDate'];
    $bankRef          = $_POST['bankRef'];
    $additionalInfo5  = $_POST['additionalInfo5'];
    $additionalInfo4  = $_POST['additionalInfo4'];
    $additionalInfo3  = $_POST['additionalInfo3'];
    $additionalInfo2  = $_POST['additionalInfo2'];
    $statusDesc       = $_POST['statusDesc'];
    $additionalInfo1  = $_POST['additionalInfo1'];
    $errorDesc        = $_POST['errorDesc'];
    $accName          = $_POST['accName'];
    $drAmt            = $_POST['drAmt'];
    $crditAccount     = $_POST['crditAccount'];
    $cmsRef           = $_POST['cmsRef']; //-- IBLRefNo column
    $debitNarratation = $_POST['debitNarratation'];
    $otherEnrichment1 = $_POST['otherEnrichment1'];
    $otherEnrichment2 = $_POST['otherEnrichment2'];
    $clientCode       = $_POST['clientCode'];
    $customer_refnum  = $_POST['custRef'];
    $status_code      = $_POST['status'];

    $currntdate = date('Y-m-d');
    $responsedate = !empty($valDate) ? $valDate : $currntdate;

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

    // Note: The cmsRef value is stored in the fin_online_payment_details table in the IBLRefNo column.
    mysqli_begin_transaction($conn);

    try {
        if ($status_code == 'F' || $status_code == 'R') {
            //--- Update fin_online_payment_details table
            $allpayupqr = mysqli_query($conn, "UPDATE `fin_online_payment_details` SET `last_updated`='$created_on',`mode_of_payment`='online',`status_code`='$status_code',`status_description`='$statusDesc',`bankRef`='$bankRef',`type_of`='1' WHERE `id`='$rowid' AND `customer_refnum`='$customer_refnum' ");

            if (!$allpayupqr) {
                throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($conn));
            }

            $insertQuery = mysqli_query($conn, "INSERT INTO `fin_online_payment_details_bob` (`onlinepay_id`,`dateTime`,`debitAccount`,`beneId`,`otherEnrichment5`,`errorCode`,`otherEnrichment3`,`otherEnrichment4`,`beneAddress`,`beneBankDetails`,`paymentType`,`ddNo`,`beneName`,`benebankIFSC`,`valDate`,`bankRef`,`additionalInfo5`,`additionalInfo4`,`additionalInfo3`,`additionalInfo2`,`statusDesc`,`additionalInfo1`,`errorDesc`,`accName`,`drAmt`,`crditAccount`,`cmsRef`,`debitNarratation`,`otherEnrichment1`,`otherEnrichment2`,`clientCode`,`customer_refnum`,`status_code`,`created_at`,`created_by`) VALUES ('$rowid','$dateTime','$debitAccount','$beneId','$otherEnrichment5','$errorCode','$otherEnrichment3','$otherEnrichment4','$beneAddress','$beneBankDetails','$paymentType','$ddNo','$beneName','$benebankIFSC','$valDate','$bankRef','$additionalInfo5','$additionalInfo4','$additionalInfo3','$additionalInfo2','$statusDesc','$additionalInfo1','$errorDesc','$accName','$drAmt','$crditAccount','$cmsRef','$debitNarratation','$otherEnrichment1','$otherEnrichment2','$clientCode','$customer_refnum','$status_code','$created_on','$empid')");

            if (!$insertQuery) {
                throw new Exception('fin_online_payment_details_bob table Insert Data failed: ' . mysqli_error($conn));
            }

            // ALL SUCCESS then COMMIT
            mysqli_commit($conn);
            echo 2;
        } else if ($status_code == 'S') {
            //--- Update fin_online_payment_details table
            $allpayupqr = mysqli_query($conn, "UPDATE `fin_online_payment_details` SET `last_updated`='$created_on',`mode_of_payment`='online',`status_code`='$status_code',`status_description`='$statusDesc',`bankRef`='$bankRef',`type_of`='1' WHERE `id`='$rowid' AND `customer_refnum`='$customer_refnum' ");

            if (!$allpayupqr) {
                throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($conn));
            }

            $insertQuery = mysqli_query($conn, "INSERT INTO `fin_online_payment_details_bob` (`onlinepay_id`,`dateTime`,`debitAccount`,`beneId`,`otherEnrichment5`,`errorCode`,`otherEnrichment3`,`otherEnrichment4`,`beneAddress`,`beneBankDetails`,`paymentType`,`ddNo`,`beneName`,`benebankIFSC`,`valDate`,`bankRef`,`additionalInfo5`,`additionalInfo4`,`additionalInfo3`,`additionalInfo2`,`statusDesc`,`additionalInfo1`,`errorDesc`,`accName`,`drAmt`,`crditAccount`,`cmsRef`,`debitNarratation`,`otherEnrichment1`,`otherEnrichment2`,`clientCode`,`customer_refnum`,`status_code`,`created_at`,`created_by`) VALUES ('$rowid','$dateTime','$debitAccount','$beneId','$otherEnrichment5','$errorCode','$otherEnrichment3','$otherEnrichment4','$beneAddress','$beneBankDetails','$paymentType','$ddNo','$beneName','$benebankIFSC','$valDate','$bankRef','$additionalInfo5','$additionalInfo4','$additionalInfo3','$additionalInfo2','$statusDesc','$additionalInfo1','$errorDesc','$accName','$drAmt','$crditAccount','$cmsRef','$debitNarratation','$otherEnrichment1','$otherEnrichment2','$clientCode','$customer_refnum','$status_code','$created_on','$empid')");

            if (!$insertQuery) {
                throw new Exception('fin_online_payment_details_bob table Insert Data failed: ' . mysqli_error($conn));
            }

            //--- Fetch transaction details of fin_online_payment_details table
            $ledgerdetaisl = mysqli_query($conn, "SELECT `request_num`,`request_number`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account`,`IBLRefNo`,`status_code`,`status_description` FROM `fin_online_payment_details` WHERE IBLRefNo = '" . $cmsRef . "'");

            if (!$ledgerdetaisl || mysqli_num_rows($ledgerdetaisl) == 0) {
                throw new Exception('Transaction record not found for IBLRefNo: ' . $cmsRef);
            }

            $leddett = mysqli_fetch_object($ledgerdetaisl);

            $request_num       = $leddett->request_num; //vendor fin_all_payment_request (pay_request_id)
            $request_for       = $leddett->request_for;
            $bene_ficiary_name = $leddett->bene_ficiary_name;
            $organisation_id   = $leddett->organisation_id;
            $transaction_date  = $leddett->transaction_date;
            $request_amount    = $leddett->request_amount;
            $debit_account     = $leddett->debit_account;
            $request_number    = $leddett->request_number;

            $bankid = getDtls($conn, 'typeto_name', 'fin_dyanamic_maping', 'ac_no', $debit_account);

            //--- Only proceed if Success //-iblrefno or cmsRef
            if (
                $_POST['parameter'] == 'updatestatus_Bob' &&
                $status_code == 'S' &&
                !empty($cmsRef)
            ) {
                $detaisl = mysqli_query($conn, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $request_number . "'");
                $detais2 = mysqli_query($conn, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $request_number . "'");

                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {

                    // ===== Petty Cash =====
                    if ($request_for == 'petty_cash' || $request_for == 'Petty_Cash') {
                        $expdetaisl = mysqli_query($conn, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '" . $request_num . "'");

                        if (!$expdetaisl || mysqli_num_rows($expdetaisl) == 0) throw new Exception('Others request not found');

                        $exdett   = mysqli_fetch_object($expdetaisl);
                        $req_num = $exdett->unique_id;
                        $req_for = $exdett->payment_creditor;
                        $sub_project_id = $exdett->subprj_id;

                        $finbankingimport = mysqli_query($conn, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");

                        if (!$finbankingimport) throw new Exception('Banking import failed (Others): ' . mysqli_error($conn));

                        $lstid = mysqli_insert_id($conn);
                        $finpaymententry = mysqli_query($conn, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`confirmation_stage`, `confirmation_status`,`status`,`remarks`,`reassign_status`) VALUES ('$customer_refnum','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '$frst_apprv', '$sec_apprv','$frst_apprv_date','$sec_apprv_date','$confirmation_stage','$confirmation_status','1','online payment','$reassign_status')");

                        if (!$finpaymententry) throw new Exception('Payment entry failed, fin_payment_entry table (Petty_Cash): ' . mysqli_error($conn));

                        $lastid    = mysqli_insert_id($conn);
                        $othrhead  = $exdett->head;
                        $prjid     = $exdett->prj_id;
                        $subprj_id = $exdett->subprj_id;
                        $particlr  = $exdett->payment_creditor;

                        $finpaymentdetails = mysqli_query($conn, "INSERT INTO `fin_payment_patty_cash_entry` (`payent_id`, `pay_rqst_id`, `othrhd`,`prj_name`,`sprj_name`,`particlr`,`other_charges_id`,`other_charge_amt`, `transctn_for_othr`, `proj_id`,`subproj_id`,`unitnm_id`, `othr_req_amt`, `paid_othr_amt`, `status`,`created_at`) VALUES ('$lastid','$request_num','$othrhead','$prjid','$subprj_id','$particlr','','','','','','','$request_amount','$request_amount','1','$created_on')");

                        if (!$finpaymentdetails) throw new Exception('Payment details failed, fin_payment_patty_cash_entry Table (Petty_Cash): ' . mysqli_error($conn));

                        $trail_entry = mysqli_query($conn, "INSERT INTO `fin_all_payment_petty_cash_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`status_code`,`status_desc`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($statusDesc)','$request_for','$status_code','$statusDesc','$created_on')");
                        if (!$trail_entry) throw new Exception('Trail entry failed (Others): ' . mysqli_error($conn));
                    } else {
                        throw new Exception('Unknown request type: ' . $request_for);
                    }

                    // ALL SUCCESS then COMMIT
                    mysqli_commit($conn);
                    echo 1;
                } else {
                    mysqli_commit($conn);
                    echo "Request number $request_number is already assigned.";
                }
            }
        } else {
            //--- Update fin_online_payment_details table
            $allpayupqr = mysqli_query($conn, "UPDATE `fin_online_payment_details` SET `last_updated`='$created_on',`mode_of_payment`='online',`status_code`='$status_code',`status_description`='$statusDesc',`bankRef`='$bankRef',`type_of`='1' WHERE `id`='$rowid' AND `customer_refnum`='$customer_refnum' ");

            if (!$allpayupqr) {
                throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($conn));
            }

            $insertQuery = mysqli_query($conn, "INSERT INTO `fin_online_payment_details_bob` (`onlinepay_id`,`dateTime`,`debitAccount`,`beneId`,`otherEnrichment5`,`errorCode`,`otherEnrichment3`,`otherEnrichment4`,`beneAddress`,`beneBankDetails`,`paymentType`,`ddNo`,`beneName`,`benebankIFSC`,`valDate`,`bankRef`,`additionalInfo5`,`additionalInfo4`,`additionalInfo3`,`additionalInfo2`,`statusDesc`,`additionalInfo1`,`errorDesc`,`accName`,`drAmt`,`crditAccount`,`cmsRef`,`debitNarratation`,`otherEnrichment1`,`otherEnrichment2`,`clientCode`,`customer_refnum`,`status_code`,`created_at`,`created_by`) VALUES ('$rowid','$dateTime','$debitAccount','$beneId','$otherEnrichment5','$errorCode','$otherEnrichment3','$otherEnrichment4','$beneAddress','$beneBankDetails','$paymentType','$ddNo','$beneName','$benebankIFSC','$valDate','$bankRef','$additionalInfo5','$additionalInfo4','$additionalInfo3','$additionalInfo2','$statusDesc','$additionalInfo1','$errorDesc','$accName','$drAmt','$crditAccount','$cmsRef','$debitNarratation','$otherEnrichment1','$otherEnrichment2','$clientCode','$customer_refnum','$status_code','$created_on','$empid')");

            if (!$insertQuery) {
                throw new Exception('fin_online_payment_details_bob table Insert Data failed: ' . mysqli_error($conn));
            }

            // ALL SUCCESS then COMMIT
            mysqli_commit($conn);
            echo 2;
        }
    } catch (Exception $e) {
        // ANY FAILURE,  ROLLBACK EVERYTHING
        mysqli_rollback($conn);
        echo 'error: ' . $e->getMessage();
    }
}

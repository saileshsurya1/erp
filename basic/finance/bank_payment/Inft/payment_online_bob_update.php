<?php
require_once('../../../config.php');
include('payfunction.php');
global $con;
function getDtlsTwo($con, $scrchfld2, $table2, $condition)
{
    $query = mysqli_query($con, "SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));
    while ($row = mysqli_fetch_object($query)) {
        $returnfld2 = $row->$scrchfld2;
    }
    return $returnfld2;
}

$created_on = date('Y-m-d H:i:s');
$empid = $_SESSION['ERP_SESS_ID'];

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
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '" . $cmsRef . "', `pending_code` = '', `pending_status` = '" . $statusDesc . "', `last_updated` = '" . $date . "', `transaction_date` = '" . $transaction_date . "' WHERE `customer_refnum` = '" . $custRef . "' AND `request_num` = '" . $recordid . "'");
    //---UPDATE history in Bank of baroda
    $get_dtls = mysqli_query($con, "SELECT `id`,`request_date` FROM `fin_online_payment_details` WHERE `request_num`='$recordid' AND `customer_refnum`='$custRef' ");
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

    $insertQuery = mysqli_query($con, "INSERT INTO `fin_online_payment_details_bob` (`onlinepay_id`,`dateTime`,`debitAccount`,`beneId`,`otherEnrichment5`,`errorCode`,`otherEnrichment3`,`otherEnrichment4`,`beneAddress`,`beneBankDetails`,`paymentType`,`ddNo`,`beneName`,`benebankIFSC`,`valDate`,`bankRef`,`additionalInfo5`,`additionalInfo4`,`additionalInfo3`,`additionalInfo2`,`statusDesc`,`additionalInfo1`,`errorDesc`,`accName`,`drAmt`,`crditAccount`,`cmsRef`,`debitNarratation`,`otherEnrichment1`,`otherEnrichment2`,`clientCode`,`customer_refnum`,`status_code`,`created_at`,`created_by`,`type`) VALUES ('$rowid','$transaction_date','$debitAccount','$beneId','$otherEnrichment5','$errorCode','$otherEnrichment3','$otherEnrichment4','$beneAddress','$beneBankDetails','$paymentType','$ddNo','$beneName','$benebankIFSC','$valDate','$bankRef','$additionalInfo5','$additionalInfo4','$additionalInfo3','$additionalInfo2','$statusDesc','$additionalInfo1','$errorDesc','$accName','$drAmt','$crditAccount','$cmsRef','$debitNarratation','$otherEnrichment1','$otherEnrichment2','$clientCode','$custRef','$status','$created_on','$empid','1')");
    //end
    if ($allpayupqr && $insertQuery) {
        echo 1;
    } else {
        echo 2;
    }
}
//================ Update Status ==============
$empid      = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');
date_default_timezone_set("Asia/Calcutta"); //- for time zone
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

    mysqli_begin_transaction($con);

    try {
        if ($status_code == 'F' || $status_code == 'R') {
            //--- Update fin_online_payment_details table
            $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `last_updated`='$created_on',`mode_of_payment`='online',`status_code`='$status_code',`status_description`='$statusDesc',`bankRef`='$bankRef',`type_of`='1' WHERE `id`='$rowid' AND `customer_refnum`='$customer_refnum' ");

            if (!$allpayupqr) {
                throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($con));
            }

            $insertQuery = mysqli_query($con, "INSERT INTO `fin_online_payment_details_bob` (`onlinepay_id`,`dateTime`,`debitAccount`,`beneId`,`otherEnrichment5`,`errorCode`,`otherEnrichment3`,`otherEnrichment4`,`beneAddress`,`beneBankDetails`,`paymentType`,`ddNo`,`beneName`,`benebankIFSC`,`valDate`,`bankRef`,`additionalInfo5`,`additionalInfo4`,`additionalInfo3`,`additionalInfo2`,`statusDesc`,`additionalInfo1`,`errorDesc`,`accName`,`drAmt`,`crditAccount`,`cmsRef`,`debitNarratation`,`otherEnrichment1`,`otherEnrichment2`,`clientCode`,`customer_refnum`,`status_code`,`created_at`,`created_by`) VALUES ('$rowid','$dateTime','$debitAccount','$beneId','$otherEnrichment5','$errorCode','$otherEnrichment3','$otherEnrichment4','$beneAddress','$beneBankDetails','$paymentType','$ddNo','$beneName','$benebankIFSC','$valDate','$bankRef','$additionalInfo5','$additionalInfo4','$additionalInfo3','$additionalInfo2','$statusDesc','$additionalInfo1','$errorDesc','$accName','$drAmt','$crditAccount','$cmsRef','$debitNarratation','$otherEnrichment1','$otherEnrichment2','$clientCode','$customer_refnum','$status_code','$created_on','$empid')");

            if (!$insertQuery) {
                throw new Exception('fin_online_payment_details_bob table Insert Data failed: ' . mysqli_error($con));
            }

            // ALL SUCCESS then COMMIT
            mysqli_commit($con);
            echo 2;
        } else if ($status_code == 'S') {
            //--- Update fin_online_payment_details table
            $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `last_updated`='$created_on',`mode_of_payment`='online',`status_code`='$status_code',`status_description`='$statusDesc',`bankRef`='$bankRef',`type_of`='1' WHERE `id`='$rowid' AND `customer_refnum`='$customer_refnum' ");

            if (!$allpayupqr) {
                throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($con));
            }

            $insertQuery = mysqli_query($con, "INSERT INTO `fin_online_payment_details_bob` (`onlinepay_id`,`dateTime`,`debitAccount`,`beneId`,`otherEnrichment5`,`errorCode`,`otherEnrichment3`,`otherEnrichment4`,`beneAddress`,`beneBankDetails`,`paymentType`,`ddNo`,`beneName`,`benebankIFSC`,`valDate`,`bankRef`,`additionalInfo5`,`additionalInfo4`,`additionalInfo3`,`additionalInfo2`,`statusDesc`,`additionalInfo1`,`errorDesc`,`accName`,`drAmt`,`crditAccount`,`cmsRef`,`debitNarratation`,`otherEnrichment1`,`otherEnrichment2`,`clientCode`,`customer_refnum`,`status_code`,`created_at`,`created_by`) VALUES ('$rowid','$dateTime','$debitAccount','$beneId','$otherEnrichment5','$errorCode','$otherEnrichment3','$otherEnrichment4','$beneAddress','$beneBankDetails','$paymentType','$ddNo','$beneName','$benebankIFSC','$valDate','$bankRef','$additionalInfo5','$additionalInfo4','$additionalInfo3','$additionalInfo2','$statusDesc','$additionalInfo1','$errorDesc','$accName','$drAmt','$crditAccount','$cmsRef','$debitNarratation','$otherEnrichment1','$otherEnrichment2','$clientCode','$customer_refnum','$status_code','$created_on','$empid')");

            if (!$insertQuery) {
                throw new Exception('fin_online_payment_details_bob table Insert Data failed: ' . mysqli_error($con));
            }

            //--- Fetch transaction details of fin_online_payment_details table
            $ledgerdetaisl = mysqli_query($con, "SELECT `request_num`,`request_number`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account`,`IBLRefNo`,`status_code`,`status_description` FROM `fin_online_payment_details` WHERE IBLRefNo = '" . $cmsRef . "'");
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
            $bankid = getDtls($con, 'typeto_name', 'fin_dyanamic_maping', 'ac_no', $debit_account);

            //--- Only proceed if Success //-iblrefno or cmsRef
            if ($_POST['parameter'] == 'updatestatus_Bob' && $status_code == 'S' && !empty($cmsRef)) {
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $request_number . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $request_number . "'");

                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    //============ Internal fund transfer ==========
                    if ($request_for == 'Bank Transfer') {
                        $iftdetails = mysqli_query($con, "SELECT * FROM `internal_fund_transfer` WHERE `id` = '" . $request_num . "'");
                        if (!$iftdetails || mysqli_num_rows($iftdetails) == 0) throw new Exception('Internal fund transfer request not found');

                        $iftres           = mysqli_fetch_object($iftdetails);
                        $req_num = $iftres->request_num;
                        $transfer_amt = $iftres->transfer_amt;
                        $attachments = $iftres->attachments;
                        $remark = $iftres->remark;

                        $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");

                        if (!$finbankingimport) throw new Exception('Banking import failed (Internal fund transfer): ' . mysqli_error($con));

                        $lstid  = mysqli_insert_id($con);

                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`confirmation_stage`, `confirmation_status`,`status`,`remarks`,`reassign_status`) VALUES ('$customer_refnum','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '$frst_apprv', '$sec_apprv','$frst_apprv_date','$sec_apprv_date','$confirmation_stage','$confirmation_status','1','online payment','$reassign_status')");
                        if (!$finpaymententry) throw new Exception('Payment entry failed (Internal fund transfer): ' . mysqli_error($con));

                        $lastid = mysqli_insert_id($con);

                        $currDate = date('Y-m-d H:i:s');
                        $fromResult = mysqli_fetch_assoc(mysqli_query($con, "
                                SELECT prjid, subprj_id, org_id, acc_name_id, bank_id
                                FROM internal_fund_transfer_details
                                WHERE parent_id='$request_num' AND type='FROM'
                            "));

                        $finpaymentdetails = mysqli_query($con, "
                                                    INSERT INTO fin_payment_entry_bank_trans
                                                    (
                                                       payent_id, org_nm, bnkaccnt, paid_amnt, bnktrn_remarks, created_by, created_on, req_num_id, request_number, type, project, sub_project, bankname, attch, other_charges_reason, othercharge, transfer_amt
                                                    )
                                                    VALUES
                                                    (
                                                        '$lastid',
                                                        '{$fromResult['org_id']}',
                                                        '{$fromResult['acc_name_id']}',
                                                        '$request_amount',
                                                        '$remark',
                                                        '$empid',
                                                        '$currDate',
                                                        '$request_num',
                                                        '$req_num',
                                                        'Debit',
                                                        '{$fromResult['prjid']}',
                                                        '{$fromResult['subprj_id']}',
                                                       '{$fromResult['bank_id']}',
                                                        '$attachments',
                                                        NULL,
                                                        NULL,
                                                        '$transfer_amt'
                                                    )");

                        if (!$finpaymentdetails) throw new Exception('Payment details failed (Internal Fund Transfer): ' . mysqli_error($con));

                        $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('2','$request_num','','$bankid','$empid','Online payment($statusDesc)','$request_for','$created_on')");
                        if (!$trail_entry) throw new Exception('Trail entry failed (Internal fund transfer): ' . mysqli_error($con));
                    }

                    // ALL SUCCESS then COMMIT
                    mysqli_commit($con);
                    echo 1;
                } else {
                    mysqli_commit($con);
                    echo "Request number $request_number is already assigned.";
                }
            }
        } else {
            //--- Update fin_online_payment_details table
            $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `last_updated`='$created_on',`mode_of_payment`='online',`status_code`='$status_code',`status_description`='$statusDesc',`bankRef`='$bankRef',`type_of`='1' WHERE `id`='$rowid' AND `customer_refnum`='$customer_refnum' ");

            if (!$allpayupqr) {
                throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($con));
            }

            $insertQuery = mysqli_query($con, "INSERT INTO `fin_online_payment_details_bob` (`onlinepay_id`,`dateTime`,`debitAccount`,`beneId`,`otherEnrichment5`,`errorCode`,`otherEnrichment3`,`otherEnrichment4`,`beneAddress`,`beneBankDetails`,`paymentType`,`ddNo`,`beneName`,`benebankIFSC`,`valDate`,`bankRef`,`additionalInfo5`,`additionalInfo4`,`additionalInfo3`,`additionalInfo2`,`statusDesc`,`additionalInfo1`,`errorDesc`,`accName`,`drAmt`,`crditAccount`,`cmsRef`,`debitNarratation`,`otherEnrichment1`,`otherEnrichment2`,`clientCode`,`customer_refnum`,`status_code`,`created_at`,`created_by`) VALUES ('$rowid','$dateTime','$debitAccount','$beneId','$otherEnrichment5','$errorCode','$otherEnrichment3','$otherEnrichment4','$beneAddress','$beneBankDetails','$paymentType','$ddNo','$beneName','$benebankIFSC','$valDate','$bankRef','$additionalInfo5','$additionalInfo4','$additionalInfo3','$additionalInfo2','$statusDesc','$additionalInfo1','$errorDesc','$accName','$drAmt','$crditAccount','$cmsRef','$debitNarratation','$otherEnrichment1','$otherEnrichment2','$clientCode','$customer_refnum','$status_code','$created_on','$empid')");

            if (!$insertQuery) {
                throw new Exception('fin_online_payment_details_bob table Insert Data failed: ' . mysqli_error($con));
            }

            // ALL SUCCESS then COMMIT
            mysqli_commit($con);
            echo 2;
        }
    } catch (Exception $e) {
        // ANY FAILURE,  ROLLBACK EVERYTHING
        mysqli_rollback($con);
        echo 'error: ' . $e->getMessage();
    }
}

<?php
require_once('../../../config.php');
include('payfunction.php');
global $con;
date_default_timezone_set("Asia/Calcutta"); //- for time zone
function getDtlsTwo($con, $scrchfld2, $table2, $condition)
{
    $query = mysqli_query($con, "SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));
    while ($row = mysqli_fetch_object($query)) {
        $returnfld2 = $row->$scrchfld2;
    }
    return $returnfld2;
}
$empid = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');
if ($_POST['parameter'] == 'updatestatusaxis' && isset($_POST['STATUSCODE']) && isset($_POST['STATUSDESC']) && isset($_POST['CUSTOMERREFNO'])) {
    $iblrefno      = $_POST['IBLREFNO'];
    $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
    $STATUSCODE    = $_POST['STATUSCODE'];
    $STATUSDESC    = $_POST['STATUSDESC'];
    $parameter     = $_POST['parameter'];
    $date          = date('Y-m-d');
    $update_code   = '';

    if ($parameter == 'updatestatusaxis') {
        $ROWID = $_POST['ROWID'];
    } else {
        $ROWID = '';
    }

    if (!empty($iblrefno)) {
        $update_code = ", `IBLRefNo` = '" . $iblrefno . "'";
    } else {
        $update_code = '';
    }
    $batchnumber  = $_POST['BATCHNUMBER'];
    $responsedate = $date = isset($_POST['RESPONSEDATE']) ? $_POST['RESPONSEDATE'] : $date;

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

    mysqli_begin_transaction($con);

    try {
        if ($STATUSCODE == 'PROCESSED') {
            $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='" . $STATUSCODE . "', `status_description`='" . $STATUSDESC . "',`last_updated`='" . $responsedate . "',`batch_num`='" . $batchnumber . "',`customer_refnum`='" . $CUSTOMERREFNO . "',`mode_of_payment`='Online' $update_code WHERE `id`='" . $ROWID . "'");
            if (!$allpayupqr) {
                throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($con));
            }

            //--- History table 
            $insertQuery = mysqli_query($con, "INSERT INTO `fin_online_payment_details_axis`(`onlinepay_id`, `customer_refnum`, `IBLRefNo`, `batch_num`, `status_code`, `status_description`, `responsedate`, `created_at`, `created_by`) VALUES ('$ROWID','$CUSTOMERREFNO','$iblrefno','$batchnumber','$STATUSCODE','$STATUSDESC','$responsedate','$created_on','$empid')");

            if (!$insertQuery) {
                throw new Exception('fin_online_payment_details_bob table Insert Data failed: ' . mysqli_error($con));
            }

            //--- Fetch transaction details of fin_online_payment_details table
            $ledgerdetaisl = mysqli_query($con, "SELECT `request_num`,`request_number`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account`,`IBLRefNo`,`status_code`,`status_description` FROM `fin_online_payment_details` WHERE IBLRefNo = '" . $iblrefno . "'");
            if (!$ledgerdetaisl || mysqli_num_rows($ledgerdetaisl) == 0) {
                throw new Exception('Transaction record not found for IBLRefNo: ' . $iblrefno);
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

            //--- Only proceed if Success //-iblrefno 
            if ($parameter == 'updatestatusaxis' && $STATUSCODE == 'PROCESSED' && !empty($iblrefno)) {
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $request_number . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $request_number . "'");

                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {

                    //============ Internal Fund Transfer ==========
                    if ($request_for == 'Bank Transfer') {
                        $iftdetails = mysqli_query($con, "SELECT * FROM `internal_fund_transfer` WHERE `id` = '" . $request_num . "'");
                        if (!$iftdetails || mysqli_num_rows($iftdetails) == 0) throw new Exception('Internal Fund Transfer request not found on this exp_payment_request table');

                        $iftres           = mysqli_fetch_object($iftdetails);
                        $req_num = $iftres->request_num;
                        $transfer_amt = $iftres->transfer_amt;
                        $attachments = $iftres->attachments;
                        $remark = $iftres->remark;

                        $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                        if (!$finbankingimport) throw new Exception('Banking import failed (Internal Fund Transfer): ' . mysqli_error($con));


                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`confirmation_stage`, `confirmation_status`,`status`,`remarks`,`reassign_status`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '$frst_apprv', '$sec_apprv','$frst_apprv_date','$sec_apprv_date','$confirmation_stage','$confirmation_status','1','online payment','$reassign_status')");
                        if (!$finpaymententry) throw new Exception('Payment entry failed (Internal Fund Transfer): ' . mysqli_error($con));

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

                        $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('2','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                        if (!$trail_entry) throw new Exception('Trail entry failed (Internal Fund Transfer): ' . mysqli_error($con));
                    } else {
                        throw new Exception('Unknown request type: ' . $request_for);
                    }

                    // ALL SUCCESS then COMMIT
                    mysqli_commit($con);
                    echo 1;
                } else {
                    mysqli_commit($con);
                    echo "Request number $request_number is already assigned.";
                }
            } else {
                mysqli_commit($con);
                echo 'only_update_main_table';
            }
        } else {
            // fail part
            $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='" . $STATUSCODE . "', `status_description`='" . $STATUSDESC . "',`last_updated`='" . $responsedate . "',`batch_num`='" . $batchnumber . "',`customer_refnum`='" . $CUSTOMERREFNO . "',`mode_of_payment`='Online' $update_code WHERE `id`='" . $ROWID . "'");
            if (!$allpayupqr) {
                throw new Exception('fin_online_payment_details table update failed: ' . mysqli_error($con));
            }

            //--- History table 
            $insertQuery = mysqli_query($con, "INSERT INTO `fin_online_payment_details_axis`(`onlinepay_id`, `customer_refnum`, `IBLRefNo`, `batch_num`, `status_code`, `status_description`, `responsedate`, `created_at`, `created_by`) VALUES ('$ROWID','$CUSTOMERREFNO','$iblrefno','$batchnumber','$STATUSCODE','$STATUSDESC','$responsedate','$created_on','$empid')");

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

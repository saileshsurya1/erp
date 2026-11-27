<?php
require_once('../../../config.php');
global $con;
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}

date_default_timezone_set("Asia/Calcutta"); //- for time zone

$empid = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');
if (
    $_POST['parameter'] == 'updatestatusaxis' &&
    isset($_POST['STATUSCODE']) &&
    isset($_POST['STATUSDESC']) &&
    isset($_POST['CUSTOMERREFNO'])
) {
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
            if (
                $parameter == 'updatestatusaxis' &&
                $STATUSCODE == 'PROCESSED' &&
                !empty($iblrefno)
            ) {
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $request_number . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $request_number . "'");

                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {

                    // ===== Petty Cash =====
                    if ($request_for == 'petty_cash' || $request_for == 'Petty_Cash') {
                        $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '" . $request_num . "'");
                        if (!$expdetaisl || mysqli_num_rows($expdetaisl) == 0) throw new Exception('Petty_Cash request not found');

                        $exdett  = mysqli_fetch_object($expdetaisl);
                        $req_num = $exdett->unique_id;
                        $req_for = $exdett->payment_creditor;
                        $sub_project_id = $exdett->subprj_id;

                        $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");

                        if (!$finbankingimport) throw new Exception('Banking import failed axis (Petty_Cash): ' . mysqli_error($con));

                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`confirmation_stage`, `confirmation_status`,`status`,`remarks`,`reassign_status`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '$frst_apprv', '$sec_apprv','$frst_apprv_date','$sec_apprv_date','$confirmation_stage','$confirmation_status','1','online payment','$reassign_status')");

                        if (!$finpaymententry) throw new Exception('Payment entry failed axis (Petty_Cash): ' . mysqli_error($con));

                        $lastid    = mysqli_insert_id($con);
                        $othrhead  = $exdett->head;
                        $prjid     = $exdett->prj_id;
                        $subprj_id = $exdett->subprj_id;
                        $particlr  = $exdett->payment_creditor;

                        $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_patty_cash_entry` (`payment_id`, `pay_rqst_id`, `othrhd`,`prj_name`,`sprj_name`,`particlr`,`other_charges_id`,`other_charge_amt`, `transctn_for_othr`, `proj_id`,`subproj_id`,`unitnm_id`, `othr_req_amt`, `paid_othr_amt`, `status`, `created_at`) VALUES ('$lastid','$request_num','$othrhead','$prjid','$subprj_id','$particlr','','','','','','','$request_amount','$request_amount','1', '$created_on')");

                        if (!$finpaymentdetails) throw new Exception('Payment details failed, fin_payment_patty_cash_entry Table (Petty_Cash): ' . mysqli_error($con));

                        $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_petty_cash_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`status_code`,`status_desc`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$STATUSCODE','$STATUSDESC','$created_on')");
                        if (!$trail_entry) throw new Exception('Trail entry failed (Others): ' . mysqli_error($con));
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

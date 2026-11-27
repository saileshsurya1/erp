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

if (isset($_POST['iblrefno']) && isset($_POST['lastinsertid'])) {
    $iblrefno = $_POST['iblrefno'];
    $recordid = $_POST['recordid'];
    $lastinsertid = $_POST['lastinsertid'];
    $statuscode = $_POST['statuscode'];
    $statusdesc = $_POST['statusdesc'];
    $customerrefnum = $_POST['customerrefnum'];
    $MakerId = $_POST['MakerId'];
    $CheckerId = $_POST['CheckerId'];
    $formatted_date = $_POST['transaction_date'];
    $transaction_date = date('Y-m-d', strtotime($formatted_date));
    //$date = date('m/d/Y h:i:s', time());
    $date = date('Y-m-d');

    // Begin Transaction
    mysqli_begin_transaction($con);
    try {
        // Update In Payment Approval Table

        //$allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo`='".$iblrefno."', `pending_code`='".$statuscode."', `pending_status`='".$statusdesc."',`last_updated`='".$date."' AND `customer_refnum` = '".$customerrefnum."'AND `transaction_date` = '".$transaction_date."'AND `makerid` = '".$MakerId."'AND `checkid` = '".$CheckerId."' WHERE `id`='".$lastinsertid."' AND `request_num` = '".$recordid."'");

        $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '" . $iblrefno . "', `pending_code` = '" . $statuscode . "', `pending_status` = '" . $statusdesc . "', `last_updated` = '" . $date . "', `customer_refnum` = '" . $customerrefnum . "', `transaction_date` = '" . $transaction_date . "', `makerid` = '" . $MakerId . "', `checkid` = '" . $CheckerId . "' WHERE `id` = '" . $lastinsertid . "' AND `request_num` = '" . $recordid . "'");
        if (!$allpayupqr) {
            throw new Exception("Failed to update fin_online_payment_details for Petty Payment");
        }

        // Commit Transaction if all queries succeeded
        mysqli_commit($con);
        echo 1;
        exit;
    } catch (Exception $e) {
        // Rollback Transaction on any failure
        mysqli_rollback($con);
        echo 2;
        exit;
    }
}


$empid = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');

if (
    isset($_POST['parameter']) &&
    $_POST['parameter'] == 'updatestatus' &&
    isset($_POST['STATUSCODE']) &&
    isset($_POST['STATUSDESC'])
) {
    $iblrefno = $_POST['IBLREFNO'];
    $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
    $STATUSCODE = $_POST['STATUSCODE'];
    $STATUSDESC = $_POST['STATUSDESC'];
    $date = date('Y-m-d');

    // Begin Transaction
    mysqli_begin_transaction($con);

    try {
        // Update In Payment Approval Table
        $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='" . $STATUSCODE . "', `status_description`='" . $STATUSDESC . "',`last_updated`='" . $date . "',`customer_refnum`='" . $CUSTOMERREFNO . "',`mode_of_payment`='Online' WHERE `IBLRefNo`='" . $iblrefno . "'");

        if (!$allpayupqr) {
            throw new Exception("Failed to update fin_online_payment_details");
        }

        $ledgerdetaisl = mysqli_query($con, "SELECT `request_num`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account`,`IBLRefNo`,`status_code`,`status_description` FROM `fin_online_payment_details` WHERE IBLRefNo = '" . $iblrefno . "'");
        $leddett = mysqli_fetch_object($ledgerdetaisl);

        $request_num = $leddett->request_num; //vendor fin_all_payment_request (pay_request_id)
        $request_for = $leddett->request_for;
        $bene_ficiary_name = $leddett->bene_ficiary_name;
        $organisation_id = $leddett->organisation_id;
        $transaction_date = $leddett->transaction_date;
        $request_amount = $leddett->request_amount;
        $debit_account = $leddett->debit_account;

        $bankid = getDtls($con, 'typeto_name', 'fin_dyanamic_maping', 'ac_no', $debit_account);

        // if (
        //     ($STATUSCODE == 'Success' && $STATUSCODE == 'S') ||
        //     ($STATUSCODE == 'Success' && $STATUSCODE == 'E') ||
        //     ($STATUSCODE != 'Expired' && $STATUSCODE == 'J')
        // ) {
        if (
            ($STATUSCODE == 'Success')||
            ($STATUSCODE != 'Expired')
        ) {
            if ($request_for == 'petty_cash' || $request_for == 'Petty_Cash') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->unique_id;
                $req_for = $exdett->payment_creditor;
                $sub_project_id = $exdett->subprj_id;

                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");

                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {

                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");

                    if (!$finbankingimport) {
                        throw new Exception("Failed to insert fin_banking_imports");
                    }

                    $lstid = mysqli_insert_id($con);
                    $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");

                    if (!$finpaymententry) {
                        throw new Exception("Failed to insert fin_payment_entry");
                    }

                    $lastid    = mysqli_insert_id($con);
                    $othrhead  = $exdett->head;
                    $prjid     = $exdett->prj_id;
                    $subprj_id = $exdett->subprj_id;
                    $particlr  = $exdett->payment_creditor;

                    $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_patty_cash_entry` (`payent_id`, `pay_rqst_id`, `othrhd`,`prj_name`,`sprj_name`,`particlr`,`other_charges_id`,`other_charge_amt`, `transctn_for_othr`, `proj_id`,`subproj_id`,`unitnm_id`, `othr_req_amt`, `paid_othr_amt`, `status`, `created_at`) VALUES ('$lastid','$request_num','$othrhead','$prjid','$subprj_id','$particlr','','','','','','','$request_amount','$request_amount','1','$created_on')");

                    if (!$finpaymentdetails) {
                        throw new Exception("Failed to insert fin_payment_patty_cash_entry");
                    }

                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_petty_cash_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`status_code`,`status_desc`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$STATUSCODE','$STATUSDESC','$created_on')");

                    if (!$trail_entry) {
                        throw new Exception("Failed to insert fin_all_payment_petty_cash_finapprv");
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "' AND preqnum IS NOT NULL AND preqnum <> ''");
                    if (!$updatedetails) {
                        throw new Exception("Failed to update fin_payment_entry");
                    }

                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_petty_cash_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`status_code`,`status_desc`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$STATUSCODE','$STATUSDESC','$created_on')");
                    if (!$trail_entry) {
                        throw new Exception("Failed to insert fin_all_payment_petty_cash_finapprv update trail");
                    }
                }
            }
        }

        // Commit Transaction if all queries succeeded
        mysqli_commit($con);
        echo 1;
        exit;
    } catch (Exception $e) {
        // Rollback Transaction on any failure
        mysqli_rollback($con);
        // Optional: log the error message $e->getMessage() to a file
        echo 2;
        exit;
    }
}


// RBL Bank Response Update
if (
    isset($_POST['action']) &&
    $_POST['action'] == 'update_rbl_status' &&
    isset($_POST['STATUSCODE']) &&
    isset($_POST['STATUSDESC'])
) {
    $iblrefno = $_POST['IBLREFNO'];
    $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
    $STATUSCODE = $_POST['STATUSCODE'];
    $STATUSDESC = $_POST['STATUSDESC'];
    $date = date('Y-m-d');

    // Begin Transaction
    mysqli_begin_transaction($con);

    try {
        // Update In Payment Approval Table
        $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='" . $STATUSCODE . "', `status_description`='" . $STATUSDESC . "',`last_updated`='" . $date . "',`customer_refnum`='" . $CUSTOMERREFNO . "',`mode_of_payment`='Online' WHERE `IBLRefNo`='" . $iblrefno . "'");

        if ($allpayupqr) {

            $ledgerdetaisl = mysqli_query($con, "SELECT `request_num`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account`,`IBLRefNo`,`status_code`,`status_description` FROM `fin_online_payment_details` WHERE IBLRefNo = '" . $iblrefno . "'");
            $leddett = mysqli_fetch_object($ledgerdetaisl);

            $request_num = $leddett->request_num; //vendor fin_all_payment_request (pay_request_id)
            $request_for = $leddett->request_for;
            $bene_ficiary_name = $leddett->bene_ficiary_name;
            $organisation_id = $leddett->organisation_id;
            $transaction_date = $leddett->transaction_date;
            $request_amount = $leddett->request_amount;
            $debit_account = $leddett->debit_account;

            $bankid = getDtls($con, 'typeto_name', 'fin_dyanamic_maping', 'ac_no', $debit_account);

            if (
                ($STATUSCODE == 'Success') ||
                ($STATUSCODE == 'Initiated')
            ) {
                if ($request_for == 'petty_cash' || $request_for == 'Petty_Cash') {
                    $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '" . $request_num . "'");
                    $exdett = mysqli_fetch_object($expdetaisl);
                    $req_num = $exdett->unique_id;
                    $req_for = $exdett->payment_creditor;
                    $sub_project_id = $exdett->subprj_id;

                    $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                    $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");

                    if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {

                        $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");

                        if (!$finbankingimport) {
                            throw new Exception("Failed to insert fin_banking_imports");
                        }

                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");

                        if (!$finpaymententry) {
                            throw new Exception("Failed to insert fin_payment_entry");
                        }

                        $lastid    = mysqli_insert_id($con);
                        $othrhead  = $exdett->head;
                        $prjid     = $exdett->prj_id;
                        $subprj_id = $exdett->subprj_id;
                        $particlr  = $exdett->payment_creditor;

                        $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_patty_cash_entry` (`payent_id`, `pay_rqst_id`, `othrhd`,`prj_name`,`sprj_name`,`particlr`,`other_charges_id`,`other_charge_amt`, `transctn_for_othr`, `proj_id`,`subproj_id`,`unitnm_id`, `othr_req_amt`, `paid_othr_amt`, `status`, `created_at`) VALUES ('$lastid','$request_num','$othrhead','$prjid','$subprj_id','$particlr','','','','','','','$request_amount','$request_amount','1','$created_on')");

                        if (!$finpaymentdetails) {
                            throw new Exception("Failed to insert fin_payment_patty_cash_entry");
                        }

                        $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_petty_cash_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`status_code`,`status_desc`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$STATUSCODE','$STATUSDESC','$created_on')");

                        if (!$trail_entry) {
                            throw new Exception("Failed to insert fin_all_payment_petty_cash_finapprv");
                        }
                    } else {
                        $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "' AND preqnum IS NOT NULL AND preqnum <> ''");
                        if (!$updatedetails) {
                            throw new Exception("Failed to update fin_payment_entry");
                        }

                        $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_petty_cash_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`status_code`,`status_desc`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$STATUSCODE','$STATUSDESC','$created_on')");
                        if (!$trail_entry) {
                            throw new Exception("Failed to insert fin_all_payment_petty_cash_finapprv update trail");
                        }
                    }
                }
            }
        } else {
            throw new Exception("Failed to update fin_online_payment_details");
        }


        // Commit Transaction if all queries succeeded
        mysqli_commit($con);
        echo 1;
        exit;
    } catch (Exception $e) {
        // Rollback Transaction on any failure
        mysqli_rollback($con);
        // Optional: log the error message $e->getMessage() to a file
        echo 2;
        exit;
    }
}


// Indusind Batch account transation Response Update in fin_online_payment_details
if (isset($_POST['action']) && $_POST['action'] == 'payment_updt_details') {
    $transactions = json_decode($_POST['transactions'], true);

    $date = date('Y-m-d');
    $successCount = 0;

    foreach ($transactions as $txn) {
        $lastinsertid   = $txn['lastinsertid'];
        $recordid       = $txn['recordid'];
        $iblrefno       = $txn['IBLREFNO'];
        $customerrefnum = $txn['customerrefnum'];
        $MakerId        = $txn['MakerId'];
        $CheckerId      = $txn['CheckerId'];
        $transtn_dt     = $txn['transaction_date'];
        $transaction_date = date('Y-m-d', strtotime($transtn_dt));
        $statuscode     = $txn['StatusCode'];
        $statusdesc     = $txn['StatusDesc'];

        $updateSql = "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '" . $iblrefno . "', `pending_code` = '" . $statuscode . "', `pending_status` = '" . $statusdesc . "', `last_updated` = '" . $date . "', `customer_refnum` = '" . $customerrefnum . "', `transaction_date` = '" . $transaction_date . "', `makerid` = '" . $MakerId . "', `checkid` = '" . $CheckerId . "' WHERE `id` = '" . $lastinsertid . "' AND `request_num` = '" . $recordid . "' ";

        $allpayupqr = mysqli_query($con, $updateSql);
        if ($allpayupqr && mysqli_affected_rows($con) > 0) {
            $successCount++;
        }
    }
    if ($successCount > 0) {
        echo 1; // at least one record updated
        exit;
    } else {
        echo 2; // no updates happened
        exit;
    }
} else {
    echo 2; // invalid request
    exit;
}

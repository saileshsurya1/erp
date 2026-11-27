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

    $updtsq = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `bnk_updated_at` = NOW() WHERE `id`='" . $recordid . "'");
    // Update In Payment Approval Table
    //$allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo`='".$iblrefno."', `pending_code`='".$statuscode."', `pending_status`='".$statusdesc."',`last_updated`='".$date."' AND `customer_refnum` = '".$customerrefnum."'AND `transaction_date` = '".$transaction_date."'AND `makerid` = '".$MakerId."'AND `checkid` = '".$CheckerId."' WHERE `id`='".$lastinsertid."' AND `request_num` = '".$recordid."'");
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '" . $iblrefno . "', `pending_code` = '" . $statuscode . "', `pending_status` = '" . $statusdesc . "', `last_updated` = '" . $date . "', `customer_refnum` = '" . $customerrefnum . "', `transaction_date` = '" . $transaction_date . "', `makerid` = '" . $MakerId . "', `checkid` = '" . $CheckerId . "' WHERE `id` = '" . $lastinsertid . "' AND `request_num` = '" . $recordid . "'");
    if ($allpayupqr) {
        echo 1;
    } else {
        echo 2;
    }
}

$empid = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');
if (isset($_POST['parameter']) && $_POST['parameter'] == 'updatestatus' && isset($_POST['STATUSCODE']) && isset($_POST['STATUSDESC'])) {
    $iblrefno = $_POST['IBLREFNO'];
    $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
    $STATUSCODE = $_POST['STATUSCODE'];
    $STATUSDESC = $_POST['STATUSDESC'];
    $date = date('Y-m-d');
    // // Update In Payment Approval Table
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
        //if ($STATUSDESC == 'Success' && $STATUSCODE == 'S') {
        if (($STATUSDESC == 'Success' && $STATUSCODE == 'S') || ($STATUSDESC == 'Success' && $STATUSCODE == 'E') || ($STATUSDESC != 'Expired' && $STATUSCODE == 'J')) {
            if ($request_for == 'Bank Transfer') {
                $iftdetails = mysqli_query($con, "SELECT * FROM `internal_fund_transfer` WHERE `id` = '" . $request_num . "'");
                $iftres = mysqli_fetch_object($iftdetails);
                $req_num = $iftres->request_num;
                $transfer_amt = $iftres->transfer_amt;
                $attachments = $iftres->attachments;
                $remark = $iftres->remark;


                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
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
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "' AND preqnum IS NOT NULL AND preqnum <> ''");
                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('2','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                    if ($updatedetails) {
                        echo 1;
                    }
                }
            }
        }
    } else {
        echo 2;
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

        $allpayupqr = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `bnk_updated_at` = NOW() WHERE `id`='" . $recordid . "'");

        $updateSql = "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '" . $iblrefno . "', `pending_code` = '" . $statuscode . "', `pending_status` = '" . $statusdesc . "', `last_updated` = '" . $date . "', `customer_refnum` = '" . $customerrefnum . "', `transaction_date` = '" . $transaction_date . "', `makerid` = '" . $MakerId . "', `checkid` = '" . $CheckerId . "' WHERE `id` = '" . $lastinsertid . "' AND `request_num` = '" . $recordid . "' ";

        $allpayupqr = mysqli_query($con, $updateSql);
        if ($allpayupqr && mysqli_affected_rows($con) > 0) {
            $successCount++;
        }
    }
    if ($successCount > 0) {
        echo 1; // at least one record updated
    } else {
        echo 2; // no updates happened
    }
} else {
    echo 2; // invalid request
}

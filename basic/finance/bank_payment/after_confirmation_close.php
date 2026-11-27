<?php
require_once('../../auth.php');
require_once('../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if (session_id() == "") {
    session_start();
}
if (isset($_POST['lastinsertid']) && isset($_POST['modulename']) && isset($_POST['tablename']) && isset($_POST['paymentid'])) {
    $lastinsertid = $_POST['lastinsertid'];
    $modulename = $_POST['modulename'];
    $tablename = $_POST['tablename'];
    $paymentid = $_POST['paymentid'];
    $bankname = $_POST['bankname'];
    $debitaccount = $_POST['debitaccount'];
    $created_on = date('Y-m-d H:i:s');
    $empid = $_SESSION['ERP_SESS_ID'];
    if ($modulename == 'expense') {
        $recorddetails = mysqli_query($con, "SELECT created_on,created_by,req_no,id FROM `" . $tablename . "` WHERE `id`='" . $paymentid . "'");
        $recorddata = mysqli_fetch_object($recorddetails);
        $reqfor = 'Expense';
        $request_date = explode(' ', $recorddata->created_on)[0];
        $request_amount = $toamount;
        $request_by = $recorddata->created_by;
        $req_no = $recorddata->id;
    } else if ($modulename == 'finance') {
        $recorddetails = mysqli_query($con, "SELECT request_for,payreq_by_id,payreq_dt,pr_num FROM `" . $tablename . "` WHERE `pay_request_id`='" . $paymentid . "'");
        $recorddata = mysqli_fetch_object($recorddetails);
        $reqfor = $recorddata->request_for;
        $pay_request_id = $recorddata->pay_request_id;
        $request_date = $recorddata->payreq_dt;
        $request_by = $recorddata->payreq_by_id;
        $request_amount = $toamount;
        $req_no = $recorddata->pr_num;
    } else if ($modulename == 'rent') {
        $recorddetails = mysqli_query($con, "SELECT a.pay_request_id,a.payreq_by_id,a.payreq_dt,a.pr_num,x.rnt_rqst_num FROM `" . $tablename . "` x LEFT JOIN fin_all_pay_request a ON (a.pay_request_id = x.payreq_id) WHERE x.`id`='" . $paymentid . "'");
        $recorddata = mysqli_fetch_object($recorddetails);
        $reqfor = 'Rent';
        $pay_request_id = $paymentid;
        $request_date = $recorddata->payreq_dt;
        $request_amount = $toamount;
        $request_by = $recorddata->payreq_by_id;
        $req_no = $recorddata->pay_request_id;
    } else if ($modulename == 'HR') {
        $recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id FROM `" . $tablename . "` x  WHERE x.`id`='" . $paymentid . "'");
        $recorddata = mysqli_fetch_object($recorddetails);
        $reqfor = 'HR';
        $pay_request_id = $paymentid;
        $request_date = '';
        $request_amount = $recorddata->net_pay;
        $request_by = '';
        $req_no = $recorddata->id;
    } else {
        $reqfor = '';
        $request_date = '';
        $request_amount = '';
        $request_by = '';
    }
    if ($reqfor == "HR") {
        $req_type = "3";
    } else if ($reqfor == "Expense") {
        $req_type = "2";
    } else {
        $req_type = "1";
    }
    mysqli_begin_transaction($con);
    try {
        $update_online_tbl = mysqli_query($con, "UPDATE fin_online_payment_details SET expire_status = '4' WHERE id = '$lastinsertid'");
        if (!$update_online_tbl) {
            throw new Exception("Failed to update online payment details");
        }
        if ($modulename == 'HR') {
            $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='0' WHERE `id`='" . $paymentid . "' AND `payment_status`='2'");
        } elseif ($modulename == 'finance') {
            $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='0' WHERE `pay_request_id`='" . $paymentid . "' AND `payment_status`='2'");
        } elseif ($modulename == 'expense') {
            $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='0' WHERE `id`='" . $paymentid . "' AND `payment_status`='2'");
        } elseif ($modulename == 'rent') {
            $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='0' WHERE `id`='" . $paymentid . "' AND `payment_status`='2'");
        }
        if (!$allpayupqr) {
            throw new Exception("Failed to update payment requests");
        }
        $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$req_no','','$bankname','$empid','Online payment cancelled for Demant Account ($debitaccount)','$reqfor','$created_on')");
        if (!$trail_entry) {
            throw new Exception("Failed to insert history table");
        }
        mysqli_commit($con);
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("Transaction failed: " . $e->getMessage());
        echo 0;
    }
}
exit;

<?php
require_once('../../../auth.php');
require_once('../../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if (session_id() == "") {
    session_start();
}
if (isset($_POST['lastinsertid']) && isset($_POST['modulename']) && isset($_POST['tablename']) && isset($_POST['paymentid'])) {
    $lastinsertid = $_POST['lastinsertid'];
    $modulename   = $_POST['modulename'];
    $tablename    = $_POST['tablename'];
    $paymentid    = $_POST['paymentid'];
    $bankname     = $_POST['bankname'];
    $debitaccount = $_POST['debitaccount'];
    $created_on   = date('Y-m-d H:i:s');
    $empid        = $_SESSION['ERP_SESS_ID'];

    mysqli_begin_transaction($con);
    try {
       
        $recorddetails = mysqli_query($con, "SELECT created_on,created_by,settlement_unique_id,id FROM `" . $tablename . "` WHERE `id`='" . $paymentid . "'");
        if (!$recorddetails) {
            throw new Exception("Failed $tablename");
        }
        $recorddata = mysqli_fetch_object($recorddetails);
        $reqfor       = 'FNF';
        $request_date = explode(' ', $recorddata->created_on)[0];
        $request_by = $recorddata->created_by;
        $req_no     = $recorddata->id;
        $request_number = $recorddata->settlement_unique_id;
        $req_type       = "6";
        

        //$update_online_tbl = mysqli_query($con, "UPDATE fin_online_payment_details SET expire_status = '4' WHERE id = '$lastinsertid'");
        $update_online_tbl = mysqli_query($con, "UPDATE fin_online_payment_details SET request_number = CONCAT('$request_number', '_released'), expire_status = '1' WHERE id = '$lastinsertid'");
        
        if (!$update_online_tbl) {
            throw new Exception("Failed to update online payment details");
        }
        
        $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='0', `payment_type`='0' WHERE `id`='" . $paymentid . "' AND `payment_status`='2'");
        
        if (!$allpayupqr) {
            throw new Exception("Failed to update payment requests");
        }
        
        $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$paymentid','','$bankname','$empid','Online Payment was cancelled during the payment confirmation process for the Demant account ($debitaccount)','$reqfor','$created_on')");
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

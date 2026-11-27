<?php 
    require_once('../../../config.php');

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
            $statuscode     = $txn['STATUSCODE'];
            $statusdesc     = $txn['STATUSDESC'];

            $updateSql = "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$iblrefno."', `pending_code` = '".$statuscode."', `pending_status` = '".$statusdesc."', `last_updated` = '".$date."', `customer_refnum` = '".$customerrefnum."', `transaction_date` = '".$transaction_date."', `makerid` = '".$MakerId."', `checkid` = '".$CheckerId."' WHERE `id` = '".$lastinsertid."' AND `request_num` = '".$recordid."' ";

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
    }else {
        echo 2; // invalid request
    }

?>
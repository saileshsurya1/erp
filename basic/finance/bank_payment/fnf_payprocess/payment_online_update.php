<?php
    require_once('../../config.php');
    include('../payfunction.php');
    function getDtlsTwo($con, $scrchfld2, $table2, $condition) {
        $query = mysqli_query($con,"SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));  
        while ($row = mysqli_fetch_object($query)) {
            $returnfld2 = $row->$scrchfld2;
        }
        return $returnfld2;
    }
    if(isset($_POST['iblrefno']) && isset($_POST['lastinsertid'])){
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

        // Update In Payment Approval Table
        $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$iblrefno."', `pending_code` = '".$statuscode."', `pending_status` = '".$statusdesc."', `last_updated` = '".$date."', `customer_refnum` = '".$customerrefnum."', `transaction_date` = '".$transaction_date."', `makerid` = '".$MakerId."', `checkid` = '".$CheckerId."' WHERE `id` = '".$lastinsertid."' AND `request_num` = '".$recordid."'");
        if($allpayupqr){
            echo 1;
        }else{
            echo 2;
        }
    }
    
  
?>
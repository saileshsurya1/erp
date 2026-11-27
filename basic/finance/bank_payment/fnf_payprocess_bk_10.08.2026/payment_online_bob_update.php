<?php
    require_once('../../../config.php');
    include('../payfunction.php');

    $empid      = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone


    function getDtlsTwo($con, $scrchfld2, $table2, $condition) {
        $query = mysqli_query($con,"SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));  
        while ($row = mysqli_fetch_object($query)) {
            $returnfld2 = $row->$scrchfld2;
        }
        return $returnfld2;
    }

    //=========== It is comming from payment confirmation 
    if(isset($_POST['action']) && $_POST['action'] == 'bob_action' && isset($_POST['clientCode'])){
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
        $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$cmsRef."', `pending_code` = '', `pending_status` = '".$statusDesc."', `last_updated` = '".$date."', `transaction_date` = '".$transaction_date."' WHERE `customer_refnum` = '".$custRef."' AND `request_num` = '".$recordid."'");
        
        //---UPDATE history in Bank of baroda
        $get_dtls = mysqli_query($con, "SELECT `id` FROM `fin_online_payment_details` WHERE `request_num`='$recordid' AND `customer_refnum`='$custRef' ");
        if(mysqli_num_rows($get_dtls) > 0){
            $ftch = mysqli_fetch_object($get_dtls);
            $rowid = $ftch->id;
        }else{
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

        if($allpayupqr && $insertQuery){
            echo 1;
        }else{
            echo 2;
        }
    }
    
?>
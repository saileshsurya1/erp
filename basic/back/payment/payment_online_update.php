<?php
  require_once('../../config.php');
  include('payfunction.php');
  if(isset($_POST['iblrefno']) && isset($_POST['lastinsertid'])){
    $iblrefno = $_POST['iblrefno'];
    $recordid = $_POST['recordid'];
    $lastinsertid = $_POST['lastinsertid'];
    $statuscode = $_POST['statuscode'];
    $statusdesc = $_POST['statusdesc'];
    $customerrefnum = $_POST['customerrefnum'];
    $MakerId = $_POST['MakerId'];
    $CheckerId = $_POST['CheckerId'];
    $transaction_date = $_POST['transaction_date'];
    $date = date('m/d/Y h:i:s', time());
   // Update In Payment Approval Table
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo`='".$iblrefno."', `pending_code`='".$statuscode."', `pending_status`='".$statusdesc."',`last_updated`='".$date."' AND `customer_refnum` = '".$customerrefnum."'AND `transaction_date` = '".$transaction_date."'AND `makerid` = '".$MakerId."'AND `checkid` = '".$CheckerId."' WHERE `id`='".$lastinsertid."' AND `request_num` = '".$recordid."'");
    if($allpayupqr){
      echo 1;
    }else{
      echo 2;
    }
  }

  if(isset($_POST['parameter']) && $_POST['parameter'] == 'updatestatus' && isset($_POST['STATUSCODE']) && isset($_POST['STATUSDESC'])){
    $iblrefno = $_POST['IBLREFNO'];
    $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
    $STATUSCODE = $_POST['STATUSCODE'];
    $STATUSDESC = $_POST['STATUSDESC'];
    $date = date('m/d/Y', time());
   // Update In Payment Approval Table
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='".$STATUSCODE."', `status_description`='".$STATUSDESC."',`last_updated`='".$date."',`customer_refnum`='".$CUSTOMERREFNO."' WHERE `IBLRefNo`='".$iblrefno."'");
    if($allpayupqr){
      echo 1;
    }else{
      echo 2;
    }

  }
  
?>
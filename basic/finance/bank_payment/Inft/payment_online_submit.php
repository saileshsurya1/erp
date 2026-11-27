<?php
require_once('../../../config.php');
include('payfunction.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
global $con;
if (isset($_POST['orgnist']) && $_POST['mode'] == 'online') {
  $orgnist = $_POST['orgnist'];
  $bankname = $_POST['bankname'];
  $debitaccount = $_POST['debitaccount'];
  $customerid = '0';
  $tobeneficiary = $_POST['tobeneficiary'];
  $toamount = $_POST['toamount'];
  $transfer_type = $_POST['transfer_type'];
  $toaccnumber = $_POST['toaccnumber'];
  $toifsc = $_POST['toifsc'];
  $parameter = $_POST['parameter'];
  $paymentid = $_POST['paymentid'];
  $tablename = $_POST['tablename'];
  $modulename = $_POST['modulename'];
  $benecode = $_POST['benecode'];
  $created_on = date('Y-m-d H:i:s');
  $remark = $_POST['remark'];
  if ($modulename == 'IFT') {
    $recorddetails = mysqli_query($con, "SELECT created_at,created_by,request_num FROM `" . $tablename . "` WHERE `id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $reqfor = 'Bank Transfer';
    $request_date = explode(' ', $recorddata->created_at)[0];
    $request_amount = $toamount;
    $request_by = $recorddata->created_by;
    $req_no = $recorddata->request_num;
  } else {
    $reqfor = '';
    $request_date = '';
    $request_amount = '';
    $request_by = '';
  }
  $empid = $_SESSION['ERP_SESS_ID'];
  $splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details` (`request_num`,`request_number`,`request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`,`bene_ficiary_IFSC_code`, `debit_account`, `customer_id`,`customer_refnum`,`organisation_id`, `pending_status`,`pending_code`,`IBLRefNo`,`last_updated`,`payment_mode`,`benecode`,`payment_by`,`remark`) VALUES ('$paymentid','$req_no','$reqfor','$request_date','$request_amount','$request_by','$tobeneficiary', '$toaccnumber','$toifsc','$debitaccount', '$customerid','','$orgnist', '', '','','','$transfer_type','$benecode','$empid','$remark')");

  $req_type = "5";

  $data = array();
  if ($splrinqr) {
    $lastinsertid = mysqli_insert_id($con);
    $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`=2, `updated_at` = NOW() WHERE `id`='" . $paymentid . "'");

    // insert into history table
    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$paymentid','','$bankname','$empid','Online payment for Demant Account ($debitaccount)','$reqfor','$created_on')");
    if ($allpayupqr) {
      $data['result'] = '1';
      $data['insertid'] =  $lastinsertid;
      echo json_encode($data);
    } else {
      $data['result'] = '2';
      echo json_encode($data);
    }
  } else {
    $data['result'] = '2';
    echo json_encode($data);
  }
}
exit();

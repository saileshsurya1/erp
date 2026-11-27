<?php
require_once('../../config.php');
include('payfunction.php');
global $con;
if (isset($_POST['orgnist']) && $_POST['mode'] == 'online') {
  $orgnist = $_POST['orgnist'];
  $bankname = $_POST['bankname'];
  $debitaccount = $_POST['debitaccount'];
  if ($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098') {
    //$customerid = $_POST['customerid'];
    $customerid = '53036446';
  } else {
    $customerid = '0';
  }
  //$customerid = $_POST['customerid'];
  /*$customerid = '53036446';*/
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
  if ($modulename == 'expense') {
    $recorddetails = mysqli_query($con, "SELECT created_on,created_by,req_no FROM `" . $tablename . "` WHERE `id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $reqfor = 'Expense';
    $request_date = explode(' ', $recorddata->created_on)[0];
    $request_amount = $toamount;
    $request_by = $recorddata->created_by;
    $req_no = $recorddata->req_no;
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
    $recorddetails = mysqli_query($con, "SELECT a.payreq_by_id,a.payreq_dt,a.pr_num,x.rnt_rqst_num FROM `" . $tablename . "` x LEFT JOIN fin_all_pay_request a ON (a.pay_request_id = x.payreq_id) WHERE x.`id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $reqfor = 'Rent';
    $pay_request_id = $paymentid;
    $request_date = $recorddata->payreq_dt;
    $request_amount = $toamount;
    $request_by = $recorddata->payreq_by_id;
    $req_no = $recorddata->rnt_rqst_num;
  } else if ($modulename == 'HR') {
    $recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id FROM `" . $tablename . "` x  WHERE x.`id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $reqfor = 'HR';
    $pay_request_id = $paymentid;
    $request_date = '';
    $request_amount = $recorddata->net_pay;
    $request_by = '';
    $req_no = $recorddata->req_id;
  } else if ($modulename == 'Arrear_Assignment') {
    $recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id FROM `" . $tablename . "` x  WHERE x.`id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $reqfor = 'Arrear_Assignment';
    $pay_request_id = $paymentid;
    $request_date = '';
    $request_amount = $recorddata->net_pay;
    $request_by = '';
    $req_no = $recorddata->req_id;
  } else if ($modulename == 'operator') {
    $recorddetails = mysqli_query($con, "SELECT a.payreq_by_id,a.payreq_dt,a.pr_num,x.rqstno FROM `" . $tablename . "` x LEFT JOIN fin_all_pay_request a ON (a.pay_request_id = x.pay_request_id) WHERE x.`id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $reqfor = 'Operator';
    $pay_request_id = $paymentid;
    $request_date = $recorddata->payreq_dt;
    $request_amount = $toamount;
    $request_by = $recorddata->payreq_by_id;
    $req_no = $recorddata->rqstno;
  } else {
    $reqfor = '';
    $request_date = '';
    $request_amount = '';
    $request_by = '';
  }
  $empid = $_SESSION['ERP_SESS_ID'];
  $splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details` (`request_num`,`request_number`,`request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`,`bene_ficiary_IFSC_code`, `debit_account`, `customer_id`,`customer_refnum`,`organisation_id`, `pending_status`,`pending_code`,`IBLRefNo`,`last_updated`,`payment_mode`,`benecode`,`payment_by`,`remark`) VALUES ('$paymentid','$req_no','$reqfor','$request_date','$request_amount','$request_by','$tobeneficiary', '$toaccnumber','$toifsc','$debitaccount', '$customerid','','$orgnist', '', '','','','$transfer_type','$benecode','$empid','$remark')");
  if ($reqfor == "HR") {
    $req_type = "3";
  } else if ($reqfor == "Arrear_Assignment") {
    $req_type = "4";
  } else if ($reqfor == "Expense") {
    $req_type = "2";
  } else {
    $req_type = "1";
  }
  $allpayupqr = '';
  $data = array();
  if ($splrinqr) {
    $lastinsertid = mysqli_insert_id($con);
    if ($modulename == 'HR') {
      $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='2' WHERE `id`='" . $paymentid . "'");
    } elseif ($modulename == 'Arrear_Assignment') {
      $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='2' WHERE `id`='" . $paymentid . "'");
    } elseif ($modulename == 'finance') {
      $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='2' WHERE `pay_request_id`='" . $paymentid . "'");
    } elseif ($modulename == 'expense') {
      $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='2' WHERE `id`='" . $paymentid . "'");
    } elseif ($modulename == 'rent') {
      $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='2' WHERE `id`='" . $paymentid . "'");
    } elseif ($modulename == 'operator') {
      $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='2' WHERE `id`='" . $paymentid . "'");
    }
    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$req_no','','$bankname','$empid','Online payment for Demant Account ($debitaccount)','$reqfor','$created_on')"); // insert into history table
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

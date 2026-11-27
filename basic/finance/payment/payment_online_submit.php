<?php
  require_once('../../config.php');
  include('payfunction.php');
  if(isset($_POST['mode']) && $_POST['mode'] == 'online'){
    $orgnist = $_POST['orgnist'];
    $bankname = $_POST['bankname']; 
    $debitaccount = $_POST['debitaccount'];
    $customerid = $_POST['customerid'];
    $tobeneficiary = $_POST['tobeneficiary'];
    $toamount = $_POST['toamount'];
    $transfer_type = $_POST['transfer_type'];
    $toaccnumber = $_POST['toaccnumber'];
    $toifsc = $_POST['toifsc'];
    $parameter = $_POST['parameter'];
    $paymentid = $_POST['paymentid'];
    $tablename = $_POST['tablename'];
    $modulename = $_POST['modulename'];
    if($modulename == 'expense'){
      $recorddetails = mysqli_query($con, "SELECT * FROM `".$tablename."` WHERE `id`='".$paymentid."'");
      $recorddata = mysqli_fetch_object($recorddetails);
      $reqfor = 'expense';
      $request_date = $recorddata->created_on;
      $request_amount = $toamount;
      $request_by = $recorddata->created_by;
    }else{
      $reqfor = '';
      $request_date = '';
      $request_amount = '';
      $request_by = '';
    }
    $splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details` (`request_num`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`,`bene_ficiary_IFSC_code`, `debit_account`, `customer_id`,`customer_refnum`,`organisation_id`, `pending_status`,`pending_code`,`IBLRefNo`,`last_updated`,`payment_mode`) VALUES ('$paymentid','$reqfor','$request_date','$request_amount','$request_by','$tobeneficiary', '$toaccnumber','$toifsc','$debitaccount', '$customerid','','$orgnist', '', '','','','$transfer_type')");
     $data = array();
    if($splrinqr){
      $lastinsertid = mysqli_insert_id($con);
      $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='2' WHERE `id`='".$paymentid."'");
      if($allpayupqr){
        $data['result'] = '1';
        $data['insertid'] =  $lastinsertid;
        echo json_encode($data);
      }else{
        $data['result'] = '2';
        echo json_encode($data);
      } 
    }else{
      $data['result'] = '2';
      echo json_encode($data);
    }
  }
   
  if($_POST['mode'] == 'offline'){
    $rowid = $_POST['id'];
    $tablename = $_POST['table'];
    $recorddetails = mysqli_query($con, "SELECT * FROM `".$tablename."` WHERE `id`='".$rowid."'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $reqfor = $_POST['requestfor'];
    $request_date = $recorddata->created_on;
    $request_amount = $toamount;
    $request_by = $recorddata->created_by;
    $req_for = $recorddata->req_for;
    $beneficiarydetails = mysqli_query($con,"SELECT x.`subtype`,x.`beneficiary_nm`,x.`account_no`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`swift_code`,x.`primry_ac_stus`,x.`apvl_status` FROM `fin_beneficiary_accuntdtls` x WHERE x.`beneficiary_nm`='".$req_for."' AND x.`primry_ac_stus` = '1' AND x.`apvl_status`='4' ");
    $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
    $emp_fullname = getDtls($con,'fullname','mstr_emp','id',$beneficiarydtls->beneficiary_nm);
    $toaccnumber = $beneficiarydtls->account_no;
    $toifsc = $beneficiarydtls->toifsc;
    $toaccnumber = $beneficiarydtls->account_no;
    $mode = $_POST['mode'];
    $splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details` (`request_num`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`,`bene_ficiary_IFSC_code`, `debit_account`, `customer_id`,`customer_refnum`,`organisation_id`, `pending_status`,`pending_code`,`IBLRefNo`,`last_updated`,`payment_mode`) VALUES ('$rowid','$reqfor','$request_date','$request_amount','$request_by','$emp_fullname', '$toaccnumber','$toifsc','', '','','', '', '','','','$mode')");
    if($splrinqr){
      $lastinsertid = mysqli_insert_id($con);
      $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='1' WHERE `id`='".$rowid."'");
      if($allpayupqr){
        echo '1';
      }else{
        echo '2';
      } 
    }else{
      echo '2';
    }
  }
?>
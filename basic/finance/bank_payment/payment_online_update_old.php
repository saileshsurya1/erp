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
    $formatted_date = $_POST['transaction_date'];
    $transaction_date = date('Y-m-d', strtotime($formatted_date));
    //$date = date('m/d/Y h:i:s', time());
    $date = date('Y-m-d');
   // Update In Payment Approval Table
    //$allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo`='".$iblrefno."', `pending_code`='".$statuscode."', `pending_status`='".$statusdesc."',`last_updated`='".$date."' AND `customer_refnum` = '".$customerrefnum."'AND `transaction_date` = '".$transaction_date."'AND `makerid` = '".$MakerId."'AND `checkid` = '".$CheckerId."' WHERE `id`='".$lastinsertid."' AND `request_num` = '".$recordid."'");
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$iblrefno."', `pending_code` = '".$statuscode."', `pending_status` = '".$statusdesc."', `last_updated` = '".$date."', `customer_refnum` = '".$customerrefnum."', `transaction_date` = '".$transaction_date."', `makerid` = '".$MakerId."', `checkid` = '".$CheckerId."' WHERE `id` = '".$lastinsertid."' AND `request_num` = '".$recordid."'");
    if($allpayupqr){
      echo 1;
    }else{
      echo 2;
    }
  }

//   if(isset($_POST['parameter']) && $_POST['parameter'] == 'updatestatus' && isset($_POST['STATUSCODE']) && isset($_POST['STATUSDESC'])){
//     $iblrefno = $_POST['IBLREFNO'];
//     $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
//     $STATUSCODE = $_POST['STATUSCODE'];
//     $STATUSDESC = $_POST['STATUSDESC'];
//     $date = date('Y-m-d');
//   // Update In Payment Approval Table
//     $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='".$STATUSCODE."', `status_description`='".$STATUSDESC."',`last_updated`='".$date."',`customer_refnum`='".$CUSTOMERREFNO."',`mode_of_payment`='online' WHERE `IBLRefNo`='".$iblrefno."'");
//     if($allpayupqr){
//         if($STATUSDESC == 'Success'){
//             $detaisl = mysqli_query($con, "SELECT `request_num`,`request_for`,`bene_ficiary_name`,`organisation_id` FROM `fin_online_payment_details` WHERE IBLRefNo = '" .$iblrefno."'");
//             $dett = mysqli_fetch_object($detaisl);
//             $request_num = $dett->request_num;
//             $request_for = $dett->request_for;
//             $bene_ficiary_name = $dett->bene_ficiary_name;
//             $organisation_id = $dett->organisation_id;
//             if($request_for == 'Rent'){
//                 $redetaisl = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` WHERE `id` = '".$request_num."'");
//                 $rdett = mysqli_fetch_object($redetaisl);
//                 $req_num = $rdett->rnt_rqst_num;
//                 $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_num."'");
//                 if (mysqli_num_rows($detaisl) == '0') {
//                     $renttr = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','0','0','0','$req_num','online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
//                     if($renttr){
//                         echo 1;
//                     }else{
//                         echo 22;
//                     }
//                 }else{
//                     echo 22;
//                 }
//             }if($request_for == 'expense'){
//               $expdetaisl = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `id` = '".$request_num."'");
//                 $exdett = mysqli_fetch_object($expdetaisl);
//                 $req_num = $exdett->req_no;
//                 $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_num."'");
//                 if (mysqli_num_rows($detaisl) == '0') {
//                     $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','0','0','0','$req_num','online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
//                     if($finpaymententry){
//                         echo 5;
//                     }
//                 }
//             }
//         }else{
//           $ledgerdetaisl = mysqli_query($con, "SELECT `request_num`,`request_for`,`bene_ficiary_name`,`organisation_id` FROM `fin_online_payment_details` WHERE IBLRefNo = '" .$iblrefno."'");
//             $leddett = mysqli_fetch_object($ledgerdetaisl);
//             $request_num = $leddett->request_num;
//             $request_for = $leddett->request_for;
//             $bene_ficiary_name = $leddett->bene_ficiary_name;
//             $organisation_id = $leddett->organisation_id;
//             if($request_for == 'expense'){
//                 $expdetaisl = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `id` = '".$request_num."'");
//                 $exdett = mysqli_fetch_object($expdetaisl);
//                 $req_num = $exdett->req_no;
//                 $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_num."'");
//                 if (mysqli_num_rows($detaisl) == '0') {
//                     $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','0','0','0','$req_num','online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
//                     if($finpaymententry){
//                         echo 5;
//                     }
//                 }
//             }
//         }
//     }else{
//       echo 2;
//     }

//   }

// if(isset($_POST['parameter']) && $_POST['parameter'] == 'updatestatus' && isset($_POST['STATUSCODE']) && isset($_POST['STATUSDESC'])){
//     $iblrefno = $_POST['IBLREFNO'];
//     $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
//     $STATUSCODE = $_POST['STATUSCODE'];
//     $STATUSDESC = $_POST['STATUSDESC'];
//     $date = date('Y-m-d');
//   // Update In Payment Approval Table
//     $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='".$STATUSCODE."', `status_description`='".$STATUSDESC."',`last_updated`='".$date."',`customer_refnum`='".$CUSTOMERREFNO."',`mode_of_payment`='online' WHERE `IBLRefNo`='".$iblrefno."'");
//     if($allpayupqr){
//       $ledgerdetaisl = mysqli_query($con, "SELECT `request_num`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account` FROM `fin_online_payment_details` WHERE IBLRefNo = '" .$iblrefno."'");
//       $leddett = mysqli_fetch_object($ledgerdetaisl);
//             $request_num = $leddett->request_num;
//             $request_for = $leddett->request_for;
//             $bene_ficiary_name = $leddett->bene_ficiary_name;
//             $organisation_id = $leddett->organisation_id;
//             $transaction_date = $leddett->transaction_date;
//             $request_amount = $leddett->request_amount;
//             $debit_account = $leddett->debit_account;
//       if($STATUSDESC == 'Success'){
//         if($request_for == 'expense' || $request_for == 'Expense'){
//           $expdetaisl = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `id` = '".$request_num."'");
//           $exdett = mysqli_fetch_object($expdetaisl);
//           $req_num = $exdett->req_no;
//           $req_for = $exdett->req_for;
//           $req_for_emp_code = $exdett->req_for_emp_code;
//           $project_id = $exdett->project_id;
//           $sub_project_id = $exdett->sub_project_id;
//           $bill_milestone = $exdett->bill_milestone;
//           $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_num."'");
//           $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" .$req_num."'");
//           if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
//             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$request_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
//             if($finbankingimport){
//               $lstid = mysqli_insert_id($con);
//               $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','0','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
//               if($finpaymententry){
//                 $lastid = mysqli_insert_id($con);
//                 $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`,`expreqno`, `exp_req_amt`, `paid_exp_amt`,`other_charge`,`other_charge_amnt`, `total_amnt`,`status`) VALUES ('$lastid','$request_num','$req_for','$req_for_emp_code','$project_id','$sub_project_id','$bill_milestone','$req_num', '$request_amount','$request_amount','0', '0', '0','1')");
//                 if($finpaymentdetails){
//                     echo 1;
//                 }
//               }
//             }
//           }else{
//             $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" .$req_num."'");
//             if($updatedetails){
//               echo 22;
//             }
//           }
//       }
//         elseif($request_for == 'Others'){

//          }elseif($request_for == 'Vendor'){
//                 echo 666;
//          }elseif($request_for == 'Rent'){
//           $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` WHERE `id` = '".$request_num."'");
//           $exdett = mysqli_fetch_object($expdetaisl);
//           $req_num = $exdett->rnt_rqst_num;//rent request number
//           $payreq_id = $exdett->payreq_id;//payment request id
//           $req_for = $exdett->client;// client id
//           $project_id = $exdett->p_id; 
//           $sub_project_id = $exdett->sp_id;
//           $rentdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id` = '".$payreq_id."'");
//           $reett = mysqli_fetch_object($rentdetails);
//           $orgnstn = $reett->org_id;
//           $rent_yr = $reett->year;
//           $rnt_month = $reett->month;
//           $rent_typ = $reett->type;
//           $purpose = $reett->purpose;
//           $rnt_code = '';
//           $rnt_dt =  '';
//           $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_num."'");
//           $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" .$req_num."'");
//           if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
//             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','Debit','$request_amount','$bene_ficiary_name','online payment','','1','1')");
//             if($finbankingimport){
//               $lstid = mysqli_insert_id($con);
//               $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','0','$req_num','Debit','online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
//               if($finpaymententry){
//                 $lastid = mysqli_insert_id($con);
//                 $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`,`rnt_code`, `rnt_dt`, `client`,`prjct`,`sub_prj`, `rent_req_amt`,`paid_rent_amt`,`status`) VALUES ('$lastid','$payreq_id','$orgnstn','$rent_yr','$rnt_month','$rent_typ','$purpose','$rnt_code', '$rnt_dt','$req_for','$project_id','$sub_project_id','$request_amount','$request_amount','1')");
//                 if($finpaymentdetails){
//                     echo 1;
//                 }
//               }
//             }
//           }else{
//             $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" .$req_num."'");
//             if($updatedetails){
//               echo 22;
//             }
//           }

//          }elseif($request_for == 'Supplier'){

//          }elseif($request_for == 'Transporter'){

//          }
//       }else{
//          if($request_for == 'expense' || $request_for == 'Expense'){
//             $expdetaisl = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `id` = '".$request_num."'");
//             $exdett = mysqli_fetch_object($expdetaisl);
//             $req_num = $exdett->req_no;
//             $req_for = $exdett->req_for;
//             $req_for_emp_code = $exdett->req_for_emp_code;
//             $project_id = $exdett->project_id;
//             $sub_project_id = $exdett->sub_project_id;
//             $bill_milestone = $exdett->bill_milestone;
//             $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_num."'");
//             $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" .$req_num."'");
//             if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
//               $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$request_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
//               if($finbankingimport){
//                 $lstid = mysqli_insert_id($con);
//                 $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','0','$req_num','Debit','online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
//                 if($finpaymententry){
//                   $lastid = mysqli_insert_id($con);
//                   $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`,`expreqno`, `exp_req_amt`, `paid_exp_amt`,`other_charge`,`other_charge_amnt`, `total_amnt`,`status`) VALUES ('$lastid','$request_num','$req_for','$req_for_emp_code','$project_id','$sub_project_id','$bill_milestone','$req_num', '$request_amount','$request_amount','0', '0', '0','1')");
//                   if($finpaymentdetails){
//                       echo 1;
//                   }
//                 }
//               }
//             }
//          }elseif($request_for == 'Others'){

//          }elseif($request_for == 'Vendor'){

//          }elseif($request_for == 'Rent'){
//           $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` WHERE `id` = '".$request_num."'");
//           $exdett = mysqli_fetch_object($expdetaisl);
//           $req_num = $exdett->rnt_rqst_num;//rent request number
//           $payreq_id = $exdett->payreq_id;//payment request id
//           $req_for = $exdett->client;// client id
//           $project_id = $exdett->p_id; 
//           $sub_project_id = $exdett->sp_id;
//           $rentdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id` = '".$payreq_id."'");
//           $reett = mysqli_fetch_object($rentdetails);
//           $orgnstn = $reett->org_id;
//           $rent_yr = $reett->year;
//           $rnt_month = $reett->month;
//           $rent_typ = $reett->type;
//           $purpose = $reett->purpose;
//           $rnt_code = $exdett->rnt_code;
//           $rnt_dt =  '';
//           $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_num."'");
//           $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" .$req_num."'");
//           if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
//             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','Debit','$request_amount','$bene_ficiary_name','online payment','','1', '1')");
//             if($finbankingimport){
//               $lstid = mysqli_insert_id($con);
//               $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','0','$req_num','Debit','online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
//               if($finpaymententry){
//                 $lastid = mysqli_insert_id($con);
//                 $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`,`rnt_code`, `rnt_dt`, `client`,`prjct`,`sub_prj`, `rent_req_amt`,`paid_rent_amt`,`status`) VALUES ('$lastid','$payreq_id','$orgnstn','$rent_yr','$rnt_month','$rent_typ','$purpose','$rnt_code', '$rnt_dt','$req_for','$project_id','$sub_project_id','$request_amount','$request_amount','1')");
//                 if($finpaymentdetails){
//                     echo 1;
//                 }
//               }
//             }
//           }

//          }elseif($request_for == 'Supplier'){

//          }elseif($request_for == 'Transporter'){

//          }
//       }
//     }else{
//       echo 2;
//     }

// }
if (isset($_POST['parameter']) && $_POST['parameter'] == 'updatestatus' && isset($_POST['STATUSCODE']) && isset($_POST['STATUSDESC'])) {
    $iblrefno = $_POST['IBLREFNO'];
    $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
    $STATUSCODE = $_POST['STATUSCODE'];
    $STATUSDESC = $_POST['STATUSDESC'];
    $date = date('Y-m-d');
    // Update In Payment Approval Table
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='" . $STATUSCODE . "', `status_description`='" . $STATUSDESC . "',`last_updated`='" . $date . "',`customer_refnum`='" . $CUSTOMERREFNO . "',`mode_of_payment`='Online' WHERE `IBLRefNo`='" . $iblrefno . "'");
    if ($allpayupqr) {
        $ledgerdetaisl = mysqli_query($con, "SELECT `request_num`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account` FROM `fin_online_payment_details` WHERE IBLRefNo = '" . $iblrefno . "'");
        $leddett = mysqli_fetch_object($ledgerdetaisl);
        $request_num = $leddett->request_num;
        $request_for = $leddett->request_for;
        $bene_ficiary_name = $leddett->bene_ficiary_name;
        $organisation_id = $leddett->organisation_id;
        $transaction_date = $leddett->transaction_date;
        $request_amount = $leddett->request_amount;
        $debit_account = $leddett->debit_account;
        if($debit_account == '259692205054'){
            $bankid = '4';
        }else if($debit_account == '920030057733759'){
            $bankid = '9';
        }else if($debit_account == '650014140074'){
            $bankid = '6';
        }else if($debit_account == '650014137098'){
            $bankid = '5';
        }
        if ($STATUSDESC == 'Success') {
            if ($request_for == 'expense' || $request_for == 'Expense') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->req_no;
                $req_for = $exdett->req_for;
                $req_for_emp_code = $exdett->req_for_emp_code;
                $project_id = $exdett->project_id;
                $sub_project_id = $exdett->sub_project_id;
                $bill_milestone = $exdett->bill_milestone;
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$request_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`,`expreqno`, `exp_req_amt`, `paid_exp_amt`,`other_charge`,`other_charge_amnt`, `total_amnt`,`status`) VALUES ('$lastid','$request_num','$req_for','$req_for_emp_code','$project_id','$sub_project_id','$bill_milestone','$req_num', '$request_amount','$request_amount','0', '0', '0','1')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    if ($updatedetails) {
                        echo 22;
                    }
                }
            } else if ($request_for == 'Vendor') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->pr_num;
                $req_for = $exdett->party_name;
                $project_id = '';
                $sub_project_id = $exdett->sub_prj;
                $jobordernum = $exdett->order_num;
                $bms = $exdett->bms;
                $jobodr_val = '';
                $wrk_dscrptn = '';
                $subprjct_val = '';
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$request_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`,`bmsnm`, `wrk_dscrptn`, `subprjct_val`,`rqst_amt`,`paid_amnt`, `status`) VALUES ('$lastid','$request_num','$req_for','$project_id','$jobordernum','$jobodr_val','$sub_project_id','$bms', '$wrk_dscrptn','$subprjct_val','$request_amount', '$request_amount', '1')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    } 
                }else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    if ($updatedetails) {
                        echo 22;
                    }
                }
            } else if ($request_for == 'Rent') {
                    $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` WHERE `id` = '" . $request_num . "'");
                    $exdett = mysqli_fetch_object($expdetaisl);
                    $req_num = $exdett->rnt_rqst_num; //rent request number
                    $payreq_id = $exdett->payreq_id; //payment request id
                    $req_for = $exdett->client; // client id
                    $project_id = $exdett->p_id;
                    $sub_project_id = $exdett->sp_id;
                    $rentdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id` = '" . $payreq_id . "'");
                    $reett = mysqli_fetch_object($rentdetails);
                    $orgnstn = $reett->org_id;
                    $rent_yr = $reett->year;
                    $rnt_month = $reett->month;
                    $rent_typ = $reett->type;
                    $purpose = $reett->purpose;
                    $rnt_code = '';
                    $rnt_dt =  '';
                    $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                    $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                    if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                        $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','Debit','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                        if ($finbankingimport) {
                            $lstid = mysqli_insert_id($con);
                            $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
                            if ($finpaymententry) {
                                $lastid = mysqli_insert_id($con);
                                $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`,`rnt_code`, `rnt_dt`, `client`,`prjct`,`sub_prj`, `rent_req_amt`,`paid_rent_amt`,`status`) VALUES ('$lastid','$payreq_id','$orgnstn','$rent_yr','$rnt_month','$rent_typ','$purpose','$rnt_code', '$rnt_dt','$req_for','$project_id','$sub_project_id','$request_amount','$request_amount','1')");
                                if ($finpaymentdetails) {
                                    echo 1;
                                }
                            }
                        } 
                    }else {
                        $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                        if ($updatedetails) {
                            echo 22;
                        }
                    }
            }else if ($request_for == 'HR') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `hr_employee_salary_report` WHERE `id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->req_id;
                $req_for = $exdett->emp_id;
                $req_for_emp_code = $exdett->employ_id;
                $orgname = $exdett->org_nm;
                $location = $exdett->location_id;
                $month = '';
                $sp_amount = $exdett->net_pay;
                $sp_remarks = 'online payment';
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$request_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$lastid','$req_num','$req_for','$orgname','$location','$month','$sp_amount','$sp_remarks','1')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    if ($updatedetails) {
                        echo 22;
                    }
                }
                
            }
        } else {
            if ($request_for == 'expense' || $request_for == 'Expense') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->req_no;
                $req_for = $exdett->req_for;
                $req_for_emp_code = $exdett->req_for_emp_code;
                $project_id = $exdett->project_id;
                $sub_project_id = $exdett->sub_project_id;
                $bill_milestone = $exdett->bill_milestone;
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$request_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`,`expreqno`, `exp_req_amt`, `paid_exp_amt`,`other_charge`,`other_charge_amnt`, `total_amnt`,`status`) VALUES ('$lastid','$request_num','$req_for','$req_for_emp_code','$project_id','$sub_project_id','$bill_milestone','$req_num', '$request_amount','$request_amount','0', '0', '0','1')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                }
            } else if ($request_for == 'Vendor') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->pr_num;
                $req_for = $exdett->party_name;
                $project_id = '';
                $sub_project_id = $exdett->sub_prj;
                $jobordernum = $exdett->order_num;
                $bms = $exdett->bms;
                $jobodr_val = '';
                $wrk_dscrptn = '';
                $subprjct_val = '';
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$request_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`,`bmsnm`, `wrk_dscrptn`, `subprjct_val`,`rqst_amt`,`paid_amnt`, `status`) VALUES ('$lastid','$request_num','$req_for','$project_id','$jobordernum','$jobodr_val','$sub_project_id','$bms', '$wrk_dscrptn','$subprjct_val','$request_amount', '$request_amount', '1')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    if ($updatedetails) {
                        echo 22;
                    }
                }
            } else if ($request_for == 'Rent') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` WHERE `id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->rnt_rqst_num; //rent request number
                $payreq_id = $exdett->payreq_id; //payment request id
                $req_for = $exdett->client; // client id
                $project_id = $exdett->p_id;
                $sub_project_id = $exdett->sp_id;
                $rentdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id` = '" . $payreq_id . "'");
                $reett = mysqli_fetch_object($rentdetails);
                $orgnstn = $reett->org_id;
                $rent_yr = $reett->year;
                $rnt_month = $reett->month;
                $rent_typ = $reett->type;
                $purpose = $reett->purpose;
                $rnt_code = $exdett->rnt_code;
                $rnt_dt =  '';
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','Debit','$request_amount','$bene_ficiary_name','online payment','','1', '1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`,`rnt_code`, `rnt_dt`, `client`,`prjct`,`sub_prj`, `rent_req_amt`,`paid_rent_amt`,`status`) VALUES ('$lastid','$payreq_id','$orgnstn','$rent_yr','$rnt_month','$rent_typ','$purpose','$rnt_code', '$rnt_dt','$req_for','$project_id','$sub_project_id','$request_amount','$request_amount','1')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    if ($updatedetails) {
                        echo 22;
                    }
                }
            }else if ($request_for == 'HR') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `hr_employee_salary_report` WHERE `id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->req_id;
                $req_for = $exdett->emp_id;
                $req_for_emp_code = $exdett->employ_id;
                $orgname = $exdett->org_nm;
                $location = $exdett->location_id;
                $month = '';
                $sp_amount = $exdett->net_pay;
                $sp_remarks = 'online payment';
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$request_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$lastid','$req_num','$req_for','$orgname','$location','$month','$sp_amount','$sp_remarks','1')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    if ($updatedetails) {
                        echo 22;
                    }
                }
                
            }
        }
    }else{
        echo 2;
    }
}
  
?>
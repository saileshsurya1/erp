<?php
  require_once('../../config.php');
  include('payfunction.php');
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
    //$allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo`='".$iblrefno."', `pending_code`='".$statuscode."', `pending_status`='".$statusdesc."',`last_updated`='".$date."' AND `customer_refnum` = '".$customerrefnum."'AND `transaction_date` = '".$transaction_date."'AND `makerid` = '".$MakerId."'AND `checkid` = '".$CheckerId."' WHERE `id`='".$lastinsertid."' AND `request_num` = '".$recordid."'");
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$iblrefno."', `pending_code` = '".$statuscode."', `pending_status` = '".$statusdesc."', `last_updated` = '".$date."', `customer_refnum` = '".$customerrefnum."', `transaction_date` = '".$transaction_date."', `makerid` = '".$MakerId."', `checkid` = '".$CheckerId."' WHERE `id` = '".$lastinsertid."' AND `request_num` = '".$recordid."'");
    if($allpayupqr){
      echo 1;
    }else{
      echo 2;
    }
  }
  $empid = $_SESSION['ERP_SESS_ID'];
  $created_on = date('Y-m-d H:i:s');
if (isset($_POST['parameter']) && $_POST['parameter'] == 'updatestatus' && isset($_POST['STATUSCODE']) && isset($_POST['STATUSDESC'])) {
    $iblrefno = $_POST['IBLREFNO'];
    $CUSTOMERREFNO = $_POST['CUSTOMERREFNO'];
    $STATUSCODE = $_POST['STATUSCODE'];
    $STATUSDESC = $_POST['STATUSDESC'];
    $date = date('Y-m-d');
    // // Update In Payment Approval Table
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `status_code`='" . $STATUSCODE . "', `status_description`='" . $STATUSDESC . "',`last_updated`='" . $date . "',`customer_refnum`='" . $CUSTOMERREFNO . "',`mode_of_payment`='Online' WHERE `IBLRefNo`='" . $iblrefno . "'");
    if ($allpayupqr) {
        $ledgerdetaisl = mysqli_query($con, "SELECT `request_num`,`request_for`,`bene_ficiary_name`,`organisation_id`,`transaction_date`,`request_amount`,`debit_account`,`IBLRefNo`,`status_code`,`status_description` FROM `fin_online_payment_details` WHERE IBLRefNo = '" . $iblrefno . "'");
        $leddett = mysqli_fetch_object($ledgerdetaisl);
        $request_num = $leddett->request_num;//vendor fin_all_payment_request (pay_request_id)
        $request_for = $leddett->request_for;
        $bene_ficiary_name = $leddett->bene_ficiary_name;
        $organisation_id = $leddett->organisation_id;
        $transaction_date = $leddett->transaction_date;
        $request_amount = $leddett->request_amount;
        $debit_account = $leddett->debit_account;
        $bankid = getDtls($con, 'typeto_name', 'fin_dyanamic_maping', 'ac_no', $debit_account);
        if ($STATUSDESC == 'Success' && $STATUSCODE == 'S') {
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
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`,`expreqno`, `exp_req_amt`, `paid_exp_amt`,`other_charge`,`other_charge_amnt`, `total_amnt`,`status`) VALUES ('$lastid','$request_num','$req_for','$req_for_emp_code','$project_id','$sub_project_id','$bill_milestone','$req_num', '$request_amount','$request_amount','0', '0', '0','1')");
                            $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('2','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                        
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('2','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                    if ($updatedetails) {
                        echo 1;
                    }
                }
            } else if ($request_for == 'Vendor') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->pr_num;
                $req_for = $exdett->party_name;
                $sub_project_id = $exdett->sub_prj;
                $jobordernum = $exdett->order_num;
                $bms = $exdett->bms;
                $jobodr_val = '';
                $wrk_dscrptn = '';
                $subprjct_val = '';
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $project_id = getDtls($con, 'prjnm', 'fin_payment_request_vendor', 'payreq_id', $request_num);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`,`bmsnm`, `wrk_dscrptn`, `subprjct_val`,`rqst_amt`,`paid_amnt`, `status`) VALUES ('$lastid','$request_num','$req_for','$project_id','$jobordernum','$jobodr_val','$sub_project_id','$bms', '$wrk_dscrptn','$subprjct_val','$request_amount', '$request_amount', '1')");
                            $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    } 
                }else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                    if ($updatedetails) {
                        echo 1;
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
                    $rnt_code = $exdett->rnt_code;;
                    $rnt_dt =  $exdett->rnt_pymnt_dt;
                    $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                    $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                    if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                        $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','Debit','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                        if ($finbankingimport) {
                            $lstid = mysqli_insert_id($con);
                            $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                            if ($finpaymententry) {
                                $lastid = mysqli_insert_id($con);
                                $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`,`rnt_code`, `rnt_dt`, `client`,`prjct`,`sub_prj`, `rent_req_amt`,`paid_rent_amt`,`status`) VALUES ('$lastid','$payreq_id','$orgnstn','$rent_yr','$rnt_month','$rent_typ','$purpose','$rnt_code', '$rnt_dt','$req_for','$project_id','$sub_project_id','$request_amount','$request_amount','1')");
                                $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                                if ($finpaymentdetails) {
                                    echo 1;
                                }
                            }
                        } 
                    }else {
                        $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                        $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                        if ($updatedetails) {
                            echo 1;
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
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$lastid','$req_num','$req_for','$orgname','$location','$month','$sp_amount','$sp_remarks','1')");
                            $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('3','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('3','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                    if ($updatedetails) {
                        echo 1;
                    }
                }
                
            }else if ($request_for == 'Arrear_Assignment') {
                $arrdetaisl = mysqli_query($con, "SELECT * FROM `hr_employee_salary_arrear_report` WHERE `id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($arrdetaisl);
                $arrprdetaisl = mysqli_query($con, "SELECT * FROM `hr_employee_salary_arrear_processing` WHERE `id` = '" . $exdett->unique_id . "'");
                $arrdett = mysqli_fetch_object($arrprdetaisl);
                $org_nm = getDtls($con, 'organisation', 'prj_organisation', 'id', $exdett->org_nm);
                $dept_nm = getDtls($con, 'dept_name', 'hr_department', 'id', $exdett->department_id);
                $emp_nm = getDtls($con, 'fullname', 'mstr_emp', 'id', $exdett->emp_id);
                $req_num = $exdett->req_id;
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                           $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_arrear` (`payent_id`,`pay_rqst_id`,`org_id`,`org_name`,`emp_id`,`emplyee_name`,`reqst_no`,`emp_code`,`dept_nm`,`dept_id`,`location`,`fromDate`,`toDate`,`arr_apy_days`,`arr_ctc_pay`,`net_arr_pay`,`other_charges_id`,`other_charge_amt`,`arrmessage`,`payment_status`,`created_on`) VALUES ('$lastid','$exdett->id','$exdett->org_nm','$org_nm','$exdett->emp_id','$emp_nm','$req_num','$exdett->employ_id','$dept_nm','$exdett->department_id','$exdett->location_id','$arrdett->frm_mnth','$arrdett->to_month','$exdett->arrear_day','$exdett->arrear_ctc_pay','$exdett->net_pay','0','0','Online Payment','2','$created_on'");
                            $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('4','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    }
                } else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('4','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                    if ($updatedetails) {
                        echo 1;
                    }
                }
                
            }else if ($request_for == 'Supplier') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->pr_num;
                
                $req_for = $exdett->party_name;
                $sub_project_id = $exdett->sub_prj;
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $supplierpay = 0;
                            $lastid = mysqli_insert_id($con);
                            $project_id = getDtls($con, 'prjctnm', 'fin_payment_request_supplier', 'payreq_id', $request_num);
                            $po_num = getDtls($con, 'po_num', 'fin_payment_request_supplier', 'payreq_id', $request_num);
                            $podate = getDtls($con, 'podt', 'fin_payment_request_supplier', 'payreq_id', $request_num);
                            $poamnt = getDtls($con, 'poamt', 'fin_payment_request_supplier', 'payreq_id', $request_num);
                            $split = explode("#",$req_num);
                            foreach($split as $s){
                                $prexpld = explode("/", $s);
                                $prtyp = $prexpld[0];
                                if($prtyp == 'S'){
                                    $condtn = "payreq_id = $request_num AND sreqnum = '$s'";
                                    $pr_numbr = getDtlsTwo($con, 'prnum', 'fin_payment_request_supplier_pr', $condtn);
                                    $subprj = getDtlsTwo($con, 'subprj', 'fin_payment_request_supplier_pr', $condtn);
                                    $subprjid = getDtlsTwo($con, 'subprjid', 'fin_payment_request_supplier_pr', $condtn);
                                    $bmsnm = getDtlsTwo($con, 'bmsnm', 'fin_payment_request_supplier_pr',$condtn);
                                    $pramnt = getDtlsTwo($con, 'pramt', 'fin_payment_request_supplier_pr',$condtn);
                                    $reqamt = getDtlsTwo($con, 'reqamt', 'fin_payment_request_supplier_pr',$condtn);
                                    if($reqamt != 0 || $reqamt != 0.00){
                                        $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`,`pr_numbr`, `subprj_nm`, `subprjid`, `bms_name`,`pramnt`,`pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`, `other_charges_id`, `other_charge_amt`, `request_amount`, `paid_amount`) VALUES ('$lastid','$request_num','$s','$req_for','$project_id','$po_num','$podate','$poamnt','$pr_numbr', '$subprj', '$subprjid', '$bmsnm','$pramnt','$reqamt','$reqamt','','','','1','','', '$reqamt', '$request_amount')");
                                        $supplierpay++;
                                    }
                                }else if($prtyp == 'ST'){
                                    $condtn = "payreq_id = $request_num AND streqnum = '$s'";
                                    $tr_reqamt = getDtlsTwo($con, 'trans_req', 'fin_payment_request_supplier_transport', $condtn);
                                    $trnsrsn = getDtlsTwo($con, 'trns_rsn', 'fin_payment_request_supplier_transport',$condtn);
                                    if($tr_reqamt != 0 || $tr_reqamt != 0.00){
                                        $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`,`pr_numbr`, `subprj_nm`, `subprjid`, `bms_name`,`pramnt`,`pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`, `other_charges_id`, `other_charge_amt`, `request_amount`, `paid_amount`) VALUES ('$lastid','$request_num','$s','$req_for','$project_id','$po_num','$podate','$poamnt','', '', '', '','','','','$trnsrsn','$tr_reqamt','$tr_reqamt','1','','', '$tr_reqamt', '$request_amount')");
                                        $supplierpay++;
                                    }
                                }
                            }
                            $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                            if ($supplierpay>0) {
                                echo 1;
                            }
                        }
                    } 
                }else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                    if ($updatedetails) {
                        echo 1;
                    }
                }
                
            }else if ($request_for == 'Transporter') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->pr_num;
                $req_for = $exdett->party_name;
                $sub_project_id = $exdett->sub_prj;
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $project_id = getDtls($con, 'prjid', 'fin_payment_request_transporter', 'payreq_id', $request_num);
                            $po_num = getDtls($con, 'po_no', 'fin_payment_request_transporter', 'payreq_id', $request_num);
                            $subprj = getDtls($con, 'subprj_id', 'fin_payment_request_transporter', 'payreq_id', $request_num);
                            $bmsnm = getDtls($con, 'bms_id', 'fin_payment_request_transporter', 'payreq_id', $request_num);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_transporter` (`payent_id`, `pay_rqst_id`, `trnsprtrnm`,`prjctnm`,`subprjnm`,`bmsnm`,`ponum`,`place_from`, `place_to`, `distance`,`material_nm`,`mtrl_weight`, `service_typ`, `lry_model`, `dala_typ`, `carrycap`, `totalamnt`, `rateper_km`, `rateper_kg`, `adv_prcnt`,`adv_amt`,`final_amnt`,`other_charges_id`,`other_charge_amt`,`trns_req_amt`,`paidamnt`,`status`) VALUES ('$lastid','$request_num','$req_for','$project_id','$subprj','$bmsnm','$po_num','','','','','','','','','','','','','','','','','','$request_amount','$request_amount','1')");
                            $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    } 
                }else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                    if ($updatedetails) {
                        echo 1;
                    }
                }
                
            }else if ($request_for == 'Others') {
                $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
                $exdett = mysqli_fetch_object($expdetaisl);
                $req_num = $exdett->pr_num;
                $req_for = $exdett->party_name;
                $sub_project_id = $exdett->sub_prj;
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
                if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                    $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
                    if ($finbankingimport) {
                        $lstid = mysqli_insert_id($con);
                        $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
                        if ($finpaymententry) {
                            $lastid = mysqli_insert_id($con);
                            $othrhead = getDtls($con, 'othrhead', 'fin_payment_request_others', 'payreq_id', $request_num);
                            $prjid = getDtls($con, 'prjid', 'fin_payment_request_others', 'payreq_id', $request_num);
                            $subprj_id = getDtls($con, 'subprj_id', 'fin_payment_request_others', 'payreq_id', $request_num);
                            $particlr = getDtls($con, 'prtclr', 'fin_payment_request_others', 'payreq_id', $request_num);
                            $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_others` (`payent_id`, `pay_rqst_id`, `othrhd`,`prj_name`,`sprj_name`,`particlr`,`other_charges_id`,`other_charge_amt`, `transctn_for_othr`, `proj_id`,`subproj_id`,`unitnm_id`, `othr_req_amt`, `paid_othr_amt`, `status`) VALUES ('$lastid','$request_num','$othrhead','$prjid','$subprj_id','$particlr','','','','','','','$request_amount','$request_amount','1')");
                            $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                            if ($finpaymentdetails) {
                                echo 1;
                            }
                        }
                    } 
                }else {
                    $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
                    $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
                    if ($updatedetails) {
                        echo 1;
                    }
                }
                
            }
        }
        // else if (($STATUSDESC != 'Expired' && $STATUSCODE == 'J') || ($STATUSDESC != 'Success' && $STATUSCODE != 'S')) {
        //     if ($request_for == 'expense' || $request_for == 'Expense') {
        //         $expdetaisl = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `id` = '" . $request_num . "'");
        //         $exdett = mysqli_fetch_object($expdetaisl);
        //         $req_num = $exdett->req_no;
        //         $req_for = $exdett->req_for;
        //         $req_for_emp_code = $exdett->req_for_emp_code;
        //         $project_id = $exdett->project_id;
        //         $sub_project_id = $exdett->sub_project_id;
        //         $bill_milestone = $exdett->bill_milestone;
        //         $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
        //         $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
        //         if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
        //             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
        //             if ($finbankingimport) {
        //                 $lstid = mysqli_insert_id($con);
        //                 $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
        //                 if ($finpaymententry) {
        //                     $lastid = mysqli_insert_id($con);
        //                     $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`,`expreqno`, `exp_req_amt`, `paid_exp_amt`,`other_charge`,`other_charge_amnt`, `total_amnt`,`status`) VALUES ('$lastid','$request_num','$req_for','$req_for_emp_code','$project_id','$sub_project_id','$bill_milestone','$req_num', '$request_amount','$request_amount','0', '0', '0','1')");
        //                     $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('2','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //                     if ($finpaymentdetails) {
        //                         echo 1;
        //                     }
        //                 }
        //             }
        //         } else {
        //             $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
        //             $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('2','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //             if ($updatedetails) {
        //                 echo 1;
        //             }
        //         }
        //     } else if ($request_for == 'Vendor') {
        //         $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
        //         $exdett = mysqli_fetch_object($expdetaisl);
        //         $req_num = $exdett->pr_num;
        //         $req_for = $exdett->party_name;
        //         $sub_project_id = $exdett->sub_prj;
        //         $jobordernum = $exdett->order_num;
        //         $bms = $exdett->bms;
        //         $jobodr_val = '';
        //         $wrk_dscrptn = '';
        //         $subprjct_val = '';
        //         $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
        //         $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
        //         if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
        //             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
        //             if ($finbankingimport) {
        //                 $lstid = mysqli_insert_id($con);
        //                 $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
        //                 if ($finpaymententry) {
        //                     $lastid = mysqli_insert_id($con);
        //                     $project_id = getDtls($con, 'prjnm', 'fin_payment_request_vendor', 'payreq_id', $request_num);
        //                     $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`,`bmsnm`, `wrk_dscrptn`, `subprjct_val`,`rqst_amt`,`paid_amnt`, `status`) VALUES ('$lastid','$request_num','$req_for','$project_id','$jobordernum','$jobodr_val','$sub_project_id','$bms', '$wrk_dscrptn','$subprjct_val','$request_amount', '$request_amount', '1')");
        //                     $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //                     if ($finpaymentdetails) {
        //                         echo 1;
        //                     }
        //                 }
        //             } 
        //         }else {
        //             $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
        //             $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //             if ($updatedetails) {
        //                 echo 1;
        //             }
        //         }
        //     } else if ($request_for == 'Rent') {
        //             $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` WHERE `id` = '" . $request_num . "'");
        //             $exdett = mysqli_fetch_object($expdetaisl);
        //             $req_num = $exdett->rnt_rqst_num; //rent request number
        //             $payreq_id = $exdett->payreq_id; //payment request id
        //             $req_for = $exdett->client; // client id
        //             $project_id = $exdett->p_id;
        //             $sub_project_id = $exdett->sp_id;
        //             $rentdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id` = '" . $payreq_id . "'");
        //             $reett = mysqli_fetch_object($rentdetails);
        //             $orgnstn = $reett->org_id;
        //             $rent_yr = $reett->year;
        //             $rnt_month = $reett->month;
        //             $rent_typ = $reett->type;
        //             $purpose = $reett->purpose;
        //             $rnt_code = $exdett->rnt_code;;
        //             $rnt_dt =  $exdett->rnt_pymnt_dt;
        //             $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
        //             $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
        //             if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
        //                 $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','Debit','$request_amount','$bene_ficiary_name','online payment','','1','1')");
        //                 if ($finbankingimport) {
        //                     $lstid = mysqli_insert_id($con);
        //                     $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
        //                     if ($finpaymententry) {
        //                         $lastid = mysqli_insert_id($con);
        //                         $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`,`rnt_code`, `rnt_dt`, `client`,`prjct`,`sub_prj`, `rent_req_amt`,`paid_rent_amt`,`status`) VALUES ('$lastid','$payreq_id','$orgnstn','$rent_yr','$rnt_month','$rent_typ','$purpose','$rnt_code', '$rnt_dt','$req_for','$project_id','$sub_project_id','$request_amount','$request_amount','1')");
        //                         $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //                         if ($finpaymentdetails) {
        //                             echo 1;
        //                         }
        //                     }
        //                 } 
        //             }else {
        //                 $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
        //                 $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //                 if ($updatedetails) {
        //                     echo 1;
        //                 }
        //             }
        //     }else if ($request_for == 'HR') {
        //         $expdetaisl = mysqli_query($con, "SELECT * FROM `hr_employee_salary_report` WHERE `id` = '" . $request_num . "'");
        //         $exdett = mysqli_fetch_object($expdetaisl);
        //         $req_num = $exdett->req_id;
        //         $req_for = $exdett->emp_id;
        //         $req_for_emp_code = $exdett->employ_id;
        //         $orgname = $exdett->org_nm;
        //         $location = $exdett->location_id;
        //         $month = '';
        //         $sp_amount = $exdett->net_pay;
        //         $sp_remarks = 'online payment';
        //         $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
        //         $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
        //         if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
        //             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
        //             if ($finbankingimport) {
        //                 $lstid = mysqli_insert_id($con);
        //                 $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','2', '0', '0','','','1','online payment')");
        //                 if ($finpaymententry) {
        //                     $lastid = mysqli_insert_id($con);
        //                     $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$lastid','$req_num','$req_for','$orgname','$location','$month','$sp_amount','$sp_remarks','1')");
        //                     $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('3','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //                     if ($finpaymentdetails) {
        //                         echo 1;
        //                     }
        //                 }
        //             }
        //         } else {
        //             $updatedetails = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='2' WHERE preqnum = '" . $req_num . "'");
        //             $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('3','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //             if ($updatedetails) {
        //                 echo 1;
        //             }
        //         }
                
        //     }else if ($request_for == 'Supplier') {
        //         $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
        //         $exdett = mysqli_fetch_object($expdetaisl);
        //         $req_num = $exdett->pr_num;
        //         $req_for = $exdett->party_name;
        //         $sub_project_id = $exdett->sub_prj;
        //         $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
        //         $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
        //         if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
        //             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
        //             if ($finbankingimport) {
        //                 $lstid = mysqli_insert_id($con);
        //                 $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
        //                 if ($finpaymententry) {
        //                     $lastid = mysqli_insert_id($con);
        //                     $project_id = getDtls($con, 'prjctnm', 'fin_payment_request_supplier', 'payreq_id', $request_num);
        //                     $po_num = getDtls($con, 'po_num', 'fin_payment_request_supplier', 'payreq_id', $request_num);
        //                     $podate = getDtls($con, 'podt', 'fin_payment_request_supplier', 'payreq_id', $request_num);
        //                     $poamnt = getDtls($con, 'poamt', 'fin_payment_request_supplier', 'payreq_id', $request_num);
        //                     $split = explode("#",$req_num);
        //                     foreach($split as $s){
        //                         $prexpld = explode("/", $s);
        //                         $prtyp = $prexpld[0];
        //                         $supplierpay = 0;
        //                         if($prtyp == 'S'){
        //                             $condtn = "payreq_id = $request_num AND sreqnum = '$s'";
        //                             $pr_numbr = getDtlsTwo($con, 'prnum', 'fin_payment_request_supplier_pr', $condtn);
        //                             $subprj = getDtlsTwo($con, 'subprj', 'fin_payment_request_supplier_pr', $condtn);
        //                             $subprjid = getDtlsTwo($con, 'subprjid', 'fin_payment_request_supplier_pr', $condtn);
        //                             $bmsnm = getDtlsTwo($con, 'bmsnm', 'fin_payment_request_supplier_pr',$condtn);
        //                             $pramnt = getDtlsTwo($con, 'pramt', 'fin_payment_request_supplier_pr',$condtn);
        //                             $reqamt = getDtlsTwo($con, 'reqamt', 'fin_payment_request_supplier_pr',$condtn);
        //                             if($reqamt != 0 || $reqamt != 0.00){
        //                                 $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`,`pr_numbr`, `subprj_nm`, `subprjid`, `bms_name`,`pramnt`,`pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`, `other_charges_id`, `other_charge_amt`, `request_amount`, `paid_amount`) VALUES ('$lastid','$request_num','$s','$req_for','$project_id','$po_num','$podate','$poamnt','$pr_numbr', '$subprj', '$subprjid', '$bmsnm','$pramnt','$reqamt','$reqamt','','','','1','','', '$reqamt', '$request_amount')");
        //                                 $supplierpay++;
        //                             }
        //                         }else if($prtyp == 'ST'){
        //                             $condtn = "payreq_id = $request_num AND streqnum = '$s'";
        //                             $tr_reqamt = getDtlsTwo($con, 'trans_req', 'fin_payment_request_supplier_transport', $condtn);
        //                             $trnsrsn = getDtlsTwo($con, 'trns_rsn', 'fin_payment_request_supplier_transport',$condtn);
        //                             if($tr_reqamt != 0 || $tr_reqamt != 0.00){
        //                                 $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`,`pr_numbr`, `subprj_nm`, `subprjid`, `bms_name`,`pramnt`,`pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`, `other_charges_id`, `other_charge_amt`, `request_amount`, `paid_amount`) VALUES ('$lastid','$request_num','$s','$req_for','$project_id','$po_num','$podate','$poamnt','', '', '', '','','','','$trnsrsn','$tr_reqamt','$tr_reqamt','1','','', '$tr_reqamt', '$request_amount')");
        //                                 $supplierpay++;
        //                             }
        //                         }
        //                     }
        //                     $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //                     if ($supplierpay>0) {
        //                         echo 1;
        //                     }
        //                 }
        //             } 
        //         }
        //     }else if ($request_for == 'Transporter') {
        //         $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
        //         $exdett = mysqli_fetch_object($expdetaisl);
        //         $req_num = $exdett->pr_num;
        //         $req_for = $exdett->party_name;
        //         $sub_project_id = $exdett->sub_prj;
        //         $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
        //         $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
        //         if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
        //             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
        //             if ($finbankingimport) {
        //                 $lstid = mysqli_insert_id($con);
        //                 $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
        //                 if ($finpaymententry) {
        //                     $lastid = mysqli_insert_id($con);
        //                     $project_id = getDtls($con, 'prjid', 'fin_payment_request_transporter', 'payreq_id', $request_num);
        //                     $po_num = getDtls($con, 'po_no', 'fin_payment_request_transporter', 'payreq_id', $request_num);
        //                     $subprj = getDtls($con, 'subprj_id', 'fin_payment_request_transporter', 'payreq_id', $request_num);
        //                     $bmsnm = getDtls($con, 'bms_id', 'fin_payment_request_transporter', 'payreq_id', $request_num);
        //                     $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_transporter` (`payent_id`, `pay_rqst_id`, `trnsprtrnm`,`prjctnm`,`subprjnm`,`bmsnm`,`ponum`,`place_from`, `place_to`, `distance`,`material_nm`,`mtrl_weight`, `service_typ`, `lry_model`, `dala_typ`, `carrycap`, `totalamnt`, `rateper_km`, `rateper_kg`, `adv_prcnt`,`adv_amt`,`final_amnt`,`other_charges_id`,`other_charge_amt`,`trns_req_amt`,`paidamnt`,`status`) VALUES ('$lastid','$request_num','$req_for','$project_id','$subprj','$bmsnm','$po_num','','','','','','','','','','','','','','','','','','$request_amount','$request_amount','1')");
        //                     $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //                     if ($finpaymentdetails) {
        //                         echo 1;
        //                     }
        //                 }
        //             } 
        //         }
                
        //     }else if ($request_for == 'Others') {
        //         $expdetaisl = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $request_num . "'");
        //         $exdett = mysqli_fetch_object($expdetaisl);
        //         $req_num = $exdett->pr_num;
        //         $req_for = $exdett->party_name;
        //         $sub_project_id = $exdett->sub_prj;
        //         $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $req_num . "'");
        //         $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $req_num . "'");
        //         if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
        //             $finbankingimport = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`,`dscrptn`,`reference`,`is_pay_asgnd`,`is_pay_aprvd`) VALUES ('0','$transaction_date','$req_num','$debit_account','online','$request_amount','$bene_ficiary_name','online payment','','1','1')");
        //             if ($finbankingimport) {
        //                 $lstid = mysqli_insert_id($con);
        //                 $finpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`,`payment_mode`,`orgnsn_name`,`trnscto`, `payee_nm`, `pay_assgn_stat`,`pay_approval_stat`,`frst_apprv`, `sec_apprv`,`frst_apprv_date`,`sec_apprv_date`,`status`,`remarks`) VALUES ('$CUSTOMERREFNO','$lstid','0','$bankid','$req_num','Debit','Online','$organisation_id','$request_for', '$bene_ficiary_name','1','1', '0', '0','','','1','online payment')");
        //                 if ($finpaymententry) {
        //                     $lastid = mysqli_insert_id($con);
        //                     $othrhead = getDtls($con, 'othrhead', 'fin_payment_request_others', 'payreq_id', $request_num);
        //                     $prjid = getDtls($con, 'prjid', 'fin_payment_request_others', 'payreq_id', $request_num);
        //                     $subprj_id = getDtls($con, 'subprj_id', 'fin_payment_request_others', 'payreq_id', $request_num);
        //                     $particlr = getDtls($con, 'prtclr', 'fin_payment_request_others', 'payreq_id', $request_num);
        //                     $finpaymentdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_others` (`payent_id`, `pay_rqst_id`, `othrhd`,`prj_name`,`sprj_name`,`particlr`,`other_charges_id`,`other_charge_amt`, `transctn_for_othr`, `proj_id`,`subproj_id`,`unitnm_id`, `othr_req_amt`, `paid_othr_amt`, `status`) VALUES ('$lastid','$request_num','$othrhead','$prjid','$subprj_id','$particlr','','','','','','','$request_amount','$request_amount','1')");
        //                     $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('1','$request_num','','$bankid','$empid','Online payment($STATUSDESC)','$request_for','$created_on')");
        //                     if ($finpaymentdetails) {
        //                         echo 1;
        //                     }
        //                 }
        //             } 
        //         }
        //     }
        // }
    }else{
        echo 2;
    }
}
  
?>
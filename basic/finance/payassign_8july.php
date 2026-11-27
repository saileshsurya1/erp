<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['payasgn'])) // Add query
  { 
    $bnkimprt_id = $_GET['bimpid'];
    // $preqnum = mysqli_real_escape_string($con, $_POST['preqnum']);
    $statement_id = mysqli_real_escape_string($con, $_POST['stmnt_prvw']);
    $bankacc_id = mysqli_real_escape_string($con, $_POST['bankacc_id']);
    $trnsc_type = mysqli_real_escape_string($con, $_POST['trnsc_type']);
    $orgnsn_name = mysqli_real_escape_string($con, $_POST['pay_orgnstn']);
    $trnscto = mysqli_real_escape_string($con, $_POST['trnscto']);
    $payee_nm = mysqli_real_escape_string($con, $_POST['payee_nm']);
    $paid_amnt = mysqli_real_escape_string($con, $_POST['paidamt']);
    $created_on = date('Y-m-d H:i:s');

    // Main Payment Entry Table Insertion
    $insqry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `orgnsn_name`, `trnscto`, `payee_nm`, `pay_assgn_stat`, `pay_approval_stat`, `status`) VALUES ('$bnkimprt_id', '$statement_id', '$bankacc_id', '', '$trnsc_type', '$orgnsn_name', '$trnscto', '$payee_nm', '1', '0', '1')");

    $pentry_last_id = mysqli_insert_id($con);

    if ($insqry) {

      if ($trnscto == "Vendor") { // If Transaction Type is 'Vendor'
        $vndrnm = mysqli_real_escape_string($con, $_POST['vndrnm']);
        $prjct_name = mysqli_real_escape_string($con, $_POST['prjct_name']);
        $jobodr_num = mysqli_real_escape_string($con, $_POST['jobodr_num']);
        $jobodr_val = mysqli_real_escape_string($con, $_POST['jobodr_val']);
        $subprjct_nm = mysqli_real_escape_string($con, $_POST['subprjct_nm  ']);
        $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
        $wrk_dscrptn = mysqli_real_escape_string($con, $_POST['wrk_dscrptn']);
        $subprjct_val = mysqli_real_escape_string($con, $_POST['subprjct_val']);

        $vndrinqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`, `bmsnm`, `wrk_dscrptn`, `subprjct_val`, `rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '$vndrnm', '$prjct_name', '$jobodr_num', '$jobodr_val', '$subprjct_nm', '$bmsnm', '$wrk_dscrptn', '$subprjct_val', '0', '$paid_amnt', '1')");
      }

      else if ($trnscto == "Supplier") { // If Transaction Type is 'Supplier'
        $suplrnm = mysqli_real_escape_string($con, $_POST['suplrnm']);
        $prj_name = mysqli_real_escape_string($con, $_POST['prj_name']);
        $ponum = mysqli_real_escape_string($con, $_POST['ponum']);
        $podate = mysqli_real_escape_string($con, $_POST['podate']);
        $poamnt = mysqli_real_escape_string($con, $_POST['poamnt']);
        $spreq_typ = mysqli_real_escape_string($con, $_POST['spreq_typ']);
        if ($spreq_typ == "PR") {
          $pr_numbr = mysqli_real_escape_string($con, $_POST['pr_numbr']);
          $subprj_nm = mysqli_real_escape_string($con, $_POST['subprj_nm']);
          $bms_name = mysqli_real_escape_string($con, $_POST['bms_name']);
          $pramnt = mysqli_real_escape_string($con, $_POST['pramnt']);
          $trnsrsn = '';
          $pr_paid_amnt = $paid_amnt;
        } 
        else {
          $pr_numbr = '';
          $subprj_nm = '';
          $bms_name = '';
          $pramnt = '';
          $trnsrsn = mysqli_real_escape_string($con, $_POST['trnsrsn']);
          $trns_paid_amnt = $paid_amnt;
        }
        
        $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '$pr_numbr', '$subprj_nm', '$bms_name', '$pramnt', '0', '$pr_paid_amnt', '$trnsrsn', '0', '$trns_paid_amnt', '1')");
      }

      else if ($trnscto == "Transporter") { // If Transaction Type is 'Transporter'
        $trnsprtrnm = mysqli_real_escape_string($con, $_POST['trnsprtrnm']);
        $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']);
        $subprjnm = mysqli_real_escape_string($con, $_POST['subprjnm']);
        $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
        $ponum = mysqli_real_escape_string($con, $_POST['ponum']);
        $place_from = mysqli_real_escape_string($con, $_POST['place_from']);
        $place_to = mysqli_real_escape_string($con, $_POST['place_to']);
        $distance = mysqli_real_escape_string($con, $_POST['distance']);
        $material_nm = mysqli_real_escape_string($con, $_POST['material_nm']);
        $mtrl_weight = mysqli_real_escape_string($con, $_POST['mtrl_weight']);
        $service_typ = mysqli_real_escape_string($con, $_POST['service_typ']);
        $lry_model = mysqli_real_escape_string($con, $_POST['lry_model']);
        $dala_typ = mysqli_real_escape_string($con, $_POST['dala_typ']);
        $carrycap = mysqli_real_escape_string($con, $_POST['carrycap']);
        $totalamnt = mysqli_real_escape_string($con, $_POST['totalamnt']);
        $rateper_km = mysqli_real_escape_string($con, $_POST['rateper_km']);
        $rateper_kg = mysqli_real_escape_string($con, $_POST['rateper_kg']);
        // $adv_prcnt = mysqli_real_escape_string($con, $_POST['adv_prcnt']);
        // $adv_amt = mysqli_real_escape_string($con, $_POST['adv_amt']);
        // $final_amnt = mysqli_real_escape_string($con, $_POST['final_amnt']);
        // $trns_req_amt = mysqli_real_escape_string($con, $_POST['trns_req_amt']);

        $trnsptqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_transporter` (`payent_id`, `pay_rqst_id`, `trnsprtrnm`, `prjctnm`, `subprjnm`, `bmsnm`, `ponum`, `place_from`, `place_to`, `distance`, `material_nm`, `mtrl_weight`, `service_typ`, `lry_model`, `dala_typ`, `carrycap`, `totalamnt`, `rateper_km`, `rateper_kg`, `adv_prcnt`, `adv_amt`, `final_amnt`, `trns_req_amt`, `paidamnt`, `status`) VALUES ('$pentry_last_id', '0', '$trnsprtrnm', '$prjctnm', '$subprjnm', '$bmsnm', '$ponum', '$place_from', '$place_to', '$distance', '$material_nm', '$mtrl_weight', '$service_typ', '$lry_model', '$dala_typ', '$carrycap', '$totalamnt', '$rateper_km', '$rateper_kg', '0', '0', '0', '0', '$paid_amnt', '1')");
      }

      else if ($trnscto == "GST") { // If Transaction Type is 'GST'
        $organisation = mysqli_real_escape_string($con, $_POST['organisation']);
        $state_nm = mysqli_real_escape_string($con, $_POST['state_nm']);
        $gstnum = mysqli_real_escape_string($con, $_POST['gstnum']);
        $fromdate = mysqli_real_escape_string($con, $_POST['fromdate']);
        $todate = mysqli_real_escape_string($con, $_POST['todate']);

        $gsttqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_gst` (`payent_id`, `pay_rqst_id`, `organisation`, `state_nm`, `gstnum`, `gst_req_amt`, `fromdate`, `todate`, `paid_gst_amt`, `status`) VALUES ('$pentry_last_id', '0', '$organisation', '$state_nm', '$gstnum', '0', '$fromdate', '$todate', '$paid_amnt', '1')");
      }

      else if ($trnscto == "Withdraw") { // If Transaction Type is 'Withdraw'
        $wdrawer_nm = mysqli_real_escape_string($con, $_POST['wdrawer_nm']);

        $ownrwdqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_owner_withdraw` (`payent_id`, `pay_rqst_id`, `wdrawer_nm`, `withdrw_req_amt`, `paid_wd_amt`, `status`) VALUES ('$pentry_last_id', '0', '$wdrawer_nm', '0', '$paid_amnt', '1')");
      }

      // else if ($trnscto == "EMI") { // If Transaction Type is 'EMI'
      //   $loanaccno = mysqli_real_escape_string($con, $_POST['loanaccno']);
      //   $bknconm = mysqli_real_escape_string($con, $_POST['bknconm']);
      //   $bnknbfco = mysqli_real_escape_string($con, $_POST['bnknbfco']);
      //   $reqprddt = mysqli_real_escape_string($con, $_POST['reqprddt']);

      //   $emitqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_emi` (`unq_code`, `reqnum`, `loanaccno`, `bknconm`, `bnknbfco`, `reqprddt`, `status`) VALUES ('$unique_code', '$preqnum', '$loanaccno', '$bknconm', '$bnknbfco', '$reqprddt', '1')");
      // }

      else if ($trnscto == "Collection") { // If Transaction Type is 'Collection'
        $debtor_typ = mysqli_real_escape_string($con, $_POST['debtor_typ']);
        $clientnm = mysqli_real_escape_string($con, $_POST['clientnm']);

        $ownrwdqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_collection` (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `col_req_amt`, `paid_col_amt`, `status`) VALUES ('$pentry_last_id', '0', '$debtor_typ', '$clientnm', '0', '$paid_amnt', '1')");
      }

      else if ($trnscto == "Expense") { // If Transaction Type is 'Expense'
        $expns_for = mysqli_real_escape_string($con, $_POST['expns_for']);
        $exp_for_empcode = mysqli_real_escape_string($con, $_POST['exp_for_empcode']);
        $prjct = mysqli_real_escape_string($con, $_POST['prjct']);
        $sub_prjct = mysqli_real_escape_string($con, $_POST['sub_prjct']);
        $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);

        $empsqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`, `exp_req_amt`, `paid_exp_amt`, `status`) VALUES ('$pentry_last_id', '0', '$expns_for', '$exp_for_empcode', '$prjct', '$sub_prjct', '$bmsnm', '0', '$paid_amnt', '1')");
      }

      else if ($trnscto == "Rent") { // If Transaction Type is 'Rent'
        $orgnstn = mysqli_real_escape_string($con, $_POST['org_id']);
        $rent_yr = mysqli_real_escape_string($con, $_POST['year']);
        $rnt_month = mysqli_real_escape_string($con, $_POST['month']);
        $rent_typ = mysqli_real_escape_string($con, $_POST['type']);
        $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
        $rnt_code = mysqli_real_escape_string($con, $_POST['rnt_code']);
        $rnt_dt = mysqli_real_escape_string($con, $_POST['rnt_dt']);
        $client = mysqli_real_escape_string($con, $_POST['client']);
        $prjct = mysqli_real_escape_string($con, $_POST['p_id']);
        $sub_prj = mysqli_real_escape_string($con, $_POST['sp_id']);

        $empsqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`, `rnt_code`, `rnt_dt`, `client`, `prjct`, `sub_prj`, `rent_req_amt`, `paid_rent_amt`, `status`) VALUES ('$pentry_last_id', '0', '$orgnstn', '$rent_yr', '$rnt_month', '$rent_typ', '$purpose', '$rnt_code', '$rnt_dt', '$client', '$prjct', '$sub_prj', '0', '$paid_amnt', '1')");
      }

      else if ($trnscto == "DD") { // If Transaction Type is 'DD'
        $ddno = mysqli_real_escape_string($con, $_POST['ddno']);
        $ddpurpose = mysqli_real_escape_string($con, $_POST['ddpurpose']);
        $ddexprsn = mysqli_real_escape_string($con, $_POST['ddexprsn']);
        $ddbenificiary = mysqli_real_escape_string($con, $_POST['ddbenificiary']);
        $ddmessage = mysqli_real_escape_string($con, $_POST['ddmessage']);

        $empsqdd = mysqli_query($con, "INSERT INTO `fin_payment_entry_dd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`, `ddno`, `purpose`, `exprsn`, `benificiary`, `dd_message`, `dd_rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '', '', '', '$ddno', '$ddpurpose', '$ddexprsn', '$ddbenificiary', '$ddmessage', '0', '$paid_amnt', '1')");
      }

      else if ($trnscto == "FD") { // If Transaction Type is 'FD'
        $fdno = mysqli_real_escape_string($con, $_POST['fdno']);
        $fdpurpose = mysqli_real_escape_string($con, $_POST['fdpurpose']);
        $fdmessage = mysqli_real_escape_string($con, $_POST['fdmessage']);

        $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`, `fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '', '', '', '$fdno', '$fdpurpose', '$fdmessage', '0', '$paid_amnt', '1')");
       
      }

      else if ($trnscto == "Cheque") { // If Transaction Type is 'Cheque'
        $chqno = mysqli_real_escape_string($con, $_POST['chqno']);
        $chqpurpose = mysqli_real_escape_string($con, $_POST['chqpurpose']);
        $chqclient = mysqli_real_escape_string($con, $_POST['chqclient']);
        $chqmessage = mysqli_real_escape_string($con, $_POST['chqmessage']);

        $empsqchq = mysqli_query($con, "INSERT INTO `fin_payment_entry_chq` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`, `chqno`, `purpose`, `chqclient`, `chqmessage`, `chq_rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '', '', '', '$chqno', '$chqpurpose', '$chqclient', '$chqmessage', '0', '$paid_amnt', '1')");
      }

      else if ($trnscto == "Salary Advance") { // If Transaction Type is 'Salary Advance'

        $statement_id = mysqli_real_escape_string($con, $_POST['stmnt_prvw']);
        $bankacc_id = mysqli_real_escape_string($con, $_POST['bankacc_id']);
        $trnsc_type = mysqli_real_escape_string($con, $_POST['trnsc_type']);
        $orgnsn_name = mysqli_real_escape_string($con, $_POST['pay_orgnstn']);
        $trnscto = mysqli_real_escape_string($con, $_POST['trnscto']);
        $payee_nm = mysqli_real_escape_string($con, $_POST['payee_nm']);
        $paid_amnt = mysqli_real_escape_string($con, $_POST['paidamt']);

        $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
        $sa_remarks = mysqli_real_escape_string($con, $_POST['sa_remarks']);
        $esa_id = mysqli_real_escape_string($con, $_POST['esa_id']);

        $sadqr = mysqli_query($con, "SELECT `early_sal_req_id` FROM `hr_earlysalary_emi_details` WHERE `esadv_id`='$esa_id'");
        $sadtls = mysqli_fetch_object($sadqr);
        $early_sal_req_id = $sadtls->early_sal_req_id;

        $updates=mysqli_query($con,"UPDATE fin_payment_entry SET preqnum='$early_sal_req_id' WHERE id = '$pentry_last_id'");

        $empsqsa = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_adv` (`payent_id`, `early_sal_req_id`, `fullname_id`, `purpose`, `message`, `esadv_id`, `esalapproved_amount`, `amount_paid`, `status`) VALUES ('$pentry_last_id', '', '$benif_acc', '', '$sa_remarks', '$esa_id', '', '$paid_amnt', '1')");
      }

      else if ($trnscto == "Loan Advance") { // If Transaction Type is 'Loan Advance'
        $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
        $la_remarks = mysqli_real_escape_string($con, $_POST['la_remarks']);
        $loan_id = mysqli_real_escape_string($con, $_POST['loan_id']);

        $loanadqr = mysqli_query($con, "SELECT `req_id` FROM `hr_advanceloan_request` WHERE `loan_id`='$loan_id'");
        $ladtls = mysqli_fetch_object($loanadqr);
        $req_id = $ladtls->req_id;
        
        $loanapvamt = mysqli_query($con, "SELECT `approved_amount` FROM `hr_advanceloan_cheque_details` WHERE `req_id`='$req_id'");
        $laapmdtls = mysqli_fetch_object($loanapvamt);
        $approved_amount = $laapmdtls->approved_amount;
        $updates=mysqli_query($con,"UPDATE fin_payment_entry SET preqnum='$req_id' WHERE id = '$pentry_last_id'");

        $empsqla = mysqli_query($con, "INSERT INTO `fin_payment_entry_loan_adv` (`payent_id`, `req_id`, `fullname_id`, `purpose`, `message`, `l_amount`, `loan_id`, `status`) VALUES ('$pentry_last_id', '$req_id', '$benif_acc', '', '$la_remarks', '$paid_amnt', '$loan_id', '1')");
       
      }

      else if ($trnscto == "Asset Finance") { // If Transaction Type is 'Asset Finance'
        $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
        $af_remarks = mysqli_real_escape_string($con, $_POST['af_remarks']);
        $af_id = mysqli_real_escape_string($con, $_POST['af_id']);

        $loanadqr = mysqli_query($con, "SELECT `af_req_id` FROM `hr_assetfinance_request` WHERE `astfinl_id`='$af_id'");
        $ladtls = mysqli_fetch_object($loanadqr);
        $af_req_id = $ladtls->af_req_id;
        
        $updates=mysqli_query($con,"UPDATE fin_payment_entry SET preqnum='$af_req_id' WHERE id = '$pentry_last_id'");
       
        $empsqaf = mysqli_query($con, "INSERT INTO `fin_payment_entry_asset_fin` (`payent_id`, `af_req_id`, `name_id`, `afl_amount`, `purpose`, `message`, `astfinl_id`, `status`) VALUES ('$pentry_last_id', '', '$benif_acc', '$paid_amnt', '', '$af_remarks', '$af_id', '1')");
      }

      else if ($trnscto == "LC Processing") { // If Transaction Type is 'LC Processing'
        $lcnumid = mysqli_real_escape_string($con, $_POST['lcnumid']);
        $client = mysqli_real_escape_string($con, $_POST['client']);
        $amount = mysqli_real_escape_string($con, $_POST['amount']);
        $transc_dt = mysqli_real_escape_string($con, $_POST['transc_dt']);
        $total_amt = mysqli_real_escape_string($con, $_POST['total_amt']);
       
        $empsqlcp = mysqli_query($con, "INSERT INTO `fin_payment_entry_lc` (`payent_id`, `lc_id`, `client_id`, `transc_amt`, `transc_dt`, `total_amt`) VALUES ('$pentry_last_id', '$lcnumid', '$client', '$amount', '$transc_dt', '$total_amt')");

        $lc_id = mysqli_insert_id($con);
        $crgnumber = count($_POST['other_crg']);
        for($i=0; $i<$crgnumber; $i++)  
        {  
          $other_crg = $_POST['other_crg'][$i];
          $other_amt = $_POST['other_amt'][$i];

          $oth_entry = mysqli_query($con,"INSERT INTO `fin_payment_entry_lc_oth_charg`(`lcp_id`,`other_crg` ,`other_amt`) VALUES ('$lc_id', '$other_crg','$other_amt')");
        } 

        $invnumber = count($_POST['chkinv']);
        for($i=0; $i<$invnumber; $i++)  
        {  
          $chkinv = $_POST['chkinv'][$i];
          $prexpld = explode("/", $chkinv);
          $inv_no = $prexpld[0];

          $inv_entry = mysqli_query($con,"INSERT INTO `fin_payment_entry_lc_inv_charg`(`lcp_id`,`inv_no`) VALUES ('$lc_id', '$inv_no')");
        } 
      }

      else if ($trnscto == "Salary Processing") { // If Transaction Type is 'Salary Processing'
        $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
        $location = mysqli_real_escape_string($con, $_POST['location']);
        $month = mysqli_real_escape_string($con, $_POST['month']);
        $year = mysqli_real_escape_string($con, $_POST['year']);
        $req_id = mysqli_real_escape_string($con, $_POST['req_id']);
        $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
        $sp_remarks = mysqli_real_escape_string($con, $_POST['sp_remarks']);
        $monthyr = $year.'-'.$month;
       
        $empsqaf = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$pentry_last_id', '$req_id', '$benif_acc', '$orgname', '$location', '$monthyr','$paid_amnt', '$sp_remarks', '1')");
      }

      else if ($trnscto == "Loan Assignment") { // If Transaction Type is 'Loan Assignment'
      $typeid = mysqli_real_escape_string($con, $_POST['typeid']);
      $loanid = mysqli_real_escape_string($con, $_POST['refno']);
      $account_no =  mysqli_real_escape_string($con, $_POST['account_no']);

      if ($typeid=="EMI") {
      $other_crg_emi = mysqli_real_escape_string($con, $_POST['other_crg_emi']);
      $other_amt_emi = mysqli_real_escape_string($con, $_POST['other_amt_emi']);
      $total_amt = mysqli_real_escape_string($con, $_POST['total_amt']);
      $chkeminumb = count($_POST['chkemi']);
        for($i=0; $i<$chkeminumb; $i++)  
        {  
          $chkemi = $_POST['chkemi'][$i];
          $prexpld = explode("/", $chkemi);
          $loan_id = $prexpld[0];
          $emi_dt = $prexpld[1];
          $emi_amt = $prexpld[2];
          $emi_interest = $prexpld[3];
          $emi_principal = $prexpld[4];
          $emi_total = $prexpld[5];
          $emi_outstanding = $prexpld[6];

          $emi_entry = mysqli_query($con,"INSERT INTO `fin_payment_entry_term_loan`(`payent_id`,`acc_no`,`loan_id`,`emi_dt`,`emi_amt`,`emi_interest`,`emi_principal`,`emi_total`,`emi_outstanding`) VALUES ('$pentry_last_id','$account_no','$loan_id','$emi_dt', '$emi_amt', '$emi_interest', '$emi_principal', '$emi_total', '$emi_outstanding')");
        } 
        $oth_entry = mysqli_query($con,"INSERT INTO `fin_payment_entry_term_loan_oth`(`payent_id`,`acc_no`,`loan_id`,`pay_type`,`tot_amt`,`oth_char`,`othr_amt`) VALUES ('$pentry_last_id','$account_no','$loanid','EMI','$total_amt','$other_crg_emi','$other_amt_emi')");

        }elseif ($typeid=="Cash") {
        $cashamt = mysqli_real_escape_string($con, $_POST['cashamt']);
        $other_crg_cash = mysqli_real_escape_string($con, $_POST['other_crg_cash']);
        $other_amt_cash = mysqli_real_escape_string($con, $_POST['other_amt_cash']);
        $total_amt_cash = mysqli_real_escape_string($con, $_POST['total_amt_cash']);

          $oth_entry = mysqli_query($con,"INSERT INTO `fin_payment_entry_term_loan_oth`(`payent_id`,`acc_no`,`loan_id`,`pay_type`,`tot_amt`,`cash_amt`,`oth_char`,`othr_amt`) VALUES ('$pentry_last_id','$account_no','$loanid','Cash','$total_amt_cash','$cashamt','$other_crg_cash','$other_amt_cash')");

        }elseif ($typeid=="Others") {
        $other_crg = mysqli_real_escape_string($con, $_POST['other_crg']);
        $other_amt = mysqli_real_escape_string($con, $_POST['other_amt']);
        $total_amt_oth = mysqli_real_escape_string($con, $_POST['total_amt_oth']);

          $oth_entry = mysqli_query($con,"INSERT INTO `fin_payment_entry_term_loan_oth`(`payent_id`,`acc_no`,`loan_id`,`pay_type`,`tot_amt`,`oth_char`,`othr_amt`) VALUES ('$pentry_last_id','$account_no','$loanid','Others','$total_amt_oth','$other_crg','$other_amt')");
        }
      }
      else if ($trnscto == "Others") { // If Transaction Type is 'Others'
        $othrhd = mysqli_real_escape_string($con, $_POST['othrhd']);
        $particlr = mysqli_real_escape_string($con, $_POST['particlr']);

        $othersqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_others` (`payent_id`, `pay_rqst_id`, `othrhd`, `particlr`, `othr_req_amt`, `paid_othr_amt`, `status`) VALUES ('$pentry_last_id', '0', '$othrhd', '$particlr', '0', '$paid_amnt', '1')");
      }
    ?>
    
    <script type="text/javascript">
      alert("Payment Assigned Successfully");
      window.close();
      window.opener.location.reload();
    </script>

    <?php 
      //$msg = "Payment Entry Details Added Successfully";
    }
  }
?>

<?php 
  // if(isset($_POST['uppayasgn'])) // Update query
  // {
  //   $bimpid = $_GET['bimpid'];
  //   $peid = $_GET['peid'];
  //   $orgnsn_name = mysqli_real_escape_string($con, $_POST['orgnsn_name']);
  //   $trnscto = mysqli_real_escape_string($con, $_POST['trnscto']);
  //   if ($trnscto == "Withdraw" || $trnscto == "EMI" || $trnscto == "GST") {
  //     $projectnm = 0;
  //     $subprjnm = 0;
  //     $billmile = 0;
  //   }
  //   else {
  //     $projectnm = mysqli_real_escape_string($con, $_POST['projectnm']);
  //     $subprjnm = mysqli_real_escape_string($con, $_POST['subprjnm']);
  //     $billmile = mysqli_real_escape_string($con, $_POST['billmile']);
  //   }

  //   $up = mysqli_query($con, "UPDATE `fin_payment_entry` SET `orgnsn_name`='$orgnsn_name', `trnscto`='$trnscto', `projectnm`='$projectnm', `subprjnm`='$subprjnm', `billmile`='$billmile' WHERE `id`='$peid'");

  //   if ($up) {
  //     if ($trnscto == "Vendor") { // If Transaction Type is 'Vendor'
  //       $unqcd = mysqli_real_escape_string($con, $_POST['unqcd']);
  //       $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);

  //       $vndrupqr = mysqli_query($con, "UPDATE `fin_payment_entry_vendor` SET `vendornm`='$vendornm' WHERE `unq_code`='$unqcd'");
  //     }

  //     else if ($trnscto == "Supplier") { // If Transaction Type is 'Supplier'
  //       $unq_cd = mysqli_real_escape_string($con, $_POST['unq_cd']);
  //       $splrnm = mysqli_real_escape_string($con, $_POST['splrnm']);
  //       $po_num = mysqli_real_escape_string($con, $_POST['po_num']);

  //       $splrupqr = mysqli_query($con, "UPDATE `fin_payment_entry_supplier` SET `splrnm`='$splrnm', `po_num`='$po_num' WHERE `unq_code`='$unq_cd'");
  //     }

  //     else if ($trnscto == "Transporter") { // If Transaction Type is 'Transporter'
  //       $uncd = mysqli_real_escape_string($con, $_POST['uncd']);
  //       $trnsprtr_name = mysqli_real_escape_string($con, $_POST['trnsprtr_name']);

  //       $trnsupqr = mysqli_query($con, "UPDATE `fin_payment_entry_transporter` SET `trnsprtr_name`='$trnsprtr_name' WHERE `unq_code`='$uncd'");
  //     }

  //     else if ($trnscto == "Employee") {
  //       $un_cd = mysqli_real_escape_string($con, $_POST['un_cd']);
  //       $empnm = mysqli_real_escape_string($con, $_POST['empnm']);
  //       $empcode = mysqli_real_escape_string($con, $_POST['empcode']);

  //       $emplupqr = mysqli_query($con, "UPDATE `fin_payment_entry_employee` SET `empnm`='$empnm', `empcode`='$empcode' WHERE `unq_code`='$un_cd'");
  //     }

  //     else if ($trnscto == "Owner Withdraw") {
  //       $unqcode = mysqli_real_escape_string($con, $_POST['unqcode']);
  //       $owname = mysqli_real_escape_string($con, $_POST['owname']);

  //       $ownrwdupqr = mysqli_query($con, "UPDATE `fin_payment_entry_owner_withdraw` SET `owname`='$owname' WHERE `unq_code`='$unqcode'");
  //     }

  //     else if ($trnscto == "EMI") {
  //       $unq_code = mysqli_real_escape_string($con, $_POST['unq_code']);
  //       $loanaccno = mysqli_real_escape_string($con, $_POST['loanaccno']);
  //       $bknconm = mysqli_real_escape_string($con, $_POST['bknconm']);
  //       $bnknbfco = mysqli_real_escape_string($con, $_POST['bnknbfco']);
  //       $reqprddt = mysqli_real_escape_string($con, $_POST['reqprddt']);

  //       $emiupqr = mysqli_query($con, "UPDATE `fin_payment_entry_emi` SET `loanaccno`='$loanaccno', `bknconm`='$bknconm', `bnknbfco`='$bnknbfco', `reqprddt`='$reqprddt' WHERE `unq_code`='$unq_code'");
  //     }

  //     else if ($trnscto == "GST") {
  //       $ucd = mysqli_real_escape_string($con, $_POST['ucd']);
  //       $gstinno = mysqli_real_escape_string($con, $_POST['gstinno']);
  //       $statenm = mysqli_real_escape_string($con, $_POST['statenm']);

  //       $gstupqr = mysqli_query($con, "UPDATE `fin_payment_entry_gst` SET `gstinno`='$gstinno', `statenm`='$statenm' WHERE `unq_code`='$ucd'");
  //     }

  //     else if ($trnscto == "Others") {
  //       $u_cd = mysqli_real_escape_string($con, $_POST['u_cd']);
  //       $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
  //       $msgrmks = mysqli_real_escape_string($con, $_POST['msgrmks']);

  //       $othrsupqr = mysqli_query($con, "UPDATE `fin_payment_entry_gst` SET `othrhead`='$othrhead', `msgrmks`='$msgrmks' WHERE `unq_code`='$u_cd'");
  //     }
    ?>

    <!-- <script type="text/javascript">
      alert("Payment Entry Details Updated Successfully");
      window.close();
      window.opener.location.reload();

      // window.opener.location.href="panel/mytask.php;
      // window.location.href="panel/mytask.php;
    </script> -->

    <?php 
      // $msg = "Payment Entry Details Updated Successfully";
  //   }
  // }
?>

<?php
  // if(isset($_GET['bimpid'])) // Fetch query 
  // {
  //   $bimpid = $_GET['bimpid'];
  //   $peid = $_GET['peid'];
  //   $fetch = mysqli_query($con,"SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
  //   $row = mysqli_fetch_object($fetch);
  // }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  
    <title><?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo "Update Payment Assignment"; } else if (isset($_GET['bimpid'])) { echo "Add Payment Assignment"; } ?> : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
   
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

    
    <!-- Form Validation -->
    <script>
      $(document).ready(function(){
        $("#payasgn").click(function(){

          var orgnsn_name = $("#orgnsn_name").val();
          var trnscto = $("#trnscto").val();
          var projectnm = $("#projectnm").val();
          var subprjnm = $("#subprjnm").val();
          // var billmile = $("#billmile").val();

          // Checking for Blank Fields.
          if(orgnsn_name == '') {

            $('#orgnsn_name').css("border","2px solid #ec1313");
            alert("Pick The Organisation");
            $('#orgnsn_name').focus();
            return false;
          }

          else if(trnscto == '') {
            $('#orgnsn_name').css("border","1px solid #D3D3D3");

            $('#trnscto').css("border","2px solid #ec1313");
            alert("Select Transaction To");
            $('#trnscto').focus();
            return false;
          }

          else if(trnscto == 'DD') {
              var ddno = $("#ddno").val();
              var ddexprsn = $("#ddexprsn").val();
              var ddbenificiary = $("#ddbenificiary").val();
              var ddmessage = $("#ddmessage").val();
              if(ddno == '') {
                $('#ddno').css("border","2px solid #ec1313");
                alert("Select DD No.");
                $('#ddno').focus();
                return false;
              }
               else if(ddexprsn == '') {
                $('#ddexprsn').css("border","2px solid #ec1313");
                alert("Select Expense Reasons");
                $('#ddexprsn').focus();
                return false;
              }
               else if(ddbenificiary == '') {
                $('#ddbenificiary').css("border","2px solid #ec1313");
                alert("Select Benificiary");
                $('#ddbenificiary').focus();
                return false;
              }
               else if(ddmessage == '') {
                $('#ddmessage').css("border","2px solid #ec1313");
                alert("Enter Message");
                $('#ddmessage').focus();
                return false;
              }
            }

          else if(trnscto == 'FD') {
              var fdno = $("#fdno").val();
              var fdpurpose = $("#fdpurpose").val();
              var fdmessage = $("#fdmessage").val();
              if(fdno == '') {
                $('#fdno').css("border","2px solid #ec1313");
                alert("Select FD No.");
                $('#fdno').focus();
                return false;
              }
               else if(fdpurpose == '') {
                $('#fdpurpose').css("border","2px solid #ec1313");
                alert("Select Purpose");
                $('#fdpurpose').focus();
                return false;
              }
               else if(fdmessage == '') {
                $('#fdmessage').css("border","2px solid #ec1313");
                alert("Enter Message");
                $('#fdmessage').focus();
                return false;
              }
            }

          else if(trnscto == 'Cheque') {
              var chqno = $("#chqno").val();
              var chqclient = $("#chqclient").val();
              var chqmessage = $("#chqmessage").val();
              if(chqno == '') {
                $('#chqno').css("border","2px solid #ec1313");
                alert("Select Cheque No.");
                $('#chqno').focus();
                return false;
              }
               else if(chqclient == '') {
                $('#chqclient').css("border","2px solid #ec1313");
                alert("Select Client");
                $('#chqclient').focus();
                return false;
              }
               else if(chqmessage == '') {
                $('#chqmessage').css("border","2px solid #ec1313");
                alert("Enter Message");
                $('#chqmessage').focus();
                return false;
              }
            }

          else if(trnscto == 'Cheque') {
              var chqno = $("#chqno").val();
              var chqclient = $("#chqclient").val();
              var chqmessage = $("#chqmessage").val();
              if(chqno == '') {
                $('#chqno').css("border","2px solid #ec1313");
                alert("Select Cheque No.");
                $('#chqno').focus();
                return false;
              }
               else if(chqclient == '') {
                $('#chqclient').css("border","2px solid #ec1313");
                alert("Select Client");
                $('#chqclient').focus();
                return false;
              }
               else if(chqmessage == '') {
                $('#chqmessage').css("border","2px solid #ec1313");
                alert("Enter Message");
                $('#chqmessage').focus();
                return false;
              }
            }
          if (trnscto != 'Owner Withdraw' && trnscto != 'EMI' &&  trnscto != 'GST') {

            if(projectnm == '') {
              $('#orgnsn_name, #trnscto').css("border","1px solid #D3D3D3");

              $('#projectnm').css("border","2px solid #ec1313");
              alert("Pick The Project Name");
              $('#projectnm').focus();
              return false;
            }

            else if(subprjnm == '') {
              $('#orgnsn_name, #trnscto, #projectnm').css("border","1px solid #D3D3D3");

              $('#subprjnm').css("border","2px solid #ec1313");
              alert("Select Sub-Project Name");
              $('#subprjnm').focus();
              return false;
            }
            else {
              return true;
            }
          }
        });
      });
    </script>
    <!-- End of form Validation -->

    <!-- Form fetching according to the dropdown selection -->
    <script>
      $(document).ready(function() {
        $("#trnscto").change(function() {
          var trnscto = $(this).val();
          var trnsctn_typ = $("#trnsc_type").val();
          var paidamt = $("#paidamt").val();
          var pay_bnkacc = $("#pay_bnkacc").val();
          var pay_orgnstn = $("#pay_orgnstn").val();
          
          if(trnscto == "Vendor") {
            // $("#dsplDtls").show();
            $.ajax({
              url:"vendor_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Supplier") {
            // $("#dsplDtls").show();
            $.ajax({
              url:"supplier_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,trnsctyp:trnsctn_typ},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Transporter") {
            $("#dsplDtls").show();
            $.ajax({
              url:"trnsprt_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Withdraw") {
            // $("#dsplDtls").hide();
            $.ajax({
              url:"withdraw_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "GST") {
            $.ajax({
              url:"gst_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Collection") {
            $.ajax({
              url:"collection_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Expense") {
            $.ajax({
              url:"expense_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Rent") {
            $.ajax({
              url:"rent_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "DD") {
            $.ajax({
              url:"dd_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "FD") {
            $.ajax({
              url:"fd_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt,bankaccdi:pay_bnkacc},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Cheque") {
            $.ajax({
              url:"cheque_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt,bankaccdi:pay_bnkacc},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Salary Advance") {
            $.ajax({
              url:"sal_adv_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt,bankaccdi:pay_bnkacc},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Loan Advance") {
            $.ajax({
              url:"loan_adv_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt,bankaccdi:pay_bnkacc},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Loan Assignment") {
            $.ajax({
              url:"loan_assign_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt,bankaccdi:pay_bnkacc},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Asset Finance") {
            $.ajax({
              url:"assetfin_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt,bankaccdi:pay_bnkacc},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "LC Processing") {
            $.ajax({
              url:"lcprocessing_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt,bankaccdi:pay_bnkacc},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Salary Processing") {
            $.ajax({
              url:"salaryprocessing_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,paidamt:paidamt,bankaccdi:pay_bnkacc,pay_orgnstn:pay_orgnstn},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Others") {
            $.ajax({
              url:"others_payasgn.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          // else if(trnscto == "EMI") {
          //   $("#dsplDtls").hide();
          //   $.ajax({
          //     url:"emi_pay.php",
          //     data:{bimpid:<?php // echo $_GET['bimpid'];?>},
          //     type:'GET',
          //     success:function(response) {
          //       var resp = $.trim(response);
          //       $("#showPForm").html(resp);
          //     }
          //   });
          // }
          else {
            $("#showPForm").html('');
          }
        });
      });
    </script>
    <!-- End of form fetching according to the dropdown selection -->

    <!-- Form fetching according to the dropdown selection during Edit/Update -->
    <!-- <script>
      <?php //if (isset($_GET['bimpid']) && isset($_GET['peid'])) { ?>

        $(document).ready(function() {
          var trnscto = $("#trnscto").val();
          
          if(trnscto == "Vendor") {
            // $("#dsplDtls").show();
            $.ajax({
              url:"vendor_payreq.php",
              data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Supplier") {
            // $("#dsplDtls").show();
            $.ajax({
              url:"supplier_pay.php",
              data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Transporter") {
            // $("#dsplDtls").show();
            $.ajax({
              url:"transporter_pay.php",
              data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Employee") {
            // $("#dsplDtls").show();
            $.ajax({
              url:"employee_pay.php",
              data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Owner Withdraw") {
            // $("#dsplDtls").hide();
            $.ajax({
              url:"owner_withdraw_pay.php",
              data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "EMI") {
            // $("#dsplDtls").hide();
            $.ajax({
              url:"emi_pay.php",
              data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "GST") {
            // $("#dsplDtls").hide();
            $.ajax({
              url:"gst_pay.php",
              data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Others") {
            // $("#dsplDtls").show();
            $.ajax({
              url:"others_pay.php",
              data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else {
            // $("#dsplDtls").show();
            $("#showPForm").html('');
          }
        });
      <?php // } ?>
    </script> -->
    <!-- End of form fetching according to the dropdown selection during Edit/Update -->

    <!-- Fetch of Sub-Project As Per Project Selection -->
    <script>
      $(document).ready(function() {
        $("#projectnm").change(function() { 
          var prjid = $(this).val();
          if(prjid != "") {
            $.ajax({
              url:"getsubprj.php",
              data:{projectnm:prjid},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#subprjnm").html(resp);
              }
            });
          } else {
            $("#subprjnm").html("<option value=''>Select A Valid Project Name</option>");
          }
        });
      });
    </script>
    <!-- End of fetching of Sub-Project -->

    <!-- Fetch of Billing Milestone As Per Project Selection -->
    <script>
      $(document).ready(function() {
        $("#projectnm").change(function() { 
          var prjid = $(this).val();
          if(prjid != "") {
            $.ajax({
              url:"getbillmile.php",
              data:{projectnm:prjid},
              type:'POST',
              success:function(result) {
                var res = $.trim(result);
                $("#billmile").html(res);
              }
            });
          } else {
            $("#billmile").html("<option value=''>Select A Valid Project Name</option>");
          }
        });
      });
    </script>
    <!-- End of fetching of Billing Milestone -->
  </head>

  <body>
    <div id="wrapper">
      <div id="page-wrapper" style="margin-left: 0;">
        <div class="row" style="margin-top: -35px;">
          <div class="col-lg-12">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo "Update Payment Assignment"; } else if(isset($_GET['bimpid'])) { echo "Payment Assignment"; } ?></h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
      
        <!-- /.row -->
        <div class="row" style="margin: 10px;">
        <!-- Body Starts Here -->
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample" style="margin-left: 5px;">
            <legend><h5 style="color: #008787;">Uploaded Payment Details</h5></legend>
            <?php
              if (isset($_GET['bimpid'])) {
                $bimpid = $_GET['bimpid'];
                $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
                $fthimps = mysqli_fetch_object($dtlsqr);
              }
            ?>
            <fieldset>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                    <label for="stmnt_prvw">Statement Preview ID</label>
                    <input type="text" class="form-control" name="stmnt_prvw" id="stmnt_prvw" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->preview_id; } ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                    <label for="bankacc_id">Bank Account ID</label>
                    <input type="text" class="form-control" name="bankacc_id" id="bankacc_id" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->bnkacc_id; } ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="preqnum">Payment Request No.</label>
                    <input type="text" class="form-control" name="preqnum" id="preqnum" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->pr_num; } ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="pay_orgnstn">Payment Under Organisation</label>
                    <select class="form-control" name="pay_orgnstn" id="pay_orgnstn" readonly>
                      <?php
                        if (isset($_GET['bimpid'])) {
                          $orgnid = $fthimps->orgnstn_id;
                          $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgnid'");
                          $fthorg = mysqli_fetch_object($orgqr);
                          echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="pay_bnkacc">Payment Under Bank Account</label>
                    <select class="form-control" name="pay_bnkacc" id="pay_bnkacc" readonly>
                      <?php
                        if (isset($_GET['bimpid'])) {
                          $bnkaccid = $fthimps->bnkacc_id;
                          $bnkqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$bnkaccid'");
                          $fthbacc = mysqli_fetch_object($bnkqr);
                          echo "<option value='".$fthbacc->id."'>".$fthbacc->accnm."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="preqdate">Request Date</label>
                    <input type="text" name="preqdate" id="preqdate" class="form-control" value="" readonly>
                  </div>
                </div> -->
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="preqby">Request By</label>
                    <input type="text" class="form-control" name="preqby" id="preqby" value="" readonly>
                  </div>
                </div> -->
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                    <label for="preqbyid">Request By ID</label>
                    <input type="text" class="form-control" name="preqbyid" id="preqbyid" value="" readonly>
                  </div>
                </div> -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="trnsc_type">Payment Transaction Type</label>
                    <input type="text" class="form-control" name="trnsc_type" id="trnsc_type" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->transac_type; } ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="trnscto">Transaction To/Type</label>
                    <select class="form-control" name="trnscto" id="trnscto">
                    <?php
                      if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
                        echo "<option value='".$row->trnscto."'>".$row->trnscto."</option>";
                      }
                      else { 
                    ?>
                      <option value="">--- Select Transaction To/Type ---</option>
                      <option value="Supplier">Supplier</option>
                      <option value="Vendor">Vendor</option>
                      <option value="Transporter">Transporter</option>
                      <option value="GST">GST</option>
                      <option value="Withdraw">Withdraw</option>
                      <!-- <option value="EMI">EMI</option> -->
                      <option value="Collection">Collection</option>
                      <option value="Expense">Expense</option>
                      <option value="Rent">Rent</option>
                      <option value="DD">DD</option>
                      <option value="FD">FD</option>
                      <option value="Cheque">Cheque</option>
                      <option value="Salary Advance">Salary Advance</option>
                      <option value="Loan Advance">Employee Loan Advance</option>
                      <option value="Loan Assignment">Loan Assignment</option>
                      <option value="Asset Finance">Asset Finance</option>
                      <option value="LC Processing">LC Processing</option>
                      <option value="Salary Processing">Salary Processing</option>
                      <option value="Others">Others</option>
                    <?php } ?>
                    </select>
                  </div>
                </div>
                <!-- <div id="dsplDtls">
                
                </div> -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="payee_nm">Payee Name</label>
                    <input type="text" class="form-control" name="payee_nm" id="payee_nm" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->payee_name; } ?>" readonly>
                  </div>
                </div>
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="reqamt">Request Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" class="form-control" name="reqamt" id="reqamt" placeholder="9999.99" autocomplete="off" readonly>
                    </div>
                  </div>
                </div> -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="paidamt">Paid/Approved Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" class="form-control" name="paidamt" id="paidamt" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->transac_amt; } ?>" readonly>
                    </div>
                  </div>
                </div>
              </div>

              <div id="showPForm">
                
              </div>
            
              <div class="row">
                <div class="col-lg-12"> 
                  <div class="form-group">
                    <!-- <input type="submit" name="<?php // if(isset($_GET['bimpid'])) { echo 'uppayasgn'; } else if(isset($_GET['bimpid'])) { echo 'payasgn'; } ?>" id="payasgn" value="<?php // if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo "UPDATE"; } else if(isset($_GET['bimpid'])) { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; margin-bottom: 30px; float: right;"> -->

                    <input type="submit" name="payasgn" id="payasgn" value="ASSIGN" class="btn btn-success mr-2" style="margin-top: 15px; margin-bottom: 30px; float: right;">
                  </div>
                </div>
              </div>
            </fieldset>
          </form>
        <!-- //Body Ends Here -->     
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>

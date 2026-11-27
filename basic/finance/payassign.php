<?php
require_once('../auth.php');
require_once('../config.php');
include('../payfunction.php'); 
require_once ('../new_header.php');
?>
<?php
$empid = $_SESSION['ERP_SESS_ID'];
if (isset($_POST['payasgn'])) // Add query
{
  $bnkimprt_id = $_GET['bimpid'];
  $preqnumber = mysqli_real_escape_string($con, $_POST['preqnum']);
  $preqnum = $preqnumber ? $preqnumber : '';
  $statement_id = mysqli_real_escape_string($con, $_POST['stmnt_prvw']);
  $bankacc_id = mysqli_real_escape_string($con, $_POST['bankacc_id']);
  $trnsc_type = mysqli_real_escape_string($con, $_POST['trnsc_type']);
  $orgnsn_name = mysqli_real_escape_string($con, $_POST['pay_orgnstn']);
  $trnscto = mysqli_real_escape_string($con, $_POST['trnscto']);
  $payee_nm = mysqli_real_escape_string($con, $_POST['payee_nm']);
  $paid_amnt = mysqli_real_escape_string($con, $_POST['paidamt']);
  $created_on = date('Y-m-d H:i:s');
  // Main Payment Entry Table Insertion
  $insqry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `orgnsn_name`, `trnscto`, `payee_nm`, `pay_assgn_stat`, `pay_approval_stat`, `status`) VALUES ('$bnkimprt_id', '$statement_id', '$bankacc_id','$preqnum', '$trnsc_type', '$orgnsn_name', '$trnscto', '$payee_nm', '1', '0', '1')");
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
    } else if ($trnscto == "Supplier") { // If Transaction Type is 'Supplier'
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
      } else {
        $pr_numbr = '';
        $subprj_nm = '';
        $bms_name = '';
        $pramnt = '';
        $trnsrsn = mysqli_real_escape_string($con, $_POST['trnsrsn']);
        $trns_paid_amnt = $paid_amnt;
      }
      $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '$pr_numbr', '$subprj_nm', '$bms_name', '$pramnt', '0', '$pr_paid_amnt', '$trnsrsn', '0', '$trns_paid_amnt', '1')");
    } else if ($trnscto == "Transporter") { // If Transaction Type is 'Transporter'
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
      $trnsptqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_transporter` (`payent_id`, `pay_rqst_id`, `trnsprtrnm`, `prjctnm`, `subprjnm`, `bmsnm`, `ponum`, `place_from`, `place_to`, `distance`, `material_nm`, `mtrl_weight`, `service_typ`, `lry_model`, `dala_typ`, `carrycap`, `totalamnt`, `rateper_km`, `rateper_kg`, `adv_prcnt`, `adv_amt`, `final_amnt`, `trns_req_amt`, `paidamnt`, `status`) VALUES ('$pentry_last_id', '0', '$trnsprtrnm', '$prjctnm', '$subprjnm', '$bmsnm', '$ponum', '$place_from', '$place_to', '$distance', '$material_nm', '$mtrl_weight', '$service_typ', '$lry_model', '$dala_typ', '$carrycap', '$totalamnt', '$rateper_km', '$rateper_kg', '0', '0', '0', '0', '$paid_amnt', '1')");
    } else if ($trnscto == "GST") { // If Transaction Type is 'GST'
      $organisation = mysqli_real_escape_string($con, $_POST['organisation']);
      $state_nm = mysqli_real_escape_string($con, $_POST['state_nm']);
      $gstnum = mysqli_real_escape_string($con, $_POST['gstnum']);
      $fromdate = mysqli_real_escape_string($con, $_POST['fromdate']);
      $todate = mysqli_real_escape_string($con, $_POST['todate']);
      $gsttqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_gst` (`payent_id`, `pay_rqst_id`, `organisation`, `state_nm`, `gstnum`, `gst_req_amt`, `fromdate`, `todate`, `paid_gst_amt`, `status`) VALUES ('$pentry_last_id', '0', '$organisation', '$state_nm', '$gstnum', '0', '$fromdate', '$todate', '$paid_amnt', '1')");
    } else if ($trnscto == "Withdraw") { // If Transaction Type is 'Withdraw'
      $wdrawer_nm = mysqli_real_escape_string($con, $_POST['wdrawer_nm']);

      $ownrwdqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_owner_withdraw` (`payent_id`, `pay_rqst_id`, `wdrawer_nm`, `withdrw_req_amt`, `paid_wd_amt`, `status`) VALUES ('$pentry_last_id', '0', '$wdrawer_nm', '0', '$paid_amnt', '1')");
    } else if ($trnscto == "Collection") { // If Transaction Type is 'Collection' start by puja
      $debtor_typ = mysqli_real_escape_string($con, $_POST['debtor_typ']);
      $clientnm = mysqli_real_escape_string($con, $_POST['clientnm']);
      $transaction_for = mysqli_real_escape_string($con, $_POST['transaction_for']);
      $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
      $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
      $unit_nmid = mysqli_real_escape_string($con, $_POST['unit_nmid']);

      $ownrwdqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_collection` (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `transaction_for`, `prj_id`, `subprj_id`, `unit_nmid`, `col_req_amt`, `paid_col_amt`, `status`) VALUES ('$pentry_last_id', '0', '$debtor_typ', '$clientnm', '$transaction_for','$prj_id','$subprj_id','$unit_nmid','0', '$paid_amnt', '1')");
    } else if ($trnscto == "Expense") { // If Transaction Type is 'Expense'
      $expns_for = mysqli_real_escape_string($con, $_POST['expns_for']);
      $exp_for_empcode = mysqli_real_escape_string($con, $_POST['exp_for_empcode']);
      $prjct = mysqli_real_escape_string($con, $_POST['prjct']);
      $sub_prjct = mysqli_real_escape_string($con, $_POST['sub_prjct']);
      $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
      $expreqno = mysqli_real_escape_string($con, $_POST['expreqno']);
      $othrchrg = mysqli_real_escape_string($con, $_POST['othrchrg']);
      $other_exp_charges = mysqli_real_escape_string($con, $_POST['other_exp_charges']);
      if($other_exp_charges==''){
          $fother_exp_charges = "0.00";
      }else{
          $fother_exp_charges =  $other_exp_charges;
      }
      if($bmsnm==''){
          $bmsnm = "0.00";
      }else{
          $bmsnm =  $bmsnm;
      }
      $total_exp_charges = mysqli_real_escape_string($con, $_POST['total_exp_charges']);
      
      $empsqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`, `expreqno`, `exp_req_amt`, `paid_exp_amt`, `other_charge`, `other_charge_amnt`, `total_amnt`, `status`) VALUES ('$pentry_last_id', '0', '$expns_for', '$exp_for_empcode', '$prjct', '$sub_prjct', '$bmsnm', '$expreqno', '0', '$paid_amnt', '$othrchrg', '$fother_exp_charges', '$total_exp_charges', '1')");
    } else if ($trnscto == "Rent") { // If Transaction Type is 'Rent'
      $orgnstn = mysqli_real_escape_string($con, $_POST['org_id']);
      $rent_yr = mysqli_real_escape_string($con, $_POST['year']);
      $preqnum = mysqli_real_escape_string($con, $_POST['preqnum']); //request number
      $rnt_month = mysqli_real_escape_string($con, $_POST['month']);
      $rent_typ = mysqli_real_escape_string($con, $_POST['type']);
      $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
      $prjct = mysqli_real_escape_string($con, $_POST['p_id']);
      $sub_prj = mysqli_real_escape_string($con, $_POST['sp_id']);
      // Details data to payment entry table
      $rentpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`, `rnt_code`, `rnt_dt`, `client`, `prjct`, `sub_prj`, `rent_req_amt`, `paid_rent_amt`, `status`) VALUES ('$pentry_last_id', '0', '$orgnstn', '$rent_yr', '$rnt_month', '$rent_typ', '$purpose', '$rnt_code', '$rnt_dt', '', '$prjct', '$sub_prj', '0', '$paid_amnt', '1')");
      if ($rentpaymententry) {
        // rent code details inserting code
        $rentpaymentid = mysqli_insert_id($con);
        $count = count($_POST['rnt_code']);
        for ($i = 0; $i < $count; $i++) {
          $rnt_code = mysqli_real_escape_string($con, $_POST['rnt_code'][$i]);
          $rnt_pymnt_dt = mysqli_real_escape_string($con, $_POST['rnt_pymnt_dt'][$i]);
          $client = mysqli_real_escape_string($con, $_POST['client'][$i]);
          $rate = mysqli_real_escape_string($con, $_POST['rate'][$i]);
          $rentdetailsentry = mysqli_query($con, "INSERT INTO `fin_payment_entry_rentdetails` (`rent_id`, `rent_code`, `owner_name`, `rent_amount`, `payment_assign_date`) VALUES ('$rentpaymentid','$rnt_code','$client', '$rate', '$rnt_pymnt_dt')");
          if ($rentdetailsentry) {
            $currentdate = date('d-m-y');

            // Update emi paid status
            $updates = mysqli_query($con, "UPDATE rent_emi_details SET paid_status = '1',payment_date ='$currentdate' WHERE rent_code = '$rnt_code' AND year ='$rent_yr' AND month ='$rnt_month' AND rent_type ='$rent_typ' AND purpose ='$purpose'"); //For payment status

          }
        }
      }
    } else if ($trnscto == "DD") { // If Transaction Type is 'DD'
      $ddno = mysqli_real_escape_string($con, $_POST['ddno']);
      $ddpurpose = mysqli_real_escape_string($con, $_POST['ddpurpose']);
      $ddexprsn = mysqli_real_escape_string($con, $_POST['ddexprsn']);
      $ddbenificiary = mysqli_real_escape_string($con, $_POST['ddbenificiary']);
      $ddmessage = mysqli_real_escape_string($con, $_POST['ddmessage']);

      $empsqdd = mysqli_query($con, "INSERT INTO `fin_payment_entry_dd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`, `ddno`, `purpose`, `exprsn`, `benificiary`, `dd_message`, `dd_rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '', '', '', '$ddno', '$ddpurpose', '$ddexprsn', '$ddbenificiary', '$ddmessage', '0', '$paid_amnt', '1')");
    } else if ($trnscto == "FD") { // If Transaction Type is 'FD'
      $fdno = mysqli_real_escape_string($con, $_POST['fdno']);
      $fdpurpose = mysqli_real_escape_string($con, $_POST['fdpurpose']);
      $fdmessage = mysqli_real_escape_string($con, $_POST['fdmessage']);

      $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`, `fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '', '', '', '$fdno', '$fdpurpose', '$fdmessage', '0', '$paid_amnt', '1')");
    } else if ($trnscto == "Cheque") { // If Transaction Type is 'Cheque'
      $chqno = mysqli_real_escape_string($con, $_POST['chqno']);
      $chqpurpose = mysqli_real_escape_string($con, $_POST['chqpurpose']);
      $chqclient = mysqli_real_escape_string($con, $_POST['chqclient']);
      $chqmessage = mysqli_real_escape_string($con, $_POST['chqmessage']);

      $empsqchq = mysqli_query($con, "INSERT INTO `fin_payment_entry_chq` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`, `chqno`, `purpose`, `chqclient`, `chqmessage`, `chq_rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '', '', '', '$chqno', '$chqpurpose', '$chqclient', '$chqmessage', '0', '$paid_amnt', '1')");
    } else if ($trnscto == "Salary Advance") { // If Transaction Type is 'Salary Advance'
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

      $updates = mysqli_query($con, "UPDATE fin_payment_entry SET preqnum='$early_sal_req_id' WHERE id = '$pentry_last_id'");

      $empsqsa = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_adv` (`payent_id`, `early_sal_req_id`, `fullname_id`, `purpose`, `message`, `esadv_id`, `esalapproved_amount`, `amount_paid`, `status`) VALUES ('$pentry_last_id', '', '$benif_acc', '', '$sa_remarks', '$esa_id', '', '$paid_amnt', '1')");
    } else if ($trnscto == "Loan Advance") { // If Transaction Type is 'Loan Advance'
      $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
      $la_remarks = mysqli_real_escape_string($con, $_POST['la_remarks']);
      $loan_id = mysqli_real_escape_string($con, $_POST['loan_id']);

      $loanadqr = mysqli_query($con, "SELECT `req_id` FROM `hr_advanceloan_request` WHERE `loan_id`='$loan_id'");
      $ladtls = mysqli_fetch_object($loanadqr);
      $req_id = $ladtls->req_id;

      $loanapvamt = mysqli_query($con, "SELECT `approved_amount` FROM `hr_advanceloan_cheque_details` WHERE `req_id`='$req_id'");
      $laapmdtls = mysqli_fetch_object($loanapvamt);
      $approved_amount = $laapmdtls->approved_amount;
      $updates = mysqli_query($con, "UPDATE fin_payment_entry SET preqnum='$req_id' WHERE id = '$pentry_last_id'");

      $empsqla = mysqli_query($con, "INSERT INTO `fin_payment_entry_loan_adv` (`payent_id`, `req_id`, `fullname_id`, `purpose`, `message`, `l_amount`, `loan_id`, `status`) VALUES ('$pentry_last_id', '$req_id', '$benif_acc', '', '$la_remarks', '$paid_amnt', '$loan_id', '1')");
    } else if ($trnscto == "Asset Finance") { // If Transaction Type is 'Asset Finance'
      $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
      $af_remarks = mysqli_real_escape_string($con, $_POST['af_remarks']);
      $af_id = mysqli_real_escape_string($con, $_POST['af_id']);

      $loanadqr = mysqli_query($con, "SELECT `af_req_id` FROM `hr_assetfinance_request` WHERE `astfinl_id`='$af_id'");
      $ladtls = mysqli_fetch_object($loanadqr);
      $af_req_id = $ladtls->af_req_id;

      $updates = mysqli_query($con, "UPDATE fin_payment_entry SET preqnum='$af_req_id' WHERE id = '$pentry_last_id'");

      $empsqaf = mysqli_query($con, "INSERT INTO `fin_payment_entry_asset_fin` (`payent_id`, `af_req_id`, `name_id`, `afl_amount`, `purpose`, `message`, `astfinl_id`, `status`) VALUES ('$pentry_last_id', '', '$benif_acc', '$paid_amnt', '', '$af_remarks', '$af_id', '1')");
    } else if ($trnscto == "LC Processing") { // If Transaction Type is 'LC Processing'
      $lcnumid = mysqli_real_escape_string($con, $_POST['lcnumid']);
      $client = mysqli_real_escape_string($con, $_POST['client']);
      $amount = mysqli_real_escape_string($con, $_POST['amount']);
      $transc_dt = mysqli_real_escape_string($con, $_POST['transc_dt']);
      $total_amt = mysqli_real_escape_string($con, $_POST['total_amt']);

      $empsqlcp = mysqli_query($con, "INSERT INTO `fin_payment_entry_lc` (`payent_id`, `lc_id`, `client_id`, `transc_amt`, `transc_dt`, `total_amt`) VALUES ('$pentry_last_id', '$lcnumid', '$client', '$amount', '$transc_dt', '$total_amt')");

      $last_id = mysqli_insert_id($con);
      $crgnumber = count($_POST['other_crg']);
      for ($i = 0; $i < $crgnumber; $i++) {
        $other_crg = $_POST['other_crg'][$i];
        $other_amt = $_POST['other_amt'][$i];

        $oth_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_lc_oth_charg`(`lcp_id`,`other_crg` ,`other_amt`) VALUES ('$last_id', '$other_crg','$other_amt')");
      }

      $invnumber = count($_POST['chkinv']);
      for ($i = 0; $i < $invnumber; $i++) {
        $chkinv = $_POST['chkinv'][$i];
        $prexpld = explode("/", $chkinv);
        $inv_no = $prexpld[0];

        $inv_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_lc_inv_charg`(`lcp_id`,`inv_no`) VALUES ('$last_id', '$inv_no')");
      }
    } else if ($trnscto == "Salary Processing") { // If Transaction Type is 'Salary Processing'
      $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
      $location = mysqli_real_escape_string($con, $_POST['location']);
      $month = mysqli_real_escape_string($con, $_POST['month']);
      $year = mysqli_real_escape_string($con, $_POST['year']);
      $req_id = mysqli_real_escape_string($con, $_POST['req_id']);
      $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
      $sp_remarks = mysqli_real_escape_string($con, $_POST['sp_remarks']);
      $monthyr = $year . '-' . $month;

      $empsqaf = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$pentry_last_id', '$req_id', '$benif_acc', '$orgname', '$location', '$monthyr','$paid_amnt', '$sp_remarks', '1')");
    } else if ($trnscto == "Loan Assignment") { // If Transaction Type is 'Loan Assignment'
      $typeid = mysqli_real_escape_string($con, $_POST['typeid']);
      $loanid = mysqli_real_escape_string($con, $_POST['refno']);
      $account_no =  mysqli_real_escape_string($con, $_POST['account_no']);
      $nbfc_name = mysqli_real_escape_string($con, $_POST['nbfcname']);

      if ($typeid == "EMI") {
        $other_crg_emi = mysqli_real_escape_string($con, $_POST['other_crg_emi']);
        $other_amt_emi = mysqli_real_escape_string($con, $_POST['other_amt_emi']);
        $total_amt = mysqli_real_escape_string($con, $_POST['total_amt']);
        $chkeminumb = count($_POST['chkemi']);
        for ($i = 0; $i < $chkeminumb; $i++) {
          $chkemi = $_POST['chkemi'][$i];
          $prexpld = explode("/", $chkemi);
          $loan_id = $prexpld[0];
          $emi_dt = $prexpld[1];
          $emi_amt = $prexpld[2];
          $emi_interest = $prexpld[3];
          $emi_principal = $prexpld[4];
          $emi_total = $prexpld[5];
          $emi_outstanding = $prexpld[6];

          $emi_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_term_loan`(`payent_id`,`acc_no`,`loan_id`,`emi_dt`,`emi_amt`,`emi_interest`,`emi_principal`,`emi_total`,`emi_outstanding`) VALUES ('$pentry_last_id','$account_no','$loan_id','$emi_dt', '$emi_amt', '$emi_interest', '$emi_principal', '$emi_total', '$emi_outstanding')");
        }
        $oth_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_term_loan_oth`(`payent_id`,`acc_no`,`nbfc_name`,`loan_id`,`pay_type`,`tot_amt`,`oth_char`,`othr_amt`) VALUES ('$pentry_last_id','$account_no','$nbfc_name','$loanid','EMI','$total_amt','$other_crg_emi','$other_amt_emi')");
      } elseif ($typeid == "Cash") {
        $cashamt = mysqli_real_escape_string($con, $_POST['cashamt']);
        $other_crg_cash = mysqli_real_escape_string($con, $_POST['other_crg_cash']);
        $other_amt_cash = mysqli_real_escape_string($con, $_POST['other_amt_cash']);
        $total_amt_cash = mysqli_real_escape_string($con, $_POST['total_amt_cash']);

        $oth_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_term_loan_oth`(`payent_id`,`acc_no`,`nbfc_name`,`loan_id`,`pay_type`,`tot_amt`,`cash_amt`,`oth_char`,`othr_amt`) VALUES ('$pentry_last_id','$account_no','$nbfc_name','$loanid','Cash','$total_amt_cash','$cashamt','$other_crg_cash','$other_amt_cash')");
      } elseif ($typeid == "Others") {
        $other_crg = mysqli_real_escape_string($con, $_POST['other_crg']);
        $other_amt = mysqli_real_escape_string($con, $_POST['other_amt']);
        $total_amt_oth = mysqli_real_escape_string($con, $_POST['total_amt_oth']);

        $oth_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_term_loan_oth`(`payent_id`,`acc_no`,`nbfc_name`,`loan_id`,`pay_type`,`tot_amt`,`oth_char`,`othr_amt`) VALUES ('$pentry_last_id','$account_no','$nbfc_name','$loanid','Others','$total_amt_oth','$other_crg','$other_amt')");
      }
    } else if ($trnscto == "Bank Transfer") { // If Transaction Type is 'Bank Transfer'
      $org_nm = mysqli_real_escape_string($con, $_POST['org_nm']);
      $bnkaccnt = mysqli_real_escape_string($con, $_POST['bnkaccnt']);
      $bnktrn_remarks = mysqli_real_escape_string($con, $_POST['bnktrn_remarks']);
      //$empid = $_SESSION['ERP_SESS_ID'];

      $othersqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_bank_trans` (`payent_id`, `org_nm`, `bnkaccnt`,`paid_amnt`, `bnktrn_remarks`, `created_by`) VALUES ('$pentry_last_id', '$org_nm', '$bnkaccnt', '$paid_amnt', '$bnktrn_remarks', '$empid')");
    } else if ($trnscto == "Others") { // If Transaction Type is 'Others'
      $othrhd = mysqli_real_escape_string($con, $_POST['othrhd']);
      $particlr = mysqli_real_escape_string($con, $_POST['particlr']);
      $transctn_for_othr = mysqli_real_escape_string($con, $_POST['transctn_for_othr']);
      $proj_id = mysqli_real_escape_string($con, $_POST['proj_id']);
      $subproj_id = mysqli_real_escape_string($con, $_POST['subproj_id']);
      $unitnm_id = mysqli_real_escape_string($con, $_POST['unitnm_id']);
      $othersqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_others` (`payent_id`, `pay_rqst_id`, `othrhd`, `particlr`, `transctn_for_othr`, `proj_id`, `subproj_id`, `unitnm_id`, `othr_req_amt`, `paid_othr_amt`, `status`) VALUES ('$pentry_last_id', '0', '$othrhd', '$particlr', '$transctn_for_othr', '$proj_id', '$subproj_id', '$unitnm_id', '0', '$paid_amnt', '1')");
    }

    //=========Work Flow Notification============
    // $created_on= date('Y-m-d H:i:s');
    // $page_url="finance/addpayentry.php?bimpid=$bnkimprt_id&peid=$pentry_last_id";
    // $type_name=$trnscto." Payment Assignment"; 
    // $msg=$type_name." is Pending for Update";
    // $apprv_id="20,87";
    // $invno='';
    // saveNotice($con,$pentry_last_id,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);         
    //=========Work Flow Notification============

    //Coded by Amit Mishra on 05-09-2022
    else if ($trnscto == "Operator") {
      $optrcode = $_POST['optrcode'];
      $arrData = explode("#", $optrcode);
      $slid = $arrData[0];

      //$optrcode = mysqli_real_escape_string($con, $_POST['optrcode'.$slid]);
      $actual_optrcode = $arrData[1];
      $txtoptrname = mysqli_real_escape_string($con, $_POST['txtoptrname' . $slid]);
      $txtbankno = mysqli_real_escape_string($con, $_POST['txtbankno' . $slid]);
      $txtbankifsc = mysqli_real_escape_string($con, $_POST['txtbankifsc' . $slid]);

      $totrqstmonth = mysqli_real_escape_string($con, $_POST['totrqstmonth' . $slid]);
      $ratepermonth = mysqli_real_escape_string($con, $_POST['ratepermonth' . $slid]);

      $monthpaid = mysqli_real_escape_string($con, $_POST['monthpaid' . $slid]);
      $amntpaid = mysqli_real_escape_string($con, $_POST['nettotamount']);



      $sqlqry = mysqli_query($con, "SELECT `rqstno` FROM `prj_optr_payrqst` WHERE `operatorid`='$actual_optrcode' AND `optr_acntno`='$txtbankno' ORDER BY id DESC");
      $getrqstno = mysqli_fetch_object($sqlqry);
      $rqstno = $getrqstno->rqstno;



      $updates = mysqli_query($con, "UPDATE fin_payment_entry SET preqnum='$rqstno' WHERE id='$pentry_last_id'");

      if ($updates) {
        echo "<script>alert('Data saved successfully')</script>";
      } else {
        echo "<script>alert('Data not saved successfully')</script>";
      }
    } ?>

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
<script>
  function reqnumbers(trnscto) {
    var preqnum = $("#exitpreq").val();
    var trnsc_type = $("#trnsc_type").val();
    if (preqnum == '') {
      $("#preqnum").html('');
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/Vendor_pay_assign/pay_req_number.php",
        data: {
          trnscto: trnscto,
        },
        type: 'POST',
        success: function(response) {
          var resp = $.trim(response);
          $("#preqnum").html(resp);
        }
      });

    }

  }

  $(document).ready(function() {
    var preqnum = $("#exitpreq").val();
    if (preqnum != '') {
      $('#preqnum').prop('disabled', true);
    }
    $("#payasgn").click(function() {
      var orgnsn_name = $("#orgnsn_name").val();
      var trnscto = $("#trnscto").val();
      var projectnm = $("#projectnm").val();
      var subprjnm = $("#subprjnm").val();
      var paidamt = $("#paidamt").val();
      var preqnum = $("#preqnum").val();
      var trnsc_type = $("#trnsc_type").val();
      if (trnscto != '') {
        if (preqnum == '' && trnsc_type == 'Debit' && (trnscto == 'Supplier' || trnscto == 'Vendor' || trnscto == 'Transporter' || trnscto == 'Withdraw' || trnscto == 'Collection' || trnscto == 'Rent' || trnscto == 'Others' || trnscto == 'optrpy' || trnscto == 'charity')) {

          if (trnscto == 'Others') {
            var linkwith = $("#linkwith").val();
        
            if (linkwith == '1') {
              alert("Provide atleast one Payment Request Number for payment");
              return false;
            }
          } else {
            alert("Provide atleast one Payment Request Number for payment");
            return false;
          }
        }
      }

      if (orgnsn_name == "") {
        $("#orgnsn_name").css("border", "2px solid #ec1313");
        alert("Pick The Organisation");
        $("#orgnsn_name").focus();
        return false;
      } else if (trnscto == "") {
        $("#orgnsn_name").css("border", "1px solid #D3D3D3");
        $("#trnscto").css("border", "2px solid #ec1313");
        alert("Select Transaction To");
        $("#trnscto").focus();
        return false;
      } else if (trnscto == "Vendor") {
        var vndrnm = $("#vndrnm").val();
        var prjct_name = $("#prjct_name").val();
        var jobodr_num = $("#jobodr_num").val();
        var subprjct_nm = $("#subprjct_nm").val();
        var bmsnm = $("#bmsnm").val();
        if (vndrnm == "") {
          alert("Pick The Vendor Name");
          return false;
        } else if (prjct_name == "") {
          alert("Pick The project Name");
          return false;
        } else if (jobodr_num == "") {
          alert("Pick The jobodr Number");
          return false;
        } else if (subprjct_nm == "") {
          alert("Pick The subprjct Number");
          return false;
        } else if (bmsnm == "") {
          alert("Pick The bmsnm");
          return false;
        }
      } else if (trnscto == "Supplier") {

      } else if (trnscto == "Operator") {
        if ($("input:radio[name=optrcode]:checked").length == 0) {
          alert("Choose atleast one operator for payment");
          return false;
        }
      } else if (trnscto == "Collection") {
        var debtor_typ = $("#debtor_typ").val();
        var clientnm = $("#clientnm").val();
        var transaction_for = $("#transaction_for").val();
        var prj_id = $("#prj_id").val();
        var subprj_id = $("#subprj_id").val();
        var unit_nmid = $("#unit_nmid").val();

        if (debtor_typ == "") {
          $("#debtor_typ").css("border", "2px solid #ec1313");
          alert("! Please Select Debtor Type");
          $("#debtor_typ").focus();
          return false;
        } else if (clientnm == "" || clientnm == "0") {
          $("#debtor_typ").css("border", "1px solid gray");
          $("#clientnm").css("border", "2px solid #ec1313");
          alert("! Please Select Client Name");
          $("#clientnm").focus();
          return false;
        } else if (debtor_typ == 12 && transaction_for == "") {
          $("#debtor_typ,#clientnm").css("border", "1px solid gray");
          $("#transaction_for").css("border", "2px solid #ec1313");
          alert("! Please Select Transaction For");
          $("#transaction_for").focus();
          return false;
        } else if (debtor_typ == 12 && transaction_for == "RESCO" && prj_id == "") {
          $("#debtor_typ,#clientnm,#transaction_for").css(
            "border",
            "1px solid gray"
          );
          /*$('#prj_id').css("border","2px solid #ec1313");
                alert("! Please Select Project");*/
          $("#prjmsg").html("! Please Select The Project");
          $("#errorprj").show().delay(6000).fadeOut();
          $("#prj_id").css("border", "2px solid #ec1313");
          $("#prj_id").focus();
          return false;
        } else if (
          debtor_typ == 12 &&
          transaction_for == "RESCO" &&
          subprj_id == ""
        ) {
          $("#debtor_typ,#clientnm,#transaction_for").css(
            "border",
            "1px solid gray"
          );
          /*$('#subprj_id').css("border","2px solid #ec1313");
                alert("! Please Select Sub Project");*/
          $("#subpmsg").html("! Please Select The Sub Project");
          $("#errorsubp").show().delay(6000).fadeOut();
          $("#subprj_id").css("border", "2px solid #ec1313");
          $("#subprj_id").focus();
          return false;
        } else if (
          debtor_typ == 12 &&
          transaction_for == "RESCO" &&
          unit_nmid == ""
        ) {
          $("#debtor_typ,#clientnm,#transaction_for").css(
            "border",
            "1px solid gray"
          );
          /*$('#unit_nmid').css("border","2px solid #ec1313");
                alert("! Please Select UNIT Name");*/
          $("#untmsg").html("! Please Select UNIT Name");
          $("#errorunt").show().delay(6000).fadeOut();
          $("#client_id").css("border", "2px solid #ec1313");
          $("#unit_nmid").focus();
          return false;
        }
      } else if (trnscto == "Others") {
        var othrhd = $("#othrhd").val();
        var particlr = $("#particlr").val();
        var transctn_for_othr = $("#transctn_for_othr").val();
        var proj_id = $("#proj_id").val();
        var subproj_id = $("#subproj_id").val();
        var unitnm_id = $("#unitnm_id").val();
        var linkwith = $("#linkwith").val();
        
        if (othrhd == "") {
          $("#othrhdmsg").html("! Please Select The Head");
          $("#errorothrhd").show().delay(6000).fadeOut();
          $("#othrhd").css("border", "2px solid #ec1313");
          $("#othrhd").focus();
          return false;
        }else if ((particlr == "" || particlr == "0") && linkwith == "1") {
          $("#particlrmsg").html("! Please Select The Particular");
          $("#errorparticlr").show().delay(6000).fadeOut();
          $("#particlr").css("border", "2px solid #ec1313");
          $("#particlr").focus();
          return false;
        } else if (othrhd == 12 && transctn_for_othr == "") {
          $("#transtn_othrmsg").html("!Please Select Transaction For");
          $("#errortranstn_othr").show().delay(6000).fadeOut();
          $("#transctn_for_othr").css("border", "2px solid #ec1313");
          $("#transctn_for_othr").focus();
          return false;
        } else if (othrhd == 12 && transctn_for_othr == "RESCO" && proj_id == "") {
          $("#prjmsg").html("! Please Select The Project");
          $("#errorprj").show().delay(6000).fadeOut();
          $("#proj_id").css("border", "2px solid #ec1313");
          $("#proj_id").focus();
          return false;
        } else if (
          othrhd == 12 &&
          transctn_for_othr == "RESCO" &&
          subproj_id == ""
        ) {
          $("#subpmsg").html("! Please Select The Sub Project");
          $("#errorsubp").show().delay(6000).fadeOut();
          $("#subproj_id").css("border", "2px solid #ec1313");
          $("#subproj_id").focus();
          return false;
        } else if (
          othrhd == 12 &&
          transctn_for_othr == "RESCO" &&
          unitnm_id == ""
        ) {
          $("#untmsg").html("! Please Select UNIT Name");
          $("#errorunt").show().delay(6000).fadeOut();
          $("#unitnm_id").css("border", "2px solid #ec1313");
          $("#unitnm_id").focus();
          return false;
        }
      } else if (trnscto == "Rent") {
        var org_id = $("#org_id").val();
        var year = $("#year").val();
        var month = $("#month").val();
        var type = $("#type").val();
        var purpose = $("#purpose").val();
        if (org_id == "") {
          $("#org_id").css("border", "2px solid #ec1313");
          alert("Select Organization.");
          $("#org_id").focus();
          return false;
        } else if (year == "") {
          $("#year").css("border", "2px solid #ec1313");
          alert("Select Year.");
          $("#year").focus();
          return false;
        } else if (month == "") {
          $("#month").css("border", "2px solid #ec1313");
          alert("Select Month.");
          $("#month").focus();
          return false;
        } else if (type == "") {
          $("#type").css("border", "2px solid #ec1313");
          alert("Select Rent Type.");
          $("#type").focus();
          return false;
        } else if (purpose == "") {
          $("#purpose").css("border", "2px solid #ec1313");
          alert("Select Purpose Of Use.");
          $("#purpose").focus();
          return false;
        }
      } else if (trnscto == "DD") {
        var ddno = $("#ddno").val();
        var ddexprsn = $("#ddexprsn").val();
        var ddbenificiary = $("#ddbenificiary").val();
        var ddmessage = $("#ddmessage").val();
        if (ddno == "") {
          $("#ddno").css("border", "2px solid #ec1313");
          alert("Select DD No.");
          $("#ddno").focus();
          return false;
        } else if (ddexprsn == "") {
          $("#ddexprsn").css("border", "2px solid #ec1313");
          alert("Select Expense Reasons");
          $("#ddexprsn").focus();
          return false;
        } else if (ddbenificiary == "") {
          $("#ddbenificiary").css("border", "2px solid #ec1313");
          alert("Select Benificiary");
          $("#ddbenificiary").focus();
          return false;
        } else if (ddmessage == "") {
          $("#ddmessage").css("border", "2px solid #ec1313");
          alert("Enter Message");
          $("#ddmessage").focus();
          return false;
        }
      } else if (trnscto == "FD") {
        var fdno = $("#fdno").val();
        var fdpurpose = $("#fdpurpose").val();
        var fdmessage = $("#fdmessage").val();
        if (fdno == "") {
          $("#fdno").css("border", "2px solid #ec1313");
          alert("Select FD No.");
          $("#fdno").focus();
          return false;
        } else if (fdpurpose == "") {
          $("#fdpurpose").css("border", "2px solid #ec1313");
          alert("Select Purpose");
          $("#fdpurpose").focus();
          return false;
        } else if (fdmessage == "") {
          $("#fdmessage").css("border", "2px solid #ec1313");
          alert("Enter Message");
          $("#fdmessage").focus();
          return false;
        }
      } else if (trnscto == "Cheque") {
        var chqno = $("#chqno").val();
        var chqclient = $("#chqclient").val();
        var chqmessage = $("#chqmessage").val();
        if (chqno == "") {
          $("#chqno").css("border", "2px solid #ec1313");
          alert("Select Cheque No.");
          $("#chqno").focus();
          return false;
        } else if (chqclient == "") {
          $("#chqclient").css("border", "2px solid #ec1313");
          alert("Select Client");
          $("#chqclient").focus();
          return false;
        } else if (chqmessage == "") {
          $("#chqmessage").css("border", "2px solid #ec1313");
          alert("Enter Message");
          $("#chqmessage").focus();
          return false;
        }
      } else if (trnscto == "Loan Assignment") {
        var account_no = $("#account_no").val();
        var typeid = $("#typeid").val();
        var paidamt = $("#paidamt").val();
        var total_amt_emi = $("#total_amt_emi").val();
        var total_amt_cash = $("#total_amt_cash").val();
        var total_amt_oth = $("#total_amt_oth").val();
        var other_crg_emi = $("#other_crg_emi").val();
        var other_amt_emi = $("#other_amt_emi").val();

        if (account_no == "") {
          $("#account_no").css("border", "2px solid #ec1313");
          alert("Select Account no");
          $("#account_no").focus();
          return false;
        }
        if (typeid == "") {
          $("#typeid").css("border", "2px solid #ec1313");
          alert("Select Type");
          $("#typeid").focus();
          return false;
        }
        if (typeid == "EMI") {
          if (other_crg_emi == "") {
            $("#other_crg_emi").css("border", "2px solid #ec1313");
            alert("Select Other head");
            $("#other_crg_emi").focus();
            return false;
          }
          if (other_amt_emi == "") {
            $("#other_amt_emi").css("border", "2px solid #ec1313");
            alert("Select Other amount");
            $("#other_amt_emi").focus();
            return false;
          }
          if (total_amt_emi == "") {
            $("#total_amt_emi").css("border", "2px solid #ec1313");
            alert("Select Total amount");
            $("#total_amt_emi").focus();
            return false;
          }
          if (paidamt >= total_amt_emi) {
            $("#chqno").css("border", "2px solid #ec1313");
            alert("Total Amount should be equal or less than approved amount");
            $("#chqno").focus();
            return false;
          }
        }
        if (typeid == "Cash") {
          if (paidamt >= total_amt_cash) {
            $("#chqno").css("border", "2px solid #ec1313");
            alert("Total Amount should be equal or less than approved amount");
            $("#chqno").focus();
            return false;
          }
        }
        if (typeid == "Others") {
          if (paidamt >= total_amt_oth) {
            $("#chqno").css("border", "2px solid #ec1313");
            alert("Total Amount should be equal or less than approved amount");
            $("#chqno").focus();
            return false;
          }
        }
      } else if (trnscto == "Salary Advance") {
        var benif_acc = $("#benif_acc").val();
        var esa_id = $("#esa_id").val();
        var sa_remarks = $("#sa_remarks").val();
        if (benif_acc == "") {
          $("#benif_acc").css("border", "2px solid #ec1313");
          alert("Select Benificiary A/c");
          $("#benif_acc").focus();
          return false;
        } else if (esa_id == "") {
          $("#esa_id").css("border", "2px solid #ec1313");
          alert("Select ESA ID");
          $("#esa_id").focus();
          return false;
        } else if (sa_remarks == "") {
          $("#sa_remarks").css("border", "2px solid #ec1313");
          alert("Enter Remarks");
          $("#sa_remarks").focus();
          return false;
        }
      } else if (trnscto == "Loan Advance") {
        var benif_acc = $("#benif_acc").val();
        var loan_id = $("#loan_id").val();
        var la_remarks = $("#la_remarks").val();
        if (benif_acc == "") {
          $("#benif_acc").css("border", "2px solid #ec1313");
          alert("Select Benificiary A/c");
          $("#benif_acc").focus();
          return false;
        } else if (loan_id == "") {
          $("#loan_id").css("border", "2px solid #ec1313");
          alert("Select Loan ID");
          $("#loan_id").focus();
          return false;
        } else if (la_remarks == "") {
          $("#la_remarks").css("border", "2px solid #ec1313");
          alert("Enter Remarks");
          $("#la_remarks").focus();
          return false;
        }
      } else if (trnscto == "Asset Finance") {
        var benif_acc = $("#benif_acc").val();
        var af_id = $("#af_id").val();
        var af_remarks = $("#af_remarks").val();
        if (benif_acc == "") {
          $("#benif_acc").css("border", "2px solid #ec1313");
          alert("Select Benificiary A/c");
          $("#benif_acc").focus();
          return false;
        } else if (af_id == "") {
          $("#af_id").css("border", "2px solid #ec1313");
          alert("Select AF ID");
          $("#af_id").focus();
          return false;
        } else if (af_remarks == "") {
          $("#af_remarks").css("border", "2px solid #ec1313");
          alert("Enter Remarks");
          $("#af_remarks").focus();
          return false;
        }
      } else if (trnscto == "Bank Transfer") {
        var org_nm = $("#org_nm").val();
        var bnkaccnt = $("#bnkaccnt").val();
        var bnktrn_remarks = $("#bnktrn_remarks").val();
        if (org_nm == "") {
          $("#org_nm").css("border", "2px solid #ec1313");
          alert("Select Organisation");
          $("#org_nm").focus();
          return false;
        } else if (bnkaccnt == "") {
          $("#bnkaccnt").css("border", "2px solid #ec1313");
          alert("Select Bank Allias Name");
          $("#bnkaccnt").focus();
          return false;
        } else if (bnktrn_remarks == "") {
          $("#bnktrn_remarks").css("border", "2px solid #ec1313");
          alert("Enter Message");
          $("#bnktrn_remarks").focus();
          return false;
        }
      } else if (trnscto == "Expense") {
        var expns_for = $("#expns_for").val();
        var prjct = $("#prjct").val();
        var sub_prjct = $("#sub_prjct").val();
        var expreqno = $("#expreqno").val();
        var exp_req_amnt = $("#exp_req_amnt").val();
        var other_exp_charges = $("#other_exp_charges").val();
        var total_exp_charges = $("#total_exp_charges").val();
        if (expns_for == "") {
          $("#expns_for").css("border", "2px solid #ec1313");
          alert("Select Expense for");
          $("#expns_for").focus();
          return false;
        } else if (prjct == "") {
          $("#prjct").css("border", "2px solid #ec1313");
          alert("Select Project");
          $("#prjct").focus();
          return false;
        } else if (sub_prjct == "") {
          $("#sub_prjct").css("border", "2px solid #ec1313");
          alert("Enter Sub-Project");
          $("#sub_prjct").focus();
          return false;
        } else if (expreqno == "") {
          $("#expreqno").css("border", "2px solid #ec1313");
          alert("Enter Request Number");
          $("#expreqno").focus();
          return false;
        } else if (trnsc_type == "Credit") {
          $("#trnsc_type").css("border", "2px solid #ec1313");
          alert("Payment Transaction Type should be debit");
          $("#trnsc_type").focus();
          return false;
        } else if (exp_req_amnt == "") {
          $("#exp_req_amnt").css("border", "2px solid #ec1313");
          alert("Enter Request Amount");
          $("#exp_req_amnt").focus();
          return false;
        }else if(parseFloat(total_exp_charges) != parseFloat(paidamt)) {
          $("#exp_req_amnt").css("border", "2px solid #ec1313");
          alert("Request Amount should be equal with Paid/Approved Amount");
          $("#exp_req_amnt").focus();
          return false;
        }
      } else if (trnscto == "LC Processing") {
        var error = 0;
        var numberOfChecked = $("input:checkbox:checked").length;
        var total_amt = $("#total_amt").val();
        var paidamt = $("#paidamt").val();

        if ($("#lcnumid").val() == "") {
          error += 1;
          $("#lcnumid").css("border", "1px solid red");
        } else {
          $("#lcnumid").css("border", "1px solid green");
        }

        if (numberOfChecked == 0) {
          error += 1;
          $('input[type="checkbox"]').css("border", "1px solid red");
        }

        if (parseFloat(total_amt) != parseFloat(paidamt)) {
          error += 1;
          $("#total_amt").css("color", "red");
          $("#paidamt").css("color", "red");
        }

        if (error > 0) {
          return false;
        }
      } else if (
        trnscto != "Owner Withdraw" &&
        trnscto != "EMI" &&
        trnscto != "GST"
      ) {
        if (projectnm == "") {
          $("#orgnsn_name, #trnscto").css("border", "1px solid #D3D3D3");
          $("#projectnm").css("border", "2px solid #ec1313");
          alert("Pick The Project Name");
          $("#projectnm").focus();
          return false;
        } else if (subprjnm == "") {
          $("#orgnsn_name, #trnscto, #projectnm").css(
            "border",
            "1px solid #D3D3D3"
          );
          $("#subprjnm").css("border", "2px solid #ec1313");
          alert("Select Sub-Project Name");
          $("#subprjnm").focus();
          return false;
        } else {
          return true;
        }
      }
    });


    $('.select2').select2({

    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#trnscto").change(function() {
      var trnscto = $(this).val();
      var trnsctn_typ = $("#trnsc_type").val();
      var paidamt = $("#paidamt").val();
      var pay_bnkacc = $("#pay_bnkacc").val();
      var pay_orgnstn = $("#pay_orgnstn").val();

      if (trnscto == "Vendor") {
        // $("#dsplDtls").show();
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/Vendor_pay_assign/vendor_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Supplier") {
        // $("#dsplDtls").show();
        $.ajax({
          url: "supplier_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            trnsctyp: trnsctn_typ
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Transporter") {
        $("#dsplDtls").show();
        $.ajax({
          url: "trnsprt_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Withdraw") {
        // $("#dsplDtls").hide();
        $.ajax({
          url: "withdraw_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "GST") {
        $.ajax({
          url: "gst_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Collection") {
        $.ajax({
          url: "collection_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Expense") {
        $.ajax({
          url: "expense_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Rent") {
        $.ajax({
          url: "rent_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            pay_orgnstn: pay_orgnstn
          },
          type: 'POST',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "DD") {
        $.ajax({
          url: "dd_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "FD") {
        $.ajax({
          url: "fd_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Cheque") {
        alert(paidamt);
        alert(pay_bnkacc);
        $.ajax({
          url: "cheque_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Salary Advance") {
        $.ajax({
          url: "sal_adv_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Loan Advance") {
        $.ajax({
          url: "loan_adv_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Loan Assignment") {
        $.ajax({
          url: "loan_assign_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Asset Finance") {
        $.ajax({
          url: "assetfin_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "LC Processing") {
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/LC_processing_pay_assign/lcprocessing_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Salary Processing") {
        $.ajax({
          url: "salaryprocessing_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc,
            pay_orgnstn: pay_orgnstn
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Bank Transfer") {
        $.ajax({
          url: "banktransfer_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            paidamt: paidamt,
            bankaccdi: pay_bnkacc,
            pay_orgnstn: pay_orgnstn
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Others") {
        $.ajax({
          url: "others_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            pay_orgnstn: pay_orgnstn
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else if (trnscto == "Operator") {
        $.ajax({
          url: "operator_payment/ajaxOperator_payasgn.php",
          data: {
            bimpid: <?php echo $_GET['bimpid']; ?>
          },
          type: 'GET',
          success: function(response) {
            var resp = $.trim(response);
            $("#showPForm").html(resp);
          }
        });
      } else {
        $("#showPForm").html('');
      }
      var preqnum = $("#exitpreq").val();
      if (preqnum == '') {
        reqnumbers(trnscto);
      }

    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#projectnm").change(function() {
      var prjid = $(this).val();
      if (prjid != "") {
        $.ajax({
          url: "getsubprj.php",
          data: {
            projectnm: prjid
          },
          type: 'POST',
          success: function(response) {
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
<script>
  $(document).ready(function() {
    $("#projectnm").change(function() {
      var prjid = $(this).val();
      if (prjid != "") {
        $.ajax({
          url: "getbillmile.php",
          data: {
            projectnm: prjid
          },
          type: 'POST',
          success: function(result) {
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
<div id="page-wrapper" style="margin-left: 0;">
  <div class="row" style="margin-top: -35px;">
    <div class="col-lg-12">
      <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">
      <?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) {echo "Update Payment Assignment";} else if (isset($_GET['bimpid'])) { echo "Payment Assignment";} ?></h3>
    </div>
  </div>
  <!-- /.row -->
  <div class="row" style="margin: 10px;">
    <!-- Body Starts Here -->
    <?php if (isset($msg)) {
      echo "<i style=color:#33D15B;>" . $msg . "</i>";
    } ?>
    <form name="form" method="post" class="forms-sample" style="margin-left: 5px;">
      <legend>
        <h5 style="color: #008787;">Uploaded Payment Details</h5>
      </legend>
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
              <input type="text" class="form-control" name="stmnt_prvw" id="stmnt_prvw" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                  echo $fthimps->preview_id;
                                                                                                } ?>" readonly>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
            <div class="form-group">
              <label for="bankacc_id">Bank Account ID</label>
              <input type="text" class="form-control" name="bankacc_id" id="bankacc_id" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                  echo $fthimps->bnkacc_id;
                                                                                                } ?>" readonly>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group" id="preqnumsection">
              <label for="preqnum">Payment Request No.</label>
              <input type="hidden" name="exitpreq" id="exitpreq" value="<?php if (isset($_GET['bimpid'])) {
                                                                          echo $fthimps->pr_num;
                                                                        } ?>">
              <select class="form-control select2" name="preqnum" id="preqnum">
                <option value="<?php if (isset($_GET['bimpid'])) {
                                  echo $fthimps->pr_num;
                                } ?>"> <?php if (isset($_GET['bimpid'])) {
                                          echo $fthimps->pr_num;
                                        } ?></option>
              </select>
              <!-- <input type="text" class="form-control" name="preqnum" id="preqnum" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                echo $fthimps->pr_num;
                                                                                              } ?>" readonly> -->
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
              <label for="pay_orgnstn">Payment Under Organisation</label>// Gayatri code cheque
              <?php /*?>
              <select class="form-control select2" name="pay_orgnstn" id="pay_orgnstn" readonly>
                <?php
                if (isset($_GET['bimpid'])) {
                  $orgnid = $fthimps->orgnstn_id;
                  $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgnid'");
                  $fthorg = mysqli_fetch_object($orgqr);
                  echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                }
                ?>
              </select>
              <?php */?>
              <input type="text" class="form-control" name="pay_orgnstn" id="pay_orgnstn" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                echo $fthimps->pr_num;
                                                                                              } ?>" readonly>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
              <label for="pay_bnkacc">Payment Under Bank Account</label>
              <select class="form-control select2" name="pay_bnkacc" id="pay_bnkacc" readonly>
                <?php
                if (isset($_GET['bimpid'])) {
                  $bnkaccid = $fthimps->bnkacc_id;
                  $bnkqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$bnkaccid'");
                  $fthbacc = mysqli_fetch_object($bnkqr);
                  echo "<option value='" . $fthbacc->id . "'>" . $fthbacc->accnm . "</option>";
                }
                ?>
              </select>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
              <label for="trnsc_type">Payment Transaction Type</label>
              <input type="text" class="form-control" name="trnsc_type" id="trnsc_type" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                  echo $fthimps->transac_type;
                                                                                                } ?>" readonly>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
              <label for="trnscto">Transaction To/Type</label>
              <select class="form-control select2" name="trnscto" id="trnscto">
                <?php
                if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
                  echo "<option value='" . $row->trnscto . "'>" . $row->trnscto . "</option>";
                } else {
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
                  <option value="Bank Transfer">Bank Transfer</option>
                  <option value="Operator">Operator Payment</option>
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
              <input type="text" class="form-control" name="payee_nm" id="payee_nm" value="<?php if (isset($_GET['bimpid'])) {
                                                                                              echo $fthimps->payee_name;
                                                                                            } ?>" readonly>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
              <label for="paidamt">Paid/Approved Amount</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="paidamt" id="paidamt" value="<?php if (isset($_GET['bimpid'])) {
                                                                                              echo $fthimps->transac_amt;
                                                                                            } ?>" readonly>
              </div>
            </div>
          </div>
        </div>
        <div id="showPForm">
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="form-group">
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
<?php require_once('../new_footer.php'); ?>
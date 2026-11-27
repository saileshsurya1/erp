<?php include("../config.php");?>
<?php
$empid = $_SESSION['ERP_SESS_ID'];
if(isset($_POST['pay_bnkacc'])) // Add query
{
	$bnkimprt_id = mysqli_real_escape_string($con, $_POST['bimpid']);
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
    if($insqry){
    	if($trnscto == "Vendor"){ // If Transaction Type is 'Vendor'
          $vndrnm = mysqli_real_escape_string($con, $_POST['vndrnm']);
          $prjct_name = mysqli_real_escape_string($con, $_POST['prjct_name']);
          $jobodr_num = mysqli_real_escape_string($con, $_POST['jobodr_num']);
          $jobodr_val = mysqli_real_escape_string($con, $_POST['jobodr_val']);
          $subprjct_nm = mysqli_real_escape_string($con, $_POST['subprjct_nm  ']);
          $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
          $wrk_dscrptn = mysqli_real_escape_string($con, $_POST['wrk_dscrptn']);
          $subprjct_val = mysqli_real_escape_string($con, $_POST['subprjct_val']);
          $vndrinqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`, `bmsnm`, `wrk_dscrptn`, `subprjct_val`, `rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '$vndrnm', '$prjct_name', '$jobodr_num', '$jobodr_val', '$subprjct_nm', '$bmsnm', '$wrk_dscrptn', '$subprjct_val', '0', '$paid_amnt', '1')");
        }else if ($trnscto == "Supplier") { // If Transaction Type is 'Supplier'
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
          }else {
            $pr_numbr = '';
            $subprj_nm = '';
            $bms_name = '';
            $pramnt = '';
            $trnsrsn = mysqli_real_escape_string($con, $_POST['trnsrsn']);
            $trns_paid_amnt = $paid_amnt;
          }
          $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '$pr_numbr', '$subprj_nm', '$bms_name', '$pramnt', '0', '$pr_paid_amnt', '$trnsrsn', '0', '$trns_paid_amnt', '1')");
        }else if ($trnscto == "Transporter") { // If Transaction Type is 'Transporter'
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
        }else if ($trnscto == "GST") { // If Transaction Type is 'GST'
          $organisation = mysqli_real_escape_string($con, $_POST['organisation']);
          $state_nm = mysqli_real_escape_string($con, $_POST['state_nm']);
          $gstnum = mysqli_real_escape_string($con, $_POST['gstnum']);
          $fromdate = mysqli_real_escape_string($con, $_POST['fromdate']);
          $todate = mysqli_real_escape_string($con, $_POST['todate']);
          $gsttqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_gst` (`payent_id`, `pay_rqst_id`, `organisation`, `state_nm`, `gstnum`, `gst_req_amt`, `fromdate`, `todate`, `paid_gst_amt`, `status`) VALUES ('$pentry_last_id', '0', '$organisation', '$state_nm', '$gstnum', '0', '$fromdate', '$todate', '$paid_amnt', '1')");
        }else if ($trnscto == "Withdraw") { // If Transaction Type is 'Withdraw'
         $wdrawer_nm = mysqli_real_escape_string($con, $_POST['wdrawer_nm']);
   
         $ownrwdqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_owner_withdraw` (`payent_id`, `pay_rqst_id`, `wdrawer_nm`, `withdrw_req_amt`, `paid_wd_amt`, `status`) VALUES ('$pentry_last_id', '0', '$wdrawer_nm', '0', '$paid_amnt', '1')");
        }else if ($trnscto == "Collection") { // If Transaction Type is 'Collection'
         $debtor_typ = mysqli_real_escape_string($con, $_POST['debtor_typ']);
         $clientnm = mysqli_real_escape_string($con, $_POST['clientnm']);
   
         $ownrwdqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_collection` (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `col_req_amt`, `paid_col_amt`, `status`) VALUES ('$pentry_last_id', '0', '$debtor_typ', '$clientnm', '0', '$paid_amnt', '1')");
        }

        $updates = mysqli_query($con, "UPDATE fin_payment_entry SET preqnum='$rqstno' WHERE id='$pentry_last_id'");

        if($updates){
          echo 1;
        }
        else{
          echo 2;
        }
    } 
    
}
?>
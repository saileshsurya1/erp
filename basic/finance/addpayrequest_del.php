<?php 
require_once('../auth.php');
require_once('../config.php'); 
include('../workflownotif.php');
include('../approvalmatrixfunction.php');
 include('payfunction.php');
?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module
   # Page Name: addpayrequest.php
   # About Page: This page is used for giving all kinds of payment requests.  
   # Creation By: gayatri Gochhayat
   # Linked Page(s): 
   # Database Tables: 
   
   -->
<?php
if(isset($_POST['paysbmt'])) // Add query
  { 
    $reqbyid = $_SESSION['ERP_SESS_ID'];
    $reqby = $_SESSION['ERP_SESS_FULLNAME'];
    $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
    $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
    $payreqdt = date('Y-m-d H:i:s');
    // Main Payment Request Table Insertion
    $insqry = mysqli_query($con, "INSERT INTO `fin_payment_request` (`payreqdt`, `reqbyid`, `reqby`, `empcode`, `payreqfor`, `created_on`, `status`) VALUES ('$payreqdt', '$reqbyid', '$reqby', '$empcode', '$payreqfor', '$payreqdt', '1')");
    $last_payreq_id = mysqli_insert_id($con);
    if ($insqry) {
      if ($payreqfor == "Supplier") {   // If Request For is 'Supplier'
        $splrnm = mysqli_real_escape_string($con, $_POST['splrnm']);
        $dcbal = mysqli_real_escape_string($con, $_POST['dt_cr_bal']);
        $crlim = mysqli_real_escape_string($con, $_POST['crlim']);
        $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']);
        $po_num = mysqli_real_escape_string($con, $_POST['po_num']);
        $podt = mysqli_real_escape_string($con, $_POST['podt']);
        $poamt = mysqli_real_escape_string($con, $_POST['poamt']);
        $trnsprtamt = mysqli_real_escape_string($con, $_POST['trnsprtamt']);
        $inspcamt = mysqli_real_escape_string($con, $_POST['inspcamt']);
        $total_pramt = mysqli_real_escape_string($con, $_POST['total_pramt']);
        $ttl_reqamt = mysqli_real_escape_string($con, $_POST['ttl_reqamt']);
        $ttl_paid_amt = mysqli_real_escape_string($con, $_POST['ttl_paid_amt']);
        $ttl_balance = mysqli_real_escape_string($con, $_POST['ttl_balance']);
        $ttl_trns_amt = mysqli_real_escape_string($con, $_POST['ttl_trns_amt']);
        $final_req_amt = mysqli_real_escape_string($con, $_POST['final_req_amt']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $bankdetails_arr = array("acc_type"=>$_POST['acc_type'],"acc_number"=>$_POST['acc_number'],"bnk_name"=>$_POST['bnk_name'],"bnk_ifsc"=>$_POST['bnk_ifsc'],"bnk_brnc"=>$_POST['bnk_brnc']);
        $bank_str = serialize($bankdetails_arr);
        $splrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier` (`payreq_id`, `splrnm`, `dcbal`, `crlim`, `prjctnm`, `po_num`, `podt`, `poamt`, `trnsprtamt`, `inspcamt`, `total_pramt`, `ttl_reqamt`, `ttl_paid_amt`, `ttl_balance`, `ttl_trns_amt`, `final_req_amt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$splrnm', '$dcbal', '$crlim', '$prjctnm', '$po_num', '$podt', '$poamt', '$trnsprtamt', '$inspcamt', '$total_pramt', '$ttl_reqamt', '$ttl_paid_amt', '$ttl_balance', '$ttl_trns_amt', '$final_req_amt', '$reqmsg', '1','$bank_str')");
        $last_splr_req_id = mysqli_insert_id($con);
        if ($splrinqr) {
          // PR Details Insertion
          $sprqr = mysqli_query($con, "SELECT `sreqnum` FROM `fin_payment_request_supplier_pr` ORDER BY `id` DESC LIMIT 1");
          if (mysqli_num_rows($sprqr) > 0) {
            $fthsrn = mysqli_fetch_object($sprqr);
            $srnnum = explode('S/PR', $fthsrn->sreqnum);
            $snmbr = $srnnum[1] + 1;
          }
          else {
            $snmbr = 1;
          }
  
          $cnt_pr = count($_POST['prnum']);
  
          $rnums = array();
          $sbprjs = array();
          $tbms = array();
          for ($i=0; $i < $cnt_pr; $i++) { 
            $sreqnum = 'S/PR'.$snmbr;
            $prnum = mysqli_real_escape_string($con, $_POST['prnum'][$i]);
            $subprj = mysqli_real_escape_string($con, $_POST['subprj'][$i]);
            $subprjid = mysqli_real_escape_string($con, $_POST['subprjid'][$i]);
            $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm'][$i]);
            $pramt = mysqli_real_escape_string($con, $_POST['pramt'][$i]);
            $reqamt = mysqli_real_escape_string($con, $_POST['reqamt'][$i]);
            $paid_amt = mysqli_real_escape_string($con, $_POST['paid_amt'][$i]);
            $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal'][$i]);
            $prinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_pr` (`payreq_id`, `splr_req_id`, `sreqnum`,`po_num`,`prnum`, `subprj`,`subprjid`,`bmsnm`,`pramt`, `reqamt`, `paid_amt`, `remain_bal`) VALUES ('$last_payreq_id', '$last_splr_req_id', '$sreqnum','$po_num','$prnum', '$subprj','$subprjid','$bmsnm','$pramt', '$reqamt', '$paid_amt', '$remain_bal')");
            $rnums[] = $sreqnum;
            $sbprjs[] = $subprj;
            $tbms[] = $bmsnm;
  
            $snmbr++;
          }
          // End of PR Details Insertion
          // Transportaion Details Insertion
          $stprqr = mysqli_query($con, "SELECT `streqnum` FROM `fin_payment_request_supplier_transport` ORDER BY `id` DESC LIMIT 1");
          if (mysqli_num_rows($stprqr) > 0) {
            $fthstrn = mysqli_fetch_object($stprqr);
            $strnum = explode('ST/PR', $fthstrn->streqnum);
            $stnmbr = $strnum[1] + 1;
          }
          else {
            $stnmbr = 1;
          }
  
          $cnt_tr = count($_POST['trns_rsn']);
          $streqs = array();
          for ($j=0; $j < $cnt_tr; $j++) { 
            $streqnum = 'ST/PR'.$stnmbr;
            $trns_rsn = mysqli_real_escape_string($con, $_POST['trns_rsn'][$j]);
            $trans_req = mysqli_real_escape_string($con, $_POST['trans_req'][$j]);
  
            $trnsinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_transport` (`payreq_id`, `splr_req_id`, `streqnum`, `trns_rsn`, `trans_req`,`po_num`) VALUES ('$last_payreq_id', '$last_splr_req_id', '$streqnum', '$trns_rsn', '$trans_req','$po_num')");
  
            $streqs[] = $streqnum;
  
            $stnmbr++;
          }
          // End of Transportaion Details Insertion
          $allrqs = array_merge($rnums, $streqs);
          $allsrn = implode('#', $allrqs);
          $allsps = implode('#', $sbprjs);
          $allbms = implode('#', $tbms);
          // Insert Into All Payment Request for Approval
          $url = 'finance/payapproval_supplier.php';
          $menuid = getMenuById($con,$url);// provide menu id
          $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);// get organisation id
          $currency = getDtls($con,'currency','prj_po_order','po_no',$po_num);// get organisation id
          $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`) VALUES ('$last_payreq_id','$organisation_id','$reqbyid', '1', '$allsrn', '$payreqdt', '$payreqfor', '$last_splr_req_id', '$splrnm', '$prnum', '$allsps', '$allbms', '$final_req_amt', '', 'Credit','0','0','0','1','$currency')");
          /*notification */
            $last_all_pay_id = mysqli_insert_id($con);
            $res = mysqli_query($con, "select `id` from prj_subproject where pid = '" . $prjctnm . "' AND `spname` = 'NBI'");
            $subprojectdetails = mysqli_fetch_object($res);
            $subprojectid = $subprojectdetails->id;// get sub project id for notification
            $deptid = getdeptid($con,$reqbyid);
            $stage_no = 0;
            $status = 0;
            $employeeid = getapprover($con,$menuid,$stage_no,$status,$prjctnm,'',$deptid,$final_req_amt,$reqbyid);
            $last_id = $last_vndr_req_id;
            $notificationmsg = "Payment Request for Supplier having Request Amount : RS ".$final_req_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
            sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$employeeid,"finance/payapproval_supplier.php",'');
          /*notification */
          $msg = "Payment Request for Supplier Added Successfully";
        }
      }else if ($payreqfor == "Vendor") { // If Request For is 'Vendor'
        $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
        $crlimit = mysqli_real_escape_string($con, $_POST['crlimit']);
        $dtcrbal = mysqli_real_escape_string($con, $_POST['dtcrbal']);
        $prjnm = mysqli_real_escape_string($con, $_POST['prjnm']);
        $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);
        $jobodrval = mysqli_real_escape_string($con, $_POST['jobodrval']);
        $workval = mysqli_real_escape_string($con, $_POST['workval']);
        $invcval = mysqli_real_escape_string($con, $_POST['invcval']);
        $paidamt = mysqli_real_escape_string($con, $_POST['paidamt']);
        $amtpend = mysqli_real_escape_string($con, $_POST['amtpend']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $bankdetails_arr = array("acc_type"=>$_POST['acc_type'],"acc_number"=>$_POST['acc_number'],"bnk_name"=>$_POST['bnk_name'],"bnk_ifsc"=>$_POST['bnk_ifsc'],"bnk_brnc"=>$_POST['bnk_brnc']);
        $bank_str = serialize($bankdetails_arr);
        $vndrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_vendor` (`payreq_id`, `vendornm`, `crlimit`, `dtcrbal`, `prjnm`, `jobodrnum`, `jobodrval`, `workval`, `invcval`, `paidamt`, `amtpend`, `reqmsg`, `status`,`beneficiary_details`) VALUES 
        ('$last_payreq_id', '$vendornm', '$crlimit', '$dtcrbal', '$prjnm', '$jobodrnum', '$jobodrval', '$workval', '$invcval', '$paidamt', '$amtpend', '$reqmsg', '1','$bank_str')");
        $last_vndr_req_id = mysqli_insert_id($con);
        if ($vndrinqr) {
          $vrnqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_vendor_subprj` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
          if (mysqli_num_rows($vrnqr) > 0) {
            $fthvrn = mysqli_fetch_object($vrnqr);
            $vrqnum = explode('V/PR', $fthvrn->vreqnum);
            $vnmbr = $vrqnum[1] + 1;
          }
          else {
            $vnmbr = 1;
          }
  
          $vreqnum = 'V/PR'.$vnmbr;
          $subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
          $bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
          $work_desc = mysqli_real_escape_string($con, $_POST['work_desc']);
          $subprj_val = mysqli_real_escape_string($con, $_POST['subprj_val']);
          $amt_paid = mysqli_real_escape_string($con, $_POST['amt_paid']);
          $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal']);
          $final_req_amt = mysqli_real_escape_string($con, $_POST['req_amt']);
          if(isset($_POST['rate_contract_qty'])){
            $rate_contract_qty = mysqli_real_escape_string($con, $_POST['rate_contract_qty']);//rate contract only
          }
          else{
            $rate_contract_qty = '0';
          }
          $spinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_vendor_subprj` (`payreqid`, `vndr_req_id`, `vreqnum`, `subprjid`, `bmsid`, `work_desc`, `subprj_val`, `amt_paid`, `remain_bal`, `req_amt`, `tds_cent`, `tds_val`, `payable_amt`,`rate_contract_qty`, `status`) VALUES ('$last_payreq_id', '$last_vndr_req_id', '$vreqnum', '$subprjid', '$bmsid', '$work_desc', '$subprj_val', '$amt_paid', '$remain_bal', '$final_req_amt', '', '', '','$rate_contract_qty', '1')");
  
          if ($spinqr){
            $url = 'finance/payapproval_vendor.php';
            $menuid = getMenuById($con,$url);// provide menu id
            $organisation_id = '';
            $currency = '';
            // Insert Into All Payment Request for Approval
            $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`) VALUES ('$last_payreq_id','$organisation_id','$reqbyid', '0', '$vreqnum', '$payreqdt', '$payreqfor', '$last_vndr_req_id', '$vendornm', '$jobodrnum', '$subprjid', '$bmsid', '$final_req_amt', '$amt_range_id', 'Credit', '0', '0','0','1','$currency')");
            if($aprvlqr){
              /*notification */
              $last_insert_id = mysqli_insert_id($con);
              $projectid = '';
              $subprojectid = '';// get sub project id for notification
              $deptid = getdeptid($con,$reqbyid);
              $stage_no = 0;
              $status = 0;
              $employeeid = getapprover($con,$menuid,$stage_no,$status,$projectid,$subprojectid,$deptid,$final_req_amt,$reqbyid);
              $notificationmsg = "Payment Request for Vendor having Request Amount : RS ".$final_req_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
              sendWfnotification($con,$notificationmsg,$last_insert_id,"Vendor",'','',$employeeid,$url,'');
              /*notification */
              $msg = "Payment Request for Vendor Added Successfully";
            }
          }
        }
      }else if ($payreqfor == "Transporter") { // If Request For is 'Transporter'
        $trnqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_transporter` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
        if (mysqli_num_rows($trnqr) > 0) {
          $fthtrn = mysqli_fetch_object($trnqr);
          $trqnum = explode('T/PR', $fthtrn->treqnum);
          $tnmbr = $trqnum[1] + 1;
        }
        else {
          $tnmbr = 1;
        }
  
        $treqnum = 'T/PR'.$tnmbr;
        $trnsprtnm = mysqli_real_escape_string($con, $_POST['trnsprtnm']);
        $cr_lmt = mysqli_real_escape_string($con, $_POST['cr_lmt']);
        $dt_cr_bal = mysqli_real_escape_string($con, $_POST['dt_cr_bal']);
        $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
        $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
        $bms_id = mysqli_real_escape_string($con, $_POST['bms_id']);
        $po_no = mysqli_real_escape_string($con, $_POST['po_no']);
        $plc_from = mysqli_real_escape_string($con, $_POST['plc_from']);
        $place_to = mysqli_real_escape_string($con, $_POST['place_to']);
        $distance = mysqli_real_escape_string($con, $_POST['distance']);
        $material = mysqli_real_escape_string($con, $_POST['material']);
        $mat_weight = mysqli_real_escape_string($con, $_POST['mat_weight']);
        $srvc_typ = mysqli_real_escape_string($con, $_POST['srvc_typ']);
        $lorry_model = mysqli_real_escape_string($con, $_POST['lorry_model']);
        $dala_type = mysqli_real_escape_string($con, $_POST['dala_type']);
        $carry_cap = mysqli_real_escape_string($con, $_POST['carry_cap']);
        $amount = mysqli_real_escape_string($con, $_POST['amount']);
        $rate_per_km = mysqli_real_escape_string($con, $_POST['rate_per_km']);
        $rate_per_kg = mysqli_real_escape_string($con, $_POST['rate_per_kg']);
        $adv_cent = mysqli_real_escape_string($con, $_POST['adv_cent']);
        $adv_amnt = mysqli_real_escape_string($con, $_POST['adv_amnt']);
        $final_amnt = mysqli_real_escape_string($con, $_POST['final_amnt']);
        $rqst_amnt = mysqli_real_escape_string($con, $_POST['rqst_amnt']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
        $bankdetails_arr = array("acc_type"=>$_POST['acc_type'],"acc_number"=>$_POST['acc_number'],"bnk_name"=>$_POST['bnk_name'],"bnk_ifsc"=>$_POST['bnk_ifsc'],"bnk_brnc"=>$_POST['bnk_brnc']);
        $bank_str = serialize($bankdetails_arr);
  
        $trnsinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_transporter` (`payreq_id`, `treqnum`, `trnsprtnm`, `cr_lmt`, `dt_cr_bal`, `prjid`, `subprj_id`, `bms_id`, `po_no`, `plc_from`, `place_to`, `distance`, `material`, `mat_weight`, `srvc_typ`, `lorry_model`, `dala_type`, `carry_cap`, `amount`, `rate_per_km`, `rate_per_kg`, `adv_cent`, `adv_amnt`, `final_amnt`, `rqst_amnt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$treqnum', '$trnsprtnm', '$cr_lmt', '$dt_cr_bal', '$prjid', '$subprj_id', '$bms_id', '$po_no', '$plc_from', '$place_to', '$distance', '$material', '$mat_weight', '$srvc_typ', '$lorry_model', '$dala_type', '$carry_cap', '$amount', '$rate_per_km', '$rate_per_kg', '$adv_cent', '$adv_amnt', '$final_amnt', '$rqst_amnt', '$reqmsg', '1','$bank_str')");
  
        $last_trns_req_id = mysqli_insert_id($con);
  
        if ($trnsinqr) {
          // Insert Into All Payment Request for Approval
          $url = 'finance/payapproval_transporter.php';
          $menuid = getMenuById($con,$url);// provide menu id
          $currency = '';// get organisation id
          $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$treqnum', '$payreqdt', '$payreqfor', '$last_trns_req_id', '$trnsprtnm', '$po_no', '$subprj_id', '$bms_id', '$rqst_amnt', '$apprid', 'Credit','0','0','0','1','$currency')");
          /*notification */
            $last_all_pay_id = mysqli_insert_id($con);
            $prjctnm ='';
            $subprojectid = '';// get sub project id for notification
            $deptid = getdeptid($con,$reqbyid);
            $stage_no = 0;
            $status = 0;
            $employeeid = getapprover($con,$menuid,$stage_no,$status,$prjctnm,$subprojectid,$deptid,$rqst_amnt,$reqbyid);
            $notificationmsg = "Payment Request for Transport having Request Amount : RS ".$rqst_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
            sendWfnotification($con,$notificationmsg,$last_trns_req_id,"Transport",'','',$employeeid,"finance/payapproval_transporter.php",'');
          /*notification */
  
          $msg="Payment Request for Transporter Added Successfully";
        }
      }else if ($payreqfor == "Collection") {
        $clctnqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_collection` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
        if (mysqli_num_rows($clctnqr) > 0) {
          $fthcl = mysqli_fetch_object($clctnqr);
          $crqnum = explode('C/PR', $fthcl->creqnum);
          $cnmbr = $crqnum[1] + 1;
        }
        else {
          $cnmbr = 1;
        }
        $creqnum = 'C/PR'.$cnmbr;
        $dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
        $client_nm = mysqli_real_escape_string($con, $_POST['client_nm']);
        $crdtbal = mysqli_real_escape_string($con, $_POST['crdtbal']);
        $rqst_amnt = mysqli_real_escape_string($con, $_POST['rqst_amnt']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
        $bankdetails_arr = array("acc_type"=>$_POST['acc_type'],"acc_number"=>$_POST['acc_number'],"bnk_name"=>$_POST['bnk_name'],"bnk_ifsc"=>$_POST['bnk_ifsc'],"bnk_brnc"=>$_POST['bnk_brnc']);
        $bank_str = serialize($bankdetails_arr);
        $clninqr = mysqli_query($con, "INSERT INTO `fin_payment_request_collection` (`payreq_id`, `creqnum`, `dbtr_typ`, `client_nm`, `crdtbal`, `rqst_amnt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$creqnum', '$dbtr_typ', '$client_nm', '$crdtbal', '$rqst_amnt', '$reqmsg', '1','$bank_str')");
        $last_cln_req_id = mysqli_insert_id($con);
        if($clninqr){
          $url = 'finance/payapproval_supplier.php';
          $menuid = getMenuById($con,$url);// provide menu id
          $currency = '';
          // Insert Into All Payment Request for Approval
          $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`, `status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$creqnum', '$payreqdt', '$payreqfor', '$last_cln_req_id', '$client_nm', '', '', '', '$rqst_amnt', '', 'Credit','0','0','0','1','$currency')");
          
          /*notification */
           $last_all_pay_id = mysqli_insert_id($con);
           $deptid = getdeptid($con,$reqbyid);
           $stage_no = 0;
           $status = 0;
           $prjctnm = ''; 
           $subprojectid = '';// get sub project id for notification
           $employeeid = getapprover($con,$menuid,$stage_no,$status,$prjctnm,$subprojectid,$deptid,$final_req_amt,$reqbyid);
           $notificationmsg = "Payment Request for Collection having Request Amount : RS ".$rqst_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
           sendWfnotification($con,$notificationmsg,$last_all_pay_id,"Collection",'','',$employeeid,$url,'');
           /*notification */
  
          $msg = "Payment Request for Collection Added Successfully";
        }
      }else if ($payreqfor == "GST") { // If Request For is 'GST'
        $gstqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_gst` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
        if (mysqli_num_rows($gstqr) > 0) {
          $fthgst = mysqli_fetch_object($gstqr);
          $grqnum = explode('G/PR', $fthgst->greqnum);
          $gnmbr = $grqnum[1] + 1;
        }
        else {
          $gnmbr = 1;
        }
        $greqnum = 'G/PR'.$gnmbr;
        $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
        $statenm = mysqli_real_escape_string($con, $_POST['statenm']);
        $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
        $amnt = mysqli_real_escape_string($con, $_POST['amnt']);
        $fromdt = mysqli_real_escape_string($con, $_POST['fromdt']);
        $todt = mysqli_real_escape_string($con, $_POST['todt']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $gstinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_gst` (`payreq_id`, `greqnum`, `orgnstn`, `statenm`, `gstin`, `amnt`, `fromdt`, `todt`, `reqmsg`, `status`) VALUES ('$last_payreq_id', '$greqnum', '$orgnstn', '$statenm', '$gstin', '$amnt', '$fromdt', '$todt', '$reqmsg', '1')");
        $last_gst_req_id = mysqli_insert_id($con);
        if ($gstinqr) {
          // Insert Into All Payment Request for Approval
          $url = 'finance/payapproval_gst.php';
          $menuid = getMenuById($con,$url);// provide menu id
          $currency = '';// get organisation id
          $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$greqnum', '$payreqdt', '$payreqfor', '$last_gst_req_id', '', '', '', '', '$amnt', '$apprid', 'Credit', '0', '0', '0', '1','$currency')");
          /*notification */
          $last_all_pay_id = mysqli_insert_id($con);
          $deptid = getdeptid($con,$reqbyid);
          $stage_no = 0;
          $status = 0;
          $prjctnm = '';
          $subprojectid = '';
          $employeeid = getapprover($con,$menuid,$stage_no,$status,$prjctnm,$subprojectid,$deptid,$amnt,$reqbyid);
          $notificationmsg = "Payment Request for GST having Request Amount : RS ".$amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
          sendWfnotification($con,$notificationmsg,$last_gst_req_id,"GST",'','',$employeeid,$url,'');
          /*notification */
          $msg = "Payment Request for GST Added Successfully";
        }
      }else if ($payreqfor == "Withdraw") { // If Request For is 'Withdraw'
        $wthdrwqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_withdraw` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
  
        if (mysqli_num_rows($wthdrwqr) > 0) {
          $fthwd = mysqli_fetch_object($wthdrwqr);
          $wrqnum = explode('W/PR', $fthwd->wreqnum);
          $wnmbr = $wrqnum[1] + 1;
        }
        else {
          $wnmbr = 1;
        }
  
        $wreqnum = 'W/PR'.$wnmbr;
        $drwrnm = mysqli_real_escape_string($con, $_POST['drwrnm']);
        $req_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
        $wdinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_withdraw` (`payreq_id`, `wreqnum`, `drwrnm`, `req_amnt`, `reqmsg`, `status`) VALUES ('$last_payreq_id', '$wreqnum', '$drwrnm', '$req_amnt', '$reqmsg', '1')");
        $last_ow_req_id = mysqli_insert_id($con);
  
        if ($wdinqr) {
          $url = 'finance/payapproval_withdraw.php';
          $menuid = getMenuById($con,$url);// provide menu id
          $currency = '';// get organisation id
          $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`, `status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$wreqnum', '$payreqdt', '$payreqfor', '$last_ow_req_id', '$drwrnm', 'NA', 'NA', 'NA', '$req_amnt', '$apprid', 'Credit','0', '0', '0', '1','$currency')");
            /*notification */
           $last_all_pay_id = mysqli_insert_id($con);
           $deptid = getdeptid($con,$reqbyid);
           $stage_no = 0;
           $status = 0;
           $employeeid = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,$req_amnt,$reqbyid);
           $notificationmsg = "Payment Request for Withdraw having Request Amount : RS ".$req_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
           sendWfnotification($con,$notificationmsg,$last_all_pay_id,"Withdraw",'','',$employeeid,$url,'');
           /*notification */
          $msg = "Payment Request for Withdraw Added Successfully";
        }
      }else if ($payreqfor == "Rent") { 
        $rent_tbl_id = $_POST['rent_tbl_id'];
        $updt_dt = $_POST['updt_dt'];
        $dt_up = mysqli_query($con,"UPDATE `rent_entry_details` SET `pymnt_dt`='$updt_dt' WHERE `id`='$rent_tbl_id' "); 
        $org_id = mysqli_real_escape_string($con,$_POST['org_id']);
        $year = mysqli_real_escape_string($con,$_POST['year']);
        $month = mysqli_real_escape_string($con,$_POST['month']);
        $type = mysqli_real_escape_string($con,$_POST['type']);
        $purpose = mysqli_real_escape_string($con,$_POST['purpose']);
        $ttl_rate = mysqli_real_escape_string($con,$_POST['ttl_rate']);
        $rnt_ins = mysqli_query($con,"INSERT INTO `fin_payment_request_rent`(`payreq_id`, `org_id`, `year`, `month`, `type`, `purpose`, `ttl_rate`, `status`) VALUES ('$last_payreq_id', '$org_id', '$year', '$month', '$type', '$purpose', '$ttl_rate', '1')");
        $last_rnt_req_id = mysqli_insert_id($con);
        if($rnt_ins){
          if(isset($_POST['rnt_chk_bx'])){
            $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` ORDER BY `id` DESC LIMIT 1");
            if (mysqli_num_rows($rnt_c) > 0) {
              $rnt = mysqli_fetch_object($rnt_c);
              $rnt_nm = explode('R/PR', $rnt->rnt_rqst_num);
              $at_nm = $rnt_nm[1] + 1;
            }
            else {
              $at_nm = 1;
            }
  
            $chkbx = count($_POST['rnt_chk_bx']);
            for ($i=0; $i <$chkbx ; $i++) { 
              $rnt_rqst_num = 'R/PR'.$at_nm;
              $rnt_code = mysqli_real_escape_string($con,$_POST['rnt_code'][$i]);
              $rnt_pymnt_dt = mysqli_real_escape_string($con,$_POST['rnt_pymnt_dt'][$i]);
              $client = mysqli_real_escape_string($con,$_POST['client'][$i]);
              $p_id  = mysqli_real_escape_string($con,$_POST['p_id'][$i]);
              $sp_id = mysqli_real_escape_string($con,$_POST['sp_id'][$i]);
              $rate = mysqli_real_escape_string($con,$_POST['rate'][$i]);
              $dtls_entry = mysqli_query($con,"INSERT INTO `fin_payment_request_rent_details`(`payreq_id`, `last_rnt_req_id`,`rnt_rqst_num` ,`rnt_code`, `rnt_pymnt_dt`, `client`, `p_id`, `sp_id`, `rate`, `status`) VALUES ('$last_payreq_id', '$last_rnt_req_id', '$rnt_rqst_num','$rnt_code', '$rnt_pymnt_dt', '$client', '$p_id', '$sp_id', '$rate', '1')");
  
              $all_rqst[] = $rnt_rqst_num;
              $at_nm++;
            }
          }
          $rqst_all = implode('#', $all_rqst);
          $url = 'finance/payapproval_rent.php';
          $menuid = getMenuById($con,$url);// provide menu id
          $currency = '';// get organisation id
          $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`, `status`,`currency`) VALUES ('$last_payreq_id','$org_id','$reqbyid', '1','$rqst_all','$payreqdt','$payreqfor','$last_rnt_req_id','$ttl_rate','$apprid','Credit', '0', '0', '0', '1','$currency')");
          /*notification */
            $last_all_pay_id = mysqli_insert_id($con);
            $deptid = getdeptid($con,$reqbyid);
            $stage_no = 0;
            $status = 0;
            $employeeid = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,$rate,$reqbyid);
            $last_id = $last_vndr_req_id;
            $notificationmsg = "Payment Request for Supplier having Request Amount : RS ".$rate." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
            sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$employeeid,$url,'');
          /*notification */
          $msg = "Payment Request for Rent Added Successfully";
        }
      }else if ($payreqfor == "charity") { 
         $org = count($_POST['org_id']);
         for ($i=0; $i < $org; $i++) {
           $org_id = $_POST['org_id'][$i];
           $time = $_POST['year'];
           $type = $_POST['p_id'][$i];
           $rate = mysqli_real_escape_string($con,$_POST['rate']);
           $charity_id = $_POST['charity_id'][$i];
           $ttl_rate = $_POST['ttl_rate'];
           $charity_ins = mysqli_query($con, "INSERT INTO `fin_payment_request_charity` (`payreq_id`, `org_id`, `year`, `amount`, `charity_id`) VALUES 
           ('$last_payreq_id',$org_id,'$time','$rate','$charity_id')");
         }
         $irr = count($_POST['org_id_irr']);
         for ($i=0; $i <$irr; $i++) { 
           $time = $_POST['year'];
           $org_id_irr = $_POST['org_id_irr'][$i];
           $amount_irr = $_POST['amount_irr'][$i];
           $charity_ins_all = mysqli_query($con, "INSERT INTO `fin_payment_request_charity` (`payreq_id`, `org_id`, `year`, `amount`, `charity_id`) VALUES 
           ('$last_payreq_id', '$org_id_irr', '$time','$amount_irr','0')");
           $last_rnt_req_id = mysqli_insert_id($con);
         }

         $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_charity` ORDER BY `id` DESC LIMIT 1");
         
         $last_num = mysqli_fetch_object($rnt_c);
         $last_no = $last_num->id;

         $total_no = $last_no + 1;

         $rqst_all = 'CH/PR'.$total_no;

         $message = mysqli_real_escape_string($con,$_POST['message']);
         //insert query
         $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`stage_no`,`status`) VALUES 
         ('$last_payreq_id','$org_id','$reqbyid', '0','$rqst_all','$payreqdt','$payreqfor','$last_rnt_req_id','$ttl_rate','$apprid','Credit', '0', '0', '0', '1')");
          /*notification */
             $last_all_pay_id = mysqli_insert_id($con);
             $employeeid = getDtls($con,'payreq_by_id','fin_all_pay_request','id',$last_all_pay_id);// get employee id
             $deptid = getdeptid($con,$employeeid);
             $stage_no = 0;
             $status = 0;
             $employeeid = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,$rate);
              $notificationmsg = "Payment Request for Charity having Request Amount : RS ".$rate." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
            sendWfnotification($con,$notificationmsg,$last_all_pay_id,"Charity",'','',$employeeid,"finance/payapproval_charity.php",'');
          /*notification */
           $msg = "Payment Request for Charity Added Successfully";  
      }else if ($payreqfor == "Others") {
        $othrqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
  
        if (mysqli_num_rows($othrqr) > 0) {
          $fthothr = mysqli_fetch_object($othrqr);
          $orqnum = explode('O/PR', $fthothr->oreqnum);
          $onmbr = $orqnum[1] + 1;
        }
        else {
          $onmbr = 1;
        }
        $oreqnum = 'O/PR'.$onmbr;
        $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
        $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
        $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
        $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
        $reqst_amt = mysqli_real_escape_string($con, $_POST['reqst_amt']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
        $bankdetails_arr = array("acc_type"=>$_POST['acc_type'],"acc_number"=>$_POST['acc_number'],"bnk_name"=>$_POST['bnk_name'],"bnk_ifsc"=>$_POST['bnk_ifsc'],"bnk_brnc"=>$_POST['bnk_brnc']);
        $bank_str = serialize($bankdetails_arr);
        $othrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_others` (`payreq_id`, `oreqnum`, `othrhead`,`prjid`,`subprj_id`,`prtclr`, `reqst_amt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$oreqnum', '$othrhead','$prjid','$subprj_id','$prtclr', '$reqst_amt', '$reqmsg', '1','$bank_str')");
  
        $last_othr_req_id = mysqli_insert_id($con);
  
        if ($othrinqr) {
          // Insert Into All Payment Request for Approval
          $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$oreqnum', '$payreqdt', '$payreqfor', '$last_othr_req_id', '$prtclr', 'NA', 'NA', 'NA', '$reqst_amt', '$apprid', 'Credit', '0', '0', '0', '1')");
             /*notification */
           $last_all_pay_id = mysqli_insert_id($con);
           $employeeid = getDtls($con,'payreq_by_id','fin_all_pay_request','id',$last_all_pay_id);// get employee id
           $deptid = getdeptid($con,$employeeid);
           $stage_no = 0;
           $status = 0;
           $employeeid = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,$reqst_amt);
           $notificationmsg = "Payment Request for Others having Request Amount : RS ".$reqst_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
           sendWfnotification($con,$notificationmsg,$last_all_pay_id,"Others",'','',$employeeid,"finance/payapproval_others.php",'');
         /*notification */
  
          $msg = "Payment Request for Others Added Successfully";
        }
      }
    }
    echo"<script>";
    echo"document.location='payment/mngmypayreq.php?msg=".$msg."'";
    echo"</script>";
  }
?>
<?php 
   /*if(isset($_POST['uppaysbmt'])) // Update query
   {
     $id = $_GET['id'];
     $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
   
     $up = mysqli_query($con, "UPDATE `fin_payment_request` SET `payreqfor`='$payreqfor' WHERE `id`='$id'");
   
     if ($up) {
     //////////////////////////// Start of Update of Supplier Details ////////////////////////////
       if ($payreqfor == "Supplier") {   // If Request For is 'Supplier'
         $splrnm = mysqli_real_escape_string($con, $_POST['splrnm']);
         $dcbal = mysqli_real_escape_string($con, $_POST['dt_cr_bal']);
         $crlim = mysqli_real_escape_string($con, $_POST['crlim']);
         $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']);
         $po_num = mysqli_real_escape_string($con, $_POST['po_num']);
         $podt = mysqli_real_escape_string($con, $_POST['podt']);
         $poamt = mysqli_real_escape_string($con, $_POST['poamt']);
         $trnsprtamt = mysqli_real_escape_string($con, $_POST['trnsprtamt']);
         $inspcamt = mysqli_real_escape_string($con, $_POST['inspcamt']);
         $total_pramt = mysqli_real_escape_string($con, $_POST['total_pramt']);
         $ttl_reqamt = mysqli_real_escape_string($con, $_POST['ttl_reqamt']);
         $ttl_paid_amt = mysqli_real_escape_string($con, $_POST['ttl_paid_amt']);
         $ttl_balance = mysqli_real_escape_string($con, $_POST['ttl_balance']);
         $ttl_trns_amt = mysqli_real_escape_string($con, $_POST['ttl_trns_amt']);
         $final_req_amt = mysqli_real_escape_string($con, $_POST['final_req_amt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
         $bankdetails_arr[] = array("acc_type"=>$acc_type,"acc_number"=>$acc_number,"bnk_name"=>$bnk_name,"bnk_ifsc"=>$bnk_ifsc,"bnk_brnc"=>$bnk_brnc);
         $bank_str = serialize($bankdetails_arr);
         $splrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier` (`payreq_id`, `splrnm`, `dcbal`, `crlim`, `prjctnm`, `po_num`, `podt`, `poamt`, `trnsprtamt`, `inspcamt`, `total_pramt`, `ttl_reqamt`, `ttl_paid_amt`, `ttl_balance`, `ttl_trns_amt`, `final_req_amt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$splrnm', '$dcbal', '$crlim', '$prjctnm', '$po_num', '$podt', '$poamt', '$trnsprtamt', '$inspcamt', '$total_pramt', '$ttl_reqamt', '$ttl_paid_amt', '$ttl_balance', '$ttl_trns_amt', '$final_req_amt', '$reqmsg', '1','$bank_str')");
         $last_splr_req_id = mysqli_insert_id($con);
         if ($splrinqr) {
           // PR Details Insertion
           $sprqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_pr` ORDER BY `id` DESC LIMIT 1");
           if (mysqli_num_rows($sprqr) > 0) {
             $fthsrn = mysqli_fetch_object($sprqr);
             $srnnum = explode('S/PR', $fthsrn->sreqnum);
             $snmbr = $srnnum[1] + 1;
           }
           else {
             $snmbr = 1;
           }
   
           $cnt_pr = count($_POST['prnum']);
   
           $rnums = array();
           $sbprjs = array();
           $tbms = array();
   
           for ($i=0; $i < $cnt_pr; $i++) { 
             $sreqnum = 'S/PR'.$snmbr;
             $prnum = mysqli_real_escape_string($con, $_POST['prnum'][$i]);
             $subprj = mysqli_real_escape_string($con, $_POST['subprj'][$i]);
             $subprjid = mysqli_real_escape_string($con, $_POST['subprjid'][$i]);
             $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm'][$i]);
             $pramt = mysqli_real_escape_string($con, $_POST['pramt'][$i]);
             $reqamt = mysqli_real_escape_string($con, $_POST['reqamt'][$i]);
             $paid_amt = mysqli_real_escape_string($con, $_POST['paid_amt'][$i]);
             $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal'][$i]);
             $prinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_pr` (`payreq_id`, `splr_req_id`, `sreqnum`,`po_num`,`prnum`, `subprj`,`subprjid`,`bmsnm`,`pramt`, `reqamt`, `paid_amt`, `remain_bal`) VALUES ('$last_payreq_id', '$last_splr_req_id', '$sreqnum','$po_num','$prnum', '$subprj','$subprjid','$bmsnm','$pramt', '$reqamt', '$paid_amt', '$remain_bal')");
             $rnums[] = $sreqnum;
             $sbprjs[] = $subprj;
             $tbms[] = $bmsnm;
   
             $snmbr++;
           }
           // End of PR Details Insertion
           // Transportaion Details Insertion
           $stprqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_transport` ORDER BY `id` DESC LIMIT 1");
           if (mysqli_num_rows($stprqr) > 0) {
             $fthstrn = mysqli_fetch_object($stprqr);
             $strnum = explode('ST/PR', $fthstrn->streqnum);
             $stnmbr = $strnum[1] + 1;
           }
           else {
             $stnmbr = 1;
           }
   
           $cnt_tr = count($_POST['trns_rsn']);
   
           $streqs = array();
   
           for ($j=0; $j < $cnt_tr; $j++) { 
             $streqnum = 'ST/PR'.$stnmbr;
             $trns_rsn = mysqli_real_escape_string($con, $_POST['trns_rsn'][$j]);
             $trans_req = mysqli_real_escape_string($con, $_POST['trans_req'][$j]);
   
             $trnsinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_transport` (`payreq_id`, `splr_req_id`, `streqnum`, `trns_rsn`, `trans_req`,`po_num`) VALUES ('$last_payreq_id', '$last_splr_req_id', '$streqnum', '$trns_rsn', '$trans_req','$po_num')");
   
             $streqs[] = $streqnum;
   
             $stnmbr++;
           }
           // End of Transportaion Details Insertion
   
           $allrqs = array_merge($rnums, $streqs);
   
           $allsrn = implode('#', $allrqs);
           $allsps = implode('#', $sbprjs);
           $allbms = implode('#', $tbms);
   
           // Total Approval Stage
             $url = 'finance/payapproval_supplier.php';
             $menuid = getMenuById($con,$url);// provide menu id
             $approvalmatrix = mysqli_query($con, "SELECT * FROM `module_approval_matrix` WHERE  `menu_id` = '$menuid'");
             $approvaldetails = mysqli_fetch_object($approvalmatrix);
             $apprid = $approvaldetails->id;
             $approvalmatrixdetails = mysqli_query($con, "SELECT `id` FROM `module_approval_matrix_details` WHERE  `parent_id` = '".$apprid."'");
             $total_aprv_stage = mysqli_num_rows($approvalmatrixdetails);
   
           // Insert Into All Payment Request for Approval
           $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`, `total_aprv_stage`, `current_aprvl_stage`, `nxt_aprvl_stage`, `payreq_status`, `status`) VALUES ('$last_payreq_id', '$reqbyid', '1', '$allsrn', '$payreqdt', '$payreqfor', '$last_splr_req_id', '$splrnm', '$prnum', '$allsps', '$allbms', '$final_req_amt', '$apprid', 'Credit', '$total_aprv_stage', '0', '1', '0', '1')");
           
           //notification 
             $employeeid = getfirstapprover($con,$menuid);
             $last_id = $last_vndr_req_id;
             $notificationmsg = "Payment Request for Supplier having Request Amount : RS ".$final_req_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$employeeid,"finance/payapproval_supplier.php",'');
           //notification end
   
           $msg = "Payment Request for Supplier Added Successfully";
         }
       }
     //////////////////////////// End of Update of Supplier Details ////////////////////////////
   
     //////////////////////////// Start of Update of Vendor Details ////////////////////////////
       else if ($payreqfor == "Vendor") { // If Request For is 'Vendor'
         $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
         $crlimit = mysqli_real_escape_string($con, $_POST['crlimit']);
         $dtcrbal = mysqli_real_escape_string($con, $_POST['dtcrbal']);
         $prjnm = mysqli_real_escape_string($con, $_POST['prjnm']);
         $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);
         $jobodrval = mysqli_real_escape_string($con, $_POST['jobodrval']);
         $workval = mysqli_real_escape_string($con, $_POST['workval']);
         $invcval = mysqli_real_escape_string($con, $_POST['invcval']);
         $paidamt = mysqli_real_escape_string($con, $_POST['paidamt']);
         $amtpend = mysqli_real_escape_string($con, $_POST['amtpend']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
         $bankdetails_arr[] = array("acc_type"=>$acc_type,"acc_number"=>$acc_number,"bnk_name"=>$bnk_name,"bnk_ifsc"=>$bnk_ifsc,"bnk_brnc"=>$bnk_brnc);
         $bank_str = serialize($bankdetails_arr);
         $vndrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_vendor` (`payreq_id`, `vendornm`, `crlimit`, `dtcrbal`, `prjnm`, `jobodrnum`, `jobodrval`, `workval`, `invcval`, `paidamt`, `amtpend`, `reqmsg`, `status`,`beneficiary_details`) VALUES 
         ('$last_payreq_id', '$vendornm', '$crlimit', '$dtcrbal', '$prjnm', '$jobodrnum', '$jobodrval', '$workval', '$invcval', '$paidamt', '$amtpend', '$reqmsg', '1','$bank_str')");
         $last_vndr_req_id = mysqli_insert_id($con);
         if ($vndrinqr) {
           $vrnqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_vendor_subprj` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
           if (mysqli_num_rows($vrnqr) > 0) {
             $fthvrn = mysqli_fetch_object($vrnqr);
             $vrqnum = explode('V/PR', $fthvrn->vreqnum);
             $vnmbr = $vrqnum[1] + 1;
           }
           else {
             $vnmbr = 1;
           }
   
           $vreqnum = 'V/PR'.$vnmbr;
           $subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
           $bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
           $work_desc = mysqli_real_escape_string($con, $_POST['work_desc']);
           $subprj_val = mysqli_real_escape_string($con, $_POST['subprj_val']);
           $amt_paid = mysqli_real_escape_string($con, $_POST['amt_paid']);
           $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal']);
           $req_amt = mysqli_real_escape_string($con, $_POST['req_amt']);
           if(isset($_POST['rate_contract_qty'])){
             $rate_contract_qty = mysqli_real_escape_string($con, $_POST['rate_contract_qty']);//rate contract only
           }
           else{
             $rate_contract_qty = '0';
           }
           $spinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_vendor_subprj` (`payreqid`, `vndr_req_id`, `vreqnum`, `subprjid`, `bmsid`, `work_desc`, `subprj_val`, `amt_paid`, `remain_bal`, `req_amt`, `tds_cent`, `tds_val`, `payable_amt`,`rate_contract_qty`, `status`) VALUES ('$last_payreq_id', '$last_vndr_req_id', '$vreqnum', '$subprjid', '$bmsid', '$work_desc', '$subprj_val', '$amt_paid', '$remain_bal', '$req_amt', '', '', '','$rate_contract_qty', '1')");
   
           if ($spinqr){
             // Total Approval Stage
             $url = 'finance/payapproval_vendor.php';
             $menuid = getMenuById($con,$url);//provide menu id
             $approvalmatrix = mysqli_query($con, "SELECT * FROM `module_approval_matrix` WHERE  `menu_id` = '477'");
             $approvaldetails = mysqli_fetch_object($approvalmatrix);
             $apprid = $approvaldetails->id;
             $approvalmatrixdetails = mysqli_query($con, "SELECT `id` FROM `module_approval_matrix_details` WHERE  `parent_id` = '".$apprid."'");
             $total_aprv_stage = mysqli_num_rows($approvalmatrixdetails);
   
             // Insert Into All Payment Request for Approval
             $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`, `total_aprv_stage`, `current_aprvl_stage`, `nxt_aprvl_stage`, `payreq_status`, `status`) VALUES ('$last_payreq_id', '$reqbyid', '0', '$vreqnum', '$payreqdt', '$payreqfor', '$last_vndr_req_id', '$vendornm', '$jobodrnum', '$subprjid', '$bmsid', '$req_amt', '$amt_range_id', 'Credit', '$total_aprv_stage', '0', '1', '0', '1')");
            //notification
            $employeeid = getfirstapprover($con,$menuid);
            $last_id = $last_vndr_req_id;
            $notificationmsg = "Payment Request for Vendor having Request Amount : RS ".$req_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
            sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$employeeid,"finance/payapproval_vendor.php",'');
             $msg = "Payment Request for Vendor Added Successfully";
             //notification end
           }
         }
       }
     //////////////////////////// End of Update of Vendor Details ////////////////////////////
   
     //////////////////////////// Start of Update of Transporter Details ////////////////////////////
       else if ($payreqfor == "Transporter") { 
         $trnsprtnm = mysqli_real_escape_string($con, $_POST['trnsprtnm']);
         $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
         $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
         $bms_id = mysqli_real_escape_string($con, $_POST['bms_id']);
         $po_no = mysqli_real_escape_string($con, $_POST['po_no']);
         $plc_from = mysqli_real_escape_string($con, $_POST['plc_from']);
         $place_to = mysqli_real_escape_string($con, $_POST['place_to']);
         $distance = mysqli_real_escape_string($con, $_POST['distance']);
         $material = mysqli_real_escape_string($con, $_POST['material']);
         $mat_weight = mysqli_real_escape_string($con, $_POST['mat_weight']);
         $srvc_typ = mysqli_real_escape_string($con, $_POST['srvc_typ']);
         $lorry_model = mysqli_real_escape_string($con, $_POST['lorry_model']);
         $dala_type = mysqli_real_escape_string($con, $_POST['dala_type']);
         $carry_cap = mysqli_real_escape_string($con, $_POST['carry_cap']);
         $amount = mysqli_real_escape_string($con, $_POST['amount']);
         $rate_per_km = mysqli_real_escape_string($con, $_POST['rate_per_km']);
         $rate_per_kg = mysqli_real_escape_string($con, $_POST['rate_per_kg']);
         $adv_cent = mysqli_real_escape_string($con, $_POST['adv_cent']);
         $adv_amnt = mysqli_real_escape_string($con, $_POST['adv_amnt']);
         $final_amnt = mysqli_real_escape_string($con, $_POST['final_amnt']);
         $rqst_amnt = mysqli_real_escape_string($con, $_POST['rqst_amnt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
   
         $trnsupqr = mysqli_query($con, "UPDATE `fin_payment_request_transporter` SET `trnsprtnm`='$trnsprtnm', `prjid`='$prjid', `subprj_id`='$subprj_id', `bms_id`='$bms_id', `po_no`='$po_no', `plc_from`='$plc_from', `place_to`='$place_to', `distance`='$distance', `material`='$material', `mat_weight`='$mat_weight', `srvc_typ`='$srvc_typ', `lorry_model`='$lorry_model', `dala_type`='$dala_type', `carry_cap`='$carry_cap', `amount`='$amount', `rate_per_km`='$rate_per_km', `rate_per_kg`='$rate_per_kg', `adv_cent`='$adv_cent', `adv_amnt`='$adv_amnt', `final_amnt`='$final_amnt', `rqst_amnt`='$rqst_amnt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($trnsupqr) {
   
         // Total Approval Stage
           $cntstg_qr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `maxamt`>=$rqst_amnt LIMIT 1");
           $get_ttl_stg = mysqli_fetch_object($cntstg_qr);
           $amt_range = $get_ttl_stg->id;
           $ttl_aprv_stg = $get_ttl_stg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$rqst_amnt', `amt_range_id`='$amt_range', `total_aprv_stage`='$ttl_aprv_stg' WHERE `pay_request_id`='$id'");
           //notification 
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `minamt` < '".$rqst_amnt."' AND `maxamt` > '".$rqst_amnt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Transport having Request Amount : RS ".$rqst_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Transport",'','',$employeeid,"finance/payapproval_transporter.php",'');
           }
           //notification end
           $msg="Payment Request for Transporter Updated Successfully";
         }
       }
     //////////////////////////// End of Update of Transporter Details ////////////////////////////
   
     //////////////////////////// Start of Update of GST Details ////////////////////////////
       else if ($payreqfor == "GST") { 
         $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
         $statenm = mysqli_real_escape_string($con, $_POST['statenm']);
         $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
         $amnt = mysqli_real_escape_string($con, $_POST['amnt']);
         $fromdt = mysqli_real_escape_string($con, $_POST['fromdt']);
         $todt = mysqli_real_escape_string($con, $_POST['todt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
   
         $gstupqr = mysqli_query($con, "UPDATE `fin_payment_request_gst` SET `orgnstn`='$orgnstn', `statenm`='$statenm', `gstin`='$gstin', `amnt`='$amnt', `fromdt`='$fromdt', `todt`='$todt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($gstupqr) {
   
         // Total Approval Stage
           $stgcnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_gst` WHERE `maxamt`>=$amnt LIMIT 1");
           $ttl_stg = mysqli_fetch_object($stgcnt);
           $amntrng = $ttl_stg->id;
           $ttl_apprv_stg = $ttl_stg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$amnt', `amt_range_id`='$amntrng', `total_aprv_stage`='$ttl_apprv_stg' WHERE `pay_request_id`='$id'");
           //notification 
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_gst` WHERE `minamt` < '".$amnt."' AND `maxamt` > '".$amnt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_gst` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for GST having Request Amount : RS ".$amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$employeeid,"finance/payapproval_gst.php",'');
           }
           //notification  end
           $msg="Payment Request for GST Updated Successfully";
         }
       }
     //////////////////////////// End of Update of GST Details ////////////////////////////
   
     //////////////////////////// Start of Update of Withdraw ////////////////////////////
       else if ($payreqfor == "Withdraw") { 
         $drwrnm = mysqli_real_escape_string($con, $_POST['drwrnm']);
         $req_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
   
         $owupqr = mysqli_query($con, "UPDATE `fin_payment_request_withdraw` SET `drwrnm`='$drwrnm', `req_amnt`='$req_amnt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($owupqr) {
   
         // Total Approval Stage
           $stg_cnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `maxamt`>=$req_amnt LIMIT 1");
           $tstg = mysqli_fetch_object($stg_cnt);
           $amrng = $tstg->id;
           $taprvstg = $tstg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$req_amnt', `amt_range_id`='$amrng', `total_aprv_stage`='$taprvstg' WHERE `pay_request_id`='$id'");
           //notification 
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `minamt` < '".$req_amnt."' AND `maxamt` > '".$req_amnt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Withdraw having Request Amount : RS ".$req_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$employeeid,"finance/payapproval_withdraw.php",'');
           }
           //notification end
           $msg="Payment Request for Withdraw Updated Successfully";
         }
       }
     //////////////////////////// End of Update of Withdraw ////////////////////////////
   
     //////////////////////////// Start of Update of Collection ////////////////////////////
       else if ($payreqfor == "Collection") { 
         $dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
         $client_nm = mysqli_real_escape_string($con, $_POST['client_nm']);
         $crdtbal = mysqli_real_escape_string($con, $_POST['crdtbal']);
   
         if ($dbtr_typ == 11) {
           $rqst_amnt = mysqli_real_escape_string($con, $_POST['rqst_amnt']);
         }
   
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
   
         $clnupqr = mysqli_query($con, "UPDATE `fin_payment_request_collection` SET `dbtr_typ`='$dbtr_typ', `client_nm`='$client_nm', `crdtbal`='$crdtbal', `rqst_amnt`='$rqst_amnt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($clnupqr) {
         // Total Approval Stage
           $s_cnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `maxamt`>=$rqst_amnt LIMIT 1");
           $tlstg = mysqli_fetch_object($s_cnt);
           $am_rng = $tlstg->id;
           $tlaprvstg = $tlstg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$rqst_amnt', `amt_range_id`='$am_rng', `total_aprv_stage`='$tlaprvstg' WHERE `pay_request_id`='$id'");
           //notification 
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `minamt` < '".$rqst_amnt."' AND `maxamt` > '".$rqst_amnt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Collection having Request Amount : RS ".$rqst_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$employeeid,"finance/payapproval_collection.php",'');
           }
           //notification  end
           $msg="Payment Request for Collection Updated Successfully";
         }
       }
     //////////////////////////// End of Update of Collection ////////////////////////////
   
     //////////////////////////// Start of Update of Rent ////////////////////////////
       else if($payreqfor == "Rent"){
   
         $ttl_rate = mysqli_real_escape_string($con,$_POST['ttl_rate']);
   
         $up_rn = mysqli_query($con,"UPDATE `fin_payment_request_rent` SET `ttl_rate` = '$ttl_rate' WHERE `payreq_id` ='$id' ");
   
         $ft_rn = mysqli_query($con,"SELECT `id` FROM `fin_payment_request_rent` WHERE `payreq_id` ='$id' ");
         $rnt_ft_up = mysqli_fetch_object($ft_rn);
         $last_rnt_req_id = $rnt_ft_up->id;
         if($up_rn){
           $del_qry = mysqli_query($con,"DELETE FROM `fin_payment_request_rent_details` WHERE `payreq_id`='$id' ");
   
           if(isset($_POST['rnt_chk_bx'])){
             $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` ORDER BY `id` DESC LIMIT 1");
             if (mysqli_num_rows($rnt_c) > 0) {
               $rnt = mysqli_fetch_object($rnt_c);
               $rnt_nm = explode('R/PR', $rnt->rnt_rqst_num);
               $at_nm = $rnt_nm[1] + 1;
             }
             else {
               $at_nm = 1;
             }
   
             $chkbx = count($_POST['rnt_chk_bx']);
   
             for ($i=0; $i <$chkbx ; $i++) { 
               $rnt_rqst_num = 'R/PR'.$at_nm;
               $rnt_code = mysqli_real_escape_string($con,$_POST['rnt_code'][$i]);
               $rnt_pymnt_dt = mysqli_real_escape_string($con,$_POST['rnt_pymnt_dt'][$i]);
               $client = mysqli_real_escape_string($con,$_POST['client'][$i]);
               $p_id  = mysqli_real_escape_string($con,$_POST['p_id'][$i]);
               $sp_id = mysqli_real_escape_string($con,$_POST['sp_id'][$i]);
               $rate = mysqli_real_escape_string($con,$_POST['rate'][$i]);
   
               $dtls_entry = mysqli_query($con,"INSERT INTO `fin_payment_request_rent_details`(`payreq_id`, `last_rnt_req_id`,`rnt_rqst_num` ,`rnt_code`, `rnt_pymnt_dt`, `client`, `p_id`, `sp_id`, `rate`, `status`) VALUES ('$id', '$last_rnt_req_id', '$rnt_rqst_num','$rnt_code', '$rnt_pymnt_dt', '$client', '$p_id', '$sp_id', '$rate', '1')");
   
               $all_rqst[] = $rnt_rqst_num;
               $at_nm++;
             }
           }
           $rqst_all = implode('#', $all_rqst);
   
           // Total Approval Stage
           $cnt_stg_qr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `maxamt` >= $ttl_rate LIMIT 1");
           $totalstg = mysqli_fetch_object($cnt_stg_qr);
           $amtrng_id = $totalstg->id;
           $total_aprv_stg = $totalstg->total_stage;
   
           // Insert Into All Payment Request for Approval
           $saprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `pr_num`='$rqst_all',`payreq_amt`='$ttl_rate',`amt_range_id`='$amtrng_id',`total_aprv_stage`='$total_aprv_stg' WHERE `pay_request_id`='$id' ");
           //notification 
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `minamt` < '".$rate."' AND `maxamt` > '".$rate."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Rent having Request Amount : RS ".$rate." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$employeeid,"finance/payapproval_rent.php",'');
           }
           //notification end
           $msg="Payment Request for Rent Updated Successfully"; 
   
         }
       }
     //////////////////////////// End of Update of Rent ////////////////////////////////

   
     //////////////////////////// Start of Update of Others ////////////////////////////
       else if ($payreqfor == "Others") { 
         $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
         $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
         $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
         $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
         $reqst_amt = mysqli_real_escape_string($con, $_POST['reqst_amt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
         $othrupqr = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `othrhead`='$othrhead',`prjid`='$prjid',`subprj_id`='$subprj_id', `prtclr`='$prtclr', `reqst_amt`='$reqst_amt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($othrupqr) {
         // Total Approval Stage
           $sg_cnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_others` WHERE `maxamt`>=$reqst_amt LIMIT 1");
           $ttlsg = mysqli_fetch_object($sg_cnt);
           $amnt_rg = $ttlsg->id;
           $ttlaprvsg = $ttlsg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$reqst_amt', `amt_range_id`='$amnt_rg', `total_aprv_stage`='$ttlaprvsg' WHERE `pay_request_id`='$id'");
           //notification 
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_others` WHERE `minamt` < '".$reqst_amt."' AND `maxamt` > '".$reqst_amt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_others` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Others having Request Amount : RS ".$reqst_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$employeeid,"finance/payapproval_others.php",'');
           }
           //notification end
           $msg="Payment Request for Others Updated Successfully";
         }
       }
     //////////////////////////// End of Update of Others ////////////////////////////
     }
   }*/
   if(isset($_POST['uppaysbmt'])) // Update query
   {
     $id = $_GET['id'];
     $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
   
     $up = mysqli_query($con, "UPDATE `fin_payment_request` SET `payreqfor`='$payreqfor' WHERE `id`='$id'");
   
     if ($up) {
     //////////////////////////// Start of Update of Supplier Details ////////////////////////////
       if ($payreqfor == "Supplier") {
         $splrnm = mysqli_real_escape_string($con, $_POST['splrnm']);
         $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']);
         $po_num = mysqli_real_escape_string($con, $_POST['po_num']);
         $podt = mysqli_real_escape_string($con, $_POST['podt']);
         $poamt = mysqli_real_escape_string($con, $_POST['poamt']);
         $trnsprtamt = mysqli_real_escape_string($con, $_POST['trnsprtamt']);
         $inspcamt = mysqli_real_escape_string($con, $_POST['inspcamt']);
         $total_pramt = mysqli_real_escape_string($con, $_POST['total_pramt']);
         $ttl_reqamt = mysqli_real_escape_string($con, $_POST['ttl_reqamt']);
         $ttl_paid_amt = mysqli_real_escape_string($con, $_POST['ttl_paid_amt']);
         $ttl_balance = mysqli_real_escape_string($con, $_POST['ttl_balance']);
         $ttl_trns_amt = mysqli_real_escape_string($con, $_POST['ttl_trns_amt']);
         $final_req_amt = mysqli_real_escape_string($con, $_POST['final_req_amt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
         $splrupqr = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `splrnm`='$splrnm', `prjctnm`='$prjctnm', `po_num`='$po_num', `podt`='$podt', `poamt`='$poamt', `trnsprtamt`='$trnsprtamt', `inspcamt`='$inspcamt', `total_pramt`='$total_pramt', `ttl_reqamt`='$ttl_reqamt', `ttl_paid_amt`='$ttl_paid_amt', `ttl_balance`='$ttl_balance', `ttl_trns_amt`='$ttl_trns_amt', `final_req_amt`='$final_req_amt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($splrupqr) {
   
         // PR Details Update
           $cnt_pr = count($_POST['prnum']);
   
           for ($i=0; $i < $cnt_pr; $i++) { 
             $sreqnum = mysqli_real_escape_string($con, $_POST['sreqnum'][$i]);
             // $prnum = mysqli_real_escape_string($con, $_POST['prnum'][$i]);
             // $subprj = mysqli_real_escape_string($con, $_POST['subprj'][$i]);
             // $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm'][$i]);
             // $pramt = mysqli_real_escape_string($con, $_POST['pramt'][$i]);
             $reqamt = mysqli_real_escape_string($con, $_POST['reqamt'][$i]);
             $paid_amt = mysqli_real_escape_string($con, $_POST['paid_amt'][$i]);
             $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal'][$i]);
   
             $prupqr = mysqli_query($con, "UPDATE `fin_payment_request_supplier_pr` SET `reqamt`='$reqamt', `paid_amt`='$paid_amt', `remain_bal`='$remain_bal' WHERE `sreqnum`='$sreqnum' AND `payreq_id`='$id'");
   
             if ($prupqr) {
             // Transportation Details Update
               $cnt_tr = count($_POST['trns_rsn']);
   
               for ($x=0; $x < $cnt_tr; $x++) { 
                 $st_req = mysqli_real_escape_string($con, $_POST['st_req'][$x]);
                 $trns_rsn = mysqli_real_escape_string($con, $_POST['trns_rsn'][$x]);
                 $trans_req = mysqli_real_escape_string($con, $_POST['trans_req'][$x]);
   
                 $trnsupqr = mysqli_query($con, "UPDATE `fin_payment_request_supplier_transport` SET `trns_rsn`='$trns_rsn', `trans_req`='$trans_req' WHERE `streqnum`='$st_req' AND `payreqid`='$id'");
               }
             // End of Transportation Details Update
   
             // Total Approval Stage
               $cnt_stg_qr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `maxamt`>=$final_req_amt LIMIT 1");
               $totalstg = mysqli_fetch_object($cnt_stg_qr);
               $amtrng_id = $totalstg->id;
               $total_aprv_stg = $totalstg->total_stage;
   
             // Update In Payment Approval Table
               $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$final_req_amt', `amt_range_id`='$amtrng_id', `total_aprv_stage`='$total_aprv_stg' WHERE `pay_request_id`='$id'");
               
               /*notification */
                 $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `minamt` < '".$final_req_amt."' AND `maxamt` > '".$final_req_amt."'");
                 $se = mysqli_num_rows($maxamount);
                 if($se > 0){
                   $totalstg = mysqli_fetch_object($maxamount);
                   $amid = $totalstg->id;
                   $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
                   $emplid = array();
                   foreach ($splrsql as $key => $value) {
                     $emplid[] = $value['empnm'];
                   }
                   $employeeid = implode(",", $emplid);
                   $last_id = $last_splr_req_id;
                   $notificationmsg = "Payment Request for Supplier having Request Amount : RS ".$final_req_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
                   sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$employeeid,"finance/payapproval_supplier.php",'');
                 }
               /*notification */
   
               $msg = "Payment Request for Supplier Updated Successfully";
             }
           }
         }
       }
     //////////////////////////// End of Update of Supplier Details ////////////////////////////
   
     //////////////////////////// Start of Update of Vendor Details ////////////////////////////
       else if ($payreqfor == "Vendor") { 
         $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
         $crlimit = mysqli_real_escape_string($con, $_POST['crlimit']);
         $dtcrbal = mysqli_real_escape_string($con, $_POST['dt_cr_bal']);
         $prjnm = mysqli_real_escape_string($con, $_POST['prjnm']);
         $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);
         $jobodrval = mysqli_real_escape_string($con, $_POST['jobodrval']);
         $workval = mysqli_real_escape_string($con, $_POST['workval']);
         $invcval = mysqli_real_escape_string($con, $_POST['invcval']);
         $paidamt = mysqli_real_escape_string($con, $_POST['paidamt']);
         $amtpend = mysqli_real_escape_string($con, $_POST['amtpend']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        
         $vndrupqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor` SET `vendornm`='$vendornm', `crlimit`='$crlimit', `dtcrbal`='$dtcrbal', `prjnm`='$prjnm', `jobodrnum`='$jobodrnum', `jobodrval`='$jobodrval', `workval`='$workval', `invcval`='$invcval', `paidamt`='$paidamt', `amtpend`='$amtpend', `reqmsg`='$reqmsg' WHERE `payreq_id`= '$id'");
   
         if ($vndrupqr) {
           $getvid = mysqli_query($con, "SELECT `id` as vid FROM `fin_payment_request_vendor` WHERE `payreq_id`='$id'");
           $fthvid = mysqli_fetch_object($getvid);
           $vid = $fthvid->vid;
   
           $subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
           $bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
           $work_desc = mysqli_real_escape_string($con, $_POST['work_desc']);
           $subprj_val = mysqli_real_escape_string($con, $_POST['subprj_val']);
           $amt_paid = mysqli_real_escape_string($con, $_POST['amt_paid']);
           $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal']);
           $req_amt = mysqli_real_escape_string($con, $_POST['req_amt']);
           // $tds_cent = mysqli_real_escape_string($con, $_POST['tds_cent']);
           // $tds_val = mysqli_real_escape_string($con, $_POST['tds_val']);
           // $payable_amt = mysqli_real_escape_string($con, $_POST['payable_amt']);
   
           $spupqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `subprjid`='$subprjid', `bmsid`='$bmsid', `work_desc`='$work_desc', `subprj_val`='$subprj_val', `amt_paid`='$amt_paid', `remain_bal`='$remain_bal', `req_amt`='$req_amt' WHERE `id`='$vid'");
   
           if ($spupqr) {
   
           // Total Approval Stage
             $cntstgqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_vendor` WHERE `maxamt`>=$req_amt LIMIT 1");
             $gettotalstg = mysqli_fetch_object($cntstgqr);
             $amt_range_id = $gettotalstg->id;
             $total_aprv_stage = $gettotalstg->total_stage;
   
           // Update In Payment Approval Table
             $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$req_amt', `amt_range_id`='$amt_range_id', `total_aprv_stage`='$total_aprv_stage' WHERE `pay_request_id`='$id'");
             
             /*notification */
             $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_vendor` WHERE `minamt` < '".$req_amt."' AND `maxamt` > '".$req_amt."'");
             $se = mysqli_num_rows($maxamount);
             if($se > 0){
               $totalstg = mysqli_fetch_object($maxamount);
               $amid = $totalstg->id;
               $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
               $emplid = array();
               foreach ($splrsql as $key => $value) {
                 $emplid[] = $value['empnm'];
               }
               $employeeid = implode(",", $emplid);
               $last_id = $last_splr_req_id;
               $notificationmsg = "Payment Request for Vendor having Request Amount : RS ".$req_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
               sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$employeeid,"finance/payapproval_vendor.php",'');
             }
             /*notification */
   
             $msg = "Payment Request for Vendor Updated Successfully";
           }
         }
       }
     //////////////////////////// End of Update of Vendor Details ////////////////////////////
   
     //////////////////////////// Start of Update of Transporter Details ////////////////////////////
       else if ($payreqfor == "Transporter") { 
         $trnsprtnm = mysqli_real_escape_string($con, $_POST['trnsprtnm']);
         $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
         $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
         $bms_id = mysqli_real_escape_string($con, $_POST['bms_id']);
         $po_no = mysqli_real_escape_string($con, $_POST['po_no']);
         $plc_from = mysqli_real_escape_string($con, $_POST['plc_from']);
         $place_to = mysqli_real_escape_string($con, $_POST['place_to']);
         $distance = mysqli_real_escape_string($con, $_POST['distance']);
         $material = mysqli_real_escape_string($con, $_POST['material']);
         $mat_weight = mysqli_real_escape_string($con, $_POST['mat_weight']);
         $srvc_typ = mysqli_real_escape_string($con, $_POST['srvc_typ']);
         $lorry_model = mysqli_real_escape_string($con, $_POST['lorry_model']);
         $dala_type = mysqli_real_escape_string($con, $_POST['dala_type']);
         $carry_cap = mysqli_real_escape_string($con, $_POST['carry_cap']);
         $amount = mysqli_real_escape_string($con, $_POST['amount']);
         $rate_per_km = mysqli_real_escape_string($con, $_POST['rate_per_km']);
         $rate_per_kg = mysqli_real_escape_string($con, $_POST['rate_per_kg']);
         $adv_cent = mysqli_real_escape_string($con, $_POST['adv_cent']);
         $adv_amnt = mysqli_real_escape_string($con, $_POST['adv_amnt']);
         $final_amnt = mysqli_real_escape_string($con, $_POST['final_amnt']);
         $rqst_amnt = mysqli_real_escape_string($con, $_POST['rqst_amnt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
   
         $trnsupqr = mysqli_query($con, "UPDATE `fin_payment_request_transporter` SET `trnsprtnm`='$trnsprtnm', `prjid`='$prjid', `subprj_id`='$subprj_id', `bms_id`='$bms_id', `po_no`='$po_no', `plc_from`='$plc_from', `place_to`='$place_to', `distance`='$distance', `material`='$material', `mat_weight`='$mat_weight', `srvc_typ`='$srvc_typ', `lorry_model`='$lorry_model', `dala_type`='$dala_type', `carry_cap`='$carry_cap', `amount`='$amount', `rate_per_km`='$rate_per_km', `rate_per_kg`='$rate_per_kg', `adv_cent`='$adv_cent', `adv_amnt`='$adv_amnt', `final_amnt`='$final_amnt', `rqst_amnt`='$rqst_amnt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($trnsupqr) {
   
         // Total Approval Stage
           $cntstg_qr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `maxamt`>=$rqst_amnt LIMIT 1");
           $get_ttl_stg = mysqli_fetch_object($cntstg_qr);
           $amt_range = $get_ttl_stg->id;
           $ttl_aprv_stg = $get_ttl_stg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$rqst_amnt', `amt_range_id`='$amt_range', `total_aprv_stage`='$ttl_aprv_stg' WHERE `pay_request_id`='$id'");
           /*notification */
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `minamt` < '".$rqst_amnt."' AND `maxamt` > '".$rqst_amnt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Transport having Request Amount : RS ".$rqst_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Transport",'','',$employeeid,"finance/payapproval_transporter.php",'');
           }
           /*notification */
           $msg="Payment Request for Transporter Updated Successfully";
         }
       }
     //////////////////////////// End of Update of Transporter Details ////////////////////////////
   
     //////////////////////////// Start of Update of GST Details ////////////////////////////
       else if ($payreqfor == "GST") { 
         $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
         $statenm = mysqli_real_escape_string($con, $_POST['statenm']);
         $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
         $amnt = mysqli_real_escape_string($con, $_POST['amnt']);
         $fromdt = mysqli_real_escape_string($con, $_POST['fromdt']);
         $todt = mysqli_real_escape_string($con, $_POST['todt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
   
         $gstupqr = mysqli_query($con, "UPDATE `fin_payment_request_gst` SET `orgnstn`='$orgnstn', `statenm`='$statenm', `gstin`='$gstin', `amnt`='$amnt', `fromdt`='$fromdt', `todt`='$todt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($gstupqr) {
   
         // Total Approval Stage
           $stgcnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_gst` WHERE `maxamt`>=$amnt LIMIT 1");
           $ttl_stg = mysqli_fetch_object($stgcnt);
           $amntrng = $ttl_stg->id;
           $ttl_apprv_stg = $ttl_stg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$amnt', `amt_range_id`='$amntrng', `total_aprv_stage`='$ttl_apprv_stg' WHERE `pay_request_id`='$id'");
           /*notification */
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_gst` WHERE `minamt` < '".$amnt."' AND `maxamt` > '".$amnt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_gst` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for GST having Request Amount : RS ".$amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$employeeid,"finance/payapproval_gst.php",'');
           }
           /*notification */
           $msg="Payment Request for GST Updated Successfully";
         }
       }
     //////////////////////////// End of Update of GST Details ////////////////////////////
   
     //////////////////////////// Start of Update of Withdraw ////////////////////////////
       else if ($payreqfor == "Withdraw") { 
         $drwrnm = mysqli_real_escape_string($con, $_POST['drwrnm']);
         $req_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
   
         $owupqr = mysqli_query($con, "UPDATE `fin_payment_request_withdraw` SET `drwrnm`='$drwrnm', `req_amnt`='$req_amnt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($owupqr) {
   
         // Total Approval Stage
           $stg_cnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `maxamt`>=$req_amnt LIMIT 1");
           $tstg = mysqli_fetch_object($stg_cnt);
           $amrng = $tstg->id;
           $taprvstg = $tstg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$req_amnt', `amt_range_id`='$amrng', `total_aprv_stage`='$taprvstg' WHERE `pay_request_id`='$id'");
           /*notification */
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `minamt` < '".$req_amnt."' AND `maxamt` > '".$req_amnt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Withdraw having Request Amount : RS ".$req_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$employeeid,"finance/payapproval_withdraw.php",'');
           }
           /*notification */
           $msg="Payment Request for Withdraw Updated Successfully";
         }
       }
     //////////////////////////// End of Update of Withdraw ////////////////////////////
   
     //////////////////////////// Start of Update of Collection ////////////////////////////
       else if ($payreqfor == "Collection") { 
         $dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
         $client_nm = mysqli_real_escape_string($con, $_POST['client_nm']);
         $crdtbal = mysqli_real_escape_string($con, $_POST['crdtbal']);
   
         if ($dbtr_typ == 11) {
           $rqst_amnt = mysqli_real_escape_string($con, $_POST['rqst_amnt']);
         }
   
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
   
         $clnupqr = mysqli_query($con, "UPDATE `fin_payment_request_collection` SET `dbtr_typ`='$dbtr_typ', `client_nm`='$client_nm', `crdtbal`='$crdtbal', `rqst_amnt`='$rqst_amnt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($clnupqr) {
         // Total Approval Stage
           $s_cnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `maxamt`>=$rqst_amnt LIMIT 1");
           $tlstg = mysqli_fetch_object($s_cnt);
           $am_rng = $tlstg->id;
           $tlaprvstg = $tlstg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$rqst_amnt', `amt_range_id`='$am_rng', `total_aprv_stage`='$tlaprvstg' WHERE `pay_request_id`='$id'");
           /*notification */
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `minamt` < '".$rqst_amnt."' AND `maxamt` > '".$rqst_amnt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Collection having Request Amount : RS ".$rqst_amnt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$employeeid,"finance/payapproval_collection.php",'');
           }
           /*notification */
           $msg="Payment Request for Collection Updated Successfully";
         }
       }
     //////////////////////////// End of Update of Collection ////////////////////////////
   
     //////////////////////////// Start of Update of Rent ////////////////////////////
       else if($payreqfor == "Rent"){
   
         $ttl_rate = mysqli_real_escape_string($con,$_POST['ttl_rate']);
   
         $up_rn = mysqli_query($con,"UPDATE `fin_payment_request_rent` SET `ttl_rate` = '$ttl_rate' WHERE `payreq_id` ='$id' ");
   
         $ft_rn = mysqli_query($con,"SELECT `id` FROM `fin_payment_request_rent` WHERE `payreq_id` ='$id' ");
         $rnt_ft_up = mysqli_fetch_object($ft_rn);
         $last_rnt_req_id = $rnt_ft_up->id;
         if($up_rn){
           $del_qry = mysqli_query($con,"DELETE FROM `fin_payment_request_rent_details` WHERE `payreq_id`='$id' ");
   
           if(isset($_POST['rnt_chk_bx'])){
             $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` ORDER BY `id` DESC LIMIT 1");
             if (mysqli_num_rows($rnt_c) > 0) {
               $rnt = mysqli_fetch_object($rnt_c);
               $rnt_nm = explode('R/PR', $rnt->rnt_rqst_num);
               $at_nm = $rnt_nm[1] + 1;
             }
             else {
               $at_nm = 1;
             }
   
             $chkbx = count($_POST['rnt_chk_bx']);
   
             for ($i=0; $i <$chkbx ; $i++) { 
               $rnt_rqst_num = 'R/PR'.$at_nm;
               $rnt_code = mysqli_real_escape_string($con,$_POST['rnt_code'][$i]);
               $rnt_pymnt_dt = mysqli_real_escape_string($con,$_POST['rnt_pymnt_dt'][$i]);
               $client = mysqli_real_escape_string($con,$_POST['client'][$i]);
               $p_id  = mysqli_real_escape_string($con,$_POST['p_id'][$i]);
               $sp_id = mysqli_real_escape_string($con,$_POST['sp_id'][$i]);
               $rate = mysqli_real_escape_string($con,$_POST['rate'][$i]);
   
               $dtls_entry = mysqli_query($con,"INSERT INTO `fin_payment_request_rent_details`(`payreq_id`, `last_rnt_req_id`,`rnt_rqst_num` ,`rnt_code`, `rnt_pymnt_dt`, `client`, `p_id`, `sp_id`, `rate`, `status`) VALUES ('$id', '$last_rnt_req_id', '$rnt_rqst_num','$rnt_code', '$rnt_pymnt_dt', '$client', '$p_id', '$sp_id', '$rate', '1')");
   
               $all_rqst[] = $rnt_rqst_num;
               $at_nm++;
             }
           }
           $rqst_all = implode('#', $all_rqst);
   
           // Total Approval Stage
           $cnt_stg_qr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `maxamt` >= $ttl_rate LIMIT 1");
           $totalstg = mysqli_fetch_object($cnt_stg_qr);
           $amtrng_id = $totalstg->id;
           $total_aprv_stg = $totalstg->total_stage;
   
           // Insert Into All Payment Request for Approval
           $saprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `pr_num`='$rqst_all',`payreq_amt`='$ttl_rate',`amt_range_id`='$amtrng_id',`total_aprv_stage`='$total_aprv_stg' WHERE `pay_request_id`='$id' ");
           /*notification */
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `minamt` < '".$rate."' AND `maxamt` > '".$rate."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Rent having Request Amount : RS ".$rate." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$employeeid,"finance/payapproval_rent.php",'');
           }
           /*notification */
           $msg="Payment Request for Rent Updated Successfully"; 
   
         }
       }
     //////////////////////////// End of Update of Rent ////////////////////////////////

   
     //////////////////////////// Start of Update of Others ////////////////////////////
       else if ($payreqfor == "Others") { 
         $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
         $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
         $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
         $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
         $reqst_amt = mysqli_real_escape_string($con, $_POST['reqst_amt']);
         $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
         $othrupqr = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `othrhead`='$othrhead',`prjid`='$prjid',`subprj_id`='$subprj_id', `prtclr`='$prtclr', `reqst_amt`='$reqst_amt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
   
         if ($othrupqr) {
         // Total Approval Stage
           $sg_cnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_others` WHERE `maxamt`>=$reqst_amt LIMIT 1");
           $ttlsg = mysqli_fetch_object($sg_cnt);
           $amnt_rg = $ttlsg->id;
           $ttlaprvsg = $ttlsg->total_stage;
   
         // Update In Payment Approval Table
           $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$reqst_amt', `amt_range_id`='$amnt_rg', `total_aprv_stage`='$ttlaprvsg' WHERE `pay_request_id`='$id'");
           /*notification */
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_others` WHERE `minamt` < '".$reqst_amt."' AND `maxamt` > '".$reqst_amt."'");
           $se = mysqli_num_rows($maxamount);
           if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_others` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
             $emplid = array();
             foreach ($splrsql as $key => $value) {
               $emplid[] = $value['empnm'];
             }
             $employeeid = implode(",", $emplid);
             $last_id = $last_splr_req_id;
             $notificationmsg = "Payment Request for Others having Request Amount : RS ".$reqst_amt." Raised By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$employeeid,"finance/payapproval_others.php",'');
           }
           /*notification */
           $msg="Payment Request for Others Updated Successfully";
         }
       }
     //////////////////////////// End of Update of Others ////////////////////////////
     }
   }
   ?>
<?php
   if(isset($_GET['id'])) // Fetch query w.r.t `id`
   {
     $id = $_GET['id'];
     $fetch = mysqli_query($con,"SELECT * FROM `fin_payment_request` WHERE `id`='$id'");
     $row = mysqli_fetch_object($fetch);
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Update Payment Request"; } else { echo "Add Payment Request";} ?> : Suryam Group</title>
   

      <!-- Bootstrap Core CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         // Form Validation
         $(document).ready(function(){
           $("#paysbmt").click(function(){
             var payreqfor = $("#payreqfor").val();
             var paytype = $("#paytype").val();
             var rqst_amt = $("#rqst_amt").val();
             if(payreqfor =='') {
               $("#payreqformsg").html("! Please Select The Payment Request For");
               $("#errorpayreqfor").show().delay(6000).fadeOut();
               $('#payreqfor').css("border","1px solid #ec1313");
               $('#payreqfor').focus();
               return false;
             }
             /*else if(paytype =='') {
               $('#payreqfor').css("border","1px solid #D3D3D3");
         
               $('#paytype').css("border","2px solid #ec1313");
               alert("Select Payment Type");
               $('#paytype').focus();
               return false;
             }else if (rqst_amt == '') {
               $('#payreqfor, #paytype').css("border","1px solid #D3D3D3");
               $('#rqst_amt').css("border","2px solid #ec1313");
               alert("Provide The Total Amount You Want To Request");
               $('#rqst_amt').focus();
               return false;
             }*/
             else {
              return true;
             }
           });
         });
      </script>
      <!-- Form fetching according to the dropdown selection -->
      <script>
        function showPayReqForms(){
            var trnsctyp = $("#payreqfor").val();
            if((trnsctyp == "Vendor") || (trnsctyp == 'Supplier')){
               
                if (trnsctyp != "") {
                    $.ajax({
                    url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/payreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                    data:{prid:<?php echo $_GET['id']; ?>,type:trnsctyp},
                    type:'GET',
                    <?php }else{ ?>
                      data:{type:trnsctyp},
                      <?php } ?>
                        success:function(response) {
                          var resp = $.trim(response);
                          $("#showForm").html(resp);
                        }
                    });
                }
            }else{
               if (trnsctyp == "Transporter") {
                    $.ajax({
                    url:"trnsprt_payreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                    data:{prid:<?php echo $_GET['id']; ?>},
                    type:'GET',
                    <?php } ?>
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#showForm").html(resp);
                    }
                    });
                }else if (trnsctyp == "GST") {
                    $.ajax({
                    url:"gst_payreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                    data:{prid:<?php echo $_GET['id']; ?>},
                    type:'GET',
                    <?php } ?>
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#showForm").html(resp);
                    }
                    });
                }else if (trnsctyp == "Withdraw") {
                    $.ajax({
                    url:"withdraw_payreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                    data:{prid:<?php echo $_GET['id']; ?>},
                    type:'GET',
                    <?php } ?>
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#showForm").html(resp);
                    }
                    });
                }else if (trnsctyp == "Collection") {
                    $.ajax({
                    url:"collection_payreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                    data:{prid:<?php echo $_GET['id']; ?>},
                    type:'GET',
                    <?php } ?>
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#showForm").html(resp);
                    }
                    });
                }else if (trnsctyp == "Rent") {
                    $.ajax({
                    url:"rent_payreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                    data:{prid:<?php echo $_GET['id']; ?>},
                    type:'GET',
                    <?php } ?>
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#showForm").html(resp);
                    }
                    });
                }else if (trnsctyp == "Others") {
                    $.ajax({
                    url:"others_payreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                    data:{prid:<?php echo $_GET['id']; ?>},
                    type:'GET',
                    <?php } ?>
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#showForm").html(resp);
                    }
                    });
                }else if(trnsctyp =="optrpy" || trnsctyp =="Operator"){
                  var trnsctyp = "Operator";
                  var rid;
                  if( $("#hidrid").val() !=""){
                     rid = $("#hidrid").val();
                  }else{
                     rid = "N";
                  }
                  $.ajax({
                     url:"optr_payreq.php",
                     type:'GET',
                     data:{prid:trnsctyp,id:rid},
                     success:function(response){
                      var resp = $.trim(response);
                      $("#showForm").html(resp);
                     }
                  });
                }else if (trnsctyp == "charity") {
                    $.ajax({
                    url:"payment_assign/charity_payreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                    data:{prid:<?php echo $_GET['id']; ?>},
                    type:'GET',
                    <?php } ?>
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#showForm").html(resp);
                    }
                    });
                }else {
                    $("#showForm").html('');
                }
            }    
        }
         
         $(document).ready(function(){
          $("#payreqfor").change(function (){
            showPayReqForms();
          });
         });
           
      </script>
      <?php if (isset($_GET['id'])) { ?>
      <script type="text/javascript">
         $(document).ready(function(){
          showPayReqForms();
            });
      </script>
      <?php } ?>
      <!-- End of form fetching according to the dropdown selection -->
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
          <section class="top-sec">
              <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="page-header alert-success p-3 mb-2 text-center fw-bolder text-uppercase" style="color: #900c09;"><?php if(isset($_GET['id'])) { echo "Update Payment Request"; } else { echo "Add Payment Request"; } ?></h3>
                 </div>
                 <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="text-right">
                    <button onClick="<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>" class="btn btn-warning fw-bolder">Back</button>
                  </div>
                 </div>
              </div>


              <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                     <form name="form" method="post" class="forms-sample">
                        <fieldset>
                           <legend>
                              <h5 class="fw-bolder text-danger">Details:</h5>
                              <?php if (!isset($_GET['id'])) { ?>
                                <span style="font-size: 11px; font-weight: bolder; color: #8e7038;">*Payment Request Number Will Be Generated Automatically</span>
                              <?php } ?>
                           </legend>
                           <div class="row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="payreqdt">Request Date</label>
                                    <input type="text" name="payreqdt" id="payreqdt" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row->payreqdt; } else { echo date('Y-m-d'); } ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="reqby">Request By</label>
                                    <?php 
                                       if (isset($_GET['id'])) {
                                         $empid = $row->reqbyid;
                                         $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
                                         $fthempnm = mysqli_fetch_object($empqr);
                                       }
                                       ?>
                                    <input type="text" class="form-control" name="reqby" id="reqby" value="<?php if(isset($_GET['id'])) { echo $fthempnm->fullname; } else { echo $_SESSION['ERP_SESS_FULLNAME']; } ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="empcode">Employee Code</label>
                                    <?php
                                       $eqr = mysqli_query($con, "SELECT `emp_cre_id` FROM `hr_assign_department` WHERE `empname_id`='$_SESSION[ERP_SESS_ID]'");
                                       if (mysqli_num_rows($eqr) > 0) {
                                         $fthecd = mysqli_fetch_object($eqr);
                                         $ecd = $fthecd->emp_cre_id;
                                       }
                                       else {
                                         $ecd = 'NA';
                                       }
                                       ?>
                                    <input type="text" class="form-control" name="empcode" id="empcode" value="<?php if(isset($_GET['id'])) { echo $row->empcode; } else { echo $ecd; } ?>" readonly>
                                 </div>
                              </div>
                              <!-- <div class="col-lg-3 col-md-6">
                                 <div class="form-group">
                                   <label for="orgnsn_name">Payment Request Under Organisation</label>
                                   <select class="form-control" name="orgnsn_name" id="orgnsn_name">
                                     <option value="">--- Select Organisation ---</option>
                                   <?php 
                                    // $orqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                                    // while ($getorg = mysqli_fetch_object($orqr)) {
                                    //   echo "<option value='".$getorg->id."'>".$getorg->organisation."</option>";
                                    // }
                                    ?>
                                   </select>
                                 </div>
                                 </div> -->
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="payreqfor">Payment Request For</label>
                                    <select class="form-control" name="payreqfor" id="payreqfor">
                                       <?php 
                                          if (isset($_GET['id'])) {
                                            echo "<option value='$row->payreqfor'>".$row->payreqfor."</option>";
                                          } else {
                                          ?>
                                       <option value="">--- Select Payment Request For ---</option>
                                       <?php 
                                          $supID = array("278","87","520","572","74");
                                          $venID = array("278","90","139","615","87","315","520","572","74","564");
                                          $transportID = array("278","87","520","572","74");
                                          $gstID = array("23","87","520","572","74");
                                          $withdrawID = array("43","87","520","572","74");
                                          $collectionID = array("72","87","520","572","74");
                                          $rentID = array("72","87","520","572","74");
                                          $otherID = array("90","53","52","404","26","72","87","520","74");
                                          $op = array("89","87","520","572","74","544");
                                          $chID = array("520","577","74","87");
                                          if (in_array($_SESSION['ERP_SESS_ID'], $supID)) { ?>
                                       <option value="Supplier">Supplier</option>
                                       <?php }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $venID)){ ?>
                                       <option value="Vendor">Vendor</option>
                                       <?php }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $transportID)){?>
                                       <option value="Transporter">Transporter</option>
                                       <?php }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $gstID)){?>
                                       <option value="GST">GST</option>
                                       <?php }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $withdrawID)){?>
                                       <option value="Withdraw">Withdraw</option>
                                       <?php }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $collectionID)){?>
                                       <option value="Collection">Collection</option>
                                       <?php }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $rentID)){?>
                                       <option value="Rent">Rent</option>
                                       <?php }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $otherID)){?>
                                       <option value="Others">Others</option>
                                       <?php }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $op)){?>
                                       <option value="optrpy">Operator</option>
                                       <?php }
                                       if(in_array($_SESSION['ERP_SESS_ID'], $chID)){?>
                                        <option value="charity">Charity</option>
                                        <?php }?>
                                       <?php } ?>
                                    </select>
                                 </div>
                                 <div class="col-md-12" id="errorpayreqfor" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="payreqformsg"></strong>
                                 </div>
                              </div>
                              <!-- <div class="col-lg-3 col-md-6">
                                 <div class="form-group">
                                   <label for="paytype">Payment Type</label>
                                   <select class="form-control" name="paytype" id="paytype">
                                     <option value="">--- Select --</option>
                                     <option value="Money In">Money In</option>
                                     <option value="Money Out">Money Out</option>
                                   </select>
                                 </div>
                                 </div> -->
                              <!-- <div class="col-lg-3 col-md-6">
                                 <div class="form-group">
                                   <label for="rqst_amt">Request Amount</label>
                                   <div class="input-group">
                                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                     <input type="text" class="form-control" name="rqst_amt" id="rqst_amt" placeholder="9999.99" autocomplete="off">
                                   </div>
                                 </div>
                                 </div> -->
                              <input type="hidden" id="hidrid" value="<?php if(isset($_GET['id'])){echo $_GET['id'];}?>" readonly />
                           </div>
                           <div id="showForm"></div>
                           <div class="row">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppaysbmt"; } else { echo "paysbmt"; } ?>" id="paysbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;display:none">
                                 </div>
                              </div>
                           </div>
                        </fieldset>
                     </form>
                     <!-- //Body Ends Here -->
                 </div>
              </div>
          </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
    
      <!-- Metis Menu Plugin JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script> 
      <script type="text/javascript">
         //this code handles the F5/Ctrl+F5/Ctrl+R
         var ctrlKeyDown = false;
         
         $(document).ready(function(){    
         $(document).on("keydown", keydown);
         $(document).on("keyup", keyup);
         });
         
         function keydown(e) { 
         if ((e.which || e.keyCode) == 116 || ((e.which || e.keyCode) == 82 && ctrlKeyDown)) {
           // Pressing F5 or Ctrl+R
           e.preventDefault();
         } else if ((e.which || e.keyCode) == 17) {
           // Pressing  only Ctrl
           ctrlKeyDown = true;
         }
         };
         
         function keyup(e){
         // Key up Ctrl
         if ((e.which || e.keyCode) == 17) 
           ctrlKeyDown = false;
         };
      </script>
   </body>
</html>
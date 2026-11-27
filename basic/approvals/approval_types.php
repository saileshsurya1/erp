<?php include("../config.php"); ?>
<?php include_once('conditionsformatrix.php');
require_once('../approvalmatrixfunction.php');
 ?>
<?php include_once('functions.php');
// error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1'); ?>

<?php 
  if (isset($_POST['aprvtyps'])) {
    $aprvtyp = mysqli_real_escape_string($con, $_POST['aprvtyps']);
    $module = mysqli_real_escape_string($con, $_POST['module']);
?>
  <div class="tab-pane" id="<?php echo $aprvtyp; ?>">
    <ul class="nav nav-pills">
      <!-- Finance Section -->
      <?php if($aprvtyp == "vendinvprss") { ?>
          <li class="payreqforms" data-id=""><a href="#vendinvprsspend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('vendinvprsspend')"><span>Pending <span class="badge"><?php if(totalVendInvPend($con,$sessionid)>0)echo totalVendInvPend($con,$sessionid); ?></span></span></a></li>
          <li class="payreqforms" data-id=""><a href="#vendinvprssrechk" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('vendinvprssrechk')"><span>Recheck Request <span class="badge"><?php if(totalVendInvRechkReq($con,$sessionid)>0)echo totalVendInvRechkReq($con,$sessionid); ?></span></span></a></li>
    <?php } if($aprvtyp == "pfrreport") { ?> 
        <li class="payreqforms" data-id=""><a href="#pfrreportpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pfrreportpend')"><span>Pending <span class="badge"><?php if(pfr_Tot_Count($con,$sessionid)>0)echo pfr_Tot_Count($con,$sessionid); ?></span></span></a></li>
      <?php } if($aprvtyp == "TransportInv") { ?>
        <li class="payreqforms" data-id=""><a href="#TransportInv" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('TransportInv')"><span> Pending Invoices <span class="badge"><?php if(TransportInvCount($con,$sessionid)>0)echo TransportInvCount($con,$sessionid); ?></span></span></a></li>
      <?php } if($aprvtyp == "AdjustmentInv") { ?>
        <li class="payreqforms" data-id=""><a href="https://dev-test-erp.co.in/basic/finance/AdjustmentAll/adjustmentApvList.php" target="_blank" class="btn-vertical"><span> testing Pending Invoices <span class="badge" id="adjustmentr"><?php if(AdjustmentInvCount($con,$sessionid)>0)echo AdjustmentInvCount($con,$sessionid); ?></span></span></a></li>
  <?php } if($aprvtyp == "revmaping") { ?>
        <li class="payreqforms" data-id=""><a href="https://dev-test-erp.co.in/basic/finance/reverseMaping/reverse_mapFormApvlList.php" target="_blank" class="btn-vertical"><span> Mapped Pendings <span class="badge" id="revmapid"><?php if(revMapping($con,$sessionid)>0)echo revMapping($con,$sessionid); ?></span></span></a></li>
        <li class="payreqforms" data-id=""><a href="https://dev-test-erp.co.in/basic/finance/reverseMaping/reverse_mapNotRqFormApvlList.php" target="_blank" class="btn-vertical"><span> Not Required mapping Pendings <span class="badge" id="revmapid"><?php if(NotReqrevMapping($con,$sessionid)>0)echo NotReqrevMapping($con,$sessionid); ?></span></span></a></li>
      <?php } if($aprvtyp == "supinvreport") { ?>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/supplierAll/mngsplrinvproc.php?tab_type=pending" class="btn-vertical" target="_blank" ><span>Pending <span class="badge"><?php if(supinvtotalpending($con,$sessionid)>0)echo supinvtotalpending($con,$sessionid); ?></span></span></a></li>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/supplierAll/Short_supply_supplier_apvlist.php" class="btn-vertical" target="_blank"><span> Short Supply Supplier Invoice <span class="badge"><?php if(shsupSplrInvPending($con,$sessionid)>0)echo shsupSplrInvPending($con,$sessionid); ?></span></span></a></li>
      <?php }?> 
      <?php if($aprvtyp == "crlimitreport") { ?> 
        <li class="payreqforms" data-id=""><a href="#jobcrlimitreport" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('jobcrlimitreport')"><span>JO Credit Limit <span class="badge"><?php if(jobcrlimitpendcount($con,$sessionid)>0)echo jobcrlimitpendcount($con,$sessionid); ?></span></span></a></li>
       <!--project Crlimit added sreedhar  -->
        <li class="payreqforms" data-id=""><a href="#projectCrLimit" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('projectCrLimit')"><span>Project Credit Limit <span class="badge"><?php if(projCrLimPending($con,$sessionid)>0)echo projCrLimPending($con,$sessionid); ?></span></span></a></li>
        <!--Transport Credit Limit-->
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending" class="btn-vertical" target="_blank" ><span>Transport Credit Limit <span class="badge"><?php if(trnsportCrLimtPendCount($con,$sessionid)>0)echo trnsportCrLimtPendCount($con,$sessionid); ?></span></span></a></li>
        <!----Supplier Credit Limit puja---->
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Supplier_CreditLimit/Supplier_Cr_Limit/suplr_overall_apvrlist.php" class="btn-vertical" target="_blank" ><span>Supplier Credit Limit <span class="badge"><?php if(suplrCrLimtPendCunt($con,$sessionid)>0)echo suplrCrLimtPendCunt($con,$sessionid); ?></span></span></a></li>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/CreditLimit/EmployeeCrL/employeecrapproval.php" class="btn-vertical" target="_blank" ><span>Employee Credit Limit <span class="badge"><?php if(emplyCrLimtPendCunt($con,$sessionid)>0)echo emplyCrLimtPendCunt($con,$sessionid); ?></span></span></a></li>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/CreditLimit/EmployeeCrL/employeecrapproval_overall.php" class="btn-vertical" target="_blank"><span>Employee Credit Limit Overall<span class="badge"><?php if (emplyCrLimtOverallPendCunt($con, $sessionid) > 0) echo emplyCrLimtOverallPendCunt($con, $sessionid); ?></span></span></a></li>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/CreditLimit/VendorCrl/vw_approval_credit_limit_req_overall.php" class="btn-vertical" target="_blank"><span>Vendor Credit Limit Overall<span class="badge"><?php if (vndrCrLimtOverallPendCunt($con, $sessionid) > 0) echo vndrCrLimtOverallPendCunt($con, $sessionid); ?></span></span></a></li>
      <?php }?>
      <?php if($aprvtyp == "DirectDebitPay") { ?> 
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/DirectPayment/directPaylistApv.php" class="btn-vertical" target="_blank" ><span>Pendings <span class="badge"><?php if(directDebitPayCount($con,$sessionid)>0)echo directDebitPayCount($con,$sessionid); ?></span></span></a></li>
      <?php }?>
     <?php
     if($aprvtyp == "finpay") { ?>
       <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Supplier_payRequest.php" class="btn btn-outline" target="_blank"><span>Supplier <span class="badge"><?php if(splrPayReq($con,$sessionid)>0){ echo splrPayReq($con,$sessionid);} ?></span></span></a></li>
       <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Vendor_payRequest.php" class="btn btn-outline" target="_blank"><span>Vendor <span class="badge"><?php if(vndrPayReq($con,$sessionid)>0){ echo vndrPayReq($con,$sessionid); } ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php" class="btn btn-outline" target="_blank"><span>Transporter <span class="badge"><?php if(trnsPayReq($con,$sessionid)>0){ echo trnsPayReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php" class="btn btn-outline" target="_blank"><span>GST <span class="badge"><?php if(gstPayReq($con,$sessionid)>0){ echo gstPayReq($con,$sessionid); } ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php" class="btn btn-outline" target="_blank"><span>Cash Withdraw <span class="badge"><?php if(wdPayReq($con,$sessionid)>0){ echo wdPayReq($con,$sessionid); } ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php" class="btn btn-outline" target="_blank"><span>Collection <span class="badge"><?php if(cltnPayReq($con,$sessionid)>0){ echo cltnPayReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php" class="btn btn-outline" target="_blank"><span>Rent <span class="badge"><?php if(rentPayReq($con,$sessionid)>0){ echo rentPayReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php" class="btn btn-outline" target="_blank"><span>Advance Rent <span class="badge"><?php if(AdrentPayReq($con,$sessionid)>0){ echo AdrentPayReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php" class="btn btn-outline" target="_blank"><span>Others <span class="badge"><?php if(othrPayReq($con,$sessionid)>0){ echo othrPayReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Operator_payRequest.php" class="btn btn-outline" target="_blank"><span>Operator <span class="badge"><?php if(optrPayReq($con,$sessionid)>0){ echo optrPayReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php" class="btn btn-outline" target="_blank"><span>Internal Fund Transfer <span class="badge"><?php if(int_fnd_transfer_pending($con,$sessionid)>0){ echo int_fnd_transfer_pending($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending" class="btn btn-outline" target="_blank"><span>Patty Cash <span class="badge"><?php if(pattycashRequest_Pending($con,$sessionid)>0){ echo pattycashRequest_Pending($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>finance/payment/ddPayment/pending_payment_request_dd.php" class="btn btn-outline" target="_blank"><span>Payment Request DD <span class="badge"><?php if(ddPayReq($con,$sessionid)>0){ echo ddPayReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php" class="btn btn-outline" target="_blank"><span>Security <span class="badge"><?php if(securityPayReq($con,$sessionid)>0){ echo securityPayReq($con,$sessionid);} ?></span></span></a></li>
      <!-- finance payment section -->
      <!-- finance payment hold section -->
     <?php }else if($aprvtyp == "finpayhold") { ?>
      <!-- <li class="payreqforms" data-id=""><a href="#finpayreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finpayreqall')">All <span class="badge"><?php // echo allPayReq($con,$sessionid); ?></span></a></li> -->
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Supplier_payRequest.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>Supplier <span class="badge"><?php if(splrholdReq($con,$sessionid)>0){ echo splrholdReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finholdreqvndr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqvndr')"><span>Vendor <span class="badge"><?php if(vndrholdReq($con,$sessionid)>0){ echo vndrholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>Transporter <span class="badge"><?php if(trnsholdReq($con,$sessionid)>0){ echo trnsholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>GST <span class="badge"><?php if(gstholdReq($con,$sessionid)>0){ echo gstholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php" class="btn btn-outline" target="_blank"><span>Cash Withdraw <span class="badge"><?php if(wdholdReq($con,$sessionid)>0){ echo wdholdReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>Collection <span class="badge"><?php if(cltnholdReq($con,$sessionid)>0){ echo cltnholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>Rent <span class="badge"><?php if(rentholdReq($con,$sessionid)>0){ echo rentholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php?tpe=hld" class="btn btn-outline" target="_blank"><span>Advance Rent <span class="badge"><?php if(AdrentholdReq($con,$sessionid)>0){ echo AdrentholdReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>Others <span class="badge"><?php if(othrholdReq($con,$sessionid)>0){ echo othrholdReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Operator_payRequest.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>Operator<span class="badge"><?php if(optrholdReq($con,$sessionid)>0){ echo optrholdReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>Internal Fund Transfer <span class="badge"><?php if(int_fnd_transfer_hold($con,$sessionid)>0){ echo int_fnd_transfer_hold($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/pattycash_payment_list.php?lo_type=hold" class="btn btn-outline" target="_blank"><span>Patty Cash <span class="badge"><?php if(PattycashRequest_Hold($con,$sessionid)>0){ echo PattycashRequest_Hold($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>finance/payment/ddPayment/pending_payment_request_dd.php?page_type=hold" class="btn btn-outline" target="_blank"><span>Payment Request DD <span class="badge"><?php if(ddPayReq($con,$sessionid)>0){ echo ddPayReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php?tab_type=hld" class="btn btn-outline" target="_blank"><span>Security <span class="badge"><?php if(securityholdReq($con,$sessionid)>0){ echo securityholdReq($con,$sessionid); }?></span></span></a></li>
    <!-- finance payment hold section end-->
    <?php } else if($aprvtyp == "finOfflinepay") { ?>
      <li class="fnfofflinepaymentforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending" class="btn btn-outline" target="_blank"><span>FNF Offline Payment Approval <span class="badge"><?php if (total_fnf_offlinepayment_apvl($con, $sessionid)>0 ){ echo total_fnf_offlinepayment_apvl($con, $sessionid); }?></span></span></a></li>
    
    <!-- finance payment assign section -->
    <?php }else if($aprvtyp == "finpayassign") { ?>
    <li class="payreqforms" data-id=""><a href="#fininitialassign" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('fininitialassign')"><span>initial Assign <span class="badge"><?php if(paymentinitialassign($con,$sessionid)>0){ echo paymentinitialassign($con,$sessionid); }?></span></span></a></li>
    <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/confirmation_approval.php" class="btn btn-outline" target="_blank" ><span>Confirmation <span class="badge"><?php if(paymenticonfirmation($con,$sessionid)>0){ echo paymenticonfirmation($con,$sessionid);} ?></span></span></a></li>
    <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/manual_match_bankassign/manual_payment_report_list.php?lo_type=pending_all" class="btn btn-outline" target="_blank" ><span>Manual match Payment Assign <span class="badge"><?php if(totalPayManualMatch_apvl($con,$sessionid)>0){ echo totalPayManualMatch_apvl($con,$sessionid);} ?></span></span></a></li>
    <!-- finance payment assign section end-->
    <!-- finance Fooding Rates-->
    <?php } else if($aprvtyp == "fooding") { ?>
      <li class="chqprocforms" data-id=""><a href="#fooding_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('fooding_pending')"><span>My Pending<span class="badge"><?php if(fooding($con,$sessionid)){ echo fooding($con,$sessionid);}?></span></span></a></li>
    <!-- finance Charity Rates-->
    <?php } else if($aprvtyp == "charity") { ?>
      <li class="chqprocforms" data-id=""><a href="#my_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('my_pending')"><span>My Pending<span class="badge"><?php if(charity($con,$sessionid)){ echo charity($con,$sessionid);}?></span></span></a></li>
    <?php } else if($aprvtyp == "finPattycashAccMapping"){?>
    <li class="PattycashAccMappingforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending" class="btn btn-outline" target="_blank"><span>Patty Cash Account Mapping Approval <span class="badge"><?php if (totalpattycashaccmap_apvl($con, $sessionid)>0 ){ echo totalpattycashaccmap_apvl($con, $sessionid); }?></span></span></a></li>
    <?php } else if($aprvtyp == "fincheque") { ?>
      <li class="chqprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php" class="btn btn-outline" target="_blank"><span>Cheque Request <span class="badge"><?php if (totalChqRqst($con, $sessionid)>0 ){ echo totalChqRqst($con, $sessionid); }?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqSigning/chequeEntry_apvr_List.php" class="btn btn-outline" target="_blank"><span>Cheque Signing <span class="badge"><?php if (totalChqEntry($con,$sessionid)>0 ){  echo totalChqEntry($con,$sessionid); }?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqAcceptance/cheque_pending_for_Acpt_List.php" class="btn btn-outline" target="_blank"><span>Cheque Acceptance <span class="badge"><?php if (chqEntMyAcptChq($con,$sessionid)>0 ){  echo chqEntMyAcptChq($con,$sessionid); }?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqCncl_Rtrn/cheque_cnclRtrn_Apvr_List.php" class="btn btn-outline" target="_blank"><span>Cheque Cancel/Return Approval <span class="badge"><?php if (totalchequeCnclRtrn($con,$sessionid)>0 ){  echo totalchequeCnclRtrn($con,$sessionid); }?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqBookEntry/cheq_bkentry_apvr_list.php" class="btn btn-outline" target="_blank"><span>Cheque Book Entry <span class="badge"><?php if (totalChqBookEntry($con,$sessionid)>0 ){  echo totalChqBookEntry($con,$sessionid); }?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_rejectCheque/reject_chq_Apvr_list.php" class="btn btn-outline" target="_blank"><span>Reject Cheque Book <span class="badge"><?php if (total_Reject_ChqBook($con,$sessionid)>0 ){  echo total_Reject_ChqBook($con,$sessionid); }?></span></span></a></li>
      <!--<li class="chqprocforms" data-id=""><a href="#finchqasgn" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finchqasgn')"><span>Cheque Assign <?php //if (totalChqAsgn($con,$pndngassign_status,$recheckid)>0 ){  ?><span class="badge"><?php //echo totalChqAsgn($con,$pndngassign_status,$recheckid);?><span><?php //} ?></span></a></li>-->
      <?php //if ($sessionid=="43") { ?>
       <!--<li class="chqprocforms" data-id=""><a href="#finchqbkentry" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finchqbkentry')"><span>Cheque Book Entry <span class="badge"><?php if (totalChqbook($con,$sessionid)>0 ){ echo totalChqbook($con,$sessionid);}?><span></span></a></li>
       <li class="chqprocforms" data-id=""><a href="#finrejchqbk" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finrejchqbk')"><span>Reject Cheque <span class="badge"><?php if (totalRejChq($con,$sessionid)>0 ){ echo totalRejChq($con,$sessionid);} ?></span></span></a></li>-->
      <?php //} ?>
        <!-- Chetan -->
      <!-- Grouping of manage head -->
      <?php } else if($aprvtyp == "grouping") {  ?>
      <li class="lcprocforms" data-id=""><a href="#mnghead" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mnghead')"><span>Manage Head <span class="badge"><?php if(mnghead($con,$sessionid)>0){ echo mnghead($con,$sessionid);} ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#mnggroup" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mnggroup')"><span>Manage Group <span class="badge"><?php if(mnggroup($con,$sessionid)>0){ echo mnggroup($con,$sessionid);} ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#mngsubgroup" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngsubgroup')"><span>Manage Sub Group <span class="badge"><?php if(mngsubgroup($con,$sessionid)>0){ echo mngsubgroup($con,$sessionid);} ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#mngtype" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngtype')"><span>Manage Type <span class="badge"><?php if(mngtype($con,$sessionid)>0){ echo mngtype($con,$sessionid);} ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#mngsubtype" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngsubtype')"><span>Manage Sub Type <span class="badge"><?php if(mngsubtype($con,$sessionid)>0){ echo mngsubtype($con,$sessionid);} ?></span></span></a></li>
    <?php }

    else if($aprvtyp == "expjrent") { ?>
      <li class="lcprocforms" data-id=""><a href="#pnd_expjrent" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pnd_expjrent')"><span>Pending <span class="badge"><?php echo cntPendExp($con,$sessionid); ?></span></span></a></li>
      <?php if(cntRecheckExp($con,$sessionid)>0){ ?>

      <li class="lcprocforms" data-id=""><a href="#rchkpnd_expjrent" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('rchkpnd_expjrent')"><span>Recheck <span class="badge"><?php echo cntRecheckExp($con,$sessionid); ?></span></span></a></li>
      <?php } ?>
    <?php }
    else if($aprvtyp == "exppmt") { ?>
      <li class="lcprocforms" data-id=""><a href="#pnd_exppmt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pnd_exppmt')"><span>Pending <span class="badge"><?php if (cntPenExPmt($con,$sessionid)>0 ){ echo cntPenExPmt($con,$sessionid);} ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#hold_exppmt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('hold_exppmt')"><span>Hold/Object <span class="badge"><?php if (cntHoldExPmt($con,$sessionid)>0 ){ echo cntHoldExPmt($con,$sessionid);} ?></span></span></a></li>
    <?php }
    else if($aprvtyp == "expbill") { ?>
      <li class="lcprocforms" data-id=""><a href="#pnd_expbill" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pnd_expbill')"><span>Pending <span class="badge"><?php echo pnd_expbill_cnt($con,$sessionid); ?></span></span></a></li>
  <?php }else if($aprvtyp == "paymentreq") { ?>
  <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/expense/panel/exp_payapproval.php" class="btn-vertical" target="_blank"><span>Payment Request By Me <span class="badge"><?php echo paymnt_req_by_me($con,$sessionid); ?></span></span></a></li>
  <li class="lcprocforms" data-id=""><a href="#infra_payment_req" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('infra_payment_req')"><span>Infra Payment Request By Me <span class="badge"><?php echo infra_payment_req($con,$sessionid); ?></span></span></a></li>
    <?php }
    else if($aprvtyp == "debit_note") { ?>
      <li class="lcprocforms" data-id=""><a href="#debitnt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('debitnt')"><span>Pending <span class="badge"><?php echo pnd_dn_cnt($con,$sessionid); ?></span></span></a></li>
    <?php }
    else if($aprvtyp == "credit_note") { ?>
      <li class="lcprocforms" data-id=""><a href="#creditnt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('creditnt')"><span>Pending <span class="badge"><?php echo pnd_cn_cnt($con,$sessionid); ?></span></span></a></li>
    <?php }
    else if($aprvtyp == "working_capital") { ?>
      <li class="lcprocforms" data-id=""><a href="#fin_work_process" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('fin_work_process')"><span>Pending <span class="badge"><?php echo work_cap_pending($con,$sessionid); ?></span></span></a></li>

    <?php }else if($aprvtyp == "limit_sanction") {  ?>
      <li class="lcprocforms" data-id=""><a href="#limit_sanc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('limit_sanc')"><span>Pending <span class="badge"><?php echo limit_sanc_pending($con,$sessionid); ?></span></span></a></li>
    <?php }
    /*else if($aprvtyp == "cheque_req") {  ?>
      <li class="lcprocforms" data-id=""><a href="#cheque_req" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('cheque_req')">Pending <span class="badge"><?php echo limit_sanc_pending($con,$sessionid); ?></span></a></li>
    <?php }*/ 
    //-------LC Processing----------//
    else if($aprvtyp == "finlc") {  ?>
      <!--<li class="lcprocforms" data-id=""><a href="#finlcreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finlcreq')"><span>LC Request <span class="badge"><?php //echo totalLcReq($con,$sessionid); ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#finlcentry" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finlcentry')"><span>LC Entry <span class="badge"><?php //echo lcEntryLive($con); ?></span></span></a></li>-->
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/pending_lcreqlist.php" class="btn btn-outline" target="_blank"><span>LC Request <span class="badge"><?php echo totalLcReq($con, $sessionid); ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_pending/lc_Entry_list_apvl.php?tab_t=approve_pending_list" class="btn btn-outline" target="_blank"><span>LC Entry <span class="badge"><?php echo lcEntryLive($con, $sessionid); ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38" class="btn btn-outline" target="_blank"><span>LC Assignment <span class="badge"><?php echo lc_assign($con, $sessionid); ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_discount/lc_discunt_list_apvl.php" class="btn btn-outline" target="_blank"><span>LC Discounting <span class="badge"><?php echo lc_discunting($con, $sessionid); ?></span></span></a></li>
    <?php } else if($aprvtyp == "finSinglBnkUpld") { ?>
      <li class="singlbnkupldforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending" class="btn btn-outline" target="_blank"><span>Single Bank Upload Approval <span class="badge"><?php if (totalsiglBnkUpld_apvl($con, $sessionid)>0 ){ echo totalsiglBnkUpld_apvl($con, $sessionid); }?></span></span></a></li>
      <li class="singlbnkupldforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending" class="btn btn-outline" target="_blank"><span>Pending Manual Matching <span class="badge"><?php if (totalmanualMatch($con,$sessionid)>0 ){  echo totalmanualMatch($con,$sessionid); }?></span></span></a></li>
     
    <?php } else if($aprvtyp == "finGstUpload") { ?>
        <li class="gstinputoutputforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/gst_input/all_gst_inout_list.php?lo_type=pending" class="btn btn-outline" target="_blank"><span>Gst Input Output Approval <span class="badge"><?php if (totalGstInputOutput_apvl($con, $sessionid)>0 ){ echo totalGstInputOutput_apvl($con, $sessionid); }?></span></span></a></li>
        <li class="gstinputoutputforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/gst_assignment/all_gstmanual_list.php?lo_type=pending" class="btn btn-outline" target="_blank"><span>Manual Matching Gst Assignment Approval <span class="badge"><?php if (totalGstManualAssignmnet($con,$sessionid)>0 ){  echo totalGstManualAssignmnet($con,$sessionid); }?></span></span></a></li>
    <?php } else if($aprvtyp == "finpayreassign"){ ?>
      <li class="pmntrssgnfrm" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending" class="btn btn-outline" target="_blank"><span>Payment Reassign<span class="badge"><?php if (totalpmntreassgn($con, $sessionid)>0 ){ echo totalpmntreassgn($con, $sessionid); }?></span></span></a></li>
      <!-- Term Loan by AMIT -->
      <?php } 
      else if($aprvtyp == "finbeu")
      {?>
      <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/pending_mngimprtstmnt.php" class="btn btn-outline" target="_blank"><span>Bank Transaction Upload <span class="badge"><?php if(Bnk_excel_upload_pending($con,$sessionid)>0){ echo Bnk_excel_upload_pending($con,$sessionid);} ?></span></span></a></li>
      <?php } 
      else if($aprvtyp == "bankingapproval")
      {?>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/finalrequest.php" target="_blank" class="btn btn-outline"><span>Finance <span class="badge"><?php if(fin_bank_approval($con,$sessionid)>0){ echo fin_bank_approval($con,$sessionid);} ?></span></span></a></li>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/payment/finalexprequest.php" target="_blank" class="btn btn-outline"><span>Expense <span class="badge"><?php if(exp_bank_approval($con,$sessionid)>0){ echo exp_bank_approval($con,$sessionid); } ?></span></span></a></li>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/manual_pending.php?requestfor=Rent" class="btn btn-outline" target="_blank"><span>Rent <span class="badge"><?php if(rent_bank_approval($con,$sessionid)>0){ echo rent_bank_approval($con,$sessionid); } ?></span></span></a></li>
        <li class="payreqforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/manual_pending.php?requestfor=Operator" class="btn btn-outline" target="_blank"><span>Operator <span class="badge"><?php if(operator_bank_approval($con,$sessionid)>0){ echo operator_bank_approval($con,$sessionid); } ?></span></span></a></li>
      <?php 
      } 
      else if($aprvtyp == "term_loan")
      {?>
        <li class="lcprocforms" data-id=""><a href="#pending_TermLoan" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pending_TermLoan')"><span>Pending <span class="badge"><?php echo pendingTermLoan($con,$sessionid); ?></span></span></a></li>
      <?php 
      } 

      else if($aprvtyp == "add_Optr")
      {?>
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/finance/addoperator/operator_pending.php" target="_blank" class="btn btn-outline"><span>Pending <span class="badge"><?php echo pendingAddOptr($con,$sessionid); ?></span></span></a></li>
      <?php 
      }
      else if($aprvtyp == "optr_rate")
      {?>
        <li class="lcprocforms" data-id=""><a href="#pending_Optr_Rate" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pending_Optr_Rate')"><span>Pending <span class="badge"><?php echo pendingOptrRate($con,$sessionid); ?></span></span></a></li>
      <!-- security type by gayatri -->
      <?php } else if($aprvtyp == "securitytype") { ?>
        <li class="lcprocforms" data-id=""><a href="#finfd" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finfd')"><span>FD <span class="badge"><?php if(totalfdrecord($con,$sessionid)>0){ echo totalfdrecord($con,$sessionid);}?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#findd" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('findd')"><span>DD <span class="badge"><?php if(totalddrecord($con,$sessionid)>0){ echo totalddrecord($con,$sessionid); }?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#finbg" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finbg')"><span>BG <span class="badge"><?php if(totalbgrecord($con,$sessionid)>0){ echo totalbgrecord($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#finemd" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finemd')"><span>EMD <span class="badge"><?php if(totalemdrecord($con,$sessionid)>0){ echo totalemdrecord($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#fincpbg" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('fincpbg')"><span>CPBG <span class="badge"><?php if(totalcpbgrecord($con,$sessionid)>0){ echo totalcpbgrecord($con,$sessionid); } ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#finspbg" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finspbg')"><span>SPBG <span class="badge"><?php if(totalspbgrecord($con,$sessionid)>0){ echo totalspbgrecord($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#finaps" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finaps')"><span>APS <span class="badge"><?php if(totalapsrecord($con,$sessionid)>0){ echo totalapsrecord($con,$sessionid);} ?></span></span></a></li>
      <!-- securirty type end -->
      <!-- Start RXIL -->
      <?php } else if ($aprvtyp == "rxil") { ?>
      <li class="chqprocforms" data-id=""><a href="#banklimit_pending" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('banklimit_pending')"><span>Bank Limit <span class="badge"><?php if(totalbnklmtdtls($con,$sessionid)){ echo totalbnklmtdtls($con,$sessionid);}?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="#financer_pending" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('financer_pending')"><span>Financer <span class="badge"><?php if(totalfincerdtls($con,$sessionid)){ echo totalfincerdtls($con,$sessionid);}?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="#discount_pending" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('discount_pending')"><span>Discounting <span class="badge"><?php if(discounting($con,$sessionid)){ echo discounting($con,$sessionid);}?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="#bnkupdate_pending" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('bnkupdate_pending')"><span>Banker Update <span class="badge"><?php if(bnkupdate($con,$sessionid)){ echo bnkupdate($con,$sessionid);}?></span></span></a></li>
      <!-- End RXIL -->
      <!-- Rent Start by gayatri -->
      <?php } else if($aprvtyp == "rentrequest") {  ?>
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/rent/panel/mng_rent_apprvl.php?pg_type=pending" target="_blank"" class="btn btn-outline"><span>All <span class="badge"><?php if(totalrentReq($con,$sessionid)>0){ echo totalrentReq($con,$sessionid);} ?></span></span></a></li>
      <?php } else if($aprvtyp == "rentdetails") {  ?>
        <li class="lcprocforms" data-id=""><a href="#rentdtls" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('rentdtls')"><span>All <span class="badge"><?php if(totalrentdetails($con,$sessionid)>0){ echo totalrentdetails($con,$sessionid); }?></span></span></a></li>
      <!-- Rent End by gayatri -->
      <!-- Hitomi Start  -->
      <?php } else if($aprvtyp == "assignedtome") {  ?>
        <li class="lcprocforms" data-id=""><a href="#hitomitome" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('hitomitome')"><span>All <span class="badge"><?php if(totalhitomiassignedtome($con,$sessionid)>0){ echo totalhitomiassignedtome($con,$sessionid);} ?></span></span></a></li>
      <?php } else if($aprvtyp == "assignedbyme") {  ?>
        <li class="lcprocforms" data-id=""><a href="#hitomibyme" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('hitomibyme')"><span>All <span class="badge"><?php if(totalhitomiassignedbyme($con,$sessionid)>0){ echo totalhitomiassignedbyme($con,$sessionid); }?></span></span></a></li>
      <?php } else if($aprvtyp == "finalcomplete") {  ?>
        <li class="lcprocforms" data-id=""><a href="#finalcompletebyme" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finalcompletebyme')"><span>All <span class="badge"><?php if(totalhitomifinalcomplete($con,$sessionid)>0){ echo totalhitomifinalcomplete($con,$sessionid); }?></span></span></a></li>
      <!-- Hitomi End  -->
          <!-- Resco Start by puja -->
      <?php } else if($aprvtyp == "rescoprocreq") {  ?>
       <li class="lcprocforms" data-id=""><a href="#procmntreq" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('procmntreq')"><span>All <span class="badge"><?php if(totalprocmntReq($con,$sessionid)>0){ echo totalprocmntReq($con,$sessionid);} ?></span></span></a></li>
       <?php } else if($aprvtyp == "rescovaluetn") {  ?>
       <li class="lcprocforms" data-id=""><a href="#val_tn" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('val_tn')"><span>All <span class="badge"><?php if(totalevaluetn($con,$sessionid)>0){ echo totalevaluetn($con,$sessionid); }?></span></span></a></li>
       <?php } else if($aprvtyp == "rescoadd_unt") {  ?>
       <li class="lcprocforms" data-id=""><a href="#add_unt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('add_unt')"><span>All <span class="badge"><?php if(total_unt($con,$sessionid)>0){ echo total_unt($con,$sessionid); }?></span></span></a></li>
       <?php } else if($aprvtyp == "rescodevic_dtls") {  ?>
       <li class="lcprocforms" data-id=""><a href="#device_dtls" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('device_dtls')"><span>All <span class="badge"><?php if(total_devic($con,$sessionid)>0){ echo total_devic($con,$sessionid); }?></span></span></a></li>
       <?php } else if($aprvtyp == "rescocompnent_dtls") {  ?>
       <li class="lcprocforms" data-id=""><a href="#compnetnt_dtls" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('compnetnt_dtls')"><span>All <span class="badge"><?php if(total_component($con,$sessionid)>0){ echo total_component($con,$sessionid); }?></span></span></a></li>
       <?php } else if($aprvtyp == "rescobill_dtls") {  ?>
       <li class="lcprocforms" data-id=""><a href="#bill_dtls" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('bill_dtls')"><span>All <span class="badge"><?php if(total_bill($con,$sessionid)>0){ echo total_bill($con,$sessionid); }?></span></span></a></li>
       <?php } else if($aprvtyp == "resco_clintdtls") {  ?>
       <li class="lcprocforms" data-id=""><a href="#clint_dtls" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('clint_dtls')"><span>All <span class="badge"><?php if(total_client($con,$sessionid)>0){ echo total_client($con,$sessionid); }?></span></span></a></li>
       <?php }else if($aprvtyp == "rescdpr"){ ?>
       <li class="resdpr" data-id=""><a href="#resdpr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('resdpr')" id="other"><span>RESCO DPR <span class="badge"><?php if(rescodpr($con,$sessionid)>0){echo rescodpr($con,$sessionid);} ?></span></span></a></li>
       <li class="resdprprblm" data-id=""><a href="#resdprprblm" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('resdprprblm')" id="other"><span>Resco DPR Problem <span class="badge"><?php if(rescodprprblm($con,$sessionid)>0){echo rescodprprblm($con,$sessionid);} ?></span></span></a></li>
      <!-- Resco End by puja -->
      <!-- master module -->
      <?php } else if($aprvtyp == "pendbnkaccount") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendbnkacc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendbnkacc')"><span>Pending Acoount <span class="badge"><?php if(ttlpendbnkacc($con,$sessionid)>0){ echo ttlpendbnkacc($con,$sessionid);} ?></span></span></a></li>

    <!-- Letter Master by SVP -->
      <?php } else if($aprvtyp == "pendltrmaster") {  ?>
        <li class="lcprocforms" data-id=""><a href="#ltrsender" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('ltrsender')"><span>Issue Letter Sender <span class="badge"><?php if(LtrSender($con,$sessionid)>0){ echo LtrSender($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#ltrapprover" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('ltrapprover')"><span>Issue Letter Approver <span class="badge"><?php if(LtrApprover($con,$sessionid)>0){ echo LtrApprover($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#ltrsignatory" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('ltrsignatory')"><span>Letter Signatory <span class="badge"><?php if(LtrSignatory($con,$sessionid)>0){ echo LtrSignatory($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#ltrassigner" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('ltrassigner')"><span>Received Letter Assigner <span class="badge"><?php if(LtrAssigner($con,$sessionid)>0){ echo LtrAssigner($con,$sessionid);} ?></span></span></a></li>
        <!--<li class="lcprocforms" data-id=""><a href="#libcustodian" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('libcustodian')"><span>Library Custodian <span class="badge"></span></span></a></li>-->
      <!-- Letter Master by SVP -->  
      <!-- master Project   --> 
      <?php } else if($aprvtyp == "master_project") {  ?>
    <li><a href="<?php echo SITE_URL; ?>/basic/master/mng_category/category_aprvl_list.php" class="btn-vertical" target="_blank"><span>Category<span class="badge"><?php if(categoryms($con,$sessionid)){ echo categoryms($con,$sessionid); }?></span></span></a></li>
    <li><a href="<?php echo SITE_URL; ?>/basic/master/mng_subcategory/subcategory_aprvl_list.php" class="btn-vertical" target="_blank"><span>Subcategory<span class="badge"><?php if(subcategoryms($con,$sessionid)){ echo subcategoryms($con,$sessionid); }?></span></span></a></li>  
    <li><a href="<?php echo SITE_URL; ?>/basic/master/mng_group/group_aprvl_list.php" class="btn-vertical" target="_blank"><span>Group<span class="badge"><?php if(groupms($con,$sessionid)){ echo groupms($con,$sessionid); }?></span></span></a></li>
    <li><a href="<?php echo SITE_URL; ?>/basic/master/mng_subgroup/subgroup_aprvl_list.php" class="btn-vertical" target="_blank"><span>Subgroup<span class="badge"><?php if(subgroupms($con,$sessionid)){ echo subgroupms($con,$sessionid); }?></span></span></a></li>    <li><a href="<?php echo SITE_URL; ?>/basic/master/manage_material/mtrl_aprvl_list.php" class="btn-vertical" target="_blank"><span>Manage Material<span class="badge"><?php if(materiams($con,$sessionid)){ echo materiams($con,$sessionid); }?></span></span></a></li>    <li class="pendingproject" data-id=""><a href="#pendingproject" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendingproject')"><span>Project<span class="badge"><?php if(TotalPenPrjCount($con,$sessionid)>0){ echo TotalPenPrjCount($con,$sessionid);} ?></span></span></a></li>
    <li class="pendingsubproject" data-id=""><a href="#pendingsubproject" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendingsubproject')"><span>Sub Project<span class="badge"><?php if(TotalPenSubPrjCount($con,$sessionid)>0){ echo TotalPenSubPrjCount($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#pendgodown" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendgodown')"><span>Godown<span class="badge"><?php if(ttlpendgodown($con,$sessionid)>0){ echo ttlpendgodown($con,$sessionid);} ?></span></span></a></li>
    
    <?php } else if($aprvtyp == "penbenefimstr"){ ?>
          <li class="penbenefi" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/beneficiary_acuntlist_pending.php" class="btn btn-outline" target="_blank">Beneficiary Pending<span class="badge"><?php if(TotalPenBeniCount($con,$sessionid)>0){ echo TotalPenBeniCount($con,$sessionid);} ?></span></a></li>
     <!------------general approval STARTS gHere--------->
    <?php } else if($aprvtyp == "generalaprvl") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendgenaprvl" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendgenaprvl')"><span>My Pending <span class="badge"><?php if(genaprvlpend($con,$sessionid)>0){ echo genaprvlpend($con,$sessionid);} ?></span></span></a></li>

        <!------------general approval ENDS gHere--------->
        
        <!------------Master Inventory STARTS gHere--------->
        
        <?php } else if($aprvtyp == "master_inventory") {  ?>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/inventory/credit_limit/project_credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>Project Credit Limit<span class="badge"><?php if(prj_crdlmt($con,$sessionid)){ echo prj_crdlmt($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/inventory/credit_limit/bu_credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>BU Credit Limit<span class="badge"><?php if(bu_crdlmt($con,$sessionid)){ echo bu_crdlmt($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/inventory/credit_limit/mtrl_credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>Material Credit Limit<span class="badge"><?php if(mtrl_crdlmt($con,$sessionid)){ echo mtrl_crdlmt($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/inventory/credit_limit/org_credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>Organization Credit Limit<span class="badge"><?php if(org_crdlmt($con,$sessionid)){ echo org_crdlmt($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/inventory/credit_limit/gdwn_credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>Godown Credit Limit<span class="badge"><?php if(gdwn_crdlmt($con,$sessionid)){ echo gdwn_crdlmt($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/inventory/credit_limit/vndr_credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>Vendor Credit Limit<span class="badge"><?php if(vndr_crdlmt($con,$sessionid)){ echo vndr_crdlmt($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/inventory/credit_limit/zone_credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>Zone Credit Limit<span class="badge"><?php if(zone_crdlmt($con,$sessionid)){ echo zone_crdlmt($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/inventory/credit_limit/seg_credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>Segment Credit Limit<span class="badge"><?php if(seg_crdlmt($con,$sessionid)){ echo seg_crdlmt($con,$sessionid); }?></span></span></a></li>
        
        <!------------Master Inventory ENDS gHere--------->
        
        <!------------IT Development STARTS gHere--------->
       <?php } else if($aprvtyp == "complainaprvl") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendcomplain" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendcomplain')"><span>Not Assign Complain <span class="badge"><?php if(notassignpend($con,$sessionid)>0){ echo notassignpend($con,$sessionid);} ?></span></span></a></li>
       
        <li class="lcprocforms" data-id=""><a href="#pendmycomplain" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendmycomplain')"><span>My Complain <span class="badge"><?php if(mypend($con,$sessionid)>0){ echo mypend($con,$sessionid);} ?></span></span></a></li>

        <li class="lcprocforms" data-id=""><a href="#pendverifycomplain" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendverifycomplain')"><span>Pending Verification <span class="badge"><?php if(pendverify($con,$sessionid)>0){ echo pendverify($con,$sessionid);} ?></span></span></a></li>

        <?php } else if($aprvtyp == "backendchange") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendbackend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendbackend')"><span>Not Assign Request <span class="badge"><?php if(notassignbackend($con,$sessionid)>0){ echo notassignbackend($con,$sessionid);} ?></span></span></a></li>

        <li class="lcprocforms" data-id=""><a href="#pendaprvlbackend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendaprvlbackend')"><span>Approval Request <span class="badge"><?php if(pendverifybackend($con,$sessionid)>0){ echo pendverifybackend($con,$sessionid);} ?></span></span></a></li>
       
        <li class="lcprocforms" data-id=""><a href="#pendmybackend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendmybackend')"><span>My Request <span class="badge"><?php if(mybackend($con,$sessionid)>0){ echo mybackend($con,$sessionid);} ?></span></span></a></li>

        <li class="lcprocforms" data-id=""><a href="#pendverifybackend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendverifybackend')"><span>Pending Verification <span class="badge"><?php if(backendverify($con,$sessionid)>0){ echo backendverify($con,$sessionid);} ?></span></span></a></li>

         <?php } else if($aprvtyp == "rightchange") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendright" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendright')"><span>Not Assign Request <span class="badge"><?php if(notassignright($con,$sessionid)>0){ echo notassignright($con,$sessionid);} ?></span></span></a></li>

        <li class="lcprocforms" data-id=""><a href="#pendaprvlright" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendaprvlright')"><span>Approval Request <span class="badge"><?php if(pendverifyright($con,$sessionid)>0){ echo pendverifyright($con,$sessionid);} ?></span></span></a></li>
       
        <li class="lcprocforms" data-id=""><a href="#pendmyright" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendmyright')"><span>My Request <span class="badge"><?php if(myright($con,$sessionid)>0){ echo myright($con,$sessionid);} ?></span></span></a></li>

        <li class="lcprocforms" data-id=""><a href="#pendverifyright" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendverifyright')"><span>Pending Verification <span class="badge"><?php if(rightverify($con,$sessionid)>0){ echo rightverify($con,$sessionid);} ?></span></span></a></li>

        <?php }else if($aprvtyp == "erptable") {  ?>
        <li class="lcprocforms" data-id=""><a href="#penderptable" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('penderptable')"><span>My Pending<span class="badge"><?php if(TotalErptable($con,$sessionid)>0){ echo TotalErptable($con,$sessionid);} ?></span></span></a></li>

         <?php } else if($aprvtyp == "taskdetails") {  ?>
        <li class="lcprocforms" data-id=""><a href="#reporterpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('reporterpend')"><span>Reporter Action <span class="badge"><?php if(reporteraction($con,$sessionid)>0){ echo reporteraction($con,$sessionid);} ?></span></span></a></li>

        <li class="lcprocforms" data-id=""><a href="#coorpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('coorpend')"><span>Coordinator Action <span class="badge"><?php if(cooraction($con,$sessionid)>0){ echo cooraction($con,$sessionid);} ?></span></span></a></li>
       
        <li class="lcprocforms" data-id=""><a href="#testerpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('testerpend')"><span>Tester Action <span class="badge"><?php if(testeraction($con,$sessionid)>0){ echo testeraction($con,$sessionid);} ?></span></span></a></li>
         
         <?php } else if($aprvtyp == "restrictiontest") {  ?>
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/it_development/restriction/created_restriction/it_dev_create_restriction_apprvl.php?lo_type=pending" class="btn-vertical"  onclick="" target="_blank"><span>Create Restriction <span class="badge"><?php if(createrestriction($con, $sessionid)>0){ echo createrestriction($con, $sessionid);} ?></span></span></a></li>

        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/it_development/restriction/schedule_restriction/it_dev_schedule_approval.php?lo_type=pending" class="btn-vertical"  onclick="" target="_blank"><span>Schedule Restriction <span class="badge"><?php if(schedulerestriction($con, $sessionid)>0){ echo schedulerestriction($con, $sessionid);} ?></span></span></a></li>
       
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/it_development/restriction/test_restriction/it_dev_test_approval.php?lo_type=pending" class="btn-vertical" onclick="" target="_blank"><span>Test Restriction <span class="badge"><?php if(testrestriction($con, $sessionid)>0){ echo testrestriction($con, $sessionid);} ?></span></span></a></li>
        <!------------IT Development ENDS gHere--------->
    <!---------------------Arrear Master By Chinmayee------------------------------->
    <?php } else if($aprvtyp == "pendarrear") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendarrear" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pendarrear')"><span>My Pending<span class="badge"><?php if(ttlpendarrear($con,$sessionid)>0){ echo ttlpendarrear($con,$sessionid);} ?></span></span></a></li>
   <!--------------------Arrear Master Ends --------------------------------------->

   


  <!-- sreedhar code for target vs achievement start form hear -->
    <?php } else if($aprvtyp == "pendtarget") { ?>
      <li class="chqprocforms" data-id=""><a href="#tarpenrequst" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('tarpenrequst')"><span>Pending <span class="badge"><?php if (totalTargetpen($con,$sessionid)>0 ){ echo totalTargetpen($con,$sessionid); }?></span></span></a></li>
    <?php } else if($aprvtyp == "pendachievement") { ?>
      <li class="chqprocforms" data-id=""><a href="#achpenrequst" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('achpenrequst')"><span>Pending <span class="badge"><?php if (totalAchpen($con,$sessionid)>0 ){ echo totalAchpen($con,$sessionid); }?></span></span></a></li>
  <!-- sreedhar code for taget vs achievement end hear -->
    <!-- Sreedhar code for the New operators 11-06-24-->
  <?php } else if($aprvtyp == "newoperator"){ ?>
    <li class="NewOperator" data-id=""><a href="#newoperatorReqst" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('NewOperator')"><span>Pending <span class="badge"><?php if (newoperatorPending($con,$sessionid)>0 ){ echo newoperatorPending($con,$sessionid); }?></span></span></a></li>
  <!-- Sreedhar code for the New operators 11-06-24-->
  
  <!-- Added by Rakesh Dash for manage customer on dt: 12/09/23 -->
    <?php } else if($aprvtyp == "mng_customer") { ?>
      <li class="lcprocforms" data-id=""><a href="#pending_customers" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pending_customers')"><span>Pendings<span class="badge"><?php if(customerpendingcount($con,$sessionid)){ echo customerpendingcount($con,$sessionid); }?></span></span></a></li>
      <?php } else if ($aprvtyp == "policy") { ?>
        <li class="lcprocforms" data-id=""><a href="#pending_policy" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pending_policy')"><span>Pendings<span class="badge"><?php if (TotalpolicyApproval($con, $sessionid > 0)) { echo TotalpolicyApproval($con, $sessionid); } ?></span></span></a></li>
        <!-- End of code by Rakesh Dash-->
      <?php } else if ($aprvtyp == "quality") { ?>
        <li class="lcprocforms" data-id=""><a href="#pending_quality" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pending_quality')"><span>Pendings<span class="badge"><?php if (TotalqualityApproval($con, $sessionid > 0)) {                                        echo TotalqualityApproval($con, $sessionid); } ?></span></span></a></li>
        
    <?php } else if($aprvtyp == "mng_creditor") { ?>
      <li class="lcprocforms" data-id=""><a href="#pending_crdtrsupplier" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pending_crdtrsupplier')"><span>Supplier<span class="badge"><?php if(pending_crdtr_supplier($con,$sessionid)){ echo pending_crdtr_supplier($con,$sessionid); }?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#pending_crdtrvendor" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pending_crdtrvendor')"><span>Vendor<span class="badge"><?php if(pending_crdtr_vendor($con,$sessionid)){ echo pending_crdtr_vendor($con,$sessionid); }?></span></span></a></li>

      <li class="lcprocforms" data-id=""><a href="#pending_crdtrtransport" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pending_crdtrtransport')"><span>Transport<span class="badge"><?php if(pending_crdtr_transport($con,$sessionid)){ echo pending_crdtr_transport($con,$sessionid); }?></span></span></a></li>

      <li class="lcprocforms" data-id=""><a href="#pending_crdtrother" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pending_crdtrother')"><span>Other<span class="badge"><?php if(pending_crdtr_other($con,$sessionid)){ echo pending_crdtr_other($con,$sessionid); }?></span></span></a></li>
<!-- End of code by Rakesh Dash-->
   <!-- Manage Local supplier created by Chetan -->
   <?php } else if($aprvtyp == "manage_lclsuplr") {  ?>
        <li class="lcprocforms" data-id=""><a href="#local_supplier" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('local_supplier')"><span>Pending <span class="badge"><?php if(TotalSupplierCount($con,$sessionid)>0){ echo TotalSupplierCount($con,$sessionid);} ?></span></span></a></li>
   <!-- End of manage local supplier -->
   <!-- Manage Location created by chetan -->
   <?php } else if($aprvtyp == "manage_location") {  ?>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/manage_location/manage_state/st_aprvl_list.php" class="btn-vertical" target="_blank"><span>State<span class="badge"><?php if(mngstate($con,$sessionid)){ echo mngstate($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/manage_location/manage_dist/dist_aprvl_list.php" class="btn-vertical" target="_blank"><span>District<span class="badge"><?php if(mngdistrict($con,$sessionid)){ echo mngdistrict($con,$sessionid); }?></span></span></a></li>      
        <li><a href="<?php echo SITE_URL; ?>/basic/master/manage_location/manage_block/block_aprvl_list.php" class="btn-vertical" target="_blank"><span>Block<span class="badge"><?php if(mngblock($con,$sessionid)){ echo mngblock($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/manage_location/manage_gp/gp_aprvl_list.php" class="btn-vertical" target="_blank"><span>Grampanchayat<span class="badge"><?php if(mnggrnpyt($con,$sessionid)){ echo mnggrnpyt($con,$sessionid); }?></span></span></a></li>
        <li><a href="<?php echo SITE_URL; ?>/basic/master/manage_location/manage_village/village_aprvl_list.php" class="btn-vertical" target="_blank"><span>Village<span class="badge"><?php if(mngvillage($con,$sessionid)){ echo mngvillage($con,$sessionid); }?></span></span></a></li>

    <!-- Manage Organisation started here -->
 <?php } else if($aprvtyp == "manage_organisation") {  ?>
        <li class="lcprocforms" data-id=""><a href="#mngorg" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngorg')"><span>Organisation <span class="badge"><?php if(TotalorgCount($con,$sessionid)>0){ echo TotalorgCount($con,$sessionid);} ?></span></span></a></li>
   <!-- End of manage organisation -->
   

<!-- Manage Bank Started Here-->

<?php } else if($aprvtyp == "manage_bank") { ?>
        <li class="lcprocforms" data-id=""><a href="#mngbank" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngbank')"><span>Bank <span class="badge"><?php if(TotalbankCount($con,$sessionid)>0){ echo TotalbankCount($con,$sessionid);} ?></span></span></a></li>

<!--End of Manage bank--> 
    <!----------------Project module---------------->  
    <?php } else if($aprvtyp == "orderapp") { ?>
      <li class="ordersa" data-id=""><a href="<?php echo SITE_URL; ?>/basic/project/panel/orderReceipt/view_orders.php" class="btn btn-outline" target="_blank">Order receipt<span class="badge"><?php if(order($con)){ echo order($con); }?></span></a></li>
    <!----created by puja ----->
    <?php } else if($aprvtyp == "orderReceiptupdt") { ?>
      <li class="mng_ordeReciptupdt" data-id=""><a href="<?php echo SITE_URL; ?>/basic/project/panel/mange_orderRececipt/pending_orderRecipt_updt.php" class="btn btn-outline" target="_blank">Order Receipt Update<span class="badge"><?php if(orderRreciptUpdate($con)){ echo orderRreciptUpdate($con); }?></span></a></li>

       <?php } else if($aprvtyp == "vendassign") { ?>
      <li class="venass" data-id=""><a href="<?php echo SITE_URL; ?>/basic/project/panel/mng_vndr_assign/view_vendorassign_approve.php?vndr_type=pending" target="_blank"  class="btn btn-outline" >Vender assign<span class="badge"><?php if(venderassign($con, $sessionid)){ echo venderassign($con, $sessionid); }?></span></a></li>

      <?php } else if($aprvtyp == "bomapproval") { ?>
      <li class="bomapprovals" data-id=""><a href="#bomapprovals" data-toggle="tab"  class="btn btn-outline" onclick="getAprvlPage('bomapprovals')">Bom Approval<span class="badge"><?php if(bomapproval($con)){ echo bomapproval($con); }?></span></a></li>

   <?php } else if($aprvtyp == "joreqcan") { ?>
         <li class="joborereqcan" data-id=""><a href="<?php echo SITE_URL; ?>/basic/project/panel/jo_cancel/approvaldetail_list_of_jo.php" target="_blank"  class="btn btn-outline" >Job Order cancel<span class="badge"><?php if(job_ordercan($con)){ echo job_ordercan($con); }?></span></a></li>
      <?php } else if($aprvtyp == "joreq") { ?>
      <li class="joborereq" data-id=""><a href="#joborereq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('joborereq')"><span>Job Order Request<span class="badge"><?php if(job_order($con,$jobapp)){ echo job_order($con,$jobapp); }?></span></span></a></li>

       <?php } else if($aprvtyp == "localpurc") { ?>
      <li class="localpurchase" data-id=""><a href="#localpurchase" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('localpurchase')"><span>Local Purchase<span class="badge"><?php if(localpur($con)){ echo localpur($con); }?></span></span></a></li>
<?php } else if($aprvtyp == "joreqrecheck") { ?>
      <li class="joborereqrecheck" data-id=""><a href="#joborereqrecheck" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('joborereqrecheck')">Job Order Recheck<span class="badge"><?php if(job_orderrecheck($con)){ echo job_orderrecheck($con); }?></span></a></li>
    <?php } 
     else if($aprvtyp == "draw") { ?>
      <li class="drawing" data-id=""><a href="#drawing" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('drawing')"><span>Drawing request<span class="badge"><?php if(draw($con,$drawapp)){ echo draw($con,$drawapp); }?></span></span></a></li>

    <?php }
    else if($aprvtyp == "bmsapp") { ?>
      <li class="bmsapproval" data-id=""><a href="#bmsapproval" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('bmsapproval')"><span>BMS<?php if(bms($con)){?><span class="badge"> <?php echo bms($con);?> </span><?php }?></span></a></li>
    <?php } else if($aprvtyp == "subbmsapp") { ?>
      <li class="subbmsapproval" data-id=""><a href="#subbmsapproval" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('subbmsapproval')"><span>SUB BMS<span class="badge"><?php if(subbms($con)){ echo subbms($con); }?></span></span></a></li>
    <?php } else if($aprvtyp == "proreq") { ?>
      <li class="epcreq" data-id=""><a href="#epcreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('epcreq')"><span>EPC Requisitions<span class="badge"><?php if(epcReq_pendHold_cunt($con)){ echo epcReq_pendHold_cunt($con); }?></span></span></a></li>
      <li class="offireq" data-id=""><a href="#offireq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('offireq')"><span>Office Requisitions<span class="badge"><?php if(office_pendHold_cunt($con)){ echo office_pendHold_cunt($con); }?></span></span></a></li>
     <?php } else if($aprvtyp == "vrreq") { ?>
      <li class="vrreqapp" data-id=""><a href="#vrreqapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('vrreqapp')"><span>Vendor Rate Request(Projectwise)<span class="badge"><?php if(vendr($con)){ echo vendr($con); }?></span></span></a></li>
    <?php } else if($aprvtyp == "adtnlvrreq") { ?>
      <li class="rglrvrreqapp" data-id=""><a href="#rglrvrreqapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('rglrvrreqapp')"><span>Vendor Rate Request(Vendorwise)<span class="badge"><?php if(rglrvendr($con)){ echo rglrvendr($con); }?></span></span></a></li>
      <li class="adtnlvrreqapp" data-id="">
                <a href="<?php echo SITE_URL; ?>/basic/project/panel/adtnl_vndr_rqst/approval_vndr_rate_list.php" 
                   class="btn btn-outline" 
                   target="_blank">
                    <span>Additional Vendor Rate Request <span class="badge">
                        <?php 
                        if (adtnlvendr($con, $sessionid) > 0) {
                            echo adtnlvendr($con, $sessionid);
                        } 
                        ?>
                    </span></span>
                </a>
            </li> 
      <?php } else if($aprvtyp == "clreq") { ?>
      <li class="venapp" data-id=""><a href="#venapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('venapp')"><span>Vendor<span class="badge"><?php if(vendorapp($con)){ echo vendorapp($con); }?></span></span></a></li>
      <li class="supapp" data-id=""><a href="#supapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('supapp')"><span>Supplier<span class="badge"><?php if(supplyapp($con)){ echo supplyapp($con); }?></span></span></a></li>
      <li class="empapp" data-id=""><a href="#empapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('empapp')"><span>Employee<span class="badge"><?php if(employe($con)){ echo employe($con); }?></span></span></a></li>
      <?php } else if($aprvtyp == "villqty") { ?>
      <li class="villqtyreq" data-id=""><a href="#villqtyreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('villqtyreq')"><span>Village qty Request<span class="badge"><?php if(villqty($con)){ echo villqty($con); }?></a> </span></span></li>
      <?php } else if($aprvtyp == "prjvaluation") { ?>
    <li class="prjvalreq" data-id="">
        <a href="<?php echo SITE_URL; ?>/basic/project/panel/manage_prjValuation/prj_valuation_apvrList.php" 
           class="btn btn-outline" 
           target="_blank">
           <span>Valuation Request</span>
           <span class="badge"><?php if(prjvaluation($con)){ echo prjvaluation($con); } ?></span>
        </a>
    </li>
<?php } else if($aprvtyp == "matreqst") { ?>
      <li class="mat_intreq" data-id=""><a href="#mat_intreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('mat_intreq')"><span>Material Request<span class="badge"><?php if(matreqst($con)){ echo matreqst($con); }?></a> </span></span></li>
       <?php } else if($aprvtyp == "matissue") { ?>
      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Material-Issue/matrl_issue_mypending.php" class="btn btn-outline"  target="_blank"><span>Material Isuue <span class="badge"><?php echo matissue($con,$sessionid); ?></span></span></a></li>
       <?php } else if($aprvtyp == "matrtngodown") { ?>
      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Material-Return-To-Godown/matrl_return_pending.php" class="btn btn-outline"  target="_blank"><span>Material Return Godown <span class="badge"><?php echo matrtn_godown($con,$sessionid); ?></span></span></a></li>
      <?php } else if($aprvtyp == "matrtnsup") { ?>
     <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Material-Return-To-Supplier/vw_mtrl_rtrn.php" class="btn btn-outline"  target="_blank"><span>Material Return Supplier <span class="badge"><?php echo matrtn_sup($con,$sessionid)+ mypendingreccount($con, $sessionid) + mypendinghldcount($con, $sessionid) ; ?></span></span></a></li>
      <?php } else if($aprvtyp == "matstoredispatch") { ?>
      <li class="matstore_dispatch" data-id="">
        <a href="#matstore_dispatch" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('matstore_dispatch')">Store To store Request<span class="badge"><?php if(matstore_dispatch($con)){ echo matstore_dispatch($con); }?></a> </span>
      </li>
      <?php
          }else if($aprvtyp == "prjdpr"){ ?>
          <li class="projdpr" data-id=""><a href="#projdpr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('projdpr')" id="other"><span>PROJECT DPR <span class="badge"><?php if(projectdpr($con,$sessionid)>0){echo projectdpr($con,$sessionid);} ?></span></span></a> </li>
           <?php
      }else if($aprvtyp == "prjadj"){ ?>
      <li class="projadj" data-id=""><a href="#projadj" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('projadj')"><span>Work Update List <span class="badge"><?php if(projectadjwork($con)>0){echo projectadjwork($con);} ?></span></span></a> </li>
      <?php } else if($aprvtyp == "workpreport") { ?>
       <li class="w_p_rep" data-id="">
                <a href="<?php echo SITE_URL; ?>/basic/project/panel/work_update/wp_approver_list.php" 
                   class="btn btn-outline" 
                   target="_blank">
                    <span>Work Update <span class="badge">
                        <?php 
                        if (wpreport($con, $sessionid) > 0) {
                            echo wpreport($con, $sessionid);
                        } 
                        ?>
                    </span></span>
                </a>
            </li>  
     <!----------------MasterPurchase---------------->   
    <?php } else if($aprvtyp == "master_pur") { ?>
    <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master/approve_mngaddress.php" class="btn-vertical" target="_blank" ><span>Manage Address <span class="badge"><?php if(mstrbillingaddress($con,$sessionid)>0){ echo mstrbillingaddress($con,$sessionid);} ?></span></span></a></li>
    <!----------------Master HR---------------->   
    <?php } else if($aprvtyp == "master_hr") { ?>

    <li class="lcprocforms" data-id=""><a href="#mngplace" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngplace')"><span>Manage Location <span class="badge"><?php if(mngplace($con,$sessionid)>0){ echo mngplace($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#holiday" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('holiday')"><span>Common Holiday <span class="badge"><?php if(holiday($con,$sessionid)>0){ echo holiday($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#addholiday" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('addholiday')"><span>Additional Holiday <span class="badge"><?php if(addholiday($con,$sessionid)>0){ echo addholiday($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#role_resp" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('role_resp')"><span>Role_Resp <span class="badge"><?php if(role_resp($con,$sessionid)>0){ echo role_resp($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#editrole_resp" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('editrole_resp')"><span>Editrole_Resp <span class="badge"><?php if(editrole_resp($con,$sessionid)>0){ echo editrole_resp($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#mng_dep" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mng_dep')"><span>Department <span class="badge"><?php if(mng_dep($con,$sessionid)>0){ echo mng_dep($con,$sessionid);} ?></span></span></a></li>
    
    <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL;?>/basic/master_hr/bonus/manage_bonus_list.php" class="btn-vertical" target="_blank"><span>Bonus <span class="badge"><?php if(mstrbonus($con,$sessionid)>0){ echo mstrbonus($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master_hr/dpr_relax/dpr_emp_approval_list.php" class="btn-vertical" target="_blank"><span>DPR Relaxation Approve <span class="badge"><?php if(dpraprrelaxpending($con,$sessionid)>0){ echo dpraprrelaxpending($con,$sessionid); }?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master_hr/dpr_relax/dpr_cancel_approval_list.php" class="btn-vertical" target="_blank"><span>DPR Relaxation Cancel <span class="badge"><?php if(dprcnclrelaxpending($con,$sessionid)>0){ echo dprcnclrelaxpending($con,$sessionid); }?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master_hr/week_off/week_off_approval_list.php" class="btn-vertical" target="_blank"><span>Rotational Week Off <span class="badge"><?php if(mstrweekoff($con,$sessionid)>0){ echo mstrweekoff($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master_hr/time_line/time_line_approval_list.php" class="btn-vertical" target="_blank"><span>Employee Timeline <span class="badge"><?php if(mstrtimeline($con,$sessionid)>0){ echo mstrtimeline($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master_hr/noticeperiod/all_noticeperiod_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>Notice Period <span class="badge"><?php if(noticeperiod($con,$sessionid)>0){ echo noticeperiod($con,$sessionid);} ?></span></span></a></li>
   
    
    
    <!----------------Master HR----------------> 
 
      <!----------------HR---------------->  
      <?php }  elseif($aprvtyp == "loanadv") {  
          
         ?>
           <li data-id=""><a href="#loanadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('loanadvap')"><span>Approve Loan  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></span></li>
          <?php  }  else if($aprvtyp == "salaryadv") { 
        ?>
           <li data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/salary_advance/hr_earlysalary_approval.php?tab=pending" class="btn-vertical" onclick="" target="_blank"><span>Salary Advance <?php  if(ttl_salaryadv($con,$sessionid)){ ?><span class="badge"> <?php echo ttl_salaryadv($con,$sessionid);   ?></span><?php } ?></span></a></li>
     
        
      <?php } else if($aprvtyp == "assetfin") { 
        if($result[2] == 2 && $result[3] == 1) { ?>
             <li class="" data-id=""><a href="#assetfinc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('assetfinc')"><span>Finance <?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></span></a></li>
             <?php } else if($result[2] == 11){?>
              <li class="" data-id=""><a href="#assetfinc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('assetfinc')"><span>HR <?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></span></a></li>
              <?php } else if($result[3] == 1){ ?>
              <li class="" data-id=""><a href="#assetfinc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('assetfinc')"><span>Department <?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm); ?>  </span><?php } ?></span></a></li>
              <?php } else if(in_array($_SESSION['ERP_SESS_ID'], $supadm)){?>
              <li class="" data-id=""><a href="#assetfinc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('assetfinc')"><span>Super Admin <?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></span></a></li>
        
        
     <?php } } else if($aprvtyp == "othrdduc") { 
      
              ?>
                  <li class="" data-id=""><a href="#othrdducap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('othrdducap')"><span>Other Deduction <?php  if(ttl_otherdduc($con,$sessionid)){ ?><span class="badge"> <?php echo ttl_otherdduc($con,$sessionid);  ?></span><?php } ?></span></a></li>
        
              <?php }else if($aprvtyp == "leaveapp")  {
        // if( $result[4]>0){
        ?>
        <li class="" data-id=""><a href="#appleave" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('appleave')"><span>Applied Leave <?php if(ttl_leaveapp($con,$sessionid)){ ?> <span class="badge">  <?php echo ttl_leaveapp($con,$sessionid);  ?></span><?php } ?></span></a></li>

     <?php //}
        } else if($aprvtyp == "leavecan" ) { 
        //   if($result[4] >0){
        ?>
        
           <li class="" data-id=""><a href="#cancelleave" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('cancelleave')"><span>Canceled Leave</span> <?php if(ttl_leavecan($con,$sessionid)){ ?> <span class="badge">&nbsp; <?php echo ttl_leavecan($con,$sessionid);  ?></span><?php } ?><span></a></li>
        
     <?php //}
        } else if($aprvtyp == "attendance") { 
         ?>
         <li class="" data-id=""><a href="#attendanceapp" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('attendanceapp')"><span>Attendance <?php  if(ttl_attendance($con,$sessionid)){ ?></span> <span class="badge"><?php echo ttl_attendance($con,$sessionid);  ?></span><?php } ?></a></li>
         <li class="" data-id=""><a href="#mnufattendanceapp" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mnufattendanceapp')"><span>Factory Attendance <?php  if(ttl_mnuf_attendance($con,$sessionid)){ ?></span> <span class="badge"><?php echo ttl_mnuf_attendance($con,$sessionid);  ?></span><?php } ?></a></li>
     <?php  } 
      else if($aprvtyp == "resignation") { 
        ?>
        <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/resignation/all_rasignation_list.php?lo_type=pending" class="btn-vertical" target="_blank" data-toggle="" onclick=""><span>Resignation <span class="badge"><?php  if(ttl_resignation($con,$sessionid)){echo ttl_resignation($con,$sessionid);} ?></span></span></a></li>
     <?php }
     else if($aprvtyp == "nocmanage") { 
        ?>
        <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/fnf/noc/all_noc_list.php?lo_type=mng_mypending" class="btn-vertical" target="_blank" data-toggle="" onclick=""><span>Manage NOC <span class="badge"><?php  if(mng_noc($con,$sessionid)){echo mng_noc($con,$sessionid);} ?></span></span></a></li>
     <?php }   
     else if($aprvtyp == "fnfsetelment") { 
        ?>
       <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/fnf/fnf_manage/all_fnf_list.php?lo_type=approval_pending" class="btn-vertical" target="_blank" data-toggle="" onclick=""><span>FNF Setelment <span class="badge"><?php  if(fnf($con,$sessionid)){echo fnf($con,$sessionid);} ?></span></span></a></li>
   
     <?php }
     else if($aprvtyp == "regext") { 
        ?>
        <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/resignation/all_extension_list.php?lo_type=pending" class="btn-vertical" target="_blank" data-toggle="" onclick=""><span>Resignation Extention <span class="badge"><?php  echo ttl_regext($con,$sessionid); ?></span></span></a></li>
     <?php }
     else if($aprvtyp == "regwthdrw") { 
        ?>
        <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/resignation/all_withdrawal_list.php?lo_type=pending" class="btn-vertical" target="_blank" data-toggle="" onclick=""><span>Resignation Withdraw<span class="badge"><?php  echo ttl_regwith($con,$sessionid); ?></span></span></a></li>
     <?php }
     else if($aprvtyp == "attpro") { 
        ?>
        <li class="attproapp" data-id=""><a href="#attproapp" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('attproapp')"><span>Attendance Processing <?php  if(ttl_attendanceprocessing($con,$depts,$h_levels)){ ?><span class="badge"><?php  echo ttl_attendanceprocessing($con,$depts,$h_levels); ?></span><?php } ?></span></a></li>
     <?php  }
     else if($aprvtyp == "salpro") { 
        ?>
        <li class="" data-id=""><a href="#salproc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('salproc')"><span>Salary Processing <?php  if(ttl_salaryprocessing($con,$sessionid)){ ?><span class="badge"><?php  echo ttl_salaryprocessing($con,$sessionid); ?></span><?php } ?></span></a></li>
     <?php  } 
     else if($aprvtyp == "salarrearpro") { 
        ?>
        <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/salary_arrear/mngempsalaryarrearreport.php" class="btn-vertical" target="_blank" data-toggle="" onclick=""><span>Arrear On Salary Processing <?php  if(ttl_arrearonsalary($con)){ ?><span class="badge"><?php  echo ttl_arrearonsalary($con); ?></span><?php } ?></span></a></li>
     <?php  } 
   //ADDED BY SMITA...START
   else if($aprvtyp == "od"){
    if($result[4]>0){ ?>
    <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?linkid=1" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Out of Office Duty Approval<?php  if(ttl_odaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_odaprv($con,$sessionid); ?></span><?php } ?></span></a></li> 
    <?php } 
   }
   else if($aprvtyp == "odleave"){
    if($result[4]>0){ ?>
    <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?linkid=3" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Compensatory Approval(RA)<?php  if(ttl_odleaveaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_odleaveaprv($con,$sessionid); ?></span><?php } ?></span></a></li> 
    <?php } 
        if(in_array($_SESSION['ERP_SESS_ID'], array("24","312","74"))){ ?>
        <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?linkid=4" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Compensatory Leave Approval(HR)<?php  if(ttl_odleaveaprvhr($con,$sessionid)){ ?><span class="badge"><?php echo ttl_odleaveaprvhr($con,$sessionid); ?></span><?php } ?></span></a></li> 

    <?php }     
   }
   else if($aprvtyp == "outod"){
    if($result[4]>0){?>
    <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?linkid=2" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Return Post OD Approval<?php  if(ttl_outodaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_outodaprv($con,$sessionid); ?></span><?php } ?></span></a></li> 
    <?php } 
   }
   else if($aprvtyp == "manpreq"){ ?>
  <li class="" data-id=""><a href="#manpreq1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('manpreq1')"><span>Manpower Recruitment Approval  <span class="badge"><?php if(ttl_manpreqaprv($con,$sessionid)){ echo ttl_manpreqaprv($con,$sessionid);}?></span></span></a></li> 
   <?php
       
   }
      else if($aprvtyp == "cancelmanpreq"){
   ?>
   <li class="" data-id=""><a href="#cancelmanpreq1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('cancelmanpreq1')"><span>Cancel Recruitment Approval <span class="badge"><?php if(ttl_cancelmanpreqaprv($con,$sessionid)){ echo ttl_cancelmanpreqaprv($con,$sessionid);}?></span></span></a></li>  
   <?php  
       
   }
    else if($aprvtyp == "jobdes"){
    // if(in_array($_SESSION['ERP_SESS_ID'], array("1","24"))){  
    ?>
     <!--<li class="" data-id=""><a href="#jobdes1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('jobdes1')"><span>Job Description Approval<span class="badge"><?php //if($sessionid == '24'){ echo ttl_jd1($con,$sessionid);}else if($sessionid == '1'){ echo ttl_jd2($con,$sessionid);} ?></span></span></a></li>  -->
     
        <li class="" data-id=""><a href="#jobdes1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('jobdes1')"><span>Job Description Approval<span class="badge"><?php if(ttl_jdtotal($con,$sessionid)){ echo ttl_jdtotal($con,$sessionid);} ?></span></span></a></li>
     <?php
        // }
    }
   else if($aprvtyp == "onboarding"){
  ?>
   <li class="" data-id=""><a href="#onboarding1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('onboarding1')"><span>Onboarding Approval<?php  if(ttl_onboardaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_onboardaprv($con,$sessionid); ?></span><?php } ?></span></a></li>  
   <?php  
   }
   else if($aprvtyp == "docverify"){
  ?>
   <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/doc_verification/pending_for_approval.php?tab_id=pending" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Doc Verification Approval<?php  if(ttl_docvrfyaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_docvrfyaprv($con,$sessionid); ?></span><?php } ?></span></a></li>  
   <?php  
   }
   else if($aprvtyp == "lvassign"){
    if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){   
  ?>
   <li class="" data-id=""><a href="#lvassign1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('lvassign1')"><span>Leave Assign Approval<?php  if(ttl_lvassignaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_lvassignaprv($con,$sessionid); ?></span><?php } ?></span></a></li>  
   <?php } }
  else if($aprvtyp == "pti"){
 
     ?>
   <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/pti_assignment/increment_allrequest.php?apprv=1&form_type=P" class="btn-vertical" data-toggle="" onclick=""><span>Promotion Approval <?php  if(ttl_promotion($con, $sessionid)){ ?><span class="badge"><?php echo ttl_promotion($con, $sessionid);  ?></span><?php } ?></span></a></li>
  
   <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/pti_assignment/increment_allrequest.php?apprv=1&form_type=T" class="btn-vertical" data-toggle="" onclick=""><span>Transfer Approval<?php  if(ttl_transfer($con, $sessionid)){ ?><span class="badge"><?php echo ttl_transfer($con, $sessionid);  ?></span><?php } ?></span></a></li>
   <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/pti_assignment/increment_allrequest.php?apprv=1&form_type=PT" class="btn-vertical" data-toggle="" onclick=""><span>Promotion With Transfer Approval <?php  if(ttl_promowthtrans($con, $sessionid)){ ?><span class="badge"><?php echo ttl_promowthtrans($con, $sessionid);  ?></span><?php } ?></span></a></li>
  
   <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/pti_assignment/increment_allrequest1.php?apprv=1" class="btn-vertical" data-toggle="" onclick=""><span>PTI Approval<?php  if(ttl_pti($con, $sessionid)){ ?><span class="badge"><?php echo ttl_pti($con, $sessionid);  ?></span><?php } ?></span></a></li>
  <?php 
}
    else if($aprvtyp == "taxdeduct"){
    if(in_array($_SESSION['ERP_SESS_ID'], array("74","312"))){   
  ?>
   <li class="" data-id=""><a href="#taxdeduct1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('taxdeduct1')"><span>Tax Deduction Approval<?php  if(ttl_taxdeduct($con,$sessionid)){ ?><span class="badge"><?php echo ttl_taxdeduct($con,$sessionid); ?></span><?php } ?></span></a></li> 
   <?php } 
      
   //ADDED BY SMITA ...END 
   }else if($aprvtyp == "fullnfinal"){
    
  ?>
  <!-- <li class="" data-id=""><a href="#fullnfinal1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('fullnfinal1')"><span>All <?php  if(ttl_fullnfinal($con,$sessionid)){ ?><span class="badge"><?php echo ttl_fullnfinal($con,$sessionid); ?></span><?php } ?></span></a></li> 
   
  -->  <?php }else if($aprvtyp == "arrear") { ?>
    
    <li class="" data-id=""><a href="#arrearatt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('arrearatt')"><span> Attdance  <?php if(arrearattpending($con,$sessionid)>0){ echo '<span class="badge">'; echo arrearattpending($con,$sessionid); echo '</span>';}?></span></a></li>
    
    <!--------------------------------------wfh by chinmayee-------------------------------------->
    <?php }else if($aprvtyp == "wfh") { ?>
    
    <li class="" data-id=""><a href="#wfhap" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('wfhap')"><span>My Pending <span class="badge"> <?php if(wfhappending($con,$sessionid)>0){ echo wfhappending($con,$sessionid); }?></span></span></a></li>
<!-------------------------------End of wfh--------------------------------------------------->
<!--------------------------------------Reconcile by chinmayee-------------------------------------->
    <?php }else if($aprvtyp == "wfhreconcile") { ?>
    
    <li class="" data-id=""><a href="#wfhrecap" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('wfhrecap')"><span>Pending <span class="badge"><?php if(wfhrecappending($con, $sessionid)>0){ echo wfhrecappending($con, $sessionid); }?></span></span></a></li>
<!-------------------------------End of reconcile--------------------------------------------------->
<!--------------------------------------EMPLOYEE BASIC DETAILS-------------------------------------->
    <?php }else if($aprvtyp == "empbasicdtls") { ?>
    
    <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/basic_details/hr_basic_details_apprvl.php?lo_type=pending" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Pending <span class="badge"><?php if(empbasicdtls($con,$sessionid)>0){ echo empbasicdtls($con,$sessionid); }?></span></span></a></li>
<!-------------------------------End EMPLOYEE BASIC DETAILS--------------------------------------------------->
<!--------------------------------------EMPLOYEE EDUCATIONAL DETAILS-------------------------------------->
    <?php }else if($aprvtyp == "empedudtls") { ?>
    
    <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/educational_details/hr_eduactional_details_apprvl.php?lo_type=pending" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Pending <span class="badge"><?php if(empedudtls($con,$sessionid)>0){ echo empedudtls($con,$sessionid); }?></span></span></a></li>
<!-------------------------------End EMPLOYEE EDUCATIONAL DETAILS--------------------------------------------------->
<!--------------------------------------EMPLOYEE SATUTORY DETAILS-------------------------------------->
    <?php }else if($aprvtyp == "empsatudtls") { ?>
    
    <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/statutory_details/hr_statutory_details_apprvl.php?lo_type=pending" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Pending <span class="badge"><?php if(empsatudtls($con,$sessionid)>0){ echo empsatudtls($con,$sessionid); }?></span></span></a></li>
<!-------------------------------End EMPLOYEE SATUTORY DETAILS--------------------------------------------------->
 <?php }else if($aprvtyp == "empblocking") { ?>
    
    <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/blocking/approve_manual_blocking.php?lo_type=pending" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Manual ID Blocking <span class="badge"><?php if(manualidblock($con, $sessionid)>0){ echo manualidblock($con, $sessionid); }?></span></span></a></li>
<!-------------------------------End EMPLOYEE ID BLOCKING DETAILS--------------------------------------------------->

    
    <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/hr/blocking/approve_manual_unblocking.php?lo_type=pending" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Manual ID Unblocking<span class="badge"><?php if(manualidunblock($con, $sessionid)>0){ echo manualidunblock($con, $sessionid); }?></span></span></a></li>
<!-------------------------------End EMPLOYEE ID UNBLOCKING DETAILS--------------------------------------------------->

<?php }else if($aprvtyp == "dpr_all") { ?>
    
    <li class="" data-id=""><a href="#dpr_allData" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('dpr_allData')"><span>DPR <span class="badge"><?php if(dprallpending($con,$sessionid)>0){ echo dprallpending($con,$sessionid); }?></span></span></a></li>
    <?php }else if($aprvtyp == "dpr_relax") { ?>
      <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master_hr/dpr_relax/dpr_emp_approval_list.php" class="btn btn-outline" target="_blank"><span>DPR Approve <span class="badge"><?php if(dpraprrelaxpending($con,$sessionid)>0){ echo dpraprrelaxpending($con,$sessionid); }?></span></span></a></li>
      <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master_hr/dpr_relax/dpr_cancel_approval_list.php" class="btn btn-outline" target="_blank"><span>DPR Cancel <span class="badge"><?php if(dprcnclrelaxpending($con,$sessionid)>0){ echo dprcnclrelaxpending($con,$sessionid); }?></span></span></a></li>
    <!-- Legal Module by Rakesh.. dt: 02/01/2025 -->
    <?php } else if ($aprvtyp == "mstr_legal") {  ?>
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/approve_party_type.php?create_type=pending" class="btn btn-outline" target="_blank"><span>Create Party<span class="badge"><?php if (ttl_party_Approval($con, $sessionid) > 0) { echo ttl_party_Approval($con, $sessionid); } ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_court/approve_court_type.php?court_type=pending" class="btn btn-outline" target="_blank"><span>Create Court<span class="badge"><?php if (ttl_court_Approval($con, $sessionid) > 0) { echo ttl_court_Approval($con, $sessionid); } ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_lawyer/lawyer_apprvl.php?lawyr_type=pending" class="btn btn-outline" target="_blank"><span>Create Lawer<span class="badge"><?php if (ttl_lawyr_Approval($con, $sessionid) > 0) { echo ttl_lawyr_Approval($con, $sessionid); } ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_case/create_case_ForApproval.php" class="btn btn-outline" target="_blank"><span>Create Case<span class="badge"><?php if (Total_crtcase($con, $sessionid) > 0) { echo Total_crtcase($con, $sessionid); } ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending" class="btn btn-outline" target="_blank"><span>Create Witness<span class="badge"><?php if (ttl_wtnss_Approval($con, $sessionid) > 0) { echo ttl_wtnss_Approval($con, $sessionid); } ?></span></span></a></li>
    <!-- end of code -->
    <?php }else if($aprvtyp == "bonus") { ?>
    
    <li class="" data-id=""><a href="<?php echo SITE_URL;?>/basic/hr/bonus/manage_bonus_request_list.php" class="btn btn-outline" target="_blank"><span>Bonus <span class="badge"><?php if(bonuspending($con,$sessionid)>0){ echo bonuspending($con,$sessionid); }?></span></span></a></li>
      <!-------------HR ends.----------------->
      
      <!-- TENDER START -->
  <?php } else if($aprvtyp == "tendsearch") { ?>  
      <li class="payreqforms" data-id=""><a href="#tendsearchreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('tendsearchreqall')"><span>All </span></a></li>
    <?php } else if($aprvtyp == "tendtechbid") { ?>        
        <li class="payreqforms" data-id=""><a href="#tendtechbidreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('tendtechbidreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "tendcost") { ?>        
      <li class="payreqforms" data-id=""><a href="#tendcostreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('tendcostreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "tendtest") { ?>         
      <li class="payreqforms" data-id=""><a href="#tendtestreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('tendtestreqall')"><span>All </span></a></li>
      <?php }  else if($aprvtyp == "orderentry") { ?>         
      <li class="payreqforms" data-id=""><a href="#tendorderentry" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('tendorderentry')"><span>Order Entry Approve<span class="badge"><?php if((orderentrycount($con,$sessionid)) > 0){ echo orderentrycount($con,$sessionid);} ?></span></a></li>
    
      <!-- Tender End -->
    <!-- NBI START -->
   <?php }else if($aprvtyp == "nbisearch") { ?>  
      <li class="payreqforms" data-id=""><a href="#nbisearchreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('nbisearchreqall')"><span>All </span></a></li>
    <?php } else if($aprvtyp == "nbitechbid") { ?>        
      <li class="payreqforms" data-id=""><a href="#nbitechbidreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('nbitechbidreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "nbicost") { ?>        
      <li class="payreqforms" data-id=""><a href="#nbicostreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('nbicostreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "nbitest") { ?>         
      <li class="payreqforms" data-id=""><a href="#nbitestreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('nbitestreqall')"><span>All </span></a></li>
    <!-- NBI End -->
   <!-- Purchase START -->
   <?php }else if($aprvtyp == "purratereq") { ?>  
      <li class="payreqforms" data-id=""><a href="#purratereqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('purratereqall')"><span>My Pending <span class="badge"><?php if(totalRateReq($con,$sessionid)>0)echo totalRateReq($con,$sessionid); ?></span></span></a></li>      
      <li class="payreqforms" data-id=""><a href="#purratereqrechk" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('purratereqrechk')"><span>Recheck Request <span class="badge"><?php if(totalRateRechkReq($con,$sessionid)>0)echo totalRateRechkReq($con,$sessionid); ?></span></span></a></li>
    <?php } else if($aprvtyp == "purcsreq") { ?>        
      <!--<li class="payreqforms" data-id=""><a href="#purcsreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('purcsreqall')"><span>My Pending <span class="badge"><?php if(totalCsReq($con,$sessionid)>0)echo totalCsReq($con,$sessionid); ?></span></span></a></li>-->
      <li class="payreqforms" data-id=""><a href="../purchase/panel/pend_comparison_statement_rqst.php" class="btn-vertical" target="_blank"><span>My Pending <span class="badge"><?php if(totalCsReq($con,$sessionid)>0)echo totalCsReq($con,$sessionid); ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#purcsreqrechk" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('purcsreqrechk')"><span>Recheck Request <span class="badge"><?php if(totalPurCsRechkReq($con,$sessionid)>0)echo totalPurCsRechkReq($con,$sessionid); ?></span></span></a></li>
    <?php }  else if($aprvtyp == "purpoterm") { ?>        
      <!--<li class="payreqforms" data-id=""><a href="#potermreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('potermreqall')"><span>My Pending <span class="badge"><?php if(totalPoTermReq($con,$sessionid)>0)echo totalPoTermReq($con,$sessionid); ?></span></span></a></li>-->
      <li class="payreqforms" data-id=""><a href="../purchase/panel/view_pend_po_terms.php" class="btn-vertical" target="_blank"><span>My Pending <span class="badge"><?php if(totalPoTermReq($con,$sessionid)>0)echo totalPoTermReq($con,$sessionid); ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#potermreqrechk" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('potermreqrechk')"><span>Recheck Request <span class="badge"><?php if(totalPurPoTermRechkReq($con,$sessionid)>0)echo totalPurPoTermRechkReq($con,$sessionid); ?></span></span></a></li>
      <?php }  else if($aprvtyp == "purpoacceptance") { ?>
        <!--<li class="payreqforms" data-id=""><a href="#poacceptancereqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('poacceptancereqall')"><span>My Pending <span class="badge"><?php if(allPurPoAcceptanceReq($con,$sessionid)>0)echo allPurPoAcceptanceReq($con,$sessionid); ?></span></span></a></li>-->
        <li class="payreqforms" data-id=""><a href="../purchase/panel/approval_po_acceptance.php" class="btn-vertical" target="_blank"><span>My Pending <span class="badge"><?php if(allPurPoAcceptanceReq($con,$sessionid)>0)echo allPurPoAcceptanceReq($con,$sessionid); ?></span></span></a></li>
         <?php }  else if($aprvtyp == "purlcdraft") { ?>
        <li class="payreqforms" data-id=""><a href="../purchase/panel/approval_lc_draft.php" class="btn-vertical" target="_blank"><span>My Pending <span class="badge"><?php if(allPurLcDraftReq($con,$sessionid)>0)echo allPurLcDraftReq($con,$sessionid); ?></span></span></a></li>
      <?php }  else if($aprvtyp == "purmrn") { ?>        
      <!--<li class="payreqforms" data-id=""><a href="#mrnreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mrnreqall')"><span>My Pending <span class="badge"><?php if(totalMrnReq($con,$sessionid)>0)echo totalMrnReq($con,$sessionid); ?></span></span></a></li>-->
      <li class="payreqforms" data-id=""><a href="../purchase/panel/pending_mrn.php" class="btn-vertical" target="_blank"><span>My Pending <span class="badge"><?php if(totalMrnReq($con,$sessionid)>0)echo totalMrnReq($con,$sessionid); ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#mrnreqrechk" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mrnreqrechk')"><span>Recheck Request <span class="badge"><?php if(totalPurMrnRechkReq($con,$sessionid)>0)echo totalPurMrnRechkReq($con,$sessionid); ?></span></span></a></li>
    <?php } else if($aprvtyp == "vendorassn") { ?>
      <li class="payreqforms" data-id=""><a href="#vendorassnall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('vendorassnall')"><span>All <span class="badge"><?php if(ttl_vendorassn($con,$sessionid)){ echo ttl_vendorassn($con,$sessionid); } ?></span></span></a></li>
    <?php }  ?>
       <!--- CRMWTP SECTION START--->
        <?php  
          if($aprvtyp == "soentry") {
            ?>
            <li class="" data-id=""><a href="#so_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('so_pending')"><span>All <?php if(so_entry($con)){ ?><span class="badge"> <?php echo so_entry($con);?> </span><?php } ?></span></a></li>
        <?php
          }
          else if($aprvtyp == "collctn") {
            ?>
            <li class="" data-id=""><a href="#collctn_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('collctn_pending')"><span>All <?php if(collctn($con)){ ?><span class="badge"> <?php echo collctn($con);?> </span><?php } ?></span></a></li>
        <?php
          }
          else if($aprvtyp == "doentry") {
            ?>
            <li class="" data-id=""><a href="#do_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('do_pending')"><span>All <?php if(do_entry($con)){ ?><span class="badge"> <?php echo do_entry($con);?> </span><?php } ?></span></a></li>
        <?php
          }
          else if($aprvtyp == "dispatch") {
            ?>
            <li class="" data-id=""><a href="#dsptch_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('dsptch_pending')"><span>All <?php if(dsptch($con)){ ?><span class="badge"> <?php echo dsptch($con);?> </span><?php } ?></span></a></li>
            <?php

          }

          else if($aprvtyp == "additionalinvoice") {

            ?>

            <li class="" data-id=""><a href="#additionalinvoice_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('additionalinvoice_pending')"><span>All <?php if(addinv($con)){ ?><span class="badge"> <?php echo addinv($con);?> </span><?php } ?></span></a></li>
         <!--- CRMWTP SECTION END--->
         <!------------LETTER Starts Here--------->
       <?php }else if($aprvtyp == "hrappr"){ ?>
        
        <li class="" data-id=""><a href="#hrapprpage" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('hrapprpage')" id="hr>"><span>ALL <span class="badge"><?php if(HRPandingLetter($con,$sessionid)>0){echo HRPandingLetter($con,$sessionid);} ?></span></span></a></li>
       
       <?php }else if($aprvtyp == "otherappr"){ ?>
       
        <li class="" data-id=""><a href="#otherapprpage" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('otherapprpage')" id="other"><span>ALL <span class="badge"><?php if(OtherPandingLetter($con,$sessionid)>0){echo OtherPandingLetter($con,$sessionid);} ?></span></span></a></li>
     <?php }else if($aprvtyp == "recvltr"){ ?>
       
       <li class="" data-id=""><a href="#recvltrcomplt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('recvltrcomplt')" id="other"><span>ALL <span class="badge"><?php if(ReceivedLetter($con,$sessionid)>0){echo ReceivedLetter($con,$sessionid);} ?></span></span></a></li>
    
       <!------------LETTER Ends Here--------->
        <!--- MAINTENANCE STARTS HERE--->
        <?php
          }
         else if($aprvtyp == "mntncprocreq"){ ?>
           
         <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_procurement/cmc_pr_approval.php" 
                   class="btn btn-outline" 
                   target="_blank">
                    <span>Procurment Request
                        <?php 
                        if (procrequest($con, $sessionid) > 0) {
                            ?>
                            <span class="badge">
                            <?php 
                            echo procrequest($con, $sessionid);
                            ?>
                            </span>
                            <?php
                        } 
                        ?>
                    </span>
                </a></li>
                <?php  }else if($aprvtyp == "clientrqst"){ ?>
           
         <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_client/client_approval.php" 
                   class="btn btn-outline" 
                   target="_blank">
                    <span>Client Request
                        <?php 
                        if (client_req($con, $sessionid) > 0) {
                            ?>
                            <span class="badge">
                            <?php 
                            echo client_req($con, $sessionid);
                            ?>
                            </span>
                            <?php
                        } 
                        ?>
                    </span>
                </a>
              </li>
              <?php  }else if($aprvtyp == "valuationrqst"){ ?>
           
         <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_valuation/value_evaluation_approval.php" 
                   class="btn btn-outline" 
                   target="_blank">
                    <span>CMC Valuation
                        <?php 
                        if (cmc_value($con, $sessionid) > 0) {
                            ?>
                            <span class="badge">
                            <?php 
                            echo cmc_value($con, $sessionid);
                            ?>
                            </span>
                            <?php
                        } 
                        ?>
                    </span>
                </a>
              </li>
          <?php  }else if($aprvtyp == "maindpr"){ ?>
          <li class="coldpr" data-id=""><a href="#cmcdpr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('cmcdpr')" id="other"><span>Maintenance DPR <span class="badge"><?php if(maintenancedpr($con,$sessionid)>0){echo maintenancedpr($con,$sessionid);} ?></span></span></a></li>
         <!--- MAINTENANCE ENDS HERE--->
         <!------------salesdpr STARTS Here--------->
        <?php
          }
          else if($aprvtyp == "salesdpr"){ ?>
          <li class="myalldprsale" data-id=""><a href="#myalldprsale" class="btn btn-outline"   data-toggle="pill" onclick="getAprvlPage('myalldprsale')" id="other"><span>ALL DPR <span class="badge"><?php if(SALES($con,$sessionid)>0){echo SALES($con,$sessionid);} ?></span></span></a></li>
         <!------------salesdpr ENDS Here--------->
         <!------------specialcase STARTS Here--------->
        <?php
          }
          else if($aprvtyp == "specialcasedpr"){ ?>
          <li class="myalldprspecialcase" data-id="">
                <a href="<?php echo SITE_URL; ?>/basic/DPR_special_case/approval_dpr.php" 
                   class="btn btn-outline" 
                   target="_blank">
                    <span>ALL DPR 
                        <?php 
                        $totalDpr = Total_special_case_dpr($con, $sessionid); 
                        if ($totalDpr > 0) { // Only show the badge if the count is greater than 0
                            echo '<span class="badge">' . $totalDpr . '</span>';
                        }
                        ?>
                    </span>
                </a>
            </li>
          <li class="specialcasedprprblm" data-id=""><a href="#specialcasedprprblm" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('specialcasedprprblm')" id="other"><span>Special Case DPR Problem <span class="badge"><?php if(specialcasedprprblm($con,$sessionid)>0){echo specialcasedprprblm($con,$sessionid);} ?></span></span></a></li>
         <!------------specialcase ENDS Here--------->
        <!------------Asset Starts Here--------->
         <?php }else if($aprvtyp == "assetitemreq"){ ?>
        
         <li class="" data-id=""><a href="#itemreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('itemreqasset')"><span>My Pending <span class="badge"><?php if(itemrequestAsset($con,$sessionid)){ echo itemrequestAsset($con,$sessionid);}?></span></span></a></li>
           
            <?php }else if($aprvtyp == "assetfieldreq"){ ?>
        
         <li class="" data-id=""><a href="#fieldreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('fieldreqasset')"><span>My Pending <span class="badge"><?php if(fieldrequestAsset($con,$sessionid)){ echo fieldrequestAsset($con,$sessionid);}?></span></span></a></li>
           
           <?php }else if($aprvtyp == "assetstockreq"){ ?>
        
         <li class="" data-id=""><a href="#stockreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('stockreqasset')"><span>My Pending <span class="badge"><?php if(stockrequestAsset($con,$sessionid)){ echo stockrequestAsset($con,$sessionid);}?></span></span></a></li>
           
           
        <?php }else if($aprvtyp == "assetprocreq"){ ?>
        
         <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_new/procurement_apprvl.php" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Procurment Request <span class="badge"><?php if(procrequestAsset($con,$sessionid)){ echo procrequestAsset($con,$sessionid);}?></span></span></a></li>
        <!------------Asset Ends Here--------->
        <?php } else if($aprvtyp == "assetmainreq"){ //----20-01-2024(Chinmayee) ?>
        
         <li class="" data-id=""><a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/maintenance_new/maintenance_appr.php" class="btn-vertical" data-toggle="" target="_blank" onclick=""><span>Maintenance Request <span class="badge"><?php if(mainrequestAsset($con,$sessionid)){ echo mainrequestAsset($con,$sessionid);}?></span></span></a></li>
         
         <?php } else if($aprvtyp == "assetinsurancereq"){ ?>
         <li class="" data-id=""><a href="#insurancereqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('insurancereqasset')"><span>Insurance Request <span class="badge"><?php if(insurancerequestAsset($con,$sessionid)){ echo insurancerequestAsset($con,$sessionid);}?></span></span></a></li>
         <?php } else if($aprvtyp == "assetpollutionreq"){ ?>
         <li class="" data-id=""><a href="#pollutionreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pollutionreqasset')"><span>Polution Request <span class="badge"><?php if(pollutionrequestAsset($con,$sessionid)){ echo pollutionrequestAsset($con,$sessionid);}?></span></span></a></li>
        <?php } ?>
        
        
         <!------------Telecaller Starts Here--------->
      <?php if($aprvtyp == "telecallerpendinglist") { ?>  
  <li class="payreqforms" data-id=""><a href="#telecaller_request" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('telecaller_request')"><span>Officer <span class="badge"><?php if((total_telecaller($con,$sessionid)) > 0){ echo total_telecaller($con,$sessionid);} ?></span></span></a></li>
    
    <!-- Collection Section -->
       
      <?php  } else if($aprvtyp == "pi_details") { ?>
      
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/collection/mng_bilPrint_EiPi/bilPrint_eipiApr_list.php" class="btn-vertical" target="_blank"><span> PI Pending <span class="badge"><?php if((total_bill_printEI_PI($con,$sessionid))>0){ echo total_bill_printEI_PI($con,$sessionid); }?></span></span></a></li>
      
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/collection/mng_bilPrint_EiPi/bilPrint_eipiApr_list.php?tab_list=pendingInvice" class="btn-vertical" target="_blank"><span> PI Invoice Pending <span class="badge"><?php if((PI_Invoice_pending($con,$sessionid))>0){ echo PI_Invoice_pending($con,$sessionid); }?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/collection/direct_pi_ei/all_pibill_print_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span> Direct PI Pending <span class="badge"><?php if((direct_PI($con,$sessionid))>0){ echo direct_PI($con,$sessionid); }?></span></span></a></li>
      
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/collection/direct_pi_ei/all_pibill_print_list.php?lo_type=invoice_entry" class="btn-vertical" target="_blank"><span> Direct PI Invoice Pending <span class="badge"><?php if((direct_PI_invoice($con,$sessionid))>0){ echo direct_PI_invoice($con,$sessionid); }?></span></span></a></li>
      
      <?php } else if($aprvtyp == "ei_details") { ?>
      
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/collection/mng_PI_to_EI_conversion/pitoei_convrsn_apvr_list.php" class="btn-vertical" target="_blank"><span> EI Pending <span class="badge"><?php if((total_PI_tO_EIConvrsn($con,$sessionid))>0){ echo total_PI_tO_EIConvrsn($con,$sessionid); }?></span></span></a></li>
      
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/collection/mng_PI_to_EI_conversion/pitoei_convrsn_apvr_list.php?tab_list=invicPending_tab" class="btn-vertical" target="_blank"><span> EI Invoice Pending <span class="badge"><?php if((Invoice_pending($con,$sessionid))>0){ echo Invoice_pending($con,$sessionid); }?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/collection/direct_pi_ei_convrt/all_eibill_print_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span> DIrect EI Pending <span class="badge"><?php if((direct_PI_EI_conv($con,$sessionid))>0){ echo direct_PI_EI_conv($con,$sessionid); }?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="<?php echo SITE_URL; ?>/basic/collection/direct_pi_ei_convrt/all_eibill_print_list.php?lo_type=invoice_entry" class="btn-vertical" target="_blank"><span> Direct EI Invoice Pending <span class="badge"><?php if((direct_PI_EI_conv_invoice($con,$sessionid))>0){ echo direct_PI_EI_conv_invoice($con,$sessionid); }?></span></span></a></li>
      
      <?php } else if($aprvtyp == "colldpr"){ ?>
      <li class="coldpr" data-id=""><a href="#coldpr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('coldpr')" id="other"><span>COLLECTION DPR <span class="badge"><?php if(collectiondpr($con,$sessionid)>0){echo collectiondpr($con,$sessionid);} ?></span></span></a></li>
      <li class="colldprprblm" data-id=""><a href="#colldprprblm" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('colldprprblm')" id="other"><span>Collection DPR Problem <span class="badge"><?php if(collectiondprprblm($con,$sessionid)>0){echo collectiondprprblm($con,$sessionid);} ?></span></span></a></li>
      <?php } 
      else if($aprvtyp == "billprint")
      {
        $all_approver=collection_approver($con,$_SESSION['ERP_SESS_ID']);
        if( in_array($_SESSION['ERP_SESS_ID'], $all_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $all_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $all_approver['third_approver']) ) 
        {  
        ?>
        <li class="billpend" data-id="">
        <a href="#billpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('billpend_PI');">
        <span>PI Pending 
        <?php  
        if ( bpr_PI_pending($con,$_SESSION['ERP_SESS_ID'])>0 ) 
        {
        ?>
        <span class="badge"><?php echo bpr_PI_pending($con,$_SESSION['ERP_SESS_ID']);  ?></span>
        <?php 
        }
        ?>
        </span>
        </a>
      </li>
      <li class="billpend" data-id="">
        <a href="#billpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('billpend_EI');">
        <span>EI Pending 
        <?php  
        if ( bpr_EI_pending($con,$_SESSION['ERP_SESS_ID'])>0 ) 
        {
        ?>
        <span class="badge"><?php echo bpr_EI_pending($con,$_SESSION['ERP_SESS_ID']);  ?></span>
        <?php 
        }
        ?>
        </span>
        </a>
      </li>
      <li class="billpend" data-id="">
        <a href="#billpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('billpend_dir_PI');">
        <span>Direct PI Pending 
        <?php  
        if ( bpr_dir_PI_pending($con,$_SESSION['ERP_SESS_ID'])>0 ) 
        {
        ?>
        <span class="badge"><?php echo bpr_dir_PI_pending($con,$_SESSION['ERP_SESS_ID']);  ?></span>
        <?php 
        }
        ?>
        </span>
        </a>
      </li>
      <li class="billpend" data-id="">
        <a href="#billpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('billpend_dir_EI');">
        <span>Direct EI Pending 
        <?php  
        if ( bpr_dir_EI_pending($con,$_SESSION['ERP_SESS_ID'])>0 ) 
        {
        ?>
        <span class="badge"><?php echo bpr_dir_EI_pending($con,$_SESSION['ERP_SESS_ID']);  ?></span>
        <?php 
        }
        ?>
        </span>
        </a>
      </li>
      <?php 
        }

      }
      else if($aprvtyp == "ded_map_EI") 
      { 
      $pmnt_assign_approver=pmnt_assign_approver($con,$_SESSION['ERP_SESS_ID']);
        if( in_array($_SESSION['ERP_SESS_ID'], $pmnt_assign_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $pmnt_assign_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $pmnt_assign_approver['third_approver']) ) 
        { 
        ?>
        <li class="ded_map_EI_pend" data-id="">
          <a href="#ded_map_EI_pend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('ded_map_EI_pend');">
          <span>Pending 
          <span class="badge"><?php  echo deduction_map_EI_pending($con,$_SESSION['ERP_SESS_ID']);  ?></span>
          </span>
          </a>
        </li>
      <?php 
        }
      }
      else if($aprvtyp == "bill_followup") 
      { 
      ?>
        <li class="bill_followup_pend" data-id="">
          <a href="#bill_followup_pend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('bill_followup_pend');">
          <span>Pending 
          
          <span class="badge"><?php if(bill_followup_attach_pend($con,$_SESSION['ERP_SESS_ID'])!=0){ echo bill_followup_attach_pend($con,$_SESSION['ERP_SESS_ID']); }?></span>
          
          </span>
          </a>
        </li>
      <?php 
      }  
      else if($aprvtyp == "mailed_inf") 
      { 
      ?>
        <li class="mailed_inf_pend" data-id="">
          <a href="#mailed_inf_pend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mailed_inf_pend');">
          <span>Pending 
          
          <span class="badge"><?php if(mailed_inf_pend($con,$_SESSION['ERP_SESS_ID'])!=0){ echo mailed_inf_pend($con,$_SESSION['ERP_SESS_ID']); }?></span>
          
          </span>
          </a>
        </li>
      <?php 
      }  
      else if($aprvtyp == "cmcbillprint") 
      { 
        $all_approver=collection_approver($con,$_SESSION['ERP_SESS_ID']);
        if( in_array($_SESSION['ERP_SESS_ID'], $all_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $all_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $all_approver['third_approver']) ) 
        {

        ?>
        <li class="cmcbillpend" data-id="">
          <a href="#cmcbillpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('cmcbillpend')">
          <span>CMC PI BILL 
          <?php  
          if ( cmc_bill_print_pi($con,$_SESSION['ERP_SESS_ID'])>0 ) 
          { 
          ?>
          <span class="badge"><?php echo cmc_bill_print_pi($con,$_SESSION['ERP_SESS_ID']);  ?></span>
          <?php 
          }
          ?>
          </span>
          </a>
        </li>
        <li class="cmcbillpend" data-id="">
          <a href="#cmcbillpend_ei" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('cmcbillpend_ei')">
          <span>CMC EI BILL
          <?php
          if ( cmc_bill_print_ei($con)>0 )
          {
          ?>
          <span class="badge"><?php echo cmc_bill_print_ei($con,$_SESSION['ERP_SESS_ID']);  ?></span>
          <?php 
          }
          ?>
          </span>
          </a>
          </li>
        <?php
        }
        ?>
      <!-- Collection End -->
    <!------------DD CRM Start Here--------->
    <?php } else if($aprvtyp == "ddcrmChngDistribtrList") { ?>
               
        <li class="ordersa" data-id=""><a href="#ddcrmChngDistribtr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('ddcrmChngDistribtr')">ALL<span class="badge"><?php if((chngDistibtrTotal($con,$sessionid))>0){ echo chngDistibtrTotal($con,$sessionid); }?></span></a></li>
    <?php } else if($aprvtyp == "ddcrmChngDistribtrBulkList") { ?>
               
        <li class="ordersa" data-id=""><a href="#ddcrmChngDistribtrBulk" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('ddcrmChngDistribtrBulk')">ALL<span class="badge"><?php if((chngDistibtrBulkTotal($con,$sessionid))>0){ echo chngDistibtrBulkTotal($con,$sessionid); }?></span></a></li>
    <?php } else if($aprvtyp == "ddcrmexpricelist") { ?>
        <li class="ordersa" data-id=""><a href="#crmexpricelist" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('crmexpricelist')">ALL<span class="badge"><?php if((TotalExpricelist($con,$sessionid))>0){ echo TotalExpricelist($con,$sessionid); }?></span></a></li>
    <?php } else if($aprvtyp == "ddcrmspclexpricelist") { ?>
        <li class="ordersa" data-id=""><a href="#spclcrmexpricelist" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('spclcrmexpricelist')">ALL<span class="badge"><?php if((TotalspclExpricelist($con,$sessionid))>0){ echo TotalspclExpricelist($con,$sessionid); }?></span></a></li>
    <?php } else if($aprvtyp == "ddcrmforexpricelist") { ?>
        <li class="ordersa" data-id=""><a href="#forcrmexpricelist" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('forcrmexpricelist')">ALL<span class="badge"><?php if((TotalforExpricelist($con,$sessionid))>0){ echo TotalforExpricelist($con,$sessionid); }?></span></a></li>
    <?php }else if($aprvtyp == "ddcrmmatcatlist") { ?>
        <li class="ordersa" data-id=""><a href="#matcatlist" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('matcatlist')">ALL<span class="badge"><?php if((Totalmatcatlist($con,$sessionid))>0){ echo Totalmatcatlist($con,$sessionid); }?></span></a></li>
    <?php }else if($aprvtyp == "ddcrmdiscountlist") { ?> 
        <li class="ordersa" data-id=""><a href="#discountlist" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('discountlist')">ALL<span class="badge"><?php //if(order($con)){ echo order($con); }?></span></a></li>
    <?php }else if($aprvtyp == "ddcrmcollectionlist") { ?>
        <li class="ordersa" data-id=""><a href="#collectionlist" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('collectionlist')">ALL<span class="badge"><?php //if(order($con)){ echo order($con); }?></span></a></li>
    <?php } else if($aprvtyp == "ddcrmQuotionList") { ?>
               
        <li class="ordersa" data-id=""><a href="#ddcrmQuotion" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('ddcrmQuotion')">ALL<span class="badge"><?php if((quotationTotal($con,$sessionid))>0){ echo quotationTotal($con,$sessionid); }?></span></a></li>    
    <!------------DD CRM End --------->
    <!------------Penalty Start--------->
    <?php }else if ($aprvtyp == "pndngpenalty") { ?>

    <li class="ordersa" data-id=""><a href="<?php echo SITE_URL; ?>/basic/penalty/approve_penalty.php?penalty_type=pending" target="_blank">Pendings<span class="badge"><?php if((ttlpenaltyApproval($con,$sessionid))>0){ echo ttlpenaltyApproval($con,$sessionid); }?></span></a></li>
    <!------------Penalty end--------->
    <!------------Wave Off Start--------->
    <?php } else if ($aprvtyp == "pndngwaveoff") { ?>
    <li class="ordersa" data-id=""><a href="<?php echo SITE_URL; ?>/basic/wave_off/approve_waveoff.php?waveoff_type=pending" target="_blank">Pendings<span class="badge"><?php if((ttlwaveoffApproval($con,$sessionid))>0){ echo ttlwaveoffApproval($con,$sessionid); }?></span></a></li>
    <!------------Wave Off end--------->
      <!-- Dpendent Master -->
      <?php }else if($aprvtyp == "mngdependent") { ?>
      <!--<li class="lcprocforms" data-id=""><a href="#mng_depn_mstr" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mng_depn_mstr')"><span>Mange Dependent Master <span class="badge"><?php echo mng_depn_mstr($con,$sessionid); ?></span></span></a></li>-->
      <li><a href="<?php echo SITE_URL; ?>/basic/master_hr/insurance/dependent_approval.php" class="btn-vertical"  target="_blank"><span>Mange Dependent Master <span class="badge"><?php  echo mng_depn_mstr($con, $sessionid) + mng_depn_mstr_hold($con, $sessionid);  ?></span></span></a></li>
      <?php }else if($aprvtyp == "health_insurance") { ?>
        <li><a href="<?php echo SITE_URL; ?>/basic/hr/insurance/health_approval.php" class="btn-vertical"  target="_blank"><span>Mange Health Insurance <span class="badge"><?php echo mnghealth_insurance($con,$sessionid) + mnghealth_insurance_hold($con, $sessionid); ?></span></span></a></li>
        <!-- Meeting Module -->
        <!-- Schedule meeting -->
        <?php }else if($aprvtyp == "mngschlmeet") { ?>

           <li><a href="<?php echo SITE_URL; ?>/basic/meeting/meeting_creation/schedule_meet_approval.php" class="btn-vertical" class="btn-vertical" target="_blank"><span>Schedule Meeting <span class="badge"><?php echo mng_schlmeet($con,$sessionid); ?></span></span></a></li>
        <?php }?>
    
    
    </ul>
  </div>
  <?php
  $_SESSION['types'] = $aprvtyp;
  $_SESSION['module'] = $module;
} ?>

<!-- Fetching of Approval Section (Pages) -->
<script type="text/javascript">

//Added by krushna start
function setSessiondata(aprvtyp){
  $.ajax({
    url:"set_sessiondata.php",
    data:{aprvtyp:aprvtyp},
    type:'POST',
    success:function(result) {
      var res = $.trim(result);
      if(res!=''){
        //document.location=res;
        header("Location: res");
      }
    }
  });
}

//Added by krushna end
  function getAprvlPage(aprvtyp) {
      setSessiondata(aprvtyp);
      console.log('aprvtyp :- '+aprvtyp);
    // Finance Start added by gayatri
    if (aprvtyp == 'finpayreqall') {
      $.ajax({
        url:"payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'vendinvprsspend') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/pendVendInv.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'vendinvprssrechk') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/rechkVendInv.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finpayreqsplr') {
      $.ajax({
        url:"finance/splr_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finholdreqsplr') {
      $.ajax({
        url:"finance/splr_holdaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finpayreqvndr') {
      $.ajax({
        url:"finance/vndr_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finholdreqvndr') {
      $.ajax({
        url:"finance/vndr_holdaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finpayreqtrns') {
      $.ajax({
        url:"finance/trns_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
     else if (aprvtyp == 'finpayreqgst') {
      $.ajax({
        url:"finance/gst_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finpayreqwd') {
      $.ajax({
        url:"finance/wd_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finpayreqcltn') {
      $.ajax({
        url:"finance/cltn_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finpayreqrent') {
      $.ajax({
        url:"finance/rent_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finpayreqothr') {
      $.ajax({
        url:"finance/othr_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finpayreqoptr') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/optr_payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finholdreqoptr') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/optr_payaprvl_hold.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finholdreqtrns') {
      $.ajax({
        url:"finance/trns_holdaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finholdreqgst') {
      $.ajax({
        url:"finance/gst_holdaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finholdreqwd') {
      $.ajax({
        url:"finance/wd_holdaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finholdreqcltn') {
      $.ajax({
        url:"finance/cltn_holdaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finholdreqrent') {
      $.ajax({
        url:"finance/rent_holdaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finholdreqothr') {
      $.ajax({
        url:"finance/othr_holdaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'fininitialassign') {
      $.ajax({
        url:"finance/payment_initial_assign.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finconfirmation') {
      $.ajax({
        url:"finance/payment_confirmation.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    //payment request end by gayatri
    else if (aprvtyp == 'fin_work_process') {
      $.ajax({
        url:"finance/finwork_cap_process.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'debitnt') {
      $.ajax({
        url:"finance/pend_debitnotes.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    else if (aprvtyp == 'creditnt') {
      $.ajax({
        url:"finance/pend_creditnotes.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
     // beneficiary pending approvals
    else if (aprvtyp == 'penbenefi') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/benificiary/benefi_penapproval.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
     else if (aprvtyp == 'pfrreportpend') { 
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/PFR_Report/pfr_pendingapproval.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }  
    else if (aprvtyp == 'supinvreportpend') {  
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/supiinv_pendingapproval.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'jobcrlimitreport') {  
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/CreditLimit/JoCrlimitPendinglist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // Sreedhar newly added Project credit limit section
    else if (aprvtyp == 'projectCrLimit') {  
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/CreditLimit/pendingProjCrLim.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'TransportInv') { 
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/TransportInvoice/TnansportInvProcessing.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }else if (aprvtyp == 'AdjustmentInv') { 
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/AdjustmentInvoice/AdjustmentInvProcessing.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // Puja newly added by Supplier credit limit section
    else if (aprvtyp == 'supplierCrLimit') {  
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/CreditLimit/SupplierCrLimit_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //Finance section end =======================
    //===============expense module==================
    else if (aprvtyp == 'pnd_expjrent') { //count pending expense journal entry
      $.ajax({
        url:"finance/journalrequest.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'rchkpnd_expjrent') { //count pending expense journal entry
      $.ajax({
        url:"finance/recheckjournal.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    /*else if (aprvtyp == 'pnd_exppmt') { //for individual payment pending by payment range
      var status="pending";
      $.ajax({
        url:"finance/exp_amounts.php",
        data:{sts:status},
        type:'POST',
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }*/

    else if (aprvtyp == 'pnd_exppmt') { //for only pending payment
      var status="pending";
      var amntrng=0;
      $.ajax({
        url:"finance/exp_payments.php",
        data:{stat:status, atrg:amntrng},
        type:'POST',
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'pnd_expbill') { //for expense or local supplier bill
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/pend_exp_bills.php",
        type:'POST',
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'hold_exppmt') { //count pending expense payment
      var status="holdobj";
      $.ajax({
        url:"finance/exp_amounts.php",
        data:{sts:status},
        type:'POST',
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    else if(aprvtyp == 'paymnt_req_by_me'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/expense/paymnt_req_by_me.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
      }
      else if(aprvtyp == 'infra_payment_req'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/expense/infrapayment/infra_payment_req.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
      }
    
    //===============expense module==================
      
      else if (aprvtyp == 'limit_sanc') {
        $.ajax({
          url:"finance/limit_sanction.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
          }
        });
      }
      
      else if (aprvtyp == 'cheque_req') {
        $.ajax({
          url:"finance/cheque_req.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
          }
        });
      }

   

    else if (aprvtyp == 'finchqreq') {
      $.ajax({
        url:"cheqrequests.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finchqentry') {
      $.ajax({
        url:"issuedcheques.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finchqasgn') {
      $.ajax({
        url:"assignedcheques.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finchqbkentry') {
      $.ajax({
        url:"finance/chequebooks.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finrejchqbk') {
      $.ajax({
        url:"finance/rejchequebooks.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //--- lc processing section  start
    else if (aprvtyp == 'finlcreq') {
      $.ajax({
        url:"lcrequests.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finlcentry') {
      $.ajax({
        url:"lcentries.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'fin_lcDiscountinReq') { //LC Discounting by Puja 
      $.ajax({
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/lc_processing/lc_discounting_reqApvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finance_banktransaction') { 
      $.ajax({
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/transactionupload/bank_transaction_upload.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //---lc processing section  End
    //Term Loan Block coded by Amit
    else if (aprvtyp == 'pending_TermLoan') {
      $.ajax({
        url:"finance/pendingtermloan.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    // Add Operator coded by Amit
    else if (aprvtyp == 'pending_Add_Optr'){
      $.ajax({
        url:"finance/pendingaddoperator.php",
        success:function(result) {
          console.log(result);
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    // Operator Rate coded by Amit
    else if (aprvtyp == 'pending_Optr_Rate') {
      $.ajax({
        url:"finance/pendingoperatorrate.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'my_pending'){
    $.ajax({
        url:"finance/charity/charity_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
    // Finance End
    //rent section 
    else if (aprvtyp == 'rentreq') {
      $.ajax({
        url:"rent/rent.php?type=rent_request",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'rentdtls') {
      $.ajax({
        url:"rent/rent_details.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //rent end
    //Hitomi section 
    else if (aprvtyp == 'hitomitome') {
      $.ajax({
        url:"hitomi/hitomi.php?type=hitomitome",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'hitomibyme') {
      $.ajax({
        url:"hitomi/hitomi.php?type=hitomibyme",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'finalcompletebyme'){
      $.ajax({
        url:"hitomi/hitomi.php?type=finalcompletebyme",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //Hitomi end
    //fooding section

    else if(aprvtyp == 'fooding_pending'){
      $.ajax({
        url:"finance/fooding/fooding_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //fooding section
    // Start of bankingapproval
    else if (aprvtyp == 'finance_payreq') {
        $.ajax({
          url:"finance/finance_payreq.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
          }
        });
      }
    else if (aprvtyp == 'expense_payreq') {
        $.ajax({
          url:"finance/expense_payreq.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
          }
        });
      }
      // End of bankingapproval
      //Grouping start
      else if(aprvtyp == 'mnghead'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/finance/grouping/mng_head.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
      }
      else if(aprvtyp == 'mnggroup'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/finance/grouping/mng_group.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
      }
      else if(aprvtyp == 'mngsubgroup'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/finance/grouping/mng_subgroup.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
      }
      else if(aprvtyp == 'mngtype'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/finance/grouping/mng_type.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
      }
      else if(aprvtyp == 'mngsubtype'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/finance/grouping/mng_subtype.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
      }
      //grouping end
      
     //salesdpr Starts Here..
       else if(aprvtyp == 'myalldprsale'){
        $.ajax({
        url:"maintenance/sales_dpr.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
            }
          });
        }
          else if(aprvtyp == 'specialcasedprprblm'){
           $.ajax({
           url:"<?php echo SITE_URL; ?>/basic/approvals/maintenance/special_case_dpr_problem.php",
           success:function(result) {
             var res = $.trim(result);
             $("#aprvSection").html(res);
               }
             });
           }
         //salesdpr Ends Here..
          //salesdpr Starts Here..
       else if(aprvtyp == 'myalldprspecialcase'){
        $.ajax({
        url:"maintenance/DPR_special_case_pending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
            }
          });
        }
         //salesdpr Ends Here..
    //resco section ===========================
      else if(aprvtyp == 'resdpr'){
          $.ajax({
             data:{'types':aprvtyp},
             type:'post',
             url:"<?php echo SITE_URL; ?>/basic/approvals/resco/resdpr_pending.php",
             success:function(result) {
             var res = $.trim(result);
             $("#aprvSection").html(res);
              }
          });
         }

    else if(aprvtyp == 'procmntreq')
    {
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/resco/resco_procmntreq.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'val_tn')
    {
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/resco/resco_value_atn.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'add_unt')
    {
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/resco/resco_add_unt.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'device_dtls')
    {
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/resco/resco_device_dtls.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'compnetnt_dtls')
    {
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/resco/resco_compnent_dtls.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'bill_dtls')
    {
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/resco/resco_bill_dtls.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'clint_dtls')
    {
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/resco/resco_client_dtls.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // resco end
    //===========DD CRM Start ============
    //-- change distributer
    else if (aprvtyp == 'ddcrmChngDistribtr') {
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/mng_changeDistributr/chngDistibrReq_apvr_list.php",
            success:function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
                //$("#aprvtypes").html('');
            }
        });
    }
    //-- change distributer Bulk
    else if (aprvtyp == 'ddcrmChngDistribtrBulk') {
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/mng_changeDistributr/chngDistrbtrBulk_apvr_list.php",
            success:function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
                //$("#aprvtypes").html('');
            }
        });
    }
    //- price list , x-price list and material category
    else if (aprvtyp == 'crmexpricelist') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/pricelist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
          $("#aprvtypes").html('');
        }
      });
    }
    else if (aprvtyp == 'spclcrmexpricelist') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/specialpricelist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
          $("#aprvtypes").html('');
        }
      });
    }
    else if (aprvtyp == 'forcrmexpricelist') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/forpricelist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
          $("#aprvtypes").html('');
        }
      });
    }
    else if (aprvtyp == 'matcatlist') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/matcatlist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
          $("#aprvtypes").html('');
        }
      });
    }
   else if (aprvtyp == 'discountlist') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/discountlist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
          $("#aprvtypes").html('');
        }
      });
    }
    else if (aprvtyp == 'collectionlist') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/collectionlist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
          $("#aprvtypes").html('');
        }
      });
    }
    //-- Quotation
    else if (aprvtyp == 'ddcrmQuotion') {
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/ddcrm/mng_quotation/quotation_apvr_list.php",
            success:function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
                //$("#aprvtypes").html('');
            }
        });
    }
    //==========DD CRM end ===========
    
    // Collection Start
   
    else if (aprvtyp == 'billpend_PI') {
     $.ajax({
       url:"<?php echo SITE_URL; ?>/basic/approvals/collection/bill_list_approve.php",
       success:function(result) {
         var res = $.trim(result);
         $("#aprvSection").html(res);
       }
     });
    }
    else if (aprvtyp == 'billpend_EI') {
     $.ajax({
       url:"<?php echo SITE_URL; ?>/basic/approvals/collection/EI_list.php",
       success:function(result) {
         var res = $.trim(result);
         $("#aprvSection").html(res);
       }
     });
    }
    else if (aprvtyp == 'billpend_dir_PI') {
     $.ajax({
       url:"<?php echo SITE_URL; ?>/basic/approvals/collection/direct_pi_list.php",
       success:function(result) {
         var res = $.trim(result);
         $("#aprvSection").html(res);
       }
     });
    }
    else if (aprvtyp == 'billpend_dir_EI') {
     $.ajax({
       url:"<?php echo SITE_URL; ?>/basic/approvals/collection/direct_ei_list.php",
       success:function(result) {
         var res = $.trim(result);
         $("#aprvSection").html(res);
       }
     });
    }
    else if (aprvtyp == 'ded_map_EI_pend') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/collection/deduction_mapping_EI.php",
        success:function(result) {
        var res = $.trim(result);
        $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'bill_followup_pend') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/collection/bill_followup_atch.php",
        success:function(result) {
        var res = $.trim(result);
        $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'mailed_inf_pend') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/collection/get_mailed_inf.php",
        success:function(result) {
        var res = $.trim(result);
        $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'cmcbillpend') {
     $.ajax({
       url:"<?php echo SITE_URL; ?>/basic/approvals/collection/cmcbilldetails.php",
       success:function(result) {
         var res = $.trim(result);
         $("#aprvSection").html(res);
       }
     });
    }
    else if (aprvtyp == 'cmcbillpend_ei') {
     $.ajax({
       url:"<?php echo SITE_URL; ?>/basic/approvals/collection/cmcbilldetails_ei.php",
       success:function(result) {
         var res = $.trim(result);
         $("#aprvSection").html(res);
       }
     });
    }
    else if (aprvtyp == 'coldpr') {
     $.ajax({
       url:"<?php echo SITE_URL; ?>/basic/approvals/collection/collectiondpr_pending.php",
       success:function(result) {
         var res = $.trim(result);
         $("#aprvSection").html(res);
       }
     });
    }
    else if (aprvtyp == 'colldprprblm') {
     $.ajax({
       url:"<?php echo SITE_URL; ?>/basic/approvals/collection/collectiondpr_prblm_pending.php",
       success:function(result) {
         var res = $.trim(result);
         $("#aprvSection").html(res);
       }
     });
    }
    
    
    // Collection End
    // Sreedhar code for the New operator get page\
    else if (aprvtyp == 'NewOperator') {
      $.ajax({
        url:"finance/NewOperator/pendingNewOperator.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // End of the code for New-Operator get page by Sreedhar
    
    // sreedhar code for the target vs achievement page ....
    else if (aprvtyp == 'tarpenrequst') {
      $.ajax({
        url:"targetPending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'achpenrequst') {
      $.ajax({
        url:"achPending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // sreedhar code end hear for the target vs achievement page ...
    // general approval STARTS gHere ...
    else if (aprvtyp == 'pendgenaprvl') {
      $.ajax({
        url:"gen_aprvl/pending_gen_aprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // general approval ENDS gHere ...
    // IT Development STARTS gHere ...
    else if (aprvtyp == 'pendcomplain') {
      $.ajax({
        url:"it_development/erp_complain/not_assign_complain.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendmycomplain') {
      $.ajax({
        url:"it_development/erp_complain/my_complain.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendverifycomplain') {
      $.ajax({
        url:"it_development/erp_complain/pending_verification.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendbackend') {
      $.ajax({
        url:"it_development/backend_change/not_assign_backend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendaprvlbackend') {
      $.ajax({
        url:"it_development/backend_change/aprvl_backend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendmybackend') {
      $.ajax({
        url:"it_development/backend_change/my_backend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendverifybackend') {
      $.ajax({
        url:"it_development/backend_change/pending_verify_backend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendright') {
      $.ajax({
        url:"it_development/right_change/not_assign_right.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendaprvlright') {
      $.ajax({
        url:"it_development/right_change/aprvl_right.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendmyright') {
      $.ajax({
        url:"it_development/right_change/my_right_request.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendverifyright') {
      $.ajax({
        url:"it_development/right_change/pending_verify_right.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'penderptable') {
      $.ajax({
        url:"it_development/erp_table/pending_erp_table.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'reporterpend') {
      $.ajax({
        url:"it_development/task_module/reporter_pend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'coorpend') {
      $.ajax({
        url:"it_development/task_module/coordinator_pend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'testerpend') {
      $.ajax({
        url:"it_development/task_module/tester_pend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // IT Development ENDS gHere ...
    //arrear master pending approval code by chinmayee
    else if (aprvtyp == 'pendarrear') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/arrear_mstr/arrearmstr.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //arrear master code ends here
    //manage godown
    // else if (aprvtyp == 'pendgodown') {
    //   $.ajax({
    //     url:"<?php echo SITE_URL; ?>/basic/approvals/project/godown_mstr/pending_godown.php",
    //     success:function(result) {
    //       var res = $.trim(result);
    //       $("#aprvSection").html(res);
    //     }
    //   });
    // }
    //manage godown
    
    //---------HR SECTION START.
    else if (aprvtyp == 'loanadvap') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/loan/loan_apply_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'salaryadvap') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/salaryadv.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'assetfinc') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/assetfinc.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'othrdducap') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/othrdduc.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'appleave') {
      $.ajax({
        //url:"<?php //echo SITE_URL; ?>/basic/approvals/hr/appliedleave.php",
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/leave/leave_apply_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'cancelleave') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/leave/leave_cancel_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'attendanceapp'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/manual_pending_approval.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    } else if(aprvtyp == 'mnufattendanceapp'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/mnufattendanceapply.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    } else if(aprvtyp == 'attproapp'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/mngattendanceprocessing.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
      else if(aprvtyp == 'resignationapp'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/resignation.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        
        }

    //ADDED BY SMITA...START
  else if(aprvtyp == 'od1'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/mngoutstation.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
  else if(aprvtyp == 'outod1'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/mngoutod.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }   
  else if(aprvtyp == 'odleave1'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/mngoutstationleave.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
   else if(aprvtyp == 'odleavehr1'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/mngoutstationleavehr.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    else if(aprvtyp == 'manpreq1'){ 
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/manpowereqaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      }); 
    }
      else if(aprvtyp == 'cancelmanpreq1'){ 
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/cancelmanpowereqaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      }); 
    }

    else if(aprvtyp == 'jobdes1'){ 
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/jobdes_1.php",
        success:function(result) {
            console.log('result :- '+result);
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if(aprvtyp == 'onboarding1'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/onboarding_pend/onboarding_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }
    else if(aprvtyp == 'docverify1'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/doc_verification/doc_verification_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }

    else if(aprvtyp == 'lvassign1'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/lvassignaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }

    else if(aprvtyp == 'promotion1'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/promotion1.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }

    else if(aprvtyp == 'increment1'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/increment1.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }

    else if(aprvtyp == 'transfer1'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/transfer1.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });       
    }

    else if(aprvtyp == 'taxdeduct1'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/taxdeduct1.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }

    else if(aprvtyp == 'salproc'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/mngsalaryprocessing.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }     
    else if(aprvtyp == 'salarrearpro'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/hr/salary_arrear/mngempsalaryarrearreport.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }     
    //ADDED BY SMITA...END  

    else if(aprvtyp == 'fullnfinal1'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/fullnfinal1.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });   
    }
    else if (aprvtyp == 'arrearatt') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/arrear/arrearatt.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    //--------------------------BY CHINMAYEE---------------------------------
    else if (aprvtyp == 'wfhap') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/wfh/wfhlist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'wfhrecap') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/wfh/wfhreclist.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    else if (aprvtyp == 'dpr_allData') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/dpr_all/dpr_all.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    else if (aprvtyp == 'dpr_relaxAprove') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/dpr_relax/dpr_relax_approve_pending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'dpr_relaCanel') {
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/master/dpr_relax/dpr_relax_cancel_pending.php",
            success:function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
            }
        });
    }
    //---  Legal Module Start---
       //- create party
    else if (aprvtyp == 'crt_prty') {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/master/legal/create_party/pending_party_type.php",
            success: function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
            }
        });
    }
       //-- create court--
    else if (aprvtyp == 'crt_court') {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/master/legal/create_court/pending_court_type.php",
            success: function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
            }
        });
    }
       //-- create lawyer--
    else if (aprvtyp == 'crt_lawyr') {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/master/legal/create_lawyer/pending_lwyr_type.php",
            success: function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
            }
         });
    }
      //-- create case--
    else if (aprvtyp == 'crt_case') {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/master/legal/create_case/create_case_pending.php",
            success: function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
            }
         });
    }
        //---- create witness--
    else if (aprvtyp == 'crt_wtnss') {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/master/legal/create_witness/pending_wtnss_type.php",
            success: function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
            }
        });
    }
    
    //---Legal Module End ----
    
    else if (aprvtyp == 'bonusData') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/bonus/bonus_pending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    //---------HR SECTION Ends 

    //Tender Start
    else if (aprvtyp == 'tendsearchreqall') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/tender/tendsearchaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'tendtechbidreqall') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/tender/tendtechbidaprvl.php",
        success:function(result) {
        var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'tendcostreqall') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/tender/tendcostaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'tendtestreqall') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/tender/tendtestaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'tendorderentry') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/tender/oderentryapproval.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //---------Tender SECTION Ends

    //NBI Start
    else if (aprvtyp == 'nbisearchreqall') {
      $.ajax({
        url:"nbi/nbisearchaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'nbitechbidreqall') {
      $.ajax({
        url:"nbi/nbitechbidaprvl.php",
        success:function(result) {
        var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'nbicostreqall') {
      $.ajax({
        url:"nbi/nbicostaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'nbitestreqall') {
      $.ajax({
        url:"nbi/nbitestaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //---------NBI SECTION Ends

    
    //Purchase Start
    else if (aprvtyp == 'purratereqall') {
      $.ajax({
        url:"purchase/purrateaprvl.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'purratereqrechk') {
      $.ajax({
        url:"purchase/purraterechk.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'purcsreqall') {
      $.ajax({
        url:"purchase/purcsaprvl.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
        var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'purcsreqrechk') {
      $.ajax({
        url:"purchase/purcsrechk.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
        var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    else if (aprvtyp == 'poacceptancereqall') {
      $.ajax({
        url:"purchase/purpoacceptanceaprvl.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'potermreqall') {
      $.ajax({
        url:"purchase/purpotermaprvl.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'potermreqrechk') {
      $.ajax({
        url:"purchase/purpotermrechk.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'mrnreqall') {
      $.ajax({
        url:"purchase/purmrnaprvl.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'mrnreqrechk') {
      $.ajax({
        url:"purchase/purmrnrechk.php",
        beforeSend: function () {
            $("#aprvSection").html('<h4 class="text-center text-danger">Loading...</h4>');
         },
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    else if (aprvtyp == 'vendorassnall') {
      $.ajax({
        url:"<?php echo SITE_URL;?>/basic/purchase/panel/vendor_assessment/pending_aprvl_vendor_assessment.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    //CRMWTP SECTION START

    else if(aprvtyp == 'so_pending'){
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/crmwtp/so_details.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if(aprvtyp == 'collctn_pending'){
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/crmwtp/collection/collection_pending_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      }); 
    }

    else if(aprvtyp == 'do_pending'){
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/crmwtp/do_details/do_details.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }

    else if(aprvtyp == 'dsptch_pending'){
      $.ajax({
        data:{'types':aprvtyp},
        type:'post',
        // url:"<?php //echo SITE_URL; ?>/basic/approvals/crmwtp/dispatch_details.php",
        url:"<?php echo SITE_URL; ?>/basic/approvals/crmwtp/do_factory/invoice_details.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      }); 
    }
    else if(aprvtyp == 'additionalinvoice_pending'){
        $.ajax({
            data:{'types':aprvtyp},
            type:'post',
            url:"<?php echo SITE_URL; ?>/basic/approvals/crmwtp/additional_invoice.php",
            success:function(result) {
              var res = $.trim(result);
              $("#aprvSection").html(res);
            }
          });
      }
     

    //CRMWTP SECTION END
    //letter start
    else if(aprvtyp == 'hrapprpage'){
      $.ajax({
        url:"letter/hr_letter.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }

    else if(aprvtyp == 'otherapprpage'){
      $.ajax({
        url:"letter/other_letter.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }

    else if(aprvtyp == 'recvltrcomplt'){
      $.ajax({
        url:"letter/recvltrcomplt.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      }); 
    }

    //letter end
    //letter Master start
    else if(aprvtyp == 'ltrsender'){
      $.ajax({
        url:"letter/ltrsender.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if(aprvtyp == 'ltrapprover'){
      $.ajax({
        url:"letter/ltrapprover.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }

    else if(aprvtyp == 'ltrsignatory'){
      $.ajax({
        url:"letter/ltrsignatory.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      }); 
    }

    else if(aprvtyp == 'ltrassigner'){
      $.ajax({
        url:"letter/ltrassigner.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      }); 
    }

    else if(aprvtyp == 'libcustodian'){
      $.ajax({
        url:"letter/libcustodian.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    //letter Master end
    //  Project Mster start

    else if(aprvtyp == 'categoryms'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_category/mngcategory.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'subcategoryms'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_category/mngsubcategory.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'groupms'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_group/mng_group.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'subgroupms'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_group/mngsubgroup.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'materialms'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_material/mngmngmaterial.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
    //Manage Project Master start by puja verma
    else if (aprvtyp == 'pendingproject') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/project_apvl/project_pendingapvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // Manage Sub Project Master start by puja verma
    else if (aprvtyp == 'pendingsubproject') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/project_apvl/subproject_pendingapvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'pendgodown') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/godown_mstr/pending_godown.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    //  Project Mster End
      
    // Manage Local Supplier Created by Chetan
    else if(aprvtyp == 'local_supplier'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/local_supplier/mnglclsuplr.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
    // Manage Local Supplier End
    // Manage location Created by Chetan
    else if(aprvtyp == 'mngstate'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_location/mange_state.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
    else if(aprvtyp == 'mngdistrict'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_location/mange_district.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'mngblock'){
        $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_location/mange_block.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'mnggrnpyt'){
        $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_location/mange_grampanchayat.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'mngvillage'){
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_location/manage_village.php",
            success:function(result) {
              var res = $.trim(result);
              $("#aprvSection").html(res);
               }
              });
            }
        
        
            else if(aprvtyp == 'mnghabitat'){
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_location/manage_habitat.php",
            success:function(result) {
              var res = $.trim(result);
              $("#aprvSection").html(res);
               }
              });
            }
    
    // Manage Location End
        //---------project
    //Manage Organisation start

    else if(aprvtyp == 'mngorg'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/mngorganization/mngorg.php",
        success:function(result){          
          var res = $.trim(result);          
          $("#aprvSection").html(res);
        }
      })
    }
    

    //---------Master HR SECTION  Start
    else if(aprvtyp == 'mngplace'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_place/approval_mang_place.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        
     else if(aprvtyp == 'holiday'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/holiday_master/holiday_master.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'addholiday'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/holiday_master/additional_holiday_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        }
        else if(aprvtyp == 'role_resp'){
            $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/master/role_resp/role_resp.php",
            success:function(result) {
              var res = $.trim(result);
              $("#aprvSection").html(res);
               }
              });
            }
        else if(aprvtyp == 'editrole_resp'){
            $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/master/role_resp/edit_role_resp.php",
            success:function(result) {
              var res = $.trim(result);
              $("#aprvSection").html(res);
               }
              });
            }
        else if(aprvtyp == 'mng_dep'){
            $.ajax({
                url:"<?php echo SITE_URL; ?>/basic/approvals/master/department/department_approval.php",
                success:function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
                    }
                });
            }
            
        else if(aprvtyp == 'mstrbonus'){
            $.ajax({
                url:"<?php echo SITE_URL; ?>/basic/approvals/master/bonus/bonus_pending.php",
                success:function(result) {
                    var res = $.trim(result);
                    $("#aprvSection").html(res);
                }
            });
        }
        else if(aprvtyp == 'dpr_relax'){
            $.ajax({
                url:"<?php echo SITE_URL; ?>/basic/approvals/master/bonus/bonus_pending.php",
                success:function(result) {
                    var res = $.trim(result);
                    $("#aprvSection").html(res);
                }
            });
        }
        else if(aprvtyp == 'mstrweekoff'){
            $.ajax({
                url:"<?php echo SITE_URL; ?>/basic/approvals/master/week_off/weekoff_approve_pending.php",
                success:function(result) {
                    var res = $.trim(result);
                    $("#aprvSection").html(res);
                }
            });
        }
        
    //---------Master HR SECTION  End


    //manage bank Start
    else if (aprvtyp ==='mngbank'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manageBank/mng_bankname.php",
        success:function(result){
        //  alert (result);
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      })
    }
    //End of Manage Bank SECTION 
 else if(aprvtyp == 'bomapprovals'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/bomapprovals.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
  else if(aprvtyp == 'venass'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/vendassign.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
        
else if(aprvtyp == 'ordersa'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mng_orderreciptUpdt/mng_orderRecipt_list.php",
        success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
        }
     });
        
}
///== order Receipt Update =====
else if(aprvtyp == 'mng_ordeReciptupdt'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mng_orderreciptUpdt/mng_orderReciptUpdt.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
    });
        
}
 else if(aprvtyp == 'joborereqcan'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/jobcanpend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }

     else if(aprvtyp == 'localpurchase'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/local_purchase.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }

    else if(aprvtyp == 'joborereq'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/jobpend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    else if(aprvtyp == 'drawing'){ 
    $.ajax({
      data:{'types':aprvtyp},
            type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/draw_approval.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    else if(aprvtyp == 'joborereqrecheck'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/job_ord_rechk.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
     else if(aprvtyp == 'bmsapproval'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/bms.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    
    else if(aprvtyp == 'subbmsapproval'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/subbms.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    else if(aprvtyp == 'epcreq'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mng_Epc_Office_req/mng_Epc_ReqAppvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    else if(aprvtyp == 'offireq'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mng_Epc_Office_req/mng_office_ReqAppvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
     else if(aprvtyp == 'vrreqapp'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/vrreqapp.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    
     else if(aprvtyp == 'adtnlvrreqapp'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/adtnlvrreqapp.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
     else if(aprvtyp == 'rglrvrreqapp'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/rglrvrreqapp.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    else if(aprvtyp == 'venapp'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/vendorapp.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
    else if(aprvtyp == 'supapp'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/supplyapp.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
    else if(aprvtyp == 'empapp'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/employeeapp.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
    else if(aprvtyp == 'othapp'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/otherapp.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
     else if(aprvtyp == 'villqtyreq'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/villqty_pend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
    //--project valuation -27-08-2024 by puja
    else if(aprvtyp == 'prjvalreq'){ 
    $.ajax({
        //url:"<?php echo SITE_URL; ?>/basic/approvals/project/prjvalu_pend.php",
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mng_prjValuation/prj_valuation_list.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
    else if(aprvtyp == 'mat_intreq'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/matintreq_pend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
    else if(aprvtyp == 'mat_issue'){ 
    $.ajax({
      data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mat_issue_pend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
     else if(aprvtyp == 'matrtn_godown'){ 
    $.ajax({
       data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mat_rtn_godown.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
     else if(aprvtyp == 'matrtn_sup'){ 
    $.ajax({
      data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mat_rtn_supplier.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
     else if(aprvtyp == 'matstore_dispatch'){ 
    $.ajax({
       data:{'types':aprvtyp},
        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/mat_store_dispatch.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });  
    }
    else if(aprvtyp == 'projdpr'){
        $.ajax({
           data:{'types':aprvtyp},

        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/projectdpr_pending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
        }
    //     else if(aprvtyp == 'w_p_rep'){ 

    // $.ajax({
    //   data:{'types':aprvtyp},
    //   type:'post',
    //     url:"<?php echo SITE_URL; ?>/basic/approvals/project/dpr_approve_wpr.php",

    //     success:function(result) {

    //       var res = $.trim(result);

    //       $("#aprvSection").html(res);

    //     }

    //   });

        

    // }
         else if(aprvtyp == 'projadj'){
        $.ajax({
           data:{'types':aprvtyp},

        type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/additional_work_update_pending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
        }
    //--project SECTION Ends  
    else if(aprvtyp == 'pending_customers'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/customer/mngcustomer.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
            }
          });
        }
        else if(aprvtyp == 'pending_crdtrsupplier'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/creditor/mng_crdtr_supplier.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
            }
          });
        }
         //  Added by rakesh dash on dt: 12/08/24
        else if (aprvtyp == 'pending_policy') {
          $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/master/policy_master/all_policy_type.php",
            success: function(result) {
              var res = $.trim(result);
              $("#aprvSection").html(res);
            }
          });
        }
        // end of code by rakesh dash
    
        //  Added by rakesh dash on dt: 12/08/24
        else if (aprvtyp == 'pending_quality') {
          $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/master/quality_master/all_quality_type.php",
            success: function(result) {
              var res = $.trim(result);
              $("#aprvSection").html(res);
            }
          });
        }
        // end of code by rakesh dash
        else if(aprvtyp == 'pending_crdtrvendor'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/creditor/mng_crdtr_vendor.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
            }
          });
        }
        else if(aprvtyp == 'pending_crdtrtransport'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/creditor/mng_crdtr_transport.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
            }
          });
        }
        else if(aprvtyp == 'pending_crdtrother'){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/creditor/mng_crdtr_other.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
            }
          });
        }
 
      //Added By Gayatri : Security Section
    else if (aprvtyp == 'finfd') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/finance_securitydetails.php?type=FD",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finbg') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/bg_processing/allbg.php?type=BG",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'findd') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/finance_securitydetails.php?type=DD",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finemd') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/emd_processing/allemd.php?type=EMD",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    /*else if (aprvtyp == 'fincpbg') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/finance_securitydetails.php?type=CPBG",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    
    else if (aprvtyp == 'finspbg') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/finance_securitydetails.php?type=SPBG",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }*/
    //- rakesh 24-07-2024
    //  Added by rakesh dash on dt: 06/09/24
    else if (aprvtyp == 'pending_penalty') {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/approvals/penalty/all_penalty_type.php",
        success: function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // end of code by rakesh dash

    //  Added by rakesh dash on dt: 06/09/24
    else if (aprvtyp == 'pending_wvoff') {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/approvals/waveoff/all_wvoff_list.php",
        success: function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'mng_depn_mstr'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/insurance/mng_dependent_mstr.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
    }
    else if(aprvtyp == 'mnghealth_insurance'){
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/approvals/insurance/health_insurance.php",
          success:function(result) {
            var res = $.trim(result);
            $("#aprvSection").html(res);
            }
        });
      }
    //meeting Schedule
    else if(aprvtyp == 'mng_schlmeet'){
       $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/meeting/schedule_meeting.php",
            success:function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
             }
         });
     }
    else if (aprvtyp == 'fincpbg') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/cpbg_processing/allcpbg.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finspbg') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/spbg_processing/allspbg.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'finaps') {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/approvals/finance/finance_securitydetails.php?type=finaps",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //end security
    // start of RXIL
    else if(aprvtyp == 'banklimit_pending'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/RXIL/pending_bnk_limit.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if(aprvtyp == 'financer_pending'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/RXIL/pending_financer.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    

    else if(aprvtyp == 'discount_pending'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/RXIL/pending_discounting.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if(aprvtyp == 'bnkupdate_pending'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/RXIL/pending_bnkupdate.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
  // end of RXIL

    //Matser Module section 
    else if (aprvtyp == 'pendbnkacc') {
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/master/mng_bank_accnum/mng_bnkaccnum_list.php",
            success:function(result) {
                var res = $.trim(result);
                $("#aprvSection").html(res);
            }
        });
    }
    //Matser Module section
    //Maintenance Starts Here..
      else if(aprvtyp == 'procreqmntnc'){
        $.ajax({
        url:"maintenance/pr_approval.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
        }
         else if(aprvtyp == 'cmcdpr'){
        $.ajax({
        url:"maintenance/maindpr_pending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
        }
      //Maintenance Ends Here..
      
      // Telecaller start
      else if (aprvtyp == 'telecaller_request') {
      $.ajax({
        url:"telecaller/officer_approve.php",
        success:function(result) {
      var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    } 
    else if (aprvtyp == 'pendMeeting') {
              $.ajax({
                url:"<?php echo SITE_URL; ?>/basic/master/meeting/pending_meeting_approval.php",
                success:function(result) {
                  var res = $.trim(result);
                  $("#aprvSection").html(res);
                  $("#aprvtypes").html('');
                }
              });
            }
    // Telecaller end
  }
  
</script>

<!-- End of Fetching of Approval Section (Pages) -->
<?php if(isset($_SESSION['ltypes'])) { ?>
      <script type="text/javascript">
        $(document).ready(function(){
          var ltypes='<?php echo $_SESSION['ltypes']; ?>';
          //alert(ltypes);
          $('a[href="#'+ltypes+'"]').click();
        //getAprvlPage(ltypes);
          
         });
      </script>
      
    <?php } ?>
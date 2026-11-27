<?php include("../config.php"); ?>
<?php include_once('conditionsformatrix.php');
require_once('../approvalmatrixfunction.php');
 ?>
<?php include_once('functions.php'); ?>

<?php 
  if (isset($_POST['aprvtyps'])) {
    $aprvtyp = mysqli_real_escape_string($con, $_POST['aprvtyps']);
    $module = mysqli_real_escape_string($con, $_POST['module']);
?>
  <div class="tab-pane" id="<?php echo $aprvtyp; ?>">
    <ul class="nav nav-pills">
      <!-- Finance Section -->
      <?php if($aprvtyp == "pfrreport") { ?> 
        <li class="payreqforms" data-id="")><a href="#pfrreportpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pfrreportpend')"><span>Pending <span class="badge"><?php if(pfrtotalpending($con,$sessionid)>0)echo pfrtotalpending($con,$sessionid); ?></span></span></a></li>
      <?php }?>
      <?php if($aprvtyp == "supinvreport") { ?>
        <li class="payreqforms" data-id=""><a href="#supinvreportpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('supinvreportpend')"><span>Pending <span class="badge"><?php if(supinvtotalpending($con,$sessionid)>0)echo supinvtotalpending($con,$sessionid); ?></span></span></a></li>
      <?php }?> 
      <?php if($aprvtyp == "crlimitreport") { ?> 
        <li class="payreqforms" data-id=""><a href="#jobcrlimitreport" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('jobcrlimitreport')"><span>JO Credit Limit <span class="badge"><?php if(jobcrlimitpendcount($con,$sessionid)>0)echo jobcrlimitpendcount($con,$sessionid); ?></span></span></a></li>
      <?php }?>
     <?php
     if($aprvtyp == "finadj") { ?>
       <li class="payreqforms" data-id=""><a href="#finadjpend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finadjpend')"><span>Pending <span class="badge"><?php if(totalAdjPend($con,$sessionid)>0)echo totalAdjPend($con,$sessionid); ?></span></span></a></li>
     <?php }else if($aprvtyp == "vendinvprss") { ?>
      <li class="payreqforms" data-id=""><a href="#vendinvprsspend" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('vendinvprsspend')"><span>Pending <span class="badge"><?php if(totalVendInvPend($con,$sessionid)>0)echo totalVendInvPend($con,$sessionid); ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#vendinvprssrechk" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('vendinvprssrechk')"><span>Recheck Request <span class="badge"><?php if(totalVendInvRechkReq($con,$sessionid)>0)echo totalVendInvRechkReq($con,$sessionid); ?></span></span></a></li>
    <?php }
     if($aprvtyp == "finpay") { ?>
      <!-- <li class="payreqforms" data-id=""><a href="#finpayreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finpayreqall')">All <span class="badge"><?php // echo allPayReq($con,$sessionid); ?></span></a></li> -->
      <li class="payreqforms" data-id=""><a href="#finpayreqsplr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finpayreqsplr')"><span>Supplier <span class="badge"><?php if(splrPayReq($con,$sessionid)>0){ echo splrPayReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqvndr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finpayreqvndr')"><span>Vendor <span class="badge"><?php if(vndrPayReq($con,$sessionid)>0){ echo vndrPayReq($con,$sessionid); } ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqtrns" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finpayreqtrns')"><span>Transporter <span class="badge"><?php if(trnsPayReq($con,$sessionid)>0){ echo trnsPayReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqgst" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finpayreqgst')"><span>GST <span class="badge"><?php if(gstPayReq($con,$sessionid)>0){ echo gstPayReq($con,$sessionid); } ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqwd" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finpayreqwd')"><span>Cash Withdraw <span class="badge"><?php if(wdPayReq($con,$sessionid)>0){ echo wdPayReq($con,$sessionid); } ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqcltn" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finpayreqcltn')"><span>Collection <span class="badge"><?php if(cltnPayReq($con,$sessionid)>0){ echo cltnPayReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqrent" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finpayreqrent')"><span>Rent <span class="badge"><?php if(rentPayReq($con,$sessionid)>0){ echo rentPayReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqothr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finpayreqothr')"><span>Others <span class="badge"><?php if(othrPayReq($con,$sessionid)>0){ echo othrPayReq($con,$sessionid);} ?></span></span></a></li>
      <!-- finance payment section -->
      <!-- finance payment hold section -->
     <?php }else if($aprvtyp == "finpayhold") { ?>
      <!-- <li class="payreqforms" data-id=""><a href="#finpayreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finpayreqall')">All <span class="badge"><?php // echo allPayReq($con,$sessionid); ?></span></a></li> -->
      <li class="payreqforms" data-id=""><a href="#finholdreqsplr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqsplr')"><span>Supplier <span class="badge"><?php if(splrholdReq($con,$sessionid)>0){ echo splrholdReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finholdreqvndr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqvndr')"><span>Vendor <span class="badge"><?php if(vndrholdReq($con,$sessionid)>0){ echo vndrholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finholdreqtrns" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqtrns')"><span>Transporter <span class="badge"><?php if(trnsholdReq($con,$sessionid)>0){ echo trnsholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finholdreqgst" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqgst')"><span>GST <span class="badge"><?php if(gstholdReq($con,$sessionid)>0){ echo gstholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finholdreqwd" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqwd')"><span>Cash Withdraw <span class="badge"><?php if(wdholdReq($con,$sessionid)>0){ echo wdholdReq($con,$sessionid); }?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finholdreqcltn" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqcltn')"><span>Collection <span class="badge"><?php if(cltnholdReq($con,$sessionid)>0){ echo cltnholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finholdreqrent" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqrent')"><span>Rent <span class="badge"><?php if(rentholdReq($con,$sessionid)>0){ echo rentholdReq($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#finholdreqothr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finholdreqothr')"><span>Others <span class="badge"><?php if(othrholdReq($con,$sessionid)>0){ echo othrholdReq($con,$sessionid); }?></span></span></a></li>
    <!-- finance payment hold section end-->
    <!-- finance payment assign section -->
    <?php }else if($aprvtyp == "finpayassign") { ?>
    <li class="payreqforms" data-id=""><a href="#fininitialassign" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('fininitialassign')"><span>initial Assign <span class="badge"><?php if(paymentinitialassign($con,$sessionid)>0){ echo paymentinitialassign($con,$sessionid); }?></span></span></a></li>
    <li class="payreqforms" data-id=""><a href="#finconfirmation" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finconfirmation')"><span>Confirmation <span class="badge"><?php if(paymenticonfirmation($con,$sessionid)>0){ echo paymenticonfirmation($con,$sessionid);} ?></span></span></a></li>
    <!-- finance payment assign section end-->
    <!-- finance Fooding Rates-->
    <?php } else if($aprvtyp == "fooding") { ?>
      <li class="chqprocforms" data-id=""><a href="#fooding_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('fooding_pending')"><span>My Pending<span class="badge"><?php if(fooding($con,$sessionid)){ echo fooding($con,$sessionid);}?></span></span></a></li>
    <!-- finance Charity Rates-->
    <?php } else if($aprvtyp == "charity") { ?>
      <li class="chqprocforms" data-id=""><a href="#my_pending" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('my_pending')"><span>My Pending<span class="badge"><?php if(charity($con,$sessionid)){ echo charity($con,$sessionid);}?></span></span></a></li>
    <?php } else if($aprvtyp == "fincheque") { ?>
      <li class="chqprocforms" data-id=""><a href="#finchqreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finchqreq')"><span>Cheque Request <span class="badge"><?php if (totalChqRqst($con,$adtn)>0 ){ echo totalChqRqst($con,$sessionid); }?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="#finchqentry" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finchqentry')"><span>Cheque Entry <span class="badge"><?php if (totalChqEntry($con,$sessionid)>0 ){  echo totalChqEntry($con,$sessionid); }?></span></span></a></li>
      <li class="chqprocforms" data-id=""><a href="#finchqasgn" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finchqasgn')"><span>Cheque Assign <?php if (totalChqAsgn($con,$pndngassign_status,$recheckid)>0 ){  ?><span class="badge"><?php echo totalChqAsgn($con,$pndngassign_status,$recheckid);?><span><?php } ?></span></a></li>
      <?php if ($sessionid=="43") { ?>
       <li class="chqprocforms" data-id=""><a href="#finchqbkentry" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finchqbkentry')"><span>Cheque Book Entry <span class="badge"><?php if (totalChqbook($con,$sessionid)>0 ){ echo totalChqbook($con,$sessionid);}?><span></span></a></li>
       <li class="chqprocforms" data-id=""><a href="#finrejchqbk" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('finrejchqbk')"><span>Reject Cheque <span class="badge"><?php if (totalRejChq($con,$sessionid)>0 ){ echo totalRejChq($con,$sessionid);} ?></span></span></a></li>
      <?php } ?>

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
    else if($aprvtyp == "finlc") {  ?>
      <li class="lcprocforms" data-id=""><a href="#finlcreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finlcreq')"><span>LC Request <span class="badge"><?php echo totalLcReq($con,$sessionid); ?></span></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#finlcentry" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finlcentry')"><span>LC Entry <span class="badge"><?php echo lcEntryLive($con); ?></span></span></a></li>
      
      <!-- Term Loan by AMIT -->
      <?php } 
      else if($aprvtyp == "bankingapproval")
      {?>
        <li class="payreqforms" data-id=""><a href="#finance_payreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('finance_payreq')"><span>Finance <span class="badge"><?php if(fin_bank_approval($con,$sessionid)>0){ echo fin_bank_approval($con,$sessionid);} ?></span></span></a></li>
      <li class="payreqforms" data-id=""><a href="#expense_payreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('expense_payreq')"><span>Expense <span class="badge"><?php if(exp_bank_approval($con,$sessionid)>0){ echo exp_bank_approval($con,$sessionid); } ?></span></span></a></li>
      <?php 
      } 

      else if($aprvtyp == "term_loan")
      {?>
        <li class="lcprocforms" data-id=""><a href="#pending_TermLoan" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pending_TermLoan')"><span>Pending <span class="badge"><?php echo pendingTermLoan($con,$sessionid); ?></span></span></a></li>
      <?php 
      } 

      else if($aprvtyp == "add_Optr")
      {?>
        <li class="lcprocforms" data-id=""><a href="#pending_Add_Optr" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pending_Add_Optr')"><span>Pending <span class="badge"><?php echo pendingAddOptr($con,$sessionid); ?></span></span></a></li>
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
      <!-- Rent Start by gayatri -->
      <?php } else if($aprvtyp == "rentrequest") {  ?>
        <li class="lcprocforms" data-id=""><a href="#rentreq" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('rentreq')"><span>All <span class="badge"><?php if(totalrentReq($con,$sessionid)>0){ echo totalrentReq($con,$sessionid);} ?></span></span></a></li>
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
        <li class="lcprocforms" data-id=""><a href="#categoryms" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('categoryms')"><span>Category <span class="badge"><?php if(categoryms($con,$sessionid)>0){ echo categoryms($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#subcategoryms" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('subcategoryms')"><span>Sub Category <span class="badge"><?php if(subcategoryms($con,$sessionid)>0){ echo subcategoryms($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#groupms" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('groupms')"><span>Group <span class="badge"><?php if(groupms($con,$sessionid)>0){ echo groupms($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#subgroupms" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('subgroupms')"><span>Sub Group <span class="badge"><?php if(subgroupms($con,$sessionid)>0){ echo subgroupms($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#materialms" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('materialms')"><span>Material <span class="badge"><?php if(materiams($con,$sessionid)>0){ echo materiams($con,$sessionid);} ?></span></span></a></li>
    <li class="pendingproject" data-id=""><a href="#pendingproject" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendingproject')"><span>Project<span class="badge"><?php if(TotalPenPrjCount($con,$sessionid)>0){ echo TotalPenPrjCount($con,$sessionid);} ?></span></span></a></li>
    <li class="pendingsubproject" data-id=""><a href="#pendingsubproject" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendingsubproject')"><span>Sub Project<span class="badge"><?php if(TotalPenSubPrjCount($con,$sessionid)>0){ echo TotalPenSubPrjCount($con,$sessionid);} ?></span></span></a></li>
    <?php } else if($aprvtyp == "penbenefimstr"){ ?>
          <li class="penbenefi" data-id=""><a href="#penbenefi" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('penbenefi')"><span>Pendings<span class="badge"><?php if(TotalPenBeniCount($con,$sessionid)>0){ echo TotalPenBeniCount($con,$sessionid);} ?></span></span></a></li>
     <!------------general approval STARTS gHere--------->
    <?php } else if($aprvtyp == "generalaprvl") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendgenaprvl" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pendgenaprvl')"><span>My Pending <span class="badge"><?php if(genaprvlpend($con,$sessionid)>0){ echo genaprvlpend($con,$sessionid);} ?></span></span></a></li>

        <!------------general approval ENDS gHere--------->
    <!---------------------Arrear Master By Chinmayee------------------------------->
    <?php } else if($aprvtyp == "pendarrear") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendarrear" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pendarrear')"><span>My Pending<span class="badge"><?php if(ttlpendarrear($con,$sessionid)>0){ echo ttlpendarrear($con,$sessionid);} ?></span></span></a></li>
   <!--------------------Arrear Master Ends --------------------------------------->
   
      <!---------------------manage godown------------------------------->
    <?php } else if($aprvtyp == "godownmstr") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pendgodown" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pendgodown')"><span>My Pending<span class="badge"><?php if(ttlpendgodown($con,$sessionid)>0){ echo ttlpendgodown($con,$sessionid);} ?></span></span></a></li>
   <!--------------------manage godown --------------------------------------->

  <!-- sreedhar code for target vs achievement start form hear -->
    <?php } else if($aprvtyp == "pendtarget") { ?>
      <li class="chqprocforms" data-id=""><a href="#tarpenrequst" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('tarpenrequst')"><span>Pending <span class="badge"><?php if (totalTargetpen($con,$sessionid)>0 ){ echo totalTargetpen($con,$sessionid); }?></span></span></a></li>
    <?php } else if($aprvtyp == "pendachievement") { ?>
      <li class="chqprocforms" data-id=""><a href="#achpenrequst" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('achpenrequst')"><span>Pending <span class="badge"><?php if (totalAchpen($con,$sessionid)>0 ){ echo totalAchpen($con,$sessionid); }?></span></span></a></li>
  <!-- sreedhar code for taget vs achievement end hear -->
  <!-- Added by Rakesh Dash for manage customer on dt: 12/09/23 -->
    <?php } else if($aprvtyp == "mng_customer") { ?>
      <li class="lcprocforms" data-id=""><a href="#pending_customers" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('pending_customers')"><span>Pendings<span class="badge"><?php if(customerpendingcount($con,$sessionid)){ echo customerpendingcount($con,$sessionid); }?></span></span></a></li>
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
        <li class="lcprocforms" data-id=""><a href="#mngstate" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngstate')"><span>State <span class="badge"><?php if(mngstate($con,$sessionid)>0){ echo mngstate($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#mngdistrict" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngdistrict')"><span>District <span class="badge"><?php if(mngdistrict($con,$sessionid)>0){ echo mngdistrict($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#mngblock" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngblock')"><span>Block <span class="badge"><?php if(mngblock($con,$sessionid)>0){ echo mngblock($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#mnggrnpyt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mnggrnpyt')"><span>Gramapanchayat<span class="badge"><?php if(mnggrnpyt($con,$sessionid)>0){ echo mnggrnpyt($con,$sessionid);} ?></span></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#mngvillage" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngvillage')"><span>Village<span class="badge"><?php if(mngvillage($con,$sessionid)>0){ echo mngvillage($con,$sessionid);} ?></span></span></a></li>

    <!-- Manage Organisation started here -->
 <?php } else if($aprvtyp == "manage_organisation") {  ?>
        <li class="lcprocforms" data-id=""><a href="#mngorg" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngorg')"><span>Organisation <span class="badge"><?php if(TotalorgCount($con,$sessionid)>0){ echo TotalorgCount($con,$sessionid);} ?></span></span></a></li>
   <!-- End of manage organisation -->
   
   <!-- Manage Department started here -->
 <?php } else if($aprvtyp == "manage_department") {  ?>
        <li class="lcprocforms" data-id=""><a href="#mngdept" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngdept')"><span>Department <span class="badge"><?php if(TotalorgCount($con,$sessionid)>0){ echo TotalorgCount($con,$sessionid);} ?></span></span></a></li>
   <!-- End of manage Department -->

<!-- Manage Bank Started Here-->

<?php } else if($aprvtyp == "manage_bank") { ?>
        <li class="lcprocforms" data-id=""><a href="#mngbank" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngbank')"><span>Bank <span class="badge"><?php if(TotalbankCount($con,$sessionid)>0){ echo TotalbankCount($con,$sessionid);} ?></span></span></a></li>

<!--End of Manage bank--> 
    <!----------------Project module---------------->  
    <?php } else if($aprvtyp == "orderapp") { ?>
      <li class="ordersa" data-id=""><a href="#ordersa" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('ordersa')">Order receipt<span class="badge"><?php if(order($con)){ echo order($con); }?></span></a></li>
    <!----created by puja ----->
    <?php } else if($aprvtyp == "orderReceiptupdt") { ?>
      <li class="mng_ordeReciptupdt" data-id=""><a href="#mng_ordeReciptupdt" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('mng_ordeReciptupdt')">Order Receipt Update<span class="badge"><?php if(orderRreciptUpdate($con)){ echo orderRreciptUpdate($con); }?></span></a></li>

       <?php } else if($aprvtyp == "vendassign") { ?>
      <li class="venass" data-id=""><a href="#venass" data-toggle="pill"  class="btn btn-outline" onclick="getAprvlPage('venass')">Vender assign<span class="badge"><?php if(venderassign($con)){ echo venderassign($con); }?></span></a></li>

      <?php } else if($aprvtyp == "bomapproval") { ?>
      <li class="bomapprovals" data-id=""><a href="#bomapprovals" data-toggle="tab"  class="btn btn-outline" onclick="getAprvlPage('bomapprovals')">Bom Approval<span class="badge"><?php if(bomapproval($con)){ echo bomapproval($con); }?></span></a></li>

   <?php } else if($aprvtyp == "joreqcan") { ?>
      <li class="joborereqcan" data-id=""><a href="#joborereqcan" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('joborereqcan')">Job Order cancel<span class="badge"><?php if(job_ordercan($con)){ echo job_ordercan($con); }?></span></a></li>

      <?php } else if($aprvtyp == "joreq") { ?>
      <li class="joborereq" data-id=""><a href="#joborereq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('joborereq')"><span>Job Order Request<span class="badge"><?php if(job_order($con,$jobapp)){ echo job_order($con,$jobapp); }?></span></span></a></li>

       <?php } else if($aprvtyp == "localpurc") { ?>
      <li class="localpurchase" data-id=""><a href="#localpurchase" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('localpurchase')"><span>Local Purchase<span class="badge"><?php if(localpur($con)){ echo localpur($con); }?></span></span></a></li>

    <?php } 
     else if($aprvtyp == "draw") { ?>
      <li class="drawing" data-id=""><a href="#drawing" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('drawing')"><span>Drawing request<span class="badge"><?php if(draw($con,$drawapp)){ echo draw($con,$drawapp); }?></span></span></a></li>

    <?php }
    else if($aprvtyp == "bmsapp") { ?>
      <li class="bmsapproval" data-id=""><a href="#bmsapproval" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('bmsapproval')"><span>BMS<?php if(bms($con)){?><span class="badge"> <?php echo bms($con);?> </span><?php }?></span></a></li>
    <?php } else if($aprvtyp == "subbmsapp") { ?>
      <li class="subbmsapproval" data-id=""><a href="#subbmsapproval" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('subbmsapproval')"><span>SUB BMS<span class="badge"><?php if(subbms($con)){ echo subbms($con); }?></span></span></a></li>
    <?php } else if($aprvtyp == "proreq") { ?>
      <li class="epcreq" data-id=""><a href="#epcreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('epcreq')"><span>EPC Requisitions<span class="badge"><?php if(epsreq($con)){ echo epsreq($con); }?></span></span></a></li>
      <li class="offireq" data-id=""><a href="#offireq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('offireq')"><span>Office Requisitions<span class="badge"><?php if(ofcreq($con)){ echo ofcreq($con); }?></span></span></a></li>
     <?php } else if($aprvtyp == "vrreq") { ?>
      <li class="vrreqapp" data-id=""><a href="#vrreqapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('vrreqapp')"><span>Vendor Rate Request(Projectwise)<span class="badge"><?php if(vendr($con)){ echo vendr($con); }?></span></span></a></li>
    <?php } else if($aprvtyp == "adtnlvrreq") { ?>
      <li class="rglrvrreqapp" data-id=""><a href="#rglrvrreqapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('rglrvrreqapp')"><span>Vendor Rate Request(Vendorwise)<span class="badge"><?php if(rglrvendr($con)){ echo rglrvendr($con); }?></span></span></a></li>
      <li class="adtnlvrreqapp" data-id=""><a href="#adtnlvrreqapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('adtnlvrreqapp')"><span>Additional Vendor Rate Request<span class="badge"><?php if(adtnlvendr($con)){ echo adtnlvendr($con); }?></span></span></a></li>
      <?php } else if($aprvtyp == "clreq") { ?>
      <li class="venapp" data-id=""><a href="#venapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('venapp')"><span>Vendor<span class="badge"><?php if(vendorapp($con)){ echo vendorapp($con); }?></span></span></a></li>
      <li class="supapp" data-id=""><a href="#supapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('supapp')"><span>Supplier<span class="badge"><?php if(supplyapp($con)){ echo supplyapp($con); }?></span></span></a></li>
      <li class="empapp" data-id=""><a href="#empapp" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('empapp')"><span>Employee<span class="badge"><?php if(employe($con)){ echo employe($con); }?></span></span></a></li>
      <?php } else if($aprvtyp == "villqty") { ?>
      <li class="villqtyreq" data-id=""><a href="#villqtyreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('villqtyreq')"><span>Village qty Request<span class="badge"><?php if(villqty($con)){ echo villqty($con); }?></a> </span></span></li>
      <?php } else if($aprvtyp == "prjvaluation") { ?>
      <li class="prjvalreq" data-id=""><a href="#prjvalreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('prjvalreq')"><span>Valuation Request<span class="badge"><?php if(prjvaluation($con)){ echo prjvaluation($con); }?></a> </span></span></li>
      <?php } else if($aprvtyp == "matreqst") { ?>
      <li class="mat_intreq" data-id=""><a href="#mat_intreq" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('mat_intreq')"><span>Material Request<span class="badge"><?php if(matreqst($con)){ echo matreqst($con); }?></a> </span></span></li>
       <?php } else if($aprvtyp == "matissue") { ?>
      <li class="mat_issue" data-id=""><a href="#mat_issue" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('mat_issue')">Material Isuue<span class="badge"><?php if(matissue($con)){ echo matissue($con); }?></a> </span></li>
       <?php } else if($aprvtyp == "matrtngodown") { ?>
      <li class="matrtn_godown" data-id=""><a href="#matrtn_godown" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('matrtn_godown')">Material Return Godown<span class="badge"><?php if(matrtn_godown($con)){ echo matrtn_godown($con); }?></a> </span></li>
      <?php } else if($aprvtyp == "matrtnsup") { ?>
      <li class="matrtn_sup" data-id=""><a href="#matrtn_sup" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('matrtn_sup')">Material Return Supplier<span class="badge"><?php if(matrtn_sup($con)){ echo matrtn_sup($con); }?></a> </span></li>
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
      <li class="w_p_rep" data-id=""><a href="#w_p_rep" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('w_p_rep')"><span>WP REPORT<span class="badge"><?php if(wpreport($con)){ echo wpreport($con); }?></a> </span></span></li>
      <!-------------Project ends.----------------->
      
    <!----------------Master HR---------------->   
    <?php } else if($aprvtyp == "master_hr") { ?>

    <li class="lcprocforms" data-id=""><a href="#mngplace" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mngplace')"><span>Manage Location <span class="badge"><?php if(mngplace($con,$sessionid)>0){ echo mngplace($con,$sessionid);} ?></span></span></a></li>
    <li class="lcprocforms" data-id=""><a href="#holiday" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('holiday')"><span>Manage Holiday <span class="badge"><?php if(holiday($con,$sessionid)>0){ echo holiday($con,$sessionid);} ?></span></span></a></li>
    <!----------------Master HR----------------> 
 
      <!----------------HR---------------->  
      <?php }  elseif($aprvtyp == "loanadv") {  
          
        if($result[2] == 2 && $result[3] == 1) { ?>
           <li data-id=""><a href="#loanadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('loanadvap')"><span>Finance  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></span></li>
          <?php } else if($result[2] == 11) {?>
           <li data-id=""><a href="#loanadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('loanadvap')"><span>HR  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></span></li>
      
           <?php } else if($result[3] == 1) {?>
           <li data-id=""><a href="#loanadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('loanadvap')"><span>Department  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"><?php  echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm); ?></span><?php } ?></a></span></li>
    
           <?php } else if(in_array($_SESSION['ERP_SESS_ID'], $supadm)){?>
   
           <li data-id=""><a href="#loanadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('loanadvap')"><span>Super Admin  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);  ?></span><?php } ?></span></a></li>
      
      <?php } }  else if($aprvtyp == "salaryadv") { 
        if($result[2] == 2 && $result[3] == 1){ ?>
           <li data-id=""><a href="#salaryadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('salaryadvap')"><span>Finance  <?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm);  ?></span><?php }?></span></a></li>
           <?php } else if($result[2] == 11){?>
           <li data-id=""><a href="#salaryadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('salaryadvap')"><span>HR <?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm); ?></span><?php } ?></span></a></li>
           <?php } else if($result[3] == 1){?>
           <li data-id=""><a href="#salaryadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('salaryadvap')"><span>Department  <?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></span></a><</li>
           <?php } else if(in_array($_SESSION['ERP_SESS_ID'], $supadm)){?>
           <li data-id=""><a href="#salaryadvap" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('salaryadvap')"><span>Super Admin <?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></span></a></li>
     
        
      <?php } } else if($aprvtyp == "assetfin") { 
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
         <li class="" data-id=""><a href="#attendanceapp" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('attendanceapp')"><span>Attendance <?php  if(ttl_attendance($con,$depts,$h_levels,$repo_prsns,$sessionid,$ldtt)){ ?></span> <span class="badge"><?php echo ttl_attendance($con,$depts,$h_levels,$repo_prsns,$sessionid,$ldtt);  ?></span><?php } ?></a></li>
     <?php  } 
      else if($aprvtyp == "resignation") { 
        if($result[2] == "11" || $result[3] == "1"){ ?>
        <li class="" data-id=""><a href="#resignationapp" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('resignationapp')"><span>Resignation <span class="badge"><?php  echo ttl_resignation($con,$sessionid,$depts,$h_levels); ?></span></span></a></li>
     <?php } } 
     else if($aprvtyp == "attpro") { 
        ?>
        <li class="attproapp" data-id=""><a href="#attproapp" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('attproapp')"><span>Attendance Processing <?php  if(ttl_attendanceprocessing($con,$depts,$h_levels)){ ?><span class="badge"><?php  echo ttl_attendanceprocessing($con,$depts,$h_levels); ?></span><?php } ?></span></a></li>
     <?php  }
     else if($aprvtyp == "salpro") { 
        ?>
        <li class="" data-id=""><a href="#salproc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('salproc')"><span>Salary Processing <?php  if(ttl_salaryprocessing($con,$sessionid)){ ?><span class="badge"><?php  echo ttl_salaryprocessing($con,$sessionid); ?></span><?php } ?></span></a></li>
     <?php  } 
   //ADDED BY SMITA...START
   else if($aprvtyp == "od"){
    if($result[4]>0){ ?>
    <li class="" data-id=""><a href="#od1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('od1')"><span>Out of Office Duty Approval<?php  if(ttl_odaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_odaprv($con,$sessionid); ?></span><?php } ?></span></a></li> 
    <?php } 
   }
   else if($aprvtyp == "odleave"){
    if($result[4]>0){ ?>
    <li class="" data-id=""><a href="#odleave1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('odleave1')"><span>Compensatory Approval(RA)<?php  if(ttl_odleaveaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_odleaveaprv($con,$sessionid); ?></span><?php } ?></span></a></li> 
    <?php } 
        if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){ ?>
        <li class="" data-id=""><a href="#odleavehr1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('odleavehr1')"><span>Compensatory Leave Approval(HR)<?php  if(ttl_odleaveaprvhr($con,$sessionid)){ ?><span class="badge"><?php echo ttl_odleaveaprvhr($con,$sessionid); ?></span><?php } ?></span></a></li> 

    <?php }     
   }
   else if($aprvtyp == "outod"){
    if($result[4]>0){?>
    <li class="" data-id=""><a href="#outod1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('outod1')"><span>Return Post OD Approval<?php  if(ttl_outodaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_outodaprv($con,$sessionid); ?></span><?php } ?></span></a></li> 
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
    if(in_array($_SESSION['ERP_SESS_ID'], array("1","24"))){  
  ?>
   <li class="" data-id=""><a href="#onboarding1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('onboarding1')"><span>Onboarding Approval<?php  if(ttl_onboardaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_onboardaprv($con,$sessionid); ?></span><?php } ?></span></a></li>  
   <?php } 
   }
   else if($aprvtyp == "lvassign"){
    if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){   
  ?>
   <li class="" data-id=""><a href="#lvassign1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('lvassign1')"><span>Leave Assign Approval<?php  if(ttl_lvassignaprv($con,$sessionid)){ ?><span class="badge"><?php echo ttl_lvassignaprv($con,$sessionid); ?></span><?php } ?></span></a></li>  
   <?php } }
   else if($aprvtyp == "promotion"){
  if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){   
     ?>
   <li class="" data-id=""><a href="#promotion1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('promotion1')"><span>Promotion Approval(HR)<?php  if(ttl_promotion($con,$sessionid)){ ?><span class="badge"><?php echo ttl_promotion($con,$sessionid);  ?></span><?php } ?></span></a></li>
  <?php } else if($_SESSION['ERP_SESS_ID'] == '1'){ ?>
   <li class="" data-id=""><a href="#promotion1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('promotion1')"><span>Promotion Approval(SADMIN)<?php  if(ttl_promotion($con,$sessionid)){ ?><span class="badge"><?php echo ttl_promotion($con,$sessionid);  ?></span><?php } ?></span></a></li>
  <?php } } 
  
  else if($aprvtyp == "increment"){
  //if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){   
     ?>
   <li class="" data-id=""><a href="#increment1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('increment1')"><span>PTI Approval <?php  if(ttl_increment($con,$sessionid)){ ?><span class="badge"><?php echo ttl_increment($con,$sessionid);  ?></span><?php } ?></span></a></li>
  <?php //} else if($_SESSION['ERP_SESS_ID'] == '1'){ ?>
   <!--<li class="" data-id=""><a href="#increment1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('increment1')"><span>Increment Approval(SADMIN)<?php  if(ttl_increment($con,$sessionid)){ ?><span class="badge"><?php echo ttl_increment($con,$sessionid);  ?></span><?php } ?></span></a></li>-->
  <?php //} 
}
  else if($aprvtyp == "transfer"){
  if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){   
     ?>
   <li class="" data-id=""><a href="#transfer1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('transfer1')"><span>Transfer Approval(HR)<?php  if(ttl_transfer($con,$sessionid)){ ?><span class="badge"><?php echo ttl_transfer($con,$sessionid);  ?></span><?php } ?></span></a></li>
  <?php } else if($_SESSION['ERP_SESS_ID'] == '1'){ ?>
   <li class="" data-id=""><a href="#transfer1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('transfer1')"><span>Transfer Approval(SADMIN)<?php  if(ttl_transfer($con,$sessionid)){ ?><span class="badge"><?php echo ttl_transfer($con,$sessionid);  ?></span><?php } ?></span></a></li>
  <?php } }
    else if($aprvtyp == "taxdeduct"){
    if(in_array($_SESSION['ERP_SESS_ID'], array("74","312"))){   
  ?>
   <li class="" data-id=""><a href="#taxdeduct1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('taxdeduct1')"><span>Tax Deduction Approval<?php  if(ttl_taxdeduct($con,$sessionid)){ ?><span class="badge"><?php echo ttl_taxdeduct($con,$sessionid); ?></span><?php } ?></span></a></li> 
   <?php } 
      
   //ADDED BY SMITA ...END 
   }else if($aprvtyp == "fullnfinal"){
    
  ?>
   <li class="" data-id=""><a href="#fullnfinal1" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('fullnfinal1')"><span>All <?php  if(ttl_fullnfinal($con,$sessionid)){ ?><span class="badge"><?php echo ttl_fullnfinal($con,$sessionid); ?></span><?php } ?></span></a></li> 
   
    <?php }else if($aprvtyp == "arrear") { ?>
    
    <li class="" data-id=""><a href="#arrearatt" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('arrearatt')"><span> Attdance  <?php if(arrearattpending($con,$sessionid)>0){ echo '<span class="badge">'; echo arrearattpending($con,$sessionid); echo '</span>';}?></span></a></li>
    
    <!--------------------------------------wfh by chinmayee-------------------------------------->
    <?php }else if($aprvtyp == "wfh") { ?>
    
    <li class="" data-id=""><a href="#wfhap" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('wfhap')"><span>My Pending <span class="badge"> <?php if(wfhappending($con,$sessionid)>0){ echo wfhappending($con,$sessionid); }?></span></span></a></li>
<!-------------------------------End of wfh--------------------------------------------------->
<!--------------------------------------Reconcile by chinmayee-------------------------------------->
    <?php }else if($aprvtyp == "wfhreconcile") { ?>
    
    <li class="" data-id=""><a href="#wfhrecap" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('wfhrecap')"><span>Pending <span class="badge"><?php if(wfhrecappending($con,$sessionid)>0){ echo wfhrecappending($con,$sessionid); }?></span></span></a></li>
<!-------------------------------End of reconcile--------------------------------------------------->
    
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
      <li class="payreqforms" data-id=""><a href="#purratereqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('purratereqall')"><span>All </span></a></li>
    <?php } else if($aprvtyp == "purcs") { ?>        
      <li class="payreqforms" data-id=""><a href="#purcsreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('purcsreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "purpoterm") { ?>        
      <li class="payreqforms" data-id=""><a href="#potermreqall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('potermreqall')"><span>All </span></a></li>
    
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
         <li class="" data-id=""><a href="#procreqmntnc" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('procreqmntnc')"><span>Procurment Request<span class="badge"> <?php echo procrequest($con,$sessionid);?></span></span></a></li>
          <?php  }else if($aprvtyp == "maindpr"){ ?>
          <li class="coldpr" data-id=""><a href="#cmcdpr" class="btn btn-outline" data-toggle="pill" onclick="getAprvlPage('cmcdpr')" id="other"><span>Maintenance DPR <span class="badge"><?php if(maintenancedpr($con,$sessionid)>0){echo maintenancedpr($con,$sessionid);} ?></span></span></a></li>
         <!--- MAINTENANCE ENDS HERE--->
         <!------------salesdpr STARTS Here--------->
        <?php
          }
          else if($aprvtyp == "salesdpr"){ ?>
          <li class="myalldprsale" data-id=""><a href="#myalldprsale" class="btn btn-outline"   data-toggle="pill" onclick="getAprvlPage('myalldprsale')" id="other"><span>ALL DPR <span class="badge"><?php if(SALES($con,$sessionid)>0){echo SALES($con,$sessionid);} ?></span></span></a></li>
         <!------------salesdpr ENDS Here--------->
        <!------------Asset Starts Here--------->
         <?php }else if($aprvtyp == "assetitemreq"){ ?>
        
         <li class="" data-id=""><a href="#itemreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('itemreqasset')"><span>My Pending <span class="badge"><?php if(itemrequestAsset($con,$sessionid)){ echo itemrequestAsset($con,$sessionid);}?></span></span></a></li>
           
            <?php }else if($aprvtyp == "assetfieldreq"){ ?>
        
         <li class="" data-id=""><a href="#fieldreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('fieldreqasset')"><span>My Pending <span class="badge"><?php if(fieldrequestAsset($con,$sessionid)){ echo fieldrequestAsset($con,$sessionid);}?></span></span></a></li>
           
           <?php }else if($aprvtyp == "assetstockreq"){ ?>
        
         <li class="" data-id=""><a href="#stockreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('stockreqasset')"><span>My Pending <span class="badge"><?php if(stockrequestAsset($con,$sessionid)){ echo stockrequestAsset($con,$sessionid);}?></span></span></a></li>
           
           
        <?php }else if($aprvtyp == "assetprocreq"){ ?>
        
         <li class="" data-id=""><a href="#procreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('procreqasset')"><span>Procurment Request <span class="badge"><?php if(procrequestAsset($con,$sessionid)){ echo procrequestAsset($con,$sessionid);}?></span></span></a></li>
        
        <?php //}else if($aprvtyp == "assetmainreq"){ ?>
        
         <!--<li class="" data-id=""><a href="#mainreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mainreqasset')"><span>Maintenance Request <span class="badge"><?php //if(mainrequestAsset($con,$sessionid)){ echo mainrequestAsset($con,$sessionid);}?></span></span></a></li>-->
         <?php //} ?>
        <!------------Asset Ends Here--------->
        <?php } else if($aprvtyp == "assetmainreq"){ //----20-01-2024(Chinmayee) ?>
        
         <li class="" data-id=""><a href="#mainreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('mainreqasset')"><span>Maintenance Request <span class="badge"><?php if(mainrequestAsset($con,$sessionid)){ echo mainrequestAsset($con,$sessionid);}?></span></span></a></li>
         
         <?php } else if($aprvtyp == "assetinsurancereq"){ ?>
         <li class="" data-id=""><a href="#insurancereqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('insurancereqasset')"><span>Maintenance Request <span class="badge"><?php if(insurancerequestAsset($con,$sessionid)){ echo insurancerequestAsset($con,$sessionid);}?></span></span></a></li>
         <?php } else if($aprvtyp == "assetpollutionreq"){ ?>
         <li class="" data-id=""><a href="#pollutionreqasset" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('pollutionreqasset')"><span>Maintenance Request <span class="badge"><?php if(pollutionrequestAsset($con,$sessionid)){ echo pollutionrequestAsset($con,$sessionid);}?></span></span></a></li>
        <?php } ?>
        
        
         <!------------Telecaller Starts Here--------->
      <?php if($aprvtyp == "telecallerpendinglist") { ?>  
  <li class="payreqforms" data-id=""><a href="#telecaller_request" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('telecaller_request')"><span>Officer <span class="badge"><?php if((total_telecaller($con,$sessionid)) > 0){ echo total_telecaller($con,$sessionid);} ?></span></span></a></li>
    
    <!-- Collection Section -->
      <?php  } else if($aprvtyp == "colldpr"){ ?>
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
    
    <?php } ?>
       <!------------Telecaller Ends Here--------->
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
    else if (aprvtyp == 'finadjpend') {
      $.ajax({
        url:"finance/pendAdjEntry.php",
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
    else if (aprvtyp == 'ded_map_EI_pend') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/collection/deduction_mapping_EI.php",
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
    else if (aprvtyp == 'pendgodown') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/godown_mstr/pending_godown.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //manage godown
    //---------HR SECTION START.
    else if (aprvtyp == 'loanadvap') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/loanadv.php",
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/attendanceapply.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    else if(aprvtyp == 'attproapp'){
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvl.php",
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
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'purcsreqall') {
      $.ajax({
        url:"purchase/purcsaprvl.php",
        success:function(result) {
        var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'potermreqall') {
      $.ajax({
        url:"purchase/purpotermaprvl.php",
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/crmwtp/coll_details.php",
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/crmwtp/do_details.php",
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/crmwtp/dispatch_details.php",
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
    
    //Manage Department start

    else if(aprvtyp == 'mngdept'){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/manage_department/mange_dept.php",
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/oderdeatils.php",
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/epcreq.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
        
    }
    else if(aprvtyp == 'offireq'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/offireq.php",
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
    else if(aprvtyp == 'prjvalreq'){ 
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/prjvalu_pend.php",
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
        else if(aprvtyp == 'w_p_rep'){ 

    $.ajax({
       data:{'types':aprvtyp},
       type:'post',
        url:"<?php echo SITE_URL; ?>/basic/approvals/project/dpr_approve_wpr.php",

        success:function(result) {

          var res = $.trim(result);

          $("#aprvSection").html(res);

        }

      });

        

    }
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
    else if (aprvtyp == 'fincpbg') {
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
    }
    else if (aprvtyp == 'finaps') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/finance_securitydetails.php?type=APS",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //end security
    //Matser Module section 
    else if (aprvtyp == 'pendbnkacc') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/master/pendingbankaccount.php?type=bank_account",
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
<?php include("../config.php"); ?>
<?php include_once('conditionsformatrix.php'); ?>
<?php include_once('functions.php'); ?>

<style type="text/css">
  .tabs-left {
    border-bottom: none;
    border-right: 1px solid #ddd;
  }

  .tabs-left>li {
    float: none;
    margin:0px;
  }

  .tabs-left>li.active>a,
  .tabs-left>li.active>a:hover,
  .tabs-left>li.active>a:focus {
    border-bottom-color: #ddd;
    border-right-color: transparent;
    background:#f90;
    border:none;
    border-radius:0px;
    margin:0px;
  }
  .nav-tabs>li>a:hover {
    /* margin-right: 2px; */
    line-height: 1.42857143;
    border: 1px solid transparent;
    /* border-radius: 4px 4px 0 0; */
  }
  .tabs-left>li.active>a::after{content: "";
    position: absolute;
    top: 10px;
    right: -10px;
    border-top: 10px solid transparent;
    border-bottom: 10px solid transparent;
    
    border-left: 10px solid #f90;
    display: block;
    width: 0;}
    .btn-xs {
    padding: 1px 5px;
    font-size: 12px;
    line-height: 1.5;
    border-radius: 3px;
    margin-right: 10px !important;
  }
</style>

<?php 
  if (isset($_POST['aprvtyps'])) {
    $aprvtyp = mysqli_real_escape_string($con, $_POST['aprvtyps']);
    $module = mysqli_real_escape_string($con, $_POST['module']);
?>
  <div class="tab-pane" id="<?php echo $aprvtyp; ?>">
    <ul class="nav nav-tabs tabs-left sideways" style="font-weight: bolder;">
      <!-- Finance Section -->
     <?php 
     if($aprvtyp == "finadj") { ?>
       <li class="payreqforms" data-id=""><a href="#finadjpend" data-toggle="tab" onclick="getAprvlPage('finadjpend')">Pending <span class="badge"><?php echo totalAdjPend($con,$sessionid); ?></span></a></li>
     <?php }
     if($aprvtyp == "finpay") { ?>
      <!-- <li class="payreqforms" data-id=""><a href="#finpayreqall" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">All <span class="badge"><?php // echo allPayReq($con,$sessionid); ?></span></a></li> -->
      <?php if(splrPayReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finpayreqsplr" data-toggle="tab" onclick="getAprvlPage('finpayreqsplr')">Supplier <span class="badge"><?php echo splrPayReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(vndrPayReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finpayreqvndr" data-toggle="tab" onclick="getAprvlPage('finpayreqvndr')">Vendor <span class="badge"><?php echo vndrPayReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(trnsPayReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finpayreqtrns" data-toggle="tab" onclick="getAprvlPage('finpayreqtrns')">Transporter <span class="badge"><?php echo trnsPayReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(gstPayReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finpayreqgst" data-toggle="tab" onclick="getAprvlPage('finpayreqgst')">GST <span class="badge"><?php echo gstPayReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(wdPayReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finpayreqwd" data-toggle="tab" onclick="getAprvlPage('finpayreqwd')">Cash Withdraw <span class="badge"><?php echo wdPayReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(cltnPayReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finpayreqcltn" data-toggle="tab" onclick="getAprvlPage('finpayreqcltn')">Collection <span class="badge"><?php echo cltnPayReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(rentPayReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finpayreqrent" data-toggle="tab" onclick="getAprvlPage('finpayreqrent')">Rent <span class="badge"><?php echo rentPayReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(othrPayReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finpayreqothr" data-toggle="tab" onclick="getAprvlPage('finpayreqothr')">Others <span class="badge"><?php echo othrPayReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <!-- finance payment section -->
      <!-- finance payment hold section -->
     <?php }else if($aprvtyp == "finpayhold") { ?>
      <!-- <li class="payreqforms" data-id=""><a href="#finpayreqall" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">All <span class="badge"><?php // echo allPayReq($con,$sessionid); ?></span></a></li> -->
      <?php if(splrholdReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finholdreqsplr" data-toggle="tab" onclick="getAprvlPage('finholdreqsplr')">Supplier <span class="badge"><?php echo splrholdReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(vndrholdReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finholdreqvndr" data-toggle="tab" onclick="getAprvlPage('finholdreqvndr')">Vendor <span class="badge"><?php echo vndrholdReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(trnsholdReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finholdreqtrns" data-toggle="tab" onclick="getAprvlPage('finholdreqtrns')">Transporter <span class="badge"><?php echo trnsholdReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(gstholdReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finholdreqgst" data-toggle="tab" onclick="getAprvlPage('finholdreqgst')">GST <span class="badge"><?php echo gstholdReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(wdholdReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finholdreqwd" data-toggle="tab" onclick="getAprvlPage('finholdreqwd')">Cash Withdraw <span class="badge"><?php echo wdholdReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(cltnholdReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finholdreqcltn" data-toggle="tab" onclick="getAprvlPage('finholdreqcltn')">Collection <span class="badge"><?php echo cltnholdReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(rentholdReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finholdreqrent" data-toggle="tab" onclick="getAprvlPage('finholdreqrent')">Rent <span class="badge"><?php echo rentholdReq($con,$sessionid); ?></span></a></li>
      <?php }?>
      <?php if(othrholdReq($con,$sessionid)>0){?>
      <li class="payreqforms" data-id=""><a href="#finholdreqothr" data-toggle="tab" onclick="getAprvlPage('finholdreqothr')">Others <span class="badge"><?php echo othrholdReq($con,$sessionid); ?></span></a></li>
      <?php }?>
    <!-- finance payment hold section end-->
    <?php } else if($aprvtyp == "fincheque") { ?>
      <li class="chqprocforms" data-id=""><a href="#finchqreq" data-toggle="tab" onclick="getAprvlPage('finchqreq')">Cheque Request <span class="badge"><?php echo totalChqRqst($con,$sessionid); ?></span></a></li>
      <li class="chqprocforms" data-id=""><a href="#finchqentry" data-toggle="tab" onclick="getAprvlPage('finchqentry')">Cheque Entry <span class="badge"><?php echo totalChqEntry($con,$sessionid); ?></span></a></li>
      <li class="chqprocforms" data-id=""><a href="#finchqasgn" data-toggle="tab" onclick="getAprvlPage('finchqasgn')">Cheque Assign <span class="badge"><?php echo totalChqAsgn($con,$pndngassign_status,$recheckid); ?></span></a></li>
      <?php if ($sessionid=="43") { ?>
       <li class="chqprocforms" data-id=""><a href="#finchqbkentry" data-toggle="tab" onclick="getAprvlPage('finchqbkentry')">Cheque Book Entry <span class="badge"><?php echo totalChqbook($con,$sessionid); ?></span></a></li>
       <li class="chqprocforms" data-id=""><a href="#finrejchqbk" data-toggle="tab" onclick="getAprvlPage('finrejchqbk')">Reject Cheque <span class="badge"><?php echo totalRejChq($con,$sessionid); ?></span></a></li>
      <?php }?>

    <?php }

    else if($aprvtyp == "expjrent") { ?>
      <li class="lcprocforms" data-id=""><a href="#pnd_expjrent" data-toggle="tab" onclick="getAprvlPage('pnd_expjrent')">Pending <span class="badge"><?php echo cntPendExp($con,$sessionid); ?></span></a></li>
    <?php }
    else if($aprvtyp == "exppmt") { ?>
      <li class="lcprocforms" data-id=""><a href="#pnd_exppmt" data-toggle="tab" onclick="getAprvlPage('pnd_exppmt')">Pending <span class="badge"><?php echo cntPenExPmt($con,$sessionid); ?></span></a></li>
      <!-- <li class="lcprocforms" data-id=""><a href="#hold_exppmt" data-toggle="tab" onclick="getAprvlPage('hold_exppmt')">Hold/Object <span class="badge"><?php //echo cntHoldExPmt($con,$sessionid); ?></span></a></li> -->
    <?php }
    else if($aprvtyp == "debit_note") { ?>
      <li class="lcprocforms" data-id=""><a href="#debitnt" data-toggle="tab" onclick="getAprvlPage('debitnt')">Pending <span class="badge"><?php echo pnd_dn_cnt($con,$sessionid); ?></span></a></li>
    <?php }
    else if($aprvtyp == "credit_note") { ?>
      <li class="lcprocforms" data-id=""><a href="#creditnt" data-toggle="tab" onclick="getAprvlPage('creditnt')">Pending <span class="badge"><?php echo pnd_cn_cnt($con,$sessionid); ?></span></a></li>
    <?php }
    else if($aprvtyp == "working_capital") { ?>
      <li class="lcprocforms" data-id=""><a href="#fin_work_process" data-toggle="tab" onclick="getAprvlPage('fin_work_process')">Pending <span class="badge"><?php echo work_cap_pending($con,$sessionid); ?></span></a></li>

    <?php }else if($aprvtyp == "limit_sanction") {  ?>
      <li class="lcprocforms" data-id=""><a href="#limit_sanc" data-toggle="tab" onclick="getAprvlPage('limit_sanc')">Pending <span class="badge"><?php echo limit_sanc_pending($con,$sessionid); ?></span></a></li>
    <?php }
    /*else if($aprvtyp == "cheque_req") {  ?>
      <li class="lcprocforms" data-id=""><a href="#cheque_req" data-toggle="tab" onclick="getAprvlPage('cheque_req')">Pending <span class="badge"><?php echo limit_sanc_pending($con,$sessionid); ?></span></a></li>
    <?php }*/ 
    else if($aprvtyp == "finlc") {  ?>
      <li class="lcprocforms" data-id=""><a href="#finlcreq" data-toggle="tab" onclick="getAprvlPage('finlcreq')">LC Request <span class="badge"><?php echo totalLcReq($con,$adttn,$sessionid,$myhold); ?></span></a></li>
      <li class="lcprocforms" data-id=""><a href="#finlcentry" data-toggle="tab" onclick="getAprvlPage('finlcentry')">LC Entry <span class="badge"><?php echo lcEntryLive($con); ?></span></a></li>
      
      <!-- Term Loan by AMIT -->
      <?php } else if($aprvtyp == "term_loan") {  ?>
        <li class="lcprocforms" data-id=""><a href="#pending_TermLoan" data-toggle="tab" onclick="getAprvlPage('pending_TermLoan')">Pending <span class="badge"><?php echo pendingTermLoan($con,$sessionid); ?></span></a></li>
      
      
      <!-- Finance End -->

      <!-- Collection Section -->
    <?php } else if($aprvtyp == "billprint") { ?>
      <li class="billpend" data-id=""><a href="#billpend" data-toggle="tab" onclick="getAprvlPage('billpend')">All <?php  if($_SESSION['ERP_SESS_ID'] == '74'|| $_SESSION['ERP_SESS_ID'] == '13'|| $_SESSION['ERP_SESS_ID'] == '18') {?> <span class="badge"><?php  echo bill_print($con,$bill_approve);  ?></span><?php }else{?><span class="badge">0</span><?php }?></a></li>

     <?php } else if($aprvtyp == "cmcbillprint") {  ?>
      <li class="cmcbillpend" data-id=""><a href="#cmcbillpend" data-toggle="tab" onclick="getAprvlPage('cmcbillpend')">All <?php  if($_SESSION['ERP_SESS_ID'] == '461' || $_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13' || $_SESSION['ERP_SESS_ID'] == '18') {?> <span class="badge"><?php  echo cmc_bill_print($con,$bill_approve);  ?></span><?php }else{?><span class="badge">0</span><?php }?></a></li>
     
     <?php }else if($aprvtyp == "deduction") { ?>
      <li class="colldeduction" data-id=""><a href="#colldeduction" data-toggle="tab" onclick="getAprvlPage('colldeduction')">Collection of Deduction<?php if($_SESSION['ERP_SESS_ID'] == '74') { ?> <span class="badge"><?php  echo collected_coll($con,$bill_approve_ded); ?></span><?php }else{ ?><span class="badge">0</span><?php } ?></a></li>
       <li class="collgstdeduction" data-id=""><a href="#collgstdeduction" data-toggle="tab" onclick="getAprvlPage('collgstdeduction')">Collection of GST Deduction<?php if($_SESSION['ERP_SESS_ID'] == '74') { ?> <span class="badge"><?php  echo collected_gstcoll($con,$bill_approve_ded); ?></span><?php }else{ ?><span class="badge">0</span><?php } ?></a></li>
      <li class="colltdsdeduction" data-id=""><a href="#colltdsdeduction" data-toggle="tab" onclick="getAprvlPage('colltdsdeduction')">Collection of  TDS Deduction<?php if($_SESSION['ERP_SESS_ID'] == '74') { ?> <span class="badge"><?php  echo collected_tdscoll($con,$bill_approve_ded); ?></span><?php }else{ ?><span class="badge">0</span><?php } ?></a></li>

     <?php }else if($aprvtyp == "cmcdeduction") { ?>
      <li class="cmccolldeduction" data-id=""><a href="#cmccolldeduction" data-toggle="tab" onclick="getAprvlPage('cmccolldeduction')">CMC Collection of Deduction<?php if($_SESSION['ERP_SESS_ID'] == '74') { ?> <span class="badge"><?php  echo cmc_collected_coll($con,$bill_approve_ded); ?></span><?php }else{ ?><span class="badge">0</span><?php } ?></a></li>
       <li class="cmccollgstdeduction" data-id=""><a href="#cmccollgstdeduction" data-toggle="tab" onclick="getAprvlPage('cmccollgstdeduction')">CMC Collection of GST Deduction<?php if($_SESSION['ERP_SESS_ID'] == '74') { ?> <span class="badge"><?php  echo cmc_collected_gstcoll($con,$bill_approve_ded); ?></span><?php }else{ ?><span class="badge">0</span><?php } ?></a></li>
      <li class="cmccolltdsdeduction" data-id=""><a href="#cmccolltdsdeduction" data-toggle="tab" onclick="getAprvlPage('cmccolltdsdeduction')">CMC Collection of  TDS Deduction<?php if($_SESSION['ERP_SESS_ID'] == '74') { ?> <span class="badge"><?php  echo cmc_collected_tdscoll($con,$bill_approve_ded); ?></span><?php }else{ ?><span class="badge">0</span><?php }  ?></a></li>
    
      <!-- Collection End -->
      <!-- security type by gayatri -->
      <?php } else if($aprvtyp == "securitytype") {  ?>
        <li class="lcprocforms" data-id=""><a href="#finfd" data-toggle="tab" onclick="getAprvlPage('finfd')">FD <span class="badge"><?php echo totalfdrecord($con,$sessionid); ?></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#findd" data-toggle="tab" onclick="getAprvlPage('findd')">DD <span class="badge"><?php echo totalddrecord($con,$sessionid); ?></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#finbg" data-toggle="tab" onclick="getAprvlPage('finbg')">BG <span class="badge"><?php echo totalbgrecord($con,$sessionid); ?></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#finemd" data-toggle="tab" onclick="getAprvlPage('finemd')">EMD <span class="badge"><?php echo totalemdrecord($con,$sessionid); ?></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#fincpbg" data-toggle="tab" onclick="getAprvlPage('fincpbg')">CPBG <span class="badge"><?php echo totalcpbgrecord($con,$sessionid); ?></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#finspbg" data-toggle="tab" onclick="getAprvlPage('finspbg')">SPBG <span class="badge"><?php echo totalspbgrecord($con,$sessionid); ?></span></a></li>
        <li class="lcprocforms" data-id=""><a href="#finaps" data-toggle="tab" onclick="getAprvlPage('finaps')">APS <span class="badge"><?php echo totalapsrecord($con,$sessionid); ?></span></a></li>
      <!-- securirty type end -->
      <!-- Rent Start by gayatri -->
      <?php } else if($aprvtyp == "rentrequest") {  ?>
        <li class="lcprocforms" data-id=""><a href="#rentreq" data-toggle="tab" onclick="getAprvlPage('rentreq')">All <span class="badge"><?php echo totalrentReq($con,$sessionid); ?></span></a></li>
      <?php } else if($aprvtyp == "rentdetails") {  ?>
        <li class="lcprocforms" data-id=""><a href="#rentdtls" data-toggle="tab" onclick="getAprvlPage('rentdtls')">All <span class="badge"><?php echo totalrentdetails($con,$sessionid); ?></span></a></li>
      <!-- Rent End by gayatri -->


 <!----------------Project module---------------->  
      <?php } else if($aprvtyp == "joreq") { ?>
      <li class="joborereq" data-id=""><a href="#joborereq" data-toggle="tab" onclick="getAprvlPage('joborereq')">Job Order Request<span class="badge"><?php if(job_order($con,$jobapp)){ echo job_order($con,$jobapp); }?></span></a></li>

    <?php } 
     else if($aprvtyp == "draw") { ?>
      <li class="drawing" data-id=""><a href="#drawing" data-toggle="tab" onclick="getAprvlPage('drawing')">Drawing request<span class="badge"><?php if(draw($con,$drawapp)){ echo draw($con,$drawapp); }?></span></a></li>

    <?php }
    else if($aprvtyp == "bmsapp") { ?>
      <li class="bmsapproval" data-id=""><a href="#bmsapproval" data-toggle="tab" onclick="getAprvlPage('bmsapproval')">BMS<span class="badge"><?php if(bms($con)){ echo bms($con); }?> </span></a></li>
    <?php } else if($aprvtyp == "subbmsapp") { ?>
      <li class="subbmsapproval" data-id=""><a href="#subbmsapproval" data-toggle="tab" onclick="getAprvlPage('subbmsapproval')">SUB BMS<span class="badge"><?php if(subbms($con)){ echo subbms($con); }?></span></a></li>
    <?php } else if($aprvtyp == "proreq") { ?>
      <li class="epcreq" data-id=""><a href="#epcreq" data-toggle="tab" onclick="getAprvlPage('epcreq')">EPC Requisitions<span class="badge"><?php if(epsreq($con)){ echo epsreq($con); }?></span></a></li>
      <li class="offireq" data-id=""><a href="#offireq" data-toggle="tab" onclick="getAprvlPage('offireq')">Office Requisitions<span class="badge"><?php if(ofcreq($con)){ echo ofcreq($con); }?></span></a></li>
     <?php } else if($aprvtyp == "vrreq") { ?>
      <li class="vrreqapp" data-id=""><a href="#vrreqapp" data-toggle="tab" onclick="getAprvlPage('vrreqapp')">Vendor Rate Request<span class="badge"><?php if(vendr($con)){ echo vendr($con); }?></span></a></li>
      <?php } else if($aprvtyp == "clreq") { ?>
      <li class="venapp" data-id=""><a href="#venapp" data-toggle="tab" onclick="getAprvlPage('venapp')">Vendor<span class="badge"><?php if(vendorapp($con)){ echo vendorapp($con); }?></span></a></li>
      <li class="supapp" data-id=""><a href="#supapp" data-toggle="tab" onclick="getAprvlPage('supapp')">Supplier<span class="badge"><?php if(supplyapp($con)){ echo supplyapp($con); }?></span></a></li>
      <li class="empapp" data-id=""><a href="#empapp" data-toggle="tab" onclick="getAprvlPage('empapp')">Employee<span class="badge"><?php if(employe($con)){ echo employe($con); }?></span></a></li>
      <li class="othapp" data-id=""><a href="#othapp" data-toggle="tab" onclick="getAprvlPage('othapp')">Others<span class="badge"><?php if(other($con)){ echo other($con); }?></span></a></li>
      <?php } else if($aprvtyp == "villqty") { ?>
      <li class="villqtyreq" data-id=""><a href="#villqtyreq" data-toggle="tab" onclick="getAprvlPage('villqtyreq')">Village qty Request<span class="badge"><?php if(villqty($con)){ echo villqty($con); }?></a> </span></li>
      <?php } else if($aprvtyp == "prjvaluation") { ?>
      <li class="prjvalreq" data-id=""><a href="#prjvalreq" data-toggle="tab" onclick="getAprvlPage('prjvalreq')">Valuation Request<span class="badge"><?php if(prjvaluation($con)){ echo prjvaluation($con); }?></a> </span></li>
      <?php } else if($aprvtyp == "matreqst") { ?>
      <li class="mat_intreq" data-id=""><a href="#mat_intreq" data-toggle="tab" onclick="getAprvlPage('mat_intreq')">Material Request<span class="badge"><?php if(matreqst($con)){ echo matreqst($con); }?></a> </span></li>
      <!-------------Project ends.----------------->

      <!----------------HR---------------->  
      <?php }  elseif($aprvtyp == "loanadv") {  
          
        if($result[2] == 2 && $result[3] == 1) { ?>
           <li data-id=""><a href="#loanadvap" data-toggle="tab" onclick="getAprvlPage('loanadvap')">Finance  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></li>
          <?php } else if($result[2] == 11) {?>
           <li data-id=""><a href="#loanadvap" data-toggle="tab" onclick="getAprvlPage('loanadvap')">HR  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></li>
      
           <?php } else if($result[3] == 1) {?>
           <li data-id=""><a href="#loanadvap" data-toggle="tab" onclick="getAprvlPage('loanadvap')">Department  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"><?php  echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm); ?></span><?php } ?></a></li>
    
           <?php } else if(in_array($_SESSION['ERP_SESS_ID'], $supadm)){?>
   
           <li data-id=""><a href="#loanadvap" data-toggle="tab" onclick="getAprvlPage('loanadvap')">Super Admin  <?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);  ?></span><?php } ?></a></li>
      
      <?php } }  else if($aprvtyp == "salaryadv") { 
        if($result[2] == 2 && $result[3] == 1){ ?>
           <li data-id=""><a href="#salaryadvap" data-toggle="tab" onclick="getAprvlPage('salaryadvap')">Finance  <?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm);  ?></span><?php }?></a></li>
           <?php } else if($result[2] == 11){?>
           <li data-id=""><a href="#salaryadvap" data-toggle="tab" onclick="getAprvlPage('salaryadvap')">HR <?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm); ?></span><?php } ?></a></li>
           <?php } else if($result[3] == 1){?>
           <li data-id=""><a href="#salaryadvap" data-toggle="tab" onclick="getAprvlPage('salaryadvap')">Department  <?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></li>
           <?php } else if(in_array($_SESSION['ERP_SESS_ID'], $supadm)){?>
           <li data-id=""><a href="#salaryadvap" data-toggle="tab" onclick="getAprvlPage('salaryadvap')">Super Admin <?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></li>
     
        
      <?php } } else if($aprvtyp == "assetfin") { 
        if($result[2] == 2 && $result[3] == 1) { ?>
             <li class="" data-id=""><a href="#assetfinc" data-toggle="tab" onclick="getAprvlPage('assetfinc')">Finance <?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></li>
             <?php } else if($result[2] == 11){?>
              <li class="" data-id=""><a href="#assetfinc" data-toggle="tab" onclick="getAprvlPage('assetfinc')">HR <?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></li>
              <?php } else if($result[3] == 1){ ?>
              <li class="" data-id=""><a href="#assetfinc" data-toggle="tab" onclick="getAprvlPage('assetfinc')">Department <?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ ?><span class="badge"> <?php echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm); ?>  </span><?php } ?></a></li>
              <?php } else if(in_array($_SESSION['ERP_SESS_ID'], $supadm)){?>
              <li class="" data-id=""><a href="#assetfinc" data-toggle="tab" onclick="getAprvlPage('assetfinc')">Super Admin <?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ ?> <span class="badge"> <?php echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm);   ?></span><?php } ?></a></li>
        
        
     <?php } } else if($aprvtyp == "othrdduc") { 
      
              if($_SESSION['ERP_SESS_ID'] == '13' || $_SESSION['ERP_SESS_ID'] == '18' || $_SESSION['ERP_SESS_ID'] == '43'){ ?>
                  <li class="" data-id=""><a href="#othrdducap" data-toggle="tab" onclick="getAprvlPage('othrdducap')">Other Deduction <?php  if(ttl_otherdduc($con,$sessionid)){ ?><span class="badge"> <?php echo ttl_otherdduc($con,$sessionid);  ?></span><?php } ?></a></li>
        
              <?php } }else if($aprvtyp == "leaveapp")  {
        if( $result[4]>0){
        ?>
        <li class="" data-id=""><a href="#appleave" data-toggle="tab" onclick="getAprvlPage('appleave')">Applied Leave <?php if(ttl_leaveapp($con,$sessionid)){ ?> <span class="badge">  <?php echo ttl_leaveapp($con,$sessionid);  ?></span><?php } ?></a></li>

     <?php } } else if($aprvtyp == "leavecan" ) { 
          if($result[4] >0){
        ?>
        
        <li class="" data-id=""><a href="#cancelleave" data-toggle="tab" onclick="getAprvlPage('cancelleave')">Canceled Leave <?php if(ttl_leavecan($con,$sessionid)){ ?> <span class="badge">&nbsp; <?php echo ttl_leavecan($con,$sessionid);  ?></span><?php } ?></a></li>
        
     <?php } } else if($aprvtyp == "attendance") { 
        if($result[2] == "11" || $result[3] == "1"){ ?>
        <li class="" data-id=""><a href="#attendanceapp" data-toggle="tab" onclick="getAprvlPage('attendanceapp')">Attendance <?php  if(ttl_attendance($con,$depts,$h_levels)){ ?> <span class="badge"><?php echo ttl_attendance($con,$depts,$h_levels);  ?></span><?php } ?></a></li>
     <?php } } 
      else if($aprvtyp == "resignation") { 
        if($result[2] == "11" || $result[3] == "1"){ ?>
        <li class="" data-id=""><a href="#resignationapp" data-toggle="tab" onclick="getAprvlPage('resignationapp')">Resignation <span class="badge"><?php  echo ttl_resignation($con,$sessionid); ?></span></a></li>
     <?php } } 
	 //ADDED BY SMITA...START
	 else if($aprvtyp == "od"){
		if($result[4]>0){ ?>
		<li class="" data-id=""><a href="#od1" data-toggle="tab" onclick="getAprvlPage('od1')">OD Approval<span class="badge"><?php echo ttl_odaprv($con,$sessionid); ?></span></a></li>	
		<?php } 
	 }
	 else if($aprvtyp == "odleave"){
		if($result[4]>0){ ?>
		<li class="" data-id=""><a href="#odleave1" data-toggle="tab" onclick="getAprvlPage('odleave1')">OD Leave Approval(RA)<span class="badge"><?php echo ttl_odleaveaprv($con,$sessionid); ?></span></a></li>	
		<?php } 
        if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){ ?>
        <li class="" data-id=""><a href="#odleavehr1" data-toggle="tab" onclick="getAprvlPage('odleavehr1')">OD Leave Approval(HR)<span class="badge"><?php echo ttl_odleaveaprvhr($con,$sessionid); ?></span></a></li>	

		<?php } 		
	 }
	 else if($aprvtyp == "outod"){
		if($result[4]>0){?>
		<li class="" data-id=""><a href="#outod1" data-toggle="tab" onclick="getAprvlPage('outod1')">OutOD Approval<span class="badge"><?php echo ttl_outodaprv($con,$sessionid); ?></span></a></li>	
		<?php } 
	 }
	 else if($aprvtyp == "manpreq"){
	if(in_array($_SESSION['ERP_SESS_ID'], array("1","312"))){	 
	?>
	 <li class="" data-id=""><a href="#manpreq1" data-toggle="tab" onclick="getAprvlPage('manpreq1')">Manpower Recruitment Approval<span class="badge"><?php echo ttl_manpreqaprv($con,$sessionid); ?></span></a></li>	
	 <?php } }
	 else if($aprvtyp == "onboarding"){
		if(in_array($_SESSION['ERP_SESS_ID'], array("1","312"))){	 
	?>
	 <li class="" data-id=""><a href="#onboarding1" data-toggle="tab" onclick="getAprvlPage('onboarding1')">Onboarding Approval<span class="badge"><?php echo ttl_onboardaprv($con,$sessionid); ?></span></a></li>	
	 <?php } 
	 }
	 else if($aprvtyp == "lvassign"){
		if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){	 
	?>
	 <li class="" data-id=""><a href="#lvassign1" data-toggle="tab" onclick="getAprvlPage('lvassign1')">Leave Assign Approval<span class="badge"><?php echo ttl_lvassignaprv($con,$sessionid); ?></span></a></li>	
	 <?php } }
	 else if($aprvtyp == "promotion"){
	if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){	 
		 ?>
	 <li class="" data-id=""><a href="#promotion1" data-toggle="tab" onclick="getAprvlPage('promotion1')">Promotion Approval(HR)<span class="badge"><?php echo ttl_promotion($con,$sessionid);  ?></span></a></li>
	<?php } else if($_SESSION['ERP_SESS_ID'] == '1'){ ?>
	 <li class="" data-id=""><a href="#promotion1" data-toggle="tab" onclick="getAprvlPage('promotion1')">Promotion Approval(SADMIN)<span class="badge"><?php echo ttl_promotion($con,$sessionid);  ?></span></a></li>
	<?php } } 
	
	else if($aprvtyp == "increment"){
	if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){	 
		 ?>
	 <li class="" data-id=""><a href="#increment1" data-toggle="tab" onclick="getAprvlPage('increment1')">Increment Approval(HR)<span class="badge"><?php echo ttl_increment($con,$sessionid);  ?></span></a></li>
	<?php } else if($_SESSION['ERP_SESS_ID'] == '1'){ ?>
	 <li class="" data-id=""><a href="#increment1" data-toggle="tab" onclick="getAprvlPage('increment1')">Increment Approval(SADMIN)<span class="badge"><?php echo ttl_increment($con,$sessionid);  ?></span></a></li>
	<?php } }
	else if($aprvtyp == "transfer"){
	if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){	 
		 ?>
	 <li class="" data-id=""><a href="#transfer1" data-toggle="tab" onclick="getAprvlPage('transfer1')">Transfer Approval(HR)<span class="badge"><?php echo ttl_transfer($con,$sessionid);  ?></span></a></li>
	<?php } else if($_SESSION['ERP_SESS_ID'] == '1'){ ?>
	 <li class="" data-id=""><a href="#transfer1" data-toggle="tab" onclick="getAprvlPage('transfer1')">Transfer Approval(SADMIN)<span class="badge"><?php echo ttl_transfer($con,$sessionid);  ?></span></a></li>
	<?php } }
    else if($aprvtyp == "taxdeduct"){
		if(in_array($_SESSION['ERP_SESS_ID'], array("74","312"))){	 
	?>
	 <li class="" data-id=""><a href="#taxdeduct1" data-toggle="tab" onclick="getAprvlPage('taxdeduct1')">Tax Deduction Approval<span class="badge"><?php echo ttl_taxdeduct($con,$sessionid); ?></span></a></li>	
	 <?php } 
	 		
	 //ADDED BY SMITA ...END
	 ?>
        
      <!-------------HR ends.----------------->
      
      <!-- TENDER START -->
	<?php } else if($aprvtyp == "tendsearch") { ?>  
      <li class="payreqforms" data-id=""><a href="#tendsearchreqall" data-toggle="tab" onclick="getAprvlPage('tendsearchreqall')">All </a></li>
    <?php } else if($aprvtyp == "tendtechbid") { ?>        
        <li class="payreqforms" data-id=""><a href="#tendtechbidreqall" data-toggle="tab" onclick="getAprvlPage('tendtechbidreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "tendcost") { ?>        
      <li class="payreqforms" data-id=""><a href="#tendcostreqall" data-toggle="tab" onclick="getAprvlPage('tendcostreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "tendtest") { ?>         
      <li class="payreqforms" data-id=""><a href="#tendtestreqall" data-toggle="tab" onclick="getAprvlPage('tendtestreqall')"><span>All </span></a></li>
    <!-- Tender End -->
    <!-- NBI START -->
   <?php }else if($aprvtyp == "nbisearch") { ?>  
      <li class="payreqforms" data-id=""><a href="#nbisearchreqall" data-toggle="tab" onclick="getAprvlPage('nbisearchreqall')">All </a></li>
    <?php } else if($aprvtyp == "nbitechbid") { ?>        
      <li class="payreqforms" data-id=""><a href="#nbitechbidreqall" data-toggle="tab" onclick="getAprvlPage('nbitechbidreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "nbicost") { ?>        
      <li class="payreqforms" data-id=""><a href="#nbicostreqall" data-toggle="tab" onclick="getAprvlPage('nbicostreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "nbitest") { ?>         
      <li class="payreqforms" data-id=""><a href="#nbitestreqall" data-toggle="tab" onclick="getAprvlPage('nbitestreqall')"><span>All </span></a></li>
    <!-- NBI End -->
   <!-- Purchase START -->
   <?php }else if($aprvtyp == "purratereq") { ?>  
      <li class="payreqforms" data-id=""><a href="#purratereqall" data-toggle="tab" onclick="getAprvlPage('purratereqall')">All </a></li>
    <?php } else if($aprvtyp == "purcs") { ?>        
      <li class="payreqforms" data-id=""><a href="#purcsreqall" data-toggle="tab" onclick="getAprvlPage('purcsreqall')"><span>All </span></a></li>
    <?php }  else if($aprvtyp == "purpoterm") { ?>        
      <li class="payreqforms" data-id=""><a href="#potermreqall" data-toggle="tab" onclick="getAprvlPage('potermreqall')"><span>All </span></a></li>
    
    <?php }  ?>
       <!--- CRMWTP SECTION START--->
        <?php  
          if($aprvtyp == "soentry") {
            ?>
            <li class="" data-id=""><a href="#so_pending" data-toggle="tab" onclick="getAprvlPage('so_pending')">All <?php if(so_entry($con)){ ?><span class="badge"> <?php echo so_entry($con);?> </span><?php } ?></a></li>
        <?php
          }
          else if($aprvtyp == "collctn") {
            ?>
            <li class="" data-id=""><a href="#collctn_pending" data-toggle="tab" onclick="getAprvlPage('collctn_pending')">All <?php if(collctn($con)){ ?><span class="badge"> <?php echo collctn($con);?> </span><?php } ?></a></li>
        <?php
          }
          else if($aprvtyp == "doentry") {
            ?>
            <li class="" data-id=""><a href="#do_pending" data-toggle="tab" onclick="getAprvlPage('do_pending')">All <?php if(do_entry($con)){ ?><span class="badge"> <?php echo do_entry($con);?> </span><?php } ?></a></li>
        <?php
          }
          else if($aprvtyp == "dispatch") {
            ?>
            <li class="" data-id=""><a href="#dsptch_pending" data-toggle="tab" onclick="getAprvlPage('dsptch_pending')">All <?php if(dsptch($con)){ ?><span class="badge"> <?php echo dsptch($con);?> </span><?php } ?></a></li>
         <!--- CRMWTP SECTION END--->
         <!------------LETTER Starts Here--------->
       <?php }else if($aprvtyp == "hrappr"){ ?>
        
        <li class="" data-id=""><a href="#hrapprpage" data-toggle="tab" onclick="getAprvlPage('hrapprpage')" id="hr>">ALL <span class="badge"><?php if(procrequestAsset($con,$sessionid)){ echo procrequestAsset($con,$sessionid);}?></span></a></li>
       
       <?php }else if($aprvtyp == "otherappr"){ ?>
       
        <li class="" data-id=""><a href="#otherapprpage" data-toggle="tab" onclick="getAprvlPage('otherapprpage')" id="other">ALL <span class="badge"><?php if(mainrequestAsset($con,$sessionid)){ echo mainrequestAsset($con,$sessionid);}?></span></a></li>
     
       <!------------LETTER Ends Here--------->
        <!--- MAINTENANCE STARTS HERE--->
        <?php
          }
         else if($aprvtyp == "mntncprocreq"){ ?>
         <li class="" data-id=""><a href="#procreqmntnc" data-toggle="tab" onclick="getAprvlPage('procreqmntnc')">Procurment Request<span class="badge"> <?php echo procrequest($con,$sessionid);?></span></a></li>
         <!--- MAINTENANCE ENDS HERE--->
        <!------------Asset Starts Here--------->
        <?php }else if($aprvtyp == "assetprocreq"){ ?>
        
         <li class="" data-id=""><a href="#procreqasset" data-toggle="tab" onclick="getAprvlPage('procreqasset')">Procurment Request <span class="badge"><?php if(procrequestAsset($con,$sessionid)){ echo procrequestAsset($con,$sessionid);}?></span></a></li>
        
        <?php }else if($aprvtyp == "assetmainreq"){ ?>
        
         <li class="" data-id=""><a href="#mainreqasset" data-toggle="tab" onclick="getAprvlPage('mainreqasset')">Maintenance Request <span class="badge"><?php if(mainrequestAsset($con,$sessionid)){ echo mainrequestAsset($con,$sessionid);}?></span></a></li>
        <!------------Asset Ends Here--------->
        <?php } ?>
        
    </ul>
  </div>
<?php
$_SESSION['types']=$aprvtyp;
 $_SESSION['module']=$module;
} ?>

<!-- Fetching of Approval Section (Pages) -->
<script type="text/javascript">

//Added by krushna start
 function setSessiondata(aprvtyp) {
    $.ajax({
          url:"set_sessiondata.php",
          data:{aprvtyp:aprvtyp},
          type:'POST',
          success:function(result) {
            var res = $.trim(result);
            if(res!='')
            {
              document.location=res;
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
        url:"rent/rent.php?type=rent_details",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    //rent end
    // Collection Start
    else if (aprvtyp == 'billpend') {
      $.ajax({
        url:"billdetails.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

     else if (aprvtyp == 'cmcbillpend') {
      $.ajax({
        url:"cmcbilldetails.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'colldeduction') {
      $.ajax({
        url:"colldeduction.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'cmccolldeduction') {
      $.ajax({
        url:"cmccolldeduction.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'collgstdeduction') {
      $.ajax({
        url:"collgstdeduction.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'cmccollgstdeduction') {
      $.ajax({
        url:"cmccollgstdeduction.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'colltdsdeduction') {
      $.ajax({
        url:"colltdsdeduction.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'cmccolltdsdeduction') {
      $.ajax({
        url:"cmccolltdsdeduction.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    // Collection End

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
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/appliedleave.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
    else if (aprvtyp == 'cancelleave') {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/canceledleave.php",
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
    //ADDED BY SMITA...END	
    //---------HR SECTION Ends 
    //Tender Start
  else if (aprvtyp == 'tendsearchreqall') {
      $.ajax({
        url:"tender/tendsearchaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
  else if (aprvtyp == 'tendtechbidreqall') {
      $.ajax({
        url:"tender/tendtechbidaprvl.php",
        success:function(result) {
      var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }      
  else if (aprvtyp == 'tendcostreqall') {
      $.ajax({
        url:"tender/tendcostaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }
  else if (aprvtyp == 'tendtestreqall') {
      $.ajax({
        url:"tender/tendtestaprvl.php",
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
     //letter end
        //---------project SECTION 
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
    //--project SECTION Ends  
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/finance_securitydetails.php?type=BG",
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
        url:"<?php echo SITE_URL; ?>/basic/approvals/finance/finance_securitydetails.php?type=EMD",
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
      //Maintenance Ends Here..
      //Asset Section Starts Here..
      else if(aprvtyp == 'procreqasset'){
    $.ajax({
        url:"asset/pr_pend.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        
        }
      else if(aprvtyp == 'mainreqasset'){
    $.ajax({
        url:"asset/aset_req_pending.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
           }
          });
        
        }
      //Asset Section Ends Here..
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
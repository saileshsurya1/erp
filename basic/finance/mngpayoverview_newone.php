<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php 
   $empid = $_SESSION['ERP_SESS_ID'];
   
     if (isset($_GET['accid']) && isset($_GET['peid']) && isset($_GET['msg'])) {
     $accid = $_GET['accid'];
     $peid = $_GET['peid'];
     $msg = $_GET['msg'];
     
     $created_on = date('Y-m-d H:i:s');
   
     if($msg==2){
   
       //=====unique pmt no==========
       $cntpmtqry = mysqli_query($con, "SELECT COUNT(id) AS cnt_pmt FROM fin_payment_entry WHERE pay_approval_stat='2'");
       $cntpmtrec=mysqli_fetch_assoc($cntpmtqry);
       $cnt_pmt=$cntpmtrec['cnt_pmt'];
       $nextcnt_pmt=$cnt_pmt+1;
       $pmt_no="PMT".sprintf('%08d', $nextcnt_pmt);
       $updpeqr = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pmt_no`='$pmt_no',`pay_approval_stat`='$msg',`sec_apprv`='$empid',`sec_apprv_date`='$created_on' WHERE `id`='$peid'");
       //=====unique pmt no==========
   
       $pechkqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
       $fthpes = mysqli_fetch_object($pechkqr);
       if($fthpes->trnscto=="Loan Advance" && $fthpes->trnsc_type=="Credit"){
         $loanchkqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry_loan_adv` WHERE `payent_id`='$peid'");
         $fthloan = mysqli_fetch_object($loanchkqr);
         $lid = $fthloan->loan_id;
         // Fetching sum of total debit amount which is disburse amount.
         $disbursamt = mysqli_query($con,"SELECT SUM(x.l_amount) as disburseamount FROM fin_payment_entry_loan_adv x, fin_payment_entry y WHERE x.payent_id=y.id AND x.loan_id='$lid' AND y.trnsc_type='Debit' AND y.pay_approval_stat='2'");
   
         $disbursamtrw = mysqli_num_rows($disbursamt);
         $disbursamtrs = mysqli_fetch_object($disbursamt);
         $disbursamount = $disbursamtrs->disburseamount;
   
         // Fetching sum of total credit amount.
         $creditamt = mysqli_query($con,"SELECT SUM(x.l_amount) as creditamount FROM fin_payment_entry_loan_adv x, fin_payment_entry y WHERE x.payent_id=y.id AND x.loan_id='$lid' AND y.trnsc_type='Credit' AND y.pay_approval_stat='2'");
         $creditamtrw = mysqli_num_rows($creditamt);
         $creditamtrs = mysqli_fetch_object($creditamt);
         $creditamount = $creditamtrs->creditamount;
   
         // Fetching sum of total paid amount from monthly EMI payment.
         $emipaidamt = mysqli_query($con,"SELECT SUM(amount_paid) as emipaidamount FROM hr_advloan_emi_month_details WHERE loan_id='$lid' AND pay_status='3'");
         $emipaidamtrw = mysqli_num_rows($emipaidamt);
         $emipaidamtrs = mysqli_fetch_object($emipaidamt);
         $emipaidamount = $emipaidamtrs->emipaidamount;
   
         // Fetching Approved amount .
         /*$appramt = mysqli_query($con,"SELECT approved_amount FROM hr_advanceloan_cheque_details WHERE req_id='$fetch->req_id'");
         $appramtrw = mysqli_num_rows($appramt);
         $appramtrs = mysqli_fetch_object($appramt);
         */
   
         $paidmount = $creditamount+$emipaidamount;
         $pendingamt = $disbursamount-$paidmount;
         if($disbursamtrw>0 && ($creditamtrw>0 || $emipaidamtrw>0) && $disbursamount == $paidmount)
         {
           //--------Update pay status as closed.
           $updates=mysqli_query($con,"UPDATE hr_advanceloan_request SET status='0' WHERE loan_id = '$lid'");
           if($updates)
           {
           $updates2=mysqli_query($con,"UPDATE hr_advanceloan_cheque_details SET status='0' WHERE req_id = '$fthpes->preqnum'"); 
           $updates3=mysqli_query($con,"UPDATE hr_advloan_emi_month_details SET status='0' WHERE loan_id = '$lid'"); 
           }
         }
   
       }elseif ($fthpes->trnscto=="Salary Advance" && $fthpes->trnsc_type=="Credit"){
        $disbursamt = mysqli_query($con,"SELECT SUM(x.`esalapproved_amount`) as disburseamount FROM `fin_payment_entry_sal_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`esadv_id`='$aflid' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                          
        $disbursamtrw = mysqli_num_rows($disbursamt);
        $disbursamtrs = mysqli_fetch_object($disbursamt);
        $disbursamount = $disbursamtrs->disburseamount;
   
       // Fetching sum of total credit amount.
        $creditamt = mysqli_query($con,"SELECT SUM(x.`esalapproved_amount`) as creditamount FROM `fin_payment_entry_sal_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`esadv_id`='$aflid' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
        $creditamtrw = mysqli_num_rows($creditamt);
        $creditamtrs = mysqli_fetch_object($creditamt);
        $creditamount = $creditamtrs->creditamount;
   
       // Fetching sum of total paid amount from monthly EMI payment.
        $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM hr_earlysalary_emi_details WHERE `esadv_id`='$aflid' AND `espay_status`='3'");
        $emipaidamtrw = mysqli_num_rows($emipaidamt);
        $emipaidamtrs = mysqli_fetch_object($emipaidamt);
        $emipaidamount = $emipaidamtrs->emipaidamount;
       
       // Fetching Approved amount .
        /*$appramt = mysqli_query($con,"SELECT `esalapproved_amount` FROM `hr_earlysalary_emi_details` WHERE `req_id`='$fetch->req_id'");
        $appramtrw = mysqli_num_rows($appramt);
        $appramtrs = mysqli_fetch_object($appramt);
            */
        
        $paidmount = $creditamount+$emipaidamount;
        $pendingamt = $disbursamount-$paidmount;
         if($disbursamtrw>0 && ($creditamtrw>0 || $emipaidamtrw>0) && $disbursamount == $paidmount)
         {
            //--------Update pay status as closed.
             $updates=mysqli_query($con,"UPDATE `hr_earlysalary_request` SET `status`='0' WHERE esadv_id = '$aflid'");
             if($updates)
             {
               $updates2=mysqli_query($con,"UPDATE `hr_earlysalary_emi_details` SET `status`='0' WHERE esadv_id = '$aflid'"); 
             }
         }
   
       }elseif ($fthpes->trnscto=="Asset Finance" && $fthpes->trnsc_type=="Credit") {
         
         // Fetching sum of total debit amount which is disburse amount.
        $disbursamt = mysqli_query($con,"SELECT SUM(x.`afl_amount`) as disburseamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`astfinl_id`='$aflid' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
   
        $disbursamtrw = mysqli_num_rows($disbursamt);
        $disbursamtrs = mysqli_fetch_object($disbursamt);
        $disbursamount = $disbursamtrs->disburseamount;
   
       // Fetching sum of total credit amount.
        $creditamt = mysqli_query($con,"SELECT SUM(x.`afll_amount`) as creditamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`astfinl_id`='$aflid' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
        $creditamtrw = mysqli_num_rows($creditamt);
        $creditamtrs = mysqli_fetch_object($creditamt);
        $creditamount = $creditamtrs->creditamount;
   
       // Fetching sum of total paid amount from monthly EMI payment.
        $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_assetfinance_emi_month_details` WHERE `astfinl_id`='$aflid' AND `pay_status`='3'");
        $emipaidamtrw = mysqli_num_rows($emipaidamt);
        $emipaidamtrs = mysqli_fetch_object($emipaidamt);
        $emipaidamount = $emipaidamtrs->emipaidamount;
       
       // Fetching Approved amount .
        /*$appramt = mysqli_query($con,"SELECT `approved_amount` FROM `hr_advanceloan_cheque_details` WHERE `req_id`='$fetch->req_id'");
        $appramtrw = mysqli_num_rows($appramt);
        $appramtrs = mysqli_fetch_object($appramt);
            */
        
        $paidmount = $creditamount+$emipaidamount;
        $pendingamt = $disbursamount-$paidmount;
         if($disbursamtrw>0 && ($creditamtrw>0 || $emipaidamtrw>0) && $disbursamount == $paidmount)
         {
            //--------Update pay status as closed.
             $updates=mysqli_query($con,"UPDATE `hr_assetfinance_request` SET `status`='0' WHERE astfinl_id = '$aflid'");
             if($updates)
             {
             $updates2=mysqli_query($con,"UPDATE ` hr_assetfinance_cheque_details` SET `status`='0' WHERE af_req_id = '$afreq_id'"); 
             $updates3=mysqli_query($con,"UPDATE `hr_assetfinance_emi_month_details` SET `status`='0' WHERE astfinl_id = '$aflid'"); 
             }
             
             
         }
       }
       if($fthpes->trnscto=="Loan Assignment"){
         $paid_on= date('Y-m-d H:i:s');
         $updatesla=mysqli_query($con,"UPDATE fin_payment_entry_term_loan SET `paid_status`='1', `paid_dt`='$paid_on' WHERE payent_id = '$peid'"); 
       }
       /*Update Invoice status iN LC Assign Detail (BY TRUPTI)
     *************************************************/
     if($fthpes->trnscto=="LC Processing")
     {
       $get_LCE_id= mysqli_query($con,"SELECT PE_lc.id, PE_lc.lc_id, PE_lc.payent_id
                                           FROM fin_payment_entry_lc AS PE_lc 
                                           LEFT JOIN fin_payment_entry AS P_Entry ON PE_lc.payent_id=P_Entry.id
                                           WHERE P_Entry.pay_assgn_stat='1' AND P_Entry.id='".$peid."' AND P_Entry.bankacc_id='".$accid."' ");
       $res_LCE_id= mysqli_fetch_object($get_LCE_id);
   
       $get_inv_pay= mysqli_query($con,"SELECT * FROM fin_payment_entry_lc_inv_charg WHERE lcp_id='".$res_LCE_id->id."' ");
       foreach ($get_inv_pay as $key => $invoice) 
       {
         $updt_LCAsgn_dtl = mysqli_query($con, "UPDATE `fin_lcasgn_dtls` SET `paid_status`='1',`rcrdstatus`='1', `payment_id`='".$peid."' WHERE `id`='".$invoice['inv_no']."' ");
         //echo "UPDATE `fin_lcasgn_dtls` SET `paid_status`='1',`rcrdstatus`='1', `payment_id`='".$peid."' WHERE `id`='".$invoice['inv_no']."' ";
       }
       
       $get_all_invoice=  mysqli_query($con,"SELECT Lcasgn_dtls.invcno, Lcasgn_dtls.paid_status, Lc_asgn.lcnumid
                                           FROM fin_lcasgn_dtls AS Lcasgn_dtls
                                           LEFT JOIN fin_lcasgn AS Lc_asgn ON Lcasgn_dtls.lcasgnid=Lc_asgn.id 
                                           WHERE Lc_asgn.lcnumid='".$res_LCE_id->lc_id."' AND Lc_asgn.aprv_status='2' ");
   
       $tot_count=0;
       foreach ($get_all_invoice as $key => $all_invoice_check) 
       {
         if ( $all_invoice_check['paid_status']==1 || $all_invoice_check['rcrdstatus']==2 ) //paid_status=paid or rcrdstatus=cancel
         {
           $tot_count += 1;
         }
         else
         {
           $tot_count=0;
         }
       }
   
       if ( $tot_count == ($get_all_invoice->num_rows) ) 
       {
         $updt_LCEntry = mysqli_query($con, "UPDATE `fin_lce` SET `status`='0'  WHERE `id`='".$res_LCE_id->lc_id."' ");
       } 
     }
     /**************************************************/
   
     # Coded on 08-09-2022 by Amit Mishra for Operator Payment
     if($fthpes->trnscto=="Operator")
     {
       # ------------------Fetching Payment Entry Datas---------------------
       $accountid = $_GET['accid'];
       $paymententrydetails = mysqli_query($con, "SELECT `preqnum` FROM fin_payment_entry WHERE `id`='$peid' AND `bankacc_id` ='$accountid'");
       $cntpmt = mysqli_fetch_assoc($paymententrydetails);
       $pay_rqst_num = $cntpmt['preqnum'];
       #-------------------------------------------------------------------
   
       # -------------------------Fetching Payment Request Datas-----------
       $rqstdtls = mysqli_query($con, "SELECT * FROM `prj_optr_payrqst` WHERE `rqstno` ='$pay_rqst_num'");
       $mstrRequestDetails = mysqli_fetch_object($rqstdtls);
       $operatorid = $mstrRequestDetails->operatorid;
       $optr_accno = $mstrRequestDetails->optr_acntno;
       $rqstmnth = $mstrRequestDetails->noofmonth;
       $optrrate = $mstrRequestDetails->optramount;
       #-------------------------------------------------------------------
   
       # -------------------------Fetching Banking Imports Datas-----------
       $bnkimportqry = mysqli_query($con, "SELECT * FROM `fin_banking_imports` WHERE `pr_num` ='$pay_rqst_num' AND `is_pay_aprvd`='1'"); //AND `account_num`='$optr_accno'
       $bnkimportsdtls = mysqli_fetch_object($bnkimportqry);
       $transacamt = $bnkimportsdtls->transac_amt;
       #-------------------------------------------------------------------
       
       $totmonth = $transacamt / $optrrate;
   
       for($i=1; $i<=$totmonth; $i++)
       {
         $insertSql = "INSERT INTO `fin_payment_entry_operator`(`fin_pay_entry_id`, `pay_req_num`, `operatorid`, `optraccno`, `rqsted_month`, `optr_rate`, `amountpaid`, `entrydate`, `aprovalstate`, `aprvldate`)
                       VALUES('$peid', '$pay_rqst_num', '$operatorid', '$optr_accno', '1', '$optrrate', '$optrrate', NOW(), '1', NOW())";
         $peoptr = mysqli_query($con, $insertSql);
       }
     }
     }else{
       $updpeqr = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='$msg',`sec_apprv`='$empid',`sec_apprv_date`='$created_on' WHERE `id`='$peid'");        
     }
   
     if ($updpeqr) {
       if ($msg == '2') {
         $msge = "Payment has been final approved";
       }
       else if ($msg == '3') {
         $msge = "Payment has been rejected";
       } ?>
<script type="text/javascript">
   window.setTimeout(function () { 
   window.location = 'mngpayoverview.php?accid=<?php echo $accid;?>';
   }, 1000); 
</script>
<?php  } else {
   $msge = "Payment can't be final approved";
   }
   }
   ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module
   # Page Name: mngpayoverview.php
   # About Page: This page is used for uploaded payment list page with different approval stages and final bank statement as well.
   
   # Creation By: Lalit Kumar Barik
   # Creation Date: 08/07/2021
   
   # Modification By: Lalit Kumar Barik
   # Modification Date: 11/08/2021
   
   # Linked Page(s): addpayentry.php, payassign.php, vwpaydetails.php
   # Database Tables: fin_payment_entry, fin_bankaccount, fin_banking_imports, fin_statement_preview
   
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Payment Overview : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
         <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">


      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
         startclock ();
         })
      </script>
      <script>
         $(document).ready(function() {
         $('#assgnPays, #cnfrmPays, #fnlPays').DataTable({
         pagingType: "full_numbers"
         }); 
         });
      </script>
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
                  <div class="col-lg-12 col-md-12 col-sm-12">
                      <?php
                      if (isset($_GET['accid'])) {
                      $accid = $_GET['accid'];
                      $accqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$accid'");
                      $fthacc = mysqli_fetch_object($accqr);
                      }
                      ?>
                   <h4 class="page-header p-3 mb-2">
                    <span class="text-danger"><?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?></span> Payment Overview
                  </h4>

                   </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                      <div class="text-right">
                        <button onClick='<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning fw-bolder">Back</button>
                      </div>
                    </div>
                 </div>

             <div class="row">
                <!-- Body Starts Here -->
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel tabbed-panel panel-info">
                         <!-- Approvals -->
                         <?php if(isset($msge)) { echo "<b><p style=color:#05b832;>".$msge."</p></b>"; } ?>
                            <div class="panel-heading clearfix">
                               <div class="panel-title pull-left"><strong style="color: #e50808;">Opening Balance of <?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?>: &#8377; <?php if (isset($_GET['accid'])) { echo $fthacc->accamount; } ?></strong>
                               </div>
                               <div class="pull-right">
                                  <ul class="nav nav-tabs fw-bolder">
                                     <li class="active">
                                      <a href="#initassgn" data-toggle="tab">Initial Assignment</a>
                                    </li>
                                     <li>
                                      <a href="#cnfrm" data-toggle="tab">Confirmation</a>
                                    </li>
                                     <li>
                                      <a href="#fnlstmnt" data-toggle="tab">Final Statement</a>
                                    </li>
                                  </ul>
                               </div>
                            </div>
                            <div class="panel-body">
                               <div class="tab-content">
                                  <div class="tab-pane fade in active" id="initassgn">
                                     <!------------------- Initial Assignment Table ------------------->
                                     <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="assgnPays">
                                           <thead>
                                              <tr class="bg-dark">
                                                 <th>#</th>
                                                 <th>Transaction Date</th>
                                                 <th>PR No.</th>
                                                 <th>Account No.</th>
                                                 <!-- <th>Payee Name</th> -->
                                                 <th>Transaction Type</th>
                                                 <th>Deposits</th>
                                                 <th>Withdrawals</th>
                                                 <!-- <th>Running Balance</th> -->
                                                 <th>Operations</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <?php
                                                 $bnkacc = $_GET['accid'];
                                                 $result = mysqli_query($con,"SELECT x.*, x.id as paymntid, y.*, y.id as stmntid FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND y.`status`='1' AND y.`bnkacc_id`='$bnkacc' AND x.`is_pay_aprvd`='0' ORDER BY x.`transac_dt` ASC");
                                                 $i=1;
                                                 while($fetch=mysqli_fetch_object($result))
                                                 {
                                                 ?>
                                              <tr>
                                                 <td><?php echo $i; ?></td>
                                                 <td><?php echo $fetch->transac_dt; ?></td>
                                                 <td><?php echo $fetch->pr_num; ?></td>
                                                 <td><?php echo $fetch->account_num; ?></td>
                                                 <!-- <td><?php // echo $fetch->payee_name; ?></td> -->
                                                 <td><?php echo $fetch->transac_type; ?></td>
                                                 <?php if ($fetch->transac_type == "Credit") { ?>
                                                 <td>
                                                    <?php echo "&#8377; ".$fetch->transac_amt; ?>
                                                 </td>
                                                 <td>&#8377; 0.00</td>
                                                 <?php } else { ?>
                                                 <td>&#8377; 0.00</td>
                                                 <td>
                                                    <?php echo "&#8377; ".$fetch->transac_amt; ?>
                                                 </td>
                                                 <?php } ?>
                                                 <!-- <td>&#8377; <?php // echo $fetch->running_amt; ?></td> -->
                                                 <td nowrap>
                                                    <?php // if ($fetch->payee_type == '') { ?>
                                                    <?php
                                                       $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
                                                       $fthpay = mysqli_fetch_object($chckqr);
                                                         if(mysqli_num_rows($chckqr) == 0) { 
                                                            if($fetch->pr_num!=''){?>
                                                              <a href="payment_assign/autopayassign.php?bimpid=<?php echo $fetch->paymntid; ?>"><button type="button" name='assigns' id='assigns' class='btn btn-danger btn-xs'><strong>Auto Assign</strong></button></a>
                                                            <?php } 
                                                            else {?>
                                                               <a href="payment_assign/payassign.php?bimpid=<?php echo $fetch->paymntid; ?>"><button type="button" name='assigns' id='assigns' class='btn btn-danger btn-xs'><strong>Manual Assign</strong></button></a>
                                                            <?php } ?>
                                                              <!-- <button type="button" name='assigns' id='assigns' class='btn btn-danger btn-xs' onclick='window.open("payassign.php?bimpid=<?php echo $fetch->paymntid; ?>", "_blank", "width=600, height=500");'><strong>Assign</strong></button> -->
                                                    <?php } else { ?>
                                                    <button type="button" name='assignd' id='assignd' class='btn btn-success btn-xs' onclick='window.open("addpayentry.php?bimpid=<?php echo $fetch->paymntid; ?>&peid=<?php echo $fthpay->id; ?>", "_blank", "width=1100, height=800");'><strong>Assigned</strong></button>
                                                    <?php }?>
                                                 </td>
                                              </tr>
                                              <?php $i++; } ?>
                                           </tbody>
                                        </table>
                                     </div>
                                     <!------------------- Initial Assignment End ------------------->
                                  </div>
                                  <div class="tab-pane fade" id="cnfrm">
                                     <!------------------- Confirmation Table ------------------->
                                     <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="cnfrmPays">
                                           <thead>
                                              <tr class="bg-dark">
                                                 <th>#</th>
                                                 <th>Transaction Date</th>
                                                 <th>PR No.</th>
                                                 <th>Account No.</th>
                                                 <!-- <th>Payee Name</th> -->
                                                 <th>Transaction Type</th>
                                                 <th>Deposits</th>
                                                 <th>Withdrawals</th>
                                                 <!-- <th>Running Balance</th> -->
                                                 <th>Operations</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <?php
                                                 $bnkacc = $_GET['accid'];
                                                 $result = mysqli_query($con, "SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' AND z.`bnkacc_id`='$bnkacc' ORDER BY y.`transac_dt` ASC");
                                                 
                                                 $i=1;
                                                 while($fetch=mysqli_fetch_object($result))
                                                 {
                                                 ?>
                                              <tr>
                                                 <td><?php echo $i; ?></td>
                                                 <td><?php echo $fetch->transac_dt; ?></td>
                                                 <td><?php echo $fetch->pr_num; ?></td>
                                                 <td><?php echo $fetch->account_num; ?></td>
                                                 <!-- <td><?php // echo $fetch->payee_name; ?></td> -->
                                                 <td><?php echo $fetch->transac_type; ?></td>
                                                 <?php if ($fetch->transac_type == "Credit") { ?>
                                                 <td>
                                                    <?php echo "&#8377; ".$fetch->transac_amt; ?>
                                                 </td>
                                                 <td>&#8377; 0.00</td>
                                                 <?php } else { ?>
                                                 <td>&#8377; 0.00</td>
                                                 <td>
                                                    <?php echo "&#8377; ".$fetch->transac_amt; ?>
                                                 </td>
                                                 <?php } ?>
                                                 <!-- <td>&#8377; <?php // echo $fetch->running_amt; ?></td> -->
                                                 <td nowrap>
                                                    <?php if($empid==43){ ?>
                                                    <a href="vwpaydetails.php?bimpid=<?php echo $fetch->bnkimpid; ?>&peid=<?php echo $fetch->payentid; ?>&accid=<?php echo $_GET['accid'] ?>&rvw" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Review</b></a>
                                                    <?php } ?>
                                                 </td>
                                              </tr>
                                              <?php $i++; } ?>
                                           </tbody>
                                        </table>
                                     </div>
                                     <!------------------- Confirmation End ------------------->
                                  </div>
                                  <div class="tab-pane fade" id="fnlstmnt">
                                     <!------------------- Final Statement Table------------------->
                                     <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="fnlPays">
                                           <thead>
                                              <tr class="bg-dark">
                                                 <th>#</th>
                                                 <th>Transaction Date</th>
                                                 <th>PR No.</th>
                                                 <th>Account No.</th>
                                                 <!-- <th>Payee Name</th> -->
                                                 <th>Transaction Type</th>
                                                 <th>Deposits</th>
                                                 <th>Withdrawals</th>
                                                 <th>Running Balance</th>
                                                 <th>Operations</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <?php
                                                 $bnkacc = $_GET['accid'];
                                                 $result = mysqli_query($con, "SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='2' AND z.`status`='1' AND z.`bnkacc_id`='$bnkacc' ORDER BY y.`transac_dt` ASC");
                                                 
                                                 $i=1;
                                                 $open_bal = $fthacc->accamount;
                                                 while($fth=mysqli_fetch_object($result))
                                                 {
                                                 ?>
                                              <tr>
                                                 <td><?php echo $i; ?></td>
                                                 <td><?php echo $fth->transac_dt; ?></td>
                                                 <td><?php echo $fth->pr_num; ?></td>
                                                 <td><?php echo $fth->account_num; ?></td>
                                                 <!-- <td><?php // echo $fth->payee_name; ?></td> -->
                                                 <td><?php echo $fth->transac_type; ?></td>
                                                 <?php if ($fth->transac_type == "Credit") { ?>
                                                 <td>
                                                    <?php echo "&#8377; ".$fth->transac_amt; ?>
                                                 </td>
                                                 <td>&#8377; 0.00</td>
                                                 <?php } else { ?>
                                                 <td>&#8377; 0.00</td>
                                                 <td>
                                                    <?php echo "&#8377; ".$fth->transac_amt; ?>
                                                 </td>
                                                 <?php } ?>
                                                 <td>
                                                    <?php 
                                                       if ($fth->transac_type == "Credit") {
                                                       $curr_amt = $open_bal + $fth->transac_amt; 
                                                       echo number_format($curr_amt,2); 
                                                       $open_bal = $curr_amt;
                                                       }
                                                       else {
                                                       $curr_amt = $open_bal - $fth->transac_amt; 
                                                       echo number_format($curr_amt,2); 
                                                       $open_bal = $curr_amt;
                                                       }
                                                       ?>
                                                 </td>
                                                 <!-- <td>&#8377; </td> -->
                                                 <td nowrap>
                                                    <a href="vwpaydetails.php?bimpid=<?php echo $fth->bnkimpid; ?>&peid=<?php echo $fth->payentid; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                 </td>
                                              </tr>
                                              <?php $i++; } ?>
                                           </tbody>
                                        </table>
                                     </div>
                                     <!------------------- Final Statement End ------------------->
                                  </div>
                               </div>
                            </div>
                        
                         <!-- <span style="font-size: 12px; color: #d36e05;"><strong>Opening Balance of <?php // if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?>: <span style="color: #119a0f;">&#8377; <?php // if (isset($_GET['accid'])) { echo $fthacc->accamount; } ?></span></strong></span> -->
                   
                      <!-- /.panel-body -->
                   </div>
                   <!-- /.panel -->
                </div>
                <!-- //Body Ends Here -->
             </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>
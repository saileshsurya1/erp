<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php');
require_once '../../new_header.php';
error_reporting(0);
 ?>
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
       }else if ($msg == '3') {
         $msge = "Payment has been rejected";
       } ?>
      <script type="text/javascript">
         window.setTimeout(function () {
         $accid = $_GET['accid']; 
         window.location = 'confirmation.php?accid=<?php echo $accid;?>';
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
                    <h4 class="page-header alert-success p-3 mb-2"><?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?> Payment Overview</h4>
                  </div>
                   
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                      <div class="text-right">
                      <a onclick="history.back();" class="btn btn-warning fw-bolder">Back</a>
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
                                    <li>
                                      <a href="mngpayoverview.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Initial Assignment</a>
                                    </li>
                                     <li class="active">
                                      <a href="confirmation.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Confirmation</a>
                                    </li>
                                     <li>
                                      <a href="finalstatement.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Final Statement</a>
                                    </li>
                                </ul>
                               </div>
                            </div>
                            <div class="panel-body">
                            <!-- search section -->
                           <div class="row">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction Form</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()"/>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction To</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()"/>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Payee Name</label>
                                    <select name="payee_name" id="payee_name" class="form-control select2" onChange="load_data('', 0)">
                                    <option value="">-- Select Payee Name-- </option>
                                       <?php
                                          $dptqry = "SELECT DISTINCT `payee_name` FROM `fin_banking_imports` ORDER by `payee_name` desc";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->payee_name . '">' . $getdptj->payee_name . '</option>';
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="reqfor">Request For</label>
                                    <select name="reqfor" id="reqfor" class="form-control select2" onChange="load_data('', 0)">
                                     <option value="">-- Select Request For-- </option>
                                       <?php
                                          $dptqry = "SELECT DISTINCT `trnscto` FROM `fin_payment_entry` ORDER by `trnscto` desc";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->trnscto . '">' . $getdptj->trnscto . '</option>';
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Account Number</label>
                                    <select name="account_num" id="account_num" class="form-control select2" onChange="load_data('', 0)">
                                    <option value="">-- Select Account Number-- </option>
                                       <?php
                                          $dptqry = "SELECT DISTINCT `account_num` FROM `fin_banking_imports` ORDER by `account_num` desc";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->account_num . '">' . $getdptj->account_num . '</option>';
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction Type</label>
                                    <select name="transac_type" id="transac_type" class="form-control select2" onChange="load_data('', 0)">
                                       <option value="">-- Select Transaction Type-- </option>
                                       <option value="Debit">Debit</option>
                                       <option value="Credit">Credit </option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <label for="pname">Search </label>
                                 <div class="form-group input-group ">
                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                    <span class="input-group-btn">
                                       <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                       </button>
                                    </span>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4 mt-2">
                                  <div class="num_rows">
                                      <!--Show Numbers Of Rows -->
                                      <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                          <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                          <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                          <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                          <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                          <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                          
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                                 <input type="hidden" name="bankaccid" id="bankaccid" value="<?php echo $_GET['accid'];?>"/>
                                 <input type="hidden" name="parameter" id="parameter" value="confirmation"/>
                                 <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $_SESSION['ERP_SESS_ID'];?>"/>
                                 <!-- <input type="button" name="filter" id="filter" value="Filter" class="btn btn-info" />  -->
                                 <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" /> 
                                 <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                              </div>
                           </div>
                           <!-- search end -->
                               <div class="tab-content" id="filterdata">
                                  <div class="tab-pane fade in active">
                                     <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="cnfrmPays">
                                           <thead>
                                              <tr class="bg-dark">
                                                <th id="sl_no">#</th>
                                                <th id="transac_dt">Transaction Date</th>
                                                <th  id="req_for">Request For</th>
                                                <th id="pr_no">PR No.</th>
                                                <th id="pyee_nm">Payee Name</th>
                                                <th id="acc_no">Account No</th>
                                                <th id="transc_type">Transaction Type</th>
                                                <th id="deposits">Deposits</th>
                                                <th id="withdrawal">Withdrawals</th>
                                                <th>Operations</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                           <?php
                                                 $bnkacc = $_GET['accid'];
                                                 $result1 = "SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' AND z.`bnkacc_id`='$bnkacc' ";
                                                 
                                                 ?>
                                           </tbody>
                                        </table>
                                     </div>
                                     <div id="rows_count"></div>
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
         <?php require_once('../../new_footer.php'); ?>
      </div>
      <!-- /#wrapper -->
     

<script type="text/javascript">

      $(document).ready(function(){
       $('#cnfrmPays th').addClass('sorting');  
        load_data(); 
      });

      $('#cnfrmPays th').on("click", function(){                 
        if ($(this).hasClass("desc")){
            $('#cnfrmPays th').removeClass('desc');
            $('#cnfrmPays th').removeClass('asc');
            $(this).addClass('asc');
            
        } else{
            $('#cnfrmPays th').removeClass('desc');
            $('#cnfrmPays th').removeClass('asc');
            $(this).addClass('desc');

            
        }
        load_data(); 
     }); 
     function load_data(current, start){
        var limit = $('#maxRows').val();
        
       
        var pgNm = "confirmation";  //sailesh 
        
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result1;?>";

        var from_date = $('#from_date').val();  
        var to_date = $('#to_date').val(); 
        var payee_name = $('#payee_name').val();  
        var account_num = $('#account_num').val(); 
        var transac_type = $('#transac_type').val(); 
        var req_for = $('#reqfor').val(); 
        var altbsurch = $('#altbsurch').val();

       if(from_date!='' && to_date!=''){
            query += " AND y.`transac_dt` BETWEEN '"+from_date+"' AND '"+to_date+"'";
        }
        else if(from_date!=''){
            query += " AND y.`transac_dt` = '"+from_date+"'";
        }
        else if(to_date!=''){
            query += " AND y.`transac_dt` = '"+to_date+"'";
        }
        if( payee_name!=''){
            query += " AND y.`payee_name` = '"+payee_name+"'";
        }
        if (transac_type != '') {
            query += " AND y.`transac_type` ='" + transac_type + "' ";
        }
        if (account_num != '') {
            query += " AND y.`account_num` ='" + account_num + "' ";
        }
        if (req_for != '') {
            query += " AND x.`trnscto` ='" + req_for + "' ";
        }

        if (altbsurch != '') {
            query += " AND (y.`transac_dt` LIKE '%" + altbsurch + "%' OR y.`payee_name` LIKE '%" + altbsurch + "%' OR y.`transac_type` LIKE '%" + altbsurch + "%' OR y.`account_num` LIKE '%" + altbsurch + "%' OR y.`transac_amt` LIKE '%" + altbsurch + "%' OR x.`trnscto` LIKE '%"+altbsurch+"%')";
        }

        
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = "ORDER BY y.`transac_dt` ASC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `y`.`id` ";
        }
        if (field == 'transac_dt') {
            query += " ORDER BY `y`.`transac_dt` ";
        }
        if (field == 'req_for') {
            query += " ORDER BY `x`.`trnscto` ";
        }
        if (field == 'pr_no') {
            query += " ORDER BY `y`.`pr_num`";
        }
        if (field == 'pyee_nm') {
            query += " ORDER BY `y`.`payee_name`";
        }
        if (field == 'acc_no') {
            query += "ORDER BY `y`.`account_num`";
        }
        if (field == 'transc_type') {
            query += " ORDER BY `y`.`transac_type`";
        }
        if (field == 'deposits') {
            query += " ORDER BY `y`.`transac_amt`";
        }
        if (field == 'withdrawal') {
            query += " ORDER BY `y`.`transac_amt` ";
        }


        query += sortby;
        //alert(query);
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/finance/payment_overview/getmngoverview.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start},                    
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success:function(data)
            {
               // alert(data);
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
      }
    function navPage(current){
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
    }

   
     function handleDateSelection() {
      var startDate = document.getElementById("from_date").value;
      var endDate = document.getElementById("to_date").value;
      load_data('', 0);
     }

     function downloadexcel() {

      var from_date = $('#from_date').val();  
      var to_date = $('#to_date').val(); 
      var payee_name = $('#payee_name').val();  
      var account_num = $('#account_num').val(); 
      var transac_type = $('#transac_type').val(); 
      var req_for = $('#reqfor').val(); 
      var altbsurch = $('#altbsurch').val();
      var bankaccid = $('#bankaccid').val();

      window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment_overview/confirmation_excel.php?from_date=" + from_date
      + "&to_date="+to_date + "&payee_name="+payee_name + "&account_num="+account_num+"&transac_type="+transac_type+ "&altbsurch="+altbsurch + "&bankaccid="+ bankaccid + "&req_for=" + req_for);

      }
</script>

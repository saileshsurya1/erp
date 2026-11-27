<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module
   # Page Name: vwpaydetails.php
   # About Page: This page is used for payment view page.
           
   # Creation By: Gayatri Gochhayat
   # Creation Date: 08/07/2022
   
   # Linked Page(s): mngpayoverview.php
   # Database Tables: fin_banking_imports, fin_statement_preview, fin_bankaccount, prj_organisation, mstr_emp, fin_payment_entry, fin_payment_entry_vendor, prj_vendor, fin_payment_entry_supplier, prj_supplier, fin_payment_entry_transporter, prj_transport, fin_payment_entry_employee, fin_payment_entry_owner_withdraw, fin_payment_entry_emi, fin_payment_entry_gst, fin_payment_entry_others
   
   -->
<?php
   $history="-1";
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Payment Overview: Suryam Group</title>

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
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>    
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <?php
            if (isset($_GET['bimpid'])) {
              $bimpid = $_GET['bimpid'];
              $getimps = mysqli_query($con, "SELECT x.*, x.`id` as bnkimpid, y.*, y.`id` as stmntid, z.accnm, a.organisation, b.id AS empid, b.fullname FROM `fin_banking_imports` x, `fin_statement_preview` y, `fin_bankaccount` z, `prj_organisation` a, `mstr_emp` b WHERE x.`preview_id`=y.`id` AND y.`bnkacc_id`=z.`id` AND y.`orgnstn_id`=a.`id` AND y.`upload_by`=b.`id` AND y.`status`='1' AND x.`id`='$bimpid'");
              $fetchimps = mysqli_fetch_object($getimps);
            }
            ?>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="page-header alert-success p-3 mb-2 text-center fw-bolder text-uppercase" style="color: #900c09;">
                      View Payment Overview
                     </h3>
                 </div>
              </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="billentry-topsec">
                        <div class="float-right mb-2">
                             <button onclick="history.back();" class="btn btn-warning btn-xs fw-bolder">Back</button>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                  <div class="row" style="margin: auto;">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5 class="fw-bolder border-bottom" style="color: #148c98;">Uploaded Payment Details</h5>
                     </div>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  
                        <div class="form-row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Payment Under Organisation: </label>
                                 <?php echo $fetchimps->organisation; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Payment Under Bank Account Name: </label>
                                 <?php echo $fetchimps->accnm; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Statement Uploaded By: </label>
                                 <?php echo $fetchimps->fullname; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Statement Uplaoded On: </label>
                                 <?php echo $fetchimps->upload_dt; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Payment Transaction Date: </label>
                                 <?php echo $fetchimps->transac_dt; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Payment Request(PR) Number: </label>
                                 <?php echo $fetchimps->pr_num; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Account Number: </label>
                                 <?php echo $fetchimps->account_num; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Transaction Type: </label>
                                 <?php echo $fetchimps->transac_type; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Transaction Amount: </label>
                                 <?php echo "&#8377; ".$fetchimps->transac_amt; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Payee Name: </label>
                                 <?php echo $fetchimps->payee_name; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Description: </label>
                                 <?php echo $fetchimps->dscrptn; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Reference: </label>
                                 <?php echo $fetchimps->reference; ?>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="clearfix"></div>
                     <?php 
                        if (isset($_GET['peid'])) {
                          $pechkqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `bnkimprt_id`='$fetchimps->bnkimpid' AND `statement_id`='$fetchimps->stmntid'");
                          $fthpes = mysqli_fetch_object($pechkqr);
                        ?>
              
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <h5 class="fw-bolder border-bottom" style="color: #148c98;">Assigned Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Organisation Name: </label>
                                    <?php 
                                       if ($fthpes->orgnsn_name != 0) {
                                         $getorgqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fthpes->orgnsn_name'");
                                         $fchorg = mysqli_fetch_object($getorgqr);
                                         echo $fchorg->organisation;
                                       }
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Request Number: </label>
                                    <?php echo $fthpes->preqnum ? $fthpes->preqnum:"Not Given"; ?>
                                 </div>
                              </div>
                           </div>
                           <!-- <div class="col-lg-6">
                              <div class="form-group">
                                <label>Project Name: </label>
                                <?php 
                                 // if ($fthpes->projectnm != 0) {
                                 //   $getprjqr = mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE `id`='$fthpes->projectnm'");
                                 //   $fchprj = mysqli_fetch_object($getprjqr);
                                 //   echo $fchprj->pname;
                                 // }
                                 // else {
                                 //   echo "<span style='color: #ff0000;'>NA</span>";
                                 // }
                                 ?>
                              </div>
                              </div>
                              <div class="col-lg-6">
                              <div class="form-group">
                                <label>Sub-Project Name: </label>
                                <?php 
                                 // if ($fthpes->subprjnm != 0) {
                                 //   $gtsbprjqr = mysqli_query($con, "SELECT `spname` FROM `prj_subproject` WHERE `id`='$fthpes->subprjnm'");
                                 //   $fchsbprj = mysqli_fetch_object($gtsbprjqr);
                                 //   echo $fchsbprj->spname;
                                 // }
                                 // else {
                                 //   echo "<span style='color: #ff0000;'>NA</span>";
                                 // }
                                 ?>
                              </div>
                              </div>
                              <div class="col-lg-6">
                              <div class="form-group">
                                <label>Billing Milestone: </label>
                                <?php 
                                 // if ($fthpes->billmile != 0) {
                                 //   $gtbmqr = mysqli_query($con, "SELECT `sub_bms` FROM `prj_sub_bms` WHERE `id`='$fthpes->billmile'");
                                 //   $fchbm = mysqli_fetch_object($gtbmqr);
                                 //   echo $fchbm->sub_bms;
                                 // }
                                 // else {
                                 //   echo "<span style='color: #ff0000;'>NA</span>";
                                 // }
                                 ?>
                              </div>
                              </div> -->
                        </div>
                  
                     <!-- Vendor Details -->
                     <div class="clearfix"></div>
                     <?php 
                        if ($fthpes->trnscto == "Vendor") {
                          $vnqr = mysqli_query($con, "SELECT x.*, y.vendor_name FROM `fin_payment_entry_vendor` x, `prj_vendor` y WHERE x.`vndrnm`=y.`id` AND x.`payent_id`='$fthpes->id'");
                          $fthvndrs = mysqli_fetch_object($vnqr);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Vendor Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Vendor Name: </label>
                                 <?php echo $fthvndrs->vendor_name; ?>
                              </div>
                           </div>
                        </div>
                     <?php } ?>
                     <!-- End of Vendor Details -->
                     <!-- Supplier Details -->
                     <?php
                        if ($fthpes->trnscto == "Supplier") {
                          $supqr = mysqli_query($con, "SELECT x.*, y.supplier_name FROM `fin_payment_entry_supplier` x, `prj_supplier` y WHERE x.`suplrnm`=y.`id` AND x.`payent_id`='$fthpes->id'");
                          $fthsups = mysqli_fetch_object($supqr);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Supplier Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Supplier Name: </label>
                                    <?php echo $fthsups->supplier_name; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>PO Number: </label>
                                    <?php 
                                       if ($fthsups->ponum != '') {
                                         echo $fthsups->ponum;
                                       }
                                       else {
                                         echo "<span style='color: #ff0000;'>NA</span>";
                                       }
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>PO Amount: </label>
                                    <?php 
                                       if ($fthsups->poamnt != '') {
                                         echo $fthsups->poamnt;
                                       }
                                       else {
                                         echo "<span style='color: #ff0000;'>NA</span>";
                                       }
                                       ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                    
                     <?php } ?>
                     <!-- End of Supplier Details -->
                     <!-- Transporter Details -->
                     <?php
                        if ($fthpes->trnscto == "Transporter") {
                          $trnqr = mysqli_query($con, "SELECT x.*, y.transport_name FROM `fin_payment_entry_transporter` x, `prj_transport` y WHERE x.`trnsprtr_name`=y.`id` AND x.`payent_id`='$fthpes->id'");
                          $fthtrns = mysqli_fetch_object($trnqr);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Transporter Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Transporter Name: </label>
                                 <?php echo $fthtrns->transport_name; ?>
                              </div>
                           </div>
                        </div>
                  
                     <?php } ?>
                     <!-- End of Transporter Details -->
                     <!-- Employee Details -->
                     <?php
                        if ($fthpes->trnscto == "Employee") {
                          $emplqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_entry_employee` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`payent_id`='$fthpes->id'");
                          $fthempls = mysqli_fetch_object($emplqr);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Employee Details</h5>
                        </div>
                     
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Employee Name: </label>
                                    <?php echo $fthempls->fullname; ?>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Employee Code: </label>
                                    <?php echo $fthempls->empcode; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     <?php } ?>
                     <!-- End of Employee Details -->
                     <!-- Owner Withdraw Details -->
                     <?php 
                        if ($fthpes->trnscto == "Owner Withdraw") {
                          $ownrwdqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_entry_owner_withdraw` x, `mstr_emp` y WHERE x.`owname`=y.`id` AND x.`payent_id`='$fthpes->id'");
                          $fthowdtls = mysqli_fetch_object($ownrwdqr);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Owner Withdraw Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="form-row">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label>Name: </label>
                                       <?php echo $fthowdtls->fullname; ?>
                                    </div>
                                 </div>
                           </div>
                        </div>
                     <?php } ?>
                     <!-- End of Owner Withdraw Details -->
                     <!-- EMI Details -->
                     <?php 
                        if ($fthpes->trnscto == "EMI") {
                          $emiqr = mysqli_query($con, "SELECT x.*, y.laccn FROM `fin_payment_entry_emi` x, `fin_loan` y WHERE x.`loanaccno`=y.`id` AND x.`payent_id`='$fthpes->id'");
                          $fthemidtls = mysqli_fetch_object($emiqr);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">EMI Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Loan Account Number: </label>
                                    <?php echo $fthemidtls->laccn; ?>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Issuing Bank/NBFC/Others: </label>
                                    <?php echo $fthemidtls->bnknbfco; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     <?php } ?>
                     <!-- End of EMI Details -->
                     <!-- GST Details -->
                     <?php 
                        if ($fthpes->trnscto == "GST") {
                          $gstdqr = mysqli_query($con, "SELECT x.*, y.sname, z.organisation as org FROM `fin_payment_entry_gst` x, `prj_state` y, `prj_organisation` z WHERE x.`state_nm`=y.`id` AND x.`organisation`=z.`id` AND x.`payent_id`='$fthpes->id'");
                          $fthgstdtls = mysqli_fetch_object($gstdqr);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">GST Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6' col-xs-12">
                                 <div class="form-group">
                                    <label>Organisation Name: </label>
                                    <?php echo $fthgstdtls->org; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6' col-xs-12">
                                 <div class="form-group">
                                    <label>State: </label>
                                    <?php echo $fthgstdtls->sname; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6' col-xs-12">
                                 <div class="form-group">
                                    <label>GSTIN No.: </label>
                                    <?php echo $fthgstdtls->gstnum; ?>
                                 </div>
                              </div>
                           </div>  
                        </div>
                     <div class="clearfix"></div>
                     <?php } ?>
                     <!-- End of GST Details -->
                     <!-- DD Details -->
                     <?php 
                        if ($fthpes->trnscto == "DD") {
                        $pechkqrdd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_dd` WHERE `payent_id`='$fthpes->id'");
                        $fthpesdd = mysqli_fetch_object($pechkqrdd);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">DD Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>DD No.: </label>
                                    <?php
                                       $ddid = $fthpesdd->ddno;
                                       $orgdd = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$ddid'");
                                       $total_results = mysqli_num_rows($orgdd);
                                       if($total_results>0)
                                       {
                                         while ($fthodd = mysqli_fetch_object($orgdd)) { 
                                           echo $fthodd->dd_no;
                                         } 
                                       }else{
                                         echo "No Records Found";
                                       }
                                       
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Purpose: </label>
                                    <?php echo $fthpesdd->purpose; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Expense Reasons: </label>
                                    <?php 
                                       $exprsnid = $fthpesdd->exprsn;
                                       $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `id`='$exprsnid'");
                                        while ($fthbms = mysqli_fetch_object($getbmsqr)) { 
                                         echo $fthbms->subtypenm;
                                       }
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Benificiary: </label>
                                    <?php
                                       $benificid = $fthpesdd->benificiary;
                                       $sql = mysqli_query($con,"SELECT lnkwith,col_nm FROM fin_grouping_subtype WHERE `id`='$exprsnid'");
                                       $res = mysqli_fetch_object($sql);
                                       $lnkwith=$res->lnkwith;
                                       $col_nm=$res->col_nm;
                                         if($col_nm!='')
                                       { 
                                           if($exprsnid==11 || $exprsnid==12 || $exprsnid==70)$where=" WHERE `id`=$benificid ";
                                           else $where="";
                                          $qury=mysqli_query($con,"SELECT id,$col_nm FROM $lnkwith WHERE `id`=$benificid");
                                          ?>
                                    <?php  while($row = mysqli_fetch_object($qury)) 
                                       {
                                        echo $row->$col_nm;
                                       }
                                       }else
                                       {
                                       echo "NA";
                                       }
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthpesdd->dd_message; ?>
                                 </div>
                              </div>
                           </div>  
                        </div>

                     <?php } ?>
                     <!-- End of DD Details -->
                     <!-- DD Details -->
                     <?php 
                        if ($fthpes->trnscto == "FD") {
                        $pechkqrdd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_fd` WHERE `payent_id`='$fthpes->id'");
                        $fthpesdd = mysqli_fetch_object($pechkqrdd);
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <h5 class="fw-bolder border-bottom" style="color: #148c98;">FD Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>FD No.: </label>
                                    <?php
                                       $fdid = $fthpesdd->fdno;
                                       $orgfd = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdid'");
                                       $total_results = mysqli_num_rows($orgfd);
                                       if($total_results>0)
                                       {
                                         while ($fthofd = mysqli_fetch_object($orgfd)) { 
                                           echo $fthofd->fd_no;
                                         } 
                                       }else{
                                         echo "No Records Found";
                                       }
                                       
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Purpose: </label>
                                    <?php echo $fthpesdd->fdpurpose; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthpesdd->fd_message; ?>
                                 </div>
                              </div>
                            </div>  
                        </div>
                     <?php } ?>
                     <!-- End of FD Details -->
                     <!-- Cheque Details -->
                     <?php 
                        if ($fthpes->trnscto == "Cheque") {
                        $pechkqrdd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_chq` WHERE `payent_id`='$fthpes->id'");
                        $fthpesdd = mysqli_fetch_object($pechkqrdd);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Cheque Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Cheque No.: </label>
                                    <?php
                                       $chqid = $fthpesdd->chqno;
                                       $orgdd = mysqli_query($con, "SELECT * FROM `chqissueentry` WHERE `id`='$chqid'");
                                       $total_results = mysqli_num_rows($orgdd);
                                       if($total_results>0)
                                       {
                                         while ($fthodd = mysqli_fetch_object($orgdd)) { 
                                           echo $fthodd->chqno;
                                         } 
                                       }else{
                                         echo "No Records Found";
                                       }
                                       
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Purpose: </label>
                                    <?php echo $fthpesdd->purpose; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Client: </label>
                                    <?php 
                                       $chqclientid = $fthpesdd->chqclient;
                                       $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `id`='$chqclientid'");
                                        while ($fthbms = mysqli_fetch_object($getbmsqr)) { 
                                         echo $fthbms->subtypenm;
                                       }
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthpesdd->chqmessage; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="clearfix"></div>
                     <?php } ?>
                     <!-- End of Cheque Details -->
                     <!-- Salary Advance Details -->
                     <?php 
                        if ($fthpes->trnscto == "Salary Advance") {
                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_sal_adv` WHERE `payent_id`='$fthpes->id'");
                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                        $count  = mysqli_num_rows($pechkqrsa); 
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Salary Advance Details</h5>
                        </div>
                 
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Amount: </label>
                                    <?php echo $fetchimps->transac_amt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Benificiary A/c: </label>
                                    <?php
                                       $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='$fthpessa->fullname_id'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->fullname;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Remarks: </label>
                                    <?php echo $fthpessa->message; ?>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>ESA ID: </label>
                                    <?php echo $fthpessa->esadv_id; ?>
                                 </div>
                              </div>
                           </div> 
                        </div>

                     <?php } ?>
                     <!-- End of Salary Advance Details -->
                     <!-- Loan Advance Details -->
                     <?php 
                        if ($fthpes->trnscto == "Loan Advance") {
                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_loan_adv` WHERE `payent_id`='$fthpes->id'");
                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                        $count  = mysqli_num_rows($pechkqrsa); 
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Loan Advance Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Amount: </label>
                                    <?php echo $fthpessa->l_amount; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Benificiary A/c: </label>
                                    <?php
                                       $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='$fthpessa->fullname_id'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->fullname;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Loan Id: </label>
                                    <?php echo $fthpessa->loan_id; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Remarks: </label>
                                    <?php echo $fthpessa->message; ?>
                                 </div>
                              </div>
                           </div>
                        </div>

                     <?php } ?>
                     <!-- End of Loan Advance Details -->
                     <!-- Asset Finance Details -->
                     <?php 
                        if ($fthpes->trnscto == "Asset Finance") {
                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_asset_fin` WHERE `payent_id`='$fthpes->id'");
                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                        $count  = mysqli_num_rows($pechkqrsa); 
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Asset Finance Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Amount: </label>
                                    <?php echo $fetchimps->transac_amt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Benificiary A/c: </label>
                                    <?php
                                       $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='$fthpessa->name_id'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->fullname;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>AF Id: </label>
                                    <?php echo $fthpessa->astfinl_id; ?>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Remarks: </label>
                                    <?php echo $fthpessa->message; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     <?php } ?>
                     <!-- End of Asset Finance Details -->
                     <!-- LC Processing Details -->
                     <?php 
                        if ($fthpes->trnscto == "LC Processing") {
                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_lc` WHERE `payent_id`='$fthpes->id'");
                        $row = mysqli_fetch_object($pechkqrsa);
                        
                        $bimpid = $_GET['bimpid'];
                        $peid = $_GET['peid'];
                        $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
                        $row = mysqli_fetch_object($fetch);
                        
                        if ($row->trnscto == 'LC Processing') {
                          $pid = $row->id;
                          $fthlc = mysqli_query($con,"SELECT * FROM `fin_payment_entry_lc` WHERE `payent_id`='$pid'");
                          $salc = mysqli_fetch_object($fthlc);
                        }
                        
                        $query = mysqli_query($con,"SELECT x.*,c.`lcnum`, c.`amnt`, y.`organisation`, a.`supplier_name`,b.`fullname` FROM `fin_lcasgn` x,`prj_organisation` y,`prj_supplier` a,`mstr_emp` b,`fin_lce` c WHERE x.`orgid`=y.`id`  AND x.`splrid`=a.`id` AND x.`created_by`=b.`id` AND x.`status`='1' AND x.`lcnumid`='$salc->lc_id' and x.`lcnumid`=c.`id` ORDER BY x.`id` DESC");
                        $fetcheddata = mysqli_fetch_object($query);
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <h5 class="fw-bolder border-bottom" style="color: #148c98;">LC Processing</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <h4 class="fw-bolder text-center" style="text-decoration: underline; color: #37909e;">LC Processing</h4>
                           <div class="form-row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="org_id">LC No. :</label>
                                    <?php echo $fetcheddata->lcnum; ?>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="org_id">Client :</label>
                                    <?php echo $fetcheddata->supplier_name; ?>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <label for="type">Amount :</label>
                                 <?php
                                    // echo $fetcheddata->lcamnt; 
                                    echo $fetcheddata->amnt;
                                    ?>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <label for="type">Transaction Dt :</label>
                                 <?php echo $fetcheddata->dt; ?>
                              </div>
                           </div>
                  
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="table-responsive">
                                 <table class="table table-bordered w-100" id="dynamic_field">
                                    <thead class="thead-dark">
                                       <tr>
                                          <th>Sl. No.</th>
                                          <th>Invoice No.</th>
                                          <th>Invoice Dt</th>
                                          <th>Amount</th>
                                       </tr>
                                    </thead>
                                    <tbody class="input_fields_wrap" id="tableresult">
                                       <?php
                                          $sqlquery=mysqli_query($con,"SELECT u.*, b.* FROM fin_lcasgn_dtls u, fin_payment_entry_lc_inv_charg b WHERE u.id = b.inv_no AND b.lcp_id='$salc->id' order by b.`id` desc");
                                          
                                          if($sqlquery->num_rows>0)
                                          {
                                            $sl=1; 
                                            while($data=mysqli_fetch_object($sqlquery))
                                            { 
                                              $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$data->PO_uniq_id."' order by `id` desc");
                                              $data_invc_no=mysqli_fetch_object($invc_no);
                                            ?>
                                       <tr>
                                          <td><?php echo $sl++; ?></td>
                                          <td><?php echo $data_invc_no->inv_no; ?></td>
                                          <td><?php echo $data_invc_no->invc_dte; ?></td>
                                          <td><?php echo $data->invcamnt; ?></td>
                                       </tr>
                                       <?php 
                                          }
                                          } 
                                          ?>
                                    </tbody>
                                    <tfoot>
                                       <?php
                                          $sqlqueryothr=mysqli_query($con,"SELECT * FROM `fin_payment_entry_lc_oth_charg` WHERE `lcp_id`='$salc->id' order by`id` desc");
                                            $cntdtothr=mysqli_num_rows($sqlqueryothr); 
                                            if($cntdtothr>0){
                                              $sl=1; 
                                              while($dataothr=mysqli_fetch_object($sqlqueryothr)){ 
                                          ?>
                                       <tr>
                                          <td style="color:blue;" align="right" colspan="2">
                                             <label for="ltr_ctg_nm">Other :</label>
                                          </td>
                                          <td style="color:blue;" align="right">
                                             <input type="text" class="form-control persum" value="<?php echo $dataothr->other_crg; ?>" readonly>
                                          </td>
                                          <td style="color:blue;" align="right">
                                             <input type="text" class="form-control persum" value="<?php echo $dataothr->other_amt; ?>" readonly>
                                          </td>
                                          
                                       </tr>
                                       <?php }} ?>
                                       <tr>
                                          <td></td>
                                          <td style="color:blue;" align="right" colspan="2">
                                             <label for="ltr_ctg_nm">Total :</label>
                                          </td>
                                          <td style="color:blue;" align="center">
                                             <input type="text" class="form-control" name="total_amt" id="total_amt" value="<?php echo $salc->total_amt ?>" readonly>
                                          </td>
                                          
                                       </tr>
                                    </tfoot>
                                 </table>
                              </div>
                           </div>
                           <div class="col-lg-12" id="rent_bind">
                           </div>
                        </div>
                     <?php } ?>
                     <!-- End of LC Processing Details -->
                     <?php 
                        if ($fthpes->trnscto == "Salary Processing") {
                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_sal_pro` WHERE `payent_id`='$fthpes->id'");
                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                        $count  = mysqli_num_rows($pechkqrsa); 
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <h5 class="fw-bolder border-bottom" style="color: #148c98;">Salary Processing</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Amount: </label>
                                    <?php echo $fetchimps->transac_amt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Benificiary A/c: </label>
                                    <?php
                                       $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='$fthpessa->benif_acc'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->fullname;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Month: </label>
                                    <?php echo $fthpessa->month; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Location: </label>
                                    <?php
                                       $eq = mysqli_query($con, "SELECT * FROM `hr_location` WHERE `id`='$fthpessa->location'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->lname;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Remarks: </label>
                                    <?php echo $fthpessa->sp_remarks; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                      <div class="clearfix"></div>
                     <?php } ?>
                     <!-- Expense Deatils -->
                     <?php 
                        if ($fthpes->trnscto == "Expense") {
                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_expense` WHERE `payent_id`='$fthpes->id'");
                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                        $count  = mysqli_num_rows($pechkqrsa); 
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <h5 class="fw-bolder border-bottom" style="color: #148c98;">Expense</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Expense for: </label>
                                    <?php
                                       $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='$fthpessa->expns_for'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->fullname;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Employee Code: </label>
                                    <?php echo $fthpessa->exp_for_empcode; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Project: </label>
                                    <?php 
                                    $eq = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$fthpessa->prjct'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->pname;
                                     ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Sub-Project: </label>
                                    <?php
                                       $eq = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$fthpessa->sub_prjct'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->spname;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Billing Milestone: </label>
                                    <?php
                                    $eq = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$fthpessa->bmsnm'");
                                        $egq = mysqli_fetch_object($eq);
                                       echo  $egq->sub_bms;?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Request No: </label>
                                    <?php echo $fthpessa->expreqno; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Request Amount: </label>
                                    <?php echo $fthpessa->paid_exp_amt; ?>
                                 </div>
                              </div>
                              <?php if ($expnspe->other_charge!="") { ?>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Other Charges: </label>
                                    <?php echo $fthpessa->other_charge; ?>
                                 </div>
                              </div>
                              <?php  } ?>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Other Amount: </label>
                                    <?php echo $fthpessa->other_charge_amnt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                 <div class="form-group">
                                    <label>Total Amount: </label>
                                    <?php echo $fthpessa->total_amnt; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                      <div class="clearfix"></div>
                     <?php } ?>
                     <!-- End of Expense -->
                     <!-- Loan Assignment Details -->
                     <?php 
                        if ($fthpes->trnscto == "Loan Assignment") {
                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_term_loan_oth` WHERE `payent_id`='$fthpes->id'");
                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                        $count  = mysqli_num_rows($pechkqrsa); 
                        $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$fthpessa->oth_char'");
                        $othr = mysqli_fetch_object($getheadqr);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Loan Assignment</h5>
                        </div>

                        <div class="row">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <h4 class="fw-bolder text-center" style="text-decoration: underline; color: #37909e;">Loan Assignment</h4>
                           </div>
                           <div class="form-row">
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="org_id">Loan No. :</label>
                                    <?php echo $fthpessa->loan_id; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="org_id">Institution Name :</label>
                                    <?php
                                       $sql = "SELECT `inst_type` FROM `fin_loan_master` WHERE `reffno`='$fthpessa->loan_id'";
                                       $res = mysqli_query($con, $sql);
                                       $row = mysqli_fetch_object($res);
                                       echo $inst_type=$row->inst_type;
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <label for="type">Type :</label>
                                 <?php echo $fthpessa->pay_type; ?>
                              </div>
                           </div>
                           <div class="col-lg-12" style="margin-top: 10px;">
                              <?php if ($fthpessa->pay_type=="EMI") { ?>
                              <div class="col-lg-12" id="tblemi" style="margin-top: 10px;overflow-y:scroll;">
                                 <div class="form-group" id="tableresult">
                                    <table class="table table-bordered table-condensed table-striped">
                                       <thead>
                                          <tr style="background-color:#00CC99; color:#FFF">
                                             <td class="text-center" colspan="10"> EMI </td>
                                          </tr>
                                          <tr>
                                             <th class="text-center">Sl No</th>
                                             <th class="text-center">EMI Date</th>
                                             <th class="text-center">Amount</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $peid = $_GET['peid'];
                                             $result = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `payent_id`='$peid'");
                                             $i=1;
                                             while($fetch=mysqli_fetch_object($result))
                                             {
                                             ?>
                                          <tr>
                                             <td class="text-center"><?php echo $i; ?></td>
                                             <td class="text-center"><?php echo $fetch->emi_dt; ?></td>
                                             <td class="text-center"><?php echo $fetch->emi_amt; ?></td>
                                          </tr>
                                          <?php $i++; } ?>
                                          <tr>
                                             <td style="color:blue;" align="center" colspan="1">
                                                <label for="ltr_ctg_nm">Other :</label>
                                             </td>
                                             <td style="color:blue;" align="center" colspan="1">
                                                <input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi"  value="<?php echo $othr->subtypenm;?>" readonly placeholder="Charges">
                                             </td>
                                             <td style="color:blue;" align="center">
                                                <input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi"  value="<?php echo $fthpessa->othr_amt;?>" readonly placeholder="Charges">
                                             </td>
                                          </tr>
                                          <tr>
                                             <td style="color:blue;" align="center" colspan="1">
                                                <label for="ltr_ctg_nm">Total :</label>
                                             </td>
                                             <td style="color:blue;" align="center">
                                                <input type="text" class="form-control persum" name="other_amt" id="other_amt" readonly value="<?php echo $fthpessa->tot_amt;?>" placeholder="Charges">
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <?php }elseif ($fthpessa->pay_type=="Cash") { ?>
                              <div class="col-lg-12" style="margin-top: 10px;" id="tblcash">
                                 <div class="form-group">
                                    <table class="table table-bordered table-condensed table-striped">
                                       <tbody>
                                          <tr>
                                             <td style="color:blue;" align="center" colspan="1">
                                                <label for="ltr_ctg_nm">Amount :</label>
                                             </td>
                                             <td style="color:blue;" align="center">
                                                <input type="text" class="form-control" name="cashamt" id="cashamt" readonly value="<?php echo $fthpessa->cash_amt;?>">
                                             </td>
                                          </tr>
                                          <tr>
                                             <td style="color:blue;" align="center" colspan="1">
                                                <label for="ltr_ctg_nm">Other :</label>
                                             </td>
                                             <td style="color:blue;" align="center" colspan="2">
                                                <input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi"  value="<?php echo $othr->subtypenm;?>" readonly placeholder="Charges">
                                             </td>
                                             <td style="color:blue;" align="center">
                                                <input type="text" class="form-control persum" name="other_amt_cash" id="other_amt_cash"  value="<?php echo $fthpessa->othr_amt;?>" readonly placeholder="Charges">
                                             </td>
                                          </tr>
                                          <tr>
                                             <td style="color:blue;" align="center" colspan="1">
                                                <label for="ltr_ctg_nm">Total :</label>
                                             </td>
                                             <td style="color:blue;" align="center">
                                                <input type="text" class="form-control persum" name="other_amt" id="other_amt" readonly value="<?php echo $fthpessa->tot_amt;?>" placeholder="Charges">
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <?php }elseif ($fthpessa->pay_type=="Others") { ?>
                              <div class="col-lg-12" style="margin-top: 10px;" id="tblothr">
                                 <div class="form-group">
                                    <table class="table table-bordered table-condensed table-striped">
                                       <tbody>
                                          <tr>
                                             <td style="color:blue;" align="center" colspan="1">
                                                <label for="ltr_ctg_nm">Other :</label>
                                             </td>
                                             <td style="color:blue;" align="center" colspan="2">
                                                <input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi" value="<?php echo $othr->subtypenm;?>" readonly placeholder="Charges">
                                             </td>
                                             <td style="color:blue;" align="center">
                                                <input type="text" class="form-control persum" name="other_amt" id="other_amt" readonly value="<?php echo $fthpessa->othr_amt;?>" placeholder="Charges">
                                             </td>
                                          </tr>
                                          <tr>
                                             <td style="color:blue;" align="center" colspan="1">
                                                <label for="ltr_ctg_nm">Total :</label>
                                             </td>
                                             <td style="color:blue;" align="center">
                                                <input type="text" class="form-control persum" name="other_amt" id="other_amt" readonly value="<?php echo $fthpessa->tot_amt;?>" placeholder="Charges">
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <?php } ?>
                           </div>
                           <div class="col-lg-12" id="rent_bind">
                           </div>
                        </div>
                        <div class="clearfix"></div>
                     <?php } ?>
                     <!-- End of LC Processing Details -->
                     <!-- Bank Transfer Details -->
                     <?php 
                        if ($fthpes->trnscto == "Bank Transfer") {
                        $pechkqrbt = mysqli_query($con, "SELECT * FROM `fin_payment_entry_bank_trans` WHERE `payent_id`='$fthpes->id'");
                        $fthpesbt = mysqli_fetch_object($pechkqrbt);
                        $count  = mysqli_num_rows($pechkqrbt); 
                        
                        $orgfetch = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$fthpesbt->org_nm'");
                        $orgrow = mysqli_fetch_object($orgfetch);
                        
                        $bnkfetch = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$fthpesbt->bnkaccnt'");
                        $bnkrow = mysqli_fetch_object($bnkfetch);
                        
                        $bnkaccfetch = mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`='$bnkrow->bnkname'");
                        $bnkaccrow = mysqli_fetch_object($bnkaccfetch);
                        
                        $locqry=mysqli_query($con,"SELECT * FROM `fin_location` WHERE `id`='$bnkaccrow->location'");
                        $getloc = mysqli_fetch_object($locqry);
                        ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                             <h5 class="fw-bolder border-bottom" style="color: #148c98;">Bank Transfer Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Amount: </label>
                                    <?php echo $fetchimps->transac_amt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Organization: </label>
                                    <?php
                                       echo $orgrow->organisation;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Bank Allias Name: </label>
                                    <?php echo $bnkrow->accnm; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Bank Acc no.: </label>
                                    <?php
                                       echo $bnkrow->accntnum;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Branch: </label>
                                    <?php
                                       echo $bnkaccrow->branch;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Location: </label>
                                    <?php
                                       echo $getloc->lname;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>IFSC Code: </label>
                                    <?php
                                       echo $bnkaccrow->ifsc;
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>CIF No/ CRN No: </label>
                                    <?php
                                       echo $bnkaccrow->cifno;
                                        ?>
                                 </div>
                              </div>
                              <div class="ccol-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Remarks: </label>
                                    <?php echo $fthpesbt->bnktrn_remarks; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     <div class="clearfix"></div>
                     <?php } ?>
                     <!-- End of Bank Transfer Details -->
                     <!-- Other Details -->
                     <?php 
                        if ($fthpes->trnscto == "Others") {
                          $othrqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE `payent_id`='$fthpes->id'");
                          $fthothrs = mysqli_fetch_object($othrqr);
                        ?>
                     <!--  <fieldset>
                        <legend><h5><b style="color: #148c98; margin-left: 20px;">Other Details</b></h5></legend>
                        <div class="col-lg-12">
                          <div class="col-lg-6">
                            <div class="form-group">
                              <label>Head: </label>
                              <?php // echo $fthothrs->othrhd; ?>
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="form-group">
                              <label>Particular: </label>
                              <?php // echo $fthothrs->particlr; ?>
                            </div>
                          </div>
                        </fieldset> -->
                     <?php } ?>
                     <!-- End of Other Details -->
                     <!-- start of Review Section -->
                     <?php if (isset($_GET['rvw'])) { ?>
                     <center style="margin-top: 20px;">
                        <a href="bankassign/confirmation.php?accid=<?php echo $_GET['accid']; ?>&peid=<?php echo $_GET['peid'] ?>&msg=2" class="btn btn-success btn-xs" name="aprv" id="aprv" onclick="return confirm('Do You Really Want To Approve This Payment?');">APPROVE</a>
                        <a href="bankassign/confirmation.php?accid=<?php echo $_GET['accid']; ?>&peid=<?php echo $_GET['peid'] ?>&msg=3" class="btn btn-danger btn-xs" name="rjct" id="rjct" onclick="return confirm('Do You Really Want To Reject This Payment?');">REJECT</a>
                     </center>
                     <?php } ?>
                     <!-- End of Review Section -->
                     <?php } ?>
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
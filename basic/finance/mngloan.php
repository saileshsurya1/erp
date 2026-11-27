<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   include "fin_loan/clsLoan.php";
   
   $objLoan = new clsLoan($con);
   
   $sesid = $_SESSION['ERP_SESS_ID'];
   
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Loans : Suryam Group</title>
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
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function(){ 
         
             startclock();
         
         });
         
      </script>

  <!--     <style type="text/css">
         .table-responsive {
         overflow-x: hidden;
         }
      </style> -->
      <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <!-- Data tables-->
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
                     <h4 class="page-header alert-success p-3 mb-2">Loan Details Lists</h4><!-- D -->
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                
                     <button onClick='javascript:location.href="addloan.php"' type="button" class="btn btn-outline btn-primary fw-bolder mb-2">ADD A LOAN</button>

                     <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix">
                           <?php
                              # Calculate Total Pending Records
                              
                              $sql1 = "SELECT count(approvalstatus) as totpending FROM fin_loan_master WHERE approvalstatus='0' AND status='1'";
                              
                              $result1 = mysqli_query($con, $sql1);
                              
                              $arrpendingdata = mysqli_fetch_object($result1);
                              
                              $pending = $arrpendingdata->totpending;
                              
                              if($pending==0){
                              
                                  $pending = "";
                              
                              }else{
                              
                                  $pending = $pending;
                              
                              }
                              
                              
                              
                              # Calculate Total Passed Records
                              
                              $sql2 = "SELECT count(approvalstatus) as totpassed FROM fin_loan_master WHERE approvalstatus='1' AND status='1'";
                              
                              $result2 = mysqli_query($con, $sql2);
                              
                              $arrpasseddata = mysqli_fetch_object($result2);
                              
                              $passed = $arrpasseddata->totpassed;
                              
                              if($passed==0){
                              
                                  $passed = "";
                              
                              }else{
                              
                                  $passed = $passed;
                              
                              }
                              
                              
                              
                              # Calculate Total Approved Records
                              
                              $sql3 = "SELECT count(approvalstatus) as totapproved FROM fin_loan_master WHERE approvalstatus='2' AND status='1'";
                              
                              $result3 = mysqli_query($con, $sql3);
                              
                              $arrapprvdata = mysqli_fetch_object($result3);
                              
                              $apprvd = $arrapprvdata->totapproved;
                              
                              if($apprvd==0){
                              
                                  $apprvd = "";
                              
                              }else{
                              
                                  $apprvd = $apprvd;
                              
                              }
                              
                              
                              
                              # Calculate Total Cancel Records
                              
                              $sql4 = "SELECT count(approvalstatus) as totcancel FROM fin_loan_master WHERE approvalstatus='3' AND status='1'";
                              
                              $result4 = mysqli_query($con, $sql4);
                              
                              $arrcanceldata = mysqli_fetch_object($result4);
                              
                              $cancelled = $arrcanceldata->totcancel;
                              
                              if($cancelled==0){
                              
                                  $cancelled = "";
                              
                              }else{
                              
                                  $cancelled = $cancelled;
                              
                              }

                              # Calculate Total Recheck Records
                              
                              $sql5 = "SELECT count(approvalstatus) as totrecheck FROM fin_loan_master WHERE approvalstatus='4' AND status='1'";
                              
                              $result5 = mysqli_query($con, $sql5);
                              
                              $arrrecheckdata = mysqli_fetch_object($result5);
                              
                              $rechecked = $arrrecheckdata->totrecheck;
                              
                              if($rechecked==0){
                              
                                  $rechecked = "";
                              
                              }else{
                              
                                  $rechecked = $rechecked;
                              
                              }
                              
                              ?>
                           
                           <div class="pull-left">
                              <ul class="nav nav-tabs">
                                 <li class="active"><a data-toggle="tab" href="#home"> All </a></li>
                                 <li><a data-toggle="tab" href="#pendingdata"> Pending <span class="badge"><?php echo $pending;?></span></a></li>
                                 <li><a data-toggle="tab" href="#passeddata"> Passed <span class="badge"><?php echo $passed;?></span></a></li>
                                 <li><a data-toggle="tab" href="#approveddata"> Approved <span class="badge"><?php echo $apprvd;?></span></a></li>
                                 <li>
                                 <a data-toggle="tab" href="#cancelleddata"> Cancel <span class="badge"><?php echo $cancelled;?></span></a>
                                 </li>
                                 <li>
                                    <a data-toggle="tab" href="#recheckeddata"> Recheck <span class="badge"><?php echo $rechecked;?></span>
                                    </a>
                                 </li>
                              </ul>
                           </div>
                           <div class="panel-title pull-right"></div> 
                        </div>
                        <div class="panel-body">
                           <div class="table-responsive">
                              <div class="tab-content">
                                 <!--Fetch All Records -->
                                 <div id="home" class="tab-pane fade in active">
                                    <table class="table table-bordered table-condensed respTable">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th>#</th>
                                             <th class="text-center">Reff No</th>
                                             <th class="text-center">Organization</th>
                                             <th class="text-center">Project</th>
                                             <th class="text-center">Sub-project</th>
                                             <th class="text-center">Category</th>
                                             <th class="text-center">Loan Type</th>
                                             <th>Institution</th>
                                             <th>Acc No</th>
                                             <th>Rcv Amnt</th>
                                             <th>Sanctioned Date</th>
                                             <th>Status</th>
                                             <th>Action</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $sts = "All";
                                             
                                             $arrDatas = $objLoan->fetchAllDatas($sts);
                                             
                                             if($arrDatas !="" || $arrDatas !=null)
                                             
                                             {
                                             
                                                 $i = 1;
                                             
                                                 foreach($arrDatas as $datas)
                                             
                                                 {
                                             
                                                     $rowid = $datas->id;
                                             
                                                 ?>
                                          <tr>
                                             <td align="center"><?php echo $i;?></td>
                                             <td class="text-left"><?php echo $datas->reffno;?></td>
                                             <td class="text-left"><?php echo $datas->orgid;?></td>
                                             <td class="text-left"><?php echo isset($datas->prj) ? $datas->prj:'Not Available';?></td>
                                             <td class="text-left"><?php echo isset($datas->subprj) ? $datas->subprj:'Not Available';?></td>
                                             <td class="text-left"><?php echo $datas->loan_category;?></td>
                                             <td class="text-center"><?php echo $datas->loan_type;?></td>
                                             <td class="text-center">
                                                <?php 
                                                   $insttype = $datas->inst_type;
                                                   
                                                   if($insttype=='BANK'){
                                                   
                                                       $bankid = $datas->bankname;
                                                   
                                                       $arrBankData = $objLoan->getBankName($bankid);
                                                   
                                                       echo $arrBankData->bankname;
                                                   
                                                   }
                                                   
                                                   if($insttype=='NBFC'){
                                                   
                                                       $nbfcid = $datas->nbfcname;
                                                   
                                                       $arrNBFCData = $objLoan->getNBFCName($nbfcid);
                                                   
                                                       echo $arrNBFCData->nbfcname;
                                                   
                                                   }?>
                                             </td>
                                             <td class="text-left"><?php echo $datas->loan_accntno;?></td>
                                             <td class="text-left"><?php echo $datas->rcvamnt;?></td>
                                             <td class="text-left">
                                                <?php 
                                                   $sanctiondate = explode(" ",$datas->sancdate);
                                                   
                                                   echo $sanctiondate[0];
                                                   
                                                   ?>
                                             </td>
                                             <td class="text-left">
                                                <?php 
                                                   $status = $datas->approvalstatus;
                                                   
                                                   if($status==0){
                                                   
                                                       echo "<span class='badge'> Pending </span>";
                                                   
                                                   }
                                                   
                                                   if($status==1){
                                                   
                                                       echo "<span class='badge'> Passed </span>";
                                                   
                                                   }
                                                   
                                                   if($status==2){
                                                   
                                                       echo "<span class='badge'> Approved </span>";
                                                   
                                                   }
                                                   
                                                   if($status==3){
                                                   
                                                       echo "<span class='badge'> Cancel </span>";
                                                   
                                                   }
                                                   
                                                   if($status==4){
                                                   
                                                       echo "<span class='badge'> Recheck </span>";
                                                   
                                                   }
                                                   
                                                   ?>
                                             </td>
                                             <td align="left" width="10%">
                                                <?php 
                                                   $category = $datas->loan_category;
                                                   
                                                   if($category=='SECURED'){
                                                   
                                                       $key = 'sec';
                                                   
                                                   }
                                                   
                                                   if($category=='UNSECURED'){
                                                   
                                                       $key = 'usec';
                                                   
                                                   }
                                                   
                                                   $enteredid = $datas->userid;
                                                   
                                                   $finalaprv = $datas->approvalstatus;  
                                                   
                                                   
                                                   
                                                   if($enteredid==$sesid && $finalaprv==0 || $finalaprv==4)
                                                   
                                                   {
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="addloan.php?id=<?=$rowid;?>&key=<?=$key;?>"> <b>Edit</b> </a>
                                                <?php
                                                   }
                                                   if($sesid == '8022')
                                                   {
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="Compare_view_loandetails_It_employee.php?id=<?=$rowid;?>&key=<?=$key;?>&s=maprv"> <b>View</b> </a>
                                                   <?php
                                                   } else {
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="viewloandetails.php?id=<?=$rowid;?>&key=<?=$key;?>&s=maprv"> <b>View</b> </a>
                                                   <?php
                                                   }
                                                   ?>
                                             </td>
                                          </tr>
                                          <?php
                                             $i++;
                                             
                                             }
                                             
                                             }?>
                                       </tbody>
                                    </table>
                                 </div>
                                 <!--Fetch All Pending Records -->
                                 <div id="pendingdata" class="tab-pane fade">
                                    <table class="table table-bordered table-condensed respTable">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th>#</th>
                                             <th class="text-center">Reff No</th>
                                             <th class="text-center">Organization</th>
                                             <th class="text-center">Category</th>
                                             <th class="text-center">Loan Type</th>
                                             <th>Institution</th>
                                             <th>Acc No</th>
                                             <th>Rcv Amnt</th>
                                             <th>Sanctioned Date</th>
                                             <th>Status</th>
                                             <th>Action</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $sts = "Pend";
                                             
                                             $arrDatas = $objLoan->fetchAllDatas($sts);
                                             
                                             if($arrDatas !="" || $arrDatas !=null)
                                             
                                             {
                                             
                                                 $i = 1;
                                             
                                                 foreach($arrDatas as $datas)
                                             
                                                 {
                                             
                                                     $rowid = $datas->id;
                                             
                                                 ?>
                                          <tr>
                                             <td align="center"><?php echo $i;?></td>
                                             <td class="text-left"><?php echo $datas->reffno;?></td>
                                             <td class="text-left"><?php echo $datas->orgid;?></td>
                                             <td class="text-left"><?php echo $datas->loan_category;?></td>
                                             <td class="text-center"><?php echo $datas->loan_type;?></td>
                                             <td class="text-center">
                                                <?php 
                                                   $insttype = $datas->inst_type;
                                                   
                                                   if($insttype=='BANK'){
                                                   
                                                       $bankid = $datas->bankname;
                                                   
                                                       $arrBankData = $objLoan->getBankName($bankid);
                                                   
                                                       echo $arrBankData->bankname;
                                                   
                                                   }
                                                   
                                                   if($insttype=='NBFC'){
                                                   
                                                       $nbfcid = $datas->nbfcname;
                                                   
                                                       $arrNBFCData = $objLoan->getNBFCName($nbfcid);
                                                   
                                                       echo $arrNBFCData->nbfcname;
                                                   
                                                   }?>
                                             </td>
                                             <td class="text-left"><?php echo $datas->loan_accntno;?></td>
                                             <td class="text-left"><?php echo $datas->rcvamnt;?></td>
                                             <td class="text-left">
                                                <?php 
                                                   $sanctiondate = explode(" ",$datas->sancdate);
                                                   
                                                   echo $sanctiondate[0];
                                                   
                                                   ?>
                                             </td>
                                             <td class="text-left">
                                                <?php 
                                                   $status = $datas->approvalstatus;
                                                   
                                                   if($status==0){
                                                   
                                                       echo "<span class='badge'> Pending </span>";
                                                   
                                                   }
                                                   
                                                   if($status==1){
                                                   
                                                       echo "<span class='badge'> Passed </span>";
                                                   
                                                   }
                                                   
                                                   if($status==2){
                                                   
                                                       echo "<span class='badge'> Approved </span>";
                                                   
                                                   }
                                                   
                                                   if($status==3){
                                                   
                                                       echo "<span class='badge'> Cancel </span>";
                                                   
                                                   }
                                                   
                                                   if($status==4){
                                                   
                                                       echo "<span class='badge'> Recheck </span>";
                                                   
                                                   }
                                                   
                                                   ?>
                                             </td>
                                             <td align="left" width="10%">
                                                <?php 
                                                   $category = $datas->loan_category;
                                                   
                                                   if($category=='SECURED'){
                                                   
                                                       $key = 'sec';
                                                   
                                                   }
                                                   
                                                   if($category=='UNSECURED'){
                                                   
                                                       $key = 'usec';
                                                   
                                                   }
                                                   
                                                   $enteredid = $datas->userid;
                                                   
                                                   $finalaprv = $datas->approvalstatus;  
                                                   
                                                   
                                                   
                                                   if($enteredid==$sesid && $finalaprv==0 || $finalaprv==4)
                                                   
                                                   {
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="addloan.php?id=<?=$rowid;?>&key=<?=$key;?>"> <b>Edit</b> </a>
                                                <?php
                                                   }
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="viewloandetails.php?id=<?=$rowid;?>&key=<?=$key;?>&s=maprv"> <b>View</b> </a>
                                             </td>
                                          </tr>
                                          <?php
                                             $i++;
                                             
                                             }
                                             
                                             }?>
                                       </tbody>
                                    </table>
                                 </div>
                                 <!--Fetch All Passed Records -->
                                 <div id="passeddata" class="tab-pane fade">
                                    <table class="table table-bordered table-condensed respTable">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th>#</th>
                                             <th class="text-center">Reff No</th>
                                             <th class="text-center">Organization</th>
                                             <th class="text-center">Category</th>
                                             <th class="text-center">Loan Type</th>
                                             <th>Institution</th>
                                             <th>Acc No</th>
                                             <th>Rcv Amnt</th>
                                             <th>Sanctioned Date</th>
                                             <th>Status</th>
                                             <th>Action</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $sts = "Pass";
                                             
                                             $arrDatas = $objLoan->fetchAllDatas($sts);
                                             
                                             if($arrDatas !="" || $arrDatas !=null)
                                             
                                             {
                                             
                                                 $i = 1;
                                             
                                                 foreach($arrDatas as $datas)
                                             
                                                 {
                                             
                                                     $rowid = $datas->id;
                                             
                                                 ?>
                                          <tr>
                                             <td align="center"><?php echo $i;?></td>
                                             <td class="text-left"><?php echo $datas->reffno;?></td>
                                             <td class="text-left"><?php echo $datas->orgid;?></td>
                                             <td class="text-left"><?php echo $datas->loan_category;?></td>
                                             <td class="text-center"><?php echo $datas->loan_type;?></td>
                                             <td class="text-center">
                                                <?php 
                                                   $insttype = $datas->inst_type;
                                                   
                                                   if($insttype=='BANK'){
                                                   
                                                       $bankid = $datas->bankname;
                                                   
                                                       $arrBankData = $objLoan->getBankName($bankid);
                                                   
                                                       echo $arrBankData->bankname;
                                                   
                                                   }
                                                   
                                                   if($insttype=='NBFC'){
                                                   
                                                       $nbfcid = $datas->nbfcname;
                                                   
                                                       $arrNBFCData = $objLoan->getNBFCName($nbfcid);
                                                   
                                                       echo $arrNBFCData->nbfcname;
                                                   
                                                   }?>
                                             </td>
                                             <td class="text-left"><?php echo $datas->loan_accntno;?></td>
                                             <td class="text-left"><?php echo $datas->rcvamnt;?></td>
                                             <td class="text-left">
                                                <?php 
                                                   $sanctiondate = explode(" ",$datas->sancdate);
                                                   
                                                   echo $sanctiondate[0];
                                                   
                                                   ?>
                                             </td>
                                             <td class="text-left">
                                                <?php 
                                                   $status = $datas->approvalstatus;
                                                   
                                                   if($status==0){
                                                   
                                                       echo "<span class='badge'> Pending </span>";
                                                   
                                                   }
                                                   
                                                   if($status==1){
                                                   
                                                       echo "<span class='badge'> Passed </span>";
                                                   
                                                   }
                                                   
                                                   if($status==2){
                                                   
                                                       echo "<span class='badge'> Approved </span>";
                                                   
                                                   }
                                                   
                                                   if($status==3){
                                                   
                                                       echo "<span class='badge'> Cancel </span>";
                                                   
                                                   }
                                                   
                                                   if($status==4){
                                                   
                                                       echo "<span class='badge'> Recheck </span>";
                                                   
                                                   }
                                                   
                                                   ?>
                                             </td>
                                             <td align="left" width="10%">
                                                <?php 
                                                   $category = $datas->loan_category;
                                                   
                                                   if($category=='SECURED'){
                                                   
                                                       $key = 'sec';
                                                   
                                                   }
                                                   
                                                   if($category=='UNSECURED'){
                                                   
                                                       $key = 'usec';
                                                   
                                                   }
                                                   
                                                   $enteredid = $datas->userid;
                                                   
                                                   $finalaprv = $datas->approvalstatus;  
                                                   
                                                   
                                                   
                                                   if($enteredid==$sesid && $finalaprv==0 || $finalaprv==4)
                                                   
                                                   {
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="addloan.php?id=<?=$rowid;?>&key=<?=$key;?>"> <b>Edit</b> </a>
                                                <?php
                                                   }
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="viewloandetails.php?id=<?=$rowid;?>&key=<?=$key;?>&s=maprv"> <b>View</b> </a>
                                             </td>
                                          </tr>
                                          <?php
                                             $i++;
                                             
                                             }
                                             
                                             }?>
                                       </tbody>
                                    </table>
                                 </div>
                                 <!--Fetch All Approved Records -->
                                 <div id="approveddata" class="tab-pane fade">
                                    <table class="table table-bordered table-condensed respTable">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th>#</th>
                                             <th class="text-center">Reff No</th>
                                             <th class="text-center">Organization</th>
                                             <th class="text-center">Category</th>
                                             <th class="text-center">Loan Type</th>
                                             <th>Institution</th>
                                             <th>Acc No</th>
                                             <th>Rcv Amnt</th>
                                             <th>Sanctioned Date</th>
                                             <th>Status</th>
                                             <th>Action</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $sts = "Approved";
                                             
                                             $arrDatas = $objLoan->fetchAllDatas($sts);
                                             
                                             if($arrDatas !="" || $arrDatas !=null)
                                             
                                             {
                                             
                                                 $i = 1;
                                             
                                                 foreach($arrDatas as $datas)
                                             
                                                 {
                                             
                                                     $rowid = $datas->id;
                                             
                                                 ?>
                                          <tr>
                                             <td align="center"><?php echo $i;?></td>
                                             <td class="text-left"><?php echo $datas->reffno;?></td>
                                             <td class="text-left"><?php echo $datas->orgid;?></td>
                                             <td class="text-left"><?php echo $datas->loan_category;?></td>
                                             <td class="text-center"><?php echo $datas->loan_type;?></td>
                                             <td class="text-center">
                                                <?php 
                                                   $insttype = $datas->inst_type;
                                                   
                                                   if($insttype=='BANK'){
                                                   
                                                       $bankid = $datas->bankname;
                                                   
                                                       $arrBankData = $objLoan->getBankName($bankid);
                                                   
                                                       echo $arrBankData->bankname;
                                                   
                                                   }
                                                   
                                                   if($insttype=='NBFC'){
                                                   
                                                       $nbfcid = $datas->nbfcname;
                                                   
                                                       $arrNBFCData = $objLoan->getNBFCName($nbfcid);
                                                   
                                                       echo $arrNBFCData->nbfcname;
                                                   
                                                   }?>
                                             </td>
                                             <td class="text-left"><?php echo $datas->loan_accntno;?></td>
                                             <td class="text-left"><?php echo $datas->rcvamnt;?></td>
                                             <td class="text-left">
                                                <?php 
                                                   $sanctiondate = explode(" ",$datas->sancdate);
                                                   
                                                   echo $sanctiondate[0];
                                                   
                                                   ?>
                                             </td>
                                             <td class="text-left">
                                                <?php 
                                                   $status = $datas->approvalstatus;
                                                   
                                                   if($status==0){
                                                   
                                                       echo "<span class='badge'> Pending </span>";
                                                   
                                                   }
                                                   
                                                   if($status==1){
                                                   
                                                       echo "<span class='badge'> Passed </span>";
                                                   
                                                   }
                                                   
                                                   if($status==2){
                                                   
                                                       echo "<span class='badge'> Approved </span>";
                                                   
                                                   }
                                                   
                                                   if($status==3){
                                                   
                                                       echo "<span class='badge'> Cancel </span>";
                                                   
                                                   }
                                                   
                                                   if($status==4){
                                                   
                                                       echo "<span class='badge'> Recheck </span>";
                                                   
                                                   }
                                                   
                                                   ?>
                                             </td>
                                             <td align="left" width="10%">
                                                <?php 
                                                   $category = $datas->loan_category;
                                                   
                                                   if($category=='SECURED'){
                                                   
                                                       $key = 'sec';
                                                   
                                                   }
                                                   
                                                   if($category=='UNSECURED'){
                                                   
                                                       $key = 'usec';
                                                   
                                                   }
                                                   
                                                   $enteredid = $datas->userid;
                                                   
                                                   $finalaprv = $datas->approvalstatus;  
                                                   
                                                   
                                                   
                                                   if($enteredid==$sesid && $finalaprv==0 || $finalaprv==4)
                                                   
                                                   {
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="addloan.php?id=<?=$rowid;?>&key=<?=$key;?>"> <b>Edit</b> </a>
                                                <?php
                                                   }
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="viewloandetails.php?id=<?=$rowid;?>&key=<?=$key;?>&s=maprv"> <b>View</b> </a>
                                             </td>
                                          </tr>
                                          <?php
                                             $i++;
                                             
                                             }
                                             
                                             }?>
                                       </tbody>
                                    </table>
                                 </div>
                                 <!--Fetch All Cancelled Records -->
                                 <div id="cancelleddata" class="tab-pane fade">
                                    <table class="table table-bordered table-condensed respTable">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th>#</th>
                                             <th class="text-center">Reff No</th>
                                             <th class="text-center">Organization</th>
                                             <th class="text-center">Category</th>
                                             <th class="text-center">Loan Type</th>
                                             <th>Institution</th>
                                             <th>Acc No</th>
                                             <th>Rcv Amnt</th>
                                             <th>Sanctioned Date</th>
                                             <th>Status</th>
                                             <th>Action</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $sts = "Cancelled";
                                             
                                             $arrDatas = $objLoan->fetchAllDatas($sts);
                                             
                                             if($arrDatas !="" || $arrDatas !=null)
                                             
                                             {
                                             
                                                 $i = 1;
                                             
                                                 foreach($arrDatas as $datas)
                                             
                                                 {
                                             
                                                     $rowid = $datas->id;
                                             
                                                 ?>
                                          <tr>
                                             <td align="center"><?php echo $i;?></td>
                                             <td class="text-left"><?php echo $datas->reffno;?></td>
                                             <td class="text-left"><?php echo $datas->orgid;?></td>
                                             <td class="text-left"><?php echo $datas->loan_category;?></td>
                                             <td class="text-center"><?php echo $datas->loan_type;?></td>
                                             <td class="text-center">
                                                <?php 
                                                   $insttype = $datas->inst_type;
                                                   
                                                   if($insttype=='BANK'){
                                                   
                                                       $bankid = $datas->bankname;
                                                   
                                                       $arrBankData = $objLoan->getBankName($bankid);
                                                   
                                                       echo $arrBankData->bankname;
                                                   
                                                   }
                                                   
                                                   if($insttype=='NBFC'){
                                                   
                                                       $nbfcid = $datas->nbfcname;
                                                   
                                                       $arrNBFCData = $objLoan->getNBFCName($nbfcid);
                                                   
                                                       echo $arrNBFCData->nbfcname;
                                                   
                                                   }?>
                                             </td>
                                             <td class="text-left"><?php echo $datas->loan_accntno;?></td>
                                             <td class="text-left"><?php echo $datas->rcvamnt;?></td>
                                             <td class="text-left">
                                                <?php 
                                                   $sanctiondate = explode(" ",$datas->sancdate);
                                                   
                                                   echo $sanctiondate[0];
                                                   
                                                   ?>
                                             </td>
                                             <td class="text-left">
                                                <?php 
                                                   $status = $datas->approvalstatus;
                                                   
                                                   if($status==0){
                                                   
                                                       echo "<span class='badge'> Pending </span>";
                                                   
                                                   }
                                                   
                                                   if($status==1){
                                                   
                                                       echo "<span class='badge'> Passed </span>";
                                                   
                                                   }
                                                   
                                                   if($status==2){
                                                   
                                                       echo "<span class='badge'> Approved </span>";
                                                   
                                                   }
                                                   
                                                   if($status==3){
                                                   
                                                       echo "<span class='badge'> Cancel </span>";
                                                   
                                                   }
                                                   
                                                   if($status==4){
                                                   
                                                       echo "<span class='badge'> Recheck </span>";
                                                   
                                                   }
                                                   
                                                   ?>
                                             </td>
                                             <td align="left" width="10%">
                                                <?php 
                                                   $category = $datas->loan_category;
                                                   
                                                   if($category=='SECURED'){
                                                   
                                                       $key = 'sec';
                                                   
                                                   }
                                                   
                                                   if($category=='UNSECURED'){
                                                   
                                                       $key = 'usec';
                                                   
                                                   }
                                                   
                                                   $enteredid = $datas->userid;
                                                   
                                                   $finalaprv = $datas->approvalstatus;  
                                                   
                                                   
                                                   
                                                   if($enteredid==$sesid && $finalaprv==0 || $finalaprv==4)
                                                   
                                                   {
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="addloan.php?id=<?=$rowid;?>&key=<?=$key;?>"> <b>Edit</b> </a>
                                                <?php
                                                   }
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="viewloandetails.php?id=<?=$rowid;?>&key=<?=$key;?>&s=maprv"> <b>View</b> </a>
                                             </td>
                                          </tr>
                                          <?php
                                             $i++;
                                             
                                             }
                                             
                                             }?>
                                       </tbody>
                                    </table>
                                 </div>
                                 <!--Fetch All Rechecked Records -->
                                 <div id="recheckeddata" class="tab-pane fade">
                                    <table class="table table-bordered table-condensed respTable">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th>#</th>
                                             <th class="text-center">Reff No</th>
                                             <th class="text-center">Organization</th>
                                             <th class="text-center">Category</th>
                                             <th class="text-center">Loan Type</th>
                                             <th>Institution</th>
                                             <th>Acc No</th>
                                             <th>Rcv Amnt</th>
                                             <th>Sanctioned Date</th>
                                             <th>Status</th>
                                             <th>Action</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $sts = "Rechecked";
                                             
                                             $arrDatas = $objLoan->fetchAllDatas($sts);
                                             
                                             if($arrDatas !="" || $arrDatas !=null)
                                             
                                             {
                                             
                                                 $i = 1;
                                             
                                                 foreach($arrDatas as $datas)
                                             
                                                 {
                                             
                                                     $rowid = $datas->id;
                                             
                                                 ?>
                                          <tr>
                                             <td align="center"><?php echo $i;?></td>
                                             <td class="text-left"><?php echo $datas->reffno;?></td>
                                             <td class="text-left"><?php echo $datas->orgid;?></td>
                                             <td class="text-left"><?php echo $datas->loan_category;?></td>
                                             <td class="text-center"><?php echo $datas->loan_type;?></td>
                                             <td class="text-center">
                                                <?php 
                                                   $insttype = $datas->inst_type;
                                                   
                                                   if($insttype=='BANK'){
                                                   
                                                       $bankid = $datas->bankname;
                                                   
                                                       $arrBankData = $objLoan->getBankName($bankid);
                                                   
                                                       echo $arrBankData->bankname;
                                                   
                                                   }
                                                   
                                                   if($insttype=='NBFC'){
                                                   
                                                       $nbfcid = $datas->nbfcname;
                                                   
                                                       $arrNBFCData = $objLoan->getNBFCName($nbfcid);
                                                   
                                                       echo $arrNBFCData->nbfcname;
                                                   
                                                   }?>
                                             </td>
                                             <td class="text-left"><?php echo $datas->loan_accntno;?></td>
                                             <td class="text-left"><?php echo $datas->rcvamnt;?></td>
                                             <td class="text-left">
                                                <?php 
                                                   $sanctiondate = explode(" ",$datas->sancdate);
                                                   
                                                   echo $sanctiondate[0];
                                                   
                                                   ?>
                                             </td>
                                             <td class="text-left">
                                                <?php 
                                                   $status = $datas->approvalstatus;
                                                   
                                                   if($status==0){
                                                   
                                                       echo "<span class='badge'> Pending </span>";
                                                   
                                                   }
                                                   
                                                   if($status==1){
                                                   
                                                       echo "<span class='badge'> Passed </span>";
                                                   
                                                   }
                                                   
                                                   if($status==2){
                                                   
                                                       echo "<span class='badge'> Approved </span>";
                                                   
                                                   }
                                                   
                                                   if($status==3){
                                                   
                                                       echo "<span class='badge'> Cancel </span>";
                                                   
                                                   }
                                                   
                                                   if($status==4){
                                                   
                                                       echo "<span class='badge'> Recheck </span>";
                                                   
                                                   }
                                                   
                                                   ?>
                                             </td>
                                             <td align="left" width="10%">
                                                <?php 
                                                   $category = $datas->loan_category;
                                                   
                                                   if($category=='SECURED'){
                                                   
                                                       $key = 'sec';
                                                   
                                                   }
                                                   
                                                   if($category=='UNSECURED'){
                                                   
                                                       $key = 'usec';
                                                   
                                                   }
                                                   
                                                   $enteredid = $datas->userid;
                                                   
                                                   $finalaprv = $datas->approvalstatus;  
                                                   
                                                   
                                                   
                                                   if($enteredid==$sesid && $finalaprv==0 || $finalaprv==4)
                                                   
                                                   {
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="addloan.php?id=<?=$rowid;?>&key=<?=$key;?>"> <b>Edit</b> </a>
                                                <?php
                                                   }
                                                   
                                                   ?>
                                                <a class='btn btn-xs btn-default' href="viewloandetails.php?id=<?=$rowid;?>&key=<?=$key;?>&s=maprv"> <b>View</b> </a>
                                             </td>
                                          </tr>
                                          <?php
                                             $i++;
                                             
                                             }
                                             
                                             }?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
            <?php require_once('../footer.php'); ?>
         </div>
      </div>

      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>

      <script language="javascript">
         $(document).ready(function(){
            $('.respTable').DataTable({
              dom: 'lBfrtip',
              //scrollX: true,
              buttons: [
                {extend: 'copy'},
                {extend: 'csv'},
                {extend: 'excel'},
                {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
                {extend: 'print',
                  customize: function(win) {
                    $(win.document.body).addClass('white-bg');
                    $(win.document.body).css('font-size', '10px');
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                    }
                }
              ]
            });
         });
         
      </script>
   </body>
</html>
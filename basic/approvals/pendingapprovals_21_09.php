<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('conditionsformatrix.php'); ?>
<?php include_once('functions.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  
    <title>Pending Approvals : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <!--<script src="../js/jquery.min.js"></script>-->
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> -->
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->

    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
 <!-- Sweet Alert--->
      <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
      <!-- Sweet Alert--->
    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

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

      <div id="page-wrapper" style="background-color: rgb(170 170 170);">
        <!-- /.row -->
        <div class="row">
          <h4 class="page-header"><strong>PENDING APPROVALS</strong></h4>
        </div>
        <div class="row">
          <div class="panel panel-danger">
            <div class="panel-heading">
              <div class="container-fluid">
                <!-- Tabs -->
                <ul class="nav nav-tabs" id="tabs" style="font-weight: bolder;">
                  <li class="asd"><a href="#Tender" data-toggle="tab" onclick="hidecontent()">TENDER &nbsp;<span class="badge"><?php echo tendRequests($con,$sessionid); ?></span></a></li>
                  <li class="asd"><a href="#NBI" data-toggle="tab" onclick="hidecontent()">NBI <span class="badge"><?php echo nbiRequests($con,$sessionid); ?></a></li>
                  <li class="asd"><a href="#Project" data-toggle="tab" onclick="hidecontent()">PROJECT&nbsp;<span class="badge"><?php if(projtotall($con,$jobapp,$drawapp)){ echo projtotall($con,$jobapp,$drawapp); }?></span></a></li>
                  <li class="asd"><a href="#Purchase" data-toggle="tab" onclick="hidecontent()">PURCHASE&nbsp;<span class="badge"><?php echo purRequests($con,$sessionid); ?></span></a></li>
                  <?php if(cntTotPenExp($con,$sessionid)>0){ ?>
                      <li class="asd"><a href="#Expense" data-toggle="tab" onclick="hidecontent()">EXPENSE&nbsp;<span class="badge"><?=cntTotPenExp($con,$sessionid)?></span></a></li>
                  <?php } ?>
                  <?php if(finRequests($con,$sessionid,$adtn,$pndngassign_status,$recheckid,$adttn,$myhold) > 0){?>
                  <li class="asd"><a href="#Finance" data-toggle="tab" onclick="hidecontent()">FINANCE <span class="badge"><?php echo finRequests($con,$sessionid,$adtn,$pndngassign_status,$recheckid,$adttn,$myhold); ?></span></a></li>
                  <?php }?>
                  <li class="asd"><a href="#Maintenance" data-toggle="tab" onclick="hidecontent()">MAINTENANCE<?php if($_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '202') {?> <span class="badge">
                    <?php echo procrequest($con,$sessionid);?></span><?php } ?></a></li>
                  <li class="asd"><a href="#CRMWTP" data-toggle="tab" onclick="hidecontent()">CRMWTP 
                    <?php  
                     if(crmwtp_totalpending($con,$bill_approve,$bill_approve_ded)){?> <span class="badge"> <?php  echo crmwtp_totalpending($con,$bill_approve,$bill_approve_ded);?></span><?php } ?></a></li>
                  <li class="asd"><a href="#Collection" data-toggle="tab" onclick="hidecontent()">COLLECTION  <?php if($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13'||$_SESSION['ERP_SESS_ID'] == '18') {?> <span class="badge">
                    <?php echo colltotalpending($con,$bill_approve,$bill_approve_ded);?></span><?php }else{?><span class="badge">0</span><?php }?></a></li>
                    <li class="asd"><a href="#HR" data-toggle="tab" onclick="hidecontent()">HR &nbsp;<span class="badge"><?php if(ttl_hr($con,$depts,$sessionid,$loc_typs,$h_levels,$repo_prsns,$supadm,$loc_ids)){ echo ttl_hr($con,$depts,$sessionid,$loc_typs,$h_levels,$repo_prsns,$supadm,$loc_ids); } ?></span></a></li>
                  <li class="asd"><a href="#Retail" data-toggle="tab" onclick="hidecontent()">RETAIL</a></li>
                   <?php if(rentRequests($con,$sessionid)>0){?>
                  <li class="asd"><a href="#Rent" data-toggle="tab" onclick="hidecontent()">RENT <span class="badge"><?php echo rentRequests($con,$sessionid); ?></span></a></li>
                  <?php }?>
                  <li class="asd"><a href="#Resco" data-toggle="tab" onclick="hidecontent()">RESCO</a></li>
                  <li class="asd"><a href="#Letter" data-toggle="tab" onclick="hidecontent()">LETTER <span class="badge"><?php echo HRPandingLetter($con,$sessionid) + OtherPandingLetter($con,$sessionid); ?></span></a></li>
                  <li class="asd"><a href="#Asset" data-toggle="tab" onclick="hidecontent()">ASSET <span class="badge"><?php if(totalAsset($con,$sessionid)){ echo totalAsset($con,$sessionid);}?></span></a></li>
                </ul>
                <!-- Tabs -->

                <!-- Tab Content -->
                <div class="tab-content">

                  <!-- Tender -->
                  <div class="tab-pane" id="Tender">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                      <li><a href="#tendsearch" data-toggle="tab" onclick="aprvltypes('tendsearch')">Searching <span class="badge"><?php echo allTendSearchingReq($con,$sessionid); ?></a></li>
                      <li><a href="#tendtechbid" data-toggle="tab" onclick="aprvltypes('tendtechbid')">Tech Bidding <span class="badge"><?php echo allTendTechBiddingReq($con,$sessionid); ?></span></a></li>
                      <li><a href="#tendcost" data-toggle="tab" onclick="aprvltypes('tendcost')">Costing <span class="badge"><?php echo allTendCostingReq($con,$sessionid); ?></span></a></li>
                      <li><a href="#tendtest" data-toggle="tab" onclick="aprvltypes('tendtest')">Testing<span class="badge"><?php echo allTendTestingReq($con,$sessionid); ?></span></a></li>                      
                    </ul>
                  </div>
                  <!-- End of Tender -->

                  <!-- NBI -->
                  <div class="tab-pane" id="NBI">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                      <li><a href="#nbisearch" data-toggle="tab" onclick="aprvltypes('nbisearch')">Searching <span class="badge"><?php echo allnbiSearchingReq($con,$sessionid); ?></a></li>
                      <li><a href="#nbitechbid" data-toggle="tab" onclick="aprvltypes('nbitechbid')">Tech Bidding <span class="badge"><?php echo allnbiTechBiddingReq($con,$sessionid); ?></span></a></li>
                      <li><a href="#nbicost" data-toggle="tab" onclick="aprvltypes('nbicost')">Costing <span class="badge"><?php echo allnbiCostingReq($con,$sessionid); ?></span></a></li>
                      <li><a href="#nbitest" data-toggle="tab" onclick="aprvltypes('nbitest')">Testing<span class="badge"><?php echo allnbiTestingReq($con,$sessionid); ?></span></a></li>                      
                    </ul>
                  </div>
                  <!-- End of NBI -->

                  <!-- Project -->
                  <div class="tab-pane" id="Project">
                    <!-- <center><h4>PROJECT</h4></center> -->
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                      <li><a href="#proreq" data-toggle="tab" onclick="aprvltypes('proreq')">Procurment Request <span class="badge"><?php if(proc($con)){ echo proc($con); }?></span></a></li>
                      <li><a href="#vrreq" data-toggle="tab" onclick="aprvltypes('vrreq')">Vendor Rate Request <span class="badge"><?php if(vendr($con)){ echo vendr($con); }?></span></a></li>
                      <li><a href="#clreq" data-toggle="tab" onclick="aprvltypes('clreq')">Credit Limit Request<span class="badge"><?php if(criditlimit($con)){ echo criditlimit($con); }?></span></a></li>
                      <li><a href="#joreq" data-toggle="tab" onclick="aprvltypes('joreq')">Job Order Request<span class="badge"><?php if(job_order($con,$jobapp)){ echo job_order($con,$jobapp); }?></span></a></li>
                      <li><a href="#draw" data-toggle="tab" onclick="aprvltypes('draw')">Drawing <span class="badge"><?php if(draw($con,$drawapp)){ echo draw($con,$drawapp); }?></span></a></li>
                      <li><a href="#bmsapp" data-toggle="tab" onclick="aprvltypes('bmsapp')">Bms Approval <span class="badge"><?php if(bms($con)){ echo bms($con); }?></span></a></li>
                      <li><a href="#subbmsapp" data-toggle="tab" onclick="aprvltypes('subbmsapp')">SUB-BMS Approval<span class="badge"><?php if(subbms($con)){ echo subbms($con); }?></span></a></li>
                      <li><a href="#villqty" data-toggle="tab" onclick="aprvltypes('villqty')">Village Qty<span class="badge"><?php if(villqty($con)){ echo villqty($con); }?></span></a></li>
                      <li><a href="#prjvaluation" data-toggle="tab" onclick="aprvltypes('prjvaluation')">Project Valuation<span class="badge"><?php if(prjvaluation($con)){ echo prjvaluation($con); }?></span></a></li>
                      <li><a href="#matreqst" data-toggle="tab" onclick="aprvltypes('matreqst')">Material Request<span class="badge"><?php if(matreqst($con)){ echo matreqst($con); }?></span></a></li>
                    </ul>
                  </div>
                  <!-- End of Project -->

                  <!-- Purchase -->
                  <div class="tab-pane" id="Purchase">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                      <li><a href="#purratereq" data-toggle="tab" onclick="aprvltypes('purratereq')">Rate Request <span class="badge"><?php echo allPurRateReq($con,$sessionid); ?></span></a></li>
                      <li><a href="#purcs" data-toggle="tab" onclick="aprvltypes('purcs')">CS Request <span class="badge"><?php echo allPurCsReq($con,$sessionid); ?></span></a></li>
                      <li><a href="#purpoterm" data-toggle="tab" onclick="aprvltypes('purpoterm')">PO Term <span class="badge"><?php echo allPurPoTermReq($con,$sessionid); ?></span></a></li>
                                            
                    </ul>
                  </div>                  
                  <!-- End of Purchase -->

                  <!-- Expense -->
                  <div class="tab-pane" id="Expense">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                        <?php if(cntPendExp($con,$sessionid)>0){ ?>
                            <li><a href="#expjrent" data-toggle="tab" onclick="aprvltypes('expjrent')">Journal <span class="badge"><?php echo cntPendExp($con,$sessionid); ?></span></a></li>
                        <?php }
                        if(cntTotPenExpPmt($con,$sessionid)>0){ ?>
                            <li><a href="#exppmt" data-toggle="tab" onclick="aprvltypes('exppmt')">Payment <span class="badge"><?php echo cntTotPenExpPmt($con,$sessionid); ?></span></a></li>
                        <?php } ?>
                    </ul>
                  </div>
                  <!-- End of Expense -->

                  <!-- Finance -->
                  <div class="tab-pane" id="Finance">
                    <!-- <center><h4>FINANCE</h4></center> -->
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                      <!-- payment request section by gayatri -->
                      <?php if(totalAdjPend($con,$sessionid)>0){ ?>
                          <li><a href="#finadj" data-toggle="tab" onclick="aprvltypes('finadj')">Adjustment Entry <span class="badge"><?php echo totalAdjPend($con,$sessionid); ?></span></a></li>
                      <?php }

                      if (totalPayReq($con,$sessionid)>0 ){ ?>
                         <li><a href="#finpay" data-toggle="tab" onclick="aprvltypes('finpay')">Payment Pending Request <span class="badge"><?php echo totalPayReq($con,$sessionid); ?></span></a></li>
                      <?php } ?>
                      <?php if (totalholdReq($con,$sessionid)>0 ){ ?>
                      <li><a href="#finpayhold" data-toggle="tab" onclick="aprvltypes('finpayhold')">Payment Hold Request <span class="badge"><?php echo totalholdReq($con,$sessionid); ?></span></a></li>
                      <?php }?>
                      <!-- payment request section by gayatri end -->
                      <li><a href="#fincheque" data-toggle="tab" onclick="aprvltypes('fincheque')">Cheque Processing <span class="badge"><?php echo totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid); ?></span></a></li> 
                      <li><a href="#finlc" data-toggle="tab" onclick="aprvltypes('finlc')">LC Processing <span class="badge"><?php echo totalLcProcessing($con,$adttn,$sessionid,$myhold); ?></span></a></li>
                      <?php if(totalsecurity($con,$sessionid)>0){?>
                      <li><a href="#securitytype" data-toggle="tab" onclick="aprvltypes('securitytype')">Security Type<span class="badge"><?php echo totalsecurity($con,$sessionid); ?></span></a></li>      
                      <?php }?>                
                      <?php 
                      if (work_cap_pending($con,$sessionid)>0 ){ ?>
                        <li><a href="#working_capital" data-toggle="tab" onclick="aprvltypes('working_capital')">Working Capital <span class="badge"><?php echo work_cap_pending($con,$sessionid); ?></span></a></li>
                     <?php }
                     if (pnd_dn_cnt($con,$sessionid)>0 ){ ?>
                         <li><a href="#debit_note" data-toggle="tab" onclick="aprvltypes('debit_note')">Debit Note <span class="badge"><?php echo pnd_dn_cnt($con,$sessionid); ?></span></a></li>
                     <?php }

                     if (pnd_cn_cnt($con,$sessionid)>0 ){ ?>
                         <li><a href="#credit_note" data-toggle="tab" onclick="aprvltypes('credit_note')">Credit Note <span class="badge"><?php echo pnd_cn_cnt($con,$sessionid); ?></span></a></li>
                     <?php }
                      
                     if (limit_sanc_pending($con,$sessionid)>0 ){ ?>
                        <li><a href="#limit_sanction" data-toggle="tab" onclick="aprvltypes('limit_sanction')">Limit Sanction <span class="badge"><?php echo limit_sanc_pending($con,$sessionid); ?></span></a></li>
                     <?php } ?>
                      
                      <!--Added by Amit on 25-05-2022 for Term Loan Application-->
                      <?php 
                      if(pendingTermLoan($con,$sessionid) > 0){?>
                        <li><a href="#Term_Loan" data-toggle="tab" onclick="aprvltypes('term_loan')">Term Loan <span class="badge"><?php echo pendingTermLoan($con,$sessionid); ?></span></a></li>
                     
                      <?php } ?>
                      
                    </ul>
                  </div>
                  <!-- End of Finance -->

                  <!-- Maintenance -->
                  <div class="tab-pane" id="Maintenance">
                    <!--<center><h4>MAINTENANCE</h4></center>-->
                      <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                    <?php if($_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '202') {?>
                      <li><a href="#mntncprocreq" data-toggle="tab" onclick="aprvltypes('mntncprocreq')">Procurment Request <span class="badge"><?php echo procrequest($con,$sessionid); ?></span></a></li>
                     <?php } ?>
                    </ul>
                  </div>
                  <!-- End of Maintenance -->

                 <!-- CRMWTP -->
                  <div class="tab-pane" id="CRMWTP">
                    <ul class="nav nav-pills tppsrl-mnu" id="tabs" style="font-weight: bolder;">
                     <li><a href="#soentry" data-toggle="tab" onclick="aprvltypes('soentry')">SO Entry <?php if(so_entry($con)){ ?><span class="badge"> <?php echo so_entry($con);?> </span><?php } ?></a></li>
                     <li><a href="#collctn" data-toggle="tab" onclick="aprvltypes('collctn')">Collection <span class="badge"><?php  if(collctn($con)){ echo collctn($con);} ?></span></a></li>
                     <li><a href="#doentry" data-toggle="tab" onclick="aprvltypes('doentry')">DO Entry <span class="badge"><?php if(do_entry($con)){ echo do_entry($con); } ?></span></a></li>
                     <li><a href="#dispatch" data-toggle="tab" onclick="aprvltypes('dispatch')">Dispatch <span class="badge"><?php if(dsptch($con)){ echo dsptch($con); } ?></span></a></li>
                     
                   </ul>
                  </div>
                  <!-- End of CRMWTP -->

                  <!-- Collection -->
                  <div class="tab-pane coll" id="Collection">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                     <li class="bill"><a href="#billprint" data-toggle="tab" onclick="aprvltypes('billprint')">Bill Print<?php if($_SESSION['ERP_SESS_ID'] == '74'|| $_SESSION['ERP_SESS_ID'] == '13'|| $_SESSION['ERP_SESS_ID'] == '18'){?> <span class="badge"><?php echo bill_print($con,$bill_approve);  ?></span><?php }else{?><span class="badge">0</span><?php }?></a></li>
                     <li class="cmcbill"><a href="#cmcbillprint" data-toggle="tab" onclick="aprvltypes('cmcbillprint')">CMC Bill Print<?php  if($_SESSION['ERP_SESS_ID'] == '461' || $_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13'|| $_SESSION['ERP_SESS_ID'] == '18') {?> <span class="badge"><?php  echo cmc_bill_print($con,$bill_approve); ?></span><?php }else{?><span class="badge">0</span><?php }?></a></li>
                     <li class="ded"><a href="#deduction" data-toggle="tab" onclick="aprvltypes('deduction')">Deduction
                    <?php if($_SESSION['ERP_SESS_ID'] == '74') {?> <span class="badge"><?php   echo collected_coll($con,$bill_approve_ded)+collected_gstcoll($con,$bill_approve_ded)+collected_tdscoll($con,$bill_approve_ded)  ?></span><?php }else{?><span class="badge">0</span><?php }?></a></li>
                     <li class="cmcded"><a href="#cmcdeduction" data-toggle="tab" onclick="aprvltypes('cmcdeduction')">CMC Deduction<?php if($_SESSION['ERP_SESS_ID'] == '74') {?> <span class="badge"><?php  echo cmc_collected_coll($con,$bill_approve_ded)+cmc_collected_gstcoll($con,$bill_approve_ded)+cmc_collected_tdscoll($con,$bill_approve_ded)  ?></span><?php }else{?><span class="badge">0</span><?php }?></a></li>
                   </ul>
                  </div>
                  <!-- End of Collection -->

                  <!-- HR -->
                  <div class="tab-pane" id="HR" style="margin-top:5px;">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                     <li><a href="#loanadv" data-toggle="tab" onclick="aprvltypes('loanadv')">Loan Advance <span class="badge"><?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm); } ?></span></a></li>
                     <li><a href="#salaryadv" data-toggle="tab" onclick="aprvltypes('salaryadv')">Salary Advance <span class="badge"><?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm); } ?></span></a></li>
                     <li><a href="#assetfin" data-toggle="tab" onclick="aprvltypes('assetfin')">Asset Finance <span class="badge"><?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm); } ?></span></a></li>
                     <li><a href="#othrdduc" data-toggle="tab" onclick="aprvltypes('othrdduc')">Other Deduction<span class="badge"><?php if(ttl_otherdduc($con,$sessionid)){ echo ttl_otherdduc($con,$sessionid); } ?></span></a></li>
                     <li><a href="#leaveapp" data-toggle="tab" onclick="aprvltypes('leaveapp')">Leave Apply <span class="badge"><?php if(ttl_leaveapp($con,$sessionid)){ echo ttl_leaveapp($con,$sessionid); } ?></span></a></li>
                     <li><a href="#leavecan" data-toggle="tab" onclick="aprvltypes('leavecan')">Leave Cancel <span class="badge"><?php  if(ttl_leavecan($con,$sessionid)){ echo ttl_leavecan($con,$sessionid); } ?></span></a></li>
                     <li><a href="#attendance" data-toggle="tab" onclick="aprvltypes('attendance')">Attendance <span class="badge"><?php  if(ttl_attendance($con,$depts,$h_levels)){ echo ttl_attendance($con,$depts,$h_levels); } ?></span></a></li>
                    <li><a href="#resignation" data-toggle="tab" onclick="aprvltypes('resignation')">Resignation <span class="badge"><?php  if(ttl_resignation($con,$sessionid)){echo ttl_resignation($con,$sessionid); } ?></span></a></li>
                    <!--ADDED BY SMITA -->
                     <li><a href="#od" data-toggle="tab" onclick="aprvltypes('od')">OD<span class="badge"><?php  if(ttl_odaprv($con,$sessionid)){echo ttl_odaprv($con,$sessionid); } ?></span></a></li> 
          				     <li><a href="#odleave" data-toggle="tab" onclick="aprvltypes('odleave')">OD Leave<span class="badge"><?php  if(ttl_odleaveaprv($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_odleaveaprv($con,$sessionid)+ttl_odleaveaprvhr($con,$sessionid); } else if(ttl_odleaveaprvhr($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_odleaveaprvhr($con,$sessionid)+ ttl_odleaveaprv($con,$sessionid);} else if(ttl_odleaveaprv($con,$sessionid)){ echo ttl_odleaveaprv($con,$sessionid);} else {echo ''; } ?></span></a></li>
          				    <li><a href="#outod" data-toggle="tab" onclick="aprvltypes('outod')">Out OD<span class="badge"><?php  if(ttl_outodaprv($con,$sessionid)){echo ttl_outodaprv($con,$sessionid); } ?></span></a></li>  
							 <li><a href="#manpreq" data-toggle="tab" onclick="aprvltypes('manpreq')">Manpower Recruitment<span class="badge"><?php  if(ttl_manpreqaprv($con,$sessionid)){echo ttl_manpreqaprv($con,$sessionid); }?></span></a></li>
          					 <li><a href="#onboarding" data-toggle="tab" onclick="aprvltypes('onboarding')">Onboarding<span class="badge"><?php  if(ttl_onboardaprv($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_onboardaprv($con,$sessionid); }?></span></a></li>
          				     <li><a href="#lvassign" data-toggle="tab" onclick="aprvltypes('lvassign')">Leave Assignment<span class="badge"><?php  if(ttl_lvassignaprv($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_lvassignaprv($con,$sessionid); }?></span></a></li>
				             <li><a href="#promotion" data-toggle="tab" onclick="aprvltypes('promotion')">Promotion<span class="badge"><?php  if(ttl_promotion($con,$sessionid)){ echo ttl_promotion($con,$sessionid); } ?></span></a></li>
					         <li><a href="#increment" data-toggle="tab" onclick="aprvltypes('increment')">Increment<span class="badge"><?php  if(ttl_increment($con,$sessionid)){ echo ttl_increment($con,$sessionid); } ?></span></a></li>
          				     <li><a href="#transfer" data-toggle="tab" onclick="aprvltypes('transfer')">Transfer<span class="badge"><?php  if(ttl_transfer($con,$sessionid)){ echo ttl_transfer($con,$sessionid); } ?></span></a></li>
							 <li><a href="#taxdeduct" data-toggle="tab" onclick="aprvltypes('taxdeduct')">Tax Deduction<span class="badge"><?php  if(ttl_taxdeduct($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_taxdeduct($con,$sessionid); }?></span></a></li>
          				   </ul>
                  </div>
                  <!-- End of HR -->


                  <!-- Retail -->
                  <div class="tab-pane" id="Retail">
                    <center><h4>RETAIL</h4></center>
                  </div>
                  <!-- End of Retail -->

                  <!-- Rent -->
                  <div class="tab-pane" id="Rent">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                      <?php if((totalrentReq($con,$sessionid))>0){?>
                      <li><a href="#rentrequest" data-toggle="tab" onclick="aprvltypes('rentrequest')">Rent Request <span class="badge"><?php echo totalrentReq($con,$sessionid); ?></span></a></li>
                      <?php }?>
                      <?php if((totalrentdetails($con,$sessionid))>0){?>
                      <li><a href="#rentdetails" data-toggle="tab" onclick="aprvltypes('rentdetails')">Rent Detail Request <span class="badge"><?php echo totalrentdetails($con,$sessionid); ?></span></a></li>
                      <?php }?>
                    </ul>
                  </div>
                  <!-- End of Rent -->

                  <!-- Resco -->
                  <div class="tab-pane" id="Resco">
                    <center><h4>RESCO</h4></center>
                  </div>
                  <!-- End of Resco -->

                   <!-- Letter  start by souvik-->
                  <div class="tab-pane" id="Letter">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                      
                      <li><a href="#hrappr" data-toggle="tab" onclick="aprvltypes('hrappr')">HR Letter <span class="badge"><?php echo HRPandingLetter($con,$sessionid); ?></span></a></li>
                      <li><a href="#otherappr" data-toggle="tab" onclick="aprvltypes('otherappr')">Other Letter <span class="badge"><?php echo OtherPandingLetter($con,$sessionid); ?></span></a></li>
                      
             
                      <!-- <li><a href="#hrappr" data-toggle="tab" id="hr" >HR Letter <span class="badge"><?php echo HRPandingLetter($con,$sessionid); ?></span></a></li>
                      <li><a href="#otherappr" data-toggle="tab" id="other" >Other Letter <span class="badge"><?php echo OtherPandingLetter($con,$sessionid); ?></span></a></li> -->
                    
                    </ul>
                  </div>
                  <!-- End of Letter -->
                    <!-- Asset -->
                  <div class="tab-pane" id="Asset">
                    <ul class="nav nav-pills" id="tabs" style="font-weight: bolder;">
                    
                      <li><a href="#assetprocreq" data-toggle="tab" onclick="aprvltypes('assetprocreq')">Procurment Request <span class="badge"><?php if(procrequestAsset($con,$sessionid)){ echo procrequestAsset($con,$sessionid);}?></span></a></li>
                      <li><a href="#assetmainreq" data-toggle="tab" onclick="aprvltypes('assetmainreq')">Maintenance Request <span class="badge"><?php if(mainrequestAsset($con,$sessionid)){ echo mainrequestAsset($con,$sessionid);}?></span></a></li>
                    
                    </ul>
                  </div>
                  <!-- End of Asset -->
                </div>
              </div>
            </div>

            <div class="panel-body">
              <div class="tab-content">
                <div class="col-lg-12">
                  <div class="col-xs-2" id="aprvtypes">
                    
                  </div>
                  <div class="col-lg-10" id="aprvSection">

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
    
    <?php if(isset($_SESSION['types'])) { ?>
      <script type="text/javascript">
        $(document).ready(function(){
          var modules ='<?php echo $_SESSION['module']; ?>';
          $('a[href="'+modules+'"]').click();
          var types='<?php echo $_SESSION['types']; ?>';
          //aprvltypes(types);
          $('a[href="#'+types+'"]').click();
          
         });
      </script>
      
    <?php } ?>

    <script type="text/javascript">
      function hidecontent() {
        $("#aprvtypes").html('');
        $("#aprvSection").html('');
      }
    </script>

    <!-- Fetching Form Names -->
    <script type="text/javascript">
      function aprvltypes(types) {
           var module=$('li.asd.active >a').attr('href');
        $.ajax({
          url:"approval_types.php",
          data:{aprvtyps:types,module:module},
          type:'POST',
          success:function(result) {
            var res = $.trim(result);
            $("#aprvtypes").html(res);
            $("#aprvSection").html('');
          }
        });
      }
    </script>
    <!-- End of Fetching Form Names -->

    <script>
      $(document).ready(function(){

      var tab =  '<?php echo $_GET['tab']?>';
      var types = '<?php echo $_GET['type']?>'

      if(tab == 'Collection'){
         $('li.active').removeClass('active'); 
         $(tab).addClass('active');
        
         $('li.asd').addClass('active');
          $('.coll').addClass('active');

      if(types == 'bill_print'){
         $('.bill').addClass('active');

         }
         if(types == 'cmcbillprint'){
         $('.cmcbill').addClass('active');

         }
        if(types == 'deduction'){
         $('.ded').addClass('active');
       }

        if(types == 'cmcdeduction'){
         $('.cmcded').addClass('active');

         }
      if(types!=""){
        aprvltypes(types);
      }   
         
        }
           //$('#ss1').val('');
      });
    </script>
<script>
 function aprvActn(aprv,joid)
   {

 window.location = '<?php echo SITE_URL; ?>/basic/approvals/project/aprvupdt.php?id='+joid+'&aprv='+aprv; 
      
 }

  function aprvActn2(aprvs,joid)
  {

 window.location = '<?php echo SITE_URL; ?>/basic/approvals/project/aprvupdt2.php?id='+joid+'&aprvs='+aprvs; 

}
</script>
<!--ADDED BY SMITA...START-->
<!--<script>
 function aprvActnonboardng(aprv,id)
   {
 //alert("hii");
  if(aprv == "aid")
    {
    
   $('#aprvSection').load('<?php echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvupdate.php?id='+id+'&aprv='+aprv).fadeIn('fast');    
   }
    else if(aprv == 'hid')
    { 
   $('#aprvSection').load('<?php echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvupdate.php?id='+id+'&aprv='+aprv).fadeIn('fast'); 
   }
    else
   {
   $('#aprvSection').load('<?php echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvupdate.php?id='+id+'&aprv='+aprv).fadeIn('fast'); 
   }   
  }
</script>-->
<!--ADDED BY SMITA...END-->
  </body>
</html>

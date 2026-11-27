<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('conditionsformatrix.php'); ?>
<?php require_once('../approvalmatrixfunction.php');
include_once('functions.php');
   
 ?>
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
            /*$(".backto-top-menu").click(function(){
               $(".pending-heading").toggle("slow");
            });*/

            $(".backto-top-menu").click(function(){
               $(".pending-heading").slideToggle("slow");
               if ($('.backto-top-menu i').hasClass('fa-chevron-down')) {
                  $('.backto-top-menu i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
               }
               else {
                 $('.backto-top-menu i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
               }
            });
         });
      </script>
      <style type="text/css">
         .fancy-button {
         background: linear-gradient(to right, #25aae1, #4481eb, #04befe, #3f86ed);
         color: #fff;
         margin: 3px;
         padding: 17px 60px;
         text-align: center;
         background-size: 300% 100%;
         overflow: hidden;
         position: relative;
         box-shadow: 0 5px 15px rgb(0 0 0 / 20%);
         width: 117px;
         }
         .fancy-button:after {
         content: "";
         position: absolute;
         left: 0;
         top: 0;
         height: 490%;
         width: 140%;
         color: #fff;
         background: #2467d9;
         -webkit-transition: all .5s ease-in-out;
         transition: all .5s ease-in-out;
         -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
         transform: translateX(-99%) translateY(-13%) rotate(56deg);
         }
         .fancy-button:hover:after{
         -webkit-transform: translateX(-9%) translateY(-25%) rotate(45deg);
         transform: translateX(-9%) translateY(-25%) rotate(45deg);
         }
         .fancy-button span {
         position: relative; 
         z-index: 1;
         color: #fff;
         }
         .btn-vertical {
         background: linear-gradient(to right, #503b8f, #684cb7, #04befe, #3f86ed);
         font-size: 13px;
         color: #fff;
         margin: 3px;
         padding: 17px 60px;
         text-align: center;
         background-size: 300% 100%;
         overflow: hidden;
         position: relative;
         box-shadow: 0 5px 15px rgb(0 0 0 / 20%);
         /*width: 117px;*/
         }
         .btn-vertical:after {
         /*content: "";
         position: absolute;
         left: 0;
         top: 0;
         height: 478%;
         width: 147%;
         color: #fff;
         background: #2467d9;
         -webkit-transition: all .5s ease-in-out;
         transition: all .5s ease-in-out;
         -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
         transform: translateX(-99%) translateY(-13%) rotate(56deg);*/
         content: "";
         position: absolute;
         left: 0;
         top: 0;
         height: 538%;
         width: 320%;
         color: #fff;
         background: #2467d9;
         -webkit-transition: all .5s ease-in-out;
         transition: all .5s ease-in-out;
         -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
         transform: translateX(-111%) translateY(-13%) rotate(60deg);
         }
         /*.btn-vertical:hover:after{
         -webkit-transform: translateX(-9%) translateY(-25%) rotate(45deg);
         transform: translateX(-9%) translateY(-25%) rotate(45deg);
         }*/
         .btn-vertical span {
         position: relative; 
         z-index: 1;
         color: #fff;
         }
         .p-0{
         padding: 0 !important;
         }
         .mb-2{
         margin-bottom: 0.5rem!important;
         }
         .nav-pills li.active a{
         background: #333 !important;
         }
         .backto-main-menu {
         /*display: inline-block;
         float: left;*/
         background: hsl(256deg 41% 49%);
         padding: 7px 11px;
         color: #fff;
         cursor: pointer;
         border-radius: 50%;
         }
         /*.approval_topsec {
         position: relative;
         }*/
         .p-1 {
         padding:4px!important;
         }
         .p-2 {
         padding:8px!important;
         }
         .pt-1 {
         padding-top: 4px!important;
         }
         .px-2 {
         padding-right: 8px!important;
         padding-left: 8px!important;
         }
         .py-2 {
         padding-top: 8px!important;
         padding-bottom: 8px!important;
         }
         .backto-top-menu {
         position: absolute;
         right: 18px;
         top: 7px;
         display: inline-block;
         float: left;
         background: hsl(256deg 41% 49%);
         padding: 7px 11px;
         color: #fff;
         cursor: pointer;
         }
         .btn-outline {
          color: #040404;
          background-color: #ffffff;
          border-color: #4fbfa8;
          font-weight: bold;
          border-radius: 0;
         }
      </style>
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
                  <div class="col-md-6">
                     <div class="p-approvals float-left">
                        <h3>Pending Approval</h3>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="backto-top-menu float-right"><i class="fa fa-chevron-down"></i></div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <div class="pending_panel">
                        <div class="pending-heading">
                           <!-- Nav tabs -->
                           <!-- Nav tabs -->
                           <ul class="nav nav-pills">
                              <li class="asd"><a href="#Tender" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>TENDER &nbsp;<span class="badge"><?php echo tendRequests($con,$sessionid); ?></span></span></a></li>
                              <li class="asd"><a href="#NBI" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>NBI<span class="badge"><?php echo nbiRequests($con,$sessionid); ?></span></span></a></li>
                              <li class="asd"><a href="#Project" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>PROJECT&nbsp;<span class="badge"><?php if(projtotall($con,$jobapp,$drawapp)){ echo projtotall($con,$jobapp,$drawapp); }?></span></span></a></li>
                              <li class="asd"><a href="#Purchase" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>PURCHASE&nbsp;<span class="badge"><?php echo purRequests($con,$sessionid); ?></span></span></a></li>
                              <li class="asd"><a href="#Expense" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>EXPENSE&nbsp;<span class="badge"><?php if(cntTotPenExp($con,$sessionid) > 0){ echo cntTotPenExp($con,$sessionid); }?></span></span></a></li>
                              
                              <li class="asd"><a href="#Finance" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>FINANCE <span class="badge"><?php if(finRequests($con,$sessionid,$adtn,$pndngassign_status,$recheckid,$adttn,$myhold) > 0){ echo finRequests($con,$sessionid,$adtn,$pndngassign_status,$recheckid,$adttn,$myhold); }?></span></span></a></li>
                              <li class="asd"><a href="#Maintenance" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>MAINTENANCE<?php if($_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '202') {?> <span class="badge">
                                 <?php echo procrequest($con,$sessionid);?></span><?php } ?></span></a>
                              </li>
                              <li class="asd"><a href="#CRMWTP" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>CRMWTP 
                                 <?php  
                                 if(crmwtp_totalpending($con,$bill_approve,$bill_approve_ded)){?> <span class="badge"> <?php  echo crmwtp_totalpending($con,$bill_approve,$bill_approve_ded);?></span><?php } ?></span></a>
                              </li>
                              <li class="asd">
                                 <a href="#Collection" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()">
                                    <span>COLLECTION  
                                       <?php 
                                       $collec_approver=collection_approver($con);
                                       if( in_array($_SESSION['ERP_SESS_ID'], $collec_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collec_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collec_approver['third_approver']) )   
                                       {
                                          ?> 
                                          <span class="badge"><?php echo colltotalpending($con,$bill_approve,$bill_approve_ded);?></span>
                                          <?php 
                                       }
                                       ?>
                                    </span>
                                 </a>
                              </li>
                              <li class="asd"><a href="#HR" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>HR &nbsp;<span class="badge"><?php if(ttl_hr($con,$depts,$sessionid,$loc_typs,$h_levels,$repo_prsns,$supadm,$loc_ids,$ldtt)){ echo ttl_hr($con,$depts,$sessionid,$loc_typs,$h_levels,$repo_prsns,$supadm,$loc_ids,$ldtt); } ?></span></span></a></li>
                              <li class="asd"><a href="#Retail" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>RETAIL</a></li>
                              <li class="asd"><a href="#Rent" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>RENT <span class="badge"><?php if(rentRequests($con,$sessionid)>0){ echo rentRequests($con,$sessionid);} ?></span></span></a></li>
                              <li class="asd"><a href="#Resco" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>RESCO <span class="badge"><?php if(Alltotal_of_resco_cunt($con,$sessionid)>0){ echo Alltotal_of_resco_cunt($con,$sessionid);} ?></span></span></a></li>
                              <li class="asd"><a href="#Letter" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>LETTER <span class="badge"><?php if( TotalLtr($con,$sessionid) >0) {echo TotalLtr($con,$sessionid);} ?></span></span></a></li>
                              <li class="asd"><a href="#Asset" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>ASSET <span class="badge"><?php if(totalAsset($con,$sessionid)){ echo totalAsset($con,$sessionid);}?></span></span></a></li>
                              <li class="asd"><a href="#Hitomi" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>HITOMI <span class="badge"><?php if(hitomiRequests($con,$sessionid)>0){ echo hitomiRequests($con,$sessionid);} ?></span></span></a></li>
                              <li class="asd"><a href="#Telecaller" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>TELE CALLER <span class="badge"><?php if(total_telecaller($con,$sessionid)){ echo total_telecaller($con,$sessionid);}?></span></span></a></li>
                              <li class="asd"><a href="#Master" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>MASTER <span class="badge"><?php if(TotalMaster($con,$sessionid)){ echo TotalMaster($con,$sessionid);}?></span></span></a></li>
                              <li class="asd"><a href="#mySales" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>SALES DPR&nbsp;<span class="badge"><?php if(SALES($con,$sessionid)>0) {?><?php echo SALES($con,$sessionid);?><?php } ?></span></span></a>
                              </li>

                              <!-- Added by the Sreedhar for target Vs achievement module -->
                                 <li class="asd"><a href="#TargetVsAchievement" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>Tgt Vs Ach<span class="badge"><?php if(totalTarVsAch($con,$sessionid)){ echo totalTarVsAch($con,$sessionid);}?></span></span></a></li>
                              <!-- end of the top main heading for target Vs achievement module -->

                              <!-- general approval STARTS gHere -->
                                 <li class="asd"><a href="#GeneralApproval" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>GENERAL<span class="badge"><?php if(genaprvlpend($con,$sessionid)){ echo genaprvlpend($con,$sessionid);}?></span></span></a></li>
                              <!-- general approval ENDS gHere -->


                              <!-- IT Development STARTS gHere -->
                                 <li class="asd"><a href="#Itdevelopment" data-toggle="pill" class="fancy-button px-2 py-2" onclick="hidecontent()"><span>IT DEV<span class="badge"><?php if(Totalcomplain($con,$sessionid)>0){ echo Totalcomplain($con,$sessionid);} ?></span></span></a></li>
                              <!-- IT Development ENDS gHere -->
                           </ul>
                           <!-- Tab panes -->
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="tab-content p-0">

                              <!-- Target Vs achievement By #Sreedhar -->
                              <div class="tab-pane" id="TargetVsAchievement">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Target Vs Achievement</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#pendtarget" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendtarget')"><span>Targets <span class="badge"><?php if((totalTargetpen($con,$sessionid))>0){ echo totalTargetpen($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#pendachievement" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendachievement')"><span>Achievements <span class="badge"><?php if((totalAchpen($con,$sessionid))>0){ echo totalAchpen($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- Ebd if target Vs achievement  -->

                              <!-- general approval STARTS gHere -->
                              <div class="tab-pane" id="GeneralApproval">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">GENERAL APPROVAL</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#generalaprvl" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('generalaprvl')"><span>Approval <span class="badge"><?php if((genaprvlpend($con,$sessionid))>0){ echo genaprvlpend($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- general approval ENDS Here  -->

                              <!-- IT Development STARTS Here -->
                              <div class="tab-pane" id="Itdevelopment">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">IT DEVELOPMENT</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#complainaprvl" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('complainaprvl')"><span>ERP Complain <span class="badge"><?php if(TotalErpcomplain($con,$sessionid)>0){ echo TotalErpcomplain($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#backendchange" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('backendchange')"><span>Backend Change Request <span class="badge"><?php if(TotalBackendchange($con,$sessionid)>0){ echo TotalBackendchange($con,$sessionid);} ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- IT Development ENDS Here  -->
                              
                              <!-- Tender -->
                              <div class="tab-pane" id="Tender">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">TENDER</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#tendsearch" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('tendsearchreqall')"><span>Searching <span class="badge"><?php echo allTendSearchingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#tendtechbid" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('tendtechbidreqall')"><span>Tech Bidding <span class="badge"><?php echo allTendTechBiddingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#tendcost" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('tendcostreqall')"><span>Costing <span class="badge"><?php echo allTendCostingReq($con,$sessionid); ?></span></a></li>
                                                <li><a href="#tendtest" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('tendtestreqall')">Testing<span class="badge"><?php echo allTendTestingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#orderentry" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('tendorderentry')"><span>Order Entry<span class="badge"><?php if((orderentrycount($con,$sessionid)) > 0){ echo orderentrycount($con,$sessionid);} ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Tender -->
                              <!-- NBI -->
                              <div class="tab-pane" id="NBI">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">NBI</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#nbisearch" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('nbisearchreqall')"><span>Searching <span class="badge"><?php echo allnbiSearchingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#nbitechbid" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('nbitechbidreqall')"><span>Tech Bidding <span class="badge"><?php echo allnbiTechBiddingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#nbicost" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('nbicostreqall')"><span>Costing <span class="badge"><?php echo allnbiCostingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#nbitest" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('nbitestreqall')"><span>Testing<span class="badge"><?php echo allnbiTestingReq($con,$sessionid); ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of NBI -->
                              <!-- Project -->
                              <div class="tab-pane" id="Project">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">PROJECT</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#orderapp" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('orderapp')">Order Receipt Approval<span><?php if(order($con)){ echo order($con); }?></span></a></li>
                                                <li><a href="#vendassign"  class="btn-vertical" data-toggle="pill" onclick="aprvltypes('vendassign')">Vendor assign <span class="badge"><?php if(venderassign($con)){ echo venderassign($con); }?></span></a></li>
                                                <li><a href="#bomapproval" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('bomapproval')">Bom Approval <span class="badge"><?php if(bomapproval($con)){ echo bomapproval($con); }?></span></a></li>
                                                <li><a href="#proreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('proreq')"><span>Procurment Request <span class="badge"><?php if(proc($con)){ echo proc($con); }?></span></span></a></li>
                                                <li><a href="#vrreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('vrreq')"><span>Vendor Rate Request <span class="badge"><?php if(vendr($con)){ echo vendr($con); }?></span></span></a></li>
                                                 <li><a href="#adtnlvrreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('adtnlvrreq')"><span>Additional Vendor Rate Request <span class="badge"><?php if(vendor($con)){ echo vendor($con); }?></span></span></a></li>
                                                <li><a href="#clreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('clreq')"><span>Credit Limit Request<span class="badge"><?php if(criditlimit($con)){ echo criditlimit($con); }?></span></span></a></li>
                                                <li><a href="#joreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('joreq')"><span>Job Order Request<span class="badge"><?php if(job_order($con,$jobapp)){ echo job_order($con,$jobapp); }?></span></span></a></li>
                                                <li><a href="#draw" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('draw')"><span>Drawing <span class="badge"><?php if(draw($con,$drawapp)){ echo draw($con,$drawapp); }?></span></span></a></li>
                                                <li><a href="#bmsapp" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('bmsapp')"><span>Bms Approval <span class="badge"><?php if(bms($con)){ echo bms($con); }?></span></span></a></li>
                                                <li><a href="#subbmsapp" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('subbmsapp')"><span>SUB-BMS Approval<span class="badge"><?php if(subbms($con)){ echo subbms($con); }?></span></span></a></li>
                                                <li><a href="#villqty" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('villqty')"><span>Village Qty<span class="badge"><?php if(villqty($con)){ echo villqty($con); }?></span></span></a></li>
                                                <li><a href="#prjvaluation" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('prjvaluation')"><span>Project Valuation<span class="badge"><?php if(prjvaluation($con)){ echo prjvaluation($con); }?></span></span></a></li>
                                                <li><a href="#matreqst" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('matreqst')"><span>Material Request<span class="badge"><?php if(matreqst($con)){ echo matreqst($con); }?></span></span></a></li>
                                                <li><a href="#matissue" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('matissue')">Material Issue<span class="badge"><?php if(matissue($con)){ echo matissue($con); }?></span></a></li>
                                                <li><a href="#matrtngodown" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('matrtngodown')">Material Rtn to Godown<span class="badge"><?php if(matrtn_godown($con)){ echo matrtn_godown($con); }?></span></a></li>
                                                <li><a href="#matrtnsup" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('matrtnsup')">Material Rtn to Supplier<span class="badge"><?php if(matrtn_sup($con)){ echo matrtn_sup($con); }?></span></a></li>
                                                <li><a href="#matstoredispatch" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('matstoredispatch')">Store to Store Dispatch<span class="badge"><?php if(matstore_dispatch($con)){ echo matstore_dispatch($con); }?></span></a></li>
                                                <li><a href="#joreqcan" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('joreqcan')">Job Order Cancel Approval <span class="badge"><?php if(job_ordercan($con)){ echo job_ordercan($con); }?></span></a></li>

                                                <li><a href="#localpurc" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('localpurc')">Local Purchase <span class="badge"><?php if(localpur($con)){ echo localpur($con); }?></span></a></li>
                                             <li><a href="#prjdpr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('prjdpr')"><span>DPR<span class="badge"><?php if(projectdpr($con,$sessionid)){ echo projectdpr($con,$sessionid); }?></span></span></a></li>
                                             <li><a href="#prjadj" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('prjadj')"><span>Additional Work Update<span class="badge"><?php if(projectadjwork($con)){ echo projectadjwork($con); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Project -->
                              <!-- Purchase -->
                              <div class="tab-pane" id="Purchase">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">PURCHASE</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#purratereqall" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('purratereqall')"><span>Rate Request <span class="badge"><?php echo allPurRateReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#purcsreqall" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('purcsreqall')"><span>CS Request <span class="badge"><?php echo allPurCsReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#potermreqall" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('potermreqall')"><span>PO Term <span class="badge"><?php echo allPurPoTermReq($con,$sessionid); ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Purchase -->
                              <!-- Expense -->
                              <div class="tab-pane" id="Expense">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">EXPENSE</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <?php if(totJournalExp($con,$sessionid)>0){ ?>
                                                <li><a href="#expjrent" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('expjrent')"><span>Journal <span class="badge"><?php echo totJournalExp($con,$sessionid); ?></span></span></a></li>
                                                <?php }
                                                if(cntTotPenExpPmt($con,$sessionid)>0){ ?>
                                                   <li><a href="#exppmt" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('exppmt')"><span>Payment <span class="badge"><?php echo cntTotPenExpPmt($con,$sessionid); ?></span></span></a></li>
                                                <?php }
                                                if(pnd_expbill_cnt($con,$sessionid)>0){ ?>
                                                    <li><a href="#expbill" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('expbill')"><span>Expense Bill <span class="badge"><?php echo pnd_expbill_cnt($con,$sessionid); ?></span></span></a></li>
                                                <?php } ?>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Expense -->
                              <!-- Finance -->
                              <div class="tab-pane" id="Finance">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">FINANCE</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#vendinvprss" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('vendinvprss')"><span>Vendor Invoice <span class="badge"><?php if(totalVendInvcnt($con,$sessionid)>0){ echo totalVendInvcnt($con,$sessionid);} ?></span></span></a></li>
                                                <!-- payment request section by gayatri -->
                                                <li><a href="#finadj" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finadj')"><span>Adjustment Entry <span class="badge"><?php if(totalAdjPend($con,$sessionid)>0){ echo totalAdjPend($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#finpay" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finpay')"><span>Payment Pending Request <span class="badge"><?php if (totalPayReq($con,$sessionid)>0 ){ echo totalPayReq($con,$sessionid);}?></span></span></a></li>
                                                <li><a href="#finpayhold" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finpayhold')"><span>Payment Hold Request <span class="badge"><?php if (totalholdReq($con,$sessionid)>0 ){ echo totalholdReq($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#finpayassign" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('finpayassign')"><span>Payment Assign Request <span class="badge"><?php if (totalassignReq($con,$sessionid)>0 ){ echo totalassignReq($con,$sessionid);} ?></span></span></a></li>
                                                <!-- payment request section by gayatri end -->
                                                <li><a href="#fincheque" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('fincheque')"><span>Cheque Processing <span class="badge"><?php if (totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid)>0 ){ echo totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid); }?></span></span></a></li>
                                                <li><a href="#finlc" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finlc')"><span>LC Processing <span class="badge"><?php if (totalLcProcessing($con,$sessionid)>0 ){  echo totalLcProcessing($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#securitytype" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('securitytype')"><span>Security Type<span class="badge"><?php if(totalsecurity($con,$sessionid)>0){ echo totalsecurity($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#working_capital" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('working_capital')"><span>Working Capital <span class="badge"><?php if (work_cap_pending($con,$sessionid)>0 ){ echo work_cap_pending($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#debit_note" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('debit_note')"><span>Debit Note <span class="badge"><?php if (pnd_dn_cnt($con,$sessionid)>0 ){  echo pnd_dn_cnt($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#credit_note" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('credit_note')"><span>Credit Note <span class="badge"><?php if (pnd_cn_cnt($con,$sessionid)>0 ){ echo pnd_cn_cnt($con,$sessionid);}?></span></span></a></li>
                                                <li><a href="#limit_sanction" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('limit_sanction')"><span>Limit Sanction <span class="badge"><?php if (limit_sanc_pending($con,$sessionid)>0 ){ echo limit_sanc_pending($con,$sessionid);} ?></span></span></a></li>
                                                <!--Added by Amit on 25-05-2022 for Term Loan Application-->
                                                <li><a href="#Term_Loan" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('term_loan')"><span>Term Loan <span class="badge"><?php if(pendingTermLoan($con,$sessionid) > 0){ echo pendingTermLoan($con,$sessionid);} ?></span></span></a></li>

                                                <!--Added by Amit for Operator Application-->
                                                <li><a href="#Add_Optr" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('add_Optr')"><span>New Operator <span class="badge"><?php if(pendingAddOptr($con,$sessionid) > 0){ echo pendingAddOptr($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#Optr_Rate" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('optr_rate')"><span>Operator Rate <span class="badge"><?php if(pendingOptrRate($con,$sessionid) > 0){ echo pendingOptrRate($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#charity" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('charity')"><span>Charity<span class="badge"><?php if(charity($con,$sessionid)){ echo charity($con,$sessionid);}?></span><span></a></li>
                                                <li><a href="#fooding" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('fooding')"><span>Fooding Rates<span class="badge"><?php if(fooding($con,$sessionid)){ echo fooding($con,$sessionid);}?></span><span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Finance -->
                              <!-- Maintenance -->
                              <div class="tab-pane" id="Maintenance">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">MAINTENANCE</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <?php if($_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '202') {?>
                                                <li><a href="#mntncprocreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('mntncprocreq')"><span>Procurment Request <span class="badge"><?php echo procrequest($con,$sessionid); ?></span></span></a></li>
                                                <?php } ?>
                                                <li><a href="#maindpr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('maindpr')"><span>DPR<span class="badge"><?php if(maintenancedpr($con,$sessionid)){ echo maintenancedpr($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Maintenance -->
                              
                              <!-- CRMWTP -->
                              <div class="tab-pane" id="CRMWTP">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">CRMWTP</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#soentry" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('soentry')"><span>SO Entry <?php if(so_entry($con)){ ?><span class="badge"> <?php echo so_entry($con);?> </span><?php } ?></span></a></li>
                                                <li><a href="#collctn" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('collctn')"><span>Collection <span class="badge"><?php  if(collctn($con)){ echo collctn($con);} ?></span></span></a></li>
                                                <li><a href="#doentry" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('doentry')"><span>DO Entry <span class="badge"><?php if(do_entry($con)){ echo do_entry($con); } ?></span></span></a></li>
                                                <li><a href="#dispatch" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('dispatch')"><span>Dispatch <span class="badge"><?php if(dsptch($con)){ echo dsptch($con); } ?></span></span></a></li>
                                                <li><a href="#additionalinvoice" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('additionalinvoice')"><span>Additional Invoice <span class="badge"><?php if(addinv($con)){ echo addinv($con); } ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of CRMWTP -->
                              <!-- Collection -->
                              <div class="tab-pane coll" id="Collection">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">COLLECTION</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <?php $collection_approver=collection_approver($con); ?>
                                             <ul class="nav nav-pills">
                                                <li class="bill">
                                                   <a href="#billprint" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('billprint')">
                                                      <span>Bill Print
                                                         <?php 
                                                         if( in_array($_SESSION['ERP_SESS_ID'], $collection_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collection_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collection_approver['third_approver']) )
                                                         {
                                                            ?> 
                                                            <span class="badge"><?php echo bill_print($con);  ?></span>
                                                            <?php 
                                                         }
                                                         ?>
                                                      </span>
                                                   </a>
                                                </li>

                                                <li class="cmcbill">
                                                   <a href="#cmcbillprint" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('cmcbillprint')">
                                                      <span>CMC Bill Print
                                                         <?php
                                                         if( in_array($_SESSION['ERP_SESS_ID'], $collection_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collection_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collection_approver['third_approver']) )
                                                         {
                                                            ?>
                                                            <span class="badge"><?php  echo cmc_bill_print($con,$bill_approve); ?></span>
                                                            <?php
                                                         }
                                                         ?>
                                                      </span>
                                                   </a>
                                                </li>

                                                <li class="ded_map_EI">
                                                   <a href="#ded_map_EI" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ded_map_EI')">
                                                      <span>Deduction Mapping EI
                                                         <?php  
                                                         if( in_array($_SESSION['ERP_SESS_ID'], $collection_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collection_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collection_approver['third_approver']) )
                                                         {
                                                            ?> 
                                                            <span class="badge"><?php  echo deduction_map_EI_pending($con,$bill_approve); ?></span>
                                                            <?php 
                                                         }
                                                         ?>
                                                      </span>
                                                   </a>
                                                </li>

                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Collection -->

                              <!-- HR -->
                              <div class="tab-pane" id="HR">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">HR</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#loanadv" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('loanadv')"><span>Loan Advance <span class="badge"><?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm); } ?></span></span></a></li>
                                                <li><a href="#salaryadv" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('salaryadv')"><span>Salary Advance <span class="badge"><?php  if(ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)){ echo ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm); } ?></span></span></a></li>
                                                <li><a href="#assetfin" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('assetfin')"><span>Asset Finance <span class="badge"><?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm); } ?></span></span></a></li>
                                                <li><a href="#othrdduc" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('othrdduc')"><span>Other Deduction<span class="badge"><?php if(ttl_otherdduc($con,$sessionid)){ echo ttl_otherdduc($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#leaveapp" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('leaveapp')"><span>Leave Apply <span class="badge"><?php if(ttl_leaveapp($con,$sessionid)){ echo ttl_leaveapp($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#leavecan" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('leavecan')"><span>Leave Cancel <span class="badge"><?php  if(ttl_leavecan($con,$sessionid)){ echo ttl_leavecan($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#attendance" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('attendance')"><span>Attendance <span class="badge"><?php  if(ttl_attendance($con,$depts,$h_levels,$repo_prsns,$sessionid,$ldtt)){ echo ttl_attendance($con,$depts,$h_levels,$repo_prsns,$sessionid,$ldtt); } ?></span></span></a></li>
                                                <li><a href="#resignation" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('resignation')"><span>Resignation <span class="badge"><?php  if(ttl_resignation($con,$sessionid,$depts,$h_levels)){echo ttl_resignation($con,$sessionid,$depts,$h_levels); } ?></span></span></a></li>
                                                <li><a href="#attpro" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('attpro')"><span>Attendance Processing <span class="badge"><?php  if(ttl_attendanceprocessing($con,$depts,$h_levels)){echo ttl_attendanceprocessing($con,$depts,$h_levels); } ?></span></span></a></li>
                                                <li><a href="#salpro" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('salpro')"><span>Salary Processing <span class="badge"><?php  if(ttl_salaryprocessing($con,$sessionid)){echo ttl_salaryprocessing($con,$sessionid); } ?></span></span></a></li>
                                                <!--ADDED BY SMITA -->
                                                <li><a href="#od" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('od')"><span>Out of Office Duty<span class="badge"><?php  if(ttl_odaprv($con,$sessionid)){echo ttl_odaprv($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#odleave" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('odleave')"><span>Compensatory Leave<span class="badge"><?php if(ttl_odleaveaprv($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_odleaveaprv($con,$sessionid)+ttl_odleaveaprvhr($con,$sessionid); } else if(ttl_odleaveaprvhr($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_odleaveaprvhr($con,$sessionid)+ ttl_odleaveaprv($con,$sessionid);} else if(ttl_odleaveaprv($con,$sessionid)){ echo ttl_odleaveaprv($con,$sessionid);} else {echo ''; } ?></span></span></a></li>
                                                <li><a href="#outod" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('outod')"><span>Return Post OD<span class="badge"><?php  if(ttl_outodaprv($con,$sessionid)){echo ttl_outodaprv($con,$sessionid); } ?></span></span></a></li>
                                                <!--ADDED BY SUBHANKAR TRIPATHY -->
                                                <li><a href="#manpreq" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('manpreq')"><span>Manpower Recruitment<span class="badge"><?php if($_SESSION['ERP_SESS_ID'] == '24'){echo ttl_manpreqaprv($con,$sessionid); }else if($_SESSION['ERP_SESS_ID'] == '1'){ echo ttl_manpreqaprv2($con,$sessionid);}?></span></span></a></li>
                                                <li><a href="#jobdes" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('jobdes')"><span>Job Description<span class="badge"><?php if($_SESSION['ERP_SESS_ID'] == '24'){echo ttl_jd1($con,$sessionid); }else if($_SESSION['ERP_SESS_ID'] == '1'){ echo ttl_jd2($con,$sessionid);}?></span></span></a></li>
                                                <!-- end by SUBHANKAR TRIPATHY -->
                                                <li><a href="#onboarding" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('onboarding')"><span>Onboarding<span class="badge"><?php if(ttl_onboardaprv($con,$sessionid)){echo ttl_onboardaprv($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#lvassign" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('lvassign')"><span>Leave Assignment<span class="badge"><?php if(ttl_lvassignaprv($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_lvassignaprv($con,$sessionid); }?></span></span></a></li>
                                                <!--<li><a href="#promotion" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('promotion')"><span>Promotion<span class="badge"><?php if(ttl_promotion($con,$sessionid)){ echo ttl_promotion($con,$sessionid); } ?></span></span></a></li>-->
                                                <li><a href="#increment" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('increment')"><span>PTI <span class="badge"><?php if(ttl_increment($con,$sessionid)){ echo ttl_increment($con,$sessionid); } ?></span></span></a></li>
                                                <!--<li><a href="#transfer" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('transfer')">Transfer<span class="badge"><?php  if(ttl_transfer($con,$sessionid)){ echo ttl_transfer($con,$sessionid); } ?></span></a></li>-->
                                                <li><a href="#taxdeduct" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('taxdeduct')"><span>Tax Deduction <span class="badge"><?php  if(ttl_taxdeduct($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '312')){ echo ttl_taxdeduct($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#fullnfinal" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('fullnfinal')"><span>Full and Final Settlement <span class="badge"><?php if(ttl_fullnfinal($con,$sessionid)){ echo ttl_fullnfinal($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#arrear" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('arrear')"><span>Arrear  <?php if(arrearattpending($con,$sessionid)>0){ echo '<span class="badge">'; echo arrearattpending($con,$sessionid); echo '</span>';}?></span></a></li>
                                                
                                                <!-------------wfh by chinmayee-------------->
                                                <li><a href="#wfh" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('wfh')"><span>WFH <span class="badge"> <?php if(wfhappending($con,$sessionid)>0){ echo wfhappending($con,$sessionid); }?></span></span></a>
                                                </li>
                                               <!-------------------End of wfh----------------------->
                                               <!-------------Reconcile by chinmayee-------------->
                                                <li><a href="#wfhreconcile" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('wfhreconcile')"><span>WFH Reconcile <span class="badge"><?php if(wfhrecappending($con,$sessionid)>0){ echo wfhrecappending($con,$sessionid); }?></span></span></a>
                                                </li>
                                               <!-------------------End of reconcile----------------------->
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of HR -->

                              <!-- Retail -->
                              <div class="tab-pane" id="Retail">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">RETAIL</h4>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Retail -->
                              <!-- Rent -->
                              <div class="tab-pane" id="Rent">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">RENT</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#rentrequest" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rentrequest')"><span>Rent Request <span class="badge"><?php if((totalrentReq($con,$sessionid))>0){ echo totalrentReq($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#rentdetails" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rentdetails')"><span>Rent Detail Request <span class="badge"><?php if((totalrentdetails($con,$sessionid))>0){ echo totalrentdetails($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Rent -->
                               <!-- Hitomi -->
                              <div class="tab-pane" id="Hitomi">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Hitomi</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#assignedtome" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('assignedtome')"><span>Hitomi Assigned To Me <span class="badge"><?php if((totalhitomiassignedtome($con,$sessionid))>0){ echo totalhitomiassignedtome($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#assignedbyme" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('assignedbyme')"><span>Hitomi Assigned By Me <span class="badge"><?php if((totalhitomiassignedbyme($con,$sessionid))>0){ echo totalhitomiassignedbyme($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#finalcomplete" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('finalcomplete')"><span>Hitomi For Final Complete <span class="badge"><?php if((totalhitomifinalcomplete($con,$sessionid))>0){ echo totalhitomifinalcomplete($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Hitomi -->
                             <!-- Resco  start by puja-->
                              <div class="tab-pane" id="Resco">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">RESCO</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#rescoprocreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rescoprocreq')"><span>Procurement Request <span class="badge"><?php if((totalprocmntReq($con,$sessionid))>0){ echo totalprocmntReq($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#rescovaluetn" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rescovaluetn')"><span> Value Evaluation <span class="badge"><?php if((totalevaluetn($con,$sessionid))>0){ echo totalevaluetn($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#rescoadd_unt" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rescoadd_unt')"><span> Add Unit <span class="badge"><?php if((total_unt($con,$sessionid))>0){ echo total_unt($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#rescodevic_dtls" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rescodevic_dtls')"><span> Device <span class="badge"><?php if((total_devic($con,$sessionid))>0){ echo total_devic($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#rescocompnent_dtls" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rescocompnent_dtls')"><span> Check List <span class="badge"><?php if((total_component($con,$sessionid))>0){ echo total_component($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#rescobill_dtls" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rescobill_dtls')"><span> Bill <span class="badge"><?php if((total_bill($con,$sessionid))>0){ echo total_bill($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#rescdpr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rescdpr')"><span>DPR<span class="badge"><?php if(rescodpr($con,$sessionid)){ echo rescodpr($con,$sessionid); }?></span></span></a></li>
                                            
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Resco by puja -->
                              <!-- Letter  start by souvik-->
                              <div class="tab-pane" id="Letter">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">LETTER</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#hrappr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('hrappr')"><span>HR Letter <span class="badge"><?php if(HRPandingLetter($con,$sessionid)>0){echo HRPandingLetter($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#otherappr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('otherappr')"><span>Other Letter <span class="badge"><?php if(OtherPandingLetter($con,$sessionid)>0){echo OtherPandingLetter($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#recvltr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('recvltr')"><span>Received Letter Complete <span class="badge"><?php if(ReceivedLetter($con,$sessionid)>0){echo ReceivedLetter($con,$sessionid);} ?></span></span></a></li>
                                                <!-- 
                                                <li><a href="#hrappr" class="btn-vertical" data-toggle="pill"  id="hr" >HR Letter <span class="badge"><?php echo HRPandingLetter($con,$sessionid); ?></span></a></li>
                                                <li><a href="#otherappr" class="btn-vertical" data-toggle="pill"  id="other" >Other Letter <span class="badge"><?php echo OtherPandingLetter($con,$sessionid); ?></span></a></li> 
                                                -->
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Letter -->
                              <!-- Start of Sales Dpr -->
                              <div class="tab-pane" id="mySales">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">SALES DPR</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                               <li><a href="#salesdpr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('salesdpr')"><span>DPR<span class="badge"><?php if(SALES($con,$sessionid)){ echo SALES($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Sales Dprr -->
                              <!-- Asset -->
                              <div class="tab-pane" id="Asset">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">ASSET</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                  <li><a href="#assetitemreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetitemreq')"><span>Item Details <span class="badge"><?php if(itemrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo itemrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>

                                                  <li><a href="#assetfieldreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetfieldreq')"><span>Field Details <span class="badge"><?php if(fieldrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo fieldrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>

                                                  <li><a href="#assetstockreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetstockreq')"><span>Stock Entry <span class="badge"><?php if(stockrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo stockrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>

                                                  <li><a href="#assetstockassign" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetstockassign')"><span>Stock Assignment <span class="badge"><?php if(stockassignAsset($con,$_SESSION['ERP_SESS_ID'])){ echo stockassignAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                                <li><a href="#assetprocreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetprocreq')"><span>Procurment Request <span class="badge"><?php if(procrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo procrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                                <li><a href="#assetmainreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetmainreq')"><span>Maintenance Request <span class="badge"><?php if(mainrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo mainrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                               
                                                <li><a href="#assetrecovreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetrecovreq')"><span>Recovery <span class="badge"><?php if(recovrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo recovrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>

                                                <li><a href="#assetinsurancereq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetinsurancereq')"><span>Insurance <span class="badge"><?php if(insurancerequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo insurancerequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>

                                                <li><a href="#assetpollutionreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetpollutionreq')"><span>Pollution <span class="badge"><?php if(pollutionrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo pollutionrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Asset -->
                                   <!-- Telecaller -->
                              <div class="tab-pane" id="Telecaller">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">TELECALLER</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#telecallerpendinglist" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('telecaller_request')"><span>Officer <span class="badge"><?php if((total_telecaller($con,$sessionid)) > 0){ echo total_telecaller($con,$sessionid);} ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Telecaller -->
                              <!-- Master -->
                              <div class="tab-pane" id="Master">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Finance</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#pendbnkaccount" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendbnkaccount')"><span>Bank Account <span class="badge"><?php if((ttlpendbnkacc($con,$sessionid))>0){ echo ttlpendbnkacc($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#pendltrmaster" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendltrmaster')"><span>Letter Master <span class="badge"><?php if((TotalLtrApproval($con,$sessionid))>0){ echo TotalLtrApproval($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#master_project" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('master_project')"><span>Project <span class="badge"><?php if((TotalprojectApproval($con,$sessionid))>0){ echo TotalprojectApproval($con,$sessionid); }?></span></span></a></li>
                                                <!-- This is added by Sreedhar Panigrahi  -->
                                                 <li><a href="#penbenefimstr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('penbenefimstr')"><span> Beneficiary Account <span class="badge"><?php if((TotalPenBeniCount($con,$sessionid))>0){ echo TotalPenBeniCount($con,$sessionid); }?></span></span></a></li>
                                                 <!-- end of adding by Sreedhar -->
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                    <!-----------------------arrear master by chinmayee---------------->
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">HR</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#arrearm" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendarrear')"><span>Arrear Master <span class="badge"></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                              <!----------arrear master------->
                              <!----------manage godown------->
                              <div class="row">
                                 <div class="col-md-12">
                                    <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">PROJECT</h4>
                                 </div>
                                 <div class="col-lg-12 col-md-12 mb-2">
                                    <div class="ten-vertical">
                                       <ul class="nav nav-pills">
                                          <li><a href="#godownmstr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('godownmstr')"><span> Manage Godown <span class="badge"><?php if((ttlpendgodown($con,$sessionid))>0){ echo ttlpendgodown($con,$sessionid); }?></span></span></a></li>
                                       </ul>
                                    </div>
                                 </div>
                              </div>
                                    <!----------manage godown------->
                              </div>
                              </div>
                              <!-- End of Rent -->
                              <div class="col-lg-12 col-md-12 p-0" id="aprvtypes">
                              </div>
                              <div class="ccol-lg-12 col-md-12 p-0" id="aprvSection">
                              </div>
                           </div>
                        </div>
                        <!-- /.panel-body -->
                     </div>
                  </div>
               </div>
            </section>
            <!-- /#page-wrapper -->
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

         function setSessiondata(aprvtyp) {
            var module=$('li.asd.active >a').attr('href');
            $.ajax({
               url:"set_sessiondata.php",
               data:{aprvtyp:aprvtyp,module:module},
               type:'POST',
               success:function(result) {
                  var res = $.trim(result);
                  if(res!=''){
                     document.location=res;
                  }
               }
            });
         }

         function getAprvlPage(aprvtyp) {
            //Tender Start
            setSessiondata(aprvtyp);
            if (aprvtyp == 'tendsearchreqall') {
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
            else if (aprvtyp == 'tendorderentry') {
               $.ajax({
                  url:"tender/oderentryapproval.php",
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

            //Asset Section Starts Here..
            else if(aprvtyp == 'assetitemreq'){
               $.ajax({
                  url:"asset/item_pend.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetfieldreq'){
               $.ajax({
                  url:"asset/field_entry_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetstockreq'){
               $.ajax({
                  url:"asset/stock_entry_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetstockassign'){
               $.ajax({
                  url:"asset/stock_assign_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            else if(aprvtyp == 'assetprocreq'){
               $.ajax({
                  url:"asset/procurement_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            else if(aprvtyp == 'assetmainreq'){
               $.ajax({
                  url:"asset/maintenance_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetrecovreq'){
               $.ajax({
                  url:"asset/recovery_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetinsurancereq'){
               $.ajax({
                  url:"asset/insurance_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }

            else if(aprvtyp == 'assetpollutionreq'){
               $.ajax({
                  url:"asset/pollution_pending.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            }
            // else if(aprvtyp == 'assetstockassgn'){
            //    $.ajax({
            //       url:"asset/pr_stock_assaignment.php",
            //       success:function(result) {
            //          var res = $.trim(result);
            //          $("#aprvSection").html(res);
            //       }
            //    });
            // }

            // else if(aprvtyp == 'assetstocrec'){
            //    $.ajax({
            //       url:"asset/recovery_pend.php",
            //       success:function(result) {
            //          var res = $.trim(result);
            //          $("#aprvSection").html(res);
            //       }
            //    });
            // }

            // else if(aprvtyp == 'assetprocreq'){
            //    $.ajax({
            //       url:"asset/pr_pend.php",
            //       success:function(result) {
            //          var res = $.trim(result);
            //          $("#aprvSection").html(res);
            //       }
            //    });
            // }
           
            // else if(aprvtyp == 'assetmainreq'){
            //    $.ajax({
            //       url:"asset/aset_req_pending.php",
            //       success:function(result) {
            //          var res = $.trim(result);
            //          $("#aprvSection").html(res);
            //       }
            //    });
            // }

            //Asset Section Ends Here..

            //Telecaller Strat
            else if (aprvtyp == 'telecaller_request'){
               $.ajax({
                  url:"telecaller/officer_approve.php",
                  success:function(result) {
                     var res = $.trim(result);
                     $("#aprvSection").html(res);
                  }
               });
            } 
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

               /*if(types == 'deduction'){
                  $('.ded').addClass('active');
               }
               
               if(types == 'cmcdeduction'){
                  $('.cmcded').addClass('active');
               }*/

               if(types!=""){
                 aprvltypes(types);
               }   
            }
            //$('#ss1').val('');
         });
      </script>

      <script>
         function aprvActn(aprv,joid){
            window.location = '<?php echo SITE_URL; ?>/basic/approvals/project/aprvupdt.php?id='+joid+'&aprv='+aprv; 
         }
         
         function aprvActn2(aprvs,joid){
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
            
           $('#aprvSection').load('<?php //echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvupdate.php?id='+id+'&aprv='+aprv).fadeIn('fast');    
           }
            else if(aprv == 'hid')
            { 
           $('#aprvSection').load('<?php //echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvupdate.php?id='+id+'&aprv='+aprv).fadeIn('fast'); 
           }
            else
           {
           $('#aprvSection').load('<?php //echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvupdate.php?id='+id+'&aprv='+aprv).fadeIn('fast'); 
           }   
          }
         </script>-->
      <!--ADDED BY SMITA...END-->
   </body>
</html>
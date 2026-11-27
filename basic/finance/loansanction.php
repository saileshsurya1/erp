<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Limit Sanction : Suryam Group</title>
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
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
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
         $('#allLoans, #pendingLoans, #recheckLoans, #liveLoans, #closedLoans').DataTable({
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
                     <h4 class="page-header alert-success p-3">
                        <span><?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?></span> Limit Sanction
                     </h4>
                  </div>
              </div>
               <div class="row">
                  <!-- Body Starts Here -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <button onClick='javascript:location.href="addloanlimit.php"' class="btn btn-success fw-bolder mb-2">Add Limit Sanction</button>
                     <div class="panel tabbed-panel panel-success">
                        <div class="panel-heading clearfix">
                           <div class="pull-left"></div>
                           <div class="panel-title pull-right p-0">
                               <ul class="nav nav-tabs fw-bolder">
                                 <li class="active"><a href="#all" data-toggle="tab">All</a></li>
                                 <li><a href="#pending" data-toggle="tab">PENDING</a></li>
                                 <li><a href="#recheck" data-toggle="tab">RECHECK</a></li>
                                 <li><a href="#live" data-toggle="tab">LIVE</a></li>
                                 <li><a href="#closed" data-toggle="tab">CLOSED</a></li>
                              </ul>
                           </div>
                        </div>
                           <!-- Approvals -->
                           <?php if(isset($msge)) { echo "<b><p style=color:#05b832;>".$msge."</p></b>"; } ?>
                              <div class="panel-body">
                                 <div class="tab-content">
                                    <div class="tab-pane fade in active" id="all">
                                       <!------------------- Initial Assignment Table ------------------->
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered" id="allLoans">
                                             <thead>
                                                <tr class="bg-dark">
                                                   <th>SL.NO.</th>
                                                   <th>Sanction ID</th>
                                                   <th>LETTER NO.</th>
                                                   <th>FINANCIAL INST NAME</th>
                                                   <th>BRANCH</th>
                                                   <th>FIN INST TYPE</th>
                                                   <th>ORGANISATION</th>
                                                   <th>SANC AMT</th>
                                                   <th>DT OF SANC</th>
                                                   <th>DT OF EXP</th>
                                                   <th>STATUS</th>
                                                   <th>OPERATIONS</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` ORDER BY `id` DESC");
                                                   $i=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   {
                                                   
                                                   ?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td><?php echo $fetch->sanc_id; ?></td>
                                                   <td><?php echo $fetch->letter_no; ?></td>
                                                   <td>
                                                      <?php
                                                         if ($fetch->fin_inst_type == 'Bank') {
                                                           $bnkid = $fetch->bank_nbfc_id;
                                                           $bnkqr = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid'");
                                                           $fthbnk = mysqli_fetch_object($bnkqr);
                                                           echo $fthbnk->bankname;
                                                         } else {
                                                           $nbfcid = $fetch->bank_nbfc_id;
                                                           $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
                                                           $fthnbfc = mysqli_fetch_object($nbfcqr);
                                                           echo $fthnbfc->nbfcname;
                                                         }
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->branch_name; ?></td>
                                                   <td><?php echo $fetch->fin_inst_type; ?></td>
                                                   <td>
                                                      <?php
                                                         $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                         $fthorg = mysqli_fetch_object($nbfcqr);
                                                         echo $fthorg->organisation;
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->sanc_amt; ?></td>
                                                   <td><?php echo $fetch->do_sanc; ?></td>
                                                   <td><?php echo $fetch->do_exp; ?></td>
                                                   <td>
                                                      <?php if($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0){
                                                         echo "Waiting For Approval";
                                                         } elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                                         echo "First Stage(Approve)";
                                                         }
                                                         elseif($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 3 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0)
                                                         {
                                                         echo "First Stage(Recheck)";
                                                         }
                                                         elseif ($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 5 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                                         echo "First Stage(Cancel)";
                                                         }
                                                         elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 2 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                                         echo "Approved";
                                                         }
                                                         elseif($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 4 && $fetch->scndstg_cancl == 0){
                                                         echo "Second Stage(Recheck)";
                                                         }
                                                         elseif($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 6){
                                                         echo "Second Stage(Cancel)";
                                                         }
                                                         ?>
                                                   </td>
                                                    <td>
                                                        <?php 
                                                        if($fetch->created_by == $_SESSION['ERP_SESS_ID'] && $fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0){ ?>
                                                        <a href="editloanlimit.php?eid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                        <?php } ?>
                                                        <?php 
                                                        if($fetch->created_by == $_SESSION['ERP_SESS_ID'] &&  $fetch->firstg_rechk == 3 ||  $fetch->scndstg_rechk == 4){ ?>
                                                        <a href="editloanlimit.php?eid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                        <?php } ?>
                                                        <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        <?php
                                                         if($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2 && $fetch->do_exp < date("Y-m-d") &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                        <a href="renewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Renew</b></a>
                                                        <?php } ?>
                                                      </td>
                                                
                                                </tr>
                                                <?php $i++; } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                       <!------------------- Initial Assignment End ------------------->
                                    </div>
                                    <div class="tab-pane fade" id="pending">
                                       <!------------------- Confirmation Table ------------------->
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered" id="pendingLoans">
                                             <thead>
                                                <tr class="bg-dark">
                                                   <th>SL.NO.</th>
                                                   <th>Sanction ID</th>
                                                   <th>LETTER NO.</th>
                                                   <th>FINANCIAL INST NAME</th>
                                                   <th>BRANCH</th>
                                                   <th>FIN INST TYPE</th>
                                                   <th>ORGANISATION</th>
                                                   <th>SANC AMT</th>
                                                   <th>DT OF SANC</th>
                                                   <th>DT OF EXP</th>
                                                   <th>STATUS</th>
                                                   <th>OPERATIONS</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php 
                                                   if($_SESSION['ERP_SESS_ID']=='43'){
                                                     $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");
                                                   } else if ($_SESSION['ERP_SESS_ID']=='584') {
                                                     $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");
                                                   }
                                                   $i=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   {
                                                   ?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td><?php echo $fetch->sanc_id; ?></td>
                                                   <td><?php echo $fetch->letter_no; ?></td>
                                                   <td>
                                                      <?php
                                                         if ($fetch->fin_inst_type == 'Bank') {
                                                           $bnkid = $fetch->bank_nbfc_id;
                                                           $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid'");
                                                           $fthbnk = mysqli_fetch_object($bnkqr);
                                                           echo $fthbnk->bnkname;
                                                         } else {
                                                           $nbfcid = $fetch->bank_nbfc_id;
                                                           $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
                                                           $fthnbfc = mysqli_fetch_object($nbfcqr);
                                                           echo $fthnbfc->nbfcname;
                                                         }
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->branch_name; ?></td>
                                                   <td><?php echo $fetch->fin_inst_type; ?></td>
                                                   <td>
                                                      <?php
                                                         $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                         $fthorg = mysqli_fetch_object($nbfcqr);
                                                         echo $fthorg->organisation;
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->sanc_amt; ?></td>
                                                   <td><?php echo $fetch->do_sanc; ?></td>
                                                   <td><?php echo $fetch->do_exp; ?></td>
                                                   <td><?php echo "Pending"; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->created_by == $_SESSION['ERP_SESS_ID'] && $fetch->firstg_rechk == 3){ ?>
                                                      <a href="editloanlimit.php?eid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                      <?php } ?>
                                                      <?php 
                                                         if($fetch->created_by == $_SESSION['ERP_SESS_ID'] &&  $fetch->scndstg_rechk == 4){ ?>
                                                      <a href="editloanlimit.php?eid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                      <?php } ?>
                                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                      <?php
                                                         if($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2 && $fetch->do_exp < date("Y-m-d") &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                      <a href="renewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Renew</b></a>
                                                      <?php } ?>
                                                   </td>
                                                </tr>
                                                <?php $i++; } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                       <!------------------- Confirmation End ------------------->
                                    </div>
                                    <div class="tab-pane fade" id="recheck">
                                       <!------------------- Final Statement Table------------------->
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered" id="recheckLoans">
                                             <thead>
                                                <tr class="bg-dark">
                                                   <th>SL.NO.</th>
                                                   <th>Sanction ID</th>
                                                   <th>LETTER NO.</th>
                                                   <th>FINANCIAL INST NAME</th>
                                                   <th>BRANCH</th>
                                                   <th>FIN INST TYPE</th>
                                                   <th>ORGANISATION</th>
                                                   <th>SANC AMT</th>
                                                   <th>DT OF SANC</th>
                                                   <th>DT OF EXP</th>
                                                   <th>STATUS</th>
                                                   <th>OPERATIONS</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' OR `scndstg_rechk`='4' ORDER BY `sanc_id` ASC");
                                                   $i=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   {
                                                   ?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td><?php echo $fetch->sanc_id; ?></td>
                                                   <td><?php echo $fetch->letter_no; ?></td>
                                                   <td>
                                                      <?php
                                                         if ($fetch->fin_inst_type == 'Bank') {
                                                           $bnkid = $fetch->bank_nbfc_id;
                                                           $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid'");
                                                           $fthbnk = mysqli_fetch_object($bnkqr);
                                                           echo $fthbnk->bnkname;
                                                         } else {
                                                           $nbfcid = $fetch->bank_nbfc_id;
                                                           $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
                                                           $fthnbfc = mysqli_fetch_object($nbfcqr);
                                                           echo $fthnbfc->nbfcname;
                                                         }
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->branch_name; ?></td>
                                                   <td><?php echo $fetch->fin_inst_type; ?></td>
                                                   <td>
                                                      <?php
                                                         $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                         $fthorg = mysqli_fetch_object($nbfcqr);
                                                         echo $fthorg->organisation;
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->sanc_amt; ?></td>
                                                   <td><?php echo $fetch->do_sanc; ?></td>
                                                   <td><?php echo $fetch->do_exp; ?></td>
                                                   <td><?php echo "Recheck"; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->created_by == $_SESSION['ERP_SESS_ID'] && $fetch->firstg_rechk == 3){ ?>
                                                      <a href="editloanlimit.php?eid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                      <?php } ?>
                                                      <?php 
                                                         if($fetch->created_by == $_SESSION['ERP_SESS_ID'] &&  $fetch->scndstg_rechk == 4){ ?>
                                                      <a href="editloanlimit.php?eid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                      <?php } ?>
                                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                      <?php
                                                         if($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2 && $fetch->do_exp < date("Y-m-d") &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                      <a href="renewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Renew</b></a>
                                                      <?php } ?>
                                                   </td>
                                                </tr>
                                                <?php $i++; } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                       <!------------------- Final Statement End ------------------->
                                    </div>
                                    <div class="tab-pane fade" id="live">
                                       <!------------------- Final Statement Table------------------->
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered" id="liveLoans">
                                             <thead>
                                                <tr class="bg-dark">
                                                   <th>SL.NO.</th>
                                                   <th>Sanction ID</th>
                                                   <th>LETTER NO.</th>
                                                   <th>FINANCIAL INST NAME</th>
                                                   <th>BRANCH</th>
                                                   <th>FIN INST TYPE</th>
                                                   <th>ORGANISATION</th>
                                                   <th>SANC AMT</th>
                                                   <th>DT OF SANC</th>
                                                   <th>DT OF EXP</th>
                                                   <th>STATUS</th>
                                                   <th>OPERATIONS</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' ORDER BY `sanc_id` ASC");
                                                   $i=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   {
                                                   ?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td><?php echo $fetch->sanc_id; ?></td>
                                                   <td><?php echo $fetch->letter_no; ?></td>
                                                   <td>
                                                      <?php
                                                         if ($fetch->fin_inst_type == 'Bank') {
                                                           $bnkid = $fetch->bank_nbfc_id;
                                                           $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid'");
                                                           $fthbnk = mysqli_fetch_object($bnkqr);
                                                           echo $fthbnk->bnkname;
                                                         } else {
                                                           $nbfcid = $fetch->bank_nbfc_id;
                                                           $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
                                                           $fthnbfc = mysqli_fetch_object($nbfcqr);
                                                           echo $fthnbfc->nbfcname;
                                                         }
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->branch_name; ?></td>
                                                   <td><?php echo $fetch->fin_inst_type; ?></td>
                                                   <td>
                                                      <?php
                                                         $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                         $fthorg = mysqli_fetch_object($nbfcqr);
                                                         echo $fthorg->organisation;
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->sanc_amt; ?></td>
                                                   <td><?php echo $fetch->do_sanc; ?></td>
                                                   <td><?php echo $fetch->do_exp; ?></td>
                                                   <td><?php echo "Approved"; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->created_by == $_SESSION['ERP_SESS_ID'] && $fetch->firstg_rechk == 3){ ?>
                                                      <a href="editloanlimit.php?eid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                      <?php } ?>
                                                      <?php 
                                                         if($fetch->created_by == $_SESSION['ERP_SESS_ID'] &&  $fetch->scndstg_rechk == 4){ ?>
                                                      <a href="editloanlimit.php?eid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                      <?php } ?>
                                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                      <?php
                                                         if($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2 && $fetch->do_exp < date("Y-m-d") &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                      <a href="renewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Renew</b></a>
                                                      <?php } ?>
                                                   </td>
                                                </tr>
                                                <?php $i++; } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                       <!------------------- Final Statement End ------------------->
                                    </div>
                                    <div class="tab-pane fade" id="closed">
                                       <!------------------- Final Statement Table------------------->
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered" id="closedLoans">
                                             <thead>
                                                <tr class="bg-dark">
                                                   <th>SL.NO.</th>
                                                   <th>Sanction ID</th>
                                                   <th>LETTER NO.</th>
                                                   <th>FINANCIAL INST NAME</th>
                                                   <th>BRANCH</th>
                                                   <th>FIN INST TYPE</th>
                                                   <th>ORGANISATION</th>
                                                   <th>SANC AMT</th>
                                                   <th>DT OF SANC</th>
                                                   <th>DT OF EXP</th>
                                                   <th>STATUS</th>
                                                   <th>OPERATIONS</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' ORDER BY `sanc_id` ASC");
                                                   $i=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   {
                                                   ?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td><?php echo $fetch->sanc_id; ?></td>
                                                   <td><?php echo $fetch->letter_no; ?></td>
                                                   <td>
                                                      <?php
                                                         if ($fetch->fin_inst_type == 'Bank') {
                                                           $bnkid = $fetch->bank_nbfc_id;
                                                           $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid'");
                                                           $fthbnk = mysqli_fetch_object($bnkqr);
                                                           echo $fthbnk->bnkname;
                                                         } else {
                                                           $nbfcid = $fetch->bank_nbfc_id;
                                                           $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
                                                           $fthnbfc = mysqli_fetch_object($nbfcqr);
                                                           echo $fthnbfc->nbfcname;
                                                         }
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->branch_name; ?></td>
                                                   <td><?php echo $fetch->fin_inst_type; ?></td>
                                                   <td>
                                                      <?php
                                                         $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                         $fthorg = mysqli_fetch_object($nbfcqr);
                                                         echo $fthorg->organisation;
                                                         ?>
                                                   </td>
                                                   <td><?php echo $fetch->sanc_amt; ?></td>
                                                   <td><?php echo $fetch->do_sanc; ?></td>
                                                   <td><?php echo $fetch->do_exp; ?></td>
                                                   <td><?php echo "Closed"; ?></td>
                                                   <td>
                                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <All CPBG>
   # Page Name: allcpbg.php <self page name>
   # About Page: This page For All CPBG.
           
   # Creation By: Gayatri <who created the page>
   # Creation Date: 2022-02-16 <page creation date>
   
   # Linked Page(s): allcpbg.php<pages name that link with this page>
   # Database Tables: fin_fddtls.
   #Link Master tables:mst_emp,prj_organisation.
    <tables name that link with this page>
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
      <title>All CPBG : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <!-- <script src="../js/bootstrap.min.js"></script> -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <link href="../css/startmin.css" rel="stylesheet">
      <style>
         /* Style the tab */
         .tab {
         overflow: hidden;
         border: 1px solid #0a408d;
         background-color: #0a408d;
         color: #fff;
         }
         /* Style the buttons inside the tab */
         .tab button {
         background-color: inherit;
         float: left;
         border: none;
         outline: none;
         cursor: pointer;
         padding: 5px 16px;
         transition: 0.3s;
         font-size: 12px;
         }
         /* Change background color of buttons on hover */
         .tab button:hover {
         background-color: #ddd;
         color: #000;
         }
         /* Create an active/current tablink class */
         .tab button.active {
         background-color: #ccc;
         color: #000;
         }
         /* Style the tab content */
         .tabcontent {
         display: none;
         padding: 6px 12px;
         border: 1px solid #ccc;
         border-top: none;
         }
      </style>
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
      <script>
         $(document).ready(function() {
         
            $('.alemd').DataTable({
         
             pagingType: "full_numbers",
         
             stateSave: true
         
            });
         
         } );
         
      </script>
      <script src="../js/emdsection.js"></script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <h4 class="page-header">All CPBG</h4>
               </div>
            </div>
            <span> 
            <?php if(isset($_GET['msg'])) {
               $msg = $_GET['msg'];
               echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
               } ?>
            </span>
            <span> <button onClick='javascript:location.href="add_cpbg.php"' class="btn btn-success btn-md" style="font-weight: bold;">ADD CPBG</button></span>
            <br><br>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here -->    
               <div class="col-lg-12">
                  <div class="panel panel-default">
                     <div class="tab">
                        <?php 
                           $slctalld = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `status`='0'");
                           
                           $cntfts = mysqli_num_rows($slctalld);
                           
                           $slctscn = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE  `status`='1'");
                           
                           $cntscn = mysqli_num_rows($slctscn);
                            
                           $slctrechk = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `created_by`='$_SESSION[ERP_SESS_ID]' AND (`status`='8' or`status`='9')") ; 
                           $cntrchk = mysqli_num_rows($slctrechk);
                           
                           $istcancel = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `status`='6'");
                           
                           $firstcancel = mysqli_num_rows($istcancel);
                           
                           $secondcancel = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `status`='7'");
                           
                           $seccancel = mysqli_num_rows($secondcancel);
                           
                           ?>
                        <button class="tablinks" onclick="openCity(event, 'All')" id="defaultOpen">All</button>
                        <button class="tablinks" onclick="openCity(event, 'Pending')">Pending<span class="badge"><?php if($cntfts != 0 && $_SESSION['ERP_SESS_ID'] == '43'){ echo $cntfts; } elseif ($cntscn != 0 && $_SESSION['ERP_SESS_ID'] == '8') { echo $cntscn;  } ?></span></button>
                        <button class="tablinks" onclick="openCity(event, 'Approve')">Approve</button>
                        <button class="tablinks" onclick="openCity(event, 'Cancel')">Cancel<span class="badge"></span></button>
                        <button class="tablinks" onclick="openCity(event, 'Recheck')">Recheck<span class="badge"><?php if($cntrchk != 0) { echo $cntrchk; } ?></span></button>
                     </div>
                     <!-- all listing -->
                     <div id="All" class="tabcontent">
                        <div class="panel-body">
                           <div class="table-responsive" class="tabcontent">
                              <table class="table table-striped alemd" style="width:100%;" border='2'>
                                 <thead>
                                    <tr style="background-color:#e0dbdb;">
                                       <th>#</th>
                                       <th>CPBG NO.</th>
                                       <th>Organisation</th>
                                       <th>Tender No</th>
                                       <th>State</th>
                                       <th>Dept</th>
                                       <th>Amount</th>
                                       <th>R. Date</th>
                                       <th>Status</th>
                                       <th>Expiry Status</th>
                                       <th>View & Operate</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $today = date("Y-m-d");
                                       $result = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` ORDER BY `id` DESC"); 
                                       $i=1;
                                       while($fetch=mysqli_fetch_object($result))
                                       {           
                                       ?>  
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo "CPBG".$fetch->id; ?></td>
                                       <td><?php 
                                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                             $ftporg= mysqli_fetch_object($orgp);
                                          
                                          echo $ftporg->organisation; 
                                           ?></td>
                                       <td><?php 
                                          $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->cpbg_tender_no'");
                                             $fted= mysqli_fetch_object($tend);
                                          echo $fted->tndrnum; 
                                           ?></td>
                                       <td><?php 
                                          $bds=$fetch->state_cpbg;
                                          
                                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                          
                                          $fetchst = mysqli_fetch_object($sqry);
                                          
                                          echo $fetchst->sname;
                                          
                                           ?></td>
                                       <td>
                                          <?php  
                                             $deptid = $fetch->dept_cpbg;
                                             $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                             $fetchst = mysqli_fetch_object($sqry);
                                             echo $fetchst->department; 
                                             ?>
                                       </td>
                                       <td><?php echo $fetch->cpbg_amnt; ?></td>
                                       <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                       <td> 
                                          <?php 
                                             if($fetch->status == 0){
                                             
                                                 echo "Waiting For Approval";
                                             
                                             }elseif ($fetch->status == 1) {
                                             
                                                 echo "First Stage (Approve)";
                                             
                                             }elseif ($fetch->status == 2) {
                                             
                                                 echo "Approved";
                                             
                                             }elseif ($fetch->status == 3) {
                                             
                                                 echo "Used";
                                             
                                             }elseif ($fetch->status == 4) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 5) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 6) {
                                             
                                                 echo "First Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 7) {
                                             
                                                 echo "Second Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 8) {
                                             
                                                 echo "First Stage (Recheck)";
                                             
                                             }elseif($fetch->status == 9){
                                             
                                                 echo "Second Stage(Recheck)";
                                             
                                             }
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $cpbgexpi= mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                             while($fetchss=mysqli_fetch_object($cpbgexpi)){
                                                 $date = date("Y-m-d");
                                                 if($fetchss->expiry_date != ''){
                                                     $expdate = date('Y-m-d',strtotime('-15 days',strtotime(str_replace('/', '-', $fetchss->expiry_date))));
                                                     if ($date > $expdate) {
                                                         echo '<span style="color:red">Expired</span>';
                                                         break;
                                                     }else{
                                                         echo '<span style="color:red">No Expiry</span>';
                                                         break;
                                                     }
                                                 }else{
                                                     echo '<span style="color:red">No Expiry Date Available</span>';
                                                     break;
                                                 }
                                                 
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <a href="viewcpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                          <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                          <a href="add_cpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                          <?php } ?>
                                       </td>
                                    </tr>
                                    <?php  $i++;} ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!-- all Pending -->
                     <div id="Pending" class="tabcontent">
                        <div class="panel-body">
                           <div class="table-responsive" class="tabcontent">
                              <table class="table table-striped alemd" style="width:100%;" border='2'>
                                 <thead>
                                    <tr style="background-color:#e0dbdb;">
                                       <th>#</th>
                                       <th>CPBG NO.</th>
                                       <th>Organisation</th>
                                       <th>Tender No</th>
                                       <th>State</th>
                                       <th>Dept</th>
                                       <th>Amount</th>
                                       <th>R. Date</th>
                                       <th>Status</th>
                                       <th>Expiry Status</th>
                                       <th>View & Operate</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $today = date("Y-m-d");
                                       if($_SESSION['ERP_SESS_ID'] == '8'){
                                            $result = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `status`='1'  ORDER BY `id` DESC"); 
                                       }else{
                                            $result = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `status`='0' ORDER BY `id` DESC"); 
                                       } 
                                       $i=1;
                                       while($fetch=mysqli_fetch_object($result))
                                       {           
                                       ?>  
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo "CPBG".$fetch->id; ?></td>
                                       <td><?php 
                                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                             $ftporg= mysqli_fetch_object($orgp);
                                          
                                          echo $ftporg->organisation; 
                                           ?></td>
                                       <td><?php 
                                          $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->cpbg_tender_no'");
                                             $fted= mysqli_fetch_object($tend);
                                          echo $fted->tndrnum; 
                                           ?></td>
                                       <td><?php 
                                          $bds=$fetch->state_cpbg;
                                          
                                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                          
                                          $fetchst = mysqli_fetch_object($sqry);
                                          
                                          echo $fetchst->sname;
                                          
                                           ?></td>
                                       <td>
                                          <?php  
                                             $deptid = $fetch->dept_cpbg;
                                             $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                             $fetchst = mysqli_fetch_object($sqry);
                                             echo $fetchst->department; 
                                             ?>
                                       </td>
                                       <td><?php echo $fetch->cpbg_amnt; ?></td>
                                       <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                       <td> 
                                          <?php 
                                             if($fetch->status == 0){
                                             
                                                 echo "Waiting For Approval";
                                             
                                             }elseif ($fetch->status == 1) {
                                             
                                                 echo "First Stage (Approve)";
                                             
                                             }elseif ($fetch->status == 2) {
                                             
                                                 echo "Approved";
                                             
                                             }elseif ($fetch->status == 3) {
                                             
                                                 echo "Used";
                                             
                                             }elseif ($fetch->status == 4) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 5) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 6) {
                                             
                                                 echo "First Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 7) {
                                             
                                                 echo "Second Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 8) {
                                             
                                                 echo "First Stage (Recheck)";
                                             
                                             }elseif($fetch->status == 9){
                                             
                                                 echo "Second Stage(Recheck)";
                                             
                                             }
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $cpbgexpi= mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                             while($fetchss=mysqli_fetch_object($cpbgexpi)){
                                                 $date = date("Y-m-d");
                                                 if($fetchss->expiry_date != ''){
                                                     $expdate = date('Y-m-d',strtotime('-15 days',strtotime(str_replace('/', '-', $fetchss->expiry_date))));
                                                     if ($date > $expdate) {
                                                         echo '<span style="color:red">Expired</span>';
                                                         break;
                                                     }else{
                                                         echo '<span style="color:red">No Expiry</span>';
                                                         break;
                                                     }
                                                 }else{
                                                     echo '<span style="color:red">No Expiry Date Available</span>';
                                                     break;
                                                 }
                                                 
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <a href="viewcpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                          <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                          <a href="add_cpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                          <?php } ?>
                                       </td>
                                    </tr>
                                    <?php  $i++;} ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!-- all Approve -->
                     <div id="Approve" class="tabcontent">
                        <div class="panel-body">
                           <div class="table-responsive" class="tabcontent">
                              <table class="table table-striped alemd" style="width:100%;" border='2'>
                                 <thead>
                                    <tr style="background-color:#e0dbdb;">
                                       <th>#</th>
                                       <th>CPBG NO.</th>
                                       <th>Organisation</th>
                                       <th>Tender No</th>
                                       <th>State</th>
                                       <th>Dept</th>
                                       <th>Amount</th>
                                       <th>R. Date</th>
                                       <th>Status</th>
                                       <th>Expiry Status</th>
                                       <th>View & Operate</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $today = date("Y-m-d");
                                       $result = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` Where `status`='2' ORDER BY `id` DESC"); 
                                       $i=1;
                                       while($fetch=mysqli_fetch_object($result))
                                       {           
                                       ?>  
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo "CPBG".$fetch->id; ?></td>
                                       <td><?php 
                                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                             $ftporg= mysqli_fetch_object($orgp);
                                          
                                          echo $ftporg->organisation; 
                                           ?></td>
                                       <td><?php 
                                          $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->cpbg_tender_no'");
                                             $fted= mysqli_fetch_object($tend);
                                          echo $fted->tndrnum; 
                                           ?></td>
                                       <td><?php 
                                          $bds=$fetch->state_cpbg;
                                          
                                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                          
                                          $fetchst = mysqli_fetch_object($sqry);
                                          
                                          echo $fetchst->sname;
                                          
                                           ?></td>
                                       <td>
                                          <?php  
                                             $deptid = $fetch->dept_cpbg;
                                             $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                             $fetchst = mysqli_fetch_object($sqry);
                                             echo $fetchst->department; 
                                             ?>
                                       </td>
                                       <td><?php echo $fetch->cpbg_amnt; ?></td>
                                       <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                       <td> 
                                          <?php 
                                             if($fetch->status == 0){
                                             
                                                 echo "Waiting For Approval";
                                             
                                             }elseif ($fetch->status == 1) {
                                             
                                                 echo "First Stage (Approve)";
                                             
                                             }elseif ($fetch->status == 2) {
                                             
                                                 echo "Approved";
                                             
                                             }elseif ($fetch->status == 3) {
                                             
                                                 echo "Used";
                                             
                                             }elseif ($fetch->status == 4) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 5) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 6) {
                                             
                                                 echo "First Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 7) {
                                             
                                                 echo "Second Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 8) {
                                             
                                                 echo "First Stage (Recheck)";
                                             
                                             }elseif($fetch->status == 9){
                                             
                                                 echo "Second Stage(Recheck)";
                                             
                                             }
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $cpbgexpi= mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                             while($fetchss=mysqli_fetch_object($cpbgexpi)){
                                                 $date = date("Y-m-d");
                                                 if($fetchss->expiry_date != ''){
                                                     $expdate = date('Y-m-d',strtotime('-15 days',strtotime(str_replace('/', '-', $fetchss->expiry_date))));
                                                     if ($date > $expdate) {
                                                         echo '<span style="color:red">Expired</span>';
                                                         break;
                                                     }else{
                                                         echo '<span style="color:red">No Expiry</span>';
                                                         break;
                                                     }
                                                 }else{
                                                     echo '<span style="color:red">No Expiry Date Available</span>';
                                                     break;
                                                 }
                                                 
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <a href="viewcpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                          <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                          <a href="add_cpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                          <?php } ?>
                                       </td>
                                    </tr>
                                    <?php  $i++;} ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!-- all Cancel -->
                     <div id="Cancel" class="tabcontent">
                        <div class="panel-body">
                           <div class="table-responsive" id="London" class="tabcontent">
                              <table class="table table-striped alemd" style="width:100%;" border='2'>
                                 <thead>
                                    <tr style="background-color:#e0dbdb;">
                                       <th>#</th>
                                       <th>CPBG NO.</th>
                                       <th>Organisation</th>
                                       <th>Tender No</th>
                                       <th>State</th>
                                       <th>Dept</th>
                                       <th>Amount</th>
                                       <th>R. Date</th>
                                       <th>Status</th>
                                       <th>Expiry Status</th>
                                       <th>View & Operate</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $today = date("Y-m-d");
                                        $result = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE (`status`='6' or `status`='7') And `created_by`='$_SESSION[ERP_SESS_ID]' ORDER BY `id` DESC"); 
                                       $i=1;
                                       while($fetch=mysqli_fetch_object($result))
                                       {           
                                       ?>  
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo "CPBG".$fetch->id; ?></td>
                                       <td><?php 
                                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                             $ftporg= mysqli_fetch_object($orgp);
                                          
                                          echo $ftporg->organisation; 
                                           ?></td>
                                       <td><?php 
                                          $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->cpbg_tender_no'");
                                             $fted= mysqli_fetch_object($tend);
                                          echo $fted->tndrnum; 
                                           ?></td>
                                       <td><?php 
                                          $bds=$fetch->state_cpbg;
                                          
                                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                          
                                          $fetchst = mysqli_fetch_object($sqry);
                                          
                                          echo $fetchst->sname;
                                          
                                           ?></td>
                                       <td>
                                          <?php  
                                             $deptid = $fetch->dept_cpbg;
                                             $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                             $fetchst = mysqli_fetch_object($sqry);
                                             echo $fetchst->department; 
                                             ?>
                                       </td>
                                       <td><?php echo $fetch->cpbg_amnt; ?></td>
                                       <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                       <td> 
                                          <?php 
                                             if($fetch->status == 0){
                                             
                                                 echo "Waiting For Approval";
                                             
                                             }elseif ($fetch->status == 1) {
                                             
                                                 echo "First Stage (Approve)";
                                             
                                             }elseif ($fetch->status == 2) {
                                             
                                                 echo "Approved";
                                             
                                             }elseif ($fetch->status == 3) {
                                             
                                                 echo "Used";
                                             
                                             }elseif ($fetch->status == 4) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 5) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 6) {
                                             
                                                 echo "First Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 7) {
                                             
                                                 echo "Second Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 8) {
                                             
                                                 echo "First Stage (Recheck)";
                                             
                                             }elseif($fetch->status == 9){
                                             
                                                 echo "Second Stage(Recheck)";
                                             
                                             }
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $cpbgexpi= mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                             while($fetchss=mysqli_fetch_object($cpbgexpi)){
                                                 $date = date("Y-m-d");
                                                 if($fetchss->expiry_date != ''){
                                                     $expdate = date('Y-m-d',strtotime('-15 days',strtotime(str_replace('/', '-', $fetchss->expiry_date))));
                                                     if ($date > $expdate) {
                                                         echo '<span style="color:red">Expired</span>';
                                                         break;
                                                     }else{
                                                         echo '<span style="color:red">No Expiry</span>';
                                                         break;
                                                     }
                                                 }else{
                                                     echo '<span style="color:red">No Expiry Date Available</span>';
                                                     break;
                                                 }
                                                 
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <a href="viewcpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                          <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                          <a href="add_cpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                          <?php } ?>
                                       </td>
                                    </tr>
                                    <?php  $i++;} ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!-- all Recheck -->
                     <div id="Recheck" class="tabcontent">
                        <div class="panel-body">
                           <div class="table-responsive" id="London" class="tabcontent">
                              <table class="table table-striped alemd" style="width:100%;" border='2'>
                                 <thead>
                                    <tr style="background-color:#e0dbdb;">
                                       <th>#</th>
                                       <th>CPBG NO.</th>
                                       <th>Organisation</th>
                                       <th>Tender No</th>
                                       <th>State</th>
                                       <th>Dept</th>
                                       <th>Amount</th>
                                       <th>R. Date</th>
                                       <th>Status</th>
                                       <th>Expiry Status</th>
                                       <th>View & Operate</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $today = date("Y-m-d");
                                        $result = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `created_by`= '$_SESSION[ERP_SESS_ID]' AND (`status`='8' or `status`='9')  ORDER BY `id` DESC");
                                       $i=1;
                                       while($fetch=mysqli_fetch_object($result))
                                       {           
                                       ?>  
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo "CPBG".$fetch->id; ?></td>
                                       <td><?php 
                                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                             $ftporg= mysqli_fetch_object($orgp);
                                          
                                          echo $ftporg->organisation; 
                                           ?></td>
                                       <td><?php 
                                          $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->cpbg_tender_no'");
                                             $fted= mysqli_fetch_object($tend);
                                          echo $fted->tndrnum; 
                                           ?></td>
                                       <td><?php 
                                          $bds=$fetch->state_cpbg;
                                          
                                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                          
                                          $fetchst = mysqli_fetch_object($sqry);
                                          
                                          echo $fetchst->sname;
                                          
                                           ?></td>
                                       <td>
                                          <?php  
                                             $deptid = $fetch->dept_cpbg;
                                             $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                             $fetchst = mysqli_fetch_object($sqry);
                                             echo $fetchst->department; 
                                             ?>
                                       </td>
                                       <td><?php echo $fetch->cpbg_amnt; ?></td>
                                       <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                       <td> 
                                          <?php 
                                             if($fetch->status == 0){
                                             
                                                 echo "Waiting For Approval";
                                             
                                             }elseif ($fetch->status == 1) {
                                             
                                                 echo "First Stage (Approve)";
                                             
                                             }elseif ($fetch->status == 2) {
                                             
                                                 echo "Approved";
                                             
                                             }elseif ($fetch->status == 3) {
                                             
                                                 echo "Used";
                                             
                                             }elseif ($fetch->status == 4) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 5) {
                                             
                                                 echo "Return";
                                             
                                             }elseif ($fetch->status == 6) {
                                             
                                                 echo "First Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 7) {
                                             
                                                 echo "Second Stage(Cancel)";
                                             
                                             }elseif ($fetch->status == 8) {
                                             
                                                 echo "First Stage (Recheck)";
                                             
                                             }elseif($fetch->status == 9){
                                             
                                                 echo "Second Stage(Recheck)";
                                             
                                             }
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php 
                                             $cpbgexpi= mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                             while($fetchss=mysqli_fetch_object($cpbgexpi)){
                                                 $date = date("Y-m-d");
                                                 if($fetchss->expiry_date != ''){
                                                     $expdate = date('Y-m-d',strtotime('-15 days',strtotime(str_replace('/', '-', $fetchss->expiry_date))));
                                                     if ($date > $expdate) {
                                                         echo '<span style="color:red">Expired</span>';
                                                         break;
                                                     }else{
                                                         echo '<span style="color:red">No Expiry</span>';
                                                         break;
                                                     }
                                                 }else{
                                                     echo '<span style="color:red">No Expiry Date Available</span>';
                                                     break;
                                                 }
                                                 
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <a href="viewcpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                          <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                          <a href="add_cpbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                          <?php } ?>
                                       </td>
                                    </tr>
                                    <?php  $i++;} ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
               </div>
               <!-- //Body Ends Here -->      
            </div>
            <!-- /.row -->
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->      
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script>
         function openCity(evt, cityName) {
         
           var i, tabcontent, tablinks;
         
           tabcontent = document.getElementsByClassName("tabcontent");
         
           for (i = 0; i < tabcontent.length; i++) {
         
             tabcontent[i].style.display = "none";
         
           }
         
           tablinks = document.getElementsByClassName("tablinks");
         
           for (i = 0; i < tablinks.length; i++) {
         
             tablinks[i].className = tablinks[i].className.replace(" active", "");
         
           }
         
           document.getElementById(cityName).style.display = "block";
         
           evt.currentTarget.className += " active";
         
         }
         
         document.getElementById("defaultOpen").click();
         
      </script>
   </body>
</html>
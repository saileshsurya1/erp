<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include "securityfunctions.php";
  $db = new securityfunctions($con);
  include('../../workflownotif.php');
?>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <Approval View APS>
    # Page Name: viewbg.php <self page name>
    # About Page: This page For Approval View APS.
            
    # Creation By: Gayatri <who created the page>
    # Creation Date: 2021-11-30 <page creation date>
       
    # Linked Page(s): pending_aps.php <pages name that link with this page>
    # Database Tables: fin_apsdtls,fin_apsapndtls,fin_aps_enquiry_msgs.
    #Link Master tables: fin_bank,mst_emp,fin_fddtls.
     <tables name that link with this page>
    -->
<?php
    $history="-1";
    ?>
<?php
    // For First Stage Approval
    if(isset($_POST['fapproval'])){ 
        $aps_id = $_GET['id'];
        $approve_by= $_SESSION['ERP_SESS_ID'];
        $approve_on= date('Y-m-d H:i:s');
        $apv_res = mysqli_real_escape_string($con, $_POST['apv_res']);
        $updt= mysqli_query($con, "UPDATE `fin_apsdtls` SET `status`='1',`approve_date` = '$approve_on' WHERE `id`='$aps_id'"); // first_stgapv status 1 For Fast Stage Approval
        if($updt){
          $insrtscn = mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs`(`aps_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','1','$apv_res','Istapproval','$approve_by','$created_on','1')");
          /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id`='".$last_id."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = "APS_".$last_id;
            $bg_amnt = $row->aps_amnt;
            $approvalname = $_SESSION['ERP_SESS_FULLNAME'];
            $notificationmsg = " APS Number : ".$bgdoc_no."  of Rs ".$bg_amnt." is pending for 2nd stage approval ";
            sendWfnotification($con,$notificationmsg,$last_id,"APS",'','','43',"finance/security/allaps.php",$created_by);
         /* notification section End */
           $msg = "APS First Stage Approve Successfully"; 
        }
        else{
           $msg = "APS First Stage Not Approve Successfully";
        }
        if($_GET['types']=='APS'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=APS'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allaps.php?msg=".$msg."'";
            echo"</script>";
        }
    } 
    // For 2nd Stage Approval
    if(isset($_POST['sapproval'])){ 
        $aps_id = $_GET['id'];
        $saprv_res = mysqli_real_escape_string($con, $_POST['saprv_res']);
        $approve_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $approve_on= date('Y-m-d');
        $updt= mysqli_query($con, "UPDATE `fin_apsdtls` SET `status`='2',`secapprove_date` = '$approve_on' WHERE `id`='$aps_id'"); // For scnds_aprvl status 2 For 2nd Stage Approval 
        $updt= mysqli_query($con, "UPDATE `fin_apsapndtls` SET `status`='1' WHERE `aps_id`='$aps_id'"); // For scnds_aprvl status 2 For 2nd Stage Approval 
        if($updt){
            $insrtscn = mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs`(`aps_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','2','$saprv_res','2ndapproval','$approve_by','$created_on','1')");
                $msg = "APS Second Stage Approve Successfully"; 
            $cntads = count($_POST['fdid']);
                for($j = 0; $j < $cntads; $j++) {
                    if(isset($_POST['saprv_res']) && $_POST['securitytype'] [$j] == 'FD') {
                      $emd_id = mysqli_real_escape_string($con, $_POST['emd_id']);
                      $updt= mysqli_query($con, "UPDATE `fin_fd_useddetail` SET `status`='1' WHERE `securityid`='$emd_id'");
                    }
                    if(isset($_POST['saprv_res']) && $_POST['securitytype'] [$j] == 'BG') {
                      $emd_id = mysqli_real_escape_string($con, $_POST['emd_id']);
                      $updt= mysqli_query($con, "UPDATE `fin_bg_useddetail` SET `status`='1' WHERE `securityid`='$emd_id'");
                    }
                    if(isset($_POST['saprv_res']) && $_POST['securitytype'] [$j] == 'DD') {
                      $emd_id = mysqli_real_escape_string($con, $_POST['emd_id']);
                      $updt= mysqli_query($con, "UPDATE `fin_dd_useddetail` SET `status`='1' WHERE `securityid`='$emd_id'");
                    }

                }
                /* notification section */
                $last_id = $_GET['id'];
                $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id`='".$last_id."'");
                $row = mysqli_fetch_object($sqlctqu);
                $bgdoc_no = "APS_".$last_id;
                $bg_amnt = $row->aps_amnt;
                $approvalname = $_SESSION['ERP_SESS_FULLNAME'];
                $notificationmsg = "APS Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been approved by ".$_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$row->created_by,"finance/security/allaps.php",$created_by);
                /* notification section End */
                $msg = "APS Second Stage Approve Successfully"; 

            }
        else{
            $msg = "APS Second Stage Not Approve Successfully";  
        }
        if($_GET['types']=='APS'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=APS'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allaps.php?msg=".$msg."'";
            echo"</script>";
        } 
    }   
    // For 1st Stage Recheck
    if(isset($_POST['frecheck'])){ 
        $aps_id = $_GET['id'];
        $rechk_r = mysqli_real_escape_string($con, $_POST['rechk_r']);
        $rechk_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updt= mysqli_query($con, "UPDATE `fin_apsdtls` SET `status`='8' WHERE `id`='$aps_id'");
        // firstg_rechk status For 1st stage Recheck
        if($updt){
            $insrtrhk = mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','8','$rechk_r','Firstrecheck','$rechk_by','$created_on','1')");
            /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id`='".$last_id."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = "APS_".$last_id;
            $bg_amnt = $row->aps_amnt;
            $approvalname = $_SESSION['ERP_SESS_FULLNAME'];
            $notificationmsg = " APS Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been recheck by ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$row->created_by,"finance/security/allaps.php",$created_by);
         /* notification section End */
            $msg= "APS First Stage Recheck Successfully";
        }
        else{
            $msg= "APS First Stage Not Recheck Successfully";
        }
        if($_GET['types']=='APS'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=APS'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allaps.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    //For 2nd Stage Recheck
    if(isset($_POST['scndrechk'])){ 
        $aps_id = $_GET['id'];
        $srchk_res = mysqli_real_escape_string($con, $_POST['srchk_res']);
        $rechk_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $recheck_on= date('Y-m-d');
        $supdt= mysqli_query($con, "UPDATE `fin_apsdtls` SET `status`='9',`recheck_dt`='$recheck_on' WHERE `id`='$aps_id'"); //  For scnd_stgrechk status 6 For 2nd Stage Recheck
        if($supdt){
            $insrtrhk = mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`,`message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','9','$srchk_res','secondrecheck','$rechk_by','$created_on','1')");
            /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id`='".$last_id."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = "APS_".$last_id;
            $bg_amnt = $row->aps_amnt;
            $approvalname = $_SESSION['ERP_SESS_FULLNAME'];
            $notificationmsg = " APS Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been recheck by ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$row->created_by,"finance/security/allaps.php",$created_by);
            /* notification section End */
            $msg= "Second Stage Recheck Successfully";
        }else{
            $msg= "Second Stage Not Recheck Successfully";
        }
        if($_GET['types']=='APS'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=APS'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allaps.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For Fast Stage Cancel
    if(isset($_POST['fcancel'])){
        $aps_id= $_GET['id'];
        $cancel_rf = mysqli_real_escape_string($con, $_POST['cancel_rf']);
        $cancel_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updtfcb= mysqli_query($con, "UPDATE `fin_apsdtls` SET `status`='6' WHERE `id`='$aps_id'"); // firstg_cancel status 4 for 1st stage Cancel
        $updtfemd= mysqli_query($con, "UPDATE `fin_apsapndtls` SET `status`='0' WHERE `aps_id`='$aps_id'");
        $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$aps_id' ORDER BY `id`  DESC");
        while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
            $secrytpe=$rmftchobj->secrytpe;
            $fdno_emd=$rmftchobj->docno;
            $amtfd_emd=$rmftchobj->ramt_emd;
            $fdamt_usdg=$rmftchobj->amt_usdg;
            $total=$amtfd_emd+$fdamt_usdg;
            if($secrytpe == 'FD'){
                $fdtotaluse= mysqli_query($con, "SELECT sum(amt_usdg) as total_fd FROM `fin_emdapndtls` WHERE `docno`='$fdno_emd'");
                $resfdused = mysqli_fetch_object($fdtotaluse);
                $total_used=$resfdused->total_fd;
                $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$total_used',`remaingfd_amt`='$total' WHERE `id`='$fdno_emd'");
            }elseif($secrytpe == 'BG'){
                $updtfbg= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='0' WHERE `id`='$fdno_emd'");
            }elseif($secrytpe == 'DD'){
                $updtfdd= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='0' WHERE `id`='$fdno_emd'");
            }
        }
        if($updtfcb){
           $insrtfc= mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`, `message`,`type`,  `created_by`, `created_on`, `status`) VALUES ('$aps_id','6','$cancel_rf','Firstcancel','$cancel_by','$created_on','1')");
           /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id`='".$last_id."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = "APS_".$last_id;
            $bg_amnt = $row->aps_amnt;
            $approvalname = $_SESSION['ERP_SESS_FULLNAME'];
            $notificationmsg = " APS Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$row->created_by,"finance/security/allaps.php",$created_by);
            /* notification section End */
            $msg= "APS First Stage Cancel Successfully";
        }else{
          $msg= "APS First Stage Not Cancel Successfully";
        }
        if($_GET['types']=='APS'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=APS'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allaps.php?msg=".$msg."'";
            echo"</script>";
        }
    }


// For 2nd Stage cancel
    if(isset($_POST['sncancl'])){ 
        $aps_id= $_GET['id'];
        $scancl_res= mysqli_real_escape_string($con, $_POST['scancl_res']);
        $cancel_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $cancel_on= date('Y-m-d');
        $updstgc= mysqli_query($con, "UPDATE `fin_apsdtls` SET `status`='7',`cancel_date`='$cancel_on' WHERE `id`='$aps_id'");
        $updtfemd= mysqli_query($con, "UPDATE `fin_apsapndtls` SET `status`='0' WHERE `aps_id`='$aps_id'");
        $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$aps_id' ORDER BY `id`  DESC");
        while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
            $secrytpe=$rmftchobj->secrytpe;
            $fdno_emd=$rmftchobj->docno;
            $fdamt_usdg=$rmftchobj->amt_usdg;
            if($secrytpe == 'FD'){
                $fdtotaluse= mysqli_query($con, "SELECT `fdusd_amt`,`remaingfd_amt`  FROM `fin_fddtls` WHERE `id`='$fdno_emd'");
                $resfdused = mysqli_fetch_object($fdtotaluse);
                $fd_used = $resfdused->fdusd_amt;
                $remainingamt = $resfdused->remaingfd_amt;
                $totalremain = $remainingamt + $fdamt_usdg;
                $totalused =  $fd_used - $fdamt_usdg;
                $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$totalused',`remaingfd_amt`='$totalremain' WHERE `id`='$fdno_emd'");
            }elseif($secrytpe == 'BG'){
                $updtfbg= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='0' WHERE `id`='$fdno_emd'");
            }elseif($secrytpe == 'DD'){
                $updtfdd= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='0' WHERE `id`='$fdno_emd'");
            }elseif($secrytpe == 'EMD'){
                $updtfdd= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='0' WHERE `id`='$fdno_emd'");
            }
        }
        if($updstgc){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`, `cancel_msg`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','7','$scancl_res','$cancel_by','$created_on','1')");
             /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id`='".$last_id."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = "APS_".$last_id;
            $bg_amnt = $row->aps_amnt;
            $approvalname = $_SESSION['ERP_SESS_FULLNAME'];
            $notificationmsg = " APS Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$row->created_by,"finance/security/allaps.php",$created_by);
         /* notification section End */
            $msg= "APS Second Stage Cancel Successfully"; 
        }else{
            $msg= "APS Second Stage Not Cancel Successfully"; 
        }
        if($_GET['types']=='APS'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=APS'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allaps.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>View Approval APS: Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.<?php echo SITE_URL; ?>/basic/js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <link href="<?php echo SITE_URL; ?>/basic/css/lightbox.css" rel="stylesheet">
        <script src="<?php echo SITE_URL; ?>/basic/js/lightbox.js"></script>
        <script>
            lightbox.option({
              'resizeDuration': 200,
              'wrapAround': true
            })
        </script>
        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;"  >
                <?php require_once('../../header.php'); // include Header Portion ?>
                <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
            <?php   
                $id=$_GET['id'];
                $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_apsdtls` WHERE `id`=".$id);
                $fetch = mysqli_fetch_object($sql_fetch);
                ?>
            <div id="page-wrapper">
                <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h3 class="page-header alert-success p-3 text-center fw-bolder">View Approval APS Details</h3>
                  </div><!-- /.col-lg-12 -->
                </div>
               <div class="row mb-2">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                     <a href = "javascript:history.back()" class="btn btn-warning float-right fw-bolder">Back</a>
                  </div>
               </div>
               <div class="row">
                    <div class="col-lg-12">
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="orgn">Organisation: </label>
                            <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                               $fetorg= mysqli_fetch_object($slctor);
                               
                               echo $fetorg->organisation;
                               
                               ?>
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="preby">Prepared By:</label>
                            <?php
                               $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                               $fetche= mysqli_fetch_object($emps);
                               
                               echo $fetche->fullname;
                               ?>
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="pdt">Prepared Date:</label>
                            <?php echo $fetch->created_on; ?>
                         </div>
                      </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="wndat">Date:</label>
                            <?php echo $fetch->apsd_dt; ?>
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="famt">Amount</label>
                            <?php echo $fetch->aps_amnt; ?>
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="dept">Department:</label>
                            <?php 
                               $deptid = $fetch->dept_aps;
                               $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                               $fetchst = mysqli_fetch_object($sqry);
                               echo $fetchst->department; ?>
                         </div>
                      </div>
                       <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="stat">State:</label>
                            <?php 
                               $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_aps'");
                                $fetcbgs = mysqli_fetch_object($fthqry);
                                echo $fetcbgs->sname;
                               ?>
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="stat">Tender Number:</label>
                            <?php 
                               $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                                  $fted= mysqli_fetch_object($tend);
                               echo $fted->tndrnum;
                               ?>
                         </div>
                      </div>
                   </div>
               </div><!-- row -->

                        <div class="row">
                         <div class="col-lg-12">
                            <div class="table-responsive">
                               <table class="table table-bordered">
                                  <thead>
                                     <tr style="color: #900c09;">
                                        <th>#</th>
                                        <th>Security Type</th>
                                        <th>No.</th>
                                        <th>Amount</th>
                                        <th>Amount Used</th>
                                     </tr>
                                  </thead>
                                  <?php
                                     $sl = 1;
                                     $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->id'");
                                     
                                     $count_apsa = mysqli_num_rows($slctapnd);
                                     
                                     if ($count_apsa > 0) {
                                         while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                             if($fetchbgap->secrytpe =='FD'){
                                                 $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno'");
                                                 $getnmdprts = mysqli_fetch_object($getdpr);
                                                 $accno = $getnmdprts->fd_no;
                                             }elseif($fetchbgap->secrytpe =='BG'){
                                                 $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno'");
                                                 $getnmdprts = mysqli_fetch_object($getdpr);
                                                 $accno = $getnmdprts->bgdoc_no;
                                             }elseif($fetchbgap->secrytpe =='DD'){
                                                 $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno'");
                                                 $getnmdprts = mysqli_fetch_object($getdpr);
                                                 $accno = $getnmdprts->dd_no;
                                             }elseif($fetchbgap->secrytpe =='EMD'){
                                                 $accno = "EMD".$fetchbgap->docno;
                                             }elseif($fetchbgap->secrytpe =='TD' || $fetchbgap->secrytpe =='TC' || $fetchbgap->secrytpe =='RTGS' || $fetchbgap->secrytpe =='Others'){
                                                 $accno = $fetchbgap->docno;
                                             }
                                             $ammount = $fetchbgap->amtfd;
                                     
                                             if($fetchbgap->secrytpe =='FD'){
                                                 $usedammount = $fetchbgap->amt_usdg;
                                             }else{
                                                 $usedammount = $ammount;
                                             }
                                             $fin_fddDetails = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id` = '$fetchbgap->aps_id'");
                                             $fetchfdDetails = mysqli_fetch_assoc($fin_fddDetails);
                                     ?>
                                  <tbody>
                                     <tr>
                                        <td><?php echo $sl; ?></td>
                                        <td><?php  echo $fetchbgap->secrytpe; ?></td>
                                        <td><?php echo $accno; ?></td>
                                        <td><?php echo $ammount;?></td>
                                        <td><?php echo $usedammount;?></td>
                                     </tr>
                                  </tbody>
                                  <?php
                                     $sl++;
                                     }
                                     }
                                     ?>
                               </table>
                            </div>
                         </div>
                        </div>
                         <div class="row">
                             <div class="col-lg-12">
                              <div class="col-lg-3" style="float: right;">
                                   <div class="form-group">
                                      <label for="tol">Total Amount</label>
                                      <input type="text" name="tol" value="<?php echo $fetch->totl_amnt; ?>" class="form-control" readonly>
                                   </div>
                                </div>
                             </div>
                         </div>
                         <div class="row">
                         <div class="col-lg-12">
                            <div class="table-responsive">
                               <table class="table table-bordered">
                                  <thead>
                                     <tr style="color: #900c09;">
                                        <th>#</th>
                                        <th>status</th>
                                        <th>Message</th>
                                        <th>enquiry By</th>
                                        <th>Create On</th>
                                     </tr>
                                  </thead>
                                  <?php
                                     $sl = 1;
                                     $slctenqmsg = mysqli_query($con, "SELECT x.*,y .`fullname` FROM `fin_aps_enquiry_msgs` x, `mstr_emp` y WHERE  x.`created_by`=y.`id` AND x.`aps_id`='$fetch->id'");
                                     $count_emsg = mysqli_num_rows($slctenqmsg);
                                     if ($count_emsg > 0) {
                                        while ($fetchemsg = mysqli_fetch_object($slctenqmsg)) {
                                     ?>
                                  <tbody>
                                     <tr>
                                        <td><?php echo $sl; ?></td>
                                        <td>
                                           <?php
                                              if($fetchemsg->check_status == 1){
                                              
                                                echo "First Stage(Approve)";
                                              
                                              }elseif($fetchemsg->check_status == 2){
                                                echo "Second Stage(Approve)";
                                                
                                              } 
                                              elseif($fetchemsg->check_status == 8){
                                               
                                               echo "First Stage(Recheck)";
                                              
                                              }
                                              elseif($fetchemsg->check_status == 9){
                                              
                                                echo "Second Stage(Recheck)";
                                              
                                              }
                                              elseif($fetchemsg->check_status == 6){
                                              
                                                echo "First Stage(Cancel)";
                                              
                                              } 
                                              elseif($fetchemsg->check_status == 7){
                                                
                                                echo "Second Stage(Cancel)";
                                              
                                              }
                                              ?>
                                        </td>
                                        <td>
                                           <?php
                                              echo $fetchemsg->message;
                                              ?>
                                        </td>
                                        <td> <?php echo $fetchemsg->fullname; ?></td>
                                        <td><?php echo $fetchemsg->created_on; ?></td>
                                     </tr>
                                  </tbody>
                                  <?php
                                     $sl++;
                                     }
                                     }
                                     else { ?>
                                  <tbody>
                                     <tr>
                                        <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                     </tr>
                                  </tbody>
                                  <?php } ?>
                               </table>
                            </div>
                         </div>
                    
                      <br><br>
                      <br><br>
                      <?php if($fetch->status == 0 && $_SESSION['ERP_SESS_ID']=='20'){  ?>               
                      <button type="button" class="btn btn-danger btn-xs" name="cancelfs" id="cancelfs<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                      <button type="button" class="btn btn-warning btn-xs" name="rechkf" id="rechkf<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button>
                      <button type="button" class="btn btn-success btn-xs" name="aprvfstg" id="aprvfstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Approve</button>
                      <?php }  elseif (($fetch->status == 1 || $fetch->status == 6 || $fetch->status == 8 ) && $_SESSION['ERP_SESS_ID'] =='43') { ?>
                      <button type="button" class="btn btn-danger btn-xs" name="stgcancel" id="stgcancel<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                      <button type="button" class="btn btn-warning btn-xs" name="stgrchk" id="stgrchk<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button> 
                      <button type="button" class="btn btn-success btn-xs" name="aprvscdstg" id="aprvscdstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Approve</button>
                      <?php } ?>
                      <script type="text/javascript">
                         jQuery(document).ready(function(){
                           jQuery('#aprvfstg<?php echo $fetch->id; ?>').on('click', function(event) {
                              jQuery('#recheckb<?php echo $fetch->id; ?>,#cancelbg<?php echo $fetch->id; ?>').hide();
                             jQuery('#aprvlaps<?php echo $fetch->id; ?>').toggle('show');
                           });
                         });
                      </script>
                      <script type="text/javascript">
                         jQuery(document).ready(function(){
                           jQuery('#rechkf<?php echo $fetch->id; ?>').on('click', function(event) {
                             jQuery('#aprvlaps<?php echo $fetch->id; ?>,#cancelbg<?php echo $fetch->id; ?>').hide();
                             jQuery('#recheckb<?php echo $fetch->id; ?>').toggle('show');
                           });
                         });
                      </script>
                      <script type="text/javascript">
                         jQuery(document).ready(function(){
                           jQuery('#cancelfs<?php echo $fetch->id; ?>').on('click', function(event) {
                               jQuery('#aprvlaps<?php echo $fetch->id; ?>,#recheckb<?php echo $fetch->id; ?>').hide();
                             jQuery('#cancelbg<?php echo $fetch->id; ?>').toggle('show');
                           });
                         });
                      </script>
                      <script type="text/javascript">
                         jQuery(document).ready(function(){
                           jQuery('#stgcancel<?php echo $fetch->id; ?>').on('click', function(event) {
                             jQuery('#srecheckb<?php echo $fetch->id; ?>,#scndstgapv<?php echo $fetch->id; ?>').hide();
                             jQuery('#scancelaps<?php echo $fetch->id; ?>').toggle('show');
                           });
                         });
                      </script>
                      <script type="text/javascript">
                         jQuery(document).ready(function(){
                           jQuery('#stgrchk<?php echo $fetch->id; ?>').on('click', function(event) {
                             jQuery('#scancelaps<?php echo $fetch->id; ?>,#scndstgapv<?php echo $fetch->id; ?>').hide();
                             jQuery('#srecheckb<?php echo $fetch->id; ?>').toggle('show');
                           });
                         });
                      </script>
                      <script type="text/javascript">
                         jQuery(document).ready(function(){
                           jQuery('#aprvscdstg<?php echo $fetch->id; ?>').on('click', function(event) {
                             jQuery('#srecheckb<?php echo $fetch->id; ?>,#scancelaps<?php echo $fetch->id; ?>').hide();
                             jQuery('#scndstgapv<?php echo $fetch->id; ?>').toggle('show');
                           });
                         });
                      </script> 
                   </div>
                <div class="row">
               
                  
                   <!-- //Body Ends Here -->    
                   <?php if($fetch->status == 0  && $_SESSION['ERP_SESS_ID']=='20'){ ?>
                   <div id="aprvlaps<?php echo $fetch->id; ?>" style="display: none;">
                      <form method="post" class="forms-sample">
                         <div class="row">
                            <div class="col-lg-2" style="float: right;">
                               <input type="submit" name="fapproval" id="fapproval" value="Submit & Approve" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
                            </div>
                            <div class="col-lg-6" style="float: right;">
                               <div class="form-group">
                                  <label for="apv_res" style="color: #de140e;">Approve Message</label>
                                  <textarea class="form-control" name="apv_res" id="apv_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Approve it"></textarea>
                               </div>
                            </div>
                         </div>
                      </form>
                   </div>
                   <div id="recheckb<?php echo $fetch->id; ?>" style="display: none;">
                      <form method="post" class="forms-sample">
                         <div class="row">
                            <div class="col-lg-2" style="float: right;">
                               <input type="submit" name="frecheck" id="frecheck" value="Submit & Recheck" class="btn btn-warning mr-2" style="margin-top: 40px; font-weight: bolder; ">
                            </div>
                            <div class="col-lg-6" style="float: right;">
                               <div class="form-group">
                                  <label for="rchk_res" style="color: #de140e;">Recheck Reason</label>
                                  <textarea class="form-control" name="rechk_r" id="rechk_r" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
                               </div>
                            </div>
                         </div>
                      </form>
                   </div>
                   <div id="cancelbg<?php echo $fetch->id; ?>" style="display: none;">
                      <form method="post" class="forms-sample">
                         <div class="row">
                            <div class="col-lg-2" style="float: right;">
                               <input type="submit" name="fcancel" id="fcancel" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                            </div>
                            <div class="col-lg-6" style="float: right;">
                               <div class="form-group">
                                  <label for="cancel_rf" style="color: #de140e;">Cancel Reason</label>
                                  <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                               </div>
                            </div>
                         </div>
                      </form>
                   </div>
                   <?php } elseif (($fetch->status == 1 || $fetch->status == 6 || $fetch->status == 8 )&& $_SESSION['ERP_SESS_ID'] =='43'){ ?>
                   <div id="scndstgapv<?php echo $fetch->id; ?>" style="display: none;">
                      <form method="post" class="forms-sample">
                         <div class="row">
                            <div class="col-lg-6" style="margin-left:285px;">
                               <div class="form-group">
                                  <label for="saprv_res">Approve Message</label>
                                  <textarea class="form-control" name="saprv_res" id="saprv_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Approve it"></textarea>          
                               </div>
                            </div>
                            <div class="col-lg-3">
                               <?php 
                                  $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `secrytpe`='FD' AND `aps_id`='$fetch->id'");
                                   $count_apsa = mysqli_num_rows($slctapnd);
                                   if ($count_apsa > 0) {
                                      while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                  ?>
                               <input type="hidden" name="emdid" id="emdid" value="<?php echo $fetchbgap->aps_id; ?>">
                               <input type="hidden" name="securitytype[]" id="securitytype" value="<?php echo $fetchbgap->secrytpe;?>">
                               <input type="hidden" name="fdid[]" id="fdid" value="<?php echo $fetchbgap->docno; ?>">
                               <input type="hidden" name="fdamt[]" id="fdamt" value="<?php echo $fetchbgap->amtfd; ?>">
                               <input type="hidden" name="fdusdamt[]" id="fdusdamt" value="<?php echo $fetchbgap->amt_usdg; ?>">
                               <input type="hidden" name="rmn_amn[]" id="rmn_amn" value="<?php echo $fetchbgap->ramt_emd ;?>">
                               <?php } } ?>
                            </div>
                            <div class="col-lg-2" style="margin-left:20px; ">
                               <input type="submit" name="sapproval" id="sapproval" value="Submit & Approve" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
                            </div>
                         </div>
                      </form>
                   </div>
                   <div id="srecheckb<?php echo $fetch->id; ?>" style="display: none;">
                      <form method="post" class="forms-sample">
                         <div class="row">
                            <div class="col-lg-2" style="float: right;">
                               <input type="submit" name="scndrechk" id="scndrechk" value="Submit & Recheck" class="btn btn-warning mr-2" style="margin-top: 40px; font-weight: bolder; ">
                            </div>
                            <div class="col-lg-6" style="float: right;">
                               <div class="form-group">
                                  <label for="srchk_res" style="color: #de140e;">Recheck Reason</label>
                                  <textarea class="form-control" name="srchk_res" id="srchk_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
                               </div>
                            </div>
                         </div>
                      </form>
                   </div>
                   <div id="scancelaps<?php echo $fetch->id; ?>" style="display: none;">
                      <form method="post" class="forms-sample">
                         <div class="row">
                            <div class="col-lg-2" style="float: right;">
                               <input type="submit" name="sncancl" id="sncancl" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                            </div>
                            <div class="col-lg-6" style="float: right;">
                               <div class="form-group">
                                  <label for="scancl_res" style="color: #de140e;">Cancel Reason</label>
                                  <textarea class="form-control" name="scancl_res" id="scancl_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                               </div>
                            </div>
                         </div>
                      </form>
                   </div>
                   <?php }?>
                   <!-- //Body Ends Here -->      
                </div>
            </section>
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
    </body>
</html>
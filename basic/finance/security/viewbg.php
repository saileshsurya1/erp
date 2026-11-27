<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include "securityfunctions.php";
  $db = new securityfunctions($con);
  include('../../workflownotif.php');
?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <Approval View BG>
   # Page Name: viewbg.php <self page name>
   # About Page: This page For Approval View BG.
           
   # Creation By: Gayatri <who created the page>
   # Creation Date: 2022-04-19 <page creation date>
      
   # Linked Page(s): pending_bg.php <pages name that link with this page>
   # Database Tables: fin_bgdtls,fin_bgapndtls,fin_bg_enquiry_msgs.
   #Link Master tables: fin_bank,mst_emp,fin_fddtls.
    <tables name that link with this page>
   -->
<?php
    $history="-1";
    // For First Stage Approval
    if(isset($_POST['fapproval'])){ 
      $bg_id = $_GET['id'];
      $approve_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $apv_res = mysqli_real_escape_string($con, $_POST['apv_res']);
      $updt= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='1' WHERE `id`='$bg_id'"); // first_stgapv status 1 For Fast Stage Approval
      if($updt){
         $instap = mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs`(`bg_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','1','$apv_res','istapproval','$approve_by','$created_on','1')");
         /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='".$last_id."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = $row->bgdoc_no;
            $bg_bnknm = $row->bg_bnknm;
            $bg_amnt = $row->bg_amnt;
            $approvalname = $_SESSION['ERP_SESS_FULLNAME'];
            $notificationmsg = $bg_bnknm." BG Number : ".$bgdoc_no."  of Rs ".$bg_amnt." is pending for 2nd stage approval ";
            sendWfnotification($con,$notificationmsg,$last_id,"BG",'','','43',"finance/security/allbg.php",$created_by);
         /* notification section End */
         $msg = "BG First Stage Approve Successfully";
      }else{
         $msg = "BG First Stage Not Approve Successfully";
    }
       if($_GET['types']=='BG'){
            echo"<script>";
            echo"document.location='../../approvals/pendingapprovals.php?tab=security&types=BG'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allbg.php?msg=".$msg."'";
            echo"</script>";
        }
   }
    // For 2nd Stage Approval
    if(isset($_POST['sapproval'])){ 
      $bg_id = $_GET['id'];
      $saprv_res = mysqli_real_escape_string($con, $_POST['saprv_res']);
      $approve_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $updt= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='2' WHERE `id`='$bg_id'"); // For scnds_aprvl status 2 For 2nd Stage Approval 
      $updt= mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='2' WHERE `bg_id`='$bg_id'"); // For scnds_aprvl status 2 For 2nd Stage Approval 
      if($updt){
        $insrtscn = mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs`(`bg_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','2','$saprv_res','2ndapproval','$approve_by','$created_on','1')");
        if($insrtscn){
            $cntads = count($_POST['documentid']);
             for($j = 0; $j < $cntads; $j++) {
                  if(isset($_POST['saprv_res']) && $_POST['securitytype'] [$j] == 'FD') {
                      $bgid = mysqli_real_escape_string($con, $_POST['bgid']);
                      $bgdetails= mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE `securityid`='$bgid'");
                      $bges = mysqli_fetch_object($bgdetails);
                      $updt= mysqli_query($con, "UPDATE `fin_fd_useddetail` SET `status`='1' WHERE `securityid`='$bgid'");
                  }
             }
             /* notification section */
                $last_id = $_GET['id'];
                $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='".$_GET['id']."'");
                $row = mysqli_fetch_object($sqlctqu);
                $bgdoc_no = $row->bgdoc_no;
                $bg_bnknm = $row->bg_bnknm;
                $bg_amnt = $row->bg_amnt;
                $notificationmsg = $bg_bnknm." BG Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been approved by ".$_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con,$notificationmsg,$last_id,"BG",'','',$row->created_by,"finance/security/allbg.php",$created_by);
             /* notification section End */
             $msg = "BG Second Stage Approve Successfully";
            }
      }else{
         $msg = "BG Second Stage Not Approve Successfully";
      }
      if($_GET['types']=='BG'){
            echo"<script>";
            echo"document.location='../../approvals/pendingapprovals.php?tab=security&types=BG'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allbg.php?msg=".$msg."'";
            echo"</script>";
        }
    }
   // For 1st Stage Recheck
    if(isset($_POST['frecheck'])){ 
      $bg_id = $_GET['id'];
      $rechk_r = mysqli_real_escape_string($con, $_POST['rechk_r']);
      $rechk_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $updt= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='8' WHERE `id`='$bg_id'");
      if($updt){
         $insrtrhk = mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs` (`bg_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','8','$rechk_r','istrecheck','$rechk_by','$created_on','1')");
         /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='".$_GET['id']."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = $row->bgdoc_no;
            $bg_bnknm = $row->bg_bnknm;
            $bg_amnt = $row->bg_amnt;
            $notificationmsg = $bg_bnknm." BG Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been recheck by ".$_SESSION['ERP_SESS_FULLNAME'];
              sendWfnotification($con,$notificationmsg,$last_id,"BG",'','',$row->created_by,"finance/security/allbg.php",$created_by);
         /* notification section End */
         $msg= "BG First Stage Recheck Successfully";
      }else{
         $msg= "BG First Stage Not Recheck Successfully";
      }
         if($_GET['types']=='BG'){
            echo"<script>";
            echo"document.location='../../approvals/pendingapprovals.php?tab=security&types=BG'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allbg.php?msg=".$msg."'";
            echo"</script>";
        }  
    }
    //For 2nd Stage Recheck
    if(isset($_POST['scndrechk'])){
      $bg_id = $_GET['id'];
      $srchk_res = mysqli_real_escape_string($con, $_POST['srchk_res']);
      $rechk_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $supdt= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='9' WHERE `id`='$bg_id'");
      if($supdt){
        $insrtrhk = mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs` (`bg_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','4','$srchk_res','secondrecheck','$rechk_by','$created_on','1')");
        /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='".$_GET['id']."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = $row->bgdoc_no;
            $bg_bnknm = $row->bg_bnknm;
            $bg_amnt = $row->bg_amnt;
            $notificationmsg = $bg_bnknm." BG Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been recheck by ".$_SESSION['ERP_SESS_FULLNAME'];
              sendWfnotification($con,$notificationmsg,$last_id,"BG",'','',$row->created_by,"finance/security/allbg.php",$created_by);
         /* notification section End */
        $msg= "Second Stage Recheck Successfully";
      }else{
        $msg= "Second Stage Not Recheck Successfully";
      }
      if($_GET['types']=='BG'){
            echo"<script>";
            echo"document.location='../../approvals/pendingapprovals.php?tab=security&types=BG'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allbg.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For Fast Stage Cancel
    if(isset($_POST['fcancel'])){ 
      $bg_id= $_GET['id'];
      $cancel_rf = mysqli_real_escape_string($con, $_POST['cancel_rf']);
      $cancel_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $updtfcb= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='6' WHERE `id`='$bg_id'");
      if($updtfcb){
        $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$bg_id' ORDER BY `id` DESC");
        while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
          $secrytpe=$rmftchobj->secrytpe;
          if($secrytpe == 'FD'){
            $fdid=$rmftchobj->document_number;
            $fdamt_usdg=$rmftchobj->amount_used;
            $slctqrmn = mysqli_query($con, "SELECT `remaingfd_amt`,`fd_amt`,`fdusd_amt` FROM `fin_fddtls` WHERE `id`='$fdid'");
            $cntfdr = mysqli_num_rows($slctqrmn);
            $rmnvl = mysqli_fetch_object($slctqrmn);
            $fdrmnamt = $rmnvl->remaingfd_amt;
            $fdusdamt = $rmnvl->fdusd_amt;
            if($cntfdr > 0){
                $sumuamt = $fdusdamt -  $fdamt_usdg;
                $strrmn = $fdrmnamt + $fdamt_usdg;
                $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$sumuamt',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");
            }
          }
        }
        $insrtfc= mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs` (`bg_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','6','$cancel_rf','istrecheck','$cancel_by','$created_on','1')");
        /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='".$_GET['id']."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = $row->bgdoc_no;
            $bg_bnknm = $row->bg_bnknm;
            $bg_amnt = $row->bg_amnt;
            $notificationmsg = $bg_bnknm." BG Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been Cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];
              sendWfnotification($con,$notificationmsg,$last_id,"BG",'','',$row->created_by,"finance/security/allbg.php",$created_by);
         /* notification section End */
          $msg= "BG First Stage Cancel Successfully" ;
      }else{
          $msg= "BG First Stage Not Cancel Successfully";  
      }
      if($_GET['types']=='BG'){
            echo"<script>";
            echo"document.location='../../approvals/pendingapprovals.php?tab=security&types=BG'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allbg.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For 2nd Stage cancel
    if(isset($_POST['sncancl'])){ 
      $bg_id= $_GET['id'];
      $scancl_res= mysqli_real_escape_string($con, $_POST['scancl_res']);
      $cancel_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $updstgc= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='7' WHERE `id`='$bg_id'"); 
      if($updstgc){
        $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$bg_id' ORDER BY `id` DESC");
         while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
          $secrytpe=$rmftchobj->secrytpe;
          if($secrytpe == 'FD'){
            $fdid=$rmftchobj->document_number;
            $fdamt_usdg=$rmftchobj->amount_used;
            $slctqrmn = mysqli_query($con, "SELECT `remaingfd_amt`,`fd_amt`,`fdusd_amt` FROM `fin_fddtls` WHERE `id`='$fdid'");
            $cntfdr = mysqli_num_rows($slctqrmn);
            $rmnvl = mysqli_fetch_object($slctqrmn);
            $fdrmnamt = $rmnvl->remaingfd_amt;
            $fdusdamt = $rmnvl->fdusd_amt;
            if($cntfdr > 0){
                $sumuamt = $fdusdamt -  $fdamt_usdg;
                $strrmn = $fdrmnamt + $fdamt_usdg;
                $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$sumuamt',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");
            }
          }
        }
         $insrtfc= mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs` (`bg_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','7','$scancl_res','secondcancel','$cancel_by','$created_on','1')");
         /* notification section */
            $last_id = $_GET['id'];
            $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='".$_GET['id']."'");
            $row = mysqli_fetch_object($sqlctqu);
            $bgdoc_no = $row->bgdoc_no;
            $bg_bnknm = $row->bg_bnknm;
            $bg_amnt = $row->bg_amnt;
            $notificationmsg = $bg_bnknm." BG Number : ".$bgdoc_no."  of Rs ".$bg_amnt." has been Cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];
              sendWfnotification($con,$notificationmsg,$last_id,"BG",'','',$row->created_by,"finance/security/allbg.php",$created_by);
         /* notification section End */
        $msg= "BG Second Stage Cancel Successfully";
      }else{
        $msg= "BG Second Stage Not Cancel Successfully";
      }
     if($_GET['types']=='BG'){
            echo"<script>";
            echo"document.location='../../approvals/pendingapprovals.php?tab=security&types=BG'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allbg.php?msg=".$msg."'";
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
      <title>View Approval BG: Suryam Group</title>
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
            
            $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `id`=".$id);
            
            $fetch = mysqli_fetch_object($sql_fetch);
            
            ?>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <div class="col-lg-12">
                     <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Approval BG Details</h3>
                  </div>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here -->    
               <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
               <span style="float:right;">
               <button onClick='javascript:history.back()' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
               </span>
               <br>
               <br><br> 
               <div class="row">
                  <div class="col-lg-12">
                     <fieldset>
                        <div class="col-lg-12">
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="orgn">Organisation: </label>
                                    <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                       $fetorg= mysqli_fetch_object($slctor);
                                       
                                       echo $fetorg->organisation;
                                       
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="preby">Prepared By:</label>
                                    <?php
                                       $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                       $fetche= mysqli_fetch_object($emps);
                                       
                                       echo $fetche->fullname;
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="pdt">Prepared Date:</label>
                                    <?php echo $fetch->created_on; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="docno">Doc No.:</label>
                                    <?php echo $fetch->bgdoc_no; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="wndat">Date:</label>
                                    <?php echo $fetch->bgd_dt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="famt">Bank Name:</label>
                                    <?php echo $fetch->bg_bnknm; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="famt">Amount</label>
                                    <?php echo $fetch->bg_amnt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="expdt">Expiry Date:</label>
                                    <?php echo $fetch->bgexpr_dt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="dept">Department:</label>
                                    <?php echo $fetch->dept_bg; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="isud">Issued To:</label>
                                    <?php echo $fetch->isuedto; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="stat">State:</label>
                                    <?php 
                                       $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_bg'");
                                       
                                        $fetcbgs = mysqli_fetch_object($fthqry);
                                       
                                        echo $fetcbgs->sname;
                                         ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="prps">Purpose:</label>
                                    <?php echo $fetch->purpose_bg; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="atch">Attachment:</label>
                                    <strong><a style="text-decoration: none;" href="dwnldbgattch.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->bg_attch; ?>"><?php echo $fetch->bg_attch; ?></a></strong>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </fieldset>
                     <div class="col-lg-12">
                        <div class="form-group">
                           <table class="table table-bordered">
                              <thead>
                                 <tr style="color: #900c09;">
                                    <th>#</th>
                                    <th>Security Type</th>
                                    <th>Document No.</th>
                                    <th>Amount</th>
                                    <th>Amount Used</th>
                                 </tr>
                              </thead>
                              <?php
                                 $sl = 1;
                                 $slctapnd = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$fetch->id'");
                                 $count_bga = mysqli_num_rows($slctapnd);
                                 if ($count_bga > 0) {
                                    while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                       if($fetchbgap->secrytpe == "FD"){
                                          $fin_fddDetails = mysqli_query($con, "SELECT fd_no,fd_amt,remaingfd_amt FROM `fin_fddtls` WHERE `id` = '$fetchbgap->document_number'");
                                          $fetchfdDetails = mysqli_fetch_object($fin_fddDetails);
                                          $docnum = $fetchfdDetails->fd_no;
                                          $amount = $fetchfdDetails->fd_amt;
                                          $remaingamt = $fetchfdDetails->remaingfd_amt;
                                       }else{
                                          $docnum = $fetchbgap->document_number;
                                          $amount = $fetchbgap->amount_used;
                                          $remaingamt = '0.00';
                                       }
                                 ?>
                              <tbody>
                                 <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td><?php  echo $fetchbgap->secrytpe; ?></td>
                                    <td><?php echo $docnum; ?></td>
                                    <td><?php echo $amount; ?></td>
                                    <td><?php echo $fetchbgap->amount_used; ?></td>
                                 </tr>
                              </tbody>
                              <?php
                                 $sl++;
                                 }
                                 }
                                 ?>
                           </table>
                        </div>
                        <div class="col-lg-3" style="float: right;">
                           <div class="form-group">
                              <label for="tol">Total Amount</label>
                              <input type="text" name="tol" value="<?php echo $fetch->totl_amnt; ?>" class="form-control" readonly>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="form-group">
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
                                 $slctenqmsg = mysqli_query($con, "SELECT x.*,y .`fullname` FROM `fin_bg_enquiry_msgs` x, `mstr_emp` y WHERE  x.`created_by`=y.`id` AND x.`bg_id`='$fetch->id'");
                                 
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
                  </div>
                  <br><br>
                  <br><br>
                  <?php if($fetch->status == 0 && $_SESSION['ERP_SESS_ID']=='20'){ 
                     ?>            
                  <button type="button" class="btn btn-danger btn-xs" name="cancelfs" id="cancelfs<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                  <button type="button" class="btn btn-warning btn-xs" name="rechkf" id="rechkf<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button>
                  <button type="button" class="btn btn-success btn-xs" name="aprvfstg" id="aprvfstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Approve</button>
                  <?php }  elseif ($fetch->status == 1 && $_SESSION['ERP_SESS_ID'] =='43') { ?>
                  <button type="button" class="btn btn-danger btn-xs" name="stgcancel" id="stgcancel<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                  <button type="button" class="btn btn-warning btn-xs" name="stgrchk" id="stgrchk<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button> 
                  <button type="button" class="btn btn-success btn-xs" name="aprvscdstg" id="aprvscdstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Approve</button>
                  <?php } ?>
                  <script type="text/javascript">
                     jQuery(document).ready(function(){
                       jQuery('#aprvfstg<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#recheckb<?php echo $fetch->id; ?>,#cancelbg<?php echo $fetch->id; ?>').hide();
                         jQuery('#aprvlbg<?php echo $fetch->id; ?>').toggle('show');
                       });
                     });
                  </script>
                  <script type="text/javascript">
                     jQuery(document).ready(function(){
                       jQuery('#rechkf<?php echo $fetch->id; ?>').on('click', function(event) {
                         jQuery('#aprvlbg<?php echo $fetch->id; ?>,#cancelbg<?php echo $fetch->id; ?>').hide();
                         jQuery('#recheckb<?php echo $fetch->id; ?>').toggle('show');
                       });
                     });
                  </script>
                  <script type="text/javascript">
                     jQuery(document).ready(function(){
                       jQuery('#cancelfs<?php echo $fetch->id; ?>').on('click', function(event) {
                           jQuery('#aprvlbg<?php echo $fetch->id; ?>,#recheckb<?php echo $fetch->id; ?>').hide();
                         jQuery('#cancelbg<?php echo $fetch->id; ?>').toggle('show');
                       });
                     });
                  </script>
                  <script type="text/javascript">
                     jQuery(document).ready(function(){
                       jQuery('#stgcancel<?php echo $fetch->id; ?>').on('click', function(event) {
                        jQuery('#srecheckb<?php echo $fetch->id; ?>,#scndstgapv<?php echo $fetch->id; ?>').hide();
                         jQuery('#scancelbg<?php echo $fetch->id; ?>').toggle('show');
                       });
                     });
                  </script>
                  <script type="text/javascript">
                     jQuery(document).ready(function(){
                       jQuery('#stgrchk<?php echo $fetch->id; ?>').on('click', function(event) {
                        jQuery('#scndstgapv<?php echo $fetch->id; ?>,#scancelbg<?php echo $fetch->id; ?>').hide();
                         jQuery('#srecheckb<?php echo $fetch->id; ?>').toggle('show');
                       });
                     });
                  </script>
                  <script type="text/javascript">
                     jQuery(document).ready(function(){
                       jQuery('#aprvscdstg<?php echo $fetch->id; ?>').on('click', function(event) {
                        jQuery('#srecheckb<?php echo $fetch->id; ?>,#scancelbg<?php echo $fetch->id; ?>').hide();
                         jQuery('#scndstgapv<?php echo $fetch->id; ?>').toggle('show');
                       });
                     });
                  </script>
               </div>
               <!-- //Body Ends Here -->    
               <?php if($fetch->status == 0 && $_SESSION['ERP_SESS_ID']=='20'){ ?>
               <div id="aprvlbg<?php echo $fetch->id; ?>" style="display: none;">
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
                              $slctapnd = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$fetch->id'");
                              $count_bga = mysqli_num_rows($slctapnd);
                                 if ($count_bga > 0) {
                                    while ($fetchbgap = mysqli_fetch_object($slctapnd)) {?>
                                       <input type="hidden" name="bgid" id="bgid" value="<?php echo $fetchbgap->bg_id; ?>">
                                       <input type="hidden" name="securitytype[]" id="securitytype" value="<?php echo $fetchbgap->secrytpe;?>">
                                       <input type="hidden" name="documentid[]" id="documentid" value="<?php echo $fetchbgap->document_number; ?>">
                                       <input type="hidden" name="fdamt[]" id="fdamt" value="<?php echo $fetchbgap->fd_amount; ?>">
                                       <input type="hidden" name="fdusdamt[]" id="fdusdamt" value="<?php echo $fetchbgap->amount_used; ?>">
                                       <input type="hidden" name="rmn_amn[]" id="rmn_amn" value="<?php echo $fetchbgap->remaining_amount ;?>">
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
               <div id="scancelbg<?php echo $fetch->id; ?>" style="display: none;">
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
               <?php } ?>
               <!-- //Body Ends Here -->      
            </div>
            <!-- /.row -->
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
   </body>
</html>
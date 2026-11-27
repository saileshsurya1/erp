<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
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
    if(isset($_POST['fapproval'])){ // For First Stage Approval
        $aps_id = $_GET['id'];
        $approve_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $apv_res = mysqli_real_escape_string($con, $_POST['apv_res']);
        $updt= mysqli_query($con, "UPDATE `fin_apsdtls` SET `fstage_approv`='1' WHERE `id`='$aps_id'"); // first_stgapv status 1 For Fast Stage Approval
        if($updt){
          $instap = mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs`(`aps_id`, `check_status`, `approve_msg`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','1','$apv_res','$approve_by','$created_on','1')");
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
?>
<?php
    if(isset($_POST['frecheck'])){ // For 1st Stage Recheck
        $aps_id = $_GET['id'];
        $rechk_r = mysqli_real_escape_string($con, $_POST['rechk_r']);
        $rechk_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updt= mysqli_query($con, "UPDATE `fin_apsdtls` SET `fstage_approv`='0',`fstage_rechk`='3' WHERE `id`='$aps_id'");
        // firstg_rechk status For 1st stage Recheck
        if($updt){
            $insrtrhk = mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`, `recheck_msg`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','3','$rechk_r','$rechk_by','$created_on','1')");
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
?>
<?php
    if(isset($_POST['fcancel'])){ // For Fast Stage Cancel
        $aps_id= $_GET['id'];
        $cancel_rf = mysqli_real_escape_string($con, $_POST['cancel_rf']);
        $cancel_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updtfcb= mysqli_query($con, "UPDATE `fin_apsdtls` SET `fstage_cncel`='5' WHERE `id`='$aps_id'"); // firstg_cancel status 4 for 1st stage Cancel
        $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$aps_id' GROUP BY fdno_aps ORDER BY `id` DESC");
        while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
            $secrytpe=$rmftchobj->secrytpe;
            $fdno_aps=$rmftchobj->fdno_aps;
            $amtfd_aps=$rmftchobj->ramtfd_aps;
            $fdamt_usdg=$rmftchobj->fdamt_usdg;
            $total=$amtfd_aps+$fdamt_usdg;
            $insqry = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `fdno_aps`, `amtfd_aps`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_aps`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','$secrytpe','$fdno_aps','$amtfd_aps','$fdamt_usdg','0','$total','$cancel_by','$created_on','0')");
            $updtfde= mysqli_query($con, "UPDATE `fin_apsdtls` SET `status_aps`='0' WHERE `id`='$fdno_aps'");
        }
        $fdtotaluse= mysqli_query($con, "SELECT sum(fdamt_usdg) as total_fd FROM `fin_apsapndtls` WHERE `fdno_aps`='$fdno_aps'");
        $resfdused = mysqli_fetch_object($fdtotaluse);
        $total_used=$resfdused->total_fd;
        $updtfde= mysqli_query($con, "UPDATE `fin_apsdtls` SET `fdusd_amt`='$total_used',`remaingfd_amt`='$total' WHERE `id`='$fdno_aps'");
        if($updtfcb){
           $insrtfc= mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`, `cancel_msg`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','5','$cancel_rf','$cancel_by','$created_on','1')");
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
?>
<?php 
    if(isset($_POST['sapproval'])){ // For 2nd Stage Approval
        $aps_id = $_GET['id'];
        $saprv_res = mysqli_real_escape_string($con, $_POST['saprv_res']);
        $approve_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updt= mysqli_query($con, "UPDATE `fin_apsdtls` SET `scnds_aprvl`='2' WHERE `id`='$aps_id'"); // For scnds_aprvl status 2 For 2nd Stage Approval 
        $updt= mysqli_query($con, "UPDATE `fin_apsapndtls` SET `status`='4' WHERE `aps_id`='$aps_id'"); // For scnds_aprvl status 2 For 2nd Stage Approval 
        if($updt){
            $insrtscn = mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`, `approve_msg`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','2','$saprv_res','$approve_by','$created_on','1')");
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
?> 
<?php
    if(isset($_POST['scndrechk'])){ //For 2nd Stage Recheck
        echo 4354;exit;
        $aps_id = $_GET['id'];
        $srchk_res = mysqli_real_escape_string($con, $_POST['srchk_res']);
        $rechk_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $supdt= mysqli_query($con, "UPDATE `fin_apsdtls` SET `fstage_approv`='0', `scnds_rechk`='4' WHERE `id`='$aps_id'"); //  For scnd_stgrechk status 6 For 2nd Stage Recheck
        if($supdt){
            $insrtrhk = mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`, `recheck_msg`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','4','$srchk_res','$rechk_by','$created_on','1')");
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
?>  
<?php
    if(isset($_POST['sncancl'])){ // For 2nd Stage cancel
        $aps_id= $_GET['id'];
        $scancl_res= mysqli_real_escape_string($con, $_POST['scancl_res']);
        $cancel_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updstgc= mysqli_query($con, "UPDATE `fin_apsdtls` SET `fstage_approv`='0',`scnds_cancel`='6' WHERE `id`='$aps_id'"); 
        //start pradhan
        $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$aps_id' ORDER BY `id`  DESC");
        while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
            $secrytpe=$rmftchobj->secrytpe;
            $fdno_aps=$rmftchobj->fdno_aps;
            $amtfd_aps=$rmftchobj->ramtfd_aps;
            $fdamt_usdg=$rmftchobj->fdamt_usdg;
            $total=$amtfd_aps+$fdamt_usdg;
            $insqry = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `fdno_aps`, `amtfd_aps`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_aps`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','$secrytpe','$fdno_aps','$amtfd_aps','$fdamt_usdg','0','$total','$cancel_by','$created_on','0')"); 
            $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `status_aps`='0' WHERE `id`='$fdno_aps'");
        }
        $fdtotaluse= mysqli_query($con, "SELECT sum(fdamt_usdg) as total_fd FROM `fin_apsapndtls` WHERE `fdno_aps`='$fdno_aps'");
        $resfdused = mysqli_fetch_object($fdtotaluse);
        $total_used=$resfdused->total_fd;
        $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$total_used',`remaingfd_amt`='$total' WHERE `id`='$fdno_aps'");
        //end pradhan
        if($updstgc){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_aps_enquiry_msgs` (`aps_id`, `check_status`, `cancel_msg`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','6','$scancl_res','$cancel_by','$created_on','1')");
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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <link href="../css/lightbox.css" rel="stylesheet">
        <script src="../js/lightbox.js"></script>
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
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
            <?php   
                $id=$_GET['id'];
                $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_apsdtls` WHERE `id`=".$id);
                $fetch = mysqli_fetch_object($sql_fetch);
                ?>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Approval APS Details</h3>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                    <span style="float:right;">
                    <a href = "javascript:history.back()" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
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
                                                <label for="wndat">Date:</label>
                                                <?php echo $fetch->apsd_dt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Amount</label>
                                                <?php echo $fetch->aps_amnt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="dept">Department:</label>
                                                <?php 
                                                $deptid = $fetch->dept_aps;
                                                $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                                $fetchst = mysqli_fetch_object($sqry);
                                                echo $fetchst->department; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="stat">State:</label>
                                                <?php 
                                                    $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_aps'");
                                                     $fetcbgs = mysqli_fetch_object($fthqry);
                                                     echo $fetcbgs->sname;
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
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
                                </div>
                            </fieldset>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr style="color: #900c09;">
                                                <th>#</th>
                                                <th>Security Type</th>
                                                <th>No.</th>
                                                <th>Amount</th>
                                                <th>Amount Used</th>
                                                <th>Remaining Amount</th>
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
                                                    if($fetchbgap->secrytpe =='FD'){
                                                        $amount_remain = $fetchbgap->ramt_emd;
                                                    }else{
                                                        $amount_remain = 0.00;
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
                                                <td><?php echo $amount_remain;?></td>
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
                                                        elseif($fetchemsg->check_status == 3){
                                                         
                                                         echo "First Stage(Recheck)";
                                                        
                                                        }
                                                        elseif($fetchemsg->check_status == 4){
                                                        
                                                          echo "Second Stage(Recheck)";
                                                        
                                                        }
                                                        elseif($fetchemsg->check_status == 5){
                                                        
                                                          echo "First Stage(Cancel)";
                                                        
                                                        } 
                                                        elseif($fetchemsg->check_status == 6){
                                                          
                                                          echo "Second Stage(Cancel)";
                                                        
                                                        }
                                                        ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        if($fetchemsg->check_status == 1 || $fetchemsg->check_status == 2){
                                                        
                                                        echo $fetchemsg->approve_msg;
                                                        
                                                        }
                                                        elseif($fetchemsg->check_status == 3 || $fetchemsg->check_status == 4){
                                                        
                                                        echo $fetchemsg->recheck_msg;
                                                        
                                                        }elseif($fetchemsg->check_status == 5 || $fetchemsg->check_status == 6){
                                                        
                                                          echo $fetchemsg->cancel_msg;
                                                        
                                                        }
                                                        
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
                        <?php if($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0 && $_SESSION['ERP_SESS_ID']=='43'){ 
                            ?>            
                        <button type="button" class="btn btn-danger btn-xs" name="cancelfs" id="cancelfs<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                        <button type="button" class="btn btn-warning btn-xs" name="rechkf" id="rechkf<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button>
                        <button type="button" class="btn btn-success btn-xs" name="aprvfstg" id="aprvfstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Approve</button>
                        <?php }  elseif ($fetch->fstage_approv == 1 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0 && $_SESSION['ERP_SESS_ID'] =='8') { ?>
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
                                jQuery('#scancelaps<?php echo $fetch->id; ?>').toggle('show');
                              });
                            });
                        </script>
                        <script type="text/javascript">
                            jQuery(document).ready(function(){
                              jQuery('#stgrchk<?php echo $fetch->id; ?>').on('click', function(event) {
                                jQuery('#srecheckb<?php //echo $fetch->id; ?>').toggle('show');
                              });
                            });
                        </script>
                        <script type="text/javascript">
                            jQuery(document).ready(function(){
                              jQuery('#aprvscdstg<?php echo $fetch->id; ?>').on('click', function(event) {
                                jQuery('#scndstgapv<?php echo $fetch->id; ?>').toggle('show');
                              });
                            });
                        </script> 
                    </div>
                    <!-- //Body Ends Here -->    
                    <?php if($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0 && $_SESSION['ERP_SESS_ID']=='43'){ ?>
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
                    <?php } elseif ($fetch->fstage_approv == 1 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0 && $_SESSION['ERP_SESS_ID'] =='8'){ ?>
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
                                    <input type="hidden" name="emdno" id="emdno" value="<?php echo $fetch->bgdoc_no; ?>">
                                    <input type="hidden" name="hdfdno[]" id="hdfdno" value="<?php echo $fetchbgap->fdno_aps; ?>">
                                    <input type="hidden" name="fdamt[]" id="fdamt" value="<?php echo $fetchbgap->amtfd_aps; ?>">
                                    <input type="hidden" name="fdusdamt[]" id="fdusdamt" value="<?php echo $fetchbgap->fdamt_usdg; ?>">
                                    <input type="hidden" name="actuavlamt[]" id="actuavlamt" value="<?php echo $fetchbgap->avl_remnfd_amt; ?>">
                                    <input type="hidden" name="rmn_amn[]" id="rmn_amn" value="<?php echo $fetchbgap->ramtfd_aps ;?>">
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
                <!-- /.row -->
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
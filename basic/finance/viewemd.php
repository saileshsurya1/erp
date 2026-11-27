<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<!-- 

    ::Page Nomenclature::

    

    # Module Name: Finance Module <Approval View EMD>

    # Page Name: viewbg.php <self page name>

    # About Page: This page For Approval View EMD.

            

    # Creation By: Gayatri <who created the page>

    # Creation Date: 2021-11-30 <page creation date>

       

    # Linked Page(s): allemd.php <pages name that link with this page>

    # Database Tables: fin_emddtls,fin_emdapndtls,fin_emd_enquiry_msgs.

    #Link Master tables: fin_bank,mst_emp,fin_fddtls.

     <tables name that link with this page>

    -->

<?php
    $history="-1";
    // For First Stage Approval
    if(isset($_POST['fapproval'])){ 
        $emd_id = $_GET['id'];
        $approve_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $apv_res = mysqli_real_escape_string($con, $_POST['apv_res']);
        $approve_on= date('Y-m-d');
        $updt= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='1',`approve_date` = '$approve_on' WHERE `id`='$emd_id'"); // first_stgapv status 1 For Fast Stage Approval
        if($updt){
          $instap = mysqli_query($con, "INSERT INTO `fin_emd_enquiry_msgs`(`emd_id`, `check_status`, `approve_msg`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','1','$apv_res','$approve_by','$created_on','1')");
           $msg = "EMD First Stage Approve Successfully"; 
        }else{
           $msg = "EMD First Stage Not Approve Successfully";
        }
        if($_GET['types']=='EMD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=EMD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allemd.php?msg=".$msg."'";
            echo"</script>";
        }
    }    
    // For 1st Stage Recheck
    if(isset($_POST['frecheck'])){ 
        $emd_id = $_GET['id'];
        $rechk_r = mysqli_real_escape_string($con, $_POST['rechk_r']);
        $rechk_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updt= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='8' WHERE `id`='$emd_id'");
        // firstg_rechk status For 1st stage Recheck
        if($updt){
            $insrtrhk = mysqli_query($con, "INSERT INTO `fin_emd_enquiry_msgs` (`emd_id`, `check_status`, `recheck_msg`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','3','$rechk_r','$rechk_by','$created_on','1')");
            $msg= "EMD First Stage Recheck Successfully";
        }else{
            $msg= "EMD First Stage Not Recheck Successfully";
        }
        if($_GET['types']=='EMD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=EMD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allemd.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For Fast Stage Cancel
    if(isset($_POST['fcancel'])){ 
        $emd_id= $_GET['id'];
        $cancel_rf = mysqli_real_escape_string($con, $_POST['cancel_rf']);
        $cancel_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updtfcb= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='6' WHERE `id`='$emd_id'"); // firstg_cancel status 4 for 1st stage Cancel
        $updtfemd= mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='0' WHERE `emd_id`='$emd_id'");
        $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id' ORDER BY `id`  DESC");
        while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
            $secrytpe=$rmftchobj->secrytpe;
            $fdno_emd=$rmftchobj->docno_emd;
            $amtfd_emd=$rmftchobj->ramtfd_emd;
            $fdamt_usdg=$rmftchobj->fdamt_usdg;
            $total=$amtfd_emd+$fdamt_usdg;
            if($secrytpe == 'FD'){
                $fdtotaluse= mysqli_query($con, "SELECT sum(fdamt_usdg) as total_fd FROM `fin_emdapndtls` WHERE `fdno_emd`='$fdno_emd'");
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
           $insrtfc= mysqli_query($con, "INSERT INTO `fin_emd_enquiry_msgs` (`emd_id`, `check_status`, `cancel_msg`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','5','$cancel_rf','$cancel_by','$created_on','1')");
            $msg= "EMD First Stage Cancel Successfully";
        }else{
          $msg= "EMD First Stage Not Cancel Successfully";
        }
        if($_GET['types']=='EMD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=EMD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allemd.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For 2nd Stage Approval
    if(isset($_POST['sapproval'])){ 

        $emd_id = $_GET['id'];

        $saprv_res = mysqli_real_escape_string($con, $_POST['saprv_res']);

        $approve_by= $_SESSION['ERP_SESS_ID'];

        $created_on= date('Y-m-d H:i:s');

        $approve_on= date('Y-m-d');

        $updt= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='2',`approve_date` = '$approve_on' WHERE `id`='$emd_id'"); // For scnds_aprvl status 2 For 2nd Stage Approval 

        $updt= mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='1' WHERE `emd_id`='$emd_id'"); //approved

        if($updt){

            $insrtscn = mysqli_query($con, "INSERT INTO `fin_emd_enquiry_msgs` (`emd_id`, `check_status`, `approve_msg`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','2','$saprv_res','$approve_by','$created_on','1')");

            $cntads = count($_POST['fdid']);

                for($j = 0; $j < $cntads; $j++) {

                    if(isset($_POST['saprv_res'])) {

                        $emdid = mysqli_real_escape_string($con, $_POST['emdid']);

                        $fdid= mysqli_real_escape_string($con, $_POST['fdid'] [$j]);

                        $fdamt = mysqli_real_escape_string($con, $_POST['fdamt'] [$j]);

                        $fdusdamt = mysqli_real_escape_string($con, $_POST['fdusdamt'] [$j]);

                        $rmn_amn = mysqli_real_escape_string($con, $_POST['rmn_amn'] [$j]);

                        $emdno = 'EMD'.$emdid;

                        $security= mysqli_real_escape_string($con, $_POST['securitytype'] [$j]);

                        $emddetails= mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emdid'");

                        $emdes = mysqli_fetch_object($emddetails);

                        $state = $emdes->state_emd;

                        $dept = $emdes->dept_emd;

                        $orgnstion = $emdes->orgnstion;

                        if($security == 'BG'){

                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`fd_id`,`type`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ('$fdid','$security','EMD','$emdno','$fdusdamt','$orgnstion','$state','$dept','$fdamt','$fdusdamt','$rmn_amn','$created_on','1')");

                        }elseif($security == 'FD'){

                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ('$fdid','$security','EMD','$emdno','$fdusdamt','$orgnstion','$state','$dept','$fdamt','$fdusdamt','$rmn_amn','$created_on','1')");

                        }elseif($security == 'DD'){

                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`fd_id`,`type`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ('$fdid','$security','EMD','$emdno','$fdusdamt','$orgnstion','$state','$dept','$fdamt','$fdusdamt','$rmn_amn','$created_on','1')");

                        }

                    }

                }

                $msg = "EMD Second Stage Approve Successfully"; 

            }

        else{

            $msg = "EMD Second Stage Not Approve Successfully";  

        }

        if($_GET['types']=='EMD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=EMD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allemd.php?msg=".$msg."'";
            echo"</script>";
        }

    }
    //For 2nd Stage Recheck
    if(isset($_POST['scndrechk'])){ 

        $emd_id = $_GET['id'];

        $srchk_res = mysqli_real_escape_string($con, $_POST['srchk_res']);

        $rechk_by= $_SESSION['ERP_SESS_ID'];

        $created_on= date('Y-m-d H:i:s');

        $recheck_on= date('Y-m-d');

        $supdt= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='9',`recheck_dt`='$recheck_on' WHERE `id`='$emd_id'"); //  For scnd_stgrechk status 6 For 2nd Stage Recheck

        if($supdt){

            $insrtrhk = mysqli_query($con, "INSERT INTO `fin_emd_enquiry_msgs` (`emd_id`, `check_status`, `recheck_msg`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','4','$srchk_res','$rechk_by','$created_on','1')");

            $msg= "Second Stage Recheck Successfully";

        }else{

            $msg= "Second Stage Not Recheck Successfully";

        }

        if($_GET['types']=='EMD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=EMD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allemd.php?msg=".$msg."'";
            echo"</script>";
        }

    }
    // For 2nd Stage cancel
    if(isset($_POST['sncancl'])){ 
        $emd_id= $_GET['id'];
        $scancl_res= mysqli_real_escape_string($con, $_POST['scancl_res']);
        $cancel_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $cancel_on= date('Y-m-d');
        $updstgc= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='7',`cancel_date`='$cancel_on' WHERE `id`='$emd_id'");
        $updtfemd= mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='0' WHERE `emd_id`='$emd_id'");
        $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id' ORDER BY `id`  DESC");
        while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
            $secrytpe=$rmftchobj->secrytpe;
            $fdno_emd=$rmftchobj->docno_emd;
            $fdamt_usdg=$rmftchobj->fdamt_usdg;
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
            }
        }
        if($updstgc){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_emd_enquiry_msgs` (`emd_id`, `check_status`, `cancel_msg`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','6','$scancl_res','$cancel_by','$created_on','1')");
            $msg= "EMD Second Stage Cancel Successfully"; 
        }else{
            $msg= "EMD Second Stage Not Cancel Successfully"; 
        }
        if($_GET['types']=='EMD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=EMD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='allemd.php?msg=".$msg."'";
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

        <title>View Approval EMD: Suryam Group</title>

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

                

                $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_emddtls` WHERE `id`=".$id);

                

                $fetch = mysqli_fetch_object($sql_fetch);

                

                ?>

            <div id="page-wrapper">

                <div class="row">

                    <div class="col-lg-12">

                        <div class="col-lg-12">

                            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Approval EMD Details</h3>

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

                                                <?php echo $fetch->emdd_dt; ?>

                                            </div>

                                        </div>

                                        <div class="col-lg-4">

                                            <div class="form-group">

                                                <label for="famt">Amount</label>

                                                <?php echo $fetch->emd_amnt; ?>

                                            </div>

                                        </div>

                                        <div class="col-lg-4">

                                            <div class="form-group">

                                                <label for="dept">Department:</label>

                                                <?php 

                                                $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_emd'");

                                                $getnmdprts = mysqli_fetch_object($getdpr);

                                                echo $getnmdprts->department;?>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-lg-12">

                                        <div class="col-lg-4">

                                            <div class="form-group">

                                                <label for="stat">State:</label>

                                                <?php 

                                                    $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_emd'");

                                                    

                                                     $fetcbgs = mysqli_fetch_object($fthqry);

                                                    

                                                     echo $fetcbgs->sname;

                                                      ?>

                                            </div>

                                        </div>

                                        <div class="col-lg-4">

                                            <div class="form-group">

                                                <label for="stat">Tender:</label>

                                                <?php 

                                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->emd_tender_no'");

                                                    $tendorg= mysqli_fetch_object($tend);

                                                    if(!empty($tendorg->tndrnum)){echo $tendorg->tndrnum;}else{ echo "Not Available";} ?> 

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

                                            $slctapnd = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$fetch->id'");

                                            

                                            $count_emda = mysqli_num_rows($slctapnd);

                                            

                                            if ($count_emda > 0) {

                                                while ($fetchbgap = mysqli_fetch_object($slctapnd)) {

                                                    if($fetchbgap->secrytpe =='FD'){

                                                        $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");

                                                        $getnmdprts = mysqli_fetch_object($getdpr);

                                                        $accno = $getnmdprts->fd_no;

                                                    }elseif($fetchbgap->secrytpe =='BG'){

                                                        $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");

                                                        $getnmdprts = mysqli_fetch_object($getdpr);

                                                        $accno = $getnmdprts->bgdoc_no;

                                                    }elseif($fetchbgap->secrytpe =='DD'){

                                                        $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");

                                                        $getnmdprts = mysqli_fetch_object($getdpr);

                                                        $accno = $getnmdprts->dd_no;

                                                    }elseif($fetchbgap->secrytpe =='TD' || $fetchbgap->secrytpe =='TC' || $fetchbgap->secrytpe =='RTGS' || $fetchbgap->secrytpe =='Others'){

                                                        $accno = $fetchbgap->docno_emd;

                                                    }

                                                    $ammount = $fetchbgap->amtfd_emd;



                                                    if($fetchbgap->secrytpe =='FD'){

                                                        $usedammount = $fetchbgap->fdamt_usdg;

                                                    }else{

                                                        $usedammount = $ammount;

                                                    }

                                                    if($fetchbgap->secrytpe =='FD'){

                                                        $amount_remain = $fetchbgap->ramtfd_emd;

                                                    }else{

                                                        $amount_remain = 0.00;

                                                    }

                                            

                                                    $fin_fddDetails = mysqli_query($con, "SELECT fd_no,fd_amt FROM `fin_fddtls` WHERE `id` = '$fetchbgap->docno_emd'");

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

                                            $slctenqmsg = mysqli_query($con, "SELECT x.*,y .`fullname` FROM `fin_emd_enquiry_msgs` x, `mstr_emp` y WHERE  x.`created_by`=y.`id` AND x.`emd_id`='$fetch->id'");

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

                        <?php if($fetch->status == 0 && $_SESSION['ERP_SESS_ID']=='43'){ 

                            ?>            

                        <button type="button" class="btn btn-danger btn-xs" name="cancelfs" id="cancelfs<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>

                        <button type="button" class="btn btn-warning btn-xs" name="rechkf" id="rechkf<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button>

                        <button type="button" class="btn btn-success btn-xs" name="aprvfstg" id="aprvfstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Approve</button>

                        <?php }  elseif (($fetch->status == 1 || $fetch->status == 6 || $fetch->status == 8 ) && $_SESSION['ERP_SESS_ID'] =='8') { ?>

                        <button type="button" class="btn btn-danger btn-xs" name="stgcancel" id="stgcancel<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>

                        <button type="button" class="btn btn-warning btn-xs" name="stgrchk" id="stgrchk<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button> 

                        <button type="button" class="btn btn-success btn-xs" name="aprvscdstg" id="aprvscdstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Approve</button>
                        <?php } ?>

                        <script type="text/javascript">

                            jQuery(document).ready(function(){

                              jQuery('#aprvfstg<?php echo $fetch->id; ?>').on('click', function(event) {

                                 jQuery('#recheckb<?php echo $fetch->id; ?>,#cancelbg<?php echo $fetch->id; ?>').hide();

                                jQuery('#aprvlemd<?php echo $fetch->id; ?>').toggle('show');

                              });

                            });

                        </script>

                        <script type="text/javascript">

                            jQuery(document).ready(function(){

                              jQuery('#rechkf<?php echo $fetch->id; ?>').on('click', function(event) {

                                jQuery('#aprvlemd<?php echo $fetch->id; ?>,#cancelbg<?php echo $fetch->id; ?>').hide();

                                jQuery('#recheckb<?php echo $fetch->id; ?>').toggle('show');

                              });

                            });

                        </script>

                        <script type="text/javascript">

                            jQuery(document).ready(function(){

                              jQuery('#cancelfs<?php echo $fetch->id; ?>').on('click', function(event) {

                                  jQuery('#aprvlemd<?php echo $fetch->id; ?>,#recheckb<?php echo $fetch->id; ?>').hide();

                                jQuery('#cancelbg<?php echo $fetch->id; ?>').toggle('show');

                              });

                            });

                        </script>

                        <script type="text/javascript">

                            jQuery(document).ready(function(){

                              jQuery('#stgcancel<?php echo $fetch->id; ?>').on('click', function(event) {

                                  jQuery('#srecheckb<?php echo $fetch->id; ?>,#scndstgapv<?php echo $fetch->id; ?>').hide();

                                jQuery('#scancelemd<?php echo $fetch->id; ?>').toggle('show');

                              });

                            });

                        </script>

                        <script type="text/javascript">

                            jQuery(document).ready(function(){

                              jQuery('#stgrchk<?php echo $fetch->id; ?>').on('click', function(event) {

                                  jQuery('#scancelemd<?php echo $fetch->id; ?>,#scndstgapv<?php echo $fetch->id; ?>').hide();

                                jQuery('#srecheckb<?php echo $fetch->id; ?>').toggle('show');

                              });

                            });

                        </script>

                        <script type="text/javascript">

                            jQuery(document).ready(function(){

                              jQuery('#aprvscdstg<?php echo $fetch->id; ?>').on('click', function(event) {

                                  jQuery('#scancelemd<?php echo $fetch->id; ?>,#srecheckb<?php echo $fetch->id; ?>').hide();

                                jQuery('#scndstgapv<?php echo $fetch->id; ?>').toggle('show');

                              });

                            });

                        </script>

                    </div>

                    <!-- //Body Ends Here -->    

                    <?php if($fetch->status == 0  && $_SESSION['ERP_SESS_ID']=='43'){ ?>

                    <div id="aprvlemd<?php echo $fetch->id; ?>" style="display: none;">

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

                    <?php } elseif (($fetch->status == 1 || $fetch->status == 6 || $fetch->status == 8 )&& $_SESSION['ERP_SESS_ID'] =='8'){ ?>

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

                                        $slctapnd = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$fetch->id'");

                                        $count_emda = mysqli_num_rows($slctapnd);

                                        if ($count_emda > 0) {

                                            while ($fetchbgap = mysqli_fetch_object($slctapnd)) {



                                        ?>

                                    <input type="hidden" name="emdid" id="emdid" value="<?php echo $fetchbgap->emd_id; ?>">

                                    <input type="hidden" name="securitytype[]" id="securitytype" value="<?php echo $fetchbgap->secrytpe;?>">

                                    <input type="hidden" name="fdid[]" id="fdid" value="<?php echo $fetchbgap->docno_emd; ?>">

                                    <input type="hidden" name="fdamt[]" id="fdamt" value="<?php echo $fetchbgap->amtfd_emd; ?>">

                                    <input type="hidden" name="fdusdamt[]" id="fdusdamt" value="<?php echo $fetchbgap->fdamt_usdg; ?>">

                                    <input type="hidden" name="rmn_amn[]" id="rmn_amn" value="<?php echo $fetchbgap->ramtfd_emd ;?>">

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

                    <div id="scancelemd<?php echo $fetch->id; ?>" style="display: none;">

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

                    <?php }elseif ($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 5 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0 && $_SESSION['ERP_SESS_ID'] =='8'){ ?>

                        <div id="scancelemd<?php echo $fetch->id; ?>" style="display: none;">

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
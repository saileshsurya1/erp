<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>
<?php
  $viewid = $_GET['id'];
  $getaval= mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$viewid'");
  $afetch = mysqli_fetch_object($getaval);
  $approve_by= $_SESSION['ERP_SESS_ID'];

  $referrer=basename($_SERVER['HTTP_REFERER']);
  if(isset($_GET['fstgapv'])){ // For First Stage Approval
    $referrer=base64_decode($_GET['referrer']); 
    $dd_id = $_GET['id'];
    $updt= mysqli_query($con, "UPDATE `fin_loan_sanction` SET `firstg_apv`='1' WHERE `id`='$dd_id'");
    // firstg_apv status 1 For Fast Stage Approval
    if($updt){
      $notmsg = "Limit Sanction ". $afetch->sanc_id. " of Rs.". $afetch->sanc_amt ." is pending for second stage approval";
      sendWfnotification($con,$notmsg,$viewid,"Limit Sanction",$afetch->sanc_id,$afetch->sanc_amt,"584","finance/loansanction.php",$approve_by); 
      $msg = "Loan Limit First Stage Approve Successfully";
    }
    else{
      $msg = "Loan Limit First Stage Not Approve Successfully";
    }
    if($referrer=="pendingapprovals.php"){
      echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
      exit();
    }else{
      header("Location:loansanction.php");
    }
    
  }
?>
<?php
if(isset($_POST['recheck'])){ // For 1st Stage Recheck
$ddid = $_GET['id'];
$frchk_res = mysqli_real_escape_string($con, $_POST['frchk_res']);
$updt= mysqli_query($con, "UPDATE `fin_loan_sanction` SET `firstg_apv`='0',`firstg_rechk`='3',`frechck_resn`='$frchk_res',`scndstg_apv`='0' WHERE `id`='$ddid'");
// firstg_rechk status 3 For 1st stage Recheck
if($updt){

    $status_type = "Rechecked";
    $notmsg = "Limit Sanction ". $afetch->sanc_id. " of Rs.". $afetch->sanc_amt ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$dd_id,"Limit Sanction",$afetch->sanc_id,$afetch->sanc_amt,$afetch->created_by,"finance/loansanction.php",$approve_by); 

$msg= "Loan Limit First Stage Recheck Successfully";
}
else{
$msg= "Loan Limit First Stage Not Recheck Successfully";
}

}
?>
<?php
if(isset($_POST['fcancel'])){ // For Fast Stage Cancel
$dd_id= $_GET['id'];
$cncl_res = mysqli_real_escape_string($con, $_POST['cncl_res']);
$cancel_by= $_SESSION['ERP_SESS_ID'];
$created_on= date('Y-m-d H:i:s');
$updtfcr= mysqli_query($con, "UPDATE `fin_loan_sanction` SET `firstg_cancl`='5',`fcancel_resn`='$cncl_res' WHERE `id`='$dd_id'"); // firstg_cancl status 5 for 1st stage Cancel
if($updtfcr){

    $status_type = "Cancelled";
    $notmsg = "Limit Sanction ". $afetch->sanc_id. " of Rs.". $afetch->sanc_amt ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$dd_id,"Limit Sanction",$afetch->sanc_id,$afetch->sanc_amt,$afetch->created_by,"finance/loansanction.php",$approve_by); 

$msg= "Loan Limit First Stage Cancel Successfully";
}
else{
$msg= "Loan Limit First Stage Not Cancel Successfully";
}
echo"<script>";
echo"window.history.go(-2)";
echo"</script>";
}
?>
<?php 
if(isset($_GET['sstgapr'])){ // For 2nd Stage Approval
    $referrer=base64_decode($_GET['referrer']); 
  $loan_id = $_GET['id'];
  $approve_by= $_SESSION['ERP_SESS_ID'];
  $created_on= date('Y-m-d H:i:s');
  $updt= mysqli_query($con, "UPDATE `fin_loan_sanction` SET `scndstg_apv`='2',`finaldd_status`='1' WHERE `id`='$loan_id'"); // For scnd_stgapv status 2 For 2nd Stage Approval 
  if($updt){

      $status_type = "Approved";
      $notmsg = "Limit Sanction ". $afetch->sanc_id. " of Rs.". $afetch->sanc_amt ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
      sendWfnotification($con,$notmsg,$loan_id,"Limit Sanction",$afetch->sanc_id,$afetch->sanc_amt,$afetch->created_by,"finance/loansanction.php",$approve_by); 
      
    $msg = "Loan Limit Second Stage Approve Successfully";
  }
  else{
    $msg = "Loan Limit Second Stage Not Approve Successfully";
  }
  if($referrer=="pendingapprovals.php"){
      echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
      exit();
    }else{
      header("Location:loansanction.php");
    }
}
?> 
<?php
if(isset($_POST['srecheck'])){ //For 2nd Stage Recheck
  $loan_id = $_GET['id'];
  $srchk_res = mysqli_real_escape_string($con, $_POST['srchk_res']);
  $supdt= mysqli_query($con, "UPDATE `fin_loan_sanction` SET `firstg_apv`='0', `scndstg_rechk`='4', `srechck_resn`='$srchk_res' WHERE `id`='$loan_id'"); //  For scndstg_rechk status 4 For 2nd Stage Recheck 
  if($supdt){

    $status_type = "Rechecked";
    $notmsg = "Limit Sanction ". $afetch->sanc_id. " of Rs.". $afetch->sanc_amt ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$loan_id,"Limit Sanction",$afetch->sanc_id,$afetch->sanc_amt,$afetch->created_by,"finance/loansanction.php",$approve_by); 

    $msg= "Loan Limit Second Stage Recheck Successfully";
  }
  else{
    $msg= "Loan Limit Second Stage Not Recheck Successfully"; 
  }
  echo"<script>";
  echo"window.history.go(-2)";
  echo"</script>";
}
?>  
<?php
if(isset($_POST['scancl'])){ // For 2nd Stage cancel
  $loan_id= $_GET['id'];
  $scancl_res= mysqli_real_escape_string($con, $_POST['scancl_res']);
  $updstgc= mysqli_query($con, "UPDATE `fin_loan_sanction` SET `scndstg_cancl`='6',`scancel_resn`='$scancl_res' WHERE `id`='$loan_id'"); // scndstg_cancl status 6 For 2nd Stage Cancel
  if($updstgc){
    $status_type = "Cancelled";
    $notmsg = "Limit Sanction ". $afetch->sanc_id. " of Rs.". $afetch->sanc_amt ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$loan_id,"Limit Sanction",$afetch->sanc_id,$afetch->sanc_amt,$afetch->created_by,"finance/loansanction.php",$approve_by); 
    $msg= "Loan Limit Second Stage Cancel Successfully";
  }
  else{
    $msg= "Loan Limit Second Stage Not Cancel Successfully";
  }
  echo"<script>";
  echo"window.history.go(-2)";
  echo"</script>";
}
?>
<?php
  $viewid = $_GET['id'];
  $getval= mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$viewid'");
  $fetch = mysqli_fetch_object($getval);
  $getlimitval= mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$fetch->id'");
  $fetchlimit = mysqli_fetch_object($getlimitval);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add A Loan : Suryam Group</title>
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
    <!-- <script src="../js/bootstrap.min.js"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <link href="../css/custom-menu.css" rel="stylesheet" type="text/css">
    <!-- DATETIMEPICKER CDNs -->
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <link href="../css/lightbox.css" rel="stylesheet">
    <script src="../js/lightbox.js"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
      startclock ();
      })
    </script>
    <script>
      lightbox.option({
      'resizeDuration': 200,
      'wrapAround': true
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
      <div id="page-wrapper">
        <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
               <h4 class="page-header alert-success p-3 mb-2">
                 <?php if(isset($_GET['id'])) { echo "Update Loan Details :"; } else { echo "Add A Loan Details" ;} ?>
               </h4>
            </div>
         </div>
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
               <div class="text-right">
                  <button onClick='javascript:history.go(-1)' class="btn btn-warning fw-bolder">Back to List</button>
               </div>
            </div>
         </div>
        <div class="row">
          <!-- Body Starts Here -->
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <form name="adloan" id="addloan" method="post" class="forms-sample" enctype="multipart/form-data">
                <?php 
                $viewid = $_GET['id'];
                $getval= mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$viewid'");
                $fetch = mysqli_fetch_object($getval);
                ?>
                <!-- START OF BANK DETAILS -->
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder text-danger">Bank/NBFC/Others Details:</h5>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="form-row">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="orgname">Organisation Name</label>
                        <select class="form-control" name="orgname" id="orgname" disabled>
                          <?php
                          echo "SELECT * FROM `prj_organisation` WHERE `id`='$fetch->org_id'";
                          if (isset($_GET['id'])) {
                          $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$fetch->org_id'");
                          $fchorg = mysqli_fetch_object($gtorg);
                          echo "<option value='".$fchorg->id."'>".$fchorg->organisation."</option>";
                          }
                          ?>
                          <option value="">--- Select ---</option>
                          <?php
                          $getorgs = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                          while ($fthorg = mysqli_fetch_object($getorgs)) {
                          echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="loanfrom">Financial Inst Type</label>
                        <select class="form-control" name="loanfrom" id="loanfrom" disabled>
                          <?php
                          if (isset($_GET['id'])) {
                          echo "<option value='".$fetch->fin_inst_type."'>".$fetch->fin_inst_type."</option>";
                          }
                          ?>
                          <option value="">--- Select Loan Account Type ---</option>
                          <option value="Bank">Bank</option>
                          <option value="NBFC/Others">NBFC/Others</option>
                        </select>
                      </div>
                    </div>
                  </div>
                    <div id="bankDtls" <?php if (!(isset($_GET['id']) && ($fetch->fin_inst_type == "Bank"))) { echo "style='display: none;'"; } ?>>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="bnkname">Bank Name</label>
                          <select name="bnkname" id="bnkname" class="form-control" disabled>
                            <?php
                            if (isset($_GET['id'])) {
                            $gtorg = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`='$fetch->bank_nbfc_id'");
                            $fchorg = mysqli_fetch_object($gtorg);
                            echo "<option value='".$fchorg->id."'>".$fchorg->bankname."</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="branch">Branch</label>
                          <input type="text" class="form-control" name="branch[]" id="branch" placeholder="Branch Name" value="<?php echo $fetch->branch_name; ?>" disabled>
                        </div>
                      </div>
                    </div>

                    <div id="nbfcDtls" <?php if (!(isset($_GET['id']) && ($fetch->fin_inst_type == "NBFC/Others"))) { echo "style='display: none;'"; } ?>>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                        <label for="nbfcnm">NBFC/Other Name</label>
                          <select class="form-control" name="nbfcnm" id="nbfcnm" disabled>
                            <?php
                            if(isset($_GET['id']) && ($row->nbfcnm != 0)) { // Only for Update Purpose
                            $nbfcnmqr = mysqli_query($con, "SELECT x.*,y.nbfcnm,z.lname FROM `fin_nbfc` x, `fin_loan` y, `fin_location` z WHERE x.`id` =y.`nbfcnm` AND x.`locatn`=z.`id` AND x.`status`='1' AND y.`id`=".$_GET['id']);
                            $gtnbfcnm = mysqli_fetch_object($nbfcnmqr);
                            echo "<option value='".$gtnbfcnm->id."'>".$gtnbfcnm->nbfcname."</option>";
                            }
                            ?>
                            <?php 
                            $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`='$fetch->bank_nbfc_id'");
                            while ($gtnbfc = mysqli_fetch_object($nbfcqr)) {
                            echo "<option value='".$gtnbfc->id."'>".$gtnbfc->nbfcname."</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="nbfcloc">Location</label>
                          <input type="text" class="form-control" name="nbfcloc" id="nbfcloc" placeholder="Location of The NBFC" readonly value="<?php echo $fetch->branch_name; ?>" disabled>
                        </div>
                      </div>
                    </div>
                 <div class="clearfix"></div>
                  <div class="form-row">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="sanc_amt">Sanction Amount</label>
                        <input type="text" class="form-control" name="sanc_amt" id="sanc_amt" placeholder="Branch Name" value="<?php echo $fetch->sanc_amt; ?>" disabled>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="do_sanc">Dt. Of Sanc</label>
                        <input type="date" class="form-control" name="do_sanc" id="do_sanc" value="<?php echo $fetch->do_sanc; ?>" disabled>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="do_exp">Dt. Of Exp</label>
                        <input type="date" class="form-control" name="do_exp" id="do_exp" value="<?php echo $fetch->do_exp; ?>" disabled>
                      </div>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="letter_no">Letter No.</label>
                        <input type="text" class="form-control" name="letter_no" id="letter_no" value="<?php echo $fetch->letter_no; ?>" disabled>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group mt-3">
                        <label for="attachment">Attachment</label>
                        <strong>
                            <?php if($fetch->attachment!=''){ ?> <a href="dwnloadls_file.php?download_file=<?php echo $fetch->attachment; ?>"><?php  echo $fetch->attachment; ?></a>  
                              <?php }else{
                                echo "NA";
                              } ?>
                          <!-- <a href="images/loanlimitupld/<?php echo $fetch->attachment; ?>"><img style="height:100px;width: 100px;" src="images/loanlimitupld/<?php echo $fetch->attachment; ?>"></a> -->
                        </strong>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                  <h5 class="fw-bolder text-danger border-bottom">Loan Type:</h5>
               
                  <?php
                  $fetchdlodlc = mysqli_query($con,"SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$fetch->id'");
                  while($fetchdlodlcresult=mysqli_fetch_object($fetchdlodlc))
                  { ?>
                    <?php if ($fetchdlodlcresult->loan_type=="CC") { ?>
                   <li style="list-style: none;"><input type="checkbox" name="loancc" id="loancc" checked readonly> CC
                      <div class="col-lg-12" id="cc_id">
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Limit</label>
                                <input type="text" class="form-control" name="cc_limit" id="cc_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                            </div>
                          </div>
                          <?php if ($fetchdlodlcresult->is_primary=="1") { ?>
                            <div class="col-lg-4 col-md-6">
                              <input type="checkbox" checked name="chkprim" id="chkprim" value="setprimary" readonly>
                            </div>
                          <?php } ?>
                        </div>
                        <?php if ($fetchdlodlcresult->is_primary=="1") { ?>
                          <div class="col-lg-12" id="sel_pri">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="orgname">Primary Limit</label>
                                <input type="text" class="form-control" name="cc_pri_limit" id="cc_pri_limit" value="<?php echo $fetchdlodlcresult->pri_limit; ?>" readonly>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="orgname">Secondary Limit</label>
                                <input type="text" class="form-control" name="cc_sec_limit" id="cc_sec_limit" value="<?php echo $fetchdlodlcresult->sec_limit; ?>" readonly>
                              </div>
                            </div>
                          </div>
                        <?php } ?>
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Interest</label>
                                <input type="text" class="form-control" name="cc_limit" id="cc_limit" value="<?php echo $fetchdlodlcresult->loan_interest; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <?php
                        $id = $_GET['id'];
                        $fetchemp = mysqli_query($con,"SELECT * FROM `fin_loan_type_cc` where `loan_sanc_id`=".$id);
                        while($fetchtaskresult=mysqli_fetch_object($fetchemp))
                        {
                        ?>
                        <div class="input_fields_wrap">
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Charges</label>
                                <input type="text" class="form-control" name="cc_interest_rate" id="cc_interest_rate" value="<?php echo $fetchtaskresult->cc_interest_rate; ?>" disabled>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Rate</label>
                                <input type="text" class="form-control" name="cc_processing_fee[]" id="cc_processing_fee" value="<?php echo $fetchtaskresult->cc_processing_fee; ?>" disabled>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                        <?php
                        if(isset($_GET['id']))
                        {
                        $id = $_GET['id'];
                        $fetchcclc = mysqli_query($con,"SELECT * FROM `fin_loan_type_cc_lc` where `loan_sanc_id`=".$id);
                        $getcclc = mysqli_num_rows($fetchcclc);
                        $fchcclc = mysqli_fetch_object($fetchcclc);
                        }
                        ?>
                        <?php if(isset($_GET['id']) && ($getcclc != 0)) { ?>
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <input type="checkbox" name="loancc_lc" id="loancc_lc" value="LC"<?php if(isset($_GET['id']) && ($getcclc !=0)) { echo "checked"; } ?>> LC
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                        <div id="loan_cc_lc_hk">
                          <div class="input_fields_wrap1">
                            <?php if(isset($_GET['id']) && ($getcclc != 0)) { ?>
                            <div class="col-lg-12">
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                  <label for="orgname">Limit</label>
                                  <input type="text" class="form-control my-input" name="cc_lc_limit" id="cc_lc_limit" value="<?php if(isset($_GET['id']) && ($getcclc != 0)) { echo $fchcclc->cc_lc_limit; } ?>" disabled>
                                </div>
                              </div>
                            </div>
                            <?php } ?>
                            <?php
                            $fetchcclc = mysqli_query($con,"SELECT * FROM `fin_loan_type_cc_lc` where `loan_sanc_id`=".$id);
                            while($fetchcclcres=mysqli_fetch_object($fetchcclc))
                            {
                            ?>
                            <div class="col-lg-12">
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                  <label for="orgname">Charges</label>
                                  <input type="text" class="form-control" name="cc_lc_charges" id="cc_lc_charges" value="<?php echo $fetchcclcres->cc_lc_charges; ?>" disabled>
                                </div>
                              </div>
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                  <label for="loanfrom">Rate</label>
                                  <input type="text" class="form-control" name="cc_lc_rate" id="cc_lc_rate" value="<?php echo $fetchcclcres->cc_lc_rate; ?>" disabled>
                                </div>
                              </div>
                            </div>
                            <?php } ?>
                          </div>
                        </div>
                      </div>
                    </li>
                    <?php } ?>
                    <?php if ($fetchdlodlcresult->loan_type=="BG") { ?>
                    <li style="list-style: none;"><input type="checkbox" name="loanbg" id="loanbg" value="BG" checked> BG
                      <div class="col-lg-12" id="bg_id">
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Limit</label>
                              <input type="text" class="form-control" name="bg_limit" id="bg_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <?php
                        $fetchbg = mysqli_query($con,"SELECT * FROM `fin_loan_type_bg` where `loan_sanc_id`=".$id);
                        while($fetchbgresult=mysqli_fetch_object($fetchbg))
                        {
                        ?>
                        <div class="input_fields_wrap_bg">
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Charges</label>
                                <input type="text" class="form-control" name="bg_interest_rate" id="bg_interest_rate" value="<?php echo $fetchbgresult->bg_interest_rate; ?>" disabled>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Rate</label>
                                <input type="text" class="form-control" name="bg_processing_fee" id="bg_processing_fee" value="<?php echo $fetchbgresult->bg_processing_fee; ?>" disabled>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                        <?php
                        if(isset($_GET['id']))
                        {
                        $id = $_GET['id'];
                        $fetchbglc = mysqli_query($con,"SELECT * FROM `fin_loan_type_bg_lc` where `loan_sanc_id`=".$id);
                        $getbglc = mysqli_num_rows($fetchbglc);
                        $fchbglc = mysqli_fetch_object($fetchbglc);
                        }
                        ?>
                        <?php if(isset($_GET['id']) && ($getbglc != 0)) { ?>
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <input type="checkbox" name="loanbglc" id="loanbglc" value="LC" <?php if(isset($_GET['id']) && ($getbglc >=0)) { echo "checked"; } ?>> LC
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                        <div id="loanbgchk">
                          <div class="input_fields_wrap_bg1">
                            <?php if(isset($_GET['id']) && ($getbglc != 0)) { ?>
                            <div class="col-lg-12">
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                  <label for="orgname">Limit</label>
                                  <input type="text" class="form-control my-input" name="bg_lc_limit" id="bg_lc_limit" value="<?php echo $fchbglc->bg_lc_limit; ?>" disabled>
                                </div>
                              </div>
                            </div>
                            <?php } ?>
                            <?php
                            $fetchbglc = mysqli_query($con,"SELECT * FROM `fin_loan_type_bg_lc` where `loan_sanc_id`=".$id);
                            while($fetchbglcresult=mysqli_fetch_object($fetchbglc))
                            {
                            ?>   
                            <div class="col-lg-12">
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                  <label for="orgname">Charges</label>
                                  <input type="text" class="form-control" name="bg_lc_charges" id="bg_lc_charges" value="<?php echo $fetchbglcresult->bg_lc_charges; ?>" disabled>
                                </div>
                              </div>
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                  <label for="loanfrom">Rate</label>
                                  <input type="text" class="form-control" name="bg_lc_rate" id="bg_lc_rate" value="<?php echo $fetchbglcresult->bg_lc_rate; ?>" disabled>
                                </div>
                              </div>
                            </div>
                            <?php } ?>
                          </div>
                        </div>
                      </div>
                    </li>
                   <?php } ?>
                   <?php if ($fetchdlodlcresult->loan_type=="LC") { ?>
                    <li style="list-style: none;"><input type="checkbox" name="loanlc" id="loanlc" value="LC" checked> LC
                      <div class="col-lg-12" id="lc_id">
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Limit</label>
                              <input type="text" class="form-control" name="lc_limit" id="lc_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <?php
                        $fetchlc = mysqli_query($con,"SELECT * FROM `fin_loan_type_lc` where `loan_sanc_id`=".$id);
                        while($fetchlcresult=mysqli_fetch_object($fetchlc))
                        {
                        ?>    
                        <div class="input_fields_wrap_lc">
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Charges</label>
                                <input type="text" class="form-control" name="lc_interest_rate" id="lc_interest_rate" value="<?php echo $fetchlcresult->lc_interest_rate; ?>" disabled>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Rate</label>
                                <input type="text" class="form-control" name="lc_processing_fee" id="lc_processing_fee" value="<?php echo $fetchlcresult->lc_processing_fee; ?>" disabled>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                      </div>
                    </li>
                   <?php } ?>
                   <?php if ($fetchdlodlcresult->loan_type=="WCDL") { ?>
                    <li style="list-style: none;"><input type="checkbox" name="loanwcdl" id="loanwcdl" value="WCDL" checked> WCDL
                      <div class="col-lg-12" id="wcdl_id" style="">
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Limit</label>
                              <input type="text" class="form-control" name="wcdl_limit" id="wcdl_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Interest</label>
                              <input type="text" class="form-control" name="wcdl_interest" id="wcdl_interest" value="<?php echo $fetchdlodlcresult->loan_interest; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <?php
                        $fetchwcdl = mysqli_query($con,"SELECT * FROM `fin_loan_type_wcdl` where `loan_sanc_id`=".$id);
                        while($fetchwcdlresult=mysqli_fetch_object($fetchwcdl))
                        {
                        ?>
                        <div class="input_fields_wrap_wcdl">
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Charges</label>
                                <input type="text" class="form-control" name="wcdl_interest_rate" id="wcdl_interest_rate" value="<?php echo $fetchwcdlresult->wcdl_interest_rate; ?>" disabled>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Rate</label>
                                <input type="text" class="form-control" name="wcdl_processing_fee" id="wcdl_processing_fee" value="<?php echo $fetchwcdlresult->wcdl_processing_fee; ?>" disabled>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                        <?php
                        if(isset($_GET['id']))
                        {
                        $id = $_GET['id'];
                        $fetchwcdllc = mysqli_query($con,"SELECT * FROM `fin_loan_type_wcdl_lc` where `loan_sanc_id`=".$id);
                        $getwcdllc = mysqli_num_rows($fetchwcdllc);
                        $fchwcdllc = mysqli_fetch_object($fetchwcdllc);
                        }
                        ?>
                        <?php if(isset($_GET['id']) && ($getbglc != 0)) { ?>
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <input type="checkbox" name="loan_wcdl_lc" id="loan_wcdl_lc" value="LC" <?php if(isset($_GET['id']) && ($getwcdllc >=0)) { echo "checked"; } ?>> LC
                              </div>
                            </div>
                          </div>
                        <?php } ?>
                        <div id="loan_wcdl_chk">
                          <div class="input_fields_wrap_wcdl1">
                            <?php if(isset($_GET['id']) && ($getbglc != 0)) { ?>
                              <div class="col-lg-12">
                                <div class="col-lg-4 col-md-6">
                                  <div class="form-group">
                                    <label for="orgname">Limit</label>
                                    <input type="text" class="form-control my-input" name="wcdl_lc_limit" id="wcdl_lc_limit" value="<?php echo $fchwcdllc->wcdl_lc_limit; ?>" disabled>
                                  </div>
                                </div>
                              </div>
                            <?php } ?>
                            <?php
                            $fetchwcdllc = mysqli_query($con,"SELECT * FROM `fin_loan_type_wcdl_lc` where `loan_sanc_id`=".$id);
                            while($fetchwcdllcresult=mysqli_fetch_object($fetchwcdllc))
                            {
                            ?>
                            <div class="col-lg-12">
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                  <label for="orgname">Charges</label>
                                  <input type="text" class="form-control" name="wcdl_lc_charges" id="wcdl_lc_charges" value="<?php echo $fetchwcdllcresult->wcdl_lc_charges; ?>" disabled>
                                </div>
                              </div>
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                  <label for="loanfrom">Rate</label>
                                  <input type="text" class="form-control" name="wcdl_lc_rate" id="wcdl_lc_rate" value="<?php echo $fetchwcdllcresult->wcdl_lc_rate; ?>" disabled>
                                </div>
                              </div>
                            </div>
                          <?php } ?>
                          </div>
                        </div>
                      </div>
                    </li>
                   <?php } ?>
                   <?php if ($fetchdlodlcresult->loan_type=="OD") { ?>
                    <li style="list-style: none;"><input type="checkbox" name="loanod" id="loanod" value="OD" checked> OD
                      <div class="col-lg-12" id="od_id">
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Limit</label>
                              <input type="text" class="form-control" name="od_limit" id="od_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Interest</label>
                              <input type="text" class="form-control" name="od_interest" id="od_interest" value="<?php echo $fetchdlodlcresult->loan_interest; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <?php
                        $fetchod = mysqli_query($con,"SELECT * FROM `fin_loan_type_od` where `loan_sanc_id`=".$id);
                        while($fetchodresult=mysqli_fetch_object($fetchod))
                        {
                        ?>
                        <div class="input_fields_wrap_od">
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Charges</label>
                                <input type="text" class="form-control" name="od_interest_rate" id="od_interest_rate" value="<?php echo $fetchodresult->od_interest_rate; ?>" disabled>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Rate</label>
                                <input type="text" class="form-control" name="od_processing_fee" id="od_processing_fee" value="<?php echo $fetchodresult->od_processing_fee; ?>" disabled>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                      </div>
                    </li>
                   <?php } ?>
                   <?php if ($fetchdlodlcresult->loan_type=="DLOD") { ?>
                    <li style="list-style: none;"><input type="checkbox" name="loandlod" id="loandlod" value="DLOD" checked> DLOD
                      <div class="col-lg-12" id="dlod_id">
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Limit</label>
                              <input type="text" class="form-control" name="dlod_limit" id="dlod_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Interest</label>
                              <input type="text" class="form-control" name="dlod_interest" id="dlod_interest" value="<?php echo $fetchdlodlcresult->loan_interest; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <?php
                        $fetch_dldo = mysqli_query($con,"SELECT * FROM `fin_loan_type_dlod` where `loan_sanc_id`=".$id);
                        while($fetchdldoresult=mysqli_fetch_object($fetch_dldo))
                        {
                        ?>
                        <div class="input_fields_wrap_dlod">
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Charges</label>
                                <input type="text" class="form-control" name="dlod_interest_rate" id="dlod_interest_rate" value="<?php echo $fetchdldoresult->dlod_interest_rate; ?>" disabled>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Rate</label>
                                <input type="text" class="form-control" name="dlod_processing_fee" id="dlod_processing_fee" value="<?php echo $fetchdldoresult->dlod_processing_fee; ?>" disabled>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                      </div>
                    </li>
                   <?php } ?>
                   <?php if ($fetchdlodlcresult->loan_type=="ECLGS") { ?>
                    <li style="list-style: none;"><input type="checkbox" name="loaneclgs" id="loaneclgs" value="ECLGS" checked> ECLGS
                      <div class="col-lg-12" id="eclgs_id">
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="orgname">Loan Amount</label>
                              <input type="text" class="form-control" name="bg_limit" id="bg_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                            </div>
                          </div>
                        </div>
                        <?php
                        $fetchbg = mysqli_query($con,"SELECT * FROM `fin_loan_type_eclgs` where `loan_sanc_id`=".$id);
                        while($fetchbgresult=mysqli_fetch_object($fetchbg))
                        {
                        ?>
                        <div class="input_fields_wrap_bg">
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Interest Rate</label>
                                <input type="text" class="form-control" name="eclgs_interest_rate" id="eclgs_interest_rate" value="<?php echo $fetchbgresult->eclgs_interest_rate; ?>" disabled>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                              <div class="form-group">
                                <label for="loanfrom">Tenure</label>
                                <input type="text" class="form-control" name="eclgs_tenure" id="eclgs_tenure" value="<?php echo $fetchbgresult->eclgs_tenure; ?>" disabled>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                      </div>
                    </li>
                   <?php } ?>
                  <?php }
                  ?>
                  <div class="col-lg-12">
                    <div class="col-lg-1">
                      <div class="form-group">
                        <label for="orgname"><b>Total</b></label>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                      <div class="form-group">
                        <input type="text" name="total" id="tot_limit" class="form-control" placeholder="9999.99" value="<?php echo $fetch->tot_limit;?>" disabled>
                      </div>
                    </div>
                  </div>
                  <h3>Terms & Conditions</h3>
                  <div class="input_fields_wrap_tc">
                    <div class="col-lg-12">
                      <?php
                      $id = $_GET['id'];
                      $fetchtc = mysqli_query($con,"SELECT * FROM `fin_loan_sanc_tc` where `loan_sanc_id`=".$id);
                      while($fetchtcresult=mysqli_fetch_object($fetchtc))
                      {
                      ?>
                      <div class="col-lg-8 col-md-6">
                        <div class="form-group">
                          <input type="text" class="form-control" name="terms_cond" id="terms_cond" value="<?php echo $fetchtcresult->terms_cond;?>" disabled>
                        </div>
                      </div>
                      <?php } ?>
                    </div>
                  </div>
                  <h3>Collateral</h3>
                  <div class="input_fields_wrap_coll">
                    <?php if(isset($_GET['id'])){ 
                                $id= $_GET['id'];
                                $sqlbgapd= mysqli_query($con, "SELECT * FROM `fin_loan_sanc_collateral` WHERE `loan_sanc_id` ='$id'");
                                $count_bg = mysqli_num_rows($sqlbgapd); 
                                if($count_bg > 0) {
                                    $x = 1;
                                    while($getbgapv=mysqli_fetch_array($sqlbgapd)) {
                        ?>
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <?php if($getbgapv['secrytpe'] == 'FD'){
                                    $fdno_emd = $getbgapv['fdno_emd'];
                                    $sqs = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));
                                    while($details = mysqli_fetch_array($sqs)){
                                      $name = $details['fd_no'];
                                      $amount = $getbgapv['amtfd_emd'];
                                      $ramtfd_emd = $getbgapv['ramtfd_emd'];
                                      $usedamt = $getbgapv['fdamt_usdg'];
                                ?>
                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                    <tr>
                                    <th width="11%">Doc No</th>
                                    <th width="11%">Amount</th>
                                    <th width="11%">Actual Remaining Amt</th>
                                    <th width="5%">Used Amount</th>
                                    <th width="8%">Expiry Date</th>
                                    <th width="8%">Bank Name</th>
                                    <th width="8%">Bank Ifsc</th>
                                    <th width="9%">Status</th>
                                    <th width="8%">Attach</th>
                                    </tr>
                                    <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                        <td>
                                            <div class="loadsub1">
                                                <input class="form-control" value="<?php echo $name; ?>" readonly>
                                            </div>
                                        </td>
                                        <td >
                                            <div>
                                                <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" readonly class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd;?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" class="form-control tolval" placeholder="Amount Used"  value="<?php echo $usedamt; ?>" readonly>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control"  placeholder="Expiry Date" readonly value="<?php echo $details['fdexpr_date']; ?>">
                                            </div>
                                        </td>
                                        <td>
                                          <div>
                                                    <input type="text" name="bank_name[]" id="bank_name" class="form-control"  placeholder="Bank Name" readonly value="<?php echo $details['fd_banknm']; ?>">
                                                </div>
                                            </td>
                                            <td>
                                          <div>
                                                    <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control"  placeholder="Bank IFSC" readonly value="<?php echo $details['bank_ifsc']; ?>">
                                                </div>
                                            </td>
                                            <td>
                                          <div>
                                                <input type="text" name="status[]" id="status" class="form-control"  placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                </div>
                                            </td>
                                            <td>
                                          <div>
                                            <input type="text" name="attach_file[]" id="attach_file" class="form-control"  placeholder="Attach File" readonly value="<?php echo $details['fd_attch']; ?>">
                                        </div>
                                        </td>
                                    </tr>
                                </table>
                                <?php }}?>
                                <?php if($getbgapv['secrytpe'] == 'BG'){
                                    $bgno_emd = $getbgapv['bgno_emd'];
                                    $sqs = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'") or die(mysqli_error($con));
                                    while($details = mysqli_fetch_array($sqs)){
                                        $name = $details['bgdoc_no'];
                                        $amount = $getbgapv['amtbg_emd'];
                                        $ramtfd_emd = 0.00;
                                        $usedamt = $getbgapv['amtbg_emd'];
                                        $id = $details['id'];
                                    }
                                ?>
                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                    <tr>
                                    <th width="11%">Doc No</th>
                                    <th width="11%">Amount</th>
                                    <th width="11%">Actual Remaining Amt</th>
                                    <th width="5%">Used Amount</th>
                                    <th width="8%">Expiry Date</th>
                                    <th width="8%">Bank Name</th>
                                    <th width="9%">Status</th>
                                    <th width="8%">Attach</th>
                                    </tr>
                                    <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                        <td>
                                            <div class="loadsub1">
                                                <input class="form-control" value="<?php echo $name; ?>" readonly>
                                            </div>
                                        </td>
                                        <td >
                                            <div>
                                                <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd;?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" class="form-control tolval" readonly placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control"  placeholder="Expiry Date" readonly value="<?php echo $getbgapv['expirybd_date']; ?>">
                                            </div>
                                        </td>
                                        <td>
                                          <div>
                                                <input type="text" name="bank_name[]" id="bank_name" class="form-control"  placeholder="Bank Name" readonly value="<?php echo $getbgapv['bg_bnknm']; ?>">
                                                </div>
                                            </td>
                                            <td>
                                          <div>
                                                <input type="text" name="status[]" id="status" class="form-control"  placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                </div>
                                            </td>
                                            <td>
                                          <div>
                                            <input type="text" name="bg_attch[]" id="bg_attch" class="form-control"  placeholder="Attach File" readonly value="<?php echo $details['bg_attch']; ?>">
                                        </div>
                                        </td>
                                    </tr>
                                </table>
                                <?php }?>
                                <?php if($getbgapv['secrytpe'] == 'DD'){
                                    $ddno_emd = $getbgapv['ddno_emd'];
                                    $sqs = mysqli_query($con,"SELECT * FROM `fin_dddtls` WHERE `id`='$ddno_emd'") or die(mysqli_error($con));
                                    while($details = mysqli_fetch_array($sqs)){
                                        $name = $details['orgns_dd'];
                                    }
                                ?>
                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                    <tr>
                                    <th width="11%">Doc No</th>
                                    <th width="11%">Amount</th>
                                    <th width="11%">Actual Remaining Amt</th>
                                    <th width="5%">Used Amount</th>
                                    <th width="8%">Remaining Amt</th>
                                    <th width="8%">Expiry Date</th>
                                    <th width="8%">Bank Name</th>
                                    <th width="8%">Bank Ifsc</th>
                                    <th width="9%">Status</th>
                                    </tr>
                                    <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                        <td>
                                            <div class="loadsub1">
                                                <input  class="form-control" value="<?php echo $name; ?>">
                                            </div>
                                        </td>
                                        <td >
                                            <div>
                                                <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" required placeholder="Amount" value="">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $remaingfd_amt;?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text"  class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" required>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" name="ramtfd_emd[]" id="ramtfd_emd"  readonly class="form-control"  placeholder="Remaining Amount" autocomplete="off" required>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control"  placeholder="Expiry Date" autocomplete="off" required>
                                            </div>
                                        </td>
                                        <td>
                                          <div>
                                                    <input type="text" name="bank_name[]" id="bank_name" class="form-control"  placeholder="Bank Name" autocomplete="off" required>
                                                </div>
                                            </td>
                                            <td>
                                          <div>
                                                    <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control"  placeholder="Bank IFSC" autocomplete="off" required>
                                                </div>
                                            </td>
                                            <td>
                                          <div>
                                                    <input type="text" name="status[]" id="status" class="form-control"  placeholder="Status" autocomplete="off" required>
                                                </div>
                                            </td>
                                            <td>
                                          <div>
                                            <input type="text" name="attach_file[]" id="attach_file" class="form-control"  placeholder="Attach File" autocomplete="off" required>
                                        </div>
                                        </td>
                                    </tr>
                                </table>
                                <?php }?>
                                <?php if($getbgapv['secrytpe'] == 'TD'){
                                    
                                ?>
                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                    <tr>
                                    <th width="21%">TD Doc No</th>
                                    <th width="21%">Amount</th>
                                    <th width="28%">Attach</th>
                                    </tr>
                                    <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                        <td >
                                            <div>
                                                <input type="text"  class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $getbgapv['td_no'];?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div> 
                                                <input type="text" class="form-control tolval" readonly placeholder="Actual Amount" value="<?php echo $getbgapv['td_amt'];?>">
                                            </div>
                                        </td>
                                        <td>
                                          <div>
                                            <?php if($getbgapv['td_attach']!=''){ ?> <a href="dwnloadls_file.php?download_file=<?php echo $getbgapv['td_attach']; ?>"><?php  echo $getbgapv['td_attach']; ?></a>  
                                            <?php }else{
                                              echo "NA";
                                            } ?>
                                        </div>
                                        </td>
                                    </tr>
                                </table>
                                <?php }?>
                                <?php if($getbgapv['secrytpe'] == 'TC'){
                                    
                                ?>
                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                    <tr>
                                    <th width="21%">TC Doc No</th>
                                    <th width="21%">Amount</th>
                                    <th width="28%">Attach</th>
                                    </tr>
                                    <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                        <td >
                                            <div>
                                                <input type="text"  class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $getbgapv['tc_no'];?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div> 
                                                <input type="text" class="form-control tolval" readonly placeholder="Actual Amount" value="<?php echo $getbgapv['tc_amt'];?>">
                                            </div>
                                        </td>
                                        <td>
                                          <div>
                                            <?php if($getbgapv['tc_attach']!=''){ ?> <a href="dwnloadls_file.php?download_file=<?php echo $getbgapv['tc_attach']; ?>"><?php  echo $getbgapv['tc_attach']; ?></a>  
                                            <?php }else{
                                              echo "NA";
                                            } ?>
                                        </div>
                                        </td>
                                    </tr>
                                </table>
                                <?php }?>
                                <?php if($getbgapv['secrytpe'] == 'RTGS'){
                                    
                                ?>
                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                    <tr>
                                    <th width="21%">RTGS Doc No</th>
                                    <th width="21%">Amount</th>
                                    <th width="28%">Attach</th>
                                    </tr>
                                    <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                        <td >
                                            <div>
                                                <input type="text"  class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $getbgapv['rtgs_no'];?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div> 
                                                <input type="text" class="form-control tolval" readonly placeholder="Actual Amount" value="<?php echo $getbgapv['rtgs_amt'];?>">
                                            </div>
                                        </td>
                                        <td>
                                          <div>
                                            <?php if($getbgapv['rtgs_attach']!=''){ ?> <a href="dwnloadls_file.php?download_file=<?php echo $getbgapv['rtgs_attach']; ?>"><?php  echo $getbgapv['rtgs_attach']; ?></a>  
                                            <?php }else{
                                              echo "NA";
                                            } ?>
                                        </div>
                                        </td>
                                    </tr>
                                </table>
                                <?php }?>
                                <?php if($getbgapv['secrytpe'] == 'Others'){
                                    
                                ?>
                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                    <tr>
                                    <th width="21%">Others Doc No</th>
                                    <th width="21%">Amount</th>
                                    <th width="28%">Attach</th>
                                    </tr>
                                    <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                        <td >
                                            <div>
                                                <input type="text" class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $getbgapv['othr_no'];?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div> 
                                                <input type="text" class="form-control tolval" readonly placeholder="Actual Amount" value="<?php echo $getbgapv['othr_amt'];?>">
                                            </div>
                                        </td>
                                        <td>
                                          <div>
                                            <?php if($getbgapv['othr_attach']!=''){ ?> <a href="dwnloadls_file.php?download_file=<?php echo $getbgapv['othr_attach']; ?>"><?php  echo $getbgapv['othr_attach']; ?></a>  
                                            <?php }else{
                                              echo "NA";
                                            } ?>
                                        </div>
                                        </td>
                                    </tr>
                                </table>
                                <?php }?>
                            </div>
                        </div>
                        <?php }}} ?>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-10 col-md-6">
                      <div class="form-group">
                        <label for="loanfrom">Remarks</label>
                        <textarea class="form-control" name="loan_remark" id="loan_remark" disabled><?php echo $fetch->remarks;?></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-12" style="margin-top: 50px;">
                    <?php if($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0 && $_SESSION['ERP_SESS_ID']=='43'){
                    ?>            
                      <button type="button" class="btn btn-danger btn-xs" name="cnclfstg" id="cnclfstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                      <button type="button" class="btn btn-warning btn-xs" name="rchkfstg" id="rchkfstg<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button>

                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>&fstgapv&referrer=<?php echo base64_encode($referrer)?>" class="btn btn-success btn-xs" name="fstgapv" id="fstgapv" style="margin-right:15px;float: right;">Approve</a>

                    <?php } elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0 && $_SESSION['ERP_SESS_ID']=='584') { ?> 
                      <button type="button" class="btn btn-danger btn-xs" name="sstgcncl" id="sstgcncl<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                      <button type="button" class="btn btn-warning btn-xs" name="stgrechk" id="stgrechk<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Recheck</button>
                      
                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>&sstgapr&referrer=<?php echo base64_encode($referrer)?>" class="btn btn-success btn-xs" name="sstgapr" id="sstgapr" style="margin-right:15px;float: right;">Approve</a>

                    <?php } ?>
                    <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#cnclfstg<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#cancelfd<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
                    <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rchkfstg<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#recheckf<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
                    <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#sstgcncl<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#scancelfd<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
                    <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#stgrechk<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#srecheck<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
                  </div><!-- //Body Ends Here -->    
                  <?php if($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0 && $_SESSION['ERP_SESS_ID']=='43'){ ?>
                  <div id="cancelfd<?php echo $fetch->id; ?>" style="display: none;">
                    <form method="post" class="forms-sample">
                      <div class="row">
                        <div class="col-lg-2" style="float: right;">
                          <input type="submit" name="fcancel" id="fcancel" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                        </div>
                        <div class="col-lg-6" style="float: right;">
                          <div class="form-group">
                            <label for="cncl_res" style="color: #de140e;">Cancel Reason</label>
                            <textarea class="form-control" name="cncl_res" id="cncl_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div id="recheckf<?php echo $fetch->id; ?>" style="display: none;">
                    <form method="post" class="forms-sample">
                      <div class="row">
                        <div class="col-lg-2" style="float: right;">
                          <input type="submit" name="recheck" id="recheck" value="Submit & Recheck" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                        </div>
                        <div class="col-lg-6" style="float: right;">
                          <div class="form-group">
                            <label for="frchk_res" style="color: #de140e;">Recheck Reason</label>
                            <textarea class="form-control" name="frchk_res" id="frchk_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <?php } elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0 && $_SESSION['ERP_SESS_ID']=='584'){ ?>
                  <div id="scancelfd<?php echo $fetch->id; ?>" style="display: none;">
                    <form method="post" class="forms-sample">
                      <div class="row">
                        <div class="col-lg-2" style="float: right;">
                          <input type="submit" name="scancl" id="scancl" value="Submit" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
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
                  <div id="srecheck<?php echo $fetch->id; ?>" style="display: none;">
                    <form method="post" class="forms-sample">
                      <div class="row">
                        <div class="col-lg-2" style="float: right;">
                          <input type="submit" name="srecheck" id="srecheck" value="Submit & Recheck" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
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
                  <?php } ?>
                </div>
                <!-- END OF BANK DETAILS -->
            </form>
            <p style="padding-top:20px;">&nbsp;</p>
          </div>
           <!-- //Body Ends Here -->
        </div>
      <!-- /.row -->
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

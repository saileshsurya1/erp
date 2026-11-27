<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
$referrer=basename($_SERVER['HTTP_REFERER']);

  $sessionid=$_SESSION['ERP_SESS_ID']; 
  $pdate = date('Y-m-d');
  $id=$_GET['id'];
  //$query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`, d.accnum FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c, `fin_bank` d WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`chqno`=c.`id` and x.`status`='1' and x.`bnkacountno`=d.`id` and x.`created_by`=b.`id` and x.`id`='$id' ");
  $query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,d.accnum,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` INNER JOIN `fin_bank` d ON x.`bnkacountno`=d.`id` WHERE x.`status`='1' AND x.id= '$id' ");

 
  $fetch = mysqli_fetch_object($query);


//==========common submit for approval & recheck============
    if(isset($_POST['apprechksubmit'])){
    $referrer=base64_decode($_POST['referrer']);
        //echo"submitted";exit();
        $id = $_GET['id'];
        $modify_by=$_SESSION['ERP_SESS_ID'];
        $dt = date("Y-m-d H:i:s");
        $reason= mysqli_real_escape_string($con, $_POST['reason']);
        $aprvr_stg=$_POST['aprvr_stg'];
        $msg=$_POST['msg'];
        $prsntdt=date("Y-m-d");
        $insertsql=mysqli_query($con,"INSERT INTO chq_issue_aprvl (chq_issue_id ,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$id','$aprvr_stg','$modify_by','$reason','$dt')");
        $updatesql=mysqli_query($con,"UPDATE chqissueentry SET approvestatus='$aprvr_stg' WHERE id='$id' ");
        if ($aprvr_stg=="1") {
          $notmsg = "Cheque no. ". $fetch->no_ofchq. " having bank account no.". $fetch->accnum. "(". $fetch->bankname .") of Rs.". $fetch->amount ." Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

          $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`) VALUES ('$id','Cheque Request Entry','$fetch->no_ofchq','finance/cheqassignlist.php','$fetch->amount','$notmsg','$fetch->created_by','$sessionid')");
        }else{
          $notmsg = "Cheque no. ". $fetch->no_ofchq. " having bank account no.". $fetch->accnum. "(". $fetch->bankname .") of Rs.". $fetch->amount ." Rechecked By ".$_SESSION['ERP_SESS_FULLNAME'];

          $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`) VALUES ('$id','Cheque Request Entry','$fetch->no_ofchq','finance/cheqassignlist.php','$fetch->amount','$notmsg','$fetch->created_by','$sessionid')");
        }
        //$msg="Cheque Live ... ";
        if($referrer=="pendingapprovals.php"){
          echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
          exit();
        }else{
          header("Location: cheqissuelist.php");
          exit();  
        }

    }

    if(isset($_POST['retcansubmit'])){
    $referrer=base64_decode($_POST['referrer']);
    //echo"submitted";exit();
      $id = $_GET['id'];
      $modify_by=$_SESSION['ERP_SESS_ID'];
      $dt = date("Y-m-d H:i:s");
      $reason= mysqli_real_escape_string($con, $_POST['reason2']);
      $aprvr_stg=$_POST['aprvr_stg2'];
      $msg=$_POST['msg2'];
      $prsntdt=date("Y-m-d");
      $insertsql=mysqli_query($con,"INSERT INTO `chq_issue_aprvl`(`chq_issue_id`, `aprvr_stg`, `aprvr_id`, `msg`, `updated_on`) VALUES ('$id', '$aprvr_stg', '$modify_by', '$reason', '$dt')");
      $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET  approvestatus='$aprvr_stg' WHERE  id='$id' ");
      if($fetch->prps_typ=='0' ){
        $party_nm = $fetch->party_other_nm;
      }
      else{
        $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
        $res = mysqli_query($con, $sql);
        $fthsplr = mysqli_fetch_object($res);
        $party_nm = $fthsplr->supplier_name;
      }

     $notmsg = $fetch->bankname. " Cheque no.". $fetch->no_ofchq. " of Rs.". $fetch->amount. " for ". $party_nm ." cancel request raised by ".$_SESSION['ERP_SESS_FULLNAME'] ." for approval";

     $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`) VALUES ('$id','Cheque Request Entry','$fetch->no_ofchq','finance/cheqassignlist.php','$fetch->amount','$notmsg','43','$sessionid')");
      if($referrer=="pendingapprovals.php"){
          echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
          exit();
        }else{
          header("Location: cheqissuelist.php");
          exit();  
        }
    }
//==========common submit for approval & recheck============

?>
<?php
if(isset($_POST['revcadd'])) // Add query
{
  $id = $_GET['id'];
  $recvdby= mysqli_real_escape_string($con, $_POST['recvdby']);   
  $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET rcvdby = '$recvdby' , recvdstatus='1' WHERE  id='$id'");

  if($updatesql){
    $notmsg = "Cheque no. ". $fetch->no_ofchq. " having bank account no.". $fetch->accnum. "(". $fetch->bankname .") of Rs.". $fetch->amount ." Assigned By".$_SESSION['ERP_SESS_FULLNAME'];
    $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`) VALUES ('$id','Cheque Request Entry','$fetch->no_ofchq','finance/cheqassignlist.php','$fetch->amount','$notmsg','$recvdby','$sessionid')");
    $msg="Received By Updated";
    header("Location: cheqissuelist.php");
  }else{
    $msg="Failed to update Received By ";
  }
}
  /////confirm cheque cancel and return//////
  $apvldt = "";
  $apv = "";
  $apv_cnl = "";
  if($fetch->approvestatus=='7'){
    $apv = "2";
    $apv_cnl = "8";
    $apvldt = "1";

  }
  if ($fetch->approvestatus=='6'){
    $apv = "3";
    $apv_cnl = "9";
    $apvldt = "1";
  }
  if(isset($_POST['scndapvl_btn'])){  //For approval of pending cancel/return cheque.
    $id = $_GET['id'];
    $vdata = $_GET['vdata'];
    $modify_by=$_SESSION['ERP_SESS_ID'];
    $dt = date("Y-m-d H:i:s");
    $scndapvl_rsn= mysqli_real_escape_string($con, $_POST['reason3']);
    $prsntdt=date("Y-m-d");
    $insertsql=mysqli_query($con,"INSERT INTO `chq_issue_aprvl`(`chq_issue_id`, `aprvr_stg`, `aprvr_id`, `msg`, `updated_on`) VALUES ('$id', '$apv', '$modify_by', '$scndapvl_rsn', '$dt')");
    $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET  approvestatus='$apv', chqenddate='$prsntdt' WHERE  id='$id' ");
    $notmsg = $fetch->bankname. " Cheque no.". $fetch->no_ofchq. " of Rs.". $fetch->amount. " for ". $party_nm ." cancel request approved by ".$_SESSION['ERP_SESS_FULLNAME'];
    $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`) VALUES ('$id','Cheque Request Entry','$fetch->no_ofchq','finance/cheqissuelist.php','$fetch->amount','$notmsg','$fetch->created_by','$sessionid')");
    $msg="Cheque Returned ...";
    header("Location: cheqissuelist.php");
  } 
  
  if(isset($_POST['scndcncl_btn'])){   //For cancelling the pending cancel/return cheque.      
    $id = $_GET['id'];
    $vdata = $_GET['vdata'];
    $modify_by=$_SESSION['ERP_SESS_ID'];
    $dt = date("Y-m-d H:i:s");
    $scndcncl_rsn= mysqli_real_escape_string($con, $_POST['reason3']);
    $prsntdt=date("Y-m-d");
    $insertsql=mysqli_query($con,"INSERT INTO `chq_issue_aprvl`(`chq_issue_id`, `aprvr_stg`, `aprvr_id`, `msg`, `updated_on`) VALUES ('$id', '$apv_cnl', '$modify_by', '$scndcncl_rsn', '$dt')");
    $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET  approvestatus='$apvldt' WHERE  id='$id' ");
    if($fetch->prps_typ=='0' ){
      $party_nm = $fetch->party_other_nm;
    }
    else{
      $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
      $res = mysqli_query($con, $sql);
      $fthsplr = mysqli_fetch_object($res);
      $party_nm = $fthsplr->supplier_name;
    }
     $notmsg = $fetch->bankname. " Cheque no.". $fetch->no_ofchq. " of Rs.". $fetch->amount. " for ". $party_nm ." cancel request rejected by ".$_SESSION['ERP_SESS_FULLNAME'];
      $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`) VALUES ('$id','Cheque Request Entry','$fetch->no_ofchq','finance/cheqissuelist.php','$fetch->amount','$notmsg','$fetch->created_by','$sessionid')");
    $msg="Cheque Cancle ...";
    header("Location: cheqissuelist.php");
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque Entry View: Suryam Group</title>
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
      
    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>    
    <!-- // Used For Auto Typing Search-->
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--Choosen typing select style-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <!--//Clock-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>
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
      <div id="page-wrapper">
          <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12">
                  <h4 class="page-header alert-success p-3">View Details</h4>
               </div>
            </div>
            <div class="row">
              <div class="col-lg-10">
                 <h4 class="float-left"><b>Basic Info :-</b></h4>
              </div>
              <div class="col-lg-2">
                 <div class="float-right">
                 <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <?php if(isset($msg)){ ?>
                   <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                   <?php }else{ ?>
                   <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                   <?php } ?>
               </div>
              </div>
           </div>

            <div class="row">   
               <div class="col-lg-12 col-md-12 col-sm-12">
                 
                  <div class="panel-body p-2">
                     <div class="table-responsive">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Date : </label>
                              <?php echo $fetch->entrydate; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Entered By :</label>
                              <?php echo $fetch->fullname; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Cheque Number : </label>
                              <?php echo $fetch->no_ofchq; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Request Number :</label>
                              <?php echo $fetch->chquniqnm; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Department :</label>
                              <?php echo $fetch->dept_name; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Cheque Type : </label>
                              <?php echo $fetch->chqtyp; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Purpose :</label>
                              <?php 
                                 if($fetch->prps_rl_nm==0) {
                                   echo "OTHERS(SPECIFY DETAILS)";
                                 }else if($fetch->prps_rl_nm==2){  
                                   echo "Insurance";
                                 }else if($fetch->prps_rl_nm==3){  
                                   echo "Finance";                       
                                 }else if($fetch->prps_rl_nm==4){  
                                   echo "New account Opening";                       
                                 }else if($fetch->prps_rl_nm==5){  
                                   echo "For Unsecured Loan";                     
                                 }else if($fetch->prps_rl_nm==6){  
                                   echo "DD";                       
                                 }else if($fetch->prps_rl_nm==7){  
                                   echo "FD";                       
                                 }else if($fetch->prps_rl_nm==8){  
                                   echo "Vendor";                       
                                 }else if($fetch->prps_rl_nm==9){  
                                   echo "Transporter";                       
                                 }else if($fetch->prps_rl_nm==10){ 
                                   echo "Employee";                      
                                 }else if($fetch->prps_rl_nm==1){
                                   echo "SUPPLY";
                                 } ?>
                           </div>
                        </div>
                        <?php if($fetch->prps_other_nm!='' ){ ?> 
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Other Purpose if any :</label>
                              <?php echo $fetch->fullname; ?>
                           </div>
                        </div>
                        <?php } ?>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Party Name :</label>
                              <?php
                                 if($fetch->prps_typ=='0' ){
                                   echo $fetch->party_other_nm;
                                 }
                                 else{
                                   $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                   $res = mysqli_query($con, $sql);
                                   $fthsplr = mysqli_fetch_object($res);
                                   echo $fthsplr->supplier_name;
                                 }
                                  ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label> Organisation : </label>
                              <?php  
                                 $orgisatn=$fetch->organisation;
                                 if($orgisatn=='' || $orgisatn==0){
                                   echo "NA";
                                 }else{
                                   $orgnm=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and id='$orgisatn'");
                                   $orgdetl=mysqli_fetch_object($orgnm);
                                   echo $orgdetl->organisation;
                                 } ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Issuing Bank :</label>
                              <?php echo $fetch->bankname; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Bank A/C No:</label>
                              <?php echo $fetch->accnum; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Cheque Request Amount :</label>
                              <?php echo $fetch->chqrqamnt; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Previous Cheque Amount :</label>
                              <?php echo (round($fetch->prvchqisuamnt)); ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Amount :</label>
                              <?php echo (round($fetch->amount)); ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Issuing Date : </label>
                              <?php echo $fetch->issuedate; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Valid From : </label>
                              <?php if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo "NA"; } ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Valid Upto :</label>
                              <?php if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo "NA"; } ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Received By: </label>
                              <?php //echo $fetch->rcvdby;
                                 if($fetch->rcvdby==0){
                                   echo "Not Given";
                                 }else{
                                   $res = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE status='1' and id='$fetch->rcvdby'");   //chquniqnm
                                   $data=mysqli_fetch_object($res);
                                   echo $data->fullname;
                                 } ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Cheque status: </label>
                              <?php
                                 if($fetch->approvestatus=='0'){ echo "<span style='color:orange'>Pending</span>"; } 
                                 if($fetch->approvestatus=='5'){ echo "<span style='color:orange'>Recheck</span>"; }  
                                 if($fetch->approvestatus=='1' && $fetch->validupto >= $pdate && $fetch->pay_approval_stat!='2'){ echo "<span style='color:green'>Live</span>"; } 
                                 if($fetch->approvestatus=='1' && $fetch->validupto < $pdate && $fetch->pay_approval_stat!='2') { echo "<span style='color:red'>Expired</span>"; }
                                 if($fetch->approvestatus=='2'){ echo "<span style='color:red'>Cancelled</span>"; }
                                 if($fetch->approvestatus=='3'){ echo "<span style='color:red'>Returned</span>"; } 
                                 if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ echo "<span style='color:green'>Completed</span>"; }
                                 if($fetch->approvestatus=='6'){ echo "<span style='color:orange'>Pending Return</span>"; }
                                 if($fetch->approvestatus=='7'){ echo "<span style='color:orange'>Pending Cancel</span>"; }?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Received Status: </label>
                              <?php //echo $fetch->rcvdby;
                                 if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted</span>"; }?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label>Attachment: </label>
                              <ul>
                                 <?php
                                    $img_data = mysqli_query($con,"SELECT * FROM `chq_entry_imgdtls` WHERE `chqenty_id` = '$fetch->id'");
                                    $i = 1;
                                    if(mysqli_num_rows($img_data)>0)
                                    {
                                      while ($fetch_data = mysqli_fetch_object($img_data)) 
                                      {
                                        if($fetch_data->attach_img!='')
                                        { 
                                        ?>
                                 <li>
                                    <a data-toggle="modal" data-target="#fstapvlExampleModal<?php echo $fetch_data->id;?>"> <?php echo $fetch_data->attach_img; ?></a>
                                 </li>
                                 <!-- Modal start Approval-->
                                 <div class="modal fade" id="fstapvlExampleModal<?php echo $fetch_data->id;?>" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                       <div class="modal-content">
                                          <div class="modal-header">
                                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                             <span aria-hidden="true">&times;</span>
                                             </button>
                                             <h5 class="modal-title"><b style="text-align: center;">Attachment</b></h5>
                                          </div>
                                          <!-- <div class="modal-body">
                                             <div class="text-center">
                                               <img src="<?php //echo 'images/cheque_enty_attachmt/'.$fetch_data->attach_img; ?>" class="rounded mx-auto d-block" height="220px" width="220px">
                                             </div>
                                             </div> -->
                                          <div class="modal-body">
                                             <embed src="images/cheque_enty_attachmt/<?php echo $fetch_data->attach_img; ?>" style="width:500px; height:500px;">
                                             <a href="dwnload_filecheque.php?download_file=<?php echo $fetch_data->attach_img; ?>">Download</a> 
                                          </div>
                                          <!-- <div class="modal-footer">
                                             <a href="download_chqimg.php?id=<?php //echo $fetch_data->id;?>&&download_fil_id=images/cheque_enty_attachmt/<?php //echo $fetch_data->attach_img;?>">
                                             <span class="btn btn-primary">Download</span></a>
                                             </div> -->
                                          <div class="modal-footer">
                                             <input type="button" id="btnClosePopup" value="Close" class="btn btn-danger" data-dismiss="modal">
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <!-- Modal end-->
                                 <?php 
                                    $i++;
                                    
                                    }
                                    } 
                                    }
                                    ?>
                              </ul>
                           </div>
                        </div>
                     </div>
                     <!-- input here -->
                     <?php 
                        if($fetch->approvestatus!='0'){
                        ?>
                     <frameset>
                        <legend>
                           <h5><b>Cheque Entry Approval Status Info:-</b></h5>
                        </legend>
                        <table class="table table-bordered" width="100%">
                           <tr>
                              <th width="25%" style="background-color: #85929E;color: white;">Date :</th>
                              <th width="25%" style="background-color: #85929E;color: white;">
                                 Approval Stage Status :
                              </th>
                              <th width="25%" style="background-color: #85929E;color: white;">Approved By:</th>
                              <th width="25%" style="background-color: #85929E;color: white;">Message :</th>
                           </tr>
                           <?php                     
                              $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` from chq_issue_aprvl x,mstr_emp y WHERE x.`chq_issue_id`='$id' and y.`id`=x.`aprvr_id` order by x.id desc");
                              $cnt=mysqli_num_rows($sqlquery);
                              if($cnt>0){
                                while($data=mysqli_fetch_object($sqlquery)){ ?>
                           <tr>
                              <td><?php echo $data->updated_on; ?></td>
                              <td>
                                 <?php
                                    if($data->aprvr_stg=='0' ){ echo "Pending"; } if($data->aprvr_stg=='1' ){ echo "Live"; } if($data->aprvr_stg=='2'){ echo "Cancelled"; } if($data->aprvr_stg=='3'){ echo "Returned"; } if($data->aprvr_stg=='5'){ echo "Recheck"; }
                                    if($data->aprvr_stg=='6'){ echo "Pending Return"; }
                                    if($data->aprvr_stg=='7'){ echo "Pending Cancel"; }
                                    if($data->aprvr_stg=='8'){ echo "Cancel Approval Rejected"; }
                                    if($data->aprvr_stg=='9'){ echo "Return Approval Rejected"; }  ?>
                              </td>
                              <td> <?php  echo $data->fullname; ?></td>
                              <td><?php echo $data->msg; ?></td>
                              <!-- new -->
                           </tr>
                           <?php 
                              }
                              }else{ ?>
                           <tr>
                              <th colspan="4"  class="text-center"> No Records Found...</th>
                           </tr>
                           <?php } ?>
                        </table>
                     </frameset>
                     <?php }?>
                     <!-- Approval only for live System Start here -->
                     <div>
                        <?php
                           $finhdid = array("43");
                           if(in_array($_SESSION['ERP_SESS_ID'], $finhdid)){
                               if($fetch->approvestatus=='0'){ ?>
                        <fieldset>
                           <legend>
                              <h5><b>Update Cheque Entry Status:</b></h5>
                           </legend>
                           <!-- new work -->
                           <div class="row">
                              <form method="POST">
                                 <div class="col-lg-10">
                                    <div class="form-group">
                                       <label for="reason">Reason :</label>
                                       <textarea class="form-control" style="resize: none;" name="reason" id="reason" placeholder="Mention the Reason of Approval/ Recheck"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-2" style="padding-top:40px;">
                                    <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer)?>">
                                    <input type="submit" name="apprechksubmit" id="apprechksubmit" value="Approve" class="btn btn-success" style="margin-right:15px;float: right;" onclick="return loadinput('1')">
                                    <input type="submit" name="apprechksubmit" id="apprechksubmit" value="Recheck" class="btn btn-danger" style="margin-right:15px;float: right;" onclick="return loadinput('5')">
                                    <input type="hidden" name="msg" id="msg" value="">
                                    <input type="hidden" name="aprvr_stg" id="aprvr_stg" value="1">
                                 </div>
                              </form>
                           </div>
                           <div class="row" id="errordiv" style="display: none;padding-left:20px;">
                              <strong style="color:red;" id="errormsg"></strong>
                           </div>
                           <!-- new work -->
                        </fieldset>
                        <?php }
                           if($fetch->approvestatus=='6' ||  $fetch->approvestatus=='7'){
                               if($fetch->approvestatus=='6')$btnname="Pending Return";
                               else if($fetch->approvestatus=='7')$btnname="Pending Cancel";
                               ?>
                        <fieldset>
                           <legend>
                              <h5><b>Update Cheque Entry Status:</b></h5>
                           </legend>
                           <!-- new work -->
                           <div class="row">
                              <form method="POST">
                                 <div class="col-lg-10">
                                    <div class="form-group">
                                       <label for="reason">Reason :</label>
                                       <textarea class="form-control" style="resize: none;" rows="3" name="reason3" id="reason3" placeholder="Mention the Reason of Approval/ Cancel"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-2" style="padding-top:20px;">
                                    <input type="submit" name="scndcncl_btn" id="scndcncl_btn" value="Reject" class="btn btn-danger" style="margin-right:15px;float: right;margin-bottom:5px;" onclick="return loadinput3()">
                                    <input type="submit" name="scndapvl_btn" id="scndapvl_btn" value="Approve" class="btn btn-success" style="margin-right:15px;float: right;" onclick="return loadinput3()">
                                 </div>
                              </form>
                           </div>
                           <div class="row" id="errordiv3" style="display: none;padding-left:20px;">
                              <strong style="color:red;" id="errormsg3"></strong>
                           </div>
                           <!-- new work -->
                        </fieldset>
                        <?php }   
                           } ?>
                     </div>
                     <!-- Approval only for live System end here -->
                     <!-- Approval System Start here -->
                     <div>
                        <?php
                           //  $thissesnid=0;
                           //  $sesnid=$_SESSION['ERP_SESS_ID'];
                           // // $finhdid = array("13","8","216");  
                           //  $finhdid = array("43","87","20");  // Financial Dept Approval IDs
                           //  /*   umesh chandra rout=13  rohit malik=8     43=samarendra sangram sir   */
                           //  if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                           //    $thissesnid=$sesnid;
                           //  }
                            //$aprvlstg=$fetch->approvestatus;
                            //$created_by=$fetch->created_by; //rcvdby
                            //$rcvdby=$fetch->rcvdby;
                            //$sessionid=$_SESSION['ERP_SESS_ID'];    //
                            if($_GET['view'] =='vdata'){
                           
                                ///if( $sessionid == $fetch->created_by && ($fetch->approvestatus == '6' || $fetch->approvestatus == '5' ) ){
                                if($sessionid == $fetch->created_by && $fetch->approvestatus == '1' && $fetch->validupto >= $pdate && $fetch->pay_approval_stat != '2'){ ?>
                        <!-- <form name="form" method="POST" class="forms-sample"> -->
                        <fieldset>
                           <legend>
                              <h5><b>Update Cheque Entry Status:-</b></h5>
                           </legend>
                           <!-- new work -->
                           <div class="row">
                              <form method="POST">
                                 <div class="col-lg-10">
                                    <div class="form-group">
                                       <label for="reason2">Reason :</label>
                                       <textarea class="form-control" style="resize: none;" name="reason2" id="reason2" placeholder="Mention the Reason for Cancel/ Return"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-2" style="padding-top:40px;">
                                    <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer)?>">
                                    <input type="submit" name="retcansubmit" id="retcansubmit" value="Cancel" class="btn btn-danger" style="margin-right:15px;float: right;" onclick="return loadinput2('7')">
                                    <?php if($fetch->recvdstatus==1 || $fetch->recvdstatus==2){ ?>
                                    <input type="submit" name="retcansubmit" id="retcansubmit" value="Return" class="btn btn-warning" style="margin-right:15px;float: right;" onclick="return loadinput2('6')">
                                    <?php } ?>
                                    <input type="hidden" name="msg2" id="msg2" value="">
                                    <input type="hidden" name="aprvr_stg2" id="aprvr_stg2" value="1">
                                 </div>
                              </form>
                           </div>
                           <div class="row" id="errordiv2" style="display: none;padding-left:20px;">
                              <strong style="color:red;" id="errormsg2"></strong>
                           </div>
                           <!-- new work -->
                        </fieldset>
                        <!-- </form> -->
                        <?php }
                           } ?>
                     </div>
                     <!-- Received BY Start here -->
                     <?php   
                        //$sessionid=$_SESSION['ERP_SESS_ID'];
                        if($_GET['view'] =='addata'){
                        
                          if(($fetch->approvestatus=='1' && $fetch->created_by==$sessionid  && $fetch->validupto >= $pdate && $fetch->rcvdby==0 || $fetch->rcvdby!='0')){ ?>
                     <div>
                        <fieldset>
                           <legend>
                              <h5><?php if($fetch->rcvdby!=0){ echo "Update"; }else{ echo "Add"; } ?> Cheque Entry Receiver Status:</h5>
                           </legend>
                           <div class="col-lg-12">
                              <form name="form" method="POST" class="forms-sample">
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="ltr_ctg_nm">Received By :</label>  
                                       <select id="recvdby" name="recvdby" class="form-control">
                                          <?php
                                             // if($fetch->rcvdby!=0){
                                             //   $reqnoqry=mysqli_query($con,"SELECT * FROM mstr_emp where status='1' and id='$fetch->rcvdby'");
                                             //   $data=mysqli_fetch_object($reqnoqry);
                                             //     echo "<option value='".$fetch->rcvdby."'>".$data->fullname."</option>";
                                             // }
                                             $reqnoqry=mysqli_query($con,"SELECT * FROM mstr_emp where status='1'");
                                             $reqnocnt=mysqli_num_rows($reqnoqry);
                                             if($reqnocnt>1)
                                             {
                                               $selected = "selected";
                                               echo "<option value=''>--Select Received By--</option>";
                                               while($data=mysqli_fetch_object($reqnoqry))
                                               {
                                                 if($fetch->rcvdby!=0){
                                                 ?>
                                          <option value="<?php echo $data->id; ?>" <?php if($fetch->rcvdby == $data->id){ echo $selected;} ?> ><?php echo $data->fullname; ?></option>
                                          <?php
                                             }
                                             else{
                                             echo "<option value='".$data->id."'>".$data->fullname."</option>";  
                                             }  
                                             }
                                             }else{
                                             echo "<option>No Records Found</option>";
                                             } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <input type="submit" name="revcadd" id="submit" value="<?php if($fetch->rcvdby!=0){ echo "Update"; }else{ echo "ADD"; } ?>" class="btn btn-success" style="margin-top:20px">
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </fieldset>
                     </div>
                     <?php
                        }
                        } ?>
                     <!-- Received BY Ends  here -->
                  </div>
                  <!-- /.panel -->
               </div>
               <!--// Body Ends Here -->
            </div>
          </section>
         </div>
      <!-- /#page-wrapper -->
      <script type="text/javascript">
        $(function(){    
            $("#recvdby").chosen();
            $("#apsts").chosen();
            $("#apvlvsts").chosen();
        })
      </script>
      <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- ############################################### -->
    <script type="text/javascript">
        function loadinput(aprvr_stg){
            var reason=$("#reason").val();
            var msg='';            
            if(reason==""){
                $("#errormsg").text("! Reason is Mandatory");
                $("#errordiv").show().delay(5000).fadeOut();
                return false;
            }else{
                if(aprvr_stg==1){
                    msg="Cheque Live ... ";
                }else if(aprvr_stg==5){
                    msg="Cheque Recheck ... ";
                }
                $("#aprvr_stg").val(aprvr_stg);
                $("#msg").val(msg);
                return true;
            }

        }
        function loadinput2(aprvr_stg){
            var reason=$("#reason2").val();
            var msg='';            
            if(reason==""){
                $("#errormsg2").text("! Reason is Mandatory");
                $("#errordiv2").show().delay(5000).fadeOut();
                return false;
            }else{
                if(aprvr_stg==7){
                    msg="Cheque Cancelled ... ";
                }else if(aprvr_stg==6){
                    msg="Cheque Returned ... ";
                }
                $("#aprvr_stg2").val(aprvr_stg);
                $("#msg2").val(msg);
                return true;
            }

        }
        function loadinput3(){
            var reason=$("#reason3").val();
            if(reason==""){
                $("#errormsg3").text("! Reason is Mandatory");
                $("#errordiv3").show().delay(5000).fadeOut();
                return false;
            }else{
                return true;
            }

        }
    </script>
    <!-- Metis Menu Plugin JavaScript -->
    <script>
      $(document).ready(function(){
        $('#cancel<?php echo $fetch->id;?>').on('click', function(){
           $('#cancel1<?php echo $fetch->id;?>').toggle('show');
        });
        $('#retrn<?php echo $fetch->id;?>').on('click', function(){
          $('#retrn1<?php echo $fetch->id;?>').toggle('show');
        });
        $('#apvl<?php echo $fetch->id;?>').click(function(){
          $('#apvl1<?php echo $fetch->id;?>').toggle('show');  
        });
        $('#rechek<?php echo $fetch->id;?>').click(function(){
          $('#rechek1<?php echo $fetch->id;?>').toggle('show');  
        });
        $('#scndapvl<?php echo $fetch->id;?>').click(function(){
          $('#scndapvl1<?php echo $fetch->id;?>').toggle('show');  
        });
        $('#scndcncl<?php echo $fetch->id;?>').click(function(){
          $('#scndcncl1<?php echo $fetch->id;?>').toggle('show');  
        });
      });
    </script>
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
  </body>
</html>
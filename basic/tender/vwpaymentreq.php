<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
  ?>
<!--  This is For Payment Approval...... -->
 <?php
 $id = $_GET['t_id'];
  if(isset($_POST['usrsbmt'])){
   
    $requno= mysqli_real_escape_string($con, $_POST['requno']);
    $tdate= $_POST['tdate'];
    $tndno= mysqli_real_escape_string($con, $_POST['tndno']);
    $sumval= mysqli_real_escape_string($con, $_POST['sumval']);
    $created_by= $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
   

    $insquery = "INSERT INTO `tend_payment_request` (`bid_id`,`tdate`,`tenderno`,`request_no`,`sumval`,`created_by`,`create_on`,`pay_approval_stg`,`status`) VALUES ('$id','$tdate','$tndno','$requno','$sumval','$created_by','$created_on','2','1')";

    $sql = mysqli_query($con, $insquery);
    if($sql){


   $msg = "<p style='color:#1578a5;'><strong>Payment Request added successfully</strong></p>";

    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Payment Request can't be added </strong></p>";
    }

    } 
    elseif(isset($_POST['usrsbmth'])){
    $scdquery=mysqli_query($con,  "SELECT * FROM `tend_payment_request` WHERE bid_id=$id");
   $fthscd = mysqli_fetch_object($scdquery);
   $tbl_id=$fthscd->id;
   $upd= mysqli_query($con, "UPDATE tend_payment_request SET `pay_approval_stg`='3' WHERE id =$tbl_id");
if($upd){
   $msg = "<p style='color:#1578a5;'><strong>Second Stage Approve</strong></p>"; 
  
    } 
     else{
         $msg = "<p style='color:#c40e0e;'><strong>Second stage Not Approve</strong></p>"; 
       }
    }
?>
<?php
   if(isset($_GET['emdtype'])){
    $id =$_GET['t_id'];
    $emdtype= $_GET['emdtype'];
   $slem=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
   $fetce=mysqli_fetch_object($slem);
     $req_id= $fetce->id;
     $tnum= $fetce->tenderno;
     $created_on = date('Y-m-d H:i:s');
    $insemd= "INSERT INTO `tend_payment_aprv_thrdstg`(`pay_id`, `t_id`, `t_num`, `payment_type`, `created_on`, `status`) VALUES ('$req_id','$id','$tnum','$emdtype','$created_on','1')";
     $sqlemd = mysqli_query($con, $insemd);
   
if($sqlemd){
       $slemm=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
   if(mysqli_num_rows($slemm) > 0)
     {
      $sclthstg= mysqli_query($con, "SELECT * FROM `tend_payment_aprv_thrdstg` WHERE `t_num`='$tnum' AND `pay_id`='$req_id'");
       $count_final = mysqli_num_rows($sclthstg);
       //echo $count_final;
       if($count_final == 4) {
    $upf= mysqli_query($con, "UPDATE `tend_payment_request` SET `pay_final_approval`='1' WHERE id =$req_id");
       }

     }
   $msg = "<p style='color:#1578a5;'><strong>EMD Approve</strong></p>"; 
  
    } 
     else{
         $msg = "<p style='color:#c40e0e;'><strong>EMD Not Approve</strong></p>"; 
       }
    }
    elseif (isset($_GET['doctype'])) {
        $id =$_GET['t_id'];
        $doctype= $_GET['doctype'];
      $sld=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
    $fetcd=mysqli_fetch_object($sld);
     $req_id= $fetcd->id;
     $tnum= $fetcd->tenderno;
     $created_on = date('Y-m-d H:i:s');
      $insdoc= "INSERT INTO `tend_payment_aprv_thrdstg`(`pay_id`, `t_id`, `t_num`, `payment_type`, `created_on`, `status`) VALUES ('$req_id','$id','$tnum','$doctype','$created_on','1')";
     $sqldoc = mysqli_query($con, $insdoc);
   
if($sqldoc){
   if(mysqli_num_rows($sld) > 0)
     {
      $sclthstg= mysqli_query($con, "SELECT * FROM `tend_payment_aprv_thrdstg` WHERE `t_num`='$tnum' AND `pay_id`='$req_id'");
       $count_final = mysqli_num_rows($sclthstg);
       if($count_final == 4) {
    $upf= mysqli_query($con, "UPDATE `tend_payment_request` SET `pay_final_approval`='1' WHERE id =$req_id");
       }

     }
   $msg = "<p style='color:#1578a5;'><strong>Document fee Approve</strong></p>"; 
  
    } 
     else{
         $msg = "<p style='color:#c40e0e;'><strong>Document Not Approve</strong></p>"; 
       }
    }
     elseif (isset($_GET['prctype'])) {
     $id =$_GET['t_id'];
    $prctype= $_GET['prctype'];
    $slp=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
    $fetcp=mysqli_fetch_object($slp);
     $req_id= $fetcp->id;
     $tnum= $fetcp->tenderno;
      $created_on = date('Y-m-d H:i:s');
      $insprcc= "INSERT INTO `tend_payment_aprv_thrdstg`(`pay_id`, `t_id`, `t_num`, `payment_type`, `created_on`, `status`) VALUES ('$req_id','$id','$tnum','$prctype','$created_on','1')";
      
     $sqlprc = mysqli_query($con, $insprcc);
   
if($sqlprc){

   if(mysqli_num_rows($slp) > 0)
     {
      $sclthstg= mysqli_query($con, "SELECT * FROM `tend_payment_aprv_thrdstg` WHERE `t_num`='$tnum' AND `pay_id`='$req_id'");
       $count_final = mysqli_num_rows($sclthstg);
       if($count_final == 4) {
    $upf= mysqli_query($con, "UPDATE `tend_payment_request` SET `pay_final_approval`='1' WHERE id =$req_id");
     
       }

     }
   $msg = "<p style='color:#1578a5;'><strong>Processing fee Approve</strong></p>"; 
  
    } 
     else{
         $msg = "<p style='color:#c40e0e;'><strong>Processing Fee Not Approve</strong></p>"; 
       }
    }
     elseif (isset($_GET['regtype'])) { 
      $id =$_GET['t_id'];
     $regtype= $_GET['regtype'];
    $slr=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
    $fetcr=mysqli_fetch_object($slr);
     $req_id= $fetcr->id;
     $tnum= $fetcr->tenderno;
     $created_on = date('Y-m-d H:i:s');
      $insregg= "INSERT INTO `tend_payment_aprv_thrdstg`(`pay_id`, `t_id`, `t_num`, `payment_type`, `created_on`, `status`) VALUES ('$req_id','$id','$tnum','$regtype','$created_on','1')";
     $sqlregg = mysqli_query($con, $insregg);
   
if($sqlregg){

     
      if(mysqli_num_rows($slr) > 0)
     {
      $sclthstg= mysqli_query($con, "SELECT * FROM `tend_payment_aprv_thrdstg` WHERE `t_num`='$tnum' AND `pay_id`='$req_id'");
       $count_final = mysqli_num_rows($sclthstg);
       if($count_final == 4) {
    $upf= mysqli_query($con, "UPDATE `tend_payment_request` SET `pay_final_approval`='1' WHERE id =$req_id");
    
       }

     }
   $msg = "<p style='color:#1578a5;'><strong>Registration fee Approve</strong></p>";          
    } 
     else{
         $msg = "<p style='color:#c40e0e;'><strong>Registration Not Approve</strong></p>"; 
       }
    }

 ?>
<!--  End Of The Payment Approval -->

<!-- This is for Reject -->
<?php 
  if(isset($_POST['rejecth'])){
     $rej_id=mysqli_real_escape_string($con, $_POST['req_id']);
      $tnum= mysqli_real_escape_string($con, $_POST['tnum']);
     $rejup=  mysqli_query($con, "DELETE FROM `tend_payment_request` WHERE `tenderno`='$tnum' AND `id`='$rej_id'");
     if($rejup){

       $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Has Been Rejected</p>";
     } else{

       $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Can Not Be Rejected</p>";
     }

  }
?>
<?php 
  if(isset($_GET['emdrtype'])){
   $id =$_GET['t_id'];
    $slremj=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
    $fetcrej=mysqli_fetch_object($slremj);
     $emdrej_id= $fetcrej->id;
     $tnum= $fetcrej->tenderno;
     $rejemd=  mysqli_query($con, "DELETE FROM `tend_payment_aprv_thrdstg` WHERE `t_num`='$tnum' AND `pay_id`='$emdrej_id'");
     if ($rejemd) {
          $rejup=  mysqli_query($con, "DELETE FROM `tend_payment_request` WHERE `tenderno`='$tnum' AND `id`='$emdrej_id'");
          $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Has Been Rejected</p>";

     }
     else{
        $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Can not Be Rejected</p>";
     }
  
  }
  elseif(isset($_GET['rejecdoc'])) {
     $id =$_GET['t_id'];
    $slrej=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
    $fetcrj=mysqli_fetch_object($slrej);
     $docrej_id= $fetcrj->id;
     $tnum= $fetcrj->tenderno;
     $rejdoc=  mysqli_query($con, "DELETE FROM `tend_payment_aprv_thrdstg` WHERE `t_num`='$tnum' AND `pay_id`='$docrej_id'");
     if ($rejdoc) {
           $rejup=  mysqli_query($con, "DELETE FROM `tend_payment_request` WHERE `tenderno`='$tnum' AND `id`='$docrej_id'");
          $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Has Been Rejected</p>";

     }
     else{
        $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Can not Be Rejected</p>";
     }
  }
  elseif(isset($_GET['rejecprc'])) {
     $id =$_GET['t_id'];
    $slrpj=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
    $fetcpj=mysqli_fetch_object($slrpj);
     $prcrej_id= $fetcpj->id;
     $tnum= $fetcpj->tenderno;
     $rejprc=  mysqli_query($con, "DELETE FROM `tend_payment_aprv_thrdstg` WHERE `t_num`='$tnum' AND `pay_id`='$prcrej_id'");
     if ($rejprc) {
           $rejup=  mysqli_query($con, "DELETE FROM `tend_payment_request` WHERE `tenderno`='$tnum' AND `id`='$prcrej_id'");
          $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Has Been Rejected</p>";

     }
     else{
        $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Can not Be Rejected</p>";
     }
  }
  elseif(isset($_GET['rejecreg'])) {
      $id =$_GET['t_id'];
     $slrrj=mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$id'");
     $fetcrj=mysqli_fetch_object($slrrj);
     $regrej_id= $fetcrj->id;
     $tnum= $fetcrj->tenderno;
     $rejemd=  mysqli_query($con, "DELETE FROM `tend_payment_aprv_thrdstg` WHERE `t_num`='$tnum' AND `pay_id`='$regrej_id'");
    
     if ($rejemd) {
          $rejup=  mysqli_query($con, "DELETE FROM `tend_payment_request` WHERE `tenderno`='$tnum' AND `id`='$regrej_id'");
        
          $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Has Been Rejected</p>";

     }
     else{
        $msg = "<p style='color: #e8304af5; font-weight: bold;'>Payment Request Can not Be Rejected</p>";
     }
  }

?>
 <!-- End Of the Reject -->
 
 <!-- This is For Message -->
<?php 
if(isset($_POST['submone'])){
 $id= $_GET['t_id'];
 $msg_id= $_POST['msg_id'];
 $tndno_msg= mysqli_real_escape_string($con, $_POST['tndno_msg']);
 $msgone= mysqli_real_escape_string($con, $_POST['msgone']);
 $msg_by=  $_SESSION['ERP_SESS_ID'];
 $created_on = date('Y-m-d H:i:s');
 $insqueryone = "INSERT INTO `tend_payment_request_msg` (`t_id`, `t_tendernum`, `msg_id`, `p_message`, `pmsg_by`, `created_on`, `status`) VALUES ('$id','$tndno_msg', '$msg_id', '$msgone', '$msg_by', '$created_on', '1')";
 
 $sqlone = mysqli_query($con, $insqueryone);
 if($sqlone){

$msg = "<p style='color:#1578a5;'><strong>EMD message added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>EMD message can't be added </strong></p>";
    }

}
?>
<?php 

if(isset($_POST['submtwo'])){
 $id= $_GET['t_id'];
 $msg_id= $_POST['msg_id'];
 $tndno_msg= mysqli_real_escape_string($con, $_POST['tndno_msg']);
 $msgtwo= mysqli_real_escape_string($con, $_POST['msgtwo']);
 $msg_by=  $_SESSION['ERP_SESS_ID'];
 $created_on = date('Y-m-d H:i:s');
 $insquerytwo = "INSERT INTO `tend_payment_request_msg` (`t_id`, `t_tendernum`, `msg_id`, `p_message`, `pmsg_by`, `created_on`, `status`) VALUES ('$id','$tndno_msg', '$msg_id', '$msgtwo', '$msg_by', '$created_on', '1')";

 $sqltwo = mysqli_query($con, $insquerytwo);
if($sqltwo){

$msg = "<p style='color:#1578a5;'><strong>Document message added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Document message can't be added </strong></p>";
    }

}
 ?>
 <?php 

if(isset($_POST['submthree'])){
 $id= $_GET['t_id'];
 $msg_id= $_POST['msg_id'];
 $tndno_msg= mysqli_real_escape_string($con, $_POST['tndno_msg']);
 $msgthree= mysqli_real_escape_string($con, $_POST['msgthree']);
 $msg_by=  $_SESSION['ERP_SESS_ID'];
 $created_on = date('Y-m-d H:i:s');
 $insqueryt = "INSERT INTO `tend_payment_request_msg` (`t_id`, `t_tendernum`, `msg_id`, `p_message`, `pmsg_by`, `created_on`, `status`) VALUES ('$id','$tndno_msg', '$msg_id', '$msgthree', '$msg_by', '$created_on', '1')";
 
 $sqlt = mysqli_query($con, $insqueryt);
if($sqlt){

$msg = "<p style='color:#1578a5;'><strong>Processing message added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Processing  message can't be added </strong></p>";
    }

}
 ?>
 <?php 
if(isset($_POST['submfour'])){
 $id= $_GET['t_id'];
 $msg_id= $_POST['msg_id'];
 $tndno_msg= mysqli_real_escape_string($con, $_POST['tndno_msg']);
 $msgfour= mysqli_real_escape_string($con, $_POST['msgfour']);
 $msg_by=  $_SESSION['ERP_SESS_ID'];
 $created_on = date('Y-m-d H:i:s');
 $insqueryf = "INSERT INTO `tend_payment_request_msg` (`t_id`, `t_tendernum`, `msg_id`, `p_message`, `pmsg_by`, `created_on`, `status`) VALUES ('$id','$tndno_msg', '$msg_id', '$msgfour', '$msg_by', '$created_on', '1')";
 
 $sqlf = mysqli_query($con, $insqueryf);
if($sqlf){

$msg = "<p style='color:#1578a5;'><strong>Registration message added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Registration message can't be added </strong></p>";
    }

}
 ?>
<!--  End The Message -->

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>View Payment Details: Suryam Group</title>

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
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> -->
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
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>
 <script type="text/javascript">
      $(document).ready(function() {
        getTotald();
      });
      function getTotald()
      {
        //alert('hi');
        var diftol=0 ;
        $( ".tol" ).each(function() {

               diftol += Number($( this ).text());
               //alert ('diftol');
            });
        $('#sumval').val(diftol.toFixed(2));
      }
    </script>
    
 
  </head>

  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
           
      <?php require_once('../header.php'); // include Header Portion ?>
             
      <?php require_once('../menu.php'); // include Menu Portion ?>
          
      </nav>
                 <?php   
            $id=$_GET['t_id'];
            $sql_fetch = mysqli_query($con,"SELECT x.* FROM `tend_techbid` x  WHERE x.`status`='1' AND x.`id`=".$id);
    
            $fetch = mysqli_fetch_object($sql_fetch);
          ?>
          <?php
        
          $sqlreq= mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `tenderno`='$fetch->tndrnum' AND `bid_id`='$fetch->id'");  
             $fetchreq= mysqli_fetch_object($sqlreq);
           
           ?>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Payment Details</h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
        <span style="float:right;">
           <button onClick='javascript:location.href="tend_paymentreq.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
        </span>
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
       
        <form name="form" method="post" id="main-form" class="forms-sample" enctype="multipart/form-data">
         
     
          <!-- START OF TENDER DETAILS -->
          <fieldset style="margin-left: 10px;">
            
             
         <div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Request No</label>
                         <input type="text" name="requno" id="requno" class="form-control" placeholder="Request No" value="<?php if(isset($fetchreq->request_no)){ echo $fetchreq->request_no;} else{ echo 'RQNO000'. $fetch->id ; } ?>"  autocomplete="off" readonly>
                      </div>
                    </div>
                  <div class="col-lg-4 col-md-6">
                     <div class="form-group">
                     <label for="tdate">Date</label>
                     <input type="text" name="tdate" id="tdate" class="form-control" placeholder="YYYY-MM-DD" value="<?php if(isset($fetchreq->tdate)){ echo $fetchreq->tdate;} else{echo date('Y-m-d');} ?>"  autocomplete="off" readonly>
                   </div>
                </div>
                    <div class="col-lg-4 col-md-6">
                     <div class="form-group">
                     <label for="tndno">Tender Number</label>
                     <input type="text" name="tndno" id="tndno" class="form-control" placeholder="Tender Number" value="<?php echo $fetch->tndrnum; ?>"  autocomplete="off" readonly>
                   </div>
                </div>
               </div>
               <div class="col-lg-12">
                 <div class="col-lg-3 col-md-6">
                     <div class="form-group">
                     <label for="tdept">Department</label>
                     <input type="text" name="tdept" id="tdept" class="form-control" placeholder="Department"
                      autocomplete="off" value="<?php 
                                         $dept=$fetch->tndorg;
                                          $sldeptqr= mysqli_query($con, "SELECT * FROM tend_department WHERE id=$dept");
                                          $fthdept = mysqli_fetch_object($sldeptqr);
                                          echo $fthdept->department; ?>" readonly>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6">
                     <div class="form-group">
                     <label for="ttstate">State</label>
                     <input type="text" name="ttstate" id="ttstate" class="form-control" placeholder="State"  value="<?php  $serstate= $fetch->state;
                                          $slstate= mysqli_query($con, "SELECT * FROM tend_state WHERE id=$serstate");
                                          $ftchstate= mysqli_fetch_object($slstate);
                                          echo $ftchstate->sname; ?>" autocomplete="off" readonly>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6">
                     <div class="form-group">
                     <label for="ldateo">Last Date Online</label>
                     <input type="text" name="ldateo" id="ldateo" class="form-control" placeholder="YYYY-MM-DD" value="<?php echo $fetch->onlstdt; ?>"  autocomplete="off" readonly>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6">
                     <div class="form-group">
                     <label for="ldateof">Last Date Offline</label>
                     <input type="text" name="ldateof" id="ldateof" class="form-control" placeholder="YYYY-MM-DD" value="<?php echo $fetch->offlstdt; ?>"  autocomplete="off" readonly>
                   </div>
                </div>
               </div>
               <table class="table table-bordered">
                <input type="hidden" name="req_id" id="req_id" value="<?php if(isset($fetchreq->id)){ echo $fetchreq->id; } ?>">
                <input type="hidden" name="tnum" id="tnum" value="<?php if(isset($fetchreq->tenderno)){ echo $fetchreq->tenderno; } ?>">
                 <thead>
                  <tr style="color: #900c09;">
                   <th>Type Of Fee</th>
                   <th>Amount</th>
                   <th>Shape</th>
                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <th>Details</th>
                 <?php } ?>
                   <th>Status</th>
                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <th>Action</th>
                 <?php } ?>
                 </tr>
                 </thead>
                 <tbody>
                  <tr>
                   <td><b>EMD</b></td>
                   <td><span class="tol" name="emdv" id="emdv"><?php echo $fetch->emdvle; ?></span></td>
                   <td><?php echo $fetch->emdshp; ?></td>
                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td><button type="button" id="abc<?php echo $fetch->id; ?>" class="btn btn-info mr-2">Click</button>
                   </td>
                 <?php } ?>
                   <td>
                    <?php 
                    if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg =='' ){
                    echo "Coordinator";
                   }
                   elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==2) {
                     echo "Team Lead";
                    } 
                    elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==3)
                    {
                      echo "Finance";
                    } 
                    
                     ?>
                       
                     </td>
                     <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td> 
                    <?php  
                    $id= $_GET['t_id'];
              $slh=mysqli_query($con, "SELECT * FROM `tend_payment_aprv_thrdstg` WHERE `payment_type`='1' AND `t_id`='$id'");
              $fetcpj=mysqli_fetch_object($slh); 
               $count_hd = mysqli_num_rows($slh);
               
              if($count_hd == 0){?>
                    <a href="vwpaymentreq.php?t_id=<?php echo $fetchreq->bid_id; ?>&emdrtype=1" class="btn btn-danger btn-xs" name="rejecemd" id="rejecemd">Reject</a>
                    <a href="vwpaymentreq.php?t_id=<?php echo $fetchreq->bid_id; ?>&emdtype=1" class="btn btn-success btn-xs" name="emdusrs" id="emdusrs">Approve</a>        
                   </td> 
                 <?php } } ?>
                 </tr>

                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                      <tr>
                      <td colspan="7">
                        <div id="msgemd<?php echo $fetch->id; ?>"  style="display: none;">
                          <form method="post" class="forms-sample">
                            <div class="row">

                              <input type="hidden"  name="msg_id" id="msg_id" value="1">
                              <input type="hidden"  name="tndno_msg" id="tndno_msg" value="<?php echo $fetch->tndrnum; ?>">
                              <div class="col-lg-8">
                                <div class="form-group">
                                  <label for="msgone" style="color: #de140e;">Message</label>
                                  <?php
                             $sqlemd= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='1' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                          
                             $fetchemd= mysqli_fetch_object($sqlemd);
                             //echo $fetchemd;
                             ?>
                               <textarea class="form-control"  name="msgone" id="msgone" rows="3" style="resize: none;" required value="" placeholder="Write A Message"><?php if(isset($fetchemd->p_message)){ echo $fetchemd->p_message;}  ?></textarea>
                                </div> 
                              </div> 
                              <div class="col-lg-4">
                                <input type="submit" name="submone" id="submone" value="Update" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;">
                              </div>
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>
                 <?php } ?>
                  <tr>
                   <td><b>Document Fee</b></td>
                   <td><span class="tol" name="docv" id="docv"><?php echo $fetch->docfee; ?></span></td>
                   <td><?php echo $fetch->docshp; ?></td>
                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td><button type="button" id="docb<?php echo $fetch->id; ?>" class="btn btn-info mr-2">Click</button>
                </td>
                <?php } ?>
                   <td><?php   
                   if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg =='' ){
                    echo "Coordinator";
                   }
                   elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==2) {
                     echo "Team Lead";
                    } 
                    elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==3)
                    {
                      echo "Finance";
                    } 
                    
                     ?></td>
                     <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td>
                    <?php  
                    $id= $_GET['t_id'];
                $slh=mysqli_query($con, "SELECT * FROM `tend_payment_aprv_thrdstg` WHERE `payment_type`='2' AND `t_id`='$id'");
              $fetcpj=mysqli_fetch_object($slh); 
               $count_hd = mysqli_num_rows($slh);
              if($count_hd == 0){?>
                    <a href="vwpaymentreq.php?t_id=<?php echo $fetch->id; ?>&rejecdoc=2" class="btn btn-danger btn-xs" name="rejecdoc" id="rejecdoc">Reject</a>
                    <a href="vwpaymentreq.php?t_id=<?php echo $fetch->id; ?>&doctype=2" class="btn btn-success btn-xs" name="docusrs" id="docusrs">Approve</a>

                  </td> 
                 <?php } } ?>
                 </tr>

                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                    <tr>
                      <td colspan="7">
                        <div id="msgdoc<?php echo $fetch->id; ?>" style="display: none;">
                          <form method="post" class="forms-sample">
                            <div class="row">

                              <input type="hidden" name="msg_id" id="msg_id" value="2">
                              <input type="hidden" name="tndno_msg" id="tndno_msg" value="<?php echo $fetch->tndrnum; ?>">
                             <div class="col-lg-8">
                                <div class="form-group">
                                  <label for="msgone" style="color: #de140e;">Message</label>
                                  <?php
                             $sqldoc= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='2' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                          
                             $fetchdoc= mysqli_fetch_object($sqldoc);

                             ?>
                                  <textarea  class="form-control" name="msgtwo" id="msgtwo" rows="3" style="resize: none;" required placeholder="Write A Message"><?php if(isset($fetchdoc->p_message)){ echo $fetchdoc->p_message;}  ?></textarea>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <input type="submit" name="submtwo" id="submtwo" value="Update" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;">
                              </div>
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>
                 <?php } ?>
         
               <tr>
                   <td><b>Processing Fee</b></td>
                   <td><span class="tol" name="prcv" id="prcv"><?php echo $fetch->prcsfee; ?></span></td>
                   <td><?php echo $fetch->prcshp; ?></td>
                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td><button type="button" id="prcb<?php echo $fetch->id; ?>" class="btn btn-info mr-2">Click</button>
                   </td>
                 <?php } ?>
                   <td><?php
                     if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg =='' ){
                    echo "Coordinator";
                   }
                   elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==2) {
                     echo "Team Lead";
                    } 
                    elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==3)
                    {
                      echo "Finance";
                    } 
                    
                     ?></td>
                    
                    <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td>
           <?php 
           $id= $_GET['t_id'];
            $slh=mysqli_query($con, "SELECT * FROM `tend_payment_aprv_thrdstg` WHERE `payment_type`='3' AND `t_id`='$id'");
              $fetcpj=mysqli_fetch_object($slh); 
               $count_hd = mysqli_num_rows($slh);
               //echo $count_hd;
              if($count_hd == 0){
              ?>
                 
                   <a href="vwpaymentreq.php?t_id=<?php echo $fetch->id; ?>&rejecprc=3" class="btn btn-danger btn-xs" name="rejecprc" id="rejecprc">Reject</a>
                    <a href="vwpaymentreq.php?t_id=<?php echo $fetch->id; ?>&prctype=3" class="btn btn-success btn-xs" name="prcusrs" id="prcusrs">Approve</a>
                 <?php }  } ?>
                 </tr>

                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                  <tr>
                      <td colspan="7">
                        <div id="msgprc<?php echo $fetch->id; ?>" style="display: none;">
                          <form method="post" class="forms-sample">
                           
                            <div class="row">

                              <input type="hidden" name="msg_id" id="msg_id" value="3">
                              <input type="hidden" name="tndno_msg" id="tndno_msg" value="<?php echo $fetch->tndrnum; ?>">
                              <div class="col-lg-8">
                                <div class="form-group">
                                  <label for="msgone" style="color: #de140e;">Message</label>
                                   <?php
                             $sqlprc= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='3' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                          
                             $fetchprc= mysqli_fetch_object($sqlprc);

                             ?>
                                  <textarea class="form-control" name="msgthree" id="msgthree" rows="3" style="resize: none;" value="" required placeholder="Write A Message"><?php if(isset($fetchprc->p_message)){ echo $fetchprc->p_message;}  ?></textarea>
                                </div>
                              </div> 
                              <div class="col-lg-4">
                                <input type="submit" name="submthree" id="submthree" value="Update" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;">
                              </div>
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                <tr>
                   <td><b>Registration Fee</b></td>
                   <td><span class="tol" name="regv" id="regv"><?php echo $fetch->rgstfee; ?></span></td>
                   <td><?php echo $fetch->rgstshp; ?></td>
                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td><button type="button" id="regb<?php echo $fetch->id; ?>" class="btn btn-info mr-2">Click</button>
                   </td>
                 <?php } ?>
                   <td><?php  
                   if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg ==''){
                    echo "Coordinator";
                   }
                   elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==2) {
                     echo "Team Lead";
                    } 
                    elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==3)
                    {
                      echo "Finance";
                    } 
                     ?></td>
                     <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td>
                    <?php  $id= $_GET['t_id'];
                 $slh=mysqli_query($con, "SELECT * FROM `tend_payment_aprv_thrdstg` WHERE `payment_type`='4' AND `t_id`='$id'");
                $fetcpj=mysqli_fetch_object($slh); 
               $count_hd = mysqli_num_rows($slh);
               //echo $count_hd;
              if($count_hd == 0){?>
                     <a href="vwpaymentreq.php?t_id=<?php echo $fetch->id; ?>&rejecreg=4" class="btn btn-danger btn-xs" name="rejecreg" id="rejecreg">Reject</a>
                    <a href="vwpaymentreq.php?t_id=<?php echo $fetch->id; ?>&regtype=4" class="btn btn-success btn-xs" name="regusrs" id="regusrs">Approve</a>
                     </td> 
                 <?php } } ?>
                 </tr>

                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                       <tr>
                      <td colspan="7">
                        <div id="msgreg<?php echo $fetch->id; ?>" style="display: none;">
                          <form method="post" class="forms-sample">
                            <div class="row">

                              <input type="hidden" name="msg_id" id="msg_id" value="4">
                              <input type="hidden" name="tndno_msg" id="tndno_msg" value="<?php echo $fetch->tndrnum; ?>">
                             <div class="col-lg-8">
                                <div class="form-group">
                                <label for="msgfour" style="color: #de140e;">Message</label>
                                <?php
                             $sqlreg= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='4' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                          
                             $fetchreg= mysqli_fetch_object($sqlreg);

                             ?>
                                  <textarea class="form-control" name="msgfour" id="msgfour" rows="3" style="resize: none;" required value="" placeholder="Write A Message"><?php if(isset($fetchreg->p_message)){ echo $fetchreg->p_message;}  ?></textarea>
                                </div>
                              </div> 
                              <div class="col-lg-4">
                                <input type="submit" name="submfour" id="submfour" value="Update" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;">
                              </div>
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>
            <?php } ?>
                     <tr>
                   <td><b>Total</b></td>
                   <td><span><input type="text" id="sumval" class="sumval" name="sumval" value="" autocomplete="off" readonly></span></td>
                   <td></td>
                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td></td>
                  <?php } ?>
                   <td></td>
                   <?php if(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){  ?>
                   <td></td> 
                 <?php } ?>
                 </tr>

                 </tbody>
               </table>
  
         
        </div>
   </div>

          </fieldset>
    <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#abc<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#msgemd<?php echo $fetch->id; ?>').toggle('show');  
                        });   
                      });
                 </script>
                   
        <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#docb<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#msgdoc<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
                   
         <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#prcb<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#msgprc<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
         <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#regb<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#msgreg<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
  

       <?php
       $bid=$fetch->bidengg;
     //echo $b= $_SESSION['ERP_SESS_ID']=='$bid';
       if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg ==''){ ?> 
         <?php if($_SESSION['ERP_SESS_ID']== $bid) { ?>
          <div class="col-lg-12">
      <input type="submit" form="main-form" name="usrsbmt" id="usrsbmt" value="Approve" class="btn btn-success mr-2" style="float:right;">

          </div>
        <?php } ?>
 
       <?php } elseif ($fetchreq->pay_approval_stg== 2) { ?>

        <?php if($_SESSION['ERP_SESS_ID']=='175') { ?>
       <div class="col-lg-12">
        <input type="submit" form="main-form" name="rejecth" id="rejecth" value="Reject" class="btn btn-danger mr-2" style="float:right;">
      <input type="submit" form="main-form" name="usrsbmth" id="usrsbmth" value="Approve" class="btn btn-success mr-2" style="float:right;">

          </div>
      <?php } ?>
   <?php  }  ?>
        </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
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

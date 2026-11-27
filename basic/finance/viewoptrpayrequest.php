<?php 
require_once('../auth.php');
require_once('../config.php');
setlocale(LC_MONETARY, 'en_IN');
$history="-1";

include "operator_payment/clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
?>

<?php
date_default_timezone_set("Asia/Calcutta");
  if(isset($_POST['aprvreq']) || isset($_POST['holdreq']) || isset($_POST['objreq']) || isset($_POST['rjctreq'])) // Add query
  { 
    $payreqid = $_GET['id'];
    $allpayreqid = $_GET['reqid'];
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $reqaprvstg = mysqli_real_escape_string($con, $_POST['reqaprvstg']);
    $ttlaprvstg = mysqli_real_escape_string($con, $_POST['ttlaprvstg']);
    $reqfor = mysqli_real_escape_string($con, $_POST['reqfor']);
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stat_msg_by`, `created_on`) VALUES ('$payreqid', '$allpayreqid', '$reqaprvlmsg', '$reqaprvstg', '$stat_msg_by', '$created_on')");
    
    if($sql)
    {
      if(isset($_POST['aprvreq']))
      {
        $newnxtstg = $reqaprvstg + 1;

        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage`='$reqaprvstg', `nxt_aprvl_stage`='$newnxtstg', `payreq_status`='2' WHERE `id`='$allpayreqid'");
        if($ttlaprvstg == $reqaprvstg)
        {
          if($reqfor == "Vendor"){
            $tds_cent = mysqli_real_escape_string($con, $_POST['tds_cent']);
            $tds_val = mysqli_real_escape_string($con, $_POST['tds_val']);
            $payable_amt = mysqli_real_escape_string($con, $_POST['payable_amt']);

            $fnlamtqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `tds_cent`='$tds_cent', `tds_val`='$tds_val', `payable_amt`='$payable_amt' WHERE `payreqid`='$payreqid'");
          }
          $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='3' WHERE `id`='$allpayreqid'");
        }

        if($_GET['types']=='pendings'){
          echo "<script>";
          echo "document.location='../approvals/pendingapprovals.php'";
          echo "</script>";
        }
        else{
          $msg = "Payment Request Has Been Approved";
        }
      }

      else if (isset($_POST['holdreq']))
      {
        $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `id`='$allpayreqid'");
        if($_GET['types']=='pendings'){
          echo"<script>";
          echo"document.location='../approvals/pendingapprovals.php'";
          echo"</script>";
        }
        else{
          $msg = "Payment Request Has Been Hold";
        }
      }

      else if (isset($_POST['objreq'])){
        $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='5' WHERE `id`='$allpayreqid'");

        if($_GET['types']=='pendings'){
          echo"<script>";
          echo"document.location='../approvals/pendingapprovals.php'";
          echo"</script>";
        }
        else{
          $msg = "Payment Request Has Been Objected";
        }
      }

      else if (isset($_POST['rjctreq'])){
        $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");
        if($_GET['types']=='pendings'){
          echo"<script>";
          echo"document.location='../approvals/pendingapprovals.php'";
          echo"</script>";
        }
        else{
          $msg = "Payment Request Has Been Rejected";
        }
      }
    }
    else{
      $msg = "Review Can Not Be Added Twice for The Same Stage Approval";
    }
  }
?>

<?php
date_default_timezone_set("Asia/Calcutta");
  if(isset($_POST['aprvpayreq']) || isset($_POST['rjctpayreq']))
  { 
    $preqid = $_GET['id'];
    $allpreqid = $_GET['reqid'];
    $holdobjmsg = mysqli_real_escape_string($con, $_POST['holdobjmsg']);
    $aprvstg = mysqli_real_escape_string($con, $_POST['aprvstg']);
    $msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $sqlqr = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stat_msg_by`, `created_on`) VALUES ('$preqid', '$allpreqid', '$holdobjmsg', '$aprvstg', '$msg_by', '$created_on')");

    if($sqlqr)
    {
      if($aprvstg == 1){
        $reqstatus = 1;
      } 
      else{
        $reqstatus = 2;
      }
      
      $updqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='$reqstatus' WHERE `id`='$allpreqid' AND `pay_request_id`='$preqid'");

      if($updqr){
        
        if($_GET['types']=='pendings'){
          echo"<script>";
          echo"document.location='../approvals/pendingapprovals.php'";
          echo"</script>";
        }
        else{
          $msg = "Payment Has Been Released";
        }
      }
      else{
        if($_GET['types']=='pendings'){
          echo"<script>";
          echo"document.location='../approvals/pendingapprovals.php'";
          echo"</script>";
        }
        else{
          $msg = "Payment Can't be released";
        }
      }
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>View Payment Request Details: Suryam Group</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <link href="../css/timeline.css" rel="stylesheet">
    <link href="../css/startmin.css" rel="stylesheet">
    <link href="../css/morris.css" rel="stylesheet">
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <script src="../js/clock.js" type="text/javascript"></script>

    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
      // Form Validation
      $(document).ready(function(){
        $("#aprvreq, #holdreq, #objreq, #rjctreq").click(function(){
          var reqaprvlmsg = $("#reqaprvlmsg").val();

          if(reqaprvlmsg ==''){
            $('#reqaprvlmsg').css("border","2px solid #ec1313");
            alert("Kindly provide your desired instructions or message");
            $('#reqaprvlmsg').focus();
            return false;
          }
          else {
            return true;
          }
        });
      });
    </script>

    <!-- Payable Amount Calculation -->
    <script type="text/javascript">
      function calc() {
        var ttl_tds = 0;
        var fnl_payamt = 0;

        var subprj_val = $("#spval").val();
        var reqamt = $("#reqamt").val();
        var tds_cent = $("#tds_cent").val();

        ttl_tds = ((reqamt * tds_cent)/100).toFixed(2);
        fnl_payamt = (reqamt - ttl_tds).toFixed(2);

        if (parseInt(fnl_payamt) > parseInt(reqamt)) {
          alert('Enter Valid TDS Deduction Percentage');
          $("#tds_cent").val('');
          $("#tds_val").val('');
          $("#payable_amt").val('');
        }
        else {
          $("#tds_val").val(ttl_tds);
          $("#payable_amt").val(fnl_payamt);
        }
      }
    </script>
    <!-- End of Payable Amount Calculation -->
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
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Payment Request Details</h3>
            </div>
          </div>
        </div>

        <div class="row well well-sm">
          <span style="float:right;">
            <button onClick='javascript:history.go(<?php if(isset($msg)) { echo '-2'; } else { echo $history; } ?>)' class="btn btn-default btn-xs">Back</button>
          </span>

          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

          <?php
          if(isset($_GET['id'])){
            $prid = $_GET['id'];
            
            $getpr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_request` x, `mstr_emp` y WHERE x.`reqbyid`=y.`id` AND x.`status`='1' AND x.`id`='$prid'");
            $fthpr = mysqli_fetch_object($getpr);

            $getDetails = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE pay_request_id='$prid' AND request_for='Operator'");
            $arrData = mysqli_fetch_object($getDetails);
          }?>

          <div class="row" style="margin: auto;">
            <fieldset>
              <legend><h5 style="color: #2bc59b;"> Details </h5></legend>

              <div class="row col-md-12">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Request Date: </label> <?php echo $fthpr->payreqdt; ?>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label>Request By: </label> <?php echo $fthpr->fullname; ?>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label>Employee Code of Request By: </label> <?php echo $fthpr->empcode; ?>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label>Payment Request For: </label> <?php echo $fthpr->payreqfor;?>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label>Created On: </label> <?php echo $fthpr->created_on; ?>
                  </div>
                </div>
              </div>
            </fieldset>

            <fieldset>
              <legend><h5 style="color: #2bc59b;"> Operator Payment Request Details </h5></legend>

              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label>Project Name : </label>
                    <?php
                    $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$arrData->sub_prj'");
                    $fthtrns = mysqli_fetch_object($prjqry);
                    echo $prjname = $fthtrns->spname;
                    ?>
                  </div>
                </div>

                <div class="col-lg-4">
                  <div class="form-group">
                    <label>Total Operator's Amount : </label> <?php echo $prjname = $arrData->payreq_amt; ?>
                  </div>
                </div>

                <div class="col-lg-4">
                  <div class="well well-sm" data-toggle="collapse" data-target="#paymentdiv"> 
                    <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px"> 
                      <i class="fa fa-hand-o-right"></i> Operators Payment Request Details 
                    </span> 
                  </div>
                </div>
              </div>

              <div id="paymentdiv" class="col-lg-12 collapse">
                <div class="table-responsive" style="overflow-y:scroll; height:200px;">          
                  <table class="table table-bordered table-condensed table-striped">
                    <?php
                    if(isset($_GET['id']))
                    {
                      $pay_req_id = $_GET['id'];
                      $sql = mysqli_query($con, "SELECT * FROM `prj_optr_payrqst` WHERE `pay_request_id`='$pay_req_id'");
                      $numrows = mysqli_num_rows($sql);
                      if($numrows > 0){
                        $i = 1;
                        $TotalAmount = 0;

                        echo '<thead>
                          <tr class="bg-info">
                            <th>Sl No</th>
                            <th>Operator Name</th>
                            <th>Registration No</th>
                            <th>Request No</th>
                            <th>Account No</th>
                            <th>IFSC</th>
                            <th>No. of Month</th>
                            <th>Amount</th>
                            <th>Total</th>
                          </tr>
                        </thead>';
                        echo "<tbody>";
                        while ($data = mysqli_fetch_object($sql))
                        {
                          $optrname = $objOptrPayment->fetchOperatorNameById($data->operatorid);
                          $optrifsc = $objOptrPayment->BankIFSCByOptrId($data->operatorid);
                          echo "<tr>
                                  <td>$i</td>
                                  <td>$optrname</td>
                                  <td>$data->operatorid</td>
                                  <td>$data->rqstno</td>
                                  <td>$data->optr_acntno</td>
                                  <td>$optrifsc</td>
                                  <td>$data->noofmonth</td>
                                  <td>$data->optramount</td>
                                  <td>$data->totalamnt</td>
                                </tr>";
                          $i++;
                          $TotalAmount = $TotalAmount + $data->totalamnt;
                          $TotalAmount = sprintf('%.2f', $TotalAmount);
                        }
                        echo "<tr>
                              <td colspan='7'></td>
                              <td class='text-primary'> <b>Total (Rs.)</b></td>
                              <td class='text-primary'> <b>$TotalAmount</b></td>
                            </tr>";
                        echo "</tbody>";
                      }
                      else{
                        echo "<tbody><tr><td colspan='9' class='text-danger text-center'> No Record Found </td></tr></tbody>";
                      }
                    }?>
                  </table>
                </div>
              </div>
            </fieldset>
            <hr/>

            <!-- Messages During Approval -->
            <?php 
            if(isset($_GET['id'])){
              $rqstid = $_GET['id'];
            }
            if(isset($_GET['reqid']) && $_GET['reqid']!=""){
              $mstrreqid = $_GET['reqid'];
            }
            ?>

            <fieldset>
              <legend><h5 style="color: #2bc59b;"> Message / Instructions During Approval </h5></legend>
              <div class="col-lg-12">
                <div class="table-responsive">
                  <table class="table table-bordered table-condensed">
                    <thead>
                      <tr class="bg-info">
                        <th>Stage</th>
                        <th>Requested / Approved By</th>
                        <th>Message/Instructions</th>
                        <th>Date</th>
                        <th>Time</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if(isset($_GET['id']) && $_GET['id']!=""){
                        $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
                      }

                      if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['reqid']) && $_GET['reqid']!=""){
                        $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND x.`allpayreqid`='$mstrreqid'");
                      }
                      
                      if(mysqli_num_rows($msgqr) > 0){
                        while($getmsg = mysqli_fetch_object($msgqr)){ 
                          $approveTime = $getmsg->created_on;
                          $newapproveTime = date('h:i A', strtotime($approveTime));
                          $newdate = date('Y:m:d', strtotime($approveTime));
                        ?>
                          <tr>
                            <td><?php echo $getmsg->reqaprvstg; ?></td>
                            <td><?php echo $getmsg->fullname; ?></td>
                            <td><?php echo $getmsg->reqaprvlmsg; ?></td>
                            <td><?php echo $newdate; ?></td>
                            <td><?php echo $newapproveTime ; ?></td>
                          </tr>
                        <?php
                        }
                      }
                      else{
                        echo "<tr colspan='5' class='text-center'> No record found </tr>";
                      }?>
                    </tbody>
                  </table>
                </div>
              </div>
            </fieldset>
          </div>
        </div>

        <!-- Approval System -->
        <?php 
        if(!isset($msg))
        {
          if(isset($_GET['id']) && isset($_GET['reqid']))
          { 
            // $pay_req_id = $_GET['id'];
            $p_rq = $_GET['reqid'];

            $d_qr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$p_rq'");
            if (mysqli_num_rows($d_qr) > 0)
            {
              echo "<legend><h5 style='color: #bf5306;'> Approval Process </h5></legend>";

              $all_dtls = mysqli_fetch_object($d_qr);
              if (($all_dtls->total_aprv_stage != $all_dtls->current_aprvl_stage) && ($all_dtls->payreq_status == '1' || $all_dtls->payreq_status == '2'))
              {?>
                <div class="col-lg-12">
                  <form name="form" method="post" class="forms-sample">
                    <fieldset>
                      <div class="row">
                        <div class="col-lg-12">

                          <div class="col-lg-12">
                            <div class="form-group">
                              <label for="reqaprvlmsg">Any Message / Instruction</label>
                              <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message / Instructions If Any" autocomplete="off"></textarea>
                            </div>
                          </div>

                          <div class="col-lg-4" style="display: none;">
                            <div class="form-group">
                              <label for="reqaprvstg">Approval Stage</label>
                              <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $all_dtls->nxt_aprvl_stage; ?>" readonly>
                            </div>
                          </div>

                          <div class="col-lg-4" style="display: none;">
                            <div class="form-group">
                              <label for="ttlaprvstg">Total Approval Stages</label>
                              <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $all_dtls->total_aprv_stage; ?>" readonly>
                            </div>
                          </div>

                          <div class="col-lg-4" style="display: none;">
                            <div class="form-group">
                              <label for="reqfor">Request For</label>
                              <input type="text" class="form-control" name="reqfor" id="reqfor" value="Operator" readonly>
                            </div>
                          </div>

                          <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                            <div style="float: right;">
                              <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                              <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-info mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                              <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');">
                              <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                            </div>
                          </div>

                        </div>
                      </div>
                    </fieldset>
                  </form>
                </div>
              <?php 
              }
              else if (($all_dtls->total_aprv_stage != $all_dtls->current_aprvl_stage) && ($all_dtls->payreq_status == '4' || $all_dtls->payreq_status == '5'))
              {?>
                <div class="col-lg-12">
                  <form name="form" method="post" class="forms-sample">
                    <fieldset>
                      <div class="row">
                        <div class="col-lg-12">
                          <div class="col-lg-12">
                            <div class="form-group">
                              <label for="holdobjmsg">Message</label>
                              <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                            </div>
                          </div>
                          <div class="col-lg-4" style="display: none;">
                            <div class="form-group">
                              <label for="aprvstg">Approval Stage</label>
                              <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $all_dtls->nxt_aprvl_stage; ?>" readonly>
                            </div>
                          </div>
                          <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                            <div style="float: right;">
                              <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                              <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                            </div>
                          </div>
                        </div>
                      </div>
                    </fieldset>
                  </form>
                </div>
              <?php 
              } 
            } 
          } 
        }?>
      </div>
    </div>
  </body>
</html>
        
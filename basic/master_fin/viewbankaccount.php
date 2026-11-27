<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>
<?php
    $history="-1";
    // For First Stage Approval
    if(isset($_POST['fapproval'])){
      $bnkaccount_id = $_GET['id'];
      $created_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $apv_res = mysqli_real_escape_string($con, $_POST['apv_res']);
      $updt= mysqli_query($con, "UPDATE `fin_bank` SET `status`='2' WHERE `id`='$bnkaccount_id'");
      if($updt){
        $instap = mysqli_query($con, "INSERT INTO `bank_account_approval_msgs`(`bnkaccount_id`, `approval_status`, `message`, `created_by`, `created_on`) VALUES ('$bnkaccount_id','2','$apv_res','$created_by','$created_on')");
        /* notification section */
        $slctor= mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`='$bnkaccount_id'");
        $fetorg= mysqli_fetch_object($slctor);
        $notificationmsg = "First Approval of Account Number: ".$fetorg->accnum."  Done By ".$_SESSION['ERP_SESS_FULLNAME'];
          sendWfnotification($con,$notificationmsg,$bnkaccount_id,"Bank Account",'','','1',"master_fin/pendingbankaccount.php",$created_by);
        /* notification section End */
        $msg = "First Stage Approved Successfully";
      }else{
        $msg = "First Stage Not Approve Successfully";
      }
      if($_GET['types']=='pendingbankacc'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='pendingbankaccount.php?msg=".$msg."'";
            echo"</script>";
        }
        
    }
    // For 2nd Stage Approval
    if(isset($_POST['sapproval'])){
      $bnkaccount_id = $_GET['id'];
      $created_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $apv_res = mysqli_real_escape_string($con, $_POST['saprv_res']);
      $updt= mysqli_query($con, "UPDATE `fin_bank` SET `status`='1' WHERE `id`='$bnkaccount_id'");
      if($updt){
        $instap = mysqli_query($con, "INSERT INTO `bank_account_approval_msgs`(`bnkaccount_id`, `approval_status`, `message`, `created_by`, `created_on`) VALUES ('$bnkaccount_id','1','$apv_res','$created_by','$created_on')");
        /* notification section */
        $slctor= mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`='$bnkaccount_id'");
        $fetorg= mysqli_fetch_object($slctor);
        $notificationmsg = "Second Approval of Account Number:".$fetorg->accnum."  Done By ".$_SESSION['ERP_SESS_FULLNAME'];
          sendWfnotification($con,$notificationmsg,$bnkaccount_id,"Bank Account",'','',$fetorg->created_by,"master_fin/mngbankaccount.php",$created_by);
        /* notification section End */
        $msg = "Second Stage Approved Successfully";
      }else{
        $msg = "Second Stage Not Approve Successfully";
      }
        if($_GET['types']=='pendingbankacc'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='pendingbankaccount.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For Fast Stage Cancel
    if(isset($_POST['fcancel'])){
      $bnkaccount_id= $_GET['id'];
      $cncl_res = mysqli_real_escape_string($con, $_POST['cancel_rf']);
      $created_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $updtfcr= mysqli_query($con, "UPDATE `fin_bank` SET `status`='3' WHERE `id`='$bnkaccount_id'");
        if($updtfcr){
            $insrtfc= mysqli_query($con, "INSERT INTO `bank_account_approval_msgs` (`bnkaccount_id`, `approval_status`, `message`, `created_by`, `created_on`) VALUES ('$bnkaccount_id','3','$cncl_res','$created_by','$created_on')");
            /* notification section */
            $slctor= mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`='$bnkaccount_id'");
            $fetorg= mysqli_fetch_object($slctor);
            $notificationmsg = "Account Added By Has Been Cancelled By  ".$_SESSION['ERP_SESS_FULLNAME'];
              sendWfnotification($con,$notificationmsg,$bnkaccount_id,"Bank Account",'','',$fetorg->created_by,"master_fin/mngbankaccount.php",$created_by);
            /* notification section End*/
            $msg= "Bank Account Cancel Successfully At first Stage";
        }else{
            $msg= "Bank Account Not Cancel Successfully At first Stage";
        }
        if($_GET['types']=='pendingbankacc'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='pendingbankaccount.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For 2nd Stage cancel
    if(isset($_POST['sncancl'])){
        $bnkaccount_id= $_GET['id'];
      $cncl_res = mysqli_real_escape_string($con, $_POST['sncancl']);
      $created_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $updtfcr= mysqli_query($con, "UPDATE `fin_bank` SET `status`='3' WHERE `id`='$bnkaccount_id'");
        if($updtfcr){
            $insrtfc= mysqli_query($con, "INSERT INTO `bank_account_approval_msgs` (`bnkaccount_id`, `approval_status`, `message`, `created_by`, `created_on`) VALUES ('$bnkaccount_id','3','$cncl_res','$created_by','$created_on')");
            /* notification section */
            $slctor= mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`='$bnkaccount_id'");
            $fetorg= mysqli_fetch_object($slctor);
            $notificationmsg = "Account Added By Has Been Cancelled By  ".$_SESSION['ERP_SESS_FULLNAME'];
              sendWfnotification($con,$notificationmsg,$bnkaccount_id,"Bank Account",'','',$fetorg->created_by,"master_fin/mngbankaccount.php",$created_by);
            /* notification section End*/
            $msg= "Bank Account Cancel Successfully At Second Stage";
        }else{
            $msg= "Bank Account Not Cancel Successfully At Second Stage";
        }
        if($_GET['types']=='pendingbankacc'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='pendingbankaccount.php?msg=".$msg."'";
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
        <title><?php if(isset($_GET['id'])) { echo "View Bank Account"; } else { echo "Add Bank Account" ;} ?> : Suryam Group</title>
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
        <!-- script and css for search select box -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
            <?php
                $id=$_GET['id'];
                $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_bank` WHERE `id`=".$id);
                $fetch = mysqli_fetch_object($sql_fetch);
            ?>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "View Bank Details :"; } else { echo "Add
                             Bank Details :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->
                    <!-- Body Starts Here -->
                    <?php if($_GET['msg']) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                    <span style="float:right;">
                    <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs"
                     style="font-weight: bold;">Back</button>
                    </span>
                    <br>
                    <br><br>
                    <fieldset>
                        <div class="col-lg-12">
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="orgn">Organisation: </label>
                                        <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgname'");
                                            $fetorg= mysqli_fetch_object($slctor);

                                            echo $fetorg->organisation;

                                            ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="famt">Bank Name:</label>
                                        <?php
                                       $slctnkm= mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$fetch->nickname'");
                                       $fetnknm= mysqli_fetch_object($slctnkm);
                                       echo $fetnknm->bankname;
                                       ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="famt">Alias Name:</label>
                                        <?php echo $fetch->bnkname; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="fno">Branch Name:</label>
                                        <?php echo $fetch->branch; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="famt">Account Number:</label>
                                        <?php echo $fetch->accnum; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="famt">IFSC Code:</label>
                                        <?php echo $fetch->ifsc; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="famt">Location:</label>
                                        <?php
                                       $slctlo= mysqli_query($con, "SELECT `lname` FROM `fin_location` WHERE `id`='$fetch->location'");
                                       $fetnklo= mysqli_fetch_object($slctlo);
                                       echo $fetnklo->lname;
                                       ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="famt">Cif Number:</label>
                                        <?php echo $fetch->cifno; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="famt">Created On:</label>
                                        <?php echo $fetch->created_on; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="famt">Cheque book:</label>

                                        <?php
                                            if (!empty($fetch->chequebook)) {
                                            $file = $fetch->chequebook;
                                            foreach (explode(',', $file) as $newfile) {
                                            ?>
                                        <a href="bankaccountdetails/<?php echo $newfile; ?>" target="_blank" style="padding: 10px;"><img src="bankaccountdetails/<?= $newfile; ?>" height="50" alt="<?= $newfile; ?>"> </a>
                                            <?php

                                            }
                                            } else {
                                            echo 'NA';
                                            }
                                            ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="famt">Account Opening Documents:</label>
                                        <?php
                                            if (!empty($fetch->account_doc)) {
                                            $accfile = $fetch->account_doc;
                                            foreach (explode(',', $accfile) as $newaccfile) {
                                            ?>
                                        <a href="bankaccountdetails/<?php echo $newaccfile; ?>" target="_blank" style="padding: 10px;"><img src="bankaccountdetails/<?= $newaccfile; ?>" height="50" alt="<?= $newaccfile; ?>"> </a>
                                            <?php

                                            }
                                            } else {
                                            echo 'NA';
                                            }
                                            ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="famt">Passbook:</label>
                                        <?php
                                            if (!empty($fetch->passbook)) {
                                            $passfile = $fetch->passbook;
                                            foreach (explode(',', $passfile) as $newpassfile) {
                                            ?>
                                        <a href="bankaccountdetails/<?php echo $newpassfile; ?>" target="_blank" style="padding: 10px;"><img src="bankaccountdetails/<?= $newpassfile; ?>" height="50" alt="<?= $newpassfile; ?>"> </a>
                                            <?php
                                            }
                                            } else {
                                            echo 'NA';
                                            }
                                            ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="famt">Created By:</label>
                                        <?php
                                            if($fetch->created_by != ''){
                                                $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                                $fetche= mysqli_fetch_object($emps);
                                                echo $fetche->fullname;
                                            }else{
                                                echo "Not Available";
                                            }

                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">

                        <legend><h3>More Documents:-</h3></legend>
                        <div class="col-lg-8">
                           <table class="table table-bordered">
                              <thead>
                                 <tr style="color: #900c09;">
                                    <th>SL</th>
                                    <th>Document name</th>
                                    <th>Attachment</th>
                                 </tr>
                              </thead>
                              <?php
                                 $sl = 1;
                                 $slctenqdoc = mysqli_query($con, "SELECT x.* FROM `fin_bank_moredocs`
                                  x, `fin_bank` y WHERE  x.`parent_id`=y.`id` AND x.`parent_id`=".$_GET['id']);
                                 $count_emsg = mysqli_num_rows($slctenqdoc);
                                 if ($count_emsg > 0) {
                                    while ($fetchedoc = mysqli_fetch_object($slctenqdoc)) {
                                 ?>
                              <tbody>
                                 <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td> <?php echo $fetchedoc->document_name; ?></td>
                                    <td>
                                        <a href="bankaccountdetails/<?php echo $fetchedoc->attachment; ?>" target="_blank"
                                         style="padding: 10px;"><img src="bankaccountdetails/<?= $fetchedoc->attachment; ?>"
                                          height="50" alt="<?= $fetchedoc->attachment; ?>"> </a></td>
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
                        <div class="col-lg-12">
                        <div class="form-group">
                           <table class="table table-bordered">
                              <thead>
                                 <tr style="color: #900c09;">
                                    <th>#</th>
                                    <th>status</th>
                                    <th>Message</th>
                                    <th>Message By</th>
                                    <th>Create On</th>
                                 </tr>
                              </thead>
                              <?php
                                 $sl = 1;
                                 $slctenqmsg = mysqli_query($con, "SELECT x.*,y .`fullname` FROM `bank_account_approval_msgs` x, `mstr_emp` y WHERE  x.`created_by`=y.`id` AND x.`bnkaccount_id`=".$_GET['id']);
                                 $count_emsg = mysqli_num_rows($slctenqmsg);
                                 if ($count_emsg > 0) {
                                    while ($fetchemsg = mysqli_fetch_object($slctenqmsg)) {
                                 ?>
                              <tbody>
                                 <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td <?php if($fetchemsg->approval_status == 3){?>style="color:red;font-weight: 600;"<?php }?>>
                                       <?php
                                          if($fetchemsg->approval_status == 2){

                                            echo "First Stage(Approve)";

                                          }elseif($fetchemsg->approval_status == 1){

                                            echo "Approved";

                                          }elseif($fetchemsg->approval_status == 3){

                                            echo "Cancelled";

                                          }
                                          ?>
                                    </td>
                                    <td>
                                        <?php  echo $fetchemsg->message;?>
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
                    </fieldset>
                    <!-- //Body Ends Here -->
                </div>
                <br><br>
                <br><br>
                <?php if($fetch->status == 0 && $_SESSION['ERP_SESS_ID']=='43'){ ?>
                <button type="button" class="btn btn-success btn-xs" name="aprvfstg" id="aprvfstg<?php echo $fetch->id; ?>" style="margin-left:15px;float: right;">Approve</button>
                <button type="button" class="btn btn-danger btn-xs" name="cancelfs" id="cancelfs<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                <?php }  elseif ($fetch->status == 2 && $_SESSION['ERP_SESS_ID'] =='1') { ?>
                 <button type="button" class="btn btn-success btn-xs" name="aprvscdstg" id="aprvscdstg<?php echo $fetch->id; ?>" style="margin-left:15px;float: right;">Approve</button>
                 <button type="button" class="btn btn-danger btn-xs" name="stgcancel" id="stgcancel<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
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
                       jQuery('#aprvscdstg<?php echo $fetch->id; ?>').on('click', function(event) {
                        jQuery('#scancelbg<?php echo $fetch->id; ?>,#srecheckb<?php echo $fetch->id; ?>').hide();
                         jQuery('#scndstgapv<?php echo $fetch->id; ?>').toggle('show');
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
                <?php if($fetch->status == 0 && $_SESSION['ERP_SESS_ID']=='43'){ ?>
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
                     <?php } elseif ($fetch->status == 2 && $_SESSION['ERP_SESS_ID'] =='1'){ ?>
                     <div id="scndstgapv<?php echo $fetch->id; ?>" style="display: none;">
                        <form method="post" class="forms-sample">
                           <div class="row">
                              <div class="col-lg-6" style="margin-left:285px;">
                                 <div class="form-group">
                                    <label for="saprv_res">Approve Message</label>
                                    <textarea class="form-control" name="saprv_res" id="saprv_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Approve it"></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-2" style="margin-left:20px; ">
                                 <input type="submit" name="sapproval" id="sapproval" value="Submit & Approve" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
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
                <!-- /.row -->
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
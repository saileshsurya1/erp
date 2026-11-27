<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <Approval View DD>
    # Page Name: viewdd.php <self page name>
    # About Page: This page For Approval View DD.
            
    # Creation By: Gayatri <who created the page>
    # Creation Date: 2021-11-10 <page creation date>
    
    # Linked Page(s): alldd.php,vwfd.php,viewdd.php<pages name that link with this page>
    # Database Tables: fin_dddtls.
    #Link Master tables: fin_bank,mst_emp,prj_organisation.
     <tables name that link with this page>
    -->
<?php
    $history="-1";
    // For First Stage Approval
    if(isset($_POST['fapproval'])){
      $dd_id = $_GET['id'];
      $approve_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $apv_res = mysqli_real_escape_string($con, $_POST['apv_res']);
      $updt= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='1' WHERE `id`='$dd_id'"); 
      if($updt){
        $instap = mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs`(`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','1','$apv_res','istapproval','$approve_by','$created_on','1')");
        $msg = "DD First Stage Approve Successfully";
      }else{
        $msg = "DD First Stage Not Approve Successfully";
      }
        if($_GET['types']=='DD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=DD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='alldd.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For 2nd Stage Approval
    if(isset($_POST['sapproval'])){ 
      $dd_id = $_GET['id'];
      $approve_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $saprv_res = mysqli_real_escape_string($con, $_POST['saprv_res']);
      $updt= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='2' WHERE `id`='$dd_id'"); // For scnd_stgapv status 2 For 2nd Stage Approval 
      if($updt){
        $insrtscn = mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','2','$saprv_res','sapproval','$approve_by','$created_on','1')");
        $msg = "DD Second Stage Approve Successfully";
      }else{
        $msg = "DD Second Stage Not Approve Successfully";
      }
      if($_GET['types']=='DD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=DD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='alldd.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For 1st Stage Recheck
    if(isset($_POST['frecheck'])){ 
        $dd_id = $_GET['id'];
        $rechk_r = mysqli_real_escape_string($con, $_POST['rechk_r']);
        $rechk_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updt= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='8' WHERE `id`='$dd_id'");
        if($updt){
            $insrtrhk = mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','8','$rechk_r','recheck','$rechk_by','$created_on','1')");
            $msg= "DD First Stage Recheck Successfully";
        }else{
            $msg= "DD First Stage Not Recheck Successfully";
        }
            if($_GET['types']=='DD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=DD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='alldd.php?msg=".$msg."'";
            echo"</script>";
        }   
    }
    //For 2nd Stage Recheck
    if(isset($_POST['scndrechk'])){
      $dd_id = $_GET['id'];
      $srchk_res = mysqli_real_escape_string($con, $_POST['srchk_res']);
      $rechk_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $supdt= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='9' WHERE `id`='$dd_id'");
      if($supdt){
        $insrtrhk = mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','9','$srchk_res','recheck','$rechk_by','$created_on','1')");
        $msg= "Second Stage Recheck Successfully";
      }else{
        $msg= "Second Stage Not Recheck Successfully";
      }
      if($_GET['types']=='DD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=DD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='alldd.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For Fast Stage Cancel
    if(isset($_POST['fcancel'])){ 
      $dd_id= $_GET['id'];
      $cncl_res = mysqli_real_escape_string($con, $_POST['cancel_rf']);
      $rechk_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $updtfcr= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='6' WHERE `id`='$dd_id'"); 
        if($updtfcr){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','6','$cncl_res','fcancel','$rechk_by','$created_on','1')");
            $msg= "FD First Stage Cancel Successfully";
        }else{
            $msg= "FD First Stage Not Cancel Successfully";
        }
        if($_GET['types']=='DD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=DD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='alldd.php?msg=".$msg."'";
            echo"</script>";
        }
    }
    // For 2nd Stage cancel
    if(isset($_POST['sncancl'])){ 
        $fdid= $_GET['id'];
        $rechk_by= $_SESSION['ERP_SESS_ID'];
        $scancl_res= mysqli_real_escape_string($con, $_POST['scancl_res']);
        $created_on= date('Y-m-d H:i:s');
        $updstgc= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='7' WHERE `id`='$fdid'");
        if($updstgc){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$fdid','7','$scancl_res','sncancl','$rechk_by','$created_on','1')");
            $msg= "FD Second Stage Cancel Successfully";
        }else{
            $msg= "FD Second Stage Not Cancel Successfully";
        }
        if($_GET['types']=='DD'){
            echo"<script>";
            echo"document.location='../approvals/pendingapprovals.php?tab=security&types=DD'";
            echo"</script>";
        }else{
            echo"<script>";
            echo"document.location='alldd.php?msg=".$msg."'";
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
        <title>View Approval DD: Suryam Group</title>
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
                    $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE `id`=".$id);
                $fetch = mysqli_fetch_object($sql_fetch);
                ?>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                             <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Approval DD Details</h3>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                    <span style="float:right;">
                    <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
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
                                                <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgns_dd'");
                                                    $fetorg= mysqli_fetch_object($slctor);
                                                    
                                                    echo $fetorg->organisation;
                                                    
                                                    ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">DD Date:</label>
                                                <?php echo $fetch->dd_date; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">DD Exp Date:</label>
                                                <?php echo $fetch->ddexpr_date; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="fno">DD No:</label>
                                                <?php echo $fetch->dd_no; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">DD Amount:</label>
                                                <?php echo $fetch->dd_amt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Beneficiary:</label>
                                                <?php echo $fetch->benfry_dd; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Payable Branch:</label>
                                                <?php echo $fetch->pbranch_dd; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Account No:</label>
                                                <?php echo $fetch->dd_accntno; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="cifno">Bank Name:</label>
                                                <?php echo $fetch->dd_banknm; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Bank IFSC:</label>
                                                <?php echo $fetch->dd_bnkifsc; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">CIF No/ CRN No:</label>
                                                <?php echo $fetch->dd_ciforcrno; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="fmta">Purpose:</label>
                                                <?php echo $fetch->purpose_dd; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="ddatch">Attachment:</label>
                                                <strong><a style="text-decoration: none;" href="dwnlddattch.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->dd_attch; ?>"><?php echo $fetch->dd_attch; ?></a></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <br><br>
                        <br><br>
                        <?php if($fetch->status == 0 && $_SESSION['ERP_SESS_ID']=='20'){ ?>   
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
                            jQuery('#scancelbg<?php echo $fetch->id; ?>,#scndstgapv<?php echo $fetch->id; ?>').hide();
                             jQuery('#srecheckb<?php echo $fetch->id; ?>').toggle('show');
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
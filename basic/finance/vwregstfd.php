<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
    $history="-1";
    ?>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <View page of Live Register FD>
    # Page Name: vwregstfd.php <self page name>
    # About Page: This page For View FD.
            
    # Creation By: Reemarani Prusty <who created the page>
    # Creation Date: 2021-10-29 <page creation date>
    
    # Linked Page(s): live_register.php,fd_regstorgsi.php,fd_closedrg.php,registerfd_dateup.php<pages name that link with this page>
    # Database Tables: fin_fddtls,fin_fdregister_status.
     <tables name that link with this page>
    -->
<?php
    if(isset($_POST['fcancel'])){
        $fd_id= $_GET['id'];
        $cncl_res= mysqli_real_escape_string($con, $_POST['cncl_res']);
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updstgc= mysqli_query($con, "UPDATE `fin_fddtls` SET `status`='10' WHERE `id`='$fd_id'");
        if($updstgc){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_fd_enquiry_msgs` (`fd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$fd_id','10','$cncl_res','livecancel','$created_by','$created_on','1')");
            $msg= "FD Register Successfully Cancel";
        }else{
            $msg= "Problem Appears During The Cancel";
        }
         echo"<script>";
            echo"document.location='live_register.php?msg=".$msg."'";
            echo"</script>";
    }
    if(isset($_POST['encash'])){
        $fdid= $_GET['id'];
        $created_by= $_SESSION['ERP_SESS_ID'];
        $encash_res= mysqli_real_escape_string($con, $_POST['encash_res']);
        $created_on= date('Y-m-d H:i:s');
        $updstgc= mysqli_query($con, "UPDATE `fin_fddtls` SET `status`='5' WHERE `id`='$fdid'");
        if($updstgc){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_fd_enquiry_msgs` (`fd_id`, `check_status`,`message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$fdid','5','$encash_res','encashed','$created_by','$created_on','1')");
            $msg= "FD Register Successfully Encashed";
        }else{
            $msg= "Problem Appears During The Encashed";
        }
         echo"<script>";
            echo"document.location='live_register.php?msg=".$msg."'";
            echo"</script>";
    }   
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>View FD Details: Suryam Group</title>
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;"  >
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
            <?php   
                $id=$_GET['id'];
                $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id`=".$id);
                $fetch = mysqli_fetch_object($sql_fetch);
            ?>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">FD Details</h3>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                    <span style="float:right;">
                    <a href="live_register.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                    </span>
                    <br>
                    <div class="row">
                        <div class="col-lg-12">
                            <fieldset>
                                <div class="col-lg-12">
                                    <?php if($fetch->status == 8){ ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="rchrsn" style="text-decoration: underline;">Recheck Reason: </label>
                                                <?php  echo "<font color='Tomato'><b>".$fetch->fstgrchk_rsn."</b></font>"; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } else if($fetch->status == 9) { ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="rchrsn">Recheck Reason: </label>
                                                <?php  echo "<font color='Tomato'><b>".$fetch->scnd_rechkres."</b></font>"; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php if($fetch->status == 6){ ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="rchrsn">Cancel Reason: </label>
                                                <?php  echo "<font color='Tomato'><b>".$fetch->fstg_cancelrsn."</b></font>"; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } elseif ($fetch->status == 7) { ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="rchrsn">Cancel Reason: </label>
                                                <?php  echo "<font color='Tomato'><b>".$fetch->scnd_cancelres."</b></font>"; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php  } ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="orgn">Organisation: </label>
                                                <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnist'");
                                                    $fetorg= mysqli_fetch_object($slctor);
                                                    
                                                    echo $fetorg->organisation;
                                                    
                                                    ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="cifno">CIF No/ CRN No:</label>
                                                <?php echo $fetch->ciforcrn_no; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="fno">FD No:</label>
                                                <?php echo $fetch->fd_no; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">FD Amount:</label>
                                                <?php echo $fetch->fd_amt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Account No:</label>
                                                <?php echo $fetch->accntno; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Bank Name:</label>
                                                <?php echo $fetch->fd_banknm; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Bank IFSC:</label>
                                                <?php echo $fetch->bank_ifsc; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">FD Date:</label>
                                                <?php echo $fetch->fd_date; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">FD Exp Date:</label>
                                                <?php echo $fetch->fdexpr_date; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Auto Renew:</label>
                                                <?php echo $fetch->autornw_fd; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="famt">Days:</label>
                                                    <?php echo $fetch->fd_days; ?>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="famt">Months:</label>
                                                    <?php echo $fetch->fd_months; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Annual Rate Of Interest:</label>
                                                <?php echo $fetch->fb_rateint; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="instcdf">Interest Credit Frequency:</label>
                                                <?php echo $fetch->instcrdfq; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="fmta">Maturity Amount:</label>
                                                <?php echo $fetch->matr_amt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="flrn">Lien:</label>
                                                <?php echo $fetch->fd_lien; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="atch">Attachment:</label>
                                                <strong><a style="text-decoration: none;" href="dwnldfdatt.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->fd_attch; ?>"><?php echo $fetch->fd_attch; ?></a></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                            </div>
                                            <!-- .panel-heading -->
                                            <div class="panel-body">
                                                <div class="panel-group" id="accordion">
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading">
                                                            <h4 class="panel-title">
                                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Activation Status</a>
                                                            </h4>
                                                        </div>
                                                        <div id="collapseOne" class="panel-collapse collapse">
                                                            <div class="panel-body">
                                                                <div class="col-lg-12">
                                                                    <div class="col-lg-6">
                                                                        <label style="text-decoration: underline;">Activation Status:</label>
                                                                        <div class="form-group">
                                                                            <table class="table table-bordered">
                                                                                <thead>
                                                                                    <tr style="color: #900c09;">
                                                                                        <th>#</th>
                                                                                        <th>Start Date:</th>
                                                                                        <th>Expiry Date:</th>
                                                                                        <th>Created On:</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <?php
                                                                                    $sl = 1;
                                                                                    $fcrdlqury = mysqli_query($con, "SELECT * FROM `fin_fddate` WHERE `fd_id`='$fetch->id' AND `status`= '1'");
                                                                                    $cntclm = mysqli_num_rows($fcrdlqury);
                                                                                    if ($cntclm > 0) {
                                                                                    while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                                                                                    ?>            
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td><?php echo $sl; ?></td>
                                                                                        <td><?php echo $getcrdlmt->start_date; ?></td>
                                                                                        <td><?php echo $getcrdlmt->expiry_date;  ?></td>
                                                                                        <td><?php echo $getcrdlmt->created_on;  ?></td>
                                                                                    </tr>
                                                                                </tbody>
                                                                                <?php $sl++; } } else { ?>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td>
                                                                                    </tr>
                                                                                </tbody>
                                                                                <?php } ?>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading">
                                                            <h4 class="panel-title">
                                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Used Status</a>
                                                            </h4>
                                                        </div>
                                                        <div id="collapseTwo" class="panel-collapse collapse">
                                                            <div class="panel-body">
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Used In</label>
                                                                        <table class="table table-bordered">
                                                                          <thead>
                                                                            <tr style="color: #900c09;">
                                                                                <th>#</th>
                                                                                <th>Date:</th>
                                                                                <th>Used In:</th>
                                                                                <th>Used No.:</th>
                                                                                <th>FD Amount:</th>
                                                                                <th>Used Amount</th>
                                                                                <th>Balance:</th>
                                                                                <th>Status:</th>
                                                                            </tr>
                                                                          </thead>
                                                                            <?php
                                                                            $sl = 1;
                                                                            $slctbgu = mysqli_query($con, "SELECT * FROM fin_fd_useddetail WHERE fd_id='$fetch->id' ORDER BY id DESC");

                                                                             $count_bg = mysqli_num_rows($slctbgu);

                                                                             if ($count_bg > 0) {
                                                                            while ($fetchbgap = mysqli_fetch_object($slctbgu)) {
                                                                          
                                                                          ?>            
                                                                          <tbody>                       
                                                                          <tr>
                                                                          <td><?php echo $sl; ?></td>
                                                                          <td>
                                                                          <strong><?php echo $fetchbgap->created_on;  ?></strong>
                                                                          </td>
                                                                          <td><strong><?php echo $fetchbgap->type; ?></strong></td>
                                                                          <td><strong><?php echo $fetchbgap->security_no; ?></strong></td>
                                                                          <td><strong><?php echo $fetchbgap->fd_amount ?></strong></td>
                                                                          <td><strong><?php echo $fetchbgap->fd_usedamt; ?></strong></td>
                                                                          <td><strong><?php  echo $fetchbgap->remaing_fdamt;?></strong></td>
                                                                          <td><?php
                                                                           if($fetchbgap->status == 1){
                                                                            echo "Approved";
                                                                            }

                                                                           ?></td>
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
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- .panel-body -->
                                        </div>
                                        <!-- /.panel -->
                                    </div>
                                    <!-- /.col-lg-12 -->
                                </div>
                                <!-- /.row -->
                            </div>
                        </div>
                        <?php
                            $fdid= $_GET['id'];
                            $slctrfd= mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE `fd_id`=' $fdid' AND `status`='1'");
                            $cntrfd= mysqli_num_rows($slctrfd);
                            if($cntrfd == 0 && $fetch->status=2 ){
                                $trfd= mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`=' $fdid' AND (`status`='10' or `status`='5')");
                                $rfd= mysqli_num_rows($trfd);if($rfd == 0){ ?>      
                                <button type="button" class="btn btn-primary btn-xs" name="fdencash" id="fdencash<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;" onclick="return confirm('Are you sure you want to encash this item?');">Encashed</button>
                                <button type="button" class="btn btn-danger btn-xs" name="rfdcancel" id="rfdcancel<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;" onclick="return confirm('Are you sure you want to cancel this item?');">Cancel</button>
                        <?php } }?>
                        <script type="text/javascript">
                            jQuery(document).ready(function(){
                              jQuery('#rfdcancel<?php echo $fetch->id; ?>').on('click', function(event) {
                                jQuery('#cancelfd<?php echo $fetch->id; ?>').toggle('show');
                                jQuery('#enchasedfd<?php echo $fetch->id; ?>').hide();
                              });
                            });
                        </script>
                        <script type="text/javascript">
                            jQuery(document).ready(function(){
                              jQuery('#fdencash<?php echo $fetch->id; ?>').on('click', function(event) {
                                jQuery('#enchasedfd<?php echo $fetch->id; ?>').toggle('show');
                                jQuery('#cancelfd<?php echo $fetch->id; ?>').hide();
                              });
                            });
                        </script>
                    </div>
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
                    <div id="enchasedfd<?php echo $fetch->id; ?>" style="display: none;">
                        <form method="post" class="forms-sample">
                            <div class="row">
                                <div class="col-lg-2" style="float: right;">
                                    <input type="submit" name="encash" id="encash" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                </div>
                                <div class="col-lg-6" style="float: right;">
                                    <div class="form-group">
                                        <label for="cncl_res" style="color: #de140e;">Encash Reason</label>
                                        <textarea class="form-control" name="encash_res" id="encash_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Encashed it"></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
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
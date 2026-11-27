<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
    $history="-1";
    ?>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <Add FD>
    # Page Name: addfd.php <self page name>
    # About Page: This page For Add FD.
            
    # Creation By: Gayatri Gochhayat <who created the page>
    # Creation Date: 2022-04-12 <page creation date>
    # Update Date: 2022-04-12 <page creation date> 
    
    # Linked Page(s): allfd.php,pending_fd.php,recheck_fd.php,approve_fd.php,cancel_fd.php,vwfd.php,viewfd.php,fd_bacndtls.php,fd_bankdtls.php <pages name that link with this page>
    # Database Tables: fin_fddtls.
    #Link Master tables: fin_bank,mst_emp.
     <tables name that link with this page>
    -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>View FD Details: Suryam Group</title>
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
            </nav>
            <?php   
                $id=$_GET['id'];
                
                $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id`=".$id);
                
                $fetch = mysqli_fetch_object($sql_fetch);
                ?>
            <div id="page-wrapper">
                <section class="top-sec">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <h3 class="page-header alert-success p-3 text-center fw-bolder">FD Details</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <!-- /.row -->
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                            <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning float-right fw-bolder">Back</button>
                        </div>
                    </div>
                    <div class="row">
                       <div class="col-lg-12 col-md-12 col-sm-12">
                           <?php if($fetch->status == 8){ ?>
                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label for="rchrsn" style="text-decoration: underline;">Recheck Reason: </label>
                                        <?php  echo "<font color='Tomato'><b>".$fetch->fstgrchk_rsn."</b></font>"; ?>
                                    </div>
                                </div>
                            <?php } else if($fetch->status == 9) { ?>
                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Recheck Reason: </label>
                                        <?php  echo "<font color='Tomato'><b>".$fetch->scnd_rechkres."</b></font>"; ?>
                                    </div>
                                </div>
                            <?php }else if($fetch->status == 6){ ?>
                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Cancel Reason: </label>
                                        <?php  echo "<font color='Tomato'><b>".$fetch->fstg_cancelrsn."</b></font>"; ?>
                                    </div>
                                </div>
                            <?php } elseif ($fetch->status == 7) { ?>
                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Cancel Reason: </label>
                                        <?php  echo "<font color='Tomato'><b>".$fetch->scnd_cancelres."</b></font>"; ?>
                                    </div>
                                </div>
                            <?php  } ?>
                       </div>
                       <div class="col-lg-12 col-md-12 col-sm-12">
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="orgn">Organisation: </label>
                                    <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnist'");
                                        $fetorg= mysqli_fetch_object($slctor); 
                                        echo $fetorg->organisation; 
                                        ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="cifno">CIF No/ CRN No:</label>
                                    <?php echo $fetch->ciforcrn_no; ?>
                                </div>
                            </div>
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="fno">FD No:</label>
                                    <?php echo $fetch->fd_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">FD Amount:</label>
                                    <?php echo $fetch->fd_amt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Account No:</label>
                                    <?php echo $fetch->accntno; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Bank Name:</label>
                                    <?php echo $fetch->fd_banknm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Bank IFSC:</label>
                                    <?php echo $fetch->bank_ifsc; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">FD Date:</label>
                                    <?php echo $fetch->fd_date; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">FD Exp Date:</label>
                                    <?php echo $fetch->fdexpr_date; ?>
                                </div>
                            </div>      
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Auto Renew:</label>
                                    <?php echo $fetch->autornw_fd; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Days:</label>
                                    <?php echo $fetch->fd_days; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Annual Rate Of Interest:</label>
                                    <?php echo $fetch->fb_rateint; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="instcdf">Interest Credit Frequency:</label>
                                    <?php echo $fetch->instcrdfq; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="fmta">Maturity Amount:</label>
                                    <?php echo $fetch->matr_amt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="flrn">Lien:</label>
                                    <?php echo $fetch->fd_lien; ?>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <label for="atch">Attachment:</label>
                                    
                                    <a style="text-decoration: none;" href="<?php echo SITE_URL; ?>/basic/finance/dwnldfdatt.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->fd_attch; ?>" target="_blank"><?php echo $fetch->fd_attch; ?></a>
                                </div>
                            </div>             
                       </div>
                   </div><!-- /.row -->
                    <div class="row">
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="table-responsive">
                               <table class="table table-bordered">
                                  <thead>
                                     <tr class="text-danger">
                                        <th>#</th>
                                        <th>status</th>
                                        <th>Message</th>
                                        <th>enquiry By</th>
                                        <th>Create On</th>
                                     </tr>
                                  </thead>
                                  <?php
                                         $sl = 1;
                                         $slctenqmsg = mysqli_query($con, "SELECT x.*,y .`fullname` FROM `fin_fd_enquiry_msgs` x, `mstr_emp` y WHERE  x.`created_by`=y.`id` AND x.`fd_id`='$fetch->id'");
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
                                                   
                                                   echo "Used";
                                                  
                                                  }
                                                  elseif($fetchemsg->check_status == 4){
                                                  
                                                    echo "First Stage(Return)";
                                                  
                                                  }
                                                  elseif($fetchemsg->check_status == 5){
                                                  
                                                    echo "Enchased";
                                                  
                                                  }elseif($fetchemsg->check_status == 6){
                                                    
                                                    echo "First Stage(Cancel)";
                                                  
                                                  }elseif($fetchemsg->check_status == 7){
                                                    
                                                    echo "Second Stage(Cancel)";
                                                  
                                                  }elseif($fetchemsg->check_status == 8){
                                                    
                                                    echo "First Stage(Recheck)";
                                                  
                                                  }elseif($fetchemsg->check_status == 9){
                                                    
                                                    echo "Second Stage(Recheck)";
                                                  
                                                  }elseif($fetchemsg->check_status == 10){
                                                    
                                                    echo "Cancelled After Approval";
                                                  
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
                                         $sl++;}
                                         }
                                         else { ?>
                                      <tbody>
                                         <tr>
                                            <td colspan="5" class="text-center"><strong>No Records Found</strong></td>
                                         </tr>
                                      </tbody>
                                  <?php } ?>
                               </table>
                            </div>
                         </div>  
                    </div><!-- /.row -->
                </section>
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
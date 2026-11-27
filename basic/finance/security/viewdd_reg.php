<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
   $history="-1";
   ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <Register View DD>
   # Page Name: viewdd_reg.php <self page name>
   # About Page: This page For Approval View DD.
           
   # Creation By: Gayatri <who created the page>
   # Creation Date: 2021-11-17 <page creation date>
   
   # Linked Page(s): dd_register.php,dd_abtns.php,dd_operation.php,registerdd_chek.php,downloadddl.php,downloadscl.php,vwdd_reg.php <pages name that link with this page>
   # Database Tables: fin_ddtls.
   #Link Master tables: fin_bank,mst_emp.
    <tables name that link with this page>
   -->
<?php
    if(isset($_POST['ddcncl'])){
        $dd_id= $_GET['id'];
        $cancl_res= mysqli_real_escape_string($con, $_POST['cancl_res']);
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        //$insrcncel ="INSERT INTO `fin_ddregister_status`(`dd_id`, `enqry_status`, `cncel_resn`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','1','$cancl_res','$created_by','$created_on','1')";
        $updtcnl = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='10' WHERE `id`='$dd_id'");
        $sqlcnc= mysqli_query($con, $updtcnl);
        if($sqlcnc){
            $insrcncel= mysqli_query($con, "INSERT INTO `fin_fd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$fd_id','10','$cancl_res','livecancel','$created_by','$created_on','1')");
            $msg="DD Register Successfully Cancel";
        }else{
            $msg="Problem Appers During The Cancel";
        }
        echo"<script>";
           echo"document.location='dd_register.php?msg=".$msg."'";
           echo"</script>";
    }
    if(isset($_GET['ddencash'])){
        $dd_id= $_GET['id'];
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $insrencash = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='5' WHERE `id`='$dd_id'");
        if($insrencash){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','5','$cncl_res','encash','$created_by','$created_on','1')");
            $msg="DD Register Successfully Encashed";
        }else{
            $msg="Problem Appers During The Encashed";
        }
        echo"<script>";
        echo"document.location='dd_register.php?msg=".$msg."'";
        echo"</script>";
    }
    if(isset($_GET['dwithdrw'])){
        $dd_id= $_GET['id'];
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updtwthd = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='11' WHERE `id`='$dd_id'");
        if($updtwthd){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','11','$cncl_res','withdraw','$created_by','$created_on','1')");
            $msg="DD Register Successfully Withdraw";
        }else{
            $msg="Problem Appers During The Withdraw";
        }
         echo"<script>";
          echo"document.location='dd_register.php?msg=".$msg."'";
          echo"</script>";
    }  
?>
<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View DD: Suryam Group</title>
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
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.<?php echo SITE_URL; ?>/basic/js/1.4.2/respond.min.js"></script>
      <![endif]-->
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
         <?php   
            $id=$_GET['id'];
            
            $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE `id`=".$id);
            
            $fetch = mysqli_fetch_object($sql_fetch);
            ?>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <div class="col-lg-12">
                     <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View DD Details</h3>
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
                                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Register Status</a>
                                                   </h4>
                                                </div>
                                                <div id="collapseOne" class="panel-collapse collapse">
                                                   <div class="panel-body">
                                                      <div class="col-lg-12">
                                                         <div class="col-lg-6">
                                                            <label style="text-decoration: underline;">Register Status:</label>
                                                            <div class="form-group">
                                                               <table class="table table-bordered">
                                                                  <thead>
                                                                     <tr style="color: #900c09;">
                                                                        <th>Status:</th>
                                                                        <th>Reason:</th>
                                                                        <th>Created By:</th>
                                                                        <th>Created On:</th>
                                                                     </tr>
                                                                  </thead>
                                                                  <?php
                                                                     $sqlfchcl= mysqli_query($con, "SELECT * FROM `fin_ddregister_status` WHERE `dd_id`='$fetch->id'");
                                                                     
                                                                     $fetchddrgst = mysqli_fetch_object($sqlfchcl);
                                                                     
                                                                     if(mysqli_num_rows($sqlfchcl) > 0){
                                                                     
                                                                     
                                                                     ?>            
                                                                  <tbody>
                                                                     <tr>
                                                                        <td><?php 
                                                                           if($fetchddrgst->enqry_status == 1){ ?>
                                                                           <font color='Red'><b><?php echo "Cancel"; ?></b></font>
                                                                           <?php  } else if($fetchddrgst->enqry_status == 2){ ?>
                                                                           <font color='Red'><b><?php echo "Encashed"; ?> </b></font>
                                                                           <?php  } else if($fetchddrgst->enqry_status == 3){ ?>
                                                                           <font color='Red'><b><?php  echo "Withdraw"; ?> </b></font>
                                                                           <?php  }
                                                                              ?>
                                                                        </td>
                                                                        <td><?php
                                                                           if($fetchddrgst->enqry_status == 1){
                                                                           
                                                                           echo $fetchddrgst->cncel_resn;
                                                                           
                                                                           }  ?></td>
                                                                        <td>
                                                                           <?php 
                                                                              $crtby = $fetchddrgst->created_by;
                                                                              
                                                                              $sqlrg= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$crtby'");
                                                                              
                                                                              $fetempd= mysqli_fetch_object($sqlrg);
                                                                              
                                                                              echo $fetempd->fullname;
                                                                              
                                                                                ?>
                                                                        </td>
                                                                        <td><?php echo $fetchddrgst->created_on;  ?></td>
                                                                     </tr>
                                                                  </tbody>
                                                                  <?php }  else { ?>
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
                                                                     <th>Status:</th>
                                                                  </tr>
                                                               </thead>
                                                               <tbody>
                                                                  <tr>
                                                                     <td><?php //echo $sl; ?></td>
                                                                     <td>
                                                                        <strong></strong>
                                                                     </td>
                                                                     <td><strong></strong></td>
                                                                  </tr>
                                                               </tbody>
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
                     </fieldset>
                  </div>
               </div>
               <!-- //Body Ends Here -->   
               <?php
                    $ddid= $_GET['id'];
                    $slctrfd= mysqli_query($con, "SELECT * FROM `fin_dd_useddetail` WHERE `dd_id`=' $ddid' AND `status`='1'");
                    $cntrfd= mysqli_num_rows($slctrfd);
                    if($fetch->status == 2  && $cntrfd == 0){?>       
                       <a href="viewdd_reg.php?id=<?php echo $fetch->id; ?>&ddencash" class="btn btn-primary btn-xs" id="ddencash" style="margin-right:15px;float: right;">Encashed</a>
                       <a href="viewdd_reg.php?id=<?php echo $fetch->id; ?>&dwithdrw" class="btn btn-warning btn-xs" id="dwithdrw" style="margin-right:15px;float: right;">Withdraw</a>
                       <button type="button" class="btn btn-danger btn-xs" name="ddcancel" id="ddcancel<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
               <?php } ?>  
               <br><br>
               <script type="text/javascript">
                  $(document).ready(function(){
                    $('#ddcancel<?php echo $fetch->id; ?>').on('click', function(event) {
                      $('#cancldd<?php echo $fetch->id; ?>').toggle('show');
                    });
                  });
               </script>
               <div id="cancldd<?php echo $fetch->id; ?>" style="display: none;">
                  <form method="post" class="forms-sample">
                     <div class="row">
                        <div class="col-lg-2" style="float: right;">
                           <input type="submit" name="ddcncl" id="ddcncl" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                        </div>
                        <div class="col-lg-6" style="float: right;">
                           <div class="form-group">
                              <label for="cancl_res" style="color: #de140e;">Cancel Reason</label>
                              <textarea class="form-control" name="cancl_res" id="cancl_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
         <!-- /.row -->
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
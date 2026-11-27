<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <Approval View BG>
   # Page Name: vwfd.php <self page name>
   # About Page: This page For View BG.
           
   # Creation By: Reemarani Prusty <who created the page>
   # Creation Date: 2021-12-4 <page creation date>
     
   # Linked Page(s): dwnldbgattch.php <pages name that link with this page>
   # Database Tables: fin_fddtls.
   #Link Master tables: mst_emp,prj_organisation,prj_state.
    <tables name that link with this page>
   -->
<?php
   $history="-1";
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Approval BG: Suryam Group</title>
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
         <?php   
            $id=$_GET['id'];
            $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `id`=".$id);
            $fetch = mysqli_fetch_object($sql_fetch);
         ?>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <div class="col-lg-12">
                     <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Approval BG Details</h3>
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
                                    <label for="docno">Doc No.:</label>
                                    <?php echo $fetch->bgdoc_no; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="wndat">Date:</label>
                                    <?php echo $fetch->bgd_dt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="famt">Bank Name:</label>
                                    <?php echo $fetch->bg_bnknm; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="famt">BG Amount</label>
                                    <?php echo $fetch->bg_amnt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="expdt">Expiry Date:</label>
                                    <?php echo $fetch->bgexpr_dt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="dept">Department:</label>
                                    <?php echo $fetch->dept_bg; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="isud">Issued To:</label>
                                    <?php echo $fetch->isuedto; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="stat">State:</label>
                                    <?php  
                                       $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_bg'");
                                       
                                        $fetcbgs = mysqli_fetch_object($fthqry);
                                       
                                        echo $fetcbgs->sname;
                                         ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="prps">Purpose:</label>
                                    <?php echo $fetch->purpose_bg; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="prps">In Favour Of:</label>
                                    <?php echo $fetch->purpose_bg; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="prps">claim Date:</label>
                                    <?php if($fetch->bgclaim_dt != '0000-00-00') { echo $fetch->bgclaim_dt; }else{echo 'Not Available';}?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="atch">Attachment:</label>
                                    <strong><a style="text-decoration: none;" href="dwnldbgattch.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->bg_attch; ?>"><?php echo $fetch->bg_attch; ?></a></strong>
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
                                    <th>Document No.</th>
                                    <th>Amount</th>
                                    <th>Amount Used</th>
                                    <!-- <th>Remaining Amount</th> -->
                                 </tr>
                              </thead>
                              <?php
                                 $sl = 1;
                                 $slctapnd = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$fetch->id'");
                                 $count_bga = mysqli_num_rows($slctapnd);
                                 if ($count_bga > 0) {
                                    while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                       if($fetchbgap->secrytpe == "FD"){
                                          $fin_fddDetails = mysqli_query($con, "SELECT fd_no,fd_amt,remaingfd_amt FROM `fin_fddtls` WHERE `id` = '$fetchbgap->document_number'");
                                          $fetchfdDetails = mysqli_fetch_object($fin_fddDetails);
                                          $docnum = $fetchfdDetails->fd_no;
                                          $amount = $fetchfdDetails->fd_amt;
                                          $remaingamt = $fetchfdDetails->remaingfd_amt;
                                       }else{
                                          $docnum = $fetchbgap->document_number;
                                          $amount = $fetchbgap->amount_used;
                                          $remaingamt = '0.00';
                                       }
                                 ?>
                              <tbody>
                                 <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td><?php  echo $fetchbgap->secrytpe; ?></td>
                                    <td><?php echo $docnum; ?></td>
                                    <td><?php echo $amount; ?></td>
                                    <td><?php echo $fetchbgap->amount_used; ?></td>
                                    <!-- <td><?php //echo $remaingamt; ?></td> -->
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
                              <label for="tol">Security Total Amount</label>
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
                                 $slctenqmsg = mysqli_query($con, "SELECT x.*,y .`fullname` FROM `fin_bg_enquiry_msgs` x, `mstr_emp` y WHERE  x.`created_by`=y.`id` AND x.`bg_id`='$fetch->id'");
                                 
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
                                          
                                          }elseif($fetchemsg->check_status == 7){
                                            
                                            echo "Second Stage(Cancel)";
                                          
                                          }
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                          echo $fetchemsg->message;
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
               </div>
               <!-- //Body Ends Here -->    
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
<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <Approval View DD>
   # Page Name: vw_dd.php <self page name>
   # About Page: This page For Approval View DD.
           
   # Creation By: Reemarani Prusty <who created the page>
   # Creation Date: 2021-11-11 <page creation date>
   
   # Linked Page(s): alldd.php,recheck_dd.php,approve_dd.php,cancel_dd.php <pages name that link with this page>
   # Database Tables: fin_fddtls.
   #Link Master tables: fin_bank,mst_emp.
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
      <script src="https://oss.maxcdn.com/libs/respond.<?php //echo SITE_URL; ?>/basic/js/1.4.2/respond.min.js"></script>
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
                           <?php if($fetch->firstg_rechk == 3 && $fetch->scndstg_rechk == 0){ ?>
                           <div class="col-lg-12">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <label for="rchrsn" style="text-decoration: underline;">Recheck Reason: </label>
                                    <?php  echo "<font color='Tomato'><b>".$fetch->frechck_resn."</b></font>"; ?>  
                                 </div>
                              </div>
                           </div>
                           <?php } else if($fetch->firstg_rechk == 0 && $fetch->scndstg_rechk == 4) { ?>
                           <div class="col-lg-12">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <label for="rchrsn">Recheck Reason: </label>
                                    <?php  echo "<font color='Tomato'><b>".$fetch->srechck_resn."</b></font>"; ?>
                                 </div>
                              </div>
                           </div>
                           <?php } ?>
                           <?php if($fetch->firstg_cancl == 5 && $fetch->scndstg_cancl == 0){ ?>
                           <div class="col-lg-12">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <label for="rchrsn">Cancel Reason: </label>
                                    <?php  echo "<font color='Tomato'><b>".$fetch->fcancel_resn."</b></font>"; ?>
                                 </div>
                              </div>
                           </div>
                           <?php } elseif ($fetch->firstg_cancl == 0 && $fetch->scndstg_cancl == 6) { ?>
                           <div class="col-lg-12">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <label for="rchrsn">Cancel Reason: </label>
                                    <?php  echo "<font color='Tomato'><b>".$fetch->scancel_resn."</b></font>"; ?>
                                 </div>
                              </div>
                           </div>
                           <?php  } ?>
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
                                    <strong><a style="text-decoration: none;" href="<?php echo SITE_URL; ?>/basic/finance/dwnlddattch.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->dd_attch; ?>"><?php echo $fetch->dd_attch; ?></a></strong>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </fieldset>
                  </div>
               </div>
               <!-- //Body Ends Here -->    
               <!-- //Body Ends Here -->      
            </div>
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
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!--
   ::Page Nomenclature::
   # Module Name: APPROVAL MASTER
   # Page Name: Approval Matrix (approval_matrix.php)
   # About Page: This page is used for Creating Approval Stage and messages for all modules.
   # Creation By: Satya
   # Creation Date: --/02/2023
   # Modification By: Satya
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s):
   # Database Tables:
-->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(isset($_GET['id'])) { echo "Update-Module-Approval-Matrix"; } else { echo "Module-Approval-Matrix"; } ?> : Suryam Group</title>
      <!-- Bootstrap Core CSS -->                <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->                    <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->                    <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->                     <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->             <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->                 <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->                      <script src="<?php echo SITE_URL;?>/basic/js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript --> <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
           <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- SELECT 2 link -->
         <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
        <link rel="shortcut icon" href="../images/favicon.png"/>
      <!--Clock-->      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>      <!-- Clock-->

    <!-- Form Validation -->
      <script>        
        $(document).ready(function(){
          startclock ();
        });
    </script>
  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
          <?php require_once('../header.php'); // include Header Portion ?>
          <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
            <legend><h2 class="page-header mark alert-success p-3" ><strong>Process Guide</strong></h2></legend>
            </div>  <!-- /.col-lg-12 -->
          </div>   <!-- /.row -->

          <div class="row">    <!-- Body Starts Here -->
            <div class="col-lg-6">    
              <ul>
                <li><h4>After Login, go to the MASTER DATA in the menu and click on the sub-menu [MODULE APPROVAL] under MASTER DATA.</h4>
                  <strong>
                    <p><i>"Menu >> Master Data >> MODULE APPROVAL >> Business Unit Creation" [For Business Unit Creation]</i></p>
                    <p><i>"Menu >> Master Data >> MODULE APPROVAL >> Zone Creation" [For Zone Creation]</i></p>
                    <p><i>"Menu >> Master Data >> MODULE APPROVAL >>  Project Assignment" [For Project Assignment]</i></p>
                  </strong>
                </li></br>
                <li><h4>Then POSITION and POSITION HEAD can be set for different sections.</h4>
                  <strong>
                    <p><i>"Menu >> Master Data >> MODULE APPROVAL >> Set Position" [For Set Position]</i></p>
                  </strong>
                </li></br>
                <li><h4>Once Position Set APPROVAL MATRIX can be created.</h4>
                  <strong><i>"Menu >> Master Data >> MODULE APPROVAL >> Approval Matrix" [For Approval Matrix]</i></strong>
                </li>
              </ul>
            </div>
            <div class="col-lg-6">
              <h4>
                <i class="fa fa-download"></i>
                <b>Approval Matrix :</b>
                  <a href="Approval_Matrix.pptx" class="btn btn-warning btn-lg" style="margin-left: 4.4cm;">Download PPT</a>
              </h4>
              <br>
            </div>
            <div class="col-lg-6">
              <h4>
                <i class="fa fa-download"></i>
                <b>Master Module Devloper Guide :</b>
                <a href="Approval_Matrix.xlsx" class="btn btn-success btn-lg" style="margin-left: 37px;">Download Table Summary</a>
              </h4>
            </div>
          </div>    <!-- /.row -->
        </div>     <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
    </div>      <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->   <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->       <script src="../js/startmin.js"></script>
  </body>
</html>



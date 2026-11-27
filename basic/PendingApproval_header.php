<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="shortcut icon" href="<?php echo SITE_URL; ?>basic/images/favicon.png" />
      <!-- Bootstrap Core CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!-- Social Buttons CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap-social.css" rel="stylesheet">


      <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet" />
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- Dashboard menu -->


      <!-- DataTables Responsive CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/custom-pagination.css" rel="stylesheet">   
      <!-- Sticky table head -->



      <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>




      <!--Clock-->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
            $(document).ready(function() {
                  startclock();
            })
      </script>
</head>

<body style="margin:0;">

      <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">


                  <?php require_once('header.php');  // include Header Portion 
                  ?>
                  <?php require_once('menu.php'); // include Menu Portion 
                  ?>

            </nav>
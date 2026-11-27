<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Rent Dashboard : Suryam Group</title>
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
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="panel/images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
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
            <div class="col-lg-12" style="margin-top: 25px;">
               <!-- <h4 class="page-header">&nbsp;</h4> -->
            </div>
            <!-- /.col-lg-12 -->
         </div>
         <!-- <div class="row">
            <marquee scrollamount='4'><strong style="color:#990000;">* Wish You All a Very Happy New Year 2019 *</strong></marquee>
            </div> -->
         <div class="row" style="margin-top: 175px;">
            <p>
            <h4 style="align: center;text-align: center;color: #669496;"><b>WELCOME TO</b></h4>
            </p>
            <p>
            <h3 style="align: center;text-align: center;color: black;">[ RENT <span style="font-size: medium;">MONITORING SYSTEM</span> ]</h3>
            </p>
         </div>
         <br><br>
         <!-- /.row -->
         <div class="row">
            <div class="col-lg-3 col-md-6">
               <div class="panel panel-primary">
                  <div class="panel-heading">
                     <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-tasks fa-3x"></i>
                        </div>                                 
                        <div class="col-xs-9 text-right">
                           <div class="huge">5</div>
                           <div style="font-weight: bold;">Rent Request(s)</div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6">
               <div class="panel panel-red">
                  <div class="panel-heading">
                     <div class="row">
                        <div class="col-xs-3">
                           <i class="fa fa-money fa-3x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                           <div class="huge">5</div>
                           <div style="font-weight: bold;"><a href="#" style="color: #fff;"> No Of Rent Details Request(s) </a></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6">
               <div class="panel panel-green">
                  <div class="panel-heading">
                     <div class="row">
                        <div class="col-xs-3">
                           <i class="fa fa-thumbs-o-up fa-3x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                           <div class="huge">3</div>
                           <div style="font-weight: bold;"> <a href="panel/compttask.php" style="color: #fff;"> Completed</a></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6">
               <div class="panel panel-yellow">
                  <div class="panel-heading">
                     <div class="row">
                        <div class="col-xs-3">
                           <i class="fa fa-tasks fa-3x"></i>
                        </div>                                 
                        <div class="col-xs-9 text-right">
                           <div class="huge">4</div>
                           <div style="font-weight: bold;">My Request(s)</div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- /.row -->
         <!-- ################################################################ -->  
         <!-- /#page-wrapper -->
      </div>
      <!-- /#wrapper -->
      <center><?php require_once('../footer.php'); ?></center>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>
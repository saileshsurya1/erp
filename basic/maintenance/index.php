<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Dashboard : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row" style="margin-top: 25px;">
                    <div class="col-lg-12">
                        <!-- <h4 class="page-header">&nbsp;</h4> -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
				
			<!--	<div class="row">
					<marquee scrollamount='4'><strong style="color:#990000;">* Howdy User *</strong></marquee>
				</div> -->
				
				<div class="row" style="margin-top: 50px;">
                    <p><h4 style="align: center;text-align: center;color: #669496;"><b>WELCOME TO</b></h4></p>
                    <p><h3 style="align: center;text-align: center;color: black;">[ MAINTENANCE <span style="font-size: medium;">MONITORING SYSTEM</span> ]</h3></p>
                </div><br><br>

                <div class="row" style="margin-top: 25px;">
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="panel panel-success" style="border-color: #58a900;">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <i class="fa fa-users fa-3x"></i>
                                    </div>
                                    <?php
                                        $Uqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `mstr_emp` WHERE `status` = '1'");
                                        $Uftch = mysqli_fetch_object($Uqry);
                                    ?>
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Uftch->count; ?></div>
                                        <div style="font-weight: bold;">No. Of Users</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="panel panel-danger" style="border-color: #c70020;">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <i class="fa fa-pencil-square-o fa-3x"></i>
                                    </div>
                                    <?php
                                        $Pqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `main_complaints` WHERE `status` = '1'");

                                        $Pftch = mysqli_fetch_object($Pqry);
                                    ?>
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Pftch->count; ?></div>
                                        <div style="font-weight: bold; margin-left: -30px;">Complaints Registered</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="panel panel-default" style="border-color: #7d7d7d;">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <i class="fa fa-file-text fa-3x"></i>
                                    </div>
                                    <?php
                                        $Cqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `main_sitereports` WHERE `status` = '1'");

                                        $Cftch = mysqli_fetch_object($Cqry);
                                    ?>
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Cftch->count; ?></div>
                                        <div style="font-weight: bold; margin-left: -25px;">Site Reports Received</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="panel panel-warning" style="border-color: #b37900;">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <i class="fa fa-map-marker fa-3x"></i>
                                    </div>
                                    <?php
                                        $Tqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `main_village` WHERE `status`='1'");

                                        $Tftch = mysqli_fetch_object($Tqry);
                                    ?>                                  
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Tftch->count; ?></div>
                                        <div style="font-weight: bold;">Sites Occupied</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				
			
            <!-- /#page-wrapper -->
            <!-- <div style="position: fixed; bottom: 0;">
                <?php //require_once('../footer.php'); ?>    
            </div> -->
            
        </div>
        <center><?php require_once('../footer.php'); ?></center>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>

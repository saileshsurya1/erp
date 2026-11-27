<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>

<?php
if(isset($_POST['uppwd'])) // Update query
{
    $opwd=md5($_POST['opwd']);
    $pwd=md5($_POST['pwd']);  

    // Check the current password correct or not.
    $selqry = mysqli_query($con,"SELECT `upass` from `mstr_emp` WHERE `upass`='$opwd' AND `id`=".$_SESSION['ERP_SESS_ID']);
    $count = mysqli_num_rows($selqry); 

    if($count > 0)
    {
        $uppwd = "UPDATE `mstr_emp` SET `upass`='$pwd' WHERE `id`=".$_SESSION['ERP_SESS_ID'];
        $upsql1 = mysqli_query($con, "UPDATE `mstr_emp` SET `login_attempt`='1' WHERE `id`=".$_SESSION['ERP_SESS_ID']);

        $upsql = mysqli_query($con, $uppwd);
        if($upsql) { 
            $msg="<p style='color:#1578a5;'><strong>Password Updated Successfully.</strong></p>"; 
            unset($_SESSION['ERP_SESS_ID']); // Logout from current Session.
            header('Location:../index.php');
        }
    }
    else { $msg="<p style='color:#ec1313;'><strong>Password Updated Failed!</strong> Given Current Password is Wrong!</p>"; }
}?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Dashboard : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="project/panel/images/favicon.png" />
        
        <!--Clock-->
        <script src="js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
            $(document).ready(function() { 
              startclock ();
            });
        </script>
    </head>
    
    <body>

        <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" >
		   <?php require_once('header.php'); // include Header Portion ?>
		   <?php require_once('menu.php'); // include Menu Portion ?>
        </nav>

        <div id="page-wrapper">
            <section class="top-sec">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">&nbsp;</h4>
                    </div>
                </div>
			
				<div class="row">
					<marquee scrollamount='4'><strong style="color:#990000;">* Life is what happens when you're busy making other plans. - <i>John Lennon</i> *</strong></marquee>
				</div>

                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="dashboard-suryam">
                          <h3>WELCOME TO SURYAM</h3>
                          <p>[ ERP MODULE ]</p>
                        </div>
                    </div>
                </div>
			
				<!-- <div class="row">
                    <p><h3 style="align: center;text-align: center;color: #669496;font-style: italic;">WELCOME TO SURYAM</h3></p>
					<p><h5 style="align: center;text-align: center;color: #090a33;text-transform: full-width;"><b>[ ERP MODULE ]</b></h5></p>
				</div><br><br> -->
		
                <!-- ################################################################ -->	
		
                <!-- /#page-wrapper -->
            </div>
        </section>
        <!-- /#wrapper -->
        <center><?php require_once('footer.php'); ?></center>
        

        <!-- Metis Menu Plugin JavaScript -->
        <script src="js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="js/startmin.js"></script>
    </body>
</html>

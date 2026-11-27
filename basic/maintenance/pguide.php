<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Process Guide : Suryam Group</title>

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
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Process Guide</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					
	<h3 style="text-decoration: underline; color: #ad381d;">Maintenance Module System</h3><br>
 
<ul>
	<li>After Login, We first Manage Employee, Project, Location, Material Details.</br>
  <!-- "Menu ⇒ Master Data ⇒ Manage Employee" [For Employee]</br>
   "Menu ⇒ Master Data ⇒ Manage Project" [For Project]</br>
   "Menu ⇒ Master Data ⇒ Manage Location" [For Location]</br> -->
    <strong> "Menu ⇒ Master Data ⇒ Manage Materials" [For Materials]</br><br></strong>
	</li>

    <li>
        Then we can register a complaint & it's details given from the end user.</br>
        <strong>"Menu ⇒ Maintenance ⇒ Manage Complaints ⇒ Register A Complaint"</strong>
    </li></br>

    <li>
        We can check the complaint assigned to me.</br>
        <strong>"Menu ⇒ Maintenance ⇒ Manage Complaints ⇒ Complaints To Me"</strong>
    </li></br>

	<li>Then We Can Add A Site Report against a complaint ticket number.</br>
        <strong>"Menu ⇒ Maintenance ⇒ Complaints To Me ⇒ Add Work Report (Against The Complaint Ticket Number)"</strong>
    </li></br>

    <li>We can see all the site reports against their respective complaint ticket number provided by the supervisors from the site.</br>
        <strong>"Menu ⇒ Maintenance ⇒ Site Reports"</strong>
    </li></br>

	<li>We can add admin review for the respected site report as well.</br>
   <strong>"Menu ⇒ Maintenance ⇒ Site Reports ⇒ View(of the report you want to add review) ⇒ ADD A REVIEW FOR THIS REPORT(at the bottom of the report end)"</strong></li></br>
   
   <li>Then we give the url <strong>"http://erpsurya.co.in/maintenance/checkstatus/"</strong> to the respective user , where s(he) will know about his/her complaint status.</li></br>
</ul>		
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

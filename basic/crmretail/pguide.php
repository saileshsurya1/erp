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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;" style="background-color: #00266b;">
               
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
					
	<h4><u>CRM Retail  Monitoring System </u><br><br></h4>
	<span style="margin-left: 500px;"><a href="../images/crmretail_MONITORING_SYSTEM.pptx" class="btn btn-success btn-xs">Download PPT</a></span>
 
<!-- <ul>
	<li>After Login, We first Manage Employee, Project, Location Details.</br>
   <strong>"Menu->Master Data->Manage Employee" [For Employee]</br>
   "Menu->Master Data->Manage Project" [For Project]</br>
   "Menu->Master Data->Manage Location" [For Location]</br></br></strong>
	</li>
	<li>Then We Can Assign Task one or multiple employees.</br>
   <strong>"Menu->Task->Task Assign"</strong></li></br>
	<li>We Can check the Task(s) assigned to me.</br>
   <strong>"Menu->Task->My Task"</strong></li></br>
	<li>We can give Task work update to the respective task.</br>
   <strong>"Menu->Task->My Task->Track->Add Reporting"</strong></li></br>
	<li>We can also <b>Reopen</b> the Completed Task.</br>
   <strong>"Menu->Task->Completed Task->Reopen"</strong></li></br>
	<li>We can check work reports w.r.t <b>Employee name and Project name</b>.</br>
   <strong>"Menu->Work Reports->Check Record(s)"</strong></li></br>
</ul> -->		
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

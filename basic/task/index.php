<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        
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
								
				<div class="row" style="margin-top: 50px;">
                    <p><h4 style="align: center;text-align: center;color: #669496;"><b>WELCOME TO</b></h4></p>
                    <p><h3 style="align: center;text-align: center;color: black;">[ <span style="font-size: medium;">TASK MONITORING SYSTEM</span> ]</h3></p>
                </div><br><br>
				
				
				
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">My Dashboard</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
				
                
                <!-- /.row -->
				
				
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <i class="fa fa-user fa-3x"></i>
                                    </div>
<?php
$Uqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `mstr_emp` WHERE `status` = '1'");
$Uftch = mysqli_fetch_object($Uqry);
?>                                  <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Uftch->count; ?></div>
                                        <div style="font-weight: bold;">No. Of User(s)</div>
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
                                        <i class="fa fa-thumbs-o-down fa-3x"></i>
                                    </div>
<?php
$Pqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `task_task_to` x, `task_task` y  where y.`status`='1' AND y.`p_status` IN (1,2,3,6) AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id`= ".$_SESSION['ERP_SESS_ID']);
$Pftch = mysqli_fetch_object($Pqry);
?>
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Pftch->count; ?></div>
                                        <div style="font-weight: bold;"><a href="panel/mytask.php" style="color: #fff;"> Pending Task(s) </a></div>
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
<?php
$Cqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `task_task_to` x, `task_task` y  where y.`status`='1' AND y.`p_status`=5 AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id`=".$_SESSION['ERP_SESS_ID']);
$Cftch = mysqli_fetch_object($Cqry);
?>
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Cftch->count; ?></div>
                                        <div style="font-weight: bold;"> <a href="panel/compttask.php" style="color: #fff;"> Completed Task(s) </a></div>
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
<?php
$Tqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `task_task_to` where `status`='1' AND `taskto_id`=".$_SESSION['ERP_SESS_ID']);
$Tftch = mysqli_fetch_object($Tqry);
?>									
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Tftch->count; ?></div>
                                        <div style="font-weight: bold;">My Total Task(s)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.row -->
				
<!-- For Top 10 Employee List -->
				<div class="row">
					<div class="col-lg-3 col-md-6">
                    <strong><u> Top 10 Task Givers </u></strong>
					    <ul style="list-style-type:disc">
							<strong><i>Full Name : (Total Task)</i></strong>
<?php
$TGqry = mysqli_query($con,"SELECT x.`taskby_id`, count(*) as `count`,y.`fullname` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND y.`status`='1' GROUP BY x.`taskby_id` HAVING count(*) > 0  ORDER BY count(*) DESC limit 10");
while($TGFqry = mysqli_fetch_object($TGqry))
{
?>
							<li><?php echo $TGFqry->fullname." : (".$TGFqry->count.")"; ?></li>
							
<?php } ?>
						</ul> 
						<span style="float:right;"><button onClick='javascript:location.href="panel/dwntoptask.php?type=taskgiver"' class="btn btn-success btn-xs" title="Download Top Full Task Givers List">Download</button></span>
					</div>
					
					<div class="col-lg-3 col-md-6">
                     <strong> <u>Top 10 Task Takers</u> </strong>
					    <ul style="list-style-type:disc">
							<strong><i>Full Name : (Total Task)</i></strong>
<?php
$TTqry = mysqli_query($con,"SELECT x.`taskto_id`, count(*) as `count`, z.`fullname` FROM `task_task_to` x, `task_task` y, `mstr_emp` z WHERE x.`taskto_id`=z.`id` AND x.`taskto_match_id` = y.`taskto_match_id` AND x.`taskto_id`!=y.`taskby_id` AND z.`status`='1' GROUP BY x.`taskto_id` HAVING count(*) > 0 ORDER BY count(*) DESC limit 10");
while($TTFqry = mysqli_fetch_object($TTqry))
{
?>
							<li><?php echo $TTFqry->fullname." : (".$TTFqry->count.")"; ?></li>
							
<?php } ?>
						</ul>
						<span style="float:right;"><button onClick='javascript:location.href="panel/dwntoptask.php?type=tasktaker"' class="btn btn-success btn-xs" title="Download Top Full Task Takers List">Download</button></span>
					</div>
					
					<div class="col-lg-3 col-md-6">
                     <strong> <u>Top 10 Task Performer</u> </strong>
					    <ul style="list-style-type:disc">
							<strong><i>Full Name : (Total Task)</i></strong>
<?php
$TPqry = mysqli_query($con,"SELECT x.`taskto_id`, count(*) as `count`, z.`fullname` FROM `task_task_to` x, `task_task` y, `mstr_emp` z WHERE y.`p_status`=5 AND x.`taskto_id`=z.`id` AND x.`taskto_match_id` = y.`taskto_match_id` AND x.`taskto_id`!=y.`taskby_id` AND z.`status`='1' GROUP BY x.`taskto_id` HAVING count(*) > 0 ORDER BY count(*) DESC limit 10");
while($TPFqry = mysqli_fetch_object($TPqry))
{
?>
							<li><?php echo $TPFqry->fullname." : (".$TPFqry->count.")"; ?></li>
							
<?php } ?>
						</ul>
						<span style="float:right;"><button onClick='javascript:location.href="panel/dwntoptask.php?type=taskperformer"' class="btn btn-success btn-xs" title="Download Top Full Task Performers List">Download</button></span>
					</div>
					
					
				</div>
<!-- // END For Top 10 Employee List -->
<hr/>

<!-- ################################################################ -->
<?php 
$taskID = array("1","2","83","8"); // Setting Up the user id's who gonna access this.

		  if (in_array($_SESSION['ERP_SESS_ID'], $taskID))  
				{  // This Menu is set for only to Super ADMIN User ?>

<!-- For Least 10 Employee List -->
				<div class="row">
					<div class="col-lg-3 col-md-6">
                    <strong><u> Bottom 10 Task Givers </u></strong>
					    <ul style="list-style-type:disc">
							<strong><i>Full Name : (Total Task)</i></strong>
<?php
$TGqry = mysqli_query($con,"SELECT x.`taskby_id`, count(*) as `count`,y.`fullname` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND y.`status`='1' GROUP BY x.`taskby_id` HAVING count(*) > 0  ORDER BY count(*) ASC limit 10");
while($TGFqry = mysqli_fetch_object($TGqry))
{
?>
							<li><?php echo $TGFqry->fullname." : (".$TGFqry->count.")"; ?></li>
							
<?php } ?>
						</ul> 
						<span style="float:right;"><button onClick='javascript:location.href="panel/dwntoptask.php?type=bottomtaskgiver"' class="btn btn-success btn-xs" title="Download Bottom Full Task Givers List">Download</button></span>
					</div>
					<div class="col-lg-3 col-md-6">
                     <strong> <u>Bottom 10 Task Takers</u> </strong>
					    <ul style="list-style-type:disc">
							<strong><i>Full Name : (Total Task)</i></strong>
<?php
$TTqry = mysqli_query($con,"SELECT x.`taskto_id`, count(*) as `count`, z.`fullname` FROM `task_task_to` x, `task_task` y, `mstr_emp` z WHERE x.`taskto_id`=z.`id` AND x.`taskto_match_id` = y.`taskto_match_id` AND x.`taskto_id`!=y.`taskby_id` AND z.`status`='1' GROUP BY x.`taskto_id` HAVING count(*) > 0 ORDER BY count(*) ASC limit 10");
while($TTFqry = mysqli_fetch_object($TTqry))
{
?>
							<li><?php echo $TTFqry->fullname." : (".$TTFqry->count.")"; ?></li>
							
<?php } ?>
						</ul>
						<span style="float:right;"><button onClick='javascript:location.href="panel/dwntoptask.php?type=bottomtasktaker"' class="btn btn-success btn-xs" title="Download Bottom Full Task Takers List">Download</button></span>
					</div>
					
					<div class="col-lg-3 col-md-6">
                     <strong> <u>Bottom 10 Task Performer</u> </strong>
					    <ul style="list-style-type:disc">
							<strong><i>Full Name : (Total Task)</i></strong>
<?php
$TPqry = mysqli_query($con,"SELECT x.`taskto_id`, count(*) as `count`, z.`fullname` FROM `task_task_to` x, `task_task` y, `mstr_emp` z WHERE y.`p_status`=5 AND x.`taskto_id`=z.`id` AND x.`taskto_match_id` = y.`taskto_match_id` AND x.`taskto_id`!=y.`taskby_id` AND z.`status`='1' GROUP BY x.`taskto_id` HAVING count(*) > 0 ORDER BY count(*) ASC limit 10");
while($TPFqry = mysqli_fetch_object($TPqry))
		{
?>
							<li><?php echo $TPFqry->fullname." : (".$TPFqry->count.")"; ?></li>
							
<?php } ?>
						</ul>
						<span style="float:right;"><button onClick='javascript:location.href="panel/dwntoptask.php?type=bottomtaskperformer"' class="btn btn-success btn-xs" title="Download Bottom Full Task Performers List">Download</button></span>
					</div>
					
					
				</div>
<!-- // END For Least 10 Employee List -->
<?php } ?>
<!-- ################################################################ -->

				
<!-- ################################################################ -->
<?php 
$taskID = array("1","2","83","8"); // Setting Up the user id's who gonna access this.

		  if (in_array($_SESSION['ERP_SESS_ID'], $taskID))  
				{  // This Menu is set for only to Super ADMIN User ?>

				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Suryam Dashboard</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
				
                
                <!-- /.row -->
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                     <!--  <div class="panel panel-primary">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <i class="fa fa-user fa-3x"></i>
                                    </div>
<?php
//$Uqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `mstr_emp` WHERE `status` = '1'");
//$Uftch = mysqli_fetch_object($Uqry);
?>                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php //echo $Uftch->count; ?></div>
                                        <div style="font-weight: bold;">No. Of User(s)</div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="panel panel-red">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <i class="fa fa-thumbs-o-down fa-3x"></i>
                                    </div>
<?php
$Pqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `task_task` WHERE `status`='1' and `p_status` IN (1,2,3,6)");
$Pftch = mysqli_fetch_object($Pqry);
?>
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Pftch->count; ?></div>
                                        <div style="font-weight: bold;"><a href="alltask.php" style="color: #fff;">All Pending Task(s)</a></div>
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
<?php
$Cqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `task_task` WHERE `status`='1' and `p_status` = 5");
$Cftch = mysqli_fetch_object($Cqry);
?>
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Cftch->count; ?></div>
                                        <div style="font-weight: bold;"> <a href="alltask.php" style="color: #fff;">All Completed Task(s)</a></div>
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
<?php
$Tqry = mysqli_query($con,"SELECT COUNT(*) As `count` FROM `task_task` where `status`='1'");
$Tftch = mysqli_fetch_object($Tqry);
?>									
                                    <div class="col-xs-9 text-right">
                                        <div class="huge"><?php echo $Tftch->count; ?></div>
                                        <div style="font-weight: bold;">All Total Task(s)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.row -->

<?php } ?>
<!-- ################################################################ -->	
			
            <!-- /#page-wrapper -->
        
        </div>
        <center><?php require_once('../footer.php'); ?></center>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>

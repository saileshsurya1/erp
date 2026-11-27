<?php require_once('../../auth.php'); ?>
<?php require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Task List Report : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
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
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Task List Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
					<span style="float:right; padding-right:10px;">
								
								<form method="post" class="form-inline" action="download_treport.php"> 
									
									<input type="submit" name="smtdown_treport" value="Download All" class="btn btn-warning btn-xs"> 
								
								</form> 
								
					</span>
					
					
					
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
							
			<form name="form" method="get" class="forms-sample">							
				<div class="col-lg-12">
				   
				   <div class="col-lg-4">	
					<div class="form-group">
                      <label for="empid">Employee Name</label>
					 	<select name="empid" id="empid" class="form-control" required>
									<option selected value="">Select Employee</option>
											<?php
												$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}
											?>
						</select>
                    </div>
					</div>
					
					
					<input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">
												 
				</div>
			</form>	
<?php 
if(isset($_GET['empid'])) // Show only if `search` is made
{ ?>
   
				<div>
                                    <table class="table table-striped">
                                        <thead> 
											<tr style="color: #9d9d8d;background-color: #222;"> 
												<th>Employee Name</th>
												<th>No. Of Given Task</th>
												<th>No. Of Pending Task</th>	
												<th>No. Of Completed Task</th>	
											</tr> 
										</thead> 
										
                                        <tbody>
<?php  
$empid = $_GET['empid'];

//--------- Fetching the No. of Task Given ------------//
$EmpnameQry="SELECT `fullname` FROM `mstr_emp` WHERE `id` =".$empid;

$EmployeeNameQry = mysqli_query($con,$EmpnameQry);
$EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry); 

//----------------- End -----------------//

//--------- Fetching the No. of Task Given ------------//
$TaskGvnQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`=".$empid." GROUP BY x.`taskby_id` HAVING count(*) > 0";

$TaskGivenQry = mysqli_query($con,$TaskGvnQry);
$TaskGivenFtch = mysqli_fetch_object($TaskGivenQry); 

//----------------- End -----------------//

//--------- Fetching the No. of Task Pending ------------//

$TaskPndngQry="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where y.`p_status` IN (1,2,3,6) AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id`=".$empid;

$TaskPendingQry = mysqli_query($con,$TaskPndngQry);
$TaskPendingFtch = mysqli_fetch_object($TaskPendingQry); 

//--------------- End -----------------//

//--------- Fetching the No. of Task Completed ------------//

$TaskCmpltQry="SELECT count(*) as `nocompltedtask` FROM `task_task_to` x, `task_task` y  where y.`p_status`=5 AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id`=".$empid;

$TaskCompletedQry = mysqli_query($con,$TaskCmpltQry);
$TaskCompletedFtch = mysqli_fetch_object($TaskCompletedQry); 

//--------------- End -----------------//

?>				  
										
										<tr> 
												<td><?php echo $EmployeeNameFtch->fullname; // Fetches Employee Name ?></td>
												<td><?php  if ( ! empty( $TaskGivenFtch->nogiventask ) ) { echo $TaskGivenFtch->nogiventask ; } else { echo "0";} // No. of Task Given ?></td> 
												<td><?php if ( ! empty( $TaskPendingFtch->nopendingtask ) ) { echo $TaskPendingFtch->nopendingtask; } else { echo "0";}// No. of Task Pending ?></td>
												<td><?php if ( ! empty( $TaskCompletedFtch->nocompltedtask ) ) { echo $TaskCompletedFtch->nocompltedtask; } else { echo "0";} // No. of Task Completed ?></td>
										</tr> 
										
									
                                    </tbody>
                                    </table>
                </div>
<?php } ?>
                                <!-- /.table-responsive -->
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
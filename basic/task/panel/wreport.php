<?php require_once('../../auth.php'); ?>
<?php require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Work Report : Suryam Group</title>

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
                        <h4 class="page-header">Work Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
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
					<div class="col-lg-4">	
					<div class="form-group">
                      <label for="pid">Project Name</label>
						<select name="pid" id="pid" class="form-control" required>
									<option selected value="">Select Project</option>
											<?php
												$pq = "SELECT * FROM `task_project` WHERE `status`='1' order by `pname` ASC"; 
												$pfq=mysqli_query($con,$pq); 

												while ($pgq = mysqli_fetch_object($pfq))
														{ 
													echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
														}
											?>
						</select>
                    </div>
					</div>
					
					
					<input type="submit" id="search" value="SEARCH" class="btn btn-success btn-xs" style="margin-top:23px;">
					
							 
				</div>
			</form>	
<?php 
if(isset($_GET['empid'])) // Show only if `search` is made
{ ?>
   
				<div>
                                    <table class="table table-striped">
                                        <thead> 
											<tr style="color: #9d9d8d;background-color: #222;"> 
												<th>#</th>
												<th>Employee Name</th>
												<th>Project Name[Sub-Project Name]</th>
												<th>Task [ID] Name</th>	
												<th>Start Date</th>	
												<th>End Date</th>
												<th>Status</th>
												<th>Work Record(s)</th>
											</tr> 
										</thead> 
                                        <tbody>
<?php 

$empid = $_GET['empid'];
$pid = $_GET['pid'];

$Qry="SELECT x.taskto_id, y.fullname as fname, z.* FROM `task_task_to` x, `mstr_emp` y, `vw_task` z WHERE x.taskto_id=y.id AND x.taskto_match_id = z.taskto_match_id AND x.taskto_id = ".$empid." AND z.project_id =".$pid;

$Sqry = mysqli_query($con,$Qry);
$total_results = mysqli_num_rows($Sqry);
		
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="No Task(s) Assigned for this Search.";
		}
$i=1;
while($Sftch = mysqli_fetch_object($Sqry))
			{
								
?>				  
										
										<tr> 
												<td><?php echo $i; ?></td> 
												<td><?php echo $Sftch->fname; ?></td>
												<td><?php echo $Sftch->pname; ?>[<?php echo $Sftch->spname; ?>]</td> 
												<td><?php echo '['.$Sftch->id.'] '; ?><?php echo $Sftch->task; ?></td>
												<td><?php echo $Sftch->sdate; ?></td> 
												<td><?php echo $Sftch->cdate; ?></td> 
												<td><?php echo $Sftch->sname; ?></td> 
												<td>
												<button id="report<?php echo $Sftch->id; ?>" class="btn btn-primary btn-xs"><strong>Check Record(s)</strong></button>
												</td>
												
										</tr> 
<script>
// This Script is Dynamic Hide/Show for "Indivisual Work Details Report" Table.
$(document).ready(function(){
	$("#showreport<?php echo $Sftch->id; ?>").hide();
	
    $("#report<?php echo $Sftch->id; ?>").click(function(){
        $("#showreport<?php echo $Sftch->id; ?>").show();
    });
    $("#creport<?php echo $Sftch->id; ?>").click(function(){
        $("#showreport<?php echo $Sftch->id; ?>").hide();
    });
});
</script>										
										<tr>
										    <td colspan='5'>
											
											<table class="table table-striped" id="showreport<?php echo $Sftch->id; ?>" border='5'>
												<tr> 
												<th>#</th> 
												<th>Work Update</th> 
												<th>Remark</th>
												<th>Project Status</th>
												<th>Workdone Date</th>
												<th><button id="creport<?php echo $Sftch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
												</tr>
<?php		
$qry_wkrpt = mysqli_query($con, "SELECT x.*,y.sname FROM `task_task_updates` x, `mstr_status` y WHERE x.`pstatus`=y.`id` AND x.`rptby_id`=".$empid." AND x.`task_id`=". $Sftch->id." order by x.id ASC");
		 					
$k = 1;
	while($fch_wkrpt = mysqli_fetch_object($qry_wkrpt))
		{
?>	
												<tr> 
												<td><?php echo $k; ?></td> 
												<td><?php echo $fch_wkrpt->wupdate; ?></td> 
												<td><?php echo $fch_wkrpt->remarks; ?></td>
												<td><?php echo $fch_wkrpt->sname; ?></td>
												<td><?php echo $fch_wkrpt->created_on; ?></td> 
												<td>&nbsp;</td>												
												</tr>
												
<?php $k++; }	?>
											</table>
											
											
											</td>
										</tr>
										
<?php $i++; } ?>


<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr><td colspan='6'><h4>$Error_message</h4></td></tr>";
    }
?>										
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

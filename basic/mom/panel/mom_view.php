<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Developement Request: Suryam Group</title>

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
		
		<link rel="shortcut icon" href="../../images/favicon.png" />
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
                        <h4 class="page-header">MOM View Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
<?php	
$id=$_GET['id'];
$sql_fetch = mysqli_query($con,"SELECT x.*, z.fullname, DATE(x.creation_date) as cdate, s.sname FROM `mom_create_mom` x, `mstr_emp` z, `mstr_status` s WHERE x.`mom_status` = s.`id` AND x.`id`=".$id);
$fetch_qry = mysqli_fetch_object($sql_fetch);
$uid = $fetch_qry->unique_id;
?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span>	 	
				<fieldset>
                    <legend><h5><b>MOM Complete info:-</b></h5></legend>	
				<div class="col-lg-12">
                    <div class="col-lg-6">				
				    <div class="form-group">
                      <label for="topic">Topic of Discussion: </label>
					  <?php echo ucfirst($fetch_qry->discuss_topic); ?>
                    </div>
					</div>
					<div class="col-lg-6">	
                    <div class="form-group">
                      <label for="pmember">Participate Member: </label>
                      <?php 
					 $nuq = $fetch_qry->unique_id;
												$qry = mysqli_query($con, "SELECT e.`fullname` FROM `mstr_emp` e, `mom_participate_member` m WHERE m.`participate_member` = e.`id` AND `unique_id` = '$nuq'");
												$j = 1;
													while($fch = mysqli_fetch_object($qry))
														{
															echo $j.") ".$fch->fullname. "</br>";		
													$j++;	}
					  ?>
					  </div>
					</div>
				</div>
				<div class="col-lg-12">
				  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="assign_of_work"> Assign of Work: </label>
                      <?php 
					 echo $fetch_qry->work_assign;
					  ?>
					</div>
				  </div>
				  <div class="col-lg-6">
					<div class="form-group">
                      <label for="assign_of_work">Action Point Discussed:</label>
					  <?php 
					  
												$nuq = $fetch_qry->unique_id;
												$qry = mysqli_query($con, "SELECT action_point_discussed FROM `mom_action_point`  where `unique_id` = '$nuq'");
												$j = 1;
													while($fch = mysqli_fetch_object($qry))
														{
															echo $j.") ".$fch->action_point_discussed. "</br>";		
													$j++;	}
						?>
                      
                    </div>
				  </div>
				</div>
				<div class="col-lg-12">
				  <div class="col-lg-6">
					<div class="form-group">
                      <label for="meeting_dt">Meeting Date: </label>
                      <?php echo $fetch_qry->cdate; ?>
                    </div>
				  </div>
				  <div class="col-lg-6">
                    <div class="form-group">
                        <label for="assign_reviewer">Assign Reviewer: </label>
						<?php 
												$nuq = $fetch_qry->unique_id;
												$qry = mysqli_query($con, "SELECT e.`fullname` FROM `mstr_emp` e, `mom_assign_reviewer` m WHERE m.`assign_reviewer` = e.`id` AND `unique_id` = '$nuq'");
												$j = 1;
													while($fch = mysqli_fetch_object($qry))
														{
															echo $j.") ".$fch->fullname. "</br>";		
													$j++;	}
						?>
						
                        
                    </div>
				  </div>
				</div>
				
				<div class="col-lg-12">
				 <div class="col-lg-6">
				    <div class="form-group">
                      <label for="rsub_dt">Report Submission Date: </label>
                      <?php echo $fetch_qry->rpt_submission_dt; ?> 
					</div>
				 </div>
				 <div class="col-lg-6">
					<div class="form-group">
					<label for="mrvw_dt">Review Meeting Date: </label>
					  <?php echo $fetch_qry->review_meeting_dt;?>
					</div>
                 </div>
				</div>
				<div class="col-lg-12">
				<div class="col-lg-6">
				    <div class="form-group">
                      <label for="rsub_dt">MOM Review Status: </label>
                      <?php echo $fetch_qry->sname; ?> 
					</div>
				 </div>
				 <div class="col-lg-6">
					&nbsp;
                 </div>
				</div>
				
				</fieldset>
				
				
                    
				
				
				
                    
                
							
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

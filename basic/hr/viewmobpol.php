<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php');?>
<?php require_once('../config.php'); ?>
<?php 
  $id= $_GET['id'];

  $ftquery=mysqli_query($con, "SELECT x.*,y.`fullname`,z.`lname`,q.`dept_name`,r.`reporting_id`,r.`date_join` FROM `hr_mobile_policy` x,`mstr_emp` y,`hr_location` z,`hr_department` q,`hr_assign_department` r WHERE x.`id`='$id' AND r.`costcenter_id` = z.`id` AND x.`pname_id` = r.`empname_id` AND x.`pname_id` = y.`id` AND r.`department_id`=q.`id` AND x.`status`='1'");
  $fetch = mysqli_fetch_object($ftquery);


?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Details : : Suryam Group</title>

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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Details</h4>
                        <span style="float:right;">
    <a href="mngmobpolicy.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
    </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                <fieldset>
                    <legend><h5><b>Basic info:-</b></h5></legend>
                    <div class="col-lg-12">
                                              <div class="col-lg-6">                
                                                        <div class="form-group">
                                                  <label for="personname">Name: </label>
                                                  <?php echo $fetch->fullname; ?>
                                                           
                                                </div>
                                                         </div>
                                            <div class="col-lg-6">  
                                                  <div class="form-group">
                                                    <label for="cost_center">Cost Center: </label>
                                                    <?php echo $fetch->lname; ?>
                                                    </div>
                                                </div>
                                            
                    </div>
                    <div class="col-lg-12">
                                              <div class="col-lg-6">                
                                                        <div class="form-group">
                                                  <label for="Department">Department: </label>
                                                  <?php echo $fetch->dept_name; ?>
                                                            
                                                </div>
                                                         </div>
                                            <div class="col-lg-6">  
                                                  <div class="form-group">
                                                    <label for="Head">Department Head: </label>
                                                    <?php
                                                $results = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE  `id` =".$fetch->reporting_id);
                                                $fetchs = mysqli_fetch_object($results);
                                                echo $fetchs->fullname; 
                                                    ?>
                                                   
                                                    </div>
                                                </div>
                                            
                    </div>
                    <div class="col-lg-12">
                                              <div class="col-lg-6">                
                                                        <div class="form-group">
                                                  <label for="Joining">Date Of Joining: </label>
                                                             <?php echo $fetch->date_join; ?>
                                                </div>
                                                         </div>
                                            <div class="col-lg-6">  
                                                  <div class="form-group">
                                                    <label for="Confirmation">Job Confirmation Date: </label>
                                                   <?php echo $fetch->job_conf; ?>
                                                    </div>
                                                </div>
                                            
                    </div>
                    <div class="col-lg-12">
                                              <div class="col-lg-6">                
                                                        <div class="form-group">
                                                  <label for="Amount">Amount: </label>
                                                          &#8377; <?php echo $fetch->amount; ?>
                                                </div>
                                                         </div>
                                            <div class="col-lg-6">  
                                                  <div class="form-group">
                                                    <label for="Application">Date Of Application: </label>
                                                    <?php echo $fetch->created_on; ?>
                                                    
                                                    </div>
                                                </div>
                                            
                    </div>
                    <div class="col-lg-12">
                                              <div class="col-lg-6">                
                                                        <div class="form-group">
                                                  <label for="Bank">Bank Name: </label>
                                                            <?php echo $fetch->bank_name; ?>
                                                </div>
                                                         </div>
                                            <div class="col-lg-6">  
                                                  <div class="form-group">
                                                    <label for="Security">Security Cheque Number: </label>
                                                    <?php echo $fetch->check_no; ?>
                                                    
                                                    </div>
                                                </div>
                                            
                    </div>
                    <div class="col-lg-12">
                                              <div class="col-lg-6">                
                                                        <div class="form-group">
                                                  <label for="Handset">Handset Details: </label>
                                                            <?php echo $fetch->handset; ?>
                                                </div>
                                                         </div>
                                            <div class="col-lg-6">  
                                                  <div class="form-group">
                                                    <label for="Bill">Bill Number: </label>
                                                    <?php echo $fetch->bill_no; ?>
                                                    </div>
                                                </div>
                                            
                    </div>
                    




                </fieldset>
					
					















							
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

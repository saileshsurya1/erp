<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 

		  
		if(isset($_GET['id'])){

		$id=$_GET['id'];
        
		$qry_fetch = mysqli_query($con, "SELECT x.* FROM `hr_onboarding_raise_request`x WHERE x.`status` = '1' AND x.`row_id` =". $id." ORDER BY `id` DESC");
		
		$fch_req_qry = mysqli_fetch_object($qry_fetch);

		//echo $result
		}

 ?>  



<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Details: Suryam Group</title>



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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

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

	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php //require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>

            <div id="page-wrapper" style="margin-left:0px;">

            	<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">View Details(Outstation Duty)</h4>

                        <span style="float:right;">

        <p style="color:red; font-size:15px;"><b><i>** Close the Window to Go Back Previous Page</i></b></p>

        </span>  

                    </div>

                </div>

                     

                    <!-- /.col-lg-12 -->

                    <div class="row">

                <!-- Body Starts Here -->    

		  

                <fieldset>

	                                  <legend><h5><b>Onboarding Details:-</b></h5></legend>

	                                   <div class="col-lg-12">

									        <div class="col-lg-4">				

												<div class="form-group">

									            <label for="creation_date">Creation Date: </label>

												<?php echo $fch_req_qry->creation_date; ?>

									            </div>

											</div>

											<div class="col-lg-4">	

									            <div class="form-group">

									                <label for="name">Name: </label>

									                <?php echo $fch_req_qry->reqname; ?>

											    </div>

										    </div>

											<div class="col-lg-4">	

									            <div class="form-group">

									                <label for="post">Post: </label>

													   <?php

													echo $fch_req_qry->reqpost; 

													?>

												</div>

											</div>

										</div>

										<div class="col-lg-12">

									        <div class="col-lg-4">				

												<div class="form-group">

									              <label for="department">Department: </label>

													<?php
													$deptqry1 = mysqli_query($con , "SELECT x.dept_name, x.id FROM `hr_department` x, `hr_onboarding_raise_request` y WHERE x.id = y.department AND y.id = '$fch_req_qry->id'");
													$deptq1 = mysqli_fetch_object($deptqry1);
													echo $deptq1->dept_name; 
													?>

									            </div>

											</div>

											<div class="col-lg-4">	

									            <div class="form-group">

									                <label for="location">Location: </label>

													<?php 
													$locationqry = mysqli_query($con , "SELECT x.lname FROM `hr_location` x, `hr_onboarding_raise_request` y WHERE x.id = y.location AND y.id = '$fch_req_qry->id'");
													$locationexe = mysqli_fetch_object($locationqry);
													
													echo $locationexe->lname;  
													?>

												</div>

											</div>

											<div class="col-lg-4">	

									            <div class="form-group">

									                <label for="expectedsal">Expected Salary: </label>

														<?php echo $fch_req_qry->exp_salary; ?>

												</div>

											</div>

										</div>
									<div class="sal">
										<div class="col-lg-12">

									       <div class="col-lg-4">				

												<div class="form-group">

													<label for="finalsal">Final Salary: </label>

													   <?php echo $fch_req_qry->final_salary; ?>

												</div>

											</div>

											<div class="col-lg-4">	

									            <div class="form-group">

									               <label for="basic">BASIC: </label>

									               <?php echo $fch_req_qry->basic;  ?>

												</div>

											</div>

											<div class="col-lg-4">	

									            <div class="form-group">

									               <label for="hra">HRA: </label>

									               <?php echo $fch_req_qry->hra;  ?>

												</div>

											</div>

										</div>

										<div class="col-lg-12">

											<div class="col-lg-4">	

									            <div class="form-group">

									               <label for="ca">CA: </label>

												     <?php echo $fch_req_qry->ca; ?>

												</div>

											</div>

									       <div class="col-lg-4">				

												<div class="form-group">

													<label for="ma">MA: </label>

													<?php echo $fch_req_qry->ma; ?>

									            </div>

											</div>

											<div class="col-lg-4">	

									            <div class="form-group">

									               <label for="gross">Gross: </label>

									               <?php echo $fch_req_qry->gross; ?>

												</div>

											</div>

										</div>
									</div>	
										<div class="col-lg-12">

											<div class="col-lg-4">	

									            <div class="form-group">

									               <label for="joiningdate">Joining Date: </label>

												     <?php echo $fch_req_qry->joining_date; ?>

												</div>

											</div>

									       <div class="col-lg-4">				

												<div class="form-group">

													<label for="appointedfor">Appointed For: </label>

													<?php
													echo $fch_req_qry->appontd_fr;
													?>

									            </div>

											</div>

											<div class="col-lg-4">	

									            <div class="form-group">

									               <label for="consolidated_or_not">Consolidated or Not: </label>

									               <?php echo $fch_req_qry->consolidated_or_nt; ?>

												</div>

											</div>

										</div>
										<div class="col-lg-12">
											<div class="col-lg-4">
												<div class="form-group">

									               <label for="status">Status: </label>

									               <?php echo $fch_req_qry->apprv_status; ?>

												</div>
											</div>
										</div>



  </fieldset>

</div>

</div>

            <!-- /# page wrapper -->
<?php require_once('../../footer.php'); ?>

</div> 

<!-- /#wrapper -->
<!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>
		<!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>

</body>

</html>
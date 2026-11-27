<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Details: Suryam Group</title>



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

	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

            <div id="page-wrapper">

            	<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">View Details</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

 	   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

		<span style="float:right;">

		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

		</span>	   

<fieldset>

	           <legend><h5><b>Basic info:-</b></h5></legend>



	           <?php	

					$id=$_GET['id'];

					$query = mysqli_query($con,"SELECT * FROM `hr_call_tracking` WHERE `status` = '1' AND `id` = $id");

					$fetch = mysqli_fetch_object($query);

				?>		




	<div class="col-lg-12">

			<div class="col-lg-6">				

				    <div class="form-group">

					<label for="jdno">JD No.:</label>

					    <?php echo $fetch->jd_no; ?>

					</div>

			</div>
		
		<div class="col-lg-6">				
					
				    <div class="form-group">

					<label for="job_title">Job Title:</label>

					    <?php echo $fetch->job_title; ?>

					</div>

			</div>		
			

	</div>	
	
	<div class="col-lg-12">

			<div class="col-lg-6">				

				    <div class="form-group">

					<label for="name">Name: </label>

					    <?php echo $fetch->name; ?>

					</div>

			</div>

			<div class="col-lg-6">	

            <div class="form-group">

                <label for="contact">Contact: </label>

                <?php echo $fetch->contact; ?>

			</div>

			</div>

	</div>

	<div class="col-lg-12">

			<div class="col-lg-6">				

				    <div class="form-group">

					<label for="email">Email:</label>

					    <?php echo $fetch->email; ?>

					</div>

			</div>

			<div class="col-lg-6">	

				<div class="form-group">

                <label for="experience">Experience: </label>

                <?php echo $fetch->experience; ?>

				</div>

			</div>

	</div>

	<div class="col-lg-12">

        <div class="col-lg-6">				

            <div class="form-group">

              <label for="location">Location</label>

              <?php echo $fetch->location;  ?>

            </div>

		</div>

		<div class="col-lg-6">	

            <div class="form-group">

              <label for="ctc">CTC: </label>

              <?php echo $fetch->ctc; ?>

			</div>

		</div>

	</div>

	<div class="col-lg-12">

			<div class="col-lg-6">				

				<div class="form-group">

					<label for="remark">Remarks:</label>

					    <?php echo $fetch->remarks; ?>

				</div>

			</div>

			<div class="col-lg-6">	

				<div class="form-group">

              <label for="pgrad">Created on: </label>

              <?php echo $fetch->created_on; ?>

				</div>

			</div>

	</div>

	<div class="col-lg-12">

        <div class="col-lg-6">				

			<div class="form-group">

              <label for="status">Status:</label>

					    <?php echo $fetch->is_shortlisted; ?>

            </div>

		</div>

		<div class="col-lg-6">	

           

		</div>

	</div>

</fieldset>

</div>



 <!--row ends here-->

            </div>

            <!-- /# page wrapper -->

	



<?php require_once('../footer.php'); ?>



</div> 

<!-- /#wrapper -->





<!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

</body>

</html>





         



          
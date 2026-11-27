<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
if(isset($_GET['id1'])){
	$id = $_GET['id1'];
}

/*if (isset($_POST['acceptofr'])) {
    $id=$_GET['did'];
    $accpt = $_POST['acceptance'];

    $upqry=mysqli_query($con, "UPDATE hr_onboarding_raise_offerltr SET acceptance_status = '$accpt' WHERE row_id=".$id);

	$msg = "Data Updated Successfully.";

	$chkdata = mysqli_query($con,"SELECT x.* FROM `hr_employee_service_register` x WHERE x.`ref_id` = $id");

    $fetch_chk = mysqli_num_rows($chkdata);

	if($accpt == 'Accepted' && $fetch_chk==0){
		header('Location: empreg_newemp.php?id1='.$id);
	}
	else {
		header('Location: redirect_pg.php?id1='.$id);
	}
}*/
?>

	<!DOCTYPE html>
	<html lang="en">
		<head>	
			<meta charset="utf-8">        
			<meta http-equiv="X-UA-Compatible" content="IE=edge">        
			<meta name="viewport" content="width=device-width, initial-scale=1"> <title>Onboarding Process : Suryam Group</title>        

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

			<!--[if lt IE 9]><script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>        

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

		    <script type="text/javascript">
		       	function CheckEvent(){
				   var slct = document.getElementById("acceptance").value;
				   alert(slct);

				    if (slct == "Accepted") {
					   //alert("redirected");
					   document.location.href = 'http://localhost/erp/basic/hr/mngempsrvc.php',true;
				    }
			   	}
		  	</script>

		  	<script>
		  		function close_window() {
			  		if (confirm("Close Window?")) {
						close();
			  		}
				}
		   </script>
		</head>

    	<body>
			<div id="wrapper" style="background-color: #5cb85c1a;">

				<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;text-align: center;font-size: 35px;color: whitesmoke;font-style: oblique;min-height: 79px;">
					WELCOME TO GROUPSURYA...
				</nav>

        		<!-- Navigation -->

        		<div id="page-wrapper" class="pgw" style="margin-left:0px;">
				    <div class="col-lg-12">
		                <!--<span style="float:right;"><button onClick='javascript:window.location.href="mngmpwr_approve.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>-->
		                <h4 class="page-header" style="border-bottom:0px;"></h4>
		            </div>

            <div class="row">

			<div class="col-lg-12">

			<div class="pg" style="text-align: center;font-size: 25px;color: red;">

			<?php //echo $id; ?>

			<p>You Already have Registered in Employee Service Register...<a href="onboarding_offerltr_acceptance_format.php?did=<?php echo $id; ?>">Go Back</a> or close the window...</p>

			<p>Thank You</p>

			</div>

			</div>

				<?php
				if(isset($_GET['id1'])){
					$id = $_GET['id1'];
					echo $id;
				}?>

                <!-- Body Starts Here -->   

                <!--<form method="post" name="acceptance_frm" onsubmit="return CheckEvent()">

					<div class="col-lg-12">

					<div class="col-lg-4">

					&nbsp;

					</div>

					<div class="col-lg-4">

					<?php //if(isset($msg)) { ?>

					<?php //echo "<i style=color:#33D15B;>".$msg."</i>";  

					//} else {

						//echo "<i style=color:red;>".'**Please Select to Update Your Status'."</i>";

					//}?>

					</div>

					<div class="col-lg-4">

					&nbsp;

					</div>

					</div>

                    <div class="col-lg-12">

					

					   <div class="col-lg-4">

					   &nbsp;

					   </div>



						<div class="col-lg-4">



							<div class="form-group">



                                   <label for="acceptance" style="font-size: 15px;">Choose to Accept/Reject Offer-</label>

								   

								   <select name="acceptance" id="acceptance" class="form-control" required>



                                    <option value="">--Select--</option>



                                    <option value="Accepted">Accept</option>



                                    <option value="Rejected">Reject</option>



                                   </select>



							</div>

								

						    <div class="form-group">



                            <input type="submit" name="acceptofr" id="acceptofr"  value="SUBMIT" class="btn btn-success mr-2" style="margin-bottom:20px;">



                            </div>		



                        </div>

						

						<div class="col-lg-4">

						&nbsp;

						

					   </div>



                          

					</div>

			    </form>-->

                    

					

				

				

				  <!-- //Body Ends Here -->    	



                    



                <!-- /.row -->



            </div>



            <!-- /#page-wrapper -->



       



        </div>



        <!-- /#wrapper -->

		<!-- Metis Menu Plugin JavaScript -->



        <script src="../js/metisMenu.min.js"></script>



		<?php //require_once('../footer.php'); ?>   



        <!-- Custom Theme JavaScript -->



        <script src="../js/startmin.js"></script>

        

		



	</div>

    </body>



</html>
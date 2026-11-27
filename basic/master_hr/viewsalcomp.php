<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php 

          $uid=$_GET['uid'];
			//echo "$uid";
          $query = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND unique_id='$uid'");

          //$fetch = mysqli_fetch_object($query);

?>  



<!DOCTYPE html>

<html lang="en">

<head>
<style>
.heading {
	text-align:center;
}
</style>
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

<script>
$('.backbtn').click(function() {
    alert("hi"); 
});​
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

                        <span style="float:right;">

					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

						</span>
					</div>

                     

                    <!-- /.col-lg-12 -->
				</div>

 	   

                <!-- /.row -->

<div class="row">

                <!-- Body Starts Here -->    

		  

<fieldset>
<legend><h5><b>Salary Component Details:-</b></h5></legend>

        <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-bordered" style="text-align: center; width:50%">

                                        <thead> 

                                            <tr> 
												<th class="heading">#</th>

                                                <th class="heading">Grade</th>

                                                <th class="heading">Description</th>

                                                <th class="heading">Basic</th>

                                                <th class="heading">HRA</th>

                                                <th class="heading">CA</th>

                                                <th class="heading">MA</th>

                                                <th class="heading">Total</th>
											</tr> 

                                        </thead> 

                                         <tbody>

                                          <?php 

                      

                      //$expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_cv_shortlisting_format` x , `hr_cv_experience` y WHERE x.unique_id = y.unique_id AND x.row_id = $id AND y.status = '1'");
					//$query = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND y.row_id=".$id);
                          

                $i=1;

                     while($exp = mysqli_fetch_object($query)){

                   ?>

										<tr> 

                                                <td><?php echo $i; ?></td> 

                                                <td><?php echo $exp->grade; ?></td>

                                                <td> <?php echo $exp->description; ?></td>

                                                <td><?php echo $exp->basic; ?></td> 

                                                <td><?php echo $exp->hra; ?></td>

                                                <td><?php echo $exp->ca; ?></td>

                                                <td><?php echo $exp->ma; ?></td>

                                                <td><?php echo $exp->total; ?></td>

										</tr> 
										<?php $i++;} ?>

                                             </tbody>

                                            </table>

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
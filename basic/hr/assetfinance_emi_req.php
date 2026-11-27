<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: assetfinance_emi_req.php
            # About Page: This page is used for fetching raised asset finance emi request .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 

            # Modification By: Sradha Suman Behera
            # Modification Date:2022-02-11 

            # Linked Page(s): assetfinance_emi_req1.php
            # Database Tables: hr_assetfinance_request,hr_assetfinance_cheque_details,hr_assetfinance_emi_month_details
        -->
<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Asset Finance EMI Request: Suryam Group</title>

		<style>
		#abd:active {
			background: red !important;
			}
		</style>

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
	
	
	
	<!-- Data tables start-->
		<!-- jQuery Data Table CDN -->
<link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">


		<!--  Data tables end// -->
        
		

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->
	

<script>

$(document).ready(function() { 

  startclock ();

});

</script>
<!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
		

<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({
      format:'YYYY-MM',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->

	</head>
<body>

   <div id="wrapper">
<!-------------------------------------------Navigation for header and side bar------------------------------------------------->
   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			   <?php require_once('../header.php'); // include Header Portion ?>

			   <?php require_once('../menu.php'); // include Menu Portion ?>

            </nav>
<!----------End of Navigation---------------------------->
			
<!--------------------------------------------Page Wrapper---------------------------------->
	   <div id="page-wrapper">

            <div class="row"><!--------------------------------Form Start------------------------------------------>
               <form Action="assetfinance_emi_req1.php" method="get">
                    <div class="col-lg-12">

                    <div id="header"><h4 class="page-header">Asset Finance EMI Request</h4></div>
					
                       
						
						<div class="col-lg-3" style="padding-bottom:7px;">
						<label for="org_id">Organisation</label>
					<select name="org_id" id="org_id" class="form-control" required>
										<option value="">--Select Organisation--</option>
											<?php
												$eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->organisation .'</option>';
														}
											?>
						</select>
                 
					</div>
					<div class="col-lg-3" style="padding-bottom:7px;">
						<label for="my_details">Select Year and Month</label>
					
						<div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="my_details" id="datepicker1" class="form-control " placeholder="mm-yyyy" autocomplete="off" required>
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
					</div>
						
	                </div>
					<div class="col-lg-12" style="margin-top:10px; margin-left:15px; padding-bottom:15px;">	
					<input type="submit" name="getemi" value="RAISE" class="btn btn-success mr-2" >
					
                    </div>
					
				</form>
				<!-- panel heading ends-->


								 	<table class="table table-striped" id="table">

								 		<thead> 

											<tr> 

												<th>#</th>
                                                
                                                
												<th>Date</th>

												<th>Year</th>

												<th>Month</th>

												<th>Amount</th>

												<th>Operations</th> 

											</tr> 

										</thead> 

										 <tbody>

										 	

<?php 


				  	$result = mysqli_query($con,"SELECT SUM(amount_paid) as amount, my_details, update_on FROM `hr_assetfinance_emi_month_details` WHERE update_on!='0000-00-00 00:00:00' GROUP BY my_details ORDER BY update_on DESC");

				 

					$total_results = mysqli_num_rows($result);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message="NO RECORDS FOUND.";

						}



						$i=1;

				    while($fetch=mysqli_fetch_object($result))

					    {
				?>

	                                    <tr> 

												<td><?php echo $i; ?></td> 

												

												<td><?php $update_date=$fetch->update_on;
													$upd_date=date('Y-m-d', strtotime($update_date));
													echo $upd_date;?></td> 
												<td> <?php $year1=$fetch->my_details;
													$year=date('Y', strtotime($year1)); 
	                                                  echo $year; ?></td>

												<td><?php $months=date('F', strtotime($year1)); 
													echo $months;?></td>

												<td>&#8377;<?php echo $fetch->amount;  ?> </td>

												<td><a href="viewmonthly_afemidetails.php?id=<?php echo $fetch->my_details; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

													
												</td>

										</tr> 

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  /*if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";

    }*/

?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 

 /*if(!isset($_GET['p_name']))

    {

   echo $pagination;

    } 
*/
?>



								 </div>

								<!-- /.table-responsive -->

								

							

							<!-- panel body ends-->
				
				
            <!-- / .col-lg-12><!-- /row ends here -->
        </div><!-- /row ends here -->

     
<?php require_once('../footer.php'); ?>


	</div>
<!-- /#wrapper -->


 <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

<!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
	
<!-- All Request Tables - call -->
        <script>
            $(document).ready(function() {
				
                $('#table').DataTable();
				
            })
        </script>

</body>

</html>
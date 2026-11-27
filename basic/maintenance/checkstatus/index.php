<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Track Complaint Status | Suryam International</title>

	<!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS For This Page Only-->
        <link href="../../css/custom.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../../images/favicon.png" />

		<script>
			$(document).ready(function() {
				$("#trackstatus").click(function() {
					var ticket_number = $("#ticket_number").val();

					if( ticket_number ==''){
					    $('#ticket_number').css("border","2px solid #ec1313");
					    alert("Kindly Enter The Complaint Ticket Number");
					    $('#ticket_number').focus();
					    return false;
				  	}
				  	else {
				  		return true;
				  	}
				});
			});
		</script>

</head>
<body>
	<div id="wrapper">
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
			<div class="navbar-header">
				<img src="../../images/logo.png" class="navbar-brand" style="height: 70px; width: 175px;">
	        </div>
		</nav>

		<div id="page-wrapper">
			<div class="row">
                <div class="col-lg-12">
                    <center><h3 class="page-header" style="margin-top: 60px; font-weight: bolder; color: #921212;">Track Your Complaint</h3></center>
                </div>
            </div>

            <div class="row">
            	<div class="col-lg-12">
            		<fieldset style="border: 1px solid #dc682496;">
            			<div class="trackingform" style="margin-left: 20px;">
            				<h4 style="font-weight: bolder;">Track Complaint Status</h4>
            				<p><span style="color: red;">*</span> Indicates a required field</p>

            				<div class="jumbotron" style="margin-right: 20px;">
            					<form name="form" method="get" class="forms-sample" style="margin-top: -20px;">
            						<div class="row">
	            						<div class="col-lg-3">
			        						<p style="font-size: 18px;"><span style="color: red;">*</span> Ticket Number :</p>
			        					</div>
			        					<div class="col-lg-6">
			        						<input type="text" name="ticket_number" id="ticket_number" class="form-control" autocomplete="off">
			        					</div>
            						</div>
            						<div class="row">
            							<div class="col-lg-9">
            								<input type="submit" id="trackstatus" value="Search" class="btn btn-success mr-2" style="float: right; margin-top: 10px; margin-bottom: -20px;">
            							</div>
            						</div>
            					</form>
            				</div>
            			</div>
            		</fieldset>
            	</div>

            	<script type="text/javascript">
		            $(document).ready(function(){
		                $('#trackstatus').on('click', function(event) {
		                     $('#trackinfo').show();
		                });
		            });
		        </script>

            	<div class="col-lg-12" name="trackinfo" id="trackinfo" style="margin-top: 30px;">

            		<?php if (isset($_GET['ticket_number'])) { ?>
            		<fieldset style="border: 1px solid #dc682496;">
            			<h4 style="text-align: center; font-weight: bolder;">Status Of Complaint Ticket Number <span style="color: #921212">#<?php echo $_GET['ticket_number']; ?></span></h4><hr>
		        			<table class="table table-striped">
		        				<thead>
		        					<tr>
		        						<th>#</th>
		        						<th>Report Date</th>
		        						<th>Work Update</th>
		        						<th>Status</th>
		        					</tr>
		        				</thead>
		        				<?php

							    	$ticket_number = $_GET['ticket_number'];

							        $query = mysqli_query($con, "SELECT x.*,y.sname FROM `main_sitereports` x, `fin_status` y WHERE x.`ticket_number` LIKE '%$ticket_number%' AND x.`complaint_status`= y.`id` AND x.`status`='1'");

							        $total_records = mysqli_num_rows($query);
							       //echo $total_records;
							        if ($total_records == 0) {
							        	$err_msg = "Ticket Number is not valid. Enter a valid number and try again.";
							        }

							        $i = 1;

							        while ($fetch = mysqli_fetch_object($query)) {  
								?>
		        				<tbody>
		        					<tr>
		        						<td><?php echo $i; ?></td>
		        						<td><?php $dt=$fetch->created_on; echo date("d/m/Y", strtotime("$dt")); ?></td>
		        						<td><?php echo $fetch->wrkdtls; ?></td>
		        						<td><?php echo $fetch->sname; ?></td>
		        					</tr>
		        				</tbody>
		        				<?php $i++;	} ?>

	        					<?php // Error Message For Record Not Found.
									if(isset($err_msg))
									{
									echo "<tr align='center'><td colspan='4' style='font-weight: bolder; color: #b90000;'> $err_msg </td></tr>";
									}
								?>
		        				
		        			</table>
            		</fieldset>	
            		<?php } ?>
            	</div>
            </div>
		</div>

		<footer class="footer" style="left: 0; bottom: 0; width: 100%; text-align: center;">
			<p style="margin-top: 20px;">&copy; <?php echo date('Y'); ?> All Rights Reserved | Developed by <a style="text-decoration:none;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></p>
		</footer>
	</div>
</body>
</html>
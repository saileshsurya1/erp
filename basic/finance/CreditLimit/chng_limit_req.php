<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification 
?>
<?php //error_reporting(0); 
?>

<?php
if (isset($_POST['upcrdtsbmt'])) // Add query
{

	if ($_GET['type'] == 'Joborder') {

		$upd_id = $_GET['id'];
		$credit_limit_type = $_GET['type'];
		$created_on = date('Y-m-d H:i:s');
		$vndr_id = $_POST['vndr_id'];
		$jo_no = $_POST['jo_no'];
		$job_value = $_POST['job_value'];
		$vendor_credit_prcnt = $_POST['vendor_credit_prcnt'];
		$gst_amount = $_POST['gst_amount'];
		$vendor_amount = "";
		$messageoverall = $_POST['messageoverall'];
		$qryvndr = mysqli_query($con, "UPDATE `prj_credit_lmt_vndr` SET `credit_type`='$credit_limit_type', `vndr_id` = '$vndr_id', `jo_no` = '$jo_no', `job_value` = '$job_value', `vendor_credit_prcnt` = '$vendor_credit_prcnt', `vendor_amount` = '$vendor_amount',`gst_amount` = '$gst_amount', `created_on` =  '$created_on' , `status` = '1',`is_approve`= '0',`second_is_approve`='0',`messageoverall`='$messageoverall' WHERE id = $upd_id");

		if ($qryvndr) {
			$msg = "Vendor Credit Limit For Joborder Updated Successfully.";
			echo "<script>window.location.href = 'vw_credit_limit_req.php?msg=$msg';</script>";
		}
	}

	if ($_GET['type'] == 'Overalllimt') {

		$upd_id = $_GET['id'];
		$credit_limit_type = $_GET['type'];
		$created_on = date('Y-m-d H:i:s');
		$vndr_id = $_POST['vndr_id'];
		$mymsg = $_POST['mymsg'];
		$v_amount = $_POST['v_amount'];
		echo $stdate = $_POST['stdate']; 
		echo $endate = $_POST['endate']; 
		echo "UPDATE `prj_credit_lmt_vndr` SET `credit_type`='$credit_limit_type', `vndr_id` = '$vndr_id', `vendor_amount` = '$v_amount',`fromdt`=$stdate,`todt_Expdt`=$endate, `created_on` =  '$created_on' , `status` = '1',`is_approve`= '0',`second_is_approve`='0' ,`messageoverall`='$mymsg' WHERE id = $upd_id";
		exit();
		$qryvndr = mysqli_query($con, "UPDATE `prj_credit_lmt_vndr` SET `credit_type`='$credit_limit_type', `vndr_id` = '$vndr_id', `vendor_amount` = '$v_amount',`fromdt`='$stdate',`todt_Expdt`='$endate', `created_on` =  '$created_on' , `status` = '1',`is_approve`= '0',`second_is_approve`='0' ,`messageoverall`='$mymsg' WHERE id = $upd_id");
		if ($qryvndr) {
			$msg = "Vendor Credit Limit For Overalllimt Updated Successfully.";
			echo "<script>window.location.href = 'vw_credit_limit_req.php?msg=$msg';</script>";
		}
	}
}
?>


<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
	$id = $_GET['id'];
	$fetchupd = mysqli_query($con, "SELECT x.*,x.id as orid, y.* FROM `prj_order` x, `prj_order_details` y WHERE x.`id`=$id AND x.unique_id = y.unique_id");
	$rowupd = mysqli_fetch_array($fetchupd);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php if (isset($_GET['id'])) {
				echo "Update Credit Limit Request :";
			} else {
				echo "Credit Limit Request :";
			} ?> : Suryam Group</title>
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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
	<!-- jQuery -->
	<script src="../../js/jquery.min.js"></script>
	<!-- Bootstrap Core JavaScript -->
	<script src="../../js/bootstrap.min.js"></script>
	<link rel="shortcut icon" href="images/favicon.png" />
	<style>
		label {
			text-align: center;
		}

		.glyphicon {
			line-height: 0 !important;
		}
	</style>
	<!-- DATETIMEPICKER CDNs -->
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
	<!-- DATETIMEPICKER CDNs -->

	<!--Clock-->
	<script src="../../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->

	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

	<script>
		$(document).ready(function() {
			startclock();
		})
	</script>

	<script>
		$(function() {
			$('#datetimepicker1,#datetimepicker2').datetimepicker({
				format: 'YYYY-MM-DD'
			});
		});
	</script>

	<script>
		$(document).ready(function() {
			$('#vndr_id').selectize({
				sortField: 'text'
			});
			$('#suplr_id').selectize({
				sortField: 'text'
			});
			$('#emplr_id').selectize({
				sortField: 'text'
			});
		});
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$("#vendor_credit_prcnt").keyup(function() {
				var gst = parseInt($("#vendor_credit_prcnt").val());
				var total = parseInt($("#credit_prcnt").val());
				if (gst > total) {
					alert("Credit Amount Can't Be More Than JO Value");
					$("#vendor_credit_prcnt").val(total);
				}
			});
		});
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$("#vendor_credit_prcnt").change(function() {
				var unit = parseFloat($("#job_value").val());
				var gst = parseFloat($("#vendor_credit_prcnt").val());
				var basic = parseFloat((unit * gst) / (100)).toFixed(2);
				$("#gst_amount").val(basic);

			});
		});
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$("#vendor_credit_prcnt").keyup(function() {
				var unit = parseFloat($("#job_value").val());
				var gst = parseFloat($("#vendor_credit_prcnt").val());
				var basic = parseFloat((unit * gst) / (100)).toFixed(2);
				$("#gst_amount").val(basic);

			});
		});
	</script>
</head>

<body>
	<div id="wrapper">
		<!-- Navigation -->
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
			<?php require_once('../../header.php'); // include Header Portion 
			?>
			<?php require_once('../../menu.php'); // include Menu Portion 
			?>
		</nav>
		<div id="page-wrapper">
			<div class="row">
				<div class="col-lg-12">
					<h4 class="page-header"><?php if (isset($_GET['id'])) {
										echo "Update Details :";
									} else {
										echo "Credit Limit Request :";
									} ?></h4>

					<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the credit limit request form.</span>
				</div>
				<!-- /.col-lg-12 -->
			</div>

			<!-- /.row -->
			<div class="row">
	
				<span style="float:right;">
					<button onClick='javascript:location.href="vw_credit_limit_req.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php
				if (isset($msg)) {
					echo "<b style=color:#2e5f77;>" . $msg . "</b>";
					echo "<br>";
				}
				?>

				<form name="form" method="post" class="forms-sample">
					<fieldset>
						<legend>
							<h5><b>Credit Limit Request:</b></h5>
						</legend>
					</fieldset>

					<?php

					$edit_id = $_GET['id'];
					$qryedit = mysqli_query($con, "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.id = $edit_id AND x.vndr_id = y.id AND x.status ='1' ");
					$ftchqry = mysqli_fetch_object($qryedit);
					if ($_GET['type'] == 'Joborder') {
						?>

						<fieldset style="margin-top: 20px;">
							<legend>
								<h6><b>Vendor Credit Limit</b></h6>
							</legend>
							<div class="col-lg-12">
								<div class="col-lg-2">
									<div class="form-group">
										<label for="name">Vendor Name</label>
										<?php
										$ven = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
										$ftchmat = mysqli_query($con, $ven);
										?>
										<select name="vndr_id" id="vndr_id" class="form-control" readonly>
											<?php
											if (isset($_GET['id'])) {
												echo "<option value='" . $ftchqry->vndr_id . "'>" . $ftchqry->vendor_name . "</option>";
											}
											?>

										</select>
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<label for="jo_no">Job Order No</label>
										<input type="text" name="jo_no" id="jo_no" class="form-control" placeholder="Enter JO No" autocomplete="off" readonly value="<?php echo $ftchqry->jo_no; ?>">
										<!-- <input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftchqry->unique_id; ?>"> -->
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<label for="job_value">Job Order Value</label>
										<input type="text" name="job_value" id="job_value" placeholder="Enter Job value" class="form-control" autocomplete="off" readonly value="<?php echo $ftchqry->job_value; ?>">
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<label for="credit">Credit %</label>
										<input type="hidden" name="credit_prcnt" id="credit_prcnt" value="100" onKeyPress="return validateNumber(event)" class="form-control" autocomplete="off">

										<input type="text" name="vendor_credit_prcnt" id="vendor_credit_prcnt" required placeholder="Enter Credit %" class="form-control" autocomplete="off" value="<?php echo $ftchqry->vendor_credit_prcnt; ?>">
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<label for="amount">Credit Amount</label>
										<input type="text" name="gst_amount" onKeyPress="return validateNumber(event)" required id="gst_amount" placeholder="Enter Amount" class="form-control" autocomplete="off" value="<?php echo $ftchqry->gst_amount; ?>">
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<label for="amount">Message</label>
										<textarea name="messageoverall" id="messageoverall" placeholder="Enter Message" required class="form-control" autocomplete="off"><?php echo $ftchqry->messageoverall; ?></textarea>
									</div>
								</div>
							</div>
						</fieldset>


						<?php
					} else { ?>

						<fieldset style="margin-top: 20px;">
							<legend>
								<h6><b>Vendor Credit Limit</b></h6>
							</legend>
							<div class="col-lg-12">
								<div class="col-lg-3">
									<div class="form-group">
										<label for="name">Vendor Name</label>
										<?php
										$ven = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
										$ftchmat = mysqli_query($con, $ven);
										?>
										<select name="vndr_id" id="vndr_id" class="form-control">
											<?php
											if (isset($_GET['id'])) {
												echo "<option value='" . $ftchqry->vndr_id . "'>" . $ftchqry->vendor_name . "</option>";
											}
											?>
										</select>
									</div>
								</div>
								 
								<div class="col-lg-3">
									<div class="form-group">
										<label for="amount">From Date</label>
										<input type="date" name="stdate" id="stdate"  class="form-control" required autocomplete="off" value="<?php echo $ftchqry->fromdt;?>">
									</div>
								</div>
								<div class="col-lg-3">
									<div class="form-group">
										<label for="amount">To Date (Expiry Date)</label>
										<input type="date" name="endate" id="endate" class="form-control" required autocomplete="off" value="<?php echo $ftchqry->todt_Expdt; ?>">
									</div>
								</div>
								<div class="col-lg-3">
									<div class="form-group">
										<label for="amount">Amount</label>
										<input type="text" name="v_amount" id="v_amount" placeholder="Enter Amount" class="form-control" required autocomplete="off" value="<?php echo $ftchqry->vendor_amount; ?>">
									</div>
								</div>
								</div>
								<div class="col-lg-12">
								<div class="col-lg-3">
									<div class="form-group">
										<label for="amount">Message</label>
										<textarea name="mymsg" id="mymsg" placeholder="Enter Message" class="form-control" required autocomplete="off"><?php echo $ftchqry->messageoverall; ?></textarea>
									</div>
								</div>
								</div>
							</div>
						</fieldset>
					<?php
					}
					?>
					<div class="col-lg-12">
						<input type="submit" name="<?php if (isset($_GET['id'])) {
												echo "upcrdtsbmt";
											} else {
												echo "crdtsbmt";
											} ?>" id="crdtsbmt" value="<?php if (isset($_GET['id'])) {
																												echo "UPDATE";
																											} else {
																												echo "SUBMIT";
																											} ?>" class="btn btn-success mr-2" style="float:right;">
					</div>
				</form>
				<p style="padding-top:20px;">&nbsp;</p>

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

	<script>
		$(function() {
			$("#datepicker").datepicker({
				changeMonth: true,
				changeYear: true,
				yearRange: "-100:+0",
				dateFormat: "dd MM yy"
			});
		});
	</script>
</body>

</html>
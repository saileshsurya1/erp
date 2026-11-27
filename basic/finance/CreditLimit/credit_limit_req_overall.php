<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  ?>
<?php require_once '../../new_header.php' ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<?php
if (isset($_POST['crdtsbmt'])) // Add query
{
	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");
	$vndr_id = $_POST['vndr_id'];
	$gst_amount = $_POST['gst_amount'];
	$stdate = $_POST['stdate'];
	$endate = $_POST['endate'];
	$v_amount = $_POST['v_amount'];
	$created_by = $_SESSION['ERP_SESS_ID'];
	$mymsg =  $_POST['mymsg'];
	$activeDatesCount = 0;
	$todayTimestamp = strtotime(date('Y-m-d'));
	$testExit = mysqli_query($con, "SELECT todt_Expdt FROM `prj_credit_lmt_vndr` WHERE `vndr_id`=$vndr_id AND second_is_approve ='1'");
	while ($row = mysqli_fetch_object($testExit)) {
		$todt_Expdt = strtotime($row->todt_Expdt);
		$today = date('Y-m-d');
		if ($todt_Expdt >= $todayTimestamp) {
			$activeDatesCount++;
		}
	}
	if ($activeDatesCount >= 2) {
		echo "<script>alert('You have Already Two number of Active Expiry Date For the Same Vendor, You can not Assign more. After expiry date You will again')</script>";
		echo "<script>window.location.href = 'vw_credit_limit_req_overall.php';</script>";
	} else {

		$qryvndrs = mysqli_query($con, "INSERT INTO `prj_credit_lmt_vndr` (`credit_type`,`unique_id`,`vndr_id`,`vendor_amount`,`fromdt`,`todt_Expdt`,`created_on`,`status`,`stage`,`created_by`) VALUES ('Overalllimt','$random','$vndr_id','$v_amount','$stdate','$endate','$created_on','0','0','$created_by')");
		$last_id = mysqli_insert_id($con);

		$squeryl = mysqli_query($con, "INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`status`,`stage`,`approve_date`,`appv_ip`) VALUES ('$last_id','$mymsg','$created_by','0','0','$created_on', $user_ip)");

		$fetch1 = mysqli_query($con, "SELECT * FROM `prj_vendor` where `id`=" . $vndr_id);
		$get_res1 = mysqli_fetch_object($fetch1);
		$res = $get_res1->vendor_name;
		$frstapprvr = "82";
		$status_type = "Added";
		$notmsg = "Credit Limit For Vendor " . $res . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For First Stage Approval ";
		sendWfnotification($con, $notmsg, $last_id, "Credit Limit", "", "", $frstapprvr, "finance/CreditLimit/vw_credit_limit_req_overall.php", $created_by);

		if ($qryvndrs) {
			$msg = "Vendor Credit Limit Generated Successfully.";
			echo '<script>alert("' . $msg . '");</script>';
			echo '<script>location.href="vw_credit_limit_req_overall.php"</script>';
		}
	}
}
?>
<style type="text/css">
	.iti {
		position: relative;
		display: block;
	}
</style>
<div id="page-wrapper">
	<section class="top-sec">
		<div class="panel panel-default mt-2">
			<div class="panel-heading" style="background-color: #fdf8f3;">
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
						<h4 class="m-0" style="color:chocolate;font-weight:bold">Vendor Credit Limit Request :</h4>
					</div>
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
						<div class="list_icon text-right mt-1">
							<a href="vw_credit_limit_req.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
						</div>
					</div>
				</div>
			</div>
			<div class="panel-body p-1">
				<form id="creditForm" class="form-row" method="post">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="name">Vendor Name</label>
								<?php
								$ven = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
								$ftchmat = mysqli_query($con, $ven);
								?>
								<select name="vndr_id" id="vndr_id" class="form-control select2">
									<option value="">Select Vendor</option>
									<?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
										<?php echo "<option value='" . $rowm->id . "'>" . $rowm->vendor_name . "</option>"; ?>
									<?php } ?>
								</select>
								<strong style="color:red;font-size: 10px;" id="vnderror"></strong>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="amount">From Date</label>
								<input type="date" name="stdate" id="stdate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>">
								<strong style="color:red;font-size: 10px;" id="stdateError"></strong>
							</div>
						</div>

						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="amount">To Date (Expiry Date)</label>
								<input type="date" name="endate" id="endate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>">
								<strong style="color:red;font-size: 10px;" id="endateError"></strong>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="amount">Amount</label>
								<input type="text" name="v_amount" id="v_amount" placeholder="Enter Amount" class="form-control" autocomplete="off">
								<strong style="color:red;font-size: 10px;" id="vamountError"></strong>
							</div>
						</div>
					</div>
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
							<div class="form-group">
								<label for="amount">Message</label>
								<textarea name="mymsg" id="mymsg" placeholder="Enter Message" class="form-control" autocomplete="off"></textarea>
								<strong style="color:red;font-size: 10px;" id="mymsgError"></strong>
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
							<div class="form-group text-right" style="margin-top:39px!important">
								<input type="submit" name="crdtsbmt" id="crdtsbmt" value="SUBMIT" class="btn btn-success">
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>


		<!-- </section> -->
	</section>
</div>

<script>
	$('#v_amount').keypress(function(evt) {
		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;
		if (charCode == 8 || charCode == 37) {
			return true;
		} else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
			return false;
		} else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
			return false;
		}
		return true;
	});
	$(document).ready(function() {
		$("#crdtsbmt").click(function() {
			var v_amount = $("#v_amount").val();
			var mymsg = $("#mymsg").val();
			var vndr_id = $("#vndr_id").val();
			var stdate = $("#stdate").val();
			var endate = $("#endate").val();

			if (vndr_id == '') {
				$('#vndr_id').css("border", "1px solid red");
				$("#vnderror").html('Please Choose Vendor Name');
				setTimeout(function() {
					$('#vndr_id').css("border", "1px solid #ccc");
					$("#vnderror").html('');
				}, 3000);
				return false;
			} else if (stdate == '') {
				$('#stdate').css("border", "1px solid red");
				$("#stdateError").html('Please Enter From Date');
				setTimeout(function() {
					$('#stdate').css("border", "1px solid #ccc");
					$("#stdateError").html('');
				}, 3000);
				return false;
			} else if (endate == '') {
				$('#endate').css("border", "1px solid red");
				$("#endateError").html('Please Enter To Date');
				setTimeout(function() {
					$('#endate').css("border", "1px solid #ccc");
					$("#endateError").html('');
				}, 3000);
				return false;
			} else if (v_amount == '') {
				$('#v_amount').css("border", "1px solid red");
				$("#vamountError").html('Please Enter Amount');
				setTimeout(function() {
					$('#v_amount').css("border", "1px solid #ccc");
					$("#vamountError").html('');
				}, 3000);
				return false;
			} else if (mymsg == '') {
				$('#mymsg').css("border", "1px solid red");
				$("#mymsgError").html('Please Enter Message');
				setTimeout(function() {
					$('#mymsg').css("border", "1px solid #ccc");
					$("#mymsgError").html('');
				}, 3000);
				return false;
			} else {
				return true;
			}
		});

	});
</script>

<?php require_once('../../new_footer.php'); ?>
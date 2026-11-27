<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once('function.php');
include_once "../../../erp_reports/all_activity/function.php";

$module          = "Finance";
$sub_module      = "Credit Limit";
$sub_sub_module  = "Vendor Credit Limit";
$created_by      = $_SESSION['ERP_SESS_ID'];

if (isset($_POST['crdtsbmt'])) // Add query
{
	$random     = date("Ymdhis");
	$vndr_id    = mysqli_real_escape_string($con, $_POST['vndr_id']);
	$v_amount   = mysqli_real_escape_string($con, $_POST['v_amount']);
	$stdate     = mysqli_real_escape_string($con, $_POST['stdate']);
	$endate     = mysqli_real_escape_string($con, $_POST['endate']);
	// $gst_amount = $_POST['gst_amount'];
	$created_on = date('Y-m-d H:i:s');
	$mymsg      = mysqli_real_escape_string($con, $_POST['mymsg']);
	if (isset($_FILES['file'])) {
		$fileTmp  = $_FILES['file']['tmp_name'];
		$fileName = $_FILES['file']['name'];
		$ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

		$uniqId      = uniqid("file_", true) . '.' . $ext;
		$uploadPath  = __DIR__ . '/uploads/';
		$destination = $uploadPath . $uniqId;

		if (move_uploaded_file($fileTmp, $destination)) {
			$compressedFile = compressFile($destination, $destination, $ext);
			$attachment = basename($compressedFile);
		}
	}
	mysqli_begin_transaction($con);
	try {
		$main_query = mysqli_query($con, "INSERT INTO `prj_credit_lmt_vndr` (`credit_type`,`unique_id`,`vndr_id`,`vendor_amount`,`fromdt`,`todt_Expdt`,`status`,`stage`,`created_by`,`created_on`,`attmt`) VALUES ('Overalllimt','$random','$vndr_id','$v_amount','$stdate','$endate','0','0','$created_by','$created_on','$attachment')");
		if (!$main_query) {
			throw new Exception("Main insert failed: " . mysqli_error($con));
		}

		$last_id = mysqli_insert_id($con);
		$req_no  = "VOCRL_" . $last_id;
		if (!mysqli_query($con, "UPDATE `prj_credit_lmt_vndr` SET `req_no`='$req_no' WHERE `id`='$last_id'")) {
			throw new Exception("Update req_no failed: " . mysqli_error($con));
		}
		$remark        = "Request Raised";
		$status        = 0;
		$stage_no      = 0;
		$hold_days     = 0;
		$hold_end_date = "0000-00-00";
		$ip_address    = $_SERVER['REMOTE_ADDR'];

		$history_sql = mysqli_query($con, "INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`) VALUES ('$last_id','$mymsg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address')");

		if (!$history_sql) {
			throw new Exception("History insert failed: " . mysqli_error($con));
		}

		$menuurl = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
		$url 	= "finance/CreditLimit/VendorCrl/vw_approval_credit_limit_req_overall.php";
		$menuid = getMenuById($con, $menuurl);
		$dept_id = getdeptid($con, $created_by);
		$reqamount = $v_amount;
		$employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $dept_id, $reqamount, $created_by);
		$notmsg = "Vendor Overall Credit Limit For Request No: " . $req_no . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For First Stage Approval ";
		saveNotice($con, $last_id, "Vendor Overall Credit Limit", '0', $url, $reqamount, $notmsg, $employeeid, $created_by, $created_on);
		// All Activity Details
		$sub_sub_module2 = "Vendor Credit Limit Request";
		$sts_dtls        = "Raised"; 
		$module_dtls     = "finance/CreditLimit/VendorCrl/View_vendor_credit_limit.php?id=" . $last_id;
		storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
		mysqli_commit($con);
		echo '<script>
                  alert("Vendor Credit Limit Generated Successfully.");
                  window.location.href = "vw_my_credit_limit_req_overall.php";
              </script>';
	} catch (Exception $e) {
		mysqli_rollback($con);
		echo "<script>
        alert('Failed To Insert');
    </script>";
	}
}

if (isset($_POST['upcrdtsbmt'])) // Update query
{
	$id = $_GET['id'];
	$attachment = isset($_POST['old_file']) ? $_POST['old_file'] : '';
	if (!empty($_FILES['file']['name'])) {
		$fileTmp  = $_FILES['file']['tmp_name'];
		$fileName = $_FILES['file']['name'];
		$ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

		$uniqId      = uniqid("file_", true) . '.' . $ext;
		$uploadPath  = __DIR__ . '/uploads/';
		$destination = $uploadPath . $uniqId;

		if (move_uploaded_file($fileTmp, $destination)) {
			$compressedFile = compressFile($destination, $destination, $ext);
			$attachment = basename($compressedFile);
		}
	}

	$vndr_id    = mysqli_real_escape_string($con, $_POST['vndr_id']);
	$v_amount   = mysqli_real_escape_string($con, $_POST['v_amount']);
	$stdate     = mysqli_real_escape_string($con, $_POST['stdate']);
	$endate     = mysqli_real_escape_string($con, $_POST['endate']);
	$mymsg      = mysqli_real_escape_string($con, $_POST['mymsg']);
	$status     = 0;
	$stage      = 0;

	mysqli_begin_transaction($con);
	try {
		$update_main_query = mysqli_query($con, "UPDATE prj_credit_lmt_vndr SET vndr_id='$vndr_id', vendor_amount = '$v_amount', fromdt = '$stdate', todt_Expdt = '$endate',  attmt = '$attachment', status = '$status', stage = '$stage' WHERE id = '$id'");
		if (!$update_main_query) {
			throw new Exception("Main query update failed: " . mysqli_error($con));
		}

		if (!mysqli_query($con, "UPDATE prj_credit_lmt_vndr_approve SET status ='94'  WHERE prjm_id = '$id'")) {
			throw new Exception("Update History Status failed: " . mysqli_error($con));
		}

		$status = 0;
		$created_on = date('Y-m-d H:i:s');
		$stage = 0;
		$hold_days = 0;
		$remark   =  "Request Updated";
		$hold_end_date = "0000-00-00";
		$ip_address = $_SERVER['REMOTE_ADDR'];

		$history_sql = mysqli_query($con, "INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`) VALUES ('$id','$mymsg','$remark','$created_by','$status','$stage','$hold_days','$hold_end_date','$created_on', '$ip_address')");

		if (!$history_sql) {
			throw new Exception("History insert failed: " . mysqli_error($con));
		}
		// All Activity Details
		$sub_sub_module2 = "Update Vendor Credit Limit Request";
		$sts_dtls        = "Updated"; // put action status details
		$module_dtls     = "finance/CreditLimit/VendorCrl/View_vendor_credit_limit.php?id=" . $id;
		storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
		mysqli_commit($con);
		echo '<script>
                  alert("Vendor Credit Limit Overall Updated Successfully.");
                  window.location.href = "vw_my_credit_limit_req_overall.php";
              </script>';
	} catch (Exception $e) {
		mysqli_rollback($con);
		// alert("Failed To Update: ' . addslashes($e->getMessage()) . ' ");
		echo '<script>
        alert("Failed To Update");
      </script>';
	}
}
// This block is to fetch main and sub table details for update
if (isset($_GET['id'])) {
	$id = $_GET['id'];

	$fetch_main = mysqli_query($con, "SELECT x.vndr_id,x.vendor_amount,x.fromdt,x.todt_Expdt,x.attmt,y1.vendor_name as vm FROM prj_credit_lmt_vndr x INNER JOIN prj_vendor y1 ON x.vndr_id  = y1.id WHERE x.id = '$id'");
	$row = mysqli_fetch_object($fetch_main);
}

?>
<title><?php if (isset($_GET['id'])) {
			echo "Update Vendor Credit Limit Request :";
		} else {
			echo "Vendor Credit Limit Request :";
		} ?> : Suryam Group</title>
<style>
	.span {
		color: red;
	}
</style>
<div id="page-wrapper">
	<section class="top-sec">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<h4 class="alert-success p-3 fw-bolder text-center">
					<?php if (isset($_GET['id'])) {
						echo "Update Vendor Credit Limit Request :";
					} else {
						echo "Vendor Credit Limit Request :";
					} ?>
					<span class="float-right list_icon mt-1">
						<a href="vw_my_credit_limit_req_overall.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
					</span>
				</h4>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="panel-body p-1">
					<form id="creditForm" class="form-row" method="post" enctype="multipart/form-data">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="name">Vendor Name</label><span class="span"> *</span>
									<select name="vndr_id" id="vndr_id" class="form-control select2">
										<option value="">Select Vendor</option>
										<?php
										$vendor_ids = [];
										$vname_query = mysqli_query($con, "SELECT id FROM `prj_vendor` WHERE `status` = '1'");
										while ($rowm = mysqli_fetch_object($vname_query)) {
											$vendor_ids[] = $rowm->id;
										}
										echo renderVendorOptions($con, $vendor_ids, isset($_GET['id']) ? $row->vndr_id : null);
										?>
									</select>
								</div>

								<div class="col-md-12" id="vname_error"
									style="display:none;" align="center">
									<strong style="color:red;font-size: 12px;"
										id="vname_msg"></strong>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="amount">From Date</label><span class="span"> *</span>
									<input type="date" name="stdate" id="stdate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>" onkeydown="return false" onpaste="return false" value="<?php if (isset($_GET['id'])) {
																																																						echo $row->fromdt;
																																																					} ?>">
								</div>
								<div class="col-md-12" id="fdate_error"
									style="display:none;" align="center">
									<strong style="color:red;font-size: 12px;"
										id="fdate_msg"></strong>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="amount">To Date (Expiry Date)</label><span class="span"> *</span>
									<input type="date" name="endate" id="endate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>" onkeydown="return false" onpaste="return false" value="<?php if (isset($_GET['id'])) {
																																																						echo $row->todt_Expdt;
																																																					} ?>">
								</div>
								<div class="col-md-12" id="tdate_error"
									style="display:none;" align="center">
									<strong style="color:red;font-size: 12px;"
										id="tdate_msg"></strong>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="amount">Amount</label><span class="span"> *</span>
									<input type="text" name="v_amount" id="v_amount" placeholder="Enter Amount" class="form-control" autocomplete="off" value="<?php if (isset($_GET['id'])) {
																																									echo $row->vendor_amount;
																																								} ?>">
								</div>
								<div class="col-md-12" id="amt_error"
									style="display:none;" align="center">
									<strong style="color:red;font-size: 12px;"
										id="amt_msg"></strong>
								</div>
							</div>
						</div>
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
								<div class="form-group">
									<label for="amount">Message</label><span class="span"> *</span>
									<textarea name="mymsg" id="mymsg" placeholder="Enter Message" class="form-control" autocomplete="off"></textarea>
								</div>
								<div class="col-md-12" id="msg_error"
									style="display:none;" align="center">
									<strong style="color:red;font-size: 12px;"
										id="msg_msg"></strong>
								</div>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
								<div class="form-group">
									<label for="file">Attachment</label>
									<input type="file" name="file" class="form-control file" id="file"
										value="<?php if (isset($_GET['id'])) {
													echo $row->attmt;
												} ?>">
									<?php if (isset($_GET['id']) && !empty($row->attmt)) { ?>
										<div style="margin-top:5px;">
											<a href="uploads/<?php echo $row->attmt; ?>" target="_blank">
												View Current File
											</a>
											<input type="hidden" name="old_file"
												value="<?php echo $row->attmt; ?>">
										</div>
									<?php } ?>
								</div>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
								<div class="form-group text-right mt-3">
									<input type="submit" <?php if (isset($_GET['id'])) {
																$name = "upcrdtsbmt";
																$value = "UPDATE";
																$class = "btn btn-primary";
															} else {
																$name = "crdtsbmt";
																$value = "SUBMIT";
																$class = "btn btn-success";
															} ?> id="crdtsbmt" class="<?= $class; ?>" name="<?= $name; ?>" value="<?= $value; ?>">
								</div>
							</div>
						</div>
					</form>
					<?php if (isset($_GET['id'])) {
						$history_data = mysqli_query($con, "SELECT sts_remark,dtlmsg,approve_date,approve_by,appv_ip FROM `prj_credit_lmt_vndr_approve` WHERE `prjm_id` = $id ORDER BY  `id`");
						if (mysqli_num_rows($history_data) > 0) {
							$i = 1;
					?>
							<div class="panel panel-default" style="margin-bottom: 8px;">
								<div class="panel-heading bg-dark">
									<h5 class="fw-bolder m-0"><i
											class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
								</div>
								<div class="panel-body" style="padding: 5px;">
									<div class="table-responsive fixed-table-container ">
										<table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
											<thead>
												<tr class="bg-success">
													<th>Sl.NO</th>
													<th class="text-center">Status</th>
													<th class="text-center">Action By</th>
													<th class="text-center">Message</th>
													<th class="text-center">Trail Date and Time</th>
													<th class="text-center">IP Address</th>
												</tr>
											</thead>
											<?php while ($row = mysqli_fetch_object($history_data)) { ?>
												<tbody class="text-center">
													<td><?= $i++; ?></td>
													<td><?= $row->sts_remark; ?></td>
													<td><?= getAllemployeedetails($con, $row->approve_by); ?></td>
													<td><?= $row->dtlmsg; ?></td>
													<td><?= date('d-m-Y H:i:s', strtotime($row->approve_date)); ?></td>
													<td><?= $row->appv_ip; ?></td>
												</tbody>
											<?php } ?>
										</table>
									</div>
								</div>
							</div>
					<?php }
					} ?>
				</div>
			</div>
		</div>
	</section>
</div>
<?php require_once('../../../new_footer.php'); ?>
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
			var vndr_id = $("#vndr_id").val();
			var fdate = $("#stdate").val();
			var tdate = $("#endate").val();
			var mymsg = $("#mymsg").val();
			var v_amount = $("#v_amount").val();

			if (vndr_id == '') {
				$('#vname_msg').html('Please Choose Vendor Name');
				$("#vname_error").show().delay(6000).fadeOut();
				$('#vndr_id').next('.select2-container').find('.select2-selection').css("border", "1px solid #ec1313");
				setTimeout(function() {
					$('#vndr_id').next('.select2-container').find('.select2-selection')
						.css("border", "");
				}, 6000);
				return false;
			} else if (fdate == '') {
				$('#fdate_msg').html('Please Enter From Date');
				$("#fdate_error").show().delay(6000).fadeOut();;
				$('#stdate').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
					$(this).css("border", "");
					next();
				});
				return false;
			} else if (tdate == '') {
				$('#tdate_msg').html('Please Enter To Date');
				$("#tdate_error").show().delay(6000).fadeOut();;
				$('#endate').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
					$(this).css("border", "");
					next();
				});
				return false;
			} else if (v_amount == '') {
				$('#amt_msg').html('Please Enter Amount');
				$("#amt_error").show().delay(6000).fadeOut();;
				$('#v_amount').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
					$(this).css("border", "");
					next();
				});
				return false;
			} else if (isNaN(v_amount) || parseFloat(v_amount) <= 0) {
				$("#amt_msg").html("! Amount must be a valid number");
				$("#amt_error").show().delay(6000).fadeOut();
				$('#v_amount').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
					$(this).css("border", "");
					next();
				});
				return false;
			} else if (mymsg == '') {
				$('#msg_msg').html('Please Enter Message');
				$("#msg_error").show().delay(6000).fadeOut();;
				$('#mymsg').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
					$(this).css("border", "");
					next();
				});
				return false;
			} else {
				return true;
			}
		});
		$("#vndr_id").on("change", function() {
			const vndr_val = $(this).val();
			$.ajax({
				url: 'check_vendor.php',
				type: 'POST',
				data: {
					vndr_val: vndr_val,
				},
				success: function(response) {
					if (parseInt(response) === 1) {
						$('#vname_msg').html('This Vendor Name is already registered.');
						$("#vname_error").show();
						$('#vndr_id').next('.select2-container').find('.select2-selection').css("border", "1px solid #ec1313");
						$("#crdtsbmt").prop("disabled", true);
					} else {
						$("#crdtsbmt").prop("disabled", false);
						$("#vname_error").hide();
						$('#vndr_id').next('.select2-container').find('.select2-selection').css("border", "");
					}
				},
				error: function() {
					console.error('Error checking PAN uniqueness.');
					$("#crdtsbmt").prop("disabled", false);
				}
			});
		});
	});
	$(function() {
		$('#stdate').on('change', function() {
			var from = $(this).val();
			$('#endate').attr('min', from);
			pendingapprovals.php
		});

		$('#endate').on('change', function() {
			var to = $(this).val();
			$('#stdate').attr('max', to);
		});
	});
</script>
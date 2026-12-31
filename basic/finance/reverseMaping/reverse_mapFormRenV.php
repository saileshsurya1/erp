<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('../../new_header.php');
require_once('../dbFunctions.php');
require_once("VendorAjaxScript.php");
require_once("OperatorEmiSimple.php");
$db = new dbFunctions($con);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$sessionid = $_SESSION['ERP_SESS_ID'];

if (isset($_GET['payrq'])) {
	$payrqId = $_GET['payrq'];
	$allpayid = $_GET['allpay'];
	$previous = $_GET['prv'];
} else {
	echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}
?>
<?php

$headtype = $db->shownamefromidAlt('othrhead', 'fin_payment_request_others', "payreq_id='$payrqId'");
if ($headtype == '2') {
	$sub_table = 'prj_vendor';
	$columnNm = 'vendor_name';
	$toShow = 'Vendor Name';
} else if ($headtype == '1') {
	$sub_table = 'prj_supplier';
	$columnNm = 'supplier_name';
	$toShow = 'Supplier Name';
} else if ($headtype == '73') {
	$sub_table = 'prj_creditor';
	$columnNm = 'companynm';
	$toShow = 'Rent Vendor';
} else if ($headtype == '160') {
	$sub_table = 'prj_optr_master';
	$columnNm = 'operatorname';
	$toShow = 'Operator Name';
}


$vnqr = mysqli_query($con, " SELECT x.id AS allpayid, x.pay_request_id, x.organisation_id, x.payreq_by_id, x.pr_num, x.payreq_dt, x.payreq_amt, x.current_aprvl_stage, x.payreq_status, y.id AS otherPayid, y.othrhead, y.prjid, y.subprj_id, y.prtclr, y.res_person, y.pfr_comp_time, y.attachments, y.reqmsg, a.organisation, b.pname, c.spname, d.fullname , e.subtypenm, f.$columnNm FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id LEFT JOIN prj_organisation a ON x.organisation_id = a.id LEFT JOIN prj_project b ON y.prjid = b.id LEFT JOIN prj_subproject c ON y.subprj_id = c.id LEFT JOIN mstr_emp d ON x.payreq_by_id = d.id LEFT JOIN $sub_table f ON (y.prtclr = f.id) LEFT JOIN fin_grouping_subtype e ON y.othrhead = e.id WHERE x.payreq_status = '1' AND y.othrhead='$headtype' AND x.id='$allpayid' AND x.pay_request_id='$payrqId'");

$fthvndrs = mysqli_fetch_object($vnqr);

$organisation_id = $fthvndrs->organisation_id;
$payreq_by_id = $fthvndrs->payreq_by_id;
$pr_num = $fthvndrs->pr_num;
$payreq_dt = $fthvndrs->payreq_dt;
$created_on = date('d-m-Y', strtotime($payreq_dt));
$payreq_amt = $fthvndrs->payreq_amt;
$otherPayid = $fthvndrs->otherPayid;
$othrhead = $fthvndrs->othrhead;
$prjid = $fthvndrs->prjid;
$subprj_id = $fthvndrs->subprj_id;
$prtclr = $fthvndrs->prtclr;
$res_person = $fthvndrs->res_person;
$pfr_comp_time = $fthvndrs->pfr_comp_time;
$attachments = $fthvndrs->attachments;
$reqmsg = $fthvndrs->reqmsg;
$organisation = $fthvndrs->organisation;
if ($organisation == '') $organisation = 'Not Available';
$pname = $fthvndrs->pname;
$spname = $fthvndrs->spname;
$fullname = $fthvndrs->fullname;
$subtypenm = $fthvndrs->subtypenm;
$particularName = $fthvndrs->$columnNm;
$respersonName = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$res_person");
$pfr_comp_time = date('d-m-Y', strtotime($pfr_comp_time));
?>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />

<title>Reverse Mapping</title>
<style>
	/* Ensure table body has a defined height for scrolling */
	@media screen and (max-width: 430px) {
		#wrapper {
			padding-top: 67px;
		}
	}


	.fixed-table-container {
		max-height: 300px;
		overflow-y: auto;
		border: 1px solid #ccc;
	}

	.fixed-table-container table {
		width: 100%;
		border-collapse: collapse;
	}

	.fixed-table-container thead {
		position: sticky;
		top: 0;
		z-index: 2;
	}

	.fixed-table-container th,
	.fixed-table-container td {
		text-align: center;
		vertical-align: middle;
		padding: 10px;
		border: 1px solid #ddd;
	}

	.tfootStick {
		position: sticky;
		bottom: 0;
		border-top: 1px solid #ccc;
		z-index: 2;
	}

	.input-group {
		z-index: 1;
		/* Make sure input doesnâ€™t stack over thead */
	}

	.required-label::after {
		content: " *";
		color: red;
		font-weight: bold;
	}

	/* do not change hear style above are fixed  */

	.rent-button {
		display: inline-block;
		margin-right: 8px;
	}

	.rent-button-content {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		padding: 6px 12px;
		border: 2px solid #ccc;
		border-radius: 6px;
		cursor: pointer;
		font-weight: 500;
		background-color: #f8f9fa;
		transition: 0.2s;
		min-width: 90px;
	}

	/* Checkbox indicator */
	.custom-checkbox-indicator {
		width: 14px;
		height: 14px;
		border-radius: 3px;
		border: 2px solid #aaa;
		background-color: #fff;
		position: relative;
		transition: 0.2s;
	}

	/* Checked state */
	.rent-button input[type="checkbox"]:checked+.rent-button-content {
		border-color: #007bff;
		background-color: #e7f1ff;
		color: #007bff;
	}

	.rent-button input[type="checkbox"]:checked+.rent-button-content .custom-checkbox-indicator {
		background-color: #007bff;
		border-color: #007bff;
	}

	/* Tick mark */
	.rent-button input[type="checkbox"]:checked+.rent-button-content .custom-checkbox-indicator::after {
		content: "";
		position: absolute;
		left: 3px;
		top: 0px;
		width: 4px;
		height: 8px;
		border: solid #fff;
		border-width: 0 2px 2px 0;
		transform: rotate(45deg);
	}
	
	.attention-text {
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0% {  opacity: 0.4;color: red; }
        50% { opacity: 0.7;color: darkred; }
        100% {opacity: 1; color: black; }
    }
</style>


<div id="page-wrapper">
	<section class="col-lg-12 top-sec p-1">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
				<h4 class="alert-success p-3 fw-bolder text-center"> Reverse Mapping (<?php echo $subtypenm; ?>) Other Payment Request
					<span class="float-right list_icon mt-1">
						<a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
					</span>
				</h4>
			</div>
		</div>

		<!-- Payment Request Panel -->
		<div class="row mb-3">
			<div class="panel panel-default" style="margin-bottom: 8px;">
				<div class="panel-heading bg-dark text-white py-2 px-3">
					<h5 class="fw-bold m-0">
						<i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
					</h5>
				</div>

				<div class="panel-body" style="padding:8px !important">
					<div class="row mb-3">
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
							<strong>Payment Request No:</strong> <?php echo $pr_num; ?>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
							<strong>Request Amount:</strong> <?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
							<strong>Request By:</strong> <?php echo $fullname; ?>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
							<strong>Created On:</strong> <?php echo $created_on; ?>
						</div>

						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
							<strong>Organisation Name:</strong> <?php echo $organisation; ?>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
							<strong>Project Name:</strong> <?php echo $pname; ?>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
							<strong>Sub-Project Name:</strong> <?php echo $spname; ?>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
							<strong>PFR Responsible Person:</strong> <?php echo $respersonName; ?>
						</div>

						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
							<strong>PFR Completion Time:</strong> <?php echo $pfr_comp_time; ?>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
							<strong>Head Name:</strong> <?php echo $subtypenm; ?>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
							<strong>Particular Name:</strong> <?php echo $particularName; ?>
						</div>
					</div>

					<!-- Attachments -->
					<div class="row">
						<div class="col-lg-12">
							<label><strong>Attachments:</strong></label>
							<div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 10px;">
								<?php
								$paths = explode(",", $attachments);
								$images = [];
								$pdfs = [];
								$otherDocs = [];

								foreach ($paths as $path) {
									$path = trim($path);
									if (!empty($path)) {
										$fileInfo = pathinfo($path);
										$extension = strtolower($fileInfo['extension']);

										if (in_array($extension, ['jpeg', 'jpg', 'png', 'gif'])) {
											$images[] = $path;
										} elseif ($extension === 'pdf') {
											$pdfs[] = $path;
										} elseif (in_array($extension, ['xls', 'xlsx', 'doc', 'docx'])) {
											$otherDocs[] = $path;
										}
									}
								}

								// Display images
								foreach ($images as $path) {
									echo '<div style="width: 150px; height: 100px; border: 1px solid #ccc; border-radius: 5px; overflow: hidden;">';
									// echo '<img src="../payment/uploads/otherpayment/' . $path . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
									echo '<img src="../payment/' . $path . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
									echo '</div>';
								}

								echo '</div><div class="mt-1">';

								// Display PDFs
								if (!empty($pdfs)) {
									echo '<label><strong>PDFs:</strong></label><br>';
									foreach ($pdfs as $path) {
										// echo '<a href="../payment/uploads/otherpayment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
										echo '<a href="../payment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
									}
								}

								// Display other docs
								if (!empty($otherDocs)) {
									echo '<label><strong>Other Documents:</strong></label><br>';
									foreach ($otherDocs as $path) {
										// echo '<a href="../payment/uploads/otherpayment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
										echo '<a href="../payment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
									}
								}
								?>
							</div>
						</div>
					</div>
					<!-- End Attachments -->
				</div>
			</div>
		</div>

		<!-- payment request approval history taril  -->
		<div class="row mb-3">
			<div class="panel panel-default" style="margin-bottom: 8px;">
				<div class="panel-heading bg-dark">
					<h5 class="fw-bolder m-0">
						<i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Approval Trail
					</h5>
				</div>
				<div class="panel-body" style="padding: 8px;">
					<div class="table-responsive fixed-table-container ">
						<table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
							<thead>
								<tr>
									<th class="bg-dark">Sl.NO</th>
									<th class="bg-dark">Stage Remark</th>
									<th class="bg-dark">Action By</th>
									<th class="bg-dark">Message/Instructions</th>
									<th class="bg-dark">Date</th>
									<th class="bg-dark">Time</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								$msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$payrqId' ORDER BY x.id ASC");
								while ($getmsg = mysqli_fetch_object($msgqr)) {
									$approveTime = $getmsg->created_on;
									$newapproveTime = date('h:i A', strtotime($approveTime));
									$newdate = date('Y-m-d', strtotime($approveTime)); // Correct date format
								?>
									<tr>
										<td><?php echo $i; ?></td>
										<td><?php echo $getmsg->stage_remark ? $getmsg->stage_remark : 'Not Available'; ?></td>
										<td><?php echo $getmsg->fullname; ?></td>
										<td><?php echo $getmsg->reqaprvlmsg; ?></td>
										<td><?php echo $newdate; ?></td>
										<td><?php echo $newapproveTime; ?></td>
									</tr>
								<?php $i++;
								} ?>

							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<!-- End of histtory trail code -->

		<!-- Reverse mapping Form start hear -->
		<div class="row mb-3">
			<div class="panel panel-default" style="margin-bottom: 8px;">
				<div class="panel-heading bg-org">
					<div class="d-flex justify-content-between align-items-center w-100">
						<h5 class="fw-bolder m-0">
							<i class="fa-duotone fa-rectangle-list fa-beat"></i> Reverse Mapping Details
						</h5>
						<div class="fw-semibold" style="font-size: 14px; color:#000000; margin:auto; margin-right:0px;">
							Click hear if Reverse mapping Not required <button class="btn btn-danger mr-1" onclick="callme('notReqr')">Not Required</button>
						</div>
					</div>
				</div>


				<form action="" name="revmappingForm" id="revmappingForm" method="post" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
					<input type="hidden" id="payrqId" name="payrqId" value="<?php echo $payrqId; ?>" readonly>
					<input type="hidden" id="allpayid" name="allpayid" value="<?php echo $allpayid; ?>" readonly>
					<input type="hidden" id="organisation_id" name="organisation_id" value="<?php echo $organisation_id; ?>" readonly>
					<input type="hidden" id="pr_num" name="pr_num" value="<?php echo $pr_num; ?>" readonly>
					<input type="hidden" id="payreq_amt" name="payreq_amt" value="<?php echo $payreq_amt; ?>" readonly>
					<input type="hidden" id="otherPayid" name="otherPayid" value="<?php echo $otherPayid; ?>" readonly>
					<input type="hidden" id="prjid" name="prjid" value="<?php echo $prjid; ?>" readonly>
					<input type="hidden" id="subprj_id" name="subprj_id" value="<?php echo $subprj_id; ?>" readonly>
					<input type="hidden" id="othrhead" name="othrhead" value="<?php echo $othrhead; ?>" readonly>
					<input type="hidden" name="prtclrId" id="prtclrid" class="form form-control" value="<?php echo $prtclr; ?>" readonly>
					<div class="panel-body" style="padding:8px !important" id="PanelBodyRev">

						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                            <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 mb-2 p-0">
                                <strong><?php echo $toShow; ?> <?php if ($headtype == '73') { echo '(Owner)'; } ?> :</strong>
                                <input type="text" id="HeadName" class="form form-control" value="<?php echo $particularName; ?>" disabled>
                            </div>
                        
                            <div class="col-lg-9 col-md-6 col-sm-12 col-xs-12 text-center mt-2">
                                <strong class="text-danger attention-text">
                                    <?php if ($headtype == '160') { ?>
                                        The Operator EMI details displayed below are loaded from your selected Operator in Other payment request
                                    <?php } else { ?>
                                        The Rent EMI codes displayed below are automatically shown based on your selected/Present in Other payment request
                                    <?php } ?>
                                    <br>
                                    <span class="font-weight-bold">
                                        Organisation [<?php echo $organisation; ?>] → Project [<?php echo $pname; ?>] → Sub-Project [<?php echo $spname; ?>] → Particular Name [<?php echo $particularName; ?>]
                                    </span>
                                </strong>
                            </div>
                        </div>

						<?php if ($headtype == '160') {
							$optrCode = getOperatorCodeById($con, $prtclr);
							$legacyTotals = getOperatorLegacyTotals($con, $prtclr, $optrCode);
						?>
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 mt-1">
								<strong>Operator ID :</strong>
								<small class="required-label text-danger"> (Select Operator ID to load pending EMI Details) </small>

								<div class="d-flex flex-wrap gap-2">
									<?php if ($optrCode != '') { ?>
										<label class="rent-button">
											<input type="checkbox" name="mappingTo_no[]" value="<?php echo htmlspecialchars($optrCode); ?>" class="rent-code-checkbox d-none">
											<span class="rent-button-content">
												<span class="custom-checkbox-indicator"></span>
												<?php echo htmlspecialchars($optrCode); ?>
											</span>
										</label>
									<?php } else { ?>
										<span class="text-danger">Operator ID not found.</span>
									<?php } ?>
								</div>

								<?php if ($legacyTotals['legacy_paid'] > 0 || $legacyTotals['legacy_inprocess'] > 0) { ?>
									<div class="alert alert-warning mt-2 mb-0" style="padding:6px 10px;">
										<strong>Note (Old Payments without Month/Year):</strong>
										Paid: ₹<?php echo number_format($legacyTotals['legacy_paid'], 2); ?> |
										In-Process: ₹<?php echo number_format($legacyTotals['legacy_inprocess'], 2); ?>
										(These old requests have no month/year saved, so they are not deducted from individual months below.)
									</div>
								<?php } ?>
							</div>
						<?php } else {
							$query = "SELECT id, rent_code, owner_id FROM rent_entry_details WHERE owner_id='$prtclr' AND org_id='$organisation_id' AND prj_id='$prjid' AND sp_id='$subprj_id' AND is_renew='0'";
							$result = mysqli_query($con, $query);
						?>
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 mt-1">
								<strong>Rent Code :</strong>
								<small class="required-label text-danger"> (Select one or multiple Rent Codes for EMI Details) </small>

								<div class="d-flex flex-wrap gap-2">
									<?php while ($row = mysqli_fetch_assoc($result)): ?>
										<label class="rent-button">
											<input type="checkbox" name="mappingTo_no[]" value="<?= $row['id'] ?>" class="rent-code-checkbox d-none">
											<span class="rent-button-content">
												<span class="custom-checkbox-indicator"></span>
												<?= htmlspecialchars($row['rent_code']) ?>
											</span>
										</label>
									<?php endwhile; ?>
								</div>
							</div>
						<?php } ?>

						<div class="table-responsive fixed-table-container mt-3" id="rent-details-output" style="max-height:512px!important;">
							<table class="table table-bordered table-fixed thead" style="margin-bottom: 0px;">
								<thead>
									<tr>
										<th class="bg-dark">✔</th>
										<th class="bg-dark"><?php echo ($headtype == '160') ? 'Operator EMI Code' : 'Rent Code'; ?></th>
										<th class="bg-dark">EMI Date</th>
										<th class="bg-dark"><?php echo ($headtype == '160') ? 'Payment Type' : 'Rent Type'; ?></th>
										<th class="bg-dark"><?php echo ($headtype == '160') ? 'Month-Year' : 'Purpose'; ?></th>
										<th class="bg-dark">EMI Amount</th>
										<th class="bg-dark">Paid Amount</th>
										<th class="bg-dark">In-process Amount</th>
										<th class="bg-dark">Balance</th>
										<th class="bg-dark">Payment Option</th>
										<th class="bg-dark">Amount</th>
									</tr>
								</thead>
								<tbody id="table-tbody">
									<tr id="empty-row">
										<td colspan="11" class="text-danger fw-bolder text-center">
											<?php if ($headtype == '160') { ?>
												Please select Operator ID for EMI option
											<?php } else { ?>
												Please select at least one Rent EMI Code for EMI option
											<?php } ?>
										</td>
									</tr>
								</tbody>


								<tfoot class="tfootStick bg-dark">
									<tr>
										<th colspan="3" style="vertical-align:middle">
											<h6 class="required-label text-danger m-0 p-0"> Reverse Mapping Amount: <?php echo $db->formatIndianCurrencySP($payreq_amt, 1); ?> </h6>
										</th>
										<th colspan="7" class="text-end">
											<small class="required-label text-danger">In above There is only Pending EMI are Present</small><br>
											<strong>Grand Total</strong>
										</th>
										<th>
											<div class="input-group">
												<span class="input-group-addon">₹</span>
												<input type="text" id="grand_total" name="grand_totalemi_input" class="form-control" readonly>
											</div>
										</th>
									</tr>
								</tfoot>
							</table>
						</div>




						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
							<div class="col-lg-10 p-0">
								<div class="form-group">
									<input type="hidden" name="revMapreq" id="revMapreq" value="1" readonly>
									<label for="descpp" class="required-label">Description. </label>
									<textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
								</div>
							</div>
							<div class="col-lg-2 p-0">
								<input type="submit" name="Submit" id="submit" value="Submit" class="btn btn-primary" style="margin-top:45px;float:right;font-weight: 600;">
							</div>
							<div class="col-lg-12 text-right" id="errordiv">
								<span id="errormsg" class="text-danger text-right"></span>
							</div>
						</div>

					</div>
				</form>
			</div>
		</div>
		<!-- End of Reverse mapping Form hear -->

		<div id="Loader"></div>
	</section>
</div>
<?php require_once('../../new_footer.php'); ?>
<?php include("popupfordetilsview.php"); ?>

<?php //require_once('../SecurityPurposeScript.php'); ?>
<!-- Cuttom Script Histroy back and other -->
<script>
	let fallbackRedirectUrl = "<?php
								$redirectUrl = '';
								if ($previous == 'lst1') {
									$redirectUrl = SITE_URL . "/basic/finance/reverseMaping/OthpayReversemapList.php";
								} else if ($previous == 'lst2') {
									$redirectUrl = SITE_URL . "/basic/finance/reverseMaping/reverse_mapFormApvlList.php";
								} else if ($previous == 'lst3') {
									$redirectUrl = SITE_URL . "/basic/finance/reverseMaping/reverse_mapReport.php";
								} else {
									$redirectUrl = SITE_URL . "/basic/index.php";
								}
								echo addslashes($redirectUrl);
								?>";

	function navigateBack(event) {
		if (event) event.preventDefault();

		var previousPageURLs = sessionStorage.getItem('previousPageURLrevMap');
		if (previousPageURLs) {
			console.log("Redirecting to stored URL:", previousPageURLs);
			window.location.assign(previousPageURLs);
		} else {
			console.log("Redirecting to fallback URL:", fallbackRedirectUrl);
			window.location.assign(fallbackRedirectUrl);
		}
	}
	$(document).ready(function() {
		$('#backButton').on('click', navigateBack);
		ezoom.onInit($('#imgDiv img'), {
			hideControlBtn: false,
			onClose: function(result) {
				console.log(result);
			},
			onRotate: function(result) {
				console.log(result);
			},
		});
		document.addEventListener('contextmenu', function(e) {
			// alert('Right Cliks Not Allowed')
            // e.preventDefault();
		});
	});
</script>

<!-- Validation and Calculation Script section -->
<script>
	$(document).ready(function() {

		$(document).on('change', '.rent-code-checkbox', function() {
			const rentEntryId = $(this).val();
			if (this.checked) {
				loadRentEmiDetails(rentEntryId);
				$('#empty-row').hide();
			} else {
				$('#table-tbody tr[data-rent-id="' + rentEntryId + '"]').remove();
				calculateGrandTotal();
			}

			if ($('.rent-code-checkbox:checked').length === 0) {
				$('#empty-row').show();
			}
		});

		function loadRentEmiDetails(rentEntryId) {

			if ($('#table-tbody tr[data-rent-id="' + rentEntryId + '"]').length) {
				return;
			}

			var othrheadVal = $("#othrhead").val();
			var ajaxAction = (othrheadVal == '160') ? 'getOperatorEmiDetails' : 'getRentEmiDetails';

			$.ajax({
				url: 'revSmapingSubmission_hendlingSp.php',
				type: 'POST',
				data: {
					action: ajaxAction,
					rent_code_id: rentEntryId,
					optr_code: rentEntryId,
					prtclrId: $("#prtclrid").val(),
					revMapAmount: $("#payreq_amt").val()
				},
				beforeSend: function() {
					$("#Loader").html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>`);
				},
				success: function(response) {
					$("#Loader").empty();
					$('#table-tbody').append(response);
					$('#empty-row').hide();

				}
			});
		}

		$(document).on('change', '.row-check', function() {

			let id = $(this).data('id');
			let isChecked = this.checked;

			$('input[name="payments[' + id + '][option]"]')
				.prop('disabled', !isChecked)
				.prop('checked', false);

			$('input[name="payments[' + id + '][amount]"]')
				.val('')
				.prop('readonly', true);

			calculateGrandTotal();
		});

		$(document).on('change', '.payment-option', function() {

			let id = $(this).data('id');
			let row = $('tr[data-id="' + id + '"]');
			let balance = parseFloat(row.find('.rent-amount-balane').data('full')) || 0;

			if (this.value === 'full') {
				row.find('.payment-amount').val(balance.toFixed(2)).prop('readonly', true);
			} else {
				row.find('.payment-amount').val('').prop('readonly', false);
			}

			calculateGrandTotal();
		});

		$(document).on('input blur', '.payment-amount', function() {
			calculateGrandTotal();
		});

	});

	function calculateGrandTotal() {
		let total = 0;
		$('.payment-amount').each(function() {
			let val = parseFloat($(this).val());
			if (!isNaN(val)) total += val;
		});
		$('#grand_total').val(total.toFixed(2));
	}

	$(document).on('blur', '.payment-amount', function() {
		let $input = $(this);
		let rawVal = $input.val();

		// Allow only digits and one decimal point
		rawVal = rawVal.replace(/[^0-9.]/g, '');

		// Remove extra decimal points
		const parts = rawVal.split('.');
		if (parts.length > 2) {
			rawVal = parts[0] + '.' + parts.slice(1).join('');
		}
		// Remove leading zeros (but keep 0.12 type)
		rawVal = rawVal.replace(/^0+(?!\.)/, '');

		// Prepend 0 if starts with '.'
		if (rawVal.startsWith('.')) {
			rawVal = '0' + rawVal;
		}
		let val = parseFloat(rawVal);
		const id = $input.data('id');
		const maxAmount = parseFloat($('tr[data-id="' + id + '"] .rent-amount-balane').data('full'));

		// Handle invalid or negative input
		if (isNaN(val) || val < 0) {
			$input.val('');
		} else if (val > maxAmount) {
			$input.val(maxAmount.toFixed(2));
		} else {
			$input.val(val.toFixed(2));
		}

		calculateGrandTotal(); // Recalculate total if needed
	});




	var isSubmitting = false;

	function disableSubmitButton() {
		$("#submit").prop('disabled', true); // Disable the submit button
	}

	function enableSubmitButton() {
		$("#submit").prop('disabled', false); // Enable the submit button
	}

	function showError(msg) {
		$("#errormsg").text(msg).show();
		$("#errordiv").show().delay(6000).fadeOut();
		enableSubmitButton(); // Re-enable submit button if there's an error
	}

	$("#submit").on("click", function(e) {
		e.preventDefault(); // Prevent default form submission

		if (isSubmitting) return;
		isSubmitting = true;
		disableSubmitButton();

		let total = 0;
		let anyChecked = false;
		let valid = true;

		$(".row-check:checked").each(function() {
			anyChecked = true;
			const id = $(this).data("id");
			const code = $(this).data("code");
			const amountInput = $("input[name='payments[" + id + "][amount]']");
			const val = parseFloat(amountInput.val());

			if (isNaN(val) || val <= 0) {
				showError("Please enter a valid amount for selected EMI (Code: " + code + ").");
				valid = false;
				return false;
			}

			total += val;
		});

		if (!anyChecked) {
			var emiLabel = ($("#othrhead").val() == '160') ? 'Operator EMI' : 'Rent EMI';
			showError("Please select at least one " + emiLabel + ".");
			isSubmitting = false;
			return;
		}

		if (!valid) {
			isSubmitting = false;
			return;
		}

		const revAmount = parseFloat($("#payreq_amt").val());
		if (isNaN(revAmount)) {
			showError("Reverse Mapping Amount is missing or invalid.");
			isSubmitting = false;
			return;
		}

		if (Math.abs(total - revAmount) > 0.01) {
			showError("Total selected EMI amount must equal the Reverse Mapping amount.");
			isSubmitting = false;
			return;
		}

		const desc = $("#descpp").val().trim();
		if (desc === "") {
			showError("Description is required.");
			isSubmitting = false;
			return;
		}

		// ðŸŸ¢ Submit form via AJAX after passing validation
		const formData = new FormData($("#revmappingForm")[0]);
		const formType = $("#submit").val() === 'UpdateForm' ? 'UpdateInvEntry' : 'NewInvEntry';
		formData.append('formType', formType);

		$.ajax({
			url: "revSmapingSubmission_hendlingSp.php",
			type: "POST",
			data: formData,
			processData: false,
			contentType: false,
			beforeSend: function() {
				$("#Loader").html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>`);
			},
			success: function(response) {
				setTimeout(function() {
					$("#Loader").html('');
				}, 1000);

				if (typeof response === "string") {
					response = JSON.parse(response); // Parse the JSON response if it's a string
				}

				const redirectNow = () => {
					const previousPageURLs = sessionStorage.getItem('previousPageURLrevMap');
					if (previousPageURLs) {
						window.location.href = previousPageURLs;
					} else {
						<?php
						$redirectUrl = '';
						if ($previous == 'lst1') {
							$redirectUrl = 'OthpayReversemapList.php?tpe=rvmpF';
						} else if ($previous == 'lst2') {
							$redirectUrl = 'reverse_mapFormApvlList.php';
						} else {
							$redirectUrl = SITE_URL . "/basic/index.php";
						}
						echo "window.location.href = '" . addslashes($redirectUrl) . "';";
						?>
					}
				};

				if (response.status === 'success') {
					Swal.fire({
						icon: 'success',
						title: 'Submitted',
						text: response.message,
						showConfirmButton: true,
						allowOutsideClick: false,
						allowEscapeKey: false,
						timer: 5000, // auto-close after 5 seconds
						timerProgressBar: true
					}).then((result) => {
						if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
							redirectNow();
						}
					});
				} else if (response.status === 'error') {
					if (response.msg === '1') {
						Swal.fire({
							icon: 'error',
							title: 'Error',
							text: response.message,
							showConfirmButton: true,
							allowOutsideClick: false
						});
					} else {
						Swal.fire({
							icon: 'error',
							title: 'Not Submitted',
							text: 'An error occurred while processing your request! Please clear your browser history and try again, or contact our support team for assistance.',
							showConfirmButton: true,
							allowOutsideClick: false
						});
					}
					console.log(response.message);
				}
			},
			error: function(error) {
				console.error('Error submitting form:', error); // Log errors if any
				Swal.fire({
					icon: 'error',
					title: 'There was an error submitting',
					text: error,
					timer: 4000,
					showConfirmButton: true
				});
			}
		});
	});
</script>


<!-- Not Required Form Script details -->
<script>
	function callme(type) {
		$.ajax({
			url: "modals.php",
			method: "POST",
			data: {
				type: type
			},
			beforeSend: function() {
				$("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
			},
			success: function(data) {
				setTimeout(function() {
					$("#Loader").html('');
				}, 1000);

				var $tabContent = $('#PanelBodyRev');
				$tabContent.empty();
				var obj = JSON.parse(data);
				$tabContent.html(obj['pgHtml']);
			}
		});
	}
	$(document).on("click", "#NotReqSubmit", function(e) {
		e.preventDefault();
		let isValid = true;
		if (isSubmitting) {
			return false; // Exit if already submitting
		}
		$("#NotReqSubmit").prop('disabled', true);

		function showError2(fieldId, errorId, message) {
			const field = document.getElementById(fieldId);
			const errorDiv = document.getElementById(errorId);
			field.classList.add("is-invalid");
			errorDiv.textContent = message;

			setTimeout(() => {
				field.classList.remove("is-invalid");
				errorDiv.textContent = "";
			}, 3000);
			isValid = false;
		}

		// Validate description
		const desc = $("#descpp").val().trim();
		if (desc === "") {
			showError2("descpp", "err-descpp", "Description is required");
		}

		// Validate attachment
		const fileInput = document.getElementById("attachment0");
		if (fileInput.files.length === 0) {
			showError2("attachment0", "err-attachment1", "Attachment is required");
		} else {
			for (let i = 0; i < fileInput.files.length; i++) {
				const file = fileInput.files[i];
				const fileSizeMB = file.size / 1024 / 1024;
				if (fileSizeMB > 2) {
					showError2("attachment0", "err-attachment1", "Each file must be less than 2MB");
					break;
				}
			}
		}

		if (isValid) {
			isSubmitting = true;
			const formData = new FormData($("#revmappingForm")[0]);
			const formType = $("#submit").val() === 'UpdateForm' ? 'UpdateInvEntry' : 'NewInvEntry';
			formData.append('formType', formType);

			$.ajax({
				url: "revSmapingSubmission_hendlingSp.php",
				type: "POST",
				data: formData,
				processData: false,
				contentType: false,
				beforeSend: function() {
					$("#Loader").html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>`);
				},
				success: function(response) {
					setTimeout(function() {
						$("#Loader").html('');
					}, 1000);

					if (typeof response === "string") {
						response = JSON.parse(response); // Parse the JSON response if it's a string
					}

					const redirectNow = () => {
						const previousPageURLs = sessionStorage.getItem('previousPageURLrevMap');
						if (previousPageURLs) {
							window.location.href = previousPageURLs;
						} else {
							<?php
							$redirectUrl = '';
							if ($previous == 'lst1') {
								$redirectUrl = 'OthpayReversemapList.php?tpe=rvmpF';
							} else if ($previous == 'lst2') {
								$redirectUrl = 'reverse_mapFormApvlList.php';
							} else {
								$redirectUrl = SITE_URL . "/basic/index.php";
							}
							echo "window.location.href = '" . addslashes($redirectUrl) . "';";
							?>
						}
					};

					if (response.status === 'success') {
						Swal.fire({
							icon: 'success',
							title: 'Submitted',
							text: response.message,
							showConfirmButton: true,
							allowOutsideClick: false,
							allowEscapeKey: false,
							timer: 5000, // auto-close after 5 seconds
							timerProgressBar: true
						}).then((result) => {
							if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
								redirectNow();
							}
						});
					} else if (response.status === 'error') {
						if (response.msg === '1') {
							Swal.fire({
								icon: 'error',
								title: 'Error',
								text: response.message,
								showConfirmButton: true,
								allowOutsideClick: false
							});
						} else {
							Swal.fire({
								icon: 'error',
								title: 'Not Submitted',
								text: 'An error occurred while processing your request! Please clear your browser history and try again, or contact our support team for assistance.',
								showConfirmButton: true,
								allowOutsideClick: false
							});
						}
						console.log(response.message);
					}
				},
				error: function(error) {
					console.error('Error submitting form:', error); // Log errors if any
					Swal.fire({
						icon: 'error',
						title: 'There was an error submitting',
						text: error,
						timer: 4000,
						showConfirmButton: true
					});
				}
			});
		} else {
			$("#NotReqSubmit").prop('disabled', false);
		}
	});
</script>
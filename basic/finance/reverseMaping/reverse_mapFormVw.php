<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('../../new_header.php');
require_once('../dbFunctions.php');
$db = new dbFunctions($con);

$sessionid = $_SESSION['ERP_SESS_ID'];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

?>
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
		/* Horizontal center alignment */
		vertical-align: middle;
		/* Vertical center alignment */
		padding: 10px;
		/* Adds spacing */
		border: 1px solid #ddd;
		/* Optional: Adds border */
	}

	.required-label::after {
		content: " *";
		color: red;
		font-weight: bold;
	}
</style>


<div id="wrapper">
	<?php
	if (isset($_GET['payrq'])) {
		$payrqId = $_GET['payrq'];
		$allpayid = $_GET['allpay'];
		$revmpId_get = $_GET['revmpId'];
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
		$toShow2 = 'Job Order No.';
	} else if ($headtype == '1') {
		$sub_table = 'prj_supplier';
		$columnNm = 'supplier_name';
		$toShow = 'Supplier Name';
		$toShow2 = 'PO Number';
	} else if ($headtype == '73') {
		$sub_table = 'prj_creditor';
		$columnNm = 'companynm';
		$toShow = 'Rent Vendor';
		$toShow2 = 'Rent EMI Code';
	} else if ($headtype == '160') {
		$sub_table = 'prj_optr_master';
		$columnNm = 'operatorname';
		$toShow = 'Operator Name';
		$toShow2 = 'Operator EMI Code';
	}


	$vnqr = mysqli_query($con, " SELECT x.id AS allpayid, x.pay_request_id, x.organisation_id, x.payreq_by_id, x.pr_num, x.payreq_dt, x.payreq_amt, x.current_aprvl_stage, x.payreq_status, y.id AS otherPayid, y.othrhead, y.prjid, y.subprj_id, y.prtclr, y.res_person, y.pfr_comp_time, y.attachments, y.reqmsg, a.organisation, b.pname, c.spname, d.fullname , e.subtypenm, f.$columnNm FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id LEFT JOIN prj_organisation a ON x.organisation_id = a.id LEFT JOIN prj_project b ON y.prjid = b.id LEFT JOIN prj_subproject c ON y.subprj_id = c.id LEFT JOIN mstr_emp d ON x.payreq_by_id = d.id LEFT JOIN $sub_table f ON (y.prtclr = f.id) LEFT JOIN fin_grouping_subtype e ON y.othrhead = e.id WHERE x.payreq_status = '1' AND y.othrhead='$headtype' AND x.id ='$allpayid'  AND x.pay_request_id = '$payrqId'");

	$fthvndrs = mysqli_fetch_object($vnqr);

	$organisation_id = $fthvndrs->organisation_id;
	$payreq_by_id = $fthvndrs->payreq_by_id;
	$pr_num = $fthvndrs->pr_num;
	$payreq_dt = $fthvndrs->payreq_dt;
	$created_on = date('d-m-Y', strtotime($payreq_dt));
	$payreq_amt = $fthvndrs->payreq_amt;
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

	<div id="page-wrapper">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
				<h4 class="alert-success p-3 fw-bolder text-center"> Reverse Mapping (<?php echo $subtypenm; ?>) Other Payment Request
					<span class="float-right list_icon mt-1">
						<!--1= pdf download & 2= Excel-->
						<a href="reverseMappingViewPagePDFdownload.php?payrq=<?Php echo $payrqId; ?>&allpay=<?Php echo $allpayid; ?>&revmpId=<?Php echo $revmpId_get; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-pdf fa-lg" style="color: #9d0202;"></i></a>
						<a href="reverseMappingViewPageEXLdownload.php?payrq=<?Php echo $payrqId; ?>&allpay=<?Php echo $allpayid; ?>&revmpId=<?Php echo $revmpId_get; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-csv fa-lg" style="color: #1e0080;"></i></a>
						<a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
					</span>
				</h4>
			</div>
		</div>
		<!-- Payement REquest Details -->
		<div class="row">
			<div class="panel panel-default">
				<div class="panel-heading bg-dark">
					<h5 class="fw-bolder m-0">
						<i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Details
					</h5>
				</div>
				<div class="panel-body">
					<div class="row" style="padding-bottom:3px">
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label class="text-danger">Payment Request No: <?php echo $pr_num; ?></label>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label class="text-danger">Request Amount: <?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></label>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label>Request By: <?php echo $fullname; ?></label>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label>Created On: <?php echo $created_on; ?></label>
						</div>

						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label>Organisation Name: <?php echo $organisation; ?></label>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label>Project Name: <?php echo $pname; ?></label>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label>Sub-Project Name: <?php echo $spname; ?></label>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label>PFR Responsible Person: <?php echo $respersonName; ?></label>
						</div>

						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<label>PFR Completion Time: <?php echo $pfr_comp_time; ?></label>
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
		<div class="row">
			<div class="panel panel-default" style="margin-bottom: 8px;">
				<div class="panel-heading bg-dark">
					<h5 class="fw-bolder m-0">
						<i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Approval Trail
					</h5>
				</div>
				<div class="panel-body" style="padding: 5px;">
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
									$newdate = date('d-m-Y', strtotime($approveTime)); // Correct date format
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
		<form action="" name="revmappingForm" id="revmappingForm" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
			<div class="row">
				<!--All fetched data from the reverse mapping table is biggnes form hear -->
				<?php
				$sqlREvmap = mysqli_query($con, "SELECT x.id AS revmapId,x.payrqId,x.allpayid,x.otherPayid,x.revmap_pr_num,x.payreq_amt,x.organisation_id,x.prjid,x.subprj_id,x.status,x.stageNo,x.createdBy,x.createdDt,x.othrhead,x.prtclrId,x.mapto_no, x.isRequired,x.attachment,  d.fullname,f.$columnNm FROM `fin_reversMappingsp` x  LEFT JOIN $sub_table f ON (x.prtclrId = f.id) LEFT JOIN mstr_emp d ON x.createdBy = d.id WHERE x.id='$revmpId_get' AND  x.allpayid = '$allpayid' AND x.payrqId ='$payrqId'");
				if ($sqlREvmap) {
					$rowRevmap = mysqli_fetch_object($sqlREvmap);
					$revmapId = $rowRevmap->revmapId;
					$payrqId = $rowRevmap->payrqId;
					$allpayid = $rowRevmap->allpayid;
					$otherPayid = $rowRevmap->otherPayid;
					$revmap_pr_num = $rowRevmap->revmap_pr_num;
					$payreq_amt = $rowRevmap->payreq_amt;
					$organisation_id = $rowRevmap->organisation_id;
					$prjid = $rowRevmap->prjid;
					$subprj_id = $rowRevmap->subprj_id;
					$status = $rowRevmap->status;
					$stageNo = $rowRevmap->stageNo;
					$createdBy = $rowRevmap->createdBy;
					$createdDt = $rowRevmap->createdDt;
					$createdDt = date("d-m-Y H:i:s", strtotime($createdDt));
					$othrhead = $rowRevmap->othrhead;
					$particularNameRevmap = $fthvndrs->$columnNm;
					$prtclrId = $rowRevmap->prtclrId;
					$mapto_no = $rowRevmap->mapto_no;
					$fullname = $rowRevmap->fullname;
					$isRequired = $rowRevmap->isRequired;
					$attachmentNotReq = $rowRevmap->attachment;
				}
				?>
				<div class="panel panel-default"> <!-- Area of the Reverse mapping form details  -->
					<div class="panel-heading bg-org">
						<div class="d-flex justify-content-between align-items-center w-100">
							<h5 class="fw-bolder m-0">
								<i class="fa-duotone fa-rectangle-list fa-beat"></i> Reverse Mapping <?php if ($isRequired == '0') echo 'Not required' ?> Request Details
							</h5>
							<div class="fw-semibold" style="font-size: 14px; color:navy; margin:auto">
								<?Php
								if ($isRequired != '0') {
									if ($othrhead == '2') echo 'Job Order Balance = JO Cash Value - (Total Paid + Total Inprocess)';
									if ($othrhead == '1') echo 'PO Balance  = PO Cash - (Total Paid + Total Inprocess)	';
									if ($othrhead == '73') echo 'Rent EMI Balance  = EMI Value - Processed Amount	';
									if ($othrhead == '160') echo 'Operator EMI Balance  = EMI Value - (Paid + Inprocess)	';
								}
								?>
							</div>
						</div>
					</div>

					<input type="hidden" name="payrqId" value="<?php echo $payrqId; ?>">
					<input type="hidden" name="allpayid" value="<?php echo $allpayid; ?>">
					<input type="hidden" name="revmapId" value="<?php echo $revmapId; ?>">
					<input type="hidden" name="status" value="<?php echo $status; ?>">
					<input type="hidden" name="stageNo" value="<?php echo $stageNo; ?>">
					<input type="hidden" name="organisation_id" value="<?php echo $organisation_id; ?>">
					<input type="hidden" name="prjid" value="<?php echo $prjid; ?>">
					<input type="hidden" name="subprj_id" value="<?php echo $subprj_id; ?>">
					<input type="hidden" name="isRequired" value="<?php echo $isRequired; ?>">

					<div class="panel-body">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" style="padding-bottom:3px">
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
								<label for="revmap_pr_num">Request Number :</label>
								<input type="text" id="revmap_pr_num" name="revmap_pr_num" class="form form-control" value="<?php echo $revmap_pr_num; ?>" readonly>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
								<label for="createdBynm">Created By:</label>
								<input type="text" id="createdBynm" name="createdBynm" class="form form-control" value="<?php echo $fullname; ?>" disabled>
								<input type="hidden" id="createdByID" name="createdByID" class="form form-control" value="<?php echo $createdBy; ?>" readonly>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
								<label for="createdDt">Created On:</label>
								<input type="text" id="createdDt" name="createdDt" class="form form-control" value="<?php echo $createdDt; ?>" readonly>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
								<label>Reverse Mapping <?php if ($isRequired == '0') echo 'Not required' ?> Amount:</label>
								<input type="text" class="form form-control" value="<?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?>" disabled>
								<input type="hidden" class="form form-control" id="Revmap_payreq_amt" name="Revmap_payreq_amt" value="<?php echo $payreq_amt; ?>" readonly>
							</div>
						</div>

						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding-left: 0px;">
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
								<strong><?php echo $toShow;  ?> : </strong>
								<input type="text" class="form form-control" value="<?php echo $particularName; ?>" disabled>
								<input type="hidden" name="prtclrId" id="prtclrid" class="form form-control" value="<?php echo $prtclr; ?>" readonly>
							</div>

							<?Php
							if ($isRequired == '0') { ?>
								<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding: 15px 0px 0px 0px;">
									<strong style="color: #9d0202;"> Amount in Words : </strong> <?php echo $db->AmountInWords($payreq_amt); ?> Only.
								</div>
								<div class="col-lg-5 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding: 15px 0px 0px 0px;">
									<strong style="color: #9d0202;"> Reason of Reverse mapping Not Required : </strong> <?php echo $db->shownamefromidAlt('descp', 'fin_reversMappingsp_history', "revmapId='$revmapId' AND CreatedBy='$createdBy' AND status='0' ORDER BY id DESC LIMIT 1"); ?>
								</div>
							<?php } ?>
						</div>

						<?php if ($isRequired != '0') { ?>
							<label class="mb-1 text-danger" for="">
								Note: The details shown below are based on the values at the time of Reverse Mapping creation (<?php echo $createdDt; ?>).
							</label>
							<div class="table-responsive fixed-table-container mb-2">
								<table class="table table-bordered table-fixed thead" style="margin-bottom: 0px;">
									<thead>
										<tr>
											<th class="bg-dark"><?php echo $toShow2; ?></th>
											<th class="bg-dark"><?php echo $toShow2; ?> Value</th>
											<?php if ($headtype == '2') { ?>
												<th class="bg-dark">Job order Cash Value</th>
											<?php } ?>
											<th class="bg-dark">Total Paid</th>
											<th class="bg-dark">Total Inprocess</th>
											<th class="bg-dark">Balance</th>
											<?php if ($headtype == '73' || $headtype == '160') { ?>
												<th class="bg-dark">Payment Type</th>
											<?php } ?>
											<th class="bg-dark">Request Amount</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$sqlDetls = mysqli_query($con, "SELECT * FROM `fin_reversMapping_dtlsp` WHERE revmapId ='$revmapId'");
										if ($sqlDetls) {
											while ($rowRevmapdtls = mysqli_fetch_object($sqlDetls)) {
												$mapto_no = $rowRevmapdtls->mapto_no;
												if ($headtype == '1') {
													$mapto_noModlCal = $db->shownamefromidAlt('id', 'prj_po_order', "po_no='$mapto_no'");
												} else {
													$mapto_noModlCal = $rowRevmapdtls->mapto_no;
												}
												$mapto_no_value = $rowRevmapdtls->mapto_no_value;
												$mapto_no_totpaid_value = $rowRevmapdtls->mapto_no_totpaid_value;
												$mapto_no_tot_inproces = $rowRevmapdtls->mapto_no_tot_inproces;
												$mapto_no_Cl_blnc = $rowRevmapdtls->mapto_no_Cl_blnc;
												$mapping_amount = $rowRevmapdtls->mapping_amount;
												$rentEmiType = $rowRevmapdtls->rentEmiType;

												// Determine payment type
												$PaymentType = ($rentEmiType == '1') ? 'Full' : 'Partial'; ?>
												<tr>
													<?php if ($headtype == '1' || $headtype == '2') { ?>
														<td data-toggle="modal" data-target="#myModal2" onclick="CallmeModal('<?php echo $mapto_noModlCal; ?>','<?php echo $othrhead; ?>')"><?php echo $mapto_no; ?></td>
													<?php } else { ?>
														<td><?php echo $mapto_no; ?></td>
													<?php } ?>
													<td><?php echo $db->formatIndianCurrencySP($mapto_no_value, '1'); ?></td>
													<?php if ($headtype == '2') { ?>
														<td class="text-center"> <span id="joCashValue">0</span></td>
													<?php } ?>
													<td><?php echo $db->formatIndianCurrencySP($mapto_no_totpaid_value, '1'); ?></td>
													<td><?php echo $db->formatIndianCurrencySP($mapto_no_tot_inproces, '1'); ?></td>
													<td><?php echo $db->formatIndianCurrencySP($mapto_no_Cl_blnc, '1'); ?></td>
													<?php if ($headtype == '73' || $headtype == '160') { ?>
														<td><?php echo $PaymentType; ?></td>
													<?php } ?>
													<td><?php echo $db->formatIndianCurrencySP($mapping_amount, '1'); ?></td>
												</tr>
										<?php
											}
										}
										?>
									</tbody>


									<tfoot>
										<tr>
											<td colspan="6" class="text-danger" style="text-align:right;font-weight:bold">
												Grand Total Mapping Amount
											</td>
											<td class="text-danger" style="font-weight:bold">
												<?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?>
											</td>
										</tr>
										<tr>
											<td colspan="3" style="text-align: right;"> Grand Total In Words :</td>
											<td colspan="4" class="text-danger">
												<h5 class="m-0 p-0"><?php echo $db->AmountInWords($payreq_amt); ?></h5>
											</td>
										</tr>
									</tfoot>
								</table>

							</div>
						<?php } else { ?>
							<div class="row">
								<div class="col-lg-12">
									<label><strong>Attachments:</strong></label>
									<div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 10px;">
										<?php
										$paths = explode("#", $attachmentNotReq);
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
										foreach ($images as $img) {
											echo '<div style="width: 150px; height: 100px; border: 1px solid #ccc; border-radius: 5px; overflow: hidden;;text-align:center;">';
											echo '<img src="Uploads/' . $revmpId_get . '/' . $img . '" alt="Image" style="width:100%;height:80%;object-fit:cover;">';
											echo '<a href="Uploads/' . $revmpId_get . '/' . $img . '" download style="display:block;font-size:12px;color:blue;margin-top:2px;">Download</a>';
											echo '</div>';
										}

										// Display PDFs
										if ($pdfs) {
											echo '<div class="pdfDiv" style="display:flex;flex-wrap:wrap;gap:10px;">';
											foreach ($pdfs as $pdf) {
												echo '<div style="border:1px solid #ccc;border-radius:5px;padding:5px;text-align:center;width:150px;height:100px; min-width:150px;flex:1;">';
												echo '<iframe src="Uploads/' . $revmpId_get . '/' . $pdf . '" style="width:100%;height:80%;border:none;" title="PDF Preview" allowfullscreen></iframe>';
												echo '<a href="Uploads/' . $revmpId_get . '/' . $pdf . '" download style="display:block;font-size:12px;color:blue;">Download PDF</a>';
												echo '</div>';
											}
											echo '</div>';
										}
										// Display other docs
										if ($otherDocs) {
											echo '<div class="mt-1">';
											echo '<label><strong>Other Documents:</strong></label><br>';
											foreach ($otherDocs as $doc) {
												echo '<a href="Uploads/' . $revmpId_get . '/' . $doc . '" target="_blank" class="d-block text-primary" style="font-size:13px;">' . basename($doc) . '</a><br>';
											}
											echo '</div>';
										}
										?>
									</div>
								</div>
							</div>
						<?php } ?>

					</div>


				</div> <!-- End  of the Reverse mapping form details  -->

				<?Php
				if ($isRequired == '0') {
					$url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
				} else {
					$url = "finance/reverseMaping/OthpayReversemapList.php";
				}
				$menuid = getMenuById($con, $url);
				$deptid = getdeptid($con, $createdBy);
				$approver =  checkbutton($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $deptid, $mapping_amount, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'CreatedBy', 'status', $createdBy, 'stageNo', $organisation_id);

				$approvers_array = explode(",", $approver);
				$cntapprvrs = count($approvers_array);

				// print_r($approvers_array);
				// echo "<br>";
				// echo $sessionid;
				?>

				<?php if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1) { ?>
					<div class="panel panel-default" style="margin-bottom: 10px !important;"> <!-- Area of the Reverse mapping Approvals  -->
						<div class="panel-heading clearfix p-1 bg-dark">
							<div class="pull-left">
								<div class="nav nav-pills">
									<?php
									if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
									?>
										<ul class="nav nav-tabs ">
											<li class="btn btn-success mr-1" onclick="callme('approve')">Approve</li>

											<li class="btn btn-warning mr-1" onclick="callme('recheck')">Recheck</li>

											<li class="btn btn-danger mr-1" onclick="callme('reject')">Reject</li>

											<li class="btn btn-info mr-1" onclick="callme('hold')">Hold</li>
										<?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>

											<li class="btn btn-primary mr-1" onclick="callme('release')">Release</li>
										<?php } ?>
										</ul>
								</div>
							</div>
						</div>
						<div class="panel-body p-1">
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 ">

								<div class="tab-content p-0" id="tab_cntent">
									<?php if ($status != 4) { ?>
										<div class="tab-pane fade active in" id="approvel-pills">
											<div class="row">
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="form-group">
														<label for="approve">
															<h5 class="fw-bolder m-0">Approver Message</h5>
														</label>
														<textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention Description"></textarea>
													</div>
												</div>
												<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

													<button type="submit" name="approve_submit" id="approve_Submit" onclick="return aprve()" class="btn btn-success mr-2 mt-4">Submit</button>
												</div>
											</div>
										</div>
									<?php } else { ?>
										<div class="tab-pane fade active in" id="release-pills">
											<div class="row">
												<!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="releaseformdata"> -->
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="form-group">
														<label for="cancel_rf">
															<h5 class="fw-bolder m-0">Release Message</h5>
														</label>
														<textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
													</div>
												</div>
												<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
													<button type="submit" name="release_Submit" id="release_Submit" onclick="return rels()" class="btn btn-success mr-2 mt-4">Submit</button>
												</div>
												<!-- </form> -->
											</div>
										</div>
									<?php } ?>
								</div>
							</div>

						</div>
					</div> <!-- end Area of the Reverse mapping Approvals  -->
				<?php } ?>


			</div>
		</form>
		<!-- End of Reverse mapping Form hear -->


		<!-- Reverse mapping approval history taril  -->
		<div class="row">
			<div class="panel panel-default" style="margin-bottom: 8px;">
				<div class="panel-heading bg-dark">
					<h5 class="fw-bolder m-0">
						<i class="fa-duotone fa-rectangle-list fa-beat"></i> Reverse Mapping Approval Trail
					</h5>
				</div>
				<div class="panel-body" style="padding: 5px;">
					<div class="table-responsive fixed-table-container ">
						<table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
							<thead>
								<tr>
									<th class="bg-dark">Sl.NO</th>
									<th class="bg-dark">Stage Remark</th>
									<th class="bg-dark">Action By</th>
									<th class="bg-dark">Message/Instructions</th>
									<th class="bg-dark">Date</th>
									<th class="bg-dark">Time</th>
									<th class="bg-dark">IP Address</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								$revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_reversMappingsp_history` x, `mstr_emp` y WHERE x.`CreatedBy`=y.`id` AND x.`revmapId`='$revmapId' ORDER BY x.id ASC");
								while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
									$approveTime = $row89->createdDt;
									$newapproveTime = date('h:i A', strtotime($approveTime));
									$newdate = date('d-m-Y', strtotime($approveTime)); // Correct date format
								?>
									<tr>
										<td class="text-center"><?php echo $i; ?></td>
										<td class="text-center"><?php echo $row89->remark ? $row89->remark : 'Not Available'; ?></td>
										<td class="text-center"><?php echo $row89->fullname; ?></td>
										<td class="text-center"><?php echo $row89->descp; ?></td>
										<td class="text-center"><?php echo $newdate; ?></td>
										<td class="text-center"><?php echo $newapproveTime; ?></td>
										<td class="text-center"><?php echo $row89->ip_address; ?></td>
									</tr>
								<?php $i++;
								} ?>

							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<!-- End of Reverse mapping histtory trail code -->

		<div id="Loader"></div>
	</div>
</div>

<?php include("popupfordetilsview.php"); ?>
<?php include('../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
		fetchJODetails();
	});
</script>


<!-- Approval Script section -->
<script>
	function fetchJODetails() {
		$.ajax({
			type: 'POST',
			url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
			data: {
				action: 'jo_details',
				j_no: "<?php echo $mapto_no; ?>",
				p_id: "<?php echo $prjid; ?>",
				Sp_id: "<?php echo $subprj_id; ?>",
				v_id: "<?php echo $prtclrId; ?>",
				payType: ''
			},
			dataType: 'json',
			beforeSend: function() {
				$("#Loader").html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px"
                        xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
			},
			success: function(response2) {
				$("#Loader").html('');

				var joValue = parseFloat(response2.jobOrderValue) || 0;
				var jobOrderCashValue = parseFloat(response2.jobOrderCashValue) || 0;
				$("#joCashValue").text(jobOrderCashValue);
			},
			error: function() {
				$("#Loader").html('');
				alert("Error loading JO details.");
			}
		});
	}

	function formSubmit(FormType) {
		var formElement = document.querySelector("form[name='revmappingForm']");
		var formData = new FormData(formElement); // Use form element to populate FormData

		console.log([...formData]); // Log FormData content (converts FormData into an array to visualize)
		
		// All Activity Details | Santosh
		var previousPageURLs = sessionStorage.getItem('previousPageURLrevMap');
		formData.append('previousPageURLs', previousPageURLs); // Append formType to the FormData
		// End 

		formData.append('formType', FormType); // Append formType to the FormData

		$.ajax({
			url: 'revSmapingSubmission_hendlingSp.php', // URL to handle the form
			type: 'POST',
			data: formData,
			contentType: false, // Important for file upload
			processData: false, // Important for file upload
			beforeSend: function() {
				$("#Loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
			},
			success: function(response) {
				setTimeout(function() {
					$("#Loader").html('');
				}, 1500);

				try {
					response = JSON.parse(response); // Parse JSON response safely
				} catch (e) {
					console.error("Invalid JSON response:", response);
					Swal.fire({
						position: "top",
						icon: "error",
						title: `Unexpected response from server : ${response}`,
						showConfirmButton: true
					}).then(() => navigateBack()); // Refresh on invalid response
					return;
				}

				var msg = response.message;
				if (response.status === 'success') {
					$("form[name='revmappingForm']")[0].reset();
					Swal.fire({
						position: "top",
						icon: "success",
						title: msg,
						showConfirmButton: true,
						timer: 5000
					}).then(() => navigateBack()); // Redirect on success

				} else if (response.status === 'error') {
					Swal.fire({
						position: "top",
						icon: "warning",
						title: msg,
						showConfirmButton: true,
						timer: 5000
					}).then(() => navigateBack()); // Refresh on error

					console.log("Server Error Message:", response.errLog);
				}
			},
			error: function(xhr, status, error) {
				console.error("Error submitting form:", xhr.responseText);
				Swal.fire({
					position: "top",
					icon: "error",
					title: "There was an error submitting the form. Please try again.",
					showConfirmButton: true
				}).then(() => navigateBack()); // Refresh on AJAX error
			}
		});
	}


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
				var $tabContent = $('#tab_cntent');
				$tabContent.empty();
				var obj = JSON.parse(data);
				$tabContent.html(obj['pgHtml']);
			}

		});
	}

	function aprve() {
		var msg = $('#appr_msg').val().trim();
		if (msg === '') {
			alert('Please provide the Message !')
			$("#appr_msg").css("border", 'red');
			$('#appr_msg').css("border", "1px solid red");
			$('#appr_msg').focus();
			return false;
		}
		var confirmAction = confirm("Are you sure you want to Approve ?");
		if (!confirmAction) {
			event.preventDefault(); // Cancel the default action if user cancels
		} else {
			event.preventDefault();
			formSubmit('ApproveSubmit')
		}
	}


	function cencel() {
		var msg = $('#cancel_rf').val().trim();
		if (msg === '') {
			$("#cancel_rf").css("border", 'red');
			$("#cancel_rf").css("border", "1px solid red");
			$('#cancel_rf').focus();
			alert('Please provide a reject reason.');
			return false;
		}
		var confirmAction = confirm("Are you sure you want to Reject ?");
		if (!confirmAction) {
			event.preventDefault(); // Cancel the form submission if user cancels
		} else {
			event.preventDefault();
			formSubmit('CancelSubmit') // Submit the form if user confirms
		}
	}

	function reck() {
		var msg = $('#rechk_msg').val().trim();
		if (msg === '') {
			alert('Please provide the Message !')
			$("#rechk_msg").css("border", 'red');
			$('#rechk_msg').css("border", "1px solid red");
			$('#rechk_msg').focus();
			return false;
		}
		var confirmAction = confirm("Are you sure you want to Recheck ?");
		if (!confirmAction) {
			event.preventDefault(); // Cancel the default action if user cancels
		} else {
			event.preventDefault();
			formSubmit('RecheckSubmit')
		}
	}

	function hold() {
		var hold_days = $("#hold_days").val();
		var msg = $('#hold_msg').val().trim();
		if (hold_days == "") {
			$("#hold_days").css('border', '1px solid red');
			$("#hold_days").focus();
			return false;
		}
		if (msg === '') {
			$("#hold_msg").css("border", "1px solid red");
			$('#hold_msg').focus();
			alert('Please provide a Hold reason.');
			return false;
		}
		var confirmAction = confirm("Are you sure you want to Hold ?");
		if (!confirmAction) {
			event.preventDefault(); // Cancel the form submission if user cancels
		} else {
			event.preventDefault();
			formSubmit('HoldSubmit') // Submit the form if user confirms
		}
	}

	function rels() {
		var msg = $('#release_msg').val().trim();
		if (msg === '') {
			$("#hold_msg").css("border", "1px solid red");
			$('#hold_msg').focus();
			alert('Please provide a Release reason.');
			return false;
		}
		var confirmAction = confirm("Are you sure you want to Release ?");
		if (!confirmAction) {
			event.preventDefault(); // Cancel the form submission if user cancels
		} else {
			event.preventDefault();
			formSubmit('ReleaseSubmit') // Submit the form if user confirms
		}
	}

	function CallmeModal(maptoNo, otherHead) {
		if (otherHead == '2') {
			event.preventDefault();
			var joNo = maptoNo;
			// Check if joNo is empty
			if (joNo !== '') {
				// Proceed to show the modal
				$("#invdtlmodbdy").html('Your Request is in the way. Please wait....');
				$("#invdtlmodhead").html('Your Request is in the way. Please wait....');

				$.ajax({
					type: 'POST',
					url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
					data: {
						jobid: joNo
					},
					beforeSend: function() {
						$("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
					},
					cache: false,
					success: function(html) {
						$("#Loader").html('');
						$("#invdtlmodhead").empty().html('Job Order Details');
						$("#invdtlmodbdy").empty().html(html);
						$("#myModal2").modal('show'); // Show the modal
					},
				});
			}
		} else if (otherHead == '1') {
			$("#invdtlmodhead").empty().html('Loading......');
			$.ajax({
				type: 'POST',
				url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
				data: {
					poid: maptoNo
				},
				beforeSend: function() {
					$("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
				},
				cache: false,
				success: function(html) {
					$("#Loader").html('');
					$("#invdtlmodhead").empty().html('PO Details');
					$("#invdtlmodbdy").empty().html(html);
					$("#myModal2").modal('show'); // Show the modal
				},

			});
		}
	}
</script>
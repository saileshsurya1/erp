<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once('../../payment/supplierPayment/modelsForDetailsViewPage.php');
?>
<?php require_once('../../../new_header.php'); ?>

<?php
$created_by = $_SESSION['ERP_SESS_ID'];
$current_date = date("Y-m-d H:i:s");
$todaydate = date("Y-m-d");
$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id='$empid'") or die(mysqli_error($con));
while ($rrs = mysqli_fetch_array($sq)) {
	$cnnn = $rrs['fullname'];
}


if (isset($_POST['submit'])) // Add query
{
    // echo '<pre>';
    // print_r($_POST);
    // echo '</pre>';
    // exit;
	$org = mysqli_real_escape_string($con, $_POST['org']);
	$perpose = mysqli_real_escape_string($con, $_POST['perpose']);
	$party = mysqli_real_escape_string($con, $_POST['party']);
	$pr_id = mysqli_real_escape_string($con, $_POST['pr_id']);
	$esd = date('Y-m-d', strtotime(mysqli_real_escape_string($con, $_POST['esd'])));
	$eed = date('Y-m-d', strtotime(mysqli_real_escape_string($con, $_POST['eed'])));
	$cday = mysqli_real_escape_string($con, $_POST['cday']);
	$descpp = mysqli_real_escape_string($con, $_POST['descpp']);
	$amntt = mysqli_real_escape_string($con, $_POST['amntt']);
	$spr_id = mysqli_real_escape_string($con, $_POST['spr_id']);
	$ip_address =  $_SERVER['REMOTE_ADDR'];
	$prrecd = mysqli_query($con, "SELECT id,lcrno from `fin_lcr` where status='1' ORDER BY `id` DESC limit 1");
	$cntrd = mysqli_num_rows($prrecd);
	if ($cntrd > 0) {
		$rqnodata = mysqli_fetch_object($prrecd);
		$pr_reqno = $rqnodata->id;
		$incr = $pr_reqno + 1;
		$str = 'LCR-';
		$str .= $incr;
		$lcrnumber = $str;
	} else {
		$lcrnumber = 'LCR-1';
	}
	$po_no = count($_POST['pono']);
	if ($po_no > 0) {

		mysqli_begin_transaction($con);
		$failedStep = '';

		try {
			$query = mysqli_query($con, "INSERT INTO `fin_lcr`(org,purpose,lcrno,lcrdt,party,pr_id,spr_id,cday,esd,eed,amntt,descpp,enter_by,dt,created_by,created_on,status,aprv_status,stage_no) VALUES ('$org', '$perpose', '$lcrnumber', '$todaydate', '$party','$pr_id','$spr_id', '$cday', '$esd', '$eed',$amntt, '$descpp', '$empid', '$todaydate','$created_by','$current_date','1','0','0')");

			if (!$query) {
				$failedStep = 'Saving LC Request (fin_lcr)';
				throw new Exception(mysqli_error($con));
			}

			$lid = mysqli_insert_id($con);
			$txtq = count($_POST['txt']);

			$insertsql = mysqli_query($con, "INSERT INTO fin_lcr_req_aprv (lc_rq_id,check_status,aprvr_stg,aprvr_id,msg,remark,message,ip_address,updated_on,group_id,hold_days,hold_end_date) VALUES ('$lid','0','0','$created_by','$descpp','Raised','Request Raised','$ip_address','$current_date','1','0','0000-00-00 00:00:00')");
			if (!$insertsql) {
				$failedStep = 'Saving approval record (fin_lcr_req_aprv)';
				throw new Exception(mysqli_error($con));
			}

			for ($j = 0; $j < $txtq; $j++) {
				if (isset($_POST['txt'][$j])) {
					$txt =  mysqli_real_escape_string($con, $_POST['txt'][$j]);
				} else {
					$txt = '';    //
				}
				$queryq1 = "INSERT INTO `fin_lcr_other_terms` (lcr_id,txt,status) VALUES ('$lid','$txt','1')";
				$sql1 = mysqli_query($con, $queryq1);
				if (!$sql1) {
					$failedStep = 'Saving other term #' . ($j + 1) . ' (fin_lcr_other_terms)';
					throw new Exception(mysqli_error($con));
				}
			}

			for ($i = 0; $i < $po_no; $i++) {
				if (isset($_POST['pono'][$i])) {
					$pono = mysqli_real_escape_string($con, $_POST['pono'][$i]);
				} else {
					$pono = 0;
				}
				if (isset($_POST['amnt'][$i])) {
					$amnt = mysqli_real_escape_string($con, $_POST['amnt'][$i]);
				} else {
					$amnt = 0;
				}
				$queryq = "INSERT INTO `fin_lcr_po_dtls`(lcr_id,po_no,amnt,status) VALUES ('$lid','$pono','$amnt','1')";
				$sql = mysqli_query($con, $queryq);
				if (!$sql) {
					$failedStep = 'Saving PO/Job Order #' . ($i + 1) . ' (fin_lcr_po_dtls)';
					throw new Exception(mysqli_error($con));
				}
			}

			mysqli_commit($con);

			$msg = "LCR Submitted Successfully  ...";
			if ($perpose == "Supplier") {
				$party_fetchs = mysqli_query($con, "SELECT `supplier_name` AS partyname FROM prj_supplier WHERE id='$party'");
				$party_data = mysqli_fetch_object($party_fetchs);
			} else if ($perpose == "Vendor") {
				$party_fetchs = mysqli_query($con, "SELECT `vendor_name` AS partyname FROM prj_vendor WHERE id='$party'");
				$party_data = mysqli_fetch_object($party_fetchs);
			}
			$proj_fetchs = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE id='$pr_id'");
			$proj_data = mysqli_fetch_object($proj_fetchs);

			$notmsg = "Rs." . $_POST['amntt'] . " LC Request no. " . $lcrnumber . " for " . $party_data->partyname . " of " . $proj_data->pname . " is pending for first stage approval";
			sendWfnotification($con, $notmsg, $lid, "LC Request", $lcrnumber, $_POST['amntt'], "82", "finance/LC_Processing/LC_Request/lcreqlist.php", $created_by);
			echo "<script>
                    window.location.href = 'lcreqlist.php';
            </script>";

		} catch (Exception $e) {
			mysqli_rollback($con);
			$errMsg = $failedStep . ' failed: ' . $e->getMessage();
			echo "<script>alert(" . json_encode($errMsg) . ");</script>";
			$msg = "LCR Submission Failed - " . $failedStep;
		}

	} else {
		$msg = "A Purchase Order (PO) / Job Order (JO) is required for an LC request.!";
	}
}

if (isset($_POST['update'])) // Add query
{
	$id = $_GET['id'];
	$org = $_POST['org'];
	$perpose = $_POST['perpose'];
	$party = $_POST['party'];
	$pr_id = $_POST['pr_id'];
	$esd = date('Y-m-d', strtotime($_POST['esd']));
	$eed = date('Y-m-d', strtotime($_POST['eed']));
	$cday = $_POST['cday'];
	$descpp = $_POST['descpp'];
	$po_no = count($_POST['pono']);
	$amntt = mysqli_real_escape_string($con, $_POST['amntt']);
	$spr_id = mysqli_real_escape_string($con, $_POST['spr_id']);
	$ip_address =  $_SERVER['REMOTE_ADDR'];
	if ($po_no > 0) {

		mysqli_begin_transaction($con);
		$failedStep = '';

		try {
			$query = mysqli_query($con, "UPDATE `fin_lcr` SET org ='$org',purpose ='$perpose',  party ='$party', pr_id = '$pr_id',spr_id = '$spr_id', cday ='$cday' ,esd ='$esd' ,eed = '$eed',descpp = '$descpp',aprv_status = '0',stage_no = '0' WHERE id='$id' ");
			if (!$query) {
				$failedStep = 'Updating LC Request (fin_lcr)';
				throw new Exception(mysqli_error($con));
			}

			$qwertyqry = mysqli_query($con, "DELETE FROM `fin_lcr_other_terms` WHERE lcr_id='$id' ");
			if (!$qwertyqry) {
				$failedStep = 'Clearing old other terms (fin_lcr_other_terms)';
				throw new Exception(mysqli_error($con));
			}

			$qwertyqry = mysqli_query($con, "DELETE FROM `fin_lcr_po_dtls` WHERE lcr_id='$id' ");
			if (!$qwertyqry) {
				$failedStep = 'Clearing old PO details (fin_lcr_po_dtls)';
				throw new Exception(mysqli_error($con));
			}

			$expnmsg_sql =  "UPDATE fin_lcr_req_aprv SET check_status ='94'  WHERE lc_rq_id = '" . $id . "'";
			$sql_query5 = mysqli_query($con, $expnmsg_sql);
			if (!$sql_query5) {
				$failedStep = 'Expiring previous approval record (fin_lcr_req_aprv)';
				throw new Exception(mysqli_error($con));
			}

			$insertsql = mysqli_query($con, "INSERT INTO fin_lcr_req_aprv (lc_rq_id,check_status,aprvr_stg,aprvr_id,msg,remark,message,ip_address,updated_on,group_id,hold_days,hold_end_date	) VALUES ('$id','0','0','$created_by','$descpp','Update and Raised','Update and Raised','$ip_address','$current_date','1','0','0000-00-00 00:00:00')");
			if (!$insertsql) {
				$failedStep = 'Saving new approval record (fin_lcr_req_aprv)';
				throw new Exception(mysqli_error($con));
			}

			$txtq = count($_POST['txt']);

			for ($j = 0; $j < $txtq; $j++) {
				if (isset($_POST['txt'][$j])) {
					$txt = $_POST['txt'][$j];
				} else {
					$txt = '';    //
				}
				$queryq1 = "INSERT INTO `fin_lcr_other_terms` (lcr_id,txt,status) VALUES ('$id','$txt','1')";
				$sql1 = mysqli_query($con, $queryq1);
				if (!$sql1) {
					$failedStep = 'Saving other term #' . ($j + 1) . ' (fin_lcr_other_terms)';
					throw new Exception(mysqli_error($con));
				}
			}

			for ($i = 0; $i < $po_no; $i++) {
				if (isset($_POST['pono'][$i])) {
					$pono = $_POST['pono'][$i];
				} else {
					$pono = 0;
				}
				if (isset($_POST['amnt'][$i])) {
					$amnt = $_POST['amnt'][$i];
				} else {
					$amnt = 0;
				} 
				$queryq = "INSERT INTO `fin_lcr_po_dtls`(lcr_id,po_no,amnt,status) VALUES ('$id','$pono','$amnt','1')";
				$sql = mysqli_query($con, $queryq);
				if (!$sql) {
					$failedStep = 'Saving PO/Job Order #' . ($i + 1) . ' (fin_lcr_po_dtls)';
					throw new Exception(mysqli_error($con));
				}
			}

			mysqli_commit($con);

			$msg = "LCR Updated Successfully  .....";

			if ($perpose == "Supplier") {
				$party_fetchs = mysqli_query($con, "SELECT `supplier_name` AS partyname FROM prj_supplier WHERE id='$party'");
				$party_data = mysqli_fetch_object($party_fetchs);
			} else if ($perpose == "Vendor") {
				$party_fetchs = mysqli_query($con, "SELECT `vendor_name` AS partyname FROM prj_vendor WHERE id='$party'");
				$party_data = mysqli_fetch_object($party_fetchs);
			}
			$proj_fetchs = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE id='$pr_id'");
			$proj_data = mysqli_fetch_object($proj_fetchs);

			$notmsg = "Rs." . $_POST['amntt'] . " LC Request no. " . $lcrnumber . " for " . $party_data->partyname . " of " . $proj_data->pname . "update request is pending for first stage approval";
			sendWfnotification($con, $notmsg, $id, "LC Request", $lcrnumber, $_POST['amntt'], "82", "finance/LC_Processing/LC_Request/lcreqlist.php", $created_by);
			echo "<script>
                    window.location.href = 'lcreqlist.php';
            </script>";

		} catch (Exception $e) {
			mysqli_rollback($con);
			$errMsg = $failedStep . ' failed: ' . $e->getMessage();
			echo "<script>alert(" . json_encode($errMsg) . ");</script>";
			$msg = "LCR Update Failed - " . $failedStep;
		}

	} else {
		$msg = "A Purchase Order (PO) / Job Order (JO) is required for an LC request.!";
	}
}
?>



<script>
	function isNumberKey(evt) {
		var charCode = (evt.which) ? evt.which : evt.keyCode
		return !(charCode > 31 && (charCode < 48 || charCode > 57));
	}
	$(function() {
    	$('#esd').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: "DD/MM/YYYY",
            icons: {
                time: 'fa-sharp fa-solid fa-alarm-clock',
                date: 'fa-duotone fa-trash-can',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-chevron-up',
                clear: 'fa fa-trash',
                close: 'fa fa-close'
            },
        });
        $('#eed').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: "DD/MM/YYYY",
            icons: {
                time: 'fa-sharp fa-solid fa-alarm-clock',
                date: 'fa-duotone fa-trash-can',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-chevron-up',
                clear: 'fa fa-trash',
                close: 'fa fa-close'
            },
        });
	});
</script>

<style>
	.glyphicon {
		line-height: 0 !important;
	}

	/* Modal font sizing (fixed selector: was #myModal3, actual modal id is #myModal69) */
	#myModal, #myModal2, #myModal69,
	#myModal .modal-content, #myModal2 .modal-content, #myModal69 .modal-content,
	.modal-title, .modal-header, .modal-footer,
	#showledgerstmtdiv, #showledgerstmtdiv table {
		font-size: 12px !important;
	}

	/* Form field / label sizing kept separate from modal sizing so each can be
	   tuned independently and debugged in isolation */
	#page-wrapper,
	#page-wrapper .form-control,
	#page-wrapper .input-group-addon {
		font-size: 12px !important;
	}
	#page-wrapper label,
	#page-wrapper .control-label {
		font-size: 12px !important;
		font-weight: 600;
	}
	#page-wrapper table th,
	#page-wrapper table td {
		font-size: 12px !important;
	}
</style>

<title>ADD LC Request : Suryam Group</title>

<div id="page-wrapper">
	<section class="top-sec">
		<div class="panel panel-default">
			<div class="panel-body p-1">

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
					<h4 class="alert-success fw-bolder p-3 text-center"><?php if (isset($_GET['id'])) {
																			echo "Update LC Request No ";
																		} else {
																			echo "Add LC Request No ";
																		} ?>
						<span class="float-right list_icon">
							<a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/lcreqlist.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
						</span>
					</h4>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
					<?php
					if (isset($msg)) {
						echo "<b style=color:green;>" . $msg . "</b>";
						echo "<br>";
					}
					?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
						<?php
						if (isset($_GET['id'])) {
						    $fetch_purpose = mysqli_query($con, "SELECT x.purpose FROM `fin_lcr` x WHERE x.`id`='" . $_GET['id'] . "' ");
                        	$fetch_purpose = mysqli_fetch_object($fetch_purpose);
                        	$purpose = $fetch_purpose->purpose;
                        	if($purpose == "Supplier"){
							$query = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`pname`,b.`spname`, c.`fullname` 
                        		FROM `fin_lcr` x
                        		LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`
                        		LEFT JOIN `prj_supplier` z ON x.`party`=z.`id`
                        		LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`
                        		LEFT JOIN `prj_subproject` b ON x.`spr_id`=b.`id`
                        		LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`
                        		WHERE x.`status`='1' AND x.`id`='" . $_GET['id'] . "' ");
							$fetcheddata = mysqli_fetch_object($query);
                        	}else if($purpose == "Vendor"){
                        	    $query = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`vendor_name`, a.`pname`,b.`spname`, c.`fullname` 
                        		FROM `fin_lcr` x
                        		LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`
                        		LEFT JOIN `prj_vendor` z ON x.`party`=z.`id`
                        		LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`
                        		LEFT JOIN `prj_subproject` b ON x.`spr_id`=b.`id`
                        		LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`
                        		WHERE x.`status`='1' AND x.`id`='" . $_GET['id'] . "' ");
							$fetcheddata = mysqli_fetch_object($query);
                        	}
						}
						?>
						<input type="hidden" name="rcrdid" id="rcrdid" value="<?php echo $id = isset($_GET['id']) ? $_GET['id'] : ''; ?>">
						<input type="hidden" name="party_id" id="party_id" value="<?php echo $party_id = isset($_GET['id']) ? $fetcheddata->party : ''; ?>">
						<input type="hidden" name="project_id" id="project_id" value="<?php echo $proj_id = isset($_GET['id']) ? $fetcheddata->pr_id : ''; ?>">

						<div class="form-group col-lg-12 col-md-12">
							<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 p-0">
								<div class="form-group col-md-12">
									<label for="org">Organization</label>
									<select name="org" id="org" class="form-control col-lg-3 col-md-3 col-sm-6">
										<option value="">---Select Org---</option>
										<?php
										$sqs = mysqli_query($con, "SELECT DISTINCT y.`id`, y.`organisation` FROM `prj_organisation` y WHERE y.`status`='1'") or die(mysqli_error($con));
										while ($rsm = mysqli_fetch_array($sqs)) {
											$idds = $rsm['id'];
											$organisation = $rsm['organisation'];

											if (isset($_GET['id'])) {
												$selected = ($fetcheddata->org == $idds) ? 'selected' : '';
										?>
												<option value="<?php echo $fetcheddata->org; ?>" <?php echo $selected; ?>><?php echo $fetcheddata->organisation; ?></option>
												;
											<?php
											} else {
											?>
												<option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
										<?php
											}
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="perpose">Purpose</label>
									<select name="perpose" id="perpose" class="form-control col-lg-3 col-md-3 col-sm-6">
										<option value="">---Select---</option>

										<option value="Supplier"
											<?php if (isset($_GET['id']) && trim($fetcheddata->purpose) == 'Supplier') echo 'selected'; ?>>
											Supplier
										</option>

										<option value="Vendor"
											<?php if (isset($_GET['id']) && trim($fetcheddata->purpose) == 'Vendor') echo 'selected'; ?>>
											Vendor
										</option>

									</select>
								</div>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="vendnm">Party</label>
									<div id="loadparty">
										<select name="party" id="party" class="form-control col-lg-3 col-md-3 col-sm-6" >
											<option value="">Select Party</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="crlim">Party Credit Limit</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="crlim" id="crlim" value="<?php if (isset($_GET['prid'])) {
                                                                                                                    echo $srow->crlim;
                                                                                                                } ?>" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="smartCreditLimit(1, 'suplrCreditLimit_dtls')"
                                            <input type="hidden" class="form-control" name="Suplrcrlim" id="Suplrcrlim" value="<?php if (isset($_GET['prid'])) {
                                                                                                                                    echo $srow->crlim;
                                                                                                                                } ?>" placeholder="0.00" autocomplete="off" readonly>
                                        <input type="hidden" class="form-control" name="suplr_ovralid" id="suplr_ovralid" readonly>
                                    </div>
                                </div>
                            </div>
							
						</div>
                        <div class="form-group col-lg-12 col-md-12">
                            
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="dcbal">Party Debit/Credit Balance</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php if (isset($_GET['prid'])) {
                                                                                                                    echo $srow->dcbal;
                                                                                                                } ?>" data-toggle="modal" data-target="#myModal" placeholder="0.00" autocomplete="off" readonly onclick="smartLedger()">
                                        <input type="hidden" class="form-control" name="suplr_dcbal" id="suplr_dcbal" value="<?php if (isset($_GET['prid'])) {
                                                                                                                                    echo $srow->dcbal;
                                                                                                                                } ?>" placeholder="0.00" autocomplete="off" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="inprocessAmntS">Party Inprocess Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="inprocessAmntS" id="inprocessAmntS" onclick="smartInprocess(3, 'detailsView')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" autocomplete="off" readonly>
                                        <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                                        <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                        <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                                        <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                                        <input type="hidden" name="adjPen" id="adjPen" value="" class="form-control">
                                        <input type="hidden" name="jrnlExpPen" id="jrnlExpPen" value="" class="form-control">
                                        <input type="hidden" name="DirDbPen" id="DirDbPen" value="" class="form-control">
                                        <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="balnceAmntSuplr">Party Balance</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                                                    ?>" placeholder="0.00" autocomplete="off" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
									<div id="loadproj">
										<select name="pr_id" id="pr_id" class="form-control col-lg-3 col-md-3 col-sm-6" >
											<?php
											if (isset($_GET['id'])) {
												echo "<option value='$fetcheddata->pr_id'>$fetcheddata->pname</option>";
												$purpose = $fetcheddata->purpose;
												if($purpose == "Supplier"){
												    $sql_fetchs = mysqli_query($con, "SELECT x.`prj_id`, y.`pname`, y.`id` as pid FROM `prj_po_order` x, `prj_project` y WHERE x.`prj_id`=y.`id` AND x.`org_id`='$fetcheddata->org' GROUP BY y.`pname`");
												}else if($purpose == "Vendor"){
												    $sql_fetchs = mysqli_query($con, "SELECT x.`proj_id`, y.`pname`, y.`id` as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`orgn`='$fetcheddata->org' GROUP BY y.`pname`");
												}
												while ($rowm = mysqli_fetch_object($sql_fetchs)) {
													$pjid = $rowm->pid;
													$pname = $rowm->pname;
											?>
													<option value="<?php echo $pjid; ?>"><?php echo $pname; ?></option>
											<?php
												}
											}
											?>
											<option value="">Select Project</option>
										</select>
									</div>
								</div>
							</div>
                        </div>
                            
						<div class="form-group col-lg-12 col-md-12">
							<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="spr_id">Sub Project Name</label>
									<div id="loadsproj">
										<select name="spr_id" id="spr_id" class="form-control col-lg-3 col-md-3 col-sm-6">
											<?php
											if (isset($_GET['id'])) {
												echo "<option value='$fetcheddata->spr_id'>$fetcheddata->spname</option>";
												$purpose = $fetcheddata->purpose;
												if($purpose == "Supplier"){
												    $sql_fetchs = mysqli_query($con, "SELECT x.`sp_id`, y.`spname`, y.`id` as spid FROM `prj_po_order` x, `prj_subproject` y WHERE x.`sp_id`=y.`id` AND x.`org_id`='$fetcheddata->org' AND x.`prj_id`='$fetcheddata->pr_id' GROUP BY y.`spname` ");
												} else if($purpose == "Vendor"){
												    $sql_fetchs = mysqli_query($con, "SELECT x.`sub_proj_id`, y.`spname`, y.`id` as spid FROM `prj_joborder_req_dtls` x INNER JOIN `prj_subproject` y ON x.sub_proj_id = y.id INNER JOIN `prj_joborder_req` z ON z.uniqval = x.uniqcode WHERE z.orgn = '$fetcheddata->org' AND z.proj_id = '$fetcheddata->pr_id' GROUP BY y.`spname` ");
												}                                  
												while ($rowm = mysqli_fetch_object($sql_fetchs)) {
													$spjid = $rowm->spid;
													$spname = $rowm->spname;
											?>
													<option value="<?php echo $spjid; ?>"><?php echo $spname; ?></option>
											<?php
												}
											}
											?>
											<option value="">Select Sub Project</option>
										</select>
									</div>
								</div>
							</div>
						    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="totvendorpaid">Project Value </label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                                    </div>
                                    <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                                    <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="totvendorpaid">Project Debit/Credit Balance </label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                        <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly>
                                        <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly>
                                        <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly>
                                    </div>
                                    <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
                                    </div>
                                </div>
                            </div>
						</div>
						
						<div class="form-group col-lg-12 col-md-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="prjnm">Project Inprocess Amount<span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly>
                                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly>
                                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly>
                                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly>
                                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly>
                                    <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                                    <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                                    <div class="col-md-12" id="errorsprjBamount" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6">
								<div class="form-group">
									<label for="cday">Credit Days</label>
									<input type="text" name="cday" id="cday" class="form-control col-lg-3 col-md-3 col-sm-6" value="<?php
																											if (isset($_GET['id'])) {
																												echo $fetcheddata->cday;
																											} ?>" placeholder="Enter only numbers ...." autocomplete="off" onkeypress="return isNumberKey(event);">
								</div>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-6">
								<div class="form-group">
									<label for="esd">From Date</label>
									<input type="text" name="esd" id="esd" value="<?php
																					if (isset($_GET['id'])) {
																						$sdt = $fetcheddata->esd;
																						$sDate = date("d/m/Y", strtotime($sdt));
																						echo $sDate;
																					} ?>" class="form-control col-lg-3 col-md-3 col-sm-6">
								</div>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-6">
								<div class="form-group">
									<label for="eed">Expiry Date</label>
									<input type="text" name="eed" id="eed" value="<?php
																					if (isset($_GET['id'])) {
																						$sdt = $fetcheddata->eed;
																						$sDate = date("d/m/Y", strtotime($sdt));
																						echo $sDate;
																					} ?>" class="form-control col-lg-3 col-md-3 col-sm-6">
								</div>
							</div>
                            
                        </div>
                        <div class="form-group col-lg-12 col-md-12">
                            
							
                            <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                                <label for="note" style="color:red"> ** Note :</label>
                                <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                            </div>
                            <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                                <label for="note" style="color:red"> ** Note :</label>
                                <label for=""> Party Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Party_Credit_Limit <label style="color:red"> + </label> Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Party_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                            </div>
     
                        </div>
						
						
						<div class="col-lg-12 col-md-12 p-2" style="background-color: #ebe7e7;">
							<div id="podtl">
								<div class="col-lg-3 col-md-3 col-sm-6">
									<div class="form-group">
										<label for="pono">PO/Job Order No. :</label>
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<label for="amnt">Amount :</label>
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<a href="javascript:void(0);" class="btn btn-primary btn-xs add_field_button" onclick="return getPo();">+</a>
									</div>
								</div>
								<?php
								if (isset($_GET['id'])) {
									$x = 0;

									$sqlquery = mysqli_query($con, "SELECT x.*,y.`po_no` as ponoorginal
                                                            FROM `fin_lcr_po_dtls` AS x 
                                                            LEFT JOIN `prj_po_order` AS y ON  x.`po_no`=y.`id`
                                                            WHERE x.`status`='1' and x.`lcr_id`='" . $_GET['id'] . "' ");

									while ($data = mysqli_fetch_object($sqlquery)) {
										$x++;
								?>
										<div class="input_fields_wrap row" id="input_fields_wrap<?= $x; ?>" data-id='<?= $x; ?>'>
											<div class="col-lg-12 col-md-6 col-sm-6">
												<div class="col-lg-3 col-md-3 col-sm-6">
													<div class="form-group">
                                                        <select name="pono[]" id="pono<?= $x; ?>" class="form-control col-lg-3 col-md-3 col-sm-6" required onchange="get_PO_amount(<?= $x; ?>, this.value);">
                                                            
                                                            <option value="">--Select PO/JOB ORDER NO--</option>
                                                        
                                                            <?php
                                                            if (trim($fetcheddata->purpose) == 'Supplier') {
                                                        
                                                                $sqs = mysqli_query($con, "
                                                                    SELECT 
                                                                        po_order.*, 
                                                                        po_terms.lc
                                                                    FROM prj_po_order AS po_order
                                                                    LEFT JOIN pur_po_terms AS po_terms 
                                                                        ON po_order.unique_id = po_terms.unique_id
                                                                    WHERE 
                                                                        po_terms.lc = 'Yes'
                                                                        AND po_order.prj_id = '".$fetcheddata->pr_id."'
                                                                        AND po_order.org_id = '".$fetcheddata->org."'
                                                                        AND po_order.supl_name = '".$fetcheddata->party."'
                                                                        AND po_order.status = '1'
                                                                ");
                                                        
                                                                foreach ($sqs as $key => $rsm) {
                                                        
                                                                    $selected = ($rsm['id'] == $data->po_no) ? 'selected' : '';
                                                                    ?>
                                                        
                                                                    <option value="<?= $rsm['id']; ?>" <?= $selected; ?>>
                                                                        <?= $rsm['po_no']; ?>
                                                                    </option>
                                                        
                                                                    <?php
                                                                }
                                                        
                                                            } else {
                                                        
                                                                $sqs = mysqli_query($con, "
                                                                    SELECT 
                                                                        a.id,
                                                                        a.jon,
                                                                        b.id AS jrnLCid,
                                                                        b.uniqcode,
                                                                        b.lc_amnt
                                                                    FROM prj_joborder_req a
                                                                    INNER JOIN prj_joborder_lc b 
                                                                        ON a.uniqval = b.uniqcode
                                                                    WHERE 
                                                                        a.vendor = '".$fetcheddata->party."'
                                                                        AND a.id = '".$data->po_no."'
                                                                        AND a.app_status = '1'
                                                                        AND a.block_req_raise != '1'
                                                                        AND a.jo_acceptance = '1'
                                                                        AND b.lc = 'Yes'
                                                                ");
                                                        
                                                                foreach ($sqs as $key => $rsm) {
                                                        
                                                                    $selected = ($rsm['id'] == $data->po_no) ? 'selected' : '';
                                                                    ?>
                                                        
                                                                    <option value="<?= $rsm['id']; ?>" <?= $selected; ?>>
                                                                        <?= $rsm['jon']; ?>
                                                                    </option>
                                                        
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        
                                                        </select>
													</div>
												</div>
												<div class="col-lg-2">
													<div class="form-group">
														<div class="amnts1">
															<input type="text" readonly="" name="amnt[]" id="amnt<?= $x; ?>" class="form-control calalwd" value="<?php echo $data->amnt;
																																									$snglmnt = $data->amnt; ?>">
														</div>
													</div>
												</div>
												<div class="col-lg-2">
													<div class="form-group">
														<a href="javascript:void(0);" class="btn btn-danger btn-xs" id="remove_field<?= $x; ?>" onclick="remove_PO_field(<?= $x; ?>);" style="margin-top:3px;">X</a>
													</div>
												</div>
											</div>
										</div>
								<?php
									}
								}
								?>
							</div>
							<div class="col-lg-12">
								<div class="col-lg-3" style="text-align:right;">
									<div class="form-group"><br>
										<label for="tot">Total PO Amount:</label>
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<input type="text" readonly name="amntt" id="amntt" value="" class="form-control">
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-lg-12">
								<div class="col-lg-3">
									<div class="form-group">
										<label for="ot">Other Terms :</label>
									</div>
								</div>
							</div>
							<div class="input_fields_wraps">
								<?php
								if (isset($_GET['id'])) {
									$sqlquery = mysqli_query($con, "SELECT * FROM `fin_lcr_other_terms` WHERE lcr_id='$id'  ");
									while ($data = mysqli_fetch_object($sqlquery)) { ?>
										<div class="col-lg-12" id="append">
											<div class="col-lg-4">
												<div class="form-group">
													<div class="txt">
														<input type="text" name="txt[]" id="txt" value="<?php echo $data->txt; ?>" class="form-control" required autocomplete="off">
													</div>
												</div>
											</div>
											<div class="col-lg-2"><button class="btn btn-danger btn-xs " id="remove_field" style="margin-top:3px;">X</button></div>
										</div>
									<?php
									}
								} else { ?>
									<div class="col-lg-12">
										<div class="col-lg-4">
											<div class="form-group">
												<div class="txt">
													<input type="text" name="txt[]" id="txt" class="form-control" required autocomplete="off">
												</div>
											</div>
										</div>
									</div>
								<?php } ?>
							</div>
						</div>
						<div id="getdtll">
						</div>
						<div class="col-lg-12">
							<div class="form-group">
								<label for="descpp">Description</label>
								<textarea name="descpp" required id="descpp" class="form-control" placeholder="Description Here......"><?php if (isset($_GET['id'])) {
																																			echo $fetcheddata->descpp;
																																		} ?></textarea>
							</div>
						</div>

						<div class="col-lg-12"><br>
							<input type="submit" name="<?php if (isset($_GET['id'])) {
															echo "update";
														} else {
															echo "submit";
														} ?>" id="<?php if (isset($_GET['id'])) {
																		echo "update";
																	} else {
																		echo "submit";
																	} ?>" value="<?php if (isset($_GET['id'])) {
																						echo "UPDATE";
																					} else {
																						echo "SUBMIT";
																					} ?>" class="btn btn-success mr-2" style="float:right;">
						</div>
					</form>
					<p style="padding-top:20px;">&nbsp;</p>
					   <div class="modal fade" id="myModal" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Party Details</h4>
                                    </div>
                                    <div class="modal-body" style="padding-top:0px;">
                                        <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
                                            <div class="panel-body" id="showledgerstmtdiv">
                                                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                                                    <thead>
                                                        <tr class="warning">
                                                            <td colspan="4">
                                                                <strong>Supplier Name : </strong><span id="requester_name"><span><br>
                                                                        <strong>Organisation : </strong>ALL
                                                            </td>
                                                            <td colspan="3">
                                                                <strong>Opening Balance : </strong>₹<span id="opening_balance"><span>
                                                            </td>
                                                        </tr>
                                                        <tr class="info">
                                                            <th style="text-align: left;">S/N</th>
                                                            <th style="text-align: left;">Created Date</th>
                                                            <th style="text-align:left;">Invoice No</th>
                                                            <th style="text-align: left;">Organisation</th>
                                                            <th style="text-align: left;">Dr.</th>
                                                            <th style="text-align: left;">Cr.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tabledetails">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

					<!-- First Modal -->
					<div class="modal fade" id="myModal2" role="dialog">
					  <div class="modal-dialog modal-lg">
					    <div class="modal-content" style="background-color: #fafafa;">
					      <div class="modal-header">
					        <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
					        <h4 class="modal-title" id="invdtlmodhead">Invoice Note Details</h4>
					      </div>
					      <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy"></div>
					      <div class="modal-footer">
					        <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
					      </div>
					    </div>
					  </div>
					</div>
					<!-- Second Modal -->
					<div class="modal fade" id="myModal69" role="dialog">
					  <div class="modal-dialog modal-lg">
					    <div class="modal-content">
					      <div class="modal-header">
					        <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
					        <h4 class="modal-title" id="invdtlmodhead3">Vendor Invoice Note Details</h4>
					      </div>
					      <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy3"></div>
					      <div class="modal-footer">
					        <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
					      </div>
					    </div>
					  </div>
					</div>
					<script>
					$(document).ready(function(){
					    // Clear contents when close button is clicked
					    $(".modal").on('hidden.bs.modal', function () {
					        $(this).find(".modal-title").empty();
					        $(this).find(".modal-body").empty();
					    });
					});
					</script>
				</div>

			</div>
		</div>
	</section>
</div>
<?php require_once('../../../new_footer.php'); ?>

	<script type="text/javascript">
		$(function() {
			$("#org").select2();
			$("#perpose").select2();
			$("#party").select2();
			$("#pr_id").select2();
			$("#spr_id").select2();
		});

	</script>

	<script type="text/javascript">
		$(document).ready(function() {

			$("#submit").click(function() {

				var org = $("#org").val();
				var perpose = $("#perpose").val();
				var party = $("#party").val();
				var pr_id = $("#pr_id").val();
				var spr_id = $("#spr_id").val();
				var cday = $("#cday").val();
				var esd = $("#esd").val();
				var eed = $("#eed").val();
				var descpp = $("#descpp").val();
				var amntt = parseFloat($("#amntt").val()) || 0;

				if (org == '') {
					alert("Select Organization ..........");
					$("#org").focus();
					return false;
				}

				if (perpose == '') {
					alert("Select Purpose .........");
					$("#perpose").focus();
					return false;
				}

				if (party == '') {
					alert("Select Supplier . ......");
					$("#party").focus();
					return false;
				}

				if (pr_id == '') {
					alert("Please select project ......");
					$("#pr_id").focus();
					return false;
				}

				if (spr_id == '') {
					alert("Please select sub project ......");
					$("#spr_id").focus();
					return false;
				}

				if (cday == '') {
					alert("Enter Credit Days .......");
					$("#cday").focus();
					return false;
				}

				if (esd == '') {
					alert("Enter Starting Date .......");
					$("#esd").focus();
					return false;
				}

				if (eed == '') {
					alert("Enter Expire Date ......");
					$("#eed").focus();
					return false;
				}

				if ($.trim(descpp) == '') {
					alert("Enter Description ......");
					$("#descpp").focus();
					return false;
				}

				if ($('select[name="pono[]"]').length == 0) {
					alert("Please add at least one PO/Job Order ......");
					return false;
				}

				var poError = 0;
				$('select[name="pono[]"]').each(function() {
					if ($(this).val() == '') {
						poError += 1;
						$(this).css('border', '1px solid red');
					} else {
						$(this).css('border', '1px solid green');
					}
				});

				if (poError > 0) {
					alert("Please select a valid PO/Job Order No. for all rows ......");
					return false;
				}

				// esd / eed are DD/MM/YYYY, parse manually — new Date(string) can't be trusted for this format
				function parseDMY(str) {
					var parts = str.split('/');
					if (parts.length != 3) return null;
					return new Date(parts[2], parts[1] - 1, parts[0]);
				}

				var esdDate = parseDMY(esd);
				var eedDate = parseDMY(eed);

				if (esdDate && eedDate && eedDate <= esdDate) {
					alert("Expiry Date must be greater than From Date ......");
					$("#eed").focus();
					return false;
				}

				// balances are formatted like "12345.67 Dr" / "12345.67 Cr"
				function parseBalance(str) {
					if (!str) return 0;
					var isDr = /Dr/i.test(str);
					var num = parseFloat(String(str).replace(/[^0-9.\-]/g, '')) || 0;
					return isDr ? -Math.abs(num) : num;
				}

				var partyBalance = parseBalance($("#balnceAmntSuplr").val());
				var projectBalance = parseBalance($("#subprj_Incvalue_SW").val());

				if (amntt > partyBalance || amntt > projectBalance) {
					var proceed = confirm("Requested Amount (Rs. " + amntt.toFixed(2) + ") exceeds the corresponding Party/Project Balance. Do you still want to submit?");
					if (!proceed) {
						return false;
					}
				}
				
				if (amntt == 0 || amntt == '') {
					alert("Requested Amount can't be zero");
					
						return false;
					
				}

				return true;

			});


			$("#add_field_button").click(function() {

				error = 0;

				$('select[name="pono[]"]').each(function() {
					if ($(this).val() == '') {
						error += 1;
						$('select[name="pono[]"]').css('border', '1px solid red');
					} else {
						$('select[name="pono[]"]').css('border', '1px solid green');
					}

				});

				if (error > 0) {
					return false;
				} else {
					return true;
				}
			});

		});
	</script>



	<script type="text/javascript">

		$(document).on('change', '#spr_id, #pr_id, #party, #org', function() {
			$('.input_fields_wrap').remove();
			$('#amntt').val('0.00');
		});
		
		$(document).ready(function () {
        
            $("#org").select2();
            $("#perpose").select2();
            $("#party").select2();
            $("#pr_id").select2();
            $("#spr_id").select2();
        
            ttlamnt();
        
            // Edit Mode
            if ($('#rcrdid').val() !== '') {
        
                getParty(function () {
        
                    projLoad(function () {
        
                        getsubPrj();
        
                    });
        
                });
        
            }
        
        });


        // PURPOSE CHANGE
        $(document).on('change', '#perpose', function () {
        
            $('#party').html('<option value="">Select Party</option>');
            $('#pr_id').html('<option value="">Select Project</option>');
            $('#spr_id').html('<option value="">Select Sub Project</option>');
        
            $('.input_fields_wrap').remove();
            $('#amntt').val('0.00');
        
            getParty();
        
        });


        // PARTY CHANGE
        $(document).on('change', '#party', function () {
        
            $('#pr_id').html('<option value="">Select Project</option>');
            $('#spr_id').html('<option value="">Select Sub Project</option>');
        
            $('.input_fields_wrap').remove();
            $('#amntt').val('0.00');
        
            projLoad();
            getPartyDtls();
        
        });


        // PROJECT CHANGE
        $(document).on('change', '#pr_id', function () {
        
            $('#spr_id').html('<option value="">Select Sub Project</option>');
        
            $('.input_fields_wrap').remove();
            $('#amntt').val('0.00');
        
            getsubPrj();
            getProjectDtls();
        
        });
        
        
        // SUB PROJECT CHANGE
        $(document).on('change', '#spr_id', function () {
        
            $('.input_fields_wrap').remove();
            $('#amntt').val('0.00');
        
            getPo();
        
        });


        // ORG CHANGE
        $(document).on('change', '#org', function () {
        
            $('#party').html('<option value="">Select Party</option>');
            $('#pr_id').html('<option value="">Select Project</option>');
            $('#spr_id').html('<option value="">Select Sub Project</option>');
        
            $('.input_fields_wrap').remove();
            $('#amntt').val('0.00');
        
            getParty();
        
        });



        function getParty(callback = null)
        {
            let perpose = $('#perpose').val();
            let edit_id = $('#rcrdid').val();
        
            $('#loadparty').load(
                'get_party.php?perpose=' +
                encodeURIComponent(perpose) +
                '&rcrdid=' +
                encodeURIComponent(edit_id),
        
                function ()
                {
        
                    if ($('#party').hasClass("select2-hidden-accessible")) {
                        $('#party').select2('destroy');
                    }
        
                    $('#party').select2();
        
                    if (typeof callback === "function") {
                        callback();
                    }
        
                }
            );
        }



        function projLoad(callback = null)
        {
            let org = $('#org').val();
            let purpose = $('#perpose').val();
            let edit_id = $('#rcrdid').val();
        
            $.ajax({
        
                url: "get_project_lc.php",
        
                type: "POST",
        
                dataType: "json",
        
                data: {
                    org: org,
                    purpose: purpose,
                    rcrdid: edit_id
                },
        
                success: function (response)
                {
        
                    let html = '<option value="">--SELECT PROJECT--</option>';
        
                    $.each(response, function (k, v) {
        
                        html +=
                            '<option value="' +
                            v.opt_val +
                            '" ' +
                            v.select_option +
                            '>' +
                            v.opt_name +
                            '</option>';
        
                    });
        
                    $('#pr_id').html(html);
        
                    if ($('#pr_id').hasClass("select2-hidden-accessible")) {
                        $('#pr_id').select2('destroy');
                    }
        
                    $('#pr_id').select2();
        
                    if (typeof callback === "function") {
                        callback();
                    }
        
                }
        
            });
        
        }



        function getsubPrj(callback = null)
        {
            let org = $('#org').val();
            let prj_id = $('#pr_id').val();
            let purpose = $('#perpose').val();
            let edit_id = $('#rcrdid').val();
        
            $.ajax({
        
                url: "get_subproject_lc.php",
        
                type: "POST",
        
                dataType: "json",
        
                data: {
                    org: org,
                    prj_id: prj_id,
                    purpose: purpose,
                    rcrdid: edit_id
                },
        
                success: function (response)
                {
        
                    let html = '<option value="">--SELECT SUB PROJECT--</option>';
        
                    $.each(response, function (k, v) {
        
                        html +=
                            '<option value="' +
                            v.opt_val +
                            '" ' +
                            v.select_option +
                            '>' +
                            v.opt_name +
                            '</option>';
        
                    });
        
                    $('#spr_id').html(html);
        
                    if ($('#spr_id').hasClass("select2-hidden-accessible")) {
                        $('#spr_id').select2('destroy');
                    }
        
                    $('#spr_id').select2();
        
                    if (typeof callback === "function") {
                        callback();
                    }
        
                }
        
            });
        
        }

		let x = 0;
		if ($("#podtl .input_fields_wrap").length > 0) {
			x = $("#podtl .input_fields_wrap").last().attr('data-id');
		}

		function getPo() {
			x++;
			var org = document.getElementById('org').value;

			var party = document.getElementById('party').value;
			if (party == '') {
				var party = document.getElementById('party_id').value;
			}

			var pr_id = document.getElementById('pr_id').value;
			if (pr_id == '') {
				var pr_id = document.getElementById('project_id').value;
			}

			var perpose = document.getElementById('perpose').value;
			if (perpose == '') {
				var perpose = document.getElementById('perpose').value;
			}

			var editid = document.getElementById('rcrdid').value;

			let PO_html = '';

			var val_option = [];
			$('select[name="pono[]"] option:selected').each(function() {
				val_option.push($(this).val());
			});


			if (org != '' && party != '' && pr_id != '') {

				$.ajax({
					url: "get_podtls.php",
					data: {
						org: org,
						party: party,
						pr_id: pr_id,
						edit_id: editid,
						perpose: perpose
					},
					dataType: "json",
					type: "POST",
					beforeSend: function() {
					},
					success: function(po_data) {
						PO_html += '<div class="input_fields_wrap row" id="input_fields_wrap' + x + '" data-id="' + x + '">';

						PO_html += '<div class="col-lg-12 ">';

						PO_html += '<div class="col-lg-3"><div class="form-group">';

						PO_html += '<select name="pono[]" id="pono' + x + '" class="form-control" required onchange="get_PO_amount(' + x + ', this.value);">';

						PO_html += '<option value="">---Select PO/JOB ORDER No---</option> ';

						$.each(po_data.arr_lcreq_PO, function(e, v) {

							if (this.nody == "1") {
								if ($.inArray(this.poid, val_option) === -1) {
									PO_html += '<option value="' + this.poid + '" >' + this.po_no + '</option>';
								} else {
									$(this.poid).remove();
								}
							}

							if (this.nody == "0") {
								PO_html += '<option value="">NO DATA FOUND</option>';
							}

						});

						PO_html += '</select>';

						PO_html += '</div></div>';

						PO_html += '<div class="col-lg-2"><div class="form-group">';

						PO_html += '<div class="amnts1"> <input type="text" readonly name="amnt[]" id="amnt' + x + '" class="form-control calalwd"> </div>';

						PO_html += '</div></div>';

						PO_html += '<div class="col-lg-2"><div class="form-group">';

						PO_html += '<a href="javascript:void(0);" class="btn btn-danger btn-xs" id="remove_field' + x + '" onclick="remove_PO_field(' + x + ');" style="margin-top:3px;" >X</a>';

						PO_html += '</div></div>';

						PO_html += '</div>';

						PO_html += '</div>';

						$('#podtl').append(PO_html);
					}
				});

			}

		}
		

		function remove_PO_field(x) {
			$('#input_fields_wrap' + x).remove();
			ttlamnt();
		}

		function get_PO_amount(x, po_val) {
			var perpose = document.getElementById('perpose').value;
			if (po_val != '') {
				$.ajax({
					url: "get_amount.php",
					data: {
						id: po_val,
						perpose: perpose
					},
					type: 'POST',
					success: function(hulk) {
						var sd = $.trim(hulk);
						$("#amnt" + x).val(sd);
						ttlamnt();
					}
				});

			}
		}

		function ttlamnt() {
			var getdata = 0;
			$(".calalwd").each(function() {
				getdata += +$(this).val();
			});
			var getdata = getdata.toFixed(2);
			$("#amntt").val(getdata);
		}
	</script>
	
	<script type="text/javascript">
	    $(document).ready(function() {

    	    // ------------------------------------------------------------------
    	    // FIX: previously all the functions below (detialmodels, extractDetails,
    	    // showSupplierledger/showvendorledger, etc.) were defined INSIDE an
    	    // if ($.trim(purpse).toLowerCase() === "supplier") {...} else {...}
    	    // block, gated on the value of #perpose captured ONCE at page load.
    	    //
    	    // On the "Add" page #perpose starts empty ("---Select---"), so the
    	    // "else" (vendor) branch ran and `detialmodels` / `showSupplierledger`
    	    // were NEVER defined. Later, picking "Supplier" + a party and clicking
    	    // a details field called smartCreditLimit()/smartInprocess(), which
    	    // correctly re-checked the *current* purpose and tried to call
    	    // detialmodels(...) — but that function didn't exist, so the modal
    	    // silently failed (JS console: "detialmodels is not defined").
    	    //
    	    // Fix: define every helper unconditionally, once, at ready-time.
    	    // The smart* dispatchers already re-check $('#perpose').val() at
    	    // click-time, so they now always find the function they need.
    	    // ------------------------------------------------------------------

    	    // Shared AJAX request tokens for the #myModal2 / #myModal69 detail
    	    // containers, so a slow earlier request can't overwrite a later one.
    	    window.modalXhr = null;
    	    window.modalXhr3 = null;

    	    getPartyDtls = function(){
            var purpse = $("#perpose").val();
            var suplr_id = $("#party").val();
            if ($.trim(purpse).toLowerCase() === "supplier") {
                
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_splrcrlmt_prj.php',
                    data: {
                        sup_id: suplr_id
                    },
                    dataType: 'json',
                    type: 'POST',
                    success: function(response) {
    
                        var rawCrLimit = response.suplramntcrltm;
                        var supplierCrLimit = parseFloat(rawCrLimit) || 0;
    
                        $("#Suplrcrlim").val(rawCrLimit);
                        $("#crlim").val(rawCrLimit + ' Cr');
                        $("#suplr_ovralid").val(response.suplr_ovralid);
    
                        $.ajax({
                            url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php',
                            data: {
                                action: "suplrAmountdtls",
                                suplr_id: suplr_id
                            },
                            dataType: 'json',
                            type: 'POST',
                            success: function(response) {
    
                                var ReqPendingAmountAdj = parseFloat(response.ReqPendingAmountAdj) || 0;
                                var ReqPendingAmountJrnlExp = parseFloat(response.ReqPendingAmountJrnlExp) || 0;
                                var DirectDebitPendingPay = parseFloat(response.DirectDebitPendingPay) || 0;
    
                                $('#dcbal').val(response.debitCrdit);
                                $('#suplr_dcbal').val(response.suplr_dr_crVal2);
                                $('#inprocessAmntS').val(response.TotInprocss4Supplier);
                                $('#inpamS').val(response.TotInprocss4Supplier);
                                $('#pendingtoAsign').val(response.TotPendingPayAssign);
                                $('#bankimport').val(response.TotPending4BankImport);
                                $('#pendingtoApprove').val(response.TotPendingPayReq);
                                $('#chqReqapvednotcncl').val(response.chqReqapvednotcncl);
                                $("#adjPen").val(ReqPendingAmountAdj);
                                $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                $("#DirDbPen").val(DirectDebitPendingPay);
    
                                var drCrBalance = parseFloat(response.debitCrdit) || 0;
                                var inprocAmount = parseFloat(response.TotInprocss4Supplier) || 0;
                                var partyBalance = (supplierCrLimit + drCrBalance) - inprocAmount;
    
                                var balFormatted;
                                if (partyBalance === 0) {
                                    balFormatted = '0.00';
                                } else if (partyBalance < 0) {
                                    balFormatted = Math.abs(partyBalance).toFixed(2) + ' Dr';
                                } else {
                                    balFormatted = partyBalance.toFixed(2) + ' Cr';
                                }
                                $("#balnceAmntSuplr").val(balFormatted);
                            },
                            error: function(xhr, status, error) {
                                console.error('Supplier AJAX 2 Error:', error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Supplier AJAX 1 Error:', error);
                    }
                });
                
            } else {
                
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                    data: {
                        action: 'getProject&value',
                        vendornm: suplr_id
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = JSON.parse(response);
    
                        var rawCrLimit = resp.crdtlmt;
                        var vendorCrLimit = parseFloat(rawCrLimit) || 0;
    
                        $("#Suplrcrlim").val(rawCrLimit);
                        $("#crlim").val(rawCrLimit + ' Cr');
                        $("#suplr_ovralid").val(resp.crdtlmtid);
    
                        $.ajax({
                            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                            data: {
                                action: 'totalamtreqVendorBasis',
                                vnd_id: suplr_id,
                            },
                            beforeSend: function() {
                                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div></div>');
                            },
                            type: 'POST',
                            success: function(response) {
                                $("#Loader").html('');
                                var p = JSON.parse(response);
    
                                var DirectDebitPendingPay = p.DirectDebitPendingPay;
                                var ReqPendingAmountAdj = p.ReqPendingAmountAdj;
                                var ReqPendingAmountJrnlExp = p.ReqPendingAmountJrnlExp;
                                var TotPendingPayReq = p.TotPendingPayReq;
                                var TotPendingPayAssign = p.TotPendingPayAssign;
                                var TotPending4BankImport = p.TotPending4BankImport;
                                var debitCrdit = p.debitCrdit;
                                var TotInprocss4Vendor = p.TotInprocss4Vendor;
    
                                var dcNum = parseFloat(debitCrdit) || 0;
                                var debitCreditFrmted;
                                if (dcNum === 0) {
                                    debitCreditFrmted = '0.00';
                                } else if (dcNum > 0) {
                                    debitCreditFrmted = dcNum.toFixed(2) + ' Cr';
                                } else {
                                    debitCreditFrmted = Math.abs(dcNum).toFixed(2) + ' Dr';
                                }
    
                                var inpNum = parseFloat(TotInprocss4Vendor) || 0;
                                var inprocFrmted = inpNum === 0 ? '0.00' : inpNum.toFixed(2) + ' Dr';
    
                                $("#suplr_dcbal").val(debitCreditFrmted);
                                $("#dcbal").val(dcNum.toFixed(2));
                                $("#inprocessAmntS").val(inprocFrmted);
                                $("#pendingtoApprove").val(TotPendingPayReq);
                                $("#pendingtoAsign").val(TotPendingPayAssign);
                                $("#bankimport").val(TotPending4BankImport);
                                $("#adjPen").val(ReqPendingAmountAdj);
                                $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                $("#DirDbPen").val(DirectDebitPendingPay);
    
                                var drCrBalance = parseFloat(p.debitCrdit) || 0;
                                var inprocAmount = parseFloat(p.TotInprocss4Vendor) || 0;
                                var vend_balance = (vendorCrLimit + drCrBalance) - inprocAmount;
    
                                var balFrmted;
                                if (vend_balance === 0) {
                                    balFrmted = '0.00';
                                } else if (vend_balance < 0) {
                                    balFrmted = Math.abs(vend_balance).toFixed(2) + ' Dr';
                                } else {
                                    balFrmted = vend_balance.toFixed(2) + ' Cr';
                                }
                                $("#balnceAmntSuplr").val(balFrmted);
                            },
                            error: function(xhr, status, error) {
                                console.error('Vendor AJAX 2 Error:', error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Vendor AJAX 1 Error:', error);
                    }
                });
    
            }
    	    };

            // ---------------- Supplier-only helpers: always defined ----------------

            detialmodels = function(usrtype, clickedInputField) {
                if (window.modalXhr) { window.modalXhr.abort(); }
                $("#invdtlmodbdy").html("");
                $("#invdtlmodhead").html("Supplier Invoice Details");
                var action = "";
                var variable1 = '';
                var variable2 = '';
                var variable3 = '';
                var suplirid = '';
                var totl_inpamntS = '';
                var pendingtoAsign = '';
                var pendingtoApprove = '';
                var penToBankingImport = '';
                var chqReqapvednotcncl = '';
                var adjPen = '';
                var jrnlExpPen = '';
                var DirDbPen = '';
                var splrnm = $('#party').val();
                if (clickedInputField == 'detailsView') {
                    action = "detailsView";
                    suplirid = splrnm;
                    totl_inpamntS = $('#inpamS').val();
                    pendingtoAsign = $('#pendingtoAsign').val();
                    pendingtoApprove = $('#pendingtoApprove').val();
                    penToBankingImport = $('#bankimport').val();
                    chqReqapvednotcncl = $('#chqReqapvednotcncl').val();
                    adjPen = $("#adjPen").val();
                    jrnlExpPen = $("#jrnlExpPen").val();
                    DirDbPen = $("#DirDbPen").val();
                    $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
                } else if (clickedInputField == 'suplrCreditLimit_dtls') {
                    action = "suplrCreditLimit_dtls";
                    suplirid = $('#suplr_ovralid').val();
                    $("#invdtlmodhead").html('Supplier Credit Limit Details');
                }
                window.modalXhr = $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                    type: "POST",
                    data: {
                        action: action,
                        suplirid: suplirid,
                        totl_inpamntS: totl_inpamntS,
                        usrtype: usrtype,
                        pendingtoAsign: pendingtoAsign,
                        pendingtoApprove: pendingtoApprove,
                        penToBankingImport: penToBankingImport,
                        chqReqapvednotcncl: chqReqapvednotcncl,
                        variable1: adjPen,
                        variable2: jrnlExpPen,
                        variable3: DirDbPen,
                    },
                    success: function(res) {
                        $("#invdtlmodbdy").html(res);
                    }
                });
            };

            showSupplierledger = function() {
                var splrnm_id = $('#party').val();
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                    type: "POST",
                    data: {
                        action: "showsupplierledgerstmt",
                        cust_id: splrnm_id,
                    },
                    success: function(res) {
                        $(".modal-title").html("Supplier Ledger Statement");
                        $(".modal-body").html(res);
                    }
                });
            };

            extractDetailsFor_InprocesAmntdtls = function(usrtype, action, suplir_id) {
                var amnt = '';
                $("#invdtlmodhead_dtls").html('Supplier Payment Inprocess Amount Details');
                if (action == "inprcesAmntAlldetails" && usrtype == "inprocessAmntPending") {
                    amnt = $('#pendingtoApprove').val();
                }
                if (action == "inprcesAmntAllBnkImptdetails" && usrtype == "inprocessAmntBnkImpt") {
                    amnt = $('#bankimport').val();
                }
                if (action == "inprcesAmntAllFinlAsigndetails" && usrtype == "inprocessAmntFinlAsign") {
                    amnt = $('#pendingtoAsign').val();
                }
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                    type: "POST",
                    data: {
                        action: action,
                        suplir_id: suplir_id,
                        usrtype: usrtype,
                        amnt: amnt
                    },
                    success: function(res) {
                        $("#invdtlmodbdy_dtls").html(res);
                    }
                });
            };

            // ---------------- Vendor / shared helpers: always defined ----------------
            // (This extractDetails is a superset — it already covers the shared
            // project-level actions used by both Supplier and Vendor: SubPrjCrlView,
            // sprjDtlsview, sprjDRCRDtlsview, getSubdetails — plus vendor-only
            // actions Vcrlimit / invcval / jobCrlimit / jobodervalue.)

            extractDetails = function(usrtype, clickedInputField) {
                if (clickedInputField != 'getSubdetails') {
                    if (window.modalXhr) { window.modalXhr.abort(); }
                } else {
                    if (window.modalXhr3) { window.modalXhr3.abort(); }
                }
                var VendorcrlimitID = $("#suplr_ovralid").val();
                var jocrlimid = $("#jocrlimid").val();
                var vnd_id = $('#party').val();
                var j_o_no = $('#jobodrnum').val();
                var p_no = $('#pr_id').val();
                var action = "";
                var variable1 = '';
                var variable2 = '';
                var variable3 = '';
                var variable4 = '';
                var variable5 = '';
                var variable6 = '';
                var variable7 = '';
                if (clickedInputField != 'getSubdetails') {
                    $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
                    $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                } else {
                    $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
                    $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                }
                if (clickedInputField === 'Vcrlimit') {
                    action = "crlDtlsSri";
                    variable1 = VendorcrlimitID;
                } else if (clickedInputField === 'invcval') {
                    action = "vendinvoices";
                    variable1 = vnd_id;
                    variable2 = j_o_no;
                    variable3 = p_no;
                } else if (clickedInputField == 'jobCrlimit') {
                    action = "crlDtlsSri";
                    variable1 = jocrlimid;
                } else if (clickedInputField == 'jobodervalue') {
                    action = "jobodervalue";
                    variable1 = vnd_id;
                    variable2 = j_o_no;
                } else if (clickedInputField == 'SubPrjCrlView') {
                    action = "SubPrjCrlView";
                    variable1 = $('#SprjCrLId').val();
                    variable2 = p_no;
                    variable3 = $('#spr_id').val();
                } else if (clickedInputField == 'sprjDtlsview') {
                    action = "sprjDtlsview";
                    variable1 = p_no;
                    variable3 = $("#totInprcesAmntSubprjwise").val();
                    variable4 = $("#totPenPayreqSubprjWise").val();
                    variable5 = $("#totPenPayAsignSubprjWise").val();
                    variable6 = $("#totPenBankImpSubprjWise").val();
                    variable2 = $('#H_PendingChequeEntry').val();
                    variable7 = $('#I_ApprovedChequeEntryNotIssued').val();
                } else if (clickedInputField == 'sprjDRCRDtlsview') {
                    action = "sprjDRCRDtlsview";
                    variable1 = p_no;
                    variable2 = $('#spr_id').val();
                    variable3 = $('#sprjOveralCollection').val();
                    variable4 = $('#sprjDRCRbalance').val();
                    variable5 = $('#sprjOveralPaidAmount').val();
                } else if (clickedInputField == 'getSubdetails') {
                    action = "getSubdetails";
                    variable1 = p_no;
                    variable2 = $('#spr_id').val();
                    variable3 = usrtype;
                }
                var xhr = $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    type: "POST",
                    data: {
                        action: action,
                        variable1: variable1,
                        variable2: variable2,
                        variable3: variable3,
                        variable4: variable4,
                        variable5: variable5,
                        variable6: variable6,
                        variable7: variable7,
                    },
                    success: function(res) {
                        if (clickedInputField == 'getSubdetails') {
                            $("#invdtlmodhead3").html("Details view ");
                            $("#invdtlmodbdy3").empty().html(res);
                        } else {
                            $("#invdtlmodbdy").empty().html(res);
                            if (clickedInputField == "Vcrlimit") {
                                $("#invdtlmodhead").html('Vendor Credit Limit Details');
                            } else if (clickedInputField == "jobCrlimit") {
                                $("#invdtlmodhead").html('Job Order Credit Limit Details');
                            } else if (clickedInputField == "SubPrjCrlView") {
                                $("#invdtlmodhead").html('Project Credit Limit Details');
                            } else if (clickedInputField == "sprjDtlsview") {
                                $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                            } else if (clickedInputField == 'jobodervalue') {
                                $("#invdtlmodhead").html('Job Oder Details View ');
                            } else if (clickedInputField == 'sprjDRCRDtlsview') {
                                $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                            } else if (clickedInputField == 'invcval') {
                                $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                            }
                        }
                    }
                });
                if (clickedInputField != 'getSubdetails') {
                    window.modalXhr = xhr;
                } else {
                    window.modalXhr3 = xhr;
                }
            };

            extractDetails2 = function(button) {
                if (window.modalXhr3) { window.modalXhr3.abort(); }
                var invid = $(button).siblings('.inv_id').val();
                $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                window.modalXhr3 = $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    type: "POST",
                    data: {
                        action: 'vendInvDtls',
                        invid: invid,
                    },
                    success: function(res) {
                        $("#invdtlmodbdy3").empty().html(res);
                    }
                });
            };

            ImpsDetailsModal = function(usrtype, clickedInputField) {
                if (window.modalXhr) { window.modalXhr.abort(); }
                $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                var j_o_no = $('#jobodrnum').val();
                var vnd_id = $('#party').val();
                var resButNotApprv = '';
                var penToAssign = '';
                var totInprocessAmount = '';
                var penToBankingImport = '';
                var adjEntry = $("#adjPen").val();
                var JournalExp = $("#jrnlExpPen").val();
                var variable1 = '';
                var variable2 = '';
                var variable3 = '';
                if (clickedInputField == 'vendorWiseDetails') {
                    action = "vendorWiseDetails";
                    resButNotApprv = $("#pendingtoApprove").val();
                    penToAssign = $("#pendingtoAsign").val();
                    totInprocessAmount = $("#inprocessAmntS").val();
                    penToBankingImport = $("#bankimport").val();
                    variable1 = adjEntry;
                    variable2 = JournalExp;
                    variable3 = $("#DirDbPen").val();
                    $("#invdtlmodhead").html('Total Inprocess Amount Details');
                } else if (clickedInputField == 'JoWiseDetailsView') {
                    action = "JoWiseDetailsView";
                    resButNotApprv = $("#JoWisPayrqPen").val();
                    penToAssign = $("#JoWisPayAssignPen").val();
                    penToBankingImport = $("#bnkingImpPending").val();
                    totInprocessAmount = $("#prosAmnt").val();
                    variable2 = $("#directDbitJo").val();
                    $("#invdtlmodhead").html('Job Order Wise:Total In-process Amount');
                } else if (clickedInputField == 'bmsWiseDetails') {
                    action = "bmsWiseDetails";
                    resButNotApprv = $("#totalPendingAmount").val();
                    penToBankingImport = $("#bankingImportPending").val();
                    penToAssign = $("#AssignPendingAmount").val();
                    totInprocessAmount = $("#inprocess_amount").val();
                    variable1 = $("#work_desc").val();
                    variable2 = $("#subprjid").val();
                    $("#invdtlmodhead").html('BMS Wise: Total Inprocess Amount Details');
                }
                window.modalXhr = $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    type: "POST",
                    data: {
                        action: action,
                        vnd_id: vnd_id,
                        j_o_no: j_o_no,
                        resButNotApprv: resButNotApprv,
                        penToAssign: penToAssign,
                        penToBankingImport: penToBankingImport,
                        totInprocessAmount: totInprocessAmount,
                        variable1: variable1,
                        variable2: variable2,
                        variable3: variable3,
                    },
                    success: function(res) {
                        $("#invdtlmodbdy").html(res);
                    }
                });
            };

            DetailsViewofThis = function(Types, category) {
                if (window.modalXhr3) { window.modalXhr3.abort(); }
                $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                var vnd_id = $('#party').val();
                var JoId = $('#jobodrnum').val();
                var p_no = $('#pr_id').val();
                var sp_no = $('#spr_id').val();
                var bmsid = '';
                if ($('#bmsid').length) {
                    bmsid = $('#bmsid').val();
                }
                var purpose = $('#perpose').val();
                $("#invdtlmodhead3").html(Types);
                if ($.trim(purpose).toLowerCase() === "vendor") {
                    window.modalXhr3 = $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                        type: "POST",
                        data: {
                            action: 'DetailsViewofThis',
                            subAction: category,
                            p_no: p_no,
                            sp_no: sp_no,
                            vnd_id: vnd_id,
                            JoId: JoId,
                            bmsid: bmsid,
                        },
                        success: function(res) {
                            $("#invdtlmodbdy3").html(res);
                        }
                    });
                }else{
                    if (category == 'PR0243-SP' || category == 'CR0999-SP' || category == 'CR01-SP' || category == 'PBNK-SP' || category == 'PA01-SP') {
                        var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php";
                    } else {
                        var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php";
                    }
                    window.modalXhr3 = $.ajax({
                    url: URL,
                    type: "POST",
                    data: {
                        action: 'DetailsViewofThis',
                        subAction: category,
                        suplir_id: vnd_id,
                        p_no: p_no,
                    },
                    success: function(res) {
                        $("#invdtlmodbdy3").html(res);
                    }
                });
                }
                
            };

            showvendorledger = function() {
                var vnd_id = $('#party').val();
                $("#invdtlmodhead").html("Please Wait for a While...");
                $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    type: "POST",
                    data: {
                        action: "showvendorledgerstmt",
                        cust_id: vnd_id,
                    },
                    success: function(res) {
                        $(".modal-title").html("Vendor Ledger Statement");
                        $(".modal-body").html(res);
                    }
                });
            };

            getProjectDtls = function(){
            var prj_id = $("#pr_id").val();
            if(prj_id != ''){

    
                $.ajax({
                        url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                        data: {
                            action: "getProjectReportValueNew",
                            p_id: prj_id
                        },
        
                        type: 'POST',
                        success: function(response) {
                            $("#Loader").html('');
        
                            var parsedResponse = JSON.parse(response);
        
                            $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                            $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                            $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                            $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);
        
                            $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                            $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                            $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                            $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                            $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry);
                            $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued);
        
                            $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                            $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);
        
                            $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                            $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);
        
                            $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);
        
                            sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX 3 Error:', error);
                        }
                    });
                }
            };
            
            smartCreditLimit = function(usrtype, clickedInputField) {
                var purpose = $.trim($('#perpose').val()).toLowerCase();
                if (purpose === 'supplier') {
                    detialmodels(usrtype, clickedInputField);
                } else {
                    extractDetails(usrtype, 'Vcrlimit');
                }
            };
        
            smartLedger = function() {
                var purpose = $.trim($('#perpose').val()).toLowerCase();
                if (purpose === 'supplier') {
                    showSupplierledger();
                } else {
                    showvendorledger();
                }
            };
        
            smartInprocess = function(usrtype, clickedInputField) {
                var purpose = $.trim($('#perpose').val()).toLowerCase();
                if (purpose === 'supplier') {
                    detialmodels(usrtype, clickedInputField);
                } else {
                    ImpsDetailsModal('', 'vendorWiseDetails');
                }
            };
            
            
	    });
	</script>
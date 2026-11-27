<?php
require_once('../auth.php');
require_once('../config.php');

$idd = $_GET['id'];
$previous = $_GET['prv'];

$transit_ref_no = "";

$result = mysqli_query($con, "SELECT * FROM fin_inv_proc_supplier WHERE id='$idd'") or die(mysqli_error($con));
while ($fet = mysqli_fetch_object($result)) {


	$idm = $fet->id;
	$supinvstatus = $fet->status;
	if ($supinvstatus == '3') {
		header("location: vw_supplier.php?id=$idm&stat=3");
		exit();
	}
	$challan_no = $fet->challan_no;
	$suplr_id = $fet->suplr_id;

	$supres = mysqli_query($con, "SELECT supplier_name FROM prj_supplier WHERE id='$suplr_id'");
	$suprec = mysqli_fetch_object($supres);
	$supplier_name = ucwords(strtolower($suprec->supplier_name));
	$po_no = $fet->po_no;
	$challan_dt = $fet->challan_dt;
	$transit_ref_no = $fet->transit_ref_no;
	$org_id = $fet->org_id;
	$dispatch_dt = $fet->dispatch_dt;
	$is_tcs = $fet->is_tcs;
	$subtypes = $fet->subtypes;
	$tcstot = $fet->tcstot;
	$tcsprcnt = $fet->tcsprcnt;
	$voucher_doc = $fet->voucher_doc;
	$descp_for_commercial = $fet->descp_for_commercial;

	$challan_dt = date('d-m-Y', strtotime($challan_dt));
	$dispatch_dt = date('d-m-Y', strtotime($dispatch_dt));
}

//=============multiple po===========
$po_array = array();
$results1 = mysqli_query($con, "SELECT DISTINCT(po_no) FROM prj_dispatch_initial_po_material WHERE ref_inv_no='$challan_no' AND status='1' AND dispatched_qty>0") or die(mysqli_error($con));
while ($fet1 = mysqli_fetch_object($results1)) {
	$po_array[] = $fet1->po_no;
}
$po_string = implode(",", $po_array);
/*$myPublicIp = $_SERVER['REMOTE_ADDR'];
if($myPublicIp=="115.246.161.170"){
    echo"<br>po_string=".$po_string;
}*/
//=============multiple po===========


$material_name = "";
$hsn_code = "";
$trnst_uom = "";
$trnst_ordr_qty = "";
$trnst_dip_qty = "";


if (isset($_POST['save'])) // Add query
{

	$ids = $_POST['ids'];
	//$challan_no = $_POST['invno'];
	//$suplr_id = $_POST['suplr_id'];
	//$po_no = $_POST['ponm'];
	//$challan_dt = $_POST['invdt'];
	//$transit_ref_no = $_POST['trnsrefno'];
	//$dispatch_dt = $_POST['dispdt'];
	$descp_for_commercial = $_POST['descpu1'];
	$empid = $_SESSION['ERP_SESS_ID'];


	$challan_dt = date('Y-m-d', strtotime($challan_dt));
	$dispatch_dt = date('Y-m-d', strtotime($dispatch_dt));
	$created_on = date('Y-m-d H:i:s');
	$created_on1 = date('Y-m-d');




	$insqry = mysqli_query($con, "update fin_inv_proc_supplier set descp_for_finance='$descp_for_commercial' , descp_finance_dt='$created_on1' , modify_by_finance='$empid' , status='3' where id='$ids'") or die(mysqli_error($con));




	if ($insqry) {

		/* $upd = mysqli_query($con,"update prj_mrn set status='2' where inv_no='$challan_no'") or die(mysqli_error($con)); */
		// $msg = "<p style='color:#1578a5;'><strong>Assign Successfully By Finance </strong></p>";
		//header('Location: mngsplrinvproc.php');

?>
		<script>
			var previousPageURLs = sessionStorage.getItem('previousPageURLsSupinv');
		if (previousPageURLs) {
			window.location.href = previousPageURLs;
		} else {
			<?php
			$redirectUrl = '';
			if ($previous == 'lst1') {
				$redirectUrl = 'supplier_entrylist.php';
			} else if ($previous == 'lst01') {
				$redirectUrl = 'supplierAll/supplier_entrylist.php';
			} else if ($previous == 'lst2') {
				$redirectUrl = 'mngsplrinvproc.php?tab_type=pending';
			} else if ($previous == 'lst02') {
				$redirectUrl = 'supplierAll/mngsplrinvproc.php';
			} else if ($previous == 'lst3') { // not implemented in pending approval
				$redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
			} else {
				$redirectUrl = SITE_URL . "/basic/index.php";
			}
			echo "window.location.href = '" . addslashes($redirectUrl) . "';";
			?>
		}
		</script>
<?php
	}
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Invoice Details : Suryam Group</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

	<!-- jQuery -->
	<script src="../js/jquery.min.js"></script>
	<!-- Bootstrap Core JavaScript -->
	<!-- <script src="../js/bootstrap.min.js"></script> -->

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	<!-- DATETIMEPICKER CDNs -->
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
	<!-- DATETIMEPICKER CDNs -->

	<link rel="shortcut icon" href="../images/favicon.png" />
	<!--Clock-->
	<script src="../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->
	<style type="text/css">
		table#aptbl>tbody>tr>td {
			padding: 2px;
		}

		.form-control {
			padding: 5px 2px;
		}
	</style>


	<script>
		$(document).ready(function() {
			$("#save").click(function() {
				var challan_no = $("#challan_no").val();
				var descpu = $("#descpu").val();
				var rate = $("#rate").val();

				//var numbers = /^[0-9]+\.?[0-9]*$/;

				if (challan_no == '') {
					$('#challan_no').css("border", "2px solid #ec1313");
					alert("Please enter challan no. ..........");
					$('#challan_no').focus();
					return false;
				} else if (descpu == '') {
					$('#descpu').css("border", "2px solid #ec1313");
					alert("Please fill description 1................");
					$('#descpu').focus();
					return false;
				} else if (rate == '') {
					$('#rate').css("border", "2px solid #ec1313");
					alert("Please fill rate ...........");
					$('#rate').focus();
					return false;
				} else if (!rate.match(numbers)) {
					$('#rate').css("border", "2px solid #ec1313");
					alert("Provide Amount In Numbers or Decimals");
					$('#rate').focus();
					return false;
				} else {
					return true;
				}

			});
		});
	</script>

	<script>
		function getTot(id) {


			var rate = document.getElementById('rate' + id).value;
			var trnst_ordr_qty = document.getElementById('trnst_ordr_qty' + id).value;
			//var countsg = document.getElementById('countsg').value;


			var totss = parseInt(rate) * parseInt(trnst_ordr_qty);

			document.getElementById('tot' + id).value = totss;

			//var tt  = 0;
			// var tt = parseFloat(tt)+parseFloat(totss);		
			//document.getElementById('totm').value += tt;





		}
	</script>

</head>

<body>

	<div id="wrapper">
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
			<?php require_once('../header.php'); // include Header Portion 
			?>
			<?php require_once('../menu.php'); // include Menu Portion 
			?>
		</nav>
		<div id="page-wrapper">
			<div class="row">
				<div class="col-lg-12">
					<h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Update Details</h3>
				</div>
				<!-- /.col-lg-12 -->
				<div class="col-lg-2">
					<button type="button" id="maxim" class="btn btn-default" onclick="fullscreen();" title="click here to fullscreen">
						<i class="fa fa-arrow-left"></i>
					</button>
					<button type="button" id="minim" class="btn btn-default" onclick="miniscreen();" title="click here to smallscreen" style="display: none;">
						<i class="fa fa-arrow-right" aria-hidden="true"></i>
					</button>
				</div>
				<div class="col-lg-10">
					<span style="float:right;">
						<!--<button onClick='javascript:location.href="mngsplrinvproc.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>-->
						<button id="backButton" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
					</span>
				</div>
			</div>
			<form name="form" method="post" class="forms-sample">
				<input type="hidden" name="ids" id="ids" value="<?php echo $idm; ?>">
				<!-- /.row -->
				<div class="row" style="margin: auto;">
					<div class="col-lg-12">
						<!-- Body Starts Here -->
						<?php if (isset($msg)) {
							echo "<i style=color:#33D15B;>" . $msg . "</i>";
						} ?>


						<legend>
							<h5><b style="color: #0e6b6b;">Supplier:</b></h5>
						</legend>
						<div class="row" style="margin-top: 20px;">
							<div class="col-lg-3">
								<div class="form-group">
									<label for="invno">Challan No.</label>
									<input type="text" class="form-control" name="invno" id="invno" placeholder="Challan No......." autocomplete="off" value="<?php echo $challan_no; ?>" readonly>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="suplnm">Supplier Name</label>
									<input type="hidden" name="suplr_id" id="suplr_id" value="<?php echo $suplr_id; ?>">
									<input type="text" class="form-control" name="suplnm" id="suplnm" readonly autocomplete="off" value="<?php echo $supplier_name; ?>">
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="ponm">P.O No.</label>
									<input type="text" class="form-control" name="ponm" id="ponm" readonly placeholder="P.O No. ......." autocomplete="off" value="<?php echo $po_no; ?>">
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="invdt">Challan Date</label>
									<input type="text" class="form-control" name="invdt" id="invdt" readonly placeholder="DD/MM/YYYY" autocomplete="off" value="<?php echo $challan_dt; ?>">
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="trnsrefno">Transit Reference No.</label>
									<input type="text" class="form-control" name="trnsrefno" id="trnsrefno" readonly placeholder="Transit reference no." autocomplete="off" value="<?php echo $transit_ref_no; ?>">
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="dispdt">MRN Date</label>
									<input type="text" class="form-control" name="dispdt" id="dispdt" readonly placeholder="DD/MM/YYYY" autocomplete="off" value="<?php echo $dispatch_dt; ?>">
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="dispdt">Organization</label>
									<select name="org" id="org" class="form-control" style="pointer-events:none;width:250px;margin-bottom:14px;" readonly>
										<option value="">-- Select Organization --</option>
										<?php
										$sqr = mysqli_query($con, "select * from prj_organisation where status='1'") or die(mysqli_error($con));
										while ($rrr = mysqli_fetch_object($sqr)) {
											$oid = $rrr->id;
											$organisation_nm = $rrr->organisation;
										?>
											<option value="<?php echo $oid; ?>" <?php if ($oid == $org_id) {
																		echo 'selected';
																	} ?>><?php echo $organisation_nm; ?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>

							<?php
							$filpath = "../purchase/panel/mrn_acceptance_attachment/";
							if ($voucher_doc != '' && file_exists($filpath . $voucher_doc)) {
							?>
								<div class="col-lg-3" style="margin-top: 27px;">
									<div class="form-group">
										<label for="dispdt">Attachment : </label>
										<a href="<?= $filpath . $voucher_doc ?>" target="_blank" style="font-weight: 600;text-decoration: none;color: brown;"> Voucher</a>
									</div>
								</div>
							<?php
							} ?>




						</div>
					</div>
				</div>


				<div class="row" style="margin: auto;">
					<div class="col-lg-12">
						<table id="aptbl" width="100%" class="table table-bordered " border="1">
							<tr>
								<th width="29%">Description</th>
								<th width="6%">HSN Code</th>
								<th width="5%">UOM</th>
								<th width="6%">Bill QTY</th>
								<th width="6%">Act QTY</th>
								<th width="6%">Rate</th>
								<th width="8%">Amount</th>
								<th width="5%">IGST %</th>
								<th width="5%">CGST %</th>
								<th width="5%">SGST %</th>
								<th width="9%">GST Amount</th>
								<th width="10%">Total</th>

							</tr>
							<?php
							$amntt = 0;
							$totalamnts = 0;
							$gsttot = 0;
							$totbillgstamnt = 0;
							$actgst = 0;
							$actualval = 0;
							$sq = mysqli_query($con, "SELECT * FROM fin_inv_proc_meterial WHERE inv_supplier_id = '$idd' AND status='1'") or die(mysqli_error($con));
							$totcnt = mysqli_num_rows($sq);
							for ($i = 0; $i < $totcnt; $i++) {
								$fet = mysqli_fetch_object($sq);
								/* `inv_supplier_id`, `descp`, `hsn`, `uom`, `qty_billed`, `qty_actual`, `rate`, `total`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `gstamnt`, `totl`, `created_by`, `created_on`, `status` */
								$material_name = $fet->descp;
								$material_name = ucwords(strtolower($material_name));
								$hsn_code = $fet->hsn;
								$trnst_uom = $fet->uom;
								$trnst_ordr_qty = $fet->qty_billed;
								$trnst_dip_qty = $fet->qty_actual;
								$rate = $fet->rate;
								$amnt = $fet->total;
								$amnt = number_format((float)$amnt, 2, '.', '');
								$igst = $fet->igst;
								$cgst = $fet->cgst;
								$sgst = $fet->sgst;
								$igstamnt = $fet->igstamnt;
								$cgstamnt = $fet->cgstamnt;
								$sgstamnt = $fet->sgstamnt;
								$totbillgstamnt += $gstamnt = $fet->gstamnt;
								$totl = $fet->totl;
								$amntt = $amntt + $amnt;
								$amntt = number_format((float)$amntt, 2, '.', '');
								$totalamnts = $totalamnts + $totl;
								$totalamnts = number_format((float)$totalamnts, 2, '.', '');
								$gsttot = $igstamnt + $cgstamnt + $sgstamnt;
								$actval = $trnst_dip_qty * $rate;
								$actgstcent = $igst + $cgst + $sgst;
								$actgst += $actval * $actgstcent / 100;
								$actualval += $actval;
							?>
								<tr>
									<td>
										<textarea class="form-control" name="material_name[]" id="material_name" rows="1" style="resize: none;" readonly><?php echo $material_name; ?></textarea>
									</td>
									<td>
										<input type="text" name="hsn_code[]" id="hsn_code" required class="form-control" value="<?php echo $hsn_code; ?>" style="pointer-events:none;" readonly>
									</td>
									<td>
										<input type="text" name="trnst_uom[]" id="trnst_uom" required class="form-control" value="<?php echo $trnst_uom; ?>" style="pointer-events:none;" readonly>
									</td>

									<td>
										<input type="text" name="trnst_ordr_qty[]" id="trnst_ordr_qty" required class="form-control" value="<?php echo $trnst_ordr_qty; ?>" style="pointer-events:none;" readonly>
									</td>

									<td>
										<input type="text" name="trnst_dip_qty[]" id="trnst_dip_qty" required class="form-control" value="<?php echo $trnst_dip_qty; ?>" style="pointer-events:none;" readonly>
									</td>

									<td>
										<input type="text" name="rt[]" id="rt" required class="form-control" value="<?php echo $rate; ?>" readonly onkeyup="getValues()">
									</td>

									<td>
										<input type="text" name="amnt[]" id="amnt" value="<?php echo $amnt; ?>" readonly required class="form-control" style="text-align:right;">
									</td>

									<td>
										<input type="text" name="igst[]" class="form-control" readonly value="<?= $igst ?>">
										<input type="hidden" name="igstamnt[]">
										<!-- <select name="igst[]" id="igst" class="form-control" <?php // echo $csgt; 
																				?> onchange="getgValues()" style="pointer-events:none;" readonly>
							<option value="">Select</option>
							<?php
								/*$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));
							while($rsm = mysqli_fetch_array($sqs)){
								$intstrate = $rsm['intstrate'];
								
								$gstslab = $rsm['gstslab'];
								$intstrate = (int)($intstrate);
								?>
								<option value="<?php echo $intstrate; ?>"<?php if($intstrate == $igst){echo 'selected';} ?>><?php echo $gstslab; ?></option>
							<?php }*/ ?>
						</select> -->

									</td>

									<td>
										<input type="text" name="cgst[]" class="form-control" readonly value="<?= $cgst ?>">
										<input type="hidden" name="cgstamnt[]">
										<!-- <select name="cgst[]" id="cgst" class="form-control" <?php //echo $igt; 
																				?> onchange="getgValues()" style="pointer-events:none;" readonly>
						<option value="">Select</option>
						<?php
								/*$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));
						while($rsm = mysqli_fetch_array($sqs))
						{
						$intstrate = $rsm['intstrate'];
						$gstslab = $rsm['gstslab'];
						?>
						<option value="<?php echo $intstrate; ?>"<?php if($intstrate == $cgst){echo 'selected';} ?>><?php echo $gstslab; ?></option>
						<?php
						}*/
						?>
						</select> -->
									</td>

									<td>
										<input type="text" name="sgst[]" class="form-control" readonly value="<?= $sgst ?>">
										<input type="hidden" name="sgstamnt[]">

										<!-- <select name="sgst[]" id="sgst" class="form-control" <?php //echo $igt; 
																				?> onchange="getgValues()" style="pointer-events:none;" readonly>
						<option value="">Select</option>
						<?php
								/*$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));
						while($rsm = mysqli_fetch_array($sqs))
						{
						$intstrate = $rsm['intstrate'];
						$gstslab = $rsm['gstslab'];
						?>
						<option value="<?php echo $intstrate; ?>"<?php if($intstrate == $sgst){echo 'selected';} ?>><?php echo $gstslab; ?></option>
						<?php
						}*/
						?>
						</select> -->
									</td>
									<td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" style="pointer-events:none;text-align:right;" value="<?php echo $gstamnt; ?>" readonly></td>
									<td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control" style="pointer-events:none;text-align:right;" value="<?php echo $totl; ?>" readonly></td>


								</tr>

							<?php } ?>
							<tr>
								<td colspan="6" style="text-align:right;padding-top: 8px;"><strong>Total Amount</strong></td>
								<td>
									<div><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt" value="<?php echo $amntt; ?>"><input type="hidden" name="amtm" id="amtm" value="<?php echo $amntt; ?>"></div>
								</td>
								<td colspan="4" style="text-align:right;padding-top: 8px;"><strong>Grand Total</strong></td>
								<td>
									<div><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $totalamnts; ?>"><input type="hidden" name="tammm" id="tammm" value="<?php echo $totalamnts; ?>"></div>
								</td>
							</tr>
						</table>
						<!-- <table width="100%" class="table table-bordered" border="1">
			<tr>
				<td colspan="6" style="text-align:right;">Total Amount :</td>
				<td><div><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt" value="<?php echo $amntt; ?>"><input type="hidden" name="amtm" id="amtm" value="<?php echo $amntt; ?>"></div></td>
				<td colspan="4" style="text-align:right;">Grand Total :</td>
				<td><div><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $totalamnts; ?>"><input type="hidden" name="tammm" id="tammm" value="<?php echo $totalamnts; ?>"></div></td>
			</tr>
		</table> -->

						<table width="100%" class="table table-bordered" border="1">
							<tr>
								<td>
									<div class="row">
										<div class="form-group">
											<label for="istcs" class="col-sm-2 control-label" style="text-align:left;">Is TCS applicable:</label>
											<div class="col-sm-4" style="padding-right:200px;">
												<div class="input-group">
													<select class="form-control" name="istcs" id="istcs" style="pointer-events:none;">
														<option value="">---Select---</option>
														<option value="1" <?php if ($is_tcs == '1') {
																		echo 'selected';
																	} ?>>Yes</option>
														<option value="0" <?php if ($is_tcs == '0') {
																		echo 'selected';
																	} ?>>No</option>
													</select>
													<div class="input-group-addon"><i class="ti-user"></i></div>
												</div>
											</div>
											<div class="col-sm-6"></div>
										</div>
									</div>
								</td>
							</tr>
						</table>

						<?php if ($is_tcs == '1') { ?>
							<table width="100%" id="tcstable" class="table table-bordered" border="1" style="pointer-events:none;">
								<tr>
									<td width="30%">
										<select name="subtypes" id="subtypes" class="form-control">
											<option value="">---Select---</option>
											<?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");
											while ($fthbms = mysqli_fetch_object($getbmsqr)) {  ?>
												<option value="<?php echo $fthbms->id; ?>" <?php if ($fthbms->id == $subtypes) {
																					echo 'selected';
																				} ?>><?php echo $fthbms->subtypenm; ?></option>
											<?php  } ?>
										</select>
									</td>
									<td width="30%">
										<input type="text" name="tcsprcnt" id="tcsprcnt" value="<?= $tcsprcnt ?>" required class="form-control" readonly>
									</td>



									<td width="30%">
										<input type="text" name="tcstot" id="tcstot" required class="form-control" readonly value="<?php echo $tcstot; ?>">
									</td>
								</tr>

							</table>
						<?php } ?>






					</div>
				</div>
				<?php $sqz = mysqli_query($con, "select * from fin_inv_proc_supplier_tcs where status='1' and sup_id='$idm'") or die(mysqli_error($con));
				while ($rz = mysqli_fetch_object($sqz)) {
					$billed_val = $rz->billed_val;
					$billed_gst = $rz->billed_gst;
					$billed_tot = $rz->billed_tot;
					$actl_val = $rz->actl_val;
					$actl_gst = $rz->actl_gst;
					$actl_tot = $rz->actl_tot;
					$diff_val = $rz->diff_val;
					$diff_gst = $rz->diff_gst;
					$diff_tcs = $rz->diff_tcs;
					$diff_tot = $rz->diff_tot;

					//=============
					if ($is_tcs == 1) {
						$billed_tcs = $rz->billed_tcs;
						$actl_tcs = $rz->actl_tcs;
					} else {
						$billed_tcs = 0;
						$actl_tcs = 0;
					}
					$totbilled = $amntt + $totbillgstamnt + $billed_tcs;
					$acttot = $actualval + $actgst + $actl_tcs;
					//=============
				}

				?>
				<div class="col-lg-12">
					<div class="form-group">
						<table width="100%" class="table table-bordered " border="1">
							<tr style="background-color:#A5918C;">
								<th width="20%" style="text-align:center;"></th>
								<th width="20%" style="text-align:center;">Value</th>
								<th width="20%" style="text-align:center;">GST</th>
								<?php
								if ($is_tcs == '1') {
								?>
									<th width="20%" style="text-align:center;">TCS</th>
								<?php
								}
								?>

								<th width="20%" style="text-align:center;">Total</th>
							</tr>

							<!-- <tr>
				<td style="text-align:center;"><b>Billed</b></td>
				<td style="text-align:center;"><?php echo number_format($billed_val, 2); ?></td>
				<td style="text-align:center;"><?php echo number_format($billed_gst, 2); ?></td>
				<?php if ($is_tcs == '1') { ?>
					<td style="text-align:center;"><?php echo number_format($billed_tcs, 2); ?></td>
				<?php } ?>				
				<td style="text-align:center;"><?php echo number_format($billed_tot, 2); ?></td>			
			</tr>			
			<tr>
				<td style="text-align:center;"><b>Actual</b></td>
				<td style="text-align:center;"><?php echo number_format($actl_val, 2); ?></td>
				<td style="text-align:center;"><?php echo number_format($actl_gst, 2); ?></td>
				<?php if ($is_tcs == '1') { ?>
					<td style="text-align:center;"><?php echo number_format($actl_tcs, 2); ?></td>
				<?php } ?>
				<td style="text-align:center;"><?php echo number_format($actl_tot, 2); ?></td>
			</tr>
			<tr>
			<td style="text-align:center;"><b>Difference</b></td>
			<td style="text-align:center;"><?php echo number_format($diff_val, 2); ?></td>
			<td style="text-align:center;"><?php echo number_format($diff_gst, 2); ?></td>
			<?php
			if ($is_tcs == '1') {
			?>
				<td style="text-align:center;"><?php echo number_format($diff_tcs, 2); ?></td>
				<?php
			}
				?>
			
			<td style="text-align:center;"><?php echo number_format($diff_tot, 2); ?></td>
			</tr> -->

							<!-- updated -->

							<tr>
								<td style="text-align:center;"><b>Billed</b></td>
								<td style="text-align:center;"><?php echo number_format($amntt, 2); ?></td>
								<td style="text-align:center;"><?php echo number_format($totbillgstamnt, 2); ?></td>
								<?php if ($is_tcs == '1') { ?>
									<td style="text-align:center;"><?php echo number_format($billed_tcs, 2); ?></td>
								<?php } ?>
								<td style="text-align:center;"><?php echo number_format($totbilled, 2); ?></td>
							</tr>
							<tr>
								<td style="text-align:center;"><b>Actual</b></td>
								<td style="text-align:center;"><?php echo number_format($actualval, 2); ?></td>
								<td style="text-align:center;"><?php echo number_format($actgst, 2); ?></td>
								<?php if ($is_tcs == '1') { ?>
									<td style="text-align:center;"><?php echo number_format($actl_tcs, 2); ?></td>
								<?php } ?>
								<td style="text-align:center;"><?php echo number_format($acttot, 2); ?></td>
							</tr>

							<?php
							$diff_val = abs($amntt - $actualval);
							$diff_gst = abs($totbillgstamnt - $actgst);
							$diff_tcs = abs($billed_tcs - $actl_tcs);
							$diff_tot = abs($totbilled - $acttot);
							?>
							<tr>
								<td style="text-align:center;"><b>Difference</b></td>
								<td style="text-align:center;"><?php echo number_format($diff_val, 2); ?></td>
								<td style="text-align:center;"><?php echo number_format($diff_gst, 2); ?></td>
								<?php if ($is_tcs == '1') { ?>
									<td style="text-align:center;"><?php echo number_format($diff_tcs, 2); ?></td>
								<?php } ?>
								<td style="text-align:center;"><?php echo number_format($diff_tot, 2); ?></td>
							</tr>

							<!-- updated -->



						</table>
					</div>
				</div>


				<div class="col-lg-12">
					<div class="form-group">
						<label for="cmmrcl">Description From Commercial</label>
						<textarea name="cmmrcl" id="cmmrcl" rows="2" class="form-control" style="resize: none;" readonly><?php echo $descp_for_commercial; ?></textarea>
					</div>
				</div>


				<div class="col-lg-12">
					<div class="form-group">
						<label for="descpu1">Description From Finance</label>
						<textarea name="descpu1" id="descpu1" rows="2" class="form-control" style="resize: none;" required></textarea>
					</div>
				</div>



				<div class="row" style="margin: auto;">
					<div class="col-lg-12">
						<div class="form-group">
							<input type="submit" name="save" id="save" value="save" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
						</div>
					</div>
				</div>








			</form>


		</div>
		<!-- /#page-wrapper -->
		<?php require_once('../footer.php'); ?>
	</div>
	<!-- /#wrapper -->

	<!-- Metis Menu Plugin JavaScript -->
	<script src="../js/metisMenu.min.js"></script>

	<!-- Custom Theme JavaScript -->
	<script src="../js/startmin.js"></script>
	<script>
		function getValues() {
			var trnst_dip_qty = 0;
			var rate = 0;


			var obj = document.getElementsByTagName("input");

			for (var i = 0; i < obj.length; i++) {
				if (obj[i].name == "trnst_dip_qty[]") {
					var trnst_dip_qty = obj[i].value;
				}

				if (obj[i].name == "rt[]") {
					var rate = obj[i].value;
				}

				if (obj[i].name == "amnt[]") {
					if (trnst_dip_qty > 0 && rate > 0) {
						obj[i].value = (trnst_dip_qty * rate).toFixed(2);
					} else {
						obj[i].value = 0;
					}
				}


			}
		}

		function getgValues() {

			var igsts = 0;
			var cgsts = 0;
			var sgsts = 0;
			var amnts = 0;
			var totalamnt = 0;
			var igstamnts = 0;
			var cgstamnts = 0;
			var sgstamnts = 0;
			var valls = 0;
			var vallsq = 0;
			var totamt = 0;
			var totamts = 0;


			var obj = document.getElementsByTagName("*");

			for (var i = 0; i < obj.length; i++) {

				if (obj[i].name == "amnt[]") {
					var amnts = obj[i].value;
					totamts = (parseInt(totamts) + parseInt(amnts)).toFixed(2)
				}

				if (obj[i].name == "igst[]") {
					var igsts = obj[i].value;
				}

				if (obj[i].name == "cgst[]") {
					var cgsts = obj[i].value;
				}

				if (obj[i].name == "sgst[]") {
					var sgsts = obj[i].value;
				}



				if (obj[i].name == "igstamnt[]") {

					if (igsts > 0 && amnts > 0) {


						var vall = (amnts * igsts) / 100;

						obj[i].value = vall.toFixed(2);

					} else {
						obj[i].value = 0;
					}
				}

				if (obj[i].name == "cgstamnt[]") {

					if (cgsts > 0 && amnts > 0) {


						var vall = (amnts * cgsts) / 100;

						obj[i].value = vall.toFixed(2);

					} else {
						obj[i].value = 0;
					}
				}

				if (obj[i].name == "sgstamnt[]") {

					if (sgsts > 0 && amnts > 0) {


						var vall = (amnts * sgsts) / 100;

						obj[i].value = vall.toFixed(2);

					} else {
						obj[i].value = 0;
					}
				}

				if (obj[i].name == "igstamnt[]") {
					var igstamnts = obj[i].value;
				}

				if (obj[i].name == "cgstamnt[]") {
					var cgstamnts = obj[i].value;
				}

				if (obj[i].name == "sgstamnt[]") {
					var sgstamnts = obj[i].value;
				}

				if (obj[i].name == "gstamnt[]") {

					obj[i].value = 0;

					var vallsq = (parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);

					obj[i].value = vallsq;

				}


				if (obj[i].name == "totalamnt[]") {

					obj[i].value = 0;

					var valls = (parseInt(amnts) + parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);

					obj[i].value = valls;
					totamt = (parseInt(totamt) + parseInt(valls)).toFixed(2);
				}
			}

			document.getElementById('amt').value = totamts; //amt
			document.getElementById('tam').value = totamt; //tam

		}
	</script>

	<script type="text/javascript">
		function fullscreen() {
			$('.sidebar').hide();
			$('#page-wrapper').css("margin-left", "0px");
			$('#maxim').hide();
			$('#minim').show();
		}

		function miniscreen() {
			$('.sidebar').show();
			$('#page-wrapper').css("margin-left", "250px");
			$('#minim').hide();
			$('#maxim').show();
		}
	</script>

</body>
<script>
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
			e.preventDefault();
		});
	});

	function navigateBack(event) {
		event.preventDefault();
		var previousPageURLs = sessionStorage.getItem('previousPageURLsSupinv');
		if (previousPageURLs) {
			window.location.href = previousPageURLs;
		} else {
			<?php
			$redirectUrl = '';
			if ($previous == 'lst1') {
				$redirectUrl = 'supplier_entrylist.php';
			} else if ($previous == 'lst01') {
				$redirectUrl = 'supplierAll/supplier_entrylist.php';
			} else if ($previous == 'lst2') {
				$redirectUrl = 'mngsplrinvproc.php?tab_type=pending';
			} else if ($previous == 'lst02') {
				$redirectUrl = 'supplierAll/mngsplrinvproc.php';
			} else if ($previous == 'lst3') { // not implemented in pending approval
				$redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
			} else {
				$redirectUrl = SITE_URL . "/basic/index.php";
			}
			echo "window.location.href = '" . addslashes($redirectUrl) . "';";
			?>
		}
	}
</script>

</html>
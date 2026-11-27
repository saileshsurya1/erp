<?php
require_once('../auth.php');
require_once('../config.php');
include('../workflownotif.php');
include('../approvalmatrixfunction.php');
include_once("../erp_reports/all_activity/function.php");

date_default_timezone_set('Asia/Kolkata');
$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sq = mysqli_query($con, "select id,fullname from mstr_emp where id='$empid'") or die(mysqli_error($con));
while ($rrs = mysqli_fetch_array($sq)) {
	$cnnn = $rrs['fullname'];
}

if (isset($_POST['submit'])) {
	$con->begin_transaction(); // Start a transaction

	try {
		$refno = 0;
		$sqr = mysqli_query($con, "SELECT refno FROM fin_voucher ORDER BY id DESC LIMIT 1");
		if ($sqr) {
			while ($rrsr = mysqli_fetch_object($sqr)) {
				$refno = $rrsr->refno;
			}
		}
		$reff = $refno + 1;
		$created_on = date('Y-m-d H:i:s');
		$tds_created = date('Y-m-d');

		// Collect input values
		$enteredby = $_POST['enteredby'];
		$ddt = date('Y-m-d', strtotime($_POST['ddt']));
		$empcode = $_POST['empcode'];
		$invtp = $_POST['invtp'];
		$invno = mysqli_real_escape_string($con, $_POST['invno']);
		$dtt = date('Y-m-d', strtotime($_POST['dtt']));
		$vendnm = $_POST['vendnm'];
		$pr_id = $_POST['pr_id'];
		$jobordr = $_POST['jobordr'];
		$org = $_POST['org'];
		$billstate = $_POST['billstate'];
		$descpp = mysqli_real_escape_string($con, $_POST['descpp']);

		$trs = $_POST['trs'];
		$tds = !empty($trs) ? 1 : 0;
		$tprs = $_POST['tprs'] ? $_POST['tprs'] : '0.00';
		$trspamnt = $_POST['trspamnt'] ? $_POST['trspamnt'] : '0.00';

		// Insert into fin_voucher
		$query = "INSERT INTO fin_voucher (refno, invoice_from, enterby, cdt, empcode, invtype, invno, userdt, vendornm, projnm, joborder, org, billstate, descpp, status, stageNo, is_tds, trs, tprs, trspamnt, updated) VALUES ('$reff', '0', '$enteredby', '$ddt', '$empcode', '$invtp', '$invno', '$dtt', '$vendnm', '$pr_id', '$jobordr', '$org', '$billstate', '$descpp', 0, 0, '$tds', '$trs', '$tprs', '$trspamnt', '$created_on')";
		if (!mysqli_query($con, $query)) {
			throw new Exception("Error inserting into fin_voucher: " . mysqli_error($con));
		}

		$lid = mysqli_insert_id($con);
		$random = '2000' . $lid;

		// Update the unique ID
		$upquery = "UPDATE fin_voucher SET uniqid='$random' WHERE id='$lid'";
		if (!mysqli_query($con, $upquery)) {
			throw new Exception("Error updating unique ID: " . mysqli_error($con));
		}

		// Insert into fin_voucher_history
		$hisquery = "INSERT INTO fin_voucher_history (voucher_id, status, stageNo, remark, descp, created_by, createdBy_type, created, appv_ip) VALUES ('$lid', 0, 0, 'Raised', '$descpp', '$empid', 'mstr_emp', '$created_on', '$user_ip')";
		if (!mysqli_query($con, $hisquery)) {
			throw new Exception("Error inserting into fin_voucher_history: " . mysqli_error($con));
		}

		// Handle TDS if applicable
		if ($tds == 1) {
			$tdsquery = "INSERT INTO vendor_tds (trs, tprs, trspamnt, voucher_id, dt, org, invno, trs_sub_id, created_by) VALUES ('$trs', '$tprs', '$trspamnt', '$lid', '$tds_created', '$org', '$invno', '$vendnm', '$empcode')";
			if (!mysqli_query($con, $tdsquery)) {
				throw new Exception("Error inserting into vendor_tds: " . mysqli_error($con));
			}
		}

		// Process subprojects
		$totaerManul = 0;
		foreach ($_POST['subproj'] as $i => $subproj) {
			$bm = $_POST['bm'][$i] ? $_POST['bm'][$i] : 0;
			$wnm = $_POST['wnm'][$i] ? mysqli_real_escape_string($con, $_POST['wnm'][$i]) : 'Not Available';
			$qty = $_POST['qty'][$i] ? $_POST['qty'][$i] : 0;
			$rt = $_POST['rt'][$i] ? $_POST['rt'][$i] : 0;
			$amnt = $_POST['amnt'][$i] ? $_POST['amnt'][$i] : 0;
			$igst = $_POST['igst'][$i] ? $_POST['igst'][$i] : 0;
			$igstamnt = $_POST['igstamnt'][$i] ? $_POST['igstamnt'][$i] : 0;
			$sgst = $_POST['sgst'][$i] ? $_POST['sgst'][$i] : 0;
			$sgstamnt = $_POST['sgstamnt'][$i] ? $_POST['sgstamnt'][$i] : 0;
			$cgst = $_POST['cgst'][$i] ? $_POST['cgst'][$i] : 0;
			$cgstamnt = $_POST['cgstamnt'][$i] ? $_POST['cgstamnt'][$i] : 0;
			$totalamnt = $_POST['totalamnt'][$i] ? $_POST['totalamnt'][$i] : 0;
			$totaerManul += $totalamnt;

			$queryq = "INSERT INTO fin_voucher_details (voucher_id, voucher_uniqid, subproj, bm, wnm, qty, rt, amnt, igst, igstamnt, cgst, cgstamnt, sgst, sgstamnt, totl, date, created_by) VALUES ('$lid', '$random', '$subproj', '$bm', '$wnm', '$qty', '$rt', '$amnt', '$igst', '$igstamnt', '$cgst', '$cgstamnt', '$sgst', '$sgstamnt', '$totalamnt', '$created_on', '$empcode')";
			if (!mysqli_query($con, $queryq)) {
				throw new Exception("Error inserting into fin_voucher_details: " . mysqli_error($con));
			}
		}

		// Update total amount
		$update_query = "UPDATE fin_voucher SET totalamount='$totaerManul' WHERE id='$lid'";
		if (!mysqli_query($con, $update_query)) {
			throw new Exception("Error updating total amount: " . mysqli_error($con));
		}

		// Handle file upload with unique naming
		if (!empty($_FILES['attchfile']['name'])) {
			$file_tmp = $_FILES['attchfile']['tmp_name'];
			$file_ext = strtolower(pathinfo($_FILES['attchfile']['name'], PATHINFO_EXTENSION));

			if (!in_array($file_ext, ["jpeg", "jpg", "pdf", 'doc','docx','xml','csv','xls','xlsx','png'])) {
				throw new Exception("Invalid file type.");
			}

			if ($_FILES['attchfile']['size'] > 8242880) {
				throw new Exception('File size exceeds 5 MB.');
			}

			$dir = "vendor_voucher_upload/" . $lid;
			if (!file_exists($dir)) {
				mkdir($dir);
			}

			$new_file_name = uniqid("doc_", true) . "." . $file_ext;
			$path = $dir . "/" . $new_file_name;

			if (!move_uploaded_file($file_tmp, $path)) {
				throw new Exception("File upload failed.");
			}

			$path = mysqli_real_escape_string($con, $path);
			$squpdt = "UPDATE fin_voucher SET doc_path='$path' WHERE id='$lid'";
			if (!mysqli_query($con, $squpdt)) {
				throw new Exception("Error updating document path: " . mysqli_error($con));
			}
		}

		$sessionid = $_SESSION['ERP_SESS_ID'];
		$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
		$url = "finance/VendorAll/VendorInvApv.php";
		$menuid = getMenuById($con, $url);
		$sessioniddeptid = getdeptid($con, $sessionid);


		$histry_dtls ='fin_voucher_history' ; // = '' : history table name
        $refcol_nm = 'voucher_id'; // = '' : History table's foreign key Column Name
        $rec_id = $lid; // = '' : main table id value
        $stscolmn = 'status'; // = '' : history table status column name
        $hstg_nm = 'stageNo'; // = '' : history table stage column name
        $dtlsapprovercol = 'created_by'; // = '' : history table approver column name
        $orgn_id = $org; // = ' ' : organisation id value
        $group_id_nm = 'group_id'; // : - Group Id Name From History Table
        $group_id = '1'; // : Group Id Value
    

        $approver = getapprover($con, $menuid, 0, 0, $pr_id, $subproj, $sessioniddeptid, $totaerManul, $sessionid, $histry_dtls,$refcol_nm,$rec_id,$stscolmn,$hstg_nm,$dtlsapprovercol,$orgn_id,$group_id_nm,$group_id);
        
        
		$approverarray = strpos($approver, ',') !== false ? array_map('trim', explode(',', $approver)) : [trim($approver)];
		foreach ($approverarray as $approverValue) {
			$notificationmsg = " Vendor Invoice Having Request Number " . $invno . "is Created by " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For Verification from  your side";
			saveNotice($con, $lid, 'Vendor Invoice', '', "finance/VendorAll/VendorInvApvViewPage.php?vchr_id=$lid", '', $notificationmsg, $approverValue,  $sessionid, $created_on);
		}

		$con->commit();
		
		//  Rashmi | All activity start
		$module         = "Finance";
		$sub_module     = "Invoice Entry";
		$sub_sub_module  = "Vendor Invoice Entry";
		$sub_sub_module2 = "Voucher entry";
		$sts_dtls        = "Raised";
		$module_dtls     = "finance/VendorAll/vw_voucher.php?vchr_id=$lid&prv=lst1";
// 		$storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $empid, $sub_sub_module, $sub_sub_module2);
		//end
		
		echo "<script>alert('Voucher Generated Successfully'); document.location = 'VendorAll/VendorEntryList.php';</script>";
	} catch (Exception $e) {
		$con->rollback();
		echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
	}
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Voucher Entry : Suryam Group</title>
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

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<script src="../js/jquery.min.js"></script>
	<!-- Bootstrap Core JavaScript -->
	<script src="../js/bootstrap.min.js"></script>
	<!-- DATETIMEPICKER CDNs -->
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
	<!-- DATETIMEPICKER CDNs -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
	<link rel="shortcut icon" href="images/favicon.png" />

	<script type="text/javascript" src="../calendar/datepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
	<!-- //Calendar -->

	<!-- select2 -->
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
	<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<!-- select2 -->

	<!--Clock-->
	<script src="../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->
	<script>
		$(document).ready(function() {
			$('.select2').select2();
			startclock();
		});
	</script>
	<!-- SELECTIZE CDNs -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
	<!-- SELECTIZE CDNs -->
	<script>
		if (window.history.replaceState) {
			window.history.replaceState(null, null, window.location.href);
		}
	</script>
	<script>
		function getorggst(stateid) {
			var org = $("#org").val();
			var billstate = $("#billstate").val();
			var vendnm = $("#vendnm").val();
			var vndrstateid = $("#vndrstateid").val();
			if (stateid != "") {
				$("#vendorsec").show();
				$.ajax({
					url: "util3.php",
					type: "POST",
					data: {
						action: "getorggst",
						stateid: stateid,
						org: org
					},
					success: function(res) {
						var gst_no = JSON.parse(res);
						$("#orggst").val(gst_no);

						if (typeof vndrstateid !== 'undefined') {
							if (vndrstateid == billstate) {
								$("#gsttype").val(2);
							} else {
								$("#gsttype").val(1);
							}
							var gsttype = $("#gsttype").val();
							$('#getdtll').load('getdtls_vendor.php?bst=' + billstate + '&vendnm=' + vendnm + '&gsttype=' + gsttype).fadeIn('fast');
							$("#jobordr").val("");
							$("#mat_dtl_div").hide();
						}

						$.ajax({
							url: "util3.php",
							type: "POST",
							data: {
								action: "getvendor",
								stateid: stateid,
								org: org
							},
							success: function(res) {

								$("#vendnm").html(res);
								$("#pr_id").html("<option value=''>Select Project</option>");
								$("#jobordr").html("<option value=''>Select Job order</option>");
							}
						});

					}
				});
			} else {
				resetvendmat();
			}
		}

		function resetvendmat() {
			$("#vendorsec").hide();
			$("#mat_dtl_div").hide();
			$("#orggst").val("");
			$("#vendnm").val("");
			$("#vndrstate").val("");
			$("#vndrstateid").val("");
			$("#vndrgst").val("");
			$("#invno").val("");
			$("#pr_id").val("");
			$("#pr_id").html("<option value=''>Select Project</option>");
			$("#jobordr").val("");
			$("#jobordr").html("<option value=''>Select Job Order</option>");
			$('#getdtll').load('getdtls_vendor.php').fadeIn('fast');
		}

		function resetmat() {
			$("#mat_dtl_div").hide();
			$("#vendnm").val("");
			$("#vndrstate").val("");
			$("#vndrstateid").val("");
			$("#vndrgst").val("");
			$("#invno").val("");
			$("#pr_id").val("");
			$("#pr_id").html("<option value=''>Select Project</option>");
			$("#jobordr").val("");
			$("#jobordr").html("<option value=''>Select Job Order</option>");
			var gsttype = $("#gsttype").val();
			$('#getdtll').load('getdtls_vendor.php?gsttype=' + gsttype).fadeIn('fast');
		}

		function bilstateLoad() {
			var org = document.getElementById('org').value;
			$('#loadbilstate').load('get_billing_state.php?org=' + org).fadeIn('fast');
			resetvendmat();
		}

		function projLoad(vendorid) {
			$("#mat_dtl_div").hide();
			var vv = document.getElementById('vendnm').value;
			//$('#loadproj').load('get_project.php?id='+vv).fadeIn('fast');
			if (vendorid != "") {
				$.ajax({
					url: "util3.php",
					type: "POST",
					data: {
						action: "getvenddtl",
						vendorid: vendorid
					},
					success: function(res) {
						var jsonarray = JSON.parse(res);
						var gst_no = jsonarray["gst_no"];
						var bilstate = jsonarray["bilstate"];
						var sname = jsonarray["sname"];
						$("#vndrstate").val(sname);
						$("#vndrstateid").val(bilstate);
						$("#vndrgst").val(gst_no);
						if (bilstate > 0) {
							$('#loadproj').load('get_project.php?id=' + vv).fadeIn('fast');

							var orgbillstate = $("#billstate").val();
							if (orgbillstate == bilstate) {
								$("#gsttype").val(2);
							} else {
								$("#gsttype").val(1);
							}
						} else {
							$("#pr_id").val("");
							$("#pr_id").html("<option value=''>Select Project</option>");
							$("#jobordr").val("");
							$("#errormsg").html("! Please Select a Vendor with Billing State.");
							$("#errordiv").show().delay(6000).fadeOut();
						}
						$("#jobordr").html("<option value=''>Select Job Order</option>");
					}
				});
			} else {
				resetmat();
			}


		}

		function jobordLoad() {
			$("#mat_dtl_div").hide();
			getDtls();
			var org = document.getElementById('org').value;
			var vndr = document.getElementById('vendnm').value;
			var pr_id = document.getElementById('pr_id').value;
			var billstate = document.getElementById('billstate').value;
			if (org != "") {
				$('#loadjobord').load('get_joborder.php?vendnm=' + vndr + '&pjid=' + pr_id + '&org=' + org + '&billstate=' + billstate).fadeIn('fast');
			} else {
				$('#loadjobord').load('get_joborder.php?vendnm=' + vndr + '&pjid=' + pr_id + '&billstate=' + billstate).fadeIn('fast');
			}
		}

		function checkper() {
			var tprs = document.getElementById("tprs").value;
			var amt = document.getElementById("amt").value;
			var vas = (tprs * amt) / 100;
			document.getElementById("trspamnt").value = vas.toFixed(2);
		}
	</script>
	<script>
		function checkInv(invno) {
			var vendnm = $("#vendnm").val();
			if (invno != "") {
				$('#chkinvs').load('check_inv.php?invno=' + invno + '&vendnm=' + vendnm).fadeIn('fast');
			}
		}

		function chkvendor() {
			var vendnm = $("#vendnm").val();
			var vndrstateid = $("#vndrstateid").val();
			if (vendnm == "") {
				$("#invno").val("");
				$("#errormsg").html("! Please Select Vendor");
				$("#errordiv").show().delay(6000).fadeOut();
			} else if (vndrstateid == "") {
				$("#invno").val("");
				$("#errormsg").html("! Please Select a Vendor with Billing State.");
				$("#errordiv").show().delay(6000).fadeOut();
			} else {
				$("#errormsg").html("");
				$("#errordiv").show().delay(6000).fadeOut();
			}
		}

		function getDtls() {
			var billstate = "";
			var vendnm = "";
			billstate = document.getElementById('billstate').value;
			vendnm = document.getElementById('vendnm').value;
			var gsttype = $("#gsttype").val();
			if (billstate == "") {
				$('#getdtll').load('getdtls_vendor.php?gsttype=' + gsttype).fadeIn('fast');
			} else if (billstate != "") {
				$('#getdtll').load('getdtls_vendor.php?bst=' + billstate + '&vendnm=' + vendnm + '&gsttype=' + gsttype).fadeIn('fast');
			}
		}
	</script>
	<script>
		$(document).ready(function() {
			// invtp invno dtt billstate vendnm pr_id jobordr org 
			$("#submit").click(function() {
				var org = $("#org").val();

				var fileSize = 0;
				var attchfile = $("#attchfile")[0]; // Get the input element

				if (attchfile.files && attchfile.files[0]) {
					var fileName = attchfile.files[0].name; // Get the name of the selected file
					var fileExtension = fileName.substr(fileName.lastIndexOf('.') + 1).toLowerCase(); // Get the file extension
				}

				var billstate = $("#billstate").val();
				var dtt = $("#dtt").val();
				var vendnm = $("#vendnm").val();
				var vndrstateid = $("#vndrstateid").val();
				var invno = $("#invno").val();
				var pr_id = $("#pr_id").val();
				var jobordr = $("#jobordr").val();
				var gsttype = $("#gsttype").val();
				var trs = $("#trs").val();
				var tprs = $("#tprs").val();
				var descpp = $("#descpp").val();
				var joborder_type = $("#joborder_type").val();
				var isdupmilstn = 0;
				var issubprjempty = 0;
				var isbmempty = 0;
				var isqtyempty = 0;
				var isqtyinvalid = 0;
				var isworkvalinvalid = 0;
				var isrtempty = 0;
				var isrtwrong = 0;
				var isigstempty = 0;
				var iscgstempty = 0;
				var issgstempty = 0;
				var regExp = /[a-zA-Z]/g;

				if (org == '') {
					$("#errormsg").html("! Please Select Organization");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#org").focus();
					return false;
				} else if (billstate == '') {
					$("#errormsg").html("! Please Select Organization Billing State");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#billstate").focus();
					return false;
				} else if (dtt == '') {
					$("#errormsg").html("! Please Select Invoice Date");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#dtt").focus();
					return false;
				} else if (vendnm == '') {
					$("#errormsg").html("! Please Select Vendor");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#vendnm").focus();
					return false;
				} else if (vndrstateid == '') {
					$("#errormsg").html("! Please Select Vendor with Billing State");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#vendnm").focus();
					return false;
				} else if (invno == '') {
					$("#errormsg").html("! Please Enter Invoice Number");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#invno").focus();
					return false;
				} else if (pr_id == '') {
					$("#errormsg").html("! Please Select Project");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#pr_id").focus();
					return false;
				} else if (jobordr == '') {
					$("#errormsg").html("! Please Select Job Order");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#jobordr").focus();
					return false;
				} else if (attchfile.files && attchfile.files[0] && fileExtension != 'png' && fileExtension != 'pdf' && fileExtension != 'jpg' && fileExtension != 'jpeg' && fileExtension != 'pjpeg' && fileExtension != 'pjp') {
					$("#errormsg").html("! Please attach jpeg, jpg, pjpeg, pjp, png, pdf Document only.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#attchfile").focus();
					return false;
				} else if (attchfile.files && attchfile.files[0] && attchfile.files[0].size > 5242880) {
					$("#errormsg").html("! Please attach Document with in 5MB.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#attchfile").focus();
					return false;
				}

				var arr1 = [];
				$(".subproj").each(function(item) {
					var bm = $(this).closest("tr").find('.bm').val();
					var qty = $(this).closest("tr").find('.qty').val();
					var totqnty = $(this).closest("tr").find('.totqnty').text();
					var totalamnt = $(this).closest("tr").find('.totalamnt').val();
					var totavwkval = $(this).closest("tr").find('.totavwkval').text();

					var rt = $(this).closest("tr").find('.rt').val();
					var bmrate = $(this).closest("tr").find('.bmrate').val();
					var igst = $(this).closest("tr").find('.igst').val();
					var cgst = $(this).closest("tr").find('.cgst').val();
					var sgst = $(this).closest("tr").find('.sgst').val();

					if (arr1.includes(bm)) {
						$("#errormsg").html("! Please Don't select same milestone twice.");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.bm').focus();
						isdupmilstn = Number(isdupmilstn + 1);
						return false;
					} else if ($(this).val() == "") {
						$("#errormsg").html("! Please Select Sub Project");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).focus();
						issubprjempty = Number(issubprjempty + 1);
						return false;
					} else if (bm == "") {
						$("#errormsg").html("! Please Select B.M.");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.bm').focus();
						isbmempty = Number(isbmempty + 1);
						return false;
					} else if (qty == "") {
						$("#errormsg").html("! Please Enter Quantity");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.qty').focus();
						isqtyempty = Number(isqtyempty + 1);
						return false;
					} else if (Number(qty) <= 0) {
						$("#errormsg").html("! Please Enter Valid Quantity");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.qty').focus();
						isqtyempty = Number(isqtyempty + 1);
						return false;
					} else if (joborder_type != 2 && Number(qty) > Number(totqnty)) {
						$("#errormsg").html("! Please Enter Valid Quantity. Quantity entered exceeds the Available Quantity.");
						$("#errordiv").show().delay(15000).fadeOut();
						$(this).closest("tr").find('.qty').focus();
						isqtyinvalid = Number(isqtyinvalid + 1);
						return false;
					} else if (rt == "") {
						$("#errormsg").html("! Please Enter Rate");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.rt').focus();
						isrtempty = Number(isrtempty + 1);
						return false;
					}
					//else if(regExp.test(rt)){
					else if (isNaN(+rt)) {
						$("#errormsg").html("! Invalid Rate");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.rt').focus();
						isrtwrong = Number(isrtwrong + 1);
						return false;
					} else if (Number(rt) > Number(bmrate)) {
						//$(this).val(bmrate.toFixed());
						$("#errormsg").html("! Rate must be less than or equal to " + bmrate);
						$("#errordiv").show().delay(10000).fadeOut();
						$(this).closest("tr").find('.rt').focus();
						isrtwrong = Number(isrtwrong + 1);
						return false;
					} else if (gsttype == 1 && igst == "") {
						$("#errormsg").html("! Please Select IGST");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.igst').focus();
						isigstempty = Number(isigstempty + 1);
						return false;
					} else if (gsttype == 2 && cgst == "") {
						$("#errormsg").html("! Please Select CGST");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.cgst').focus();
						iscgstempty = Number(iscgstempty + 1);
						return false;
					} else if (gsttype == 2 && sgst == "") {
						$("#errormsg").html("! Please Select SGST");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).closest("tr").find('.sgst').focus();
						issgstempty = Number(issgstempty + 1);
						return false;
					} else if (Number(totalamnt) > Number(totavwkval)) {
						$("#errormsg").html("! Total Amount & Work Value Mismatch.");
						$("#errordiv").show().delay(15000).fadeOut();
						$(this).closest("tr").find('.qty').focus();
						isworkvalinvalid = Number(isworkvalinvalid + 1);
						return false;
					}

					if (isdupmilstn == 0) {
						arr1.push(bm);
					}
				});

				if (issubprjempty > 0 || isbmempty > 0 || isqtyempty > 0 || isqtyinvalid > 0 || isworkvalinvalid > 0 || isrtempty > 0 || isrtwrong > 0 || isigstempty > 0 || iscgstempty > 0 || issgstempty > 0 || isdupmilstn > 0) {
					return false;
				} else if (tprs != '' && trs == '') {
					$("#errormsg").html("! Please Select TDS");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#trs").focus();
					return false;
				} else if (trs != '' && tprs == '') {
					$("#errormsg").html("! Please Enter TDS %");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#tprs").focus();
					return false;
				} else if (descpp == '') {
					$("#errormsg").html("! Please Select Description");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#descpp").focus();
					return false;
				} else {
					$("#submit").css('display', 'none');
					return true;
				}

			});
		});
	</script>
	<script>
		$(document).ready(function() {
			$('#matid').selectize({
				sortField: 'text'
			});
		});
	</script>
	<script>
		$(function() {
			$('#dtt').datetimepicker({
				format: 'DD-MM-YYYY'
			});
		});
	</script>

</head>

<body onload="getDtls()">
	<div id="wrapper">
		<!-- Navigation -->
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
			<?php require_once('../header.php'); // include Header Portion 
			?>
			<?php require_once('../menu.php'); // include Menu Portion 
			?>
		</nav>
		<div id="page-wrapper" style="overflow: hidden;">
			<section class="top-sec">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
						<h4 class="alert-success p-2 fw-bolder text-center">Voucher Entry
							<span class="float-right list_icon ">
								<a href="VendorAll/VendorEntryList.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left fa-sm"></i></a>
							</span>
						</h4>
					</div>
					<!--<div class="col-lg-12 col-md-12 mt-1">-->
					<!--    <div class="float-right">-->
					<!--        <a class="btn btn-primary" href="VendorAll/VendorEntryList.php"><i class="fa-solid fa-arrow-left fa-sm"></i></a>-->
					<!--    </div>-->

					<!--</div>-->
				</div>



				<div class="row">

					<?php
					if (isset($msg)) {
						echo "<b style=color:#2e5f77;>" . $msg . "</b>";
						echo "<br>";
					}
					?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

						<div class="form-row">
							<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="org">Organization</label>
									<select name="org" id="org" class="form-control select2" onchange="bilstateLoad()">
										<option value="">---Select Org---</option>
										<?php
										$sqs = mysqli_query($con, "select * from prj_organisation where status='1'") or die(mysqli_error($con));
										while ($rsm = mysqli_fetch_array($sqs)) {
											$idds = $rsm['id'];
											$organisation = $rsm['organisation'];
										?>
											<option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="billstate">Billing State</label>
									<div id="loadbilstate">
										<select name="billstate" id="billstate" class="form-control select2">
											<option value="">--- Select ---</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="orggst">Organization GST</label>
									<div id="loadstategst">
										<input type="text" class="form-control" name="orggst" id="orggst" placeholder="GST No." readonly>
									</div>
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="invtp">Invoice Type</label>
									<input type="text" class="form-control" name="invtp" id="invtp" value="Vendor" readonly>
								</div>
							</div>
							<div class="col-lg-1 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="dtt">Date</label>
									<input type="text" name="dtt" id="dtt" class="form-control">
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="enteredby">Entered By</label>
									<input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">
									<input type="hidden" name="ddt" id="ddt" value="<?php echo $edt; ?>" readonly>
									<input type="hidden" name="empcode" id="empcode" value="<?php echo $empid; ?>" readonly>
									<input type="hidden" name="gsttype" id="gsttype" value="" readonly>
								</div>
							</div>
						</div>
						<div class="form-row" style="display:none;" id="vendorsec">
							<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="vendnm">Vendor Name</label>
									<?php
									$matt = "SELECT id AS vid,TRIM(vendor_name) AS vendor_name FROM prj_vendor WHERE id IN(SELECT vendor FROM prj_joborder_req WHERE second_stage_approve='1' GROUP BY vendor) ORDER BY vendor_name ASC";
									$ftchmatt = mysqli_query($con, $matt);
									?>
									<select name="vendnm" id="vendnm" class="form-control select2" onchange="projLoad(this.value)">
										<option value="">Select Vendor</option>
										<?php while ($rowmt = mysqli_fetch_object($ftchmatt)) {
											$vendor_name = ucwords(strtolower($rowmt->vendor_name));
											echo "<option value='" . $rowmt->vid . "'>" . $vendor_name . "</option>";
										} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="vndrgst">Vendor State</label>
									<div id="loadvndrstate">
										<input type="text" class="form-control" name="vndrstate" id="vndrstate" placeholder="State" readonly>
										<input type="hidden" name="vndrstateid" id="vndrstateid">
									</div>
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="vndrgst">Vendor GST</label>
									<div id="loadvndrgst">
										<input type="text" class="form-control" name="vndrgst" id="vndrgst" placeholder="GST No." readonly>
									</div>
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
									<div id="loadproj">
										<select name="pr_id" id="pr_id" class="form-control">
											<option value="">Select Project</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-lg-1 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="invno">Invoice No.</label>
									<input type="text" name="invno" id="invno" class="form-control" autocomplete="off" onblur="checkInv(this.value)" onkeyup="chkvendor()" placeholder="Invoice No. .....">
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="jobordr">Job Order</label>
									<div id="loadjobord">
										<select name="jobordr" id="jobordr" class="form-control select2">
											<option value="">Select Job-order</option>
										</select>
									</div>
								</div>
								<input type="hidden" name="joborder_type" id="joborder_type" value="">
							</div>
						</div>

						<div id="mat_dtl_div" style="display:none;">
							<div class="col-lg-12 col-md-12 float-left">
								<div class="form-group">
									<label for="attchfile">Upload Doc</label>
									<input type="file" name="attchfile" id="attchfile" class="btn btn-warning" accept=".jpg,.jpeg,.jfif,.pjpeg,.pjp,.png,.doc,.pdf,.xlsx,.xlx,.csv">
								</div>
							</div>
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div id="chkinvs"></div>
								<div id="getdtll"></div>
							</div>
							<div class="col-lg-12">
								<div class="form-group">
									<label for="descpp">Description.</label>
									<textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
								</div>
							</div>
						</div>
						<div class="form-row">
							<div class="col-lg-10" style="padding: 5px;">
								<div class="col-md-12" id="errordiv" style="display:none;" align="center">
									<strong style="color:red;font-size: 14px;" id="errormsg"></strong>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="float-right">
									<input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-primary fw-bolder">
								</div>
							</div>
						</div>
					</form>
					<p style="padding-top:20px;">&nbsp;</p>
					<!-- //Body Ends Here -->
				</div>
			</section>
		</div>
		<!-- /#page-wrapper -->
		<?php require_once('../footer.php'); ?>
	</div>
	<!-- /#wrapper -->
	<script src="../js/metisMenu.min.js"></script>
	<!-- Custom Theme JavaScript -->
	<script src="../js/startmin.js"></script>
</body>

</html>
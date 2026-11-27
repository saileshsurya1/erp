<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
?>
<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcentry.php <self page name>
# About Page: This page is used for lc add page.
# Creation By: Saheb sir <who created the page>
# Creation Date: 2021-08-02 <page creation date>
# Modification By: Sambit Kumar Pati <who recently modified this page>
# Modification Date: 2021-08-31 <page modification date>
# Linked Page(s): lcreqlist.php, get_project_lc.php ,  get_party.php,  get_podtls.php <pages name that link with this page>
# Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls <tables name that link with this page>
-->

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

/*if(isset($_POST['submit'])) // Add query
{  
	$org = $_POST['org'];
	$perpose = $_POST['perpose'];
	$party = $_POST['party'];
	$pr_id = $_POST['pr_id'];
	$esd = date('Y-m-d',strtotime($_POST['esd']));
	$eed = date('Y-m-d',strtotime($_POST['eed']));
	$cday = $_POST['cday'];
	$descpp = $_POST['descpp'];
	$prrecd=mysqli_query($con,"SELECT lcrno from `fin_lcr` where status='1' ORDER BY `id` DESC limit 1");
	$cntrd=mysqli_num_rows($prrecd);
	if($cntrd>0)
	{
		$rqnodata=mysqli_fetch_object($prrecd);
		$pr_reqno = $rqnodata->lcrno;
		$get=explode("-",$pr_reqno);
		$incr=$get[1]+1;
		$str='LCR-';
		$str.=$incr;
		$lcrnumber=$str;
	}
	else{
		$lcrnumber='LCR-1';
	}
	$query = mysqli_query($con,"INSERT INTO `fin_lcr`(org,purpose,lcrno,lcrdt,party,pr_id,cday,esd,eed,descpp,enter_by,dt,created_by,created_on) VALUES ('$org', '$perpose', '$lcrnumber', '$todaydate', '$party','$pr_id', '$cday', '$esd', '$eed', '$descpp', '$empid', '$todaydate','$created_by','$current_date')") or die(mysqli_error($con));

	$lid = mysqli_insert_id($con);
	$txtq = count($_POST['txt']);
	$insertsql=mysqli_query($con,"INSERT INTO fin_lcr_req_aprv (lc_rq_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$lid','0','0','$created_by','$descpp','$current_date')");
	for ($j = 0; $j < $txtq ; $j++) {
		if(isset($_POST['txt'][$j])){
			$txt = $_POST['txt'][$j];
		}else{
			$txt = '';    //
		}  
		$queryq1 = "INSERT INTO `fin_lcr_other_terms` (lcr_id,txt) VALUES ('$lid','$txt')";
		$sql1 = mysqli_query($con , $queryq1) or die(mysqli_error($con));
	}
	$po_no = count($_POST['pono']);   
	// 
	for ($i = 0; $i < $po_no ; $i++) {
		if(isset($_POST['pono'][$i])){ $pono = $_POST['pono'][$i]; }else{ $pono = 0; }
		if(isset($_POST['amnt'][$i])){ $amnt = $_POST['amnt'][$i]; }else{ $amnt = 0; }
		$queryq = "INSERT INTO `fin_lcr_po_dtls`(lcr_id,po_no,amnt) VALUES ('$lid','$pono','$amnt')";
		$sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
	}
	if($query){
		$msg="LCR Submitted Successfully  ...";
		$party_fetchs = mysqli_query($con, "SELECT `supplier_name` FROM prj_supplier WHERE id='$party'");
		$party_data=mysqli_fetch_object($party_fetchs);
		$proj_fetchs = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE id='$pr_id'");
		$proj_data=mysqli_fetch_object($proj_fetchs);
		
      	$notmsg = "Rs.". $_POST['amntt'] . " LC Request no. " . $lcrnumber. " for " . $party_data->supplier_name . " of " . $proj_data->pname.  " is pending for first stage approval";
		sendWfnotification($con,$notmsg,$lid,"LC Request",$lcrnumber,$_POST['amntt'],"82","finance/LC_Processing/lcreqlist.php",$created_by);
	}
}*/

if (isset($_POST['submit'])) // Add query
{
	$org = mysqli_real_escape_string($con, $_POST['org']);
	$perpose = mysqli_real_escape_string($con, $_POST['perpose']);
	$party = mysqli_real_escape_string($con, $_POST['party']);
	$pr_id = mysqli_real_escape_string($con, $_POST['pr_id']);
	$spr_id = mysqli_real_escape_string($con, $_POST['spr_id']);
	$esd = date('Y-m-d', strtotime(mysqli_real_escape_string($con, $_POST['esd'])));
	$eed = date('Y-m-d', strtotime(mysqli_real_escape_string($con, $_POST['eed'])));
	$cday = mysqli_real_escape_string($con, $_POST['cday']);
	$descpp = mysqli_real_escape_string($con, $_POST['descpp']);
	$prrecd = mysqli_query($con, "SELECT lcrno from `fin_lcr` where status='1' ORDER BY `id` DESC limit 1");
	$cntrd = mysqli_num_rows($prrecd);
	if ($cntrd > 0) {
		$rqnodata = mysqli_fetch_object($prrecd);
		$pr_reqno = $rqnodata->lcrno;
		$get = explode("-", $pr_reqno);
		$incr = $get[1] + 1;
		$str = 'LCR-';
		$str .= $incr;
		$lcrnumber = $str;
	} else {
		$lcrnumber = 'LCR-1';
	}
	$po_no = count($_POST['pono']);
	if ($po_no > 0) {
		$query = mysqli_query($con, "INSERT INTO `fin_lcr`(org,purpose,lcrno,lcrdt,party,pr_id,spr_id,cday,esd,eed,descpp,enter_by,dt,created_by,created_on) VALUES ('$org', '$perpose', '$lcrnumber', '$todaydate', '$party','$pr_id','$spr_id', '$cday', '$esd', '$eed', '$descpp', '$empid', '$todaydate','$created_by','$current_date')") or die(mysqli_error($con));

		$lid = mysqli_insert_id($con);
		$txtq = count($_POST['txt']);
		$insertsql = mysqli_query($con, "INSERT INTO fin_lcr_req_aprv (lc_rq_id,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$lid','0','$created_by','$descpp','$current_date')");
		for ($j = 0; $j < $txtq; $j++) {
			if (isset($_POST['txt'][$j])) {
				$txt =  mysqli_real_escape_string($con, $_POST['txt'][$j]);
			} else {
				$txt = '';    //
			}
			$queryq1 = "INSERT INTO `fin_lcr_other_terms` (lcr_id,txt) VALUES ('$lid','$txt')";
			$sql1 = mysqli_query($con, $queryq1) or die(mysqli_error($con));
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
			$queryq = "INSERT INTO `fin_lcr_po_dtls`(lcr_id,po_no,amnt) VALUES ('$lid','$pono','$amnt')";
			$sql = mysqli_query($con, $queryq) or die(mysqli_error($con));
		}
		if ($query) {
			$msg = "LCR Submitted Successfully  ...";
			if($perpose == "Supplier"){
    			$party_fetchs = mysqli_query($con, "SELECT `supplier_name` AS partyname FROM prj_supplier WHERE id='$party'");
    			$party_data = mysqli_fetch_object($party_fetchs);
			}else if($perpose == "Vendor"){
    			$party_fetchs = mysqli_query($con, "SELECT `vendor_name` AS partyname FROM prj_vendor WHERE id='$party'");
    			$party_data = mysqli_fetch_object($party_fetchs);
			}
			$proj_fetchs = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE id='$pr_id'");
			$proj_data = mysqli_fetch_object($proj_fetchs);

			$notmsg = "Rs." . $_POST['amntt'] . " LC Request no. " . $lcrnumber . " for " . $party_data->partyname . " of " . $proj_data->pname .  " is pending for first stage approval";
			sendWfnotification($con, $notmsg, $lid, "LC Request", $lcrnumber, $_POST['amntt'], "82", "finance/LC_Processing/lcreqlist.php", $created_by);
			echo "<script>
                    window.location.href = 'lcreqlist.php';
            </script>";
		}
	} else {
		$msg = "A Purchase Order (PO) is required for an LC request.!";
	}
}

/*if(isset($_POST['update'])) // Add query
{  
	$id=$_GET['id'];
	$org = $_POST['org'];
	$perpose = $_POST['perpose'];
	$party = $_POST['party'];
	$pr_id = $_POST['pr_id'];
	$esd = date('Y-m-d',strtotime($_POST['esd']));
	$eed = date('Y-m-d',strtotime($_POST['eed']));
	$cday = $_POST['cday'];
	$descpp = $_POST['descpp'];

	$query = mysqli_query($con,"UPDATE `fin_lcr` SET org ='$org',purpose ='$perpose',  party ='$party', pr_id = '$pr_id', cday ='$cday' ,esd='$esd' ,eed ='$eed',descpp='$descpp',aprv_status='0' WHERE id='$id' ") or die(mysqli_error($con));
	$qwertyqry = mysqli_query($con,"DELETE FROM `fin_lcr_other_terms` WHERE lcr_id='$id' ") or die(mysqli_error($con));
	$qwertyqry = mysqli_query($con,"DELETE FROM `fin_lcr_po_dtls` WHERE lcr_id='$id' ") or die(mysqli_error($con));

	$txtq = count($_POST['txt']);

	for ($j = 0; $j < $txtq ; $j++) {
		if(isset($_POST['txt'][$j])){
			$txt = $_POST['txt'][$j];
		}else{
			$txt = '';    //
		}
		$queryq1 = "INSERT INTO `fin_lcr_other_terms` (lcr_id,txt) VALUES ('$id','$txt')";
		$sql1 = mysqli_query($con , $queryq1) or die(mysqli_error($con));
	}
	$po_no = count($_POST['pono']);
	for ($i = 0; $i < $po_no ; $i++) {
		if(isset($_POST['pono'][$i])){ $pono = $_POST['pono'][$i]; }else{ $pono = 0; }
		if(isset($_POST['amnt'][$i])){ $amnt = $_POST['amnt'][$i]; }else{ $amnt = 0; }
		$queryq = "INSERT INTO `fin_lcr_po_dtls`(lcr_id,po_no,amnt) VALUES ('$id','$pono','$amnt')";
		$sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
	}
	if($query){ 
		$msg="LCR Updated Successfully  .....";

		$party_fetchs = mysqli_query($con, "SELECT `supplier_name` FROM prj_supplier WHERE id='$party'");
		$party_data=mysqli_fetch_object($party_fetchs);
		$proj_fetchs = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE id='$pr_id'");
		$proj_data=mysqli_fetch_object($proj_fetchs);
		
      	$notmsg = "Rs.". $_POST['amntt'] . " LC Request no. " . $lcrnumber. " for " . $party_data->supplier_name . " of " . $proj_data->pname.  "rechecked request is pending for first stage approval";
		sendWfnotification($con,$notmsg,$id,"LC Request",$lcrnumber,$_POST['amntt'],"82","finance/LC_Processing/lcreqlist.php",$created_by);
	}
}*/
if (isset($_POST['update'])) // Add query
{
	$id = $_GET['id'];
	$org = $_POST['org'];
	$perpose = $_POST['perpose'];
	$party = $_POST['party'];
	$pr_id = $_POST['pr_id'];
	$spr_id = $_POST['spr_id'];
	$esd = date('Y-m-d', strtotime($_POST['esd']));
	$eed = date('Y-m-d', strtotime($_POST['eed']));
	$cday = $_POST['cday'];
	$descpp = $_POST['descpp'];
	$po_no = count($_POST['pono']);
	if ($po_no > 0) {
		$query = mysqli_query($con, "UPDATE `fin_lcr` SET org ='$org',purpose ='$perpose',  party ='$party', pr_id = '$pr_id', spr_id = '$spr_id', cday ='$cday' ,esd='$esd' ,eed ='$eed',descpp='$descpp',aprv_status='0' WHERE id='$id' ") or die(mysqli_error($con));
		$qwertyqry = mysqli_query($con, "DELETE FROM `fin_lcr_other_terms` WHERE lcr_id='$id' ") or die(mysqli_error($con));
		$qwertyqry = mysqli_query($con, "DELETE FROM `fin_lcr_po_dtls` WHERE lcr_id='$id' ") or die(mysqli_error($con));

		$insertsql = mysqli_query($con, "INSERT INTO fin_lcr_req_aprv (lc_rq_id,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$id','0','$created_by','$descpp','$current_date')") or die(mysqli_error($con));

		$txtq = count($_POST['txt']);

		for ($j = 0; $j < $txtq; $j++) {
			if (isset($_POST['txt'][$j])) {
				$txt = $_POST['txt'][$j];
			} else {
				$txt = '';    //
			}
			$queryq1 = "INSERT INTO `fin_lcr_other_terms` (lcr_id,txt) VALUES ('$id','$txt')";
			$sql1 = mysqli_query($con, $queryq1) or die(mysqli_error($con));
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
			$queryq = "INSERT INTO `fin_lcr_po_dtls`(lcr_id,po_no,amnt) VALUES ('$id','$pono','$amnt')";
			$sql = mysqli_query($con, $queryq) or die(mysqli_error($con));
		}
		if ($query) {
			$msg = "LCR Updated Successfully  .....";

			if($perpose == "Supplier"){
    			$party_fetchs = mysqli_query($con, "SELECT `supplier_name` AS partyname FROM prj_supplier WHERE id='$party'");
    			$party_data = mysqli_fetch_object($party_fetchs);
			}else if($perpose == "Vendor"){
    			$party_fetchs = mysqli_query($con, "SELECT `vendor_name` AS partyname FROM prj_vendor WHERE id='$party'");
    			$party_data = mysqli_fetch_object($party_fetchs);
			}
			$proj_fetchs = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE id='$pr_id'");
			$proj_data = mysqli_fetch_object($proj_fetchs);

			$notmsg = "Rs." . $_POST['amntt'] . " LC Request no. " . $lcrnumber . " for " . $party_data->partyname . " of " . $proj_data->pname .  "rechecked request is pending for first stage approval";
			sendWfnotification($con, $notmsg, $id, "LC Request", $lcrnumber, $_POST['amntt'], "82", "finance/LC_Processing/lcreqlist.php", $created_by);
		}
	} else {
		$msg = "A Purchase Order (PO) is required for an LC request.!";
	}
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>LCR No. Entry : Suryam Group</title>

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

	<!-- jQuery -->
	<script src="../../js/jquery.min.js"></script>
	<!-- Bootstrap Core JavaScript -->
	<script src="../../js/bootstrap.min.js"></script>
	<script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
	<!-- DATETIMEPICKER CDNs -->
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
	<!-- DATETIMEPICKER CDNs -->

	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

	<link rel="shortcut icon" href="images/favicon.png" />

	<style>
		label {
			text-align: center;
		}
	</style>

	<!-- Calendar -->
	<script type="text/javascript" src="../../calendar/datepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css" />
	<!-- //Calendar -->

	<!--Clock-->
	<script src="../../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->
	<script>
		$(document).ready(function() {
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
		function isNumberKey(evt) {
			var charCode = (evt.which) ? evt.which : evt.keyCode
			return !(charCode > 31 && (charCode < 48 || charCode > 57));
		}

		$(function() {
			$('#esd').datetimepicker({
				format: 'DD-MM-YYYY'
			});
			$('#eed').datetimepicker({
				format: 'DD-MM-YYYY'
			});
		});
	</script>

	<style>
		.glyphicon {
			line-height: 0 !important;
		}
	</style>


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
			<section class="top-sec">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12">
						<h4 class="page-header alert-success p-3">LC Request No. Entry</h4>
					</div>
					<!-- /.col-lg-12 -->
				</div>
				<div class="row">
					<div class="col-lg-12 col-md-12">
						<a href="lcreqlist.php" class="btn btn-warning btn-xs float-right">Back to List</a>
					</div>
				</div>

				<div class="row">
					<!-- Body Starts Here -->
					<!-- <span style="float:right;">
                     <button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
                     </span> -->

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

						<div class="form-group col-md-12">
							<div class="col-lg-4 p-0">
								<div class="form-group col-md-12">
									<label for="org">Organization</label>
									<select name="org" id="org" class="form-control">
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
						</div>
						<div class="col-lg-12">

							<div class="col-lg-3">
								<div class="form-group">
									<label for="perpose">Purpose</label>
									<select name="perpose" id="perpose" class="form-control">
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
							<div class="col-lg-3">
								<div class="form-group">
									<label for="vendnm">Party</label>
									<div id="loadparty">
										<select name="party" id="party" class="form-control" >
											<option value="">Select Party</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
									<div id="loadproj">
										<select name="pr_id" id="pr_id" class="form-control" >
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
							<div class="col-lg-3">
								<div class="form-group">
									<label for="spr_id">Sub Project Name</label>
									<div id="loadsproj">
										<select name="spr_id" id="spr_id" class="form-control">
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
							<div class="col-lg-3">
								<div class="form-group">
									<label for="cday">Credit Days</label>
									<input type="text" name="cday" id="cday" class="form-control" value="<?php
																											if (isset($_GET['id'])) {
																												echo $fetcheddata->cday;
																											} ?>" placeholder="Enter only numbers ...." autocomplete="off" onkeypress="return isNumberKey(event);">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="esd">From Date</label>
									<input type="text" name="esd" id="esd" value="<?php
																					if (isset($_GET['id'])) {
																						$sdt = $fetcheddata->esd;
																						$sDate = date("d-m-Y", strtotime($sdt));
																						echo $sDate;
																					} ?>" class="form-control">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="eed">Expiry Date</label>
									<input type="text" name="eed" id="eed" value="<?php
																					if (isset($_GET['id'])) {
																						$sdt = $fetcheddata->eed;
																						$sDate = date("d-m-Y", strtotime($sdt));
																						echo $sDate;
																					} ?>" class="form-control">
								</div>
							</div>
						</div>
						<div class="col-lg-12 col-md-12 p-2" style="background-color: #ebe7e7;">
							<div id="podtl">
								<div class="col-lg-3">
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
											<div class="col-lg-12 ">
												<div class="col-lg-3">
													<div class="form-group">
                                                        <select name="pono[]" id="pono<?= $x; ?>" class="form-control" required onchange="get_PO_amount(<?= $x; ?>, this.value);">
                                                            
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
								<div class="col-lg-2">
									<div class="form-group">
										<button class="btn btn-primary btn-xs add_field_buttons">+</button>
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
					<!-- //Body Ends Here -->
				</div>
				<!-- /.row -->
			</section>
		</div>
		<!-- /#page-wrapper -->
		<?php require_once('../../footer.php'); ?>
	</div>
	<!-- /#wrapper -->

	<!-- Metis Menu Plugin JavaScript -->
	<script src="../../js/metisMenu.min.js"></script>

	<!-- Custom Theme JavaScript -->
	<script src="../../js/startmin.js"></script>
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
			// party pr_id cday esd eed
			$("#submit").click(function() {

				var org = $("#org").val();
				var perpose = $("#perpose").val();
				var party = $("#party").val();
				var pr_id = $("#pr_id").val();
				var dtt = $("#dtt").val();
				var vendnm = $("#vendnm").val();
				var jobordr = $("#jobordr").val();
				var billstate = $("#billstate").val();
				var cday = $("#cday").val();
				var esd = $("#esd").val();
				var eed = $("#eed").val();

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
				} else {
					return true;
				}

			});


			$("#add_field_button").click(function() {

				error = 0;

				$('select[name="pono[]"]').each(function() {
					// alert($(this).val());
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
        
        });


        // PROJECT CHANGE
        $(document).on('change', '#pr_id', function () {
        
            $('#spr_id').html('<option value="">Select Sub Project</option>');
        
            $('.input_fields_wrap').remove();
            $('#amntt').val('0.00');
        
            getsubPrj();
        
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
                'ajax_LC_Processing/get_party.php?perpose=' +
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
        
                url: "ajax_LC_Processing/get_project_lc.php",
        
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
        
                url: "ajax_LC_Processing/get_subproject_lc.php",
        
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
			// alert();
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
					url: "ajax_LC_Processing/get_podtls.php",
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
						// alert(this.data);return false;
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
					url: "ajax_LC_Processing/get_amount.php",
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
</body>

</html>
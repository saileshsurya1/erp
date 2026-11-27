<?php
require_once('../auth.php');
require_once('../config.php');
include('../workflownotif.php');
include "dbFun.php";
$db = new Dbfun($con);
//======================================================================================
# Module Name: Achievement Module
# Page Name: add_target.php
# About Page: This page is used by management team for Adding Targets.
# Creation By: Sreedhar
# Creation Date: 2023-04-05
# Modification By: Sandeep Kumar Jena
# Modification Date: 2023-04-08
# Linked Page(s): target_list.php
# Database Tables: target, target_dtls
//======================================================================================

if (isset($_POST['submit'])) {
	//echo"<pre>";print_r($_POST);echo"</pre>";exit();
	$createdby = $_SESSION['ERP_SESS_ID'];
	$my_date = date("Y-m-d H:i:s");
	$tablename = "target";
	$tablename2 = "target_dtls";
	$tablename3 = "target_totals";
	$tablename4 = " target_apprv_totals";

	$allpost['emp_type'] = $emploc = $_POST['emploc'];
	$allpost['tar_cat'] = $tcategory = $_POST['tcategory'];
	$allpost['emp_id'] = $_POST['empname'];
	$allpost['ofc_id'] = $_POST['ofname'];
	$allpost['grade_id'] = $_POST['grade'];
	$allpost['supervisor'] = json_encode($_POST['supv']);
	$allpost['cost_cat'] = $_POST['cct'];
	$allpost['cost_cent'] = $_POST['cc'];
	$allpost['func'] = $_POST['fn'];
	$allpost['vert'] = $_POST['ver'];
	$allpost['bu'] = $_POST['bu'];
	$allpost['skill'] = $_POST['skill'];
	$allpost['wrk_sft'] = $_POST['wksfid'];
	$sft_st_time = $_POST['sfsttime'];
	$sft_st_time = date("H:i:s", strtotime($sft_st_time));
	$sft_end_time = $_POST['sfentime'];
	$sft_end_time =  date("H:i:s", strtotime($sft_end_time));
	$allpost['sft_st_time'] =$sft_st_time;
	$allpost['sft_end_time'] =$sft_end_time;
	$allpost['fin_resp'] = $_POST['fres'];
	$allpost['travel'] = $_POST['travel'];
	$allpost['zone'] = $_POST['zone'];
	$allpost['state'] = $_POST['state'];
	$allpost['district'] = $_POST['district'];
	$allpost['total_weight_phy'] = $_POST['p_waightage'];
	$allpost['total_weight_fin'] = $_POST['f_waightage'];
	$allpost['created_by'] = $createdby;
	$allpost['created'] = $my_date;

	$addrecord = $db->addRecordtoDatabase($allpost, $tablename);
	// echo"<pre>";print_r($allpost);echo"</pre>";
	if ($addrecord) {
		if (isset($_POST['p_tqua']) && $_POST['p_tqua'][0] != "") {
			$p_tqua = $_POST['p_tqua'];
			$dtlpost = array();
			$totqnty = 0;
			foreach ($p_tqua as $key => $ptqua) {
				$dtlpost['tar_id'] = $addrecord;
				$dtlpost['cat'] = 1;
				$dtlpost['descptn'] = mysqli_real_escape_string($con, $_POST['p_tdesc'][$key]);
				$dtlpost['qnty'] = $ptqua;
				$totqnty += $_POST['p_tqua'][$key];
				$dtlpost['uom'] = $_POST['p_uom'][$key];
				$dtlpost['frequency'] = $_POST['p_freq'][$key];
				$start_time= $_POST['p_tstd'][$key];
				$end_time= $_POST['p_tend'][$key];
				$start_time=  date("Y-m-d H:i:s",strtotime($start_time));
				$end_time= date("Y-m-d H:i:s",strtotime($end_time));
				$dtlpost['start_time'] = $start_time;
				$dtlpost['end_time'] = $end_time;
				$dtlpost['weight_cent'] = $_POST['p_weig'][$key];
				$adddtlrecord = $db->addRecordtoDatabase($dtlpost, $tablename2);
				// echo"<pre>";print_r($dtlpost);echo"</pre>";
			}
		}
		if (isset($_POST['f_tamount']) && $_POST['f_tamount'][0] != "") {
			$f_tamount = $_POST['f_tamount'];
			$dtlpost = array();
			$totamnt = 0;
			foreach ($f_tamount as $key => $ftamount) {
				$dtlpost['tar_id'] = $addrecord;
				$dtlpost['cat'] = 2;
				$dtlpost['descptn'] = mysqli_real_escape_string($con,$_POST['f_tdesc'][$key]);
				$dtlpost['amnt'] = $ftamount;
				$totamnt += $_POST['f_tamount'][$key];
				$dtlpost['frequency'] = $_POST['f_freq'][$key];
				$start_time= $_POST['f_tstd'][$key];
				$end_time= $_POST['f_tend'][$key];
				$start_time= date("Y-m-d H:i:s",strtotime($start_time));
				$end_time= date("Y-m-d H:i:s",strtotime($end_time));
				$dtlpost['start_time'] = $start_time;
				$dtlpost['end_time'] = $end_time;
				$dtlpost['weight_cent'] = $_POST['f_weig'][$key];
				$adddtlrecord = $db->addRecordtoDatabase($dtlpost, $tablename2);
				
				// echo"<pre>";print_r($dtlpost);echo"</pre>";
			}
		}
		if (isset($_POST['time_wh']) && $_POST['time_wh'][0] != "") {
			//echo'<script>alert("dkfkdf");</script>';
			$time_wh = $_POST['time_wh'];
			$dtlpost = array();
			$tottat = 0;
			foreach ($time_wh as $key => $timewh) {
				$dtlpost['tar_id'] = $addrecord;
				$dtlpost['cat'] = 3;
				$dtlpost['descptn'] = mysqli_real_escape_string($con, $_POST['time_tdesc'][$key]);
				$dtlpost['work_head'] = $timewh;
				$dtlpost['tat'] = $_POST['time_tat'][$key];
				$tottat += $_POST['time_tat'][$key];
				$dtlpost['uom'] = $_POST['time_uom'][$key];
				$start_time = $_POST['time_tstd'][$key];
				$start_time = date("Y-m-d H:i:s",strtotime($start_time));
				$dtlpost['start_time'] =$start_time;
				$dtlpost['weight_cent'] = $_POST['time_weig'][$key];

				$adddtlrecord = $db->addRecordtoDatabase($dtlpost, $tablename2);
				// echo"<pre>";print_r($dtlpost);echo"</pre>";
			}
		}

		//=======total========
		if ($adddtlrecord) {
			$alltotpost['tar_id'] = $addrecord;
			if (isset($_POST['p_waightage'])) $alltotpost['phy_tar_wt_cent'] = $_POST['p_waightage'];
			if (isset($_POST['f_waightage'])) $alltotpost['fin_tar_wt_cent'] = $_POST['f_waightage'];
			if (isset($_POST['time_total_wi'])) $alltotpost['tl_tar_wt_cent'] = $_POST['time_total_wi'];
			$alltotpost['tar_qty'] = $totqnty;
			$alltotpost['tar_amnt'] = $totamnt;
			$alltotpost['tar_tat'] = $tottat;
			$addtotrecord1 = $db->addRecordtoDatabase($alltotpost, $tablename4);
			$addtotrecord = $db->addRecordtoDatabase($alltotpost, $tablename3);
		}
		//=======total========

		if ($addtotrecord) {
			$tar_no = "T" . date('y') . str_pad($addrecord, 6, "0", STR_PAD_LEFT);
			$updatepost['tar_no'] = $tar_no;
			$updaterecord = $db->updaterecord($updatepost, $tablename, "id=$addrecord");
		}
		if ($updaterecord) {
			//=========Work Flow Notification============
			$lastInsertId = mysqli_insert_id($con);
			$created_on = date('d-m-Y H:i:s');
			$page_url = "achievement/target_dtls.php?id=$addrecord";
			$type_name = "Target";
			$msg = $type_name . " is Pending for  Approval";
			$rp_persons = $_POST['supv'];
			foreach ($rp_persons as $rp_person) {
				$rp_person_id = $rp_person;
			}
			if ($result) {
				$rp_person = $rp_person_id;
			}
			$empid = $_POST['empname'];
			$apprv_id = $rp_person; //reporting person id
			saveNotice($con, $lastInsertId, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
			//=========Work Flow Notification============
			echo "<script>alert('Target Submitted Successfully.');window.location.replace('target_list.php');</script>";
			exit();
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Achievement : Suryam Group</title>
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

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
	  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
	  <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
	  <![endif]-->
	<!-- jQuery -->
	<script src="../js/jquery.min.js"></script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<!-- Bootstrap Core JavaScript -->
	<script src="../js/bootstrap.min.js"></script>
	<!-- DATETIMEPICKER CDNs -->
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

	<!-- DATETIMEPICKER CDNs -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
	<link rel="shortcut icon" href="images/favicon.png" />

	<!-- Calendar -->
	<script type="text/javascript" src="../calendar/datepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
	<!-- //Calendar -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
	<!--Clock-->
	<script src="../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->

	<!-- date time picker -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
	<!-- date time picker -->


	<!-- select2 -->
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
	<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<!-- select2 -->



	<!-- panels -->

	<!-- panels -->

	<style type="text/css">
		.form-control {
			padding: 5px 5px;
		}

		.panel-default {
			margin: 8px 14px 8px 14px;
		}
	</style>

	<script>
		$(document).ready(function() {
			startclock();
		});
	</script>

	<script>
		$(document).ready(function() {
			$('#empid').on('change', function() {
				var empID = $(this).val();
				//alert(empID);            
				if (empID != '') {
					$.ajax({
						url: 'target_utility.php',
						dataType: 'html',
						data: {
							action: 'getempdata',
							empID: empID,
						},
						type: 'POST',
						success: function(res) {
							var po = "";
							var desg = "";
							var dept = "";
							var cloc = "";
							var supv = "";
							var jsonData = JSON.parse(res);
							desg = jsonData.designation;
							po = jsonData.position;
							supv = jsonData.fullname;
							dept = jsonData.dept_name;
							cloc = jsonData.lname;
							rep_id = jsonData.rep_id;
							rep_name = jsonData.rep_name;
							$('#poid').val(po);
							$('#desgid').val(desg);
							$('#dptid').val(dept);
							$('#clocid').val(cloc);
							$('#supv').empty();
							var option = $('<option>').val(rep_id).text(rep_name);
							$('#supv').append(option);

						}
					});
				} else {
					//$('#desgid').html('<option value="">Select  desgid</option>');
					$('#poid').val("");
					$('#desgid').val("");
					$('#dptid').val("");
					$('#clocid').val("");
				}
			});
		});
	</script>


	<script>
		function change_status(val) {
			var loc = val;

			if (loc == 1) {
				$('#ofblock').css('display', 'block');
				$('#ofloc').html("Office Employee Target Details:-");
				$("#ofidtitle").text("Office Name");

			} else if (loc == 2) {
				$('#ofblock').css('display', 'block');
				$('#ofloc').html("Site Employee Target Details:-");
				$("#ofidtitle").text("Project Name");
			} else if (loc == 3) {
				$('#ofblock').css('display', 'block');
				$('#ofloc').html("Factory Employee Target Details:-");
				$("#ofidtitle").text("Factory Name");
			} else {
				$('#ofblock').css('display', 'none')

			}

			$.ajax({
				url: "target_utility.php",
				type: "POST",
				data: {
					action: "getemplist",
					loc: loc
				},
				success: function(res) {
					//$("#empselect").html(res);
					$("#empid").html(res);
					$('#poid').val("");
					$('#desgid').val("");
					$('#dptid').val("");
					$('#clocid').val("");
				}
			});

			$.ajax({
				url: "target_utility.php",
				type: "POST",
				data: {
					action: "getofcprojlist",
					loc: loc
				},
				success: function(res) {
					$("#ofid").html(res);
				}
			});
		}

		function getstate(zoneid) {
			$.ajax({
				url: "target_utility.php",
				type: "POST",
				data: {
					action: "getzonestate",
					zone_id: zoneid
				},
				success: function(res) {
					$("#stateid").html(res);
				}
			});
		}

		function getdistrict(stateid) {
			$.ajax({
				url: "target_utility.php",
				type: "POST",
				data: {
					action: "getdistrictbystateid",
					stateid: stateid
				},
				success: function(res) {
					$("#distid").html(res);
				}
			});
		}




		function category(value) {
			var cat = value;


			if (cat == 1) {
				$('#p_waightage_box').css('display', 'block');
				$('#physicalblock').css('display', 'block');
				$('#Financialblock').css('display', 'none');
				$('#timelineblock').css('display', 'none');
				$('.sub').css('display', 'block');
				$("#all_cat_wai_box").css('display', 'none');


			} else if (cat == 2) {
				$('#f_waightage_box').css('display', 'block');
				$('#Financialblock').css('display', 'block');
				$('#physicalblock').css('display', 'none');
				$('#timelineblock').css('display', 'none');
				$('.sub').css('display', 'block');
				$("#all_cat_wai_box").css('display', 'none');

			} else if (cat == 3) {
				$('#time_total_box').css('display', 'block');
				$('#timelineblock').css('display', 'block');
				$('#Financialblock').css('display', 'none');
				$('#physicalblock').css('display', 'none');
				$('.sub').css('display', 'block');
				$("#all_cat_wai_box").css('display', 'none');

			} else if (cat == 4) {
				$("#all_cat_wai_box").css('display', 'block');
				$('#Financialblock').css('display', 'block');
				$('#physicalblock').css('display', 'block');
				$('#timelineblock').css('display', 'block');
				$('.sub').css('display', 'block');

				$('#p_waightage_box').css('display', 'none');
				$('#f_waightage_box').css('display', 'none');
				$('#time_total_box').css('display', 'none');



			} else {
				$('#timelineblock').css('display', 'none');
				$('#Financialblock').css('display', 'none');
				$('#physicalblock').css('display', 'none');
				$('.sub').css('display', 'none');
				$("#all_cat_wai_box").css('display', 'none');
			}

			$.ajax({
				url: "target_utility.php",
				type: "POST",
				data: {
					action: "getPhysicalUom",
					cat: 1
				},
				success: function(res) {
					$("#uomid").html(res);
				}
			});
			$.ajax({
				url: "target_utility.php",
				type: "POST",
				data: {
					action: "getTimelineUom",
					cat: 3
				},
				success: function(res) {
					$("#time_uomid").html(res);
				}
			});
		}
	</script>


	<style>
		#ofblock {
			display: none;
		}

		#physicalblock {
			display: none;
		}

		#Financialblock {
			display: none;
		}

		#timelineblock {
			display: none;
		}

		.sub {
			display: none;
		}

		#all_cat_wai_box {
			display: none;
		}

		input:invalid {
			border: 28px solid red;
			background-color: #ffe6e6;
		}

		.panel-default {
			box-shadow: 0px 0px 1.5px 0px black;
		}
	</style>
</head>

<body>
	<div id="wrapper">
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
			<?php require_once('../header.php'); // include Header Portion 
			?>
			<?php require_once('../menu.php'); ?>
		</nav>
		<div id="page-wrapper">
			<section class="top-sec">
				<div class="row pt-2">
					<div class="col-lg-10">
						<h4 class="float-left"><b>Add Target</b></h4>
					</div>
					<div class="col-lg-2">
						<a class="btn btn-primary float-right" href="target_list.php">Target List</a>
					</div>
				</div><!-- /.row -->
				<div class="row">
					<form action="" name="form" method="POST" class="forms-sample" onsubmit="return valid()">

						<fieldset>
							<div class="row">
								<div class="panel-default">
									<div class="panel-body" style="background-color:#bce8f1;">
										<div class="row">
											<div class="col-lg-12">

												<div class="form-group">
													<div class="col-lg-2"><label for="emploc">Employee Location</label>
														<select name="emploc" id="emloid" class="form-control" onchange="change_status(this.value);">
															<option selected value="">Select Employee Location</option>
															<option value="1">Office</option>
															<option value="2">Site</option>
															<option value="3">Factory</option>

														</select>
													</div>
													<div class="col-lg-2">
														<label for="tcategory">Target Category</label>
														<select name="tcategory" onchange="category(this.value);" id="tcid" class="form-control">
															<option selected value="">Select Target Category</option>
															<option value="1">Physical</option>
															<option value="2">Financial</option>
															<option value="3">Timeline</option>
															<option value="4">All</option>
														</select>
													</div>
												</div>
											</div>

										</div>
									</div>
								</div>
						</fieldset>

						<fieldset>
							<div class="row" id="ofblock">
								<div class="panel panel-default">
									<div class="panel-heading" style="background-color:#eafbd3;padding:5px 0 5px 15px;">
										<h4 id="ofloc"></h4>
									</div>
									<div class="panel-body" style="background-color:#fafff4">
										<div class="row">

											<div class="col-lg-12 ">
												<div class="form-group">
													<div class="col-lg-2 " id="empselect">
														<div class="form-group">
															<label for="empid" id="emp">Employee Name</label>
															<select name="empname" id="empid" class="form-control select2 empclass" aria-describedby="basic-addon1" data-toggle="tooltip">
																<option value="">Select Employee</option>
																<?php
																$sql = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND id>0 ORDER BY fullname ASC";
																$result = mysqli_query($con, $sql);

																while ($row = mysqli_fetch_object($result)) {
																	echo '<option value="' . $row->id . '">' . $row->fullname . '</option>';
																}
																?>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="ofid" id="ofidtitle"></label>
															<select name="ofname" id="ofid" class="form-control">
																<option value="" selected>Select Office </option>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="designation">Designation</label>
															<input type="text" name="desgname" id="desgid" value="" class="form-control" readonly>

														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="position">Position</label>
															<input type="text" name="posi" id="poid" value="" class="form-control" readonly>
														</div>
													</div>

													<div class="col-lg-2">
														<div class="form-group">
															<label for="gid">Grade</label>
															<select name="grade" id="gid" class="form-control select2">
																<option value="">Select Grade</option>
																<?php $gradearray = $db->getAchMasterAllValues("target_mstr_grade");
																if ($gradearray && count($gradearray) > 0) {
																	foreach ($gradearray as $gradeid => $gradename) {
																?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																														}
																													} ?>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="department">Department</label>
															<input type="text" name="dept" class="form-control" id="dptid" value="" readonly>
														</div>
													</div>

													<!-- <div class="col-lg-2 after">
														<div class="form-group" style="margin-bottom:7px">

															<?php $sl = mysqli_query($con, "SELECT * FROM `target_mstr_setting` WHERE code='supervisor'");
															$result = mysqli_fetch_assoc($sl);
															$value = $result['value'];
															?>
															<label for="supvid"><?= 'L1:' . $value ?></label> <button type="button" class="btn btn-primary btn-xs" id="add-btn" style="white-space: nowrap;">+</button>
															<select name="supv[]" id="supv" class="form-control select2 supv">
																<option value="">Select</option>
																<?php
																$sql = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND id>0 ORDER BY fullname ASC";
																$result = mysqli_query($con, $sql);

																while ($row = mysqli_fetch_object($result)) {
																	echo '<option value="' . $row->id . '">' . $row->fullname . '</option>';
																}
																?> 
															</select>
														</div>
													</div> -->
													<div class="col-lg-2 after">
														<div class="form-group" style="margin-bottom:7px">

															<?php $sl = mysqli_query($con, "SELECT * FROM `target_mstr_setting` WHERE code='supervisor'");
															$result = mysqli_fetch_assoc($sl);
															$value = $result['value'];
															?>
															<label for="supvid"><?= 'L1:' . $value ?></label>
															<!-- <button type="button" class="btn btn-primary btn-xs" id="add-btn" style="white-space: nowrap;">+</button> -->
															<select name="supv[]" id="supv" class="form-control  supv" readonly>
																<option value=""></option>

															</select>
														</div>
													</div>

													<div class="col-lg-2 before">
														<div class="form-group">
															<label for="coid">Cost Category</label>
															<select name="cct" id="cctid" class="form-control">
																<option value="">Select</option>
																<?php $gradearray = $db->getAchMasterAllValues("target_mstr_category");
																if ($gradearray && count($gradearray) > 0) {
																	foreach ($gradearray as $gradeid => $gradename) {
																?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																														}
																													} ?>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="cc">Cost Center</label>
															<select name="cc" id="ccid" class="form-control">
																<option value="">Select</option>
																<?php $gradearray = $db->getAchMasterAllValues("target_mstr_center");
																if ($gradearray && count($gradearray) > 0) {
																	foreach ($gradearray as $gradeid => $gradename) {
																?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																														}
																													} ?>
															</select>
														</div>
													</div>

													<div class="col-lg-2">
														<div class="form-group">
															<label for="functin">Function</label>
															<select name="fn" id="fnid" class="form-control">
																<option value="" selected>Select</option>
																<?php $gradearray = $db->getAchMasterAllValues("target_mstr_function");
																if ($gradearray && count($gradearray) > 0) {
																	foreach ($gradearray as $gradeid => $gradename) {
																?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																														}
																													} ?>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="vertical">Vertical</label>
															<select name="ver" id="verid" class="form-control">
																<option value="" selected>Select vertical</option>
																<?php $gradearray = $db->getAchMasterAllValues("target_mstr_vertical");
																if ($gradearray && count($gradearray) > 0) {
																	foreach ($gradearray as $gradeid => $gradename) {
																?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																														}
																													} ?>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="bu">BU</label>
															<select name="bu" id="buid" class="form-control">
																<option value="" selected>Select</option>
																<?php $gradearray = $db->getAchMasterAllValues("target_mstr_businessunit");
																if ($gradearray && count($gradearray) > 0) {
																	foreach ($gradearray as $gradeid => $gradename) {
																?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																														}
																													} ?>
															</select>
														</div>
													</div>

													<div class="col-lg-2">
														<div class="form-group">
															<label for="skill">Skill</label>
															<select name="skill" id="skid" class="form-control">
																<option value="" selected>--Select--</option>
																<?php $gradearray = $db->getAchMasterAllValues("target_mstr_skill");
																if ($gradearray && count($gradearray) > 0) {
																	foreach ($gradearray as $gradeid => $gradename) {
																?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																														}
																													} ?>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="worksfit">Work Shift</label>
															<select name="wksfid" id="wksfid" class="form-control">
																<option value="" selected>--Select Work Shift--</option>
																<option value="1">Day</option>
																<option value="2">Both</option>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="sfsttime">Shift Start Time</label>
															<input type="text" name="sfsttime" class="form-control timepicker" onkeydown="return false" onpaste="return false" id="sttime">
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="sfendtime">Shift End Time</label>
															<input type="text" name="sfentime" class="form-control timepicker" onkeydown="return false" onpaste="return false" id="sfenid">
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="fires">Financial Responsibility</label>
															<select name="fres" id="fresid" class="form-control">
																<option value="" selected>--Select Res--</option>
																<option value="1">LOW</option>
																<option value="2">HIGH</option>
																<option value="3">MEDIUM</option>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="Travel">Travel</label>
															<select name="travel" id="trid" class="form-control">
																<option value="" selected>--Select travel--</option>
																<option value="1">STATIC</option>
																<option value="2">TRAVEL</option>
															</select>
														</div>
													</div>

													<div class="col-lg-2">
														<div class="form-group">
															<label for="cloc">Current Location</label>
															<input type="text" name="cloc" class="form-control" id="clocid" value="" readonly>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="zone">Zone</label>
															<select name="zone" id="znid" class="form-control select2" onchange="getstate(this.value)">
																<option value="">Select zone</option>
																<?php $gradearray = $db->getAchMasterAllValues("target_mstr_zone");
																if ($gradearray && count($gradearray) > 0) {
																	foreach ($gradearray as $gradeid => $gradename) {
																?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																														}
																													} ?>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="state">State</label>
															<select name="state" id="stateid" class="form-control select2" onchange="getdistrict(this.value)">
																<option value="">Select State</option>
															</select>
														</div>
													</div>
													<div class="col-lg-2">
														<div class="form-group">
															<label for="district">District</label>
															<select name="district" id="distid" class="form-control select2">
																<option value="">Select District</option>
															</select>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</fieldset>
						<!-- end of office locaiton type div block code -->
						<div class="row">
							<div class="col-lg-2" id="all_cat_wai_box" style="float:right;margin:3px 0px 0px 0px;">
								<div class="form-group" style="margin-bottom:0px;">
									<label for="tcategory">All category Weightage %</label>
									<input type="tel" id="all_cat_wai_id" class="form-control all_cat_wai" value="" readonly>
								</div>
							</div>
						</div>

						<!--  code for target Category for physical  -->
						<fieldset>
							<div class="row   clone-hear-phy " id="physicalblock">
								<div class="panel panel-default">
									<div class="panel-heading" style="background-color:#F3E2D7;padding:5px 0 5px 15px;">
										<h4 style="font-weight: ;">Physical Target For Employee:-</h4>
									</div>
									<div class="panel-body" style="background-color:#fff8f8">
										<div class="row">

											<div class="col-lg-12 " id="p_waightage_box">
												<div class="form-group">
													<div class="col-lg-12" style="background-color:#fff8f8;padding-left:90%">
														Total Weightage % <input type="tel" name="p_waightage" class="form-control" id="p_waightage_id" value="0" style="width:50px;margin:0 0 0 25px" readonly>
													</div>
												</div>
											</div>

											<div class="col-lg-12 row-to-clone-phy" id="">
												<div class="col-lg-3">
													<div class="form-group">
														<label for="Target">Target Description</label>
														<input type="text" id="tdesid" name="p_tdesc[]" class="form-control p_tdesc" placeholder="Enter hear">
													</div>
												</div>
												<div class="col-lg-1">
													<div class="form-group">
														<label for="targetq">Quantity</label>
														<input type="tel" id="tquaid" name="p_tqua[]" class="form-control p_tqua numeric_input" placeholder="Quantify">
													</div>
												</div>
												<div class="col-lg-1">
													<div class="form-group">
														<label for="uom">UOM</label>
														<select name="p_uom[]" id="uomid" class="form-control p_uom uom_list">
															<option value="">Select State</option>
														</select>
														</select>
													</div>
												</div>
												<div class="col-lg-1">
													<div class="form-group">
														<label for="freq">Frequency</label>
														<input type="tel" id="p_freq_id" name="p_freq[]" class="form-control p_freq numeric_input" placeholder="Frequency">
													</div>
												</div>
												<div class="col-lg-2">
													<div class="form-group">
														<label for="tstd">Target Start Date</label>
														<input type="text" id="p_tstd_id" name="p_tstd[]" class="form-control p_tstd datetimepicker" onkeydown="return false" onpaste="return false" oninput="return false">
													</div>
												</div>

												<div class="col-lg-2">
													<div class="form-group">
														<label for="tend">Target End Date</label>
														<input type="text" id="p_tend_id" name="p_tend[]" class="form-control p_tend datetimepicker" readonly onkeydown="return false" onpaste="return false" oninput="return false">
													</div>
												</div>
												<div class="col-lg-1">
													<div class="form-group">
														<label for="weig">Weightage</label>
														<input type="tel" id="weigid" name="p_weig[]" onkeyup="calculateSum()" class="form-control p_weig numeric_input" placeholder="in %">
													</div>
												</div>
												<div class="col-lg-1 adding_remove_btn_phy">
													<div class="form-group">
														<button type="button" class="btn btn-primary btn-xs clone-field-phy" style="margin-top:25px">+</button>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</fieldset>
						<!-- end of physicalblock Target Category code  -->

						<!--  code for financialblock target Category  -->
						<fieldset>
							<div class="row clone-hear-fin" id="Financialblock">
								<div class="panel panel-default">
									<div class="panel-heading" style="background-color:#b3f9ff;padding:5px 0 5px 15px;">
										<h4>Financial Target For Employee:-</h4>
									</div>
									<div class="panel-body" style="background-color:#E8FAFD">
										<div class="row">

											<div class="col-lg-12" id="f_waightage_box">
												<div class="form-group">
													<div class="col-lg-12" style="background-color:#E8FAFD;padding-left:90%">
														Total Weightage % <input type="tel" name="f_waightage" class="form-control" id="f_waightage_id" value="0" style="width:50px;margin:0 0 0 25px" readonly>
													</div>
												</div>
											</div>

											<div class="col-lg-12 row-to-clone-fin">

												<div class="col-lg-3">
													<div class="form-group">
														<label for="targdes">Target Description</label>
														<input type="text" id="ftdesid" name="f_tdesc[]" class="form-control" class="f_tdesc" placeholder="Enter Target Description">
													</div>
												</div>
												<div class="col-lg-2">
													<div class="form-group">
														<label for="Targeta">Target Amount</label>
														<input type="tel" id="tamid" name="f_tamount[]" class="form-control numeric_input" placeholder="Enter Amount">
													</div>
												</div>
												<div class="col-lg-1">
													<div class="form-group">
														<label for="freq">Frequency</label>
														<input type="tel" id="f_freq_id" name="f_freq[]" class="form-control numeric_input f_freq" placeholder="Frequency">
													</div>
												</div>
												<div class="col-lg-2">
													<div class="form-group">
														<label for="tstd">Target Start Date</label>
														<input type="text" id="f_tstd_id" name="f_tstd[]" class="form-control f_tstd datetimepicker" onkeydown="return false" onpaste="return false" oninput="return false">
													</div>
												</div>
												<div class="col-lg-2">
													<div class="form-group">
														<label for="tend">Target End Date</label>
														<input type="text" id="f_tend_id" name="f_tend[]" class="form-control f_tend datetimepicker" readonly onkeydown="return false" onpaste="return false" oninput="return false">
													</div>
												</div>
												<div class="col-lg-1">
													<div class="form-group">
														<label for="weig">Weightage</label>
														<input type="tel" id="fweigid" onkeyup="calculateSum2()" name="f_weig[]" onkeyup="" class="form-control numeric_input" placeholder="in %">
													</div>
												</div>
												<div class="col-lg-1 adding_remove_btn_fin">
													<div class="form-group">
														<button type="button" class="btn btn-primary btn-xs clone-field-fin" id="" value="" style="margin-top:25px">+</button>

														<input type="hidden" name="" id="fcout" value="">
													</div>
												</div>

											</div>
										</div>
									</div>
								</div>
							</div>
						</fieldset>
						<!-- end of Target Category code Financial -->


						<!--  code for target Category  timeline-->
						<fieldset>
							<div class="row clone-hear-tl" id="timelineblock">
								<div class="panel panel-default">
									<div class="panel-heading" style="background-color:#cefad7;padding:5px 0 5px 15px;">
										<h4>Timeline Target For Employee:-</h4>
									</div>
									<div class="panel-body" style="background-color:#ecfbf7">
										<div class="row">

											<div class="col-lg-12">
												<div class="form-group" id="time_total_box">
													<div class="col-lg-12" style="background-color:#ecfbf7;padding-left:90%">Total Weightage % <input type="tel" name="time_total_wi" class="form-control" id="time_total_wi" value="0" style="width:50px;margin:0 0 0 25px" readonly>
													</div>
												</div>
											</div>

											<div class="col-lg-12 row-to-clone-tl">

												<div class="col-lg-2">
													<div class="form-group">
														<label for="targdes">Work Head</label>
														<select name="time_wh[]" id="time_tr_des" class="form-control time_wh">
															<option value="">Select Work Head</option>
															<?php $gradearray = $db->getAchMasterAllValues("target_mstr_work_type");
															if ($gradearray && count($gradearray) > 0) {
																foreach ($gradearray as $gradeid => $gradename) {
															?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																													}
																												} ?>
														</select>
													</div>
												</div>
												<div class="col-lg-3">
													<div class="form-group">
														<label for="targdes">Target Description</label>
														<input type="text" id="time_tr_des" name="time_tdesc[]" class="form-control" class="time_tdesc" placeholder="Enter Target Description">
													</div>
												</div>
												<div class="col-lg-2">
													<div class="form-group">
														<label for="Targeta">Target Timeline</label>
														<input type="tel" id="time_tr_tat" name="time_tat[]" class="form-control numeric_input" placeholder="No. of Days/Hours/Mins">
													</div>
												</div>
												<div class="col-lg-1">
													<div class="form-group">
														<label for="freq">UOM</label>
														<select name="time_uom[]" id="time_uomid" class="form-control time_uom uom_list">
															<option value="" selected>--Select--</option>

															<?php /* $gradearray = $db->getAchMasterAllValues("target_mstr_uom");
															if ($gradearray && count($gradearray) > 0) {
																foreach ($gradearray as $gradeid => $gradename) {
															?><option value="<?= $gradeid ?>"><?= $gradename ?></option><?php
																													}
																												}*/ ?>
														</select>
													</div>
												</div>
												<div class="col-lg-2">
													<div class="form-group">
														<label for="tstd">Target Start Date</label>
														<input type="text" id="time_tr_std" name="time_tstd[]" class="form-control datetimepicker" onkeydown="return false" onpaste="return false" oninput="return false">
													</div>
												</div>
												<div class="col-lg-1">
													<div class="form-group">
														<label for="weig">Weightage</label>
														<input type="tel" id="time_tr_wi" onkeyup="calculateSum3()" name="time_weig[]" class="form-control numeric_input" placeholder="in %">
													</div>
												</div>
												<div class="col-lg-1 adding_remove_btn_tl">
													<div class="form-group">
														<button type="button" class="btn btn-primary btn-xs clone-field-tl" id="" value=" " style="margin-top:25px">+</button>
														<input type="hidden" name="" id="cout2" value="">
													</div>
												</div>
											</div>

										</div>
									</div>
								</div>
							</div>
						</fieldset>
						<!-- end code for timeline -->


				</div>
				<!-- /#page-wrapper -->
				<div class="row sub" style="margin-bottom: 50px;">
					<div class="row">
						<div class="col-lg-10">
							<h4 class="errordiv " id="errstr" style="color:red;text-align:right;"></h4>
						</div>
						<div class="col-lg-2"><button type="submit" name="submit" class="btn btn-primary btn-md " id="sub1" style="float: right;width: -webkit-fill-available;font-weight: bold;">SUBMIT</button></div>

					</div>
				</div>
				</form>
		</div>
		</section>
	</div>

	<!-- /#page-wrapper -->
	<?php require_once('../footer.php'); ?>
	</div>
	<!-- /#wrapper -->

	<!-- Metis Menu Plugin JavaScript -->
	<script src="../js/metisMenu.min.js"></script>
	<!-- Custom Theme JavaScript -->
	<script src="../js/startmin.js"></script>


	<!-- physical block clone code start -->
	<script>
		$('.select2').select2();
		var pcout = 1;
		$(document).on('click', '.clone-field-phy', function() {
			var $field = $(this).closest('.row-to-clone-phy');
			var $clone = $field.clone();
			$clone.find('input').val('');
			$clone.find('.clone-field-phy').remove();
			// 	$clone.find('.adding_remove_btn_phy').append(`<button type="button" class="btn btn-danger btn-xs remove-field-phy"  
			// style="margin-top:5px">x</button>`); //// this is old append code after adding the date time picker changed 
			$clone.find('.adding_remove_btn_phy').append(`<button type="button" class="btn btn-danger btn-xs remove-field-phy"  
        style="margin-top:5px">x</button><script type="text/javascript">$('.datetimepicker').datetimepicker({format: 'DD-MM-YYYY hh:mm A'});<\/script>`);
			$field.parent().children('.row-to-clone-phy').last().after($clone); // add the cloned element after the last child row
			pcout++;
			$('#pcout').val(pcout);
		});
		$(document).on('click', '.remove-field-phy', function() {
			var $field = $(this).closest('.row-to-clone-phy');
			if ($('.clone-hear-phy .row-to-clone-phy').length > 1) {
				$field.remove();
				pcout--;
				$('#pcout').val(pcout);
			}
		});
	</script>
	<!-- end of physial block clone code  -->

	<!-- financial block clone code hear -->
	<script>
		$(document).on('click', '.clone-field-fin', function() {

			var $field = $(this).closest('.row-to-clone-fin');
			var $clone = $field.clone();
			$clone.find('input').val('');
			$clone.find('.clone-field-fin').remove();
			$clone.find('.adding_remove_btn_fin').append(`<button type="button" class="btn btn-danger btn-xs remove-field-fin"  
						style="margin-top:7px">x</button><script type="text/javascript">$('.datetimepicker').datetimepicker({format: 'DD-MM-YYYY hh:mm A'});<\/script>`);
			$field.parent().children('.row-to-clone-fin').last().after($clone);
		});
		$(document).on('click', '.remove-field-fin', function() {

			var $field = $(this).closest('.row-to-clone-fin');
			if ($('.clone-hear-fin .row-to-clone-fin').length > 1) {
				$field.remove();
			}
		});
	</script>
	<!-- financial block clone code end hear -->

	<!-- code for clone timeline input fields add more -->
	<script>
		$(document).on('click', '.clone-field-tl', function() {
			var $field = $(this).closest('.row-to-clone-tl');
			var $clone = $field.clone();
			$clone.find('input').val('');
			var date = new Date();
			$clone.find('.clone-field-tl').remove();
			$clone.find('.adding_remove_btn_tl').append(`<button type="button" class="btn btn-danger btn-xs remove-field" id="" value="" 
						style="margin-top:7px">x</button><script type="text/javascript">$('.datetimepicker').datetimepicker({format: 'DD-MM-YYYY hh:mm A', });<\/script>`);
			$field.parent().children('.row-to-clone-tl').last().after($clone);
		});
		$(document).on('click', '.remove-field', function() {
			var $field = $(this).closest('.row-to-clone-tl');
			if ($('.clone-hear-tl .row-to-clone-tl').length > 1) {
				$field.remove();
			} else {
				alert("You cannot remove this field");
			}
		});
	</script>
	<!-- end of timeline code add more fields  -->


	<!-- code for add more of supervisor list -->
	<script type="text/javascript">
		$(document).ready(function() {
			var max_fields = 5; //Maximum input boxes allowed
			var add_button = $("#add-btn"); //Add button ID

			var x = 1; //initlal text box count
			$(add_button).click(function(e) { //on add input button click
				e.preventDefault();
				if (x < max_fields) { //max input box allowed
					x++; //text box increment
					$("#cout1").val(x);

					var a = (`
						<div class="col-lg-2 append">
								<label for="Target">L` + x + `: <?= $value ?></label><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-left:10px;" >X</button>
								<select name="supv[]" id="" class="form-control select3 supv" >
									<option value="">Select</option>
									<?php
									$sql = "SELECT id,fullname FROM `mstr_emp` WHERE `status`='1' AND id>0 ORDER BY fullname ASC";
									$result = mysqli_query($con, $sql);
									while ($row = mysqli_fetch_object($result)) {
										echo '<option value="' . $row->id . '">' . $row->fullname . '</option>';
									}
									?>
								</select>
						</div>
						<script>$('.select3').select2();<\/script>`);
					$(a).insertAfter('.after').insertBefore('.before');
				}
			});
			$('body').on('click', '.remove_field', function(e) {
				e.preventDefault();
				$(this).parent('.append').remove();
				x--;
			});
		});
	</script>

	<!-- code for automtic calculation for end date and freqancy for all the category-->
	<script>
		// physical category date calculation
		var date = new Date();
		$('.datetimepicker').datetimepicker({
			format: 'DD-MM-YYYY hh:mm A',
			//  
		});
		$('.timepicker').datetimepicker({
			format: 'hh:mm:ss A'
		});

		$(document).on('dp.change', '.p_tstd, .p_tend', function() {
			var $row = $(this).closest('.row-to-clone-phy');
			var start_date = moment($row.find('.p_tstd').val(), 'DD-MM-YYYY hh:mm A');
			var end_date = moment($row.find('.p_tend').val(), 'DD-MM-YYYY hh:mm A');
			var freq = parseInt($row.find('.p_freq').val());

			if (!isNaN(freq) && start_date.isValid()) {
				end_date = start_date.clone().add(freq, 'days');
				var end_date_str = end_date.format('DD-MM-YYYY hh:mm A');
				$row.find('.p_tend').val(end_date_str);
			}
			// else if (start_date.isValid() && end_date.isValid() ) {
			// 	freq = start_date.diff(end_date, 'days');
			// 	$row.find('.p_freq').val(freq);
			// }
		});
		$(document).on('change', '.p_freq', function() {
			var $row = $(this).closest('.row-to-clone-phy');
			var start_date = moment($row.find('.p_tstd').val(), 'DD-MM-YYYY hh:mm A');
			var end_date = moment($row.find('.p_tend').val(), 'DD-MM-YYYY hh:mm A');
			var freq = parseInt($(this).val());

			if (!isNaN(freq) && start_date.isValid()) {
				end_date = start_date.clone().add(freq, 'days');
				var end_date_str = end_date.format('DD-MM-YYYY hh:mm A');
				$row.find('.p_tend').val(end_date_str);
			}
		});
		// finaanical category date calcualtion
		$(document).on('dp.change', '.f_tstd, .f_tend', function() {

			var $row = $(this).closest('.row-to-clone-fin');
			var start_date = moment($row.find('.f_tstd').val(), 'DD-MM-YYYY hh:mm A');
			var end_date = moment($row.find('.f_tend').val(), 'DD-MM-YYYY hh:mm A');
			var freq = parseInt($row.find('.f_freq').val());

			if (!isNaN(freq) && start_date.isValid()) {
				end_date = start_date.clone().add(freq, 'days');
				var end_date_str = end_date.format('DD-MM-YYYY hh:mm A');
				$row.find('.f_tend').val(end_date_str);
			}
			// else if (start_date.isValid() && end_date.isValid() ) {
			// 	freq = start_date.diff(end_date, 'days');
			// 	$row.find('.p_freq').val(freq);
			// }
		});
		$(document).on('change', '.f_freq', function() {
			var $row = $(this).closest('.row-to-clone-fin');
			var start_date = moment($row.find('.f_tstd').val(), 'DD-MM-YYYY hh:mm A');
			var end_date = moment($row.find('.f_tend').val(), 'DD-MM-YYYY hh:mm A');
			var freq = parseInt($(this).val());

			if (!isNaN(freq) && start_date.isValid()) {
				end_date = start_date.clone().add(freq, 'days');
				var end_date_str = end_date.format('DD-MM-YYYY hh:mm A');
				$row.find('.f_tend').val(end_date_str);
			}
		});
	</script>
	<!-- end of autoamtic claculateion of end date and frequency for all the category -->

	<!-- code for all field validaiton  -->
	<script type="text/javascript">
		function valid() {
			var loc = $("#tcid").val();
			var emname = $(".empclass").val();
			var ofname = $("#ofid").val();
			var oftype = $("#ofidtitle").text();
			var grade = $("#gid").val();
			var supv1st = $("#supv").val();
			var cctid = $("#cctid").val();
			var ccid = $("#ccid").val();
			var fnid = $("#fnid").val();
			var verid = $("#verid").val();
			var buid = $("#buid").val();
			var skid = $("#skid").val();
			var wksfid = $("#wksfid").val();
			var sttime = $("#sttime").val();
			var sfenid = $("#sfenid").val();
			var fresid = $("#fresid").val();
			var trid = $("#trid").val();
			var znid = $("#znid").val();
			var stateid = $("#stateid").val();
			var distid = $("#distid").val();
			var p_waightage = $("#p_waightage_id").val();
			var f_waightage = $("#f_waightage_id").val();
			var tl_waightage = $("#time_total_wi").val();

			let total_wai = parseFloat($('#all_cat_wai_id').val());


			var inputs55 = document.querySelectorAll('.supv');

			var inputs = document.querySelectorAll('input[name="p_tdesc[]"]');
			var p_tqua = document.querySelectorAll("input[name='p_tqua[]']");
			var p_uomm = document.querySelectorAll(".p_uom");
			var p_freq = document.querySelectorAll("input[name='p_freq[]']");
			var p_tstd = document.querySelectorAll("input[name='p_tstd[]']");
			var p_tend = document.querySelectorAll("input[name='p_tend[]']");
			var p_weig = document.querySelectorAll("input[name='p_weig[]']");

			var f_tdesc = document.querySelectorAll('input[name="f_tdesc[]"]');
			var f_tamount = document.querySelectorAll('input[name="f_tamount[]"]');
			var f_freq = document.querySelectorAll('input[name="f_freq[]"]');
			var f_tstd = document.querySelectorAll('input[name="f_tstd[]"]');
			var f_tend = document.querySelectorAll('input[name="f_tend[]"]');
			var f_weig = document.querySelectorAll('input[name="f_weig[]"]');

			var time_tdesc = document.querySelectorAll('input[name="time_tdesc[]"]');
			var time_tat = document.querySelectorAll('input[name="time_tat[]"]');
			var time_uom = document.querySelectorAll('.time_uom');
			var time_weig = document.querySelectorAll('input[name="time_weig[]"]');
			var time_tstd = document.querySelectorAll('input[name="time_tstd[]"]');
			var time_wh = document.querySelectorAll('.time_wh');

			if (emname == "") {
				$('select[name="empname"]').select2('focus');
				$('select[name="empname"]').select2('open');
				$("#errstr").text("! Employee name is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			}else if (ofname == "") {
				$("#ofid").focus();
				$("#errstr").text("! " + oftype + " is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (grade == "") {
				$('select[name="grade"]').select2('focus');
				$('select[name="grade"]').select2('open');
				$("#errstr").text("! Grade is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			}
			for (var i = 0; i < inputs55.length; i++) {
				var input = inputs55[i];

				if (input.value.trim() === '') {
					$(input).select2('focus');
					$(input).select2('open');
					$("#errstr").text("All Supervisor Fields should be filled !!");
					$(".errordiv").show().delay(6000).fadeOut();
					return false;
				}
			}

			if (cctid == "") {
				$("#cctid").focus();
				$("#errstr").text("! Cost category is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (ccid == "") {
				$("#ccid").focus();
				$("#errstr").text("! Cost Center is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (fnid == "") {
				$("#fnid").focus();
				$("#errstr").text("! Funciton is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (verid == "") {
				$("#verid").focus();
				$("#errstr").text("! Vertical is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (buid == "") {
				$("#buid").focus();
				$("#errstr").text("! Bussiness Unit(BU) is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (skid == "") {
				$("#skid").focus();
				$("#errstr").text("! Skill is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (wksfid == "") {
				$("#wksfid").focus();
				$("#errstr").text("! Work Shift is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (sttime == "") {
				$("#sttime").focus();
				$("#errstr").text("! Shift Start Time is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (sfenid == "") {
				$("#sfenid").focus();
				$("#errstr").text("! Shift End Time is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (fresid == "") {
				$("#fresid").focus();
				$("#errstr").text("! Financial Responsibility is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (trid == "") {
				$("#trid").focus();
				$("#errstr").text("! Travel is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (znid == "") {
				$('select[name="zone"]').select2('focus');
				$('select[name="zone"]').select2('open');
				$("#errstr").text("! Zone is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (stateid == "") {
				$('select[name="state"]').select2('focus');
				$('select[name="state"]').select2('open');
				$("#errstr").text("! State is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			} else if (distid == "") {
				$('select[name="district"]').select2('focus');
				$('select[name="district"]').select2('open');
				$("#errstr").text("! District is Required");
				$(".errordiv").show().delay(6000).fadeOut();
				return false;
			}

			if (loc == 1 || loc == 4) {
				var inputs = document.querySelectorAll('input[name="p_tdesc[]"]');
				var p_tqua = document.querySelectorAll("input[name='p_tqua[]']");
				var p_uomm = document.querySelectorAll(".p_uom");
				var p_freq = document.querySelectorAll("input[name='p_freq[]']");
				var p_tstd = document.querySelectorAll("input[name='p_tstd[]']");
				var p_tend = document.querySelectorAll("input[name='p_tend[]']");
				var p_weig = document.querySelectorAll("input[name='p_weig[]']");

				for (var i = 0; i < inputs.length; i++) {
					var input = inputs[i];
					var input2 = p_tqua[i];
					var input3 = p_uomm[i];
					var input4 = p_freq[i];
					var input5 = p_tstd[i];
					var input6 = p_tend[i];
					var input7 = p_weig[i];

					if (input.value.trim() === '') {
						$(input).focus();
						$("#errstr").text("! Physical Target Description is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					} else if (input2.value.trim() === '') {
						$(input2).focus();
						$("#errstr").text("! Target Quantity is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					} else if (input3.value.trim() === '') {
						$(input3).focus();
						$("#errstr").text("! UOM  is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					} else if (input4.value.trim() === '') {
						$(input4).focus();
						$("#errstr").text("! Frequency is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					} else if (input5.value.trim() === '') {
						$(input5).focus();
						$("#errstr").text("! Target Start date is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					} else if (input6.value.trim() === '') {
						$(input6).focus();
						$("#errstr").text("! Target End date is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					} else if (input7.value.trim() === '') {
						$(input7).focus();
						$("#errstr").text("! Target Weightage is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
				}
				if (loc == 1) {
				if (p_waightage < 100 || p_waightage > 100) {
					$('#p_waightage_id').focus();
					$("#errstr").text("! Physical Weightage shoud be equal to 100");
					$(".errordiv").show().delay(6000).fadeOut();
					return false;
				}
			}
		}
			if (loc == 2 || loc == 4) {
				for (var i = 0; i < f_tdesc.length; i++) {
					var input1 = f_tdesc[i];
					var input2 = f_tamount[i];
					var input3 = f_freq[i];
					var input4 = f_weig[i];
					var input5 = f_tstd[i];
					var input6 = f_tend[i];

					if (input1.value.trim() === '') {
						$(input1).focus();
						$("#errstr").text("! Financial Target Description is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (input2.value.trim() === '') {
						$(input2).focus();
						$("#errstr").text("! financial Target Amount is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (input3.value.trim() === '') {
						$(input3).focus();
						$("#errstr").text("! financial Frequency is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}

					if (input5.value.trim() === '') {
						$(input5).focus();
						$("#errstr").text("! financial Target start date is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (input6.value.trim() === '') {
						$(input6).focus();
						$("#errstr").text("! financial Target End date is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (input4.value.trim() === '') {
						$(input4).focus();
						$("#errstr").text("! financial Weightage is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
				}
				if (loc == 2) {
					if (f_waightage < 100 || p_waightage > 100) {
						$('#f_waightage_id').focus();
						$("#errstr").text("! Financial Weightage shoud be equal to 100");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
				}
			}
			}

			if (loc == 3 || loc == 4) {
				for (var j = 0; j < time_tdesc.length; j++) {
					var curr_wh = time_wh[j].value.trim();
					var curr_tdesc = time_tdesc[j].value.trim();
					var curr_tamount = time_tat[j].value.trim();
					var curr_uom = time_uom[j].value.trim();
					var curr_weig = time_weig[j].value.trim();
					var curr_tstd = time_tstd[j].value.trim();

					if (curr_wh === '') {
						$(time_wh[j]).focus();
						$("#errstr").text("! Timeline Target Work Head is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (curr_tdesc === '') {
						$(time_tdesc[j]).focus();
						$("#errstr").text("! Timeline Target Description is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (curr_tamount === '') {
						$(time_tat[j]).focus();
						$("#errstr").text("! Timeline Target Timeline  is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (curr_uom === '') {
						$(time_uom[j]).focus();
						$("#errstr").text("! Timeline UOM is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (curr_tstd === '') {
						$(time_tstd[j]).focus();
						$("#errstr").text("! Timeline Target start date is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
					if (curr_weig === '') {
						$(time_weig[j]).focus();
						$("#errstr").text("! Timeline Weightage is Required");
						$(".errordiv").show().delay(6000).fadeOut();
						return false;
					}
				}
				if (loc == 3) {
				if (tl_waightage < 100 || p_waightage > 100) {
					$('#time_total_wi').focus();
					$("#errstr").text("! Timeline Weightage shoud be equal to 100");
					$(".errordiv").show().delay(6000).fadeOut();
					return false;
				}
			}
			} 
			// else if (loc == 1) {
			// 	if (p_waightage < 100 || p_waightage > 100) {
			// 		$('#p_waightage_id').focus();
			// 		$("#errstr").text("! Physical Weightage shoud be equal to 100");
			// 		$(".errordiv").show().delay(6000).fadeOut();
			// 		return false;
			// 	}
			// // } else if (loc == 2) {
			// 	if (f_waightage < 100 || p_waightage > 100) {
			// 		$('#f_waightage_id').focus();
			// 		$("#errstr").text("! Financial Weightage shoud be equal to 100");
			// 		$(".errordiv").show().delay(6000).fadeOut();
			// 		return false;
			// 	}
			// // } else if (loc == 3) {
			// 	if (tl_waightage < 100 || p_waightage > 100) {
			// 		$('#time_total_wi').focus();
			// 		$("#errstr").text("! Timeline Weightage shoud be equal to 100");
			// 		$(".errordiv").show().delay(6000).fadeOut();
			// 		return false;
			// 	}
			// }

			if(loc ==4){
				if (total_wai < 100 || total_wai > 100) {
					$('#all_cat_wai_id').focus();
					let a = $('#all_cat_wai_id').val();
					$("#errstr").text("! Total Weightage shoud be equal to 100 but Your is=" + a);
					$(".errordiv").show().delay(6000).fadeOut();
					return false;
				}
			}


		else {
			mytestfun();
		}
			function mytestfun(){
			var tcval = $("#tcid").val();
			if(tcval ==1){
				$("#Financialblock").last ().remove ();
				$("#timelineblock").last().remove ();
			}
			if(tcval ==2){
				$("#physicalblock").last ().remove ();
				$("#timelineblock").last().remove ();
			}
			if(tcval ==3){
				$("#physicalblock").last ().remove ();
				$("#Financialblock").last().remove ();
			}
			return true;
		}
	
		}
	
	</script>
	<!-- end of all field validaiton  -->


	<!-- script for only number input validation -->
	<script>
		window.addEventListener('load', function() {
			function validateNumericInput(input) {
				if (isNaN(input.value)) {
					input.value = '';
					$("#errstr").text("! Please enter only numbers");
					$(".errordiv").show().delay(1000).fadeOut();
				}
			}
			document.addEventListener('input', function(event) {
				if (event.target.classList.contains('numeric_input')) {
					validateNumericInput(event.target);
				}
			});
			document.querySelectorAll('.numeric_input').forEach(function(input) {
				validateNumericInput(input);
			});
		});
	</script>
	<!-- end of only number input validation -->

	<!-- code for calculateSum of some fields -->
	<script>
		function calculateSum() {

			const inputs = document.getElementsByName("p_weig[]");
			let sum = 0;
			let val = 0;
			for (let i = 0; i < inputs.length; i++) {
				if (inputs[i].value == "") {
					val = 0;
					sum += val;
				} else {
					val = parseFloat(inputs[i].value);
					sum += val;
				}
				document.getElementById('p_waightage_id').value = sum;
			}

			let p_wai_sum = parseFloat($('#p_waightage_id').val());
			let f_wai_sum = parseFloat($('#f_waightage_id').val());
			let tl_wai_sum = parseFloat($('#time_total_wi').val());
			let total_wai = p_wai_sum + f_wai_sum + tl_wai_sum;

			document.getElementById('all_cat_wai_id').value = total_wai;
		}

		function calculateSum2() {
			const inputs = document.getElementsByName("f_weig[]");
			let sum = 0;
			let vall = 0;
			for (let i = 0; i < inputs.length; i++) {
				if (inputs[i].value == "") {
					vall = 0;
					sum += vall;
				} else {
					vall = parseFloat(inputs[i].value);
					sum += vall;
				}
				document.getElementById('f_waightage_id').value = sum;

				let p_wai_sum = parseFloat($('#p_waightage_id').val());
				let f_wai_sum = parseFloat($('#f_waightage_id').val());
				let tl_wai_sum = parseFloat($('#time_total_wi').val());
				let total_wai = p_wai_sum + f_wai_sum + tl_wai_sum;

				document.getElementById('all_cat_wai_id').value = total_wai;
			}
		}

		function calculateSum3() {
			const inputs = document.getElementsByName("time_weig[]");
			let sum = 0;
			let valll = 0;
			for (let i = 0; i < inputs.length; i++) {
				if (inputs[i].value == "") {
					valll = 0;
					sum += valll;
				} else {
					valll = parseFloat(inputs[i].value);
					sum += valll;
				}
				document.getElementById('time_total_wi').value = sum;
				let p_wai_sum = parseFloat($('#p_waightage_id').val());
				let f_wai_sum = parseFloat($('#f_waightage_id').val());
				let tl_wai_sum = parseFloat($('#time_total_wi').val());
				let total_wai = p_wai_sum + f_wai_sum + tl_wai_sum;

				document.getElementById('all_cat_wai_id').value = total_wai;
			}
		}
		$(document).on("click", ".remove-field-phy, .remove-field-fin, .remove-field", function() {

			calculateSum();
			calculateSum2();
			calculateSum3();

		});
	</script>

</body>

</html>
<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$db = new Dbfun($con);
//======================================================================================
# Module Name: Billing Budget Module
# About Page: This page is used by management team for Adding Budgets.
# Creation By: Trupti
# Creation Date: 2023-05-20
# Linked Page(s): budget_list.php
# Database Tables: budget_target_inputter, budget_target_bsnsdetail, budget_target_month
//======================================================================================

if (isset($_POST['submit'])) {
	// echo"<pre>";print_r($_POST);echo"</pre>";exit();
	$createdby = $_SESSION['ERP_SESS_ID'];
	$budget_unique_id = date("YmdHis");
	$tablename = "budget_target_inputter";
	$tablename2 = "budget_target_bsnsdetail";
	$tablename3 = "budget_target_month";

	$allbudget['budget_unique_id'] = $budget_unique_id;
	$allbudget['year'] = $_POST['selct_year'];
	$allbudget['zone_id'] = $_POST['zone_name'];
	$allbudget['bsns_unit_id'] = $_POST['bu_name'];
	$allbudget['sub_bsns_unit_id'] = $_POST['sub_bu_name'];
	$allbudget['collection_target'] = $_POST['collec_target'];
	$allbudget['billing_PI_target'] = $_POST['billing_PI_target'];
	$allbudget['expns_head_id'] = $_POST['expns_head'];
	$allbudget['subexpns_head_id'] = $_POST['sub_expns_head'];
	$allbudget['subsubexpns_head_id'] = $_POST['sub_sub_expns_head'];
	$allbudget['paysent_cat'] = $_POST['Pay_sent_category'];
	$allbudget['responsible_office'] = $_POST['respnsbl_office'];
	$allbudget['owner_name'] = $_POST['owner_name'];
	$allbudget['owner_dept'] = $_POST['owner_deptid'];
	$allbudget['first_lvl_supp'] = $_POST['first_level_supp'];
	$allbudget['secnd_lvl_supp'] = $_POST['secnd_level_supp'];
	$allbudget['tot_budget_amount'] = $_POST['tot_budget_amnt'];
	$allbudget['created_by'] = $createdby;

	$addrecord = $db->addRecordtoDatabase($allbudget, $tablename);
	if ($addrecord) {
		if (isset($_POST['bsns_dept_name']) && $_POST['bsns_dept_name'][0] != "") {
			$bsns_dept = $_POST['bsns_dept_name'];
			$dtlbudgt = array(); $monthbudgt = array();

			foreach ($bsns_dept as $key => $bsnsdept) {
				$dtlbudgt['budget_unique_id'] = $budget_unique_id;
				$dtlbudgt['dept_name'] = $_POST['bsns_dept_name'][$key];
				$dtlbudgt['dept_owner_name'] = $_POST['bsns_own_name'][$key];
				$dtlbudgt['first_level_supervisor'] = $_POST['bsns_frstlevlsupp'][$key];
				$dtlbudgt['sec_level_supervisor'] = $_POST['bsns_secndlevlsupp'][$key];
				$dtlbudgt['amount'] = $_POST['bsns_budgt_amnt'][$key];
				$dtlbudgt['jan'] = $_POST['bsns_bdg_jan'][$key];
				$dtlbudgt['feb'] = $_POST['bsns_bdg_feb'][$key];
				$dtlbudgt['march'] = $_POST['bsns_bdg_march'][$key];
				$dtlbudgt['april'] = $_POST['bsns_bdg_apr'][$key];
				$dtlbudgt['may'] = $_POST['bsns_bdg_may'][$key];
				$dtlbudgt['june'] = $_POST['bsns_bdg_june'][$key];
				$dtlbudgt['july'] = $_POST['bsns_bdg_july'][$key];
				$dtlbudgt['august'] = $_POST['bsns_bdg_aug'][$key];
				$dtlbudgt['september'] = $_POST['bsns_bdg_sep'][$key];
				$dtlbudgt['october'] = $_POST['bsns_bdg_oct'][$key];
				$dtlbudgt['november'] = $_POST['bsns_bdg_nov'][$key];
				$dtlbudgt['december'] = $_POST['bsns_bdg_dec'][$key];
				$adddtlbudgt = $db->addRecordtoDatabase($dtlbudgt, $tablename2);
			}

			$monthbudgt['budget_unique_id'] = $budget_unique_id;
			$monthbudgt['jan'] = $_POST['tot_month']['jan'];
			$monthbudgt['feb'] = $_POST['tot_month']['feb'];
			$monthbudgt['march'] = $_POST['tot_month']['march'];
			$monthbudgt['april'] = $_POST['tot_month']['apr'];
			$monthbudgt['may'] = $_POST['tot_month']['may'];
			$monthbudgt['june'] = $_POST['tot_month']['june'];
			$monthbudgt['july'] = $_POST['tot_month']['july'];
			$monthbudgt['aug'] = $_POST['tot_month']['aug'];
			$monthbudgt['sep'] = $_POST['tot_month']['sep'];
			$monthbudgt['oct'] = $_POST['tot_month']['oct'];
			$monthbudgt['nov'] = $_POST['tot_month']['nov'];
			$monthbudgt['december'] = $_POST['tot_month']['dec'];
			$monthbudgt['tot_budget_month'] = $_POST['tot_month_budget'];

			$addtotmonth = $db->addRecordtoDatabase($monthbudgt, $tablename3);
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
	<title>Budget Target : Suryam Group</title>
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

	<!-- select2 -->
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
	<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<!-- select2 -->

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

	<script type="text/javascript">

		function get_sub_bu(bu_id) {
			$.ajax({
				url: "ajax_bill_budget.php",
				type: "POST",
				data: {
					action: "get_subbu_bybuid",
					bu_id: bu_id
				},
				success: function(res) {
					$("#sub_bu_name").html(res);
				}
			});
		}

		function get_subexpnse_head(expns_id) {
			$.ajax({
				url: "ajax_bill_budget.php",
				type: "POST",
				data: {
					action: "get_subexpnse_head",
					expns_id: expns_id
				},
				success: function(res) {
					$("#sub_expns_head").html(res);
				}
			});
		}

		function get_subsubexpnse_head(sub_expns_id) {
			let expns_id = $('#expns_head').val();
			$.ajax({
				url: "ajax_bill_budget.php",
				type: "POST",
				data: {
					action: "get_subsubexpnse_head",
					expns_id: expns_id,
					sub_expns_id: sub_expns_id,
				},
				success: function(res) {
					$("#sub_sub_expns_head").html(res);
				}
			});
		}

		function get_ownerdepartment(emp_id) {
			$.ajax({
				url: "ajax_bill_budget.php",
				type: "POST",
				dataType: 'json',
				data: {
					action: "get_ownerdepartment",
					emp_id: emp_id,
				},
				success: function(res) {
					// console.log(res.dept_name);
					$("#owner_deptname").val(res.dept_name);
					$("#owner_deptid").val(res.dept_id);
				}
			});
		}

	</script>

	<style>
		input:invalid {
			border: 28px solid red;
			background-color: #ffe6e6;
		}
		.panel-default{
			box-shadow: 0px 0px 1.5px 0px black;
		}
	</style>
</head>

<body>
	<div id="wrapper">
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
			<?php require_once('../header.php'); // include Header Portion ?>
			<?php require_once('../menu.php'); ?>
		</nav>
		<div id="page-wrapper">
			<section class="top-sec">
				<div class="row pt-2">
					<div class="col-lg-10">
						<h4 class="float-left"><b>Add Budget</b></h4>
					</div>
					<div class="col-lg-2">
						<a class="btn btn-primary float-right" href="budget_target_list.php">Budget List</a>
					</div>
				</div><!-- /.row -->
				<div class="row">
					<form action="" name="form" method="POST" class="forms-sample" onsubmit="return valid(event)">
						<div class="row">
							<div class="col-lg-3">
								<select name="selct_year" id="selct_year" class="form-control select2 empclass">
									<option value="">Select Year</option>
									<option value="2023-24">2023-24</option>
								</select>
							</div>
						</div>

						<fieldset>
							<div class="row">
								<div class="panel-default" >
									<div class="panel-body" style="background-color:#bce8f1;">
										<div class="row">
											<div class="col-lg-12">

												<div class="form-group">
													<div class="col-lg-2"><label for="zone_name">Zone Name</label>
														<select name="zone_name" id="zone_name" class="form-control select2 empclass" >
															<option value="">Select Zone Name</option>
															<option value="zone1">Zone 1</option>														
															<option value="zone2">Zone 2</option>
															<option value="zone3">Zone 3</option>
														</select>
													</div>
													<div class="col-lg-2">
														<label for="bu_name">BU Name</label>
														<select name="bu_name" onchange="get_sub_bu(this.value);" id="bu_name" class="form-control select2 empclass">
															<option value="">Select BU Name</option>
															<?php $bu_array = $db->getRecordsfromDatabase('*',"target_mstr_businessunit",'','name ASC','');
																if ($bu_array && count($bu_array) > 0) {
																	foreach ($bu_array as $key => $bsns_unit) {
																		?><option value="<?= $bsns_unit['id'] ?>"><?= $bsns_unit['name'] ?></option><?php
																	}
															} ?>														
														</select>
													</div>
													<div class="col-lg-2">
														<label for="bu_name">Sub BU Name</label>
														<select name="sub_bu_name"  id="sub_bu_name" class="form-control">
															<option value="">--NO DATA--</option>
														</select>
													</div>
													<div class="col-lg-2">
														<label for="collec_target">Collection Target</label>
														<input type="text" class="form-control numeric_input" name="collec_target" id="collec_target">
													</div>
													<div class="col-lg-2">
														<label for="billing_PI_target">Billing PI Target (Work) </label>
														<input type="text" class="form-control numeric_input" name="billing_PI_target" id="billing_PI_target">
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
										<div class="panel-body" style="background-color:#eafbd3">
											<div class="row">
												<div class="col-lg-12 ">
													<div class="form-group">
														<div class="col-lg-2 "  id="empselect">
															<div class="form-group">
																<label for="empid" id="emp">Expenses Head</label>
																<select name="expns_head" id="expns_head" class="form-control select2 empclass" aria-describedby="Expense-head" data-toggle="tooltip" onchange="get_subexpnse_head(this.value);">
																	<option value="">Select Expenses Head</option>	
																	<?php $expnshead_array = $db->getRecordsfromDatabase('*',"target_mstr_expenseshead",'','name ASC','');
																		if ($expnshead_array && count($expnshead_array) > 0) {
																			foreach ($expnshead_array as $key => $expnshead) {
																				?><option value="<?= $expnshead['id'] ?>"><?= $expnshead['name'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>
														<div class="col-lg-2" >
															<div class="form-group">
																<label for="sub_expns_head">Sub Expenses Head</label>
																<select name="sub_expns_head" id="sub_expns_head" class="form-control select2" onchange="get_subsubexpnse_head(this.value);">
																	<option value="">--NO DATA--</option>
																</select>
															</div>
														</div>
														<div class="col-lg-2" >
															<div class="form-group">
																<label for="sub_sub_expns_head">Sub Sub Expenses Head</label>
																<select name="sub_sub_expns_head" id="sub_sub_expns_head" class="form-control select2">
																	<option value="">--NO DATA--</option>	
																</select>
															</div>
														</div>
														<div class="col-lg-2" >
															<div class="form-group">
																<label for="Pay_sent_category">Pay Sent Category</label>
																<select name="Pay_sent_category" id="Pay_sent_category" class="form-control select2 empclass" >
																	<option value="">Pay Sent Category</option>
																	<?php $paysent_array = $db->getRecordsfromDatabase('*',"target_mstr_paysentcategory",'','name ASC','');
																		if ($paysent_array && count($paysent_array) > 0) {
																			foreach ($paysent_array as $key => $paysent_cat) {
																				?><option value="<?= $paysent_cat['id'] ?>"><?= $paysent_cat['name'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>

														<div class="col-lg-2" >
															<div class="form-group">
																<label for="gid">Responsible Office</label>
																<select name="respnsbl_office" id="respnsbl_office" class="form-control">
																	<option value="">Responsible Office</option>
																	<option value="HO">HO</option>
																	<option value="ZO">ZO</option>
																	<option value="HO/ZO">HO/ZO</option>
																</select>
															</div>
														</div>
														<div class="col-lg-2" >
															<div class="form-group">
																<label for="owner_name">Owner Name</label>
																<select name="owner_name" id="owner_name" class="form-control select2 empclass" onchange="get_ownerdepartment($(this).val())">
																	<option value="">Select Owner Name</option>
																	<?php $ownername_array = $db->getRecordsfromDatabase("id,fullname"," mstr_emp"," id>0 AND status='1'",'fullname ASC','');
																		if ($ownername_array && count($ownername_array) > 0) {
																			foreach ($ownername_array as $key => $ownername) {
																				?><option value="<?= $ownername['id'] ?>" ><?= $ownername['fullname'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>
														<div class="col-lg-2" >
															<div class="form-group">
																<label for="department">Owner Dept.</label>
																<input type="text" class="form-control" name="owner_deptname" id="owner_deptname" readonly>
																<input type="hidden" class="form-control" name="owner_deptid" id="owner_deptid">
															</div>
														</div>
														<div class="col-lg-2 before" >
															<div class="form-group">
																<label for="coid">1st Level Sup.</label>
																<select name="first_level_supp" id="first_level_supp" class="form-control select2 empclass">
																	<option value="">Select 1st Level Sup.</option>	
																	<?php $firstlevelsup_array = $db->getRecordsfromDatabase("id,fullname"," mstr_emp"," id>0 AND status='1'",'fullname ASC','');
																		if ($firstlevelsup_array && count($firstlevelsup_array) > 0) {
																			foreach ($firstlevelsup_array as $key => $firstlevelsup) {
																				?><option value="<?= $firstlevelsup['id'] ?>"><?= $firstlevelsup['fullname'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>
														<div class="col-lg-2 before" >
															<div class="form-group">
																<label for="coid">2nd Level Sup.</label>
																<select name="secnd_level_supp" id="secnd_level_supp" class="form-control select2 empclass">
																	<option value="">Select 2nd Level Sup.</option>	
																	<?php $secndlevelsup_array = $db->getRecordsfromDatabase("id,fullname"," mstr_emp"," id>0 AND status='1'",'fullname ASC','');
																		if ($secndlevelsup_array && count($secndlevelsup_array) > 0) {
																			foreach ($secndlevelsup_array as $key => $secndlevelsup) {
																				?><option value="<?= $secndlevelsup['id'] ?>"><?= $secndlevelsup['fullname'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>

														<div class="col-lg-2" >
															<div class="form-group">
																<label for="functin">Total Budget Amount</label>
																<input type="text" class="form-control numeric_input" name="tot_budget_amnt"  id="tot_budget_amnt">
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

							<!--  code for target Category for physical  -->
							<fieldset>
								<div class="row clone-hear-phy " id="physicalblock">
									<div class="panel panel-default">
										<div class="panel-heading" style="background-color:#F3E2D7;padding:5px 0 5px 15px;">
											<h4 class="m-0">Business Budget:-</h4>
										</div>									
										<div class="panel-body p-0" style="background-color:#fff8f8">
											<div class="row row-to-clone-phy" id="row-clone-1">

												<div class="col-lg-11 col-md-12 p-0 mt-1" id="">
													<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
														<div class="col-lg-2">
															<div class="form-group">
																<label for="Target">Business Dept Name</label>	
																<select name="bsns_dept_name[]" id="bsns_dept_name" class="form-control">
																	<option value="">Business Dept Name</option>	
																	<?php $bsnsdeptname_array = $db->getRecordsfromDatabase("id,dept_name"," hr_department"," id>0 AND status='1'",'dept_name ASC','');
																		if ($bsnsdeptname_array && count($bsnsdeptname_array) > 0) {
																			foreach ($bsnsdeptname_array as $key => $bsnsdeptname) {
																				?><option value="<?= $bsnsdeptname['id'] ?>"><?= $bsnsdeptname['dept_name'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>
														<div class="col-lg-2">
															<div class="form-group">
																<label for="targetq">Business Owner Name</label>
																<select name="bsns_own_name[]" id="bsns_own_name" class="form-control">
																	<option value="">Business Owner Name</option>	
																	<?php $bsnsownrname_array = $db->getRecordsfromDatabase("id,fullname"," mstr_emp"," id>0 AND status='1'",'fullname ASC','');
																		if ($bsnsownrname_array && count($bsnsownrname_array) > 0) {
																			foreach ($bsnsownrname_array as $key => $bsnsownrname) {
																				?><option value="<?= $bsnsownrname['id'] ?>"><?= $bsnsownrname['fullname'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>
														<div class="col-lg-2 before" >
															<div class="form-group">
																<label for="coid">1st Level Supervisor</label>
																<select name="bsns_frstlevlsupp[]" id="bsns_frstlevlsupp" class="form-control">
																	<option value="">1st Level Supervisor</option>	
																	<?php $bsns_frstlevl_array = $db->getRecordsfromDatabase("id,fullname"," mstr_emp"," id>0 AND status='1'",'fullname ASC','');
																		if ($bsns_frstlevl_array && count($bsns_frstlevl_array) > 0) {
																			foreach ($bsns_frstlevl_array as $key => $frstlevlsupp) {
																				?><option value="<?= $frstlevlsupp['id'] ?>"><?= $frstlevlsupp['fullname'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>
														<div class="col-lg-2 before" >
															<div class="form-group">
																<label for="coid">2nd Level Supervisor</label>
																<select name="bsns_secndlevlsupp[]" id="bsns_secndlevlsupp" class="form-control">
																	<option value="">2nd Level Supervisor</option>	
																	<?php $bsns_secndlevel_array = $db->getRecordsfromDatabase("id,fullname"," mstr_emp"," id>0 AND status='1'",'fullname ASC','');
																		if ($bsns_secndlevel_array && count($bsns_secndlevel_array) > 0) {
																			foreach ($bsns_secndlevel_array as $key => $secndlevelsup) {
																				?><option value="<?= $secndlevelsup['id'] ?>"><?= $secndlevelsup['fullname'] ?></option><?php
																			}
																	} ?>
																</select>
															</div>
														</div>
														<div class="col-lg-2">
															<div class="form-group">
																<label for="uom">Amount</label>
																<input type="text" class="form-control bsns_budgt_amnt numeric_input" name="bsns_budgt_amnt[]" value="">
															</div>
														</div>
														<div class="clearfix"></div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="freq">JAN</label>
																<input type="text" id="bsns_bdg_jan" name="bsns_bdg_jan[]" class="form-control p_refq numeric_input" onkeyup="calculateSum(this);">
															</div>
														</div>													
														<div class="col-lg-1">
															<div class="form-group">
																<label for="freq">FEB</label>
																<input type="text" id="bsns_bdg_feb" name="bsns_bdg_feb[]" class="form-control p_refq numeric_input" onkeyup="calculateSum(this);">
															</div>
														</div>														
														<div class="col-lg-1">
															<div class="form-group">
																<label for="freq">MARCH</label>
																<input type="text" id="bsns_bdg_march" name="bsns_bdg_march[]" class="form-control p_refq numeric_input" onkeyup="calculateSum(this);">
															</div>
														</div>														
														<div class="col-lg-1">
															<div class="form-group">
																<label for="freq">APR</label>
																<input type="text" id="bsns_bdg_apr" name="bsns_bdg_apr[]" class="form-control p_refq numeric_input" onkeyup="calculateSum(this);">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="tstd">MAY</label>
																<input type="text" id="bsns_bdg_may" name="bsns_bdg_may[]" class="form-control p_refq numeric_input" onkeyup="calculateSum(this);">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="tend">JUNE</label>
																<input type="text" id="bsns_bdg_june" name="bsns_bdg_june[]" class="form-control p_refq numeric_input" onkeyup="calculateSum(this);">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="weig">JULY</label>
																<input type="text" id="bsns_bdg_july" name="bsns_bdg_july[]" onkeyup="calculateSum(this);" class="form-control p_refq numeric_input">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="weig">AUG</label>
																<input type="text" id="bsns_bdg_aug" name="bsns_bdg_aug[]" onkeyup="calculateSum(this);" class="form-control p_refq numeric_input">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="weig">SEP</label>
																<input type="text" id="bsns_bdg_sep" name="bsns_bdg_sep[]" onkeyup="calculateSum(this);" class="form-control p_refq numeric_input">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="weig">OCT</label>
																<input type="text" id="bsns_bdg_oct" name="bsns_bdg_oct[]" onkeyup="calculateSum(this);" class="form-control p_refq numeric_input">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="weig">NOV</label>
																<input type="text" id="bsns_bdg_nov" name="bsns_bdg_nov[]" onkeyup="calculateSum(this);" class="form-control p_refq numeric_input">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="weig">DEC</label>
																<input type="text" id="bsns_bdg_dec" name="bsns_bdg_dec[]" onkeyup="calculateSum(this);" class="form-control p_refq numeric_input">
															</div>
														</div>
														<div class="col-lg-1">
															<div class="form-group">
																<label for="weig">Total</label>
																<input type="text" id="bsns_month_total" name="bsns_month_total[]"  class="form-control p_weig numeric_input bsns_month_total" readonly>
															</div>
														</div>
													</div>
												</div>
												<div class="col-lg-1 col-md-1 adding_remove_btn_phy" id="">
													<button type="button" class="btn btn-md btn-primary clone-field-phy float-right mt-2">+</button>
												</div>

											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<!-- end of physical block Target Category code  -->

							<!--  code for target Category  timeline-->
							<fieldset>
								<div class="row clone-hear-tl" id="timelineblock">
									<div class="panel panel-default">
										<div class="panel-heading" style="background-color:#cefad7;padding:5px 0 5px 15px;">
											<h4>Month Wise Detail:-</h4>
										</div>
										<div class="panel-body" style="background-color:#ecfbf7">
											<div class="row">

												<div class="col-lg-12 row-to-clone-tl">
													<div class="col-lg-1">
														<div class="form-group">
															<label for="freq">JAN</label>
															<input type="text" id="tot_month_jan" name="tot_month[jan]" class="form-control p_freq numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="freq">FEB</label>
															<input type="text" id="tot_month_feb" name="tot_month[feb]" class="form-control p_freq numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="freq">MARCH</label>
															<input type="text" id="tot_month_march" name="tot_month[march]" class="form-control p_freq numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="freq">APR</label>
															<input type="text" id="tot_month_apr" name="tot_month[apr]" class="form-control p_freq numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="tstd">MAY</label>
															<input type="text" id="tot_month_may" name="tot_month[may]" class="form-control p_freq numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="tend">JUNE</label>
															<input type="text" id="tot_month_june" name="tot_month[june]" class="form-control p_freq numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="weig">JULY</label>
															<input type="text" id="tot_month_july" name="tot_month[july]" class="form-control p_weig numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="weig">AUG</label>
															<input type="text" id="tot_month_aug" name="tot_month[aug]" class="form-control p_weig numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="weig">SEP</label>
															<input type="text" id="tot_month_sep" name="tot_month[sep]" class="form-control p_weig numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="weig">OCT</label>
															<input type="text" id="tot_month_oct" name="tot_month[oct]" class="form-control p_weig numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="weig">NOV</label>
															<input type="text" id="tot_month_nov" name="tot_month[nov]" class="form-control p_weig numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="weig">DEC</label>
															<input type="text" id="tot_month_dec" name="tot_month[dec]" class="form-control p_weig numeric_input" readonly>
														</div>
													</div>
													<div class="col-lg-1">
														<div class="form-group">
															<label for="weig">Total</label>
															<input type="text" id="tot_month_budget" name="tot_month_budget" class="form-control p_weig numeric_input" readonly>
														</div>
													</div>
												</div>

											</div>
										</div>
									</div>
								</div>
							</fieldset>
							<!-- end code for timeline -->

							<div class="row sub" style="margin-bottom: 50px;">
								<div class="row">
									<div class="col-lg-10">
										<h4 class="errordiv " id="errstr" style="color:red"></h4>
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
			pcout++;
			var clonedId = 'row-clone-' + pcout;
			var $field = $(this).closest('.row-to-clone-phy');
			var $clone = $field.clone();
			$clone.attr('id', clonedId);
			$clone.find('input').val('');
			$clone.find('.clone-field-phy').remove();
			$clone.find('.adding_remove_btn_phy').append(`<button type="button" class="btn btn-danger btn-md remove-field-phy float-right mt-2">x</button>`);
			$field.parent().children('.row-to-clone-phy').last().after($clone); // add the cloned element after the last child row
		});

		$(document).on('click', '.remove-field-phy', function() {
			var $field = $(this).closest('.row-to-clone-phy');
			if ($('.clone-hear-phy .row-to-clone-phy').length > 1) {
				$field.remove();
			}
		});
	</script>
	<!-- end of physial block clone code  -->

	<!-- script for only number input validation -->
	<script type="text/javascript">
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
		function calculateSum(elem) {
			let parent_id = $(elem).closest('.row-to-clone-phy').prop('id');
			let menu = document.querySelector('#'+parent_id);
			const inputs = menu.querySelectorAll(".p_refq");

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
			}
			menu.querySelector('#bsns_month_total').value = sum;

			var jan_mnth_sum = 0; let jan_val = 0;
			let jan_field = document.querySelectorAll('[name="bsns_bdg_jan[]"]');
			for(var i = 0; i < jan_field.length; i++) {
    			if (jan_field[i].value == "") {
					jan_val = 0;
				} else {
					jan_val = parseFloat(jan_field[i].value);
				}

				jan_mnth_sum += jan_val;
			}

			var feb_mnth_sum = 0; let feb_val = 0;
			let feb_field = document.querySelectorAll('[name="bsns_bdg_feb[]"]');
			for(var i = 0; i < feb_field.length; i++) {
    			if (feb_field[i].value == "") {
					feb_val = 0;
				} else {
					feb_val = parseFloat(feb_field[i].value);
				}

				feb_mnth_sum += feb_val;
			}

			var march_mnth_sum = 0; let march_val = 0;
			let march_field = document.querySelectorAll('[name="bsns_bdg_march[]"]');
			for(var i = 0; i < march_field.length; i++) {
    			if (march_field[i].value == "") {
					march_val = 0;
				} else {
					march_val = parseFloat(march_field[i].value);
				}

				march_mnth_sum += march_val;
			}

			var apr_mnth_sum = 0; let apr_val = 0;
			let apr_field = document.querySelectorAll('[name="bsns_bdg_apr[]"]');
			for(var i = 0; i < apr_field.length; i++) {
    			if (apr_field[i].value == "") {
					apr_val = 0;
				} else {
					apr_val = parseFloat(apr_field[i].value);
				}

				apr_mnth_sum += apr_val;
			}

			var may_mnth_sum = 0; let may_val = 0;
			let may_field = document.querySelectorAll('[name="bsns_bdg_may[]"]');
			for(var i = 0; i < may_field.length; i++) {
    			if (may_field[i].value == "") {
					may_val = 0;
				} else {
					may_val = parseFloat(may_field[i].value);
				}

				may_mnth_sum += may_val;
			}

			var june_mnth_sum = 0; let june_val = 0;
			let june_field = document.querySelectorAll('[name="bsns_bdg_june[]"]');
			for(var i = 0; i < june_field.length; i++) {
    			if (june_field[i].value == "") {
					june_val = 0;
				} else {
					june_val = parseFloat(june_field[i].value);
				}

				june_mnth_sum += june_val;
			}

			var july_mnth_sum = 0; let july_val = 0;
			let july_field = document.querySelectorAll('[name="bsns_bdg_july[]"]');
			for(var i = 0; i < july_field.length; i++) {
    			if (july_field[i].value == "") {
					july_val = 0;
				} else {
					july_val = parseFloat(july_field[i].value);
				}

				july_mnth_sum += july_val;
			}

			var aug_mnth_sum = 0; let aug_val = 0;
			let aug_field = document.querySelectorAll('[name="bsns_bdg_aug[]"]');
			for(var i = 0; i < aug_field.length; i++) {
    			if (aug_field[i].value == "") {
					aug_val = 0;
				} else {
					aug_val = parseFloat(aug_field[i].value);
				}

				aug_mnth_sum += aug_val;
			}

			var sep_mnth_sum = 0; let sep_val = 0;
			let sep_field = document.querySelectorAll('[name="bsns_bdg_sep[]"]');
			for(var i = 0; i < sep_field.length; i++) {
    			if (sep_field[i].value == "") {
					sep_val = 0;
				} else {
					sep_val = parseFloat(sep_field[i].value);
				}

				sep_mnth_sum += sep_val;
			}

			var oct_mnth_sum = 0; let oct_val = 0;
			let oct_field = document.querySelectorAll('[name="bsns_bdg_oct[]"]');
			for(var i = 0; i < oct_field.length; i++) {
    			if (oct_field[i].value == "") {
					oct_val = 0;
				} else {
					oct_val = parseFloat(oct_field[i].value);
				}

				oct_mnth_sum += oct_val;
			}

			var nov_mnth_sum = 0; let nov_val = 0;
			let nov_field = document.querySelectorAll('[name="bsns_bdg_nov[]"]');
			for(var i = 0; i < nov_field.length; i++) {
    			if (nov_field[i].value == "") {
					nov_val = 0;
				} else {
					nov_val = parseFloat(nov_field[i].value);
				}

				nov_mnth_sum += nov_val;
			}

			var dec_mnth_sum = 0; let dec_val = 0;
			let dec_field = document.querySelectorAll('[name="bsns_bdg_dec[]"]');
			for(var i = 0; i < dec_field.length; i++) {
    			if (dec_field[i].value == "") {
					dec_val = 0;
				} else {
					dec_val = parseFloat(dec_field[i].value);
				}

				dec_mnth_sum += dec_val;
			}

			let tot_month_budget = parseFloat(jan_mnth_sum) + parseFloat(feb_mnth_sum) + parseFloat(march_mnth_sum) + parseFloat(apr_mnth_sum) + parseFloat(may_mnth_sum) + parseFloat(june_mnth_sum) + parseFloat(july_mnth_sum) + parseFloat(aug_mnth_sum) + parseFloat(sep_mnth_sum) + parseFloat(oct_mnth_sum) + parseFloat(nov_mnth_sum) + parseFloat(dec_mnth_sum) ;

			document.getElementById('tot_month_jan').value = jan_mnth_sum;
			document.getElementById('tot_month_feb').value = feb_mnth_sum;
			document.getElementById('tot_month_march').value = march_mnth_sum;
			document.getElementById('tot_month_apr').value = apr_mnth_sum;
			document.getElementById('tot_month_may').value = may_mnth_sum;
			document.getElementById('tot_month_june').value = june_mnth_sum;
			document.getElementById('tot_month_july').value = july_mnth_sum;
			document.getElementById('tot_month_aug').value = aug_mnth_sum;
			document.getElementById('tot_month_sep').value = sep_mnth_sum;
			document.getElementById('tot_month_oct').value = oct_mnth_sum;
			document.getElementById('tot_month_nov').value = nov_mnth_sum;
			document.getElementById('tot_month_dec').value = dec_mnth_sum;
			document.getElementById('tot_month_budget').value = tot_month_budget;
		}

		$(document).on("click", ".remove-field-phy, .remove-field-fin, .remove-field", function() {
			calculateSum();
		});
	</script>

	<!-- code for all field validaiton  -->
	<script type="text/javascript">
		function valid(e) {
			// e.preventDefault();
			let error = 0;
			let selct_year = $("#selct_year").val(),
			 	zone_name = $("#zone_name").val(),
			 	bu_name = $("#bu_name").val(),
			 	sub_bu_name = $("#sub_bu_name").val(),
			 	collec_target = $("#collec_target").val(),
			 	billing_PI_target = $("#billing_PI_target").val(),
			 	expns_head = $("#expns_head").val(),
			 	sub_expns_head = $("#sub_expns_head").val(),
			 	sub_sub_expns_head = $("#sub_sub_expns_head").val(),
			 	Pay_sent_category = $("#Pay_sent_category").val(),
			 	respnsbl_office = $("#respnsbl_office").val(),
			 	owner_name = $("#owner_name").val(),
			 	owner_deptname = $("#owner_deptname").val(),
			 	first_level_supp = $("#first_level_supp").val(),
			 	secnd_level_supp = $("#secnd_level_supp").val(),
			 	tot_budget_amnt = $('#tot_budget_amnt').val(),
			 	tot_month_budget = $("input[name='tot_month_budget']").val();

			var bsns_dept_name = document.querySelectorAll('select[name="bsns_dept_name[]"]'),
				bsns_own_name = document.querySelectorAll("select[name='bsns_own_name[]']"),
				bsns_frstlevlsupp = document.querySelectorAll("select[name='bsns_frstlevlsupp[]']"),
				bsns_secndlevlsupp = document.querySelectorAll("select[name='bsns_secndlevlsupp[]']"),
				bsns_budgt_amnt = document.querySelectorAll('input[name="bsns_budgt_amnt[]"]'),
				bsns_bdg_jan = document.querySelectorAll("input[name='bsns_bdg_jan[]']"),
				bsns_bdg_feb = document.querySelectorAll("input[name='bsns_bdg_feb[]']"),
				bsns_bdg_march = document.querySelectorAll("input[name='bsns_bdg_march[]']"),
				bsns_bdg_apr = document.querySelectorAll("input[name='bsns_bdg_apr[]']"),
				bsns_bdg_may = document.querySelectorAll("input[name='bsns_bdg_may[]']"),
				bsns_bdg_june = document.querySelectorAll("input[name='bsns_bdg_june[]']"),
				bsns_bdg_july = document.querySelectorAll("input[name='bsns_bdg_july[]']"),
				bsns_bdg_aug = document.querySelectorAll("input[name='bsns_bdg_aug[]']"),
				bsns_bdg_sep = document.querySelectorAll("input[name='bsns_bdg_sep[]']"),
				bsns_bdg_oct = document.querySelectorAll("input[name='bsns_bdg_oct[]']"),
				bsns_bdg_nov = document.querySelectorAll("input[name='bsns_bdg_nov[]']"),
				bsns_bdg_dec = document.querySelectorAll("input[name='bsns_bdg_dec[]']"),
				bsns_month_total = document.querySelectorAll("input[name='bsns_month_total[]']");
				

			if (selct_year == "") {
				error += 1;
				$('#selct_year + span').addClass("is-invalid"); 
				$("#errstr").text("! Year is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#selct_year + span').removeClass("is-invalid"); 
			}

			if (zone_name == "") {
				error += 1;
				$('#zone_name + span').addClass("is-invalid"); 
				$("#errstr").text("! Zone is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			}else{
				$('#zone_name + span').removeClass("is-invalid"); 
			}

			if (bu_name == "") {
				error += 1;
				$('#bu_name + span').addClass("is-invalid"); 
				$("#errstr").text("! Business Unit is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#bu_name + span').removeClass("is-invalid"); 
			}

			if (sub_bu_name == "") {
				error += 1;
				$('#sub_bu_name').addClass("is-invalid");
				$("#errstr").text("! Sub Business Unit is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			}else{
				$('#sub_bu_name').removeClass("is-invalid"); 
			}

			if (collec_target == "") {
				error += 1;
				$('#collec_target').addClass("is-invalid");
				$("#errstr").text("! Collection Target Amount is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#collec_target').removeClass("is-invalid"); 
			}

			if (billing_PI_target == "") {
				error += 1;
				$('#billing_PI_target').addClass("is-invalid"); 
				$("#errstr").text("! Billing PI Target Amount is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#billing_PI_target').removeClass("is-invalid"); 
			}

			if (expns_head == "") {
				error += 1;
				$('#expns_head + span').addClass("is-invalid"); 
				$("#errstr").text("! Expense Head is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			}else{
				$('#expns_head + span').removeClass("is-invalid"); 
			}

			if (sub_expns_head == "") {
				error += 1;
				$('#sub_expns_head + span').addClass("is-invalid"); 
				$("#errstr").text("! Sub Expense Head is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			}else{
				$('#sub_expns_head + span').removeClass("is-invalid"); 
			}

			if (sub_sub_expns_head == "") {
				error += 1;
				$('#sub_sub_expns_head + span').addClass("is-invalid");
				$("#errstr").text("! Sub Sub Expense Head is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			}else{
				$('#sub_sub_expns_head + span').removeClass("is-invalid"); 
			}

			if (Pay_sent_category == "") {
				error += 1;
				$('#Pay_sent_category + span').addClass("is-invalid");
				$("#errstr").text("! Pay Sent Category is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			}else{
				$('#Pay_sent_category + span').removeClass("is-invalid"); 
			}

			if (respnsbl_office == "") {
				error += 1;
				$('#respnsbl_office').addClass("is-invalid");
				$("#errstr").text("! Respnsbl Office is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			}else{
				$('#Pay_sent_category + span').removeClass("is-invalid"); 
			}

			if (owner_name == "") {
				error += 1;
				$('#owner_name + span').addClass("is-invalid");
				$("#errstr").text("! Owner Name is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#owner_name + span').removeClass("is-invalid"); 
			}

			if (owner_deptname == "") {
				error += 1;
				$('#owner_deptname').addClass("is-invalid");
				$("#errstr").text("! Owner Department Name is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#owner_deptname').removeClass("is-invalid"); 
			}

			if (first_level_supp == "") {
				error += 1;
				$('#first_level_supp + span').addClass("is-invalid"); 
				$("#errstr").text("! First Level Supplier is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#first_level_supp + span').removeClass("is-invalid"); 
			}

			if (secnd_level_supp == "") {
				error += 1;
				$('#secnd_level_supp + span').addClass("is-invalid"); 
				$("#errstr").text("! First Level Supplier is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#secnd_level_supp + span').removeClass("is-invalid"); 
			}

			if (tot_budget_amnt == "") {
				error += 1;
				$('#tot_budget_amnt').addClass("is-invalid"); 
				$("#errstr").text("! Total Budget Amount is Required");
				$(".errordiv").show().delay(4000).fadeOut();
			} else{
				$('#tot_budget_amnt').removeClass("is-invalid"); 
			}

			for (var i = 0; i < bsns_dept_name.length; i++) {
				var each_dept_name = bsns_dept_name[i];

				if (each_dept_name.value.trim() === '') {
					error += 1;
					$(each_dept_name).focus();
					$("#errstr").text("All Business Dept Name Fields should be filled in Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_own_name.length; i++) {
				var each_own_name = bsns_own_name[i];

				if (each_own_name.value.trim() === '') {
					error += 1;
					$(each_own_name).focus();
					$("#errstr").text("All Business Owner Name Fields should be filled in Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_frstlevlsupp.length; i++) {
				var each_frstlevlsupp = bsns_frstlevlsupp[i];

				if (each_frstlevlsupp.value.trim() === '') {
					error += 1;
					$(each_frstlevlsupp).focus();
					$("#errstr").text("All 1st Level Supervisor Fields should be filled in Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_secndlevlsupp.length; i++) {
				var each_secndlevlsupp = bsns_secndlevlsupp[i];

				if (each_secndlevlsupp.value.trim() === '') {
					error += 1;
					$(each_secndlevlsupp).focus();
					$("#errstr").text("All 2nd Level Supervisor Fields should be filled in Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_jan.length; i++) {
				var each_bdg_jan = bsns_bdg_jan[i];

				if (each_bdg_jan.value.trim() === '') {
					error += 1;
					$(each_bdg_jan).focus();
					$("#errstr").text("Amount should be filled in January Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_feb.length; i++) {
				var each_bdg_feb = bsns_bdg_feb[i];

				if (each_bdg_feb.value.trim() === '') {
					error += 1;
					$(each_bdg_feb).focus();
					$("#errstr").text("Amount should be filled in February Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_march.length; i++) {
				var each_bdg_march = bsns_bdg_march[i];

				if (each_bdg_march.value.trim() === '') {
					error += 1;
					$(each_bdg_march).focus();
					$("#errstr").text("Amount should be filled in March Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_apr.length; i++) {
				var each_bdg_apr = bsns_bdg_apr[i];

				if (each_bdg_apr.value.trim() === '') {
					error += 1;
					$(each_bdg_apr).focus();
					$("#errstr").text("Amount should be filled in April Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_may.length; i++) {
				var each_bdg_may = bsns_bdg_may[i];

				if (each_bdg_may.value.trim() === '') {
					error += 1;
					$(each_bdg_may).focus();
					$("#errstr").text("Amount should be filled in May Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_june.length; i++) {
				var each_bdg_june = bsns_bdg_june[i];

				if (each_bdg_june.value.trim() === '') {
					error += 1;
					$(each_bdg_june).focus();
					$("#errstr").text("Amount should be filled in June Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_july.length; i++) {
				var each_bdg_july = bsns_bdg_july[i];

				if (each_bdg_july.value.trim() === '') {
					error += 1;
					$(each_bdg_july).focus();
					$("#errstr").text("Amount should be filled in July Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_aug.length; i++) {
				var each_bdg_aug = bsns_bdg_aug[i];

				if (each_bdg_aug.value.trim() === '') {
					error += 1;
					$(each_bdg_aug).focus();
					$("#errstr").text("Amount should be filled in August Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_sep.length; i++) {
				var each_bdg_sep = bsns_bdg_sep[i];

				if (each_bdg_sep.value.trim() === '') {
					error += 1;
					$(each_bdg_sep).focus();
					$("#errstr").text("Amount should be filled in September Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_oct.length; i++) {
				var each_bdg_oct = bsns_bdg_oct[i];

				if (each_bdg_oct.value.trim() === '') {
					error += 1;
					$(each_bdg_oct).focus();
					$("#errstr").text("Amount should be filled in October Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_nov.length; i++) {
				var each_bdg_nov = bsns_bdg_nov[i];

				if (each_bdg_nov.value.trim() === '') {
					error += 1;
					$(each_bdg_nov).focus();
					$("#errstr").text("Amount should be filled in November Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_bdg_dec.length; i++) {
				var each_bdg_dec = bsns_bdg_dec[i];

				if (each_bdg_dec.value.trim() === '') {
					error += 1;
					$(each_bdg_dec).focus();
					$("#errstr").text("Amount should be filled in December Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			for (var i = 0; i < bsns_budgt_amnt.length; i++) {
				var each_budgt_amnt = bsns_budgt_amnt[i];

				if (each_budgt_amnt.value.trim() === '') {
					error += 1;
					$(each_budgt_amnt).focus();
					$("#errstr").text("All Amount Fields should be filled in Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
				}
			}

			$('.row-to-clone-phy').each(function(){
		        let row_id = $(this).attr('id');
		        let budgt_amnt = $('#'+row_id+' .bsns_budgt_amnt').val(),
		        	month_total = $('#'+row_id+' .bsns_month_total').val();

		        if( parseFloat(budgt_amnt)!=parseFloat(month_total) ){
		        	error += 1;
		        	$('#'+row_id+' .bsns_budgt_amnt').focus();

		        	$('#'+row_id+' .bsns_budgt_amnt').css('border','1px solid red'); 
		        	$('#'+row_id+' .bsns_month_total').css('border','1px solid red'); 

					$("#errstr").text("Amount and Total should be equal in Bussiness Budget!!");
					$(".errordiv").show().delay(4000).fadeOut();
		        } else{
		        	$('#'+row_id+' .bsns_budgt_amnt').css('border','1px solid green');
		        	$('#'+row_id+' .bsns_month_total').css('border','1px solid green'); 
		        }
			});

			if ( parseFloat(tot_month_budget) != parseFloat(tot_budget_amnt) ) {
				error += 1;
				$('#tot_budget_amnt').focus(); 
				$('#tot_month_budget').css('border','1px solid red'); 
				$("#errstr").text("Sum of budget amount <= total budget amount !!");
				$(".errordiv").show().delay(4000).fadeOut();
			}else{
				$('#tot_month_budget').css('border','1px solid green');
			}

		  	if(error > 0){
		    	return false; 
		  	}
		}
	</script>
	<!-- end of all field validaiton  -->
	<style type="text/css">
		.row-to-clone-phy{
			border: 2px dashed pink;
			margin: 10px 5px;
		}
		.is-invalid{
			border: 1px solid red;
		}
	</style>
</body>

</html>
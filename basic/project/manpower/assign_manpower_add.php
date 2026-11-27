<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once "../../new_header.php";
?>

<?php
$prid = $_GET['id'];
$session_id = $_SESSION['ERP_SESS_ID'];
if (isset($_POST['mnpwrsbmt'])) // Add query
{
	$prj_id = $_GET['id'];
	$project_manager = $_POST['project_manager'];
	$project_crdntr = $_POST['project_crdntr'];
	$site_empl = $_POST['site_empl'];
	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");	 
	$approve_status = 0;
	$approved_by = 0;
	$apprv_stage = 0;
	$remark = 'Request Raised';
	$message_his = "Manpower Assignment Added Successfully";

	$query = "INSERT INTO `prj_manpower_temp` (`unique_id`, `prj_id`, `project_manager`, `project_crdntr`, `site_empl`, `created_on`,`created_by`,  `status`,`approved_status`) VALUES ('$random', '$prj_id', '$project_manager', '$project_crdntr', '$site_empl', '$created_on','$session_id', '1','0')";
	$sql = mysqli_query($con, $query);

  	$last_id = mysqli_insert_id($con);
	
	if ($sql) {
		 $squeryl = mysqli_query($con, "INSERT INTO `prj_manpower_history`(`prjm_id`, `dtlmsg`,`status`, `approve_by`, `approve_date`,  `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$last_id','$message_his','$approve_status','$session_id','$created_on','$remark','$apprv_stage','$ip_address','','')");

		$sup = count($_POST['company_supervisor']);
		// echo $sup;exit;

		for ($k = 0; $k < $sup; $k++) {
			$company_supervisor = $_POST['company_supervisor'][$k];

			$querys = "INSERT INTO `prj_supervisor_assign_temp` (`company_supervisor`, `unique_id`,`created_by`,`created_on`, `status`,`approved_status`) VALUES ('$company_supervisor', '$random','$session_id','$created_on', '1','0')";

			$sqls = mysqli_query($con, $querys);
		}

		if (isset($_POST['choose_assign'])) {
			$nm = count($_POST['choose_assign']); //2
			// echo $nm;exit;
			for ($i = 0; $i < $nm; $i++) {
				$numat = $_POST['choose_assign'][$i];

				$did = $_POST["did$numat"];
				$bid = $_POST["bid$numat"];
				$gid = $_POST["gid$numat"];
				$vid = $_POST["vid$numat"];
				$habitat = $_POST["habitat$numat"];

				//$prid = $_GET['id'];
				//echo "SELECT y.`company_supervisor` FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y WHERE x.`prj_id` = $prid AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ";exit;
				$cs = mysqli_query($con, "SELECT y.`company_supervisor` FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y WHERE x.`prj_id` = $prid AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
				$new_cnt = mysqli_num_rows($cs); //2
				// echo $new_cnt;exit;

				for ($m = 0; $m < $new_cnt; $m++) {
					if (isset($_POST["bms_check$m$numat"])) {
						$bms_check[] = $_POST["bms_check$m$numat"];
					}
				}
				$im = implode(",", $bms_check);

			 $new_query = "INSERT INTO `prj_manpower_person_assign_temp` (`unique_id`, `did`, `bid`, `gid`, `vid`, `habitat`, `sprv_assign`,`created_by`,`created_on`, `status`,`approved_status`) VALUES ('$random' , '$did', '$bid', '$gid', '$vid', '$habitat', '$im','$session_id','$created_on', '1','0')";

				$new_sql = mysqli_query($con, $new_query);
				unset($bms_check);
			}
		}
	}
	  if($sql){
      $msg = "Manpower Assigned Successfully.";
      echo "<script>
              alert('$msg');
              window.location.href = 'assign_manpower_user.php';
          </script>";
    } else {
      $msgel = "Error Assigning Manpower";
      echo "<script>alert('$msgel');</script>";
    }
}
?>

<?php
if (isset($_POST['upmnpwrsbmt'])) // Add query
{

	$prj_id = $_GET['pid'];
	$project_manager = $_POST['project_manager'];
	$project_crdntr = $_POST['project_crdntr'];
	$site_empl = $_POST['site_empl'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_GET['unique_id'];

	$query = "UPDATE `prj_manpower_temp` SET `unique_id`= '$random', `prj_id`='$prj_id', `project_manager`='$project_manager' ,`project_crdntr`='$project_crdntr',`site_empl`='$site_empl',`created_on`='$created_on',`status`='1' WHERE unique_id = '$random' ";

	$sql = mysqli_query($con, $query);

	if ($sql) {

		$del1 = mysqli_query($con, "DELETE FROM `prj_supervisor_assign_temp` WHERE `unique_id` = '$random'");
		$del2 = mysqli_query($con, "DELETE FROM `prj_manpower_person_assign_temp` WHERE `unique_id` = '$random'");

		$sup = count($_POST['company_supervisor']);

		for ($k = 0; $k < $sup; $k++) {
			$company_supervisor = $_POST['company_supervisor'][$k];

			$querys = "INSERT INTO `prj_supervisor_assign_temp` (`company_supervisor`, `unique_id`) VALUES ('$company_supervisor', '$random')";

			$sqls = mysqli_query($con, $querys);
		}

		if (isset($_POST['choose_assign'])) {
			$nm = count($_POST['choose_assign']); //2
			for ($i = 0; $i < $nm; $i++) {
				$numat = $_POST['choose_assign'][$i];


				$did = $_POST["did$numat"];
				$bid = $_POST["bid$numat"];
				$gid = $_POST["gid$numat"];
				$vid = $_POST["vid$numat"];
				$habitat = $_POST["habitat$numat"];


				$prid = $_GET['pid'];
				$cs = mysqli_query($con, "SELECT y.`company_supervisor` FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y WHERE x.`prj_id` = $prid AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
				$new_cnt = mysqli_num_rows($cs); //2
				//echo $new_cnt;

				for ($m = 0; $m < $new_cnt; $m++) {
					if (isset($_POST["bms_check$m$numat"])) {
						$bms_check[] = $_POST["bms_check$m$numat"];
					}
				}
				$im = implode(",", $bms_check);

				$new_query = "INSERT INTO `prj_manpower_person_assign_temp` (`unique_id`, `did`, `bid`, `gid`, `vid`, `habitat`, `sprv_assign`) VALUES ('$random' , '$did', '$bid', '$gid', '$vid', '$habitat', '$im')";

				$new_sql = mysqli_query($con, $new_query);
				unset($bms_check);
			}
		}
	}

	if($sql){
      $msg = "Manpower Assignment Updated Successfully..";
      echo "<script>
              alert('$msg');
              window.location.href = 'assign_manpower_user.php';
          </script>";
    } else {
      $msgel = "Error Updating Manpower";
      echo "<script>alert('$msgel');</script>";
    }
}
?>
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- Selectize -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- Selectize -->

<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
<link href="../../css/startmin.css" rel="stylesheet">

<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<script>
	$(document).ready(function() {
		startclock();
	})
</script>

<?php
if (isset($_GET['id'])) {
	$sel = "SELECT * from mstr_emp WHERE status= '1'";
	$res = mysqli_query($con, $sel);
}
?>

<?php
if (isset($_GET['pid'])) {
	$sel = "SELECT * from mstr_emp WHERE status= '1'";
	$res = mysqli_query($con, $sel);
}
?>


<script>
	// Form Validation
	$(document).ready(function() {

		$("#mnpwrsbmt").click(function() {

			var list_of_work = $("#list_of_work").val();
			var type_of_work = $("#type_of_work").val();
			var quantity = $("#quantity").val();
			var project_manager = $("#project_manager").val();
			var company_supervisor = $("#company_supervisor").val();
			//var vendor_supervisor = $("#vendor_supervisor").val();
			var site_incharge = $("#site_incharge").val();

			//sDate = new Date(sdate); // For validating which date is greater than.
			//cDate = new Date(cdate); // For validating which date is greater than.

			// Checking for Blank Fields.

			if (list_of_work == '') {
				$('#list_of_work').css("border", "2px solid #ec1313");
				alert("Select List of Work");
				$('#list_of_work').focus();
				return false;
			} else if (type_of_work == '') {
				$('#list_of_work').css("border", "1px solid #D3D3D3");

				$('#type_of_work').css("border", "2px solid #ec1313");
				alert("Enter Type of Work");
				$('#type_of_work').focus();
				return false;
			} else if (quantity == '') {
				$('#list_of_work,#type_of_work').css("border", "1px solid #D3D3D3");

				$('#quantity').css("border", "2px solid #ec1313");
				alert("Enter Quantity");
				$('#quantity').focus();
				return false;
			} else if (project_manager == '') {
				$('#list_of_work,#type_of_work,#quantity').css("border", "1px solid #D3D3D3");

				$('#project_manager').css("border", "2px solid #ec1313");
				alert("Select Project Manager");
				$('#project_manager').focus();
				return false;
			} else if (company_supervisor == '') {
				$('#list_of_work,#type_of_work,#quantity,#project_manager').css("border", "1px solid #D3D3D3");

				$('#company_supervisor').css("border", "2px solid #ec1313");
				alert("Select Company Supervisor");
				$('#company_supervisor').focus();
				return false;
			}
			// else if( vendor_supervisor ==''){
			// $('#list_of_work,#type_of_work,#quantity,#project_manager,#company_supervisor').css("border","1px solid #D3D3D3");

			// $('#vendor_supervisor').css("border","2px solid #ec1313");
			// alert("Select Vendor Supervisor");
			// $('#vendor_supervisor').focus();
			// return false;
			// }
			else if (site_incharge == '') {
				$('#list_of_work,#type_of_work,#quantity,#project_manager,#company_supervisor').css("border", "1px solid #D3D3D3");

				$('#site_incharge').css("border", "2px solid #ec1313");
				alert("Select Site Incharge");
				$('#site_incharge').focus();
				return false;
			} else {
				return true;
			}

		});
	});
</script>

<script>
	$(document).ready(function() {
		$('#project_manager,#project_crdntr,#site_empl,#company_supervisor').selectize({
			sortField: 'text'
		});
	});
</script>
<?php if (isset($_GET['id'])) { ?>
	<script>
		$(document).ready(function() {
			$("#company_supervisor").change(function() {
				var cs_id = $('#company_supervisor').val();
				//alert(cs_id);
				var p_id = <?php $pr = $_GET['id'];
							echo $pr; ?>;
				var spji = $('#spj_id').val();
				if (cs_id != "") {
					$.ajax({
						url: "getmnpwr_prj.php",
						data: {
							csv_id: cs_id,
							prj: p_id,
							spj: spji
						},
						type: 'POST',
						success: function(response) {
							var resp = $.trim(response);
							$("#mnpwr_prj").html(resp);
						}
					});
				} else {
					$("#mnpwr_prj").html("<p>NO RECORDS FOUND</p>");
				}
			});
		});
	</script>
<?php } ?>

<?php if (isset($_GET['pid'])) { ?>

	<script>
		$(document).ready(function() {
			var cs_id = $('#company_supervisor').val();
			var p_id = <?php $pr = $_GET['pid'];
						echo $pr; ?>;
			var spji = $('#spj_id').val();

			if (cs_id != "") {
				$.ajax({
					url: "getmnpwr_prj.php",
					data: {
						csv_id1: cs_id,
						prj1: p_id,
						spj: spji
					},
					type: 'POST',
					success: function(response) {
						var resp = $.trim(response);
						$("#mnpwr_prj").html(resp);
					}
				});
			}

			$("#company_supervisor").change(function() {
				var cs_id = $('#company_supervisor').val();
				var p_id = <?php $pr = $_GET['pid'];
							echo $pr; ?>;
				var spji = $('#spj_id').val();
				if (cs_id != "") {
					$.ajax({
						url: "getmnpwr_prj.php",
						data: {
							csv_id1: cs_id,
							prj1: p_id,
							spj: spji
						},
						type: 'POST',
						success: function(response) {
							var resp = $.trim(response);
							$("#mnpwr_prj").html(resp);
						}
					});
				} else {
					$("#mnpwr_prj").html("<p>NO RECORDS FOUND</p>");
				}
			});
		});
	</script>
<?php } ?>

<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
			<h4 class="alert-success p-3 fw-bolder text-center">
				Assign Manpower
				<span class="float-right list_icon mt-1">
					<a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
				</span>
			</h4>
		</div>
	</div>
	<br>

	<?php
	if (isset($_GET['id'])) {
		$pr_ide = $_GET['id'];
		$pque = mysqli_query($con, "SELECT y.`pname`,y.`id`,a.`spname`,a.`id` as spi FROM `prj_order` x, `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.`id` = $pr_ide AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.`project_name` = y.`id` ");
		$prjct_nm = mysqli_fetch_object($pque);
	} else {
		$pr_ided = $_GET['pid'];
		$pqued = mysqli_query($con, "SELECT y.`pname`,y.`id`,a.`spname`,a.`id` as spi FROM `prj_order` x, `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.`id` = $pr_ided AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.`project_name` = y.`id` ");
		$prjct_nmd = mysqli_fetch_object($pqued);
	}
	?>

	<div style="border: 3px double burlywood;border-radius: 15px 30px;width: 50%;">
		<div style="margin:10px;">
			<h6>
				<b>Project Name: <?php if (isset($_GET['id'])) {
				echo $prjct_nm->pname;} else {echo $prjct_nmd->pname;} ?></b>
			</h6>
			<input type="hidden" name="prj_id" id="prj_id" value="<?php echo $_GET['id']; ?>">
		</div>

		<div style="margin:10px;">
			<h6>
				<b>Sub Project Name: <?php if (isset($_GET['id'])) {
				echo $prjct_nm->spname;} else {echo $prjct_nmd->spname;} ?></b>
			</h6>
			<input type="hidden" name="spj_id" id="spj_id" value="<?php echo $prjct_nm->spi; ?>">
		</div>
	</div>
	<br>

	<!-- /.row -->
	<div class="row">
		<!-- Body Starts Here -->
		<form name="form" method="post" class="forms-sample" style="margin-top: 60px;">

			<fieldset>
				<div class="col-lg-12 prjmngr">
					<?php if (!isset($_GET['pid'])) { ?>
						<div class="col-lg-12">
							<?php
							$sel = "SELECT * from mstr_emp WHERE status= '1'";
							$res = mysqli_query($con, $sel);

							$sel1 = "SELECT * from mstr_emp WHERE status= '1'";
							$res1 = mysqli_query($con, $sel1);

							$sel2 = "SELECT * from mstr_emp WHERE status= '1'";
							$res2 = mysqli_query($con, $sel2);
							?>

							<?php
							if (isset($_GET['id'])) {
								$gt_new = $_GET['id'];
								$slct = mysqli_query($con, "SELECT * FROM prj_manpower_temp WHERE prj_id = '$gt_new'");
								$cntw = mysqli_num_rows($slct);
							}
							?>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_manager">Project Manager</label>
									<select name="project_manager" id="project_manager" class="form-control">
										<?php
										if ($cntw > 0) {

											$pm = mysqli_query($con, "SELECT y.`fullname`,y.`id` FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id` = '$gt_new' AND x.`project_manager` = y.`id` ");
											$ft_pm = mysqli_fetch_object($pm);

											echo "<option value='" . $ft_pm->id . "'>" . $ft_pm->fullname . "</option>";
										}
										?>
										<option value="">Select Project Manager</option>
										<?php while ($row = mysqli_fetch_object($res)) { ?>
										<?php echo "<option value='" . $row->id . "'>" . $row->fullname . "</option>";
										} ?>
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_manager">Project Coordinator</label>
									<select name="project_crdntr" id="project_crdntr" class="form-control">
										<?php
										if ($cntw > 0) {

											$pm1 = mysqli_query($con, "SELECT y.`fullname`,y.`id` FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id` = '$gt_new' AND x.`project_crdntr` = y.`id` ");
											$ft_pm1 = mysqli_fetch_object($pm1);

											echo "<option value='" . $ft_pm1->id . "'>" . $ft_pm1->fullname . "</option>";
										}
										?>
										<option value="">Select Project Coordinator</option>
										<?php while ($row1 = mysqli_fetch_object($res1)) { ?>
										<?php echo "<option value='" . $row1->id . "'>" . $row1->fullname . "</option>";
										} ?>
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="site_empl">SI/SE</label>
									<select name="site_empl" id="site_empl" class="form-control">
										<?php
										if ($cntw > 0) {

											$pm2 = mysqli_query($con, "SELECT y.`fullname`,y.`id` FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id` = '$gt_new' AND x.`site_empl` = y.`id` ");
											$ft_pm2 = mysqli_fetch_object($pm2);

											echo "<option value='" . $ft_pm2->id . "'>" . $ft_pm2->fullname . "</option>";
										}
										?>
										<option value="">Select SI/SE</option>
										<?php while ($row2 = mysqli_fetch_object($res2)) { ?>
										<?php echo "<option value='" . $row2->id . "'>" . $row2->fullname . "</option>";
										} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-3">
								<?php
								$sel = "SELECT * from mstr_emp WHERE status= '1'";
								$res = mysqli_query($con, $sel);
								?>
								<div class="form-group">
									<label for="company_supervisor">Project Supervisor</label>
									<select name="company_supervisor[]" id="company_supervisor" class="form-control" data-placeholder="Select Supervisor" multiple>
										<?php
										if (isset($_GET['id'])) {
											$gt_new = $_GET['id'];
											$slct1 = mysqli_query($con, "SELECT y.* FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y WHERE x.`prj_id` = '$gt_new' AND x.`unique_id` = y.`unique_id` ");
											$cntw1 = mysqli_num_rows($slct1);

											if ($cntw1 > 0) {

												$sprv = mysqli_query($con, "SELECT z.`fullname`, z.`id` FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y, `mstr_emp` z WHERE x.`prj_id` = '$gt_new' AND x.`unique_id` = y.`unique_id` AND y.`company_supervisor` = z.`id` ");
												while ($ftch_sprv = mysqli_fetch_object($sprv)) {
													echo "<option value='" . $ftch_sprv->id . "' selected>" . $ftch_sprv->fullname . "</option>";
												}
											}
										}
										?>
										<option value="">Select Project Supervisor</option>
										<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] . "'>" . $row['fullname'] . "</option>";
										} ?>
									</select>
								</div>
							</div>
						</div>
					<?php } ?>

					<?php if (isset($_GET['pid'])) { ?>
						<div class="col-lg-12">
							<?php
							$sel = "SELECT * from mstr_emp WHERE status= '1'";
							$res = mysqli_query($con, $sel);

							$sel1 = "SELECT * from mstr_emp WHERE status= '1'";
							$res1 = mysqli_query($con, $sel1);

							$sel2 = "SELECT * from mstr_emp WHERE status= '1'";
							$res2 = mysqli_query($con, $sel2);
							?>

							<?php
							if (isset($_GET['pid'])) {
								$gt_new = $_GET['pid'];
								$slct = mysqli_query($con, "SELECT * FROM prj_manpower_temp WHERE prj_id = '$gt_new'");
								$cntw = mysqli_num_rows($slct);
							}
							?>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_manager">Project Manager</label>
									<select name="project_manager" id="project_manager" class="form-control">
										<?php
										if ($cntw > 0) {

											$pm = mysqli_query($con, "SELECT y.`fullname`,y.`id` FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id` = '$gt_new' AND x.`project_manager` = y.`id` ");
											$ft_pm = mysqli_fetch_object($pm);

											echo "<option value='" . $ft_pm->id . "'>" . $ft_pm->fullname . "</option>";
										}
										?>
										<option value="">Select Project Manager</option>
										<?php while ($row = mysqli_fetch_object($res)) { ?>
										<?php echo "<option value='" . $row->id . "'>" . $row->fullname . "</option>";
										} ?>
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_manager">Project Coordinator</label>
									<select name="project_crdntr" id="project_crdntr" class="form-control">
										<?php
										if ($cntw > 0) {

											$pm1 = mysqli_query($con, "SELECT y.`fullname`,y.`id` FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id` = '$gt_new' AND x.`project_crdntr` = y.`id` ");
											$ft_pm1 = mysqli_fetch_object($pm1);

											echo "<option value='" . $ft_pm1->id . "'>" . $ft_pm1->fullname . "</option>";
										}
										?>
										<option value="">Select Project Coordinator</option>
										<?php while ($row1 = mysqli_fetch_object($res1)) { ?>
										<?php echo "<option value='" . $row1->id . "'>" . $row1->fullname . "</option>";
										} ?>
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="site_empl">SI/SE</label>
									<select name="site_empl" id="site_empl" class="form-control">
										<?php
										if ($cntw > 0) {

											$pm2 = mysqli_query($con, "SELECT y.`fullname`,y.`id` FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`prj_id` = '$gt_new' AND x.`site_empl` = y.`id` ");
											$ft_pm2 = mysqli_fetch_object($pm2);

											echo "<option value='" . $ft_pm2->id . "'>" . $ft_pm2->fullname . "</option>";
										}
										?>
										<option value="">Select SI/SE</option>
										<?php while ($row2 = mysqli_fetch_object($res2)) { ?>
										<?php echo "<option value='" . $row2->id . "'>" . $row2->fullname . "</option>";
										} ?>
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<?php
								$sel = "SELECT * from mstr_emp WHERE status= '1'";
								$res = mysqli_query($con, $sel);
								?>
								<div class="form-group">
									<?php
									if (isset($_GET['pid'])) {
										$gt_new = $_GET['pid'];
										$slct1 = mysqli_query($con, "SELECT y.* FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y WHERE x.`prj_id` = '$gt_new' AND x.`unique_id` = y.`unique_id` ");
										$cntw1 = mysqli_num_rows($slct1);

										if ($cntw1 > 0) {

											$sprv = mysqli_query($con, "SELECT z.`fullname`, z.`id` FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y, `mstr_emp` z WHERE x.`prj_id` = '$gt_new' AND x.`unique_id` = y.`unique_id` AND y.`company_supervisor` = z.`id` ");
											while ($ftch_sprv = mysqli_fetch_object($sprv)) {
												$ftc[] = $ftch_sprv->id;
											}
											$ert = implode($ftc . ',');
									?>
											<input type="hidden" name="spv_as" id="spv_as" value="<?php echo $ert; ?>">

									<?php
										}
									}
									?>
									<label for="company_supervisor">Project Supervisor</label>
									<select name="company_supervisor[]" id="company_supervisor" class="form-control" data-placeholder="Select Supervisor" multiple>
										<?php
										if (isset($_GET['pid'])) {
											$gt_new = $_GET['pid'];
											$slct1 = mysqli_query($con, "SELECT y.* FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y WHERE x.`prj_id` = '$gt_new' AND x.`unique_id` = y.`unique_id` ");
											$cntw1 = mysqli_num_rows($slct1);

											if ($cntw1 > 0) {

												$sprv = mysqli_query($con, "SELECT z.`fullname`, z.`id` FROM `prj_manpower_temp` x, `prj_supervisor_assign_temp` y, `mstr_emp` z WHERE x.`prj_id` = '$gt_new' AND x.`unique_id` = y.`unique_id` AND y.`company_supervisor` = z.`id` ");
												while ($ftch_sprv = mysqli_fetch_object($sprv)) {
													echo "<option value='" . $ftch_sprv->id . "' selected>" . $ftch_sprv->fullname . "</option>";
												}
											}
										}
										?>
										<option value="">Select Project Supervisor</option>
										<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] . "'>" . $row['fullname'] . "</option>";
										} ?>
									</select>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>
			</fieldset>
			<br><br>

			<div class="col-lg-12" id="mnpwr_prj" style="margin-top: 10px;"></div>

			<div class="col-lg-12">
				<input type="submit" name="<?php if (isset($_GET['unique_id'])) {
				echo "upmnpwrsbmt";} else {echo "mnpwrsbmt";
				} ?>" id="mnpwrsbmt" value="<?php if (isset($_GET['unique_id'])) {echo "UPDATE";} else {echo "ASSIGN";
				} ?>" class="btn btn-success mr-2" style="float:right;">
			</div>
		</form>
	</div>
</div>
		<!-- /#page-wrapper -->
		<?php require_once('../../new_footer.php'); ?>
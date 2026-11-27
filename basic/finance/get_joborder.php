<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

$vendnm = $_REQUEST['vendnm'];
// $subprojstr = $_REQUEST['subprojstr'];   // before choose of job order there we can't find a particular subproject no need
$billstate = $_REQUEST['billstate'];  // this is added 09-11-2024 #sree for filter state wise Job order
$pjid = $_REQUEST['pjid'];

if (isset($_REQUEST['org'])) {
	$org = $_REQUEST['org'];
	$orgs = "AND orgn='$org'";
} else {
	$orgs = "";
}

?>

<select class="form-control select2" name="jobordr" id="jobordr">
	<option value="">Select Job-order</option>
	<?php
	//jo_status: 0=Active, 1=cancelled, 2=closed
	$matt = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE vendor='$vendnm' AND  proj_id='$pjid' $orgs AND jon!='' AND state = '$billstate'  AND (jo_status='0' OR jo_status='2') AND app_status ='1' AND block_req_raise !='1' ");  //AND raise_reqs !='1' Closed Job order also need to show as per sushant sir discussion on 17-09-2026 if they given any work update
	while ($rowms = mysqli_fetch_object($matt)) {
		$joid = $rowms->id;
		$jon = $rowms->jon;
	?>
		<option value="<?php echo $joid; ?>"><?php echo $jon; ?></option>
	<?php } ?>
</select>

<script type="text/javascript">
	$(document).ready(function() {
		$('.select2').select2();
	});
	$("#jobordr").change(function() {
		var jobordrid = $(this).val();
		if (jobordrid != '') {
			$.ajax({
				url: "util3.php",
				type: "POST",
				data: {
					action: "getSubPrjfromJobordr",
					jobordrid: jobordrid
				},
				success: function(res) {
					console.log(res);
					$(".subproj").html(res);
				}
			});
			$("#mat_dtl_div").show();
		} else {
			$("#mat_dtl_div").hide();
		}
	});
</script>
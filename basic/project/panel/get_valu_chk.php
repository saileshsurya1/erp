<?php include("../../config.php"); ?>
<?php
$id = $_POST['p_id'];
$subid = $_POST['sid'];
if(isset($_POST['p_id'])) { ?>
	
	<?php
		$sel = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_valuation` WHERE `project_id` = $id AND `subprj_id` = $subid AND `status` = '1'");

		$countn = mysqli_num_rows($sel);

		if($countn > 0){

			$selfetch = mysqli_fetch_object($sel);

			$pid = $selfetch->project_id;
			$soid = $selfetch->subprj_id;
		}

		$sels = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_bms_valuation` WHERE `project_id` = $id AND `subprj_id` = $subid AND `status` = '1'");

		$countno = mysqli_num_rows($sels);

		if($countno > 0){

			$selfetchs = mysqli_fetch_object($sels);

			$prid = $selfetchs->project_id;
			$sbid = $selfetchs->subprj_id;
		}

	?>


	<div class="col-lg-12">
		<div class="col-lg-3"><br>
			<a href="project_valuation.php?prj_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-primary" <?php if($countn > 0 && $pid == $id && $soid == $subid){echo "disabled";} ?>><?php if($countn > 0 && $pid == $id && $soid == $subid){echo"Project Valuation Completed";}else{echo "Project Valuation";} ?> </a>
		</div>

		<div class="col-lg-3"><br>
			<a href="bms_valuation.php?prj_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-success" <?php if($countno > 0 && $prid == $id && $sbid == $subid){echo "disabled";} ?>><?php if($countno > 0 && $prid == $id && $sbid == $subid){echo"Billing Milestone Valuation Completed";}else{echo "Billing Milestone Valuation";} ?></a>
		</div>
	</div>

<?php   } ?>

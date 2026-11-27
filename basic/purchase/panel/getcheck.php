<?php include("../../config.php"); ?>
<?php
$id = $_POST['p_id'];
$subid = $_POST['sid'];
if(isset($_POST['p_id'])) { ?>
	
	<?php
		$sel = mysqli_query($con, "SELECT `project_name`,`sub_id` FROM `prj_ppr_project` WHERE `project_name` = $id AND `sub_id` = $subid AND `status` = '1'");

		$countn = mysqli_num_rows($sel);

		if($countn > 0){

			$selfetch = mysqli_fetch_object($sel);

			$pid = $selfetch->project_name;
			$soid = $selfetch->sub_id;
		}

		$sels = mysqli_query($con, "SELECT `project_name`,`sub_id` FROM `prj_site_plan` WHERE `project_name` = $id AND `sub_id` = $subid AND `status` = '1'");

		$countno = mysqli_num_rows($sels);

		if($countno > 0){

			$selfetchs = mysqli_fetch_object($sels);

			$prid = $selfetchs->project_name;
			$sbid = $selfetch->sub_id;
		}

	?>


	<div class="col-lg-12">
		<div class="col-lg-5"><br>
		<a href="project_planning.php?plan_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-primary" <?php if($countn > 0 && $pid == $id && $soid == $subid){echo "disabled";} ?>><?php if($countn > 0 && $pid == $id && $soid == $subid){echo"Sub Work Planning Completed";}else{echo "Sub Work Planning";} ?> </a>
	</div>

	<div class="col-lg-5" style="margin-left: -200px;"><br>
		<a href="site_planning.php?plan_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-warning" <?php if($countno > 0 && $prid == $id && $sbid == $subid){echo "disabled";} ?>><?php if($countno > 0 && $prid == $id && $sbid == $subid){echo"Site Work Planning Completed";}else{echo "Site Work Planning";} ?></a>
	</div>
	</div>

<?php   } ?>

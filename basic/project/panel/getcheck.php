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

		$selw = mysqli_query($con, "SELECT `prj_id`,`sp_id` FROM `prj_work_plan` WHERE `prj_id` = $id AND `sp_id` = $subid AND `status` = '1'");

		$countw = mysqli_num_rows($selw);

		if($countw > 0){

			$selfetchw = mysqli_fetch_object($selw);

			$prjid = $selfetchw->prj_id;
			$subpid = $selfetch->sub_id;
		}

		$selmat = mysqli_query($con, "SELECT `prj_id`,`sp_id` FROM `prj_material_plan` WHERE `prj_id` = $id AND `sp_id` = $subid AND `status` = '1'");

		$countmat = mysqli_num_rows($selmat);

		if($countmat > 0){

			$selfetchmat = mysqli_fetch_object($selmat);

			$prjidm = $selfetchmat->prj_id;
			$subpidm = $selfetchmat->sp_id;
		}

		$selven = mysqli_query($con, "SELECT `prj_id`,`sp_id` FROM `prj_vendor_plan` WHERE `prj_id` = $id AND `sp_id` = $subid AND `status` = '1'");

		$countven = mysqli_num_rows($selven);

		if($countven > 0){

			$selfetchven = mysqli_fetch_object($selven);

			$prjidve = $selfetchven->prj_id;
			$subpidve = $selfetchven->sp_id;
		}

	?>


	<div class="col-lg-12">
		<div class="col-lg-3"><br>
			<a href="project_planning.php?plan_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-primary" <?php if($countn > 0 && $pid == $id && $soid == $subid){echo "disabled";} ?>><?php if($countn > 0 && $pid == $id && $soid == $subid){echo"Billing Milestone Planning Completed";}else{echo "Billing Milestone Planning";} ?> </a>
		</div>

		<!-- <div class="col-lg-3"><br>
			<a href="site_planning.php?plan_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-warning" <?php if($countno > 0 && $prid == $id && $sbid == $subid){echo "disabled";} ?>><?php if($countno > 0 && $prid == $id && $sbid == $subid){echo"Site Work Planning Completed";}else{echo "Site Work Planning";} ?></a>
		</div> -->
		<!-- <div class="col-lg-3"><br>
			<a href="work_planning.php?plan_id=<?php //echo $id;?>&sub_id=<?php //echo $subid;?>" class="btn btn-success" <?php //if($countw > 0 && $prjid == $id && $subpid == $subid){echo "disabled";} ?>><?php //if($countw > 0 && $prjid == $id && $subpid == $subid){echo"Work Planning Completed";}else{echo "Work Plan";} ?></a>
		</div>
		<div class="col-lg-3"><br>
			<a href="mtrl_planning.php?plan_id=<?php //echo $id;?>&sub_id=<?php //echo $subid;?>" class="btn btn-danger" <?php //if($countmat > 0 && $prjidm == $id && $subpidm == $subid){echo "disabled";} ?>><?php //if($countmat > 0 && $prjidm == $id && $subpidm == $subid){echo"Material Planning Completed";}else{echo "Material Plan";} ?></a>
		</div>
		<div class="col-lg-3"><br>
			<a href="vendor_planning.php?plan_id=<?php //echo $id;?>&sub_id=<?php //echo $subid;?>" class="btn btn-success" <?php //if($countven > 0 && $prjidve == $id && $subpidve == $subid){echo "disabled";} ?>><?php //if($countven > 0 && $prjidve == $id && $subpidve == $subid){echo"Vendor Planning Completed";}else{echo "Vendor Plan";} ?></a>
		</div> -->
	</div>

<?php   } ?>

<?php include("../config.php"); ?>

<?php
	
	if(isset($_POST['vndr'])) {

		$vndrid = mysqli_real_escape_string($con, $_POST['vndr']);

		$prjqr = mysqli_query($con, "SELECT x.*,y.pname,y.id as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`vendor`='$vndrid' GROUP BY y.pname");
		if (mysqli_num_rows($prjqr) > 0) {
			echo "<option value=''>--- Pick A Project ---</option>";
			while ($fthprj = mysqli_fetch_object($prjqr)) {
				echo "<option value='".$fthprj->pid."'>".$fthprj->pname."</option>";
			}
		}
		else {
			echo "<option value=''>No Project Found</option>";
		}
	}
?>
<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	$hab_nm = $_POST['hab_nm'];
	//$vlg = $_POST['vlg'];

	if(isset($_POST['p_id'])) { 

		$sln = mysqli_query($con,"SELECT x.`unique_id` FROM `prj_order` x, `prj_order_details` y WHERE x.`project_name` = $id AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = $s_id ");
		$ftcn = mysqli_fetch_object($sln);

		$sln1 = mysqli_query($con,"SELECT qty FROM `prj_order_add` WHERE unique_id = '$ftcn->unique_id' AND habitatname = '$hab_nm'");
		$ftcn1 = mysqli_fetch_object($sln1);

		$sln2 = mysqli_query($con,"SELECT SUM(wrkng_unit) as smcmt FROM prj_dpr_subwork WHERE project_name = $id AND sub_prj_id = $s_id AND habitat = '$hab_nm' AND activity = 'Completed' ");
		$ftcn2 = mysqli_fetch_object($sln2);

		$sln3 = mysqli_query($con,"SELECT SUM(wrkng_unit) as wrkcmt FROM prj_dpr_subwork WHERE project_name = $id AND sub_prj_id = $s_id AND habitat = '$hab_nm' AND activity = 'Partial' ");
		$ftcn3 = mysqli_fetch_object($sln3);
		$wrkunt = $ftcn3->wrkcmt;

		$lft = $ftcn1->qty - $ftcn2->smcmt;

		echo $ftcn1->qty.'*'.$wrkunt;		
 	} 
?>



<?php  
	include_once("../../config.php");
	if(isset($_POST["habi"])) {  
		$p_id = $_POST['prj'];
		$sp_id = $_POST['sprj'];
		$vlg_id = $_POST['vlg'];
		$habi_id = $_POST['habi'];

		$sln = mysqli_query($con,"SELECT x.`unique_id` FROM `prj_order` x, `prj_order_details` y WHERE x.`project_name` = $p_id AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = $sp_id ");
		$ftcn = mysqli_fetch_object($sln);

		$sln1 = mysqli_query($con,"SELECT qty FROM `prj_order_add` WHERE unique_id = '$ftcn->unique_id' AND habitatname = '$habi_id'");
		$ftcn1 = mysqli_fetch_object($sln1);

		$sln2 = mysqli_query($con,"SELECT SUM(wrkng_unit) as smcmt FROM prj_dpr_subwork WHERE project_name = $p_id AND sub_prj_id = $sp_id AND habitat = '$habi_id' AND activity = 'Partial' ");
		$ftcn2 = mysqli_fetch_object($sln2);

		$sln3 = mysqli_query($con,"SELECT SUM(cmplt_unit) as cmunit FROM prj_dpr_subwork WHERE project_name = $p_id AND sub_prj_id = $sp_id AND habitat = '$habi_id' AND activity = 'Completed' ");
		$ftcn3 = mysqli_fetch_object($sln3);

		$dev_data = array();
		//while( $rows = mysqli_fetch_assoc($resultset) ) {
			$dev_data = $ftcn1;           
		//}  	
		echo json_encode($dev_data);
	}  


?>
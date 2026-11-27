<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['subprjid']) && isset($_POST['joucd'])) {

		$spid = mysqli_real_escape_string($con, $_POST['subprjid']);
		$joucd = mysqli_real_escape_string($con, $_POST['joucd']);
		$bmsqr = mysqli_query($con, "SELECT * FROM `prj_joborder_req_dtls` WHERE `sub_proj_id`='$spid' AND `uniqcode`='$joucd'");
		if (mysqli_num_rows($bmsqr) > 0) {
			echo "<option value=''>--- Pick A BMS ---</option>";
			while ($fthbms = mysqli_fetch_object($bmsqr)) {
				$jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `uniqval`='$joucd'");
				$jobdtls = mysqli_fetch_object($jobreqdtls);
				$job_type = $jobdtls->joborder_type;
				if($job_type == 2 || $job_type == 3 || $job_type == 6){
                 $bmstable = 'prj_sub_bms_rate';
               }else{
                  $bmstable = 'prj_sub_bms';
               }
				$bmsid = $fthbms->bm;
				$bmsnmqr = mysqli_query($con, "SELECT * FROM `".$tablename."` WHERE `id`='$bmsid'");
				$rowcount = mysqli_num_rows( $bmsnmqr );
				if($rowcount > 0 && isset($bmsnmqr)){
					$bmsnm = mysqli_fetch_object($bmsnmqr);
					echo "<option value='$bmsid'>";if($bmsnm->sub_bms !=''){ echo $bmsnm->sub_bms;}else{ echo "Name Not Available";}"</option>";
				}
			}
		}
		else {
			echo "<option value=''>No BMS Found</option>";
		}
	}
?>
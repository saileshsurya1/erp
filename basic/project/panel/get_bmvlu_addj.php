<?php include("../../config.php"); ?>
<?php
	$id = $_POST['pid'];
	$s_id = $_POST['s_id'];
	$sp_id = $_POST['sp_id'];
	$vndr_id = $_POST['vndr_id'];
	$prcnt = $_POST['prcnt'];
	//$habt = $_POST['habt'];
	$jo_no = $_POST['jo_no'];
	if(isset($_POST['pid'])) { 

			// $selb = "SELECT y.`total`,y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = $id AND x.`vendor` = $vndr_id AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = $sp_id AND y.`bm` = $s_id AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'";

			// $resb = mysqli_query($con,$selb);
			// $fetc = mysqli_fetch_object($resb);

		    $sumval="SELECT SUM(total) as total,qty FROM prj_joborder_req_dtls
			LEFT JOIN prj_joborder_req ON prj_joborder_req.uniqval = prj_joborder_req_dtls.uniqcode  
			WHERE prj_joborder_req.proj_id= '$id' AND prj_joborder_req_dtls.bm='$s_id' AND prj_joborder_req.jon='$jo_no' AND prj_joborder_req.first_stage_approve = '1' AND prj_joborder_req.second_stage_approve = '1'";
			$sumvalsql = mysqli_query($con,$sumval);
			$fetc = mysqli_fetch_object($sumvalsql);

				echo $fetc->total*$prcnt/100;

		}
?>



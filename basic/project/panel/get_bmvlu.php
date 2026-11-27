<?php include("../../config.php"); ?>
<?php
	$id = $_POST['pid'];
	$s_id = $_POST['s_id'];
	$sp_id = $_POST['sp_id'];
	$vndr_id = $_POST['vndr_id'];
	$habt = $_POST['habt'];
	if(isset($_POST['pid'])) { ?>
				
		<?php  
			$selb = "SELECT y.`total`,y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = $id AND x.`vendor` = $vndr_id AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = $sp_id AND y.`bm` = $s_id AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'";

			$resb = mysqli_query($con,$selb);
			$fetc = mysqli_fetch_object($resb);

			$qry = mysqli_query($con,"SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$habt' AND y.`bms` = '$s_id' ");

            $ftch_qry = mysqli_fetch_object($qry);
            $qts = $ftch_qry->asqty;

			if(isset($fetc->total)){
				$ttl = $fetc->total;
				$tqty = $fetc->qty;

				$rest = ($ttl/$tqty)*$qts;
				echo $rest;
			}else{
				echo "0";
			}
		?>
<?php } ?>



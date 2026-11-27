<?php include("../../config.php"); ?>
<?php
	$id = $_POST['vendor_id'];
	$p_id = $_POST['prj'];
	$sp_nm = $_POST['sp_nm'];
	//echo $p_id;
	if(isset($_POST['vendor_id'])) { ?>

		<option value="">Select Job Order</option>
		<?php  

			$prjf = mysqli_query($con,"SELECT project_name FROM prj_order WHERE id = '$p_id' ");
			$fcprj = mysqli_fetch_object($prjf);

			$selb = "SELECT DISTINCT x.`jon` from prj_joborder_req x, prj_joborder_req_dtls y WHERE x.`vendor` = $id AND x.`second_stage_approve` = '1' AND x.`status`= '1' AND x.`jon` <> '0' AND x.`proj_id` = '$fcprj->project_name' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = $sp_nm ";
			//echo "SELECT DISTINCT x.`jon` from prj_joborder_req x, prj_joborder_req_dtls y WHERE x.`vendor` = $id AND x.`second_stage_approve` = '1' AND x.`status`= '1' AND x.`jon` <> '0' AND x.`proj_id` = '$fcprj->project_name' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = $sp_nm ";
			
			$resb = mysqli_query($con,$selb);
			while($rowb = mysqli_fetch_array($resb)){
				echo "<option value='" . $rowb['jon'] ."'>" . $rowb['jon']."</option>";
			}
		?>

<?php } ?>



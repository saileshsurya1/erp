<?php include("../../config.php"); ?>
<?php
	$pj_id = $_POST['pj_id'];
	$spj_nm = $_POST['spj_nm'];
	
	if(isset($_POST['spj_nm'])) { ?>
				
		<?php  
			$selb = "SELECT unit_cost FROM `prj_valuation`  WHERE `project_id` = $pj_id AND `subprj_id` = $spj_nm ";

			$resb = mysqli_query($con,$selb);
			$fetc = mysqli_fetch_object($resb);

			echo $fetc->unit_cost;
			
		?>
<?php } ?>



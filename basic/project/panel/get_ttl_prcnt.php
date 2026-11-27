<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['spjd'])) { 
		$pjd = $_POST['pjd'];
		$spjd = $_POST['spjd'];
?>
				
		<?php  
			$selb = "SELECT SUM(x.`work_percent`) as wpcnt FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`unique_id` = y.`unique_id` AND y.`approve` = '1'";

			$resb = mysqli_query($con,$selb);
			$fetc = mysqli_fetch_object($resb);

			$selb1 = "SELECT SUM(x.`work_value`) as wpvlu FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`unique_id` = y.`unique_id` AND y.`approve` = '1'";

			$resb1 = mysqli_query($con,$selb1);
			$fetc1 = mysqli_fetch_object($resb1);

			$selb2 = "SELECT SUM(x.`wrkng_unit`) as wrku FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`unique_id` = y.`unique_id` AND x.`activity` = 'Completed' AND y.`approve` = '1'";

			$resb2 = mysqli_query($con,$selb2);
			$fetc2 = mysqli_fetch_object($resb2);

			if(isset($fetc2->wrku)){
				$allwrk = $fetc2->wrku;
			}else{
				$allwrk = '0';
			}
			
			if(isset($fetc->wpcnt)){
				$wpc = $fetc->wpcnt;
				$wpt = $fetc->wpcnt;
				$wptn = $fetc->wpcnt;
			}else{
				$wpc = "0";
				$wpt = "0";
				$wptn = "0";
			}

			if(isset($fetc1->wpvlu)){
				$wpvl = $fetc1->wpvlu;
				
			}else{
				$wpvl = "0";
				
			}

			echo $wpc.'*'.$wpt.'*'.$wptn.'*'.$wpvl.'*'.$allwrk;
		?>
<?php } ?>

<?php
	
	if(isset($_POST['wrk_unt'])) { 
		$wrk_unt = $_POST['wrk_unt'];
		$untp = $_POST['untp'];
		$ttl_vlu = $_POST['ttl_vlu'];
		$ttlw = $_POST['ttlw'];
		$shwp = $_POST['shwp'];


		$chng = ($wrk_unt+$ttlw)*$untp;
		$lftw = $chng - $shwp;

		if($lftw > 0){
			$clc = number_format($lftw,2);
		}else{
			$clc = '';
		}


		//$clc = $wrk_unt*$untp;

		$vlut = ($clc*$ttl_vlu)/100;
		//$fxd = number_format($vlut,2);

		echo $clc.'*'.$vlut.'*'.$clc;
	}
 ?>



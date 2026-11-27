<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['spjd'])) { 
		$pjd = $_POST['pjd'];
		$spjd = $_POST['spjd'];
		$sub_work = $_POST['sub_work'];
		$vendorid = $_POST['vendor_name'];
		$jo_no = $_POST['jo_no'];
		//$ttlw = $_POST['ttl_vlu'];
    ?>
				
		<?php  
			$vendorid="SELECT prj_vendor.vendor_name,prj_vendor.id as vendorid,prj_joborder_req_dtls.bm,prj_joborder_req_dtls.qty FROM prj_joborder_req
									  LEFT JOIN prj_joborder_req_dtls ON prj_joborder_req_dtls.uniqcode = prj_joborder_req.uniqval 
									  LEFT JOIN prj_vendor ON prj_vendor.id = prj_joborder_req.vendor 
									  WHERE prj_joborder_req.proj_id= '$pjd' AND prj_joborder_req_dtls.bm='$sub_work' AND prj_joborder_req_dtls.sub_proj_id='$spjd' AND prj_joborder_req.jon='$jo_no'";
			$resb = mysqli_query($con,$vendorid);
			$rowb = mysqli_fetch_object($resb);
			$vendid=$rowb->vendorid;
			$totalunit=$rowb->qty;
			$vendname=$rowb->vendor_name;
			$sql_fetchs = "SELECT DISTINCT x.`project_manager`  FROM `prj_manpower` x, `prj_order` b, `prj_project` y WHERE b.`project_name` = $pjd AND x.`prj_id` = b.`id` AND b.`project_name` = y.`id` AND x.`status`='1' ";
			$fetchmanagerid=mysqli_query($con,$sql_fetchs);
	        $fetchs = mysqli_fetch_object($fetchmanagerid);
			

// 			$selb = "SELECT SUM(x.`work_percent`) as wpcnt FROM `prj_adj_job_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`sub_work`='$sub_work'AND x.`vendor_name`='".$vendid."' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND (y.`approve` != '2' OR y.`status` != '6') ";
			
			$selb = "SELECT SUM(x.`work_percent`) as wpcnt FROM `prj_adj_job_subwork` x, `prj_adj_job_dpr_work` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`sub_work`='$sub_work'AND x.`vendor_name`='".$vendid."' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND  y.`status` != '6' ";

			$resb = mysqli_query($con,$selb);
			$fetc = mysqli_fetch_object($resb);
// 			$selb1 = "SELECT SUM(x.`work_value`) as wpvlu FROM `prj_adj_job_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`sub_work`='$sub_work'AND x.`vendor_name`='".$vendid."' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND (y.`approve` != '2' OR y.`status` != '6')";

			$selb1 = "SELECT SUM(x.`work_value`) as wpvlu FROM `prj_adj_job_subwork` x, `prj_adj_job_dpr_work` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`sub_work`='$sub_work'AND x.`vendor_name`='".$vendid."' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND y.`status` != '6'";

			$resb1 = mysqli_query($con,$selb1);
			$fetc1 = mysqli_fetch_object($resb1);
		  //  echo $selb2 = "SELECT SUM(x.`wrkng_unit`) as wrku FROM `prj_adj_job_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`sub_work`='$sub_work'AND x.`vendor_name`='".$vendid."' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND x.`activity` = 'Completed' AND (y.`approve` != '2' OR y.`status` != '6')";
		     $selb2 = "SELECT SUM(x.`wrkng_unit`) as wrku FROM `prj_adj_job_subwork` x, `prj_adj_job_dpr_work` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`sub_work`='$sub_work'AND x.`vendor_name`='".$vendid."' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND x.`activity` = 'Completed' AND y.`status` != '6'";

			$resb2 = mysqli_query($con,$selb2);
			$fetc2 = mysqli_fetch_object($resb2);

			if(isset($fetc2->wrku)){
				$allwrk = $fetc2->wrku;
				$pendingwork=$totalunit-$allwrk;
			}else{
				$allwrk = '0';
				$pendingwork=$totalunit;
			}

			if(isset($fetchs->project_manager)){
				$pmmanager=$fetchs->project_manager;
			}else{
				$pmmanager="";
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

			echo $wpc.'*'.$wpt.'*'.$wptn.'*'.$wpvl.'*'.$allwrk.'*'.$totalunit.'*'.$pendingwork.'*'.$vendname.'*'.$vendid.'*'.$pmmanager;
		?>
<?php } ?>

<?php
	
	// if(isset($_POST['wrk_unt'])) { 
	// 	$wrk_unt = $_POST['wrk_unt'];
	// 	$untp = $_POST['untp'];
	// 	$ttl_vlu = $_POST['ttl_vlu'];
	// 	$ttlw = $_POST['ttlwrk'];
	// 	$shwp = $_POST['shwp'];
	// 	$cmp = $_POST['cmp'];

	// 	 $chng = ($wrk_unt+$ttlw)*$untp;
	// 	$lftw = $chng - $shwp;

	// 	if($lftw > 0){
			
	// 		if($cmp==$wrk_unt)
	// 		{
	// 			$clc= number_format($wrk_unt/$ttlw*100,2);
	// 		}
	// 		else{
	// 			$clc= number_format($wrk_unt/$ttlw*100,2);
	// 		}
	// 	}else{
	// 		$clc= number_format($wrk_unt/$ttlw*100,2);
	// 	}
	// 	//$clc = $wrk_unt*$untp;
	// 	$vlut = ($clc*$ttl_vlu)/100;
	// 	//$fxd = number_format($vlut,2);
	// 	echo $clc.'*'.$vlut.'*'.$clc;
	// }

	if(isset($_POST['wrk_unt'])) { 
		$wrk_unt = $_POST['wrk_unt'];
		$ttlw = $_POST['ttlwrk'];
		$pjd = $_POST['prjid'];
		$sub_work = $_POST['sub_work'];
		$jo_no = $_POST['jo_no'];
		$clc=$wrk_unt/$ttlw*100;
		 $sumval="SELECT SUM(total) as wpvlu FROM prj_joborder_req_dtls
		LEFT JOIN prj_joborder_req ON prj_joborder_req.uniqval = prj_joborder_req_dtls.uniqcode  
		WHERE prj_joborder_req.proj_id= '$pjd' AND prj_joborder_req_dtls.bm='$sub_work' AND prj_joborder_req.jon='$jo_no'";
		$sumvalsql = mysqli_query($con,$sumval);
		$sumvalqry = mysqli_fetch_object($sumvalsql);
		$wrkval=$sumvalqry->wpvlu;
		$vlut = ($wrkval*$clc)/100;
		echo $clc.'*'.$vlut.'*'.$clc;
	}else{
		$clc="";
		$vlut="";
		echo $clc.'*'.$vlut.'*'.$clc;
	}
 ?>



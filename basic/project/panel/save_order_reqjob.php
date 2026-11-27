<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
	$chks = $_POST['chk'];
	$proj = $_POST['proj'];
	$subproj = $_POST['subproj'];
	$unq = $_POST['unq'];
	$jobordno = $_POST['jobordno'];
	$neval = $_POST['neval'];
	$created_on = date('Y-m-d H:i:s');
	$vendor_id = $_POST['vendor_id'];

	$get_value = mysqli_query($con,"SELECT x.id FROM `prj_order`x, prj_order_details y WHERE x.`unique_id`=y.`unique_id` AND x.`project_name`='$proj' AND y.sp_name='$subproj'");

	$resid = mysqli_fetch_object($get_value);
	
	 $p_id = $resid->id;
	//echo $_POST["wdescp1"];

	$query = "INSERT INTO `prj_temp_vendor_assign` (`unique_id`, `vendor_id`, `vendor_old_jo`,`vendor_jo`, `project_id`, `spj_id`, `created_on`, `status`) VALUES ('$unq', '$vendor_id', '$jobordno' ,'','$proj', '$subproj', '$created_on', '1')";


	mysqli_query($con , $query);

	mysqli_query($con,"INSERT INTO `prj_vendor_assign` (`unique_id`, `vendor_id`,`vendor_jo`, `project_id`, `spj_id`, `created_on`, `status`) VALUES ('$unq', '$vendor_id','','$p_id', '$subproj', '$created_on', '1')");


	$chkss = count($chks);
	

	for($i = 0; $i<$chkss; $i++)
	{   
		 $newcnt = $_POST['chk'][$i];
		//echo $newcnt;
	    $wdescp = $_POST["wdescp$newcnt"];
	    $ssc_code = $_POST["ssc_code$newcnt"];
		$bm = $_POST["bm_id$newcnt"];
		$qty = $_POST["qty$newcnt"];
		$uom = $_POST["uom$newcnt"];
		$unit_price = $_POST["unit_price$newcnt"];
		$total_amnt = $_POST["total_amnt$newcnt"];
		$gst_percnt = $_POST["gst_percnt$newcnt"];
		$gst_val = $_POST["gst_val$newcnt"];
		$tot_val = $_POST["tot_val$newcnt"];

  
		
     $nm1 = count($_POST["check$newcnt"]);
		 for($K =0; $K<$nm1; $K++)
	     { 

	     	$cnt = $_POST["check$newcnt"][$K];
	     	 
	     	 $block = $_POST["block$cnt"];
	     	 $dist = $_POST["dist$cnt"];
	     	 $gp = $_POST["gp$cnt"];
	     	 $village = $_POST["village$cnt"];
	     	 $habitat = $_POST["habitat$cnt"];
	     	 $qtys = $_POST["qtys$cnt"];
	     	 $comp = $_POST["comp$cnt"];
	     	 $pend = $_POST["pnding_unt$cnt"];
	     	 $amount = $_POST["amount$cnt"];
	     	
	   	     	
	     mysqli_query($con,"INSERT INTO `prj_temp_vndr_bms_assign` (`unique_id`, `habitat`, `bms`, `qty`) VALUES ('$unq', '$habitat', '$bm', '$qtys')");

	     mysqli_query($con,"INSERT INTO `prj_vndr_bms_assign` (`unique_id`, `habitat`, `bms`, `qty`) VALUES ('$unq', '$habitat', '$bm', '$qtys')"); 

   		 $new_query = "INSERT INTO `prj_tmp_vndr_all_assign` (`unique_id`, `did`, `bid`, `gid`, `vid`, `habitat`,`bms`,`unit`,`comp_per`,`pend_per`,`amount`) VALUES ('$unq','$dist', '$block', '$gp', '$village', '$habitat','$bm','$qtys','$comp','$pend','$amount')";

   		 mysqli_query($con,$new_query);
	     	

   		mysqli_query($con,"INSERT INTO `prj_vndr_all_assign` (`unique_id`, `did`, `bid`, `gid`, `vid`, `habitat`) VALUES ('$unq' , '$dist', '$block', '$gp', '$village', '$habitat')");
   		

         }

		if($neval =='1')
		{
			mysqli_query($con,"insert into prj_joborder_req_temp(uniqid,proj_id,sub_proj_id,wdescp,ssc_code,bm,qty,uom,unit_price,total_amnt,gst_percnt,gst_val,tot_val)values('$unq','$proj','$subproj','$wdescp','$ssc_code','$bm','$qty','$uom','$unit_price','$total_amnt','$gst_percnt','$gst_val','$tot_val')") or die(mysqli_error($con));
		}
		else if($neval =='2')
		{  
			 mysqli_query($con,"insert into prj_joborder_req_dtls(sub_proj_id,uniqcode,work_descp,ssc_code,bm,qty,uom,unit_price,total_amnt,gst_percent,gstval,total,status)values('$subproj','$unq','$wdescp','$ssc_code','$bm','$qty','$uom','$unit_price','$total_amnt','$gst_percnt','$gst_val','$tot_val','1')") or die(mysqli_error($con));
		}
		else
		{
			
		}


	}

	 for($j =0; $j<$nm1; $j++)
	     { 

	     	 $cnt = $_POST['check'][$j];
	     	 $block = $_POST["block$cnt"];
	     	 $dist = $_POST["dist$cnt"];
	     	 $gp = $_POST["gp$cnt"];
	     	 $village = $_POST["village$cnt"];
	     	 $habitat = $_POST["habitat$cnt"];
	     	 $qtys = $_POST["qtys$cnt"];
	     	 $comp = $_POST["comp$cnt"];
	     	 $pend = $_POST["pnding_unt$cnt"];
	     	 $amount = $_POST["amount$cnt"];
	   	     	
	     //mysqli_query($con,"INSERT INTO `prj_temp_vndr_bms_assign` (`unique_id`, `habitat`, `bms`, `qty`) VALUES ('$unq', '$habitat', '$bm', '$qty')");

	   //  mysqli_query($con,"INSERT INTO `prj_vndr_bms_assign` (`unique_id`, `habitat`, `bms`, `qty`) VALUES ('$unq', '$habitat', '$bm', '$qty')");  

   		 //$new_query = "INSERT INTO `prj_tmp_vndr_all_assign` (`unique_id`, `did`, `bid`, `gid`, `vid`, `habitat`,`unit`,`comp_per`,`pend_per`,`amount`) VALUES ('$unq','$dist', '$block', '$gp', '$village', '$habitat','$qtys','$comp','$pend','$amount')";

   		// mysqli_query($con,$new_query);
	     	

   		// mysqli_query($con,"INSERT INTO `prj_vndr_all_assign` (`unique_id`, `did`, `bid`, `gid`, `vid`, `habitat`) VALUES ('$unq' , '$dist', '$block', '$gp', '$village', '$habitat')");

         }
//header('location:job_order_rqst.php');
?>
<script>
getedtdtls2();
</script>


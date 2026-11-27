<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 

	$chks = $_POST['chk'];
	$proj = $_POST['proj'];
	$subproj = $_POST['subproj'];
	$unq = $_POST['unq'];
	$neval = $_POST['neval'];
	
	//echo $_POST["wdescp1"];
	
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
//header('location:job_order_rqst.php');
?>
<script>
getedtdtls2();
</script>


<?php
require_once('../../auth.php');
require_once('../../config.php');

$project_id = $_POST['project_id'];
$subproject_id = $_POST['subproject_id'];
//$bill_against = $_POST['bill_against'];

if(isset($_POST['checked_CMC']))
{
$bill_typ = $_POST['bill_typ'];
if($bill_typ=="PI"){
	if ( $_POST['uniq_id'] !='' ) 
	{
		$unique_id = $_POST['uniq_id'];
	}
	else
	{
		$unique_id = date("YmdHis");
	}
	$dlt_amt_dtls = "DELETE FROM coll_cmc_amt_details_temp_ei WHERE unique_id='".$unique_id."'";
	mysqli_query($con,$dlt_amt_dtls);

		foreach ( $_POST['checked_CMC'] as $key => $checked_cmc_value ) 
		{
		
			$dist = $checked_cmc_value["dist"];// code...
			$gpname = $checked_cmc_value["gpname"];
			$block = $checked_cmc_value["block"];
			$village = $checked_cmc_value["village"];
			$habitate = $checked_cmc_value["habitate"];
			$unit = $checked_cmc_value["unit"];
			$total_unit = $checked_cmc_value["total_unit"];
			$rate = $checked_cmc_value["rate"];
			$igst = $checked_cmc_value["igst"];
			$cgst = $checked_cmc_value["cgst"];
			$sgst = $checked_cmc_value["sgst"];
			$gst_val = $checked_cmc_value["gst_val"];
			$amount = $checked_cmc_value["amount"];
			$basic_req_prcnt = $checked_cmc_value['req_basic_pay'];
			$gst_req_prcnt = $checked_cmc_value['req_gst_pay'];
			if($total_unit!=""){
			echo $sql1="INSERT INTO coll_cmc_amt_details_temp_ei(unique_id,dist,block,gp,village,habitate,unit,total_unit,rate,basic_req_prcnt,gst_req_prcnt,igst,cgst,sgst,gst_val,amount) VALUES('$unique_id','$dist','$block','$gpname','$village','$habitate','$unit','$total_unit','$rate','$basic_req_prcnt','$gst_req_prcnt','$igst','$cgst','$sgst','$gst_val','$amount')";
			$query1 = mysqli_query($con,$sql1);
			}
			
		}
		?>

		<?php
		if($query1){
			$sql_temp2="DELETE FROM coll_cmc_list_details_temp_ei WHERE unique_id='".$unique_id."'";
			$bp_req_temp =  mysqli_query($con,$sql_temp2);
			foreach ( $_POST['checked_cmc_detl'] as $key => $checked_req_detl ) 
			{
				$habitate = $checked_req_detl["habitate"];
				$period= $checked_req_detl["period"];
				$unit_pr= $checked_req_detl["unit_pr"];
				$raised_unit= $checked_req_detl["raised_unit"];
				
				if($raised_unit != ''){
				$sql5="INSERT INTO coll_cmc_list_details_temp_ei(unique_id,habitate,period,unit,raised_unit)VALUES('$unique_id','$habitate','$period','$unit_pr','$raised_unit')";
				$query2 = mysqli_query($con,$sql5);
				}
			}
		}

	if ( $query2 ) 
	{
		echo json_encode($unique_id);
	}
	else
	{
		echo json_encode(2);
	}

}else{

	if ( $_POST['uniq_id'] !='' ) 
	{
		$unique_id = $_POST['uniq_id'];
	}
	else
	{
		$unique_id = date("YmdHis");
	}
	$dlt_amt_dtls = "DELETE FROM coll_cmc_amt_details_temp WHERE unique_id='".$unique_id."'";
	mysqli_query($con,$dlt_amt_dtls);

		foreach ( $_POST['checked_CMC'] as $key => $checked_cmc_value ) 
		{
		
			$dist = $checked_cmc_value["dist"];// code...
			$gpname = $checked_cmc_value["gpname"];
			$block = $checked_cmc_value["block"];
			$village = $checked_cmc_value["village"];
			$habitate = $checked_cmc_value["habitate"];
			$unit = $checked_cmc_value["unit"];
			$total_unit = $checked_cmc_value["total_unit"];
			$rate = $checked_cmc_value["rate"];
			$igst = $checked_cmc_value["igst"];
			$cgst = $checked_cmc_value["cgst"];
			$sgst = $checked_cmc_value["sgst"];
			$gst_val = $checked_cmc_value["gst_val"];
			$amount = $checked_cmc_value["amount"];
			$basic_req_prcnt = $checked_cmc_value['req_basic_pay'];
			$gst_req_prcnt = $checked_cmc_value['req_gst_pay'];
			if($total_unit!=""){
			$sql1="INSERT INTO coll_cmc_amt_details_temp(unique_id,dist,block,gp,village,habitate,unit,total_unit,rate,basic_req_prcnt,gst_req_prcnt,igst,cgst,sgst,gst_val,amount) VALUES('$unique_id','$dist','$block','$gpname','$village','$habitate','$unit','$total_unit','$rate','$basic_req_prcnt','$gst_req_prcnt','$igst','$cgst','$sgst','$gst_val','$amount')";
			$query1 = mysqli_query($con,$sql1);
			}
			
		}
		?>

		<?php
		if($query1){
			$sql_temp2="DELETE FROM coll_cmc_list_details_temp WHERE unique_id='".$unique_id."'";
			$bp_req_temp =  mysqli_query($con,$sql_temp2);
			foreach ( $_POST['checked_cmc_detl'] as $key => $checked_req_detl ) 
			{
				$habitate = $checked_req_detl["habitate"];
				$period= $checked_req_detl["period"];
				$unit_pr= $checked_req_detl["unit_pr"];
				$raised_unit= $checked_req_detl["raised_unit"];
				
				if($raised_unit != ''){
				$sql5="INSERT INTO coll_cmc_list_details_temp(unique_id,habitate,period,unit,raised_unit)VALUES('$unique_id','$habitate','$period','$unit_pr','$raised_unit')";
				$query2 = mysqli_query($con,$sql5);
				}
			}
		}

	if ( $query2 ) 
	{
		echo json_encode($unique_id);
	}
	else
	{
		echo json_encode(2);
	}

}
}
?>


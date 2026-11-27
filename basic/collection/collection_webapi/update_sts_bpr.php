<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<?php

$prprd_by = $_SESSION['ERP_SESS_ID'];



/*************PI UPDATE STATUS

*******************************************/

if( isset($_POST['updt_sts']) ) // status on change bill print list PI

{

	// echo "<pre>";

	// print_r($_POST);exit;

	if(isset($_POST['pi_type'])){
		$pi_type=$_POST['pi_type'];
	}else{
		$pi_type="";
	}

	$billprnt_id = $_POST['bp_id'];

	$sts_val = $_POST['status_val'];

	$unique_id = $_POST['unique_id'];

	$message = addslashes(html_entity_decode($_POST['message']));

	$bill_type = $_POST['bill_type_modal'];



	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `coll_billprint_aprv` (`bilprnt_id`, `unique_id`, `aprvr_stg`, `aprvr_id`, `msg`, `bill_type`) VALUES ('".$billprnt_id."', '".$unique_id."', '".$sts_val."', '".$prprd_by."', '".$message."', '".$bill_type."')" );



	if ( $bill_type == 'PI' ) 

	{

		$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint` SET `approve_status`='".$sts_val."'  WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");



 	    if( $sql_aprv_detail )

	    {   

	        echo "<script>window.location.href = '../bill_list_approve.php'</script>";

		}

		else

		{

		    echo "<script>window.location.href = '../bill_list_approve.php'</script>";

		}

	} 



}



if( isset($_POST['update_status_view']) ) // status on submit bill print view PI

{

	// echo "<pre>";

	// print_r($_POST);exit;
	if(isset($_POST['pi_type'])){
		$pi_type=$_POST['pi_type'];
	}else{
		$pi_type="";
	}
	$billprnt_id = $_POST['view_id'];

	$unique_id = $_POST['unq_id'];

	$sts_val = $_POST['bp_status'];

	$message = addslashes(html_entity_decode($_POST['msg_vw_page']));

	$tab_type = $_POST['tab_type'];

	$bill_type = $_POST['bill_type_view'];



	//$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint` SET `approve_status`='".$sts_val."' WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");



	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `coll_billprint_aprv` (`bilprnt_id`, `unique_id`, `aprvr_stg`, `aprvr_id`, `msg`, `bill_type`) VALUES ('".$billprnt_id."', '".$unique_id."', '".$sts_val."', '".$prprd_by."', '".$message."', '".$bill_type."')" );



	if ( $bill_type == 'PI' ) 

	{

		$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint` SET `approve_status`='".$sts_val."'  WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");



 	    if( $sql_aprv_detail )

	    {   
			if($pi_type==1){
				echo "<script>window.location.href = '../bill_list_approve_direct_pi.php'</script>";
			}else{
	        	echo "<script>window.location.href = '../bill_list_approve.php'</script>";
			}

		}

		else

		{

		    if($pi_type==1){
				echo "<script>window.location.href = '../bill_list_approve_direct_pi.php'</script>";
			}else{
	        	echo "<script>window.location.href = '../bill_list_approve.php'</script>";
			}

		}

	} 

}

/************************************************************/



/*************EI UPDATE STATUS

*******************************************/

if( isset($_POST['updt_sts_ei']) ) // status on change bill print list EI

{

	// echo "<pre>";

	// print_r($_POST);exit;

	if(isset($_POST['ei_type'])){
		$ei_type=$_POST['ei_type'];
	}else{
		$ei_type="";
	}

	$ei_id = $_POST['ei_id'];

	$sts_val = $_POST['status_val'];

	$ei_inv_no = $_POST['ei_inv_no'];

	$message = addslashes(html_entity_decode($_POST['message']));

	$bill_type = $_POST['bill_type_modal'];

	

	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `coll_ei_aprv` (`ei_id`, `EI_inv_no`, `aprvr_stg`, `aprvr_id`, `msg`, `bill_type`) VALUES ('".$ei_id."', '".$ei_inv_no."', '".$sts_val."', '".$prprd_by."', '".$message."', '".$bill_type."')" );



	if ( $bill_type == 'EI' ) 

	{

		$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `approve_status`='".$sts_val."'  WHERE `id`='".$ei_id."' AND EI_inv_no='".$ei_inv_no."' ");



 	    if( $sql_aprv_detail )

	    {   

			if($ei_type==1){
				echo "<script>window.location.href = '../bill_list_approve_direct_ei.php'</script>";
			}else{
	        	echo "<script>window.location.href = '../EI_list.php'</script>";
			}

		}

		else

		{

		    if($ei_type==1){
				echo "<script>window.location.href = '../bill_list_approve_direct_ei.php'</script>";
			}else{
	        	echo "<script>window.location.href = '../EI_list.php'</script>";
			}

		}

	}



}



if( isset($_POST['update_status_view_EI']) ) // status on submit bill print view EI

{

	// echo "<pre>";

	// print_r($_POST);exit;

	$ei_id = $_POST['view_id'];

	$ei_inv_no = $_POST['ei_inv_no'];

	$sts_val = $_POST['bp_status'];

	$message = addslashes(html_entity_decode($_POST['msg_vw_page']));

	$tab_type = $_POST['tab_type'];

	$bill_type = $_POST['bill_type_view'];

	if(isset($_POST['ei_type'])){
		$ei_type=$_POST['ei_type'];
	}else{
		$ei_type="";
	}

	//$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint` SET `approve_status`='".$sts_val."' WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");



	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `coll_ei_aprv` (`ei_id`, `EI_inv_no`, `aprvr_stg`, `aprvr_id`, `msg`, `bill_type`) VALUES ('".$ei_id."', '".$ei_inv_no."', '".$sts_val."', '".$prprd_by."', '".$message."', '".$bill_type."')" );



	if ( $bill_type == 'EI' ) 

	{

		$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `approve_status`='".$sts_val."'  WHERE `id`='".$ei_id."' ");



 	    if( $sql_aprv_detail )

	    {   
			if($ei_type==1){
	        	echo "<script>window.location.href = '../bill_list_approve_direct_ei.php'</script>";
			}else{
				echo "<script>window.location.href = '../EI_list.php'</script>";
			}

		}

		else

		{

		    if($ei_type==1){
	        	echo "<script>window.location.href = '../bill_list_approve_direct_ei.php'</script>";
			}else{
				echo "<script>window.location.href = '../EI_list.php'</script>";
			}

		}

	}

}



/*************UPDATE STATUS ON DEDUCTION EI

 * **********************************************/

if( isset($_POST['update_status_deduction']) ) // status on submit EI deduction view

{

	// print_r($_POST);exit;



	$deduct_status = $_POST['deduct_status'];

	$message = addslashes(html_entity_decode($_POST['msg_vw_page']));

	$client_id = $_POST['client_id'];

	$paymnt_id = $_POST['paymnt_id'];

	$pay_collec_id = $_POST['pay_collec_id'];



	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `coll_collection_aprv` (`pay_collec_id`, `aprvr_stg`, `aprvr_id`, `msg`) VALUES ('".$pay_collec_id."', '".$deduct_status."', '".$prprd_by."', '".$message."')" );



	if( $sql_aprv_detail )

	{

		$updt_pay_sts = mysqli_query($con, "UPDATE `fin_payment_entry_collection` SET `collection_approve`='".$deduct_status."'  WHERE `id`='".$pay_collec_id."' AND payent_id='".$paymnt_id."' ");



		$bprint_ei = mysqli_query($con,"SELECT id, EI_inv_no, EI_invoice_date FROM prj_billprint_ei WHERE client_id='".$client_id."' AND approve_status='7'  ");

		foreach ($bprint_ei as $key => $value_ei) 

		{

			$updt_ei = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `collection_approve`='".$deduct_status."'  WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' ");

		}



	    if( $updt_pay_sts )

	    {   

	        echo "<script>window.location.href = '../EI_paid_client.php'</script>";

		}

		else

		{

		    echo "<script>window.location.href = '../EI_paid_client.php'</script>";

		}

	}

}

?>
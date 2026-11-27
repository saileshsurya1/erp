<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<?php

$prprd_by = $_SESSION['ERP_SESS_ID'];

if( isset($_POST['update_status_deduction']) ) // status on submit EI deduction view
{
	// print_r($_POST);exit;

	$deduct_status = $_POST['deduct_status'];
	$message = addslashes(html_entity_decode($_POST['msg_vw_page']));
	$client_id = $_POST['client_id'];
	$paymnt_id = $_POST['paymnt_id'];
	$pay_collec_id = $_POST['pay_collec_id'];

	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `cmc_coll_collection_aprv` (`pay_collec_id`, `aprvr_stg`, `aprvr_id`, `msg`) VALUES ('".$pay_collec_id."', '".$deduct_status."', '".$prprd_by."', '".$message."')" );

	if( $sql_aprv_detail )
	{
		$updt_pay_sts = mysqli_query($con, "UPDATE `fin_payment_entry_collection` SET `collection_approve`='".$deduct_status."'  WHERE `id`='".$pay_collec_id."' AND payent_id='".$paymnt_id."' ");

		$bprint_ei = mysqli_query($con,"SELECT id, unique_id, EI_inv_no, EI_invoice_date FROM coll_cmc_billprint_ei WHERE client_id='".$client_id."' AND approve_status='7' AND EI_inv_no!='' AND final_coll_status='1' AND collection_approve!='2' AND collection_approve!='4' AND collection_approve!='6'");
		foreach ($bprint_ei as $key => $value_ei) 
		{
			$updt_ei = mysqli_query($con, "UPDATE `coll_cmc_billprint_ei` SET `collection_approve`='".$deduct_status."'  WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' AND final_coll_status='1' AND `unique_id`='".$value_ei['unique_id']."'");
			if($deduct_status==2 || $deduct_status==4 || $deduct_status==6){

			$bprint_cmc = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE `unique_id`='".$value_ei['unique_id']."'");
			if(mysqli_num_rows($bprint_cmc)){
				$cmc_row=mysqli_fetch_object($bprint_cmc);
				if($cmc_row->bill_type=='PI'){
				$query_cmc="UPDATE `coll_cmc_billprint` SET `coll_status`='0'  WHERE `unique_id`='".$value_ei['unique_id']."'";
				$updt_cmc_billprint = mysqli_query($con,$query_cmc);

				$dlt_cmc_ei= "DELETE FROM `coll_cmc_list_details_ei` WHERE `unique_id`='".$value_ei['unique_id']."'";
				mysqli_query($con,$dlt_cmc_ei);

				$dlt_cmc_amt_ei= "DELETE FROM `coll_cmc_amt_details_ei` WHERE `unique_id`='".$value_ei['unique_id']."'";
				mysqli_query($con,$dlt_cmc_amt_ei);
				}else{
				$dlt_cmc_ei= "DELETE FROM `coll_cmc_list_details_ei` WHERE `unique_id`='".$value_ei['unique_id']."'";
				mysqli_query($con,$dlt_cmc_ei);

				$dlt_cmc_amt_ei= "DELETE FROM `coll_cmc_amt_details_ei` WHERE `unique_id`='".$value_ei['unique_id']."'";
				mysqli_query($con,$dlt_cmc_amt_ei);

				$dlt_cmc= "DELETE FROM `coll_cmc_amt_details` WHERE `unique_id`='".$value_ei['unique_id']."'";
				mysqli_query($con,$dlt_cmc);

				$dlt_cmc= "DELETE FROM `coll_cmc_list_details` WHERE `unique_id`='".$value_ei['unique_id']."'";
				mysqli_query($con,$dlt_cmc);
				}
			}
			

			// $dlt_cmc_ei= "DELETE FROM `coll_cmc_list_details_ei` WHERE `unique_id`='".$value_ei['unique_id']."'";
			// mysqli_query($con,$dlt_cmc_ei);

			

			
			}
			$updt="UPDATE `coll_cmc_collection` SET `collection_approve`='".$deduct_status."' WHERE `EI_invoice_no`='".$value_ei['EI_inv_no']."'";
			$updt_cmc_collection = mysqli_query($con,$updt);
		}

	    if( $updt_pay_sts )
	    {   
	       echo "<script>window.location.href = '../cmc_ei_paid_client.php'</script>";
		}
		else
		{
		   echo "<script>window.location.href = '../cmc_ei_paid_client.php'</script>";
		}
	}//exit;
}

?>
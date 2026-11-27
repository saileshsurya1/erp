<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); 
require_once('../collection_approver.php'); 
?>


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
	$created_by = $_POST['created_by'];

	$paid_coll = mysqli_query($con,"SELECT * FROM `fin_payment_entry_collection` WHERE id='$pay_collec_id'");
	$coll_row = mysqli_fetch_object($paid_coll);
	$paid_amount=$coll_row->paid_col_amt;

	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `coll_collection_aprv` (`pay_collec_id`, `aprvr_stg`, `aprvr_id`, `msg`, `status`) VALUES ('".$pay_collec_id."', '".$deduct_status."', '".$prprd_by."', '".$message."', '$deduct_status')" );

	$coll_apprv_id = $con->insert_id;
	

	if($deduct_status==1){

		$notmsg="Approval Deduction of collection amount: ".$paid_amount;
		$appr_id=implode(',', $second_approver['dept_head']);
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC DEDUCTION",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	}
	if($deduct_status==4){
		
		$notmsg="Approval Deduction of collection amount: ".$paid_amount;
		$appr_id=implode(',', $third_approver['dept_head']);
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC DEDUCTION",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	}

	if($deduct_status==2){

		$first_name=get_firstappr_name($first_approver['fullname']);
		$notmsg="Recheck by ".$first_name. "of Deduction of collection amount: ".$paid_amount;
		$appr_id=$created_by;
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC DEDUCTION",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	}
	if($deduct_status==5){
		$second_name=get_secondappr_name($second_approver['fullname']);
		$notmsg="Recheck by ".$second_name. "of Deduction of collection amount: ".$paid_amount;
		$appr_id=$created_by;
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC DEDUCTION",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	}
	if($deduct_status==8){
		$final_name=get_finalappr_name($third_approver['fullname']);
		$notmsg="Recheck by ".$final_name. "of Deduction of collection amount: ".$paid_amount;
		$appr_id=$created_by;
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC DEDUCTION",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	}
	//$approver=array();
	
	//print_r($third_approver);
	

	if($deduct_status==3){
		$first_name=get_firstappr_name($first_approver['fullname']);
		$notmsg="Rejected by ".$first_name. "of Deduction of collection amount: ".$paid_amount;
		$appr_id=implode(',', $first_approver['dept_head']);
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	}
	if($deduct_status==6){
		$second_name=get_secondappr_name($second_approver['fullname']);
		$notmsg="Rejected by ".$second_name. "of Deduction of collection amount: ".$paid_amount;
		$appr_id=implode(',', $second_approver['dept_head']);
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	}
	if($deduct_status==9){
		$final_name=get_finalappr_name($third_approver['fullname']);
		$notmsg="Rejected by ".$final_name. "of Deduction of collection amount: ".$paid_amount;
		$appr_id=implode(',', $third_approver['dept_head']);
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	
	}

	

	if( $sql_aprv_detail )
	{	
		if($deduct_status==2 || $deduct_status==5 || $deduct_status==8){
		$updt_pay_sts = mysqli_query($con, "UPDATE `fin_payment_entry_collection` SET `collection_approve`='".$deduct_status."'  WHERE `id`='".$pay_collec_id."' AND payent_id='".$paymnt_id."' ");
		}else{
		$updt_pay_sts = mysqli_query($con, "UPDATE `fin_payment_entry_collection` SET `collection_approve`='".$deduct_status."'  WHERE `id`='".$pay_collec_id."' AND payent_id='".$paymnt_id."' ");
		}
		

		$all_billprint="SELECT coll.id as colid,cbpr.type,cbpr.id, cbpr.EI_inv_no, cbpr.EI_invoice_date,cbpr.prprd_by_id FROM coll_cmc_billprint_ei cbpr,coll_collection coll WHERE coll.EI_invoice_no=cbpr.EI_inv_no AND coll.pay_collec_id='".$pay_collec_id."' AND coll.payment_id='".$paymnt_id."' AND cbpr.client_id='".$client_id."' AND cbpr.approve_status='7' AND cbpr.EI_inv_no!='' AND cbpr.collection_approve!='2' AND cbpr.collection_approve!='4' AND cbpr.collection_approve!='6' UNION SELECT coll.id as colid,bpr.type,bpr.id, bpr.EI_inv_no, bpr.EI_invoice_date,bpr.prprd_by_id FROM prj_billprint_ei bpr,coll_collection coll WHERE coll.EI_invoice_no=bpr.EI_inv_no AND coll.pay_collec_id='".$pay_collec_id."' AND coll.payment_id='".$paymnt_id."' AND bpr.client_id='".$client_id."' AND bpr.approve_status='7' AND bpr.EI_inv_no!='' AND bpr.collection_approve!='2' AND bpr.collection_approve!='4' AND bpr.collection_approve!='6'";

		$bprint_ei = mysqli_query($con,$all_billprint);

		if($deduct_status==2 || $deduct_status==5 || $deduct_status==8){
			foreach ($bprint_ei as $key => $value_ei) 
			{
				if($value_ei['type']==1){
				$updt_ei = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `final_coll_status`='0',`collection_approve`='0' WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' AND `id`='".$value_ei['id']."'");

				$coll_ei = mysqli_query($con, "UPDATE `coll_collection_temp` SET `collection_approve`='0' WHERE `EI_invoice_no`='".$value_ei['EI_inv_no']."'");

				$updt_clct_sql=mysqli_query($con,"UPDATE coll_cllt_deduction_temp SET collection_approve='0' WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

				$updt_nonclct_sql=mysqli_query($con,"UPDATE coll_non_cllt_deduction_temp SET collection_approve='0' WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

					$prj_ei_sql=mysqli_query($con,"SELECT * FROM `prj_billprint_ei_dtl` WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

					if(mysqli_num_rows($prj_ei_sql)>0){
						$prj_ei_fetch=mysqli_fetch_object($prj_ei_sql);
						if($prj_ei_fetch->PI_inv_no==""){
							$updt_ei = mysqli_query($con, "UPDATE `prj_billprint_ei_dtl` SET `EI_rcvd_amt`='0',`EI_deduct_amt`='0' WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");	
						}
					}

				$dlt_clct=mysqli_query($con,"DELETE FROM coll_collection WHERE `EI_invoice_no`='".$value_ei['EI_inv_no']."'");

				$dlt_clct_sql=mysqli_query($con,"DELETE FROM coll_non_cllt_deduction WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

				$dlt_clct_sql=mysqli_query($con,"DELETE FROM coll_cllt_deduction WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

				}else{
				$updt_ei = mysqli_query($con, "UPDATE `coll_cmc_billprint_ei` SET `final_coll_status`='0',`collection_approve`='0' WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' AND `id`='".$value_ei['id']."'");

				$coll_ei = mysqli_query($con, "UPDATE `coll_collection_temp` SET `collection_approve`='0' WHERE `EI_invoice_no`='".$value_ei['EI_inv_no']."'");

				$updt_clct_sql=mysqli_query($con,"UPDATE coll_cllt_deduction_temp SET collection_approve='0' WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

				$updt_nonclct_sql=mysqli_query($con,"UPDATE coll_non_cllt_deduction_temp SET collection_approve='0' WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

					$cmc_ei_sql=mysqli_query($con,"SELECT * FROM `coll_cmc_billprint_ei` WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

					if(mysqli_num_rows($cmc_ei_sql)>0){
						$cmc_ei_fetch=mysqli_fetch_object($cmc_ei_sql);
						if($cmc_ei_fetch->PI_inv_no==""){
							$updt_ei = mysqli_query($con, "UPDATE `coll_cmc_billprint_ei` SET `rcvd_amt`='0',`deduct_amt`='0' WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");	
						}
					}
				$dlt_clct=mysqli_query($con,"DELETE FROM coll_collection WHERE `EI_invoice_no`='".$value_ei['EI_inv_no']."'");

				$dlt_clct_sql=mysqli_query($con,"DELETE FROM coll_non_cllt_deduction WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");

				$dlt_clct_sql=mysqli_query($con,"DELETE FROM coll_cllt_deduction WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");
				}
					
			}
		}else{
			foreach ($bprint_ei as $key => $value_ei) 
			{
				if($value_ei['type']==1){
				$updt_ei = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `collection_approve`='".$deduct_status."'  WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' AND final_coll_status='1' AND `id`='".$value_ei['id']."'");
				}else{
				$updt_ei = mysqli_query($con, "UPDATE `coll_cmc_billprint_ei` SET `collection_approve`='".$deduct_status."'  WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' AND final_coll_status='1' AND `id`='".$value_ei['id']."'");
				}

				$ei_id=$value_ei['id'];

				
				if($deduct_status==3 || $deduct_status==6 || $deduct_status==9){
				if($value_ei['type']==2){
				$bprint_cmc = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."'");



				if(mysqli_num_rows($bprint_cmc)){
					$cmc_row=mysqli_fetch_object($bprint_cmc);
					
					$updt_cmc= "UPDATE `coll_cmc_billprint_ei` SET `collection_approve`='".$deduct_status."' WHERE `unique_id`='".$cmc_row->unique_id."'";
					mysqli_query($con,$dlt_cmc);
				}
				
				}else if($value_ei['type']==1){

				$bprint_ei = mysqli_query($con,"SELECT id, EI_inv_no, EI_invoice_date FROM prj_billprint_ei WHERE client_id='".$client_id."' AND approve_status='7'  ");
				foreach ($bprint_ei as $key => $value_ei) 
				{
				$updt_ei = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `collection_approve`='".$deduct_status."'  WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' ");
				}

				}

				$updt="UPDATE `coll_collection` SET `collection_approve`='".$deduct_status."' WHERE `EI_invoice_no`='".$value_ei['EI_inv_no']."'";
				$updt_cmc_collection = mysqli_query($con,$updt);

				
				}
				if($deduct_status==7 || $deduct_status==3 || $deduct_status==6 || $deduct_status==9){
				$dlt_coll_temp= "DELETE FROM `coll_collection_temp` WHERE `EI_invoice_no`='".$value_ei['EI_inv_no']."' AND `pay_collec_id`='".$pay_collec_id."'";
				mysqli_query($con,$dlt_coll_temp);
				}
				
			}
			
		}//exit;

	    if( $updt_pay_sts )
	    {  
	    	if(isset($_POST['view_page'])){
			$view_page=$_POST["view_page"];
			echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
			}else{ 
	       	echo "<script>window.location.href = '../all_ei_paid_client.php'</script>";
	       	}
		}
		else
		{
		    if(isset($_POST['view_page'])){
			$view_page=$_POST["view_page"];
			echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
			}else{ 
	       	echo "<script>window.location.href = '../all_ei_paid_client.php'</script>";
	       	}
		}
	}exit;
}

?>
<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); ?>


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

	$paid_coll = mysqli_query($con,"SELECT * FROM `fin_payment_entry_collection` WHERE id='$pay_collec_id'");
	$coll_row = mysqli_fetch_object($paid_coll);
	$paid_amount=$coll_row->paid_col_amt;

	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `coll_collection_aprv` (`pay_collec_id`, `aprvr_stg`, `aprvr_id`, `msg`, `status`) VALUES ('".$pay_collec_id."', '".$deduct_status."', '".$prprd_by."', '".$message."', '$deduct_status')" );

	$coll_apprv_id = $con->insert_id;


	$head_query = "SELECT hesr.id, hesr.ref_id, hesr.emp_name, hesr.department_id, hesr.dept_head, hesr.hierarchy_level, emp.id AS empid, emp.mstr_ref_id, emp.fullname FROM hr_employee_service_register AS hesr ";

	$where_fin = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='1'";
	$where_com = "AND emp.status='1' AND hesr.department_id='9' AND hesr.hierarchy_level='1'";
	$where_final = "AND emp.status='1' AND hesr.department_id='0' AND hesr.hierarchy_level='0'";

	$fin_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_fin." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_fin.") ");

	$first_approver = array();
	foreach ($fin_head as $key => $fin_approve) 
	{
	$first_approver[] = $fin_approve['dept_head'];
	}
	$count1=count($first_approver);
	//print_r($first_approver);

	$comm_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_com." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_com.") ");// hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

	$second_approver = array();
	foreach ($comm_head as $key => $comm_approve) 
	{
	$second_approver[] = $comm_approve['dept_head'];
	}
	$count2=count($second_approver);

	$third_approver = array("1");

	if($deduct_status==1){

		$notmsg="Approval CMC Deduction of collection amount: ".$paid_amount;
		for($y=0;$y<$count1;$y++){
			$appr_id=$second_approver[$y];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC DEDUCTION",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}
	}
	if($deduct_status==3){
		
		$notmsg="Approval CMC Deduction of collection amount: ".$paid_amount;
		for($z=0;$z<$count1;$z++){
			$appr_id=$third_approver[$z];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC DEDUCTION",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}
	}
	//$approver=array();
	
	//print_r($third_approver);

	if($deduct_status==2){

		$notmsg="Rejected by Finance Department of CMC Deduction of collection amount: ".$paid_amount;
		for($x=0;$x<$count1;$x++){
			$appr_id=$first_approver[$x];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}

		for($y=0;$y<$count1;$y++){
			$appr_id=$second_approver[$y];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}

		for($z=0;$z<$count1;$z++){
			$appr_id=$third_approver[$z];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}

	
	}
	if($deduct_status==4){
	

		$notmsg="Rejected by Commercial Department of CMC Deduction of collection amount: ".$paid_amount;
		for($x=0;$x<$count1;$x++){
			$appr_id=$first_approver[$x];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}

		for($y=0;$y<$count1;$y++){
			$appr_id=$second_approver[$y];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}

		for($z=0;$z<$count1;$z++){
			$appr_id=$third_approver[$z];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}
	}
	if($deduct_status==6){

		$notmsg="Rejected by Final(K.K) of CMC Deduction of collection amount: ".$paid_amount;
		for($x=0;$x<$count1;$x++){
			$appr_id=$first_approver[$x];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}

		for($y=0;$y<$count1;$y++){
			$appr_id=$second_approver[$y];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}

		for($z=0;$z<$count1;$z++){
			$appr_id=$third_approver[$z];
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
		}

	}//exit;

	

	if( $sql_aprv_detail )
	{
		$updt_pay_sts = mysqli_query($con, "UPDATE `fin_payment_entry_collection` SET `collection_approve`='".$deduct_status."'  WHERE `id`='".$pay_collec_id."' AND payent_id='".$paymnt_id."' ");

		$all_billprint="SELECT coll.id as colid,cbpr.type,cbpr.id, cbpr.EI_inv_no, cbpr.EI_invoice_date,cbpr.prprd_by_id FROM coll_cmc_billprint_ei cbpr,coll_collection coll WHERE coll.EI_invoice_no=cbpr.EI_inv_no AND coll.pay_collec_id='".$pay_collec_id."' AND coll.payment_id='".$paymnt_id."' AND cbpr.client_id='".$client_id."' AND cbpr.approve_status='7' AND cbpr.EI_inv_no!='' AND cbpr.final_coll_status='1' AND cbpr.collection_approve!='2' AND cbpr.collection_approve!='4' AND cbpr.collection_approve!='6' UNION SELECT coll.id as colid,bpr.type,bpr.id, bpr.EI_inv_no, bpr.EI_invoice_date,bpr.prprd_by_id FROM prj_billprint_ei bpr,coll_collection coll WHERE coll.EI_invoice_no=bpr.EI_inv_no AND coll.pay_collec_id='".$pay_collec_id."' AND coll.payment_id='".$paymnt_id."' AND bpr.client_id='".$client_id."' AND bpr.approve_status='7' AND bpr.EI_inv_no!='' AND bpr.final_coll_status='1' AND bpr.collection_approve!='2' AND bpr.collection_approve!='4' AND bpr.collection_approve!='6'";

		$bprint_ei = mysqli_query($con,$all_billprint);
		foreach ($bprint_ei as $key => $value_ei) 
		{
			if($value_ei['type']==1){
			$updt_ei = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `collection_approve`='".$deduct_status."'  WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' AND final_coll_status='1' AND `id`='".$value_ei['id']."'");
			}else{
			$updt_ei = mysqli_query($con, "UPDATE `coll_cmc_billprint_ei` SET `collection_approve`='".$deduct_status."'  WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' AND final_coll_status='1' AND `id`='".$value_ei['id']."'");
			}

			$ei_id=$value_ei['id'];

			if($deduct_status==2){

				$appr_id1=$value_ei['prprd_by_id'];

				$notf_sql="SELECT * FROM `wf_notification` WHERE last_id='$pay_collec_id' AND approve_id='$appr_id1' AND type_name='CMC Collection Rejected'";
				$notf_res=mysqli_query($con,$notf_sql);
				
				if(mysqli_num_rows($notf_res)==0){
				$notmsg="Rejected by Finance Department of CMC Deduction of collection amount: ".$paid_amount;
				sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id1,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
				}
			}


			if($deduct_status==4){

				$appr_id1=$value_ei['prprd_by_id'];
				
				$notf_sql="SELECT * FROM `wf_notification` WHERE last_id='$pay_collec_id' AND approve_id='$appr_id1' AND type_name='CMC Collection Rejected'";
				$notf_res=mysqli_query($con,$notf_sql);
				
				if(mysqli_num_rows($notf_res)==0){
				$notmsg="Rejected by Commercial Department of CMC Deduction of collection amount: ".$paid_amount;
				sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id1,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
				}
			}

			if($deduct_status==6){

				$appr_id1=$value_ei['prprd_by_id'];
				
				$notf_sql="SELECT * FROM `wf_notification` WHERE last_id='$pay_collec_id' AND approve_id='$appr_id1' AND type_name='CMC Collection Rejected'";
				$notf_res=mysqli_query($con,$notf_sql);
				
				if(mysqli_num_rows($notf_res)==0){
				$notmsg=$notmsg="Rejected by Final(K.K) of CMC Deduction of collection amount: ".$paid_amount;
				sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Collection Rejected",'','',$appr_id1,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
				}
			}
			

			
			if($deduct_status==2 || $deduct_status==4 || $deduct_status==6){
			if($value_ei['type']==2){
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
			$updt="UPDATE `coll_collection` SET `collection_approve`='".$deduct_status."' WHERE `EI_invoice_no`='".$value_ei['EI_inv_no']."'";
			$updt_cmc_collection = mysqli_query($con,$updt);
			}else if($value_ei['type']==1){

			$bprint_ei = mysqli_query($con,"SELECT id, EI_inv_no, EI_invoice_date FROM prj_billprint_ei WHERE client_id='".$client_id."' AND approve_status='7'  ");
			foreach ($bprint_ei as $key => $value_ei) 
			{
			$updt_ei = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `collection_approve`='".$deduct_status."'  WHERE `EI_inv_no`='".$value_ei['EI_inv_no']."' ");
			}

			}
			

			// $dlt_cmc_ei= "DELETE FROM `coll_cmc_list_details_ei` WHERE `unique_id`='".$value_ei['unique_id']."'";
			// mysqli_query($con,$dlt_cmc_ei);

			

			
			}
			
		}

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
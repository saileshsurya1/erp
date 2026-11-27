<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php require_once('../../workflownotif.php'); ?>
<?php
$prprd_by = $_SESSION['ERP_SESS_ID'];

if( isset($_POST['update_status_view']) ) // status on change bill print list
{
	// echo "<pre>";
	// print_r($_POST);exit;
	if(isset($_POST['view_page'])){
	$view_page=$_POST["view_page"];
	}
	$bill_type = $_POST['bill_type_view'];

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
	$first_count=count($first_approver);
	//print_r($first_approver);

	$comm_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_com." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_com.") ");// hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

	$second_approver = array();
	foreach ($comm_head as $key => $comm_approve) 
	{
	$second_approver[] = $comm_approve['dept_head'];
	}
	$second_count=count($first_approver);

	$third_approver = array("1");

	if ( $bill_type == 'PI' ) 
	{
	$billprnt_id = $_POST['view_id'];
	$sts_val = $_POST['bp_status'];
	$unique_id = $_POST['unq_id'];
	$message = addslashes(html_entity_decode($_POST['msg_vw_page']));

	$cmc_coll = mysqli_query($con,"SELECT * FROM `coll_cmc_billprint` WHERE id='$billprnt_id'");
	$cmc_coll_row=mysqli_fetch_object($cmc_coll);

	$sql_prj = mysqli_query($con,"SELECT * FROM prj_project WHERE id=$cmc_coll_row->project_id");
	$fetch_prj = mysqli_fetch_object($sql_prj);

	$project_name=$fetch_prj->pname;

	$sql_amt="SELECT SUM(amount) as ttl_amt FROM coll_cmc_amt_details WHERE unique_id='".$cmc_coll_row->unique_id."'";
	$amt_temp =  mysqli_query($con,$sql_amt);

	$amt_row = mysqli_fetch_object($amt_temp);

	
	if($sts_val==1){
	$appr_id=implode(',', $second_approver);
	$notmsg=$project_name ." PI CMC bill print of amount ".$amt_row->ttl_amt." waiting for approval";
	sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection PI Bill Print",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);
	}
	if($sts_val==4){
	$appr_id=implode(',', $third_approver);
	$notmsg=$project_name ." PI CMC bill print of amount ".$amt_row->ttl_amt." waiting for approval";
	sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection PI Bill Print",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);
	}

	if($sts_val==7 && $cmc_coll_row->inv_no==''){
	$appr_id=implode(',', $first_approver);
	$notmsg=$project_name ." PI CMC bill print of amount ".$amt_row->ttl_amt." waiting for Invoice no. of Bill.";
	sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection INV NO",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);
	}

	if($sts_val==7 && $cmc_coll_row->inv_no!=''){
	$appr_id=$cmc_coll_row->prprd_by_id;
	$notmsg=$project_name ." PI CMC bill print of amount ".$amt_row->ttl_amt."  Approved.";
	sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection INV NO",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);
	}

	

	$sql_aprv_detail=mysqli_query($con , "INSERT INTO `cmc_coll_billprint_aprv` (`bilprnt_id`, `unique_id`, `aprvr_stg`, `aprvr_id`, `msg`, `bill_type`) VALUES ('".$billprnt_id."', '".$unique_id."', '".$sts_val."', '".$prprd_by."', '".$message."', '".$bill_type."')" );

		

		$updt_bp_sts = mysqli_query($con, "UPDATE `coll_cmc_billprint` SET `approve_status`='".$sts_val."'  WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");

		if($sts_val==2){
		$appr_id=$cmc_coll_row->prprd_by_id;
		$emp_query="SELECT * FROM mstr_emp WHERE id='$first_approver[0]'";
        $emp_r=mysqli_query($con,$emp_query);
        $emp_sql=mysqli_fetch_object($emp_r);
		$notmsg=$project_name ."Recheck Of PI CMC bill print of amount ".$amt_row->ttl_amt." by Finance Department.('".$emp_sql->fullname."')";
		sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=2",$_SESSION['ERP_SESS_ID']);
		}
		if($sts_val==5){
		$appr_id=$cmc_coll_row->prprd_by_id;
		$emp_query="SELECT * FROM mstr_emp WHERE id='$second_approver[0]'";
        $emp_r=mysqli_query($con,$emp_query);
        $emp_sql=mysqli_fetch_object($emp_r);
		$notmsg=$project_name ."Recheck Of PI CMC bill print of amount ".$amt_row->ttl_amt." by Commercial Department.('".$emp_sql->fullname."')";
		sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=2",$_SESSION['ERP_SESS_ID']);
		}
		if($sts_val==8){
		$appr_id=$cmc_coll_row->prprd_by_id;
		$emp_query="SELECT * FROM mstr_emp WHERE id='$third_approver[0]'";
        $emp_r=mysqli_query($con,$emp_query);
        $emp_sql=mysqli_fetch_object($emp_r);
		$notmsg=$project_name ."Recheck Of PI CMC bill print of amount ".$amt_row->ttl_amt." by Final.('".$emp_sql->fullname."')";
		sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=2",$_SESSION['ERP_SESS_ID']);
		}

		if($sts_val==3){
		$appr_id=$cmc_coll_row->prprd_by_id;
		$emp_query="SELECT * FROM mstr_emp WHERE id='$first_approver[0]'";
        $emp_r=mysqli_query($con,$emp_query);
        $emp_sql=mysqli_fetch_object($emp_r);
		$notmsg=$project_name ."Reject Of PI CMC bill print of amount ".$amt_row->ttl_amt." by Finance Department.('".$emp_sql->fullname."')";
		sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=5",$_SESSION['ERP_SESS_ID']);
		}
		if($sts_val==6){
		$appr_id=$cmc_coll_row->prprd_by_id;
		$emp_query="SELECT * FROM mstr_emp WHERE id='$second_approver[0]'";
        $emp_r=mysqli_query($con,$emp_query);
        $emp_sql=mysqli_fetch_object($emp_r);
		$notmsg=$project_name ."Reject Of PI CMC bill print of amount ".$amt_row->ttl_amt." by Commercial Department.('".$emp_sql->fullname."')";
		sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=5",$_SESSION['ERP_SESS_ID']);
		}
		if($sts_val==9){
		$appr_id=$cmc_coll_row->prprd_by_id;
		$emp_query="SELECT * FROM mstr_emp WHERE id='$third_approver[0]'";
        $emp_r=mysqli_query($con,$emp_query);
        $emp_sql=mysqli_fetch_object($emp_r);
		$notmsg=$project_name ."Reject Of PI CMC bill print of amount ".$amt_row->ttl_amt." by Final.('".$emp_sql->fullname."')";
		sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_approve.php?tab_type=5",$_SESSION['ERP_SESS_ID']);
		}

		if($sts_val==3 || $sts_val==6 || $sts_val==9){
		$cmc_dlt_list = mysqli_query($con, "DELETE FROM `coll_cmc_list_details`  WHERE unique_id='".$unique_id."' ");
		$cmc_dlt_amt = mysqli_query($con, "DELETE FROM `coll_cmc_amt_details`  WHERE unique_id='".$unique_id."' ");

		
		}
		

 	    if( $sql_aprv_detail )
	    {   
	    	if(isset($_POST['view_page'])){
			$view_page=$_POST["view_page"];
			echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
			}else{
			echo "<script>window.location.href = '../cmc_bill_list_approve.php?tab_type=3'</script>";	
			}
	        
		}
		else
		{
		    echo "<script>window.location.href = '../cmc_bill_list_approve.php?tab_type=3'</script>";
		}
	}

	if ( $bill_type == 'EI' ) 
	{
	$ei_inv_no = $_POST['ei_inv_no'];
	$sts_val = $_POST['bp_status'];
	$message = addslashes(html_entity_decode($_POST['msg_vw_page']));
	if($ei_inv_no!=""){
	$query2="SELECT * FROM coll_cmc_billprint_ei WHERE EI_inv_no='$ei_inv_no'"; 
	$sql_inv_no = mysqli_query($con,$query2);
	}else{
	$unique_id = $_POST['unique_id'];
	$query2="SELECT * FROM coll_cmc_billprint_ei WHERE unique_id='$unique_id'"; 
	$sql_inv_no = mysqli_query($con,$query2);	
	}

	$sql_inv_num=mysqli_num_rows($sql_inv_no);


		while($row_inv_no = mysqli_fetch_object($sql_inv_no)){
			$billprnt_id=$row_inv_no->id;
			$unique_id=$row_inv_no->unique_id;

			$cmc_coll = mysqli_query($con,"SELECT * FROM `coll_cmc_billprint_ei` WHERE id='$billprnt_id'");
			$cmc_coll_row=mysqli_fetch_object($cmc_coll);

			$sql_prj = mysqli_query($con,"SELECT * FROM prj_project WHERE id=$cmc_coll_row->project_id");
			$fetch_prj = mysqli_fetch_object($sql_prj);

			$project_name=$fetch_prj->pname;

			$sql_amt="SELECT SUM(amount) as ttl_amt FROM coll_cmc_amt_details_ei WHERE unique_id='".$cmc_coll_row->unique_id."'";
			$amt_temp =  mysqli_query($con,$sql_amt);

			$amt_row = mysqli_fetch_object($amt_temp);

			if($sts_val==1){
			$appr_id=implode(',', $second_approver);
			$notmsg=$project_name ." EI CMC bill print of amount ".$amt_row->ttl_amt." waiting for approval";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection PI Bill Print",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);
			}
			if($sts_val==4){
			$appr_id=implode(',', $third_approver);
			$notmsg=$project_name ." EI CMC bill print of amount ".$amt_row->ttl_amt." waiting for approval";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection PI Bill Print",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);
			}

			if($sts_val==7 && $cmc_coll_row->EI_inv_no==''){
			$appr_id=implode(',', $first_approver);
			$notmsg=$project_name ." EI CMC bill print of amount ".$amt_row->ttl_amt." waiting for Invoice no. of Bill.";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection INV NO",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);
			}

			if($sts_val==7 && $cmc_coll_row->EI_inv_no!=''){
			$appr_id=$cmc_coll_row->prprd_by_id;
			$notmsg=$project_name ." EI CMC bill print of amount ".$amt_row->ttl_amt."  Approved.";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection INV NO",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php",$_SESSION['ERP_SESS_ID']);
			}

			if($sts_val==2){
			$appr_id=$cmc_coll_row->prprd_by_id;
			$emp_query="SELECT * FROM mstr_emp WHERE id='$first_approver[0]'";
	        $emp_r=mysqli_query($con,$emp_query);
	        $emp_sql=mysqli_fetch_object($emp_r);
			$notmsg=$project_name ."Recheck Of EI CMC bill print of amount ".$amt_row->ttl_amt." by Finance Department.('".$emp_sql->fullname."')";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=2",$_SESSION['ERP_SESS_ID']);
			}
			if($sts_val==5){
			$appr_id=$cmc_coll_row->prprd_by_id;
			$emp_query="SELECT * FROM mstr_emp WHERE id='$second_approver[0]'";
	        $emp_r=mysqli_query($con,$emp_query);
	        $emp_sql=mysqli_fetch_object($emp_r);
			$notmsg=$project_name ."Recheck Of EI CMC bill print of amount ".$amt_row->ttl_amt." by Commercial Department.('".$emp_sql->fullname."')";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=2",$_SESSION['ERP_SESS_ID']);
			}
			if($sts_val==8){
			$appr_id=$cmc_coll_row->prprd_by_id;
			$emp_query="SELECT * FROM mstr_emp WHERE id='$third_approver[0]'";
	        $emp_r=mysqli_query($con,$emp_query);
	        $emp_sql=mysqli_fetch_object($emp_r);
			$notmsg=$project_name ."Recheck Of EI CMC bill print of amount ".$amt_row->ttl_amt." by Final.('".$emp_sql->fullname."')";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=2",$_SESSION['ERP_SESS_ID']);
			}

			if($sts_val==3){
			$appr_id=$cmc_coll_row->prprd_by_id;
			$emp_query="SELECT * FROM mstr_emp WHERE id='$first_approver[0]'";
	        $emp_r=mysqli_query($con,$emp_query);
	        $emp_sql=mysqli_fetch_object($emp_r);
			$notmsg=$project_name ."Reject Of EI CMC bill print of amount ".$amt_row->ttl_amt." by Finance Department.('".$emp_sql->fullname."')";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=5",$_SESSION['ERP_SESS_ID']);
			}
			if($sts_val==6){
			$appr_id=$cmc_coll_row->prprd_by_id;
			$emp_query="SELECT * FROM mstr_emp WHERE id='$second_approver[0]'";
	        $emp_r=mysqli_query($con,$emp_query);
	        $emp_sql=mysqli_fetch_object($emp_r);
			$notmsg=$project_name ."Reject Of EI CMC bill print of amount ".$amt_row->ttl_amt." by Commercial Department.('".$emp_sql->fullname."')";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=5",$_SESSION['ERP_SESS_ID']);
			}
			if($sts_val==9){
			$appr_id=$cmc_coll_row->prprd_by_id;
			$emp_query="SELECT * FROM mstr_emp WHERE id='$third_approver[0]'";
	        $emp_r=mysqli_query($con,$emp_query);
	        $emp_sql=mysqli_fetch_object($emp_r);
			$notmsg=$project_name ."Reject Of EI CMC bill print of amount ".$amt_row->ttl_amt." by Final.('".$emp_sql->fullname."')";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection Recheck",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=5",$_SESSION['ERP_SESS_ID']);
			}

			$sql_aprv_detail=mysqli_query($con , "INSERT INTO `cmc_coll_billprint_aprv` (`bilprnt_id`, `unique_id`, `aprvr_stg`, `aprvr_id`, `msg`, `bill_type`) VALUES ('".$billprnt_id."', '".$unique_id."', '".$sts_val."', '".$prprd_by."', '".$message."', '".$bill_type."')" );

			if( $sql_aprv_detail )
			{ 
			$updt_bp_sts = mysqli_query($con, "UPDATE `coll_cmc_billprint_ei` SET `approve_status`='".$sts_val."'  WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");
			
				if($sts_val==3 || $sts_val==6 || $sts_val==9){
				$cmc_dlt_bp_sts = mysqli_query($con, "DELETE FROM `coll_cmc_list_details_ei` WHERE unique_id='".$unique_id."' ");
				$cmc_dlt_sts = mysqli_query($con, "DELETE FROM `coll_cmc_amt_details_ei` WHERE unique_id='".$unique_id."' ");
				$query_cmc="UPDATE `coll_cmc_billprint` SET `coll_status`='0'  WHERE `unique_id`='".$unique_id."'";
				}
			}
		}
		if(isset($_POST['view_page'])){
		$view_page=$_POST["view_page"];
		echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
		}else{
		echo "<script>window.location.href = '../cmc_bill_list_ei_approve.php?tab_type=3'</script>";
		}
	}
}

?>
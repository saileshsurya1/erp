<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); ?>
<?php
$prprd_by = $_SESSION['ERP_SESS_ID'];

/*******************INSERT QUERY**********/
if( isset($_POST['tsksbmt']) ) // Add query
{
	$invoice_amount = $_POST['invoice_amount'];
    $basic_value = $_POST['basic_value'];
    $gst_value = $_POST['gst_value'];
    $coll_amt = $_POST['coll_amount'];
    $deduction = $_POST['deduction'];
    $bank = $_POST['bank'];
    $pay_mode = $_POST['pay_mode'];
    $cheq = $_POST['cheq'];
    $unique = date("YmdHis");
    $noncollectble_total =    $_POST['noncollectble_total'];
    $collectble_total =   $_POST['collectble_total'];
    $transac_date =date("Y-m-d");
    $cash_recievd =$_POST['cash_recievd'];

    $coll_amount = $cash_recievd+$deduction;

    $org_id = $_POST['org_id'];
    $ei_inv_no =   $_POST['ei_inv_no'];
    $paymnt_id =$_POST['paymnt_id'];
    $client_id =$_POST['client_id'];
    $pay_collec_id =$_POST['pay_collec_id'];
    $all_colection = 0;
    // print_r($_POST);exit;

    $query="INSERT INTO `coll_collection` (`unique_id`, `type`, `invoice_amount`, `basi_value`, `gst_value`, `coll_amount`, `cash_rcv` , `deduction`, `bank`, `paymode`, `chq_no`, `non_collt_total`, `collt_total`, `coll_date`, `payment_id`, `pay_collec_id`, `EI_invoice_no`) VALUES ('".$unique."', '2', '".$invoice_amount."', '".$basic_value."', '".$gst_value."', '".$coll_amount."', '".$cash_recievd."', '".$deduction."', '".$bank."', '".$pay_mode."', '".$cheq."', '".$noncollectble_total."', '".$collectble_total."', '".$transac_date."', '".$paymnt_id."', '".$pay_collec_id."', '".$ei_inv_no."')";
    	$sql = mysqli_query($con,$query);

		

    /*update receive and deduction amount for direct EI
    *****************************************************/
    /*$sql_EI = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE EI_inv_no = '".$ei_inv_no."' ");
    $ftch_EI = mysqli_fetch_object($sql_PI);
    $unique_id = $ftch_EI->unique_id;*/

    $sql_PI = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE EI_inv_no='".$ei_inv_no."' AND collection_approve='0'");
    if ($sql_PI->num_rows==1) 
    {
    	while($row_ei_no=mysqli_fetch_object($sql_PI)){
    	$row_ei_id=$row_ei_no->id;

    	$deduct_amt=$row_ei_no->deduct_amt;
    	$rcvd_amt=$row_ei_no->rcvd_amt;

	    	if($deduct_amt==0 && $rcvd_amt==0){

	    	$update_EI = mysqli_query($con,"UPDATE coll_cmc_billprint_ei SET rcvd_amt='".$cash_recievd."', deduct_amt='".$deduction."' WHERE id='".$row_ei_id."'");
	    	}
	    	elseif($deduct_amt!=0 || $rcvd_amt!=0){
	    	$amt_rcvd=$cash_recievd+$rcvd_amt;
	    	$amt_deduct=$deduction+$deduct_amt;
	    	$update_EI = mysqli_query($con,"UPDATE coll_cmc_billprint_ei SET rcvd_amt='".$amt_rcvd."', deduct_amt='".$amt_deduct."' WHERE id='".$row_ei_id."'");
	    	}
    	}
    }
    /******************************************************/

    if ($sql) 
    {
    	$qry="SELECT DISTINCT EI_inv_no, EI_invoice_date
		FROM coll_cmc_billprint_ei
		WHERE client_id='".$client_id."' AND approve_status='7' AND EI_inv_no!='' AND collection_approve='0'";
		$bprint_ei = mysqli_query($con,$qry);
		foreach ($bprint_ei as $key => $value_EI) 
		{
		/*echo "<pre>";print_r($value_EI);*/
		$sql_collect =  mysqli_query($con,"SELECT SUM(cash_rcv) AS cash_recvd FROM coll_collection WHERE EI_invoice_no='".$value_EI['EI_inv_no']."' AND collection_approve='0'");

		foreach ($sql_collect as $key => $val_collect) 
		{
		$all_colection += $val_collect['cash_recvd'];
		}
		//$coll[$i]=$all_colection;
		}

		$paid_coll = mysqli_query($con,"SELECT * FROM `fin_payment_entry_collection` WHERE id='$pay_collec_id'");
		$coll_row = mysqli_fetch_object($paid_coll);
		$paid_amount=$coll_row->paid_col_amt;

    	if ($all_colection==$paid_amount){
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
			//print_r($first_approver);

			$comm_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_com." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_com.") ");// hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)
			

			$appr_id=implode(',', $first_approver);
			$notmsg="Approval CMC Deduction of collection amount: ".$paid_amount;
			sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Deduction",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
    	}
	    //for work supply total EI amount 
	    $EI_inv_WS = mysqli_query($con,"SELECT bpr_ei.id AS bpr_ei_ID, bpr_ei.unique_id, amt_ei.*
	        FROM coll_cmc_billprint_ei AS bpr_ei
	        RIGHT JOIN coll_cmc_amt_details_ei AS amt_ei ON bpr_ei.unique_id = amt_ei.unique_id
	        WHERE bpr_ei.EI_inv_no='".$ei_inv_no."' AND bpr_ei.approve_status='7' ");

	    $EI_WSamt = $EI_trlamt = 0;

	    foreach ($EI_inv_WS as $key => $EI_inv_WSval) 
	    {
	        // echo "<pre>";
	        // print_r($EI_inv_val);
	        $EI_WSamt += $EI_inv_WSval['amount'];
	    }

	    

	    $toatl_billamt = $EI_WSamt;
	    $sql_total_collection  = mysqli_query($con,"SELECT SUM(coll_amount) AS total_coll_amt FROM coll_collection WHERE EI_invoice_no='".$ei_inv_no."' AND collection_approve='0'");
	    $ftch_coll = mysqli_fetch_object($sql_total_collection);

	    $total_collec = ($ftch_coll->total_coll_amt!='') ? $ftch_coll->total_coll_amt : 0;

	    if( $total_collec == $toatl_billamt )
	    {
	        $sql_update_bill = mysqli_query($con,"UPDATE coll_cmc_billprint_ei SET final_coll_status='1' WHERE EI_inv_no='".$ei_inv_no."' ");
	    }

	    $count_noncollec_amt = count($_POST['non_collectble_amount']);
	    for($i = 0; $i < $count_noncollec_amt;  $i++)
	    {
	        $amount = $_POST['non_collectble_amount'][$i];
	        $noncoll_select = $_POST['noncoll'][$i];
	        if($amount!="" && $amount!=0){
	    	$noncoll_sql = mysqli_query($con, "INSERT INTO `coll_non_cllt_deduction` (`unique_id`, `non_collt_deduction`, `org_id`, `amount`) VALUES ('".$unique."', '".$noncoll_select."', '".$org_id."', '".$amount."') ");
	    	}
	    }

	    $count_collec_amt = count($_POST['collectble_amount']);
	    for($i = 0; $i < $count_collec_amt;  $i++)
	    {
	        $amount = $_POST['collectble_amount'][$i];
	        $coll_select = $_POST['coll'][$i];
	        if($amount!="" && $amount!=0){
	    	$coll_sql = mysqli_query($con, "INSERT INTO `coll_cllt_deduction` (`unique_id`, `collt_deduction`, `org_id`, `amount`) VALUES ('".$unique."', '".$coll_select."', '".$org_id."', '".$amount."') ");
	    	}
	  	}

	  	if ($sql) 
	  	{
	  		echo "<script>window.location.href = '../all_ei_paid_client.php'</script>";
	  	}
	  	else 
	  	{
        	echo "<script>window.location.href = '../all_ei_paid_client.php'</script>";
    	}

	}
}
/*****************************************/

?>
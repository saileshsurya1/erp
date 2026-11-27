<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$prprd_by = $_SESSION['ERP_SESS_ID'];

/*******************INSERT QUERY**********/
if( isset($_POST['tsksbmt']) ) // Add query
{
	$invoice_amount = $_POST['invoice_amount'];
    $basic_value = $_POST['basic_value'];
    $gst_value = $_POST['gst_value'];
    $coll_amount = $_POST['coll_amount'];
    $deduction = $_POST['deduction'];
    $bank = $_POST['bank'];
    $pay_mode = $_POST['pay_mode'];
    $cheq = $_POST['cheq'];
    $unique = date("YmdHis");
    $noncollectble_total =    $_POST['noncollectble_total'];
    $collectble_total =   $_POST['collectble_total'];
    $transac_date =$_POST['transac_datee'];
    $cash_recievd =$_POST['cash_recievd'];

    $ei_inv_no =   $_POST['ei_inv_no'];
    $paymnt_id =$_POST['paymnt_id'];
    $pay_collec_id =$_POST['pay_collec_id'];
    $org_id =$_POST['org_id'];
    // echo "<pre>";print_r($_POST);exit;

    $query="INSERT INTO `coll_collection` (`unique_id`, `invoice_amount`, `basi_value`, `gst_value`, `coll_amount`, `cash_rcv` , `deduction`, `bank`, `paymode`, `chq_no`, `non_collt_total`, `collt_total`, `coll_date`, `payment_id`, `pay_collec_id`, `EI_invoice_no`) VALUES ('".$unique."', '".$invoice_amount."', '".$basic_value."', '".$gst_value."', '".$coll_amount."', '".$cash_recievd."', '".$deduction."', '".$bank."', '".$pay_mode."', '".$cheq."', '".$noncollectble_total."', '".$collectble_total."', '".$transac_date."', '".$paymnt_id."', '".$pay_collec_id."', '".$ei_inv_no."')";
    $sql = mysqli_query($con,$query);

    if ($sql) 
    {
		$sql_bpr_ei  = mysqli_query($con,"SELECT tot_EI_amnt FROM prj_billprint_ei WHERE EI_inv_no='".$ei_inv_no."' ");
		$ftch_bpr_ei = mysqli_fetch_object($sql_bpr_ei);    			

		$toatl_billamt=$ftch_bpr_ei->tot_EI_amnt;

	    $sql_total_collection  = mysqli_query($con,"SELECT SUM(coll_amount) AS total_coll_amt, SUM(cash_rcv) AS tot_cash_rcv, SUM(deduction) AS tot_deduction FROM coll_collection WHERE EI_invoice_no='".$ei_inv_no."' ");
	    $ftch_coll = mysqli_fetch_object($sql_total_collection);

	    $total_collec = ($ftch_coll->total_coll_amt!='') ? $ftch_coll->total_coll_amt : 0;
	    $tot_cash_rcv = ($ftch_coll->tot_cash_rcv!='') ? $ftch_coll->tot_cash_rcv : 0;
	    $tot_deduction = ($ftch_coll->tot_deduction!='') ? $ftch_coll->tot_deduction : 0;

	    if( $total_collec == $toatl_billamt )
	    {
	        $final_coll_status = 1;
	    }
	    else
	    {
	    	$final_coll_status = 0;
	    }

	    //echo $final_coll_status;

	    $sql_update_bill = mysqli_query($con,"UPDATE prj_billprint_ei SET final_coll_status='".$final_coll_status."' WHERE EI_inv_no='".$ei_inv_no."' ");

	    $sql_bprdtl  = mysqli_query($con,"SELECT PI_inv_no, bill_type FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$ei_inv_no."' ");
	    $ftch_bprdtl = mysqli_fetch_object($sql_bprdtl);

	    if ( $ftch_bprdtl->PI_inv_no=='' && $ftch_bprdtl->bill_type=='EI' ) //for direct EI to update received amount and deduct amount
	    {
	    	$sql_update_bill = mysqli_query($con,"UPDATE prj_billprint_ei_dtl SET EI_rcvd_amt='".$tot_cash_rcv."', EI_deduct_amt='".$tot_deduction."' WHERE EI_inv_no='".$ei_inv_no."' ");	    	
	    }

	    $count_noncollec_amt = count($_POST['non_collectble_amount']);
	    for($i = 0; $i < $count_noncollec_amt;  $i++)
	    {
	        $amount = $_POST['non_collectble_amount'][$i];
	        $noncoll_select = $_POST['noncoll'][$i];
	        
	    	$noncoll_sql = mysqli_query($con, "INSERT INTO `coll_non_cllt_deduction` (`unique_id`, `non_collt_deduction`, `org_id`, `amount`) VALUES ('".$unique."', '".$noncoll_select."', '".$org_id."', '".$amount."') ");
	    }

	    $count_collec_amt = count($_POST['collectble_amount']);
	    for($i = 0; $i < $count_collec_amt;  $i++)
	    {
	        $amount = $_POST['collectble_amount'][$i];
	        $coll_select = $_POST['coll'][$i];
	        
	    	$coll_sql = mysqli_query($con, "INSERT INTO `coll_cllt_deduction` (`unique_id`, `collt_deduction`, `org_id`, `amount`) VALUES ('".$unique."', '".$coll_select."', '".$org_id."', '".$amount."') ");
	  	}

	  	if ( $noncoll_sql && $coll_sql ) 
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
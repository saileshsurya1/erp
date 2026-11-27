<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
require_once('../collection_approver.php');
?>
<?php require_once('../../workflownotif.php'); ?>
<?php 
if(isset($_POST['mapping_submit']) && $_POST['mapping_submit']=="Submit"){
	$check_deduct=$_POST['check_deduct'];
	$total_collect=$_POST['total_collect'];
	$pay_collec_id=$_POST['pay_collec_id'];
	$created_by=$_SESSION['ERP_SESS_ID'];
	$cnt_check_deduct=count($check_deduct);
	for($i=0;$i<$cnt_check_deduct;$i++){

		$chk_deduct=$_POST['check_deduct'][$i];
		$ei_inv_no=$_POST['ei_inv_no'.$chk_deduct];
		$collect_sql_temp="SELECT * FROM coll_collection_temp WHERE EI_invoice_no='$ei_inv_no'";
		$collect_query_temp=mysqli_query($con,$collect_sql_temp);
		if(mysqli_num_rows($collect_query_temp)>0){
			$collect_res=mysqli_fetch_object($collect_query_temp);

			$coll_id=$collect_res->id;
			$unique=$collect_res->unique_id;
			$type=$collect_res->type;
			$invoice_amount=$collect_res->invoice_amount;
			$basic_value=$collect_res->basi_value;
			$gst_value=$collect_res->gst_value;
			$coll_amount=$collect_res->coll_amount;
			$cash_recievd=$collect_res->cash_rcv;
			$deduction=$collect_res->deduction;
			$bank=$collect_res->bank;
			$pay_mode=$collect_res->paymode;
			$cheq=$collect_res->chq_no;
			$noncollectble_total=$collect_res->non_collt_total;
			$collectble_total=$collect_res->collt_total;
			$transac_date=$collect_res->coll_date;
			$paymnt_id=$collect_res->payment_id;
			$pay_collec_id=$collect_res->pay_collec_id;
			$ei_inv_no=$collect_res->EI_invoice_no;

			$query="INSERT INTO `coll_collection` (`created_by`, `unique_id`, `type`, `invoice_amount`, `basi_value`, `gst_value`, `coll_amount`, `cash_rcv` , `deduction`, `bank`, `paymode`, `chq_no`, `non_collt_total`, `collt_total`, `coll_date`, `payment_id`, `pay_collec_id`, `EI_invoice_no`) VALUES ('".$created_by."','".$unique."', '".$type."', '".$invoice_amount."', '".$basic_value."', '".$gst_value."', '".$coll_amount."', '".$cash_recievd."', '".$deduction."', '".$bank."', '".$pay_mode."', '".$cheq."', '".$noncollectble_total."', '".$collectble_total."', '".$transac_date."', '".$paymnt_id."', '".$pay_collec_id."', '".$ei_inv_no."')";
    		$sql = mysqli_query($con,$query);

    		$updt_pay_sts = mysqli_query($con, "UPDATE `fin_payment_entry_collection` SET `collection_approve`='0'  WHERE `id`='".$pay_collec_id."' AND payent_id='".$paymnt_id."' ");

    		if($type==2){
    			$sql_PI = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE EI_inv_no='".$ei_inv_no."' AND collection_approve='0' AND PI_inv_no!=''");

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
			    }else{

			    $sql_EI = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE EI_inv_no='".$ei_inv_no."' AND collection_approve='0' AND PI_inv_no=''");
			    
			    	if ($sql_EI->num_rows==1) 
				    {
				    	while($row_ei_no=mysqli_fetch_object($sql_EI)){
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
			    }
			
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

    		}else{
    			$sql_PI  = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE EI_inv_no='".$ei_inv_no."' AND collection_approve='0'");

    			$ftch_bpr_ei = mysqli_fetch_object($sql_PI);    			

				$toatl_billamt=$ftch_bpr_ei->tot_EI_amnt;
				$ei_id=$ftch_bpr_ei->id;
				$client_id=$ftch_bpr_ei->client_id;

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

			    $sql_update_bill = mysqli_query($con,"UPDATE prj_billprint_ei SET final_coll_status='".$final_coll_status."' WHERE EI_inv_no='".$ei_inv_no."' ");

			    $sql_bprdtl  = mysqli_query($con,"SELECT PI_inv_no, bill_type FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$ei_inv_no."' ");
			    $ftch_bprdtl = mysqli_fetch_object($sql_bprdtl);

			    if ( $ftch_bprdtl->PI_inv_no=='' && $ftch_bprdtl->bill_type=='EI' ) //for direct EI to update received amount and deduct amount
			    {
			    	
			    	$sql_update_bill = mysqli_query($con,"UPDATE prj_billprint_ei_dtl SET EI_rcvd_amt='".$tot_cash_rcv."', EI_deduct_amt='".$tot_deduction."' WHERE EI_inv_no='".$ei_inv_no."' ");	    	
			    }else{
			    	$sql_update_bill = mysqli_query($con,"UPDATE prj_billprint_ei_dtl SET EI_rcvd_amt='".$tot_cash_rcv."', EI_deduct_amt='".$tot_deduction."' WHERE EI_inv_no='".$ei_inv_no."' ");	
			    }
					
		    }



    		if($sql){
    			$paid_coll = mysqli_query($con,"SELECT * FROM `fin_payment_entry_collection` WHERE id='$pay_collec_id'");
				$coll_row = mysqli_fetch_object($paid_coll);
				$paid_amount=$coll_row->paid_col_amt;

				

    			$updt_clct=mysqli_query($con,"UPDATE coll_collection_temp SET collection_approve='1' WHERE id='$coll_id'");

	    		$non_clct_temp="SELECT * FROM coll_non_cllt_deduction_temp WHERE EI_inv_no='$ei_inv_no'";
				$non_clct_query_temp=mysqli_query($con,$non_clct_temp);
				if(mysqli_num_rows($non_clct_query_temp)>0){

					while($non_clct_res=mysqli_fetch_object($non_clct_query_temp)){

						$nonclct_id=$non_clct_res->id;
						$unique=$non_clct_res->unique_id;
						$noncoll_select=$non_clct_res->non_collt_deduction;
						$org_id=$non_clct_res->org_id;
						$amount=$non_clct_res->amount;
						$ei_inv_no=$non_clct_res->EI_inv_no;
						$ei_id=$non_clct_res->EI_id;

						$noncoll_sql = mysqli_query($con, "INSERT INTO `coll_non_cllt_deduction` (`created_by`, `unique_id`, `non_collt_deduction`, `org_id`, `amount`, `EI_inv_no`, `EI_id`) VALUES ('".$created_by."','".$unique."', '".$noncoll_select."', '".$org_id."', '".$amount."', '".$ei_inv_no."', '".$ei_id."') ");
						if($noncoll_sql){
							$updt_clct_sql=mysqli_query($con,"UPDATE coll_non_cllt_deduction_temp SET collection_approve='1' WHERE id='$nonclct_id'");
						}
					}
				}

				$clct_temp="SELECT * FROM coll_cllt_deduction_temp WHERE EI_inv_no='$ei_inv_no'";
				$clct_query_temp=mysqli_query($con,$clct_temp);
				if(mysqli_num_rows($clct_query_temp)>0){

					while($clct_res=mysqli_fetch_object($clct_query_temp)){

						$clct_id=$clct_res->id;
						$unique=$clct_res->unique_id;
						$coll_select=$clct_res->collt_deduction;
						$org_id=$clct_res->org_id;
						$amount=$clct_res->amount;
						$ei_inv_no=$clct_res->EI_inv_no;
						$ei_id=$clct_res->EI_id;


						$coll_sql = mysqli_query($con, "INSERT INTO `coll_cllt_deduction` (`created_by`, `unique_id`, `collt_deduction`, `org_id`, `amount`, `EI_inv_no`, `EI_id`) VALUES ('".$created_by."','".$unique."', '".$coll_select."', '".$org_id."', '".$amount."', '".$ei_inv_no."', '".$ei_id."') ");
						if($coll_sql){
							$updt_clct_sql=mysqli_query($con,"UPDATE coll_cllt_deduction_temp SET collection_approve='1' WHERE id='$clct_id'");
						}
					}
					
				}
			  	
			}
			
		}

	}
	$appr_id=implode(',', $first_approver['dept_head']);
	$notmsg="Approval Deduction of collection amount: ".$total_collect;
	sendWfnotification($con,$notmsg,$pay_collec_id,"CMC Deduction",'','',$appr_id,"collection/all_ei_paid_client.php",$_SESSION['ERP_SESS_ID']);
	echo "<script>window.location.href = '../all_ei_paid_client.php'</script>";
}
?>
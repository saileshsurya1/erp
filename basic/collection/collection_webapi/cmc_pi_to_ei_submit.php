<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); ?>
<?php
$prprd_by = $_SESSION['ERP_SESS_ID'];

/*******************INSERT QUERY**********/
if( isset($_POST['EI_submit']) ) // Add query
{
	// echo "<pre>";
	// print_r($_POST);exit;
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

	$second_approver = array();
	foreach ($comm_head as $key => $comm_approve) 
	{
	$second_approver[] = $comm_approve['dept_head'];
	}

	$third_approver = array("1");

	$client_id = $_POST['client'];
	$EI_inv_no = $_POST['EI_no'];
	$EI_inv_date = $_POST['EI_date'];
	$PI_selected = $_POST['PI_check'];

	

	$cnt_sql = "SELECT COUNT(EI_inv_no) AS cnt_Einv_no FROM coll_cmc_billprint_ei WHERE EI_inv_no ='".trim($EI_inv_no)."' ";
	$check_EI_dup=mysqli_query($con,$cnt_sql);
	if(mysqli_num_rows($check_EI_dup)>0){
	$res_check_EI_dup = mysqli_fetch_object($check_EI_dup);
	$cnt_einv_no=$res_check_EI_dup->cnt_Einv_no;
	}else{
	$cnt_einv_no=0;	
	}
	if ( $cnt_einv_no>0 ) 
	{
		echo "<script>window.location.href = '../convert_cmc_ei.php?msg=3'</script>";
	}
	else
	{
		

		foreach ($PI_selected as $key => $bill_id) 
		{
			// echo "<pre>";
			// print_r($bill_id);

			$prj_blprnt=mysqli_query($con,"SELECT * FROM `coll_cmc_billprint` WHERE `id`='".$bill_id."' "); 
			$res_prj_blprnt = mysqli_fetch_object($prj_blprnt);

			$project_id = $res_prj_blprnt->project_id;
			$sp_id = $res_prj_blprnt->sp_id;
			$billing_from = $res_prj_blprnt->billing_from;
			$collection_exe = $res_prj_blprnt->collection_exe;
			$req_no = $res_prj_blprnt->req_no;
			$dated = $res_prj_blprnt->dated;
			$ins_date = $res_prj_blprnt->ins_date;
			$prprd_by_id = $res_prj_blprnt->prprd_by_id;
			$unique_id = $res_prj_blprnt->unique_id;
			$inv_no = $res_prj_blprnt->inv_no;
			$invoice_date = $res_prj_blprnt->invoice_date;
			$orgn = $res_prj_blprnt->orgn;

			$EIreceived_amt = $_POST['rcvd_amt'][$bill_id];
			$EIdeduct_amt = $_POST['deduct_amt'][$bill_id];
			$tot_PI_amount = $_POST['PI_amt'][$bill_id];
			$grand_total_amnt = $_POST['g_total_amnt'];
			$sql_prj = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project_id'");
			$fetch_prj = mysqli_fetch_object($sql_prj);

			$project_name=$fetch_prj->pname;

			$var1="cmc_amt_id".$bill_id;

			if ( array_key_exists("$var1",$_POST) )
			{
				$cmc_amt_id = $_POST["cmc_amt_id".$bill_id];
			}

			/*if ( $tot_PI_amount == $grand_total_amnt ) 
			{
				$updt_billprint_ei = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `final_coll_status`='1' WHERE `id`='".$bill_id."' AND unique_id='".$unique_id."' ");

				$updt_billprint = mysqli_query($con, "UPDATE `prj_billprint` SET `final_coll_status`='1' WHERE `id`='".$bill_id."' AND unique_id='".$unique_id."' ");
			}*/
			
			$query="INSERT INTO `coll_cmc_billprint_ei` (`bill_id`, `type`, `project_id`, `sp_id`, `client_id`, `orgn`, `billing_from`, `collection_exe`, `req_no`, `dated`, `ins_date`, `prprd_by_id`, `unique_id`, `approve_status`, `EI_inv_no`, `EI_invoice_date`, `rcvd_amt`, `deduct_amt`,`PI_inv_no`,`PI_inv_date`,`tot_EI_amnt`,`ei_type`,`followup_status`) VALUES ('".$bill_id."', '2', '".$project_id."', '".$sp_id."', '".$client_id."', '".$orgn."', '".$billing_from."',  '".$collection_exe."', '".$req_no."', '".$dated."', '".$ins_date."', '".$prprd_by_id."', '".$unique_id."', '0', '".$EI_inv_no."', '".$EI_inv_date."', '".$EIreceived_amt."', '".$EIdeduct_amt."', '".$inv_no."', '".$invoice_date."', '".$grand_total_amnt."', '1', '1')";
			$cmc_billprint_EI=mysqli_query($con , $query );

			$bill_id_ei = $con->insert_id;	

			$appr_id=implode(',', $first_approver);
			$notmsg=$project_name ." EI CMC bill print of amount ".$grand_total_amnt." waiting for approval";
			sendWfnotification($con,$notmsg,$bill_id_ei,"CMC Collection EI Bill Print",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);

			if ( $cmc_billprint_EI ) 
			{
				$var="cmc_amt_id".$bill_id;

				if ( array_key_exists("$var",$_POST) )
				{
					
					$y=0;
					foreach ($cmc_amt_id as $key => $all_cmc_amt_id) 
					{
						
						// echo "<pre>";
						// print_r($all_bmname);
						if ( in_array($bill_id,$PI_selected) ) 
						{

							

							$cmc_amt_id1=$_POST["cmc_amt_id".$bill_id][$y];
							$cmc_blprnt=mysqli_query($con,"SELECT * FROM `coll_cmc_amt_details` WHERE `id`='".$cmc_amt_id1."' "); 
							$res_cmc_blprnt = mysqli_fetch_object($cmc_blprnt);

							$basic_req_prcnt = $res_cmc_blprnt->basic_req_prcnt;
							$gst_req_prcnt = $res_cmc_blprnt->gst_req_prcnt;
							$Igst = $res_cmc_blprnt->igst;
							$Cgst = $res_cmc_blprnt->cgst;
							$Sgst = $res_cmc_blprnt->sgst;
							$unit = $res_cmc_blprnt->unit;

							$dist = $res_cmc_blprnt->dist;
							$block = $res_cmc_blprnt->block;
							$gp = $res_cmc_blprnt->gp;
							$village = $res_cmc_blprnt->village;

							$habit = $res_cmc_blprnt->habitate;
							$unique_id = $res_cmc_blprnt->unique_id;
							$y++;

							$rate = $_POST["rate".$y.$bill_id];
							$basic_amount = $_POST["basic_amount".$y.$bill_id];
							$gst_val = $_POST["gst_val".$y.$bill_id];
							$amount = $_POST["amount".$y.$bill_id];
							$total_unit = $_POST["total_unit".$y.$bill_id];

							

							if($total_unit!=0){
							$query1="INSERT INTO `coll_cmc_amt_details_ei`(`bill_id`, `unique_id`, `dist`, `block`, `gp`, `village`, `habitate`, `unit`, `cmc_amt_id`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`, `gst_req_prcnt`) VALUES('".$bill_id."', '".$unique_id."', '".$dist."', '".$block."', '".$gp."', '".$village."', '".$habit."', '".$unit."', '".$cmc_amt_id1."', '".$total_unit."', '".$rate."', '".$Igst."', '".$Cgst."','".$Sgst."', '".$gst_val."', '".$amount."', '".$basic_req_prcnt."', '".$gst_req_prcnt."') ";
							$amt_dtls_EI = mysqli_query($con,$query1);
							
							$u_query1="UPDATE coll_cmc_amt_details SET dist='$dist',block='$block',gp='$gp',village='$village',habitate='$habit',unit='$unit',total_unit='$total_unit',rate='$rate',basic_req_prcnt='$basic_req_prcnt',gst_req_prcnt='$gst_req_prcnt',igst='$Igst',cgst='$Cgst',sgst='$Sgst',gst_val='$gst_val',amount='$amount' WHERE `id`='$cmc_amt_id1' AND unique_id='$unique_id'";
							$amt_temp=mysqli_query($con,$u_query1);


							}else{
							$cmc_dlt_EI = mysqli_query($con,"DELETE FROM `coll_cmc_amt_details` WHERE `id`='$cmc_amt_id1' AND unique_id='$unique_id'");	
							}

							if ( $amt_dtls_EI ) 
							{
								$var2="check".$y.$bill_id;
								if ( array_key_exists("$var2",$_POST) )
								{
									$check_val = $_POST["check".$y.$bill_id];
									//print_r($cmc_dtl_id);
								}
								$k=0;
								foreach ($check_val as $key => $checked_item) 
								{
									// echo "<pre>";
									// print_r($checked_item);
									$cmc_dtl_id1=$_POST["cmc_dtl_id".$y.$bill_id][$k];
									
									
									$k++;

									$cmc_dtls_blprnt=mysqli_query($con,"SELECT * FROM `coll_cmc_list_details` WHERE id='$cmc_dtl_id1' "); 
									
									

									if(mysqli_num_rows($cmc_dtls_blprnt)>0){
									$res_list_blprnt = mysqli_fetch_object($cmc_dtls_blprnt);
									$habitate2=$res_list_blprnt->habitate;
									$period_dt = $_POST["period_dt".$y.$k.$bill_id];
									$unit_pr = $_POST["unit_pr".$y.$k.$bill_id];
									$bill_unit = $_POST["bill_unit".$y.$k.$bill_id];
									if($bill_unit!=0){
										$i_sql="INSERT INTO `coll_cmc_list_details_ei`(unique_id,habitate,period,unit,raised_unit)VALUES('".$unique_id."', '".$habitate2."', '".$period_dt."', '".$unit_pr."', '".$bill_unit."') ";
										$bp_req_EI = mysqli_query($con,$i_sql);

										$dtl_sql="UPDATE `coll_cmc_list_details` SET habitate='$habitate2', period='$period_dt',unit='$unit_pr',raised_unit='$bill_unit' WHERE `id`='$cmc_dtl_id1' AND unique_id='$unique_id'";
										$bp_req_EI = mysqli_query($con,$dtl_sql);
									}else{
										$cmc_dlt_EI = mysqli_query($con,"DELETE FROM `coll_cmc_list_details` WHERE `id`='$cmc_dtl_id1' AND unique_id='$unique_id'");	
										}
									}
								}
							}

						}

					} //prj_amount_detail_ei
				}

				
			}
			else
			{
			    echo "<script>window.location.href = '../convert_cmc_ei.php?msg=2'</script>";
			}

			$bill_print_request_sql=mysqli_query($con, "UPDATE `coll_cmc_billprint` SET coll_status='1',followup_status='1' WHERE `id`='".$bill_id."'");
			
		}//exit; //prj_billprint_ei
	echo "<script>window.location.href = '../cmc_bill_list_ei_approve.php?msg=1'</script>";
	}
}
?>

<?php
/*****************************************/

/*******************UPDATE QUERY**********/
/*if( isset($_POST['EI_update']) ) // Update query
{
	// echo "<pre>";
	// print_r($_POST);exit;
	$edit_id = $_POST['edit_id'];
	$uniq_id = $_POST['uniq_id_further'];
	$bill_against = $_POST['bill_against'];
	$bill_frm = $_POST['bill_frm'];
	$gstn_no = $_POST['gstn_no'];//fected gst
	$ins_date = $_POST['ins_date'];
	$collection_exe = $_POST['collection_exe'];
	$bill_type = $_POST['bill_type'];
	$msg = addslashes(html_entity_decode($_POST['msg']));

	$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint` SET billing_from='".$bill_frm."', gstn_no='".$gstn_no."', ins_date='".$ins_date."', collection_exe='".$collection_exe."', bill_type='".$bill_type."', msg='".$msg."', approve_status='0'  WHERE `id`='".$edit_id."' AND unique_id='".$uniq_id."' ");

	if ( $bill_against == 1 || $bill_against == 2 ) 
	{

		$dlt_amt = $con->prepare("DELETE FROM prj_amt_details WHERE unique_id='".$uniq_id."' AND bill_against='".$bill_against."' ");
		$dlt_amt->execute();

		$BM_arr = array();

	    foreach( $_POST["chkc"] as $key => $val_amt_dtls ) 
	    {
	    	// echo "<pre>";print_r($val_amt_dtls);
			$bms_id = $_POST['bms_id'.$val_amt_dtls];
			$bms_desc = $_POST['bms_desc'.$val_amt_dtls];
			$total_unit = $_POST['total_unit'.$val_amt_dtls];
			$rate = $_POST['rate'.$val_amt_dtls];
			$igst = $_POST['igst'.$val_amt_dtls];
			$cgst = $_POST['cgst'.$val_amt_dtls];
			$sgst = $_POST['sgst'.$val_amt_dtls];
			$gst_val = $_POST['gst_val'.$val_amt_dtls];
			$amount = $_POST['amount'.$val_amt_dtls];
			$basic_req_prcnt = $_POST['req_basic_pay'.$val_amt_dtls];
			$gst_req_prcnt = $_POST['req_gst_pay'.$val_amt_dtls];

			$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details(unique_id, bms_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_req_prcnt, gst_req_prcnt, bill_against) VALUES('".$uniq_id."', '".$bms_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$basic_req_prcnt."', '".$gst_req_prcnt."', '".$bill_against."') ");

			$BM_arr[] = $bms_id;
	    }
		// echo "<pre>";print_r($BM_arr);

	    $dlt_billPreq = $con->prepare("DELETE FROM prj_billprint_request WHERE unique_id='".$uniq_id."' AND bill_against='".$bill_against."' ");
		$dlt_billPreq->execute();

		foreach ($_POST["check"] as $key => $val_bp_req) 
		{
			// echo "<pre>";print_r($val_bp_req);
			$bms_id = $_POST['bmsid'.$val_bp_req];
			$distid = $_POST['distid'.$val_bp_req];
			$blockid = $_POST['blockid'.$val_bp_req];
			$gpid = $_POST['gpid'.$val_bp_req];
			$vllgid = $_POST['vllgid'.$val_bp_req];
			$habitname = $_POST['habitname'.$val_bp_req];
			$quantity = $_POST['quantity'.$val_bp_req];

			if ($bill_against == 1) 
			{
				$WC_date = $_POST['complete_date'.$val_bp_req];
				$amnt_value = $_POST['work_val'.$val_bp_req];
			}

			if ($bill_against == 2) 
			{
				$WC_date = '';
				$amnt_value = $_POST['supply_val'.$val_bp_req];
			}
			
			$raise_bill_unit = $_POST['bill_unit'.$val_bp_req];

			if ( in_array($bms_id, $BM_arr) ) 
			{
				$bp_req_sql = mysqli_query($con,"INSERT INTO prj_billprint_request(bms_id, dist, block, gp, village, habitate, total_site, work_complete_date, value, bill_unit, unique_id, bill_against)VALUES('".$bms_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$WC_date."', '".$amnt_value."', '".$raise_bill_unit."', '".$uniq_id."', '".$bill_against."') ");
			}

		}

		if ( $amt_dtls_sql && $bp_req_sql) 
		{
			echo "<script>window.location.href = '../bill_list_approve.php?msg=1'</script>";
		}
		else
		{
			echo "<script>window.location.href = '../bill_list_approve.php?msg=1'</script>";
		}

	}

	if ( $bill_against == 3 ) 
	{
		$dlt_trial_dtl = $con->prepare("DELETE FROM prj_amt_trial_details WHERE unique_id='".$uniq_id."' ");
		$dlt_trial_dtl->execute();

		foreach ($_POST["chk_trail"] as $key => $val_trl_dtls) 
		{
			$distid = $_POST['dist'.$val_trl_dtls];
			$blockid = $_POST['block'.$val_trl_dtls];
			$gpid = $_POST['gp'.$val_trl_dtls];
			$vllgid = $_POST['village'.$val_trl_dtls];
			$habitname = $_POST['habitate'.$val_trl_dtls];
			$quantity = $_POST['entered_unit'.$val_trl_dtls];
			$rate = $_POST['rate'.$val_trl_dtls];
			$igst = $_POST['igst'.$val_trl_dtls];
			$cgst = $_POST['cgst'.$val_trl_dtls];
			$sgst = $_POST['sgst'.$val_trl_dtls];
			$gst_val = $_POST['gst_val'.$val_trl_dtls];
			$amount = $_POST['amount'.$val_trl_dtls];
			$basic_req_prcnt = $_POST['req_basic_pay_trial'.$val_trl_dtls];
			$gst_req_prcnt = $_POST['req_gst_pay_trial'.$val_trl_dtls];

			$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details(unique_id, dist, block, gp, village, habitate, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_req_prcnt, gst_req_prcnt) VALUES('".$uniq_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_req_prcnt."', '".$gst_req_prcnt."') ");
		}

		if ( $trl_dtls_sql ) 
		{
			echo "<script>window.location.href = '../bill_list_approve.php?msg=1'</script>";
		}
		else
		{
			echo "<script>window.location.href = '../bill_list_approve.php?msg=1'</script>";
		}

	}

	if ( $bill_against == '' ) 
	{
		if ( $updt_bp_sts ) 
		{
			echo "<script>window.location.href = '../bill_list_approve.php?msg=1'</script>";
		}
		else
		{
			echo "<script>window.location.href = '../bill_list_approve.php?msg=1'</script>";
		}
	}

}*/
?>
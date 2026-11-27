<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<?php

$prprd_by = $_SESSION['ERP_SESS_ID'];



/*******************INSERT QUERY**********/

if( isset($_POST['final_sbmt_billprint']) ) {

	// echo "<pre>";

	// print_r($_POST);exit;

	$pname = $_POST['pname'];

	$spid = $_POST['spid'];

	$client_id = $_POST['client_id'];

	$client_name = $_POST['client_name'];

	$client_state = $_POST['client_state'];

	$address = addslashes(html_entity_decode($_POST['address']));

	$email = $_POST['email'];

	$cell = $_POST['cell'];

	$client_gst_no = $_POST['client_gst_no'];

	$pan_no = $_POST['pan_no'];

	$org_id = $_POST['org_id'];

	$bill_frm = $_POST['bill_frm'];

	$gstn_no = $_POST['gstn_no'];

	$date1 = $_POST['date1'];

	$ins_date = $_POST['ins_date'];

	$collection_exe = $_POST['collection_exe'];

	$bill_type = $_POST['bill_type'];

	$uniq_id = $_POST['uniq_id_further'];

	$msg = addslashes(html_entity_decode($_POST['msg']));



	$sql_reqno =  mysqli_query($con,"SELECT req_no FROM prj_billprint ORDER BY id DESC LIMIT 1"); 

	$fetch_reqno = mysqli_fetch_object($sql_reqno);



	if( $fetch_reqno->req_no != ''){

		$req_no = $fetch_reqno->req_no + 1;

	}else{

		$req_no = '1';

	}



	if ( $bill_type=='PI' ) {

		$sql_prj_billprint=mysqli_query($con , "INSERT INTO `prj_billprint` (`project_id`, `sp_id`, `client_id`, `client_name`, `address`, `email`, `cell`, `client_gst_no`, `gstn_no`, `pan_no`, `orgn`, `billing_from`, `collection_exe`, `req_no`, `dated`, `ins_date`, `prprd_by_id`, `unique_id`, `bill_type`, `msg`, `approve_status`) VALUES ('".$pname."', '".$spid."', '".$client_id."', '".$client_name."', '".$address."', '".$email."', '".$cell."', '".$client_gst_no."', '".$gstn_no."', '".$pan_no."', '".$org_id."', '".$bill_frm."', '".$collection_exe."', '".$req_no."', '".$date1."', '".$ins_date."', '".$prprd_by."', '".$uniq_id."', '".$bill_type."', '".$msg."', '0')" );

	}



	if ( $bill_type=='EI' ) { // Add query for direct EI



		$dirct_EI_amnt = mysqli_query($con,"SELECT SUM(amount) AS tot_EI_amnt FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		$fetch_EI_amnt = mysqli_fetch_object($dirct_EI_amnt);



		$tot_EI_amnt = $fetch_EI_amnt->tot_EI_amnt;



		$sql_prj_billprint=mysqli_query($con , "INSERT INTO `prj_billprint_ei` (`project_id`, `sp_id`, `client_id`, `org_id`, `billing_from`, `prprd_by_id`, `EI_msg`, `tot_EI_amnt`) VALUES ('".$pname."', '".$spid."', '".$client_id."', '".$org_id."', '".$bill_frm."', '".$prprd_by."', '".$msg."', '".$tot_EI_amnt."')" );



		$last_ei_id = mysqli_insert_id($con);		



		$prj_billprint_EI_dtl=mysqli_query($con , "INSERT INTO `prj_billprint_ei_dtl` (`bill_id`, `collection_exe`, `req_no`, `dated`, `ins_date`, `unique_id`) VALUES ('".$last_ei_id."', '".$collection_exe."', '".$req_no."', '".$date1."', '".$ins_date."', '".$uniq_id."')" );					

	}



	if ( $sql_prj_billprint ) {



		$amt_dtls_temp =  mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		if ( $amt_dtls_temp->num_rows>0 ) {



			foreach ($amt_dtls_temp as $key => $val_amt_dtls_tmp) {



				$bms_id = $val_amt_dtls_tmp['bms_id'];

				$bms_desc = $val_amt_dtls_tmp['bms_desc'];

				$total_unit = $val_amt_dtls_tmp['total_unit'];

				$rate = $val_amt_dtls_tmp['rate'];

				$igst = $val_amt_dtls_tmp['igst'];

				$cgst = $val_amt_dtls_tmp['cgst'];

				$sgst = $val_amt_dtls_tmp['sgst'];

				$gst_val = $val_amt_dtls_tmp['gst_val'];

				$amount = $val_amt_dtls_tmp['amount'];

				$basic_raise_id = $val_amt_dtls_tmp['basic_raise_id'];

				$basic_percnt = $val_amt_dtls_tmp['basic_percent'];

				$bill_against = $val_amt_dtls_tmp['bill_against'];



				if ( $bill_type=='PI' ) {

					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details(unique_id, bms_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_id, bill_against, basic_percent) VALUES('".$uniq_id."', '".$bms_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_id."', '".$bill_against."', '".$basic_percnt."') ");

					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details_per(unique_id, bms_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_id, bill_against, basic_percent) VALUES('".$uniq_id."', '".$bms_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_id."', '".$bill_against."', '".$basic_percnt."') ");

				}



				if ( $bill_type=='EI' ) {

					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details_ei(unique_id, bms_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_req_prcnt, bill_against, basic_percent) VALUES('".$uniq_id."', '".$bms_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_id."', '".$bill_against."', '".$basic_percnt."') ");

				}

				

			}



			if ( $amt_dtls_sql ) {

				$dlt_amt_dtls = $con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_amt_dtls->execute();

			}



		}





		$bp_req_temp =  mysqli_query($con,"SELECT * FROM prj_billprint_request_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		if ( $bp_req_temp->num_rows>0 ) {



			foreach ($bp_req_temp as $key => $val_bp_req_temp) {



				$bms_id = $val_bp_req_temp['bms_id'];

				$distid = $val_bp_req_temp['dist'];

				$blockid = $val_bp_req_temp['block'];

				$gpid = $val_bp_req_temp['gp'];

				$vllgid = $val_bp_req_temp['village'];

				$habitname = $val_bp_req_temp['habitate'];

				$quantity = $val_bp_req_temp['total_site'];

				$WC_date = $val_bp_req_temp['work_complete_date'];

				$amnt_value = $val_bp_req_temp['value'];

				$raise_bill_unit = $val_bp_req_temp['bill_unit'];

				$bill_against = $val_bp_req_temp['bill_against'];

				$basic_raise_id = $val_bp_req_temp['basic_raise_id'];

				$basic_percent = $val_bp_req_temp['basic_percent'];



				if ( $bill_type=='PI' ) {

					$bp_req_sql = mysqli_query($con,"INSERT INTO prj_billprint_request(bms_id, dist, block, gp, village, habitate, total_site, work_complete_date, value, bill_unit, unique_id, bill_against, basic_raise_id, basic_percent)VALUES('".$bms_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$WC_date."', '".$amnt_value."', '".$raise_bill_unit."', '".$uniq_id."', '".$bill_against."', '".$basic_raise_id."', '".$basic_percent."') ");

					$bp_req_sql = mysqli_query($con,"INSERT INTO prj_billprint_request_per(bms_id, dist, block, gp, village, habitate, total_site, work_complete_date, value, bill_unit, unique_id, bill_against, basic_raise_id, basic_percent)VALUES('".$bms_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$WC_date."', '".$amnt_value."', '".$raise_bill_unit."', '".$uniq_id."', '".$bill_against."', '".$basic_raise_id."', '".$basic_percent."') ");

				}



				if ( $bill_type=='EI' ) {

					$bp_req_sql = mysqli_query($con,"INSERT INTO prj_billprint_request_ei(bms_id, dist, block, gp, village, habitate, total_site, work_complete_date, value, bill_unit, unique_id, bill_against, basic_raise_id, basic_percent)VALUES('".$bms_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$WC_date."', '".$amnt_value."', '".$raise_bill_unit."', '".$uniq_id."', '".$bill_against."', '".$basic_raise_id."', '".$basic_percent."') ");

				}

			}



			if ( $bp_req_sql ) {

				$dlt_billPreq_dtl = $con->prepare("DELETE FROM prj_billprint_request_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_billPreq_dtl->execute();

			}

		}





		$trialdtls_temp =  mysqli_query($con,"SELECT * FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		if ( $trialdtls_temp->num_rows>0 ) {



			foreach ($trialdtls_temp as $key => $val_trl_dtls_tmp) {



				$distid = $val_trl_dtls_tmp['dist'];

				$blockid = $val_trl_dtls_tmp['block'];

				$gpid = $val_trl_dtls_tmp['gp'];

				$vllgid = $val_trl_dtls_tmp['village'];

				$habitname = $val_trl_dtls_tmp['habitate'];

				$quantity = $val_trl_dtls_tmp['total_unit'];

				$rate = $val_trl_dtls_tmp['rate'];

				$igst = $val_trl_dtls_tmp['igst'];

				$cgst = $val_trl_dtls_tmp['cgst'];

				$sgst = $val_trl_dtls_tmp['sgst'];

				$gst_val = $val_trl_dtls_tmp['gst_val'];

				$amount = $val_trl_dtls_tmp['amount'];

				$basic_raise_prcnt = $val_trl_dtls_tmp['basic_raise_prcnt'];



				if ( $bill_type=='PI' ) {

					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details(unique_id, dist, block, gp, village, habitate, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt) VALUES('".$uniq_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."') ");

					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details_per(unique_id, dist, block, gp, village, habitate, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt) VALUES('".$uniq_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."') ");

				}



				if ( $bill_type=='EI' ) {

					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details_ei(unique_id, dist, block, gp, village, habitate, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_req_prcnt) VALUES('".$uniq_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."') ");

				}

			}



			if ( $trl_dtls_sql ) {

				$dlt_trial_temp_dtl = $con->prepare("DELETE FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_trial_temp_dtl->execute();

			}



		}

        

        /*if ( $bill_type=='PI' ) 

        {

        	$msg=1;

        }

        if ( $bill_type=='EI' ) 

        {

        	$msg=3;

        }

        echo "<script>window.location.href = '../billprint_request.php?msg='".$msg."'</script>";*/

        echo "<script>window.location.href = '../billprint_request.php?msg=1'</script>";

	}else{

		$dlt_amt_dtls = $con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_amt_dtls->execute();



		$dlt_billPreq_dtl = $con->prepare("DELETE FROM prj_billprint_request_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

		$dlt_billPreq_dtl->execute();



		$dlt_trial_temp_dtl = $con->prepare("DELETE FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

		$dlt_trial_temp_dtl->execute();



	    echo "<script>window.location.href = '../billprint_request.php?msg=2'</script>";

	}



}

/*****************************************/



/*******************UPDATE QUERY**********/

if( isset($_POST['billprint_req_updt']) ) // Update query for PI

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

			$basic_raise_id = $_POST['basc_raise'.$val_amt_dtls];



			$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details(unique_id, bms_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_id, bill_against) VALUES('".$uniq_id."', '".$bms_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_id."', '".$bill_against."') ");



			$BM_arr['bms_id'][]= $bms_id;

			$BM_arr[$bms_id]= $basic_raise_id;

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

				//$WC_date = $_POST['complete_date'.$val_bp_req];

				$amnt_value = $_POST['work_val'.$val_bp_req];

			}



			if ($bill_against == 2) 

			{

				//$WC_date = '';

				$amnt_value = $_POST['supply_val'.$val_bp_req];

			}

			

			$raise_bill_unit = $_POST['bill_unit'.$val_bp_req];



			if ( in_array($bms_id, $BM_arr['bms_id']) ) 

			{

				$basc_raise_id = $BM_arr[$bms_id];



				$get_bill_percent = mysqli_query($con,"SELECT billing_per FROM prj_bms_billing WHERE id='".$basc_raise_id."' ");

				$res_bill_percent = mysqli_fetch_object($get_bill_percent);



				$bill_percent = $res_bill_percent->billing_per;



				$bp_req_sql = mysqli_query($con,"INSERT INTO prj_billprint_request(bms_id, dist, block, gp, village, habitate, total_site, value, bill_unit, unique_id, bill_against, basic_raise_id, basic_percent)VALUES('".$bms_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$amnt_value."', '".$raise_bill_unit."', '".$uniq_id."', '".$bill_against."', $basc_raise_id, $bill_percent) ");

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

			$basic_raise_prcnt = $_POST['req_basic_pay_trial'.$val_trl_dtls];



			$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details(unique_id, dist, block, gp, village, habitate, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt) VALUES('".$uniq_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."') ");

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



}

?>
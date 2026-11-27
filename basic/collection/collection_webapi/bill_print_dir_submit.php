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

	$uniq_id = $_POST['uniqueid'];

	$msg = addslashes(html_entity_decode($_POST['msg']));



	$sql_reqno =  mysqli_query($con,"SELECT req_no FROM prj_billprint ORDER BY id DESC LIMIT 1"); 

	$fetch_reqno = mysqli_fetch_object($sql_reqno);



	if( $fetch_reqno->req_no != ''){

		$req_no = $fetch_reqno->req_no + 1;

	}else{

		$req_no = '1';

	}



	if ( $bill_type=='PI' ) {
        //echo "INSERT INTO `prj_billprint` (`project_id`, `pi_type`, `sp_id`, `client_id`, `client_name`, `address`, `email`, `cell`, `client_gst_no`, `gstn_no`, `pan_no`, `orgn`, `billing_from`, `collection_exe`, `req_no`, `dated`, `ins_date`, `prprd_by_id`, `unique_id`, `bill_type`, `msg`, `approve_status`) VALUES ('".$pname."', '1', '".$spid."', '".$client_id."', '".$client_name."', '".$address."', '".$email."', '".$cell."', '".$client_gst_no."', '".$gstn_no."', '".$pan_no."', '".$org_id."', '".$bill_frm."', '".$collection_exe."', '".$req_no."', '".$date1."', '".$ins_date."', '".$prprd_by."', '".$uniq_id."', '".$bill_type."', '".$msg."', '0')";
		$sql_prj_billprint=mysqli_query($con , "INSERT INTO `prj_billprint` (`project_id`, `pi_type`, `sp_id`, `client_id`, `client_name`, `address`, `email`, `cell`, `client_gst_no`, `gstn_no`, `pan_no`, `orgn`, `billing_from`, `collection_exe`, `req_no`, `dated`, `ins_date`, `prprd_by_id`, `unique_id`, `bill_type`, `msg`, `approve_status`) VALUES ('".$pname."', '1', '".$spid."', '".$client_id."', '".$client_name."', '".$address."', '".$email."', '".$cell."', '".$client_gst_no."', '".$gstn_no."', '".$pan_no."', '".$org_id."', '".$bill_frm."', '".$collection_exe."', '".$req_no."', '".$date1."', '".$ins_date."', '".$prprd_by."', '".$uniq_id."', '".$bill_type."', '".$msg."', '0')" );

	}



	if ( $bill_type=='EI' ) { // Add query for direct EI



		$dirct_EI_amnt = mysqli_query($con,"SELECT SUM(amount) AS tot_EI_amnt FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		$fetch_EI_amnt = mysqli_fetch_object($dirct_EI_amnt);



		$tot_EI_amnt = $fetch_EI_amnt->tot_EI_amnt;



		$sql_prj_billprint=mysqli_query($con , "INSERT INTO `prj_billprint_ei` (`project_id`, `ei_type`, `sp_id`, `client_id`, `org_id`, `billing_from`, `prprd_by_id`, `EI_msg`, `tot_EI_amnt`) VALUES ('".$pname."', '1', '".$spid."', '".$client_id."', '".$org_id."', '".$bill_frm."', '".$prprd_by."', '".$msg."', '".$tot_EI_amnt."')" );



		$last_ei_id = mysqli_insert_id($con);		



		$prj_billprint_EI_dtl=mysqli_query($con , "INSERT INTO `prj_billprint_ei_dtl` (`bill_id`, `collection_exe`, `req_no`, `dated`, `ins_date`, `bill_type`, `unique_id`) VALUES ('".$last_ei_id."', '".$collection_exe."', '".$req_no."', '".$date1."', '".$ins_date."', 'EI', '".$uniq_id."')" );					

	}



	if ( $sql_prj_billprint ) {



		$amt_dtls_temp =  mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		if ( $amt_dtls_temp->num_rows>0 ) {



			foreach ($amt_dtls_temp as $key => $val_amt_dtls_tmp) {



				//$bms_id = $val_amt_dtls_tmp['bms_id'];

				$bms_desc = $val_amt_dtls_tmp['bms_desc'];

				$total_unit = $val_amt_dtls_tmp['total_unit'];

				$uom = $val_amt_dtls_tmp['uom'];

				$rate = $val_amt_dtls_tmp['rate'];

				$igst = $val_amt_dtls_tmp['igst'];

				$cgst = $val_amt_dtls_tmp['cgst'];

				$sgst = $val_amt_dtls_tmp['sgst'];

				$gst_val = $val_amt_dtls_tmp['gst_val'];

				$amount = $val_amt_dtls_tmp['amount'];

				$basic_percent = $val_amt_dtls_tmp['basic_percent'];

				$bill_against = $val_amt_dtls_tmp['bill_against'];

				if ( $bill_type=='PI' ) {
					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details(unique_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, bill_against, basic_percent, uom) VALUES('".$uniq_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$bill_against."', '".$basic_percent."', '".$uom."') ");

					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details_per(unique_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, bill_against, basic_percent) VALUES('".$uniq_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$bill_against."', '".$basic_percent."', '".$uom."') ");
				}



				if ( $bill_type=='EI' ) {
					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details_ei(unique_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount,  bill_against, basic_percent, uom) VALUES('".$uniq_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$bill_against."', '".$basic_percent."','".$uom."') ");
				}

			}



			if ( $amt_dtls_sql ) {

				$dlt_amt_dtls = $con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_amt_dtls->execute();

			}
		}


		$trialdtls_temp =  mysqli_query($con,"SELECT * FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		if ( $trialdtls_temp->num_rows>0 ) {



			foreach ($trialdtls_temp as $key => $val_trl_dtls_tmp) {

				$trial_desc = $val_trl_dtls_tmp['trial_desc'];

				$quantity = $val_trl_dtls_tmp['total_unit'];

				$uom = $val_trl_dtls_tmp['uom'];

				$rate = $val_trl_dtls_tmp['rate'];

				$igst = $val_trl_dtls_tmp['igst'];

				$cgst = $val_trl_dtls_tmp['cgst'];

				$sgst = $val_trl_dtls_tmp['sgst'];

				$gst_val = $val_trl_dtls_tmp['gst_val'];

				$amount = $val_trl_dtls_tmp['amount'];

				$basic_raise_prcnt = $val_trl_dtls_tmp['basic_raise_prcnt'];



				if ( $bill_type=='PI' ) {
					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details(unique_id, trial_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt, uom) VALUES('".$uniq_id."', '".$trial_desc."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."', '".$uom."') ");
                    
					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details_per(unique_id, trial_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt,uom) VALUES('".$uniq_id."', '".$trial_desc."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."', '".$uom."') ");

				}



				if ( $bill_type=='EI' ) {

					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details_ei(unique_id, bill_id, trial_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_req_prcnt,uom) VALUES('".$uniq_id."', '".$last_ei_id."', '".$trial_desc."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."','".$uom."') ");

				}

			}



			if ( $trl_dtls_sql ) {

				$dlt_trial_temp_dtl = $con->prepare("DELETE FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_trial_temp_dtl->execute();

			}



		}

        if ( $bill_type=='PI' ) {
            echo "<script>window.location.href = '../bill_list_approve_direct_pi.php?msg=1'</script>";
        }else{
            echo "<script>window.location.href = '../bill_list_approve_direct_ei.php?msg=1'</script>";
        }
        

	}else{

		$dlt_amt_dtls = $con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_amt_dtls->execute();



		$dlt_billPreq_dtl = $con->prepare("DELETE FROM prj_billprint_request_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

		$dlt_billPreq_dtl->execute();



		$dlt_trial_temp_dtl = $con->prepare("DELETE FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

		$dlt_trial_temp_dtl->execute();



	    echo "<script>window.location.href = '../billprint_request_direct.php?msg=2'</script>";

	}



}

/*****************************************/



/*******************UPDATE QUERY**********/

if( isset($_POST['billprint_req_updt']) ) // Update query for PI

{

	// echo "<pre>";

	// print_r($_POST);exit;

	$edit_id = $_POST['edit_id'];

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

	$uniq_id = $_POST['uniqueid'];

	$msg = addslashes(html_entity_decode($_POST['msg']));

	if ( $bill_type=='PI' ) { 

		$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint` SET `project_id`='".$pname."', `pi_type`='1', `sp_id`='".$spid."', `client_id`= '".$client_id."', `client_name`='".$client_name."', `address`='".$address."', `email`='".$email."', `cell`='".$cell."', `client_gst_no`='".$client_gst_no."', `gstn_no`='".$gstn_no."', `pan_no`='".$pan_no."', `orgn`='".$org_id."', `billing_from`='".$bill_frm."', `gstn_no`='".$gstn_no."', `ins_date`='".$ins_date."', `collection_exe`='".$collection_exe."', `bill_type`='".$bill_type."', `msg`='".$msg."', approve_status='0'  WHERE `id`='".$edit_id."' AND unique_id='".$uniq_id."' ");

	}

	if ( $bill_type=='EI' ) { // Add query for direct EI

		$dlt_dtl = $con->prepare("DELETE FROM prj_billprint_ei_dtl WHERE unique_id='".$uniq_id."'");

		$dlt_dtl->execute();

		$dirct_EI_amnt = mysqli_query($con,"SELECT SUM(amount) AS tot_EI_amnt FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		$fetch_EI_amnt = mysqli_fetch_object($dirct_EI_amnt);

		$dirct_EI_amnt_trial = mysqli_query($con,"SELECT SUM(amount) AS tot_EI_amnt_trial FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		$fetch_EI_amnt_trial = mysqli_fetch_object($dirct_EI_amnt_trial);

		$tot_EI_amnt = $fetch_EI_amnt->tot_EI_amnt+$fetch_EI_amnt_trial->tot_EI_amnt_trial;
		

		$updt_bp_sts=mysqli_query($con , "UPDATE `prj_billprint_ei` SET `project_id`='".$pname."', `ei_type`='1', `sp_id`='".$spid."', `client_id`= '".$client_id."', `org_id`='".$org_id."', `billing_from`='".$bill_frm."', `EI_msg`='".$msg."', `tot_EI_amnt`='".$tot_EI_amnt."', approve_status='0'  WHERE `id`='".$edit_id."'");



		$last_ei_id = $edit_id;
		
		$sql_reqno =  mysqli_query($con,"SELECT req_no FROM prj_billprint_ei_dtl ORDER BY id DESC LIMIT 1"); 

		$fetch_reqno = mysqli_fetch_object($sql_reqno);



		if( $fetch_reqno->req_no != ''){

			$req_no = $fetch_reqno->req_no + 1;

		}else{

			$req_no = '1';

		}



		$prj_billprint_EI_dtl=mysqli_query($con , "INSERT INTO `prj_billprint_ei_dtl` (`bill_id`, `collection_exe`, `req_no`, `dated`, `ins_date`, `bill_type`, `unique_id`) VALUES ('".$last_ei_id."', '".$collection_exe."', '".$req_no."', '".$date1."', '".$ins_date."', 'EI', '".$uniq_id."')" );					

	}

	

	if ( $updt_bp_sts ) {

		$amt_dtls_temp =  mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		if ( $amt_dtls_temp->num_rows>0 ) {
			if ( $bill_type!='EI' ) {
				$dlt_amt = $con->prepare("DELETE FROM prj_amt_details WHERE unique_id='".$uniq_id."' AND status='1'");

				$dlt_amt->execute();

				$dlt_amt_per = $con->prepare("DELETE FROM prj_amt_details_per WHERE unique_id='".$uniq_id."' AND status='1'");

				$dlt_amt_per->execute();
			}else{
				$dlt_amt_ei = $con->prepare("DELETE FROM prj_amt_details_ei WHERE unique_id='".$uniq_id."' AND status='1'");

				$dlt_amt_ei->execute();
				
			}

			foreach ($amt_dtls_temp as $key => $val_amt_dtls_tmp) {
				//$bms_id = $val_amt_dtls_tmp['bms_id'];

				$bms_desc = $val_amt_dtls_tmp['bms_desc'];

				$total_unit = $val_amt_dtls_tmp['total_unit'];

				$uom = $val_amt_dtls_tmp['uom'];

				$rate = $val_amt_dtls_tmp['rate'];

				$igst = $val_amt_dtls_tmp['igst'];

				$cgst = $val_amt_dtls_tmp['cgst'];

				$sgst = $val_amt_dtls_tmp['sgst'];

				$gst_val = $val_amt_dtls_tmp['gst_val'];

				$amount = $val_amt_dtls_tmp['amount'];

				$basic_percent = $val_amt_dtls_tmp['basic_percent'];

				$bill_against = $val_amt_dtls_tmp['bill_against'];

				if ( $bill_type=='PI' ) {
					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details(unique_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, bill_against, basic_percent, uom) VALUES('".$uniq_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$bill_against."', '".$basic_percent."', '".$uom."') ");

					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details_per(unique_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, bill_against, basic_percent, uom) VALUES('".$uniq_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$bill_against."', '".$basic_percent."', '".$uom."') ");
				}



				if ( $bill_type=='EI' ) {

					$amt_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_details_ei(unique_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount,  bill_against, basic_percent, uom) VALUES('".$uniq_id."', '".$bms_desc."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$bill_against."', '".$basic_percent."', '".$uom."') ");

				}

			}



			if ( $amt_dtls_sql ) {

				$dlt_amt_dtls = $con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_amt_dtls->execute();

			}
		}


		$trialdtls_temp =  mysqli_query($con,"SELECT * FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' "); 

		if ( $trialdtls_temp->num_rows>0 ) {
			if ( $bill_type!='EI' ) {
				$dlt_amt_trial = $con->prepare("DELETE FROM prj_amt_trial_details WHERE unique_id='".$uniq_id."' AND status='1'");

				$dlt_amt_trial->execute();

				$dlt_amt_trial_per = $con->prepare("DELETE FROM prj_amt_trial_details_per WHERE unique_id='".$uniq_id."' AND status='1'");

				$dlt_amt_trial_per->execute();
			}else{
				$dlt_amt_trial_ei = $con->prepare("DELETE FROM prj_amt_trial_details_ei WHERE unique_id='".$uniq_id."' AND status='1'");

				$dlt_amt_trial_ei->execute();
			}

			foreach ($trialdtls_temp as $key => $val_trl_dtls_tmp) {

				$trial_desc = $val_trl_dtls_tmp['trial_desc'];

				$quantity = $val_trl_dtls_tmp['total_unit'];

				$uom = $val_trl_dtls_tmp['uom'];

				$rate = $val_trl_dtls_tmp['rate'];

				$igst = $val_trl_dtls_tmp['igst'];

				$cgst = $val_trl_dtls_tmp['cgst'];

				$sgst = $val_trl_dtls_tmp['sgst'];

				$gst_val = $val_trl_dtls_tmp['gst_val'];

				$amount = $val_trl_dtls_tmp['amount'];

				$basic_raise_prcnt = $val_trl_dtls_tmp['basic_raise_prcnt'];



				if ( $bill_type=='PI' ) {

					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details(unique_id, trial_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt,uom) VALUES('".$uniq_id."', '".$trial_desc."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."', '".$uom."') ");
                    
					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details_per(unique_id, trial_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt,uom) VALUES('".$uniq_id."', '".$trial_desc."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."', '".$uom."') ");

				}



				if ( $bill_type=='EI' ) {

					$trl_dtls_sql = mysqli_query($con,"INSERT INTO prj_amt_trial_details_ei(unique_id, bill_id, trial_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_req_prcnt,uom) VALUES('".$uniq_id."', '".$last_ei_id."', '".$trial_desc."', '".$quantity."', '".$rate."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."', '".$uom."') ");

				}

			}



			if ( $trl_dtls_sql ) {

				$dlt_trial_temp_dtl = $con->prepare("DELETE FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_trial_temp_dtl->execute();

			}



		}

        if ( $bill_type=='PI' ) {
            echo "<script>window.location.href = '../bill_list_approve_direct_pi.php?msg=1'</script>";
        }else{
            echo "<script>window.location.href = '../bill_list_approve_direct_ei.php?msg=1'</script>";
        }
        

	}else{

		$dlt_amt_dtls = $con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

				$dlt_amt_dtls->execute();



		$dlt_billPreq_dtl = $con->prepare("DELETE FROM prj_billprint_request_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

		$dlt_billPreq_dtl->execute();



		$dlt_trial_temp_dtl = $con->prepare("DELETE FROM prj_amt_trial_details_temp WHERE unique_id='".$uniq_id."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ");

		$dlt_trial_temp_dtl->execute();

		if($bill_type=='PI'){

	    echo "<script>window.location.href = '../billprint_request_direct.php?edit_id=$edit_id&msg=2'</script>";

		}else{

		echo "<script>window.location.href = '../billprint_request_direct.php?edit_id=$edit_id&bill_type=EI&msg=2'</script>";

		}

	}



}

?>
<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<?php

$prprd_by = $_SESSION['ERP_SESS_ID'];



/*******************INSERT QUERY**********/

if( isset($_POST['EI_submit']) ) // Add query for multiple PI to single EI

{

	// echo "<pre>";print_r($_POST);exit;



	$client_id = $_POST['client'];

	$project_id = $_POST['project'];

	$sp_id = $_POST['subproject'];

	$billing_from = $_POST['billing_from'];

	$org_id = $_POST['org_id'];



	$EI_inv_no = $_POST['EI_no'];

	$EI_inv_date = $_POST['EI_date'];

	$PI_selected = $_POST['PI_check'];
	//print_r($PI_selected);exit;


	$tot_grandamnt_EI = 0;



	$check_EI_dup=mysqli_query($con,"SELECT COUNT(EI_inv_no) AS cnt_Einv_no FROM prj_billprint_ei WHERE EI_inv_no ='".trim($EI_inv_no)."' ");

	$res_check_EI_dup = mysqli_fetch_object($check_EI_dup);



	if ( $res_check_EI_dup->cnt_Einv_no>0 ) {

		echo "<script>window.location.href = '../create_EI.php?msg=3'</script>";

	}else{

		$prj_billprint_EI=mysqli_query($con , "INSERT INTO `prj_billprint_ei` (`ei_type`,`project_id`, `sp_id`, `client_id`, `org_id`, `billing_from`, `approve_status`, `EI_inv_no`, `EI_invoice_date`, `prprd_by_id`, `followup_status`) VALUES ('2','".$project_id."', '".$sp_id."', '".$client_id."', '".$org_id."', '".$billing_from."', '0', '".$EI_inv_no."', '".$EI_inv_date."', '".$prprd_by."', '1')" );

		$ei_id=$con->insert_id;

		if ( $prj_billprint_EI ) {



			foreach ($PI_selected as $key => $bill_id) {

				// echo "<pre>";print_r($bill_id); 



				$prj_blprnt=mysqli_query($con,"SELECT * FROM `prj_billprint` WHERE `id`='".$bill_id."' "); 

				$res_prj_blprnt = mysqli_fetch_object($prj_blprnt);



				$collection_exe = $res_prj_blprnt->collection_exe;

				$req_no = $res_prj_blprnt->req_no;

				$dated = $res_prj_blprnt->dated;

				$ins_date = $res_prj_blprnt->ins_date;

				$unique_id = $res_prj_blprnt->unique_id;

				$PI_inv_no = $res_prj_blprnt->inv_no;

				$PI_inv_dt = $res_prj_blprnt->invoice_date;

				$bill_type = $res_prj_blprnt->bill_type;

				$msg = $res_prj_blprnt->msg;				



				$EIreceived_amt = $_POST['rcvd_amt'][$bill_id];

				$EIdeduct_amt = $_POST['deduct_amt'][$bill_id];

				$tot_PI_amount = $_POST['PI_amt'][$bill_id];

				$trl_PIamnt = $_POST['trl_PIamnt'][$bill_id];

				$WS_PIamnt = $_POST['WS_PIamnt'][$bill_id];

				$grand_total_amnt = $_POST['grand_total_amnt'][$bill_id];



				$tot_grandamnt_EI += $_POST['grand_total_amnt'][$bill_id]; 



				$amt_id = 'res_amt_id_'.$bill_id;

				$trl_amt_id = 'amt_trl_id_'.$bill_id;

				if ( array_key_exists($amt_id,$_POST) ){

					

					$amtid = $_POST[$amt_id];

				}



				if ( array_key_exists($trl_amt_id,$_POST) ){

					$trl_amtid = $_POST[$trl_amt_id];

				}

				

				$prj_billprint_EI_dtl=mysqli_query($con , "INSERT INTO `prj_billprint_ei_dtl` (`bill_id`, `EI_inv_no`, `EI_rcvd_amt`, `EI_deduct_amt`, `collection_exe`, `req_no`, `dated`, `ins_date`, `unique_id`, `bill_type`, `PI_inv_no`, `PI_inv_dt`, `msg`) VALUES ('".$bill_id."', '".$EI_inv_no."', '".$EIreceived_amt."', '".$EIdeduct_amt."', '".$collection_exe."', '".$req_no."', '".$dated."', '".$ins_date."', '".$unique_id."', '".$bill_type."', '".$PI_inv_no."', '".$PI_inv_dt."', '".$msg."')" );

				
				
				

				if ( $prj_billprint_EI_dtl ) {

					$ei_dtl_sql=mysqli_query($con,"SELECT * FROM prj_billprint_ei_dtl ORDER BY id DESC LIMIT 0,1");
					if(mysqli_num_rows($ei_dtl_sql)>0){
						$ei_dtl_fetch=mysqli_fetch_object($ei_dtl_sql);
						$ei_dtl_id=$ei_dtl_fetch->id;
					}else{
						$ei_dtl_id="";
					}

					$all_rest_pending_trial_unit=1;
					$rest_bill_unit=0;

					if ( array_key_exists($amt_id,$_POST) ){

						

						foreach ($amtid as $key => $all_amt_id) {

							//echo "<pre>";print_r($all_amt_id);



							if ( in_array($bill_id,$PI_selected) ) {

                                $amt_detl_sql=mysqli_query($con,"SELECT id,total_unit FROM prj_amt_details_per WHERE id='$all_amt_id'");
                                $fetch_amt_dtl=mysqli_fetch_object($amt_detl_sql);
								
								$bms_desc = $_POST['bms_desc_'.$bill_id.'_'.$all_amt_id];

								$rate = $_POST['rate_'.$bill_id.'_'.$all_amt_id];

								$raised_qty = $_POST['raised_qty_'.$bill_id.'_'.$all_amt_id];
								
                                $basic_per = $_POST['basic_req_'.$bill_id.'_'.$all_amt_id];

								$Igst = $_POST['Igst_'.$bill_id.'_'.$all_amt_id];

								$Cgst = $_POST['Cgst_'.$bill_id.'_'.$all_amt_id];

								$Sgst = $_POST['Sgst_'.$bill_id.'_'.$all_amt_id];

								$total_basic = $_POST['tot_basic_'.$bill_id.'_'.$all_amt_id];

								$total_gst = $_POST['tot_gst_'.$bill_id.'_'.$all_amt_id];

								$g_total = $_POST['g_total_'.$bill_id.'_'.$all_amt_id];

								$bill_against = $_POST['bill_against_'.$bill_id.'_'.$all_amt_id];
								
                                $rest_ttl_unit=$fetch_amt_dtl->total_unit-$raised_qty;

                                                     
                                $updt_amt_per=mysqli_query($con,"UPDATE prj_amt_details_per SET total_unit='$rest_ttl_unit' WHERE id='$all_amt_id'");


                                if ($raised_qty==0) {

                                	continue;

                                }else{



                                	$all_bpr_check = $_POST['check_'.$bill_id.'_'.$all_amt_id];

                                	$amt_dtls_EI = mysqli_query($con,"INSERT INTO `prj_amt_details_ei`(`ei_id`,`pi_amt_id`,`bill_id`, `unique_id`, `bms_desc`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_percent`, `bill_against`) VALUES(('".$ei_id."','".$all_amt_id."','".$bill_id."', '".$unique_id."', '".$bms_desc."', '".$raised_qty."', '".$rate."', '".$Igst."', '".$Cgst."','".$Sgst."', '".$total_gst."', '".$g_total."', '".$basic_per."', '".$bill_against."') ");

                                }                                                            

							}							

						}  



					}// prj_amt_details_ei

					if ( array_key_exists($trl_amt_id,$_POST) ){

						foreach ($trl_amtid as $key => $all_trlamt_id) {


							if ( in_array($bill_id,$PI_selected) ) {

								$rate_trl = $_POST['rate_'.$bill_id.'_'.$all_trlamt_id];

								$raised_qty_trl = $_POST['raised_qty_'.$bill_id.'_'.$all_trlamt_id];

								$basic_req_trl = $_POST['basic_req_'.$bill_id.'_'.$all_trlamt_id];

								$Igst_trl = $_POST['Igst_'.$bill_id.'_'.$all_trlamt_id];

								$Cgst_trl = $_POST['Cgst_'.$bill_id.'_'.$all_trlamt_id];

								$Sgst_trl = $_POST['Sgst_'.$bill_id.'_'.$all_trlamt_id];

								$total_basic_trl = $_POST['tot_basic_'.$bill_id.'_'.$all_trlamt_id];

								$total_gst_trl = $_POST['tot_gst_'.$bill_id.'_'.$all_trlamt_id];

								$g_total_trl = $_POST['g_total_'.$bill_id.'_'.$all_trlamt_id];

								$bill_against = $_POST['bill_against_'.$bill_id.'_'.$all_trlamt_id];



								if ( $prj_billprint_EI ) {

									if ($raised_qty_trl==0) {

										continue;

									}else{

										$all_check_trl = $_POST["check_".$bill_id.'_'.$all_trlamt_id];

										foreach ($all_check_trl as $key => $checked_item_trl) {

											// echo "<pre>"; print_r($checked_item_trl);exit;

											$trial_id = $_POST['trial_id_'.$bill_id.'_'.$all_trlamt_id];

                                            $trial_desc = $_POST['trial_desc_'.$bill_id.'_'.$all_trlamt_id];

											$raise_bill_unit = $_POST['bill_unit_'.$bill_id.'_'.$all_trlamt_id];

											$pending_unit_trial = $_POST['pending_unit_'.$bill_id.'_'.$all_trlamt_id];

											$rest_pending_trial_unit = $pending_unit_trial-$raise_bill_unit;

											$amt_trial_det_EI = mysqli_query($con,"INSERT INTO `prj_amt_trial_details_ei`(`ei_id`,`pi_amt_id`,`bill_id`, `trial_desc`, `unique_id`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`) VALUES('".$ei_id."','".$all_trlamt_id."','".$bill_id."', '".$trial_desc."', '".$unique_id."', '".$raise_bill_unit."', '".$rate_trl."', '".$Igst_trl."', '".$Cgst_trl."', '".$Sgst_trl."', '".$total_gst_trl."', '".$g_total_trl."', '".$basic_req_trl."') ");

											$updt_trial_dtl_per=mysqli_query($con,"UPDATE prj_amt_trial_details_per SET total_unit='$rest_pending_trial_unit' WHERE id='$trial_id'");

										}

									}

								}

							}

						}



					}// prj_amt_trial_details_ei 

					$sql_WSPI_amount = mysqli_query($con,"SELECT SUM(total_unit) AS WSPI_unit FROM `prj_amt_details_per` WHERE unique_id = '".$unique_id."' ");

					if($sql_WSPI_amount->num_rows){
						$res_WSPI_amount = mysqli_fetch_object($sql_WSPI_amount);
						$amt_rest_unit = $res_WSPI_amount->WSPI_unit;
					}

					$sql_trlPI_amount = mysqli_query($con,"SELECT SUM(total_unit) AS trailPI_unit FROM `prj_amt_trial_details_per` WHERE unique_id = '".$unique_id."' ");

					if($sql_trlPI_amount->num_rows){
						$res_WSPI_amount = mysqli_fetch_object($sql_WSPI_amount);
						$trial_rest_unit = $res_WSPI_amount->trailPI_unit;
					}

						if($rest_ttl_unit==0 && $rest_pending_trial_unit==0){
							$today_date=date("Y-m-d");
							$updt_follow_up=mysqli_query($con,"UPDATE `prj_billprint` SET followup_status='1',followup_comp_date='$today_date' WHERE `id`='".$bill_id."' ");
							$updt_follow_up=mysqli_query($con,"UPDATE `prj_billprint` SET coll_status='1' WHERE `id`='".$bill_id."' ");
						}

					} else{

						echo "<script>window.location.href = '../create_direct_ei.php?msg=2'</script>";die();

					}

				

			} //prj_billprint_ei_dtl





			$updt_tot_EI = mysqli_query($con, "UPDATE `prj_billprint_ei` SET tot_EI_amnt='".$tot_grandamnt_EI."'  WHERE `EI_inv_no`='".$EI_inv_no."' ");

			if ( $updt_tot_EI ) 

			{

				echo "<script>window.location.href = '../bill_list_approve_direct_ei.php?msg=1'</script>";

			}



		} //prj_billprint_ei



	}//exit;

}

/*****************************************/



/*******************UPDATE QUERY**********/

if( isset($_POST['EI_update']) ) // Update query

{

	// echo "<pre>"; print_r($_POST);
	


	$edit_id = $_POST['EI_edit_id'];

	$prv_EI_inv_no = $_POST['EI_inv_no'];



	if ($prv_EI_inv_no!='') 

	{

		$prj_bpr_dtl_ei =  mysqli_query($con,"SELECT id,unique_id FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$prv_EI_inv_no."' ");

		foreach ($prj_bpr_dtl_ei as $key => $value_dtl_EI) 

		{

			$EI_unique_id = $value_dtl_EI['unique_id'];

			$sql_trial_amt_dtl = mysqli_query($con,"SELECT id,pi_amt_id,total_unit FROM prj_amt_trial_details_ei WHERE unique_id='".$EI_unique_id."' ");
			foreach ($sql_trial_amt_dtl as $key => $value_trial_amt_EI) 
			{
				$pi_trial_amt_id=$value_trial_amt_EI['pi_amt_id'];
				$sql_trial_amt_per=mysqli_query($con,"SELECT id,total_unit FROM prj_amt_trial_details_per WHERE id='".$pi_trial_amt_id."' ");
				if($sql_trial_amt_per->num_rows>0){
					$fetch_trial_amt_per=mysqli_fetch_object($sql_trial_amt_per);
					$per_trial_total_unit=$fetch_trial_amt_per->total_unit;
				}else{
					$per_trial_total_unit=0;
				}
				$uptd_trial_total_unit = $per_trial_total_unit+$value_trial_amt_EI['total_unit'];
				$update_trial_pi_per=mysqli_query($con,"UPDATE `prj_amt_trial_details_per` SET  `total_unit`='".$uptd_trial_total_unit."' WHERE id='".$pi_trial_amt_id."'" );
			}
			if($update_trial_pi_per){
			$dlt_amtei_dtl = $con->prepare("DELETE FROM prj_amt_trial_details_ei WHERE unique_id='".$EI_unique_id."' ");

			$dlt_amtei_dtl->execute();
			}

			$sql_amt_dtl = mysqli_query($con,"SELECT id,pi_amt_id,total_unit FROM prj_amt_details_ei WHERE unique_id='".$EI_unique_id."' ");

			foreach ($sql_amt_dtl as $key => $value_amt_EI) 
			{
				$pi_amt_id=$value_amt_EI['pi_amt_id'];
				$sql_amt_per=mysqli_query($con,"SELECT id,total_unit FROM prj_amt_details_per WHERE id='".$pi_amt_id."' ");
				if($sql_amt_per->num_rows>0){
					$fetch_amt_per=mysqli_fetch_object($sql_amt_per);
					$per_total_unit=$fetch_amt_per->total_unit;
				}else{
					$per_total_unit=0;
				}
				$uptd_total_unit = $per_total_unit+$value_amt_EI['total_unit'];
				$update_pi_per=mysqli_query($con,"UPDATE `prj_amt_details_per` SET  `total_unit`='".$uptd_total_unit."' WHERE id='".$pi_amt_id."'" );
			}
			if($update_pi_per){
			$dlt_amtei_dtl = $con->prepare("DELETE FROM prj_amt_details_ei WHERE unique_id='".$EI_unique_id."' ");

			$dlt_amtei_dtl->execute();
			}



			if ($prv_EI_inv_no!='')

			{

				$dlt_bprei_dtl = $con->prepare("DELETE FROM prj_billprint_ei_dtl WHERE unique_id='".$EI_unique_id."' ");

				$dlt_bprei_dtl->execute();

			}

		}

	}

	$client_id = $_POST['client'];

	$project_id = $_POST['project'];

	$sp_id = $_POST['subproject'];

	$billing_from = $_POST['billing_from'];

	$org_id = $_POST['org_id'];

	$EI_inv_no = $_POST['EI_no'];

	$EI_inv_date = $_POST['EI_date'];

	$PI_selected = $_POST['PI_check'];
	//print_r($PI_selected);exit;


	$tot_grandamnt_EI = 0;
	//echo "UPDATE `prj_billprint_ei` SET  `EI_inv_no`='".$EI_inv_no."', `EI_invoice_date`='".$EI_inv_date."' WHERE id='".$edit_id."'" ;
	$update_ei=mysqli_query($con,"UPDATE `prj_billprint_ei` SET  `EI_inv_no`='".$EI_inv_no."', `EI_invoice_date`='".$EI_inv_date."' WHERE id='".$edit_id."'" );
	
	if ( $update_ei ) {



		foreach ($PI_selected as $key => $bill_id) {

			// echo "<pre>";print_r($bill_id); 



			$prj_blprnt=mysqli_query($con,"SELECT * FROM `prj_billprint` WHERE `id`='".$bill_id."' "); 

			$res_prj_blprnt = mysqli_fetch_object($prj_blprnt);



			$collection_exe = $res_prj_blprnt->collection_exe;

			$req_no = $res_prj_blprnt->req_no;

			$dated = $res_prj_blprnt->dated;

			$ins_date = $res_prj_blprnt->ins_date;

			$unique_id = $res_prj_blprnt->unique_id;

			$PI_inv_no = $res_prj_blprnt->inv_no;

			$PI_inv_dt = $res_prj_blprnt->invoice_date;

			$bill_type = $res_prj_blprnt->bill_type;

			$msg = $res_prj_blprnt->msg;	

			$EIreceived_amt = $_POST['rcvd_amt'][$bill_id];

			$EIdeduct_amt = $_POST['deduct_amt'][$bill_id];

			$tot_PI_amount = $_POST['PI_amt'][$bill_id];

			$trl_PIamnt = $_POST['trl_PIamnt'][$bill_id];

			$WS_PIamnt = $_POST['WS_PIamnt'][$bill_id];

			$grand_total_amnt = $_POST['grand_total_amnt'][$bill_id];



			$tot_grandamnt_EI += $_POST['grand_total_amnt'][$bill_id]; 



			$amt_id = 'res_amt_id_'.$bill_id;

			$trl_amt_id = 'amt_trl_id_'.$bill_id;

			if ( array_key_exists($amt_id,$_POST) ){

				

				$amtid = $_POST[$amt_id];

			}



			if ( array_key_exists($trl_amt_id,$_POST) ){

				$trl_amtid = $_POST[$trl_amt_id];

			}

			

			$prj_billprint_EI_dtl=mysqli_query($con , "INSERT INTO `prj_billprint_ei_dtl` (`bill_id`, `EI_inv_no`, `EI_rcvd_amt`, `EI_deduct_amt`, `collection_exe`, `req_no`, `dated`, `ins_date`, `unique_id`, `bill_type`, `PI_inv_no`, `PI_inv_dt`, `msg`) VALUES ('".$bill_id."', '".$EI_inv_no."', '".$EIreceived_amt."', '".$EIdeduct_amt."', '".$collection_exe."', '".$req_no."', '".$dated."', '".$ins_date."', '".$unique_id."', '".$bill_type."', '".$PI_inv_no."', '".$PI_inv_dt."', '".$msg."')" );

			

			

			if ( $prj_billprint_EI_dtl ) {

				$ei_dtl_sql=mysqli_query($con,"SELECT * FROM prj_billprint_ei_dtl ORDER BY id DESC LIMIT 0,1");
				if(mysqli_num_rows($ei_dtl_sql)>0){
					$ei_dtl_fetch=mysqli_fetch_object($ei_dtl_sql);
					$ei_dtl_id=$ei_dtl_fetch->id;
				}else{
					$ei_dtl_id="";
				}

				$all_rest_pending_trial_unit=1;
				$rest_bill_unit=1;

				if ( array_key_exists($amt_id,$_POST) ){

					

					foreach ($amtid as $key => $all_amt_id) {

						//echo "<pre>";print_r($all_amt_id);



						if ( in_array($bill_id,$PI_selected) ) {

							$amt_detl_sql=mysqli_query($con,"SELECT id,total_unit FROM prj_amt_details_per WHERE id='$all_amt_id'");
							$fetch_amt_dtl=mysqli_fetch_object($amt_detl_sql);
							
							$bms_desc = $_POST['bms_desc_'.$bill_id.'_'.$all_amt_id];

							$rate = $_POST['rate_'.$bill_id.'_'.$all_amt_id];

							$raised_qty = $_POST['raised_qty_'.$bill_id.'_'.$all_amt_id];
							
							$basic_per = $_POST['basic_req_'.$bill_id.'_'.$all_amt_id];

							$Igst = $_POST['Igst_'.$bill_id.'_'.$all_amt_id];

							$Cgst = $_POST['Cgst_'.$bill_id.'_'.$all_amt_id];

							$Sgst = $_POST['Sgst_'.$bill_id.'_'.$all_amt_id];

							$total_basic = $_POST['tot_basic_'.$bill_id.'_'.$all_amt_id];

							$total_gst = $_POST['tot_gst_'.$bill_id.'_'.$all_amt_id];

							$g_total = $_POST['g_total_'.$bill_id.'_'.$all_amt_id];

							$bill_against = $_POST['bill_against_'.$bill_id.'_'.$all_amt_id];
							$a_pending_unit_ = $_POST['a_pending_unit_'.$bill_id.'_'.$all_amt_id];
							
							$rest_ttl_unit=$a_pending_unit_-$raised_qty;

												 
							$updt_amt_per=mysqli_query($con,"UPDATE prj_amt_details_per SET total_unit='$rest_ttl_unit' WHERE id='$all_amt_id'");


							if ($raised_qty==0) {

								continue;

							}else{



								$all_bpr_check = $_POST['check_'.$bill_id.'_'.$all_amt_id];

								$amt_dtls_EI = mysqli_query($con,"INSERT INTO `prj_amt_details_ei`(`pi_amt_id`,`bill_id`, `unique_id`, `bms_desc`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_percent`, `bill_against`) VALUES('".$all_amt_id."','".$bill_id."', '".$unique_id."', '".$bms_desc."', '".$raised_qty."', '".$rate."', '".$Igst."', '".$Cgst."','".$Sgst."', '".$total_gst."', '".$g_total."', '".$basic_per."', '".$bill_against."') ");

							}                                                            

						}							

					}  



				}// prj_amt_details_ei

				if ( array_key_exists($trl_amt_id,$_POST) ){

					foreach ($trl_amtid as $key => $all_trlamt_id) {


						if ( in_array($bill_id,$PI_selected) ) {

							$rate_trl = $_POST['rate_'.$bill_id.'_'.$all_trlamt_id];

							$raised_qty_trl = $_POST['raised_qty_'.$bill_id.'_'.$all_trlamt_id];

							$basic_req_trl = $_POST['basic_req_'.$bill_id.'_'.$all_trlamt_id];

							$Igst_trl = $_POST['Igst_'.$bill_id.'_'.$all_trlamt_id];

							$Cgst_trl = $_POST['Cgst_'.$bill_id.'_'.$all_trlamt_id];

							$Sgst_trl = $_POST['Sgst_'.$bill_id.'_'.$all_trlamt_id];

							$total_basic_trl = $_POST['tot_basic_'.$bill_id.'_'.$all_trlamt_id];

							$total_gst_trl = $_POST['tot_gst_'.$bill_id.'_'.$all_trlamt_id];

							$g_total_trl = $_POST['g_total_'.$bill_id.'_'.$all_trlamt_id];

							$bill_against = $_POST['bill_against_'.$bill_id.'_'.$all_trlamt_id];

							
							if ( $update_ei ) {

								if ($raised_qty_trl==0) {

									continue;

								}else{

									$all_check_trl = $_POST["check_".$bill_id.'_'.$all_trlamt_id];

									foreach ($all_check_trl as $key => $checked_item_trl) {

										// echo "<pre>"; print_r($checked_item_trl);exit;

										$trial_id = $_POST['trial_id_'.$bill_id.'_'.$all_trlamt_id];

										$trial_desc = $_POST['trial_desc_'.$bill_id.'_'.$all_trlamt_id];

										$raise_bill_unit = $_POST['bill_unit_'.$bill_id.'_'.$all_trlamt_id];

										$t_pending_unit_trial = $_POST['t_pending_unit_'.$bill_id.'_'.$all_trlamt_id];

										$rest_pending_trial_unit = $t_pending_unit_trial-$raise_bill_unit;

										$amt_trial_det_EI = mysqli_query($con,"INSERT INTO `prj_amt_trial_details_ei`(`pi_amt_id`,`bill_id`, `trial_desc`, `unique_id`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`) VALUES('".$all_trlamt_id."','".$bill_id."', '".$trial_desc."', '".$unique_id."', '".$raise_bill_unit."', '".$rate_trl."', '".$Igst_trl."', '".$Cgst_trl."', '".$Sgst_trl."', '".$total_gst_trl."', '".$g_total_trl."', '".$basic_req_trl."') ");

										$updt_trial_dtl_per=mysqli_query($con,"UPDATE prj_amt_trial_details_per SET total_unit='$rest_pending_trial_unit' WHERE id='$trial_id'");

									}

								}

							}

						}

					}



				}// prj_amt_trial_details_ei 

				$sql_WSPI_amount = mysqli_query($con,"SELECT SUM(total_unit) AS WSPI_unit FROM `prj_amt_details_per` WHERE unique_id = '".$unique_id."' ");

				if($sql_WSPI_amount->num_rows){
					$res_WSPI_amount = mysqli_fetch_object($sql_WSPI_amount);
					$amt_rest_unit = $res_WSPI_amount->WSPI_unit;
				}

				$sql_trlPI_amount = mysqli_query($con,"SELECT SUM(total_unit) AS trailPI_unit FROM `prj_amt_trial_details_per` WHERE unique_id = '".$unique_id."' ");

				if($sql_trlPI_amount->num_rows){
					$res_WSPI_amount = mysqli_fetch_object($sql_WSPI_amount);
					$trial_rest_unit = $res_WSPI_amount->trailPI_unit;
				}

				

				if($amt_rest_unit==0 && $trial_rest_unit==0){
					$today_date=date("Y-m-d");
					$updt_follow_up=mysqli_query($con,"UPDATE `prj_billprint` SET followup_status='1',followup_comp_date='$today_date' WHERE `id`='".$bill_id."' ");
					$updt_follow_up=mysqli_query($con,"UPDATE `prj_billprint` SET coll_status='1' WHERE `id`='".$bill_id."' ");
				}

			} else{

				echo "<script>window.location.href = '../create_direct_ei.php?msg=2'</script>";die();

			}

			

		} //prj_billprint_ei_dtl





		$updt_tot_EI = mysqli_query($con, "UPDATE `prj_billprint_ei` SET tot_EI_amnt='".$tot_grandamnt_EI."'  WHERE `EI_inv_no`='".$EI_inv_no."' ");

		if ( $updt_tot_EI ) 

		{

			echo "<script>window.location.href = '../bill_list_approve_direct_ei.php?msg=1'</script>";

		}



	} //prj_billprint_ei



}

?>
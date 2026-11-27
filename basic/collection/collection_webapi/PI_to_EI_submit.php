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



	$tot_grandamnt_EI = 0;



	$check_EI_dup=mysqli_query($con,"SELECT COUNT(EI_inv_no) AS cnt_Einv_no FROM prj_billprint_ei WHERE EI_inv_no ='".trim($EI_inv_no)."' ");

	$res_check_EI_dup = mysqli_fetch_object($check_EI_dup);



	if ( $res_check_EI_dup->cnt_Einv_no>0 ) {

		echo "<script>window.location.href = '../create_EI.php?msg=3'</script>";

	}else{

		$prj_billprint_EI=mysqli_query($con , "INSERT INTO `prj_billprint_ei` (`project_id`, `sp_id`, `client_id`, `org_id`, `billing_from`, `approve_status`, `EI_inv_no`, `EI_invoice_date`, `prprd_by_id`, `followup_status`) VALUES ('".$project_id."', '".$sp_id."', '".$client_id."', '".$org_id."', '".$billing_from."', '0', '".$EI_inv_no."', '".$EI_inv_date."', '".$prprd_by."', '1')" );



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

					$rest_pending_trial_unit=0;
					$rest_bill_unit=0;

					if ( array_key_exists($amt_id,$_POST) ){

						

						foreach ($amtid as $key => $all_amt_id) {

							//echo "<pre>";print_r($all_amt_id);



							if ( in_array($bill_id,$PI_selected) ) {

								$bms_id = $_POST['bms_id_'.$bill_id.'_'.$all_amt_id];

								$bms_desc = $_POST['bms_desc_'.$bill_id.'_'.$all_amt_id];

								$rate = $_POST['rate_'.$bill_id.'_'.$all_amt_id];

								$raised_qty = $_POST['raised_qty_'.$bill_id.'_'.$all_amt_id];

								$basic_req_prcnt = $_POST['basic_req_'.$bill_id.'_'.$all_amt_id];

								$Igst = $_POST['Igst_'.$bill_id.'_'.$all_amt_id];

								$Cgst = $_POST['Cgst_'.$bill_id.'_'.$all_amt_id];

								$Sgst = $_POST['Sgst_'.$bill_id.'_'.$all_amt_id];

								$total_basic = $_POST['tot_basic_'.$bill_id.'_'.$all_amt_id];

								$total_gst = $_POST['tot_gst_'.$bill_id.'_'.$all_amt_id];

								$g_total = $_POST['g_total_'.$bill_id.'_'.$all_amt_id];

								$bill_against = $_POST['bill_against_'.$bill_id.'_'.$all_amt_id];



								$prj_bms_billing = mysqli_query($con,"SELECT billing_per FROM  prj_bms_billing WHERE id='".$basic_req_prcnt."' AND type='".$bill_against."' ");

                                $res_bms_billing = mysqli_fetch_object($prj_bms_billing);

                                            

                                $basic_per = $res_bms_billing->billing_per;

                                $udt_amt=$WS_PIamnt-$g_total;  

                                           
                                $updt_amt_per=mysqli_query($con,"UPDATE prj_amt_details_per SET amount='$udt_amt' WHERE id='$all_amt_id'");


                                if ($raised_qty==0) {

                                	continue;

                                }else{



                                	$all_bpr_check = $_POST['check_'.$bill_id.'_'.$all_amt_id];

                               		// echo "<pre>";print_r($all_bpr_check);

                                	

                                	$amt_dtls_EI = mysqli_query($con,"INSERT INTO `prj_amt_details_ei`(`bill_id`, `ei_dtl_id`, `unique_id`, `bms_id`, `bms_desc`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`, `basic_percent`, `bill_against`) VALUES('".$bill_id."', '$ei_dtl_id', '".$unique_id."', '".$bms_id."', '".$bms_desc."', '".$raised_qty."', '".$rate."', '".$Igst."', '".$Cgst."','".$Sgst."', '".$total_gst."', '".$g_total."', '".$basic_req_prcnt."', '".$basic_per."', '".$bill_against."') ");



                                	if ( $amt_dtls_EI ) {
                                		//$a=0;
	                                	foreach ($all_bpr_check as $key => $bpr_id) {

	                                		// echo "<pre>";print_r($bpr_id);
	                                		$bpr_check = $bpr_id;

	                                		$distid = $_POST['distid_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

											$blockid = $_POST['blockid_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

											$gpid = $_POST['gpid_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

											$vllgid = $_POST['vllgid_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

											$habitname = $_POST['habitname_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

											$total_site = $_POST['total_site_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

											$raise_bill_unit = $_POST['bill_unit_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

											$pending_unit = $_POST['pending_unit_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

											$rest_bill_unit = $pending_unit-$raise_bill_unit;
											
											
											$updt_req_PI=mysqli_query($con,"UPDATE prj_billprint_request_per SET bill_unit='$rest_bill_unit' WHERE id='$bpr_check'");

											$updt_amt_per=mysqli_query($con,"UPDATE prj_amt_details_per SET total_unit='$rest_bill_unit' WHERE id='$all_amt_id'");

											if ($raise_bill_unit==0) {

												continue;

											}else{

												$bp_req_EI = mysqli_query($con,"INSERT INTO `prj_billprint_request_ei`(`bill_id`, `bms_id`, `dist`, `block`, `gp`, `village`, `habitate`, `total_site`, `bill_unit`, `unique_id`, `bill_against`, `basic_raise_id`, `basic_percent`)VALUES('".$bill_id."', '".$bms_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$total_site."', '".$raise_bill_unit."', '".$unique_id."', '".$bill_against."', '".$basic_req_prcnt."', '".$basic_per."') ");

												
											//$a++;
											}

	                                	} //prj_billprint_request_ei

	                                }

                                }                                                            

							}							

						}  



					}// prj_amt_details_ei



					if ( array_key_exists($trl_amtid,$_POST) ){



						foreach ($trl_amtid as $key => $all_trlamt_id) {

							// echo "<pre>";print_r($all_trlamt_id);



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

											$trial_id = $_POST['trial_id_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											$distid = $_POST['distid_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											$blockid = $_POST['blockid_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											$gpid = $_POST['gpid_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											$vllgid = $_POST['vllgid_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											$habitname = $_POST['habitname_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											//$total_site = $_POST['total_site_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											$raise_bill_unit = $_POST['bill_unit_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											$pending_unit_trial = $_POST['pending_unit_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

											$rest_pending_trial_unit = $pending_unit_trial-$pending_unit_trial;

											$udt_amt_trial=$trl_PIamnt-$g_total_trl;

											$amt_trial_det_EI = mysqli_query($con,"INSERT INTO `prj_amt_trial_details_ei`(`bill_id`, `unique_id`, `dist`, `block`, `gp`, `village`, `habitate`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`) VALUES('".$bill_id."', '".$unique_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$raise_bill_unit."', '".$rate_trl."', '".$Igst_trl."', '".$Cgst_trl."', '".$Sgst_trl."', '".$total_gst_trl."', '".$g_total_trl."', '".$basic_req_trl."') ");

											$updt_trial_dtl_per=mysqli_query($con,"UPDATE prj_amt_trial_details_per SET total_unit='$rest_pending_trial_unit',amount='$udt_amt_trial' WHERE id='$trial_id'");

										}

									}

								}

							}

						}



					}// prj_amt_trial_details_ei 

					if($rest_bill_unit==0 && $rest_pending_trial_unit==0){
						$updt_follow_up=mysqli_query($con,"UPDATE `prj_billprint` SET followup_status='1' WHERE `id`='".$bill_id."' ");
						$updt_follow_up=mysqli_query($con,"UPDATE `prj_billprint` SET coll_status='1' WHERE `id`='".$bill_id."' ");
					}

				} else{

					echo "<script>window.location.href = '../create_EI.php?msg=2'</script>";die();

				}

				

			} //prj_billprint_ei_dtl





			$updt_tot_EI = mysqli_query($con, "UPDATE `prj_billprint_ei` SET tot_EI_amnt='".$tot_grandamnt_EI."'  WHERE `EI_inv_no`='".$EI_inv_no."' ");

			if ( $updt_tot_EI ) 

			{

				echo "<script>window.location.href = '../EI_list.php?msg=1'</script>";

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

	$EI_inv_no = $_POST['EI_inv_no'];

	$bill_frm = $_POST['bill_frm'];

	$EI_selected = $_POST['EI_check'];



	if ($EI_inv_no!='') 

	{

		$prj_bpr_dtl_ei =  mysqli_query($con,"SELECT * FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$EI_inv_no."' ");

	}

	else

	{

		$prj_bpr_dtl_ei =  mysqli_query($con,"SELECT * FROM prj_billprint_ei_dtl WHERE bill_id='".$edit_id."' ");

	}

	

	foreach ($prj_bpr_dtl_ei as $key => $value_dtl_EI) 

	{

		$EI_unique_id = $value_dtl_EI['unique_id'];



		$dlt_amtei_dtl = $con->prepare("DELETE FROM prj_amt_trial_details_ei WHERE unique_id='".$EI_unique_id."' ");

		$dlt_amtei_dtl->execute();



		$dlt_amtei_dtl = $con->prepare("DELETE FROM prj_amt_details_ei WHERE unique_id='".$EI_unique_id."' ");

		$dlt_amtei_dtl->execute();



		$dlt_ei_dtl = $con->prepare("DELETE FROM prj_billprint_request_ei WHERE unique_id='".$EI_unique_id."' ");

		$dlt_ei_dtl->execute();



		if ($EI_inv_no!='')

		{

		    $dlt_bprei_dtl = $con->prepare("DELETE FROM prj_billprint_ei_dtl WHERE unique_id='".$EI_unique_id."' ");

	      	$dlt_bprei_dtl->execute();

      	}

	}





	foreach ($EI_selected as $key => $bill_id) 

	{

		// echo "<pre>";

		// print_r($bill_id);



		$grand_total_amnt = $_POST['grand_total_amnt'][$bill_id];

		$tot_grandamnt_EI += $_POST['grand_total_amnt'][$bill_id]; 

		$tot_EI_amt = $_POST['tot_EI_amt'][$bill_id];

		$WS_EIamnt = $_POST['WS_EIamnt'][$bill_id];
		$trl_EIamnt = $_POST['trl_EIamnt'][$bill_id];

		$total_PIamont = $_POST['total_PIamont'][$bill_id];

		$WS_PIamnt = $_POST['WS_PIamnt'][$bill_id];
		$trl_PIamnt = $_POST['trl_PIamnt'][$bill_id];


		if ($EI_inv_no!='')

		{

			$EIreceived_amt = $_POST['rcvd_amt'][$bill_id];

			$EIdeduct_amt = $_POST['deduct_amt'][$bill_id];



			$updt_totamnt_ei =  mysqli_query($con,"UPDATE `prj_billprint_ei` SET tot_EI_amnt='".$tot_grandamnt_EI."', approve_status='0' WHERE EI_inv_no='".$EI_inv_no."' "); 

		}

		else

		{

			$updt_totamnt_ei =  mysqli_query($con,"UPDATE `prj_billprint_ei` SET tot_EI_amnt='".$tot_grandamnt_EI."', approve_status='0' WHERE id='".$edit_id."' "); 

		}

		

		if ( $updt_totamnt_ei ) 

		{	

			if ($EI_inv_no!='')

			{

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



				$prj_billprint_EI_dtl=mysqli_query($con , "INSERT INTO `prj_billprint_ei_dtl` (`bill_id`, `EI_inv_no`, `EI_rcvd_amt`, `EI_deduct_amt`, `collection_exe`, `req_no`, `dated`, `ins_date`, `unique_id`, `PI_inv_no`, `PI_inv_dt`, `msg`) VALUES ('".$bill_id."', '".$EI_inv_no."', '".$EIreceived_amt."', '".$EIdeduct_amt."', '".$collection_exe."', '".$req_no."', '".$dated."', '".$ins_date."', '".$unique_id."', '".$PI_inv_no."', '".$PI_inv_dt."', '".$msg."')" );

			}

			else

			{

				$prj_unique_id =  mysqli_query($con,"SELECT unique_id FROM prj_billprint_ei_dtl WHERE bill_id='".$edit_id."' ");

				$res_unique_id =mysqli_fetch_object($prj_unique_id);

				$unique_id = $res_unique_id->unique_id;

			}

			

			$amt_id = 'res_amt_id_'.$bill_id;

			$trl_amt_id = 'amt_trl_id_'.$bill_id;

			if ( array_key_exists($amt_id,$_POST) ){

					

				$amtid = $_POST[$amt_id];

			}



			if ( array_key_exists($trl_amt_id,$_POST) ){

				$trl_amtid = $_POST[$trl_amt_id];

			}



			if ( array_key_exists($amt_id,$_POST) )

			{

				foreach ($amtid as $key => $all_amt_id) 

				{

					// echo "<pre>";print_r($all_amt_id);exit;

					

					if ( in_array($bill_id,$EI_selected) ) 

					{

						$bms_id = $_POST['bms_id_'.$bill_id.'_'.$all_amt_id];

						$bms_desc = $_POST['bms_desc_'.$bill_id.'_'.$all_amt_id];

						$rate = $_POST['rate_'.$bill_id.'_'.$all_amt_id];

						$raised_qty = $_POST['raised_qty_'.$bill_id.'_'.$all_amt_id];

						$basic_req_prcnt = $_POST['basic_req_'.$bill_id.'_'.$all_amt_id];

						$Igst = $_POST['Igst_'.$bill_id.'_'.$all_amt_id];

						$Cgst = $_POST['Cgst_'.$bill_id.'_'.$all_amt_id];

						$Sgst = $_POST['Sgst_'.$bill_id.'_'.$all_amt_id];

						$total_basic = $_POST['tot_basic_'.$bill_id.'_'.$all_amt_id];

						$total_gst = $_POST['tot_gst_'.$bill_id.'_'.$all_amt_id];

						$g_total = $_POST['g_total_'.$bill_id.'_'.$all_amt_id];

						$bill_against = $_POST['bill_against_'.$bill_id.'_'.$all_amt_id];



						$prj_bms_billing = mysqli_query($con,"SELECT billing_per FROM  prj_bms_billing WHERE id='".$basic_req_prcnt."' AND type='".$bill_against."' ");

                        $res_bms_billing = mysqli_fetch_object($prj_bms_billing);

                                    

                        $basic_per = $res_bms_billing->billing_per;

                        $rest_amt=$WS_EIamnt-$g_total;  

                        $udt_amt=$rest_amt+$WS_PIamnt;

                                     
                        $updt_amt_per=mysqli_query($con,"UPDATE prj_amt_details_per SET amount='$udt_amt' WHERE id='$all_amt_id'");

						

                        if ($raised_qty==0) {

                        	continue;

                        }else{



                        	$all_bpr_check = $_POST['check_'.$bill_id.'_'.$all_amt_id];

                       		// echo "<pre>";print_r($all_bpr_check);
                        	$ei_dtl_sql=mysqli_query($con,"SELECT * FROM prj_billprint_ei_dtl ORDER BY id DESC LIMIT 0,1");
							if(mysqli_num_rows($ei_dtl_sql)>0){
								$ei_dtl_fetch=mysqli_fetch_object($ei_dtl_sql);
								$ei_dtl_id=$ei_dtl_fetch->id;
							}else{
								$ei_dtl_id="";
							}
                        	

                        	$amt_dtls_EI = mysqli_query($con,"INSERT INTO `prj_amt_details_ei`(`bill_id`, `ei_dtl_id`, `unique_id`, `bms_id`, `bms_desc`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`, `basic_percent`, `bill_against`) VALUES('".$bill_id."', '$ei_dtl_id', '".$unique_id."', '".$bms_id."', '".$bms_desc."', '".$raised_qty."', '".$rate."', '".$Igst."', '".$Cgst."','".$Sgst."', '".$total_gst."', '".$g_total."', '".$basic_req_prcnt."', '".$basic_per."', '".$bill_against."') ");



                        	if ( $amt_dtls_EI ) {

                            	foreach ($all_bpr_check as $key => $bpr_id) {

                            		// echo "<pre>";print_r($bpr_id);


                            		$bpr_check = $bpr_id;

                            		$distid = $_POST['distid_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$blockid = $_POST['blockid_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$gpid = $_POST['gpid_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$vllgid = $_POST['vllgid_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$habitname = $_POST['habitname_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$total_site = $_POST['total_site_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$raise_bill_unit = $_POST['bill_unit_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$pending_unit = $_POST['pending_unit_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$rest_pi_unit = $_POST['rest_pi_unit_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									$rest_bill_unit = $pending_unit-$raise_bill_unit;

									$updt_bill_unit = $rest_bill_unit+$rest_pi_unit;

									$req_per_id = $_POST['req_per_id_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];
									$amt_per_id = $_POST['amt_per_id_'.$bill_id.'_'.$all_amt_id.'_'.$bpr_id];

									
									
									$updt_req_PI=mysqli_query($con,"UPDATE prj_billprint_request_per SET bill_unit='$updt_bill_unit' WHERE id='$req_per_id'");

									$updt_amt_per=mysqli_query($con,"UPDATE prj_amt_details_per SET total_unit='$updt_bill_unit' WHERE id='$amt_per_id'");

									$updt_amt_per=mysqli_query($con,"UPDATE prj_amt_details_per SET amount='$udt_amt' WHERE id='$amt_per_id'");



									if ($raise_bill_unit==0) {

										continue;

									}else{

										$bp_req_EI = mysqli_query($con,"INSERT INTO `prj_billprint_request_ei`(`bill_id`, `bms_id`, `dist`, `block`, `gp`, `village`, `habitate`, `total_site`, `bill_unit`, `unique_id`, `bill_against`, `basic_raise_id`, `basic_percent`)VALUES('".$bill_id."', '".$bms_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$total_site."', '".$raise_bill_unit."', '".$unique_id."', '".$bill_against."', '".$basic_req_prcnt."', '".$basic_per."') ");

									}

                            	} //prj_billprint_request_ei

                            }

                        } 



					}



				}

			} // prj_amt_details_ei



			if ( array_key_exists($trl_amtid,$_POST) )

			{

				foreach ($trl_amtid as $key => $all_trlamt_id) 

				{

					// echo "<pre>";print_r($all_trlamt_id);

					if ( in_array($bill_id,$EI_selected) ) {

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



						if ($raised_qty_trl==0) {

							continue;

						}else{

							$all_check_trl = $_POST["check_".$bill_id.'_'.$all_trlamt_id];



							foreach ($all_check_trl as $key => $checked_item_trl) {

								// echo "<pre>"; print_r($checked_item_trl);exit;
								$trial_id = $_POST['trial_id_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								$distid = $_POST['distid_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								$blockid = $_POST['blockid_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								$gpid = $_POST['gpid_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								$vllgid = $_POST['vllgid_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								$habitname = $_POST['habitname_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								//$total_site = $_POST['total_site_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								$raise_bill_unit = $_POST['bill_unit_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								$pending_unit_trial = $_POST['pending_unit_'.$bill_id.'_'.$all_trlamt_id.'_'.$checked_item_trl];

								$rest_pending_trial_unit = $pending_unit_trial-$pending_unit_trial;

								$udt_amt_trial=$trl_PIamnt-$g_total_trl;

								if ($raise_bill_unit==0) {

										continue;

								}else{

								$amt_trial_det_EI = mysqli_query($con,"INSERT INTO `prj_amt_trial_details_ei`(`bill_id`, `unique_id`, `dist`, `block`, `gp`, `village`, `habitate`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`) VALUES('".$bill_id."', '".$unique_id."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$raise_bill_unit."', '".$rate_trl."', '".$Igst_trl."', '".$Cgst_trl."', '".$Sgst_trl."', '".$total_gst_trl."', '".$g_total_trl."', '".$basic_req_trl."') ");

								$updt_trial_dtl_per=mysqli_query($con,"UPDATE prj_amt_trial_details_per SET total_unit='$rest_pending_trial_unit',amount='$udt_amt_trial' WHERE id='$trial_id'");
								}

								

							}

						}

					}

				} 

			} 
						

			echo "<script>window.location.href = '../EI_list.php?msg=1'</script>";

		}

		else

		{

			echo "<script>window.location.href = '../EI_edit.php?edit_id=".$edit_id."&EI_inv=".$EI_inv_no."&msg=2'</script>";

		}



	} exit;

	



}

?>
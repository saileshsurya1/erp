<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>EI Edit : Suryam Group</title>
	<!-- Bootstrap Core CSS -->
	<link href="../css/bootstrap.min.css" rel="stylesheet">

	<!-- MetisMenu CSS -->
	<link href="../css/metisMenu.min.css" rel="stylesheet">

	<!-- Timeline CSS -->
	<link href="../css/timeline.css" rel="stylesheet">

	<!-- Custom CSS -->
	<link href="../css/startmin.css" rel="stylesheet">

	<!-- Morris Charts CSS -->
	<link href="../css/morris.css" rel="stylesheet">

	<!-- Custom Fonts -->
	<link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<!-- jQuery -->
	<script src="../js/jquery.min.js"></script>
	<!-- Bootstrap Core JavaScript -->
	<script src="../js/bootstrap.min.js"></script>
	
	<link rel="shortcut icon" href="../images/favicon.png" />
	
	<!-- Calendar Date Picker-->
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
	<!-- Used For Auto Typing Search -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />	
  	<!--Clock-->
  	<script src="../js/clock.js" type="text/javascript"></script>
  	<!--//Clock-->
  	<script>
     	$(document).ready(function() { 
       		startclock ();
     	})
  	</script>
</head>
<body>

	<?php
	if(isset($_GET['edit_id']))
	{
		$edt = $_GET['edit_id'];

		$sql_EI = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE id='".$edt."' ");
		$fetch_EI = mysqli_fetch_object($sql_EI);
		// echo "<pre>";print_r($fetch_up);

		$ei_invno = $fetch_EI->EI_inv_no;
		$client_id = $fetch_EI->client_id;
		$prj_id = $fetch_EI->project_id;
		$sbproj_id = $fetch_EI->sp_id;

		$proj_name = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='".$prj_id."' ");
		$fetch_proj_name = mysqli_fetch_object($proj_name);

		$subproj_name = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='".$sbproj_id."' ");
		$fetch_subproj_name = mysqli_fetch_object($subproj_name);

		$client_det = mysqli_query($con,"SELECT z.*, x.orgn_name, x.client_name 
				FROM prj_order AS x
				LEFT JOIN `prj_order_details` AS y ON x.`unique_id` = y.`unique_id`
				LEFT JOIN fin_customers AS z ON (z.id = x.client_name OR  z.companynm = x.client_name)
				WHERE x.project_name = '".$prj_id."' AND y.`sp_name` = '".$sbproj_id."' ");
		$fetch_client_det = mysqli_fetch_object($client_det);

		$organisation = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE id='".$fetch_client_det->orgn_name."' ");
	 	$result_organ = mysqli_fetch_object($organisation);

	 	$billing_from = mysqli_query($con, "SELECT id,sname FROM `prj_state` WHERE id='".$fetch_EI->billing_from."' ");
	 	$res_billfrm = mysqli_fetch_object($billing_from);

		$billing_from = $res_billfrm->id;

	 	$sql_gstn = mysqli_query($con,"SELECT gst_no FROM pur_address WHERE org_id='".$result_organ->id."' AND sid='".$billing_from."' ");
	 	$res_gstn = mysqli_fetch_object($sql_gstn);

	 	$total_grand_PI = 0;
	 	$total_grand_EI = $fetch_EI->tot_EI_amnt;
	}
	?>

	<div id="wrapper">

		<!-- Navigation -->
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
			<?php require_once('../header.php'); // include Header Portion ?>
			
			<?php require_once('../menu.php'); // include Menu Portion ?>
		</nav>

		<div id="page-wrapper">
			
			<div class="row">
				<div class="col-lg-12">
					<h4 class="page-header">EI EDIT REQUEST</h4>
					<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>
				</div>
			</div>

			<div class="row">
				<button onClick="window.location.href='EI_list.php'" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;">Back To List</button>

				<?php 
					if( isset($_GET['msg']) ) 
					{ 
						if ( $_GET['msg'] == '1' ) 
						{
							$msg = "<strong>Success! </strong>EI Updated.";
							$class = "alert-success";
						}

						if ( $_GET['msg'] == '2' ) 
						{
							$msg = "<strong>Please Try Again! </strong> Unable to Update EI .";
							$class = "alert-danger";
						}
						echo '<div class="alert alert-dismissible '.$class.'">
								<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
  								'.$msg.'
							</div>'; 
					} 

				?>
				<form name="form" method="post" action="collection_webapi/PI_to_EI_submit.php" class="forms-sample">

					<legend><h5><b>EI Edit:</b></h5></legend>	

					<input type="hidden" class="form-control" name="proj" id="proj" value="<?= $prj_id ?>">
					<input type="hidden" class="form-control" name="spid" id="spid" value="<?= $sbproj_id ?>">
					<input type="hidden" name="client_id" class="form-control" id="client_id" value="<?= $client_id ?>">
					<input type="hidden" name="client_state" class="form-control" id="client_state" value="<?= $fetch_client_det->shpstate ?>">
					<input type="hidden" name="org_id" id="org_id" value="<?= $result_organ->id ?>">
					<input type="hidden" name="bill_frm" id="bill_frm" value="<?= $fetch_EI->billing_from ?>">
					<input type="hidden" name="EI_edit_id" id="EI_edit_id" value="<?= $edt ?>">

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Project</label>
								<input type="text" class="form-control"  value="<?= $fetch_proj_name->pname ?>" readonly>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Subproject</label>
								<input type="text" class="form-control"  value="<?= $fetch_subproj_name->spname ?>" readonly>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Client Name</label>
								<input type="text" name="client_name" class="form-control" value="<?= $fetch_client_det->companynm ?>" id="client_name" readonly >
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Address</label>
								<textarea class="form-control" id="address" name="address" readonly >
									<?= $fetch_client_det->biladd ?>
								</textarea>
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Email</label>
								<input type="text" name="email" class="form-control" id="email" value="<?= $fetch_client_det->cusmail ?>" readonly>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">CELL</label>
								<input type="text" name="cell" class="form-control" id="cell" readonly value="<?= $fetch_client_det->mobileno ?>">
							</div>
						</div>
					  <div class="col-lg-3">
					  	<div class="form-group"> 	
					  		<label for="taskto">Client GST.No</label>
					  		<input type="text" name="client_gst_no" class="form-control" id="client_gst_no" readonly value="<?= $fetch_client_det->gstin ?>">
					  	</div>
				  	</div>
				  	<div class="col-lg-3">
					  	<div class="form-group"> 	
					  		<label for="taskto">PAN.No</label>
					  		<input type="text" name="pan_no" class="form-control" id="pan_no" readonly value="<?= $fetch_client_det->pan ?>">
					  	</div>
				  	</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Organisation</label>
								<input type="text" name="org_name" class="form-control" id="org_name" readonly="" value="<?= $result_organ->organisation ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Billing From</label>
								<input type="text" name="bill_frm_name" class="form-control" id="bill_frm_name" readonly="" value="<?= $res_billfrm->sname ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">GSTNO</label>
								<input type="text" name="gstn_no" id="gstn_no" class="form-control" value="<?= $res_gstn->gst_no ?>" readonly>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">EI Invoice No.</label>
								<input type="text" name="EI_inv_no" class="form-control" id="EI_inv_no" value="<?= $ei_invno ?>" readonly>
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">EI Invoice Date</label>
								<input type="date" class="form-control" name="ei_inv_dt" id="ei_inv_dt" value="<?= $fetch_EI->EI_invoice_date ?>" readonly>
							</div>
						</div>
<!-- 						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Collection Exe</label>
								<input type="text" name="collection_exe" id="collection_exe" class="form-control" value="<?= $res_collec_exe->fullname ?>" readonly>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 	
								<label for="taskto">Bill Type</label>
								<input type="text" name="bill_type" id="bill_type" class="form-control" value="<?= $fetch_EI->bill_type ?>" readonly>
							</div>
						</div> -->
					</div>
<!-- 
					<div class="col-lg-6">
						<div class="form-group"> 	
							<label for="taskto">Note</label>
							<textarea name="msg" id='msg' class="form-control" rows="4" cols="50"><?= $fetch_EI->msg ?> </textarea>
						</div>
					</div> -->


					<div class="col-lg-12" id="Detail_Record" style="margin-top: 20px;">
						<?php 
						if( isset($_GET['edit_id']) )
						{
							if ( $ei_invno!='') //for converted EI
							{
								$billprint_ei_dtl = mysqli_query($con,"SELECT * FROM  prj_billprint_ei_dtl WHERE EI_inv_no='".$ei_invno."' ");
							}
							else //for direct EI
							{
								$billprint_ei_dtl = mysqli_query($con,"SELECT * FROM  prj_billprint_ei_dtl WHERE bill_id='".$edt."' ");
								$res_bl_ei_dtl = mysqli_fetch_object($billprint_ei_dtl);
							}

							echo "<h4>EI Record</h4>";
							?>
							<div class="table-responsive">
								<?php 
								if ( $ei_invno!='') 
								{
								?>
									<table class="table table-bordered ">
										<thead>
											<th>SL NO.</th>										
											<th>PI NO</th>
											<th>PI DATE</th>
											<th>PI AMOUNT</th>
											<th>RECEIVED</th>
											<th>DEDUCTION</th>
											<th>REVERSED</th>
											<th>DETAILS</th>
										</thead>
										<tbody>
										<?php 
										$amtei = 0;
										foreach ($billprint_ei_dtl as $key => $value_eidtl) 
										{
											//echo "<pre>";print_r($value_eidtl);
											$amtei++;

											$bill_id = $value_eidtl['bill_id'];
											$PI_inv_no = $value_eidtl['PI_inv_no'];
											$PI_inv_dt = $value_eidtl['PI_inv_dt'];
											$unique_id = $value_eidtl['unique_id'];
											$rcvd_amnt = (float)$value_eidtl['EI_rcvd_amt'];
											$deduct_amnt = (float)$value_eidtl['EI_deduct_amt'];										

											$sql_WSPI_amount = mysqli_query($con,"SELECT SUM( amount ) AS WSPI_amount FROM `prj_amt_details` WHERE unique_id = '".$unique_id."' ");
											$res_WSPI_amount = mysqli_fetch_object($sql_WSPI_amount);
											$WS_PIamnt = ($res_WSPI_amount->WSPI_amount !='') ? $res_WSPI_amount->WSPI_amount : 0;

											$sql_trlPI_amount = mysqli_query($con,"SELECT SUM( amount ) AS trailPI_amount FROM `prj_amt_trial_details` WHERE unique_id = '".$unique_id."' ");
											$res_trlPI_amount = mysqli_fetch_object($sql_trlPI_amount);	
											$trl_PIamnt = ($res_trlPI_amount->trailPI_amount !='') ? $res_trlPI_amount->trailPI_amount : 0;

											$total_PIamont = $WS_PIamnt + $trl_PIamnt;
											$reversed_amnt = (float)$total_PIamont - ( $rcvd_amnt + $deduct_amnt );

											$readonly_rcvd_amnt = ($ei_invno == '') ? "readonly" : '' ;
											$readonly_dedct_amnt = ($ei_invno == '') ? "readonly" : '' ;
											?>

										  	<tr id="client_det_<?=$bill_id?>">
										  		<td> <label class="checkbox-inline"><input type="checkbox" class="EI_check" id="EI_check_<?= $bill_id ?>" name="EI_check[bill_id_<?= $bill_id ?>]"  value="<?= $bill_id ?>"  checked="checked" /><?= $amtei; ?></label> </td>
										  		<td><?= $PI_inv_no ?></td>
										  		<td><?= date('d-m-Y',strtotime($PI_inv_dt));  ?></td>
										  		<td><input type="text" class="form-control" name="EI_amt[<?= $bill_id ?>]" id="EI_amt<?=$bill_id?>" value="<?= $total_PIamont; ?>" readonly></td>
										  		<td>
										  			<input type="text" class="form-control" name="rcvd_amt[<?= $bill_id ?>]" id="rcvd_amt<?=$bill_id?>" value="<?= $rcvd_amnt ?>" onkeyup="calc_reverse_amt(<?=$bill_id?>);" <?= $readonly_rcvd_amnt ?> >
										  		</td>
										  		<td>
										  			<input type="text" class="form-control" name="deduct_amt[<?= $bill_id ?>]" id="deduct_amt<?=$bill_id?>" value="<?= $deduct_amnt ?>" onkeyup="calc_reverse_amt(<?=$bill_id?>);" <?= $readonly_dedct_amnt ?> >
										  		</td>
										  		<td><input type="text" class="form-control" name="reverse_amt[<?= $bill_id ?>]" id="reverse_amt<?=$bill_id?>" value="<?= $reversed_amnt ?>" readonly></td>
										  		<td>
										  			<button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo<?=$bill_id?>" onClick="validation_demo('<?=$bill_id?>');"><i class="fa fa-info-circle" aria-hidden="true"></i></button>
										  		</td>
										  	</tr>

							  			  	<tr id="demo<?=$bill_id?>" class="collapse">
										  		<td colspan="12" >
										  			<div class="table-responsive" id="table_mapping<?=$bill_id?>">
										  				<?php 
									  					$get_amt_data = mysqli_query($con,"SELECT * FROM  prj_amt_details_ei WHERE unique_id='".$unique_id."' ");
														$get_amt_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_ei WHERE unique_id='".$unique_id."' ");

														$for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$prj_id."' AND sproject_id='".$sbproj_id."' ");
														$res_mng_tow = mysqli_fetch_object($for_mng_tow);
										  				?>
									  					<table class="table table-condensed">
															<thead style="background: #7fffca70;">
															  <tr>
															    <th>BMS / HABITATE</th>
															    <th>RATE</th>
															    <th>QTY</th>
															    <th>HSN CODE</th>
															    <th>BASIC  CONT</th>
															    <th>GST</th>
															    <th>TOTAL BASIC</th>
															    <th>TOTAL GST</th>
															    <th>GRAND TOTAL</th>
															    <th>TYPE</th>
															    <th>ACTION</th>
															  </tr>
															</thead>
															<tbody id="tbody<?= $unique_id ?>">
																<?php
																if ( $get_amt_data->num_rows>0 || $get_amt_trial->num_rows>0 ) 
																{
																	$WStot_tax_amnt = $WStotal_gst_val = $WSgrand_total = 0;

																	while ( $res_amt_data = mysqli_fetch_object($get_amt_data) ) 
																	{
																		if ( $res_amt_data->bill_against == '1' ) 
																		{
																			$bill_against='Work';

																			$bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc FROM  prj_bms_work_mstr WHERE id='".$res_amt_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
																			$res_bm_work = mysqli_fetch_object($bm_work);

																			$bm_name = $res_bm_work->bms_work;
																			$hsn = $res_bm_work->bms_work_ssc;
																		}

																		if ( $res_amt_data->bill_against == '2' ) 
																		{
																			$bill_against='Supply';

																			$bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc FROM  prj_bms_supply_mstr WHERE id='".$res_amt_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
																			$res_bm_supply = mysqli_fetch_object($bm_supply);

																			$bm_name = $res_bm_supply->bms_supply;
																			$hsn = $res_bm_supply->bms_supply_ssc;
																		}

																		if ( $res_amt_data->igst != '0' ) //if IGST not null
																		{
																			$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_data->igst."' "); 
																			$res_Igst = mysqli_fetch_object($Igst);

																			$gst_slab = $res_Igst->gstslab;
																			$gst_intstrate = $res_Igst->intstrate;
																		}

																		if ( $res_amt_data->cgst != '0' && $res_amt_data->sgst != '0') //if CGST not null
																		{
																			$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_data->cgst."' "); 
																			$res_Cgst = mysqli_fetch_object($Cgst);

																			$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_data->sgst."' "); 
																			$res_Sgst = mysqli_fetch_object($Sgst);

																			$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
																			$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
																		}

																		$basic_raise_id = $res_amt_data->basic_req_prcnt;

								                                        $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' AND type='".$res_amt_data->bill_against."' ");
								                                        $res_bms_billing = mysqli_fetch_object($prj_bms_billing);

								                                        $basic_per = $res_bms_billing->billing_per;

																		$total_basic = ($res_amt_data->rate) * ($res_amt_data->total_unit) * ($basic_per) / 100;
																		$total_GST = ($total_basic) * ($gst_intstrate/100);
																		$grand_total = $total_basic + $total_GST;

																		?>	
																	  		<tr class="<?= $bm_name."_bill_".$bill_id ?>">
																			    <td id="<?= $bm_name ?>">
																			    	<?= $bm_name ?>
																			    	<input type="hidden" name="bmname[<?= $bill_id ?>][]" value="<?= $bm_name ?>">
																			    	<input type="hidden" name="bms_id[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->bms_id ?>">
																			    	<input type="hidden" name="bms_desc[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->bms_desc ?>">
																		    	</td>
																			    <td>
																			    	<input type="text" class="form-control" name="rate[<?= $bm_name.$bill_id ?>]" id="rate_<?= $bm_name.$bill_id ?>" value="<?= $res_amt_data->rate ?>" readonly>	
																		    	</td>
																			    <td>
																			    	<input type="text" class="form-control" name="raised_qty[<?= $bm_name.$bill_id ?>]" id="raised_qty_<?= $bm_name.$bill_id ?>" value="<?= $res_amt_data->total_unit ?>" readonly>
																			    </td>
																			    <td><?= $hsn ?></td>
																			    <td>
																			    	<?= $basic_per.'%' ?>
																			    	<input type="hidden" id="basic_req_<?= $bm_name.$bill_id ?>" name="basic_req[<?= $bm_name.$bill_id ?>]" value="<?= $basic_raise_id ?>">	
																			    	<input type="hidden" id="basic_prcnt_<?= $bm_name.$bill_id ?>" name="basic_prcnt_[<?= $bm_name.$bill_id ?>]" value="<?= $basic_per ?>">	
																		    	</td>
																			    <td id="gst_slab_<?= $bm_name.$bill_id ?>">
																			    	<?= $gst_slab ?>
																			    	<input type="hidden" name="Igst[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->igst ?>">	
																			    	<input type="hidden" name="Cgst[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->cgst ?>">	
																			    	<input type="hidden" name="Sgst[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->sgst ?>">
																			    	<input type="hidden" id="gst_intrest_<?= $bm_name.$bill_id ?>" name="" value="<?= $gst_intstrate ?>">	
																			    </td>
																			    <td>
																			    	<input type="text" class="form-control tot_basic_<?= $bill_id ?>" name="tot_basic[<?= $bm_name.$bill_id ?>]" id="tot_basic_<?= $bm_name.$bill_id ?>" value="<?= $total_basic ?>" readonly>
																			    </td>
																			    <td>
																			    	<input type="text" class="form-control tot_gst_<?= $bill_id ?>" name="tot_gst[<?= $bm_name.$bill_id ?>]" id="tot_gst_<?= $bm_name.$bill_id ?>" value="<?= $total_GST ?>" readonly>
																		    	</td>
																			    <td>
																			    	<input type="text" class="form-control g_total_<?= $bill_id ?>" name="g_total[<?= $bm_name.$bill_id ?>]" id="g_total_<?= $bm_name.$bill_id ?>" value="<?= $grand_total ?>" readonly>
																		    	</td>
																			    <td>
																			    	<?= $bill_against ?>
																			    	<input type="hidden" name="bill_against[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->bill_against ?>">	
																		    	</td>
																			    <td class="btn-group btn-group-xs">
																			    	<button type="button" class="btn btn-primary btn-outline btn-xs" data-toggle="collapse" data-target="#BMPI<?=$bill_id?>_<?=$bm_name?>" ><i class="fa fa-pencil" aria-hidden="true"></i></button>
																			    																		    	
																			    </td>
																			</tr>

																			<tr id="BMPI<?=$bill_id?>_<?=$bm_name?>" class="collapse BMPI_<?=$bm_name.$unique_id?>">
																				<td colspan="12" >
										  											<div class="table-responsive">
										  												<table class="table" style="background: #f1f4f9;">
										  													<thead>
										  														<tr>
																				                    <th>SLNO</th>
																				                    <th>DISTRICT</th>
																				                    <th>BLOCK</th>
																				                    <th>GP</th>
																				                    <th>VILLAGE</th>
																				                    <th>HABITAT</th>
																				                    <th>BILL MILST</th>
																				                    <th>TOTAL SITE</th>
																				                    <th style="width:10%;">BILL UNIT</th>
																				                    <th>BILL PENDING</th>
																				                    <th>WC DATE</th>
																				                    <th>VALUE</th>
														                						</tr>
										  													</thead>
										  													<tbody>
																							<?php 
																							$bmsid = $res_amt_data->bms_id;
																							$z=0;

																							if ( ($res_amt_data->bill_against == '1' || $res_amt_data->bill_against == '2') && $ei_invno!='' ) 
																							{
																								$sql = mysqli_query($con,"SELECT pbr.*, dist.distname, block.blockname, gpanchayat.gpname, village.villagename, bp.project_id, bp.sp_id
																											FROM prj_billprint_request_ei AS pbr
																											LEFT JOIN prj_district AS dist ON  pbr.dist = dist.id
																											LEFT JOIN prj_block AS block ON  pbr.block = block.id
																											LEFT JOIN prj_gpanchayat AS gpanchayat ON  pbr.gp = gpanchayat.id
																											LEFT JOIN prj_village AS village ON  pbr.village = village.id
																											LEFT JOIN prj_billprint AS bp ON  pbr.unique_id = bp.unique_id
																											WHERE pbr.unique_id='".$unique_id."' AND pbr.bill_against='".$res_amt_data->bill_against."' AND pbr.bms_id='".$bmsid."' ");
																							}


																							if($sql->num_rows > 0)
																							{
																								while ( $fetch_sql = mysqli_fetch_object($sql) ) 
																								{ 
																									$z++;

																									$habitate_name = $fetch_sql->habitate;

																									if ($res_amt_data->bill_against=='1') //WORK
																									{
																										$bms_work_id = $fetch_sql->bms_id;

																										$bms_work_name = mysqli_query($con,"SELECT bms_work FROM prj_bms_work_mstr WHERE id='".$bms_work_id."' ");
																										$res_work_name = mysqli_fetch_object($bms_work_name);

																										$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_add_conversion WHERE bms_id = '".$bms_work_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sbproj_id."' AND habitate = '".$habitate_name."' ");
																										$ft_cnv = mysqli_fetch_object($add_cnv);
																										$csvn = ($ft_cnv->cnv_cmp!='') ? $ft_cnv->cnv_cmp : 0 ; 

																										/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)
																										**********************************************************************/
																										$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit_EI, BP_req.total_site 
																											FROM prj_billprint_request_ei AS BP_req
																											LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
																											WHERE BP_req.bms_id='".$bms_work_id."' AND BP_req.bill_against='1'
																											AND BP_req.habitate='".$habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
																										$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);

																										$sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit, BP_req.total_site 
																												FROM prj_billprint_request AS BP_req
																												LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
																												WHERE BP_req.bms_id='".$bms_work_id."' AND BP_req.habitate='".$habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
																										$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);

																										$bill_unt = ( $fetch_bill_unit_EI->sum_billunit_EI!='' ) ? $fetch_bill_unit_EI->sum_billunit_EI : $fetch_bill_unit->sum_billunit;

																										$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(bill_unit) AS sum_billunit_temp 
																												FROM prj_billprint_request_temp 
																												WHERE bms_id='".$bms_work_id."' AND habitate='".$habitate_name."' ");
																										$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);

																										$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';

																										$used_bill_unt = $bill_unt + $temp_bill_unt;
																										//------------------------------------------
																										?>
																										<tr>
																											<td>
																												<input type="checkbox" name="check[<?= $bm_name.$bill_id ?>][]" id="check<?= $bm_name.$bill_id.$z ?>" class="chk<?php echo $bms_work_id.$z; ?>"  value="<?= $bm_name.$bill_id."-".$bms_work_id.$z;?>" onClick="edit_bill_unt('<?=$bill_id?>', '<?=$bm_name?>', '<?=$z?>');" checked>
																								                <?php echo $z;?>
																											</td>
																								            <td>
																								                <?php echo $fetch_sql->distname;?>
																								                <input type="hidden" name="distid[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->dist;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->blockname;?>
																								                <input type="hidden" name="blockid[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->block;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->gpname;?>
																								                <input type="hidden" name="gpid[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->gp;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->villagename;?>
																								                <input type="hidden" name="vllgid[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->village;?>">
																								            </td>
																								            <td>
																								                <?php echo $habitate_name;?>
																								                <input type="hidden" name="habitname[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $habitate_name;?>">
																								            </td>
																								            <td>
																								                <?php echo $res_work_name->bms_work;?>
																								                <input type="hidden" name="bms_id[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $bms_work_id;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->total_site;?>
																								                <input type="hidden" name="total_site[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->total_site;?>" id="qnty<?php echo $bms_work_id.$z;?>">
																								            </td>
																								            <td>
																								            	<input type="text" name="bill_unit[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" class="form-control bill_unit bilunt<?= $bm_name.$bill_id ?>" id="biu<?= $bm_name.$bill_id.$z;?>" onkeyup="calculate_amount_EI( '<?= $bill_id; ?>', '<?= $res_work_name->bms_work;?>', '<?= $z;?>'); " onkeypress="return isNumberKey(event);" value="<?php echo $fetch_sql->bill_unit;?>" >

																								            	<input type="hidden" class="form-control hide_billunt<?= $bms_work_id;?>" id="hide_billunt<?= $bm_name.$bill_id.$z;?>" value="<?= $fetch_sql->bill_unit; ?>">

																								            	<input type="hidden" name="cnv_unit[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" class="form-control cu<?php echo $bms_work_id;?>" id="ciu<?= $bm_name.$bill_id.$z;?>" value="<?php echo $csvn; ?>">
																								            </td>
																								            <td>
																								                <?php
																												$pending_unit = $csvn - $used_bill_unt;
																												echo $pending_unit;
																												?>
																								                <input type="hidden" name="pending_unit[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" id="pnding_unt<?= $bm_name.$bill_id.$z;?>" value="<?php echo $pending_unit;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->work_complete_date;?>
																								                <input type="hidden" name="complete_date[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->work_complete_date;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->value; ?>
																								                <input type="hidden" name="wrk_sup_val[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->value;?>">
																								            </td>
																										</tr>
																										<?php
																									}

																									if ($res_amt_data->bill_against=='2')  //SUPPLY
																									{
																										$bm_supply_id = $fetch_sql->bms_id;
																										
																										$bms_supply_name = mysqli_query($con,"SELECT bms_supply FROM prj_bms_supply_mstr WHERE id='".$bm_supply_id."' ");
																										$res_supply_name = mysqli_fetch_object($bms_supply_name);

																										$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_supplyadd_conversion WHERE bms_id = '".$bm_supply_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sbproj_id."' AND habitate = '".$habitate_name."' ");
																										$ft_cnv = mysqli_fetch_object($add_cnv);
																										$csvn = ($ft_cnv->cnv_cmp!='') ? $ft_cnv->cnv_cmp : 0 ; 

																										/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)
																										***********************************************************************/
																										$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit_EI, BP_req.total_site 
																												FROM prj_billprint_request_ei AS BP_req
																												LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
																												WHERE BP_req.bms_id='".$bm_supply_id."' AND BP_req.bill_against='2' AND BP_req.habitate='".$habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
																										$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);

																										$sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit, BP_req.total_site 
																												FROM prj_billprint_request AS BP_req
																												LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
																												WHERE BP_req.bms_id='".$bm_supply_id."' AND BP_req.habitate='".$habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
																										$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);

																										$bill_unt = ( $fetch_bill_unit_EI->sum_billunit_EI!='' ) ? $fetch_bill_unit_EI->sum_billunit_EI : $fetch_bill_unit->sum_billunit;

																										$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(bill_unit) AS sum_billunit_temp 
																																FROM prj_billprint_request_temp 
																																WHERE bms_id='".$bm_supply_id."' AND habitate='".$habitate_name."' ");
																										$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);

																										$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';

																										$used_bill_unt = $bill_unt + $temp_bill_unt;
																										//------------------------------------------
																										?>
																										<tr>
																											<td>
																												<input type="checkbox" name="check[<?= $bm_name.$bill_id ?>][]" id="check<?php echo $bm_supply_id.$z; ?>" class="chk<?php echo $bm_supply_id.$z; ?>" value="<?= $bm_name.$bill_id."-".$bm_supply_id.$z;?>" onClick="edit_bill_unt('<?=$bill_id?>', '<?=$bm_name?>', '<?=$z?>');" checked>
																								                <?php echo $z;?>
																											</td>
																								            <td>
																								                <?php echo $fetch_sql->distname;?>
																								                <input type="hidden" name="distid[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->dist;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->blockname;?>
																								                <input type="hidden" name="blockid[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->block;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->gpname;?>
																								                <input type="hidden" name="gpid[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->gp;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->villagename;?>
																								                <input type="hidden" name="vllgid[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->village;?>">
																								            </td>
																								            <td>
																								                <?php echo $habitate_name;?>
																								                <input type="hidden" name="habitname[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $habitate_name;?>">
																								            </td>
																								            <td>
																								                <?php echo $res_supply_name->bms_supply;?>
																								                <input type="hidden" name="bms_id[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $bm_supply_id;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->total_site;?>
																								                <input type="hidden" name="total_site[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->total_site;?>" id="qnty<?php echo $bm_supply_id.$z;?>">
																								            </td>
																								            <td>
																								            	<input type="text" name="bill_unit[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" class="form-control bill_unit bilunt<?= $bm_name.$bill_id ?>" id="biu<?= $bm_name.$bill_id.$z;?>" onkeyup="calculate_amount_EI( '<?= $bill_id; ?>', '<?= $res_supply_name->bms_supply;?>', '<?= $z; ?>'); "  onkeypress="return isNumberKey(event);" value="<?= $fetch_sql->bill_unit ?>" >

																								            	<input type="hidden" class="form-control hide_billunt<?= $bm_supply_id;?>" id="hide_billunt<?= $bm_name.$bill_id.$z;?>" value="<?= $fetch_sql->bill_unit; ?>">

																								            	<input type="hidden" name="cnv_unit[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" class="form-control cu<?php echo $bm_supply_id;?>" id="ciu<?= $bm_name.$bill_id.$z;?>" value="<?php echo $csvn; ?>">
																								            </td>
																								            <td>
																								                <?php
																												$pending_unit = $csvn - $used_bill_unt;
																												echo $pending_unit;
																												?>
																								                <input type="hidden" name="pending_unit[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" id="pnding_unt<?= $bm_name.$bill_id.$z;?>" value="<?php echo $pending_unit;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->work_complete_date;?>
																								                <input type="hidden" name="complete_date[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->work_complete_date;?>">
																								            </td>
																								            <td>
																								                <?php echo $fetch_sql->value; ?>
																								                <input type="hidden" name="wrk_sup_val[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->value;?>">
																								            </td>
																										</tr>
																										<?php
																									}
																								} 
																							}
																							?>
										  													</tbody>
										  												</table>
																					</div>
																				</td>
																			<tr>
																		<?php

													                    $WStot_tax_amnt += $total_basic; 
													                    $WStotal_gst_val += $total_GST;
													                    $WSgrand_total += $grand_total; 
																	}

																	$TRLtot_tax_amnt = $TRLtotal_gst_val = $TRLgrand_total = 0;

																	$x = 0;
																	while ( $res_amt_trial = mysqli_fetch_object($get_amt_trial) ) 
																	{
																		$hsn = '-';
																		$bill_against = '3';
																		$habitate = $res_amt_trial->habitate;

																		if ( $res_amt_trial->igst != '0' ) //if IGST not null
																		{
																			$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_trial->igst."' "); 
																			$res_Igst = mysqli_fetch_object($Igst);

																			$gst_slab = $res_Igst->gstslab;
																			$gst_intstrate = $res_Igst->intstrate;
																		}

																		if ( $res_amt_trial->cgst != '0' && $res_amt_trial->sgst != '0') //if CGST not null
																		{
																			$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_trial->cgst."' "); 
																			$res_Cgst = mysqli_fetch_object($Cgst);

																			$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_trial->sgst."' "); 
																			$res_Sgst = mysqli_fetch_object($Sgst);

																			$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
																			$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
																		}

																		$total_basic_trail = ($res_amt_trial->rate) * ($res_amt_trial->total_unit) * ($res_amt_trial->basic_req_prcnt) / 100;
																		$total_GST_trial= ($total_basic_trail) * ($gst_intstrate/100);
																		$grand_total_trial = $total_basic_trail + $total_GST_trial;

																		$x++;
																		?>	
																  		<tr>
																		    <td>
																		    	<?= $habitate ?>
																		    	<input type="hidden" name="habitate[<?= $bill_id ?>][]" value="<?= $habitate ?>">	
																	    	</td>
																		    <td>
																		    	<input type="text" class="form-control" name="rate[<?= $habitate.$bill_id ?>]" id="rate_<?= $habitate.$bill_id ?>" value="<?= $res_amt_trial->rate ?>" readonly="">
																		    </td>
																		    <td>
																		    	<input type="text" class="form-control" name="raised_qty[<?= $habitate.$bill_id ?>]" id="raised_qty_<?= $habitate.$bill_id ?>" value="<?= $res_amt_trial->total_unit ?>" readonly="">
																		    </td>
																		    <td><?= $hsn ?></td>
																		    <td>
																		    	<?= $res_amt_trial->basic_req_prcnt.'%' ?>
																	    		<input type="hidden" id="basic_req_<?= $habitate.$bill_id ?>" name="basic_req[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->basic_req_prcnt ?>">
																	    		<input type="hidden" id="basic_prcnt_<?= $habitate.$bill_id ?>" name="basic_prcnt[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->basic_req_prcnt ?>">
																	    	</td>
																		    <td>
																		    	<?= $gst_slab ?>
																		    	<input type="hidden" name="Igst[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->igst ?>">
																		    	<input type="hidden" name="Cgst[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->cgst ?>">
																		    	<input type="hidden" name="Sgst[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->sgst ?>">
																		    	<input type="hidden" id="gst_intrest_<?= $habitate.$bill_id ?>" name="" value="<?= $gst_intstrate ?>">
																		    </td>
																		    <td>
																		    	<input type="text" class="form-control tot_basic_<?= $bill_id ?>" name="tot_basic[<?= $habitate.$bill_id ?>]" id="tot_basic_<?= $habitate.$bill_id ?>" value="<?= $total_basic_trail ?>" readonly="">
																	    	</td>
																		    <td>
																		    	<input type="text" class="form-control tot_gst_<?= $bill_id ?>" name="tot_gst[<?= $habitate.$bill_id ?>]" id="tot_gst_<?= $habitate.$bill_id ?>" value="<?= $total_GST_trial ?>" readonly="">
																	    	</td>
																		    <td>
																		    	<input type="text" class="form-control g_total_<?= $bill_id ?>" name="g_total[<?= $habitate.$bill_id ?>]" id="g_total_<?= $habitate.$bill_id ?>" value="<?= $grand_total_trial ?>" readonly="">
																	    	</td>
																		    <td>
																		    	Trail Run
																		    	<input type="hidden" name="bill_against[<?= $habitate.$bill_id ?>]" value="<?= $bill_against ?>">
																		    </td>
																		    <td class="btn-group btn-group-xs">
																		    	<button type="button" class="btn btn-primary btn-outline btn-xs" data-toggle="collapse" data-target="#TrialPI<?=$bill_id?>_<?=$habitate?>" ><i class="fa fa-pencil" aria-hidden="true"></i></button>
																		    	<!-- <button class="btn btn-danger btn-outline btn-xs" onclick="remove_PI_record('<?= $PIunique_id ?>','<?= $bill_id ?>', '<?= $res_amt_trial->bill_against ?>', '<?= $res_amt_trial->habitate ?>', 'real_rec', '<?= $habitate ?>', event);"><i class="fa fa-trash" aria-hidden="true"></i></button> -->
																		    </td>
																		</tr>

																		<tr id="TrialPI<?=$bill_id?>_<?=$habitate?>" class="collapse">
																			<td colspan="12" >
									  											<div class="table-responsive">
									  												<table class="table" style="background: #f1f4f9;">
									  													<thead>
									  														<tr>
																			                    <th>SLNO</th>
																			                    <th>DISTRICT</th>
																			                    <th>BLOCK</th>
																			                    <th>GP</th>
																			                    <th>VILLAGE</th>
																			                    <th>HABITAT</th>
																			                    <th>BILL MILST</th>
																			                    <th>TOTAL SITE</th>
																			                    <th style="width:10%;">BILL UNIT</th>
																			                    <th>BILL PENDING</th>
																			                    <th>WC DATE</th>
																			                    <th>VALUE</th>
													                						</tr>
									  													</thead>
									  													<tbody>
																						<?php 

																							$sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct, SUM(given_unit) AS sm_ut, cp FROM prj_add_trial_conversion WHERE project_id='".$prj_id."' AND subproject_id='".$sbproj_id."' AND habitate='".$habitate."' ");
																							$fetch_cct = mysqli_fetch_object($sql_cct);
																							$csvn = ($fetch_cct->sm_cct !='') ? $fetch_cct->sm_cct : 0;

																							/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)
																							***********************************************************************************/
																							$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(pamt_det.total_unit) AS sum_billunit_EI 
																										FROM prj_amt_trial_details_ei AS pamt_det
																										LEFT JOIN prj_billprint AS p_blprnt ON pamt_det.unique_id = p_blprnt.unique_id
																										WHERE pamt_det.habitate='".$habitate."' AND p_blprnt.approve_status NOT IN ('3', '6', '9') ");
																							$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);

																							$sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(pamt_det.total_unit) AS sum_billunit 
																									FROM prj_amt_trial_details AS pamt_det
																									LEFT JOIN prj_billprint AS p_blprnt ON pamt_det.unique_id = p_blprnt.unique_id
																									WHERE pamt_det.habitate='".$habitate."' AND p_blprnt.approve_status NOT IN ('3', '6', '9') ");
																							$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);
																							$bill_unt = ($fetch_bill_unit_EI->sum_billunit_EI !='') ? $fetch_bill_unit_EI->sum_billunit_EI : $fetch_bill_unit->sum_billunit;

																							$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(total_unit) AS sum_billunit_temp 
																										FROM prj_amt_trial_details_temp 
																										WHERE habitate='".$habitate."' ");
																							$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);
																							$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';

																							$used_bill_unt = $bill_unt + $temp_bill_unt;
																							//------------------------------------------

																							$distname = mysqli_query($con,"SELECT distname FROM prj_district WHERE id='".$res_amt_trial->dist."' ");
																							$res_dist = mysqli_fetch_object($distname);

																							$blockname = mysqli_query($con,"SELECT blockname FROM prj_block WHERE id='".$res_amt_trial->block."' ");
																							$res_block = mysqli_fetch_object($blockname);

																							$gpanchayat = mysqli_query($con,"SELECT gpname FROM prj_gpanchayat WHERE id='".$res_amt_trial->gp."' ");
																							$res_gpanchayat = mysqli_fetch_object($gpanchayat);

																							$village = mysqli_query($con,"SELECT villagename FROM prj_village WHERE id='".$res_amt_trial->village."' ");
																							$res_village = mysqli_fetch_object($village);
																							?>	
																							<tr>
																								<td>
																									<input type="checkbox" name="check[<?= $habitate.$bill_id ?>][]" id="check<?php echo $habitate.$bill_id.$x; ?>" class="chk<?php echo $habitate.$x; ?>" value="<?php echo $habitate.$bill_id."-".$x;?>" onClick="edit_bill_unt('<?=$bill_id?>', '<?=$habitate?>', '<?=$x?>');" checked>
																					                <?php echo $x;?>
																								</td>
																					            <td>
																					                <?php echo $res_dist->distname;?>
																					                <input type="hidden" name="distid[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $res_amt_trial->dist;?>">
																					            </td>
																					            <td>
																					                <?php echo $res_block->blockname;?>
																					                <input type="hidden" name="blockid[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $res_amt_trial->block;?>">
																					            </td>
																					            <td>
																					                <?php echo $res_gpanchayat->gpname;?>
																					                <input type="hidden" name="gpid[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $res_amt_trial->gp;?>">
																					            </td>
																					            <td>
																					                <?php echo $res_village->villagename;?>
																					                <input type="hidden" name="vllgid[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $res_amt_trial->village;?>">
																					            </td>
																					            <td>
																					                <?php echo $habitate;?>
																					                <input type="hidden" name="habitname[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $habitate;?>">
																					            </td>
																					            <td>-</td>
																					            <td>
																					                <?= $csvn;?>
																					                <input type="hidden" name="total_site[<?= $habitate.$bill_id."-".$x ?>]" value="<?= $csvn;?>" id="qnty<?php echo $habitate.$x;?>">
																					                <input type="hidden" name="cnv_unit[<?= $habitate.$bill_id."-".$x ?>]" value="<?= $csvn;?>" id="ciu<?php echo $habitate.$x;?>">
																					            </td>
																					            <td>
																					            	<input type="text" name="bill_unit[<?= $habitate.$bill_id."-".$x ?>]" class="form-control bill_unit bilunt<?= $habitate.$bill_id ?>" id="biu<?= $habitate.$bill_id.$x;?>" onkeyup="calculate_amount_EI( '<?= $bill_id; ?>', '<?= $habitate;?>', '<?= $x ?>'); " onkeypress="return isNumberKey(event);" value="<?php echo $res_amt_trial->total_unit;?>" >

																					            	<input type="hidden" class="form-control hide_billunt<?= $habitate.$bill_id;?>" id="hide_billunt<?= $habitate.$bill_id.$x;?>" value="<?= $res_amt_trial->total_unit; ?>">
																					            </td>
																					            <td>
																					                <?php
																									$pending_unit = $csvn - $used_bill_unt;
																									echo $pending_unit;
																									?>
																					                <input type="hidden" name="pending_unit[<?= $habitate.$bill_id."-".$x ?>]" id="pnding_unt<?php echo $habitate.$bill_id.$x;?>" value="<?php echo $pending_unit;?>">
																					            </td>
																					            <td>-</td>
																					            <td>-</td>
																							</tr>
									  													</tbody>
									  												</table>
																				</div>
																			</td>
																		</tr>
																		<?php

																	 	$TRLtot_tax_amnt += $total_basic_trail; 
													                    $TRLtotal_gst_val += $total_GST_trial;
													                    $TRLgrand_total += $grand_total_trial; 
																	}

													                $tot_tax_amnt = $WStot_tax_amnt + $TRLtot_tax_amnt;
													                $total_gst_val = $WStotal_gst_val + $TRLtotal_gst_val;
													                $grand_total = $WSgrand_total + $TRLgrand_total;

																	?>
																	<tr>
																		<th colspan="7" style="text-align:right">TOTAL</th>
																		<th class="total_basic">
																			<input type="text" id="g_total_basic_<?= $bill_id ?>" class="form-control" name="grand_total_basic[<?= $bill_id ?>]" value="<?= number_format((float)$tot_tax_amnt, 2, '.', ''); ?>" readonly>	
																		</th>
																		<th class="total_gst">
																			<input type="text" id="g_total_gst_<?= $bill_id ?>" class="form-control" name="grand_total_gst[<?= $bill_id ?>]" value="<?= number_format((float)$total_gst_val, 2, '.', ''); ?>" readonly>		
																		</th>
																		<th colspan="3" class="grand_total">
																			<input type="text" id="g_total_amnt_<?= $bill_id ?>" class="form-control" name="grand_total_amnt[<?= $bill_id ?>]" value="<?= number_format((float)$grand_total, 2, '.', ''); ?>" readonly>	
																		</th>
																	</tr>
																	<?php
																}
																else
																{
																	?>
																	<tr class="no_data">
																		<td  colspan="12">NO DATA FOUND</td>
																	</tr>
																	<?php
																}
																?>
															</tbody>
														</table>
													</div>
										  		</td>
										  	</tr>
											<?php
										}
										?>
										</tbody>
									</table>
								<?php
								}
								else
								{
								?>
									<table class="table table-condensed ">
										<thead style="background: #7fffca70;">
										  <tr>
										    <th>BMS / HABITATE</th>
										    <th>RATE</th>
										    <th>QTY</th>
										    <th>HSN CODE</th>
										    <th>BASIC  CONT</th>
										    <th>GST</th>
										    <th>TOTAL BASIC</th>
										    <th>TOTAL GST</th>
										    <th>GRAND TOTAL</th>
										    <th>TYPE</th>
										    <th>ACTION</th>
										  </tr>
										</thead>
										<tbody>
										<?php 
										$amtei = 0;
										// echo "<pre>";print_r($res_bl_ei_dtl);
										$EI_unique_id = $res_bl_ei_dtl->unique_id;	
										$bill_id = $res_bl_ei_dtl->bill_id;

										$get_amt_data = mysqli_query($con,"SELECT * FROM  prj_amt_details_ei WHERE unique_id='".$EI_unique_id."' ");
										$get_amt_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_ei WHERE unique_id='".$EI_unique_id."' ");

										$for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$prj_id."' AND sproject_id='".$sbproj_id."' ");
										$res_mng_tow = mysqli_fetch_object($for_mng_tow);

										if ( $get_amt_data->num_rows>0 || $get_amt_trial->num_rows>0 ) 
										{
											$WStot_tax_amnt = $WStotal_gst_val = $WSgrand_total = 0;

											while ( $res_amt_data = mysqli_fetch_object($get_amt_data) ) 
											{
												if ( $res_amt_data->bill_against == '1' ) 
												{
													$bill_against='Work';

													$bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc FROM  prj_bms_work_mstr WHERE id='".$res_amt_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
													$res_bm_work = mysqli_fetch_object($bm_work);

													$bm_name = $res_bm_work->bms_work;
													$hsn = $res_bm_work->bms_work_ssc;
												}

												if ( $res_amt_data->bill_against == '2' ) 
												{
													$bill_against='Supply';

													$bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc FROM  prj_bms_supply_mstr WHERE id='".$res_amt_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
													$res_bm_supply = mysqli_fetch_object($bm_supply);

													$bm_name = $res_bm_supply->bms_supply;
													$hsn = $res_bm_supply->bms_supply_ssc;
												}

												if ( $res_amt_data->igst != '0' ) //if IGST not null
												{
													$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_data->igst."' "); 
													$res_Igst = mysqli_fetch_object($Igst);

													$gst_slab = $res_Igst->gstslab;
													$gst_intstrate = $res_Igst->intstrate;
												}

												if ( $res_amt_data->cgst != '0' && $res_amt_data->sgst != '0') //if CGST not null
												{
													$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_data->cgst."' "); 
													$res_Cgst = mysqli_fetch_object($Cgst);

													$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_data->sgst."' "); 
													$res_Sgst = mysqli_fetch_object($Sgst);

													$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
													$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
												}

												$basic_raise_id = $res_amt_data->basic_req_prcnt;

		                                        $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' AND type='".$res_amt_data->bill_against."' ");
		                                        $res_bms_billing = mysqli_fetch_object($prj_bms_billing);

		                                        $basic_per = $res_bms_billing->billing_per;

												$total_basic = ($res_amt_data->rate) * ($res_amt_data->total_unit) * ($basic_per) / 100;
												$total_GST = ($total_basic) * ($gst_intstrate/100);
												$grand_total = $total_basic + $total_GST;
												?>	
										  		<tr class="<?= $bm_name."_bill_".$bill_id ?>">
												    <td id="<?= $bm_name ?>">
												    	<input type="checkbox" class="EI_check" id="EI_check_<?= $bill_id ?>" name="EI_check[bill_id_<?= $bill_id ?>]" value="<?= $bill_id ?>"  checked="checked">
												    	<?= $bm_name ?>
												    	<input type="hidden" name="bmname[<?= $bill_id ?>][]" value="<?= $bm_name ?>">
												    	<input type="hidden" name="bms_id[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->bms_id ?>">
												    	<input type="hidden" name="bms_desc[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->bms_desc ?>">
											    	</td>
												    <td>
												    	<input type="text" class="form-control" name="rate[<?= $bm_name.$bill_id ?>]" id="rate_<?= $bm_name.$bill_id ?>" value="<?= $res_amt_data->rate ?>" readonly>	
											    	</td>
												    <td>
												    	<input type="text" class="form-control" name="raised_qty[<?= $bm_name.$bill_id ?>]" id="raised_qty_<?= $bm_name.$bill_id ?>" value="<?= $res_amt_data->total_unit ?>" readonly>
												    </td>
												    <td><?= $hsn ?></td>
												    <td>
												    	<?= $basic_per.'%' ?>
												    	<input type="hidden" id="basic_req_<?= $bm_name.$bill_id ?>" name="basic_req[<?= $bm_name.$bill_id ?>]" value="<?= $basic_raise_id ?>">	
												    	<input type="hidden" id="basic_prcnt_<?= $bm_name.$bill_id ?>" name="basic_prcnt_[<?= $bm_name.$bill_id ?>]" value="<?= $basic_per ?>">	
											    	</td>
												    <td id="gst_slab_<?= $bm_name.$bill_id ?>">
												    	<?= $gst_slab ?>
												    	<input type="hidden" name="Igst[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->igst ?>">	
												    	<input type="hidden" name="Cgst[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->cgst ?>">	
												    	<input type="hidden" name="Sgst[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->sgst ?>">
												    	<input type="hidden" id="gst_intrest_<?= $bm_name.$bill_id ?>" name="" value="<?= $gst_intstrate ?>">	
												    </td>
												    <td>
												    	<input type="text" class="form-control tot_basic_<?= $bill_id ?>" name="tot_basic[<?= $bm_name.$bill_id ?>]" id="tot_basic_<?= $bm_name.$bill_id ?>" value="<?= $total_basic ?>" readonly>
												    </td>
												    <td>
												    	<input type="text" class="form-control tot_gst_<?= $bill_id ?>" name="tot_gst[<?= $bm_name.$bill_id ?>]" id="tot_gst_<?= $bm_name.$bill_id ?>" value="<?= $total_GST ?>" readonly>
											    	</td>
												    <td>
												    	<input type="text" class="form-control g_total_<?= $bill_id ?>" name="g_total[<?= $bm_name.$bill_id ?>]" id="g_total_<?= $bm_name.$bill_id ?>" value="<?= $grand_total ?>" readonly>
											    	</td>
												    <td>
												    	<?= $bill_against ?>
												    	<input type="hidden" name="bill_against[<?= $bm_name.$bill_id ?>]" value="<?= $res_amt_data->bill_against ?>">	
											    	</td>
												    <td class="btn-group btn-group-xs">
												    	<button type="button" class="btn btn-primary btn-outline btn-xs" data-toggle="collapse" data-target="#BMPI<?=$bill_id?>_<?=$bm_name?>" ><i class="fa fa-pencil" aria-hidden="true"></i></button>
												    																		    	
												    </td>
												</tr>

												<tr id="BMPI<?=$bill_id?>_<?=$bm_name?>" class="collapse BMPI_<?=$bm_name.$EI_unique_id?>">
													<td colspan="12" >
			  											<div class="table-responsive">
			  												<table class="table" style="background: #f1f4f9;">
			  													<thead>
			  														<tr>
													                    <th>SLNO</th>
													                    <th>DISTRICT</th>
													                    <th>BLOCK</th>
													                    <th>GP</th>
													                    <th>VILLAGE</th>
													                    <th>HABITAT</th>
													                    <th>BILL MILST</th>
													                    <th>TOTAL SITE</th>
													                    <th>BILL UNIT</th>
													                    <th>BILL PENDING</th>
													                    <th>WC DATE</th>
													                    <th>VALUE</th>
							                						</tr>
			  													</thead>
			  													<tbody>
																<?php 
																$bmsid = $res_amt_data->bms_id;
																$z=0;

																if ( ($res_amt_data->bill_against == '1' || $res_amt_data->bill_against == '2') && $ei_invno=='' ) 
																{
																	$sql = mysqli_query($con,"SELECT pbr.*, dist.distname, block.blockname, gpanchayat.gpname, village.villagename, bp.project_id, bp.sp_id
																				FROM prj_billprint_request_ei AS pbr
																				LEFT JOIN prj_district AS dist ON  pbr.dist = dist.id
																				LEFT JOIN prj_block AS block ON  pbr.block = block.id
																				LEFT JOIN prj_gpanchayat AS gpanchayat ON  pbr.gp = gpanchayat.id
																				LEFT JOIN prj_village AS village ON  pbr.village = village.id
																				LEFT JOIN prj_billprint AS bp ON  pbr.unique_id = bp.unique_id
																				WHERE pbr.unique_id='".$EI_unique_id."' AND pbr.bill_against='".$res_amt_data->bill_against."' AND pbr.bms_id='".$bmsid."' ");
																}

																if($sql->num_rows > 0)
																{
																	while ( $fetch_sql = mysqli_fetch_object($sql) ) 
																	{ 
																		$z++;

																		$habitate_name = $fetch_sql->habitate;

																		if ($res_amt_data->bill_against=='1') //WORK
																		{
																			$bms_work_id = $fetch_sql->bms_id;

																			$bms_work_name = mysqli_query($con,"SELECT bms_work FROM prj_bms_work_mstr WHERE id='".$bms_work_id."' ");
																			$res_work_name = mysqli_fetch_object($bms_work_name);

																			$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_add_conversion WHERE bms_id = '".$bms_work_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sbproj_id."' AND habitate = '".$habitate_name."' ");
																			$ft_cnv = mysqli_fetch_object($add_cnv);
																			$csvn = ($ft_cnv->cnv_cmp!='') ? $ft_cnv->cnv_cmp : 0 ; 

																			/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)
																			**********************************************************************/
																			$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit_EI, BP_req.total_site 
																				FROM prj_billprint_request_ei AS BP_req
																				LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
																				WHERE BP_req.bms_id='".$bms_work_id."' AND BP_req.bill_against='1'
																				AND BP_req.habitate='".$habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
																			$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);

																			$sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit, BP_req.total_site 
																					FROM prj_billprint_request AS BP_req
																					LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
																					WHERE BP_req.bms_id='".$bms_work_id."' AND BP_req.habitate='".$habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
																			$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);

																			$bill_unt = ( $fetch_bill_unit_EI->sum_billunit_EI!='' ) ? $fetch_bill_unit_EI->sum_billunit_EI : $fetch_bill_unit->sum_billunit;

																			$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(bill_unit) AS sum_billunit_temp 
																					FROM prj_billprint_request_temp 
																					WHERE bms_id='".$bms_work_id."' AND habitate='".$habitate_name."' ");
																			$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);

																			$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';

																			$used_bill_unt = $bill_unt + $temp_bill_unt;
																			//------------------------------------------
																			?>
																			<tr>
																				<td>
																					<input type="checkbox" name="check[<?= $bm_name.$bill_id ?>][]" id="check<?= $bm_name.$bill_id.$z ?>" class="chk<?php echo $bms_work_id.$z; ?>"  value="<?= $bm_name.$bill_id."-".$bms_work_id.$z;?>" onClick="edit_bill_unt('<?=$bill_id?>', '<?=$bm_name?>', '<?=$z?>');" checked>
																	                <?php echo $z;?>
																				</td>
																	            <td>
																	                <?php echo $fetch_sql->distname;?>
																	                <input type="hidden" name="distid[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->dist;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->blockname;?>
																	                <input type="hidden" name="blockid[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->block;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->gpname;?>
																	                <input type="hidden" name="gpid[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->gp;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->villagename;?>
																	                <input type="hidden" name="vllgid[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->village;?>">
																	            </td>
																	            <td>
																	                <?php echo $habitate_name;?>
																	                <input type="hidden" name="habitname[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $habitate_name;?>">
																	            </td>
																	            <td>
																	                <?php echo $res_work_name->bms_work;?>
																	                <input type="hidden" name="bms_id[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $bms_work_id;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->total_site;?>
																	                <input type="hidden" name="total_site[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->total_site;?>" id="qnty<?php echo $bms_work_id.$z;?>">
																	            </td>
																	            <td>
																	            	<input type="text" name="bill_unit[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" class="form-control bill_unit bilunt<?= $bm_name.$bill_id ?>" id="biu<?= $bm_name.$bill_id.$z;?>" onkeyup="calculate_amount_EI( '<?= $bill_id; ?>', '<?= $res_work_name->bms_work;?>', '<?= $z;?>'); " onkeypress="return isNumberKey(event);" value="<?php echo $fetch_sql->bill_unit;?>" >

																	            	<input type="hidden" class="form-control hide_billunt<?= $bms_work_id;?>" id="hide_billunt<?= $bm_name.$bill_id.$z;?>" value="<?= $fetch_sql->bill_unit; ?>">

																	            	<input type="hidden" name="cnv_unit[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" class="form-control cu<?php echo $bms_work_id;?>" id="ciu<?= $bm_name.$bill_id.$z;?>" value="<?php echo $csvn; ?>">
																	            </td>
																	            <td>
																	                <?php
																					$pending_unit = $csvn - $used_bill_unt;
																					echo $pending_unit;
																					?>
																	                <input type="hidden" name="pending_unit[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" id="pnding_unt<?= $bm_name.$bill_id.$z;?>" value="<?php echo $pending_unit;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->work_complete_date;?>
																	                <input type="hidden" name="complete_date[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->work_complete_date;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->value; ?>
																	                <input type="hidden" name="wrk_sup_val[<?= $bm_name.$bill_id."-".$bms_work_id.$z ?>]" value="<?php echo $fetch_sql->value;?>">
																	            </td>
																			</tr>
																			<?php
																		}

																		if ($res_amt_data->bill_against=='2')  //SUPPLY
																		{
																			$bm_supply_id = $fetch_sql->bms_id;
																			
																			$bms_supply_name = mysqli_query($con,"SELECT bms_supply FROM prj_bms_supply_mstr WHERE id='".$bm_supply_id."' ");
																			$res_supply_name = mysqli_fetch_object($bms_supply_name);

																			$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_supplyadd_conversion WHERE bms_id = '".$bm_supply_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sbproj_id."' AND habitate = '".$habitate_name."' ");
																			$ft_cnv = mysqli_fetch_object($add_cnv);
																			$csvn = ($ft_cnv->cnv_cmp!='') ? $ft_cnv->cnv_cmp : 0 ; 

																			/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)
																			***********************************************************************/
																			$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit_EI, BP_req.total_site 
																					FROM prj_billprint_request_ei AS BP_req
																					LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
																					WHERE BP_req.bms_id='".$bm_supply_id."' AND BP_req.bill_against='2' AND BP_req.habitate='".$habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
																			$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);

																			$sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit, BP_req.total_site 
																					FROM prj_billprint_request AS BP_req
																					LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
																					WHERE BP_req.bms_id='".$bm_supply_id."' AND BP_req.habitate='".$habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
																			$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);

																			$bill_unt = ( $fetch_bill_unit_EI->sum_billunit_EI!='' ) ? $fetch_bill_unit_EI->sum_billunit_EI : $fetch_bill_unit->sum_billunit;

																			$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(bill_unit) AS sum_billunit_temp 
																									FROM prj_billprint_request_temp 
																									WHERE bms_id='".$bm_supply_id."' AND habitate='".$habitate_name."' ");
																			$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);

																			$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';

																			$used_bill_unt = $bill_unt + $temp_bill_unt;
																			//------------------------------------------
																			?>
																			<tr>
																				<td>
																					<input type="checkbox" name="check[<?= $bm_name.$bill_id ?>][]" id="check<?php echo $bm_supply_id.$z; ?>" class="chk<?php echo $bm_supply_id.$z; ?>" value="<?= $bm_name.$bill_id."-".$bm_supply_id.$z;?>" onClick="edit_bill_unt('<?=$bill_id?>', '<?=$bm_name?>', '<?=$z?>');" checked>
																	                <?php echo $z;?>
																				</td>
																	            <td>
																	                <?php echo $fetch_sql->distname;?>
																	                <input type="hidden" name="distid[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->dist;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->blockname;?>
																	                <input type="hidden" name="blockid[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->block;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->gpname;?>
																	                <input type="hidden" name="gpid[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->gp;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->villagename;?>
																	                <input type="hidden" name="vllgid[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->village;?>">
																	            </td>
																	            <td>
																	                <?php echo $habitate_name;?>
																	                <input type="hidden" name="habitname[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $habitate_name;?>">
																	            </td>
																	            <td>
																	                <?php echo $res_supply_name->bms_supply;?>
																	                <input type="hidden" name="bms_id[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $bm_supply_id;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->total_site;?>
																	                <input type="hidden" name="total_site[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->total_site;?>" id="qnty<?php echo $bm_supply_id.$z;?>">
																	            </td>
																	            <td>
																	            	<input type="text" name="bill_unit[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" class="form-control bill_unit bilunt<?= $bm_name.$bill_id ?>" id="biu<?= $bm_name.$bill_id.$z;?>" onkeyup="calculate_amount_EI( '<?= $bill_id; ?>', '<?= $res_supply_name->bms_supply;?>', '<?= $z; ?>'); "  onkeypress="return isNumberKey(event);" value="<?= $fetch_sql->bill_unit ?>" >

																	            	<input type="hidden" class="form-control hide_billunt<?= $bm_supply_id;?>" id="hide_billunt<?= $bm_name.$bill_id.$z;?>" value="<?= $fetch_sql->bill_unit; ?>">

																	            	<input type="hidden" name="cnv_unit[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" class="form-control cu<?php echo $bm_supply_id;?>" id="ciu<?= $bm_name.$bill_id.$z;?>" value="<?php echo $csvn; ?>">
																	            </td>
																	            <td>
																	                <?php
																					$pending_unit = $csvn - $used_bill_unt;
																					echo $pending_unit;
																					?>
																	                <input type="hidden" name="pending_unit[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" id="pnding_unt<?= $bm_name.$bill_id.$z;?>" value="<?php echo $pending_unit;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->work_complete_date;?>
																	                <input type="hidden" name="complete_date[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->work_complete_date;?>">
																	            </td>
																	            <td>
																	                <?php echo $fetch_sql->value; ?>
																	                <input type="hidden" name="wrk_sup_val[<?= $bm_name.$bill_id."-".$bm_supply_id.$z ?>]" value="<?php echo $fetch_sql->value;?>">
																	            </td>
																			</tr>
																			<?php
																		}
																	} 
																}
																?>
			  													</tbody>
			  												</table>
														</div>
													</td>
												<tr>
												<?php
												$WStot_tax_amnt += $total_basic; 
							                    $WStotal_gst_val += $total_GST;
							                    $WSgrand_total += $grand_total; 
											}

											$TRLtot_tax_amnt = $TRLtotal_gst_val = $TRLgrand_total = 0;

											$x = 0;
											while ( $res_amt_trial = mysqli_fetch_object($get_amt_trial) ) 
											{
												$hsn = '-';
												$bill_against = '3';
												$habitate = $res_amt_trial->habitate;

												if ( $res_amt_trial->igst != '0' ) //if IGST not null
												{
													$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_trial->igst."' "); 
													$res_Igst = mysqli_fetch_object($Igst);

													$gst_slab = $res_Igst->gstslab;
													$gst_intstrate = $res_Igst->intstrate;
												}

												if ( $res_amt_trial->cgst != '0' && $res_amt_trial->sgst != '0') //if CGST not null
												{
													$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_trial->cgst."' "); 
													$res_Cgst = mysqli_fetch_object($Cgst);

													$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_trial->sgst."' "); 
													$res_Sgst = mysqli_fetch_object($Sgst);

													$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
													$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
												}

												$total_basic_trail = ($res_amt_trial->rate) * ($res_amt_trial->total_unit) * ($res_amt_trial->basic_req_prcnt) / 100;
												$total_GST_trial= ($total_basic_trail) * ($gst_intstrate/100);
												$grand_total_trial = $total_basic_trail + $total_GST_trial;

												$x++;
												?>	
										  		<tr>
												    <td>
												    	<?= $habitate ?>
												    	<input type="hidden" name="habitate[<?= $bill_id ?>][]" value="<?= $habitate ?>">	
											    	</td>
												    <td>
												    	<input type="text" class="form-control" name="rate[<?= $habitate.$bill_id ?>]" id="rate_<?= $habitate.$bill_id ?>" value="<?= $res_amt_trial->rate ?>" readonly="">
												    </td>
												    <td>
												    	<input type="text" class="form-control" name="raised_qty[<?= $habitate.$bill_id ?>]" id="raised_qty_<?= $habitate.$bill_id ?>" value="<?= $res_amt_trial->total_unit ?>" readonly="">
												    </td>
												    <td><?= $hsn ?></td>
												    <td>
												    	<?= $res_amt_trial->basic_req_prcnt.'%' ?>
											    		<input type="hidden" id="basic_req_<?= $habitate.$bill_id ?>" name="basic_req[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->basic_req_prcnt ?>">
											    		<input type="hidden" id="basic_prcnt_<?= $habitate.$bill_id ?>" name="basic_prcnt_[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->basic_req_prcnt ?>">
											    	</td>
												    <td>
												    	<?= $gst_slab ?>
												    	<input type="hidden" name="Igst[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->igst ?>">
												    	<input type="hidden" name="Cgst[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->cgst ?>">
												    	<input type="hidden" name="Sgst[<?= $habitate.$bill_id ?>]" value="<?= $res_amt_trial->sgst ?>">
												    	<input type="hidden" id="gst_intrest_<?= $habitate.$bill_id ?>" name="" value="<?= $gst_intstrate ?>">
												    </td>
												    <td>
												    	<input type="text" class="form-control tot_basic_<?= $bill_id ?>" name="tot_basic[<?= $habitate.$bill_id ?>]" id="tot_basic_<?= $habitate.$bill_id ?>" value="<?= $total_basic_trail ?>" readonly="">
											    	</td>
												    <td>
												    	<input type="text" class="form-control tot_gst_<?= $bill_id ?>" name="tot_gst[<?= $habitate.$bill_id ?>]" id="tot_gst_<?= $habitate.$bill_id ?>" value="<?= $total_GST_trial ?>" readonly="">
											    	</td>
												    <td>
												    	<input type="text" class="form-control g_total_<?= $bill_id ?>" name="g_total[<?= $habitate.$bill_id ?>]" id="g_total_<?= $habitate.$bill_id ?>" value="<?= $grand_total_trial ?>" readonly="">
											    	</td>
												    <td>
												    	Trail Run
												    	<input type="hidden" name="bill_against[<?= $habitate.$bill_id ?>]" value="<?= $bill_against ?>">
												    </td>
												    <td class="btn-group btn-group-xs">
												    	<button type="button" class="btn btn-primary btn-outline btn-xs" data-toggle="collapse" data-target="#TrialPI<?=$bill_id?>_<?=$habitate?>" ><i class="fa fa-pencil" aria-hidden="true"></i></button>
												    	<!-- <button class="btn btn-danger btn-outline btn-xs" onclick="remove_PI_record('<?= $PIunique_id ?>','<?= $bill_id ?>', '<?= $res_amt_trial->bill_against ?>', '<?= $res_amt_trial->habitate ?>', 'real_rec', '<?= $habitate ?>', event);"><i class="fa fa-trash" aria-hidden="true"></i></button> -->
												    </td>
												</tr>

												<tr id="TrialPI<?=$bill_id?>_<?=$habitate?>" class="collapse">
													<td colspan="12" >
			  											<div class="table-responsive">
			  												<table class="table" style="background: #f1f4f9;">
			  													<thead>
			  														<tr>
													                    <th>SLNO</th>
													                    <th>DISTRICT</th>
													                    <th>BLOCK</th>
													                    <th>GP</th>
													                    <th>VILLAGE</th>
													                    <th>HABITAT</th>
													                    <th>BILL MILST</th>
													                    <th>TOTAL SITE</th>
													                    <th style="width:10%;">BILL UNIT</th>
													                    <th>BILL PENDING</th>
													                    <th>WC DATE</th>
													                    <th>VALUE</th>
							                						</tr>
			  													</thead>
			  													<tbody>
																<?php 

																	$sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct, SUM(given_unit) AS sm_ut, cp FROM prj_add_trial_conversion WHERE project_id='".$prj_id."' AND subproject_id='".$sbproj_id."' AND habitate='".$habitate."' ");
																	$fetch_cct = mysqli_fetch_object($sql_cct);
																	$csvn = ($fetch_cct->sm_cct !='') ? $fetch_cct->sm_cct : 0;

																	/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)
																	***********************************************************************************/
																	$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(pamt_det.total_unit) AS sum_billunit_EI 
																				FROM prj_amt_trial_details_ei AS pamt_det
																				LEFT JOIN prj_billprint AS p_blprnt ON pamt_det.unique_id = p_blprnt.unique_id
																				WHERE pamt_det.habitate='".$habitate."' AND p_blprnt.approve_status NOT IN ('3', '6', '9') ");
																	$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);

																	$sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(pamt_det.total_unit) AS sum_billunit 
																			FROM prj_amt_trial_details AS pamt_det
																			LEFT JOIN prj_billprint AS p_blprnt ON pamt_det.unique_id = p_blprnt.unique_id
																			WHERE pamt_det.habitate='".$habitate."' AND p_blprnt.approve_status NOT IN ('3', '6', '9') ");
																	$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);
																	$bill_unt = ($fetch_bill_unit_EI->sum_billunit_EI !='') ? $fetch_bill_unit_EI->sum_billunit_EI : $fetch_bill_unit->sum_billunit;

																	$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(total_unit) AS sum_billunit_temp 
																				FROM prj_amt_trial_details_temp 
																				WHERE habitate='".$habitate."' ");
																	$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);
																	$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';

																	$used_bill_unt = $bill_unt + $temp_bill_unt;
																	//------------------------------------------

																	$distname = mysqli_query($con,"SELECT distname FROM prj_district WHERE id='".$res_amt_trial->dist."' ");
																	$res_dist = mysqli_fetch_object($distname);

																	$blockname = mysqli_query($con,"SELECT blockname FROM prj_block WHERE id='".$res_amt_trial->block."' ");
																	$res_block = mysqli_fetch_object($blockname);

																	$gpanchayat = mysqli_query($con,"SELECT gpname FROM prj_gpanchayat WHERE id='".$res_amt_trial->gp."' ");
																	$res_gpanchayat = mysqli_fetch_object($gpanchayat);

																	$village = mysqli_query($con,"SELECT villagename FROM prj_village WHERE id='".$res_amt_trial->village."' ");
																	$res_village = mysqli_fetch_object($village);
																	?>	
																	<tr>
																		<td>
																			<input type="checkbox" name="check[<?= $habitate.$bill_id ?>][]" id="check<?php echo $habitate.$bill_id.$x; ?>" class="chk<?php echo $habitate.$x; ?>" value="<?php echo $habitate.$bill_id."-".$x;?>" onClick="edit_bill_unt('<?=$bill_id?>', '<?=$habitate?>', '<?=$x?>');" checked>
															                <?php echo $x;?>
																		</td>
															            <td>
															                <?php echo $res_dist->distname;?>
															                <input type="hidden" name="distid[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $res_amt_trial->dist;?>">
															            </td>
															            <td>
															                <?php echo $res_block->blockname;?>
															                <input type="hidden" name="blockid[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $res_amt_trial->block;?>">
															            </td>
															            <td>
															                <?php echo $res_gpanchayat->gpname;?>
															                <input type="hidden" name="gpid[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $res_amt_trial->gp;?>">
															            </td>
															            <td>
															                <?php echo $res_village->villagename;?>
															                <input type="hidden" name="vllgid[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $res_amt_trial->village;?>">
															            </td>
															            <td>
															                <?php echo $habitate;?>
															                <input type="hidden" name="habitname[<?= $habitate.$bill_id."-".$x ?>]" value="<?php echo $habitate;?>">
															            </td>
															            <td>-</td>
															            <td>
															                <?= $csvn;?>
															                <input type="hidden" name="total_site[<?= $habitate.$bill_id."-".$x ?>]" value="<?= $csvn;?>" id="qnty<?php echo $habitate.$x;?>">
															                <input type="hidden" name="cnv_unit[<?= $habitate.$bill_id."-".$x ?>]" value="<?= $csvn;?>" id="ciu<?php echo $habitate.$x;?>">
															            </td>
															            <td>
															            	<input type="text" name="bill_unit[<?= $habitate.$bill_id."-".$x ?>]" class="form-control bill_unit bilunt<?= $habitate.$bill_id ?>" id="biu<?= $habitate.$bill_id.$x;?>" onkeyup="calculate_amount_EI( '<?= $bill_id; ?>', '<?= $habitate;?>', '<?= $x ?>'); " onkeypress="return isNumberKey(event);" value="<?php echo $res_amt_trial->total_unit;?>" >

															            	<input type="hidden" class="form-control hide_billunt<?= $habitate.$bill_id;?>" id="hide_billunt<?= $habitate.$bill_id.$x;?>" value="<?= $res_amt_trial->total_unit; ?>">
															            </td>
															            <td>
															                <?php
																			$pending_unit = $csvn - $used_bill_unt;
																			echo $pending_unit;
																			?>
															                <input type="hidden" name="pending_unit[<?= $habitate.$bill_id."-".$x ?>]" id="pnding_unt<?php echo $habitate.$bill_id.$x;?>" value="<?php echo $pending_unit;?>">
															            </td>
															            <td>-</td>
															            <td>-</td>
																	</tr>
			  													</tbody>
			  												</table>
														</div>
													</td>
												</tr>
												<?php

											 	$TRLtot_tax_amnt += $total_basic_trail; 
							                    $TRLtotal_gst_val += $total_GST_trial;
							                    $TRLgrand_total += $grand_total_trial; 
											}
							                $tot_tax_amnt = $WStot_tax_amnt + $TRLtot_tax_amnt;
							                $total_gst_val = $WStotal_gst_val + $TRLtotal_gst_val;
							                $grand_total = $WSgrand_total + $TRLgrand_total;
							                ?>
				 							<tr>
												<th colspan="6" style="text-align:right">TOTAL</th>
												<th class="total_basic">
													<input type="text" id="g_total_basic_<?= $bill_id ?>" class="form-control" name="grand_total_basic[<?= $bill_id ?>]" value="<?= number_format((float)$tot_tax_amnt, 2, '.', ''); ?>" readonly>	
												</th>
												<th class="total_gst">
													<input type="text" id="g_total_gst_<?= $bill_id ?>" class="form-control" name="grand_total_gst[<?= $bill_id ?>]" value="<?= number_format((float)$total_gst_val, 2, '.', ''); ?>" readonly>		
												</th>
												<th colspan="3" class="grand_total">
													<input type="text" id="g_total_amnt_<?= $bill_id ?>" class="form-control" name="grand_total_amnt[<?= $bill_id ?>]" value="<?= number_format((float)$grand_total, 2, '.', ''); ?>" readonly>	
												</th>
											</tr>
											<?php
										}
										?>
										</tbody>
									</table>
								<?php
								}
								?>
							</div>

							<?php
							if ( $ei_invno!='') //for converted EI
							{
								echo "<h4>PI Record</h4>";
								foreach ($billprint_ei_dtl as $key => $PIunique_id) 
								{
									$PIunique_id = $PIunique_id['unique_id'];
								
									$check_billprint = mysqli_query($con,"SELECT * FROM  prj_billprint WHERE unique_id='".$PIunique_id."' ");
									$res_billprnt = mysqli_fetch_object($check_billprint);

									if ( $check_billprint->num_rows>0 ) 
									{	
									    $PI_inv_no = $res_billprnt->inv_no;

										$get_amt_data = mysqli_query($con,"SELECT * FROM  prj_amt_details WHERE unique_id='".$PIunique_id."' ");
										$get_amt_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details WHERE unique_id='".$PIunique_id."' ");

										// $for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$prj_id."' AND sproject_id='".$sbproj_id."' ");
										// $res_mng_tow = mysqli_fetch_object($for_mng_tow);
										?>
										<table class="table table-condensed">
											<thead style="background: #7fffca70;">
											  <tr>
											  	<th>PI INVOICE NO</th>
											    <th>BMS / HABITATE</th>
											    <th>RATE</th>
											    <th>QTY</th>
											    <th>HSN CODE</th>
											    <th>BASIC  CONT</th>
											    <th>GST</th>										    
											    <th>TOTAL BASIC</th>
											    <th>TOTAL GST</th>
											    <th>GRAND TOTAL</th>
											    <th>TYPE</th>
											  </tr>
											</thead>
											<tbody>
												<?php
												if ( $get_amt_data->num_rows>0 || $get_amt_trial->num_rows>0 ) 
												{
													$WStot_tax_amnt = $WStotal_gst_val = $WSgrand_total = 0;

													while ( $res_amt_data = mysqli_fetch_object($get_amt_data) ) 
													{
														if ( $res_amt_data->bill_against == '1' ) 
														{
															$bill_against='Work';

															$bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc FROM  prj_bms_work_mstr WHERE id='".$res_amt_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
															$res_bm_work = mysqli_fetch_object($bm_work);

															$bm_name = $res_bm_work->bms_work;
															$hsn = $res_bm_work->bms_work_ssc;
														}

														if ( $res_amt_data->bill_against == '2' ) 
														{
															$bill_against='Supply';

															$bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc FROM  prj_bms_supply_mstr WHERE id='".$res_amt_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
															$res_bm_supply = mysqli_fetch_object($bm_supply);

															$bm_name = $res_bm_supply->bms_supply;
															$hsn = $res_bm_supply->bms_supply_ssc;
														}

														if ( $res_amt_data->igst != '0' ) //if IGST not null
														{
															$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_data->igst."' "); 
															$res_Igst = mysqli_fetch_object($Igst);

															$gst_slab = $res_Igst->gstslab;
															$gst_intstrate = $res_Igst->intstrate;
														}

														if ( $res_amt_data->cgst != '0' && $res_amt_data->sgst != '0') //if CGST not null
														{
															$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_data->cgst."' "); 
															$res_Cgst = mysqli_fetch_object($Cgst);

															$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_data->sgst."' "); 
															$res_Sgst = mysqli_fetch_object($Sgst);

															$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
															$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
														}

														$basic_raise_id = $res_amt_data->basic_raise_id;

				                                        $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' AND type='".$res_amt_data->bill_against."' ");
				                                        $res_bms_billing = mysqli_fetch_object($prj_bms_billing);

				                                        $basic_per = $res_bms_billing->billing_per;

														$total_basic = ($res_amt_data->rate) * ($res_amt_data->total_unit) * ($basic_per) / 100;
														$total_GST = ($total_basic) * ($gst_intstrate/100);
														$grand_total = $total_basic + $total_GST;

														?>	
													  		<tr>
													  			<td><?= $PI_inv_no ?></td>
															    <td><?= $bm_name ?></td>
															    <td><?= $res_amt_data->rate ?></td>
															    <td><?= $res_amt_data->total_unit ?></td>
															    <td><?= $hsn ?></td>
															    <td><?= $basic_per.'%' ?></td>
															    <td><?= $gst_slab ?></td>												    
															    <td>
															    	<?= $total_basic ?>
															    	<input type="hidden" class="t_basic" value="<?= $total_basic ?>">	
															    </td>
															    <td>
															    	<?= $total_GST ?>
															    	<input type="hidden" class="t_gst" value="<?= $total_GST ?>">		
														    	</td>
															    <td>
															    	<?= $grand_total ?>
															    	<input type="hidden" class="g_total" value="<?= $grand_total ?>">		
														    	</td>
															    <td><?= $bill_against ?></td>
															</tr>
														<?php

				                                        $WStot_tax_amnt += $total_basic; 
				                                        $WStotal_gst_val += $total_GST;
				                                        $WSgrand_total += $grand_total; 
													}

													$TRLtot_tax_amnt = $TRLtotal_gst_val = $TRLgrand_total = 0;

													while ( $res_amt_trial = mysqli_fetch_object($get_amt_trial) ) 
													{
														$hsn = '-';

														if ( $res_amt_trial->igst != '0' ) //if IGST not null
														{
															$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_trial->igst."' "); 
															$res_Igst = mysqli_fetch_object($Igst);

															$gst_slab = $res_Igst->gstslab;
															$gst_intstrate = $res_Igst->intstrate;
														}

														if ( $res_amt_trial->cgst != '0' && $res_amt_trial->sgst != '0') //if CGST not null
														{
															$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_trial->cgst."' "); 
															$res_Cgst = mysqli_fetch_object($Cgst);

															$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_trial->sgst."' "); 
															$res_Sgst = mysqli_fetch_object($Sgst);

															$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
															$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
														}

														$total_basic_trail = ($res_amt_trial->rate) * ($res_amt_trial->total_unit) * ($res_amt_trial->basic_raise_prcnt) / 100;
														$total_GST_trial= ($total_basic_trail) * ($gst_intstrate/100);
														$grand_total_trial = $total_basic_trail + $total_GST_trial;
														?>	
													  		<tr>
													  			<td><?= $PI_inv_no ?></td>
															    <td><?= $res_amt_trial->habitate ?></td>
															    <td><?= $res_amt_trial->rate ?></td>
															    <td><?= $res_amt_trial->total_unit ?></td>
															    <td><?= $hsn ?></td>
															    <td><?= $res_amt_trial->basic_raise_prcnt.'%' ?></td>
															    <td><?= $gst_slab ?></td>
															    <td>
															    	<?= number_format((float)$total_basic_trail, 2, '.', '') ?>
															    	<input type="hidden" class="t_basic" value="<?= number_format((float)$total_basic_trail, 2, '.', '') ?>">		
														    	</td>
															    <td>
															    	<?= number_format((float)$total_GST_trial, 2, '.', '') ?>
															    	<input type="hidden" class="t_gst" value="<?= number_format((float)$total_GST_trial, 2, '.', '') ?>">		
														    	</td>
															    <td>
															    	<?= number_format((float)$grand_total_trial, 2, '.', '') ?>
															    	<input type="hidden" class="g_total" value="<?= number_format((float)$grand_total_trial, 2, '.', '') ?>">		
														    	</td>
															    <td>Trail Run</td>
															</tr>
														<?php
				                                        $TRLtot_tax_amnt += $total_basic_trail; 
				                                        $TRLtotal_gst_val += $total_GST_trial;
				                                        $TRLgrand_total += $grand_total_trial; 
													}

				                                    $tot_tax_amnt = $WStot_tax_amnt + $TRLtot_tax_amnt;
				                                    $total_gst_val = $WStotal_gst_val + $TRLtotal_gst_val;
				                                    $grand_total = $WSgrand_total + $TRLgrand_total;
				                                    $total_grand_PI += $grand_total;
													?>
													<tr>
														<th colspan="7" style="text-align:right">TOTAL</th>
														<th class="total_basic"><?= number_format((float)$tot_tax_amnt, 2, '.', ''); ?></th>
														<th class="total_gst"><?= number_format((float)$total_gst_val, 2, '.', ''); ?></th>
														<th colspan="3" class="grand_total"><?= number_format((float)$grand_total, 2, '.', ''); ?></th>
													</tr>
													<?php
												}
												else
												{
													?>
													<tr class="no_data">
														<td  colspan="12">NO DATA FOUND</td>
													</tr>
													<?php
												}
												?>
											</tbody>
										</table>
									<?php
									}
								}
							}
						}
						?>
					</div> <!-- to show all PI record with detail calculation  -->


					<div class="row">
						<?php 
						if ( $ei_invno!='') //for converted EI
						{
							$PI_EI_diff = (float)$total_grand_PI - (float)$total_grand_EI;
						?>
						<div class="col-lg-3">
							<h5>PI to EI Diffrence: </h5>
							<input class="form-control" type="text" value="<?= number_format($PI_EI_diff,2) ?>" name="" readonly>
						</div>
						<?php 
						}
						?>
						<div class="col-lg-9">
							<input type="submit" name="EI_update" id="EI_update" value="EI UPDATE" class="btn btn-success mr-2" style="float:right;">
						</div>
					</div> 
				</form>

			</div>

		</div><!-- page-wrapper end -->
		
		<?php require_once('../footer.php'); ?>

	</div><!-- wrapper end -->

	<script type="text/javascript">

		var getUrlParameter = function getUrlParameter(sParam) {
	    var sPageURL = window.location.search.substring(1),
	        sURLVariables = sPageURL.split('&'),
	        sParameterName,
	        i;

	    for (i = 0; i < sURLVariables.length; i++) {
	        sParameterName = sURLVariables[i].split('=');

	        if (sParameterName[0] === sParam) {
	            return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
	        }
	    }
	    // return false;
	    return '';
		}

		var parameter_id = getUrlParameter('edit_id'); //biil_print primary id
		var EI_inv_edit = getUrlParameter('EI_inv');

		function isNumberKey(evt)
		{
			var charCode = (evt.which) ? evt.which : evt.keyCode;
			if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;

			return true;
		}
	</script>

	<script type="text/javascript">
		function calc_reverse_amt(bill_id)
		{
			let EI_amt = $('#EI_amt'+bill_id).val();
			let rcvd_amt = $('#rcvd_amt'+bill_id).val();
			let deduct_amt = $('#deduct_amt'+bill_id).val();

			let reversed_amt = parseFloat(EI_amt) - ( parseFloat(rcvd_amt) + parseFloat(deduct_amt) );
			// alert(reversed_amt);
			$('#reverse_amt'+bill_id).val(reversed_amt.toFixed(2));
		}

    	function calculate_amount_EI( bill_id, bm_name, z )
		{
			// alert(bms_id+' '+bill_id+' '+bm_name);
			let bmname = $('#'+bm_name).text(),
	    		rate = $('#rate_'+bm_name+bill_id).val(),
	    		basic_req = $('#basic_req_'+bm_name+bill_id).val(),
	    		basic_prcnt = $('#basic_prcnt_'+bm_name+bill_id).val(),
	    		gst_slab = $('#gst_slab_'+bm_name+bill_id).text(),	    		
	    		gst_intrest = $('#gst_intrest_'+bm_name+bill_id).val();

	    	var unt = $('#biu'+bm_name+bill_id+z).val();
	    	var hide_billunt = $('#hide_billunt'+bm_name+bill_id+z).val();
			var pndg = $('#pnding_unt'+bm_name+bill_id+z).val();
			var conv_qnty = $('#ciu'+bm_name+bill_id+z).val();

		   	let calc_unt = parseInt(hide_billunt) + parseInt(pndg);
		   	// console.log(calc_unt);

	    	var total_unit = tax_amnt = gst_data = tot_amount = 0;

			if( parseInt(unt) > parseInt(conv_qnty) || parseInt(unt) > parseInt(calc_unt) )
	    	{
	    		alert("Unit Cannot be Greater than Conversion quantity");
	    		$('#biu'+bm_name+bill_id+z).val(hide_billunt);
	    	}

	    	$(".bilunt"+bm_name+bill_id).each(function(){
				if ( $(this).val()!="" ) 	
				{
					//console.log($(this).val());
					var sum = $(this).val();
					total_unit += parseInt(sum);
				}

				// console.log(total_unit);

			});

			tax_amnt = total_unit * rate * (basic_prcnt/100);
			gst_val = tax_amnt * (gst_intrest / 100);
			tot_amount = parseFloat(tax_amnt) + parseFloat(gst_val);

			$('#raised_qty_'+bm_name+bill_id).val(total_unit);
			$('#tot_basic_'+bm_name+bill_id).val(tax_amnt.toFixed(2));
			$('#tot_gst_'+bm_name+bill_id).val(gst_val.toFixed(2));
			$('#g_total_'+bm_name+bill_id).val(tot_amount.toFixed(2));

			let total_tax_amnt = total_gst = grand_total_amnt = 0;
	    	$(".tot_basic_"+bill_id).each(function(){
				if ( $(this).val()!="" ) 	
				{
					// console.log($(this).val());
					var sum_basic = $(this).val();
					total_tax_amnt += parseInt(sum_basic);
				}
			});

	    	$(".tot_gst_"+bill_id).each(function(){
				if ( $(this).val()!="" ) 	
				{
					// console.log($(this).val());
					var sum_gst = $(this).val();
					total_gst += parseFloat(sum_gst);
				}
			});

	    	$(".g_total_"+bill_id).each(function(){
				if ( $(this).val()!="" ) 	
				{
					// console.log($(this).val());
					var sum_grand_total = $(this).val();
					grand_total_amnt += parseFloat(sum_grand_total);
				}
			});

	    	if( EI_inv_edit=='' )
	    	{
	    		$('.total_basic #g_total_basic_'+bill_id).val(total_tax_amnt.toFixed(2));
		    	$('.total_gst #g_total_gst_'+bill_id).val(total_gst.toFixed(2));
		    	$('.grand_total #g_total_amnt_'+bill_id).val(grand_total_amnt.toFixed(2));
	    	}
	    	else
	    	{
		    	$('#demo'+bill_id+' .total_basic #g_total_basic_'+bill_id).val(total_tax_amnt.toFixed(2));
		    	$('#demo'+bill_id+' .total_gst #g_total_gst_'+bill_id).val(total_gst.toFixed(2));
		    	$('#demo'+bill_id+' .grand_total #g_total_amnt_'+bill_id).val(grand_total_amnt.toFixed(2));
	    	}
		}


		$('#EI_update').on('click',function(){

			let err = 0;
			var checked = $(".EI_check:checked").length > 0;
	    	if (!checked ) 
			{
				err += 1;
				alert("Please check at least one checkbox");
			}

			$('.EI_check:checked').each(function() {
				let check_id = this.value;
				let rcvd_amt = $('#rcvd_amt'+check_id).val(),
					deduct_amt = $('#deduct_amt'+check_id).val(),
					g_total_amnt = $('#g_total_amnt_'+check_id).val();

				let total_amt = parseFloat(rcvd_amt) + parseFloat(deduct_amt);

				if ( total_amt!=g_total_amnt && EI_inv_edit!='') 
				{
					err += 1;
					alert("Please ensure that RECEIVED + DEDUCTION = GRAND TOTAL");
					$('#rcvd_amt'+check_id).css("border","1px solid red");
					$('#deduct_amt'+check_id).css("border","1px solid red");
					$('#g_total_amnt_'+check_id).css("border","1px solid red");
				}
				else
				{
					$('#rcvd_amt'+check_id).css("border","1px solid green");
					$('#deduct_amt'+check_id).css("border","1px solid green");
					$('#g_total_amnt_'+check_id).css("border","1px solid green");
				}

			});

		  	if(err > 0)
		  	{
		    	return false; 
		  	}

		})

	</script>

	<style type="text/css">
		table .no_data
		{
		    color: red;
		    text-align: center;
		    font-weight: bold;
		    letter-spacing: 1px;
		}

		table .update_BM
		{
			color: black;
			font-weight: bold;
			float: right;
		}

		table .detail_BM
		{
			width: 10%;
		}
	</style>

	<!-- Metis Menu Plugin JavaScript -->
	<script src="../js/metisMenu.min.js"></script>

	<!-- Custom Theme JavaScript -->
	<script src="../js/startmin.js"></script>

</body>
</html>
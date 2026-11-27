<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if( $_POST['client_val']!='' && $_POST['project_id']!='' && $_POST['subprj_id']!='' && $_POST['billing_from']!='' && $_POST['edit_id']!='')
{
	$client_id = $_POST['client_val'];
	$prj_id = $_POST['project_id'];
	$sbproj_id = $_POST['subprj_id'];
	$billing_from = $_POST['billing_from'];
	$edit_id = $_POST['edit_id'];

	$client_text = $_POST['client_text']; $i=0;

	$result = mysqli_query($con,"SELECT * FROM prj_billprint WHERE client_id = '".$client_id."' AND project_id = '".$prj_id."' AND sp_id = '".$sbproj_id."' AND billing_from = '".$billing_from."' AND inv_no != '' AND approve_status='7' AND pi_type='1'");
	
	if ( $result->num_rows > 0 ) 
	{
		while (	$fetch_query = mysqli_fetch_object($result)	) 
		{
			$i++;
			
			$PIunique_id = $fetch_query->unique_id;
			$bill_id = $fetch_query->id;
			$prj_id = $fetch_query->project_id;
			$subprj_id = $fetch_query->sp_id;
			$invoice_no = $fetch_query->inv_no;

			$project = mysqli_query($con, "SELECT * FROM `prj_project` WHERE id='".$prj_id."' ");
			$res_project = mysqli_fetch_object($project);

			$sub_project = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE id='".$subprj_id."' ");
			$res_subproject = mysqli_fetch_object($sub_project);
			
			$prj_name= ($res_project->pname != '') ? $res_project->pname : 'NA';
			$subprj_name= ($res_subproject->spname != '') ? $res_subproject->spname : 'NA';
			
			$result_ei_dtl1 = mysqli_query($con,"SELECT id,EI_inv_no FROM prj_billprint_ei_dtl WHERE unique_id = '".$PIunique_id."'");

			if($result_ei_dtl1->num_rows==0){
				$sql_WSPI_amount = mysqli_query($con,"SELECT SUM( amount ) AS WSPI_amount,SUM(total_unit) AS WSPI_unit FROM `prj_amt_details_per` WHERE unique_id = '".$PIunique_id."' ");

				if($sql_WSPI_amount->num_rows){
					$res_WSPI_amount = mysqli_fetch_object($sql_WSPI_amount);
					$WS_PIamnt = ($res_WSPI_amount->WSPI_amount !='') ? $res_WSPI_amount->WSPI_amount : 0;
					$WS_PIunit = ($res_WSPI_amount->WSPI_unit !='') ? $res_WSPI_amount->WSPI_unit : 0;
				}else{
					$WS_PIamnt =0;
					$WS_PIunit =0;
				}
				

				$sql_trlPI_amount = mysqli_query($con,"SELECT SUM( amount ) AS trailPI_amount,SUM(total_unit) AS trailPI_unit FROM `prj_amt_trial_details_per` WHERE unique_id = '".$PIunique_id."' ");

				if($sql_trlPI_amount->num_rows){
					$res_trlPI_amount = mysqli_fetch_object($sql_trlPI_amount);	
					$trl_PIamnt = ($res_trlPI_amount->trailPI_amount !='') ? $res_trlPI_amount->trailPI_amount : 0;
					$trl_PIunit = ($res_trlPI_amount->trailPI_unit !='') ? $res_trlPI_amount->trailPI_unit : 0;
				}else{
					$trl_PIamnt = 0;
					$trl_PIunit = 0;
				}

				$total_PIamont = $WS_PIamnt + $trl_PIamnt;
				$total_PIunit = $WS_PIunit + $trl_PIunit;

				
			}else{
				$result_ei = mysqli_query($con,"SELECT id,EI_inv_no FROM prj_billprint_ei WHERE id = '".$edit_id."'");
            	$fetch_query_ei = mysqli_fetch_object($result_ei);
				
				$sql_WSEI_amount = mysqli_query($con,"SELECT SUM( amount ) AS WSEI_amount,SUM(total_unit) AS WSEI_unit FROM `prj_amt_details_ei` WHERE unique_id = '".$PIunique_id."' ");

				if($sql_WSEI_amount->num_rows){
					$res_WSEI_amount = mysqli_fetch_object($sql_WSEI_amount);
					$WS_EIamnt = ($res_WSEI_amount->WSEI_amount !='') ? $res_WSEI_amount->WSEI_amount : 0;
					$WS_EIunit = ($res_WSEI_amount->WSEI_unit !='') ? $res_WSEI_amount->WSEI_unit : 0;
				}else{
					$WS_EIamnt = 0;
					$WS_EIunit = 0;	
				}

				$sql_trlEI_amount = mysqli_query($con,"SELECT SUM( amount ) AS trailEI_amount,SUM(total_unit) AS trailEI_unit FROM `prj_amt_trial_details_ei` WHERE unique_id = '".$PIunique_id."' ");

				if($sql_trlEI_amount->num_rows){
					$res_trlEI_amount = mysqli_fetch_object($sql_trlEI_amount);	
					$trl_EIamnt = ($res_trlEI_amount->trailEI_amount !='') ? $res_trlEI_amount->trailEI_amount : 0;
					$trl_EIunit = ($res_trlEI_amount->trailEI_unit !='') ? $res_trlEI_amount->trailEI_unit : 0;
				}else{
					$trl_EIamnt = 0;
					$trl_EIunit = 0;
				}

				$total_PIamont = $WS_EIamnt + $trl_EIamnt;
				$total_PIunit = $WS_EIunit + $trl_EIunit;
			}
			if($total_PIunit!=0){

				$result_ei_dtl_amt = mysqli_query($con,"SELECT unique_id, SUM(EI_rcvd_amt) AS tot_EI_rcvd_amt , SUM(EI_deduct_amt) AS tot_EI_deduct_amt FROM prj_billprint_ei_dtl WHERE EI_inv_no = '".$fetch_query_ei->EI_inv_no."' AND unique_id='".$PIunique_id."'");

				if($result_ei_dtl_amt->num_rows>0){
					$fetch_ei_dtl_amt = mysqli_fetch_object($result_ei_dtl_amt);
					$tot_EI_rcvd_amt = $fetch_ei_dtl_amt->tot_EI_rcvd_amt;
					$tot_EI_deduct_amt = $fetch_ei_dtl_amt->tot_EI_deduct_amt;
					$ei_unique_id = $fetch_ei_dtl_amt->unique_id;
				}else{
					$tot_EI_rcvd_amt = 0;
					$tot_EI_deduct_amt = 0;
					$ei_unique_id = "";
				}
		  	?>
		  	<tr id="client_det_<?=$bill_id?>">
			  	<td> 
                    <label class="checkbox-inline">
                    <?php if($result_ei_dtl1->num_rows==0){?>
						<input type="checkbox" class="PI_check" id="PI_check_<?= $bill_id ?>" name="PI_check[bill_id_<?= $bill_id ?>]" value="<?= $bill_id ?>" /><?= $i; ?>
                    <?php }else{?>
                        <input type="checkbox" class="PI_check" id="PI_check_<?= $bill_id ?>" name="PI_check[bill_id_<?= $bill_id ?>]" value="<?= $bill_id ?>" checked/><?= $i; ?>
                    <?php }?>
                    </label> 
                </td>
		  		<td><?= $prj_name; ?></td>
		  		<td><?= $subprj_name; ?></td>
		  		<td><?= $invoice_no ?></td>
		  		<td><?= date('d-m-Y',strtotime($fetch_query->invoice_date)); ?></td>
		  		<td>
					<input type="text" class="form-control" name="PI_amt[<?= $bill_id ?>]" id="PI_amt<?=$bill_id?>" value="<?= number_format((float)$total_PIamont, 2, '.', ''); ?>" readonly>
				</td>

		  		<input type="hidden" class="form-control" name="WS_PIamnt[<?= $bill_id ?>]" id="WS_PIamnt<?=$bill_id?>" value="<?= $WS_PIamnt; ?>" readonly>

		  		<input type="hidden" class="form-control" name="trl_PIamnt[<?= $bill_id ?>]" id="trl_PIamnt<?=$bill_id?>" value="<?= $trl_PIamnt; ?>" readonly>

		  		<td><input type="text" class="form-control" name="rcvd_amt[<?= $bill_id ?>]" id="rcvd_amt<?=$bill_id?>" value="<?php echo $tot_EI_rcvd_amt;?>" onkeyup="calc_reverse_amt(<?=$bill_id?>);" autocomplete="off"></td>
		  		<td><input type="text" class="form-control" name="deduct_amt[<?= $bill_id ?>]" id="deduct_amt<?=$bill_id?>" value="<?php echo $tot_EI_deduct_amt;?>" onkeyup="calc_reverse_amt(<?=$bill_id?>);"  autocomplete="off"></td>
		  		<td><input type="text" class="form-control" name="reverse_amt[<?= $bill_id ?>]" id="reverse_amt<?=$bill_id?>" value="<?php $rvrs_amt = $total_PIamont-($tot_EI_deduct_amt+$tot_EI_rcvd_amt); echo $rvrs_amt;?>" readonly></td>
		  		<td>
		  			<button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo<?=$bill_id?>" onClick="validation_demo('<?=$bill_id?>');"><i class="fa fa-info-circle" aria-hidden="true"></i></button>
		  		</td>
		  	</tr>

		  	<tr id="demo<?=$bill_id?>" class="collapse">
		  		<td colspan="12" >
		  			<div class="table-responsive" id="table_mapping<?=$bill_id?>">
		  				<?php 
	  					$get_amt_data = mysqli_query($con,"SELECT id,igst,bms_desc,cgst,sgst,basic_raise_id,basic_percent,rate,total_unit,bill_against FROM  prj_amt_details_per WHERE unique_id='".$PIunique_id."'");
						$get_amt_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_per WHERE unique_id='".$PIunique_id."'");

						$for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$prj_id."' AND sproject_id='".$subprj_id."' ");
						$res_mng_tow = mysqli_fetch_object($for_mng_tow);
		  				?>
	  					<table class="table table-condensed">
							<thead style="background: #7fffca70;">
							  <tr>
							    <th>Description</th>
							    <th>RATE</th>
							    <th>QTY</th>
							    <th>BASIC  CONT</th>
							    <th>GST</th>
							    <th>TOTAL BASIC</th>
							    <th>TOTAL GST</th>
							    <th>GRAND TOTAL</th>
							    <th>TYPE</th>
							    <th>ACTION</th>
							  </tr>
							</thead>
							<tbody id="tbody<?= $PIunique_id ?>">
								<?php
								if ( $get_amt_data->num_rows>0 || $get_amt_trial->num_rows>0 ) {
								$WStot_tax_amnt = $WStotal_gst_val = $WSgrand_total = 0;

								while ( $res_amt_data = mysqli_fetch_object($get_amt_data) ) {

								$res_amt_id = $res_amt_data->id;

								
								$ei_amt_data = mysqli_query($con,"SELECT id,igst,bms_desc,cgst,sgst,basic_req_prcnt,basic_percent,rate,total_unit,bill_against,pi_amt_id FROM  prj_amt_details_ei WHERE unique_id='".$PIunique_id."' AND pi_amt_id='$res_amt_id' ");

								if($ei_amt_data->num_rows==0){
									
									if ( $res_amt_data->igst != '0' ) { //if IGST not null										
										$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_data->igst."' "); 
										$res_Igst = mysqli_fetch_object($Igst);

										$gst_slab = $res_Igst->gstslab;
										$gst_intstrate = $res_Igst->intstrate;
									}

									if ( $res_amt_data->cgst != '0' && $res_amt_data->sgst != '0') { //if CGST not null										
										$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_data->cgst."' "); 
										$res_Cgst = mysqli_fetch_object($Cgst);

										$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_data->sgst."' "); 
										$res_Sgst = mysqli_fetch_object($Sgst);

										$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
										$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
									}

									$basic_raise_id = $res_amt_data->basic_raise_id;
									if($basic_raise_id!="" && $basic_raise_id!=0){
									$prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' AND type='".$res_amt_data->bill_against."' ");
									$res_bms_billing = mysqli_fetch_object($prj_bms_billing);
						
									$basic_per = $res_bms_billing->billing_per;
									}else{
									$basic_per = $res_amt_data->basic_percent;
									}

									$total_basic = ($res_amt_data->rate) * ($res_amt_data->total_unit) ;
									$total_GST = ($total_basic) * ($gst_intstrate/100);
									$grand_total = $total_basic + $total_GST;

									$raised_unit=$res_amt_data->total_unit;
									$ei_raised_unit=0;
									$bill_agnst=$res_amt_data->bill_against;
								}else{
									$fetch_ei_amt_data=mysqli_fetch_object($ei_amt_data);
									if ( $fetch_ei_amt_data->igst != '0' ) { //if IGST not null										
										$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$fetch_ei_amt_data->igst."' "); 
										$res_Igst = mysqli_fetch_object($Igst);

										$gst_slab = $res_Igst->gstslab;
										$gst_intstrate = $res_Igst->intstrate;
									}

									if ( $fetch_ei_amt_data->cgst != '0' && $fetch_ei_amt_data->sgst != '0') { //if CGST not null										
										$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$fetch_ei_amt_data->cgst."' "); 
										$res_Cgst = mysqli_fetch_object($Cgst);

										$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$fetch_ei_amt_data->sgst."' "); 
										$res_Sgst = mysqli_fetch_object($Sgst);

										$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
										$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
									}

									$basic_req_prcnt = $fetch_ei_amt_data->basic_req_prcnt;
									if($basic_req_prcnt!="" && $basic_req_prcnt!=0){
									$prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_req_prcnt."' AND type='".$fetch_ei_amt_data->bill_against."' ");
									$res_bms_billing = mysqli_fetch_object($prj_bms_billing);
						
									$basic_per = $res_bms_billing->billing_per;
									}else{
									$basic_per = $fetch_ei_amt_data->basic_percent;
									}

									$total_basic = ($fetch_ei_amt_data->rate) * ($fetch_ei_amt_data->total_unit) ;
									$total_GST = ($total_basic) * ($gst_intstrate/100);
									$grand_total = $total_basic + $total_GST;

									$raised_unit=$fetch_ei_amt_data->total_unit;
									$ei_raised_unit=$fetch_ei_amt_data->total_unit;
									$bill_agnst=$fetch_ei_amt_data->bill_against;
								}
								?>	
								<tr class="<?php echo  "bill_".$bill_id."_".$res_amt_id ?>">
									<td id="<?= $bm_name ?>">
										<?= $res_amt_data->bms_desc;?>
										<input type="hidden" name="res_amt_id_<?= $bill_id ?>[]" value="<?= $res_amt_id ?>">
										<input type="hidden" name="bms_desc_<?= $bill_id."_".$res_amt_id ?>" value="<?= $res_amt_data->bms_desc ?>">
									</td>
									<td>
										<input type="text" class="form-control" name="rate_<?= $bill_id."_".$res_amt_id ?>" id="rate_<?= $bill_id."_".$res_amt_id ?>" value="<?= $res_amt_data->rate ?>" readonly>	
									</td>
									<td>
										<input type="text" class="form-control" name="raised_qty_<?= $bill_id."_".$res_amt_id ?>" id="raised_qty_<?= $bill_id."_".$res_amt_id ?>" value="<?= $raised_unit;?>" readonly>
									</td>
									<td>
										<?= $basic_per.'%' ?>
										<input type="hidden" id="basic_req_<?= $bill_id."_".$res_amt_id ?>" name="basic_req_<?= $bill_id."_".$res_amt_id ?>" value="<?= $basic_per ?>">	
									</td>
									<td id="gst_slab_<?= $bill_id."_".$res_amt_id ?>">
										<?= $gst_slab ?>
										<input type="hidden" name="Igst_<?= $bill_id."_".$res_amt_id ?>" value="<?= $res_amt_data->igst ?>">	
										<input type="hidden" name="Cgst_<?= $bill_id."_".$res_amt_id ?>" value="<?= $res_amt_data->cgst ?>">	
										<input type="hidden" name="Sgst_<?= $bill_id."_".$res_amt_id ?>" value="<?= $res_amt_data->sgst ?>">
										<input type="hidden" id="gst_intrest_<?= $bill_id."_".$res_amt_id ?>" name="" value="<?= $gst_intstrate ?>">	
									</td>
									<td>
										<input type="text" class="form-control tot_basic_<?= $bill_id ?>" name="tot_basic_<?= $bill_id."_".$res_amt_id ?>" id="tot_basic_<?= $bill_id."_".$res_amt_id ?>" value="<?= number_format((float)$total_basic, 2, '.', '') ?>" readonly>
									</td>
									<td>
										<input type="text" class="form-control tot_gst_<?= $bill_id ?>" name="tot_gst_<?= $bill_id."_".$res_amt_id ?>" id="tot_gst_<?= $bill_id."_".$res_amt_id ?>" value="<?= number_format((float)$total_GST, 2, '.', '') ?>" readonly>
									</td>
									<td>
										<input type="text" class="form-control g_total_<?= $bill_id ?>" name="g_total_<?= $bill_id."_".$res_amt_id ?>" id="g_total_<?= $bill_id."_".$res_amt_id ?>" value="<?= number_format((float)$grand_total, 2, '.', '') ?>" readonly>
									</td>
									<td>
										<?php if($bill_agnst==1){echo "Work";}else{echo "Supply";} ?>
										<input type="hidden" name="bill_against_<?= $bill_id."_".$res_amt_id ?>" value="<?= $bill_agnst;?>">	
									</td>
									<td class="btn-group btn-group-xs">
										<button type="button" class="btn btn-primary btn-outline btn-xs" data-toggle="collapse" data-target="#BMPI<?= $bill_id."_".$res_amt_id ?>" ><i class="fa fa-pencil" aria-hidden="true"></i></button>

										<button class="btn btn-danger btn-outline btn-xs" id="disable_BM_<?= $bm_name.$bill_id ?>" onclick="remove_PI_record('<?= $bill_id ?>', '<?= $res_amt_id ?>', 'real_rec', event);"><i class="fa fa-trash" aria-hidden="true"></i></button>

										<button class="btn btn-success btn-outline btn-xs" id="undo_BM_<?= $bm_name.$bill_id ?>"  onclick="undo_PI_record('<?= $PIunique_id ?>','<?= $bill_id ?>', '<?= $res_amt_data->bill_against ?>', '<?= $res_amt_data->bms_id ?>', 'real_rec', '<?= $bm_name ?>', event);" style="display:none;"><i class="fa fa-undo" aria-hidden="true"></i></button>
									</td>
								</tr>

								<tr id="BMPI<?php echo $bill_id."_".$res_amt_id ?>" class="collapse BMPI_<?php echo $bm_name.$PIunique_id ?>">
									<td colspan="12" >
										<div class="table-responsive">
											<table class="table" style="background: #f1f4f9;">
												<thead>
													<tr>
														<th>SLNO</th>
														<th>DESCRIPTION</th>
														<th>BILL UNIT</th>
														<th>PI UNIT PENDING</th>
													</tr>
												</thead>
												<tbody>
												<?php 
												$bms_id = $res_amt_data->bms_id;														

												if ($res_amt_data->bill_against == '1' || $res_amt_data->bill_against == '2' ) {
													$sql = mysqli_query($con,"SELECT pbr.id,pbr.bill_against,pbr.total_unit,pbr.bms_desc, bp.project_id, bp.sp_id
																FROM prj_amt_details_per AS pbr
																LEFT JOIN prj_billprint AS bp ON  pbr.unique_id = bp.unique_id
																WHERE pbr.unique_id='".$PIunique_id."' AND pbr.bill_against='".$res_amt_data->bill_against."' AND pbr.id='".$res_amt_id."'");
												}

												$z = 0;
												if($sql->num_rows > 0) {
													while ( $fetch_sql = mysqli_fetch_object($sql) ) { 											
														$z++;
														$pbr_id = $fetch_sql->id;

														if ($res_amt_data->bill_against=='1' || $res_amt_data->bill_against=='2') {	
															if($fetch_sql->total_unit!=0){
															?>
															<tr>
																<td>
																	<input type="checkbox" name="check_<?= $bill_id."_".$res_amt_id ?>[]" id="check<?= $bill_id."_".$res_amt_id."_".$pbr_id ?>"  value="<?php echo $pbr_id?>" onClick="edit_bill_unt('<?=$bill_id?>', '<?=$res_amt_id?>', '<?=$pbr_id?>', '<?= $bm_name ?>');" checked>
																	<?php echo $z;?>
																	<input type="hidden" name="pbr_id_<?= $bill_id."_".$res_amt_id."_".$pbr_id ?>" value="<?php echo $pbr_id;?>">
																</td>
																
																<td style="width:500px">
																	<?php echo $fetch_sql->bms_desc;?>
																	<input type="hidden" name="bms_id_<?= $bill_id."_".$res_amt_id."_".$pbr_id ?>" value="<?php echo $fetch_sql->bms_desc;?>">
																</td>
																<td>
																	<input type="text" name="bill_unit_<?= $bill_id."_".$res_amt_id."_".$pbr_id ?>" class="form-control bill_unit bilunt_<?= $bill_id."_".$res_amt_id ?>" id="biu_<?= $bill_id."_".$res_amt_id."_".$pbr_id;?>" onkeyup="calculate_amount_PI( <?= $bill_id ?>, <?= $res_amt_id ?>, <?= $pbr_id ?>); " value="<?php echo $raised_unit;?>" style="width:200px">

																	<input type="hidden" class="form-control hide_billunt<?= $bms_id;?>" id="hide_billunt_<?= $bill_id."_".$res_amt_id."_".$pbr_id ?>" value="<?= $raised_unit; ?>">			            	
																</td>
																<td>
																	<?php
																	$pending_unit = $fetch_sql->total_unit+$ei_raised_unit;
																	echo $pending_unit;
																	?>
																	<input type="hidden" name="a_pending_unit_<?= $bill_id."_".$res_amt_id?>" id="pnding_unt_<?= $bill_id."_".$res_amt_id."_".$pbr_id ?>" value="<?php echo $pending_unit;?>">
																</td>
															</tr>
															<?php
															}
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
								while ( $res_amt_trial = mysqli_fetch_object($get_amt_trial) ) {
								$hsn = '-';
								$bill_against = '3';
								
								$res_amt_trl_id = $res_amt_trial->id;

								$ei_trial_data = mysqli_query($con,"SELECT id,igst,trial_desc,cgst,sgst,basic_req_prcnt,rate,total_unit,pi_amt_id FROM  prj_amt_trial_details_ei WHERE unique_id='".$PIunique_id."' AND pi_amt_id='$res_amt_trl_id' ");

								if($ei_trial_data->num_rows==0){
									if ( $res_amt_trial->igst != '0' ) { //if IGST not null
									
										$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_amt_trial->igst."' "); 
										$res_Igst = mysqli_fetch_object($Igst);

										$gst_slab = $res_Igst->gstslab;
										$gst_intstrate = $res_Igst->intstrate;
									}

									if ( $res_amt_trial->cgst != '0' && $res_amt_trial->sgst != '0') { //if CGST not null
									
										$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_amt_trial->cgst."' "); 
										$res_Cgst = mysqli_fetch_object($Cgst);

										$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_amt_trial->sgst."' "); 
										$res_Sgst = mysqli_fetch_object($Sgst);

										$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
										$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
									}

									$total_basic_trail = ($res_amt_trial->rate) * ($res_amt_trial->total_unit) ;
									$total_GST_trial= ($total_basic_trail) * ($gst_intstrate/100);
									$grand_total_trial = $total_basic_trail + $total_GST_trial;

									$raised_unit_trial=$res_amt_trial->total_unit;
									$ei_raised_unit_trial=0;
								}else{
									$fetch_ei_trial_data=mysqli_fetch_object($ei_trial_data);

									if ( $fetch_ei_trial_data->igst != '0' ) { //if IGST not null
									
										$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$fetch_ei_trial_data->igst."' "); 
										$res_Igst = mysqli_fetch_object($Igst);

										$gst_slab = $res_Igst->gstslab;
										$gst_intstrate = $res_Igst->intstrate;
									}

									if ( $fetch_ei_trial_data->cgst != '0' && $fetch_ei_trial_data->sgst != '0') { //if CGST not null
									
										$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$fetch_ei_trial_data->cgst."' "); 
										$res_Cgst = mysqli_fetch_object($Cgst);

										$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$fetch_ei_trial_data->sgst."' "); 
										$res_Sgst = mysqli_fetch_object($Sgst);

										$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
										$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
									}

									$total_basic_trail = ($fetch_ei_trial_data->rate) * ($fetch_ei_trial_data->total_unit) ;
									$total_GST_trial= ($total_basic_trail) * ($gst_intstrate/100);
									$grand_total_trial = $total_basic_trail + $total_GST_trial;

									$raised_unit_trial=$fetch_ei_trial_data->total_unit;
									$ei_raised_unit_trial=$fetch_ei_trial_data->total_unit;
								}

								$x++; 
								?>	
								<tr id="trl_bill_<?php echo $bill_id."_".$res_amt_trl_id ?>">
									<td>
										<?= $res_amt_trial->trial_desc; ?>
										<input type="hidden" name="amt_trl_id_<?= $bill_id ?>[]" value="<?= $res_amt_trl_id ?>">
									</td>
									<td>
										<input type="text" class="form-control" name="rate_<?= $bill_id."_".$res_amt_trl_id ?>" id="rate_<?php echo $bill_id."_".$res_amt_trl_id ?>" value="<?= $res_amt_trial->rate ?>" readonly="">
									</td>
									<td>
										<input type="text" class="form-control" name="raised_qty_<?= $bill_id."_".$res_amt_trl_id ?>" id="raised_qty_<?php echo $bill_id."_".$res_amt_trl_id ?>" value="<?= $raised_unit_trial?>" readonly="">
									</td>
									<td>
										<?= $res_amt_trial->basic_raise_prcnt.'%' ?>
										<input type="hidden" id="basic_req_<?= $bill_id."_".$res_amt_trl_id ?>" name="basic_req_<?= $bill_id."_".$res_amt_trl_id ?>" value="<?= $res_amt_trial->basic_raise_prcnt ?>">
									</td>
									<td>
										<?= $gst_slab ?>
										<input type="hidden" name="Igst_<?= $bill_id."_".$res_amt_trl_id ?>" value="<?= $res_amt_trial->igst ?>">
										<input type="hidden" name="Cgst_<?= $bill_id."_".$res_amt_trl_id ?>" value="<?= $res_amt_trial->cgst ?>">
										<input type="hidden" name="Sgst_<?= $bill_id."_".$res_amt_trl_id ?>" value="<?= $res_amt_trial->sgst ?>">
										<input type="hidden" id="gst_intrest_<?php echo $bill_id."_".$res_amt_trl_id ?>" name="" value="<?= $gst_intstrate ?>">	
									</td>
									<td>
										<input type="text" class="form-control tot_basic_<?= $bill_id ?>" name="tot_basic_<?= $bill_id."_".$res_amt_trl_id ?>" id="tot_basic_<?php echo $bill_id."_".$res_amt_trl_id ?>" value="<?= number_format((float)$total_basic_trail, 2, '.', '') ?>" readonly="">
									</td>
									<td>
										<input type="text" class="form-control tot_gst_<?= $bill_id ?>" name="tot_gst_<?= $bill_id."_".$res_amt_trl_id ?>" id="tot_gst_<?php echo $bill_id."_".$res_amt_trl_id ?>" value="<?= number_format((float)$total_GST_trial, 2, '.', '') ?>" readonly="">
									</td>
									<td>
										<input type="text" class="form-control g_total_<?= $bill_id ?>" name="g_total_<?= $bill_id."_".$res_amt_trl_id ?>" id="g_total_<?php echo $bill_id."_".$res_amt_trl_id ?>" value="<?= number_format((float)$grand_total_trial, 2, '.', '') ?>" readonly="">
									</td>
									<td>
										Trail Run
										<input type="hidden" name="bill_against_<?= $bill_id."_".$res_amt_trl_id ?>" value="<?= $bill_against ?>">
									</td>
									<td class="btn-group btn-group-xs">
										<button type="button" class="btn btn-primary btn-outline btn-xs" data-toggle="collapse" data-target="#TrialPI<?php echo $bill_id."_".$res_amt_trl_id?>" ><i class="fa fa-pencil" aria-hidden="true"></i></button>

										<button class="btn btn-danger btn-outline btn-xs" onclick="remove_PI_record('<?= $bill_id ?>', '<?= $res_amt_trl_id ?>', 'real_rec', event);"><i class="fa fa-trash" aria-hidden="true"></i></button>
									</td>
								</tr>

								<tr id="TrialPI<?php echo $bill_id."_".$res_amt_trl_id ?>" class="collapse">
									<td colspan="12" >
										<div class="table-responsive">
											<table class="table" style="background: #f1f4f9;">
												<thead>
													<tr>
														<th>SLNO</th>
														<th>DESCRIPTION</th>
														<th >BILL UNIT</th>
														<th>PI UNIT PENDING</th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td>
															<input type="checkbox" name="check_<?= $bill_id."_".$res_amt_trl_id ?>[]" id="check<?= $bill_id."_".$res_amt_trl_id ?>" value="<?php echo $res_amt_trl_id ;?>" onClick="edit_bill_unt('<?=$bill_id?>', '<?=$res_amt_trl_id?>');" checked>
															<?php echo $x;?>

															<input type="hidden" name="trial_desc_<?= $bill_id."_".$res_amt_trl_id?>" value="<?php echo $res_amt_trial->trial_desc;?>">

															<input type="hidden" name="trial_id_<?= $bill_id."_".$res_amt_trl_id?>" value="<?php echo $res_amt_trl_id;?>">
														</td>
														<td style="width:500px">
															<?= $res_amt_trial->trial_desc;?>
														</td>
														<td>
															<input type="text" name="bill_unit_<?= $bill_id."_".$res_amt_trl_id?>" class="form-control bill_unit bilunt_<?= $bill_id."_".$res_amt_trl_id ?>" id="biu_<?php $bill_id."_".$res_amt_trl_id ?>" onkeyup="calculate_amount_PI( <?= $bill_id ?>, <?= $res_amt_trl_id ?>, '<?= $res_amt_trl_id ?>'); " value="<?php echo $raised_unit_trial;?>" style="width:200px">

															<input type="hidden" class="form-control hide_billunt<?= $res_amt_trl_id ?>" id="hide_billunt_<?php echo $bill_id."_".$res_amt_trl_id;?>" value="<?= $raised_unit_trial; ?>">
														</td>
														<td>
															<?php
															$pending_unit = $res_amt_trial->total_unit+$ei_raised_unit_trial;
															echo $pending_unit;
															?>
															<input type="hidden" name="t_pending_unit_<?= $bill_id."_".$res_amt_trl_id ?>" id="pnding_unt_<?php echo $bill_id."_".$res_amt_trl_id;?>" value="<?php echo $pending_unit;?>">
														</td>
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
		}
	}
	else
	{
		?>
			<tr>
				<td colspan="10" style="color:red;text-align:center;"><b>NO DATA FOUND</b></td>
			</tr>
		<?php
	}
}

?>

<script type="text/javascript">
	function calc_reverse_amt(bill_id)
	{
		let PI_amt = $('#PI_amt'+bill_id).val();
		let rcvd_amt = $('#rcvd_amt'+bill_id).val();
		let deduct_amt = $('#deduct_amt'+bill_id).val();

		let reversed_amt = parseFloat(PI_amt) - ( parseFloat(rcvd_amt) + parseFloat(deduct_amt) );
		// alert(reversed_amt);
		$('#reverse_amt'+bill_id).val(reversed_amt.toFixed(2));
	}

	function validation_demo(bill_id)
	{
		let error = 0;
		let rcvd_amt = $('#rcvd_amt'+bill_id).val();
		
		if ( !$('#PI_check_'+bill_id).is(":checked") ) 
		{
			error += 1;
			alert('The relevant checkbox is not checked');
		}
		else
		{
			$('#PI_check_'+bill_id).css("border","1px solid green");
		}

		if ( rcvd_amt == 0 || rcvd_amt =='' ) 
		{
			error += 1;
			$('#rcvd_amt'+bill_id).css("border","1px solid red");
		}
		else
		{
			$('#rcvd_amt'+bill_id).css("border","1px solid green");
		}

	  	if(error > 0)
	  	{
	    	return false; 
	  	}
	  	else
	  	{
	  		return true;
	  	}
	}

	/*FOR REMOVE RECORD FROM TEMP & AFTER SUBMIT
	********************************************/
	function remove_PI_record(bill_id, amt_id, type, e) {
		e.preventDefault();

		let str = bill_id+'_'+amt_id;
		$('.bill_'+str+' input').attr('disabled', true);
		$('#BMPI'+str+' :input').attr('disabled', true);
		$('.bill_'+str).css('background', '#dd515157');
		$('#BMPI'+str).css('background', '#dd515157');

		let tot_basic = $('#tot_basic_'+str).val(),
			grand_tot_basic = $('#g_total_basic_'+bill_id).val(),
			tot_gst = $('#tot_gst_'+str).val(),
			grand_tot_gst = $('#g_total_gst_'+bill_id).val(),
			tot_grand = $('#g_total_'+str).val(),
			grand_tot_amnt = $('#g_total_amnt_'+bill_id).val();	
			
		let diff_basic = parseFloat(grand_tot_basic) - parseFloat(tot_basic);
		$('#g_total_basic_'+bill_id).val(diff_basic.toFixed(2));

		let diff_gst = parseFloat(grand_tot_gst) - parseFloat(tot_gst);
		$('#g_total_gst_'+bill_id).val(diff_gst.toFixed(2));

		let diff_grand_tot = parseFloat(grand_tot_amnt) - parseFloat(tot_grand);
		$('#g_total_amnt_'+bill_id).val(diff_grand_tot.toFixed(2));
	}
</script>
<script type="text/javascript">
	

function calculate_amount_PI( bill_id, res_amt_id, pbr_id) {



    		let rate = $('#rate_'+bill_id+'_'+res_amt_id).val(),

    			gst_intrest = $('#gst_intrest_'+bill_id+'_'+res_amt_id).val(),

				basic_req = $('#basic_req_'+bill_id+'_'+res_amt_id).val(),

    			unt = $('#biu_'+bill_id+'_'+res_amt_id+'_'+pbr_id).val(),

    			hide_billunt = $('#hide_billunt_'+bill_id+'_'+res_amt_id+'_'+pbr_id).val(),

    			pndg_unt = $('#pnding_unt_'+bill_id+'_'+res_amt_id+'_'+pbr_id).val();



    		var total_unit = tax_amnt = gst_data = tot_amount = 0;



    		if( parseInt(unt) > parseInt(pndg_unt) ) {

	    		alert("Unit Cannot be Greater than Pending quantity");

	    		$('#biu_'+bill_id+'_'+res_amt_id+'_'+pbr_id).val(hide_billunt);

	    	}



    		$(".bilunt_"+bill_id+"_"+res_amt_id).each(function(){

				if ( $(this).val()!="" ) {

					// console.log($(this).val());

					var sum = $(this).val();

					total_unit += parseInt(sum);

				}

				// console.log(total_unit);

			});



    		if(basic_req!="" && basic_req!=0){
				var total_rete = total_unit * rate ;
				tax_amnt = total_rete * (basic_req/100);
			}else{
				tax_amnt = total_unit * rate ;
			}

    		gst_val = tax_amnt * (gst_intrest / 100);

    		tot_amount = parseFloat(tax_amnt) + parseFloat(gst_val);



			$('#raised_qty_'+bill_id+'_'+res_amt_id).val(total_unit);

			$('#tot_basic_'+bill_id+'_'+res_amt_id).val(tax_amnt.toFixed(2));

			$('#tot_gst_'+bill_id+'_'+res_amt_id).val(gst_val.toFixed(2));

			$('#g_total_'+bill_id+'_'+res_amt_id).val(tot_amount.toFixed(2));

			



			let total_tax_amnt = total_gst = grand_total_amnt = 0;



			$(".tot_basic_"+bill_id).each(function(){



				if ( $(this).val()!="" ) {

					// console.log($(this).val());

					var sum_basic = $(this).val();

					total_tax_amnt += parseInt(sum_basic);

				}

			});



	    	$(".tot_gst_"+bill_id).each(function(){



				if ( $(this).val()!="" ) {

					// console.log($(this).val());

					var sum_gst = $(this).val();

					total_gst += parseFloat(sum_gst);

				}

			});



	    	$(".g_total_"+bill_id).each(function(){



				if ( $(this).val()!="" ) {

					// console.log($(this).val());

					var sum_grand_total = $(this).val();

					grand_total_amnt += parseFloat(sum_grand_total);

				}

			});



			$('#g_total_basic_'+bill_id).val(total_tax_amnt.toFixed(2));

	    	$('#g_total_gst_'+bill_id).val(total_gst.toFixed(2));

	    	$('#g_total_amnt_'+bill_id).val(grand_total_amnt.toFixed(2));

		}
</script>
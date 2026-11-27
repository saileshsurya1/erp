<?php

require_once('../../auth.php');

require_once('../../config.php');

// echo "<pre>"; print_r($_POST); 
$sessionid = $_SESSION['ERP_SESS_ID'];

$project_id = $_POST['prj_id'];
$subproj_id = $_POST['subprj_id'];
$type_temp = $_POST['type_temp'];

$for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$project_id."' AND sproject_id='".$subproj_id."' ");
$res_mng_tow = mysqli_fetch_object($for_mng_tow);

if ( $type_temp=='old_temp' && isset($_POST['bill_frm_id']) ) {

	$bill_from = $_POST['bill_frm_id'];

	$get_wsold_temp= mysqli_query($con,"SELECT * FROM  prj_amt_details_temp WHERE project_id=$project_id AND sub_proj_id=$subproj_id AND billing_from=$bill_from ");
	$get_trlold_temp = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_temp WHERE project_id=$project_id AND sub_proj_id=$subproj_id AND billing_from=$bill_from "); 

	if ( $bill_from!='' && ($get_wsold_temp->num_rows>0 || $get_trlold_temp->num_rows>0) ) { ?>
		<span style="color: red; background: #ffff0052; font-size: 18px;">* Please Delete Old Record..That You have raised for temporary period.</span>
		<table class="table table-bordered">
			<thead style="background: #f0ad4e7d;">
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
			    <th>BILL AGAINST</th>
			    <th>CREATED BY</th>
			    <th>CREATED DATE</th>
			    <th>ACTION</th>
			  </tr>
			</thead>
			<tbody>
				<?php if ( $get_wsold_temp->num_rows>0 || $get_trlold_temp->num_rows>0 ) {

					while ( $res_temp_data = mysqli_fetch_object($get_wsold_temp) ) {

						$basic_raise_id = $res_temp_data->basic_raise_id;
						$creted_by_id = $res_temp_data->created_by;
						$unique_id = $res_temp_data->unique_id;
						$bms_id = $res_temp_data->bms_id;

						$prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' ");
						$res_bms_billing = mysqli_fetch_object($prj_bms_billing);

						$billing_per = $res_bms_billing->billing_per;

						$creted_by_name = mysqli_query($con,"SELECT fullname FROM  mstr_emp WHERE id=$creted_by_id ");
						$res_creted_by = mysqli_fetch_object($creted_by_name);

						if ( $res_temp_data->bill_against == '1' ) {

							$bill_against='Work';

							$bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc FROM  prj_bms_work_mstr WHERE id='".$res_temp_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
							$res_bm_work = mysqli_fetch_object($bm_work);

							$bm_name = $res_bm_work->bms_work;
							$hsn = $res_bm_work->bms_work_ssc;
						}

						if ( $res_temp_data->bill_against == '2' ) {

							$bill_against='Supply';

							$bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc FROM  prj_bms_supply_mstr WHERE id='".$res_temp_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
							$res_bm_supply = mysqli_fetch_object($bm_supply);

							$bm_name = $res_bm_supply->bms_supply;
							$hsn = $res_bm_supply->bms_supply_ssc;
						}

						if ( $res_temp_data->igst != '0' ) { //if IGST not null
						
							$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_temp_data->igst."' "); 
							$res_Igst = mysqli_fetch_object($Igst);

							$gst_slab = $res_Igst->gstslab;
							$gst_intstrate = $res_Igst->intstrate;
						}

						if ( $res_temp_data->cgst != '0' && $res_temp_data->sgst != '0') { //if CGST not null				

							$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_temp_data->cgst."' "); 
							$res_Cgst = mysqli_fetch_object($Cgst);

							$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_temp_data->sgst."' "); 
							$res_Sgst = mysqli_fetch_object($Sgst);

							$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
							$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
						}

						$total_basic = ($res_temp_data->rate) * ($res_temp_data->total_unit) ;
						$total_GST = ($total_basic) * ($gst_intstrate) / 100;
						$grand_total = $total_basic + $total_GST; ?>	
				  		<tr>
						    <td><?= $bm_name ?></td>
						    <td><?= $res_temp_data->rate ?></td>
						    <td><?= $res_temp_data->total_unit ?></td>
						    <td><?= $hsn ?></td>
						    <td><?= $billing_per.'%' ?></td>
						    <td><?= $gst_slab ?></td>
						    <td>
						    	<?= number_format((float)$total_basic, 2, '.', ''); ?>
						    	<input type="hidden" class="t_basic" value="<?= $total_basic ?>">	
						    </td>
						    <td>
						    	<?= number_format((float)$total_GST, 2, '.', ''); ?>
						    	<input type="hidden" class="t_gst" value="<?= $total_GST ?>">		
					    	</td>
						    <td>
						    	<?= number_format((float)$grand_total, 2, '.', ''); ?>
						    	<input type="hidden" class="g_total" value="<?= $grand_total ?>">		
					    	</td>				    	
						    <td><?= $bill_against ?></td>
						    <td><?php echo $res_creted_by->fullname; ?></td>
						    <td><?php echo $res_temp_data->created_date; ?></td>					    
						    <td>
						    	<?php if ( $creted_by_id==$sessionid ) { ?>
						    		<button class="btn btn-danger btn-xs" onclick="remove_record('<?= $unique_id ?>','<?= $res_temp_data->id ?>', '<?= $res_temp_data->bill_against ?>', '<?= $res_temp_data->bms_id ?>', 'old_temp',event);">DELETE</button>
						    	<?php }	?>				    							    	
						    </td>
						</tr>
						<tr id="<?php echo $bm_name; ?>">
							<td colspan="13">
								<table class="table table-condensed"  border='3' style="border-color:#26bf00;">
									<thead style="background: #42bf0024;">
										<tr>										
											<th>DISTRICT</th>
											<th>BLOCK</th>
											<th>GP</th>
											<th>VILLAGE</th>
											<th>HABITAT</th>									
											<th>BILL UNIT</th>
										</tr>
									</thead>
									<tbody>
										<?php $get_bpr_temp= mysqli_query($con,"SELECT * FROM  prj_billprint_request_temp WHERE unique_id=$unique_id AND bms_id=$bms_id ");
											while ( $res_bpr_temp = mysqli_fetch_object($get_bpr_temp) ) { 
												// echo "<pre>"; print_r($res_bpr_temp);

												$get_dist= mysqli_query($con,"SELECT distname FROM prj_district WHERE id=$res_bpr_temp->dist ");
												$res_dist = mysqli_fetch_object($get_dist);

												$get_block= mysqli_query($con,"SELECT blockname FROM prj_block WHERE id=$res_bpr_temp->block ");
												$res_block = mysqli_fetch_object($get_block);

												$get_gp= mysqli_query($con,"SELECT gpname FROM prj_gpanchayat WHERE id=$res_bpr_temp->gp ");
												$res_gp = mysqli_fetch_object($get_gp);

												$get_vlg= mysqli_query($con,"SELECT villagename FROM prj_village WHERE id=$res_bpr_temp->village ");
												$res_vlg = mysqli_fetch_object($get_vlg);
												?>
												<tr>
													<td><?php echo $res_dist->distname ?></td>
													<td><?php echo $res_block->blockname ?></td>
													<td><?php echo $res_gp->gpname ?></td>
													<td><?php echo $res_vlg->villagename ?></td>
													<td><?php echo $res_bpr_temp->habitate ?></td>
													<td><?php echo $res_bpr_temp->bill_unit ?></td>
												</tr>
										<?php } ?>
									</tbody>
								</table>
							</td>
						</tr>
						<?php
					}

					while ( $res_temp_trial = mysqli_fetch_object($get_trlold_temp) ) {

						$hsn = '-';
						$creted_by_id = $res_temp_trial->created_by;
						$unique_id = $res_temp_trial->unique_id;

						$creted_by_name = mysqli_query($con,"SELECT fullname FROM  mstr_emp WHERE id=$creted_by_id ");
						$res_creted_by = mysqli_fetch_object($creted_by_name);

						if ( $res_temp_trial->igst != '0' ) { //if IGST not null				

							$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_temp_trial->igst."' "); 
							$res_Igst = mysqli_fetch_object($Igst);

							$gst_slab = $res_Igst->gstslab;
							$gst_intstrate = $res_Igst->intstrate;
						}

						if ( $res_temp_trial->cgst != '0' && $res_temp_trial->sgst != '0') { //if CGST not null
					
							$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_temp_trial->cgst."' "); 
							$res_Cgst = mysqli_fetch_object($Cgst);

							$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_temp_trial->sgst."' "); 
							$res_Sgst = mysqli_fetch_object($Sgst);

							$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
							$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
						}

						$total_basic_trail = ($res_temp_trial->rate) * ($res_temp_trial->total_unit) ;
						$total_GST_trial= $total_basic_trail * ($gst_intstrate/100);
						$grand_total_trial = $total_basic_trail + $total_GST_trial;	?>	
				  		<tr>
						    <td><?= $res_temp_trial->habitate ?></td>
						    <td><?= $res_temp_trial->rate ?></td>
						    <td><?= $res_temp_trial->total_unit ?></td>
						    <td><?= $hsn ?></td>
						    <td><?= $res_temp_trial->basic_raise_prcnt.'%' ?></td> 
						    <td><?= $gst_slab ?></td>
						    <td>
						    	<?= number_format((float)$total_basic_trail, 2, '.', ''); ?>
						    	<input type="hidden" class="t_basic" value="<?= $total_basic_trail ?>">		
					    	</td>
						    <td>
						    	<?= number_format((float)$total_GST_trial, 2, '.', ''); ?>
						    	<input type="hidden" class="t_gst" value="<?= $total_GST_trial ?>">		
					    	</td>
						    <td>
						    	<?= number_format((float)$grand_total_trial, 2, '.', ''); ?>
						    	<input type="hidden" class="g_total" value="<?= $grand_total_trial ?>">		
					    	</td>
						    <td>Trail Run</td>
						    <td><?php echo $res_temp_trial->bill_type; ?></td>
						    <td><?php echo $res_creted_by->fullname; ?></td>
						    <td class="btn-group btn-group-xs">
						    	<button class="btn btn-danger btn-xs" onclick="remove_record('<?= $unique_id ?>','<?= $res_temp_trial->id ?>', '<?= $res_temp_trial->bill_against ?>', '<?= $res_temp_trial->habitate ?>', 'old_temp', event);">DELETE</button>
						    </td>
						</tr>
						<?php
					}

				} ?>
			</tbody>
		</table>
	<?php }
} 

if ( $type_temp=='new_temp' ) {

	$get_temp_data = mysqli_query($con,"SELECT * FROM  prj_amt_details_temp WHERE unique_id='".$_POST['uniq_id']."' ");
	$get_temp_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_temp WHERE unique_id='".$_POST['uniq_id']."' "); ?>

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
		<tbody>
			<?php if ( $get_temp_data->num_rows>0 || $get_temp_trial->num_rows>0 ) {

				while ( $res_temp_data = mysqli_fetch_object($get_temp_data) ) {

					$basic_raise_id = $res_temp_data->basic_raise_id;

					$prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' ");
					$res_bms_billing = mysqli_fetch_object($prj_bms_billing);

					$billing_per = $res_bms_billing->billing_per;

					if ( $res_temp_data->bill_against == '1' ) {

						$bill_against='Work';

						$bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc FROM  prj_bms_work_mstr WHERE id='".$res_temp_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
						$res_bm_work = mysqli_fetch_object($bm_work);

						$bm_name = $res_bm_work->bms_work;
						$hsn = $res_bm_work->bms_work_ssc;
					}

					if ( $res_temp_data->bill_against == '2' ) {

						$bill_against='Supply';

						$bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc FROM  prj_bms_supply_mstr WHERE id='".$res_temp_data->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
						$res_bm_supply = mysqli_fetch_object($bm_supply);

						$bm_name = $res_bm_supply->bms_supply;
						$hsn = $res_bm_supply->bms_supply_ssc;
					}

					if ( $res_temp_data->igst != '0' ) { //if IGST not null
					
						$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_temp_data->igst."' "); 
						$res_Igst = mysqli_fetch_object($Igst);

						$gst_slab = $res_Igst->gstslab;
						$gst_intstrate = $res_Igst->intstrate;
					}

					if ( $res_temp_data->cgst != '0' && $res_temp_data->sgst != '0') { //if CGST not null				

						$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_temp_data->cgst."' "); 
						$res_Cgst = mysqli_fetch_object($Cgst);

						$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_temp_data->sgst."' "); 
						$res_Sgst = mysqli_fetch_object($Sgst);

						$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
						$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
					}

					$total_basic = ($res_temp_data->rate) * ($res_temp_data->total_unit) ;
					$total_GST = ($total_basic) * ($gst_intstrate) / 100;
					$grand_total = $total_basic + $total_GST; ?>	
			  		<tr>
					    <td><?= $bm_name ?></td>
					    <td><?= $res_temp_data->rate ?></td>
					    <td><?= $res_temp_data->total_unit ?></td>
					    <td><?= $hsn ?></td>
					    <td><?= $billing_per.'%' ?></td>
					    <td><?= $gst_slab ?></td>
					    <td>
					    	<?= number_format((float)$total_basic, 2, '.', ''); ?>
					    	<input type="hidden" class="t_basic" value="<?= $total_basic ?>">	
					    </td>
					    <td>
					    	<?= number_format((float)$total_GST, 2, '.', ''); ?>
					    	<input type="hidden" class="t_gst" value="<?= $total_GST ?>">		
				    	</td>
					    <td>
					    	<?= number_format((float)$grand_total, 2, '.', ''); ?>
					    	<input type="hidden" class="g_total" value="<?= $grand_total ?>">		
				    	</td>
					    <td><?= $bill_against ?></td>
					    <td>
					    	<button class="btn btn-primary btn-outline btn-xs" onclick="edit_temp_record('<?= $_POST['uniq_id'] ?>','<?= $res_temp_data->id ?>', '<?= $res_temp_data->bill_against ?>', '<?= $res_temp_data->bms_id ?>', event);" >EDIT</button>
					    	<button class="btn btn-danger btn-outline btn-xs" onclick="remove_record('<?= $_POST['uniq_id'] ?>','<?= $res_temp_data->id ?>', '<?= $res_temp_data->bill_against ?>', '<?= $res_temp_data->bms_id ?>', 'new_temp',event);">DELETE</button>
					    </td>
					</tr>
					<?php
				}

				while ( $res_temp_trial = mysqli_fetch_object($get_temp_trial) ) {

					$hsn = '-';

					if ( $res_temp_trial->igst != '0' ) { //if IGST not null				

						$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_temp_trial->igst."' "); 
						$res_Igst = mysqli_fetch_object($Igst);

						$gst_slab = $res_Igst->gstslab;
						$gst_intstrate = $res_Igst->intstrate;
					}

					if ( $res_temp_trial->cgst != '0' && $res_temp_trial->sgst != '0') { //if CGST not null
				
						$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_temp_trial->cgst."' "); 
						$res_Cgst = mysqli_fetch_object($Cgst);

						$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_temp_trial->sgst."' "); 
						$res_Sgst = mysqli_fetch_object($Sgst);

						$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
						$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
					}

					$total_basic_trail = ($res_temp_trial->rate) * ($res_temp_trial->total_unit) ;
					$total_GST_trial= $total_basic_trail * ($gst_intstrate/100);
					$grand_total_trial = $total_basic_trail + $total_GST_trial;	?>	
			  		<tr>
					    <td><?= $res_temp_trial->habitate ?></td>
					    <td><?= $res_temp_trial->rate ?></td>
					    <td><?= $res_temp_trial->total_unit ?></td>
					    <td><?= $hsn ?></td>
					    <td><?= $res_temp_trial->basic_raise_prcnt.'%' ?></td> 
					    <td><?= $gst_slab ?></td>
					    <td>
					    	<?= number_format((float)$total_basic_trail, 2, '.', ''); ?>
					    	<input type="hidden" class="t_basic" value="<?= $total_basic_trail ?>">		
				    	</td>
					    <td>
					    	<?= number_format((float)$total_GST_trial, 2, '.', ''); ?>
					    	<input type="hidden" class="t_gst" value="<?= $total_GST_trial ?>">		
				    	</td>
					    <td>
					    	<?= number_format((float)$grand_total_trial, 2, '.', ''); ?>
					    	<input type="hidden" class="g_total" value="<?= $grand_total_trial ?>">		
				    	</td>
					    <td>Trail Run</td>
					    <td class="btn-group btn-group-xs">
					    	<button class="btn btn-primary btn-outline btn-xs"  onclick="edit_temp_record('<?= $_POST['uniq_id'] ?>','<?= $res_temp_trial->id ?>', '<?= $res_temp_trial->bill_against ?>', '<?= $res_temp_trial->habitate ?>', event);">EDIT</button>
					    	<button class="btn btn-danger btn-outline btn-xs" onclick="remove_record('<?= $_POST['uniq_id'] ?>','<?= $res_temp_trial->id ?>', '<?= $res_temp_trial->bill_against ?>', '<?= $res_temp_trial->habitate ?>', 'new_temp', event);">DELETE</button>
					    </td>
					</tr>
					<?php
				}

				?>
				<tr>
					<td colspan="6">TOTAL</td>
					<td class="total_basic"></td>
					<td class="total_gst"></td>
					<td colspan="3" class="grand_total"></td>
				</tr>

			<?php } else { ?>

				<tr class="no_data">
					<td  colspan="12">NO DATA FOUND</td>
				</tr>
			<?php } ?>
		</tbody>
	</table>

<?php } ?>

<script type="text/javascript">
	$(document).ready(function () {

		let total_basic = total_gst = grand_total = 0;

		$(".t_basic").each(function(){

			t_basic = $(this).val();
			total_basic += parseFloat(t_basic);

		});

		$(".t_gst").each(function(){

			t_gst = $(this).val();
			total_gst += parseFloat(t_gst);

		});

		$(".g_total").each(function(){

			g_total = $(this).val();
			grand_total += parseFloat(g_total);

		});

		$('.total_basic').html( total_basic.toFixed(2) );
		$('.total_gst').html( total_gst.toFixed(2) );
		$('.grand_total').html( grand_total.toFixed(2) );

		// console.log( total_basic );

	});
</script>




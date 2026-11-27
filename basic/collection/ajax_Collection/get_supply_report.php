<?php require_once('../../config.php'); 

// error_reporting(0);

// echo "<pre>";

// print_r($_POST);

if( isset($_REQUEST['bill_against_id']) == '2' ) {

	$i=0;

	$sub_prj_id = $_REQUEST['sp_id'];
	$prj_id  = $_REQUEST['proj_id'];
	$client_gst  = $_REQUEST['clnt_gst'];
	$state_gst  = $_REQUEST['st_gst'];
	$state_frm = $_REQUEST['state_frm']; //bill_from
	$state_to  = $_REQUEST['state_to'];
	$uniq_id = $_REQUEST['uniq_id'];
	$bill_against = $_REQUEST['bill_against_id'];

	$client_gst_1 = substr($client_gst, 0, 2);
	$state_gst_1 = substr($state_gst, 0, 2);

	/*$igst_pntr_css= ( ($client_gst_1 == $state_gst_1) || ($state_frm == $state_to) ) ? "pointer-events: none;" : '' ; 
	$cgst_sgst_css= ( ($client_gst_1 != $state_gst_1) || ($state_frm != $state_to) ) ? "pointer-events: none;" : '' ;*/ 

	$igst_pntr_css= ( ($state_frm == $state_to) ) ? "pointer-events: none; opacity: 0.4;" : '' ; 
	$cgst_sgst_css= ( ($state_frm != $state_to) ) ? "pointer-events: none; opacity: 0.4;" : '' ; ?>

	<table class="table table-striped">
		<thead>
			<tr> 
				<th>SL.NO</th>
				<th>BILLING MS</th>
				<th>PRODUCT DESCRIPTION</th>
				<th>BASIC RAISE %</th>
				<th>TOTAL UNIT</th>
				<th>RATE</th>
				<th>TAXABLE AMOUNT</th>
				<th>IGST</th>
				<th>CGST</th>
				<th>SGST</th>
				<th>GST VALUE</th>
				<th>AMOUNT</th>
			</tr> 
		</thead> 
		<tbody>
			<?php
			if ( isset($_REQUEST['edit_id']) ) {

				$all_bm_suply_data = mysqli_query($con,"SELECT manp_tow.*, bms_sm.bms_supply, bms_sm.bms_supply_desc, bms_sm.id AS bms_Supply_ID
											FROM prj_manpower_tow AS manp_tow
											LEFT JOIN prj_bms_supply_mstr AS bms_sm ON manp_tow.unique_id = bms_sm.unique_id  
											WHERE manp_tow.project_id='".$prj_id."'  AND manp_tow.sproject_id='".$sub_prj_id."' ");

				if ( $all_bm_suply_data->num_rows>0 ) {

					while ( $fch_suply_data = mysqli_fetch_object($all_bm_suply_data) ) {

						$i++;

						$bm_supply_id = $fch_suply_data->bms_Supply_ID;

						/*for edit part for billprint request
						*****************************************/

						$supply_edit_arr = array();

						if ( isset($_REQUEST['edit_id']) && $_REQUEST['edit_id']!='') {

							$edit_supply_sql = mysqli_query($con,"SELECT pamd.* 
											FROM prj_billprint AS pbr
											RIGHT JOIN prj_amt_details AS pamd ON pbr.unique_id = pamd.unique_id
											WHERE pbr.project_id='".$prj_id."' AND pbr.sp_id='".$sub_prj_id."' AND pamd.bms_id='".$bm_supply_id."' AND pbr.id='".$_REQUEST['edit_id']."' AND pbr.unique_id='".$uniq_id."' AND pamd.bill_against='".$_REQUEST['bill_against_id']."' ");

							foreach ( $edit_supply_sql as $key=> $edit_supply ) {

								// echo "<pre>";
								// print_r($edit_supply);

								$es = $edit_supply['bms_id'];
								$supply_edit_arr["bms_id".$es] = $edit_supply['bms_id'];
								$supply_edit_arr['total_unit'.$es] = $edit_supply['total_unit'];
								$supply_edit_arr['rate'.$es] = $edit_supply['rate'];
								$supply_edit_arr['igst'.$es] = $edit_supply['igst'];
								$supply_edit_arr['cgst'.$es] = $edit_supply['cgst'];
								$supply_edit_arr['sgst'.$es] = $edit_supply['sgst'];
								$supply_edit_arr['gst_val'.$es] = $edit_supply['gst_val'];
								$supply_edit_arr['amount'.$es] = $edit_supply['amount'];
								$supply_edit_arr['basic_raise_id'.$es] = $edit_supply['basic_raise_id'];
								$bill_raised_edit = mysqli_query($con,"SELECT * FROM prj_bms_billing WHERE id = '".$edit_supply['basic_raise_id']."' AND type=2 ");
								$bill_raised_edit = mysqli_fetch_object($bill_raised_edit);
								$basic_percnt_edit = $bill_raised_edit->billing_per;
								$supply_edit_arr['basic_percent'.$es] = $basic_percnt_edit;
							}

							// echo "<pre>";
							// print_r($supply_edit_arr);

							$supply_edit_checked = ( in_array($bm_supply_id, $supply_edit_arr) ) ? "checked" : '' ;
							$tot_unt_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['total_unit'.$bm_supply_id] : '' ;
							$rate_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['rate'.$bm_supply_id] : '' ;
							$igst_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['igst'.$bm_supply_id] : '';
							$cgst_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['cgst'.$bm_supply_id] : '';
							$sgst_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['sgst'.$bm_supply_id] : '';
							$GST_val_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['gst_val'.$bm_supply_id] : '';
							$amount_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['amount'.$bm_supply_id] : '';
							$basic_rais_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['basic_raise_id'.$bm_supply_id] : '';	
							$basic_prcnt_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['basic_percent'.$bm_supply_id] : '';
							$taxamt_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $tot_unt_edt * $rate_edt  : '' ;
						}

						/****************************************************/

						/*if ( $_REQUEST['edit_id']!='' ) 
						{
							$basic_prcntage = mysqli_query($con,"SELECT * FROM prj_bms_billing WHERE bmsid = '".$bm_supply_id."' AND type=2 AND id='".$basic_rais_edt."' ");
						}
						else
						{*/
						    $basic_prcntage = mysqli_query($con,"SELECT pv.unique_id, pv.project_id, pv.subprj_id, pv.first_stage_aprrove , pv.second_stage_aprrove, pbsv.unique_id, pbsv.bms_supply_id, pbm.* 
								FROM `prj_valuation` AS pv 
								LEFT JOIN prj_bms_supply_valuation AS pbsv ON pv.unique_id=pbsv.unique_id
								LEFT JOIN prj_bms_billing AS pbm ON pbsv.bms_supply_id=pbm.bmsid
								WHERE pv.`first_stage_aprrove` = 1 AND pv.`second_stage_aprrove` = 1 AND pbm.type=2 AND pbm.bmsid = '".$bm_supply_id."' ");
						/*}	*/				
						
						?>

						<tr class="supply_<?php echo $bm_supply_id ?> supply_row">
							<td>
								<?php echo $i ?>
								<?php if ( $_REQUEST['edit_id']!='' ) { //edit after final submit ?>
									
										<input type="checkbox" name="chkc[]" class="chcl" id="chcc<?= $bm_supply_id ?>" value="<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>"  <?php echo $supply_edit_checked; ?> >
									<?php } else { ?>

										<input type="checkbox" name="chkc[]" class="chcl" id="chcc<?= $bm_supply_id ?>" value="<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>"  >
									<?php } ?>
							</td>

							<td>
								<b id="BM_name<?= $bm_supply_id ?>"><?php echo $fch_suply_data->bms_supply;?></b>
								<input type="hidden" name="bms_id<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" value="<?php echo $bm_supply_id;?>">
							</td>

							<td>
								<?php echo $fch_suply_data->bms_supply_desc;?>
								<input type="hidden" name="bms_desc<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="bms_desc<?php echo $i;?>" value="<?php echo  htmlspecialchars($fch_suply_data->bms_supply_desc);?>">
							</td>

							<td>
								<select class="form-control" name="basc_raise<?= $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="basc_raise<?= $bm_supply_id ?>" onchange="get_rate('<?= $bm_supply_id; ?>', this.value); BMS_table_report('<?= $bm_supply_id; ?>', this.value, <?=$prj_id?>, <?=$sub_prj_id?>, '<?= $_REQUEST['edit_id'] ?>');">

				            		<option value="">-SELECT BASIC PERCENTAGE-</option>

				            		<?php foreach ($basic_prcntage as $key => $basic_prcnt) {
					            			if ( $_REQUEST['edit_id']!='' ) { //edit after final submit
					            			
					            				$basic_rse_selected = ( $basic_rais_edt == $basic_prcnt['id'] ) ? 'selected' : '';			      
					            			} else {
					            			
					            				$basic_rse_selected = '' ;
					            			} ?>
				            				<option value="<?= $basic_prcnt['id'] ?>" <?= $basic_rse_selected ?> > <?= $basic_prcnt['billing_per'] ?></option>
			            			<?php } ?>
		            			</select>
							</td>

							<td> 
								<?php if ( $_REQUEST['edit_id']!='' ) { //edit after final submit ?>

										<input type="text" name="total_unit<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="total_unit<?= $bm_supply_id ?>" class="form-control total_unit" readonly value="<?= $tot_unt_edt ?>">

								<?php } else { ?>

										<input type="text" name="total_unit<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="total_unit<?= $bm_supply_id ?>" class="form-control total_unit" readonly value="">
								<?php } ?>
							</td>

			        		<td>
								<?php if ( $_REQUEST['edit_id']!='' ) { //edit after final submit ?>
					
										<input type="text" class="form-control rate" name="rate<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="rate<?= $bm_supply_id ?>" value="<?= $rate_edt ?>" readonly>
								<?php } else { ?>

										<input type="text" class="form-control rate" name="rate<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="rate<?= $bm_supply_id ?>" value="" readonly>

								<?php } ?>
		            		</td>

		            		<td>
								<?php if ( $_REQUEST['edit_id']!='' ) { //edit after final submit ?>

										<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="tax_amount<?php echo $bm_supply_id;?>" value="<?= $taxamt_edt ?>" readonly>

								<?php } else { ?>

										<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="tax_amount<?php echo $bm_supply_id;?>" value="" readonly>

								<?php } ?>
		            		</td>

				            <td>
				                <select class="form-control si<?= $fch_suply_data->bms_supply ?>" name="igst<?= $fch_suply_data->bms_supply ?><?php echo $bm_supply_id ?>" id="igst<?= $bm_supply_id ?>"  onchange="calculate_GST('<?= $bm_supply_id ?>', this.value);" style="<?= $igst_pntr_css ?>">

									<option value="">SELECT IGST</option>

									<?php
									$sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
									$res = mysqli_query($con,$sql_igst);
									while ($fetch_igst = mysqli_fetch_object($res)) {

										if ( $_REQUEST['edit_id']!='' ) { //edit after final submit

											$Igst_selected = ( $igst_edt==$fetch_igst->id) ? 'selected' : '';
										}else{

											$Igst_selected = '';
										} ?>

										<option value="<?php echo $fetch_igst->id;?>" <?= $Igst_selected ?> ><?php echo $fetch_igst->gstslab;?></option>

									<?php } ?>
								</select>
				            </td>

		            		<td>
		                		<select class="form-control s<?php echo $fch_suply_data->bms_supply;?>" name="cgst<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="cgst<?= $bm_supply_id ?>" onchange="calculate_GST('<?= $bm_supply_id ?>', this.value);" style="<?= $cgst_sgst_css ?>" >

									<option value="">SELECT CGST</option>

									<?php
									$sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
									$res1 = mysqli_query($con,$sql_cgst);
									while($fetch_cgst = mysqli_fetch_object($res1)) {

										if ( $_REQUEST['edit_id']!='' ) { //edit after final submit
										
											$Cgst_selected = ( $cgst_edt==$fetch_cgst->id) ? 'selected' : '';
										} else {

											$Cgst_selected = '';
										} ?>

										<option value="<?php echo $fetch_cgst->id;?>" <?= $Cgst_selected ?> ><?php echo $fetch_cgst->gstslab;?></option>
									<?php } ?>
								</select>
		            		</td>

		        			<td>
				                <select class="form-control s<?php echo $fch_suply_data->bms_supply;?>" name="sgst<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="sgst<?= $bm_supply_id ?>" style="pointer-events: none;opacity: 0.4;" >
									<option value="">SELECT SGST</option>
									<?php
									$sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
									$res2 = mysqli_query($con,$sql_sgst);
									while($fetch_sgst = mysqli_fetch_object($res2)) {

										if ( $_REQUEST['edit_id']!='' ) { //edit after final submit

											$Sgst_selected = ( $sgst_edt==$fetch_sgst->id) ? 'selected' : '';
										} else {

											$Sgst_selected = '';
										} ?>	

										<option value="<?php echo $fetch_sgst->id;?>" <?= $Sgst_selected ?> ><?php echo $fetch_sgst->gstslab;?></option>
									<?php } ?>
								</select>
		            		</td>

				            <td>
								<?php if ( $_REQUEST['edit_id']!='' ) { //edit after final submit ?>

										<input type="text" name="gst_val<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="gst_val<?= $bm_supply_id ?>" class="form-control gst_val"  readonly value="<?= $GST_val_edt ?>">
								<?php } else { ?>

										<input type="text" name="gst_val<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="gst_val<?= $bm_supply_id ?>" class="form-control gst_val"  readonly value="">
								<?php } ?>
				            </td>

				            <td>
								<?php if ( $_REQUEST['edit_id']!='' ) { //edit after final submit ?>

										<input type="text" name="amount<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="amount<?= $bm_supply_id ?>" class="form-control amount" readonly value="<?= $amount_edt ?>">
								<?php } else { ?>

										<input type="text" name="amount<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" id="amount<?= $bm_supply_id ?>" class="form-control amount" readonly value="">
								<?php } ?>
				            </td>

						</tr>

				        <tr class="hiddenRow supply_<?php echo $bm_supply_id ?>">
		            		<td colspan="12" >
	            				<?php
	            				if ( $_REQUEST['edit_id']!='' && $supply_edit_checked=='checked') { ?>

	            					<div class="div_new_exist" id="demo_new<?php echo $bm_supply_id ?>">

	            						<table class="table table-striped"  border='3' style="border-color:#0088BF;">
											<thead style="background: #0088bf38;">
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
													<th>VALUE</th>
												</tr>
											</thead>
											<tbody>
												<?php $result2_edt = mysqli_query($con,"SELECT bill_conv.*, dist.distname, block.blockname, gpanchayat.gpname, village.villagename, bs_mstr.bms_supply
														FROM prj_supplybill_conversion AS bill_conv
														LEFT JOIN prj_district AS dist ON  bill_conv.dist_id = dist.id
														LEFT JOIN prj_block AS block ON  bill_conv.block_id = block.id
														LEFT JOIN prj_gpanchayat AS gpanchayat ON  bill_conv.gp_id = gpanchayat.id
														LEFT JOIN prj_village AS village ON  bill_conv.vllg_id = village.id
														LEFT JOIN prj_bms_supply_mstr AS bs_mstr ON  bill_conv.bms_id = bs_mstr.id
														WHERE bill_conv.bms_id = '".$bm_supply_id."' AND bill_conv.project_id='".$prj_id."' AND bill_conv.sp_id='".$sub_prj_id."' GROUP BY bill_conv.habitate_name"); 
													$z=1;

													if ( $result2_edt->num_rows > 0 ) {
														while($fetch_bms_edt = mysqli_fetch_object($result2_edt)) {
															$habitate = $fetch_bms_edt->habitate_name;

															$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_supplyadd_conversion WHERE bms_id = '".$bm_supply_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sub_prj_id."' AND habitate = '".$habitate."' ");
															$ft_cnv = mysqli_fetch_object($add_cnv);

															$csvn = $ft_cnv->cnv_cmp; 
															$csvn1 = ( isset($csvn) ) ? $csvn : '0';

															$supl_edit_habit_arr = array();
															$edit_habit_sql = mysqli_query($con,"SELECT * FROM prj_billprint_request WHERE unique_id = $uniq_id AND bill_against = $bill_against AND bms_id = $bm_supply_id AND habitate = '$habitate' ");

															foreach ( $edit_habit_sql as $key=> $edit_habit ) {

																$supl_edit_habit_arr["bms_id"] = $edit_habit['bms_id'];
																$supl_edit_habit_arr["habitate"] = $edit_habit['habitate'];
																$supl_edit_habit_arr["bill_unit"] = $edit_habit['bill_unit'];
																$supl_edit_habit_arr["value"] = $edit_habit['value'];
																$supl_edit_habit_arr["unique_id"] = $edit_habit['unique_id'];
																$supl_edit_habit_arr["bill_against"] = $edit_habit['bill_against'];
															}
															// echo "<pre>";print_r($supply_edit_arr);

															$checked_S_edt = (	in_array($fetch_bms_edt->habitate_name, $supl_edit_habit_arr) ) ? 'checked' : '' ;
															$bill_unt_val_edit = (	in_array($fetch_bms_edt->habitate_name, $supl_edit_habit_arr) ) ? $supl_edit_habit_arr["bill_unit"] : '' ; ?>
															<tr>
																<td>
																	<input type="checkbox" name="check[]" id="check<?php echo $bm_supply_id.$z; ?>" class="chk<?php echo $bm_supply_id.$z; ?>" value="<?php echo $bm_supply_id.$z;?>" onclick="edit_bill_unit('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');"  <?= $checked_S_edt ?> >
																	<?php echo $z;?>
																</td>
																<td>
																	<?php echo $fetch_bms_edt->distname;?>
																	<input type="hidden" name="distid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_edt->dist_id;?>">
																</td>
																<td>
																	<?php echo $fetch_bms_edt->blockname;?>
																	<input type="hidden" name="blockid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_edt->block_id;?>">
																</td>
																<td>
																	<?php echo $fetch_bms_edt->gpname;?>
																	<input type="hidden" name="gpid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_edt->gp_id;?>">
																</td>
																<td>
																	<?php echo $fetch_bms_edt->villagename;?>
																	<input type="hidden" name="vllgid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_edt->vllg_id;?>">
																</td>
																<td>
																	<?php echo $fetch_bms_edt->habitate_name;?>
																	<input type="hidden" name="habitname<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_edt->habitate_name;?>">
																</td>
																<td>
																	<?php echo $fetch_bms_edt->bms_supply;?>
																	<input type="hidden" name="bmsid<?php echo $bm_supply_id.$z;?>" value="<?php echo $bm_supply_id;?>">
																</td>
																<td>
																	<?php echo $fetch_bms_edt->qty;?>
																	<input type="hidden" name="quantity<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_edt->qty;?>" id="qnty<?php echo $fetch_bms_edt->id.$z;?>">
																</td>
																<td>
																	<input type="text" name="bill_unit<?php echo $bm_supply_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bm_supply_id;?>" id="biu<?php echo $bm_supply_id.$z;?>" onkeyup="calculate_amount('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>'); WS_unit_validation('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');" value="<?= $bill_unt_val_edit ?>" >
																</td>
																<td>
																	<?php
																	$pending_unit = 0;

																	$sql_bill_unit = mysqli_query($con,"SELECT habitate, bill_unit, basic_percent, unique_id, 'temp' AS row_type FROM prj_billprint_request_temp  WHERE bms_id=$bm_supply_id AND basic_raise_id=$basic_rais_edt AND habitate='$habitate'AND project_id=$prj_id AND sub_proj_id=$sub_prj_id AND billing_from=$state_frm AND bill_against=$bill_against 
																	    UNION
																	    SELECT bpr_req.habitate, bpr_req.bill_unit, bpr_req.basic_percent, bpr.unique_id, 'PI' AS row_type  
																	            FROM prj_billprint_request AS bpr_req
																	            LEFT JOIN prj_billprint AS bpr ON bpr_req.unique_id = bpr.unique_id 
																	            WHERE bpr_req.bms_id = $bm_supply_id AND bpr_req.basic_raise_id = $basic_rais_edt AND bpr_req.habitate='$habitate' AND bpr_req.bill_against = $bill_against AND bpr.project_id = $prj_id AND bpr.sp_id = $sub_prj_id AND bpr.billing_from = $state_frm AND bpr.approve_status NOT IN ('3', '6', '9') 
																	    UNION
																	    SELECT bpreq_ei.habitate, bpreq_ei.bill_unit, bpreq_ei.basic_percent, Bprint_dtl.unique_id, 'DEI' AS row_type  
																	            FROM prj_billprint_request_ei AS bpreq_ei
																	            LEFT JOIN prj_billprint_ei_dtl AS Bprint_dtl ON (bpreq_ei.unique_id=Bprint_dtl.unique_id)
																	            LEFT JOIN prj_billprint_ei AS Bprint ON (Bprint_dtl.EI_inv_no=Bprint.EI_inv_no)
																	            WHERE bpreq_ei.bms_id = $bm_supply_id AND bpreq_ei.basic_raise_id = $basic_rais_edt AND bpreq_ei.habitate = '$habitate' AND bpreq_ei.bill_against = $bill_against AND Bprint_dtl.bill_type='EI' AND Bprint.project_id = $prj_id AND Bprint.sp_id = $sub_prj_id AND Bprint.billing_from = $state_frm AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') " );
																	
																	if ( $sql_bill_unit->num_rows>0 ) {

																		$used_bill_unit = 0;

																	    while( $fetch_bill_unit = mysqli_fetch_object($sql_bill_unit) ){

																	        $row_type = $fetch_bill_unit->row_type;
																	        $unique_id = $fetch_bill_unit->unique_id;
																	        $get_bill_unt = $fetch_bill_unit->bill_unit;
																	        
																	        if ( $row_type=="PI" ) {

																	        	$PI_bu = $fetch_bill_unit->bill_unit;

																	            $check_PI_to_EI = mysqli_query($con,"SELECT BP_req.habitate, BP_req.bill_unit, BP_req.basic_percent 
																						FROM prj_billprint_request_ei AS BP_req
																						LEFT JOIN prj_billprint_ei_dtl AS Bprint_dtl ON (BP_req.unique_id=Bprint_dtl.unique_id)
																						LEFT JOIN prj_billprint_ei AS Bprint ON (Bprint_dtl.EI_inv_no=Bprint.EI_inv_no)
																						WHERE BP_req.bms_id = $bm_supply_id AND BP_req.basic_raise_id = $basic_rais_edt AND BP_req.habitate='$habitate' AND BP_req.bill_against = $bill_against AND Bprint_dtl.unique_id = $unique_id AND Bprint.project_id = $prj_id AND Bprint.sp_id = $sub_prj_id AND Bprint.billing_from = $state_frm AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') AND Bprint_dtl.bill_type='PI' ");
																				$fetch_PI_to_EI = mysqli_fetch_object($check_PI_to_EI);
																				$CEI_bu = ( $check_PI_to_EI->num_rows>0 ) ? $fetch_PI_to_EI->bill_unit : 0;

																				$get_bill_unt = ( $CEI_bu!='' ) ? $CEI_bu : $PI_bu;
																	        }
																	        
																	        $used_bill_unit += $get_bill_unt;
																	    }

																	    $pending_unit = $csvn1-$used_bill_unit ;
																	}else{
																		$pending_unit = $csvn1;
																	}

																	if ( $checked_S_edt=='checked' ) {
																		echo $pending_unit + $bill_unt_val_edit; 
																	} else {
																		echo $pending_unit; 
																	}
																	?>
																	<input type="hidden" name="pending_unit" id="pnding_unt<?php echo $bm_supply_id.$z;?>" value="<?php echo $pending_unit;?>">
																</td>
																<td>
																	<?php echo $fetch_bms_edt->supply_val; ?>
																	<input type="hidden" name="supply_val<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_edt->supply_val;?>">
																</td>
															</tr>
														<?php }
													}
												?>
											</tbody>
										</table>

									</div>

	            				<?php } else{ ?>
	            					<div class="div_new_exist" id="demo_new<?php echo $bm_supply_id ?>" style="display: none;">
	            						
	            					</div>
	            				<?php } ?>
		            		</td>
	        			</tr>

					<?php }
				} else { ?>

					<tr class="no_data">
						<td colspan="15">NO DATA FOUND</td>
					</tr>

				<?php } 
			} 

			if ( isset($_REQUEST['temp_row_id']) ) {
				// echo "<pre>"; print_r($_REQUEST);
				$i = 1;
				$row_id_temp = $_REQUEST['temp_row_id'];
				$bms_id_temp = $_REQUEST['bmsid'];

				$all_bm_suply_data = mysqli_query($con,"SELECT manp_tow.*, bms_sm.bms_supply, bms_sm.bms_supply_desc, bms_sm.id AS bms_Supply_ID
										FROM prj_manpower_tow AS manp_tow
										LEFT JOIN prj_bms_supply_mstr AS bms_sm ON manp_tow.unique_id = bms_sm.unique_id  
										WHERE manp_tow.project_id='".$prj_id."'  AND manp_tow.sproject_id='".$sub_prj_id."' AND bms_sm.id='".$bms_id_temp."' ");
				$fch_suply_data = mysqli_fetch_object($all_bm_suply_data);

				$bm_supply_id = $fch_suply_data->bms_Supply_ID;

				$BMS_tempdata = mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE id = '".$row_id_temp."' AND unique_id = '".$uniq_id."' ");
				$res_BMS_tempdata = mysqli_fetch_object($BMS_tempdata);

				$bsc_rse_id_temp = $res_BMS_tempdata->basic_raise_id;
				$tot_unit_temp = $res_BMS_tempdata->total_unit;	
				$rate_temp = $res_BMS_tempdata->rate;
				$tax_amnt_temp = $tot_unit_temp * $rate_temp;
				$igst_temp = $res_BMS_tempdata->igst;
				$cgst_temp = $res_BMS_tempdata->cgst;
				$sgst_temp = $res_BMS_tempdata->sgst;	
				$GST_val_temp = $res_BMS_tempdata->gst_val;
				$amount_temp = $res_BMS_tempdata->amount;	

				$bill_raised_temp = mysqli_query($con,"SELECT * FROM prj_bms_billing WHERE id = '".$bsc_rse_id_temp."' AND type=2 ");
				$bill_raised_temp = mysqli_fetch_object($bill_raised_temp);

				$basic_percnt_temp = $bill_raised_temp->billing_per; 

				?>
				<tr class="supply_<?php echo $bm_supply_id ?> supply_row">
					<td>
						<?php echo $i ?>
						<input type="checkbox" name="chkc[]" class="chcl"  id="chcc<?= $bm_supply_id ?>" value="<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" checked >
					</td>

					<td>
						<b id="BM_name<?= $bm_supply_id ?>"><?php echo $fch_suply_data->bms_supply;?></b>
						<input type="hidden" name="bms_id<?php echo $fch_suply_data->bms_supply;?><?php echo $bm_supply_id ?>" value="<?php echo $bm_supply_id;?>">
					</td>

					<td>
						<?php echo $fch_suply_data->bms_supply_desc;?>
						<input type="hidden" name="bms_desc<?php echo $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="bms_desc<?php echo $i;?>" value="<?php echo  htmlspecialchars($fch_suply_data->bms_supply_desc);?>">
					</td>

					<td>
						<select class="form-control" name="basc_raise<?= $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="basc_raise<?= $bm_supply_id ?>" >
		            		<?php  $basic_prcntage = mysqli_query($con,"SELECT id,billing_per FROM prj_bms_billing WHERE bmsid = '".$bm_supply_id."' AND type=2 AND id='".$bsc_rse_id_temp."'");
	            				$res_basic_prcnt = mysqli_fetch_object($basic_prcntage); ?>
		            		
		            			<option value="<?= $res_basic_prcnt->id ?>" selected> <?= $res_basic_prcnt->billing_per ?></option>
            			</select>
					</td>

					<td> 
						<input type="text" name="total_unit<?php echo $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="total_unit<?= $bm_supply_id ?>" class="form-control total_unit" readonly value="<?php echo $tot_unit_temp; ?>">
					</td>

	        		<td>
						<input type="text" class="form-control rate" name="rate<?php echo $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="rate<?= $bm_supply_id ?>" value="<?php echo $rate_temp;?>" readonly>
            		</td>

            		<td>
            			<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="tax_amount<?php echo $bm_supply_id;?>" value="<?= $tax_amnt_temp ?>" readonly>
            		</td>

		            <td>
		                <select class="form-control si<?= $fch_suply_data->bms_supply ?>" name="igst<?= $fch_suply_data->bms_supply ?><?= $bm_supply_id ?>" id="igst<?= $bm_supply_id ?>"  onchange="calculate_GST('<?= $bm_supply_id ?>', this.value);" style="<?= $igst_pntr_css ?>">
							<option value="">SELECT IGST</option>
							<?php
							$sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
							$res = mysqli_query($con,$sql_igst);
							while ($fetch_igst = mysqli_fetch_object($res)) {

								$Igst_selected = ( $igst_temp==$fetch_igst->id) ? 'selected' : ''; ?>
								
								<option value="<?php echo $fetch_igst->id;?>" <?= $Igst_selected ?> ><?php echo $fetch_igst->gstslab;?></option>
							<?php } ?>
						</select>
		            </td>

            		<td>
                		<select class="form-control s<?php echo $fch_suply_data->bms_supply;?>" name="cgst<?php echo $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="cgst<?= $bm_supply_id ?>" onchange="calculate_GST('<?= $bm_supply_id ?>', this.value);" style="<?= $cgst_sgst_css ?>" >
							<option value="">SELECT CGST</option>
							<?php
							$sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
							$res1 = mysqli_query($con,$sql_cgst);
							while($fetch_cgst = mysqli_fetch_object($res1)) {

								$Cgst_selected = ( $cgst_temp==$fetch_cgst->id) ? 'selected' : ''; ?>

								<option value="<?php echo $fetch_cgst->id;?>" <?= $Cgst_selected ?> ><?php echo $fetch_cgst->gstslab;?></option>
							<?php } ?>
						</select>
            		</td>

        			<td>
		                <select class="form-control s<?php echo $fch_suply_data->bms_supply;?>" name="sgst<?php echo $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="sgst<?= $bm_supply_id ?>" style="pointer-events: none;opacity: 0.4;" >
							<option value="">SELECT SGST</option>
							<?php
							$sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
							$res2 = mysqli_query($con,$sql_sgst);
							while($fetch_sgst = mysqli_fetch_object($res2)) {

								$Sgst_selected = ( $sgst_temp==$fetch_sgst->id) ? 'selected' : ''; ?>
								
								<option value="<?php echo $fetch_sgst->id;?>" <?= $Sgst_selected ?> ><?php echo $fetch_sgst->gstslab;?></option>
							<?php } ?>
						</select>
            		</td>

		            <td>
						<input type="text" name="gst_val<?php echo $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="gst_val<?= $bm_supply_id ?>" class="form-control gst_val"  readonly value="<?= $GST_val_temp ?>">
		            </td>

		            <td>
						<input type="text" name="amount<?php echo $fch_suply_data->bms_supply;?><?= $bm_supply_id ?>" id="amount<?= $bm_supply_id ?>" class="form-control amount" readonly value="<?= $amount_temp ?>">
		            </td>

				</tr>

				 <tr class="hiddenRow supply_<?php echo $bm_supply_id ?>">
            		<td colspan="12" >
            			<div class="div_new_exist" id="demo_new<?php echo $bm_supply_id ?>" >
            				<table class="table table-striped"  border='3' style="border-color:#0088BF;">
								<thead style="background: #0088bf38;">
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
										<th>VALUE</th>
									</tr>
								</thead>
								<tbody>
		            				<?php 
		            				$habitate_temp=array();

									$fetch_detail_tempdata = mysqli_query($con,"SELECT * FROM prj_billprint_request_temp WHERE bms_id = '".$bms_id_temp."' AND unique_id = '".$uniq_id."' AND bill_against = '".$_REQUEST['bill_against_id']."' ");
									while ( $res_det_tempdata = mysqli_fetch_object($fetch_detail_tempdata) ) {

										$habitate_temp[] = $res_det_tempdata->habitate;
										$habitate_temp['BU_'.$res_det_tempdata->habitate] = $res_det_tempdata->bill_unit;
									}

		            				$result2_temp = mysqli_query($con,"SELECT bill_conv.*, dist.distname, block.blockname, gpanchayat.gpname, village.villagename, bs_mstr.bms_supply
											FROM prj_supplybill_conversion AS bill_conv
											LEFT JOIN prj_district AS dist ON  bill_conv.dist_id = dist.id
											LEFT JOIN prj_block AS block ON  bill_conv.block_id = block.id
											LEFT JOIN prj_gpanchayat AS gpanchayat ON  bill_conv.gp_id = gpanchayat.id
											LEFT JOIN prj_village AS village ON  bill_conv.vllg_id = village.id
											LEFT JOIN prj_bms_supply_mstr AS bs_mstr ON  bill_conv.bms_id = bs_mstr.id
											WHERE bill_conv.bms_id = '".$bm_supply_id."' AND bill_conv.project_id='".$prj_id."' AND bill_conv.sp_id='".$sub_prj_id."' GROUP BY bill_conv.habitate_name");
		            				$z=1;

									if ( $result2_temp->num_rows > 0 ) {

										while($fetch_bms_temp = mysqli_fetch_object($result2_temp)) {

											$habitate = $fetch_bms_temp->habitate_name;

											$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_supplyadd_conversion WHERE bms_id = '".$bm_supply_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sub_prj_id."' AND habitate = '".$fetch_bms_temp->habitate_name."' ");
											$ft_cnv = mysqli_fetch_object($add_cnv);

											$csvn = $ft_cnv->cnv_cmp; 
											$csvn1 = ( isset($csvn) ) ? $csvn : '0';

											$checked_S_temp = (	in_array($fetch_bms_temp->habitate_name, $habitate_temp) ) ? 'checked' : '' ;
											$bill_unt_val_temp = (	in_array($fetch_bms_temp->habitate_name, $habitate_temp) ) ? $habitate_temp['BU_'.$fetch_bms_temp->habitate_name] : '' 
											?>

											<tr>

												<td>
													<input type="checkbox" name="check[]" id="check<?php echo $bm_supply_id.$z; ?>" class="chk<?php echo $bm_supply_id.$z; ?>" value="<?php echo $bm_supply_id.$z;?>" onclick="edit_bill_unit('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');" <?php echo $checked_S_temp ?> >
													<?php echo $z;?>
												</td>

												<td>
													<?php echo $fetch_bms_temp->distname;?>
													<input type="hidden" name="distid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_temp->dist_id;?>">
												</td>

												<td>
													<?php echo $fetch_bms_temp->blockname;?>
													<input type="hidden" name="blockid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_temp->block_id;?>">
												</td>

												<td>
													<?php echo $fetch_bms_temp->gpname;?>
													<input type="hidden" name="gpid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_temp->gp_id;?>">
												</td>

												<td>
													<?php echo $fetch_bms_temp->villagename;?>
													<input type="hidden" name="vllgid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_temp->vllg_id;?>">
												</td>

												<td>
													<?php echo $fetch_bms_temp->habitate_name;?>
													<input type="hidden" name="habitname<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_temp->habitate_name;?>">
												</td>

												<td>
													<?php echo $fetch_bms_temp->bms_supply;?>
													<input type="hidden" name="bmsid<?php echo $bm_supply_id.$z;?>" value="<?php echo $bm_supply_id;?>">
												</td>

												<td>
													<?php echo $fetch_bms_temp->qty;?>
													<input type="hidden" name="quantity<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_temp->qty;?>" id="qnty<?php echo $fetch_bms_temp->id.$z;?>">
												</td>

												<td>
													<input type="text" name="bill_unit<?php echo $bm_supply_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bm_supply_id;?>" id="biu<?php echo $bm_supply_id.$z;?>" onkeyup="calculate_amount('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>'); WS_unit_validation('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');" value="<?= $bill_unt_val_temp ?>" >
													
													<input type="hidden" name="cnv_unit<?php echo $bm_supply_id.$z;?>" class="form-control cu<?php echo $bm_supply_id;?>" id="ciu<?php echo $bm_supply_id.$z;?>" value="<?php echo $ft_cnv->cnv_cmp; ?>">
												</td>

												<td>
													<?php
													$pending_unit = 0;

													$sql_bill_unit = mysqli_query($con,"SELECT habitate, bill_unit, basic_percent, unique_id, 'temp' AS row_type FROM prj_billprint_request_temp  WHERE bms_id=$bm_supply_id AND basic_raise_id=$bsc_rse_id_temp AND habitate='$habitate'AND project_id=$prj_id AND sub_proj_id=$sub_prj_id AND billing_from=$state_frm AND bill_against=$bill_against 
													    UNION
													    SELECT bpr_req.habitate, bpr_req.bill_unit, bpr_req.basic_percent, bpr.unique_id, 'PI' AS row_type  
													            FROM prj_billprint_request AS bpr_req
													            LEFT JOIN prj_billprint AS bpr ON bpr_req.unique_id = bpr.unique_id 
													            WHERE bpr_req.bms_id = $bm_supply_id AND bpr_req.basic_raise_id = $bsc_rse_id_temp AND bpr_req.habitate='$habitate' AND bpr_req.bill_against = $bill_against AND bpr.project_id = $prj_id AND bpr.sp_id = $sub_prj_id AND bpr.billing_from = $state_frm AND bpr.approve_status NOT IN ('3', '6', '9') 
													    UNION
													    SELECT bpreq_ei.habitate, bpreq_ei.bill_unit, bpreq_ei.basic_percent, Bprint_dtl.unique_id, 'DEI' AS row_type  
													            FROM prj_billprint_request_ei AS bpreq_ei
													            LEFT JOIN prj_billprint_ei_dtl AS Bprint_dtl ON (bpreq_ei.unique_id=Bprint_dtl.unique_id)
													            LEFT JOIN prj_billprint_ei AS Bprint ON (Bprint_dtl.EI_inv_no=Bprint.EI_inv_no)
													            WHERE bpreq_ei.bms_id = $bm_supply_id AND bpreq_ei.basic_raise_id = $bsc_rse_id_temp AND bpreq_ei.habitate = '$habitate' AND bpreq_ei.bill_against = $bill_against AND Bprint_dtl.bill_type='EI' AND Bprint.project_id = $prj_id AND Bprint.sp_id = $sub_prj_id AND Bprint.billing_from = $state_frm AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') " );
													
													if ( $sql_bill_unit->num_rows>0 ) {

														$used_bill_unit = 0;

													    while( $fetch_bill_unit = mysqli_fetch_object($sql_bill_unit) ){

													        $row_type = $fetch_bill_unit->row_type;
													        $unique_id = $fetch_bill_unit->unique_id;

													        if ( $row_type=="PI" ) {

													        	$PI_bu = $fetch_bill_unit->bill_unit;

													            $check_PI_to_EI = mysqli_query($con,"SELECT BP_req.habitate, BP_req.bill_unit, BP_req.basic_percent 
																		FROM prj_billprint_request_ei AS BP_req
																		LEFT JOIN prj_billprint_ei_dtl AS Bprint_dtl ON (BP_req.unique_id=Bprint_dtl.unique_id)
																		LEFT JOIN prj_billprint_ei AS Bprint ON (Bprint_dtl.EI_inv_no=Bprint.EI_inv_no)
																		WHERE BP_req.bms_id = $bm_supply_id AND BP_req.basic_raise_id = $bsc_rse_id_temp AND BP_req.habitate='$habitate' AND BP_req.bill_against = $bill_against AND Bprint_dtl.unique_id = $unique_id AND Bprint.project_id = $prj_id AND Bprint.sp_id = $sub_prj_id AND Bprint.billing_from = $state_frm AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') AND Bprint_dtl.bill_type='PI' ");
																$fetch_PI_to_EI = mysqli_fetch_object($check_PI_to_EI);
																$CEI_bu = ( $check_PI_to_EI->num_rows>0 ) ? $fetch_PI_to_EI->bill_unit : 0;

																$get_bill_unt = ( $CEI_bu!='' ) ? $CEI_bu : $PI_bu;
													        }
													        
													        $used_bill_unit += $fetch_bill_unit->bill_unit;
													    }

													    $pending_unit = ($csvn1-$used_bill_unit)+$bill_unt_val_temp ;
													}else{
														$pending_unit = $csvn1;
													}
													echo $pending_unit; 
													?>
													<input type="hidden" name="pending_unit" id="pnding_unt<?php echo $bm_supply_id.$z;?>" value="<?php echo $pending_unit;?>">
												</td>

												<td>
													<?php echo $fetch_bms_temp->supply_val; ?>
													<input type="hidden" name="supply_val<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_temp->supply_val;?>">
												</td>
											</tr>
											<?php 
											$z++;
										} 
									}
	            					?>
	            				</tbody>
	            			</table>
            			</div> 
            		</td>
    			</tr>

			<?php } ?>

		</tbody>

	</table>

<?php } ?>

<script type="text/javascript">

	$(document).ready(function(){

		// $('.bill_unit').prop("readonly",true);

	  	$(".rate, .req_gst_pay, .req_basic_pay, .bill_unit").keypress(function(event) {

	      	return isNumberKey(event);
	  	});

	});


	/*function supply_new_exist(type,bms_id) {

		if ( type=='NEW' ) {

			$("#demo_new"+bms_id).slideToggle();

			$("#demo_exist"+bms_id).hide();

			//during edit time 

			$('input[name="check[]"]:checked').each(function(){

				let check_box_id = $(this).val();

			   $('#biu'+check_box_id).prop("readonly",false);

			});

		}

	}*/

</script>
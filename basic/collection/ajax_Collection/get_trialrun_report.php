<?php require_once('../../config.php'); 

//error_reporting(0);



if( isset($_REQUEST['bill_against_id']) == '3' )

{

	$i=0;

	$sub_prj_id = $_REQUEST['sp_id'];

	$prj_id  = $_REQUEST['proj_id'];

	$client_gst  = $_REQUEST['clnt_gst'];

	$state_gst  = $_REQUEST['st_gst'];

	$state_frm = $_REQUEST['state_frm'];

	$state_to  = $_REQUEST['state_to'];

	$uniq_id = $_REQUEST['uniq_id'];



	$client_gst_1 = substr($client_gst, 0, 2);

	$state_gst_1 = substr($state_gst, 0, 2);



	/*$igst_pntr_css= ( ($client_gst_1 == $state_gst_1) || ($state_frm == $state_to) ) ? "pointer-events: none;" : '' ; 

	$cgst_sgst_css= ( ($client_gst_1 != $state_gst_1) || ($state_frm != $state_to) ) ? "pointer-events: none;" : '' ; */

	$igst_pntr_css= ( ($state_frm == $state_to) ) ? "pointer-events: none;opacity: 0.4;" : '' ; 

	$cgst_sgst_css= ( ($state_frm != $state_to) ) ? "pointer-events: none;opacity: 0.4;" : '' ; 



	/*for temporary bms edit part for particular record

	****************************************************/

	if ( isset($_REQUEST['temp_row_id']) ) 

	{

		// print_r($_REQUEST);

		$row_id_temp = $_REQUEST['temp_row_id'];



		$fetch_TR_tempdata = mysqli_query($con,"SELECT * FROM prj_amt_trial_details_temp WHERE id = '".$row_id_temp."' AND unique_id = '".$uniq_id."' ");

		$res_TR_tempdata = mysqli_fetch_object($fetch_TR_tempdata);



		$habitate_temp = $res_TR_tempdata->habitate;

	}

	/****************************************************/

	?>

	<table class="table table-striped">

		<thead>

			<tr> 				

				<th>SL.NO</th>	

				<th>dist</th>

				<th>block</th>

				<th>gp</th>

				<th>village</th>

				<th>habitate</th>

				<th>BASIC REQUEST %</th>

				<th>TOTAL UNIT</th>

				<th>PENDING UNIT</th>

				<th>Value</th>

				<th>UNIT</th>

				<th>TAXABLE AMOUNT</th>

				<th>IGST</th>

				<th>CGST</th>

				<th>SGST</th>

				<th>GST VALUE</th>

				<th>AMOUNT</th>

				<!-- <th class="detail_BM">DETAILS</th> -->

			</tr> 

		</thead> 

		<tbody>

			<?php 

			$trialrun_report = mysqli_query($con,"SELECT p_trial.*, p_dist.distname, p_block.blockname, p_gp.gpname, p_vill.villagename

								FROM prj_trial AS p_trial

								LEFT JOIN prj_district AS p_dist ON p_trial.dist = p_dist.id

								LEFT JOIN prj_block AS p_block ON p_trial.block = p_block.id

								LEFT JOIN prj_gpanchayat AS p_gp ON p_trial.gp = p_gp.id

								LEFT JOIN prj_village AS p_vill ON p_trial.village = p_vill.id

								WHERE p_trial.prj_id='".$prj_id."' AND p_trial.sp_id='".$sub_prj_id."' GROUP BY p_trial.habitate ");

			if ( $trialrun_report->num_rows>0 ) 

			{

				while( $fetch = mysqli_fetch_object($trialrun_report) )

				{

					$i++;



					$habitate = $fetch->habitate;

					$rate = $fetch->value;



					$sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct, SUM(given_unit) AS sm_ut, cp FROM prj_add_trial_conversion WHERE project_id='".$prj_id."' AND subproject_id='".$sub_prj_id."' AND habitate='".$habitate."' ");

					$fetch_cct = mysqli_fetch_object($sql_cct);

					$csvn = ($fetch_cct->sm_cct !='') ? $fetch_cct->sm_cct : 0;



					/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)

					**************************************************************************************/

					$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(pamt_det.total_unit) AS sum_billunit_EI 
										FROM prj_amt_trial_details_ei AS pamt_det
										LEFT JOIN prj_billprint_ei_dtl AS Bprint_dtl ON (pamt_det.unique_id=Bprint_dtl.unique_id)
										LEFT JOIN prj_billprint_ei AS p_blprnt ON Bprint_dtl.EI_inv_no=p_blprnt.EI_inv_no
										WHERE pamt_det.habitate='".$habitate."' AND p_blprnt.approve_status NOT IN ('3', '6', '9') AND p_blprnt.collection_approve NOT IN ('2', '4', '6') AND Bprint_dtl.bill_type='EI' ");
					$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);

					$bill_unt = 0;
					if ( $_REQUEST['edit_id']!='' ) 
					{
						$sql_fetch_bill_unit = mysqli_query($con,"SELECT pamt_det.* 
									FROM prj_amt_trial_details AS pamt_det
									LEFT JOIN prj_billprint AS p_blprnt ON pamt_det.unique_id = p_blprnt.unique_id
									WHERE pamt_det.habitate='".$habitate."' AND p_blprnt.approve_status NOT IN ('3', '6', '9', '2', '5', '8') ");
					}
					else
					{
						$sql_fetch_bill_unit = mysqli_query($con,"SELECT pamt_det.* 
									FROM prj_amt_trial_details AS pamt_det
									LEFT JOIN prj_billprint AS p_blprnt ON pamt_det.unique_id = p_blprnt.unique_id
									WHERE pamt_det.habitate='".$habitate."' AND p_blprnt.approve_status NOT IN ('3', '6', '9') ");
					}

					foreach ($sql_fetch_bill_unit as $key => $value_trial_bu) 
					{
						$un_id = $value_trial_bu['unique_id'];
						$PI_bu = $value_trial_bu['total_unit'];

						$check_PI_to_EI = mysqli_query($con,"SELECT pamt_det.* 
								FROM prj_amt_trial_details_ei AS pamt_det
								LEFT JOIN prj_billprint_ei_dtl AS Bprint_dtl ON (pamt_det.unique_id=Bprint_dtl.unique_id)
								LEFT JOIN prj_billprint_ei AS p_blprnt ON Bprint_dtl.EI_inv_no = p_blprnt.EI_inv_no
								WHERE pamt_det.habitate='".$habitate."' AND p_blprnt.approve_status NOT IN ('3', '6', '9') AND p_blprnt.collection_approve NOT IN ('2', '4', '6') AND Bprint_dtl.bill_type='PI' ");
						$fetch_PI_to_EI = mysqli_fetch_object($check_PI_to_EI);
						$PItoEI_bu = ($check_PI_to_EI->num_rows>0) ? $fetch_PI_to_EI->bill_unit : 0;

						$get_bill_unt = ( $PItoEI_bu!='' ) ? $PItoEI_bu : $PI_bu;
						$bill_unt += $get_bill_unt;
					}
					// echo $bill_unt;

					$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(total_unit) AS sum_billunit_temp 
										FROM prj_amt_trial_details_temp 
										WHERE habitate='".$habitate."' ");
					$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);
					$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';

					$used_bill_unt = $bill_unt + $temp_bill_unt;

					//------------------------------------------------------------------------------------



					//validation after submit temporary table for Trial Run

					$checked_Trial_run = mysqli_query($con,"SELECT * FROM prj_amt_trial_details_temp WHERE habitate = '".$habitate."' AND project_id = '".$prj_id."' AND sub_proj_id = '".$sub_prj_id."' AND bill_against = '".$_REQUEST['bill_against_id']."' ");

					/*$checked_Trial_Item = ( $checked_Trial_run->num_rows>0 ) ? "disabled" : '' ;*/
                    $checked_Trial_Item = ( $checked_Trial_run->num_rows>0 ) ? "" : '' ;


					//for temporary edit part value

					if ( isset($_REQUEST['temp_row_id']) ) 

					{

						$checked_Trial_Item = ( $habitate_temp == $habitate ) ? "enabled" : '' ;

						$keep_checked = ( $habitate_temp == $habitate ) ? "checked" : '' ;



						$entered_unit_temp = ( $habitate_temp == $habitate ) ? $res_TR_tempdata->total_unit : '';

						$rate_temp = $res_TR_tempdata->rate ;

						$igst_temp = ( $habitate_temp == $habitate ) ? $res_TR_tempdata->igst : '';

						$cgst_temp = ( $habitate_temp == $habitate ) ? $res_TR_tempdata->cgst : '';

						$sgst_temp = ( $habitate_temp == $habitate ) ? $res_TR_tempdata->sgst : '';

						$GST_val_temp = ( $habitate_temp == $habitate ) ? $res_TR_tempdata->gst_val : '';

						$amount_temp = ( $habitate_temp == $habitate ) ? $res_TR_tempdata->amount : '';

						$basic_raise_temp = ( $habitate_temp == $habitate ) ? $res_TR_tempdata->basic_raise_prcnt : '';

						$tax_amnt_temp = ( $habitate_temp == $habitate ) ? $entered_unit_temp * $rate_temp  : '';



					}



					/*for edit part for billprint request(TRIAL)

					*****************************************/

					if ( isset($_REQUEST['edit_id']) ) 

					{

						$trial_edit_arr = array();

						$edit_habit_sql = mysqli_query($con,"SELECT * 

										FROM prj_amt_trial_details

										WHERE unique_id='".$uniq_id."'  AND habitate='".$habitate."' ");



						foreach ( $edit_habit_sql as $key=> $edit_habit )

						{

							// echo "<pre>";

							// print_r($edit_habit);

							$et = $edit_habit['habitate'];

							$trial_edit_arr["habitate"] = $et;

							$trial_edit_arr["entered_unit".$et] = $edit_habit['total_unit'];

							$trial_edit_arr["rate".$et] = $edit_habit['rate'];

							$trial_edit_arr["igst".$et] = $edit_habit['igst'];

							$trial_edit_arr["cgst".$et] = $edit_habit['cgst'];

							$trial_edit_arr['sgst'.$et] = $edit_habit['sgst'];

							$trial_edit_arr['gst_val'.$et] = $edit_habit['gst_val'];

							$trial_edit_arr['amount'.$et] = $edit_habit['amount'];

							$trial_edit_arr['basic_raise_prcnt'.$et] = $edit_habit['basic_raise_prcnt'];

						}



						$keep_checked = ( in_array($habitate, $trial_edit_arr) ) ? "checked" : '' ;

						$tot_unt_edt = ( in_array($habitate, $trial_edit_arr) ) ? $trial_edit_arr['entered_unit'.$habitate] : '' ;

						$rate_edt = ( in_array($habitate, $trial_edit_arr) ) ? $trial_edit_arr['rate'.$habitate] : $rate ;

						$igst_edt = ( in_array($habitate, $trial_edit_arr) ) ? $trial_edit_arr['igst'.$habitate] : '';

						$cgst_edt = ( in_array($habitate, $trial_edit_arr) ) ? $trial_edit_arr['cgst'.$habitate] : '';

						$sgst_edt = ( in_array($habitate, $trial_edit_arr) ) ? $trial_edit_arr['sgst'.$habitate] : '';

						$GST_val_edt = ( in_array($habitate, $trial_edit_arr) ) ? $trial_edit_arr['gst_val'.$habitate] : '';

						$amount_edt = ( in_array($habitate, $trial_edit_arr) ) ? $trial_edit_arr['amount'.$habitate] : '';

						$basic_raise_edt = ( in_array($habitate, $trial_edit_arr) ) ? $trial_edit_arr['basic_raise_prcnt'.$habitate] : '';

						$taxamt_edt = ( in_array($habitate, $trial_edit_arr) ) ? $tot_unt_edt * $rate_edt  : '' ;

					}

					/****************************************************/

				?>

				<tr class="trialrun_<?= $habitate ?> trialrun_row">

					<td>

						<?php echo $i;?>



						<?php 

						if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

						{

						?>

							<input type="checkbox" name="chk_trail[]" id="chk_trail<?php echo $i;?>" class="chcl chk_trail" value="<?php echo $habitate;?>" <?php echo $checked_Trial_Item; ?> <?php echo $keep_checked; ?> >

						<?php

						}

						else

						{

							if ( $_REQUEST['edit_id']!='' ) //edit after final submit

							{

							?>

								<input type="checkbox" name="chk_trail[]" id="chk_trail<?php echo $i;?>" class="chcl chk_trail" value="<?php echo $habitate;?>" <?php echo $keep_checked; ?> >

							<?php

							}

							else

							{

							?>

								<input type="checkbox" name="chk_trail[]" id="chk_trail<?php echo $i;?>" class="chcl chk_trail" value="<?php echo $habitate;?>" <?php echo $checked_Trial_Item; ?> >

							<?php

							}

						}

						?>

					</td>

					<td>

						<?php echo $fetch->distname;?>

						<input type="hidden" name="dist<?php echo $habitate;?>"  id="dist<?php echo $i;?>"value="<?php echo $fetch->dist;?>">	

					</td>

					<td>

						<?php echo $fetch->blockname;?>

						<input type="hidden" name="block<?php echo $habitate;?>" id="block<?php echo $i;?>" value="<?php echo $fetch->block;?>">

					</td>

					<td>

						<?php echo $fetch->gpname;?>

						<input type="hidden" name="gp<?php echo $habitate;?>" id="gp<?php echo $i;?>" value="<?php echo $fetch->gp;?>">

					</td>

					<td>

						<?php echo $fetch->villagename;?>

						<input type="hidden" name="village<?php echo $habitate;?>" id="village<?php echo $i;?>" value="<?php echo $fetch->village;?>">

					</td>

					<td>

						<b id="BM_name<?= $habitate ?>"><?php echo $habitate;?></b>

						<input type="hidden" name="habitate<?php echo $habitate;?>" id="habitate<?php echo $i;?>" value="<?php echo $habitate;?>">

					</td>

					<td>
						<?php 

						if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

						{

						?>

			            	<input type="text" name="req_basic_pay_trial<?php echo $habitate;?>" id="req_basic_pay_trial<?= $i ?>" class="form-control req_basic_pay" value="<?= $basic_raise_temp ?>" onkeyup="calculate_trial_amount('<?php echo $i; ?>');" >

						<?php

						}

						else

						{

							if ( $_REQUEST['edit_id']!='' ) //edit after final submit

							{

							?>

								<input type="text" name="req_basic_pay_trial<?php echo $habitate;?>" id="req_basic_pay_trial<?= $i ?>" class="form-control req_basic_pay" value="<?= $basic_raise_edt ?>" onkeyup="calculate_trial_amount('<?php echo $i; ?>');" >

							<?php

							}

							else

							{

							?>

								<input type="text" name="req_basic_pay_trial<?php echo $habitate;?>" id="req_basic_pay_trial<?= $i ?>" class="form-control req_basic_pay" value="" onkeyup="calculate_trial_amount('<?php echo $i; ?>');" >

							<?php

							}

						}

						?>

					</td>

					<td>

						<?= $csvn;?>

						<input type="hidden" name="cc_trl_unt<?php echo $habitate;?>" id="cc_trl_unt<?php echo $i;?>" value="<?= $csvn;?>">	

					</td>

					<td>

						<?php 
						
						if ( isset($_REQUEST['temp_row_id']) )
                        {
                            $pending_unit = $csvn - $used_bill_unt + $entered_unit_temp;
                           
                        }
                        else
                        {
                            if ( $_REQUEST['edit_id']!='' )
                            {
                                $pending_unit = $csvn - $used_bill_unt + $tot_unt_edt;
                            }
                            else
                            {
                                $pending_unit = $csvn - $used_bill_unt;
                            }
                        }

						if ($pending_unit<0) 
						{
							echo $pending_unit = 0;
						}
						else
						{
							echo $pending_unit;
						}
                        ?>
                        <input type="hidden" name="total_pend<?php echo $habitate;?>" id="total_pend<?php echo $i;?>" value="<?php echo $pending_unit;?>">
					</td>

					<td>

						<?= $rate ?>

						<input type="hidden" name="rate<?php echo $habitate;?>" id="rate<?php echo $i;?>" value="<?php echo $rate;?>">	

					</td>

					<td>

						<?php

						if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

						{

						?>

	            			<input type="text" name="entered_unit<?php echo $habitate;?>" id="entered_unit<?php echo $i;?>" value="<?= $entered_unit_temp ?>" class="form-control entered_unit_trial"  onkeyup="calculate_trial_amount('<?= $i ?>');trial_unit_validation('<?= $i ?>');" >

						<?php

						}

						else

						{

							if ( $_REQUEST['edit_id']!='' ) //edit after final submit

							{

							?>

								<input type="text" name="entered_unit<?php echo $habitate;?>" id="entered_unit<?php echo $i;?>" value="<?=$tot_unt_edt?>" class="form-control entered_unit_trial"  onkeyup="calculate_trial_amount('<?= $i ?>'); trial_unit_validation('<?= $i ?>');" >

							<?php

							}

							else

							{

							?>

								<input type="text" name="entered_unit<?php echo $habitate;?>" id="entered_unit<?php echo $i;?>" value="" class="form-control entered_unit_trial"  onkeyup="calculate_trial_amount('<?= $i ?>'); trial_unit_validation('<?= $i ?>');" >

							<?php

							}

						}

						?>

					</td>

					<td>

						<?php

						if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

						{

						?>

							<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $habitate;?>" id="tax_amount<?php echo $i;?>" value="<?= $tax_amnt_temp ?>" readonly>

						<?php

						}

						else

						{

							if ( $_REQUEST['edit_id']!='' ) //edit after final submit

							{

							?>

								<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $habitate;?>" id="tax_amount<?php echo $i;?>" value="<?= $taxamt_edt ?>" readonly>

							<?php

							}

							else

							{

							?>

								<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $habitate;?>" id="tax_amount<?php echo $i;?>" value="" readonly>

							<?php

							}

						}

						?>

					</td>

					<td>

						<select class="form-control si<?php echo $habitate;?>" name="igst<?php echo $habitate;?>" id="igst<?php echo $i;?>" style="<?= $igst_pntr_css ?>" onchange="calculate_trail_GST('<?= $i ?>');">

							<option value="">SELECT IGST</option>

							<?php

							$sql_igst = mysqli_query($con,"SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output' ");

							while ( $fetch_igst = mysqli_fetch_object($sql_igst) ) 

							{



								if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

								{

									$Igst_selected = ( $igst_temp==$fetch_igst->id) ? 'selected' : '';

								}

								else

								{

									if ( $_REQUEST['edit_id']!='' ) //edit after final submit

									{

										$Igst_selected = ( $igst_edt==$fetch_igst->id) ? 'selected' : '';

									}

									else

									{

										$Igst_selected = '';

									}

								}



							?>

								<option value="<?php echo $fetch_igst->id;?>" <?= $Igst_selected ?> ><?php echo $fetch_igst->gstslab;?></option>

								<?php

							}

							?>

						</select>

					</td>

					<td>

						<select class="form-control s<?php echo $habitate;?>" name="cgst<?php echo $habitate;?>" id="cgst<?php echo $i;?>" style="<?= $cgst_sgst_css ?>" onchange="calculate_trail_GST('<?= $i ?>');">

							<option value="">SELECT CGST</option>

							<?php

							$sql_cgst = mysqli_query($con,"SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'");

							while( $fetch_cgst = mysqli_fetch_object($sql_cgst) ) 

							{



								if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

								{

									$Cgst_selected = ( $cgst_temp==$fetch_cgst->id) ? 'selected' : '';

								}

								else

								{

									if ( $_REQUEST['edit_id']!='' ) //edit after final submit

									{

										$Cgst_selected = ( $cgst_edt==$fetch_cgst->id) ? 'selected' : '';

									}

									else

									{

										$Cgst_selected = '';

									}

								}



							?>

								<option value="<?php echo $fetch_cgst->id;?>" <?= $Cgst_selected ?> ><?php echo $fetch_cgst->gstslab;?></option>

							<?php

							}

							?>

						</select>

					</td>

					<td>

						<select class="form-control s<?php echo $habitate;?>" name="sgst<?php echo $habitate;?>" id="sgst<?php echo $i;?>" style="pointer-events: none;opacity: 0.4;">

							<option value="">SELECT SGST</option>

							<?php

							$sql_sgst = mysqli_query($con,"SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'");

							while($fetch_sgst = mysqli_fetch_object($sql_sgst)) 

							{



								if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

								{

									$Sgst_selected = ( $sgst_temp==$fetch_sgst->id) ? 'selected' : '';

								}

								else

								{

									if ( $_REQUEST['edit_id']!='' ) //edit after final submit

									{

										$Sgst_selected = ( $sgst_edt==$fetch_sgst->id) ? 'selected' : '';

									}

									else

									{

										$Sgst_selected = '';

									}

								}



							?>

								<option value="<?php echo $fetch_sgst->id;?>" <?= $Sgst_selected ?> ><?php echo $fetch_sgst->gstslab;?></option>

							<?php

							}

							?>

						</select>

					</td>

					<td>

						<?php 

						if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

						{

						?>

							<input type="text" name="gst_val<?php echo $habitate;?>" id="gst_val<?php echo $i;?>" class="form-control gst_val_trial"  readonly value="<?= $GST_val_temp ?>">

						<?php

						}

						else

						{

							if ( $_REQUEST['edit_id']!='' ) //edit after final submit

							{

							?>

								<input type="text" name="gst_val<?php echo $habitate;?>" id="gst_val<?php echo $i;?>" class="form-control gst_val_trial"  readonly value="<?= $GST_val_edt ?>">

							<?php

							}

							else

							{

							?>

								<input type="text" name="gst_val<?php echo $habitate;?>" id="gst_val<?php echo $i;?>" class="form-control gst_val_trial"  readonly value="">

							<?php

							}

						}

						?>

					</td>

					<td>

						<?php 

						if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

						{

						?>

							<input type="text" name="amount<?php echo $habitate;?>" id="amount<?php echo $i;?>" class="form-control amount_trial" readonly value="<?= $amount_temp ?>">

						<?php

						}

						else

						{

							if ( $_REQUEST['edit_id']!='' ) //edit after final submit

							{

							?>

								<input type="text" name="amount<?php echo $habitate;?>" id="amount<?php echo $i;?>" class="form-control amount_trial" readonly value="<?= $amount_edt ?>">

							<?php

							}

							else

							{

							?>

								<input type="text" name="amount<?php echo $habitate;?>" id="amount<?php echo $i;?>" class="form-control amount_trial" readonly value="">

							<?php

							}

						}

						?>

					</td>

		            <!-- <td class="btn-group btn-group-xs"> 

		            	<a href="javascript:void(0)" class="btn btn-info" onclick="trial_new_exist('NEW','<?= $habitate ?>');">DETAIL</a>

		            </td> -->

				</tr>



				<!--<tr class="hiddenRow trialrun_<?= $habitate ?>">

					<td colspan="17">

						<div class="div_new_exist" id="demo_trial_new<?= $habitate ?>" style="display: none;">



    						<div class="row">

					            <div class="col-md-2">

					            	<label>BASIC PREVIOUSLY RAISE %</label>

					            	<input type="text" name="basic_prev_prcnt_trial<?php echo $habitate;?>" id="basic_prev_prcnt_trial<?= $i ?>" class="form-control" value="0" readonly>

					            </div>

					            <div class="col-md-2">

					            	<label>BASIC BALANCE %</label>

					            	<input type="text" name="basic_bal_prcnt_trial<?php echo $habitate;?>" id="basic_bal_prcnt_trial<?= $i ?>" class="form-control" value="100%" readonly>

					            </div>

					            <div class="col-md-2">

					            	<label>BASIC REQUEST %</label>

        							<?php 

									if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

									{

									?>

						            	<input type="text" name="req_basic_pay_trial<?php echo $habitate;?>" id="req_basic_pay_trial<?= $i ?>" class="form-control req_basic_pay" value="<?= $basic_req_temp ?>" onkeyup="calculate_trial_amount('<?php echo $i; ?>');" >

									<?php

									}

									else

									{

										if ( $_REQUEST['edit_id']!='' ) //edit after final submit

										{

										?>

											<input type="text" name="req_basic_pay_trial<?php echo $habitate;?>" id="req_basic_pay_trial<?= $i ?>" class="form-control req_basic_pay" value="<?= $basic_req_edt ?>" onkeyup="calculate_trial_amount('<?php echo $i; ?>');" >

										<?php

										}

										else

										{

										?>

											<input type="text" name="req_basic_pay_trial<?php echo $habitate;?>" id="req_basic_pay_trial<?= $i ?>" class="form-control req_basic_pay" value="" onkeyup="calculate_trial_amount('<?php echo $i; ?>');" >

										<?php

										}

									}

									?>

					            </div>

					            <div class="col-md-2">

					            	<label>GST PREVIOUSLY RAISE %</label>

					            	<input type="text" name="gst_prev_prcnt_trial<?php echo $habitate;?>" id="gst_prev_prcnt_trial<?= $i ?>" class="form-control" value="0" readonly>

					            </div>

					            <div class="col-md-2">

					            	<label>GST BALANCE %</label>

					            	<input type="text" name="gst_bal_prcnt_trial<?php echo $habitate;?>" id="gst_bal_prcnt_trial<?= $i ?>" class="form-control" value="100%" readonly>

					            </div>

					            <div class="col-md-2">

					            	<label>GST REQUEST %</label>

        							<?php 

									if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

									{

									?>

						            	<input type="text" name="req_gst_pay_trial<?php echo $habitate;?>" id="req_gst_pay_trial<?= $i ?>" class="form-control req_gst_pay" value="<?= $gst_req_temp ?>" onkeyup="calculate_trail_GST('<?= $i ?>');">

									<?php

									}

									else

									{

										if ( $_REQUEST['edit_id']!='' ) //edit after final submit

										{

										?>

											<input type="text" name="req_gst_pay_trial<?php echo $habitate;?>" id="req_gst_pay_trial<?= $i ?>" class="form-control req_gst_pay" value="<?= $gst_req_edt ?>" onkeyup="calculate_trail_GST('<?= $i ?>');">

										<?php

										}

										else

										{

										?>

											<input type="text" name="req_gst_pay_trial<?php echo $habitate;?>" id="req_gst_pay_trial<?= $i ?>" class="form-control req_gst_pay" value="100" onkeyup="calculate_trail_GST('<?= $i ?>');">

										<?php

										}

									}

									?>

					            </div>

							</div>



						</div>

					</td>

				</tr>-->

				<?php

				}

			} 

			else

			{

			?>

				<tr class="no_data">

					<td colspan="17">NO DATA FOUND</td>

				</tr>

			<?php

			}

			?>

		</tbody>

	</table>

	<?php

}

?>



<script type="text/javascript">



	$(document).ready(function(){ 



	  	$(".entered_unit_trial").keypress(function(event) {

	      	return isNumberKey(event);

	  	});



	});


	function trial_new_exist(type,habitate)

	{

		if ( type=='NEW' ) 

		{

			$("#demo_trial_new"+habitate).slideToggle();

			// $("#demo_exist"+bms_id).hide();

		}

	}

</script>




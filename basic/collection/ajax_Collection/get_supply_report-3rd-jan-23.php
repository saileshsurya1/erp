<?php require_once('../../config.php'); 

// error_reporting(0);

?>



<?php

// echo "<pre>";

// print_r($_POST);

if( isset($_REQUEST['bill_against_id']) == '2' )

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

	$cgst_sgst_css= ( ($client_gst_1 != $state_gst_1) || ($state_frm != $state_to) ) ? "pointer-events: none;" : '' ;*/ 

	$igst_pntr_css= ( ($state_frm == $state_to) ) ? "pointer-events: none;" : '' ; 

	$cgst_sgst_css= ( ($state_frm != $state_to) ) ? "pointer-events: none;" : '' ; 



	/*for temporary bms edit part for particular record

	****************************************************/

	if ( isset($_REQUEST['temp_row_id']) ) 

	{

		// print_r($_REQUEST);

		$row_id_temp = $_REQUEST['temp_row_id'];

		$bms_id_temp = $_REQUEST['bmsid'];



		$fetch_BMS_tempdata = mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE id = '".$row_id_temp."' AND unique_id = '".$uniq_id."' ");

		$res_BMS_tempdata = mysqli_fetch_object($fetch_BMS_tempdata);



		$habitate_temp=array();

		$fetch_detail_tempdata = mysqli_query($con,"SELECT * FROM prj_billprint_request_temp WHERE bms_id = '".$bms_id_temp."' AND unique_id = '".$uniq_id."' AND bill_against = '".$_REQUEST['bill_against_id']."' ");

		while ( $res_det_tempdata = mysqli_fetch_object($fetch_detail_tempdata) ) 

		{

			$habitate_temp[] = $res_det_tempdata->habitate;

			$habitate_temp['BU_'.$res_det_tempdata->habitate] = $res_det_tempdata->bill_unit;

		}

		// echo "<pre>";

		// print_r($habitate_temp);



	}

	/****************************************************/

?>

	<table class="table table-striped">

		<thead>

			<tr> 

				<th>SL.NO</th>

				<th>BILLING MS</th>

				<th style="width:20%;">PRODUCT DESCRIPTION</th>

				<th>TOTAL UNIT</th>

				<th>RATE</th>

				<th>TAXABLE AMOUNT</th>

				<th>IGST</th>

				<th>CGST</th>

				<th>SGST</th>

				<th>GST VALUE</th>

				<th>AMOUNT</th>

				<th class="detail_BM">DETAILS</th>

			</tr> 

		</thead> 

		<tbody>

			<?php

			$all_bm_suply_data = mysqli_query($con,"SELECT manp_tow.*, bms_sm.bms_supply, bms_sm.bms_supply_desc, bms_sm.id AS bms_Supply_ID

										FROM prj_manpower_tow AS manp_tow

										LEFT JOIN prj_bms_supply_mstr AS bms_sm ON manp_tow.unique_id = bms_sm.unique_id  

										WHERE manp_tow.project_id='".$prj_id."'  AND manp_tow.sproject_id='".$sub_prj_id."' ");

			if ( $all_bm_suply_data->num_rows>0 ) 

			{

				while ( $fch_suply_data = mysqli_fetch_object($all_bm_suply_data) ) 

				{

					$i++;

					$bm_supply_id = $fch_suply_data->bms_Supply_ID;



					$supply_rate = mysqli_query($con,"SELECT suply_valtn.supply_vlu, suply_valtn.supply_basic 

										FROM prj_bms_supply_valuation AS suply_valtn 

										LEFT JOIN prj_bms_valuation AS  BM_valtn ON suply_valtn.unique_id=BM_valtn.unique_id

										WHERE suply_valtn.bms_supply_id = '".$bm_supply_id."' AND BM_valtn.project_id='".$prj_id."' AND BM_valtn.subprj_id='".$sub_prj_id."' ");

					$fetch_supply_rate = mysqli_fetch_object($supply_rate);



					$rate = ( $supply_rate->num_rows > 0 ) ? $fetch_supply_rate->supply_basic : '0' ;



					//validation after submit temporary table for Supply

					$checked_Supply = mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE bms_id = '".$bm_supply_id."' AND project_id = '".$prj_id."' AND sub_proj_id = '".$sub_prj_id."' AND bill_against = '".$_REQUEST['bill_against_id']."' ");

					$checked_Supply_Item = ( $checked_Supply->num_rows>0 ) ? "disabled" : '' ;



					//for temporary edit part value

					if ( isset($_REQUEST['temp_row_id']) ) 

					{

						$checked_Supply_Item = ( $bms_id_temp==$bm_supply_id ) ? "enabled" : '' ;

						$keep_checked = ( $bms_id_temp==$bm_supply_id ) ? "checked" : '' ;



						$tot_unit_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->total_unit : '';

						$rate_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->rate : $rate ;

						$igst_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->igst : '';

						$cgst_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->cgst : '';

						$sgst_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->sgst : '';

						$GST_val_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->gst_val : '';

						$amount_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->amount : '';

						$basic_req_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->basic_req_prcnt : '';

						$gst_req_temp = ( $bms_id_temp==$bm_supply_id ) ? $res_BMS_tempdata->gst_req_prcnt : '';

						$tax_amnt_temp = ( $bms_id_temp==$bm_supply_id ) ? $tot_unit_temp * $rate_temp * ($basic_req_temp/100) : '';



					}



					/*for edit part for billprint request

					*****************************************/

					$supply_edit_arr = array();

					if ( isset($_REQUEST['edit_id']) ) 

					{

						$edit_supply_sql = mysqli_query($con,"SELECT pamd.* 

										FROM prj_billprint AS pbr

										RIGHT JOIN prj_amt_details AS pamd ON pbr.unique_id = pamd.unique_id

										WHERE pbr.project_id='".$prj_id."' AND pbr.sp_id='".$sub_prj_id."' AND pamd.bms_id='".$bm_supply_id."' AND pbr.id='".$_REQUEST['edit_id']."' AND pbr.unique_id='".$uniq_id."' AND pamd.bill_against='".$_REQUEST['bill_against_id']."' ");

						foreach ( $edit_supply_sql as $key=> $edit_supply )

						{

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

							$supply_edit_arr['basic_req_prcnt'.$es] = $edit_supply['basic_req_prcnt'];

							$supply_edit_arr['gst_req_prcnt'.$es] = $edit_supply['gst_req_prcnt'];

						}

						// echo "<pre>";

						// print_r($supply_edit_arr);

						$supply_edit_checked = ( in_array($bm_supply_id, $supply_edit_arr) ) ? "checked" : '' ;

						$tot_unt_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['total_unit'.$bm_supply_id] : '' ;

						$rate_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['rate'.$bm_supply_id] : $rate ;

						$igst_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['igst'.$bm_supply_id] : '';

						$cgst_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['cgst'.$bm_supply_id] : '';

						$sgst_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['sgst'.$bm_supply_id] : '';

						$GST_val_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['gst_val'.$bm_supply_id] : '';

						$amount_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['amount'.$bm_supply_id] : '';

						$basic_req_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['basic_req_prcnt'.$bm_supply_id] : '';

						$gst_req_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $supply_edit_arr['gst_req_prcnt'.$bm_supply_id] : 100;

						$taxamt_edt = ( in_array($bm_supply_id, $supply_edit_arr) ) ? $tot_unt_edt * $rate_edt * ($basic_req_edt/100) : '' ;

					}

					/****************************************************/

					?>

					<tr class="supply_<?= $bm_supply_id ?> supply_row">

						<td>

							<?= $i ?>

							

							<?php 

							if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

							{

							?>

								<input type="checkbox" name="chkc[]" class="chcl"  id="chcc<?= $bm_supply_id ?>" value="<?php echo $fch_suply_data->bms_supply;?>" <?php echo $checked_Supply_Item; ?> <?php echo $keep_checked; ?> >

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="checkbox" name="chkc[]" class="chcl" id="chcl<?= $bm_supply_id ?>" value="<?php echo $fch_suply_data->bms_supply;?>"  <?php echo $supply_edit_checked; ?> >

								<?php

								}

								else

								{

								?>

									<input type="checkbox" name="chkc[]" class="chcl" id="chcc<?= $bm_supply_id ?>" value="<?php echo $fch_suply_data->bms_supply;?>" <?php echo $checked_Supply_Item; ?> >

								<?php

								}

							}

							?>

						</td>

						<td>

							<b id="BM_name<?= $bm_supply_id ?>"><?php echo $fch_suply_data->bms_supply;?></b>

							<input type="hidden" name="bms_id<?php echo $fch_suply_data->bms_supply;?>" value="<?php echo $bm_supply_id;?>">

						</td>

						<td>

							<?php echo $fch_suply_data->bms_supply_desc;?>

							<input type="hidden" name="bms_desc<?php echo $fch_suply_data->bms_supply;?>" id="bms_desc<?php echo $i;?>" value="<?php echo  $fch_suply_data->bms_supply_desc;?>">

						</td>

						<td> 

							<?php 

							if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

							{

							?>

								<input type="text" name="total_unit<?php echo $fch_suply_data->bms_supply;?>" id="total_unit<?= $bm_supply_id ?>" class="form-control total_unit" readonly value="<?php echo $tot_unit_temp; ?>">

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" name="total_unit<?php echo $fch_suply_data->bms_supply;?>" id="total_unit<?= $bm_supply_id ?>" class="form-control total_unit" readonly value="<?= $tot_unt_edt ?>">

								<?php

								}

								else

								{

								?>

									<input type="text" name="total_unit<?php echo $fch_suply_data->bms_supply;?>" id="total_unit<?= $bm_supply_id ?>" class="form-control total_unit" readonly value="">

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

								<input type="text" class="form-control rate" name="rate<?php echo $fch_suply_data->bms_supply;?>" id="rate<?= $bm_supply_id ?>" value="<?php echo $rate_temp;?>" onkeyup="calculate_amount(this.id, '<?php echo $bm_supply_id; ?>');">

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" class="form-control rate" name="rate<?php echo $fch_suply_data->bms_supply;?>" id="rate<?= $bm_supply_id ?>" value="<?= $rate_edt ?>" onkeyup="calculate_amount(this.id, '<?php echo $bm_supply_id; ?>');">

								<?php

								}

								else

								{

								?>

									<input type="text" class="form-control rate" name="rate<?php echo $fch_suply_data->bms_supply;?>" id="rate<?= $bm_supply_id ?>" value="<?= $rate ?>" onkeyup="calculate_amount(this.id, '<?php echo $bm_supply_id; ?>');">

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

		            			<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fch_suply_data->bms_supply;?>" id="tax_amount<?php echo $bm_supply_id;?>" value="<?= $tax_amnt_temp ?>" readonly>

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fch_suply_data->bms_supply;?>" id="tax_amount<?php echo $bm_supply_id;?>" value="<?= $taxamt_edt ?>" readonly>

								<?php

								}

								else

								{

								?>

									<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fch_suply_data->bms_supply;?>" id="tax_amount<?php echo $bm_supply_id;?>" value="" readonly>

								<?php

								}

							}

							?>

	            		</td>

			            <td>

			                <select class="form-control si<?= $fch_suply_data->bms_supply ?>" name="igst<?= $fch_suply_data->bms_supply ?>" id="igst<?= $bm_supply_id ?>"  onchange="calculate_GST('<?= $bm_supply_id ?>', this.value);" style="<?= $igst_pntr_css ?>">

								<option value="">SELECT IGST</option>

								<?php

								$sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";

								$res = mysqli_query($con,$sql_igst);

								while ($fetch_igst = mysqli_fetch_object($res)) 

								{



									if ( isset($_REQUEST['temp_row_id']) ) //for temporary edit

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

	                		<select class="form-control s<?php echo $fch_suply_data->bms_supply;?>" name="cgst<?php echo $fch_suply_data->bms_supply;?>" id="cgst<?= $bm_supply_id ?>" onchange="calculate_GST('<?= $bm_supply_id ?>', this.value);" style="<?= $cgst_sgst_css ?>" >

								<option value="">SELECT CGST</option>

								<?php

								$sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";

								$res1 = mysqli_query($con,$sql_cgst);

								while($fetch_cgst = mysqli_fetch_object($res1)) 

								{



									if ( isset($_REQUEST['temp_row_id']) ) //for temporary edit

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

			                <select class="form-control s<?php echo $fch_suply_data->bms_supply;?>" name="sgst<?php echo $fch_suply_data->bms_supply;?>" id="sgst<?= $bm_supply_id ?>" onchange="calculate_GST('<?= $bm_supply_id ?>', this.value);" style="<?= $cgst_sgst_css ?>" >

								<option value="">SELECT SGST</option>

								<?php

								$sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";

								$res2 = mysqli_query($con,$sql_sgst);

								while($fetch_sgst = mysqli_fetch_object($res2)) 

								{



									if ( isset($_REQUEST['uniq_id']) && isset($_REQUEST['temp_row_id']) ) //for temporary edit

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

							if ( isset($_REQUEST['temp_row_id']) ) //for temporary edit

							{

							?>

								<input type="text" name="gst_val<?php echo $fch_suply_data->bms_supply;?>" id="gst_val<?= $bm_supply_id ?>" class="form-control gst_val"  readonly value="<?= $GST_val_temp ?>">

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" name="gst_val<?php echo $fch_suply_data->bms_supply;?>" id="gst_val<?= $bm_supply_id ?>" class="form-control gst_val"  readonly value="<?= $GST_val_edt ?>">

								<?php

								}

								else

								{

								?>

									<input type="text" name="gst_val<?php echo $fch_suply_data->bms_supply;?>" id="gst_val<?= $bm_supply_id ?>" class="form-control gst_val"  readonly value="">

								<?php

								}

							}

							?>

			            </td>

			            <td>

							<?php

							if ( isset($_REQUEST['temp_row_id']) )  //edit before final submit

							{

							?>

								<input type="text" name="amount<?php echo $fch_suply_data->bms_supply;?>" id="amount<?= $bm_supply_id ?>" class="form-control amount" readonly value="<?= $amount_temp ?>">

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" name="amount<?php echo $fch_suply_data->bms_supply;?>" id="amount<?= $bm_supply_id ?>" class="form-control amount" readonly value="<?= $amount_edt ?>">

								<?php

								}

								else

								{

								?>

									<input type="text" name="amount<?php echo $fch_suply_data->bms_supply;?>" id="amount<?= $bm_supply_id ?>" class="form-control amount" readonly value="">

								<?php

								}

							}

							?>

			            </td>

			            <td class="btn-group btn-group-xs"> 

			            	<a href="javascript:void(0)" class="btn btn-info" onclick="supply_new_exist('NEW','<?= $bm_supply_id ?>');">NEW</a>

			            	<a href="javascript:void(0)" class="btn btn-success"  onclick="supply_new_exist('EXIST','<?= $bm_supply_id ?>');">EXIST</a>

			            </td>

					</tr>



			        <tr class="hiddenRow supply_<?= $bm_supply_id ?>">

	            		<td colspan="12" >



	            			<div class="div_new_exist" id="demo_new<?= $bm_supply_id ?>" style="display: none;">

	    						<div class="row">

						            <div class="col-md-2">

						            	<label>BASIC PREVIOUSLY RAISE %</label>

						            	<input type="text" name="basic_prev_prcnt<?php echo $fch_suply_data->bms_supply;?>" id="basic_prev_prcnt<?= $bm_supply_id ?>" class="form-control" value="0" readonly>

						            </div>

						            <div class="col-md-2">

						            	<label>BASIC BALANCE %</label>

						            	<input type="text" name="basic_bal_prcnt<?php echo $fch_suply_data->bms_supply;?>" id="basic_bal_prcnt<?= $bm_supply_id ?>" class="form-control" value="100%" readonly>

						            </div>

						            <div class="col-md-2">

						            	<label>BASIC REQUEST %</label>

	        							<?php

										if ( isset($_REQUEST['temp_row_id']) ) 

										{

										?>

							            	<input type="text" name="req_basic_pay<?php echo $fch_suply_data->bms_supply;?>" id="req_basic_pay<?= $bm_supply_id ?>" class="form-control req_basic_pay" value="<?= $basic_req_temp ?>" onkeyup="calculate_amount(this.id, '<?php echo $bm_supply_id; ?>');" >

										<?php

										}

										else

										{

											if ( $_REQUEST['edit_id']!='' ) //edit after final submit

											{

											?>

												<input type="text" name="req_basic_pay<?php echo $fch_suply_data->bms_supply;?>" id="req_basic_pay<?= $bm_supply_id ?>" class="form-control req_basic_pay" value="<?= $basic_req_edt ?>" onkeyup="calculate_amount(this.id, '<?php echo $bm_supply_id; ?>');" >

											<?php

											}

											else

											{

											?>

												<input type="text" name="req_basic_pay<?php echo $fch_suply_data->bms_supply;?>" id="req_basic_pay<?= $bm_supply_id ?>" class="form-control req_basic_pay" value="" onkeyup="calculate_amount(this.id, '<?php echo $bm_supply_id; ?>');" >

											<?php

											}

										}

										?>

						            </div>

						            <div class="col-md-2">

						            	<label>GST PREVIOUSLY RAISE %</label>

						            	<input type="text" name="gst_prev_prcnt<?php echo $fch_suply_data->bms_supply;?>" id="gst_prev_prcnt<?= $bm_supply_id ?>" class="form-control" value="0" readonly>

						            </div>

						            <div class="col-md-2">

						            	<label>GST BALANCE %</label>

						            	<input type="text" name="gst_bal_prcnt<?php echo $fch_suply_data->bms_supply;?>" id="gst_bal_prcnt<?= $bm_supply_id ?>" class="form-control" value="100%" readonly>

						            </div>

						            <div class="col-md-2">

						            	<label>GST REQUEST %</label>

	        							<?php

										if ( isset($_REQUEST['temp_row_id']) ) 

										{

										?>

							            	<input type="text" name="req_gst_pay<?php echo $fch_suply_data->bms_supply;?>" id="req_gst_pay<?= $bm_supply_id ?>" class="form-control req_gst_pay" value="<?= $gst_req_temp ?>" onkeyup="calculate_GST('<?= $bm_supply_id ?>', this.value);">

										<?php

										}

										else

										{

											if ( $_REQUEST['edit_id']!='' ) //edit after final submit

											{

											?>

												<input type="text" name="req_gst_pay<?php echo $fch_suply_data->bms_supply;?>" id="req_gst_pay<?= $bm_supply_id ?>" class="form-control req_gst_pay" value="<?= $gst_req_edt ?>" onkeyup="calculate_GST('<?= $bm_supply_id ?>', this.value);">

											<?php

											}

											else

											{

											?>

												<input type="text" name="req_gst_pay<?php echo $fch_suply_data->bms_supply;?>" id="req_gst_pay<?= $bm_supply_id ?>" class="form-control req_gst_pay" value="100" onkeyup="calculate_GST('<?= $bm_supply_id ?>', this.value);">

											<?php

											}

										}

										?>

						            </div>

								</div>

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

										$result2 = mysqli_query($con,"SELECT bill_conv.*, dist.distname, block.blockname, gpanchayat.gpname, village.villagename, bs_mstr.bms_supply

														FROM prj_supplybill_conversion AS bill_conv

														LEFT JOIN prj_district AS dist ON  bill_conv.dist_id = dist.id

														LEFT JOIN prj_block AS block ON  bill_conv.block_id = block.id

														LEFT JOIN prj_gpanchayat AS gpanchayat ON  bill_conv.gp_id = gpanchayat.id

														LEFT JOIN prj_village AS village ON  bill_conv.vllg_id = village.id

														LEFT JOIN prj_bms_supply_mstr AS bs_mstr ON  bill_conv.bms_id = bs_mstr.id

														WHERE bill_conv.bms_id = '".$bm_supply_id."' AND bill_conv.project_id='".$prj_id."' AND bill_conv.sp_id='".$sub_prj_id."' GROUP BY bill_conv.habitate_name");

										$z=1;

										if ( $result2->num_rows > 0 ) 

										{

											while($fetch_bms_supply = mysqli_fetch_object($result2))

											{

												/*for edit part for billprint request

												*****************************************/

												if ( isset($_REQUEST['edit_id']) ) 

												{

													$supl_edit_habit_arr = array();

													$edit_habit_sql = mysqli_query($con,"SELECT * 

																	FROM prj_billprint_request

																	WHERE unique_id='".$uniq_id."' AND bill_against='".$_REQUEST['bill_against_id']."' AND bms_id='".$bm_supply_id."' AND habitate='".$fetch_bms_supply->habitate_name."' ");



													foreach ( $edit_habit_sql as $key=> $edit_habit )

													{

														$supl_edit_habit_arr["bms_id"] = $edit_habit['bms_id'];

														$supl_edit_habit_arr["habitate"] = $edit_habit['habitate'];

														$supl_edit_habit_arr["bill_unit"] = $edit_habit['bill_unit'];

														$supl_edit_habit_arr["value"] = $edit_habit['value'];

														$supl_edit_habit_arr["unique_id"] = $edit_habit['unique_id'];

														$supl_edit_habit_arr["bill_against"] = $edit_habit['bill_against'];

													}

													// echo "<pre>";

													// print_r($supl_edit_habit_arr);

												}

												/****************************************************/    



												$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_supplyadd_conversion WHERE bms_id = '".$bm_supply_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sub_prj_id."' AND habitate = '".$fetch_bms_supply->habitate_name."' ");

												$ft_cnv = mysqli_fetch_object($add_cnv);

												$csvn = $ft_cnv->cnv_cmp; 

												$csvn1 = ( isset($csvn) ) ? $csvn : '0';



												/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)

												**************************************************************************************/

												$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit_EI, BP_req.total_site 

													FROM prj_billprint_request_ei AS BP_req

													LEFT JOIN prj_billprint_ei AS Bprint ON (BP_req.unique_id=Bprint.unique_id)

													WHERE BP_req.bms_id='".$bm_supply_id."' AND BP_req.bill_against='2' AND BP_req.habitate='".$fetch_bms_supply->habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') ");

												$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);



												$sql_fetch_bill_unit = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit, BP_req.total_site 

													FROM prj_billprint_request AS BP_req

													LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id) 

													WHERE BP_req.bms_id='".$bm_supply_id."' AND BP_req.habitate='".$fetch_bms_supply->habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");

												$fetch_bill_unit = mysqli_fetch_object($sql_fetch_bill_unit);



												$bill_unt = ( $fetch_bill_unit_EI->sum_billunit_EI!='' ) ? $fetch_bill_unit_EI->sum_billunit_EI : $fetch_bill_unit->sum_billunit;



												$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(bill_unit) AS sum_billunit_temp 

													FROM prj_billprint_request_temp 

													WHERE bms_id='".$bm_supply_id."' AND habitate='".$fetch_bms_supply->habitate_name."' ");

												$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);



												$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';



												$used_bill_unt = $bill_unt + $temp_bill_unt;

												//---------------------------------------------------------------------------------------

												

												//for temporary edit part value

												if ( isset($_REQUEST['uniq_id']) && isset($_REQUEST['temp_row_id']) ) 

												{

													$checked_S_temp = (	in_array($fetch_bms_supply->habitate_name, $habitate_temp) ) ? 'checked' : '' ;

													$bill_unt_val_temp = (	in_array($fetch_bms_supply->habitate_name, $habitate_temp) ) ? $habitate_temp['BU_'.$fetch_bms_supply->habitate_name] : '' ;

												}

												else if ( isset($_REQUEST['edit_id']) ) 

												{

													$checked_S_temp = (	in_array($fetch_bms_supply->habitate_name, $supl_edit_habit_arr) ) ? 'checked' : '' ;

													$bill_unt_val_temp = (	in_array($fetch_bms_supply->habitate_name, $supl_edit_habit_arr) ) ? $supl_edit_habit_arr["bill_unit"] : '' ;

												}

												else

												{

													$checked_S_temp = '';

												}	

												?>

						                        <tr>

						                            <td>

						                                <input type="checkbox" name="check[]" id="check<?php echo $bm_supply_id.$z; ?>" class="chk<?php echo $bm_supply_id.$z; ?>" value="<?php echo $bm_supply_id.$z;?>" onclick="edit_bill_unit('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');"  <?= $checked_S_temp ?> >

						                                <?php echo $z;?>

						                            </td>



						                            <td>

						                                <?php echo $fetch_bms_supply->distname;?>

						                                <input type="hidden" name="distid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_supply->dist_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_supply->blockname;?>

						                                <input type="hidden" name="blockid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_supply->block_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_supply->gpname;?>

						                                <input type="hidden" name="gpid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_supply->gp_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_supply->villagename;?>

						                                <input type="hidden" name="vllgid<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_supply->vllg_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_supply->habitate_name;?>

						                                <input type="hidden" name="habitname<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_supply->habitate_name;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_supply->bms_supply;?>

						                                <input type="hidden" name="bmsid<?php echo $bm_supply_id.$z;?>" value="<?php echo $bm_supply_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_supply->qty;?>

						                                <input type="hidden" name="quantity<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_supply->qty;?>" id="qnty<?php echo $fch_suply_data->id.$z;?>">

						                            </td>

						                            <td>

						                            	<?php 

						                            	if ( isset($_REQUEST['edit_id']) || isset($_REQUEST['temp_row_id']) ) 

														{

														?>

							                				<input type="text" name="bill_unit<?php echo $bm_supply_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bm_supply_id;?>" id="biu<?php echo $bm_supply_id.$z;?>" onkeyup="calculate_amount('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>'); WS_unit_validation('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');" value="<?= $bill_unt_val_temp ?>" >

														<?php

														}

														else

														{

														?>

							                				<input type="text" name="bill_unit<?php echo $bm_supply_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bm_supply_id;?>" id="biu<?php echo $bm_supply_id.$z;?>" onkeyup="calculate_amount('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>'); WS_unit_validation('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');" >

														<?php

														}

						                            	?>

						                				<input type="hidden" name="cnv_unit<?php echo $bm_supply_id.$z;?>" class="form-control cu<?php echo $bm_supply_id;?>" id="ciu<?php echo $bm_supply_id.$z;?>" value="<?php echo $ft_cnv->cnv_cmp; ?>">

						            				</td>

						                            <td>

						                                <?php

														$pending_unit = $csvn1 - $used_bill_unt;

														echo $pending_unit;

														?>

						                                <input type="hidden" name="pending_unit" id="pnding_unt<?php echo $bm_supply_id.$z;?>" value="<?php echo $pending_unit;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_supply->supply_val; ?>

						                                <input type="hidden" name="supply_val<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_supply->supply_val;?>">

						                            </td>

						        				</tr>

						        				<?php 

						        				$z++;

						    				} 

										}

										else

										{

											?>

											<tr><td colspan="20" style="color: red;font-weight: bold;text-align: center;">NO DATA</td></tr>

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

			else

			{

				?>

				<tr class="no_data">

					<td colspan="15">NO DATA FOUND</td>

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



		$('.bill_unit').prop("readonly",true);

		// $(".div_new_exist").hide(); 



	  	$(".rate, .req_gst_pay, .req_basic_pay, .bill_unit").keypress(function(event) {

	      	return isNumberKey(event);

	  	});



	});



	/*function calculate_amount(get_id, bms_id)

	{

		var unt = $('#biu'+get_id).val();

		var pndg = $('#pnding_unt'+get_id).val();

		var qnty = $('#ciu'+get_id).val();

		var rate = $('#rate'+bms_id).val();

		var req_basic_prcnt = $('#req_basic_pay'+bms_id).val();



    	unt1 = parseInt(unt);

    	qnty1 = parseInt(qnty);

	   	pndg1 = parseInt(pndg);



    	if( unt1 > qnty1 )

    	{

    		alert("Unit Cannot be Grater than quantity");

    		$('#biu'+get_id).val('');

    	}

    	else if( unt1 > pndg1 )

    	{

    		alert("Unit Cannot be Grater than Bill Pending");

    		$('#biu'+get_id).val('');

    	}



    	//total unit

    	var total_unit = tax_amnt = gst_data = 0;



		$(".bill_unit").each(function(){

			if ( $(this).val()!="" ) 

			{

				// console.log($(this).val());

				var sum = $(this).val();

				total_unit += parseInt(sum);

			}



			// console.log(total_unit+' '+rate+' '+req_basic_prcnt);



			tax_amnt = total_unit * rate * (req_basic_prcnt/100);



		});



		$('#total_unit'+bms_id).val(total_unit);

		$('#tax_amount'+bms_id).val(tax_amnt);



		$('#igst'+bms_id).val('');

		$('#cgst'+bms_id).val('');

		$('#sgst'+bms_id).val('');

		$('#gst_val'+bms_id).val('');

		$('#amount'+bms_id).val('');

	}



	function calculate_GST(bms_id, selected_val)

	{

		let igst_val = $('#igst'+bms_id).val();

		let cgst_val = $('#cgst'+bms_id).val();

		let sgst_val = $('#sgst'+bms_id).val();

		let total_unit = $('#total_unit'+bms_id).val();

		let rate = $('#rate'+bms_id).val();

		let req_gst_prcnt = $('#req_gst_pay'+bms_id).val();



		if ( igst_val!='' ) 

		{

			var gst_data = { igst_val:igst_val, tunit:total_unit, rate_vlu:rate, req_gst_prcnt:req_gst_prcnt }

		}



		if ( cgst_val!='' || sgst_val!='' ) 

		{

			var gst_data = { cgst_val:cgst_val, tunit:total_unit, rate_vlu:rate, req_gst_prcnt:req_gst_prcnt }

		}



		$.ajax({

			url:'ajax_Collection/get_gstvalue.php',

			data: gst_data,

			type:'POST',

			beforeSend:function(){

				//alert(this.data);return false;

			},

			success:function(cat){

				var ss = $.trim(cat);

				// alert(ss);

				var spl = ss.split("*");

				if ( igst_val!='' || cgst_val!='' || sgst_val!='' ) 

				{

					$('#gst_val'+bms_id).val(spl[0]);

					$('#amount'+bms_id).val(spl[1]);

				}

				else

				{

					$('#gst_val'+bms_id).val('');

					$('#amount'+bms_id).val('');

				}



				if ( cgst_val!='') 

				{

					$('#sgst'+bms_id).val(spl[2]);

				}

				else

				{

					$('#sgst'+bms_id).val('');

				}

			}

		});

	}



	function edit_bill_unit(check_box_id, bmsid)

	{

		var pend = $('#pnding_unt'+check_box_id).val();

		

     	if(	pend > 0 && $('#check'+check_box_id).is(":checked") )

     	{

			$('#biu'+check_box_id).prop("readonly",false);

		}

		 else

		{

			$('#biu'+check_box_id).attr('readonly', true);

			$('#biu'+check_box_id).val('');

		}



		return calculate_amount(check_box_id, bmsid);

	}*/



	function supply_new_exist(type,bms_id)

	{

		if ( type=='NEW' ) 

		{

			$("#demo_new"+bms_id).slideToggle();

			$("#demo_exist"+bms_id).hide();



			//during edit time 

			$('input[name="check[]"]:checked').each(function(){

				let check_box_id = $(this).val();

			   $('#biu'+check_box_id).prop("readonly",false);

			});

		}



		if ( type=='EXIST' ) 

		{

			$("#demo_exist"+bms_id).slideToggle();

			$("#demo_new"+bms_id).hide();

		}

	}

</script>
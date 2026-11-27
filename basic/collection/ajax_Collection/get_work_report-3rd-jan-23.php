<?php require_once('../../config.php'); ?>



<?php

// echo "<pre>";

// print_r($_POST);

if( isset($_REQUEST['bill_against_id']) == '1')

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

		$row_id_temp = $_REQUEST['temp_row_id'];

		$bms_id_temp = $_REQUEST['bmsid'];



		$fetch_BMW_tempdata = mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE id = '".$row_id_temp."' AND unique_id = '".$uniq_id."' ");

		$res_BMW_tempdata = mysqli_fetch_object($fetch_BMW_tempdata);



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

	<table class="table table-striped" id="df">

		<thead>

			<tr> 

				<th>Sl.NO</th>				

				<th>BILLING MS</th>

				<th>PRODUCT DESCRIPTION</th>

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

			$all_bms_data = mysqli_query($con,"SELECT manp_tow.*, bms_wm.bms_work, bms_wm.bms_work_desc, bms_wm.id AS bms_work_ID

													FROM prj_manpower_tow AS manp_tow

													LEFT JOIN prj_bms_work_mstr AS bms_wm ON manp_tow.unique_id = bms_wm.unique_id 

													WHERE manp_tow.project_id='".$prj_id."' AND manp_tow.sproject_id='".$sub_prj_id."' ");

			if ( $all_bms_data->num_rows > 0 ) 

			{

				while( $fetch = mysqli_fetch_object($all_bms_data) )

				{

					$i++;



					$bms_work_id = $fetch->bms_work_ID;



					$rate_comission = mysqli_query($con,"SELECT work_valu.work_vlu, work_valu.comission_basic 

														FROM prj_bms_work_valuation AS work_valu

														LEFT JOIN prj_bms_valuation AS bms_valu  ON  bms_valu.unique_id = work_valu.unique_id

														WHERE work_valu.bms_work_id = '".$bms_work_id."' AND bms_valu.project_id='".$prj_id."' AND bms_valu.subprj_id='".$sub_prj_id."' ");

					$res_rate_commission = mysqli_fetch_object($rate_comission);



					$rate = ( $rate_comission->num_rows > 0 ) ? $res_rate_commission->comission_basic : '0' ;





					//validation after submit temporary table for work

					$checked_Work = mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE bms_id = '".$bms_work_id."' AND project_id = '".$prj_id."' AND sub_proj_id = '".$sub_prj_id."' AND bill_against = '".$_REQUEST['bill_against_id']."' ");

					$checked_Work_Item = ( $checked_Work->num_rows>0 ) ? "disabled" : '' ;



					//for temporary edit part value

					if ( isset($_REQUEST['temp_row_id']) ) 

					{

						$checked_Work_Item = ( $bms_id_temp==$bms_work_id ) ? "enabled" : '' ;

						$keep_checked = ( $bms_id_temp==$bms_work_id ) ? "checked" : '' ;



						$tot_unit_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->total_unit : '';

						$rate_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->rate : $rate;

						$igst_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->igst : '';

						$cgst_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->cgst : '';

						$sgst_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->sgst : '';

						$GST_val_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->gst_val : '';

						$amount_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->amount : '';

						$basic_req_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->basic_req_prcnt : '';

						$gst_req_temp = ( $bms_id_temp==$bms_work_id ) ? $res_BMW_tempdata->gst_req_prcnt : '';

						$tax_amnt_temp = ( $bms_id_temp==$bms_work_id ) ? $tot_unit_temp * $rate_temp * ($basic_req_temp/100) : '';



					}



					/*for edit part for billprint request

					*****************************************/

					$work_edit_arr = array();

					if ( isset($_REQUEST['edit_id']) ) 

					{

						$edit_work_sql = mysqli_query($con,"SELECT pamd.* 

										FROM prj_billprint AS pbr

										RIGHT JOIN prj_amt_details AS pamd ON pbr.unique_id = pamd.unique_id

										WHERE pbr.project_id='".$prj_id."' AND pbr.sp_id='".$sub_prj_id."' AND pamd.bms_id='".$bms_work_id."' AND pbr.id='".$_REQUEST['edit_id']."' AND pbr.unique_id='".$uniq_id."' AND pamd.bill_against='".$_REQUEST['bill_against_id']."' ");

						foreach ( $edit_work_sql as $key=> $edit_work )

						{

							// echo "<pre>";

							// print_r($edit_work);

							$ew = $edit_work['bms_id'];

							$work_edit_arr["bms_id".$ew] = $edit_work['bms_id'];

							$work_edit_arr['total_unit'.$ew] = $edit_work['total_unit'];

							$work_edit_arr['rate'.$ew] = $edit_work['rate'];

							$work_edit_arr['igst'.$ew] = $edit_work['igst'];

							$work_edit_arr['cgst'.$ew] = $edit_work['cgst'];

							$work_edit_arr['sgst'.$ew] = $edit_work['sgst'];

							$work_edit_arr['gst_val'.$ew] = $edit_work['gst_val'];

							$work_edit_arr['amount'.$ew] = $edit_work['amount'];

							$work_edit_arr['basic_req_prcnt'.$ew] = $edit_work['basic_req_prcnt'];

							$work_edit_arr['gst_req_prcnt'.$ew] = $edit_work['gst_req_prcnt'];

						}



						$work_edit_checked = ( in_array($bms_work_id, $work_edit_arr) ) ? "checked" : '' ;

						$tot_unt_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['total_unit'.$bms_work_id] : '' ;

						$rate_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['rate'.$bms_work_id] : $rate ;

						$igst_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['igst'.$bms_work_id] : '';

						$cgst_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['cgst'.$bms_work_id] : '';

						$sgst_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['sgst'.$bms_work_id] : '';

						$GST_val_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['gst_val'.$bms_work_id] : '';

						$amount_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['amount'.$bms_work_id] : '';

						$basic_req_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['basic_req_prcnt'.$bms_work_id] : '';

						$gst_req_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $work_edit_arr['gst_req_prcnt'.$bms_work_id] : '';

						$taxamt_edt = ( in_array($bms_work_id, $work_edit_arr) ) ? $tot_unt_edt * $rate_edt * ($basic_req_edt/100) : '' ;

					}

					/****************************************************/

					?>

					<tr class="work_<?= $bms_work_id ?> work_row">

						<td>

							<?= $i ?>

							<?php 

							if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

							{

							?>

								<input type="checkbox" name="chkc[]" class="chcl" id="chcl<?= $bms_work_id ?>" value="<?php echo $fetch->bms_work;?>" <?php echo $checked_Work_Item; ?> <?php echo $keep_checked; ?> >

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="checkbox" name="chkc[]" class="chcl" id="chcl<?= $bms_work_id ?>" value="<?php echo $fetch->bms_work;?>"  <?php echo $work_edit_checked; ?> >

								<?php

								}

								else

								{

								?>

									<input type="checkbox" name="chkc[]" class="chcl" id="chcl<?= $bms_work_id ?>" value="<?php echo $fetch->bms_work;?>" <?php echo $checked_Work_Item; ?> >

								<?php

								}

							}

							?>

						</td>

						<td>

							<b id="BM_name<?= $bms_work_id ?>"><?php echo $fetch->bms_work;?></b>

							<input type="hidden" name="bms_id<?php echo $fetch->bms_work;?>" value="<?php echo $bms_work_id;?>">

						</td>

						<td>

							<?php echo $fetch->bms_work_desc;?>

							<input type="hidden" name="bms_desc<?php echo $fetch->bms_work;?>" id="bms_desc<?php echo $i;?>" value="<?php echo  $fetch->bms_work_desc;?>">

						</td>

						<td> 

							<?php 

							if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

							{

							?>

								<input type="text" name="total_unit<?php echo $fetch->bms_work;?>" id="total_unit<?= $bms_work_id ?>" class="form-control total_unit" readonly value="<?php echo $tot_unit_temp; ?>">

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" name="total_unit<?php echo $fetch->bms_work;?>" id="total_unit<?= $bms_work_id ?>" class="form-control total_unit" readonly value="<?= $tot_unt_edt ?>">

								<?php

								}

								else

								{

								?>

									<input type="text" name="total_unit<?php echo $fetch->bms_work;?>" id="total_unit<?= $bms_work_id ?>" class="form-control total_unit" readonly value="">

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

								<input type="text" class="form-control rate" name="rate<?php echo $fetch->bms_work;?>" id="rate<?= $bms_work_id ?>" value="<?php echo $rate_temp;?>" onkeyup="calculate_amount(this.id, '<?php echo $bms_work_id; ?>');" >

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" class="form-control rate" name="rate<?php echo $fetch->bms_work;?>" id="rate<?= $bms_work_id ?>" value="<?php echo $rate_edt;?>" onkeyup="calculate_amount(this.id, '<?php echo $bms_work_id; ?>'); " >

								<?php

								}

								else

								{

								?>

									<input type="text" class="form-control rate" name="rate<?php echo $fetch->bms_work;?>" id="rate<?= $bms_work_id ?>" value="<?php echo $rate;?>" onkeyup="calculate_amount(this.id, '<?php echo $bms_work_id; ?>');" >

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

								<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fetch->bms_work;?>" id="tax_amount<?= $bms_work_id ?>" value="<?= $tax_amnt_temp ?>" readonly>

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fetch->bms_work;?>" id="tax_amount<?= $bms_work_id ?>" value="<?= $taxamt_edt ?>" readonly>

								<?php

								}

								else

								{

								?>

									<input type="text" class="form-control tax_amount" name="tax_amount<?php echo $fetch->bms_work;?>" id="tax_amount<?= $bms_work_id ?>" value="" readonly>

								<?php

								}

							}

							?>

	            		</td>

			            <td>

			                <select class="form-control si<?php echo $fetch->bms_work;?>" name="igst<?= $fetch->bms_work ?>" id="igst<?= $bms_work_id ?>"  onchange="calculate_GST('<?= $bms_work_id ?>', this.value);" style="<?= $igst_pntr_css ?>">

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

	                		<select class="form-control s<?php echo $fetch->bms_work;?>" name="cgst<?php echo $fetch->bms_work;?>" id="cgst<?= $bms_work_id ?>" onchange="calculate_GST('<?= $bms_work_id ?>', this.value);" style="<?= $cgst_sgst_css ?>" >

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

			                <select class="form-control s<?php echo $fetch->bms_work;?>" name="sgst<?php echo $fetch->bms_work;?>" id="sgst<?= $bms_work_id ?>" onchange="calculate_GST('<?= $bms_work_id ?>', this.value);" style="<?= $cgst_sgst_css ?>" >

								<option value="">SELECT SGST</option>

								<?php

								$sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";

								$res2 = mysqli_query($con,$sql_sgst);

								while($fetch_sgst = mysqli_fetch_object($res2)) 

								{

									

									if ( isset($_REQUEST['temp_row_id']) ) //for temporary edit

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

								<input type="text" name="gst_val<?php echo $fetch->bms_work;?>" id="gst_val<?= $bms_work_id ?>" class="form-control gst_val"  readonly value="<?= $GST_val_temp ?>">

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" name="gst_val<?php echo $fetch->bms_work;?>" id="gst_val<?= $bms_work_id ?>" class="form-control gst_val"  readonly value="<?= $GST_val_edt ?>">

								<?php

								}

								else

								{

								?>

									<input type="text" name="gst_val<?php echo $fetch->bms_work;?>" id="gst_val<?= $bms_work_id ?>" class="form-control gst_val"  readonly value="">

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

								<input type="text" name="amount<?php echo $fetch->bms_work;?>" id="amount<?= $bms_work_id ?>" class="form-control amount"  readonly value="<?= $amount_temp ?>">

							<?php

							}

							else

							{

								if ( $_REQUEST['edit_id']!='' ) //edit after final submit

								{

								?>

									<input type="text" name="amount<?php echo $fetch->bms_work;?>" id="amount<?= $bms_work_id ?>" class="form-control amount" readonly value="<?= $amount_edt ?>">

								<?php

								}

								else

								{

								?>

									<input type="text" name="amount<?php echo $fetch->bms_work;?>" id="amount<?= $bms_work_id ?>" class="form-control amount" readonly value="">

								<?php

								}

							}

							?>

			            </td>

			            <td class="btn-group btn-group-xs"> 

			            	<a href="javascript:void(0)" class="btn btn-info" onclick="work_new_exist('NEW','<?= $bms_work_id ?>');">NEW</a>

			            	<a href="javascript:void(0)" class="btn btn-success"  onclick="work_new_exist('EXIST','<?= $bms_work_id ?>');">EXIST</a>

			            </td>

					</tr>	



			        <tr class="hiddenRow work_<?= $bms_work_id ?>">

	            		<td colspan="12" >



	            			<div class="div_new_exist" id="demo_new<?= $bms_work_id ?>" style="display: none;">

	    						<div class="row">

						            <div class="col-md-2">

						            	<label>BASIC PREVIOUSLY RAISE %</label>

						            	<input type="text" name="basic_prev_prcnt<?php echo $fetch->bms_work;?>" id="basic_prev_prcnt<?= $bms_work_id ?>" class="form-control" value="0" readonly>

						            </div>

						            <div class="col-md-2">

						            	<label>BASIC BALANCE %</label>

						            	<input type="text" name="basic_bal_prcnt<?php echo $fetch->bms_work;?>" id="basic_bal_prcnt<?= $bms_work_id ?>" class="form-control" value="100%" readonly>

						            </div>

						            <div class="col-md-2">

						            	<label>BASIC REQUEST %</label>

	        							<?php

										if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

										{

										?>

											<input type="text" name="req_basic_pay<?php echo $fetch->bms_work;?>" id="req_basic_pay<?= $bms_work_id ?>" class="form-control req_basic_pay" value="<?= $basic_req_temp ?>" onkeyup="calculate_amount(this.id, '<?php echo $bms_work_id; ?>');" >

										<?php

										}

										else

										{

											if ( $_REQUEST['edit_id']!='' ) //edit after final submit

											{

											?>

												<input type="text" name="req_basic_pay<?php echo $fetch->bms_work;?>" id="req_basic_pay<?= $bms_work_id ?>" class="form-control req_basic_pay" value="<?= $basic_req_edt ?>" onkeyup="calculate_amount(this.id, '<?php echo $bms_work_id; ?>');" >

											<?php

											}

											else

											{

											?>

												<input type="text" name="req_basic_pay<?php echo $fetch->bms_work;?>" id="req_basic_pay<?= $bms_work_id ?>" class="form-control req_basic_pay" value="" onkeyup="calculate_amount(this.id, '<?php echo $bms_work_id; ?>');" >

											<?php

											}

										}

										?>

						            </div>

						            <div class="col-md-2">

						            	<label>GST PREVIOUSLY RAISE %</label>

						            	<input type="text" name="gst_prev_prcnt<?php echo $fetch->bms_work;?>" id="gst_prev_prcnt<?= $bms_work_id ?>" class="form-control" value="0" readonly>

						            </div>

						            <div class="col-md-2">

						            	<label>GST BALANCE %</label>

						            	<input type="text" name="gst_bal_prcnt<?php echo $fetch->bms_work;?>" id="gst_bal_prcnt<?= $bms_work_id ?>" class="form-control" value="100%" readonly>

						            </div>

						            <div class="col-md-2">

						            	<label>GST REQUEST %</label>

	        							<?php

										if ( isset($_REQUEST['temp_row_id']) ) //edit before final submit

										{

										?>

											<input type="text" name="req_gst_pay<?php echo $fetch->bms_work;?>" id="req_gst_pay<?= $bms_work_id ?>" class="form-control req_gst_pay" value="<?= $gst_req_temp ?>" onkeyup="calculate_GST('<?= $bms_work_id ?>', this.value);">

										<?php

										}

										else

										{

											if ( $_REQUEST['edit_id']!='' ) //edit after final submit

											{

											?>

												<input type="text" name="req_gst_pay<?php echo $fetch->bms_work;?>" id="req_gst_pay<?= $bms_work_id ?>" class="form-control req_gst_pay" value="<?= $gst_req_edt ?>" onkeyup="calculate_GST('<?= $bms_work_id ?>', this.value);">

											<?php

											}

											else

											{

											?>

												<input type="text" name="req_gst_pay<?php echo $fetch->bms_work;?>" id="req_gst_pay<?= $bms_work_id ?>" class="form-control req_gst_pay" value="100" onkeyup="calculate_GST('<?= $bms_work_id ?>', this.value);">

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

						                    <th>WC DATE</th>

						                    <th>VALUE</th>

						                </tr>

						            </thead>

						            <tbody>

										<?php

										$result2 = mysqli_query($con,"SELECT bill_conv.*, dist.distname, block.blockname, gpanchayat.gpname, village.villagename, bw_mstr.bms_work

														FROM prj_bill_conversion AS bill_conv

														LEFT JOIN prj_district AS dist ON  bill_conv.dist_id = dist.id

														LEFT JOIN prj_block AS block ON  bill_conv.block_id = block.id

														LEFT JOIN prj_gpanchayat AS gpanchayat ON  bill_conv.gp_id = gpanchayat.id

														LEFT JOIN prj_village AS village ON  bill_conv.vllg_id = village.id

														LEFT JOIN prj_bms_work_mstr AS bw_mstr ON  bill_conv.bms_id = bw_mstr.id

														WHERE bill_conv.bms_id = '".$bms_work_id."' AND bill_conv.project_id='".$prj_id."' AND bill_conv.sp_id='".$sub_prj_id."' GROUP BY bill_conv.habitate_name");

										$z=1;

										if ( $result2->num_rows > 0 ) 

										{

											while($fetch_bms_work = mysqli_fetch_object($result2))

											{

												/*for edit part for billprint request

												*****************************************/

												if ( isset($_REQUEST['edit_id']) ) 

												{

													$work_edit_habit_arr = array();

													$edit_habit_sql = mysqli_query($con,"SELECT * 

																	FROM prj_billprint_request

																	WHERE unique_id='".$uniq_id."' AND bill_against='".$_REQUEST['bill_against_id']."' AND bms_id='".$bms_work_id."' AND habitate='".$fetch_bms_work->habitate_name."' ");



													foreach ( $edit_habit_sql as $key=> $edit_habit )

													{

														$work_edit_habit_arr["bms_id"] = $edit_habit['bms_id'];

														$work_edit_habit_arr["habitate"] = $edit_habit['habitate'];

														$work_edit_habit_arr["bill_unit"] = $edit_habit['bill_unit'];

														$work_edit_habit_arr["value"] = $edit_habit['value'];

														$work_edit_habit_arr["unique_id"] = $edit_habit['unique_id'];

														$work_edit_habit_arr["bill_against"] = $edit_habit['bill_against'];

													}

													// echo "<pre>";

													// print_r($work_edit_habit_arr);

												}

												/****************************************************/



												$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_add_conversion WHERE bms_id = '".$bms_work_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sub_prj_id."' AND habitate = '".$fetch_bms_work->habitate_name."' ");

												$ft_cnv = mysqli_fetch_object($add_cnv);

												$csvn = $ft_cnv->cnv_cmp; 

												$csvn1 = ( isset($csvn) ) ? $csvn : '0';



												/*FOR BILL UNIT CHECK (check first at EI table then PI table. Also check Temp table)

												*************************************************************************************/

										$sql_bill_unit_EI = mysqli_query($con,"SELECT SUM(BP_req.bill_unit) AS sum_billunit_EI, BP_req.total_site 

													FROM prj_billprint_request_ei AS BP_req

													LEFT JOIN prj_billprint_ei AS Bprint ON (BP_req.unique_id=Bprint.unique_id)

													WHERE BP_req.bms_id='".$bms_work_id."' AND BP_req.bill_against='1' AND BP_req.habitate='".$fetch_bms_work->habitate_name."' AND Bprint.approve_status NOT IN (3, 6, 9) AND Bprint.collection_approve NOT IN ('2', '4', '6') ");

												$fetch_bill_unit_EI = mysqli_fetch_object($sql_bill_unit_EI);



												$sql_fetch_bill_unit = mysqli_query($con,"SELECT BP_req.* 

													FROM prj_billprint_request AS BP_req

													LEFT JOIN prj_billprint AS Bprint ON (BP_req.unique_id=Bprint.unique_id)

													WHERE BP_req.bms_id='".$bms_work_id."' AND BP_req.habitate='".$fetch_bms_work->habitate_name."' AND Bprint.approve_status NOT IN ('3', '6', '9') ");
												foreach ($sql_fetch_bill_unit as $key => $value_bms_bu) 
												{
													$un_id = $value_bms_bu['unique_id'];
													$PI_bu = $value_bms_bu['bill_unit'];

													$check_PI_to_EI = mysqli_query($con,"SELECT BP_req.* 
															FROM prj_billprint_request_ei AS BP_req
															LEFT JOIN prj_billprint_ei AS Bprint ON (BP_req.unique_id=Bprint.unique_id)
															WHERE BP_req.bms_id='".$bms_work_id."' AND BP_req.bill_against='1' AND BP_req.habitate='".$fetch_bms_work->habitate_name."' AND BP_req.unique_id='".$un_id."' Bprint.approve_status NOT IN (3, 6, 9) AND Bprint.collection_approve NOT IN ('2', '4', '6') ");
													$fetch_PI_to_EI = mysqli_fetch_object($check_PI_to_EI);
													$PItoEI_bu = $fetch_PI_to_EI->bill_unit;

													$bill_unt = ( $PItoEI_bu!='' ) ? $PItoEI_bu : $PI_bu;
												}

												$sql_temp_bill_unit = mysqli_query($con,"SELECT SUM(bill_unit) AS sum_billunit_temp 

													FROM prj_billprint_request_temp 

													WHERE bms_id='".$bms_work_id."' AND habitate='".$fetch_bms_work->habitate_name."' ");

												$fetch_temp_bill_unit = mysqli_fetch_object($sql_temp_bill_unit);



												$temp_bill_unt = ( $fetch_temp_bill_unit->sum_billunit_temp!='' ) ? $fetch_temp_bill_unit->sum_billunit_temp : '0';



												$used_bill_unt = $bill_unt + $temp_bill_unt;

												//-----------------------------------------------------------------------------------------



												//for temporary edit part value

												if ( isset($_REQUEST['temp_row_id']) ) 

												{

													$checked_W_temp = (	in_array($fetch_bms_work->habitate_name, $habitate_temp) ) ? 'checked' : '' ;

													$bill_unt_val_temp = (	in_array($fetch_bms_work->habitate_name, $habitate_temp) ) ? $habitate_temp['BU_'.$fetch_bms_work->habitate_name] : '' ;

												}

												else if (isset($_REQUEST['edit_id'])) 

												{

													$checked_W_temp = (	in_array($fetch_bms_work->habitate_name, $work_edit_habit_arr) ) ? 'checked' : '' ;

													$bill_unt_val_temp = (	in_array($fetch_bms_work->habitate_name, $work_edit_habit_arr) ) ? $work_edit_habit_arr["bill_unit"] : '' ;

												}

												else

												{

													$checked_W_temp = '';

												}



												?>

						                        <tr>

						                            <td>

						                                <input type="checkbox" name="check[]" id="check<?php echo $bms_work_id.$z; ?>" class="chk<?php echo $bms_work_id.$z; ?>" value="<?php echo $bms_work_id.$z;?>" onclick="edit_bill_unit('<?php echo $bms_work_id.$z; ?>', '<?php echo $bms_work_id; ?>');" <?= $checked_W_temp ?> >

						                                <?php echo $z;?>

						                            </td>



						                            <td>

						                                <?php echo $fetch_bms_work->distname;?>

						                                <input type="hidden" name="distid<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->dist_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_work->blockname;?>

						                                <input type="hidden" name="blockid<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->block_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_work->gpname;?>

						                                <input type="hidden" name="gpid<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->gp_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_work->villagename;?>

						                                <input type="hidden" name="vllgid<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->vllg_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_work->habitate_name;?>

						                                <input type="hidden" name="habitname<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->habitate_name;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_work->bms_work;?>

						                                <input type="hidden" name="bmsid<?php echo $bms_work_id.$z;?>" value="<?php echo $bms_work_id;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_work->qty;?>

						                                <input type="hidden" name="quantity<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->qty;?>" id="qnty<?php echo $fetch->id.$z;?>">

						                            </td>

						                            <td>

						                            	<?php 

						                            	if ( isset($_REQUEST['edit_id']) || isset($_REQUEST['temp_row_id']) ) 

														{

														?>

							                				<input type="text" name="bill_unit<?php echo $bms_work_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bms_work_id;?>" id="biu<?php echo $bms_work_id.$z;?>" onkeyup="calculate_amount('<?php echo $bms_work_id.$z; ?>', '<?php echo $bms_work_id; ?>'); WS_unit_validation('<?php echo $bms_work_id.$z; ?>', '<?php echo $bms_work_id; ?>');" value="<?= $bill_unt_val_temp ?>" >

														<?php

														}

														else

														{

														?>

							                				<input type="text" name="bill_unit<?php echo $bms_work_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bms_work_id;?>" id="biu<?php echo $bms_work_id.$z;?>" onkeyup="calculate_amount('<?php echo $bms_work_id.$z; ?>', '<?php echo $bms_work_id; ?>'); WS_unit_validation(this.id, '<?php echo $bms_work_id; ?>');">

														<?php

														}

						                            	?>

						                				<input type="hidden" name="cnv_unit<?php echo $bms_work_id.$z;?>" class="form-control cu<?php echo $bms_work_id;?>" id="ciu<?php echo $bms_work_id.$z;?>" value="<?php echo $ft_cnv->cnv_cmp; ?>">

						            				</td>

						                            <td>

						                                <?php

														$pending_unit = $csvn1 - $used_bill_unt;

														echo $pending_unit;

														?>

						                                <input type="hidden" name="pending_unit" id="pnding_unt<?php echo $bms_work_id.$z;?>" value="<?php echo $pending_unit;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_work->complete_date;?>

						                                <input type="hidden" name="complete_date<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->complete_date;?>">

						                            </td>

						                            <td>

						                                <?php echo $fetch_bms_work->work_val; ?>

						                                <input type="hidden" name="work_val<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->work_val;?>">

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



	            			<div class="div_new_exist" id="demo_exist<?= $bms_work_id ?>" style="display: none;">

							  	<table class="" id="prev_record_table">

								    <thead>

								      <th>Sl. No</th>

								      <th>Date</th>

								      <th>Req Qty</th>

								      <th>Basic Previously Raised %</th>

								      <th>Basic Balance %</th>

								      <th>Basic Request %</th>

								      <th>GST Previously Raised %</th>

								      <th>GST Balance %</th>

								      <th>GST Request %</th>

								    </thead>

								    <tbody>

								    	<?php 

								    	$pv_sl= 0;

							    		$prev_record = mysqli_query($con,"SELECT Amtdet.* 

							    							FROM prj_amt_details AS Amtdet 

							    							LEFT JOIN prj_billprint_request AS BP_req ON Amtdet.unique_id = BP_req.unique_id

							    							WHERE Amtdet.bms_id=".$bms_work_id." GROUP BY Amtdet.unique_id");

							    		if ( $prev_record->num_rows>0 ) 

							    		{

								    		while (	$res_prev_record = mysqli_fetch_object($prev_record) ) 

								    		{

								    			// echo "<pre>";print_r($res_prev_record);

								    			$basic_prev_raised = 0;

								    			$basic_bal_prcnt = 100;



								    			$gst_prev_raised = 0;

								    			$gst_bal_prcnt = 100;

								    			$pv_sl++;

								    		?>

										    <tr>

										      	<td><?= $pv_sl ?></td>

										      	<td></td>

										      	<td><?= $res_prev_record->total_unit ?></td>

										      	<td><?= $basic_prev_raised."%" ?></td>

										      	<td><?= $basic_bal_prcnt."%" ?></td>

										      	<td><?= $res_prev_record->basic_req_prcnt."%" ?></td>

										      	<td><?= $gst_prev_raised."%" ?></td>

										      	<td><?= $gst_bal_prcnt."%" ?></td>

										      	<td><?= $res_prev_record->gst_req_prcnt."%" ?></td>

										    </tr>

								    		<?php

								    		}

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

					<td colspan="11">NO DATA FOUND</td>

				</tr>

			<?php

			}

			?>

		</tbody>

	</table>

<?php

} 

?>



<style type="text/css">

	#prev_record_table table {

	  border-collapse: collapse;

	  border-spacing: 0;

	  width: 100%;

	  border: 1px solid #ddd;

	}



	#prev_record_table th, #prev_record_table td {

	  text-align: left;

	  padding: 8px;

	}



	#prev_record_table th

	{

		color: #1000ff;

	}    



	#prev_record_table tr:nth-child(even){background-color: #f2f2f2}



</style>



<script type="text/javascript">

	$(document).ready(function(){



		$('.bill_unit').prop("readonly",true);

		// $(".div_new_exist").hide(); 



	  	$(".rate, .req_gst_pay, .req_basic_pay, .bill_unit").keypress(function(event) {

	      	return isNumberKey(event);

	  	});



	});





	/*function edit_bill_unit(check_box_id, bmsid)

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

	}



	function calculate_amount(get_id, bms_id)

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

	}*/



	function work_new_exist(type,bms_id)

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








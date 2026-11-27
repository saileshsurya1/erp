<?php require_once('../../config.php'); ?>
<?php 
$prj_id = $_POST['prj_id'];
$sub_prj_id = $_POST['subprj_id'];
$bill_frm = $_POST['bill_frm'];
$bscrase_id = $_POST['bscrase_id'];
$bill_against = $_POST['bill_against'];
$edit_id = $_REQUEST['edit_id'];

if ($bill_against==2) {
	$bm_supply_id = $_POST['bms_id'];
}

if ($bill_against==1) {
	$bms_work_id = $_POST['bms_id'];
}

if ($edit_id!='') {
	$prj_billprnt = mysqli_query($con,"SELECT unique_id FROM prj_billprint WHERE id=$edit_id");
	$fetch_bpr = mysqli_fetch_object($prj_billprnt);

	$uniq_id = $fetch_bpr->unique_id;
}
?>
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
		/************* WORK **********/
		if ($bill_against==1) {
			
			$result2 = mysqli_query($con,"SELECT bill_conv.*, dist.distname, block.blockname, gpanchayat.gpname, village.villagename, bw_mstr.bms_work
							FROM prj_bill_conversion AS bill_conv
							LEFT JOIN prj_district AS dist ON  bill_conv.dist_id = dist.id
							LEFT JOIN prj_block AS block ON  bill_conv.block_id = block.id
							LEFT JOIN prj_gpanchayat AS gpanchayat ON  bill_conv.gp_id = gpanchayat.id
							LEFT JOIN prj_village AS village ON  bill_conv.vllg_id = village.id
							LEFT JOIN prj_bms_work_mstr AS bw_mstr ON  bill_conv.bms_id = bw_mstr.id
							WHERE bill_conv.bms_id = '".$bms_work_id."' AND bill_conv.project_id='".$prj_id."' AND bill_conv.sp_id='".$sub_prj_id."' GROUP BY bill_conv.habitate_name");
			$z=1;

			if ( $result2->num_rows > 0 ) {

				while($fetch_bms_work = mysqli_fetch_object($result2)) {

					$habitate = $fetch_bms_work->habitate_name;

					/*for edit part for billprint request
					**************************************************/

					if ( isset($_REQUEST['edit_id']) && $_REQUEST['edit_id']!='') {

						$work_edit_habit_arr = array();
						$edit_habit_sql = mysqli_query($con,"SELECT * FROM prj_billprint_request WHERE unique_id = $uniq_id AND bill_against = $bill_against AND bms_id = $bms_work_id AND habitate='$habitate' ");
						foreach ( $edit_habit_sql as $key=> $edit_habit ) {

							$work_edit_habit_arr["bms_id"] = $edit_habit['bms_id'];
							$work_edit_habit_arr["habitate"] = $edit_habit['habitate'];
							$work_edit_habit_arr["bill_unit"] = $edit_habit['bill_unit'];
							$work_edit_habit_arr["value"] = $edit_habit['value'];
							$work_edit_habit_arr["unique_id"] = $edit_habit['unique_id'];
							$work_edit_habit_arr["bill_against"] = $edit_habit['bill_against'];
							$work_edit_habit_arr["basic_raise_id"] = $edit_habit['basic_raise_id'];
						}

						// echo "<pre>";
						// print_r($work_edit_habit_arr);
					}
					/****************************************************/    

					$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_add_conversion WHERE bms_id = '".$bms_work_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sub_prj_id."' AND habitate = '".$fetch_bms_work->habitate_name."' ");
					$ft_cnv = mysqli_fetch_object($add_cnv);

					$csvn = $ft_cnv->cnv_cmp; 
					$csvn1 = ( isset($csvn) ) ? $csvn : '0';

					//for temporary edit part value

					if ( $_REQUEST['edit_id']!='' ) {

						$checked_W_edt = (	in_array($fetch_bms_work->habitate_name, $work_edit_habit_arr)  && $bscrase_id==$work_edit_habit_arr["basic_raise_id"] ) ? 'checked' : '' ;
						$bill_unt_val_temp = (	in_array($fetch_bms_work->habitate_name, $work_edit_habit_arr) ) ? $work_edit_habit_arr["bill_unit"] : '' ;
						$buw_readonly = (	in_array($fetch_bms_work->habitate_name, $work_edit_habit_arr) ) ? '' : 'readonly' ;
					} else {

						$checked_W_edt = '';
						$buw_readonly = '';
					} ?>

					<tr>

						<td>
							<input type="checkbox" name="check[]" id="check<?php echo $bms_work_id.$z; ?>" class="chk<?php echo $bms_work_id.$z; ?>" value="<?php echo $bms_work_id.$z;?>" onclick="edit_bill_unit('<?php echo $bms_work_id.$z; ?>', '<?php echo $bms_work_id; ?>');" <?= $checked_W_edt ?> >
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
                            <input type="hidden" name="quantity<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->qty;?>" id="qnty<?php echo $fetch_bms_work->id.$z;?>">
                        </td>

						<td>
							<?php 
								if ( $_REQUEST['edit_id']!=''  && $checked_W_edt=='checked' )  { ?>

									 <input type="text" name="bill_unit<?php echo $bms_work_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bms_work_id;?>" id="biu<?php echo $bms_work_id.$z;?>" onkeyup="calculate_amount('<?php echo $bms_work_id.$z; ?>', '<?php echo $bms_work_id; ?>'); WS_unit_validation('<?php echo $bms_work_id.$z; ?>', '<?php echo $bms_work_id; ?>');" value="<?= $bill_unt_val_temp ?>" <?php echo $buw_readonly;?>>
							<?php } else { ?>

									<input type="text" name="bill_unit<?php echo $bms_work_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bms_work_id;?>" id="biu<?php echo $bms_work_id.$z;?>" onkeyup="calculate_amount('<?php echo $bms_work_id.$z; ?>', '<?php echo $bms_work_id; ?>'); WS_unit_validation(<?php echo $bms_work_id.$z; ?>, '<?php echo $bms_work_id; ?>');" readonly>
							<?php } ?>

							<input type="hidden" name="cnv_unit<?php echo $bms_work_id.$z;?>" class="form-control cu<?php echo $bms_work_id;?>" id="ciu<?php echo $bms_work_id.$z;?>" value="<?php echo $ft_cnv->cnv_cmp; ?>">
						</td>

						<td>
							<?php
							$pending_unit = 0;

							$sql_bill_unit = mysqli_query($con,"SELECT habitate, bill_unit, basic_percent, unique_id, 'temp' AS row_type FROM prj_billprint_request_temp  WHERE bms_id=$bms_work_id AND basic_raise_id=$bscrase_id AND habitate='$habitate'AND project_id=$prj_id AND sub_proj_id=$sub_prj_id AND billing_from=$bill_frm AND bill_against=$bill_against 
							    UNION
							    SELECT bpr_req.habitate, bpr_req.bill_unit, bpr_req.basic_percent, bpr.unique_id, 'PI' AS row_type  
							            FROM prj_billprint_request AS bpr_req
							            LEFT JOIN prj_billprint AS bpr ON bpr_req.unique_id = bpr.unique_id 
							            WHERE bpr_req.bms_id = $bms_work_id AND bpr_req.basic_raise_id = $bscrase_id AND bpr_req.habitate='$habitate' AND bpr_req.bill_against = $bill_against AND bpr.project_id = $prj_id AND bpr.sp_id = $sub_prj_id AND bpr.billing_from = $bill_frm AND bpr.approve_status NOT IN ('3', '6', '9') 
							    UNION
							    SELECT bpreq_ei.habitate, bpreq_ei.bill_unit, bpreq_ei.basic_percent, Bprint_dtl.unique_id, 'DEI' AS row_type  
							            FROM prj_billprint_request_ei AS bpreq_ei
							            LEFT JOIN prj_billprint_ei_dtl AS Bprint_dtl ON (bpreq_ei.unique_id=Bprint_dtl.unique_id)
							            LEFT JOIN prj_billprint_ei AS Bprint ON (Bprint_dtl.EI_inv_no=Bprint.EI_inv_no)
							            WHERE bpreq_ei.bms_id = $bms_work_id AND bpreq_ei.basic_raise_id = $bscrase_id AND bpreq_ei.habitate = '$habitate' AND bpreq_ei.bill_against = $bill_against AND Bprint_dtl.bill_type='EI' AND Bprint.project_id = $prj_id AND Bprint.sp_id = $sub_prj_id AND Bprint.billing_from = $bill_frm AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') " );
							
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
															WHERE BP_req.bms_id = $bms_work_id AND BP_req.basic_raise_id = $bscrase_id AND BP_req.habitate='$habitate' AND BP_req.bill_against = $bill_against AND Bprint_dtl.unique_id = $unique_id AND Bprint.project_id = $prj_id AND Bprint.sp_id = $sub_prj_id AND Bprint.billing_from = $bill_frm AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') AND Bprint_dtl.bill_type='PI' ");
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

							if ( $_REQUEST['edit_id']!='' && $checked_W_edt='checked' )  { 
								echo $pending_unit + $bill_unt_val_temp;
							} else{
								echo $pending_unit;
							}
							?>
							<input type="hidden" name="pending_unit" id="pnding_unt<?php echo $bms_work_id.$z;?>" value="<?php echo $pending_unit;?>">
						</td>

						<td>
							<?php echo $fetch_bms_work->work_val; ?>
                            <input type="hidden" name="work_val<?php echo $bms_work_id.$z;?>" value="<?php echo $fetch_bms_work->work_val;?>">
						</td>
					</tr>
					<?php 
					$z++;
				} 
			} else { ?>
				<tr><td colspan="20" style="color: red;font-weight: bold;text-align: center;">NO DATA</td></tr>
			<?php } 
		} 
		/*******************************/
		

		/************* SUPPLY **********/
		if ($bill_against==2) {
			
			$result2 = mysqli_query($con,"SELECT bill_conv.*, dist.distname, block.blockname, gpanchayat.gpname, village.villagename, bs_mstr.bms_supply
							FROM prj_supplybill_conversion AS bill_conv
							LEFT JOIN prj_district AS dist ON  bill_conv.dist_id = dist.id
							LEFT JOIN prj_block AS block ON  bill_conv.block_id = block.id
							LEFT JOIN prj_gpanchayat AS gpanchayat ON  bill_conv.gp_id = gpanchayat.id
							LEFT JOIN prj_village AS village ON  bill_conv.vllg_id = village.id
							LEFT JOIN prj_bms_supply_mstr AS bs_mstr ON  bill_conv.bms_id = bs_mstr.id
							WHERE bill_conv.bms_id = '".$bm_supply_id."' AND bill_conv.project_id='".$prj_id."' AND bill_conv.sp_id='".$sub_prj_id."' GROUP BY bill_conv.habitate_name");
			$z=1;

			if ( $result2->num_rows > 0 ) {

				while($fetch_bms_supply = mysqli_fetch_object($result2)) {

					$habitate = $fetch_bms_supply->habitate_name;

					/*for edit part for billprint request
					**************************************************/

					if ( isset($_REQUEST['edit_id']) && $_REQUEST['edit_id']!='') {

						$supl_edit_habit_arr = array();
						$edit_habit_sql = mysqli_query($con,"SELECT * FROM prj_billprint_request WHERE unique_id = $uniq_id AND bill_against = $bill_against AND bms_id = $bm_supply_id AND habitate = '$habitate' AND basic_raise_id=$bscrase_id");

						foreach ( $edit_habit_sql as $key=> $edit_habit ) {

							$supl_edit_habit_arr["bms_id"] = $edit_habit['bms_id'];
							$supl_edit_habit_arr["habitate"] = $edit_habit['habitate'];
							$supl_edit_habit_arr["bill_unit"] = $edit_habit['bill_unit'];
							$supl_edit_habit_arr["value"] = $edit_habit['value'];
							$supl_edit_habit_arr["unique_id"] = $edit_habit['unique_id'];
							$supl_edit_habit_arr["bill_against"] = $edit_habit['bill_against'];
							$supl_edit_habit_arr["basic_raise_id"] = $edit_habit["basic_raise_id"];
						}

						/*echo "<pre>";print_r($supl_edit_habit_arr);*/
					}
					/****************************************************/    

					$add_cnv = mysqli_query($con,"SELECT SUM(cc) as cnv_cmp FROM prj_supplyadd_conversion WHERE bms_id = '".$bm_supply_id."' AND project_id='".$prj_id."' AND subproject_id ='".$sub_prj_id."' AND habitate = '".$fetch_bms_supply->habitate_name."' ");
					$ft_cnv = mysqli_fetch_object($add_cnv);

					$csvn = $ft_cnv->cnv_cmp; 
					$csvn1 = ( isset($csvn) ) ? $csvn : '0';

					//for temporary edit part value

					if ( $_REQUEST['edit_id']!='' ) {

						$checked_S_edt = (	in_array($fetch_bms_supply->habitate_name, $supl_edit_habit_arr)  && $bscrase_id==$supl_edit_habit_arr["basic_raise_id"] ) ? 'checked' : '' ;
						$bill_unt_val_temp = (	in_array($fetch_bms_supply->habitate_name, $supl_edit_habit_arr) ) ? $supl_edit_habit_arr["bill_unit"] : '' ;
						$bus_readonly = (	in_array($fetch_bms_supply->habitate_name, $supl_edit_habit_arr) ) ? '' : 'readonly' ;
					} else {

						$checked_S_edt = '';
						$bus_readonly = '';
					} ?>

					<tr>

						<td>
							<input type="checkbox" name="check[]" id="check<?php echo $bm_supply_id.$z; ?>" class="chk<?php echo $bm_supply_id.$z; ?>" value="<?php echo $bm_supply_id.$z;?>" onclick="edit_bill_unit('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');"  <?= $checked_S_edt ?> >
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
							<input type="hidden" name="quantity<?php echo $bm_supply_id.$z;?>" value="<?php echo $fetch_bms_supply->qty;?>" id="qnty<?php echo $fetch_bms_supply->id.$z;?>">
						</td>

						<td>
							<?php 
								if ( $_REQUEST['edit_id']!='' && $checked_S_edt=='checked' )  { ?>

									<input type="text" name="bill_unit<?php echo $bm_supply_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bm_supply_id;?>" id="biu<?php echo $bm_supply_id.$z;?>" onkeyup="calculate_amount('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>'); WS_unit_validation('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');" value="<?= $bill_unt_val_temp ?>" <?php echo $bus_readonly;?> >
							<?php } else { ?>

									<input type="text" name="bill_unit<?php echo $bm_supply_id.$z;?>" class="form-control bill_unit bilunt<?php echo $bm_supply_id;?>" id="biu<?php echo $bm_supply_id.$z;?>" onkeyup="calculate_amount('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>'); WS_unit_validation('<?php echo $bm_supply_id.$z; ?>', '<?php echo $bm_supply_id; ?>');" readonly>
							<?php } ?>

							<input type="hidden" name="cnv_unit<?php echo $bm_supply_id.$z;?>" class="form-control cu<?php echo $bm_supply_id;?>" id="ciu<?php echo $bm_supply_id.$z;?>" value="<?php echo $ft_cnv->cnv_cmp; ?>">
						</td>

						<td>
							<?php
							$pending_unit = 0;

							$sql_bill_unit = mysqli_query($con,"SELECT habitate, bill_unit, basic_percent, unique_id, 'temp' AS row_type FROM prj_billprint_request_temp  WHERE bms_id=$bm_supply_id AND basic_raise_id=$bscrase_id AND habitate='$habitate'AND project_id=$prj_id AND sub_proj_id=$sub_prj_id AND billing_from=$bill_frm AND bill_against=$bill_against 
							    UNION
							    SELECT bpr_req.habitate, bpr_req.bill_unit, bpr_req.basic_percent, bpr.unique_id, 'PI' AS row_type  
							            FROM prj_billprint_request AS bpr_req
							            LEFT JOIN prj_billprint AS bpr ON bpr_req.unique_id = bpr.unique_id 
							            WHERE bpr_req.bms_id = $bm_supply_id AND bpr_req.basic_raise_id = $bscrase_id AND bpr_req.habitate='$habitate' AND bpr_req.bill_against = $bill_against AND bpr.project_id = $prj_id AND bpr.sp_id = $sub_prj_id AND bpr.billing_from = $bill_frm AND bpr.approve_status NOT IN ('3', '6', '9') 
							    UNION
							    SELECT bpreq_ei.habitate, bpreq_ei.bill_unit, bpreq_ei.basic_percent, Bprint_dtl.unique_id, 'DEI' AS row_type  
							            FROM prj_billprint_request_ei AS bpreq_ei
							            LEFT JOIN prj_billprint_ei_dtl AS Bprint_dtl ON (bpreq_ei.unique_id=Bprint_dtl.unique_id)
							            LEFT JOIN prj_billprint_ei AS Bprint ON (Bprint_dtl.bill_id=Bprint.id)
							            WHERE bpreq_ei.bms_id = $bm_supply_id AND bpreq_ei.basic_raise_id = $bscrase_id AND bpreq_ei.habitate = '$habitate' AND bpreq_ei.bill_against = $bill_against AND Bprint_dtl.bill_type='EI' AND Bprint.project_id = $prj_id AND Bprint.sp_id = $sub_prj_id AND Bprint.billing_from = $bill_frm AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') " );
							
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
																WHERE BP_req.bms_id = $bm_supply_id AND BP_req.basic_raise_id = $bscrase_id AND BP_req.habitate='$habitate' AND BP_req.bill_against = $bill_against AND Bprint_dtl.unique_id = $unique_id AND Bprint.project_id = $prj_id AND Bprint.sp_id = $sub_prj_id AND Bprint.billing_from = $bill_frm AND Bprint.approve_status NOT IN ('3', '6', '9') AND Bprint.collection_approve NOT IN ('2', '4', '6') AND Bprint_dtl.bill_type='PI' ");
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


							if ( $_REQUEST['edit_id']!='' && $checked_S_edt=='checked' )  { 
								echo $pending_unit + $bill_unt_val_temp;
							} else{
								echo $pending_unit;
							}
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
			} else { ?>
				<tr><td colspan="20" style="color: red;font-weight: bold;text-align: center;">NO DATA</td></tr>
			<?php } 
		} 
		/*******************************/
		?>
	</tbody>
</table>
	
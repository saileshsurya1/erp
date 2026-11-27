<?php

require_once('../../auth.php');

require_once('../../config.php');

// echo "<pre>"; print_r($_POST); 
$sessionid = $_SESSION['ERP_SESS_ID'];

$project_id = $_POST['prj_id'];
$subproj_id = $_POST['subprj_id'];
$type_temp = $_POST['type_temp'];

//$bill_from = $_POST['bill_frm_id'];


if ( $type_temp=='new_temp' ) {

	$get_temp_data = mysqli_query($con,"SELECT * FROM  prj_amt_details_temp WHERE unique_id='".$_POST['uniq_id']."' ");
	$get_temp_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_temp WHERE unique_id='".$_POST['uniq_id']."' "); ?>
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"><h4 style="text-align:Center"><b>New Record Details</b></h4></div>
</div>
	<table class="table table-condensed">
		<thead style="background: #7fffca70;">
		  <tr>
            <th>Sl No.</th>
			<th>DESCRIPTION</th>
		    <th>RATE</th>
			<th>UOM</th>
		    <th>QTY</th>
		    <th>BASIC CONT</th>
		    <th>GST</th>
		    <th>TOTAL BASIC</th>
			<th>TAXABLE AMT</th>
		    <th>TOTAL GST</th>
		    <th>GRAND TOTAL</th>
		    <th>TYPE</th>
		    <th>ACTION</th>
		  </tr>
		</thead>
		<tbody>
			<?php if ( $get_temp_data->num_rows>0 || $get_temp_trial->num_rows>0 ) {
                $y=0;
				while ( $res_temp_data = mysqli_fetch_object($get_temp_data) ) {

					$basic_raise_id = $res_temp_data->basic_raise_id;

					$billing_per = $res_bms_billing->billing_per;

					if ( $res_temp_data->bill_against == '1' ) {

						$bill_against='Work';
					}

					if ( $res_temp_data->bill_against == '2' ) {

						$bill_against='Supply';

						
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

					
					if($res_temp_data->basic_percent>0){
						$billing_per=$res_temp_data->basic_percent;
					}else{
						$billing_per=$res_temp_data->basic_raise_id;
					}
					$sql_uom = "SELECT `id`,`name` FROM `target_mstr_uom` WHERE `tar_cat` = '1' AND id='$res_temp_data->uom'";
					$res_uom = mysqli_query($con,$sql_uom);
					if(mysqli_num_rows($res_uom)){
						$fetch_uom = mysqli_fetch_object($res_uom);
						$uom=$fetch_uom->name;
					}else{
						$uom="";
					}

					$total_basic_temp = ($res_temp_data->rate) * ($res_temp_data->total_unit) ;
					$total_taxble_amt = $total_basic_temp*($billing_per/100);
					$total_GST_temp = $total_taxble_amt * ($gst_intstrate / 100);
					$grand_total_temp = $total_taxble_amt + $total_GST_temp; 
					?>
						
			  		<tr>
					    <td><?= ++$y; ?></td>
						<td><?= $res_temp_data->bms_desc; ?></td>
					    <td><?= $res_temp_data->rate; ?></td>
						<td><?= $uom; ?></td>
					    <td><?= $res_temp_data->total_unit; ?></td>
					    <td><?= $billing_per.'%' ?></td>
					    <td><?= $gst_slab ?></td>
					    <td>
					    	<?= number_format((float)$total_basic_temp, 2, '.', ''); ?>
					    	<input type="hidden" class="t_basic_temp" value="<?= $total_basic_temp ?>">	
					    </td>
						<td>
					    	<?= number_format((float)$total_taxble_amt, 2, '.', ''); ?>
					    	<input type="hidden" class="t_taxble_temp" value="<?= $total_taxble_amt ?>">		
				    	</td>
					    <td>
					    	<?= number_format((float)$total_GST_temp, 2, '.', ''); ?>
					    	<input type="hidden" class="t_gst_temp" value="<?= $total_GST_temp ?>">		
				    	</td>
					    <td>
					    	<?= number_format((float)$grand_total_temp, 2, '.', ''); ?>
					    	<input type="hidden" class="g_total_temp" value="<?= $grand_total_temp ?>">		
				    	</td>
					    <td><?= $bill_against ?></td>
					    <td>
							

					    	<input type="button" class="btn btn-danger btn-outline btn-xs" onclick="direct_remove_record('<?= $_POST['uniq_id'] ?>','<?= $res_temp_data->id ?>', '<?= $res_temp_data->bill_against ?>');" value="DELETE">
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

					$sql_trialuom = "SELECT `id`,`name` FROM `target_mstr_uom` WHERE `tar_cat` = '1' AND id='$res_temp_trial->uom'";
					$res_trialuom = mysqli_query($con,$sql_trialuom);
					if(mysqli_num_rows($res_trialuom)){
						$fetch_trialuom = mysqli_fetch_object($res_trialuom);
						$uom_trial=$fetch_trialuom->name;
					}else{
						$uom_trial="";
					}

					$total_basic_trail_temp = ($res_temp_trial->rate) * ($res_temp_trial->total_unit) ;
					$total_taxble_trial_amt = $total_basic_temp*($basic_raise_prcnt/100);
					$total_GST_trial_temp= $total_taxble_trial_amt * ($gst_intstrate/100);
					$grand_total_trial_temp = $total_taxble_trial_amt + $total_GST_trial_temp;	
                ?>	
			  		<tr>
					    <td><?= ++$y; ?></td>
						<td><?= $res_temp_trial->trial_desc; ?></td>
					    <td><?= $res_temp_trial->rate ?></td>
						<td><?= $uom_trial; ?></td>
					    <td><?= $res_temp_trial->total_unit ?></td>
					    <td><?= $res_temp_trial->basic_raise_prcnt.'%' ?></td> 
					    <td><?= $gst_slab ?></td>
					    <td>
					    	<?= number_format((float)$total_basic_trail_temp, 2, '.', ''); ?>
					    	<input type="hidden" class="t_basic_temp" value="<?= $total_basic_trail_temp ?>">		
				    	</td>
						<td>
					    	<?= number_format((float)$total_taxble_trial_amt, 2, '.', ''); ?>
					    	<input type="hidden" class="t_taxble_temp" value="<?= $total_taxble_trial_amt ?>">		
				    	</td>
					    <td>
					    	<?= number_format((float)$total_GST_trial_temp, 2, '.', ''); ?>
					    	<input type="hidden" class="t_gst_temp" value="<?= $total_GST_trial_temp ?>">		
				    	</td>
					    <td>
					    	<?= number_format((float)$grand_total_trial_temp, 2, '.', ''); ?>
					    	<input type="hidden" class="g_total_temp" value="<?= $grand_total_trial_temp ?>">		
				    	</td>
					    <td>Trail Run</td>
					    <td class="btn-group btn-group-xs">
							

					    	<input type="button" class="btn btn-danger btn-outline btn-xs"  onclick="direct_remove_record('<?= $_POST['uniq_id'] ?>','<?= $res_temp_trial->id ?>', '<?= $res_temp_trial->bill_against ?>')" value="DELETE" >
					    </td>
					</tr>
					<?php
				}

				?>
				<tr>
					<td colspan="7">TOTAL</td>
					<td class="total_basic_temp"></td>
					<td class="total_taxable_temp"></td>
					<td class="total_gst_temp"></td>
					<td colspan="3" class="grand_total_temp"></td>
				</tr>

			<?php } else { ?>

				<tr class="no_data">
					<td  colspan="12">NO DATA FOUND</td>
				</tr>
			<?php } ?>
		</tbody>
	</table>

<?php 
}

if ( $type_temp=='old_dtl' ) {
	if(isset($_POST['bill_type']) && $_POST['bill_type']=="PI"){
	$get_data = mysqli_query($con,"SELECT * FROM  prj_amt_details WHERE unique_id='".$_POST['uniq_id']."' ");
	$get_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details WHERE unique_id='".$_POST['uniq_id']."' ");
	}else{
	$get_data = mysqli_query($con,"SELECT * FROM  prj_amt_details_ei WHERE unique_id='".$_POST['uniq_id']."' ");
	$get_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_ei WHERE unique_id='".$_POST['uniq_id']."' ");
	} 
?>
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"><h4 style="text-align:Center"><b>Record Details</b></h4></div>
</div>
	<table class="table table-condensed">
		<thead style="background: #7fffca70;">
		  <tr>
            <th>Sl No.</th>
			<th>DESCRIPTION</th>
		    <th>RATE</th>
			<th>UOM</th>
		    <th>QTY</th>
		    <th>BASIC CONT</th>
		    <th>GST</th>
		    <th>TOTAL BASIC</th>
			<th>TAXABLE AMT</th>
		    <th>TOTAL GST</th>
		    <th>GRAND TOTAL</th>
		    <th>TYPE</th>
		    <th>ACTION</th>
		  </tr>
		</thead>
		<tbody>
			<?php if ( $get_data->num_rows>0 || $get_trial->num_rows>0 ) {
                $y=0;
				while ( $res_data = mysqli_fetch_object($get_data) ) {

					$basic_raise_id = $res_data->basic_raise_id;

					$billing_per = $res_bms_billing->billing_per;

					if ( $res_data->bill_against == '1' ) {

						$bill_against='Work';
					}

					if ( $res_data->bill_against == '2' ) {

						$bill_against='Supply';

						
					}

					if ( $res_data->igst != '0' ) { //if IGST not null
					
						$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_data->igst."' "); 
						$res_Igst = mysqli_fetch_object($Igst);

						$gst_slab = $res_Igst->gstslab;
						$gst_intstrate = $res_Igst->intstrate;
					}

					if ( $res_data->cgst != '0' && $res_data->sgst != '0') { //if CGST not null				

						$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_data->cgst."' "); 
						$res_Cgst = mysqli_fetch_object($Cgst);

						$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_data->sgst."' "); 
						$res_Sgst = mysqli_fetch_object($Sgst);

						$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
						$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
					}

					
					
					if($res_data->basic_percent>0){
						$billing_per=$res_data->basic_percent;
					}else{
						$billing_per=$res_data->basic_raise_id;
					}
					$sql_uom = "SELECT `id`,`name` FROM `target_mstr_uom` WHERE `tar_cat` = '1' AND id='$res_data->uom'";
					$res_uom = mysqli_query($con,$sql_uom);
					if(mysqli_num_rows($res_uom)){
						$fetch_uom = mysqli_fetch_object($res_uom);
						$uom=$fetch_uom->name;
					}else{
						$uom="";
					}

					$total_basic_wp = ($res_data->rate) * ($res_data->total_unit) ;
					$total_taxble_wp = $total_basic_wp * ($billing_per/100) ;
					$total_GST_wp = ($total_taxble_wp) * ($gst_intstrate / 100);
					$grand_total_wp = $total_taxble_wp + $total_GST_wp; 
					
					?>
						
			  		<tr>
					    <td><?= ++$y; ?></td>
						<td><?= $res_data->bms_desc; ?></td>
					    <td><?= $res_data->rate; ?></td>
						<td><?= $uom; ?></td>
					    <td><?= $res_data->total_unit; ?></td>
					    <td><?= $billing_per.'%' ?></td>
					    <td><?= $gst_slab ?></td>
					    <td>
					    	<?= number_format((float)$total_basic_wp, 2, '.', ''); ?>
					    	<input type="hidden" class="t_basic" value="<?= $total_basic_wp ?>">	
					    </td>
						<td>
					    	<?= number_format((float)$total_taxble_wp, 2, '.', ''); ?>
					    	<input type="hidden" class="t_tax_basic" value="<?= $total_taxble_wp ?>">	
					    </td>
					    <td>
					    	<?= number_format((float)$total_GST_wp, 2, '.', ''); ?>
					    	<input type="hidden" class="t_gst" value="<?= $total_GST_wp ?>">		
				    	</td>
					    <td>
					    	<?= number_format((float)$grand_total_wp, 2, '.', ''); ?>
					    	<input type="hidden" class="g_total" value="<?= $grand_total_wp ?>">		
				    	</td>
					    <td><?= $bill_against ?></td>
					    <td>
							<input type="button" class="btn btn-primary btn-outline btn-xs" onclick="edit_temp_record('<?= $_POST['uniq_id'] ?>','<?= $res_data->id ?>', '<?= $res_data->bill_against ?>');" value ="EDIT">

					    	<input type="button" class="btn btn-danger btn-outline btn-xs" onclick="direct_remove_record_old('<?= $_POST['uniq_id'] ?>','<?= $res_data->id ?>', '<?= $res_data->bill_against ?>');" value="DELETE">
					    </td>
					</tr>
					<?php
				}

				while ( $res_trial = mysqli_fetch_object($get_trial) ) {

					$hsn = '-';
					if(isset($_POST['bill_type']) && $_POST['bill_type']=="EI"){
					$basic_trial_prcnt=$res_trial->basic_req_prcnt;
					}else{
					$basic_trial_prcnt=$res_trial->basic_raise_prcnt;
					}

					if ( $res_trial->igst != '0' ) { //if IGST not null				

						$Igst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Integrated' AND id='".$res_trial->igst."' "); 
						$res_Igst = mysqli_fetch_object($Igst);

						$gst_slab = $res_Igst->gstslab;
						$gst_intstrate = $res_Igst->intstrate;
					}

					if ( $res_trial->cgst != '0' && $res_trial->sgst != '0') { //if CGST not null
				
						$Cgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'Central' AND id='".$res_trial->cgst."' "); 
						$res_Cgst = mysqli_fetch_object($Cgst);

						$Sgst = mysqli_query($con,"SELECT `id`, `gstslab`, `intstrate` FROM `fin_gst_slab` WHERE `iotyp` = 'Output' AND `taxtyp` = 'State' AND id='".$res_trial->sgst."' "); 
						$res_Sgst = mysqli_fetch_object($Sgst);

						$gst_slab = $res_Cgst->gstslab."<br>".$res_Sgst->gstslab;
						$gst_intstrate = $res_Cgst->intstrate + $res_Sgst->intstrate;
					}
					$sql_trialuom = "SELECT `id`,`name` FROM `target_mstr_uom` WHERE `tar_cat` = '1' AND id='$res_trial->uom'";
					$res_trialuom = mysqli_query($con,$sql_trialuom);
					if(mysqli_num_rows($res_trialuom)){
						$fetch_trialuom = mysqli_fetch_object($res_trialuom);
						$uom_trial=$fetch_trialuom->name;
					}else{
						$uom_trial="";
					}

					$total_basic_trail = ($res_trial->rate) * ($res_trial->total_unit) ;
					$total_tax_trial= $total_basic_trail * ($basic_trial_prcnt/100);
					$total_GST_trial= $total_tax_trial * ($gst_intstrate/100);
					$grand_total_trial = $total_tax_trial + $total_GST_trial;	
                ?>	
			  		<tr>
					    <td><?= ++$y; ?></td>
						<td><?= $res_trial->trial_desc; ?></td>
					    <td><?= $res_trial->rate; ?></td>
						<td><?= $uom_trial; ?></td>
					    <td><?= $res_trial->total_unit; ?></td>
					    <td><?= $basic_trial_prcnt.'%' ?></td> 
					    <td><?= $gst_slab ?></td>
					    <td>
					    	<?= number_format((float)$total_basic_trail, 2, '.', ''); ?>
					    	<input type="hidden" class="t_basic" value="<?= $total_basic_trail ?>">		
				    	</td>
						<td>
					    	<?= number_format((float)$total_tax_trial, 2, '.', ''); ?>
					    	<input type="hidden" class="t_tax_basic" value="<?= $total_tax_trial ?>">	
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
							<span>
								<input type="button" class="btn btn-primary btn-outline btn-xs" onclick="edit_temp_record('<?= $_POST['uniq_id'] ?>','<?= $res_trial->id ?>', '3')" value ="EDIT">
							</span>
							<span>
					    	<input type="button" class="btn btn-danger btn-outline btn-xs"  onclick="direct_remove_record_old('<?= $_POST['uniq_id'] ?>','<?= $res_trial->id ?>', '3')" value="DELETE" >
							</span>
					    </td>
					</tr>
				<?php
				}
				?>
				<tr>
					<td colspan="7">TOTAL</td>
					<td class="total_basic"></td>
					<td class="total_tax_basic"></td>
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

		let total_basic_temp = total_taxable_temp = total_gst_temp = grand_total_temp = 0;

		$(".t_basic_temp").each(function(){

			t_basic_temp = $(this).val();
			total_basic_temp += parseFloat(t_basic_temp);

		});

		$(".t_taxble_temp").each(function(){

		t_taxable_temp = $(this).val();
		total_taxable_temp += parseFloat(t_taxable_temp);

		});

		$(".t_gst_temp").each(function(){

			t_gst_temp = $(this).val();
			total_gst_temp += parseFloat(t_gst_temp);

		});

		$(".g_total_temp").each(function(){

			g_total_temp = $(this).val();
			grand_total_temp += parseFloat(g_total_temp);

		});

		$('.total_basic_temp').html( total_basic_temp.toFixed(2) );
		$('.total_taxable_temp').html( total_taxable_temp.toFixed(2) );
		$('.total_gst_temp').html( total_gst_temp.toFixed(2) );
		$('.grand_total_temp').html( grand_total_temp.toFixed(2) );

		// console.log( total_basic );
		let total_basic = total_gst = grand_total = total_taxable_basic = 0;

		$(".t_basic").each(function(){

			t_basic = $(this).val();
			total_basic += parseFloat(t_basic);

		});

		$(".t_tax_basic").each(function(){

		t_tax_basic = $(this).val();
		total_taxable_basic += parseFloat(t_tax_basic);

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
		$('.total_tax_basic').html( total_taxable_basic.toFixed(2) );
		$('.total_gst').html( total_gst.toFixed(2) );
		$('.grand_total').html( grand_total.toFixed(2) );

	});
</script>




<?php 
require_once('../../auth.php');
require_once('../../config.php');
require_once('function.php');
$unqi = $_SESSION['UNIQUE'];
//echo "select orgn from prj_joborder_req where uniqval='$unqi'";
/* $sqls = mysqli_query($con,"select orgn from prj_joborder_req where uniqval='$unqi'") or die(mysqli_error($con));
while($rr2 = mysqli_fetch_object($sqls))
 {
	$orgn = $rr2->orgn;
 } */
?>

<div class="col-lg-12">
						     
<table class="table table-striped table-bordered">
<tr>
<th style="text-align:center;">Sl No.</th>
<th style="text-align:center;">Sub Project</th>
<th style="text-align:center;">Wdescp</th>
<th style="text-align:center;">SAC Code</th>
<th style="text-align:center;">B.M.</th>
<th style="text-align:center;">Quantity</th>
<th style="text-align:center;">UOM</th>
<th style="text-align:center;">Unit Prc</th>
<th style="text-align:center;">Amount</th>
<th style="text-align:center;">GST(%)</th>
<th style="text-align:center;">GST</th>
<th style="text-align:center;">Total</th>
</tr>
<?php

$cnt = 0;
$gsttot = 0;
$totam = 0;
$unittot = 0;
$totval = 0;
$cgst = 0;
$sgst = 0;

$sql = mysqli_query($con,"select x.*,y.sub_bms,y.id as sbid from prj_joborder_req_temp x, prj_sub_bms y where x.status=0 and x.bm = y.id and x.uniqid='$unqi'") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	$id = $row->id;
	$proj_id = $row->proj_id;
	$sub_proj_id = $row->sub_proj_id;
	$wdescp = $row->wdescp;
	$ssc_code = $row->ssc_code;
	$bm = $row->sub_bms;
	$qty = $row->qty;
	$uom = $row->uom;
	$unit_price = $row->unit_price;
	$total_amnt = $row->total_amnt;
	$gst_percnt = $row->gst_percnt;
	$gst_val = $row->gst_val;
	$tot_val = $row->tot_val;
	
	$gsttot += $gst_val;
	$totam += $total_amnt;
	$unittot += $unit_price;
	$totval += $tot_val;
	
	$cnt++;
	//$projnm = getDtls($con,'pname','prj_project','id',$proj_id);
	$subprojnm = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);
	$cgst = ($gsttot/2);
	$sgst = ($gsttot/2);
	?>
	<tr>
<td><?php echo $cnt; ?></td>
<td><?php echo $subprojnm; ?>
	<input type="hidden" name="spj[]" id="spj" value="<?php echo $row->sub_proj_id; ?>">
</td>
<td><?php echo $wdescp; ?>
<input type="hidden" name="desc[]" id="desc" value="<?php echo $row->wdescp; ?>"></td>
<td><?php echo $ssc_code; ?>
<input type="hidden" name="sac_code[]" id="sac_code" value="<?php echo $row->ssc_code; ?>"></td>
<td><?php echo $bm; ?>
<input type="hidden" name="bm_id[]" id="bm_id" value="<?php echo $row->sbid; ?>"></td>
<td><?php echo $qty; ?>
<input type="hidden" name="qt[]" id="qt" value="<?php echo $row->qty; ?>"></td>
<td><?php echo $uom; ?>
<input type="hidden" name="uom[]" id="uom" value="<?php echo $row->uom; ?>"></td>
<td><?php echo $unit_price; ?>
<input type="hidden" name="unt_prc[]" id="unt_prc" value="<?php echo $row->unit_price; ?>"></td>
<td><?php echo $total_amnt; ?>
<input type="hidden" name="total_amnt[]" id="total_amnt" value="<?php echo $row->total_amnt; ?>"></td>
<td><?php echo $gst_percnt; ?>
<input type="hidden" name="gst_percnt[]" id="gst_percnt" value="<?php echo $row->gst_percnt; ?>"></td>
<td><?php echo $gst_val; ?>
<input type="hidden" name="gst_val[]" id="gst_val" value="<?php echo $row->gst_val; ?>"></td>
<td><?php echo $tot_val; ?>
<input type="hidden" name="tot_val[]" id="tot_val" value="<?php echo $row->tot_val; ?>"></td>
</tr>
	<?php
}
?>
<tr>
<td></td>
<td style="text-align:center;"><b>IGST</b></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td style="text-align:center;">-</td>
<td></td>
</tr>
<tr>
<td></td>
<td style="text-align:center;"><b>CGST</b></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td style="text-align:center;"><?php echo $cgst; ?></td>
<td></td>
</tr>
<tr>
<td></td>
<td style="text-align:center;"><b>SGST</b></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td style="text-align:center;"><?php echo $sgst; ?></td>
<td></td>
</tr>
<tr>
<td></td>
<td style="text-align:center;"><b>Total</b></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td style="text-align:center;"><?php echo $unittot; ?></td>
<td style="text-align:center;"><?php echo $totam; ?></td>
<td></td>
<td style="text-align:center;"><?php echo $gsttot; ?></td>
<td style="text-align:center;"><?php echo $totval; ?></td>
</tr>
<tr>
<td></td>
<td style="text-align:center;"><b>In words</b></td>
<td style="text-align:right;" colspan="10"><?php echo AmountInWords($totval); ?></td>
</tr>
<tr>
<td></td>
<td style="text-align:center;"><b>Standerd terms & condition</b></td>
<td style="text-align:center;" colspan="10">Term & Condition</td>
</tr>
</table>
 </div>	

<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
$unqi = $_GET['unqi'];
?>
						     
<table class="table table-striped table-bordered">
<tr>
<th style="text-align:center;">Sl No.</th>
<th style="text-align:center;">Sub Project</th>
<th style="text-align:center;">Wdescp</th>
<th style="text-align:center;">B.M.</th>
<th style="text-align:center;">Quantity</th>
<th style="text-align:center;">UOM</th>
<th style="text-align:center;">Unit Prc</th>
<th style="text-align:center;">Amount</th>
<th style="text-align:center;">GST(%)</th>
<th style="text-align:center;">GST</th>
<th style="text-align:center;">Total</th>
<th style="text-align:center;">Delete</th>
</tr>
<?php

$cnt = 0;
$gsttot = 0;
$totam = 0;
$unittot = 0;
$totval = 0;
$cgst = 0;
$sgst = 0;

$sql = mysqli_query($con,"select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms y where x.status=1 and x.uniqcode='$unqi' AND x.bm = y.id") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	$rcid = $row->id;
	$sub_proj_id = $row->sub_proj_id;
	$work_descp = $row->work_descp;
	$bm = $row->sub_bms;
	$qty = $row->qty;
	$uom = $row->uom;
	$unit_price = $row->unit_price;
	$total_amnt = $row->total_amnt;
	$gst_percnt = $row->gst_percent;
	$gst_val = $row->gstval;
	$tot_val = $row->total;
	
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
<td><?php echo $subprojnm; ?></td>
<td><?php echo $work_descp; ?></td>
<td><?php echo $bm; ?></td>
<td><?php echo $qty; ?></td>
<td><?php echo $uom; ?></td>
<td><?php echo $unit_price; ?></td>
<td><?php echo $total_amnt; ?></td>
<td><?php echo $gst_percnt; ?></td>
<td><?php echo $gst_val; ?></td>
<td><?php echo $tot_val; ?></td>
<td style="text-align:center;">
<a href="javascript:rcDelete('<?php echo $rcid; ?>')" >
<i class="fa fa-trash" aria-hidden="true"></i>
</a>
</td>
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
<td style="text-align:center;">-</td>
<td></td>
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
<td style="text-align:center;"><?php echo $cgst; ?></td>
<td></td>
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
<td style="text-align:center;"><?php echo $sgst; ?></td>
<td></td>
<td></td>
</tr>
<tr>
<td></td>
<td style="text-align:center;"><b>Total</b></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td style="text-align:center;"><?php echo $unittot; ?></td>
<td style="text-align:center;"><?php echo $totam; ?></td>
<td></td>
<td style="text-align:center;"><?php echo $gsttot; ?></td>
<td style="text-align:center;"><?php echo $totval; ?></td>
<td style="text-align:center;"></td>
</tr>
<tr>
<td></td>
<td style="text-align:center;"><b>In words</b></td>
<td style="text-align:right;" colspan="10"><?php echo AmountInWords($totval); ?></td>
</tr>
<tr>
<td></td>
<td style="text-align:center;"><b>Standerd terms & condition</b></td>
<td style="text-align:right;" colspan="10">There have no terms & condition from administrator ........</td>
</tr>
</table>
						
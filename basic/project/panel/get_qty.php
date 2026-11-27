<?php include("../../config.php"); ?>
<?php
if(isset($_POST['vendor_id'])) {
	$id = $_POST['vendor_id'];
	$p_id = $_POST['prj'];
	$jo = $_POST['jo'];
	$spj = $_POST['spj'];
}if(isset($_POST['vni']) && isset($_POST['vendor_id'])){
	$vni = $_POST['vni'];
	//echo "HELLO";
}
	if(isset($_POST['vendor_id'])) { ?>

		<table class="table table-bordered" style="border: 3px double #2e5f77;">
			<thead>
				<tr style="font-weight: bold;">
					<td>Sl. No</td>
					<td>BMS</td>
					<td>JO Qty</td>
					<td>Assigned Qty</td>
					<td>Available Qty</td>
				</tr>
			</thead>
			<tbody>
				<?php
					$vn_qr = mysqli_query($con,"SELECT y.`qty` as jqt, z.`id`, z.`sub_bms` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y, `prj_sub_bms` z WHERE x.`jon` = '$jo' AND x.`uniqval` = y.`uniqcode` AND y.`bm` = z.`id` ");
					
					$k = 1;
					while($ft_qr = mysqli_fetch_object($vn_qr)){

				?>
				<tr>
					<td><?php echo $k; ?></td>
					<td><?php echo $ft_qr->sub_bms; ?></td>
					<td><?php echo $ft_qr->jqt; ?></td>
					<td>
						<?php
							$bm_qry = mysqli_query($con,"SELECT SUM(y.`qty`) as smqt FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = $id AND x.`vendor_jo` = $jo AND x.`unique_id` = y.`unique_id` AND y.`bms` = $ft_qr->id ");
							$ftc_bms = mysqli_fetch_object($bm_qry);

							$stn = $ftc_bms->smqt; 
							echo $stn;
						?>
					</td>
					<td>
						<?php
							$av_qty = $ft_qr->jqt - $stn;
							echo $av_qty;
						?>
					</td>
				</tr>
				<?php $k++; } ?>
			</tbody>
		</table>

<?php } ?>





<?php include("../config.php"); ?>

<div class="table-responsive">
  <table class="table table-striped">
    <thead>
			<tr> 
				<th>#</th>
        <th>Vendor Name</th>
        <th>Financial Year</th>
				<th>Month</th>
				<th>TDS Rate</th>
        <th>TDS Amount</th>
				<th>Operations</th>
			</tr>
		</thead> 
    <tbody>
		<?php
			if(isset($_POST['vendor']) && isset($_POST['fnyr'])) {

				$vndrid = mysqli_real_escape_string($con, $_POST['vendor']);
				$fyr = mysqli_real_escape_string($con, $_POST['fnyr']);
				$nxtyr = $fyr + 1;

				$sql = "SELECT x.*, y.vendor_name FROM `fin_tds_vendor` x, `prj_vendor` y WHERE x.`vendor_id`=y.`id` AND x.`vendor_id`='$vndrid'";

				$res = mysqli_query($con, $sql);

				$i = 0;
				if (mysqli_num_rows($res) > 0) {
					while ($row = mysqli_fetch_object($res)) {
		?>

			<tr>
				<td><?php echo $i; ?></td>
				<td><?php echo $row->vendor_name; ?></td>
				<td><?php echo "April ".$fyr." - March ".$nxtyr; ?></td>
				<td>
					<?php
						$tdsdtls = mysqli_query($con, "SELECT * FROM `fin_tds_details` WHERE `unq_code`='$row->unique_code' AND `tds_date` BETWEEN '$fyr-04-01' AND '$nxtyr-03-31'");
						$a = 1;
						while ($fthmnth = mysqli_fetch_object($tdsdtls)) {
							$tdsdt = explode("-", $fthmnth->tds_date);

							switch ($tdsdt[1]) {
								case 01:
									echo $a.". "."January"."</br>";
									break;

								case 02:
									echo $a.". "."February"."</br>";
									break;

								case 03:
									echo $a.". "."March"."</br>";
									break;

								case 04:
									echo $a.". "."April"."</br>";
									break;

								case 05:
									echo $a.". "."May"."</br>";
									break;

								case 06:
									echo $a.". "."June"."</br>";
									break;

								case 07:
									echo $a.". "."July"."</br>";
									break;

								case 08:
									echo $a.". "."August"."</br>";
									break;

								case 09:
									echo $a.". "."September"."</br>";
									break;

								case 10:
									echo $a.". "."October"."</br>";
									break;

								case 11:
									echo $a.". "."November"."</br>";
									break;

								case 12:
									echo $a.". "."December"."</br>";
									break;
								
								default:
									echo "NA";
							}
							$a++;
						}
					?>
				</td>
				<td>
					<?php
						$trate = mysqli_query($con, "SELECT `tdsrate` FROM `fin_tds_details` WHERE `unq_code`='$row->unique_code'");
						$b = 1;
						while ($fthrate = mysqli_fetch_object($trate)) {
							echo $b.". "."$fthrate->tdsrate"." %</br>";
							$b++;
						}
					?> 
				</td>
				<td>
					<?php
						$tamt = mysqli_query($con, "SELECT `tdsamt` FROM `fin_tds_details` WHERE `unq_code`='$row->unique_code'");
						$c = 1;
						while ($fthamt = mysqli_fetch_object($tamt)) {
							echo $c.". &#8377; "."$fthamt->tdsamt"."</br>";
							$c++;
						}
					?>
				</td>
				<td>
					<a href="addtds.php?id=<?php echo $row->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
		      <a href="vwtds.php?id=<?php echo $row->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
				</td>
			</tr>

		<?php $i++; } } else { ?>

			<tr align='center'>
				<td colspan="7">No Records Found</td>
			</tr>
		<?php } } ?>
		</tbody>
	</table>
</div>
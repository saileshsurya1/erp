<?php include("../config.php"); ?>

<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
			<tr> 
				<th>#</th>
        <th>Transaction Date</th>
				<th>Credit Amount</th>
				<th>Debit Amount</th>
			</tr>
		</thead> 
    <tbody>
		<?php
			if(isset($_POST['lgrtype']) && isset($_POST['lgof'])) {

				$lgrtype = mysqli_real_escape_string($con, $_POST['lgrtype']);
				$lgof = mysqli_real_escape_string($con, $_POST['lgof']);

				$sqlres = mysqli_query($con, "SELECT * FROM `fin_ledger` WHERE `ledger_type`='$lgrtype' AND `person_id`='$lgof' ORDER BY `created_on` asc");

				if (mysqli_num_rows($sqlres) > 0) {
					while ($row = mysqli_fetch_object($sqlres)) {
						$i = 1;
		?>

			<tr>
				<td><?php echo $i; ?></td>
				<td><?php echo $row->transac_dt; ?></td>
				<td>
					<?php 
            if ($row->transac_type == "Credit") {
              echo "&#8377; ".$row->transac_amt;
            }
          ?>
				</td>
				<td>
					<?php 
            if ($row->transac_type == "Debit") {
              echo "&#8377; ".$row->transac_amt;
            }
          ?>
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
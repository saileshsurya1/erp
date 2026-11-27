<?php require_once('../../config.php'); ?>

<?php session_start(); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function() {
    $('#searchings').DataTable({      
      // stateSave: true
    }); 
  });
</script>

<div class="table-responsive">
  <table class="table table-striped table-bordered" id="searchings">
    <thead>
			<tr> 

												<th>#</th>
    											<th>Tender Number</th>
                          
                          <th>Costing Completion Date</th>
                          <th>Ageing</th>
						              <th>Approval stages</th>
    											<th>Operations</th> 
											</tr> 
		</thead> 
    <tbody>
		<?php
			if($_SESSION['ERP_SESS_ID'] == 42){
		    $qry = "y.`empid`='1'";
		}else{
		    $qry = "y.`empid`= '$_SESSION[ERP_SESS_ID]'";
		}
              			
				
				$sql = "SELECT x.*, x.id as cstid, y.* FROM `tend_costing` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Costing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND $qry AND x.`status`='1' ORDER BY x.`created_on` DESC";

				$res = mysqli_query($con, $sql);

				if (mysqli_num_rows($res) > 0) {
					$i = 1;
					while ($fetch = mysqli_fetch_object($res)) {
		?>

			<tr>
											<td><?php echo $i; ?></td>
								<td><?php echo $fetch->tndrnum; ?></td>
								
                <td><?php echo $fetch->cmplindt; ?></td>
                <td><?php echo $fetch->ageing;  ?></td>
				<td>
				<?php
			                		if ($fetch->approval_stage == 1) {
			                			echo "1st Stage";
			                		}

			                		else if ($fetch->approval_stage == 2) {
			                			echo "2nd Stage";
			                		}
			                		else {
			                			echo "3rd Stage";
			                		}
			                	?>
			                	
				
				</td>
                
								<td nowrap>
												<a href="../tender/vwcosting.php?id=<?php echo $fetch->cstid; ?>" class="btn btn-primary btn-xs"><b>View Costing</b></a>											
											</td>

										</tr>
		<?php $i++; } } else { ?>
			<tr align='center'>
				<td colspan="14">No Records Found</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div>
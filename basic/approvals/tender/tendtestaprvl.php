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
                        <th>Testing Eng</th>
                        <th>Complition Date</th>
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
              			
				$sql = "SELECT x.*, x.id as tstid, y.* FROM `tend_testing` x, `tend_final_approval` y, `tend_techbid` z WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Testing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND $qry AND x.`status`='1' AND  x.`unique_code`=z.`unique_code` ORDER BY x.`created_on` DESC";                

				$res = mysqli_query($con, $sql);

				if (mysqli_num_rows($res) > 0) {
					$i = 1;
					while ($fetch = mysqli_fetch_object($res)) {
		?>

			<tr>
								<td><?php echo $i; ?></td>
								<td><?php echo $fetch->tndrnum; ?></td>
                <td>
                  <?php  $tsteng= $fetch->testengg;

                  $teqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tsteng' AND `status`='1'");
                                            $fthce = mysqli_fetch_object($teqr);
                                            echo $fthce->fullname;

                 ?>
                </td>

                      <td><?php echo $fetch->cmplindt_t; ?></td>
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
												<a href="../tender/vwtesting.php?id=<?php echo $fetch->tstid; ?>" class="btn btn-primary btn-xs"><b>View Testing</b></a>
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
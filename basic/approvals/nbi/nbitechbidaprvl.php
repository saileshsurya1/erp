<?php require_once('../../config.php'); ?>
<?php session_start(); ?>

<script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		<link rel="shortcut icon" href="../images/favicon.png" />
		<!--Clock-->
		<script src="../js/clock.js" type="text/javascript"></script>
		<!--//Clock-->

		<script>
		  $(document).ready(function(){
				$('[data-toggle="tooltip"]').tooltip();
		  });
		</script>

<link href="../css/startmin.css" rel="stylesheet">

<div class="table-responsive">
  <table class="table table-striped table-bordered" id="searchings">
    <thead>
			<tr> 

												<th>#</th>
    											<th>Tender Number</th> 
    											<th>Bid Eng.</th>
    											<th>JV Required</th>
												<th>Check List Prepared</th>
						                        <th>Approval stages</th>
    											<th>Operations</th>
											</tr> 
		</thead> 
    <tbody>
		<?php
			
              			
				
                $sql = "SELECT x.*, x.id as tbdid, y.* FROM `nbi_techbid` x, `nbi_final_approval` y WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`created_on` DESC";

				$res = mysqli_query($con, $sql);

				if (mysqli_num_rows($res) > 0) {
					$i = 1;
					while ($fetch = mysqli_fetch_object($res)) {
		?>

			<tr>
								<td><?php echo $i; ?></td>
								<td><?php echo $fetch->nbinum; ?></td> 
								<td><?php $bengt =$fetch->bidengg;
                  $bengtqury = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$bengt' AND `status`='1'");
                  $ftchbd = mysqli_fetch_object($bengtqury);
                  echo $ftchbd->fullname;
                ?></td>
								<td><?php echo $fetch->jvrq; ?></td>
								<td><?php echo $fetch->chklst; ?></td>
                
                <td>
			                	<?php
			                		if ($fetch->approval_stage == 1) {
			                			echo "1st Stage";
			                		}
									else if ($fetch->approval_stage == 2) {
			                			echo "2nd Stage";
			                		}
			                		else if($fetch->approval_stage == 3){
			                			echo "3rd Stage";
			                		}
			                		else if($fetch->approval_stage == 4 && $fetch->bid_status == 1){
			                			echo "Bid Pending";
			                		}
			                		
			                	?>
			                </td>
               
				<td nowrap>
					<a href="../nbi/vwtechbid.php?id=<?php echo $fetch->tbdid; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Tech Bid</b></a>
					<?php if ($fetch->empid == $_SESSION['ERP_SESS_ID'] && $fetch->bid_status == 0) { ?>
					<!-- <a href="../nbi/aprvtbiding.php?stgaprvl=<?php //echo $fetch->tbdid; ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a> -->

					<!-- <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $fetch->tbdid; ?>">Recheck</button> -->
						<?php //} ?>
						<?php //if($fetch->bid_status == 1) {?>

						<!-- <a href="../nbi/aprvtbiding.php?bidapv=<?php //echo $fetch->tbdid; ?>" class="btn btn-success btn-xs" name="bidapv" id="bidapv" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a> -->
						<!-- <a href="aprvtbiding.php?bidapv=<?php //echo $fetch->tbdid; ?>" class="btn btn-success btn-xs" name="bidapv" id="bidapv" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a> -->

					<!-- <button type="button" class="btn btn-danger btn-xs" name="rjctbidapv" id="rjctbidapv<?php //echo $fetch->tbdid; ?>">Recheck</button> -->
				
					<?php } ?>
				
				</td>
							
			</tr>
					<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rjctaprvl<?php echo $fetch->tbdid; ?>').on('click', function(event) {
                          jQuery('#reject<?php echo $fetch->tbdid; ?>').toggle('show');
                        });
                      });
                    </script>

					<tr>
						<td colspan="7">
							<div id="reject<?php echo $fetch->tbdid; ?>" style="display: none;">
							<form method="post" class="forms-sample">
							<div class="row">
								<input type="hidden" name="tbdid" id="tbdid" value="<?php echo $fetch->tbdid; ?>">
								<input type="hidden" name="stg_id" id="stg_id" value="<?php echo $fetch->approval_stage; ?>">
								<div class="col-lg-8">
							<div class="form-group">
							<label for="rjctn" style="color: #de140e;">Recheck Reason</label>
							<textarea class="form-control" name="rjctn" id="rjctn" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
							</div>
						</div>
						<div class="col-lg-4">
							<input type="submit" name="rejection" id="rejection" value="Submit & Recheck" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
						</div>
							</div>
							</form>
						</div>
						</td>
					</tr>
					
					<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#cancletnd<?php echo $fetch->tbdid; ?>').on('click', function(event) {
                          jQuery('#cancel<?php echo $fetch->tbdid; ?>').toggle('show');
                        });
                      });
                    </script>

							<tr>
					            <td colspan="712">
					              <div id="cancel<?php echo $fetch->tbdid; ?>" style="display: none;">
					              	<form method="post" class="forms-sample">
				                    <div class="row">
				                    	<input type="hidden" name="tbdid" id="tbdid" value="<?php echo $fetch->tbdid; ?>">
				                    	<input type="hidden" name="stg_id" id="stg_id" value="<?php echo $fetch->approval_stage; ?>">
				                    	<div class="col-lg-8">
	                              <div class="form-group">
	                                <label for="cancelrea" style="color: #de140e;">Cancel Reason</label>
	                                <textarea class="form-control" name="cancelreason" id="cancelreason" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to cancel it"></textarea>
	                              </div>
	                            </div>
	                            <div class="col-lg-4">
	                              <input type="submit" name="cancelation" id="cancelation" value="Cancel Reason" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
	                            </div>
				                    </div>
				                  </form>
			                  </div>
					            </td>
					        </tr>  

		<?php $i++; } } else { ?>
			<tr align='center'>
				<td colspan="14">No Records Found</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>

	<script type="text/javascript">
	
		$("#rejection").click(function(){	
		
			var tbdid = $('#tbdid').val();
			var rjctn = $('#rjctn').val();
			var stg_id = $('#stg_id').val(); 	
			$.ajax({				
				url:"nbi/nbitechbidaprvlrecheck.php",
				data:{tbdid:tbdid,rjctn:rjctn,stg_id:stg_id},
				type:'POST',
				success:function(result) {
				var res = $.trim(result);
				$("#aprvSection").html(res);
				alert(res);
				}
			});
		});
		
	</script>
</div>
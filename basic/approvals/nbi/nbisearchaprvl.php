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

		
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">



<div class="table-responsive">
  <table class="table table-striped table-bordered" id="searchings">
    <thead>
			<tr> 

												<th>#</th>

												<th>Tender Number</th> 

												<th>Segment Type</th>

						                        <th>Estimated Cost (INR)</th>

						                        <th>Pre-Bid Meeting Date & Time</th>
                      
												<th>Operations</th> 
											</tr> 
		</thead> 
    <tbody>
		<?php
			
              			
				

				$sql = "SELECT x.*, x.id as srchid, y.* FROM `nbi_searching` x, `nbi_final_approval` y WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0'  AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`id` DESC";

				$res = mysqli_query($con, $sql);

				if (mysqli_num_rows($res) > 0) {
					$i = 1;
					while ($fetch = mysqli_fetch_object($res)) {
		?>

			<tr>
				<td><?php echo $i; ?></td>

				<td><?php echo $fetch->nbinum; ?></td> 

				<td><?php echo $fetch->segment; ?></td>

				<td>&#8377; <?php echo $fetch->inrecost; ?></td>

				<td><?php echo $fetch->bidmeetdt; ?></td>

				<td nowrap>
				
						<a href="../nbi/vwsearching.php?id=<?php echo $fetch->srchid; ?>" class="btn btn-primary btn-xs"><b>View</b></a>
						
						
						<?php if ($fetch->empid == $_SESSION['ERP_SESS_ID'] && $fetch->final_approval== '0') { ?>

						<a href="../nbi/aprvsearching.php?stgaprvl=<?php echo $fetch->srchid; ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a>


						<button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $fetch->srchid; ?>">Recheck</button>

						
						<button type="button" class="btn btn-danger btn-xs" name="cancletnd" id="cancletnd<?php echo $fetch->srchid; ?>">Cancel</button>

						<?php } ?>

						<?php if ($fetch->final_approval== '1') {?>

						<button type="button" class="btn btn-success btn-xs" name="asgntecbid" id="asgntecbid<?php echo $fetch->srchid; ?>">Assign</button>
						<?php } ?>
				</td>
			</tr>

			<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rjctaprvl<?php echo $fetch->srchid; ?>').on('click', function(event) {
                          jQuery('#reject<?php echo $fetch->srchid; ?>').toggle('show');
                        });
                      });
                    </script>

                    <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#cancletnd<?php echo $fetch->srchid; ?>').on('click', function(event) {
                          jQuery('#cancel<?php echo $fetch->srchid; ?>').toggle('show');
                        });
                      });
                    </script>

					<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#asgntecbid<?php echo $fetch->srchid; ?>').on('click', function(event) {
                          jQuery('#asigntec<?php echo $fetch->srchid; ?>').toggle('show');
                        });
                      });
                    </script>


					          <tr>

					           <td colspan="7">

					           <div id="reject<?php echo $fetch->srchid; ?>" style="display: none;">

					             <form method="post" class="forms-sample">

				                  <div class="row">

				                    <input type="hidden" name="srchid" id="srchid" value="<?php echo $fetch->srchid; ?>">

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

                            	<tr>

					            <td colspan="7">

					              <div id="cancel<?php echo $fetch->srchid; ?>" style="display: none;">

					              	<form method="post" class="forms-sample">

				                    <div class="row">

				                    <input type="hidden" name="csrchid" id="csrchid" value="<?php echo $fetch->srchid; ?>">

				                   <div class="col-lg-8">

	                              <div class="form-group">

	                                <label for="canlrsn" style="color: #de140e;">Cancel Reason</label>

	                                <textarea class="form-control" name="canlrsn" id="canlrsn" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to cancel it"></textarea>

	                              </div>

	                            </div>

	                            <div class="col-lg-4">

	                              <input type="submit" name="rcancel" id="rcancel" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">

	                            </div>

				                    </div>

				                  </form>

			                  </div>

					            </td>

					          </tr> 

							  <tr>

							  <td colspan="7">

				         <div id="asigntec<?php echo $fetch->srchid; ?>" style="display: none;">

					    <form method="post" class="forms-sample">

					    <div class="row">

					    <input type="hidden" name="srchid" id="srchid" value="<?php echo $fetch->srchid; ?>">

					     <input type="hidden" name="tnd_numm" id="tnd_numm" value="<?php echo $fetch->tndrnum; ?>">

					     <input type="hidden" name="assign_by" id="assign_by" value="<?php echo $_SESSION['ERP_SESS_ID'] ?>">

			           <div  class="col-lg-4">

                      <div class="form-group">

                        <label for="bideng">Alloted Bidding Engineer</label>
				  
                     <select name="bideng" class="form-control" id="bideng" rows="3" style="resize: none;">
                      <option value="">--- Select Bidding Engineer ---</option>
                         <?php
                         $bidqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                           while ($getbid = mysqli_fetch_object($bidqry)) {
                           echo "<option value='".$getbid->id."'>".$getbid->fullname."</option>";
                          }
                        ?>
                    </select>

                  </div>

                  </div> 

				      <div class="col-lg-4">

	                        <input type="submit" name="assign" id="assign" value="Submit & Assign" class="btn btn-danger mr-2" style="margin-top: 21px; font-weight: bolder;">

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
		$("#rcancel").click(function(){		
			var csrchid = $('#csrchid').val();
			var canlrsn = $('#canlrsn').val();
			$.ajax({				
				url:"nbi/nbisearchaprvlcancel.php",
				data:{csrchid:csrchid,canlrsn:canlrsn},
				type:'POST',
				success:function(result) {
				var res = $.trim(result);
				$("#aprvSection").html(res);
				alert(res);
				}
			});
		});

		$("#rejection").click(function(){	

			var rjctn = $('#rjctn').val();
			var srchid = $('#srchid').val();
			var stg_id = $('#stg_id').val();			

			
			$.ajax({				
				url:"nbi/nbisearchaprvlrecheck.php",
				data:{rjctn:rjctn,srchid:srchid,stg_id:stg_id},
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
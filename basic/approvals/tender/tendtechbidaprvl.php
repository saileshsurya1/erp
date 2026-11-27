<?php require_once('../../auth.php'); ?>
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

<script>
//   $(document).ready(function() {
//     $('#searchings').DataTable({      
//       // stateSave: true
//     }); 
//   });
</script>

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
		if($_SESSION['ERP_SESS_ID'] == 42){
		    $qry = "y.`empid`='1'";
		}else{
		    $qry = "y.`empid`= '$_SESSION[ERP_SESS_ID]'";
		}
			$apprvqr = mysqli_query($con,"SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Tech Bidding' AND `status`='1'");
      		$getemp = mysqli_fetch_object($apprvqr);
			  if($getemp->thstgemp != $_SESSION['ERP_SESS_ID'] || $_SESSION['ERP_SESS_ID'] != 42){
				$sql = mysqli_query($con,"SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y,`mstr_emp` m WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND m.`id` = x.`bidengg` AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`bid_status` !='2'  AND(x.`final_approval`='0' OR x.`final_approval`='1') AND x.`approval_stage` != '4' AND y.`status`='0' AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' AND m.`status` = '1' ORDER BY x.`created_on` DESC");
				
			  } else{		
						// This will show only 3rd stage and bid pending stage to k.k sir
				$sql = mysqli_query($con,"SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y,`mstr_emp` m WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND m.`id` = x.`bidengg` AND x.`id`=y.`fmid` AND x.`approval_stage`= y.`aprvlstg`  AND x.`bid_status` !='2'  AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`aprvlstg` IN ('3','4') AND (y.`status`='0') AND $qry AND x.`status`='1' AND m.`status` = '1' ORDER BY x.`created_on` DESC");
				// echo "SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y,`mstr_emp` m WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND m.`id` = x.`bidengg` AND x.`id`=y.`fmid` AND x.`approval_stage`= y.`aprvlstg`  AND x.`bid_status` !='2'  AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`aprvlstg` IN ('3','4') AND (y.`status`='0') AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' AND m.`status` = '1' ORDER BY x.`created_on` DESC";
			  }
              			
				// Previous
                // $sql = "SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`created_on` DESC";

				// $res = mysqli_query($con, $sql);
        
				if (mysqli_num_rows($sql) > 0) {
					$i = 1;
					while ($fetch = mysqli_fetch_object($sql)) {
		?>

			<tr>
								<td><?php echo $i; ?></td>
								<td><?php echo $fetch->tndrnum; ?></td> 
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
               
								<!-- <td nowrap>
								<a href="../tender/vwtechbid.php?id=<?php //echo $fetch->tbdid; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Tech Bid</b></a>
								
								</td> -->
								<td nowrap>
					<a href="../tender/vwtechbid.php?id=<?php echo $fetch->tbdid; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Tech Bid</b></a>
					<?php if ($fetch->empid == $_SESSION['ERP_SESS_ID'] && $fetch->bid_status == 0) { ?>
					<!-- <a href="../tender/aprvtbiding.php?stgaprvl=<?php // echo $fetch->tbdid; ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a> -->

					<!-- <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php // echo $fetch->tbdid; ?>">Recheck</button> -->
						<?php } ?>
						<?php if($fetch->bid_status == 1) {?>

						<!-- <a href="../tender/aprvtbiding.php?bidapv=<?php // echo $fetch->tbdid; ?>" class="btn btn-success btn-xs" name="bidapv" id="bidapv" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a> -->
						<!-- <a href="aprvtbiding.php?bidapv=<?php //echo $fetch->tbdid; ?>" class="btn btn-success btn-xs" name="bidapv" id="bidapv" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a> -->

					<!-- <button type="button" class="btn btn-danger btn-xs" name="rjctbidapv" id="rjctbidapv<?php //echo $fetch->tbdid; ?>">Recheck</button> -->
					<?php } ?>
					<!-- <button type="button" class="btn btn-info btn-xs" name="cancletnd" id="cancletnd<?php //echo $fetch->tbdid; ?>">Cancel</button> -->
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

					<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rjctaprvl<?php echo $fetch->tbdid; ?>').on('click', function(event) {
                          jQuery('#reject<?php echo $fetch->tbdid; ?>').toggle('show');
                        });
                      });
                    </script>

					<tr>
					            <td colspan="712">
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


					<script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rjctbidapv<?php echo $fetch->tbdid; ?>').on('click', function(event) {
                          jQuery('#rejecta<?php echo $fetch->tbdid; ?>').toggle('show');
                        });
                      });
                    </script>
					            <td colspan="12">
					              <div id="rejecta<?php echo $fetch->tbdid; ?>" style="display: none;">
					              	<form method="post" class="forms-sample">
				                    <div class="row">
				                    	<input type="hidden" name="tbdida" id="tbdida" value="<?php echo $fetch->tbdid; ?>">
				                    	<input type="hidden" name="stg_ida" id="stg_ida" value="<?php echo $fetch->approval_stage; ?>">
				                    	<div class="col-lg-8">
	                              <div class="form-group">
	                                <label for="rjctna" style="color: #de140e;">Recheck Reason</label>
	                                <textarea class="form-control" name="rjctna" id="rjctna" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
	                              </div>
	                            </div>
	                            <div class="col-lg-4">
	                              <input type="submit" name="rejectiona" id="rejectiona" value="Submit & Recheck" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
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
		$("#cancelation").click(function(){		
			var tbdid = $('#tbdid').val();
			var cancelreason = $('#cancelreason').val();
			var stg_id = $('#stg_id').val();

			$.ajax({				
				url:"tender/tendtechbidaprvlcancel.php",
				data:{tbdid:tbdid,cancelreason:cancelreason,stg_id:stg_id},
				type:'POST',
				success:function(result) {
				var res = $.trim(result);
				$("#aprvSection").html(res);
				alert(res);
				}
			});
		});

		$("#rejection").click(function(){	
		
			var tbdid = $('#tbdid').val();
			var rjctn = $('#rjctn').val();
			var stg_id = $('#stg_id').val();			
			$.ajax({				
				url:"tender/tendtechbidaprvlrecheck.php",
				data:{tbdid:tbdid,rjctn:rjctn,stg_id:stg_id},
				type:'POST',
				success:function(result) {
				var res = $.trim(result);
				$("#aprvSection").html(res);
				alert(res);
				}
			});
		});
		$("#rejectiona").click(function(){	
		
			var tbdida = $('#tbdida').val();
			var rjctna = $('#rjctna').val();
			var stg_ida = $('#stg_ida').val();			
			$.ajax({				
				url:"tender/tendtechbidpendingrecheck.php",
				data:{tbdida:tbdida,rjctna:rjctna,stg_ida:stg_ida},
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
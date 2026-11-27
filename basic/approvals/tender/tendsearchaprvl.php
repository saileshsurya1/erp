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
<?php
 $history="-1"; // Variable set for History back to just 1 recent page.

 if (isset($_POST['stgaprvl'])) { 

		$frmid = $_GET['stgaprvl'];

		$curemp = $_SESSION['ERP_SESS_ID'];	

		$created_on = date('Y-m-d H:i:s');

		$srchqr = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `id`='$frmid'");

		$fthstg = mysqli_fetch_object($srchqr);

		$aprvstg = $fthstg->approval_stage;

		$updfstg = mysqli_query($con, "UPDATE `tend_final_approval` SET `status`='1',`created_on`='$created_on' WHERE `fmtype`='Searching' AND `fmid`='$frmid' AND `empid`='$curemp' AND `aprvlstg`='$aprvstg'");
		
 		if ($aprvstg == 1){
			$updsrch = mysqli_query($con, "UPDATE `tend_searching` SET `final_approval`='1' WHERE `id`='$frmid'");			
		}
		else {
		$updsrch = mysqli_query($con, "UPDATE `tend_searching` SET `approval_stage`='0' WHERE `id`='$frmid'");
		}
		$msg = "<p style='color:#15b53d;'><strong>The Searching Has Been Approved</strong></p>";
  }
?>


  <?php
           if (isset($_POST['assign']))
		   { //For Assign Bid eng.	
           	 $srchid = mysqli_real_escape_string($con, $_POST['srchid']);
			  
	          $bideng = mysqli_real_escape_string($con, $_POST['bideng']);

	          $tnd_numm= mysqli_real_escape_string($con, $_POST['tnd_numm']);

	          $assign_by =$_SESSION['ERP_SESS_ID'];

	          $assign_date  = date('Y-m-d');

	          $create_on  = date('Y-m-d H:i:s');
	   
         $updtsr = "UPDATE `tend_searching` SET `bideng`='$bideng' WHERE `is_bid_done`= '0' AND `id`=".$srchid; 
		 $updsql = mysqli_query($con, $updtsr);
		 if($updsql) 
		 {
		 	$bengquery= "INSERT INTO `tend_techbid_re_assign`(`srch_id`,`tnd_numm`,`assign_date`, `assign_to`, `assign_by`, `create_on`, `status`) VALUES ('$srchid','$tnd_numm','$assign_date','$bideng','$assign_by','$create_on','1')";

		 	$instbeng= mysqli_query($con,$bengquery);

		 $msg = "Assign Bidding Engineer successfully";

		 }

        else {

         $msg = "Problem occurs during updation of Bidding Engineer";

         }

		   }
          	   
		  ?>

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
				$sql = "SELECT x.*, x.id as srchid, y.* FROM `tend_searching` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0'  AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`id` DESC";

				$res = mysqli_query($con, $sql);

				if (mysqli_num_rows($res) > 0) {
				$i = 1;
				while ($fetch = mysqli_fetch_object($res)) {
		?>

			<tr>
				<td><?php echo $i; ?></td>

				<td><?php echo $fetch->tndrnum; ?></td> 

				<td><?php echo $fetch->segment; ?></td>

				<td>&#8377; <?php echo $fetch->inrecost; ?></td>

				<td><?php echo $fetch->bidmeetdt; ?></td>

				<td nowrap>
				
				<a href="../tender/vwsearching.php?id=<?php echo $fetch->srchid; ?>" class="btn btn-primary btn-xs"><b>View</b></a>
				<?php if ($fetch->empid == $_SESSION['ERP_SESS_ID'] && $fetch->final_approval== '0') { ?>

				<a href="../tender/aprvsearching.php?stgaprvl=<?php echo $fetch->srchid; ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a>

				<button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $fetch->srchid; ?>">Recheck</button>

				<button type="button" class="btn btn-danger btn-xs" name="cancletnd" id="cancletnd<?php echo $fetch->srchid; ?>">Cancel</button>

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

								$dte  = date('Y-m-d');                     
				
								$result1 = mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE department_id= '1' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");
								while($prfq=mysqli_fetch_object($result1)){
								if($prfq->ref_id==0) {
								$emp_id = $prfq->emp_name;                          
								$bidqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`= '$emp_id' ORDER BY `fullname` ASC");
								} else {
								$bidqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$prfq->ref_id' ORDER BY `fullname` ASC");                          
								}                     
								$getbid = mysqli_fetch_object($bidqry);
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
			var canlrsn = $('#canlrsn').val();
			var csrchid = $('#csrchid').val();
			$.ajax({				
				url:"tender/tendsearchaprvlcancel.php",
				data:{canlrsn:canlrsn,csrchid:csrchid},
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
				url:"tender/tendsearchaprvlrecheck.php",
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
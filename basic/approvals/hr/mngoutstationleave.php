<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../conditionsformatrix.php'); ?>
<?php include_once('../functions.php'); ?>
<?php
$apprv_dt = date('Y-m-d H:i:s');
$sid     = $_SESSION['ERP_SESS_ID'];
if(isset($_GET['claid'])){ 		// CL approval by RA
$claid = $_GET['claid'];
$sql_update = mysqli_query($con,"UPDATE `hr_outstation_duty_addnl_cl` SET `tl_apprv_cl` ='TL Approved',`is_apprv` ='1',`cl_tl_apprv_date`='$apprv_dt', `tl_apprv_person`='$sid' WHERE `row_id`='$claid' AND `is_apprv`='0'");
	$msg = '4';
	?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?msg4=$msg";</script>
	
<?php 	
//}
}
if(isset($_GET['clrid'])){		//CL rejection by RA
$clrid = $_GET['clrid'];
$sql_update = mysqli_query($con,"UPDATE `hr_outstation_duty_addnl_cl` SET `tl_apprv_cl` ='TL Rejected',`is_apprv` ='3', `cl_tl_apprv_date`='$apprv_dt', `tl_apprv_person`='$sid' WHERE `row_id`='$clrid' AND `is_apprv`='0'");
if($sql_update){
	$msg = '5';
	?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?msg5=$msg";</script>	
<?php 	
}
}
?>

<!DOCTYPE html>

<html>

<head>
<link href="../../css/startmin.css" rel="stylesheet">	
<!-- Custom CSS -->

        

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>
          $(document).ready(function() { 
            //startclock ();
            $('#all_request_table').DataTable();
			$('#my_request_table').DataTable();
			$('#pending_request_table').DataTable();
			$('#all_cl_request_table').DataTable();
			$('#my_request_cl_table').DataTable();
			$('#pending_cl_tl_request_table').DataTable();
			$('#pending_cl_hr_request_table').DataTable();
          })
</script>

<!--sweet alert start-->
<script>
<?php
  if(isset($_GET['msg1'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Approval!",
	text: "Approved Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
	});
	});

<?php } ?>
</script>
<script>
<?php
  if(isset($_GET['msg2'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Rejection!",
	text: "Rejected Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
	});
	});

<?php } ?>
</script>
<script>
<?php
  if(isset($_GET['msg3'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Reapply!",
	text: "Reapplied Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
	});
	});

<?php } ?>
</script>
<!--sweet alert end-->

</head>

<body>

					<div class="row">
					
					<div class="col-lg-12">

            		<div class="panel panel-default">
					
					<div class="panel-heading">

                    </div>

							<!-- panel heading ends-->

						<div class="panel-body" style="background-color:#ede3e3;">
							
							<ul class="nav nav-tabs" style="margin:10px;">
								   <?php 
									$sessionid = $_SESSION['ERP_SESS_ID'];
									if($sessionid == 42){ $repoprsn = '("1","42")'; }else{ $repoprsn = '("'.$sessionid.'")'; }
									$a = mysqli_query($con,"SELECT x.id FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,`hr_outstation_duty_addnl_cl` h WHERE g.`reporting_person` IN $repoprsn AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id  AND  h.row_id=x.id AND date(x.intime) > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.p_name ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND x.status='1' AND  x.additional_cl = 'Yes' AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");
									$b = mysqli_num_rows($a);
									if(isset($b) && $b != '0') {
									?>
									<li>
									<a href="#pendings_cl_tl" data-toggle="tab"><b>Pendings &nbsp;( <?php echo  $b ;?> )</b></a>
                                    </li>
									<?php } ?>
									
							</ul>
	
								<div class="tab-content" style="margin:10px;">
						           <!--------------------------------------Pending Request panel --start----------------------------------------------------->
                                     <div class="tab-pane active" id="pendings_cl_tl">
								       <div class="table-responsive">

								 	<table class="table table-striped" id="pending_cl_tl_request_table">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Date</th>

												<th>Name</th>

												<th>Department</th>

												<th>Location</th>
												
												<th>OD Type</th>
												
												<th>Casual Leave</th>

												<th>Status</th>
												
                                                <th>Operations</th> 

											</tr> 

										</thead> 

								<tbody>

								<?php 
							
								$query = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,`hr_outstation_duty_addnl_cl` h WHERE g.`reporting_person` IN $repoprsn AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id  AND  h.row_id=x.id AND date(x.intime) > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.p_name ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND x.status='1' AND  x.additional_cl = 'Yes' AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");
								
										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
										<tr> 

												<td><?php echo $i; ?></td> 

												
												<td>
												<?php
												$nuq = $fetch1->unique_id;
												$qry = mysqli_query($con, "SELECT y.created_on FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
												$ftch = mysqli_fetch_object($qry);
												echo $ftch->created_on;  
												?>
												</td>
												

												<td><?php echo $fetch1->fullname;  ?></td> 
                                            
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                            
                                                <td><?php echo $fetch1->lname;  ?></td> 
                                            
                                                <td><?php echo $fetch1->od_type;  ?></td> 

												<td>
												<?php	
												$nuq = $fetch1->unique_id;
												$qry = mysqli_query($con, "SELECT y.leave_type FROM `hr_outstation_duty_addnl_cl` y where y.is_apprv ='0' AND y.unique_id = $nuq");
												
												$j = 1;
													while($fch = mysqli_fetch_object($qry))
														{
														if($fch->leave_type == '0.5'){
															$day = "Halfday";
														}
														else if($fch->leave_type == '1'){
															$day = "Fullday";
														}
															echo $j.") ".$day. "</br>";		
													$j++;	}
												?>
												</td>

												<td>
												<?php
												
												if($fetch1->is_apprv == '0'){
													echo "Pending";
												} else if($fetch1->is_apprv == '1'){
													echo "TL Approved";
												} else if($fetch1->is_apprv == '2'){
													echo "HR Approved";
												} else if($fetch1->is_apprv == '3'){
													echo "TL Rejected";
												} else if($fetch1->is_apprv == '4') {
													echo "HR Rejected";
												}
												?>
												</td>

												

												<td>
												
												<!--<a onclick="window.open('<?php echo SITE_URL; ?>/basic/approvals/hr/viewoutstation.php?id=<?php echo $fetch1->id; ?>&pgCheck=od2' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>-->
                                                    
                                                    
                                                    <a href="<?php echo SITE_URL; ?>/basic/approvals/hr/viewoutstation.php?id=<?php echo $fetch1->id; ?>&pgCheck=od2"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW</button></a>
												

												<!-- Approval Button -->
												
												
												</td>
                                                                              
										</tr> 

								<?php $i++; } ?>

								<?php // Error Message For Record Not Found.

								  //if(isset($Error_message1))

									//{

								  //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";

									//}

								?>

												</tbody>

											</table>

									</div><!-- /.table-responsive -->
							         </div>
					               <!--------------------------------------Pending Request panel --end------------------------------------------------------>
	                            </div>
							</div>	
							</div>
							<!-- panel body ends-->
						</div>
						</div>
			<!-- /#wrapper -->
</body>

</html>
<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php

/*$created_on = date('Y-m-d H:i:s');

if(isset($_GET['aid'])) 

{

  $aid = $_GET['aid'];

   $updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Approved' WHERE `id`=".$aid;

   $updsqlapprv = mysqli_query($con , $updtapprv);

 

  if($updsqlapprv) {

   $updtapprv="UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Approved', `creation_date`='$created_on' WHERE `row_id`=".$aid;

   $updsqlapprv = mysqli_query($con , $updtapprv);	  

   $msg="Approval Data Updated Successfully.";

  } ?>

 <script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";</script>	 

<?php }

if(isset($_GET['hid'])) 
{
  $hid = $_GET['hid'];
  $updtapprv = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Hold' WHERE `id`=".$hid;
  $updsqlapprv = mysqli_query($con, $updtapprv);

  if($updsqlapprv){
  	$updtapprv = "UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Hold', `creation_date`='$created_on' WHERE `row_id`=".$hid;
   	$updsqlapprv = mysqli_query($con, $updtapprv);	  
   	$msg = "Hold Data Updated Successfully.";
  } ?>

  <script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";</script>	
<?php 
}

if(isset($_GET['rid'])) 
{
  $rid = $_GET['rid'];
  $updtapprv = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Rejected' WHERE `id`=".$rid;
  $updsqlapprv = mysqli_query($con, $updtapprv);

  if($updsqlapprv) {
  	$updtapprv = "UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Rejected', `creation_date`='$created_on' WHERE `row_id`=".$rid;
   	$updsqlapprv = mysqli_query($con, $updtapprv);	  
   	$msg = "Reject Data Updated Successfully.";
  } ?>

  <script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";</script>	

<?php }*/
?>

<!DOCTYPE html>

<html lang="en">

	<head>	
		<script>
			$(document).ready(function() { 
			  //startclock ();
			  $('#onbordingaprv').DataTable();
			});
		</script>
	</head>

	<body>   
	  <div class ="row">            	
			<div class="col-lg-12">            
				<div class="panel panel-default">            	

					<div class="panel-heading" style="height: 70px;"></div>

						<div class="col-lg-12">
							<!-- panel heading ends--><div class="panel-body">	

								<div class="table-responsive">
									<table class="table table-striped" id="onbordingaprv">								 		
										<thead>							
											<tr> 
												<th>SL. No.</th>
												<th>Req Date</th>
												<th>Name</th>
												<th>JD No.</th>
												<th>Organisation</th>
												<th>Job Title</th>
												<th>Experience</th>
												<th>Location</th>
												<th>Contact</th>
												<th>Email</th>		
												<th>1st Approval</th>
												<th>Approval Date &amp; Time</th>
												<th>2nd Approval</th>
												<th>Approval Date &amp; Time</th>
												<th>Operation</th>	
											</tr>
										</thead> 										 
										<tbody>										 	
											<?php // pagination
											//$result = mysqli_query($con,"SELECT x.*, y.creation_date, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND x.`apprv_status`='Pending' ORDER BY id DESC");

											if($_SESSION['ERP_SESS_ID'] == '24'){
									  		$result = mysqli_query($con,"SELECT x.*, y.id as raisetblid, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, y.companyname, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Pending'");
									  	}

									  	else if($_SESSION['ERP_SESS_ID'] == '1'){
									  		//echo "SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Approved' AND y.`apprv_status2`='Pending'";
									  		
									  		$qry = "SELECT x.*, y.id as raisetblid, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, y.companyname, z.lname 
																FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z 
																WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id 
																AND (x.`apprv_status`='Pending')";

									  		$result = mysqli_query($con, $qry);
									  	}

											$i=1;				    

											while($fetch = mysqli_fetch_object($result))
											{?>
												<tr> 																						
													<td><?php echo $i; ?></td> 
													<td><?php echo $fetch->creation_date; ?></td>
													<td><?php echo $fetch->per_name; ?></td> 
													<td><?php echo $fetch->jd_no; ?></td>
													<td>
														<?php
														$org_id = $fetch->companyname;
														$orgquery = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`='$org_id'");
														$fetchorg = mysqli_fetch_object($orgquery);
														$org_name = $fetchorg->organisation;
														if($org_id!=""){
															echo $org_name;
														}?>
													</td>
													<td><?php echo $fetch->apply_pos; ?></td>
													<td><?php echo $fetch->total_exp; ?></td>
													<td><?php echo $fetch->lname; ?></td>
													<td><?php echo $fetch->phone_no; ?></td>
													<td><?php echo $fetch->email_id; ?></td>
													<td><?php echo $fetch->aprvl; ?></td>
                                                     <td><?php $ftchappdttime = mysqli_query($con,"SELECT `action_date` FROM `hr_onboarding_raisereq_apprvl` WHERE `raise_tbl_id`='$fetch->raisetblid' AND `approve_status`='1st Approval'");
                                                               $ftchappdttimers = mysqli_fetch_object($ftchappdttime);
                                                               echo $ftchappdttimers->action_date; ?></td>
                                                     <td><?php echo $fetch->apprv_status2; ?></td>
                                                     <td><?php $ftchappdttimee = mysqli_query($con,"SELECT `action_date` FROM `hr_onboarding_raisereq_apprvl` WHERE `raise_tbl_id`='$fetch->raisetblid' AND `approve_status`='2nd Approval'");
                                                               $ftchappdttimeers = mysqli_fetch_object($ftchappdttimee); echo $ftchappdttimeers->action_date; ?></td>
													<td>
														<button onclick="window.location.href='<?php echo SITE_URL; ?>/basic/approvals/hr/req_raised_view.php?id=<?php echo $fetch->id;?>&page_id=pending'" class="btn btn-primary" data-toggle="tooltip" title="View Details & Approve" class="">View & Approve</button>
												  </td>			

													<!--<a href="<?php //echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvl.php?aid=<?php //echo $fetch->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>

														 <a href="<?php //echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvl.php?hid=<?php //echo $fetch->id;?>"><button  class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Hold?');" style="font-weight: bold;">Hold</button></a>

														 <a onclick="window.open('<?php //echo SITE_URL; ?>/basic/approvals/hr/viewonboarding.php?id=<?php //echo $fetch->id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

														 <a href="<?php //echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvl.php?rid=<?php //echo $fetch->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>-->
												</tr>	
											<?php 
											$i++; 
											}?>
									</tbody>
								</table>
							</div>
						</div>	
					</div> 
				</div> 
			</div>
		</div> 
	</body>
</html>
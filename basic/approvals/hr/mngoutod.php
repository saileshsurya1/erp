<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../conditionsformatrix.php'); ?>
<?php include_once('../functions.php'); ?>
<?php
$apprv_dt = date('Y-m-d H:i:s');
$sid     = $_SESSION['ERP_SESS_ID']; 
if(isset($_GET['aid'])){	// query for od approval
$outaid = $_GET['aid'];
  //getting current OD details...
    $get_odout_details = mysqli_query($con, "SELECT date(`outtime`) as datee,time(`outtime`) as timee,`p_name`,`outtime`,`od_type` FROM `hr_outstation_duty` WHERE `id`='$outaid'");
    //echo "SELECT date(`outtime`) as datee,time(`outtime`) as timee,`p_name`,`outtime`,`od_type` FROM `hr_outstation_duty` WHERE `id`='$outaid'";
    $res_odout_details = mysqli_fetch_object($get_odout_details);
    $outdatee = $res_odout_details->datee;
    $outtimee = $res_odout_details->timee;
    //Updating approval details in OD table....
    $sql_outupdate1   = mysqli_query($con,"UPDATE `hr_outstation_duty` SET `outtime_status` ='Approved',`outod_apprv_dt`='$apprv_dt',`outod_apprv_by`='$sid' WHERE `id`='$outaid'");
    
    
    if($res_odout_details->od_type == 'Onduty' || $res_odout_details->od_type == 'Offduty')
    {
        
        $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time`='".$res_odout_details->outtime."',`od_out_type`='".$res_odout_details->od_type."' WHERE `pdate`='".$outdatee."' AND `mstr_emp_id`='".$res_odout_details->p_name."' AND `od_out_time` < '".$res_odout_details->outtime."'"); 
    }elseif($res_odout_details->od_type == 'Outstation Duty'){
        //Location id for that date..
        $ftchlocid = mysqli_query($con,"SELECT `loc_id` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$res_odout_details->p_name'");
        $ftchlocidrs = mysqli_fetch_object($ftchlocid);
        //Getting office IN/OUT time of employee....
        $get_locationwise_ofcintime = mysqli_query($con, "SELECT in_time, out_time FROM hr_timing WHERE `office` = '".$ftchlocidrs->loc_id."' AND `dated` < '$outdatee' ORDER BY `dated` DESC LIMIT 1");
        $res_locationwise_ofcintimers = mysqli_fetch_object($get_locationwise_ofcintime);
        $ofcintime  = date('H:i:s',strtotime($res_locationwise_ofcintimers->in_time));
        $ofcouttime = date('H:i:s',strtotime($res_locationwise_ofcintimers->out_time));
        if($outtimee <= $ofcintime){
            $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time`='".$res_odout_details->outtime."',`od_out_type`='".$res_odout_details->od_type."' WHERE `pdate`='".$outdatee."' AND `mstr_emp_id`='".$res_odout_details->p_name."' AND `od_out_time` < '".$res_odout_details->outtime."'"); 
        }else{
            $odintimee = $outdatee.' '.$ofcintime;
            $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time`='".$odintimee."',`od_in_type`='".$res_odout_details->od_type."' WHERE `pdate`='".$outdatee."' AND `mstr_emp_id`='".$res_odout_details->p_name."' AND `od_in_time` > '".$odintimee."'");
            //echo "UPDATE `hr_attendance_mstr` SET `od_in_time`='".$odintimee."',`od_in_type`='".$res_odout_details->od_type."' WHERE `pdate`='".$outdatee."' AND `mstr_emp_id`='".$res_odout_details->p_name."' AND `od_in_time` > '".$odintimee."'";
            $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time`='".$res_odout_details->outtime."',`od_out_type`='".$res_odout_details->od_type."' WHERE `pdate`='".$outdatee."' AND `mstr_emp_id`='".$res_odout_details->p_name."' AND `od_out_time` < '".$res_odout_details->outtime."'"); 
            //echo "UPDATE `hr_attendance_mstr` SET `od_out_time`='".$res_odout_details->outtime."',`od_out_type`='".$res_odout_details->od_type."' WHERE `pdate`='".$outdatee."' AND `mstr_emp_id`='".$res_odout_details->p_name."' AND `od_out_time` < '".$res_odout_details->outtime."'";
        }
        
    }
    if($sql_outupdate1) {
        $msg = '8';
        echo '<script>window.location.href = "../pendingapprovals.php";</script>';   
    }
}

if(isset($_GET['rid'])) // Update query for od reject
{
   $rid = $_GET['rid'];
    $sql_update1 = mysqli_query($con,"UPDATE hr_outstation_duty SET outtime_status = 'Rejected',outod_apprv_dt='$apprv_dt',outod_apprv_by='$sid' WHERE id = '$rid'");
    if($sql_update1){
    	$msg = '2';
    	?>
    <script>window.location.href = "../pendingapprovals.php";</script>
    <?php 	
    }
}
?>

<!DOCTYPE html>

<html>

<head>
<link href="../../css/startmin.css" rel="stylesheet">	
<!-- Custom CSS -->

        
<style>
.nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover {
    color: #555;
    cursor: default;
    background-color: #f0ad4e;
    border: 1px solid #ddd;
    border-bottom-color: transparent;
}
.nav-tabs>li>a {
    margin-right: 2px;
    line-height: 1.42857143;
    border: 2px solid transparent;
    border-radius: 15px 15px 0 0;
}
</style>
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
	title: "Return Post OD Approval!",
	text: "Approved Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?>";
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
	title: "Return Post OD Rejection!",
	text: "Rejected Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?>";
	});
	});

<?php } ?>
</script>
</head>

<body>

					<div class="row">
				       <div class="col-lg-12">
                         <div class="panel panel-default">
					        <div class="panel-heading"></div>
						    <div class="panel-body" style="background-color:#ede3e3;">
							     <ul class="nav nav-tabs" style="margin:10px;">
							       <!---OD--->
								   <?php 
									$sessionid = $_SESSION['ERP_SESS_ID'];
									if ($sessionid == '42') {
                                        $rpersonrod = 'r.reporting_person IN("1", "42")';
                                    } else {
                                        $rpersonrod = 'r.reporting_person = "' . $sessionid . '"';
                                    }
									$a = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = h.p_name ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND $rpersonrod AND h.`od_status`='Approved' AND h.`outtime_status`='Pending'");
									$b = mysqli_fetch_object($a);
									$c = $b->cnt;
									if(isset($c) && $c != '0') {
									?>
									<li>
									<a href="#pendings" data-toggle="tab"><b>Pendings &nbsp;( <?php echo  $c ;?> )</b></a>
                                    </li>
									<?php } ?>
									<!---OD--->
							     </ul>
	                             <div class="tab-content" style="margin:10px;">
	                                <!--------------------------------------Pending Request panel --start----------------------------------------------------->
                                 	<div class="tab-pane fade" id="pendings">
								      <div class="table-responsive">
                                        <table class="table table-striped" id="pending_request_table">
                                           <thead> 
                                             <tr> 

												<th>#</th>

												<th>Creation Date</th>

												<th>Name</th>

												<th>Department</th>

												<th>Location</th>
												
												<th>OD Type</th>
												
												<th>Authority to Meet</th>

												<th>Return Post OD Status</th>
												
                                                <th>Operations</th> 

											</tr> 
                                           </thead> 
								           <tbody>
                								<?php 
                								   $query = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = h.p_name ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND $rpersonrod AND h.`od_status`='Approved' AND h.`outtime_status`='Pending'");
                										$i=1;
                								    	while($fetch1=mysqli_fetch_object($query))
                										{
                								?>
										            <tr> 

												<td><?php echo $i; ?></td> 

												<td><?php echo $fetch1->created_on;  ?></td>

												<td><?php echo $fetch1->fullname;  ?></td> 
                                            
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                            
                                                <td><?php echo $fetch1->lname;  ?></td> 
                                            
                                                <td><?php echo $fetch1->od_type;  ?></td> 

												<td><?php echo $fetch1->auth_person;  ?></td>

												<td><?php echo $fetch1->outtime_status; ?></td>

												<td>
												
                                                <a href="<?php echo SITE_URL; ?>/basic/approvals/hr/viewoutod.php?id=<?php echo $fetch1->id;?>&pgCheck=od1"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW</button></a>

											
												<!-- Approval Button -->
												
												
												</td>
                                                                              
										</tr> 
                                                <?php $i++; } ?>
                                            </tbody>
										</table>
                                      </div><!-- /.table-responsive -->
							        </div>
		                            <!--------------------------------------Pending Request panel --end------------------------------------------------------>
	                             </div>
							</div>	
                         </div>
					   </div>
					</div>
					
			<!-- /#wrapper -->

			<!-- Metis Menu Plugin JavaScript -->

					<script src="../../js/metisMenu.min.js"></script>

			  <!-- Custom Theme JavaScript -->

					<script src="../../js/startmin.js"></script>

</body>

</html>
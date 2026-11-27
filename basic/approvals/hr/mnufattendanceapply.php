<?php require_once('../../config.php'); ?>
<?php include_once('../../approvalmatrixfunction.php');?>
<?php session_start(); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">



<div class="table-responsive">
  <table class="table table-striped table-bordered" id="searchings">
    <thead>
			<tr class="bg-dark"> 

                                             <th>Sl. No</th>
                            <th>Year</th>
                            <th>Month</th>
                            <th>Date</th>
							<th>Location</th>
                            <th>No. of Employees</th>
                            <th>Duty Time</th>
                            <th>OT Time</th>
                            <th>Shift covered</th>
                            
                            <th>Pending With</th>
                            <th>Remark</th>
                            
                             
                              <th>Operations</th>
                                                 
                                                

                                            </tr> 

		</thead> 
    <tbody>
		<?php
			
            $url = "hr/mng_emp_attendance.php";
                                       $menuid = getMenuById($con, $url);

                                       $sessionid = $_SESSION['ERP_SESS_ID']; 
                                       $maintable = "hr_emp_attendance_approval_msg";  			
				
          $result = "SELECT y.*,z.`lname` FROM `hr_mnuf_attendance_processing` y, `hr_location` z WHERE y.`l_id` = z.`id` AND y.`status_action` NOT IN ('3','1') AND y.`status` = '1' ORDER BY y.`id` DESC";

				$res = mysqli_query($con, $result);

				if (mysqli_num_rows($res) > 0) {

					$m = 1;

					while ($fetch = mysqli_fetch_object($res)) {

          
                   
                    if($result->status != '0' && $result->status_action != '3'){ 

                                       $reid = $fetch->unique_id;


                                       

                                       


                                       $stage_no = $fetch->apprval_flag;

                                       $status = $fetch->status_action;

                                       $approver = checkbutton($con, $menuid, $stage_no, $status, '', '', '', '', $maintable, 'unique_id', $reid, 'prsn_id', 'act_status', $fetch->created_by);

                                       $approvers_array = explode(",", $approver);





                                       if (in_array($sessionid, $approvers_array)) { 

						
						
	if($fetch->status != '0' && $fetch->status_action != '3'){
     $pendWith = payliststatuswith($con,$menuid,$fetch->apprval_flag,$fetch->status_action,'','','','',$fetch->created_by);
  } 
  
  $approval_remark = getapprovalremark($con,$menuid,'hr_emp_attendance_approval_msg',$fetch->unique_id,$fetch->apprval_flag, 'unique_id','status','act_status');
		?>

			<tr>
				<td><?php echo $m; ?></td>
                  <td><?php echo $fetch->fyear; ?></td>
                  <td><?php echo $fetch->fmonth; ?></td>
                  <td><?php  $date = $fetch->fdate;
                             $dt = new DateTime($date);
                               
                       echo $dt->format('Y-m-d');?></td>
                  <td><?php 
                  echo $fetch->lname; ?></td>
				  <td><?php 
                  echo $fetch->no_emp; ?></td>
                  <td><?php echo $fetch->duty_no; ?></td>
                   <td><?php echo $fetch->over_time; ?></td>
                  <td><?php echo $fetch->shift; ?></td>
                  
    <td><?php echo $pendWith;?></td>
    <td><?php echo $approval_remark;?></td>
    
                  <td><a href="../hr/emp_attendance_view.php?unique_id=<?php echo $fetch->unique_id; ?>&pg=pend_aprvl" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a></td>

                </tr>
		<?php  $m++;} } } } else { ?>
			<tr align='center'>
				<td colspan="12">No Records Found</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div>
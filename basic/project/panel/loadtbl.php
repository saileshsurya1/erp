<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];

?>
<script>
$(document).ready(function() {  
  $('#proid').DataTable();
});


</script>
<table id='proid' class="table table-striped" width="100%">
	      <thead> 
	      <tr> 
			<th width="5%" style="text-align:center;">Sl.no</th>
			<th width="10%" style="text-align:center;">Jr Dt.</th>
			<th width="10%" style="text-align:center;">Jr No.</th>
			<th width="15%" style="text-align:center;">Vendor Name</th>
			<th width="15%" style="text-align:center;">Project</th>
			<th width="10%" style="text-align:center;">Placed By</th>  
			<th width="10%" style="text-align:center;">Apv Date</th>  
			<th width="15%" style="text-align:center;">Status</th>  
			<th width="10%" style="text-align:center;">Action</th>  
			
		   </tr> 
	       </thead> 
	       <tbody>


<?php

//echo "select * from prj_joborder_req where status=1 and (first_stage_approve != '1' or second_stage_approve != '1')";	  
$result = mysqli_query($con,"select * from prj_joborder_req where status=1 and (first_stage_approve != '1' or second_stage_approve != '1')"); 
		
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
	    {
			$jobid = $fetchp->id;
			$apv_dt = $fetchp->apv_dt;
			$first_stage_approve = $fetchp->first_stage_approve;
			$second_stage_approve = $fetchp->second_stage_approve;
			$first_stage_approve_by = $fetchp->first_stage_approve_by;
			$second_stage_approve_by = $fetchp->second_stage_approve_by;
			
			// first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by
			if($apv_dt == "0000-00-00")
			{
				$dts = "00-00-0000";
				
			}
			else
			{
				$dts = date('d-m-Y',strtotime($apv_dt));
			}
			
			if($first_stage_approve == 0 and $second_stage_approve == 0)
			{
				$msg = "Job Req Raised";
			}
			else if($first_stage_approve == 1 and $second_stage_approve == 0)
			{
				$msg = "Passed by stage 1";
			}
			else if($first_stage_approve == 2 and $second_stage_approve == 0)
			{
				$msg = "Recheck by stage 1";
			}
			else if($first_stage_approve == 3 and $second_stage_approve == 0)
			{
				$msg = "Cancelled by stage 1";
			}
			else if($second_stage_approve == 2 and $first_stage_approve == 1)
			{
				$msg = "Recheck by stage 2";
			}
			else if($second_stage_approve == 3 and $first_stage_approve == 1)
			{
				$msg = "Cancelled by stage 2";
			}
			else if($second_stage_approve == 1 and $first_stage_approve == 1)
			{
				$msg = "Passed by stage 2";
			}
		
			else
			{
				$msg = "No action taken";
			}
			
			$projnm = getDtls($con,'pname','prj_project','id',$fetchp->proj_id);
			$vendor = getDtls($con,'vendor_name','prj_vendor','id',$fetchp->vendor);
			
?>
	<tr> 
	   <td style="text-align:center;"><?php echo $cnt; ?></td> 
		<td style="text-align:center;"><?php echo date('d-m-Y',strtotime($fetchp->dt)); ?></td>
        <td style="text-align:center;"><?php echo $fetchp->job_req_no; ?></td>
        <td style="text-align:center;"><?php echo $vendor; ?></td>
        <td style="text-align:center;"><?php echo $projnm; ?></td>
		<td style="text-align:center;"><?php echo $fetchp->req_by; ?></td>
		<td style="text-align:center;"><?php echo $dts; ?></td>
		<td style="text-align:center;"><?php echo $msg; ?></td>
		<td nowrap style="text-align:center;">
		<?php 
		if($empid == '16')
		{
          
		    if($first_stage_approve == '1')
			{
			?>
			<a href="view_job_order_req.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
            <?php
			}
            else if($first_stage_approve == '2')
			{
			?>
			<a href="view_job_order_req.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
			<select name="aprv" id="aprv" class="btn btn-success btn-xs" onchange="aprvActn(this.value,'<?php echo $jobid; ?>');">
			<option value="">--Select--</option>
			<option value="1">Approve</option>
			<option value="2">Recheck</option>
			<option value="3">Cancel</option>
			</select>
            <?php
			}
            else if($first_stage_approve == '3')
		    {
			?>
	       <a href="javascript: void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Cancelled</b></a>
            <?php			
			}
            else
			{
			?>
			<a href="view_job_order_req.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
			<select name="aprv" id="aprv" class="btn btn-success btn-xs" onchange="aprvActn(this.value,'<?php echo $jobid; ?>');">
			<option value="">--Select--</option>
			<option value="1">Approve</option>
			<option value="2">Recheck</option>
			<option value="3">Cancel</option>
			</select>
            <?php
			}			
		 
		}
		else if($empid == '18')
		{
			if($second_stage_approve == '0' and $first_stage_approve == '2')
			{
			?>
			<a href="javascript: void(0)" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Recheck Process</b></a>
            <?php
			}
			else if($second_stage_approve == '0' and $first_stage_approve == '3')
			{
			?>
			<a href="javascript: void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Cancelled</b></a>
            <?php
			}
            else if($second_stage_approve == '0' and $first_stage_approve == '0')
			{
			?>
			<a href="javascript: void(0)" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Waiting 1st stage approve</b></a>
            <?php
			}
            else if($second_stage_approve == '0' and $first_stage_approve == '1')
			{
			?>
			<a href="view_job_order_req.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
			<select name="aprvs" id="aprvs" class="btn btn-success btn-xs" onchange="aprvActn2(this.value,'<?php echo $jobid; ?>');">
			<option value="">--Select--</option>
			<option value="1">Approve</option>
			<option value="2">Recheck</option>
			<option value="3">Cancel</option>
			</select>
            <?php
			}
			else if($second_stage_approve == '2' and $first_stage_approve == '1')
			{
			?>
			<a href="view_job_order_req.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
			<select name="aprvs" id="aprvs" class="btn btn-success btn-xs" onchange="aprvActn2(this.value,'<?php echo $jobid; ?>');">
			<option value="">--Select--</option>
			<option value="1">Approve</option>
			<option value="2">Recheck</option>
			<option value="3">Cancel</option>
			</select>
            <?php
			}
            else if($second_stage_approve == '3' and $first_stage_approve == '1')
			{
			?>
			<a href="javascript: void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Cancelled</b></a>
			<?php
			}  			
		 
		}
        else
		{
			?>
			<a href="view_job_order_req.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
            <a href="job_order_rqst.php?joid=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
			<?php
		}			
		?>

			

		</td>
	</tr> 
<?php $cnt++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php
 require_once('../../config.php');
 
if(isset($_REQUEST['pro_id']))
{
	 $project_id = $_REQUEST['pro_id'];?>

	 <table class="table table-striped" style="max-width: 50%;">
                                        <thead> 
											<tr style="color: white;background-color: #2e5f77;"> 
												<th>Sub Project</th>
												<th>Work Completed</th>
												<th>Work Pending</th>
												<th>Conversion Pending</th>
												
											</tr> 
										</thead> 
										
                                        <tbody>
	 <?php 
	 $sql = "SELECT * FROM prj_subproject WHERE pid='$project_id' AND status='1'";

	$res = mysqli_query($con,$sql);
	if(mysqli_num_rows($res) > 0){
		
		while($row = mysqli_fetch_object($res)){ 
			$sp_id = $row->id;

			$sql2 = "SELECT  SUM(y.qty) AS snum FROM prj_order_details x,prj_order_add y WHERE x.sp_name='$sp_id' AND x.unique_id=y.unique_id AND x.status='1'";
	$query = mysqli_query($con,$sql2);
	$rap = mysqli_fetch_object($query);
	$site_count = $rap->snum;
	//echo $site_count;
	$sql3 = mysqli_query($con,"SELECT SUM(cmplt_unit) AS cnum FROM prj_dpr_subwork WHERE activity='Completed' AND sub_prj_id='$sp_id' AND status='1'");
			$raw = mysqli_fetch_object($sql3); //complete = 3
			$complete = $raw->cnum;
			$pending = $site_count-$complete;
			?>

			<!-- <option value="<?php echo $row->id;?>"><?php echo $row->subproject_name;?></option> -->
			<tr>
			<td><a style="text-decoration: none;" href="conversion_bill.php?pid=<?php echo $project_id;?>&spid=<?php echo $sp_id;?>&sc=<?php echo $site_count;?>&com=<?php echo $complete;?>&pen=<?php echo $pending;?>"><?php echo $row->spname;?></a></td>
				<td><?php echo $complete;?></td>
			<td><?php echo $pending;?></td>
			<td>

			<?php
			$sql_conversion_pending = mysqli_query($con,"SELECT SUM(cc) AS sum_cp FROM prj_add_conversion WHERE project_id='$project_id' AND subproject_id='$sp_id'");
				$fetch_conversion_pending = mysqli_fetch_object($sql_conversion_pending);
				if(isset($fetch_conversion_pending->sum_cp)){
					$cc_sm = $fetch_conversion_pending->sum_cp;
					$mns = $complete - $cc_sm;
					echo $mns;
				}else{

					echo $complete;
				}
			?>

			</td>
		</tr>
		<?php 
	}
	}

	
}
?>


</tbody>
</table>
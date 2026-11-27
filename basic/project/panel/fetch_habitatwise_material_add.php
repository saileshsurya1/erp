<?php include("../../config.php");
session_start();

 $unq = $_POST['unqi'];
$prid = $_POST['prjid'];
$subw = $_POST['subw'];
$habitat = $_POST['habitat'];
 ?>

<td colspan="7">
<table class="table table-bordered table-hover">
	<thead>
		<tr class="bg-info">
			<th>SL NO</th>
			<th>Material Name</th>
			<th>UOM</th>
			<th>Qty</th>
		</tr>
		
	</thead>
	<tbody>
		<?php 
		$j=1;
		//echo "SELECT  x.*,y.`material_name` as mname,SUM(x.qty) as matqty FROM prj_req_temp x,`prj_material_info` m, `prj_material` y WHERE x.`project_id` = $prid AND m.`material_name` = y.`id`  AND y.`status` = '1' AND  x.`site_name`='$habitat' AND x.`material_id`=y.`id` AND  x.`unique_id`='".$_SESSION['UNIQUE']."'   GROUP BY x.`material_id` ,x.`site_name` ";
		 $sql_fetch=mysqli_query($con,"SELECT  x.*,y.`material_name` as mname,SUM(x.qty) as matqty FROM prj_req_temp x, `prj_material` y WHERE x.`project_id` = $prid   AND y.`status` = '1' AND  x.`site_name`='$habitat' AND x.`material_id`=y.`id` AND  x.`unique_id`='".$_SESSION['UNIQUE']."'   GROUP BY x.`material_id`,x.`site_name`  ");
		 while($ftch2 = mysqli_fetch_object($sql_fetch))
		{
			 $sql_fetch2=mysqli_query($con,"SELECT  SUM(x.qty) as matqty FROM prj_req_temp x WHERE  x.`unique_id`='".$_SESSION['UNIQUE']."'   AND x.`project_id` = $prid AND x.`site_name`='$habitat' AND x.material_id='$ftch2->material_id'  ");
			 $ftch3 = mysqli_fetch_object($sql_fetch2)
		 ?>
		<tr>
  			<td><?php echo $j; ?> 
  			
  			</td>
  			<td><?php echo $ftch2->mname; ?>
  				
  			</td>
  			<td><?php echo $ftch2->uom; ?>
  				
  			</td>
  			
  			<td>
  				<?php
					 		echo $ftch3->matqty;
						?>
  			</td>
  			
  			
  		</tr>
  	<?php $j++; } ?>
	</tbody>
		
</table>
</td>
<?php
require_once('../../auth.php');
require_once('../../config.php');


if(isset($_POST['type']) && $_POST['type']==1)
{
$project_id = $_POST['project_id'];
$subproject_id = $_POST['subproject_id'];
$unique_id = $_POST['unique_id'];
?>
<table class="table table-condensed">
	<thead style="background: #7fffca70;">
	  <tr>
		<th>SLNO</th>
		<th>DIST</th>
		<th>BLOCK</th>
		<th>GP</th>
		<th>VILLAGE</th>
		<th>Habitate</th>
		<th>PERIOD</th>
		<th>UNIT</th>
		<th>RAISE UNIT</th>
	  </tr>
	</thead>
	<tbody>
		<?php
		$sql_temp="SELECT * FROM coll_cmc_list_details_temp_ei WHERE unique_id='".$unique_id."'";
		$bp_req_temp =  mysqli_query($con,$sql_temp);
		if ( mysqli_num_rows($bp_req_temp)>0 ) 
		{
		$i=0;
		while($bp_temp_row=mysqli_fetch_object($bp_req_temp)){
		$sqlamt_temp="SELECT * FROM coll_cmc_amt_details_temp_ei WHERE unique_id='".$unique_id."' group by unique_id";
		$bpamt_req_temp =  mysqli_query($con,$sqlamt_temp);
		$bpamt_temp_row=mysqli_fetch_object($bpamt_req_temp);
		$pq = "SELECT d.distname,b.blockname,g.gpname,v.villagename FROM prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE d.id=$bpamt_temp_row->dist AND b.id=$bpamt_temp_row->block AND g.id=$bpamt_temp_row->gp AND v.id=$bpamt_temp_row->village"; 
		$pfq=mysqli_query($con,$pq); 
		$pfq_row=mysqli_fetch_object($pfq);
		?>
		<tr>
			<td><?php echo ++$i;?></td>
			<td><?php echo $pfq_row->distname;?></td>
			<td><?php echo $pfq_row->blockname;?></td>
			<td><?php echo $pfq_row->gpname;?></td>
			<td><?php echo $pfq_row->villagename;?></td>
			<td><?php echo $bp_temp_row->habitate;?></td>
			<td><?php echo $bp_temp_row->period;?></td>
			<td><?php echo $bp_temp_row->unit;?></td>
			<td><?php echo $bp_temp_row->raised_unit;?></td>
		</tr>
		<?php
		}
		}
		else
		{
		?>
		<tr class="no_data">
			<td  colspan="12">NO DATA FOUND</td>
		</tr>
		<?php
		}
		?>
	</tbody>
</table>
<?php
}
?>
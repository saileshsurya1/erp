<?php 
require_once('../../config.php');

$org = $_GET['org'];

 ?>
<select name="st" id="st" class="form-control">
<option value="">---Select---</option>
	<?php 
	$sqlll = mysqli_query($con,"SELECT pur_address.`sid`,prj_state.sname FROM pur_address JOIN prj_state ON pur_address.`sid`= prj_state.id where pur_address.`org_id`= $org  group by pur_address.`sid`") or die(mysqli_error($con));
	while($roe = mysqli_fetch_object($sqlll))
	{
		$sid = $roe->sid;
		$sname = $roe->sname;
		?>
		<option value='<?php echo $sid; ?>'><?php echo $sname; ?></option>
		<?php
	}	
	
	?>
</select>


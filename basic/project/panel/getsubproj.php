<?php 
require_once('../../config.php');
$proj = "";
$proj = $_GET['proj'];

 ?>
<select name="subproj" id="subproj" class="form-control" onchange="getWorkdtls()">
<option value="">---Select---</option>
	<?php
	$sqlll = mysqli_query($con,"select * from prj_subproject where pid='$proj'") or die(mysqli_error($con));
	while($roe = mysqli_fetch_object($sqlll))
	{
		$spid = $roe->id;
		$spname = $roe->spname;
		?>
		<option value='<?php echo $spid; ?>'><?php echo $spname; ?></option>
		<?php
	}	
	?>
</select>

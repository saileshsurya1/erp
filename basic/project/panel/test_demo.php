<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>		                         
<?php

?>
<select name="subproj[]" id="subproj" class="form-control">
<option value="">Select Job-order</option>
<?php 

	   
	$mattsw = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `status`= '1'");
	while ($rowmsw = mysqli_fetch_object($mattsw))
		{ 
		   $spid = $rowmsw->id;
		   $spname = $rowmsw->spname;
		
?>
<?php 
echo "<option value='" . $spid ."'>" . $spname."</option>";
	
}

?>
</select>
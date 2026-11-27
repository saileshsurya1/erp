<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$pid = $_REQUEST['pid'];
?>
<select name="subproj" id="subproj" class="form-control">
<option value="">Select Sub Project</option>
<?php 
	$mattsw = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE pid='$pid' AND `status`= '1'");
	while ($rowmsw = mysqli_fetch_object($mattsw))
		{ 
		   $spid = $rowmsw->id;
		   $spname = $rowmsw->spname;
		
echo "<option value='" . $spid ."'>" . $spname."</option>";
	
}

?>
</select>

<script type="text/javascript">
$(function() {    
$("#subproj").chosen();
});
</script>
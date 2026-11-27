<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
$prj=$_REQUEST['prj'];
$sql = mysqli_query($con,"SELECT * FROM `prj_subproject`  where pid = ".$prj." Order By `spname` ASC");

echo '<option value="">--Select Sub-Project--</option>';
while ($getsprj = mysqli_fetch_object($sql))
	{
		echo '<option value="'. $getsprj->id . '">' . $getsprj->spname .'</option>';
	}
?>
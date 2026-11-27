<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$spid=$_GET['spid'];
$sql = mysqli_query($con,"SELECT x.* FROM `task_subproject` x, `task_project` y where x.pid = y.id and x.pid = ".$spid." Order By x.`spname` ASC");

while ($getsprj = mysqli_fetch_object($sql))
	{ 
		echo '<option value="'. $getsprj->id . '">' . $getsprj->spname .'</option>';
	}
?>
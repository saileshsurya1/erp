<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
$spid=$_GET['spid'];
$sql = mysqli_query($con,"SELECT * FROM prj_subproject WHERE pid='$spid' AND status='1' ORDER BY spname ASC");

while ($getsprj = mysqli_fetch_object($sql))
	{ 
		echo '<option value="'. $getsprj->id . '">' . $getsprj->spname .'</option>';
	}
?>


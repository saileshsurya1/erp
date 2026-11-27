
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['pid']))
{
	$id = $_POST['pid'];
	$query = mysqli_query($con,"SELECT uom FROM `prj_material` WHERE `id` = '$id' AND status='1'");
 $fetch_material = mysqli_fetch_object($query);
 echo $fetch_material->uom;

}

?>
<?php
if(isset($_POST['hid']))
{
	$id = $_POST['hid'];
	$query = mysqli_query($con,"SELECT hsn_code FROM `prj_material` WHERE `id` = '$id' AND status='1'");
 $fetch_material = mysqli_fetch_object($query);
 echo $fetch_material->hsn_code;

}

?>
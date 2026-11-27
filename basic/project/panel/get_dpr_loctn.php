<?php include("../../config.php"); ?>
<?php
if(isset($_POST['d_id'])) {

	$did = $_POST['d_id'];
	$pj_id = $_POST['pj_id'];
	$sp_id = $_POST['sp_id'];

  	$res = mysqli_query($con, "SELECT DISTINCT z.* FROM `prj_order` x, `prj_order_add` y, `prj_block` z, `prj_order_details` a WHERE x.`project_name` = '$pj_id' AND x.`unique_id` = a.`unique_id` AND a.`sp_name` = '$sp_id' AND a.`unique_id` = y.`unique_id` AND y.`did` = '$did' AND y.`bid` = z.`id` ");
  	if(mysqli_num_rows($res) > 0) {
    	echo "<option value=''>------- Select --------</option>";
    	while($row = mysqli_fetch_object($res)) {
      		echo "<option value='".$row->id."'>".$row->blockname."</option>";
    	}
  	}
} 
?>

<?php
if(isset($_POST['b_id'])) {

	$bid = $_POST['b_id'];
	$pj_id = $_POST['pj_id'];
	$sp_id = $_POST['sp_id'];

  	$res = mysqli_query($con, "SELECT DISTINCT z.* FROM `prj_order` x, `prj_order_add` y, `prj_gpanchayat` z, `prj_order_details` a WHERE x.`project_name` = '$pj_id' AND x.`unique_id` = a.`unique_id` AND a.`sp_name` = '$sp_id' AND a.`unique_id` = y.`unique_id` AND y.`bid` = '$bid' AND y.`gid` = z.`id` ");
  	if(mysqli_num_rows($res) > 0) {
    	echo "<option value=''>------- Select --------</option>";
    	while($row = mysqli_fetch_object($res)) {
      		echo "<option value='".$row->id."'>".$row->gpname."</option>";
    	}
  	}
} 
?>

<?php
if(isset($_POST['g_id'])) {

	$bid = $_POST['g_id'];
	$pj_id = $_POST['pj_id'];
	$sp_id = $_POST['sp_id'];

  	$res = mysqli_query($con, "SELECT DISTINCT z.* FROM `prj_order` x, `prj_order_add` y, `prj_village` z, `prj_order_details` a WHERE x.`project_name` = '$pj_id' AND x.`unique_id` = a.`unique_id` AND a.`sp_name` = '$sp_id' AND a.`unique_id` = y.`unique_id` AND y.`gid` = '$bid' AND y.`vid` = z.`id` ");
  	if(mysqli_num_rows($res) > 0) {
    	echo "<option value=''>------- Select --------</option>";
    	while($row = mysqli_fetch_object($res)) {
      		echo "<option value='".$row->id."'>".$row->villagename."</option>";
    	}
  	}
} 
?>

<?php
if(isset($_POST['v_id'])) {

	$vid = $_POST['v_id'];
	$pj_id = $_POST['pj_id'];
	$sp_id = $_POST['sp_id'];

  	$res = mysqli_query($con, "SELECT DISTINCT y.habitatname FROM `prj_order` x, `prj_order_add` y, `prj_order_details` a WHERE x.`project_name` = '$pj_id' AND x.`unique_id` = a.`unique_id` AND a.`sp_name` = '$sp_id' AND a.`unique_id` = y.`unique_id` AND y.`vid` = '$vid' ");
  	if(mysqli_num_rows($res) > 0) {
    	echo "<option value=''>------- Select --------</option>";
    	while($row = mysqli_fetch_object($res)) {
      		echo "<option value='".$row->habitatname."'>".$row->habitatname."</option>";
    	}
  	}
} 
?>
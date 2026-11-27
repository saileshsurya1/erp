<?php
include("../../config.php");
include("../../auth.php");

if (isset($_POST['v_id'])) {
	$v_id = $_POST['v_id'];
	$squery = mysqli_query($con, "SELECT DISTINCT jon FROM `prj_joborder_req` WHERE vendor = '$v_id' AND jon!='' AND jo_status=0 AND app_status ='1' AND block_req_raise !='1' AND raise_reqs!='1'");
	$row = mysqli_num_rows($squery);
	if ($row > 0) {
		echo "<option value=''>Select Job Order</option>";
		while ($res = mysqli_fetch_object($squery)) {
			$jon = $res->jon;
			echo "<option value='$jon'>$jon</option>";
		}
	} else {
		echo "<option value=''>No Job Order Found</option>";
	}
}

?>

<?php
if (isset($_POST['jo'])) {
	$jo = $_POST['jo'];
	$sql = "SELECT SUM(y.total) as ttlvl FROM prj_joborder_req x, prj_joborder_req_dtls y WHERE x.`jon` = '$jo' AND x.`uniqval` = y.`uniqcode`";
	$res = mysqli_query($con, $sql);
	$row = mysqli_fetch_object($res);
	$amount = $row->ttlvl;
	echo $amount;
}
?>

<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['ordrno']) && isset($_POST['postn'])) {
$ordrno = $_POST['ordrno'];
$postn=$_POST['postn'];
// echo $ordrno." ".$postn;
 $res = mysqli_query($con, "SELECT prcnt FROM `dolr_pymnt_entry_detls` WHERE `dlr_pymnt_entry_id`= '$ordrno' and    `postn` ='$postn'");

	if(mysqli_num_rows($res) > 0) {
		$row = mysqli_fetch_object($res);
		$prcnt=$row->prcnt;
		echo $prcnt;
	}else{
		echo 0;
	}
}


if(isset($_POST['ordrno']) && isset($_POST['pstn'])) {
$ordrno = $_POST['ordrno'];
$postn=$_POST['pstn'];
// echo $ordrno." ".$postn;

$res = mysqli_query($con, "SELECT * FROM `dolr_ordr_stmt_postn_dtls` WHERE `orderno`= '$ordrno' and    `postn` ='$postn'  AND aprv_status='3'  ");
	if(mysqli_num_rows($res) > 0) {
		$res = mysqli_query($con, "SELECT SUM(`amount`) as paidamnt FROM `dolr_ordr_stmt_postn_dtls` WHERE `orderno`= '$ordrno' and    `postn` ='$postn'  AND aprv_status='3'  ");
		$row = mysqli_fetch_object($res);
		$paidamnt=$row->paidamnt;
		echo $paidamnt;
	}else{
		echo 0;
	}
}




if(isset($_POST['ordernumber']) && isset($_POST['position'])) {
$ordrno = $_POST['ordernumber'];
$postn=$_POST['position'];
// echo $ordrno." ".$postn;
 $res = mysqli_query($con, "SELECT prsnnm FROM `dolr_pymnt_entry_detls` WHERE dlr_pymnt_entry_id='$ordrno' and postn='$postn'");
	if(mysqli_num_rows($res) > 0) {
		$row = mysqli_fetch_object($res);
		$prsnnm=$row->prsnnm;
		echo $prsnnm;
	}else{
		echo 0;
	}
}
?>
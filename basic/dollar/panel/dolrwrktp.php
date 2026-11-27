<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['ordrno'])) {
$ordrno = $_POST['ordrno'];
$res = mysqli_query($con, "SELECT * from dolr_pymnt_entry where `ordr_no`='$ordrno'");

  if(mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_object($res);
	$wrktyp=$row->wrktyp;
	$ordramnt=$row->ordr_val;
	$dednprcnt=$row->dedn_prcnt;
	$dednamnt=$row->dedn_amnt;
	$dolramnt=$row->col_agr_amnt;
	$coln=$ordramnt-$dednamnt;
  }else{
	$wrktyp=0;
	$ordramnt=0;
	$dednprcnt=0;
	$dednamnt=0;
	$dolramnt=0;
	$coln=0;
  }

$res =mysqli_query($con, "SELECT * FROM `dolr_ordr_stmt_postn_dtls` WHERE `orderno`= '$ordrno' AND aprv_status='3'");
	if(mysqli_num_rows($res) > 0) {
		$res =mysqli_query($con, "SELECT SUM(`amount`) as paidamnt FROM `dolr_ordr_stmt_postn_dtls` WHERE `orderno`= '$ordrno' AND aprv_status='3'");
		$row = mysqli_fetch_object($res);
		$dolrpaid=$row->paidamnt;
		//$dolrpaid=0;
	}else{
		$dolrpaid=0;
	}
	$dolrbalnc=$dolramnt-$dolrpaid;
  echo $wrktyp.'*'.$ordramnt.'*'.$dednprcnt.'*'.$dednamnt.'*'.$dolramnt.'*'.$coln.'*'.$dolrpaid.'*'.$dolrbalnc;
}

?>
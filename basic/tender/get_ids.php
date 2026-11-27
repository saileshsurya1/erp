<?php include("../config.php"); ?>
<?php include("../auth.php"); ?>


<?php
	if(isset($_POST['tend_num'])) {
		$tend_num = mysqli_real_escape_string($con, $_POST['tend_num']);

		$vwqry = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `tndrnum`='$tend_num'");
		$fthqry = mysqli_fetch_object($vwqry);
		$sid = $fthqry->id;
		echo $sid;
	} 

	if(isset($_POST['tnd_num'])) {
		$tnd_num = mysqli_real_escape_string($con, $_POST['tnd_num']);

		$vwtb = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `tndrnum`='$tnd_num'");
		$fthtb = mysqli_fetch_object($vwtb);
		$bid = $fthtb->id;
		echo $bid;
	}

	if((isset($_POST['tndrnum'])) && (isset($_POST['cstngnm']))) {
		$tndrnum = mysqli_real_escape_string($con, $_POST['tndrnum']);
		$cstngnm = mysqli_real_escape_string($con, $_POST['cstngnm']);

		$gtcstid = mysqli_query($con, "SELECT * FROM `tend_costing` WHERE `tndrnum`='$tndrnum' AND `cstnm`='$cstngnm'");
		$fthid = mysqli_fetch_object($gtcstid);
		$cid = $fthid->id;
		echo $cid;
	}

	if((isset($_POST['tndrnm'])) && (isset($_POST['tstngnm']))) {
		$tndrnm = mysqli_real_escape_string($con, $_POST['tndrnm']);
		$tstngnm = mysqli_real_escape_string($con, $_POST['tstngnm']);

		$tstid = mysqli_query($con, "SELECT * FROM `tend_testing` WHERE `tndrnum`='$tndrnm' AND `sysnm`='$tstngnm'");
		$fthtndr = mysqli_fetch_object($tstid);
		$tid = $fthtndr->id;
		echo $tid;
	}

	if(isset($_POST['tndr_nm'])) {
		$tndr_nm = mysqli_real_escape_string($con, $_POST['tndr_nm']);

		$vwtnm = mysqli_query($con, "SELECT * FROM `tend_financial` WHERE `tndrnum`='$tndr_nm'");
		$fchtnm = mysqli_fetch_object($vwtnm);
		$fid = $fchtnm->id;
		echo $fid;
	}

	if((isset($_POST['tndnm'])) && (isset($_POST['jvcnnm']))) {
		$tndnm = mysqli_real_escape_string($con, $_POST['tndnm']);
		$jvcnnm = mysqli_real_escape_string($con, $_POST['jvcnnm']);

		$vtn = mysqli_query($con, "SELECT * FROM `tend_jvcon` WHERE `tndrnum`='$tndnm' AND `jvconnm`='$jvcnnm'");
		$ftn = mysqli_fetch_object($vtn);
		$jvid = $ftn->id;
		echo $jvid;
	}

	if(isset($_POST['tnd_nm'])) {
		$tnd_nm = mysqli_real_escape_string($con, $_POST['tnd_nm']);

		$vwtdnm = mysqli_query($con, "SELECT * FROM `tend_docsupgrd` WHERE `tndrnum`='$tnd_nm'");
		$fchtdnm = mysqli_fetch_object($vwtdnm);
		$duid = $fchtdnm->id;
		echo $duid;
	}

	if(isset($_POST['tnum'])) {
		$tnum = mysqli_real_escape_string($con, $_POST['tnum']);

		$vtdnm = mysqli_query($con, "SELECT * FROM `tend_orderentry` WHERE `tndrnum`='$tnum'");
		$fthtdnm = mysqli_fetch_object($vtdnm);
		$oeid = $fthtdnm->id;
		echo $oeid;
	}

?>
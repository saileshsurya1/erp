<?php include("../config.php"); ?>
<?php 
if(isset($_POST['fdid']) && $_POST['parameter']=="FD" ){
	$fdnumb= $_POST['fdid'];
	//$selctfdtl= mysqli_query($con, "SELECT `fd_amt`,`remaingfd_amt` FROM `fin_fddtls` WHERE `id`='$fdnumb'");
	$selctfdtl= mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdnumb'");
	$fetchfdamt = mysqli_fetch_object($selctfdtl);
	//echo $fetchfdamt->fd_amt .'#'. $fetchfdamt->remaingfd_amt;
	echo json_encode(array("fd_amt"=>$fetchfdamt->fd_amt,"remaingfd_amt"=>$fetchfdamt->remaingfd_amt,"fd_banknm"=>$fetchfdamt->fd_banknm,"fdexpr_date"=>$fetchfdamt->fdexpr_date,"bank_ifsc"=>$fetchfdamt->bank_ifsc,"fd_attach"=>$fetchfdamt->fd_attch));

}
if(isset($_POST['bgid']) && $_POST['parameter']=="BG" ){
	$bgid = $_POST['bgid'];
	$selctfdtl= mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
	$fetchfdamt = mysqli_fetch_object($selctfdtl);
	echo json_encode(array("bg_amnt"=>$fetchfdamt->bg_amnt,"bgexpr_dt"=>$fetchfdamt->bgexpr_dt,"bg_bnknm"=>$fetchfdamt->bg_bnknm,"bgdoc_no"=>$fetchfdamt->bgdoc_no,"bg_attch"=>$fetchfdamt->bg_attch));
}
if(isset($_POST['ddid']) && $_POST['parameter']=="DD" ){
	$ddid = $_POST['ddid'];
	$selctfdtl= mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$ddid'");
	$fetchfdamt = mysqli_fetch_object($selctfdtl);
	echo json_encode(array("amtdd_emd"=>$fetchfdamt->dd_amt,"ddexpr_date"=>$fetchfdamt->ddexpr_date,"dd_banknm"=>$fetchfdamt->dd_banknm,"dd_attch"=>$fetchfdamt->dd_attch));
}
if(isset($_POST['tenderno'])){
	$tenderid =  $_POST['tenderno'];
    $getdprt = mysqli_query($con, "SELECT x.*, y.fullname, z.sname FROM `tend_searching` x, `mstr_emp` y, `tend_state` z WHERE x.`searchby`=y.`id` AND x.`state`=z.`id` AND x.`status`='1' AND x.`id`='$tenderid'");
    $getnmdprt = mysqli_fetch_object($getdprt);
    $dprtid = $getnmdprt->dprtmnt;
    $stateis = mysqli_query($con, "SELECT `id` FROM `prj_state` WHERE `sname`='$getnmdprt->sname'");
    $statedet = mysqli_fetch_object($stateis);
    $stateid = $statedet->id;
    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dprtid'");
    $getnmdprts = mysqli_fetch_object($getdpr);
    $department = $getnmdprts->department;
    $statename = $getnmdprt->sname;
    echo json_encode(array("state"=>$statename,"stateid"=>$stateid,"department"=>$department,"departmentid"=>$dprtid));
}
?>
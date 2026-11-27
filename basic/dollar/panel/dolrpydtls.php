
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['reqno'])) {
$reqno = $_POST['reqno'];
$res = mysqli_query($con, "SELECT x.`odrno`,x.`agnst`,y.`ordr_no` as ordrnmbr from dolr_paymnt_rqst x,dolr_ordr_gnrt y where x.`id`='$reqno' and x.`odrno`=y.`id`");

  if(mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_object($res);
    $agnst=$row->agnst;
	$odrnonm=$row->ordrnmbr;
	$odrnoid=$row->odrno;

		
	// $odrno=$row->odrno;
	// $sqlqwerty=mysqli_query($con,"SELECT ordr_no,id FROM `dolr_pymnt_entry` WHERE status='1' and id='$odrno'");
	// $fetchstate=mysqli_fetch_object($sqlqwerty);
	// $odrnonm=$fetchstate->ordr_no;
	// $odrnoid=$fetchstate->id;

	// $agnst=$row->agnst;
  }else{
		$agnst="NA";
		$odrnonm="NA";
		$odrnoid="NA";
  }
  echo $odrnonm.'*'.$agnst.'*'.$odrnoid;
}

?>
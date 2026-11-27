<?php include("../config.php"); ?>
<?php include("../auth.php"); ?>

<?php
	if(isset($_POST['crschk_form'])) {

		$crschk_form = mysqli_real_escape_string($con, $_POST['crschk_form']);
	  $sql = "SELECT * FROM `tend_crosscheck` WHERE `crosscheck_person`='$_SESSION[ERP_SESS_ID]' AND `is_crosschk`='0' AND `crschk_form`='$crschk_form'";

  	$res = mysqli_query($con, $sql);

  	if(mysqli_num_rows($res) > 0) {
    	echo "<option value=''>Choose Tender Number</option>";
    	while($row = mysqli_fetch_object($res)) {
      		echo "<option value='".$row->tndr_num."'>".$row->tndr_num."</option>";
    	}
  	}
  	else {
  		echo "<option value=''>No Tender Number Found</option>";
  	}
	}

	if(isset($_POST['aprvl_form'])) {

		$aprvl_form = mysqli_real_escape_string($con, $_POST['aprvl_form']);
	  $fsql = "SELECT * FROM `tend_approval` WHERE `aprvl_prsn`='$_SESSION[ERP_SESS_ID]' AND `is_approved`='0' AND `aprvl_form`='$aprvl_form'";

  	$rslt = mysqli_query($con, $fsql);

  	if(mysqli_num_rows($rslt) > 0) {
    	echo "<option value=''>Choose Tender Number</option>";
    	while($fth = mysqli_fetch_object($rslt)) {
      		echo "<option value='".$fth->tender_num."'>".$fth->tender_num."</option>";
    	}
  	}
  	else {
  		echo "<option value=''>No Tender Number Found</option>";
  	}
	}
?>
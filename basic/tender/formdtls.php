<?php include("../config.php"); ?>
<?php include("../auth.php"); ?>

<?php
	if(isset($_POST['tenum'])) {

		$tenum = mysqli_real_escape_string($con, $_POST['tenum']);
  	$sql = "SELECT * FROM `tend_crosscheck` WHERE `crosscheck_person`='$_SESSION[ERP_SESS_ID]' AND `is_crosschk`='0' AND `tndr_num`='$tenum'";

  	$res = mysqli_query($con, $sql);

  	if(mysqli_num_rows($res) > 0) {
    	echo "<option value=''>--- Select Any One ---</option>";
    	while($row = mysqli_fetch_object($res)) {
      		echo "<option value='".$row->fnames."'>".$row->fnames."</option>";
    	}
  	}
  	else {
  		echo "<option value=''>No Data Found</option>";
  	}
	}

	if(isset($_POST['tender_num'])) {

		$tender_num = mysqli_real_escape_string($con, $_POST['tender_num']);
  	$fsql = "SELECT * FROM `tend_approval` WHERE `aprvl_prsn`='$_SESSION[ERP_SESS_ID]' AND `is_approved`='0' AND `tender_num`='$tender_num'";

  	$rslt = mysqli_query($con, $fsql);

  	if(mysqli_num_rows($rslt) > 0) {
    	echo "<option value=''>--- Select Any One ---</option>";
    	while($fth = mysqli_fetch_object($rslt)) {
      		echo "<option value='".$fth->frm_names."'>".$fth->frm_names."</option>";
    	}
  	}
  	else {
  		echo "<option value=''>No Data Found</option>";
  	}
	}
?>
<?php include("../config.php"); ?>

<?php
  if (isset($_POST['orgpdfrm'])) {

		$orgid = mysqli_real_escape_string($con, $_POST['orgpdfrm']);
    $gtbacc = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `orgid`='$orgid' AND `status`='1'");

    echo "<option value=''>Pick A Bank Account</option>";
    while ($fthbacc = mysqli_fetch_object($gtbacc)) {
    	echo "<option value='".$fthbacc->id."'>".$fthbacc->accnm."</option>";
    }
  }

?>
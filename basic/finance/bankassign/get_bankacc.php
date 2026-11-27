<?php include("../../config.php"); ?>

<?php
  if (isset($_POST['orgpdfrm'])) {
	$orgid = mysqli_real_escape_string($con, $_POST['orgpdfrm']);
    $gtbacc = mysqli_query($con, "SELECT `accnm`,`id` FROM `fin_bankaccount` WHERE `orgid`='".$orgid."' AND `status`='1'");
    echo "<option value=''>Pick A Bank Account</option>";
    while ($fthbacc = mysqli_fetch_object($gtbacc)) {
    	echo "<option value='".$fthbacc->id."'>".$fthbacc->accnm."</option>";
    }
  }
  // rani 20.08..2026
   if (isset($_POST['bnkaccnt'])) { 
    $bnkaccnt = mysqli_real_escape_string($con, $_POST['bnkaccnt']); 
    $gtaccnum = mysqli_query($con, " SELECT `accntnum`, `id` FROM `fin_bankaccount` WHERE `id`='".$bnkaccnt."' AND `status`='1' "); 
     echo "<option value=''>Pick A Bank Account Number</option>";
    while ($fthaccnum = mysqli_fetch_object($gtaccnum)) { 
      echo "<option value='".$fthaccnum->accntnum."'>" .$fthaccnum->accntnum. "</option>"; 
    } 
  }

?>
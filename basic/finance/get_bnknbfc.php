<?php include("../config.php"); ?>
<?php
	if(isset($_POST['loanaccno'])) {

		$lnacnmid = mysqli_real_escape_string($con, $_POST['loanaccno']);

	  $lnsql = mysqli_query($con, "SELECT * FROM `fin_loan` WHERE `id`= '$lnacnmid'");
	  $fthloan = mysqli_fetch_object($lnsql);

	  if(mysqli_num_rows($lnsql) > 0) {

			if ($fthloan->bnkname != 0) {
	    	$bnkid = $fthloan->bnkname;
	    	$bnkqr = mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`='$bnkid'");
	    	$fchbnk = mysqli_fetch_object($bnkqr);
	    	echo "Bank#".$fchbnk->bnkname;
	    }

	    else {
	    	$nbfcid = $fthloan->nbfcnm;
	    	$nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`='$nbfcid'");
	    	$fchnbfc = mysqli_fetch_object($nbfcqr);
	    	echo "NBFC#".$fchnbfc->nbfcname;
	    }
	  }

		else {
		  echo "<option value=''>No Bank/NBFC Found</option>";
		}
	}
?>
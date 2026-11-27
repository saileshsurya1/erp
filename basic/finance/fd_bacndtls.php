<?php include("../config.php"); ?>

<?php
	if(isset($_POST['accountno'])) {


	$accnum = mysqli_real_escape_string($con, $_POST['accountno']);


       $sqlacntd = "SELECT * FROM `fin_bank` WHERE `accnum`='$accnum' AND `status`='1'";
 
	  	$resultacn = mysqli_query($con, $sqlacntd);	

	  	$fetchsr= mysqli_fetch_object($resultacn);

	  	echo $fetchsr->bnkname.'#'.$fetchsr->ifsc.'#'.$fetchsr->cifno;

	}



	?>


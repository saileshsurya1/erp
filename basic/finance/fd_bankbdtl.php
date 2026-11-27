<?php include("../config.php"); ?>
<?php
	if(isset($_POST['organisation'])) {

		$orgnst = mysqli_real_escape_string($con, $_POST['organisation']);

       $sqlorg = "SELECT * FROM `fin_bank` WHERE `orgname`='$orgnst' AND `status`='1'";
     
	  	$resulto = mysqli_query($con, $sqlorg);
		
            echo "<option value=''>"."--- Select---" ."</option>";
		 while ($roworg = mysqli_fetch_object($resulto)) {

            echo "<option value='$roworg->accnum'>".$roworg->accnum."</option>";

             }   

	}

	?>

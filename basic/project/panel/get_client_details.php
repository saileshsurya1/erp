<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['clnt_name'])) { 
		$clnt_name = $_POST['clnt_name'];
?>
				
		<?php  
			$selb = "SELECT * FROM `fin_customers`  WHERE `id` = '$clnt_name' AND `cust_status` = '1' AND `status` = '1' ";

			$resb = mysqli_query($con,$selb);
			$fetc = mysqli_fetch_object($resb);

			echo $fetc->cusmail.'*'.$fetc->mobileno.'*'.$fetc->gstin.'*'.$fetc->pan.'*'.$fetc->shpadd.'*'.$fetc->biladd;
		?>
<?php } ?>



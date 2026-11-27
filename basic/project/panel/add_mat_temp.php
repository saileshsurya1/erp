<?php 
	include("../../config.php"); 
	session_start();
?>

<?php 
	$chk = count($_POST['choose_mat']);

	for($i=0; $i<$chk; $i++){

		$chknew = $_POST['choose_mat'][$i];
		$unique_id=  $_SESSION['UNQ']; // session value;
		$req_no = $_POST["req_no$chknew"];
		$mat_id = $_POST["mat_id$chknew"];
		$stock_godown = $_POST["stock_godown$chknew"];
		$reqd_qty = $_POST["reqd_qty$chknew"];
		$issued_qty = $_POST["issued_qty$chknew"];

		$insqry= mysqli_query($con, "INSERT INTO `prj_mat_issue_vitual_table`(`req_no`,`mat_id`, `stock_godown`, `reqd_qty`, `issued_qty`, `unique_id`, `status`) VALUES ('$req_no', '$mat_id', '$stock_godown', '$reqd_qty', '$issued_qty', '$unique_id', '1')");
	}

?>
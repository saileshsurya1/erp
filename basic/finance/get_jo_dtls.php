<?php include("../config.php"); ?>
<?php
	if(isset($_POST['vendornm']) && isset($_POST['prjnm'])) {
		$vndrid = mysqli_real_escape_string($con, $_POST['vendornm']);
		$prjctid = mysqli_real_escape_string($con, $_POST['prjnm']);
		$joqr = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `vendor`='$vndrid' AND `proj_id`='$prjctid' AND `jon`!='' AND `jo_status` = '0'");
		if (mysqli_num_rows($joqr) > 0) {
			echo "<option value=''>--- Pick A JO ---</option>";
			while ($fthjo = mysqli_fetch_object($joqr)) {
				echo "<option value='$fthjo->jon'>".$fthjo->jon."</option>";
			}
		}
		else {
			echo "<option value=''>No JO Found</option>";
		}
	}
?>
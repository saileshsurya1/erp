<?php include("../../config.php"); ?>

<?php
	if(isset($_POST['contact_person'])) {
		$contact_person = $_POST['contact_person'];
	  	$sql = "SELECT x.* FROM `mstr_emp` x WHERE x.`status` = '1' AND x.`id`='$contact_person'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		echo  json_encode(array('emp_contact' => $row->contact,'emp_email'=>$row->uemail,'emp_name'=>$row->fullname ));
	  
	}
?>
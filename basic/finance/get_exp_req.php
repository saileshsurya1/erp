<?php include("../config.php"); ?>
<?php
	if(isset($_POST['expns_for'])) {
		$expns_for = mysqli_real_escape_string($con, $_POST['expns_for']);
		$prjct = mysqli_real_escape_string($con, $_POST['prjct']);
		$sub_prjct = mysqli_real_escape_string($con, $_POST['sub_prjct']);
		$bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
		if ($bmsnm=='') {
			$bmstn ='0';
		}else{
			$bmstn =$bmsnm;
		}
	
		$sql = mysqli_query($con,"SELECT `id`,`req_no` FROM `exp_payment_request` WHERE `status`='1' AND `req_for`='$expns_for' AND `project_id`='$prjct' AND `sub_project_id`='$sub_prjct' AND `bill_milestone`='$bmstn' AND `is_approve_show`='3'");
		if(mysqli_num_rows($sql) > 0) {
			$sbprj = "<option value=''>--- Pick Sub Project ---</option>";
			while($row = mysqli_fetch_object($sql)) {
				$sbprj .= "<option value='".$row->req_no."'>".$row->req_no."</option>";
			}
		}else {
			$sbprj = "<option value=''>No Request Found</option>";
		}
		
		$final_list = ['expreq' => $sbprj];
		echo json_encode($final_list);
	}
	if(isset($_POST['expreqno'])) {
		$expreqno = mysqli_real_escape_string($con, $_POST['expreqno']);
		$sql = mysqli_query($con,"SELECT ROUND(total_amount) AS total_amount FROM `exp_payment_request` WHERE `req_no`='$expreqno'");
		if(mysqli_num_rows($sql) > 0) {

	    $fchecd = mysqli_fetch_object($sql);

	    echo $fchecd->total_amount;

	  }else {

	  	$bmss = "<option value=''>No Record Found</option>";

	  }
		
		
	}
?>


<?php include("../../config.php"); ?>
<?php
	// print_r($_POST);
	if(isset($_POST['bnkname'])) 
	{

		$bnkid = mysqli_real_escape_string($con, $_POST['bnkname']);
		if ($_POST['acc_type_val']=='bank_acc') 
		{
			$res = mysqli_query($con, "SELECT x.*,y.`lname`, z.`id` AS `orgid`, z.`organisation` FROM `fin_bank` x, `fin_location` y, `prj_organisation` z WHERE x.`location`=y.`id` AND x.`orgname`=z.`id` AND x.`id`='$bnkid'");
			if(mysqli_num_rows($res) > 0) 
			{
		    	while($row = mysqli_fetch_object($res)) 
		    	{
		      		echo $row->ifsc.'#'.$row->lname.'#'.$row->accnum.'#'.$row->organisation.'#'.$row->orgid;
		    	}
		  	}
		}

		if ($_POST['acc_type_val']=='work_capital_acc') 
		{
			$res = mysqli_query($con, "SELECT x.*, z.`id` AS `orgid`, z.`organisation` FROM `fin_work_capital` x, `prj_organisation` z WHERE x.`org_id`=z.`id` AND x.`id`='$bnkid'");
			if(mysqli_num_rows($res) > 0) 
			{
		    	while($row = mysqli_fetch_object($res)) 
		    	{
		      		echo $row->ifsc.'#'.$row->bnkloc.'#'.$row->bnkaccno.'#'.$row->organisation.'#'.$row->orgid;
		    	}
		  	}
		}

	} 
	else 
	{
		header('location: addloan.php');
	}
?>
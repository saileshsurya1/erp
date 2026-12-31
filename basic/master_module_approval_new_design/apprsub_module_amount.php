<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
	$module = $_REQUEST['module'];
	$smodule = $_REQUEST['smodule'];
	if(!empty($_REQUEST['submodule'])){
	$submodule = $_REQUEST['submodule'];
	$eq = "SELECT * FROM `module_emp_payappr_stage`  WHERE module = ".$module." AND `sub_module`= ".$smodule." AND `sub_sub_module`= ".$submodule." ORDER BY id DESC LIMIT 1";
	$efq = mysqli_query($con, $eq);
	}else{
	$eq = "SELECT * FROM `module_emp_payappr_stage`  WHERE module = ".$module." AND `sub_module`= ".$smodule." ORDER BY id DESC LIMIT 1";
	$efq = mysqli_query($con, $eq);
	}
	$count = mysqli_num_rows($efq);
	if($count > 0){
	 $getsprj = mysqli_fetch_object($efq);
	 $amount = $getsprj->max_amnt;
	}else{
		$amount = 0;
	}
	echo $amount;
?>

<?php include("../config.php"); ?>
<?php
	if(isset($_POST['p_id']))  {

$id = mysqli_real_escape_string($con,$_POST['p_id']); 
// echo $id;


	$sql = "SELECT * FROM `tend_costing_pbitotal` WHERE CAST(`id` AS DECIMAL) = CAST($id AS DECIMAL)";
	//echo "SELECT * FROM `tend_costing_pbitotal` WHERE CAST(tl_sum_tol AS DECIMAL) = CAST($id AS DECIMAL)";
	$res = mysqli_query($con, $sql);
	$row = mysqli_fetch_object($res);
$act_val =  $row->lpp_sum_tol;  
echo $act_val;
	}
?>



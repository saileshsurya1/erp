<?php include("../config.php"); ?>
<?php
	if(isset($_POST['id']))  {

$id = $_POST['id']; 
 //echo "hi";


	$sql = "SELECT * FROM `tend_costing_pbitotal` WHERE CAST(`id` AS DECIMAL) = CAST($id AS DECIMAL) ";
	//echo "SELECT * FROM `tend_costing_pbitotal` WHERE CAST(tl_sum_tol AS DECIMAL) = CAST($id AS DECIMAL)";
	$res = mysqli_query($con, $sql);
	$row = mysqli_fetch_object($res);
$bid_val =  $row->tl_sum_tol;  
echo $bid_val;
	}
?>



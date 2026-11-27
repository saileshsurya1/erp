<?php include("../../config.php"); 
session_start();?>

<?php 

$chk = count($_POST['choose_mat']);

for($i=0; $i<$chk; $i++){

$unique_id=  $_SESSION['UNQ']; // session value;

$material_id = $_POST['material_id'][$i];
$pr_no = $_POST['pr_no'][$i];
$qty = $_POST['qty_vrtl'][$i];

$insqry= mysqli_query($con, "INSERT INTO `prj_quote_material_vitual_table`(`material_id`, `pr_no`, `qty`, `unique_id`, `status`) VALUES ('$material_id', '$pr_no', '$qty', '$unique_id', '1')");

}
 //echo $_SESSION['UNQ'];

?>
<?php include("../../config.php"); 
session_start();?>

<?php 

$chk = count($_POST['po_no']);

for($i=0; $i<$chk; $i++){

$unique_id=  $_SESSION['UNQ']; // session value;
$po_no =$_POST['po_no'][$i];
$ref_inv_no = $_POST['ref_inv_no'][$i];
$modl_id = $_POST['modl_id'][$i];
$uom = $_POST['uom'][$i];
$ordr_qty = $_POST['ordr_qty'][$i];
$dispatched_qty = $_POST['dispatched_qty'][$i];
$pending = $_POST['pending'][$i];

$insqry= mysqli_query($con, "INSERT INTO `prj_dispatch_initial_po_material`(`po_no`,`modl_id`, `uom`, `ordr_qty`, `dispatched_qty`, `pending`, `unique_id`,`ref_inv_no`, `status`) VALUES ('$po_no','$modl_id', '$uom', '$ordr_qty', '$dispatched_qty', '$pending', '$unique_id','$ref_inv_no', '1')");

}
 

?>


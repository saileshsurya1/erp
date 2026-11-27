<?php include("../../config.php"); 
session_start();?>

<?php 

$chk = count($_POST['pr_no']);

for($i=0; $i<$chk; $i++){

$unique_id=  $_SESSION['UNQ']; // session value;
$pr_no =$_POST['pr_no'][$i];
$ref_po_no = $_POST['ref_po_no'][$i];
$ref_inv_no = $_POST['ref_inv_no'][$i];
$matrl_id_pr = $_POST['matrl_id_pr'][$i];
$uom_pr = $_POST['uom_pr'][$i];
$ordr_qty_pr = $_POST['ordr_qty_pr'][$i];
$dispatched_qty_pr = $_POST['dispatched_qty_pr'][$i];
$pending_pr = $_POST['pending_pr'][$i];

$insqry= mysqli_query($con, "INSERT INTO `prj_dispatch_initial_pr_material`(`pr_no`,`ref_po_no`,`ref_inv_no`, `matrl_id_pr`, `uom_pr`, `ordr_qty_pr`, `dispatched_qty_pr`, `pending_pr`, `unique_id`, `status`) VALUES ('$pr_no','$ref_po_no' ,'$ref_inv_no','$matrl_id_pr', '$uom_pr', '$ordr_qty_pr', '$dispatched_qty_pr', '$pending_pr', '$unique_id', '1')");

}
 

?>


<?php include("../../config.php"); 
session_start();?>

<?php 
$_SESSION['ptrm_type'] = $_POST['ssn_tp'];
$_SESSION['ptrm_id'] = $_POST['ssn_pid'];
?>
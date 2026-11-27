<?php include("../../config.php"); 
session_start();?>

<?php 
$id = $_POST['nw_id'];
$cncl_by_id = $_SESSION['ERP_SESS_ID'];
$cncl = $_POST['cancel_rsn'];
$up_qry= mysqli_query($con, "UPDATE `pur_rate_request` SET `cncl_reason`= '$cncl',`cncl_flag`='1',`cncl_by_id`='$cncl_by_id' WHERE `id`=".$id);

if ($up_qry) {
include_once('tlgrm_rr_cncl_ntfcn.php'); 
}
?>
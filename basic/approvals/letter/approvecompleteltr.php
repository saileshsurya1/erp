<?php 
require_once('../../config.php'); 
session_start(); 

$id = $_GET['id'];
$reasgnfrm = $_GET['assign_to'];
$updstat = 4;
$dt = date('Y-m-d h:i:s');

if($updstat == 4){
  $sql="UPDATE `reasgn_ltr_dtls` SET `complt_dt`='$dt',`status`='2' WHERE `reassign_to`='$reasgnfrm' AND `recv_id`='$id' AND `status`='0'";
  $query = mysqli_query($con,$sql);
}

$sql="UPDATE `recv_ltr_dtls` SET `letter_status`='".$updstat."',`comptdt`='".$dt."' WHERE `id`='".$id."'";
$query2 = mysqli_query($con,$sql);
if($query2)
{
  header('Location: ' . $_SERVER['HTTP_REFERER']);
}

?>
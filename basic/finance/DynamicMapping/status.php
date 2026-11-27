<?php
require_once('../../auth.php');
require_once('../../config.php');
if (isset($_GET['id'])) {
  $date = date("Y-m-d H:i:s"); 
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $user_ip = $_SERVER['REMOTE_ADDR'];
  $_SESSION['user_ip'] = $user_ip;
  $creator =  $sessionid; 
  $update_id = $_GET['id'];
  $status = $_GET['status'];
  if($status=='1')
  {
    $update_query = mysqli_query($con,"UPDATE fin_dyanamic_maping SET `status`='0' WHERE id='$update_id'");
    $sql2 = mysqli_query($con, "INSERT INTO `fin_dyanamic_maping_his`(`parent_id`, `descp`,`remark`, `createor`, `date`, `id_add`) VALUES ('$update_id','Deactived','Deactived','$creator','$date','$user_ip')");
    if($update_query)
    {
      echo "<script>window.location.href='DynamicMapping.php';</script>";
    }
  }
  else if($status=='0')
  {
    $update_query = mysqli_query($con,"UPDATE fin_dyanamic_maping SET `status`='1' WHERE id='$update_id'");
    $sql2 = mysqli_query($con, "INSERT INTO `fin_dyanamic_maping_his`(`parent_id`, `descp`,`remark`, `createor`, `date`, `id_add`) VALUES ('$update_id','Activated','Activated','$creator','$date','$user_ip')");
    if($update_query)
    {
      echo "<script>window.location.href='DynamicMapping.php';</script>"; 
    }
  }
}
?>
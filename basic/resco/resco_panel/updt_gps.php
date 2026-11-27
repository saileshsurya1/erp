<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$RemarkData = $_POST["RemarkData"];
  $interRemark = $_POST["id"];
  // echo"UPDATE api_user_internet_status SET remarks='".$RemarkData."', remarks_stat='0' WHERE id = $interRemark";exit;
  $sql  = "UPDATE api_user_internet_status SET remarks='".$RemarkData."', remarks_stat='0' WHERE id =".$interRemark;
  $stmt = mysqli_query($con,$sql);
  ?>

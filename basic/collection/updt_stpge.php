
<?php
require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
  $stoppageName = $_POST["stoppageName"];
  $stoppageType = $_POST["stoppageType"];
  $stoppagePurpose = $_POST["stoppagePurpose"];
  $stoppageLat = $_POST["stoppageLat"];
  $stoppageLng = $_POST["stoppageLng"];
  $UserId = $_POST["UserId"];
  $UpdateUPStoppage = $_POST["id"];
  $CreatedBy = $_SESSION['ERP_SESS_ID'];
  $CreatedAt = date('Y-m-d H:i:sa');
  if($stoppageType == "Official"){
    $sql = "INSERT INTO `api_sur_upstoppage`(`upstoppage_name`, `emp_id`, `upstoppage_purpose`, `upstoppage_lat`, `upstoppage_lng`, `upstoppage_createdby`, `upstoppage_createdat`) 
      VALUES ('$stoppageName','$UserId','$stoppagePurpose','$stoppageLat','$stoppageLng','$CreatedBy','$CreatedAt')";
    $stmt = mysqli_query($con,$sql);
  }
  // echo "UPDATE `api_user_location` SET `identified_stopage`='$stoppageName',`stopage_type`='$stoppageType',`stopage_purpose`='$stoppagePurpose',`stopage_stat`= 1 WHERE `id` = '$UpdateUPStoppage'";exit();

   $sql1 = "UPDATE `api_user_location` SET `identified_stopage`='$stoppageName',`stopage_type`='$stoppageType',`stopage_purpose`='$stoppagePurpose',`stopage_stat`= 1 WHERE `id` = '$UpdateUPStoppage'";
  $stmt1 = mysqli_query($con,$sql1);

?>

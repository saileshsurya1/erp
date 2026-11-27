<?php require_once('../auth.php'); ?>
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
  $site_id=$_POST["site_id"];
      $sql1 = "UPDATE `api_user_location` SET `identified_stopage`='$stoppageName',`stopage_purpose`='$stoppagePurpose' ,`stopage_stat`= 1 WHERE `id` = '$UpdateUPStoppage' ";
  $stmt1 = mysqli_query($con,$sql1);
//   if ($stoppageType == "Official") {
        $sql = "UPDATE `api_sur_upstoppage`  SET `upstoppage_name` = '$stoppageName' WHERE `upstoppage_id` = '$site_id'";
      $stmt = mysqli_query($con, $sql);
//   }

?>

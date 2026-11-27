<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$RemarkData = $_POST["RemarkData"];
  $gpsRemark = $_POST["id"];
  $sql  = "UPDATE api_user_gps_status SET remarks='".$RemarkData."', remarks_stat='0' WHERE id =".$gpsRemark;
  $stmt = mysqli_query($con,$sql);
 ?>
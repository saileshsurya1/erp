<?php include("../config.php"); ?>
<?php
if(isset($_POST['s_id'])) {
  $sql = "SELECT * from `crmwtp_district` where `sid`=".mysqli_real_escape_string($con, $_POST['s_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->distname."</option>";
    }
  }
} 
?>
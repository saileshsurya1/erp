<?php include("../../config.php"); ?>
<?php
if(isset($_POST['st_id'])) {
  $sql = "select * from `prj_district` where `stid`=".mysqli_real_escape_string($con, $_POST['st_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->distname."</option>";
    }
  }
} else {
  header('location: addblock.php');
}
?>
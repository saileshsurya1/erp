<?php include("../../config.php"); ?>
<?php
if(isset($_POST['d_id'])) {
  $sql = "select * from `prj_block` where `did`=".mysqli_real_escape_string($con, $_POST['d_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->blockname."</option>";
    }
  }
} else {
  header('location: addgpanchayat.php');
}
?>
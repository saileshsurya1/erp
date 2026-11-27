<?php include("../config.php"); ?>
<?php
if(isset($_POST['bid'])) {
  $sql = "SELECT * FROM tend_gp WHERE bid=".mysqli_real_escape_string($con, $_POST['bid']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Choose Gram Panchayat</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->gpname."</option>";
    }
  }
} else {
  header('location: addvillage.php');
}
?>
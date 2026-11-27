<?php include("../config.php"); ?>
<?php
if(isset($_POST['v_id'])) {
	$vid = $_POST['v_id'];
  $sql = "select * from `prj_village` where `gid`= '$vid' AND status = '1' ";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->villagename."</option>";
    }
  }
} else {
  header('location: addvillage.php');
}
?>
<?php include("../config.php"); ?>
<?php
if(isset($_POST['g_id'])) {
	$gid = $_POST['g_id'];
  $sql = "select * from `prj_gpanchayat` where `bid`= '$gid' ";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->gpname."</option>";
    }
  }
} else {
  header('location: addvillage.php');
}
?>
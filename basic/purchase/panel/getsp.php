<?php include("../../config.php"); ?>
<?php
if(isset($_POST['prid'])) {
	$prid = $_POST['prid'];
  $sql = "SELECT * from `prj_subproject` where `pid`=$prid AND `status` = '1' ";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select Sub Project</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->spname."</option>";
    }
  }
} 
?>
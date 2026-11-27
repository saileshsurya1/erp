<?php include("../../config.php"); ?>
<?php
if(isset($_POST['prid'])) {
	$prj = $_POST['prid'];
  $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $prj";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->spname."</option>";
    }
  }
} 
?>
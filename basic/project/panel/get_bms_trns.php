<?php include("../../config.php"); ?>
<?php
if(isset($_POST['prid'])) {
	$prid = $_POST['prid'];
  $sql = "SELECT * from `prj_sub_bms` where `project_id`=$prid AND bms_type = 'Work' ";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select Billing Milestone</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->sub_bms."</option>";
    }
  }
} 
?>
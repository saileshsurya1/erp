<?php include("../../config.php"); ?>
<?php
if(isset($_POST['spid'])) {
	$prid = $_POST['prid'];
	$spid = $_POST['spid'];
  $sql = "SELECT DISTINCT y.`vendor_name`, y.`id` FROM `prj_material_rqst` x, `prj_vendor` y WHERE x.`prj_id` = $prid AND x.`sp_id` = $spid AND x.`vndr_id` = y.`id` ";

  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select Vendor</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->vendor_name."</option>";
    }
  }
} 
?>
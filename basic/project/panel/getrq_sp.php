<?php include("../../config.php"); ?>
<?php
if(isset($_POST['prid'])) {
	$prid = $_POST['prid'];
	$vndrid = $_POST['vndrid'];
  $sql = "SELECT DISTINCT a.`spname`,x.`spj_id` FROM `prj_vendor_assign` x, `prj_project` y, `prj_order` z, `prj_subproject` a WHERE x.`vendor_id`=$vndrid AND x.`project_id` = z.`id` AND z.`project_name` = $prid AND x.`spj_id` = a.`id` AND x.`status` = '1' ";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select Sub Project</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->spj_id."'>".$row->spname."</option>";
    }
  }
} 
?>
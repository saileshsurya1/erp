<?php include("../../config.php"); ?>
<?php
if(isset($_POST['in_no'])) {
	$in_no = $_POST['in_no'];
	

   $sql = "SELECT y.`inventory_name`,y.`id` FROM `prj_mrn` x,`prj_inventory`y WHERE x.`inv_no` = '$in_no' AND x.`status` = '1'  and y.`id`=x.`godwn_id` ";

  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    //echo "<option value=''>Select Godown Name</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->inventory_name."</option>";
    }
  }
} 
?>
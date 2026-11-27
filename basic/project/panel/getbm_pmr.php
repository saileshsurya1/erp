<?php include("../../config.php"); ?>
<?php
if(isset($_POST['prid'])) {
	$prid = $_POST['prid'];
	$spd = $_POST['spd'];
  $sql = "SELECT pmr_no from `prj_mtrl_rtrn_gdwn` where `prj_id`=$prid AND sp_id = $spd ";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select PMR No</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->pmr_no."'>".$row->pmr_no."</option>";
    }
  }
} 
?>
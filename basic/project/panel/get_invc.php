<?php include("../../config.php"); ?>
<?php
if(isset($_POST['spl_id'])) {
	$spl = $_POST['spl_id'];
	

  $sql = "SELECT inv_no FROM `prj_mrn` WHERE `suplr_name_id` = '$spl' AND `status` = '1' ";

  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select Invoice No</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->inv_no."'>".$row->inv_no."</option>";
    }
  }
} 
?>
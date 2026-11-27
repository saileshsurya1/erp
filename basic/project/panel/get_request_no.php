<?php include("../../config.php"); ?>
<?php
if(isset($_POST['vndr'])) {
	$prid = $_POST['prid'];
	$spid = $_POST['spid'];
  $vndr = $_POST['vndr'];

  $sql = "SELECT req_no FROM `prj_material_rqst` WHERE `prj_id` = '$prid' AND `sp_id` = '$spid' AND `vndr_id` = '$vndr' ";

  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select Req No</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->req_no."'>".$row->req_no."</option>";
    }
  }
} 
?>
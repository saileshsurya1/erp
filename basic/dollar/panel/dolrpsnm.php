<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['pstn'])) {
$pstn = $_POST['pstn'];
 $ordrid = $_POST['ordrid'];
$res = mysqli_query($con, "SELECT * FROM `dolr_ordr_gnrt_postndetls`  where `dolr_ordr_gnrt_id`='$ordrid' and `postn`='$pstn' ");

  if(mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_object($res);
	$prsnnm = $row->prsn_name;
  }else{
  	$prsnnm="NA";
  }
  echo $prsnnm;
}  ?>
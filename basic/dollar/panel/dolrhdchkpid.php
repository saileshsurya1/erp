
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['s_nm'])) {
$s_nm = $_POST['s_nm'];
$res = mysqli_query($con, "SELECT * from dolr_head where `id`='$s_nm'");
  if(mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_object($res);
	$wrktyp=$row->dolrpid;
  }else{
	$wrktyp="NA";
  }
  echo $wrktyp;
}
?>
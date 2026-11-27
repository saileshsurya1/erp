<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];
$delete_id = $_REQUEST['delete_id'];
$delquery=mysqli_query($con,"update fin_voucher_details set status='0' where id='$delete_id'") or die(mysqli_error());
?>
<!-- <script>
alert('Deleted Successfully ...........');

</script> -->
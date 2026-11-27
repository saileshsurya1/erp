<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
$rcid = $_GET['rcid'];

mysqli_query($con,"update prj_joborder_req_dtls set status='0' where id='$rcid'") or die(mysqli_error($con));

?>
<script>
getedtdtls2();
</script>
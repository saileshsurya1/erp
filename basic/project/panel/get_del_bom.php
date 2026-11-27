<?php 

require_once('../../config.php'); 

$rcid = $_GET['rcid'];
//$unqe = $_GET['unq'];

mysqli_query($con,"DELETE FROM prj_bom_labour WHERE id='$rcid'") or die(mysqli_error($con));

?>
<script>
	getedtdtls2();
</script>
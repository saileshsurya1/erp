<?php 
require_once('../../auth.php');
require_once('../../config.php');
if(isset($_GET['valid']) && isset($_GET['oval']))
{
	$valid = $_GET['valid'];
	$oval = $_GET['oval'];
	
	
	mysqli_query($con,"update prj_machinary_tools set stat='0' where id='$valid' and order_id='$oval'") or die(mysqli_error($con));
		
}
?>
<script>
document.location.reload(true);
</script>

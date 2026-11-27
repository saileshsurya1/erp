<?php
if(isset($_POST['vnd_id']))
{
	$ven_val = $_POST['vnd_id'];
	?>
	<a href="download_vendor_workstatus.php?ven_id=<?php echo $ven_val;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a>
	<?php

}
else if(isset($_POST['vnd_id']))
{
	$ven_val = $_POST['vnd_id'];
	?>
	<a href="download_vendor_workstatus.php?ven_id=<?php echo $ven_val;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a>
	<?php
}
?>
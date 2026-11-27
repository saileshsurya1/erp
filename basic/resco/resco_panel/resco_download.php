<?php
if(isset($_POST['p_id']) && isset($_POST['spname']))
{
	$date_val = $_POST['p_id'];
	$spname = $_POST['spname'];
	?>
	<a href="download_technician_ticketstatus.php?date=<?php echo $date_val;?>&spname=<?php echo $spname; ?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a>
	<?php

}
else if(isset($_POST['p_id']))
{
	$date_val = $_POST['p_id'];
	?>
	<a href="download_technician_ticketstatus.php?date=<?php echo $date_val;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a>
	<?php
}
?>
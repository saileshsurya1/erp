<?php
if(isset($_POST['prid']) && isset($_POST['sprid']))
{
	$prid = $_POST['prid'];
	$sprid = $_POST['sprid'];
	?>
	<a href="download_pro_bms_report.php?prid=<?php echo $prid;?>&sprid=<?php echo $sprid; ?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a>
	<?php
}
?>
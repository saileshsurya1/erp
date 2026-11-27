<?php
if(isset($_POST['vndr_id']))
{
	 $ven_val = $_POST['vndr_id'];
	?>
	<a href="download_vendor_assign.php?ven_id=<?php echo $ven_val;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a>


	<?php

}

if((isset($_POST['pct_id']))  && (isset($_POST['vnd_id']))  && (!isset($_POST['spct_id'])))
{
	 $ven_val = $_POST['vnd_id'];
	 $pct_id = $_POST['pct_id'];
?>
	<a href="download_vendor_assign.php?ven_id=<?php echo $ven_val;?> && pct_id=<?=$pct_id;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a>


	<?php

}

if((isset($_POST['pct_id']))  && (isset($_POST['spct_id'])) && (isset($_POST['vnd_id']))  ) 
{
	 $ven_val = $_POST['vnd_id'];
	 $pct_id = $_POST['pct_id'];
	 $spct_id = $_POST['spct_id'];
?>
	<a href="download_vendor_assign.php?ven_id=<?php echo $ven_val;?> && pct_id=<?=$pct_id;?> && spct_id=<?=$spct_id?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a>


<?php

}

?>


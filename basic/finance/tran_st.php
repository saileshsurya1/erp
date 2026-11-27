<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$invno = $_REQUEST['invno'];

$billstate ="";


	$getinv = mysqli_query($con,"select * from transport_entry where invno='$invno'") or die(mysqli_error($con));
	while($invobj = mysqli_fetch_object($getinv))
	{
	$billstate = $invobj->billstate;
	}
	
	$sid = "";
	$sname = "";
	
    $getst = mysqli_query($con,"select * from prj_state where id='$billstate'") or die(mysqli_error($con));
	while($starray = mysqli_fetch_object($getst))
	{
	$sid = $starray->id;
	$sname = $starray->sname;
	}


?>
<input type="text" name="sts" id="sts" readonly class="form-control" value="<?php echo $sname; ?>">
<input type="hidden" name="st" id="st" class="form-control" value="<?php echo $sid; ?>">

	<?php /* <select name="st" id="st" class="form-control" onchange="projLoadforTransport()">
	<?php 
	$getst = mysqli_query($con,"select * from prj_state where id='$billstate'") or die(mysqli_error($con));
	while($starray = mysqli_fetch_object($getst))
	{
	$sid = $starray->id;
	$sname = $starray->sname;
	?>
	<option value="<?php echo $sid; ?>"><?php echo $sname; ?></option>
	<?php
	}
	?>
	</select> */?>
	
	<script type="text/javascript">
	projLoadforTransport();
	</script>









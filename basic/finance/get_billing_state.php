<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php

if(isset($_REQUEST['org']))
{
	$org = $_REQUEST['org'];
	//$orgs = "AND org_id='$org'";
}
else
{
	$orgs = "";
}


$matt11 = "SELECT id,sname FROM prj_state WHERE id IN(SELECT sid FROM pur_address WHERE org_id=$org AND status= '1' group by sid) AND status='1' ORDER BY sname ASC";
$ftchmatt11 = mysqli_query($con,$matt11);
?>
<!-- <select name="billstate" id="billstate" class="form-control" onchange="getDtls(),getSubProj()"> -->
<select name="billstate" id="billstate" class="form-control select2" onchange="getorggst(this.value)">
	<option value="">--- Select ---</option>
	<?php while ($rec = mysqli_fetch_object($ftchmatt11)) {
		$id=$rec->id;
		$sname=$rec->sname;
		$sname=ucwords(strtolower($sname));
	?>
	<option value="<?=$id?>"><?=$sname?></option>
	<?php } ?>
</select>
<script>
	$(document).ready(function(){
		$('.select2').select2();
	})
</script>
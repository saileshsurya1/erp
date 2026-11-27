<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php

$vendnm = $_REQUEST['vendnm'];
$pjid = $_REQUEST['pjid'];
$invno = $_REQUEST['invno'];

if(isset($_REQUEST['org']))
{
	$org = $_REQUEST['org'];
	$orgs = "AND orgn='$org'";
}
else
{
	$orgs = "";
}

$m = mysqli_query($con,"SELECT * FROM `fin_voucher` WHERE invno='$invno' AND org='$org' AND  projnm='$pjid' AND  vendornm='$vendnm'");
while ($r = mysqli_fetch_object($m))
	   { 
       $joborder = $r->joborder;
	   }

//echo "SELECT * FROM `prj_joborder_req` WHERE vendor='$vendnm' AND  proj_id='$pjid' AND id='$joborder' $orgs";

$matt = mysqli_query($con,"SELECT * FROM `prj_joborder_req` WHERE vendor='$vendnm' AND  proj_id='$pjid' AND id='$joborder' AND app_status ='1' AND block_req_raise !='1' $orgs");
while ($rowms = mysqli_fetch_object($matt))
	   { 
       $joid = $rowms->id;
       $jon = $rowms->jon;
	   }
?>


<input type="text" name="jobordrs" id="jobordrs" style="font-weight:bold;" readonly class="form-control" value="<?php echo $jon; ?>">
<input type="hidden" name="jobordr" id="jobordr" style="font-weight:bold;" class="form-control" value="<?php echo $joid; ?>">



<script type="text/javascript">

getDetails();
</script>

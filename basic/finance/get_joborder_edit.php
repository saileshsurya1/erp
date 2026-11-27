<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php

$vendnm = $_REQUEST['vendnm'];
$cnttlvchr = $_REQUEST['cnttlvchr'];
$pjid = $_REQUEST['pjid'];

if(isset($_REQUEST['org']))
{
	$org = $_REQUEST['org'];
	$orgs = "AND orgn='$org'";
}
else
{
	$orgs = "";
}

?>

<select name="jobordr" id="jobordr" class="form-control jobordr" onchange="getSubProj(this.value,<?php echo $cnttlvchr; ?>)">
<option value="">Select Job-order</option>
<?php 
//echo "SELECT * FROM `prj_joborder_req` WHERE vendor='$vendnm' AND  proj_id='$pjid' $orgs AND jon!=''";
$matt = mysqli_query($con,"SELECT * FROM `prj_joborder_req` WHERE vendor='$vendnm' AND  proj_id='$pjid' $orgs AND jon!='' AND jo_status=0 AND app_status ='1' AND block_req_raise !='1' AND raise_reqs !='1' ");
while ($rowms = mysqli_fetch_object($matt))
	   { 
       $joid = $rowms->id;
       $jon = $rowms->jon;

?>
<option value="<?php echo $jon; ?>" ><?php echo $jon;?></option>
<?php 

} 

?>
</select>



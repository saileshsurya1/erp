<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		

<?php
require_once('function.php');
$sbpjvl = $_REQUEST['sbpjvl'];
$wrkstr = $_REQUEST['wrkstr'];

?>

<select name="bmv[]" id="bmv" class="form-control" required onchange="getbmwork(this.value,<?php echo $wrkstr; ?>)">
<option value="">Select B.M</option>
<?php

$matt = mysqli_query($con,"SELECT x.*,y.`sub_bms`,y.`id` as bmid FROM `prj_joborder_req_dtls` x,`prj_sub_bms` y WHERE x.`sub_proj_id` = '$sbpjvl' AND x.`bm` = y.`id` AND y.`id`!='' group by x.`bm`");

while ($rowms = mysqli_fetch_object($matt))
	   { 
       $bmid = $rowms->bmid;
       $bm = $rowms->bm;
	   $sub_bms = $rowms->sub_bms;

?>
<option value="<?php echo $bmid; ?>"><?php echo $sub_bms;?></option>
<?php 

} 

?>
</select>
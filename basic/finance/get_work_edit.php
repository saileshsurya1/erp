<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		
<?php
$bmvl = $_REQUEST['bmvl'];

$matt = mysqli_query($con,"SELECT * FROM `prj_joborder_req_dtls` WHERE bm='$bmvl' AND `status`= '1' GROUP BY bm");

$ccnt = mysqli_num_rows($matt);
if($ccnt > 0)
{
	while ($rowms = mysqli_fetch_object($matt))
	   { 
       $wrkid = $rowms->id;
       $work_descp = $rowms->work_descp;
	   
?>
<input type="text" readonly name="wnm[]" id="wnm" class="form-control" value="<?php echo $work_descp;?>">
<?php 
} 
}
else
{
	?>
<input type="text" readonly name="wnm[]" id="wnm" class="form-control" value="">
    <?php 	
}
?>
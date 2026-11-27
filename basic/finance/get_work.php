<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		
<?php
$bmvl = $_REQUEST['bmvl'];
$joborder_type = $_REQUEST['joborder_type'];

if($joborder_type==1){
	$matt = mysqli_query($con,"SELECT alias_name FROM `prj_sub_bms` WHERE id='$bmvl'");
}else{
	$matt = mysqli_query($con,"SELECT alias_name FROM `prj_sub_bms_rate` WHERE id='$bmvl'");
}
//$matt = mysqli_query($con,"SELECT * FROM `prj_joborder_req_dtls` WHERE bm='$bmvl' AND `status`= '1' GROUP BY bm");
$ccnt = mysqli_num_rows($matt);
if($ccnt > 0){
	while ($rowms = mysqli_fetch_object($matt)){ 
       	//$wrkid = $rowms->id;
       	$alias_name = $rowms->alias_name;	   
		?>
		<input type="text" readonly name="wnm[]" id="wnm" class="form-control" value="<?php echo $alias_name;?>">
	<?php } 
}else{ ?>
	<input type="text" readonly name="wnm[]" id="wnm" class="form-control" value="">
<?php } ?>
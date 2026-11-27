<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>		                         
<?php
$vendnm = $_REQUEST['vendnm'];
$pjid = $_REQUEST['pjid'];



$matt = "SELECT * FROM `prj_joborder_req` WHERE vendor='$vendnm' AND  proj_id='$pjid' AND `status`= '1'";
$ftchmatt = mysqli_query($con,$matt); 




?>
<select name="jobordr" id="jobordr" class="form-control" onchange="getSubProj(this.value,1)">
<option value="">Select Job-order</option>
<?php 
while ($rowms = mysqli_fetch_object($ftchmatt))
	{ 
       $joid = $rowms->id;
       $jon = $rowms->jon;

?>
<?php 
echo "<option value='" . $joid ."'>" . $jon."</option>";
} 

?>
</select>
<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>		                         
<?php
$pid = $_REQUEST['id'];



$matt = "SELECT * FROM `prj_vendor_assign` WHERE vendor_id='$pid' AND `status`= '1' group by project_id";
$ftchmatt = mysqli_query($con,$matt); 




?>
<select name="pr_id" id="pr_id" class="form-control" onchange="jobordLoad(this.value)">
<option value="">Select Project</option>
<?php 
while ($rowms = mysqli_fetch_object($ftchmatt))
	{ 
       $project_ids = $rowms->project_id;
	   
	   $pjid = "";
	   $pname = "";
	   
		$mat = "SELECT * FROM `prj_project` WHERE id='$project_ids' AND `status`= '1' ";
		$ftchmat = mysqli_query($con,$mat);    
		while ($rowm = mysqli_fetch_object($ftchmat))
			{ 
		      $pjid = $rowm->id;
		      $pname = $rowm->pname;
		    }

echo "<option value='" . $pjid ."'>" . $pname."</option>";

} 
?>
</select>
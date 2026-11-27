<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$pid = $_REQUEST['id'];


//echo "SELECT * FROM `prj_vendor_assign` WHERE vendor_id='$pid' AND `status`= '1' group by project_id";
$matt = "SELECT * FROM `prj_vendor_assign` WHERE vendor_id='$pid' AND `status`= '1' group by project_id";
$ftchmatt = mysqli_query($con,$matt); 




?>
		<script>
      /*$(document).ready(function () {
        $('#pr_id').selectize({
            sortField: 'text'
        });
      });*/
    </script>
<select name="pr_id" id="pr_id" class="form-control" onchange="jobordLoad(this.value)">
<option value="">Select Project</option>
<?php 
	   $pjid = "";
	   $pname = "";
while ($rowms = mysqli_fetch_object($ftchmatt))
	{ 
       $project_ids = $rowms->project_id;
	   

	   
	   //echo "SELECT * FROM `prj_project` WHERE id='$project_ids' AND `status`= '1' group by pname ";
		$mat = "SELECT * FROM `prj_project` WHERE id='$project_ids' AND `status`= '1' group by pname";
		$ftchmat = mysqli_query($con,$mat);    
		while ($rowm = mysqli_fetch_object($ftchmat))
			{ 
		      $pjid = $rowm->id;
		      $pname = $rowm->pname;
			  
			 ?>
			<option value="<?php echo $pjid; ?>"><?php echo $pname; ?></option>
			<?php  
			  
		    }
			

} 
?>
</select>
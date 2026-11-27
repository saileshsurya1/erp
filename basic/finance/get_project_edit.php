<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$vndid = $_REQUEST['id'];

?>

<select name="pr_id" id="pr_id" class="form-control" onchange="jobordLoad(this.value)">
<option value="">Select Project</option>
<?php 
	   $pjid = "";
	   $pname = "";
	   
   
	$sql_fetchs = mysqli_query($con, "SELECT x.*,y.pname,y.id as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`vendor`='$vndid' GROUP BY y.pname");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $pjid = $rowm->pid;
		      $pname = $rowm->pname;
			  
			 ?>
			<option value="<?php echo $pjid; ?>"><?php echo $pname; ?></option>
			<?php  
			  
		    }

?>
</select>
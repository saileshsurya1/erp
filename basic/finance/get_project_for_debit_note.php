<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$vndid = $_REQUEST['id'];
$org = $_REQUEST['org'];
	$sql_fetchs = mysqli_query($con, "SELECT x.*,y.pname,y.id as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`vendor`='$vndid' GROUP BY y.pname");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $pjid = $rowm->pid;
		      $pname = $rowm->pname;
			}
?>

<!--<select name="pr_id" id="pr_id" class="form-control" onchange="jobordLoad()"> Backup -->
<input type="text" name="pr_ids" id="pr_ids" class="form-control" readonly value="<?php echo $pname; ?>">
<input type="hidden" name="pr_id" id="pr_id" class="form-control" readonly value="<?php echo $pjid; ?>">


<script type="text/javascript">
jobordLoad();
</script>
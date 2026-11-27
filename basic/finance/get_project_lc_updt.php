<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$org = $_REQUEST['org'];

?>

<select name="pr_id" id="pr_id" class="form-control" style="pointer-events: none;" readonly>
<option value="">Select Project</option>
<?php 
	   $pjid = "";
	   $pname = "";

   
	$sql_fetchs = mysqli_query($con, "SELECT x.prj_id, y.pname, y.id as pid FROM `prj_po_order` x, `prj_project` y WHERE x.`prj_id`=y.`id` AND x.`org_id`='$org' GROUP BY y.pname");
	   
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
<script type="text/javascript">
$(function() {
//$("#pr_id").chosen();
});
</script>
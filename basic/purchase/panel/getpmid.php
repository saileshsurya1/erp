<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php                 
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT x.`project_manager`  FROM `prj_manpower_person_assign` x, `prj_order` b, `prj_project` y WHERE b.`project_name` = $id AND x.`project_id` = b.`id` AND b.`project_name` = y.`id` AND x.`status`='1' ");
	        while($fetchs = mysqli_fetch_object($sql_fetchs)){
	    ?>

	  	<div class="form-group">
			<input type="hidden" name="pmid[]" id="pmid" class="form-control" value="<?php echo $fetchs->project_manager; ?>">
		</div>

<?php } } ?>

<?php include("../../config.php"); ?>
<?php
	$id = $_POST['s_id'];
	$pid = $_POST['pid'];
		if(isset($_POST['s_id'])) { 
                 
	        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_ppr_subwork` WHERE `sub_work` = '$id' AND `project_id` = $pid AND status='1' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs);

	    ?>

		<input type="text" name="daystoadd" id="daystoadd" class="form-control" value="<?php echo $fetchs->days; ?>">

<?php } ?>

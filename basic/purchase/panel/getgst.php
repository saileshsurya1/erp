<?php include("../../config.php"); ?>
<?php
	$oid = $_POST['org_id'];
	$sid = $_POST['stid'];
	if(isset($_POST['org_id'])) {   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT `gst_no` FROM `prj_gst` WHERE `org_id` = $oid AND `state_id` = $sid AND `status`='1' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs);

	        if(isset($fetchs->gst_no)){
	        	$gs =  $fetchs->gst_no;
	        }else{$gs="";} ?>
		<input type="hidden" name="gst_no" id="gst_no" value="<?php echo $gs; ?>">

	 <?php  } ?>
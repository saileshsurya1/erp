<?php include("../../config.php"); ?>
<?php
	$oid = $_POST['org_id'];
	$sid = $_POST['stid'];
	if(isset($_POST['org_id'])) {   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT `gst_no` FROM `prj_gst` WHERE `org_id` = $oid AND `state_id` = $sid AND `status`='1' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs);

	        if(isset($fetchs->gst_no)){
	        	
	        } ?>
	    <label for="gst_no">GST No</label>
		<input type="text" name="gst_no" id="gst_no" value="<?php if(isset($fetchs->gst_no)){ echo $fetchs->gst_no;} ?>" class="form-control" readonly>

	 <?php  } ?>
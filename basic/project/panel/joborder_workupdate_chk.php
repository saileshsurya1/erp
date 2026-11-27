<?php include("../../config.php"); ?>

<?php
	if(isset($_POST['spjd'])) { 
		$pjd = $_POST['pjd'];
		$spjd = $_POST['spjd'];
		$did = $_POST['did'];
		$bid = $_POST['bid'];
		$gid = $_POST['gid'];
		$vid = $_POST['vid'];
		$habitat = $_POST['habitat'];
		$sub_work = $_POST['sub_work'];
		$vendor_name = $_POST['vendor_name'];
		$jo_no = $_POST['jo_no'];

$sqllb = mysqli_query($con,"SELECT x.* FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`did`='$did' AND x.`bid`='$bid' AND x.`gid`='$gid'AND x.`vid`='$vid'AND x.`habitat`='$habitat'AND x.`sub_work`='$sub_work'AND x.`vendor_name`='$vendor_name' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND y.`approve` = '0'");

$num=mysqli_num_rows($sqllb);
if($num>0)
{
$fetc_wp = mysqli_fetch_object($sqllb);
 ?>
<div class="col-lg-12">
		<div class="notes">
			<h5>Already Daily work update exist in this job order.Before work update ensure that prevoius work update is Approved or not!</h5>
		</div>
		
</div>

 <?php } else{ } } ?>
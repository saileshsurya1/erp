<?php include("../../config.php"); ?>
<?php
$id = $_POST['p_id'];
$subid = $_POST['sid'];
if(isset($_POST['p_id'])) { ?>
	
	<?php
		$test = "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' AND y.`project_name`='$id' AND z.`sp_name`='$subid'   ORDER BY y.`id` DESC";
        $result = mysqli_query($con,$test); // Modified later
        $cnt = mysqli_num_rows($result);
        $fetchp=mysqli_fetch_object($result);
    
	?>
	

	
	<div class="col-lg-12">
		<div class="col-lg-3"><br>
			<a href="assigntovendor.php?id=<?php echo $fetchp->id;?>" class="btn btn-primary">Vendor Assign</a>
		</div>
		
	</div>
<?php 
 } 
?>


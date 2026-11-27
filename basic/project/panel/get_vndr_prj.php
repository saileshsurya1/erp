
<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['vndr_id'])) {
		$vndr_id = $_POST['vndr_id'];
	  	$sql = "SELECT z.* FROM `prj_vendor_assign` x, `prj_order` y, `prj_project` z WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = y.`id` AND y.`project_name` = z.`id` AND z.`status`='1'";
	  	$res = mysqli_query($con, $sql);
	  	if(mysqli_num_rows($res) > 0) {
	    	echo "<option value=''>Select Project</option>";
	    	while($row = mysqli_fetch_object($res)) {
	      		echo "<option value='".$row->id."'>".$row->pname."</option>";
	    	}
	  	}
	} 
?>

<script>
    $(document).ready(function () {
        $('#prjct').selectize({
          sortField: 'text'
        });
    });
</script>
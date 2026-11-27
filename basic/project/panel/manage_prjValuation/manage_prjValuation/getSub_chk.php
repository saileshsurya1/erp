<?php 
    include("../../../config.php"); 


	if(isset($_REQUEST['prid']) && !empty($_REQUEST['prid'])) {
		$prj = $_REQUEST['prid'];

		$get_data =  mysqli_query($con,"SELECT unique_id  FROM `prj_order` WHERE `project_name` = '$prj' AND `approve_status`='1' ");

		echo "<option value=''>Select Sub-Project</option>";
		while($row = mysqli_fetch_object($get_data)) {
			$sql = "SELECT x.id,x.spname,y.sp_name FROM `prj_subproject` x,prj_order_details y WHERE y.unique_id = $row->unique_id  and x.id = y.sp_name";
			$res = mysqli_query($con, $sql);
			while($row_data = mysqli_fetch_object($res)){
	      		echo "<option value='".$row_data->id."'>".$row_data->spname."</option>";
	      	}
	    }
	} 
?>
<?php 
    require_once('../../../../config.php');
?>
<?php
//print_r($_POST['prj_id']); exit();
if(isset($_POST['prj_id']))
{
    $prj_id = $_POST['prj_id'];

	$sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$prj_id' AND `status`='1' ORDER BY spname ASC");
	if ($sub_project->num_rows>0) 
	{
	    echo "<option value=''>--Select-Sub-Project--</option>";
		while ( $fetch_subproj = mysqli_fetch_object($sub_project) ) 
		{
			$subprj_id = $fetch_subproj->id;

			$check_rac = mysqli_query($con,"SELECT `subprj_id` FROM `resco_add_client` WHERE `apval_status` !='6' AND subprj_id='$subprj_id' AND prj_id='$prj_id'");

			$chk_proj_ord = mysqli_query($con,"SELECT pr_ord.project_name, pr_ord.unique_id, pr_ord_det.sp_name
				FROM `prj_order` AS pr_ord
				LEFT JOIN `prj_order_details` AS pr_ord_det ON pr_ord.unique_id=pr_ord_det.unique_id
				WHERE  pr_ord_det.sp_name='$subprj_id' AND pr_ord.project_name='$prj_id' ");

			if ( $check_rac->num_rows>0 ||  $chk_proj_ord->num_rows>0 ) 
			{
				continue;
			}
			else
			{
				echo "<option value='".$fetch_subproj->id."'>".$fetch_subproj->spname."</option>";
			}

		}
	}
	else
	{
		echo "<option value=''>No Records Found</option>";
	}
}

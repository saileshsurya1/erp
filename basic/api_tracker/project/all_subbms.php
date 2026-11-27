<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php 

if(isset($_POST['project_id']) && isset($_POST['subproject_id'])){

	 $project_id = $_POST['project_id'];
     $subproject_id = $_POST['subproject_id'];
     

    $result = mysqli_query($con,"SELECT DISTINCT b.`alias_name`, b.`sub_bms`, b.`id` as tid FROM `prj_order` x, `prj_manpower` y, `prj_supervisor_assign` z, `prj_sub_bms` b WHERE x.`project_name` =$project_id  AND y.`prj_id` = x.`id` AND y.`unique_id` = z.`unique_id` AND x.`project_name` = b.`project_id` AND b.`bms_type` = 'Work' AND FIND_IN_SET($subproject_id,b.`sproject_id`)");

		
				
					
	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }


		    $response1['status']='success';

		    $response1['subms_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'Subbms list  not found';
	}

}else{


             $response1['status'] = 'failed';

		$response1['message'] = 'Subbms list  not found';


	}
					

 echo json_encode($response1);

?>
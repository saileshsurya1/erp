<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php 

if(isset($_POST['project_id']) && isset($_POST['subproject_id']) && isset($_POST['district_id']) && isset($_POST['block_id']) && isset($_POST['gp_id']) && isset($_POST['village_id'])){

	 $project_id = $_POST['project_id'];
     $subproject_id = $_POST['subproject_id'];
     $district_id = $_POST['district_id'];
     $block = $_POST['block_id'];
     $gp_id = $_POST['gp_id'];
     $vid = $_POST['village_id'];


  		$result = mysqli_query($con, "SELECT DISTINCT y.id,y.habitatname FROM `prj_order` x, `prj_order_add` y, `prj_order_details` a WHERE x.`project_name` = '$project_id' AND x.`unique_id` = a.`unique_id` AND a.`sp_name` = '$subproject_id' AND a.`unique_id` = y.`unique_id` AND y.`did`='$district_id'  AND y.`bid` = '$block'  AND y.`gid` = '$gp_id' AND y.`vid` = '$vid' ");

	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }


		    $response1['status']='success';

		    $response1['Habitat_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'Habitate  not found';
	}

}else{


$sql_res = mysqli_query($con,"SELECT id,habitatname FROM `prj_habitat` where status='1' ");
			

                           while ($block = mysqli_fetch_object($sql_res)) {

								array_push($response,$block);

                               }

                              $response1['status']='success';

							 $response1['Habitat_list']=$response;


	}
					

 echo json_encode($response1);

?>
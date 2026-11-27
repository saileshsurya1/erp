<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php 

if(isset($_POST['project_id']) && isset($_POST['subproject_id'])){

	 $project_id = $_POST['project_id'];

	 $subproject_id = $_POST['subproject_id'];


$qry = mysqli_query($con,"SELECT DISTINCT x.unique_id FROM `prj_order` x, `prj_order_details` y, `prj_order_add` z, `prj_village` a  WHERE x.`project_name` = $project_id AND x.unique_id = y.unique_id AND y.sp_name = $subproject_id");
	$ftc_unq = mysqli_fetch_object($qry); 
$seld = "SELECT DISTINCT  a.`id` as id,a.`distname` FROM `prj_order_add` x, `prj_district` a WHERE x.`unique_id` = $ftc_unq->unique_id AND x.`did` = a.`id`";
	$result = mysqli_query($con,$seld);

	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }

		    $response1['status']='success';

		    $response1['district_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'District name  not found';
	}

}else{


$sql_res = mysqli_query($con,"SELECT id,distname FROM `prj_district` where status='1' ");
			

                           while ($dist = mysqli_fetch_object($sql_res)) {

								array_push($response,$dist);

                               }



                              $response1['status']='success';

							 $response1['district_list']=$response;

	}
					

 echo json_encode($response1);

?>
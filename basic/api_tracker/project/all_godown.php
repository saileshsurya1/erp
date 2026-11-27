<?php 
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php 

if(isset($_POST['godown_search_name'])){

	 $godown_search_name = $_POST['godown_search_name'];

	 $result=mysqli_query($con,"SELECT id,inventory_name FROM `prj_inventory` where status='1' and `inventory_name` like '$godown_search_name%' ");

	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }

		    $response1['status']='success';

		    $response1['godown_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'Godown name  not found';
	}

}else{

$sql_res = mysqli_query($con,"SELECT id,inventory_name FROM `prj_inventory` where status='1'");
			

                           while ($vend = mysqli_fetch_assoc($sql_res)) {

								array_push($response,$vend);

                               }

                              $response1['status']='success';

							 $response1['godown_list']=$response;

	}
					

 echo json_encode($response1);

?>
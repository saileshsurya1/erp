<?php 
require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php 

if(isset($_POST['state_search_name'])){

	 $state_search_name = $_POST['state_search_name'];

	 $result=mysqli_query($con,"SELECT id,sname FROM `prj_state` where status='1' and `sname` like '$state_search_name%' ");

	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }

		    $response1['status']='success';

		    $response1['state_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'State name  not found';
	}

}else{

$sql_res = mysqli_query($con,"SELECT id,sname FROM `prj_state` where status='1'");
			

                           while ($state = mysqli_fetch_assoc($sql_res)) {

								array_push($response,$state);

                               }

                              $response1['status']='success';

							 $response1['state_list']=$response;

	}
					

 echo json_encode($response1);

?>
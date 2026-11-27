<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php if(isset($_POST['transporter_search_name'])){

	 $trans_name = $_POST['transporter_search_name'];

	//Authntetic user or not

	$query="SELECT id,transport_name FROM `prj_transport` where status='1' and `transport_name` like '$trans_name%' ";

	$result=mysqli_query($con , $query);

	

	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }


		    $response1['status']='success';

		    $response1['Transport_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'Transport  not found';
	}

}else{


$sql_res = mysqli_query($con,"SELECT id,transport_name from prj_transport WHERE status = '1'");


                           while ($transpt = mysqli_fetch_object($sql_res)) {

								array_push($response,$transpt);

                               }

                              $response1['status']='success';

							 $response1['transport_name_list']=$response;


	}
					
 echo json_encode($response1);

?>
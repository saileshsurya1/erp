<?php 
require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php 

if(isset($_POST['supplier_search_name'])){

	 $supplier_search_name = $_POST['supplier_search_name'];

	 $result=mysqli_query($con,"SELECT id,supplier_name FROM `prj_supplier` where status='1' and `supplier_name` like '$supplier_search_name%' ");

	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }

		    $response1['status']='success';

		    $response1['supplier_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'supplier name  not found';
	}

}else{

$sql_res = mysqli_query($con,"SELECT id,supplier_name FROM `prj_supplier` where status='1'");
			

                           while ($vend = mysqli_fetch_assoc($sql_res)) {

								array_push($response,$vend);

                               }

                              $response1['status']='success';

							 $response1['supplier_list']=$response;

	}
					

 echo json_encode($response1);

?>
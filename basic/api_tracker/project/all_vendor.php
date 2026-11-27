<?php 
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php 

if(isset($_POST['project_id']) && isset($_POST['subproject_id']) && isset($_POST['habitat-id']) && isset($_POST['sub_work'])){


    $id = $_POST['project_id'];

	$s_id = $_POST['subproject_id'];

	$hab_nm = $_POST['habitat-id'];

	$sub_work = $_POST['sub_work'];

	 $result=mysqli_query($con,"SELECT c.id,c.vendor_name FROM `prj_order` x, `prj_vendor_assign` a, `prj_vndr_all_assign` b, `prj_vendor` c,prj_vndr_bms_assign v WHERE a.`project_id` = x.`id` AND x.`project_name` = $id AND a.`unique_id` = b.`unique_id` AND b.`habitat` = '$hab_nm' AND a.`vendor_id` = c.`id` and v.`unique_id`= a.`unique_id` and v.`bms`='$sub_work' and b.`habitat`=v.`habitat` group by vendor_id");

	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }

		    $response1['status']='success';

		    $response1['ven_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'Vendor not found';
	}

}else{

$sql_res = mysqli_query($con,"SELECT id,vendor_name FROM `prj_vendor` where status='1'");
			

                           while ($vend = mysqli_fetch_assoc($sql_res)) {

								array_push($response,$vend);

                             }

                              $response1['status']='success';

							 $response1['ven_list']=$response;

	}
					

 echo json_encode($response1);

?>
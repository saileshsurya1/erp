<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();

 ?>

<?php 

if(isset($_POST['project_id']) && isset($_POST['subproject_id']) && isset($_POST['habitat-id']) && isset($_POST['subbms'])&& isset($_POST['vendor_name'])){

	 $project_id    = $_POST['project_id'];
     $subproject_id = $_POST['subproject_id'];
     $hab_nm        = $_POST['habitat-id'];
     $sub_work      = $_POST['subbms'];
     $vendor_id      = $_POST['vendor_name'];
     

    $result = mysqli_query($con,"SELECT a.id,a.vendor_jo FROM `prj_order` x, `prj_vendor_assign` a, `prj_vndr_all_assign` b, `prj_vendor` c,prj_vndr_bms_assign v WHERE a.`project_id` = x.`id` AND  a.`status` = '1' AND x.`project_name` ='$project_id' AND a.`unique_id` = b.`unique_id` AND b.`habitat` = '$hab_nm' AND a.`vendor_id` = c.`id` and a.`vendor_id`='$vendor_id'  and v.`bms`='$sub_work' and b.`habitat`=v.`habitat` group by vendor_jo ");
	
					
	if(mysqli_num_rows($result) > 0) 

	{

		 while($data = mysqli_fetch_assoc($result))

			{

			array_push($response,$data);

		    }


		    $response1['status']='success';

		    $response1['vendor_wisejo_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'joborder number  not found';
	}

}else{


       $response1['status'] = 'failed';

		$response1['message'] = 'joborder number  not found';


	}
					

 echo json_encode($response1);

?>
<?php require_once('../config.php');
require_once('checkauth.php');   //Auth key check exist or not
$response=array();
$response1=array();

 ?>
 <?php if(isset($_POST['project_name'])){
	 $prj_expence_name = $_POST['project_name'];

	//Authntetic user or not
	$sql = "SELECT sub_bms,id from prj_sub_bms where `project_id`=$prj_expence_name";
    $res = mysqli_query($con, $sql);
	
	
	if(mysqli_num_rows($res) > 0) 
	{	
			
			while($row = mysqli_fetch_array($res))
			{

			$bms_list = array("ID" => $row['id'], "BMS" =>$row['sub_bms']);
			
			
			array_push($response,$bms_list);
		    }
		    $response1['status']='success';
		    $response1['bms_list']=$response;
				
	}
	else{
		$bms_list = array("ID" => 0, "BMS" =>'NA');			
		array_push($response,$bms_list);
		$response1['status'] = 'success';
		$response1['bms_list']=$response;
		//$response1['message'] = 'BMS Data not found';
 }
	
	

  echo json_encode($response1);
   
}									

?>
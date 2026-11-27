<?php 
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
require_once('../config.php');
require_once('checkauth.php');   //Auth key check exist or not
$response=array();
$response1=array();
 ?>
 <?php if(isset($_POST['project_name'])){
	 $prj_expence_name = $_POST['project_name'];
	
	
	$sql = "SELECT * from prj_subproject where `pid`=".$prj_expence_name;
	$res = mysqli_query($con, $sql);
	
	if(mysqli_num_rows($res) > 0) {
		while($row = mysqli_fetch_array($res)) {
			
		$subproject_list = array("ID" => $row['id'], "SubProject" =>$row['spname']);
			
			
			array_push($response,$subproject_list);
		$response1['status'] = 'success';
		$response1['subproject_list'] = $response;
    }
  }
	else{
		$subproject_list = array("ID" => 0, "SubProject" =>'NA');
		array_push($response,$subproject_list);
		$response1['status'] = 'success';
		$response1['subproject_list'] = $response;
		//$response1['message'] = 'Sub Project Data not found';
 }

  echo json_encode($response1);  
}									

?>
<?php 
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");

require_once('../config.php');
require_once('checkauth.php');   //Auth key check exist or not
$response=array();
	$response1=array();
 ?>
 <?php if(isset($_POST['project_search_name'])){
	 $prj_expence_name = $_POST['project_search_name'];

	//Authntetic user or not
	$query="SELECT * FROM `prj_project` where status='1' and `pname` like '$prj_expence_name%' ";
	$result=mysqli_query($con , $query);
	
	if(mysqli_num_rows($result) > 0) 
	{	
			
			while($data = mysqli_fetch_array($result))
			{

			$prj_list = array("ID" => $data['id'], "ProjectName" =>$data['pname']);
			
			
			array_push($response,$prj_list);
		    }
		    $response1['status']='success';
		    $response1['prj_list']=$response;
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'Project Data not found';
 }
}else{
?>
<?php $pq = "SELECT * FROM `prj_project` where status='1'";
                           $pfq=mysqli_query($con,$pq);
						   $result = array();
                           while ($pgq = mysqli_fetch_object($pfq)) {
                           $prj_list = array("ID" => $pgq->id, "ProjectName" =>$pgq->pname);
							array_push($result, $prj_list);
                             }
							 $response1['status']='success';
							 $response1['prj_list']=$result;
}									
 echo json_encode($response1);
?>
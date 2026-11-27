<?php require_once('../config.php');
require_once('checkauth.php');   //Auth key check exist or not
$response=array();
$response1=array();
 ?>

 
 <?php if(isset($_POST['exp_reason'])){
	 $exp_reason = $_POST['exp_reason'];

	//Authntetic user or not
	$query="Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and `subtypenm` like '$exp_reason%' ";
	$result=mysqli_query($con , $query);
	
	if(mysqli_num_rows($result) > 0) 
	{	
			
			while($data = mysqli_fetch_array($result))
			{

			$resexp = array("ID" => $data['id'], "ExpenceReason" =>$data['subtypenm']);
			
			
			array_push($response,$resexp);
		    }
		    $response1['status']='success';
		    $response1['resexp_list']=$response;
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'Expense Reason Data not found';
 }									
 echo json_encode($response1);
 }
?>
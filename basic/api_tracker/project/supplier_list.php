<?php require_once('../../config.php');

$response=array();

$response1=array();
 
$data = json_decode(file_get_contents("php://input"));



   $sql = "SELECT * from prj_supplier WHERE status = '1' ";

  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    while($row = mysqli_fetch_object($res)) {
    	array_push($response,$row);
    }
    $response1['status']='success';

	$response1['invoice_list']=$response;
  }
  else{

		$response1['status'] = 'failed';

		$response1['invoice_list'] = [];
	}
			

 echo json_encode($response1);

?>
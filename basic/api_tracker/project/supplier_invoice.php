<?php require_once('../../config.php');

$response=array();

$response1=array();
 
$data = json_decode(file_get_contents("php://input"));

  $spl =  $data->spl_id;
  $orgn_id = $data->orgn_id;
  $gdwn_id = $data->gdwn_id;
	

   $sql = "SELECT x.`inv_no` FROM `prj_mrn` x,`prj_dispatch`y WHERE x.`suplr_name_id` = '$spl' AND x.`status` = '1' AND y.`org_name_id`='$orgn_id' and y.`suplr_name_id` = '$spl' and y.`inv_no`=x.`inv_no` and x.`godwn_id`='$gdwn_id'   ";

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
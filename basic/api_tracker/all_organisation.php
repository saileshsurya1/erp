<?php 
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
require_once('../config.php');
require_once('checkauth.php');   //Auth key check exist or not
$response=array();
$response1=array();
 ?>
<?php $pq = "select * from prj_organisation where status='1'";
                           $pfq=mysqli_query($con,$pq);
						   $result = array();
                           while ($pgq = mysqli_fetch_object($pfq)) {
                           $org_list = array("ID" => $pgq->id, "Organisation" =>$pgq->organisation);
							array_push($result, $org_list);
                             }
							 $response1['status']='success';
							 $response1['org_list']=$result;
									
 echo json_encode($response1);
?>
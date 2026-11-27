<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
//include_once '../config.php';
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

   

    
    //$prj_id = $data->prj_id; 

    // $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    // $result1 = mysqli_query($con,$sql1); 
    // $count1= mysqli_num_rows($result1);
    // if($count1 > 0){ 

        $sql = "SELECT * from prj_organisation WHERE status = '1' ";
        $res = $con -> query($sql);

        // Fetch all
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultset;
        //$result['query'] = $sql;

    // }else{
    //     http_response_code(401);
    //     $result['status'] = "401";
    //     $result['message'] = "Credential mis Matched.";    
    // }


echo json_encode($result);

?>
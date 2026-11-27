<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) ){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        $sql="SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.cleaning_person_assigned = '$user_id' AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY z.id ASC";

        $res = $con -> query($sql);

        // Fetch all
        $Dtls = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['dprDtls'] = $Dtls;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>
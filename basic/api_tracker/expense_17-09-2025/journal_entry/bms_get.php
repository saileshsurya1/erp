<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// DB connection
include_once '../../../config.php';
$data = json_decode(file_get_contents("php://input"));
// Preload all employee names
if(isset($data->project_id)){
    $query = "SELECT sub_bms,id from prj_sub_bms where `project_id`=$data->project_id";
    $result = mysqli_query($con, $query);
    $response = [];
    $response1 = [];
    
    if (mysqli_num_rows($result) > 0) {
        while ($data = mysqli_fetch_array($result)) {
            $list = array("id" => $data['id'],"sub_bms" => $data['sub_bms']);
            array_push($response, $list);
        }
        $response1['status']='success';
        $response1['bms_list']=$response;
        $response1['message'] = 'Billing milestone Data successfully get';
    }else {
        $response1['status'] = 'failed';
        $response1['bms_list'] = [];
        $response1['message'] = 'Billing milestone Data not found';
    }
}else{
    $response1['status'] = 'failed';
    $response1['bms_list'] = [];
    $response1['message'] = 'Project id is required';
}
 

// Output JSON
echo json_encode($response1);
?>

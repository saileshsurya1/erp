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
$response = [];
$response1 = [];
if(isset($data->id)){
    $id = $data->id;
    $sql = mysqli_query($con,"DELETE FROM exp_journal_attachment WHERE id ='$id'");
    
    if($sql){
        $response1['status'] = 'success';
        $response1['message'] = 'Successfully Removed';
    }else{
        $response1['status'] = 'failed';
        $response1['message'] = 'Something went wrong';
    }

}else{
    $response1['status'] = 'failed';
    $response1['message'] = 'Id is required';
}
 

// Output JSON
echo json_encode($response1);
?>


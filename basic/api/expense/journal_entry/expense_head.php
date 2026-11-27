<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// DB connection
include_once '../../../config.php';
    $query = "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'";
    $result = mysqli_query($con, $query);
    $response = [];
    $response1 = [];
    
    if (mysqli_num_rows($result) > 0) {
        while ($data = mysqli_fetch_array($result)) {
            $list = array("id" => $data['id'],"expense_head" => $data['subtypenm']);
            array_push($response, $list);
        }
        $response1['status']='success';
        $response1['expense_head']=$response;
        $response1['message'] = 'Expense Head Data successfully get';
    }else {
        $response1['status'] = 'failed';
        $response1['expense_head'] = [];
        $response1['message'] = 'Expense Head Data not found';
    }


// Output JSON
echo json_encode($response1);
?>


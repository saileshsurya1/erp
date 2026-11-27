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
if(isset($data->head_id)){
    $head_id = $data->head_id;
    $query = "SELECT lnkwith,col_nm from fin_grouping_subtype where `id`='$head_id'";
    $result = mysqli_query($con, $query);
    $response = [];
    $response1 = [];
    
    if (mysqli_num_rows($result) > 0) {
        while ($data = mysqli_fetch_object($result)) {
            $lnkwith=$data->lnkwith;
            $col_nm=$data->col_nm;
            if($col_nm!='')
            { 
              if($head_id==1 || $head_id==2 || $head_id==3 || $head_id==10 || $head_id==38 || $head_id==65 || $head_id==66 || $head_id==67 || $head_id==78)$where="";
              else $where=" WHERE group_subtype=$head_id";
             $qury=mysqli_query($con,"select id,$col_nm from $lnkwith".$where);
             while($row = mysqli_fetch_object($qury)){
                $list = array("id" => $row->id,"sub_category" => $row->$col_nm);
                array_push($response, $list);
             }
            }else{
                $response1['status'] = 'failed';
                $response1['sub_cat_list'] = [];
                $response1['message'] = 'Sub category Data not found';
            }
            
        }
        $response1['status']='success';
        $response1['sub_cat_list'] = $response;
        $response1['message'] = 'Sub category Data successfully retrieved';
    
}else {
        $response1['status'] = 'failed';
        $response1['sub_cat_list'] = [];
        $response1['message'] = 'Sub category Data not found';
    }
}else{
    $response1['status'] = 'failed';
    $response1['sub_cat_list'] = [];
    $response1['message'] = 'Head id is required';
}
 

// Output JSON
echo json_encode($response1);
?>


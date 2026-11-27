<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->auto_serial; 
    
    $response7=array();
   

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
                    // $msdt = '2023-10-01';
                    // $mldt = '2023-10-10';
                    // $startDate = strtotime($msdt);
                    // $endDate = strtotime($mldt);
                    // $sundaysc = array();
                    // while ($startDate <= $endDate) {
                    //     if (date('w', $startDate) == 0) {
                    //         $sundaysc[] = date('Y-m-d', $startDate);
                    //     }
                    //     $startDate = strtotime('+1 day', $startDate);
                    // }
                    
                    //print_r($sundaysc);
                    
                $qryvchl="SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE y.auto_serial =  '$id' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id DESC LIMIT 1";
                $resulths = mysqli_query($con,$qryvchl);
                $fetch = mysqli_fetch_object($resulths);

                $result7['asset_id']=$fetch->xid;
                $result7['asset_no']=$fetch->auto_serial;
                $result7['vechilename']=$fetch->ydesc;
                $result7['projectst']=$fetch->project_site;
                $result7['vechileno']=$fetch->serial_no;
                $result7['date']=date('Y-m-d');
                $result7['pr_reading']=$fetch->serial_no;
                  $asset_no = $fetch->auto_serial;
                  $asset_id = $fetch->xid;
                  $query1 = mysqli_query($con,"SELECT * FROM `aset_vehicle_report` WHERE `aset_no` = '$asset_no' AND `updated_by` = '$user_id' AND `asset_id` = '$asset_id' ORDER BY id DESC LIMIT 1");
                if(mysqli_num_rows($query1) > 0)
                {
                  $fetch_reading = mysqli_fetch_object($query1);
                  $result7['prvs_reading']=$fetch_reading->pr_reading;
                }else{
                  $result7['prvs_reading']=$fetch->km_reading;
                }
                $result7['reading']="";

                array_push($response7,$result7);
  



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response7;
        //$result['data'] = $sundaysc;

        //$result['query']=$resultpqry;
       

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
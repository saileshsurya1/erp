<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $gid = $data->id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


            $sqlgdn="SELECT pmr_no FROM prj_mtrl_rtrn_gdwn WHERE id = $gid";
            $qry1 = mysqli_query($con,$sqlgdn);
            $ftc1 = mysqli_fetch_object($qry1);


            $sqlwrkval="SELECT x.*, y.*, z.`material_name` FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y, `prj_material` z WHERE x.`pmr_no` = $ftc1->pmr_no AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ";
            $sql_fetch = mysqli_query($con,$sqlwrkval);

           while($row = mysqli_fetch_assoc($sql_fetch)){

               $detailsList = array_merge($detailsList,$row);
               
               $result2['material_name']= $row['material_name'];
               $result2['returned_qty']= $row['returned_qty'];
               $result2['received_qty']= $row['received_qty'];
               $result2['short_qty']= $row['short_qty'];
              
               array_push($response,$result2);
           
         }



         $qry2 = mysqli_query($con,"SELECT * FROM prj_mtrl_mrn WHERE pmr_no = '$ftc1->pmr_no' ");

         $ftc2 = mysqli_fetch_object($qry2);
         $result3['drvr_nm']= $ftc2->drvr_nm;
         $result3['drvr_no']= $ftc2->drvr_no;
         $result3['vhcl_no']= $ftc2->vhcl_no;



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['qry'] = $sqlwrkval;
        $result['materialdetails'] = $response;
        
        $result['drvr_nm'] = $ftc2->drvr_nm;
        $result['drvr_no'] = $ftc2->drvr_no;
        $result['vhcl_no'] =$ftc2->vhcl_no;
        
       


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
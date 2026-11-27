<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->godown)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $godown_id = $data->godown;

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $matDtls = [];
    if($count1 > 0){ 


         $sql = "SELECT x.*,y.*,x.id as matId FROM prj_material x,prj_godown_stock y WHERE y.godown_id=$godown_id AND y.material_id=x.id";
        

        $res = $con -> query($sql);

        // Fetch all
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);
        $i = 0 ;
        foreach($resultset as $dataList):
        $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='".$dataList['matId']."' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$materials' ) as L  ORDER BY L.created_on DESC ");  
                        if($rw = mysqli_num_rows($mtrl_fetch) > 0){
                           $fetchp2=mysqli_fetch_object($mtrl_fetch);
                           $rate_ft = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='".$dataList['matId']."' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$materials'");
                        if($rww = mysqli_num_rows($rate_ft) > 0){
                           $rt=mysqli_fetch_object($rate_ft);
                            $rat=$rt->rate; 
                          // echo " " .number_format($rat,2);

                          //   $sum=$sum+$rt->rate;

                        }else{
                           $rat=0;
                        
                        }
                        }
                        
        $matDtls[$i]['matId'] = $dataList['matId'];                
        $matDtls[$i]['matname'] = $dataList['material_name'];                
        $matDtls[$i]['lpp'] = $rat;
        $i++;
        endforeach;
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $matDtls;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched."; 
        $result['resultset'] = array();
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
    $result['resultset'] = array();
}

echo json_encode($result);

?>
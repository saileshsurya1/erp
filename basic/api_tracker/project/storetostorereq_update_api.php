<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../functions.php');
date_default_timezone_set("Asia/Calcutta");
 
$ip_address = $_SERVER["REMOTE_ADDR"];
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $req_no             = $data->dispatchReq_id;
    $req_dt             = $data->req_dt; 
    $req_by_id          = $data->user_id; 
    $frm_prj_id            = $data->frm_prj; 
    $frm_subprj_id            = $data->frm_subPrj; 
    $frm_orgn_id            = $data->frm_org; 
    $frm_str            = $data->frm_str; 
    $to_str             = $data->to_str; 
    $remark             = $data->remark; 
    //$prsnid             = $data->user_id; 
    //$orgn_id             = $data->orgn_id; 
    $created_on         = date('Y-m-d H:i:s');
    $random             = date("Ymdhis");
    $matdetails_list    = $data->matdetails_list;
    $req_no_hist        = time();



    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        
        
         $sql = "UPDATE `prj_str_dispatch_req_svp` SET `dispatchReq_date` = '$req_dt', `dispatchReq_by` = '$req_by_id', `dispatchReq_fromPrj` = '$frm_prj_id', `dispatchReq_fromSubPrj` = '$frm_subprj_id', `dispatchReq_fromOrg` = '$frm_orgn_id', `dispatchReq_fromStr` = '$frm_str', `dispatchReq_toStr` = '$to_str', `dispatchReq_remark` = '$remark', `stage` = '0',`approve_by` = '0' WHERE `dispatchReq_id` = '$req_no'";
         
        	$query = mysqli_query($con , $sql);

          $remark_stat = "Updated";
          $status = 0;
          $stage_no = 0;
          $hold_days = 0;
          $hold_end_date = "0000-00-00";

          
        
          if($query){
            $sqlll = "INSERT INTO `prj_str_dispatch_req_stat_svp`
                (`dispReqStat_id`, `dispReqStat_reqNo`, `dispReqStat_stat`, `dispReqStat_by`, 
                `created_at`, `dispReqStat_msg`, `status`, `stage`, `hold_days`, `hold_end_dt`, 
                `ip_address`, `group_id`) 
                VALUES ('$req_no_hist', '$req_no', '$remark_stat', '$req_by_id', '$created_on', '$remark', 
                '$status', '$stage_no', '$hold_days', '$hold_end_date', '$ip_address', 1)";
            mysqli_query($con, $sqlll);
            
            $mtrl_del_qry = "DELETE FROM `prj_str_dispatch_req_mtrl_svp` WHERE `dispatchReqMtrl_reqNo` = '$req_no'";
            mysqli_query($con, $mtrl_del_qry);
            $count = count($matdetails_list);
            for($i = 0;$i<$count;$i++){
                
                $mat_id = $matdetails_list[$i]->mtrl_name;
                $reqd_qty = $matdetails_list[$i]->reqd_qty;
                
              $sql1 = "INSERT INTO `prj_str_dispatch_req_mtrl_svp`(`dispatchReqMtrl_reqNo`, `dispatchReqMtrl_mtrl`, `dispatchReqMtrl_qty`, `created_at`) 
              VALUES ('$req_no','".$mat_id."','".$reqd_qty."','".$created_on."')";
              $query1 = mysqli_query($con , $sql1);
            }
          }

       
	
        $result['status'] = "200";
        $result['message'] = "Successfully Submited";
        //$result['query'] = $query;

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
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
//require_once('function.php');
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->req_no)){    


    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $id                 = $data->id;

    $date_req           = date('Y-m-d h:i:s');
    $req_no             = $data->req_no;

    $paid_leave = 0;
    $unpaid_leave = 0;

    $created_on         = date('Y-m-d h:i:s');
    $current_date         = date('Y-m-d h:i:s');
    
    $unique             = date("Ymdhis");
    $createdby          = $data->user_id;
    $leave_list    = $data->leave_list;

    





    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        $sql_insert = mysqli_query($con,"INSERT INTO hr_leave_cancel(lv_app_req,unique_id,created_by,created_on,first_approve_status,stage)VALUES('$req_no','$unique','$createdby','$current_date','0','0')");
        $last_id = mysqli_insert_id($con);
        
        if ($sql_insert) {
          $sub = count($leave_list);
          for($j=0;$j<$sub;$j++){
                  //$chk1 = $leave_list[$j];
                  $chk1 = $leave_list[$j]->date;
                  //$date = $leave_list[$j]->check_full;
                  $check_full = $leave_list[$j]->check_full;
                  $check_1st = $leave_list[$j]->check_1st;
                  $check_2nd = $leave_list[$j]->check_2nd;
                  
                  mysqli_query($con,"INSERT INTO hr_chk_lv_cancel(dated,fullday,first_half,second_half,unique_id)VALUES('$chk1','$check_full','$check_1st','$check_2nd','$unique')");
  
              }
              
               $sql2 = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$last_id', '$createdby', '1', '0', '$current_date','Applied From Mobile Application')");


        $sql_cnl = mysqli_query($con,"SELECT x.lv_app_req,x.id AS cid,y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id = y.unique_id AND x.created_by='$createdby' ORDER BY x.id DESC LIMIT 1");

        $fetch_cnl = mysqli_fetch_object($sql_cnl);
        
        
        $sql_mtch_lv = mysqli_query($con,"SELECT x.*,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id = y.unique_id AND x.created_by='$createdby' AND x.req_no='$fetch_cnl->lv_app_req' AND y.dated='$fetch_cnl->dated'");
        $fetch_mtch_lv = mysqli_fetch_object($sql_mtch_lv);
        
            if($fetch_mtch_lv->first_approve_status !='1'){
                $sq_upt_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE  unique_id='$fetch_mtch_lv->unique_id'");
                $sq_upt_status = mysqli_query($con,"UPDATE hr_leave_app SET cncl_status='1',first_approve_status='7' WHERE unique_id='$fetch_mtch_lv->unique_id'");
                $sq_upt_self_status = mysqli_query($con,"UPDATE hr_leave_cancel SET self_cnl_status='1',first_approve_status='7' WHERE id='$fetch_cnl->cid'");
                
                $sql2 = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$last_id', '$createdby', '1', '7', '$current_date','Applied From Mobile Application')");
        
            }

			
        }



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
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
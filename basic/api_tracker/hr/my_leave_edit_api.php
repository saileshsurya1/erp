<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
//require_once('function.php');
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->edit_id)){    


    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $edit_id            = $data->edit_id;

    $date_req           = date('Y-m-d h:i:s');
    $name               = $data->name;
    $srvc_id            = $data->srvc_id;
    $dept               = $data->dept; 
    $dept_head          = $data->dept_head; 
    $lv_type            = $data->lv_type; 
    $loc_type           = $data->loc_type; 
    $from_date          = $data->from_date; 
    $to_date            = $data->to_date; 
    $lv_duration        = $data->lv_duration; 
    $full_day           = $data->full_day; 
    $half_day           = $data->half_day; 
    $lv_balance         = $data->lv_balance; 
    $lv_apply           = $data->lv_apply; 
    $reason_leave       = $data->reason_leave; 
    $type               = $data->type; 
    $check_full         = $data->check_full; 
    $check_1st          = $data->check_1st; 
    $unique_id          = $data->unique_id; 

    $leave_list         = $data->leave_list;
    $paid_leave = 0;
    $unpaid_leave = 0;

    $created_on         = date('Y-m-d h:i:s');
    $current_date         = date('Y-m-d h:i:s');
    
    $unique             = date("Ymdhis");
    $createdby          = $data->user_id;

    

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        //  `main_sitereports` Table Insert
		$query = "UPDATE hr_leave_app SET name='$name', srvc_id='$srvc_id',dept='$dept',dept_head='$dept_head',location='$loc_type',lv_type='$lv_type',from_date='$from_date',to_date='$to_date',lv_duration='$lv_duration',fullday='$full_day',halfday='$half_day',lv_balance='$lv_balance',t_lv_apply='$lv_apply',no_of_paid='$paid_leave',no_of_unpaid='$unpaid_leave',res_of_lv='$reason_leave',type='$type',created_by='$createdby',first_approve_status='0',reapply_status='0' WHERE id='$edit_id'";
		$sql = mysqli_query($con , $query);
		//$getid=mysqli_insert_id($con );
		
		$qry2 = "INSERT INTO `hr_leave_app_history`(`lv_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$edit_id', '$createdby', '1', '0', '$current_date','Mobile Application')";
        $sql2 = mysqli_query($con, $qry2);

        if ($sql) {
           $sql_unq="SELECT * FROM hr_leave_app WHERE id='$edit_id'";
           $sql_up = mysqli_query($con,$sql_unq);
           $fetch_up = mysqli_fetch_object($sql_up);
           $uid=$fetch_up->unique_id;
           mysqli_query($con,"DELETE FROM hr_chk_leave WHERE unique_id='$uid'"); 


          $sub = count($leave_list);
          for($j=0;$j<$sub;$j++){
                  $date = $leave_list[$j]->ssd;
                  $check_full = $leave_list[$j]->check_full;
                  $check_1st = $leave_list[$j]->check_1st;
                  $check_2nd = $leave_list[$j]->check_2nd;
                  
                  $new_query = "INSERT INTO `hr_chk_leave` (`dated`, `fullday`, `first_half` , `second_half`, `unique_id`) VALUES ('$date', '$check_full', '$check_1st' , '$check_2nd', '$uid')";
                  $new_sql = mysqli_query($con, $new_query);
  
              }

        }



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $sql_unq;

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
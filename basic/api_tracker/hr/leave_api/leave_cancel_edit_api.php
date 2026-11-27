<?php
require_once('index.php');
session_start();
require_once('function.php');

    $req_no = mysqli_real_escape_string($con, $input_files->req_no);

//******************
// {"req_no":"693","uni":"b71a9d2ffff42ffa7f9cb2e26fe0d233","req_no":"7079",
//     "leave_list":[{"date":"2024-09-12","check_full":"fullday","check_1st":"","check_2nd":""}]}


    if(!empty($req_no)) { // Code for updating leave details
        // $req_no = mysqli_real_escape_string($con, $_POST['req_no']);

        $unique = mysqli_real_escape_string($con, $input_files->uni);
        $createdby = $_SESSION['ERP_SESS_ID']; 
        $current_date = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
        $leave_list    = $input_files->leave_list;
        $edit_id = $input_files->edit_id;
        
        
        
        
        $sql_delete = mysqli_query($con, "DELETE FROM hr_chk_lv_cancel WHERE unique_id='$unique'"); 

        if($sql_delete) {
            if(isset($leave_list)) {
                for($i=0; $i<count($leave_list); $i++){
                    $dts=$leave_list[$i]->date;
                    $full = $leave_list[$i]->check_full;
                    $first = $leave_list[$i]->check_1st;
                    $second = $leave_list[$i]->check_2nd;
                    mysqli_query($con, "INSERT INTO hr_chk_lv_cancel (dated, fullday, first_half, second_half, unique_id, cl_lv_app_req) VALUES ('$dts', '$full', '$first', '$second', '$unique', '$req_no')");
                }
            } 
            $sql_insert = mysqli_query($con,"UPDATE hr_leave_cancel SET first_approve_status='0',stage='0' WHERE id='$edit_id'");
            
            $result['status'] = "200";
            $result['message'] = "Credential Matched.";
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
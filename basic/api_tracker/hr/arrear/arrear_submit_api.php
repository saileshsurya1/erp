<?php
require_once('index.php');
session_start();
$ip_address = $_SERVER['REMOTE_ADDR'];
// ********************************************************

if (isset($input_files->arrearsbmt) && $input_files->arrearsbmt == 'submit') {
    $emp_id = $input_files->emp_id;
    $month = $input_files->month;
    $year = mysqli_real_escape_string($con, $input_files->year);
    $remarks = mysqli_real_escape_string($con, $input_files->remarks);
    $l_adjast = $input_files->l_adjast;
    $ab = $input_files->ab;
    $total_no_days = $input_files->total_no_days;
    $wol = $input_files->wol;
    $total_leave_count = $input_files->total_leave_count;
    $dep = $input_files->dep;
    $org = $input_files->org;
    $stage_no = 0;
    $status = 0;
    $created_on = date('Y-m-d H:i:s');
    // $created_by = $_SESSION['ERP_SESS_ID'];
    $created_by = $emp_id;
    
    // Start transaction
    mysqli_begin_transaction($con);

    try {
       
        $insqry = "INSERT INTO `hr_arrear_enrty` 
                   (`emp_id`, `year`, `month`, `remarks`, `stage_no`, `status`, `created_on`, `l_adjast`, `absent`, `total_no`, `wol`, `total_count_leave`, `created_by`, `dep_id`, `org_id`) 
                   VALUES 
                   ('$emp_id', '$year', '$month', '$remarks', '$stage_no', '$status', '$created_on', '$l_adjast', '$ab', '$total_no_days', '$wol', '$total_leave_count', '$created_by', '$dep', '$org')";
        if (!mysqli_query($con, $insqry)) {
            throw new Exception("Error inserting into hr_arrear_enrty: " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);
        $total_record = count($input_files->arrear_days);

        for ($i = 0; $i < $total_record; $i++) {
            $date = $input_files->arrear_days[$i]->check_name;
            $status = $input_files->arrear_days[$i]->status;
            $message = mysqli_real_escape_string($con, $input_files->arrear_days[$i]->message);
            $remarkss = mysqli_real_escape_string($con, $input_files->arrear_days[$i]->messagechild);
            $leve_adj = $input_files->arrear_days[$i]->lvad;
            $status_location = mysqli_real_escape_string($con, $input_files->arrear_days[$i]->status_location);

             $expn_sql_prev = "INSERT INTO `hr_arrear_detail` 
                              (`arrear_id`, `date`, `remarks`, `leave_adjest`, `status`, `message`, `arrear_att_type`) 
                              VALUES 
                              ('$last_id', '$date', '$remarkss', '$leve_adj', '$status', '$message', '$status_location')";
            if (!mysqli_query($con, $expn_sql_prev)) {
                throw new Exception("Error inserting into hr_arrear_detail: " . mysqli_error($con));
            }
        }

       
           $sql = "INSERT INTO `hr_arrear_message` 
                (`arrear_id`, `emp_id`, `status`, `stage_no`, `message`, `stage_remark`, `created_on`) 
                VALUES 
                ('$last_id', '$emp_id', '0', '0', '$remarks', 'Request Raised', '$created_on')"; 
        if (!mysqli_query($con, $sql)) {
            throw new Exception("Error inserting into hr_arrear_message: " . mysqli_error($con));
        }

        // Commit the transaction
        mysqli_commit($con);

        /*
        $url = 'hr/arrear/mngarrear.php';
        $menuid = getMenuById($con, $url); // Provide menu id
        $deptid = getdeptid($con, $created_by);
        $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, $created_by);
        $notificationmsg = "Arrear Apply Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
        sendWfnotification($con, $notificationmsg, $last_id, "Arrear_leave", '', '', $employeeid, "hr/arrear/mngarrear.php", '');
        */
        $api_status='200';
        $api_message='Submited Successfully...!!';

    } catch (Exception $e) {
        // Rollback the transaction on error
        mysqli_rollback($con);
        // echo "Failed to execute queries: " . $e->getMessage();
        $api_status='100';
        $api_message='Submited Not Successfully...!!';
    }
    $results = ['api_status' => $api_status, 'api_message' => $api_message];
    echo json_encode($results);
}

?>
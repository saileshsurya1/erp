<?php
require_once('index.php');
session_start();
$ip_address = $_SERVER['REMOTE_ADDR'];
// ********************************************************

if (isset($input_files->arrearsbmt) && $input_files->arrearsbmt == 'arrearupdate') {

    /*
    $emp_id = $input_files->emp_id;
    $created_by = $emp_id;
    $dep_id = $input_files->dep_id;
    $org_id = $input_files->org_id;
    $created_on = date('Y-m-d H:i:s');
    */

    $id = $input_files->arrear_id;
    $remarks = mysqli_real_escape_string($con, $input_files->remarks);
    $l_adjast = $input_files->l_adjast;
    $ab = $input_files->ab;
    $total_no_days = $input_files->total_no_days;
    $wol = $input_files->wol;
    $stage_no = 0;
    $status = 0;
    $charityadd = mysqli_query($con, "UPDATE hr_arrear_enrty SET `remarks` = '$remarks',`stage_no` = '$stage_no',`status` = '$status',`l_adjast` = '$l_adjast',`absent` = '$ab',`total_no` = '$total_no_days', `wol` = '$wol' WHERE id = $id");

    $total_record = count($input_files->arrear_days);

    if($total_record != 0 || $total_record != ''){
        $delete = mysqli_query($con, "DELETE FROM hr_arrear_detail WHERE arrear_id = $id");
        for($i = 0; $i < $total_record; $i++) {

            $date = $input_files->arrear_days[$i]->check_name;
            $status = $input_files->arrear_days[$i]->status;
            $message = mysqli_real_escape_string($con, $input_files->arrear_days[$i]->message);
            $remarkss = mysqli_real_escape_string($con, $input_files->arrear_days[$i]->messagechild);
            $leve_adj = $input_files->arrear_days[$i]->lvad;
            $status_location = mysqli_real_escape_string($con, $input_files->arrear_days[$i]->status_location);
            
            $expn_sql_prev=  "INSERT INTO `hr_arrear_detail` (`arrear_id`,`date`,`remarks`,`leave_adjest`,`status`,`message`,`arrear_att_type`) VALUES ('$id','$date','$remarkss','$leve_adj','$status','$message','$status_location')";

            $sql7 = mysqli_query($con, $expn_sql_prev);

        }
        $api_status='200';
        $api_message='Submited Successfully...!!';
    }else{
        $api_status='100';
        $api_message='Submited Not Successfully...!!';
    }
    $results = ['api_status' => $api_status, 'api_message' => $api_message];
    echo json_encode($results);
}



?>
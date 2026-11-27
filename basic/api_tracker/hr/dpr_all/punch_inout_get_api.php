<?php
require_once('index.php');
session_start();


//Punch IN-OUT
$dpr_date = $input_files->dpr_date;
$emp_id = $input_files->emp_id;
if (isset($dpr_date)) { //---will shift to other file.
    $dd = date('Y-m-d', strtotime($dpr_date));
    $query = mysqli_query($con, "SELECT p_in_time, p_out_time,loc_type FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate='$dd'");
    $res = mysqli_fetch_object($query);
    // new added
    $loc_type = $res->loc_type;
    $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$emp_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
    $otQry = mysqli_query($con, $otQry);
    $otQry = mysqli_fetch_object($otQry);
    $otornot = $otQry->otornot;
    if($otornot=='0' && $loc_type=='fact'){
        $loc_type = 'office';
    }
    // new added
    $data = ['p_in_time'=>$res->p_in_time,'p_out_time'=>$res->p_out_time,'loc_type'=>$loc_type];
    echo json_encode($data);
}

/*
//Punch IN
$res->p_in_time;
//Punch OUT
$res->p_out_time;
*/
?>
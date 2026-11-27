<?php
require_once('../../auth.php');
require_once('../../config.php');
date_default_timezone_set("Asia/Calcutta");

    if (isset($_POST["punchin"])) {
        $dd = date('Y-m-d', strtotime($_POST["punchin"]));
        $query = mysqli_query($con, "SELECT p_in_time, p_out_time,loc_type FROM hr_attendance_mstr WHERE mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND pdate='$dd'");
        $res = mysqli_fetch_object($query);
        $data[] = ['p_in_time'=>$res->p_in_time,'p_out_time'=>$res->p_out_time,'loc_type'=>$res->loc_type];
        echo json_encode($data);
    }

?>

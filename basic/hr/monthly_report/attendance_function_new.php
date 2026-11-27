<?php



function attStatus($newDate, $year, $loc_id, $loc_type, $emp_id) {
    return "SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate ='$newDate' AND status='1' GROUP BY pdate";
    
}

?>
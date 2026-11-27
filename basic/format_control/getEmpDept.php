<?php
    require_once('../config.php');
    $dept_name = '';

    $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='".$_GET['q']."'");
    $res = mysqli_fetch_object($qry);
    $m_ref = $res->mstr_ref_id;

    if($m_ref == 0) {
        $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id=z.id AND y.location_id=k.id AND x.id='".$_GET['q']."'");
    } else {
        $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
    }

    $afmstrdata = mysqli_fetch_object($ftchmstrdata);
        $dept_id = $afmstrdata->id;

    $dept_query = mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id='$dept_id'");
    $dept_result = mysqli_fetch_object($dept_query);
    $dept_name = $dept_result->dept_name;  
    $dept_name;
    echo '<label>Dept.</label>';
    echo '<input type="text" class="form-control" placeholder="automated fill the dept." value="'.$dept_name.'" id="dept" name="dept" readonly>';
    echo '<input type="hidden" class="form-control" placeholder="automated fill the dept." value="'.$dept_id.'" id="dept" name="dept_nm" readonly>';
?>
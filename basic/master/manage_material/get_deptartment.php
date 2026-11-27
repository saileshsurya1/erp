<?php
    require_once('../../auth.php');
    if(isset($_POST['emp_nm'])){
        $emp_id = $_POST['emp_nm'];

        $query = mysqli_query($con,"SELECT x.id AS position_id, x.position,x.employee_id, d.id AS dept_id ,d.dept_name,z.id AS ra_id,y.fullname AS emp_nm,z.fullname AS ra_nm FROM `hr_employee_service_register`x JOIN hr_department d ON d.id = x.department_id JOIN mstr_emp y ON (x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id) JOIN mstr_emp z ON z.id = x.reporting_person WHERE y.id = $emp_id ");

        if($row = mysqli_fetch_object($query)){
            $dept_nm = $row->dept_name;
            $position = $row->position;
            $dept_id = $row->dept_id;
            $ra_nm = $row->ra_nm;
            $ra_id = $row->ra_id;
            $employee_id = $row->employee_id;
            $position_id = $row->position_id;
        }

        echo json_encode([
            'dept_nm'=> $dept_nm,
            'position' => $position,
            'dept_id'=> $dept_id,
            'ra_nm' => $ra_nm,
            'ra_id' => $ra_id,
            'employee_id' => $employee_id,
            'position_id' => $position_id
        ]);
    }
?>

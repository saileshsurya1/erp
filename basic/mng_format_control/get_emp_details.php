<?php
require_once('../auth.php');
require_once('../config.php');

if (isset($_POST['emp'])) {
    $id = mysqli_real_escape_string($con, $_POST['emp']);

    $query = mysqli_query($con, "
        SELECT 
            x.ref_id,
            x.department_id,
            x.prj_id,
            x.subprj_id,
            y.id,
            y.fullname AS name,
            d.dept_name ,
            x.date_of_joining, 
            x.location_id,
            l.lname,
            x.org_nm,
            o.organisation,
            y.designation,
            x.bu_id,
            u.unit_name,
            x.dept_head,
            z.fullname AS deptname

        FROM 
            hr_employee_service_register x
        LEFT JOIN 
            mstr_emp y ON x.emp_name = y.id
        LEFT JOIN 
            hr_department d ON x.department_id = d.id
        LEFT JOIN 
            hr_location l ON x.location_id = l.id
        LEFT JOIN 
            prj_organisation o ON x.org_nm = o.id
        LEFT JOIN 
            module_bsns_unit u ON x.bu_id = u.id
        LEFT JOIN
            mstr_emp z ON x.dept_head = z.id
        LEFT JOIN 
            prj_organisation o2 ON x.org_nm = o2.id
        LEFT JOIN 
            module_bsns_unit u2 ON x.bu_id = u2.id
        LEFT JOIN
            mstr_emp z2 ON x.dept_head = z2.id


        WHERE 
            x.ref_id = 0 
            AND y.id = '$id'

        UNION

        SELECT 
            x.ref_id,
            x.department_id,
            x.prj_id,
            x.subprj_id,
            y.id,
            y.fullname AS name,
            d.dept_name,
            x.date_of_joining,
            x.location_id,
            l.lname,
            x.org_nm,
            o.organisation,
            y.designation,
            x.bu_id,
            u.unit_name,
            x.dept_head,
            z.fullname AS deptname
        FROM 
            hr_employee_service_register x
        LEFT JOIN 
            mstr_emp y ON y.mstr_ref_id = x.ref_id
        LEFT JOIN 
            hr_department d ON x.department_id = d.id
        LEFT JOIN 
            hr_location l ON x.location_id = l.id
        LEFT JOIN 
            prj_organisation o ON x.org_nm = o.id
        LEFT JOIN 
            module_bsns_unit u ON x.bu_id = u.id
        LEFT JOIN
            mstr_emp z ON x.dept_head = z.id
        LEFT JOIN 
            prj_organisation o2 ON x.org_nm = o2.id
        LEFT JOIN 
            module_bsns_unit u2 ON x.bu_id = u2.id
        LEFT JOIN
            mstr_emp z2 ON x.dept_head = z2.id

        WHERE 
            x.ref_id <> 0 
            AND y.id = '$id'
    ");

    $data = mysqli_fetch_object($query);

    $project_id = $data->prj_id;
    $subproj_id = $data->subprj_id;

    $query12 = mysqli_query($con, "SELECT 
                                            y1.head_name,
                                            m1.fullname as BH_name 
                                            FROM 
                                            module_prj_assignment x1, 
                                            module_set_position y1,
                                            mstr_emp m1
                                            WHERE 
                                            x1.prj_id='$project_id' 
                                            and x1.subprj_id='$subproj_id' 
                                            and x1.bsnsunit_id=y1.position 
                                            and y1.abbreviation='BH' 
                                            and y1.head_name = m1.id");
    $BH_fetch = mysqli_fetch_object($query12);

    
    if ($data) {
        echo json_encode([
            'emp_id'         => $data->id,
            'emp_name'       => $data->name,
            'dept_name'      => $data->dept_name,
            'department_id'  => $data->department_id,
            'date_of_joining'=> date('d-m-Y', strtotime($data->date_of_joining)),
            'location_id'  =>   $data->location_id,
            'location_name'  =>  $data->lname,
            'organisation_id' => $data->org_nm,
            'organisation_name'=> $data->organisation,
            'designation' => $data->designation,
            'business_unit_id' => $data->bu_id,
            'business_unit_name' => $data->unit_name,
            'department_head_id' => $data->dept_head,
            'department_head_name' => $data->deptname,
            'bu_head_name'        => $BH_fetch->BH_name,
            'bu_head_id'        => $BH_fetch->head_name,
            'project_id'       => $data->prj_id,
            'subproject_id'    => $data->subprj_id,
        ]);
    } else {
        echo json_encode(['error' => 'Employee not found']);
    }
}



?>



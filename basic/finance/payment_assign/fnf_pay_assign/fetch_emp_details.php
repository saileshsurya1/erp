<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');


if (isset($_POST['emp_id']) && !empty($_POST['emp_id'])) {
    $emp_id = mysqli_real_escape_string($con, $_POST['emp_id']);


    $query = "SELECT 
            x.department_id, 
            d.dept_name,
            x.joindt, 
            x.lastdt,
            o.organisation,
            f.organization_id,
            f.project_id,
            p.pname,
            f.subproject_id,
            sp.spname
            FROM fin_fnf x
            LEFT JOIN hr_department d ON x.department_id = d.id
            LEFT JOIN prj_organisation o ON x.organization_id = o.id
            LEFT JOIN prj_project p ON x.prj_id = p.id
            LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id
            LEFT JOIN hr_fnf_settlements f ON x.emp = f.emp_id
        WHERE f.emp_id  = '$emp_id'";

    $result = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode([
            'dept'          => $row['dept_name'],
            'join_date'     => date('d-m-Y', strtotime($row['joindt'])),
            'lastdt'        => date('d-m-Y', strtotime($row['lastdt'])),
            'org_name'      => $row['organisation'] ,
            'prj_name'      => $row['pname'],
            'subprj_name'   => $row['spname'],
            'org_id'        => $row['organization_id'],
            'project_id'    => $row['project_id'],
            'subproject_id' => $row['subproject_id']
        ]);
    } else {
        echo json_encode(['error' => 'No data found']);
    }
}
?>
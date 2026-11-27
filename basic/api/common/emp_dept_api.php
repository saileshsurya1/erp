<?php header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$input = json_decode(file_get_contents("php://input"));
$emp_id = $input->emp_id ?? null;

$data = [];

if (!empty($emp_id)) {

    $empQryStmnt = "
    SELECT x.department_id,d.dept_name 
    FROM hr_employee_service_register x
    JOIN mstr_emp y ON x.emp_name = y.id
    JOIN hr_department d ON x.department_id=d.id
    WHERE ref_id = 0 AND y.id='$emp_id'

    UNION

    SELECT x.department_id,d.dept_name 
    FROM hr_employee_service_register x
    JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
    JOIN hr_department d ON x.department_id=d.id
    WHERE ref_id <> 0 AND y.id='$emp_id'
    ";

    $empDtlsQry = mysqli_query($con, $empQryStmnt);

    if($empDtlsQry){

        while($row = mysqli_fetch_object($empDtlsQry)){
           $data['status'] = 'Success';
           $data['dept_id'] = $row->department_id;
           $data['dept_name'] = $row->dept_name;
        }

    }

}

echo json_encode($data);
?>
<?php
// require_once('../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
header("Access-Control-Allow-Origin:*");
header("Content-Type:application/json");
header("Access-Control-Allow-Methods:POST, GET, DELETE, PUT, PATCH, OPTIONS");
header("Access-Control-Allow-Headers:Content-Type,Access-Control-Allow-Headers,Authorization,X-Request-With");
$input_files = json_decode(file_get_contents('php://input'));
// $id = $input_files->id;
?>
<?php
// require_once('index.php');
session_start();


$emp_id = $input_files->emp_id;
$data=[];
if (isset($emp_id)) {
    $empQryStmnt = "SELECT a.*,b.* FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$emp_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
    $empDtlsQry = mysqli_query($con, $empQryStmnt);
    $rows = mysqli_fetch_object($empDtlsQry);
    $data[] = $rows;
    echo json_encode($data);
}else{
    $data = [];
    echo json_encode($data);
}

?>
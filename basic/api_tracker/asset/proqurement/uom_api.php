<?php
// require_once('../../auth.php');
require_once('../../../config.php');
//include_once('../../../approvalmatrixfunction.php');
header("Access-Control-Allow-Origin:*");
header("Content-Type:application/json");
header("Access-Control-Allow-Methods:POST, GET, DELETE, PUT, PATCH, OPTIONS");
header("Access-Control-Allow-Headers:Content-Type,Access-Control-Allow-Headers,Authorization,X-Request-With");
$input_files = json_decode(file_get_contents('php://input'));
$id = $input_files->id;
?>
<?php
// require_once('index.php');
session_start();

$mat_id = $input_files->mat_id;

$data=[];
if (isset($mat_id)) {
    $empQryStmnt = "SELECT * FROM aset_item_creation WHERE id='$mat_id'";
    $empDtlsQry = mysqli_query($con, $empQryStmnt);
    $rows = mysqli_fetch_object($empDtlsQry);
    $data['status'] = 'Success';
    $data['uom'] = $rows->UOM;
    echo json_encode($data);
}else{
    $data['status'] = 'Failed';
    echo json_encode($data);
}

?>


                                                
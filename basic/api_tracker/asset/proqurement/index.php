<?php // require_once('../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include('../../../workflownotif.php');
include_once "../../../erp_reports/all_activity/function.php";
 
header("Access-Control-Allow-Origin:*");
header("Content-Type:application/json");
header("Access-Control-Allow-Methods:POST, GET, DELETE, PUT, PATCH, OPTIONS");
header("Access-Control-Allow-Headers:Content-Type,Access-Control-Allow-Headers,Authorization,X-Request-With");
header("Content-Type:application/json");
$input_files = json_decode(file_get_contents('php://input'));
// $id = $input_files->id;
?>
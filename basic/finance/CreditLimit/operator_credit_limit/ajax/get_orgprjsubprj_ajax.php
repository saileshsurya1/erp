<?php
header('Content-Type: application/json');

require_once('../../../../config.php');
require_once("../classes/CommonFunction.php");

if (session_id() == "") session_start();

$session_id = $_SESSION['ERP_SESS_ID'] ?? '';
$CreditLimitFunctions = new CommonFunction($con);

$requestBody = file_get_contents('php://input');
$requestData = json_decode($requestBody, true);

if (is_array($requestData)) $_GET = $requestData;

$action   = $_GET['action'] ?? '';
$response = ['status' => 'error', 'message' => 'Invalid action.', 'data' => []];

if ($action == 'operator_details') {
    $optr_id = trim($_GET['optr_id'] ?? '');

    if ($optr_id === '') {
        $response = ['status' => 'error', 'message' => 'Operator ID is required.', 'data' => []];
    } else {
        $data = $CreditLimitFunctions->getOrgprjSubprj($optr_id);

        $response = !empty($data)
            ? ['status' => 'success', 'message' => 'Operator details fetched successfully.', 'data' => $data]
            : ['status' => 'error', 'message' => 'Operator details not found.', 'data' => []];
    }
}

echo json_encode($response);
exit;
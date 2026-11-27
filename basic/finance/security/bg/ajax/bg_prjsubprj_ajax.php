<?php

header('Content-Type: application/json');

require_once('../../config.php');
require_once("../classes/BGFunction.php");
// require_once("../classes/LoanFunction.php");

if (session_id() == "") {
    session_start();
}

$session_id = $_SESSION['ERP_SESS_ID'] ?? '';
$bgFunction = new BGFunction($con, $session_id, false);

// Decode JSON request
$requestBody = file_get_contents('php://input');
$requestData = json_decode($requestBody, true);

// Use JSON data when available; otherwise use normal POST data
if (is_array($requestData)) $_POST = $requestData;

$action = $_POST['action'] ?? '';

switch ($action) {

    /* Fetch Projects using Organisation */
    case 'actionOrganisation':

        $org_id = trim($_POST['org_id'] ?? '');

        if ($org_id === '') {
            $response = ['status' => 'error', 'message' => 'Organisation ID is required.', 'data' => []];
            break;
        }

        $data = $objLoan->getProjectRecords($org_id);

        $response = !empty($data)
            ? ['status' => 'success', 'message' => 'Projects fetched successfully.', 'data' => $data]
            : ['status' => 'error', 'message' => 'No project found.', 'data' => []];

        break;

    /* Fetch Sub Projects using Project */
    case 'actionProject':

        $prj_id = trim($_POST['prj_id'] ?? '');

        if ($prj_id === '') {
            $response = ['status' => 'error', 'message' => 'Project ID is required.', 'data' => []];
            break;
        }

        $data = $objLoan->getSubprojectRecords($prj_id);

        $response = !empty($data)
            ? ['status' => 'success', 'message' => 'Sub Projects fetched successfully.', 'data' => $data]
            : ['status' => 'error', 'message' => 'No sub project found.', 'data' => []];

        break;

    default:
        $response = ['status' => 'error', 'message' => 'Invalid action.', 'data' => []];
        break;
}

echo json_encode($response);
exit;

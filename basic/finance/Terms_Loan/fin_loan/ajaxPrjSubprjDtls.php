<?php

header('Content-Type: application/json');

require_once('../../../config.php');
require_once("clsLoan.php");

$objLoan = new clsLoan($con);

$requestData = json_decode(file_get_contents('php://input'), true);

// If JSON data is not available, use normal POST data
if (is_array($requestData) || !empty($requestData)) {
    $_POST = $requestData;
}

/* Fetch Project using Organisation */
if (isset($_POST['action']) && $_POST['action'] === 'actionOrganisation') {

    $org_id = trim($_POST['org_id'] ?? '');

    if (empty($org_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Organisation ID is required.',
            'data'    => []
        ]);
        exit;
    }

    $data = $objLoan->getProjectRecords($org_id);

    if (!empty($data)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Projects fetched successfully.',
            'data' => $data
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No project found.',
            'data' => []
        ]);
    }
    exit;
}

/* Fetch Project using Organisation */
if (isset($_POST['action']) && $_POST['action'] === 'actionProject') {

    $prj_id = trim($_POST['prj_id'] ?? '');

    // Validate Project ID
    if (empty($prj_id)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Project ID is required.',
            'data'    => []
        ]);
        exit;
    }
    $data = $objLoan->getSubprojectRecords($prj_id);

    if (!empty($data)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Sub Projects fetched successfully.',
            'data' => $data
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No sub project found.',
            'data' => []
        ]);
    }
    exit;
}

/* Invalid Action */
echo json_encode([
    'status'  => 'error',
    'message' => 'Invalid action.',
    'data'    => []
]);
?>
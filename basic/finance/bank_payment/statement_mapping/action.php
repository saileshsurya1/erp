<?php
header('Content-Type: application/json');
require_once('../../../config.php');

// Load config.php first, then set the error log so all errors from this page are saved in api_stmt_error.log.
// require_once __DIR__ . '/Erro_Log/error_config.php';
// setErrorLog('api_stmt_error.log');

require_once('../../../approvalmatrixfunction.php');
include_once('functions.php');

$requestData = json_decode(file_get_contents('php://input'), true);
// If JSON data is not available, use normal POST data
if (is_array($requestData) || !empty($requestData)) {
    $_POST = $requestData;
}

// ====================================================
// Its Check the mapping status of the bank statement if it is already mapped or not 
// ====================================================
if (isset($_POST['action']) && $_POST['action'] === 'checkMapStatus') {

    $map_id = mysqli_real_escape_string($con, $_POST['map_id'] ?? '');

    if (empty($map_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Map ID is required.'
        ]);
        exit;
    }

    $query = mysqli_query($con, "SELECT `id`, `req_no` FROM `fin_coll_stmt_map` WHERE `bnk_stmt_id` = '$map_id' AND `apv_status` != '6' LIMIT 1");

    if (!$query) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to check mapping status.'
        ]);
        exit;
    }

    if (mysqli_num_rows($query) > 0) {

        $mappedData = mysqli_fetch_assoc($query);

        echo json_encode([
            'status' => 'mapped',
            'message' => 'This bank statement is already mapped.',
            'req_no' => $mappedData['req_no']
        ]);

    } else {

        echo json_encode([
            'status' => 'success',
            'message' => 'Bank statement is available for mapping.'
        ]);
    }

    exit;
}

// ====================================================
// Fetch Beneficiary name form subtype
// ====================================================
if (isset($_POST['action']) && $_POST['action'] === 'actionSubtype') {

    $subtype = trim($_POST['subtype_id'] ?? '');

    if (empty($subtype)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'SubType ID is required.'
        ]);
        exit;
    }

    $data = getBeneficiaryRecords($con, $subtype);

    echo json_encode($data);
    exit;
}

// ====================================================
// Fetch Account Number using SubType and Beneficiary
// ====================================================
if (isset($_POST['action']) && $_POST['action'] === 'actionBeneficiary') {

    $subtype_id = mysqli_real_escape_string($con, $_POST['subtype'] ?? '');

    $beneficiary_id = mysqli_real_escape_string($con, $_POST['beneficiary_id'] ?? '');

    // Both fields are required
    if (empty($subtype_id) || empty($beneficiary_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'SubType ID and Beneficiary ID are required.'
        ]);
        exit;
    }

    $query = "SELECT account_no FROM fin_beneficiary_accuntdtls WHERE subtype = '$subtype_id' AND beneficiary_nm = '$beneficiary_id' LIMIT 1";
    $result = mysqli_query($con, $query);
    if (!$result) {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($con),
            'query' => $query
        ]);
        exit;
    }

    $beneficiaryData = mysqli_fetch_assoc($result);
    if (!$beneficiaryData) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Account number not found.'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'account_no' => $beneficiaryData['account_no']
    ]);
    exit;
}

// ====================================================
// Fetch Project using Organisation
// ====================================================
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

    $data = getProjectRecords($con, $org_id);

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

// ====================================================
// Fetch Project using Organisation
// ====================================================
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
    $data = getSubprojectRecords($con, $prj_id);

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

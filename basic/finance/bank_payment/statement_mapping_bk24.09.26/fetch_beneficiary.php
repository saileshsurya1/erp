<?php
header('Content-Type: application/json');
require_once('../../../config.php');
require_once('../../../approvalmatrixfunction.php');
include_once('functions.php');

$requestData = json_decode(file_get_contents('php://input'), true);
// If JSON data is not available, use normal POST data
if (is_array($requestData) || !empty($requestData)) {
    $_POST = $requestData;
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

    $query = "SELECT account_no FROM fin_beneficiary_accuntdtls WHERE subtype = '$subtype_id' AND beneficiary_nm = '$beneficiary_id' AND primry_ac_stus = '1' AND apvl_status = '1' AND verifyStatus = '1' LIMIT 1";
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

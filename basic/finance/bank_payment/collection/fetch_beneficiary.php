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

    $subtype = mysqli_real_escape_string($con, $_POST['subtype_id'] ?? '');

    if (empty($subtype)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'SubType ID is required.'
        ]);
        exit;
    }

    // Get SubType configuration
    $mainQuery = "SELECT `lnkwith`, `col_nm`, `col_active`, `col_approval` FROM `fin_grouping_subtype` WHERE `id` = '$subtype' LIMIT 1";
    $mainResult = mysqli_query($con, $mainQuery);
    if (!$mainResult || mysqli_num_rows($mainResult) === 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'SubType configuration not found.'
        ]);
        exit;
    }
    $mainData = mysqli_fetch_object($mainResult);

    // Store values in separate variables
    $lnkwith        = trim($mainData->lnkwith ?? '');
    $columnName     = trim($mainData->col_nm ?? '');
    $activeColumn   = trim($mainData->col_active ?? '');
    $approvalColumn = trim($mainData->col_approval ?? '');

    // Validate required table and column
    if (empty($lnkwith) || empty($columnName)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Table name or display column is missing.'
        ]);
        exit;
    }

    $where = [];

    // Add active status condition
    if (!empty($activeColumn)) {
        $where[] = "`$activeColumn` = '1'";
    }

    // Add approval status condition
    if (!empty($approvalColumn)) {
        $where[] = "`$approvalColumn` = '1'";
    }

    $whereSql = '';

    if (!empty($where)) {
        $whereSql = ' WHERE ' . implode(' AND ', $where);
    }

    // Get beneficiary records
    $sql = "SELECT `id`, `$columnName` AS `name` FROM `$lnkwith` $whereSql ORDER BY `$columnName` ASC";
    $result = mysqli_query($con, $sql);

    if (!$result) {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($con),
            'query' => $sql
        ]);
        exit;
    }

    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [
            'id' => $row['id'],
            'name' => $row['name']
        ];
    }

    // Return beneficiary array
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

    $org_id = mysqli_real_escape_string($con, $_POST['org_id'] ?? '');

    // Both fields are required
    if (empty($org_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Organisation Id are required.'
        ]);
        exit;
    }

    $query = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE ptype_org = '$org_id' ORDER BY pname"); 
    
    if (!$query) {
        echo json_encode([
            'status'  => 'error',
            'message' => mysqli_error($con)
        ]);
        exit;
    }

    $projectData = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $projectData[] = [
            'id'   => $row['id'],
            'name' => $row['pname']
        ];
    }

    if (empty($projectData)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'No project found for this organisation.',
            'data'    => []
        ]);
        exit;
    }

    echo json_encode([
        'status'  => 'success',
        'data'    => $projectData
    ]);

    exit;
}

// ====================================================
// Fetch Project using Organisation
// ====================================================
if (isset($_POST['action']) && $_POST['action'] === 'actionProject') {

    $prj_id = mysqli_real_escape_string(
        $con,
        $_POST['prj_id'] ?? ''
    );

    // Validate Project ID
    if (empty($prj_id)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Project ID is required.',
            'data'    => []
        ]);
        exit;
    }

    // Get Sub Projects
    $query = mysqli_query(
        $con,
        "SELECT id, spname
         FROM prj_subproject
         WHERE pid = '$prj_id'
         AND status = '1'
         ORDER BY spname ASC"
    );

    // Query error
    if (!$query) {
        echo json_encode([
            'status'  => 'error',
            'message' => mysqli_error($con),
            'data'    => []
        ]);
        exit;
    }

    $subProjectData = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $subProjectData[] = [
            'id'   => $row['id'],
            'name' => $row['spname']
        ];
    }

    // No Sub Project found
    if (empty($subProjectData)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'No Sub Project found for this Project.',
            'data'    => []
        ]);
        exit;
    }

    // Success response
    echo json_encode([
        'status'  => 'success',
        'message' => 'Sub Projects fetched successfully.',
        'data'    => $subProjectData
    ]);

    exit;
}
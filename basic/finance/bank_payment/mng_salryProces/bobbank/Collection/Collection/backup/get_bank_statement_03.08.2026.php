<?php
header('Content-Type: application/json');
require_once('../../../config.php');
require_once('../../../auth.php');
require_once('../../../approvalmatrixfunction.php');
include_once('functions.php');

// ====================================================
// Fetch Beneficiary name form account number
// ====================================================
if (isset($_POST['action']) && $_POST['action'] == "fetch_beneficiarynm") {

    $accountnm_id   = mysqli_real_escape_string($con, $_POST['id'] ?? '');
    $beneficiary_nm = getBeneficiaryByAccountNumberId($con, $accountnm_id);
    echo json_encode([
        'beneficiary_nm' => $beneficiary_nm ? $beneficiary_nm['beneficiary_nm'] : '',
        'subtype' => $beneficiary_nm ? $beneficiary_nm['subtype'] : ''
    ]);
    exit;
}

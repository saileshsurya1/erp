<?php
header('Content-Type: application/json');
require_once('../../config.php');
require_once('../../auth.php');
require_once('../../approvalmatrixfunction.php');
require_once('functions.php');

// ====================================================
// Fetch Beneficiary name form subtype
// ====================================================
if (isset($_POST['subtype_id']) && isset($_POST['lnkwith']) && isset($_POST['name'])) {
    mysqli_set_charset($con, "utf8mb4");
    $lnkwith    = mysqli_real_escape_string($con, $_POST['lnkwith']);
    $name        = mysqli_real_escape_string($con, $_POST['name']);
    $act_status   = mysqli_real_escape_string($con, $_POST['active_status'] ?? '');
    $apv_status    = mysqli_real_escape_string($con, $_POST['approval_status'] ?? '');
    $beneficiaries  = getBeneficiaryBySubtype($con, $lnkwith, $name, $act_status, $apv_status);
    echo json_encode($beneficiaries, JSON_UNESCAPED_UNICODE);
    exit;
}

// ====================================================
// Fetch Account Number From Bank Name 
// ====================================================
if ($_POST['action'] == "fetchAccount_Number") {

    try {
        $id = mysqli_real_escape_string($con, $_POST['bank_id'] ?? '');

        $query = mysqli_query($con, "SELECT id, accnum FROM fin_bank WHERE nickname = '$id' AND status = '1'");

        $data = [];

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = [
                "id" => $row['id'],
                "name" => $row['accnum']
            ];
        }

        echo json_encode($data);
        exit;
    } catch (Exception $e) {
        echo json_encode([
            "error" => $e->getMessage()
        ]);
        exit;
    }
}

// ====================================================
// Fetch Finance Account Number , IFSC Code , Branch Name 
// ====================================================
if ($_POST['action'] == "fetchAccount_dtls") {

    try {

        $id      = mysqli_real_escape_string($con, $_POST['accunt_no'] ?? '');
        $bank_id = mysqli_real_escape_string($con, $_POST['bank_id'] ?? '');

        if (empty($id) || empty($bank_id)) {
            throw new Exception("Account Number or Bank ID Missing");
        }

        // Branch, IFSC, Finance Account Number
        $query = mysqli_query($con, "SELECT x.branch AS branch, x.ifsc AS ifsc, y.accntnum AS finaccunt_no FROM fin_bank x LEFT JOIN fin_bankaccount y ON y.bnkname = x.id WHERE x.id = '$id'");

        if (!$query) {
            throw new Exception("Branch Name, IFSC, Finance Account Number Query Failed : " . mysqli_error($con));
        }

        $row = mysqli_fetch_assoc($query);

        // Prefix
        $query2 = mysqli_query($con, "SELECT prefix FROM fin_beneficiary_virtual_prefixdtls WHERE bankid = '$bank_id' AND accuntno_id = '$id' AND status = '1' LIMIT 1");

        if (!$query2) {
            throw new Exception("Prefix Query Failed : " . mysqli_error($con));
        }

        $prefix_row = mysqli_fetch_assoc($query2);

        $response = [
            "branch"        => $row['branch'] ?? 'Not Available',
            "ifsc"          => $row['ifsc'] ?? 'Not Available',
            "finaccunt_no"  => $row['finaccunt_no'] ?? 'Not Available',
            "prefix"        => $prefix_row['prefix'] ?? 'Not Available'
        ];

        echo json_encode($response);
        exit;

    } catch (Exception $e) {

        echo json_encode([
            "status"  => "error",
            "message" => $e->getMessage()
        ]);
        exit;
    }
}

// ====================================================
// Check Account Number Exists Or Not || Add & Edit PG
// ====================================================
if ($_POST['action'] == "check_accuntno") {

    try {

        $account_numbr = trim(mysqli_real_escape_string($con, $_POST['account_numbr']));
        $subtype       = mysqli_real_escape_string($con, $_POST['subtype']);
        $accuntNo_id   = mysqli_real_escape_string($con, $_POST['accuntNo_id']);
        $id            = mysqli_real_escape_string($con, $_POST['id'] ?? '');

        if (empty($account_numbr) || empty($subtype) || empty($accuntNo_id)) {
            throw new Exception("Required fields are missing");
        }

        if (!empty($id)) {

            $sql = "SELECT COUNT(account_no) AS total FROM fin_beneficiary_virtual_accuntdtls WHERE TRIM(account_no) = '$account_numbr' AND subtype = '$subtype' AND accuntNo_id = '$accuntNo_id' AND apvl_status != '6' AND id != '$id'";
        } else {

            $sql = "SELECT COUNT(account_no) AS total FROM fin_beneficiary_virtual_accuntdtls WHERE TRIM(account_no) = '$account_numbr' AND subtype = '$subtype'
                    AND accuntNo_id = '$accuntNo_id' AND apvl_status != '6'";
        }

        $query = mysqli_query($con, $sql);

        if (!$query) {
            throw new Exception(mysqli_error($con));
        }

        $row = mysqli_fetch_assoc($query);

        if ($row['total'] > 0) {
            echo "1"; // exists
        } else {
            echo "0"; // not exists
        }
    } catch (Exception $e) {

        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }

    exit;
}

// ====================================================
// Fetch Phone, PAN, and GSTIN details  
// ====================================================
if ($_POST['action'] == "fetchPhone_Pan_Gstin_Email") {

    try {

        $lnkwith        = mysqli_real_escape_string($con, $_POST['lnkwith'] ?? '');
        $beneficiary_id = mysqli_real_escape_string($con, $_POST['beneficiary_id'] ?? '');

        if (empty($lnkwith) || empty($beneficiary_id)) {
            throw new Exception("Required fields are missing");
        }

        $result = getBeneficiaryPanEmailPhoneGst($con, $lnkwith, $beneficiary_id);

        echo json_encode([
            "status"   => "success",
            "phone_no" => $result['phone_no'],
            "gstin"    => $result['gstin'],
            "pan_tan"  => $result['pan_tan'],
            "email"    => $result['email']
        ]);
    } catch (Exception $e) {

        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }

    exit;
}
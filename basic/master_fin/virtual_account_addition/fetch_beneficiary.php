<?php
header('Content-Type: application/json');
require_once('../../config.php');
require_once('../../auth.php');
require_once('../../approvalmatrixfunction.php');
require_once('functions.php');

/* Fetch Beneficiary name form subtype */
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

/* Fetch Account Number From Bank Name */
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
    } catch (Throwable $e) {
        echo json_encode([
            "error" => $e->getMessage()
        ]);
        exit;
    }
}

/* Fetch Finance Account Number , IFSC Code , Branch Name */
if ($_POST['action'] == "fetchBankName") {

    try {

        $accunt_typ = mysqli_real_escape_string($con, $_POST['accunt_typ'] ?? '');

        $query = mysqli_query($con, "SELECT id, accnm FROM fin_bankaccount WHERE acc_type = '$accunt_typ' AND status = '1' ORDER BY accnm ASC");

        $data = [];

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = [
                'id'   => $row['id'],
                'name' => $row['accnm']
            ];
        }

        echo json_encode($data);
        exit;
    } catch (Throwable $e) {

        echo json_encode([
            'error' => $e->getMessage()
        ]);
        exit;
    }
}

/* Fetch Account Number , IFSC Code , Branch Name , cifno from fin_bank */
if ($_POST['action'] == "fetchBankAccount_dtls") {

    try {

        $accuntnm_id = mysqli_real_escape_string($con, $_POST['accuntnm_id'] ?? '');

        $query = mysqli_query($con, "SELECT a.accntnum AS accunt_num, b.bnkname, b.branch, b.ifsc, b.cifno FROM fin_bankaccount a JOIN fin_bank b ON b.id = a.bnkname WHERE a.id = '$accuntnm_id' AND b.status = '1'");

        $data = mysqli_fetch_assoc($query);

        echo json_encode($data ?: []);
        exit;
    } catch (Throwable $e) {

        echo json_encode([
            'error' => $e->getMessage()
        ]);
        exit;
    }
}

/* Fetch Account Number , IFSC Code , Branch Name , cifno from fin_work_capital  */
if ($_POST['action'] == "fetchWorkingCapital_dtls") {

    try {

        $accuntnm_id = mysqli_real_escape_string($con, $_POST['accuntnm_id'] ?? '');

        $query = mysqli_query($con, "SELECT a.accntnum AS accunt_num, b.bnkname, b.bnkbranchnm as branch, b.ifsc, null as cifno FROM fin_bankaccount a JOIN fin_work_capital b ON b.id = a.bnkname WHERE a.id = '$accuntnm_id' AND b.status = '1'");

        $data = mysqli_fetch_assoc($query);

        echo json_encode($data ?: []);
        exit;
    } catch (Throwable $e) {

        echo json_encode([
            'error' => $e->getMessage()
        ]);
        exit;
    }
}


/* Check Account Number Exists Or Not || Add & Edit PG */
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
    } catch (Throwable $e) {

        echo json_encode([
            "status" => "error",
            "error" => $e->getMessage()
        ]);
    }

    exit;
}

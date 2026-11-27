<?php
require_once('../../../config.php');
require_once('../../../auth.php');

if (isset($_POST['action']) && $_POST['action'] === 'change_status') {

    try {
        $con->begin_transaction();

        $response = changeStatus($con, $_POST);

        $con->commit();

        echo json_encode($response);
    } catch (Exception $e) {

        $con->rollback();

        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }

    exit;
}


// ====================================================
// Fetch Account Number From Bank Name 
// ====================================================
if ($_POST['action'] == "fetchAccount_Number") {

    try {
        $id = mysqli_real_escape_string($con, $_POST['bank_id'] ?? '');

        $query = mysqli_query($con, "SELECT b.id, b.accnum FROM fin_bank b WHERE b.nickname = '$id' AND b.status = '1' AND NOT EXISTS (SELECT 1 FROM fin_beneficiary_virtual_prefixdtls p WHERE p.accuntno_id = b.id AND p.bankid = '$id' AND p.status = '1')");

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

        if (empty($id)) {
            throw new Exception("Account Number or Bank ID Missing");
        }

        $query = mysqli_query($con, "SELECT x.branch AS branch, x.ifsc AS ifsc, y.accntnum AS finaccunt_no FROM fin_bank x LEFT JOIN fin_bankaccount y ON y.bnkname = x.id WHERE x.id = '$id'");

        if (!$query) {
            throw new Exception("Branch Name, IFSC, Finance Account Number Query Failed : " . mysqli_error($con));
        }

        $row = mysqli_fetch_assoc($query);

        $response = [
            "branch"       => $row['branch'] ?? 'Not Available',
            "ifsc"         => $row['ifsc'] ?? 'Not Available',
            "finaccunt_no" => $row['finaccunt_no'] ?? 'Not Available'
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
function changeStatus($con, $data)
{
    $id     = (int)$data['field'];
    $status = (int)$data['status'];

    $new_status = ($status === 1) ? 0 : 1;

    $sql  = mysqli_query($con, "UPDATE fin_beneficiary_virtual_prefixdtls SET status = '$new_status' WHERE id = '$id'");

    if (!$sql) {
        throw new Exception(
            "Failed to update status : " . $con->error
        );
    }

    return [
        "status"  => "success",
        "message" => "Status updated successfully."
    ];
}

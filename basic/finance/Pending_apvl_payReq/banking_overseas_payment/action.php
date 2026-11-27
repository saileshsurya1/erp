<?php
header('Content-Type: application/json');
require_once('../../../config.php');

/* Fetch Account Number */
if ($_POST['action'] == "fetchAccountNumber") {

    try {

        $accuntnm_id = mysqli_real_escape_string($con, $_POST['accuntnm_id'] ?? '');

        $query = mysqli_query($con, "SELECT accntnum AS accunt_num FROM fin_bankaccount  WHERE id = '$accuntnm_id'");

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

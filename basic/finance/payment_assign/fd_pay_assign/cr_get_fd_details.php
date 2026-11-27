<?php
require_once('../../../auth.php');
require_once('../../../config.php');

$response = array(
    "success" => false,
    "fd_details" => array(),
    "transactions" => array()
);

// start 15-09-2026 sailesh
if (isset($_GET['fdno'])) {
    $fdno = mysqli_real_escape_string($con, $_GET['fdno']);
    $response = array(
        "success" => false,
        "fd_details" => array(),
        "transactions" => array()
    );

    $sql = mysqli_query($con, "SELECT a.*, 
                                      b.organisation, 
                                      c.pname, 
                                      d.spname 
                               FROM `fin_fddtls` a
                               LEFT JOIN `prj_organisation` b ON a.`orgnist` = b.`id`
                               LEFT JOIN `prj_project` c ON a.`prj_id` = c.`id` AND a.`prj_id` > 0
                               LEFT JOIN `prj_subproject` d ON a.`sprj_id` = d.`id` AND a.`sprj_id` > 0
                               WHERE a.`id` = '$fdno'");
    $fdDetails = mysqli_fetch_object($sql);

    if ($fdDetails) {
        $response["success"] = true;
        $prj_id = intval($fdDetails->prj_id ?? 0);
        $sprj_id = intval($fdDetails->sprj_id ?? 0);
        $has_project = ($prj_id > 0 && !empty($fdDetails->pname) && $sprj_id > 0 && !empty($fdDetails->spname));

        $response["fd_details"] = array(
            "f_amt" => $fdDetails->fd_amt ?? 0,
            "accntno" => $fdDetails->accntno ?? '',
            "fd_banknm" => $fdDetails->fd_banknm ?? '',
            "bank_ifsc" => $fdDetails->bank_ifsc ?? '',
            "orgnist" => $fdDetails->orgnist ?? '',
            "organisation" => $fdDetails->organisation ?? '',
            "prj_id" => $has_project ? $prj_id : 0,
            "sprj_id" => $has_project ? $sprj_id : 0,
            "spname" => $has_project ? $fdDetails->spname : '',
            "pname" => $has_project ? $fdDetails->pname : '',
            "has_project" => $has_project
        );

        $transSql = mysqli_query(
            $con,
            "SELECT 
                t.*,
                p.fd_transactions_id
             FROM fin_fd_transactions t
             LEFT JOIN fin_payment_entry_fd p
                ON p.fd_transactions_id = t.id
             WHERE t.parent_fd_id = '$fdno'
             AND t.status = 1
             ORDER BY t.id ASC"
        );
        if ($transSql) {
            while ($trans = mysqli_fetch_assoc($transSql)) {
                $trans['is_already_assigned'] = (!empty($trans['fd_transactions_id']) ? 1 : 0);
                $response["transactions"][] = $trans;
            }
        }
    }
    echo json_encode($response);
    exit;
}
// 15-09-2026 sailesh
?>
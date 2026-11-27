<?php
require_once('../../auth.php');
require_once('../../config.php');

$material_id = isset($_POST['material_id']) ? intval($_POST['material_id']) : 0;
$project_id  = isset($_POST['project_id'])  ? intval($_POST['project_id'])  : 0;
$org_id      = isset($_POST['org_id'])      ? intval($_POST['org_id'])      : 0;

$response = [
    'prj_stock' => '--',
    'org_stock' => '--'
];

if ($material_id > 0) {

    // ─── PROJECT WISE STOCK ───────────────────────────────────────────────
    // Matches store_stock_report_prj.php exactly:
    // Table  : prj_store_material_transaction_svp
    // Filter : transac_stat = 1, transac_material, transac_project
    // Balance: SUM(transac_receivedQty) - SUM(transac_issuedQty)
    // GROUP  : transac_material, transac_project
    // ─────────────────────────────────────────────────────────────────────
    if ($project_id > 0) {
         $sql_prj = "
            SELECT 
                COALESCE(SUM(A.transac_receivedQty), 0) AS totalReceived,
                COALESCE(SUM(A.transac_issuedQty),  0) AS totalIssued
            FROM prj_store_material_transaction_svp A
            INNER JOIN prj_material B ON A.transac_material = B.id
            LEFT JOIN prj_project AS p1 ON A.transac_project = p1.id
            WHERE A.transac_stat     = 1
              AND A.transac_material = " . $material_id . "
              AND A.transac_project  = " . $project_id . "
            GROUP BY A.transac_material, A.transac_project
        ";

        $res_prj = mysqli_query($con, $sql_prj);
        if ($res_prj && mysqli_num_rows($res_prj) > 0) {
            $row_prj = mysqli_fetch_assoc($res_prj);
            $balance = (float)$row_prj['totalReceived'] - (float)$row_prj['totalIssued'];
            $response['prj_stock'] = $balance;
        } else {
            $response['prj_stock'] = '0';
        }
    }

    // ─── ORGANISATION WISE STOCK ──────────────────────────────────────────
    // Matches store_stock_report_org.php exactly:
    // Table  : prj_store_material_transaction_svp
    // Filter : transac_stat = 1, transac_material, transac_organisation
    // Balance: SUM(transac_receivedQty) - SUM(transac_issuedQty)
    // GROUP  : transac_material, transac_organisation
    // ─────────────────────────────────────────────────────────────────────
    if ($org_id > 0) {
        $sql_org = "
            SELECT 
                COALESCE(SUM(A.transac_receivedQty), 0) AS totalReceived,
                COALESCE(SUM(A.transac_issuedQty),  0) AS totalIssued
            FROM prj_store_material_transaction_svp A
            INNER JOIN prj_material B ON A.transac_material = B.id
            LEFT JOIN prj_organisation AS p1 ON A.transac_organisation = p1.id
            WHERE A.transac_stat          = 1
              AND A.transac_material      = " . $material_id . "
              AND A.transac_organisation  = " . $org_id . "
            GROUP BY A.transac_material, A.transac_organisation
        ";

        $res_org = mysqli_query($con, $sql_org);
        if ($res_org && mysqli_num_rows($res_org) > 0) {
            $row_org = mysqli_fetch_assoc($res_org);
            $balance = (float)$row_org['totalReceived'] - (float)$row_org['totalIssued'];
            $response['org_stock'] = $balance;
        } else {
            $response['org_stock'] = '0';
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once('../../config.php');

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->prid)) {

    $response1 = [];
    $id = $data->prid;
    $spid = $data->sp_id;
    $bms_id = $data->bms_id;
    $vndr_id = $data->vndr_id;
    $gdwn_id = $data->gdwn_id;
    $orgn_id = $data->orgn_id;

    // Fetch material IDs from the first and second queries
    $sql_fetchs = mysqli_query($con, "SELECT a.*, a.id as mid 
        FROM prj_requisition x, prj_requisition_bom y, prj_order z, prj_material a 
        WHERE x.req_type='Additional' 
        AND x.unique_id = y.unique_id 
        AND x.sp_id='$spid' 
        AND y.material_name = a.id 
        AND z.project_name='$id' 
        AND x.project_name = z.id 
        GROUP BY a.id");

    $sql12 = mysqli_query($con, "SELECT prj_material.*, prj_material.id AS matid 
        FROM prj_quote_material_vitual_table 
        LEFT JOIN prj_po_order ON prj_quote_material_vitual_table.unique_id = prj_po_order.unique_id 
        LEFT JOIN prj_quotation ON prj_quote_material_vitual_table.unique_id = prj_quotation.unique_id 
        LEFT JOIN prj_material ON prj_quote_material_vitual_table.material_id = prj_material.id 
        WHERE prj_quotation.po_term_type = '2' 
        AND prj_po_order.status = '1' 
        AND prj_po_order.prj_id = '$id' 
        AND FIND_IN_SET('$spid', prj_po_order.sp_id) 
        GROUP BY prj_material.id");

    // Collect material IDs from both queries
    $material_ids = [];
    while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        $material_ids[] = $fetchs->mid;
    }
    while ($fetchs12 = mysqli_fetch_object($sql12)) {
        $material_ids[] = $fetchs12->matid;
    }

    // Fetch material details based on unique material IDs
    $material_ids_str = implode(",", array_unique($material_ids));
    $sql_fetch = mysqli_query($con, "SELECT * FROM prj_material WHERE id IN ($material_ids_str)");
    while ($row = mysqli_fetch_assoc($sql_fetch)) {
        $matid = $row['id'];

        // Fetch stock quantity
        $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance 
                      FROM prj_store_material_transaction_svp 
                      WHERE transac_material = '$matid' AND transac_organisation='$orgn_id' AND transac_store='$gdwn_id' AND transac_stat = 1";
        $childFetchQuery1 = mysqli_query($con, $childSql1);
        $childFetch1 = mysqli_fetch_object($childFetchQuery1);
        $openningBalance = $childFetch1->openingBalance ?? 0;

        // Fetch assigned quantity
        $assgnqty = "SELECT SUM(y.`qty`) as sqt 
                     FROM prj_vendor_assign x, prj_vndr_bms_assign y 
                     WHERE x.`vendor_id` = $vndr_id 
                     AND x.`unique_id` = y.`unique_id` 
                     AND y.`bms` = $bms_id 
                     AND x.`first_stage_aprrove`='1' 
                     AND x.`second_stage_aprrove`='1'";
        $dspq1 = mysqli_query($con, $assgnqty);
        $ftsq1 = mysqli_fetch_assoc($dspq1);
        $ttlrcv12 = $ftsq1['sqt'] ?? 0;
        $rst = $ttlrcv12 * ($row['matqty'] ?? 0);

        // Fetch requested quantity
        $qtn = mysqli_query($con, "SELECT SUM(y.`reqd_qty`) as rqty 
                                   FROM prj_material_rqst x, prj_mtrl_all_rqst y 
                                   WHERE x.`prj_id` = $id 
                                   AND x.`sp_id` = $spid 
                                   AND x.`vndr_id` = $vndr_id 
                                   AND x.`bms` = $bms_id 
                                   AND y.`mat_id` = '$matid' 
                                   AND x.`unique_id` = y.`unique_id`");
        $ftcn = mysqli_fetch_object($qtn);
        $rqst_qty = $ftcn->rqty ?? 0;
        $pend_qty = $rst - $rqst_qty;

        // Fetch received quantity
        $qtnqry = "SELECT SUM(y.`issued_qty`) as alqty 
                   FROM prj_mtrl_issue x, prj_mtrl_issue_details y 
                   WHERE x.`prj_id` = $id 
                   AND x.`sp_id` = $spid 
                   AND x.`vndr_nm` = $vndr_id 
                   AND x.`bms_id` = $bms_id 
                   AND y.`matid` = '$matid' 
                   AND x.`unique_id` = y.`unique_id`";
        $qtn1 = mysqli_query($con, $qtnqry);
        $ftcn1 = mysqli_fetch_object($qtn1);
        $rcv_qty = $ftcn1->alqty ?? null;

        // Fetch consumed quantity
        $qtn2qry = "SELECT (SUM(y.`used_quantity`) + SUM(y.`quantity_dmg`) + SUM(y.`theft_qty`)) as tlt 
                    FROM prj_dpr_subwork x, prj_dpr_material y 
                    WHERE x.`project_name` = $id 
                    AND x.`sub_prj_id` = $spid 
                    AND x.`unique_id` = y.`unique_id` 
                    AND y.`sub_work` = $bms_id 
                    AND y.`material_name` = '$matid'";
        $qtn2 = mysqli_query($con, $qtn2qry);
        $ftcn2 = mysqli_fetch_object($qtn2);
        $cnsm_qty = $ftcn2->tlt ?? null;

        $response1[] = [
            "material_name" => $row['material_name'],
            "uom" => $row['uom'],
            "matqty" => $row['matqty'],
            "id" => $row['id'],
            "stck_qty" => $openningBalance,
            "assgn_qty" => $rst,
            "rqst_qty" => $rqst_qty,
            "pending_qty" => $pend_qty,
            "rcv_qty" => $rcv_qty,
            "cnsm_qty" => $cnsm_qty,
        ];
    }

    $result = [
        "status" => "200",
        "message" => "Credential Matched.",
        "matdetails_list" => $response1,
    ];
} else {
    $result = [
        "status" => "400",
        "message" => "Data is incomplete.",
    ];
}

echo json_encode($result);
?>

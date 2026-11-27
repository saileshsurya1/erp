<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once('../../config.php');

$data = json_decode(file_get_contents("php://input"));

function fieldOk($val) {
    return isset($val) && $val !== '';
}

if (fieldOk($data->req ?? null) && fieldOk($data->orgn_id ?? null) && fieldOk($data->gdn_id ?? null)) {

    $req_id         = mysqli_real_escape_string($con, $data->req);
    $orgn_id        = mysqli_real_escape_string($con, $data->orgn_id);
    $godown         = mysqli_real_escape_string($con, $data->gdn_id);
    $fromprj_id     = fieldOk($data->fromprj_id ?? null) ? mysqli_real_escape_string($con, $data->fromprj_id) : '';
    $fromsubprj_id  = fieldOk($data->fromsubprj_id ?? null) ? mysqli_real_escape_string($con, $data->fromsubprj_id) : '';

    $sql_fetchs = mysqli_query($con, "
        SELECT x.`reqd_qty`, y.`material_name`, y.`uom`, y.`id`
        FROM `prj_mtrl_all_rqst` x
        INNER JOIN `prj_material` y ON x.`mat_id` = y.`id`
        INNER JOIN `prj_material_rqst` z ON z.`unique_id` = x.`unique_id`
        WHERE z.`req_no` = '$req_id'
        ORDER BY y.`material_name` ASC
    ");

    $i = 0;
    $resultset = array();

    while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

        // Stock in godown (filtered by org, store, project, sub-project)
        $childSql1 = "
            SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance
            FROM prj_store_material_transaction_svp
            WHERE transac_material = '".$fetchs->id."'
              AND transac_organisation = '$orgn_id'
              AND transac_store = '$godown'
              AND transac_project = '$fromprj_id'
              AND transac_subProject = '$fromsubprj_id'
              AND transac_stat = 1
        ";
        $childFetchQuery1 = mysqli_query($con, $childSql1);
        $childFetch1 = mysqli_fetch_object($childFetchQuery1);
        $openningBalance = ($childFetch1 && $childFetch1->openingBalance != '') ? $childFetch1->openingBalance : 0;

        // Already issued qty
        $qry_isu = mysqli_query($con, "
            SELECT SUM(y.`issued_qty`) as isdqt
            FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y
            WHERE x.`godown` = '$godown'
              AND x.`unique_id` = y.`unique_id`
              AND y.`matid` = '".$fetchs->id."'
              AND y.`reqno` = '$req_id'
              AND x.`first_stage_aprrove` != '3'
        ");
        $ftc_isu = mysqli_fetch_object($qry_isu);
        $alreadyIssued = (isset($ftc_isu->isdqt) && $ftc_isu->isdqt != '') ? $ftc_isu->isdqt : 0;

        // Pending qty
        $reqdQty  = $fetchs->reqd_qty ?: 0;
        $blnc_qty = $reqdQty - $alreadyIssued;

        $resultset[$i]['mat_id']    = $fetchs->id;
        $resultset[$i]['mat_name']  = $fetchs->material_name;
        $resultset[$i]['uom']       = $fetchs->uom;
        $resultset[$i]['stock']     = $openningBalance;
        $resultset[$i]['reqrd']     = $reqdQty;
        $resultset[$i]['assigned']  = $alreadyIssued;
        $resultset[$i]['pending']   = $blnc_qty;

        $i++;
    }

    $result['status']    = "200";
    $result['message']   = "Data fetched successfully.";
    $result['resultset'] = $resultset;

} else {
    $result['status']  = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);
?>
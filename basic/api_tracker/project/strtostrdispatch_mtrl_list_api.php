<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once('../../config.php');

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->user_id) && !empty($data->id)) {

    $user_id  = $data->user_id;
    $reqNo    = $data->id;
    $prj_id   = !empty($data->prj_id)    ? $data->prj_id    : '';
    $sp_id    = !empty($data->subprj_id) ? $data->subprj_id : '';
    $orgn_id  = !empty($data->orgn_id)   ? $data->orgn_id   : '';
    $to_store = !empty($data->to_store)  ? $data->to_store  : '';

    $mtrl_response = array();

    $sql1 = "SELECT * FROM mstr_emp WHERE id ='$user_id'";
    $result5 = mysqli_query($con, $sql1);
    $count1 = mysqli_num_rows($result5);

    if ($count1 > 0) {

        $sql1req = "SELECT * FROM prj_str_dispatch_req_svp WHERE dispatchReq_id = '$reqNo'";
        $res1req = mysqli_query($con, $sql1req);
        $row1req = mysqli_fetch_assoc($res1req);

        if ($row1req) {

            $sql2 = "SELECT prj_str_dispatch_req_mtrl_svp.*, prj_material.material_name 
                    FROM prj_str_dispatch_req_mtrl_svp
                    INNER JOIN prj_material 
                    ON prj_str_dispatch_req_mtrl_svp.dispatchReqMtrl_mtrl = prj_material.id
                    WHERE dispatchReqMtrl_reqNo = '$reqNo'";

            $res2 = mysqli_query($con, $sql2);
            $i = 0;

            while ($row2 = mysqli_fetch_assoc($res2)) {
                $i++;

                $sqlSum = "SELECT SUM(dispatchIssueMtrl_qty) as DeliveredQty 
                        FROM prj_str_dispatch_issue_mtrl_svp 
                        WHERE dispatchIssueMtrl_reqMtrlTbl = '".$row2['dispatchReqMtrl_id']."' 
                        AND dispatchIssueMtrl_stat = 1";
                $resSum = mysqli_query($con, $sqlSum);
                $rowSum = mysqli_fetch_assoc($resSum);
                $deliveredQty = $rowSum['DeliveredQty'] ? $rowSum['DeliveredQty'] : 0;

                $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance 
                            FROM prj_store_material_transaction_svp 
                            WHERE transac_material = '".$row2['dispatchReqMtrl_mtrl']."' 
                            AND transac_organisation = '".$orgn_id."' 
                            AND transac_project = '".$prj_id."'
                            AND transac_store = '".$to_store."' 
                            AND transac_stat = 1";

                if (!empty($sp_id)) {
                    $childSql1 .= " AND transac_subProject = '".$sp_id."'";
                }

                $childFetchQuery1 = mysqli_query($con, $childSql1);
                $childFetch1 = mysqli_fetch_assoc($childFetchQuery1);
                $openingBalance = $childFetch1['openingBalance'] ? $childFetch1['openingBalance'] : 0;

                $pendingQty = $row2['dispatchReqMtrl_qty'] - $deliveredQty;

                if ($pendingQty < $openingBalance) {
                    $max = $pendingQty;
                } else {
                    $max = $openingBalance;
                }

                $row_result = array();
                $row_result['material_id'] = $row2['dispatchReqMtrl_id'];
                $row_result['material_name']      = $row2['material_name'];
                $row_result['openingBalance']       = $openingBalance;
                $row_result['dispatchReqMtrl_qty']       = $row2['dispatchReqMtrl_qty'];
                $row_result['DeliveredQty']       = $deliveredQty;
                $row_result['pendingQty']         = $pendingQty;

                array_push($mtrl_response, $row_result);
            }

            http_response_code(200);
            $result = array();
            $result['status']   = "200";
            $result['mtrlDtls'] = $mtrl_response;
            $result['message']  = "Credential Matched.";

        } else {
            http_response_code(404);
            $result = array();
            $result['status']  = "404";
            $result['message'] = "Request No not found.";
        }

    } else {
        http_response_code(401);
        $result = array();
        $result['status']  = "401";
        $result['message'] = "Credential mis Matched.";
    }

} else {
    $result = array();
    $result['status']  = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);
?>
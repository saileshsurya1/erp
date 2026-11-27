<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../functions.php');
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->return_id)){    

    $return_id = $data->return_id;
    $auth      = $data->auth; 

    $sql = "SELECT x.*,y.organisation,z.vendor_name,a.inventory_name,b.fullname,p.pname,s.spname,sb.sub_bms FROM `prj_mtrl_rtrn_gdwn` x INNER JOIN prj_organisation y  ON y.id = x.orgn_id INNER JOIN prj_vendor z ON z.id = x.vndr_id INNER JOIN prj_inventory a ON a.id = x.godown_id INNER JOIN mstr_emp b ON b.id = x.rspn_by_id INNER JOIN prj_project p ON p.id = x.prj_id INNER JOIN prj_subproject s ON s.id = x.sp_id INNER JOIN prj_sub_bms sb ON sb.id = x.bms WHERE x.id = '$return_id'";
     
    $resultSet = mysqli_query($con, $sql);
    $results1  = mysqli_fetch_all($resultSet, MYSQLI_ASSOC);

    $bms_id    = $results1[0]['bms']       ?? '';
    $prj_id    = $results1[0]['prj_id']    ?? '';
    $sp_id     = $results1[0]['sp_id']     ?? '';
    $vndr_id   = $results1[0]['vndr_id']   ?? '';
    $orgn_id   = $results1[0]['orgn_id']   ?? '';
    $unique_id = $results1[0]['unique_id'] ?? '';

    $sql = "SELECT y.*,z.material_name FROM `prj_mtrl_rtrn_gdwn` x INNER JOIN `prj_mtrl_rtrn_gdwn_dtl` y ON x.unique_id = y.unique_id INNER JOIN `prj_material` z ON y.mat_id = z.id WHERE x.id = '$return_id'";
     
    $resultSet = mysqli_query($con, $sql);
    $results2  = mysqli_fetch_all($resultSet, MYSQLI_ASSOC);

    $sql = "SELECT 
            m.id            AS mat_id,
            m.material_name AS material_name,
            m.uom           AS uom,
            COALESCE((
                SELECT (SUM(t.transac_receivedQty) - SUM(t.transac_issuedQty))
                FROM prj_vendor_material_transaction_svp t
                WHERE t.transac_material     = m.id
                AND   t.transac_organisation = '$orgn_id'
                AND   t.transac_store        = '$vndr_id'
                AND   t.transac_BMS          = '$bms_id'
                AND   t.transac_stat         = 1
            ), 0) AS current_vendor_stock,
            COALESCE(d.returned_qty, 0) AS returned_qty,
            COALESCE((
                SELECT (SUM(t.transac_receivedQty) - SUM(t.transac_issuedQty))
                FROM prj_vendor_material_transaction_svp t
                WHERE t.transac_material     = m.id
                AND   t.transac_organisation = '$orgn_id'
                AND   t.transac_store        = '$vndr_id'
                AND   t.transac_BMS          = '$bms_id'
                AND   t.transac_stat         = 1
            ), 0) + COALESCE(d.returned_qty, 0) AS stock_in_hand
        FROM prj_material m
        INNER JOIN prj_material_info mi ON mi.material_name = m.id
        INNER JOIN prj_order o          ON o.id             = mi.project_id
        LEFT  JOIN prj_mtrl_rtrn_gdwn_dtl d 
                   ON  d.mat_id    = m.id 
                   AND d.unique_id = '$unique_id'
        WHERE o.project_name  = '$prj_id'
        AND   mi.sub_id       = '$sp_id'
        AND   mi.sub_work_new = '$bms_id'";

    $resultSet = mysqli_query($con, $sql);
    $results3  = mysqli_fetch_all($resultSet, MYSQLI_ASSOC);

    $result['status']       = "200";
    $result['message']      = "Credential Matched.";
    $result['records']      = $results1;  
    $result['materials']    = $results2;     
    $result['allMaterials'] = $results3;      

} else {      
    $result['status']       = "400";
    $result['message']      = "Data is incomplete.";
    $result['records']      = '';
    $result['materials']    = '';
    $result['allMaterials'] = '';
}

echo json_encode($result);
?>
<?php
require_once('index.php');
session_start();

$response = [];

$sessionid = $input_files->emp_id;
$id = $input_files->id;

$edit_data = mysqli_query($con, "SELECT x.*,y.aset_id,y.feild_name,z.req_id,z.message as zmsg 
FROM aset_req_details x,aset_feild_entry_maintain y,aset_req_msg z 
WHERE x.id = y.aset_id AND x.id = z.req_id AND x.id = '$id'");

$edit_value = mysqli_fetch_object($edit_data);

// Asset assignment
/*$assets = [];
 $pq = "SELECT DISTINCT x.asset_no, y.description 
FROM aset_stock_assaignment x 
JOIN aset_stock_entry y ON x.asset_no = y.auto_serial 
JOIN aset_item_creation z ON y.item_name = z.id 
WHERE x.assaign_to = '$sessionid' AND x.rcvry_sts=1";

$pfq = mysqli_query($con, $pq);

while ($pgq = mysqli_fetch_object($pfq)) {
    $assets[] = [
        "asset_no" => $pgq->asset_no,
        "description" => $pgq->description
    ];
}*/

//Admin asset details
/*$adminID = array("2", "74", "316", "215", "1", "55", "330", "987");
 if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) {
    $admin_data = mysqli_query($con, "SELECT  y.*,y.id as yid,z.name FROM aset_stock_entry y,aset_item_creation z WHERE  y.item_name = z.id AND y.asset_type = 'Admin'  AND y.status = '1'");
    if (mysqli_num_rows($admin_data) > 0) {
       while ($admin_assign = mysqli_fetch_object($admin_data)) {
          
          $assets[] = [
        "asset_no" => $admin_assign->auto_serial,
        "description" => $pgq->description
    ];
       }
    }
 }*/
// Serial & purchase info
$duery = mysqli_query($con, "SELECT * FROM aset_stock_entry WHERE auto_serial = '$edit_value->asset_id'");
$ftch_aset_no = mysqli_fetch_object($duery);

// Other details
$query = mysqli_query($con, "SELECT x.req_by,o.organisation,p.pname,sp.spname 
FROM aset_req_details x 
LEFT JOIN prj_organisation o ON x.organization = o.id 
LEFT JOIN prj_project p ON x.project = p.id 
LEFT JOIN prj_subproject sp ON x.sub_project = sp.id 
WHERE x.req_by = '$sessionid' AND x.id ='$id'");

$fetch_query = mysqli_fetch_object($query);

// Maintenance fields
$maintenance = [];
$vet = mysqli_query($con, "SELECT * FROM aset_feild_entry_maintain WHERE aset_id = '$id'");

while ($ftch = mysqli_fetch_object($vet)) {
    $maintenance[] = [
        "field_name" => $ftch->feild_name,
        "amount" => $ftch->amount
    ];
}
//asset description
$ftchasstdesc = mysqli_query($con,"SELECT y.description FROM aset_stock_entry y,aset_item_creation z WHERE y.item_name = z.id AND y.auto_serial = '$edit_value->asset_id' AND y.status = '1'");
$ftchasstdescrs = mysqli_fetch_object($ftchasstdesc);
// Final response
$response = [
    "request_id" => $id,
    "asset_id" => $edit_value->asset_id,
    "asset_name" =>$ftchasstdescrs->description,
    "total_amount" => $edit_value->total_amount,
    "message" => $edit_value->zmsg,
    "serial_no" => $ftch_aset_no->serial_no,
    "purchase_date" => date('d-m-Y', strtotime($ftch_aset_no->date_purchase)),
    "warranty" => $ftch_aset_no->warrenty,
    "organisation" => $fetch_query->organisation,
    "project" => $fetch_query->pname,
    "sub_project" => $fetch_query->spname,
    "maintenance" => $maintenance
];

// Output JSON
//header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT);
?>
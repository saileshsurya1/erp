<?php
include('../../config.php');

$gst_no    = $_POST['gst_no'];
$bill_type = $_POST['bill_type'];

$joinTable = "";
$nameField = "";

if ($bill_type == 1) {
    $joinTable = "prj_supplier s";
    $nameField = "s.supplier_name";
    $joinCond  = "r.party_id = s.id";
} 
elseif ($bill_type == 2) {
    $joinTable = "prj_vendor v";
    $nameField = "v.vendor_name";
    $joinCond  = "r.party_id = v.id";
} 
elseif ($bill_type == 3) {
    $joinTable = "prj_transport t";
    $nameField = "t.transport_name";
    $joinCond  = "r.party_id = t.id";
}

//  Final Query
$query = "SELECT r.party_id, $nameField AS party_name
    FROM fin_invoice_gst_report r
    LEFT JOIN $joinTable ON $joinCond
    WHERE r.party_gst = '$gst_no'
    AND r.parent_type = '$bill_type'";

$result = mysqli_query($con, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
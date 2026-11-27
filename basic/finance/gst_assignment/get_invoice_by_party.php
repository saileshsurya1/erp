<?php
include('../../config.php');

$gst_no    = mysqli_real_escape_string($con, $_POST['gst_no']);
$bill_type = (int) $_POST['bill_type'];
$party_id  = (int) $_POST['party_id'];

//  echo"SELECT invoice_number,party_org,party_prj,party_subprj
//     FROM fin_invoice_gst_report
//     WHERE party_gst = '$gst_no'
//     AND parent_type = '$bill_type'
//     AND party_id = '$party_id'";exit();

$query = "SELECT invoice_number,party_org,party_prj,party_subprj
    FROM fin_invoice_gst_report
    WHERE party_gst = '$gst_no'
    AND parent_type = '$bill_type'
    AND party_id = '$party_id'
";

$result = mysqli_query($con, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
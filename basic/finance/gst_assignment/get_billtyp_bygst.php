<?php
require_once('../../config.php');

$gst_no = $_POST['gst_no'];

$query = "SELECT DISTINCT parent_type AS bill_type 
          FROM fin_invoice_gst_report 
          WHERE party_gst = '$gst_no'";

$result = mysqli_query($con, $query);

$bill_types = [];

while($row = mysqli_fetch_assoc($result)){
    $bill_types[] = $row['bill_type'];
}

echo json_encode([
    'bill_type' => $bill_types
]);
?>
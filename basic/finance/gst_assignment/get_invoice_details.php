<?php
include('../../config.php');

$gst_no         = $_POST['gst_no'];
$bill_type      = $_POST['bill_type'];
$party_id       = $_POST['party_id'];
$invoice_number = $_POST['invoice_number'];

$query = "SELECT  invoice_date,invoice_value,place_of_supply,taxable_value,igst,cgst,sgst,cess
    FROM fin_invoice_gst_report
    WHERE TRIM(party_gst) = TRIM('$gst_no')
    AND parent_type = '$bill_type'
    AND party_id = '$party_id'
    AND invoice_number = '$invoice_number'";

$result = mysqli_query($con, $query);
$data = mysqli_fetch_assoc($result);

echo json_encode($data);
?>
<?php
include('../../config.php');

$parent_type = $_POST['parent_type'];
$party_id = $_POST['party_id'];


$sql = "SELECT 
            party_gst,
            invoice_type,
            invoice_date,
            invoice_number,
            invoice_value,
            place_of_supply,
            taxable_value,
            igst,
            cgst,
            sgst,
            cess
        FROM fin_invoice_gst_report
        WHERE parent_type = '$parent_type'
        AND party_id = '$party_id'";

$result = mysqli_query($con, $sql);

if (!$result) {
    echo json_encode([
        "error" => mysqli_error($conn),
        "sql" => $sql
    ]);
    exit();
}

$data = mysqli_fetch_assoc($result);

echo json_encode($data);
?>
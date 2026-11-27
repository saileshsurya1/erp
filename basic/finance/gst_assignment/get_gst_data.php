<?php
require_once('../../config.php');

if(isset($_POST['gstexcel_id'])){
    $gstexcel_id = (int)$_POST['gstexcel_id'];


    $sql = "SELECT *
            FROM fin_gst_inout_bulkupl
            WHERE id = '$gstexcel_id'";

    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($res);

    echo json_encode([
        'gstin' => $row['gstin_of_supplier'],
        'trade_name' => $row['trade_legal_name'],
         'invoice_type' => $row['invoice_type'],
         'invoice_date' => $row['invoice_date'],
         'invoice_number' => $row['invoice_number'],
         'invoice_value' => $row['invoice_value'],
         'place_of_supply' => $row['place_of_supply'],
         'reverse_charge' => $row['reverse_charge'],
         'taxable_value' => $row['taxable_value'],
         'igst' => $row['igst'],
         'cgst' => $row['cgst'],
         'sgst' => $row['sgst'],
         'cess' => $row['cess'],
         'return_period' => $row['return_period']
    ]);
}
?>
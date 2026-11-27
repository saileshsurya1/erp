<?php
require_once('../../config.php');

if(isset($_POST['gstin']) && isset($_POST['gstexcel_id'])){

    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $gstexcel_id = (int)$_POST['gstexcel_id'];

    // GST Upload Data
    $gst_sql = "SELECT *
                FROM fin_gst_inout_bulkupl
                WHERE id = '$gstexcel_id'
                AND gstin_of_supplier = '$gstin'
                LIMIT 1";

    $gst_res = mysqli_query($con, $gst_sql);
    $gst_row = mysqli_fetch_assoc($gst_res);

    // ERP Data
    $erp_sql = "SELECT *
                FROM fin_invoice_gst_report
                WHERE party_gst = '$gstin'
                LIMIT 1";

    $erp_res = mysqli_query($con, $erp_sql);
    $erp_row = mysqli_fetch_assoc($erp_res);

    echo json_encode([
        'gst_query' => $gst_sql,
        'erp_query' => $erp_sql,
        'gst_data'  => $gst_row,
        'erp_data'  => $erp_row
    ]);
}
?>
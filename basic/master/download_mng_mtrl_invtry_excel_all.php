<?php
    require_once('../auth.php'); 
    require_once('../config.php');
    include_once('../approvalmatrixfunction.php');

    $sessionid = $_SESSION['ERP_SESS_ID'];

    $filename = 'Manage Stock Entry.csv';
    $file = fopen($filename, 'w');
    if (!$file) {
        die("Unable to open file for writing.");
    }
    $column_headers = array("Sl.No.", "Transaction Date", "Project Name", "Sub Project", "Organisation Name", "Godown Name", "Material Name", "UOM", "Quantity", "Rate/Unit", "GST", "Created By", "Created At", "Transaction Reference No", "Transaction Category");
    fputcsv($file, $column_headers);
    $query = $_POST['query'];
    $result = mysqli_query($con, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($con)); // Check if query is failing
    }

    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {
        echo "No records found!";
    }

    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $trsn_dt = $fetch->transac_date;
        $trsn_dts = date("d-m-Y", strtotime($trsn_dt));
        $crt_dt = $fetch->transac_createdAt;
        $crt_dts = date('d-m-Y H:i:s', strtotime($crt_dt));
        $emp_host = $fetch->transac_createdBy;
        $emp_name = getAllemployeedetails($con, $emp_host);

        $data = array($i, $trsn_dts, $fetch->pname, $fetch->spname, $fetch->organisation, $fetch->inventory_name, $fetch->material_name, $fetch->uom, $fetch->transac_receivedQty, $fetch->openingStock_rate, $fetch->openingStock_gst, $emp_name, $crt_dts, $fetch->transac_refNo, $fetch->transac_category);
        fputcsv($file, $data);
        $i++;
    }
    fclose($file);

    // Send headers for file download
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");

    readfile($filename);
    unlink($filename); // Delete the file after download
    exit();
?>
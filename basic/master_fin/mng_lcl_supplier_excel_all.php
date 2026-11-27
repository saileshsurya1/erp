<?php
require_once('../config.php');

$filename = "manage_local_supplier.csv";
$file = fopen($filename, 'w');
$column_headers = array(
    "Sl.No.", "Supplier Name", "Supplier Type", "Company Name", "Supplier Email", "Work Phone", "Mobile Number",
    "Designation", "Department", "Website", "GST Treatment", "Supply Place", "Tax Preference", "GSTIN / UIN",
    "PAN", "Billing Attention", "Billing Country", "Billing Address",
    "Billing City", "Billing State", "Billing Zip", "Billing Phone",  "Shipping Attention",
    "Shipping Country", "Shipping Address", "Shipping City", "Shipping State", "Shipping Zip Code", "Shipping Phone",
    "Created By", "Created On", "Approval Status"
);
fputcsv($file, $column_headers);
$tabid = $_GET['id'];

if (isset($_GET['lname'])) { // For Search
    $suplrnm = mysqli_real_escape_string($con, $_GET['lname']); // Prevent SQL-Injection
    $query = "SELECT f.*, s.sname AS supplyplace, m.fullname AS created_by,
              s1.sname AS billing_state, s2.sname AS shipping_state
              FROM `fin_local_supplier` f
              LEFT JOIN `prj_state` s ON f.supplyplace = s.id
              LEFT JOIN `mstr_emp` m ON f.created_by = m.id
              LEFT JOIN `prj_state` s1 ON f.bilstate = s1.id
              LEFT JOIN `prj_state` s2 ON f.shpstate = s2.id
              WHERE f.`prmcontnm` LIKE '%$suplrnm%' AND f.`status`='1' AND (f.`isapprove`='$tabid' OR f.`isapprove`='3')";
} else { // For Normal
    $query = "SELECT f.*, s.sname AS supplyplace, m.fullname AS created_by,
              s1.sname AS billing_state, s2.sname AS shipping_state
              FROM `fin_local_supplier` f
              LEFT JOIN `prj_state` s ON f.supplyplace = s.id
              LEFT JOIN `mstr_emp` m ON f.created_by = m.id
              LEFT JOIN `prj_state` s1 ON f.bilstate = s1.id
              LEFT JOIN `prj_state` s2 ON f.shpstate = s2.id
              WHERE f.`status`='1'";

    if ($tabid != '10') {
        $query .= " AND (f.`isapprove`='$tabid' OR f.`isapprove`='3')";
    }

    $query .= " ORDER BY f.`id` DESC";
}

$result = mysqli_query($con, $query);
$total_results = mysqli_num_rows($result);

if ($total_results == 0) {
    $Error_message = "NO RECORDS FOUND.";
} else {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $approval_status = ($fetch->isapprove == '1') ? 'Approved' : (($fetch->isapprove == '3') ? 'Rejected' : 'Pending');
        $data = array(
            $i, $fetch->prmcontnm, $fetch->suplrtyp, $fetch->companynm, $fetch->cusmail, $fetch->workph, $fetch->mobileno, $fetch->dsgntn,
            $fetch->dprtmnt, $fetch->website, $fetch->gsttreat, $fetch->supplyplace, $fetch->taxprefer, $fetch->gstin, $fetch->pan, $fetch->bilattn,
            $fetch->bilcntry, $fetch->biladd, $fetch->bilcity, $fetch->billing_state, $fetch->bilzip, $fetch->bilphone, $fetch->shpattn,
            $fetch->shpcntry, $fetch->shpadd, $fetch->shpcity, $fetch->shipping_state, $fetch->shpzip, $fetch->shpphone, $fetch->created_by, $fetch->created_on, $approval_status
        );
        fputcsv($file, $data);
        $i++;
    }
}

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// Deleting the file
unlink($filename);
exit();
?>

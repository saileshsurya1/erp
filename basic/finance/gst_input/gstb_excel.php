<?php 
ob_start();

$filename = "GSTR2B_Excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php');

// Check database connection
if (!$con) {
    die("Database connection failed");
}
ob_clean();

$output = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';

    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
    
    $lineData = ["SL.NO","GSTIN Of Supplier","Trade/Legal Name","Invoice Number","Invoice Type","Invoice Date","Invoice Value(₹)","Place Of Supply","Supply Attract Reverse Charge","Taxable Value(₹)","Integrated Tax(₹)","Central Tax(₹)","State/UT Tax(₹)","Cess","GSTR-1/1A/IFF/GSTR-5 Period","GSTR-1/1A/IFF/GSTR-5 FilingDate","ITC Availability","Reason","Applicable % Of Tax Rate","Source","IRN","IRN Date","Matching","Created By","Created On"];
    
    fputcsv($output, $lineData);

    ////////////////////////////


    $i = 1;
   
    while ($fetch = mysqli_fetch_object($result)) {

        $gstin_of_supplier = $fetch->gstin_of_supplier ?: 'NA';
        $trade_legal_name  = $fetch->trade_legal_name ?: 'NA';
        $invoice_number    = $fetch->invoice_number ?: 'NA';
        $invoice_type      = $fetch->invoice_type ?: 'NA';
        $invoice_value     = $fetch->invoice_value ?: 'NA';
        $place_of_supply   = $fetch->place_of_supply ?: 'NA';
        $reverse_charge    = $fetch->reverse_charge ?: 'NA';
        $taxable_value     = $fetch->taxable_value ?: 'NA';
        $igst              = $fetch->igst ?: 'NA';
        $cgst              = $fetch->cgst ?: 'NA';  
        $sgst              = $fetch->sgst ?: 'NA';
        $cess              = $fetch->cess ?: 'NA'; 
        $return_period     = $fetch->return_period ?: 'NA';
        $itc_availability  = $fetch->itc_availability ?: 'NA';
        $reason            = $fetch->reason ?: 'NA';
        $tax_rate          = $fetch->tax_rate ?: 'NA';  
        $source            = $fetch->source ?: 'NA';
        $irn               = $fetch->irn ?: 'NA'; 
        $match_status      = $fetch->match_status ?: 'NA';

        $createdby    = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
        $created_on   = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
        $filing_date  = (!empty($fetch->filing_date) && $fetch->filing_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->filing_date)) : '0000-00-00';
        $invoice_date = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->invoice_date)) : '0000-00-00';
        $irn_date     = (!empty($fetch->irn_date) && $fetch->irn_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->irn_date)) : '0000-00-00';
                               
        //====================================
            
        $slno = $i++;
        $lineData = [$slno, $gstin_of_supplier, $trade_legal_name, $invoice_number, $invoice_type, $invoice_date, $invoice_value, $place_of_supply, $reverse_charge, $taxable_value, $igst, $cgst, $sgst, $cess, $return_period, $filing_date, $itc_availability, $reason, $tax_rate, $source, $irn, $irn_date, $match_status, $createdby, $created_on]; 
        fputcsv($output, $lineData);
            
    }

    if (mysqli_num_rows($result) == 0) {
        error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
?>
<?php 
ob_start();

$filename = "Erpgst_All_Excel.csv";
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
    
    $lineData = ["SL.NO","Name Of The Party","Party Gst No","Party Type","Organisation", "State", "Organisation Gst No", "Invoice No","Invoice Date","Invoice Amount","Basic","GST","Integrated Tax(₹)","Central Tax(₹)","State/UT Tax(₹)","Cess","GSTR-1/1A/IFF/GSTR-5 Filing Date","Matching", "Created By", "Created On"];
    
    fputcsv($output, $lineData);

    ////////////////////////////


    $i = 1;
   
    while ($fetch = mysqli_fetch_object($result)) {

        $party_name       = $fetch->party_name ?: 'NA';
        $organisation     = $fetch->organisation ?: 'NA';
        $pname            = $fetch->pname ?: 'NA';
        $spname           = $fetch->spname ?: 'NA';
        $sname            = $fetch->sname ?: 'NA';
        $party_gst        = $fetch->party_gst ?: 'NA';
        $parent_type      = $fetch->parent_type ?: 'NA';
        $invoice_number   = $fetch->invoice_number ?: 'NA';
        $invoice_value    = $fetch->invoice_value ?: 'NA';
        $basic            = $fetch->basic ?: 'NA';
        $gst              = $fetch->gst ?: 'NA';
        $igst              = $fetch->igst ?: 'NA';
        $cgst              = $fetch->cgst ?: 'NA';  
        $sgst              = $fetch->sgst ?: 'NA';
        $cess              = $fetch->cess ?: 'NA';  
        $match_status     = $fetch->match_status ?: 'NA';
        $created_by_id    = $fetch->created_by ?: 'NA';
        $org_gst          = $fetch->org_gst ?: 'NA'; 
        $createdby        = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
        $gstr_filing_date = (!empty($fetch->gstr_filing_date) && $fetch->gstr_filing_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->gstr_filing_date)) : '0000-00-00';
        $invoice_date     = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->invoice_date)) : '0000-00-00';
        $created_on       = (!empty($fetch->created_date) && $fetch->created_date != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_date)) : '0000-00-00';

        
        $parent_typename = 'NA';
        if ($fetch->parent_type == 1) {
            $parent_typename = 'Supplier';
        } elseif ($fetch->parent_type == 2) {
            $parent_typename = 'Vendor';
        } elseif ($fetch->parent_type == 3) {
            $parent_typename = 'Transport';
        }
        //====================================
            
        $slno = $i++;
        $lineData = [$slno, $party_name, $party_gst, $parent_typename, $organisation, $sname, $org_gst, $invoice_number, $invoice_date, $invoice_value, $basic, $gst,$igst,$cgst,$sgst,$cess, $gstr_filing_date, $match_status, $createdby, $created_on];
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
<?php
// Santosh 14/07/2025
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'mngopenbal_all_excel.csv';

$file = fopen($filename, 'w');
fputcsv($file, ["Request Details :"]);
$column_headers = ["Payment Request No", "Oraganisation", "Project", "Sub Project", "Type / Head", "Head Name", "Amount Type", "Request Amount", "Request By", "Created On","Status" , "Requested Amount (as per Indian currency )"];
fputcsv($file, $column_headers);

$query = $_POST['query'];
$history_query = $_POST['history_query'];

$statement = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history_query);

$row = mysqli_fetch_object($statement);
if ($row > 0) {
    $row_data = array();
    $opnbalfor = $row->opnbalfor;
    $seltypname = $row->seltypname;
    if ($seltypname == -1) $head_name = 'N/A';
    $amt_type = $row->amt_type;
    $opnbalamt = $row->opnbalamt;
    $created_by = $row->fullname;
    $org_name = $row->organisation;
    $subtypenm = $row->subtypenm;
    $pname = $row->pname;
    $spname = $row->spname;
    $req_no = $row->req_no;
    $created_on = $row->created_on;

    $table = 'fin_opening_balance_history';
    $fieldname = 'parent_id';
    $refid = $row->id;
    $getfield = "remark";
    $statuscol = 'status';
    /* function to get status */
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    if ($opnbalfor == 1 || $opnbalfor == 73) { //Supplier
        $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$seltypname'");
        $fchsplr = mysqli_fetch_object($gtsplrqr);
        $head_name = $fchsplr->supplier_name;
    } else if ($opnbalfor == 2) { //Vendor
        $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$seltypname'");
        $fchvndr = mysqli_fetch_object($gtvndrqr);
        $head_name = $fchvndr->vendor_name;
    } else if ($opnbalfor == 3) { //Transporter
        $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$seltypname'");
        $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
        $head_name .= $fchtrnsprt->transport_name;
    } else if ($opnbalfor == 38 || $opnbalfor == 65 || $opnbalfor == 66 || $opnbalfor == 67 || $opnbalfor == 78) { //EMployee
        $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$seltypname'");
        $fchemp = mysqli_fetch_object($gtemp);
        $head_name .= $fchemp->fullname;
    } else if ($opnbalfor == 11) { //Manufacture Debtors
        $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$seltypname'");
        $fchbtr = mysqli_fetch_object($gtdbtr);
        $head_name .= $fchbtr->companynm;
    } else if ($opnbalfor == 10) { //GST
        $gtgst = mysqli_query($con, "SELECT `gstslab`,`iotyp` FROM `fin_gst_slab` WHERE `id`='$seltypname'");
        $fchgst = mysqli_fetch_object($gtgst);
        $head_name .= $fchgst->gstslab . " ($fchgst->iotyp)";
    }
    $words = convertToIndianCurrency(abs($opnbalamt));
    $words = ucwords($words);
    $row_data[] = $req_no;
    $row_data[] = $org_name;
    $row_data[] = $pname;
    $row_data[] = $spname;
    $row_data[] = $subtypenm;
    $row_data[] = $head_name;
    $row_data[] = $amt_type;
    $row_data[] = $opnbalamt;
    $row_data[] = $created_by;
    $row_data[] = $created_on;
    $row_data[] = $status;
    $row_data[] = $words;
    fputcsv($file, $row_data);
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}
fputcsv($file, [""]);
fputcsv($file, ["Status Details :"]);
$column_headers = ["Sl.NO", "Status", "Action By", "Message", "Trail Date and Time", "IP Address"];
fputcsv($file, $column_headers);

if (mysqli_num_rows($history_statement) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_object($history_statement)) {
        $row_data = array();
        $apv_query = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id ='$row->approved_by'");
        $approved_by = mysqli_fetch_assoc($apv_query);
        
        $row_data[] = $i;
        $row_data[] = $row->remark;
        $row_data[] = htmlspecialchars($approved_by['fullname']);
        $row_data[] = $row->message;
        $row_data[] = $row->created_on;
        $row_data[] = $row->ip_address;
        fputcsv($file, $row_data);
        $i++;
    }
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();

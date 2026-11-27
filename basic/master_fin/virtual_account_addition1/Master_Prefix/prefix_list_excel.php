<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include('../functions.php');

$sessionid         = $_SESSION['ERP_SESS_ID'];
$filename          = 'Virtual_Prefix.csv';

// ====================================================
// Fetching Data From Query
// ====================================================
$query              = "SELECT x.id, x.req_no,x.prefix, b.bankname AS bank_name, z.accnum AS finbnk_accunt, z.branch AS finbnk_brnch, z.ifsc AS finbnk_ifsc, m.fullname AS created_by_name, x.created_on, x.created_by, x.status , a.accntnum AS finbnkacunt_num FROM fin_beneficiary_virtual_prefixdtls x LEFT JOIN fin_bank z ON z.id = x.accuntno_id LEFT JOIN fin_bankname b ON b.id = x.bankid LEFT JOIN fin_bankaccount a ON a.id = (SELECT id FROM fin_bankaccount WHERE bnkname = z.id LIMIT 1) LEFT JOIN mstr_emp m ON m.id = x.created_by";
$query             .= $_POST['query'];
$statement         = mysqli_query($con, $query);
$total_data        = mysqli_num_rows($statement);

// ====================================================
// Fetching Data From Query
// ====================================================
$file              = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Request No", "Prefix", "Bank Name", "Account Number", "Finance Account Number", "Branch Name", "IFSC Code", "Created By", "Created On", "Status"];
fputcsv($file, $column_headers);

// ====================================================
// For request details Main Header Of View Page
// ====================================================
if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

        $row_data        = array();
        $prefix          = safe($fetch->prefix);
        $bank_name       = safe($fetch->bank_name);

        $finbnk_accunt   = safe($fetch->finbnk_accunt);
        $finbnkacunt_num = safe($fetch->finbnkacunt_num);
        $finbnk_brnch    = safe($fetch->finbnk_brnch);
        $finbnk_ifsc     = safe($fetch->finbnk_ifsc);

        // Created By
        $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';

        $created_on = !empty($fetch->created_on)
            ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)))
            : 'Not Available';

        if ($fetch->status == 1) {
            $status = "Active";
        } elseif ($fetch->status == 0) {
            $status = "Inactive";
        } else {
            $status = "Not Available";
        }

        $row_data[] = $i;
        $row_data[] = $row->req_no;
        $row_data[] = $prefix;
        $row_data[] = $bank_name;
        $row_data[] = $finbnk_accunt;
        $row_data[] = $finbnkacunt_num;
        $row_data[] = $finbnk_brnch;
        $row_data[] = $finbnk_ifsc;
        $row_data[] = $created_by_name;
        $row_data[] = $created_on;
        $row_data[] = $status;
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

<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');

// Never let stray notices/warnings leak into the CSV output stream
ini_set('display_errors', 0);
error_reporting(E_ALL);

$sessionid = $_SESSION['ERP_SESS_ID'];

$pg_type = $_POST['pg_type'] ?? '';
$sesid   = $_POST['sesid'] ?? '';
$query   = $_POST['query'] ?? '';

if ($query === '') {
    http_response_code(400);
    exit('Missing query.');
}

$filename = 'rent_approval_all_excel.csv';

// Write to an in-memory stream instead of a physical file on disk.
$file = fopen('php://temp', 'r+');
if ($file === false) {
    http_response_code(500);
    exit('Unable to open output stream.');
}

$column_headers = array(
    "Sl.No.", "Oraganisation", "Rent created Date", "Rent Req Number", "Raised By",
    "Project", "Sub Project", "Purpose", "Rent Type", "Project Type", "Machine Type",
    "Rent Amount", "Amount In Words", "Mode", "Owner Name", "Owner Contact No",
    "Alternative Contact No", "Owner Email", "Owner Address", "House Position",
    "Locality", "Status", "Status Details", "Stage Remark"
);
fputcsv($file, $column_headers);

$url    = "rent/rent_details/mng_rent_apprvl.php";
$menuid = getMenuById($con, $url);

$result = mysqli_query($con, $query);
if ($result === false) {
    http_response_code(500);
    exit('Query failed.');
}
$total_results = mysqli_num_rows($result);

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $stat     = $fetch->check_status;
    $stage_no = $fetch->stage_no;

    $table            = "rent_apprvl_stgs";
    $fieldname        = "rent_req_id";
    $refid            = $fetch->id;
    $refcolmn         = "check_status";
    $stage_nm         = "stage_no";
    $getfield_id      = "approved_by";
    $statuscol        = "check_status";
    $stagenocol       = "stage_no";
    $main_table_nm    = 'rent_approval';
    $main_table_stat_nm = 'check_status';
    $main_table_stg_nm  = 'stage_no';
    $group_id_nm      = "group_id";
    $tblid            = 'id';
    $orgn_id          = $fetch->orgnist;
    $empid            = $fetch->req_no_rt_by;
    $project_id       = $fetch->prj_id;
    $subproj_id       = $fetch->sub_prj_id;
    $request_amount   = $fetch->rate;
    $deptid           = getdeptid($con, $empid);

    $where    = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $table, $where);

    $approver_array = [];
    $employeeid = getapprover(
        $con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,
        $request_amount, $empid, $table, $fieldname, $refid, $refcolmn,
        $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id
    );
    $approver_array[] = $employeeid;

    // Status
    $getfield = "remark";
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

    // Next approver / status details
    if ($stat == 0 || $stat == 2) {
        $status_details = payliststatuswith(
            $con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,
            $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol,
            $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id,
            $main_table_nm, $main_table_stat_nm, $main_table_stg_nm
        );
    } else {
        $status_details = statuswithother($con, 'rent_apprvl_stgs', 'rent_req_id', $fetch->id, $stat, 'approved_by');
    }

    $datefomat = getdateformat($con); // D-M-Y
    $dts = date($datefomat, strtotime($fetch->created_on));

    $rent_date      = $dts;
    $rentno         = "'" . $fetch->req_no_rt . "'";
    $rentamt        = $fetch->rate;
    $fdby           = $fetch->fullname;
    $owner_cntct_no = "'" . $fetch->owner_cntct_no . "'";
    $owner_alt_no   = "'" . $fetch->owner_alt_no . "'";
    $amount         = amountInWordsINR($fetch->rate);

    $organ = ($fetch->orgnist != '')
        ? getDbResult($con, 'organisation', 'prj_organisation', 'id = ' . (int)$fetch->orgnist)
        : "Organisation Not Available";

    $project_name = ($fetch->pname != '') ? $fetch->pname : "Not Available";
    $sub_project  = ($fetch->spname != '') ? $fetch->spname : "Not Available";
    $owner_name   = ($fetch->companynm != '') ? $fetch->companynm : "Not Available";

    $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

    $row = array(
        $i, $organ, $rent_date, $rentno, $fdby, $project_name, $sub_project,
        $fetch->purpose, $fetch->rent_type, $fetch->pt, $fetch->machine_type,
        $rentamt, $amount . " Only /-", $fetch->mode, $owner_name, $owner_cntct_no,
        $owner_alt_no, $fetch->owner_email, $fetch->owner_addrs,
        $fetch->house_position . ',' . $fetch->house_type, $fetch->locality,
        $status, $status_details, $parallel_stageremark
    );

    if ($pg_type == 'pending') {
        $approver_values = explode(',', $approver_array[0]);
        if (in_array($sesid, $approver_values)) {
            fputcsv($file, $row);
            $i++;
        }
    } else {
        fputcsv($file, $row);
        $i++;
    }
}

mysqli_free_result($result);

rewind($file);
$csv_content = stream_get_contents($file);
fclose($file);

// Clean any stray output that may have leaked before this point
if (ob_get_length()) {
    ob_end_clean();
}

header('Content-Description: File Transfer');
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . strlen($csv_content));

echo $csv_content;
exit;


// ---------------------------------------------------------------
// Helper functions
// ---------------------------------------------------------------

function numToWordsRec($number) {
    $words = array(
        0 => 'Zero', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight',
        9 => 'Nine', 10 => 'Ten', 11 => 'Eleven',
        12 => 'Twelve', 13 => 'Thirteen',
        14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty',
        90 => 'Ninety'
    );

    if ($number < 20) {
        return $words[$number];
    }

    if ($number < 100) {
        return $words[10 * floor($number / 10)] .
               ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
    }

    if ($number < 1000) {
        return $words[floor($number / 100)] . ' Hundred'
               . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
    }

    if ($number < 100000) { // Less than 1 lakh
        return numToWordsRec(floor($number / 1000)) .
               ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
    }

    if ($number < 10000000) { // Less than 1 crore
        return numToWordsRec(floor($number / 100000)) .
               ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
    }

    return numToWordsRec(floor($number / 10000000)) .
           ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
}

function amountInWordsINR($amount) {
    $amount_parts = explode('.', number_format($amount, 2, '.', ''));
    $rupees = (int)$amount_parts[0];
    $paisa  = (int)$amount_parts[1];

    $rupees_part = numToWordsRec($rupees) . ' Rupees';
    $paisa_part  = '';

    if ($paisa > 0) {
        $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
    }

    return $rupees_part . $paisa_part;
}
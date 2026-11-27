<?php
ob_start();
require_once('../../../config.php');
if (session_id() == "") {
    session_start();
}

function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where LIMIT 1";
    $result = $con->query($qry);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row[$fieldname];
    }
    return '';
}

function myNamewithcode($con, $empId, $onlyName)
{
    $empId = mysqli_real_escape_string($con, $empId);

    $query = "SELECT * FROM ( SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 
    UNION
    SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0
    ) AS t WHERE t.id IS NOT NULL AND t.id = '$empId' ORDER BY t.name ASC LIMIT 1 ";

    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_object($result);
        return $row->name . '(' . $row->employee_id . ')';
    }

    return $onlyName;
}

// --- Collect subtype names ---
$SubtypnmArray = [];
$getSubTypQuery = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `status`='1'");
while ($row = mysqli_fetch_assoc($getSubTypQuery)) {
    $SubtypnmArray[] = $row['subtypenm'];
}

// Validate type
if (!isset($_GET['type'])) {
    http_response_code(400);
    echo "Missing type parameter";
    exit;
}

$type = (int) $_GET['type'];

if ($type === 0) {
    // Single vendor
    $empid = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($empid <= 0) {
        http_response_code(400);
        echo "Missing or invalid vendor ID";
        exit;
    }

    $employeeFullname = shownamefromidAlt($con, 'fullname', 'mstr_emp', "id='$empid'");
    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $employeeFullname);

    // Safe vendor ID for SQL
    $extraConditoino = " AND x.employee_name = '$empid'";
} elseif ($type === 1) {
    // All Suppliers with Date Range
    $fdate = isset($_GET['fdate']) ? $_GET['fdate'] : '';
    $tdate = isset($_GET['tdate']) ? $_GET['tdate'] : '';

    // Validate date format (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fdate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tdate)) {
        http_response_code(400);
        echo "Invalid date format, expected YYYY-MM-DD";
        exit;
    }

    $safeName = 'All_Employee_Report_' . $fdate . '_to_' . $tdate;

    $extraConditoino = " AND DATE(x.lastUpdateDt) BETWEEN STR_TO_DATE('" . mysqli_real_escape_string($con, $fdate) . "', '%Y-%m-%d') AND STR_TO_DATE('" . mysqli_real_escape_string($con, $tdate) . "', '%Y-%m-%d')";
} elseif ($type === 2) {

    $safeName = 'Journal_Without_Final_Approval_Date';
    $extraConditoino = "AND (x.lastUpdateDt IS NULL OR x.lastUpdateDt = '0000-00-00 00:00:00') ";
} else {
    http_response_code(400);
    echo "Invalid type parameter";
    exit;
}

// Generate unique filename
$baseFilename = $safeName;
$outFilename = $baseFilename . '.csv';


$tmpDir = sys_get_temp_dir();
$tmpPath = $tmpDir . DIRECTORY_SEPARATOR . $outFilename;
$file = fopen($tmpPath, 'w');
if ($file === false) {
    http_response_code(500);
    echo "Unable to create temporary file for export.";
    exit;
}
fwrite($file, "\xEF\xBB\xBF");



$headers = ['Organisation','Voucher Date', 'Voucher Type Name', 'Reference Number', 'Reference Date', 'Voucher Number', 'Ledger Name', 'Ledger Amount', 'Ledger Amount Dr/Cr', 'Cost Centre/Classes', 'Voucher Narration','Final approval Date'];
fputcsv($file, $headers);
// Main invoices

$mainSql = "SELECT x.id, x.ref_no, x.employee_name,x.total_amount,x.finl_aprvl, x.is_new, x.msg, x.dt as CreatedDt, x.lastUpdateDt,  sp.spname, org.organisation, emp.fullname FROM exp_journal_entry x  LEFT JOIN prj_subproject sp ON (sp.id = x.subproject) LEFT JOIN prj_organisation org ON (org.id = x.organisation) LEFT JOIN mstr_emp emp ON (emp.id = x.employee_name) WHERE x.finl_aprvl ='1' $extraConditoino ORDER BY x.lastUpdateDt DESC  ";

$mainInvQuery = mysqli_query($con, $mainSql);
if (!$mainInvQuery) {
    fputcsv($file, ["ERROR", "SQL error: " . mysqli_error($con)]);
    fclose($file);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $outFilename . '"');
    readfile($tmpPath);
    unlink($tmpPath);
    exit;
}
if (mysqli_num_rows($mainInvQuery) > 0) {
    $slNo = 1;
    while ($rowQuery1 = mysqli_fetch_object($mainInvQuery)) {
        $InvoiceId      = $rowQuery1->id;
        $fullname       = $rowQuery1->fullname ?? '';
        $CreatedDt      = $rowQuery1->CreatedDt ?? '';
        $ref_no         = $rowQuery1->ref_no ?? '';
        $total_amount   = $rowQuery1->total_amount ?? '';
        $spname         = $rowQuery1->spname ?? '';
        $createNarration = $rowQuery1->msg ?? 'Not Available';
        $employee_name = $rowQuery1->employee_name ?? '';
        $organisationNm = $rowQuery1->organisation ?? '';
        $lastUpdateDt = $rowQuery1->lastUpdateDt ?? '';
        $fullnameP = myNamewithcode($con, $employee_name, $fullname);



        $detailsQuery = mysqli_query($con, "SELECT x.`journal_id`,x.`amount`,x.`expense_reasons`,x.`expense_reasons_subgroup`,x.`exp_dt`,x.`remark`, y.subtypenm, y.lnkwith,y.col_nm FROM exp_journal_expenditure x INNER JOIN fin_grouping_subtype y ON (x.expense_reasons = y.id) WHERE x.journal_id = '$InvoiceId' ORDER BY x.id ASC");

        if ($detailsQuery) {
            $gstGroups = [];

            $first = true;
            while ($rowQuery2 = mysqli_fetch_object($detailsQuery)) {

                $journal_id = $rowQuery2->journal_id;
                $amount = $rowQuery2->amount;
                $expense_reasons_subgroup = $rowQuery2->expense_reasons_subgroup;
                $exp_dt = $rowQuery2->exp_dt;
                $remark = $rowQuery2->remark;
                $subtypenm = $rowQuery2->subtypenm;
                $lnkwith = $rowQuery2->lnkwith;
                $col_nm = $rowQuery2->col_nm;

                if ($first) {
                    fputcsv($file, [$organisationNm,$CreatedDt, 'JOURNAL', $ref_no,  $CreatedDt, $ref_no,  $subtypenm, $amount, 'DR', $spname, $createNarration,$lastUpdateDt]);
                    $first = false;
                } else {
                    fputcsv($file, ['','', '', '',  '', '',  $subtypenm, $amount, 'DR', '', '','']);
                }
            }
        } else {
            fputcsv($file, ['There is some issue in fetching the expenditure details or expendintion details not available.']);
        }


        fputcsv($file, ['','', '', '',  '', '',  $fullnameP, $total_amount, 'CR', '', '','']);
    }
} else {
    fputcsv($file, ["No records found for the selected criteria."]);
}

fclose($file);
if (ob_get_length()) {
    @ob_end_clean();
}
header('Content-Description: File Transfer');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $outFilename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($tmpPath));
readfile($tmpPath);
@unlink($tmpPath);
exit;

<?php
ob_start();
session_start(); // CRITICAL: Required to read $_SESSION['ERP_SESS_ID']

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
global $con;

// Check database connection
if (!$con) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'list_slry_prcs') {

    $sessionid = $_SESSION['ERP_SESS_ID'] ?? '';

    // Safely handle pagination variables
    $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 100;
    $page = (isset($_POST['page']) && (int)$_POST['page'] > 0) ? (int)$_POST['page'] : 1;
    $start = ($page - 1) * $limit;

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    // Safely escape POST parameters to prevent SQL injection
    $orgId     = isset($_POST["orgId"]) ? mysqli_real_escape_string($con, $_POST["orgId"]) : '';
    $reqId     = isset($_POST["reqId"]) ? mysqli_real_escape_string($con, $_POST["reqId"]) : '';
    $currMonth = isset($_POST["currMonth"]) ? mysqli_real_escape_string($con, $_POST["currMonth"]) : '';

    $wherecon = '';
    if ($orgId != "") {
        $wherecon .= " AND p.org_nm='$orgId' ";
    }
    if ($reqId != '') {
        $wherecon .= " AND r.req_id='$reqId' ";
    }

    if (!function_exists('getDtlsss')) {
        function getDtlsss($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
        {
            $srchcndtn = mysqli_real_escape_string($con, $srchcndtn);
            $sqlqry = mysqli_query($con, "SELECT `$scrchfld` FROM `$table` WHERE `$tblcndtion`='$srchcndtn'");
            if (!$sqlqry) return 'N/A';

            $returnfld = 'N/A';
            while ($fetchs = mysqli_fetch_object($sqlqry)) {
                $returnfld = $fetchs->$scrchfld;
            }
            return $returnfld;
        }
    }

    $query = "SELECT r.*, o.id AS org_id, o.organisation, p.created_on, p.month FROM hr_employee_salary_report r JOIN hr_employee_salary_processing p ON r.unique_id = p.id LEFT JOIN prj_organisation o ON p.org_nm=o.id WHERE p.month = '$currMonth' AND p.status = '1' AND p.payment_status = '0' AND p.f_appr = '3' $wherecon ORDER BY p.id DESC";

    $filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;
    $result = mysqli_query($con, $filter_query);
    $total_data = $result ? mysqli_num_rows($result) : 0;

    if (!$result) {
        error_log("Query failed: " . mysqli_error($con));
        die("Query failed: " . mysqli_error($con));
    }

    // Clean any prior output warnings so they don't break the CSV
    ob_clean();

    // Set headers AFTER we know the query succeeded
    $filename = 'Salary_Processing_List_' . date('dmYHis') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: text/csv; charset=UTF-8");
    header("Pragma: no-cache");
    header("Expires: 0");

    $output = fopen('php://output', 'w');

    // Add UTF-8 BOM so MS Excel reads special characters properly
    fputs($output, "\xEF\xBB\xBF");

    $lineData = [
        "SL.NO",
        "Date",
        "Year",
        "Month",
        "Organisation",
        "REQ. ID",
        "EMPLOYEE NAME",
        "EMP ID",
        "DEPARTMENT",
        "CTC",
        "PAY DAYS",
        "CTC PAY",
        "NET SAL",
        "FDA",
        "NET PAY",
        "Beneficiary Account",
        "Branch Name",
        "Ifsc Code",
        "Beneficiary Sub Type",
        "Beneficiary Code"
    ];
    fputcsv($output, $lineData);

    if ($total_data > 0) {
        $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
        $subtypeids = [];

        if ($subtypedetails) {
            while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                $subtypeids[] = $fetchddd->id;
            }
        }

        $sl = $start + 1; // Start SL.NO correctly based on pagination
        while ($row = mysqli_fetch_object($result)) {
            $accountNumber = 'N/A';
            $bankName = 'N/A';
            $bankBranch = 'N/A';
            $ifscCode = 'N/A';
            $accountType = 'N/A';
            $beneCode = 'N/A';
            $fin_grouping_subtype = 'N/A';
            $created_on = ($row->created_on != '') ? date('d-m-Y', strtotime($row->created_on)) : '';

            if ($row->arrear_day == '0.00' && !empty($subtypeids)) {
                $subtypes = implode(',', $subtypeids);
                $emp_id_safe = mysqli_real_escape_string($con, $row->emp_id);
                $sql = "SELECT account_no, beneficiary_nm, banknm, branchnam, accunt_type, domtic_ifsc, swift_code, subtype, benecode 
                        FROM fin_beneficiary_accuntdtls 
                        WHERE subtype IN ($subtypes) AND beneficiary_nm = '$emp_id_safe' AND primry_ac_stus = '1' AND apvl_status = '1'";

                $beneficiarydetails = mysqli_query($con, $sql);

                if ($beneficiarydetails && mysqli_num_rows($beneficiarydetails) > 0) {
                    $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);

                    $accountNumber = $beneficiarydtls->account_no ?: 'N/A';
                    $bankName = $beneficiarydtls->banknm ?: 'N/A';
                    $bankBranch = $beneficiarydtls->branchnam ?: 'N/A';
                    $accountType = $beneficiarydtls->accunt_type ?: 'N/A';
                    $beneCode = $beneficiarydtls->benecode ?: 'N/A';

                    if ($accountType == 'Domestic') {
                        $ifscCode = $beneficiarydtls->domtic_ifsc ?: 'N/A';
                    } else if ($accountType == 'International') {
                        $ifscCode = $beneficiarydtls->swift_code ?: 'N/A';
                    }
                    $fin_grouping_subtype = getDtlsss($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls->subtype);
                }
            }

            $empName = !empty($row->emp_id) ? getDtlsss($con, 'fullname', 'mstr_emp', 'id', $row->emp_id) : 'N/A';
            $depName = !empty($row->department_id) ? getDtlsss($con, 'dept_name', 'hr_department', 'id', $row->department_id) : 'N/A';

            $month = explode("-", $row->month);
            $month_year = $month[0];
            $mnth_Nm = date('F', mktime(0, 0, 0, (int)$month[1], 10));

            $empId = !empty($row->employ_id) ? $row->employ_id : 'N/A';
            $organisationName = !empty($row->organisation) ? $row->organisation : 'N/A';

            // NO HTMLSPECIALCHARS: It ruins CSV encoding (e.g. '&' becomes '&amp;')
            $rowData = [
                $sl++,
                $created_on,
                $month_year,
                $mnth_Nm,
                $organisationName,
                $row->req_id,
                $empName,
                $empId,
                $depName,
                $row->ctc,
                $row->pay_days,
                $row->ctc_pay,
                $row->net,
                $row->fooding_pay,
                $row->net_pay,
                $accountNumber,
                $bankBranch,
                $ifscCode,
                $fin_grouping_subtype,
                $beneCode
            ];

            fputcsv($output, $rowData);
        }
    }

    fclose($output);
    exit();
} else {
    echo "Invalid request.";
}

<?php
ob_start();

require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../classes/OCLListFunction.php');

if (session_id() == "") {
    session_start();
}

try {
    $session_id = $_SESSION['ERP_SESS_ID'] ?? '';
    if (empty($session_id)) throw new Exception("Session expired. Please login again.");

    $OCLListFunction = new OCLListFunction($con, $session_id);

    $tab      = $_POST['tab'] ?? '';
    $pageName = $_POST['pageName'] ?? '';
    $type     = $_POST['type'] ?? '';
    $query    = $OCLListFunction->getOCLBaseQuery($pageName, $tab);

    if (empty($query)) throw new Exception("Query not found.");

    $searchSql = trim($_POST['query'] ?? '');
    $query    .= ' ' . $searchSql;

    // ================= FETCH OCL RECORDS =================
    $statement = mysqli_query($con, $query);
    if (!$statement) throw new Exception("Database query failed: " . mysqli_error($con));

    $total_data = mysqli_num_rows($statement);
    $menuid     = getMenuById($con, "finance/CreditLimit/operator_credit_limit/pending_credit_limit.php");
    $isPending  = ($tab == 'pending');

    $excel_typ   = ($type == 'all_excel');
    $maxApprover = '';

    // ================= COLUMN HEADERS =================
    if ($excel_typ) {
        $column_headers = ["Sl No.", "Request No.", "Operator Name", "Organisation", "Project", "Sub Project", "From Date", "To Date", "Amount", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
    } else {
        $column_headers = ["Sl No.", "Request No.", "Operator Name", "Organisation", "Project", "Sub Project", "From Date", "To Date", "Amount", "Created By", "Created On", "Status", "Status Details"];

        // ================= Approver Delay =================
        if ($pageName == "All_Credit_Limit") {
            $maxApprover      = getmaxapprover($con, "fin_optr_credit_limit_history", "approve_by", "parent_id", "status", "stage");
            $column_headers   = array_merge($column_headers, getApprovalCsvHeaders($maxApprover));
        }
        $column_headers   = array_merge($column_headers, ["Stage Remark"]);
    }

    // ================= FETCH OCL DATA =================
    $rows = [];
    if ($total_data > 0) {
        while ($fetch = mysqli_fetch_object($statement)) {
            if ($pageName == "My_Credit_Limit" || $pageName == "All_Credit_Limit") {
                $row = $OCLListFunction->getRowDataAllMy($fetch, $menuid, $pageName, true, $excel_typ, $maxApprover);
            } elseif ($pageName == "Pending_Credit_Limit") {
                $row = $OCLListFunction->getRowDataPending($fetch, $menuid, $isPending, true);
            } else {
                $row = null;
            }

            if ($row) $rows[] = $row;
        }
    }

    // ================= PREPARE ROW DATA =================
    $exportRows = [];
    $j = 1;

    foreach ($rows as $fetch_data) {
        $row_data = [
            $j,
            $fetch_data['req_no'],
            $fetch_data['optr_nm'],
            $fetch_data['orgn'],
            $fetch_data['pname'],
            $fetch_data['spname'],
            $fetch_data['from_date'],
            $fetch_data['to_date'],
            $fetch_data['amount'],
            strip_tags($fetch_data['raiser']),
            $fetch_data['created_on'],
            $fetch_data['status'],
            $fetch_data['data'],
            $fetch_data['stg_remark']
        ];

        if ($pageName == "All_BG" && !$excel_typ) {
            $row_data = array_merge($row_data, $fetch_data['delay_approver_array']);
        }

        $exportRows[] = $row_data;
        $j++;
    }

    // ================= CSV EXPORT =================
    $filename = 'OCL_' . date('dmYHis') . '.csv';
    $file = fopen('php://temp', 'w+');

    fputcsv($file, $column_headers);

    if (count($exportRows) > 0) {
        foreach ($exportRows as $row_data) {
            fputcsv($file, $row_data);
        }
    } else {
        fputcsv($file, ["No Records Found"]);
    }

    rewind($file);

    if (ob_get_length()) ob_end_clean();

    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: text/csv; charset=UTF-8");

    fpassthru($file);
    fclose($file);
    exit;
} catch (Throwable $e) {
    while (ob_get_level() > 0) ob_end_clean();

    http_response_code(500);
    header('Content-Type: application/json');

    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}

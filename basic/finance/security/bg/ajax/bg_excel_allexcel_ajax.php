<?php
ob_start();

require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../classes/BGFunction.php');

if (session_id() == "") {
    session_start();
}

try {
    $session_id = $_SESSION['ERP_SESS_ID'] ?? '';
    if (empty($session_id)) throw new Exception("Session expired. Please login again.");

    $bgFunction = new BGFunction($con, $session_id, false);
    $query = $_POST['query'] ?? '';
    $tab = $_POST['tab'] ?? '';
    $type = $_POST['type'] ?? '';
    $pageName = $_POST['pageName'] ?? '';

    if (empty($query)) throw new Exception("Query not found.");

    $excel_typ = ($type == 'all_excel');
    $statement = mysqli_query($con, $query);

    if (!$statement) throw new Exception("Database query failed: " . mysqli_error($con));

    $total_data = mysqli_num_rows($statement);
    $menuid     = getMenuById($con, "finance/security/bg/pending_bg.php");
    $isPending  = ($tab == 'pending');

    // ================= COLUMN HEADERS =================
    $maxApprover = '';
    if ($excel_typ) {
        $column_headers = ["Sl.No.", "BG Date", "Organisation", "Project", "Sub Project", "Document Number", "BG Amount", "Bank Name", "Department", "Expiry Date", "Prepared By", "Created On", "Sanction Id", "Issued To", "State", "Claim Date", "Purpose", "In Favour Of", "Total Amount", "Status", "Status Details", "Stage Remark"];
    } else {
        $column_headers = ["Sl.No.", "BG Date", "Organisation", "Project", "Sub Project", "Document Number", "BG Amount", "Bank Name", "Department", "Expiry Date", "Prepared By", "Sanction ID", "Issued To", "State", "Claim Date", "Status"];
        if ($pageName == "All_BG") {
            $maxApprover      = getmaxapprover($con, "fin_bg_enquiry_msgs", "created_by", "bg_id", "bg_status", "stage_no");
            $column_headers   = array_merge($column_headers, getApprovalCsvHeaders($maxApprover));
        }
        $column_headers   = array_merge($column_headers, ["Approval Details"]);
    }

    // ================= FETCH BG DATA =================

    $rows = [];

    if ($total_data > 0) {
        while ($fetch = mysqli_fetch_object($statement)) {
            if ($pageName == "My_BG" || $pageName == "All_BG") {
                $row = $bgFunction->getRowDataAllMy($fetch, $menuid, $pageName, true, $excel_typ, $maxApprover);
            } elseif ($pageName == "Pending_BG") {
                $row = $bgFunction->getRowDataPending($fetch, $menuid, $isPending, true, $excel_typ);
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
            $fetch_data['bg_date'] ?? '',
            $fetch_data['orgn'] ?: 'Not Available',
            $fetch_data['pname'] ?: 'Not Available',
            $fetch_data['spname'] ?: 'Not Available',
            $fetch_data['bgdoc_no'] ?: 'Not Available',
            $fetch_data['bg_amnt'] ?: 'Not Available',
            $fetch_data['bg_bnknm'] ?: 'Not Available',
            $fetch_data['dept_bg'] ?: 'Not Available',
            $fetch_data['bgexpr_dt'] ?? '',
            strip_tags($fetch_data['raiser'] ?? 'Not Available'),
            $fetch_data['created_on'] ?? 'Not Available',
            $fetch_data['sanction_name'] ?: 'Not Available',
            $fetch_data['isuedto'] ?: 'Not Available',
            $fetch_data['stte'] ?: 'Not Available',
            $fetch_data['bgclaim_dt'] ?? ''
        ];

        if ($excel_typ) {
            $row_data = array_merge($row_data, [
                $fetch_data['purpose_bg'] ?? 'Not Available',
                $fetch_data['in_favour_of'] ?? 'Not Available',
                $fetch_data['ttl_amt'] ?? 'Not Available'
            ]);
        }

        $row_data = array_merge($row_data, [
            strip_tags($fetch_data['status'] ?? ''),
            strip_tags($fetch_data['data'] ?? '')
        ]);

        if ($pageName == "All_BG" && !$excel_typ) {
            $row_data = array_merge($row_data, $fetch_data['delay_approver_array'] ?? []);
        }

        if ($excel_typ) {
            $row_data[] = strip_tags($fetch_data['stg_remark'] ?? '');
        }

        $exportRows[] = $row_data;
        $j++;
    }

    // ================= EXCEL EXPORT =================

    $filename = ($excel_typ ? 'BG_All' : 'BG_') . date('dmYHis') . '.csv';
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
    if (ob_get_length()) ob_end_clean();

    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}

<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../classes/CommonFunction.php');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// For post man testing 
if ($action == 'pdf') {
    header('Content-Type: application/pdf');
} elseif ($action == 'excel') {
    header('Content-Type: text/csv; charset=UTF-8');
}

if (in_array($action, ['excel', 'pdf'], true)) {

    $id = $_POST['ocl_id'] ?? $_GET['ocl_id'] ?? '';

    $CommonFunction = new CommonFunction($con);
    $row            = $CommonFunction->getOCLViewDetails($id);

    if (!$row) {
        echo "Operator Credit Limit record not found.";
        exit;
    }

    $history_data = $row->history ?? [];
    $status       = $row->status;
    $dateFormat   = $row->dateFormat;

    $ocl_headers = ['Request No.', 'Operator Name', 'Organisation', 'Project', 'Sub Project', 'Created By', 'Created On', 'From Date', 'To Date', 'Credit Limit Amount', 'Status'];
    $ocl_rows = [
        [
            $CommonFunction->safe($row->req_no),
            $CommonFunction->safe($row->optr_nm),
            $CommonFunction->safe($row->orgn),
            $CommonFunction->safe($row->pname),
            $CommonFunction->safe($row->spname),
            !empty($row->created_by) ? getAllemployeedetails($con, $row->created_by, 1) : 'Not Available',
            $CommonFunction->formatDateTime($row->created_on, $dateFormat . " H:i:s"),
            $CommonFunction->formatDateTime($row->from_date, $dateFormat),
            $CommonFunction->formatDateTime($row->to_date, $dateFormat),
            number_format((float)$row->amount, 2),
            $CommonFunction->safe($status)
        ]
    ];
    $history_headers = ['Sl No', 'Status', 'Action By', 'Message', 'Trail Date and Time', 'IP Address'];
    $history_rows = [];
    $i = 1;
    foreach ($history_data as $history) {

        $history_rows[] = [
            $i++,
            $CommonFunction->safe($history->sts_remark) ?? '',
            getAllemployeedetails($con, $history->approve_by, 1),
            $CommonFunction->safe($history->msg) ?? '',
            $CommonFunction->formatDateTime($history->approve_date, $dateFormat . ' H:i:s'),
            $CommonFunction->safe($history->appv_ip)
        ];
    }
    if ($action == 'excel') {
        $filename = 'OCL_Details_' . date('dmYHis') . '.csv';
        $file = fopen('php://temp', 'w+');
        fputcsv($file, ['Operator Credit Limit Details :']);
        fputcsv($file, $ocl_headers);
        foreach ($ocl_rows as $data) {
            fputcsv($file, $data);
        }
        fputcsv($file, []);
        fputcsv($file, ['Approval Trail :']);
        fputcsv($file, $history_headers);
        foreach ($history_rows as $data) {
            fputcsv($file, $data);
        }
        rewind($file);
        if (ob_get_length()) ob_clean();
        header('Content-Description: File Transfer');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Type: text/csv; charset=UTF-8');
        fpassthru($file);
        fclose($file);
        exit;
    } elseif ($action == 'pdf') {
        include_once('../../../../mpdf/mpdf/vendor/autoload.php');
        $mpdf = $CommonFunction->getMPDFObject('P', 'Operator Credit Limit Details');

        $html = '<h3>Operator Credit Limit Details :</h3><table><thead><tr>';

        // Main table details
        foreach ($ocl_headers as $header) {
            $html .= '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        foreach ($ocl_rows as $data) {
            $html .= '<tr>';
            foreach ($data as $value) {
                $html .= '<td>' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        // Main table details End

        // History table details
        $html .= '<h3>Approval Trail :</h3><table><thead><tr>';
        foreach ($history_headers as $header) {
            $html .= '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        if (!empty($history_rows)) {
            foreach ($history_rows as $data) {
                $html .= '<tr>';
                foreach ($data as $value) {
                    $html .= '<td>' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '</td>';
                }
                $html .= '</tr>';
            }
        } else {
            $html .= '<tr><td colspan="' . count($history_headers) . '">No Records Found</td></tr>';
        }
        $html .= '</tbody></table>';
        // History table details End

        $css = file_get_contents(__DIR__ . '/../css/pdf.css');
        $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

        $filename = 'OCL_Details_' . date('dmYHis') . '.pdf';
        $mpdf->Output($filename, 'D');
        exit;
    }
}
?>
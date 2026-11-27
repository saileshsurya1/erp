<?php
ob_start();
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../classes/BGFunction.php');

if ((isset($_POST['action']) && $_POST['action'] == 'excel') || (isset($_GET['action']) && $_GET['action'] == 'pdf')) {

    $action       = $_POST['action'] ?? $_GET['action'] ?? '';
    $main_query   = $_POST['query'] ?? $_GET['query'] ?? '';
    $apnd_query   = $_POST['append_query'] ?? $_GET['append_query'] ?? '';
    $histry_query = $_POST['history_query'] ?? $_GET['history_query'] ?? '';

    if (empty($main_query)) throw new Exception('BG query not found.');

    $table     = 'fin_bg_enquiry_msgs';
    $fieldname = 'bg_id';
    $getfield  = 'remarks';
    $statuscol = 'bg_status';

    $bgFunction = new BGFunction($con, $_SESSION['ERP_SESS_ID'], false);
    $details = $bgFunction->getBGViewDetails($main_query, $apnd_query, $histry_query);

    // ================= PREPARE BG DETAILS =================
    $bg_headers = ['Organisation', 'Prepared By', 'Prepared Date', 'Doc No', 'BG Date', 'Expiry Date', 'Sanction ID', 'Bank Name', 'Amount', 'Total Amount', 'Department', 'Issued To', 'State', 'Purpose', 'In Favour Of', 'Claim Date', 'Status'];
    $bg_rows = [];

    foreach ($details['bg_details'] as $row) {
        $status = getstatus($con, $table, $fieldname, $row['id'], $getfield, $statuscol);

        $bg_rows[] = [
            $row['org'] ?? '',
            getAllemployeedetails($con, $row['created_by'], 1),
            $row['created_on'] ?? '',
            $row['bgdoc_no'] ?? '',
            $row['bgd_dt'] ?? '',
            $row['bgexpr_dt'] ?? '',
            $row['sanction_name'] ?? '',
            $row['bg_bnknm'] ?? '',
            $row['bg_amnt'] ?? '',
            $row['totl_amnt'] ?? '',
            $row['dept_bg'] ?? '',
            $row['isuedto'] ?? '',
            $row['state_bg'] ?? '',
            $row['purpose_bg'] ?? '',
            $row['in_favour_of'] ?? '',
            $row['bgclaim_dt'] ?? '',
            $status ?? ''
        ];
    }

    // ================= PREPARE SECURITY DETAILS =================
    $security_headers = ['Sl No', 'Security Type', 'Document No.', 'Amount', 'Amount Used'];
    $security_rows = [];
    $i = 1;

    foreach ($details['security_details'] as $row) {
        $security_rows[] = [
            $i++,
            $row['secrytpe'] ?? '',
            $row['document_number'] ?? '',
            $row['fd_amount'] ?? '',
            $row['amount_used'] ?? ''
        ];
    }

    // ================= PREPARE APPROVAL TRAIL =================
    $history_headers = ['Sl No', 'Status', 'Action By', 'Message', 'Trail Date and Time', 'IP Address'];
    $history_rows = [];
    $i = 1;

    foreach ($details['history'] as $row) {
        $history_rows[] = [
            $i++,
            $row['remarks'] ?? '',
            getAllemployeedetails($con, $row['created_by'], 1),
            $row['message'] ?? '',
            $row['created_on'] ?? '',
            $row['ip_address'] ?? ''
        ];
    }

    // ================= EXCEL EXPORT =================

    if ($action == 'excel') {
        $filename = 'BG_Details_' . date('dmYHis') . '.csv';
        $file = fopen('php://temp', 'w+');

        fputcsv($file, ['BG Details :']);
        fputcsv($file, $bg_headers);

        foreach ($bg_rows as $row) {
            fputcsv($file, $row);
        }

        fputcsv($file, []);
        fputcsv($file, ['Security Details :']);
        fputcsv($file, $security_headers);

        foreach ($security_rows as $row) {
            fputcsv($file, $row);
        }

        fputcsv($file, []);
        fputcsv($file, ['Approval Trail :']);
        fputcsv($file, $history_headers);

        foreach ($history_rows as $row) {
            fputcsv($file, $row);
        }

        rewind($file);

        if (ob_get_length()) ob_clean();

        header('Content-Description: File Transfer');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Type: text/csv; charset=UTF-8');

        fpassthru($file);
        fclose($file);
        exit;
    }

    // ================= PDF EXPORT =================

    elseif ($action == 'pdf') {

        include_once('../../../../mpdf/mpdf/vendor/autoload.php');

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'c',
            'format' => 'A4',
            'orientation' => 'L',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 16,
            'margin_bottom' => 16,
            'margin_header' => 8,
            'margin_footer' => 8,
            'default_font' => 'Arial',
            'default_font_size' => 9
        ]);

        $mpdf->SetHTMLHeader('<div style="text-align:center;color:#8B0000;font-size:16px;font-weight:bold;">View BG Details</div>');
        $mpdf->SetFooter('<div style="text-align:center;font-size:9px;">Page {PAGENO}</div>');
        $mpdf->SetWatermarkImage('../watermark.jpg', 0.15, 'F');
        $mpdf->showWatermarkImage = true;
        $mpdf->watermarkImgBehind = true;

        $html = '
        <style>
            table { border-collapse:collapse; width:100%; margin-bottom:15px; }
            th, td { border:1px solid #000; padding:5px; text-align:center; font-size:9px; }
            th { background-color:#b0ccc9; font-weight:bold; }
            h3 { color:#8B0000; font-size:13px; margin-top:15px; }
        </style>';

        $html .= '<h3>BG Details :</h3><table><thead><tr>';

        foreach ($bg_headers as $header) {
            $html .= '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>';
        }

        $html .= '</tr></thead><tbody>';

        if (!empty($bg_rows)) {
            foreach ($bg_rows as $row) {
                $html .= '<tr>';
                foreach ($row as $value) {
                    $html .= '<td>' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '</td>';
                }
                $html .= '</tr>';
            }
        } else {
            $html .= '<tr><td colspan="' . count($bg_headers) . '">No Records Found</td></tr>';
        }

        $html .= '</tbody></table>';

        // ================= SECURITY DETAILS =================

        $html .= '<h3>Security Details :</h3><table><thead><tr>';

        foreach ($security_headers as $header) {
            $html .= '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>';
        }

        $html .= '</tr></thead><tbody>';

        if (!empty($security_rows)) {
            foreach ($security_rows as $row) {
                $html .= '<tr>';
                foreach ($row as $value) {
                    $html .= '<td>' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '</td>';
                }
                $html .= '</tr>';
            }
        } else {
            $html .= '<tr><td colspan="' . count($security_headers) . '">No Records Found</td></tr>';
        }

        $html .= '</tbody></table>';

        // ================= APPROVAL TRAIL =================

        $html .= '<h3>Approval Trail :</h3><table><thead><tr>';

        foreach ($history_headers as $header) {
            $html .= '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>';
        }

        $html .= '</tr></thead><tbody>';

        if (!empty($history_rows)) {
            foreach ($history_rows as $row) {
                $html .= '<tr>';
                foreach ($row as $value) {
                    $html .= '<td>' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '</td>';
                }
                $html .= '</tr>';
            }
        } else {
            $html .= '<tr><td colspan="' . count($history_headers) . '">No Records Found</td></tr>';
        }

        $html .= '</tbody></table>';

        $mpdf->WriteHTML($html);

        $filename = 'view_bg_details_' . date('dmYHis') . '.pdf';
        $mpdf->Output($filename, 'D');
        exit;
    }
}

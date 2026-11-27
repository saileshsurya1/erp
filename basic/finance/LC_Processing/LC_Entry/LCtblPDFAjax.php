<?php
/**
 * LC Entry — PDF Export (single format)
 * File: erp/basic/finance/LC_Processing/LC_Entry/LCtblPDFAjax.php
 */

ob_start();
session_start();

require_once(__DIR__ . '/../../../auth.php');
require_once(__DIR__ . '/../../../config.php');
require_once(__DIR__ . '/../../../mpdf/mpdf/vendor/autoload.php');

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', 1);
date_default_timezone_set("Asia/Calcutta");

/* ---- Guards ---- */
if (!isset($con) || !($con instanceof mysqli)) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'DB connection not initialised']);
    exit;
}
mysqli_set_charset($con, 'utf8mb4');

$sessionid = $_SESSION['ERP_SESS_ID'] ?? 0;
if (!$sessionid) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

/* ---- Inputs ---- */
$query = $_POST['query'] ?? '';
$tab   = $_POST['tab']   ?? '';   // optional: used only to label the PDF

if (trim($query) === '') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'No query supplied']);
    exit;
}

/* ═════════════════════════════════════════════
   Helpers — mirror LCtblExcelAjax.php
   ═════════════════════════════════════════════ */
function getLCStatusLabel($aprv_status, $rec_status)
{
    switch ((string)$aprv_status) {
        case '0': $s = 'Raised';              break;
        case '1': $s = '1st Stage Approved';  break;
        case '2': $s = '2nd Stage Approved';  break;
        case '3': $s = '1st Stage Recheck';   break;
        case '4': $s = '2nd Stage Recheck';   break;
        case '5': $s = '1st Stage Rejected';  break;
        case '6': $s = '2nd Stage Rejected';  break;
        case '7': $s = 'Raise to Cancel LC';  break;
        case '8': $s = '2nd Stage Cancelled'; break;
        default:  $s = 'Unknown';             break;
    }
    return $s . ($rec_status == '0' ? ' (Closed)' : '');
}

function getLCStatusColor($aprv_status)
{
    switch ((string)$aprv_status) {
        case '0': return '#8b4513';
        case '1': return '#0d6efd';
        case '2': return '#198754';
        case '3': return '#0d6efd';
        case '4': return '#fd7e14';
        case '5': return '#dc3545';
        case '6': return '#dc3545';
        case '7': return '#d63384';
        case '8': return '#d63384';
        default:  return '#666';
    }
}

function getLCBankName($con, $fetch)
{
    $q = mysqli_query($con, "SELECT DISTINCT x.id AS lc_limit_id, x.`orgid`, x.sanctionID, x.sanc_id_name,
            z.`org_id`, z.sanc_id, z.fin_inst_type, z.bank_nbfc_id
        FROM `fin_lclimit` x
        LEFT JOIN `fin_loan_sanction` z ON (x.sanctionID = z.id AND x.orgid = z.org_id)
        WHERE x.`orgid`  = '" . (int)$fetch->orgid . "'
          AND x.`id`     = '" . (int)$fetch->issuebank . "'
          AND x.`status` = '1'
          AND z.`status` = '1'
        ORDER BY x.`id` DESC LIMIT 1");
    $data = $q ? mysqli_fetch_object($q) : null;
    if (!$data) return '';

    if ($data->fin_inst_type == 'NBFC/Others') {
        $q2 = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id` = " . (int)$data->bank_nbfc_id . " AND `status` = '1' LIMIT 1");
        $r  = $q2 ? mysqli_fetch_object($q2) : null;
        return $r->nbfcname ?? '';
    }
    if ($data->fin_inst_type == 'Bank') {
        $q2 = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id` = " . (int)$data->bank_nbfc_id . " LIMIT 1");
        $r  = $q2 ? mysqli_fetch_object($q2) : null;
        return $r->bankname ?? '';
    }
    return '';
}

function getLCAccountNo($con, $fetch)
{
    $q = mysqli_query($con, "SELECT * FROM `lclimitentry_type`
        WHERE `limits` = '" . (int)$fetch->limits_type . "'
          AND `fin_lclimit_id` = '" . (int)$fetch->issuebank . "' LIMIT 1");
    if (!$q || $q->num_rows === 0) return '';

    $row = mysqli_fetch_object($q);
    if (!empty($row->account_no)) return $row->account_no;

    if (!empty($row->fin_bankacc_id)) {
        $q2 = mysqli_query($con, "SELECT * FROM `fin_bankaccount`
            WHERE orgid = '" . (int)$fetch->orgid . "'
              AND id    = '" . (int)$row->fin_bankacc_id . "'
              AND `status` = '1'
            ORDER BY `accnm` ASC LIMIT 1");
        $r = $q2 ? mysqli_fetch_object($q2) : null;
        return $r->accntnum ?? '';
    }
    return '';
}

/* ═════════════════════════════════════════════
   Execute the caller-supplied query
   ═════════════════════════════════════════════ */
$result = mysqli_query($con, $query);
if (!$result) {
    error_log('LCtblPDFAjax SQL: ' . mysqli_error($con) . ' | ' . $query);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Query failed']);
    exit;
}

/* ═════════════════════════════════════════════
   Title / filename based on tab
   ═════════════════════════════════════════════ */
switch ($tab) {
    case 'approve_pending_list':
        $pdf_title = 'Pending LC Entry List';
        $pdf_file  = 'Pending_LC_Entry_List';
        break;
    case 'hold_list':
        $pdf_title = 'LC Entry — Hold List';
        $pdf_file  = 'LC_Entry_Hold_List';
        break;
    case 'my':
        $pdf_title = 'My LC Entry List';
        $pdf_file  = 'My_LC_Entry_List';
        break;
    default:
        $pdf_title = 'LC Entry List';
        $pdf_file  = 'LC_Entry_List';
        break;
}

/* ═════════════════════════════════════════════
   mPDF — A4 landscape
   ═════════════════════════════════════════════ */
$mpdf = new \Mpdf\Mpdf([
    'mode'              => 'c',
    'format'            => 'A4-L',
    'default_font_size' => 8,
    'default_font'      => 'Calibri',
    'margin_left'       => 8,
    'margin_right'      => 8,
    'margin_top'        => 12,
    'margin_bottom'     => 12,
    'margin_header'     => 6,
    'margin_footer'     => 6,
    'orientation'       => 'L',
]);
$mpdf->setFooter('{PAGENO}');
?>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <h2 align="center"><?= $pdf_title ?> — <?= date('d-m-Y') ?></h2>

            <table border="1" style="border-collapse:collapse;font-family:Arial;width:100%;">
                <thead>
                    <tr>
                        <th width="3%">Sl.</th>
                        <th>REQ No.</th>
                        <th>LC Number</th>
                        <th width="7%">Amount</th>
                        <th width="7%">Created</th>
                        <th width="7%">Issue Date</th>
                        <th width="7%">Shipment</th>
                        <th width="7%">Expiry</th>
                        <th width="4%">Cr. Days</th>
                        <th>Limit Type</th>
                        <th>Issuing Bank</th>
                        <th>Acc No.</th>
                        <th>Client</th>
                        <th>Created By</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($result) === 0) {
                    echo '<tr><td colspan="15" align="center">No Record Found</td></tr>';
                } else {
                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {

                        $status_label = getLCStatusLabel($fetch->aprv_status, $fetch->status ?? '');
                        $status_color = getLCStatusColor($fetch->aprv_status);
                        $bank_nbfc    = getLCBankName($con, $fetch);
                        $account_no   = getLCAccountNo($con, $fetch);

                        $supplier_name = ucwords(strtolower($fetch->supplier_name ?? $fetch->party_name ?? ''));
                        $issudt        = !empty($fetch->issudt)       ? date('d-m-Y', strtotime($fetch->issudt))       : '';
                        $lstshipmntdt  = !empty($fetch->lstshipmntdt) ? date('d-m-Y', strtotime($fetch->lstshipmntdt)) : '';
                        $exprdt        = !empty($fetch->exprdt)       ? date('d-m-Y', strtotime($fetch->exprdt))       : '';
                        $created_on    = !empty($fetch->created_on)   ? date('d-m-Y', strtotime($fetch->created_on))   : '';
                ?>
                    <tr>
                        <td align="center"><?= $i ?></td>
                        <td><?= htmlspecialchars($fetch->lcrno ?? '') ?></td>
                        <td><?= htmlspecialchars($fetch->lcnum ?? '') ?></td>
                        <td align="right"><?= number_format((float)($fetch->amnt ?? 0), 2) ?></td>
                        <td align="center"><?= htmlspecialchars($created_on) ?></td>
                        <td align="center"><?= htmlspecialchars($issudt) ?></td>
                        <td align="center"><?= htmlspecialchars($lstshipmntdt) ?></td>
                        <td align="center"><?= htmlspecialchars($exprdt) ?></td>
                        <td align="center"><?= htmlspecialchars((string)($fetch->cday ?? '')) ?></td>
                        <td><?= htmlspecialchars((string)($fetch->limits_type ?? '')) ?></td>
                        <td><?= htmlspecialchars($bank_nbfc) ?></td>
                        <td><?= htmlspecialchars($account_no) ?></td>
                        <td><?= htmlspecialchars($supplier_name) ?></td>
                        <td><?= htmlspecialchars($fetch->fullname ?? '') ?></td>
                        <td style="color:<?= $status_color ?>;"><b><?= htmlspecialchars($status_label) ?></b></td>
                    </tr>
                <?php
                        $i++;
                    }
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

$stylesheet = '<style>
    body { font-family: Arial; }
    table { border-collapse: collapse !important; width: 100%; font-family: Arial; border: 1px solid #464646; }
    th, td { border: 1px solid #424242 !important; padding: 3px 4px; font-size: 8px; }
    thead th { background-color: #bce8f1 !important; color: #000 !important; font-weight: bold; text-align: center; }
    h2 { font-size: 14px; margin: 0 0 8px 0; }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output($pdf_file . '_' . date('Y-m-d') . '.pdf', 'D');
exit;
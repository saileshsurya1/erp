<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$action    = $_POST['action']    ?? '';
$orgid     = $_POST['orgid']     ?? '';
$prjId     = $_POST['prjId']     ?? '';
$prj_type  = $_POST['prj_type']  ?? '';
$prj_val   = $_POST['prj_val']   ?? '';
$prj_crdit = $_POST['prj_crdit'] ?? '';
$from_dt   = $_POST['from_dt']   ?? '';
$to_dt     = $_POST['to_dt']     ?? '';
$searchall = trim($_POST['searchall'] ?? '');
$type      = (int)($_POST['type'] ?? 1); // 1=PDF, 2=Excel

// ─── Build WHERE / HAVING ────────────────────────────────────────────
$wherecon  = '';
$havingArr = [];

if ($orgid  != '') $wherecon .= " AND p.`ptype_org`='$orgid' ";
if ($prjId  != '') $wherecon .= " AND p.`id`='$prjId' ";
if ($prj_type != '') $wherecon .= " AND p.`ptype`='$prj_type' ";
if ($prj_val  != '') $havingArr[] = "total_projectval = '$prj_val'";
if ($prj_crdit!= '') $havingArr[] = "proj_credit_amount = '$prj_crdit'";

if ($from_dt != '' && $to_dt != '') {
    $fdt = date('Y-m-d', strtotime($from_dt)) . ' 00:00:00';
    $tdt = date('Y-m-d', strtotime($to_dt))   . ' 23:59:59';
    $wherecon .= " AND p.created_on BETWEEN '$fdt' AND '$tdt' ";
} elseif ($from_dt != '') {
    $fdt = date('Y-m-d', strtotime($from_dt)) . ' 00:00:00';
    $wherecon .= " AND p.created_on >= '$fdt' ";
} elseif ($to_dt != '') {
    $tdt = date('Y-m-d', strtotime($to_dt)) . ' 23:59:59';
    $wherecon .= " AND p.created_on <= '$tdt' ";
}

if ($searchall != '') {
    $possible_formats = ['d/m/Y','d-m-Y','Y-m-d','Y/m/d'];
    $is_date = false;
    foreach ($possible_formats as $fmt) {
        $date = DateTime::createFromFormat($fmt, $searchall);
        if ($date !== false) {
            $searchall1 = $date->format('Y-m-d');
            $wherecon  .= " AND (date(p.created_on) = '$searchall1') ";
            $is_date    = true;
            break;
        }
    }
    if (!$is_date) {
        $clean_search = str_replace(',', '', $searchall);
        if (is_numeric($clean_search)) {
            $havingArr[] = "(total_projectval='$clean_search' OR proj_credit_amount='$clean_search')";
        } else {
            $wherecon .= " AND (p.`pname` LIKE '%$searchall%' OR p.`ptype` LIKE '%$searchall%' OR o.organisation LIKE '%$searchall%')";
        }
    }
}

$havingcon = !empty($havingArr) ? ' HAVING ' . implode(' AND ', $havingArr) : '';

// ─── Fetch all projects (no LIMIT) ───────────────────────────────────
$sql = "SELECT p.`id` AS prj_id, p.`pname`, p.`ptype`, p.`created_on`,
               COALESCE(o.organisation,'') AS organisation,
               COALESCE(SUM(pv.project_value),0) AS total_projectval,
               COALESCE(pcrl.credit_amount,0) AS proj_credit_amount
        FROM `prj_project` p
        LEFT JOIN `prj_organisation` o ON o.id = NULLIF(p.ptype_org,'')
        LEFT JOIN `prj_valuation` pv ON pv.`project_id` = p.`id`
        LEFT JOIN `project_cr_limit` pcrl ON pcrl.id = (
            SELECT pc2.id FROM project_cr_limit pc2
            WHERE pc2.project_id = p.id AND pc2.status=1 AND pc2.credit_type='1'
              AND CURDATE() BETWEEN pc2.form_date AND pc2.exp_date
            ORDER BY pc2.exp_date DESC LIMIT 1
        )
        WHERE p.`status`='1' $wherecon
        GROUP BY p.id
        $havingcon
        ORDER BY p.`id` DESC";

$result = mysqli_query($con, $sql);

// ─── Helper: fetch balance data for one project ───────────────────────
function getProjectBalances($projectId) {
    // Build the URL for the internal endpoint
    $url  = SITE_URL . '/basic/finance/payment/VendorPayreq/getdetailsonamnt.php';
    $data = http_build_query(['action' => 'getProjectReportValueNew', 'p_id' => $projectId]);

    $opts = ['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $data,
        'timeout' => 30,
    ]];
    $raw = @file_get_contents($url, false, stream_context_create($opts));
    if ($raw === false) return null;
    $parsed = json_decode($raw, true);
    return $parsed ?: null;
}

// ─── Build rows array ────────────────────────────────────────────────
$rows = [];
$i    = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $prj_id    = $fetch->prj_id;
    $bal       = getProjectBalances($prj_id);
    $totals    = $bal['totals']     ?? [];
    $projDtls  = $bal['ProjectDtls'] ?? [];

    $rows[] = [
        'sl'              => $i++,
        'organisation'    => !empty($fetch->organisation) ? $fetch->organisation : 'N/A',
        'project_name'    => $fetch->pname,
        'project_type'    => $fetch->ptype,
        'project_value'   => !empty($fetch->total_projectval)  ? number_format((float)$fetch->total_projectval, 2) : '0.00',
        'credit_limit'    => !empty($fetch->proj_credit_amount)? number_format((float)$fetch->proj_credit_amount, 2) : '0.00',
        'pend_approval'   => $totals['B_PendingRequests']           ?? '0',
        'pend_upload'     => $totals['C_PendingBankingImport']      ?? '0',
        'pend_assign'     => $totals['PendingIntialAssignment']     ?? '0',
        'pend_f_assign'   => $totals['PendingFinalAssignment']      ?? '0',
        'fully_dr'        => $projDtls['totalCollAmt']              ?? '0',
        'fully_cr'        => $totals['G_ApprovedAssignment']        ?? '0',
        'cheque_pend'     => $totals['H_PendingChequeEntry']        ?? '0',
        'cheque_assign'   => $totals['I_ApprovedChequeEntryNotIssued'] ?? '0',
        'grand_total'     => $totals['A_GrandTotalPending']         ?? '0',
        'dr_cr_balance'   => $totals['sprjWiseDRCRBalance_sw']      ?? '0',
        'proj_balance'    => $totals['GrandTotSuprjBalance_SW']     ?? '0',
    ];
}

$headers = [
    'Sl.No.','Organisation','Project Name','Project Type',
    'Project Value','Project Credit Limit',
    'Pmt Pending Approval','Pmt Pending Upload',
    'Pmt Pending Assignment','Pmt Pending Final Assignment',
    'Fully Assigned DR','Fully Assigned CR',
    'Cheque Entry Pending Approval','Cheque Entry Pending Assignment',
    'Total Pending Amount','DR/CR Balance','Project Balance',
];

$keys = [
    'sl','organisation','project_name','project_type',
    'project_value','credit_limit',
    'pend_approval','pend_upload',
    'pend_assign','pend_f_assign',
    'fully_dr','fully_cr',
    'cheque_pend','cheque_assign',
    'grand_total','dr_cr_balance','proj_balance',
];

$generated_on = date('d-M-Y H:i:s');

// ════════════════════════════════════════════════════════════════════
//  EXCEL  (type = 2)
// ════════════════════════════════════════════════════════════════════
if ($type == 2) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="Project_Report_' . date('d-m-Y') . '.xls"');
    header('Cache-Control: max-age=0');

    echo '<html xmlns:o="urn:schemas-microsoft-com:office:office"
               xmlns:x="urn:schemas-microsoft-com:office:excel"
               xmlns="http://www.w3.org/TR/REC-html40">
    <head><meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .title-row td { font-size:14px; font-weight:bold; color:#1a5276;
                        background:#d6eaf8; text-align:center; padding:8px; }
        .subtitle-row td { font-size:10px; color:#555; text-align:center;
                           padding:3px; background:#eaf4fb; }
        .header-row th { background:#1a5276; color:#fff; font-weight:bold;
                         padding:6px 8px; text-align:center;
                         border:1px solid #999; font-size:11px; }
        .data-row td   { padding:5px 7px; border:1px solid #ccc;
                         vertical-align:middle; text-align:center; }
        .data-row:nth-child(even) td { background:#f2f9ff; }
        .total-row td  { font-weight:bold; background:#d5f5e3;
                         border:1px solid #999; padding:5px 7px;
                         text-align:center; }
        .num { text-align:right; }
    </style>
    </head><body><table border="1" cellspacing="0" cellpadding="0">';

    // Title
    echo '<tr class="title-row"><td colspan="' . count($headers) . '">Project Payment Lifecycle Report – Suryam Group</td></tr>';
    echo '<tr class="subtitle-row"><td colspan="' . count($headers) . '">Generated on: ' . $generated_on . '</td></tr>';
    echo '<tr><td colspan="' . count($headers) . '"></td></tr>'; // blank row

    // Header
    echo '<tr class="header-row">';
    foreach ($headers as $h) echo '<th>' . htmlspecialchars($h) . '</th>';
    echo '</tr>';

    // Data
    $numCols = [4,5,6,7,8,9,10,11,12,13,14,15,16]; // 0-indexed cols that are numeric
    foreach ($rows as $row) {
        echo '<tr class="data-row">';
        foreach ($keys as $idx => $k) {
            $val   = $row[$k];
            $class = in_array($idx, $numCols) ? ' class="num"' : '';
            echo '<td' . $class . '>' . htmlspecialchars($val) . '</td>';
        }
        echo '</tr>';
    }

    echo '</table></body></html>';
    exit;
}

// ════════════════════════════════════════════════════════════════════
//  PDF  (type = 1)  — pure HTML/CSS, browser-print compatible
// ════════════════════════════════════════════════════════════════════
if ($type == 1) {
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html>
    <head>
    <meta charset="UTF-8">
    <title>Project Report – Suryam Group</title>
    <style>
        @page { size: A3 landscape; margin: 15mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 9px; color: #222; margin: 0; }
        .page-header { text-align: center; margin-bottom: 10px; }
        .page-header h2 { margin: 0 0 2px; font-size: 16px; color: #1a5276; }
        .page-header p  { margin: 0; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #1a5276; color: #fff; font-size: 8.5px;
            padding: 5px 4px; border: 1px solid #aaa; text-align: center;
            line-height: 1.3;
        }
        tbody td {
            padding: 4px 4px; border: 1px solid #ccc;
            text-align: center; vertical-align: middle;
            font-size: 8.5px;
        }
        tbody tr:nth-child(even) td { background: #f0f8ff; }
        tbody tr:hover td           { background: #d6eaf8; }
        tfoot td {
            font-weight: bold; background: #d5f5e3;
            border: 1px solid #aaa; padding: 5px 4px;
            text-align: center; font-size: 9px;
        }
        .num { text-align: right; }
        .no-data { text-align: center; color: red; padding: 20px; }
        .print-btn {
            position: fixed; top: 10px; right: 10px;
            background: #1a5276; color: #fff; border: none;
            padding: 8px 18px; border-radius: 4px; cursor: pointer;
            font-size: 12px; z-index: 999;
        }
        .print-btn:hover { background: #154360; }
        @media print { .print-btn { display: none; } }
        .badge-info { color:#1a5276; font-weight:bold; }
    </style>
    </head>
    <body>

    <button class="print-btn" onclick="window.print()">🖨 Print / Save as PDF</button>

    <div class="page-header">
        <h2>Project Payment Lifecycle Report</h2>
        <p><strong>Suryam Group</strong> &nbsp;|&nbsp; Generated on: <?php echo $generated_on; ?> &nbsp;|&nbsp; Total Records: <span class="badge-info"><?php echo count($rows); ?></span></p>
    </div>

    <table>
        <thead>
            <tr>
                <?php foreach ($headers as $h): ?>
                <th><?php echo htmlspecialchars($h); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($rows)): ?>
            <tr><td colspan="<?php echo count($headers); ?>" class="no-data">No records found.</td></tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
            <tr>
                <?php foreach ($keys as $idx => $k):
                    $numCls = in_array($idx, [4,5,6,7,8,9,10,11,12,13,14,15,16]) ? ' num' : '';
                ?>
                <td class="<?php echo $numCls; ?>"><?php echo htmlspecialchars($row[$k]); ?></td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <script>
        // Auto-trigger print dialog after page loads
        window.onload = function() {
            // slight delay lets the page render fully first
            setTimeout(function(){ window.print(); }, 500);
        };
    </script>
    </body>
    </html>
    <?php
    exit;
}
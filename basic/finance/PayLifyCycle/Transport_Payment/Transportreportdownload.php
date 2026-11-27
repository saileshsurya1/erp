<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

// ─── Inputs ──────────────────────────────────────────────────────────
$type      = (int)($_POST['type']      ?? 2);   // 1=PDF, 2=Excel
$trnsprtId    = mysqli_real_escape_string($con, trim($_POST['trnsprtId']    ?? ''));
$from_dt   = mysqli_real_escape_string($con, trim($_POST['from_dt']   ?? ''));
$to_dt     = mysqli_real_escape_string($con, trim($_POST['to_dt']     ?? ''));
$searchall = mysqli_real_escape_string($con, trim($_POST['searchall'] ?? ''));

// ─── Build WHERE / HAVING (mirrors SupplierListAjax.php) ─────────────
$wherecon  = '';
$havingArr = [];

if ($trnsprtId != '') {
    $wherecon .= " AND s.`id` = '$trnsprtId' ";
}

if ($from_dt != '' && $to_dt != '') {
    $fdt = date('Y-m-d', strtotime($from_dt)) . ' 00:00:00';
    $tdt = date('Y-m-d', strtotime($to_dt))   . ' 23:59:59';
    $wherecon .= " AND s.`created_on` BETWEEN '$fdt' AND '$tdt' ";
} elseif ($from_dt != '') {
    $fdt = date('Y-m-d', strtotime($from_dt)) . ' 00:00:00';
    $wherecon .= " AND s.`created_on` >= '$fdt' ";
} elseif ($to_dt != '') {
    $tdt = date('Y-m-d', strtotime($to_dt)) . ' 23:59:59';
    $wherecon .= " AND s.`created_on` <= '$tdt' ";
}

if ($searchall != '') {
    $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
    $is_date = false;
    foreach ($possible_formats as $fmt) {
        $date = DateTime::createFromFormat($fmt, $searchall);
        if ($date !== false) {
            $searchall1 = $date->format('Y-m-d');
            $wherecon  .= " AND DATE(s.`created_on`) = '$searchall1' ";
            $is_date    = true;
            break;
        }
    }
    if (!$is_date) {
        $clean = str_replace(',', '', $searchall);
        if (is_numeric($clean)) {
            $havingArr[] = "(COALESCE(scrl.suplr_amount, 0) = '$clean')";
        } else {
            $wherecon .= " AND s.`supplier_name` LIKE '%$searchall%' ";
        }
    }
}

$havingcon = !empty($havingArr) ? ' HAVING ' . implode(' AND ', $havingArr) : '';

// ─── Fetch supplier list (no LIMIT for export) ────────────────────────
$sql = "
    SELECT
        s.`id`           AS splr_id,
        s.`supplier_name`,
        s.`created_on`,
        COALESCE(scrl.suplr_amount, 0) AS splr_credit_amount
    FROM `prj_supplier` s
    LEFT JOIN `prj_credit_lmt_suplr` scrl
        ON scrl.id = (
            SELECT sc2.id
            FROM   prj_credit_lmt_suplr sc2
            WHERE  sc2.suplr_id       = s.id
              AND  sc2.approve_status  = 1
              AND  sc2.credit_type     = 'Overalllimt'
              AND  CURDATE() BETWEEN sc2.fromdt AND sc2.todt_Expdt
            ORDER BY sc2.id DESC
            LIMIT 1
        )
    WHERE s.`status` = '1'
    $wherecon
    GROUP BY s.id
    $havingcon
    ORDER BY s.`id` DESC
";

$result = mysqli_query($con, $sql);

// ─── Helper: fetch per-supplier financial balances (server-side call) ─
function getSupplierBalances($trnsprtId)
{
    $url  = SITE_URL . '/basic/finance/payment/supplierPayment/suplr_relateAll_data.php';
    $data = http_build_query(['action' => 'suplrAmountdtls', 'suplr_id' => $trnsprtId]);

    $opts = ['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $data,
        'timeout' => 30,
    ]];
    $raw = @file_get_contents($url, false, stream_context_create($opts));
    if ($raw === false) return [];
    return json_decode($raw, true) ?: [];
}

// ─── Build rows array ────────────────────────────────────────────────
$rows = [];
$i    = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $sprl_id      = (int)$fetch->splr_id;
    $creditLimit  = (float)$fetch->splr_credit_amount;
    $bal          = getSupplierBalances($sprl_id);

    $TotPendingPayReq        = $bal['TotPendingPayReq']        ?? 0;
    $ReqPendingAmountJrnlExp = $bal['ReqPendingAmountJrnlExp'] ?? 0;
    $ReqPendingAmountAdj     = $bal['ReqPendingAmountAdj']     ?? 0;
    $TotPending4BankImport   = $bal['TotPending4BankImport']   ?? 0;
    $TotPendingPayAssign     = $bal['TotPendingPayAssign']     ?? 0;
    $DirectDebitPendingPay   = $bal['DirectDebitPendingPay']   ?? 0;
    $GrandTotalPending       = $bal['TotInprocss4Supplier']    ?? 0;
    $DR_CR_Balance           = $bal['debitCrdit']              ?? 0;
    $SuplrBalance            = $bal['SuplrBalance']            ?? 0;
    $SupplierBalance         = $creditLimit + (float)$SuplrBalance;

    $rows[] = [
        'sl'               => $i++,
        'supplier_name'    => $fetch->supplier_name,
        'credit_limit'     => number_format($creditLimit,                    2),
        'tot_pend_req'     => number_format((float)$TotPendingPayReq,        2),
        'jrnl_expense'     => number_format((float)$ReqPendingAmountJrnlExp, 2),
        'adj_invoice'      => number_format((float)$ReqPendingAmountAdj,     2),
        'bank_import'      => number_format((float)$TotPending4BankImport,   2),
        'pay_assign'       => number_format((float)$TotPendingPayAssign,     2),
        'direct_debit'     => number_format((float)$DirectDebitPendingPay,   2),
        'grand_total'      => number_format((float)$GrandTotalPending,       2),
        'dr_cr_balance'    => number_format((float)$DR_CR_Balance,           2),
        'supplier_balance' => number_format($SupplierBalance,                2),
    ];
}

$headers = [
    'Sl. No.',
    'Supplier Name',
    'Supplier Credit Limit',
    'Total Pending Payment Request',
    'Pending Journal Expense Request',
    'Pending Adjustment Invoice (Dr)',
    'Pending for Banking Import',
    'Pending for Assignments',
    'Total Direct Debit Pending',
    'Total Pending Amount',
    'DR/CR Balance',
    'Supplier Balance',
];

$keys = [
    'sl',
    'supplier_name',
    'credit_limit',
    'tot_pend_req',
    'jrnl_expense',
    'adj_invoice',
    'bank_import',
    'pay_assign',
    'direct_debit',
    'grand_total',
    'dr_cr_balance',
    'supplier_balance',
];

// 0-indexed columns that are numeric (right-align + include in totals)
$numCols = [2, 3, 4, 5, 6, 7, 8, 9, 10, 11];

$generated_on = date('d-M-Y H:i:s');

// ════════════════════════════════════════════════════════════════════
//  EXCEL  (type = 2)  — HTML-table XLS (same approach as project report)
// ════════════════════════════════════════════════════════════════════
if ($type == 2) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="Supplier_Report_' . date('d-m-Y') . '.xls"');
    header('Cache-Control: max-age=0');

    $colCount = count($headers);

    echo '<html xmlns:o="urn:schemas-microsoft-com:office:office"
               xmlns:x="urn:schemas-microsoft-com:office:excel"
               xmlns="http://www.w3.org/TR/REC-html40">
    <head><meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .title-row td {
            font-size: 14px; font-weight: bold; color: #1a5276;
            background: #d6eaf8; text-align: center; padding: 8px;
        }
        .subtitle-row td {
            font-size: 10px; color: #555; text-align: center;
            padding: 3px; background: #eaf4fb;
        }
        .header-row th {
            background: #1a5276; color: #fff; font-weight: bold;
            padding: 6px 8px; text-align: center;
            border: 1px solid #999; font-size: 11px;
        }
        .data-row td {
            padding: 5px 7px; border: 1px solid #ccc;
            vertical-align: middle; text-align: center;
        }
        .data-row:nth-child(even) td { background: #f2f9ff; }
        .total-row td {
            font-weight: bold; background: #d5f5e3;
            border: 1px solid #999; padding: 5px 7px;
            text-align: center;
        }
        .num { text-align: right; }
    </style>
    </head><body>
    <table border="1" cellspacing="0" cellpadding="0">';

    // Title
    echo '<tr class="title-row"><td colspan="' . $colCount . '">Supplier Payment Lifecycle Report – Suryam Group</td></tr>';
    echo '<tr class="subtitle-row"><td colspan="' . $colCount . '">Generated on: ' . $generated_on . '</td></tr>';
    echo '<tr><td colspan="' . $colCount . '"></td></tr>'; // blank spacer

    // Header
    echo '<tr class="header-row">';
    foreach ($headers as $h) echo '<th>' . htmlspecialchars($h) . '</th>';
    echo '</tr>';

    // Data rows
    foreach ($rows as $row) {
        echo '<tr class="data-row">';
        foreach ($keys as $idx => $k) {
            $class = in_array($idx, $numCols) ? ' class="num"' : '';
            echo '<td' . $class . '>' . htmlspecialchars($row[$k]) . '</td>';
        }
        echo '</tr>';
    }

    // Totals row
    echo '<tr class="total-row">';
    foreach ($keys as $idx => $k) {
        if ($idx === 0) {
            echo '<td colspan="2"><b>TOTAL</b></td>';
        } elseif ($idx === 1) {
            continue; // already merged above
        } elseif (in_array($idx, $numCols)) {
            $sum = array_sum(array_map(function ($r) use ($k) {
                return (float)str_replace(',', '', $r[$k]);
            }, $rows));
            echo '<td class="num"><b>' . number_format($sum, 2) . '</b></td>';
        } else {
            echo '<td></td>';
        }
    }
    echo '</tr>';

    echo '</table></body></html>';
    exit;
}

// ════════════════════════════════════════════════════════════════════
//  PDF  (type = 1)  — print-trigger HTML (same approach as project report)
// ════════════════════════════════════════════════════════════════════
if ($type == 1) {
    header('Content-Type: text/html; charset=utf-8');

    $colCount = count($headers);

    // Pre-compute column totals
    $colTotals = [];
    foreach ($numCols as $idx) {
        $k = $keys[$idx];
        $colTotals[$idx] = array_sum(array_map(function ($r) use ($k) {
            return (float)str_replace(',', '', $r[$k]);
        }, $rows));
    }
?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
        <title>Supplier Report – Suryam Group</title>
        <style>
            @page {
                size: A3 landscape;
                margin: 15mm 10mm;
            }

            * {
                box-sizing: border-box;
            }

            body {
                font-family: Arial, sans-serif;
                font-size: 9px;
                color: #222;
                margin: 0;
            }

            .page-header {
                text-align: center;
                margin-bottom: 10px;
            }

            .page-header h2 {
                margin: 0 0 2px;
                font-size: 16px;
                color: #1a5276;
            }

            .page-header p {
                margin: 0;
                font-size: 10px;
                color: #555;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            thead th {
                background: #1a5276;
                color: #fff;
                font-size: 8.5px;
                padding: 5px 4px;
                border: 1px solid #aaa;
                text-align: center;
                line-height: 1.3;
            }

            tbody td {
                padding: 4px;
                border: 1px solid #ccc;
                text-align: center;
                vertical-align: middle;
                font-size: 8.5px;
            }

            tbody tr:nth-child(even) td {
                background: #f0f8ff;
            }

            tfoot td {
                font-weight: bold;
                background: #d5f5e3;
                border: 1px solid #aaa;
                padding: 5px 4px;
                text-align: center;
                font-size: 9px;
            }

            .num {
                text-align: right;
            }

            .left {
                text-align: left;
            }

            .no-data {
                text-align: center;
                color: red;
                padding: 20px;
            }

            .badge-info {
                color: #1a5276;
                font-weight: bold;
            }

            .print-btn {
                position: fixed;
                top: 10px;
                right: 10px;
                background: #1a5276;
                color: #fff;
                border: none;
                padding: 8px 18px;
                border-radius: 4px;
                cursor: pointer;
                font-size: 12px;
                z-index: 999;
            }

            .print-btn:hover {
                background: #154360;
            }

            @media print {
                .print-btn {
                    display: none;
                }
            }
        </style>
    </head>

    <body>

        <button class="print-btn" onclick="window.print()">🖨 Print / Save as PDF</button>

        <div class="page-header">
            <h2>Supplier Payment Lifecycle Report</h2>
            <p>
                <strong>Suryam Group</strong>
                &nbsp;|&nbsp; Generated on: <?php echo $generated_on; ?>
                &nbsp;|&nbsp; Total Records: <span class="badge-info"><?php echo count($rows); ?></span>
                <?php if ($from_dt): ?>&nbsp;|&nbsp; From: <?php echo date('d-m-Y', strtotime($from_dt)); ?><?php endif; ?>
                <?php if ($to_dt):   ?>&nbsp;|&nbsp; To: <?php echo date('d-m-Y', strtotime($to_dt)); ?><?php endif; ?>
            </p>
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
                    <tr>
                        <td colspan="<?php echo $colCount; ?>" class="no-data">No records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($keys as $idx => $k):
                                $cls = '';
                                if ($idx === 1)                   $cls = 'left';
                                elseif (in_array($idx, $numCols)) $cls = 'num';
                            ?>
                                <td<?php echo $cls ? ' class="' . $cls . '"' : ''; ?>>
                                    <?php echo htmlspecialchars($row[$k]); ?>
                                    </td>
                                <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($rows)): ?>
                <tfoot>
                    <tr>
                        <?php
                        $skipNext = false;
                        foreach ($keys as $idx => $k):
                            if ($skipNext) {
                                $skipNext = false;
                                continue;
                            }
                            if ($idx === 0):
                                $skipNext = true; // skip idx 1 (merged)
                        ?>
                                <td colspan="2" style="text-align:center;">TOTAL</td>
                            <?php elseif (in_array($idx, $numCols)): ?>
                                <td class="num"><?php echo number_format($colTotals[$idx], 2); ?></td>
                            <?php else: ?>
                                <td></td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>

        <script>
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                }, 500);
            };
        </script>
    </body>

    </html>
<?php
    exit;
}

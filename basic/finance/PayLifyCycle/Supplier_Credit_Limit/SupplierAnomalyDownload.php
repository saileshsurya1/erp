<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$supplier_ID = isset($_POST['suplir_id']) ? intval($_POST['suplir_id']) : 0;
$type       = (int)($_POST['type'] ?? 1); // 1=PDF, 2=Excel

if (!$supplier_ID) {
    die("<script>alert('Invalid Request'); history.back();</script>");
}

// ─── Fetch Supplier meta ───────────────────────────────────────────────
$fetchSql = mysqli_query($con, "SELECT x.`supplier_name`,x.`supplier_pan`,x.`supplier_address`,x.`bilstate`,y.sname,x.`created_on` FROM `prj_supplier` x INNER JOIN `prj_state` y ON(x.bilstate = y.id) WHERE x.id='$supplier_ID'");
$row = mysqli_fetch_object($fetchSql);
$supplier_name = $row->supplier_name;
$supplier_pan = $row->supplier_pan;
$supplier_address = $row->supplier_address;
$bilstate = $row->bilstate;
$sname = $row->sname;
$created_on = $row->created_on;

$generated_on = date('d-M-Y H:i:s');

// ─── Section definitions ──────────────────────────────────────────────

$sections = [
    ['title' => 'Pending Payment Requests', 'subAction' => 'PR0243-S'],
    ['title' => 'Pending Journal Expense', 'subAction' => 'JEPR03-S'],
    ['title' => 'Pending Adjustment Invoice', 'subAction' => 'ADI03-S'],
    ['title' => 'Pending Banking Import', 'subAction' => 'PBNK-S'],
    ['title' => 'Pending Payment Assign', 'subAction' => 'PA01-S'],
    ['title' => 'Direct Debit Pending Payment', 'subAction' => 'DDP-S'],
];

// ─── Helper: fetch one section's HTML from internal endpoint ─────────
function fetchSectionHtml($supplierId, $subAction)
{
    $url  = SITE_URL . '/basic/finance/payment/supplierPayment/suplr_relateAll_data.php';
    $data = http_build_query([
        'action'    => 'DetailsViewofThis',
        'subAction' => $subAction,
        'suplir_id'      => $supplierId,
    ]);
    $opts = ['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $data,
        'timeout' => 30,
    ]];
    $html = @file_get_contents($url, false, stream_context_create($opts));
    return $html ?: '<p style="color:red;">No data returned.</p>';
}

// ─── Parse HTML table → array of [headers[], rows[][]] ───────────────
function parseHtmlTable($html)
{
    if (empty(trim($html))) return null;

    libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    $doc->loadHTML('<?xml encoding="UTF-8">' . $html);
    libxml_clear_errors();
    $xpath = new DOMXPath($doc);

    $tables = $xpath->query('//table');
    if ($tables->length === 0) return null;

    $table   = $tables->item(0);
    $headers = [];
    $rows    = [];

    // thead th
    foreach ($xpath->query('.//thead/tr/th', $table) as $th) {
        $headers[] = trim($th->textContent);
    }
    // If no thead, try first tr
    if (empty($headers)) {
        $firstTr = $xpath->query('.//tr[1]', $table)->item(0);
        if ($firstTr) {
            foreach ($xpath->query('./th|./td', $firstTr) as $cell) {
                $headers[] = trim($cell->textContent);
            }
        }
    }

    // tbody rows (skip first tr if no thead)
    $allRows  = $xpath->query('.//tbody/tr', $table);
    if ($allRows->length === 0) {
        $allRows = $xpath->query('.//tr', $table);
        $skip    = empty($headers) ? 0 : 1;
    } else {
        $skip = 0;
    }

    $rowIdx = 0;
    foreach ($allRows as $tr) {
        if ($rowIdx++ < $skip) continue;
        $cells = [];
        foreach ($xpath->query('./td|./th', $tr) as $cell) {
            $cells[] = trim($cell->textContent);
        }
        if (!empty(array_filter($cells))) {
            $rows[] = $cells;
        }
    }

    return ['headers' => $headers, 'rows' => $rows];
}

// ─── Fetch & parse all sections ───────────────────────────────────────
$sectionData = [];
foreach ($sections as $sec) {
    $html   = fetchSectionHtml($supplier_ID, $sec['subAction']);
    $parsed = parseHtmlTable($html);
    $sectionData[] = [
        'title'   => $sec['title'],
        'headers' => $parsed['headers'] ?? [],
        'rows'    => $parsed['rows']    ?? [],
        'rawHtml' => $html,
    ];
}

// ════════════════════════════════════════════════════════════════════
//  EXCEL (type = 2)
// ════════════════════════════════════════════════════════════════════
if ($type == 2) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="SupplierDetails_' . $supplier_ID . '_' . date('d-m-Y') . '.xls"');
    header('Cache-Control: max-age=0');
?>
    <html xmlns:o="urn:schemas-microsoft-com:office:office"
        xmlns:x="urn:schemas-microsoft-com:office:excel"
        xmlns="http://www.w3.org/TR/REC-html40">

    <head>
        <meta charset="UTF-8">
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 11px;
            }

            .main-title td {
                font-size: 15px;
                font-weight: bold;
                color: #1a5276;
                background: #d6eaf8;
                text-align: center;
                padding: 8px;
            }

            .meta-row td {
                font-size: 10px;
                color: #444;
                background: #eaf4fb;
                padding: 3px 6px;
            }

            .sec-title td {
                font-size: 12px;
                font-weight: bold;
                color: #fff;
                background: #1a5276;
                padding: 6px 8px;
            }

            .header-row th {
                background: #2e86c1;
                color: #fff;
                font-weight: bold;
                padding: 5px 7px;
                text-align: center;
                border: 1px solid #999;
                font-size: 10px;
            }

            .data-row td {
                padding: 4px 6px;
                border: 1px solid #ccc;
                vertical-align: middle;
                font-size: 10px;
            }

            .data-row:nth-child(even) td {
                background: #f2f9ff;
            }

            .empty-row td {
                color: #999;
                font-style: italic;
                text-align: center;
                padding: 6px;
                border: 1px solid #ccc;
            }

            .spacer td {
                height: 12px;
            }
        </style>
    </head>

    <body>
        <table border="0" cellspacing="0" cellpadding="0">

            <!-- Main Title -->
            <tr class="main-title">
                <td colspan="20">Supplier Payment Lifecycle Management – Suryam Group</td>
            </tr>
            <!-- Supplier Meta -->
            <tr class="meta-row">
                <td colspan="20">
                    <b>Supplier:</b> <?php echo htmlspecialchars($supplier_name); ?> &nbsp;|&nbsp;
                    <b>Supplier Pan:</b> <?php echo htmlspecialchars($supplier_pan); ?> &nbsp;|&nbsp;
                    <b>Address:</b> <?php echo htmlspecialchars($supplier_address); ?> &nbsp;|&nbsp;
                    <b>Generated:</b> <?php echo $generated_on; ?>
                </td>
            </tr>

            <?php foreach ($sectionData as $sec): ?>

                <!-- Spacer -->
                <tr class="spacer">
                    <td colspan="20"></td>
                </tr>

                <!-- Section Title -->
                <tr class="sec-title">
                    <td colspan="20"><?php echo htmlspecialchars($sec['title']); ?></td>
                </tr>

                <?php if (!empty($sec['headers'])): ?>
                    <!-- Column Headers -->
                    <tr class="header-row">
                        <?php foreach ($sec['headers'] as $h): ?>
                            <th><?php echo htmlspecialchars($h); ?></th>
                        <?php endforeach; ?>
                    </tr>
                <?php endif; ?>

                <?php if (!empty($sec['rows'])): ?>
                    <?php foreach ($sec['rows'] as $row): ?>
                        <tr class="data-row">
                            <?php foreach ($row as $cell): ?>
                                <td><?php echo htmlspecialchars($cell); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr class="empty-row">
                        <td colspan="20">No records found for this section.</td>
                    </tr>
                <?php endif; ?>

            <?php endforeach; ?>

        </table>
    </body>

    </html>
<?php
    exit;
}

// ════════════════════════════════════════════════════════════════════
//  PDF  (type = 1) – HTML rendered page with auto print dialog
// ════════════════════════════════════════════════════════════════════
if ($type == 1) {
    header('Content-Type: text/html; charset=utf-8');
?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
        <title>Supplier Details – <?php echo htmlspecialchars($supplier_name); ?></title>
        <style>
            @page {
                size: A3 landscape;
                margin: 12mm 8mm;
            }

            * {
                box-sizing: border-box;
            }

            body {
                font-family: Arial, sans-serif;
                font-size: 9px;
                color: #222;
                margin: 0;
                padding: 10px;
            }

            /* ── Print button (hidden on print) ── */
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

            /* ── Page header ── */
            .page-header {
                text-align: center;
                margin-bottom: 12px;
                border-bottom: 2px solid #1a5276;
                padding-bottom: 6px;
            }

            .page-header h2 {
                margin: 0 0 4px;
                font-size: 16px;
                color: #1a5276;
            }

            .page-header .meta {
                font-size: 9px;
                color: #555;
            }

            .page-header .meta span {
                margin: 0 8px;
            }

            /* ── Section wrapper ── */
            .section {
                margin-bottom: 16px;
                page-break-inside: avoid;
            }

            .section-title {
                background: #1a5276;
                color: #fff;
                font-size: 10px;
                font-weight: bold;
                padding: 5px 8px;
                margin-bottom: 0;
                border-radius: 3px 3px 0 0;
            }

            /* ── Tables ── */
            table {
                width: 100%;
                border-collapse: collapse;
            }

            thead th {
                background: #2e86c1;
                color: #fff;
                padding: 4px 5px;
                border: 1px solid #aaa;
                text-align: center;
                font-size: 8.5px;
                line-height: 1.3;
            }

            tbody td {
                padding: 3px 5px;
                border: 1px solid #ccc;
                font-size: 8.5px;
                vertical-align: middle;
                text-align: center;
            }

            tbody tr:nth-child(even) td {
                background: #f0f8ff;
            }

            tfoot td {
                font-weight: bold;
                background: #d5f5e3;
                border: 1px solid #aaa;
                padding: 4px 5px;
                font-size: 9px;
                text-align: center;
            }

            .no-data {
                color: #999;
                font-style: italic;
                padding: 8px;
                text-align: center;
                border: 1px solid #eee;
            }

            /* ── Raw HTML fallback (if parsing failed) ── */
            .raw-section table {
                font-size: 8px;
            }

            .raw-section thead th {
                background: #5d6d7e;
            }
        </style>
    </head>

    <body>

        <button class="print-btn" onclick="window.print()">🖨 Print / Save as PDF</button>

        <div class="page-header">
            <h2>Supplier Payment Lifecycle Management</h2>
            <div class="meta">
                <span><b>Supplier:</b> <?php echo htmlspecialchars($supplier_name); ?></span>
                <span><b>Supplier Pan:</b> <?php echo htmlspecialchars($supplier_pan); ?></span>
                <span><b>Address:</b> <?php echo htmlspecialchars($supplier_address); ?></span>
                <span><b>Generated:</b> <?php echo $generated_on; ?></span>
            </div>
        </div>

        <?php foreach ($sectionData as $sec): ?>
            <div class="section">
                <div class="section-title"><?php echo htmlspecialchars($sec['title']); ?></div>

                <?php if (!empty($sec['headers']) && !empty($sec['rows'])): ?>
                    <table>
                        <thead>
                            <tr>
                                <?php foreach ($sec['headers'] as $h): ?>
                                    <th><?php echo htmlspecialchars($h); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sec['rows'] as $row): ?>
                                <tr>
                                    <?php foreach ($row as $cell): ?>
                                        <td><?php echo htmlspecialchars($cell); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                <?php elseif (!empty($sec['rows'])): ?>
                    <!-- Headers missing – render raw data rows -->
                    <table>
                        <tbody>
                            <?php foreach ($sec['rows'] as $row): ?>
                                <tr><?php foreach ($row as $cell): ?><td><?php echo htmlspecialchars($cell); ?></td><?php endforeach; ?></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                <?php else: ?>
                    <div class="no-data">No records found for this section.</div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <script>
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                }, 600);
            };
        </script>
    </body>

    </html>
<?php
    exit;
}

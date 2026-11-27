<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
require_once('ledger_commonfunction.php');

$prj_id   = isset($_GET['p_id']) ? (int)$_GET['p_id'] : 0;
$fromdate = $_GET['from_dt'] ?? '';
$todate   = $_GET['to_dt'] ?? '';
$ob       = isset($_GET['ob']) ? trim($_GET['ob']) : '';

$fromObj = DateTime::createFromFormat('Y-m-d', $fromdate);
$toObj   = DateTime::createFromFormat('Y-m-d', $todate);
if (!$fromObj || !$toObj) {
    die("<div style='color:red;padding:20px'>Invalid request.</div>");
}

// project name from DB (don't trust the URL)
$p = mysqli_fetch_object(mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prj_id'"));
$projectNm = $p->pname ?? '';

try {
    $rows = getPrjLedgerRows($con, $prj_id, $fromdate, $todate);
} catch (Exception $e) {
    die("<div style='color:red;padding:20px'>Database Error: " . htmlspecialchars($e->getMessage()) . "</div>");
}

$grandDebit = 0;
$grandCredit = 0;
foreach ($rows as $r) {
    $grandDebit  += $r->debitVal;
    $grandCredit += $r->creditVal;
}
$grandClosing = $grandCredit - $grandDebit;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Project Wise Ledger - <?= htmlspecialchars($projectNm) ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 15px; color: #000; }
        h2 { text-align: center; margin: 0 0 4px; }
        .meta { margin: 8px 0 12px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 4px 6px; }
        th { background: #e1e0e0; text-align: center; }
        td.num { text-align: right; }
        tr.total td { font-weight: bold; background: #f2f2f2; }
        thead { display: table-header-group; }   /* header repeats on every printed page */
        tr { page-break-inside: avoid; }
        .toolbar { text-align: right; margin-bottom: 10px; }
        .toolbar button { padding: 6px 14px; font-weight: 600; cursor: pointer; }
        @media print {
            .toolbar { display: none; }
            body { margin: 0; }
            @page { size: A4 landscape; margin: 10mm; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button onclick="window.print()">Print</button>
        <button onclick="window.close()">Close</button>
    </div>

    <h2>Project Wise Ledger Statement</h2>
    <div class="meta">
        <strong>Project :</strong> <?= htmlspecialchars($projectNm) ?><br>
        <strong>Period :</strong> <?= $fromObj->format('d-m-Y') ?> to <?= $toObj->format('d-m-Y') ?><br>
        <?php if ($ob !== '') { ?>
            <strong>Opening Balance :</strong> &#8377;<?= htmlspecialchars($ob) ?><br>
        <?php } ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Sl No.</th>
                <th>PMT No.</th>
                <th>Transaction Date</th>
                <th>Organisation</th>
                <th>Sub-Project</th>
                <th>Credit To</th>
                <th>Head</th>
                <th>Instrument No.</th>
                <th>Dr.</th>
                <th>Cr.</th>
                <th>Closing Balance</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($rows) > 0) {
            $sl = 1;
            foreach ($rows as $r) {
                $d = ledgerResolveRow($con, $r);
                ?>
                <tr>
                    <td><?= $sl++ ?></td>
                    <td><?= htmlspecialchars($r->pmt_no ?? '') ?></td>
                    <td><?= htmlspecialchars(date('d-m-Y', strtotime($r->transac_dt))) ?></td>
                    <td><?= htmlspecialchars($d['org_name']) ?></td>
                    <td><?= htmlspecialchars($d['sub_project']) ?></td>
                    <td><?= htmlspecialchars($d['credit_to']) ?></td>
                    <td><?= htmlspecialchars($d['head']) ?></td>
                    <td><?= htmlspecialchars($d['inst_no']) ?></td>
                    <td class="num"><?= htmlspecialchars($r->debitVal) ?></td>
                    <td class="num"><?= htmlspecialchars($r->creditVal) ?></td>
                    <td class="num"><?= htmlspecialchars(ledgerDrCr($r->runBal)) ?></td>
                </tr>
            <?php } ?>
                <tr class="total">
                    <td colspan="8" style="text-align:right;">Grand Total</td>
                    <td class="num"><?= htmlspecialchars($grandDebit) ?></td>
                    <td class="num"><?= htmlspecialchars($grandCredit) ?></td>
                    <td class="num"><?= htmlspecialchars(ledgerDrCr($grandClosing)) ?></td>
                </tr>
        <?php } else { ?>
            <tr><td colspan="11" style="text-align:center;color:red;">No Record Found</td></tr>
        <?php } ?>
        </tbody>
    </table>

    <script>
        window.onload = function () { window.print(); };
    </script>
</body>
</html>

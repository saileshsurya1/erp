<?php
require_once('../../../config.php');

$invoiceId = isset($_GET['invoiceId']) ? (int)$_GET['invoiceId'] : 0;

if ($invoiceId <= 0) {
    echo "Invalid Invoice ID";
    exit;
}

echo "<h2>GST Group Visualization for Invoice: $invoiceId</h2>";

$q = mysqli_query($con, "
    SELECT wnm, qty, rt, amnt, totl, 
           igst, igstamnt, cgst, cgstamnt, sgst, sgstamnt 
    FROM fin_voucher_details 
    WHERE voucher_id = '$invoiceId'
    ORDER BY id ASC
");

if (!$q || mysqli_num_rows($q) == 0) {
    echo "<p>No items found.</p>";
    exit;
}

$groups = [];

// ---------- Grouping Logic (Corrected) ----------
while ($r = mysqli_fetch_object($q)) {

    // Unique Tax Key (Fix!)
    if ($r->igst > 0) {
        $key = "IGST_" . $r->igst;
    } else {
        $key = "GST_" . $r->cgst . "_" . $r->sgst;
    }

    // Initialize if first time
    if (!isset($groups[$key])) {
        $groups[$key] = [
            "igstPercent" => $r->igst,
            "cgstPercent" => $r->cgst,
            "sgstPercent" => $r->sgst,
            "igstTotal"   => 0,
            "cgstTotal"   => 0,
            "sgstTotal"   => 0,
            "items"       => []
        ];
    }

    // Add item
    $groups[$key]["items"][] = [
        "name" => $r->wnm,
        "qty"  => $r->qty,
        "rate" => $r->rt,
        "amt"  => $r->amnt,
        "total"=> $r->totl
    ];

    // Add tax totals
    $groups[$key]["igstTotal"] += $r->igstamnt;
    $groups[$key]["cgstTotal"] += $r->cgstamnt;
    $groups[$key]["sgstTotal"] += $r->sgstamnt;
}

// ---------- PRINT VISUAL TABLE ----------
echo "
<style>
table{border-collapse:collapse;width:80%;margin:20px;}
th,td{border:1px solid #444;padding:8px;}
th{background:#eee;}
</style>
";

foreach ($groups as $key => $g) {

    echo "<h3>GST Group: <span style='color:green'>$key</span></h3>";

    echo "<table>
            <tr>
                <th>Work Name</th>
                <th>Qty</th>
                <th>Rate</th>
                <th>Amount</th>
                <th>Total</th>
            </tr>";

    foreach ($g["items"] as $i) {
        echo "<tr>
                <td>{$i['name']}</td>
                <td>{$i['qty']}</td>
                <td>{$i['rate']}</td>
                <td>{$i['amt']}</td>
                <td>{$i['total']}</td>
              </tr>";
    }

    echo "</table>";

    // Tax totals
    echo "<table>
            <tr><th>Tax Type</th><th>Percent</th><th>Total Amount</th></tr>";

    if ($g["igstPercent"] > 0) {
        echo "<tr>
                <td>IGST</td>
                <td>{$g['igstPercent']}%</td>
                <td>{$g['igstTotal']}</td>
              </tr>";
    }

    if ($g["cgstPercent"] > 0) {
        echo "<tr>
                <td>CGST</td>
                <td>{$g['cgstPercent']}%</td>
                <td>{$g['cgstTotal']}</td>
              </tr>";
    }

    if ($g["sgstPercent"] > 0) {
        echo "<tr>
                <td>SGST</td>
                <td>{$g['sgstPercent']}%</td>
                <td>{$g['sgstTotal']}</td>
              </tr>";
    }

    echo "</table><hr>";
}

?>

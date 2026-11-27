<?php
require_once('../../../auth.php');
require_once('../../../config.php');
$bank_id = intval($_POST['bank_id']);
$organ_id = intval($_POST['organId']);
$query = mysqli_query($con, "
    SELECT a.limit_val, a.valid_dt, a.valid_upto, b.bankname
    FROM fin_rxil_bnk_limit a
    JOIN fin_bankname b ON a.bank_id = b.id
    WHERE a.bank_id = $bank_id
      AND a.orgnz_id = $organ_id
      AND a.status = 1
    ORDER BY a.id DESC
");

if (mysqli_num_rows($query) > 0) {
    echo "<table class='table table-bordered'>
            <thead>
              <tr>
                <th>Sl No.</th>
                <th>Bank Name</th>
                <th>Bank Limit</th>
                <th>Valid From</th>
                <th>Valid Upto</th>
              </tr>
            </thead>
            <tbody>";
    $i = 1;
    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>
                <td>{$i}</td>
                <td>" . htmlspecialchars($row['bankname']) . "</td>
                <td>₹" . number_format($row['limit_val'], 2) . "</td>
                <td>{$row['valid_dt']}</td>
                <td>{$row['valid_upto']}</td>
              </tr>";
        $i++;
    }
    echo "</tbody></table>";
} else {
    echo "<div class='text-danger text-center'>No history records found.</div>";
}
?>
